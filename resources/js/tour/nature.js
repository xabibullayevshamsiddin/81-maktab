import {
    BufferAttribute, BufferGeometry, DoubleSide, InstancedBufferAttribute, InstancedBufferGeometry, InstancedMesh, Mesh, MeshDepthMaterial,
    MeshLambertMaterial, MeshStandardMaterial, Object3D, RGBADepthPacking,
} from 'three';
import { glow, photo, random } from './materials.js';

export const wind = { value: 0 };

// Photographs of a real tree model from 8 sides at 2 heights, shown on a card that
// turns to the camera. One tree costs two triangles instead of two million.
const PLACE = /* glsl */`
    vec3 toEye = IS_ORTHO ? normalize(vec3(viewMatrix[0][2], viewMatrix[1][2], viewMatrix[2][2])) : normalize(cameraPosition - iPlace.xyz - vec3(0.0, uSize.x * 0.5 * iPlace.w, 0.0));
    float rise = asin(clamp(toEye.y, -1.0, 1.0));
    vec3 side = normalize(cross(vec3(0.0, 1.0, 0.0), toEye + vec3(1e-4, 0.0, 0.0))), above = cross(toEye, side);
    vec2 corner = position.xy;
    vec3 cardPoint = iPlace.xyz + vec3(0.0, uSize.x * 0.5 * iPlace.w, 0.0) + (side * corner.x + above * corner.y) * uSize.y * iPlace.w;
    cardPoint.x += sin(uWind * 1.3 + iPlace.x) * 0.012 * max(corner.y, 0.0) * uSize.y * iPlace.w;
    float turnAt = fract((atan(toEye.x, toEye.z) - iLook.x) / 6.28318530718 + 2.0) * 8.0, first = floor(turnAt), row = step(mix(0.3, 0.6, iLook.y), rise);
    vec2 cell = vec2(corner.x + 0.5, (corner.y + 0.5) * 0.5 + (1.0 - row) * 0.5);
    vCell = vec4((first + cell.x) / 8.0, cell.y, (mod(first + 1.0, 8.0) + cell.x) / 8.0, cell.y);
    vMix = smoothstep(0.3, 0.7, turnAt - first); vShade = iLook.z;`;
const PARS = 'attribute vec4 iPlace; attribute vec3 iLook; uniform vec2 uSize; uniform float uWind; varying vec4 vCell; varying float vMix; varying float vShade;\n';
const LOOK = /* glsl */`
    vec4 one = texture2D(map, vCell.xy), two = texture2D(map, vCell.zw);
    float cover = mix(one.a, two.a, vMix);
    diffuseColor = vec4(mix(one.rgb * one.a, two.rgb * two.a, vMix) / max(cover, 1e-3) * uTone * vShade, cover);`;

export function standing(root, name, list, { height, card, tone = [1, 1, 1], shadow = true, indoor = false }) {
    const map = photo(name, { srgb: true, repeat: false });
    const uniforms = { uSize: { value: [height, card] }, uWind: wind, uTone: { value: tone }, uGlow: glow };
    const patch = ortho => shader => {
        Object.assign(shader.uniforms, uniforms);
        shader.vertexShader = shader.vertexShader.replace('#include <common>', `#include <common>\n#define IS_ORTHO ${ortho ? 'true' : 'isOrthographic'}\n${PARS}`)
            .replace('#include <uv_vertex>', PLACE)
            .replace('#include <beginnormal_vertex>', 'vec3 objectNormal = normalize(toEye * 0.55 + side * corner.x * 1.8 + above * corner.y * 1.5 + vec3(0.0, 0.45, 0.0));')
            .replace('#include <begin_vertex>', 'vec3 transformed = cardPoint;');
        shader.fragmentShader = shader.fragmentShader.replace('#include <common>', '#include <common>\nuniform vec3 uTone; varying vec4 vCell; varying float vMix; varying float vShade;').replace('#include <map_fragment>', LOOK);
        if (indoor) shader.fragmentShader = shader.fragmentShader.replace('#include <common>', '#include <common>\nuniform float uGlow;').replace('#include <emissivemap_fragment>', '#include <emissivemap_fragment>\ntotalEmissiveRadiance += diffuseColor.rgb * uGlow;');
    };
    const material = new MeshLambertMaterial({ map, alphaTest: 0.42, alphaToCoverage: true });
    material.shadowSide = DoubleSide;
    material.onBeforeCompile = patch(false); material.customProgramCacheKey = () => (indoor ? 'card-indoor' : 'card');
    const depth = new MeshDepthMaterial({ map, alphaTest: 0.5, depthPacking: RGBADepthPacking });
    depth.onBeforeCompile = patch(true); depth.customProgramCacheKey = () => 'card-depth';

    // Clusters let the camera skip everything behind it.
    const groups = new Map();
    list.forEach(tree => { const key = `${Math.floor(tree.x / 150)}|${Math.floor(tree.z / 150)}`; groups.set(key, [...(groups.get(key) ?? []), tree]); });
    for (const trees of groups.values()) {
        const geometry = new InstancedBufferGeometry();
        geometry.setAttribute('position', new BufferAttribute(new Float32Array([-0.5, -0.5, 0, 0.5, -0.5, 0, 0.5, 0.5, 0, -0.5, 0.5, 0]), 3));
        geometry.setAttribute('normal', new BufferAttribute(new Float32Array(12).fill(0.5), 3));
        geometry.setAttribute('uv', new BufferAttribute(new Float32Array(8), 2));
        geometry.setIndex([0, 1, 2, 0, 2, 3]);
        geometry.setAttribute('iPlace', new InstancedBufferAttribute(new Float32Array(trees.flatMap(t => [t.x, t.y ?? 0, t.z, t.s])), 4));
        geometry.setAttribute('iLook', new InstancedBufferAttribute(new Float32Array(trees.flatMap(t => [random() * 6.283, random(), 0.82 + random() * 0.36])), 3));
        const box = trees.reduce((b, t) => [Math.min(b[0], t.x), Math.max(b[1], t.x), Math.min(b[2], t.z), Math.max(b[3], t.z)], [1e9, -1e9, 1e9, -1e9]);
        const item = new Mesh(geometry, material);
        geometry.computeBoundingSphere(); geometry.boundingSphere.center.set((box[0] + box[1]) / 2, height / 2, (box[2] + box[3]) / 2); geometry.boundingSphere.radius = Math.hypot(box[1] - box[0], box[3] - box[2]) / 2 + card * 2;
        item.customDepthMaterial = depth; item.castShadow = shadow; item.receiveShadow = false; item.userData.card = true;
        root.add(item);
    }
}

const inside = (polygon, x, z) => { let odd = false; for (let i = 0, j = polygon.length - 1; i < polygon.length; j = i++) { const [xi, zi] = polygon[i], [xj, zj] = polygon[j]; if ((zi > z) !== (zj > z) && x < (xj - xi) * (z - zi) / (zj - zi) + xi) odd = !odd; } return odd; };

export function grassBlades(root, lawns, count) {
    const position = [], color = [], normal = [];
    for (let i = 0; i < 9; i++) {
        const a = i * 2.4, r = 0.05 + (i % 3) * 0.07, x = Math.cos(a) * r, z = Math.sin(a) * r, h = 0.1 + (i % 4) * 0.035, w = 0.012, bend = 0.05;
        position.push(x - Math.sin(a) * w, 0, z + Math.cos(a) * w, x + Math.sin(a) * w, 0, z - Math.cos(a) * w, x + Math.cos(a) * bend, h, z + Math.sin(a) * bend);
        color.push(0.42, 0.5, 0.3, 0.42, 0.5, 0.3, 1, 1, 0.85); normal.push(0, 1, 0, 0, 1, 0, 0, 1, 0);
    }
    const geometry = new BufferGeometry();
    for (const [key, list] of [['position', position], ['color', color], ['normal', normal]]) geometry.setAttribute(key, new BufferAttribute(new Float32Array(list), 3));
    const material = new MeshStandardMaterial({ color: '#6b8a3c', roughness: 1, vertexColors: true, side: DoubleSide });
    material.onBeforeCompile = shader => {
        shader.uniforms.uWind = wind;
        shader.vertexShader = shader.vertexShader.replace('#include <common>', '#include <common>\nuniform float uWind;')
            .replace('#include <begin_vertex>', `#include <begin_vertex>
                vec3 root = instanceMatrix[3].xyz; float far = smoothstep(46.0, 26.0, distance(root, cameraPosition));
                transformed *= far; transformed.x += sin(uWind * 1.8 + root.x * 0.8 + root.z) * 0.025 * step(0.05, position.y) * far;`);
    };
    // Dense where people walk: lawns near the drive and the gallery.
    const spots = []; const areas = lawns.map(p => [p, Math.min(...p.map(q => q[0])), Math.max(...p.map(q => q[0])), Math.min(...p.map(q => q[1])), Math.max(...p.map(q => q[1]))]);
    for (let i = 0; i < count * 6 && spots.length < count; i++) { const [p, x0, x1, z0, z1] = areas[Math.floor(random() * 3)], x = x0 + random() * (x1 - x0), z = z0 + random() * (z1 - z0); if (inside(p, x, z)) spots.push([x, z]); }
    const item = new InstancedMesh(geometry, material, spots.length), dummy = new Object3D();
    spots.forEach(([x, z], i) => { dummy.position.set(x, 0.12, z); dummy.rotation.y = random() * 6; dummy.scale.setScalar(0.8 + random() * 0.9); dummy.updateMatrix(); item.setMatrixAt(i, dummy.matrix); });
    item.receiveShadow = true; item.frustumCulled = false; item.userData.card = true; root.add(item);
}

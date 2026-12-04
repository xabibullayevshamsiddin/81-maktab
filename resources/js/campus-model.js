import {
    BoxGeometry, BufferGeometry, CanvasTexture, CylinderGeometry, DoubleSide,
    Float32BufferAttribute, Group, Mesh, MeshBasicMaterial, MeshStandardMaterial,
    PlaneGeometry, SphereGeometry, SRGBColorSpace, TorusGeometry,
} from 'three';
import { RoundedBoxGeometry } from 'three/addons/geometries/RoundedBoxGeometry.js';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';

// A school-inspired illustration, not a surveyed model of the real campus.
// The same geometry also produces the static, no-WebGL illustration.
export function createCampus(makeTextures = true) {
    const root = new Group();
    const materials = {};
    const textures = [];
    const boxGeometry = new BoxGeometry(1, 1, 1);
    const sphereGeometry = new SphereGeometry(1, 12, 8);
    const palette = {
        wall: '#edf1ed', trim: '#f9fbf7', foundation: '#728ca4', roof: '#326b96',
        roofEdge: '#204f77', glass: '#6dacc7', glassShade: '#38738e',
        lawn: '#91ad87', leaf: '#52876b', leafLight: '#74a57c', trunk: '#8b7258',
        paving: '#d9dfd8', base: '#b6c9ce', baseEdge: '#698b9c', court: '#b87860',
        courtInside: '#397e87', whiteLine: '#f5efe1', wood: '#bd9267', metal: '#345569',
        warmGlass: '#d9bc84', lamp: '#fff1c6', blue: '#227eaf', red: '#d44746', green: '#3a9b6e',
    };
    for (const [name, color] of Object.entries(palette)) {
        materials[name] = new MeshStandardMaterial({ color, roughness: 0.8, metalness: 0 });
    }
    materials.glass.roughness = 0.3;
    materials.glass.metalness = 0.15;
    materials.warmGlass.emissive.set('#f5bc63');
    materials.warmGlass.emissiveIntensity = 0.05;
    materials.lamp.emissive.set('#ffdb8f');
    materials.lamp.emissiveIntensity = 0.15;

    function mesh(geometry, material, x, y, z, parent = root) {
        const item = new Mesh(geometry, typeof material === 'string' ? materials[material] : material);
        item.position.set(x, y, z);
        item.castShadow = true;
        item.receiveShadow = true;
        parent.add(item);
        return item;
    }
    function box(x, y, z, width, height, depth, material, parent = root) {
        const item = mesh(boxGeometry, material, x, y, z, parent);
        item.scale.set(width, height, depth);
        return item;
    }
    function rounded(x, y, z, width, height, depth, radius, material) {
        return mesh(new RoundedBoxGeometry(width, height, depth, 2, radius), material, x, y, z);
    }
    function cylinder(x, y, z, topRadius, bottomRadius, height, material, parent = root) {
        return mesh(new CylinderGeometry(topRadius, bottomRadius, height, 10), material, x, y, z, parent);
    }
    function sphere(x, y, z, sx, sy, sz, material) {
        const item = mesh(sphereGeometry, material, x, y, z);
        item.scale.set(sx, sy, sz);
        return item;
    }
    function roof(x, y, z, width, depth, height) {
        const w = width / 2, d = depth / 2, ridge = w - 0.75;
        const a = [-w, 0, d], b = [w, 0, d], c = [w, 0, -d], e = [-w, 0, -d];
        const p = [-ridge, height, 0], q = [ridge, height, 0];
        const geometry = new BufferGeometry();
        geometry.setAttribute('position', new Float32BufferAttribute([
            ...a, ...b, ...p, ...b, ...q, ...p,
            ...b, ...c, ...q, ...c, ...e, ...q,
            ...e, ...p, ...q, ...e, ...a, ...p,
        ], 3));
        geometry.computeVertexNormals();
        // UVs keep the geometry compatible with the static mesh batches.
        geometry.setAttribute('uv', new Float32BufferAttribute(new Float32Array(36), 2));
        return mesh(geometry, 'roof', x, y, z);
    }
    function windowAt(x, y, z, side = false, warm = false) {
        const frame = new Group();
        frame.position.set(x, y, z);
        if (side) frame.rotation.y = Math.PI / 2;
        root.add(frame);
        box(0, 0, 0, 0.71, 0.85, 0.11, 'trim', frame);
        box(0, 0.01, 0.065, 0.57, 0.7, 0.035, warm ? 'warmGlass' : 'glass', frame);
        box(0, 0.01, 0.09, 0.035, 0.72, 0.025, 'trim', frame);
        box(0, 0.08, 0.09, 0.58, 0.035, 0.025, 'trim', frame);
        box(0, -0.45, 0.08, 0.81, 0.06, 0.22, 'foundation', frame);
    }
    function label(text, width, height, x, y, z, background = '#20597d') {
        let material = materials.roofEdge;
        if (makeTextures) {
            const canvas = document.createElement('canvas');
            canvas.width = 768;
            canvas.height = 192;
            const ctx = canvas.getContext('2d');
            ctx.fillStyle = background;
            ctx.fillRect(0, 0, 768, 192);
            ctx.fillStyle = '#ffffff';
            ctx.font = '700 88px Arial, sans-serif';
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            ctx.fillText(text, 384, 101);
            const texture = new CanvasTexture(canvas);
            texture.colorSpace = SRGBColorSpace;
            textures.push(texture);
            material = new MeshBasicMaterial({ map: texture });
        }
        const sign = mesh(new PlaneGeometry(width, height), material, x, y, z);
        sign.castShadow = false;
        sign.userData.posterText = text;
        return sign;
    }

    // A bevelled architectural model base, with a continuous pedestrian path.
    rounded(0, -0.5, 0, 18.4, 0.8, 12.4, 0.25, 'baseEdge');
    rounded(0, -0.12, 0, 18.15, 0.3, 12.15, 0.16, 'paving');
    rounded(-7.4, 0.055, 0, 2.35, 0.11, 10.8, 0.05, 'lawn');
    rounded(7.05, 0.055, 0, 2.9, 0.11, 10.8, 0.05, 'lawn');
    rounded(-2.8, 0.055, -4.7, 10.3, 0.11, 1.3, 0.05, 'lawn');
    box(-0.35, 0.065, 3.15, 2.05, 0.04, 5.4, 'trim');
    for (let z = 0.9; z <= 5.5; z += 0.52) box(-0.35, 0.09, z, 2.05, 0.012, 0.025, 'paving');

    // The main teaching block and a perpendicular wing.
    box(-1.05, 2.05, -2.4, 10.65, 3.9, 2.75, 'wall');
    box(-1.05, 0.22, -2.4, 10.8, 0.3, 2.85, 'foundation');
    box(4.75, 2.05, -0.85, 2.6, 3.9, 5.85, 'wall');
    box(4.75, 0.22, -0.85, 2.7, 0.3, 5.95, 'foundation');
    for (const y of [1.38, 2.61, 3.97]) {
        box(-1.05, y, -0.99, 10.7, 0.085, 0.16, 'trim');
        box(6.09, y, -0.85, 0.16, 0.085, 5.9, 'trim');
        box(4.75, y, 2.11, 2.8, 0.085, 0.16, 'trim');
    }
    roof(-1.05, 4.03, -2.4, 11.1, 3.15, 0.73);
    const wingRoof = roof(4.75, 4.04, -0.85, 6.2, 2.98, 0.73);
    wingRoof.rotation.y = Math.PI / 2;
    box(-1.05, 4.02, -2.4, 11.08, 0.15, 3.13, 'roofEdge');
    box(4.75, 4.02, -0.85, 2.98, 0.15, 6.2, 'roofEdge');
    for (let row = 0; row < 3; row++) {
        const y = 0.83 + row * 1.23;
        for (let col = 0; col < 8; col++) {
            const x = -5.75 + col * 1.18;
            if (Math.abs(x + 0.35) < 0.9) continue;
            windowAt(x, y, -0.98, false, (col + row * 2) % 5 === 0);
        }
        for (let col = 0; col < 4; col++) windowAt(6.08, y, -3 + col * 1.28, true, (col + row) % 4 === 1);
        windowAt(4.14, y, 2.1, false, row === 1);
        windowAt(5.34, y, 2.1);
        // West elevation is visible when the visitor turns the model.
        for (const z of [-3.1, -1.8]) {
            windowAt(-6.43, y, z, true);
            const frame = root.children[root.children.length - 1];
            frame.rotation.y = -Math.PI / 2;
        }
    }

    // A glazed central entrance, a readable school name and a covered porch.
    box(-0.35, 2.1, -0.92, 1.65, 3.7, 0.21, 'roofEdge');
    box(-0.35, 2.2, -0.79, 1.31, 2.7, 0.075, 'glassShade');
    box(-0.35, 1.04, -0.72, 0.065, 1.82, 0.07, 'trim');
    box(-0.35, 2.55, -0.73, 1.35, 0.065, 0.07, 'trim');
    box(-0.35, 3.44, -0.72, 1.35, 0.065, 0.07, 'trim');
    label('81-IDUM', 1.74, 0.43, -0.35, 3.8, -0.67);
    for (let step = 0; step < 3; step++) box(-0.35, 0.085 + step * 0.09, 0.5 - step * 0.21, 2.18, 0.13, 0.76, 'trim');
    box(-0.35, 1.9, -0.1, 2.35, 0.14, 1.8, 'roof');
    box(-0.35, 1.81, -0.1, 2.35, 0.055, 1.8, 'trim');
    for (const x of [-1.35, 0.65]) cylinder(x, 0.98, 0.55, 0.045, 0.045, 1.8, 'trim');

    // Keep the slab grounded while lifting its surface above the adjoining lawn.
    // Coplanar lawn/court faces caused flickering along the far-left court edge.
    const courtLift = 0.04;
    rounded(-4.15, 0.07 + courtLift / 2, 2.65, 5.9, 0.08 + courtLift, 3.5, 0.035, 'court');
    box(-4.15, 0.119 + courtLift, 2.65, 5.35, 0.012, 2.95, 'courtInside');
    for (const z of [1.2, 4.1]) box(-4.15, 0.13 + courtLift, z, 5.3, 0.016, 0.035, 'whiteLine');
    for (const x of [-6.78, -4.15, -1.52]) box(x, 0.13 + courtLift, 2.65, 0.035, 0.016, 2.9, 'whiteLine');
    const centre = mesh(new TorusGeometry(0.45, 0.018, 4, 40), 'whiteLine', -4.15, 0.142 + courtLift, 2.65);
    centre.rotation.x = Math.PI / 2;
    for (const side of [-1, 1]) {
        const x = -4.15 + side * 2.64;
        for (const z of [2.05, 3.25]) box(x - side * 0.5, 0.14 + courtLift, z, 0.98, 0.015, 0.03, 'whiteLine');
        box(x - side * 0.98, 0.14 + courtLift, 2.65, 0.03, 0.015, 1.2, 'whiteLine');
        cylinder(x + side * 0.11, 0.64 + courtLift, 2.65, 0.035, 0.04, 1.16, 'metal');
        box(x, 1.22 + courtLift, 2.65, 0.045, 0.48, 0.75, 'trim');
        const ring = mesh(new TorusGeometry(0.15, 0.018, 5, 16), 'court', x - side * 0.18, 1.04 + courtLift, 2.65);
        ring.rotation.x = Math.PI / 2;
    }

    function tree(x, z, size = 1) {
        cylinder(x, 0.73 * size, z, 0.065 * size, 0.1 * size, 1.4 * size, 'trunk');
        sphere(x, 1.65 * size, z, 0.64 * size, 0.92 * size, 0.62 * size, 'leaf');
        sphere(x - 0.27 * size, 1.52 * size, z + 0.18 * size, 0.47 * size, 0.57 * size, 0.47 * size, 'leafLight');
        sphere(x + 0.3 * size, 1.75 * size, z - 0.1 * size, 0.45 * size, 0.64 * size, 0.45 * size, 'leafLight');
        cylinder(x, 0.09, z, 0.48 * size, 0.48 * size, 0.07, 'lawn');
    }
    [[-7.6, -4.2, 1.05], [-7.8, -0.9, 0.9], [-7.55, 4.9, 0.78], [7.15, -4.45, 1.1], [7.25, -1.0, 0.88], [7.25, 3.9, 1.05], [3.4, 4.6, 0.8]].forEach(([x, z, s]) => tree(x, z, s));
    for (const [x, z] of [[1.5, 4.9], [2.05, 4.9], [2.6, 4.9], [-7.5, 2.3], [-7.5, 2.9]]) {
        sphere(x, 0.28, z, 0.35, 0.3, 0.35, 'leafLight');
    }

    function bench(x, z, rotation = 0) {
        const group = new Group();
        group.position.set(x, 0, z);
        group.rotation.y = rotation;
        root.add(group);
        for (const sx of [-0.48, 0.48]) box(sx, 0.24, 0, 0.07, 0.37, 0.45, 'metal', group);
        for (const sz of [-0.16, 0, 0.16]) box(0, 0.45, sz, 1.25, 0.07, 0.12, 'wood', group);
        box(0, 0.7, -0.2, 1.25, 0.2, 0.06, 'wood', group);
    }
    bench(2.55, 2.9, -Math.PI / 2);
    bench(5.4, 4.6);
    for (const z of [2.2, 4.65]) {
        cylinder(1.04, 0.48, z, 0.035, 0.045, 0.85, 'metal');
        box(1.04, 0.89, z, 0.16, 0.15, 0.16, 'lamp');
        box(1.04, 0.99, z, 0.21, 0.035, 0.21, 'metal');
    }
    function pupil(x, z, color) {
        cylinder(x, 0.35, z, 0.085, 0.11, 0.26, color);
        sphere(x, 0.56, z, 0.095, 0.105, 0.095, 'wood');
        for (const dx of [-0.045, 0.045]) cylinder(x + dx, 0.16, z, 0.025, 0.026, 0.2, 'metal');
        box(x, 0.36, z - 0.1, 0.14, 0.18, 0.085, 'roofEdge');
    }
    pupil(-0.68, 2.7, 'roof');
    pupil(-0.13, 3.2, 'trim');
    pupil(2.05, 1.4, 'court');

    // Uzbekistan flag: the cloth, crescent and twelve stars move together.
    cylinder(1.65, 1.77, 1.9, 0.025, 0.035, 3.5, 'trim');
    sphere(1.65, 3.55, 1.9, 0.055, 0.055, 0.055, 'wood');
    const flag = new Group();
    flag.position.set(1.65, 3.43, 1.9);
    root.add(flag);
    const flagWidth = 1.25;
    for (const [color, y, height] of [['blue', -0.1, 0.2], ['red', -0.206, 0.012], ['trim', -0.313, 0.202], ['red', -0.42, 0.012], ['green', -0.526, 0.2]]) {
        const clothMaterial = materials[color].clone();
        clothMaterial.side = DoubleSide;
        const cloth = mesh(new PlaneGeometry(flagWidth, height, 20, 1), clothMaterial, flagWidth / 2, y, 0, flag);
        cloth.userData.animated = true;
    }
    if (makeTextures) {
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 100;
        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';
        ctx.beginPath(); ctx.arc(49, 49, 30, 0, Math.PI * 2); ctx.fill();
        ctx.globalCompositeOperation = 'destination-out';
        ctx.beginPath(); ctx.arc(60, 43, 27, 0, Math.PI * 2); ctx.fill();
        ctx.globalCompositeOperation = 'source-over';
        for (let row = 0; row < 3; row++) {
            for (let col = 0; col < row + 3; col++) {
                const x = 113 + (2 - row) * 15 + col * 29, y = 19 + row * 29;
                ctx.beginPath();
                for (let k = 0; k < 10; k++) {
                    const a = -Math.PI / 2 + k * Math.PI / 5, r = k % 2 ? 3 : 7;
                    ctx.lineTo(x + Math.cos(a) * r, y + Math.sin(a) * r);
                }
                ctx.closePath(); ctx.fill();
            }
        }
        const texture = new CanvasTexture(canvas);
        texture.colorSpace = SRGBColorSpace;
        textures.push(texture);
        const symbols = mesh(new PlaneGeometry(flagWidth, 0.2, 20, 1), new MeshBasicMaterial({ map: texture, transparent: true, side: DoubleSide, depthWrite: false }), flagWidth / 2, -0.1, 0.008, flag);
        symbols.userData.animated = true;
    }
    label('81-IDUM', 2.55, 0.38, -5.6, -0.46, 6.218, '#698b9c');

    // Merge the many windows and trees into material batches rather than hundreds of draw calls.
    function batchStaticMeshes() {
        root.updateMatrixWorld(true);
        const batches = new Map(), originals = [], oldGeometry = new Set();
        root.traverse(item => {
            if (!item.isMesh || item.userData.animated) return;
            const key = item.material.uuid + ':' + item.castShadow;
            if (!batches.has(key)) batches.set(key, { material: item.material, shadow: item.castShadow, geometries: [] });
            let geometry = item.geometry.clone();
            if (geometry.index) geometry = geometry.toNonIndexed();
            geometry.applyMatrix4(item.matrixWorld);
            batches.get(key).geometries.push(geometry);
            originals.push(item);
            oldGeometry.add(item.geometry);
        });
        for (const { material, shadow, geometries } of batches.values()) {
            const geometry = mergeGeometries(geometries, false);
            const item = mesh(geometry, material, 0, 0, 0);
            item.castShadow = shadow;
            geometries.forEach(part => part.dispose());
        }
        originals.forEach(item => item.removeFromParent());
        oldGeometry.forEach(geometry => geometry.dispose());
    }

    function setNight(night) {
        materials.warmGlass.emissiveIntensity = night ? 0.65 : 0.05;
        materials.lamp.emissiveIntensity = night ? 1.6 : 0.15;
    }
    function animateFlag(time) {
        flag.children.forEach(part => {
            const position = part.geometry.attributes.position;
            for (let i = 0; i < position.count; i++) {
                const along = position.getX(i) + flagWidth / 2;
                position.setZ(i, Math.sin(along * 5.2 - time * 2.2) * 0.065 * (along / flagWidth));
            }
            position.needsUpdate = true;
            part.geometry.computeVertexNormals();
        });
    }
    function dispose() {
        const allGeometry = new Set(), allMaterials = new Set();
        root.traverse(item => {
            if (item.isMesh) { allGeometry.add(item.geometry); allMaterials.add(item.material); }
        });
        allGeometry.forEach(geometry => geometry.dispose());
        allMaterials.forEach(material => material.dispose());
        textures.forEach(texture => texture.dispose());
    }
    return { root, flag, setNight, animateFlag, batchStaticMeshes, dispose };
}

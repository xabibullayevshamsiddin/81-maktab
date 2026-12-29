import {
    CanvasTexture, DoubleSide, LoadingManager, MeshBasicMaterial, MeshStandardMaterial, RepeatWrapping, SRGBColorSpace, TextureLoader,
} from 'three';

// Share of a surface's own colour that lamps and bounced light give it indoors.
export const glow = { value: 0.3 };

// Photographic surfaces (CC0, Poly Haven); each file is fetched once.
const manager = new LoadingManager(), cache = new Map();
let source = name => name;
export const setPhotoSource = fn => { source = fn; };
export function photo(name, { srgb = true, repeat = true } = {}) {
    if (cache.has(name)) return cache.get(name);
    const texture = new TextureLoader(manager).load(source(name));
    if (srgb) texture.colorSpace = SRGBColorSpace;
    if (repeat) texture.wrapS = texture.wrapT = RepeatWrapping;
    texture.anisotropy = 8;
    cache.set(name, texture);
    return texture;
}
export const photosReady = () => new Promise(resolve => { manager.onLoad = resolve; setTimeout(resolve, 15000); });

// Breaks up repetition with a second scale of the photo and slow tonal drift; walls also gather dirt low down.
export function natural(material, kind = 'ground') {
    material.onBeforeCompile = shader => {
        shader.vertexShader = shader.vertexShader.replace('#include <common>', '#include <common>\nvarying vec3 vSpot;').replace('#include <begin_vertex>', '#include <begin_vertex>\nvSpot = (modelMatrix * vec4(position, 1.0)).xyz;');
        shader.fragmentShader = shader.fragmentShader.replace('#include <common>', `#include <common>
            varying vec3 vSpot;
            float spotHash(vec2 p) { return fract(sin(dot(p, vec2(127.1, 311.7))) * 43758.5453); }
            float spotNoise(vec2 p) { vec2 i = floor(p), f = fract(p); f = f * f * (3.0 - 2.0 * f); return mix(mix(spotHash(i), spotHash(i + vec2(1, 0)), f.x), mix(spotHash(i + vec2(0, 1)), spotHash(i + vec2(1, 1)), f.x), f.y); }`)
            .replace('#include <map_fragment>', kind === 'stain' ? `#include <map_fragment>
                vec2 along = vec2(vSpot.x + vSpot.z, vSpot.y);
                diffuseColor.rgb *= 0.96 + 0.07 * spotNoise(along * 0.35) - 0.06 * spotNoise(vec2(along.x * 3.0, along.y * 0.25));
                diffuseColor.rgb *= mix(vec3(0.74, 0.7, 0.64), vec3(1.0), smoothstep(0.1, 1.3, vSpot.y + spotNoise(along * 1.4) * 0.8));` : `
                vec4 fine = texture2D(map, vMapUv), broad = texture2D(map, vMapUv.yx * 0.31 + 0.37);
                float drift = spotNoise(vSpot.xz * 0.11);
                diffuseColor *= mix(fine, broad, smoothstep(0.3, 0.75, drift) * 0.6);
                diffuseColor.rgb *= 0.8 + 0.24 * spotNoise(vSpot.xz * 0.045) + 0.16 * spotNoise(vSpot.xz * 0.5);`);
    };
    material.customProgramCacheKey = () => `natural-${kind}`;
    return material;
}
let seed = 81;
export const random = () => { seed = (seed * 16807) % 2147483647; return (seed - 1) / 2147483646; };

export function canvasTexture(width, height, draw, repeat = false) {
    const canvas = document.createElement('canvas');
    canvas.width = width; canvas.height = height;
    draw(canvas.getContext('2d'), width, height);
    const texture = new CanvasTexture(canvas);
    texture.colorSpace = SRGBColorSpace;
    texture.anisotropy = 8;
    if (repeat) texture.wrapS = texture.wrapT = RepeatWrapping;
    return texture;
}

const patterns = {
    marble: (c, w, h) => {
        c.fillStyle = '#eeebe4'; c.fillRect(0, 0, w, h);
        for (let i = 0; i < 16; i++) {
            c.strokeStyle = `rgba(150,140,128,${0.1 + random() * 0.25})`; c.lineWidth = 0.6 + random() * 1.6; c.beginPath();
            let x = random() * w, y = random() * h; c.moveTo(x, y);
            for (let k = 0; k < 6; k++) { x += (random() - 0.3) * 60; y += (random() - 0.5) * 50; c.lineTo(x, y); }
            c.stroke();
        }
        c.strokeStyle = '#a9a49b'; c.lineWidth = 2; c.strokeRect(0, 0, w, h);
    },
    brick: (c, w, h) => {
        c.fillStyle = '#d9dcc4'; c.fillRect(0, 0, w, h);
        for (let y = 0; y < 8; y++) for (let x = -1; x < 4; x++) {
            c.fillStyle = ['#e6e8d6', '#dfe2cd', '#e9ebda'][Math.floor(random() * 3)];
            c.fillRect((x + (y % 2) / 2) * w / 4 + 1, y * h / 8 + 1, w / 4 - 2, h / 8 - 2);
        }
    },
    wallpaper: (c, w, h) => { c.fillStyle = '#e2d8c6'; c.fillRect(0, 0, w, h); for (let i = 0; i < 240; i++) { c.fillStyle = random() > 0.5 ? 'rgba(190,176,152,.35)' : 'rgba(246,240,226,.5)'; c.beginPath(); c.ellipse(random() * w, random() * h, 5 + random() * 12, 3 + random() * 6, random() * 3, 0, 7); c.fill(); } },
};

export function createMaterials() {
    const m = {};
    const add = (name, options, { tile = 0, indoor = false, wall = false, age = null } = {}) => {
        const { pattern, image, flat, ...rest } = options;
        if (image) rest.map = photo(image);
        if (image && !flat) { rest.normalMap = photo(`${image}-n`, { srgb: false }); }
        if (pattern) rest.map = canvasTexture(256, 256, patterns[pattern], true);
        const material = new MeshStandardMaterial({ roughness: 0.85, metalness: 0, vertexColors: true, ...rest });
        material.name = name;
        material.userData.tile = tile;
        if (indoor) lampLit(material, wall);
        if (age) natural(material, age);
        m[name] = material;
    };
    // Outdoors
    add('asphalt', { image: 'asphalt', roughness: 0.95 }, { tile: 5, age: 'ground' });
    add('grass', { image: 'grass', color: '#dfe2d2', roughness: 1 }, { tile: 3.4, age: 'ground' });
    add('facade', { image: 'plaster', color: '#a5d9e6', roughness: 0.9 }, { tile: 4, age: 'stain' });
    add('roof', { image: 'profile', color: '#a32a36', roughness: 0.5, metalness: 0.2, side: DoubleSide }, { tile: 1.5, age: 'ground' });
    m.roof.normalScale.setScalar(2.5);
    add('earth', { image: 'earth', roughness: 1 }, { tile: 6, age: 'ground' });
    add('paving', { image: 'pavement', roughness: 0.92 }, { tile: 2.4, age: 'ground' });
    add('tarmac', { image: 'asphalt', color: '#a9a9ad', roughness: 0.95 }, { tile: 6, age: 'ground' });
    for (const [name, color, roughness] of [
        ['plinth', '#8a4c38', 0.9], ['trim', '#f2f6f5', 0.7], ['cornice', '#c9d2d2', 0.5], ['curb', '#e9e8e2', 0.9], ['paint', '#f7f5ec', 0.8],
        ['stone', '#a9a59d', 0.8], ['metal', '#33454f', 0.45], ['pipe', '#7c2a31', 0.5], ['bench', '#8d5637', 0.7],
        ['clay', '#bd6a4f', 0.95], ['turfA', '#3f9250', 1], ['turfB', '#5bad66', 1], ['blueCourt', '#3a7fa6', 0.9], ['court', '#2f7a74', 0.9], ['white', '#ffffff', 0.6],
    ]) add(name, { color, roughness });
    add('canopy', { color: '#5b4632', roughness: 0.25, transparent: true, opacity: 0.72, side: DoubleSide });
    add('pvcPaint', { color: '#f4f7f7', roughness: 0.35 });
    // Indoors
    add('marble', { pattern: 'marble', roughness: 0.16 }, { tile: 1.2, indoor: true });
    add('redFloor', { color: '#97432c', roughness: 0.32 }, { indoor: true });
    add('parquet', { image: 'parquet', roughness: 0.4 }, { tile: 1.8, indoor: true });
    add('gymWall', { pattern: 'brick' }, { tile: 1.6, indoor: true, wall: true });
    add('wallpaper', { pattern: 'wallpaper' }, { tile: 2.4, indoor: true, wall: true });
    for (const [name, color, roughness, wall] of [
        ['wall', '#efebe0', 0.9, true], ['gold', '#c08a2e', 0.35, true], ['beige', '#e4c79a', 0.9, true], ['ceiling', '#f1efe8', 0.9],
        ['black', '#15191d', 0.18], ['wood', '#5a2a1b', 0.4], ['desk', '#cfa36c', 0.55], ['cream', '#eadfbd', 0.35], ['steel', '#a7adb0', 0.35],
        ['seat', '#262f3a', 0.8], ['curtain', '#7fae6e', 0.95], ['board', '#1f5b46', 0.7], ['leaf', '#3f8a45', 0.8], ['pot', '#f0f0ea', 0.6],
        ['iron', '#2b2623', 0.5], ['mat', '#b0304a', 0.9], ['plastic', '#fafcfb', 0.5],
        ['red', '#d5303c', 0.6], ['purple', '#7a4fa8', 0.6], ['blue', '#2d8fd0', 0.6], ['green', '#3aa05a', 0.6], ['yellow', '#f0bd35', 0.6],
    ]) add(name, { color, roughness }, { indoor: true, wall });
    for (const [name, image, tile, roughness, color] of [['oak', 'oak', 1.1, 0.4, '#ffffff'], ['cherry', 'oak', 1.1, 0.4, '#b88d70'], ['barWood', 'oak', 0.9, 0.5, '#f0d3a2'], ['laminate', 'laminate', 1.5, 0.3, '#ffffff'], ['redWood', 'laminate', 1.6, 0.22, '#ffb489']]) add(name, { image, flat: true, color, roughness }, { tile, indoor: true });
    for (const [name, color, roughness, wall] of [
        ['cream2', '#f3dfc0', 0.85, true], ['tan', '#dcb98d', 0.85], ['tileGrey', '#cbc7bb', 0.16], ['stageTop', '#bdb5a0', 0.35], ['ceilingWarm', '#f1e4c9', 0.9], ['classLow', '#ead9b9', 0.85, true], ['lino', '#b58d62', 0.2], ['skirt', '#4a2a1c', 0.5],
        ['gilt', '#c49a3c', 0.35], ['brassy', '#c7a24f', 0.3], ['granite', '#8d8982', 0.45], ['graniteDark', '#3b3a3a', 0.4], ['blush', '#ecd3cb', 0.95], ['cocoa', '#6d4a3a', 0.95], ['leafGreen', '#5fbf3f', 0.5],
        ['gymWhite', '#eef0ea', 0.9, true], ['gymGreen', '#d3dcb4', 0.85, true], ['gymLime', '#eeefc6', 0.9, true], ['boardGreen', '#6fb63a', 0.45], ['magenta', '#a02a72', 0.8], ['pipeWhite', '#e8e9e4', 0.5], ['tambour', '#f2e2a8', 0.85, true], ['foyerBlue', '#d3e6e6', 0.85, true],
    ]) add(name, { color, roughness }, { indoor: true, wall });
    add('netting', { color: '#f4f4f0', transparent: true, opacity: 0.45, side: DoubleSide }, { indoor: true });
    m.brass = new MeshStandardMaterial({ color: '#c8a24c', roughness: 0.25, metalness: 0.8 });
    m.pvc = new MeshStandardMaterial({ color: '#f7f9f9', roughness: 0.35, emissive: '#ffffff', emissiveIntensity: 0.12 });
    m.doorGlass = new MeshStandardMaterial({ color: '#cfe4ea', roughness: 0.03, metalness: 0.1, transparent: true, opacity: 0.22, depthWrite: false, side: DoubleSide });
    m.blush.side = m.cocoa.side = DoubleSide;
    m.curtain.side = DoubleSide;
    m.leaf.side = DoubleSide;

    m.glass = new MeshStandardMaterial({ color: '#cfe8f0', roughness: 0.04, metalness: 0.1, transparent: true, opacity: 0.16, depthWrite: false });
    m.paneDark = new MeshStandardMaterial({ color: '#33505f', roughness: 0.08, metalness: 0.55 });
    m.paneLit = new MeshStandardMaterial({ color: '#4a6470', roughness: 0.12, metalness: 0.3, emissive: '#ffc777', emissiveIntensity: 0 });
    m.lamp = new MeshStandardMaterial({ color: '#ffffff', emissive: '#fff1d2', emissiveIntensity: 1 });
    m.streetLamp = new MeshStandardMaterial({ color: '#f5f3e8', emissive: '#ffd894', emissiveIntensity: 0 });
    m.led = new MeshStandardMaterial({ color: '#dfeef2', emissive: '#6fd2ff', emissiveIntensity: 0 });
    m.letters = new MeshStandardMaterial({ color: '#c79a45', roughness: 0.35, metalness: 0.6, emissive: '#ffb84d', emissiveIntensity: 0 });
    return m;
}

export function lampLit(material, wall = false) {
    material.onBeforeCompile = shader => {
        shader.uniforms.uGlow = glow;
        shader.vertexShader = shader.vertexShader
            .replace('#include <common>', '#include <common>\nvarying float vWorldY;')
            .replace('#include <begin_vertex>', '#include <begin_vertex>\nvWorldY = (modelMatrix * vec4(position, 1.0)).y;');
        shader.fragmentShader = shader.fragmentShader
            .replace('#include <common>', '#include <common>\nuniform float uGlow;\nvarying float vWorldY;')
            .replace('#include <emissivemap_fragment>', `#include <emissivemap_fragment>
                ${wall ? 'diffuseColor.rgb *= 0.74 + 0.26 * smoothstep(0.0, 1.1, vWorldY);' : ''}
                totalEmissiveRadiance += diffuseColor.rgb * uGlow;`)
            // Sky light barely reaches a room; without this every wall washes out.
            .replace('#include <aomap_fragment>', '#include <aomap_fragment>\nreflectedLight.indirectDiffuse *= 0.3;\nreflectedLight.indirectSpecular *= 0.45;');
    };
    material.customProgramCacheKey = () => (wall ? 'lamp-wall' : 'lamp');
    return material;
}

export function pictureMaterial(name) {
    return lampLit(new MeshStandardMaterial({ map: photo(name, { repeat: false }), roughness: 0.6 }));
}

export function drawingMaterial(width, height, draw, options = {}) {
    const { indoor = false, basic = false, ...rest } = options;
    const map = canvasTexture(width, height, draw);
    if (basic) return new MeshBasicMaterial({ map, ...rest });
    const material = new MeshStandardMaterial({ map, roughness: 0.7, ...rest });
    return indoor ? lampLit(material) : material;
}

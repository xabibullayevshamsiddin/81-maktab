import {
    CanvasTexture, DoubleSide, MeshBasicMaterial, MeshStandardMaterial, RepeatWrapping, SRGBColorSpace, TextureLoader,
} from 'three';

// Share of a surface's own colour that lamps and bounced light give it indoors.
export const glow = { value: 0.3 };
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

function speckle(c, w, h, count, colors, size = 2) {
    for (let i = 0; i < count; i++) {
        c.fillStyle = colors[Math.floor(random() * colors.length)];
        c.fillRect(random() * w, random() * h, size * random() + 0.5, size * random() + 0.5);
    }
}

const patterns = {
    asphalt: (c, w, h) => { c.fillStyle = '#8b847e'; c.fillRect(0, 0, w, h); speckle(c, w, h, 5000, ['#9b948d', '#7b746e', '#a39c94', '#716b66'], 3); },
    grass: (c, w, h) => { c.fillStyle = '#587c3e'; c.fillRect(0, 0, w, h); speckle(c, w, h, 6000, ['#668c48', '#4c6e35', '#6f9650', '#456430'], 5); },
    facade: (c, w, h) => { c.fillStyle = '#9fd2df'; c.fillRect(0, 0, w, h); speckle(c, w, h, 1800, ['#a8d8e4', '#97cad8'], 4); },
    roof: (c, w, h) => {
        c.fillStyle = '#8f2632'; c.fillRect(0, 0, w, h);
        for (let x = 0; x < w; x += w / 4) {
            c.fillStyle = '#a93b45'; c.fillRect(x, 0, w / 32, h);
            c.fillStyle = '#6a1a24'; c.fillRect(x + w / 32, 0, w / 32, h);
        }
    },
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
    parquet: (c, w, h) => {
        for (let y = 0; y < 8; y++) for (let x = 0; x < 2; x++) {
            c.fillStyle = ['#8c5a35', '#935f39', '#855432', '#9a6640'][Math.floor(random() * 4)];
            c.fillRect((x + (y % 2) / 2) * w / 2, y * h / 8, w / 2 - 1, h / 8 - 1);
            if (y % 2 && x) c.fillRect(0, y * h / 8, w / 4 - 1, h / 8 - 1);
        }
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
    const add = (name, options, { tile = 0, indoor = false, wall = false } = {}) => {
        const { pattern, ...rest } = options;
        if (pattern) rest.map = canvasTexture(256, 256, patterns[pattern], true);
        const material = new MeshStandardMaterial({ roughness: 0.85, metalness: 0, vertexColors: true, ...rest });
        material.name = name;
        material.userData.tile = tile;
        if (indoor) lampLit(material, wall);
        m[name] = material;
    };
    // Outdoors
    add('asphalt', { pattern: 'asphalt', roughness: 0.95 }, { tile: 6 });
    add('grass', { pattern: 'grass', roughness: 1 }, { tile: 7 });
    add('facade', { pattern: 'facade', roughness: 0.9 }, { tile: 5 });
    add('roof', { pattern: 'roof', roughness: 0.45, metalness: 0.25, side: DoubleSide }, { tile: 1.6 });
    for (const [name, color, roughness] of [
        ['plinth', '#8a4c38', 0.9], ['trim', '#f2f6f5', 0.7], ['cornice', '#c9d2d2', 0.5], ['curb', '#e9e8e2', 0.9], ['paint', '#f7f5ec', 0.8],
        ['paving', '#cdbfb2', 0.9], ['stone', '#a9a59d', 0.8], ['metal', '#33454f', 0.45], ['pipe', '#7c2a31', 0.5], ['bench', '#8d5637', 0.7],
        ['clay', '#bd6a4f', 0.95], ['turfA', '#3f9250', 1], ['turfB', '#5bad66', 1], ['blueCourt', '#3a7fa6', 0.9], ['court', '#2f7a74', 0.9], ['tarmac', '#55585c', 0.95], ['earth', '#a89f86', 1], ['white', '#ffffff', 0.6],
    ]) add(name, { color, roughness });
    // Indoors
    add('marble', { pattern: 'marble', roughness: 0.16 }, { tile: 1.2, indoor: true });
    add('redFloor', { color: '#97432c', roughness: 0.32 }, { indoor: true });
    add('parquet', { pattern: 'parquet', roughness: 0.4 }, { tile: 1.6, indoor: true });
    add('gymWall', { pattern: 'brick' }, { tile: 1.6, indoor: true, wall: true });
    add('wallpaper', { pattern: 'wallpaper' }, { tile: 2.4, indoor: true, wall: true });
    for (const [name, color, roughness, wall] of [
        ['wall', '#efebe0', 0.9, true], ['gold', '#c08a2e', 0.35, true], ['beige', '#e4c79a', 0.9, true], ['ceiling', '#f1efe8', 0.9],
        ['black', '#15191d', 0.18], ['wood', '#5a2a1b', 0.4], ['desk', '#cfa36c', 0.55], ['cream', '#eadfbd', 0.35], ['steel', '#a7adb0', 0.35],
        ['seat', '#262f3a', 0.8], ['curtain', '#7fae6e', 0.95], ['board', '#1f5b46', 0.7], ['leaf', '#3f8a45', 0.8], ['pot', '#f0f0ea', 0.6],
        ['iron', '#2b2623', 0.5], ['mat', '#b0304a', 0.9], ['plastic', '#fafcfb', 0.5],
        ['red', '#d5303c', 0.6], ['purple', '#7a4fa8', 0.6], ['blue', '#2d8fd0', 0.6], ['green', '#3aa05a', 0.6], ['yellow', '#f0bd35', 0.6],
    ]) add(name, { color, roughness }, { indoor: true, wall });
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

export function pictureMaterial(url) {
    const map = new TextureLoader().load(url);
    map.colorSpace = SRGBColorSpace;
    map.anisotropy = 8;
    return lampLit(new MeshStandardMaterial({ map, roughness: 0.6 }));
}

export function drawingMaterial(width, height, draw, options = {}) {
    const { indoor = false, basic = false, ...rest } = options;
    const map = canvasTexture(width, height, draw);
    if (basic) return new MeshBasicMaterial({ map, ...rest });
    const material = new MeshStandardMaterial({ map, roughness: 0.7, ...rest });
    return indoor ? lampLit(material) : material;
}

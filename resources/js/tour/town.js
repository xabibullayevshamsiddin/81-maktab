import { BoxGeometry, BufferAttribute, BufferGeometry, Color, Mesh, MeshStandardMaterial } from 'three';
import { insideParcel } from './layout.js';
import { canvasTexture, natural, photo, random } from './materials.js';

// Collects textured quads; one mesh per material and part of town.
class Mass {
    constructor(root, materials) { this.root = root; this.materials = materials; this.bins = new Map(); this.key = ''; }
    at(x, z, angle, zone) { this.x = x; this.z = z; this.c = Math.cos(angle); this.s = Math.sin(angle); this.key = zone; return this; }
    quad(name, points, color = '#ffffff', tile = 2, flipUv = false) {
        const key = `${name}|${this.key}`; if (!this.bins.has(key)) this.bins.set(key, { position: [], uv: [], color: [] });
        const bin = this.bins.get(key), [a, b, , d] = points, u = Math.hypot(b[0] - a[0], b[1] - a[1], b[2] - a[2]) / tile, v = Math.hypot(d[0] - a[0], d[1] - a[1], d[2] - a[2]) / tile;
        const uvs = flipUv ? [[0, 0], [0, u], [v, u], [v, 0]] : [[0, 0], [u, 0], [u, v], [0, v]], tint = new Color(color), shift = random();
        for (const i of [0, 1, 2, 0, 2, 3]) { const p = points[i]; bin.position.push(this.x + p[0] * this.c + p[2] * this.s, p[1], this.z - p[0] * this.s + p[2] * this.c); bin.uv.push(uvs[i][0] + shift, uvs[i][1]); bin.color.push(tint.r, tint.g, tint.b); }
    }
    walls(name, x0, x1, y0, y1, z0, z1, color, tile) {
        this.quad(name, [[x0, y0, z1], [x1, y0, z1], [x1, y1, z1], [x0, y1, z1]], color, tile); this.quad(name, [[x1, y0, z0], [x0, y0, z0], [x0, y1, z0], [x1, y1, z0]], color, tile);
        this.quad(name, [[x1, y0, z1], [x1, y0, z0], [x1, y1, z0], [x1, y1, z1]], color, tile); this.quad(name, [[x0, y0, z0], [x0, y0, z1], [x0, y1, z1], [x0, y1, z0]], color, tile);
    }
    box(name, x0, x1, y0, y1, z0, z1, color, tile) { this.walls(name, x0, x1, y0, y1, z0, z1, color, tile); this.quad(name, [[x0, y1, z1], [x1, y1, z1], [x1, y1, z0], [x0, y1, z0]], color, tile); }
    build() {
        for (const [key, bin] of this.bins) {
            const g = new BufferGeometry(); g.setAttribute('position', new BufferAttribute(new Float32Array(bin.position), 3)); g.setAttribute('uv', new BufferAttribute(new Float32Array(bin.uv), 2)); g.setAttribute('color', new BufferAttribute(new Float32Array(bin.color), 3)); g.computeVertexNormals();
            const [name, zone] = key.split('|'), item = new Mesh(g, this.materials[name]); item.receiveShadow = zone.endsWith('near'); item.castShadow = zone.endsWith('near') && name !== 'glass' && name !== 'lit'; this.root.add(item);
        }
    }
}

const WALLS = ['#cfc4ae', '#bfb298', '#d6cebd', '#b0a088', '#c2bbae', '#bfa686', '#b0b4ae', '#ccb698', '#9c8169'], SLATE = ['#8b8a83', '#77776f', '#99968c', '#69695f', '#857c6d', '#7c6a58'], TIN = ['#7d3a33', '#8c4538', '#5f6f76', '#54705f', '#8d9292', '#6d4437', '#486173', '#9a9d9b'], GATES = ['#2f6f8f', '#3d6b4a', '#7a4a2f', '#4a5a66', '#8a3a33', '#2c5d7c'];
const pick = list => list[Math.floor(random() * list.length)];

function gable(m, x0, x1, z0, z1, y, h, roof, color, wall, over = 0.55) {
    const zm = (z0 + z1) / 2, half = (z1 - z0) / 2, drop = h * over / half;
    m.quad(roof, [[x0 - over, y - drop, z1 + over], [x1 + over, y - drop, z1 + over], [x1 + over, y + h, zm], [x0 - over, y + h, zm]], color, 2.2);
    m.quad(roof, [[x1 + over, y - drop, z0 - over], [x0 - over, y - drop, z0 - over], [x0 - over, y + h, zm], [x1 + over, y + h, zm]], color, 2.2);
    m.quad('wall', [[x1, y, z1], [x1, y, z0], [x1, y + h, zm], [x1, y + h, zm]], wall, 3); m.quad('wall', [[x0, y, z0], [x0, y, z1], [x0, y + h, zm], [x0, y + h, zm]], wall, 3);
}

function pane(m, x, z, out, y = 1.65, w = 1.15, h = 1.25) {
    const s = out > 0 ? 1 : -1, put = (name, k, dw, dh) => m.quad(name, [[x - s * (w / 2 + dw), y - h / 2 - dh, z + out * k], [x + s * (w / 2 + dw), y - h / 2 - dh, z + out * k], [x + s * (w / 2 + dw), y + h / 2 + dh, z + out * k], [x - s * (w / 2 + dw), y + h / 2 + dh, z + out * k]], '#ffffff', 1);
    put('frame', 0.03, 0.09, 0.09); put(random() < 0.4 ? 'lit' : 'glass', 0.05, 0, 0); m.quad('frame', [[x - 0.03 * s, y - h / 2, z + out * 0.07], [x + 0.03 * s, y - h / 2, z + out * 0.07], [x + 0.03 * s, y + h / 2, z + out * 0.07], [x - 0.03 * s, y + h / 2, z + out * 0.07]], '#ffffff', 1);
}

export function buildTown(b) {
    const plain = options => new MeshStandardMaterial({ vertexColors: true, roughness: 0.92, side: 2, ...options });
    const materials = {
        wall: natural(plain({ map: photo('plaster'), normalMap: photo('plaster-n', { srgb: false }) }), 'stain'),
        slate: natural(plain({ map: photo('slate'), normalMap: photo('slate-n', { srgb: false }) }), 'ground'), tin: natural(plain({ map: photo('metal'), normalMap: photo('metal-n', { srgb: false }), roughness: 0.55, metalness: 0.2 }), 'ground'),
        lot: natural(plain({ map: photo('pavement') }), 'ground'), frame: plain({}), gate: plain({ map: photo('profile'), roughness: 0.5, metalness: 0.3 }),
        glass: new MeshStandardMaterial({ color: '#27343b', roughness: 0.1, metalness: 0.4 }), lit: new MeshStandardMaterial({ color: '#34434b', roughness: 0.15, metalness: 0.2, emissive: '#ffbd6b', emissiveIntensity: 0 }),
    };
    const m = new Mass(b.root, materials), trees = [];
    const diagonal = (x, z) => (x + 49.5) * Math.sin(1.05) - (z - 34) * Math.cos(1.05);
    for (let cx = -420; cx < 470; cx += 17) for (let cz = -420; cz < 440; cz += 15.5) {
        const x = cx + (Math.floor(cz / 62) % 2) * 6, z = cz, away = Math.hypot(x - 25, z), clear = insideParcel(x, z);
        if (clear > -14.5 || Math.abs(z + 57.5) < 16.5 || Math.abs(x - 116) < 15 || Math.abs(diagonal(x, z)) < 14 || away > 430) continue;
        if (z < -84 && z > -122 && x > -105 && x < 80) continue; // apartment blocks stand here
        const near = away < 175, full = away < 235, zone = `${Math.floor(x / 200)}_${Math.floor(z / 200)}_${near ? 'near' : 'far'}`;
        const angle = (Math.abs(diagonal(x, z)) < 40 ? 1.05 : 0) + (random() < 0.4 ? Math.PI / 2 : 0) + (random() - 0.5) * 0.06, wall = pick(WALLS);
        m.at(x, z, angle, zone);
        const w = 10 + random() * 4.5, d = 6.2 + random() * 2.4, h = random() < 0.13 ? 5.6 : 2.9 + random() * 0.5, x0 = -8, z0 = -7.2, tin = random() < 0.45, roof = tin ? 'tin' : 'slate', color = pick(tin ? TIN : SLATE);
        m.walls('wall', x0, x0 + w, 0, h, z0, z0 + d, wall, 3); gable(m, x0, x0 + w, z0, z0 + d, h, 1.5 + random() * 0.7, roof, color, wall);
        // A lower wing closes the courtyard on one side
        const wing = 5 + random() * 3, wx = x0 + 0.1; m.walls('wall', wx, wx + 4.6, 0, 2.6, z0 + d, z0 + d + wing, wall, 3);
        m.quad(random() < 0.5 ? 'slate' : roof, [[wx - 0.4, 2.55, z0 + d + wing + 0.4], [wx + 5.1, 3.5, z0 + d + wing + 0.4], [wx + 5.1, 3.5, z0 + d - 0.3], [wx - 0.4, 2.55, z0 + d - 0.3]], pick(SLATE), 2.2);
        if (full) {
            m.quad('lot', [[-8.2, 0.03, 7.4], [8.2, 0.03, 7.4], [8.2, 0.03, -7.4], [-8.2, 0.03, -7.4]], pick(['#cfc5b4', '#b9ae9b', '#d9d2c4']), 2.4);
            for (let i = 0; i < 3; i++) { pane(m, x0 + 1.6 + i * (w - 2.6) / 2.4, z0 + d, 1); pane(m, x0 + 1.6 + i * (w - 2.6) / 2.4, z0, -1); }
            const fence = pick(['#d8cdb9', '#c3ae92', '#e2dccf', '#b98f70']), tall = 2 + random() * 0.4;
            m.box('wall', -8.3, 8.3, 0, tall, 7.2, 7.45, fence, 3); m.box('wall', 8.1, 8.35, 0, tall, -7.4, 7.4, fence, 3); m.box('wall', -8.35, -8.1, 0, tall, 0, 7.4, fence, 3);
            m.quad('gate', [[1.6, 0.05, 7.5], [4.8, 0.05, 7.5], [4.8, tall + 0.25, 7.5], [1.6, tall + 0.25, 7.5]], pick(GATES), 1.4); m.quad('gate', [[8.4, 0.05, 1.4], [8.4, 0.05, -1.8], [8.4, tall + 0.25, -1.8], [8.4, tall + 0.25, 1.4]], pick(GATES), 1.4);
        }
        const count = random() < 0.75 ? 1 + (random() < 0.45) : 0;
        for (let i = 0; i < count; i++) { const tx = 3.5 + random() * 4, tz = 1 + random() * 5 - i * 5; trees.push({ x: x + tx * m.c + tz * m.s, z: z - tx * m.s + tz * m.c, s: 0.95 + random() * 0.8 }); }
    }
    m.build();
    apartments(b);
    b.houseLight = materials.lit;
    return trees;
}

function apartments(b) {
    const face = lit => (c, w, h) => {
        c.fillStyle = lit ? '#000' : '#c9c3b6'; c.fillRect(0, 0, w, h); const cw = w / 18, ch = h / 9;
        for (let y = 0; y < 9; y++) for (let x = 0; x < 18; x++) {
            const px = x * cw, py = y * ch, balcony = x % 6 === 2 || x % 6 === 3;
            if (!lit) { c.fillStyle = `rgba(${random() < 0.5 ? '90,80,66' : '255,250,238'},${random() * 0.13})`; c.fillRect(px, py, cw, ch); c.strokeStyle = 'rgba(70,64,56,.55)'; c.lineWidth = 2; c.strokeRect(px, py, cw, ch); }
            if (lit && random() > 0.4) continue;
            const glass = lit ? pick(['#ffc877', '#ffe0a6', '#ffd48e', '#cfe0ff']) : pick(['#4a5c66', '#3b4b55', '#5d707a', '#39464e']);
            if (balcony) { if (!lit) { c.fillStyle = pick(['#e9e6de', '#d7cfc0', '#b9c6cb', '#e4dccb']); c.fillRect(px + 3, py + ch * 0.18, cw - 6, ch * 0.8); c.fillStyle = 'rgba(0,0,0,.22)'; c.fillRect(px + 3, py + ch * 0.12, cw - 6, ch * 0.07); } c.fillStyle = glass; c.fillRect(px + 7, py + ch * 0.24, cw - 14, ch * 0.34); if (!lit) { c.fillStyle = '#e9e6de'; for (let k = 1; k < 4; k++) c.fillRect(px + 7 + k * (cw - 14) / 4, py + ch * 0.24, 2, ch * 0.34); } }
            else { if (!lit) { c.fillStyle = '#efece4'; c.fillRect(px + cw * 0.2, py + ch * 0.22, cw * 0.6, ch * 0.52); } c.fillStyle = glass; c.fillRect(px + cw * 0.25, py + ch * 0.26, cw * 0.5, ch * 0.44); if (!lit) { c.fillStyle = '#efece4'; c.fillRect(px + cw * 0.52, py + ch * 0.26, 2.5, ch * 0.44); if (random() < 0.28) { c.fillStyle = '#e4e4e0'; c.fillRect(px + cw * 0.22, py + ch * 0.8, cw * 0.32, ch * 0.13); } } }
        }
        if (!lit) for (let i = 0; i < 26; i++) { const x = random() * w, g = c.createLinearGradient(0, 0, 0, h * (0.3 + random() * 0.7)); g.addColorStop(0, 'rgba(60,52,42,.2)'); g.addColorStop(1, 'rgba(60,52,42,0)'); c.fillStyle = g; c.fillRect(x, 0, 4 + random() * 16, h); }
    };
    b.neighbourGlass = new MeshStandardMaterial({ map: canvasTexture(2048, 1024, face(false)), emissiveMap: canvasTexture(2048, 1024, face(true)), emissive: '#ffffff', emissiveIntensity: 0, roughness: 0.85 });
    const side = natural(new MeshStandardMaterial({ map: photo('plaster'), color: '#bfb8aa', roughness: 0.95 }), 'stain'), top = new MeshStandardMaterial({ color: '#7d7a74', roughness: 1 });
    for (const [x, z, a] of [[-78, -98, 0.05], [-14, -108, -0.04], [48, -98, 0], [178, 66, 1.45], [-148, -52, 1.52], [-60, -180, 0.02], [30, -186, 0]]) {
        const add = (geometry, material, ox, oy, oz) => { const item = new Mesh(geometry, material); item.position.set(x + ox * Math.cos(a) + oz * Math.sin(a), oy, z - ox * Math.sin(a) + oz * Math.cos(a)); item.rotation.y = a; b.root.add(item); };
        add(new BoxGeometry(52, 27, 12), [side, side, top, top, b.neighbourGlass, b.neighbourGlass], 0, 13.5, 0); add(new BoxGeometry(52.6, 0.9, 12.6), side, 0, 27.3, 0);
        for (const ox of [-17, 0, 17]) { add(new BoxGeometry(4, 2.6, 5), side, ox, 29, 0); add(new BoxGeometry(3.4, 0.25, 2.2), top, ox, 2.8, 7); }
    }
}

// Render the authored geometry offline. No browser, network request or WebGL is needed.
import { copyFileSync, mkdirSync, writeFileSync } from 'node:fs';
import { deflateSync } from 'node:zlib';
import { DoubleSide, OrthographicCamera, Vector3 } from 'three';
import { createCampus } from '../resources/js/campus-model.js';

const width = 960, height = 800, scale = 2;
const w = width * scale, h = height * scale;
const pixels = new Uint8Array(w * h * 4);
const depths = new Float32Array(w * h).fill(Infinity);
const model = createCampus(false);
model.animateFlag(0);
model.root.updateMatrixWorld(true);
const size = Math.max(16.4, 23.8 / (width / height));
const camera = new OrthographicCamera(-size * width / height / 2, size * width / height / 2, size / 2, -size / 2, 0.1, 100);
camera.position.set(Math.sin(0.58) * 24, 15, Math.cos(0.58) * 24);
camera.lookAt(0, 1.1, 0);
camera.updateMatrixWorld(true);
const towardCamera = camera.position.clone().sub(new Vector3(0, 1.1, 0)).normalize();
const light = new Vector3(-7, 13, 10).normalize();
const faces = [], labels = [];
const project = point => {
    const p = point.clone().project(camera);
    return [(p.x + 1) * w / 2, (1 - p.y) * h / 2, p.z];
};
model.root.traverse(item => {
    if (!item.isMesh) return;
    const geometry = item.geometry, positions = geometry.attributes.position, index = geometry.index;
    const count = index ? index.count : positions.count;
    for (let i = 0; i < count; i += 3) {
        const points = [0, 1, 2].map(k => new Vector3().fromBufferAttribute(positions, index ? index.getX(i + k) : i + k).applyMatrix4(item.matrixWorld));
        const normal = points[1].clone().sub(points[0]).cross(points[2].clone().sub(points[0])).normalize();
        if (normal.dot(towardCamera) <= 0) {
            if (item.material.side !== DoubleSide) continue;
            normal.negate();
        }
        const shade = 0.65 + Math.max(0, normal.dot(light)) * 0.65;
        const color = item.material.color.clone().multiplyScalar(shade).convertLinearToSRGB();
        const rgb = ['r', 'g', 'b'].map(channel => Math.round(Math.min(1, Math.max(0, color[channel])) * 255));
        const screen = points.map(project);
        faces.push({ points: screen, depth: screen.reduce((sum, p) => sum + p[2], 0) / 3, rgb });
    }
    if (item.userData.posterText) labels.push(item);
});

// A soft contact shadow beneath the miniature, on a transparent background.
for (let y = 0; y < h; y++) {
    for (let x = 0; x < w; x++) {
        const distance = ((x - w * 0.51) / (w * 0.34)) ** 2 + ((y - h * 0.76) / (h * 0.055)) ** 2;
        const alpha = Math.round(Math.exp(-distance * 2.6) * 45);
        if (alpha < 1) continue;
        const offset = (y * w + x) * 4;
        pixels.set([27, 56, 67, alpha], offset);
    }
}
function triangle(points, rgb) {
    const [a, b, c] = points;
    const denominator = (b[1] - c[1]) * (a[0] - c[0]) + (c[0] - b[0]) * (a[1] - c[1]);
    if (Math.abs(denominator) < 0.00001) return;
    const dzdx = ((b[1] - c[1]) * (a[2] - c[2]) + (c[1] - a[1]) * (b[2] - c[2])) / denominator;
    const dzdy = ((c[0] - b[0]) * (a[2] - c[2]) + (a[0] - c[0]) * (b[2] - c[2])) / denominator;
    const intercept = a[2] - dzdx * a[0] - dzdy * a[1];
    const minY = Math.max(0, Math.floor(Math.min(...points.map(p => p[1]))));
    const maxY = Math.min(h - 1, Math.ceil(Math.max(...points.map(p => p[1]))));
    for (let y = minY; y <= maxY; y++) {
        const intersections = [], line = y + 0.5;
        for (let edge = 0; edge < 3; edge++) {
            const a = points[edge], b = points[(edge + 1) % 3];
            if ((a[1] <= line && b[1] > line) || (b[1] <= line && a[1] > line)) {
                intersections.push(a[0] + (line - a[1]) / (b[1] - a[1]) * (b[0] - a[0]));
            }
        }
        if (intersections.length < 2) continue;
        const left = Math.max(0, Math.ceil(Math.min(...intersections) - 0.5));
        const right = Math.min(w - 1, Math.floor(Math.max(...intersections) - 0.5));
        for (let x = left; x <= right; x++) {
            const pixelIndex = y * w + x;
            const depth = dzdx * (x + 0.5) + dzdy * line + intercept;
            if (depth > depths[pixelIndex] + 0.000001) continue;
            depths[pixelIndex] = depth;
            const offset = pixelIndex * 4;
            pixels[offset] = rgb[0]; pixels[offset + 1] = rgb[1]; pixels[offset + 2] = rgb[2]; pixels[offset + 3] = 255;
        }
    }
}
faces.sort((a, b) => b.depth - a.depth).forEach(face => triangle(face.points, face.rgb));

// Small deterministic lettering for the two signs in the static rendering.
const font = {
    '8': ['01110','10001','10001','01110','10001','10001','01110'],
    '1': ['00100','01100','00100','00100','00100','00100','01110'],
    '-': ['00000','00000','00000','11111','00000','00000','00000'],
    I: ['11111','00100','00100','00100','00100','00100','11111'],
    D: ['11110','10001','10001','10001','10001','10001','11110'],
    U: ['10001','10001','10001','10001','10001','10001','01110'],
    M: ['10001','11011','10101','10101','10001','10001','10001'],
};
for (const sign of labels) {
    const text = sign.userData.posterText;
    const cell = Math.min(sign.geometry.parameters.width * 0.85 / (text.length * 6), sign.geometry.parameters.height * 0.78 / 7);
    const startX = -text.length * 6 * cell / 2;
    [...text].forEach((letter, n) => {
        font[letter]?.forEach((row, y) => [...row].forEach((pixel, x) => {
            if (pixel !== '1') return;
            const left = startX + (n * 6 + x) * cell, top = cell * 3.5 - y * cell;
            const p = [[left, top], [left, top - cell], [left + cell, top - cell], [left + cell, top]]
                .map(([px, py]) => project(new Vector3(px, py, 0.01).applyMatrix4(sign.matrixWorld)));
            triangle([p[0], p[1], p[2]], [250, 253, 255]);
            triangle([p[0], p[2], p[3]], [250, 253, 255]);
        }));
    });
}
// Supersampling keeps diagonals and window frames clean at small sizes.
const raw = Buffer.alloc((width * 4 + 1) * height);
for (let y = 0; y < height; y++) {
    const rowStart = y * (width * 4 + 1);
    for (let x = 0; x < width; x++) {
        const totals = [0, 0, 0, 0];
        for (let sy = 0; sy < scale; sy++) for (let sx = 0; sx < scale; sx++) {
            const offset = ((y * scale + sy) * w + x * scale + sx) * 4;
            const a = pixels[offset + 3];
            for (let c = 0; c < 3; c++) totals[c] += pixels[offset + c] * a;
            totals[3] += a;
        }
        const offset = rowStart + 1 + x * 4;
        for (let c = 0; c < 3; c++) raw[offset + c] = totals[3] ? Math.round(totals[c] / totals[3]) : 0;
        raw[offset + 3] = Math.round(totals[3] / (scale * scale));
    }
}
const table = Array.from({ length: 256 }, (_, i) => {
    let value = i;
    for (let k = 0; k < 8; k++) value = value & 1 ? 0xedb88320 ^ (value >>> 1) : value >>> 1;
    return value >>> 0;
});
function chunk(name, data) {
    const type = Buffer.from(name), result = Buffer.alloc(data.length + 12);
    result.writeUInt32BE(data.length, 0); type.copy(result, 4); data.copy(result, 8);
    let crc = 0xffffffff;
    for (const byte of Buffer.concat([type, data])) crc = table[(crc ^ byte) & 255] ^ (crc >>> 8);
    result.writeUInt32BE((crc ^ 0xffffffff) >>> 0, data.length + 8);
    return result;
}
const header = Buffer.alloc(13);
header.writeUInt32BE(width, 0); header.writeUInt32BE(height, 4); header[8] = 8; header[9] = 6;
const png = Buffer.concat([Buffer.from([137,80,78,71,13,10,26,10]), chunk('IHDR', header), chunk('IDAT', deflateSync(raw, { level: 9 })), chunk('IEND', Buffer.alloc(0))]);
mkdirSync('public/temp/img', { recursive: true });
writeFileSync('public/temp/img/about-campus.png', png);
copyFileSync('node_modules/three/LICENSE', 'public/temp/js/about-campus.LICENSE.txt');
model.dispose();
console.log(`Campus fallback: ${width}x${height}, ${Math.round(png.length / 1024)} KB`);

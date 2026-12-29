import { CylinderGeometry, Mesh, PlaneGeometry, TorusGeometry } from 'three';
import { hallX, tall as B } from './layout.js';
import { drawingMaterial, random } from './materials.js';

// The sports hall: six high windows, three deep beams, a blue court inside ochre margins,
// a net across the middle, a green backboard and the taekwondo banner on the tiled wall.
export function gym(b, spots) {
    const x0 = B.x0 + 0.15, x1 = hallX - 0.15, z0 = B.z0 + 0.15, z1 = B.z1 - 0.15, xm = 10, zc = (z0 + z1) / 2, W = x1 - x0, D = z1 - z0;
    const floor = drawingMaterial(2048, Math.round(2048 * D / W), (c, w, h) => {
        const s = w / W, X = x => (x - x0) * s, Z = z => (z - z0) * s;
        c.fillStyle = '#cf8f35'; c.fillRect(0, 0, w, h);
        for (let y = 0; y < h; y += 0.09 * s) { c.fillStyle = `rgba(${random() < 0.5 ? '70,38,8' : '255,214,140'},${0.05 + random() * 0.1})`; c.fillRect(0, y, w, 0.09 * s - 1); }
        const [a, e, n, m] = [x0 + 2.1, x1 - 1.1, z0 + 0.85, z1 - 1.75]; c.fillStyle = '#4b9cc9'; c.fillRect(X(a), Z(n), (e - a) * s, (m - n) * s);
        for (let i = 0; i < 900; i++) { c.fillStyle = `rgba(255,255,255,${random() * 0.05})`; c.fillRect(X(a) + random() * (e - a) * s, Z(n) + random() * (m - n) * s, 20 + random() * 120, 1.5); }
        const line = (color, width) => { c.strokeStyle = color; c.lineWidth = width * s; };
        line('#f3efe2', 0.07); c.strokeRect(X(a), Z(n), (e - a) * s, (m - n) * s); const zm = (n + m) / 2, xc = (a + e) / 2;
        line('#eef1ee', 0.045); c.beginPath(); c.moveTo(X(xc), Z(n)); c.lineTo(X(xc), Z(m)); c.stroke(); c.beginPath(); c.arc(X(xc), Z(zm), 1.8 * s, 0, 7); c.stroke();
        line('#93293a', 0.055); for (const [p, d] of [[a, 1], [e, -1]]) { c.beginPath(); c.arc(X(p + d * 1.2), Z(zm), 5.1 * s, d > 0 ? -1.42 : Math.PI - 1.42, d > 0 ? 1.42 : Math.PI + 1.42); c.stroke(); c.strokeRect(Math.min(X(p), X(p + d * 4.6)), Z(zm - 1.8), 4.6 * s, 3.6 * s); c.beginPath(); c.arc(X(p + d * 4.6), Z(zm), 1.8 * s, 0, 7); c.stroke(); for (const k of [2, 2.9, 3.7]) for (const q of [-1.8, 1.8]) { c.beginPath(); c.moveTo(X(p + d * k), Z(zm + q)); c.lineTo(X(p + d * k), Z(zm + q * 1.14)); c.stroke(); } }
        line('#e0933c', 0.045); c.strokeRect(X(xc - 8), Z(zm - 4.2), 16 * s, 8.4 * s); for (const q of [-3, 3]) { c.beginPath(); c.moveTo(X(xc + q), Z(zm - 4.2)); c.lineTo(X(xc + q), Z(zm + 4.2)); c.stroke(); }
        line('#ecc542', 0.045); c.beginPath(); c.moveTo(X(a), Z(zm)); c.lineTo(X(e), Z(zm)); c.stroke();
    }, { indoor: true, roughness: 0.12 });
    const plane = new Mesh(new PlaneGeometry(W, D), floor); plane.rotation.x = -Math.PI / 2; plane.position.set((x0 + x1) / 2, 0.045, zc); plane.receiveShadow = true; b.root.add(plane);

    // Three deep concrete beams with a small haunch at each wall
    for (const x of [3.4, 9.1, 14.8]) { b.box('gymWhite', x - 0.2, x + 0.2, 6.35, 7.1, z0, z1); b.box('gymWhite', x - 0.2, x + 0.2, 6.05, 6.35, z0, z0 + 0.7); b.box('gymWhite', x - 0.2, x + 0.2, 6.05, 6.35, z1 - 0.7, z1); }
    // Window wall: radiators, pipe and the long rolled mat
    for (const x of [1, 4.5, 8, 11.5, 15, 18.5]) for (let i = 0; i < 17; i++) b.box('plastic', x - 0.85 + i * 0.1, x - 0.775 + i * 0.1, 0.62, 1.16, z0 + 0.04, z0 + 0.14);
    b.box('pipeWhite', x0, x1, 0.5, 0.54, z0 + 0.05, z0 + 0.09); const roll = new CylinderGeometry(0.17, 0.17, 12.5, 14); roll.rotateZ(Math.PI / 2); roll.translate(6.4, 0.25, z0 + 0.36); b.add('mat', roll); b.box('wood', 0.4, 12.6, 0.04, 0.1, z0 + 0.2, z0 + 0.55); b.solid(0, 12.8, z0, z0 + 0.6);

    // Net from wall to wall, its posts stayed to the ceiling
    const net = drawingMaterial(2048, 190, (c, w, h) => { c.clearRect(0, 0, w, h); c.strokeStyle = 'rgba(232,232,226,.95)'; c.lineWidth = 2; for (let x = 0; x <= w; x += 19) { c.beginPath(); c.moveTo(x, 0); c.lineTo(x, h); c.stroke(); } for (let y = 0; y <= h; y += 19) { c.beginPath(); c.moveTo(0, y); c.lineTo(w, y); c.stroke(); } c.fillStyle = '#f7f6f0'; c.fillRect(0, 0, w, 15); c.fillRect(0, h - 6, w, 6); }, { indoor: true, transparent: true, side: 2 });
    b.picture(net, 'z', xm, (z0 + 1 + z1 - 1.3) / 2, 1.96, z1 - 1.3 - z0 - 1, 1, 1);
    for (const z of [z0 + 0.95, z1 - 1.25]) { b.cylinder('steel', xm, 0.04, 2.6, z, 0.055, 0.05); b.cylinder('iron', xm, 2.6, 7.1, z, 0.008, 0.008, 4); b.solid(xm - 0.12, xm + 0.12, z - 0.12, z + 0.12); }

    // End walls: green backboard, hoop, wall bars and stacked mats
    for (const [x, s] of [[x0, 1], [x1, -1]]) {
        const at = (p, q) => [Math.min(x + s * p, x + s * q), Math.max(x + s * p, x + s * q)];
        b.box('boardGreen', ...at(0.8, 0.85), 2.95, 4, zc - 0.9, zc + 0.9); const [f0, f1] = at(0.85, 0.862); for (const [a, c, d, e] of [[2.95, 3.0, -0.9, 0.9], [3.95, 4, -0.9, 0.9], [2.95, 4, -0.9, -0.85], [2.95, 4, 0.85, 0.9], [3.15, 3.19, -0.3, 0.3], [3.56, 3.6, -0.3, 0.3], [3.15, 3.6, -0.3, -0.26], [3.15, 3.6, 0.26, 0.3]]) b.box('plastic', f0, f1, a, c, zc + d, zc + e);
        for (const z of [-0.55, 0.55]) { b.box('steel', ...at(0, 0.8), 3.05, 3.1, zc + z - 0.03, zc + z + 0.03); b.box('steel', ...at(0, 0.8), 3.8, 3.85, zc + z - 0.03, zc + z + 0.03); }
        const hoop = new TorusGeometry(0.23, 0.018, 8, 24); hoop.rotateX(Math.PI / 2); hoop.translate(x + s * 1.14, 3.05, zc); b.add('red', hoop); const string = new CylinderGeometry(0.23, 0.14, 0.42, 12, 1, true); string.translate(x + s * 1.14, 2.83, zc); b.add('netting', string);
    }
    const bars = (x, z) => { for (let y = 0.25; y < 2.75; y += 0.19) b.box('barWood', x - 0.12, x - 0.07, y, y + 0.045, z - 0.48, z + 0.48); for (const k of [-0.5, 0, 0.5]) b.box('barWood', x - 0.12, x, 0.04, 2.8, z + k - 0.03, z + k + 0.03); };
    bars(x1, zc + 3.6); bars(x1, zc + 2.55); b.box('wood', x1 - 0.85, x1 - 0.1, 0.04, 0.95, zc - 4.3, zc - 2.2); for (let i = 0; i < 4; i++) b.box('magenta', x1 - 0.95, x1 - 0.08, 0.96 + i * 0.13, 1.08 + i * 0.13, zc - 4.4 + i * 0.03, zc - 2.1 - i * 0.04); b.solid(x1 - 1, x1, zc - 4.5, zc - 2); b.solid(x1 - 0.2, x1, zc + 2, zc + 4.2);
    b.cylinder('steel', x1 - 1.6, 2, 7.1, z0 + 1.2, 0.02, 0.02, 6);

    // Tiled wall: banner, benches, folded nets
    b.picture(banner(), 'x', z1 - 0.04, 14.6, 2.85, 7.6, 2.75, -1);
    for (const x of [6, 9.6, 13.2, 16.8]) { b.box('barWood', x - 1.55, x + 1.55, 0.36, 0.41, z1 - 0.42, z1 - 0.14); for (const k of [-1.3, 0, 1.3]) b.box('barWood', x + k - 0.04, x + k + 0.04, 0.04, 0.36, z1 - 0.4, z1 - 0.16); } b.solid(4.3, 18.5, z1 - 0.5, z1);
    spots(b, [[6.2, 7.06, zc - 3.5], [6.2, 7.06, zc + 3.5], [12, 7.06, zc - 3.5], [12, 7.06, zc + 3.5], [17.8, 7.06, zc - 3.5], [17.8, 7.06, zc + 3.5]], 0.24);
}

function banner() {
    return drawingMaterial(1792, 648, (c, w, h) => {
        const g = c.createLinearGradient(0, 0, w, h); g.addColorStop(0, '#4a2f86'); g.addColorStop(0.5, '#2e2a6b'); g.addColorStop(1, '#5a2f8a'); c.fillStyle = g; c.fillRect(0, 0, w, h);
        c.lineWidth = 46; for (const [x, y, r, color] of [[90, 40, 260, '#d96aa6'], [90, 40, 170, '#7d58b8'], [w - 60, 70, 300, '#d96aa6'], [w - 60, 70, 200, '#8a64c0'], [w - 260, h, 240, '#6a4aa8']]) { c.strokeStyle = color; c.globalAlpha = 0.75; c.beginPath(); c.arc(x, y, r, 0, 7); c.stroke(); } c.globalAlpha = 1;
        // Flag and two kicking figures as flat shapes
        c.fillStyle = '#31a9d6'; c.beginPath(); c.moveTo(20, 250); c.quadraticCurveTo(240, 170, 560, 200); c.lineTo(560, 262); c.quadraticCurveTo(240, 240, 20, 318); c.fill(); c.fillStyle = '#f4f4f2'; c.beginPath(); c.moveTo(20, 318); c.quadraticCurveTo(240, 240, 560, 262); c.lineTo(560, 312); c.quadraticCurveTo(240, 300, 20, 382); c.fill(); c.fillStyle = '#39a552'; c.beginPath(); c.moveTo(20, 382); c.quadraticCurveTo(240, 300, 560, 312); c.lineTo(560, 366); c.quadraticCurveTo(240, 362, 20, 446); c.fill();
        const body = (x, y, s, tint) => { c.save(); c.translate(x, y); c.scale(s, 1); c.strokeStyle = tint; c.lineCap = 'round'; for (const [lw, pts] of [[78, [[0, 0], [30, 130]]], [40, [[0, -10], [-95, 40], [-40, 85]]], [40, [[10, -10], [110, 30], [175, -20]]], [52, [[30, 130], [170, 90], [300, 20]]], [52, [[30, 130], [-10, 250], [-30, 380]]]]) { c.lineWidth = lw; c.beginPath(); pts.forEach(([a, d], i) => i ? c.lineTo(a, d) : c.moveTo(a, d)); c.stroke(); } c.fillStyle = '#c23a3a'; c.beginPath(); c.arc(-8, -78, 44, 0, 7); c.fill(); c.restore(); };
        body(1390, 330, 0.9, '#eceaf0'); body(330, 330, -0.75, '#f3f1f4');
        c.fillStyle = '#fff'; c.beginPath(); c.arc(w / 2, 118, 92, 0, 7); c.fill(); c.strokeStyle = '#2e2a6b'; c.lineWidth = 9; c.beginPath(); c.arc(w / 2, 118, 76, 0, 7); c.stroke(); c.fillStyle = '#2f9ccc'; c.beginPath(); c.arc(w / 2, 118, 42, 0, 7); c.fill(); c.fillStyle = '#2e2a6b'; c.font = '800 30px Arial'; c.textAlign = 'center'; c.fillText('WT', w / 2, 129);
        c.fillStyle = '#fff'; c.font = '700 40px Arial'; const text = ['WELCOME TO', 'TAEKWONDO', 'MATONAT CUP', 'CHAMPIONSHIPS', 'IN TASHKENT']; c.textAlign = 'right'; text.forEach((t, i) => c.fillText(t, w / 2 - 112, 58 + i * 44)); c.textAlign = 'left'; text.forEach((t, i) => c.fillText(t, w / 2 + 112, 58 + i * 44));
        const tints = ['#c0392b', '#2d6ea8', '#3b3f46', '#c99a2c', '#2f8f56']; for (let y = 0; y < 5; y++) for (let x = 0; x < 6; x++) { c.fillStyle = '#fbfbfd'; c.beginPath(); c.roundRect(w / 2 - 330 + x * 112, 286 + y * 68, 100, 56, 7); c.fill(); c.fillStyle = tints[(x * 2 + y) % 5]; if ((x + y) % 2) { c.beginPath(); c.arc(w / 2 - 280 + x * 112, 314 + y * 68, 16, 0, 7); c.fill(); } else c.fillRect(w / 2 - 312 + x * 112, 306 + y * 68, 64, 15); }
    }, { indoor: true, roughness: 0.7 });
}

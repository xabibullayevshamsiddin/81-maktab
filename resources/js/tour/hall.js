import { BufferAttribute, BufferGeometry, BoxGeometry, ExtrudeGeometry, Mesh, PlaneGeometry, Shape } from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { hallX, tall as B } from './layout.js';
import { drawingMaterial, random } from './materials.js';

// The assembly hall as it looks since its renovation: cream walls, coffered ceiling, a curved
// oak-fronted stage with an LED wall, and the music mural behind the audience.
export function hall(b, f, shape, spots) {
    const x0 = hallX + 0.15, x1 = B.x1 - 0.15, z0 = B.z0 + 0.15, z1 = B.z1 - 0.15, zc = (z0 + z1) / 2;
    // Stage with a convex front
    const top = 0.88, front = z => 24.6 + 1.75 * Math.cos((z - zc) / (z1 - z0) * Math.PI), from = z0 + 1.5, to = z1 - 0.02, plan = new Shape();
    plan.moveTo(x0, -from); for (let i = 0; i <= 28; i++) { const z = from + (to - from) * i / 28; plan.lineTo(front(z), -z); } plan.lineTo(x0, -to); plan.closePath();
    const slab = new ExtrudeGeometry(plan, { depth: top - 0.06, bevelEnabled: false }); slab.rotateX(-Math.PI / 2); slab.translate(0, 0.02, 0); b.add('stageTop', slab);
    const face = []; const uv = []; let run = 0;
    for (let i = 0; i < 28; i++) {
        const za = from + (to - from) * i / 28, zb = from + (to - from) * (i + 1) / 28, xa = front(za) + 0.02, xb = front(zb) + 0.02, step = Math.hypot(xb - xa, zb - za);
        for (const [x, y, z, u] of [[xa, 0.05, za, run], [xb, top, zb, run + step], [xb, 0.05, zb, run + step], [xa, 0.05, za, run], [xa, top, za, run], [xb, top, zb, run + step]]) { face.push(x, y, z); uv.push(y / 1.1, u / 1.1); }
        run += step; if (i % 5 === 4) b.box('black', xb - 0.01, xb + 0.018, 0.05, top, zb - 0.02, zb + 0.02);
    }
    const g = new BufferGeometry(); g.setAttribute('position', new BufferAttribute(new Float32Array(face), 3)); g.setAttribute('uv', new BufferAttribute(new Float32Array(uv), 2)); g.computeVertexNormals(); b.add('oak', g);
    for (let i = 0; i < 28; i++) { const za = from + (to - from) * i / 28, zb = za + (to - from) / 28, x = (front(za) + front(zb)) / 2; b.box('plastic', x - 0.05, x + 0.045, top - 0.03, top + 0.012, za, zb); }
    b.solid(x0, 25.6, B.z0, B.z1); b.solid(25.6, 26.4, zc - 4, zc + 4);
    for (let i = 0; i < 5; i++) b.box('oak', 23.9 - i * 0.32 + 0.3, 24.2 - i * 0.32 + 0.3, 0.04, 0.2 + i * 0.17, z0, from);

    // LED wall
    const screen = drawingMaterial(1280, 720, (c, w, h) => {
        const sky = c.createLinearGradient(0, 0, 0, h); sky.addColorStop(0, '#0d4f9e'); sky.addColorStop(0.62, '#4fa9de'); sky.addColorStop(1, '#bfe6f3'); c.fillStyle = sky; c.fillRect(0, 0, w, h);
        c.fillStyle = 'rgba(255,255,255,.16)'; for (let i = 0; i < 9; i++) { c.beginPath(); c.arc(160 + i * 130, 170 + (i % 3) * 34, 60 + (i % 4) * 16, 0, 7); c.fill(); }
        c.fillStyle = '#dceff4'; c.fillRect(130, 420, 1020, 210); c.fillStyle = '#a52c38'; c.beginPath(); c.moveTo(100, 420); c.lineTo(190, 372); c.lineTo(1090, 372); c.lineTo(1180, 420); c.fill(); c.fillStyle = '#4c7891'; for (let y = 0; y < 4; y++) for (let x = 0; x < 20; x++) c.fillRect(156 + x * 49, 434 + y * 49, 27, 31); c.fillStyle = '#4b8f4d'; c.fillRect(0, 630, w, 90);
        c.fillStyle = '#fff'; c.textAlign = 'center'; c.font = '800 118px Outfit, Arial'; c.fillText('81-MAKTAB', w / 2, 180); c.font = '600 62px Outfit, Arial'; c.fillText('Xush kelibsiz!', w / 2, 282);
    }, { basic: true, toneMapped: false });
    b.box('black', x0, x0 + 0.1, 1.72, 5.18, zc - 3.12, zc + 3.12); b.picture(screen, 'z', x0 + 0.11, zc, 3.45, 5.98, 3.3, 1);
    // Loudspeakers, lectern and the white table on stage; long dark table below it
    for (const z of [z0 + 2.4, z1 - 1]) b.box('black', x0 + 0.5, x0 + 1.15, top, top + 1.15, z - 0.3, z + 0.3);
    b.box('oak', 23.1, 23.7, top, top + 1.15, z1 - 3.1, z1 - 2.4); b.box('plastic', 23.05, 23.75, top + 1.15, top + 1.2, z1 - 3.16, z1 - 2.34);
    b.box('wood', 27.2, 28.1, 0.74, 0.81, z0 + 1.5, z0 + 4.1); for (const x of [27.3, 28]) for (const z of [z0 + 1.65, z0 + 3.95]) b.box('wood', x - 0.05, x + 0.05, 0.04, 0.74, z - 0.05, z + 0.05); b.solid(27.1, 28.2, z0 + 1.4, z0 + 4.2);

    // Rows of folding seats on low platforms, with a wide aisle on the corridor side
    const soft = (w, h, d, r) => { const p = new Shape(); p.moveTo(-w / 2, -h / 2); p.lineTo(w / 2, -h / 2); p.lineTo(w / 2, h / 2 - r); p.quadraticCurveTo(w / 2, h / 2, w / 2 - r, h / 2); p.lineTo(-w / 2 + r, h / 2); p.quadraticCurveTo(-w / 2, h / 2, -w / 2, h / 2 - r); return new ExtrudeGeometry(p, { depth: d, bevelEnabled: true, bevelSize: 0.015, bevelThickness: 0.02, bevelSegments: 2, curveSegments: 5 }); };
    const back = soft(0.45, 0.6, 0.06, 0.13); back.rotateX(-0.12); back.rotateY(Math.PI / 2); back.translate(0.2, 0.83, 0); const pad = soft(0.44, 0.4, 0.07, 0.08); pad.rotateX(-Math.PI / 2); pad.rotateY(Math.PI / 2); pad.translate(0, 0.42, 0);
    const seat = shape([[0.44, 0.05, 0.05, 0.02, 0.66, 0.26], [0.07, 0.62, 0.045, 0.06, 0.33, 0.26], [0.36, 0.04, 0.045, 0.04, 0.02, 0.26]]);
    const list = [], za = z0 + 0.95, zb = z1 - 3;
    [[29.7, 33.55, 0.14], [33.55, 37.4, 0.28], [37.4, 41.25, 0.42]].forEach(([a, c, y]) => {
        b.box('tileGrey', a, c, 0.04, y, za - 0.15, zb + 0.15); b.box('plastic', a - 0.04, a, 0.04, y + 0.004, za - 0.15, zb + 0.15); b.box('plastic', a - 0.04, c, 0.04, y + 0.004, zb + 0.15, zb + 0.19);
        for (let r = 0; r < 4; r++) for (let z = za + 0.28; z < zb - 0.1; z += 0.54) list.push([[a + 0.55 + r * 0.93, y, z]]);
    });
    const cushions = mergeGeometries([back, pad]); b.instances(cushions, b.plain('seat'), list); b.instances(seat, b.plain('black'), list, { cast: false }); b.solid(29.6, 41.4, za - 0.2, zb + 0.25);

    // Pilasters, dado rail, radiators and the shut side door
    for (const [a, c, list] of [[z0, z0 + 0.28, [27.6, 31.35, 35.05, 38.75, 42.4]], [z1 - 0.28, z1, [27.6, 31.35, 35.05, 41.6]]]) for (const x of list) { b.box('cream2', x - 0.24, x + 0.24, 0.04, 6.35, a, c); b.box('ceiling', x - 0.3, x + 0.3, 6.0, 6.12, a - (a > zc ? 0.05 : 0), c + (a < zc ? 0.05 : 0)); }
    b.box('ceiling', 26.6, x1, 1.92, 2.0, z0, z0 + 0.05); for (const [a, c] of [[26.6, 36.9], [41.1, x1]]) b.box('ceiling', a, c, 1.92, 2.0, z1 - 0.05, z1);
    for (const x of [29.5, 33.2, 36.9, 40.6]) for (let i = 0; i < 15; i++) b.box('plastic', x - 0.75 + i * 0.1, x - 0.675 + i * 0.1, 0.35, 0.95, z0 + 0.06, z0 + 0.15);

    // Ceiling: white grid of dropped beams around stepped grey trays
    const y = 6.7, low = 6.34, beam = (a, c, d, e) => b.box('ceiling', a, c, low, y, d, e), lights = [];
    beam(x0, x1, z0, z0 + 1.25); beam(x0, x1, z1 - 1.25, z1); const cross = [[x0, 24.4], [30.2, 31.4], [37.1, 38.3], [x1 - 0.9, x1]]; cross.forEach(([a, c]) => beam(a, c, z0 + 1.25, z1 - 1.25));
    for (let i = 0; i < 3; i++) {
        const a = cross[i][1], c = cross[i + 1][0], d = z0 + 1.25, e = z1 - 1.25;
        for (const [k, name, h] of [[0.55, 'tan', 0.17], [1.05, 'ceiling', 0.09]]) { b.box(name, a, c, y - h, y, d, d + k); b.box(name, a, c, y - h, y, e - k, e); b.box(name, a, a + k, y - h, y, d + k, e - k); b.box(name, c - k, c, y - h, y, d + k, e - k); }
        for (let x = a + 0.6; x < c; x += 1.75) lights.push([x, low - 0.02, z0 + 0.62], [x, low - 0.02, z1 - 0.62]);
    }
    for (const [a, c] of cross.slice(1, 3)) for (let z = z0 + 2.2; z < z1 - 1.6; z += 1.7) lights.push([(a + c) / 2, low - 0.02, z]);
    for (let z = z0 + 2.2; z < z1 - 1.6; z += 1.7) lights.push([23.6, low - 0.02, z]);
    spots(b, lights, 0.13);

    b.picture(musicMural(), 'z', x1 - 0.02, zc, 3.75, z1 - z0 - 0.1, 5.1, -1);
}

function musicMural() {
    return drawingMaterial(2048, 740, (c, w, h) => {
        c.fillStyle = '#f6d9c6'; c.fillRect(0, 0, w, h); const orange = '#ef5a2a', ink = '#1d1a20', sand = '#f2b56b', sky = '#3f7fa8';
        // Soft outline through the given points
        const blob = (color, p) => { const half = (a, d) => [(a[0] + d[0]) / 2, (a[1] + d[1]) / 2], n = p.length; c.fillStyle = color; c.beginPath(); c.moveTo(...half(p[n - 1], p[0])); p.forEach((q, i) => c.quadraticCurveTo(...q, ...half(q, p[(i + 1) % n]))); c.closePath(); c.fill(); };
        // Flowing shapes that cross the wall
        blob('#f7b9a3', [[0, 240], [260, 40], [520, 330], [860, 180], [1180, 40], [1400, 330], [2048, 120], [2048, 500], [2048, 520], [2048, 560], [1500, 640], [1200, 380], [900, 500], [560, 640], [260, 420], [0, 600]]);
        blob(orange, [[1180, 0], [1130, 170], [1390, 190], [1330, 330], [1290, 440], [1500, 470], [1610, 330], [1730, 180], [1900, 330], [2048, 220], [2048, 100], [2048, 60], [2048, 0]]);
        blob(ink, [[1270, 0], [1250, 110], [1450, 130], [1420, 250], [1440, 350], [1560, 330], [1600, 230], [1670, 90], [1880, 210], [2048, 90], [2048, 60], [2048, 30], [2048, 0]]);
        blob(orange, [[330, 60], [470, 0], [560, 150], [480, 260], [430, 350], [560, 400], [520, 520], [410, 640], [300, 480], [350, 380], [400, 270], [250, 200], [330, 60]]);
        blob(ink, [[380, 110], [460, 90], [480, 180], [430, 250], [380, 330], [490, 420], [440, 520], [400, 560], [350, 470], [390, 390], [440, 280], [320, 220], [380, 110]]);
        // Keyboards bent into arcs
        const keys = (x, y, r, wide, from, to, n) => { for (let i = 0; i < n; i++) { const a = from + (to - from) * i / n, s = (to - from) / n; c.beginPath(); c.arc(x, y, r, a, a + s * 0.94); c.arc(x, y, r - wide, a + s * 0.94, a, true); c.closePath(); c.fillStyle = '#fbf6ec'; c.fill(); c.strokeStyle = ink; c.lineWidth = 3; c.stroke(); if (![2, 6].includes(i % 7)) { c.beginPath(); c.arc(x, y, r, a + s * 0.68, a + s * 1.26); c.arc(x, y, r - wide * 0.6, a + s * 1.26, a + s * 0.68, true); c.closePath(); c.fillStyle = ink; c.fill(); } } };
        keys(250, 610, 235, 92, Math.PI * 1.02, Math.PI * 1.98, 17); keys(980, 560, 300, 100, Math.PI * 1.06, Math.PI * 1.94, 21); keys(1640, 800, 330, 105, Math.PI * 1.08, Math.PI * 1.9, 21);
        c.fillStyle = sand; for (const [x, y, r] of [[250, 610, 120], [980, 560, 180], [1640, 800, 205]]) { c.beginPath(); c.arc(x, y, r, Math.PI, 0); c.fill(); } c.strokeStyle = orange; c.lineWidth = 9; for (const [x, y, r] of [[250, 610, 92], [980, 560, 146], [980, 560, 112], [1640, 800, 168]]) { c.beginPath(); c.arc(x, y, r, Math.PI, 0); c.stroke(); }
        // Suzani pattern in the dark wave
        const suzani = (x, y, s, color) => { c.save(); c.translate(x, y); c.rotate(-0.5); c.fillStyle = color; for (let i = 0; i < 8; i++) { c.rotate(Math.PI / 4); c.beginPath(); c.ellipse(0, -s, s * 0.32, s * 0.72, 0, 0, 7); c.fill(); } c.fillStyle = '#fbf6ec'; c.beginPath(); c.arc(0, 0, s * 0.42, 0, 7); c.fill(); c.restore(); };
        for (const [x, y, s, color] of [[1350, 80, 40, sky], [1490, 170, 34, '#fbf6ec'], [1730, 110, 42, sky], [1880, 150, 34, sand], [1990, 60, 34, '#fbf6ec']]) suzani(x, y, s, color);
        // Karnay player as a flat silhouette, guitar head, loudspeaker and microphone
        blob(orange, [[1040, 330], [1090, 250], [1190, 290], [1190, 370], [1230, 470], [1200, 560], [1130, 660], [1050, 690], [930, 680], [900, 640], [930, 560], [1000, 500], [990, 400], [1040, 330]]); c.fillStyle = ink; c.beginPath(); c.arc(1100, 268, 46, 0, 7); c.fill(); c.save(); c.translate(1080, 300); c.rotate(-2.6); c.fillStyle = sand; c.beginPath(); c.moveTo(0, -7); c.lineTo(230, -26); c.quadraticCurveTo(300, -40, 330, -78); c.lineTo(330, 78); c.quadraticCurveTo(300, 40, 230, 26); c.lineTo(0, 7); c.fill(); c.restore();
        c.save(); c.translate(690, 690); c.rotate(0.22); c.fillStyle = ink; c.fillRect(-15, -430, 30, 430); c.beginPath(); c.moveTo(-34, -540); c.lineTo(34, -540); c.lineTo(22, -430); c.lineTo(-22, -430); c.fill(); c.fillStyle = orange; for (let i = 0; i < 3; i++) for (const s of [-1, 1]) { c.beginPath(); c.arc(s * 46, -522 + i * 36, 11, 0, 7); c.fill(); } c.strokeStyle = '#d9c7a4'; c.lineWidth = 2; for (let i = -2; i < 3; i++) { c.beginPath(); c.moveTo(i * 5, -530); c.lineTo(i * 5, 0); c.stroke(); } c.restore();
        c.fillStyle = ink; c.fillRect(760, 480, 150, 230); for (const [y, r] of [[540, 34], [640, 56]]) { c.fillStyle = '#4b4650'; c.beginPath(); c.arc(835, y, r, 0, 7); c.fill(); c.fillStyle = sand; c.beginPath(); c.arc(835, y, r * 0.4, 0, 7); c.fill(); }
        c.save(); c.translate(1890, 480); c.rotate(0.28); c.fillStyle = '#c9ccd2'; c.beginPath(); c.roundRect(-58, -120, 116, 200, 56); c.fill(); c.strokeStyle = ink; c.lineWidth = 9; c.stroke(); for (let y = -84; y < 60; y += 28) { c.beginPath(); c.moveTo(-54, y); c.lineTo(54, y); c.stroke(); } c.fillStyle = ink; c.fillRect(-9, 80, 18, 190); c.restore();
        // Notes drifting along
        c.fillStyle = ink; for (const [x, y, s] of [[90, 130, 1], [180, 210, 0.8], [620, 110, 1], [760, 220, 0.8], [900, 90, 1.1], [1080, 130, 0.8], [600, 330, 0.7], [1500, 560, 0.8], [1230, 600, 0.9], [70, 330, 0.8]]) { c.save(); c.translate(x, y); c.scale(s, s); c.beginPath(); c.ellipse(0, 40, 17, 12, -0.4, 0, 7); c.ellipse(56, 30, 17, 12, -0.4, 0, 7); c.fill(); c.fillRect(12, -34, 6, 74); c.fillRect(68, -44, 6, 74); c.beginPath(); c.moveTo(12, -34); c.lineTo(74, -46); c.lineTo(74, -28); c.lineTo(12, -16); c.fill(); c.restore(); }
    }, { indoor: true, roughness: 0.85 });
}

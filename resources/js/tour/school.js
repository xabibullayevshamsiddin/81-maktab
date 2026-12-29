import { BoxGeometry, CylinderGeometry, Mesh, PlaneGeometry } from 'three';
import { corridor as K, rooms, stairwells } from './layout.js';
import { drawingMaterial } from './materials.js';

// The way to the classrooms: a long corridor on the yard side, rooms on the other,
// and a painted staircase straight ahead of the passage from the foyer.
export function teaching(b, f, tools) {
    corridor(b, f, tools);
    stairwells.forEach((s, i) => stairs(b, f, tools, s, i === 0));
    rooms.forEach(room => classroom(b, f, tools, room));
}

export function teachingWalls(b) {
    const h = 3.3, doorways = [...stairwells.map(s => ({ a: s.x0 + 0.35, b: s.x1 - 0.35, y0: 0, y1: 2.85 })), ...rooms.map(r => ({ a: r.door - 0.48, b: r.door + 0.48, y0: 0, y1: 2.2 })), ...rooms.flatMap(r => [4.4, 6.7].map(d => ({ a: r.x0 + d - 0.75, b: r.x0 + d + 0.75, y0: 2.35, y1: 2.9 })))];
    b.wall('x', K.z1, K.x0, K.x1, { h, neg: 'corridorWall', pos: 'classWall', openings: doorways });
    // Plain glazed transoms above the dado
    for (const r of rooms) for (const d of [4.4, 6.7]) { const [a, c, z] = [r.x0 + d - 0.75, r.x0 + d + 0.75, K.z1]; for (const [p, q, y0, y1] of [[a, c, 2.35, 2.4], [a, c, 2.85, 2.9], [a, a + 0.05, 2.35, 2.9], [c - 0.05, c, 2.35, 2.9], [a + 0.73, a + 0.77, 2.35, 2.9]]) b.box('plastic', p, q, y0, y1, z - 0.04, z + 0.04); const pane = new Mesh(new PlaneGeometry(1.5, 0.55), b.m.doorGlass); pane.position.set((a + c) / 2, 2.625, z); b.root.add(pane); }
    for (const s of stairwells) for (const [x, neg, pos] of [[s.x0, 'classWall', 'corridorWall'], [s.x1, 'corridorWall', 'classWall']]) b.wall('z', x, K.z1, 11.5, { h: 6.6, neg, pos });
    for (const x of [...new Set(rooms.flatMap(r => [r.x0, r.x1]))]) b.wall('z', x, K.z1, 11.5, { h, neg: 'classWall', pos: 'classWall' });
    b.panel('laminate', K.x0, K.x1, K.z0, K.z1, 0.045); b.panel('ceilingWarm', K.x0, K.x1, K.z0, K.z1, 3.2, true, 0.86);
    for (const s of stairwells) { b.panel('tileGrey', s.x0, s.x1, K.z1, 11.5, 0.05); b.box('ceiling', s.x0, s.x1, 3.2, 3.32, K.z1, 5.1); b.panel('ceiling', s.x0, s.x1, 5, 11.5, 6.5, true, 0.8); b.box('wall', s.x0, s.x1, 3.3, 6.6, 3.6, 3.7); }
    for (const r of rooms) { b.panel(r.style === 'pc' ? 'lino' : 'redWood', r.x0, r.x1, K.z1, 11.5, 0.05); b.panel('ceiling', r.x0, r.x1, K.z1, 11.5, 3.2, true, 0.84); }
}

function corridor(b, f, { spots, drape }) {
    // Ceiling: two raised white strips, shallow beams, round lamps
    for (const z of [K.z0 + 0.62, K.z1 - 0.62]) b.box('ceiling', K.x0 + 0.2, K.x1 - 0.2, 3.13, 3.2, z - 0.05, z + 0.05);
    const lamps = []; for (let x = 3; x < 74; x += 5.98) { b.box('ceilingWarm', x - 0.16, x + 0.16, 3.0, 3.2, K.z0 + 0.15, K.z1 - 0.15); lamps.push([x + 2, 3.17, (K.z0 + K.z1) / 2], [x + 4, 3.17, (K.z0 + K.z1) / 2]); } spots(b, lamps, 0.2);
    // Brown skirting and the line above the painted dado
    const gaps = [...stairwells.map(s => [s.x0 + 0.35, s.x1 - 0.35]), ...rooms.map(r => [r.door - 0.55, r.door + 0.55])].sort((p, q) => p[0] - q[0]); let from = K.x0 + 0.15;
    for (const [a, c] of [...gaps, [K.x1 - 0.15, 0]]) { b.box('skirt', from, a, 0.04, 0.16, K.z1 - 0.18, K.z1 - 0.15); from = c; }
    b.box('skirt', K.x0 + 0.15, 19.9, 0.04, 0.16, K.z0 + 0.15, K.z0 + 0.18); b.box('skirt', 23.1, K.x1 - 0.15, 0.04, 0.16, K.z0 + 0.15, K.z0 + 0.18);
    // Curtains and radiators at the yard windows
    for (let i = 0; i <= 20; i++) { if (i > 5 && i < 9) continue; const x = 1.6 + i * 2.99; for (const s of [-1, 1]) drape(b, x + s * 0.98, K.z0 + 0.24, 0.75, 2.85, 0.5, false, 0, 'blush'); for (let k = 0; k < 11; k++) b.box('plastic', x - 0.55 + k * 0.1, x - 0.475 + k * 0.1, 0.22, 0.76, K.z0 + 0.17, K.z0 + 0.25); }
    // Rooms that stay shut
    const shut = [[1.5, '3-A'], [7.9, '3-B'], [10.3, '4-A'], [16.6, '4-B'], [25.7, 'SHIFOKOR'], [55, '6-A'], [61.6, '6-B'], [70.8, 'USTOZLAR XONASI'], [34.7, '5-A'], [43.7, '5-B'], [52.6, 'INFORMATIKA']];
    shut.forEach(([x, text]) => f.shutDoor('x', K.z1 - 0.15, x, -1, { text }));
    [[4.7, 'photo'], [13.4, 'sheet'], [31.6, 'photo'], [40.5, 'award'], [49.5, 'photo'], [58.3, 'board'], [72.9, 'photo']].forEach(([x, kind]) => f.poster('x', K.z1 - 0.15, x, 1.82, kind === 'board' ? 1.7 : 0.95, kind === 'board' ? 1.1 : 0.72, -1, kind));
    f.poster('x', K.z0 + 0.15, 17.9, 1.85, 2, 1.25, 1, 'board'); f.poster('x', K.z0 + 0.15, 25.2, 1.85, 2, 1.25, 1, 'board'); f.poster('x', K.z0 + 0.15, 26.95, 1.9, 0.8, 0.95, 1, 'sheet');
    for (let i = 0; i < 20; i++) if (i < 5 || i > 9) f.poster('x', K.z0 + 0.15, 3.095 + i * 2.99, 1.85, 0.62, 0.8, 1, ['award', 'sheet', 'photo'][i % 3]);
    f.poster('x', K.z0 + 0.15, 66, 1.85, 2.4, 1.25, 1, 'board'); f.poster('x', K.z0 + 0.15, 70, 1.85, 2.4, 1.25, 1, 'board');
    const arrow = drawingMaterial(256, 128, (c, w, h) => { c.clearRect(0, 0, w, h); for (const [k, color] of [[0, '#d43b3b'], [12, '#fff'], [22, '#3a7fc4']]) { c.fillStyle = color; c.beginPath(); c.moveTo(6 + k * 1.7, h / 2); c.lineTo(96, 8 + k); c.lineTo(96, 38 + k * 0.4); c.lineTo(w - 8 - k, 38 + k * 0.4); c.lineTo(w - 8 - k, h - 38 - k * 0.4); c.lineTo(96, h - 38 - k * 0.4); c.lineTo(96, h - 8 - k); c.fill(); } }, { indoor: true, transparent: true });
    for (const x of [28.9 + 0.95, 38.9 + 0.2, 57]) b.picture(arrow, 'x', K.z1 - 0.16, x, 1.55, 0.42, 0.21, -1);
    f.shutDoor('z', K.x1 - 0.15, (K.z0 + K.z1) / 2, -1, { leaves: 2, width: 0.85 }); f.shutDoor('z', K.x0 + 0.15, (K.z0 + K.z1) / 2, 1, { leaves: 2, width: 0.85 });
}

const WORDS = [['YOU ARE A LEADER', '#c4272f'], ['YOU ARE CREATIVE', '#ececec'], ['YOU CAN DO IT', '#6a3d9a'], ['YOU ARE BETTER', '#c4272f'], ['YOU ARE BRAVE', '#2d7fc0'], ['YOU ARE A MAKER', '#d8266a'], ['YOU ARE SMART', '#2f8f56']];

function stairs(b, f, { spots }, { x0, x1 }, painted) {
    const up = [x0 + 0.16, x0 + 2.65], down = [x1 - 2.65, x1 - 0.16], start = 5.4, tread = 0.3, rise = 0.15, n = 11, mid = n * rise, back = start + n * tread;
    for (let i = 0; i < n; i++) {
        const z = start + i * tread, y = 0.05 + i * rise; b.box('granite', up[0], up[1], 0.05, y + rise, z, z + tread + 0.02); b.box('graniteDark', up[0], up[1], y + rise - 0.025, y + rise + 0.004, z - 0.02, z + 0.05);
        const [text, color] = WORDS[i % 7]; b.picture(riser(text, color), 'x', z - 0.006, (up[0] + up[1]) / 2, y + rise / 2 - 0.012, 2.3, rise - 0.035, -1);
        const zz = back - (i + 1) * tread, yy = mid + 0.05 + i * rise; b.box('granite', down[0], down[1], yy - 0.16, yy + rise, zz, zz + tread + 0.02);
    }
    b.box('granite', x0 + 0.15, x1 - 0.15, mid - 0.12, mid + 0.05, back, 11.35);
    b.solid(up[0] - 0.2, up[1], start, 11.5); b.solid(up[1], x1, 10.7, 11.5);
    // Handrails with wrought scrolls
    const rail = (x, z, y, dz) => { const g = new BoxGeometry(0.07, 0.07, n * Math.hypot(tread, rise)); g.rotateX(dz * -Math.atan2(rise, tread)); g.translate(x, y, z); b.add('iron', g); };
    rail(up[1] + 0.05, start + n * tread / 2, 0.05 + mid / 2 + 1, 1); rail(down[0] - 0.05, start + n * tread / 2, mid + 0.05 + mid / 2 + 1, -1);
    for (let i = 0; i < n; i++) { const z = start + (i + 0.5) * tread, y = 0.05 + (i + 1) * rise, w = mid + 0.05 + (n - i) * rise; b.box('iron', up[1] + 0.035, up[1] + 0.065, y, y + 0.92, z - 0.012, z + 0.012); b.box('iron', down[0] - 0.065, down[0] - 0.035, w, w + 0.92, z - 0.012, z + 0.012); f.ring(up[1] + 0.05, y + 0.32, z + 0.15, 0.1, 'z'); f.ring(up[1] + 0.05, y + 0.6, z + 0.15, 0.075, 'z'); }
    b.box('iron', up[1] + 0.01, up[1] + 0.09, 0.05, 1.25, start - 0.08, start);
    f.shutDoor('x', 11.35, (down[0] + down[1]) / 2, -1, { leaves: 2, width: 0.8, height: 1.98 });
    for (const [x, y] of [[x0 + 1.4, 3.55], [x1 - 1.4, 3.55]]) b.window('x', 11.34, x, y, 1.6, 1.6, -1, 'paneLit');
    spots(b, [[x0 + 1.5, 3.17, 4.2], [x1 - 1.5, 3.17, 4.2], [(x0 + x1) / 2, 6.45, 7], [(x0 + x1) / 2, 6.45, 9.6]], 0.18);
    if (!painted) return;
    // Numbers on a vine climbing beside the steps
    b.picture(drawingMaterial(1024, 640, (c, w, h) => {
        c.clearRect(0, 0, w, h); c.strokeStyle = '#3c4d2a'; c.lineWidth = 5; c.beginPath(); c.moveTo(20, 150); c.bezierCurveTo(300, 70, 520, 420, w - 10, 500); c.stroke();
        c.fillStyle = '#3f9a45'; for (let i = 0; i < 28; i++) { const t = i / 28, x = 20 + t * (w - 40), y = 150 + Math.sin(t * 3) * 40 + t * 340 + (i % 2 ? 26 : -22); c.save(); c.translate(x, y); c.rotate(i % 2 ? 0.7 : -0.7); c.beginPath(); c.moveTo(0, -20); c.quadraticCurveTo(20, 0, 0, 22); c.quadraticCurveTo(-20, 0, 0, -20); c.fill(); c.restore(); }
        c.font = '900 176px Outfit, Arial'; for (const [text, x, y, color] of [['10', 40, 262, '#7d63a8'], ['9', 300, 330, '#cf5a35'], ['8', 520, 452, '#2f97d6'], ['7', 780, 588, '#c62642']]) { c.fillStyle = color; c.fillText(text, x, y); }
    }, { indoor: true, transparent: true }), 'z', x0 + 0.165, 7.6, 2.5, 6.2, 3.9, 1);
    // Fairy-tale picture on the slope of the upper flight
    const soffit = new Mesh(new PlaneGeometry(2.4, n * Math.hypot(tread, rise)), drawingMaterial(512, 768, (c, w, h) => { c.fillStyle = '#efe6d2'; c.fillRect(0, 0, w, h); c.fillStyle = '#4b9ed0'; c.beginPath(); c.ellipse(w / 2, 210, 215, 120, 0, 0, 7); c.fill(); c.fillStyle = '#5da250'; c.beginPath(); c.ellipse(w / 2, 280, 220, 78, 0, 0, 7); c.fill(); c.fillStyle = '#e7a33b'; c.fillRect(170, 150, 170, 120); c.fillStyle = '#b8432f'; c.beginPath(); c.moveTo(140, 158); c.lineTo(255, 70); c.lineTo(370, 158); c.fill(); c.fillStyle = '#c0332f'; c.save(); c.translate(w / 2, 520); c.rotate(-0.14); c.fillRect(-170, -70, 340, 170); c.fillStyle = '#fbf6e8'; c.fillRect(-150, -56, 300, 140); c.fillStyle = '#c0332f'; c.fillRect(-4, -56, 8, 140); c.restore(); }, { indoor: true, side: 2 }));
    soffit.position.set((down[0] + down[1]) / 2, mid + 0.05 + mid / 2 - 0.3, start + n * tread / 2); soffit.rotation.set(Math.PI / 2 + Math.atan2(rise, tread), 0, Math.PI); b.root.add(soffit);
}

const risers = {};
const riser = (text, color) => risers[text] ??= drawingMaterial(1024, 52, (c, w, h) => { c.fillStyle = color; c.fillRect(0, 0, w, h); c.fillStyle = color === '#ececec' ? '#26436a' : '#fff'; c.font = '800 38px Arial'; c.textAlign = 'center'; c.fillText(text, w / 2, 40); }, { indoor: true });

function classroom(b, f, { shape, spots, drape, plants }, { x0, x1, door, style, name }) {
    const z0 = K.z1 + 0.15, z1 = 11.35, west = x0 + 0.15, east = x1 - 0.15, zb = 7.4, pc = style === 'pc';
    f.openDoor('x', K.z1, door - 0.48, door + 0.48, 1, { text: name });
    // Three-part green board in an aluminium frame
    b.box('steel', west, west + 0.04, 0.92, 2.2, zb - 1.86, zb + 1.86); b.picture(drawingMaterial(1024, 340, (c, w, h) => { c.fillStyle = '#1e4d40'; c.fillRect(0, 0, w, h); for (let i = 0; i < 40; i++) { c.fillStyle = 'rgba(255,255,255,.018)'; c.fillRect(Math.random() * w, Math.random() * h, 260, 26); } c.fillStyle = '#c3c8c8'; for (const x of [w * 0.25, w * 0.75]) c.fillRect(x - 4, 0, 8, h); c.fillStyle = 'rgba(255,255,255,.92)'; c.font = 'italic 50px Georgia'; if (!pc) { c.fillText('Xush kelibsiz!', 370, 110); c.font = '40px Georgia'; c.fillText('a² + b² = c²', 380, 220); c.strokeStyle = 'rgba(255,255,255,.85)'; c.lineWidth = 4; c.strokeRect(60, 80, 130, 130); } }, { indoor: true, roughness: 0.55 }), 'z', west + 0.045, zb, 1.56, 3.62, 1.2, 1);
    b.box('steel', west, west + 0.12, 0.86, 0.92, zb - 1.86, zb + 1.86);
    f.poster('z', west, zb, 2.62, 0.5, 0.36, 1, 'photo');
    if (pc) { b.box('plastic', west + 0.1, west + 0.14, 1.1, 2.6, z0 + 0.25, z0 + 1.75); b.box('black', west + 0.08, west + 0.17, 2.6, 2.68, z0 + 0.2, z0 + 1.8); }
    else { b.box('black', west, west + 0.07, 1.25, 2.2, z1 - 1.85, z1 - 0.2); b.picture(drawingMaterial(640, 360, (c, w, h) => { const g = c.createLinearGradient(0, 0, w, h); g.addColorStop(0, '#2b6cb8'); g.addColorStop(1, '#7cc4e8'); c.fillStyle = g; c.fillRect(0, 0, w, h); c.fillStyle = '#fff'; c.font = '800 66px Arial'; c.textAlign = 'center'; c.fillText(name + ' sinf', w / 2, 150); c.font = '600 40px Arial'; c.fillText('Bugungi mavzu', w / 2, 220); }, { basic: true, toneMapped: false }), 'z', west + 0.075, z1 - 1.02, 1.72, 1.56, 0.88, 1); }

    const steel = b.plain('steel'), oak = b.plain('oak');
    if (pc) {
        const top = shape([[0.5, 0.03, 0.72, 0, 0.74, 0], [0.42, 0.02, 0.62, 0.02, 0.6, 0]]), legs = shape([-0.32, 0.32].flatMap(z => [[0.05, 0.62, 0.035, 0.1, 0.38, z], [0.5, 0.045, 0.045, 0, 0.03, z], [0.42, 0.04, 0.035, 0, 0.7, z]]));
        const chair = shape([[0.38, 0.025, 0.4, 0, 0.45, 0], [0.025, 0.24, 0.4, 0.2, 0.78, 0]]), frame = shape([-0.18, 0.18].flatMap(z => [[0.035, 0.46, 0.03, 0.02, 0.24, z], [0.44, 0.035, 0.035, 0.02, 0.03, z], [0.03, 0.48, 0.03, 0.2, 0.68, z]]));
        const desks = [], seats = []; for (const z of [5.3, 6.65, 8.0]) for (let r = 0; r < 5; r++) { const x = x0 + 2.7 + r * 1.2; desks.push([[x, 0.05, z]]); seats.push([[x + 0.52, 0.05, z]]); b.solid(x - 0.25, x + 0.72, z - 0.36, z + 0.36); }
        b.instances(top, oak, desks); b.instances(legs, steel, desks, { cast: false }); b.instances(chair, oak, seats); b.instances(frame, steel, seats, { cast: false });
        const table = [], monitors = []; for (let i = 0; i < 5; i++) table.push([[x0 + 2.4 + i * 1.3, 0.05, z1 - 0.42]]); b.instances(shape([[1.1, 0.04, 0.62, 0, 0.75, 0], [0.04, 0.74, 0.6, -0.52, 0.37, 0], [0.04, 0.74, 0.6, 0.52, 0.37, 0], [1, 0.4, 0.03, 0, 0.5, 0.25]]), b.plain('cherry'), table); b.instances(shape([[0.52, 0.32, 0.03, 0, 1.12, 0.06], [0.05, 0.16, 0.04, 0, 0.88, 0.08], [0.22, 0.02, 0.16, 0, 0.79, 0.08], [0.42, 0.02, 0.14, 0, 0.785, -0.17]]), b.plain('black'), table); b.instances(chair, oak, table.map(([p]) => [[p[0], 0.05, z1 - 1.05], Math.PI / 2])); b.instances(frame, steel, table.map(([p]) => [[p[0], 0.05, z1 - 1.05], Math.PI / 2]), { cast: false }); b.solid(x0 + 1.8, x0 + 8.3, z1 - 1.3, z1);
        for (const z of [zb - 2.35, zb + 2.35]) { b.box('cherry', west, west + 0.36, 0.04, 2.05, z - 0.36, z - 0.32); b.box('cherry', west, west + 0.36, 0.04, 2.05, z + 0.32, z + 0.36); for (let y = 0.1; y < 2.1; y += 0.48) b.box('cherry', west, west + 0.36, y, y + 0.03, z - 0.34, z + 0.34); b.box('cherry', west, west + 0.02, 0.04, 2.05, z - 0.34, z + 0.34); }
    } else {
        const top = shape([[0.52, 0.035, 1.24, 0, 0.75, 0], [0.02, 0.32, 1.1, -0.2, 0.52, 0]]), legs = shape([-0.54, 0.54].flatMap(z => [[0.07, 0.68, 0.04, -0.02, 0.38, z], [0.5, 0.05, 0.05, 0, 0.03, z], [0.42, 0.04, 0.04, 0, 0.71, z]]));
        const chair = shape([[0.4, 0.025, 0.4, 0, 0.45, 0], [0.025, 0.26, 0.4, 0.2, 0.76, 0]]), frame = shape([-0.18, 0.18].flatMap(z => [[0.035, 0.44, 0.03, 0.02, 0.24, z], [0.42, 0.035, 0.035, 0.02, 0.03, z], [0.03, 0.46, 0.03, 0.2, 0.66, z]]));
        const desks = [], seats = []; for (const z of [5.75, 7.75, 9.75]) for (let r = 0; r < 4; r++) { const x = x0 + 3 + r * 1.42; desks.push([[x, 0.05, z]]); for (const k of [-0.3, 0.3]) seats.push([[x + 0.55, 0.05, z + k]]); b.solid(x - 0.3, x + 0.8, z - 0.64, z + 0.64); }
        b.instances(top, oak, desks); b.instances(legs, steel, desks, { cast: false }); b.instances(chair, oak, seats); b.instances(frame, steel, seats, { cast: false });
        // White cupboards with green pots at the back
        for (let i = 0; i < 4; i++) { const z = z0 + 2.3 + i * 0.95; b.box('plastic', east - 0.42, east, 0.05, 1.95, z, z + 0.9); b.box('steel', east - 0.425, east - 0.418, 0.1, 1.9, z + 0.445, z + 0.455); if (i % 2) { b.box('leafGreen', east - 0.33, east - 0.11, 1.95, 2.15, z + 0.3, z + 0.52); plants.push({ x: east - 0.22, y: 2.1, z: z + 0.41, s: 0.3 }); } } b.solid(east - 0.5, east, z0 + 2.2, z0 + 6.2);
    }
    // Teacher's desk by the window, radiators, blinds or drapes
    b.box('oak', x0 + 1.35, x0 + 2, 0.76, 0.8, z1 - 2, z1 - 0.7); b.box('oak', x0 + 1.4, x0 + 1.43, 0.05, 0.76, z1 - 1.95, z1 - 0.75); for (const z of [z1 - 1.97, z1 - 0.76]) b.box('oak', x0 + 1.4, x0 + 1.95, 0.05, 0.76, z, z + 0.03); if (!pc) b.solid(x0 + 1.3, x0 + 2.05, z1 - 2.05, z1 - 0.6);
    for (let i = 0; i < 3; i++) { const x = x0 + 1.505 + i * 2.99; for (let k = 0; k < 13; k++) b.box('plastic', x - 0.62 + k * 0.1, x - 0.545 + k * 0.1, 0.2, 0.78, z1 - 0.12, z1 - 0.04); if (pc) for (const s of [-1, 1]) drape(b, x + s * 1.02, z1 - 0.16, 0.12, 2.95, 0.5, false, 0, 'cocoa'); else for (let y = 2.68; y > 2.0; y -= 0.13) b.box('plastic', x - 0.9, x + 0.9, y - 0.062, y, z1 - 0.05, z1 - 0.035); }
    const lamps = []; for (const x of [2, 4.5, 7]) for (const z of [5.4, 7.5, 9.6]) lamps.push([x0 + x, 3.17, z]); spots(b, lamps, 0.17);
}

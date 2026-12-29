import {
    AdditiveBlending, BoxGeometry, BufferAttribute, BufferGeometry, Color, ConeGeometry, CylinderGeometry, ExtrudeGeometry, IcosahedronGeometry,
    InstancedMesh, Mesh, MeshStandardMaterial, Object3D, PlaneGeometry, Points, ShaderMaterial, Shape, SphereGeometry, Sprite, SpriteMaterial,
} from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { annex, canteen, fountain, gallery, gate, insideParcel, parcel, passage, pavilion, rear, rooms, strip, tall } from './layout.js';
import { canvasTexture, drawingMaterial, random } from './materials.js';
import { grassBlades, standing } from './nature.js';
import { buildTown } from './town.js';
import { addSchoolSign } from '../campus-sign.js';

// Real height of each photographed plant and the size of its card, in metres
const SPECIES = {
    round: { height: 4.801, card: 6.612, tone: [0.95, 1.12, 0.72] }, broad: { height: 3.655, card: 6.822, tone: [0.98, 1.1, 0.8] },
    fir: { height: 19.157, card: 19.779, tone: [1.35, 1.6, 1.4] }, bush: { height: 0.87, card: 3.132, tone: [1.15, 1.35, 0.85] },
};

export function buildExterior(b) {
    ground(b);
    mainBlock(b);
    lowBlocks(b);
    annexBlock(b);
    signs(b);
    yard(b);
    sports(b);
    trees(b, buildTown(b));
    grassBlades(b.root, lawns, matchMedia('(pointer: coarse)').matches ? 5000 : 16000);
    return { ...water(b), ...flag(b), ...traffic(b), glows: b.glows, neighbourGlass: b.neighbourGlass, houseLight: b.houseLight };
}

const bare = (b, name) => { const m = b.m[name].clone(); m.vertexColors = false; return m; };

function patch(b, name, points, y, radius = 1.5) {
    const shape = new Shape();
    points.forEach((p, i) => {
        const q = points[(i + points.length - 1) % points.length], n = points[(i + 1) % points.length];
        const at = o => { const d = Math.hypot(o[0] - p[0], o[1] - p[1]), t = Math.min(radius / d, 0.45); return [p[0] + (o[0] - p[0]) * t, -(p[1] + (o[1] - p[1]) * t)]; };
        if (i) shape.lineTo(...at(q)); else shape.moveTo(...at(q));
        shape.quadraticCurveTo(p[0], -p[1], ...at(n));
    });
    const geometry = new ExtrudeGeometry(shape, { depth: 0.12, bevelEnabled: false, curveSegments: 5 });
    geometry.rotateX(-Math.PI / 2); geometry.translate(0, y - 0.12, 0);
    b.add(name, geometry);
}

export const lawns = [
    [[26, -6.6], [36, -7.4], [47, -7.6], [47, -0.4], [25, -0.4], [25, -6]],
    [[62.5, -45], [103, -45], [103, -1], [79, -1], [71, -8], [64.6, -18], [62.5, -30]],
    [[45.2, -45], [50, -45], [48.4, -38], [45.2, -24]],
    [[-1, 12.4], [103, 12.4], [103, 38], [74, 36], [28, 32], [19.5, 22], [-8, 23]],
    [[-19, -36], [-3, -37], [-3, -9], [-9, -5], [-15, -12], [-19, -20]],
    [[-54, -20], [-28, -21], [-20, -8], [-26, 8], [-40, 18], [-54, 2]],
    [[-20, 24], [-9.5, 24.5], [-9.5, 52], [17, 53], [27, 63], [102, 66], [102, 69], [-17, 69]],
];

function ground(b) {
    const disk = new CylinderGeometry(900, 900, 0.2, 64); disk.translate(20, -0.16, 0); b.add('earth', disk);
    patch(b, 'asphalt', parcel, 0, 3);
    lawns.forEach(points => { patch(b, 'curb', grow(points, 0.22), 0.09, 2); patch(b, 'grass', points, 0.13, 2); });
    // Streets: along the north side, the diagonal in the south-west and the one in the east
    const road = (cx, cz, angle, length, width = 10) => {
        const lay = (name, w, y, l = length, off = 0) => { const g = new BoxGeometry(l, 0.1, w); g.translate(0, y, off); g.rotateY(angle); g.translate(cx, 0, cz); b.add(name, g); };
        lay('paving', width + 5, -0.06); lay('tarmac', width, -0.02);
        for (let x = -length / 2; x < length / 2; x += 9) { const g = new BoxGeometry(4, 0.02, 0.16); g.translate(x, 0.04, 0); g.rotateY(angle); g.translate(cx, 0, cz); b.add('paint', g); }
    };
    road(20, -57.5, 0, 560); road(-49.5, 34, -1.05, 380, 7); road(116, 20, Math.PI / 2, 480, 8);
    for (let z = -61.5; z < -53; z += 1.3) b.box('paint', 53, 59, 0.03, 0.05, z, z + 0.65);
    // Driveway from the gate and its worn centre line
    for (let i = 0; i < 9; i++) { const g = new BoxGeometry(0.16, 0.02, 1.7); g.rotateY(0.05); g.translate(56 - i * 0.12, 0.02, -44 + i * 2.7); b.add('paint', g); }
    // Fence with the gate left open
    parcel.forEach(([ax, az], i) => {
        const [bx, bz] = parcel[(i + 1) % parcel.length], length = Math.hypot(bx - ax, bz - az), angle = -Math.atan2(bz - az, bx - ax);
        const run = (from, to) => {
            const add = (name, y, h, d) => { const g = new BoxGeometry(to - from, h, d); g.translate((from + to) / 2, y, 0); g.rotateY(angle); g.translate(ax, 0, az); b.add(name, g); };
            add('stone', 0.2, 0.4, 0.3); add('metal', 1.75, 0.07, 0.07); add('metal', 0.65, 0.07, 0.07);
            for (let d = from; d <= to; d += 0.55) { const g = new BoxGeometry(0.045, 1.5, 0.045); g.translate(d, 1.15, 0); g.rotateY(angle); g.translate(ax, 0, az); b.add('metal', g); }
        };
        if (i) return run(0, length);
        run(0, gate[0] - ax); run(gate[1] - ax, length);
        streetGate(b);
    });
}

// Street gate: arched canopy on steel posts, the blue "81-MAKTAB" board, wrought leaves
// draped in the flag colours, and the gatekeeper's lodge beside it.
function streetGate(b) {
    const [a, c] = gate, z = -46, mid = (a + c) / 2, half = (c - a) / 2;
    for (const x of [a, c]) for (const dz of [-1.5, 1.5]) b.box('metal', x - 0.09, x + 0.09, 0, 4.3, z + dz - 0.09, z + dz + 0.09);
    const arch = t => 4.25 + 1.25 * Math.sin(t * Math.PI); const sheet = [];
    for (let i = 0; i < 14; i++) { const [x0, x1, y0, y1] = [a - 0.5 + (c - a + 1) * i / 14, a - 0.5 + (c - a + 1) * (i + 1) / 14, arch(i / 14), arch((i + 1) / 14)]; sheet.push([[x0, y0, z - 1.9], [x0, y0, z + 1.9], [x1, y1, z + 1.9]], [[x0, y0, z - 1.9], [x1, y1, z + 1.9], [x1, y1, z - 1.9]]); for (const dz of [-1.5, 0, 1.5]) { const g = new BoxGeometry(Math.hypot(x1 - x0, y1 - y0) + 0.04, 0.06, 0.06); g.rotateZ(Math.atan2(y1 - y0, x1 - x0)); g.translate((x0 + x1) / 2, (y0 + y1) / 2 - 0.06, z + dz); b.add('metal', g); } }
    b.faces('canopy', sheet);
    b.box('white', a - 0.2, c + 0.2, 4.0, 4.95, z - 1.72, z - 1.6);
    const board = flip => drawingMaterial(1536, 160, (g, w, h) => { g.fillStyle = '#f6f8fa'; g.fillRect(0, 0, w, h); g.textAlign = 'center'; g.font = '900 138px Arial'; g.fillStyle = '#0c1f63'; g.fillText('81-MAKTAB', w / 2 + 5, 132); g.fillStyle = '#1f3fae'; g.fillText('81-MAKTAB', w / 2, 127); }, {});
    b.picture(board(), 'x', z - 1.73, mid, 4.475, c - a + 0.4, 0.95, -1); b.picture(board(), 'x', z - 1.59, mid, 4.475, c - a + 0.4, 0.95, 1);
    const iron = drawingMaterial(1024, 720, (g, w, h) => {
        g.clearRect(0, 0, w, h); g.strokeStyle = '#15171b'; g.lineCap = 'round'; const top = x => 150 - 118 * Math.sin(x / w * Math.PI / 2);
        g.lineWidth = 11; for (let x = 6; x <= w; x += 46) { g.beginPath(); g.moveTo(x, h); g.lineTo(x, top(x)); g.stroke(); }
        g.lineWidth = 17; g.beginPath(); for (let x = 0; x <= w; x += 16) g.lineTo(x, top(x)); g.stroke(); for (const y of [218, 588, h - 9]) { g.beginPath(); g.moveTo(0, y); g.lineTo(w, y); g.stroke(); } for (const x of [9, w - 9]) { g.beginPath(); g.moveTo(x, top(x)); g.lineTo(x, h); g.stroke(); }
        g.lineWidth = 9; const curl = (x, y, r, s) => { g.beginPath(); for (let k = 0; k < 9.4; k += 0.3) { const q = r * (1 - k / 10.5); g.lineTo(x + s * Math.cos(k) * q, y + Math.sin(k) * q); } g.stroke(); };
        for (let x = 52; x < w; x += 104) { curl(x - 24, 650, 40, 1); curl(x + 30, 650, 40, -1); curl(x, 180, 30, 1); }
        // Ribbon in the colours of the flag
        const band = (y, t, color) => { g.fillStyle = color; g.beginPath(); g.moveTo(0, y + 130); g.lineTo(w, y - 70); g.lineTo(w, y - 70 + t); g.lineTo(0, y + 130 + t); g.fill(); }; band(300, 46, '#2238b8'); band(346, 9, '#d02a3a'); band(355, 58, '#f3f1f7'); band(413, 9, '#d02a3a'); band(422, 46, '#1d7a35');
    }, { transparent: true, alphaTest: 0.4, side: 2, roughness: 0.55 });
    // Both leaves stand open into the yard
    for (const [x, s] of [[a + 0.12, 1], [c - 0.12, -1]]) { const leaf = new Mesh(new PlaneGeometry(half - 0.15, 3), iron), turn = 1.32; leaf.scale.x = s; leaf.position.set(x + s * Math.cos(turn) * half / 2, 1.55, z + Math.sin(turn) * half / 2); leaf.rotation.y = -s * turn; leaf.castShadow = true; b.root.add(leaf); b.solid(Math.min(x, x + s * 1.1), Math.max(x, x + s * 1.1), z, z + half); }
    // Lodge with the same mouldings as the school
    const [lx, lz] = [c + 1.6, z + 0.6]; b.box('facade', lx, lx + 4.6, 0, 3.1, lz, lz + 3.6); b.box('plinth', lx - 0.05, lx + 4.65, 0, 0.5, lz - 0.05, lz + 3.65); b.hipRoof(lx, lx + 4.6, lz, lz + 3.6, 3.2, 1.25, 0.55); b.solid(lx, lx + 4.6, lz, lz + 3.6);
    b.window('z', lx - 0.01, lz + 1.1, 1.75, 1.2, 1.35, -1, 'paneLit'); b.window('x', lz - 0.01, lx + 2.3, 1.75, 1.6, 1.4, -1, 'paneLit'); b.box('pvcPaint', lx - 0.05, lx, 0.05, 2.15, lz + 2.2, lz + 3.1); for (const x of [lx, lx + 4.4]) b.box('trim', x - 0.03, x + 0.23, 0.5, 3.1, lz - 0.08, lz);
}

const grow = (points, d) => {
    const cx = points.reduce((s, p) => s + p[0], 0) / points.length, cz = points.reduce((s, p) => s + p[1], 0) / points.length;
    return points.map(([x, z]) => { const l = Math.hypot(x - cx, z - cz); return [x + (x - cx) / l * d, z + (z - cz) / l * d]; });
};

function mainBlock(b) {
    const R = rear;
    // Ground-floor windows are real openings along the corridor and in the three open rooms.
    const at = i => 1.6 + i * 2.99, hole = (i, out) => ({ a: at(i) - 0.85, b: at(i) + 0.85, y0: 0.95, y1: 2.65, fill: 'window', out });
    const yardSide = i => i < 6 || (i > 8 && i < 21), gardenSide = i => rooms.some(r => at(i) > r.x0 && at(i) < r.x1), all = [...Array(25).keys()];
    b.wall('x', R.z0, R.x0, R.x1, { h: R.h, neg: 'facade', pos: 'corridorWall', plinth: -1, openings: [{ a: passage[0], b: passage[1], y0: 0, y1: 2.7 }, ...all.filter(yardSide).map(i => hole(i, -1))] });
    b.wall('x', R.z1, R.x0, R.x1, { h: R.h, neg: 'classWall', pos: 'facade', plinth: 1, openings: all.filter(gardenSide).map(i => hole(i, 1)) });
    b.wall('z', R.x0, R.z0, R.z1, { h: R.h, neg: 'facade', pos: 'corridorWall', plinth: -1 });
    b.wall('z', R.x1, R.z0, R.z1, { h: R.h, neg: 'corridorWall', pos: 'facade', plinth: 1 });
    for (let floor = 0; floor < 4; floor++) for (let i = 0; i < 25; i++) {
        const x = 1.6 + i * 2.99, y = 1.8 + floor * 3.3, lit = () => random() < 0.62 ? 'paneLit' : 'paneDark';
        const logo = x > 63.5 && x < 74 && floor < 4;
        if (!logo && !(floor === 0 && i < 21)) b.window('x', -0.16, x, y, 1.7, 1.75, -1, lit());
        if (!(floor === 0 && gardenSide(i))) b.window('x', R.z1 + 0.16, x, y, 1.7, 1.75, 1, lit());
    }
    for (let floor = 1; floor < 4; floor++) for (const [at, out] of [[-0.16, -1], [R.x1 + 0.16, 1]]) b.window('z', at, 5.75, 1.8 + floor * 3.3, 1.7, 1.75, out, 'paneLit');
    for (const x of [0.2, 17.6, 36.8, 62.6, 74.8]) for (const z of [-0.24, R.z1 + 0.24]) b.cylinder('pipe', x, 0.2, R.h, z, 0.07, 0.07, 6);
    b.hipRoof(R.x0, R.x1, R.z0, R.z1, R.h + 0.1, 3.1, 0.8);
    for (const x of [18, 37, 56]) b.box('cornice', x - 0.6, x + 0.6, R.h + 1.2, R.h + 3.6, 7.2, 8.4);
    // Solar panels on the south-west slope
    const tilt = Math.atan2(3.1, 6.55), panel = new MeshStandardMaterial({ color: '#16243c', roughness: 0.18, metalness: 0.5 });
    for (let i = 0; i < 6; i++) for (let k = 0; k < 2; k++) { const p = new Mesh(new BoxGeometry(1.75, 0.06, 1.9), panel); p.rotation.x = tilt; const d = 1.6 + k * 2.1; p.position.set(8 + i * 1.95, R.h + 0.25 + d * Math.sin(tilt), R.z1 + 0.8 - d * Math.cos(tilt)); p.castShadow = true; b.root.add(p); }
    led(b, R.x0 - 0.8, R.x1 + 0.8, R.z0 - 0.8, R.z1 + 0.8, R.h - 0.12);
}

function led(b, x0, x1, z0, z1, y) {
    const strips = [[x0, x1, z0, z0], [x0, x1, z1, z1], [x0, x0, z0, z1], [x1, x1, z0, z1]].map(([a, c, d, e]) => { const g = new BoxGeometry(c - a + 0.08, 0.09, e - d + 0.08); g.translate((a + c) / 2, y, (d + e) / 2); return g; });
    b.root.add(new Mesh(mergeGeometries(strips), b.m.led));
}

function lowBlocks(b) {
    const T = tall;
    b.box('cornice', T.x0 - 0.5, T.x1 + 0.55, T.h - 0.1, T.h + 0.75, T.z0 - 0.5, T.z1 + 0.35);
    b.hipRoof(T.x0, T.x1, T.z0, T.z1, T.h + 0.75, 1.9, 0.35, false);
    led(b, T.x0 - 0.5, T.x1 + 0.55, T.z0 - 0.5, T.z1 + 0.35, T.h - 0.16);
    const S = strip, y0 = S.h + 0.12, y1 = S.h + 1.35;
    const [xa, xb, za, zb] = [S.x0 - 0.4, S.x1 + 0.4, S.z0 + 0.1, S.z1 + 0.7];
    b.faces('roof', [[xa, y1, za], [xa, y0, zb], [xb, y0, zb], [xa, y1, za], [xb, y0, zb], [xb, y1, za]].reduce((r, p, i) => { if (i % 3 === 0) r.push([]); r.at(-1).push(p); return r; }, []));
    b.faces('facade', [[[xb - 0.25, y0, zb - 0.5], [xb - 0.25, y0, za], [xb - 0.25, y1, za]], [[xa + 0.25, y0, zb - 0.5], [xa + 0.25, y1, za], [xa + 0.25, y0, za]]]);
    b.box('trim', xa, xb, S.h, S.h + 0.12, S.z0, zb);
    const C = canteen; b.hipRoof(C.x0, C.x1, C.z0 + 0.6, C.z1, C.h + 0.1, 1.9, 0.5);
    const G = gallery; b.hipRoof(G.x0, G.x1, G.z0 + 1, G.z1 + 1.8, G.h + 0.12, 1.5, 0.55);
    const P = pavilion; b.hipRoof(P.x0 - 3, P.x1, P.z0 - 0.3, P.z1, P.h + 0.1, 1.7, 0.8);
    led(b, P.x0 - 3.8, P.x1 + 0.8, P.z0 - 1.1, P.z1 + 0.8, P.h - 0.1);
    // Entrance: open glazed doors, a step and pilasters
    b.box('stone', P.x1 + 0.15, P.x1 + 1.6, 0, 0.05, -17.6, -13.2);
    for (const [z0, z1] of [[-17.12, -16.82], [-13.98, -13.68]]) b.box('trim', P.x1 + 0.1, P.x1 + 0.26, 0.55, 3.1, z0, z1);
    b.box('trim', P.x1 + 0.1, P.x1 + 0.4, 2.85, 3.15, -17.5, -13.3);
    const X = P.x1 + 0.15; b.box('trim', X, X + 0.34, 3.12, 3.22, -17.7, -13.1); b.box('trim', X, X + 0.16, 3.22, 3.3, -17.3, -13.5);
    for (const [z0, z1] of [[-17.18, -16.8], [-14, -13.62]]) { b.box('trim', X, X + 0.26, 0, 0.62, z0, z1); b.box('trim', X, X + 0.26, 2.7, 2.86, z0, z1); }
    // School plaque, relief, camera and the two bins seen beside the door
    b.box('metal', X, X + 0.03, 1.75, 2.3, -12.95, -12.5); b.box('stone', X, X + 0.05, 2, 2.6, -18.3, -17.8); b.box('trim', X, X + 0.22, 2.95, 3.05, -12.7, -12.6);
    for (const z of [-12.75, -18.05]) { b.box('metal', X + 0.35, X + 0.62, 0.1, 0.72, z - 0.13, z + 0.13); b.solid(X + 0.3, X + 0.7, z - 0.2, z + 0.2); }
}

function annexBlock(b) {
    const A = annex;
    b.box('facade', A.x0, A.x1, 0, A.h, A.z0, A.z1); b.box('plinth', A.x0 - 0.06, A.x1 + 0.06, 0, 0.55, A.z0 - 0.06, A.z1 + 0.06); b.solid(A.x0, A.x1, A.z0, A.z1);
    b.hipRoof(A.x0, A.x1, A.z0, A.z1, A.h + 0.1, 2.5);
    for (let x = A.x0 + 2.3; x < A.x1 - 1; x += 2.9) { b.window('x', A.z0, x, 2, 1.6, 1.6, -1, 'paneLit'); if (Math.abs(x + 36) > 1.5) b.window('x', A.z1, x, 2, 1.6, 1.6, 1, 'paneLit'); }
    b.box('wood', -36.2, -34.4, 0, 2.4, A.z1, A.z1 + 0.1);
}

function signs(b) {
    // Mural on the north-east end of the four-storey block
    const logo = drawingMaterial(1024, 1024, (c, w) => {
        c.translate(w / 2, w / 2); c.fillStyle = '#0f8a62'; c.beginPath(); c.arc(0, 0, 500, 0, 7); c.fill(); c.fillStyle = '#b9e4ec'; c.beginPath(); c.arc(0, 0, 430, 0, 7); c.fill();
        c.strokeStyle = '#2773b8'; c.lineWidth = 13; c.beginPath(); c.arc(0, -40, 160, 0, 7); c.stroke();
        for (const r of [60, 118]) { c.beginPath(); c.ellipse(0, -40, r, 160, 0, 0, 7); c.stroke(); }
        for (const y of [-120, -40, 40]) { const r = Math.sqrt(160 ** 2 - (y + 40) ** 2); c.beginPath(); c.moveTo(-r, y); c.lineTo(r, y); c.stroke(); }
        c.fillStyle = '#e8cf2e'; for (const s of [-1, 1]) { c.beginPath(); c.moveTo(0, 175); c.quadraticCurveTo(s * 150, 175, s * 285, 20); c.lineTo(s * 245, 0); c.quadraticCurveTo(s * 150, 110, s * 20, 120); c.closePath(); c.fill(); }
        c.fillStyle = '#2168ad'; c.beginPath(); c.moveTo(0, -370); c.lineTo(190, -285); c.lineTo(0, -200); c.lineTo(-190, -285); c.closePath(); c.fill(); c.fillRect(-85, -262, 170, 80); c.fillRect(165, -285, 11, 120);
        c.fillStyle = '#fff'; c.font = '900 96px Arial'; c.textAlign = 'center'; c.fillText('81', 0, -248);
        c.fillStyle = '#2168ad'; c.font = '900 118px Arial'; const text = 'ECO SCHOOL';
        [...text].forEach((ch, i) => { c.save(); c.rotate(0.98 - i * (1.96 / (text.length - 1))); c.fillText(ch, 0, 385); c.restore(); });
    }, { transparent: true });
    b.picture(logo, 'x', -0.19, 68.8, 7.4, 8.6, 8.6, -1);
    b.box('trim', 70.6, 72, 0, 2.5, -0.22, -0.12);

    // Raised letters on the end wall that faces the driveway
    const paint = color => (c, w, h) => { c.clearRect(0, 0, w, h); c.fillStyle = color; c.textAlign = 'center'; c.font = '900 128px Georgia, serif'; c.fillText('YANGI O‘ZBEKISTON', w * 0.43, 130, w * 0.8); c.fillText('MAKTAB OSTONASIDAN BOSHLANADI.', w / 2, 290, w * 0.97); c.font = '900 74px Georgia, serif'; c.fillText('SH.M.MIRZIYOYEV', w * 0.79, 410); };
    const shade = drawingMaterial(2048, 440, paint('#5d5a4c'), { transparent: true }), face = canvasTexture(2048, 440, paint('#ffffff'));
    b.m.letters.map = b.m.letters.emissiveMap = face; b.m.letters.transparent = true; b.m.letters.alphaTest = 0.3;
    b.picture(shade, 'z', tall.x1 + 0.19, -32.25, 4.7, 12.6, 2.71, 1).position.y -= 0.05;
    b.picture(b.m.letters, 'z', tall.x1 + 0.27, -32.25, 4.7, 12.6, 2.71, 1);

    // The existing "81 MY SCHOOL" letters from the About page model
    const group = new Object3D(), used = { blue: '#227eaf', trim: '#f9fbf7', roofEdge: '#35596d', foundation: '#879ba6' }, cache = {};
    const material = name => cache[name] ??= new MeshStandardMaterial({ color: used[name], roughness: 0.6 });
    const mesh = (g, name, x, y, z, parent) => { const item = new Mesh(g, material(name)); item.position.set(x, y, z); item.castShadow = true; parent.add(item); return item; };
    addSchoolSign(group, mesh, (x, y, z, w, h, d, name, parent) => { const item = mesh(new BoxGeometry(1, 1, 1), name, x, y, z, parent); item.scale.set(w, h, d); return item; });
    group.scale.setScalar(0.034); group.position.set(80, 0.1, -39); group.rotation.y = Math.PI - 0.35; b.root.add(group);
}

const glowTexture = () => canvasTexture(64, 64, (c) => { const g = c.createRadialGradient(32, 32, 0, 32, 32, 32); g.addColorStop(0, 'rgba(255,255,255,1)'); g.addColorStop(0.2, 'rgba(255,255,255,.5)'); g.addColorStop(0.45, 'rgba(255,255,255,.17)'); g.addColorStop(0.72, 'rgba(255,255,255,.035)'); g.addColorStop(1, 'rgba(255,255,255,0)'); c.fillStyle = g; c.fillRect(0, 0, 64, 64); });

function yard(b) {
    // Round plaza with the fountain and two old conifers
    const { x, z, r } = fountain;
    b.cylinder('curb', x, 0, 0.22, z, r, r, 48); b.cylinder('paving', x, 0.05, 0.24, z, r - 0.3, r - 0.3, 48);
    b.cylinder('stone', x, 0.2, 0.75, z, 2.7, 2.7, 32); b.cylinder('trim', x, 0.75, 0.82, z, 2.85, 2.85, 32); b.cylinder('stone', x, 0.7, 1.35, z, 0.35, 0.5, 12); b.solid(x - 2.6, x + 2.6, z - 2.6, z + 2.6);
    const bench = (px, pz, a) => {
        const add = (name, w, h, d, ox, oy, oz) => { const g = new BoxGeometry(w, h, d); g.translate(ox, oy, oz); g.rotateY(a); g.translate(px, 0, pz); b.add(name, g); };
        for (let i = 0; i < 4; i++) add('bench', 1.9, 0.05, 0.11, 0, 0.62, -0.2 + i * 0.14); for (let i = 0; i < 4; i++) add('bench', 1.9, 0.11, 0.05, 0, 0.75 + i * 0.14, -0.27 - i * 0.03);
        for (const s of [-0.8, 0.8]) { add('metal', 0.06, 0.62, 0.5, s, 0.31, 0); add('metal', 0.06, 0.6, 0.06, s, 0.9, -0.33); }
    };
    bench(38, -8.6, Math.PI); bench(44, -8.9, Math.PI); bench(63, -10, -2.2); bench(33, -8, Math.PI); bench(62.6, -20.5, -1.2);
    // Street lamps: emissive heads with soft halos instead of real lights
    b.glows = [];
    const map = glowTexture(), spill = canvasTexture(128, 128, c => { c.fillStyle = '#000'; c.fillRect(0, 0, 128, 128); const g = c.createRadialGradient(64, 64, 0, 64, 64, 64); [[0, 1], [0.15, 0.72], [0.35, 0.36], [0.6, 0.12], [0.8, 0.03], [1, 0]].forEach(([at, a]) => g.addColorStop(at, `rgba(255,255,255,${a})`)); c.fillStyle = g; c.fillRect(0, 0, 128, 128); });
    const lamp = (px, pz) => {
        b.cylinder('metal', px, 0, 4.4, pz, 0.09, 0.05, 8);
        const head = new Mesh(new SphereGeometry(0.24, 12, 8), b.m.streetLamp); head.position.set(px, 4.55, pz); b.root.add(head);
        halo(px, 4.55, pz, '#ffcf87', 2.6, 0.5);
        const pool = new Mesh(new PlaneGeometry(17, 17), new SpriteMaterialLike(spill, '#ffb765')); pool.rotation.x = -Math.PI / 2; pool.position.set(px, 0.2, pz); b.root.add(pool); b.glows.push([pool.material, 0.55]);
    };
    const halo = (px, py, pz, color, size, strength = 0.75) => { const s = new Sprite(new SpriteMaterial({ map, color, transparent: true, opacity: 0, blending: AdditiveBlending, depthWrite: false })); s.position.set(px, py, pz); s.scale.setScalar(size); b.root.add(s); b.glows.push([s.material, strength]); };
    for (const [px, pz] of [[62.2, -39], [48.4, -26.5], [64.2, -20.5], [47, -8.6], [60, -5.6], [30.5, -8.3], [31, -19.6], [80, -1.8], [-8, -3], [-12, 15], [24, 20], [22, 30], [76, 33], [-24, -21], [90, -26]]) lamp(px, pz);
    halo(29.6, 3.2, -15.4, '#ffe0a8', 7, 0.5);
    // Entrance planting along the gallery, as in the video
    const spots = []; for (let x0 = 26; x0 < 46; x0 += 1.35) spots.push([x0, -6.4 + Math.sin(x0) * 0.35]); for (let z0 = -9.5; z0 < -1; z0 += 1.3) spots.push([26.2, z0]);
    for (let i = 0; i < 46; i++) { const [px, pz] = [62.8 + (i % 23) * 1.7, i < 23 ? -44.3 : -2.2 - random()]; if (pz < -40 || px > 80) spots.push([px, pz]); }
    for (let pz = -43; pz < -24; pz += 1.7) spots.push([45.4, pz]);
    standing(b.root, 'bush', spots.map(([x, z]) => ({ x, z, y: 0.05, s: 0.38 + random() * 0.3 })), SPECIES.bush);
}

class SpriteMaterialLike extends MeshStandardMaterial {
    constructor(map, color) { super({ color: '#000000', emissive: color, emissiveMap: map, roughness: 1, envMapIntensity: 0, transparent: true, opacity: 0, blending: AdditiveBlending, depthWrite: false }); }
}

function sports(b) {
    // Striped training pitch south-west of the main block
    const lay = (name, cx, cz, a, x0, x1, z0, z1, y0, y1) => { const g = new BoxGeometry(x1 - x0, y1 - y0, z1 - z0); g.translate((x0 + x1) / 2, (y0 + y1) / 2, (z0 + z1) / 2); g.rotateY(a); g.translate(cx, 0, cz); b.add(name, g); };
    const line = (cx, cz, a, x0, z0, x1, z1) => lay('paint', cx, cz, a, Math.min(x0, x1) - 0.06, Math.max(x0, x1) + 0.06, Math.min(z0, z1) - 0.06, Math.max(z0, z1) + 0.06, 0.12, 0.2);
    const frame = (cx, cz, a, w, d) => { line(cx, cz, a, -w, -d, w, -d); line(cx, cz, a, -w, d, w, d); line(cx, cz, a, -w, -d, -w, d); line(cx, cz, a, w, -d, w, d); };
    const goal = (cx, cz, a, x, s) => { for (const z of [-1.5, 1.5]) lay('white', cx, cz, a, x - 0.05, x + 0.05, z - 0.05, z + 0.05, 0.1, 2.1); lay('white', cx, cz, a, x - 0.05, x + 0.05, -1.5, 1.5, 2.05, 2.15); for (const z of [-1.5, 1.5]) lay('white', cx, cz, a, x + Math.min(0, s), x + Math.max(0, s), z - 0.03, z + 0.03, 0.14, 0.2); };
    const [px, pz, pa] = [4, 38, 0.02];
    lay('stone', px, pz, pa, -13, 13, -13.5, 13.5, 0, 0.1);
    for (let i = 0; i < 10; i++) lay(i % 2 ? 'turfA' : 'turfB', px, pz, pa, -12, 12, -12.5 + i * 2.5, -10 + i * 2.5, 0.05, 0.14);
    frame(px, pz, pa, 11.4, 12); line(px, pz, pa, -11.4, 0, 11.4, 0);
    // Fenced mini-football field and the basketball court beside it
    const [fx, fz, fa] = [51, 49.5, -0.115];
    lay('clay', fx, fz, fa, -23, 23, -12.5, 12.5, 0, 0.1); lay('court', fx, fz, fa, -20.5, 20.5, -10, 10, 0.05, 0.14);
    frame(fx, fz, fa, 19.7, 9.3); line(fx, fz, fa, 0, -9.3, 0, 9.3); for (const s of [-1, 1]) { line(fx, fz, fa, s * 19.7, -4, s * 14.5, -4); line(fx, fz, fa, s * 19.7, 4, s * 14.5, 4); line(fx, fz, fa, s * 14.5, -4, s * 14.5, 4); goal(fx, fz, fa, s * 19.7, s); }
    ring(b, fx, fz, 2.4);
    const mesh = drawingMaterial(256, 256, (c, w) => { c.clearRect(0, 0, w, w); c.strokeStyle = 'rgba(60,110,90,.9)'; c.lineWidth = 3; for (let i = -w; i < w * 2; i += 22) { c.beginPath(); c.moveTo(i, 0); c.lineTo(i + w, w); c.moveTo(i, w); c.lineTo(i + w, 0); c.stroke(); } }, { transparent: true, side: 2, opacity: 0.55, depthWrite: false });
    mesh.map.wrapS = mesh.map.wrapT = 1000; mesh.map.repeat.set(22, 2);
    for (const [ox, oz, w, a] of [[0, -11.2, 43, 0], [0, 11.2, 43, 0], [-21.5, 0, 22.4, Math.PI / 2], [21.5, 0, 22.4, Math.PI / 2]]) { const f = new Mesh(new PlaneGeometry(w, 3.4), mesh); f.position.set(fx + ox * Math.cos(fa) + oz * Math.sin(fa), 1.8, fz - ox * Math.sin(fa) + oz * Math.cos(fa)); f.rotation.y = fa + a; b.root.add(f); }
    const [bx, bz] = [87.5, 53.5]; lay('stone', bx, bz, fa, -12, 12, -9.5, 9.5, 0, 0.1); lay('blueCourt', bx, bz, fa, -11, 11, -8.5, 8.5, 0.05, 0.14); frame(bx, bz, fa, 10.6, 8); line(bx, bz, fa, 0, -8, 0, 8); ring(b, bx, bz, 1.8);
    for (const s of [-1, 1]) { line(bx, bz, fa, s * 10.6, -2.4, s * 5, -2.4); line(bx, bz, fa, s * 10.6, 2.4, s * 5, 2.4); line(bx, bz, fa, s * 5, -2.4, s * 5, 2.4); lay('metal', bx, bz, fa, s * 11.1 - 0.08, s * 11.1 + 0.08, -0.08, 0.08, 0, 3.4); lay('white', bx, bz, fa, s * 10.3 - 0.04, s * 10.3 + 0.04, -0.9, 0.9, 2.85, 3.9); lay('metal', bx, bz, fa, Math.min(s * 10.3, s * 11.1), Math.max(s * 10.3, s * 11.1), -0.05, 0.05, 3.2, 3.3); }
}

function ring(b, x, z, r) { for (let i = 0; i < 40; i++) { const a = i / 40 * Math.PI * 2, g = new BoxGeometry(r * 0.17, 0.08, 0.12); g.rotateY(-a - Math.PI / 2); g.translate(x + Math.cos(a) * r, 0.16, z + Math.sin(a) * r); b.add('paint', g); } }

function trees(b, town) {
    const leafy = [...town], conifer = [[50.3, -12.6, 1.12], [59.6, -19.4, 1.28], [60.6, -11.4, 0.95], [73, -40, 1.05], [71, -32, 1.2], [29.5, -4.4, 0.42], [37, -3.4, 0.5], [101, -30, 1.1], [99, -12, 0.9], [-50, -14, 1.1]].map(([x, z, s]) => ({ x, z, s: s * 0.72, y: -3.4 * s }));
    const put = (x, z, s = 1.35 + random() * 0.8) => leafy.push({ x, z, s });
    const free = (x, z) => !(x > -24 && x < 78 && z > -41 && z < 13) && !(x > -11 && x < 30 && z > 22 && z < 53) && !(x > 25 && x < 101 && z > 33 && z < 66) && !(x > -52 && x < -18 && z > -41 && z < -21);
    const own = [];
    for (let i = 0; i < 520 && own.length < 125; i++) { const x = -54 + random() * 157, z = -44 + random() * 112; if (insideParcel(x, z) < 2.5 || !free(x, z) || (x > 48 && x < 63 && z < -8) || (z > -44 && z < -40 && x < 45) || Math.hypot(x - 80, z + 42) < 13) continue; if (own.every(p => Math.hypot(p[0] - x, p[1] - z) > 4)) { own.push([x, z]); put(x, z); } }
    for (let x = 24; x < 76; x += 4.8) put(x + random() * 2, 16 + random() * 8); for (const [x, z] of [[-13, -30], [-9, -22], [-14, -15], [-10, -10]]) put(x, z); for (const [x, z] of [[42, -3.6], [31.5, -2.9]]) put(x, z, 0.8);
    // Plane trees along both sides of the street and the lanes
    for (let x = -330; x < 360; x += 7.5) for (const z of [-49.4, -66.2]) if (!(x > 44 && x < 68) && Math.abs(x - 116) > 9 && random() < 0.86) put(x + random() * 2, z, 1.5 + random() * 0.7);
    for (let z = -330; z < 330; z += 9) for (const x of [109.5, 122.5]) if (Math.abs(z + 57.5) > 13 && random() < 0.7) put(x, z + random() * 3, 1.3 + random() * 0.6);
    for (let i = 0; i < 900; i++) { const a = random() * 6.3, d = 330 + random() * 260; leafy.push({ x: 25 + Math.cos(a) * d, z: Math.sin(a) * d, s: 1.6 + random() * 1.4 }); }
    const [round, broad] = [leafy.filter((_, i) => i % 5 < 3), leafy.filter((_, i) => i % 5 >= 3)];
    standing(b.root, 'tree-round', round, SPECIES.round); standing(b.root, 'tree-broad', broad, SPECIES.broad); standing(b.root, 'tree-fir', conifer, SPECIES.fir);
}

function water(b) {
    const { x, z } = fountain;
    const pool = new Mesh(new CylinderGeometry(2.45, 2.45, 0.05, 32), new MeshStandardMaterial({ color: '#4aa7c4', roughness: 0.05, metalness: 0.25, emissive: '#2ab5ff', emissiveIntensity: 0 })); pool.position.set(x, 0.79, z); b.root.add(pool);
    const count = 1500, seedData = new Float32Array(count * 4); for (let i = 0; i < count * 4; i++) seedData[i] = random();
    const geometry = new BufferGeometry(); geometry.setAttribute('position', new BufferAttribute(new Float32Array(count * 3), 3)); geometry.setAttribute('seed', new BufferAttribute(seedData, 4));
    const material = new ShaderMaterial({
        uniforms: { uTime: { value: 0 }, uNight: { value: 0 }, uScale: { value: 500 } }, transparent: true, depthWrite: false, blending: AdditiveBlending,
        vertexShader: `attribute vec4 seed; uniform float uTime, uNight, uScale; varying vec3 vC; varying float vA;
            vec3 hue(float h){ return clamp(abs(fract(h+vec3(0.,.667,.333))*6.-3.)-1.,0.,1.); }
            void main(){ float jet=floor(seed.x*13.); float t=fract(uTime*.55+seed.y); float a=jet/12.*6.2832; vec3 p; float life;
              if(jet<12.){ float h=2.3; p=vec3(cos(a)*mix(2.1,.35,t),h*4.*t*(1.-t),sin(a)*mix(2.1,.35,t)); life=1.; }
              else { float r=seed.z*.75*t; p=vec3(cos(seed.w*6.28)*r,.55+4.6*4.*t*(1.-t)*.55,sin(seed.w*6.28)*r); life=1.-t*.4; }
              p+=(seed.zwz-.5)*.09; vec4 m=modelViewMatrix*vec4(p,1.); gl_Position=projectionMatrix*m; gl_PointSize=clamp(uScale*.07*(.5+seed.w)/-m.z,1.,14.);
              vC=mix(vec3(.82,.94,1.),hue(jet/13.+uTime*.06)*1.5+.12,uNight); vA=life*mix(.42,.7,uNight); }`,
        fragmentShader: 'varying vec3 vC; varying float vA; void main(){ float d=length(gl_PointCoord-.5); gl_FragColor=vec4(vC,vA*(1.-smoothstep(.12,.5,d))); }',
    });
    const jets = new Points(geometry, material); jets.position.set(x, 0.8, z); jets.frustumCulled = false; b.root.add(jets);
    return { water: material, pool: pool.material };
}

function flag(b) {
    b.cylinder('steel', 64.5, 0, 11, -26, 0.09, 0.05, 10);
    const cloth = drawingMaterial(600, 300, (c, w, h) => {
        c.fillStyle = '#1eb4d8'; c.fillRect(0, 0, w, h * 0.32); c.fillStyle = '#d9263b'; c.fillRect(0, h * 0.32, w, h * 0.36); c.fillStyle = '#fff'; c.fillRect(0, h * 0.34, w, h * 0.32); c.fillStyle = '#25a54a'; c.fillRect(0, h * 0.68, w, h * 0.32);
        c.fillStyle = '#fff'; c.beginPath(); c.arc(80, 48, 32, 0, 7); c.fill(); c.fillStyle = '#1eb4d8'; c.beginPath(); c.arc(92, 48, 32, 0, 7); c.fill(); c.fillStyle = '#fff';
        [[2, 3], [1, 4], [0, 5]].forEach(([from, n], row) => { for (let i = 0; i < n; i++) { const x = 130 + (from + i) * 22, y = 26 + row * 22; c.beginPath(); for (let k = 0; k < 10; k++) { const a = k * Math.PI / 5 - Math.PI / 2, r = k % 2 ? 3 : 7; c.lineTo(x + Math.cos(a) * r, y + Math.sin(a) * r); } c.fill(); } });
    }, { side: 2 });
    const item = new Mesh(new PlaneGeometry(4, 2, 20, 6), cloth); item.position.set(66.6, 9.8, -26); b.root.add(item);
    const rest = item.geometry.attributes.position.array.slice();
    return { wave(time) { const p = item.geometry.attributes.position; for (let i = 0; i < p.count; i++) { const k = (rest[i * 3] + 2) / 4; p.setZ(i, Math.sin(k * 7 - time * 4.2) * 0.26 * k); p.setY(i, rest[i * 3 + 1] - k * k * 0.18); } p.needsUpdate = true; } };
}

function traffic(b) {
    const part = (geometry, shade, x, y, z = 0) => { geometry = geometry.index ? geometry.toNonIndexed() : geometry; geometry.translate(x, y, z); geometry.setAttribute('color', new BufferAttribute(new Float32Array(geometry.attributes.position.count * 3).fill(shade), 3)); return geometry; };
    const cabin = new BoxGeometry(2.5, 0.56, 1.6), roof = cabin.attributes.position; for (let i = 0; i < roof.count; i++) if (roof.getY(i) > 0) { roof.setX(i, roof.getX(i) * 0.68); roof.setZ(i, roof.getZ(i) * 0.84); } cabin.computeVertexNormals();
    const body = mergeGeometries([part(new BoxGeometry(4.3, 0.5, 1.76), 1, 0, 0.62), part(new BoxGeometry(4.1, 0.2, 1.66), 0.9, 0, 0.93), part(cabin, 0.06, -0.15, 1.28), part(new BoxGeometry(1.62, 0.05, 1.34), 1, -0.15, 1.57), ...[-1.35, 1.35].flatMap(x => [-0.82, 0.82].map(z => { const w = new CylinderGeometry(0.32, 0.32, 0.2, 14); w.rotateX(Math.PI / 2); return part(w, 0.03, x, 0.32, z); }))]);
    const cars = new InstancedMesh(body, new MeshStandardMaterial({ color: '#ffffff', roughness: 0.3, metalness: 0.3, vertexColors: true }), 10), lights = new InstancedMesh(mergeGeometries([-0.6, 0.6].map(z => { const g = new BoxGeometry(0.1, 0.18, 0.34); g.translate(2.1, 0.68, z); return g; })), b.m.streetLamp, 10);
    const list = Array.from({ length: 10 }, (_, i) => ({ s: i % 2 ? 1 : -1, x: -230 + i * 52, v: 8 + (i * 7 % 5) }));
    list.forEach((_, i) => cars.setColorAt(i, new Color(['#f3f3f0', '#f3f3f0', '#2c3440', '#9fa8ad', '#b63a35'][i % 5]))); cars.frustumCulled = lights.frustumCulled = false; b.root.add(cars, lights);
    const dummy = new Object3D();
    return { drive(dt) { list.forEach((car, i) => { car.x += car.s * car.v * dt; if (car.x > 270) car.x = -240; if (car.x < -240) car.x = 270; dummy.position.set(car.x, 0, -57.5 + car.s * 2.4); dummy.rotation.y = car.s > 0 ? 0 : Math.PI; dummy.updateMatrix(); cars.setMatrixAt(i, dummy.matrix); lights.setMatrixAt(i, dummy.matrix); }); cars.instanceMatrix.needsUpdate = lights.instanceMatrix.needsUpdate = true; } };
}

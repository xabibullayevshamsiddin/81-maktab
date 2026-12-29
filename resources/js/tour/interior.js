import { BoxGeometry, CylinderGeometry, Mesh, PlaneGeometry, TorusGeometry } from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { fittings } from './fittings.js';
import { gym } from './gym.js';
import { hall } from './hall.js';
import { canteen as C, gallery as G, hallX, passage, pavilion as P, strip as S, tall as B } from './layout.js';
import { drawingMaterial, pictureMaterial, random } from './materials.js';
import { standing } from './nature.js';
import { teaching, teachingWalls } from './school.js';

const windows = (list, width, y0, y1, out) => list.map(c => ({ a: c - width / 2, b: c + width / 2, y0, y1, fill: 'window', out }));
const gap = (a, b, y1 = 2.25) => ({ a, b, y0: 0, y1 });
const shape = parts => mergeGeometries(parts.map(([w, h, d, x, y, z]) => { const g = new BoxGeometry(w, h, d); g.translate(x, y, z); return g; }));

export function buildInterior(b) {
    const f = fittings(b), plants = [];
    b.plain = name => { const m = b.m[name].clone(); m.vertexColors = false; m.onBeforeCompile = b.m[name].onBeforeCompile; m.customProgramCacheKey = b.m[name].customProgramCacheKey; return m; };
    walls(b);
    teachingWalls(b);
    foyer(b, f, plants);
    gym(b, spots);
    hall(b, f, shape, spots);
    canteen(b);
    teaching(b, f, { shape, spots, drape, plants });
    standing(b.root, 'plant', plants, { height: 1.902, card: 1.98, tone: [1.5, 1.6, 1.3], shadow: false, indoor: true });
}

function walls(b) {
    // Gym and assembly hall
    b.wall('x', B.z0, B.x0, hallX, { h: B.h, neg: 'facade', pos: 'gymSide', plinth: -1, openings: windows([1, 4.5, 8, 11.5, 15, 18.5], 2, 2.75, 5.15, -1) });
    b.wall('x', B.z0, hallX, B.x1, { h: B.h, neg: 'facade', pos: 'cream2', plinth: -1, openings: windows([29.5, 33.2, 36.9, 40.6], 1.9, 2.35, 5.5, -1) });
    b.wall('z', B.x0, B.z0, B.z1, { h: B.h, neg: 'facade', pos: 'gymLime', plinth: -1 });
    b.wall('z', B.x1, B.z0, B.z1, { h: B.h, neg: 'cream2', pos: 'facade', plinth: 1 });
    b.wall('z', hallX, B.z0, B.z1, { h: B.h, neg: 'gymLime', pos: 'cream2' });
    b.wall('x', B.z1, B.x0, hallX, { h: S.h, neg: 'gymWall', pos: 'wall', openings: [gap(0.3, 2.1)] });
    b.wall('x', B.z1, hallX, B.x1, { h: S.h, neg: 'cream2', pos: 'wall', openings: [gap(38.1, 39.9)] });
    b.wall('x', B.z1, B.x0, hallX, { base: S.h, h: B.h - S.h, neg: 'gymWall', pos: 'facade', openings: windows([2.5, 7, 11.5, 16], 1.5, 5.35, 6.15, 1) });
    b.wall('x', B.z1, hallX, B.x1, { base: S.h, h: B.h - S.h, neg: 'cream2', pos: 'facade', openings: windows([29.5, 33.2, 36.9, 40.6], 1.6, 5.3, 6.2, 1) });
    // Corridor behind them
    b.wall('z', S.x0, S.z0, S.z1, { h: S.h, neg: 'facade', pos: 'wall', plinth: -1 });
    b.wall('z', S.x1, S.z0, S.z1, { h: S.h, neg: 'wall', pos: 'facade', plinth: 1, openings: windows([-21.7], 1.8, 1, 2.7, 1) });
    b.wall('x', S.z1, S.x0, C.x1, { h: S.h, neg: 'wall', pos: 'wallpaper', openings: [gap(14.1, 15.9)] });
    b.wall('x', S.z1, S.x0, C.x1, { base: S.h, h: C.h - S.h, neg: 'facade', pos: 'wallpaper' });
    b.wall('x', S.z1, C.x1, P.x1, { h: S.h, neg: 'wall', pos: 'wall', openings: [{ a: 19.5, b: 23.6, y0: 0, y1: 2.9 }] });
    b.wall('x', S.z1, P.x1, S.x1, { h: S.h, neg: 'wall', pos: 'facade', plinth: 1, openings: windows([31.5, 35, 38.5, 42], 1.7, 1, 2.7, 1) });
    // Canteen
    b.wall('z', C.x0, C.z0, C.z1, { h: C.h, neg: 'facade', pos: 'wallpaper', plinth: -1 });
    b.wall('x', C.z1, C.x0, C.x1, { h: C.h, neg: 'wallpaper', pos: 'facade', plinth: 1, openings: windows([1, 4.8, 8.6, 12.4, 16.2], 1.9, 0.7, 3, 1) });
    b.wall('z', C.x1, C.z0, C.z1, { h: C.h, neg: 'wallpaper', pos: 'gold' });
    b.wall('z', C.x1, C.z1, G.z1, { h: G.h, neg: 'facade', pos: 'gold', plinth: -1 });
    // Gallery and entrance
    b.wall('z', G.x1, P.z1, G.z1, { h: G.h, neg: 'wall', pos: 'facade', plinth: 1, openings: windows([-10.4, -8.2, -6, -3.8, -1.6], 1.8, 0.9, 2.7, 1) });
    b.wall('z', G.x1, P.z0, P.z1, { h: G.h, neg: 'wall', pos: 'tambour', openings: [{ a: -17, b: -13.8, y0: 0, y1: 2.75 }] });
    b.wall('z', P.x1, P.z0, P.z1, { h: P.h, neg: 'tambour', pos: 'facade', plinth: 1, openings: [{ a: -16.8, b: -14, y0: 0, y1: 2.7 }] });
    b.wall('x', P.z1, P.x0, P.x1, { h: P.h, neg: 'tambour', pos: 'facade', plinth: 1, openings: windows([26.6], 1.7, 1, 2.7, 1) });
    // Inside face of the four-storey block where the gallery meets it
    const [pa, pb] = passage; b.box('foyerBlue', G.x0 + 0.15, pa, 0, G.h, -0.2, -0.15); b.box('foyerBlue', pb, G.x1 - 0.15, 0, G.h, -0.2, -0.15); b.box('foyerBlue', pa, pb, 2.7, G.h, -0.2, -0.15);
    // Deep cream reveal with a dark edge and a granite threshold
    for (const [a, c] of [[pa, pa + 0.03], [pb - 0.03, pb]]) b.box('cream2', a, c, 0.04, 2.7, -0.2, 0.2); b.box('cream2', pa, pb, 2.67, 2.7, -0.2, 0.2);
    for (const [a, c] of [[pa - 0.05, pa + 0.01], [pb - 0.01, pb + 0.05]]) b.box('graniteDark', a, c, 0.04, 2.75, -0.23, -0.19); b.box('graniteDark', pa - 0.05, pb + 0.05, 2.69, 2.75, -0.23, -0.19); b.box('black', pa, pb, 0.046, 0.056, -0.75, 0.25);

    for (const [name, r, h] of [['tileGrey', { ...B, x0: hallX }, 6.7], ['marble', S, 3.3], ['marble', C, 4.2], ['marble', G, 3.3], ['marble', P, 3.4]]) {
        b.panel(name, r.x0, r.x1, r.z0, r.z1, 0.04);
        b.panel('ceiling', r.x0, r.x1, r.z0, r.z1, h, true, 0.78);
    }
    b.panel('ceiling', B.x0, hallX, B.z0, B.z1, 7.1, true, 0.8);
}

const spots = (b, list, r = 0.16) => b.instances(new CylinderGeometry(r, r, 0.05, 16), b.m.lamp, list.map(p => [p]), { cast: false, receive: false });

function skirting(b, r, name = 'black', h = 0.3) {
    // Drawn slightly off the walls; doors are wide enough to stay clear.
    b.box(name, r.x0 + 0.15, r.x1 - 0.15, 0.04, 0.05, r.z0 + 0.15, r.z0 + 0.65);
    b.box(name, r.x0 + 0.15, r.x1 - 0.15, 0.04, 0.05, r.z1 - 0.65, r.z1 - 0.15);
    return h;
}

function foyer(b, f, plants) {
    b.picture(pictureMaterial('board'), 'z', C.x1 + 0.17, -9.4, 1.75, 6.9, 2.55, 1);
    b.box('black', C.x1 + 0.15, C.x1 + 0.2, 0.04, 0.45, C.z0 + 0.2, -0.2);
    b.box('black', C.x1 + 0.15, C.x1 + 1.05, 0.04, 0.052, C.z0 + 0.2, -0.2);
    b.picture(pictureMaterial('mural'), 'z', S.x0 + 0.17, -21.75, 1.78, 5.9, 2.95, 1);
    b.picture(pictureMaterial('eco'), 'x', P.z0 + 0.17, 26.5, 1.75, 3.4, 2.75, 1);
    skirting(b, S);

    // The painted steppe beside the writers' wall
    const steppe = drawingMaterial(1024, 330, (c, w, h) => {
        const sky = c.createLinearGradient(0, 0, 0, h); sky.addColorStop(0, '#8cc4e6'); sky.addColorStop(0.55, '#e8f1ee'); sky.addColorStop(0.62, '#e9b978'); sky.addColorStop(1, '#d6904a');
        c.fillStyle = sky; c.fillRect(0, 0, w, h);
        c.fillStyle = 'rgba(255,255,255,.75)'; for (const [x, y] of [[120, 60], [420, 40], [760, 75]]) for (let i = 0; i < 6; i++) { c.beginPath(); c.arc(x + i * 22, y + (i % 2) * 9, 20, 0, 7); c.fill(); }
        c.fillStyle = '#c98343'; c.fillRect(640, 175, 330, 110); for (let i = 0; i < 9; i++) c.fillRect(640 + i * 38, 160, 22, 20);
        c.fillStyle = '#b36c37'; c.beginPath(); c.moveTo(560, 290); c.lineTo(575, 60); c.lineTo(620, 60); c.lineTo(636, 290); c.fill();
        c.fillStyle = '#2c6fb5'; for (const y of [90, 140, 190]) c.fillRect(566, y, 64, 10); c.beginPath(); c.arc(597, 60, 24, Math.PI, 0); c.fill();
        c.fillStyle = '#2f8fc4'; for (const x of [730, 850]) { c.beginPath(); c.arc(x, 178, 38, Math.PI, 0); c.fill(); }
        c.fillStyle = '#5f9c4a'; for (let i = 0; i < 16; i++) { c.beginPath(); c.arc(30 + i * 33, 285 + (i % 3) * 8, 26, Math.PI, 0); c.fill(); }
    }, { indoor: true });
    b.picture(steppe, 'x', S.z0 + 0.17, 7, 1.8, 8.6, 2.75, 1);
    b.box('blue', 3.4, 6.2, 0.42, 0.47, S.z0 + 0.25, S.z0 + 0.6); for (const x of [3.6, 6]) { b.box('blue', x - 0.04, x + 0.04, 0.04, 0.42, S.z0 + 0.28, S.z0 + 0.34); b.box('blue', x - 0.04, x + 0.04, 0.04, 0.42, S.z0 + 0.52, S.z0 + 0.58); } b.solid(3.3, 6.3, S.z0, S.z0 + 0.65);
    f.openDoor('x', S.z0, 0.3, 2.1, -1, { text: 'SPORT ZAL' }); f.openDoor('x', S.z0, 38.1, 39.9, -1, { text: 'FAOLLAR ZALI' }); f.openDoor('x', S.z1, 14.1, 15.9, 1, { text: 'OSHXONA' });
    f.shutDoor('x', S.z1 - 0.15, 1.2, -1, { text: 'XO‘JALIK' }); f.shutDoor('x', S.z0 + 0.15, 30, 1, { leaves: 2, width: 0.8 });
    for (const x of [13.2, 17, 27.4, 33.2, 36, 42]) f.poster('x', S.z0 + 0.15, x, 1.85, 1.5, 0.95, 1, x % 2 > 1 ? 'award' : 'board'); for (const x of [5, 8, 11]) f.poster('x', S.z1 - 0.15, x, 1.85, 1.5, 0.95, -1, 'board');
    entrance(b, f);
    for (const [x, y] of [[19.05, 2], [19.05, 1.3], [23.7, 2.1], [23.7, 1.55]]) f.poster('x', -0.2, x, y, 0.55, 0.4, -1, 'award');

    // Coloured counting lines on the marble
    ['red', 'green', 'purple', 'blue', 'yellow'].forEach((name, i) => {
        for (let z = -14 + i * 0.5; z < -1.2; z += 0.85) b.box(name, 20.3 + i * 0.38, 20.42 + i * 0.38, 0.045, 0.055, z, z + 0.5);
        b.cylinder(name, 20.36 + i * 0.38, 0.045, 0.056, -14.6 + i * 0.5, 0.24, 0.24, 20);
    });
    for (let x = 0.4; x < 43; x += 1.3) if (x < 19 || x > 24) b.box('purple', x, x + 0.75, 0.045, 0.055, -21.8, -21.65);
    for (const x of [30, 34, 38, 42]) { b.box('blue', x - 1, x + 1, 0.42, 0.47, -19.3, -18.9); b.box('steel', x - 0.9, x - 0.85, 0.04, 0.42, -19.2, -19); b.box('steel', x + 0.85, x + 0.9, 0.04, 0.42, -19.2, -19); }

    // Potted trees under the gallery windows and beside the passage
    ['pot', 'pot', 'blue', 'pot', 'yellow'].forEach((name, k) => { for (let i = k; i < 10; i += 5) { const z = -11.3 + i * 1.14; b.cylinder(name, 24, 0.04, 0.42, z, 0.15, 0.2, 14); plants.push({ x: 24, y: 0.34, z, s: 0.52 + random() * 0.2 }); } });
    for (const x of [19.1, 23.8]) { b.cylinder('pot', x, 0.04, 0.42, -0.62, 0.16, 0.21, 14); plants.push({ x, y: 0.34, z: -0.62, s: 0.72 }); }
    b.solid(23.65, 24.4, -11.7, -0.6);

    const lights = [];
    for (let z = -16; z < 0; z += 2.7) lights.push([20.3, 3.27, z], [23, 3.27, z]);
    for (let x = 1; x < 44; x += 3.6) lights.push([x, 3.27, -21.7]);
    lights.push([26.5, 3.37, -15.4]);
    for (const z of [1.5, 4, 8]) lights.push([23, 3.17, z]);
    spots(b, lights);
}


function radiator(b, x, z, w) { for (let i = 0; i < w / 0.1; i++) b.box('plastic', x - w / 2 + i * 0.1, x - w / 2 + i * 0.1 + 0.075, 0.3, 0.9, z, z + 0.09); }


function canteen(b) {
    const top = shape([[1.35, 0.05, 0.85, 0, 0.75, 0]]);
    const legs = shape([[0.05, 0.75, 0.05, -0.6, 0.37, -0.35], [0.05, 0.75, 0.05, 0.6, 0.37, -0.35], [0.05, 0.75, 0.05, -0.6, 0.37, 0.35], [0.05, 0.75, 0.05, 0.6, 0.37, 0.35]]);
    const chairSeat = shape([[0.4, 0.05, 0.4, 0, 0.45, 0], [0.4, 0.09, 0.03, 0, 0.88, 0.2], [0.4, 0.05, 0.03, 0, 0.72, 0.2]]);
    const chairLegs = shape([[-0.17, -0.17], [0.17, -0.17], [-0.17, 0.17], [0.17, 0.17]].map(([x, z]) => [0.03, z > 0 ? 0.92 : 0.45, 0.03, x, z > 0 ? 0.46 : 0.22, z]));
    const tables = [], chairs = [];
    for (const x of [2.2, 5.6, 9, 12.4]) for (const z of [-15.6, -12.4, -9.4]) {
        tables.push([[x, 0.04, z]]);
        for (const [dx, dz, a] of [[-0.33, 0.62, 0], [0.33, 0.62, 0], [-0.33, -0.62, Math.PI], [0.33, -0.62, Math.PI]]) chairs.push([[x + dx, 0.04, z + dz], a + (random() - 0.5) * 0.25]);
        b.solid(x - 0.7, x + 0.7, z - 0.9, z + 0.9);
    }
    b.instances(top, b.plain('cream'), tables); b.instances(legs, b.plain('steel'), tables, { cast: false });
    b.instances(chairSeat, b.plain('cream'), chairs); b.instances(chairLegs, b.plain('steel'), chairs, { cast: false });
    // Serving hatches to the kitchen
    for (const z of [-15.8, -13, -10.2]) { b.box('black', C.x0 + 0.15, C.x0 + 0.18, 1.05, 2.45, z - 0.9, z + 0.9); for (const [y0, y1, z0, z1] of [[0.98, 1.05, -1, 1], [2.45, 2.52, -1, 1], [1.05, 2.45, -1, -0.9], [1.05, 2.45, 0.9, 1], [1.7, 1.76, -0.9, 0.9]]) b.box('plastic', C.x0 + 0.15, C.x0 + 0.24, y0, y1, z + z0, z + z1); }
    b.box('black', C.x0 + 0.15, C.x0 + 1.1, 0.045, 0.052, C.z0 + 0.15, C.z1 - 0.15);
    for (const x of [1, 4.8, 8.6, 12.4, 16.2]) for (const s of [-1, 1]) { const g = new PlaneGeometry(0.75, 3, 14, 1), p = g.attributes.position; for (let i = 0; i < p.count; i++) p.setZ(i, Math.sin(p.getX(i) * 26) * 0.04); g.computeVertexNormals(); g.rotateY(Math.PI); g.translate(x + s * 0.85, 1.75, C.z1 - 0.3); b.add('plastic', g); }
    // Coffered ceiling and two chandeliers
    for (const x of [-0.5, 4.5, 9.5, 14.5]) b.box('ceiling', x, x + 0.5, 3.95, 4.2, C.z0 + 0.15, C.z1 - 0.15);
    b.box('ceiling', C.x0, C.x1, 3.95, 4.2, -13, -12.5);
    const lights = []; for (let x = 0.5; x < 18; x += 1.9) lights.push([x, 4.17, -17.6], [x, 4.17, -13.5], [x, 4.17, -12], [x, 4.17, -7.9]);
    spots(b, lights, 0.13);
    for (const x of [7, 12]) { for (let r = 0; r < 3; r++) { const g = new TorusGeometry(0.62 - r * 0.18, 0.035, 6, 24); g.rotateX(Math.PI / 2); g.translate(x, 3.5 - r * 0.16, -14.7); b.root.add(new Mesh(g, b.m.lamp)); } b.cylinder('steel', x, 3.4, 4.2, -14.7, 0.02); }
}



// Glazed doors: the outer pair stands open to the yard, the inner pair leads from the lobby to the foyer.
function entrance(b, f) {
    const X = P.x1, I = G.x1;
    f.glassLeaf(X, -14.78, -Math.PI / 2, 0.76, 2.62); f.glassLeaf(X + 0.08, -16.76, 0.3, 0.98, 2.62); f.glassLeaf(X + 0.08, -14.8, -0.22, 0.98, 2.62);
    b.solid(X - 0.1, X + 0.1, -14.78, -14); b.box('steel', X - 0.4, X + 0.4, 0.045, 0.055, -16.7, -14.1);
    f.glassLeaf(I, -17, -Math.PI / 2, 0.62, 2.7); f.glassLeaf(I, -13.8, Math.PI / 2, 0.62, 2.7); f.glassLeaf(I + 0.06, -16.36, 0.12, 0.95, 2.66); f.glassLeaf(I + 0.06, -14.44, -0.12, 0.95, 2.66);
    b.solid(I - 0.1, I + 0.1, -17, -16.4); b.solid(I - 0.1, I + 0.1, -14.4, -13.8);
    b.picture(drawingMaterial(256, 96, (c, w, h) => { c.fillStyle = '#0d7a43'; c.fillRect(0, 0, w, h); c.fillStyle = '#fff'; c.font = '800 62px Arial'; c.textAlign = 'center'; c.fillText('EXIT', w / 2, 70); }, { basic: true, toneMapped: false }), 'z', I - 0.18, -15.4, 2.95, 0.5, 0.19, -1);
    b.box('black', 25.2, 27.9, 0.045, 0.06, -16.6, -14.2);
    // Flags, bookshelf tree and poufs of the green corner
    for (const [name, z] of [['plastic', -13.35], ['green', -12.5]]) { b.cylinder(name, 24.05, 0.35, 2.25, z, 0.24, 0.02, 14); b.cylinder('brassy', 24.05, 2.25, 2.35, z, 0.03, 0.01, 8); b.cylinder('iron', 24.05, 0.04, 0.35, z, 0.14, 0.1, 10); }
    b.box('red', 23.5, 24, 0.04, 0.5, -18.2, -17.7); b.box('green', 19, 19.6, 0.04, 0.5, -18.2, -17.6);
}
function drape(b, x, z, y0, y1, width, alongZ, pinch = 0, cloth = 'curtain') {
    const g = new PlaneGeometry(width, y1 - y0, Math.max(8, Math.round(width * 14)), 6), p = g.attributes.position;
    for (let i = 0; i < p.count; i++) {
        const t = (p.getY(i) + (y1 - y0) / 2) / (y1 - y0), u = p.getX(i);
        p.setZ(i, Math.sin(u * 22) * 0.045);
        if (pinch) p.setX(i, u * (0.35 + 0.65 * Math.min(1, Math.abs(t - 0.32) * 1.7)) + pinch * (1 - t) * 0.4);
    }
    g.computeVertexNormals(); if (alongZ) g.rotateY(Math.PI / 2);
    g.translate(x, (y0 + y1) / 2, z); b.add(cloth, g);
}

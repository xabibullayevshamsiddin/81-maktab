import { BoxGeometry, ConeGeometry, CylinderGeometry, Mesh, PlaneGeometry, SphereGeometry, TorusGeometry } from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { canteen as C, classroom as R, gallery as G, hallX, pavilion as P, stairs as T, strip as S, tall as B } from './layout.js';
import { drawingMaterial, pictureMaterial, random } from './materials.js';

const windows = (list, width, y0, y1, out) => list.map(c => ({ a: c - width / 2, b: c + width / 2, y0, y1, fill: 'window', out }));
const door = (a, b, y1 = 2.5) => ({ a, b, y0: 0, y1, fill: 'door' });
const shape = parts => mergeGeometries(parts.map(([w, h, d, x, y, z]) => { const g = new BoxGeometry(w, h, d); g.translate(x, y, z); return g; }));

export function buildInterior(b, images) {
    walls(b);
    foyer(b, images);
    gym(b);
    hall(b, images);
    canteen(b);
    stairwell(b);
    classroom(b);
}

function walls(b) {
    // Gym and assembly hall
    b.wall('x', B.z0, B.x0, hallX, { h: B.h, neg: 'facade', pos: 'gymWall', plinth: -1, openings: windows([2, 6, 10, 14, 18], 2.3, 2.7, 5.4, -1) });
    b.wall('x', B.z0, hallX, B.x1, { h: B.h, neg: 'facade', pos: 'wall', plinth: -1, openings: windows([29.5, 33.2, 36.9, 40.6], 1.8, 2.3, 5.5, -1) });
    b.wall('z', B.x0, B.z0, B.z1, { h: B.h, neg: 'facade', pos: 'gymWall', plinth: -1 });
    b.wall('z', B.x1, B.z0, B.z1, { h: B.h, neg: 'wall', pos: 'facade', plinth: 1 });
    b.wall('z', hallX, B.z0, B.z1, { h: B.h, neg: 'gymWall', pos: 'wall' });
    b.wall('x', B.z1, B.x0, hallX, { h: S.h, neg: 'gymWall', pos: 'wall', openings: [door(8, 10)] });
    b.wall('x', B.z1, hallX, B.x1, { h: S.h, neg: 'wall', pos: 'wall', openings: [door(38, 40)] });
    b.wall('x', B.z1, B.x0, hallX, { base: S.h, h: B.h - S.h, neg: 'gymWall', pos: 'facade' });
    b.wall('x', B.z1, hallX, B.x1, { base: S.h, h: B.h - S.h, neg: 'wall', pos: 'facade', openings: windows([29.5, 33.2, 36.9, 40.6], 1.6, 5.3, 6.2, 1) });
    // Corridor behind them
    b.wall('z', S.x0, S.z0, S.z1, { h: S.h, neg: 'facade', pos: 'wall', plinth: -1 });
    b.wall('z', S.x1, S.z0, S.z1, { h: S.h, neg: 'wall', pos: 'facade', plinth: 1, openings: windows([-21.7], 1.8, 1, 2.7, 1) });
    b.wall('x', S.z1, S.x0, C.x1, { h: S.h, neg: 'wall', pos: 'wallpaper', openings: [door(14, 16)] });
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
    b.wall('z', G.x1, P.z0, P.z1, { h: G.h, neg: 'wall', pos: 'wall', openings: [{ a: -17.4, b: -13, y0: 0, y1: 2.9 }] });
    b.wall('z', P.x1, P.z0, P.z1, { h: P.h, neg: 'wall', pos: 'facade', plinth: 1, openings: [{ a: -16.8, b: -14, y0: 0, y1: 2.7 }] });
    b.wall('x', P.z1, P.x0, P.x1, { h: P.h, neg: 'wall', pos: 'facade', plinth: 1, openings: windows([26.6], 1.7, 1, 2.7, 1) });
    // Inside face of the four-storey block where the gallery meets it
    b.box('wall', G.x0 + 0.15, 20, 0, G.h, -0.2, -0.15); b.box('wall', 23, G.x1 - 0.15, 0, G.h, -0.2, -0.15); b.box('wall', 20, 23, 2.6, G.h, -0.2, -0.15);
    b.wall('z', T.x0, T.z0, T.z1, { h: 6.6, neg: 'wall', pos: 'beige' });
    b.wall('z', T.x1, T.z0, T.z1, { h: T.h, neg: 'beige', pos: 'wall', openings: [door(5.6, 6.8, 2.3)] });
    b.wall('x', R.z1, R.x0, R.x1, { h: R.h, neg: 'wall', pos: 'wall' });
    b.wall('z', R.x1, R.z0, R.z1, { h: R.h, neg: 'wall', pos: 'wall' });

    for (const [name, r, h] of [['redFloor', { ...B, x0: hallX }, 6.7], ['marble', S, 3.3], ['marble', C, 4.2], ['marble', G, 3.3], ['marble', P, 3.4], ['parquet', R, 3.2]]) {
        b.panel(name, r.x0, r.x1, r.z0, r.z1, 0.04);
        b.panel('ceiling', r.x0, r.x1, r.z0, r.z1, h, true, 0.78);
    }
    b.panel('marble', T.x0, T.x1, T.z0, T.z1, 0.04);
    b.panel('ceiling', 20, T.x1, T.z0, T.z1, 3.2, true, 0.8);
    b.panel('ceiling', T.x0, 20, T.z0, 5, 3.2, true, 0.8);
    b.panel('ceiling', T.x0, 20, 5, T.z1, 6.4, true, 0.6);
    b.box('wall', 19.95, 20.05, 3.2, 6.4, 5, T.z1); b.box('wall', T.x0, 20, 3.2, 6.4, 4.95, 5.05);
    b.panel('ceiling', B.x0, hallX, B.z0, B.z1, 7.1, true, 0.8);
}

const spots = (b, list, r = 0.16) => b.instances(new CylinderGeometry(r, r, 0.05, 16), b.m.lamp, list.map(p => [p]), { cast: false, receive: false });

function skirting(b, r, name = 'black', h = 0.3) {
    // Drawn slightly off the walls; doors are wide enough to stay clear.
    b.box(name, r.x0 + 0.15, r.x1 - 0.15, 0.04, 0.05, r.z0 + 0.15, r.z0 + 0.65);
    b.box(name, r.x0 + 0.15, r.x1 - 0.15, 0.04, 0.05, r.z1 - 0.65, r.z1 - 0.15);
    return h;
}

function foyer(b, images) {
    b.picture(pictureMaterial(images.board), 'z', C.x1 + 0.17, -9.4, 1.75, 6.9, 2.55, 1);
    b.box('black', C.x1 + 0.15, C.x1 + 0.2, 0.04, 0.45, C.z0 + 0.2, -0.2);
    b.box('black', C.x1 + 0.15, C.x1 + 1.05, 0.04, 0.052, C.z0 + 0.2, -0.2);
    b.picture(pictureMaterial(images.mural), 'z', S.x0 + 0.17, -21.75, 1.78, 5.9, 2.95, 1);
    b.picture(pictureMaterial(images.eco), 'x', P.z0 + 0.17, 26.5, 1.75, 3.4, 2.75, 1);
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
    b.picture(steppe, 'x', S.z0 + 0.17, 3.2, 1.8, 8.6, 2.75, 1);

    // Coloured counting lines on the marble
    ['red', 'green', 'purple', 'blue', 'yellow'].forEach((name, i) => {
        for (let z = -14 + i * 0.5; z < -1.2; z += 0.85) b.box(name, 20.3 + i * 0.38, 20.42 + i * 0.38, 0.045, 0.055, z, z + 0.5);
        b.cylinder(name, 20.36 + i * 0.38, 0.045, 0.056, -14.6 + i * 0.5, 0.24, 0.24, 20);
    });
    for (let x = 0.4; x < 43; x += 1.3) if (x < 19 || x > 24) b.box('purple', x, x + 0.75, 0.045, 0.055, -21.8, -21.65);
    for (const x of [30, 34, 38, 42]) { b.box('blue', x - 1, x + 1, 0.42, 0.47, -19.3, -18.9); b.box('steel', x - 0.9, x - 0.85, 0.04, 0.42, -19.2, -19); b.box('steel', x + 0.85, x + 0.9, 0.04, 0.42, -19.2, -19); }

    // Pot plants under the gallery windows
    const leaves = [];
    for (let i = 0; i < 16; i++) {
        const blade = new SphereGeometry(0.17, 5, 3); blade.scale(1, 0.28, 0.6);
        blade.translate(0.17, 0, 0); blade.rotateZ(0.25 + (i % 3) * 0.3); blade.rotateY(i * 2.4); blade.translate(0, 0.62 + (i % 5) * 0.13, 0); leaves.push(blade);
    }
    const pots = []; for (let z = -11.4; z < -0.6; z += 1.05) pots.push([[24, 0.04, z], random() * 6, 0.85 + random() * 0.35]);
    const plain = name => { const m = b.m[name].clone(); m.vertexColors = false; m.onBeforeCompile = b.m[name].onBeforeCompile; m.customProgramCacheKey = b.m[name].customProgramCacheKey; return m; };
    b.plain = plain;
    b.instances(mergeGeometries(leaves), plain('leaf'), pots, { cast: false });
    const pot = new CylinderGeometry(0.19, 0.14, 0.38, 10); pot.translate(0, 0.19, 0);
    b.instances(pot, plain('pot'), pots, { cast: false });
    b.solid(23.7, 24.4, -11.8, -0.4);

    const lights = [];
    for (let z = -16; z < 0; z += 2.7) lights.push([20.3, 3.27, z], [23, 3.27, z]);
    for (let x = 1; x < 44; x += 3.6) lights.push([x, 3.27, -21.7]);
    lights.push([26.5, 3.37, -15.4]);
    for (const z of [1.5, 4, 8]) lights.push([23, 3.17, z]);
    spots(b, lights);
}

function gym(b) {
    const floor = drawingMaterial(1536, 984, (c, w, h) => {
        c.fillStyle = '#d99a3e'; c.fillRect(0, 0, w, h);
        for (let i = 0; i < 60; i++) { c.fillStyle = `rgba(90,50,10,${0.03 + random() * 0.06})`; c.fillRect(0, i * h / 60, w, 1.5); }
        c.fillStyle = '#4d9fce'; c.fillRect(110, 100, w - 220, h - 200);
        c.lineWidth = 7; c.strokeStyle = '#b52f35'; c.strokeRect(150, 140, w - 300, h - 280);
        c.beginPath(); c.moveTo(w / 2, 140); c.lineTo(w / 2, h - 140); c.stroke(); c.beginPath(); c.arc(w / 2, h / 2, 110, 0, 7); c.stroke();
        c.strokeStyle = '#e8b13c'; for (const x of [150, w - 150 - 250]) c.strokeRect(x, h / 2 - 120, 250, 240);
        for (const [x, s] of [[150, 1], [w - 150, -1]]) { c.beginPath(); c.arc(x, h / 2, 330, s > 0 ? -1.2 : Math.PI - 1.2, s > 0 ? 1.2 : Math.PI + 1.2); c.stroke(); }
        c.strokeStyle = '#f5f3ea'; c.lineWidth = 5; for (const x of [w / 2 - 200, w / 2 + 200]) { c.beginPath(); c.moveTo(x, 140); c.lineTo(x, h - 140); c.stroke(); }
    }, { indoor: true, roughness: 0.18 });
    const plane = new Mesh(new PlaneGeometry(hallX - B.x0 - 0.3, B.z1 - B.z0 - 0.3), floor);
    plane.rotation.x = -Math.PI / 2; plane.position.set((B.x0 + hallX) / 2, 0.045, (B.z0 + B.z1) / 2); plane.receiveShadow = true;
    b.root.add(plane);
    for (let x = 0.5; x < hallX; x += 4) b.box('ceiling', x - 0.2, x + 0.2, 6.5, 7.1, B.z0 + 0.15, B.z1 - 0.15);
    // Net across the middle
    const xm = (B.x0 + hallX) / 2;
    const net = drawingMaterial(1024, 128, (c, w, h) => { c.clearRect(0, 0, w, h); c.strokeStyle = 'rgba(245,245,240,.9)'; c.lineWidth = 1.6; for (let x = 0; x <= w; x += 13) { c.beginPath(); c.moveTo(x, 0); c.lineTo(x, h); c.stroke(); } for (let y = 0; y <= h; y += 13) { c.beginPath(); c.moveTo(0, y); c.lineTo(w, y); c.stroke(); } c.fillStyle = '#fff'; c.fillRect(0, 0, w, 10); }, { indoor: true, transparent: true, side: 2 });
    b.picture(net, 'z', xm, -32.2, 1.95, 10.5, 1, 1);
    for (const z of [-37.5, -26.9]) { b.cylinder('steel', xm, 0.04, 2.55, z, 0.06); b.solid(xm - 0.15, xm + 0.15, z - 0.15, z + 0.15); }
    // Hoops, wall bars, benches, radiators
    for (const [x, s] of [[B.x0 + 0.15, 1], [hallX - 0.15, -1]]) {
        b.box('plastic', Math.min(x + s * 0.9, x + s * 0.95), Math.max(x + s * 0.9, x + s * 0.95), 2.9, 3.95, -33.1, -31.3);
        b.box('steel', Math.min(x, x + s * 0.9), Math.max(x, x + s * 0.9), 3.2, 3.28, -32.25, -32.15);
        const ring = new TorusGeometry(0.23, 0.02, 6, 20); ring.rotateX(Math.PI / 2); ring.translate(x + s * 1.2, 3.05, -32.2); b.add('red', ring);
    }
    for (const x of [12, 13.1, 14.2]) { for (let y = 0.3; y < 2.8; y += 0.2) b.box('desk', x - 0.45, x + 0.45, y, y + 0.04, B.z1 - 0.32, B.z1 - 0.26); b.box('desk', x - 0.5, x - 0.45, 0, 2.8, B.z1 - 0.34, B.z1 - 0.15); b.box('desk', x + 0.45, x + 0.5, 0, 2.8, B.z1 - 0.34, B.z1 - 0.15); }
    b.box('wood', 1, 19, 0.36, 0.42, -39.1, -38.75); for (let x = 1.2; x < 19; x += 2.9) b.box('wood', x, x + 0.06, 0.04, 0.36, -39, -38.85); b.solid(1, 19, -39.3, -38.7);
    b.box('mat', 17.4, 19.4, 0.04, 0.7, -29, -26.5); b.solid(17.4, 19.4, -29, -26.5);
    for (const x of [2, 6, 10, 14, 18]) radiator(b, x, B.z0 + 0.2, 1.6);
    spots(b, [2.5, 6.5, 10.5, 14.5, 18.5].flatMap(x => [[x, 7.05, -36], [x, 7.05, -28.5]]), 0.28);
}

function radiator(b, x, z, w) { for (let i = 0; i < w / 0.1; i++) b.box('plastic', x - w / 2 + i * 0.1, x - w / 2 + i * 0.1 + 0.075, 0.3, 0.9, z, z + 0.09); }

function drape(b, x, z, y0, y1, width, alongZ, pinch = 0) {
    const g = new PlaneGeometry(width, y1 - y0, 28, 6), p = g.attributes.position;
    for (let i = 0; i < p.count; i++) {
        const t = (p.getY(i) + (y1 - y0) / 2) / (y1 - y0), u = p.getX(i);
        p.setZ(i, Math.sin(u * 13) * 0.07);
        if (pinch) p.setX(i, u * (0.35 + 0.65 * Math.min(1, Math.abs(t - 0.32) * 1.7)) + pinch * (1 - t) * 0.4);
    }
    g.computeVertexNormals(); if (alongZ) g.rotateY(Math.PI / 2);
    g.translate(x, (y0 + y1) / 2, z); b.add('curtain', g);
}

function hall(b, images) {
    const x = hallX + 0.15, edge = 26.6;
    b.box('wood', x, edge, 0.04, 1, B.z0 + 0.15, B.z1 - 0.15); b.box('desk', x, edge, 1, 1.02, B.z0 + 0.15, B.z1 - 0.15); b.solid(x, edge, B.z0, B.z1);
    b.box('wall', 26.2, 26.5, 5.4, 6.7, B.z0 + 0.15, B.z1 - 0.15); b.box('wall', 26.2, 26.5, 1, 6.7, B.z0 + 0.15, -37.9); b.box('wall', 26.2, 26.5, 1, 6.7, -26.6, B.z1 - 0.15);
    b.picture(pictureMaterial(images.stage), 'z', x + 0.2, -32.25, 3, 6.4, 3.3, 1);
    drape(b, 25.9, -36.7, 1.02, 5.6, 2.6, true); drape(b, 25.9, -27.8, 1.02, 5.6, 2.6, true);
    for (let i = 0; i < 3; i++) for (const z of [-38.6, -26.3]) b.box('wood', edge, edge + 0.9 - i * 0.3, 0.04 + i * 0.32, 0.36 + i * 0.32, z - 0.6, z + 0.6);
    b.solid(edge, 27.5, -39.3, -38); b.solid(edge, 27.5, -26.9, -25.7);
    b.box('wood', 27.9, 28.7, 0.74, 0.8, -34, -30.4); for (const [px, pz] of [[28, -33.8], [28.6, -33.8], [28, -30.6], [28.6, -30.6]]) b.box('wood', px - 0.05, px + 0.05, 0.04, 0.74, pz - 0.05, pz + 0.05);
    b.solid(27.8, 28.8, -34.1, -30.3);
    // Rows of seats either side of the aisle
    const seat = shape([[0.46, 0.09, 0.5, 0, 0.44, 0], [0.09, 0.55, 0.5, 0.25, 0.78, 0], [0.4, 0.04, 0.05, 0, 0.62, 0.27], [0.06, 0.42, 0.05, 0.05, 0.21, 0.27]]);
    const seats = [];
    for (let row = 0; row < 12; row++) for (let i = 0; i < 9; i++) seats.push([[30.6 + row * 0.95, 0.04, -38.2 + i * 0.58]], [[30.6 + row * 0.95, 0.04, -31.3 + i * 0.52]]);
    b.instances(seat, b.plain('seat'), seats);
    b.solid(30.2, 41.4, -38.6, -33.2); b.solid(30.2, 41.4, -31.6, -26.8);
    for (const cx of [29.5, 33.2, 36.9, 40.6]) { drape(b, cx - 0.55, B.z0 + 0.32, 1.9, 5.7, 1.3, false, -1); radiator(b, cx, B.z0 + 0.2, 1.4); }
    for (const px of [27.4, 31.3, 35, 38.7, 42.5]) for (const z of [B.z0 + 0.15, B.z1 - 0.45]) b.box('wall', px - 0.22, px + 0.22, 0, 6.7, z, z + 0.3);
    b.box('ceiling', 27, 43.5, 6.45, 6.7, B.z0 + 0.15, B.z0 + 1.5); b.box('ceiling', 27, 43.5, 6.45, 6.7, B.z1 - 1.5, B.z1 - 0.15);
    const lights = []; for (let lx = 28; lx < 43.5; lx += 1.9) lights.push([lx, 6.43, -38.7], [lx, 6.43, -25.8]); for (let z = -36; z < -27; z += 2) lights.push([27.6, 6.65, z], [35, 6.65, z]);
    spots(b, lights);
}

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

function stairwell(b) {
    const art = drawingMaterial(1024, 640, (c, w, h) => {
        c.fillStyle = '#e4c79a'; c.fillRect(0, 0, w, h); c.fillStyle = '#f4f2ea'; c.beginPath(); c.moveTo(0, 0); c.lineTo(w, 0); c.lineTo(w, h * 0.55); c.lineTo(0, 0); c.fill();
        c.strokeStyle = '#4a5a32'; c.lineWidth = 5; c.beginPath(); c.moveTo(20, 190); c.bezierCurveTo(300, 80, 520, 460, w, 520); c.stroke();
        c.fillStyle = '#3f9a45'; for (let i = 0; i < 26; i++) { const t = i / 26, x = 20 + t * w, y = 180 + Math.sin(t * 3) * 40 + t * 330 + (i % 2 ? 24 : -20); c.beginPath(); c.ellipse(x, y, 17, 9, i, 0, 7); c.fill(); }
        c.font = '900 190px Outfit, Arial'; for (const [text, x, y, color] of [['10', 30, 290, '#7d63a8'], ['9', 270, 340, '#cf5a35'], ['8', 480, 470, '#2f97d6'], ['7', 760, 610, '#c62642']]) { c.fillStyle = color; c.fillText(text, x, y); }
    }, { indoor: true });
    b.picture(art, 'z', T.x0 + 0.17, 7.4, 2.7, 6.4, 4, 1);
    const colors = ['red', 'mat', 'purple', 'blue', 'green', 'yellow'];
    for (let i = 0; i < 18; i++) {
        const z = 4.4 + i * 0.3, y = 0.04 + i * 0.17;
        b.box('steel', T.x0 + 0.16, 19.5, y, y + 0.17, z, z + 0.32);
        b.box(colors[i % 6], T.x0 + 0.3, 19.4, y + 0.02, y + 0.15, z - 0.012, z);
        if (i % 2 === 0) b.box('iron', 19.52, 19.56, y, y + 1.05, z + 0.12, z + 0.16);
    }
    const rail = new BoxGeometry(0.08, 0.08, 6.1); rail.rotateX(-Math.atan2(0.17, 0.3)); rail.translate(19.54, 2.62, 7.1); b.add('iron', rail);
    b.solid(T.x0, 19.7, 4.3, T.z1);
}

function classroom(b) {
    const X = R.x1 - 0.15;
    b.box('board', X - 0.05, X, 0.95, 2.25, 1.8, 5.6); b.box('desk', X - 0.07, X, 0.88, 0.95, 1.75, 5.65); b.box('desk', X - 0.07, X, 2.25, 2.32, 1.75, 5.65);
    b.picture(drawingMaterial(1024, 340, (c, w, h) => {
        c.fillStyle = '#1f5b46'; c.fillRect(0, 0, w, h); c.fillStyle = 'rgba(255,255,255,.9)'; c.font = 'italic 64px Georgia'; c.fillText('Xush kelibsiz!', 60, 110);
        c.font = '44px Georgia'; c.fillText('a² + b² = c²', 70, 210); c.strokeStyle = 'rgba(255,255,255,.85)'; c.lineWidth = 4; c.beginPath(); c.moveTo(660, 270); c.lineTo(900, 270); c.lineTo(660, 90); c.closePath(); c.stroke();
    }, { indoor: true }), 'z', X - 0.06, 3.7, 1.6, 3.7, 1.24, -1);
    b.box('desk', 32.9, 33.6, 0.72, 0.77, 0.9, 2.3); b.box('wood', 32.95, 33.55, 0.04, 0.72, 0.95, 2.25); b.solid(32.9, 33.6, 0.9, 2.3);
    const top = shape([[0.5, 0.04, 1.2, 0, 0.74, 0]]), legs = shape([[0.04, 0.72, 0.04, -0.2, 0.36, -0.55], [0.04, 0.72, 0.04, 0.2, 0.36, -0.55], [0.04, 0.72, 0.04, -0.2, 0.36, 0.55], [0.04, 0.72, 0.04, 0.2, 0.36, 0.55]]);
    const seat = shape([[0.38, 0.04, 0.38, 0, 0.44, 0], [0.03, 0.32, 0.38, -0.18, 0.74, 0]]), feet = shape([[0.3, 0.42, 0.03, 0, 0.21, -0.17], [0.3, 0.42, 0.03, 0, 0.21, 0.17]]);
    const desks = [], chairs = [];
    for (let row = 0; row < 4; row++) for (const z of [1.25, 3.35, 5.45]) { const x = 28.4 + row * 1.25; if (row === 0 && z > 5) continue; desks.push([[x, 0.04, z]]); chairs.push([[x - 0.5, 0.04, z - 0.3]], [[x - 0.5, 0.04, z + 0.3]]); b.solid(x - 0.75, x + 0.25, z - 0.62, z + 0.62); }
    b.instances(top, b.plain('desk'), desks); b.instances(legs, b.plain('blue'), desks, { cast: false }); b.instances(seat, b.plain('desk'), chairs); b.instances(feet, b.plain('blue'), chairs, { cast: false });
    b.box('wood', 27, 31, 0.04, 2.1, R.z1 - 0.55, R.z1 - 0.15); b.solid(27, 31, 7, 7.5);
    for (let i = 0; i < 44; i++) b.box(['red', 'blue', 'green', 'yellow', 'purple'][i % 5], 27.15 + (i % 22) * 0.17, 27.27 + (i % 22) * 0.17, 0.9 + Math.floor(i / 22) * 0.6, 1.2 + Math.floor(i / 22) * 0.6, R.z1 - 0.6, R.z1 - 0.54);
    for (const x of [28.6, 31.6]) radiator(b, x, R.z0 + 0.2, 1.4);
    const cone = new ConeGeometry(0.09, 0.16, 8); cone.translate(33.2, 0.85, 1.2); b.add('red', cone);
    const globe = new SphereGeometry(0.16, 16, 12); globe.translate(33.2, 0.93, 1.95); b.add('blue', globe);
    b.instances(shape([[1.2, 0.05, 0.28, 0, 0, 0]]), b.m.lamp, [28.4, 30.9, 33.4].flatMap(x => [[[x, 3.16, 2.2]], [[x, 3.16, 5.2]]]), { cast: false });
}

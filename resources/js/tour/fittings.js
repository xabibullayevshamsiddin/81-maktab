import { BoxGeometry, DoubleSide, Group, Mesh, MeshStandardMaterial, PlaneGeometry, TorusGeometry } from 'three';
import { drawingMaterial, lampLit, photo, random } from './materials.js';

// Doors, notice boards and small details copied from photographs of the school.
export function fittings(b) {
    const cache = {};
    const once = (key, make) => cache[key] ??= make();
    const walnut = () => once('walnut', () => { const m = lampLit(new MeshStandardMaterial({ map: photo('walnut'), roughness: 0.35 })); return m; });

    // Brown leaf with arched upper and lower panels, as on every room in the building
    const leafFace = () => once('leaf', () => drawingMaterial(512, 1024, (c, w, h) => {
        const g = c.createLinearGradient(0, 0, w, 0); g.addColorStop(0, '#3f1d15'); g.addColorStop(0.5, '#56281c'); g.addColorStop(1, '#3f1d15'); c.fillStyle = g; c.fillRect(0, 0, w, h);
        for (let i = 0; i < 240; i++) { c.fillStyle = `rgba(${random() < 0.5 ? '20,6,3' : '130,72,48'},${random() * 0.13})`; c.fillRect(random() * w, random() * h, 1 + random() * 2, 90 + random() * 320); }
        const panel = (x, y, pw, ph, arch) => {
            const path = k => { c.beginPath(); c.moveTo(x + k, y + ph - k); c.lineTo(x + k, y + (arch ? 70 : 0) + k); if (arch) c.quadraticCurveTo(x + pw / 2, y - 46 + k, x + pw - k, y + 70 + k); else c.lineTo(x + pw - k, y + k); c.lineTo(x + pw - k, y + ph - k); c.closePath(); };
            path(0); c.fillStyle = 'rgba(12,3,1,.55)'; c.fill(); path(12); c.fillStyle = '#4d2318'; c.fill(); c.strokeStyle = 'rgba(178,112,82,.55)'; c.lineWidth = 4; c.stroke(); path(34); c.strokeStyle = 'rgba(15,4,2,.6)'; c.lineWidth = 7; c.stroke();
        };
        panel(66, 90, 380, 500, true); panel(66, 650, 380, 300, false); c.strokeStyle = 'rgba(10,2,1,.7)'; c.lineWidth = 8; c.strokeRect(4, 4, w - 8, h - 8);
    }, { indoor: true, roughness: 0.3 }));

    const leaf = (parent, x, y, z, angle, width, height, hinge) => {
        const g = new Group(); g.position.set(x, y, z); g.rotation.y = angle;
        const slab = new Mesh(new BoxGeometry(width, height, 0.05), walnut()); slab.position.set(hinge * width / 2, height / 2, 0); slab.castShadow = true; g.add(slab);
        for (const s of [1, -1]) { const face = new Mesh(new PlaneGeometry(width, height), leafFace()); face.position.set(hinge * width / 2, height / 2, s * 0.027); if (s < 0) face.rotation.y = Math.PI; g.add(face); }
        for (const s of [1, -1]) { const knob = new Mesh(new BoxGeometry(0.13, 0.025, 0.05), b.m.brass); knob.position.set(hinge * (width - 0.12), 1.02, s * 0.06); g.add(knob); }
        parent.add(g);
    };
    const along = (axis, at, p) => axis === 'x' ? [p, at] : [at, p];
    const base = (axis, out) => axis === 'x' ? (out > 0 ? 0 : Math.PI) : (out > 0 ? Math.PI / 2 : -Math.PI / 2);

    function surround(axis, at, a, c, height, out) {
        const put = (p0, p1, y0, y1, d = 0.05) => { const lo = Math.min(at, at + out * d), hi = Math.max(at, at + out * d); if (axis === 'x') b.box('wood', p0, p1, y0, y1, lo, hi); else b.box('wood', lo, hi, y0, y1, p0, p1); };
        put(a - 0.1, a, 0.04, height + 0.1); put(c, c + 0.1, 0.04, height + 0.1); put(a - 0.14, c + 0.14, height, height + 0.13, 0.07);
    }
    function plate(axis, at, p, y, out, text) {
        b.picture(once(`plate-${text}`, () => drawingMaterial(256, 80, (c, w, h) => { c.fillStyle = '#e9c93c'; c.fillRect(0, 0, w, h); c.strokeStyle = '#6b5310'; c.lineWidth = 5; c.strokeRect(4, 4, w - 8, h - 8); c.fillStyle = '#2b2208'; c.font = '700 34px Arial'; c.textAlign = 'center'; c.fillText(text, w / 2, 52, w - 26); }, { indoor: true })), axis, at + out * 0.075, p, y, 0.4, 0.125, out);
    }

    return {
        // A door that stays shut: only its face is needed.
        shutDoor(axis, at, p, out, { width = 0.95, height = 2.15, leaves = 1, text } = {}) {
            surround(axis, at, p - width * leaves / 2, p + width * leaves / 2, height, out);
            for (let i = 0; i < leaves; i++) b.picture(leafFace(), axis, at + out * 0.035, p + (i - (leaves - 1) / 2) * width, height / 2 + 0.04, width, height, out);
            for (let i = 0; i < leaves; i++) { const k = p + (leaves > 1 ? (i ? 0.09 : -0.09) : width * 0.38), lo = Math.min(at + out * 0.05, at + out * 0.1), hi = Math.max(at + out * 0.05, at + out * 0.1); if (axis === 'x') b.box('brassy', k - 0.05, k + 0.05, 1, 1.03, lo, hi); else b.box('brassy', lo, hi, 1, 1.03, k - 0.05, k + 0.05); }
            if (text) plate(axis, at, p, 1.72, out, text);
        },
        // A doorway you can walk through, its leaves swung into the room on side `into`.
        openDoor(axis, at, a, c, into, { height = 2.2, text, swing = c - a > 1.3 ? 2.95 : 1.75 } = {}) {
            for (const out of [-1, 1]) surround(axis, at + out * 0.15, a, c, height, out);
            const two = c - a > 1.3, width = two ? (c - a) / 2 : c - a, turn = base(axis, into), forward = axis === 'x' ? into > 0 : into < 0;
            for (const side of two ? [0, 1] : [0]) {
                const p = side ? c : a, [x, z] = along(axis, at + into * 0.17, p), mirrored = forward ? side === 0 : side === 1;
                leaf(b.root, x, 0.04, z, turn + (mirrored ? -swing : swing), width - 0.02, height - 0.03, mirrored ? 1 : -1);
            }
            if (text) plate(axis, at - into * 0.15, a - 0.42, 1.72, -into, text);
        },
        // White glazed leaf with a middle rail, hinged at (x, z).
        glassLeaf(x, z, angle, width, height, hinge = 1) {
            const g = new Group(); g.position.set(x, 0.04, z); g.rotation.y = angle;
            const bar = (w, h, px, py) => { const m = new Mesh(new BoxGeometry(w, h, 0.06), b.m.pvc); m.position.set(hinge * px, py, 0); m.castShadow = true; g.add(m); };
            bar(0.1, height, 0.05, height / 2); bar(0.1, height, width - 0.05, height / 2); bar(width, 0.1, width / 2, height - 0.05); bar(width, 0.16, width / 2, 0.08); bar(width, 0.09, width / 2, height * 0.42);
            const pane = new Mesh(new PlaneGeometry(width - 0.16, height - 0.2), b.m.doorGlass); pane.position.set(hinge * width / 2, height / 2, 0); g.add(pane);
            for (const s of [1, -1]) { const h = new Mesh(new BoxGeometry(0.03, 0.34, 0.05), b.m.brass); h.position.set(hinge * (width - 0.14), 1.05, s * 0.06); g.add(h); }
            b.root.add(g);
        },
        plate,
        // Framed notice boards: gilt school boards, certificates, landscapes
        poster(axis, at, p, y, width, height, out, kind) {
            const lo = Math.min(at, at + out * 0.035), hi = Math.max(at, at + out * 0.035), name = kind === 'photo' ? 'gilt' : 'wood';
            if (axis === 'x') b.box(name, p - width / 2 - 0.05, p + width / 2 + 0.05, y - height / 2 - 0.05, y + height / 2 + 0.05, lo, hi); else b.box(name, lo, hi, y - height / 2 - 0.05, y + height / 2 + 0.05, p - width / 2 - 0.05, p + width / 2 + 0.05);
            b.picture(once(`poster-${kind}`, () => drawingMaterial(512, 384, posters[kind], { indoor: true })), axis, at + out * 0.042, p, y, width, height, out);
        },
        ring(x, y, z, r, axis) { const g = new TorusGeometry(r, 0.012, 5, 18); if (axis === 'z') g.rotateY(Math.PI / 2); g.translate(x, y, z); b.add('iron', g); },
    };
}

const lines = (c, x, y, w, n, step = 13, color = 'rgba(60,60,70,.55)') => { c.fillStyle = color; for (let i = 0; i < n; i++) c.fillRect(x, y + i * step, w * (0.75 + random() * 0.25), 4); };
const posters = {
    board(c, w, h) { c.fillStyle = '#e0b93f'; c.fillRect(0, 0, w, h); c.strokeStyle = '#fff3c4'; c.lineWidth = 5; for (let i = -h; i < w; i += 26) { c.globalAlpha = 0.25; c.beginPath(); c.moveTo(i, 0); c.lineTo(i + h, h); c.stroke(); } c.globalAlpha = 1; for (let i = 0; i < 3; i++) { c.fillStyle = '#fbfbf7'; c.fillRect(28 + i * 158, 84, 140, 268); lines(c, 40 + i * 158, 106, 112, 17); } c.fillStyle = '#7a2320'; c.font = '700 40px Georgia'; c.textAlign = 'center'; c.fillText('MAKTAB HAYOTI', w / 2, 58); },
    sheet(c, w, h) { c.fillStyle = '#f7f8f8'; c.fillRect(0, 0, w, h); c.fillStyle = '#2e6da8'; c.fillRect(0, 0, w, 62); c.fillStyle = '#fff'; c.font = '700 34px Arial'; c.textAlign = 'center'; c.fillText('DARS JADVALI', w / 2, 44); c.strokeStyle = '#9fb0bf'; c.lineWidth = 3; for (let i = 0; i <= 6; i++) { c.beginPath(); c.moveTo(20 + i * 79, 80); c.lineTo(20 + i * 79, h - 18); c.stroke(); } for (let i = 0; i <= 8; i++) { c.beginPath(); c.moveTo(20, 80 + i * 35.6); c.lineTo(w - 18, 80 + i * 35.6); c.stroke(); } },
    photo(c, w, h) { const g = c.createLinearGradient(0, 0, 0, h); g.addColorStop(0, '#6fb0dd'); g.addColorStop(0.55, '#dcebe9'); g.addColorStop(0.56, '#6f8f56'); g.addColorStop(1, '#3f6638'); c.fillStyle = g; c.fillRect(0, 0, w, h); c.fillStyle = '#8fa3b4'; c.beginPath(); c.moveTo(0, h * 0.56); for (let x = 0; x <= w; x += 32) c.lineTo(x, h * (0.34 + 0.2 * random())); c.lineTo(w, h * 0.56); c.fill(); c.fillStyle = '#e8eef2'; for (let i = 0; i < 40; i++) { c.beginPath(); c.arc(random() * w, h * (0.7 + random() * 0.28), 3 + random() * 4, 0, 7); c.fill(); } },
    award(c, w, h) { c.fillStyle = '#f4efe0'; c.fillRect(0, 0, w, h); c.strokeStyle = '#c69b34'; c.lineWidth = 14; c.strokeRect(20, 20, w - 40, h - 40); c.fillStyle = '#8a2b2b'; c.font = '700 56px Georgia'; c.textAlign = 'center'; c.fillText('DIPLOM', w / 2, 118); lines(c, 110, 160, 290, 7, 20); c.fillStyle = '#c69b34'; c.beginPath(); c.arc(w / 2, 326, 26, 0, 7); c.fill(); },
};

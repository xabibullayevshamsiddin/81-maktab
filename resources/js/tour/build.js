import {
    BoxGeometry, BufferAttribute, BufferGeometry, CylinderGeometry, Group, InstancedMesh, Matrix4, Mesh, Object3D, PlaneGeometry, Quaternion, Vector3,
} from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';

const WALL = 0.3;
// Walls painted in two bands: lower colour, upper colour, height of the line between them
const BANDS = { corridorWall: ['beige', 'wall', 1.35], gymSide: ['gymGreen', 'gymWhite', 1.95], classWall: ['classLow', 'wall', 1.35] };

// Collects static pieces by material and turns each material into one mesh.
export class Builder {
    constructor(materials) {
        this.m = materials;
        this.root = new Group();
        this.parts = new Map();
        this.colliders = [];
        this.frames = [];
        this.panes = { paneDark: [], paneLit: [] };
    }

    add(name, geometry, matrix) {
        if (geometry.index) geometry = geometry.toNonIndexed();
        if (matrix) geometry.applyMatrix4(matrix);
        const count = geometry.attributes.position.count;
        if (!geometry.attributes.color) geometry.setAttribute('color', new BufferAttribute(new Float32Array(count * 3).fill(1), 3));
        const tile = this.m[name].userData.tile;
        if (tile) worldUv(geometry, tile);
        if (!this.parts.has(name)) this.parts.set(name, []);
        this.parts.get(name).push(geometry);
    }

    box(name, x0, x1, y0, y1, z0, z1) {
        const band = BANDS[name];
        if (band) {
            if (y0 < band[2]) this.box(band[0], x0, x1, y0, Math.min(y1, band[2]), z0, z1);
            if (y1 > band[2]) this.box(band[1], x0, x1, Math.max(y0, band[2]), y1, z0, z1);
            return;
        }
        const geometry = new BoxGeometry(x1 - x0, y1 - y0, z1 - z0);
        geometry.translate((x0 + x1) / 2, (y0 + y1) / 2, (z0 + z1) / 2);
        this.add(name, geometry);
    }

    cylinder(name, x, y0, y1, z, r0, r1 = r0, sides = 12) {
        const geometry = new CylinderGeometry(r1, r0, y1 - y0, sides);
        geometry.translate(x, (y0 + y1) / 2, z);
        this.add(name, geometry);
    }

    solid(x0, x1, z0, z1) { this.colliders.push([x0, x1, z0, z1]); }

    // Floor or ceiling whose rim is darker, a cheap stand-in for corner shade.
    panel(name, x0, x1, z0, z1, y, down = false, shade = 0.68) {
        const inset = Math.min(1.4, (x1 - x0) / 3, (z1 - z0) / 3);
        const xs = [x0, x0 + inset, x1 - inset, x1], zs = [z0, z0 + inset, z1 - inset, z1];
        const position = [], color = [], normal = [], uv = [];
        const put = (i, k) => {
            const c = i === 0 || i === 3 || k === 0 || k === 3 ? shade : 1;
            position.push(xs[i], y, zs[k]); color.push(c, c, c); normal.push(0, down ? -1 : 1, 0); uv.push(i / 3, k / 3);
        };
        for (let i = 0; i < 3; i++) for (let k = 0; k < 3; k++) {
            const corners = down ? [[i, k], [i + 1, k], [i + 1, k + 1], [i, k], [i + 1, k + 1], [i, k + 1]]
                : [[i, k], [i + 1, k + 1], [i + 1, k], [i, k], [i, k + 1], [i + 1, k + 1]];
            corners.forEach(([a, b]) => put(a, b));
        }
        const geometry = new BufferGeometry();
        for (const [key, values, size] of [['position', position, 3], ['normal', normal, 3], ['uv', uv, 2], ['color', color, 3]]) {
            geometry.setAttribute(key, new BufferAttribute(new Float32Array(values), size));
        }
        this.add(name, geometry);
    }

    // A wall along X or Z made of two leaves, so each side has its own finish.
    // Openings are { a, b, y0, y1, fill: 'window' | undefined, out: -1 | 1 }.
    wall(axis, at, from, to, { base = 0, h, neg, pos, openings = [], plinth = 0 }) {
        const piece = (a, b, y0, y1) => {
            if (b - a < 0.01 || y1 - y0 < 0.01) return;
            for (const [name, side] of [[neg, -1], [pos, 1]]) {
                const c0 = at + (side < 0 ? -WALL / 2 : 0), c1 = at + (side < 0 ? 0 : WALL / 2);
                if (axis === 'x') this.box(name, a, b, y0, y1, c0, c1);
                else this.box(name, c0, c1, y0, y1, a, b);
            }
            if (y0 < 1.5) {
                const [n, p] = [at - WALL / 2, at + WALL / 2];
                if (axis === 'x') this.solid(a, b, n, p); else this.solid(n, p, a, b);
            }
        };
        let cursor = from;
        for (const o of [...openings].sort((p, q) => p.a - q.a)) {
            piece(cursor, o.a, base, base + h);
            piece(o.a, o.b, base, o.y0);
            piece(o.a, o.b, o.y1, base + h);
            cursor = o.b;
            if (o.fill === 'window') this.window(axis, at + (o.out ?? 1) * WALL / 2, (o.a + o.b) / 2, (o.y0 + o.y1) / 2, o.b - o.a, o.y1 - o.y0, o.out ?? 1, 'glass');
        }
        piece(cursor, to, base, base + h);
        if (plinth) {
            const c0 = at + (plinth > 0 ? WALL / 2 : -WALL / 2 - 0.06), c1 = c0 + 0.06;
            let start = from;
            const doors = openings.filter(o => o.y0 < 0.1).sort((p, q) => p.a - q.a);
            for (const end of [...doors.map(o => o.a), to]) {
                if (axis === 'x') this.box('plinth', start, end, 0, 0.55, c0, c1); else this.box('plinth', c0, c1, 0, 0.55, start, end);
                start = doors.find(o => o.a === end)?.b ?? to;
            }
        }
    }

    // White frame with the moulded lintel and sill seen on the real facade.
    window(axis, at, along, y, width, height, out, pane) {
        const angle = axis === 'x' ? (out > 0 ? 0 : Math.PI) : (out > 0 ? Math.PI / 2 : -Math.PI / 2);
        const position = axis === 'x' ? [along, y, at] : [at, y, along];
        this.frames.push([position, angle, width, height]);
        if (pane === 'glass') (this.glass ??= []).push([position, angle, width, height]);
        else this.panes[pane].push([position, angle, width, height]);
    }

    hipRoof(x0, x1, z0, z1, y, h, over = 0.7, soffit = true) {
        x0 -= over; x1 += over; z0 -= over; z1 += over;
        const alongX = x1 - x0 > z1 - z0, half = Math.min(x1 - x0, z1 - z0) / 2;
        const zm = (z0 + z1) / 2, xm = (x0 + x1) / 2;
        const r0 = alongX ? [x0 + half, y + h, zm] : [xm, y + h, z0 + half], r1 = alongX ? [x1 - half, y + h, zm] : [xm, y + h, z1 - half];
        const a = [x0, y, z0], b = [x1, y, z0], c = [x1, y, z1], d = [x0, y, z1];
        const faces = alongX ? [[a, r0, r1], [a, r1, b], [b, r1, c], [c, r1, r0], [c, r0, d], [d, r0, a]]
            : [[a, r0, b], [b, r0, r1], [b, r1, c], [c, r1, d], [d, r1, r0], [d, r0, a]];
        this.faces('roof', faces);
        if (soffit) this.box('trim', x0, x1, y - 0.16, y, z0, z1);
    }

    faces(name, faces) {
        const geometry = new BufferGeometry();
        const flat = new Float32Array(faces.flat(2));
        geometry.setAttribute('position', new BufferAttribute(flat, 3));
        geometry.setAttribute('uv', new BufferAttribute(new Float32Array(flat.length / 3 * 2), 2));
        geometry.computeVertexNormals();
        this.add(name, geometry);
    }

    picture(material, axis, at, along, y, width, height, out) {
        const item = new Mesh(new PlaneGeometry(width, height), material);
        item.rotation.y = axis === 'x' ? (out > 0 ? 0 : Math.PI) : (out > 0 ? Math.PI / 2 : -Math.PI / 2);
        item.position.set(...(axis === 'x' ? [along, y, at] : [at, y, along]));
        item.receiveShadow = true;
        this.root.add(item);
        return item;
    }

    instances(geometry, material, transforms, { cast = true, receive = true } = {}) {
        const item = new InstancedMesh(geometry, material, transforms.length);
        const dummy = new Object3D();
        transforms.forEach(([p, angle = 0, sx = 1, sy = sx, sz = sx], i) => {
            dummy.position.set(...p); dummy.rotation.set(0, angle, 0); dummy.scale.set(sx, sy, sz); dummy.updateMatrix();
            item.setMatrixAt(i, dummy.matrix);
        });
        item.castShadow = cast; item.receiveShadow = receive;
        this.root.add(item);
        return item;
    }

    finish() {
        for (const [name, list] of this.parts) {
            const item = new Mesh(mergeGeometries(list), this.m[name]);
            item.name = name;
            item.castShadow = item.receiveShadow = true;
            if (['asphalt', 'grass', 'marble', 'paint', 'earth', 'tarmac'].includes(name)) item.castShadow = false;
            this.root.add(item);
        }
        const bars = [];
        const bar = (x, y, w, h, d = 0.08, z = 0) => { const g = new BoxGeometry(w, h, d); g.translate(x, y, z); bars.push(g); };
        bar(-0.47, 0, 0.06, 1); bar(0.47, 0, 0.06, 1); bar(0, -0.47, 1, 0.06); bar(0, 0.47, 1, 0.06);
        bar(-0.13, 0, 0.045, 1); bar(0.24, 0, 0.045, 1); bar(0.05, 0.2, 0.4, 0.04);
        bar(0, 0.6, 1.24, 0.07, 0.2, 0.06); bar(0, 0.54, 1.12, 0.06, 0.12, 0.04); bar(0, -0.54, 1.2, 0.07, 0.18, 0.05);
        bar(-0.55, 0, 0.07, 1.1, 0.07, 0.02); bar(0.55, 0, 0.07, 1.1, 0.07, 0.02);
        const white = this.m.trim.clone(); white.vertexColors = false;
        const size = ([p, a, w, h]) => [p, a, w, h, 1];
        this.instances(mergeGeometries(bars), white, this.frames.map(size), { cast: false });
        const plane = new PlaneGeometry(0.96, 0.96);
        for (const key of ['paneDark', 'paneLit']) this.instances(plane, this.m[key], this.panes[key].map(size), { cast: false }).position.setY(0);
        this.instances(plane, this.m.glass, this.glass.map(size), { cast: false, receive: false });
        this.root.traverse(item => { item.updateMatrix(); item.matrixAutoUpdate = false; });
        return this.root;
    }
}

function worldUv(geometry, tile) {
    const { position, normal } = geometry.attributes;
    const uv = new Float32Array(position.count * 2);
    for (let i = 0; i < position.count; i++) {
        const nx = Math.abs(normal.getX(i)), ny = Math.abs(normal.getY(i)), nz = Math.abs(normal.getZ(i));
        const [x, y, z] = [position.getX(i), position.getY(i), position.getZ(i)];
        // Sloped roofs keep their ribs running downhill.
        const [u, v] = ny > 0.98 ? [x, z] : nx > nz ? [z, y] : [x, y];
        uv[i * 2] = u / tile; uv[i * 2 + 1] = v / tile;
    }
    geometry.setAttribute('uv', new BufferAttribute(uv, 2));
}

export const place = (x, y, z, angle = 0, scale = 1) =>
    new Matrix4().compose(new Vector3(x, y, z), new Quaternion().setFromAxisAngle(new Vector3(0, 1, 0), angle), new Vector3(scale, scale, scale));

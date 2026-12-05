import {
    BoxGeometry, CylinderGeometry, DoubleSide, ExtrudeGeometry, Group,
    Mesh, MeshBasicMaterial, MeshStandardMaterial, PlaneGeometry, RingGeometry, Shape,
    ShapeGeometry, SphereGeometry, TorusGeometry,
} from 'three';
import { mergeGeometries } from 'three/addons/utils/BufferGeometryUtils.js';
import { annex, axisArea, axisDot, courts, frontBlock, fromMap, gallery, gardens, parcel, rearBlock } from './campus-plan.js';
import { addSchoolSign } from './campus-sign.js';

export function createCampus() {
    const root = new Group();
    const island = new Group();
    island.scale.setScalar(0.0086);
    island.rotation.y = 1.30;
    root.add(island);

    // Rectified plan pixels become model units here. Preserve the slight angle
    // between the two traced axes and centre the parcel within the orbit.
    const site = new Group();
    site.name = '81-IDUM plan';
    site.matrixAutoUpdate = false;
    site.matrix.set(
        1, 0, axisDot, -140 + axisDot * 214,
        0, 1, 0, 0,
        0, 0, axisArea, axisArea * 214,
        0, 0, 0, 1,
    );
    island.add(site);

    const materials = {};
    const boxGeometry = new BoxGeometry(1, 1, 1);
    const sphereGeometry = new SphereGeometry(1, 12, 8);
    const palette = {
        wall: '#edf1ed', trim: '#f9fbf7', foundation: '#879ba6', roof: '#658699',
        roofEdge: '#35596d', roofDeck: '#9bb0bb', roofSeam: '#8da3ae', glass: '#76a9bc', glassShade: '#42758a',
        lawn: '#96ad89', leaf: '#52876b', leafLight: '#74a57c', trunk: '#886e58',
        paving: '#d9dfd8', walk: '#e9e8dd', baseEdge: '#698b9c', curb: '#becbca',
        asphalt: '#697981', roadPaint: '#dee1db', court: '#b87860', courtInside: '#4c8391',
        courtKey: '#7aa4ae', turf: '#65947c', turfStripe: '#6c9b83', whiteLine: '#faf7ea',
        wood: '#bd9267', metal: '#345569', warmGlass: '#d9bc84',
        blue: '#227eaf', red: '#d44746', green: '#3a9b6e', lamp: '#fff1c6',
    };
    for (const [name, color] of Object.entries(palette)) {
        materials[name] = new MeshStandardMaterial({ color, roughness: 0.8, metalness: 0 });
    }
    materials.glass.roughness = 0.3;
    materials.glass.metalness = 0.15;
    materials.warmGlass.emissive.set('#f5bc63');
    materials.warmGlass.emissiveIntensity = 0.05;
    materials.lamp.emissive.set('#ffdb8f');
    materials.lamp.emissiveIntensity = 0.15;

    function mesh(geometry, material, x, y, z, parent = site) {
        const item = new Mesh(geometry, typeof material === 'string' ? materials[material] : material);
        item.position.set(x, y, z);
        item.castShadow = true;
        item.receiveShadow = true;
        parent.add(item);
        return item;
    }

    function group(x, y, z, angle = 0, parent = site) {
        const item = new Group();
        item.position.set(x, y, z);
        item.rotation.y = angle;
        parent.add(item);
        return item;
    }

    function box(x, y, z, width, height, depth, material, parent = site) {
        const item = mesh(boxGeometry, material, x, y, z, parent);
        item.scale.set(width, height, depth);
        return item;
    }

    function cylinder(x, y, z, topRadius, bottomRadius, height, material, parent = site) {
        return mesh(new CylinderGeometry(topRadius, bottomRadius, height, 10), material, x, y, z, parent);
    }

    function sphere(x, y, z, sx, sy, sz, material, parent = site) {
        const item = mesh(sphereGeometry, material, x, y, z, parent);
        item.scale.set(sx, sy, sz);
        return item;
    }

    // Round each traced corner in its own plane, including the re-entrant
    // corner on the street block. Extrusion gives the island a visible edge.
    function slab(outline, bottom, top, material, radius = 3, bevel = 0) {
        const shape = new Shape();
        function toward(point, other) {
            const dx = other[0] - point[0], dz = other[1] - point[1];
            const length = Math.hypot(dx, dz);
            const t = Math.min(radius / length, 0.45);
            return [point[0] + dx * t, -(point[1] + dz * t)];
        }
        outline.forEach((point, i) => {
            const previous = outline[(i + outline.length - 1) % outline.length];
            const next = outline[(i + 1) % outline.length];
            const start = toward(point, previous);
            if (i === 0) shape.moveTo(...start);
            else shape.lineTo(...start);
            shape.quadraticCurveTo(point[0], -point[1], ...toward(point, next));
        });
        shape.closePath();
        const geometry = new ExtrudeGeometry(shape, {
            depth: top - bottom, curveSegments: 4, bevelEnabled: bevel > 0,
            bevelSegments: 2, bevelThickness: bevel, bevelSize: bevel,
        });
        geometry.rotateX(-Math.PI / 2);
        return mesh(geometry, material, 0, bottom, 0);
    }

    function strip(a, b, height, width, thickness, material) {
        const dx = b[0] - a[0], dz = b[1] - a[1];
        const item = box((a[0] + b[0]) / 2, height, (a[1] + b[1]) / 2,
            Math.hypot(dx, dz), thickness, width, material);
        item.rotation.y = -Math.atan2(dz, dx);
        return item;
    }

    slab(parcel, -60, -9, 'baseEdge', 26, 4);
    slab(parcel, -9, 0, 'paving', 26, 2).name = 'parcel';

    // Ali Qushchi Street and the continuous pavement along the school side.
    const road = [[-1065,-747],[1340,-757],[1316,-655],[-1065,-645]];
    const pavement = [[-1065,-645],[1316,-655],[1308,-616],[-1065,-606]];
    slab(road, 0, 3, 'asphalt', 8).name = 'Ali Qushchi';
    slab(pavement, 0, 6, 'walk', 7);
    strip(pavement[0], pavement[1], 6, 4, 3, 'curb');
    for (let u = -995; u < 1290; u += 96) {
        const v = -697 - (u + 1065) * 0.0042;
        if (Math.abs(u - 315) > 70) box(u, 4.6, v, 43, 1.2, 3.5, 'roadPaint').castShadow = false;
    }
    for (let v = -735; v <= -663; v += 12) {
        box(315, 4.6, v, 47, 1.2, 6, 'roadPaint').castShadow = false;
    }
    for (let u = -980; u < 1290; u += 90) {
        const v = -625 - (u + 1065) * 0.0042;
        strip([u, v - 17], [u, v + 17], 6.6, 1.9, 0.7, 'curb').castShadow = false;
    }

    // Paving connects the street-side walk to the porch on the right of the gallery.
    slab([[291,-614],[339,-614],[339,-179],[298,-97],[0,-97],[0,-156],[255,-156],[291,-204]],
        0, 3.7, 'walk', 13);
    for (const garden of gardens) slab(garden.edge.map(fromMap), 0, 6, 'lawn', 23);

    const ground = 3;
    const storey = 54;
    const [[galleryLeft, galleryStart], [galleryRight], [, galleryEnd]] = gallery;
    function building(outline, floors, name) {
        const eaves = ground + 9 + floors * storey;
        slab(outline, ground, eaves, 'wall', 5).name = name;
        slab(outline, ground, ground + 9, 'foundation', 5, 1);
        slab(outline, eaves, eaves + 5, 'roofEdge', 5, 1);
        slab(outline, eaves + 5, eaves + 10, 'roofDeck', 4);

        outline.forEach((a, i) => {
            const b = outline[(i + 1) % outline.length];
            const dx = b[0] - a[0], dz = b[1] - a[1];
            const length = Math.hypot(dx, dz);
            const face = group((a[0] + b[0]) / 2, 0, (a[1] + b[1]) / 2, Math.atan2(dz, -dx));
            box(0, eaves + 12, -2.5, length - 4, 5, 5, 'roof', face);
            const bays = Math.max(1, Math.round(length / 66));
            const bay = length / bays;
            const winWidth = Math.min(46, bay * 0.68);
            for (let floor = 0; floor < floors; floor++) {
                const y = ground + 11 + (floor + 0.5) * storey;
                if (floor > 0) box(0, y - storey / 2 - 1, 0.2, length - 5, 2.8, 2, 'trim', face);
                for (let col = 0; col < bays; col++) {
                    const x = (col + 0.5) * bay - length / 2;
                    const u = face.position.x - dx * x / length;
                    // Leave the lower gallery abutments and the annex doorway clear.
                    const meetsGallery = dz === 0 && (a[1] === galleryStart || a[1] === galleryEnd)
                        && u > galleryLeft - winWidth / 2 && u < galleryRight + winWidth / 2;
                    if (floor < 2 && (meetsGallery || (dx === 0 && a[0] === galleryLeft))) continue;
                    if (name === 'annex' && i === 2 && col === Math.floor(bays / 2)) continue;
                    const glass = (col + floor * 2 + i) % 7 === 2 ? 'warmGlass' : 'glass';
                    box(x, y, 0.6, winWidth + 4, 33, 3.6, 'trim', face);
                    box(x, y, 3.1, winWidth, 29, 2, glass, face);
                    box(x, y, 4.7, 2.7, 29, 1.5, 'trim', face);
                    box(x, y + 5, 4.7, winWidth, 1.8, 1.5, 'trim', face);
                    box(x, y - 16, 2.4, winWidth + 6, 2.4, 6.5, 'foundation', face);
                }
            }
        });
    }
    building(rearBlock, 4, 'rear block');
    building(frontBlock, 2, 'street block');
    building(annex, 1, 'annex');
    // Flat roof sheet joints and two low rooflights keep both silhouettes level.
    const highDeck = ground + 19 + 4 * storey;
    const lowDeck = ground + 19 + 2 * storey;
    for (let u = -315; u < 650; u += 111) {
        box(u, highDeck + 0.65, 151, 1.8, 1.2, 131, 'roofSeam').castShadow = false;
    }
    for (let u = -298; u < 205; u += 102) {
        const back = u < galleryLeft ? -115 : galleryStart;
        box(u, lowDeck + 0.65, (back - 469) / 2, 1.8, 1.2, back + 459, 'roofSeam').castShadow = false;
    }
    for (const u of [-241, -138]) {
        box(u, lowDeck + 2.5, -374, 69, 5, 34, 'roof');
        box(u, lowDeck + 5.9, -374, 62, 2, 27, 'glass');
        box(u, lowDeck + 7.2, -374, 2.4, 0.8, 28, 'roofEdge');
    }

    // The low glazed link sits exactly between the two traced walls.
    slab(gallery, ground, ground + 6, 'foundation', 2);
    slab(gallery, ground + 6, 99, 'glassShade', 2).name = 'gallery';
    slab(gallery, 99, 104, 'roofEdge', 2);
    slab(gallery, 104, 108, 'glass', 2);
    const galleryCentre = (galleryLeft + galleryRight) / 2;
    for (let v = galleryStart + 20; v < galleryEnd - 7; v += 37) {
        box(galleryCentre, 109, v, galleryRight - galleryLeft - 4, 2, 2.8, 'trim');
    }
    const entranceV = -127;
    for (const u of [galleryLeft, galleryRight]) {
        const start = u === galleryLeft ? -115 : galleryStart;
        for (let v = start + 10; v < galleryEnd; v += 23) {
            const overDoor = u === galleryRight && Math.abs(v - entranceV) < 29;
            const sill = overDoor ? 59 : 9;
            box(u, (99 + sill) / 2, v, 4, 99 - sill, 2.6, 'trim');
        }
        box(u, 59, (start + galleryEnd) / 2, 4.2, 3, galleryEnd - start - 4, 'trim');
    }

    const entrance = group(galleryRight, ground, entranceV, Math.PI / 2);
    entrance.name = 'gallery entrance';
    box(0, 25, 2, 52, 47, 3, 'roofEdge', entrance);
    for (const side of [-1, 1]) {
        box(side * 11, 24, 4.6, 19, 38, 2.5, 'glass', entrance);
        box(side * 2.8, 20, 6.8, 1.7, 9, 2, 'trim', entrance);
        box(side * 33, 29, 53, 3.8, 54, 3.8, 'metal', entrance);
    }
    box(0, 54, 31, 80, 6, 68, 'trim', entrance);
    box(0, 58, 31, 82, 3.5, 69, 'roof', entrance);
    for (let step = 0; step < 3; step++) {
        box(0, 2 + step, 30 - step * 4, 82 - step * 3, 4 + step * 2, 65 - step * 8, 'walk', entrance);
    }
    const annexDoor = group(-786.3, ground, -269);
    box(0, 23, 1.5, 36, 43, 4, 'roofEdge', annexDoor);
    box(0, 22, 4, 29, 36, 2.5, 'glassShade', annexDoor);
    box(0, 46, 7, 46, 4, 18, 'roof', annexDoor);

    // Both court envelopes meet at the divider traced from the image.
    slab(courts.outer, 0, 9, 'court', 2).name = 'sports ground';
    function playArea(corners, sport) {
        const mid = corners.reduce(([x, z], point) => [x + point[0] / 4, z + point[1] / 4], [0, 0]);
        const edge = [corners[1][0] - corners[0][0], corners[1][1] - corners[0][1]];
        const area = group(mid[0], 9, mid[1], -Math.atan2(edge[1], edge[0]));
        area.name = sport;
        const width = Math.hypot(...edge) - 11;
        const depth = Math.hypot(corners[3][0] - corners[0][0], corners[3][1] - corners[0][1]) - 13;
        const soccer = sport === 'mini-football';
        box(0, 1, 0, width, 2, depth, soccer ? 'turf' : 'courtInside', area);
        const half = width / 2 - 19, side = depth / 2 - 11;
        function paint(x, z, w, d, level = 3.6) {
            box(x, level, z, w, 0.7, d, 'whiteLine', area).castShadow = false;
        }
        function arc(x, radius, start = 0, sweep = 2 * Math.PI) {
            const geometry = new RingGeometry(radius - 1.7, radius + 1.7, 48, 1, start, sweep);
            geometry.rotateX(-Math.PI / 2);
            mesh(geometry, 'whiteLine', x, 4.2, 0, area).castShadow = false;
        }
        if (soccer) {
            const stripeWidth = 2 * half / 8;
            for (let band = 0; band < 8; band += 2) {
                box(-half + (band + 0.5) * stripeWidth, 2.55, 0, stripeWidth, 0.6, side * 2, 'turfStripe', area).castShadow = false;
            }
        }
        for (const end of [-1, 1]) {
            paint(0, end * side, 2 * half + 3.4, 3.4);
            paint(end * half, 0, 3.4, 2 * side);
        }
        paint(0, 0, 3.3, 2 * side);
        arc(0, soccer ? 34 : 25);
        for (const end of [-1, 1]) {
            const line = end * half;
            const lane = soccer ? 58 : 57;
            const halfLane = soccer ? 54 : 33;
            if (!soccer) {
                box(line - end * lane / 2, 2.55, 0, lane, 0.6, halfLane * 2, 'courtKey', area).castShadow = false;
                arc(line - end * lane, halfLane, end < 0 ? -Math.PI / 2 : Math.PI / 2, Math.PI);
            }
            for (const direction of [-1, 1]) paint(line - end * lane / 2, direction * halfLane, lane, 3.4);
            paint(line - end * lane, 0, 3.4, 2 * halfLane);
            if (soccer) {
                const back = line + end * 14;
                for (const z of [-28, 28]) {
                    box(line, 19, z, 3.7, 33, 3.7, 'trim', area);
                    box(line + end * 7, 33, z, 14, 2.8, 2.8, 'trim', area);
                    box(back, 17, z, 2.5, 30, 2.5, 'metal', area);
                }
                box(line, 35, 0, 3.7, 3.7, 59.5, 'trim', area);
                box(back, 32, 0, 2.6, 2.6, 58, 'metal', area);
                for (const z of [-18, -9, 0, 9, 18]) box(back, 17, z, 1.3, 29, 1.3, 'curb', area);
                for (const y of [10, 20]) box(back, y, 0, 1.3, 1.3, 56, 'curb', area);
            } else {
                const pole = line + end * 11;
                cylinder(pole, 26, 0, 2.2, 2.8, 48, 'metal', area);
                box(line, 47, 0, 24, 3.7, 3.5, 'metal', area);
                box(line - end * 11, 49, 0, 3, 23, 34, 'trim', area);
                const hoop = mesh(new TorusGeometry(8.5, 1.9, 6, 20), 'court', line - end * 21, 42, 0, area);
                hoop.rotation.x = Math.PI / 2;
            }
        }
    }
    const [a, b, c, d] = courts.outer;
    const [e, f] = courts.divider;
    playArea([a, e, f, d], 'mini-football');
    playArea([e, b, c, f], 'basketball');

    for (const garden of gardens) {
        for (const [px, py, size] of garden.trees) {
            const [u, v] = fromMap([px, py]);
            const tree = group(u, 6, v);
            tree.scale.setScalar(size);
            cylinder(0, 36, 0, 3.5, 6, 72, 'trunk', tree);
            sphere(0, 85, 0, 33, 44, 31, 'leaf', tree);
            sphere(-15, 76, 9, 23, 29, 22, 'leafLight', tree);
            sphere(14, 88, -6, 22, 31, 22, 'leaf', tree);
        }
    }
    function bench(u, v, rotation = 0) {
        const frame = group(u, 2, v, rotation);
        for (const x of [-21, 21]) box(x, 9, 0, 4, 18, 18, 'metal', frame);
        for (const z of [-6, 0, 6]) box(0, 18, z, 58, 3.5, 5.3, 'wood', frame);
        box(0, 28, -8, 58, 8, 3.6, 'wood', frame);
    }
    bench(210, -113);
    bench(388, 444, -0.12);
    for (const [u, v] of [[252,-44],[350,-384],[398,450]]) {
        cylinder(u, 28, v, 2.2, 2.7, 52, 'metal');
        box(u, 55, v, 9, 8, 9, 'lamp');
        box(u, 60, v, 12, 2.3, 12, 'metal');
    }
    addSchoolSign(group(112, 6, 449, -0.17), mesh, box);

    // Keep the animated flag small and grounded in the gallery forecourt.
    cylinder(175, 5.5, -74, 12, 16, 9, 'foundation');
    const mast = group(175, 10, -74, -0.18);
    mast.scale.setScalar(60);
    cylinder(0, 1.76, 0, 0.026, 0.035, 3.52, 'trim', mast);
    sphere(0, 3.55, 0, 0.055, 0.055, 0.055, 'wood', mast);
    const flag = group(0, 3.43, 0, 0, mast);
    const flagWidth = 1.25;
    for (const [color, y, height] of [['blue', -0.1, 0.2], ['red', -0.206, 0.012], ['trim', -0.313, 0.202], ['red', -0.42, 0.012], ['green', -0.526, 0.2]]) {
        const clothMaterial = materials[color].clone();
        clothMaterial.side = DoubleSide;
        const cloth = mesh(new PlaneGeometry(flagWidth, height, 20, 1), clothMaterial, flagWidth / 2, y, 0, flag);
        cloth.userData.animated = true;
        cloth.castShadow = false;
    }
    const crescent = new Shape();
    const cx = 0.142 - flagWidth / 2;
    crescent.moveTo(cx + 0.038, 0.059);
    crescent.bezierCurveTo(cx - 0.09, 0.102, cx - 0.09, -0.102, cx + 0.038, -0.059);
    crescent.bezierCurveTo(cx - 0.044, -0.040, cx - 0.044, 0.040, cx + 0.038, 0.059);
    const emblems = [crescent];
    for (let row = 0; row < 3; row++) {
        for (let col = 0; col < row + 3; col++) {
            const star = new Shape();
            const x = 0.26 + (2 - row) * 0.032 + col * 0.064 - flagWidth / 2;
            for (let i = 0; i < 10; i++) {
                const angle = Math.PI / 2 + i * Math.PI / 5;
                const radius = i % 2 ? 0.0075 : 0.019;
                const px = x + radius * Math.cos(angle);
                const py = (1 - row) * 0.058 + radius * Math.sin(angle);
                if (i === 0) star.moveTo(px, py);
                else star.lineTo(px, py);
            }
            star.closePath();
            emblems.push(star);
        }
    }
    const symbols = mesh(new ShapeGeometry(emblems, 8), new MeshBasicMaterial({ color: '#ffffff', side: DoubleSide }),
        flagWidth / 2, -0.1, 0.006, flag);
    symbols.userData.animated = true;
    symbols.castShadow = false;

    // Merge the many windows and trees into material batches rather than hundreds of draw calls.
    function batchStaticMeshes() {
        root.updateMatrixWorld(true);
        const batches = new Map(), originals = [], oldGeometry = new Set();
        root.traverse(item => {
            if (!item.isMesh || item.userData.animated) return;
            // Indexed pieces can share vertices within a batch.
            const key = item.material.uuid + ':' + item.castShadow + ':' + Boolean(item.geometry.index);
            if (!batches.has(key)) batches.set(key, { material: item.material, shadow: item.castShadow, geometries: [] });
            const geometry = item.geometry.clone();
            geometry.applyMatrix4(item.matrixWorld);
            batches.get(key).geometries.push(geometry);
            originals.push(item);
            oldGeometry.add(item.geometry);
        });
        for (const { material, shadow, geometries } of batches.values()) {
            const geometry = mergeGeometries(geometries, false);
            const item = mesh(geometry, material, 0, 0, 0, root);
            item.castShadow = shadow;
            geometries.forEach(part => part.dispose());
        }
        originals.forEach(item => item.removeFromParent());
        oldGeometry.forEach(geometry => geometry.dispose());
    }

    function setNight(night) {
        materials.warmGlass.emissiveIntensity = night ? 0.65 : 0.05;
        materials.lamp.emissiveIntensity = night ? 1.6 : 0.15;
    }
    function animateFlag(time) {
        flag.children.forEach(part => {
            const position = part.geometry.attributes.position;
            for (let i = 0; i < position.count; i++) {
                const along = position.getX(i) + flagWidth / 2;
                position.setZ(i, Math.sin(along * 5.2 - time * 2.2) * 0.065 * (along / flagWidth));
            }
            position.needsUpdate = true;
            part.geometry.computeVertexNormals();
        });
    }
    function dispose() {
        const allGeometry = new Set(), allMaterials = new Set();
        root.traverse(item => {
            if (item.isMesh) { allGeometry.add(item.geometry); allMaterials.add(item.material); }
        });
        allGeometry.forEach(geometry => geometry.dispose());
        allMaterials.forEach(material => material.dispose());
    }
    return { root, flag, setNight, animateFlag, batchStaticMeshes, dispose };
}

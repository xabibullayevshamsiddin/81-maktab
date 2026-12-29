// Metres. X runs along the long four-storey block, Z away from the street.
// Measured from satellite imagery of the school; interiors follow the school's own video.
export const rear = { x0: 0, x1: 75, z0: 0, z1: 11.5, h: 13.2 };
export const tall = { x0: -1.6, x1: 44, z0: -39.5, z1: -25, h: 7.5 };
export const strip = { x0: -1.6, x1: 44, z0: -25, z1: -18.5, h: 3.4 };
export const canteen = { x0: -1.6, x1: 18.5, z0: -18.5, z1: -7, h: 4.4 };
export const gallery = { x0: 18.5, x1: 24.5, z0: -18.5, z1: 0, h: 3.4 };
export const pavilion = { x0: 24.5, x1: 28.5, z0: -18.5, z1: -12, h: 3.6 };
export const stairs = { x0: 17, x1: 26, z0: 0, z1: 11.5, h: 3.3 };
export const classroom = { x0: 26, x1: 35.5, z0: 0, z1: 7.5, h: 3.3 };
export const annex = { x0: -50, x1: -20.5, z0: -38.4, z1: -24, h: 3.8 };
export const hallX = 21; // wall between the gym and the assembly hall
export const fountain = { x: 55.5, z: -15, r: 7 };

// Convex school parcel, clockwise seen from above.
export const parcel = [[-55, -46], [104, -46], [104, 70], [-18, 70], [-55, 4]];
export const gate = [51.5, 60.5];

// Signed distance to the nearest parcel edge; positive inside.
export function insideParcel(x, z) {
    let best = Infinity;
    parcel.forEach(([ax, az], i) => {
        const [bx, bz] = parcel[(i + 1) % parcel.length];
        const d = ((bx - ax) * (z - az) - (bz - az) * (x - ax)) / Math.hypot(bx - ax, bz - az);
        best = Math.min(best, d);
    });
    return best;
}

const EYE = 1.65;
// Waypoints the camera follows, so every flight goes through real doors.
export const nodes = {
    sky: [92, 40, -78], gate: [55.5, 7, -45], drive: [49.2, 3, -31], yard: [45.6, 1.9, -19.5],
    door: [33, EYE, -15.4], porch: [26.6, EYE, -15.4], foyer: [21.6, EYE, -15.2],
    galleryEnd: [21.5, EYE, -2], stairs: [21.8, EYE, 2.6], classDoor: [25, EYE, 6.2], classroom: [27.3, EYE, 6.3],
    strip: [21.5, EYE, -21.4], hallTurn: [39, EYE, -21.6], hallDoor: [39, EYE, -25], hallAisle: [39.6, EYE, -26],
    hallBack: [43, EYE, -27], hall: [43.1, 1.9, -32.2],
    gymTurn: [9, EYE, -21.6], gymDoor: [9, EYE, -25], gymIn: [8, EYE, -27], gym: [0.2, 2, -28],
    canteenTurn: [15, EYE, -21.2], canteenDoor: [15, EYE, -18.5], canteen: [16.4, 1.8, -16.4],
};
export const edges = [
    ['sky', 'gate'], ['gate', 'drive'], ['drive', 'yard'], ['yard', 'door'], ['door', 'porch'], ['porch', 'foyer'],
    ['foyer', 'galleryEnd'], ['galleryEnd', 'stairs'], ['stairs', 'classDoor'], ['classDoor', 'classroom'],
    ['foyer', 'strip'], ['strip', 'hallTurn'], ['hallTurn', 'hallDoor'], ['hallDoor', 'hallAisle'],
    ['hallAisle', 'hallBack'], ['hallBack', 'hall'], ['strip', 'canteenTurn'], ['canteenTurn', 'canteenDoor'],
    ['canteenDoor', 'canteen'], ['canteenTurn', 'gymTurn'], ['gymTurn', 'gymDoor'], ['gymDoor', 'gymIn'], ['gymIn', 'gym'],
];
// Places in the menu: the waypoint to stop at and the point to look at.
export const places = {
    yard: { node: 'gate', stop: [57.8, 2, -44.4], look: [51.2, 4, -20] },
    foyer: { node: 'foyer', stop: [22.6, 1.75, -16.6], look: [20.6, 1.35, -2] },
    gym: { node: 'gym', look: [18, 1.5, -34] },
    hall: { node: 'hall', look: [22, 2.2, -32.2] },
    canteen: { node: 'canteen', look: [1, 1.0, -10] },
    classroom: { node: 'classroom', look: [35, 1.25, 2.8] },
};
export const zones = [
    ['gym', -1.6, 21, -39.5, -25], ['hall', 21, 44, -39.5, -25], ['canteen', -1.6, 18.5, -18.5, -7],
    ['foyer', -1.6, 44, -25, -18.5], ['foyer', 18.5, 28.5, -18.5, 0], ['foyer', 17, 26, 0, 11.5],
    ['classroom', 26, 35.5, 0, 7.5],
];
export const zoneAt = (x, z) => zones.find(([, x0, x1, z0, z1]) => x > x0 && x < x1 && z > z0 && z < z1)?.[0] ?? null;

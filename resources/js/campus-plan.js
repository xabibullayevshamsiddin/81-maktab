// Coordinates traced from the supplied 2400 × 1792 drawing. U follows the long school
// block; V follows its end wall. The raster gives the two axes a slight skew.
const uLength = Math.hypot(1, 0.609);
const vLength = Math.hypot(0.594, 1);
const ux = 1 / uLength, uy = -0.609 / uLength;
const vx = 0.594 / vLength, vy = 1 / vLength;
export const axisDot = ux * vx + uy * vy;
export const axisArea = ux * vy - uy * vx;

export function fromMap([px, py]) {
    const x = px - 1100, y = py - 740;
    return [(vy * x - vx * y) / axisArea, (ux * y - uy * x) / axisArea];
}

// Corners outside the crop are intersections of the two visible street and
// parcel edge directions. The other three corners are visible in the drawing.
export const parcel = [
    [-203, 651], [1864, -620], [2353, 935], [1148, 1673], [98, 1158],
].map(fromMap);

// Rectified footprints. Shared vertices keep both ends of the gallery joined.
export const frontBlock = [
    [-376, -469], [214, -469], [214, -181], [-138, -181], [-138, -115], [-376, -115],
];
export const gallery = [[-138, -181], [-48, -181], [-48, 81], [-138, 81]];
export const rearBlock = [[-402, 81], [655, 81], [655, 221], [-402, 221]];
export const annex = [[-1029, -469], [-613, -469], [-613, -269], [-1029, -269]];

export const courts = {
    outer: [[1398, 1190.5], [2138, 739], [2266, 956], [1525, 1407]].map(fromMap),
    divider: [[1840, 919], [1966, 1138]].map(fromMap),
};

// Lawn outlines and tree centres share the original image coordinates.
export const gardens = [
    {
        edge: [[1500, 0], [1510, -105], [1575, -225], [1775, -340], [1915, -332],
            [1970, -190], [1980, 0], [2012, 74], [2093, 174], [2105, 232], [2080, 266],
            [2044, 288], [2010, 283], [1942, 238], [1904, 232], [1864, 270], [1849, 315],
            [1847, 380], [1816, 429], [1763, 457], [1701, 451], [1651, 424], [1598, 350],
            [1545, 295], [1440, 247], [1340, 213], [1253, 153], [1233, 112], [1258, 145], [1300, 138]],
        trees: [[1620, -127, 0.86], [1838, -223, 1.02], [1900, -31, 0.79], [1443, 139, 0.83],
            [1638, 124, 1.07], [1753, 313, 0.96], [1946, 146, 0.95]],
    },
    {
        edge: [[1472, 842], [1528, 848], [1550, 885], [1558, 953], [1540, 1019],
            [1493, 1079], [1455, 1085], [1404, 1031], [1361, 1017], [1300, 1046],
            [1240, 1077], [1195, 1072], [1127, 1033], [1381, 874]],
        trees: [[1327, 977, 0.73], [1474, 919, 0.88]],
    },
    {
        edge: [[1800, 582], [1840, 580], [1935, 617], [1963, 653], [1970, 718], [1959, 743],
            [1873, 746], [1835, 768], [1790, 794], [1720, 800], [1683, 762], [1675, 719], [1703, 676]],
        trees: [[1756, 722, 0.75], [1885, 665, 0.89]],
    },
    {
        edge: [[373, 662], [405, 637], [458, 636], [531, 674], [577, 711],
            [595, 746], [578, 781], [513, 811], [454, 816], [416, 785], [373, 707]],
        trees: [[439, 707, 0.83], [520, 752, 0.7]],
    },
    {
        edge: [[184, 1003], [219, 975], [264, 979], [307, 1035], [334, 1081],
            [320, 1118], [282, 1144], [239, 1134], [189, 1066], [177, 1036]],
        trees: [[253, 1054, 0.83]],
    },
    {
        edge: [[618, 1097], [651, 1076], [703, 1084], [760, 1116], [773, 1154],
            [755, 1217], [713, 1258], [656, 1268], [629, 1233], [601, 1155]],
        trees: [[677, 1169, 0.83]],
    },
];

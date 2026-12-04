import { ExtrudeGeometry, Path, Shape } from 'three';

// Cut-metal letters for the freestanding lawn installation. The counters and
// letter depth are geometry, including in the offline rendering.
const glyphs = {
    '8': [
        [[0,1.1],[1.1,0],[5.7,0],[6.8,1.1],[6.8,4.1],[6.0,5.0],[6.7,5.8],[6.7,8.9],[5.6,10],[1.2,10],[0.1,8.9],[0.1,5.8],[0.9,5.0],[0,4.1]],
        [[1.9,2.0],[1.9,3.8],[2.3,4.2],[4.5,4.2],[4.9,3.8],[4.9,2.0],[4.6,1.7],[2.2,1.7]],
        [[2.0,6.1],[2.0,7.9],[2.3,8.2],[4.5,8.2],[4.8,7.9],[4.8,6.1],[4.5,5.8],[2.3,5.8]],
    ],
    '1': [[[0,6.9],[2.6,8.0],[2.6,0],[4.6,0],[4.6,10],[2.7,10],[0,8.7]]],
    M: [[[0,0],[1.8,0],[1.8,6.5],[3.8,3.1],[4.5,3.1],[6.5,6.5],[6.5,0],[8.3,0],[8.3,10],[6.5,10],[4.2,6.0],[1.8,10],[0,10]]],
    Y: [[[0,10],[2.1,10],[4,6.2],[5.9,10],[8,10],[5,4.4],[5,0],[3,0],[3,4.4]]],
    S: [[[0,1.2],[1.2,0],[5.7,0],[6.9,1.2],[6.9,4.6],[5.8,5.8],[2.2,5.8],[1.9,6.1],[1.9,7.9],[2.2,8.2],[4.7,8.2],[5,7.9],[5,7.4],[6.8,7.4],[6.8,8.8],[5.6,10],[1.2,10],[0,8.8],[0,5.2],[1.2,4.0],[4.7,4.0],[5,3.7],[5,2.1],[4.7,1.8],[2.2,1.8],[1.9,2.1],[1.9,2.7],[0,2.7]]],
    C: [[[0,1.4],[1.4,0],[5.8,0],[7.1,1.4],[7.1,3],[5.2,3],[5.2,2.3],[4.7,1.8],[2.4,1.8],[1.9,2.3],[1.9,7.7],[2.4,8.2],[4.7,8.2],[5.2,7.7],[5.2,7.1],[7.1,7.1],[7.1,8.6],[5.8,10],[1.4,10],[0,8.6]]],
    H: [[[0,0],[1.9,0],[1.9,4.1],[5.2,4.1],[5.2,0],[7.1,0],[7.1,10],[5.2,10],[5.2,6],[1.9,6],[1.9,10],[0,10]]],
    O: [
        [[0,1.5],[1.5,0],[5.8,0],[7.3,1.5],[7.3,8.5],[5.8,10],[1.5,10],[0,8.5]],
        [[1.9,2.4],[1.9,7.6],[2.5,8.2],[4.8,8.2],[5.4,7.6],[5.4,2.4],[4.8,1.8],[2.5,1.8]],
    ],
    L: [[[0,0],[6,0],[6,1.8],[1.9,1.8],[1.9,10],[0,10]]],
};

function trace(path, points) {
    path.moveTo(...points[0]);
    for (const point of points.slice(1)) path.lineTo(...point);
    path.closePath();
    return path;
}

export function addSchoolSign(parent, mesh, box) {
    parent.name = '81 MY SCHOOL';
    const letters = [];
    let width = 0;
    let wordStart = 0;
    for (const character of parent.name) {
        if (character === ' ') { width += 11; continue; }
        if (character === 'M') wordStart = width;
        const isNumber = character === '8' || character === '1';
        const scale = isNumber ? 5.2 : 3.5;
        const [outline, ...holes] = glyphs[character];
        const shape = trace(new Shape(), outline);
        shape.holes = holes.map(points => trace(new Path(), points));
        const geometry = new ExtrudeGeometry(shape, { depth: 1.15, bevelEnabled: false });
        const letter = mesh(geometry, isNumber ? 'blue' : 'trim', width, 12, 0, parent);
        letter.scale.setScalar(scale);
        letters.push(letter);
        width += Math.max(...outline.map(point => point[0])) * scale + 3.2;
    }
    width -= 3.2;
    for (const letter of letters) letter.position.x -= width / 2;
    box(wordStart / 2, 29, -2.5, width - wordStart + 12, 42, 4, 'roofEdge', parent);
    box(0, 8, 1, width + 18, 8, 23, 'roofEdge', parent);
    box(0, 3.5, 1, width + 29, 7, 33, 'foundation', parent);
}

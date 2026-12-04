// The live view and its poster use the same orthographic projection. The
// elevation lets the gallery roof read above the four-storey foreground wing.
export function positionCampusCamera(camera, yaw = 0, tilt = 0) {
    const angle = 0.58 + yaw;
    camera.position.set(Math.sin(angle) * 24, 24 + tilt, Math.cos(angle) * 24);
    camera.lookAt(0, 0.38, 0);
}

export function frameCampusCamera(camera, aspect) {
    const height = Math.max(16.4, 23.8 / aspect);
    camera.left = -height * aspect / 2;
    camera.right = height * aspect / 2;
    camera.top = height / 2;
    camera.bottom = -height / 2;
    camera.updateProjectionMatrix();
}

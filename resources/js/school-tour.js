import {
    ACESFilmicToneMapping, BackSide, CatmullRomCurve3, Color, DirectionalLight, FogExp2, HalfFloatType, HemisphereLight, LinearFilter, MathUtils, Mesh, PCFShadowMap,
    PerspectiveCamera, PMREMGenerator, PointLight, RepeatWrapping, Scene, ShaderMaterial, SphereGeometry, SRGBColorSpace, TextureLoader, Vector2, Vector3, WebGLRenderer, WebGLRenderTarget,
} from 'three';
import { EffectComposer } from 'three/addons/postprocessing/EffectComposer.js';
import { GTAOPass } from 'three/addons/postprocessing/GTAOPass.js';
import { OutputPass } from 'three/addons/postprocessing/OutputPass.js';
import { RenderPass } from 'three/addons/postprocessing/RenderPass.js';
import { UnrealBloomPass } from 'three/addons/postprocessing/UnrealBloomPass.js';
import { Builder } from './tour/build.js';
import { buildExterior } from './tour/exterior.js';
import { buildInterior } from './tour/interior.js';
import { edges, fountain, insideParcel, nodes, places, zoneAt } from './tour/layout.js';
import { createMaterials, glow, photo, photosReady, setPhotoSource } from './tour/materials.js';
import { wind } from './tour/nature.js';

const host = document.querySelector('[data-tour]');
if (host) start(host).catch(error => { console.error(error); host.dataset.state = 'failed'; });

// `turn` lines the photographed sun up with the light; `gain` is the photo's brightness.
const TIMES = {
    day: { sun: '#fff1d8', sunPower: 4.2, fill: 0.75, skyFill: '#cfe2f7', groundFill: '#8d8468', fog: '#b4c4d6', density: 0.0018, glow: 0.47, night: 0, dir: [38, 71, -52], exposure: 0.92, env: 0.75, gain: 1.7, sunAt: 0.595 },
    dusk: { sun: '#ffa45e', sunPower: 2.6, fill: 0.55, skyFill: '#c9b4d6', groundFill: '#5b4a4c', fog: '#b58f7f', density: 0.0024, glow: 0.46, night: 0.6, dir: [-90, 20, -30], exposure: 1.15, env: 0.75, gain: 1.5, sunAt: 0.601 },
    night: { sun: '#a9c2ff', sunPower: 1.15, fill: 0.95, skyFill: '#8fabdf', groundFill: '#3a3c4c', fog: '#1f3050', density: 0.0024, glow: 0.46, night: 1, dir: [40, 60, -40], exposure: 1.05, env: 0.9, gain: 0.8, sunAt: 0.6 },
};

async function start(host) {
    const canvas = host.querySelector('canvas');
    const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const touch = matchMedia('(pointer: coarse)').matches;
    const renderer = new WebGLRenderer({ canvas, antialias: true, powerPreference: 'high-performance' });
    renderer.toneMapping = ACESFilmicToneMapping;
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = PCFShadowMap;
    renderer.shadowMap.autoUpdate = false;
    let ratio = Math.min(devicePixelRatio || 1, touch ? 1.5 : 1.75);
    renderer.setPixelRatio(ratio);

    const scene = new Scene(), camera = new PerspectiveCamera(58, 1, 0.08, 1500);
    camera.rotation.order = 'YXZ';
    scene.fog = new FogExp2('#cfe2ea', 0.002);
    const sky = createSky();
    scene.add(sky);

    // Let the loading screen paint before the heavy work starts.
    await new Promise(resolve => setTimeout(resolve, 30));
    setPhotoSource(name => `${host.dataset.photos}/${name}.webp?v=${host.dataset.version}`);
    const pictures = photosReady();
    const builder = new Builder(createMaterials());
    const live = buildExterior(builder);
    buildInterior(builder);
    scene.add(builder.finish());
    const { m, colliders } = builder;

    const fill = new HemisphereLight(), sun = new DirectionalLight();
    sun.castShadow = true;
    sun.shadow.mapSize.setScalar(touch ? 2048 : 4096);
    Object.assign(sun.shadow.camera, { left: -72, right: 72, top: 62, bottom: -62, near: 5, far: 230 });
    sun.shadow.normalBias = 0.06; sun.shadow.bias = -0.0004;
    sun.target.position.set(34, 0, 2);
    const roomLight = new PointLight('#fff0d8', 0, 26, 1.4), waterLight = new PointLight('#4fc3ff', 0, 24, 1.6), doorLight = new PointLight('#ffd9a0', 0, 20, 1.6);
    waterLight.position.set(fountain.x, 2.4, fountain.z); doorLight.position.set(31, 3, -15.4);
    scene.add(fill, sun, sun.target, roomLight, waterLight, doorLight);

    // Day, dusk and night
    const pmrem = new PMREMGenerator(renderer), environments = {};
    const state = {}; const colors = ['sun', 'skyFill', 'groundFill', 'fog'];
    let from = null, target = 'day', shown = null, blend = 1;
    const skies = {};
    const skyPhoto = name => skies[name] ??= new TextureLoader().loadAsync(`${host.dataset.photos}/sky-${name}.webp?v=${host.dataset.version}`).then(t => { t.colorSpace = SRGBColorSpace; t.wrapS = RepeatWrapping; t.generateMipmaps = false; t.minFilter = LinearFilter; return t; });
    const turnOf = name => TIMES[name].sunAt - (Math.atan2(TIMES[name].dir[2], TIMES[name].dir[0]) / (Math.PI * 2) + 0.5);
    const mix = (a, b, t) => { const out = {}; for (const key in a) out[key] = colors.includes(key) ? a[key].clone().lerp(b[key], t) : key === 'dir' ? a.dir.clone().lerp(b.dir, t) : MathUtils.lerp(a[key], b[key], t); return out; };
    const parsed = Object.fromEntries(Object.entries(TIMES).map(([name, v]) => [name, Object.fromEntries(Object.entries(v).map(([k, x]) => [k, colors.includes(k) ? new Color(x) : k === 'dir' ? new Vector3(...x) : x]))]));
    function applyTime(v) {
        Object.assign(state, v);
        sky.material.uniforms.uGain.value = v.gain; sky.material.uniforms.uHaze.value.copy(v.fog);
        scene.fog.color.copy(v.fog); scene.fog.density = v.density;
        sun.color.copy(v.sun); sun.intensity = v.sunPower; sun.position.copy(v.dir).normalize().multiplyScalar(115).add(sun.target.position);
        fill.color.copy(v.skyFill); fill.groundColor.copy(v.groundFill); fill.intensity = v.fill;
        renderer.toneMappingExposure = v.exposure; scene.environmentIntensity = v.env; glow.value = v.glow;
        m.paneLit.emissiveIntensity = v.night * 1.15; m.streetLamp.emissiveIntensity = v.night * 3; m.led.emissiveIntensity = v.night * 2.4; m.letters.emissiveIntensity = v.night * 1.7;
        live.neighbourGlass.emissiveIntensity = v.night * 0.9; live.houseLight.emissiveIntensity = v.night * 1.2; live.water.uniforms.uNight.value = v.night; live.pool.emissiveIntensity = v.night * 0.8;
        live.glows.forEach(([material, strength]) => { material.opacity = v.night * strength; material.visible = v.night > 0.02; });
        doorLight.intensity = v.night * 45; waterLight.intensity = v.night * 60;
    }
    async function setTime(name, instant = false) {
        target = name;
        host.querySelectorAll('[data-time]').forEach(b => b.setAttribute('aria-pressed', String(b.dataset.time === name)));
        host.dataset.time = name;
        const panorama = await skyPhoto(name), u = sky.material.uniforms;
        if (target !== name) return;
        u.uFrom.value = shown ? await skyPhoto(shown) : panorama; u.uTurn.value.set(turnOf(shown ?? name), turnOf(name)); u.uTo.value = panorama;
        from = instant || !shown ? null : { ...state }; blend = from ? 0 : 1; u.uMix.value = blend; shown = name;
        if (!from) settle();
    }
    function settle() {
        applyTime(parsed[shown]);
        if (!environments[shown]) { const only = new Scene(); only.add(sky); environments[shown] = pmrem.fromScene(only, 0.02, 0.1, 1500).texture; scene.add(sky); }
        scene.environment = environments[shown];
        renderer.shadowMap.needsUpdate = true;
    }

    // Bloom gives lamps and lettering their halo after dark; phones go without it.
    let composer = null, bloom = null, corners = null, shading = true;
    if (!touch) {
        composer = new EffectComposer(renderer, new WebGLRenderTarget(1, 1, { type: HalfFloatType, samples: 4 }));
        bloom = new UnrealBloomPass(new Vector2(256, 256), 0.35, 0.55, 0.95);
        corners = new GTAOPass(scene, camera, 256, 256);
        corners.updateGtaoMaterial({ radius: 0.75, distanceExponent: 1.2, thickness: 1.2, scale: 1.25, samples: 12 }); corners.updatePdMaterial({ radius: 9, rings: 2, samples: 16, normalPhi: 4 });
        composer.addPass(new RenderPass(scene, camera)); composer.addPass(corners); composer.addPass(bloom); composer.addPass(new OutputPass());
    }

    // ---- Movement -------------------------------------------------------
    const orbit = { yaw: 0.72, pitch: 0.33, distance: 108, tYaw: 0.72, tPitch: 0.33, tDistance: 108, idle: 0 }, centre = new Vector3(36, 7, -6);
    let mode = 'orbit', flight = null, yaw = 0, pitch = 0, current = 'sky';
    const keys = new Set(), stick = { x: 0, y: 0 }, velocity = new Vector2();
    const wide = () => MathUtils.clamp(1.45 / camera.aspect, 1, 1.75);
    const orbitPosition = (out = new Vector3()) => out.set(Math.sin(orbit.yaw) * Math.cos(orbit.pitch), Math.sin(orbit.pitch), -Math.cos(orbit.yaw) * Math.cos(orbit.pitch)).multiplyScalar(orbit.distance * wide()).add(centre);
    const aim = (p, look) => { const dx = look.x - p.x, dy = look.y - p.y, dz = look.z - p.z; return [Math.atan2(-dx, -dz), Math.atan2(dy, Math.hypot(dx, dz))]; };

    function nearest(p) { return Object.entries(nodes).filter(([name]) => name !== 'sky').map(([name, q]) => [name, Math.hypot(p.x - q[0], p.z - q[2]) + (zoneAt(p.x, p.z) !== zoneAt(q[0], q[2]) ? 40 : 0)]).sort((a, b) => a[1] - b[1])[0][0]; }
    function route(a, b) {
        const queue = [[a]], seen = new Set([a]);
        while (queue.length) { const path = queue.shift(), last = path.at(-1); if (last === b) return path; for (const [p, q] of edges) for (const next of p === last ? [q] : q === last ? [p] : []) if (!seen.has(next)) { seen.add(next); queue.push([...path, next]); } }
        return [a, b];
    }
    function go(name) {
        setPlace(name);
        if (name === 'sky') {
            if (mode === 'orbit') return;
            const outside = !zoneAt(camera.position.x, camera.position.z), path = outside ? [] : route(nearest(camera.position), 'gate');
            orbit.yaw = orbit.tYaw = 0.72; orbit.pitch = orbit.tPitch = 0.33; orbit.distance = orbit.tDistance = 108;
            return fly([...path.map(n => new Vector3(...nodes[n])), orbitPosition()], centre, 'orbit');
        }
        const { node, stop, look } = places[name], end = new Vector3(...(stop ?? nodes[node]));
        const path = mode === 'orbit' ? route('sky', node).slice(1) : route(nearest(camera.position), node);
        const points = path.map(n => new Vector3(...nodes[n]));
        if (stop) points.push(end); else points[points.length - 1] = end;
        if (points.length > 1 && points[0].distanceTo(camera.position) < 1.2) points.shift();
        fly(points, new Vector3(...look), 'walk');
    }
    function fly(points, look, next) {
        const start = camera.position.clone(), all = [start];
        points.forEach(p => { if (p.distanceTo(all.at(-1)) > 0.25) all.push(p); });
        velocity.set(0, 0);
        const land = () => { camera.position.copy(all.at(-1)); [yaw, pitch] = aim(camera.position, look); mode = next; flight = null; if (next === 'orbit') orbit.idle = 3; };
        if (calm || all.length < 2) return land();
        const curve = new CatmullRomCurve3(all, false, 'centripetal'); curve.arcLengthDivisions = 600;
        const length = curve.getLength(), steps = 240, times = [0];
        for (let i = 1; i <= steps; i++) { const p = curve.getPointAt((i - 0.5) / steps), speed = zoneAt(p.x, p.z) && p.y < 6 ? 5.6 : MathUtils.clamp(9 + p.y * 0.75, 9, 34); times.push(times[i - 1] + length / steps / speed); }
        flight = { curve, times, steps, length, total: times[steps] + 1.2, time: 0, look, land, yaw0: yaw, pitch0: pitch }; mode = 'fly';
    }
    const turn = (a, b, t) => a + Math.atan2(Math.sin(b - a), Math.cos(b - a)) * t;
    function flyStep(dt) {
        const f = flight; f.time += dt;
        const t = Math.min(f.time / f.total, 1), eased = t * t * (3 - 2 * t) * 0.55 + t * 0.45, wanted = eased * f.times[f.steps];
        let i = 1; while (i < f.steps && f.times[i] < wanted) i++;
        const u = MathUtils.clamp((i - 1 + (wanted - f.times[i - 1]) / (f.times[i] - f.times[i - 1])) / f.steps, 0, 1);
        f.curve.getPointAt(u, camera.position);
        const ahead = f.curve.getPointAt(Math.min(1, u + (camera.position.y > 8 ? 16 : 3.6) / f.length)), end = MathUtils.smoothstep(u, 1 - Math.min(0.5, 9 / f.length), 1);
        let [y, p] = ahead.distanceTo(camera.position) > 0.4 ? aim(camera.position, ahead) : [yaw, pitch];
        const [ey, ep] = aim(camera.position, f.look); y = turn(y, ey, end); p = MathUtils.lerp(p * 0.8, ep, end);
        const k = 1 - Math.exp(-dt * (end > 0.6 ? 7 : 4)); yaw = turn(yaw, y, k); pitch += (p - pitch) * k;
        if (t >= 1) { const [ly, lp] = [yaw, pitch]; f.land(); yaw = turn(ly, yaw, 0); yaw = ly; pitch = lp; }
    }
    const blocked = (x, z) => insideParcel(x, z) < 0.8 || colliders.some(([x0, x1, z0, z1]) => x > x0 - 0.3 && x < x1 + 0.3 && z > z0 - 0.3 && z < z1 + 0.3);
    function walkStep(dt) {
        const down = (...names) => names.some(n => keys.has(n));
        let fx = (down('KeyD') - down('KeyA')) + stick.x, fz = (down('KeyW', 'ArrowUp') - down('KeyS', 'ArrowDown')) - stick.y;
        yaw += (down('ArrowLeft', 'KeyQ') - down('ArrowRight', 'KeyE')) * 1.7 * dt;
        const l = Math.hypot(fx, fz); if (l > 1) { fx /= l; fz /= l; }
        const speed = down('ShiftLeft', 'ShiftRight') ? 8 : zoneAt(camera.position.x, camera.position.z) ? 3.4 : 5;
        const k = 1 - Math.exp(-dt * 9); velocity.x += (fx * speed - velocity.x) * k; velocity.y += (fz * speed - velocity.y) * k;
        const dx = (velocity.x * Math.cos(yaw) - velocity.y * Math.sin(yaw)) * dt, dz = (-velocity.x * Math.sin(yaw) - velocity.y * Math.cos(yaw)) * dt;
        const p = camera.position, inside = blocked(p.x, p.z);
        if (inside || !blocked(p.x + dx, p.z)) p.x += dx; if (inside || !blocked(p.x, p.z + dz)) p.z += dz;
        const moving = velocity.length(); bob += moving * dt * 1.9;
        p.y += (1.7 + (calm ? 0 : Math.sin(bob * Math.PI) * 0.022 * Math.min(1, moving / 3)) - p.y) * (1 - Math.exp(-dt * 6));
    }
    let bob = 0;
    function orbitStep(dt) {
        orbit.idle -= dt; if (orbit.idle < 0 && !calm) orbit.tYaw += dt * 0.045;
        const k = 1 - Math.exp(-dt * 6); orbit.yaw += (orbit.tYaw - orbit.yaw) * k; orbit.pitch += (orbit.tPitch - orbit.pitch) * k; orbit.distance += (orbit.tDistance - orbit.distance) * k;
        orbitPosition(camera.position); [yaw, pitch] = aim(camera.position, centre);
    }

    // ---- Controls -------------------------------------------------------
    const pointers = new Map(); let pinch = 0;
    canvas.addEventListener('pointerdown', e => { canvas.setPointerCapture(e.pointerId); pointers.set(e.pointerId, [e.clientX, e.clientY]); host.dataset.touched = ''; });
    canvas.addEventListener('pointermove', e => {
        const last = pointers.get(e.pointerId); if (!last) return;
        const dx = e.clientX - last[0], dy = e.clientY - last[1]; pointers.set(e.pointerId, [e.clientX, e.clientY]);
        if (pointers.size === 2 && mode === 'orbit') { const [a, b] = [...pointers.values()], d = Math.hypot(a[0] - b[0], a[1] - b[1]); if (pinch) orbit.tDistance = MathUtils.clamp(orbit.tDistance * pinch / d, 45, 170); pinch = d; return; }
        const s = 2.6 / Math.min(innerWidth, 1100);
        if (mode === 'orbit') { orbit.tYaw += dx * s; orbit.tPitch = MathUtils.clamp(orbit.tPitch + dy * s * 0.6, 0.12, 1.35); orbit.idle = 5; }
        else if (mode === 'walk') { yaw += dx * s; pitch = MathUtils.clamp(pitch + dy * s, -1.2, 1.2); }
    });
    const release = e => { pointers.delete(e.pointerId); pinch = 0; };
    canvas.addEventListener('pointerup', release); canvas.addEventListener('pointercancel', release);
    canvas.addEventListener('wheel', e => { e.preventDefault(); if (mode === 'orbit') { orbit.tDistance = MathUtils.clamp(orbit.tDistance * Math.exp(e.deltaY * 0.0009), 45, 170); orbit.idle = 5; } }, { passive: false });
    const moves = ['KeyW', 'KeyA', 'KeyS', 'KeyD', 'KeyQ', 'KeyE', 'ArrowUp', 'ArrowDown', 'ArrowLeft', 'ArrowRight', 'ShiftLeft', 'ShiftRight'];
    addEventListener('keydown', e => {
        if (e.ctrlKey || e.metaKey || e.altKey) return;
        if (e.code === 'Escape') return go('sky');
        if (!moves.includes(e.code)) return;
        if (e.code.startsWith('Arrow')) e.preventDefault();
        keys.add(e.code); host.dataset.touched = '';
        if (mode === 'orbit') { const s = 0.12; if (e.code === 'ArrowLeft') orbit.tYaw -= s; if (e.code === 'ArrowRight') orbit.tYaw += s; if (e.code === 'ArrowUp' || e.code === 'KeyW') orbit.tDistance = Math.max(45, orbit.tDistance * 0.94); if (e.code === 'ArrowDown' || e.code === 'KeyS') orbit.tDistance = Math.min(170, orbit.tDistance * 1.06); orbit.idle = 5; }
    });
    addEventListener('keyup', e => keys.delete(e.code)); addEventListener('blur', () => keys.clear());
    const pad = host.querySelector('[data-stick]'), knob = pad.firstElementChild;
    const push = e => { const r = pad.getBoundingClientRect(), max = r.width / 2 - 22; let x = e.clientX - r.left - r.width / 2, y = e.clientY - r.top - r.height / 2; const l = Math.hypot(x, y); if (l > max) { x *= max / l; y *= max / l; } knob.style.transform = `translate(${x}px, ${y}px)`; stick.x = x / max; stick.y = y / max; };
    pad.addEventListener('pointerdown', e => { pad.setPointerCapture(e.pointerId); host.dataset.touched = ''; push(e); }); pad.addEventListener('pointermove', e => { if (pad.hasPointerCapture(e.pointerId)) push(e); });
    const drop = () => { stick.x = stick.y = 0; knob.style.transform = ''; }; pad.addEventListener('pointerup', drop); pad.addEventListener('pointercancel', drop);
    host.querySelectorAll('[data-place]').forEach(b => b.addEventListener('click', () => { go(b.dataset.place); b.blur(); }));
    host.querySelectorAll('[data-time]').forEach(b => b.addEventListener('click', () => { setTime(b.dataset.time); b.blur(); }));
    const full = host.querySelector('[data-full]'); if (document.fullscreenEnabled) full.addEventListener('click', () => document.fullscreenElement ? document.exitFullscreen() : host.requestFullscreen()); else full.hidden = true;

    function setPlace(name) {
        if (name === current && host.dataset.place === name) return; current = name; host.dataset.place = name;
        host.querySelectorAll('[data-place]').forEach(b => { const on = b.dataset.place === name; b.setAttribute('aria-pressed', String(on)); if (on) b.scrollIntoView({ block: 'nearest', inline: 'center', behavior: calm ? 'auto' : 'smooth' }); });
    }

    function resize() {
        const { clientWidth: w, clientHeight: h } = host; if (!w || !h) return;
        renderer.setPixelRatio(ratio); renderer.setSize(w, h, false); camera.aspect = w / h; camera.fov = w < h ? 72 : 58; camera.updateProjectionMatrix();
        composer?.setPixelRatio(ratio); composer?.setSize(w, h); live.water.uniforms.uScale.value = h * ratio;
    }
    new ResizeObserver(resize).observe(host); resize();

    // ---- Loop -----------------------------------------------------------
    let last = 0, time = 0, slow = 0, frame = 0;
    function tick(now) {
        frame = 0; if (document.hidden) { last = 0; return; }
        const raw = last ? (now - last) / 1000 : 0.016, dt = Math.min(raw, 0.05); last = now; time += dt;
        if (blend < 1) { blend = Math.min(1, blend + dt / 1.6); const k = blend * blend * (3 - 2 * blend); sky.material.uniforms.uMix.value = k; applyTime(mix(from, parsed[shown], k)); if (blend === 1) settle(); }
        if (mode === 'orbit') orbitStep(dt); else if (mode === 'fly') flyStep(dt); else if (mode === 'walk') walkStep(dt);
        camera.rotation.set(pitch, yaw, 0); sky.position.copy(camera.position);
        const zone = zoneAt(camera.position.x, camera.position.z);
        if (mode === 'walk') setPlace(zone ?? 'yard');
        if (zone) roomLight.position.set(camera.position.x, zone === 'gym' || zone === 'hall' ? 5.6 : 2.9, camera.position.z);
        roomLight.intensity += ((zone && camera.position.y < 6 ? (zone === 'gym' || zone === 'hall' ? 34 : 9) : 0) - roomLight.intensity) * (1 - Math.exp(-dt * 5));
        live.water.uniforms.uTime.value = time; if (!calm) { live.wave(time); live.drive(dt); }
        if (state.night > 0.1) waterLight.color.setHSL((time * 0.06) % 1, 0.8, 0.6);
        wind.value = calm ? 0 : time;
        // Corner shading belongs to rooms; photographed trees outside would confuse it.
        if (corners) corners.enabled = shading && Boolean(zone);
        if (composer && (corners.enabled || state.night > 0.3)) { bloom.enabled = state.night > 0.3; bloom.strength = 0.42 * state.night; composer.render(dt); } else renderer.render(scene, camera);
        // Slower devices trade corner shading, then sharpness, then bloom, for smooth movement.
        slow = raw > 0.034 && raw < 0.4 ? slow + raw : Math.max(0, slow - raw * 0.7);
        if (slow > 2.2) { slow = 0; if (corners?.enabled) shading = false; else if (ratio > 0.8) { ratio = Math.max(0.75, ratio * 0.8); resize(); } else composer = null; }
        request();
    }
    const request = () => { if (!frame) frame = requestAnimationFrame(tick); };
    document.addEventListener('visibilitychange', () => { if (!document.hidden) { last = 0; request(); } });
    canvas.addEventListener('webglcontextlost', e => { e.preventDefault(); host.dataset.state = 'failed'; });

    // #gym or #gym-night opens the tour in that room.
    const [hashPlace, hashTime] = location.hash.slice(1).split('-');
    const hour = new Date().getHours();
    await setTime(TIMES[hashTime] ? hashTime : hour >= 20 || hour < 6 ? 'night' : hour >= 17 ? 'dusk' : 'day', true);
    orbitStep(0);
    if (places[hashPlace]) { const { node, stop, look } = places[hashPlace]; camera.position.set(...(stop ?? nodes[node])); [yaw, pitch] = aim(camera.position, new Vector3(...look)); mode = 'walk'; setPlace(hashPlace); } else setPlace('sky');
    camera.rotation.set(pitch, yaw, 0);
    await pictures;
    await renderer.compileAsync(scene, camera);
    renderer.info.autoReset = true;
    host.dataset.state = 'ready';
    if (new URLSearchParams(location.search).has('stats')) host.view = (x, y, z, lx, ly, lz) => { flight = null; mode = 'still'; camera.position.set(x, y, z); [yaw, pitch] = aim(camera.position, new Vector3(lx, ly, lz)); }, host.stats = () => ({ ...renderer.info.render, ratio, mode, position: camera.position.toArray().map(v => +v.toFixed(2)), yaw, slow });
    request();
}

// A photographed sky (upper half of an equirectangular panorama) that melts into the haze at the horizon.
function createSky() {
    return new Mesh(new SphereGeometry(1300, 32, 20), new ShaderMaterial({
        side: BackSide, depthWrite: false, fog: false,
        uniforms: { uFrom: { value: null }, uTo: { value: null }, uMix: { value: 1 }, uTurn: { value: new Vector2() }, uGain: { value: 1 }, uHaze: { value: new Color() } },
        vertexShader: 'varying vec3 vDir; void main(){ vDir=position; gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.); }',
        fragmentShader: `varying vec3 vDir; uniform sampler2D uFrom, uTo; uniform float uMix, uGain; uniform vec2 uTurn; uniform vec3 uHaze;
            vec3 look(sampler2D sky, vec3 d, float turn){ return texture2D(sky, vec2(atan(d.z,d.x)/6.2831853+.5+turn, 1.-(.5-asin(d.y)/3.14159265)/.53)).rgb; }
            void main(){ vec3 d=normalize(vDir); d.y=max(d.y,-.06); vec3 c=mix(look(uFrom,d,uTurn.x),look(uTo,d,uTurn.y),uMix)*uGain;
              gl_FragColor=vec4(mix(uHaze,c,smoothstep(-.015,.06,d.y)),1.);
              #include <tonemapping_fragment>
              #include <colorspace_fragment>
            }`,
    }));
}

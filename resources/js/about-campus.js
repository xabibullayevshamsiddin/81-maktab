import {
    ACESFilmicToneMapping, DirectionalLight, HemisphereLight, OrthographicCamera,
    PCFShadowMap, Scene, SRGBColorSpace, WebGLRenderer,
} from 'three';
import { createCampus } from './campus-model.js';
import { frameCampusCamera, positionCampusCamera } from './campus-view.js';

const host = document.querySelector('[data-campus]');
if (host) initialiseCampus(host);

function initialiseCampus(host) {
    const viewport = host.querySelector('[data-campus-viewport]');
    const controls = host.querySelector('[data-campus-controls]');
    const toggle = host.querySelector('[data-campus-motion]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointer = window.matchMedia('(hover: hover) and (pointer: fine)');
    const events = new AbortController();
    let renderer, model, resizeObserver, visibilityObserver, themeObserver;
    let frame = 0, scrollTimer = 0, disposed = false, visible = true, lost = false;
    let paused = motion.matches, time = 0, previous = 0, lastPaint = 0;
    let flagTime = -1;
    let yaw = 0, targetYaw = 0, tilt = 0, targetTilt = 0, drag = null;
    const scene = new Scene();
    const camera = new OrthographicCamera(-12, 12, 10, -10, 0.1, 100);

    function showFallback() {
        host.dataset.state = 'fallback';
        controls.hidden = true;
        viewport.removeAttribute('tabindex');
        viewport.removeAttribute('aria-describedby');
    }
    try {
        renderer = new WebGLRenderer({ alpha: true, antialias: true, powerPreference: 'low-power' });
        renderer.outputColorSpace = SRGBColorSpace;
        renderer.toneMapping = ACESFilmicToneMapping;
        renderer.toneMappingExposure = 1.2;
        renderer.setClearColor(0x000000, 0);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = PCFShadowMap;
        // The light and its casters stay in place when the camera or flag moves.
        renderer.shadowMap.autoUpdate = false;
        renderer.shadowMap.needsUpdate = true;
        renderer.domElement.setAttribute('aria-hidden', 'true');
        renderer.domElement.className = 'campus-canvas';
        viewport.appendChild(renderer.domElement);
        model = createCampus();
        model.batchStaticMeshes();
        scene.add(model.root);
    } catch (error) {
        model?.dispose();
        renderer?.dispose();
        renderer?.domElement.remove();
        showFallback();
        return;
    }

    const fill = new HemisphereLight(0xeaf5ff, 0x78918a, 2.3);
    const sun = new DirectionalLight(0xfff4df, 3.3);
    sun.position.set(-7, 13, 10);
    sun.castShadow = true;
    sun.shadow.mapSize.set(1024, 1024);
    Object.assign(sun.shadow.camera, { left: -12, right: 12, top: 10, bottom: -10, near: 1, far: 40 });
    sun.shadow.normalBias = 0.035;
    sun.shadow.bias = -0.00015;
    const rim = new DirectionalLight(0xafdfff, 1.05);
    rim.position.set(8, 7, -8);
    scene.add(fill, sun, rim);

    const listen = (target, name, handler, options = {}) => target.addEventListener(name, handler, { ...options, signal: events.signal });
    function updateMotionControl() {
        toggle.setAttribute('aria-pressed', String(!paused));
        toggle.setAttribute('aria-label', paused ? host.dataset.playLabel : host.dataset.pauseLabel);
        toggle.title = toggle.getAttribute('aria-label');
        toggle.querySelector('i').className = 'fa-solid ' + (paused ? 'fa-play' : 'fa-pause');
    }
    function stop() {
        if (frame) cancelAnimationFrame(frame);
        frame = 0;
        previous = 0;
    }
    function requestRender() {
        if (scrollTimer && !paused) return;
        if (!frame && !disposed && !lost && visible && !document.hidden) frame = requestAnimationFrame(render);
    }
    function render(timestamp) {
        frame = 0;
        if (disposed || lost || !visible || document.hidden) return;
        const movingCamera = Math.abs(targetYaw - yaw) + Math.abs(targetTilt - tilt) > 0.001;
        const interval = movingCamera || drag?.active ? 16 : 32;
        if (previous && timestamp - lastPaint < interval) { requestRender(); return; }
        const delta = previous ? Math.min((timestamp - previous) / 1000, 0.08) : 0;
        previous = timestamp;
        lastPaint = timestamp;
        if (!paused) time += delta;
        const smoothing = motion.matches ? 1 : 0.16;
        yaw += (targetYaw - yaw) * smoothing;
        tilt += (targetTilt - tilt) * smoothing;
        const drift = paused || drag ? 0 : Math.sin(time * 0.22) * 0.045;
        positionCampusCamera(camera, yaw + drift, tilt);
        if (flagTime !== time) {
            model.animateFlag(time);
            flagTime = time;
        }
        renderer.render(scene, camera);
        if (host.dataset.state !== 'ready') {
            host.dataset.state = 'ready';
            controls.hidden = false;
            viewport.tabIndex = 0;
            viewport.setAttribute('aria-describedby', 'campus-help');
        }
        const settling = Math.abs(targetYaw - yaw) + Math.abs(targetTilt - tilt) > 0.001;
        if (!paused || settling) requestRender();
    }
    function resize() {
        const { width, height } = viewport.getBoundingClientRect();
        if (!width || !height) return;
        const pixelRatio = Math.min(window.devicePixelRatio || 1, 1.75, Math.sqrt(600000 / (width * height)));
        if (pixelRatio !== renderer.getPixelRatio()) renderer.setPixelRatio(pixelRatio);
        frameCampusCamera(camera, width / height);
        renderer.setSize(width, height, false);
        requestRender();
    }
    function applyTheme() {
        const night = document.documentElement.dataset.theme === 'dark';
        model.setNight(night);
        fill.intensity = night ? 1.65 : 2.3;
        sun.intensity = night ? 2.45 : 3.3;
        sun.color.set(night ? 0xc9e2ff : 0xfff4df);
        rim.intensity = night ? 1.65 : 1.05;
        renderer.toneMappingExposure = night ? 1.13 : 1.2;
        requestRender();
    }
    function rotate(amount) {
        paused = true;
        updateMotionControl();
        targetYaw = Math.max(-0.85, Math.min(0.85, targetYaw + amount));
        targetTilt = 0;
        requestRender();
    }
    listen(controls, 'click', event => {
        const button = event.target.closest('button');
        if (!button) return;
        if (button.hasAttribute('data-campus-motion')) {
            paused = !paused;
            updateMotionControl();
        } else if (button.dataset.campusTurn) {
            rotate(Number(button.dataset.campusTurn) * 0.2);
        } else if (button.hasAttribute('data-campus-reset')) {
            targetYaw = 0;
            targetTilt = 0;
            yaw = motion.matches ? 0 : yaw;
        }
        requestRender();
    });
    listen(viewport, 'keydown', event => {
        if (event.key === 'ArrowLeft' || event.key === 'ArrowRight') {
            event.preventDefault();
            rotate(event.key === 'ArrowLeft' ? -0.2 : 0.2);
        } else if (event.key === 'Home') {
            event.preventDefault();
            targetYaw = 0; targetTilt = 0; requestRender();
        }
    });
    listen(viewport, 'pointerdown', event => {
        if (event.button !== 0) return;
        drag = { id: event.pointerId, x: event.clientX, y: event.clientY, yaw: targetYaw, active: false };
    });
    listen(viewport, 'pointermove', event => {
        if (drag && event.pointerId === drag.id) {
            const dx = event.clientX - drag.x, dy = event.clientY - drag.y;
            if (!drag.active && Math.abs(dx) > 7 && Math.abs(dx) > Math.abs(dy)) {
                drag.active = true;
                viewport.setPointerCapture(event.pointerId);
                paused = true;
                updateMotionControl();
                host.classList.add('is-dragging');
            }
            if (drag.active) {
                event.preventDefault();
                targetYaw = Math.max(-0.85, Math.min(0.85, drag.yaw - dx * 0.004));
                targetTilt = 0;
                requestRender();
            }
        } else if (finePointer.matches && !motion.matches && !paused) {
            const rect = viewport.getBoundingClientRect();
            targetYaw = (event.clientX - rect.left - rect.width / 2) / rect.width * 0.2;
            targetTilt = (event.clientY - rect.top - rect.height / 2) / rect.height * 1.2;
            requestRender();
        }
    }, { passive: false });
    function releasePointer() { drag = null; host.classList.remove('is-dragging'); }
    listen(window, 'pointerup', releasePointer);
    listen(window, 'pointercancel', releasePointer);
    listen(viewport, 'lostpointercapture', releasePointer);
    listen(viewport, 'pointerleave', () => {
        if (!drag && !paused) { targetYaw = 0; targetTilt = 0; requestRender(); }
    });
    listen(motion, 'change', () => {
        if (motion.matches) { paused = true; targetTilt = 0; targetYaw = 0; }
        updateMotionControl();
        requestRender();
    });
    listen(window, 'scroll', () => {
        if (!visible || paused) return;
        if (!scrollTimer) stop();
        clearTimeout(scrollTimer);
        scrollTimer = window.setTimeout(() => {
            scrollTimer = 0;
            requestRender();
        }, 120);
    }, { passive: true });
    listen(document, 'visibilitychange', () => document.hidden ? stop() : requestRender());
    listen(renderer.domElement, 'webglcontextlost', event => {
        event.preventDefault(); lost = true; stop(); showFallback();
    });
    listen(renderer.domElement, 'webglcontextrestored', () => {
        lost = false;
        renderer.shadowMap.needsUpdate = true;
        resize();
        applyTheme();
    });
    function dispose() {
        if (disposed) return;
        disposed = true; stop(); events.abort();
        clearTimeout(scrollTimer);
        resizeObserver?.disconnect(); visibilityObserver?.disconnect(); themeObserver?.disconnect();
        sun.shadow.map?.dispose();
        model.dispose(); renderer.dispose();
    }
    listen(window, 'pagehide', event => event.persisted ? stop() : dispose());
    listen(window, 'pageshow', requestRender);
    resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(viewport);
    visibilityObserver = new IntersectionObserver(entries => {
        visible = entries[0].isIntersecting;
        visible ? requestRender() : stop();
    }, { threshold: 0 });
    visibilityObserver.observe(host);
    themeObserver = new MutationObserver(applyTheme);
    themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
    updateMotionControl();
    resize();
    applyTheme();
}

import {
    AmbientLight, BufferAttribute, BufferGeometry, DirectionalLight, IcosahedronGeometry,
    Line, LineBasicMaterial, Mesh, MeshPhongMaterial, OctahedronGeometry, PerspectiveCamera,
    PointLight, Points, PointsMaterial, Scene, TetrahedronGeometry, Vector3, WebGLRenderer,
} from 'three';

/**
 * Mount the decorative hero scene. Return a cleanup function so navigation can
 * release the renderer and its GPU resources.
 */
export function mountHeroScene(hero) {
    const canvas = hero.querySelector('[data-hero-canvas]');
    if (!canvas || !('ResizeObserver' in window)) return () => {};

    const context = canvas.getContext('webgl2', {
        alpha: true,
        antialias: true,
        powerPreference: 'low-power',
    });
    if (!context) return () => {};

    let renderer;
    try {
        renderer = new WebGLRenderer({ canvas, context, alpha: true, antialias: true });
    } catch {
        return () => {};
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    const scene = new Scene();
    const camera = new PerspectiveCamera(60, 1, 0.1, 1000);
    camera.position.z = 5;

    // A repeatable layout keeps decorative shapes in consistent positions.
    let seed = 27;
    function random() {
        seed = (seed * 1664525 + 1013904223) >>> 0;
        return seed / 4294967296;
    }

    const positions = new Float32Array(180 * 3);
    for (let i = 0; i < 180; i++) {
        positions[i * 3] = (random() - 0.5) * 14;
        positions[i * 3 + 1] = (random() - 0.5) * 10;
        positions[i * 3 + 2] = (random() - 0.5) * 8;
    }
    const particleGeometry = new BufferGeometry();
    particleGeometry.setAttribute('position', new BufferAttribute(positions, 3));
    const particles = new Points(particleGeometry, new PointsMaterial({
        color: 0x7f46ea, size: 0.06, transparent: true, opacity: 0.6,
    }));
    scene.add(particles);

    const geometries = [
        new OctahedronGeometry(0.22), new TetrahedronGeometry(0.18),
        new IcosahedronGeometry(0.16), new OctahedronGeometry(0.14),
        new TetrahedronGeometry(0.20),
    ];
    const colors = [0x7f46ea, 0xa97bff, 0x6425d9, 0xc4acff, 0x5018b5];
    const shapes = geometries.map((geometry, index) => {
        const mesh = new Mesh(geometry, new MeshPhongMaterial({
            color: colors[index], transparent: true, opacity: 0.65,
            wireframe: index % 2 === 0,
        }));
        mesh.position.set((random() - 0.5) * 6, (random() - 0.5) * 4, (random() - 0.5) * 3);
        mesh.rotation.set(random() * Math.PI, random() * Math.PI, 0);
        scene.add(mesh);
        return { mesh, baseY: mesh.position.y, phase: random() * Math.PI * 2 };
    });

    const lineMaterial = new LineBasicMaterial({ color: 0xc4acff, transparent: true, opacity: 0.18 });
    for (let i = 0; i < 12; i++) {
        const points = Array.from({ length: 2 }, () => new Vector3(
            (random() - 0.5) * 12, (random() - 0.5) * 8, (random() - 0.5) * 4,
        ));
        scene.add(new Line(new BufferGeometry().setFromPoints(points), lineMaterial));
    }

    scene.add(new AmbientLight(0xffffff, 0.6));
    const light = new DirectionalLight(0x7f46ea, 2);
    light.position.set(5, 5, 5);
    scene.add(light);
    const accent = new PointLight(0xa97bff, 12, 15);
    accent.position.set(-3, 3, 2);
    scene.add(accent);

    let frame = 0;
    let previous = 0;
    let elapsed = 0;
    let disposed = false;
    let pointerX = 0;
    let pointerY = 0;

    function resize() {
        const { width, height } = hero.getBoundingClientRect();
        if (!width || !height) return;
        renderer.setSize(width, height, false);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    }

    function movePointer(event) {
        pointerX = (event.clientX / window.innerWidth - 0.5) * 0.6;
        pointerY = (event.clientY / window.innerHeight - 0.5) * 0.4;
    }

    function resetPointer() {
        pointerX = 0;
        pointerY = 0;
    }

    function draw(time) {
        frame = 0;
        if (disposed || document.hidden || !hero.classList.contains('motion-active')) return;
        const delta = previous ? Math.min((time - previous) / 1000, 0.05) : 0;
        previous = time;
        elapsed += delta;
        particles.rotation.y = elapsed * 0.035;
        particles.rotation.x = elapsed * 0.017;
        shapes.forEach(({ mesh, baseY, phase }, index) => {
            mesh.rotation.x += delta * (0.3 + index * 0.06);
            mesh.rotation.y += delta * (0.2 + index * 0.04);
            mesh.position.y = baseY + Math.sin(elapsed * 0.7 + phase) * 0.15;
        });
        camera.position.x += (pointerX - camera.position.x) * 0.05;
        camera.position.y += (-pointerY - camera.position.y) * 0.05;
        camera.lookAt(scene.position);
        renderer.render(scene, camera);
        if (!hero.classList.contains('has-3d-hero')) hero.classList.add('has-3d-hero');
        frame = requestAnimationFrame(draw);
    }

    function syncMotion() {
        const active = !disposed && !document.hidden && hero.classList.contains('motion-active');
        if (active && !frame) {
            previous = 0;
            frame = requestAnimationFrame(draw);
        } else if (!active && frame) {
            cancelAnimationFrame(frame);
            frame = 0;
        }
    }

    function contextLost(event) {
        event.preventDefault();
        dispose();
    }

    const sizeObserver = new ResizeObserver(resize);
    const classObserver = new MutationObserver(syncMotion);
    function dispose() {
        if (disposed) return;
        disposed = true;
        cancelAnimationFrame(frame);
        sizeObserver.disconnect();
        classObserver.disconnect();
        document.removeEventListener('visibilitychange', syncMotion);
        hero.removeEventListener('pointermove', movePointer);
        hero.removeEventListener('pointerleave', resetPointer);
        canvas.removeEventListener('webglcontextlost', contextLost);
        hero.classList.remove('has-3d-hero');
        const materials = new Set();
        scene.traverse((object) => {
            object.geometry?.dispose();
            if (object.material) materials.add(object.material);
        });
        materials.forEach((material) => material.dispose());
        renderer.dispose();
    }

    sizeObserver.observe(hero);
    classObserver.observe(hero, { attributes: true, attributeFilter: ['class'] });
    document.addEventListener('visibilitychange', syncMotion);
    hero.addEventListener('pointermove', movePointer, { passive: true });
    hero.addEventListener('pointerleave', resetPointer);
    canvas.addEventListener('webglcontextlost', contextLost);
    resize();
    syncMotion();

    return dispose;
}

import * as THREE from 'three';
import gsap from 'gsap';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

function createRibbonGeometry(points, width, twist) {
    const curve = new THREE.CatmullRomCurve3(points);
    const vertices = [];
    const indices = [];

    const segments = 120;
    const sides = 24;

    for (let i = 0; i <= segments; i++) {
        const t = i / segments;
        const center = curve.getPoint(t);
        const tangent = curve.getTangent(t).normalize();

        const normal = new THREE.Vector3(0, 0, 1);
        const lateral = new THREE.Vector3()
            .crossVectors(tangent, normal)
            .normalize();

        const angle = twist(t);

        lateral.applyAxisAngle(tangent, angle);
        normal.crossVectors(lateral, tangent).normalize();

        const radius = width(t);
        const thickness = 0.045;

        for (let j = 0; j <= sides; j++) {
            const theta = j / sides * Math.PI * 2;

            const position = center.clone()
                .addScaledVector(lateral, Math.cos(theta) * radius)
                .addScaledVector(normal, Math.sin(theta) * thickness);

            vertices.push(position.x, position.y, position.z);
        }
    }

    for (let i = 0; i < segments; i++) {
        for (let j = 0; j < sides; j++) {
            const a = i * (sides + 1) + j;
            const b = a + sides + 1;

            indices.push(a, b, a + 1);
            indices.push(b, b + 1, a + 1);
        }
    }

    const geometry = new THREE.BufferGeometry();

    geometry.setAttribute(
        'position',
        new THREE.Float32BufferAttribute(vertices, 3)
    );

    geometry.setIndex(indices);
    geometry.computeVertexNormals();

    return geometry;
}

export function initOasisOptics(hero) {
    const container = hero.querySelector('.oasis-hero__scene');

    if (!container) return;

    let renderer;

    try {
        renderer = new THREE.WebGLRenderer({
            alpha: true,
            antialias: true,
            powerPreference: 'low-power'
        });
    } catch {
        return;
    }

    renderer.setPixelRatio(
        Math.min(window.devicePixelRatio, 1.5)
    );

    renderer.setClearColor(0x000000, 0);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.25;

    renderer.domElement.className = 'oasis-hero__optics';
    renderer.domElement.setAttribute('aria-hidden', 'true');

    container.appendChild(renderer.domElement);

    const scene = new THREE.Scene();

    const camera = new THREE.PerspectiveCamera(
        35, 1, 0.1, 100
    );

    camera.position.set(0, 0, 10);

    const pmrem = new THREE.PMREMGenerator(renderer);
    const room = new RoomEnvironment();
    const environment = pmrem.fromScene(room, 0.04);

    scene.environment = environment.texture;

    room.dispose();
    pmrem.dispose();

    const material = new THREE.MeshPhysicalMaterial({
        color: 0xffffff,
        metalness: 0,
        roughness: 0.025,
        transmission: 1,
        thickness: 0.08,
        ior: 1.52,
        clearcoat: 1,
        clearcoatRoughness: 0.03,
        envMapIntensity: 2.2,
        attenuationColor: new THREE.Color(0xc2d5b7),
        attenuationDistance: 8,
        side: THREE.DoubleSide
    });

    const ribbon = new THREE.Mesh(
        createRibbonGeometry(
            [
                new THREE.Vector3(-2.6, -2.2, 0.4),
                new THREE.Vector3(-3.0, -0.8, 0.1),
                new THREE.Vector3(-1.6, 1.2, -0.4),
                new THREE.Vector3(0.8, 2.3, -0.2),
                new THREE.Vector3(2.6, 1.7, 0.4),
                new THREE.Vector3(2.8, 0.2, 1.0),
                new THREE.Vector3(1.4, -1.6, 1.3),
                new THREE.Vector3(-0.2, -2.6, 0.8)
            ],
            t => 0.02 + Math.pow(Math.sin(t * Math.PI), 0.8) * 0.48,
            t => -0.7 + t * Math.PI * 1.3
        ),
        material
    );

    scene.add(ribbon);

    const light = new THREE.DirectionalLight(0xffe6b5, 3);
    light.position.set(-3, 5, 4);
    scene.add(light);

    const fill = new THREE.DirectionalLight(0xffffff, 1.5);
    fill.position.set(4, -2, 3);
    scene.add(fill);

    let visible = false;
    let running = false;
    let elapsed = 0;

    const motion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    function render() {
        renderer.render(scene, camera);
    }

    function tick(time, delta) {
        elapsed += Math.min(delta, 50) / 1000;

        ribbon.rotation.y = Math.sin(elapsed * 0.35) * 0.045;
        ribbon.rotation.x = Math.cos(elapsed * 0.28) * 0.025;

        render();
    }

    function sync() {
        const active = visible && !document.hidden && !motion.matches;

        if (active === running) return;

        running = active;

        if (running) {
            gsap.ticker.add(tick);
        } else {
            gsap.ticker.remove(tick);
        }
    }

    function resize() {
        const { width, height } = container.getBoundingClientRect();

        if (!width || !height) return;

        renderer.setSize(width, height, false);

        camera.aspect = width / height;
        camera.updateProjectionMatrix();

        render();
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(container);

    const intersectionObserver = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        sync();
    });

    intersectionObserver.observe(hero);

    document.addEventListener('visibilitychange', sync);
    motion.addEventListener('change', sync);

    resize();

    return () => {
        gsap.ticker.remove(tick);
        resizeObserver.disconnect();
        intersectionObserver.disconnect();

        document.removeEventListener('visibilitychange', sync);
        motion.removeEventListener('change', sync);

        ribbon.geometry.dispose();
        material.dispose();
        environment.dispose();
        renderer.dispose();
        renderer.domElement.remove();
    };
}

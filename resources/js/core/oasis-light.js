import * as THREE from 'three';
import gsap from 'gsap';

const fragmentShader = `
    uniform float uTime;
    uniform vec2 uResolution;

    varying vec2 vUv;

    vec2 hash(vec2 p) {
        return fract(sin(vec2(
            dot(p, vec2(127.1, 311.7)),
            dot(p, vec2(269.5, 183.3))
        )) * 43758.5453);
    }

    vec2 warp(vec2 p, float t) {
        p += vec2(
            sin(p.y * 1.7 + t * 0.21),
            cos(p.x * 1.4 - t * 0.17)
        ) * 0.42;

        p += vec2(
            sin(p.x * 2.3 + p.y * 1.8 - t * 0.13),
            cos(p.y * 2.1 - p.x * 1.6 + t * 0.15)
        ) * 0.19;

        return p;
    }

    vec2 caustics(vec2 p, float t) {
        vec2 cell = floor(p);
        vec2 local = fract(p);

        float first = 10.0;
        float second = 10.0;
        float third = 10.0;

        for (int y = -1; y <= 1; y++) {
            for (int x = -1; x <= 1; x++) {
                vec2 offset = vec2(float(x), float(y));
                vec2 seed = hash(cell + offset);

                vec2 point = offset + 0.5 +
                    0.34 * sin(seed * 6.28318 + t * 0.18);

                float d = length(point - local);

                if (d < first) {
                    third = second;
                    second = first;
                    first = d;
                } else if (d < second) {
                    third = second;
                    second = d;
                } else if (d < third) {
                    third = d;
                }
            }
        }

        float edge = second - first;

        float width = 0.75 +
            0.25 * sin(p.x * 2.8 + p.y * 3.2);

        float core = exp(-edge * edge * 420.0 * width);
        float halo = exp(-edge * edge * 42.0);

        float junction = exp(
            -(third - first) * (third - first) * 95.0
        );

        float intensity = 0.55 +
            0.45 * sin(p.x * 1.9 - p.y * 2.4 + t * 0.12);

        float light =
            core * 0.48 +
            halo * 0.24 +
            junction * 0.85;

        return vec2(light * intensity, junction);
    }

    void main() {
        vec2 uv = vUv;
        float t = uTime * 0.65;

        vec2 p = uv - 0.5;
        p.x *= uResolution.x / uResolution.y;

        p *= 5.0;
        p.y *= mix(2.5, 0.85, uv.y);

        p = warp(p, t);

        vec2 primary = caustics(p, t);

        vec2 secondary = caustics(
            warp(p * 1.28 + vec2(3.2, 1.7), t),
            t * 0.7
        );

        float light = primary.x + secondary.x * 0.22;

        float highlights =
            primary.y * 0.85 + secondary.y * 0.15;

        float floorLight =
            1.0 - smoothstep(0.03, 0.52, uv.y);

        float upperLight =
            smoothstep(0.52, 0.98, uv.y);

        float rightLight =
            smoothstep(0.35, 0.95, uv.x);

        float mask = clamp(
            floorLight * 1.2 +
            upperLight * 0.85 +
            rightLight * 0.3,
            0.0,
            1.0
        );

        float textProtection = 1.0 - (
            (1.0 - smoothstep(0.20, 0.43, uv.x)) *
            smoothstep(0.08, 0.27, uv.y) *
            (1.0 - smoothstep(0.68, 0.94, uv.y))
        );

        vec3 gold = vec3(1.0, 0.87, 0.64);
        vec3 ivory = vec3(1.0, 0.99, 0.94);

        vec3 color = mix(
            gold,
            ivory,
            clamp(light + highlights, 0.0, 1.0)
        );

        float alpha = clamp(
            light * mask * textProtection * 1.35,
            0.0,
            1.0
        );

        gl_FragColor = vec4(color, alpha);
    }
`;

export function initOasisLight(hero) {
    const container = hero.querySelector('.oasis-hero__light');

    if (!container) return;

    let renderer;

    try {
        renderer = new THREE.WebGLRenderer({
            alpha: true,
            antialias: false,
            powerPreference: 'low-power'
        });
    } catch {
        return;
    }

    renderer.setPixelRatio(
        Math.min(window.devicePixelRatio, 1)
    );

    renderer.setClearColor(0x000000, 0);

    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera(
        -1, 1, 1, -1, 0, 2
    );

    camera.position.z = 1;

    const uniforms = {
        uTime: { value: 0 },
        uResolution: { value: new THREE.Vector2() }
    };

    const material = new THREE.ShaderMaterial({
        uniforms,
        transparent: true,
        depthWrite: false,
        vertexShader: `
            varying vec2 vUv;

            void main() {
                vUv = uv;
                gl_Position = vec4(position.xy, 0.0, 1.0);
            }
        `,
        fragmentShader
    });

    const geometry = new THREE.PlaneGeometry(2, 2);

    scene.add(new THREE.Mesh(geometry, material));

    container.appendChild(renderer.domElement);

    const motion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    let visible = false;
    let running = false;
    let elapsed = 0;
    let accumulated = 0;

    function render() {
        renderer.render(scene, camera);
    }

    function tick(time, delta) {
        accumulated += Math.min(delta, 50);

        if (accumulated < 33) return;

        elapsed += accumulated / 1000;
        accumulated = 0;

        uniforms.uTime.value = elapsed;

        render();
    }

    function sync() {
        const active =
            visible && !document.hidden && !motion.matches;

        if (active === running) return;

        running = active;

        if (running) {
            gsap.ticker.add(tick);
        } else {
            gsap.ticker.remove(tick);
            accumulated = 0;
        }
    }

    function resize() {
        const width = container.clientWidth;
        const height = container.clientHeight;

        if (!width || !height) return;

        const pixelBudget = 150_000;

        const scale = Math.min(
            0.65,
            Math.sqrt(pixelBudget / (width * height))
        );

        renderer.setSize(
            Math.max(1, Math.floor(width * scale)),
            Math.max(1, Math.floor(height * scale)),
            false
        );

        uniforms.uResolution.value.set(width, height);

        render();
    }

    const resizeObserver = new ResizeObserver(resize);
    resizeObserver.observe(container);

    const observer = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        sync();
    });

    observer.observe(hero);

    document.addEventListener('visibilitychange', sync);
    motion.addEventListener('change', sync);

    resize();

    return () => {
        gsap.ticker.remove(tick);

        observer.disconnect();
        resizeObserver.disconnect();

        document.removeEventListener('visibilitychange', sync);
        motion.removeEventListener('change', sync);

        geometry.dispose();
        material.dispose();
        renderer.dispose();
        renderer.domElement.remove();
    };
}

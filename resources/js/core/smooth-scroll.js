import Lenis from 'lenis';
import gsap from 'gsap';

export function initSmoothScroll() {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const desktop = window.matchMedia(
        '(hover: hover) and (pointer: fine)'
    );

    let lenis = null;

    function tick(time) {
        lenis?.raf(time * 1000);
    }

    function destroy() {
        gsap.ticker.remove(tick);
        lenis?.destroy();
        lenis = null;
    }

    function sync() {
        if (reducedMotion.matches || !desktop.matches) {
            destroy();
            return;
        }

        if (lenis) return;

        lenis = new Lenis({
            autoRaf: false,
            lerp: 0.09,
            smoothWheel: true,
            syncTouch: false,
            wheelMultiplier: 0.9,
            prevent: node => Boolean(
                node.closest('[data-lenis-prevent], #cookie-consent, #mobile-menu')
            )
        });

        gsap.ticker.add(tick);
        syncMenu();
    }

    function syncMenu() {
        if (!lenis) return;

        const toggle = document.getElementById('mobile-menu-toggle');

        if (toggle?.getAttribute('aria-expanded') === 'true') {
            lenis.stop();
        } else {
            lenis.start();
        }
    }

    const toggle = document.getElementById('mobile-menu-toggle');

    if (toggle) {
        const observer = new MutationObserver(syncMenu);

        observer.observe(toggle, {
            attributes: true,
            attributeFilter: ['aria-expanded']
        });
    }

    reducedMotion.addEventListener('change', sync);
    desktop.addEventListener('change', sync);

    sync();
}

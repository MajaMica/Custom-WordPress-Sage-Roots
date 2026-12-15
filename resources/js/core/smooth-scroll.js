import Lenis from 'lenis';

export function initSmoothScroll() {
    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const desktop = window.matchMedia(
        '(hover: hover) and (pointer: fine)'
    );

    let lenis = null;

    function sync() {
        if (reducedMotion.matches || !desktop.matches) {
            lenis?.destroy();
            lenis = null;
            return;
        }

        if (lenis) return;

        lenis = new Lenis({
            autoRaf: true,
            lerp: 0.09,
            smoothWheel: true,
            syncTouch: false,
            wheelMultiplier: 0.9,
            prevent: node => Boolean(
                node.closest('[data-lenis-prevent], #cookie-consent, #mobile-menu')
            )
        });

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

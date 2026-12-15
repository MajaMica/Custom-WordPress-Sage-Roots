export function initOrganicBackgrounds() {
    const sections = document.querySelectorAll('[data-organic]');

    if (!sections.length) return;

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const visible = new Set();

    function sync() {
        sections.forEach(section => {
            section.classList.toggle(
                'organic-active',
                visible.has(section) &&
                !document.hidden &&
                !reducedMotion.matches
            );
        });
    }

    const observer = new IntersectionObserver(entries => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                visible.add(entry.target);
            } else {
                visible.delete(entry.target);
            }
        });

        sync();
    }, {
        threshold: 0
    });

    sections.forEach(section => {
        const layer = document.createElement('div');

        layer.className = 'organic-layer';
        layer.setAttribute('aria-hidden', 'true');

        section.prepend(layer);
        observer.observe(section);
    });

    reducedMotion.addEventListener('change', sync);
    document.addEventListener('visibilitychange', sync);
}

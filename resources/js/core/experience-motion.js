import gsap from 'gsap';

export function initExperienceMotion() {
    const section = document.querySelector('.gallery-showcase');

    if (!section) return;

    const desktop = window.matchMedia(
        '(min-width: 1024px)'
    );

    const reducedMotion = window.matchMedia(
        '(prefers-reduced-motion: reduce)'
    );

    const images = Array.from(
        section.querySelectorAll('.experience-image')
    ).map(frame => ({
        frame,
        image: frame.querySelector('img')
    })).filter(item => item.image);

    const column = section.querySelector('.experience-column--offset');

    let visible = false;
    let running = false;
    let previousScroll = null;
    let previousHeight = null;

    function render() {
        const scroll = window.scrollY;
        const height = window.innerHeight;

        if (scroll === previousScroll && height === previousHeight) {
            return;
        }

        previousScroll = scroll;
        previousHeight = height;

        const offsets = images.map(({ frame }) => {
            const rect = frame.getBoundingClientRect();
            const center = rect.top + rect.height / 2;
            const progress = gsap.utils.clamp(
                -1,
                1,
                (height / 2 - center) / (height / 2 + rect.height / 2)
            );

            return progress * 60;
        });

        const rect = section.getBoundingClientRect();

        const progress = gsap.utils.clamp(
            -1,
            1,
            (height / 2 - rect.top - rect.height / 2) /
            (height / 2 + rect.height / 2)
        );

        images.forEach(({ image }, index) => {
            image.style.setProperty(
                '--experience-image-y',
                `${offsets[index].toFixed(2)}px`
            );
        });

        column?.style.setProperty(
            '--experience-column-y',
            `${(progress * 40).toFixed(2)}px`
        );
    }

    function reset() {
        images.forEach(({ image }) => {
            image.style.removeProperty('--experience-image-y');
        });

        column?.style.removeProperty('--experience-column-y');
    }

    function sync() {
        const enabled = desktop.matches && !reducedMotion.matches;
        const active = enabled && visible && !document.hidden;

        section.classList.toggle('experience-motion-enabled', enabled);

        if (!enabled) reset();

        if (active === running) return;

        running = active;

        if (running) {
            previousScroll = null;
            previousHeight = null;

            render();
            gsap.ticker.add(render);
        } else {
            gsap.ticker.remove(render);
        }
    }

    const observer = new IntersectionObserver(([entry]) => {
        visible = entry.isIntersecting;
        sync();
    });

    observer.observe(section);

    desktop.addEventListener('change', sync);
    reducedMotion.addEventListener('change', sync);
    document.addEventListener('visibilitychange', sync);

    sync();
}

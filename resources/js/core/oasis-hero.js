import gsap from 'gsap';

export function initOasisHero() {
    const hero = document.querySelector('[data-oasis-hero]');

    if (!hero) return;

    if (window.matchMedia('(min-width: 1024px)').matches) {
        import('./oasis-light')
            .then(({ initOasisLight }) => initOasisLight(hero))
            .catch(error => {
                console.warn('Oasis lighting unavailable:', error);
            });
    }

    const media = gsap.matchMedia();

    media.add(
        '(hover: hover) and (pointer: fine) and (prefers-reduced-motion: no-preference)',
        () => {
            const layers = [
                ['.oasis-hero__photo--green', 14],
                ['.oasis-hero__photo--burgundy', 24],
                ['.oasis-hero__light', 6]
            ].flatMap(([selector, depth]) => {
                const element = hero.querySelector(selector);

                if (!element) return [];

                return [{
                    depth,
                    x: gsap.quickTo(element, 'x', {
                        duration: 1.2,
                        ease: 'power3.out'
                    }),
                    y: gsap.quickTo(element, 'y', {
                        duration: 1.2,
                        ease: 'power3.out'
                    })
                }];
            });

            let visible = false;

            function reset() {
                layers.forEach(layer => {
                    layer.x(0);
                    layer.y(0);
                });
            }

            function move(event) {
                if (!visible || document.hidden) return;

                const bounds = hero.getBoundingClientRect();

                const x = ((event.clientX - bounds.left) / bounds.width - 0.5) * 2;
                const y = ((event.clientY - bounds.top) / bounds.height - 0.5) * 2;

                layers.forEach(layer => {
                    layer.x(x * layer.depth);
                    layer.y(y * layer.depth * 0.65);
                });
            }

            const observer = new IntersectionObserver(([entry]) => {
                visible = entry.isIntersecting;

                if (!visible) reset();
            });

            observer.observe(hero);

            hero.addEventListener('pointermove', move, { passive: true });
            hero.addEventListener('pointerleave', reset);

            document.addEventListener('visibilitychange', reset);

            return () => {
                observer.disconnect();
                hero.removeEventListener('pointermove', move);
                hero.removeEventListener('pointerleave', reset);
                document.removeEventListener('visibilitychange', reset);

                layers.forEach(layer => {
                    layer.x.tween.kill();
                    layer.y.tween.kill();
                });
            };
        }
    );
}

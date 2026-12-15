export function initGalleryFilm() {
    document.querySelectorAll('[data-gallery-film]').forEach((film) => {
        const video = film.querySelector('[data-gallery-video]');
        const trigger = film.querySelector('[data-gallery-play]');
        const error = film.querySelector('[data-gallery-error]');

        if (!video || !trigger || !error || !video.dataset.src) return;

        function restorePreview() {
            video.controls = false;
            trigger.hidden = false;
        }

        trigger.addEventListener('click', async () => {
            error.hidden = true;
            trigger.hidden = true;
            video.controls = true;

            if (!video.hasAttribute('src')) {
                video.src = video.dataset.src;
            }

            try {
                await video.play();
                video.focus();
            } catch {
                restorePreview();
                error.hidden = false;
                trigger.focus();
            }
        });

        video.addEventListener('ended', () => {
            video.currentTime = 0;
            restorePreview();
        });

        video.addEventListener('error', () => {
            restorePreview();
            error.hidden = false;
            video.removeAttribute('src');
            video.load();
        });
    });
}

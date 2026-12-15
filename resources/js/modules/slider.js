// Native scroll-snap slider with previous/next, dots, keyboard arrows and a pause button.
export function initSliders(reduceMotion) {
    document.querySelectorAll('[data-slider]').forEach((root) => {
        const track = root.querySelector('[data-slider-track]');
        const slides = [...track.children];
        const dots = [...root.querySelectorAll('[data-slider-dot]')];
        const pauseBtn = root.querySelector('[data-slider-pause]');
        let index = 0;
        let timer = null;
        let playing = !reduceMotion && slides.length > 1;

        const go = (i) => {
            index = (i + slides.length) % slides.length;
            track.scrollTo({ left: slides[index].offsetLeft, behavior: reduceMotion ? 'auto' : 'smooth' });
        };

        const sync = () => {
            dots.forEach((d, i) => d.setAttribute('aria-current', i === index ? 'true' : 'false'));
            slides.forEach((s, i) => s.setAttribute('aria-hidden', i === index ? 'false' : 'true'));
        };

        const start = () => {
            stop();
            if (playing) timer = setInterval(() => go(index + 1), 6500);
        };
        function stop() { clearInterval(timer); }

        track.addEventListener('scroll', () => {
            const i = Math.round(track.scrollLeft / track.clientWidth);
            if (i !== index) { index = i; sync(); }
        }, { passive: true });

        root.querySelector('[data-slider-prev]')?.addEventListener('click', () => { go(index - 1); start(); });
        root.querySelector('[data-slider-next]')?.addEventListener('click', () => { go(index + 1); start(); });
        dots.forEach((d, i) => d.addEventListener('click', () => { go(i); start(); }));

        root.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') { go(index - 1); start(); }
            if (e.key === 'ArrowRight') { go(index + 1); start(); }
        });

        pauseBtn?.addEventListener('click', () => {
            playing = !playing;
            pauseBtn.setAttribute('aria-pressed', playing ? 'false' : 'true');
            pauseBtn.querySelector('.bi').className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
            pauseBtn.setAttribute('aria-label', playing ? 'Pause slideshow' : 'Play slideshow');
            playing ? start() : stop();
        });
        if (pauseBtn && !playing) {
            pauseBtn.querySelector('.bi').className = 'bi bi-play-fill';
            pauseBtn.setAttribute('aria-label', 'Play slideshow');
        }

        root.addEventListener('mouseenter', stop);
        root.addEventListener('mouseleave', start);
        root.addEventListener('focusin', stop);

        sync();
        start();
    });
}

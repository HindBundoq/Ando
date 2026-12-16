// A continuous, direction-aware occasion strip. No slider library needed.
export function initOccasionCarousel() {
    const carousel = document.querySelector('[data-occasion-carousel]');
    if (!carousel) return;

    const track = carousel.querySelector('[data-occasion-track]');
    const originals = Array.from(track.children);
    if (originals.length < 2) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const rtl = document.documentElement.dir === 'rtl';
    const sign = rtl ? -1 : 1;
    const speed = 28; // pixels per second

    let paused = motion.matches;
    // Keyboard users can pause/resume with Space when the strip itself has focus.
    let hovering = false;
    let interacting = false;
    let focused = false;
    let cycle = 0;
    let position = 0;
    let previousTime = 0;

    function copyCards() {
        return originals.map(card => {
            const copy = card.cloneNode(true);
            copy.setAttribute('aria-hidden', 'true');
            copy.tabIndex = -1;
            return copy;
        });
    }

    // Repeated cards on each side let the strip loop without an empty gap.
    const before = copyCards();
    const after = copyCards();
    track.prepend(...before);
    // Extra trailing copies keep even a short list moving on wide screens.
    track.append(...after, ...copyCards(), ...copyCards());

    function measure() {
        cycle = Math.abs(originals[0].getBoundingClientRect().left - after[0].getBoundingClientRect().left);
        position = cycle;
        track.scrollLeft = sign * position;
    }

    function move(time) {
        const elapsed = previousTime ? Math.min(time - previousTime, 50) / 1000 : 0;
        previousTime = time;

        if (cycle > 0) {
            if (!paused && !hovering && !interacting && !focused && !document.hidden) {
                // Negative logical movement: right-to-left in Arabic,
                // left-to-right in English.
                position -= speed * elapsed;
                while (position < cycle) position += cycle;
                while (position >= cycle * 2) position -= cycle;
                track.scrollLeft = sign * position;
            } else {
                // Keep the next animation frame aligned with manual scrolling.
                position = sign * track.scrollLeft;
            }
        }

        requestAnimationFrame(move);
    }

    track.addEventListener('keydown', event => {
        if (event.target === track && event.code === 'Space') {
            event.preventDefault();
            paused = !paused;
        }
    });
    track.addEventListener('mouseenter', () => { hovering = true; });
    track.addEventListener('mouseleave', () => { hovering = false; });
    track.addEventListener('pointerdown', () => { interacting = true; });
    window.addEventListener('pointerup', () => { interacting = false; });
    window.addEventListener('pointercancel', () => { interacting = false; });
    track.addEventListener('focusin', () => { focused = true; });
    track.addEventListener('focusout', event => {
        focused = track.contains(event.relatedTarget);
    });

    motion.addEventListener('change', event => {
        paused = event.matches;
    });
    window.addEventListener('resize', measure);

    measure();
    requestAnimationFrame(move);
}

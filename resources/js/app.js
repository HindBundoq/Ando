import * as bootstrap from 'bootstrap';
import { initOccasionSearch } from './modules/occasions';
import { initGlobalSearch } from './modules/search';
import { initReveal } from './modules/reveal';
import { initSliders } from './modules/slider';
import { initCounters } from './modules/counters';
import { initCelebrations } from './modules/celebrate';
import { initSidebar } from './modules/sidebar';
import { initToasts, initConfirmations } from './modules/feedback';

window.bootstrap = bootstrap;

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
if (!reduceMotion) document.documentElement.classList.add('js-motion');

document.addEventListener('DOMContentLoaded', () => {
    initGlobalSearch();
    initOccasionSearch();
    initOccasionCarousel();
    initAdaptiveNavbar();
    initHeroVideo();
    initReveal();
    initSliders(reduceMotion);
    initCounters(reduceMotion);
    initCelebrations(reduceMotion);
    initSidebar();
    initToasts();
    initConfirmations();
});

function initHeroVideo() {
    const video = document.querySelector('[data-hero-video]');
    const button = document.querySelector('[data-hero-video-toggle]');

    if (!video || !button) return;

    const icon = button.querySelector('i');

    function updateButton() {
        const playing = !video.paused && !video.ended;
        button.setAttribute('aria-label', playing ? button.dataset.pauseLabel : button.dataset.playLabel);
        icon.className = playing ? 'bi bi-pause-fill' : 'bi bi-play-fill';
    }

    function playVideo() {
        video.play().catch(() => updateButton());
    }

    video.addEventListener('playing', () => {
        video.classList.add('is-ready');
        updateButton();
    });
    video.addEventListener('pause', updateButton);
    video.addEventListener('error', () => {
        video.classList.remove('is-ready');
        button.classList.add('d-none');
    });

    button.addEventListener('click', () => {
        if (video.paused) playVideo();
        else video.pause();
    });

    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    motionPreference.addEventListener('change', event => {
        if (event.matches) video.pause();
    });

    updateButton();
    button.classList.remove('d-none');
    if (!motionPreference.matches) playVideo();
}

function initAdaptiveNavbar() {
    const navbar = document.querySelector('[data-hero-navbar]');
    const hero = document.querySelector('[data-nav-hero]');

    if (!navbar || !hero) return;

    function updateNavbar() {
        const nav = navbar.getBoundingClientRect();
        const background = hero.getBoundingClientRect();
        const overlapsHero = background.top <= nav.top && background.bottom > nav.bottom;
        navbar.classList.toggle('is-over-hero', overlapsHero);
    }

    window.addEventListener('scroll', updateNavbar, { passive: true });
    window.addEventListener('resize', updateNavbar);
    navbar.addEventListener('shown.bs.collapse', updateNavbar);
    navbar.addEventListener('hidden.bs.collapse', updateNavbar);
    updateNavbar();
}

/* Move one card at a time, with automatic motion and accessible manual controls. */
function initOccasionCarousel() {
    const carousel = document.querySelector('[data-occasion-carousel]');
    if (!carousel) return;

    const track = carousel.querySelector('[data-occasion-track]');
    const previous = carousel.querySelector('[data-occasion-prev]');
    const next = carousel.querySelector('[data-occasion-next]');
    const pause = carousel.querySelector('[data-occasion-pause]');
    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const rtl = document.documentElement.dir === 'rtl';
    let paused = motion.matches;
    let hovered = false;
    let focused = false;

    function step(direction) {
        const first = track.firstElementChild;
        if (!first) return;

        const gap = parseFloat(getComputedStyle(track).columnGap) || 0;
        const distance = first.getBoundingClientRect().width + gap;
        const max = Math.max(0, track.scrollWidth - track.clientWidth);
        if (max < 2) return;

        // In modern browsers RTL scrollLeft ranges from -max to zero.
        const minLeft = rtl ? -max : 0;
        const maxLeft = rtl ? 0 : max;
        const target = track.scrollLeft + direction * distance;
        const wrapped = target < minLeft - 1 || target > maxLeft + 1;

        track.scrollTo({
            left: wrapped ? (direction > 0 ? minLeft : maxLeft) : Math.max(minLeft, Math.min(maxLeft, target)),
            behavior: wrapped || motion.matches ? 'instant' : 'smooth',
        });
    }

    function updatePause() {
        pause.setAttribute('aria-label', paused ? pause.dataset.playLabel : pause.dataset.pauseLabel);
        pause.querySelector('i').className = paused ? 'bi bi-play-fill' : 'bi bi-pause-fill';
    }

    // Physical card movement: leftward in Arabic, rightward in English.
    previous.addEventListener('click', () => step(-1));
    next.addEventListener('click', () => step(1));
    pause.addEventListener('click', () => {
        paused = !paused;
        updatePause();
    });
    carousel.addEventListener('mouseenter', () => { hovered = true; });
    carousel.addEventListener('mouseleave', () => { hovered = false; });
    carousel.addEventListener('focusin', () => { focused = true; });
    carousel.addEventListener('focusout', event => {
        focused = carousel.contains(event.relatedTarget);
    });
    motion.addEventListener('change', event => {
        paused = event.matches;
        updatePause();
    });

    updatePause();
    window.setInterval(() => {
        if (!paused && !hovered && !focused && !document.hidden) {
            step(rtl ? 1 : -1);
        }
    }, 3000);
}

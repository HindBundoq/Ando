import * as bootstrap from 'bootstrap';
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

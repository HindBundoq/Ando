import * as bootstrap from 'bootstrap';
import { initOccasionSearch, initMyOccasionPicker } from './modules/occasions';
import { initOccasionCarousel } from './modules/occasion-carousel';
import { initStorefrontSnow } from './modules/storefront-snow';
import { initGiftAssistant } from './modules/gift-assistant';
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
    initStorefrontSnow();
    initGlobalSearch();
    initGiftAssistant();
    initOccasionSearch();
    initMyOccasionPicker();
    initOccasionCarousel();
    initPasswordVisibility();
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

    if (!video) return;

    const icon = button?.querySelector('i');

    function updateButton() {
        if (!button || !icon) return;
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
        button?.classList.add('d-none');
    });

    button?.addEventListener('click', () => {
        if (video.paused) playVideo();
        else video.pause();
    });

    const motionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');
    motionPreference.addEventListener('change', event => {
        if (event.matches) video.pause();
        else playVideo();
    });

    updateButton();
    button?.classList.remove('d-none');
    if (!motionPreference.matches) playVideo();
}

function initAdaptiveNavbar() {
    const navbar = document.querySelector('[data-hero-navbar]');
    const hero = document.querySelector('[data-nav-hero]');

    if (!navbar || !hero) return;

    function updateNavbar() {
        // Wait until the entire hero has scrolled out of the viewport.
        const pastHero = hero.getBoundingClientRect().bottom <= 0;

        navbar.classList.toggle('is-over-hero', !pastHero);
        navbar.classList.toggle('is-past-hero', pastHero);
    }

    window.addEventListener('scroll', updateNavbar, { passive: true });
    window.addEventListener('resize', updateNavbar);
    navbar.addEventListener('shown.bs.collapse', updateNavbar);
    navbar.addEventListener('hidden.bs.collapse', updateNavbar);
    updateNavbar();
}

function initPasswordVisibility() {
    document.querySelectorAll('[data-password-toggle]').forEach(button => {
        const input = document.getElementById(button.getAttribute('aria-controls'));
        const icon = button.querySelector('i');
        if (!input || !icon) return;

        button.hidden = false;
        button.addEventListener('click', () => {
            const showing = input.type === 'password';
            input.type = showing ? 'text' : 'password';
            icon.className = showing ? 'bi bi-eye-slash' : 'bi bi-eye';
            button.setAttribute('aria-label', showing ? button.dataset.hideLabel : button.dataset.showLabel);
        });

        input.form?.addEventListener('submit', () => {
            input.type = 'password';
            icon.className = 'bi bi-eye';
            button.setAttribute('aria-label', button.dataset.showLabel);
        });
    });
}

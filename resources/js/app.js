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
    initReveal();
    initSliders(reduceMotion);
    initCounters(reduceMotion);
    initCelebrations(reduceMotion);
    initSidebar();
    initToasts();
    initConfirmations();
});

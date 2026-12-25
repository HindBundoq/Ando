const STORAGE_KEY = 'togift.storefront.snow';

// Store a preference only for this browser. The OS reduced-motion setting always wins.
export function initStorefrontSnow() {
    const snow = document.querySelector('[data-storefront-snow]');
    const toggle = document.querySelector('[data-snow-toggle]');

    if (!snow || !toggle) return;

    const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
    let enabled = true;

    try {
        enabled = window.localStorage.getItem(STORAGE_KEY) !== 'off';
    } catch {
        // Snow remains optional even when storage is unavailable.
    }

    function render() {
        const playing = enabled && !motion.matches;
        snow.hidden = !playing || document.hidden;
        toggle.hidden = motion.matches;
        toggle.setAttribute('aria-pressed', String(playing));
    }

    toggle.addEventListener('click', () => {
        if (motion.matches) return;
        enabled = !enabled;
        try {
            window.localStorage.setItem(STORAGE_KEY, enabled ? 'on' : 'off');
        } catch {
            // Keep the preference for the current page.
        }
        render();
    });

    motion.addEventListener('change', render);
    document.addEventListener('visibilitychange', render);
    render();
}

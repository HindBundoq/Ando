// Dashboard sidebar: collapse on desktop (remembered), slide-in drawer on mobile.
const KEY = 'wishly.sidebar.collapsed';

export function initSidebar() {
    const dash = document.querySelector('[data-dash]');
    if (!dash) return;

    try {
        if (localStorage.getItem(KEY) === '1') dash.classList.add('is-collapsed');
    } catch { /* storage unavailable */ }

    dash.querySelector('[data-sidebar-collapse]')?.addEventListener('click', (e) => {
        const collapsed = dash.classList.toggle('is-collapsed');
        e.currentTarget.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
        try { localStorage.setItem(KEY, collapsed ? '1' : '0'); } catch { /* ignore */ }
    });

    dash.querySelectorAll('[data-sidebar-open]').forEach((btn) => btn.addEventListener('click', () => dash.classList.toggle('is-open')));
    dash.querySelector('[data-sidebar-backdrop]')?.addEventListener('click', () => dash.classList.remove('is-open'));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape') dash.classList.remove('is-open'); });
}

// Keep the two views in sync without reloading the product list.
document.addEventListener('DOMContentLoaded', () => {
    const input = document.getElementById('product-view');
    if (!input) return;
    const controls = document.querySelectorAll('[data-product-view]');
    const panels = document.querySelectorAll('[data-product-panel]');
    const key = 'togift.owner.productView';
    function selectView(view, remember) {
        if (!['grid', 'table'].includes(view)) return;
        input.value = view;
        panels.forEach(panel => panel.hidden = panel.dataset.productPanel !== view);
        controls.forEach(control => control.setAttribute('aria-pressed', String(control.dataset.productView === view)));
        // Preserve the view across filtering, pagination and form redirects.
        const url = new URL(window.location.href);
        url.searchParams.set('view', view);
        window.history.replaceState(null, '', url);
        document.querySelectorAll('.owner-product-pagination a, [data-product-view]').forEach(link => {
            const destination = new URL(link.href);
            destination.searchParams.set('view', link.dataset.productView || view);
            link.href = destination.href;
        });
        if (remember) {
            try { localStorage.setItem(key, view); } catch (_) {}
        }
    }
    const explicitView = new URLSearchParams(window.location.search).get('view');
    let savedView = null;
    try { savedView = localStorage.getItem(key); } catch (_) {}
    selectView(explicitView || savedView || input.value, false);
    controls.forEach(control => control.addEventListener('click', event => {
        event.preventDefault();
        selectView(control.dataset.productView, true);
    }));
});

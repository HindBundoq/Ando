// Debounced search with cancellation so older requests never overwrite new results.
export function initGlobalSearch() {
    const modal = document.getElementById('wishlySearch');
    if (!modal) return;

    const input = modal.querySelector('[data-search-input]');
    const status = modal.querySelector('[data-search-status]');
    const results = modal.querySelector('[data-search-results]');
    const filters = modal.querySelectorAll('[data-search-type]');
    const icons = { products: 'gift', stores: 'shop', people: 'person', occasions: 'calendar-heart' };

    let type = 'all';
    let timer;
    let request;

    function render(items) {
        results.replaceChildren();
        let previousType;
        for (const item of items) {
            if (item.type !== previousType) {
                const heading = document.createElement('h3');
                heading.className = 'search-group-title';
                heading.textContent = modal.getAttribute('data-search-' + item.type) || '';
                results.append(heading);
                previousType = item.type;
            }
            const link = document.createElement('a');
            link.className = 'search-result';
            link.href = item.url;

            const icon = document.createElement('i');
            icon.className = 'bi bi-' + (icons[item.type] || 'search');
            icon.setAttribute('aria-hidden', 'true');

            const text = document.createElement('span');
            const name = document.createElement('strong');
            const detail = document.createElement('small');
            name.textContent = item.name;
            detail.textContent = item.detail || '';
            text.append(name, detail);
            link.append(icon, text);
            results.append(link);
        }
    }

    async function search() {
        const query = input.value.trim();
        if (query.length < 2) return;

        const current = new AbortController();
        request = current;
        status.textContent = modal.dataset.searchLoading;

        try {
            const url = new URL(modal.dataset.searchUrl, window.location.origin);
            url.searchParams.set('q', query);
            url.searchParams.set('type', type);

            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                signal: current.signal,
            });
            if (!response.ok) throw new Error('Search failed');
            const data = await response.json();
            if (request !== current || current.signal.aborted) return;

            render(data.results);
            status.textContent = data.results.length ? '' : modal.dataset.searchEmpty;
        } catch (error) {
            if (error.name !== 'AbortError' && request === current) {
                status.textContent = modal.dataset.searchError;
            }
        }
    }

    function scheduleSearch() {
        clearTimeout(timer);
        request?.abort();
        request = null;
        results.replaceChildren();
        status.textContent = modal.dataset.searchPrompt;
        if (input.value.trim().length >= 2) {
            status.textContent = modal.dataset.searchLoading;
            timer = setTimeout(search, 300);
        }
    }

    input.addEventListener('input', scheduleSearch);
    filters.forEach(button => {
        button.addEventListener('click', () => {
            type = button.dataset.searchType;
            filters.forEach(filter => filter.setAttribute('aria-pressed', String(filter === button)));
            scheduleSearch();
        });
    });

    modal.addEventListener('shown.bs.modal', () => {
        input.focus();
        scheduleSearch();
    });
    modal.addEventListener('hidden.bs.modal', () => {
        clearTimeout(timer);
        request?.abort();
        request = null;
    });
}

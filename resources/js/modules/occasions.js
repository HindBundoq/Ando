// Match both languages, regardless of the active interface language.
function normalize(value) {
    return value.toLowerCase().normalize('NFD')
        .replace(/\p{M}/gu, '')
        .replace(/[أإآٱ]/g, 'ا')
        .replace(/ى/g, 'ي')
        .replace(/ة/g, 'ه')
        .replace(/ـ/g, '')
        .replace(/[-_]/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

export function initOccasionSearch() {
    document.querySelectorAll('[data-occasion-picker]').forEach(picker => {
        const input = picker.querySelector('[data-occasion-search]');
        const options = picker.querySelectorAll('[data-occasion-option]');
        const empty = picker.querySelector('[data-occasion-empty]');
        const select = picker.querySelector('select');

        if (!input) return;

        function filter() {
            const query = normalize(input.value);
            let count = 0;
            options.forEach(option => {
                const matches = normalize(option.dataset.searchText || option.textContent || '').includes(query);
                // Keep the selected option available when filtering an existing form.
                option.hidden = !matches && !(select && option.selected);
                if (matches) count++;
            });
            if (empty) empty.hidden = count > 0;
        }

        input.addEventListener('input', filter);
        filter();
        if (picker.tagName === 'DETAILS') {
            picker.addEventListener('toggle', () => {
                if (picker.open) input.focus();
            });
            picker.addEventListener('keydown', event => {
                if (event.key === 'Escape') {
                    picker.open = false;
                    picker.querySelector('summary').focus();
                }
            });
        }
    });
}

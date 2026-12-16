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


// A searchable dropdown for My occasions. The native select remains the form
// source of truth, and works by itself when JavaScript is disabled.
export function initMyOccasionPicker() {
    document.querySelectorAll('[data-my-occasion-picker]').forEach(picker => {
        const native = picker.querySelector('[data-native-occasion]');
        const select = native?.querySelector('select');
        const enhanced = picker.querySelector('[data-enhanced-occasion]');
        const details = picker.querySelector('[data-occasion-details]');
        const summary = details?.querySelector('summary');
        const choice = picker.querySelector('#my-occasion-choice');
        const search = picker.querySelector('[data-picker-search]');
        const list = picker.querySelector('[data-picker-options]');
        const empty = picker.querySelector('[data-picker-empty]');
        const required = picker.querySelector('[data-picker-required]');
        if (!select || !enhanced || !details || !summary || !choice || !search || !list || !empty || !required) return;

        const groups = Array.from(select.querySelectorAll('optgroup'), group => {
            const section = document.createElement('div');
            section.className = 'my-occasion-picker__group';
            const heading = document.createElement('div');
            heading.className = 'my-occasion-picker__group-title';
            heading.textContent = group.label;
            section.append(heading);

            const items = Array.from(group.querySelectorAll('option'), option => {
                const button = document.createElement('button');
                button.type = 'button';
                button.className = 'my-occasion-picker__option';
                button.textContent = option.textContent.trim();
                button.addEventListener('click', () => {
                    select.value = option.value;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    details.open = false;
                    summary.focus();
                });
                section.append(button);
                return { option, button, text: normalize(option.dataset.searchText || option.textContent) };
            });

            list.append(section);
            return { section, items };
        });

        const items = groups.flatMap(group => group.items);

        function sync() {
            choice.textContent = select.selectedOptions[0]?.textContent.trim() || '';
            items.forEach(({ option, button }) => {
                button.setAttribute('aria-pressed', String(option.selected));
                button.classList.toggle('is-selected', option.selected);
            });
            if (select.value) {
                required.hidden = true;
                summary.classList.remove('is-invalid');
                summary.removeAttribute('aria-invalid');
            }
        }

        function filter() {
            const query = normalize(search.value);
            let count = 0;
            groups.forEach(({ section, items }) => {
                let matches = 0;
                items.forEach(({ button, text }) => {
                    button.hidden = !text.includes(query);
                    if (!button.hidden) matches++;
                });
                section.hidden = matches === 0;
                count += matches;
            });
            empty.hidden = count > 0;
        }

        select.addEventListener('change', sync);
        select.addEventListener('invalid', event => {
            event.preventDefault();
            summary.classList.add('is-invalid');
            summary.setAttribute('aria-invalid', 'true');
            required.hidden = false;
            details.open = true;
            search.focus();
        });
        search.addEventListener('input', filter);
        search.addEventListener('keydown', event => {
            if (event.key !== 'ArrowDown' && event.key !== 'Enter') return;
            event.preventDefault();
            const first = items.find(({ button }) => !button.hidden)?.button;
            if (event.key === 'Enter') first?.click();
            else first?.focus();
        });
        details.addEventListener('toggle', () => {
            if (details.open) {
                search.value = '';
                filter();
                search.focus();
            }
        });
        details.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                details.open = false;
                summary.focus();
            }
        });
        document.addEventListener('pointerdown', event => {
            if (details.open && !details.contains(event.target)) details.open = false;
        });
        sync();
        filter();
        native.hidden = true;
        enhanced.hidden = false;
    });
}

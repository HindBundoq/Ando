// Local previews only; Laravel validates and saves all submitted fields.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('store-profile-form');
    if (!form) return;
    const name = document.getElementById('f-name');
    const description = document.getElementById('f-description');
    const governorate = document.getElementById('f-governorate');
    const logo = document.getElementById('f-logo');
    const documentInput = document.getElementById('f-document');
    const images = form.querySelectorAll('[data-store-logo]');
    const placeholders = form.querySelectorAll('[data-store-logo-placeholder]');
    const originalLogo = images[0].getAttribute('src');
    let objectUrl = null;
    let dirty = false;

    function preview() {
        document.getElementById('store-preview-name').textContent = name.value;
        const output = document.getElementById('store-preview-description');
        output.textContent = description.value.trim() || output.dataset.empty;
        document.getElementById('store-description-count').textContent = description.value.length;
        document.getElementById('store-preview-governorate').textContent = governorate.selectedOptions[0]?.textContent || '';
    }
    function showLogo(url) {
        images.forEach(image => {
            if (url) image.src = url;
            else image.removeAttribute('src');
            image.hidden = !url;
        });
        placeholders.forEach(item => item.hidden = !!url);
    }
    function validateFile(input) {
        const file = input.files[0];
        const isLogo = input === logo;
        const allowed = isLogo ? ['image/jpeg', 'image/png', 'image/webp'] : ['application/pdf', 'image/jpeg', 'image/png'];
        const max = (isLogo ? 2 : 5) * 1024 * 1024;
        const invalid = file && (!allowed.includes(file.type) || file.size > max);
        form.querySelector('[data-file-error="' + input.id + '"]').textContent = invalid ? form.dataset.invalidFile : '';
        if (invalid) input.value = '';
        if (isLogo) {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = input.files[0] ? URL.createObjectURL(input.files[0]) : null;
            showLogo(objectUrl || originalLogo);
        }
    }

    form.addEventListener('input', () => { dirty = true; preview(); });
    form.addEventListener('change', () => { dirty = true; preview(); });
    [logo, documentInput].forEach(input => input.addEventListener('change', () => validateFile(input)));
    form.querySelectorAll('[data-drop-zone]').forEach(zone => {
        const input = document.getElementById(zone.dataset.dropZone);
        zone.addEventListener('dragover', event => { event.preventDefault(); zone.classList.add('is-dragging'); });
        zone.addEventListener('dragleave', () => zone.classList.remove('is-dragging'));
        zone.addEventListener('drop', event => {
            event.preventDefault();
            zone.classList.remove('is-dragging');
            if (!event.dataTransfer.files.length) return;
            const transfer = new DataTransfer();
            transfer.items.add(event.dataTransfer.files[0]);
            input.files = transfer.files;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
    window.addEventListener('beforeunload', event => {
        if (!dirty) return;
        event.preventDefault();
        event.returnValue = '';
    });
    form.addEventListener('submit', () => {
        dirty = false;
        const button = document.getElementById('store-save-button');
        button.disabled = true;
        button.textContent = form.dataset.saving;
    });
    preview();
});

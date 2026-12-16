// Manual creation and local image preview. No AI requests are sent yet.
document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('owner-add-product');
    if (!form) return;
    const name = document.getElementById('f-name');
    const description = document.getElementById('f-description');
    const category = document.getElementById('f-category_id');
    const price = document.getElementById('f-price');
    const stock = document.getElementById('f-stock');
    const image = document.getElementById('f-image');
    const analyze = document.getElementById('product-analyze');
    const status = document.getElementById('product-ai-status');
    const remove = document.getElementById('product-remove-image');
    const drop = document.getElementById('product-drop');
    const currentImage = form.dataset.currentImage || null;
    let imageUrl = null;
    let dirty = false;

    function preview() {
        const title = document.getElementById('preview-product-name');
        title.textContent = name.value.trim() || title.dataset.empty;
        const cat = document.getElementById('preview-product-category');
        cat.textContent = category.value ? category.selectedOptions[0].textContent : cat.dataset.empty;
        document.getElementById('preview-product-price').textContent = price.value && Number.isFinite(Number(price.value)) ? Number(price.value).toFixed(3) : '0.000';
        const stockLabel = document.getElementById('preview-product-stock');
        stockLabel.textContent = stock.value === '' ? form.dataset.emptyStock : Number(stock.value) > 0 ? form.dataset.available + ': ' + stock.value + ' ' + form.dataset.units : form.dataset.out;
        stockLabel.classList.toggle('is-out', stock.value !== '' && Number(stock.value) <= 0);
        [name, description].forEach(field => {
            form.querySelector('[data-count-for="' + field.id + '"]').textContent = field.value.length;
        });
    }

    function previewImage() {
        const file = image.files[0];
        const invalid = file && (!['image/jpeg','image/png','image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024);
        document.getElementById('product-image-error').textContent = invalid ? form.dataset.invalid : '';
        if (invalid) image.value = '';
        if (imageUrl) URL.revokeObjectURL(imageUrl);
        imageUrl = image.files[0] ? URL.createObjectURL(image.files[0]) : null;
        const visibleImage = imageUrl || currentImage;
        form.querySelectorAll('[data-add-product-image]').forEach(img => {
            if (visibleImage) img.src = visibleImage;
            else img.removeAttribute('src');
            img.hidden = !visibleImage;
        });
        form.querySelectorAll('[data-add-product-placeholder]').forEach(el => el.hidden = !!visibleImage);
        analyze.disabled = !visibleImage;
        remove.hidden = !imageUrl;
        status.textContent = '';
    }

    // Future API integration will replace this handler and fill the existing fields.
    // No sample data is injected and no price or quantity is inferred.
    analyze.addEventListener('click', () => { status.textContent = form.dataset.aiUnavailable; });
    image.addEventListener('change', previewImage);
    remove.addEventListener('click', () => { image.value = ''; dirty = true; previewImage(); });
    drop.addEventListener('dragover', event => { event.preventDefault(); drop.classList.add('is-dragging'); });
    drop.addEventListener('dragleave', () => drop.classList.remove('is-dragging'));
    drop.addEventListener('drop', event => {
        event.preventDefault();
        drop.classList.remove('is-dragging');
        if (!event.dataTransfer.files.length) return;
        const transfer = new DataTransfer();
        transfer.items.add(event.dataTransfer.files[0]);
        image.files = transfer.files;
        image.dispatchEvent(new Event('change', { bubbles: true }));
    });
    form.addEventListener('input', () => { dirty = true; preview(); });
    form.addEventListener('change', () => { dirty = true; preview(); });
    window.addEventListener('beforeunload', event => {
        if (!dirty) return;
        event.preventDefault();
        event.returnValue = '';
    });
    form.addEventListener('submit', () => {
        dirty = false;
        const button = document.getElementById('product-publish');
        button.disabled = true;
        button.textContent = form.dataset.saving;
    });
    preview();
    previewImage();
});

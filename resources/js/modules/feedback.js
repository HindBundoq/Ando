import { Toast } from 'bootstrap';

export function initToasts() {
    document.querySelectorAll('.toast[data-autoshow]').forEach((el) => new Toast(el, { delay: 6000 }).show());
}

// Forms with data-confirm open a Bootstrap modal instead of the browser's confirm dialog.
export function initConfirmations() {
    const modalEl = document.getElementById('confirmModal');
    if (!modalEl) return;

    const modal = new window.bootstrap.Modal(modalEl);
    const text = modalEl.querySelector('[data-confirm-text]');
    const okBtn = modalEl.querySelector('[data-confirm-ok]');
    let pending = null;

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (!form.matches('form[data-confirm]') || form.dataset.confirmed) return;
        e.preventDefault();
        pending = form;
        text.textContent = form.dataset.confirm;
        modal.show();
    });

    okBtn.addEventListener('click', () => {
        if (!pending) return;
        pending.dataset.confirmed = '1';
        modal.hide();
        pending.requestSubmit ? pending.requestSubmit() : pending.submit();
    });
}

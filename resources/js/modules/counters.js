// Counts numbers up from zero when they first appear. Final values are already in the HTML.
export function initCounters(reduceMotion) {
    if (reduceMotion || !('IntersectionObserver' in window)) return;

    const observer = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            observer.unobserve(entry.target);
            animate(entry.target);
        });
    });

    document.querySelectorAll('[data-count]').forEach((el) => observer.observe(el));
}

function animate(el) {
    const target = parseFloat(el.dataset.count);
    const decimals = parseInt(el.dataset.decimals || '0', 10);
    if (Number.isNaN(target)) return;

    const format = (v) => v.toLocaleString('en-US', { minimumFractionDigits: decimals, maximumFractionDigits: decimals });
    const duration = 1100;
    const started = performance.now();

    const step = (now) => {
        const t = Math.min(1, (now - started) / duration);
        const eased = 1 - Math.pow(1 - t, 3);
        el.textContent = format(target * eased);
        if (t < 1) requestAnimationFrame(step);
        else el.textContent = format(target);
    };
    requestAnimationFrame(step);
}

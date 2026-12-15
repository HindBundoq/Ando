// A short burst of ribbons and hearts when a gift is sent or a wish is fulfilled.
const COLORS = ['#a8324a', '#d9667e', '#e7a2af', '#f3c98b', '#ffffff'];

export function initCelebrations(reduceMotion) {
    if (reduceMotion) return;
    document.querySelectorAll('[data-celebrate]').forEach(() => burst());
}

export function burst() {
    const canvas = document.createElement('canvas');
    canvas.className = 'celebrate-canvas';
    canvas.setAttribute('aria-hidden', 'true');
    document.body.appendChild(canvas);

    const ctx = canvas.getContext('2d');
    const dpr = window.devicePixelRatio || 1;
    canvas.width = innerWidth * dpr;
    canvas.height = innerHeight * dpr;
    ctx.scale(dpr, dpr);

    const pieces = Array.from({ length: 140 }, () => ({
        x: innerWidth / 2 + (Math.random() - .5) * 120,
        y: innerHeight * .35,
        vx: (Math.random() - .5) * 14,
        vy: -Math.random() * 13 - 4,
        size: Math.random() * 7 + 5,
        rot: Math.random() * Math.PI,
        spin: (Math.random() - .5) * .3,
        color: COLORS[Math.floor(Math.random() * COLORS.length)],
        heart: Math.random() < .25,
    }));

    let frame = 0;
    const draw = () => {
        ctx.clearRect(0, 0, innerWidth, innerHeight);
        pieces.forEach((p) => {
            p.vy += .32;
            p.vx *= .99;
            p.x += p.vx;
            p.y += p.vy;
            p.rot += p.spin;
            ctx.save();
            ctx.translate(p.x, p.y);
            ctx.rotate(p.rot);
            ctx.fillStyle = p.color;
            if (p.heart) {
                ctx.font = `${p.size * 2}px sans-serif`;
                ctx.fillText('♥', 0, 0);
            } else {
                ctx.fillRect(-p.size / 2, -p.size / 4, p.size, p.size / 2);
            }
            ctx.restore();
        });
        if (++frame < 170) requestAnimationFrame(draw);
        else canvas.remove();
    };
    requestAnimationFrame(draw);
}

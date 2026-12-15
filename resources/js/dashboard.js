import {
    Chart, LineController, BarController, DoughnutController, LineElement, BarElement, ArcElement, PointElement,
    CategoryScale, LinearScale, Tooltip, Legend, Filler,
} from 'chart.js';

Chart.register(LineController, BarController, DoughnutController, LineElement, BarElement, ArcElement, PointElement,
    CategoryScale, LinearScale, Tooltip, Legend, Filler);

const css = getComputedStyle(document.documentElement);
const cherry = css.getPropertyValue('--wl-cherry').trim() || '#a8324a';
const rose = css.getPropertyValue('--wl-cherry-soft').trim() || '#e7a2af';
const plum = css.getPropertyValue('--wl-plum').trim() || '#4a2433';
const muted = css.getPropertyValue('--wl-ink-muted').trim() || '#6b6165';
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

Chart.defaults.font.family = 'Inter, system-ui, sans-serif';
Chart.defaults.color = muted;
Chart.defaults.animation = reduceMotion ? false : { duration: 900, easing: 'easeOutQuart' };
Chart.defaults.plugins.tooltip.backgroundColor = plum;
Chart.defaults.plugins.tooltip.padding = 10;
Chart.defaults.plugins.tooltip.cornerRadius = 8;

const PALETTE = [cherry, rose, plum, '#d99a6c', '#8c6a7a', '#c96a82'];

// Each <canvas data-chart="type"> reads its data from the JSON in data-chart-data.
document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const type = canvas.dataset.chart;
    const data = JSON.parse(canvas.dataset.chartData);
    const unit = canvas.dataset.unit || '';

    const datasets = data.datasets.map((ds, i) => {
        const color = ds.color || PALETTE[i % PALETTE.length];
        if (type === 'doughnut') return { ...ds, backgroundColor: PALETTE, borderWidth: 0 };
        if (type === 'line') {
            const gradient = canvas.getContext('2d').createLinearGradient(0, 0, 0, canvas.parentElement.clientHeight);
            gradient.addColorStop(0, color + '33');
            gradient.addColorStop(1, color + '00');
            return { ...ds, borderColor: color, backgroundColor: gradient, fill: i === 0, tension: .35, pointRadius: 0, pointHoverRadius: 5, borderWidth: 2.5 };
        }
        return { ...ds, backgroundColor: color, borderRadius: 6, maxBarThickness: 36 };
    });

    new Chart(canvas, {
        type,
        data: { labels: data.labels, datasets },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                legend: { display: datasets.length > 1 || type === 'doughnut', position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                tooltip: { callbacks: { label: (ctx) => ` ${ctx.dataset.label || ctx.label}: ${(ctx.parsed.y ?? ctx.parsed).toLocaleString('en-US')}${unit ? ' ' + unit : ''}` } },
            },
            scales: type === 'doughnut' ? {} : {
                x: { grid: { display: false }, ticks: { maxRotation: 0, autoSkip: true, maxTicksLimit: 8 } },
                y: { beginAtZero: true, grid: { color: '#f0e8ea' }, ticks: { precision: 0 } },
            },
            cutout: type === 'doughnut' ? '68%' : undefined,
        },
    });
});

import './bootstrap';
import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

window.Alpine = Alpine;
window.Chart = Chart;

// Dark mode toggle persistence
const root = document.documentElement;
const saved = localStorage.getItem('theme');
if (saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
    root.classList.add('dark');
}
window.toggleDark = () => {
    root.classList.toggle('dark');
    localStorage.setItem('theme', root.classList.contains('dark') ? 'dark' : 'light');
};

// Animated counters
Alpine.directive('counter', (el, { expression }, { evaluate }) => {
    const target = parseFloat(evaluate(expression));
    let current  = 0;
    const step   = target / 60;
    const tick = () => {
        current += step;
        if (current >= target) { el.textContent = formatNumber(target); return; }
        el.textContent = formatNumber(Math.round(current));
        requestAnimationFrame(tick);
    };
    tick();
});

function formatNumber(n) {
    return new Intl.NumberFormat('en-IN').format(n);
}

// Toast helper
window.toast = (msg, type = 'info') => {
    const colors = { success:'bg-emerald-500', error:'bg-red-500', info:'bg-blue-500', warning:'bg-amber-500' };
    const el = document.createElement('div');
    el.className = `fixed top-6 right-6 z-50 ${colors[type]} text-white px-5 py-3 rounded-xl shadow-glow animate-slide-up`;
    el.textContent = msg;
    document.body.appendChild(el);
    setTimeout(() => { el.style.opacity = '0'; el.style.transform = 'translateY(-10px)'; el.style.transition = 'all 0.3s'; }, 2700);
    setTimeout(() => el.remove(), 3000);
};

Alpine.start();

import Alpine from 'alpinejs';
import Chart from 'chart.js/auto';

const noMotion = () => document.documentElement.classList.contains('no-motion');
const rp = (v) => 'Rp ' + Math.round(v).toLocaleString('id-ID');
const short = (v) => (v >= 1e6 ? (v / 1e6).toFixed(1).replace('.0', '') + ' jt' : v >= 1e3 ? Math.round(v / 1e3) + ' rb' : v);

// Input nominal: tampil "25.000", kirim angka murni lewat hidden input
Alpine.data('money', (initial = '') => ({
    raw: String(initial ?? '').replace(/\D/g, ''),
    get shown() { return this.raw ? Number(this.raw).toLocaleString('id-ID') : ''; },
    set shown(val) { this.raw = String(val).replace(/\D/g, ''); },
}));

// Angka naik dari nol
Alpine.data('countUp', (target = 0, { prefix = '', duration = 900 } = {}) => ({
    value: 0,
    get shown() { return prefix + Math.round(this.value).toLocaleString('id-ID'); },
    init() {
        if (noMotion()) { this.value = target; return; }
        const start = performance.now();
        const tick = (now) => {
            const t = Math.min((now - start) / duration, 1);
            this.value = target * (1 - Math.pow(1 - t, 4));
            if (t < 1) requestAnimationFrame(tick); else this.value = target;
        };
        requestAnimationFrame(tick);
    },
}));

// Grafik pendapatan vs pengeluaran
Alpine.data('moneyChart', (labels, income, expense) => ({
    init() {
        this.$nextTick(() => {
            const ctx = this.$refs.canvas.getContext('2d');
            const fill = ctx.createLinearGradient(0, 0, 0, 300);
            fill.addColorStop(0, 'rgba(255,95,31,.32)');
            fill.addColorStop(1, 'rgba(255,95,31,0)');
            const dot = labels.length <= 2 ? 5 : 0;

            new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
                    datasets: [
                        { label: 'Pendapatan', data: income, borderColor: '#ff5f1f', backgroundColor: fill, fill: true, tension: 0.4, borderWidth: 2.5, pointRadius: dot, pointHoverRadius: 6, pointBackgroundColor: '#fff' },
                        { label: 'Pengeluaran', data: expense, borderColor: '#ff5c93', tension: 0.4, borderWidth: 2, pointRadius: dot, pointHoverRadius: 6, pointBackgroundColor: '#fff' },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    interaction: { mode: 'index', intersect: false },
                    animation: { duration: noMotion() ? 0 : 1100, easing: 'easeOutQuart' },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#1c1c1c', borderColor: 'rgba(255,255,255,.08)', borderWidth: 1,
                            padding: 12, cornerRadius: 12, titleColor: '#fff', bodyColor: '#d4d4d4',
                            callbacks: { label: (c) => ` ${c.dataset.label}: ${rp(c.parsed.y)}` },
                        },
                    },
                    scales: {
                        x: { grid: { display: false }, ticks: { color: '#737373', maxTicksLimit: 7 } },
                        y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,.05)' }, border: { display: false }, ticks: { color: '#737373', callback: short } },
                    },
                },
            });
        });
    },
}));

// Modal konfirmasi hapus (satu untuk seluruh halaman)
Alpine.data('confirmDelete', () => ({
    open: false, action: '', label: '',
    ask(d) { this.action = d.action; this.label = d.label; this.open = true; },
}));

// Halaman memudar halus saat pindah menu
document.addEventListener('click', (e) => {
    const a = e.target.closest('a[href]');
    if (!a || a.target === '_blank' || a.hasAttribute('download') || e.metaKey || e.ctrlKey || e.shiftKey || noMotion()) return;
    const url = new URL(a.href, location.href);
    if (url.origin !== location.origin || (url.pathname === location.pathname && url.search === location.search)) return;
    e.preventDefault();
    document.body.classList.add('leaving');
    setTimeout(() => (location.href = a.href), 220);
});
window.addEventListener('pageshow', (e) => { if (e.persisted) document.body.classList.remove('leaving'); });

window.Alpine = Alpine;
Alpine.start();

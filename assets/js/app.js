const ARM = {
    baseUrl: document.querySelector('meta[name="base-url"]')?.content || '',
    csrf: document.querySelector('meta[name="csrf-token"]')?.content || '',

    async fetch(url, options = {}) {
        const headers = {
            'X-Requested-With': 'XMLHttpRequest',
            'X-CSRF-Token': this.csrf,
            ...(options.headers || {}),
        };
        if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
            options.body = JSON.stringify(options.body);
        }
        this.showLoader();
        try {
            const res = await fetch(url, { ...options, headers });
            return await res.json();
        } finally {
            this.hideLoader();
        }
    },

    showLoader() {
        const el = document.getElementById('loader');
        if (el) { el.classList.remove('hidden'); el.classList.add('flex'); }
    },
    hideLoader() {
        const el = document.getElementById('loader');
        if (el) { el.classList.add('hidden'); el.classList.remove('flex'); }
    },

    toast(message, type = 'info') {
        const container = document.getElementById('toast-container');
        if (!container) return;
        const colors = {
            success: 'border-emerald-500/30 bg-emerald-500/10 text-emerald-400',
            error: 'border-red-500/30 bg-red-500/10 text-red-400',
            info: 'border-blue-500/30 bg-blue-500/10 text-blue-400',
        };
        const el = document.createElement('div');
        el.className = `px-4 py-3 rounded-xl border text-sm animate-slide-up ${colors[type] || colors.info}`;
        el.textContent = message;
        container.appendChild(el);
        setTimeout(() => el.remove(), 4000);
    },

    initSidebar() {
        const toggle = document.getElementById('menu-toggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        if (!toggle || !sidebar) return;
        const open = () => { sidebar.classList.remove('-translate-x-full'); overlay?.classList.remove('hidden'); };
        const close = () => { sidebar.classList.add('-translate-x-full'); overlay?.classList.add('hidden'); };
        toggle.addEventListener('click', open);
        overlay?.addEventListener('click', close);
    },

    initModals() {
        document.querySelectorAll('[data-modal]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.getAttribute('data-modal');
                const modal = document.getElementById(id);
                if (modal) modal.classList.remove('hidden');
            });
        });
        document.querySelectorAll('[data-modal-close]').forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const id = btn.getAttribute('data-modal-close');
                const modal = document.getElementById(id);
                if (modal) modal.classList.add('hidden');
            });
        });
        document.querySelectorAll('.modal-overlay').forEach(overlay => {
            overlay.addEventListener('click', (e) => {
                if (e.target === overlay) overlay.classList.add('hidden');
            });
        });
    },

    initSearch(inputId, tableId) {
        const input = document.getElementById(inputId);
        const table = document.getElementById(tableId);
        if (!input || !table) return;
        input.addEventListener('input', () => {
            const q = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach(row => {
                row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
            });
        });
    },

    formatMoney(n) {
        return '$' + parseFloat(n).toFixed(2);
    },

    chartDefaults() {
        if (typeof Chart !== 'undefined') {
            Chart.defaults.color = '#9ca3af';
            Chart.defaults.borderColor = '#242428';
        }
        return {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { labels: { color: '#9ca3af', boxWidth: 12 } } },
        };
    },

    createChart(canvasId, config) {
        const canvas = document.getElementById(canvasId);
        if (!canvas || typeof Chart === 'undefined') return null;
        const wrap = canvas.closest('.chart-wrap');
        if (wrap) {
            wrap.style.height = '240px';
            wrap.style.maxHeight = '240px';
        }
        if (canvas._chartInstance) {
            canvas._chartInstance.destroy();
        }
        const instance = new Chart(canvas, {
            ...config,
            options: { ...this.chartDefaults(), ...(config.options || {}) },
        });
        canvas._chartInstance = instance;
        return instance;
    },
};

document.addEventListener('DOMContentLoaded', () => {
    ARM.initSidebar();
    ARM.initModals();
    document.querySelectorAll('.flash-msg').forEach((el, i) => {
        setTimeout(() => el.remove(), 5000 + i * 500);
    });
});

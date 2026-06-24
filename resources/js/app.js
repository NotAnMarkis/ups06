import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('phoneField', (initial) => ({
    value: '',
    init() {
        this.value = this.format(initial || '');
    },
    format(v) {
        let digits = String(v || '').replace(/[^0-9]/g, '');
        if (digits.startsWith('8')) digits = digits.slice(1);
        if (digits.startsWith('7')) digits = digits.slice(1);
        digits = digits.slice(0, 10);
        return digits.length ? '+7' + digits : '';
    },
    normalize() {
        this.value = this.format(this.value);
        if (this.value === '') this.value = '+7';
    },
    ensurePrefix() {
        if (!this.value) this.value = '+7';
    },
    blurClean() {
        if (this.value === '+7' || this.value === '+') this.value = '';
    },
}));

Alpine.data('orderStatus', (cfg) => ({
    url: cfg.url,
    current: cfg.current,
    terminal: !!cfg.terminal,
    checking: false,
    init() {
        if (!this.terminal) {
            setInterval(() => this.poll(), 10000);
        }
    },
    async poll() {
        if (this.checking) return;
        this.checking = true;
        try {
            const res = await fetch(this.url, { headers: { 'Accept': 'application/json' } });
            if (res.ok) {
                const data = await res.json();
                if (data.status && data.status !== this.current) {
                    window.location.reload();
                    return;
                }
            }
        } catch (e) {}
        this.checking = false;
    },
}));

Alpine.start();

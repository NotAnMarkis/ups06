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

Alpine.data('categoryForm', (data) => ({
    all: (data && data.all) || [],
    rows: ((data && data.rows) || []).map((r) => ({
        identifier: r.identifier || '',
        existingID: r.existingID || '',
        name: r.name || '',
        type: r.type || '',
        list: r.list || '',
        locked: !!r.existingID,
    })),
    addRow() {
        this.rows.push({ identifier: '', existingID: '', name: '', type: '', list: '', locked: false });
    },
    removeRow(i) {
        this.rows.splice(i, 1);
    },
    onIdentifier(row) {
        const key = (row.identifier || '').trim().toLowerCase();
        const match = this.all.find((a) => (a.identifier || '').toLowerCase() === key);
        if (match) {
            row.existingID = match.id;
            row.name = match.name;
            row.type = match.baseType;
            row.list = match.list || '';
            row.locked = true;
        } else {
            row.existingID = '';
            row.locked = false;
            if (!row.name) { row.name = row.identifier; }
        }
    },
}));

Alpine.data('goodForm', (data) => ({
    category: String((data && data.category) || ''),
    map: (data && data.map) || {},
    values: (data && data.values) || {},
    attrs() {
        return this.map[this.category] || [];
    },
}));

Alpine.start();

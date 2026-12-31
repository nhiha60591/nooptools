/**
 * Public site entry: Alpine components for the tool workspace, home page search and the Cmd/Ctrl + K tool palette.
 *
 * Each tool lives in ./tools/{slug}.js and is loaded on demand, so every tool
 * page only downloads its own code. A tool module exports:
 *
 *   transform(input, options, context) -> string | { output, preview } | Promise of either
 *   extension(options) -> file extension for downloads (optional)
 *   renderPreview(element, preview) -> draws the preview into [data-tool-preview] (optional)
 *   downloadBlob(output, options) -> { blob, extension } to download instead of the output text (optional)
 *   refreshEvery -> milliseconds between automatic re-runs while there is input, for time-based output (optional)
 */
const toolModules = import.meta.glob('./tools/*.js');

const DEBOUNCE_MS = 150;

/** Mode pairs that Swap flips between. */
const OPPOSITE_MODES = {
    encode: 'decode',
    decode: 'encode',
    encrypt: 'decrypt',
    decrypt: 'encrypt',
    rem_to_px: 'px_to_rem',
    px_to_rem: 'rem_to_px',
    to_jsonl: 'to_json',
    to_json: 'to_jsonl',
    in_to_px: 'px_to_in',
    px_to_in: 'in_to_px',
};

/**
 * @param {Record<string, string>} labels
 * @returns {(key: string, replacements?: Record<string, string|number>) => string}
 */
function translator(labels) {
    return (key, replacements = {}) => {
        let text = labels[key] ?? key;

        for (const [name, value] of Object.entries(replacements)) {
            text = text.replaceAll(`:${name}`, String(value));
        }

        return text;
    };
}

function toolWorkspace(config) {
    return {
        input: '',
        fileName: '',
        output: '',
        error: '',
        preview: null,
        copied: false,
        loading: true,
        /** True while a slow transform (e.g. a server upload) is still running. */
        working: false,
        options: { ...config.options },
        module: null,
        runId: 0,
        timer: null,

        async init() {
            const load = toolModules[`./tools/${config.slug}.js`];

            if (!load) {
                this.error = `Missing tool module: ${config.slug}`;
                this.loading = false;

                return;
            }

            this.module = await load();
            this.loading = false;

            this.$watch('input', () => this.schedule());
            this.$watch('options', () => this.schedule());

            if (!config.hasInput) {
                this.run();
            }

            if (this.module.refreshEvery) {
                setInterval(() => {
                    if (this.input.trim() !== '' && !document.hidden) {
                        this.run();
                    }
                }, this.module.refreshEvery);
            }
        },

        schedule() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.run(), DEBOUNCE_MS);
        },

        async run() {
            if (!this.module) {
                return;
            }

            const runId = ++this.runId;

            if (config.hasInput && this.input.trim() === '') {
                this.working = false;
                this.output = '';
                this.error = '';
                this.preview = null;
                this.renderPreview();

                return;
            }

            this.working = true;

            try {
                const context = { locale: config.locale, t: translator(config.labels) };
                const result = await this.module.transform(this.input, { ...this.options }, context);

                if (runId !== this.runId) {
                    return;
                }

                this.working = false;

                this.output = typeof result === 'string' ? result : result.output;
                this.preview = typeof result === 'string' ? null : (result.preview ?? null);
                this.error = '';
                this.renderPreview();
            } catch (exception) {
                if (runId !== this.runId) {
                    return;
                }

                this.working = false;
                this.output = '';
                this.preview = null;
                this.error = exception instanceof Error ? exception.message : String(exception);
                this.renderPreview();
            }
        },

        /** Let a tool module draw its own preview, e.g. the JSON tree, outside Alpine's reactivity. */
        renderPreview() {
            const element = this.$el.querySelector('[data-tool-preview]');

            if (element && this.module?.renderPreview) {
                this.module.renderPreview(element, window.Alpine.raw(this.preview));
            }
        },

        loadSample() {
            this.input = config.sample ?? '';
        },

        /** Read a local file into the input. The file never leaves the browser. */
        async openFile(event) {
            const file = event.target.files?.[0] ?? event.dataTransfer?.files?.[0];

            if (!file) {
                return;
            }

            if (config.inputType === 'image') {
                this.fileName = file.name;
                this.input = await readAsDataUrl(file);
            } else {
                this.input = await file.text();
            }

            if (event.target.value !== undefined) {
                event.target.value = '';
            }
        },

        /** Read an image picked for an option (e.g. a QR code logo) into the option as a data URL. */
        async readOptionImage(key, event) {
            const file = event.target.files?.[0];

            if (file) {
                this.options[key] = await readAsDataUrl(file);
            }

            event.target.value = '';
        },

        clear() {
            this.input = '';
            this.fileName = '';
            this.$refs.input?.focus();
        },

        swap() {
            const previousOutput = this.output;

            if ('from' in this.options && 'to' in this.options) {
                [this.options.from, this.options.to] = [this.options.to, this.options.from];
            }

            if (this.options.mode in OPPOSITE_MODES) {
                this.options.mode = OPPOSITE_MODES[this.options.mode];
            }

            this.input = previousOutput;
        },

        async copy() {
            if (this.output === '') {
                return;
            }

            await navigator.clipboard.writeText(this.output);
            this.copied = true;
            setTimeout(() => (this.copied = false), 1500);
        },

        download() {
            if (this.output === '') {
                return;
            }

            const custom = this.module?.downloadBlob?.(this.output, { ...this.options });
            const extension = custom?.extension ?? this.module?.extension?.(this.options) ?? 'txt';
            const url = URL.createObjectURL(custom?.blob ?? new Blob([this.output], { type: 'text/plain;charset=utf-8' }));
            const link = Object.assign(document.createElement('a'), {
                href: url,
                download: `${config.slug}.${extension}`,
            });

            link.click();
            URL.revokeObjectURL(url);
        },
    };
}

/**
 * Crop stage of an image tool, inside its workspace: drags and resizes the crop
 * box kept in the workspace's options. The geometry is in the tool's module.
 */
function toolCropper() {
    return {
        /** Natural size of the picked image. */
        image: { width: 0, height: 0 },
        held: null,

        init() {
            this.$watch('options.aspect', () => this.center());
        },

        get ratio() {
            return this.module?.RATIOS[this.options.aspect];
        },

        get box() {
            return this.module.cropBox(this.options, this.image);
        },

        set box({ x, y, width, height }) {
            this.options.crop_x = Math.round(x);
            this.options.crop_y = Math.round(y);
            this.options.width = Math.max(1, Math.round(width));
            this.options.height = Math.max(1, Math.round(height));
        },

        imageLoaded() {
            this.image = { width: this.$refs.picture.naturalWidth, height: this.$refs.picture.naturalHeight };
            this.center();
        },

        center() {
            if (this.image.width > 0) {
                this.box = this.module.centeredBox(this.image, this.ratio);
            }
        },

        boxStyle() {
            if (!this.image.width) {
                return {};
            }

            const { x, y, width, height } = this.box;
            const percent = (value, total) => `${(value / total) * 100}%`;

            return {
                left: percent(x, this.image.width),
                top: percent(y, this.image.height),
                width: percent(width, this.image.width),
                height: percent(height, this.image.height),
            };
        },

        /** @param {string} part  "move" or a corner. */
        grab(event, part) {
            event.target.setPointerCapture(event.pointerId);
            this.held = { part, x: event.clientX, y: event.clientY, box: this.box, scale: this.image.width / this.$refs.picture.clientWidth };
        },

        drag(event) {
            if (!this.held) {
                return;
            }

            const { part, x, y, box, scale } = this.held;
            const dx = (event.clientX - x) * scale;
            const dy = (event.clientY - y) * scale;

            this.box = part === 'move' ? this.module.moveBox(box, dx, dy, this.image) : this.module.resizeBox(box, part, dx, dy, this.image, this.ratio);
        },

        drop() {
            this.held = null;
        },

        /** Arrow keys move the box by 1 pixel, or 10 with Shift. */
        nudge(event) {
            const [dx, dy] = { ArrowLeft: [-1, 0], ArrowRight: [1, 0], ArrowUp: [0, -1], ArrowDown: [0, 1] }[event.key] ?? [0, 0];

            if (dx === 0 && dy === 0) {
                return;
            }

            event.preventDefault();

            const step = event.shiftKey ? 10 : 1;

            this.box = this.module.moveBox(this.box, dx * step, dy * step, this.image);
        },
    };
}

/** Field defaults with "today" and "now" replaced by the visitor's local date and time. */
function resolveDefaults(fields) {
    const now = new Date();
    const today = [now.getFullYear(), String(now.getMonth() + 1).padStart(2, '0'), String(now.getDate()).padStart(2, '0')].join('-');
    const time = [now.getHours(), now.getMinutes()].map((part) => String(part).padStart(2, '0')).join(':');
    const current = { today, now: time };

    return Object.fromEntries(Object.entries(fields).map(([key, value]) => [key, current[value] ?? value]));
}

/**
 * Calculator layout: number fields and settings in, a structured result out.
 * The module exports calculate(values, options, context) -> { summary, split?, rows, note? }.
 */
function toolCalculator(config) {
    return {
        values: resolveDefaults(config.fields),
        options: { ...config.options },
        result: null,
        error: '',
        copied: false,
        loading: true,
        module: null,

        async init() {
            const load = toolModules[`./tools/${config.slug}.js`];

            if (!load) {
                this.error = `Missing tool module: ${config.slug}`;
                this.loading = false;

                return;
            }

            this.module = await load();
            this.loading = false;

            this.$watch('values', () => this.run());
            this.$watch('options', () => this.run());
            this.run();
        },

        run() {
            try {
                const context = { locale: config.locale, t: translator(config.labels) };

                this.result = this.module.calculate({ ...this.values }, { ...this.options }, context);
                this.error = '';
            } catch (exception) {
                this.result = null;
                this.error = exception instanceof Error ? exception.message : String(exception);
            }
        },

        reset() {
            this.values = resolveDefaults(config.fields);
            this.options = { ...config.options };
        },

        percent(share) {
            return new Intl.NumberFormat(config.locale, { style: 'percent', maximumFractionDigits: 1 }).format(share / 100);
        },

        /** The result as plain text: summary figures, then the breakdown. */
        asText() {
            if (!this.result) {
                return '';
            }

            const lines = [
                ...this.result.summary.map((item) => `${item.label}: ${item.value}${item.detail ? ` (${item.detail})` : ''}`),
                '',
                ...this.result.rows.map((row) => `${row.label}: ${row.value}`),
            ];

            return [...lines, ...(this.result.note ? ['', this.result.note] : [])].join('\n');
        },

        async copy() {
            const text = this.asText();

            if (text === '') {
                return;
            }

            await navigator.clipboard.writeText(text);
            this.copied = true;
            setTimeout(() => (this.copied = false), 1500);
        },
    };
}

/**
 * Currency converter layout: an amount and two currencies in, the converted
 * amount, unit rates, a table of common amounts and other currencies out.
 * The module exports the rate helpers. The choice is mirrored in the query
 * string (?amount=100&from=USD&to=EUR) so a conversion can be shared.
 */
function toolCurrency(config) {
    const query = new URLSearchParams(window.location.search);
    const offered = (code) => (code && code.toUpperCase() in config.names ? code.toUpperCase() : null);

    return {
        amountText: query.get('amount') ?? String(config.amount),
        from: offered(query.get('from')) ?? config.from,
        to: offered(query.get('to')) ?? config.to,
        rates: null,
        updatedAt: null,
        error: '',
        copied: false,
        loading: true,
        module: null,

        async init() {
            const t = translator(config.labels);

            try {
                this.module = await toolModules[`./tools/${config.slug}.js`]();
                const table = await this.module.loadRates(t);

                this.rates = table.rates;
                this.updatedAt = table.updated_at;
            } catch (exception) {
                this.error = exception instanceof Error ? exception.message : String(exception);
            }

            this.loading = false;
            this.$watch('amountText', () => this.remember());
            this.$watch('from', () => this.remember());
            this.$watch('to', () => this.remember());
        },

        get ready() {
            return this.rates !== null && this.from in this.rates && this.to in this.rates;
        },

        get amount() {
            return this.module ? this.module.parseAmount(this.amountText) : NaN;
        },

        get isValidAmount() {
            return Number.isFinite(this.amount);
        },

        get result() {
            return this.ready && this.isValidAmount ? this.convert(this.amount, this.from, this.to) : null;
        },

        get table() {
            if (!this.ready) {
                return [];
            }

            return this.module.commonAmounts(this.rates, this.from).map((value) => ({ value, converted: this.convert(value, this.from, this.to) }));
        },

        get reverseTable() {
            if (!this.ready) {
                return [];
            }

            return this.module.commonAmounts(this.rates, this.to).map((value) => ({ value, converted: this.convert(value, this.to, this.from) }));
        },

        get others() {
            if (!this.ready || !this.isValidAmount) {
                return [];
            }

            return this.module.POPULAR.filter((code) => code !== this.from && code in this.rates).map((code) => ({
                code,
                value: this.convert(this.amount, this.from, code),
            }));
        },

        convert(value, from, to) {
            return this.module.convert(this.rates, value, from, to);
        },

        money(value, code) {
            return this.module ? this.module.formatNumber(value, code, config.locale) : '';
        },

        rate(from, to) {
            return this.ready ? `1 ${from} = ${this.module.formatRate(this.convert(1, from, to), config.locale)} ${to}` : '';
        },

        name(code) {
            return config.names[code] ?? code;
        },

        flag(code) {
            return this.module ? this.module.flag(code) : '';
        },

        get updatedText() {
            if (!this.updatedAt) {
                return '';
            }

            const date = new Intl.DateTimeFormat(config.locale, { dateStyle: 'medium', timeStyle: 'short' }).format(new Date(this.updatedAt * 1000));

            return translator(config.labels)('rate_updated', { date });
        },

        swap() {
            [this.from, this.to] = [this.to, this.from];
        },

        remember() {
            const url = new URL(window.location.href);

            url.searchParams.set('amount', this.amountText);
            url.searchParams.set('from', this.from);
            url.searchParams.set('to', this.to);
            window.history.replaceState(window.history.state, '', url);
        },

        async copy() {
            if (this.result === null) {
                return;
            }

            await navigator.clipboard.writeText(`${this.money(this.amount, this.from)} ${this.from} = ${this.money(this.result, this.to)} ${this.to}`);
            this.copied = true;
            setTimeout(() => (this.copied = false), 1500);
        },
    };
}

/**
 * Music and widget layouts: the module exports createTool({ options, t, locale }), whose
 * result is the state and actions that tools/partials/{layout}/{slug} uses as "tool".
 * optionsChanged() on it is called when an option changes (optional).
 */
function toolOwnView(config) {
    return {
        options: { ...config.options },
        tool: null,
        error: '',

        async init() {
            try {
                const module = await toolModules[`./tools/${config.slug}.js`]();

                this.tool = module.createTool({ options: this.options, t: translator(config.labels), locale: config.locale });
                this.$watch('options', () => this.tool.optionsChanged?.());
            } catch (exception) {
                this.error = exception instanceof Error ? exception.message : String(exception);
            }
        },
    };
}

/**
 * @param {File} file
 * @returns {Promise<string>}
 */
function readAsDataUrl(file) {
    return new Promise((resolve, reject) => {
        const reader = new FileReader();

        reader.onload = () => resolve(String(reader.result));
        reader.onerror = () => reject(reader.error);
        reader.readAsDataURL(file);
    });
}

function toolSearch() {
    return {
        query: '',

        matches(name) {
            return name.toLocaleLowerCase().includes(this.query.trim().toLocaleLowerCase());
        },
    };
}

/**
 * Site-wide quick search over every tool (Cmd/Ctrl + K). Items are rendered
 * server-side with a lowercase data-search string; this only filters them.
 */
function toolPalette() {
    return {
        open: false,
        query: '',
        active: 0,

        init() {
            window.addEventListener('keydown', (event) => {
                if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    this.open ? this.hide() : this.show();
                }
            });
        },

        show() {
            this.query = '';
            this.active = 0;
            this.open = true;
            this.$nextTick(() => this.$refs.search.focus());
        },

        hide() {
            this.open = false;
        },

        matches(item) {
            const terms = this.query.trim().toLocaleLowerCase().split(/\s+/).filter(Boolean);

            return terms.every((term) => item.dataset.search.includes(term));
        },

        results() {
            return [...this.$refs.list.querySelectorAll('[data-palette-item]')].filter((item) => this.matches(item));
        },

        isActive(item) {
            return this.results()[this.active] === item;
        },

        activate(item) {
            this.active = Math.max(0, this.results().indexOf(item));
        },

        move(step) {
            const count = this.results().length;

            if (count === 0) {
                return;
            }

            this.active = (this.active + step + count) % count;
            this.$nextTick(() => this.results()[this.active]?.scrollIntoView({ block: 'nearest' }));
        },

        go() {
            const link = this.results()[this.active]?.querySelector('a');

            if (link) {
                window.location.assign(link.href);
            }
        },
    };
}

/**
 * Character, line and byte counts shown under each workspace pane.
 *
 * @param {string} text
 * @returns {{ characters: number, lines: number, bytes: number }}
 */
function textStats(text) {
    return {
        characters: [...text].length,
        lines: text === '' ? 0 : text.split('\n').length,
        bytes: new TextEncoder().encode(text).length,
    };
}

/**
 * @param {number} bytes
 * @returns {string}
 */
function formatBytes(bytes) {
    if (bytes < 1024) {
        return `${bytes} B`;
    }

    return bytes < 1024 * 1024 ? `${(bytes / 1024).toFixed(1)} KB` : `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}

/** localStorage key holding the visitor's analytics choice; read before Tag Manager loads in partials/consent-defaults. */
const CONSENT_STORAGE_KEY = 'cookie-consent';

/** The same for ad measurement, which the banner did not cover at first. */
const AD_CONSENT_STORAGE_KEY = 'cookie-consent-ads';

/** Deletes what the Microsoft Ads tag saved on this site; it only stops using it by itself. */
function removeAdCookies() {
    const names = ['_uetsid', '_uetvid', '_uetmsclkid'];

    for (const name of names) {
        for (const domain of ['', `; domain=${location.hostname}`, `; domain=${location.hostname.split('.').slice(-2).join('.')}`]) {
            document.cookie = `${name}=; max-age=0; path=/${domain}`;
        }
    }

    try {
        names.forEach((name) => [name, `${name}_exp`].forEach((key) => localStorage.removeItem(key)));
    } catch {
        /* Nothing was saved if storage is blocked. */
    }
}

/**
 * Cookie banner: open until the visitor accepts or declines analytics and ad
 * cookies, then passes the choice to Google and Microsoft and remembers it.
 * Visitors who accepted when it covered analytics only are asked again.
 */
function cookieConsent() {
    return {
        open: false,

        init() {
            try {
                const analytics = localStorage.getItem(CONSENT_STORAGE_KEY);

                this.open = analytics === null || (analytics === 'granted' && localStorage.getItem(AD_CONSENT_STORAGE_KEY) === null);
            } catch {
                this.open = true;
            }
        },

        /** @param {boolean} granted */
        choose(granted) {
            const consent = granted ? 'granted' : 'denied';

            try {
                localStorage.setItem(CONSENT_STORAGE_KEY, consent);
                localStorage.setItem(AD_CONSENT_STORAGE_KEY, consent);
            } catch {
                /* Storage can be blocked; the choice still applies to this page view. */
            }

            window.gtag?.('consent', 'update', { analytics_storage: consent });
            window.uetq?.push('consent', 'update', { ad_storage: consent });

            if (!granted) {
                removeAdCookies();
            }

            this.open = false;
        },
    };
}

document.addEventListener('alpine:init', () => {
    window.Alpine.data('toolWorkspace', toolWorkspace);
    window.Alpine.data('toolCropper', toolCropper);
    window.Alpine.data('toolCalculator', toolCalculator);
    window.Alpine.data('toolCurrency', toolCurrency);
    window.Alpine.data('toolOwnView', toolOwnView);
    window.Alpine.data('toolSearch', toolSearch);
    window.Alpine.data('toolPalette', toolPalette);
    window.Alpine.data('cookieConsent', cookieConsent);
    window.Alpine.magic('stats', () => textStats);
    window.Alpine.magic('bytes', () => formatBytes);
});

/**
 * Rate helpers for the currency converter layout (tools/partials/currency).
 * The daily rate table (units per US dollar) is fetched once from our server,
 * which caches it from a free provider; amounts never leave the browser.
 */
const ENDPOINT = '/tools/currency-converter/rates';

/** Currencies compared under the result, besides the two being converted. */
export const POPULAR = ['USD', 'EUR', 'GBP', 'JPY', 'CNY', 'VND', 'KRW', 'INR', 'AUD', 'CAD', 'CHF', 'SGD', 'HKD', 'THB', 'AED', 'BRL'];

/** Amounts in the common amounts table, before scaling to the currency's size. */
const STEPS = [1, 5, 10, 25, 50, 100, 500, 1000, 5000, 10000];

/** @type {Promise<{ base: string, updated_at: number, rates: Record<string, number> }> | null} */
let ratesRequest = null;

export function loadRates(t) {
    ratesRequest ??= fetch(ENDPOINT, { headers: { Accept: 'application/json' } })
        .then((response) => {
            if (!response.ok) {
                throw new Error(`HTTP ${response.status}`);
            }

            return response.json();
        })
        .catch(() => {
            ratesRequest = null;

            throw new Error(t('rates_unavailable'));
        });

    return ratesRequest;
}

/**
 * Reads 1,234.56, 1.234,56, 1 234,56 and 2,000,000. A lone separator followed
 * by exactly three digits is a thousands separator when it is a comma, and a
 * decimal point otherwise.
 */
export function parseAmount(text) {
    let cleaned = String(text).replace(/[\s_'’]/g, '');
    const lastComma = cleaned.lastIndexOf(',');
    const lastDot = cleaned.lastIndexOf('.');

    if (lastComma !== -1 && lastDot !== -1) {
        const decimal = lastComma > lastDot ? ',' : '.';
        cleaned = cleaned.split(decimal === ',' ? '.' : ',').join('').replace(',', '.');
    } else if (lastComma !== -1) {
        const isThousands = cleaned.split(',').length > 2 || /^[+-]?\d{1,3},\d{3}$/.test(cleaned);
        cleaned = isThousands ? cleaned.replace(/,/g, '') : cleaned.replace(',', '.');
    } else if (cleaned.split('.').length > 2) {
        cleaned = cleaned.replace(/\./g, '');
    }

    return /^[+-]?(\d+\.?\d*|\.\d+)$/.test(cleaned) ? Number(cleaned) : NaN;
}

export function convert(rates, value, from, to) {
    return (value / rates[from]) * rates[to];
}

/** Digits after the decimal point that the currency uses (JPY 0, USD 2, KWD 3). */
function minorDigits(code) {
    try {
        return new Intl.NumberFormat('en-US', { style: 'currency', currency: code }).resolvedOptions().maximumFractionDigits;
    } catch {
        return 2;
    }
}

/** A number in the page locale, with the currency's usual decimals; tiny amounts keep four significant digits. */
export function formatNumber(value, code, locale) {
    const digits = minorDigits(code);

    if (value !== 0 && Math.abs(value) < 10 ** -digits) {
        return new Intl.NumberFormat(locale, { maximumSignificantDigits: 4 }).format(value);
    }

    return new Intl.NumberFormat(locale, { minimumFractionDigits: digits, maximumFractionDigits: digits }).format(value);
}

/** A unit rate (1 USD = 0.9356 EUR) with enough digits to be useful for weak and strong currencies alike. */
export function formatRate(value, locale) {
    return new Intl.NumberFormat(locale, value >= 100 ? { maximumFractionDigits: 2 } : { maximumSignificantDigits: 5 }).format(value);
}

/**
 * Round amounts sized to the currency, so the table shows 10,000 VND rather
 * than 1 VND: each step is multiplied by the power of ten nearest to how many
 * units of the currency a US dollar buys.
 */
export function commonAmounts(rates, code) {
    const scale = 10 ** Math.max(0, Math.round(Math.log10(rates[code] ?? 1)));

    return STEPS.map((step) => step * scale);
}

/** Regional indicator flag for a currency (US for USD, EU for EUR); browsers without flag glyphs show the letters. */
export function flag(code) {
    return String.fromCodePoint(...[...code.slice(0, 2)].map((letter) => 0x1f1e6 + letter.charCodeAt(0) - 65));
}

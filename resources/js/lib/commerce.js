/**
 * Shared helpers for the seller fee and profit calculators.
 *
 * Calculator modules export calculate(values, options, context) and return a
 * result the calculator layout draws:
 *
 *   {
 *     summary: [{ label, value, detail?, tone? }],   highlighted figures
 *     split?:  [{ label, share, tone }],             where the money goes (shares add up to 100)
 *     rows:    [{ label, value, kind? }],            line-by-line breakdown
 *     note?:   string,
 *   }
 *
 * tone is "positive", "negative" or "neutral"; kind is "total", "fee", "cost" or "result".
 */

/** A field value as a non-negative number; empty or invalid fields count as 0. */
export function amount(value) {
    const number = typeof value === 'number' ? value : parseFloat(String(value ?? '').replace(',', '.'));

    return Number.isFinite(number) && number > 0 ? number : 0;
}

/** Round to cents, the way payment providers charge. */
export function roundMoney(value) {
    return Math.round((value + Number.EPSILON) * 100) / 100;
}

/**
 * @returns {(value: number) => string}  Formats money with 2 decimals in the page locale.
 */
export function moneyFormatter(locale) {
    const format = new Intl.NumberFormat(locale, { minimumFractionDigits: 2, maximumFractionDigits: 2 });

    return (value) => format.format(roundMoney(value) === 0 ? 0 : value).replace(/^-/, '−');
}

/**
 * @returns {(value: number) => string}  Formats a percentage (value 12.5 → "12.5%").
 */
export function percentFormatter(locale) {
    const format = new Intl.NumberFormat(locale, { style: 'percent', maximumFractionDigits: 2 });

    return (value) => format.format(value / 100).replace(/^-/, '−');
}

export function toneOf(value) {
    if (Math.abs(value) < 0.005) {
        return 'neutral';
    }

    return value > 0 ? 'positive' : 'negative';
}

/**
 * Lowest item price at which the profit reaches zero, found by bisection, or null when no price breaks even.
 *
 * @param {(price: number) => number} profitAt  Profit for an item price; must grow with the price.
 */
export function breakEvenPrice(profitAt) {
    let high = 1;

    while (profitAt(high) < 0) {
        high *= 2;

        if (high > 1e9) {
            return null;
        }
    }

    let low = 0;

    for (let step = 0; step < 60; step++) {
        const middle = (low + high) / 2;

        if (profitAt(middle) < 0) {
            low = middle;
        } else {
            high = middle;
        }
    }

    return Math.max(Math.ceil(high * 100 - 1e-6) / 100, 0);
}

/**
 * Result for one marketplace order: profit, margin, fees, break-even price and the breakdown.
 *
 * @param {object} order
 * @param {number} order.price     Item price.
 * @param {number} order.shipping  Shipping charged to the buyer.
 * @param {number} order.costs     Your costs (item, materials, packaging, postage).
 * @param {(price: number) => Array<{label: string, amount: number}>} order.feesAt  Fees for an item price.
 * @param {{ locale: string, t: Function }} context
 */
export function orderResult({ price, shipping, costs, feesAt }, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const feesFor = (candidate) => feesAt(candidate).reduce((sum, fee) => sum + fee.amount, 0);

    const fees = feesAt(price);
    const revenue = price + shipping;
    const totalFees = feesFor(price);
    const profit = revenue - totalFees - costs;
    const breakEven = breakEvenPrice((candidate) => candidate + shipping - feesFor(candidate) - costs);
    const share = (part) => (revenue > 0 ? (Math.max(part, 0) / revenue) * 100 : 0);

    return {
        summary: [
            { label: t('profit'), value: money(profit), tone: toneOf(profit) },
            { label: t('margin'), value: revenue > 0 ? percent((profit / revenue) * 100) : '—', tone: toneOf(profit) },
            { label: t('total_fees'), value: money(totalFees), detail: t('of_order', { percent: percent(share(totalFees)) }) },
            { label: t('break_even'), value: breakEven === null ? '—' : money(breakEven), detail: t('break_even_hint') },
        ],
        split: revenue > 0
            ? [
                { label: t('total_fees'), share: Math.min(share(totalFees), 100), tone: 'negative' },
                { label: t('costs'), share: Math.min(share(costs), 100 - Math.min(share(totalFees), 100)), tone: 'neutral' },
                { label: t('profit'), share: share(profit), tone: 'positive' },
            ]
            : [],
        rows: [
            { label: t('order_total'), value: money(revenue), kind: 'total' },
            ...fees.map((fee) => ({ label: fee.label, value: money(-fee.amount), kind: 'fee' })),
            ...(costs > 0 ? [{ label: t('costs'), value: money(-costs), kind: 'cost' }] : []),
            { label: t('profit'), value: money(profit), kind: 'result' },
        ],
    };
}

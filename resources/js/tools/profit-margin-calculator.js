/**
 * Profit, margin and markup from cost and price, or the selling price for a
 * target margin or markup.
 */
import { amount, moneyFormatter, percentFormatter, toneOf } from '../lib/commerce.js';

/** Selling price for the chosen mode, or null when the target margin cannot be reached. */
export function priceFor(mode, cost, values) {
    if (mode === 'from_margin') {
        const margin = amount(values.margin);

        return margin >= 100 ? null : cost / (1 - margin / 100);
    }

    return mode === 'from_markup' ? cost * (1 + amount(values.markup) / 100) : amount(values.price);
}

export function calculate(values, { mode }, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const cost = amount(values.cost);
    const price = priceFor(mode, cost, values);

    if (price === null) {
        throw new Error(t('margin_too_high'));
    }

    const profit = price - cost;
    const margin = price > 0 ? percent((profit / price) * 100) : '—';
    const markup = cost > 0 ? percent((profit / cost) * 100) : '—';

    return {
        summary: [
            mode === 'from_price'
                ? { label: t('profit'), value: money(profit), tone: toneOf(profit) }
                : { label: t('price'), value: money(price), tone: 'positive' },
            mode === 'from_price'
                ? { label: t('margin'), value: margin, tone: toneOf(profit) }
                : { label: t('profit'), value: money(profit), tone: toneOf(profit) },
            { label: t('markup'), value: markup },
            ...(mode === 'from_price' ? [] : [{ label: t('margin'), value: margin }]),
        ],
        split: price > 0 && profit >= 0
            ? [
                { label: t('cost'), share: (cost / price) * 100, tone: 'neutral' },
                { label: t('profit'), share: (profit / price) * 100, tone: 'positive' },
            ]
            : [],
        rows: [
            { label: t('price'), value: money(price), kind: 'total' },
            { label: t('cost'), value: money(-cost), kind: 'cost' },
            { label: t('profit'), value: money(profit), kind: 'result' },
        ],
    };
}

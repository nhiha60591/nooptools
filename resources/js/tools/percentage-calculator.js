/**
 * Everyday percentages: a share of a number, one number as a percentage of
 * another, the change between two numbers, and adding or taking off a percentage.
 */
import { percentFormatter, toneOf } from '../lib/commerce.js';

/** A field value as a number, negatives included; empty or invalid fields count as 0. */
export function numberOf(value) {
    const number = typeof value === 'number' ? value : parseFloat(String(value ?? '').replace(',', '.'));

    return Number.isFinite(number) ? number : 0;
}

/** Percentage change between two numbers, relative to the size of the first. */
export function percentChange(from, to) {
    return ((to - from) / Math.abs(from)) * 100;
}

export function calculate(values, { mode }, { locale, t }) {
    const format = new Intl.NumberFormat(locale, { maximumFractionDigits: 4 });
    const number = (value) => format.format(Math.abs(value) < 0.00005 ? 0 : value).replace(/^-/, '−');
    const percent = percentFormatter(locale);
    const field = (name) => numberOf(values[name]);

    if (mode === 'what_percent') {
        const [part, whole] = [field('part'), field('whole')];

        if (whole === 0) {
            throw new Error(t('whole_required'));
        }

        return {
            summary: [
                { label: t('result'), value: percent((part / whole) * 100), tone: 'positive' },
                { label: t('remaining'), value: percent(100 - (part / whole) * 100) },
            ],
            rows: [
                { label: t('part'), value: number(part), kind: 'cost' },
                { label: t('whole'), value: number(whole), kind: 'cost' },
                { label: t('formula'), value: `${number(part)} ÷ ${number(whole)} × 100`, kind: 'result' },
            ],
        };
    }

    if (mode === 'percent_change') {
        const [from, to] = [field('from_value'), field('to_value')];

        if (from === 0) {
            throw new Error(t('from_required'));
        }

        const change = percentChange(from, to);
        const tone = toneOf(to - from);

        return {
            summary: [
                { label: t(tone === 'negative' ? 'decrease' : 'increase'), value: percent(Math.abs(change)), tone },
                { label: t('difference'), value: number(to - from), tone },
            ],
            rows: [
                { label: t('from_value'), value: number(from), kind: 'cost' },
                { label: t('to_value'), value: number(to), kind: 'cost' },
                { label: t('formula'), value: `(${number(to)} − ${number(from)}) ÷ ${number(Math.abs(from))} × 100`, kind: 'result' },
            ],
        };
    }

    const [rate, value] = [field('percent'), field('number')];
    const share = (value * rate) / 100;

    if (mode === 'add_percent' || mode === 'subtract_percent') {
        const sign = mode === 'add_percent' ? 1 : -1;

        return {
            summary: [
                { label: t('result'), value: number(value + sign * share), tone: 'positive' },
                { label: t(sign === 1 ? 'added' : 'saved'), value: number(share) },
            ],
            rows: [
                { label: t('number'), value: number(value), kind: 'cost' },
                { label: percent(rate), value: number(sign * share), kind: 'cost' },
                { label: t('formula'), value: `${number(value)} × (1 ${sign === 1 ? '+' : '−'} ${number(rate)} ÷ 100)`, kind: 'result' },
            ],
        };
    }

    return {
        summary: [
            { label: t('result'), value: number(share), tone: 'positive' },
            { label: t('remaining'), value: number(value - share) },
        ],
        rows: [
            { label: t('number'), value: number(value), kind: 'cost' },
            { label: t('percent'), value: percent(rate), kind: 'cost' },
            { label: t('formula'), value: `${number(value)} × ${number(rate)} ÷ 100`, kind: 'result' },
        ],
    };
}

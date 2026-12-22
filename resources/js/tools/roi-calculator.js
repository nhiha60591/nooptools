/**
 * Return on investment: the gain, ROI and, given how long the money was
 * invested, the annualized ROI (compound annual growth rate).
 */
import { amount, moneyFormatter, percentFormatter, toneOf } from '../lib/commerce.js';

/** Yearly growth rate (in %) that turns the invested amount into the returned amount over the given years. */
export function annualizedReturn(invested, returned, years) {
    return ((returned / invested) ** (1 / years) - 1) * 100;
}

export function calculate(values, options, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);

    const invested = amount(values.invested);
    const returned = amount(values.returned);
    const years = amount(values.years);

    if (invested === 0) {
        throw new Error(t('invested_required'));
    }

    const gain = returned - invested;
    const tone = toneOf(gain);
    const annualized = years > 0 && returned > 0 ? percent(annualizedReturn(invested, returned, years)) : '—';

    return {
        summary: [
            { label: t('roi'), value: percent((gain / invested) * 100), tone },
            { label: t('gain'), value: money(gain), tone },
            { label: t('annualized_roi'), value: annualized, detail: years > 0 ? null : t('annualized_hint') },
            { label: t('multiple'), value: `${new Intl.NumberFormat(locale, { maximumFractionDigits: 2 }).format(returned / invested)}×` },
        ],
        split: gain > 0
            ? [
                { label: t('invested'), share: (invested / returned) * 100, tone: 'neutral' },
                { label: t('gain'), share: (gain / returned) * 100, tone: 'positive' },
            ]
            : [],
        rows: [
            { label: t('returned'), value: money(returned), kind: 'total' },
            { label: t('invested'), value: money(-invested), kind: 'cost' },
            { label: t('gain'), value: money(gain), kind: 'result' },
        ],
    };
}

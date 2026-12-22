/**
 * Future value of a starting amount and monthly contributions that earn
 * compound interest, with the interest compounded annually, quarterly,
 * monthly or daily.
 */
import { amount, moneyFormatter, percentFormatter } from '../lib/commerce.js';
import { COMPOUNDING_PERIODS, futureValue, MAX_MONTHS, monthlyGrowth } from '../lib/finance.js';

export function calculate(values, { compounding }, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);

    const start = amount(values.principal);
    const contribution = amount(values.contribution);
    const annualRate = amount(values.rate);
    const months = Math.round(amount(values.years) * 12);

    if (months > MAX_MONTHS) {
        throw new Error(t('years_too_long'));
    }

    const periods = COMPOUNDING_PERIODS[compounding] ?? 12;
    const balance = futureValue(start, contribution, monthlyGrowth(annualRate, periods), months);
    const deposits = contribution * months;
    const interest = balance - start - deposits;
    const effectiveRate = ((1 + annualRate / 100 / periods) ** periods - 1) * 100;
    const share = (part) => (balance > 0 ? (part / balance) * 100 : 0);

    return {
        summary: [
            { label: t('final_balance'), value: money(balance), tone: 'positive' },
            { label: t('interest_earned'), value: money(interest), tone: interest > 0.005 ? 'positive' : 'neutral', detail: t('of_balance', { percent: percent(share(interest)) }) },
            { label: t('total_contributions'), value: money(start + deposits) },
            { label: t('effective_rate'), value: percent(effectiveRate), detail: t('effective_rate_hint') },
        ],
        split: balance > 0
            ? [
                { label: t('principal'), share: share(start), tone: 'neutral' },
                { label: t('contributions'), share: share(deposits), tone: 'neutral' },
                { label: t('interest'), share: share(interest), tone: 'positive' },
            ].filter((part) => part.share > 0)
            : [],
        rows: [
            { label: t('principal'), value: money(start), kind: 'total' },
            { label: t('contributions'), value: money(deposits), kind: 'cost' },
            { label: t('interest'), value: money(interest), kind: 'cost' },
            { label: t('final_balance'), value: money(balance), kind: 'result' },
        ],
        note: t('note'),
    };
}

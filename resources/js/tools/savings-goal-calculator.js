/**
 * Monthly deposit needed to reach a savings goal by a deadline, with what you
 * have saved already and the interest it all earns (compounded monthly).
 */
import { amount, moneyFormatter } from '../lib/commerce.js';
import { futureValue, MAX_MONTHS, monthlyGrowth } from '../lib/finance.js';

/** Deposit at the end of every month that grows the savings to the goal; 0 when the savings get there alone. */
export function depositFor(goal, current, growth, months) {
    const shortfall = goal - futureValue(current, 0, growth, months);

    if (shortfall <= 0) {
        return 0;
    }

    return growth === 1 ? shortfall / months : (shortfall * (growth - 1)) / (growth ** months - 1);
}

export function calculate(values, options, { locale, t }) {
    const money = moneyFormatter(locale);

    const goal = amount(values.goal);
    const current = amount(values.current);
    const months = Math.round(amount(values.years) * 12);

    if (months < 1) {
        throw new Error(t('years_required'));
    }

    if (months > MAX_MONTHS) {
        throw new Error(t('years_too_long'));
    }

    const growth = monthlyGrowth(amount(values.rate));
    const deposit = depositFor(goal, current, growth, months);
    const deposits = deposit * months;
    const balance = futureValue(current, deposit, growth, months);
    const interest = balance - current - deposits;
    const share = (part) => (balance > 0 ? (part / balance) * 100 : 0);

    return {
        summary: [
            { label: t('monthly_deposit'), value: money(deposit), tone: 'positive', detail: t('for_months', { count: months }) },
            { label: t('total_deposits'), value: money(deposits) },
            { label: t('interest_earned'), value: money(interest) },
            { label: t('final_balance'), value: money(balance), detail: deposit === 0 && goal > 0 ? t('reached_without_deposits') : null },
        ],
        split: balance > 0
            ? [
                { label: t('current'), share: share(current), tone: 'neutral' },
                { label: t('deposits'), share: share(deposits), tone: 'neutral' },
                { label: t('interest'), share: share(interest), tone: 'positive' },
            ].filter((part) => part.share > 0)
            : [],
        rows: [
            { label: t('current'), value: money(current), kind: 'total' },
            { label: t('deposits'), value: money(deposits), kind: 'cost' },
            { label: t('interest'), value: money(interest), kind: 'cost' },
            { label: t('final_balance'), value: money(balance), kind: 'result' },
        ],
        note: t('note'),
    };
}

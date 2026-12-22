/**
 * Monthly payment, total interest and payoff time of a fixed-rate loan repaid
 * in equal monthly installments, optionally with an extra payment every month.
 */
import { amount, moneyFormatter, percentFormatter } from '../lib/commerce.js';
import { durationFormatter, MAX_MONTHS, monthlyPayment, payoff } from '../lib/finance.js';

/** Term in months from the field the term unit shows. */
export function termMonths(values, termUnit) {
    return termUnit === 'months' ? Math.round(amount(values.term_months)) : Math.round(amount(values.term_years) * 12);
}

export function calculate(values, { term_unit: termUnit }, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const duration = durationFormatter(locale);

    const principal = amount(values.amount);
    const annualRate = amount(values.rate);
    const extra = amount(values.extra);
    const months = termMonths(values, termUnit);

    if (months < 1) {
        throw new Error(t('term_required'));
    }

    if (months > MAX_MONTHS) {
        throw new Error(t('term_too_long'));
    }

    const payment = monthlyPayment(principal, annualRate, months);
    const scheduledInterest = payment * months - principal;
    const actual = extra > 0 && principal > 0 ? payoff(principal, annualRate, payment + extra) : { months, interest: scheduledInterest };
    const totalPaid = principal + actual.interest;
    const share = (part) => (totalPaid > 0 ? (part / totalPaid) * 100 : 0);
    const monthsSaved = months - actual.months;

    return {
        summary: [
            {
                label: t('monthly_payment'),
                value: money(payment + extra),
                detail: extra > 0 ? t('includes_extra', { amount: money(extra) }) : null,
                tone: 'positive',
            },
            {
                label: t('total_interest'),
                value: money(actual.interest),
                detail: extra > 0 ? t('interest_saved', { amount: money(scheduledInterest - actual.interest) }) : t('of_total', { percent: percent(share(actual.interest)) }),
            },
            { label: t('total_paid'), value: money(totalPaid) },
            {
                label: t('payoff_time'),
                value: duration(actual.months),
                detail: monthsSaved > 0 ? t('time_saved', { time: duration(monthsSaved) }) : t('payments', { count: actual.months }),
            },
        ],
        split: totalPaid > 0
            ? [
                { label: t('principal'), share: share(principal), tone: 'neutral' },
                { label: t('interest'), share: share(actual.interest), tone: 'negative' },
            ]
            : [],
        rows: [
            { label: t('principal'), value: money(principal), kind: 'total' },
            { label: t('interest'), value: money(actual.interest), kind: 'fee' },
            { label: t('total_paid'), value: money(totalPaid), kind: 'result' },
        ],
        note: t('note'),
    };
}

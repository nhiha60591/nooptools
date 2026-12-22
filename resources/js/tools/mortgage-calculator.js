/**
 * Full monthly mortgage payment: principal and interest on the home price less
 * the down payment, plus property tax, home insurance and HOA dues.
 */
import { amount, moneyFormatter, percentFormatter } from '../lib/commerce.js';
import { monthlyPayment } from '../lib/finance.js';

export function calculate(values, options, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);

    const price = amount(values.price);
    const downShare = amount(values.down_payment);
    const annualRate = amount(values.rate);
    const months = Math.round(amount(values.term_years) * 12);

    if (downShare > 100) {
        throw new Error(t('down_payment_too_high'));
    }

    if (months < 1) {
        throw new Error(t('term_required'));
    }

    const down = price * (downShare / 100);
    const loan = price - down;
    const principalAndInterest = monthlyPayment(loan, annualRate, months);
    const tax = amount(values.property_tax) / 12;
    const insurance = amount(values.insurance) / 12;
    const hoa = amount(values.hoa);
    const monthly = principalAndInterest + tax + insurance + hoa;
    const totalInterest = principalAndInterest * months - loan;
    const share = (part) => (monthly > 0 ? (part / monthly) * 100 : 0);

    const costs = [
        { label: t('property_tax'), amount: tax },
        { label: t('insurance'), amount: insurance },
        { label: t('hoa'), amount: hoa },
    ].filter((cost) => cost.amount > 0);

    return {
        summary: [
            { label: t('monthly_payment'), value: money(monthly), tone: 'positive' },
            { label: t('principal_interest'), value: money(principalAndInterest), detail: t('of_payment', { percent: percent(share(principalAndInterest)) }) },
            { label: t('loan_amount'), value: money(loan), detail: t('down_payment_amount', { amount: money(down) }) },
            { label: t('total_interest'), value: money(totalInterest), detail: t('over_term', { count: months }) },
        ],
        split: monthly > 0
            ? [
                { label: t('principal_interest'), share: share(principalAndInterest), tone: 'neutral' },
                ...(costs.length > 0 ? [{ label: t('taxes_fees'), share: share(tax + insurance + hoa), tone: 'negative' }] : []),
            ]
            : [],
        rows: [
            { label: t('principal_interest'), value: money(principalAndInterest), kind: 'total' },
            ...costs.map((cost) => ({ label: cost.label, value: money(cost.amount), kind: 'fee' })),
            { label: t('monthly_payment'), value: money(monthly), kind: 'result' },
        ],
        note: t('note'),
    };
}

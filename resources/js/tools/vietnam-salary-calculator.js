/**
 * Vietnamese salary, gross to net and back: the employee's compulsory insurance
 * and the monthly personal income tax of a resident with a labor contract of
 * three months or more. RULES holds every figure set by law; update it when one changes.
 */
import { amount } from '../lib/commerce.js';

export const RULES = {
    /** Employee shares, in % (social, health and unemployment insurance). */
    social: 8,
    health: 1.5,
    unemployment: 1,
    /** Social and health insurance cap: 20 × the base salary of 2,530,000 (Decree 161/2026, from 1 July 2026). */
    insuranceCap: 20 * 2530000,
    /** Unemployment insurance cap: 20 × the region's minimum wage (Decree 399/2026, from 1 January 2027). */
    minimumWages: { region_1: 5700000, region_2: 5080000, region_3: 4450000, region_4: 4040000 },
    /** Family deductions (Resolution 110/2025/UBTVQH15, from the 2026 tax year). */
    personalDeduction: 15500000,
    dependentDeduction: 6200000,
    /** Monthly tax brackets as [up to, rate in %] (Article 9, Law 109/2025/QH15, from the 2026 tax year). */
    brackets: [[10000000, 5], [30000000, 10], [60000000, 20], [100000000, 30], [Infinity, 35]],
};

/** Progressive tax on a month's taxable income. */
export function incomeTax(taxable) {
    let tax = 0;
    let from = 0;

    for (const [to, rate] of RULES.brackets) {
        if (taxable > from) {
            tax += ((Math.min(taxable, to) - from) * rate) / 100;
        }

        from = to;
    }

    return tax;
}

/**
 * @param {number} gross
 * @param {{ insured: number, dependents: number, region: string }} terms  insured 0 means the full gross salary.
 */
export function payslip(gross, { insured, dependents, region }) {
    const base = insured > 0 ? insured : gross;
    const capped = Math.min(base, RULES.insuranceCap);
    const social = Math.round((capped * RULES.social) / 100);
    const health = Math.round((capped * RULES.health) / 100);
    const unemployment = Math.round((Math.min(base, 20 * RULES.minimumWages[region]) * RULES.unemployment) / 100);
    const insurance = social + health + unemployment;
    const income = gross - insurance;
    const dependentsDeduction = dependents * RULES.dependentDeduction;
    const taxable = Math.max(0, income - RULES.personalDeduction - dependentsDeduction);
    const tax = Math.round(incomeTax(taxable));

    return { gross, social, health, unemployment, insurance, income, dependentsDeduction, taxable, tax, net: income - tax };
}

/** Lowest whole gross salary whose net pay reaches the wanted amount. Net pay grows with gross, so bisection finds it. */
export function grossFor(net, terms) {
    let [low, high] = [0, Math.max(1, net)];

    while (payslip(high, terms).net < net) {
        high *= 2;
    }

    while (high - low > 1) {
        const middle = Math.floor((low + high) / 2);

        if (payslip(middle, terms).net < net) {
            low = middle;
        } else {
            high = middle;
        }
    }

    return high;
}

export function calculate(values, { mode, wage_region: chosen }, { locale, t }) {
    const salary = Math.round(amount(values.salary));
    const terms = {
        insured: Math.round(amount(values.insurance_salary)),
        dependents: Math.floor(amount(values.dependents)),
        region: chosen in RULES.minimumWages ? chosen : 'region_1',
    };

    if (salary === 0) {
        throw new Error(t('salary_required'));
    }

    if (salary > 1e12) {
        throw new Error(t('salary_too_high'));
    }

    const number = new Intl.NumberFormat(locale, { maximumFractionDigits: 0 });
    const money = (value) => `${number.format(Math.abs(value))} ₫`;
    const minus = (value) => (value > 0 ? `−${money(value)}` : money(value));
    const percent = new Intl.NumberFormat(locale, { style: 'percent', maximumFractionDigits: 1 });
    const toGross = mode === 'net_to_gross';
    const slip = payslip(toGross ? grossFor(salary, terms) : salary, terms);

    if (slip.net < 0) {
        throw new Error(t('insurance_too_high'));
    }

    const rate = (name) => `${t(name)} (${percent.format(RULES[name] / 100)})`;

    return {
        summary: [
            { label: t(toGross ? 'gross' : 'net'), value: money(toGross ? slip.gross : slip.net), tone: 'positive' },
            { label: t(toGross ? 'net' : 'gross'), value: money(toGross ? slip.net : slip.gross) },
            { label: t('insurance'), value: money(slip.insurance) },
            { label: t('tax'), value: money(slip.tax) },
        ],
        rows: [
            { label: t('gross'), value: money(slip.gross), kind: 'total' },
            { label: rate('social'), value: minus(slip.social), kind: 'fee' },
            { label: rate('health'), value: minus(slip.health), kind: 'fee' },
            { label: rate('unemployment'), value: minus(slip.unemployment), kind: 'fee' },
            { label: t('income'), value: money(slip.income), kind: 'total' },
            { label: t('personal_deduction'), value: money(RULES.personalDeduction), kind: 'cost' },
            ...(terms.dependents > 0 ? [{ label: t('dependents_deduction'), value: money(slip.dependentsDeduction), kind: 'cost' }] : []),
            { label: t('taxable'), value: money(slip.taxable), kind: 'cost' },
            { label: t('tax'), value: minus(slip.tax), kind: 'fee' },
            { label: t('net'), value: money(slip.net), kind: 'result' },
        ],
        note: t('note'),
    };
}

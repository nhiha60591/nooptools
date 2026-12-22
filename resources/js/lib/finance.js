/**
 * Shared helpers for the finance calculators (loans, mortgages, savings and
 * investments). They return results in the calculator layout's shape; see
 * lib/commerce.js for that shape and the money and percent formatters.
 */

/** Longest term accepted, in months (100 years). */
export const MAX_MONTHS = 1200;

/** Installment that repays the principal in the given number of months (annuity formula). */
export function monthlyPayment(principal, annualRate, months) {
    const rate = annualRate / 1200;

    if (rate === 0) {
        return principal / months;
    }

    return (principal * rate) / (1 - (1 + rate) ** -months);
}

/**
 * Pays a loan off month by month with a fixed payment.
 *
 * @returns {{ months: number, interest: number }}  Payments made (the last one may be partial) and the interest charged.
 */
export function payoff(principal, annualRate, payment) {
    const rate = annualRate / 1200;
    let balance = principal;
    let interest = 0;
    let months = 0;

    while (balance > 0.005 && months < MAX_MONTHS) {
        const charge = balance * rate;

        interest += charge;
        balance += charge - payment;
        months++;
    }

    return { months, interest };
}

/** Times a year interest is added, by "compounding" choice. */
export const COMPOUNDING_PERIODS = { annually: 1, quarterly: 4, monthly: 12, daily: 365 };

/** Growth factor of one month for an annual rate (in %) compounded the given number of times a year. */
export function monthlyGrowth(annualRate, periodsPerYear = 12) {
    return (1 + annualRate / 100 / periodsPerYear) ** (periodsPerYear / 12);
}

/**
 * Balance after the given months: the starting amount grows, and a deposit is added at the end of every month.
 */
export function futureValue(start, monthlyDeposit, growth, months) {
    const factor = growth ** months;
    const deposits = growth === 1 ? monthlyDeposit * months : (monthlyDeposit * (factor - 1)) / (growth - 1);

    return start * factor + deposits;
}

/**
 * @returns {(months: number) => string}  "4 years, 2 months" in the page locale.
 */
export function durationFormatter(locale) {
    const unit = (name) => new Intl.NumberFormat(locale, { style: 'unit', unit: name, unitDisplay: 'long' });
    const years = unit('year');
    const months = unit('month');
    const list = new Intl.ListFormat(locale, { style: 'long', type: 'unit' });

    return (total) => {
        const parts = [];

        if (total >= 12) {
            parts.push(years.format(Math.floor(total / 12)));
        }

        if (total % 12 > 0 || total === 0) {
            parts.push(months.format(total % 12));
        }

        return list.format(parts);
    };
}

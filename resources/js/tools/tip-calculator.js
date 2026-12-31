/**
 * Tip on a bill, and what each person pays when it is split evenly.
 */
import { amount, moneyFormatter, percentFormatter } from '../lib/commerce.js';

/** Rounds a share up to the next whole amount; the difference goes to the tip. */
export function splitBill(bill, tipPercent, people, roundUp) {
    const exactTip = (bill * tipPercent) / 100;
    const exactShare = (bill + exactTip) / people;
    const share = roundUp ? Math.ceil(Number(exactShare.toFixed(6))) : exactShare;
    const total = share * people;

    return { share, total, tip: total - bill };
}

export function calculate(values, { round_up: roundUp }, { locale, t }) {
    const bill = amount(values.bill);
    const people = Math.max(1, Math.floor(amount(values.people)));

    if (bill === 0) {
        throw new Error(t('bill_required'));
    }

    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const { share, total, tip } = splitBill(bill, amount(values.tip_percent), people, roundUp);

    return {
        summary: [
            { label: t('per_person'), value: money(share), tone: 'positive' },
            { label: t('tip'), value: money(tip), detail: percent((tip / bill) * 100) },
        ],
        rows: [
            { label: t('bill'), value: money(bill), kind: 'cost' },
            { label: t('tip'), value: money(tip), kind: 'cost' },
            { label: t('total'), value: money(total), kind: 'total' },
            { label: t('people'), value: new Intl.NumberFormat(locale).format(people), kind: 'cost' },
            { label: t('tip_per_person'), value: money(tip / people), kind: 'cost' },
            { label: t('per_person'), value: money(share), kind: 'result' },
        ],
    };
}

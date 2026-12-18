/**
 * PayPal fees (US): what you receive from a payment, or how much to request
 * so you receive an exact amount after fees.
 */
import { amount, moneyFormatter, percentFormatter, roundMoney } from '../lib/commerce.js';

/** Percentage and fixed fee per payment type. */
export const FEE_TYPES = {
    paypal_checkout: { rate: 3.49, fixed: 0.49 },
    card: { rate: 2.99, fixed: 0.49 },
    goods_services: { rate: 2.99, fixed: 0 },
};

const INTERNATIONAL_RATE = 1.5;

/** Smallest amount to request so that what is left after fees is at least the target. */
export function amountToRequest(target, feeOn) {
    const receives = (candidate) => candidate - feeOn(candidate) >= target - 1e-9;
    let request = roundMoney(target);

    while (!receives(request)) {
        request = roundMoney(request + Math.max(roundMoney((target - (request - feeOn(request))) * 0.9), 0.01));
    }

    while (request > 0 && receives(roundMoney(request - 0.01))) {
        request = roundMoney(request - 0.01);
    }

    return request;
}

export function calculate(values, { mode, fee_type: feeType, international }, { locale, t }) {
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const fees = FEE_TYPES[feeType] ?? FEE_TYPES.paypal_checkout;
    const rate = fees.rate + (international ? INTERNATIONAL_RATE : 0);
    const feeOn = (value) => (value > 0 ? roundMoney((value * rate) / 100 + fees.fixed) : 0);
    const feeLabel = `${t('fee')} (${fees.fixed > 0 ? `${percent(rate)} + ${money(fees.fixed)}` : percent(rate)})`;

    const payment = mode === 'amount_to_request' ? amountToRequest(amount(values.target), feeOn) : amount(values.amount);
    const fee = Math.min(feeOn(payment), payment);
    const net = payment - fee;
    const share = (part) => (payment > 0 ? (part / payment) * 100 : 0);

    return {
        summary: mode === 'amount_to_request'
            ? [
                { label: t('request'), value: money(payment), tone: 'positive' },
                { label: t('fee'), value: money(fee), detail: percent(share(fee)) },
            ]
            : [
                { label: t('you_receive'), value: money(net), tone: 'positive' },
                { label: t('fee'), value: money(fee), detail: percent(share(fee)) },
            ],
        split: payment > 0
            ? [
                { label: t('fee'), share: share(fee), tone: 'negative' },
                { label: t('you_receive'), share: share(net), tone: 'positive' },
            ]
            : [],
        rows: [
            { label: t('payment'), value: money(payment), kind: 'total' },
            { label: feeLabel, value: money(-fee), kind: 'fee' },
            { label: t('you_receive'), value: money(net), kind: 'result' },
        ],
    };
}

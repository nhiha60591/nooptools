/**
 * Adds VAT (or GST and other sales taxes) to a net price, or takes it out of a
 * price that already includes it.
 */
import { amount, moneyFormatter, percentFormatter, roundMoney } from '../lib/commerce.js';

/** The tax is rounded to cents; net and tax always add up to the gross price. */
export function vatParts(price, rate, includesVat) {
    if (includesVat) {
        const net = roundMoney(price / (1 + rate / 100));

        return { net, vat: price - net, gross: price };
    }

    const vat = roundMoney((price * rate) / 100);

    return { net: price, vat, gross: price + vat };
}

export function calculate(values, { mode }, { locale, t }) {
    const price = amount(values.price);
    const rate = amount(values.vat_rate);

    if (price === 0) {
        throw new Error(t('price_required'));
    }

    const money = moneyFormatter(locale);
    const includesVat = mode === 'remove_vat';
    const { net, vat, gross } = vatParts(price, rate, includesVat);

    return {
        summary: [
            { label: t(includesVat ? 'net' : 'gross'), value: money(includesVat ? net : gross), tone: 'positive' },
            { label: t('vat'), value: money(vat) },
        ],
        rows: [
            { label: t('net'), value: money(net), kind: includesVat ? 'result' : 'cost' },
            { label: `${t('vat')} (${percentFormatter(locale)(rate)})`, value: money(vat), kind: 'cost' },
            { label: t('gross'), value: money(gross), kind: includesVat ? 'cost' : 'result' },
        ],
    };
}

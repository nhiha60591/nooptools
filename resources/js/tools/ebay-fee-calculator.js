/**
 * eBay fees and profit for one order (US): final value fee on the order total
 * (lower rate above $7,500), the per-order fee and optional Promoted Listings.
 */
import { amount, orderResult, percentFormatter, roundMoney } from '../lib/commerce.js';

const TIER_LIMIT = 7500;
const RATE_ABOVE_TIER = 2.35;
const SMALL_ORDER_LIMIT = 10;

export function perOrderFee(total) {
    return total > SMALL_ORDER_LIMIT ? 0.4 : 0.3;
}

export function finalValueFee(total, rate) {
    return roundMoney((Math.min(total, TIER_LIMIT) * rate) / 100 + (Math.max(total - TIER_LIMIT, 0) * RATE_ABOVE_TIER) / 100);
}

export function calculate(values, { fee_rate: feeRate, promoted_rate: promotedRate }, context) {
    const { locale, t } = context;
    const percent = percentFormatter(locale);
    const rate = amount(feeRate);
    const adRate = amount(promotedRate);
    const shipping = amount(values.shipping);

    const feesAt = (price) => {
        const total = price + shipping;
        const fees = [
            { label: `${t('final_value_fee')} (${percent(rate)})`, amount: finalValueFee(total, rate) },
            { label: t('per_order_fee'), amount: perOrderFee(total) },
        ];

        if (adRate > 0) {
            fees.push({ label: `${t('promoted_fee')} (${percent(adRate)})`, amount: roundMoney((total * adRate) / 100) });
        }

        return fees;
    };

    return orderResult({ price: amount(values.price), shipping, costs: amount(values.costs), feesAt }, context);
}

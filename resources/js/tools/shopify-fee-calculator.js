/**
 * Shopify fees and profit for one online order (US rates): Shopify Payments
 * card fees by plan, or Shopify's third-party transaction fee plus the provider's fee.
 */
import { amount, moneyFormatter, orderResult, percentFormatter, roundMoney } from '../lib/commerce.js';

/** Online card rate with Shopify Payments and the extra fee for third-party providers, by plan. */
export const PLANS = {
    basic: { rate: 2.9, fixed: 0.3, thirdParty: 2 },
    grow: { rate: 2.7, fixed: 0.3, thirdParty: 1 },
    advanced: { rate: 2.5, fixed: 0.3, thirdParty: 0.6 },
};

const PAYPAL = { rate: 3.49, fixed: 0.49 };

export function calculate(values, { plan, payments }, context) {
    const { locale, t } = context;
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const rates = PLANS[plan] ?? PLANS.basic;
    const shipping = amount(values.shipping);

    const feesAt = (price) => {
        const revenue = price + shipping;

        if (payments === 'shopify_payments') {
            return [{
                label: `${t('card_fee')} (${percent(rates.rate)} + ${money(rates.fixed)})`,
                amount: roundMoney((revenue * rates.rate) / 100 + rates.fixed),
            }];
        }

        const fees = [{ label: `${t('third_party_fee')} (${percent(rates.thirdParty)})`, amount: roundMoney((revenue * rates.thirdParty) / 100) }];

        if (payments === 'paypal') {
            fees.push({ label: `${t('paypal_fee')} (${percent(PAYPAL.rate)} + ${money(PAYPAL.fixed)})`, amount: roundMoney((revenue * PAYPAL.rate) / 100 + PAYPAL.fixed) });
        }

        return fees;
    };

    const result = orderResult({ price: amount(values.price), shipping, costs: amount(values.costs), feesAt }, context);

    return payments === 'other_gateway' ? { ...result, note: t('gateway_note') } : result;
}

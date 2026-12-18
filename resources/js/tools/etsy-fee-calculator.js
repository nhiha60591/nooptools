/**
 * Etsy fees and profit for one order: listing fee, 6.5% transaction fee,
 * payment processing for the shop's country and optional Offsite Ads.
 */
import { amount, moneyFormatter, orderResult, percentFormatter, roundMoney } from '../lib/commerce.js';

const LISTING_FEE = 0.2;
const TRANSACTION_RATE = 6.5;
const OFFSITE_ADS_CAP = 100;

/** Etsy Payments processing fee by the shop's bank country: percentage and fixed fee in local currency. */
export const PROCESSING = {
    united_states: { rate: 3, fixed: 0.25 },
    canada: { rate: 3, fixed: 0.25 },
    united_kingdom: { rate: 4, fixed: 0.2 },
    european_union: { rate: 4, fixed: 0.3 },
    australia: { rate: 3, fixed: 0.25 },
};

const OFFSITE_ADS = { no_ads: 0, ads_15: 15, ads_12: 12 };

export function calculate(values, { region, offsite_ads: offsiteAds }, context) {
    const { locale, t } = context;
    const money = moneyFormatter(locale);
    const percent = percentFormatter(locale);
    const processing = PROCESSING[region] ?? PROCESSING.united_states;
    const adsRate = OFFSITE_ADS[offsiteAds] ?? 0;
    const shipping = amount(values.shipping);

    const feesAt = (price) => {
        const revenue = price + shipping;
        const fees = [
            { label: t('listing_fee'), amount: LISTING_FEE },
            { label: `${t('transaction_fee')} (${percent(TRANSACTION_RATE)})`, amount: roundMoney((revenue * TRANSACTION_RATE) / 100) },
            {
                label: `${t('processing_fee')} (${percent(processing.rate)} + ${money(processing.fixed)})`,
                amount: roundMoney((revenue * processing.rate) / 100 + processing.fixed),
            },
        ];

        if (adsRate > 0) {
            fees.push({ label: `${t('offsite_ads_fee')} (${percent(adsRate)})`, amount: Math.min(roundMoney((revenue * adsRate) / 100), OFFSITE_ADS_CAP) });
        }

        return fees;
    };

    return orderResult({ price: amount(values.price), shipping, costs: amount(values.costs), feesAt }, context);
}

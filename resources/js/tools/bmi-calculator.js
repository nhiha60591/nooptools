/**
 * Body mass index of an adult, its weight category and the healthy weight range
 * for the height, by the WHO cut-offs or the lower Asia-Pacific ones.
 */
import { amount } from '../lib/commerce.js';

const CM_PER_INCH = 2.54;
const KG_PER_POUND = 0.45359237;

/** Lowest BMI of each category, by standard. Results are rounded to one decimal before they are compared. */
export const STANDARDS = {
    who: [['underweight', 0], ['healthy', 18.5], ['overweight', 25], ['obese', 30]],
    asia_pacific: [['underweight', 0], ['healthy', 18.5], ['overweight', 23], ['obese', 25]],
};

export function bodyMassIndex(kilograms, centimeters) {
    return kilograms / (centimeters / 100) ** 2;
}

/** Category name for a BMI rounded to one decimal. */
export function categoryOf(bmi, standard) {
    return STANDARDS[standard].findLast(([, from]) => bmi >= from)[0];
}

export function calculate(values, { units, bmi_standard: chosen }, { locale, t }) {
    const imperial = units === 'imperial';
    const standard = chosen in STANDARDS ? chosen : 'who';
    const centimeters = imperial ? (amount(values.height_ft) * 12 + amount(values.height_in)) * CM_PER_INCH : amount(values.height_cm);
    const kilograms = imperial ? amount(values.weight_lb) * KG_PER_POUND : amount(values.weight_kg);

    if (centimeters === 0 || kilograms === 0) {
        throw new Error(t('size_required'));
    }

    if (centimeters < 50 || centimeters > 300) {
        throw new Error(t('height_unlikely'));
    }

    const oneDecimal = new Intl.NumberFormat(locale, { minimumFractionDigits: 1, maximumFractionDigits: 1 });
    const bmi = Math.round(bodyMassIndex(kilograms, centimeters) * 10) / 10;
    const category = categoryOf(bmi, standard);
    const levels = STANDARDS[standard];
    const weightAt = (index) => oneDecimal.format((index * (centimeters / 100) ** 2) / (imperial ? KG_PER_POUND : 1));
    const healthyTop = levels[2][1] - 0.1;

    const range = (index) => {
        if (index === 0) {
            return `< ${oneDecimal.format(levels[1][1])}`;
        }

        return index === levels.length - 1
            ? `≥ ${oneDecimal.format(levels[index][1])}`
            : `${oneDecimal.format(levels[index][1])} – ${oneDecimal.format(levels[index + 1][1] - 0.1)}`;
    };

    return {
        summary: [
            { label: t('bmi'), value: oneDecimal.format(bmi), detail: t(category), tone: category === 'healthy' ? 'positive' : 'neutral' },
            { label: t('healthy_weight'), value: `${weightAt(levels[1][1])} – ${weightAt(healthyTop)} ${imperial ? 'lb' : 'kg'}`, detail: t('for_your_height') },
        ],
        rows: levels.map(([name], index) => ({ label: t(name), value: range(index), kind: name === category ? 'result' : 'cost' })),
        note: t('note'),
    };
}

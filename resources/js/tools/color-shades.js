import { parseColor } from './color-converter.js';

/**
 * Tints mix the color with white, shades with black and tones with gray,
 * in 10% steps from the original color.
 */
const STEPS = 10;

const toHex = (rgb) => '#' + rgb.map((channel) => Math.round(channel).toString(16).padStart(2, '0')).join('');

function mix(rgb, target, amount) {
    return rgb.map((channel, index) => channel + (target[index] - channel) * amount);
}

function scale(rgb, target) {
    return Array.from({ length: STEPS + 1 }, (_, step) => toHex(mix(rgb, target, step / STEPS)));
}

export function transform(input, options, { t }) {
    const color = parseColor(input);

    if (!color) {
        throw new Error(t('invalid'));
    }

    const groups = [
        { label: t('tints'), colors: scale(color.rgb, [255, 255, 255]) },
        { label: t('shades'), colors: scale(color.rgb, [0, 0, 0]) },
        { label: t('tones'), colors: scale(color.rgb, [128, 128, 128]) },
    ];

    return {
        output: groups.map((group) => `${group.label}:\n${group.colors.map((hex, step) => `${step * 10}%  ${hex}`).join('\n')}`).join('\n\n'),
        preview: { groups },
    };
}

/**
 * Random colors in HSL space, so "pastel", "vivid" and "dark" can be steered
 * by saturation and lightness. Output as HEX, RGB or HSL.
 */
const TONES = {
    any: { saturation: [0, 100], lightness: [5, 95] },
    pastel: { saturation: [45, 80], lightness: [78, 90] },
    vivid: { saturation: [75, 100], lightness: [45, 60] },
    dark: { saturation: [30, 80], lightness: [12, 30] },
};

const random = (min, max) => min + (crypto.getRandomValues(new Uint32Array(1))[0] / 2 ** 32) * (max - min);

function hslToRgb(hue, saturation, lightness) {
    const s = saturation / 100;
    const l = lightness / 100;
    const k = (n) => (n + hue / 30) % 12;
    const a = s * Math.min(l, 1 - l);

    return [0, 8, 4].map((n) => Math.round((l - a * Math.max(-1, Math.min(k(n) - 3, 9 - k(n), 1))) * 255));
}

function format(hue, saturation, lightness, style) {
    const rgb = hslToRgb(hue, saturation, lightness);

    if (style === 'rgb') {
        return `rgb(${rgb.join(' ')})`;
    }

    if (style === 'hsl') {
        return `hsl(${Math.round(hue)} ${Math.round(saturation)}% ${Math.round(lightness)}%)`;
    }

    return `#${rgb.map((channel) => channel.toString(16).padStart(2, '0')).join('')}`;
}

export function transform(input, { count, format: style, tone }) {
    const range = TONES[tone] ?? TONES.any;
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);
    const colors = Array.from({ length: total }, () => format(random(0, 360), random(...range.saturation), random(...range.lightness), style));

    return { output: colors.join('\n'), preview: { groups: [{ label: '', colors }] } };
}

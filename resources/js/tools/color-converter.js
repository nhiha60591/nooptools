/**
 * Converts between HEX, RGB, HSL and OKLCH. Internally every color is
 * sRGB channels in 0–255 plus alpha in 0–1.
 */

const clamp = (value, min, max) => Math.min(Math.max(value, min), max);
const round = (value, digits = 0) => Number(value.toFixed(digits));

function parseNumber(token, scale) {
    return token.endsWith('%') ? (parseFloat(token) / 100) * scale : parseFloat(token);
}

function parseAlpha(token) {
    return token === undefined ? 1 : clamp(parseNumber(token, 1), 0, 1);
}

function hslToRgb(hue, saturation, lightness) {
    const s = saturation / 100;
    const l = lightness / 100;
    const k = (n) => (n + hue / 30) % 12;
    const a = s * Math.min(l, 1 - l);
    const channel = (n) => l - a * Math.max(-1, Math.min(k(n) - 3, 9 - k(n), 1));

    return [channel(0) * 255, channel(8) * 255, channel(4) * 255];
}

function rgbToHsl(red, green, blue) {
    const [r, g, b] = [red / 255, green / 255, blue / 255];
    const max = Math.max(r, g, b);
    const min = Math.min(r, g, b);
    const lightness = (max + min) / 2;
    const delta = max - min;

    if (delta === 0) {
        return [0, 0, lightness * 100];
    }

    const saturation = delta / (1 - Math.abs(2 * lightness - 1));
    let hue;

    if (max === r) {
        hue = ((g - b) / delta) % 6;
    } else if (max === g) {
        hue = (b - r) / delta + 2;
    } else {
        hue = (r - g) / delta + 4;
    }

    return [(hue * 60 + 360) % 360, saturation * 100, lightness * 100];
}

const toLinear = (value) => (value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4);
const fromLinear = (value) => (value <= 0.0031308 ? value * 12.92 : 1.055 * value ** (1 / 2.4) - 0.055);

function oklchToRgb(lightness, chroma, hue) {
    const radians = (hue * Math.PI) / 180;
    const a = chroma * Math.cos(radians);
    const b = chroma * Math.sin(radians);

    const l = (lightness + 0.3963377774 * a + 0.2158037573 * b) ** 3;
    const m = (lightness - 0.1055613458 * a - 0.0638541728 * b) ** 3;
    const s = (lightness - 0.0894841775 * a - 1.291485548 * b) ** 3;

    return [
        4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s,
        -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s,
        -0.0041960863 * l - 0.7034186147 * m + 1.707614701 * s,
    ].map((channel) => clamp(fromLinear(channel), 0, 1) * 255);
}

function rgbToOklch(red, green, blue) {
    const [r, g, b] = [red, green, blue].map((channel) => toLinear(channel / 255));

    const l = Math.cbrt(0.4122214708 * r + 0.5363015264 * g + 0.0514459929 * b);
    const m = Math.cbrt(0.2119034982 * r + 0.6806995451 * g + 0.1073969566 * b);
    const s = Math.cbrt(0.0883024619 * r + 0.2817188376 * g + 0.6299787005 * b);

    const lightness = 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s;
    const a = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
    const bAxis = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;
    const chroma = Math.sqrt(a * a + bAxis * bAxis);
    const hue = chroma < 1e-4 ? 0 : ((Math.atan2(bAxis, a) * 180) / Math.PI + 360) % 360;

    return [lightness, chroma, hue];
}

export function parseColor(input) {
    const text = input.trim().toLowerCase();
    const hex = /^#?([0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/.exec(text);

    if (hex) {
        let digits = hex[1];

        if (digits.length <= 4) {
            digits = [...digits].map((digit) => digit + digit).join('');
        }

        const values = digits.match(/../g).map((pair) => parseInt(pair, 16));

        return { rgb: values.slice(0, 3), alpha: values.length === 4 ? values[3] / 255 : 1 };
    }

    const functional = /^(rgba?|hsla?|oklch)\(([^)]*)\)$/.exec(text);

    if (!functional) {
        return null;
    }

    const [name, body] = [functional[1], functional[2]];
    const [channels, alphaToken] = body.includes('/') ? body.split('/') : [body, undefined];
    const parts = channels.trim().split(/[\s,]+/).filter(Boolean);
    const alpha = parseAlpha(alphaToken?.trim() ?? (parts.length === 4 ? parts.pop() : undefined));

    if (parts.length !== 3 || parts.some((part) => Number.isNaN(parseFloat(part)))) {
        return null;
    }

    if (name.startsWith('rgb')) {
        return { rgb: parts.map((part) => clamp(parseNumber(part, 255), 0, 255)), alpha };
    }

    if (name.startsWith('hsl')) {
        return { rgb: hslToRgb(parseFloat(parts[0]), parseFloat(parts[1]), parseFloat(parts[2])), alpha };
    }

    return { rgb: oklchToRgb(parseNumber(parts[0], 1), parseNumber(parts[1], 0.4), parseFloat(parts[2])), alpha };
}

export function transform(input, options, { t }) {
    const color = parseColor(input);

    if (!color) {
        throw new Error(t('invalid'));
    }

    const [red, green, blue] = color.rgb.map((channel) => Math.round(channel));
    const alpha = round(color.alpha, 3);
    const hasAlpha = alpha < 1;
    const [hue, saturation, lightness] = rgbToHsl(red, green, blue);
    const [okLightness, okChroma, okHue] = rgbToOklch(red, green, blue);

    const hex =
        '#' +
        [red, green, blue, ...(hasAlpha ? [Math.round(alpha * 255)] : [])]
            .map((channel) => channel.toString(16).padStart(2, '0'))
            .join('');
    const alphaSuffix = hasAlpha ? ` / ${alpha}` : '';
    const rgb = `rgb(${red} ${green} ${blue}${alphaSuffix})`;

    return {
        output: [
            `HEX: ${hex}`,
            `RGB: ${rgb}`,
            `HSL: hsl(${round(hue, 1)} ${round(saturation, 1)}% ${round(lightness, 1)}%${alphaSuffix})`,
            `OKLCH: oklch(${round(okLightness * 100, 2)}% ${round(okChroma, 4)} ${round(okHue, 2)}${alphaSuffix})`,
        ].join('\n'),
        preview: { color: rgb },
    };
}

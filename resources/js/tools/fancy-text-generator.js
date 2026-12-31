/**
 * Text in styles made of Unicode look-alike characters, for places without
 * formatting such as social media bios. Accents are kept as combining marks.
 */
const at = (start) => (index) => String.fromCodePoint(start + index);

/** A style from the first code points of its capitals, small letters and digits; "exceptions" are letters Unicode encoded earlier. */
function alphabet(upper, lower, digits = null, exceptions = {}) {
    return (char) => {
        if (exceptions[char]) {
            return exceptions[char];
        }

        if (char >= 'A' && char <= 'Z') {
            return at(upper)(char.charCodeAt(0) - 65);
        }

        if (char >= 'a' && char <= 'z') {
            return at(lower)(char.charCodeAt(0) - 97);
        }

        return digits !== null && char >= '0' && char <= '9' ? at(digits)(Number(char)) : null;
    };
}

const SCRIPT = { B: 'ℬ', E: 'ℰ', F: 'ℱ', H: 'ℋ', I: 'ℐ', L: 'ℒ', M: 'ℳ', R: 'ℛ', e: 'ℯ', g: 'ℊ', o: 'ℴ' };
const FRAKTUR = { C: 'ℭ', H: 'ℌ', I: 'ℑ', R: 'ℜ', Z: 'ℨ' };
const DOUBLE = { C: 'ℂ', H: 'ℍ', N: 'ℕ', P: 'ℙ', Q: 'ℚ', R: 'ℝ', Z: 'ℤ' };

const circledLetters = alphabet(0x24b6, 0x24d0, null, { 0: '⓪' });

const UPSIDE_DOWN = Object.fromEntries(
    [...'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789.,?!\'"()[]{}<>&_'].map((char, index) => [
        char,
        [...'ɐqɔpǝɟƃɥᴉɾʞlɯuodbɹsʇnʌʍxʎz∀ꓭƆꓷƎℲ⅁HIſꓘ˥WNOԀꝹꓤS⊥∩ΛMX⅄Z0ƖᄅƐㄣϛ9ㄥ86˙\'¿¡,„)(][}{><⅋‾'][index],
    ]),
);

/** Style name (a label key) → character map. A map returns null for characters it has no version of. */
export const STYLES = {
    bold: alphabet(0x1d400, 0x1d41a, 0x1d7ce),
    italic: alphabet(0x1d434, 0x1d44e, null, { h: 'ℎ' }),
    bold_italic: alphabet(0x1d468, 0x1d482),
    sans_bold: alphabet(0x1d5d4, 0x1d5ee, 0x1d7ec),
    sans_italic: alphabet(0x1d608, 0x1d622),
    script: alphabet(0x1d49c, 0x1d4b6, null, SCRIPT),
    bold_script: alphabet(0x1d4d0, 0x1d4ea),
    gothic: alphabet(0x1d504, 0x1d51e, null, FRAKTUR),
    double_struck: alphabet(0x1d538, 0x1d552, 0x1d7d8, DOUBLE),
    monospace: alphabet(0x1d670, 0x1d68a, 0x1d7f6),
    circled: (char) => circledLetters(char) ?? (char >= '1' && char <= '9' ? at(0x2460)(Number(char) - 1) : null),
    squared: (char) => (/^[a-z]$/i.test(char) ? at(0x1f130)(char.toUpperCase().charCodeAt(0) - 65) : null),
    wide: (char) => (char === ' ' ? '\u3000' : char >= '!' && char <= '~' ? at(0xff01)(char.charCodeAt(0) - 33) : null),
};

/** Restyle each letter and put its accents back on top. */
export function restyle(text, style) {
    return Array.from(new Intl.Segmenter('en', { granularity: 'grapheme' }).segment(text), ({ segment }) => {
        const [base, ...marks] = segment.normalize('NFD');
        const styled = style(base);

        return styled === null ? segment : styled + marks.join('');
    }).join('');
}

const withMark = (mark) => (text) => Array.from(new Intl.Segmenter('en', { granularity: 'grapheme' }).segment(text), ({ segment }) => (segment.trim() === '' && segment !== ' ' ? segment : segment + mark)).join('');

/** Each line is turned around, so it reads right when the screen is upside down. */
function upsideDown(text) {
    return text
        .split('\n')
        .map((line) => Array.from(line.normalize('NFC'), (char) => UPSIDE_DOWN[char] ?? char).reverse().join(''))
        .join('\n');
}

export function fancyTexts(text) {
    return [
        ...Object.entries(STYLES).map(([name, style]) => [name, restyle(text, style)]),
        ['strikethrough', withMark('\u0336')(text)],
        ['underline', withMark('\u0332')(text)],
        ['upside_down', upsideDown(text)],
    ];
}

export function transform(input, options, { t }) {
    const items = fancyTexts(input).map(([name, text]) => ({ label: t(name), text }));

    return {
        output: items.map(({ label, text }) => `${label}:\n${text}`).join('\n\n'),
        preview: { items, copy: t('copy'), copied: t('copied') },
    };
}

/** One button per style, which copies that style only. */
export function renderPreview(container, preview) {
    const buttons = (preview?.items ?? []).map(({ label, text }) => {
        const button = Object.assign(document.createElement('button'), { type: 'button', className: 'fancy-item' });
        const heading = Object.assign(document.createElement('span'), { className: 'fancy-label', textContent: label });
        const action = Object.assign(document.createElement('span'), { className: 'fancy-action', textContent: preview.copy });
        const sample = Object.assign(document.createElement('span'), { className: 'fancy-text', textContent: text, dir: 'auto' });

        heading.append(action);
        button.append(heading, sample);
        button.addEventListener('click', async () => {
            await navigator.clipboard.writeText(text);
            action.textContent = preview.copied;
            setTimeout(() => (action.textContent = preview.copy), 1500);
        });

        return button;
    });

    container.replaceChildren(...buttons);
}

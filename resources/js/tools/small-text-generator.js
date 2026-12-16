/**
 * Small text with Unicode look-alike letters: small caps, superscript and subscript.
 * Letters without a small form are kept as they are.
 */
const LATIN = 'abcdefghijklmnopqrstuvwxyz';

const map = (from, to) => Object.fromEntries([...from].map((char, index) => [char, [...to][index]]));

const SMALL_CAPS = map(LATIN, 'ᴀʙᴄᴅᴇꜰɢʜɪᴊᴋʟᴍɴᴏᴘǫʀꜱᴛᴜᴠᴡxʏᴢ');
const SUPERSCRIPT = { ...map(LATIN, 'ᵃᵇᶜᵈᵉᶠᵍʰⁱʲᵏˡᵐⁿᵒᵖᑫʳˢᵗᵘᵛʷˣʸᶻ'), ...map('0123456789+-=()', '⁰¹²³⁴⁵⁶⁷⁸⁹⁺⁻⁼⁽⁾') };
const SUBSCRIPT = { ...map('aehijklmnoprstuvx', 'ₐₑₕᵢⱼₖₗₘₙₒₚᵣₛₜᵤᵥₓ'), ...map('0123456789+-=()', '₀₁₂₃₄₅₆₇₈₉₊₋₌₍₎') };

const convert = (text, table) => [...text].map((char) => table[char.toLowerCase()] ?? char).join('');

export function transform(input, options, { t }) {
    return [
        `${t('small_caps')}:\n${convert(input, SMALL_CAPS)}`,
        `${t('superscript')}:\n${convert(input, SUPERSCRIPT)}`,
        `${t('subscript')}:\n${convert(input, SUBSCRIPT)}`,
    ].join('\n\n');
}

/**
 * Encodes text as HTML entities and decodes every named and numeric entity.
 */
const SPECIAL = { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' };

/** Common characters with a name that is easier to read than their number. */
const NAMED = {
    '\u00A0': 'nbsp', '©': 'copy', '®': 'reg', '™': 'trade', '€': 'euro', '£': 'pound', '¥': 'yen', '¢': 'cent', '°': 'deg', '±': 'plusmn',
    '×': 'times', '÷': 'divide', '…': 'hellip', '–': 'ndash', '—': 'mdash', '‘': 'lsquo', '’': 'rsquo', '“': 'ldquo', '”': 'rdquo', '•': 'bull',
    '·': 'middot', '«': 'laquo', '»': 'raquo', '←': 'larr', '→': 'rarr', '↑': 'uarr', '↓': 'darr', '§': 'sect', '¶': 'para',
};

export function encode(text, encodeAll) {
    const special = text.replace(/[&<>"']/g, (char) => SPECIAL[char]);

    return encodeAll ? special.replace(/[^\u0000-\u007F]/gu, (char) => (NAMED[char] ? `&${NAMED[char]};` : `&#${char.codePointAt(0)};`)) : special;
}

/** The browser's own HTML parser knows every entity. A textarea never runs or loads what it is given. */
export function decode(text) {
    const area = document.createElement('textarea');

    return text.replace(/&(?:#\d+|#x[\da-f]+|[a-z][\da-z]*);?/gi, (entity) => {
        area.innerHTML = entity;

        return area.value;
    });
}

export function transform(input, { mode, encode_all: encodeAll }) {
    return mode === 'decode' ? decode(input) : encode(input, encodeAll);
}

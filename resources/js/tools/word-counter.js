const WORDS_PER_MINUTE = 200;

/**
 * Counts with Intl.Segmenter, so languages without spaces (Japanese,
 * Chinese) and accented text (Vietnamese) are counted correctly.
 */
function countSegments(text, locale, granularity, predicate) {
    let total = 0;

    for (const segment of new Intl.Segmenter(locale, { granularity }).segment(text)) {
        if (predicate(segment)) {
            total++;
        }
    }

    return total;
}

export function transform(input, options, { locale, t }) {
    const number = new Intl.NumberFormat(locale);
    const words = countSegments(input, locale, 'word', (segment) => segment.isWordLike);
    const characters = countSegments(input, locale, 'grapheme', () => true);
    const charactersWithoutSpaces = countSegments(input, locale, 'grapheme', (segment) => !/^\s+$/.test(segment.segment));
    const sentences = countSegments(input, locale, 'sentence', (segment) => segment.segment.trim() !== '');
    const paragraphs = input.split(/\n\s*\n/).filter((paragraph) => paragraph.trim() !== '').length;
    const lines = input.split(/\r\n|\r|\n/).length;
    const minutes = Math.max(1, Math.ceil(words / WORDS_PER_MINUTE));

    return [
        `${t('words')}: ${number.format(words)}`,
        `${t('characters')}: ${number.format(characters)}`,
        `${t('characters_no_spaces')}: ${number.format(charactersWithoutSpaces)}`,
        `${t('sentences')}: ${number.format(sentences)}`,
        `${t('paragraphs')}: ${number.format(paragraphs)}`,
        `${t('lines')}: ${number.format(lines)}`,
        `${t('reading_time')}: ${t('minutes', { count: number.format(minutes) })}`,
    ].join('\n');
}

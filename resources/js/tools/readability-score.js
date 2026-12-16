/**
 * Flesch Reading Ease and Flesch-Kincaid Grade Level for English text.
 * Syllables are estimated from vowel groups, the usual approach of these formulas.
 */
function syllables(word) {
    const letters = word.toLowerCase().replace(/[^a-z]/g, '');

    if (letters.length <= 3) {
        return 1;
    }

    const trimmed = letters.replace(/(?:[^laeiouy]es|ed|[^laeiouy]e)$/, '').replace(/^y/, '');

    return Math.max(1, (trimmed.match(/[aeiouy]{1,2}/g) ?? []).length);
}

const BANDS = [[90, 'very_easy'], [80, 'easy'], [70, 'fairly_easy'], [60, 'standard'], [50, 'fairly_difficult'], [30, 'difficult'], [-Infinity, 'very_difficult']];

export function transform(input, options, { t }) {
    const words = input.match(/[A-Za-z]+(?:['’][A-Za-z]+)*/g) ?? [];
    const sentences = Math.max(1, (input.match(/[.!?]+(?=\s|$)/g) ?? []).length);

    if (words.length === 0) {
        throw new Error(t('no_words'));
    }

    const syllableCount = words.reduce((total, word) => total + syllables(word), 0);
    const wordsPerSentence = words.length / sentences;
    const syllablesPerWord = syllableCount / words.length;
    const ease = 206.835 - 1.015 * wordsPerSentence - 84.6 * syllablesPerWord;
    const grade = 0.39 * wordsPerSentence + 11.8 * syllablesPerWord - 15.59;
    const band = BANDS.find(([minimum]) => ease >= minimum)[1];

    return [
        `${t('reading_ease')}: ${ease.toFixed(1)} (${t(band)})`,
        `${t('grade_level')}: ${Math.max(0, grade).toFixed(1)}`,
        '',
        `${t('sentences')}: ${sentences}`,
        `${t('words')}: ${words.length}`,
        `${t('syllables')}: ${syllableCount}`,
        `${t('words_per_sentence')}: ${wordsPerSentence.toFixed(1)}`,
        `${t('syllables_per_word')}: ${syllablesPerWord.toFixed(2)}`,
    ].join('\n');
}

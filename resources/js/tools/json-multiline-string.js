/**
 * Turn multi-line text into one JSON string literal ("encode"), or a JSON
 * string literal back into the original text ("decode").
 */
export function transform(input, { mode, wrap_quotes: wrapQuotes }, { t }) {
    if (mode === 'decode') {
        const text = input.trim();
        const literal = text.startsWith('"') ? text : `"${text}"`;

        try {
            const value = JSON.parse(literal);

            if (typeof value !== 'string') {
                throw new Error();
            }

            return value;
        } catch {
            throw new Error(t('invalid'));
        }
    }

    const encoded = JSON.stringify(input);

    return wrapQuotes ? encoded : encoded.slice(1, -1);
}

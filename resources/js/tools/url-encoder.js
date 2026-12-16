/**
 * Encodes or decodes each line separately, so a list of values stays a list.
 */
export function transform(input, { mode, scope }, { t }) {
    const encode = scope === 'full' ? encodeURI : encodeURIComponent;
    const decode = scope === 'full' ? decodeURI : (text) => decodeURIComponent(text.replace(/\+/g, '%20'));

    return input
        .split('\n')
        .map((line, index) => {
            try {
                return mode === 'decode' ? decode(line) : encode(line);
            } catch {
                throw new Error(t('invalid', { line: index + 1 }));
            }
        })
        .join('\n');
}

/**
 * Parse XML with the browser's DOMParser. Returns the document, or throws
 * with only the useful part of the browser's error ("line 1 at column 10: …").
 *
 * @param {string} input
 * @returns {Document}
 */
export function parseXmlDocument(input) {
    const parsed = new DOMParser().parseFromString(input, 'application/xml');
    const failure = parsed.querySelector('parsererror');

    if (!failure) {
        return parsed;
    }

    const text = failure.textContent.replace(/\s+/g, ' ');
    const detail = /error on (line \d+ at column \d+: .*?)(?:Below is a rendering|$)/.exec(text)?.[1] ?? text;

    throw new Error(detail.trim());
}

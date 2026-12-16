import { marked } from 'marked';

/**
 * The preview is rendered in a sandboxed iframe without scripts, so raw HTML
 * inside the Markdown cannot run code on this site.
 */
export function transform(input) {
    const html = marked.parse(input, { async: false, gfm: true });

    return { output: html.trimEnd(), preview: { html } };
}

export function extension() {
    return 'html';
}

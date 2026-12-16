import beautify from 'js-beautify';

/**
 * Beautify the HTML and show it rendered. The preview iframe is sandboxed
 * without scripts, so pasted JavaScript never runs.
 */
export function transform(input, { indent }) {
    const output = beautify.html(input, {
        indent_size: indent === 'tab' ? 1 : Number(indent),
        indent_char: indent === 'tab' ? '\t' : ' ',
        indent_with_tabs: indent === 'tab',
        end_with_newline: false,
        preserve_newlines: true,
        max_preserve_newlines: 2,
    });

    return { output, preview: { html: input } };
}

export function extension() {
    return 'html';
}

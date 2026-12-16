import beautify from 'js-beautify';

const EXTENSIONS = { html: 'html', css: 'css', javascript: 'js' };

export function transform(input, { language, indent }) {
    const options = {
        indent_size: indent === 'tab' ? 1 : Number(indent),
        indent_char: indent === 'tab' ? '\t' : ' ',
        indent_with_tabs: indent === 'tab',
        end_with_newline: false,
        preserve_newlines: true,
        max_preserve_newlines: 2,
    };

    if (language === 'css') {
        return beautify.css(input, options);
    }

    if (language === 'javascript') {
        return beautify.js(input, options);
    }

    return beautify.html(input, options);
}

export function extension({ language }) {
    return EXTENSIONS[language] ?? 'txt';
}

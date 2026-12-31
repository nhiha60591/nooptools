import { minifyCss, minifyHtml, minifyJs } from '../lib/minify.js';

const EXTENSIONS = { html: 'html', css: 'css', javascript: 'js' };

export function transform(input, { language }, { t }) {
    if (language === 'css') {
        return minifyCss(input);
    }

    if (language === 'javascript') {
        try {
            return minifyJs(input);
        } catch (error) {
            throw new Error(`${t('invalid_javascript')}: ${error.message}`);
        }
    }

    return minifyHtml(input);
}

export function extension({ language }) {
    return `min.${EXTENSIONS[language] ?? 'txt'}`;
}

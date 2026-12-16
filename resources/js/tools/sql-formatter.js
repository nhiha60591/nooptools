import { format } from 'sql-formatter';

export function transform(input, { dialect, keyword_case: keywordCase, indent }, { t }) {
    try {
        return format(input, {
            language: dialect,
            keywordCase,
            tabWidth: indent === 'tab' ? 4 : Number(indent),
            useTabs: indent === 'tab',
        });
    } catch (error) {
        throw new Error(`${t('invalid')}: ${error.message}`);
    }
}

export function extension() {
    return 'sql';
}

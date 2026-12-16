import { parseXmlDocument, xmlElementToValue } from '../lib/xml.js';
import { transform as formatXml } from './xml-formatter.js';

export { collapseAll, expandAll, renderPreview, search } from '../lib/json-tree.js';

/**
 * Show XML as a tree: attributes appear as "@name" and mixed text as "#text".
 */
export function transform(input, options, { t }) {
    let root;

    try {
        root = parseXmlDocument(input).documentElement;
    } catch (error) {
        throw new Error(`${t('invalid')}: ${error.message}`);
    }

    return {
        output: formatXml(input, options, { t }),
        preview: { data: { [root.nodeName]: xmlElementToValue(root) } },
    };
}

export function extension() {
    return 'xml';
}

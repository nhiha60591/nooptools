import { formatBytes, imageSize } from '../lib/text.js';

/**
 * The input is the picked image as a data URL (read in the browser by the workspace).
 */
export async function transform(input, { format }, { t }) {
    const match = /^data:([^;,]+)?(?:;[^,]*)?;base64,(.*)$/s.exec(input.trim());

    if (!match) {
        throw new Error(t('invalid'));
    }

    const [dataUrl, mime = 'application/octet-stream', base64] = [input.trim(), match[1], match[2]];
    const bytes = Math.floor((base64.length * 3) / 4) - (base64.endsWith('==') ? 2 : base64.endsWith('=') ? 1 : 0);
    const { width, height } = await imageSize(dataUrl).catch(() => ({ width: 0, height: 0 }));

    const outputs = {
        data_url: dataUrl,
        base64,
        css: `background-image: url("${dataUrl}");`,
        html: `<img src="${dataUrl}" width="${width}" height="${height}" alt="" />`,
        markdown: `![](${dataUrl})`,
    };

    return {
        output: outputs[format] ?? dataUrl,
        preview: { src: dataUrl, details: [mime, width ? `${width} × ${height}` : null, formatBytes(bytes)].filter(Boolean).join(' · ') },
    };
}

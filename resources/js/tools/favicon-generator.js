/**
 * Makes every icon a website needs from one image: favicon.ico, PNG icons, a web
 * manifest and the HTML that links them. Download gives them in one ZIP.
 */
import { createCanvas, dataUrlBytes, decodeImage } from '../lib/image.js';
import { base64ToBytes, formatBytes } from '../lib/text.js';
import { pack, zip } from '../lib/zip.js';

const ICO_SIZES = [16, 32, 48];

const PNG_FILES = [
    { name: 'favicon-16x16.png', size: 16 },
    { name: 'favicon-32x32.png', size: 32 },
    { name: 'apple-touch-icon.png', size: 180 },
    { name: 'icon-192.png', size: 192 },
    { name: 'icon-512.png', size: 512 },
];

const HTML = `<link rel="icon" href="/favicon.ico" sizes="48x48">
<link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
<link rel="apple-touch-icon" href="/apple-touch-icon.png">
<link rel="manifest" href="/site.webmanifest">`;

/** ZIP of the last result, for downloadBlob(). */
let archive = null;

/** An .ico file holding PNG images, which every current browser reads. */
export function ico(images) {
    let offset = 6 + 16 * images.length;

    const entries = images.map(({ size, bytes }) => {
        const entry = pack([[1, size % 256], [1, size % 256], [1, 0], [1, 0], [2, 1], [2, 32], [4, bytes.length], [4, offset]]);

        offset += bytes.length;

        return entry;
    });

    return [pack([[2, 0], [2, 1], [2, images.length]]), ...entries, ...images.map(({ bytes }) => bytes)];
}

/** The whole image, centered in a square. Halving first keeps small icons sharp. */
function drawIcon(image, size, background) {
    let source = image;
    let [width, height] = [image.naturalWidth, image.naturalHeight];
    const scale = size / Math.max(width, height);
    const [targetWidth, targetHeight] = [width * scale, height * scale];

    while (width / 2 >= targetWidth && height / 2 >= targetHeight && width > 2 && height > 2) {
        const { canvas, context } = createCanvas(Math.round(width / 2), Math.round(height / 2));

        context.drawImage(source, 0, 0, canvas.width, canvas.height);
        [source, width, height] = [canvas, canvas.width, canvas.height];
    }

    const { canvas, context } = createCanvas(size, size, background);

    context.drawImage(source, (size - targetWidth) / 2, (size - targetHeight) / 2, targetWidth, targetHeight);

    return canvas.toDataURL('image/png');
}

const bytesOf = (dataUrl) => base64ToBytes(dataUrl.slice(dataUrl.indexOf(',') + 1));

export async function transform(input, { transparent, background, site_name: siteName }, { t }) {
    const image = await decodeImage(input, t);
    const color = /^#[0-9a-f]{6}$/i.test(String(background)) ? background : '#ffffff';
    const fill = transparent ? null : color;
    const icons = PNG_FILES.map(({ name, size }) => ({ name, size, src: drawIcon(image, size, fill) }));
    const icoParts = ico(ICO_SIZES.map((size) => ({ size, bytes: bytesOf(drawIcon(image, size, fill)) })));
    const icoBytes = new Uint8Array(await new Blob(icoParts).arrayBuffer());

    const manifest = {
        name: String(siteName).trim(),
        icons: icons.filter(({ size }) => size >= 192).map(({ name, size }) => ({ src: `/${name}`, sizes: `${size}x${size}`, type: 'image/png' })),
        theme_color: color,
        background_color: color,
        display: 'browser',
    };

    if (manifest.name === '') {
        delete manifest.name;
    }

    const text = (value) => new TextEncoder().encode(value);

    archive = zip([
        { name: 'favicon.ico', bytes: icoBytes },
        ...icons.map(({ name, src }) => ({ name, bytes: bytesOf(src) })),
        { name: 'site.webmanifest', bytes: text(`${JSON.stringify(manifest, null, 2)}\n`) },
        { name: 'favicon.html', bytes: text(`${HTML}\n`) },
    ]);

    return {
        output: HTML,
        preview: {
            icons: [
                { name: 'favicon.ico', size: 48, src: `data:image/x-icon;base64,${btoa(String.fromCharCode(...icoBytes))}`, bytes: icoBytes.length },
                ...icons.map((icon) => ({ ...icon, bytes: dataUrlBytes(icon.src) })),
            ],
            small: Math.min(image.naturalWidth, image.naturalHeight) < 512 ? t('small_image', { size: `${image.naturalWidth} × ${image.naturalHeight}` }) : null,
            heading: t('html_heading'),
            html: HTML,
        },
    };
}

export function renderPreview(container, preview) {
    const make = (tag, className, children = []) => {
        const node = Object.assign(document.createElement(tag), { className });

        node.append(...children);

        return node;
    };

    if (!preview) {
        container.replaceChildren();

        return;
    }

    const list = make('ul', 'favicon-list', preview.icons.map(({ name, size, src, bytes }) => {
        const icon = Object.assign(document.createElement('img'), { src, alt: '', width: Math.min(size, 64), height: Math.min(size, 64) });

        return make('li', '', [make('span', 'favicon-icon', [icon]), make('span', 'favicon-name', [name]), make('span', 'favicon-size', [formatBytes(bytes)])]);
    }));

    const code = make('pre', 'favicon-html', [preview.html]);

    code.dir = 'ltr';
    container.replaceChildren(
        ...(preview.small ? [make('p', 'favicon-note', [preview.small])] : []),
        list,
        make('h3', 'favicon-heading', [preview.heading]),
        code,
    );
}

export function downloadBlob() {
    return { blob: archive, extension: 'zip' };
}

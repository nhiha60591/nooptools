import { encodeQr, QrCapacityError } from '../lib/qr.js';
import { clamp, color, qrDownloadBlob, renderQr } from '../lib/qr-render.js';

/**
 * Encode the input text as a QR code. The output is the SVG markup, or a PNG
 * data URL, and the preview shows the image; Download saves the image file.
 */
export async function transform(input, options, { t }) {
    const text = input.replace(/\r\n?/g, '\n').replace(/\n+$/, '');
    const logo = logoSource(options.logo, t);
    const style = {
        size: clamp(options.size, 64, 4096, 512),
        margin: clamp(options.margin, 0, 20, 4),
        foreground: color(options.foreground, '#000000', t),
        background: color(options.background, '#ffffff', t),
        transparent: options.transparent === true,
        dotStyle: options.dot_style,
        cornerStyle: options.corner_style,
        cornerDotStyle: options.corner_dot_style,
        logo,
        logoSize: clamp(options.logo_size, 10, 30, 22),
    };
    let qr;

    try {
        // A logo hides part of the code, so it always gets the strongest error correction.
        qr = encodeQr(text, logo ? 'high' : options.error_correction);
    } catch (exception) {
        if (exception instanceof QrCapacityError) {
            throw new Error(t('too_long', { limit: exception.limit.toLocaleString() }));
        }

        throw exception;
    }

    const image = await renderQr(qr, style, options.format);
    const details = [t('details', { version: qr.version, modules: qr.size + style.margin * 2 }), `${style.size} × ${style.size}`, image.size];

    return {
        output: image.output,
        preview: { src: image.src, details: (logo ? [...details, t('logo_level')] : details).join(' · ') },
    };
}

export const downloadBlob = qrDownloadBlob;

function logoSource(value, t) {
    const source = String(value ?? '');

    if (source === '') {
        return null;
    }

    if (!source.startsWith('data:image/')) {
        throw new Error(t('invalid_logo'));
    }

    return source;
}

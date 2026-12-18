import { encodeQr } from '../lib/qr.js';
import { clamp, color, qrDownloadBlob, renderQr } from '../lib/qr-render.js';
import { BANKS, cleanNote, MAX_NOTE_LENGTH, MAX_REFERENCE_LENGTH, vietQrPayload } from '../lib/vietqr.js';

/** Largest amount the amount field holds (13 digits). */
const MAX_AMOUNT = 9_999_999_999_999;

/**
 * Vietnam bank transfer QR code (NAPAS 247, see lib/vietqr.js) from the form: bank, account, type, and for a
 * dynamic code the amount and transaction ID, plus a note. Nothing is shown
 * until an account number is entered.
 */
export async function transform(input, options, { t, locale }) {
    const account = String(options.account ?? '').replace(/[\s.-]/g, '');

    if (account === '') {
        return { output: '', preview: null };
    }

    if (!/^[A-Za-z0-9]{1,19}$/.test(account)) {
        throw new Error(t('invalid_account'));
    }

    const bin = BANKS[options.bank];

    if (!bin) {
        throw new Error(t('invalid_bank'));
    }

    const dynamic = options.type === 'dynamic';
    const amount = Math.round(Number(options.amount) || 0);

    if (dynamic && (amount < 1 || amount > MAX_AMOUNT)) {
        throw new Error(t('invalid_amount'));
    }

    // The amount and transaction ID belong to one payment, so only a dynamic code carries them.
    const transactionId = dynamic ? String(options.transaction_id ?? '').trim() : '';

    if (!/^[A-Za-z0-9]{0,25}$/.test(transactionId)) {
        throw new Error(t('invalid_transaction_id', { max: MAX_REFERENCE_LENGTH }));
    }

    // Most banking apps only pass the note to the statement, so the transaction ID leads it.
    const note = [transactionId, cleanNote(options.note)].filter(Boolean).join(' ');

    if (note.length > MAX_NOTE_LENGTH) {
        throw new Error(t('note_too_long', { max: MAX_NOTE_LENGTH }));
    }

    const payload = vietQrPayload({ bin, account, amount, reference: transactionId, note, dynamic });
    const style = {
        size: clamp(options.size, 64, 4096, 512),
        margin: 4,
        foreground: color(options.foreground, '#000000', t),
        background: '#ffffff',
        transparent: false,
        dotStyle: options.dot_style,
        cornerStyle: options.corner_style,
        cornerDotStyle: options.corner_style,
        logo: null,
        logoSize: 0,
    };
    const image = await renderQr(encodeQr(payload, 'medium'), style, options.format);
    const price = dynamic ? new Intl.NumberFormat(locale, { style: 'currency', currency: 'VND' }).format(amount) : t('any_amount');

    return {
        output: image.output,
        preview: { src: image.src, details: [options.bank, account, price, note].filter(Boolean).join(' · ') },
    };
}

export const downloadBlob = qrDownloadBlob;

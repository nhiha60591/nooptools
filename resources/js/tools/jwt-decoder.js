import { base64ToBytes, decodeUtf8 } from '../lib/text.js';

function decodePart(part, name, t) {
    try {
        return JSON.parse(decodeUtf8(base64ToBytes(part)));
    } catch {
        throw new Error(t('invalid_part', { part: name }));
    }
}

function describeTime(seconds, locale) {
    const date = new Date(seconds * 1000);

    return new Intl.DateTimeFormat(locale, { dateStyle: 'medium', timeStyle: 'long' }).format(date);
}

export function transform(input, options, { locale, t }) {
    const parts = input.trim().replace(/^Bearer\s+/i, '').split('.');

    if (parts.length < 2 || parts.length > 3) {
        throw new Error(t('invalid'));
    }

    const header = decodePart(parts[0], t('header'), t);
    const payload = decodePart(parts[1], t('payload'), t);
    const claims = [];

    if (typeof payload.iat === 'number') {
        claims.push(`${t('issued_at')} (iat): ${describeTime(payload.iat, locale)}`);
    }

    if (typeof payload.nbf === 'number') {
        claims.push(`${t('not_before')} (nbf): ${describeTime(payload.nbf, locale)}`);
    }

    if (typeof payload.exp === 'number') {
        const status = payload.exp * 1000 < Date.now() ? t('expired') : t('not_expired');

        claims.push(`${t('expires_at')} (exp): ${describeTime(payload.exp, locale)} — ${status}`);
    }

    return [
        `// ${t('header')}`,
        JSON.stringify(header, null, 2),
        '',
        `// ${t('payload')}`,
        JSON.stringify(payload, null, 2),
        ...(claims.length > 0 ? ['', `// ${t('claims')}`, ...claims] : []),
        '',
        `// ${t('signature_note')}`,
    ].join('\n');
}

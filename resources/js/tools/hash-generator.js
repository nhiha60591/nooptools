import { md5 } from '../lib/md5.js';
import { toHex, utf8Bytes } from '../lib/text.js';

const SHA_ALGORITHMS = ['SHA-1', 'SHA-256', 'SHA-384', 'SHA-512'];

export async function transform(input, { uppercase }, { t }) {
    if (!globalThis.crypto?.subtle) {
        throw new Error(t('needs_https'));
    }

    const bytes = utf8Bytes(input);
    const digests = [['MD5', toHex(md5(bytes))]];

    for (const algorithm of SHA_ALGORITHMS) {
        const digest = new Uint8Array(await crypto.subtle.digest(algorithm, bytes));

        digests.push([algorithm, toHex(digest)]);
    }

    return digests.map(([name, hex]) => `${name}: ${uppercase ? hex.toUpperCase() : hex}`).join('\n');
}

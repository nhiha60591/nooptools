/**
 * MD5 (RFC 1321). Web Crypto does not offer MD5, so it is implemented here.
 * Only for checksums: MD5 is not safe for passwords or signatures.
 *
 * @param {Uint8Array} message
 * @returns {Uint8Array} 16-byte digest
 */
export function md5(message) {
    const shifts = [7, 12, 17, 22, 5, 9, 14, 20, 4, 11, 16, 23, 6, 10, 15, 21];
    const constants = Array.from({ length: 64 }, (_, index) => Math.floor(Math.abs(Math.sin(index + 1)) * 2 ** 32) >>> 0);

    const paddedLength = (((message.length + 8) >> 6) + 1) << 6;
    const buffer = new Uint8Array(paddedLength);
    buffer.set(message);
    buffer[message.length] = 0x80;

    const view = new DataView(buffer.buffer);
    const bitLength = message.length * 8;
    view.setUint32(paddedLength - 8, bitLength >>> 0, true);
    view.setUint32(paddedLength - 4, Math.floor(bitLength / 2 ** 32), true);

    let [a0, b0, c0, d0] = [0x67452301, 0xefcdab89, 0x98badcfe, 0x10325476];

    for (let offset = 0; offset < paddedLength; offset += 64) {
        let [a, b, c, d] = [a0, b0, c0, d0];

        for (let index = 0; index < 64; index++) {
            let f;
            let g;

            if (index < 16) {
                f = (b & c) | (~b & d);
                g = index;
            } else if (index < 32) {
                f = (d & b) | (~d & c);
                g = (5 * index + 1) % 16;
            } else if (index < 48) {
                f = b ^ c ^ d;
                g = (3 * index + 5) % 16;
            } else {
                f = c ^ (b | ~d);
                g = (7 * index) % 16;
            }

            const sum = (a + f + constants[index] + view.getUint32(offset + g * 4, true)) >>> 0;
            const shift = shifts[(index >> 4) * 4 + (index % 4)];

            a = d;
            d = c;
            c = b;
            b = (b + ((sum << shift) | (sum >>> (32 - shift)))) >>> 0;
        }

        a0 = (a0 + a) >>> 0;
        b0 = (b0 + b) >>> 0;
        c0 = (c0 + c) >>> 0;
        d0 = (d0 + d) >>> 0;
    }

    const digest = new Uint8Array(16);
    const digestView = new DataView(digest.buffer);
    [a0, b0, c0, d0].forEach((word, index) => digestView.setUint32(index * 4, word, true));

    return digest;
}

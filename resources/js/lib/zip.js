/**
 * Minimal ZIP writer: files are stored without compression, which suits
 * images that are already compressed.
 */
const CRC_TABLE = Uint32Array.from({ length: 256 }, (_, index) => {
    let value = index;

    for (let bit = 0; bit < 8; bit++) {
        value = value & 1 ? (value >>> 1) ^ 0xedb88320 : value >>> 1;
    }

    return value;
});

export function crc32(bytes) {
    let crc = 0xffffffff;

    for (const byte of bytes) {
        crc = (crc >>> 8) ^ CRC_TABLE[(crc ^ byte) & 0xff];
    }

    return (crc ^ 0xffffffff) >>> 0;
}

/** Little-endian fields given as [size in bytes, value]. */
export function pack(fields) {
    const bytes = new Uint8Array(fields.reduce((sum, [size]) => sum + size, 0));
    const view = new DataView(bytes.buffer);
    let offset = 0;

    for (const [size, value] of fields) {
        view[{ 1: 'setUint8', 2: 'setUint16', 4: 'setUint32' }[size]](offset, value, true);
        offset += size;
    }

    return bytes;
}

/** Fixed date (1 January 2020), so the same files always give the same ZIP. */
const DOS_DATE = ((2020 - 1980) << 9) | (1 << 5) | 1;

/**
 * @param {Array<{ name: string, bytes: Uint8Array }>} files  Names must be ASCII.
 * @returns {Blob}
 */
export function zip(files) {
    const chunks = [];
    const directory = [];
    let offset = 0;

    for (const { name, bytes } of files) {
        const encodedName = new TextEncoder().encode(name);
        const shared = [[2, 20], [2, 0], [2, 0], [2, 0], [2, DOS_DATE], [4, crc32(bytes)], [4, bytes.length], [4, bytes.length], [2, encodedName.length], [2, 0]];
        const header = pack([[4, 0x04034b50], ...shared]);

        chunks.push(header, encodedName, bytes);
        directory.push(pack([[4, 0x02014b50], [2, 20], ...shared, [2, 0], [2, 0], [2, 0], [4, 0], [4, offset]]), encodedName);
        offset += header.length + encodedName.length + bytes.length;
    }

    const directorySize = directory.reduce((sum, chunk) => sum + chunk.length, 0);
    const end = pack([[4, 0x06054b50], [2, 0], [2, 0], [2, files.length], [2, files.length], [4, directorySize], [4, offset], [2, 0]]);

    return new Blob([...chunks, ...directory, end], { type: 'application/zip' });
}

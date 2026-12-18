import { utf8Bytes } from './text.js';

/**
 * QR Code encoder (ISO/IEC 18004, model 2, versions 1–40).
 *
 * The text is encoded as one segment in the most compact mode it fits:
 * numeric, alphanumeric, or UTF-8 bytes. The smallest version that holds the
 * data at the chosen error correction level is used, and the mask with the
 * lowest penalty score is applied.
 */

/** Error correction levels, in table order, with their format-information bits. */
const LEVELS = { low: { index: 0, bits: 1 }, medium: { index: 1, bits: 0 }, quartile: { index: 2, bits: 3 }, high: { index: 3, bits: 2 } };

/** Error correction codewords per block, by level then version (index 0 unused). */
const ECC_CODEWORDS_PER_BLOCK = [
    [-1, 7, 10, 15, 20, 26, 18, 20, 24, 30, 18, 20, 24, 26, 30, 22, 24, 28, 30, 28, 28, 28, 28, 30, 30, 26, 28, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30],
    [-1, 10, 16, 26, 18, 24, 16, 18, 22, 22, 26, 30, 22, 22, 24, 24, 28, 28, 26, 26, 26, 26, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28, 28],
    [-1, 13, 22, 18, 26, 18, 24, 18, 22, 20, 24, 28, 26, 24, 20, 30, 24, 28, 28, 26, 30, 28, 30, 30, 30, 30, 28, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30],
    [-1, 17, 28, 22, 16, 22, 28, 26, 26, 24, 28, 24, 28, 22, 24, 24, 30, 28, 28, 26, 28, 30, 24, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30, 30],
];

/** Number of error correction blocks, by level then version (index 0 unused). */
const ECC_BLOCKS = [
    [-1, 1, 1, 1, 1, 1, 2, 2, 2, 2, 4, 4, 4, 4, 4, 6, 6, 6, 6, 7, 8, 8, 9, 9, 10, 12, 12, 12, 13, 14, 15, 16, 17, 18, 19, 19, 20, 21, 22, 24, 25],
    [-1, 1, 1, 1, 2, 2, 4, 4, 4, 5, 5, 5, 8, 9, 9, 10, 10, 11, 13, 14, 16, 17, 17, 18, 20, 21, 23, 25, 26, 28, 29, 31, 33, 35, 37, 38, 40, 43, 45, 47, 49],
    [-1, 1, 1, 2, 2, 4, 4, 6, 6, 8, 8, 8, 10, 12, 16, 12, 17, 16, 18, 21, 20, 23, 23, 25, 27, 29, 34, 34, 35, 38, 40, 43, 45, 48, 51, 53, 56, 59, 62, 65, 68],
    [-1, 1, 1, 2, 4, 4, 4, 5, 6, 8, 8, 11, 11, 16, 16, 18, 16, 19, 21, 25, 25, 25, 34, 30, 32, 35, 37, 40, 42, 45, 48, 51, 54, 57, 60, 63, 66, 70, 74, 77, 81],
];

const ALPHANUMERIC = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ $%*+-./:';

/** Encoding modes: indicator bits and character count bits for versions 1–9, 10–26 and 27–40. */
const MODES = {
    numeric: { indicator: 0x1, countBits: [10, 12, 14] },
    alphanumeric: { indicator: 0x2, countBits: [9, 11, 13] },
    byte: { indicator: 0x4, countBits: [8, 16, 16] },
};

/**
 * @param {string} text
 * @param {'low'|'medium'|'quartile'|'high'} level
 * @returns {{ version: number, size: number, mode: string, modules: boolean[][] }}
 */
export function encodeQr(text, level = 'medium') {
    const ecl = LEVELS[level] ?? LEVELS.medium;
    const segment = makeSegment(text);
    let version = 1;

    for (; version <= 40; version++) {
        if (segmentBits(segment, version) <= dataCodewords(version, ecl) * 8) {
            break;
        }
    }

    if (version > 40) {
        throw new QrCapacityError(maxBytes(ecl));
    }

    const qr = new Matrix(version);
    const codewords = addErrorCorrection(buildData(segment, version, ecl), version, ecl);

    qr.drawFunctionPatterns();
    qr.drawCodewords(codewords);

    let bestMask = 0;
    let bestPenalty = Infinity;

    for (let mask = 0; mask < 8; mask++) {
        qr.applyMask(mask);
        qr.drawFormatBits(ecl, mask);

        const penalty = qr.penalty();

        if (penalty < bestPenalty) {
            bestMask = mask;
            bestPenalty = penalty;
        }

        qr.applyMask(mask);
    }

    qr.applyMask(bestMask);
    qr.drawFormatBits(ecl, bestMask);

    return { version, size: qr.size, mode: segment.mode, modules: qr.modules };
}

/** Thrown when the text does not fit in a version 40 symbol; "limit" is the byte capacity at that level. */
export class QrCapacityError extends Error {
    constructor(limit) {
        super(`Text is too long for a QR code (limit ${limit} bytes).`);
        this.limit = limit;
    }
}

/** Largest number of UTF-8 bytes a version 40 symbol holds at the level. */
function maxBytes(ecl) {
    return Math.floor((dataCodewords(40, ecl) * 8 - 4 - MODES.byte.countBits[2]) / 8);
}

function makeSegment(text) {
    if (/^\d*$/.test(text)) {
        return { mode: 'numeric', count: text.length, bits: numericBits(text) };
    }

    if ([...text].every((character) => ALPHANUMERIC.includes(character))) {
        return { mode: 'alphanumeric', count: text.length, bits: alphanumericBits(text) };
    }

    const bytes = utf8Bytes(text);
    const bits = new BitBuffer();

    bytes.forEach((byte) => bits.append(byte, 8));

    return { mode: 'byte', count: bytes.length, bits };
}

function numericBits(text) {
    const bits = new BitBuffer();

    for (let index = 0; index < text.length; index += 3) {
        const group = text.slice(index, index + 3);

        bits.append(Number(group), group.length * 3 + 1);
    }

    return bits;
}

function alphanumericBits(text) {
    const bits = new BitBuffer();
    let index = 0;

    for (; index + 1 < text.length; index += 2) {
        bits.append(ALPHANUMERIC.indexOf(text[index]) * 45 + ALPHANUMERIC.indexOf(text[index + 1]), 11);
    }

    if (index < text.length) {
        bits.append(ALPHANUMERIC.indexOf(text[index]), 6);
    }

    return bits;
}

function countBits(mode, version) {
    return MODES[mode].countBits[version < 10 ? 0 : version < 27 ? 1 : 2];
}

/** Bits the segment needs in this version, or Infinity when its length does not fit the count field. */
function segmentBits(segment, version) {
    const lengthBits = countBits(segment.mode, version);

    return segment.count >= 2 ** lengthBits ? Infinity : 4 + lengthBits + segment.bits.length;
}

/** Data bit stream: segment, terminator, byte padding and pad codewords. */
function buildData(segment, version, ecl) {
    const capacity = dataCodewords(version, ecl) * 8;
    const bits = new BitBuffer();

    bits.append(MODES[segment.mode].indicator, 4);
    bits.append(segment.count, countBits(segment.mode, version));
    segment.bits.forEach((bit) => bits.push(bit));
    bits.append(0, Math.min(4, capacity - bits.length));
    bits.append(0, (8 - (bits.length % 8)) % 8);

    for (let pad = 0xec; bits.length < capacity; pad ^= 0xec ^ 0x11) {
        bits.append(pad, 8);
    }

    const bytes = new Array(capacity / 8).fill(0);

    bits.forEach((bit, index) => {
        bytes[index >>> 3] |= bit << (7 - (index & 7));
    });

    return bytes;
}

/** Split data into blocks, append Reed–Solomon codewords to each and interleave them. */
function addErrorCorrection(data, version, ecl) {
    const blockCount = ECC_BLOCKS[ecl.index][version];
    const eccLength = ECC_CODEWORDS_PER_BLOCK[ecl.index][version];
    const rawCodewords = Math.floor(rawDataModules(version) / 8);
    const shortBlocks = blockCount - (rawCodewords % blockCount);
    const shortBlockLength = Math.floor(rawCodewords / blockCount);
    const divisor = reedSolomonDivisor(eccLength);
    const blocks = [];

    for (let block = 0, offset = 0; block < blockCount; block++) {
        const length = shortBlockLength - eccLength + (block < shortBlocks ? 0 : 1);
        const blockData = data.slice(offset, offset + length);

        offset += length;

        const ecc = reedSolomonRemainder(blockData, divisor);

        if (block < shortBlocks) {
            blockData.push(0);
        }

        blocks.push([...blockData, ...ecc]);
    }

    const result = [];

    for (let index = 0; index < blocks[0].length; index++) {
        blocks.forEach((block, blockIndex) => {
            if (index !== shortBlockLength - eccLength || blockIndex >= shortBlocks) {
                result.push(block[index]);
            }
        });
    }

    return result;
}

/** Modules available for data and error correction codewords, remainder bits included. */
function rawDataModules(version) {
    let result = (16 * version + 128) * version + 64;

    if (version >= 2) {
        const alignCount = Math.floor(version / 7) + 2;

        result -= (25 * alignCount - 10) * alignCount - 55;

        if (version >= 7) {
            result -= 36;
        }
    }

    return result;
}

function dataCodewords(version, ecl) {
    return Math.floor(rawDataModules(version) / 8) - ECC_CODEWORDS_PER_BLOCK[ecl.index][version] * ECC_BLOCKS[ecl.index][version];
}

function alignmentPositions(version) {
    if (version === 1) {
        return [];
    }

    const count = Math.floor(version / 7) + 2;
    const step = Math.floor((version * 8 + count * 3 + 5) / (count * 4 - 4)) * 2;
    const positions = [6];

    for (let position = version * 4 + 10; positions.length < count; position -= step) {
        positions.splice(1, 0, position);
    }

    return positions;
}

function reedSolomonDivisor(degree) {
    const result = new Array(degree).fill(0);
    let root = 1;

    result[degree - 1] = 1;

    for (let step = 0; step < degree; step++) {
        for (let index = 0; index < degree; index++) {
            result[index] = gfMultiply(result[index], root);

            if (index + 1 < degree) {
                result[index] ^= result[index + 1];
            }
        }

        root = gfMultiply(root, 0x02);
    }

    return result;
}

function reedSolomonRemainder(data, divisor) {
    const result = new Array(divisor.length).fill(0);

    for (const byte of data) {
        const factor = byte ^ result.shift();

        result.push(0);
        divisor.forEach((coefficient, index) => {
            result[index] ^= gfMultiply(coefficient, factor);
        });
    }

    return result;
}

/** Multiply in GF(2^8) modulo x^8 + x^4 + x^3 + x^2 + 1. */
function gfMultiply(x, y) {
    let z = 0;

    for (let bit = 7; bit >= 0; bit--) {
        z = (z << 1) ^ ((z >>> 7) * 0x11d);
        z ^= ((y >>> bit) & 1) * x;
    }

    return z;
}

class BitBuffer extends Array {
    append(value, length) {
        for (let bit = length - 1; bit >= 0; bit--) {
            this.push((value >>> bit) & 1);
        }
    }
}

class Matrix {
    constructor(version) {
        this.version = version;
        this.size = version * 4 + 17;
        this.modules = Array.from({ length: this.size }, () => new Array(this.size).fill(false));
        this.reserved = Array.from({ length: this.size }, () => new Array(this.size).fill(false));
    }

    set(x, y, dark) {
        this.modules[y][x] = dark;
        this.reserved[y][x] = true;
    }

    drawFunctionPatterns() {
        for (let index = 0; index < this.size; index++) {
            this.set(6, index, index % 2 === 0);
            this.set(index, 6, index % 2 === 0);
        }

        this.drawFinder(3, 3);
        this.drawFinder(this.size - 4, 3);
        this.drawFinder(3, this.size - 4);

        const positions = alignmentPositions(this.version);
        const last = positions.length - 1;

        positions.forEach((x, i) => {
            positions.forEach((y, j) => {
                if (!((i === 0 && j === 0) || (i === 0 && j === last) || (i === last && j === 0))) {
                    this.drawAlignment(x, y);
                }
            });
        });

        this.drawFormatBits(LEVELS.medium, 0);
        this.drawVersion();
    }

    drawFinder(cx, cy) {
        for (let dy = -4; dy <= 4; dy++) {
            for (let dx = -4; dx <= 4; dx++) {
                const x = cx + dx;
                const y = cy + dy;
                const distance = Math.max(Math.abs(dx), Math.abs(dy));

                if (x >= 0 && x < this.size && y >= 0 && y < this.size) {
                    this.set(x, y, distance !== 2 && distance !== 4);
                }
            }
        }
    }

    drawAlignment(cx, cy) {
        for (let dy = -2; dy <= 2; dy++) {
            for (let dx = -2; dx <= 2; dx++) {
                this.set(cx + dx, cy + dy, Math.max(Math.abs(dx), Math.abs(dy)) !== 1);
            }
        }
    }

    drawFormatBits(ecl, mask) {
        const data = (ecl.bits << 3) | mask;
        let remainder = data;

        for (let step = 0; step < 10; step++) {
            remainder = (remainder << 1) ^ ((remainder >>> 9) * 0x537);
        }

        const bits = ((data << 10) | remainder) ^ 0x5412;
        const bit = (index) => ((bits >>> index) & 1) !== 0;

        for (let index = 0; index <= 5; index++) {
            this.set(8, index, bit(index));
        }

        this.set(8, 7, bit(6));
        this.set(8, 8, bit(7));
        this.set(7, 8, bit(8));

        for (let index = 9; index < 15; index++) {
            this.set(14 - index, 8, bit(index));
        }

        for (let index = 0; index < 8; index++) {
            this.set(this.size - 1 - index, 8, bit(index));
        }

        for (let index = 8; index < 15; index++) {
            this.set(8, this.size - 15 + index, bit(index));
        }

        this.set(8, this.size - 8, true);
    }

    drawVersion() {
        if (this.version < 7) {
            return;
        }

        let remainder = this.version;

        for (let step = 0; step < 12; step++) {
            remainder = (remainder << 1) ^ ((remainder >>> 11) * 0x1f25);
        }

        const bits = (this.version << 12) | remainder;

        for (let index = 0; index < 18; index++) {
            const dark = ((bits >>> index) & 1) !== 0;
            const a = this.size - 11 + (index % 3);
            const b = Math.floor(index / 3);

            this.set(a, b, dark);
            this.set(b, a, dark);
        }
    }

    /** Place codewords in the zigzag order: two-module columns, right to left, alternating up and down. */
    drawCodewords(codewords) {
        let bitIndex = 0;

        for (let right = this.size - 1; right >= 1; right -= 2) {
            if (right === 6) {
                right = 5;
            }

            for (let vertical = 0; vertical < this.size; vertical++) {
                for (let column = 0; column < 2; column++) {
                    const x = right - column;
                    const upward = ((right + 1) & 2) === 0;
                    const y = upward ? this.size - 1 - vertical : vertical;

                    if (!this.reserved[y][x] && bitIndex < codewords.length * 8) {
                        this.modules[y][x] = ((codewords[bitIndex >>> 3] >>> (7 - (bitIndex & 7))) & 1) !== 0;
                        bitIndex++;
                    }
                }
            }
        }
    }

    /** XOR the data modules with a mask pattern; applying it twice undoes it. */
    applyMask(mask) {
        const patterns = [
            (x, y) => (x + y) % 2 === 0,
            (x, y) => y % 2 === 0,
            (x) => x % 3 === 0,
            (x, y) => (x + y) % 3 === 0,
            (x, y) => (Math.floor(x / 3) + Math.floor(y / 2)) % 2 === 0,
            (x, y) => ((x * y) % 2) + ((x * y) % 3) === 0,
            (x, y) => (((x * y) % 2) + ((x * y) % 3)) % 2 === 0,
            (x, y) => (((x + y) % 2) + ((x * y) % 3)) % 2 === 0,
        ];
        const invert = patterns[mask];

        for (let y = 0; y < this.size; y++) {
            for (let x = 0; x < this.size; x++) {
                if (!this.reserved[y][x] && invert(x, y)) {
                    this.modules[y][x] = !this.modules[y][x];
                }
            }
        }
    }

    /** Penalty score of the current symbol (lower is easier to scan). */
    penalty() {
        const size = this.size;
        const lines = [];

        for (let index = 0; index < size; index++) {
            lines.push(this.modules[index]);
            lines.push(this.modules.map((row) => row[index]));
        }

        let result = 0;

        for (const line of lines) {
            for (let start = 0; start < size; ) {
                let end = start;

                while (end < size && line[end] === line[start]) {
                    end++;
                }

                if (end - start >= 5) {
                    result += end - start - 2;
                }

                start = end;
            }

            const text = line.map(Number).join('');

            for (const pattern of ['10111010000', '00001011101']) {
                for (let index = text.indexOf(pattern); index !== -1; index = text.indexOf(pattern, index + 1)) {
                    result += 40;
                }
            }
        }

        let dark = 0;

        for (let y = 0; y < size; y++) {
            for (let x = 0; x < size; x++) {
                const color = this.modules[y][x];

                dark += color ? 1 : 0;

                if (x < size - 1 && y < size - 1 && color === this.modules[y][x + 1] && color === this.modules[y + 1][x] && color === this.modules[y + 1][x + 1]) {
                    result += 3;
                }
            }
        }

        const total = size * size;

        return result + (Math.ceil(Math.abs(dark * 20 - total * 10) / total) - 1) * 10;
    }
}

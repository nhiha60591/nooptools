/**
 * VietQR payloads: the NAPAS 247 bank transfer QR format, built on the EMVCo
 * merchant-presented QR standard. Every value is a TLV field: a 2-digit ID,
 * a 2-digit length, then the value. The payload ends with a CRC16 checksum.
 */

/** NAPAS identifier of the VietQR scheme. */
const NAPAS_GUID = 'A000000727';

/** Service code for a transfer to an account number. */
const ACCOUNT_TRANSFER = 'QRIBFTTA';

/** Longest transfer note most banking apps accept. */
export const MAX_NOTE_LENGTH = 50;

/** Longest reference label (transaction ID) the EMVCo format allows. */
export const MAX_REFERENCE_LENGTH = 25;

/**
 * Bank identification numbers (BIN) of the banks and wallets that accept
 * VietQR transfers, keyed by the short name banking apps show; from the
 * VietQR bank list (api.vietqr.io/v2/banks, transferSupported = 1).
 */
export const BANKS = {
    Vietcombank: '970436',
    VietinBank: '970415',
    BIDV: '970418',
    Agribank: '970405',
    MBBank: '970422',
    Techcombank: '970407',
    ACB: '970416',
    VPBank: '970432',
    TPBank: '970423',
    Sacombank: '970403',
    HDBank: '970437',
    VIB: '970441',
    SHB: '970443',
    Eximbank: '970431',
    MSB: '970426',
    OCB: '970448',
    LPBank: '970449',
    SeABank: '970440',
    VietCapitalBank: '970454',
    SCB: '970429',
    ABBANK: '970425',
    BacABank: '970409',
    NamABank: '970428',
    PVcomBank: '970412',
    'PVcomBank Pay': '971133',
    VietABank: '970427',
    VietBank: '970433',
    NCB: '970419',
    PGBank: '970430',
    BaoVietBank: '970438',
    KienLongBank: '970452',
    SaigonBank: '970400',
    MBV: '970414',
    COOPBANK: '970446',
    CBBank: '970444',
    CAKE: '546034',
    Ubank: '546035',
    Timo: '963388',
    MoMo: '971025',
    ZaloPay: '971101',
    ShinhanBank: '970424',
    Woori: '970457',
    IndovinaBank: '970434',
    CIMB: '422589',
    KBank: '668888',
    KookminHN: '970462',
    KookminHCM: '970463',
};

/**
 * Build the VietQR payload text. A static code (point of initiation 11) holds
 * only the account, so the payer types the amount; a dynamic code (12) also
 * holds the amount. The reference (transaction ID) goes in the additional
 * data's reference label; the note is the transfer content banks show.
 *
 * @param {{ bin: string, account: string, amount?: number, reference?: string, note?: string, dynamic: boolean }} transfer
 * @returns {string}
 */
export function vietQrPayload({ bin, account, amount = 0, reference = '', note = '', dynamic }) {
    const additionalData = (reference ? field('05', reference) : '') + (note ? field('08', note) : '');
    const beneficiary = field('00', bin) + field('01', account);
    const merchantAccount = field('00', NAPAS_GUID) + field('01', beneficiary) + field('02', ACCOUNT_TRANSFER);
    const payload = [
        field('00', '01'),
        field('01', dynamic ? '12' : '11'),
        field('38', merchantAccount),
        field('53', '704'),
        dynamic ? field('54', String(amount)) : '',
        field('58', 'VN'),
        additionalData ? field('62', additionalData) : '',
        '6304',
    ].join('');

    return payload + crc16(payload);
}

/**
 * Banking apps only accept plain letters, digits and spaces in the note:
 * strip Vietnamese accents ("Thanh toán" → "Thanh toan") and drop the rest.
 */
export function cleanNote(note) {
    return String(note ?? '')
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .replace(/đ/g, 'd')
        .replace(/Đ/g, 'D')
        .replace(/[^A-Za-z0-9 ]+/g, ' ')
        .replace(/\s+/g, ' ')
        .trim();
}

function field(id, value) {
    if (value.length > 99) {
        throw new RangeError(`VietQR field ${id} is longer than 99 characters.`);
    }

    return id + String(value.length).padStart(2, '0') + value;
}

/** CRC-16/CCITT-FALSE (polynomial 0x1021, initial value 0xFFFF), as 4 uppercase hex digits. */
export function crc16(text) {
    let crc = 0xffff;

    for (const byte of new TextEncoder().encode(text)) {
        crc ^= byte << 8;

        for (let bit = 0; bit < 8; bit++) {
            crc = crc & 0x8000 ? ((crc << 1) ^ 0x1021) & 0xffff : (crc << 1) & 0xffff;
        }
    }

    return crc.toString(16).toUpperCase().padStart(4, '0');
}

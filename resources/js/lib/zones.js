/**
 * Time zone names. Browsers may still report a zone by its former name.
 */
const RENAMED = {
    'Asia/Saigon': 'Asia/Ho_Chi_Minh',
    'Asia/Calcutta': 'Asia/Kolkata',
    'Asia/Katmandu': 'Asia/Kathmandu',
    'Asia/Rangoon': 'Asia/Yangon',
    'Europe/Kiev': 'Europe/Kyiv',
    'America/Buenos_Aires': 'America/Argentina/Buenos_Aires',
};

/** The visitor's own time zone, by its current name. */
export function ownTimeZone() {
    const zone = Intl.DateTimeFormat().resolvedOptions().timeZone;

    return RENAMED[zone] ?? zone;
}

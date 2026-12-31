<?php

/*
| Per-tool content, keyed by the slug in config/tools.php.
| "labels" are passed to the tool's JavaScript module for its output text.
*/

return [

    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Validator Online',
        'description' => 'Format, validate, minify and sort JSON. Errors show the exact line and column.',
        'faq' => [
            ['question' => 'Is my JSON sent to a server?', 'answer' => 'No. Formatting and validation run entirely in your browser.'],
            ['question' => 'Can I minify JSON too?', 'answer' => 'Yes. Set Mode to Minify to remove all whitespace.'],
        ],
        'labels' => [
            'invalid' => 'Invalid JSON',
            'location' => 'line :line, column :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Online - Explore JSON as a Tree',
        'description' => 'View JSON as a collapsible tree. Search keys and values and copy the path of any node.',
        'faq' => [
            ['question' => 'Is my JSON sent to a server?', 'answer' => 'No. The JSON is parsed and drawn as a tree entirely in your browser.'],
            ['question' => 'How do I get the path to a value?', 'answer' => 'Click any row in the tree. Its path, such as $.users[0].name, appears under the tree with a button to copy it.'],
            ['question' => 'Can it open large files?', 'answer' => 'Yes. Only the first levels are drawn at first, and deeper levels are drawn when you open them, so big documents stay fast.'],
        ],
        'labels' => [
            'invalid' => 'Invalid JSON',
            'location' => 'line :line, column :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier Online',
        'description' => 'Pretty-print and validate XML with your choice of indentation.',
        'faq' => [
            ['question' => 'Does it validate my XML?', 'answer' => 'Yes. Your browser\'s XML parser checks the document and reports the first error.'],
            ['question' => 'Are comments and CDATA kept?', 'answer' => 'Yes. Comments, CDATA sections and processing instructions are kept as they are.'],
        ],
        'labels' => [
            'invalid' => 'Invalid XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier Online',
        'description' => 'Format SQL queries for MySQL, PostgreSQL, SQLite, SQL Server and Oracle.',
        'faq' => [
            ['question' => 'Which SQL dialects are supported?', 'answer' => 'Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) and Oracle PL/SQL.'],
            ['question' => 'Does it run my query?', 'answer' => 'No. The query is only reformatted in your browser and never executed.'],
        ],
        'labels' => [
            'invalid' => 'Could not format SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Online',
        'description' => 'Beautify minified or messy HTML, CSS and JavaScript code.',
        'faq' => [
            ['question' => 'Can it un-minify code?', 'answer' => 'Yes. Paste minified code and it is re-indented into readable lines.'],
            ['question' => 'Does it change how my code works?', 'answer' => 'No. Only whitespace and line breaks change.'],
        ],
        'labels' => [],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML & CSV Converter',
        'title' => 'Convert JSON to YAML, XML, CSV or TOML Online',
        'description' => 'Convert data between JSON, YAML, XML, CSV and TOML in any direction.',
        'faq' => [
            ['question' => 'How are nested objects written to CSV?', 'answer' => 'Each row must be an object. Nested values are written as JSON text in their cell.'],
            ['question' => 'How is XML mapped to JSON?', 'answer' => 'Attributes become keys starting with @, repeated elements become arrays, and mixed text goes into #text.'],
        ],
        'labels' => [
            'invalid_input' => 'Invalid input',
            'xml_unsupported' => 'XML input needs a browser with DOMParser.',
            'csv_needs_rows' => 'CSV output needs a list of objects, for example [{"id": 1}].',
            'row' => 'row :row',
            'toml_needs_table' => 'TOML output needs a JSON object at the top level, for example {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown to HTML',
        'title' => 'Markdown to HTML Converter with Live Preview',
        'description' => 'Convert GitHub-flavored Markdown to HTML and preview the result.',
        'faq' => [
            ['question' => 'Which Markdown flavor is used?', 'answer' => 'GitHub-flavored Markdown, including tables, task lists and fenced code blocks.'],
            ['question' => 'Is the preview safe?', 'answer' => 'Yes. The preview is shown in a sandbox where scripts cannot run.'],
        ],
        'labels' => [],
    ],

    'html-to-markdown' => [
        'name' => 'HTML to Markdown',
        'title' => 'HTML to Markdown Converter Online',
        'description' => 'Convert HTML to clean CommonMark or GitHub-flavored Markdown in your browser.',
        'faq' => [
            ['question' => 'What is the difference between CommonMark and GFM?', 'answer' => 'CommonMark is the strict Markdown standard. GitHub Flavored Markdown builds on it with tables, strikethrough and task lists. In CommonMark mode, tables and strikethrough are kept as HTML, which CommonMark allows.'],
            ['question' => 'Are scripts and styles converted?', 'answer' => 'No. Script, style and form elements are removed, because Markdown has no equivalent for them.'],
            ['question' => 'Can I convert Markdown back to HTML?', 'answer' => 'Yes. Use the Markdown to HTML converter, which also shows a live preview.'],
        ],
        'labels' => [],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Timestamp Converter',
        'title' => 'Unix Timestamp to Date Converter',
        'description' => 'Convert Unix timestamps to dates and dates to timestamps, in UTC and your time zone.',
        'faq' => [
            ['question' => 'Seconds or milliseconds?', 'answer' => 'Both. Numbers with 12 or more digits are read as milliseconds.'],
            ['question' => 'Which date formats can I enter?', 'answer' => 'ISO 8601 such as 2026-01-31T09:00:00Z, and most common date formats.'],
        ],
        'labels' => [
            'invalid' => 'Enter a Unix timestamp or a date.',
            'unix_seconds' => 'Unix seconds',
            'unix_milliseconds' => 'Unix milliseconds',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Local (:zone)',
            'relative' => 'Relative',
        ],
    ],

    'color-converter' => [
        'name' => 'Color Converter',
        'title' => 'Color Converter: HEX, RGB, HSL & OKLCH',
        'description' => 'Convert colors between HEX, RGB, HSL and OKLCH, with transparency.',
        'faq' => [
            ['question' => 'What input formats work?', 'answer' => 'HEX (#rgb, #rrggbb, with alpha), rgb(), hsl() and oklch() in modern or comma syntax.'],
            ['question' => 'What is OKLCH?', 'answer' => 'A color space where equal changes look equally different to the eye. It is supported by all modern browsers.'],
        ],
        'labels' => [
            'invalid' => 'Unrecognized color. Use HEX, rgb(), hsl() or oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Case Converter',
        'title' => 'Case Converter: camelCase, snake_case, kebab-case',
        'description' => 'Convert text to camelCase, PascalCase, snake_case, kebab-case, Title Case and more.',
        'faq' => [
            ['question' => 'Can I convert many lines at once?', 'answer' => 'Yes. Each line is converted separately.'],
            ['question' => 'Are acronyms handled?', 'answer' => 'Yes. "getUserByID" and "HTTPResponse" are split into the right words.'],
        ],
        'labels' => [],
    ],

    'base64' => [
        'name' => 'Base64 Encode & Decode',
        'title' => 'Base64 Encoder & Decoder Online',
        'description' => 'Encode text to Base64 or decode Base64 to text, with full UTF-8 support.',
        'faq' => [
            ['question' => 'What is URL-safe Base64?', 'answer' => 'It uses - and _ instead of + and / and drops the = padding, so it fits in URLs.'],
            ['question' => 'Does it support emoji and accents?', 'answer' => 'Yes. Text is encoded as UTF-8 first.'],
        ],
        'labels' => [
            'invalid' => 'Invalid Base64, or the result is not UTF-8 text.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Encode & Decode',
        'title' => 'URL Encoder & Decoder Online',
        'description' => 'Percent-encode or decode URLs and query string values.',
        'faq' => [
            ['question' => 'URL component or full URL?', 'answer' => 'URL component also encodes characters like / ? & =. Full URL keeps them so the URL still works.'],
            ['question' => 'Is + decoded as a space?', 'answer' => 'Yes, when decoding a URL component, as in HTML form data.'],
        ],
        'labels' => [
            'invalid' => 'Invalid percent-encoding on line :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Decoder',
        'title' => 'JWT Decoder: Read JSON Web Token Claims',
        'description' => 'Decode a JSON Web Token to read its header, payload and expiry.',
        'faq' => [
            ['question' => 'Is it safe to paste a token here?', 'answer' => 'The token is decoded only in your browser. Still, avoid sharing live production tokens.'],
            ['question' => 'Does it verify the signature?', 'answer' => 'No. Verifying needs the secret or public key, which should never leave your server.'],
        ],
        'labels' => [
            'invalid' => 'A JWT has three parts separated by dots.',
            'invalid_part' => 'Could not decode the :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Time claims',
            'issued_at' => 'Issued at',
            'not_before' => 'Not before',
            'expires_at' => 'Expires at',
            'expired' => 'expired',
            'not_expired' => 'still valid',
            'signature_note' => 'Signature not verified: verification needs the secret or public key.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID & ULID Generator',
        'title' => 'UUID v4, UUID v7 & ULID Generator',
        'description' => 'Generate random UUID v4, time-ordered UUID v7 and ULID values in bulk.',
        'faq' => [
            ['question' => 'Which version should I use?', 'answer' => 'UUID v7 and ULID sort by creation time, which suits database keys. UUID v4 is fully random.'],
            ['question' => 'Are they random enough?', 'answer' => 'Yes. They use your browser\'s cryptographically secure random generator.'],
        ],
        'labels' => [],
    ],

    'hash-generator' => [
        'name' => 'Hash Generator',
        'title' => 'MD5, SHA-1, SHA-256 & SHA-512 Hash Generator',
        'description' => 'Generate MD5, SHA-1, SHA-256, SHA-384 and SHA-512 hashes of any text.',
        'faq' => [
            ['question' => 'Can I hash passwords with this?', 'answer' => 'Do not store passwords as plain hashes. Use bcrypt or Argon2 on your server instead.'],
            ['question' => 'Is MD5 still safe?', 'answer' => 'Only for checksums. MD5 and SHA-1 are broken for security uses.'],
        ],
        'labels' => [
            'needs_https' => 'SHA hashes need a secure (HTTPS) connection. Open this page over HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Word & Character Counter',
        'title' => 'Word Counter & Character Counter Online',
        'description' => 'Count words, characters, sentences, paragraphs and reading time in any language.',
        'faq' => [
            ['question' => 'Does it count Japanese or Chinese words?', 'answer' => 'Yes. Words are found with your browser\'s language-aware text segmenter.'],
            ['question' => 'How is reading time calculated?', 'answer' => 'At 200 words per minute, rounded up.'],
        ],
        'labels' => [
            'words' => 'Words',
            'characters' => 'Characters',
            'characters_no_spaces' => 'Characters without spaces',
            'sentences' => 'Sentences',
            'paragraphs' => 'Paragraphs',
            'lines' => 'Lines',
            'reading_time' => 'Reading time',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'XML Viewer Online - Explore XML as a Tree',
        'description' => 'View XML as a collapsible tree with attributes, search and node paths. Also formats and validates.',
        'faq' => [
            ['question' => 'Is my XML sent to a server?', 'answer' => 'No. The XML is parsed and drawn as a tree in your browser.'],
            ['question' => 'How are attributes shown?', 'answer' => 'Attributes appear as keys that start with @, such as @id. Text mixed with child elements appears as #text.'],
        ],
        'labels' => [
            'invalid' => 'Invalid XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'HTML Viewer Online - Preview & Beautify HTML',
        'description' => 'Paste HTML to see it rendered and get it neatly indented. Scripts are blocked, so the preview is safe.',
        'faq' => [
            ['question' => 'Does JavaScript in my HTML run?', 'answer' => 'No. The preview is a sandboxed frame with scripts turned off, so pasted code cannot run or reach this page.'],
            ['question' => 'Is my HTML uploaded?', 'answer' => 'No. Formatting and the preview both happen in your browser.'],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'CSS Validator Online - Check CSS for Errors',
        'description' => 'Find unknown properties, invalid values, bad selectors and unclosed braces, with line numbers.',
        'faq' => [
            ['question' => 'How does the validator decide what is valid?', 'answer' => 'It asks your browser\'s CSS engine. A property or value your browser does not support is reported, so results follow modern browsers.'],
            ['question' => 'Why is a vendor-prefixed property flagged?', 'answer' => 'Prefixes such as -moz- only work in one browser. If your current browser does not know it, it is listed so you can check it is still needed.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot check CSS.',
            'missing_colon' => 'Expected "property: value" but found ":text"',
            'empty_value' => '":property" has no value',
            'unknown_property' => 'Unknown property ":property"',
            'unknown_vendor_property' => 'Vendor-prefixed property ":property" is not supported by this browser',
            'invalid_value' => 'Invalid value for ":property": :value',
            'unknown_at_rule' => 'Unknown at-rule :name',
            'missing_selector' => 'A rule is missing its selector',
            'invalid_selector' => 'Invalid selector ":selector"',
            'unexpected_brace' => 'Unexpected "}" with no open block',
            'unexpected_text' => 'Unexpected text ":text"',
            'unclosed_block' => 'Block opened here is never closed',
            'valid' => 'No errors found.',
            'summary' => ':rules rules and :declarations declarations checked.',
            'found' => 'Found :count problems',
            'line' => 'Line :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel to HTML Table',
        'title' => 'Excel to HTML Table Converter Online',
        'description' => 'Paste cells from Excel or Google Sheets, or CSV, and get a clean HTML table with a live preview.',
        'faq' => [
            ['question' => 'Can I upload an .xlsx file?', 'answer' => 'Not directly. Select the cells in Excel, copy them and paste here. You can also open a CSV file.'],
            ['question' => 'Is the HTML escaped?', 'answer' => 'Yes. Characters like < and & in your cells are escaped, so the table shows exactly what you pasted.'],
        ],
        'labels' => [
            'empty' => 'No rows found',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Number Base Converter',
        'title' => 'Hex to Decimal, Decimal to Hex & Binary Converter',
        'description' => 'Convert numbers between decimal, hexadecimal, binary and octal. Handles very large and negative numbers.',
        'faq' => [
            ['question' => 'How does it know which base I typed?', 'answer' => 'Use a prefix: 0x for hex, 0b for binary, 0o for octal. Without one, digits only means decimal and letters A-F mean hex. You can also choose the base in From.'],
            ['question' => 'Is there a size limit?', 'answer' => 'No practical limit. Numbers are handled as big integers, so every digit is kept.'],
        ],
        'labels' => [
            'invalid' => 'Not a valid number: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binary',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM to PX Converter',
        'title' => 'REM to PX & PX to REM Converter',
        'description' => 'Convert rem to px and px to rem with any base font size. Works on single values and whole CSS blocks.',
        'faq' => [
            ['question' => 'What base font size should I use?', 'answer' => 'Browsers use 16px by default, so 1rem = 16px. Change it if your site sets a different font size on the html element.'],
            ['question' => 'Can I paste CSS?', 'answer' => 'Yes. Every rem value (or px value, when converting the other way) in the text is converted and the rest is kept.'],
        ],
        'labels' => [
            'invalid_base' => 'Base font size must be greater than 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Color Shades Generator',
        'title' => 'Color Shades, Tints & Tones Generator from HEX',
        'description' => 'Make tints, shades and tones of any HEX, RGB or HSL color in 10% steps. Click a swatch to copy it.',
        'faq' => [
            ['question' => 'What is the difference between tints, shades and tones?', 'answer' => 'A tint adds white, a shade adds black and a tone adds gray. Each row goes from your color to the pure mix in 10% steps.'],
            ['question' => 'Which color formats can I enter?', 'answer' => 'HEX (#3b82f6), rgb(), hsl() and oklch().'],
        ],
        'labels' => [
            'invalid' => 'Not a valid color. Try #3b82f6, rgb(59 130 246) or hsl(217 91% 60%).',
            'tints' => 'Tints',
            'shades' => 'Shades',
            'tones' => 'Tones',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Image to Base64',
        'title' => 'Image to Base64 Converter Online',
        'description' => 'Turn an image into a Base64 data URL, CSS background, HTML img tag or Markdown. Works offline.',
        'faq' => [
            ['question' => 'Is my image uploaded?', 'answer' => 'No. The file is read by your browser and never leaves your device.'],
            ['question' => 'When should I inline an image as Base64?', 'answer' => 'For small icons and images, to save a request. Base64 is about a third larger than the file, so keep using normal files for big images.'],
        ],
        'labels' => [
            'invalid' => 'Could not read this file as an image',
        ],
    ],

    'background-remover' => [
        'name' => 'Background Remover',
        'title' => 'Remove Image Background Online, Free',
        'description' => 'Remove the background from a photo in seconds. Get a transparent PNG or put the subject on a solid color.',
        'faq' => [
            ['question' => 'Is my image uploaded?', 'answer' => 'Only for the AI method. Images on a plain, single-color background, such as most logos and icons, are processed in your browser and never leave your device. Photos are sent over HTTPS to our server for the AI model and deleted within one hour. They are never shared or used for anything else.'],
            ['question' => 'What do Auto, AI and Solid background do?', 'answer' => 'Solid background removes one even background color with smooth edges, which is the sharpest result for logos, icons and graphics. AI finds the subject in a photo. Auto uses Solid background when the edges of your image are one color, and AI otherwise. Raise the color tolerance if some background is left, lower it if parts of the subject disappear.'],
            ['question' => 'Which images work best?', 'answer' => 'Photos with one clear subject, such as a person, a product or a pet, against a background that stands apart from it. Fine hair and see-through objects may need a quick touch-up.'],
            ['question' => 'Which formats and sizes are supported?', 'answer' => 'PNG, JPG and WebP images up to 20 MB and 6000 × 6000 pixels. The result is always a PNG, the same size as your image.'],
        ],
        'labels' => [
            'unsupported' => 'Use a PNG, JPG or WebP image up to 20 MB and 6000 × 6000 pixels',
            'rate_limited' => 'Too many images in a short time. Please wait a minute and try again',
            'timeout' => 'This is taking too long. Please try again, or try a smaller image',
            'failed' => 'Could not remove the background from this image. Please try another one',
            'network' => 'Could not reach the server. Check your connection and try again',
            'method_solid' => 'Solid background · in your browser',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Image Compressor',
        'title' => 'Compress Images Online - Reduce JPG, PNG & WebP File Size',
        'description' => 'Make JPG, PNG and WebP images smaller in your browser. Pick a quality and see how much space you save. Nothing is uploaded.',
        'faq' => [
            ['question' => 'Is my image uploaded?', 'answer' => 'No. The image is compressed in your browser and never leaves your device.'],
            ['question' => 'What does Smart do?', 'answer' => 'It keeps JPG photos as JPG and saves everything else, such as PNG screenshots and graphics, as WebP. WebP is much smaller than PNG and keeps transparency.'],
            ['question' => 'Which quality should I use?', 'answer' => '70–80% is a good balance for photos on the web: the file is far smaller and the difference is hard to see. Go lower for thumbnails, higher for images people will zoom into.'],
            ['question' => 'Why is my image not smaller?', 'answer' => 'It is already well compressed. When compressing it again would not save space, you get the original back.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot open this image. Try a PNG, JPG, GIF or WebP file',
            'size_change' => 'was :from (:percent)',
            'already_small' => 'already well compressed, original kept',
        ],
    ],

    'image-resizer' => [
        'name' => 'Image Resizer',
        'title' => 'Resize Images Online - Change Width & Height in Pixels',
        'description' => 'Resize a JPG, PNG or WebP image to an exact width and height in pixels, keeping its proportions if you like. Runs in your browser.',
        'faq' => [
            ['question' => 'How do I keep the proportions?', 'answer' => 'Enter only the width or only the height and leave the other at 0. It is worked out for you. With both set and Keep proportions chosen, the image fits inside that size.'],
            ['question' => 'Can I make an image larger?', 'answer' => 'Yes, up to 10,000 pixels on each side. Enlarging cannot add detail, so a small image will look softer.'],
            ['question' => 'Which format do I get?', 'answer' => 'The same as your image: JPG stays JPG, PNG stays PNG and WebP stays WebP. Other formats, such as GIF, are saved as PNG.'],
            ['question' => 'Is my image uploaded?', 'answer' => 'No. It is resized in your browser and never leaves your device.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot open this image. Try a PNG, JPG, GIF or WebP file',
            'size_required' => 'Enter a width, a height or both',
            'too_large' => 'The result can be at most :max pixels on each side',
            'original_size' => 'was :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Image Converter',
        'title' => 'Image Converter - Convert PNG, JPG & WebP Online',
        'description' => 'Convert images between PNG, JPG and WebP in your browser: WebP to PNG, PNG to JPG, JPG to WebP and more. Nothing is uploaded.',
        'faq' => [
            ['question' => 'Which formats can I convert?', 'answer' => 'Any image your browser can open, including PNG, JPG, GIF, WebP, SVG, BMP and AVIF, to PNG, JPG or WebP.'],
            ['question' => 'What happens to transparency?', 'answer' => 'PNG and WebP keep it. JPG cannot store transparency, so transparent areas are filled with the background color you pick.'],
            ['question' => 'What does Quality change?', 'answer' => 'How strongly JPG and WebP are compressed. Lower quality gives a smaller file. PNG is lossless, so quality does not apply to it.'],
            ['question' => 'Are animated GIFs supported?', 'answer' => 'Only the first frame is converted.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot open this image. Try a PNG, JPG, GIF or WebP file',
            'format_unsupported' => 'your browser cannot save this format, saved as PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Rotate & Flip Image',
        'title' => 'Rotate Image Online - Rotate 90° & Flip Images',
        'description' => 'Rotate an image 90°, 180° or 270° and flip it horizontally or vertically to mirror it. Runs in your browser, nothing is uploaded.',
        'faq' => [
            ['question' => 'Why is my photo sideways?', 'answer' => 'Phones store which way they were held separately from the picture, and some apps ignore it. Rotate the photo here and download it to fix it for good.'],
            ['question' => 'How do I mirror an image?', 'answer' => 'Turn on Flip horizontally to swap left and right, as in a mirror. Flip vertically turns it upside down.'],
            ['question' => 'Does rotating reduce quality?', 'answer' => 'PNG images keep every pixel. JPG and WebP are saved again at high quality, so the difference is very hard to see.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser cannot open this image. Try a PNG, JPG, GIF or WebP file',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 to Image',
        'title' => 'Base64 to Image Decoder Online',
        'description' => 'Paste Base64 or a data URL to preview the image, see its size and download it as a file.',
        'faq' => [
            ['question' => 'Do I need the data:image/... prefix?', 'answer' => 'No. Plain Base64 works too. The image type is detected from the file\'s first bytes.'],
            ['question' => 'Which formats are supported?', 'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO and AVIF, as long as your browser can display them.'],
        ],
        'labels' => [
            'invalid' => 'This is not valid Base64',
            'not_image' => 'This Base64 does not contain an image your browser can show',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binary to Text',
        'title' => 'Binary to Text & ASCII Converter Online',
        'description' => 'Convert binary, hex, octal or decimal ASCII codes to text and back. Supports UTF-8 and emoji.',
        'faq' => [
            ['question' => 'What does the Decimal format do?', 'answer' => 'It reads and writes character codes, such as 72 105 for "Hi". These are the ASCII codes for English text and Unicode code points for everything else.'],
            ['question' => 'Do I need spaces between bytes?', 'answer' => 'No. A long run like 0100100001101001 is split into 8-bit bytes automatically.'],
        ],
        'labels' => [
            'invalid_token' => '":token" is not valid for this format',
            'byte_range' => '":token" is larger than one byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Encrypt & Decrypt Text',
        'title' => 'Encrypt and Decrypt Text Online with AES-256',
        'description' => 'Encrypt text with a password using AES-256-GCM, then decrypt it with the same password.',
        'faq' => [
            ['question' => 'How strong is the encryption?', 'answer' => 'It uses AES-256-GCM. The key is made from your password with PBKDF2-SHA-256 and 250,000 rounds and a random salt, so a long password matters most.'],
            ['question' => 'Why is the output different each time?', 'answer' => 'A new random salt and IV are used every time, so the same text never encrypts to the same result. Any of the results decrypts.'],
            ['question' => 'Can I decrypt text made by other tools?', 'answer' => 'Only text made by this tool. Other tools use different formats.'],
        ],
        'labels' => [
            'unsupported' => 'Your browser does not support encryption here. Use a secure (https) page.',
            'password_required' => 'Enter a password',
            'invalid' => 'This is not text encrypted by this tool',
            'wrong_password' => 'Wrong password, or the text was changed',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Random Emoji Generator',
        'title' => 'Random Emoji Generator - Pick Random Emojis',
        'description' => 'Get random emojis from all categories or just smileys, animals, food, flags and more.',
        'faq' => [
            ['question' => 'Are the picks really random?', 'answer' => 'Yes. They use your browser\'s secure random number generator.'],
            ['question' => 'Why do some emojis look different?', 'answer' => 'Each system draws emojis with its own font, so they look slightly different on Apple, Android and Windows.'],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA Code Generator',
        'title' => '2FA Code Generator - Get 2FA Codes from a Secret Key (TOTP)',
        'description' => 'Paste a 2FA secret key or otpauth:// link and get the current 6-digit two-factor code. Codes are made in your browser and refresh automatically.',
        'faq' => [
            ['question' => 'Is my 2FA secret sent anywhere?', 'answer' => 'No. The codes are calculated in your browser with the Web Crypto API. Your secret is never sent to our servers or stored.'],
            ['question' => 'Where do I find my 2FA secret key?', 'answer' => 'When you turn on two-factor authentication, most sites show a QR code with a "can\'t scan it?" link that reveals the key, a string of letters A–Z and digits 2–7.'],
            ['question' => 'Why is my code rejected?', 'answer' => 'Codes depend on the time, so check that your device clock is correct. Also check the digits, period and algorithm if the site uses non-standard settings.'],
            ['question' => 'Can I use it for several accounts?', 'answer' => 'Yes. Put each secret or otpauth:// link on its own line to see all codes at once.'],
            ['question' => 'Should I use this instead of an authenticator app?', 'answer' => 'Use it to test a secret, set up an account or get a code when your phone is not at hand. For daily logins, keep your secrets in an authenticator app or password manager.'],
        ],
        'labels' => [
            'empty' => 'Paste a 2FA secret key or otpauth:// link on the left to see its code.',
            'next' => 'Next:',
            'refreshes' => 'New code in :seconds seconds',
            'invalid_secret' => 'Not a valid 2FA secret: :value. Use letters A–Z and digits 2–7.',
            'invalid_uri' => 'This otpauth:// link could not be read.',
            'hotp_unsupported' => 'Only time-based (otpauth://totp) codes are supported.',
            'needs_https' => 'Your browser only allows this tool on a secure (https) page.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR Code Generator',
        'title' => 'Free QR Code Generator - Create QR Codes as SVG or PNG',
        'description' => 'Turn a link, text, Wi-Fi login or contact card into a QR code. Pick the colors, size and error correction, then download it as SVG or PNG. No sign-up, no watermark.',
        'faq' => [
            ['question' => 'Do these QR codes expire?', 'answer' => 'No. The text is stored in the QR code itself, not on a server, so it works for as long as the content is valid. There is no tracking redirect that can be switched off.'],
            ['question' => 'Should I download SVG or PNG?', 'answer' => 'SVG is a vector image that stays sharp at any size, so it is best for print and design tools. PNG is a pixel image that works everywhere, such as in documents, chats and websites.'],
            ['question' => 'Which error correction level should I choose?', 'answer' => 'Medium suits most uses. Choose High if the code will be printed small, may get dirty or will have a logo over it. Low makes the smallest code for long text shown on a screen.'],
            ['question' => 'How much text fits in a QR code?', 'answer' => 'Up to 2,953 bytes of text at the Low level, or 7,089 digits. The more you put in, the denser the code and the harder it is to scan, so keep links short.'],
            ['question' => 'Can I change the colors?', 'answer' => 'Yes. Pick any colors with the color pickers, but keep the code dark on a light background with strong contrast. Many scanners cannot read light codes on dark backgrounds.'],
            ['question' => 'Is my text sent anywhere?', 'answer' => 'No. The QR code is made in your browser, so the text, including Wi-Fi passwords, never reaches our servers.'],
            ['question' => 'Can I add my logo?', 'answer' => 'Yes. Click Open file next to Logo and pick an image. It is placed in the middle of the code, and the code switches to High error correction so it still scans. Keep the logo size at 30% or less, and test the code with your phone.'],
        ],
        'labels' => [
            'details' => 'Version :version · :modules × :modules modules',
            'too_long' => 'This text is too long for a QR code. At this error correction level the limit is :limit bytes. Shorten the text or choose a lower level.',
            'invalid_color' => '":value" is not a valid color. Use a HEX code such as #000000.',
            'logo_level' => 'High error correction (logo)',
            'invalid_logo' => 'The logo must be an image file, such as PNG, JPG or SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Bank QR Generator',
        'title' => 'Vietnam Bank QR Generator - Create a Bank Transfer QR Code (Static or Dynamic)',
        'description' => 'Make a bank transfer QR code that every Vietnamese banking app can scan. Choose the bank, enter the account number, and add the amount and a transfer note for a dynamic QR code.',
        'faq' => [
            ['question' => 'What is the difference between a static and a dynamic QR code?', 'answer' => 'A static QR code holds only your bank and account number, so the payer types the amount. Print it once and use it for every payment. A dynamic QR code also holds the amount, so the payer only confirms the transfer. Make a new one for each order or invoice.'],
            ['question' => 'Which apps can scan it?', 'answer' => 'Every banking app in Vietnam that supports NAPAS 247 transfers, including Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB and VPBank, plus wallets such as MoMo and ZaloPay.'],
            ['question' => 'Does a dynamic QR code expire?', 'answer' => 'No. "Dynamic" here means the code includes the amount, not that it is stored online. The details are inside the code itself, so it works for as long as the account is open.'],
            ['question' => 'Why are the accents removed from my transfer note?', 'answer' => 'Banks only accept letters without accents, digits and spaces in a transfer note, so "Thanh toán" becomes "Thanh toan". The note can be up to 50 characters.'],
            ['question' => 'Do I need to enter the account holder name?', 'answer' => 'No. The payer\'s banking app looks up the name from the bank and account number and shows it before the transfer is confirmed, so the payer can check it.'],
            ['question' => 'Is my bank information sent anywhere?', 'answer' => 'No. The QR code is made in your browser, so your account number, amount and note never reach our servers.'],
            ['question' => 'What is the transaction ID for?', 'answer' => 'Use it for an order, invoice or booking number, so you can match each payment. It is stored in the reference field of the QR code and also added to the start of the transfer note, because most banks only show the note in your statement. Use letters and digits only, up to 25 characters.'],
        ],
        'labels' => [
            'hint_account' => 'Your account number in the banking app, without spaces. Not your card number.',
            'hint_type_static' => 'Holds only your account. The payer types the amount, so you can print it once and reuse it.',
            'hint_type_dynamic' => 'Includes the amount, so the payer only confirms. Make a new code for each payment.',
            'hint_transaction_id' => 'An order or invoice number, to match the payment. It is added to the start of the transfer note.',
            'hint_note' => 'Shown in the transfer. Accents are removed automatically.',
            'placeholder_account' => 'e.g. 0123456789',
            'placeholder_amount' => 'e.g. 250000',
            'placeholder_transaction_id' => 'e.g. DH1024',
            'placeholder_note' => 'e.g. Payment for order',
            'any_amount' => 'Amount entered by the payer',
            'invalid_account' => 'Enter a valid account number: up to 19 letters or digits.',
            'invalid_bank' => 'Choose a bank from the list.',
            'invalid_amount' => 'Enter an amount for a dynamic QR code, or choose Static to let the payer enter it.',
            'note_too_long' => 'The transaction ID and transfer note together can be at most :max characters.',
            'invalid_transaction_id' => 'The transaction ID can only contain letters and digits, up to :max characters.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Number to Words',
        'title' => 'Number to Words Converter Online',
        'description' => 'Spell out numbers in words in English, Spanish, Vietnamese or Japanese, including decimals.',
        'faq' => [
            ['question' => 'How large a number can it spell?', 'answer' => 'Up to 30 digits, with any number of decimals.'],
            ['question' => 'How are decimals read?', 'answer' => 'Digit by digit after the decimal point, such as "three point one four" for 3.14.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'too_large' => 'Numbers can have at most :digits digits',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML Validator',
        'title' => 'TOML Validator Online - Check TOML Syntax',
        'description' => 'Check TOML files such as Cargo.toml or pyproject.toml for syntax errors, with the exact line and column.',
        'faq' => [
            ['question' => 'Which TOML version is supported?', 'answer' => 'TOML 1.0, the current version used by Cargo, Poetry, uv and most other tools.'],
            ['question' => 'Is my file uploaded?', 'answer' => 'No. The file is parsed in your browser.'],
        ],
        'labels' => [
            'invalid' => 'Invalid TOML',
            'location' => 'line :line, column :column',
            'valid' => 'Valid TOML.',
            'summary' => ':tables tables and :keys keys.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript Validator',
        'title' => 'JavaScript Validator Online - Check JS Syntax',
        'description' => 'Find JavaScript syntax errors with the exact line and column. Your code is only parsed, never run.',
        'faq' => [
            ['question' => 'Does my code run?', 'answer' => 'No. It is only parsed with the acorn parser, so nothing in it is executed.'],
            ['question' => 'Does it check for bugs or style?', 'answer' => 'No. It checks syntax only: brackets, commas, keywords and so on. A linter such as ESLint finds bugs and style issues.'],
        ],
        'labels' => [
            'invalid' => 'Invalid JavaScript',
            'location' => 'line :line, column :column',
            'valid' => 'No syntax errors found.',
            'summary' => 'Parsed as :type with :statements top-level statements.',
            'module' => 'a module',
            'script' => 'a script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier & Formatter Online',
        'description' => 'Format Lua code with consistent indentation and spacing. Uses StyLua, the popular Lua formatter.',
        'faq' => [
            ['question' => 'Which Lua versions are supported?', 'answer' => 'Lua 5.1 to 5.4 and Luau (Roblox).'],
            ['question' => 'Is my code uploaded?', 'answer' => 'No. StyLua runs in your browser as WebAssembly, so the code stays on your device.'],
        ],
        'labels' => [
            'invalid' => 'Could not format Lua',
            'location' => 'line :line, column :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON to JSONL Converter',
        'title' => 'JSON to JSONL (JSON Lines) Converter Online',
        'description' => 'Turn a JSON array into JSON Lines, one object per line, or turn JSONL back into a JSON array.',
        'faq' => [
            ['question' => 'What is JSONL?', 'answer' => 'JSON Lines is a text format with one JSON value per line. It is used for logs, data exports and machine-learning datasets because it can be read line by line.'],
            ['question' => 'What if my JSON is not an array?', 'answer' => 'A single object becomes a single line.'],
        ],
        'labels' => [
            'invalid' => 'Invalid JSON',
            'location' => 'line :line, column :column',
            'invalid_line' => 'Invalid JSON on line :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML to JSON Converter',
        'title' => 'TOML to JSON Converter Online',
        'description' => 'Convert TOML config files to JSON. Tables, arrays of tables and dates are all supported.',
        'faq' => [
            ['question' => 'How are TOML dates converted?', 'answer' => 'Dates and times become ISO 8601 strings, because JSON has no date type.'],
            ['question' => 'Is my file uploaded?', 'answer' => 'No. The conversion runs in your browser.'],
        ],
        'labels' => [
            'invalid' => 'Invalid TOML',
            'location' => 'line :line, column :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON to TOML Converter',
        'title' => 'JSON to TOML Converter Online',
        'description' => 'Convert JSON to TOML for config files. Nested objects become tables.',
        'faq' => [
            ['question' => 'What happens to null values?', 'answer' => 'TOML has no null, so keys with null values are left out.'],
            ['question' => 'Why must the JSON be an object?', 'answer' => 'A TOML document is always a table of keys, so the top level of the JSON must be an object, not an array or a single value.'],
        ],
        'labels' => [
            'invalid' => 'Invalid JSON',
            'location' => 'line :line, column :column',
            'needs_object' => 'The top level must be a JSON object, for example {"name": "app"}.',
            'cannot_convert' => 'Cannot convert to TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML to JSX Converter',
        'title' => 'HTML to JSX Converter for React',
        'description' => 'Convert HTML to JSX for React: className, htmlFor, style objects, camelCase attributes and self-closing tags.',
        'faq' => [
            ['question' => 'What does it change?', 'answer' => 'class becomes className, for becomes htmlFor, inline styles become objects, attributes like tabindex become camelCase, void tags are self-closed and comments become JSX comments.'],
            ['question' => 'Does the HTML run?', 'answer' => 'No. It is parsed in an inert template, so scripts and event handlers never run.'],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown Table Generator',
        'title' => 'Markdown Table Generator from Excel or CSV',
        'description' => 'Paste cells from Excel, Google Sheets or CSV and get a neatly aligned Markdown table.',
        'faq' => [
            ['question' => 'Where does the table work?', 'answer' => 'On GitHub, GitLab, Notion, Obsidian and anywhere that supports GitHub-flavored Markdown tables.'],
            ['question' => 'What about the | character in my cells?', 'answer' => 'It is escaped as \\| so it does not break the table.'],
        ],
        'labels' => [
            'empty' => 'No rows found',
            'column' => 'Column :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX Table Generator',
        'title' => 'LaTeX Table Generator from Excel or CSV',
        'description' => 'Paste cells from a spreadsheet or CSV and get a LaTeX tabular, with special characters escaped.',
        'faq' => [
            ['question' => 'Are special characters handled?', 'answer' => 'Yes. Characters such as &, %, $, # and _ are escaped so the table compiles.'],
            ['question' => 'Can I remove the borders?', 'answer' => 'Yes. Turn off Borders for a clean table with one line under the header.'],
        ],
        'labels' => [
            'empty' => 'No rows found',
            'caption' => 'Table caption',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Inches to Pixels Converter',
        'title' => 'Inches to Pixels (and Pixels to Inches) Converter',
        'description' => 'Convert inches to pixels and back at any DPI, for screens, print and image sizes.',
        'faq' => [
            ['question' => 'What DPI should I use?', 'answer' => '96 for CSS and most screens, 72 for older Mac and some design tools, and 300 for print.'],
            ['question' => 'Can I convert many values?', 'answer' => 'Yes. Enter one value per line.'],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI must be greater than 0',
            'invalid' => 'Not a number: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Roman Numeral Converter',
        'title' => 'Roman Numeral Converter & Date Converter for Tattoos',
        'description' => 'Convert numbers to Roman numerals and back, and turn dates into Roman numerals for tattoos and engravings.',
        'faq' => [
            ['question' => 'How do I write a date in Roman numerals?', 'answer' => 'Enter it with dots, slashes or dashes, such as 12.25.2020. Each part is converted and the separators are kept: XII.XXV.MMXX.'],
            ['question' => 'What is the largest number?', 'answer' => '3999 (MMMCMXCIX), the largest number in standard Roman numerals.'],
        ],
        'labels' => [
            'range' => ':value is out of range. Roman numerals go from 1 to 3999.',
            'invalid' => 'Not a number or Roman numeral: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Playback Speed Calculator',
        'title' => 'Playback Speed Calculator for Videos & Podcasts',
        'description' => 'Find out how long a video, course or podcast takes at 1.25×, 1.5×, 2× or any other speed.',
        'faq' => [
            ['question' => 'Which time formats can I enter?', 'answer' => '1:23:45, 23:45, a number of seconds, or 1h 20m 30s.'],
            ['question' => 'Can I add up a playlist?', 'answer' => 'Enter one duration per line to see each one at the new speed.'],
        ],
        'labels' => [
            'invalid' => 'Not a duration: :value',
            'saves' => 'saves :time',
            'adds' => 'adds :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Multiline String',
        'title' => 'JSON Multiline String Converter - Escape Text for JSON',
        'description' => 'Turn multi-line text into a JSON string with \\n and escaped quotes, or turn a JSON string back into text.',
        'faq' => [
            ['question' => 'Why can\'t JSON strings span lines?', 'answer' => 'JSON does not allow raw line breaks in strings. They must be written as \\n, and quotes as \\".'],
            ['question' => 'Can I convert back?', 'answer' => 'Yes. Choose Decode, or press Swap, to turn a JSON string back into normal text.'],
        ],
        'labels' => [
            'invalid' => 'This is not a valid JSON string',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multiline to Single Line',
        'title' => 'Multiline to Single Line Converter - Join Lines Online',
        'description' => 'Join multiple lines into one line with a space, comma or any separator.',
        'faq' => [
            ['question' => 'Can I make a comma-separated list?', 'answer' => 'Yes. Choose Comma or Comma + space as the separator.'],
            ['question' => 'What does Trim lines do?', 'answer' => 'It removes spaces at the start and end of each line and drops blank lines.'],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Small Text Generator',
        'title' => 'Small Text Generator - ᴛɪɴʏ Text, Superscript & Subscript',
        'description' => 'Make small text with small caps, superscript and subscript letters you can paste anywhere.',
        'faq' => [
            ['question' => 'Why do some letters stay normal?', 'answer' => 'Unicode does not have a small version of every letter, especially in subscript. Those letters are kept as they are.'],
            ['question' => 'Where can I use it?', 'answer' => 'In social media bios, usernames, chats and documents. It is plain Unicode text, not a font.'],
        ],
        'labels' => [
            'small_caps' => 'Small caps',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Vertical Text Generator',
        'title' => 'Vertical Text Generator - Write Text Top to Bottom',
        'description' => 'Write text vertically, top to bottom. Each line becomes a column, left to right or right to left.',
        'faq' => [
            ['question' => 'How do I make several columns?', 'answer' => 'Write each column on its own input line.'],
            ['question' => 'Does it work with Japanese and Chinese?', 'answer' => 'Yes. Choose Right to left for the traditional vertical layout.'],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch Text Generator',
        'title' => 'Glitch Text Generator - Creepy Zalgo Text',
        'description' => 'Turn text into creepy glitch (Zalgo) text with stacked Unicode marks. Copy and paste it anywhere.',
        'faq' => [
            ['question' => 'How does glitch text work?', 'answer' => 'Unicode combining marks are added above, through and below each letter. They stack and spill over the lines nearby.'],
            ['question' => 'Will it show everywhere?', 'answer' => 'Most apps show it, but some sites limit or remove combining marks. Use Low intensity for the best results.'],
        ],
    ],

    'readability-score' => [
        'name' => 'Readability Score',
        'title' => 'Flesch-Kincaid Grade Level & Readability Calculator',
        'description' => 'Get the Flesch Reading Ease score and Flesch-Kincaid grade level of English text.',
        'faq' => [
            ['question' => 'What is a good score?', 'answer' => 'For general readers, aim for a Reading Ease of 60 or more, or a grade level of 8 or less.'],
            ['question' => 'Does it work in other languages?', 'answer' => 'The formulas were made for English. Results for other languages are not reliable.'],
        ],
        'labels' => [
            'no_words' => 'Enter some English text',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid Grade Level',
            'sentences' => 'Sentences',
            'words' => 'Words',
            'syllables' => 'Syllables',
            'words_per_sentence' => 'Words per sentence',
            'syllables_per_word' => 'Syllables per word',
            'very_easy' => 'Very easy',
            'easy' => 'Easy',
            'fairly_easy' => 'Fairly easy',
            'standard' => 'Plain English',
            'fairly_difficult' => 'Fairly difficult',
            'difficult' => 'Difficult',
            'very_difficult' => 'Very difficult',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Random Color Generator',
        'title' => 'Random Color Generator - HEX, RGB & HSL',
        'description' => 'Generate random colors as HEX, RGB or HSL, from any color or just pastel, vivid or dark tones.',
        'faq' => [
            ['question' => 'How are colors picked?', 'answer' => 'Hue, saturation and lightness are chosen at random within the range of the tone you pick.'],
            ['question' => 'Can I copy one color?', 'answer' => 'Yes. Click a swatch to copy its value.'],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Memorable Password Generator',
        'title' => 'Memorable Password Generator - Random Passphrases',
        'description' => 'Create strong passwords made of random words that are easy to remember and type.',
        'faq' => [
            ['question' => 'Are these passwords secure?', 'answer' => 'Yes, when long enough. Each word adds about 8.8 bits of randomness; 5 words with a number give about 51 bits. Use 6 or more words for important accounts.'],
            ['question' => 'Are the passwords sent anywhere?', 'answer' => 'No. They are made in your browser with its secure random number generator.'],
        ],
        'labels' => [
            'strength' => 'Each password has about :bits bits of randomness.',
        ],
    ],

    'username-generator' => [
        'name' => 'Username Generator',
        'title' => 'Random Username Generator for Games & Twitch',
        'description' => 'Generate unique usernames for games, Twitch, social media or test accounts.',
        'faq' => [
            ['question' => 'How are names made?', 'answer' => 'A random adjective and noun are combined, with an optional number to make them more unique.'],
            ['question' => 'Are these names available?', 'answer' => 'They are random, so check on the site you want to use.'],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Yes or No Generator',
        'title' => 'Yes or No Generator - Random Decision Maker',
        'description' => 'Can\'t decide? Get a random yes or no answer, with "maybe" as an option.',
        'faq' => [
            ['question' => 'Is the answer really random?', 'answer' => 'Yes. Each answer is equally likely, picked with your browser\'s secure random number generator.'],
            ['question' => 'Can it say maybe?', 'answer' => 'Yes. Turn on Include "Maybe".'],
        ],
        'labels' => [
            'yes' => 'Yes',
            'no' => 'No',
            'maybe' => 'Maybe',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Truth or Dare Generator',
        'title' => 'Truth or Dare Generator - Random Questions & Dares',
        'description' => 'Get random truth questions and dares for parties and game nights. Family-friendly.',
        'faq' => [
            ['question' => 'Are the questions family-friendly?', 'answer' => 'Yes. All questions and dares suit friends and family.'],
            ['question' => 'Which language are the prompts in?', 'answer' => 'The questions and dares are in English.'],
        ],
        'labels' => [
            'truth' => 'Truth',
            'dare' => 'Dare',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Random Tongue Twister',
        'title' => 'Random Tongue Twister Generator',
        'description' => 'Get a random classic English tongue twister to practise pronunciation or challenge friends.',
        'faq' => [
            ['question' => 'How should I use them?', 'answer' => 'Say each one three times, faster each time. They are great for speech practice and warming up before talks.'],
            ['question' => 'Which language are they in?', 'answer' => 'They are classic English tongue twisters.'],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Random Proverb Generator',
        'title' => 'Random Proverb Generator - English Proverbs',
        'description' => 'Get a random traditional English proverb for inspiration, lessons or writing prompts.',
        'faq' => [
            ['question' => 'Where do the proverbs come from?', 'answer' => 'They are well-known traditional English sayings.'],
            ['question' => 'Can I get another one?', 'answer' => 'Yes. Click Generate for a new proverb.'],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Random Trivia Generator',
        'title' => 'Random Trivia Questions with Answers',
        'description' => 'Get random general-knowledge trivia questions with answers for quizzes and game nights.',
        'faq' => [
            ['question' => 'Which topics are covered?', 'answer' => 'Science, geography, nature, the human body, numbers and more.'],
            ['question' => 'Which language are the questions in?', 'answer' => 'The questions are in English.'],
        ],
        'labels' => [
            'question' => 'Question',
            'answer' => 'Answer',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Random Word Generator',
        'title' => 'Random Word Generator - Nouns, French & Spanish Words',
        'description' => 'Get random English nouns, adjectives or verbs, or French and Spanish words with their meaning.',
        'faq' => [
            ['question' => 'What can I use random words for?', 'answer' => 'Drawing prompts, writing ideas, word games, names and language practice.'],
            ['question' => 'Do the French and Spanish words have translations?', 'answer' => 'Yes. Each one shows its English meaning in brackets.'],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Random Japanese Name Generator',
        'title' => 'Random Japanese Name Generator with Kanji',
        'description' => 'Get random Japanese names in kanji with their romaji reading, using common family and given names.',
        'faq' => [
            ['question' => 'Are these real Japanese names?', 'answer' => 'Yes. They combine common Japanese family names and popular given names.'],
            ['question' => 'Why is the family name first?', 'answer' => 'In Japanese the family name comes first. The romaji in brackets uses the given-name-first order common in English.'],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasy Name Generator',
        'title' => 'Fantasy Name Generator - Dwarf, Wizard, Vampire & D&D Names',
        'description' => 'Make names for fantasy characters: elves, dwarves, wizards, vampires, dragonborn, tieflings, gods and more.',
        'faq' => [
            ['question' => 'Are the names unique?', 'answer' => 'They are built from syllables and titles, so you get many new combinations.'],
            ['question' => 'Can I use them in my game or book?', 'answer' => 'Yes. The names are generated, so use them however you like.'],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Place Name Generator',
        'title' => 'Fantasy Town, Kingdom & School Name Generator',
        'description' => 'Generate names for towns, kingdoms, landmarks, magic schools and schools, plus story setting ideas.',
        'faq' => [
            ['question' => 'What is a story setting?', 'answer' => 'A one-line idea for where a story happens, such as a floating city where it has not rained in a hundred years.'],
            ['question' => 'Can I use the names in my game or book?', 'answer' => 'Yes. They are generated, so use them however you like.'],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Book Title Generator',
        'title' => 'Book Title Generator - Fantasy, Mystery, Romance & Sci-Fi',
        'description' => 'Get book title ideas for fantasy, mystery, romance, science fiction and thriller stories.',
        'faq' => [
            ['question' => 'Are these titles of real books?', 'answer' => 'No. They are made from templates, though a short title may happen to match an existing book.'],
            ['question' => 'Can I choose a genre?', 'answer' => 'Yes, or pick Any for a mix.'],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween Costume Generator',
        'title' => 'Random Halloween Costume Idea Generator',
        'description' => 'Get random Halloween costume ideas for one person or a whole group.',
        'faq' => [
            ['question' => 'What kind of ideas does it give?', 'answer' => 'A twist plus a classic character, such as a disco vampire or a sleepy mummy.'],
            ['question' => 'Does it have group costumes?', 'answer' => 'Yes. Turn on Group costume for ideas for friends and families.'],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Random Sports Generator',
        'title' => 'Random Sport Generator',
        'description' => 'Pick random sports for games, PE lessons, drawing prompts or trying something new.',
        'faq' => [
            ['question' => 'How many sports are there?', 'answer' => 'More than 60, from archery to yoga.'],
            ['question' => 'Can it pick without repeats?', 'answer' => 'Yes. Each list never repeats a sport.'],
        ],
    ],

    'length-converter' => [
        'name' => 'Length Converter',
        'title' => 'Length Converter: Meters, Feet, Inches, Miles & More',
        'description' => 'Convert between metric and imperial lengths: millimeters, centimeters, meters, kilometers, inches, feet, yards, miles and nautical miles.',
        'faq' => [
            ['question' => 'How many centimeters are in an inch?', 'answer' => 'Exactly 2.54. An inch has been defined as 25.4 mm since 1959.'],
            ['question' => 'Can I mix units in one list?', 'answer' => 'Yes. Add a unit after a number, like 6 ft or 12 in, and that line is converted from that unit.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'weight-converter' => [
        'name' => 'Weight Converter',
        'title' => 'Weight Converter: Kilograms, Pounds, Ounces, Stones & More',
        'description' => 'Convert weight and mass between grams, kilograms, tonnes, ounces, pounds, stones, US and UK tons and carats.',
        'faq' => [
            ['question' => 'How many pounds are in a kilogram?', 'answer' => 'About 2.2046. A pound is exactly 0.45359237 kg.'],
            ['question' => 'What is the difference between a US ton and a UK ton?', 'answer' => 'A US (short) ton is 2,000 lb, about 907 kg. A UK (long) ton is 2,240 lb, about 1,016 kg. A metric tonne is 1,000 kg.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'volume-converter' => [
        'name' => 'Volume Converter',
        'title' => 'Volume Converter: Liters, Gallons, Cups, Fluid Ounces & More',
        'description' => 'Convert liquid and cooking volumes between milliliters, liters, cubic meters, teaspoons, tablespoons, cups, pints, quarts and US or UK gallons.',
        'faq' => [
            ['question' => 'Are US and UK gallons the same?', 'answer' => 'No. A US gallon is about 3.785 L and a UK (imperial) gallon is about 4.546 L. Pints and fluid ounces differ too, so pick the right one.'],
            ['question' => 'Which cup is used?', 'answer' => 'The US customary cup, 1/16 of a US gallon, about 236.6 mL.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'area-converter' => [
        'name' => 'Area Converter',
        'title' => 'Area Converter: Square Meters, Square Feet, Acres, Hectares & More',
        'description' => 'Convert area between square millimeters, centimeters, meters and kilometers, hectares, square inches, feet, yards and miles, and acres.',
        'faq' => [
            ['question' => 'How many square feet are in a square meter?', 'answer' => 'About 10.764.'],
            ['question' => 'How big is an acre?', 'answer' => '43,560 square feet, about 4,047 m² or 0.405 hectares.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'time-converter' => [
        'name' => 'Time Converter',
        'title' => 'Time Unit Converter: Seconds, Minutes, Hours, Days, Years & More',
        'description' => 'Convert durations between nanoseconds, milliseconds, seconds, minutes, hours, days, weeks, months, years, decades and centuries.',
        'faq' => [
            ['question' => 'How long is a month or a year here?', 'answer' => 'An average Gregorian year of 365.2425 days, and a month of one twelfth of that, about 30.44 days. Use days for exact calendar spans.'],
            ['question' => 'Can I convert a timestamp to a date?', 'answer' => 'Use the Unix Timestamp Converter for that. This tool converts lengths of time.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Temperature Converter',
        'title' => 'Temperature Converter: Celsius, Fahrenheit, Kelvin & Rankine',
        'description' => 'Convert temperatures between Celsius, Fahrenheit, Kelvin and Rankine.',
        'faq' => [
            ['question' => 'What is the formula for Celsius to Fahrenheit?', 'answer' => '°F = °C × 9/5 + 32. For example, 20 °C is 68 °F.'],
            ['question' => 'Can I convert negative temperatures?', 'answer' => 'Yes. Enter a minus sign, like -40. At -40 the Celsius and Fahrenheit scales meet.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'speed-converter' => [
        'name' => 'Speed Converter',
        'title' => 'Speed Converter: km/h, mph, m/s, Knots & Mach',
        'description' => 'Convert speed between meters per second, kilometers per hour, miles per hour, knots, feet per second and Mach.',
        'faq' => [
            ['question' => 'How do I convert km/h to mph?', 'answer' => 'Divide by 1.609344. For example, 100 km/h is about 62.14 mph.'],
            ['question' => 'What speed is Mach 1 here?', 'answer' => '343 m/s, the speed of sound in dry air at 20 °C. The real value changes with temperature and altitude.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Data Storage Converter',
        'title' => 'Data Storage Converter: Bytes, KB, MB, GB, TB & GiB',
        'description' => 'Convert file and disk sizes between bits, bytes, kilobytes, megabytes, gigabytes and terabytes, and their binary versions KiB, MiB, GiB and TiB.',
        'faq' => [
            ['question' => 'Why does my 1 TB drive show about 931 GB?', 'answer' => 'Drive makers use decimal units (1 TB = 10¹² bytes) and many systems show binary units (1 TiB = 2⁴⁰ bytes). 1 TB is about 0.909 TiB, shown as "931 GB".'],
            ['question' => 'What is the difference between b and B?', 'answer' => 'A lowercase b is a bit and an uppercase B is a byte, which is 8 bits. Network speeds are usually in bits.'],
        ],
        'labels' => [
            'invalid' => 'Not a number: :value',
            'invalid_unit' => 'Unknown unit: :value',
            'unknown_unit' => 'Choose a unit to convert from and to',
        ],
    ],

    'currency-converter' => [
        'name' => 'Currency Converter',
        'title' => 'Currency Converter: USD, EUR, GBP, JPY, VND & 60 Currencies',
        'description' => 'Convert money between 60 world currencies, including US dollars, euros, pounds, yen and Vietnamese dong, with exchange rates updated daily.',
        'faq' => [
            ['question' => 'How often are the exchange rates updated?', 'answer' => 'Once a day. They are mid-market rates, halfway between the buy and sell price, so your bank or card may give you a slightly different rate.'],
            ['question' => 'Can I share a conversion?', 'answer' => 'Yes. The page address keeps your amount and currencies, so you can bookmark it or send the link to someone.'],
        ],
        'labels' => [
            'amount' => 'Amount',
            'rate_updated' => 'Mid-market rate · updated :date',
            'common_amounts' => 'Common amounts',
            'other_currencies' => 'In other currencies',
            'invalid' => 'Not an amount: :value',
            'rates_unavailable' => 'Exchange rates could not be loaded. Check your connection and try again.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy Fee Calculator',
        'title' => 'Etsy Fee Calculator - Etsy Fees, Profit & Break-Even Price',
        'description' => 'Calculate Etsy listing, transaction, payment processing and Offsite Ads fees, and see your profit and margin on every sale.',
        'faq' => [
            ['question' => 'What fees does Etsy charge per sale?', 'answer' => 'A $0.20 listing fee, a 6.5% transaction fee on the item price plus shipping, and a payment processing fee, which is 3% + $0.25 in the US. Offsite Ads add 12% or 15% when an ad brings the sale.'],
            ['question' => 'What should I enter as my costs?', 'answer' => 'Everything the item costs you: materials, packaging and the postage you pay. Leave shipping or costs at 0 if they do not apply.'],
            ['question' => 'What is the break-even price?', 'answer' => 'The lowest item price at which the sale covers all Etsy fees and your costs, so your profit is zero.'],
            ['question' => 'Are the fees always exact?', 'answer' => 'They follow Etsy\'s published standard rates. Some countries add a regulatory operating fee or currency conversion fee, and sales tax is not included, so check your Etsy payment account for the final amount.'],
        ],
        'fields' => [
            'price' => 'Item price',
            'shipping' => 'Shipping charged',
            'costs' => 'Your costs',
        ],
        'labels' => [
            'order_total' => 'Order total',
            'total_fees' => 'Total fees',
            'of_order' => ':percent of the order',
            'costs' => 'Your costs',
            'profit' => 'Profit',
            'margin' => 'Margin',
            'break_even' => 'Break-even price',
            'break_even_hint' => 'Lowest price with no loss',
            'listing_fee' => 'Listing fee',
            'transaction_fee' => 'Transaction fee',
            'processing_fee' => 'Payment processing',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify Fee Calculator',
        'title' => 'Shopify Fee Calculator - Transaction Fees & Profit per Order',
        'description' => 'Calculate Shopify Payments card fees and third-party transaction fees on the Basic, Grow and Advanced plans, and see your profit per order.',
        'faq' => [
            ['question' => 'How much does Shopify take per sale?', 'answer' => 'With Shopify Payments in the US, online card payments cost 2.9% + $0.30 on Basic, 2.7% + $0.30 on Grow and 2.5% + $0.30 on Advanced.'],
            ['question' => 'What is the third-party transaction fee?', 'answer' => 'If you use another payment provider such as PayPal, Shopify charges 2% on Basic, 1% on Grow and 0.6% on Advanced, on top of the provider\'s own fee.'],
            ['question' => 'Is the monthly plan price included?', 'answer' => 'No. The calculator shows the fees on each order. Divide your monthly plan price by your number of orders to see its cost per order.'],
        ],
        'fields' => [
            'price' => 'Item price',
            'shipping' => 'Shipping charged',
            'costs' => 'Your costs',
        ],
        'labels' => [
            'order_total' => 'Order total',
            'total_fees' => 'Total fees',
            'of_order' => ':percent of the order',
            'costs' => 'Your costs',
            'profit' => 'Profit',
            'margin' => 'Margin',
            'break_even' => 'Break-even price',
            'break_even_hint' => 'Lowest price with no loss',
            'card_fee' => 'Card fee',
            'third_party_fee' => 'Third-party fee',
            'paypal_fee' => 'PayPal fee',
            'gateway_note' => 'Your payment provider\'s own fees are not included.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay Fee Calculator',
        'title' => 'eBay Fee Calculator - Final Value Fees & Profit',
        'description' => 'Calculate eBay final value fees, the per-order fee and Promoted Listings costs, and see your profit and break-even price.',
        'faq' => [
            ['question' => 'How much is the eBay final value fee?', 'answer' => 'For most categories in the US it is 13.6% of the total the buyer pays, up to $7,500, and 2.35% above that. Some categories use other rates, so you can change the rate.'],
            ['question' => 'What is the per-order fee?', 'answer' => '$0.30 for orders of $10 or less and $0.40 for larger orders.'],
            ['question' => 'How are Promoted Listings counted?', 'answer' => 'Enter your ad rate. The calculator charges it on the order total, which is how a promoted sale is billed.'],
            ['question' => 'Is sales tax included?', 'answer' => 'No. eBay also charges the final value fee on sales tax it collects, so your real fee can be slightly higher.'],
        ],
        'fields' => [
            'price' => 'Item price',
            'shipping' => 'Shipping charged',
            'costs' => 'Your costs',
        ],
        'labels' => [
            'order_total' => 'Order total',
            'total_fees' => 'Total fees',
            'of_order' => ':percent of the order',
            'costs' => 'Your costs',
            'profit' => 'Profit',
            'margin' => 'Margin',
            'break_even' => 'Break-even price',
            'break_even_hint' => 'Lowest price with no loss',
            'final_value_fee' => 'Final value fee',
            'per_order_fee' => 'Per-order fee',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal Fee Calculator',
        'title' => 'PayPal Fee Calculator - Fees & How Much to Ask For',
        'description' => 'See how much PayPal takes from a payment, or how much to request so you receive an exact amount after fees.',
        'faq' => [
            ['question' => 'How much does PayPal charge?', 'answer' => 'In the US, PayPal Checkout payments cost 3.49% + $0.49, card payments 2.99% + $0.49 and goods and services payments 2.99%. International payments add 1.5%.'],
            ['question' => 'How do I receive an exact amount?', 'answer' => 'Choose "Amount to request" and enter what you want to receive. The calculator finds the amount to ask for so that you get it after fees.'],
            ['question' => 'Which payment type should I choose?', 'answer' => 'PayPal Checkout for payments through a PayPal button on your website, card payment for cards paid through PayPal, and goods and services for payments sent to you from a PayPal account.'],
        ],
        'fields' => [
            'amount' => 'Payment amount',
            'target' => 'Amount you want to receive',
        ],
        'labels' => [
            'payment' => 'Payment',
            'fee' => 'PayPal fee',
            'you_receive' => 'You receive',
            'request' => 'Amount to request',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Profit Margin Calculator',
        'title' => 'Profit Margin Calculator - Margin, Markup & Selling Price',
        'description' => 'Calculate profit, margin and markup from cost and price, or find the selling price for a target margin or markup.',
        'faq' => [
            ['question' => 'What is the difference between margin and markup?', 'answer' => 'Margin is profit as a share of the selling price. Markup is profit as a share of the cost. A $40 item sold for $100 has a 60% margin and a 150% markup.'],
            ['question' => 'How do I find the price for a target margin?', 'answer' => 'Choose "Price from margin" and enter the cost and the margin you want. The price is cost ÷ (1 − margin).'],
            ['question' => 'Why can\'t the margin be 100%?', 'answer' => 'A 100% margin means the item costs nothing, so no price can reach it from a real cost.'],
        ],
        'fields' => [
            'cost' => 'Cost',
            'price' => 'Selling price',
            'margin' => 'Target margin',
            'markup' => 'Target markup',
        ],
        'labels' => [
            'margin_too_high' => 'The margin must be below 100%',
            'cost' => 'Cost',
            'price' => 'Price',
            'profit' => 'Profit',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],
    'loan-calculator' => [
        'name' => 'Loan Calculator',
        'title' => 'Loan Calculator - Monthly Payment, Interest & Payoff Time',
        'description' => 'Calculate the monthly payment, total interest and total cost of a loan, and see how extra payments shorten it.',
        'faq' => [
            ['question' => 'How is the monthly payment calculated?', 'answer' => 'It uses the standard amortization formula: payment = P × r ÷ (1 − (1 + r)^−n), where P is the loan amount, r the monthly rate (annual rate ÷ 12) and n the number of months.'],
            ['question' => 'What does an extra monthly payment do?', 'answer' => 'Every extra amount goes straight to the principal, so less interest builds up each month. The loan ends sooner and costs less in total.'],
            ['question' => 'Does it include fees, insurance or taxes?', 'answer' => 'No. It covers principal and interest at a fixed rate. Add any loan fees, insurance or property taxes separately.'],
            ['question' => 'What if the interest rate is 0%?', 'answer' => 'The loan amount is simply divided by the number of months, and no interest is charged.'],
        ],
        'fields' => [
            'amount' => 'Loan amount',
            'rate' => 'Annual interest rate',
            'term_years' => 'Loan term (years)',
            'term_months' => 'Loan term (months)',
            'extra' => 'Extra monthly payment',
        ],
        'labels' => [
            'term_required' => 'Enter a loan term of at least 1 month',
            'term_too_long' => 'The loan term can be at most 100 years',
            'monthly_payment' => 'Monthly payment',
            'includes_extra' => 'Includes :amount extra',
            'total_interest' => 'Total interest',
            'of_total' => ':percent of the total paid',
            'interest_saved' => ':amount less interest',
            'total_paid' => 'Total paid',
            'payoff_time' => 'Payoff time',
            'payments' => ':count monthly payments',
            'time_saved' => ':time sooner',
            'principal' => 'Loan amount',
            'interest' => 'Interest',
            'note' => 'Assumes a fixed interest rate, monthly payments and no fees.',
        ],
    ],
    'mortgage-calculator' => [
        'name' => 'Mortgage Calculator',
        'title' => 'Mortgage Calculator - Monthly Payment with Taxes & Insurance',
        'description' => 'Calculate your monthly mortgage payment from the home price, down payment, rate and term, including property tax, insurance and HOA dues.',
        'faq' => [
            ['question' => 'What is included in the monthly payment?', 'answer' => 'Principal and interest on the loan, plus one twelfth of the yearly property tax and home insurance, plus any monthly HOA dues.'],
            ['question' => 'How much down payment do I need?', 'answer' => 'It depends on the lender and loan type. 20% is common because it usually avoids private mortgage insurance (PMI), but many loans accept less.'],
            ['question' => 'Is PMI included?', 'answer' => 'No. If your down payment is below 20%, your lender may add PMI. Add its yearly cost to the home insurance field to include it.'],
            ['question' => 'Does it work for adjustable-rate mortgages?', 'answer' => 'It assumes a fixed rate for the whole term. For an adjustable-rate mortgage, it shows the payment for the current rate only.'],
        ],
        'fields' => [
            'price' => 'Home price',
            'down_payment' => 'Down payment',
            'rate' => 'Annual interest rate',
            'term_years' => 'Loan term (years)',
            'property_tax' => 'Property tax per year',
            'insurance' => 'Home insurance per year',
            'hoa' => 'HOA dues per month',
        ],
        'labels' => [
            'down_payment_too_high' => 'The down payment can be at most 100%',
            'term_required' => 'Enter a loan term of at least 1 year',
            'monthly_payment' => 'Monthly payment',
            'principal_interest' => 'Principal & interest',
            'of_payment' => ':percent of the payment',
            'loan_amount' => 'Loan amount',
            'down_payment_amount' => ':amount down payment',
            'total_interest' => 'Total interest',
            'over_term' => 'Over :count monthly payments',
            'property_tax' => 'Property tax',
            'insurance' => 'Home insurance',
            'hoa' => 'HOA dues',
            'taxes_fees' => 'Taxes, insurance & HOA',
            'note' => 'Assumes a fixed interest rate. PMI and closing costs are not included.',
        ],
    ],
    'compound-interest-calculator' => [
        'name' => 'Compound Interest Calculator',
        'title' => 'Compound Interest Calculator - Savings & Investment Growth',
        'description' => 'See how a starting amount and monthly contributions grow with compound interest, compounded annually, quarterly, monthly or daily.',
        'faq' => [
            ['question' => 'What is compound interest?', 'answer' => 'Interest that is added to your balance and then earns interest itself. Over time, the interest on interest grows faster than the deposits.'],
            ['question' => 'What does the compounding frequency change?', 'answer' => 'How often interest is added. The more often it is added, the more you earn at the same rate: 7% compounded monthly is an effective 7.23% a year.'],
            ['question' => 'When are contributions added?', 'answer' => 'At the end of every month. Each contribution then earns interest for the months that are left.'],
            ['question' => 'Does it include taxes or inflation?', 'answer' => 'No. The result is the balance before taxes, fees and inflation.'],
        ],
        'fields' => [
            'principal' => 'Starting amount',
            'contribution' => 'Monthly contribution',
            'rate' => 'Annual interest rate',
            'years' => 'Years',
        ],
        'labels' => [
            'years_too_long' => 'Enter at most 100 years',
            'final_balance' => 'Final balance',
            'interest_earned' => 'Interest earned',
            'of_balance' => ':percent of the final balance',
            'total_contributions' => 'Total contributions',
            'effective_rate' => 'Effective annual rate',
            'effective_rate_hint' => 'Rate with compounding included',
            'principal' => 'Starting amount',
            'contributions' => 'Monthly contributions',
            'interest' => 'Interest',
            'note' => 'Contributions are added at the end of each month. Taxes, fees and inflation are not included.',
        ],
    ],
    'savings-goal-calculator' => [
        'name' => 'Savings Goal Calculator',
        'title' => 'Savings Goal Calculator - How Much to Save Each Month',
        'description' => 'Find out how much to save each month to reach a savings goal by a deadline, counting what you have already and the interest it earns.',
        'faq' => [
            ['question' => 'How is the monthly deposit calculated?', 'answer' => 'Your current savings grow with interest until the deadline. The calculator finds the equal monthly deposit that covers the rest of the goal, including the interest those deposits earn.'],
            ['question' => 'What if I have no interest?', 'answer' => 'Enter 0%. The monthly deposit is then the amount still needed divided by the number of months.'],
            ['question' => 'Why is the monthly deposit 0?', 'answer' => 'Your current savings reach the goal on their own with the interest they earn, so no deposits are needed.'],
        ],
        'fields' => [
            'goal' => 'Savings goal',
            'current' => 'Current savings',
            'rate' => 'Annual interest rate',
            'years' => 'Years to reach the goal',
        ],
        'labels' => [
            'years_required' => 'Enter at least 1 year',
            'years_too_long' => 'Enter at most 100 years',
            'monthly_deposit' => 'Monthly deposit',
            'for_months' => 'For :count months',
            'total_deposits' => 'Total deposits',
            'interest_earned' => 'Interest earned',
            'final_balance' => 'Final balance',
            'reached_without_deposits' => 'Your current savings reach the goal on their own',
            'current' => 'Current savings',
            'deposits' => 'Monthly deposits',
            'interest' => 'Interest',
            'note' => 'Interest is compounded monthly and deposits are made at the end of each month.',
        ],
    ],
    'roi-calculator' => [
        'name' => 'ROI Calculator',
        'title' => 'ROI Calculator - Return on Investment & Annualized ROI',
        'description' => 'Calculate the return on investment, the gain or loss and the annualized ROI from the amount invested, the amount returned and the time held.',
        'faq' => [
            ['question' => 'How is ROI calculated?', 'answer' => 'ROI = (amount returned − amount invested) ÷ amount invested. An investment of 10,000 that returns 15,000 has a 50% ROI.'],
            ['question' => 'What is annualized ROI?', 'answer' => 'The yearly growth rate that gives the same result, also called CAGR: (returned ÷ invested)^(1 ÷ years) − 1. It lets you compare investments held for different lengths of time.'],
            ['question' => 'Can ROI be negative?', 'answer' => 'Yes. If you get back less than you put in, the ROI is negative and shows the share you lost.'],
        ],
        'fields' => [
            'invested' => 'Amount invested',
            'returned' => 'Amount returned',
            'years' => 'Years held',
        ],
        'labels' => [
            'invested_required' => 'Enter the amount invested',
            'roi' => 'ROI',
            'gain' => 'Gain',
            'annualized_roi' => 'Annualized ROI',
            'annualized_hint' => 'Enter the years held to see it',
            'multiple' => 'Money multiple',
            'returned' => 'Amount returned',
            'invested' => 'Amount invested',
        ],
    ],
    'virtual-piano' => [
        'name' => 'Virtual Piano',
        'title' => 'Virtual Piano - Play Piano Online with Your Keyboard',
        'description' => 'Play the piano in your browser with a mouse, touch, computer keyboard or MIDI keyboard, and see the name of every note and chord you play.',
        'faq' => [
            ['question' => 'Which computer keys play the piano?', 'answer' => 'A, S, D, F, G, H, J, K, L and ; play white keys, and W, E, T, Y, U, O and P play black keys. Z and X move an octave down and up.'],
            ['question' => 'Why do some chords not sound from my computer keyboard?', 'answer' => 'Many computer keyboards cannot report certain combinations of three or more keys at once. Touch, or a MIDI keyboard, has no such limit.'],
            ['question' => 'Can I connect a real digital piano?', 'answer' => 'Yes, if it has USB or Bluetooth MIDI and your browser supports Web MIDI, as Chrome, Edge and Firefox do. The connect button is hidden when the browser does not support it.'],
        ],
        'labels' => [
            'keyboard' => 'Piano keyboard',
            'playing' => 'You are playing',
            'octave' => 'Computer keys start at',
            'octave_down' => 'One octave down',
            'octave_up' => 'One octave up',
            'connect_midi' => 'Connect MIDI keyboard',
            'midi_connected' => 'Connected: :name',
            'midi_none' => 'No MIDI keyboard found. Plug one in and it connects by itself.',
            'midi_denied' => 'The browser blocked MIDI access. Allow it in the site settings and try again.',
        ],
    ],
    'piano-chord-finder' => [
        'name' => 'Piano Chord Finder',
        'title' => 'Piano Chord Finder - Chords, Notes & Inversions',
        'description' => 'See which piano keys make up any chord. Pick a root, a chord type and an inversion to get the notes, the chord symbol and the sound.',
        'faq' => [
            ['question' => 'What is an inversion?', 'answer' => 'The same chord with a different note at the bottom. C major is C–E–G in root position, E–G–C in first inversion and G–C–E in second inversion.'],
            ['question' => 'What does the slash in C/E mean?', 'answer' => 'The letter after the slash is the lowest note. C/E is a C major chord with E at the bottom, which is its first inversion.'],
            ['question' => 'Why is a black key called D♭ in one chord and C♯ in another?', 'answer' => 'It is the same key. The name depends on the chord, because each chord note uses its own letter. The finder picks the root name that needs the fewest sharps and flats.'],
        ],
        'labels' => [
            'keyboard' => 'Piano keyboard',
            'inversion_missing' => 'This chord has no 3rd inversion here, so the 2nd inversion is shown.',
            'play_chord' => 'Play chord',
            'play_notes' => 'One note at a time',
        ],
    ],
    'piano-scale-finder' => [
        'name' => 'Piano Scale Finder',
        'title' => 'Piano Scale Finder - Scales, Notes & Fingering',
        'description' => 'See the keys, notes and finger numbers of major, minor, pentatonic, blues and modal scales on the piano, and hear each one played.',
        'faq' => [
            ['question' => 'What do the finger numbers mean?', 'answer' => 'Both hands count from the thumb: 1 is the thumb, 2 the index finger, 3 the middle finger, 4 the ring finger and 5 the little finger.'],
            ['question' => 'Is this the only correct fingering?', 'answer' => 'No. It is a widely taught fingering for one octave going up; play it in reverse to come down. Teachers and books differ on some scales, and longer runs change the finger on the top note.'],
            ['question' => 'What is the difference between the minor scales?', 'answer' => 'Natural minor uses the notes of its key signature. Harmonic minor raises the 7th note. Melodic minor raises the 6th and 7th; it is traditionally played that way going up and as natural minor coming down. Here it is played the same both ways.'],
        ],
        'labels' => [
            'keyboard' => 'Piano keyboard',
            'notes' => 'Notes',
            'degrees' => 'Degrees',
            'finger_numbers' => '1 is the thumb and 5 is the little finger.',
            'no_fingering' => 'Fingering is shown for the major, natural minor and harmonic minor scales.',
            'play_scale' => 'Play scale',
        ],
    ],
    'piano-note-trainer' => [
        'name' => 'Piano Note Trainer',
        'title' => 'Piano Note Trainer - Practice Reading Sheet Music',
        'description' => 'Learn to read piano notes. See a note on the treble or bass staff, press its key and track your accuracy and streak.',
        'faq' => [
            ['question' => 'How is the score counted?', 'answer' => 'Only your first try at each note counts. Using a hint counts as a miss, and skipping a note does not change the score.'],
            ['question' => 'Does the octave matter?', 'answer' => 'Yes. Each place on the staff is one exact key, so the right letter in another octave is marked wrong. Every C on the keyboard is labeled to help you find your way.'],
            ['question' => 'Can I answer on my own piano?', 'answer' => 'Yes, with a digital piano connected over MIDI in a browser that supports it, such as Chrome, Edge or Firefox.'],
        ],
        'labels' => [
            'keyboard' => 'Piano keyboard',
            'staff' => 'Staff with one note to read',
            'prompt' => 'Which key is this note?',
            'correct_answer' => 'Correct, it is :note',
            'wrong_answer' => 'That was :note. Try again.',
            'score' => 'First try',
            'accuracy' => 'Accuracy',
            'streak' => 'Streak',
            'best_streak' => 'Best streak',
            'hint' => 'Show key',
            'skip' => 'Skip',
            'reset' => 'Start over',
            'connect_midi' => 'Connect MIDI keyboard',
            'midi_connected' => 'Connected: :name',
            'midi_none' => 'No MIDI keyboard found. Plug one in and it connects by itself.',
            'midi_denied' => 'The browser blocked MIDI access. Allow it in the site settings and try again.',
        ],
    ],
    'metronome' => [
        'name' => 'Metronome',
        'title' => 'Online Metronome - Free BPM Click with Tap Tempo',
        'description' => 'Keep steady time with an online metronome from 30 to 250 BPM, with an accented first beat, subdivisions and tap tempo.',
        'faq' => [
            ['question' => 'What does BPM mean?', 'answer' => 'Beats per minute. At 60 BPM there is one beat every second, and at 120 BPM two.'],
            ['question' => 'How do I find the tempo of a song?', 'answer' => 'Press Tap on every beat. After a few taps the metronome shows the average tempo. Wait two seconds to start again.'],
            ['question' => 'What tempo should I practice at?', 'answer' => 'Start at a speed where you make no mistakes, even if it feels slow. Raise it by 2 to 5 BPM once you can play the passage cleanly several times in a row.'],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM slower',
            'faster' => '1 BPM faster',
            'start' => 'Start',
            'stop' => 'Stop',
            'tap' => 'Tap tempo',
        ],
    ],
    'percentage-calculator' => [
        'name' => 'Percentage Calculator',
        'title' => 'Percentage Calculator - Percent Of, Increase & Discount',
        'description' => 'Work out a percentage of a number, what percent one number is of another, a percentage change, or a price after a discount or increase.',
        'faq' => [
            ['question' => 'How do I calculate a percentage of a number?', 'answer' => 'Multiply the number by the percentage and divide by 100. 20% of 150 is 150 × 20 ÷ 100 = 30.'],
            ['question' => 'How do I calculate a percentage increase?', 'answer' => 'Subtract the old number from the new one, divide by the old number and multiply by 100. From 80 to 100 is (100 − 80) ÷ 80 × 100 = 25%.'],
            ['question' => 'Why does a 20% increase followed by a 20% decrease not return to the start?', 'answer' => 'Each percentage is taken from a different number. 100 plus 20% is 120, and 20% of 120 is 24, so you end at 96.'],
        ],
        'fields' => [
            'percent' => 'Percentage',
            'number' => 'Number',
            'part' => 'Part',
            'whole' => 'Whole',
            'from_value' => 'Old number',
            'to_value' => 'New number',
        ],
        'labels' => [
            'result' => 'Result',
            'remaining' => 'Remainder',
            'increase' => 'Increase',
            'decrease' => 'Decrease',
            'difference' => 'Difference',
            'added' => 'Added',
            'saved' => 'Taken off',
            'percent' => 'Percentage',
            'number' => 'Number',
            'part' => 'Part',
            'whole' => 'Whole',
            'from_value' => 'Old number',
            'to_value' => 'New number',
            'formula' => 'Formula',
            'whole_required' => 'The whole cannot be 0',
            'from_required' => 'The old number cannot be 0',
        ],
    ],
    'age-calculator' => [
        'name' => 'Age Calculator',
        'title' => 'Age Calculator - Exact Age in Years, Months & Days',
        'description' => 'Find your exact age in years, months and days from your date of birth, plus the total days you have lived and the time to your next birthday.',
        'faq' => [
            ['question' => 'How is the age calculated?', 'answer' => 'It counts the full years since the date of birth, then the full months, then the days left over. Leap years and the different lengths of months are taken into account.'],
            ['question' => 'Can I find my age on another date?', 'answer' => 'Yes. Change the second date to any day after the date of birth, in the past or the future.'],
            ['question' => 'What if I was born on 29 February?', 'answer' => 'In years without a 29 February, this calculator counts your birthday on 28 February.'],
        ],
        'fields' => [
            'birth_date' => 'Date of birth',
            'on_date' => 'Age on this date',
        ],
        'labels' => [
            'age' => 'Age',
            'next_birthday' => 'Time to next birthday',
            'born_on' => 'Born on',
            'total_months' => 'Total months',
            'total_weeks' => 'Total weeks',
            'total_days' => 'Total days',
            'total_hours' => 'Total hours',
            'next_age' => 'Age on next birthday',
            'date_required' => 'Enter both dates',
            'birth_after' => 'The date of birth must be before the other date',
        ],
    ],
    'bmi-calculator' => [
        'name' => 'BMI Calculator',
        'title' => 'BMI Calculator - Body Mass Index in kg or lb',
        'description' => 'Calculate your body mass index (BMI) from height and weight, see its category and find the healthy weight range for your height.',
        'faq' => [
            ['question' => 'How is BMI calculated?', 'answer' => 'BMI is your weight in kilograms divided by the square of your height in meters. At 65 kg and 1.70 m it is 65 ÷ (1.70 × 1.70) = 22.5.'],
            ['question' => 'Which categories should I choose?', 'answer' => 'The WHO categories are used internationally. The Asia-Pacific ones start overweight at 23 and obesity at 25, because health risks appear at a lower BMI in many Asian populations.'],
            ['question' => 'Is BMI accurate for everyone?', 'answer' => 'No. It cannot tell muscle from fat, so it can mislead for athletes and older people. It is not meant for pregnancy, and children need charts for their age and sex. A doctor can assess your health properly.'],
        ],
        'fields' => [
            'height_cm' => 'Height (cm)',
            'weight_kg' => 'Weight (kg)',
            'height_ft' => 'Height (feet)',
            'height_in' => 'Height (inches)',
            'weight_lb' => 'Weight (pounds)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Healthy weight range',
            'for_your_height' => 'for your height',
            'underweight' => 'Underweight',
            'healthy' => 'Healthy weight',
            'overweight' => 'Overweight',
            'obese' => 'Obesity',
            'size_required' => 'Enter your height and weight',
            'height_unlikely' => 'Check the height. It should be between 50 and 300 cm',
            'note' => 'For adults only. BMI is a screening measure, not a diagnosis.',
        ],
    ],
    'image-cropper' => [
        'name' => 'Image Cropper',
        'title' => 'Crop Images Online - Free Photo Cropper',
        'description' => 'Crop a JPG, PNG or WebP image by dragging a box, with fixed ratios such as square, 16:9 and 4:5 or an exact size in pixels. Runs in your browser.',
        'faq' => [
            ['question' => 'How do I crop to an exact size?', 'answer' => 'Type the width and height in pixels, then drag the box to the part you want to keep.'],
            ['question' => 'Does cropping reduce the quality?', 'answer' => 'The part you keep is not resized. A PNG stays lossless, while a JPG or WebP is saved again at high quality.'],
            ['question' => 'Is my image uploaded?', 'answer' => 'No. The image is cropped in your browser and never leaves your device.'],
        ],
        'labels' => [
            'crop_area' => 'Crop area: drag it or use the arrow keys to move it',
            'unsupported' => 'Your browser cannot open this image. Try a PNG, JPG, GIF or WebP file',
            'original_size' => 'was :size',
        ],
    ],
    'password-generator' => [
        'name' => 'Password Generator',
        'title' => 'Strong Password Generator - Random & Secure',
        'description' => 'Generate strong random passwords. Choose the length and whether to use uppercase, lowercase, numbers and symbols. Created in your browser.',
        'faq' => [
            ['question' => 'How long should a password be?', 'answer' => 'Use at least 12 characters, and 16 or more for important accounts. Extra length adds more strength than extra symbols.'],
            ['question' => 'Are these passwords safe to use?', 'answer' => 'Yes. They come from your browser\'s cryptographic random generator and are never sent or stored. Save the one you use in a password manager.'],
            ['question' => 'What are look-alike characters?', 'answer' => 'Characters that are easy to confuse: I, l and 1, and O, o and 0. Leave them out if someone has to read or type the password by hand.'],
        ],
        'labels' => [
            'choose_characters' => 'Turn on at least one kind of character',
        ],
    ],
    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum Generator',
        'title' => 'Lorem Ipsum Generator - Placeholder Text',
        'description' => 'Generate lorem ipsum placeholder text by paragraphs, sentences or words, as plain text or with HTML paragraph tags.',
        'faq' => [
            ['question' => 'What is lorem ipsum?', 'answer' => 'Scrambled Latin used to fill a layout before the real text is ready. It is based on a work by Cicero from 45 BC.'],
            ['question' => 'Why not use real text?', 'answer' => 'Readable text draws attention to its meaning. Placeholder text lets people judge the layout, fonts and spacing.'],
            ['question' => 'Can I get it as HTML?', 'answer' => 'Yes. Turn on the HTML tags option to wrap each paragraph in <p> tags.'],
        ],
    ],
    'text-diff' => [
        'name' => 'Text Diff Checker',
        'title' => 'Text Diff - Compare Two Texts Online',
        'description' => 'Compare two texts and see what was added, removed or changed, line by line and word by word. Your text stays in your browser.',
        'faq' => [
            ['question' => 'What do the colors mean?', 'answer' => 'Red lines are only in the original text and green lines are only in the changed text. The words that differ inside a line are highlighted more strongly.'],
            ['question' => 'Can I ignore spaces or capital letters?', 'answer' => 'Yes. Turn on Ignore spaces or Ignore case, and lines that differ only in that way count as the same.'],
            ['question' => 'What does Copy give me?', 'answer' => 'A unified diff, the format used by Git and patch tools, with − for removed lines and + for added ones.'],
        ],
        'labels' => [
            'placeholder_original' => 'Paste the first version here',
            'placeholder_changed' => 'Paste the second version here',
            'empty' => 'Paste two versions of a text to see the differences.',
            'identical' => 'The texts are the same',
            'added' => 'Lines added: :count',
            'removed' => 'Lines removed: :count',
        ],
    ],
    'regex-tester' => [
        'name' => 'Regex Tester',
        'title' => 'Regex Tester - Test Regular Expressions Online',
        'description' => 'Test a regular expression against your text. See every match highlighted with its position and groups, and preview a replacement.',
        'faq' => [
            ['question' => 'Which regex syntax does it use?', 'answer' => 'JavaScript, as run by your browser. Most patterns work the same in PHP, Python and Java, but some features differ, such as lookbehind and named groups.'],
            ['question' => 'How do I use groups in the replacement?', 'answer' => 'Write $1 for the first group, $2 for the second, $<name> for a named group and $& for the whole match.'],
            ['question' => 'Why does it say my pattern takes too long?', 'answer' => 'Nested repeats such as (a+)+ can make the engine try a huge number of combinations. The test stops after 2 seconds so the page does not freeze.'],
        ],
        'labels' => [
            'placeholder_pattern' => 'e.g. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Paste the text to search',
            'placeholder_replacement' => 'e.g. $1',
            'hint_pattern' => 'Without slashes around it. Set the flags above.',
            'hint_replacement' => 'Optional. Fill it in to see the text after replacing.',
            'empty' => 'Enter a pattern to see its matches.',
            'match_count' => 'Matches: :count',
            'replaced' => 'After replacing',
            'too_slow' => 'This pattern takes too long. Simplify it, for example by removing nested repeats.',
        ],
    ],
    'code-minifier' => [
        'name' => 'HTML, CSS & JavaScript Minifier',
        'title' => 'HTML, CSS & JS Minifier - Make Code Smaller Online',
        'description' => 'Remove comments and extra spaces from HTML, CSS or JavaScript so pages load faster. The code is processed in your browser.',
        'faq' => [
            ['question' => 'Does minifying change how my code works?', 'answer' => 'No. This tool only removes comments and whitespace that browsers ignore. It does not rename variables or rewrite your code.'],
            ['question' => 'Can I turn minified code back into readable code?', 'answer' => 'Yes, use the Code Beautifier to add line breaks and indentation again. Comments are gone for good, so keep your original file.'],
            ['question' => 'Why is the JavaScript result bigger than with other minifiers?', 'answer' => 'Build tools such as Terser also shorten variable names and rewrite expressions. That saves more, but it can break code that relies on names.'],
        ],
        'labels' => [
            'invalid_javascript' => 'This JavaScript has a syntax error',
        ],
    ],
    'yaml-formatter' => [
        'name' => 'YAML Formatter',
        'title' => 'YAML Formatter & Validator - Fix Indentation Online',
        'description' => 'Format YAML with consistent indentation, check it for errors and sort its keys. Comments, quotes and numbers stay as you wrote them.',
        'faq' => [
            ['question' => 'Are my comments kept?', 'answer' => 'Yes. Comments stay next to the key or value they belong to. Blank lines are removed.'],
            ['question' => 'Does formatting change my values?', 'answer' => 'No. Values such as 1.10, yes and 0o14 are written back exactly as typed, and quoted text stays quoted.'],
            ['question' => 'Why does YAML not accept tabs?', 'answer' => 'The YAML standard only allows spaces for indentation. Replace each tab with spaces, then format again.'],
        ],
        'labels' => [
            'invalid' => 'Invalid YAML',
            'comments_removed' => 'Comments could not be kept in this file',
        ],
    ],
    'cron-explainer' => [
        'name' => 'Cron Expression Explainer',
        'title' => 'Cron Expression Explainer - Meaning & Next Run Times',
        'description' => 'Paste a cron schedule to see what each field means and the next times it will run in your time zone.',
        'faq' => [
            ['question' => 'What do the five fields mean?', 'answer' => 'From left to right: minute, hour, day of the month, month and day of the week. An asterisk means every value.'],
            ['question' => 'What does */15 mean?', 'answer' => 'Every 15 units, starting from the lowest value. In the minute field it means at 0, 15, 30 and 45 minutes past the hour.'],
            ['question' => 'Why does my job run on days I did not expect?', 'answer' => 'If you set both the day of the month and the day of the week, cron runs when either one matches, not only when both do.'],
        ],
        'labels' => [
            'minute' => 'Minute',
            'hour' => 'Hour',
            'day' => 'Day of the month',
            'month' => 'Month',
            'weekday' => 'Day of the week',
            'every_minute' => 'every minute',
            'every_hour' => 'every hour',
            'every_day' => 'every day',
            'every_month' => 'every month',
            'every_weekday' => 'every day of the week',
            'either_day' => 'Runs when either the day of the month or the day of the week matches.',
            'next_runs' => 'Next runs',
            'never' => 'This schedule never runs, because the date does not exist.',
            'five_fields' => 'A cron schedule needs 5 fields: ":line"',
            'seconds_field' => 'This looks like a schedule with a seconds field. Remove the first field and use 5 fields: ":line"',
            'invalid_field' => ':field: ":value" is not valid',
        ],
    ],
    'html-entities' => [
        'name' => 'HTML Entity Encoder & Decoder',
        'title' => 'HTML Entity Encoder & Decoder - Escape HTML Online',
        'description' => 'Turn characters such as <, > and & into HTML entities so they show as text, or turn entities back into normal characters.',
        'faq' => [
            ['question' => 'When do I need to encode HTML?', 'answer' => 'When you want a page to show code or special characters as text. Without encoding, the browser reads <b> as a tag instead of showing it.'],
            ['question' => 'Which characters are always encoded?', 'answer' => 'The five that have a meaning in HTML: &, <, >, " and \'. Turn on the option to also encode accents, symbols and emoji.'],
            ['question' => 'Does encoding make user input safe?', 'answer' => 'It is safe for text between tags and in quoted attributes. It is not enough inside scripts, styles or links, so use your framework\'s own escaping there.'],
        ],
    ],
    'remove-duplicate-lines' => [
        'name' => 'Remove Duplicate Lines',
        'title' => 'Remove Duplicate Lines Online - Clean Up a List',
        'description' => 'Delete repeated lines from a list and keep the first of each, in the original order. Useful for emails, keywords and logs.',
        'faq' => [
            ['question' => 'Which copy of a line is kept?', 'answer' => 'The first one. The remaining lines stay in the same order.'],
            ['question' => 'Why are two lines that look the same both kept?', 'answer' => 'They may differ in capital letters or spaces. Turn on Ignore case and Trim lines to treat them as the same.'],
            ['question' => 'Is there a size limit?', 'answer' => 'There is no fixed limit. Lists with hundreds of thousands of lines work on most computers, because everything runs in your browser.'],
        ],
    ],
    'sort-lines' => [
        'name' => 'Sort Lines',
        'title' => 'Sort Lines Alphabetically Online - A to Z, Length, Random',
        'description' => 'Put a list in alphabetical order, reverse it, sort it by line length or shuffle it at random.',
        'faq' => [
            ['question' => 'How are numbers sorted?', 'answer' => 'With Sort numbers by value on, "item 2" comes before "item 10". Turn it off to compare digit by digit.'],
            ['question' => 'How are accented letters sorted?', 'answer' => 'By the alphabet of the language you are viewing this site in, so letters such as é or ñ go where a native reader expects them.'],
            ['question' => 'Can I shuffle a list more than once?', 'answer' => 'Yes. Choose another order and then Shuffle again, or edit the text, to get a new random order.'],
        ],
    ],
    'fancy-text-generator' => [
        'name' => 'Fancy Text Generator',
        'title' => 'Fancy Text Generator - Copy & Paste Fonts',
        'description' => 'Turn plain text into bold, italic, script, gothic and other styles to copy into social media bios, posts and chats.',
        'faq' => [
            ['question' => 'Are these real fonts?', 'answer' => 'No. They are special Unicode characters that look like styled letters, so they keep their look wherever you paste them.'],
            ['question' => 'Why do I see empty boxes?', 'answer' => 'The device or app has no font with those characters. Try another style, since bold and italic work in the most places.'],
            ['question' => 'Are there any downsides?', 'answer' => 'Screen readers may skip these letters or read them one by one, and search does not always find them. Use them for decoration, not for important information.'],
        ],
        'labels' => [
            'bold' => 'Bold',
            'italic' => 'Italic',
            'bold_italic' => 'Bold italic',
            'sans_bold' => 'Modern bold',
            'sans_italic' => 'Modern italic',
            'script' => 'Script',
            'bold_script' => 'Bold script',
            'gothic' => 'Gothic',
            'double_struck' => 'Double-struck',
            'monospace' => 'Typewriter',
            'circled' => 'Circles',
            'squared' => 'Squares',
            'wide' => 'Wide',
            'strikethrough' => 'Strikethrough',
            'underline' => 'Underline',
            'upside_down' => 'Upside down',
            'copy' => 'Copy',
            'copied' => 'Copied!',
        ],
    ],
    'favicon-generator' => [
        'name' => 'Favicon Generator',
        'title' => 'Favicon Generator - Make favicon.ico & App Icons from an Image',
        'description' => 'Turn a logo or photo into a favicon.ico and every icon size a website needs, with the HTML to add them.',
        'faq' => [
            ['question' => 'What is in the download?', 'answer' => 'A ZIP with favicon.ico (16, 32 and 48 pixels), PNG icons from 16 to 512 pixels, an Apple touch icon, a web manifest and the HTML code.'],
            ['question' => 'What image should I start with?', 'answer' => 'A square image of at least 512 × 512 pixels with a simple shape. Small details and long text disappear at 16 pixels.'],
            ['question' => 'Why does my old favicon still show?', 'answer' => 'Browsers keep favicons for a long time. Open the page in a private window or clear the cache to see the new one.'],
        ],
        'labels' => [
            'unsupported' => 'This file could not be read as an image',
            'small_image' => 'This image is only :size pixels. The larger icons may look blurry, so use at least 512 × 512 if you can.',
            'html_heading' => 'Add this inside <head>',
        ],
    ],
    'wheel-spinner' => [
        'name' => 'Wheel Spinner',
        'title' => 'Wheel Spinner - Spin the Wheel to Pick a Random Name',
        'description' => 'Add names or choices, spin the wheel and let it pick one at random. For giveaways, classrooms, games and decisions.',
        'faq' => [
            ['question' => 'Is the wheel fair?', 'answer' => 'Yes. Every entry has the same chance on each spin. The winner is chosen by your browser\'s secure random generator before the wheel starts to turn.'],
            ['question' => 'Can I give one entry a better chance?', 'answer' => 'Yes. Add it on more than one line, and each line gets its own slice.'],
            ['question' => 'How do I pick several different winners?', 'answer' => 'Turn on Remove the winner after each spin, so nobody can win twice.'],
        ],
        'labels' => [
            'entry' => 'Option :number',
            'entries' => 'Entries (one per line)',
            'spin' => 'Spin',
            'winner' => 'The winner is',
            'history' => 'Previous results',
            'need_two' => 'Add at least two entries to spin.',
        ],
    ],
    'time-zone-converter' => [
        'name' => 'Time Zone Converter',
        'title' => 'Time Zone Converter - Compare Times Around the World',
        'description' => 'Convert a date and time to another time zone and see what time it is in major cities. Daylight saving time is included.',
        'faq' => [
            ['question' => 'Is daylight saving time taken into account?', 'answer' => 'Yes. The converter uses the rules that apply in each city on the date you choose, not today\'s.'],
            ['question' => 'What is UTC?', 'answer' => 'Coordinated Universal Time, the standard that all time zones are measured from. UTC+7 is 7 hours ahead of it.'],
            ['question' => 'My city is not in the list. What should I choose?', 'answer' => 'Choose a city in the same time zone. For most countries the capital or the largest city is a good match.'],
        ],
        'fields' => [
            'date' => 'Date',
            'time' => 'Time',
        ],
        'labels' => [
            'difference' => 'Time difference',
            'ahead' => ':city is :hours ahead',
            'behind' => ':city is :hours behind',
            'same_time' => 'Same time',
            'skipped' => 'Clocks go forward at this moment, so this time does not exist in the first time zone. The next valid time was used.',
            'date_required' => 'Enter a date and a time',
        ],
    ],
    'vat-calculator' => [
        'name' => 'VAT Calculator',
        'title' => 'VAT Calculator - Add or Remove VAT & GST',
        'description' => 'Add VAT to a price, or find the net price and the tax in a price that already includes it. Works with any rate, including GST and sales tax.',
        'faq' => [
            ['question' => 'How do I remove VAT from a price?', 'answer' => 'Divide the price by 1 plus the rate. With 20% VAT, 120 ÷ 1.20 = 100, so the VAT is 20.'],
            ['question' => 'Why can I not just subtract 20% from the total?', 'answer' => 'Because the VAT is 20% of the net price, not of the total. 20% of 120 is 24, but the VAT in it is only 20.'],
            ['question' => 'Which rate should I use?', 'answer' => 'Rates depend on the country and the product. Check the current rate with your tax authority.'],
        ],
        'fields' => [
            'price' => 'Price',
            'vat_rate' => 'VAT rate',
        ],
        'labels' => [
            'net' => 'Price without VAT',
            'vat' => 'VAT',
            'gross' => 'Price with VAT',
            'price_required' => 'Enter a price',
        ],
    ],
    'vietnam-salary-calculator' => [
        'name' => 'Vietnam Salary Calculator',
        'title' => 'Vietnam Gross to Net Salary Calculator 2027',
        'description' => 'Convert a Vietnamese salary from gross to net or net to gross, with the 2027 insurance rates, family deductions and personal income tax.',
        'faq' => [
            ['question' => 'How is net salary calculated in Vietnam?', 'answer' => 'Net salary is the gross salary minus compulsory insurance (10.5%) and personal income tax. The tax is charged on what is left after insurance and family deductions.'],
            ['question' => 'What are the family deductions?', 'answer' => '15.5 million VND a month for yourself and 6.2 million VND for each registered dependent.'],
            ['question' => 'What is the insurance salary?', 'answer' => 'The salary your company declares for social insurance. If it is lower than your gross salary, enter it. Leave 0 to use the full salary.'],
        ],
        'fields' => [
            'salary' => 'Monthly salary (VND)',
            'dependents' => 'Number of dependents',
            'insurance_salary' => 'Insurance salary (VND, 0 = full salary)',
        ],
        'labels' => [
            'gross' => 'Gross salary',
            'net' => 'Net salary',
            'insurance' => 'Insurance',
            'social' => 'Social insurance',
            'health' => 'Health insurance',
            'unemployment' => 'Unemployment insurance',
            'income' => 'Income before tax',
            'personal_deduction' => 'Personal deduction',
            'dependents_deduction' => 'Dependent deduction',
            'taxable' => 'Taxable income',
            'tax' => 'Personal income tax',
            'note' => 'Estimate for tax residents with a labor contract of 3 months or more, using the rules that apply from 1 January 2027. Tax-free allowances are not included.',
            'salary_required' => 'Enter a salary',
            'salary_too_high' => 'This salary is too high to calculate',
            'insurance_too_high' => 'The insurance salary is too high for this salary',
        ],
    ],
    'tip-calculator' => [
        'name' => 'Tip Calculator',
        'title' => 'Tip Calculator - Split the Bill with Tip',
        'description' => 'Work out the tip on a bill and how much each person pays when you split it.',
        'faq' => [
            ['question' => 'How much should I tip?', 'answer' => 'It depends on the country. In the United States 15% to 20% is usual in restaurants, while in many other countries service is included or a small amount is enough.'],
            ['question' => 'Should I tip on the amount before or after tax?', 'answer' => 'Either is fine. The amount before tax is the traditional choice and gives a slightly lower tip.'],
            ['question' => 'What does rounding up do?', 'answer' => 'Each share goes up to the next whole amount, and the extra is added to the tip.'],
        ],
        'fields' => [
            'bill' => 'Bill',
            'tip_percent' => 'Tip',
            'people' => 'Number of people',
        ],
        'labels' => [
            'per_person' => 'Each person pays',
            'tip' => 'Tip',
            'bill' => 'Bill',
            'total' => 'Total with tip',
            'people' => 'People',
            'tip_per_person' => 'Tip per person',
            'bill_required' => 'Enter the bill amount',
        ],
    ],
    'gpa-calculator' => [
        'name' => 'GPA Calculator',
        'title' => 'GPA Calculator - Grade Point Average by Credits',
        'description' => 'Calculate your grade point average from letter grades on the 4.0 scale, or a weighted average of number grades on any scale.',
        'faq' => [
            ['question' => 'How is a GPA calculated?', 'answer' => 'Multiply the points of each grade by the credits of the course, add the results and divide by the total credits.'],
            ['question' => 'How many points is each letter worth?', 'answer' => 'A is 4, B is 3, C is 2, D is 1 and F is 0. A plus adds 0.3 and a minus takes off 0.3, but A+ also counts as 4.'],
            ['question' => 'Can I use it for grades out of 10, 20 or 100?', 'answer' => 'Yes. Choose number grades and enter every grade on the same scale. The result is on that scale too.'],
        ],
        'labels' => [
            'course' => 'Course',
            'credits' => 'Credits',
            'grade' => 'Grade',
            'add' => 'Add course',
            'remove' => 'Remove course',
            'gpa' => 'GPA',
            'average' => 'Average',
            'total_credits' => 'Total credits',
            'empty' => 'Choose a grade for at least one course.',
        ],
    ],
    'online-timer' => [
        'name' => 'Online Timer',
        'title' => 'Online Timer, Stopwatch & Pomodoro - Free with Sound',
        'description' => 'A countdown timer with sound, a stopwatch with lap times and a Pomodoro timer for focused work, all in one page.',
        'faq' => [
            ['question' => 'Does the timer keep running in another tab?', 'answer' => 'Yes. It keeps counting and still rings while you use other tabs, and the time left shows in the tab title. Do not close the tab or let the computer sleep.'],
            ['question' => 'Why do I hear no sound?', 'answer' => 'Check that Sound is on, the tab is not muted and the volume is up. On a phone, also turn off silent mode.'],
            ['question' => 'What is the Pomodoro technique?', 'answer' => 'You work for 25 minutes, then rest for 5. After four sessions you take a longer break of 15 minutes.'],
        ],
        'labels' => [
            'hours' => 'Hours',
            'minutes' => 'Minutes',
            'seconds' => 'Seconds',
            'minutes_short' => 'min',
            'start' => 'Start',
            'pause' => 'Pause',
            'lap' => 'Lap',
            'skip' => 'Skip',
            'finished' => 'Time is up!',
            'focus' => 'Focus',
            'short_break' => 'Short break',
            'long_break' => 'Long break',
            'sessions' => 'Sessions done',
            'lap_time' => 'Lap time',
            'total_time' => 'Total time',
        ],
    ],
];

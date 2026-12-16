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
        'title' => 'Convert JSON to YAML, XML or CSV Online',
        'description' => 'Convert data between JSON, YAML, XML and CSV in any direction.',
        'faq' => [
            ['question' => 'How are nested objects written to CSV?', 'answer' => 'Each row must be an object. Nested values are written as JSON text in their cell.'],
            ['question' => 'How is XML mapped to JSON?', 'answer' => 'Attributes become keys starting with @, repeated elements become arrays, and mixed text goes into #text.'],
        ],
        'labels' => [
            'invalid_input' => 'Invalid input',
            'xml_unsupported' => 'XML input needs a browser with DOMParser.',
            'csv_needs_rows' => 'CSV output needs a list of objects, for example [{"id": 1}].',
            'row' => 'row :row',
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

];

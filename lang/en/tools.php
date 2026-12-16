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
            'expand_all' => 'Expand all',
            'collapse_all' => 'Collapse all',
            'search' => 'Search keys and values',
            'matches' => ':count matches',
            'no_matches' => 'No matches',
            'select_node' => 'Click a node to see its path',
            'copy_path' => 'Copy path',
            'empty' => 'Paste JSON on the left to see it as a tree.',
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

];

<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter at Validator Online',
        'description' => 'I-format, i-validate, i-minify, at i-sort ang JSON. Ipinapakita ng mga error ang eksaktong linya at column.',
        'faq' => [
            [
                'question' => 'Ipinapadala ba ang JSON ko sa server?',
                'answer' => 'Hindi. Ang pag-format at pag-validate ay ganap na nangyayari sa iyong browser.',
            ],
            [
                'question' => 'Maaari ko bang i-minify ang JSON?',
                'answer' => 'Oo. Itakda ang Mode sa Minify para alisin ang lahat ng whitespace.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong JSON',
            'location' => 'linya :line, column :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Online - Tingnan ang JSON bilang Tree',
        'description' => 'Tingnan ang JSON bilang collapsible na tree. Maghanap ng mga key at value at kopyahin ang path ng anumang node.',
        'faq' => [
            [
                'question' => 'Ipinapadala ba ang JSON ko sa server?',
                'answer' => 'Hindi. Ang JSON ay ina-parse at ipinapakita bilang tree nang ganap sa iyong browser.',
            ],
            [
                'question' => 'Paano ko makukuha ang path ng isang value?',
                'answer' => 'I-click ang kahit anong row sa tree. Lalabas ang path nito, gaya ng $.users[0].name, sa ilalim ng tree kasama ang button para kopyahin ito.',
            ],
            [
                'question' => 'Kaya ba nitong magbukas ng malalaking file?',
                'answer' => 'Oo. Sa simula, ang unang mga antas lamang ang ipinapakita, at ang mas malalalim na antas ay ipinapakita kapag binuksan mo ang mga ito, kaya mabilis pa rin ang malalaking dokumento.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong JSON',
            'location' => 'linya :line, column :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter at Beautifier Online',
        'description' => 'I-pretty-print at i-validate ang XML gamit ang indentation na iyong pipiliin.',
        'faq' => [
            [
                'question' => 'Vinivalidate ba nito ang XML ko?',
                'answer' => 'Oo. Sinusuri ng XML parser ng iyong browser ang dokumento at ipinapakita ang unang error.',
            ],
            [
                'question' => 'Nananatili ba ang mga comment at CDATA?',
                'answer' => 'Oo. Ang mga comment, CDATA section, at processing instruction ay nananatili kung paano sila.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter at Beautifier Online',
        'description' => 'I-format ang mga SQL query para sa MySQL, PostgreSQL, SQLite, SQL Server, at Oracle.',
        'faq' => [
            [
                'question' => 'Aling mga SQL dialect ang suportado?',
                'answer' => 'Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL), at Oracle PL/SQL.',
            ],
            [
                'question' => 'Pinapatakbo ba nito ang query ko?',
                'answer' => 'Hindi. Ang query ay muling inaayos lamang sa iyong browser at hindi kailanman pinapatakbo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi ma-format ang SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS at JS Beautifier',
        'title' => 'HTML, CSS at JavaScript Beautifier Online',
        'description' => 'I-beautify ang minified o magulong HTML, CSS, at JavaScript code.',
        'faq' => [
            [
                'question' => 'Kaya ba nitong i-un-minify ang code?',
                'answer' => 'Oo. I-paste ang minified na code at muling iaayos ito sa mga nababasang linya.',
            ],
            [
                'question' => 'Binabago ba nito kung paano gumagana ang code ko?',
                'answer' => 'Hindi. Espasyo at line break lang ang nagbabago.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML at CSV Converter',
        'title' => 'I-convert ang JSON sa YAML, XML, CSV o TOML Online',
        'description' => 'I-convert ang data sa pagitan ng JSON, YAML, XML, CSV at TOML sa anumang direksyon.',
        'faq' => [
            [
                'question' => 'Paano isinusulat ang mga nested object sa CSV?',
                'answer' => 'Dapat bawat row ay isang object. Ang mga nested na value ay isinusulat bilang JSON text sa loob ng cell nito.',
            ],
            [
                'question' => 'Paano namamapa ang XML sa JSON?',
                'answer' => 'Ang mga attribute ay nagiging key na nagsisimula sa @, ang mga paulit-ulit na element ay nagiging array, at ang halo-halong text ay napupunta sa #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Hindi wastong input',
            'xml_unsupported' => 'Kailangan ng XML input ng browser na may DOMParser.',
            'csv_needs_rows' => 'Kailangan ng CSV output ng listahan ng mga object, halimbawa [{"id": 1}].',
            'row' => 'row :row',
            'toml_needs_table' => 'Kailangan ng TOML output ng JSON object sa pinakataas na antas, halimbawa {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown sa HTML',
        'title' => 'Markdown sa HTML Converter na may Live Preview',
        'description' => 'I-convert ang GitHub-flavored Markdown sa HTML at i-preview ang resulta.',
        'faq' => [
            [
                'question' => 'Aling Markdown flavor ang ginagamit?',
                'answer' => 'GitHub-flavored Markdown, kasama ang mga table, task list at fenced code block.',
            ],
            [
                'question' => 'Ligtas ba ang preview?',
                'answer' => 'Oo. Ipinapakita ang preview sa sandbox kung saan hindi maaaring tumakbo ang mga script.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML sa Markdown',
        'title' => 'HTML sa Markdown Converter Online',
        'description' => 'I-convert ang HTML sa malinis na CommonMark o GitHub-flavored Markdown sa iyong browser.',
        'faq' => [
            [
                'question' => 'Ano ang pagkakaiba ng CommonMark at GFM?',
                'answer' => 'Ang CommonMark ay ang mahigpit na pamantayan ng Markdown. Ang GitHub Flavored Markdown ay nakabatay dito at may dagdag na table, strikethrough at task list. Sa CommonMark mode, ang mga table at strikethrough ay pinananatili bilang HTML, na pinapayagan ng CommonMark.',
            ],
            [
                'question' => 'Na-convert ba ang mga script at style?',
                'answer' => 'Hindi. Tinatanggal ang script, style at form element, dahil walang katumbas ang mga ito sa Markdown.',
            ],
            [
                'question' => 'Maaari ko bang i-convert ang Markdown pabalik sa HTML?',
                'answer' => 'Oo. Gamitin ang Markdown sa HTML converter, na nagpapakita rin ng live preview.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Timestamp Converter',
        'title' => 'Unix Timestamp sa Date Converter',
        'description' => 'I-convert ang Unix timestamp sa petsa at petsa sa timestamp, sa UTC at sa iyong time zone.',
        'faq' => [
            [
                'question' => 'Segundo o milisegundo?',
                'answer' => 'Pareho. Ang mga numerong may 12 o higit pang digit ay binabasa bilang milisegundo.',
            ],
            [
                'question' => 'Anong mga format ng petsa ang maaari kong ilagay?',
                'answer' => 'ISO 8601 tulad ng 2026-01-31T09:00:00Z, at karamihan sa mga karaniwang format ng petsa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Maglagay ng Unix timestamp o petsa.',
            'unix_seconds' => 'Unix segundo',
            'unix_milliseconds' => 'Unix milliseconds',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokal (:zone)',
            'relative' => 'Kamag-anak',
        ],
    ],

    'color-converter' => [
        'name' => 'Tagapagpalit ng Kulay',
        'title' => 'Tagapagpalit ng Kulay: HEX, RGB, HSL at OKLCH',
        'description' => 'I-convert ang mga kulay sa pagitan ng HEX, RGB, HSL at OKLCH, kasama ang transparency.',
        'faq' => [
            [
                'question' => 'Anong mga format ng input ang gumagana?',
                'answer' => 'HEX (#rgb, #rrggbb, may alpha), rgb(), hsl() at oklch() sa modernong o comma na syntax.',
            ],
            [
                'question' => 'Ano ang OKLCH?',
                'answer' => 'Isang color space kung saan ang pantay na pagbabago ay mukhang pantay ding magkaiba sa mata. Suportado ito ng lahat ng modernong browser.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi kilalang kulay. Gumamit ng HEX, rgb(), hsl() o oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Tagapagpalit ng Case',
        'title' => 'Tagapagpalit ng Case: camelCase, snake_case, kebab-case',
        'description' => 'I-convert ang teksto sa camelCase, PascalCase, snake_case, kebab-case, Title Case at iba pa.',
        'faq' => [
            [
                'question' => 'Maaari ko bang i-convert ang maraming linya nang sabay-sabay?',
                'answer' => 'Oo. Hiwalay na na-convert ang bawat linya.',
            ],
            [
                'question' => 'Naha-handle ba ang mga acronym?',
                'answer' => 'Oo. Ang "getUserByID" at "HTTPResponse" ay hinahati sa tamang mga salita.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 Encode at Decode',
        'title' => 'Base64 Encoder at Decoder Online',
        'description' => 'I-encode ang teksto sa Base64 o i-decode ang Base64 pabalik sa teksto, na may buong suporta sa UTF-8.',
        'faq' => [
            [
                'question' => 'Ano ang URL-safe na Base64?',
                'answer' => 'Gumagamit ito ng - at _ sa halip na + at /, at inaalis ang = padding, kaya angkop ito sa mga URL.',
            ],
            [
                'question' => 'Sinusuportahan ba nito ang emoji at accent?',
                'answer' => 'Oo. Ang teksto ay unang ie-encode bilang UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi valid ang Base64, o hindi UTF-8 na teksto ang resulta.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Encode at Decode',
        'title' => 'URL Encoder at Decoder Online',
        'description' => 'I-percent-encode o i-decode ang mga URL at value ng query string.',
        'faq' => [
            [
                'question' => 'URL component o buong URL?',
                'answer' => 'Ine-encode din ng URL component ang mga karakter tulad ng / ? & =. Pinapanatili ng buong URL ang mga ito para gumana pa rin ang URL.',
            ],
            [
                'question' => 'Nade-decode ba ang + bilang espasyo?',
                'answer' => 'Oo, kapag nagde-decode ng URL component, gaya ng sa datos ng HTML form.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi valid na percent-encoding sa linya :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Decoder',
        'title' => 'JWT Decoder: Basahin ang JSON Web Token Claims',
        'description' => 'I-decode ang isang JSON Web Token para mabasa ang header, payload at expiry nito.',
        'faq' => [
            [
                'question' => 'Ligtas ba na i-paste dito ang isang token?',
                'answer' => 'Dine-decode lang ang token sa iyong browser. Gayunpaman, iwasang ibahagi ang mga aktibong production token.',
            ],
            [
                'question' => 'Bine-verify ba nito ang signature?',
                'answer' => 'Hindi. Kailangan ng secret o public key para sa pag-verify, at hindi dapat lumabas ang mga ito sa iyong server.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ang JWT ay may tatlong bahagi na pinaghihiwalay ng tuldok.',
            'invalid_part' => 'Hindi ma-decode ang :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Mga time claim',
            'issued_at' => 'Issued at',
            'not_before' => 'Not before',
            'expires_at' => 'Expires at',
            'expired' => 'expired',
            'not_expired' => 'valid pa rin',
            'signature_note' => 'Hindi na-verify ang signature: kailangan ng secret o public key para sa pag-verify.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID at ULID Generator',
        'title' => 'UUID v4, UUID v7 at ULID Generator',
        'description' => 'Gumawa ng random na UUID v4, UUID v7 na may pagkakasunod-sunod ayon sa oras, at mga ULID value nang maramihan.',
        'faq' => [
            [
                'question' => 'Aling bersyon ang dapat kong gamitin?',
                'answer' => 'Ang UUID v7 at ULID ay nakaayos ayon sa oras ng paglikha, kaya bagay ito sa mga database key. Ganap na random ang UUID v4.',
            ],
            [
                'question' => 'Sapat na ba ang randomness nila?',
                'answer' => 'Oo. Gumagamit sila ng cryptographically secure na random generator ng iyong browser.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash Generator',
        'title' => 'MD5, SHA-1, SHA-256 at SHA-512 Hash Generator',
        'description' => 'Gumawa ng MD5, SHA-1, SHA-256, SHA-384 at SHA-512 hash ng kahit anong teksto.',
        'faq' => [
            [
                'question' => 'Maaari ba akong mag-hash ng password dito?',
                'answer' => 'Huwag mag-imbak ng password bilang simpleng hash. Gumamit na lang ng bcrypt o Argon2 sa iyong server.',
            ],
            [
                'question' => 'Ligtas pa ba ang MD5?',
                'answer' => 'Para sa checksum lamang. Sira na ang MD5 at SHA-1 para sa mga layuning pangseguridad.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Kailangan ng SHA hash ang secure na (HTTPS) na koneksyon. Buksan ang pahinang ito sa HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Word at Character Counter',
        'title' => 'Word Counter at Character Counter Online',
        'description' => 'Bilangin ang mga salita, karakter, pangungusap, talata at oras ng pagbasa sa anumang wika.',
        'faq' => [
            [
                'question' => 'Kaya bang bilangin ang mga salitang Hapon o Tsino?',
                'answer' => 'Oo. Natutukoy ang mga salita gamit ang language-aware text segmenter ng iyong browser.',
            ],
            [
                'question' => 'Paano kinakalkula ang oras ng pagbasa?',
                'answer' => 'Sa bilis na 200 salita kada minuto, pataas ang pag-round.',
            ],
        ],
        'labels' => [
            'words' => 'Mga Salita',
            'characters' => 'Mga Karakter',
            'characters_no_spaces' => 'Mga karakter na walang espasyo',
            'sentences' => 'Mga Pangungusap',
            'paragraphs' => 'Mga talata',
            'lines' => 'Mga linya',
            'reading_time' => 'Tinatayang oras ng pagbasa',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'XML Viewer Online - Tingnan ang XML bilang Puno',
        'description' => 'Tingnan ang XML bilang punong maaaring tiklupin, kasama ang mga attribute, paghahanap, at landas ng node. Nagfo-format at nagva-validate din.',
        'faq' => [
            [
                'question' => 'Ipinapadala ba sa server ang aking XML?',
                'answer' => 'Hindi. Ang XML ay binabasa at ipinapakita bilang puno sa iyong browser.',
            ],
            [
                'question' => 'Paano ipinapakita ang mga attribute?',
                'answer' => 'Lumalabas ang mga attribute bilang mga key na nagsisimula sa @, gaya ng @id. Ang tekstong halo sa mga child element ay lumalabas bilang #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'HTML Viewer Online - Silipin at Ayusin ang HTML',
        'description' => 'I-paste ang HTML para makita ang rendered na resulta at maayos na indentation. Naka-block ang mga script, kaya ligtas ang preview.',
        'faq' => [
            [
                'question' => 'Tatakbo ba ang JavaScript sa aking HTML?',
                'answer' => 'Hindi. Ang preview ay nasa sandboxed frame na naka-off ang mga script, kaya hindi tatakbo ang na-paste na code at hindi ito makakaabot sa pahinang ito.',
            ],
            [
                'question' => 'Ina-upload ba ang aking HTML?',
                'answer' => 'Hindi. Parehong nangyayari sa iyong browser ang pag-format at ang preview.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'CSS Validator Online - Suriin ang CSS para sa Mga Error',
        'description' => 'Hanapin ang mga hindi kilalang property, di-wastong value, maling selector, at hindi nakasarang braces, kasama ang mga numero ng linya.',
        'faq' => [
            [
                'question' => 'Paano nagpapasya ang validator kung ano ang wasto?',
                'answer' => 'Tinatanong nito ang CSS engine ng iyong browser. Iniuulat ang property o value na hindi sinusuportahan ng iyong browser, kaya sumusunod ang resulta sa mga modernong browser.',
            ],
            [
                'question' => 'Bakit minamarkahan ang property na may vendor prefix?',
                'answer' => 'Ang mga prefix gaya ng -moz- ay gumagana lamang sa isang browser. Kung hindi ito kilala ng kasalukuyan mong browser, nakalista ito para masuri mo kung kailangan pa rin ito.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi kayang suriin ng iyong browser ang CSS.',
            'missing_colon' => 'Inaasahan ang "property: value" pero nakita ang ":text"',
            'empty_value' => 'Walang value ang ":property"',
            'unknown_property' => 'Hindi kilalang property na ":property"',
            'unknown_vendor_property' => 'Hindi sinusuportahan ng browser na ito ang property na may vendor prefix na ":property"',
            'invalid_value' => 'Di-wastong value para sa ":property": :value',
            'unknown_at_rule' => 'Hindi kilalang at-rule na :name',
            'missing_selector' => 'Walang selector ang isang rule',
            'invalid_selector' => 'Di-wastong selector na ":selector"',
            'unexpected_brace' => 'Hindi inaasahang "}" na walang bukas na block',
            'unexpected_text' => 'Hindi inaasahang teksto na ":text"',
            'unclosed_block' => 'Hindi nasarang ang block na binuksan dito',
            'valid' => 'Walang nakitang error.',
            'summary' => ':rules rule at :declarations declaration ang nasuri.',
            'found' => 'Nakakita ng :count na problema',
            'line' => 'Linya :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel sa HTML Table',
        'title' => 'Excel sa HTML Table Converter Online',
        'description' => 'I-paste ang mga cell mula sa Excel o Google Sheets, o CSV, at makakakuha ka ng malinis na HTML table na may live preview.',
        'faq' => [
            [
                'question' => 'Maaari ba akong mag-upload ng .xlsx file?',
                'answer' => 'Hindi direkta. Piliin ang mga cell sa Excel, kopyahin ang mga ito at i-paste dito. Maaari ka ring magbukas ng CSV file.',
            ],
            [
                'question' => 'Naka-escape ba ang HTML?',
                'answer' => 'Oo. Ang mga karakter tulad ng < at & sa iyong mga cell ay naka-escape, kaya eksaktong ipinapakita ng table ang iyong na-paste.',
            ],
        ],
        'labels' => [
            'empty' => 'Walang nakitang row',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Number Base Converter',
        'title' => 'Hex sa Decimal, Decimal sa Hex at Binary Converter',
        'description' => 'I-convert ang mga numero sa pagitan ng decimal, hexadecimal, binary at octal. Kaya nitong hawakan ang napakalaki at negatibong mga numero.',
        'faq' => [
            [
                'question' => 'Paano nito malalaman kung anong base ang na-type ko?',
                'answer' => 'Gumamit ng prefix: 0x para sa hex, 0b para sa binary, 0o para sa octal. Kung wala, ang mga digit lamang ay decimal at ang mga letrang A-F ay hex. Maaari mo ring piliin ang base sa From.',
            ],
            [
                'question' => 'May limitasyon ba sa laki?',
                'answer' => 'Walang praktikal na limitasyon. Ang mga numero ay hinahawakan bilang big integer, kaya napapanatili ang bawat digit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi wastong numero: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binary',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM sa PX Converter',
        'title' => 'REM sa PX at PX sa REM Converter',
        'description' => 'I-convert ang rem sa px at px sa rem gamit ang anumang base font size. Gumagana sa iisang halaga at sa buong CSS block.',
        'faq' => [
            [
                'question' => 'Anong base font size ang dapat kong gamitin?',
                'answer' => 'Ang mga browser ay gumagamit ng 16px bilang default, kaya 1rem = 16px. Palitan ito kung ang iyong site ay may ibang font size sa html element.',
            ],
            [
                'question' => 'Maaari ba akong mag-paste ng CSS?',
                'answer' => 'Oo. Ang bawat halaga ng rem (o px, kapag kabaligtaran ang conversion) sa teksto ay na-convert at nananatili ang iba.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Dapat mas malaki sa 0 ang base font size',
        ],
    ],

    'color-shades' => [
        'name' => 'Color Shades Generator',
        'title' => 'Color Shades, Tints at Tones Generator mula sa HEX',
        'description' => 'Gumawa ng tints, shades at tones ng anumang HEX, RGB o HSL na kulay sa 10% na hakbang. I-click ang swatch para kopyahin ito.',
        'faq' => [
            [
                'question' => 'Ano ang pagkakaiba ng tints, shades at tones?',
                'answer' => 'Ang tint ay nagdaragdag ng puti, ang shade ay nagdaragdag ng itim at ang tone ay nagdaragdag ng gray. Bawat row ay papunta mula sa iyong kulay hanggang sa purong halo sa 10% na hakbang.',
            ],
            [
                'question' => 'Anong mga format ng kulay ang maaari kong ilagay?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() at oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi wastong kulay. Subukan ang #3b82f6, rgb(59 130 246) o hsl(217 91% 60%).',
            'tints' => 'Tints',
            'shades' => 'Shades',
            'tones' => 'Mga Tono',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Image sa Base64',
        'title' => 'Image sa Base64 Converter Online',
        'description' => 'I-convert ang image sa Base64 data URL, CSS background, HTML img tag o Markdown. Gumagana offline.',
        'faq' => [
            [
                'question' => 'Naia-upload ba ang image ko?',
                'answer' => 'Hindi. Binabasa ng iyong browser ang file at hindi ito umaalis sa iyong device.',
            ],
            [
                'question' => 'Kailan dapat i-inline ang image bilang Base64?',
                'answer' => 'Para sa maliliit na icon at image, upang makatipid ng isang request. Mga isang-katlo ang laki ng Base64 kumpara sa orihinal na file, kaya gumamit pa rin ng normal na file para sa malalaking image.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi mabasa ang file na ito bilang image',
        ],
    ],

    'background-remover' => [
        'name' => 'Background Remover',
        'title' => 'Alisin ang Background ng Larawan Online, Libre',
        'description' => 'Alisin ang background ng isang litrato sa loob ng ilang segundo. Kumuha ng transparent na PNG o ilagay ang subject sa isang solidong kulay.',
        'faq' => [
            [
                'question' => 'Ina-upload ba ang aking larawan?',
                'answer' => 'Para lamang sa AI na paraan. Ang mga larawang may simple at iisang kulay na background, gaya ng karamihan sa mga logo at icon, ay pinoproseso sa iyong browser at hindi kailanman umaalis sa iyong device. Ang mga litrato ay ipinapadala sa pamamagitan ng HTTPS sa aming server para sa AI model at binubura sa loob ng isang oras. Hindi ito ibinabahagi o ginagamit sa anupamang layunin.',
            ],
            [
                'question' => 'Ano ang ginagawa ng Awtomatiko, AI at Solidong background?',
                'answer' => 'Inaalis ng Solidong background ang iisang pantay na kulay ng background na may makikinis na gilid, kaya ito ang pinakamatalas na resulta para sa mga logo, icon at graphics. Hinahanap ng AI ang subject sa isang litrato. Gumagamit ang Awtomatiko ng Solidong background kapag iisang kulay ang mga gilid ng larawan mo, at AI kung hindi. Taasan ang color tolerance kung may natirang background, at babaan ito kung may nawawalang bahagi ng subject.',
            ],
            [
                'question' => 'Anong mga larawan ang pinakamainam?',
                'answer' => 'Mga litratong may isang malinaw na subject, tulad ng tao, produkto o alagang hayop, na may background na kakaiba sa subject. Ang manipis na buhok at mga bagay na transparent ay maaaring mangailangan ng kaunting retoke.',
            ],
            [
                'question' => 'Anong mga format at laki ang sinusuportahan?',
                'answer' => 'Mga larawang PNG, JPG at WebP na hanggang 20 MB at 6000 × 6000 pixels. Palaging PNG ang resulta, at kasing laki ng iyong larawan.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Gumamit ng larawang PNG, JPG o WebP na hanggang 20 MB at 6000 × 6000 pixels',
            'rate_limited' => 'Masyadong maraming larawan sa maikling panahon. Maghintay ng isang minuto at subukan muli',
            'timeout' => 'Masyadong matagal ito. Subukan muli, o gumamit ng mas maliit na larawan',
            'failed' => 'Hindi naalis ang background ng larawang ito. Subukan ang ibang larawan',
            'network' => 'Hindi maabot ang server. Suriin ang iyong koneksyon at subukan muli',
            'method_solid' => 'Solidong background · sa iyong browser',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Image Compressor',
        'title' => 'I-compress ang mga Larawan Online - Paliitin ang File Size ng JPG, PNG at WebP',
        'description' => 'Paliitin ang mga larawang JPG, PNG at WebP sa iyong browser. Pumili ng kalidad at tingnan kung gaano karaming espasyo ang natipid mo. Walang ina-upload.',
        'faq' => [
            [
                'question' => 'Ina-upload ba ang aking larawan?',
                'answer' => 'Hindi. Kino-compress ang larawan sa iyong browser at hindi ito umaalis sa iyong device.',
            ],
            [
                'question' => 'Ano ang ginagawa ng Smart?',
                'answer' => 'Pinananatili nitong JPG ang mga larawang JPG at sine-save bilang WebP ang lahat ng iba pa, gaya ng mga PNG screenshot at graphics. Mas maliit nang husto ang WebP kaysa sa PNG at pinananatili nito ang transparency.',
            ],
            [
                'question' => 'Anong kalidad ang dapat kong gamitin?',
                'answer' => 'Ang 70–80% ay magandang balanse para sa mga larawan sa web: mas maliit nang malaki ang file at halos hindi mapapansin ang pagkakaiba. Gumamit ng mas mababa para sa mga thumbnail, at mas mataas para sa mga larawang iZo-zoom ng mga tao.',
            ],
            [
                'question' => 'Bakit hindi lumiit ang aking larawan?',
                'answer' => 'Maayos na itong na-compress. Kapag hindi na makakatipid ng espasyo ang muling pag-compress, ibabalik sa iyo ang orihinal.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi mabuksan ng iyong browser ang larawang ito. Subukan ang PNG, JPG, GIF o WebP na file',
            'size_change' => 'dati :from (:percent)',
            'already_small' => 'maayos na ang compression, pinanatili ang orihinal',
        ],
    ],

    'image-resizer' => [
        'name' => 'Image Resizer',
        'title' => 'I-resize ang mga Larawan Online - Baguhin ang Lapad at Taas sa Pixel',
        'description' => 'I-resize ang larawang JPG, PNG o WebP sa eksaktong lapad at taas sa pixel, at panatilihin ang proporsyon nito kung gusto mo. Tumatakbo sa iyong browser.',
        'faq' => [
            [
                'question' => 'Paano ko papanatilihin ang proporsyon?',
                'answer' => 'Ilagay lang ang lapad o ang taas at iwanang 0 ang isa. Awtomatiko itong kakalkulahin. Kung pareho ang nakatakda at napili ang Keep proportions, kakasya ang larawan sa loob ng sukat na iyon.',
            ],
            [
                'question' => 'Puwede ko bang palakihin ang larawan?',
                'answer' => 'Oo, hanggang 10,000 pixel sa bawat gilid. Hindi makakadagdag ng detalye ang pagpapalaki, kaya magmumukhang malabo ang maliit na larawan.',
            ],
            [
                'question' => 'Anong format ang makukuha ko?',
                'answer' => 'Pareho ng sa iyong larawan: nananatiling JPG ang JPG, PNG ang PNG at WebP ang WebP. Ang ibang format, gaya ng GIF, ay sine-save bilang PNG.',
            ],
            [
                'question' => 'Ina-upload ba ang aking larawan?',
                'answer' => 'Hindi. Nire-resize ito sa iyong browser at hindi ito umaalis sa iyong device.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi mabuksan ng iyong browser ang larawang ito. Subukan ang PNG, JPG, GIF o WebP na file',
            'size_required' => 'Maglagay ng lapad, taas o pareho',
            'too_large' => 'Ang resulta ay maaaring hanggang :max pixel lang sa bawat gilid',
            'original_size' => 'dati :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Image Converter',
        'title' => 'Image Converter - I-convert ang PNG, JPG at WebP Online',
        'description' => 'I-convert ang mga larawan sa pagitan ng PNG, JPG at WebP sa iyong browser: WebP to PNG, PNG to JPG, JPG to WebP at iba pa. Walang ina-upload.',
        'faq' => [
            [
                'question' => 'Anong mga format ang maaari kong i-convert?',
                'answer' => 'Anumang larawang mabubuksan ng iyong browser, kasama ang PNG, JPG, GIF, WebP, SVG, BMP at AVIF, patungong PNG, JPG o WebP.',
            ],
            [
                'question' => 'Ano ang mangyayari sa transparency?',
                'answer' => 'Pinananatili ito ng PNG at WebP. Hindi kayang mag-imbak ng transparency ng JPG, kaya pupunuan ng napili mong kulay ng background ang mga transparent na bahagi.',
            ],
            [
                'question' => 'Ano ang binabago ng Quality?',
                'answer' => 'Kung gaano kalakas ang compression ng JPG at WebP. Mas maliit na file ang resulta ng mas mababang kalidad. Lossless ang PNG, kaya hindi ito apektado ng quality.',
            ],
            [
                'question' => 'Sinusuportahan ba ang mga animated na GIF?',
                'answer' => 'Ang unang frame lang ang kino-convert.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi mabuksan ng iyong browser ang larawang ito. Subukan ang PNG, JPG, GIF o WebP na file',
            'format_unsupported' => 'hindi ma-save ng iyong browser ang format na ito, na-save bilang PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'I-rotate at I-flip ang Larawan',
        'title' => 'I-rotate ang Larawan Online - I-rotate nang 90° at I-flip ang mga Larawan',
        'description' => 'I-rotate ang larawan nang 90°, 180° o 270° at i-flip ito nang pahalang o patayo para gawing salamin ang itsura nito. Tumatakbo sa iyong browser, walang ina-upload.',
        'faq' => [
            [
                'question' => 'Bakit nakatagilid ang litrato ko?',
                'answer' => 'Hiwalay na iniimbak ng mga telepono kung paano ito hinawakan sa mismong larawan, at binabalewala ito ng ilang app. I-rotate ang litrato dito at i-download ito para maayos ito nang tuluyan.',
            ],
            [
                'question' => 'Paano ko gagawing salamin ang itsura ng larawan?',
                'answer' => 'I-on ang I-flip nang pahalang para magpalit ang kaliwa at kanan, gaya ng sa salamin. Ang I-flip nang patayo naman ay ibabaliktad ito.',
            ],
            [
                'question' => 'Nababawasan ba ang kalidad kapag nag-rotate?',
                'answer' => 'Nananatili ang bawat pixel sa mga PNG na larawan. Ang JPG at WebP ay muling sine-save sa mataas na kalidad, kaya halos hindi mapapansin ang pagkakaiba.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi mabuksan ng iyong browser ang larawang ito. Subukan ang PNG, JPG, GIF o WebP na file',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 sa Image',
        'title' => 'Base64 to Image Decoder Online',
        'description' => 'I-paste ang Base64 o data URL para makita ang preview ng image, ang laki nito, at i-download ito bilang file.',
        'faq' => [
            [
                'question' => 'Kailangan ba ang data:image/... prefix?',
                'answer' => 'Hindi. Gumagana rin ang plain na Base64. Natutukoy ang uri ng image mula sa unang bytes ng file.',
            ],
            [
                'question' => 'Aling mga format ang suportado?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO at AVIF, basta kayang ipakita ng iyong browser ang mga ito.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi valid na Base64 ito',
            'not_image' => 'Hindi naglalaman ang Base64 na ito ng image na kayang ipakita ng iyong browser',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binary sa Text',
        'title' => 'Binary sa Text at ASCII Converter Online',
        'description' => 'I-convert ang binary, hex, octal o decimal na ASCII code pabalik-balik sa text. Sinusuportahan ang UTF-8 at emoji.',
        'faq' => [
            [
                'question' => 'Ano ang ginagawa ng Decimal format?',
                'answer' => 'Binabasa at isinusulat nito ang mga character code, gaya ng 72 105 para sa "Hi". Ito ang mga ASCII code para sa Ingles na text at Unicode code point para sa iba pa.',
            ],
            [
                'question' => 'Kailangan ba ng espasyo sa pagitan ng bytes?',
                'answer' => 'Hindi. Ang mahabang sunod-sunod na tulad ng 0100100001101001 ay awtomatikong hahatiin sa 8-bit na bytes.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" ay hindi valid para sa format na ito',
            'byte_range' => '":token" ay mas malaki sa isang byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'I-encrypt at I-decrypt ang Text',
        'title' => 'I-encrypt at I-decrypt ang Text Online gamit ang AES-256',
        'description' => 'I-encrypt ang text gamit ang password gamit ang AES-256-GCM, at i-decrypt ito gamit ang parehong password.',
        'faq' => [
            [
                'question' => 'Gaano kalakas ang encryption?',
                'answer' => 'Gumagamit ito ng AES-256-GCM. Ginagawa ang key mula sa iyong password gamit ang PBKDF2-SHA-256 na may 250,000 ulit at random salt, kaya pinakamahalaga ang mahaba at malakas na password.',
            ],
            [
                'question' => 'Bakit magkaiba ang output sa bawat pagkakataon?',
                'answer' => 'Gumagamit ng bagong random salt at IV sa bawat pagkakataon, kaya hindi kailanman nagiging pareho ang resulta ng parehong text. Anumang resulta ay maaaring i-decrypt.',
            ],
            [
                'question' => 'Maaari ko bang i-decrypt ang text na gawa ng ibang tool?',
                'answer' => 'Text lamang na gawa ng tool na ito. Magkakaiba ang format ng ibang tool.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi sinusuportahan ng iyong browser ang encryption dito. Gumamit ng secure (https) na page.',
            'password_required' => 'Maglagay ng password',
            'invalid' => 'Hindi ito text na na-encrypt ng tool na ito',
            'wrong_password' => 'Maling password, o nabago ang text',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Random Emoji Generator',
        'title' => 'Random Emoji Generator - Mag-pick ng Random na Emoji',
        'description' => 'Kumuha ng random na emoji mula sa lahat ng kategorya o mula lang sa mga smiley, hayop, pagkain, bandila at iba pa.',
        'faq' => [
            [
                'question' => 'Totoo bang random ang mga napipili?',
                'answer' => 'Oo. Gumagamit ang mga ito ng secure random number generator ng iyong browser.',
            ],
            [
                'question' => 'Bakit magkaiba ang itsura ng ilang emoji?',
                'answer' => 'Ang bawat system ay may sariling font para sa emoji, kaya bahagyang magkaiba ang itsura nila sa Apple, Android at Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA Code Generator',
        'title' => '2FA Code Generator - Kumuha ng 2FA Code mula sa Secret Key (TOTP)',
        'description' => 'I-paste ang 2FA secret key o otpauth:// link at makuha ang kasalukuyang 6-digit na two-factor code. Ginagawa ang mga code sa iyong browser at kusang nagre-refresh.',
        'faq' => [
            [
                'question' => 'Ipinapadala ba kahit saan ang 2FA secret ko?',
                'answer' => 'Hindi. Kinakalkula ang mga code sa iyong browser gamit ang Web Crypto API. Hindi ipinapadala sa aming mga server o sine-save ang iyong secret.',
            ],
            [
                'question' => 'Saan ko makikita ang 2FA secret key ko?',
                'answer' => 'Kapag in-on mo ang two-factor authentication, karamihan ng mga site ay nagpapakita ng QR code na may link na "Hindi ma-scan?" na naglalantad ng key, isang string ng mga letrang A–Z at mga digit na 2–7.',
            ],
            [
                'question' => 'Bakit tinatanggihan ang code ko?',
                'answer' => 'Nakadepende sa oras ang mga code, kaya tiyaking tama ang orasan ng iyong device. Tingnan din ang mga digit, period at algorithm kung gumagamit ang site ng hindi karaniwang setting.',
            ],
            [
                'question' => 'Magagamit ko ba ito para sa maraming account?',
                'answer' => 'Oo. Ilagay ang bawat secret o otpauth:// link sa sarili nitong linya para makita ang lahat ng code nang sabay-sabay.',
            ],
            [
                'question' => 'Dapat ko bang gamitin ito sa halip na authenticator app?',
                'answer' => 'Gamitin ito para subukan ang isang secret, mag-set up ng account o kumuha ng code kapag wala sa iyo ang telepono mo. Para sa pang-araw-araw na pag-login, itago ang iyong mga secret sa authenticator app o password manager.',
            ],
        ],
        'labels' => [
            'empty' => 'I-paste ang 2FA secret key o otpauth:// link sa kaliwa para makita ang code nito.',
            'next' => 'Susunod:',
            'refreshes' => 'Bagong code sa loob ng :seconds segundo',
            'invalid_secret' => 'Hindi valid na 2FA secret: :value. Gumamit ng mga letrang A–Z at mga digit na 2–7.',
            'invalid_uri' => 'Hindi mabasa ang otpauth:// link na ito.',
            'hotp_unsupported' => 'Mga time-based (otpauth://totp) na code lang ang suportado.',
            'needs_https' => 'Pinapayagan lang ng iyong browser ang tool na ito sa secure (https) na page.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR Code Generator',
        'title' => 'Libreng QR Code Generator - Gumawa ng QR Code bilang SVG o PNG',
        'description' => 'Gawing QR code ang link, text, Wi-Fi login o contact card. Piliin ang mga kulay, laki at error correction, at i-download ito bilang SVG o PNG. Walang sign-up, walang watermark.',
        'faq' => [
            [
                'question' => 'Nag-e-expire ba ang mga QR code na ito?',
                'answer' => 'Hindi. Ang text ay naka-store mismo sa QR code, hindi sa server, kaya gagana ito hangga\'t valid ang nilalaman. Walang tracking redirect na maaaring i-off.',
            ],
            [
                'question' => 'SVG o PNG ang dapat kong i-download?',
                'answer' => 'Ang SVG ay vector image na nananatiling malinaw sa anumang laki, kaya pinakamainam ito para sa pag-print at mga design tool. Ang PNG ay pixel image na gumagana kahit saan, tulad ng sa mga dokumento, chat at website.',
            ],
            [
                'question' => 'Anong error correction level ang dapat kong piliin?',
                'answer' => 'Sapat na ang Medium para sa karamihan ng gamit. Piliin ang High kung maliit ang pagkaka-print ng code, maaaring madumihan ito, o lalagyan ito ng logo sa ibabaw. Ang Low ang gumagawa ng pinakamaliit na code para sa mahabang text na ipapakita sa screen.',
            ],
            [
                'question' => 'Gaano karaming text ang kasya sa isang QR code?',
                'answer' => 'Hanggang 2,953 bytes ng text sa Low level, o 7,089 digit. Habang dumarami ang nilalagay mo, mas siksik ang code at mas mahirap i-scan, kaya panatilihing maikli ang mga link.',
            ],
            [
                'question' => 'Puwede ko bang baguhin ang mga kulay?',
                'answer' => 'Oo. Maglagay ng anumang HEX color, pero panatilihing madilim ang code sa maliwanag na background na may malakas na contrast. Maraming scanner ang hindi nakakabasa ng maliwanag na code sa madilim na background.',
            ],
            [
                'question' => 'Ipinapadala ba kahit saan ang text ko?',
                'answer' => 'Hindi. Ginagawa ang QR code sa browser mo, kaya ang text, kasama ang mga Wi-Fi password, ay hindi kailanman makakarating sa aming mga server.',
            ],
            [
                'question' => 'Maaari ba akong magdagdag ng logo?',
                'answer' => 'Oo. I-click ang Open file sa tabi ng Logo at pumili ng larawan. Ilalagay ito sa gitna ng code, at lilipat ang code sa High error correction para ma-scan pa rin ito. Panatilihin ang laki ng logo sa 30% o mas mababa, at subukan ang code gamit ang iyong telepono.',
            ],
        ],
        'labels' => [
            'details' => 'Bersyon :version · :modules × :modules modules',
            'too_long' => 'Masyadong mahaba ang text na ito para sa QR code. Sa error correction level na ito, ang limitasyon ay :limit bytes. Paikliin ang text o pumili ng mas mababang level.',
            'invalid_color' => 'Hindi valid na kulay ang ":value". Gumamit ng HEX code tulad ng #000000.',
            'logo_level' => 'High error correction (logo)',
            'invalid_logo' => 'Ang logo ay dapat isang image file, gaya ng PNG, JPG o SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Bank QR Generator',
        'title' => 'Vietnam Bank QR Generator - Gumawa ng QR Code para sa Bank Transfer (Static o Dynamic)',
        'description' => 'Gumawa ng QR code para sa bank transfer na kayang i-scan ng lahat ng banking app sa Vietnam. Piliin ang bangko, ilagay ang account number, at idagdag ang halaga at tala sa transfer para sa dynamic na QR code.',
        'faq' => [
            [
                'question' => 'Ano ang pagkakaiba ng static at dynamic na QR code?',
                'answer' => 'Ang static na QR code ay naglalaman lamang ng iyong bangko at account number, kaya ang nagbabayad ang magta-type ng halaga. I-print ito nang isang beses at gamitin sa bawat bayad. Ang dynamic na QR code ay naglalaman din ng halaga, kaya kokumpirmahin na lang ng nagbabayad ang transfer. Gumawa ng bago para sa bawat order o invoice.',
            ],
            [
                'question' => 'Anong mga app ang kayang mag-scan nito?',
                'answer' => 'Lahat ng banking app sa Vietnam na sumusuporta sa NAPAS 247 transfer, kasama ang Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB at VPBank, pati na ang mga wallet gaya ng MoMo at ZaloPay.',
            ],
            [
                'question' => 'Nag-e-expire ba ang dynamic na QR code?',
                'answer' => 'Hindi. Ang ibig sabihin ng "Dynamic" dito ay kasama sa code ang halaga, hindi na naka-store ito online. Nasa mismong code ang lahat ng detalye, kaya gagana ito habang bukas ang account.',
            ],
            [
                'question' => 'Bakit inaalis ang mga accent sa tala ng aking transfer?',
                'answer' => 'Letra na walang accent, mga digit at espasyo lang ang tinatanggap ng mga bangko sa tala ng transfer, kaya ang "Thanh toán" ay nagiging "Thanh toan". Maaaring hanggang 50 character ang tala.',
            ],
            [
                'question' => 'Kailangan ko bang ilagay ang pangalan ng may-ari ng account?',
                'answer' => 'Hindi. Hinahanap ng banking app ng nagbabayad ang pangalan mula sa bangko at account number at ipinapakita ito bago kumpirmahin ang transfer, para ma-check ng nagbabayad.',
            ],
            [
                'question' => 'Ipinapadala ba kahit saan ang impormasyon ng aking bangko?',
                'answer' => 'Hindi. Ginagawa ang QR code sa iyong browser, kaya hindi umaabot sa aming mga server ang iyong account number, halaga at tala.',
            ],
            [
                'question' => 'Para saan ang transaction ID?',
                'answer' => 'Gamitin ito para sa numero ng order, invoice o booking, para matugma mo ang bawat bayad. Naka-store ito sa reference field ng QR code at idinadagdag din sa simula ng tala ng transfer, dahil karamihan sa mga bangko ay tala lang ang ipinapakita sa statement. Letra at digit lang ang gamitin, hanggang 25 character.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Ang account number mo sa banking app, walang espasyo. Hindi ito ang card number.',
            'hint_type_static' => 'Account mo lang ang laman nito. Ang nagbabayad ang magta-type ng halaga, kaya puwede mo itong i-print nang isang beses at gamitin muli.',
            'hint_type_dynamic' => 'Kasama ang halaga, kaya kokumpirmahin na lang ng nagbabayad. Gumawa ng bagong code para sa bawat bayad.',
            'hint_transaction_id' => 'Numero ng order o invoice, para matugma ang bayad. Idinadagdag ito sa simula ng tala ng transfer.',
            'hint_note' => 'Ipinapakita sa transfer. Awtomatikong inaalis ang mga accent.',
            'placeholder_account' => 'hal. 0123456789',
            'placeholder_amount' => 'hal. 250000',
            'placeholder_transaction_id' => 'hal. DH1024',
            'placeholder_note' => 'hal. Bayad para sa order',
            'any_amount' => 'Halagang ilalagay ng nagbabayad',
            'invalid_account' => 'Maglagay ng wastong account number: hanggang 19 na letra o digit.',
            'invalid_bank' => 'Pumili ng bangko mula sa listahan.',
            'invalid_amount' => 'Maglagay ng halaga para sa dynamic na QR code, o piliin ang Static para ang nagbabayad ang maglagay nito.',
            'note_too_long' => 'Ang transaction ID at tala ng transfer ay maaaring hanggang :max character lang kapag pinagsama.',
            'invalid_transaction_id' => 'Letra at digit lang ang puwede sa transaction ID, hanggang :max character.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Number to Words',
        'title' => 'Number to Words Converter Online',
        'description' => 'I-spell out ang mga numero sa salita sa Ingles, Espanyol, Vietnamese o Japanese, kasama ang mga decimal.',
        'faq' => [
            [
                'question' => 'Gaano kalaking numero ang kaya nitong i-spell out?',
                'answer' => 'Hanggang 30 digit, na may anumang bilang ng decimal.',
            ],
            [
                'question' => 'Paano binabasa ang mga decimal?',
                'answer' => 'Isa-isang digit pagkatapos ng decimal point, halimbawa ay "three point one four" para sa 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'too_large' => 'Maximum na :digits digit lang ang maaaring taglayin ng mga numero',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML Validator',
        'title' => 'TOML Validator Online - Suriin ang TOML Syntax',
        'description' => 'Suriin ang mga TOML file gaya ng Cargo.toml o pyproject.toml para sa mga syntax error, kasama ang eksaktong linya at column.',
        'faq' => [
            [
                'question' => 'Anong bersyon ng TOML ang suportado?',
                'answer' => 'TOML 1.0, ang kasalukuyang bersyon na ginagamit ng Cargo, Poetry, uv at karamihan sa iba pang tool.',
            ],
            [
                'question' => 'Ina-upload ba ang file ko?',
                'answer' => 'Hindi. Sa iyong browser pino-parse ang file.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi valid na TOML',
            'location' => 'linya :line, column :column',
            'valid' => 'Valid na TOML.',
            'summary' => ':tables na table at :keys na key.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript Validator',
        'title' => 'JavaScript Validator Online - Suriin ang JS Syntax',
        'description' => 'Hanapin ang mga syntax error ng JavaScript kasama ang eksaktong linya at column. Sini-parse lang ang iyong code, hindi ito pinapatakbo.',
        'faq' => [
            [
                'question' => 'Tumatakbo ba ang code ko?',
                'answer' => 'Hindi. Sini-parse lang ito gamit ang acorn parser, kaya walang ini-execute na anuman dito.',
            ],
            [
                'question' => 'Tinitingnan ba nito ang mga bug o style?',
                'answer' => 'Hindi. Syntax lang ang tinitingnan nito: mga bracket, comma, keyword at iba pa. Ang linter gaya ng ESLint ang humahanap ng mga bug at isyu sa style.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi valid na JavaScript',
            'location' => 'linya :line, column :column',
            'valid' => 'Walang nakitang syntax error.',
            'summary' => 'Na-parse bilang :type na may :statements na top-level statement.',
            'module' => 'isang module',
            'script' => 'isang script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier at Formatter Online',
        'description' => 'I-format ang Lua code na may pare-parehong indentation at spacing. Gumagamit ng StyLua, ang sikat na Lua formatter.',
        'faq' => [
            [
                'question' => 'Aling mga bersyon ng Lua ang suportado?',
                'answer' => 'Lua 5.1 hanggang 5.4 at Luau (Roblox).',
            ],
            [
                'question' => 'Ina-upload ba ang code ko?',
                'answer' => 'Hindi. Tumatakbo ang StyLua sa browser mo bilang WebAssembly, kaya nananatili ang code sa device mo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi ma-format ang Lua',
            'location' => 'linya :line, column :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON to JSONL Converter',
        'title' => 'JSON to JSONL (JSON Lines) Converter Online',
        'description' => 'I-convert ang JSON array sa JSON Lines, isang object bawat linya, o i-convert ang JSONL pabalik sa JSON array.',
        'faq' => [
            [
                'question' => 'Ano ang JSONL?',
                'answer' => 'Ang JSON Lines ay text format na may isang JSON value bawat linya. Ginagamit ito para sa logs, data exports, at machine-learning datasets dahil puwede itong basahin linya por linya.',
            ],
            [
                'question' => 'Paano kung hindi array ang JSON ko?',
                'answer' => 'Ang isang object lamang ay nagiging isang linya.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong JSON',
            'location' => 'linya :line, column :column',
            'invalid_line' => 'Di-wastong JSON sa linya :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML to JSON Converter',
        'title' => 'TOML to JSON Converter Online',
        'description' => 'I-convert ang TOML config files sa JSON. Suportado ang tables, arrays of tables, at dates.',
        'faq' => [
            [
                'question' => 'Paano na-convert ang mga TOML date?',
                'answer' => 'Ang mga petsa at oras ay nagiging ISO 8601 strings, dahil walang date type ang JSON.',
            ],
            [
                'question' => 'Ina-upload ba ang file ko?',
                'answer' => 'Hindi. Ginagawa ang conversion sa browser mo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong TOML',
            'location' => 'linya :line, column :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON to TOML Converter',
        'title' => 'JSON to TOML Converter Online',
        'description' => 'I-convert ang JSON sa TOML para sa config files. Nagiging tables ang mga nested object.',
        'faq' => [
            [
                'question' => 'Ano ang mangyayari sa null values?',
                'answer' => 'Walang null ang TOML, kaya hindi isinasama ang mga key na may null values.',
            ],
            [
                'question' => 'Bakit dapat object ang JSON?',
                'answer' => 'Ang TOML document ay laging table ng mga key, kaya dapat object ang pinakataas na antas ng JSON, hindi array o iisang value.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong JSON',
            'location' => 'linya :line, column :column',
            'needs_object' => 'Dapat JSON object ang pinakataas na antas, halimbawa {"name": "app"}.',
            'cannot_convert' => 'Hindi ma-convert sa TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML to JSX Converter',
        'title' => 'HTML sa JSX Converter para sa React',
        'description' => 'I-convert ang HTML sa JSX para sa React: className, htmlFor, style objects, camelCase na attributes at self-closing na tags.',
        'faq' => [
            [
                'question' => 'Ano ang binabago nito?',
                'answer' => 'Nagiging className ang class, nagiging htmlFor ang for, nagiging objects ang inline styles, nagiging camelCase ang mga attribute tulad ng tabindex, sinasara sa sarili ang void tags, at nagiging JSX comments ang mga comment.',
            ],
            [
                'question' => 'Tumatakbo ba ang HTML?',
                'answer' => 'Hindi. Pinoproseso ito sa isang inert template, kaya hindi kailanman tumatakbo ang mga script at event handler.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown Table Generator',
        'title' => 'Markdown Table Generator mula sa Excel o CSV',
        'description' => 'I-paste ang mga cell mula sa Excel, Google Sheets o CSV at makakakuha ka ng maayos na nakahanay na Markdown table.',
        'faq' => [
            [
                'question' => 'Saan gumagana ang table?',
                'answer' => 'Sa GitHub, GitLab, Notion, Obsidian at saanman sinusuportahan ang GitHub-flavored Markdown tables.',
            ],
            [
                'question' => 'Paano naman ang | na character sa mga cell ko?',
                'answer' => 'Ino-escape ito bilang \\| para hindi masira ang table.',
            ],
        ],
        'labels' => [
            'empty' => 'Walang nakitang row',
            'column' => 'Column :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX Table Generator',
        'title' => 'LaTeX Table Generator mula sa Excel o CSV',
        'description' => 'I-paste ang mga cell mula sa spreadsheet o CSV at makakakuha ka ng LaTeX tabular, na may naka-escape na mga espesyal na character.',
        'faq' => [
            [
                'question' => 'Nahahawakan ba ang mga espesyal na character?',
                'answer' => 'Oo. Ang mga character tulad ng &, %, $, # at _ ay ino-escape para ma-compile ang table.',
            ],
            [
                'question' => 'Maaari ko bang alisin ang mga border?',
                'answer' => 'Oo. I-off ang Borders para sa malinis na table na may isang linya sa ilalim ng header.',
            ],
        ],
        'labels' => [
            'empty' => 'Walang nakitang row',
            'caption' => 'Caption ng table',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Inches to Pixels Converter',
        'title' => 'Inches to Pixels (at Pixels to Inches) Converter',
        'description' => 'I-convert ang inches sa pixels at pabalik sa anumang DPI, para sa screen, print at laki ng larawan.',
        'faq' => [
            [
                'question' => 'Anong DPI ang dapat kong gamitin?',
                'answer' => '96 para sa CSS at karamihan ng screen, 72 para sa mas lumang Mac at ilang design tool, at 300 para sa print.',
            ],
            [
                'question' => 'Maaari ba akong mag-convert ng maraming halaga?',
                'answer' => 'Oo. Maglagay ng isang halaga bawat linya.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'Dapat mas malaki sa 0 ang DPI',
            'invalid' => 'Hindi numero: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Roman Numeral Converter',
        'title' => 'Roman Numeral Converter at Date Converter para sa Tattoo',
        'description' => 'I-convert ang mga numero sa Roman numerals at pabalik, at gawing Roman numerals ang mga petsa para sa tattoo at ukit.',
        'faq' => [
            [
                'question' => 'Paano ko isusulat ang petsa sa Roman numerals?',
                'answer' => 'Ilagay ito gamit ang tuldok, slash o gitling, gaya ng 12.25.2020. Bawat bahagi ay kino-convert at nananatili ang mga separator: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Ano ang pinakamalaking numero?',
                'answer' => '3999 (MMMCMXCIX), ang pinakamalaking numero sa karaniwang Roman numerals.',
            ],
        ],
        'labels' => [
            'range' => 'Wala sa saklaw ang :value. Ang mga Roman numeral ay mula 1 hanggang 3999.',
            'invalid' => 'Hindi numero o Roman numeral: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calculator ng Bilis ng Pag-playback',
        'title' => 'Calculator ng Bilis ng Pag-playback para sa Video at Podcast',
        'description' => 'Alamin kung gaano katagal ang isang video, kurso o podcast sa 1.25×, 1.5×, 2× o anumang ibang bilis.',
        'faq' => [
            [
                'question' => 'Anong mga format ng oras ang puwede kong ilagay?',
                'answer' => '1:23:45, 23:45, bilang ng segundo, o 1h 20m 30s.',
            ],
            [
                'question' => 'Puwede ko bang idagdag ang isang playlist?',
                'answer' => 'Maglagay ng isang tagal bawat linya para makita ang bawat isa sa bagong bilis.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi ito tagal: :value',
            'saves' => 'nakakatipid ng :time',
            'adds' => 'nagdaragdag ng :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Multiline String',
        'title' => 'Converter ng JSON Multiline String - I-escape ang Teksto para sa JSON',
        'description' => 'Gawing JSON string ang multi-line na teksto gamit ang \\n at naka-escape na quotes, o ibalik ang JSON string sa teksto.',
        'faq' => [
            [
                'question' => 'Bakit hindi maaaring sumaklaw sa maraming linya ang JSON string?',
                'answer' => 'Hindi pinapayagan ng JSON ang direktang line break sa loob ng string. Dapat itong isulat bilang \\n, at ang quotes bilang \\".',
            ],
            [
                'question' => 'Puwede ko bang ibalik ang conversion?',
                'answer' => 'Oo. Piliin ang Decode, o pindutin ang Swap, para gawing normal na teksto ang JSON string.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi ito balidong JSON string',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multiline papunta sa Single Line',
        'title' => 'Converter ng Multiline papuntang Single Line - Pagsamahin ang mga Linya Online',
        'description' => 'Pagsamahin ang maraming linya sa iisang linya gamit ang espasyo, kuwit o anumang separator.',
        'faq' => [
            [
                'question' => 'Puwede ba akong gumawa ng listahang pinaghihiwalay ng kuwit?',
                'answer' => 'Oo. Piliin ang Comma o Comma + space bilang separator.',
            ],
            [
                'question' => 'Ano ang ginagawa ng Trim lines?',
                'answer' => 'Inaalis nito ang mga espasyo sa simula at dulo ng bawat linya at tinatanggal ang mga walang laman na linya.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Small Text Generator',
        'title' => 'Small Text Generator - ᴛɪɴʏ Text, Superscript at Subscript',
        'description' => 'Gumawa ng maliit na teksto gamit ang small caps, superscript at subscript na letra na puwede mong i-paste kahit saan.',
        'faq' => [
            [
                'question' => 'Bakit may ilang letrang nananatiling normal?',
                'answer' => 'Walang maliit na bersyon ng bawat letra ang Unicode, lalo na sa subscript. Pinananatili ang mga letrang iyon kung paano sila.',
            ],
            [
                'question' => 'Saan ko ito magagamit?',
                'answer' => 'Sa social media bio, username, chat at dokumento. Plain Unicode text ito, hindi font.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Small caps',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Vertical Text Generator',
        'title' => 'Vertical Text Generator - Sumulat ng Teksto mula Itaas Pababa',
        'description' => 'Sumulat ng teksto nang patayo, mula itaas pababa. Ang bawat linya ay nagiging column, mula kaliwa pakanan o kanan pakaliwa.',
        'faq' => [
            [
                'question' => 'Paano ako gagawa ng maraming column?',
                'answer' => 'Isulat ang bawat column sa sarili nitong input line.',
            ],
            [
                'question' => 'Gumagana ba ito sa Japanese at Chinese?',
                'answer' => 'Oo. Piliin ang Right to left para sa tradisyonal na vertical na layout.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch Text Generator',
        'title' => 'Glitch Text Generator - Nakakatakot na Zalgo Text',
        'description' => 'Gawing nakakatakot na glitch (Zalgo) text ang iyong teksto gamit ang magkakapatong na Unicode mark. Kopyahin at i-paste kahit saan.',
        'faq' => [
            [
                'question' => 'Paano gumagana ang glitch text?',
                'answer' => 'Idinadagdag ang Unicode combining mark sa ibabaw, gitna, at ilalim ng bawat letra. Nagsasalansan ang mga ito at umaapaw sa mga linyang malapit.',
            ],
            [
                'question' => 'Makikita ba ito kahit saan?',
                'answer' => 'Karamihan sa mga app ay nagpapakita nito, pero may ilang site na naglilimita o nag-aalis ng combining mark. Gamitin ang Low intensity para sa pinakamagandang resulta.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Readability Score',
        'title' => 'Flesch-Kincaid Grade Level at Readability Calculator',
        'description' => 'Alamin ang Flesch Reading Ease score at Flesch-Kincaid grade level ng tekstong Ingles.',
        'faq' => [
            [
                'question' => 'Ano ang magandang score?',
                'answer' => 'Para sa karaniwang mambabasa, layunin ang Reading Ease na 60 pataas, o grade level na 8 pababa.',
            ],
            [
                'question' => 'Gumagana ba ito sa ibang wika?',
                'answer' => 'Ginawa ang mga formula para sa Ingles. Hindi maaasahan ang resulta para sa ibang wika.',
            ],
        ],
        'labels' => [
            'no_words' => 'Maglagay ng tekstong Ingles',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid Grade Level',
            'sentences' => 'Mga pangungusap',
            'words' => 'Mga salita',
            'syllables' => 'Mga pantig',
            'words_per_sentence' => 'Mga salita bawat pangungusap',
            'syllables_per_word' => 'Mga pantig bawat salita',
            'very_easy' => 'Napakadali',
            'easy' => 'Madali',
            'fairly_easy' => 'Medyo madali',
            'standard' => 'Plain English',
            'fairly_difficult' => 'Medyo mahirap',
            'difficult' => 'Mahirap',
            'very_difficult' => 'Napakahirap',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Random Color Generator',
        'title' => 'Random Color Generator - HEX, RGB at HSL',
        'description' => 'Gumawa ng random na kulay bilang HEX, RGB o HSL, mula sa anumang kulay o tono lang na pastel, matingkad, o madilim.',
        'faq' => [
            [
                'question' => 'Paano pinipili ang mga kulay?',
                'answer' => 'Ang hue, saturation, at lightness ay random na pinipili sa loob ng saklaw ng tono na pinili mo.',
            ],
            [
                'question' => 'Maaari ko bang kopyahin ang isang kulay?',
                'answer' => 'Oo. I-click ang swatch para kopyahin ang halaga nito.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Tagapagbuo ng Nakakatandaang Password',
        'title' => 'Tagapagbuo ng Nakakatandaang Password - Random na Passphrase',
        'description' => 'Gumawa ng malalakas na password na binubuo ng random na mga salita na madaling tandaan at i-type.',
        'faq' => [
            [
                'question' => 'Ligtas ba ang mga password na ito?',
                'answer' => 'Oo, kapag sapat ang haba. Ang bawat salita ay nagdadagdag ng humigit-kumulang 8.8 bits ng randomness; ang 5 salita na may kasamang numero ay nagbibigay ng humigit-kumulang 51 bits. Gumamit ng 6 o higit pang salita para sa mahahalagang account.',
            ],
            [
                'question' => 'Ipinapadala ba kahit saan ang mga password?',
                'answer' => 'Hindi. Ginagawa ang mga ito sa loob ng iyong browser gamit ang secure nitong random number generator.',
            ],
        ],
        'labels' => [
            'strength' => 'Ang bawat password ay may humigit-kumulang :bits bits ng randomness.',
        ],
    ],

    'username-generator' => [
        'name' => 'Tagapagbuo ng Username',
        'title' => 'Random na Tagapagbuo ng Username para sa Mga Laro at Twitch',
        'description' => 'Bumuo ng natatanging username para sa mga laro, Twitch, social media o test account.',
        'faq' => [
            [
                'question' => 'Paano ginagawa ang mga pangalan?',
                'answer' => 'Pinagsasama ang isang random na pang-uri at pangngalan, na may opsyonal na numero para maging mas natatangi.',
            ],
            [
                'question' => 'Available ba ang mga pangalang ito?',
                'answer' => 'Random ang mga ito, kaya tingnan muna ito sa site na nais mong gamitin.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Tagapagbuo ng Oo o Hindi',
        'title' => 'Tagapagbuo ng Oo o Hindi - Random na Tagapagpasya',
        'description' => 'Hindi makapagdesisyon? Kumuha ng random na sagot na oo o hindi, na may "siguro" bilang opsyon.',
        'faq' => [
            [
                'question' => 'Talagang random ba ang sagot?',
                'answer' => 'Oo. Pantay ang tsansa ng bawat sagot, at pinipili ito gamit ang secure random number generator ng iyong browser.',
            ],
            [
                'question' => 'Puwede bang sumagot ng siguro?',
                'answer' => 'Oo. I-on ang Isama ang "Siguro".',
            ],
        ],
        'labels' => [
            'yes' => 'Oo',
            'no' => 'Hindi',
            'maybe' => 'Siguro',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Tagapagbuo ng Katotohanan o Hamon',
        'title' => 'Tagapagbuo ng Katotohanan o Hamon - Random na Tanong at Hamon',
        'description' => 'Kumuha ng random na tanong at hamon para sa mga party at game night. Angkop sa buong pamilya.',
        'faq' => [
            [
                'question' => 'Angkop ba sa pamilya ang mga tanong?',
                'answer' => 'Oo. Angkop sa mga kaibigan at pamilya ang lahat ng tanong at hamon.',
            ],
            [
                'question' => 'Anong wika ang mga tanong?',
                'answer' => 'Nasa Ingles ang mga tanong at hamon.',
            ],
        ],
        'labels' => [
            'truth' => 'Katotohanan',
            'dare' => 'Hamon',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Random na Tongue Twister',
        'title' => 'Tagapagbuo ng Random na Tongue Twister',
        'description' => 'Kumuha ng random na klasikong Ingles na tongue twister para sanayin ang pagbigkas o hamunin ang mga kaibigan.',
        'faq' => [
            [
                'question' => 'Paano ko sila gagamitin?',
                'answer' => 'Sabihin ang bawat isa nang tatlong beses, mas mabilis sa bawat ulit. Mainam ito para sa pagsasanay sa pagsasalita at pag-init bago magsalita sa harap ng madla.',
            ],
            [
                'question' => 'Anong wika sila?',
                'answer' => 'Ito ay mga klasikong tongue twister sa Ingles.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Random Proverb Generator',
        'title' => 'Random Proverb Generator - Mga Salawikain sa Ingles',
        'description' => 'Kumuha ng random na tradisyonal na salawikain sa Ingles para sa inspirasyon, aral o mga paksa sa pagsulat.',
        'faq' => [
            [
                'question' => 'Saan galing ang mga salawikain?',
                'answer' => 'Ito ay mga kilalang tradisyonal na kasabihan sa Ingles.',
            ],
            [
                'question' => 'Maaari pa ba akong makakuha ng isa pa?',
                'answer' => 'Oo. I-click ang Generate para sa bagong salawikain.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Random Trivia Generator',
        'title' => 'Random Trivia Questions with Answers',
        'description' => 'Kumuha ng random na trivia questions sa pangkalahatang kaalaman, kasama ang mga sagot, para sa quiz at game night.',
        'faq' => [
            [
                'question' => 'Anong mga paksa ang saklaw?',
                'answer' => 'Agham, heograpiya, kalikasan, katawan ng tao, numero at iba pa.',
            ],
            [
                'question' => 'Anong wika ang mga tanong?',
                'answer' => 'Ang mga tanong ay nasa Ingles.',
            ],
        ],
        'labels' => [
            'question' => 'Tanong',
            'answer' => 'Sagot',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Random Word Generator',
        'title' => 'Random Word Generator - Pangngalan, Salitang Pranses at Espanyol',
        'description' => 'Kumuha ng random na pangngalan, pang-uri o pandiwa sa Ingles, o mga salitang Pranses at Espanyol kasama ang kahulugan nito.',
        'faq' => [
            [
                'question' => 'Para saan ko magagamit ang random na salita?',
                'answer' => 'Mga ideya sa pagguhit, mga ideya sa pagsulat, laro ng salita, pangalan at pagsasanay sa wika.',
            ],
            [
                'question' => 'May salin ba ang mga salitang Pranses at Espanyol?',
                'answer' => 'Oo. Ang bawat isa ay may kahulugan sa Ingles sa loob ng bracket.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Random Japanese Name Generator',
        'title' => 'Random Japanese Name Generator with Kanji',
        'description' => 'Kumuha ng random na pangalang Hapon sa kanji kasama ang romaji na pagbasa, gamit ang karaniwang apelyido at pangalan.',
        'faq' => [
            [
                'question' => 'Totoo bang mga pangalang Hapon ang mga ito?',
                'answer' => 'Oo. Pinagsasama nito ang karaniwang apelyido at sikat na pangalan sa Japan.',
            ],
            [
                'question' => 'Bakit nauuna ang apelyido?',
                'answer' => 'Sa Japanese, nauuna ang apelyido. Ang romaji sa loob ng bracket ay sumusunod sa ayos na pangalan muna, na karaniwan sa Ingles.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasy Name Generator',
        'title' => 'Fantasy Name Generator - Dwarf, Wizard, Vampire at D&D Names',
        'description' => 'Gumawa ng mga pangalan para sa fantasy na karakter: elf, dwarf, wizard, vampire, dragonborn, tiefling, diyos at iba pa.',
        'faq' => [
            [
                'question' => 'Natatangi ba ang mga pangalan?',
                'answer' => 'Binubuo ang mga ito mula sa pantig at titulo, kaya marami kang makukuhang bagong kombinasyon.',
            ],
            [
                'question' => 'Maaari ko bang gamitin ang mga ito sa laro o libro ko?',
                'answer' => 'Oo. Ang mga pangalan ay nilikha ng generator, kaya gamitin mo ito ayon sa gusto mo.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Place Name Generator',
        'title' => 'Fantasy Town, Kingdom at School Name Generator',
        'description' => 'Gumawa ng mga pangalan para sa mga bayan, kaharian, pook-palatandaan, paaralan ng mahika at paaralan, pati mga ideya para sa tagpuan ng kuwento.',
        'faq' => [
            [
                'question' => 'Ano ang tagpuan ng kuwento?',
                'answer' => 'Isang ideya sa isang linya tungkol sa lugar kung saan nagaganap ang kuwento, gaya ng lumulutang na lungsod na hindi umulan sa loob ng isang daang taon.',
            ],
            [
                'question' => 'Puwede ko bang gamitin ang mga pangalan sa aking laro o libro?',
                'answer' => 'Oo. Nabuo ang mga ito ng generator, kaya gamitin mo ang mga ito kung paano mo gusto.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Tagalikha ng Pamagat ng Libro',
        'title' => 'Tagalikha ng Pamagat ng Libro - Fantasy, Misteryo, Romansa at Sci-Fi',
        'description' => 'Kumuha ng mga ideya sa pamagat ng libro para sa mga kuwento ng fantasy, misteryo, romansa, science fiction at thriller.',
        'faq' => [
            [
                'question' => 'Totoong pamagat ba ng mga libro ang mga ito?',
                'answer' => 'Hindi. Gawa ang mga ito mula sa mga template, bagaman maaaring magkataong tumugma ang isang maikling pamagat sa umiiral na libro.',
            ],
            [
                'question' => 'Puwede ba akong pumili ng genre?',
                'answer' => 'Oo, o piliin ang Kahit ano para sa halo.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Tagalikha ng Kasuotan sa Halloween',
        'title' => 'Random na Tagalikha ng Ideya sa Kasuotan sa Halloween',
        'description' => 'Kumuha ng random na ideya sa kasuotan sa Halloween para sa isang tao o buong grupo.',
        'faq' => [
            [
                'question' => 'Anong uri ng ideya ang ibinibigay nito?',
                'answer' => 'Isang pagbabago kasama ang klasikong karakter, gaya ng disco vampire o antukin na mummy.',
            ],
            [
                'question' => 'May mga kasuotan ba para sa grupo?',
                'answer' => 'Oo. I-on ang Kasuotan ng grupo para sa mga ideya para sa magkakaibigan at pamilya.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Tagalikha ng Random na Sports',
        'title' => 'Tagalikha ng Random na Sport',
        'description' => 'Pumili ng random na sports para sa laro, aralin sa PE, gabay sa pagguhit o pagsubok ng bago.',
        'faq' => [
            [
                'question' => 'Ilan ang sports na mayroon?',
                'answer' => 'Higit sa 60, mula archery hanggang yoga.',
            ],
            [
                'question' => 'Puwede ba itong pumili nang walang ulit?',
                'answer' => 'Oo. Walang ulit na sport sa bawat listahan.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Tagapagpalit ng Haba',
        'title' => 'Tagapagpalit ng Haba: Metro, Talampakan, Pulgada, Milya at Iba Pa',
        'description' => 'Magpalit sa pagitan ng metriko at imperyal na haba: milimetro, sentimetro, metro, kilometro, pulgada, talampakan, yarda, milya at nautical mile.',
        'faq' => [
            [
                'question' => 'Ilang sentimetro ang nasa isang pulgada?',
                'answer' => 'Eksaktong 2.54. Itinakda na ang isang pulgada bilang 25.4 mm mula noong 1959.',
            ],
            [
                'question' => 'Puwede ko bang paghaluin ang mga yunit sa isang listahan?',
                'answer' => 'Oo. Magdagdag ng yunit pagkatapos ng numero, gaya ng 6 ft o 12 in, at made-convert ang linyang iyon mula sa yunit na iyon.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na pagmumulan at patutunguhan ng pagpapalit',
        ],
    ],

    'weight-converter' => [
        'name' => 'Tagapagpalit ng Timbang',
        'title' => 'Tagapagpalit ng Timbang: Kilogramo, Libra, Onsa, Stone at Iba Pa',
        'description' => 'Magpalit ng timbang at masa sa pagitan ng gramo, kilogramo, tonelada, onsa, libra, stone, US at UK ton, at carat.',
        'faq' => [
            [
                'question' => 'Ilang libra ang nasa isang kilogramo?',
                'answer' => 'Mga 2.2046. Ang isang pound ay eksaktong 0.45359237 kg.',
            ],
            [
                'question' => 'Ano ang pagkakaiba ng US ton at UK ton?',
                'answer' => 'Ang US (short) ton ay 2,000 lb, mga 907 kg. Ang UK (long) ton ay 2,240 lb, mga 1,016 kg. Ang metric tonne ay 1,000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na pagmumulan at patutunguhan ng conversion',
        ],
    ],

    'volume-converter' => [
        'name' => 'Converter ng Volume',
        'title' => 'Volume Converter: Litro, Galon, Tasa, Fluid Ounce at Iba Pa',
        'description' => 'I-convert ang volume ng likido at panluto sa pagitan ng mililitro, litro, cubic meter, kutsaritang panghimagas, kutsarang panghapag, tasa, pint, quart, at US o UK na galon.',
        'faq' => [
            [
                'question' => 'Pareho ba ang US at UK na galon?',
                'answer' => 'Hindi. Ang isang US na galon ay mga 3.785 L at ang isang UK (imperial) na galon ay mga 4.546 L. Magkaiba rin ang pint at fluid ounce, kaya piliin ang tamang yunit.',
            ],
            [
                'question' => 'Aling tasa ang ginagamit?',
                'answer' => 'Ang US customary na tasa, 1/16 ng isang US na galon, mga 236.6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na pagmumulan at patutunguhan ng conversion',
        ],
    ],

    'area-converter' => [
        'name' => 'Converter ng Area',
        'title' => 'Area Converter: Square Meter, Square Feet, Acre, Hectare at Iba Pa',
        'description' => 'I-convert ang area sa pagitan ng square millimeter, sentimetro, metro at kilometro, hectare, square inch, feet, yard at milya, at acre.',
        'faq' => [
            [
                'question' => 'Ilang square feet ang nasa isang square meter?',
                'answer' => 'Mga 10.764.',
            ],
            [
                'question' => 'Gaano kalaki ang isang acre?',
                'answer' => '43,560 square feet, mga 4,047 m² o 0.405 hectare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na pagmumulan at patutunguhan ng conversion',
        ],
    ],

    'time-converter' => [
        'name' => 'Converter ng Oras',
        'title' => 'Time Unit Converter: Segundo, Minuto, Oras, Araw, Taon at Iba Pa',
        'description' => 'I-convert ang tagal sa pagitan ng nanosecond, millisecond, segundo, minuto, oras, araw, linggo, buwan, taon, dekada at siglo.',
        'faq' => [
            [
                'question' => 'Gaano katagal ang isang buwan o isang taon dito?',
                'answer' => 'Karaniwang taong Gregorian na 365.2425 araw, at ang isang buwan ay isang-ikalabindalawa nito, mga 30.44 araw. Gamitin ang mga araw para sa eksaktong saklaw ng kalendaryo.',
            ],
            [
                'question' => 'Maaari bang i-convert ang timestamp sa petsa?',
                'answer' => 'Gamitin ang Unix Timestamp Converter para diyan. Ang tool na ito ay nagko-convert ng haba ng panahon.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na pagmumulan at patutunguhan ng conversion',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Converter ng Temperatura',
        'title' => 'Temperature Converter: Celsius, Fahrenheit, Kelvin at Rankine',
        'description' => 'I-convert ang temperatura sa pagitan ng Celsius, Fahrenheit, Kelvin at Rankine.',
        'faq' => [
            [
                'question' => 'Ano ang formula para sa Celsius patungong Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Halimbawa, ang 20 °C ay katumbas ng 68 °F.',
            ],
            [
                'question' => 'Puwede ba akong mag-convert ng negatibong temperatura?',
                'answer' => 'Oo. Maglagay ng minus sign, gaya ng -40. Sa -40, nagkakatugma ang Celsius at Fahrenheit na sukat.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na iko-convert mula at tungo sa',
        ],
    ],

    'speed-converter' => [
        'name' => 'Speed Converter',
        'title' => 'Speed Converter: km/h, mph, m/s, Knots at Mach',
        'description' => 'I-convert ang bilis sa pagitan ng meters per second, kilometers per hour, miles per hour, knots, feet per second at Mach.',
        'faq' => [
            [
                'question' => 'Paano ko iko-convert ang km/h sa mph?',
                'answer' => 'Hatiin sa 1.609344. Halimbawa, ang 100 km/h ay humigit-kumulang 62.14 mph.',
            ],
            [
                'question' => 'Anong bilis ang Mach 1 dito?',
                'answer' => '343 m/s, ang bilis ng tunog sa tuyong hangin sa 20 °C. Nagbabago ang aktuwal na halaga depende sa temperatura at taas.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na iko-convert mula at tungo sa',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Data Storage Converter',
        'title' => 'Data Storage Converter: Bytes, KB, MB, GB, TB at GiB',
        'description' => 'I-convert ang laki ng file at disk sa pagitan ng bits, bytes, kilobytes, megabytes, gigabytes at terabytes, at ang kanilang binary na bersyon na KiB, MiB, GiB at TiB.',
        'faq' => [
            [
                'question' => 'Bakit nagpapakita ng humigit-kumulang 931 GB ang 1 TB na drive ko?',
                'answer' => 'Gumagamit ang mga gumagawa ng drive ng decimal na yunit (1 TB = 10¹² bytes) at maraming sistema ang nagpapakita ng binary na yunit (1 TiB = 2⁴⁰ bytes). Ang 1 TB ay humigit-kumulang 0.909 TiB, na ipinapakitang "931 GB".',
            ],
            [
                'question' => 'Ano ang pagkakaiba ng b at B?',
                'answer' => 'Ang maliit na b ay bit at ang malaking B ay byte, na may 8 bits. Karaniwang nasa bits ang bilis ng network.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hindi numero: :value',
            'invalid_unit' => 'Hindi kilalang yunit: :value',
            'unknown_unit' => 'Pumili ng yunit na iko-convert mula at tungo sa',
        ],
    ],

    'currency-converter' => [
        'name' => 'Currency Converter',
        'title' => 'Currency Converter: USD, EUR, GBP, JPY, VND at 60 na pera',
        'description' => 'Mag-convert ng pera sa pagitan ng 60 currency sa mundo, kasama ang US dollar, euro, pound, yen at Vietnamese dong, gamit ang exchange rate na ina-update araw-araw.',
        'faq' => [
            [
                'question' => 'Gaano kadalas ina-update ang exchange rates?',
                'answer' => 'Isang beses kada araw. Mid-market rates ito, nasa pagitan ng presyo ng pagbili at pagbenta, kaya maaaring bahagyang iba ang rate ng iyong bangko o card.',
            ],
            [
                'question' => 'Puwede ko bang ibahagi ang conversion?',
                'answer' => 'Oo. Nakatago sa address ng page ang halaga at mga currency, kaya puwede mo itong i-bookmark o ipadala ang link.',
            ],
        ],
        'labels' => [
            'amount' => 'Halaga',
            'rate_updated' => 'Mid-market rate · na-update :date',
            'common_amounts' => 'Karaniwang halaga',
            'other_currencies' => 'Sa ibang currency',
            'invalid' => 'Hindi halaga: :value',
            'rates_unavailable' => 'Hindi ma-load ang exchange rates. Suriin ang iyong koneksyon at subukang muli.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy Fee Calculator',
        'title' => 'Etsy Fee Calculator - Mga Bayad sa Etsy, Tubo at Break-Even na Presyo',
        'description' => 'Kalkulahin ang listing fee, transaction fee, payment processing fee at Offsite Ads fee ng Etsy, at tingnan ang tubo at margin mo sa bawat benta.',
        'faq' => [
            [
                'question' => 'Anu-anong bayad ang sinisingil ng Etsy kada benta?',
                'answer' => 'May $0.20 na listing fee, 6.5% na transaction fee sa presyo ng item kasama ang shipping, at payment processing fee na 3% + $0.25 sa US. Nagdaragdag ang Offsite Ads ng 12% o 15% kapag ad ang nagdala ng benta.',
            ],
            [
                'question' => 'Ano ang dapat kong ilagay bilang mga gastos ko?',
                'answer' => 'Lahat ng ginastos mo sa item: mga materyales, packaging at postage na binayaran mo. Gawing 0 ang shipping o mga gastos kung hindi naaangkop.',
            ],
            [
                'question' => 'Ano ang break-even na presyo?',
                'answer' => 'Ang pinakamababang presyo ng item kung saan sapat ang benta para sa lahat ng bayad sa Etsy at mga gastos mo, kaya zero ang tubo mo.',
            ],
            [
                'question' => 'Laging eksakto ba ang mga bayad?',
                'answer' => 'Sumusunod ang mga ito sa mga standard na rate na inilathala ng Etsy. May mga bansang nagdaragdag ng regulatory operating fee o currency conversion fee, at hindi kasama ang sales tax, kaya tingnan ang Etsy payment account mo para sa pinal na halaga.',
            ],
        ],
        'fields' => [
            'price' => 'Presyo ng item',
            'shipping' => 'Singil sa shipping',
            'costs' => 'Mga gastos mo',
        ],
        'labels' => [
            'order_total' => 'Kabuuan ng order',
            'total_fees' => 'Kabuuang bayad',
            'of_order' => 'Ang :percent ng order',
            'costs' => 'Mga gastos mo',
            'profit' => 'Tubo',
            'margin' => 'Margin',
            'break_even' => 'Break-even na presyo',
            'break_even_hint' => 'Pinakamababang presyo na walang lugi',
            'listing_fee' => 'Listing fee',
            'transaction_fee' => 'Transaction fee',
            'processing_fee' => 'Payment processing',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify Fee Calculator',
        'title' => 'Shopify Fee Calculator - Mga Transaction Fee at Tubo kada Order',
        'description' => 'Kalkulahin ang mga bayad sa card ng Shopify Payments at mga transaction fee ng third-party sa mga planong Basic, Grow at Advanced, at tingnan ang tubo mo kada order.',
        'faq' => [
            [
                'question' => 'Magkano ang kinukuha ng Shopify kada benta?',
                'answer' => 'Sa Shopify Payments sa US, ang mga online card payment ay 2.9% + $0.30 sa Basic, 2.7% + $0.30 sa Grow at 2.5% + $0.30 sa Advanced.',
            ],
            [
                'question' => 'Ano ang third-party transaction fee?',
                'answer' => 'Kung gumagamit ka ng ibang payment provider tulad ng PayPal, naniningil ang Shopify ng 2% sa Basic, 1% sa Grow at 0.6% sa Advanced, bukod pa sa sariling bayad ng provider.',
            ],
            [
                'question' => 'Kasama ba ang buwanang presyo ng plano?',
                'answer' => 'Hindi. Ipinapakita ng calculator ang mga bayad sa bawat order. Hatiin ang buwanang presyo ng plano mo sa bilang ng iyong mga order para makita ang gastos nito kada order.',
            ],
        ],
        'fields' => [
            'price' => 'Presyo ng item',
            'shipping' => 'Singil sa shipping',
            'costs' => 'Mga gastos mo',
        ],
        'labels' => [
            'order_total' => 'Kabuuan ng order',
            'total_fees' => 'Kabuuang bayad',
            'of_order' => 'Ang :percent ng order',
            'costs' => 'Ang iyong mga gastos',
            'profit' => 'Tubo',
            'margin' => 'Margin',
            'break_even' => 'Break-even na presyo',
            'break_even_hint' => 'Pinakamababang presyo na walang lugi',
            'card_fee' => 'Bayad sa card',
            'third_party_fee' => 'Bayad ng third-party',
            'paypal_fee' => 'Bayad sa PayPal',
            'gateway_note' => 'Hindi kasama ang sariling mga bayarin ng iyong payment provider.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay Fee Calculator',
        'title' => 'eBay Fee Calculator - Final Value Fees at Tubo',
        'description' => 'Kalkulahin ang final value fee ng eBay, ang bayad kada order at ang gastos sa Promoted Listings, at tingnan ang iyong tubo at break-even na presyo.',
        'faq' => [
            [
                'question' => 'Magkano ang final value fee ng eBay?',
                'answer' => 'Sa karamihan ng kategorya sa US, ito ay 13.6% ng kabuuang binabayaran ng buyer hanggang $7,500, at 2.35% sa lampas nito. May ibang rate ang ilang kategorya, kaya puwede mong baguhin ang rate.',
            ],
            [
                'question' => 'Ano ang bayad kada order?',
                'answer' => '$0.30 para sa mga order na $10 pababa at $0.40 para sa mas malalaking order.',
            ],
            [
                'question' => 'Paano binibilang ang Promoted Listings?',
                'answer' => 'Ilagay ang iyong ad rate. Sinisingil ito ng calculator sa kabuuan ng order, na siyang paraan ng pagsingil sa isang promoted na benta.',
            ],
            [
                'question' => 'Kasama ba ang sales tax?',
                'answer' => 'Hindi. Naniningil din ang eBay ng final value fee sa sales tax na kinokolekta nito, kaya maaaring bahagyang mas mataas ang totoong bayad mo.',
            ],
        ],
        'fields' => [
            'price' => 'Presyo ng item',
            'shipping' => 'Sinisingil na shipping',
            'costs' => 'Ang iyong mga gastos',
        ],
        'labels' => [
            'order_total' => 'Kabuuan ng order',
            'total_fees' => 'Kabuuang bayarin',
            'of_order' => 'Ang :percent ng order',
            'costs' => 'Ang iyong mga gastos',
            'profit' => 'Tubo',
            'margin' => 'Margin',
            'break_even' => 'Break-even na presyo',
            'break_even_hint' => 'Pinakamababang presyo na walang lugi',
            'final_value_fee' => 'Final value fee',
            'per_order_fee' => 'Bayad kada order',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal Fee Calculator',
        'title' => 'PayPal Fee Calculator - Mga Bayarin at Magkano ang Hihingin',
        'description' => 'Tingnan kung magkano ang kinukuha ng PayPal sa isang bayad, o kung magkano ang dapat i-request para matanggap mo ang eksaktong halaga pagkatapos ng mga bayarin.',
        'faq' => [
            [
                'question' => 'Magkano ang singil ng PayPal?',
                'answer' => 'Sa US, ang mga bayad sa PayPal Checkout ay 3.49% + $0.49, ang mga bayad sa card ay 2.99% + $0.49 at ang mga bayad para sa goods and services ay 2.99%. May dagdag na 1.5% ang mga international na bayad.',
            ],
            [
                'question' => 'Paano ako makakatanggap ng eksaktong halaga?',
                'answer' => 'Piliin ang "Halagang hihilingin" at ilagay ang gusto mong matanggap. Hahanapin ng calculator ang halagang dapat hingin para makuha mo ito pagkatapos ng mga singil.',
            ],
            [
                'question' => 'Anong uri ng bayad ang dapat kong piliin?',
                'answer' => 'PayPal Checkout para sa mga bayad sa pamamagitan ng PayPal button sa iyong website, bayad gamit ang card para sa mga card na binayaran sa pamamagitan ng PayPal, at mga produkto at serbisyo para sa mga bayad na ipinadala sa iyo mula sa isang PayPal account.',
            ],
        ],
        'fields' => [
            'amount' => 'Halaga ng bayad',
            'target' => 'Halagang gusto mong matanggap',
        ],
        'labels' => [
            'payment' => 'Bayad',
            'fee' => 'Singil ng PayPal',
            'you_receive' => 'Matatanggap mo',
            'request' => 'Halagang hihilingin',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calculator ng Profit Margin',
        'title' => 'Calculator ng Profit Margin - Margin, Markup at Presyo ng Pagbebenta',
        'description' => 'Kalkulahin ang tubo, margin at markup mula sa puhunan at presyo, o hanapin ang presyo ng pagbebenta para sa target na margin o markup.',
        'faq' => [
            [
                'question' => 'Ano ang pagkakaiba ng margin at markup?',
                'answer' => 'Ang margin ay ang tubo bilang bahagi ng presyo ng pagbebenta. Ang markup ay ang tubo bilang bahagi ng puhunan. Ang item na may puhunang $40 na ibinenta sa halagang $100 ay may 60% na margin at 150% na markup.',
            ],
            [
                'question' => 'Paano ko mahahanap ang presyo para sa target na margin?',
                'answer' => 'Piliin ang "Presyo mula sa margin" at ilagay ang puhunan at ang gusto mong margin. Ang presyo ay puhunan ÷ (1 − margin).',
            ],
            [
                'question' => 'Bakit hindi puwedeng 100% ang margin?',
                'answer' => 'Ang 100% na margin ay nangangahulugang walang puhunan ang item, kaya walang presyong aabot dito mula sa totoong puhunan.',
            ],
        ],
        'fields' => [
            'cost' => 'Puhunan',
            'price' => 'Presyo ng pagbebenta',
            'margin' => 'Target na margin',
            'markup' => 'Target na markup',
        ],
        'labels' => [
            'margin_too_high' => 'Dapat mas mababa sa 100% ang margin',
            'cost' => 'Puhunan',
            'price' => 'Presyo',
            'profit' => 'Tubo',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Loan Calculator',
        'title' => 'Loan Calculator - Buwanang Bayad, Interes at Tagal ng Pagbabayad',
        'description' => 'Kalkulahin ang buwanang bayad, kabuuang interes at kabuuang halaga ng isang loan, at tingnan kung paano ito pinaiikli ng mga karagdagang bayad.',
        'faq' => [
            [
                'question' => 'Paano kinakalkula ang buwanang bayad?',
                'answer' => 'Gumagamit ito ng karaniwang formula ng amortization: bayad = P × r ÷ (1 − (1 + r)^−n), kung saan ang P ay ang halaga ng loan, ang r ay ang buwanang rate (taunang rate ÷ 12) at ang n ay ang bilang ng buwan.',
            ],
            [
                'question' => 'Ano ang epekto ng karagdagang buwanang bayad?',
                'answer' => 'Ang bawat karagdagang halaga ay direktang napupunta sa principal, kaya mas kaunting interes ang naiipon bawat buwan. Mas maaga matatapos ang loan at mas mababa ang kabuuang gastos.',
            ],
            [
                'question' => 'Kasama ba ang mga bayarin, insurance o buwis?',
                'answer' => 'Hindi. Sakop nito ang principal at interes sa fixed na rate. Idagdag nang hiwalay ang anumang bayarin sa loan, insurance o buwis sa ari-arian.',
            ],
            [
                'question' => 'Paano kung 0% ang interest rate?',
                'answer' => 'Hahatiin lang ang halaga ng loan sa bilang ng buwan, at walang sisingilin na interes.',
            ],
        ],
        'fields' => [
            'amount' => 'Halaga ng loan',
            'rate' => 'Taunang interest rate',
            'term_years' => 'Tagal ng loan (taon)',
            'term_months' => 'Tagal ng loan (buwan)',
            'extra' => 'Karagdagang buwanang bayad',
        ],
        'labels' => [
            'term_required' => 'Maglagay ng tagal ng loan na hindi bababa sa 1 buwan',
            'term_too_long' => 'Ang tagal ng loan ay maaaring hanggang 100 taon lang',
            'monthly_payment' => 'Buwanang bayad',
            'includes_extra' => 'Kasama ang karagdagang :amount',
            'total_interest' => 'Kabuuang interes',
            'of_total' => 'Katumbas ng :percent ng kabuuang binayaran',
            'interest_saved' => 'Mas mababa ng :amount ang interes',
            'total_paid' => 'Kabuuang binayaran',
            'payoff_time' => 'Tagal ng pagbabayad',
            'payments' => ':count buwanang bayad',
            'time_saved' => 'Mas maaga ng :time',
            'principal' => 'Halaga ng loan',
            'interest' => 'Interes',
            'note' => 'Ipinapalagay ang fixed na interest rate, buwanang bayad at walang bayarin.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Mortgage Calculator',
        'title' => 'Mortgage Calculator - Buwanang Bayad kasama ang Buwis at Insurance',
        'description' => 'Kalkulahin ang iyong buwanang bayad sa mortgage mula sa presyo ng bahay, down payment, rate at termino, kasama ang buwis sa ari-arian, insurance at HOA dues.',
        'faq' => [
            [
                'question' => 'Ano ang kasama sa buwanang bayad?',
                'answer' => 'Ang principal at interes ng loan, dagdag ang one-twelfth ng taunang buwis sa ari-arian at insurance ng bahay, pati ang anumang buwanang HOA dues.',
            ],
            [
                'question' => 'Magkano ang kailangan kong down payment?',
                'answer' => 'Depende ito sa nagpapautang at sa uri ng loan. Karaniwan ang 20% dahil kadalasan nitong naiiwasan ang private mortgage insurance (PMI), ngunit maraming loan ang tumatanggap ng mas mababa.',
            ],
            [
                'question' => 'Kasama ba ang PMI?',
                'answer' => 'Hindi. Kung mas mababa sa 20% ang down payment mo, maaaring magdagdag ng PMI ang nagpapautang. Idagdag ang taunang gastos nito sa field ng insurance ng bahay para maisama ito.',
            ],
            [
                'question' => 'Gumagana ba ito para sa adjustable-rate mortgage?',
                'answer' => 'Ipinapalagay nito ang nakapirming rate sa buong termino. Para sa adjustable-rate mortgage, ipinapakita lang nito ang bayad para sa kasalukuyang rate.',
            ],
        ],
        'fields' => [
            'price' => 'Presyo ng bahay',
            'down_payment' => 'Paunang bayad (down payment)',
            'rate' => 'Taunang interest rate',
            'term_years' => 'Termino ng loan (taon)',
            'property_tax' => 'Buwis sa ari-arian kada taon',
            'insurance' => 'Insurance ng bahay kada taon',
            'hoa' => 'HOA dues kada buwan',
        ],
        'labels' => [
            'down_payment_too_high' => 'Ang down payment ay hindi maaaring lumampas sa 100%',
            'term_required' => 'Maglagay ng termino ng loan na hindi bababa sa 1 taon',
            'monthly_payment' => 'Buwanang bayad',
            'principal_interest' => 'Principal at interest',
            'of_payment' => ':percent ng bayad',
            'loan_amount' => 'Halaga ng loan',
            'down_payment_amount' => ':amount na down payment',
            'total_interest' => 'Kabuuang interest',
            'over_term' => 'Sa loob ng :count buwanang bayad',
            'property_tax' => 'Buwis sa ari-arian',
            'insurance' => 'Insurance ng bahay',
            'hoa' => 'HOA dues',
            'taxes_fees' => 'Buwis, insurance at HOA',
            'note' => 'Ipinapalagay nito ang nakapirming interest rate. Hindi kasama ang PMI at closing costs.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calculator ng Compound Interest',
        'title' => 'Calculator ng Compound Interest - Paglago ng Ipon at Investment',
        'description' => 'Tingnan kung paano lumalago ang panimulang halaga at buwanang kontribusyon sa compound interest, na kino-compound taun-taon, kada quarter, buwan-buwan o araw-araw.',
        'faq' => [
            [
                'question' => 'Ano ang compound interest?',
                'answer' => 'Interest na idinaragdag sa iyong balanse at kumikita rin mismo ng interest. Sa paglipas ng panahon, mas mabilis lumago ang interest sa interest kaysa sa mga deposito.',
            ],
            [
                'question' => 'Ano ang binabago ng compounding frequency?',
                'answer' => 'Kung gaano kadalas idinaragdag ang interest. Kapag mas madalas itong idagdag, mas malaki ang kita mo sa parehong rate: ang 7% na kino-compound buwan-buwan ay katumbas ng epektibong 7.23% kada taon.',
            ],
            [
                'question' => 'Kailan idinaragdag ang mga kontribusyon?',
                'answer' => 'Sa katapusan ng bawat buwan. Kumikita ng interest ang bawat kontribusyon sa natitirang mga buwan.',
            ],
            [
                'question' => 'Kasama ba ang buwis o inflation?',
                'answer' => 'Hindi. Ang resulta ay ang balanse bago ang buwis, bayarin at inflation.',
            ],
        ],
        'fields' => [
            'principal' => 'Panimulang halaga',
            'contribution' => 'Buwanang kontribusyon',
            'rate' => 'Taunang interest rate',
            'years' => 'Taon',
        ],
        'labels' => [
            'years_too_long' => 'Maglagay ng hindi hihigit sa 100 taon',
            'final_balance' => 'Pinal na balanse',
            'interest_earned' => 'Kinitang interest',
            'of_balance' => 'Ang :percent ng pinal na balanse',
            'total_contributions' => 'Kabuuang kontribusyon',
            'effective_rate' => 'Epektibong taunang rate',
            'effective_rate_hint' => 'Rate na kasama ang compounding',
            'principal' => 'Panimulang halaga',
            'contributions' => 'Buwanang kontribusyon',
            'interest' => 'Interes',
            'note' => 'Idinaragdag ang mga kontribusyon sa katapusan ng bawat buwan. Hindi kasama ang buwis, bayarin at implasyon.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Savings Goal Calculator',
        'title' => 'Savings Goal Calculator - Magkano ang Dapat Ipon Bawat Buwan',
        'description' => 'Alamin kung magkano ang dapat mong ipunin kada buwan para maabot ang savings goal bago ang deadline, kasama ang naipon mo na at ang interes nito.',
        'faq' => [
            [
                'question' => 'Paano kinukuwenta ang buwanang deposito?',
                'answer' => 'Lumalaki ang kasalukuyan mong ipon dahil sa interes hanggang sa deadline. Hinahanap ng calculator ang pantay na buwanang deposito na sasapat sa natitirang bahagi ng goal, kasama ang interes na kikitain ng mga deposito.',
            ],
            [
                'question' => 'Paano kung walang interes?',
                'answer' => 'Ilagay ang 0%. Ang buwanang deposito ay ang halagang kailangan pa na hinati sa bilang ng buwan.',
            ],
            [
                'question' => 'Bakit 0 ang buwanang deposito?',
                'answer' => 'Naaabot na ng kasalukuyan mong ipon ang goal nang mag-isa dahil sa kinikita nitong interes, kaya hindi na kailangan ng mga deposito.',
            ],
        ],
        'fields' => [
            'goal' => 'Savings goal',
            'current' => 'Kasalukuyang ipon',
            'rate' => 'Taunang interest rate',
            'years' => 'Taon para maabot ang goal',
        ],
        'labels' => [
            'years_required' => 'Maglagay ng hindi bababa sa 1 taon',
            'years_too_long' => 'Maglagay ng hindi hihigit sa 100 taon',
            'monthly_deposit' => 'Buwanang deposito',
            'for_months' => 'Para sa :count buwan',
            'total_deposits' => 'Kabuuang deposito',
            'interest_earned' => 'Kinitang interes',
            'final_balance' => 'Pinal na balanse',
            'reached_without_deposits' => 'Naaabot na ng kasalukuyan mong ipon ang goal nang mag-isa',
            'current' => 'Kasalukuyang ipon',
            'deposits' => 'Buwanang deposito',
            'interest' => 'Interes',
            'note' => 'Buwan-buwan ang compounding ng interes at ginagawa ang mga deposito sa katapusan ng bawat buwan.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI Calculator',
        'title' => 'ROI Calculator - Return on Investment at Annualized ROI',
        'description' => 'Kalkulahin ang return on investment, ang tubo o lugi, at ang annualized ROI mula sa halagang inilagak, halagang naibalik at tagal ng paghawak.',
        'faq' => [
            [
                'question' => 'Paano kinukuwenta ang ROI?',
                'answer' => 'ROI = (halagang naibalik − halagang inilagak) ÷ halagang inilagak. Ang investment na 10,000 na nagbalik ng 15,000 ay may ROI na 50%.',
            ],
            [
                'question' => 'Ano ang annualized ROI?',
                'answer' => 'Ang taunang growth rate na magbibigay ng parehong resulta, tinatawag ding CAGR: (naibalik ÷ inilagak)^(1 ÷ taon) − 1. Magagamit ito para maikumpara ang mga investment na magkakaiba ang tagal ng paghawak.',
            ],
            [
                'question' => 'Maaari bang negatibo ang ROI?',
                'answer' => 'Oo. Kung mas kaunti ang nabawi mo kaysa sa inilagay mo, negatibo ang ROI at ipinapakita nito ang porsiyentong nawala sa iyo.',
            ],
        ],
        'fields' => [
            'invested' => 'Halagang inilagak',
            'returned' => 'Halagang nabalik',
            'years' => 'Taon na hawak',
        ],
        'labels' => [
            'invested_required' => 'Ilagay ang halagang inilagak',
            'roi' => 'ROI',
            'gain' => 'Kita',
            'annualized_roi' => 'Annualized ROI',
            'annualized_hint' => 'Ilagay ang taon na hawak para makita ito',
            'multiple' => 'Money multiple',
            'returned' => 'Halagang nabalik',
            'invested' => 'Halagang inilagak',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtual Piano',
        'title' => 'Virtual Piano - Tumugtog ng Piano Online gamit ang Iyong Keyboard',
        'description' => 'Tumugtog ng piano sa iyong browser gamit ang mouse, touch, keyboard ng computer o MIDI keyboard, at makita ang pangalan ng bawat nota at chord na tinutugtog mo.',
        'faq' => [
            [
                'question' => 'Aling mga key ng computer ang tumutugtog ng piano?',
                'answer' => 'Ang A, S, D, F, G, H, J, K, L at ; ay tumutugtog ng mga puting key, at ang W, E, T, Y, U, O at P naman ay mga itim na key. Ang Z at X ay naglilipat ng isang octave pababa at pataas.',
            ],
            [
                'question' => 'Bakit hindi tumutunog ang ilang chord mula sa keyboard ng computer ko?',
                'answer' => 'Maraming keyboard ng computer ang hindi kayang tumanggap ng ilang kombinasyon ng tatlo o higit pang key nang sabay-sabay. Walang ganitong limitasyon ang touch o ang MIDI keyboard.',
            ],
            [
                'question' => 'Maaari ba akong magkonekta ng totoong digital piano?',
                'answer' => 'Oo, kung may USB o Bluetooth MIDI ito at sinusuportahan ng browser mo ang Web MIDI, tulad ng Chrome, Edge at Firefox. Nakatago ang button ng pagkonekta kapag hindi ito sinusuportahan ng browser.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard ng piano',
            'playing' => 'Tinutugtog mo ang',
            'octave' => 'Magsisimula ang mga key ng computer sa',
            'octave_down' => 'Isang octave pababa',
            'octave_up' => 'Isang octave pataas',
            'connect_midi' => 'Ikonekta ang MIDI keyboard',
            'midi_connected' => 'Nakakonekta: :name',
            'midi_none' => 'Walang nakitang MIDI keyboard. Isaksak ang isa at kusa itong kokonekta.',
            'midi_denied' => 'Hinarang ng browser ang access sa MIDI. Payagan ito sa mga setting ng site at subukang muli.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Piano Chord Finder',
        'title' => 'Piano Chord Finder - Mga Chord, Nota at Inversion',
        'description' => 'Alamin kung aling mga key ng piano ang bumubuo sa anumang chord. Pumili ng root, uri ng chord at inversion para makuha ang mga nota, ang simbolo ng chord at ang tunog.',
        'faq' => [
            [
                'question' => 'Ano ang inversion?',
                'answer' => 'Ito ang parehong chord na may ibang nota sa ibaba. Ang C major ay C–E–G sa root position, E–G–C sa first inversion at G–C–E sa second inversion.',
            ],
            [
                'question' => 'Ano ang ibig sabihin ng slash sa C/E?',
                'answer' => 'Ang letra pagkatapos ng slash ang pinakamababang nota. Ang C/E ay C major chord na may E sa ibaba, na siyang first inversion nito.',
            ],
            [
                'question' => 'Bakit D♭ ang tawag sa isang itim na key sa isang chord at C♯ naman sa iba?',
                'answer' => 'Iisang key lang ito. Nakadepende ang pangalan sa chord, dahil bawat nota ng chord ay may sarili nitong letra. Pinipili ng finder ang pangalan ng root na may pinakakaunting sharp at flat.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard ng piano',
            'inversion_missing' => 'Walang 3rd inversion ang chord na ito rito, kaya ipinapakita ang 2nd inversion.',
            'play_chord' => 'Tugtugin ang chord',
            'play_notes' => 'Isang nota bawat beses',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Piano Scale Finder',
        'title' => 'Piano Scale Finder - Mga Scale, Nota at Fingering',
        'description' => 'Tingnan ang mga key, nota at numero ng daliri ng mga major, minor, pentatonic, blues at modal na scale sa piano, at pakinggan ang bawat isa.',
        'faq' => [
            [
                'question' => 'Ano ang ibig sabihin ng mga numero ng daliri?',
                'answer' => 'Sa magkabilang kamay, nagsisimula ang bilang sa hinlalaki: 1 ang hinlalaki, 2 ang hintuturo, 3 ang hinlalato, 4 ang palasingsingan at 5 ang hinliliit.',
            ],
            [
                'question' => 'Ito lang ba ang tamang fingering?',
                'answer' => 'Hindi. Isa itong malawakang itinuturong fingering para sa isang octave pataas; tugtugin ito nang pabaligtad para pababa. May pagkakaiba ang mga guro at libro sa ilang scale, at binabago ng mas mahahabang takbo ang daliri sa pinakamataas na nota.',
            ],
            [
                'question' => 'Ano ang pagkakaiba ng mga minor na scale?',
                'answer' => 'Ginagamit ng natural minor ang mga nota ng key signature nito. Itinataas ng harmonic minor ang ika-7 nota. Itinataas ng melodic minor ang ika-6 at ika-7; tradisyonal itong tinutugtog nang ganoon pataas at bilang natural minor pababa. Dito, pareho ang pagtugtog nito sa dalawang direksyon.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard ng piano',
            'notes' => 'Mga nota',
            'degrees' => 'Mga degree',
            'finger_numbers' => 'Ang 1 ay ang hinlalaki at ang 5 ay ang hinliliit.',
            'no_fingering' => 'Ipinapakita ang daliri (fingering) para sa major, natural minor at harmonic minor na mga eskala.',
            'play_scale' => 'I-play ang eskala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Piano Note Trainer',
        'title' => 'Piano Note Trainer - Magsanay Magbasa ng Sheet Music',
        'description' => 'Matutong magbasa ng mga nota ng piano. Tingnan ang nota sa treble o bass staff, pindutin ang key nito, at subaybayan ang iyong katumpakan at streak.',
        'faq' => [
            [
                'question' => 'Paano binibilang ang iskor?',
                'answer' => 'Ang unang subok mo lang sa bawat nota ang binibilang. Ang paggamit ng hint ay itinuturing na mali, at ang pag-skip ng nota ay hindi nagbabago sa iskor.',
            ],
            [
                'question' => 'Mahalaga ba ang octave?',
                'answer' => 'Oo. Bawat puwesto sa staff ay isang eksaktong key, kaya ang tamang letra sa ibang octave ay mamarkahang mali. May label ang bawat C sa keyboard para madali mong mahanap ang daan.',
            ],
            [
                'question' => 'Puwede ba akong sumagot sa sarili kong piano?',
                'answer' => 'Oo, gamit ang digital piano na nakakonekta sa MIDI sa browser na sumusuporta nito, gaya ng Chrome, Edge o Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard ng piano',
            'staff' => 'Staff na may isang nota na babasahin',
            'prompt' => 'Aling key ang nota na ito?',
            'correct_answer' => 'Tama, ito ay :note',
            'wrong_answer' => 'Iyon ay :note. Subukan muli.',
            'score' => 'Unang subok',
            'accuracy' => 'Katumpakan',
            'streak' => 'Streak',
            'best_streak' => 'Pinakamahusay na streak',
            'hint' => 'Ipakita ang key',
            'skip' => 'I-skip',
            'reset' => 'Magsimulang muli',
            'connect_midi' => 'Ikonekta ang MIDI keyboard',
            'midi_connected' => 'Nakakonekta: :name',
            'midi_none' => 'Walang nakitang MIDI keyboard. Isaksak ang isa at kusa itong kokonekta.',
            'midi_denied' => 'Hinarang ng browser ang access sa MIDI. Payagan ito sa mga setting ng site at subukan muli.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronome',
        'title' => 'Online Metronome - Libreng BPM Click na may Tap Tempo',
        'description' => 'Panatilihin ang tamang tiyempo gamit ang online metronome mula 30 hanggang 250 BPM, na may may-diing unang beat, mga subdivision at tap tempo.',
        'faq' => [
            [
                'question' => 'Ano ang ibig sabihin ng BPM?',
                'answer' => 'Beats per minute. Sa 60 BPM ay may isang beat bawat segundo, at sa 120 BPM ay dalawa.',
            ],
            [
                'question' => 'Paano ko malalaman ang tempo ng isang kanta?',
                'answer' => 'Pindutin ang Tap sa bawat beat. Pagkatapos ng ilang tap, ipapakita ng metronome ang karaniwang tempo. Maghintay ng dalawang segundo para magsimulang muli.',
            ],
            [
                'question' => 'Sa anong tempo ako dapat magsanay?',
                'answer' => 'Magsimula sa bilis na wala kang pagkakamali, kahit mabagal ang pakiramdam. Dagdagan ito ng 2 hanggang 5 BPM kapag nata-tugtog mo nang malinis ang bahagi nang ilang beses nang sunod-sunod.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'Mas mabagal ng 1 BPM',
            'faster' => 'Mas mabilis ng 1 BPM',
            'start' => 'Simulan',
            'stop' => 'Itigil',
            'tap' => 'I-tap ang tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calculator ng Porsyento',
        'title' => 'Calculator ng Porsyento - Porsyento ng Numero, Pagtaas at Diskwento',
        'description' => 'Alamin ang porsyento ng isang numero, kung ilang porsyento ang isang numero ng isa pa, ang pagbabago sa porsyento, o ang presyo pagkatapos ng diskwento o pagtaas.',
        'faq' => [
            [
                'question' => 'Paano kalkulahin ang porsyento ng isang numero?',
                'answer' => 'I-multiply ang numero sa porsyento at hatiin sa 100. Ang 20% ng 150 ay 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Paano kalkulahin ang pagtaas sa porsyento?',
                'answer' => 'Ibawas ang luma sa bagong numero, hatiin sa luma, at i-multiply sa 100. Mula 80 hanggang 100 ay (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Bakit hindi bumabalik sa simula ang 20% na pagtaas na sinundan ng 20% na pagbaba?',
                'answer' => 'Magkaibang numero ang pinagkukunan ng bawat porsyento. Ang 100 dagdag 20% ay 120, at ang 20% ng 120 ay 24, kaya 96 ang kakahantungan mo.',
            ],
        ],
        'fields' => [
            'percent' => 'Porsyento',
            'number' => 'Numero',
            'part' => 'Bahagi',
            'whole' => 'Kabuuan',
            'from_value' => 'Lumang numero',
            'to_value' => 'Bagong numero',
        ],
        'labels' => [
            'result' => 'Resulta',
            'remaining' => 'Natira',
            'increase' => 'Pagtaas',
            'decrease' => 'Pagbaba',
            'difference' => 'Pagkakaiba',
            'added' => 'Idinagdag',
            'saved' => 'Ibinawas',
            'percent' => 'Porsyento',
            'number' => 'Numero',
            'part' => 'Bahagi',
            'whole' => 'Kabuuan',
            'from_value' => 'Lumang numero',
            'to_value' => 'Bagong numero',
            'formula' => 'Pormula',
            'whole_required' => 'Hindi maaaring 0 ang kabuuan',
            'from_required' => 'Hindi maaaring 0 ang lumang numero',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calculator ng Edad',
        'title' => 'Calculator ng Edad - Eksaktong Edad sa Taon, Buwan at Araw',
        'description' => 'Alamin ang eksaktong edad mo sa taon, buwan at araw mula sa petsa ng kapanganakan mo, kasama ang kabuuang araw na nabuhay ka at ang oras bago ang susunod mong kaarawan.',
        'faq' => [
            [
                'question' => 'Paano kinakalkula ang edad?',
                'answer' => 'Binibilang nito ang buong taon mula sa petsa ng kapanganakan, pagkatapos ang buong buwan, at ang natirang araw. Isinasaalang-alang ang mga leap year at ang magkakaibang haba ng mga buwan.',
            ],
            [
                'question' => 'Maaari ko bang malaman ang edad ko sa ibang petsa?',
                'answer' => 'Oo. Palitan ang pangalawang petsa ng anumang araw pagkatapos ng petsa ng kapanganakan, sa nakaraan man o sa hinaharap.',
            ],
            [
                'question' => 'Paano kung ipinanganak ako noong 29 Pebrero?',
                'answer' => 'Sa mga taong walang 29 Pebrero, ibinibilang ng calculator na ito ang kaarawan mo sa 28 Pebrero.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Petsa ng kapanganakan',
            'on_date' => 'Edad sa petsang ito',
        ],
        'labels' => [
            'age' => 'Edad',
            'next_birthday' => 'Oras bago ang susunod na kaarawan',
            'born_on' => 'Ipinanganak noong',
            'total_months' => 'Kabuuang buwan',
            'total_weeks' => 'Kabuuang linggo',
            'total_days' => 'Kabuuang araw',
            'total_hours' => 'Kabuuang oras',
            'next_age' => 'Edad sa susunod na kaarawan',
            'date_required' => 'Ilagay ang parehong petsa',
            'birth_after' => 'Dapat mas maaga ang petsa ng kapanganakan kaysa sa kabilang petsa',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI Calculator',
        'title' => 'BMI Calculator - Body Mass Index sa kg o lb',
        'description' => 'Kalkulahin ang iyong body mass index (BMI) mula sa taas at timbang, tingnan ang kategorya nito at alamin ang malusog na saklaw ng timbang para sa iyong taas.',
        'faq' => [
            [
                'question' => 'Paano kinakalkula ang BMI?',
                'answer' => 'Ang BMI ay ang timbang mo sa kilo na hinati sa parisukat ng taas mo sa metro. Sa 65 kg at 1.70 m, ito ay 65 ÷ (1.70 × 1.70) = 22.5.',
            ],
            [
                'question' => 'Aling mga kategorya ang dapat kong piliin?',
                'answer' => 'Ang mga kategorya ng WHO ang ginagamit sa buong mundo. Sa Asia-Pacific, nagsisimula ang overweight sa 23 at ang obesity sa 25, dahil lumilitaw ang mga panganib sa kalusugan sa mas mababang BMI sa maraming populasyon sa Asya.',
            ],
            [
                'question' => 'Tumpak ba ang BMI para sa lahat?',
                'answer' => 'Hindi. Hindi nito nakikilala ang kalamnan sa taba, kaya maaari itong maging nakaliligaw para sa mga atleta at matatanda. Hindi ito para sa pagbubuntis, at ang mga bata ay nangangailangan ng chart ayon sa edad at kasarian. Mas masusuri ng doktor ang iyong kalusugan.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Taas (cm)',
            'weight_kg' => 'Timbang (kg)',
            'height_ft' => 'Taas (talampakan)',
            'height_in' => 'Taas (pulgada)',
            'weight_lb' => 'Timbang (libra)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Malusog na saklaw ng timbang',
            'for_your_height' => 'para sa iyong taas',
            'underweight' => 'Kulang sa timbang',
            'healthy' => 'Malusog na timbang',
            'overweight' => 'Sobra sa timbang',
            'obese' => 'Obesity',
            'size_required' => 'Ilagay ang iyong taas at timbang',
            'height_unlikely' => 'Suriin ang taas. Dapat ito ay nasa pagitan ng 50 at 300 cm',
            'note' => 'Para sa mga nasa hustong gulang lamang. Ang BMI ay panukat sa screening, hindi diagnosis.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Image Cropper',
        'title' => 'I-crop ang Larawan Online - Libreng Photo Cropper',
        'description' => 'Mag-crop ng JPG, PNG o WebP na larawan sa pamamagitan ng pag-drag ng kahon, na may mga nakatakdang ratio tulad ng square, 16:9 at 4:5 o eksaktong sukat sa pixel. Tumatakbo sa iyong browser.',
        'faq' => [
            [
                'question' => 'Paano mag-crop sa eksaktong sukat?',
                'answer' => 'I-type ang lapad at taas sa pixel, pagkatapos ay i-drag ang kahon sa bahaging gusto mong panatilihin.',
            ],
            [
                'question' => 'Nababawasan ba ang kalidad kapag nag-crop?',
                'answer' => 'Hindi nire-resize ang bahaging pinapanatili mo. Nananatiling lossless ang PNG, habang ang JPG o WebP ay sine-save muli nang may mataas na kalidad.',
            ],
            [
                'question' => 'Ina-upload ba ang aking larawan?',
                'answer' => 'Hindi. Kino-crop ang larawan sa iyong browser at hindi ito umaalis sa iyong device.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Crop area: i-drag ito o gamitin ang mga arrow key para ilipat',
            'unsupported' => 'Hindi mabuksan ng iyong browser ang larawang ito. Subukan ang PNG, JPG, GIF o WebP na file',
            'original_size' => 'dati: :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Password Generator',
        'title' => 'Strong Password Generator - Random at Ligtas',
        'description' => 'Gumawa ng malalakas na random na password. Piliin ang haba at kung gagamit ng uppercase, lowercase, numero at simbolo. Ginagawa sa iyong browser.',
        'faq' => [
            [
                'question' => 'Gaano dapat kahaba ang password?',
                'answer' => 'Gumamit ng hindi bababa sa 12 character, at 16 o higit pa para sa mahahalagang account. Mas nakadaragdag ng lakas ang haba kaysa sa dagdag na simbolo.',
            ],
            [
                'question' => 'Ligtas bang gamitin ang mga password na ito?',
                'answer' => 'Oo. Galing ang mga ito sa cryptographic random generator ng iyong browser at hindi ipinapadala o sine-save. I-save ang gagamitin mo sa isang password manager.',
            ],
            [
                'question' => 'Ano ang mga look-alike na character?',
                'answer' => 'Mga character na madaling pagkamalian: I, l at 1, at O, o at 0. Huwag silang isama kung kailangang basahin o i-type ng tao ang password nang mano-mano.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Mag-on ng kahit isang uri ng character',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum Generator',
        'title' => 'Lorem Ipsum Generator - Placeholder na Teksto',
        'description' => 'Gumawa ng lorem ipsum na placeholder text ayon sa talata, pangungusap o salita, bilang plain text o may HTML paragraph tag.',
        'faq' => [
            [
                'question' => 'Ano ang lorem ipsum?',
                'answer' => 'Pinagulong na Latin na ginagamit para punan ang layout bago pa handa ang totoong teksto. Hango ito sa isang akda ni Cicero noong 45 BC.',
            ],
            [
                'question' => 'Bakit hindi gumamit ng totoong teksto?',
                'answer' => 'Napupunta ang atensyon sa kahulugan kapag nababasa ang teksto. Sa placeholder text, nahuhusgahan ng mga tao ang layout, font at espasyo.',
            ],
            [
                'question' => 'Makukuha ko ba ito bilang HTML?',
                'answer' => 'Oo. I-on ang opsyong HTML tags para balutin ang bawat talata ng mga <p> tag.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Text Diff Checker',
        'title' => 'Text Diff - Paghambingin ang Dalawang Teksto Online',
        'description' => 'Paghambingin ang dalawang teksto at tingnan ang mga idinagdag, inalis o binago, linya por linya at salita por salita. Nananatili ang iyong teksto sa iyong browser.',
        'faq' => [
            [
                'question' => 'Ano ang ibig sabihin ng mga kulay?',
                'answer' => 'Ang mga pulang linya ay nasa orihinal na teksto lang at ang mga berdeng linya ay nasa binagong teksto lang. Mas matingkad ang highlight ng mga salitang magkaiba sa loob ng linya.',
            ],
            [
                'question' => 'Maaari bang balewalain ang mga espasyo o malalaking titik?',
                'answer' => 'Oo. I-on ang Ignore spaces o Ignore case, at ituturing na pareho ang mga linyang sa ganoong paraan lang nagkakaiba.',
            ],
            [
                'question' => 'Ano ang makukuha ko sa Copy?',
                'answer' => 'Isang unified diff, ang format na ginagamit ng Git at mga patch tool, na may − para sa mga inalis na linya at + para sa mga idinagdag.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'I-paste dito ang unang bersyon',
            'placeholder_changed' => 'I-paste dito ang pangalawang bersyon',
            'empty' => 'Mag-paste ng dalawang bersyon ng teksto para makita ang mga pagkakaiba.',
            'identical' => 'Pareho ang mga teksto',
            'added' => 'Mga linyang idinagdag: :count',
            'removed' => 'Mga linyang inalis: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex Tester',
        'title' => 'Regex Tester - Subukan ang mga Regular Expression Online',
        'description' => 'Subukan ang isang regular expression sa iyong teksto. Makita ang bawat tugmang naka-highlight kasama ang posisyon at mga group nito, at i-preview ang kapalit.',
        'faq' => [
            [
                'question' => 'Anong regex syntax ang ginagamit nito?',
                'answer' => 'JavaScript, na pinapatakbo ng iyong browser. Karamihan sa mga pattern ay pareho ang gumagana sa PHP, Python at Java, pero may mga feature na magkakaiba, tulad ng lookbehind at named group.',
            ],
            [
                'question' => 'Paano gumamit ng mga group sa kapalit?',
                'answer' => 'Isulat ang $1 para sa unang group, $2 para sa pangalawa, $<name> para sa named group at $& para sa buong tugma.',
            ],
            [
                'question' => 'Bakit sinasabing masyadong matagal ang pattern ko?',
                'answer' => 'Ang mga nested repeat tulad ng (a+)+ ay maaaring magpasubok sa engine ng napakaraming kombinasyon. Humihinto ang test pagkalipas ng 2 segundo para hindi mag-freeze ang pahina.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'hal. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'I-paste ang tekstong hahanapan',
            'placeholder_replacement' => 'hal. $1',
            'hint_pattern' => 'Walang slash sa paligid nito. Itakda ang mga flag sa itaas.',
            'hint_replacement' => 'Opsyonal. Punan ito para makita ang teksto pagkatapos palitan.',
            'empty' => 'Maglagay ng pattern para makita ang mga tugma nito.',
            'match_count' => 'Mga tugma: :count',
            'replaced' => 'Pagkatapos palitan',
            'too_slow' => 'Masyadong matagal ang pattern na ito. Pasimplehin ito, halimbawa sa pag-alis ng mga nested repeat.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS & JavaScript Minifier',
        'title' => 'HTML, CSS & JS Minifier - Paliitin ang Code Online',
        'description' => 'Alisin ang mga komento at sobrang espasyo sa HTML, CSS o JavaScript para mas mabilis mag-load ang mga page. Pinoproseso ang code sa iyong browser.',
        'faq' => [
            [
                'question' => 'Binabago ba ng pag-minify ang paggana ng code ko?',
                'answer' => 'Hindi. Inaalis lang ng tool na ito ang mga komento at whitespace na binabalewala ng mga browser. Hindi nito pinapalitan ang pangalan ng mga variable o isinusulat muli ang code mo.',
            ],
            [
                'question' => 'Maibabalik ko ba sa nababasang code ang minified na code?',
                'answer' => 'Oo, gamitin ang Code Beautifier para maibalik ang mga line break at indentation. Permanente nang nawala ang mga komento, kaya itago ang orihinal mong file.',
            ],
            [
                'question' => 'Bakit mas malaki ang resulta ng JavaScript kaysa sa ibang minifier?',
                'answer' => 'Pinapaikli rin ng mga build tool tulad ng Terser ang mga pangalan ng variable at isinusulat muli ang mga expression. Mas malaki ang natitipid dito, pero maaari nitong masira ang code na umaasa sa mga pangalan.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'May syntax error ang JavaScript na ito',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML Formatter',
        'title' => 'YAML Formatter & Validator - Ayusin ang Indentation Online',
        'description' => 'I-format ang YAML nang may pare-parehong indentation, suriin ito para sa mga error at ayusin ang mga key. Mananatili ang mga komento, quote at numero ayon sa pagkakasulat mo.',
        'faq' => [
            [
                'question' => 'Pinapanatili ba ang mga komento ko?',
                'answer' => 'Oo. Nananatili ang mga komento sa tabi ng key o value na kinabibilangan nila. Aalisin ang mga blangkong linya.',
            ],
            [
                'question' => 'Binabago ba ng pag-format ang mga value ko?',
                'answer' => 'Hindi. Ang mga value tulad ng 1.10, yes at 0o14 ay isinusulat muli nang eksakto sa pagkaka-type, at mananatiling may quote ang may quote.',
            ],
            [
                'question' => 'Bakit hindi tumatanggap ng tab ang YAML?',
                'answer' => 'Spaces lang ang pinapayagan ng pamantayan ng YAML para sa indentation. Palitan ng mga space ang bawat tab, saka mag-format ulit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Di-wastong YAML',
            'comments_removed' => 'Hindi mapanatili ang mga komento sa file na ito',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron Expression Explainer',
        'title' => 'Cron Expression Explainer - Kahulugan at Susunod na Takbo',
        'description' => 'I-paste ang cron schedule para makita ang kahulugan ng bawat field at ang susunod na mga oras ng pagtakbo nito sa time zone mo.',
        'faq' => [
            [
                'question' => 'Ano ang ibig sabihin ng limang field?',
                'answer' => 'Mula kaliwa pakanan: minuto, oras, araw ng buwan, buwan at araw ng linggo. Ang asterisk ay nangangahulugang bawat value.',
            ],
            [
                'question' => 'Ano ang ibig sabihin ng */15?',
                'answer' => 'Bawat 15 yunit, simula sa pinakamababang value. Sa field ng minuto, ibig sabihin nito ay sa minutong 0, 15, 30 at 45 ng bawat oras.',
            ],
            [
                'question' => 'Bakit tumatakbo ang job ko sa mga araw na hindi ko inaasahan?',
                'answer' => 'Kapag itinakda mo ang parehong araw ng buwan at araw ng linggo, tatakbo ang cron kapag tumugma ang alinman sa dalawa, hindi lang kapag tumugma ang pareho.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuto',
            'hour' => 'Oras',
            'day' => 'Araw ng buwan',
            'month' => 'Buwan',
            'weekday' => 'Araw ng linggo',
            'every_minute' => 'bawat minuto',
            'every_hour' => 'bawat oras',
            'every_day' => 'araw-araw',
            'every_month' => 'bawat buwan',
            'every_weekday' => 'bawat araw ng linggo',
            'either_day' => 'Tatakbo kapag tumugma ang araw ng buwan o ang araw ng linggo.',
            'next_runs' => 'Mga susunod na takbo',
            'never' => 'Hindi kailanman tatakbo ang iskedyul na ito, dahil hindi umiiral ang petsa.',
            'five_fields' => 'Kailangan ng cron schedule ng 5 field: ":line"',
            'seconds_field' => 'Mukhang iskedyul ito na may seconds field. Alisin ang unang field at gumamit ng 5 field: ":line"',
            'invalid_field' => ':field: hindi wasto ang ":value"',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML Entity Encoder at Decoder',
        'title' => 'HTML Entity Encoder at Decoder - I-escape ang HTML Online',
        'description' => 'Gawing HTML entity ang mga karakter tulad ng <, > at & para lumabas ang mga ito bilang teksto, o ibalik ang mga entity sa karaniwang karakter.',
        'faq' => [
            [
                'question' => 'Kailan ko kailangang i-encode ang HTML?',
                'answer' => 'Kapag gusto mong ipakita ng page ang code o mga espesyal na karakter bilang teksto. Kung walang encoding, babasahin ng browser ang <b> bilang tag sa halip na ipakita ito.',
            ],
            [
                'question' => 'Anong mga karakter ang laging ine-encode?',
                'answer' => 'Ang limang may kahulugan sa HTML: &, <, >, " at \'. I-on ang opsyon para ma-encode rin ang mga accent, simbolo at emoji.',
            ],
            [
                'question' => 'Ligtas na ba ang user input kapag na-encode?',
                'answer' => 'Ligtas ito para sa teksto sa pagitan ng mga tag at sa mga attribute na may panipi. Hindi ito sapat sa loob ng mga script, style o link, kaya gamitin doon ang sariling escaping ng framework mo.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Alisin ang mga Duplicate na Linya',
        'title' => 'Alisin ang mga Duplicate na Linya Online - Linisin ang Listahan',
        'description' => 'Burahin ang mga paulit-ulit na linya sa listahan at panatilihin ang una sa bawat isa, ayon sa orihinal na pagkakasunod-sunod. Kapaki-pakinabang para sa mga email, keyword at log.',
        'faq' => [
            [
                'question' => 'Aling kopya ng linya ang pinapanatili?',
                'answer' => 'Ang una. Mananatili sa parehong pagkakasunod-sunod ang natitirang mga linya.',
            ],
            [
                'question' => 'Bakit pinanatili ang dalawang linyang magkamukha?',
                'answer' => 'Maaaring magkaiba sila sa malalaking titik o sa mga espasyo. I-on ang Ignore case at Trim lines para ituring silang pareho.',
            ],
            [
                'question' => 'May limitasyon ba sa laki?',
                'answer' => 'Walang takdang limitasyon. Gumagana sa karamihan ng computer ang mga listahang may daan-daang libong linya, dahil lahat ay tumatakbo sa browser mo.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Ayusin ang mga Linya',
        'title' => 'Ayusin ang mga Linya ayon sa Alpabeto Online - A hanggang Z, Haba, Random',
        'description' => 'Ilagay sa alpabetikong ayos ang listahan, baligtarin ito, ayusin ayon sa haba ng linya o i-shuffle nang random.',
        'faq' => [
            [
                'question' => 'Paano inaayos ang mga numero?',
                'answer' => 'Kapag naka-on ang Sort numbers by value, mauuna ang "item 2" bago ang "item 10". I-off ito para ihambing digit por digit.',
            ],
            [
                'question' => 'Paano inaayos ang mga letrang may accent?',
                'answer' => 'Ayon sa alpabeto ng wikang gamit mo sa site na ito, kaya ang mga letrang tulad ng é o ñ ay napupunta kung saan inaasahan ng isang katutubong mambabasa.',
            ],
            [
                'question' => 'Maaari ko bang i-shuffle ang listahan nang higit sa isang beses?',
                'answer' => 'Oo. Pumili ng ibang ayos at i-Shuffle muli, o i-edit ang teksto, para makakuha ng bagong random na ayos.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Fancy Text Generator',
        'title' => 'Fancy Text Generator - Kopyahin at I-paste na mga Font',
        'description' => 'Gawing bold, italic, script, gothic at iba pang istilo ang payak na teksto para kopyahin sa mga bio, post at chat sa social media.',
        'faq' => [
            [
                'question' => 'Totoong mga font ba ang mga ito?',
                'answer' => 'Hindi. Mga espesyal na Unicode character ang mga ito na mukhang may istilong letra, kaya nananatili ang itsura nila saanman i-paste.',
            ],
            [
                'question' => 'Bakit may nakikita akong mga walang lamang kahon?',
                'answer' => 'Walang font ang device o app na may mga karakter na iyon. Subukan ang ibang istilo, dahil ang bold at italic ang gumagana sa pinakamaraming lugar.',
            ],
            [
                'question' => 'May mga disbentaha ba?',
                'answer' => 'Maaaring laktawan ng mga screen reader ang mga letrang ito o basahin nang isa-isa, at hindi laging nahahanap ang mga ito sa paghahanap. Gamitin ang mga ito para sa palamuti, hindi para sa mahahalagang impormasyon.',
            ],
        ],
        'labels' => [
            'bold' => 'Bold',
            'italic' => 'Italic',
            'bold_italic' => 'Bold italic',
            'sans_bold' => 'Modernong bold',
            'sans_italic' => 'Modernong italic',
            'script' => 'Script',
            'bold_script' => 'Bold script',
            'gothic' => 'Gothic',
            'double_struck' => 'Double-struck',
            'monospace' => 'Typewriter',
            'circled' => 'Mga bilog',
            'squared' => 'Mga parisukat',
            'wide' => 'Malapad',
            'strikethrough' => 'Strikethrough',
            'underline' => 'Underline',
            'upside_down' => 'Baligtad',
            'copy' => 'Kopyahin',
            'copied' => 'Nakopya!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon Generator',
        'title' => 'Favicon Generator - Gumawa ng favicon.ico at App Icon mula sa Larawan',
        'description' => 'Gawing favicon.ico ang logo o larawan, kasama ang bawat laki ng icon na kailangan ng website, at ang HTML para idagdag ang mga ito.',
        'faq' => [
            [
                'question' => 'Ano ang laman ng download?',
                'answer' => 'Isang ZIP na may favicon.ico (16, 32 at 48 pixel), mga PNG icon mula 16 hanggang 512 pixel, isang Apple touch icon, isang web manifest at ang HTML code.',
            ],
            [
                'question' => 'Anong larawan ang dapat kong gamitin sa simula?',
                'answer' => 'Isang parisukat na larawan na hindi bababa sa 512 × 512 pixel at may simpleng hugis. Nawawala ang maliliit na detalye at mahahabang teksto sa 16 pixel.',
            ],
            [
                'question' => 'Bakit luma pa rin ang lumalabas na favicon ko?',
                'answer' => 'Matagal itinatago ng mga browser ang mga favicon. Buksan ang page sa private window o i-clear ang cache para makita ang bago.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hindi mabasa ang file na ito bilang larawan',
            'small_image' => ':size pixel lang ang larawang ito. Maaaring malabo ang mas malalaking icon, kaya gumamit ng hindi bababa sa 512 × 512 kung maaari.',
            'html_heading' => 'Idagdag ito sa loob ng <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Wheel Spinner',
        'title' => 'Wheel Spinner - Paikutin ang Gulong para Pumili ng Random na Pangalan',
        'description' => 'Magdagdag ng mga pangalan o pagpipilian, paikutin ang gulong at hayaang pumili ito ng isa nang random. Para sa giveaway, klase, laro at mga desisyon.',
        'faq' => [
            [
                'question' => 'Patas ba ang gulong?',
                'answer' => 'Oo. Pareho ang tsansa ng bawat entry sa bawat ikot. Ang panalo ay pinipili ng secure na random generator ng iyong browser bago pa umikot ang gulong.',
            ],
            [
                'question' => 'Puwede ko bang bigyan ng mas malaking tsansa ang isang entry?',
                'answer' => 'Oo. Idagdag ito sa higit sa isang linya, at magkakaroon ng sariling hiwa ang bawat linya.',
            ],
            [
                'question' => 'Paano ako pipili ng ilang magkakaibang mananalo?',
                'answer' => 'I-on ang Alisin ang nanalo pagkatapos ng bawat ikot, para walang makapanalo nang dalawang beses.',
            ],
        ],
        'labels' => [
            'entry' => 'Opsyon :number',
            'entries' => 'Mga entry (isa bawat linya)',
            'spin' => 'Paikutin',
            'winner' => 'Ang nanalo ay si',
            'history' => 'Mga nakaraang resulta',
            'need_two' => 'Magdagdag ng kahit dalawang entry para makapag-ikot.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Time Zone Converter',
        'title' => 'Time Zone Converter - Ihambing ang Oras sa Buong Mundo',
        'description' => 'I-convert ang petsa at oras sa ibang time zone at tingnan kung anong oras na sa mga pangunahing lungsod. Kasama ang daylight saving time.',
        'faq' => [
            [
                'question' => 'Isinasaalang-alang ba ang daylight saving time?',
                'answer' => 'Oo. Ginagamit ng converter ang mga patakarang umiiral sa bawat lungsod sa petsang pinili mo, hindi ang sa ngayon.',
            ],
            [
                'question' => 'Ano ang UTC?',
                'answer' => 'Ang Coordinated Universal Time, ang pamantayang pinagbabatayan ng lahat ng time zone. Ang UTC+7 ay 7 oras na mas maaga rito.',
            ],
            [
                'question' => 'Wala sa listahan ang lungsod ko. Ano ang dapat kong piliin?',
                'answer' => 'Pumili ng lungsod na nasa parehong time zone. Sa karamihan ng bansa, magandang pagpilian ang kabisera o ang pinakamalaking lungsod.',
            ],
        ],
        'fields' => [
            'date' => 'Petsa',
            'time' => 'Oras',
        ],
        'labels' => [
            'difference' => 'Pagkakaiba ng oras',
            'ahead' => 'Ang :city ay :hours na mas maaga',
            'behind' => 'Ang :city ay :hours na mas huli',
            'same_time' => 'Parehong oras',
            'skipped' => 'Umuusad pasulong ang mga orasan sa sandaling ito, kaya walang ganitong oras sa unang time zone. Ginamit ang susunod na wastong oras.',
            'date_required' => 'Maglagay ng petsa at oras',
        ],
    ],

    'vat-calculator' => [
        'name' => 'VAT Calculator',
        'title' => 'VAT Calculator - Magdagdag o Mag-alis ng VAT at GST',
        'description' => 'Magdagdag ng VAT sa presyo, o hanapin ang net na presyo at ang buwis sa presyong kasama na ito. Gumagana sa anumang rate, kasama ang GST at sales tax.',
        'faq' => [
            [
                'question' => 'Paano ako mag-aalis ng VAT sa presyo?',
                'answer' => 'Hatiin ang presyo sa 1 dagdag ang rate. Kung 20% ang VAT, 120 ÷ 1.20 = 100, kaya ang VAT ay 20.',
            ],
            [
                'question' => 'Bakit hindi ko na lang bawasan ng 20% ang kabuuan?',
                'answer' => 'Dahil ang VAT ay 20% ng net na presyo, hindi ng kabuuan. Ang 20% ng 120 ay 24, pero ang VAT na nasa loob nito ay 20 lang.',
            ],
            [
                'question' => 'Anong rate ang dapat kong gamitin?',
                'answer' => 'Depende ang mga rate sa bansa at sa produkto. Alamin ang kasalukuyang rate sa awtoridad sa buwis.',
            ],
        ],
        'fields' => [
            'price' => 'Presyo',
            'vat_rate' => 'Rate ng VAT',
        ],
        'labels' => [
            'net' => 'Presyo na walang VAT',
            'vat' => 'VAT',
            'gross' => 'Presyo na may VAT',
            'price_required' => 'Maglagay ng presyo',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnam Salary Calculator',
        'title' => 'Calculator ng Gross to Net na Sahod sa Vietnam 2027',
        'description' => 'I-convert ang sahod sa Vietnam mula gross patungong net o net patungong gross, kasama ang mga rate ng insurance para sa 2027, mga family deduction at personal income tax.',
        'faq' => [
            [
                'question' => 'Paano kinukwenta ang net na sahod sa Vietnam?',
                'answer' => 'Ang net na sahod ay ang gross na sahod bawas ang compulsory insurance (10.5%) at personal income tax. Ang buwis ay kinukuwenta sa natitira matapos ang insurance at mga family deduction.',
            ],
            [
                'question' => 'Ano ang mga family deduction?',
                'answer' => '15.5 milyong VND bawat buwan para sa sarili at 6.2 milyong VND para sa bawat nakarehistrong dependent.',
            ],
            [
                'question' => 'Ano ang insurance salary?',
                'answer' => 'Ang sahod na idinedeklara ng kumpanya mo para sa social insurance. Kung mas mababa ito kaysa sa gross na sahod mo, ilagay ito. Iwanang 0 para gamitin ang buong sahod.',
            ],
        ],
        'fields' => [
            'salary' => 'Buwanang sahod (VND)',
            'dependents' => 'Bilang ng mga dependent',
            'insurance_salary' => 'Insurance salary (VND, 0 = buong sahod)',
        ],
        'labels' => [
            'gross' => 'Gross na sahod',
            'net' => 'Net na sahod',
            'insurance' => 'Insurance',
            'social' => 'Social insurance',
            'health' => 'Health insurance',
            'unemployment' => 'Unemployment insurance',
            'income' => 'Kita bago ang buwis',
            'personal_deduction' => 'Personal na deduction',
            'dependents_deduction' => 'Deduction para sa dependent',
            'taxable' => 'Kitang papatawan ng buwis',
            'tax' => 'Personal income tax',
            'note' => 'Pagtataya ito para sa mga tax resident na may labor contract na 3 buwan o higit pa, gamit ang mga patakarang ipapatupad mula 1 Enero 2027. Hindi kasama ang mga allowance na walang buwis.',
            'salary_required' => 'Maglagay ng sahod',
            'salary_too_high' => 'Masyadong mataas ang sahod na ito para makalkula',
            'insurance_too_high' => 'Masyadong mataas ang insurance salary para sa sahod na ito',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Tip Calculator',
        'title' => 'Tip Calculator - Hatiin ang Bill kasama ang Tip',
        'description' => 'Alamin ang tip sa isang bill at kung magkano ang babayaran ng bawat tao kapag hinati ito.',
        'faq' => [
            [
                'question' => 'Magkano ang dapat kong i-tip?',
                'answer' => 'Depende ito sa bansa. Sa United States, karaniwan ang 15% hanggang 20% sa mga restaurant, habang sa maraming ibang bansa ay kasama na ang service o sapat na ang maliit na halaga.',
            ],
            [
                'question' => 'Dapat ba akong mag-tip batay sa halaga bago o pagkatapos ng buwis?',
                'answer' => 'Puwede ang alinman. Ang halaga bago ang buwis ang tradisyonal na pagpipilian at bahagyang mas mababa ang tip.',
            ],
            [
                'question' => 'Ano ang ginagawa ng rounding up?',
                'answer' => 'Itinataas ang bawat bahagi sa susunod na buong halaga, at idinadagdag sa tip ang sobra.',
            ],
        ],
        'fields' => [
            'bill' => 'Bill',
            'tip_percent' => 'Tip',
            'people' => 'Bilang ng tao',
        ],
        'labels' => [
            'per_person' => 'Babayaran ng bawat tao',
            'tip' => 'Tip',
            'bill' => 'Bill',
            'total' => 'Kabuuan kasama ang tip',
            'people' => 'Bilang ng tao',
            'tip_per_person' => 'Tip bawat tao',
            'bill_required' => 'Ilagay ang halaga ng bill',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA Calculator',
        'title' => 'GPA Calculator - Grade Point Average ayon sa Credits',
        'description' => 'Kalkulahin ang iyong grade point average mula sa letter grades sa 4.0 na scale, o ang weighted average ng mga numerong grado sa kahit anong scale.',
        'faq' => [
            [
                'question' => 'Paano kinakalkula ang GPA?',
                'answer' => 'I-multiply ang puntos ng bawat grado sa credits ng kurso, idagdag ang mga resulta at hatiin sa kabuuang credits.',
            ],
            [
                'question' => 'Ilang puntos ang halaga ng bawat letra?',
                'answer' => 'Ang A ay 4, B ay 3, C ay 2, D ay 1 at F ay 0. Ang plus ay nagdaragdag ng 0.3 at ang minus ay nagbabawas ng 0.3, pero ang A+ ay itinuturing ding 4.',
            ],
            [
                'question' => 'Magagamit ko ba ito para sa mga grado na sa 10, 20 o 100?',
                'answer' => 'Oo. Piliin ang numerong grado at ilagay ang bawat grado sa parehong scale. Ang resulta ay nasa scale ding iyon.',
            ],
        ],
        'labels' => [
            'course' => 'Kurso',
            'credits' => 'Credits',
            'grade' => 'Grado',
            'add' => 'Magdagdag ng kurso',
            'remove' => 'Alisin ang kurso',
            'gpa' => 'GPA',
            'average' => 'Average',
            'total_credits' => 'Kabuuang credits',
            'empty' => 'Pumili ng grado para sa kahit isang kurso.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online Timer',
        'title' => 'Online Timer, Stopwatch at Pomodoro - Libre na may Tunog',
        'description' => 'Isang countdown timer na may tunog, stopwatch na may lap times at Pomodoro timer para sa nakatutok na trabaho, lahat sa isang page.',
        'faq' => [
            [
                'question' => 'Patuloy bang tumatakbo ang timer sa ibang tab?',
                'answer' => 'Oo. Patuloy itong nagbibilang at tumutunog pa rin habang gumagamit ka ng ibang tab, at makikita ang natitirang oras sa pamagat ng tab. Huwag isara ang tab o hayaang mag-sleep ang computer.',
            ],
            [
                'question' => 'Bakit wala akong naririnig na tunog?',
                'answer' => 'Tiyaking naka-on ang Sound, hindi naka-mute ang tab at malakas ang volume. Sa telepono, patayin din ang silent mode.',
            ],
            [
                'question' => 'Ano ang Pomodoro technique?',
                'answer' => 'Magtatrabaho ka nang 25 minuto, saka magpapahinga nang 5. Pagkatapos ng apat na session, magpapahinga ka nang mas mahaba, 15 minuto.',
            ],
        ],
        'labels' => [
            'hours' => 'Oras',
            'minutes' => 'Minuto',
            'seconds' => 'Segundo',
            'minutes_short' => 'min',
            'start' => 'Simulan',
            'pause' => 'I-pause',
            'lap' => 'Lap',
            'skip' => 'Laktawan',
            'finished' => 'Tapos na ang oras!',
            'focus' => 'Focus',
            'short_break' => 'Maikling pahinga',
            'long_break' => 'Mahabang pahinga',
            'sessions' => 'Natapos na session',
            'lap_time' => 'Oras ng lap',
            'total_time' => 'Kabuuang oras',
        ],
    ],
];

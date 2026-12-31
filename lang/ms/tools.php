<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Pengesah Dalam Talian',
        'description' => 'Format, sahkan, minimumkan dan isih JSON. Ralat menunjukkan baris dan lajur yang tepat.',
        'faq' => [
            [
                'question' => 'Adakah JSON saya dihantar ke pelayan?',
                'answer' => 'Tidak. Pemformatan dan pengesahan dijalankan sepenuhnya dalam pelayar anda.',
            ],
            [
                'question' => 'Bolehkah saya memampatkan JSON juga?',
                'answer' => 'Ya. Tetapkan Mod kepada Minify untuk membuang semua ruang putih.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak sah',
            'location' => 'baris :line, lajur :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Dalam Talian - Teroka JSON sebagai Pepohon',
        'description' => 'Papar JSON sebagai pepohon yang boleh dilipat. Cari kunci dan nilai, dan salin laluan mana-mana nod.',
        'faq' => [
            [
                'question' => 'Adakah JSON saya dihantar ke pelayan?',
                'answer' => 'Tidak. JSON dihuraikan dan dipaparkan sebagai pepohon sepenuhnya dalam pelayar anda.',
            ],
            [
                'question' => 'Bagaimana saya mendapatkan laluan ke sesuatu nilai?',
                'answer' => 'Klik mana-mana baris dalam pepohon. Laluannya, seperti $.users[0].name, dipaparkan di bawah pepohon dengan butang untuk menyalinnya.',
            ],
            [
                'question' => 'Bolehkah ia membuka fail besar?',
                'answer' => 'Ya. Pada mulanya hanya peringkat pertama dipaparkan, dan peringkat yang lebih dalam dipaparkan apabila anda membukanya, supaya dokumen besar kekal pantas.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak sah',
            'location' => 'baris :line, lajur :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier Dalam Talian',
        'description' => 'Cetak XML dengan kemas dan sahkan, dengan pilihan lekukan anda sendiri.',
        'faq' => [
            [
                'question' => 'Adakah ia mengesahkan XML saya?',
                'answer' => 'Ya. Penghurai XML pelayar anda menyemak dokumen dan melaporkan ralat pertama.',
            ],
            [
                'question' => 'Adakah ulasan dan CDATA dikekalkan?',
                'answer' => 'Ya. Ulasan, bahagian CDATA dan arahan pemprosesan dikekalkan seperti asalnya.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML tidak sah',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier Dalam Talian',
        'description' => 'Format pertanyaan SQL untuk MySQL, PostgreSQL, SQLite, SQL Server dan Oracle.',
        'faq' => [
            [
                'question' => 'Dialek SQL manakah yang disokong?',
                'answer' => 'SQL standard, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) dan Oracle PL/SQL.',
            ],
            [
                'question' => 'Adakah ia menjalankan pertanyaan saya?',
                'answer' => 'Tidak. Pertanyaan hanya diformat semula dalam pelayar anda dan tidak pernah dilaksanakan.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tidak dapat memformat SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Dalam Talian',
        'description' => 'Kemaskan kod HTML, CSS dan JavaScript yang dimampatkan atau bersepah.',
        'faq' => [
            [
                'question' => 'Bolehkah ia menyahmampatkan kod?',
                'answer' => 'Ya. Tampal kod yang dimampatkan dan ia akan diindentasi semula kepada baris yang mudah dibaca.',
            ],
            [
                'question' => 'Adakah ia mengubah cara kod saya berfungsi?',
                'answer' => 'Tidak. Hanya ruang kosong dan pemisah baris yang berubah.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Penukar JSON, YAML, XML & CSV',
        'title' => 'Tukar JSON kepada YAML, XML, CSV atau TOML Dalam Talian',
        'description' => 'Tukar data antara JSON, YAML, XML, CSV dan TOML dalam sebarang arah.',
        'faq' => [
            [
                'question' => 'Bagaimanakah objek bersarang ditulis ke dalam CSV?',
                'answer' => 'Setiap baris mesti berupa objek. Nilai bersarang ditulis sebagai teks JSON dalam sel masing-masing.',
            ],
            [
                'question' => 'Bagaimanakah XML dipetakan kepada JSON?',
                'answer' => 'Atribut menjadi kunci yang bermula dengan @, elemen berulang menjadi tatasusunan, dan teks campuran dimasukkan ke dalam #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Input tidak sah',
            'xml_unsupported' => 'Input XML memerlukan pelayar yang menyokong DOMParser.',
            'csv_needs_rows' => 'Output CSV memerlukan senarai objek, contohnya [{"id": 1}].',
            'row' => 'baris :row',
            'toml_needs_table' => 'Output TOML memerlukan objek JSON pada peringkat teratas, contohnya {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown kepada HTML',
        'title' => 'Penukar Markdown kepada HTML dengan Pratonton Langsung',
        'description' => 'Tukar Markdown gaya GitHub kepada HTML dan pratonton hasilnya.',
        'faq' => [
            [
                'question' => 'Varian Markdown yang manakah digunakan?',
                'answer' => 'Markdown gaya GitHub, termasuk jadual, senarai tugasan dan blok kod berpagar.',
            ],
            [
                'question' => 'Adakah pratonton selamat?',
                'answer' => 'Ya. Pratonton dipaparkan dalam sandbox yang tidak membenarkan skrip dijalankan.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML kepada Markdown',
        'title' => 'Penukar HTML kepada Markdown Dalam Talian',
        'description' => 'Tukar HTML kepada Markdown CommonMark atau Markdown gaya GitHub yang kemas dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Apakah perbezaan antara CommonMark dan GFM?',
                'answer' => 'CommonMark ialah standard Markdown yang ketat. GitHub Flavored Markdown dibina di atasnya dengan jadual, coretan dan senarai tugasan. Dalam mod CommonMark, jadual dan coretan dikekalkan sebagai HTML, yang dibenarkan oleh CommonMark.',
            ],
            [
                'question' => 'Adakah skrip dan gaya ditukar?',
                'answer' => 'Tidak. Elemen skrip, gaya dan borang dibuang kerana Markdown tidak mempunyai padanannya.',
            ],
            [
                'question' => 'Bolehkah saya menukar Markdown kembali kepada HTML?',
                'answer' => 'Boleh. Gunakan penukar Markdown kepada HTML, yang juga menunjukkan pratonton langsung.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Penukar Cap Masa Unix',
        'title' => 'Penukar Cap Masa Unix kepada Tarikh',
        'description' => 'Tukar cap masa Unix kepada tarikh dan tarikh kepada cap masa, dalam UTC dan zon masa anda.',
        'faq' => [
            [
                'question' => 'Saat atau milisaat?',
                'answer' => 'Kedua-duanya. Nombor dengan 12 digit atau lebih dibaca sebagai milisaat.',
            ],
            [
                'question' => 'Format tarikh yang manakah boleh saya masukkan?',
                'answer' => 'ISO 8601 seperti 2026-01-31T09:00:00Z, dan kebanyakan format tarikh lazim.',
            ],
        ],
        'labels' => [
            'invalid' => 'Masukkan cap masa Unix atau tarikh.',
            'unix_seconds' => 'Saat Unix',
            'unix_milliseconds' => 'Unix milliseconds',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Tempatan (:zone)',
            'relative' => 'Relatif',
        ],
    ],

    'color-converter' => [
        'name' => 'Penukar Warna',
        'title' => 'Penukar Warna: HEX, RGB, HSL & OKLCH',
        'description' => 'Tukar warna antara HEX, RGB, HSL dan OKLCH, dengan ketelusan.',
        'faq' => [
            [
                'question' => 'Format input apa yang boleh digunakan?',
                'answer' => 'HEX (#rgb, #rrggbb, dengan alfa), rgb(), hsl() dan oklch() dalam sintaks moden atau sintaks koma.',
            ],
            [
                'question' => 'Apa itu OKLCH?',
                'answer' => 'Ruang warna yang menjadikan perubahan yang sama kelihatan sama berbeza di mata. Ia disokong oleh semua pelayar moden.',
            ],
        ],
        'labels' => [
            'invalid' => 'Warna tidak dikenali. Gunakan HEX, rgb(), hsl() atau oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Penukar Huruf',
        'title' => 'Penukar Huruf: camelCase, snake_case, kebab-case',
        'description' => 'Tukar teks kepada camelCase, PascalCase, snake_case, kebab-case, Title Case dan lain-lain.',
        'faq' => [
            [
                'question' => 'Bolehkah saya menukar banyak baris sekaligus?',
                'answer' => 'Boleh. Setiap baris ditukar secara berasingan.',
            ],
            [
                'question' => 'Adakah akronim dikendalikan?',
                'answer' => 'Ya. "getUserByID" dan "HTTPResponse" dipisahkan kepada perkataan yang betul.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 Encode & Decode',
        'title' => 'Penyahkod & Penyandi Base64 Dalam Talian',
        'description' => 'Enkodkan teks kepada Base64 atau nyahkodkan Base64 kepada teks, dengan sokongan UTF-8 sepenuhnya.',
        'faq' => [
            [
                'question' => 'Apa itu Base64 selamat-URL?',
                'answer' => 'Ia menggunakan - dan _ dan bukannya + dan /, serta membuang isian =, supaya sesuai digunakan dalam URL.',
            ],
            [
                'question' => 'Adakah ia menyokong emoji dan aksen?',
                'answer' => 'Ya. Teks ditukar kepada UTF-8 terlebih dahulu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 tidak sah, atau hasilnya bukan teks UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Encode & Decode',
        'title' => 'Penyahkod & Penyandi URL Dalam Talian',
        'description' => 'Enkod peratusan atau nyahkod URL dan nilai rentetan kueri.',
        'faq' => [
            [
                'question' => 'Komponen URL atau URL penuh?',
                'answer' => 'Komponen URL turut menyandikan aksara seperti / ? & =. URL penuh mengekalkannya supaya URL itu tetap berfungsi.',
            ],
            [
                'question' => 'Adakah + dinyahkod sebagai ruang?',
                'answer' => 'Ya, apabila menyahkod komponen URL, seperti dalam data borang HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Pengekodan peratusan tidak sah pada baris :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Decoder',
        'title' => 'Penyahkod JWT: Baca Tuntutan JSON Web Token',
        'description' => 'Nyahkod JSON Web Token untuk membaca pengepala, muatan dan tarikh luput.',
        'faq' => [
            [
                'question' => 'Adakah selamat untuk menampal token di sini?',
                'answer' => 'Token ini hanya dinyahkodkan dalam pelayar anda. Walau bagaimanapun, elakkan berkongsi token pengeluaran yang sedang aktif.',
            ],
            [
                'question' => 'Adakah ia mengesahkan tandatangan?',
                'answer' => 'Tidak. Pengesahan memerlukan kunci rahsia atau kunci awam, yang tidak sepatutnya meninggalkan pelayan anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT mempunyai tiga bahagian yang dipisahkan dengan titik.',
            'invalid_part' => 'Tidak dapat menyahkod :part.',
            'header' => 'Pengepala',
            'payload' => 'Muatan',
            'claims' => 'Maklumat masa',
            'issued_at' => 'Dikeluarkan pada',
            'not_before' => 'Tidak sah sebelum',
            'expires_at' => 'Tamat tempoh pada',
            'expired' => 'tamat tempoh',
            'not_expired' => 'masih sah',
            'signature_note' => 'Tandatangan tidak disahkan: pengesahan memerlukan kunci rahsia atau kunci awam.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Penjana UUID & ULID',
        'title' => 'Penjana UUID v4, UUID v7 & ULID',
        'description' => 'Jana nilai UUID v4 rawak, UUID v7 yang disusun mengikut masa dan ULID secara pukal.',
        'faq' => [
            [
                'question' => 'Versi manakah yang patut saya guna?',
                'answer' => 'UUID v7 dan ULID disusun mengikut masa penciptaan, sesuai untuk kunci pangkalan data. UUID v4 sepenuhnya rawak.',
            ],
            [
                'question' => 'Adakah ia cukup rawak?',
                'answer' => 'Ya. Ia menggunakan penjana nombor rawak selamat secara kriptografi dalam pelayar anda.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Penjana Hash',
        'title' => 'Penjana Hash MD5, SHA-1, SHA-256 & SHA-512',
        'description' => 'Jana hash MD5, SHA-1, SHA-256, SHA-384 dan SHA-512 bagi sebarang teks.',
        'faq' => [
            [
                'question' => 'Bolehkah saya mencincang kata laluan dengan alat ini?',
                'answer' => 'Jangan simpan kata laluan sebagai hash biasa. Gunakan bcrypt atau Argon2 pada pelayan anda.',
            ],
            [
                'question' => 'Adakah MD5 masih selamat?',
                'answer' => 'Hanya untuk semakan integriti. MD5 dan SHA-1 tidak selamat untuk tujuan keselamatan.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hash SHA memerlukan sambungan selamat (HTTPS). Buka halaman ini melalui HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Pengira Perkataan & Aksara',
        'title' => 'Pengira Perkataan & Pengira Aksara Dalam Talian',
        'description' => 'Kira perkataan, aksara, ayat, perenggan dan masa membaca dalam mana-mana bahasa.',
        'faq' => [
            [
                'question' => 'Adakah ia mengira perkataan Jepun atau Cina?',
                'answer' => 'Ya. Perkataan dikenal pasti menggunakan pemecah teks berasaskan bahasa dalam pelayar anda.',
            ],
            [
                'question' => 'Bagaimanakah masa membaca dikira?',
                'answer' => 'Pada 200 perkataan seminit, dibundarkan ke atas.',
            ],
        ],
        'labels' => [
            'words' => 'Perkataan',
            'characters' => 'Aksara',
            'characters_no_spaces' => 'Aksara tanpa ruang',
            'sentences' => 'Ayat',
            'paragraphs' => 'Perenggan',
            'lines' => 'Baris',
            'reading_time' => 'Masa membaca',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Pemapar XML',
        'title' => 'Pemapar XML Dalam Talian - Terokai XML sebagai Pokok',
        'description' => 'Lihat XML sebagai pokok yang boleh dilipat dengan atribut, carian dan laluan nod. Turut memformat dan mengesahkan.',
        'faq' => [
            [
                'question' => 'Adakah XML saya dihantar ke pelayan?',
                'answer' => 'Tidak. XML dihuraikan dan dipaparkan sebagai pokok dalam pelayar anda.',
            ],
            [
                'question' => 'Bagaimanakah atribut dipaparkan?',
                'answer' => 'Atribut dipaparkan sebagai kunci yang bermula dengan @, seperti @id. Teks yang bercampur dengan elemen anak dipaparkan sebagai #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML tidak sah',
        ],
    ],

    'html-viewer' => [
        'name' => 'Pemapar HTML',
        'title' => 'Pemapar HTML Dalam Talian - Pratonton & Kemaskan HTML',
        'description' => 'Tampal HTML untuk melihatnya dipaparkan dan dapatkan lekukan yang kemas. Skrip disekat, jadi pratonton adalah selamat.',
        'faq' => [
            [
                'question' => 'Adakah JavaScript dalam HTML saya dijalankan?',
                'answer' => 'Tidak. Pratonton ialah bingkai terpencil dengan skrip dimatikan, jadi kod yang ditampal tidak boleh dijalankan atau mencapai halaman ini.',
            ],
            [
                'question' => 'Adakah HTML saya dimuat naik?',
                'answer' => 'Tidak. Pemformatan dan pratonton kedua-duanya berlaku dalam pelayar anda.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Pengesah CSS',
        'title' => 'Pengesah CSS Dalam Talian - Semak CSS untuk Ralat',
        'description' => 'Cari sifat yang tidak diketahui, nilai yang tidak sah, pemilih yang salah dan kurungan kerinting yang tidak ditutup, dengan nombor baris.',
        'faq' => [
            [
                'question' => 'Bagaimanakah pengesah menentukan apa yang sah?',
                'answer' => 'Ia bertanya kepada enjin CSS pelayar anda. Sifat atau nilai yang tidak disokong oleh pelayar anda akan dilaporkan, jadi keputusan mengikut pelayar moden.',
            ],
            [
                'question' => 'Mengapa sifat berawalan vendor ditandakan?',
                'answer' => 'Awalan seperti -moz- hanya berfungsi dalam satu pelayar. Jika pelayar semasa anda tidak mengenalinya, ia disenaraikan supaya anda boleh semak sama ada ia masih diperlukan.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak dapat menyemak CSS.',
            'missing_colon' => 'Dijangka "sifat: nilai" tetapi ditemui ":text"',
            'empty_value' => '":property" tidak mempunyai nilai',
            'unknown_property' => 'Sifat tidak diketahui ":property"',
            'unknown_vendor_property' => 'Sifat berawalan vendor ":property" tidak disokong oleh pelayar ini',
            'invalid_value' => 'Nilai tidak sah untuk ":property": :value',
            'unknown_at_rule' => 'Peraturan at-rule tidak diketahui :name',
            'missing_selector' => 'Peraturan tidak mempunyai pemilihnya',
            'invalid_selector' => 'Pemilih tidak sah ":selector"',
            'unexpected_brace' => '"}" tidak dijangka tanpa blok terbuka',
            'unexpected_text' => 'Teks tidak dijangka ":text"',
            'unclosed_block' => 'Blok yang dibuka di sini tidak pernah ditutup',
            'valid' => 'Tiada ralat ditemui.',
            'summary' => ':rules peraturan dan :declarations deklarasi disemak.',
            'found' => 'Dijumpai :count masalah',
            'line' => 'Baris :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel ke Jadual HTML',
        'title' => 'Penukar Excel ke Jadual HTML Dalam Talian',
        'description' => 'Tampal sel daripada Excel atau Google Sheets, atau CSV, dan dapatkan jadual HTML yang kemas dengan pratonton langsung.',
        'faq' => [
            [
                'question' => 'Bolehkah saya muat naik fail .xlsx?',
                'answer' => 'Tidak secara langsung. Pilih sel dalam Excel, salin dan tampal di sini. Anda juga boleh membuka fail CSV.',
            ],
            [
                'question' => 'Adakah HTML dilarikan (escaped)?',
                'answer' => 'Ya. Aksara seperti < dan & dalam sel anda dilarikan, jadi jadual memaparkan tepat apa yang anda tampal.',
            ],
        ],
        'labels' => [
            'empty' => 'Tiada baris dijumpai',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Penukar Asas Nombor',
        'title' => 'Penukar Heksadesimal ke Perpuluhan, Perpuluhan ke Heksadesimal & Binari',
        'description' => 'Tukar nombor antara perpuluhan, heksadesimal, binari dan oktal. Mengendalikan nombor yang sangat besar dan negatif.',
        'faq' => [
            [
                'question' => 'Bagaimana ia tahu asas yang saya taip?',
                'answer' => 'Gunakan awalan: 0x untuk heksadesimal, 0b untuk binari, 0o untuk oktal. Tanpa awalan, digit sahaja bermaksud perpuluhan dan huruf A-F bermaksud heksadesimal. Anda juga boleh memilih asas dalam Daripada.',
            ],
            [
                'question' => 'Adakah terdapat had saiz?',
                'answer' => 'Tiada had praktikal. Nombor dikendalikan sebagai integer besar, jadi setiap digit dikekalkan.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor yang sah: :value',
            'decimal' => 'Perpuluhan',
            'hex' => 'Heksadesimal',
            'binary' => 'Binari',
            'octal' => 'Oktal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Penukar REM ke PX',
        'title' => 'Penukar REM ke PX & PX ke REM',
        'description' => 'Tukar rem ke px dan px ke rem dengan sebarang saiz fon asas. Berfungsi pada nilai tunggal dan keseluruhan blok CSS.',
        'faq' => [
            [
                'question' => 'Saiz fon asas yang manakah patut saya gunakan?',
                'answer' => 'Pelayar menggunakan 16px secara lalai, jadi 1rem = 16px. Tukarkannya jika laman anda menetapkan saiz fon yang berbeza pada elemen html.',
            ],
            [
                'question' => 'Bolehkah saya tampal CSS?',
                'answer' => 'Ya. Setiap nilai rem (atau nilai px, apabila menukar arah sebaliknya) dalam teks ditukar dan bahagian lain dikekalkan.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Saiz fon asas mesti lebih besar daripada 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Penjana Tona Warna',
        'title' => 'Penjana Tona, Tint & Shade Warna daripada HEX',
        'description' => 'Hasilkan tint, shade dan tone bagi mana-mana warna HEX, RGB atau HSL dalam langkah 10%. Klik sampel warna untuk menyalinnya.',
        'faq' => [
            [
                'question' => 'Apakah perbezaan antara tint, shade dan tone?',
                'answer' => 'Tint menambah putih, shade menambah hitam dan tone menambah kelabu. Setiap baris bergerak dari warna anda ke campuran tulen dalam langkah 10%.',
            ],
            [
                'question' => 'Format warna apakah yang boleh saya masukkan?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() dan oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Warna tidak sah. Cuba #3b82f6, rgb(59 130 246) atau hsl(217 91% 60%).',
            'tints' => 'Tint',
            'shades' => 'Shade',
            'tones' => 'Warna',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Imej ke Base64',
        'title' => 'Penukar Imej ke Base64 Dalam Talian',
        'description' => 'Tukarkan imej kepada URL data Base64, latar belakang CSS, tag img HTML atau Markdown. Berfungsi luar talian.',
        'faq' => [
            [
                'question' => 'Adakah imej saya dimuat naik?',
                'answer' => 'Tidak. Fail dibaca oleh pelayar anda dan tidak meninggalkan peranti anda.',
            ],
            [
                'question' => 'Bilakah saya perlu memasukkan imej sebagai Base64?',
                'answer' => 'Untuk ikon dan imej kecil, bagi menjimatkan satu permintaan. Base64 kira-kira sepertiga lebih besar daripada fail, jadi gunakan fail biasa untuk imej besar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Fail ini tidak dapat dibaca sebagai imej',
        ],
    ],

    'background-remover' => [
        'name' => 'Penghapus Latar Belakang',
        'title' => 'Padam Latar Belakang Imej Dalam Talian, Percuma',
        'description' => 'Padam latar belakang foto dalam beberapa saat. Dapatkan PNG lutsinar atau letakkan subjek pada warna pepejal.',
        'faq' => [
            [
                'question' => 'Adakah imej saya dimuat naik?',
                'answer' => 'Hanya untuk kaedah AI. Imej dengan latar belakang ringkas satu warna, seperti kebanyakan logo dan ikon, diproses dalam pelayar anda dan tidak pernah meninggalkan peranti anda. Foto dihantar melalui HTTPS ke pelayan kami untuk model AI dan dipadam dalam masa satu jam. Foto tidak akan dikongsi atau digunakan untuk tujuan lain.',
            ],
            [
                'question' => 'Apakah fungsi Automatik, AI dan Latar belakang pepejal?',
                'answer' => 'Latar belakang pepejal memadam satu warna latar yang sekata dengan tepi yang licin, iaitu hasil paling tajam untuk logo, ikon dan grafik. AI mengesan subjek dalam foto. Automatik menggunakan Latar belakang pepejal apabila tepi imej anda satu warna, dan AI jika tidak. Naikkan toleransi warna jika masih ada latar yang tertinggal, turunkan jika bahagian subjek hilang.',
            ],
            [
                'question' => 'Imej yang manakah paling sesuai?',
                'answer' => 'Foto dengan satu subjek yang jelas, seperti seseorang, produk atau haiwan peliharaan, dengan latar belakang yang berbeza daripada subjek. Rambut halus dan objek lut sinar mungkin perlu dibaiki sedikit.',
            ],
            [
                'question' => 'Format dan saiz apakah yang disokong?',
                'answer' => 'Imej PNG, JPG dan WebP sehingga 20 MB dan 6000 × 6000 piksel. Hasilnya sentiasa PNG, dengan saiz yang sama seperti imej anda.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Gunakan imej PNG, JPG atau WebP sehingga 20 MB dan 6000 × 6000 piksel',
            'rate_limited' => 'Terlalu banyak imej dalam masa singkat. Sila tunggu seminit dan cuba lagi',
            'timeout' => 'Proses ini terlalu lama. Sila cuba lagi, atau cuba imej yang lebih kecil',
            'failed' => 'Tidak dapat memadam latar belakang imej ini. Sila cuba imej lain',
            'network' => 'Tidak dapat menghubungi pelayan. Semak sambungan anda dan cuba lagi',
            'method_solid' => 'Latar belakang pepejal · dalam pelayar anda',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Pemampat Imej',
        'title' => 'Mampatkan Imej Dalam Talian - Kecilkan Saiz Fail JPG, PNG & WebP',
        'description' => 'Kecilkan imej JPG, PNG dan WebP dalam pelayar anda. Pilih kualiti dan lihat berapa banyak ruang yang dijimatkan. Tiada apa yang dimuat naik.',
        'faq' => [
            [
                'question' => 'Adakah imej saya dimuat naik?',
                'answer' => 'Tidak. Imej dimampatkan dalam pelayar anda dan tidak pernah keluar dari peranti anda.',
            ],
            [
                'question' => 'Apakah fungsi Pintar?',
                'answer' => 'Ia mengekalkan foto JPG sebagai JPG dan menyimpan yang lain, seperti tangkapan skrin PNG dan grafik, sebagai WebP. WebP jauh lebih kecil daripada PNG dan mengekalkan ketelusan.',
            ],
            [
                'question' => 'Kualiti manakah yang patut saya gunakan?',
                'answer' => '70–80% ialah keseimbangan yang baik untuk foto di web: fail jauh lebih kecil dan perbezaannya sukar dilihat. Gunakan nilai lebih rendah untuk imej kecil (thumbnail), dan lebih tinggi untuk imej yang akan dizum oleh pengguna.',
            ],
            [
                'question' => 'Mengapa imej saya tidak menjadi lebih kecil?',
                'answer' => 'Imej ini sudah dimampatkan dengan baik. Apabila memampatkannya semula tidak menjimatkan ruang, anda akan mendapat semula imej asal.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak dapat membuka imej ini. Cuba fail PNG, JPG, GIF atau WebP',
            'size_change' => 'asalnya :from (:percent)',
            'already_small' => 'sudah dimampatkan dengan baik, imej asal dikekalkan',
        ],
    ],

    'image-resizer' => [
        'name' => 'Pengubah Saiz Imej',
        'title' => 'Ubah Saiz Imej Dalam Talian - Tukar Lebar & Tinggi dalam Piksel',
        'description' => 'Ubah saiz imej JPG, PNG atau WebP kepada lebar dan tinggi tepat dalam piksel, dengan nisbah dikekalkan jika anda mahu. Berjalan dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Bagaimana untuk mengekalkan nisbah?',
                'answer' => 'Masukkan lebar sahaja atau tinggi sahaja dan biarkan yang satu lagi pada 0. Ia akan dikira untuk anda. Jika kedua-duanya ditetapkan dan Kekalkan nisbah dipilih, imej akan muat di dalam saiz tersebut.',
            ],
            [
                'question' => 'Bolehkah saya membesarkan imej?',
                'answer' => 'Boleh, sehingga 10,000 piksel pada setiap sisi. Pembesaran tidak dapat menambah butiran, jadi imej kecil akan kelihatan lebih kabur.',
            ],
            [
                'question' => 'Format apakah yang saya akan dapat?',
                'answer' => 'Sama seperti imej anda: JPG kekal JPG, PNG kekal PNG dan WebP kekal WebP. Format lain, seperti GIF, disimpan sebagai PNG.',
            ],
            [
                'question' => 'Adakah imej saya dimuat naik?',
                'answer' => 'Tidak. Ia diubah saiznya dalam pelayar anda dan tidak pernah keluar dari peranti anda.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak dapat membuka imej ini. Cuba fail PNG, JPG, GIF atau WebP',
            'size_required' => 'Masukkan lebar, tinggi atau kedua-duanya',
            'too_large' => 'Hasilnya paling besar :max piksel pada setiap sisi',
            'original_size' => 'asalnya :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Penukar Imej',
        'title' => 'Penukar Imej - Tukar PNG, JPG & WebP Dalam Talian',
        'description' => 'Tukar imej antara PNG, JPG dan WebP dalam pelayar anda: WebP ke PNG, PNG ke JPG, JPG ke WebP dan banyak lagi. Tiada apa yang dimuat naik.',
        'faq' => [
            [
                'question' => 'Format apakah yang boleh saya tukar?',
                'answer' => 'Mana-mana imej yang boleh dibuka oleh pelayar anda, termasuk PNG, JPG, GIF, WebP, SVG, BMP dan AVIF, kepada PNG, JPG atau WebP.',
            ],
            [
                'question' => 'Apa yang berlaku pada ketelusan?',
                'answer' => 'PNG dan WebP mengekalkannya. JPG tidak boleh menyimpan ketelusan, jadi kawasan telus diisi dengan warna latar belakang yang anda pilih.',
            ],
            [
                'question' => 'Apakah yang diubah oleh Kualiti?',
                'answer' => 'Tahap pemampatan JPG dan WebP. Kualiti lebih rendah menghasilkan fail lebih kecil. PNG ialah tanpa kehilangan (lossless), jadi kualiti tidak terpakai padanya.',
            ],
            [
                'question' => 'Adakah GIF animasi disokong?',
                'answer' => 'Hanya bingkai pertama yang ditukar.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak dapat membuka imej ini. Cuba fail PNG, JPG, GIF atau WebP',
            'format_unsupported' => 'pelayar anda tidak dapat menyimpan format ini, disimpan sebagai PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Putar & Balikkan Imej',
        'title' => 'Putar Imej Dalam Talian - Putar 90° & Balikkan Imej',
        'description' => 'Putar imej sebanyak 90°, 180° atau 270° dan balikkannya secara mendatar atau menegak untuk menghasilkan imej cermin. Berjalan dalam pelayar anda, tiada apa-apa dimuat naik.',
        'faq' => [
            [
                'question' => 'Mengapa foto saya condong ke tepi?',
                'answer' => 'Telefon menyimpan arah ia dipegang secara berasingan daripada gambar, dan sesetengah aplikasi mengabaikannya. Putar foto di sini dan muat turunnya untuk membetulkannya secara kekal.',
            ],
            [
                'question' => 'Bagaimana cara untuk menjadikan imej seperti cermin?',
                'answer' => 'Hidupkan Balik secara mendatar untuk menukar kiri dan kanan, seperti dalam cermin. Balik secara menegak akan menyongsangkannya.',
            ],
            [
                'question' => 'Adakah memutar mengurangkan kualiti?',
                'answer' => 'Imej PNG mengekalkan setiap piksel. JPG dan WebP disimpan semula pada kualiti tinggi, jadi perbezaannya sangat sukar dilihat.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak dapat membuka imej ini. Cuba fail PNG, JPG, GIF atau WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 ke Imej',
        'title' => 'Penyahkod Base64 ke Imej Dalam Talian',
        'description' => 'Tampal Base64 atau URL data untuk melihat pratonton imej, melihat saiznya dan memuat turunnya sebagai fail.',
        'faq' => [
            [
                'question' => 'Adakah saya perlukan awalan data:image/...?',
                'answer' => 'Tidak. Base64 biasa juga boleh digunakan. Jenis imej dikesan daripada beberapa bait pertama fail.',
            ],
            [
                'question' => 'Format manakah yang disokong?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO dan AVIF, selagi pelayar anda boleh memaparkannya.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 ini tidak sah',
            'not_image' => 'Base64 ini tidak mengandungi imej yang boleh dipaparkan oleh pelayar anda',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binari ke Teks',
        'title' => 'Penukar Binari ke Teks & ASCII Dalam Talian',
        'description' => 'Tukarkan kod ASCII binari, heks, oktal atau perpuluhan kepada teks dan sebaliknya. Menyokong UTF-8 dan emoji.',
        'faq' => [
            [
                'question' => 'Apakah fungsi format Perpuluhan?',
                'answer' => 'Format ini membaca dan menulis kod aksara, contohnya 72 105 untuk "Hi". Ini ialah kod ASCII bagi teks Bahasa Inggeris dan titik kod Unicode bagi aksara lain.',
            ],
            [
                'question' => 'Perlukah ada ruang antara bait?',
                'answer' => 'Tidak. Rentetan panjang seperti 0100100001101001 dibahagikan kepada bait 8-bit secara automatik.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" tidak sah untuk format ini',
            'byte_range' => '":token" lebih besar daripada satu bait (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Sulitkan & Nyahsulitkan Teks',
        'title' => 'Sulitkan dan Nyahsulitkan Teks Dalam Talian dengan AES-256',
        'description' => 'Sulitkan teks dengan kata laluan menggunakan AES-256-GCM, kemudian nyahsulitkannya dengan kata laluan yang sama.',
        'faq' => [
            [
                'question' => 'Sekuat manakah penyulitan ini?',
                'answer' => 'Ia menggunakan AES-256-GCM. Kunci dijana daripada kata laluan anda dengan PBKDF2-SHA-256 dengan 250,000 pusingan dan garam rawak, jadi kata laluan yang panjang adalah paling penting.',
            ],
            [
                'question' => 'Mengapa output berbeza setiap kali?',
                'answer' => 'Garam dan IV rawak yang baharu digunakan setiap kali, jadi teks yang sama tidak akan disulitkan kepada hasil yang sama. Mana-mana hasil boleh dinyahsulitkan.',
            ],
            [
                'question' => 'Bolehkah saya nyahsulitkan teks yang dibuat oleh alat lain?',
                'answer' => 'Hanya teks yang dibuat oleh alat ini. Alat lain menggunakan format yang berbeza.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Pelayar anda tidak menyokong penyulitan di sini. Gunakan halaman selamat (https).',
            'password_required' => 'Masukkan kata laluan',
            'invalid' => 'Ini bukan teks yang disulitkan oleh alat ini',
            'wrong_password' => 'Kata laluan salah, atau teks telah diubah',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Penjana Emoji Rawak',
        'title' => 'Penjana Emoji Rawak - Pilih Emoji Secara Rawak',
        'description' => 'Dapatkan emoji rawak daripada semua kategori atau hanya senyuman, haiwan, makanan, bendera dan lain-lain.',
        'faq' => [
            [
                'question' => 'Adakah pilihan ini benar-benar rawak?',
                'answer' => 'Ya. Ia menggunakan penjana nombor rawak yang selamat dalam pelayar anda.',
            ],
            [
                'question' => 'Mengapa sesetengah emoji kelihatan berbeza?',
                'answer' => 'Setiap sistem memaparkan emoji dengan fon tersendiri, jadi ia kelihatan sedikit berbeza pada Apple, Android dan Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Penjana Kod 2FA',
        'title' => 'Penjana Kod 2FA - Dapatkan Kod 2FA daripada Kunci Rahsia (TOTP)',
        'description' => 'Tampal kunci rahsia 2FA atau pautan otpauth:// dan dapatkan kod dua faktor 6 digit semasa. Kod dijana dalam pelayar anda dan dimuat semula secara automatik.',
        'faq' => [
            [
                'question' => 'Adakah rahsia 2FA saya dihantar ke mana-mana?',
                'answer' => 'Tidak. Kod dikira dalam pelayar anda menggunakan Web Crypto API. Rahsia anda tidak pernah dihantar ke pelayan kami atau disimpan.',
            ],
            [
                'question' => 'Di manakah saya boleh mencari kunci rahsia 2FA saya?',
                'answer' => 'Apabila anda mengaktifkan pengesahan dua faktor, kebanyakan laman web memaparkan kod QR dengan pautan "tidak dapat mengimbas?" yang mendedahkan kunci tersebut, iaitu rentetan huruf A–Z dan digit 2–7.',
            ],
            [
                'question' => 'Mengapakah kod saya ditolak?',
                'answer' => 'Kod bergantung pada masa, jadi pastikan jam peranti anda betul. Semak juga digit, tempoh dan algoritma jika laman web menggunakan tetapan bukan standard.',
            ],
            [
                'question' => 'Bolehkah saya menggunakannya untuk beberapa akaun?',
                'answer' => 'Boleh. Letakkan setiap rahsia atau pautan otpauth:// pada barisnya sendiri untuk melihat semua kod serentak.',
            ],
            [
                'question' => 'Patutkah saya menggunakan ini sebagai ganti aplikasi pengesah?',
                'answer' => 'Gunakannya untuk menguji rahsia, menyediakan akaun atau mendapatkan kod apabila telefon anda tiada di tangan. Untuk log masuk harian, simpan rahsia anda dalam aplikasi pengesah atau pengurus kata laluan.',
            ],
        ],
        'labels' => [
            'empty' => 'Tampal kunci rahsia 2FA atau pautan otpauth:// di sebelah kiri untuk melihat kodnya.',
            'next' => 'Seterusnya:',
            'refreshes' => 'Kod baharu dalam :seconds saat',
            'invalid_secret' => 'Bukan rahsia 2FA yang sah: :value. Gunakan huruf A–Z dan digit 2–7.',
            'invalid_uri' => 'Pautan otpauth:// ini tidak dapat dibaca.',
            'hotp_unsupported' => 'Hanya kod berasaskan masa (otpauth://totp) disokong.',
            'needs_https' => 'Pelayar anda hanya membenarkan alat ini pada halaman selamat (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Penjana Kod QR',
        'title' => 'Penjana Kod QR Percuma - Cipta Kod QR dalam SVG atau PNG',
        'description' => 'Tukar pautan, teks, log masuk Wi-Fi atau kad kenalan kepada kod QR. Pilih warna, saiz dan pembetulan ralat, kemudian muat turun sebagai SVG atau PNG. Tanpa pendaftaran, tanpa tera air.',
        'faq' => [
            [
                'question' => 'Adakah kod QR ini akan tamat tempoh?',
                'answer' => 'Tidak. Teks disimpan dalam kod QR itu sendiri, bukan pada pelayan, jadi ia berfungsi selagi kandungannya sah. Tiada pengalihan penjejakan yang boleh dimatikan.',
            ],
            [
                'question' => 'Patutkah saya muat turun SVG atau PNG?',
                'answer' => 'SVG ialah imej vektor yang kekal tajam pada sebarang saiz, jadi sesuai untuk cetakan dan alat reka bentuk. PNG ialah imej piksel yang boleh digunakan di mana-mana, seperti dalam dokumen, sembang dan laman web.',
            ],
            [
                'question' => 'Tahap pembetulan ralat yang mana patut saya pilih?',
                'answer' => 'Sederhana sesuai untuk kebanyakan penggunaan. Pilih Tinggi jika kod akan dicetak kecil, mungkin kotor atau akan diletakkan logo di atasnya. Rendah menghasilkan kod terkecil untuk teks panjang yang dipaparkan pada skrin.',
            ],
            [
                'question' => 'Berapa banyak teks yang boleh dimuatkan dalam kod QR?',
                'answer' => 'Sehingga 2,953 bait teks pada tahap Rendah, atau 7,089 digit. Semakin banyak kandungan, semakin padat kod dan semakin sukar untuk diimbas, jadi pastikan pautan pendek.',
            ],
            [
                'question' => 'Bolehkah saya menukar warna?',
                'answer' => 'Boleh. Masukkan sebarang warna HEX, tetapi pastikan kod berwarna gelap pada latar belakang cerah dengan kontras yang kuat. Banyak pengimbas tidak dapat membaca kod cerah pada latar belakang gelap.',
            ],
            [
                'question' => 'Adakah teks saya dihantar ke mana-mana?',
                'answer' => 'Tidak. Kod QR dijana dalam pelayar anda, jadi teks, termasuk kata laluan Wi-Fi, tidak pernah sampai ke pelayan kami.',
            ],
            [
                'question' => 'Bolehkah saya menambah logo saya?',
                'answer' => 'Boleh. Klik Open file di sebelah Logo dan pilih imej. Logo akan diletakkan di tengah kod, dan kod akan bertukar kepada pembetulan ralat Tinggi supaya ia masih boleh diimbas. Pastikan saiz logo 30% atau kurang, dan uji kod tersebut dengan telefon anda.',
            ],
        ],
        'labels' => [
            'details' => 'Versi :version · :modules × :modules modul',
            'too_long' => 'Teks ini terlalu panjang untuk kod QR. Pada tahap pembetulan ralat ini, had ialah :limit bait. Pendekkan teks atau pilih tahap yang lebih rendah.',
            'invalid_color' => '":value" bukan warna yang sah. Gunakan kod HEX seperti #000000.',
            'logo_level' => 'Pembetulan ralat tinggi (logo)',
            'invalid_logo' => 'Logo mestilah fail imej, seperti PNG, JPG atau SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Penjana QR Bank Vietnam',
        'title' => 'Penjana QR Bank Vietnam - Cipta Kod QR Pindahan Bank (Statik atau Dinamik)',
        'description' => 'Hasilkan kod QR pindahan bank yang boleh diimbas oleh setiap aplikasi perbankan Vietnam. Pilih bank, masukkan nombor akaun, dan tambah jumlah serta nota pindahan untuk kod QR dinamik.',
        'faq' => [
            [
                'question' => 'Apakah perbezaan antara kod QR statik dan dinamik?',
                'answer' => 'Kod QR statik hanya mengandungi bank dan nombor akaun anda, jadi pembayar perlu menaip jumlahnya. Cetak sekali sahaja dan gunakan untuk setiap pembayaran. Kod QR dinamik turut mengandungi jumlah, jadi pembayar hanya perlu mengesahkan pindahan. Buat kod baharu untuk setiap pesanan atau invois.',
            ],
            [
                'question' => 'Aplikasi mana yang boleh mengimbasnya?',
                'answer' => 'Setiap aplikasi perbankan di Vietnam yang menyokong pindahan NAPAS 247, termasuk Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB dan VPBank, serta dompet digital seperti MoMo dan ZaloPay.',
            ],
            [
                'question' => 'Adakah kod QR dinamik akan tamat tempoh?',
                'answer' => 'Tidak. "Dinamik" di sini bermaksud kod itu mengandungi jumlah, bukan disimpan dalam talian. Butirannya terdapat dalam kod itu sendiri, jadi ia berfungsi selagi akaun masih aktif.',
            ],
            [
                'question' => 'Mengapakah tanda aksen dibuang daripada nota pindahan saya?',
                'answer' => 'Bank hanya menerima huruf tanpa aksen, digit dan ruang dalam nota pindahan, jadi "Thanh toán" menjadi "Thanh toan". Nota boleh mencapai 50 aksara.',
            ],
            [
                'question' => 'Adakah saya perlu memasukkan nama pemegang akaun?',
                'answer' => 'Tidak. Aplikasi perbankan pembayar akan mencari nama berdasarkan bank dan nombor akaun, lalu memaparkannya sebelum pindahan disahkan, supaya pembayar boleh menyemaknya.',
            ],
            [
                'question' => 'Adakah maklumat bank saya dihantar ke mana-mana?',
                'answer' => 'Tidak. Kod QR dihasilkan dalam pelayar anda, jadi nombor akaun, jumlah dan nota anda tidak pernah sampai ke pelayan kami.',
            ],
            [
                'question' => 'Apakah kegunaan ID transaksi?',
                'answer' => 'Gunakannya untuk nombor pesanan, invois atau tempahan, supaya anda boleh memadankan setiap pembayaran. Ia disimpan dalam medan rujukan kod QR dan juga ditambah pada permulaan nota pindahan, kerana kebanyakan bank hanya memaparkan nota dalam penyata anda. Gunakan huruf dan digit sahaja, sehingga 25 aksara.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Nombor akaun anda dalam aplikasi perbankan, tanpa ruang. Bukan nombor kad anda.',
            'hint_type_static' => 'Hanya mengandungi akaun anda. Pembayar menaip jumlah, jadi anda boleh mencetaknya sekali dan menggunakannya semula.',
            'hint_type_dynamic' => 'Termasuk jumlah, jadi pembayar hanya perlu mengesahkan. Buat kod baharu untuk setiap pembayaran.',
            'hint_transaction_id' => 'Nombor pesanan atau invois, untuk memadankan pembayaran. Ia ditambah pada permulaan nota pindahan.',
            'hint_note' => 'Dipaparkan dalam pindahan. Aksen dibuang secara automatik.',
            'placeholder_account' => 'cth. 0123456789',
            'placeholder_amount' => 'cth. 250000',
            'placeholder_transaction_id' => 'cth. DH1024',
            'placeholder_note' => 'cth. Bayaran untuk pesanan',
            'any_amount' => 'Jumlah dimasukkan oleh pembayar',
            'invalid_account' => 'Masukkan nombor akaun yang sah: sehingga 19 huruf atau digit.',
            'invalid_bank' => 'Pilih bank daripada senarai.',
            'invalid_amount' => 'Masukkan jumlah untuk kod QR dinamik, atau pilih Statik supaya pembayar memasukkannya.',
            'note_too_long' => 'ID transaksi dan nota pindahan bersama-sama boleh mencapai maksimum :max aksara.',
            'invalid_transaction_id' => 'ID transaksi hanya boleh mengandungi huruf dan digit, sehingga :max aksara.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Nombor kepada Perkataan',
        'title' => 'Penukar Nombor kepada Perkataan Dalam Talian',
        'description' => 'Tulis nombor dalam bentuk perkataan dalam bahasa Inggeris, Sepanyol, Vietnam atau Jepun, termasuk perpuluhan.',
        'faq' => [
            [
                'question' => 'Berapa besarkah nombor yang boleh ditulis?',
                'answer' => 'Sehingga 30 digit, dengan bilangan perpuluhan yang mana-mana.',
            ],
            [
                'question' => 'Bagaimanakah perpuluhan dibaca?',
                'answer' => 'Digit demi digit selepas titik perpuluhan, contohnya "tiga titik satu empat" untuk 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'too_large' => 'Nombor boleh mempunyai paling banyak :digits digit',
        ],
    ],

    'toml-validator' => [
        'name' => 'Pengesah TOML',
        'title' => 'Pengesah TOML Dalam Talian - Semak Sintaks TOML',
        'description' => 'Semak fail TOML seperti Cargo.toml atau pyproject.toml untuk ralat sintaks, dengan baris dan lajur yang tepat.',
        'faq' => [
            [
                'question' => 'Versi TOML yang manakah disokong?',
                'answer' => 'TOML 1.0, versi semasa yang digunakan oleh Cargo, Poetry, uv dan kebanyakan alat lain.',
            ],
            [
                'question' => 'Adakah fail saya dimuat naik?',
                'answer' => 'Tidak. Fail dihuraikan dalam pelayar anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML tidak sah',
            'location' => 'baris :line, lajur :column',
            'valid' => 'TOML sah.',
            'summary' => ':tables jadual dan :keys kunci.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Pengesah JavaScript',
        'title' => 'Pengesah JavaScript Dalam Talian - Semak Sintaks JS',
        'description' => 'Cari ralat sintaks JavaScript dengan baris dan lajur yang tepat. Kod anda hanya dihuraikan, tidak sekali-kali dijalankan.',
        'faq' => [
            [
                'question' => 'Adakah kod saya dijalankan?',
                'answer' => 'Tidak. Ia hanya dihuraikan dengan penghurai acorn, jadi tiada apa-apa di dalamnya dilaksanakan.',
            ],
            [
                'question' => 'Adakah ia menyemak pepijat atau gaya?',
                'answer' => 'Tidak. Ia hanya menyemak sintaks: kurungan, koma, kata kunci dan sebagainya. Linter seperti ESLint mengesan pepijat dan isu gaya.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript tidak sah',
            'location' => 'baris :line, lajur :column',
            'valid' => 'Tiada ralat sintaks ditemui.',
            'summary' => 'Dihuraikan sebagai :type dengan :statements pernyataan peringkat atas.',
            'module' => 'modul',
            'script' => 'skrip',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Penukar Lua',
        'title' => 'Penukar & Pemformat Lua Dalam Talian',
        'description' => 'Format kod Lua dengan lekukan dan jarak yang seragam. Menggunakan StyLua, pemformat Lua yang popular.',
        'faq' => [
            [
                'question' => 'Versi Lua manakah yang disokong?',
                'answer' => 'Lua 5.1 hingga 5.4 dan Luau (Roblox).',
            ],
            [
                'question' => 'Adakah kod saya dimuat naik?',
                'answer' => 'Tidak. StyLua berjalan dalam pelayar anda sebagai WebAssembly, jadi kod kekal pada peranti anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tidak dapat memformat Lua',
            'location' => 'baris :line, lajur :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Penukar JSON kepada JSONL',
        'title' => 'Penukar JSON kepada JSONL (JSON Lines) Dalam Talian',
        'description' => 'Tukar tatasusunan JSON kepada JSON Lines, satu objek setiap baris, atau tukar JSONL kembali kepada tatasusunan JSON.',
        'faq' => [
            [
                'question' => 'Apakah itu JSONL?',
                'answer' => 'JSON Lines ialah format teks dengan satu nilai JSON setiap baris. Ia digunakan untuk log, eksport data dan set data pembelajaran mesin kerana ia boleh dibaca baris demi baris.',
            ],
            [
                'question' => 'Bagaimana jika JSON saya bukan tatasusunan?',
                'answer' => 'Satu objek tunggal menjadi satu baris.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak sah',
            'location' => 'baris :line, lajur :column',
            'invalid_line' => 'JSON tidak sah pada baris :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Penukar TOML kepada JSON',
        'title' => 'Penukar TOML kepada JSON Dalam Talian',
        'description' => 'Tukar fail konfigurasi TOML kepada JSON. Jadual, tatasusunan jadual dan tarikh semuanya disokong.',
        'faq' => [
            [
                'question' => 'Bagaimanakah tarikh TOML ditukar?',
                'answer' => 'Tarikh dan masa ditukar kepada rentetan ISO 8601, kerana JSON tidak mempunyai jenis tarikh.',
            ],
            [
                'question' => 'Adakah fail saya dimuat naik?',
                'answer' => 'Tidak. Penukaran berjalan dalam pelayar anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML tidak sah',
            'location' => 'baris :line, lajur :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Penukar JSON kepada TOML',
        'title' => 'Penukar JSON kepada TOML Dalam Talian',
        'description' => 'Tukar JSON kepada TOML untuk fail konfigurasi. Objek bersarang menjadi jadual.',
        'faq' => [
            [
                'question' => 'Apakah yang berlaku kepada nilai null?',
                'answer' => 'TOML tidak mempunyai null, jadi kunci dengan nilai null ditinggalkan.',
            ],
            [
                'question' => 'Mengapa JSON mesti berupa objek?',
                'answer' => 'Dokumen TOML sentiasa berupa jadual kunci, jadi aras atas JSON mesti objek, bukan tatasusunan atau satu nilai tunggal.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak sah',
            'location' => 'baris :line, lajur :column',
            'needs_object' => 'Aras atas mesti berupa objek JSON, contohnya {"name": "app"}.',
            'cannot_convert' => 'Tidak dapat ditukar kepada TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Penukar HTML kepada JSX',
        'title' => 'Penukar HTML ke JSX untuk React',
        'description' => 'Tukar HTML kepada JSX untuk React: className, htmlFor, objek style, atribut camelCase dan tag penutup sendiri.',
        'faq' => [
            [
                'question' => 'Apa yang ditukar?',
                'answer' => 'class ditukar kepada className, for kepada htmlFor, gaya sebaris menjadi objek, atribut seperti tabindex menjadi camelCase, tag void ditutup sendiri dan komen menjadi komen JSX.',
            ],
            [
                'question' => 'Adakah HTML dijalankan?',
                'answer' => 'Tidak. HTML dihuraikan dalam templat tidak aktif, jadi skrip dan pengendali acara tidak pernah dijalankan.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Penjana Jadual Markdown',
        'title' => 'Penjana Jadual Markdown daripada Excel atau CSV',
        'description' => 'Tampal sel daripada Excel, Google Sheets atau CSV dan dapatkan jadual Markdown yang tersusun kemas.',
        'faq' => [
            [
                'question' => 'Di manakah jadual ini berfungsi?',
                'answer' => 'Di GitHub, GitLab, Notion, Obsidian dan mana-mana tempat yang menyokong jadual Markdown gaya GitHub.',
            ],
            [
                'question' => 'Bagaimana dengan aksara | dalam sel saya?',
                'answer' => 'Ia dilepaskan sebagai \\| supaya tidak merosakkan jadual.',
            ],
        ],
        'labels' => [
            'empty' => 'Tiada baris ditemui',
            'column' => 'Lajur :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Penjana Jadual LaTeX',
        'title' => 'Penjana Jadual LaTeX daripada Excel atau CSV',
        'description' => 'Tampal sel daripada hamparan atau CSV dan dapatkan jadual LaTeX tabular, dengan aksara khas dilepaskan.',
        'faq' => [
            [
                'question' => 'Adakah aksara khas dikendalikan?',
                'answer' => 'Ya. Aksara seperti &, %, $, # dan _ dilepaskan supaya jadual boleh dikompil.',
            ],
            [
                'question' => 'Bolehkah saya membuang sempadan?',
                'answer' => 'Ya. Matikan Borders untuk jadual yang kemas dengan satu garisan di bawah pengepala.',
            ],
        ],
        'labels' => [
            'empty' => 'Tiada baris ditemui',
            'caption' => 'Kapsyen jadual',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Penukar Inci ke Piksel',
        'title' => 'Penukar Inci ke Piksel (dan Piksel ke Inci)',
        'description' => 'Tukar inci kepada piksel dan sebaliknya pada mana-mana DPI, untuk skrin, cetakan dan saiz imej.',
        'faq' => [
            [
                'question' => 'DPI manakah patut saya gunakan?',
                'answer' => '96 untuk CSS dan kebanyakan skrin, 72 untuk Mac lama dan sesetengah alat reka bentuk, dan 300 untuk cetakan.',
            ],
            [
                'question' => 'Bolehkah saya menukar banyak nilai?',
                'answer' => 'Ya. Masukkan satu nilai setiap baris.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI mesti lebih besar daripada 0',
            'invalid' => 'Bukan nombor: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Penukar Nombor Roman',
        'title' => 'Penukar Nombor Roman & Penukar Tarikh untuk Tatu',
        'description' => 'Tukar nombor kepada nombor Roman dan sebaliknya, serta tukar tarikh kepada nombor Roman untuk tatu dan ukiran.',
        'faq' => [
            [
                'question' => 'Bagaimana saya menulis tarikh dalam nombor Roman?',
                'answer' => 'Masukkan dengan titik, garis miring atau sengkang, contohnya 12.25.2020. Setiap bahagian ditukar dan pemisah dikekalkan: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Apakah nombor terbesar?',
                'answer' => '3999 (MMMCMXCIX), nombor terbesar dalam nombor Roman piawai.',
            ],
        ],
        'labels' => [
            'range' => ':value di luar julat. Nombor Roman adalah dari 1 hingga 3999.',
            'invalid' => 'Bukan nombor atau nombor Roman: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Pengira Kelajuan Main Balik',
        'title' => 'Pengira Kelajuan Main Balik untuk Video & Podcast',
        'description' => 'Ketahui berapa lama video, kursus atau podcast mengambil masa pada 1.25×, 1.5×, 2× atau kelajuan lain.',
        'faq' => [
            [
                'question' => 'Format masa yang manakah boleh saya masukkan?',
                'answer' => '1:23:45, 23:45, bilangan saat, atau 1j 20m 30s.',
            ],
            [
                'question' => 'Bolehkah saya menjumlahkan senarai main?',
                'answer' => 'Masukkan satu tempoh setiap baris untuk melihat setiap satunya pada kelajuan baharu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan tempoh: :value',
            'saves' => 'menjimatkan :time',
            'adds' => 'menambah :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Rentetan Berbilang Baris JSON',
        'title' => 'Penukar Rentetan Berbilang Baris JSON - Larikan Teks untuk JSON',
        'description' => 'Tukarkan teks berbilang baris kepada rentetan JSON dengan \\n dan tanda petikan yang di-escape, atau tukarkan rentetan JSON kembali kepada teks.',
        'faq' => [
            [
                'question' => 'Mengapa rentetan JSON tidak boleh merentasi baris?',
                'answer' => 'JSON tidak membenarkan pemecahan baris mentah dalam rentetan. Ia mesti ditulis sebagai \\n, dan tanda petikan sebagai \\".',
            ],
            [
                'question' => 'Bolehkah saya tukar balik?',
                'answer' => 'Boleh. Pilih Nyahkod, atau tekan Tukar, untuk menukar rentetan JSON kembali kepada teks biasa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ini bukan rentetan JSON yang sah',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Berbilang Baris ke Satu Baris',
        'title' => 'Penukar Berbilang Baris ke Satu Baris - Cantum Baris Dalam Talian',
        'description' => 'Cantumkan beberapa baris menjadi satu baris dengan ruang, koma atau mana-mana pemisah.',
        'faq' => [
            [
                'question' => 'Bolehkah saya membuat senarai dipisahkan koma?',
                'answer' => 'Boleh. Pilih Koma atau Koma + ruang sebagai pemisah.',
            ],
            [
                'question' => 'Apa fungsi Potong baris?',
                'answer' => 'Ia membuang ruang di awal dan akhir setiap baris serta memadamkan baris kosong.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Penjana Teks Kecil',
        'title' => 'Penjana Teks Kecil - ᴛᴇᴋs ᴋᴇᴄɪʟ, Superskrip & Subskrip',
        'description' => 'Hasilkan teks kecil dengan huruf kecil besar (small caps), superskrip dan subskrip yang boleh anda tampal di mana-mana.',
        'faq' => [
            [
                'question' => 'Mengapa sesetengah huruf kekal normal?',
                'answer' => 'Unicode tidak mempunyai versi kecil bagi setiap huruf, terutamanya dalam subskrip. Huruf-huruf tersebut dikekalkan seperti asal.',
            ],
            [
                'question' => 'Di manakah saya boleh menggunakannya?',
                'answer' => 'Dalam bio media sosial, nama pengguna, sembang dan dokumen. Ia ialah teks Unicode biasa, bukan fon.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Huruf kecil besar',
            'superscript' => 'Superskrip',
            'subscript' => 'Subskrip',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Penjana Teks Menegak',
        'title' => 'Penjana Teks Menegak - Tulis Teks dari Atas ke Bawah',
        'description' => 'Tulis teks secara menegak, dari atas ke bawah. Setiap baris menjadi satu lajur, dari kiri ke kanan atau dari kanan ke kiri.',
        'faq' => [
            [
                'question' => 'Bagaimana saya membuat beberapa lajur?',
                'answer' => 'Tulis setiap lajur pada baris input yang berasingan.',
            ],
            [
                'question' => 'Adakah ia berfungsi dengan bahasa Jepun dan Cina?',
                'answer' => 'Ya. Pilih Kanan ke kiri untuk susun atur menegak tradisional.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Penjana Teks Glitch',
        'title' => 'Penjana Teks Glitch - Teks Zalgo Menyeramkan',
        'description' => 'Tukar teks kepada teks glitch (Zalgo) yang menyeramkan dengan tanda Unicode bertindih. Salin dan tampal di mana-mana.',
        'faq' => [
            [
                'question' => 'Bagaimanakah teks glitch berfungsi?',
                'answer' => 'Tanda gabungan Unicode ditambah di atas, di tengah dan di bawah setiap huruf. Tanda-tanda ini bertindih dan melimpah ke baris berdekatan.',
            ],
            [
                'question' => 'Adakah ia akan dipaparkan di mana-mana?',
                'answer' => 'Kebanyakan aplikasi memaparkannya, tetapi sesetengah laman web mengehadkan atau mengeluarkan tanda gabungan. Gunakan Keamatan rendah untuk hasil terbaik.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Skor Kebolehbacaan',
        'title' => 'Kalkulator Tahap Gred & Kebolehbacaan Flesch-Kincaid',
        'description' => 'Dapatkan skor Kemudahan Bacaan Flesch dan tahap gred Flesch-Kincaid bagi teks Bahasa Inggeris.',
        'faq' => [
            [
                'question' => 'Apakah skor yang baik?',
                'answer' => 'Bagi pembaca umum, sasarkan Kemudahan Bacaan 60 atau lebih, atau tahap gred 8 atau kurang.',
            ],
            [
                'question' => 'Adakah ia berfungsi dalam bahasa lain?',
                'answer' => 'Formula ini direka untuk Bahasa Inggeris. Keputusan untuk bahasa lain tidak boleh dipercayai.',
            ],
        ],
        'labels' => [
            'no_words' => 'Masukkan sedikit teks Bahasa Inggeris',
            'reading_ease' => 'Kemudahan Bacaan Flesch',
            'grade_level' => 'Tahap Gred Flesch-Kincaid',
            'sentences' => 'Ayat',
            'words' => 'Perkataan',
            'syllables' => 'Suku kata',
            'words_per_sentence' => 'Perkataan setiap ayat',
            'syllables_per_word' => 'Suku kata setiap perkataan',
            'very_easy' => 'Sangat mudah',
            'easy' => 'Mudah',
            'fairly_easy' => 'Agak mudah',
            'standard' => 'Bahasa Inggeris biasa',
            'fairly_difficult' => 'Agak sukar',
            'difficult' => 'Sukar',
            'very_difficult' => 'Sangat sukar',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Penjana Warna Rawak',
        'title' => 'Penjana Warna Rawak - HEX, RGB & HSL',
        'description' => 'Jana warna rawak sebagai HEX, RGB atau HSL, daripada mana-mana warna atau hanya nada pastel, terang atau gelap.',
        'faq' => [
            [
                'question' => 'Bagaimanakah warna dipilih?',
                'answer' => 'Rona, ketepuan dan kecerahan dipilih secara rawak dalam julat nada yang anda pilih.',
            ],
            [
                'question' => 'Bolehkah saya menyalin satu warna?',
                'answer' => 'Ya. Klik sampel warna untuk menyalin nilainya.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Penjana Kata Laluan Mudah Diingat',
        'title' => 'Penjana Kata Laluan Mudah Diingat - Frasa Laluan Rawak',
        'description' => 'Cipta kata laluan kukuh yang terdiri daripada perkataan rawak yang mudah diingat dan ditaip.',
        'faq' => [
            [
                'question' => 'Adakah kata laluan ini selamat?',
                'answer' => 'Ya, apabila cukup panjang. Setiap perkataan menambah kira-kira 8.8 bit keacakan; 5 perkataan dengan nombor memberikan kira-kira 51 bit. Gunakan 6 perkataan atau lebih untuk akaun yang penting.',
            ],
            [
                'question' => 'Adakah kata laluan dihantar ke mana-mana?',
                'answer' => 'Tidak. Ia dijana dalam pelayar anda menggunakan penjana nombor rawak yang selamat.',
            ],
        ],
        'labels' => [
            'strength' => 'Setiap kata laluan mempunyai kira-kira :bits bit keacakan.',
        ],
    ],

    'username-generator' => [
        'name' => 'Penjana Nama Pengguna',
        'title' => 'Penjana Nama Pengguna Rawak untuk Permainan & Twitch',
        'description' => 'Jana nama pengguna yang unik untuk permainan, Twitch, media sosial atau akaun ujian.',
        'faq' => [
            [
                'question' => 'Bagaimanakah nama dihasilkan?',
                'answer' => 'Kata sifat dan kata nama rawak digabungkan, dengan nombor pilihan untuk menjadikannya lebih unik.',
            ],
            [
                'question' => 'Adakah nama ini tersedia?',
                'answer' => 'Nama ini dijana secara rawak, jadi sila semak di laman web yang ingin anda gunakan.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Penjana Ya atau Tidak',
        'title' => 'Penjana Ya atau Tidak - Pembuat Keputusan Rawak',
        'description' => 'Tak dapat membuat keputusan? Dapatkan jawapan rawak ya atau tidak, dengan "mungkin" sebagai pilihan.',
        'faq' => [
            [
                'question' => 'Adakah jawapannya benar-benar rawak?',
                'answer' => 'Ya. Setiap jawapan mempunyai kebarangkalian yang sama, dipilih menggunakan penjana nombor rawak yang selamat dalam pelayar anda.',
            ],
            [
                'question' => 'Bolehkah ia berkata mungkin?',
                'answer' => 'Boleh. Hidupkan Sertakan "Mungkin".',
            ],
        ],
        'labels' => [
            'yes' => 'Ya',
            'no' => 'Tidak',
            'maybe' => 'Mungkin',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Penjana Benar atau Cabaran',
        'title' => 'Penjana Benar atau Cabaran - Soalan & Cabaran Rawak',
        'description' => 'Dapatkan soalan benar dan cabaran rawak untuk parti dan malam permainan. Mesra keluarga.',
        'faq' => [
            [
                'question' => 'Adakah soalan ini mesra keluarga?',
                'answer' => 'Ya. Semua soalan dan cabaran sesuai untuk rakan dan keluarga.',
            ],
            [
                'question' => 'Dalam bahasa apakah gesaan ini?',
                'answer' => 'Soalan dan cabaran adalah dalam bahasa Inggeris.',
            ],
        ],
        'labels' => [
            'truth' => 'Benar',
            'dare' => 'Cabaran',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Penyebut Tekateki Lidah Rawak',
        'title' => 'Penjana Tekateki Lidah Rawak',
        'description' => 'Dapatkan tekateki lidah klasik bahasa Inggeris secara rawak untuk melatih sebutan atau mencabar rakan.',
        'faq' => [
            [
                'question' => 'Bagaimanakah saya patut menggunakannya?',
                'answer' => 'Sebut setiap satu tiga kali, makin laju setiap kali. Ia sangat sesuai untuk latihan pertuturan dan memanaskan badan sebelum ucapan.',
            ],
            [
                'question' => 'Dalam bahasa apakah ia?',
                'answer' => 'Ini ialah tekaan lidah Inggeris yang klasik.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Penjana Peribahasa Rawak',
        'title' => 'Penjana Peribahasa Rawak - Peribahasa Inggeris',
        'description' => 'Dapatkan peribahasa Inggeris tradisional secara rawak untuk inspirasi, pengajaran atau idea penulisan.',
        'faq' => [
            [
                'question' => 'Dari manakah peribahasa ini datang?',
                'answer' => 'Ini ialah ungkapan tradisional Inggeris yang terkenal.',
            ],
            [
                'question' => 'Bolehkah saya dapatkan yang lain?',
                'answer' => 'Ya. Klik Jana untuk peribahasa baharu.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Penjana Trivia Rawak',
        'title' => 'Soalan Trivia Rawak dengan Jawapan',
        'description' => 'Dapatkan soalan trivia pengetahuan am secara rawak beserta jawapannya untuk kuiz dan malam permainan.',
        'faq' => [
            [
                'question' => 'Topik apakah yang dilitupi?',
                'answer' => 'Sains, geografi, alam semula jadi, badan manusia, nombor dan banyak lagi.',
            ],
            [
                'question' => 'Dalam bahasa apakah soalan-soalannya?',
                'answer' => 'Soalan-soalan ini dalam bahasa Inggeris.',
            ],
        ],
        'labels' => [
            'question' => 'Soalan',
            'answer' => 'Jawapan',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Penjana Perkataan Rawak',
        'title' => 'Penjana Perkataan Rawak - Kata Nama, Perkataan Perancis & Sepanyol',
        'description' => 'Dapatkan kata nama, kata sifat atau kata kerja Inggeris secara rawak, atau perkataan Perancis dan Sepanyol beserta maksudnya.',
        'faq' => [
            [
                'question' => 'Untuk apa saya boleh guna perkataan rawak?',
                'answer' => 'Idea lukisan, idea penulisan, permainan perkataan, nama dan latihan bahasa.',
            ],
            [
                'question' => 'Adakah perkataan Perancis dan Sepanyol mempunyai terjemahan?',
                'answer' => 'Ya. Setiap perkataan menunjukkan maksud Inggerisnya dalam kurungan.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Penjana Nama Jepun Rawak',
        'title' => 'Penjana Nama Jepun Rawak dengan Kanji',
        'description' => 'Dapatkan nama Jepun secara rawak dalam kanji beserta bacaan romajinya, menggunakan nama keluarga dan nama diri yang lazim.',
        'faq' => [
            [
                'question' => 'Adakah ini nama Jepun yang sebenar?',
                'answer' => 'Ya. Nama-nama ini menggabungkan nama keluarga Jepun yang lazim dan nama diri yang popular.',
            ],
            [
                'question' => 'Mengapa nama keluarga diletakkan dahulu?',
                'answer' => 'Dalam bahasa Jepun, nama keluarga datang dahulu. Romaji dalam kurungan menggunakan susunan nama diri dahulu yang lazim dalam bahasa Inggeris.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Penjana Nama Fantasi',
        'title' => 'Penjana Nama Fantasi - Nama Kurcaci, Ahli Sihir, Pontianak & D&D',
        'description' => 'Hasilkan nama untuk watak fantasi: elf, kurcaci, ahli sihir, pontianak, dragonborn, tieflings, dewa dan banyak lagi.',
        'faq' => [
            [
                'question' => 'Adakah nama-nama ini unik?',
                'answer' => 'Nama-nama ini dibina daripada suku kata dan gelaran, jadi anda akan mendapat banyak gabungan baharu.',
            ],
            [
                'question' => 'Bolehkah saya gunakan nama-nama ini dalam permainan atau buku saya?',
                'answer' => 'Ya. Nama-nama ini dijana secara automatik, jadi gunakanlah mengikut kehendak anda.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Penjana Nama Tempat',
        'title' => 'Penjana Nama Bandar, Kerajaan & Sekolah Fantasi',
        'description' => 'Jana nama untuk bandar, kerajaan, mercu tanda, sekolah sihir dan sekolah, serta idea latar cerita.',
        'faq' => [
            [
                'question' => 'Apakah latar cerita?',
                'answer' => 'Idea ringkas satu baris tentang tempat berlakunya sesuatu cerita, seperti bandar terapung yang tidak hujan selama seratus tahun.',
            ],
            [
                'question' => 'Bolehkah saya gunakan nama-nama ini dalam permainan atau buku saya?',
                'answer' => 'Boleh. Nama-nama ini dijana secara automatik, jadi gunakanlah sesuka hati anda.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Penjana Tajuk Buku',
        'title' => 'Penjana Tajuk Buku - Fantasi, Misteri, Romantik & Fiksyen Sains',
        'description' => 'Dapatkan idea tajuk buku untuk cerita fantasi, misteri, romantik, fiksyen sains dan thriller.',
        'faq' => [
            [
                'question' => 'Adakah tajuk-tajuk ini tajuk buku sebenar?',
                'answer' => 'Tidak. Tajuk ini dihasilkan daripada templat, walaupun tajuk pendek mungkin kebetulan sama dengan buku yang sedia ada.',
            ],
            [
                'question' => 'Bolehkah saya pilih genre?',
                'answer' => 'Boleh, atau pilih Mana-mana untuk campuran.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Penjana Kostum Halloween',
        'title' => 'Penjana Idea Kostum Halloween Rawak',
        'description' => 'Dapatkan idea kostum Halloween rawak untuk seorang individu atau satu kumpulan.',
        'faq' => [
            [
                'question' => 'Apakah jenis idea yang diberikan?',
                'answer' => 'Gabungan satu sentuhan kelakar dengan watak klasik, seperti pontianak disko atau mumia yang mengantuk.',
            ],
            [
                'question' => 'Adakah ia mempunyai kostum berkumpulan?',
                'answer' => 'Ada. Hidupkan Kostum berkumpulan untuk mendapatkan idea bagi rakan dan keluarga.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Penjana Sukan Rawak',
        'title' => 'Penjana Sukan Rawak',
        'description' => 'Pilih sukan secara rawak untuk permainan, pelajaran PJ, subjek lukisan atau mencuba sesuatu yang baharu.',
        'faq' => [
            [
                'question' => 'Berapa banyak sukan yang ada?',
                'answer' => 'Lebih daripada 60, daripada memanah hingga yoga.',
            ],
            [
                'question' => 'Bolehkah ia memilih tanpa pengulangan?',
                'answer' => 'Boleh. Setiap senarai tidak sekali-kali mengulangi sukan.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Penukar Panjang',
        'title' => 'Penukar Panjang: Meter, Kaki, Inci, Batu & Lain-lain',
        'description' => 'Tukar antara unit panjang metrik dan imperial: milimeter, sentimeter, meter, kilometer, inci, kaki, ela, batu dan batu nautika.',
        'faq' => [
            [
                'question' => 'Berapa banyak sentimeter dalam satu inci?',
                'answer' => 'Tepat 2.54. Satu inci telah ditakrifkan sebagai 25.4 mm sejak 1959.',
            ],
            [
                'question' => 'Bolehkah saya campurkan unit dalam satu senarai?',
                'answer' => 'Boleh. Tambah unit selepas nombor, seperti 6 ft atau 12 in, dan baris tersebut akan ditukar daripada unit itu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak dikenali: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'weight-converter' => [
        'name' => 'Penukar Berat',
        'title' => 'Penukar Berat: Kilogram, Paun, Auns, Stone & Lain-lain',
        'description' => 'Tukar berat dan jisim antara gram, kilogram, tan metrik, auns, paun, stone, tan AS dan UK serta karat.',
        'faq' => [
            [
                'question' => 'Berapa banyak paun dalam satu kilogram?',
                'answer' => 'Lebih kurang 2.2046. Satu paun ialah tepat 0.45359237 kg.',
            ],
            [
                'question' => 'Apakah perbezaan antara ton AS dan ton UK?',
                'answer' => 'Satu ton AS (pendek) ialah 2,000 lb, lebih kurang 907 kg. Satu ton UK (panjang) ialah 2,240 lb, lebih kurang 1,016 kg. Satu tan metrik ialah 1,000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak diketahui: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'volume-converter' => [
        'name' => 'Penukar Isipadu',
        'title' => 'Penukar Isipadu: Liter, Gelen, Cawan, Auns Cecair & Lain-lain',
        'description' => 'Tukar isipadu cecair dan bahan masakan antara mililiter, liter, meter padu, sudu teh, sudu besar, cawan, pain, kuart dan gelen AS atau UK.',
        'faq' => [
            [
                'question' => 'Adakah gelen AS dan gelen UK sama?',
                'answer' => 'Tidak. Satu gelen AS lebih kurang 3.785 L dan satu gelen UK (imperial) lebih kurang 4.546 L. Pain dan auns cecair juga berbeza, jadi pilih yang betul.',
            ],
            [
                'question' => 'Cawan yang manakah digunakan?',
                'answer' => 'Cawan adat AS, 1/16 daripada satu gelen AS, lebih kurang 236.6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak diketahui: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'area-converter' => [
        'name' => 'Penukar Luas',
        'title' => 'Penukar Luas: Meter Persegi, Kaki Persegi, Ekar, Hektar & Lain-lain',
        'description' => 'Tukar luas antara milimeter persegi, sentimeter persegi, meter persegi dan kilometer persegi, hektar, inci persegi, kaki, ela dan batu persegi, serta ekar.',
        'faq' => [
            [
                'question' => 'Berapakah kaki persegi dalam satu meter persegi?',
                'answer' => 'Lebih kurang 10.764.',
            ],
            [
                'question' => 'Sebesar manakah satu ekar?',
                'answer' => '43,560 kaki persegi, lebih kurang 4,047 m² atau 0.405 hektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak diketahui: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'time-converter' => [
        'name' => 'Penukar Masa',
        'title' => 'Penukar Unit Masa: Saat, Minit, Jam, Hari, Tahun & Lain-lain',
        'description' => 'Tukar tempoh antara nanosaat, milisaat, saat, minit, jam, hari, minggu, bulan, tahun, dekad dan abad.',
        'faq' => [
            [
                'question' => 'Berapa lamakah sebulan atau setahun di sini?',
                'answer' => 'Purata tahun Gregorian ialah 365.2425 hari, dan sebulan ialah satu per dua belas daripadanya, lebih kurang 30.44 hari. Gunakan hari untuk tempoh kalendar yang tepat.',
            ],
            [
                'question' => 'Bolehkah saya menukar cap masa kepada tarikh?',
                'answer' => 'Gunakan Penukar Cap Masa Unix untuk tujuan itu. Alat ini menukar tempoh masa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak diketahui: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Penukar Suhu',
        'title' => 'Penukar Suhu: Celsius, Fahrenheit, Kelvin & Rankine',
        'description' => 'Tukar suhu antara Celsius, Fahrenheit, Kelvin dan Rankine.',
        'faq' => [
            [
                'question' => 'Apakah formula untuk Celsius kepada Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Contohnya, 20 °C ialah 68 °F.',
            ],
            [
                'question' => 'Bolehkah saya menukar suhu negatif?',
                'answer' => 'Boleh. Masukkan tanda tolak, seperti -40. Pada -40, skala Celsius dan Fahrenheit bertemu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak dikenali: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'speed-converter' => [
        'name' => 'Penukar Kelajuan',
        'title' => 'Penukar Kelajuan: km/j, mph, m/s, Knot & Mach',
        'description' => 'Tukar kelajuan antara meter sesaat, kilometer sejam, batu sejam, knot, kaki sesaat dan Mach.',
        'faq' => [
            [
                'question' => 'Bagaimanakah saya menukar km/j kepada mph?',
                'answer' => 'Bahagikan dengan 1.609344. Contohnya, 100 km/j adalah lebih kurang 62.14 mph.',
            ],
            [
                'question' => 'Berapakah kelajuan Mach 1 di sini?',
                'answer' => '343 m/s, iaitu kelajuan bunyi dalam udara kering pada 20 °C. Nilai sebenar berubah mengikut suhu dan ketinggian.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak dikenali: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Penukar Storan Data',
        'title' => 'Penukar Storan Data: Bait, KB, MB, GB, TB & GiB',
        'description' => 'Tukar saiz fail dan cakera antara bit, bait, kilobait, megabait, gigabait dan terabait, serta versi perduanya KiB, MiB, GiB dan TiB.',
        'faq' => [
            [
                'question' => 'Mengapa pemacu 1 TB saya menunjukkan kira-kira 931 GB?',
                'answer' => 'Pengeluar pemacu menggunakan unit perpuluhan (1 TB = 10¹² bait) dan banyak sistem menunjukkan unit perduaan (1 TiB = 2⁴⁰ bait). 1 TB adalah lebih kurang 0.909 TiB, dipaparkan sebagai "931 GB".',
            ],
            [
                'question' => 'Apakah perbezaan antara b dan B?',
                'answer' => 'b huruf kecil ialah bit dan B huruf besar ialah bait, iaitu 8 bit. Kelajuan rangkaian biasanya dinyatakan dalam bit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan nombor: :value',
            'invalid_unit' => 'Unit tidak dikenali: :value',
            'unknown_unit' => 'Pilih unit untuk ditukar daripada dan kepada',
        ],
    ],

    'currency-converter' => [
        'name' => 'Penukar Mata Wang',
        'title' => 'Penukar Mata Wang: USD, EUR, GBP, JPY, VND & 60 Mata Wang',
        'description' => 'Tukar wang antara 60 mata wang dunia, termasuk dolar AS, euro, paun, yen dan dong Vietnam, dengan kadar pertukaran yang dikemas kini setiap hari.',
        'faq' => [
            [
                'question' => 'Berapa kerap kadar pertukaran dikemas kini?',
                'answer' => 'Sekali sehari. Ini kadar tengah pasaran, antara harga beli dan jual, jadi bank atau kad anda mungkin menggunakan kadar yang sedikit berbeza.',
            ],
            [
                'question' => 'Bolehkah saya berkongsi penukaran?',
                'answer' => 'Boleh. Alamat halaman menyimpan amaun dan mata wang, jadi anda boleh menanda buku atau menghantar pautannya.',
            ],
        ],
        'labels' => [
            'amount' => 'Amaun',
            'rate_updated' => 'Kadar tengah pasaran · dikemas kini :date',
            'common_amounts' => 'Amaun biasa',
            'other_currencies' => 'Dalam mata wang lain',
            'invalid' => 'Bukan amaun: :value',
            'rates_unavailable' => 'Kadar pertukaran tidak dapat dimuatkan. Semak sambungan anda dan cuba lagi.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Kalkulator Yuran Etsy',
        'title' => 'Kalkulator Yuran Etsy - Yuran Etsy, Keuntungan & Harga Pulang Modal',
        'description' => 'Kira yuran penyenaraian, transaksi, pemprosesan pembayaran dan Offsite Ads Etsy, serta lihat keuntungan dan margin anda bagi setiap jualan.',
        'faq' => [
            [
                'question' => 'Apakah yuran yang dikenakan Etsy bagi setiap jualan?',
                'answer' => 'Yuran penyenaraian $0.20, yuran transaksi 6.5% ke atas harga item ditambah penghantaran, dan yuran pemprosesan pembayaran, iaitu 3% + $0.25 di AS. Offsite Ads menambah 12% atau 15% apabila iklan membawa jualan.',
            ],
            [
                'question' => 'Apakah yang perlu saya masukkan sebagai kos saya?',
                'answer' => 'Semua yang item itu kosongkan kepada anda: bahan, pembungkusan dan pos yang anda bayar. Biarkan penghantaran atau kos pada 0 jika tidak berkenaan.',
            ],
            [
                'question' => 'Apakah harga pulang modal?',
                'answer' => 'Harga item terendah yang mana jualan menampung semua yuran Etsy dan kos anda, jadi keuntungan anda ialah sifar.',
            ],
            [
                'question' => 'Adakah yuran sentiasa tepat?',
                'answer' => 'Yuran mengikut kadar standard yang diterbitkan oleh Etsy. Sesetengah negara menambah yuran operasi kawal selia atau yuran penukaran mata wang, dan cukai jualan tidak termasuk, jadi semak akaun pembayaran Etsy anda untuk jumlah akhir.',
            ],
        ],
        'fields' => [
            'price' => 'Harga item',
            'shipping' => 'Penghantaran yang dicaj',
            'costs' => 'Kos anda',
        ],
        'labels' => [
            'order_total' => 'Jumlah pesanan',
            'total_fees' => 'Jumlah yuran',
            'of_order' => ':percent daripada pesanan',
            'costs' => 'Kos anda',
            'profit' => 'Keuntungan',
            'margin' => 'Margin',
            'break_even' => 'Harga pulang modal',
            'break_even_hint' => 'Harga terendah tanpa kerugian',
            'listing_fee' => 'Yuran penyenaraian',
            'transaction_fee' => 'Yuran transaksi',
            'processing_fee' => 'Pemprosesan pembayaran',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Kalkulator Yuran Shopify',
        'title' => 'Kalkulator Yuran Shopify - Yuran Transaksi & Keuntungan Setiap Pesanan',
        'description' => 'Kira yuran kad Shopify Payments dan yuran transaksi pihak ketiga pada pelan Basic, Grow dan Advanced, serta lihat keuntungan anda bagi setiap pesanan.',
        'faq' => [
            [
                'question' => 'Berapakah yang Shopify ambil bagi setiap jualan?',
                'answer' => 'Dengan Shopify Payments di AS, bayaran kad dalam talian berharga 2.9% + $0.30 pada Basic, 2.7% + $0.30 pada Grow dan 2.5% + $0.30 pada Advanced.',
            ],
            [
                'question' => 'Apakah yuran transaksi pihak ketiga?',
                'answer' => 'Jika anda menggunakan penyedia pembayaran lain seperti PayPal, Shopify mengenakan 2% pada Basic, 1% pada Grow dan 0.6% pada Advanced, selain yuran penyedia itu sendiri.',
            ],
            [
                'question' => 'Adakah harga pelan bulanan termasuk?',
                'answer' => 'Tidak. Kalkulator ini menunjukkan yuran bagi setiap pesanan. Bahagikan harga pelan bulanan anda dengan bilangan pesanan anda untuk melihat kosnya bagi setiap pesanan.',
            ],
        ],
        'fields' => [
            'price' => 'Harga item',
            'shipping' => 'Penghantaran yang dicaj',
            'costs' => 'Kos anda',
        ],
        'labels' => [
            'order_total' => 'Jumlah pesanan',
            'total_fees' => 'Jumlah yuran',
            'of_order' => ':percent daripada pesanan',
            'costs' => 'Kos anda',
            'profit' => 'Keuntungan',
            'margin' => 'Margin',
            'break_even' => 'Harga pulang modal',
            'break_even_hint' => 'Harga terendah tanpa kerugian',
            'card_fee' => 'Yuran kad',
            'third_party_fee' => 'Yuran pihak ketiga',
            'paypal_fee' => 'Yuran PayPal',
            'gateway_note' => 'Yuran penyedia pembayaran anda sendiri tidak termasuk.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Kalkulator Yuran eBay',
        'title' => 'Kalkulator Yuran eBay - Yuran Nilai Akhir & Keuntungan',
        'description' => 'Kira yuran nilai akhir eBay, yuran setiap pesanan dan kos Promoted Listings, serta lihat keuntungan dan harga pulang modal anda.',
        'faq' => [
            [
                'question' => 'Berapakah yuran nilai akhir eBay?',
                'answer' => 'Bagi kebanyakan kategori di AS, ia ialah 13.6% daripada jumlah yang dibayar pembeli, sehingga $7,500, dan 2.35% bagi jumlah melebihi itu. Sesetengah kategori menggunakan kadar lain, jadi anda boleh menukar kadar tersebut.',
            ],
            [
                'question' => 'Apakah yuran setiap pesanan?',
                'answer' => '$0.30 untuk pesanan $10 atau kurang dan $0.40 untuk pesanan yang lebih besar.',
            ],
            [
                'question' => 'Bagaimanakah Promoted Listings dikira?',
                'answer' => 'Masukkan kadar iklan anda. Kalkulator ini mengenakannya pada jumlah pesanan, iaitu cara jualan yang dipromosikan dibilkan.',
            ],
            [
                'question' => 'Adakah cukai jualan disertakan?',
                'answer' => 'Tidak. eBay turut mengenakan yuran nilai akhir ke atas cukai jualan yang dikutipnya, jadi yuran sebenar anda mungkin sedikit lebih tinggi.',
            ],
        ],
        'fields' => [
            'price' => 'Harga item',
            'shipping' => 'Penghantaran yang dikenakan',
            'costs' => 'Kos anda',
        ],
        'labels' => [
            'order_total' => 'Jumlah pesanan',
            'total_fees' => 'Jumlah yuran',
            'of_order' => ':percent daripada pesanan',
            'costs' => 'Kos anda',
            'profit' => 'Keuntungan',
            'margin' => 'Margin',
            'break_even' => 'Harga pulang modal',
            'break_even_hint' => 'Harga terendah tanpa kerugian',
            'final_value_fee' => 'Yuran nilai akhir',
            'per_order_fee' => 'Yuran setiap pesanan',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Kalkulator Yuran PayPal',
        'title' => 'Kalkulator Yuran PayPal - Yuran & Berapa Perlu Diminta',
        'description' => 'Lihat berapa banyak PayPal ambil daripada sesuatu pembayaran, atau berapa perlu diminta supaya anda menerima jumlah tepat selepas yuran.',
        'faq' => [
            [
                'question' => 'Berapakah caj PayPal?',
                'answer' => 'Di AS, pembayaran PayPal Checkout berharga 3.49% + $0.49, pembayaran kad 2.99% + $0.49 dan pembayaran barangan dan perkhidmatan 2.99%. Pembayaran antarabangsa menambah 1.5%.',
            ],
            [
                'question' => 'Bagaimana saya boleh menerima jumlah yang tepat?',
                'answer' => 'Pilih "Jumlah untuk diminta" dan masukkan jumlah yang anda mahu terima. Kalkulator ini akan mencari jumlah yang perlu diminta supaya anda mendapat jumlah tersebut selepas yuran ditolak.',
            ],
            [
                'question' => 'Jenis pembayaran yang manakah patut saya pilih?',
                'answer' => 'PayPal Checkout untuk pembayaran melalui butang PayPal di laman web anda, pembayaran kad untuk kad yang dibayar melalui PayPal, dan barangan dan perkhidmatan untuk pembayaran yang dihantar kepada anda dari akaun PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Jumlah pembayaran',
            'target' => 'Jumlah yang anda mahu terima',
        ],
        'labels' => [
            'payment' => 'Pembayaran',
            'fee' => 'Yuran PayPal',
            'you_receive' => 'Anda menerima',
            'request' => 'Jumlah untuk diminta',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kalkulator Margin Keuntungan',
        'title' => 'Kalkulator Margin Keuntungan - Margin, Markup & Harga Jualan',
        'description' => 'Kira keuntungan, margin dan markup daripada kos dan harga, atau cari harga jualan untuk sasaran margin atau markup.',
        'faq' => [
            [
                'question' => 'Apakah perbezaan antara margin dan markup?',
                'answer' => 'Margin ialah keuntungan sebagai peratusan daripada harga jualan. Markup ialah keuntungan sebagai peratusan daripada kos. Barang berkos $40 yang dijual dengan harga $100 mempunyai margin 60% dan markup 150%.',
            ],
            [
                'question' => 'Bagaimana untuk mencari harga bagi sasaran margin?',
                'answer' => 'Pilih "Harga daripada margin" dan masukkan kos serta margin yang anda mahu. Harganya ialah kos ÷ (1 − margin).',
            ],
            [
                'question' => 'Mengapa margin tidak boleh 100%?',
                'answer' => 'Margin 100% bermakna barang itu tidak berkos apa-apa, jadi tiada harga yang boleh mencapainya daripada kos sebenar.',
            ],
        ],
        'fields' => [
            'cost' => 'Kos',
            'price' => 'Harga jualan',
            'margin' => 'Sasaran margin',
            'markup' => 'Sasaran markup',
        ],
        'labels' => [
            'margin_too_high' => 'Margin mestilah di bawah 100%',
            'cost' => 'Kos',
            'price' => 'Harga',
            'profit' => 'Keuntungan',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kalkulator Pinjaman',
        'title' => 'Kalkulator Pinjaman - Bayaran Bulanan, Faedah & Tempoh Pelunasan',
        'description' => 'Kira bayaran bulanan, jumlah faedah dan jumlah kos pinjaman, serta lihat bagaimana bayaran tambahan memendekkan tempoh pinjaman.',
        'faq' => [
            [
                'question' => 'Bagaimanakah bayaran bulanan dikira?',
                'answer' => 'Ia menggunakan formula pelunasan piawai: bayaran = P × r ÷ (1 − (1 + r)^−n), dengan P ialah jumlah pinjaman, r kadar bulanan (kadar tahunan ÷ 12) dan n bilangan bulan.',
            ],
            [
                'question' => 'Apakah kesan bayaran tambahan bulanan?',
                'answer' => 'Setiap jumlah tambahan terus mengurangkan pokok pinjaman, jadi faedah yang terkumpul setiap bulan lebih rendah. Pinjaman selesai lebih awal dan jumlah kosnya lebih rendah.',
            ],
            [
                'question' => 'Adakah ia termasuk yuran, insurans atau cukai?',
                'answer' => 'Tidak. Ia hanya merangkumi pokok dan faedah pada kadar tetap. Tambahkan yuran pinjaman, insurans atau cukai harta secara berasingan.',
            ],
            [
                'question' => 'Bagaimana jika kadar faedah ialah 0%?',
                'answer' => 'Jumlah pinjaman hanya dibahagikan dengan bilangan bulan dan tiada faedah dikenakan.',
            ],
        ],
        'fields' => [
            'amount' => 'Jumlah pinjaman',
            'rate' => 'Kadar faedah tahunan',
            'term_years' => 'Tempoh pinjaman (tahun)',
            'term_months' => 'Tempoh pinjaman (bulan)',
            'extra' => 'Bayaran tambahan bulanan',
        ],
        'labels' => [
            'term_required' => 'Masukkan tempoh pinjaman sekurang-kurangnya 1 bulan',
            'term_too_long' => 'Tempoh pinjaman maksimum ialah 100 tahun',
            'monthly_payment' => 'Bayaran bulanan',
            'includes_extra' => 'Termasuk tambahan :amount',
            'total_interest' => 'Jumlah faedah',
            'of_total' => 'Sebanyak :percent daripada jumlah yang dibayar',
            'interest_saved' => 'Faedah lebih rendah :amount',
            'total_paid' => 'Jumlah dibayar',
            'payoff_time' => 'Tempoh pelunasan',
            'payments' => ':count bayaran bulanan',
            'time_saved' => ':time lebih awal',
            'principal' => 'Jumlah pinjaman',
            'interest' => 'Faedah',
            'note' => 'Andaian: kadar faedah tetap, bayaran bulanan dan tanpa yuran.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Kalkulator Gadai Janji',
        'title' => 'Kalkulator Gadai Janji - Bayaran Bulanan dengan Cukai & Insurans',
        'description' => 'Kira bayaran gadai janji bulanan anda berdasarkan harga rumah, bayaran muka, kadar dan tempoh, termasuk cukai harta, insurans dan yuran HOA.',
        'faq' => [
            [
                'question' => 'Apakah yang termasuk dalam bayaran bulanan?',
                'answer' => 'Pokok dan faedah pinjaman, ditambah satu per dua belas daripada cukai harta tahunan dan insurans rumah, serta sebarang yuran HOA bulanan.',
            ],
            [
                'question' => 'Berapakah bayaran muka yang diperlukan?',
                'answer' => 'Ia bergantung pada pemberi pinjaman dan jenis pinjaman. 20% adalah lazim kerana biasanya dapat mengelakkan insurans gadai janji swasta (PMI), tetapi banyak pinjaman menerima jumlah yang lebih rendah.',
            ],
            [
                'question' => 'Adakah PMI disertakan?',
                'answer' => 'Tidak. Jika bayaran muka anda kurang daripada 20%, pemberi pinjaman mungkin menambah PMI. Tambahkan kos tahunannya pada medan insurans rumah untuk memasukkannya.',
            ],
            [
                'question' => 'Adakah ia sesuai untuk gadai janji berkadar boleh laras?',
                'answer' => 'Ia mengandaikan kadar tetap sepanjang tempoh pinjaman. Bagi gadai janji kadar boleh laras, ia hanya menunjukkan bayaran untuk kadar semasa.',
            ],
        ],
        'fields' => [
            'price' => 'Harga rumah',
            'down_payment' => 'Bayaran pendahuluan',
            'rate' => 'Kadar faedah tahunan',
            'term_years' => 'Tempoh pinjaman (tahun)',
            'property_tax' => 'Cukai harta setahun',
            'insurance' => 'Insurans rumah setahun',
            'hoa' => 'Yuran HOA sebulan',
        ],
        'labels' => [
            'down_payment_too_high' => 'Bayaran pendahuluan paling tinggi ialah 100%',
            'term_required' => 'Masukkan tempoh pinjaman sekurang-kurangnya 1 tahun',
            'monthly_payment' => 'Bayaran bulanan',
            'principal_interest' => 'Pokok & faedah',
            'of_payment' => ':percent daripada bayaran',
            'loan_amount' => 'Jumlah pinjaman',
            'down_payment_amount' => ':amount bayaran pendahuluan',
            'total_interest' => 'Jumlah faedah',
            'over_term' => 'Sepanjang :count bayaran bulanan',
            'property_tax' => 'Cukai harta',
            'insurance' => 'Insurans rumah',
            'hoa' => 'Yuran HOA',
            'taxes_fees' => 'Cukai, insurans & HOA',
            'note' => 'Mengandaikan kadar faedah tetap. PMI dan kos penutupan tidak termasuk.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kalkulator Faedah Kompaun',
        'title' => 'Kalkulator Faedah Kompaun - Pertumbuhan Simpanan & Pelaburan',
        'description' => 'Lihat bagaimana jumlah permulaan dan caruman bulanan berkembang dengan faedah kompaun, dikompaunkan setiap tahun, suku tahun, bulan atau hari.',
        'faq' => [
            [
                'question' => 'Apakah faedah kompaun?',
                'answer' => 'Faedah yang ditambah pada baki anda dan kemudian turut memperoleh faedah. Lama-kelamaan, faedah atas faedah berkembang lebih pantas daripada deposit.',
            ],
            [
                'question' => 'Apakah yang berubah dengan kekerapan pengkompaunan?',
                'answer' => 'Kekerapan faedah ditambah. Semakin kerap ia ditambah, semakin banyak yang anda peroleh pada kadar yang sama: 7% dikompaun setiap bulan ialah 7.23% setahun yang efektif.',
            ],
            [
                'question' => 'Bilakah caruman ditambah?',
                'answer' => 'Pada hujung setiap bulan. Setiap caruman kemudian memperoleh faedah untuk bulan-bulan yang berbaki.',
            ],
            [
                'question' => 'Adakah ia termasuk cukai atau inflasi?',
                'answer' => 'Tidak. Hasilnya ialah baki sebelum cukai, yuran dan inflasi.',
            ],
        ],
        'fields' => [
            'principal' => 'Jumlah permulaan',
            'contribution' => 'Caruman bulanan',
            'rate' => 'Kadar faedah tahunan',
            'years' => 'Tahun',
        ],
        'labels' => [
            'years_too_long' => 'Masukkan paling banyak 100 tahun',
            'final_balance' => 'Baki akhir',
            'interest_earned' => 'Faedah diperoleh',
            'of_balance' => 'Sebanyak :percent daripada baki akhir',
            'total_contributions' => 'Jumlah caruman',
            'effective_rate' => 'Kadar tahunan efektif',
            'effective_rate_hint' => 'Kadar dengan pengkompaunan disertakan',
            'principal' => 'Jumlah permulaan',
            'contributions' => 'Caruman bulanan',
            'interest' => 'Faedah',
            'note' => 'Caruman ditambah pada akhir setiap bulan. Cukai, yuran dan inflasi tidak diambil kira.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Kalkulator Matlamat Simpanan',
        'title' => 'Kalkulator Matlamat Simpanan - Berapa Perlu Disimpan Setiap Bulan',
        'description' => 'Ketahui berapa yang perlu disimpan setiap bulan untuk mencapai matlamat simpanan menjelang tarikh akhir, dengan mengambil kira simpanan sedia ada dan faedah yang diperolehnya.',
        'faq' => [
            [
                'question' => 'Bagaimana deposit bulanan dikira?',
                'answer' => 'Simpanan semasa anda bertambah dengan faedah sehingga tarikh akhir. Kalkulator ini mencari deposit bulanan yang sama banyak untuk menampung baki matlamat, termasuk faedah yang diperoleh daripada deposit tersebut.',
            ],
            [
                'question' => 'Bagaimana jika tiada faedah?',
                'answer' => 'Masukkan 0%. Deposit bulanan ialah jumlah yang masih diperlukan dibahagi dengan bilangan bulan.',
            ],
            [
                'question' => 'Mengapa deposit bulanan ialah 0?',
                'answer' => 'Simpanan semasa anda mencapai matlamat dengan sendirinya bersama faedah yang diperoleh, jadi tiada deposit diperlukan.',
            ],
        ],
        'fields' => [
            'goal' => 'Matlamat simpanan',
            'current' => 'Simpanan semasa',
            'rate' => 'Kadar faedah tahunan',
            'years' => 'Tahun untuk mencapai matlamat',
        ],
        'labels' => [
            'years_required' => 'Masukkan sekurang-kurangnya 1 tahun',
            'years_too_long' => 'Masukkan paling banyak 100 tahun',
            'monthly_deposit' => 'Deposit bulanan',
            'for_months' => 'Selama :count bulan',
            'total_deposits' => 'Jumlah deposit',
            'interest_earned' => 'Faedah diperoleh',
            'final_balance' => 'Baki akhir',
            'reached_without_deposits' => 'Simpanan semasa anda mencapai matlamat dengan sendirinya',
            'current' => 'Simpanan semasa',
            'deposits' => 'Deposit bulanan',
            'interest' => 'Faedah',
            'note' => 'Faedah dikompaun setiap bulan dan deposit dibuat pada akhir setiap bulan.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Kalkulator ROI',
        'title' => 'Kalkulator ROI - Pulangan Atas Pelaburan & ROI Tahunan',
        'description' => 'Kira pulangan atas pelaburan, untung atau rugi dan ROI tahunan berdasarkan jumlah dilaburkan, jumlah dipulangkan dan tempoh pegangan.',
        'faq' => [
            [
                'question' => 'Bagaimana ROI dikira?',
                'answer' => 'ROI = (jumlah dipulangkan − jumlah dilaburkan) ÷ jumlah dilaburkan. Pelaburan sebanyak 10,000 yang memberi pulangan 15,000 mempunyai ROI 50%.',
            ],
            [
                'question' => 'Apakah ROI tahunan?',
                'answer' => 'Kadar pertumbuhan tahunan yang memberikan hasil yang sama, juga dipanggil CAGR: (dipulangkan ÷ dilaburkan)^(1 ÷ tahun) − 1. Ia membolehkan anda membandingkan pelaburan yang dipegang untuk tempoh yang berbeza.',
            ],
            [
                'question' => 'Bolehkah ROI bernilai negatif?',
                'answer' => 'Ya. Jika wang yang anda terima semula kurang daripada yang anda laburkan, ROI akan negatif dan menunjukkan peratusan kerugian anda.',
            ],
        ],
        'fields' => [
            'invested' => 'Jumlah dilaburkan',
            'returned' => 'Jumlah pulangan',
            'years' => 'Tahun dipegang',
        ],
        'labels' => [
            'invested_required' => 'Masukkan jumlah yang dilaburkan',
            'roi' => 'ROI',
            'gain' => 'Keuntungan',
            'annualized_roi' => 'ROI tahunan',
            'annualized_hint' => 'Masukkan tahun dipegang untuk melihatnya',
            'multiple' => 'Gandaan wang',
            'returned' => 'Jumlah pulangan',
            'invested' => 'Jumlah dilaburkan',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano Maya',
        'title' => 'Piano Maya - Main Piano Dalam Talian dengan Papan Kekunci Anda',
        'description' => 'Main piano dalam pelayar anda menggunakan tetikus, sentuhan, papan kekunci komputer atau papan kekunci MIDI, dan lihat nama setiap nota dan kord yang anda mainkan.',
        'faq' => [
            [
                'question' => 'Kekunci komputer yang manakah memainkan piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L dan ; memainkan kekunci putih, manakala W, E, T, Y, U, O dan P memainkan kekunci hitam. Z dan X menggerakkan oktaf ke bawah dan ke atas.',
            ],
            [
                'question' => 'Mengapa sesetengah kord tidak berbunyi daripada papan kekunci komputer saya?',
                'answer' => 'Kebanyakan papan kekunci komputer tidak dapat melaporkan gabungan tertentu tiga kekunci atau lebih serentak. Sentuhan atau papan kekunci MIDI tidak mempunyai had sedemikian.',
            ],
            [
                'question' => 'Bolehkah saya menyambungkan piano digital sebenar?',
                'answer' => 'Ya, jika ia mempunyai MIDI USB atau Bluetooth dan pelayar anda menyokong Web MIDI, seperti Chrome, Edge dan Firefox. Butang sambung disembunyikan apabila pelayar tidak menyokongnya.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Papan kekunci piano',
            'playing' => 'Anda sedang bermain',
            'octave' => 'Kekunci komputer bermula dari',
            'octave_down' => 'Turun satu oktaf',
            'octave_up' => 'Naik satu oktaf',
            'connect_midi' => 'Sambung papan kekunci MIDI',
            'midi_connected' => 'Disambungkan: :name',
            'midi_none' => 'Tiada papan kekunci MIDI ditemui. Palamkan satu dan ia akan tersambung sendiri.',
            'midi_denied' => 'Pelayar menyekat akses MIDI. Benarkan dalam tetapan laman web dan cuba lagi.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Pencari Kord Piano',
        'title' => 'Pencari Kord Piano - Kord, Nota & Penyongsangan',
        'description' => 'Lihat kekunci piano yang membentuk sesuatu kord. Pilih nada akar, jenis kord dan penyongsangan untuk mendapatkan nota, simbol kord dan bunyinya.',
        'faq' => [
            [
                'question' => 'Apakah penyongsangan?',
                'answer' => 'Kord yang sama dengan nota yang berbeza di bahagian bawah. C major ialah C–E–G dalam kedudukan akar, E–G–C dalam penyongsangan pertama dan G–C–E dalam penyongsangan kedua.',
            ],
            [
                'question' => 'Apakah maksud garis condong dalam C/E?',
                'answer' => 'Huruf selepas garis condong ialah nota yang paling rendah. C/E ialah kord C major dengan E di bahagian bawah, iaitu penyongsangan pertamanya.',
            ],
            [
                'question' => 'Mengapa kekunci hitam dipanggil D♭ dalam satu kord dan C♯ dalam kord lain?',
                'answer' => 'Ia kekunci yang sama. Namanya bergantung pada kord, kerana setiap nota kord menggunakan hurufnya sendiri. Pencari ini memilih nama akar yang memerlukan paling sedikit sharp dan flat.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Papan kekunci piano',
            'inversion_missing' => 'Kord ini tidak mempunyai penyongsangan ke-3 di sini, jadi penyongsangan ke-2 dipaparkan.',
            'play_chord' => 'Mainkan kord',
            'play_notes' => 'Satu nota pada satu masa',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Pencari Skala Piano',
        'title' => 'Pencari Skala Piano - Skala, Nota & Jari',
        'description' => 'Lihat kekunci, nota dan nombor jari bagi skala major, minor, pentatonik, blues dan modal pada piano, dan dengar setiap satunya dimainkan.',
        'faq' => [
            [
                'question' => 'Apakah maksud nombor jari?',
                'answer' => 'Kedua-dua tangan dikira bermula dari ibu jari: 1 ialah ibu jari, 2 jari telunjuk, 3 jari hantu, 4 jari manis dan 5 jari kelingking.',
            ],
            [
                'question' => 'Adakah ini satu-satunya susunan jari yang betul?',
                'answer' => 'Tidak. Ini ialah susunan jari yang diajar secara meluas untuk satu oktaf ke atas; mainkan secara terbalik untuk turun. Guru dan buku berbeza pendapat bagi sesetengah skala, dan larian yang lebih panjang menukar jari pada nota teratas.',
            ],
            [
                'question' => 'Apakah perbezaan antara skala minor?',
                'answer' => 'Minor asli menggunakan nota tanda kunci. Minor harmonik menaikkan nota ke-7. Minor melodik menaikkan nota ke-6 dan ke-7; secara tradisi ia dimainkan begitu ketika naik dan sebagai minor asli ketika turun. Di sini ia dimainkan sama dalam kedua-dua arah.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Papan kekunci piano',
            'notes' => 'Not',
            'degrees' => 'Darjah',
            'finger_numbers' => '1 ialah ibu jari dan 5 ialah jari kelingking.',
            'no_fingering' => 'Susunan jari dipaparkan untuk skala major, minor asli dan minor harmonik.',
            'play_scale' => 'Mainkan skala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Latihan Not Piano',
        'title' => 'Latihan Not Piano - Berlatih Membaca Not Muzik',
        'description' => 'Belajar membaca not piano. Lihat not pada kunci treble atau bes, tekan kekuncinya dan jejaki ketepatan serta rentetan jawapan betul anda.',
        'faq' => [
            [
                'question' => 'Bagaimanakah skor dikira?',
                'answer' => 'Hanya percubaan pertama anda bagi setiap not dikira. Menggunakan petunjuk dikira sebagai salah, dan melangkau not tidak mengubah skor.',
            ],
            [
                'question' => 'Adakah oktaf penting?',
                'answer' => 'Ya. Setiap kedudukan pada paksi not ialah satu kekunci yang tepat, jadi huruf yang betul dalam oktaf lain dianggap salah. Setiap C pada papan kekunci diberi label untuk membantu anda mencari arah.',
            ],
            [
                'question' => 'Bolehkah saya menjawab menggunakan piano saya sendiri?',
                'answer' => 'Boleh, dengan piano digital yang disambungkan melalui MIDI dalam pelayar yang menyokongnya, seperti Chrome, Edge atau Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Papan kekunci piano',
            'staff' => 'Paksi not dengan satu not untuk dibaca',
            'prompt' => 'Kekunci manakah not ini?',
            'correct_answer' => 'Betul, ia ialah :note',
            'wrong_answer' => 'Itu ialah :note. Cuba lagi.',
            'score' => 'Percubaan pertama',
            'accuracy' => 'Ketepatan',
            'streak' => 'Rentetan',
            'best_streak' => 'Rentetan terbaik',
            'hint' => 'Tunjukkan kekunci',
            'skip' => 'Langkau',
            'reset' => 'Mula semula',
            'connect_midi' => 'Sambung papan kekunci MIDI',
            'midi_connected' => 'Disambungkan: :name',
            'midi_none' => 'Tiada papan kekunci MIDI ditemui. Pasang satu dan ia akan bersambung dengan sendirinya.',
            'midi_denied' => 'Pelayar menyekat akses MIDI. Benarkannya dalam tetapan tapak dan cuba lagi.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Metronom Dalam Talian - Klik BPM Percuma dengan Tap Tempo',
        'description' => 'Kekalkan rentak yang stabil dengan metronom dalam talian dari 30 hingga 250 BPM, dengan ketukan pertama beraksen, subbahagian dan tap tempo.',
        'faq' => [
            [
                'question' => 'Apakah maksud BPM?',
                'answer' => 'Ketukan seminit (beats per minute). Pada 60 BPM terdapat satu ketukan setiap saat, dan pada 120 BPM dua ketukan.',
            ],
            [
                'question' => 'Bagaimanakah cara mengetahui tempo sesebuah lagu?',
                'answer' => 'Tekan Tap pada setiap ketukan. Selepas beberapa ketikan, metronom memaparkan tempo purata. Tunggu dua saat untuk bermula semula.',
            ],
            [
                'question' => 'Pada tempo berapakah saya patut berlatih?',
                'answer' => 'Mulakan pada kelajuan yang membolehkan anda bermain tanpa kesilapan, walaupun terasa perlahan. Naikkan sebanyak 2 hingga 5 BPM setelah anda dapat memainkan petikan itu dengan bersih beberapa kali berturut-turut.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'Perlahan 1 BPM',
            'faster' => 'Laju 1 BPM',
            'start' => 'Mula',
            'stop' => 'Berhenti',
            'tap' => 'Ketik tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Kalkulator Peratusan',
        'title' => 'Kalkulator Peratusan - Peratus Daripada, Kenaikan & Diskaun',
        'description' => 'Kira peratusan sesuatu nombor, berapa peratus satu nombor daripada nombor lain, perubahan peratusan, atau harga selepas diskaun atau kenaikan.',
        'faq' => [
            [
                'question' => 'Bagaimana cara mengira peratusan sesuatu nombor?',
                'answer' => 'Darabkan nombor itu dengan peratusan, kemudian bahagikan dengan 100. 20% daripada 150 ialah 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Bagaimana cara mengira peratus kenaikan?',
                'answer' => 'Tolak nombor lama daripada nombor baharu, bahagikan dengan nombor lama, kemudian darabkan dengan 100. Daripada 80 kepada 100 ialah (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Mengapakah kenaikan 20% diikuti penurunan 20% tidak kembali kepada nilai asal?',
                'answer' => 'Setiap peratusan diambil daripada nombor yang berbeza. 100 campur 20% ialah 120, dan 20% daripada 120 ialah 24, jadi anda berakhir pada 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Peratusan',
            'number' => 'Nombor',
            'part' => 'Bahagian',
            'whole' => 'Keseluruhan',
            'from_value' => 'Nombor lama',
            'to_value' => 'Nombor baharu',
        ],
        'labels' => [
            'result' => 'Hasil',
            'remaining' => 'Baki',
            'increase' => 'Kenaikan',
            'decrease' => 'Penurunan',
            'difference' => 'Perbezaan',
            'added' => 'Ditambah',
            'saved' => 'Ditolak',
            'percent' => 'Peratusan',
            'number' => 'Nombor',
            'part' => 'Bahagian',
            'whole' => 'Keseluruhan',
            'from_value' => 'Nombor lama',
            'to_value' => 'Nombor baharu',
            'formula' => 'Formula',
            'whole_required' => 'Keseluruhan tidak boleh 0',
            'from_required' => 'Nombor lama tidak boleh 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Kalkulator Umur',
        'title' => 'Kalkulator Umur - Umur Tepat dalam Tahun, Bulan & Hari',
        'description' => 'Ketahui umur tepat anda dalam tahun, bulan dan hari berdasarkan tarikh lahir, serta jumlah hari anda telah hidup dan masa sehingga hari lahir seterusnya.',
        'faq' => [
            [
                'question' => 'Bagaimanakah umur dikira?',
                'answer' => 'Ia mengira tahun penuh sejak tarikh lahir, kemudian bulan penuh, kemudian baki hari. Tahun lompat dan panjang bulan yang berbeza diambil kira.',
            ],
            [
                'question' => 'Bolehkah saya mengetahui umur saya pada tarikh lain?',
                'answer' => 'Boleh. Tukar tarikh kedua kepada mana-mana hari selepas tarikh lahir, sama ada pada masa lalu atau akan datang.',
            ],
            [
                'question' => 'Bagaimana jika saya dilahirkan pada 29 Februari?',
                'answer' => 'Pada tahun yang tiada 29 Februari, kalkulator ini mengira hari lahir anda pada 28 Februari.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Tarikh lahir',
            'on_date' => 'Umur pada tarikh ini',
        ],
        'labels' => [
            'age' => 'Umur',
            'next_birthday' => 'Masa ke hari lahir seterusnya',
            'born_on' => 'Dilahirkan pada',
            'total_months' => 'Jumlah bulan',
            'total_weeks' => 'Jumlah minggu',
            'total_days' => 'Jumlah hari',
            'total_hours' => 'Jumlah jam',
            'next_age' => 'Umur pada hari lahir seterusnya',
            'date_required' => 'Masukkan kedua-dua tarikh',
            'birth_after' => 'Tarikh lahir mestilah sebelum tarikh yang satu lagi',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Kalkulator BMI',
        'title' => 'Kalkulator BMI - Indeks Jisim Badan dalam kg atau lb',
        'description' => 'Kira indeks jisim badan (BMI) anda berdasarkan ketinggian dan berat, lihat kategorinya dan ketahui julat berat badan sihat untuk ketinggian anda.',
        'faq' => [
            [
                'question' => 'Bagaimanakah BMI dikira?',
                'answer' => 'BMI ialah berat badan anda dalam kilogram dibahagikan dengan kuasa dua ketinggian anda dalam meter. Pada 65 kg dan 1.70 m, BMI ialah 65 ÷ (1.70 × 1.70) = 22.5.',
            ],
            [
                'question' => 'Kategori manakah yang patut saya pilih?',
                'answer' => 'Kategori WHO digunakan di peringkat antarabangsa. Kategori Asia-Pasifik meletakkan berat berlebihan bermula pada 23 dan obesiti pada 25, kerana risiko kesihatan muncul pada BMI yang lebih rendah dalam kalangan banyak populasi Asia.',
            ],
            [
                'question' => 'Adakah BMI tepat untuk semua orang?',
                'answer' => 'Tidak. BMI tidak dapat membezakan otot daripada lemak, jadi ia boleh mengelirukan bagi atlet dan warga emas. Ia tidak sesuai untuk wanita mengandung, dan kanak-kanak memerlukan carta mengikut umur dan jantina mereka. Doktor boleh menilai kesihatan anda dengan betul.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Ketinggian (cm)',
            'weight_kg' => 'Berat (kg)',
            'height_ft' => 'Ketinggian (kaki)',
            'height_in' => 'Ketinggian (inci)',
            'weight_lb' => 'Berat (paun)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Julat berat badan sihat',
            'for_your_height' => 'untuk ketinggian anda',
            'underweight' => 'Berat kurang',
            'healthy' => 'Berat sihat',
            'overweight' => 'Berat berlebihan',
            'obese' => 'Obesiti',
            'size_required' => 'Masukkan ketinggian dan berat anda',
            'height_unlikely' => 'Semak ketinggian. Ia mestilah antara 50 dan 300 cm',
            'note' => 'Untuk orang dewasa sahaja. BMI ialah ukuran saringan, bukan diagnosis.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Pemotong Imej',
        'title' => 'Potong Imej Dalam Talian - Pemotong Foto Percuma',
        'description' => 'Potong imej JPG, PNG atau WebP dengan menyeret kotak, dengan nisbah tetap seperti segi empat sama, 16:9 dan 4:5 atau saiz tepat dalam piksel. Berjalan dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Bagaimanakah cara memotong mengikut saiz tepat?',
                'answer' => 'Taip lebar dan tinggi dalam piksel, kemudian seret kotak ke bahagian yang anda mahu kekalkan.',
            ],
            [
                'question' => 'Adakah pemangkasan mengurangkan kualiti?',
                'answer' => 'Bahagian yang anda kekalkan tidak diubah saiznya. PNG kekal tanpa kehilangan kualiti (lossless), manakala JPG atau WebP disimpan semula pada kualiti tinggi.',
            ],
            [
                'question' => 'Adakah imej saya dimuat naik?',
                'answer' => 'Tidak. Imej dipangkas dalam pelayar anda dan tidak pernah meninggalkan peranti anda.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Kawasan pangkas: seret atau gunakan kekunci anak panah untuk menggerakkannya',
            'unsupported' => 'Pelayar anda tidak dapat membuka imej ini. Cuba fail PNG, JPG, GIF atau WebP',
            'original_size' => 'asalnya :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Penjana Kata Laluan',
        'title' => 'Penjana Kata Laluan Kukuh - Rawak & Selamat',
        'description' => 'Jana kata laluan rawak yang kukuh. Pilih panjang dan sama ada mahu menggunakan huruf besar, huruf kecil, nombor dan simbol. Dicipta dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Berapa panjang kata laluan yang sepatutnya?',
                'answer' => 'Gunakan sekurang-kurangnya 12 aksara, dan 16 atau lebih untuk akaun penting. Panjang tambahan memberi lebih kekuatan berbanding simbol tambahan.',
            ],
            [
                'question' => 'Adakah kata laluan ini selamat digunakan?',
                'answer' => 'Ya. Kata laluan ini datang daripada penjana rawak kriptografi pelayar anda dan tidak pernah dihantar atau disimpan. Simpan yang anda gunakan dalam pengurus kata laluan.',
            ],
            [
                'question' => 'Apakah aksara yang kelihatan serupa?',
                'answer' => 'Aksara yang mudah dikelirukan: I, l dan 1, serta O, o dan 0. Tinggalkan aksara ini jika seseorang perlu membaca atau menaip kata laluan secara manual.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Hidupkan sekurang-kurangnya satu jenis aksara',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Penjana Lorem Ipsum',
        'title' => 'Penjana Lorem Ipsum - Teks Pengganti',
        'description' => 'Jana teks pengganti lorem ipsum mengikut perenggan, ayat atau perkataan, sebagai teks biasa atau dengan teg perenggan HTML.',
        'faq' => [
            [
                'question' => 'Apakah itu lorem ipsum?',
                'answer' => 'Teks Latin yang diacak untuk mengisi susun atur sebelum teks sebenar siap. Ia berdasarkan karya Cicero pada 45 SM.',
            ],
            [
                'question' => 'Mengapa tidak guna teks sebenar?',
                'answer' => 'Teks yang boleh dibaca menarik perhatian kepada maksudnya. Teks pengganti membolehkan orang menilai susun atur, fon dan jarak.',
            ],
            [
                'question' => 'Boleh saya dapatkannya dalam HTML?',
                'answer' => 'Ya. Hidupkan pilihan teg HTML untuk membungkus setiap perenggan dalam teg <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Penyemak Perbezaan Teks',
        'title' => 'Perbezaan Teks - Bandingkan Dua Teks Dalam Talian',
        'description' => 'Bandingkan dua teks dan lihat apa yang ditambah, dibuang atau diubah, baris demi baris dan perkataan demi perkataan. Teks anda kekal dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Apakah maksud warna-warna itu?',
                'answer' => 'Baris merah hanya ada dalam teks asal dan baris hijau hanya ada dalam teks yang diubah. Perkataan yang berbeza dalam sesuatu baris diserlahkan dengan lebih jelas.',
            ],
            [
                'question' => 'Bolehkah saya mengabaikan ruang atau huruf besar?',
                'answer' => 'Ya. Hidupkan Abaikan ruang atau Abaikan huruf besar/kecil, dan baris yang berbeza dari segi itu sahaja dianggap sama.',
            ],
            [
                'question' => 'Apakah yang diberikan oleh Salin?',
                'answer' => 'Diff bersepadu (unified diff), format yang digunakan oleh Git dan alat tampung, dengan − untuk baris yang dibuang dan + untuk baris yang ditambah.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Tampal versi pertama di sini',
            'placeholder_changed' => 'Tampal versi kedua di sini',
            'empty' => 'Tampal dua versi teks untuk melihat perbezaannya.',
            'identical' => 'Kedua-dua teks adalah sama',
            'added' => 'Baris ditambah: :count',
            'removed' => 'Baris dibuang: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Penguji Regex',
        'title' => 'Penguji Regex - Uji Ungkapan Nalar Dalam Talian',
        'description' => 'Uji ungkapan nalar (regex) pada teks anda. Lihat setiap padanan yang diserlahkan beserta kedudukan dan kumpulannya, serta pratonton gantian.',
        'faq' => [
            [
                'question' => 'Sintaks regex yang manakah digunakan?',
                'answer' => 'JavaScript, seperti yang dijalankan oleh pelayar anda. Kebanyakan corak berfungsi sama dalam PHP, Python dan Java, tetapi sesetengah ciri berbeza, seperti lookbehind dan kumpulan bernama.',
            ],
            [
                'question' => 'Bagaimanakah cara menggunakan kumpulan dalam gantian?',
                'answer' => 'Tulis $1 untuk kumpulan pertama, $2 untuk kumpulan kedua, $<name> untuk kumpulan bernama dan $& untuk keseluruhan padanan.',
            ],
            [
                'question' => 'Mengapakah ia menyatakan corak saya mengambil masa terlalu lama?',
                'answer' => 'Ulangan bersarang seperti (a+)+ boleh menyebabkan enjin mencuba sejumlah besar kombinasi. Ujian dihentikan selepas 2 saat supaya halaman tidak membeku.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'cth. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Tampal teks untuk dicari',
            'placeholder_replacement' => 'cth. $1',
            'hint_pattern' => 'Tanpa garis condong di sekelilingnya. Tetapkan bendera di atas.',
            'hint_replacement' => 'Pilihan. Isikan untuk melihat teks selepas digantikan.',
            'empty' => 'Masukkan corak untuk melihat padanannya.',
            'match_count' => 'Padanan: :count',
            'replaced' => 'Selepas digantikan',
            'too_slow' => 'Corak ini mengambil masa terlalu lama. Ringkaskannya, contohnya dengan membuang ulangan bersarang.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Pengecil HTML, CSS & JavaScript',
        'title' => 'Pengecil HTML, CSS & JS - Kecilkan Kod Dalam Talian',
        'description' => 'Buang komen dan ruang berlebihan daripada HTML, CSS atau JavaScript supaya halaman dimuatkan lebih pantas. Kod diproses dalam pelayar anda.',
        'faq' => [
            [
                'question' => 'Adakah pengecilan (minify) mengubah cara kod saya berfungsi?',
                'answer' => 'Tidak. Alat ini hanya membuang komen dan ruang kosong yang diabaikan oleh pelayar. Ia tidak menamakan semula pemboleh ubah atau menulis semula kod anda.',
            ],
            [
                'question' => 'Bolehkah saya menukar kod yang telah dikecilkan kepada kod yang mudah dibaca?',
                'answer' => 'Boleh, gunakan Code Beautifier untuk menambah semula pemisah baris dan inden. Komen telah hilang selama-lamanya, jadi simpan fail asal anda.',
            ],
            [
                'question' => 'Mengapa hasil JavaScript lebih besar berbanding pengecil lain?',
                'answer' => 'Alat binaan seperti Terser juga memendekkan nama pemboleh ubah dan menulis semula ungkapan. Ini menjimatkan lebih banyak ruang, tetapi boleh merosakkan kod yang bergantung pada nama.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'JavaScript ini mempunyai ralat sintaks',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Pemformat YAML',
        'title' => 'Pemformat & Pengesah YAML - Betulkan Inden Dalam Talian',
        'description' => 'Format YAML dengan inden yang konsisten, semak ralatnya dan isih kuncinya. Komen, petikan dan nombor kekal seperti yang anda tulis.',
        'faq' => [
            [
                'question' => 'Adakah komen saya dikekalkan?',
                'answer' => 'Ya. Komen kekal bersebelahan kunci atau nilai yang dimilikinya. Baris kosong akan dibuang.',
            ],
            [
                'question' => 'Adakah pemformatan mengubah nilai saya?',
                'answer' => 'Tidak. Nilai seperti 1.10, yes dan 0o14 ditulis semula tepat seperti yang ditaip, dan teks bertanda petikan kekal bertanda petikan.',
            ],
            [
                'question' => 'Mengapa YAML tidak menerima tab?',
                'answer' => 'Piawaian YAML hanya membenarkan ruang untuk inden. Gantikan setiap tab dengan ruang, kemudian format semula.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML tidak sah',
            'comments_removed' => 'Komen tidak dapat dikekalkan dalam fail ini',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Penerang Ungkapan Cron',
        'title' => 'Penerang Ungkapan Cron - Maksud & Masa Larian Seterusnya',
        'description' => 'Tampal jadual cron untuk melihat maksud setiap medan dan masa seterusnya ia akan dijalankan dalam zon waktu anda.',
        'faq' => [
            [
                'question' => 'Apakah maksud lima medan itu?',
                'answer' => 'Dari kiri ke kanan: minit, jam, hari dalam bulan, bulan dan hari dalam minggu. Asterisk bermaksud setiap nilai.',
            ],
            [
                'question' => 'Apakah maksud */15?',
                'answer' => 'Setiap 15 unit, bermula dari nilai terendah. Dalam medan minit, ia bermaksud pada minit ke-0, 15, 30 dan 45 selepas jam.',
            ],
            [
                'question' => 'Mengapa tugas saya dijalankan pada hari yang tidak dijangka?',
                'answer' => 'Jika anda menetapkan kedua-dua hari dalam bulan dan hari dalam minggu, cron akan berjalan apabila salah satu padan, bukan hanya apabila kedua-duanya padan.',
            ],
        ],
        'labels' => [
            'minute' => 'Minit',
            'hour' => 'Jam',
            'day' => 'Hari dalam bulan',
            'month' => 'Bulan',
            'weekday' => 'Hari dalam minggu',
            'every_minute' => 'setiap minit',
            'every_hour' => 'setiap jam',
            'every_day' => 'setiap hari',
            'every_month' => 'setiap bulan',
            'every_weekday' => 'setiap hari dalam minggu',
            'either_day' => 'Dijalankan apabila sama ada hari dalam bulan atau hari dalam minggu sepadan.',
            'next_runs' => 'Larian seterusnya',
            'never' => 'Jadual ini tidak pernah dijalankan kerana tarikh tersebut tidak wujud.',
            'five_fields' => 'Jadual cron memerlukan 5 medan: ":line"',
            'seconds_field' => 'Ini kelihatan seperti jadual dengan medan saat. Buang medan pertama dan gunakan 5 medan: ":line"',
            'invalid_field' => ':field: ":value" tidak sah',
        ],
    ],

    'html-entities' => [
        'name' => 'Pengekod & Penyahkod Entiti HTML',
        'title' => 'Pengekod & Penyahkod Entiti HTML - Escape HTML Dalam Talian',
        'description' => 'Tukarkan aksara seperti <, > dan & kepada entiti HTML supaya dipaparkan sebagai teks, atau tukarkan entiti kembali kepada aksara biasa.',
        'faq' => [
            [
                'question' => 'Bilakah saya perlu mengekod HTML?',
                'answer' => 'Apabila anda mahu halaman memaparkan kod atau aksara khas sebagai teks. Tanpa pengekodan, pelayar akan membaca <b> sebagai teg dan bukannya memaparkannya.',
            ],
            [
                'question' => 'Aksara manakah yang sentiasa dikodkan?',
                'answer' => 'Lima aksara yang mempunyai makna dalam HTML: &, <, >, " dan \'. Hidupkan pilihan untuk turut mengekod aksara beraksen, simbol dan emoji.',
            ],
            [
                'question' => 'Adakah pengekodan menjadikan input pengguna selamat?',
                'answer' => 'Ia selamat untuk teks di antara teg dan dalam atribut yang diapit tanda petikan. Ia tidak mencukupi di dalam skrip, gaya atau pautan, jadi gunakan escaping milik framework anda di situ.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Buang Baris Pendua',
        'title' => 'Buang Baris Pendua Dalam Talian - Kemas Senarai',
        'description' => 'Padam baris berulang daripada senarai dan kekalkan yang pertama bagi setiap satu, mengikut susunan asal. Berguna untuk e-mel, kata kunci dan log.',
        'faq' => [
            [
                'question' => 'Salinan baris yang mana dikekalkan?',
                'answer' => 'Yang pertama. Baris selebihnya kekal dalam susunan yang sama.',
            ],
            [
                'question' => 'Mengapa dua baris yang nampak sama kedua-duanya dikekalkan?',
                'answer' => 'Mungkin ada perbezaan huruf besar atau ruang. Hidupkan Abaikan huruf besar/kecil dan Pangkas baris untuk menganggapnya sama.',
            ],
            [
                'question' => 'Adakah terdapat had saiz?',
                'answer' => 'Tiada had tetap. Senarai dengan ratusan ribu baris berfungsi pada kebanyakan komputer, kerana semuanya dijalankan dalam pelayar anda.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Isih Baris',
        'title' => 'Isih Baris Mengikut Abjad Dalam Talian - A hingga Z, Panjang, Rawak',
        'description' => 'Susun senarai mengikut abjad, terbalikkan, isih mengikut panjang baris atau kocok secara rawak.',
        'faq' => [
            [
                'question' => 'Bagaimanakah nombor diisih?',
                'answer' => 'Dengan Isih nombor mengikut nilai dihidupkan, "item 2" muncul sebelum "item 10". Matikan untuk membandingkan digit demi digit.',
            ],
            [
                'question' => 'Bagaimanakah huruf beraksen diisih?',
                'answer' => 'Mengikut abjad bahasa yang anda gunakan untuk melihat laman ini, jadi huruf seperti é atau ñ diletakkan di tempat yang dijangka oleh penutur asli.',
            ],
            [
                'question' => 'Bolehkah saya mengocok senarai lebih daripada sekali?',
                'answer' => 'Boleh. Pilih susunan lain kemudian Kocok lagi, atau sunting teks, untuk mendapatkan susunan rawak baharu.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Penjana Teks Menarik',
        'title' => 'Penjana Teks Menarik - Fon Salin & Tampal',
        'description' => 'Tukarkan teks biasa kepada gaya tebal, condong, skrip, gotik dan lain-lain untuk disalin ke bio media sosial, hantaran dan sembang.',
        'faq' => [
            [
                'question' => 'Adakah ini fon sebenar?',
                'answer' => 'Bukan. Ia ialah aksara Unicode khas yang kelihatan seperti huruf bergaya, jadi rupanya kekal walau di mana anda menampalnya.',
            ],
            [
                'question' => 'Mengapa saya nampak kotak kosong?',
                'answer' => 'Peranti atau aplikasi tidak mempunyai fon untuk aksara tersebut. Cuba gaya lain, kerana tebal dan condong berfungsi di paling banyak tempat.',
            ],
            [
                'question' => 'Adakah terdapat sebarang kelemahan?',
                'answer' => 'Pembaca skrin mungkin melangkau huruf-huruf ini atau membacanya satu demi satu, dan carian tidak selalu menemuinya. Gunakannya untuk perhiasan, bukan untuk maklumat penting.',
            ],
        ],
        'labels' => [
            'bold' => 'Tebal',
            'italic' => 'Condong',
            'bold_italic' => 'Tebal condong',
            'sans_bold' => 'Tebal moden',
            'sans_italic' => 'Condong moden',
            'script' => 'Skrip',
            'bold_script' => 'Skrip tebal',
            'gothic' => 'Gothic',
            'double_struck' => 'Garis berganda',
            'monospace' => 'Mesin taip',
            'circled' => 'Bulatan',
            'squared' => 'Petak',
            'wide' => 'Lebar',
            'strikethrough' => 'Garis lorek',
            'underline' => 'Garis bawah',
            'upside_down' => 'Terbalik',
            'copy' => 'Salin',
            'copied' => 'Disalin!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Penjana Favicon',
        'title' => 'Penjana Favicon - Cipta favicon.ico & Ikon Aplikasi daripada Imej',
        'description' => 'Tukarkan logo atau foto menjadi favicon.ico dan semua saiz ikon yang diperlukan oleh laman web, lengkap dengan HTML untuk menambahnya.',
        'faq' => [
            [
                'question' => 'Apakah kandungan muat turun?',
                'answer' => 'ZIP yang mengandungi favicon.ico (16, 32 dan 48 piksel), ikon PNG dari 16 hingga 512 piksel, ikon Apple touch, manifes web dan kod HTML.',
            ],
            [
                'question' => 'Imej apakah yang patut saya gunakan?',
                'answer' => 'Imej segi empat sama sekurang-kurangnya 512 × 512 piksel dengan bentuk yang ringkas. Butiran kecil dan teks panjang akan hilang pada 16 piksel.',
            ],
            [
                'question' => 'Mengapa favicon lama saya masih dipaparkan?',
                'answer' => 'Pelayar menyimpan favicon untuk tempoh yang lama. Buka halaman dalam tetingkap peribadi atau kosongkan cache untuk melihat yang baharu.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Fail ini tidak dapat dibaca sebagai imej',
            'small_image' => 'Imej ini hanya :size piksel. Ikon yang lebih besar mungkin kelihatan kabur, jadi gunakan sekurang-kurangnya 512 × 512 jika boleh.',
            'html_heading' => 'Tambahkan ini di dalam <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Roda Putar',
        'title' => 'Roda Putar - Putar Roda untuk Memilih Nama Secara Rawak',
        'description' => 'Tambah nama atau pilihan, putar roda dan biarkan ia memilih satu secara rawak. Untuk hadiah cabutan, bilik darjah, permainan dan membuat keputusan.',
        'faq' => [
            [
                'question' => 'Adakah roda ini adil?',
                'answer' => 'Ya. Setiap entri mempunyai peluang yang sama pada setiap putaran. Pemenang dipilih oleh penjana rawak selamat pelayar anda sebelum roda mula berputar.',
            ],
            [
                'question' => 'Bolehkah saya beri satu entri peluang yang lebih baik?',
                'answer' => 'Boleh. Tambahkannya pada lebih daripada satu baris, dan setiap baris mendapat kepingannya sendiri.',
            ],
            [
                'question' => 'Bagaimanakah cara memilih beberapa pemenang yang berbeza?',
                'answer' => 'Hidupkan Buang pemenang selepas setiap putaran, supaya tiada sesiapa boleh menang dua kali.',
            ],
        ],
        'labels' => [
            'entry' => 'Pilihan :number',
            'entries' => 'Entri (satu setiap baris)',
            'spin' => 'Putar',
            'winner' => 'Pemenangnya ialah',
            'history' => 'Keputusan sebelumnya',
            'need_two' => 'Tambah sekurang-kurangnya dua entri untuk memutar.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Penukar Zon Waktu',
        'title' => 'Penukar Zon Waktu - Bandingkan Waktu di Seluruh Dunia',
        'description' => 'Tukar tarikh dan waktu ke zon waktu lain dan lihat pukul berapa di bandar-bandar utama. Waktu jimat siang disertakan.',
        'faq' => [
            [
                'question' => 'Adakah waktu jimat siang diambil kira?',
                'answer' => 'Ya. Penukar ini menggunakan peraturan yang berlaku di setiap bandar pada tarikh yang anda pilih, bukan peraturan hari ini.',
            ],
            [
                'question' => 'Apakah UTC?',
                'answer' => 'Waktu Universal Berkoordinat, iaitu piawaian yang menjadi asas pengukuran semua zon waktu. UTC+7 ialah 7 jam lebih awal daripadanya.',
            ],
            [
                'question' => 'Bandar saya tiada dalam senarai. Apa yang perlu saya pilih?',
                'answer' => 'Pilih bandar dalam zon waktu yang sama. Bagi kebanyakan negara, ibu negara atau bandar terbesar ialah padanan yang baik.',
            ],
        ],
        'fields' => [
            'date' => 'Tarikh',
            'time' => 'Waktu',
        ],
        'labels' => [
            'difference' => 'Perbezaan waktu',
            'ahead' => ':city lebih awal :hours',
            'behind' => ':city lebih lewat :hours',
            'same_time' => 'Waktu yang sama',
            'skipped' => 'Jam dimajukan pada ketika ini, jadi waktu ini tidak wujud dalam zon waktu pertama. Waktu sah yang seterusnya digunakan.',
            'date_required' => 'Masukkan tarikh dan waktu',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Kalkulator VAT',
        'title' => 'Kalkulator VAT - Tambah atau Buang VAT & GST',
        'description' => 'Tambah VAT pada harga, atau cari harga bersih dan cukai dalam harga yang sudah termasuk VAT. Berfungsi dengan sebarang kadar, termasuk GST dan cukai jualan.',
        'faq' => [
            [
                'question' => 'Bagaimana cara membuang VAT daripada harga?',
                'answer' => 'Bahagikan harga dengan 1 campur kadar. Dengan VAT 20%, 120 ÷ 1.20 = 100, jadi VAT ialah 20.',
            ],
            [
                'question' => 'Mengapa saya tidak boleh tolak 20% daripada jumlah keseluruhan?',
                'answer' => 'Kerana VAT ialah 20% daripada harga bersih, bukan daripada jumlah keseluruhan. 20% daripada 120 ialah 24, tetapi VAT di dalamnya hanyalah 20.',
            ],
            [
                'question' => 'Kadar mana yang perlu saya gunakan?',
                'answer' => 'Kadar bergantung pada negara dan produk. Semak kadar semasa dengan pihak berkuasa cukai anda.',
            ],
        ],
        'fields' => [
            'price' => 'Harga',
            'vat_rate' => 'Kadar VAT',
        ],
        'labels' => [
            'net' => 'Harga tanpa VAT',
            'vat' => 'VAT',
            'gross' => 'Harga dengan VAT',
            'price_required' => 'Masukkan harga',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Kalkulator Gaji Vietnam',
        'title' => 'Kalkulator Gaji Kasar ke Bersih Vietnam 2027',
        'description' => 'Tukar gaji Vietnam daripada gaji kasar kepada gaji bersih atau sebaliknya, dengan kadar insurans 2027, potongan keluarga dan cukai pendapatan peribadi.',
        'faq' => [
            [
                'question' => 'Bagaimanakah gaji bersih dikira di Vietnam?',
                'answer' => 'Gaji bersih ialah gaji kasar tolak insurans wajib (10.5%) dan cukai pendapatan peribadi. Cukai dikenakan ke atas baki selepas insurans dan potongan keluarga.',
            ],
            [
                'question' => 'Apakah potongan keluarga?',
                'answer' => '15.5 juta VND sebulan untuk diri sendiri dan 6.2 juta VND bagi setiap tanggungan yang didaftarkan.',
            ],
            [
                'question' => 'Apakah gaji insurans?',
                'answer' => 'Gaji yang diisytiharkan oleh syarikat anda untuk insurans sosial. Jika lebih rendah daripada gaji kasar anda, masukkannya. Biarkan 0 untuk menggunakan gaji penuh.',
            ],
        ],
        'fields' => [
            'salary' => 'Gaji bulanan (VND)',
            'dependents' => 'Bilangan tanggungan',
            'insurance_salary' => 'Gaji insurans (VND, 0 = gaji penuh)',
        ],
        'labels' => [
            'gross' => 'Gaji kasar',
            'net' => 'Gaji bersih',
            'insurance' => 'Insurans',
            'social' => 'Insurans sosial',
            'health' => 'Insurans kesihatan',
            'unemployment' => 'Insurans pengangguran',
            'income' => 'Pendapatan sebelum cukai',
            'personal_deduction' => 'Potongan peribadi',
            'dependents_deduction' => 'Potongan tanggungan',
            'taxable' => 'Pendapatan boleh dicukai',
            'tax' => 'Cukai pendapatan peribadi',
            'note' => 'Anggaran untuk pemastautin cukai dengan kontrak buruh 3 bulan atau lebih, menggunakan peraturan yang terpakai mulai 1 Januari 2027. Elaun bebas cukai tidak termasuk.',
            'salary_required' => 'Masukkan gaji',
            'salary_too_high' => 'Gaji ini terlalu tinggi untuk dikira',
            'insurance_too_high' => 'Gaji insurans terlalu tinggi untuk gaji ini',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Kalkulator Tip',
        'title' => 'Kalkulator Tip - Bahagi Bil dengan Tip',
        'description' => 'Kira tip pada bil dan jumlah yang perlu dibayar oleh setiap orang apabila bil dibahagi.',
        'faq' => [
            [
                'question' => 'Berapakah tip yang patut saya beri?',
                'answer' => 'Ia bergantung pada negara. Di Amerika Syarikat, 15% hingga 20% lazim di restoran, manakala di banyak negara lain caj perkhidmatan sudah termasuk atau jumlah kecil sudah memadai.',
            ],
            [
                'question' => 'Patutkah saya memberi tip atas jumlah sebelum atau selepas cukai?',
                'answer' => 'Kedua-duanya boleh. Jumlah sebelum cukai ialah pilihan tradisional dan memberikan tip yang sedikit lebih rendah.',
            ],
            [
                'question' => 'Apakah fungsi pembundaran ke atas?',
                'answer' => 'Setiap bahagian dinaikkan kepada jumlah bulat seterusnya, dan lebihannya ditambah pada tip.',
            ],
        ],
        'fields' => [
            'bill' => 'Bil',
            'tip_percent' => 'Tip',
            'people' => 'Bilangan orang',
        ],
        'labels' => [
            'per_person' => 'Setiap orang membayar',
            'tip' => 'Tip',
            'bill' => 'Bil',
            'total' => 'Jumlah termasuk tip',
            'people' => 'Bilangan orang',
            'tip_per_person' => 'Tip setiap orang',
            'bill_required' => 'Masukkan jumlah bil',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Kalkulator GPA',
        'title' => 'Kalkulator GPA - Purata Nilai Gred mengikut Kredit',
        'description' => 'Kira purata nilai gred anda daripada gred huruf pada skala 4.0, atau purata berpemberat bagi gred nombor pada mana-mana skala.',
        'faq' => [
            [
                'question' => 'Bagaimanakah GPA dikira?',
                'answer' => 'Darabkan mata setiap gred dengan kredit kursus, tambahkan hasilnya dan bahagikan dengan jumlah kredit.',
            ],
            [
                'question' => 'Berapakah mata bagi setiap huruf?',
                'answer' => 'A ialah 4, B ialah 3, C ialah 2, D ialah 1 dan F ialah 0. Tanda tambah menambah 0.3 dan tanda tolak menolak 0.3, tetapi A+ juga dikira sebagai 4.',
            ],
            [
                'question' => 'Bolehkah saya menggunakannya untuk gred daripada 10, 20 atau 100?',
                'answer' => 'Boleh. Pilih gred nombor dan masukkan setiap gred pada skala yang sama. Keputusannya juga mengikut skala tersebut.',
            ],
        ],
        'labels' => [
            'course' => 'Kursus',
            'credits' => 'Kredit',
            'grade' => 'Gred',
            'add' => 'Tambah kursus',
            'remove' => 'Alih keluar kursus',
            'gpa' => 'GPA',
            'average' => 'Purata',
            'total_credits' => 'Jumlah kredit',
            'empty' => 'Pilih gred untuk sekurang-kurangnya satu kursus.',
        ],
    ],

    'online-timer' => [
        'name' => 'Pemasa Dalam Talian',
        'title' => 'Pemasa Dalam Talian, Jam Randik & Pomodoro - Percuma dengan Bunyi',
        'description' => 'Pemasa undur dengan bunyi, jam randik dengan catatan pusingan dan pemasa Pomodoro untuk kerja yang fokus, semuanya dalam satu halaman.',
        'faq' => [
            [
                'question' => 'Adakah pemasa terus berjalan di tab lain?',
                'answer' => 'Ya. Ia terus mengira dan masih berbunyi semasa anda menggunakan tab lain, dan baki masa dipaparkan pada tajuk tab. Jangan tutup tab atau biarkan komputer tidur.',
            ],
            [
                'question' => 'Mengapa saya tidak mendengar bunyi?',
                'answer' => 'Pastikan Bunyi dihidupkan, tab tidak dibisukan dan volum dikuatkan. Pada telefon, matikan juga mod senyap.',
            ],
            [
                'question' => 'Apakah teknik Pomodoro?',
                'answer' => 'Anda bekerja selama 25 minit, kemudian berehat selama 5 minit. Selepas empat sesi, anda mengambil rehat yang lebih panjang selama 15 minit.',
            ],
        ],
        'labels' => [
            'hours' => 'Jam',
            'minutes' => 'Minit',
            'seconds' => 'Saat',
            'minutes_short' => 'min',
            'start' => 'Mula',
            'pause' => 'Jeda',
            'lap' => 'Pusingan',
            'skip' => 'Langkau',
            'finished' => 'Masa sudah tamat!',
            'focus' => 'Fokus',
            'short_break' => 'Rehat singkat',
            'long_break' => 'Rehat panjang',
            'sessions' => 'Sesi selesai',
            'lap_time' => 'Masa pusingan',
            'total_time' => 'Jumlah masa',
        ],
    ],
];

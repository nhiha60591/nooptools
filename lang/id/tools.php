<?php

return [
    'json-formatter' => [
        'name' => 'Formatter JSON',
        'title' => 'Formatter & Validator JSON Online',
        'description' => 'Format, validasi, minify, dan urutkan JSON. Error menunjukkan baris dan kolom yang tepat.',
        'faq' => [
            [
                'question' => 'Apakah JSON saya dikirim ke server?',
                'answer' => 'Tidak. Pemformatan dan validasi berjalan sepenuhnya di browser Anda.',
            ],
            [
                'question' => 'Bisakah saya juga minify JSON?',
                'answer' => 'Bisa. Atur Mode ke Minify untuk menghapus semua spasi.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak valid',
            'location' => 'baris :line, kolom :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Online - Jelajahi JSON sebagai Tree',
        'description' => 'Lihat JSON sebagai tree yang bisa dilipat. Cari key dan value, lalu salin path dari node mana pun.',
        'faq' => [
            [
                'question' => 'Apakah JSON saya dikirim ke server?',
                'answer' => 'Tidak. JSON diurai dan ditampilkan sebagai tree sepenuhnya di browser Anda.',
            ],
            [
                'question' => 'Bagaimana cara mendapatkan path ke sebuah value?',
                'answer' => 'Klik baris mana pun di tree. Path-nya, misalnya $.users[0].name, akan muncul di bawah tree beserta tombol untuk menyalinnya.',
            ],
            [
                'question' => 'Bisakah membuka file besar?',
                'answer' => 'Bisa. Awalnya hanya level teratas yang ditampilkan, dan level yang lebih dalam ditampilkan saat Anda membukanya, sehingga dokumen besar tetap cepat.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak valid',
            'location' => 'baris :line, kolom :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formatter XML',
        'title' => 'Formatter & Beautifier XML Online',
        'description' => 'Rapikan dan validasi XML dengan indentasi pilihan Anda.',
        'faq' => [
            [
                'question' => 'Apakah alat ini memvalidasi XML saya?',
                'answer' => 'Ya. Parser XML browser Anda memeriksa dokumen dan melaporkan error pertama.',
            ],
            [
                'question' => 'Apakah komentar dan CDATA tetap dipertahankan?',
                'answer' => 'Ya. Komentar, bagian CDATA, dan processing instruction dipertahankan apa adanya.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML tidak valid',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formatter SQL',
        'title' => 'Formatter & Beautifier SQL Online',
        'description' => 'Format query SQL untuk MySQL, PostgreSQL, SQLite, SQL Server, dan Oracle.',
        'faq' => [
            [
                'question' => 'Dialek SQL apa saja yang didukung?',
                'answer' => 'SQL standar, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL), dan Oracle PL/SQL.',
            ],
            [
                'question' => 'Apakah query saya dijalankan?',
                'answer' => 'Tidak. Query hanya diformat ulang di browser Anda dan tidak pernah dijalankan.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tidak dapat memformat SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Beautifier HTML, CSS & JS',
        'title' => 'Beautifier HTML, CSS & JavaScript Online',
        'description' => 'Rapikan kode HTML, CSS, dan JavaScript yang di-minify atau berantakan.',
        'faq' => [
            [
                'question' => 'Bisakah alat ini mengembalikan kode yang di-minify?',
                'answer' => 'Ya. Tempel kode yang sudah di-minify dan kode akan diindentasi ulang menjadi baris-baris yang mudah dibaca.',
            ],
            [
                'question' => 'Apakah ini mengubah cara kerja kode saya?',
                'answer' => 'Tidak. Hanya spasi dan jeda baris yang berubah.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Konverter JSON, YAML, XML & CSV',
        'title' => 'Konversi JSON ke YAML, XML, CSV, atau TOML Online',
        'description' => 'Konversi data antara JSON, YAML, XML, CSV, dan TOML ke arah mana pun.',
        'faq' => [
            [
                'question' => 'Bagaimana objek bertingkat ditulis ke CSV?',
                'answer' => 'Setiap baris harus berupa objek. Nilai bertingkat ditulis sebagai teks JSON di dalam selnya.',
            ],
            [
                'question' => 'Bagaimana XML dipetakan ke JSON?',
                'answer' => 'Atribut menjadi kunci yang diawali @, elemen yang berulang menjadi array, dan teks campuran dimasukkan ke #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Input tidak valid',
            'xml_unsupported' => 'Input XML memerlukan browser yang mendukung DOMParser.',
            'csv_needs_rows' => 'Output CSV memerlukan daftar objek, misalnya [{"id": 1}].',
            'row' => 'baris :row',
            'toml_needs_table' => 'Output TOML memerlukan objek JSON di tingkat teratas, misalnya {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown ke HTML',
        'title' => 'Konverter Markdown ke HTML dengan Pratinjau Langsung',
        'description' => 'Konversi Markdown versi GitHub ke HTML dan lihat pratinjau hasilnya.',
        'faq' => [
            [
                'question' => 'Versi Markdown apa yang digunakan?',
                'answer' => 'GitHub Flavored Markdown, termasuk tabel, daftar tugas, dan blok kode berpagar.',
            ],
            [
                'question' => 'Apakah pratinjaunya aman?',
                'answer' => 'Ya. Pratinjau ditampilkan dalam sandbox sehingga skrip tidak dapat berjalan.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML ke Markdown',
        'title' => 'Konverter HTML ke Markdown Online',
        'description' => 'Konversi HTML menjadi CommonMark atau GitHub Flavored Markdown yang rapi langsung di browser Anda.',
        'faq' => [
            [
                'question' => 'Apa perbedaan antara CommonMark dan GFM?',
                'answer' => 'CommonMark adalah standar Markdown yang ketat. GitHub Flavored Markdown dibangun di atasnya dengan tambahan tabel, coretan, dan daftar tugas. Dalam mode CommonMark, tabel dan coretan dipertahankan sebagai HTML, yang memang diizinkan oleh CommonMark.',
            ],
            [
                'question' => 'Apakah skrip dan style ikut dikonversi?',
                'answer' => 'Tidak. Elemen script, style, dan form dihapus karena Markdown tidak memiliki padanannya.',
            ],
            [
                'question' => 'Bisakah saya mengonversi Markdown kembali ke HTML?',
                'answer' => 'Bisa. Gunakan konverter Markdown ke HTML, yang juga menampilkan pratinjau langsung.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Konverter Unix Timestamp',
        'title' => 'Konverter Unix Timestamp ke Tanggal',
        'description' => 'Konversi Unix timestamp ke tanggal dan tanggal ke timestamp, dalam UTC dan zona waktu Anda.',
        'faq' => [
            [
                'question' => 'Detik atau milidetik?',
                'answer' => 'Keduanya. Angka dengan 12 digit atau lebih dibaca sebagai milidetik.',
            ],
            [
                'question' => 'Format tanggal apa saja yang bisa saya masukkan?',
                'answer' => 'ISO 8601 seperti 2026-01-31T09:00:00Z, serta sebagian besar format tanggal umum.',
            ],
        ],
        'labels' => [
            'invalid' => 'Masukkan Unix timestamp atau tanggal.',
            'unix_seconds' => 'Detik Unix',
            'unix_milliseconds' => 'Milidetik Unix',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokal (:zone)',
            'relative' => 'Relatif',
        ],
    ],

    'color-converter' => [
        'name' => 'Konverter Warna',
        'title' => 'Konverter Warna: HEX, RGB, HSL & OKLCH',
        'description' => 'Konversi warna antara HEX, RGB, HSL, dan OKLCH, lengkap dengan transparansi.',
        'faq' => [
            [
                'question' => 'Format input apa saja yang didukung?',
                'answer' => 'HEX (#rgb, #rrggbb, dengan alpha), rgb(), hsl(), dan oklch() dalam sintaks modern maupun sintaks koma.',
            ],
            [
                'question' => 'Apa itu OKLCH?',
                'answer' => 'Ruang warna di mana perubahan yang sama terlihat sama berbedanya di mata. Didukung oleh semua browser modern.',
            ],
        ],
        'labels' => [
            'invalid' => 'Warna tidak dikenali. Gunakan HEX, rgb(), hsl(), atau oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Konverter Huruf',
        'title' => 'Konverter Huruf: camelCase, snake_case, kebab-case',
        'description' => 'Ubah teks menjadi camelCase, PascalCase, snake_case, kebab-case, Title Case, dan lainnya.',
        'faq' => [
            [
                'question' => 'Bisakah saya mengonversi banyak baris sekaligus?',
                'answer' => 'Ya. Setiap baris dikonversi secara terpisah.',
            ],
            [
                'question' => 'Apakah akronim ditangani?',
                'answer' => 'Ya. "getUserByID" dan "HTTPResponse" dipecah menjadi kata-kata yang tepat.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Encode & Decode Base64',
        'title' => 'Encoder & Decoder Base64 Online',
        'description' => 'Encode teks ke Base64 atau decode Base64 ke teks, dengan dukungan penuh UTF-8.',
        'faq' => [
            [
                'question' => 'Apa itu Base64 aman-URL?',
                'answer' => 'Menggunakan - dan _ sebagai pengganti + dan /, serta menghapus padding =, sehingga cocok untuk URL.',
            ],
            [
                'question' => 'Apakah mendukung emoji dan huruf beraksen?',
                'answer' => 'Ya. Teks di-encode sebagai UTF-8 terlebih dahulu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 tidak valid, atau hasilnya bukan teks UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Encode & Decode URL',
        'title' => 'Encoder & Decoder URL Online',
        'description' => 'Lakukan percent-encoding atau decode pada URL dan nilai query string.',
        'faq' => [
            [
                'question' => 'Komponen URL atau URL lengkap?',
                'answer' => 'Komponen URL juga meng-encode karakter seperti / ? & =. URL lengkap mempertahankannya agar URL tetap berfungsi.',
            ],
            [
                'question' => 'Apakah + di-decode sebagai spasi?',
                'answer' => 'Ya, saat men-decode komponen URL, seperti pada data formulir HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Percent-encoding tidak valid pada baris :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Decoder JWT',
        'title' => 'Decoder JWT: Baca Klaim JSON Web Token',
        'description' => 'Decode JSON Web Token untuk membaca header, payload, dan masa berlakunya.',
        'faq' => [
            [
                'question' => 'Apakah aman menempelkan token di sini?',
                'answer' => 'Token hanya didekode di browser Anda. Meski begitu, hindari membagikan token produksi yang masih aktif.',
            ],
            [
                'question' => 'Apakah alat ini memverifikasi tanda tangan?',
                'answer' => 'Tidak. Verifikasi memerlukan secret atau kunci publik, yang tidak boleh keluar dari server Anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT terdiri dari tiga bagian yang dipisahkan oleh titik.',
            'invalid_part' => 'Tidak dapat mendekode :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Klaim waktu',
            'issued_at' => 'Diterbitkan pada',
            'not_before' => 'Tidak berlaku sebelum',
            'expires_at' => 'Kedaluwarsa pada',
            'expired' => 'kedaluwarsa',
            'not_expired' => 'masih berlaku',
            'signature_note' => 'Tanda tangan tidak diverifikasi: verifikasi memerlukan secret atau kunci publik.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Generator UUID & ULID',
        'title' => 'Generator UUID v4, UUID v7 & ULID',
        'description' => 'Buat nilai UUID v4 acak, UUID v7 berurutan waktu, dan ULID secara massal.',
        'faq' => [
            [
                'question' => 'Versi mana yang sebaiknya saya gunakan?',
                'answer' => 'UUID v7 dan ULID terurut berdasarkan waktu pembuatan, cocok untuk kunci database. UUID v4 sepenuhnya acak.',
            ],
            [
                'question' => 'Apakah hasilnya cukup acak?',
                'answer' => 'Ya. Alat ini menggunakan generator angka acak yang aman secara kriptografis dari browser Anda.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generator Hash',
        'title' => 'Generator Hash MD5, SHA-1, SHA-256 & SHA-512',
        'description' => 'Buat hash MD5, SHA-1, SHA-256, SHA-384, dan SHA-512 dari teks apa pun.',
        'faq' => [
            [
                'question' => 'Bisakah saya meng-hash kata sandi dengan alat ini?',
                'answer' => 'Jangan simpan kata sandi sebagai hash biasa. Gunakan bcrypt atau Argon2 di server Anda.',
            ],
            [
                'question' => 'Apakah MD5 masih aman?',
                'answer' => 'Hanya untuk checksum. MD5 dan SHA-1 sudah tidak aman untuk keperluan keamanan.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hash SHA memerlukan koneksi aman (HTTPS). Buka halaman ini melalui HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Penghitung Kata & Karakter',
        'title' => 'Penghitung Kata & Penghitung Karakter Online',
        'description' => 'Hitung kata, karakter, kalimat, paragraf, dan waktu baca dalam bahasa apa pun.',
        'faq' => [
            [
                'question' => 'Apakah alat ini bisa menghitung kata bahasa Jepang atau Mandarin?',
                'answer' => 'Ya. Kata dideteksi dengan pemisah teks berbasis bahasa dari browser Anda.',
            ],
            [
                'question' => 'Bagaimana waktu baca dihitung?',
                'answer' => 'Dengan kecepatan 200 kata per menit, dibulatkan ke atas.',
            ],
        ],
        'labels' => [
            'words' => 'Kata',
            'characters' => 'Karakter',
            'characters_no_spaces' => 'Karakter tanpa spasi',
            'sentences' => 'Kalimat',
            'paragraphs' => 'Paragraf',
            'lines' => 'Baris',
            'reading_time' => 'Waktu baca',
            'minutes' => ':count menit',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Penampil XML',
        'title' => 'Penampil XML Online - Jelajahi XML sebagai Pohon',
        'description' => 'Lihat XML sebagai pohon yang bisa diciutkan, lengkap dengan atribut, pencarian, dan jalur node. Juga bisa memformat dan memvalidasi.',
        'faq' => [
            [
                'question' => 'Apakah XML saya dikirim ke server?',
                'answer' => 'Tidak. XML diurai dan ditampilkan sebagai pohon di browser Anda.',
            ],
            [
                'question' => 'Bagaimana atribut ditampilkan?',
                'answer' => 'Atribut muncul sebagai kunci yang diawali @, misalnya @id. Teks yang bercampur dengan elemen anak muncul sebagai #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML tidak valid',
        ],
    ],

    'html-viewer' => [
        'name' => 'Penampil HTML',
        'title' => 'Penampil HTML Online - Pratinjau & Rapikan HTML',
        'description' => 'Tempel HTML untuk melihat hasil render-nya dan mendapatkan indentasi yang rapi. Skrip diblokir, jadi pratinjau aman.',
        'faq' => [
            [
                'question' => 'Apakah JavaScript di HTML saya dijalankan?',
                'answer' => 'Tidak. Pratinjau berada di frame sandbox dengan skrip dinonaktifkan, sehingga kode yang ditempel tidak bisa berjalan atau mengakses halaman ini.',
            ],
            [
                'question' => 'Apakah HTML saya diunggah?',
                'answer' => 'Tidak. Pemformatan dan pratinjau sama-sama berlangsung di browser Anda.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Validator CSS',
        'title' => 'Validator CSS Online - Cek Error pada CSS',
        'description' => 'Temukan properti tak dikenal, nilai tidak valid, selector yang salah, dan kurung kurawal yang tidak ditutup, lengkap dengan nomor baris.',
        'faq' => [
            [
                'question' => 'Bagaimana validator menentukan apa yang valid?',
                'answer' => 'Validator bertanya pada mesin CSS browser Anda. Properti atau nilai yang tidak didukung browser Anda akan dilaporkan, sehingga hasilnya mengikuti browser modern.',
            ],
            [
                'question' => 'Mengapa properti dengan prefiks vendor ditandai?',
                'answer' => 'Prefiks seperti -moz- hanya berfungsi di satu browser. Jika browser Anda saat ini tidak mengenalinya, properti itu dicantumkan agar Anda bisa memeriksa apakah masih diperlukan.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak dapat memeriksa CSS.',
            'missing_colon' => 'Seharusnya "properti: nilai" tetapi ditemukan ":text"',
            'empty_value' => '":property" tidak memiliki nilai',
            'unknown_property' => 'Properti tidak dikenal ":property"',
            'unknown_vendor_property' => 'Properti dengan prefiks vendor ":property" tidak didukung oleh browser ini',
            'invalid_value' => 'Nilai tidak valid untuk ":property": :value',
            'unknown_at_rule' => 'At-rule tidak dikenal :name',
            'missing_selector' => 'Sebuah aturan tidak memiliki selector',
            'invalid_selector' => 'Selector tidak valid ":selector"',
            'unexpected_brace' => '"}" tak terduga tanpa blok yang terbuka',
            'unexpected_text' => 'Teks tak terduga ":text"',
            'unclosed_block' => 'Blok yang dibuka di sini tidak pernah ditutup',
            'valid' => 'Tidak ada error ditemukan.',
            'summary' => ':rules aturan dan :declarations deklarasi telah diperiksa.',
            'found' => 'Ditemukan :count masalah',
            'line' => 'Baris :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel ke Tabel HTML',
        'title' => 'Konverter Excel ke Tabel HTML Online',
        'description' => 'Tempel sel dari Excel atau Google Sheets, atau CSV, lalu dapatkan tabel HTML yang rapi dengan pratinjau langsung.',
        'faq' => [
            [
                'question' => 'Bisakah saya mengunggah file .xlsx?',
                'answer' => 'Tidak secara langsung. Pilih sel di Excel, salin, lalu tempel di sini. Anda juga bisa membuka file CSV.',
            ],
            [
                'question' => 'Apakah HTML-nya di-escape?',
                'answer' => 'Ya. Karakter seperti < dan & di sel Anda di-escape, sehingga tabel menampilkan persis apa yang Anda tempel.',
            ],
        ],
        'labels' => [
            'empty' => 'Tidak ada baris ditemukan',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Konverter Basis Bilangan',
        'title' => 'Konverter Hex ke Desimal, Desimal ke Hex & Biner',
        'description' => 'Konversi bilangan antara desimal, heksadesimal, biner, dan oktal. Mendukung bilangan yang sangat besar dan negatif.',
        'faq' => [
            [
                'question' => 'Bagaimana alat ini tahu basis yang saya ketik?',
                'answer' => 'Gunakan awalan: 0x untuk hex, 0b untuk biner, 0o untuk oktal. Tanpa awalan, hanya angka berarti desimal dan huruf A-F berarti hex. Anda juga bisa memilih basis di Dari.',
            ],
            [
                'question' => 'Apakah ada batas ukuran?',
                'answer' => 'Praktis tidak ada batas. Bilangan diproses sebagai bilangan bulat besar, sehingga setiap digit tetap utuh.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan bilangan yang valid: :value',
            'decimal' => 'Desimal',
            'hex' => 'Heksadesimal',
            'binary' => 'Biner',
            'octal' => 'Oktal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Konverter REM ke PX',
        'title' => 'Konverter REM ke PX & PX ke REM',
        'description' => 'Konversi rem ke px dan px ke rem dengan ukuran font dasar apa pun. Berfungsi untuk satu nilai maupun seluruh blok CSS.',
        'faq' => [
            [
                'question' => 'Ukuran font dasar berapa yang sebaiknya saya gunakan?',
                'answer' => 'Browser menggunakan 16px secara default, jadi 1rem = 16px. Ubah jika situs Anda menetapkan ukuran font berbeda pada elemen html.',
            ],
            [
                'question' => 'Bisakah saya menempelkan CSS?',
                'answer' => 'Ya. Setiap nilai rem (atau nilai px, saat mengonversi ke arah sebaliknya) dalam teks akan dikonversi dan sisanya tetap dipertahankan.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Ukuran font dasar harus lebih besar dari 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generator Gradasi Warna',
        'title' => 'Generator Shade, Tint & Tone Warna dari HEX',
        'description' => 'Buat tint, shade, dan tone dari warna HEX, RGB, atau HSL apa pun dengan langkah 10%. Klik contoh warna untuk menyalinnya.',
        'faq' => [
            [
                'question' => 'Apa perbedaan antara tint, shade, dan tone?',
                'answer' => 'Tint menambahkan putih, shade menambahkan hitam, dan tone menambahkan abu-abu. Setiap baris bergerak dari warna Anda ke campuran murni dengan langkah 10%.',
            ],
            [
                'question' => 'Format warna apa saja yang bisa saya masukkan?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl(), dan oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan warna yang valid. Coba #3b82f6, rgb(59 130 246) atau hsl(217 91% 60%).',
            'tints' => 'Tint',
            'shades' => 'Shade',
            'tones' => 'Tone',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Gambar ke Base64',
        'title' => 'Konverter Gambar ke Base64 Online',
        'description' => 'Ubah gambar menjadi data URL Base64, latar belakang CSS, tag img HTML, atau Markdown. Bisa dipakai offline.',
        'faq' => [
            [
                'question' => 'Apakah gambar saya diunggah?',
                'answer' => 'Tidak. File dibaca oleh browser Anda dan tidak pernah meninggalkan perangkat Anda.',
            ],
            [
                'question' => 'Kapan sebaiknya gambar disematkan sebagai Base64?',
                'answer' => 'Untuk ikon dan gambar kecil, agar menghemat satu request. Base64 sekitar sepertiga lebih besar dari file aslinya, jadi tetap gunakan file biasa untuk gambar besar.',
            ],
        ],
        'labels' => [
            'invalid' => 'File ini tidak dapat dibaca sebagai gambar',
        ],
    ],

    'background-remover' => [
        'name' => 'Penghapus Latar Belakang',
        'title' => 'Hapus Latar Belakang Gambar Online, Gratis',
        'description' => 'Hapus latar belakang foto dalam hitungan detik. Dapatkan PNG transparan atau letakkan objek di atas warna solid.',
        'faq' => [
            [
                'question' => 'Apakah gambar saya diunggah?',
                'answer' => 'Hanya untuk metode AI. Gambar dengan latar belakang polos satu warna, seperti sebagian besar logo dan ikon, diproses di browser Anda dan tidak pernah meninggalkan perangkat Anda. Foto dikirim melalui HTTPS ke server kami untuk model AI dan dihapus dalam waktu satu jam. Foto tidak pernah dibagikan atau digunakan untuk keperluan lain.',
            ],
            [
                'question' => 'Apa fungsi Otomatis, AI, dan Latar belakang solid?',
                'answer' => 'Latar belakang solid menghapus satu warna latar yang rata dengan tepi yang halus, sehingga memberikan hasil paling tajam untuk logo, ikon, dan grafis. AI menemukan objek di dalam foto. Otomatis memakai Latar belakang solid jika tepi gambar Anda berwarna sama, dan AI jika tidak. Naikkan toleransi warna jika masih ada sisa latar, turunkan jika bagian objek ikut hilang.',
            ],
            [
                'question' => 'Gambar apa yang hasilnya paling bagus?',
                'answer' => 'Foto dengan satu objek yang jelas, seperti orang, produk, atau hewan peliharaan, dengan latar belakang yang berbeda dari objeknya. Rambut halus dan benda tembus pandang mungkin perlu dirapikan sedikit.',
            ],
            [
                'question' => 'Format dan ukuran apa yang didukung?',
                'answer' => 'Gambar PNG, JPG, dan WebP hingga 20 MB dan 6000 × 6000 piksel. Hasilnya selalu berupa PNG dengan ukuran yang sama seperti gambar Anda.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Gunakan gambar PNG, JPG, atau WebP hingga 20 MB dan 6000 × 6000 piksel',
            'rate_limited' => 'Terlalu banyak gambar dalam waktu singkat. Tunggu satu menit lalu coba lagi',
            'timeout' => 'Proses ini terlalu lama. Silakan coba lagi, atau gunakan gambar yang lebih kecil',
            'failed' => 'Tidak dapat menghapus latar belakang gambar ini. Silakan coba gambar lain',
            'network' => 'Tidak dapat terhubung ke server. Periksa koneksi Anda lalu coba lagi',
            'method_solid' => 'Latar belakang solid · di browser Anda',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Kompresor Gambar',
        'title' => 'Kompres Gambar Online - Perkecil Ukuran File JPG, PNG & WebP',
        'description' => 'Perkecil ukuran gambar JPG, PNG, dan WebP langsung di browser Anda. Pilih kualitas dan lihat berapa banyak ruang yang dihemat. Tidak ada yang diunggah.',
        'faq' => [
            [
                'question' => 'Apakah gambar saya diunggah?',
                'answer' => 'Tidak. Gambar dikompresi di browser Anda dan tidak pernah meninggalkan perangkat Anda.',
            ],
            [
                'question' => 'Apa fungsi Pintar?',
                'answer' => 'Foto JPG tetap disimpan sebagai JPG, sedangkan yang lain, seperti tangkapan layar dan grafik PNG, disimpan sebagai WebP. WebP jauh lebih kecil daripada PNG dan mendukung transparansi.',
            ],
            [
                'question' => 'Kualitas berapa yang sebaiknya saya gunakan?',
                'answer' => '70–80% adalah keseimbangan yang baik untuk foto di web: ukuran file jauh lebih kecil dan perbedaannya sulit terlihat. Pilih lebih rendah untuk thumbnail, lebih tinggi untuk gambar yang akan di-zoom.',
            ],
            [
                'question' => 'Mengapa ukuran gambar saya tidak mengecil?',
                'answer' => 'Gambar sudah terkompresi dengan baik. Jika kompresi ulang tidak menghemat ruang, Anda akan mendapatkan gambar aslinya kembali.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak dapat membuka gambar ini. Coba file PNG, JPG, GIF, atau WebP',
            'size_change' => 'semula :from (:percent)',
            'already_small' => 'sudah terkompresi dengan baik, gambar asli dipertahankan',
        ],
    ],

    'image-resizer' => [
        'name' => 'Pengubah Ukuran Gambar',
        'title' => 'Ubah Ukuran Gambar Online - Ganti Lebar & Tinggi dalam Piksel',
        'description' => 'Ubah ukuran gambar JPG, PNG, atau WebP ke lebar dan tinggi tertentu dalam piksel, dengan proporsi yang tetap terjaga jika diinginkan. Berjalan di browser Anda.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menjaga proporsi?',
                'answer' => 'Isi lebar saja atau tinggi saja dan biarkan yang lain 0. Nilainya dihitung otomatis. Jika keduanya diisi dan Pertahankan proporsi dipilih, gambar akan muat di dalam ukuran tersebut.',
            ],
            [
                'question' => 'Bisakah saya memperbesar gambar?',
                'answer' => 'Bisa, hingga 10.000 piksel di setiap sisi. Memperbesar tidak dapat menambah detail, sehingga gambar kecil akan tampak lebih buram.',
            ],
            [
                'question' => 'Format apa yang saya dapatkan?',
                'answer' => 'Sama dengan gambar Anda: JPG tetap JPG, PNG tetap PNG, dan WebP tetap WebP. Format lain, seperti GIF, disimpan sebagai PNG.',
            ],
            [
                'question' => 'Apakah gambar saya diunggah?',
                'answer' => 'Tidak. Ukurannya diubah di browser Anda dan tidak pernah meninggalkan perangkat Anda.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak dapat membuka gambar ini. Coba file PNG, JPG, GIF, atau WebP',
            'size_required' => 'Masukkan lebar, tinggi, atau keduanya',
            'too_large' => 'Hasilnya maksimal :max piksel di setiap sisi',
            'original_size' => 'semula :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Pengonversi Gambar',
        'title' => 'Pengonversi Gambar - Konversi PNG, JPG & WebP Online',
        'description' => 'Konversi gambar antara PNG, JPG, dan WebP di browser Anda: WebP ke PNG, PNG ke JPG, JPG ke WebP, dan lainnya. Tidak ada yang diunggah.',
        'faq' => [
            [
                'question' => 'Format apa saja yang bisa dikonversi?',
                'answer' => 'Semua gambar yang bisa dibuka browser Anda, termasuk PNG, JPG, GIF, WebP, SVG, BMP, dan AVIF, ke PNG, JPG, atau WebP.',
            ],
            [
                'question' => 'Bagaimana dengan transparansi?',
                'answer' => 'PNG dan WebP mempertahankannya. JPG tidak dapat menyimpan transparansi, sehingga area transparan diisi dengan warna latar yang Anda pilih.',
            ],
            [
                'question' => 'Apa yang diubah oleh Kualitas?',
                'answer' => 'Seberapa kuat JPG dan WebP dikompresi. Kualitas lebih rendah menghasilkan file lebih kecil. PNG bersifat lossless, jadi kualitas tidak berlaku untuknya.',
            ],
            [
                'question' => 'Apakah GIF animasi didukung?',
                'answer' => 'Hanya frame pertama yang dikonversi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak dapat membuka gambar ini. Coba file PNG, JPG, GIF, atau WebP',
            'format_unsupported' => 'browser Anda tidak dapat menyimpan format ini, disimpan sebagai PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Putar & Balik Gambar',
        'title' => 'Putar Gambar Online - Putar 90° & Balik Gambar',
        'description' => 'Putar gambar 90°, 180°, atau 270° dan balik secara horizontal atau vertikal untuk membuat efek cermin. Berjalan di browser Anda, tidak ada yang diunggah.',
        'faq' => [
            [
                'question' => 'Kenapa foto saya miring?',
                'answer' => 'Ponsel menyimpan informasi arah saat ponsel dipegang secara terpisah dari gambarnya, dan beberapa aplikasi mengabaikannya. Putar foto di sini lalu unduh agar tampil benar secara permanen.',
            ],
            [
                'question' => 'Bagaimana cara membuat gambar cermin?',
                'answer' => 'Aktifkan Balik horizontal untuk menukar sisi kiri dan kanan, seperti di cermin. Balik vertikal membuat gambar terbalik ke bawah.',
            ],
            [
                'question' => 'Apakah memutar gambar menurunkan kualitas?',
                'answer' => 'Gambar PNG mempertahankan setiap piksel. JPG dan WebP disimpan ulang dengan kualitas tinggi, sehingga perbedaannya sangat sulit terlihat.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak dapat membuka gambar ini. Coba file PNG, JPG, GIF, atau WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 ke Gambar',
        'title' => 'Dekoder Base64 ke Gambar Online',
        'description' => 'Tempel Base64 atau data URL untuk melihat pratinjau gambar, mengetahui ukurannya, dan mengunduhnya sebagai file.',
        'faq' => [
            [
                'question' => 'Apakah saya perlu awalan data:image/...?',
                'answer' => 'Tidak. Base64 biasa juga bisa. Jenis gambar dideteksi dari byte pertama file.',
            ],
            [
                'question' => 'Format apa saja yang didukung?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO, dan AVIF, selama browser Anda dapat menampilkannya.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ini bukan Base64 yang valid',
            'not_image' => 'Base64 ini tidak berisi gambar yang dapat ditampilkan browser Anda',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Biner ke Teks',
        'title' => 'Konverter Biner ke Teks & ASCII Online',
        'description' => 'Ubah kode ASCII biner, heksadesimal, oktal, atau desimal menjadi teks dan sebaliknya. Mendukung UTF-8 dan emoji.',
        'faq' => [
            [
                'question' => 'Apa fungsi format Desimal?',
                'answer' => 'Format ini membaca dan menulis kode karakter, misalnya 72 105 untuk "Hi". Kode ini adalah kode ASCII untuk teks bahasa Inggris dan code point Unicode untuk karakter lainnya.',
            ],
            [
                'question' => 'Apakah perlu spasi di antara byte?',
                'answer' => 'Tidak. Deretan panjang seperti 0100100001101001 otomatis dipecah menjadi byte 8-bit.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" tidak valid untuk format ini',
            'byte_range' => '":token" lebih besar dari satu byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Enkripsi & Dekripsi Teks',
        'title' => 'Enkripsi dan Dekripsi Teks Online dengan AES-256',
        'description' => 'Enkripsi teks dengan kata sandi menggunakan AES-256-GCM, lalu dekripsi dengan kata sandi yang sama.',
        'faq' => [
            [
                'question' => 'Seberapa kuat enkripsinya?',
                'answer' => 'Alat ini menggunakan AES-256-GCM. Kuncinya dibuat dari kata sandi Anda dengan PBKDF2-SHA-256, 250.000 putaran, dan salt acak, jadi kata sandi yang panjang adalah yang paling penting.',
            ],
            [
                'question' => 'Mengapa hasilnya berbeda setiap kali?',
                'answer' => 'Salt dan IV acak yang baru digunakan setiap kali, sehingga teks yang sama tidak pernah menghasilkan enkripsi yang sama. Semua hasil tersebut tetap bisa didekripsi.',
            ],
            [
                'question' => 'Bisakah saya mendekripsi teks dari alat lain?',
                'answer' => 'Hanya teks yang dibuat oleh alat ini. Alat lain menggunakan format yang berbeda.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browser Anda tidak mendukung enkripsi di sini. Gunakan halaman aman (https).',
            'password_required' => 'Masukkan kata sandi',
            'invalid' => 'Ini bukan teks yang dienkripsi oleh alat ini',
            'wrong_password' => 'Kata sandi salah, atau teksnya telah diubah',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Generator Emoji Acak',
        'title' => 'Generator Emoji Acak - Pilih Emoji Secara Acak',
        'description' => 'Dapatkan emoji acak dari semua kategori atau hanya smiley, hewan, makanan, bendera, dan lainnya.',
        'faq' => [
            [
                'question' => 'Apakah pilihannya benar-benar acak?',
                'answer' => 'Ya. Pilihan dibuat dengan generator angka acak aman dari browser Anda.',
            ],
            [
                'question' => 'Mengapa beberapa emoji terlihat berbeda?',
                'answer' => 'Setiap sistem menampilkan emoji dengan fonnya sendiri, sehingga tampilannya sedikit berbeda di Apple, Android, dan Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generator Kode 2FA',
        'title' => 'Generator Kode 2FA - Dapatkan Kode 2FA dari Kunci Rahasia (TOTP)',
        'description' => 'Tempel kunci rahasia 2FA atau tautan otpauth:// dan dapatkan kode dua faktor 6 digit saat ini. Kode dibuat di browser Anda dan diperbarui secara otomatis.',
        'faq' => [
            [
                'question' => 'Apakah kunci rahasia 2FA saya dikirim ke suatu tempat?',
                'answer' => 'Tidak. Kode dihitung di browser Anda dengan Web Crypto API. Kunci rahasia Anda tidak pernah dikirim ke server kami maupun disimpan.',
            ],
            [
                'question' => 'Di mana saya bisa menemukan kunci rahasia 2FA?',
                'answer' => 'Saat Anda mengaktifkan autentikasi dua faktor, sebagian besar situs menampilkan kode QR dengan tautan "tidak bisa memindai?" yang menampilkan kuncinya, yaitu rangkaian huruf A–Z dan angka 2–7.',
            ],
            [
                'question' => 'Mengapa kode saya ditolak?',
                'answer' => 'Kode bergantung pada waktu, jadi pastikan jam perangkat Anda sudah benar. Periksa juga jumlah digit, periode, dan algoritma jika situs memakai pengaturan non-standar.',
            ],
            [
                'question' => 'Bisakah dipakai untuk beberapa akun?',
                'answer' => 'Bisa. Letakkan setiap kunci rahasia atau tautan otpauth:// pada barisnya sendiri untuk melihat semua kode sekaligus.',
            ],
            [
                'question' => 'Apakah sebaiknya saya memakai ini sebagai pengganti aplikasi autentikator?',
                'answer' => 'Gunakan untuk menguji kunci rahasia, menyiapkan akun, atau mendapatkan kode saat ponsel tidak ada di dekat Anda. Untuk login sehari-hari, simpan kunci rahasia Anda di aplikasi autentikator atau pengelola kata sandi.',
            ],
        ],
        'labels' => [
            'empty' => 'Tempel kunci rahasia 2FA atau tautan otpauth:// di sebelah kiri untuk melihat kodenya.',
            'next' => 'Berikutnya:',
            'refreshes' => 'Kode baru dalam :seconds detik',
            'invalid_secret' => 'Kunci rahasia 2FA tidak valid: :value. Gunakan huruf A–Z dan angka 2–7.',
            'invalid_uri' => 'Tautan otpauth:// ini tidak dapat dibaca.',
            'hotp_unsupported' => 'Hanya kode berbasis waktu (otpauth://totp) yang didukung.',
            'needs_https' => 'Browser Anda hanya mengizinkan alat ini di halaman aman (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Pembuat Kode QR',
        'title' => 'Pembuat Kode QR Gratis - Buat Kode QR dalam SVG atau PNG',
        'description' => 'Ubah tautan, teks, login Wi-Fi, atau kartu kontak menjadi kode QR. Pilih warna, ukuran, dan koreksi kesalahan, lalu unduh sebagai SVG atau PNG. Tanpa daftar, tanpa tanda air.',
        'faq' => [
            [
                'question' => 'Apakah kode QR ini bisa kedaluwarsa?',
                'answer' => 'Tidak. Teks disimpan di dalam kode QR itu sendiri, bukan di server, sehingga kode tetap berfungsi selama isinya masih valid. Tidak ada pengalihan pelacakan yang bisa dimatikan.',
            ],
            [
                'question' => 'Sebaiknya unduh SVG atau PNG?',
                'answer' => 'SVG adalah gambar vektor yang tetap tajam di ukuran berapa pun, jadi paling cocok untuk cetak dan alat desain. PNG adalah gambar piksel yang bisa dipakai di mana saja, seperti di dokumen, chat, dan situs web.',
            ],
            [
                'question' => 'Tingkat koreksi kesalahan mana yang sebaiknya dipilih?',
                'answer' => 'Sedang cocok untuk sebagian besar keperluan. Pilih Tinggi jika kode akan dicetak kecil, mungkin kotor, atau akan ditumpuk logo. Rendah menghasilkan kode terkecil untuk teks panjang yang ditampilkan di layar.',
            ],
            [
                'question' => 'Berapa banyak teks yang muat dalam kode QR?',
                'answer' => 'Hingga 2.953 byte teks pada tingkat Rendah, atau 7.089 digit. Makin banyak isinya, makin padat kodenya dan makin sulit dipindai, jadi buatlah tautan sesingkat mungkin.',
            ],
            [
                'question' => 'Bisakah saya mengubah warnanya?',
                'answer' => 'Bisa. Masukkan warna HEX apa pun, tetapi pertahankan kode berwarna gelap di atas latar terang dengan kontras yang kuat. Banyak pemindai tidak bisa membaca kode terang di atas latar gelap.',
            ],
            [
                'question' => 'Apakah teks saya dikirim ke suatu tempat?',
                'answer' => 'Tidak. Kode QR dibuat di browser Anda, sehingga teks, termasuk kata sandi Wi-Fi, tidak pernah sampai ke server kami.',
            ],
            [
                'question' => 'Bisakah saya menambahkan logo saya?',
                'answer' => 'Bisa. Klik Buka file di samping Logo lalu pilih gambar. Logo akan ditempatkan di tengah kode, dan kode beralih ke koreksi kesalahan Tinggi agar tetap bisa dipindai. Pertahankan ukuran logo maksimal 30%, lalu uji kode dengan ponsel Anda.',
            ],
        ],
        'labels' => [
            'details' => 'Versi :version · :modules × :modules modul',
            'too_long' => 'Teks ini terlalu panjang untuk kode QR. Pada tingkat koreksi kesalahan ini batasnya adalah :limit byte. Persingkat teks atau pilih tingkat yang lebih rendah.',
            'invalid_color' => '":value" bukan warna yang valid. Gunakan kode HEX seperti #000000.',
            'logo_level' => 'Koreksi kesalahan tinggi (logo)',
            'invalid_logo' => 'Logo harus berupa file gambar, seperti PNG, JPG, atau SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Pembuat QR Bank Vietnam',
        'title' => 'Pembuat QR Bank Vietnam - Buat Kode QR Transfer Bank (Statis atau Dinamis)',
        'description' => 'Buat kode QR transfer bank yang bisa dipindai oleh semua aplikasi perbankan Vietnam. Pilih bank, masukkan nomor rekening, lalu tambahkan jumlah dan catatan transfer untuk kode QR dinamis.',
        'faq' => [
            [
                'question' => 'Apa perbedaan antara kode QR statis dan dinamis?',
                'answer' => 'Kode QR statis hanya berisi bank dan nomor rekening Anda, sehingga pembayar mengetik sendiri jumlahnya. Cetak sekali dan gunakan untuk setiap pembayaran. Kode QR dinamis juga berisi jumlah, sehingga pembayar hanya perlu mengonfirmasi transfer. Buat kode baru untuk setiap pesanan atau faktur.',
            ],
            [
                'question' => 'Aplikasi apa saja yang bisa memindainya?',
                'answer' => 'Semua aplikasi perbankan di Vietnam yang mendukung transfer NAPAS 247, termasuk Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB, dan VPBank, serta dompet digital seperti MoMo dan ZaloPay.',
            ],
            [
                'question' => 'Apakah kode QR dinamis bisa kedaluwarsa?',
                'answer' => 'Tidak. "Dinamis" di sini berarti kode tersebut memuat jumlah, bukan disimpan secara online. Semua detail ada di dalam kodenya sendiri, jadi kode tetap berfungsi selama rekening masih aktif.',
            ],
            [
                'question' => 'Mengapa aksen pada catatan transfer saya dihapus?',
                'answer' => 'Bank hanya menerima huruf tanpa aksen, angka, dan spasi pada catatan transfer, sehingga "Thanh toán" menjadi "Thanh toan". Catatan dapat berisi hingga 50 karakter.',
            ],
            [
                'question' => 'Apakah saya perlu memasukkan nama pemilik rekening?',
                'answer' => 'Tidak. Aplikasi perbankan pembayar akan mencari nama dari bank dan nomor rekening, lalu menampilkannya sebelum transfer dikonfirmasi, sehingga pembayar bisa memeriksanya.',
            ],
            [
                'question' => 'Apakah informasi bank saya dikirim ke suatu tempat?',
                'answer' => 'Tidak. Kode QR dibuat di browser Anda, sehingga nomor rekening, jumlah, dan catatan Anda tidak pernah sampai ke server kami.',
            ],
            [
                'question' => 'Untuk apa ID transaksi?',
                'answer' => 'Gunakan untuk nomor pesanan, faktur, atau pemesanan agar Anda bisa mencocokkan setiap pembayaran. ID ini disimpan di kolom referensi kode QR dan juga ditambahkan di awal catatan transfer, karena kebanyakan bank hanya menampilkan catatan di mutasi rekening. Gunakan huruf dan angka saja, maksimal 25 karakter.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Nomor rekening Anda di aplikasi perbankan, tanpa spasi. Bukan nomor kartu.',
            'hint_type_static' => 'Hanya berisi rekening Anda. Pembayar mengetik sendiri jumlahnya, jadi Anda bisa mencetaknya sekali dan memakainya berulang.',
            'hint_type_dynamic' => 'Sudah termasuk jumlah, jadi pembayar hanya perlu mengonfirmasi. Buat kode baru untuk setiap pembayaran.',
            'hint_transaction_id' => 'Nomor pesanan atau faktur untuk mencocokkan pembayaran. Ditambahkan di awal catatan transfer.',
            'hint_note' => 'Ditampilkan pada transfer. Aksen dihapus secara otomatis.',
            'placeholder_account' => 'mis. 0123456789',
            'placeholder_amount' => 'mis. 250000',
            'placeholder_transaction_id' => 'mis. DH1024',
            'placeholder_note' => 'mis. Pembayaran pesanan',
            'any_amount' => 'Jumlah diisi oleh pembayar',
            'invalid_account' => 'Masukkan nomor rekening yang valid: maksimal 19 huruf atau angka.',
            'invalid_bank' => 'Pilih bank dari daftar.',
            'invalid_amount' => 'Masukkan jumlah untuk kode QR dinamis, atau pilih Statis agar pembayar yang mengisinya.',
            'note_too_long' => 'ID transaksi dan catatan transfer digabung maksimal :max karakter.',
            'invalid_transaction_id' => 'ID transaksi hanya boleh berisi huruf dan angka, maksimal :max karakter.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Angka ke Kata',
        'title' => 'Konverter Angka ke Kata Online',
        'description' => 'Ubah angka menjadi kata (terbilang) dalam bahasa Inggris, Spanyol, Vietnam, atau Jepang, termasuk desimal.',
        'faq' => [
            [
                'question' => 'Seberapa besar angka yang bisa diubah?',
                'answer' => 'Hingga 30 digit, dengan jumlah desimal berapa pun.',
            ],
            [
                'question' => 'Bagaimana desimal dibaca?',
                'answer' => 'Digit demi digit setelah titik desimal, misalnya "three point one four" untuk 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'too_large' => 'Angka maksimal terdiri dari :digits digit',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validator TOML',
        'title' => 'Validator TOML Online - Periksa Sintaks TOML',
        'description' => 'Periksa file TOML seperti Cargo.toml atau pyproject.toml dari kesalahan sintaks, lengkap dengan baris dan kolom yang tepat.',
        'faq' => [
            [
                'question' => 'Versi TOML mana yang didukung?',
                'answer' => 'TOML 1.0, versi terkini yang digunakan oleh Cargo, Poetry, uv, dan sebagian besar alat lainnya.',
            ],
            [
                'question' => 'Apakah file saya diunggah?',
                'answer' => 'Tidak. File diurai di browser Anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML tidak valid',
            'location' => 'baris :line, kolom :column',
            'valid' => 'TOML valid.',
            'summary' => ':tables tabel dan :keys kunci.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validator JavaScript',
        'title' => 'Validator JavaScript Online - Periksa Sintaks JS',
        'description' => 'Temukan kesalahan sintaks JavaScript beserta baris dan kolom yang tepat. Kode Anda hanya diurai, tidak pernah dijalankan.',
        'faq' => [
            [
                'question' => 'Apakah kode saya dijalankan?',
                'answer' => 'Tidak. Kode hanya diurai dengan parser acorn, sehingga tidak ada yang dieksekusi.',
            ],
            [
                'question' => 'Apakah alat ini memeriksa bug atau gaya penulisan?',
                'answer' => 'Tidak. Alat ini hanya memeriksa sintaks: kurung, koma, kata kunci, dan sebagainya. Linter seperti ESLint dapat menemukan bug dan masalah gaya penulisan.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript tidak valid',
            'location' => 'baris :line, kolom :column',
            'valid' => 'Tidak ditemukan kesalahan sintaks.',
            'summary' => 'Diurai sebagai :type dengan :statements pernyataan tingkat atas.',
            'module' => 'modul',
            'script' => 'skrip',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier & Formatter Online',
        'description' => 'Rapikan kode Lua dengan indentasi dan spasi yang konsisten. Menggunakan StyLua, formatter Lua yang populer.',
        'faq' => [
            [
                'question' => 'Versi Lua mana saja yang didukung?',
                'answer' => 'Lua 5.1 hingga 5.4 dan Luau (Roblox).',
            ],
            [
                'question' => 'Apakah kode saya diunggah?',
                'answer' => 'Tidak. StyLua berjalan di browser Anda sebagai WebAssembly, jadi kode tetap berada di perangkat Anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tidak dapat memformat Lua',
            'location' => 'baris :line, kolom :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Konverter JSON ke JSONL',
        'title' => 'Konverter JSON ke JSONL (JSON Lines) Online',
        'description' => 'Ubah array JSON menjadi JSON Lines, satu objek per baris, atau ubah JSONL kembali menjadi array JSON.',
        'faq' => [
            [
                'question' => 'Apa itu JSONL?',
                'answer' => 'JSON Lines adalah format teks dengan satu nilai JSON per baris. Format ini digunakan untuk log, ekspor data, dan dataset machine learning karena dapat dibaca baris demi baris.',
            ],
            [
                'question' => 'Bagaimana jika JSON saya bukan array?',
                'answer' => 'Satu objek akan menjadi satu baris.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak valid',
            'location' => 'baris :line, kolom :column',
            'invalid_line' => 'JSON tidak valid pada baris :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Konverter TOML ke JSON',
        'title' => 'Konverter TOML ke JSON Online',
        'description' => 'Konversi file konfigurasi TOML ke JSON. Tabel, array tabel, dan tanggal semuanya didukung.',
        'faq' => [
            [
                'question' => 'Bagaimana tanggal TOML dikonversi?',
                'answer' => 'Tanggal dan waktu menjadi string ISO 8601, karena JSON tidak memiliki tipe tanggal.',
            ],
            [
                'question' => 'Apakah file saya diunggah?',
                'answer' => 'Tidak. Konversi berjalan di browser Anda.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML tidak valid',
            'location' => 'baris :line, kolom :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Konverter JSON ke TOML',
        'title' => 'Konverter JSON ke TOML Online',
        'description' => 'Konversi JSON ke TOML untuk file konfigurasi. Objek bersarang menjadi tabel.',
        'faq' => [
            [
                'question' => 'Apa yang terjadi pada nilai null?',
                'answer' => 'TOML tidak memiliki null, jadi kunci dengan nilai null akan dihilangkan.',
            ],
            [
                'question' => 'Mengapa JSON harus berupa objek?',
                'answer' => 'Dokumen TOML selalu berupa tabel kunci, jadi tingkat teratas JSON harus berupa objek, bukan array atau nilai tunggal.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON tidak valid',
            'location' => 'baris :line, kolom :column',
            'needs_object' => 'Tingkat teratas harus berupa objek JSON, misalnya {"name": "app"}.',
            'cannot_convert' => 'Tidak dapat dikonversi ke TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Konverter HTML ke JSX',
        'title' => 'Konverter HTML ke JSX untuk React',
        'description' => 'Ubah HTML menjadi JSX untuk React: className, htmlFor, objek style, atribut camelCase, dan tag self-closing.',
        'faq' => [
            [
                'question' => 'Apa saja yang diubah?',
                'answer' => 'class menjadi className, for menjadi htmlFor, style inline menjadi objek, atribut seperti tabindex menjadi camelCase, tag void ditutup sendiri (self-closing), dan komentar menjadi komentar JSX.',
            ],
            [
                'question' => 'Apakah HTML-nya dijalankan?',
                'answer' => 'Tidak. HTML diurai di dalam template inert, sehingga skrip dan event handler tidak pernah dijalankan.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generator Tabel Markdown',
        'title' => 'Generator Tabel Markdown dari Excel atau CSV',
        'description' => 'Tempel sel dari Excel, Google Sheets, atau CSV dan dapatkan tabel Markdown yang rapi.',
        'faq' => [
            [
                'question' => 'Di mana tabel ini bisa digunakan?',
                'answer' => 'Di GitHub, GitLab, Notion, Obsidian, dan di mana saja yang mendukung tabel Markdown versi GitHub (GitHub-flavored Markdown).',
            ],
            [
                'question' => 'Bagaimana dengan karakter | di dalam sel?',
                'answer' => 'Karakter tersebut di-escape menjadi \\| agar tidak merusak tabel.',
            ],
        ],
        'labels' => [
            'empty' => 'Tidak ada baris yang ditemukan',
            'column' => 'Kolom :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generator Tabel LaTeX',
        'title' => 'Generator Tabel LaTeX dari Excel atau CSV',
        'description' => 'Tempel sel dari spreadsheet atau CSV dan dapatkan tabular LaTeX, dengan karakter khusus yang sudah di-escape.',
        'faq' => [
            [
                'question' => 'Apakah karakter khusus ditangani?',
                'answer' => 'Ya. Karakter seperti &, %, $, # dan _ di-escape agar tabel dapat dikompilasi.',
            ],
            [
                'question' => 'Bisakah saya menghapus garis tepi?',
                'answer' => 'Ya. Matikan Garis Tepi untuk tabel yang bersih dengan satu garis di bawah header.',
            ],
        ],
        'labels' => [
            'empty' => 'Tidak ada baris yang ditemukan',
            'caption' => 'Keterangan tabel',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Konverter Inci ke Piksel',
        'title' => 'Konverter Inci ke Piksel (dan Piksel ke Inci)',
        'description' => 'Ubah inci ke piksel dan sebaliknya dengan DPI berapa pun, untuk layar, cetak, dan ukuran gambar.',
        'faq' => [
            [
                'question' => 'DPI berapa yang sebaiknya saya gunakan?',
                'answer' => '96 untuk CSS dan sebagian besar layar, 72 untuk Mac lama dan beberapa aplikasi desain, serta 300 untuk cetak.',
            ],
            [
                'question' => 'Bisakah saya mengonversi banyak nilai sekaligus?',
                'answer' => 'Ya. Masukkan satu nilai per baris.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI harus lebih besar dari 0',
            'invalid' => 'Bukan angka: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Konverter Angka Romawi',
        'title' => 'Konverter Angka Romawi & Konverter Tanggal untuk Tato',
        'description' => 'Ubah angka menjadi angka Romawi dan sebaliknya, serta ubah tanggal menjadi angka Romawi untuk tato dan ukiran.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menulis tanggal dalam angka Romawi?',
                'answer' => 'Masukkan dengan titik, garis miring, atau tanda hubung, misalnya 12.25.2020. Setiap bagian dikonversi dan pemisahnya dipertahankan: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Berapa angka terbesarnya?',
                'answer' => '3999 (MMMCMXCIX), angka terbesar dalam angka Romawi standar.',
            ],
        ],
        'labels' => [
            'range' => ':value di luar jangkauan. Angka Romawi berkisar dari 1 hingga 3999.',
            'invalid' => 'Bukan angka atau angka Romawi: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Kalkulator Kecepatan Putar',
        'title' => 'Kalkulator Kecepatan Putar untuk Video & Podcast',
        'description' => 'Cari tahu berapa lama durasi video, kursus, atau podcast pada kecepatan 1,25×, 1,5×, 2×, atau kecepatan lainnya.',
        'faq' => [
            [
                'question' => 'Format waktu apa saja yang bisa saya masukkan?',
                'answer' => '1:23:45, 23:45, jumlah detik, atau 1h 20m 30s.',
            ],
            [
                'question' => 'Bisakah saya menjumlahkan durasi playlist?',
                'answer' => 'Masukkan satu durasi per baris untuk melihat masing-masing durasi pada kecepatan baru.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan durasi: :value',
            'saves' => 'hemat :time',
            'adds' => 'tambah :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'String Multibaris JSON',
        'title' => 'Konverter String Multibaris JSON - Escape Teks untuk JSON',
        'description' => 'Ubah teks multibaris menjadi string JSON dengan \\n dan tanda kutip yang di-escape, atau ubah kembali string JSON menjadi teks.',
        'faq' => [
            [
                'question' => 'Mengapa string JSON tidak bisa terdiri dari beberapa baris?',
                'answer' => 'JSON tidak mengizinkan baris baru mentah di dalam string. Baris baru harus ditulis sebagai \\n, dan tanda kutip sebagai \\".',
            ],
            [
                'question' => 'Bisakah saya mengubahnya kembali?',
                'answer' => 'Bisa. Pilih Decode, atau tekan Tukar, untuk mengubah string JSON kembali menjadi teks biasa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ini bukan string JSON yang valid',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multibaris ke Satu Baris',
        'title' => 'Konverter Multibaris ke Satu Baris - Gabungkan Baris Online',
        'description' => 'Gabungkan beberapa baris menjadi satu baris dengan spasi, koma, atau pemisah apa pun.',
        'faq' => [
            [
                'question' => 'Bisakah saya membuat daftar yang dipisahkan koma?',
                'answer' => 'Bisa. Pilih Koma atau Koma + spasi sebagai pemisah.',
            ],
            [
                'question' => 'Apa fungsi Rapikan baris?',
                'answer' => 'Fitur ini menghapus spasi di awal dan akhir setiap baris serta membuang baris kosong.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generator Teks Kecil',
        'title' => 'Generator Teks Kecil - Teks ᴋᴇᴄɪʟ, Superscript & Subscript',
        'description' => 'Buat teks kecil dengan huruf kapital kecil, superscript, dan subscript yang bisa ditempel di mana saja.',
        'faq' => [
            [
                'question' => 'Mengapa beberapa huruf tetap normal?',
                'answer' => 'Unicode tidak memiliki versi kecil untuk setiap huruf, terutama untuk subscript. Huruf-huruf tersebut dibiarkan apa adanya.',
            ],
            [
                'question' => 'Di mana saya bisa menggunakannya?',
                'answer' => 'Di bio media sosial, nama pengguna, chat, dan dokumen. Ini adalah teks Unicode biasa, bukan font.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kapital kecil',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generator Teks Vertikal',
        'title' => 'Generator Teks Vertikal - Tulis Teks dari Atas ke Bawah',
        'description' => 'Tulis teks secara vertikal, dari atas ke bawah. Setiap baris menjadi satu kolom, dari kiri ke kanan atau kanan ke kiri.',
        'faq' => [
            [
                'question' => 'Bagaimana cara membuat beberapa kolom?',
                'answer' => 'Tulis setiap kolom di baris input tersendiri.',
            ],
            [
                'question' => 'Apakah bisa digunakan untuk bahasa Jepang dan Mandarin?',
                'answer' => 'Ya. Pilih Kanan ke kiri untuk tata letak vertikal tradisional.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generator Teks Glitch',
        'title' => 'Generator Teks Glitch - Teks Zalgo Seram',
        'description' => 'Ubah teks menjadi teks glitch (Zalgo) yang seram dengan tanda Unicode bertumpuk. Salin dan tempel di mana saja.',
        'faq' => [
            [
                'question' => 'Bagaimana cara kerja teks glitch?',
                'answer' => 'Tanda gabung (combining mark) Unicode ditambahkan di atas, di tengah, dan di bawah setiap huruf. Tanda-tanda ini bertumpuk dan meluber ke baris di sekitarnya.',
            ],
            [
                'question' => 'Apakah akan tampil di mana saja?',
                'answer' => 'Sebagian besar aplikasi menampilkannya, tetapi beberapa situs membatasi atau menghapus tanda gabung. Gunakan intensitas Rendah untuk hasil terbaik.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Skor Keterbacaan',
        'title' => 'Kalkulator Flesch-Kincaid Grade Level & Keterbacaan',
        'description' => 'Dapatkan skor Flesch Reading Ease dan Flesch-Kincaid Grade Level untuk teks bahasa Inggris.',
        'faq' => [
            [
                'question' => 'Berapa skor yang bagus?',
                'answer' => 'Untuk pembaca umum, targetkan Reading Ease 60 atau lebih, atau grade level 8 atau kurang.',
            ],
            [
                'question' => 'Apakah bisa digunakan untuk bahasa lain?',
                'answer' => 'Rumusnya dibuat untuk bahasa Inggris. Hasil untuk bahasa lain tidak dapat diandalkan.',
            ],
        ],
        'labels' => [
            'no_words' => 'Masukkan teks bahasa Inggris',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid Grade Level',
            'sentences' => 'Kalimat',
            'words' => 'Kata',
            'syllables' => 'Suku kata',
            'words_per_sentence' => 'Kata per kalimat',
            'syllables_per_word' => 'Suku kata per kata',
            'very_easy' => 'Sangat mudah',
            'easy' => 'Mudah',
            'fairly_easy' => 'Cukup mudah',
            'standard' => 'Bahasa Inggris sederhana',
            'fairly_difficult' => 'Cukup sulit',
            'difficult' => 'Sulit',
            'very_difficult' => 'Sangat sulit',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generator Warna Acak',
        'title' => 'Generator Warna Acak - HEX, RGB & HSL',
        'description' => 'Buat warna acak dalam format HEX, RGB, atau HSL, dari warna apa saja atau hanya nada pastel, cerah, atau gelap.',
        'faq' => [
            [
                'question' => 'Bagaimana warna dipilih?',
                'answer' => 'Hue, saturasi, dan kecerahan dipilih secara acak dalam rentang nada yang Anda pilih.',
            ],
            [
                'question' => 'Bisakah saya menyalin satu warna?',
                'answer' => 'Ya. Klik contoh warna untuk menyalin nilainya.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator Kata Sandi Mudah Diingat',
        'title' => 'Generator Kata Sandi Mudah Diingat - Frasa Sandi Acak',
        'description' => 'Buat kata sandi kuat dari kata-kata acak yang mudah diingat dan diketik.',
        'faq' => [
            [
                'question' => 'Apakah kata sandi ini aman?',
                'answer' => 'Ya, jika cukup panjang. Setiap kata menambah sekitar 8,8 bit keacakan; 5 kata dengan angka menghasilkan sekitar 51 bit. Gunakan 6 kata atau lebih untuk akun penting.',
            ],
            [
                'question' => 'Apakah kata sandi dikirim ke suatu tempat?',
                'answer' => 'Tidak. Kata sandi dibuat di browser Anda dengan generator angka acak yang aman.',
            ],
        ],
        'labels' => [
            'strength' => 'Setiap kata sandi memiliki sekitar :bits bit keacakan.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generator Username',
        'title' => 'Generator Username Acak untuk Game & Twitch',
        'description' => 'Buat username unik untuk game, Twitch, media sosial, atau akun uji coba.',
        'faq' => [
            [
                'question' => 'Bagaimana nama dibuat?',
                'answer' => 'Kata sifat dan kata benda acak digabungkan, dengan angka opsional agar lebih unik.',
            ],
            [
                'question' => 'Apakah nama-nama ini tersedia?',
                'answer' => 'Nama-nama ini acak, jadi periksa di situs yang ingin Anda gunakan.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generator Ya atau Tidak',
        'title' => 'Generator Ya atau Tidak - Penentu Keputusan Acak',
        'description' => 'Bingung memutuskan? Dapatkan jawaban ya atau tidak secara acak, dengan opsi "mungkin".',
        'faq' => [
            [
                'question' => 'Apakah jawabannya benar-benar acak?',
                'answer' => 'Ya. Setiap jawaban memiliki peluang yang sama, dipilih dengan generator angka acak yang aman di browser Anda.',
            ],
            [
                'question' => 'Bisakah menjawab mungkin?',
                'answer' => 'Ya. Aktifkan Sertakan "Mungkin".',
            ],
        ],
        'labels' => [
            'yes' => 'Ya',
            'no' => 'Tidak',
            'maybe' => 'Mungkin',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generator Truth or Dare',
        'title' => 'Generator Truth or Dare - Pertanyaan & Tantangan Acak',
        'description' => 'Dapatkan pertanyaan truth dan tantangan dare acak untuk pesta dan malam permainan. Ramah keluarga.',
        'faq' => [
            [
                'question' => 'Apakah pertanyaannya ramah keluarga?',
                'answer' => 'Ya. Semua pertanyaan dan tantangan cocok untuk teman dan keluarga.',
            ],
            [
                'question' => 'Dalam bahasa apa pertanyaannya?',
                'answer' => 'Pertanyaan dan tantangannya dalam bahasa Inggris.',
            ],
        ],
        'labels' => [
            'truth' => 'Truth',
            'dare' => 'Dare',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Tongue Twister Acak',
        'title' => 'Generator Tongue Twister Acak',
        'description' => 'Dapatkan tongue twister klasik bahasa Inggris secara acak untuk melatih pelafalan atau menantang teman.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menggunakannya?',
                'answer' => 'Ucapkan masing-masing tiga kali, makin cepat setiap kali. Sangat cocok untuk latihan berbicara dan pemanasan sebelum presentasi.',
            ],
            [
                'question' => 'Dalam bahasa apa tongue twister ini?',
                'answer' => 'Ini adalah tongue twister (plesetan lidah) klasik dalam bahasa Inggris.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Generator Peribahasa Acak',
        'title' => 'Generator Peribahasa Acak - Peribahasa Inggris',
        'description' => 'Dapatkan peribahasa tradisional Inggris secara acak untuk inspirasi, pelajaran, atau ide menulis.',
        'faq' => [
            [
                'question' => 'Dari mana asal peribahasa ini?',
                'answer' => 'Ini adalah ungkapan tradisional Inggris yang terkenal.',
            ],
            [
                'question' => 'Bisakah saya mendapatkan yang lain?',
                'answer' => 'Ya. Klik Buat untuk peribahasa baru.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Generator Trivia Acak',
        'title' => 'Pertanyaan Trivia Acak beserta Jawabannya',
        'description' => 'Dapatkan pertanyaan trivia pengetahuan umum secara acak beserta jawabannya untuk kuis dan malam permainan.',
        'faq' => [
            [
                'question' => 'Topik apa saja yang dicakup?',
                'answer' => 'Sains, geografi, alam, tubuh manusia, angka, dan lainnya.',
            ],
            [
                'question' => 'Pertanyaannya dalam bahasa apa?',
                'answer' => 'Pertanyaannya dalam bahasa Inggris.',
            ],
        ],
        'labels' => [
            'question' => 'Pertanyaan',
            'answer' => 'Jawaban',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Generator Kata Acak',
        'title' => 'Generator Kata Acak - Kata Benda, Kata Prancis & Spanyol',
        'description' => 'Dapatkan kata benda, kata sifat, atau kata kerja bahasa Inggris secara acak, atau kata bahasa Prancis dan Spanyol beserta artinya.',
        'faq' => [
            [
                'question' => 'Untuk apa kata acak bisa digunakan?',
                'answer' => 'Ide menggambar, ide menulis, permainan kata, nama, dan latihan bahasa.',
            ],
            [
                'question' => 'Apakah kata bahasa Prancis dan Spanyol disertai terjemahan?',
                'answer' => 'Ya. Setiap kata menampilkan artinya dalam bahasa Inggris di dalam kurung.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Generator Nama Jepang Acak',
        'title' => 'Generator Nama Jepang Acak dengan Kanji',
        'description' => 'Dapatkan nama Jepang acak dalam kanji beserta bacaan romaji-nya, menggunakan nama keluarga dan nama depan yang umum.',
        'faq' => [
            [
                'question' => 'Apakah ini nama Jepang asli?',
                'answer' => 'Ya. Nama-nama ini menggabungkan nama keluarga Jepang yang umum dan nama depan yang populer.',
            ],
            [
                'question' => 'Mengapa nama keluarga ditulis di depan?',
                'answer' => 'Dalam bahasa Jepang, nama keluarga ditulis lebih dulu. Romaji di dalam kurung memakai urutan nama depan lebih dulu seperti yang umum dalam bahasa Inggris.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generator Nama Fantasi',
        'title' => 'Generator Nama Fantasi - Nama Kurcaci, Penyihir, Vampir & D&D',
        'description' => 'Buat nama untuk karakter fantasi: elf, kurcaci, penyihir, vampir, dragonborn, tiefling, dewa, dan lainnya.',
        'faq' => [
            [
                'question' => 'Apakah namanya unik?',
                'answer' => 'Nama dibentuk dari suku kata dan gelar, jadi Anda mendapatkan banyak kombinasi baru.',
            ],
            [
                'question' => 'Bisakah saya menggunakannya di game atau buku saya?',
                'answer' => 'Ya. Nama-nama ini dibuat secara otomatis, jadi silakan gunakan sesuka Anda.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generator Nama Tempat',
        'title' => 'Generator Nama Kota, Kerajaan & Sekolah Fantasi',
        'description' => 'Buat nama kota, kerajaan, tempat terkenal, sekolah sihir dan sekolah, serta ide latar cerita.',
        'faq' => [
            [
                'question' => 'Apa itu latar cerita?',
                'answer' => 'Ide satu kalimat tentang tempat terjadinya cerita, misalnya kota terapung yang sudah seratus tahun tidak turun hujan.',
            ],
            [
                'question' => 'Bolehkah saya memakai nama-nama ini di game atau buku saya?',
                'answer' => 'Ya. Nama-nama ini dibuat secara otomatis, jadi silakan gunakan sesuka Anda.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generator Judul Buku',
        'title' => 'Generator Judul Buku - Fantasi, Misteri, Romansa & Fiksi Ilmiah',
        'description' => 'Dapatkan ide judul buku untuk cerita fantasi, misteri, romansa, fiksi ilmiah, dan thriller.',
        'faq' => [
            [
                'question' => 'Apakah ini judul buku sungguhan?',
                'answer' => 'Bukan. Judul dibuat dari templat, meskipun judul pendek bisa saja kebetulan sama dengan buku yang sudah ada.',
            ],
            [
                'question' => 'Bisakah saya memilih genre?',
                'answer' => 'Ya, atau pilih Apa saja untuk campuran.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generator Kostum Halloween',
        'title' => 'Generator Ide Kostum Halloween Acak',
        'description' => 'Dapatkan ide kostum Halloween acak untuk satu orang atau satu kelompok.',
        'faq' => [
            [
                'question' => 'Ide seperti apa yang diberikan?',
                'answer' => 'Sentuhan unik ditambah karakter klasik, misalnya vampir disko atau mumi mengantuk.',
            ],
            [
                'question' => 'Apakah ada kostum kelompok?',
                'answer' => 'Ya. Aktifkan Kostum kelompok untuk ide bagi teman dan keluarga.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generator Olahraga Acak',
        'title' => 'Generator Olahraga Acak',
        'description' => 'Pilih olahraga acak untuk permainan, pelajaran olahraga, ide menggambar, atau mencoba hal baru.',
        'faq' => [
            [
                'question' => 'Ada berapa jenis olahraga?',
                'answer' => 'Lebih dari 60, dari panahan hingga yoga.',
            ],
            [
                'question' => 'Bisakah memilih tanpa pengulangan?',
                'answer' => 'Ya. Setiap daftar tidak pernah mengulang olahraga yang sama.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Konverter Panjang',
        'title' => 'Konverter Panjang: Meter, Kaki, Inci, Mil & Lainnya',
        'description' => 'Konversi satuan panjang metrik dan imperial: milimeter, sentimeter, meter, kilometer, inci, kaki, yard, mil, dan mil laut.',
        'faq' => [
            [
                'question' => 'Berapa sentimeter dalam satu inci?',
                'answer' => 'Tepat 2,54. Satu inci didefinisikan sebagai 25,4 mm sejak 1959.',
            ],
            [
                'question' => 'Bisakah saya mencampur satuan dalam satu daftar?',
                'answer' => 'Ya. Tambahkan satuan setelah angka, seperti 6 ft atau 12 in, dan baris itu akan dikonversi dari satuan tersebut.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'weight-converter' => [
        'name' => 'Konverter Berat',
        'title' => 'Konverter Berat: Kilogram, Pon, Ons, Stone & Lainnya',
        'description' => 'Konversi berat dan massa antara gram, kilogram, ton, ons, pon, stone, ton AS dan Inggris, serta karat.',
        'faq' => [
            [
                'question' => 'Berapa pon dalam satu kilogram?',
                'answer' => 'Sekitar 2,2046. Satu pon tepat 0,45359237 kg.',
            ],
            [
                'question' => 'Apa perbedaan ton AS dan ton Inggris?',
                'answer' => 'Ton AS (short ton) adalah 2.000 lb, sekitar 907 kg. Ton Inggris (long ton) adalah 2.240 lb, sekitar 1.016 kg. Ton metrik adalah 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'volume-converter' => [
        'name' => 'Konverter Volume',
        'title' => 'Konverter Volume: Liter, Galon, Cangkir, Ons Cairan & Lainnya',
        'description' => 'Konversi volume cairan dan takaran masak antara mililiter, liter, meter kubik, sendok teh, sendok makan, cangkir, pint, quart, serta galon AS atau Inggris.',
        'faq' => [
            [
                'question' => 'Apakah galon AS dan galon Inggris sama?',
                'answer' => 'Tidak. Satu galon AS sekitar 3,785 L, sedangkan satu galon Inggris (imperial) sekitar 4,546 L. Pint dan ons cairan juga berbeda, jadi pilih yang tepat.',
            ],
            [
                'question' => 'Cangkir mana yang digunakan?',
                'answer' => 'Cangkir standar AS (US customary cup), 1/16 galon AS, sekitar 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'area-converter' => [
        'name' => 'Konverter Luas',
        'title' => 'Konverter Luas: Meter Persegi, Kaki Persegi, Acre, Hektare & Lainnya',
        'description' => 'Konversi luas antara milimeter, sentimeter, meter, dan kilometer persegi, hektare, inci, kaki, yard, dan mil persegi, serta acre.',
        'faq' => [
            [
                'question' => 'Berapa kaki persegi dalam satu meter persegi?',
                'answer' => 'Sekitar 10,764.',
            ],
            [
                'question' => 'Seberapa luas satu acre?',
                'answer' => '43.560 kaki persegi, sekitar 4.047 m² atau 0,405 hektare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'time-converter' => [
        'name' => 'Konverter Waktu',
        'title' => 'Konverter Satuan Waktu: Detik, Menit, Jam, Hari, Tahun & Lainnya',
        'description' => 'Konversi durasi antara nanodetik, milidetik, detik, menit, jam, hari, minggu, bulan, tahun, dekade, dan abad.',
        'faq' => [
            [
                'question' => 'Berapa lama satu bulan atau satu tahun di sini?',
                'answer' => 'Satu tahun Gregorian rata-rata 365,2425 hari, dan satu bulan adalah seperdua belasnya, sekitar 30,44 hari. Gunakan hari untuk rentang kalender yang tepat.',
            ],
            [
                'question' => 'Bisakah saya mengonversi timestamp ke tanggal?',
                'answer' => 'Gunakan Unix Timestamp Converter untuk itu. Alat ini mengonversi lamanya waktu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Konverter Suhu',
        'title' => 'Konverter Suhu: Celsius, Fahrenheit, Kelvin & Rankine',
        'description' => 'Konversi suhu antara Celsius, Fahrenheit, Kelvin, dan Rankine.',
        'faq' => [
            [
                'question' => 'Apa rumus Celsius ke Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Contohnya, 20 °C sama dengan 68 °F.',
            ],
            [
                'question' => 'Bisakah saya mengonversi suhu negatif?',
                'answer' => 'Bisa. Masukkan tanda minus, misalnya -40. Pada -40, skala Celsius dan Fahrenheit bertemu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'speed-converter' => [
        'name' => 'Konversi Kecepatan',
        'title' => 'Konversi Kecepatan: km/h, mph, m/s, Knot & Mach',
        'description' => 'Konversi kecepatan antara meter per detik, kilometer per jam, mil per jam, knot, kaki per detik, dan Mach.',
        'faq' => [
            [
                'question' => 'Bagaimana cara mengonversi km/h ke mph?',
                'answer' => 'Bagi dengan 1,609344. Contohnya, 100 km/h kira-kira sama dengan 62,14 mph.',
            ],
            [
                'question' => 'Berapa kecepatan Mach 1 di sini?',
                'answer' => '343 m/s, yaitu kecepatan suara di udara kering pada suhu 20 °C. Nilai sebenarnya berubah tergantung suhu dan ketinggian.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Konversi Ukuran Data',
        'title' => 'Konversi Ukuran Data: Byte, KB, MB, GB, TB & GiB',
        'description' => 'Konversi ukuran file dan disk antara bit, byte, kilobyte, megabyte, gigabyte, dan terabyte, serta versi binernya KiB, MiB, GiB, dan TiB.',
        'faq' => [
            [
                'question' => 'Mengapa drive 1 TB saya hanya terbaca sekitar 931 GB?',
                'answer' => 'Produsen drive menggunakan satuan desimal (1 TB = 10¹² byte), sedangkan banyak sistem menampilkan satuan biner (1 TiB = 2⁴⁰ byte). 1 TB kira-kira sama dengan 0,909 TiB, yang ditampilkan sebagai "931 GB".',
            ],
            [
                'question' => 'Apa perbedaan antara b dan B?',
                'answer' => 'Huruf b kecil berarti bit, sedangkan huruf B besar berarti byte, yaitu 8 bit. Kecepatan jaringan biasanya dinyatakan dalam bit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bukan angka: :value',
            'invalid_unit' => 'Satuan tidak dikenal: :value',
            'unknown_unit' => 'Pilih satuan asal dan tujuan konversi',
        ],
    ],

    'currency-converter' => [
        'name' => 'Konverter Mata Uang',
        'title' => 'Konverter Mata Uang: USD, EUR, GBP, JPY, VND & 60 Mata Uang',
        'description' => 'Konversi uang antara 60 mata uang dunia, termasuk dolar AS, euro, pound, yen, dan dong Vietnam, dengan kurs yang diperbarui setiap hari.',
        'faq' => [
            [
                'question' => 'Seberapa sering kurs diperbarui?',
                'answer' => 'Sekali sehari. Ini adalah kurs tengah pasar, di antara harga beli dan jual, jadi bank atau kartu Anda mungkin memakai kurs yang sedikit berbeda.',
            ],
            [
                'question' => 'Bisakah saya membagikan konversi?',
                'answer' => 'Bisa. Alamat halaman menyimpan jumlah dan mata uang, jadi Anda bisa menandainya atau mengirim tautannya.',
            ],
        ],
        'labels' => [
            'amount' => 'Jumlah',
            'rate_updated' => 'Kurs tengah pasar · diperbarui :date',
            'common_amounts' => 'Jumlah umum',
            'other_currencies' => 'Dalam mata uang lain',
            'invalid' => 'Bukan jumlah uang: :value',
            'rates_unavailable' => 'Kurs tidak dapat dimuat. Periksa koneksi Anda lalu coba lagi.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Kalkulator Biaya Etsy',
        'title' => 'Kalkulator Biaya Etsy - Biaya Etsy, Laba & Harga Titik Impas',
        'description' => 'Hitung biaya listing, transaksi, pemrosesan pembayaran, dan Offsite Ads di Etsy, serta lihat laba dan margin Anda di setiap penjualan.',
        'faq' => [
            [
                'question' => 'Biaya apa saja yang dikenakan Etsy per penjualan?',
                'answer' => 'Biaya listing $0,20, biaya transaksi 6,5% dari harga barang plus ongkos kirim, dan biaya pemrosesan pembayaran, yaitu 3% + $0,25 di AS. Offsite Ads menambah 12% atau 15% jika penjualan berasal dari iklan.',
            ],
            [
                'question' => 'Apa yang harus saya isi sebagai biaya saya?',
                'answer' => 'Semua yang Anda keluarkan untuk barang tersebut: bahan, kemasan, dan ongkos kirim yang Anda bayar. Biarkan ongkos kirim atau biaya di angka 0 jika tidak ada.',
            ],
            [
                'question' => 'Apa itu harga titik impas?',
                'answer' => 'Harga barang terendah di mana penjualan menutup semua biaya Etsy dan biaya Anda, sehingga laba Anda nol.',
            ],
            [
                'question' => 'Apakah biayanya selalu akurat?',
                'answer' => 'Biaya mengikuti tarif standar yang dipublikasikan Etsy. Beberapa negara menambahkan biaya operasional regulasi atau biaya konversi mata uang, dan pajak penjualan tidak termasuk, jadi periksa akun pembayaran Etsy Anda untuk jumlah akhirnya.',
            ],
        ],
        'fields' => [
            'price' => 'Harga barang',
            'shipping' => 'Ongkos kirim yang dikenakan',
            'costs' => 'Biaya Anda',
        ],
        'labels' => [
            'order_total' => 'Total pesanan',
            'total_fees' => 'Total biaya',
            'of_order' => 'Dari pesanan: :percent',
            'costs' => 'Biaya Anda',
            'profit' => 'Laba',
            'margin' => 'Margin',
            'break_even' => 'Harga titik impas',
            'break_even_hint' => 'Harga terendah tanpa rugi',
            'listing_fee' => 'Biaya listing',
            'transaction_fee' => 'Biaya transaksi',
            'processing_fee' => 'Pemrosesan pembayaran',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Kalkulator Biaya Shopify',
        'title' => 'Kalkulator Biaya Shopify - Biaya Transaksi & Laba per Pesanan',
        'description' => 'Hitung biaya kartu Shopify Payments dan biaya transaksi pihak ketiga pada paket Basic, Grow, dan Advanced, serta lihat laba per pesanan Anda.',
        'faq' => [
            [
                'question' => 'Berapa potongan Shopify per penjualan?',
                'answer' => 'Dengan Shopify Payments di AS, pembayaran kartu online dikenai 2,9% + $0,30 di Basic, 2,7% + $0,30 di Grow, dan 2,5% + $0,30 di Advanced.',
            ],
            [
                'question' => 'Apa itu biaya transaksi pihak ketiga?',
                'answer' => 'Jika Anda memakai penyedia pembayaran lain seperti PayPal, Shopify mengenakan 2% di Basic, 1% di Grow, dan 0,6% di Advanced, di luar biaya dari penyedia tersebut.',
            ],
            [
                'question' => 'Apakah harga paket bulanan termasuk?',
                'answer' => 'Tidak. Kalkulator ini menampilkan biaya pada setiap pesanan. Bagi harga paket bulanan Anda dengan jumlah pesanan untuk mengetahui biayanya per pesanan.',
            ],
        ],
        'fields' => [
            'price' => 'Harga barang',
            'shipping' => 'Ongkos kirim yang dikenakan',
            'costs' => 'Biaya Anda',
        ],
        'labels' => [
            'order_total' => 'Total pesanan',
            'total_fees' => 'Total biaya',
            'of_order' => 'Sebesar :percent dari pesanan',
            'costs' => 'Biaya Anda',
            'profit' => 'Laba',
            'margin' => 'Margin',
            'break_even' => 'Harga impas',
            'break_even_hint' => 'Harga terendah tanpa rugi',
            'card_fee' => 'Biaya kartu',
            'third_party_fee' => 'Biaya pihak ketiga',
            'paypal_fee' => 'Biaya PayPal',
            'gateway_note' => 'Biaya dari penyedia pembayaran Anda sendiri tidak termasuk.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Kalkulator Biaya eBay',
        'title' => 'Kalkulator Biaya eBay - Final Value Fee & Laba',
        'description' => 'Hitung final value fee eBay, biaya per pesanan, dan biaya Promoted Listings, lalu lihat laba dan harga impas Anda.',
        'faq' => [
            [
                'question' => 'Berapa final value fee eBay?',
                'answer' => 'Untuk sebagian besar kategori di AS, biayanya 13,6% dari total yang dibayar pembeli hingga $7.500, dan 2,35% untuk bagian di atasnya. Beberapa kategori memakai tarif lain, jadi Anda dapat mengubah tarifnya.',
            ],
            [
                'question' => 'Apa itu biaya per pesanan?',
                'answer' => '$0,30 untuk pesanan $10 atau kurang dan $0,40 untuk pesanan yang lebih besar.',
            ],
            [
                'question' => 'Bagaimana Promoted Listings dihitung?',
                'answer' => 'Masukkan tarif iklan Anda. Kalkulator mengenakannya pada total pesanan, sesuai cara penjualan yang dipromosikan ditagih.',
            ],
            [
                'question' => 'Apakah pajak penjualan termasuk?',
                'answer' => 'Tidak. eBay juga mengenakan final value fee pada pajak penjualan yang dipungutnya, sehingga biaya sebenarnya bisa sedikit lebih tinggi.',
            ],
        ],
        'fields' => [
            'price' => 'Harga barang',
            'shipping' => 'Ongkos kirim yang dikenakan',
            'costs' => 'Biaya Anda',
        ],
        'labels' => [
            'order_total' => 'Total pesanan',
            'total_fees' => 'Total biaya',
            'of_order' => 'Sebesar :percent dari pesanan',
            'costs' => 'Biaya Anda',
            'profit' => 'Laba',
            'margin' => 'Margin',
            'break_even' => 'Harga impas',
            'break_even_hint' => 'Harga terendah tanpa rugi',
            'final_value_fee' => 'Final value fee',
            'per_order_fee' => 'Biaya per pesanan',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Kalkulator Biaya PayPal',
        'title' => 'Kalkulator Biaya PayPal - Biaya & Berapa yang Harus Ditagih',
        'description' => 'Lihat berapa yang dipotong PayPal dari pembayaran, atau berapa yang perlu ditagih agar Anda menerima jumlah pasti setelah biaya.',
        'faq' => [
            [
                'question' => 'Berapa biaya PayPal?',
                'answer' => 'Di AS, pembayaran PayPal Checkout dikenai 3,49% + $0,49, pembayaran kartu 2,99% + $0,49, dan pembayaran barang dan jasa 2,99%. Pembayaran internasional menambah 1,5%.',
            ],
            [
                'question' => 'Bagaimana cara menerima jumlah yang tepat?',
                'answer' => 'Pilih "Jumlah yang diminta" lalu masukkan jumlah yang ingin Anda terima. Kalkulator akan menghitung jumlah yang harus ditagihkan agar Anda menerima nominal tersebut setelah dipotong biaya.',
            ],
            [
                'question' => 'Jenis pembayaran apa yang harus saya pilih?',
                'answer' => 'PayPal Checkout untuk pembayaran melalui tombol PayPal di situs web Anda, pembayaran kartu untuk kartu yang dibayarkan melalui PayPal, dan barang dan jasa untuk pembayaran yang dikirim kepada Anda dari akun PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Jumlah pembayaran',
            'target' => 'Jumlah yang ingin Anda terima',
        ],
        'labels' => [
            'payment' => 'Pembayaran',
            'fee' => 'Biaya PayPal',
            'you_receive' => 'Anda menerima',
            'request' => 'Jumlah yang diminta',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kalkulator Margin Keuntungan',
        'title' => 'Kalkulator Margin Keuntungan - Margin, Markup & Harga Jual',
        'description' => 'Hitung keuntungan, margin, dan markup dari modal dan harga, atau cari harga jual untuk target margin atau markup.',
        'faq' => [
            [
                'question' => 'Apa perbedaan antara margin dan markup?',
                'answer' => 'Margin adalah keuntungan sebagai persentase dari harga jual. Markup adalah keuntungan sebagai persentase dari modal. Barang seharga $40 yang dijual $100 memiliki margin 60% dan markup 150%.',
            ],
            [
                'question' => 'Bagaimana cara mencari harga untuk target margin?',
                'answer' => 'Pilih "Harga dari margin" lalu masukkan modal dan margin yang diinginkan. Harga = modal ÷ (1 − margin).',
            ],
            [
                'question' => 'Mengapa margin tidak boleh 100%?',
                'answer' => 'Margin 100% berarti barang tidak bermodal sama sekali, sehingga tidak ada harga yang bisa mencapainya dari modal yang nyata.',
            ],
        ],
        'fields' => [
            'cost' => 'Modal',
            'price' => 'Harga jual',
            'margin' => 'Target margin',
            'markup' => 'Target markup',
        ],
        'labels' => [
            'margin_too_high' => 'Margin harus di bawah 100%',
            'cost' => 'Modal',
            'price' => 'Harga',
            'profit' => 'Keuntungan',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kalkulator Pinjaman',
        'title' => 'Kalkulator Pinjaman - Cicilan Bulanan, Bunga & Lama Pelunasan',
        'description' => 'Hitung cicilan bulanan, total bunga, dan total biaya pinjaman, serta lihat bagaimana pembayaran tambahan mempersingkat masa pinjaman.',
        'faq' => [
            [
                'question' => 'Bagaimana cicilan bulanan dihitung?',
                'answer' => 'Kalkulator ini memakai rumus amortisasi standar: cicilan = P × r ÷ (1 − (1 + r)^−n), dengan P adalah jumlah pinjaman, r suku bunga bulanan (suku bunga tahunan ÷ 12), dan n jumlah bulan.',
            ],
            [
                'question' => 'Apa fungsi pembayaran tambahan bulanan?',
                'answer' => 'Setiap jumlah tambahan langsung masuk ke pokok pinjaman, sehingga bunga yang timbul setiap bulan menjadi lebih kecil. Pinjaman lunas lebih cepat dan total biayanya lebih murah.',
            ],
            [
                'question' => 'Apakah sudah termasuk biaya, asuransi, atau pajak?',
                'answer' => 'Tidak. Kalkulator ini hanya menghitung pokok dan bunga dengan suku bunga tetap. Tambahkan biaya pinjaman, asuransi, atau pajak properti secara terpisah.',
            ],
            [
                'question' => 'Bagaimana jika suku bunganya 0%?',
                'answer' => 'Jumlah pinjaman cukup dibagi dengan jumlah bulan, dan tidak ada bunga yang dikenakan.',
            ],
        ],
        'fields' => [
            'amount' => 'Jumlah pinjaman',
            'rate' => 'Suku bunga tahunan',
            'term_years' => 'Jangka waktu pinjaman (tahun)',
            'term_months' => 'Jangka waktu pinjaman (bulan)',
            'extra' => 'Pembayaran tambahan bulanan',
        ],
        'labels' => [
            'term_required' => 'Masukkan jangka waktu pinjaman minimal 1 bulan',
            'term_too_long' => 'Jangka waktu pinjaman maksimal 100 tahun',
            'monthly_payment' => 'Cicilan bulanan',
            'includes_extra' => 'Termasuk tambahan :amount',
            'total_interest' => 'Total bunga',
            'of_total' => 'Sebesar :percent dari total pembayaran',
            'interest_saved' => 'Bunga lebih hemat :amount',
            'total_paid' => 'Total pembayaran',
            'payoff_time' => 'Lama pelunasan',
            'payments' => ':count kali cicilan bulanan',
            'time_saved' => 'Lebih cepat :time',
            'principal' => 'Jumlah pinjaman',
            'interest' => 'Bunga',
            'note' => 'Dengan asumsi suku bunga tetap, cicilan bulanan, dan tanpa biaya.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Kalkulator KPR',
        'title' => 'Kalkulator KPR - Cicilan Bulanan dengan Pajak & Asuransi',
        'description' => 'Hitung cicilan KPR bulanan Anda dari harga rumah, uang muka, suku bunga, dan jangka waktu, termasuk pajak properti, asuransi, dan iuran HOA.',
        'faq' => [
            [
                'question' => 'Apa saja yang termasuk dalam cicilan bulanan?',
                'answer' => 'Pokok dan bunga pinjaman, ditambah seperduabelas dari pajak properti dan asuransi rumah tahunan, ditambah iuran HOA bulanan jika ada.',
            ],
            [
                'question' => 'Berapa uang muka yang saya butuhkan?',
                'answer' => 'Tergantung pada pemberi pinjaman dan jenis pinjaman. 20% umum digunakan karena biasanya menghindari asuransi hipotek swasta (PMI), tetapi banyak pinjaman menerima uang muka yang lebih kecil.',
            ],
            [
                'question' => 'Apakah PMI sudah termasuk?',
                'answer' => 'Tidak. Jika uang muka Anda di bawah 20%, pemberi pinjaman mungkin menambahkan PMI. Tambahkan biaya tahunannya ke kolom asuransi rumah agar ikut dihitung.',
            ],
            [
                'question' => 'Apakah bisa digunakan untuk KPR suku bunga mengambang?',
                'answer' => 'Kalkulator ini mengasumsikan suku bunga tetap selama seluruh jangka waktu. Untuk KPR suku bunga mengambang, kalkulator hanya menampilkan cicilan untuk suku bunga saat ini.',
            ],
        ],
        'fields' => [
            'price' => 'Harga rumah',
            'down_payment' => 'Uang muka',
            'rate' => 'Suku bunga tahunan',
            'term_years' => 'Jangka waktu pinjaman (tahun)',
            'property_tax' => 'Pajak properti per tahun',
            'insurance' => 'Asuransi rumah per tahun',
            'hoa' => 'Iuran HOA per bulan',
        ],
        'labels' => [
            'down_payment_too_high' => 'Uang muka maksimal 100%',
            'term_required' => 'Masukkan jangka waktu pinjaman minimal 1 tahun',
            'monthly_payment' => 'Cicilan bulanan',
            'principal_interest' => 'Pokok & bunga',
            'of_payment' => ':percent dari cicilan',
            'loan_amount' => 'Jumlah pinjaman',
            'down_payment_amount' => 'Uang muka :amount',
            'total_interest' => 'Total bunga',
            'over_term' => 'Selama :count kali cicilan bulanan',
            'property_tax' => 'Pajak properti',
            'insurance' => 'Asuransi rumah',
            'hoa' => 'Iuran HOA',
            'taxes_fees' => 'Pajak, asuransi & HOA',
            'note' => 'Mengasumsikan suku bunga tetap. PMI dan biaya penutupan tidak termasuk.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kalkulator Bunga Majemuk',
        'title' => 'Kalkulator Bunga Majemuk - Pertumbuhan Tabungan & Investasi',
        'description' => 'Lihat bagaimana jumlah awal dan setoran bulanan bertumbuh dengan bunga majemuk, yang dimajemukkan setiap tahun, kuartal, bulan, atau hari.',
        'faq' => [
            [
                'question' => 'Apa itu bunga majemuk?',
                'answer' => 'Bunga yang ditambahkan ke saldo Anda lalu ikut menghasilkan bunga. Seiring waktu, bunga atas bunga bertumbuh lebih cepat daripada setoran.',
            ],
            [
                'question' => 'Apa yang berubah dengan frekuensi pemajemukan?',
                'answer' => 'Seberapa sering bunga ditambahkan. Semakin sering bunga ditambahkan, semakin besar penghasilan Anda pada suku bunga yang sama: 7% yang dimajemukkan bulanan setara dengan 7,23% efektif per tahun.',
            ],
            [
                'question' => 'Kapan setoran ditambahkan?',
                'answer' => 'Pada akhir setiap bulan. Setiap setoran kemudian menghasilkan bunga selama bulan-bulan yang tersisa.',
            ],
            [
                'question' => 'Apakah sudah termasuk pajak atau inflasi?',
                'answer' => 'Tidak. Hasilnya adalah saldo sebelum pajak, biaya, dan inflasi.',
            ],
        ],
        'fields' => [
            'principal' => 'Jumlah awal',
            'contribution' => 'Setoran bulanan',
            'rate' => 'Suku bunga tahunan',
            'years' => 'Tahun',
        ],
        'labels' => [
            'years_too_long' => 'Masukkan maksimal 100 tahun',
            'final_balance' => 'Saldo akhir',
            'interest_earned' => 'Bunga yang diperoleh',
            'of_balance' => ':percent dari saldo akhir',
            'total_contributions' => 'Total setoran',
            'effective_rate' => 'Suku bunga efektif tahunan',
            'effective_rate_hint' => 'Suku bunga dengan memperhitungkan bunga majemuk',
            'principal' => 'Jumlah awal',
            'contributions' => 'Setoran bulanan',
            'interest' => 'Bunga',
            'note' => 'Setoran ditambahkan pada akhir setiap bulan. Pajak, biaya, dan inflasi tidak diperhitungkan.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Kalkulator Target Tabungan',
        'title' => 'Kalkulator Target Tabungan - Berapa yang Harus Ditabung Setiap Bulan',
        'description' => 'Cari tahu berapa yang harus ditabung setiap bulan untuk mencapai target tabungan sebelum tenggat waktu, dengan memperhitungkan tabungan Anda saat ini dan bunga yang dihasilkannya.',
        'faq' => [
            [
                'question' => 'Bagaimana setoran bulanan dihitung?',
                'answer' => 'Tabungan Anda saat ini bertumbuh dengan bunga hingga tenggat waktu. Kalkulator mencari setoran bulanan yang sama besar untuk menutup sisa target, termasuk bunga yang dihasilkan setoran tersebut.',
            ],
            [
                'question' => 'Bagaimana jika tidak ada bunga?',
                'answer' => 'Masukkan 0%. Setoran bulanan kemudian adalah jumlah yang masih dibutuhkan dibagi jumlah bulan.',
            ],
            [
                'question' => 'Mengapa setoran bulanannya 0?',
                'answer' => 'Tabungan Anda saat ini sudah mencapai target dengan sendirinya berkat bunga yang dihasilkan, sehingga tidak perlu setoran.',
            ],
        ],
        'fields' => [
            'goal' => 'Target tabungan',
            'current' => 'Tabungan saat ini',
            'rate' => 'Suku bunga tahunan',
            'years' => 'Jangka waktu mencapai target (tahun)',
        ],
        'labels' => [
            'years_required' => 'Masukkan minimal 1 tahun',
            'years_too_long' => 'Masukkan maksimal 100 tahun',
            'monthly_deposit' => 'Setoran bulanan',
            'for_months' => 'Selama :count bulan',
            'total_deposits' => 'Total setoran',
            'interest_earned' => 'Bunga yang diperoleh',
            'final_balance' => 'Saldo akhir',
            'reached_without_deposits' => 'Tabungan Anda saat ini sudah mencapai target dengan sendirinya',
            'current' => 'Tabungan saat ini',
            'deposits' => 'Setoran bulanan',
            'interest' => 'Bunga',
            'note' => 'Bunga dimajemukkan setiap bulan dan setoran dilakukan pada akhir setiap bulan.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Kalkulator ROI',
        'title' => 'Kalkulator ROI - Return on Investment & ROI Tahunan',
        'description' => 'Hitung return on investment, keuntungan atau kerugian, dan ROI tahunan dari jumlah yang diinvestasikan, jumlah yang diterima kembali, dan lama investasi ditahan.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menghitung ROI?',
                'answer' => 'ROI = (jumlah yang diterima kembali − jumlah yang diinvestasikan) ÷ jumlah yang diinvestasikan. Investasi sebesar 10.000 yang kembali menjadi 15.000 memiliki ROI 50%.',
            ],
            [
                'question' => 'Apa itu ROI tahunan?',
                'answer' => 'Tingkat pertumbuhan per tahun yang menghasilkan hasil yang sama, juga disebut CAGR: (dikembalikan ÷ diinvestasikan)^(1 ÷ tahun) − 1. Dengan ini Anda dapat membandingkan investasi dengan jangka waktu yang berbeda.',
            ],
            [
                'question' => 'Apakah ROI bisa negatif?',
                'answer' => 'Bisa. Jika uang yang Anda terima kembali lebih sedikit daripada yang Anda investasikan, ROI bernilai negatif dan menunjukkan persentase kerugian Anda.',
            ],
        ],
        'fields' => [
            'invested' => 'Jumlah yang diinvestasikan',
            'returned' => 'Jumlah yang diterima kembali',
            'years' => 'Lama investasi (tahun)',
        ],
        'labels' => [
            'invested_required' => 'Masukkan jumlah yang diinvestasikan',
            'roi' => 'ROI',
            'gain' => 'Keuntungan',
            'annualized_roi' => 'ROI tahunan',
            'annualized_hint' => 'Masukkan lama investasi (tahun) untuk melihatnya',
            'multiple' => 'Kelipatan uang',
            'returned' => 'Jumlah yang diterima kembali',
            'invested' => 'Jumlah yang diinvestasikan',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano Virtual',
        'title' => 'Piano Virtual - Main Piano Online dengan Keyboard Anda',
        'description' => 'Mainkan piano di browser dengan mouse, layar sentuh, keyboard komputer, atau keyboard MIDI, dan lihat nama setiap nada serta akor yang Anda mainkan.',
        'faq' => [
            [
                'question' => 'Tombol komputer mana yang memainkan piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L dan ; memainkan tuts putih, sedangkan W, E, T, Y, U, O dan P memainkan tuts hitam. Z dan X menggeser satu oktaf ke bawah dan ke atas.',
            ],
            [
                'question' => 'Mengapa beberapa akor tidak berbunyi dari keyboard komputer saya?',
                'answer' => 'Banyak keyboard komputer tidak dapat mendeteksi kombinasi tertentu dari tiga tombol atau lebih yang ditekan bersamaan. Layar sentuh atau keyboard MIDI tidak memiliki batasan seperti itu.',
            ],
            [
                'question' => 'Bisakah saya menyambungkan piano digital sungguhan?',
                'answer' => 'Bisa, jika piano tersebut memiliki MIDI USB atau Bluetooth dan browser Anda mendukung Web MIDI, seperti Chrome, Edge, dan Firefox. Tombol sambungkan disembunyikan jika browser tidak mendukungnya.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard piano',
            'playing' => 'Anda sedang memainkan',
            'octave' => 'Tombol komputer dimulai dari',
            'octave_down' => 'Turun satu oktaf',
            'octave_up' => 'Naik satu oktaf',
            'connect_midi' => 'Sambungkan keyboard MIDI',
            'midi_connected' => 'Tersambung: :name',
            'midi_none' => 'Keyboard MIDI tidak ditemukan. Colokkan satu dan akan tersambung dengan sendirinya.',
            'midi_denied' => 'Browser memblokir akses MIDI. Izinkan di pengaturan situs lalu coba lagi.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Pencari Akor Piano',
        'title' => 'Pencari Akor Piano - Akor, Nada & Inversi',
        'description' => 'Lihat tuts piano apa saja yang membentuk akor apa pun. Pilih nada dasar, jenis akor, dan inversi untuk mendapatkan nada, simbol akor, dan suaranya.',
        'faq' => [
            [
                'question' => 'Apa itu inversi?',
                'answer' => 'Akor yang sama dengan nada berbeda di posisi paling bawah. C mayor adalah C–E–G pada posisi dasar, E–G–C pada inversi pertama, dan G–C–E pada inversi kedua.',
            ],
            [
                'question' => 'Apa arti garis miring pada C/E?',
                'answer' => 'Huruf setelah garis miring adalah nada terendah. C/E adalah akor C mayor dengan E di bagian bawah, yaitu inversi pertamanya.',
            ],
            [
                'question' => 'Mengapa satu tuts hitam disebut D♭ di satu akor dan C♯ di akor lain?',
                'answer' => 'Tuts-nya sama. Namanya bergantung pada akor, karena setiap nada akor memakai hurufnya sendiri. Pencari ini memilih nama nada dasar yang membutuhkan paling sedikit kres dan mol.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard piano',
            'inversion_missing' => 'Akor ini tidak memiliki inversi ketiga di sini, jadi inversi kedua yang ditampilkan.',
            'play_chord' => 'Mainkan akor',
            'play_notes' => 'Satu nada per satu',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Pencari Tangga Nada Piano',
        'title' => 'Pencari Tangga Nada Piano - Tangga Nada, Nada & Jari',
        'description' => 'Lihat tuts, nada, dan nomor jari tangga nada mayor, minor, pentatonik, blues, dan modal di piano, lalu dengarkan masing-masing dimainkan.',
        'faq' => [
            [
                'question' => 'Apa arti nomor jari?',
                'answer' => 'Kedua tangan dihitung dari ibu jari: 1 ibu jari, 2 jari telunjuk, 3 jari tengah, 4 jari manis, dan 5 jari kelingking.',
            ],
            [
                'question' => 'Apakah ini satu-satunya penjarian yang benar?',
                'answer' => 'Bukan. Ini penjarian yang banyak diajarkan untuk satu oktaf naik; mainkan terbalik untuk turun. Guru dan buku berbeda pendapat pada beberapa tangga nada, dan permainan yang lebih panjang mengubah jari pada nada teratas.',
            ],
            [
                'question' => 'Apa perbedaan antara tangga nada minor?',
                'answer' => 'Minor natural memakai nada-nada dari tanda mukanya. Minor harmonik menaikkan nada ke-7. Minor melodik menaikkan nada ke-6 dan ke-7; secara tradisional dimainkan demikian saat naik dan sebagai minor natural saat turun. Di sini dimainkan sama di kedua arah.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard piano',
            'notes' => 'Not',
            'degrees' => 'Derajat',
            'finger_numbers' => '1 adalah ibu jari dan 5 adalah jari kelingking.',
            'no_fingering' => 'Penjarian ditampilkan untuk tangga nada mayor, minor natural, dan minor harmonik.',
            'play_scale' => 'Putar tangga nada',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Pelatih Not Piano',
        'title' => 'Pelatih Not Piano - Latihan Membaca Partitur',
        'description' => 'Belajar membaca not piano. Lihat not pada paranada G atau F, tekan tuts yang sesuai, lalu pantau akurasi dan rentetan jawaban benar Anda.',
        'faq' => [
            [
                'question' => 'Bagaimana skor dihitung?',
                'answer' => 'Hanya percobaan pertama pada setiap not yang dihitung. Menggunakan petunjuk dihitung sebagai salah, dan melewati not tidak mengubah skor.',
            ],
            [
                'question' => 'Apakah oktaf berpengaruh?',
                'answer' => 'Ya. Setiap posisi pada paranada adalah satu tuts yang tepat, sehingga huruf yang benar di oktaf lain dianggap salah. Setiap nada C pada keyboard diberi label untuk membantu Anda menemukan posisinya.',
            ],
            [
                'question' => 'Bisakah saya menjawab di piano saya sendiri?',
                'answer' => 'Bisa, dengan piano digital yang terhubung lewat MIDI di browser yang mendukungnya, seperti Chrome, Edge, atau Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Keyboard piano',
            'staff' => 'Paranada dengan satu not untuk dibaca',
            'prompt' => 'Tuts manakah not ini?',
            'correct_answer' => 'Benar, itu :note',
            'wrong_answer' => 'Tadi itu :note. Coba lagi.',
            'score' => 'Percobaan pertama',
            'accuracy' => 'Akurasi',
            'streak' => 'Rentetan benar',
            'best_streak' => 'Rentetan terbaik',
            'hint' => 'Tampilkan tuts',
            'skip' => 'Lewati',
            'reset' => 'Mulai ulang',
            'connect_midi' => 'Hubungkan keyboard MIDI',
            'midi_connected' => 'Terhubung: :name',
            'midi_none' => 'Keyboard MIDI tidak ditemukan. Colokkan satu, maka akan terhubung dengan sendirinya.',
            'midi_denied' => 'Browser memblokir akses MIDI. Izinkan di pengaturan situs lalu coba lagi.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Metronom Online - Klik BPM Gratis dengan Tap Tempo',
        'description' => 'Jaga tempo tetap stabil dengan metronom online dari 30 hingga 250 BPM, dengan ketukan pertama beraksen, subdivisi, dan tap tempo.',
        'faq' => [
            [
                'question' => 'Apa arti BPM?',
                'answer' => 'Beats per minute, yaitu jumlah ketukan per menit. Pada 60 BPM ada satu ketukan setiap detik, dan pada 120 BPM ada dua.',
            ],
            [
                'question' => 'Bagaimana cara mengetahui tempo sebuah lagu?',
                'answer' => 'Tekan Tap pada setiap ketukan. Setelah beberapa ketukan, metronom menampilkan tempo rata-rata. Tunggu dua detik untuk memulai lagi.',
            ],
            [
                'question' => 'Pada tempo berapa sebaiknya saya berlatih?',
                'answer' => 'Mulailah dari kecepatan yang membuat Anda tidak membuat kesalahan, meskipun terasa lambat. Naikkan 2 hingga 5 BPM setelah Anda bisa memainkan bagian tersebut dengan bersih beberapa kali berturut-turut.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'Lebih lambat 1 BPM',
            'faster' => 'Lebih cepat 1 BPM',
            'start' => 'Mulai',
            'stop' => 'Berhenti',
            'tap' => 'Tap tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Kalkulator Persentase',
        'title' => 'Kalkulator Persentase - Persen dari, Kenaikan & Diskon',
        'description' => 'Hitung persentase dari suatu angka, berapa persen suatu angka terhadap angka lain, perubahan persentase, atau harga setelah diskon atau kenaikan.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menghitung persentase dari suatu angka?',
                'answer' => 'Kalikan angka tersebut dengan persentasenya lalu bagi 100. 20% dari 150 adalah 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Bagaimana cara menghitung persentase kenaikan?',
                'answer' => 'Kurangi angka baru dengan angka lama, bagi dengan angka lama, lalu kalikan 100. Dari 80 ke 100 adalah (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Mengapa kenaikan 20% diikuti penurunan 20% tidak kembali ke angka awal?',
                'answer' => 'Setiap persentase dihitung dari angka yang berbeda. 100 ditambah 20% menjadi 120, dan 20% dari 120 adalah 24, sehingga hasil akhirnya 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Persentase',
            'number' => 'Angka',
            'part' => 'Bagian',
            'whole' => 'Keseluruhan',
            'from_value' => 'Angka lama',
            'to_value' => 'Angka baru',
        ],
        'labels' => [
            'result' => 'Hasil',
            'remaining' => 'Sisa',
            'increase' => 'Kenaikan',
            'decrease' => 'Penurunan',
            'difference' => 'Selisih',
            'added' => 'Tambahan',
            'saved' => 'Potongan',
            'percent' => 'Persentase',
            'number' => 'Angka',
            'part' => 'Bagian',
            'whole' => 'Keseluruhan',
            'from_value' => 'Angka lama',
            'to_value' => 'Angka baru',
            'formula' => 'Rumus',
            'whole_required' => 'Keseluruhan tidak boleh 0',
            'from_required' => 'Angka lama tidak boleh 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Kalkulator Usia',
        'title' => 'Kalkulator Usia - Usia Tepat dalam Tahun, Bulan & Hari',
        'description' => 'Cari usia Anda secara tepat dalam tahun, bulan, dan hari dari tanggal lahir, plus total hari yang telah dijalani dan waktu menuju ulang tahun berikutnya.',
        'faq' => [
            [
                'question' => 'Bagaimana usia dihitung?',
                'answer' => 'Kalkulator menghitung tahun penuh sejak tanggal lahir, lalu bulan penuh, kemudian sisa harinya. Tahun kabisat dan perbedaan panjang bulan sudah diperhitungkan.',
            ],
            [
                'question' => 'Bisakah saya mengetahui usia saya pada tanggal lain?',
                'answer' => 'Bisa. Ubah tanggal kedua ke hari mana pun setelah tanggal lahir, baik di masa lalu maupun masa depan.',
            ],
            [
                'question' => 'Bagaimana jika saya lahir pada 29 Februari?',
                'answer' => 'Pada tahun tanpa 29 Februari, kalkulator ini menghitung ulang tahun Anda pada 28 Februari.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Tanggal lahir',
            'on_date' => 'Usia pada tanggal ini',
        ],
        'labels' => [
            'age' => 'Usia',
            'next_birthday' => 'Waktu menuju ulang tahun berikutnya',
            'born_on' => 'Lahir pada',
            'total_months' => 'Total bulan',
            'total_weeks' => 'Total minggu',
            'total_days' => 'Total hari',
            'total_hours' => 'Total jam',
            'next_age' => 'Usia pada ulang tahun berikutnya',
            'date_required' => 'Masukkan kedua tanggal',
            'birth_after' => 'Tanggal lahir harus sebelum tanggal yang lain',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Kalkulator BMI',
        'title' => 'Kalkulator BMI - Indeks Massa Tubuh dalam kg atau lb',
        'description' => 'Hitung indeks massa tubuh (BMI) Anda dari tinggi dan berat badan, lihat kategorinya, dan temukan rentang berat badan sehat untuk tinggi Anda.',
        'faq' => [
            [
                'question' => 'Bagaimana BMI dihitung?',
                'answer' => 'BMI adalah berat badan Anda dalam kilogram dibagi kuadrat tinggi badan Anda dalam meter. Pada 65 kg dan 1,70 m hasilnya 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Kategori mana yang harus saya pilih?',
                'answer' => 'Kategori WHO digunakan secara internasional. Kategori Asia-Pasifik menetapkan berat badan berlebih mulai 23 dan obesitas mulai 25, karena risiko kesehatan muncul pada BMI yang lebih rendah di banyak populasi Asia.',
            ],
            [
                'question' => 'Apakah BMI akurat untuk semua orang?',
                'answer' => 'Tidak. BMI tidak dapat membedakan otot dari lemak, sehingga bisa menyesatkan bagi atlet dan lansia. BMI tidak dimaksudkan untuk ibu hamil, dan anak-anak memerlukan grafik sesuai usia dan jenis kelamin. Dokter dapat menilai kesehatan Anda dengan tepat.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Tinggi badan (cm)',
            'weight_kg' => 'Berat badan (kg)',
            'height_ft' => 'Tinggi badan (kaki)',
            'height_in' => 'Tinggi badan (inci)',
            'weight_lb' => 'Berat badan (pon)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Rentang berat badan sehat',
            'for_your_height' => 'untuk tinggi badan Anda',
            'underweight' => 'Berat badan kurang',
            'healthy' => 'Berat badan sehat',
            'overweight' => 'Berat badan berlebih',
            'obese' => 'Obesitas',
            'size_required' => 'Masukkan tinggi dan berat badan Anda',
            'height_unlikely' => 'Periksa tinggi badan. Nilainya harus antara 50 dan 300 cm',
            'note' => 'Hanya untuk orang dewasa. BMI adalah ukuran skrining, bukan diagnosis.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Pemotong Gambar',
        'title' => 'Potong Gambar Online - Pemotong Foto Gratis',
        'description' => 'Potong gambar JPG, PNG, atau WebP dengan menyeret kotak, dengan rasio tetap seperti persegi, 16:9, dan 4:5 atau ukuran piksel yang tepat. Berjalan di browser Anda.',
        'faq' => [
            [
                'question' => 'Bagaimana cara memotong dengan ukuran yang tepat?',
                'answer' => 'Ketik lebar dan tinggi dalam piksel, lalu seret kotak ke bagian yang ingin Anda pertahankan.',
            ],
            [
                'question' => 'Apakah memotong gambar menurunkan kualitas?',
                'answer' => 'Bagian yang Anda pertahankan tidak diubah ukurannya. PNG tetap lossless, sedangkan JPG atau WebP disimpan ulang dengan kualitas tinggi.',
            ],
            [
                'question' => 'Apakah gambar saya diunggah?',
                'answer' => 'Tidak. Gambar dipotong di browser Anda dan tidak pernah keluar dari perangkat Anda.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Area pemotongan: seret atau gunakan tombol panah untuk memindahkannya',
            'unsupported' => 'Browser Anda tidak dapat membuka gambar ini. Coba file PNG, JPG, GIF, atau WebP',
            'original_size' => 'sebelumnya :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generator Kata Sandi',
        'title' => 'Generator Kata Sandi Kuat - Acak & Aman',
        'description' => 'Buat kata sandi acak yang kuat. Pilih panjangnya dan tentukan apakah memakai huruf besar, huruf kecil, angka, dan simbol. Dibuat di browser Anda.',
        'faq' => [
            [
                'question' => 'Berapa panjang kata sandi yang ideal?',
                'answer' => 'Gunakan minimal 12 karakter, dan 16 karakter atau lebih untuk akun penting. Menambah panjang lebih meningkatkan kekuatan daripada menambah simbol.',
            ],
            [
                'question' => 'Apakah kata sandi ini aman digunakan?',
                'answer' => 'Ya. Kata sandi dibuat dari generator acak kriptografi di browser Anda dan tidak pernah dikirim atau disimpan. Simpan yang Anda pakai di pengelola kata sandi.',
            ],
            [
                'question' => 'Apa yang dimaksud karakter yang mirip?',
                'answer' => 'Karakter yang mudah tertukar: I, l, dan 1, serta O, o, dan 0. Hilangkan karakter ini jika kata sandi harus dibaca atau diketik manual.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Aktifkan setidaknya satu jenis karakter',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generator Lorem Ipsum',
        'title' => 'Generator Lorem Ipsum - Teks Placeholder',
        'description' => 'Buat teks placeholder lorem ipsum per paragraf, kalimat, atau kata, sebagai teks biasa atau dengan tag paragraf HTML.',
        'faq' => [
            [
                'question' => 'Apa itu lorem ipsum?',
                'answer' => 'Teks Latin acak yang dipakai untuk mengisi tata letak sebelum teks asli siap. Teks ini berasal dari karya Cicero tahun 45 SM.',
            ],
            [
                'question' => 'Mengapa tidak memakai teks asli?',
                'answer' => 'Teks yang bisa dibaca mengalihkan perhatian ke maknanya. Teks placeholder membuat orang fokus menilai tata letak, font, dan spasi.',
            ],
            [
                'question' => 'Bisakah hasilnya berupa HTML?',
                'answer' => 'Ya. Aktifkan opsi tag HTML untuk membungkus setiap paragraf dengan tag <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Pemeriksa Perbedaan Teks',
        'title' => 'Text Diff - Bandingkan Dua Teks Online',
        'description' => 'Bandingkan dua teks dan lihat apa yang ditambahkan, dihapus, atau diubah, baris demi baris dan kata demi kata. Teks Anda tetap berada di browser.',
        'faq' => [
            [
                'question' => 'Apa arti warna-warnanya?',
                'answer' => 'Baris merah hanya ada di teks asli dan baris hijau hanya ada di teks yang diubah. Kata yang berbeda dalam satu baris disorot lebih tebal.',
            ],
            [
                'question' => 'Bisakah spasi atau huruf kapital diabaikan?',
                'answer' => 'Bisa. Aktifkan Abaikan spasi atau Abaikan huruf besar/kecil, dan baris yang hanya berbeda dalam hal itu dianggap sama.',
            ],
            [
                'question' => 'Apa yang dihasilkan tombol Salin?',
                'answer' => 'Unified diff, format yang dipakai Git dan alat patch, dengan − untuk baris yang dihapus dan + untuk baris yang ditambahkan.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Tempel versi pertama di sini',
            'placeholder_changed' => 'Tempel versi kedua di sini',
            'empty' => 'Tempel dua versi teks untuk melihat perbedaannya.',
            'identical' => 'Kedua teks sama',
            'added' => 'Baris ditambahkan: :count',
            'removed' => 'Baris dihapus: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Penguji Regex',
        'title' => 'Penguji Regex - Uji Regular Expression Online',
        'description' => 'Uji regular expression pada teks Anda. Lihat setiap kecocokan yang disorot beserta posisi dan grupnya, lalu pratinjau penggantiannya.',
        'faq' => [
            [
                'question' => 'Sintaks regex apa yang digunakan?',
                'answer' => 'JavaScript, sesuai yang dijalankan oleh browser Anda. Sebagian besar pola bekerja sama di PHP, Python, dan Java, tetapi ada beberapa fitur yang berbeda, seperti lookbehind dan grup bernama.',
            ],
            [
                'question' => 'Bagaimana cara menggunakan grup pada penggantian?',
                'answer' => 'Tulis $1 untuk grup pertama, $2 untuk grup kedua, $<name> untuk grup bernama, dan $& untuk seluruh kecocokan.',
            ],
            [
                'question' => 'Mengapa muncul pesan bahwa pola saya memakan waktu terlalu lama?',
                'answer' => 'Pengulangan bersarang seperti (a+)+ dapat membuat mesin mencoba kombinasi dalam jumlah sangat besar. Pengujian dihentikan setelah 2 detik agar halaman tidak macet.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'mis. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Tempel teks yang ingin dicari',
            'placeholder_replacement' => 'mis. $1',
            'hint_pattern' => 'Tanpa garis miring di sekelilingnya. Atur flag di atas.',
            'hint_replacement' => 'Opsional. Isi untuk melihat teks setelah diganti.',
            'empty' => 'Masukkan pola untuk melihat kecocokannya.',
            'match_count' => 'Kecocokan: :count',
            'replaced' => 'Setelah diganti',
            'too_slow' => 'Pola ini memakan waktu terlalu lama. Sederhanakan, misalnya dengan menghapus pengulangan bersarang.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minifier HTML, CSS & JavaScript',
        'title' => 'Minifier HTML, CSS & JS - Perkecil Ukuran Kode Online',
        'description' => 'Hapus komentar dan spasi berlebih dari HTML, CSS, atau JavaScript agar halaman dimuat lebih cepat. Kode diproses di browser Anda.',
        'faq' => [
            [
                'question' => 'Apakah minify mengubah cara kerja kode saya?',
                'answer' => 'Tidak. Alat ini hanya menghapus komentar dan spasi kosong yang diabaikan browser. Alat ini tidak mengganti nama variabel atau menulis ulang kode Anda.',
            ],
            [
                'question' => 'Bisakah kode hasil minify dikembalikan menjadi kode yang mudah dibaca?',
                'answer' => 'Bisa, gunakan Code Beautifier untuk menambahkan kembali baris baru dan indentasi. Komentar hilang selamanya, jadi simpan file asli Anda.',
            ],
            [
                'question' => 'Mengapa hasil JavaScript lebih besar dibandingkan minifier lain?',
                'answer' => 'Alat build seperti Terser juga memperpendek nama variabel dan menulis ulang ekspresi. Cara ini menghemat lebih banyak ruang, tetapi bisa merusak kode yang bergantung pada nama.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'JavaScript ini memiliki kesalahan sintaks',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Pemformat YAML',
        'title' => 'Pemformat & Validator YAML - Perbaiki Indentasi Online',
        'description' => 'Format YAML dengan indentasi yang konsisten, periksa kesalahannya, dan urutkan kuncinya. Komentar, tanda kutip, dan angka tetap seperti yang Anda tulis.',
        'faq' => [
            [
                'question' => 'Apakah komentar saya tetap ada?',
                'answer' => 'Ya. Komentar tetap berada di samping kunci atau nilai yang bersangkutan. Baris kosong akan dihapus.',
            ],
            [
                'question' => 'Apakah pemformatan mengubah nilai saya?',
                'answer' => 'Tidak. Nilai seperti 1.10, yes, dan 0o14 ditulis kembali persis seperti yang diketik, dan teks yang diberi tanda kutip tetap memakai tanda kutip.',
            ],
            [
                'question' => 'Mengapa YAML tidak menerima tab?',
                'answer' => 'Standar YAML hanya mengizinkan spasi untuk indentasi. Ganti setiap tab dengan spasi, lalu format lagi.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML tidak valid',
            'comments_removed' => 'Komentar tidak dapat dipertahankan di file ini',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Penjelas Ekspresi Cron',
        'title' => 'Penjelas Ekspresi Cron - Arti & Waktu Eksekusi Berikutnya',
        'description' => 'Tempel jadwal cron untuk melihat arti setiap kolom dan waktu eksekusi berikutnya di zona waktu Anda.',
        'faq' => [
            [
                'question' => 'Apa arti kelima kolom tersebut?',
                'answer' => 'Dari kiri ke kanan: menit, jam, tanggal, bulan, dan hari dalam seminggu. Tanda bintang berarti setiap nilai.',
            ],
            [
                'question' => 'Apa arti */15?',
                'answer' => 'Setiap 15 unit, mulai dari nilai terendah. Pada kolom menit, artinya pada menit ke-0, 15, 30, dan 45 setiap jam.',
            ],
            [
                'question' => 'Mengapa tugas saya berjalan di hari yang tidak saya duga?',
                'answer' => 'Jika Anda mengatur tanggal dan hari dalam seminggu sekaligus, cron berjalan saat salah satunya cocok, bukan hanya saat keduanya cocok.',
            ],
        ],
        'labels' => [
            'minute' => 'Menit',
            'hour' => 'Jam',
            'day' => 'Tanggal',
            'month' => 'Bulan',
            'weekday' => 'Hari dalam seminggu',
            'every_minute' => 'setiap menit',
            'every_hour' => 'setiap jam',
            'every_day' => 'setiap hari',
            'every_month' => 'setiap bulan',
            'every_weekday' => 'setiap hari dalam seminggu',
            'either_day' => 'Dijalankan saat tanggal dalam bulan atau hari dalam minggu cocok.',
            'next_runs' => 'Jadwal berikutnya',
            'never' => 'Jadwal ini tidak pernah dijalankan karena tanggalnya tidak ada.',
            'five_fields' => 'Jadwal cron membutuhkan 5 kolom: ":line"',
            'seconds_field' => 'Ini tampak seperti jadwal dengan kolom detik. Hapus kolom pertama dan gunakan 5 kolom: ":line"',
            'invalid_field' => ':field: ":value" tidak valid',
        ],
    ],

    'html-entities' => [
        'name' => 'Encoder & Decoder HTML Entity',
        'title' => 'Encoder & Decoder HTML Entity - Escape HTML Online',
        'description' => 'Ubah karakter seperti <, > dan & menjadi HTML entity agar tampil sebagai teks, atau ubah entity kembali menjadi karakter biasa.',
        'faq' => [
            [
                'question' => 'Kapan saya perlu meng-encode HTML?',
                'answer' => 'Saat Anda ingin halaman menampilkan kode atau karakter khusus sebagai teks. Tanpa encoding, browser akan membaca <b> sebagai tag, bukan menampilkannya.',
            ],
            [
                'question' => 'Karakter apa saja yang selalu di-encode?',
                'answer' => 'Lima karakter yang memiliki arti dalam HTML: &, <, >, " dan \'. Aktifkan opsi untuk juga meng-encode huruf beraksen, simbol, dan emoji.',
            ],
            [
                'question' => 'Apakah encoding membuat input pengguna aman?',
                'answer' => 'Aman untuk teks di antara tag dan dalam atribut yang diberi tanda kutip. Tidak cukup di dalam script, style, atau tautan, jadi gunakan escaping bawaan framework Anda di sana.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Hapus Baris Duplikat',
        'title' => 'Hapus Baris Duplikat Online - Bersihkan Daftar',
        'description' => 'Hapus baris yang berulang dari sebuah daftar dan pertahankan yang pertama, dengan urutan asli. Berguna untuk email, kata kunci, dan log.',
        'faq' => [
            [
                'question' => 'Salinan baris mana yang dipertahankan?',
                'answer' => 'Yang pertama. Baris lainnya tetap dalam urutan yang sama.',
            ],
            [
                'question' => 'Mengapa dua baris yang tampak sama keduanya tetap ada?',
                'answer' => 'Mungkin keduanya berbeda huruf besar atau spasinya. Aktifkan Abaikan huruf besar/kecil dan Pangkas baris agar dianggap sama.',
            ],
            [
                'question' => 'Apakah ada batas ukuran?',
                'answer' => 'Tidak ada batas tetap. Daftar dengan ratusan ribu baris dapat berjalan di sebagian besar komputer, karena semuanya diproses di browser Anda.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Urutkan Baris',
        'title' => 'Urutkan Baris Sesuai Abjad Online - A ke Z, Panjang, Acak',
        'description' => 'Urutkan daftar sesuai abjad, balik urutannya, urutkan berdasarkan panjang baris, atau acak.',
        'faq' => [
            [
                'question' => 'Bagaimana angka diurutkan?',
                'answer' => 'Dengan Urutkan angka berdasarkan nilai aktif, "item 2" muncul sebelum "item 10". Matikan untuk membandingkan digit demi digit.',
            ],
            [
                'question' => 'Bagaimana huruf beraksen diurutkan?',
                'answer' => 'Berdasarkan abjad bahasa yang Anda gunakan untuk melihat situs ini, sehingga huruf seperti é atau ñ berada di tempat yang diharapkan pembaca asli.',
            ],
            [
                'question' => 'Bisakah saya mengacak daftar lebih dari sekali?',
                'answer' => 'Bisa. Pilih urutan lain lalu Acak lagi, atau edit teksnya, untuk mendapatkan urutan acak yang baru.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generator Teks Unik',
        'title' => 'Generator Teks Unik - Font Salin & Tempel',
        'description' => 'Ubah teks biasa menjadi gaya tebal, miring, tulisan tangan, gotik, dan lainnya untuk disalin ke bio media sosial, postingan, dan obrolan.',
        'faq' => [
            [
                'question' => 'Apakah ini font sungguhan?',
                'answer' => 'Bukan. Ini adalah karakter Unicode khusus yang tampak seperti huruf bergaya, sehingga tampilannya tetap sama di mana pun Anda menempelkannya.',
            ],
            [
                'question' => 'Mengapa saya melihat kotak kosong?',
                'answer' => 'Perangkat atau aplikasi tidak memiliki font untuk karakter tersebut. Coba gaya lain, karena tebal dan miring bisa digunakan di paling banyak tempat.',
            ],
            [
                'question' => 'Apakah ada kekurangannya?',
                'answer' => 'Pembaca layar mungkin melewati huruf-huruf ini atau membacanya satu per satu, dan pencarian tidak selalu menemukannya. Gunakan untuk dekorasi, bukan untuk informasi penting.',
            ],
        ],
        'labels' => [
            'bold' => 'Tebal',
            'italic' => 'Miring',
            'bold_italic' => 'Tebal miring',
            'sans_bold' => 'Tebal modern',
            'sans_italic' => 'Miring modern',
            'script' => 'Tulisan tangan',
            'bold_script' => 'Tulisan tangan tebal',
            'gothic' => 'Gotik',
            'double_struck' => 'Garis ganda',
            'monospace' => 'Mesin tik',
            'circled' => 'Lingkaran',
            'squared' => 'Kotak',
            'wide' => 'Lebar',
            'strikethrough' => 'Coret',
            'underline' => 'Garis bawah',
            'upside_down' => 'Terbalik',
            'copy' => 'Salin',
            'copied' => 'Tersalin!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generator Favicon',
        'title' => 'Generator Favicon - Buat favicon.ico & Ikon Aplikasi dari Gambar',
        'description' => 'Ubah logo atau foto menjadi favicon.ico dan semua ukuran ikon yang dibutuhkan situs web, lengkap dengan kode HTML untuk memasangnya.',
        'faq' => [
            [
                'question' => 'Apa saja isi unduhannya?',
                'answer' => 'File ZIP berisi favicon.ico (16, 32, dan 48 piksel), ikon PNG dari 16 hingga 512 piksel, Apple touch icon, web manifest, dan kode HTML.',
            ],
            [
                'question' => 'Gambar apa yang sebaiknya saya gunakan?',
                'answer' => 'Gambar persegi berukuran minimal 512 × 512 piksel dengan bentuk yang sederhana. Detail kecil dan teks panjang akan hilang pada ukuran 16 piksel.',
            ],
            [
                'question' => 'Mengapa favicon lama saya masih muncul?',
                'answer' => 'Browser menyimpan favicon dalam waktu lama. Buka halaman di jendela pribadi atau hapus cache untuk melihat favicon yang baru.',
            ],
        ],
        'labels' => [
            'unsupported' => 'File ini tidak dapat dibaca sebagai gambar',
            'small_image' => 'Gambar ini hanya berukuran :size piksel. Ikon yang lebih besar mungkin terlihat buram, jadi gunakan minimal 512 × 512 jika bisa.',
            'html_heading' => 'Tambahkan ini di dalam <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Roda Putar',
        'title' => 'Roda Putar - Putar Roda untuk Memilih Nama Secara Acak',
        'description' => 'Tambahkan nama atau pilihan, putar roda, dan biarkan roda memilih satu secara acak. Cocok untuk giveaway, kelas, permainan, dan pengambilan keputusan.',
        'faq' => [
            [
                'question' => 'Apakah roda ini adil?',
                'answer' => 'Ya. Setiap entri memiliki peluang yang sama pada setiap putaran. Pemenang dipilih oleh pembangkit angka acak aman di browser Anda sebelum roda mulai berputar.',
            ],
            [
                'question' => 'Bisakah saya memberi satu entri peluang lebih besar?',
                'answer' => 'Bisa. Tambahkan entri itu di lebih dari satu baris, dan setiap baris mendapat potongannya sendiri.',
            ],
            [
                'question' => 'Bagaimana cara memilih beberapa pemenang yang berbeda?',
                'answer' => 'Aktifkan Hapus pemenang setelah setiap putaran, sehingga tidak ada yang bisa menang dua kali.',
            ],
        ],
        'labels' => [
            'entry' => 'Opsi :number',
            'entries' => 'Entri (satu per baris)',
            'spin' => 'Putar',
            'winner' => 'Pemenangnya adalah',
            'history' => 'Hasil sebelumnya',
            'need_two' => 'Tambahkan setidaknya dua entri untuk memutar.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Konverter Zona Waktu',
        'title' => 'Konverter Zona Waktu - Bandingkan Waktu di Seluruh Dunia',
        'description' => 'Konversikan tanggal dan jam ke zona waktu lain dan lihat pukul berapa sekarang di kota-kota besar. Sudah termasuk waktu musim panas (DST).',
        'faq' => [
            [
                'question' => 'Apakah waktu musim panas (DST) diperhitungkan?',
                'answer' => 'Ya. Konverter ini memakai aturan yang berlaku di setiap kota pada tanggal yang Anda pilih, bukan aturan hari ini.',
            ],
            [
                'question' => 'Apa itu UTC?',
                'answer' => 'Coordinated Universal Time (Waktu Universal Terkoordinasi), standar acuan untuk semua zona waktu. UTC+7 berarti 7 jam lebih cepat dari UTC.',
            ],
            [
                'question' => 'Kota saya tidak ada dalam daftar. Apa yang harus saya pilih?',
                'answer' => 'Pilih kota yang berada di zona waktu yang sama. Untuk sebagian besar negara, ibu kota atau kota terbesarnya biasanya cocok.',
            ],
        ],
        'fields' => [
            'date' => 'Tanggal',
            'time' => 'Jam',
        ],
        'labels' => [
            'difference' => 'Selisih waktu',
            'ahead' => ':city lebih cepat :hours',
            'behind' => ':city lebih lambat :hours',
            'same_time' => 'Waktu yang sama',
            'skipped' => 'Jam dimajukan pada saat ini, sehingga waktu tersebut tidak ada di zona waktu pertama. Waktu valid berikutnya yang digunakan.',
            'date_required' => 'Masukkan tanggal dan jam',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Kalkulator PPN',
        'title' => 'Kalkulator PPN - Tambah atau Hapus PPN & GST',
        'description' => 'Tambahkan PPN ke harga, atau cari harga bersih dan pajak dari harga yang sudah termasuk PPN. Bisa dipakai untuk tarif apa pun, termasuk GST dan pajak penjualan.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menghitung harga tanpa PPN?',
                'answer' => 'Bagi harga dengan 1 ditambah tarifnya. Dengan PPN 20%, 120 ÷ 1,20 = 100, jadi PPN-nya 20.',
            ],
            [
                'question' => 'Mengapa tidak bisa langsung mengurangi total dengan 20%?',
                'answer' => 'Karena PPN adalah 20% dari harga bersih, bukan dari total. 20% dari 120 adalah 24, padahal PPN di dalamnya hanya 20.',
            ],
            [
                'question' => 'Tarif mana yang harus saya gunakan?',
                'answer' => 'Tarif berbeda-beda tergantung negara dan produknya. Periksa tarif terbaru di otoritas pajak Anda.',
            ],
        ],
        'fields' => [
            'price' => 'Harga',
            'vat_rate' => 'Tarif PPN',
        ],
        'labels' => [
            'net' => 'Harga tanpa PPN',
            'vat' => 'PPN',
            'gross' => 'Harga dengan PPN',
            'price_required' => 'Masukkan harga',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Kalkulator Gaji Vietnam',
        'title' => 'Kalkulator Gaji Bruto ke Neto Vietnam 2027',
        'description' => 'Konversikan gaji Vietnam dari bruto ke neto atau neto ke bruto, lengkap dengan tarif asuransi 2027, pengurangan keluarga, dan pajak penghasilan pribadi.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menghitung gaji neto di Vietnam?',
                'answer' => 'Gaji neto adalah gaji bruto dikurangi asuransi wajib (10,5%) dan pajak penghasilan pribadi. Pajak dikenakan atas sisa penghasilan setelah dikurangi asuransi dan pengurangan keluarga.',
            ],
            [
                'question' => 'Apa saja pengurangan keluarga?',
                'answer' => '15,5 juta VND per bulan untuk diri sendiri dan 6,2 juta VND untuk setiap tanggungan yang terdaftar.',
            ],
            [
                'question' => 'Apa itu gaji asuransi?',
                'answer' => 'Gaji yang dilaporkan perusahaan Anda untuk jaminan sosial. Jika lebih rendah dari gaji bruto, masukkan nilainya. Isi 0 untuk menggunakan seluruh gaji.',
            ],
        ],
        'fields' => [
            'salary' => 'Gaji bulanan (VND)',
            'dependents' => 'Jumlah tanggungan',
            'insurance_salary' => 'Gaji asuransi (VND, 0 = seluruh gaji)',
        ],
        'labels' => [
            'gross' => 'Gaji bruto',
            'net' => 'Gaji neto',
            'insurance' => 'Asuransi',
            'social' => 'Jaminan sosial',
            'health' => 'Asuransi kesehatan',
            'unemployment' => 'Asuransi pengangguran',
            'income' => 'Penghasilan sebelum pajak',
            'personal_deduction' => 'Pengurangan pribadi',
            'dependents_deduction' => 'Pengurangan tanggungan',
            'taxable' => 'Penghasilan kena pajak',
            'tax' => 'Pajak penghasilan pribadi',
            'note' => 'Perkiraan untuk wajib pajak residen dengan kontrak kerja 3 bulan atau lebih, menggunakan aturan yang berlaku mulai 1 Januari 2027. Tunjangan bebas pajak tidak termasuk.',
            'salary_required' => 'Masukkan gaji',
            'salary_too_high' => 'Gaji ini terlalu tinggi untuk dihitung',
            'insurance_too_high' => 'Gaji asuransi terlalu tinggi untuk gaji ini',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Kalkulator Tip',
        'title' => 'Kalkulator Tip - Bagi Tagihan dengan Tip',
        'description' => 'Hitung tip dari tagihan dan berapa yang harus dibayar setiap orang saat tagihan dibagi.',
        'faq' => [
            [
                'question' => 'Berapa tip yang sebaiknya saya berikan?',
                'answer' => 'Tergantung negaranya. Di Amerika Serikat, 15% hingga 20% lazim di restoran, sedangkan di banyak negara lain biaya layanan sudah termasuk atau tip kecil sudah cukup.',
            ],
            [
                'question' => 'Apakah tip dihitung dari jumlah sebelum atau sesudah pajak?',
                'answer' => 'Keduanya boleh. Jumlah sebelum pajak adalah pilihan tradisional dan menghasilkan tip yang sedikit lebih rendah.',
            ],
            [
                'question' => 'Apa fungsi pembulatan ke atas?',
                'answer' => 'Setiap bagian dibulatkan ke atas hingga jumlah bulat berikutnya, dan selisihnya ditambahkan ke tip.',
            ],
        ],
        'fields' => [
            'bill' => 'Tagihan',
            'tip_percent' => 'Tip',
            'people' => 'Jumlah orang',
        ],
        'labels' => [
            'per_person' => 'Setiap orang membayar',
            'tip' => 'Tip',
            'bill' => 'Tagihan',
            'total' => 'Total dengan tip',
            'people' => 'Jumlah orang',
            'tip_per_person' => 'Tip per orang',
            'bill_required' => 'Masukkan jumlah tagihan',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Kalkulator IPK',
        'title' => 'Kalkulator IPK - Indeks Prestasi Kumulatif Berdasarkan SKS',
        'description' => 'Hitung indeks prestasi Anda dari nilai huruf pada skala 4,0, atau rata-rata tertimbang dari nilai angka pada skala apa pun.',
        'faq' => [
            [
                'question' => 'Bagaimana cara menghitung IPK?',
                'answer' => 'Kalikan poin setiap nilai dengan SKS mata kuliahnya, jumlahkan hasilnya, lalu bagi dengan total SKS.',
            ],
            [
                'question' => 'Berapa poin untuk setiap nilai huruf?',
                'answer' => 'A bernilai 4, B bernilai 3, C bernilai 2, D bernilai 1, dan F bernilai 0. Tanda plus menambah 0,3 dan tanda minus mengurangi 0,3, tetapi A+ tetap dihitung 4.',
            ],
            [
                'question' => 'Bisakah dipakai untuk nilai skala 10, 20, atau 100?',
                'answer' => 'Bisa. Pilih nilai angka dan masukkan semua nilai dengan skala yang sama. Hasilnya juga memakai skala tersebut.',
            ],
        ],
        'labels' => [
            'course' => 'Mata kuliah',
            'credits' => 'SKS',
            'grade' => 'Nilai',
            'add' => 'Tambah mata kuliah',
            'remove' => 'Hapus mata kuliah',
            'gpa' => 'IPK',
            'average' => 'Rata-rata',
            'total_credits' => 'Total SKS',
            'empty' => 'Pilih nilai untuk setidaknya satu mata kuliah.',
        ],
    ],

    'online-timer' => [
        'name' => 'Timer Online',
        'title' => 'Timer Online, Stopwatch & Pomodoro - Gratis dengan Suara',
        'description' => 'Timer hitung mundur dengan suara, stopwatch dengan waktu putaran, dan timer Pomodoro untuk fokus bekerja, semuanya dalam satu halaman.',
        'faq' => [
            [
                'question' => 'Apakah timer tetap berjalan di tab lain?',
                'answer' => 'Ya. Timer terus menghitung dan tetap berbunyi saat Anda membuka tab lain, dan sisa waktu tampil di judul tab. Jangan tutup tab atau biarkan komputer masuk mode tidur.',
            ],
            [
                'question' => 'Mengapa tidak ada suara?',
                'answer' => 'Pastikan Suara aktif, tab tidak dibisukan, dan volume cukup keras. Di ponsel, matikan juga mode senyap.',
            ],
            [
                'question' => 'Apa itu teknik Pomodoro?',
                'answer' => 'Anda bekerja selama 25 menit, lalu istirahat 5 menit. Setelah empat sesi, Anda istirahat lebih lama selama 15 menit.',
            ],
        ],
        'labels' => [
            'hours' => 'Jam',
            'minutes' => 'Menit',
            'seconds' => 'Detik',
            'minutes_short' => 'mnt',
            'start' => 'Mulai',
            'pause' => 'Jeda',
            'lap' => 'Putaran',
            'skip' => 'Lewati',
            'finished' => 'Waktu habis!',
            'focus' => 'Fokus',
            'short_break' => 'Istirahat singkat',
            'long_break' => 'Istirahat panjang',
            'sessions' => 'Sesi selesai',
            'lap_time' => 'Waktu putaran',
            'total_time' => 'Total waktu',
        ],
    ],
];

<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter va tekshirgich onlayn',
        'description' => 'JSON\'ni formatlang, tekshiring, minifikatsiya qiling va saralang. Xatolar aniq qator va ustunni ko\'rsatadi.',
        'faq' => [
            [
                'question' => 'Mening JSON\'im serverga yuboriladimi?',
                'answer' => 'Yo\'q. Formatlash va tekshirish butunlay brauzeringizda amalga oshiriladi.',
            ],
            [
                'question' => 'JSON\'ni minifikatsiya qilsa ham bo\'ladimi?',
                'answer' => 'Ha. Rejimni Minify ga o\'rnating, shunda barcha bo\'shliqlar olib tashlanadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz JSON',
            'location' => 'qator :line, ustun :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer onlayn - JSON\'ni daraxt ko\'rinishida ko\'ring',
        'description' => 'JSON\'ni yig\'iladigan daraxt ko\'rinishida ko\'ring. Kalit va qiymatlarni qidiring hamda istalgan tugunning yo\'lini nusxalang.',
        'faq' => [
            [
                'question' => 'Mening JSON\'im serverga yuboriladimi?',
                'answer' => 'Yo\'q. JSON butunlay brauzeringizda tahlil qilinib, daraxt ko\'rinishida chiziladi.',
            ],
            [
                'question' => 'Qiymatning yo\'lini qanday olish mumkin?',
                'answer' => 'Daraxtdagi istalgan qatorni bosing. Uning yo\'li, masalan $.users[0].name, daraxt ostida nusxalash tugmasi bilan chiqadi.',
            ],
            [
                'question' => 'Katta fayllarni ochish mumkinmi?',
                'answer' => 'Ha. Dastlab faqat yuqori darajalar chiziladi, chuqurroq darajalar esa ochilganda chiziladi, shuning uchun katta hujjatlar tez ishlaydi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz JSON',
            'location' => 'qator :line, ustun :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter va Beautifier onlayn',
        'description' => 'XML\'ni tanlangan indentatsiya bilan chiroyli ko\'rinishga keltiring va tekshiring.',
        'faq' => [
            [
                'question' => 'U mening XML\'imni tekshiradimi?',
                'answer' => 'Ha. Brauzeringizning XML tahlilchisi hujjatni tekshirib, birinchi xatoni ko\'rsatadi.',
            ],
            [
                'question' => 'Izohlar va CDATA saqlanadimi?',
                'answer' => 'Ha. Izohlar, CDATA bo\'limlari va ishlov berish ko\'rsatmalari o\'z holicha saqlanadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter va Beautifier onlayn',
        'description' => 'SQL so\'rovlarini MySQL, PostgreSQL, SQLite, SQL Server va Oracle uchun formatlang.',
        'faq' => [
            [
                'question' => 'Qaysi SQL dialektlari qo\'llab-quvvatlanadi?',
                'answer' => 'Standart SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) va Oracle PL/SQL.',
            ],
            [
                'question' => 'U mening so\'rovimni ishga tushiradimi?',
                'answer' => 'Yo\'q. So\'rov faqat brauzeringizda qayta formatlanadi va hech qachon bajarilmaydi.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL\'ni formatlab bo\'lmadi',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS va JS Beautifier',
        'title' => 'HTML, CSS va JavaScript Beautifier onlayn',
        'description' => 'Minifikatsiya qilingan yoki tartibsiz HTML, CSS va JavaScript kodini chiroyli ko\'rinishga keltiring.',
        'faq' => [
            [
                'question' => 'Kodni minifikatsiyadan chiqarish mumkinmi?',
                'answer' => 'Ha. Minifikatsiya qilingan kodni joylashtiring, u o\'qish uchun qulay qatorlarga qayta joylashtiriladi.',
            ],
            [
                'question' => 'Bu mening kodim ishlash usulini o\'zgartiradimi?',
                'answer' => 'Yo\'q. Faqat bo\'shliqlar va qator uzilishlari o\'zgaradi.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML va CSV konvertori',
        'title' => 'JSON ni YAML, XML, CSV yoki TOML ga onlayn konvertatsiya qilish',
        'description' => 'JSON, YAML, XML, CSV va TOML o\'rtasida istalgan yo\'nalishda ma\'lumotlarni konvertatsiya qiling.',
        'faq' => [
            [
                'question' => 'Ichma-ich obyektlar CSV ga qanday yoziladi?',
                'answer' => 'Har bir qator obyekt bo\'lishi kerak. Ichki qiymatlar o\'z katakchasida JSON matni sifatida yoziladi.',
            ],
            [
                'question' => 'XML qanday JSON ga moslashtiriladi?',
                'answer' => 'Atributlar @ bilan boshlanadigan kalitlarga aylanadi, takrorlanuvchi elementlar massivlarga aylanadi, aralash matn esa #text ga joylashtiriladi.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Noto\'g\'ri kiritish',
            'xml_unsupported' => 'XML kiritish uchun DOMParser mavjud brauzer kerak.',
            'csv_needs_rows' => 'CSV chiqishi uchun obyektlar ro\'yxati kerak, masalan, [{"id": 1}].',
            'row' => 'qator :row',
            'toml_needs_table' => 'TOML chiqishi uchun yuqori darajada JSON obyekti kerak, masalan, {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown dan HTML ga',
        'title' => 'GitHub uslubidagi Markdown dan HTML ga konvertor, jonli ko\'rinish bilan',
        'description' => 'GitHub uslubidagi Markdown ni HTML ga konvertatsiya qiling va natijani ko\'ring.',
        'faq' => [
            [
                'question' => 'Qaysi Markdown uslubi ishlatiladi?',
                'answer' => 'GitHub uslubidagi Markdown: jadvallar, vazifalar ro\'yxati va kod bloklari bilan.',
            ],
            [
                'question' => 'Ko\'rinish xavfsizmi?',
                'answer' => 'Ha. Ko\'rinish skriptlar ishga tushmaydigan sandbox muhitida ko\'rsatiladi.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML dan Markdown ga',
        'title' => 'HTML dan Markdown ga onlayn konvertor',
        'description' => 'HTML ni brauzeringizda toza CommonMark yoki GitHub uslubidagi Markdown ga konvertatsiya qiling.',
        'faq' => [
            [
                'question' => 'CommonMark va GFM o\'rtasida qanday farq bor?',
                'answer' => 'CommonMark qat\'iy Markdown standarti. GitHub Flavored Markdown unga jadvallar, o\'chirilgan matn va vazifalar ro\'yxatini qo\'shadi. CommonMark rejimida jadvallar va o\'chirilgan matn HTML sifatida saqlanadi, CommonMark bunga ruxsat beradi.',
            ],
            [
                'question' => 'Skriptlar va uslublar konvertatsiya qilinadimi?',
                'answer' => 'Yo\'q. Skript, uslub va forma elementlari olib tashlanadi, chunki Markdown ularga mos keladigan narsaga ega emas.',
            ],
            [
                'question' => 'Markdown ni yana HTML ga konvertatsiya qilsa bo\'ladimi?',
                'answer' => 'Ha. Markdown dan HTML ga konvertordan foydalaning, u ham jonli ko\'rinishni ko\'rsatadi.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix vaqt belgisi konvertori',
        'title' => 'Unix vaqt belgisidan sanaga konvertor',
        'description' => 'Unix vaqt belgilarini sanaga va sanalarni vaqt belgisiga UTC va sizning vaqt mintaqangizda konvertatsiya qiling.',
        'faq' => [
            [
                'question' => 'Soniyalarmi yoki millisoniyalarmi?',
                'answer' => 'Ikkalasi ham. 12 yoki undan ko\'p raqamli sonlar millisoniya sifatida o\'qiladi.',
            ],
            [
                'question' => 'Qanday sana formatlarini kiritish mumkin?',
                'answer' => '2026-01-31T09:00:00Z kabi ISO 8601 va eng ko\'p uchraydigan sana formatlari.',
            ],
        ],
        'labels' => [
            'invalid' => 'Unix vaqt belgisi yoki sanani kiriting.',
            'unix_seconds' => 'Unix soniyalari',
            'unix_milliseconds' => 'Unix millisekundlari',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Mahalliy (:zone)',
            'relative' => 'Nisbiy',
        ],
    ],

    'color-converter' => [
        'name' => 'Rang konvertori',
        'title' => 'Rang konvertori: HEX, RGB, HSL va OKLCH',
        'description' => 'HEX, RGB, HSL va OKLCH o\'rtasida ranglarni shaffoflik bilan konvertatsiya qiling.',
        'faq' => [
            [
                'question' => 'Qanday kiritish formatlari ishlaydi?',
                'answer' => 'HEX (#rgb, #rrggbb, alfa bilan), rgb(), hsl() va oklch() zamonaviy yoki vergulli sintaksisda.',
            ],
            [
                'question' => 'OKLCH nima?',
                'answer' => 'Bu rang fazosi bo\'lib, unda teng o\'zgarishlar ko\'z uchun teng darajada farqli ko\'rinadi. Barcha zamonaviy brauzerlar uni qo\'llab-quvvatlaydi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Rang aniqlanmadi. HEX, rgb(), hsl() yoki oklch() dan foydalaning.',
        ],
    ],

    'case-converter' => [
        'name' => 'Harf konvertori',
        'title' => 'Harf konvertori: camelCase, snake_case, kebab-case',
        'description' => 'Matnni camelCase, PascalCase, snake_case, kebab-case, Title Case va boshqa formatlarga konvertatsiya qiling.',
        'faq' => [
            [
                'question' => 'Bir vaqtning o\'zida ko\'p qatorni konvertatsiya qilsam bo\'ladimi?',
                'answer' => 'Ha. Har bir qator alohida konvertatsiya qilinadi.',
            ],
            [
                'question' => 'Qisqartmalar to\'g\'ri ishlanadimi?',
                'answer' => 'Ha. "getUserByID" va "HTTPResponse" to\'g\'ri so\'zlarga ajratiladi.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kodlash va dekodlash',
        'title' => 'Base64 kodlovchi va dekodlovchi onlayn',
        'description' => 'Matnni Base64 ga kodlang yoki Base64 ni matnga dekodlang, to\'liq UTF-8 qo\'llab-quvvatlashi bilan.',
        'faq' => [
            [
                'question' => 'URL-xavfsiz Base64 nima?',
                'answer' => 'U + va / o\'rniga - va _ dan foydalanadi hamda = to\'ldiruvchisini olib tashlaydi, shu tufayli URL larda ishlatish qulay.',
            ],
            [
                'question' => 'Emoji va urg\'uli harflarni qo\'llab-quvvatlaydimi?',
                'answer' => 'Ha. Matn avval UTF-8 ga kodlanadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Noto\'g\'ri Base64 yoki natija UTF-8 matni emas.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL kodlash va dekodlash',
        'title' => 'URL kodlovchi va dekodlovchi onlayn',
        'description' => 'URL manzillari va so\'rov qatori qiymatlarini foiz kodlash yoki dekodlash.',
        'faq' => [
            [
                'question' => 'URL komponentimi yoki to\'liq URL?',
                'answer' => 'URL komponenti / ? & = kabi belgilarni ham kodlaydi. To\'liq URL esa ularni saqlaydi, shunda URL ishlashda davom etadi.',
            ],
            [
                'question' => '+ belgisi bo\'shliq sifatida dekodlanadimi?',
                'answer' => 'Ha, URL komponentini dekodlashda, HTML forma ma\'lumotlaridagi kabi.',
            ],
        ],
        'labels' => [
            'invalid' => ':line qatorida noto\'g\'ri foiz kodlash.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT dekoder',
        'title' => 'JWT dekoder: JSON Web Token da\'volarini o\'qish',
        'description' => 'JSON Web Token ni dekodlab, uning sarlavhasi, yuklamasi va amal qilish muddatini o\'qing.',
        'faq' => [
            [
                'question' => 'Tokenni bu yerga joylashtirish xavfsizmi?',
                'answer' => 'Token faqat brauzeringizda dekodlanadi. Shunga qaramay, jonli ishlab chiqarish tokenlarini ulashmang.',
            ],
            [
                'question' => 'Imzoni tekshiradimi?',
                'answer' => 'Yo\'q. Tekshirish uchun maxfiy kalit yoki ochiq kalit kerak, ular hech qachon serveringizdan chiqmasligi kerak.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT nuqtalar bilan ajratilgan uchta qismdan iborat.',
            'invalid_part' => ':part ni dekodlab bo\'lmadi.',
            'header' => 'Sarlavha',
            'payload' => 'Yuk (Payload)',
            'claims' => 'Vaqt da\'volari',
            'issued_at' => 'Berilgan vaqt',
            'not_before' => 'Bundan oldin emas',
            'expires_at' => 'Amal qilish muddati tugaydi',
            'expired' => 'muddati o\'tgan',
            'not_expired' => 'hali amal qiladi',
            'signature_note' => 'Imzo tekshirilmagan: tekshirish uchun maxfiy kalit yoki ochiq kalit kerak.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID va ULID generatori',
        'title' => 'UUID v4, UUID v7 va ULID generatori',
        'description' => 'Tasodifiy UUID v4, vaqt bo\'yicha tartiblangan UUID v7 va ULID qiymatlarini ommaviy ravishda yarating.',
        'faq' => [
            [
                'question' => 'Qaysi versiyasini ishlatish kerak?',
                'answer' => 'UUID v7 va ULID yaratilgan vaqt bo\'yicha saralanadi, bu ma\'lumotlar bazasi kalitlari uchun mos. UUID v4 to\'liq tasodifiy.',
            ],
            [
                'question' => 'Ular yetarlicha tasodifiymi?',
                'answer' => 'Ha. Ular brauzeringizning kriptografik jihatdan xavfsiz tasodifiy sonlar generatoridan foydalanadi.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash generatori',
        'title' => 'MD5, SHA-1, SHA-256 va SHA-512 hash generatori',
        'description' => 'Istalgan matnning MD5, SHA-1, SHA-256, SHA-384 va SHA-512 hashlarini yarating.',
        'faq' => [
            [
                'question' => 'Bu yordamida parollarni hash qilsa bo\'ladimi?',
                'answer' => 'Parollarni oddiy hash ko\'rinishida saqlamang. Buning o\'rniga serveringizda bcrypt yoki Argon2 dan foydalaning.',
            ],
            [
                'question' => 'MD5 hali ham xavfsizmi?',
                'answer' => 'Faqat nazorat yig\'indilari uchun. MD5 va SHA-1 xavfsizlik maqsadlarida yaroqsiz.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA hashlari xavfsiz (HTTPS) ulanishni talab qiladi. Ushbu sahifani HTTPS orqali oching.',
        ],
    ],

    'word-counter' => [
        'name' => 'So\'z va belgilar hisoblagichi',
        'title' => 'Onlayn so\'z hisoblagichi va belgilar hisoblagichi',
        'description' => 'Istalgan tildagi so\'zlar, belgilar, gaplar, paragraflar va o\'qish vaqtini hisoblang.',
        'faq' => [
            [
                'question' => 'Yapon yoki xitoy so\'zlarini hisoblaydimi?',
                'answer' => 'Ha. So\'zlar brauzeringizning til bo\'yicha matnni ajratish vositasi yordamida aniqlanadi.',
            ],
            [
                'question' => 'O\'qish vaqti qanday hisoblanadi?',
                'answer' => 'Daqiqada 200 so\'z hisobida, yuqoriga yaxlitlangan holda.',
            ],
        ],
        'labels' => [
            'words' => 'So\'zlar',
            'characters' => 'Belgilar',
            'characters_no_spaces' => 'Bo\'shliqlarsiz belgilar',
            'sentences' => 'Gaplar',
            'paragraphs' => 'Paragraflar',
            'lines' => 'Qatorlar',
            'reading_time' => 'O‘qish vaqti',
            'minutes' => ':count daq',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML ko‘ruvchi',
        'title' => 'XML ko‘ruvchi onlayn - XML’ni daraxt ko‘rinishida o‘rganing',
        'description' => 'XML’ni yig‘iladigan daraxt ko‘rinishida, atributlar, qidiruv va tugun yo‘llari bilan ko‘ring. Shuningdek, formatlaydi va tekshiradi.',
        'faq' => [
            [
                'question' => 'XML’im serverga yuboriladimi?',
                'answer' => 'Yo‘q. XML brauzeringizda tahlil qilinadi va daraxt shaklida chiziladi.',
            ],
            [
                'question' => 'Atributlar qanday ko‘rsatiladi?',
                'answer' => 'Atributlar @ bilan boshlanadigan kalitlar sifatida chiqadi, masalan @id. Ichki elementlar bilan aralashgan matn #text sifatida ko‘rinadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Noto‘g‘ri XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML ko‘ruvchi',
        'title' => 'HTML ko‘ruvchi onlayn - HTML’ni oldindan ko‘ring va chiroyli qiling',
        'description' => 'HTML’ni joylang, uning ko‘rinishini ko‘ring va toza tarzda chekintirilgan holda oling. Skriptlar bloklanadi, shuning uchun oldindan ko‘rish xavfsiz.',
        'faq' => [
            [
                'question' => 'HTML ichidagi JavaScript ishlaydimi?',
                'answer' => 'Yo‘q. Oldindan ko‘rish skriptlari o‘chirilgan, izolyatsiyalangan freym bo‘lib, joylangan kod ishga tushmaydi va bu sahifaga yeta olmaydi.',
            ],
            [
                'question' => 'HTML’im yuklanadimi?',
                'answer' => 'Yo‘q. Formatlash ham, oldindan ko‘rish ham brauzeringizda amalga oshiriladi.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS tekshiruvchi',
        'title' => 'CSS tekshiruvchi onlayn - CSS’da xatolarni tekshiring',
        'description' => 'Noma’lum xossalar, noto‘g‘ri qiymatlar, yaroqsiz selektorlar va yopilmagan figurali qavslarni qator raqamlari bilan toping.',
        'faq' => [
            [
                'question' => 'Tekshiruvchi nimani to‘g‘ri deb hisoblashini qanday aniqlaydi?',
                'answer' => 'U brauzeringizning CSS dvigatelidan so‘raydi. Brauzeringiz qo‘llamaydigan xossa yoki qiymat xabar qilinadi, shuning uchun natijalar zamonaviy brauzerlarga mos keladi.',
            ],
            [
                'question' => 'Nega sotuvchi prefiksli xossa belgilanadi?',
                'answer' => '-moz- kabi prefikslar faqat bitta brauzerda ishlaydi. Joriy brauzeringiz uni tanimasa, u ro‘yxatga kiritiladi, shunda hali ham kerakligini tekshirishingiz mumkin.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz CSS’ni tekshira olmaydi.',
            'missing_colon' => '"xossa: qiymat" kutilgan edi, lekin ":text" topildi',
            'empty_value' => '":property" uchun qiymat yo‘q',
            'unknown_property' => 'Noma’lum xossa ":property"',
            'unknown_vendor_property' => 'Sotuvchi prefiksli ":property" xossasi bu brauzerda qo‘llanmaydi',
            'invalid_value' => '":property" uchun noto‘g‘ri qiymat: :value',
            'unknown_at_rule' => 'Noma’lum at-qoida :name',
            'missing_selector' => 'Qoidada selektor yo‘q',
            'invalid_selector' => 'Noto‘g‘ri selektor ":selector"',
            'unexpected_brace' => 'Ochiq blok yo‘q, lekin kutilmagan "}" topildi',
            'unexpected_text' => 'Kutilmagan matn ":text"',
            'unclosed_block' => 'Bu yerda ochilgan blok hech qachon yopilmaydi',
            'valid' => 'Xatolar topilmadi.',
            'summary' => ':rules ta qoida va :declarations ta deklaratsiya tekshirildi.',
            'found' => 'Topildi: :count ta muammo',
            'line' => 'Qator :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel\'dan HTML jadvalga',
        'title' => 'Excel\'dan HTML jadval konvertori onlayn',
        'description' => 'Excel yoki Google Sheets\'dan yoki CSV\'dan katakchalarni joylashtiring va jonli ko\'rinishga ega toza HTML jadvalni oling.',
        'faq' => [
            [
                'question' => 'Men .xlsx faylini yuklay olamanmi?',
                'answer' => 'Bevosita yo\'q. Excel\'da katakchalarni tanlang, nusxalang va bu yerga joylashtiring. CSV faylni ham ochishingiz mumkin.',
            ],
            [
                'question' => 'HTML belgilari qochirilganmi?',
                'answer' => 'Ha. Katakchalaringizdagi < va & kabi belgilar qochiriladi, shuning uchun jadvalda aynan joylashtirgan matningiz ko\'rinadi.',
            ],
        ],
        'labels' => [
            'empty' => 'Qatorlar topilmadi',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Raqam asosi konvertori',
        'title' => 'Oltilikdan o\'nlikka, o\'nlikdan oltilikka va ikkilikka konvertor',
        'description' => 'Raqamlarni o\'nlik, o\'n oltilik, ikkilik va sakkizlik sanoq tizimlari o\'rtasida konvertatsiya qiling. Juda katta va manfiy raqamlar bilan ishlaydi.',
        'faq' => [
            [
                'question' => 'Qaysi asosda kiritganimni qanday biladi?',
                'answer' => 'Prefiks ishlating: o\'n oltilik uchun 0x, ikkilik uchun 0b, sakkizlik uchun 0o. Prefiksisiz faqat raqamlar o\'nlik, A-F harflari esa o\'n oltilik deb hisoblanadi. Shuningdek, From bo\'limida asosni tanlashingiz mumkin.',
            ],
            [
                'question' => 'Hajmda cheklov bormi?',
                'answer' => 'Amaliy cheklov yo\'q. Raqamlar katta butun sonlar sifatida qayta ishlanadi, shuning uchun har bir raqam saqlanadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqli raqam emas: :value',
            'decimal' => 'O\'nlik',
            'hex' => 'O\'n oltilik',
            'binary' => 'Ikkilik',
            'octal' => 'Sakkizlik',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM\'dan PX\'ga konvertor',
        'title' => 'REM\'dan PX\'ga va PX\'dan REM\'ga konvertor',
        'description' => 'Istalgan asosiy shrift hajmi bilan rem ni px ga va px ni rem ga konvertatsiya qiling. Bitta qiymatlar va butun CSS bloklari bilan ishlaydi.',
        'faq' => [
            [
                'question' => 'Qaysi asosiy shrift hajmidan foydalanish kerak?',
                'answer' => 'Brauzerlar standart holatda 16px ishlatadi, shuning uchun 1rem = 16px. Saytingizda html elementida boshqa shrift hajmi o\'rnatilgan bo\'lsa, uni o\'zgartiring.',
            ],
            [
                'question' => 'CSS joylashtirsam bo\'ladimi?',
                'answer' => 'Ha. Matndagi har bir rem qiymati (yoki teskari konvertatsiyada px qiymati) konvertatsiya qilinadi, qolgan qismi esa saqlanadi.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Asosiy shrift hajmi 0 dan katta bo\'lishi kerak',
        ],
    ],

    'color-shades' => [
        'name' => 'Rang tonlari generatori',
        'title' => 'HEX asosidagi rang tonlari, ochroqlari va to\'qroqlari generatori',
        'description' => 'Istalgan HEX, RGB yoki HSL rangining ochroq, to\'qroq va xira variantlarini 10% qadam bilan yarating. Namunani bossangiz, u nusxalanadi.',
        'faq' => [
            [
                'question' => 'Ochroq, to\'qroq va xira ranglar o\'rtasida qanday farq bor?',
                'answer' => 'Ochroq variant oqni, to\'qroq variant qorani, xira variant esa kulrangni qo\'shadi. Har bir qator sizning rangingizdan sof aralashmagacha 10% qadamlar bilan boradi.',
            ],
            [
                'question' => 'Qaysi rang formatlarini kiritish mumkin?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() va oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqli rang emas. #3b82f6, rgb(59 130 246) yoki hsl(217 91% 60%) ni sinab ko\'ring.',
            'tints' => 'Ochroqlar',
            'shades' => 'To\'qroqlar',
            'tones' => 'Ranglar',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Rasmni Base64 ga aylantirish',
        'title' => 'Rasmni Base64 ga aylantirish onlayn',
        'description' => 'Rasmni Base64 data URL, CSS fon, HTML img tegi yoki Markdown ko\'rinishiga aylantiring. Oflaynda ishlaydi.',
        'faq' => [
            [
                'question' => 'Rasmim yuklanadimi?',
                'answer' => 'Yo\'q. Fayl brauzeringiz tomonidan o\'qiladi va qurilmangizdan hech qachon chiqmaydi.',
            ],
            [
                'question' => 'Rasmni qachon Base64 ko\'rinishida joylashtirish kerak?',
                'answer' => 'Kichik piktogramma va rasmlar uchun, so\'rovni tejash maqsadida. Base64 fayldan taxminan uchdan bir qismga katta bo\'ladi, shuning uchun katta rasmlar uchun oddiy fayllardan foydalanishda davom eting.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu faylni rasm sifatida o\'qib bo\'lmadi',
        ],
    ],

    'background-remover' => [
        'name' => 'Fon olib tashlash',
        'title' => 'Rasm fonini onlayn bepul olib tashlash',
        'description' => 'Fotosuratdan fonni soniyalar ichida olib tashlang. Shaffof PNG oling yoki obyektni bir xil rangli fonga joylang.',
        'faq' => [
            [
                'question' => 'Rasmim yuklanadimi?',
                'answer' => 'Faqat sun’iy intellekt usulida. Ko‘pchilik logotip va ikonkalar kabi oddiy, bir rangli fondagi rasmlar brauzeringizda qayta ishlanadi va hech qachon qurilmangizdan chiqmaydi. Fotosuratlar sun’iy intellekt modeli uchun HTTPS orqali serverimizga yuboriladi va bir soat ichida o‘chiriladi. Ular hech kimga berilmaydi va boshqa maqsadda ishlatilmaydi.',
            ],
            [
                'question' => 'Avtomatik, Sun’iy intellekt va Bir rangli fon nima qiladi?',
                'answer' => 'Bir rangli fon silliq qirralar bilan bitta tekis fon rangini olib tashlaydi va logotip, ikonka hamda grafikalar uchun eng aniq natijani beradi. Sun’iy intellekt fotosuratdagi obyektni topadi. Avtomatik rejim rasmingiz qirralari bir rangda bo‘lsa Bir rangli fondan, aks holda Sun’iy intellektdan foydalanadi. Fonning bir qismi qolsa rang bardoshliligini oshiring, obyektning qismlari yo‘qolsa kamaytiring.',
            ],
            [
                'question' => 'Qaysi rasmlar eng yaxshi natija beradi?',
                'answer' => 'Bitta aniq obyekti bor, masalan odam, mahsulot yoki uy hayvoni tushirilgan va foni obyektdan ajralib turadigan suratlar. Mayda sochlar va shaffof buyumlarni ozgina tuzatish kerak bo\'lishi mumkin.',
            ],
            [
                'question' => 'Qaysi formatlar va o\'lchamlar qo\'llab-quvvatlanadi?',
                'answer' => '20 MB gacha va 6000 × 6000 piksel o\'lchamgacha bo\'lgan PNG, JPG va WebP rasmlar. Natija doim PNG bo\'ladi va rasmingiz bilan bir xil o\'lchamda chiqadi.',
            ],
        ],
        'labels' => [
            'unsupported' => '20 MB gacha va 6000 × 6000 piksel o\'lchamgacha bo\'lgan PNG, JPG yoki WebP rasmdan foydalaning',
            'rate_limited' => 'Qisqa vaqt ichida juda ko\'p rasm yuborildi. Iltimos, bir daqiqa kutib, qayta urinib ko\'ring',
            'timeout' => 'Bu juda uzoq davom etmoqda. Iltimos, qayta urinib ko\'ring yoki kichikroq rasmdan foydalaning',
            'failed' => 'Bu rasmning fonini olib tashlab bo\'lmadi. Iltimos, boshqa rasmni sinab ko\'ring',
            'network' => 'Serverga ulanib bo\'lmadi. Internet aloqasini tekshirib, qayta urinib ko\'ring',
            'method_solid' => 'Bir rangli fon · brauzeringizda',
            'method_ai' => 'Sun’iy intellekt',
        ],
    ],

    'image-compressor' => [
        'name' => 'Rasm kompressori',
        'title' => 'Rasmlarni onlayn siqish - JPG, PNG va WebP fayl hajmini kamaytirish',
        'description' => 'JPG, PNG va WebP rasmlarini brauzeringizda kichraytiring. Sifatni tanlang va qancha joy tejalishini ko‘ring. Hech narsa yuklanmaydi.',
        'faq' => [
            [
                'question' => 'Rasmim yuklanadimi?',
                'answer' => 'Yo‘q. Rasm brauzeringizda siqiladi va qurilmangizdan chiqmaydi.',
            ],
            [
                'question' => '“Aqlli” rejim nima qiladi?',
                'answer' => 'U JPG suratlarni JPG holida saqlaydi, qolganlarini, masalan PNG skrinshotlar va grafikalarni, WebP formatida saqlaydi. WebP PNG’dan ancha kichik bo‘ladi va shaffoflikni saqlaydi.',
            ],
            [
                'question' => 'Qaysi sifatni tanlash kerak?',
                'answer' => 'Veb uchun suratlarda 70–80% yaxshi muvozanat: fayl ancha kichik bo‘ladi, farqni esa deyarli sezmaysiz. Kichik rasmlar (thumbnail) uchun pastroq, yaqinlashtirib ko‘riladigan rasmlar uchun yuqoriroq tanlang.',
            ],
            [
                'question' => 'Nega rasmim kichraymadi?',
                'answer' => 'U allaqachon yaxshi siqilgan. Qayta siqish joy tejamasa, asl fayl o‘zi qaytariladi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz bu rasmni och olmaydi. PNG, JPG, GIF yoki WebP faylini sinab ko‘ring',
            'size_change' => 'avval :from edi (:percent)',
            'already_small' => 'allaqachon yaxshi siqilgan, asl fayl saqlandi',
        ],
    ],

    'image-resizer' => [
        'name' => 'Rasm o‘lchamini o‘zgartirish',
        'title' => 'Rasm o‘lchamini onlayn o‘zgartirish - eni va bo‘yini piksellarda sozlash',
        'description' => 'JPG, PNG yoki WebP rasmini piksellarda aniq eni va bo‘yiga o‘zgartiring, xohlasangiz nisbatlarini saqlab. Brauzeringizda ishlaydi.',
        'faq' => [
            [
                'question' => 'Nisbatlarni qanday saqlayman?',
                'answer' => 'Faqat enini yoki faqat bo‘yini kiriting, ikkinchisini 0 qoldiring. U o‘zi hisoblanadi. Ikkalasi ham kiritilgan va “Nisbatlarni saqlash” tanlangan bo‘lsa, rasm shu o‘lcham ichiga sig‘diriladi.',
            ],
            [
                'question' => 'Rasmni kattalashtirsa bo‘ladimi?',
                'answer' => 'Ha, har bir tomoni bo‘yicha 10 000 pikselgacha. Kattalashtirish tafsilot qo‘sha olmaydi, shuning uchun kichik rasm xiraroq ko‘rinadi.',
            ],
            [
                'question' => 'Qaysi formatda olaman?',
                'answer' => 'Rasmingiz bilan bir xil: JPG JPG bo‘lib, PNG PNG bo‘lib, WebP WebP bo‘lib qoladi. GIF kabi boshqa formatlar PNG sifatida saqlanadi.',
            ],
            [
                'question' => 'Rasmim yuklanadimi?',
                'answer' => 'Yo‘q. Rasm brauzeringizda o‘zgartiriladi va qurilmangizdan chiqmaydi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz bu rasmni och olmaydi. PNG, JPG, GIF yoki WebP faylini sinab ko‘ring',
            'size_required' => 'Enini, bo‘yini yoki ikkalasini kiriting',
            'too_large' => 'Natija har bir tomoni bo‘yicha ko‘pi bilan :max piksel bo‘lishi mumkin',
            'original_size' => 'avval :size edi',
        ],
    ],

    'image-converter' => [
        'name' => 'Rasm konvertori',
        'title' => 'Rasm konvertori - PNG, JPG va WebP’ni onlayn o‘zgartirish',
        'description' => 'Rasmlarni PNG, JPG va WebP o‘rtasida brauzeringizda konvertatsiya qiling: WebP’dan PNG’ga, PNG’dan JPG’ga, JPG’dan WebP’ga va boshqalar. Hech narsa yuklanmaydi.',
        'faq' => [
            [
                'question' => 'Qaysi formatlarni konvertatsiya qilish mumkin?',
                'answer' => 'Brauzeringiz ocha oladigan istalgan rasm, jumladan PNG, JPG, GIF, WebP, SVG, BMP va AVIF, PNG, JPG yoki WebP’ga.',
            ],
            [
                'question' => 'Shaffoflikka nima bo‘ladi?',
                'answer' => 'PNG va WebP uni saqlaydi. JPG shaffoflikni saqlay olmaydi, shuning uchun shaffof joylar siz tanlagan fon rangi bilan to‘ldiriladi.',
            ],
            [
                'question' => 'Sifat nimani o‘zgartiradi?',
                'answer' => 'JPG va WebP qanchalik kuchli siqilishini. Sifat past bo‘lsa, fayl kichikroq bo‘ladi. PNG yo‘qotishsiz, shuning uchun unga sifat tegishli emas.',
            ],
            [
                'question' => 'Animatsiyali GIF’lar qo‘llab-quvvatlanadimi?',
                'answer' => 'Faqat birinchi kadr konvertatsiya qilinadi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz bu rasmni ocha olmaydi. PNG, JPG, GIF yoki WebP faylini sinab ko‘ring',
            'format_unsupported' => 'brauzeringiz bu formatda saqlay olmaydi, PNG sifatida saqlandi',
        ],
    ],

    'image-rotator' => [
        'name' => 'Rasmni aylantirish va aks ettirish',
        'title' => 'Rasmni onlayn aylantirish - rasmni 90° ga burish va aks ettirish',
        'description' => 'Rasmni 90°, 180° yoki 270° ga aylantiring va uni gorizontal yoki vertikal aks ettiring. Brauzeringizda ishlaydi, hech narsa yuklanmaydi.',
        'faq' => [
            [
                'question' => 'Nega fotosuratim yon tomonga burilib qolgan?',
                'answer' => 'Telefonlar qurilma qaysi tomonga tutilganini rasmdan alohida saqlaydi, ba’zi ilovalar esa buni hisobga olmaydi. Fotosuratni shu yerda aylantirib, yuklab oling, shunda u butunlay tuzaladi.',
            ],
            [
                'question' => 'Rasmni qanday qilib aks ettiraman?',
                'answer' => 'Chap va o‘ngni ko‘zgudagidek almashtirish uchun “Gorizontal aks ettirish” opsiyasini yoqing. “Vertikal aks ettirish” rasmni teskari aylantiradi.',
            ],
            [
                'question' => 'Aylantirish sifatni pasaytiradimi?',
                'answer' => 'PNG rasmlar har bir pikselni saqlab qoladi. JPG va WebP yuqori sifatda qayta saqlanadi, shuning uchun farqni sezish juda qiyin.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz bu rasmni ocha olmaydi. PNG, JPG, GIF yoki WebP faylini sinab ko‘ring',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 dan rasmga',
        'title' => 'Base64 dan rasmga dekoder onlayn',
        'description' => 'Base64 yoki data URL ni joylashtiring, rasmni ko\'ring, hajmini bilib oling va faylga yuklab oling.',
        'faq' => [
            [
                'question' => 'Data:image/... prefiksi kerakmi?',
                'answer' => 'Yo\'q. Oddiy Base64 ham ishlaydi. Rasm turi faylning dastlabki baytlaridan aniqlanadi.',
            ],
            [
                'question' => 'Qanday formatlar qo\'llab-quvvatlanadi?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO va AVIF, agar brauzeringiz ularni ko\'rsata olsa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu yaroqli Base64 emas',
            'not_image' => 'Bu Base64 brauzeringiz ko\'rsata oladigan rasmni o\'z ichiga olmaydi',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Ikkilik dan matnga',
        'title' => 'Ikkilik dan matnga va ASCII konverteri onlayn',
        'description' => 'Ikkilik, hex, sakkizlik yoki o\'nlik ASCII kodlarini matnga va orqaga aylantiring. UTF-8 va emojilarni qo\'llab-quvvatlaydi.',
        'faq' => [
            [
                'question' => 'O\'nlik formati nima qiladi?',
                'answer' => 'U belgi kodlarini o\'qiydi va yozadi, masalan, "Hi" uchun 72 105. Bular ingliz matni uchun ASCII kodlari, qolgan hamma narsa uchun esa Unicode kod nuqtalari.',
            ],
            [
                'question' => 'Baytlar orasida bo\'shliq kerakmi?',
                'answer' => 'Yo\'q. 0100100001101001 kabi uzun ketma-ketlik avtomatik ravishda 8 bitli baytlarga bo\'linadi.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" bu format uchun yaroqli emas',
            'byte_range' => '":token" bir baytdan (255) katta',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Matnni shifrlash va deshifrlash',
        'title' => 'Matnni AES-256 yordamida onlayn shifrlash va deshifrlash',
        'description' => 'Matnni parol bilan AES-256-GCM yordamida shifrlang, so\'ngra xuddi shu parol bilan deshifrlang.',
        'faq' => [
            [
                'question' => 'Shifrlash qanchalik kuchli?',
                'answer' => 'U AES-256-GCM dan foydalanadi. Kalit parolingizdan PBKDF2-SHA-256 yordamida, 250 000 takrorlash va tasodifiy salt bilan hosil qilinadi, shuning uchun uzun parol eng muhimi.',
            ],
            [
                'question' => 'Nima uchun natija har safar boshqacha?',
                'answer' => 'Har safar yangi tasodifiy salt va IV ishlatiladi, shuning uchun bir xil matn hech qachon bir xil natijaga shifrlanmaydi. Istalgan natija deshifrlanadi.',
            ],
            [
                'question' => 'Boshqa vositalar yaratgan matnni deshifrlash mumkinmi?',
                'answer' => 'Faqat shu vosita yaratgan matnni. Boshqa vositalar boshqa formatlardan foydalanadi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeringiz bu yerda shifrlashni qo\'llab-quvvatlamaydi. Xavfsiz (https) sahifadan foydalaning.',
            'password_required' => 'Parolni kiriting',
            'invalid' => 'Bu shu vosita tomonidan shifrlangan matn emas',
            'wrong_password' => 'Parol noto\'g\'ri yoki matn o\'zgartirilgan',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Tasodifiy emoji generator',
        'title' => 'Tasodifiy emoji generator - Tasodifiy emojilarni tanlang',
        'description' => 'Barcha kategoriyalardan yoki faqat smayllar, hayvonlar, ovqat, bayroqlar va boshqalardan tasodifiy emojilar oling.',
        'faq' => [
            [
                'question' => 'Tanlovlar haqiqatan tasodifiymi?',
                'answer' => 'Ha. Ular brauzeringizning xavfsiz tasodifiy sonlar generatoridan foydalanadi.',
            ],
            [
                'question' => 'Nega ba\'zi emojilar boshqacha ko\'rinadi?',
                'answer' => 'Har bir tizim emojilarni o\'z shrifti bilan chizadi, shuning uchun ular Apple, Android va Windows\'da biroz boshqacha ko\'rinadi.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA kod generatori',
        'title' => '2FA kod generatori - maxfiy kalitdan 2FA kodlarini olish (TOTP)',
        'description' => '2FA maxfiy kalitini yoki otpauth:// havolasini qo‘ying va joriy 6 xonali ikki bosqichli kodni oling. Kodlar brauzeringizda yaratiladi va avtomatik yangilanadi.',
        'faq' => [
            [
                'question' => '2FA maxfiy kalitim biror joyga yuboriladimi?',
                'answer' => 'Yo‘q. Kodlar brauzeringizda Web Crypto API yordamida hisoblanadi. Maxfiy kalitingiz serverlarimizga yuborilmaydi va saqlanmaydi.',
            ],
            [
                'question' => '2FA maxfiy kalitini qayerdan topaman?',
                'answer' => 'Ikki bosqichli autentifikatsiyani yoqqaningizda, aksar saytlar QR kodni va “Skanerlab bo‘lmayaptimi?” havolasini ko‘rsatadi. U kalitni ochib beradi: A–Z harflari va 2–7 raqamlaridan iborat qator.',
            ],
            [
                'question' => 'Nima uchun kodim qabul qilinmayapti?',
                'answer' => 'Kodlar vaqtga bog‘liq, shuning uchun qurilmangiz soati to‘g‘riligini tekshiring. Agar sayt nostandart sozlamalardan foydalansa, raqamlar soni, davr va algoritmni ham tekshiring.',
            ],
            [
                'question' => 'Uni bir nechta hisob uchun ishlatsam bo‘ladimi?',
                'answer' => 'Ha. Har bir maxfiy kalit yoki otpauth:// havolasini alohida qatorga yozing, shunda barcha kodlarni bir vaqtda ko‘rasiz.',
            ],
            [
                'question' => 'Buni autentifikator ilovasi o‘rniga ishlatishim kerakmi?',
                'answer' => 'Undan maxfiy kalitni sinash, hisobni sozlash yoki telefon qo‘lingizda bo‘lmaganda kod olish uchun foydalaning. Kundalik kirish uchun maxfiy kalitlarni autentifikator ilovasi yoki parol menejerida saqlang.',
            ],
        ],
        'labels' => [
            'empty' => 'Kodni ko‘rish uchun chapga 2FA maxfiy kalitini yoki otpauth:// havolasini qo‘ying.',
            'next' => 'Keyingisi:',
            'refreshes' => 'Yangi kod :seconds soniyadan keyin',
            'invalid_secret' => 'Yaroqli 2FA maxfiy kaliti emas: :value. A–Z harflari va 2–7 raqamlaridan foydalaning.',
            'invalid_uri' => 'Bu otpauth:// havolasini o‘qib bo‘lmadi.',
            'hotp_unsupported' => 'Faqat vaqtga asoslangan (otpauth://totp) kodlar qo‘llab-quvvatlanadi.',
            'needs_https' => 'Brauzeringiz bu vositaga faqat xavfsiz (https) sahifada ruxsat beradi.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR kod generatori',
        'title' => 'Bepul QR kod generatori - QR kodlarni SVG yoki PNG formatida yarating',
        'description' => 'Havola, matn, Wi-Fi ma\'lumotlari yoki vizitkani QR kodga aylantiring. Ranglar, o\'lcham va xatolarni tuzatish darajasini tanlang, so\'ng SVG yoki PNG sifatida yuklab oling. Ro\'yxatdan o\'tish shart emas, suv belgisi yo\'q.',
        'faq' => [
            [
                'question' => 'Bu QR kodlarning amal qilish muddati tugaydimi?',
                'answer' => 'Yo\'q. Matn serverda emas, QR kodning o\'zida saqlanadi, shuning uchun kontent yaroqli bo\'lgancha ishlayveradi. O\'chirib qo\'yish mumkin bo\'lgan kuzatuvchi yo\'naltirish ham yo\'q.',
            ],
            [
                'question' => 'SVG yuklab olaymi yoki PNG?',
                'answer' => 'SVG vektor rasm bo\'lib, istalgan o\'lchamda ham aniq qoladi, shuning uchun bosma va dizayn dasturlari uchun eng yaxshisi. PNG esa piksellardan iborat rasm bo\'lib, hujjatlar, chatlar va veb-saytlar kabi hamma joyda ishlaydi.',
            ],
            [
                'question' => 'Xatolarni tuzatishning qaysi darajasini tanlashim kerak?',
                'answer' => 'Ko\'p hollarda Medium (o\'rta) mos keladi. Kod kichik bosilsa, iflos bo\'lishi mumkin bo\'lsa yoki ustiga logotip qo\'yilsa, High (yuqori) darajani tanlang. Low (past) daraja ekranda ko\'rsatiladigan uzun matn uchun eng kichik kodni hosil qiladi.',
            ],
            [
                'question' => 'QR kodga qancha matn sig\'adi?',
                'answer' => 'Low darajada 2 953 baytgacha matn yoki 7 089 ta raqam sig\'adi. Qancha ko\'p ma\'lumot kiritsangiz, kod shuncha zichlashadi va skanerlash qiyinlashadi, shuning uchun havolalarni qisqa qiling.',
            ],
            [
                'question' => 'Ranglarni o\'zgartirsam bo\'ladimi?',
                'answer' => 'Ha. Istalgan HEX rangni kiriting, lekin kod to\'q rangda, fon esa och rangda bo\'lsin va kontrast kuchli bo\'lsin. Ko\'plab skanerlar to\'q fondagi och kodlarni o\'qiy olmaydi.',
            ],
            [
                'question' => 'Matnim biror joyga yuboriladimi?',
                'answer' => 'Yo\'q. QR kod brauzeringizda yaratiladi, shuning uchun matn, jumladan Wi-Fi parollari ham serverlarimizga hech qachon yetib bormaydi.',
            ],
            [
                'question' => 'Logotip qo‘sha olamanmi?',
                'answer' => 'Ha. Logotip yonidagi «Fayl ochish» tugmasini bosing va rasmni tanlang. U kodning o‘rtasiga joylashtiriladi, kod esa skanerlanishi saqlanib qolishi uchun yuqori xatoliklarni tuzatish darajasiga o‘tadi. Logotip o‘lchamini 30% yoki undan kichik qiling va kodni telefoningizda sinab ko‘ring.',
            ],
        ],
        'labels' => [
            'details' => 'Versiya :version · :modules × :modules modul',
            'too_long' => 'Bu matn QR kod uchun juda uzun. Xatolarni tuzatishning bu darajasida chegara :limit bayt. Matnni qisqartiring yoki pastroq darajani tanlang.',
            'invalid_color' => '":value" yaroqli rang emas. #000000 kabi HEX koddan foydalaning.',
            'logo_level' => 'Yuqori xatoliklarni tuzatish (logotip)',
            'invalid_logo' => 'Logotip rasm fayli bo‘lishi kerak, masalan, PNG, JPG yoki SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Bank QR Generator',
        'title' => 'Vietnam Bank QR Generator - Bank o\'tkazmasi uchun QR kod yaratish (statik yoki dinamik)',
        'description' => 'Vietnamdagi har qanday bank ilovasi skanerlay oladigan bank o\'tkazmasi QR kodini yarating. Bankni tanlang, hisob raqamini kiriting, dinamik QR kod uchun summa va o\'tkazma izohini qo\'shing.',
        'faq' => [
            [
                'question' => 'Statik va dinamik QR kod o\'rtasida qanday farq bor?',
                'answer' => 'Statik QR kodda faqat bankingiz va hisob raqamingiz bo\'ladi, shuning uchun to\'lovchi summani o\'zi kiritadi. Uni bir marta chop etib, barcha to\'lovlar uchun ishlatish mumkin. Dinamik QR kodda summa ham bo\'ladi, shuning uchun to\'lovchi faqat o\'tkazmani tasdiqlaydi. Har bir buyurtma yoki hisob-faktura uchun yangisini yarating.',
            ],
            [
                'question' => 'Uni qaysi ilovalar skanerlay oladi?',
                'answer' => 'Vietnamdagi NAPAS 247 o\'tkazmalarini qo\'llab-quvvatlaydigan barcha bank ilovalari, jumladan Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB va VPBank, shuningdek MoMo va ZaloPay kabi hamyonlar.',
            ],
            [
                'question' => 'Dinamik QR kodning amal qilish muddati tugaydimi?',
                'answer' => 'Yo\'q. Bu yerda "dinamik" kodda summa borligini bildiradi, u internetda saqlanishini emas. Barcha ma\'lumotlar kodning o\'zida bo\'ladi, shuning uchun hisob ochiq ekan, kod ishlayveradi.',
            ],
            [
                'question' => 'Nega o\'tkazma izohimdagi urg\'u belgilari olib tashlanadi?',
                'answer' => 'Banklar o\'tkazma izohida faqat urg\'usiz harflar, raqamlar va bo\'shliqlarni qabul qiladi, shuning uchun "Thanh toán" "Thanh toan" bo\'lib qoladi. Izoh 50 belgigacha bo\'lishi mumkin.',
            ],
            [
                'question' => 'Hisob egasining ismini kiritishim kerakmi?',
                'answer' => 'Yo\'q. To\'lovchining bank ilovasi ismni bank va hisob raqami bo\'yicha o\'zi topadi va o\'tkazma tasdiqlanishidan oldin ko\'rsatadi, shunda to\'lovchi uni tekshirib olishi mumkin.',
            ],
            [
                'question' => 'Bank ma\'lumotlarim biror joyga yuboriladimi?',
                'answer' => 'Yo\'q. QR kod brauzeringizda yaratiladi, shuning uchun hisob raqamingiz, summa va izoh serverlarimizga hech qachon yetib bormaydi.',
            ],
            [
                'question' => 'Tranzaksiya ID nima uchun kerak?',
                'answer' => 'Undan buyurtma, hisob-faktura yoki bron raqami uchun foydalaning, shunda har bir to\'lovni solishtirib olasiz. U QR koddagi havola maydonida saqlanadi va o\'tkazma izohining boshiga ham qo\'shiladi, chunki aksariyat banklar ko\'chirmada faqat izohni ko\'rsatadi. Faqat harf va raqamlardan foydalaning, 25 belgigacha.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Bank hisob raqamingiz bank ilovasida ko\'rinadigan ko\'rinishda, bo\'shliqlarsiz. Karta raqami emas.',
            'hint_type_static' => 'Faqat hisobingizni o\'z ichiga oladi. To\'lovchi summani o\'zi kiritadi, shuning uchun uni bir marta chop etib, qayta ishlatish mumkin.',
            'hint_type_dynamic' => 'Summani o\'z ichiga oladi, shuning uchun to\'lovchi faqat tasdiqlaydi. Har bir to\'lov uchun yangi kod yarating.',
            'hint_transaction_id' => 'To\'lovni solishtirish uchun buyurtma yoki hisob-faktura raqami. U o\'tkazma izohining boshiga qo\'shiladi.',
            'hint_note' => 'O\'tkazmada ko\'rsatiladi. Urg\'u belgilari avtomatik olib tashlanadi.',
            'placeholder_account' => 'masalan, 0123456789',
            'placeholder_amount' => 'masalan, 250000',
            'placeholder_transaction_id' => 'masalan, DH1024',
            'placeholder_note' => 'masalan, Buyurtma uchun to\'lov',
            'any_amount' => 'Summani to\'lovchi kiritadi',
            'invalid_account' => 'To\'g\'ri hisob raqamini kiriting: 19 tagacha harf yoki raqam.',
            'invalid_bank' => 'Ro\'yxatdan bankni tanlang.',
            'invalid_amount' => 'Dinamik QR kod uchun summani kiriting yoki to\'lovchi o\'zi kiritishi uchun Statik ni tanlang.',
            'note_too_long' => 'Tranzaksiya ID va o\'tkazma izohi birgalikda ko\'pi bilan :max belgi bo\'lishi mumkin.',
            'invalid_transaction_id' => 'Tranzaksiya ID faqat harf va raqamlardan iborat bo\'lishi mumkin, ko\'pi bilan :max belgi.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Raqamni so\'zga aylantirish',
        'title' => 'Raqamni so\'zga aylantiruvchi onlayn vosita',
        'description' => 'Raqamlarni ingliz, ispan, vyetnam yoki yapon tillarida so\'zlar bilan yozing, o\'nlik kasrlar bilan birga.',
        'faq' => [
            [
                'question' => 'Qancha katta sonni yozish mumkin?',
                'answer' => '30 tagacha raqam, istalgancha o\'nlik kasr bilan.',
            ],
            [
                'question' => 'O\'nlik kasrlar qanday o\'qiladi?',
                'answer' => 'Verguldan keyin raqamlar birma-bir o\'qiladi, masalan, 3.14 uchun "uch nuqta bir to\'rt".',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'too_large' => 'Sonlarda ko\'pi bilan :digits ta raqam bo\'lishi mumkin',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML tekshirgich',
        'title' => 'TOML tekshirgich onlayn - TOML sintaksisini tekshiring',
        'description' => 'Cargo.toml yoki pyproject.toml kabi TOML fayllarini sintaksis xatolari uchun aniq qator va ustun ko\'rsatkichi bilan tekshiring.',
        'faq' => [
            [
                'question' => 'Qaysi TOML versiyasi qo\'llab-quvvatlanadi?',
                'answer' => 'TOML 1.0, Cargo, Poetry, uv va boshqa ko\'plab vositalar tomonidan ishlatiladigan joriy versiya.',
            ],
            [
                'question' => 'Faylim yuklanadimi?',
                'answer' => 'Yo\'q. Fayl brauzeringizda tahlil qilinadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz TOML',
            'location' => 'qator :line, ustun :column',
            'valid' => 'Yaroqli TOML.',
            'summary' => ':tables ta jadval va :keys ta kalit.',
        ],
    ],

    'javascript-validator' => [
        'name' => ' JavaScript tekshirgich',
        'title' => 'JavaScript tekshirgich onlayn - JS sintaksisini tekshiring',
        'description' => 'JavaScript sintaksis xatolarini aniq qator va ustun ko\'rsatkichi bilan toping. Kodingiz faqat tahlil qilinadi, hech qachon ishga tushirilmaydi.',
        'faq' => [
            [
                'question' => 'Kodim ishga tushadimi?',
                'answer' => 'Yo\'q. U faqat acorn tahlilchisi bilan tahlil qilinadi, shuning uchun ichidagi hech narsa bajarilmaydi.',
            ],
            [
                'question' => 'U xato yoki uslubni tekshiradimi?',
                'answer' => 'Yo\'q. U faqat sintaksisni tekshiradi: qavslar, vergullar, kalit so\'zlar va boshqalar. ESLint kabi linter xatolar va uslub muammolarini topadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz JavaScript',
            'location' => 'qator :line, ustun :column',
            'valid' => 'Sintaksis xatolari topilmadi.',
            'summary' => 'U :type sifatida tahlil qilindi, yuqori darajadagi :statements ta operator bilan.',
            'module' => 'modul',
            'script' => 'skript',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier va Formatter Onlayn',
        'description' => 'Lua kodini bir xil chekinish va bo‘shliqlar bilan formatlang. Mashhur Lua formatteri bo‘lgan StyLua’dan foydalanadi.',
        'faq' => [
            [
                'question' => 'Qaysi Lua versiyalari qo‘llab-quvvatlanadi?',
                'answer' => 'Lua 5.1 dan 5.4 gacha va Luau (Roblox).',
            ],
            [
                'question' => 'Kodim yuklanadimi?',
                'answer' => 'Yo‘q. StyLua brauzeringizda WebAssembly sifatida ishlaydi, shuning uchun kod qurilmangizda qoladi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua’ni formatlab bo‘lmadi',
            'location' => 'qator :line, ustun :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON’dan JSONL’ga konverter',
        'title' => 'JSON’dan JSONL (JSON Lines) konverteri Onlayn',
        'description' => 'JSON massivini har bir qatorda bitta obyekt bo‘lgan JSON Lines formatiga aylantiring yoki JSONL’ni yana JSON massiviga qaytaring.',
        'faq' => [
            [
                'question' => 'JSONL nima?',
                'answer' => 'JSON Lines — har bir qatorda bitta JSON qiymati bo‘ladigan matn formati. U loglar, ma’lumotlar eksporti va mashinali o‘qitish datasetlarida ishlatiladi, chunki uni qator-qator o‘qish mumkin.',
            ],
            [
                'question' => 'JSON massiv bo‘lmasa-chi?',
                'answer' => 'Bitta obyekt bitta qatorga aylanadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz JSON',
            'location' => 'qator :line, ustun :column',
            'invalid_line' => 'Yaroqsiz JSON: :line-qatorda',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML’dan JSON’ga konverter',
        'title' => 'TOML’dan JSON’ga konverteri Onlayn',
        'description' => 'TOML konfiguratsiya fayllarini JSON’ga aylantiring. Jadvallar, jadvallar massivi va sanalar qo‘llab-quvvatlanadi.',
        'faq' => [
            [
                'question' => 'TOML sanalari qanday aylantiriladi?',
                'answer' => 'Sanalar va vaqtlar ISO 8601 satrlariga aylanadi, chunki JSON’da sana turi yo‘q.',
            ],
            [
                'question' => 'Faylim yuklanadimi?',
                'answer' => 'Yo‘q. Konvertatsiya brauzeringizda amalga oshiriladi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz TOML',
            'location' => 'qator :line, ustun :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON’dan TOML’ga konverter',
        'title' => 'JSON’dan TOML’ga konverteri Onlayn',
        'description' => 'Konfiguratsiya fayllari uchun JSON’ni TOML’ga aylantiring. Ichki obyektlar jadvallarga aylanadi.',
        'faq' => [
            [
                'question' => 'null qiymatlar bilan nima bo‘ladi?',
                'answer' => 'TOML’da null yo‘q, shuning uchun null qiymatli kalitlar chiqarib tashlanadi.',
            ],
            [
                'question' => 'Nega JSON obyekt bo‘lishi kerak?',
                'answer' => 'TOML hujjati doim kalitlar jadvalidan iborat, shuning uchun JSON’ning yuqori darajasi massiv yoki yagona qiymat emas, balki obyekt bo‘lishi kerak.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yaroqsiz JSON',
            'location' => 'qator :line, ustun :column',
            'needs_object' => 'Yuqori daraja JSON obyekt bo‘lishi kerak, masalan {"name": "app"}.',
            'cannot_convert' => 'TOML’ga aylantirib bo‘lmadi',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'JSON’dan HTML’ga konverter',
        'title' => 'React uchun HTML dan JSX konvertori',
        'description' => 'React uchun HTML ni JSX ga aylantiring: className, htmlFor, style obyektlari, camelCase atributlar va o‘z-o‘zidan yopiladigan teglar.',
        'faq' => [
            [
                'question' => 'Nima o‘zgaradi?',
                'answer' => 'class className ga, for htmlFor ga aylanadi, inline uslublar obyektga aylanadi, tabindex kabi atributlar camelCase ko‘rinishiga o‘tadi, bo‘sh teglar o‘z-o‘zidan yopiladi va izohlar JSX izohlariga aylanadi.',
            ],
            [
                'question' => 'HTML ishga tushadimi?',
                'answer' => 'Yo‘q. U faol bo‘lmagan shablonda tahlil qilinadi, shuning uchun skriptlar va hodisa ishlovchilari hech qachon ishlamaydi.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown jadval generatori',
        'title' => 'Excel yoki CSV dan Markdown jadval generatori',
        'description' => 'Excel, Google Sheets yoki CSV dan katakchalarni joylashtiring va tekis tekislangan Markdown jadvalini oling.',
        'faq' => [
            [
                'question' => 'Jadval qayerda ishlaydi?',
                'answer' => 'GitHub, GitLab, Notion, Obsidian va GitHub uslubidagi Markdown jadvallarini qo‘llaydigan barcha joylarda.',
            ],
            [
                'question' => 'Katakchalarimdagi | belgisi-chi?',
                'answer' => 'U jadvalni buzmasligi uchun \\| ko‘rinishida escape qilinadi.',
            ],
        ],
        'labels' => [
            'empty' => 'Qatorlar topilmadi',
            'column' => 'Ustun :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX jadval generatori',
        'title' => 'Excel yoki CSV dan LaTeX jadval generatori',
        'description' => 'Elektron jadval yoki CSV dan katakchalarni joylashtiring va maxsus belgilar escape qilingan LaTeX tabular oling.',
        'faq' => [
            [
                'question' => 'Maxsus belgilar qayta ishlanadimi?',
                'answer' => 'Ha. Jadval kompilyatsiya bo‘lishi uchun &, %, $, # va _ kabi belgilar escape qilinadi.',
            ],
            [
                'question' => 'Chegaralarni olib tashlash mumkinmi?',
                'answer' => 'Ha. Toza jadval uchun Borders ni o‘chiring, sarlavha ostida bitta chiziq qoladi.',
            ],
        ],
        'labels' => [
            'empty' => 'Qatorlar topilmadi',
            'caption' => 'Jadval sarlavhasi',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Dyuymdan pikselga konvertori',
        'title' => 'Dyuymdan pikselga (va pikseldan dyuymga) konvertori',
        'description' => 'Istalgan DPI da dyuymni pikselga va orqaga aylantiring, ekranlar, chop etish va rasm o‘lchamlari uchun.',
        'faq' => [
            [
                'question' => 'Qaysi DPI ishlatish kerak?',
                'answer' => 'CSS va ko‘pchilik ekranlar uchun 96, eski Mac va ba’zi dizayn vositalari uchun 72, chop etish uchun esa 300.',
            ],
            [
                'question' => 'Ko‘p qiymatlarni konvertatsiya qilsam bo‘ladimi?',
                'answer' => 'Ha. Har qatorga bitta qiymat kiriting.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI 0 dan katta bo‘lishi kerak',
            'invalid' => 'Son emas: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Rim raqamlari konvertori',
        'title' => 'Rim raqamlari konvertori va tatuirovkalar uchun sana konvertori',
        'description' => 'Sonlarni Rim raqamlariga va orqaga aylantiring, shuningdek tatuirovka va gravyuralar uchun sanalarni Rim raqamlariga o‘giring.',
        'faq' => [
            [
                'question' => 'Sanani Rim raqamlarida qanday yozaman?',
                'answer' => 'Nuqta, slesh yoki chiziqcha bilan kiriting, masalan 12.25.2020. Har bir qism aylantiriladi va ajratgichlar saqlanadi: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Eng katta son qaysi?',
                'answer' => '3999 (MMMCMXCIX), standart Rim raqamlaridagi eng katta son.',
            ],
        ],
        'labels' => [
            'range' => ':value diapazondan tashqarida. Rim raqamlari 1 dan 3999 gacha bo‘ladi.',
            'invalid' => 'Son yoki Rim raqami emas: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Ijro tezligi kalkulyatori',
        'title' => 'Videolar va podkastlar uchun ijro tezligi kalkulyatori',
        'description' => 'Video, kurs yoki podkast 1,25×, 1,5×, 2× yoki boshqa istalgan tezlikda qancha vaqt davom etishini bilib oling.',
        'faq' => [
            [
                'question' => 'Qanday vaqt formatlarini kiritish mumkin?',
                'answer' => '1:23:45, 23:45, soniyalardagi son yoki 1h 20m 30s.',
            ],
            [
                'question' => 'Pleylistni jamlash mumkinmi?',
                'answer' => 'Har bir qatorga bittadan davomiylik kiriting, shunda har biri yangi tezlikda ko‘rinadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Davomiylik emas: :value',
            'saves' => 'tejaydi :time',
            'adds' => 'qo‘shadi :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON ko‘p qatorli satr',
        'title' => 'JSON ko‘p qatorli satr konvertori - matnni JSON uchun escape qilish',
        'description' => 'Ko‘p qatorli matnni \\n va escape qilingan qo‘shtirnoqli JSON satriga aylantiring yoki JSON satrini qaytadan matnga o‘giring.',
        'faq' => [
            [
                'question' => 'Nega JSON satrlari bir necha qatorga yoyilmaydi?',
                'answer' => 'JSON satrlarida qatorni oddiy uzilish bilan yozishga ruxsat berilmaydi. Ular \\n shaklida, qo‘shtirnoqlar esa \\" shaklida yozilishi kerak.',
            ],
            [
                'question' => 'Qaytadan konvertatsiya qilsa bo‘ladimi?',
                'answer' => 'Ha. JSON satrini oddiy matnga qaytarish uchun Decode ni tanlang yoki Swap tugmasini bosing.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu yaroqli JSON satri emas',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Ko‘p qatordan bir qatorga',
        'title' => 'Ko‘p qatordan bir qatorga konvertor - qatorlarni onlayn birlashtirish',
        'description' => 'Bir nechta qatorni bitta qatorga bo‘shliq, vergul yoki istalgan ajratgich bilan birlashtiring.',
        'faq' => [
            [
                'question' => 'Vergul bilan ajratilgan ro‘yxat tuzsa bo‘ladimi?',
                'answer' => 'Ha. Ajratgich sifatida Comma yoki Comma + space ni tanlang.',
            ],
            [
                'question' => 'Trim lines nima qiladi?',
                'answer' => 'U har bir qator boshi va oxiridagi bo‘shliqlarni olib tashlaydi hamda bo‘sh qatorlarni o‘chiradi.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kichik matn generatori',
        'title' => 'Kichik matn generatori - ᴛɪɴʏ matn, yuqori va pastki indeks',
        'description' => 'Kichik kapital, yuqori va pastki indeksli harflar bilan kichik matn yarating va uni istalgan joyga qo‘yishingiz mumkin.',
        'faq' => [
            [
                'question' => 'Nega ba’zi harflar o‘zgarmay qoladi?',
                'answer' => 'Unicode’da har bir harfning kichik variant mavjud emas, ayniqsa pastki indeksda. Bunday harflar o‘z holicha qoldiriladi.',
            ],
            [
                'question' => 'Uni qayerda ishlatsa bo‘ladi?',
                'answer' => 'Ijtimoiy tarmoq profilida, foydalanuvchi nomlarida, chatlarda va hujjatlarda. Bu oddiy Unicode matn, shrift emas.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kichik kapital',
            'superscript' => 'Yuqori indeks',
            'subscript' => 'Pastki indeks',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Vertikal matn generatori',
        'title' => 'Vertikal matn generatori - matnni yuqoridan pastga yozish',
        'description' => 'Matnni vertikal, yuqoridan pastga yozing. Har bir qator chapdan o‘ngga yoki o‘ngdan chapga ustun bo‘lib joylashadi.',
        'faq' => [
            [
                'question' => 'Bir nechta ustun qanday yasaladi?',
                'answer' => 'Har bir ustunni alohida kiritish qatoriga yozing.',
            ],
            [
                'question' => 'Yapon va xitoy tillari bilan ishlaydimi?',
                'answer' => 'Ha. An\'anaviy vertikal joylashuv uchun "Right to left" ni tanlang.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch matn generatori',
        'title' => 'Glitch matn generatori - Zalgo uslubidagi qo\'rqinchli matn',
        'description' => 'Matnni birlashtirilgan Unicode belgilari yordamida qo\'rqinchli glitch (Zalgo) matnga aylantiring. Uni istalgan joyga nusxalab qo\'yishingiz mumkin.',
        'faq' => [
            [
                'question' => 'Glitch matni qanday ishlaydi?',
                'answer' => 'Har bir harfning ustiga, ichiga va ostiga Unicode birlashtiruvchi belgilari qo\'shiladi. Ular bir-birining ustiga yig\'iladi va yonidagi qatorlarga tarqaladi.',
            ],
            [
                'question' => 'U hamma joyda ko\'rinadimi?',
                'answer' => 'Ko\'pchilik ilovalarda ko\'rinadi, ammo ayrim saytlar birlashtiruvchi belgilarni cheklaydi yoki olib tashlaydi. Eng yaxshi natija uchun "Low intensity" ni tanlang.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'O\'qish qulayligi bahosi',
        'title' => 'Flesch-Kincaid sinf darajasi va o\'qish qulaylik kalkulyatori',
        'description' => 'Ingliz tilidagi matnning Flesch Reading Ease bahosi va Flesch-Kincaid sinf darajasini oling.',
        'faq' => [
            [
                'question' => 'Yaxshi ball qaysi?',
                'answer' => 'Oddiy o\'quvchilar uchun Reading Ease 60 yoki undan yuqori, yoki sinf darajasi 8 yoki undan past bo\'lishi maqsad qilib olinadi.',
            ],
            [
                'question' => 'Boshqa tillarda ishlaydimi?',
                'answer' => 'Formulalar ingliz tili uchun yaratilgan. Boshqa tillar uchun natijalar ishonchli emas.',
            ],
        ],
        'labels' => [
            'no_words' => 'Ingliz tilida matn kiriting',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid sinf darajasi',
            'sentences' => 'Gaplar',
            'words' => 'So\'zlar',
            'syllables' => 'Bo\'g\'inlar',
            'words_per_sentence' => 'Gapdagi so\'zlar',
            'syllables_per_word' => 'So\'zdagi bo\'g\'inlar',
            'very_easy' => 'Juda oson',
            'easy' => 'Oson',
            'fairly_easy' => 'Ancha oson',
            'standard' => 'Oddiy ingliz tili',
            'fairly_difficult' => 'Ancha qiyin',
            'difficult' => 'Qiyin',
            'very_difficult' => 'Juda qiyin',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Tasodifiy rang generatori',
        'title' => 'Tasodifiy rang generatori - HEX, RGB va HSL',
        'description' => 'Istalgan rangdan yoki faqat pastel, yorqin yoki to\'q ohanglarda HEX, RGB yoki HSL ko\'rinishida tasodifiy ranglar yarating.',
        'faq' => [
            [
                'question' => 'Ranglar qanday tanlanadi?',
                'answer' => 'Rang tusi, to\'yinganlik va yorqinlik siz tanlagan ohang diapazonida tasodifiy tanlanadi.',
            ],
            [
                'question' => 'Bitta rangni nusxalsa bo\'ladimi?',
                'answer' => 'Ha. Qiymatini nusxalash uchun namunaga bosing.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Eslab qolish oson bo\'lgan parol generatori',
        'title' => 'Eslab qolish oson bo\'lgan parol generatori - Tasodifiy parol iboralari',
        'description' => 'Eslab qolish va yozish oson bo\'lgan tasodifiy so\'zlardan kuchli parollar yarating.',
        'faq' => [
            [
                'question' => 'Bu parollar xavfsizmi?',
                'answer' => 'Ha, yetarlicha uzun bo\'lsa. Har bir so\'z taxminan 8,8 bit tasodifiylik qo\'shadi; raqam bilan birga 5 ta so\'z taxminan 51 bit beradi. Muhim hisoblar uchun 6 yoki undan ko\'p so\'z ishlating.',
            ],
            [
                'question' => 'Parollar biror joyga yuboriladimi?',
                'answer' => 'Yo\'q. Ular brauzeringizdagi xavfsiz tasodifiy sonlar generatori yordamida brauzeringizning o\'zida yaratiladi.',
            ],
        ],
        'labels' => [
            'strength' => 'Har bir parolda taxminan :bits bit tasodifiylik bor.',
        ],
    ],

    'username-generator' => [
        'name' => 'Foydalanuvchi nomi generatori',
        'title' => 'O\'yinlar va Twitch uchun tasodifiy foydalanuvchi nomi generatori',
        'description' => 'O\'yinlar, Twitch, ijtimoiy tarmoqlar yoki test hisoblari uchun noyob foydalanuvchi nomlarini yarating.',
        'faq' => [
            [
                'question' => 'Nomlar qanday yaratiladi?',
                'answer' => 'Tasodifiy sifat va ot birlashtiriladi, nomlarni yanada noyob qilish uchun ixtiyoriy raqam qo\'shiladi.',
            ],
            [
                'question' => 'Bu nomlar bo\'sh bo\'lsadimi?',
                'answer' => 'Ular tasodifiy yaratiladi, shuning uchun foydalanmoqchi bo\'lgan saytda tekshirib ko\'ring.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Ha yoki yo\'q generatori',
        'title' => 'Ha yoki yo\'q generatori - Tasodifiy qaror qabul qiluvchi',
        'description' => 'Qaror qila olmayapsizmi? "Balki" variant sifatida bilan tasodifiy ha yoki yo\'q javobini oling.',
        'faq' => [
            [
                'question' => 'Javob haqiqatan ham tasodifiymi?',
                'answer' => 'Ha. Har bir javob teng ehtimollik bilan, brauzeringizdagi xavfsiz tasodifiy sonlar generatori yordamida tanlanadi.',
            ],
            [
                'question' => 'Balki deb ayta oladimi?',
                'answer' => 'Ha. "Balki"ni qo\'shishni yoqing.',
            ],
        ],
        'labels' => [
            'yes' => 'Ha',
            'no' => 'Yo\'q',
            'maybe' => 'Balki',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Haqiqat yoki jazo generatori',
        'title' => 'Haqiqat yoki jazo generatori - Tasodifiy savollar va topshiriqlar',
        'description' => 'Ziyofatlar va o\'yin kechalari uchun tasodifiy haqiqat savollari va topshiriqlarini oling. Oila uchun mos.',
        'faq' => [
            [
                'question' => 'Savollar oila uchun mosmi?',
                'answer' => 'Ha. Barcha savollar va topshiriqlar do\'stlar va oila uchun mos.',
            ],
            [
                'question' => 'Savollar qaysi tilda?',
                'answer' => 'Savollar va topshiriqlar ingliz tilida.',
            ],
        ],
        'labels' => [
            'truth' => 'Haqiqat',
            'dare' => 'Jazo',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Tasodifiy tilbuzar',
        'title' => 'Tasodifiy tilbuzar generatori',
        'description' => 'Nutqni mashq qilish yoki do\'stlarni sinab ko\'rish uchun tasodifiy klassik ingliz tilbuzarini oling.',
        'faq' => [
            [
                'question' => 'Ulardan qanday foydalanish kerak?',
                'answer' => 'Har birini uch marta ayting, har safar tezroq. Ular nutq mashqlari va chiqishdan oldin isinish uchun juda yaxshi.',
            ],
            [
                'question' => 'Ular qaysi tilda?',
                'answer' => 'Bular klassik ingliz tilidagi tez aytiladigan jumlalar (tongue twister)dir.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Tasodifiy maqollar generatori',
        'title' => 'Tasodifiy maqollar generatori - Ingliz maqollari',
        'description' => 'Ilhom, saboq yoki yozish mavzulari uchun tasodifiy an\'anaviy ingliz maqolini oling.',
        'faq' => [
            [
                'question' => 'Maqollar qayerdan olingan?',
                'answer' => 'Bular keng tanilgan an\'anaviy ingliz hikmatli so\'zlaridir.',
            ],
            [
                'question' => 'Yana bittasini olsam bo\'ladimi?',
                'answer' => 'Ha. Yangi maqol olish uchun Generate tugmasini bosing.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Tasodifiy viktorina savollari generatori',
        'title' => 'Tasodifiy savollar va javoblar bilan viktorina',
        'description' => 'Viktorinalar va o\'yin kechalari uchun javoblari bilan tasodifiy umumiy bilim savollarini oling.',
        'faq' => [
            [
                'question' => 'Qaysi mavzular qamrab olingan?',
                'answer' => 'Fan, geografiya, tabiat, inson tanasi, sonlar va boshqalar.',
            ],
            [
                'question' => 'Savollar qaysi tilda?',
                'answer' => 'Savollar ingliz tilida.',
            ],
        ],
        'labels' => [
            'question' => 'Savol',
            'answer' => 'Javob',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Tasodifiy so\'zlar generatori',
        'title' => 'Tasodifiy so\'zlar generatori - Otlar, fransuzcha va ispancha so\'zlar',
        'description' => 'Ma\'nosi bilan tasodifiy ingliz otlari, sifatlari yoki fe\'llarini, shuningdek fransuzcha va ispancha so\'zlarni oling.',
        'faq' => [
            [
                'question' => 'Tasodifiy so\'zlarni nima uchun ishlatsa bo\'ladi?',
                'answer' => 'Rasm chizish mavzulari, yozish g\'oyalari, so\'z o\'yinlari, ismlar va til mashqlari uchun.',
            ],
            [
                'question' => 'Fransuzcha va ispancha so\'zlarning tarjimasi bormi?',
                'answer' => 'Ha. Har bir so\'zning ingliz tilidagi ma\'nosi qavs ichida ko\'rsatiladi.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Tasodifiy yapon ismlari generatori',
        'title' => 'Kanji bilan tasodifiy yapon ismlari generatori',
        'description' => 'Keng tarqalgan familiya va ismlardan foydalanib, kanji yozuvidagi tasodifiy yapon ismlarini ularning romaji o\'qilishi bilan oling.',
        'faq' => [
            [
                'question' => 'Bular haqiqiy yapon ismlarimi?',
                'answer' => 'Ha. Ular keng tarqalgan yapon familiyalari va mashhur ismlarni birlashtiradi.',
            ],
            [
                'question' => 'Nega familiya birinchi turadi?',
                'answer' => 'Yapon tilida familiya birinchi keladi. Qavs ichidagi romaji ingliz tilida odatiy bo\'lgan ism-familiya tartibida yozilgan.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantaziya ismlari generatori',
        'title' => 'Fantaziya ismlari generatori - Mitti, sehrgar, vampir va D&D ismlari',
        'description' => 'Fantaziya qahramonlari uchun ismlar yarating: elflar, mittilar, sehrgarlar, vampirlar, dragonborn, tieflinglar, xudolar va boshqalar.',
        'faq' => [
            [
                'question' => 'Ismlar noyobmi?',
                'answer' => 'Ular bo\'g\'inlar va unvonlardan tuziladi, shuning uchun juda ko\'p yangi kombinatsiyalar hosil bo\'ladi.',
            ],
            [
                'question' => 'Ismlarni o\'yinimda yoki kitobimda ishlatsam bo\'ladimi?',
                'answer' => 'Ha. Ismlar avtomatik yaratiladi, shuning uchun ularni xohlaganingizcha ishlating.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Joy nomlari generatori',
        'title' => 'Fantaziya shahar, qirollik va maktab nomlari generatori',
        'description' => 'Hikoyalar uchun shaharlar, qirolliklar, diqqatga sazovor joylar, sehrli maktablar va boshqa maktablar nomlarini hamda hikoya sahnasi g\'oyalarini yarating.',
        'faq' => [
            [
                'question' => 'Hikoya sahnasi nima?',
                'answer' => 'Hikoya qayerda sodir bo\'lishi haqida bir qatorli g\'oya, masalan, yuz yildan beri yomg\'ir yog\'magan uchuvchi shahar.',
            ],
            [
                'question' => 'Yaratilgan nomlarni o\'yinim yoki kitobimda ishlatsam bo\'ladimi?',
                'answer' => 'Ha. Ular avtomatik yaratiladi, shuning uchun ularni istalgancha ishlatishingiz mumkin.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Kitob sarlavhasi generatori',
        'title' => 'Kitob sarlavhasi generatori - Fantastika, Detektiv, Romantika va Ilmiy fantastika',
        'description' => 'Fantastika, detektiv, romantika, ilmiy fantastika va triller hikoyalari uchun kitob sarlavhasi g\'oyalarini oling.',
        'faq' => [
            [
                'question' => 'Bu sarlavhalar haqiqiy kitoblarniki bo\'ladimi?',
                'answer' => 'Yo\'q. Ular shablonlar asosida tuziladi, ammo qisqa sarlavha tasodifan mavjud kitob nomiga to\'g\'ri kelib qolishi mumkin.',
            ],
            [
                'question' => 'Janrni tanlasam bo\'ladimi?',
                'answer' => 'Ha, yoki aralash variant uchun "Istalgan"ni tanlang.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween kostyumi generatori',
        'title' => 'Tasodifiy Halloween kostyumi g\'oyalari generatori',
        'description' => 'Bitta odam yoki butun guruh uchun tasodifiy Halloween kostyumi g\'oyalarini oling.',
        'faq' => [
            [
                'question' => 'Qanday turdagi g\'oyalar beriladi?',
                'answer' => 'Original o\'zgarish va klassik qahramon, masalan, disko vampir yoki uyquchan mumiyo.',
            ],
            [
                'question' => 'Guruh kostyumlari bormi?',
                'answer' => 'Ha. Do\'stlar va oilalar uchun g\'oyalar olish uchun "Guruh kostyumi"ni yoqing.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Tasodifiy sport generatori',
        'title' => 'Tasodifiy sport generatori',
        'description' => 'O\'yinlar, jismoniy tarbiya darslari, rasm chizish mavzulari yoki yangi narsani sinab ko\'rish uchun tasodifiy sport turlarini tanlang.',
        'faq' => [
            [
                'question' => 'Nechta sport turi bor?',
                'answer' => '60 dan ortiq, kamonchilikdan yogagacha.',
            ],
            [
                'question' => 'Takrorlamasdan tanlay oladimi?',
                'answer' => 'Ha. Har bir ro\'yxatda sport turi takrorlanmaydi.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Uzunlik konvertori',
        'title' => 'Uzunlik konvertori: metr, fut, dyuym, mil va boshqalar',
        'description' => 'Metrik va imperial uzunlik birliklari o\'rtasida o\'zgartiring: millimetr, santimetr, metr, kilometr, dyuym, fut, yard, mil va dengiz mili.',
        'faq' => [
            [
                'question' => 'Bir dyuymda nechta santimetr bor?',
                'answer' => 'Aniq 2,54. Dyuym 1959 yildan beri 25,4 mm deb belgilangan.',
            ],
            [
                'question' => 'Bir ro\'yxatda birliklarni aralashtirsam bo\'ladimi?',
                'answer' => 'Ha. Sondan keyin birlik qo\'shing, masalan, 6 ft yoki 12 in, va o\'sha qator ko\'rsatilgan birlikdan konvertatsiya qilinadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma\'lum birlik: :value',
            'unknown_unit' => 'Qaysi birlikdan va qaysi birlikka o\'zgartirishni tanlang',
        ],
    ],

    'weight-converter' => [
        'name' => 'Og\'irlik konvertori',
        'title' => 'Og\'irlik konvertori: kilogramm, funt, unsiya, stoun va boshqalar',
        'description' => 'Og\'irlik va massani grammlar, kilogrammlar, tonnalar, unsiyalar, funtlar, stounlar, AQSh va Buyuk Britaniya tonnalari hamda karatlar o\'rtasida o\'zgartiring.',
        'faq' => [
            [
                'question' => 'Bir kilogrammda nechta funt bor?',
                'answer' => 'Taxminan 2.2046. Bir funt aniq 0.45359237 kg.',
            ],
            [
                'question' => 'AQSh tonnasi va Britaniya tonnasi o\'rtasida qanday farq bor?',
                'answer' => 'AQSh (qisqa) tonna 2,000 lb, taxminan 907 kg. Britaniya (uzun) tonna 2,240 lb, taxminan 1,016 kg. Metrik tonna 1,000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma\'lum birlik: :value',
            'unknown_unit' => 'Qaysi birlikdan va qaysi birlikka aylantirishni tanlang',
        ],
    ],

    'volume-converter' => [
        'name' => 'Hajm konvertori',
        'title' => 'Hajm konvertori: litr, galon, chashka, suyuq unsiya va boshqalar',
        'description' => 'Suyuq va oshxona hajmlarini millilitr, litr, kubometr, choy qoshiq, osh qoshiq, chashka, pinta, kvarta hamda AQSh yoki Britaniya galonlari orasida aylantiring.',
        'faq' => [
            [
                'question' => 'AQSh va Britaniya galonlari bir xilmi?',
                'answer' => 'Yo\'q. AQSh galoni taxminan 3.785 L, Britaniya (imperial) galoni taxminan 4.546 L. Pinta va suyuq unsiyalar ham farq qiladi, shuning uchun to\'g\'risini tanlang.',
            ],
            [
                'question' => 'Qaysi chashka ishlatiladi?',
                'answer' => 'AQSh an\'anaviy chashkasi, AQSh galonining 1/16 qismi, taxminan 236.6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma\'lum birlik: :value',
            'unknown_unit' => 'Qaysi birlikdan va qaysi birlikka aylantirishni tanlang',
        ],
    ],

    'area-converter' => [
        'name' => 'Maydon konvertori',
        'title' => 'Maydon konvertori: kvadrat metr, kvadrat fut, akr, gektar va boshqalar',
        'description' => 'Maydonni kvadrat millimetr, santimetr, metr va kilometr, gektar, kvadrat dyuym, fut, yard va mil, hamda akr o\'rtasida aylantiring.',
        'faq' => [
            [
                'question' => 'Bir kvadrat metrda necha kvadrat fut bor?',
                'answer' => 'Taxminan 10.764.',
            ],
            [
                'question' => 'Bir akr qanchalik katta?',
                'answer' => '43,560 kvadrat fut, taxminan 4,047 m² yoki 0.405 gektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma\'lum birlik: :value',
            'unknown_unit' => 'Qaysi birlikdan va qaysi birlikka aylantirishni tanlang',
        ],
    ],

    'time-converter' => [
        'name' => 'Vaqt konvertori',
        'title' => 'Vaqt birligi konvertori: soniya, daqiqa, soat, kun, yil va boshqalar',
        'description' => 'Davomiylikni nanosekund, millisekund, soniya, daqiqa, soat, kun, hafta, oy, yil, o\'n yillik va asrlar orasida aylantiring.',
        'faq' => [
            [
                'question' => 'Bu yerda oy yoki yil qancha davom etadi?',
                'answer' => 'Gregorian yilining o\'rtacha uzunligi 365.2425 kun, oy esa uning o\'n ikkidan bir qismi, taxminan 30.44 kun. Aniq kalendar oraliqlari uchun kunlardan foydalaning.',
            ],
            [
                'question' => 'Vaqt tamg\'asini sanaga aylantirish mumkinmi?',
                'answer' => 'Buning uchun Unix Timestamp konvertoridan foydalaning. Bu vosita vaqt oraliqlarini aylantiradi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma\'lum birlik: :value',
            'unknown_unit' => 'Qaysi birlikdan va qaysi birlikka aylantirishni tanlang',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Harorat konvertori',
        'title' => 'Harorat konvertori: Selsiy, Farengeyt, Kelvin va Rankin',
        'description' => 'Haroratlarni Selsiy, Farengeyt, Kelvin va Rankin orasida aylantiring.',
        'faq' => [
            [
                'question' => 'Selsiydan Farengeytga o\'tish formulasi qanday?',
                'answer' => '°F = °C × 9/5 + 32. Masalan, 20 °C = 68 °F.',
            ],
            [
                'question' => 'Manfiy haroratlarni ham o‘zgartirish mumkinmi?',
                'answer' => 'Ha. Minus belgisini kiriting, masalan, -40. -40 da Selsiy va Farengeyt shkalalari bir xil qiymatda uchrashadi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma’lum birlik: :value',
            'unknown_unit' => 'O‘zgartirish uchun birlikni tanlang',
        ],
    ],

    'speed-converter' => [
        'name' => 'Tezlik konvertori',
        'title' => 'Tezlik konvertori: km/soat, mil/soat, m/s, uzel va Mach',
        'description' => 'Tezlikni metr/sekund, kilometr/soat, mil/soat, uzel, fut/sekund va Mach birliklari o‘rtasida o‘zgartiring.',
        'faq' => [
            [
                'question' => 'km/soatni mil/soatga qanday o‘zgartiraman?',
                'answer' => '1,609344 ga bo‘ling. Masalan, 100 km/soat taxminan 62,14 mil/soatga teng.',
            ],
            [
                'question' => 'Bu yerda Mach 1 qanday tezlik?',
                'answer' => '343 m/s — 20 °C dagi quruq havodagi tovush tezligi. Haqiqiy qiymat harorat va balandlikka qarab o‘zgaradi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma’lum birlik: :value',
            'unknown_unit' => 'O‘zgartirish uchun birlikni tanlang',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Ma’lumot hajmi konvertori',
        'title' => 'Ma’lumot hajmi konvertori: bayt, KB, MB, GB, TB va GiB',
        'description' => 'Fayl va disk hajmlarini bit, bayt, kilobayt, megabayt, gigabayt va terabayt hamda ularning ikkilik shakllari KiB, MiB, GiB va TiB o‘rtasida o‘zgartiring.',
        'faq' => [
            [
                'question' => 'Nega 1 TB li disk taxminan 931 GB ko‘rsatadi?',
                'answer' => 'Disk ishlab chiqaruvchilari o‘nlik birliklardan foydalanadi (1 TB = 10¹² bayt), ko‘p tizimlar esa ikkilik birliklarni ko‘rsatadi (1 TiB = 2⁴⁰ bayt). 1 TB taxminan 0,909 TiB ga teng bo‘lib, "931 GB" deb ko‘rsatiladi.',
            ],
            [
                'question' => 'Kichik b va katta B o‘rtasida qanday farq bor?',
                'answer' => 'Kichik b harfi bitni, katta B harfi esa 8 bitdan iborat baytni bildiradi. Tarmoq tezliklari odatda bitlarda ko‘rsatiladi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Raqam emas: :value',
            'invalid_unit' => 'Noma’lum birlik: :value',
            'unknown_unit' => 'O‘zgartirish uchun birlikni tanlang',
        ],
    ],

    'currency-converter' => [
        'name' => 'Valyuta konvertori',
        'title' => 'Valyuta konvertori: USD, EUR, GBP, JPY, VND va 60 valyuta',
        'description' => 'AQSH dollari, yevro, funt, iyena va Vyetnam dongi kabi dunyoning 60 ta valyutasi orasida pulni har kuni yangilanadigan kurslar bilan almashtiring.',
        'faq' => [
            [
                'question' => 'Valyuta kurslari qanchalik tez-tez yangilanadi?',
                'answer' => 'Kuniga bir marta. Bular sotib olish va sotish narxi o‘rtasidagi o‘rtacha bozor kurslari, shuning uchun bankingiz yoki kartangiz biroz boshqacha kurs qo‘llashi mumkin.',
            ],
            [
                'question' => 'Hisobni ulashsam bo‘ladimi?',
                'answer' => 'Ha. Sahifa manzili summa va valyutalarni saqlaydi, shuning uchun uni xatcho‘pga qo‘shishingiz yoki havolani yuborishingiz mumkin.',
            ],
        ],
        'labels' => [
            'amount' => 'Summa',
            'rate_updated' => 'O‘rtacha bozor kursi · yangilangan :date',
            'common_amounts' => 'Ko‘p ishlatiladigan summalar',
            'other_currencies' => 'Boshqa valyutalarda',
            'invalid' => 'Summa emas: :value',
            'rates_unavailable' => 'Valyuta kurslarini yuklab bo‘lmadi. Ulanishni tekshirib, qayta urinib ko‘ring.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy komissiya kalkulyatori',
        'title' => 'Etsy komissiya kalkulyatori - Etsy komissiyalari, foyda va zararsizlik narxi',
        'description' => 'Etsy\'dagi e\'lon, tranzaksiya, to\'lovni qayta ishlash va Offsite Ads komissiyalarini hisoblang hamda har bir sotuvdan olinadigan foyda va marjani ko\'ring.',
        'faq' => [
            [
                'question' => 'Etsy har bir sotuv uchun qanday komissiyalar oladi?',
                'answer' => 'E\'lon uchun $0,20 komissiya, mahsulot narxi va yetkazib berish haqidan 6,5% tranzaksiya komissiyasi hamda to\'lovni qayta ishlash komissiyasi, u AQShda 3% + $0,25. Reklama sotuv keltirganda Offsite Ads yana 12% yoki 15% qo\'shadi.',
            ],
            [
                'question' => 'Xarajatlarim sifatida nimani kiritishim kerak?',
                'answer' => 'Mahsulot sizga qancha tushsa, hammasini: materiallar, qadoqlash va o\'zingiz to\'laydigan pochta xarajatlarini. Yetkazib berish yoki xarajatlar to\'g\'ri kelmasa, ularni 0 qoldiring.',
            ],
            [
                'question' => 'Zararsizlik narxi nima?',
                'answer' => 'Sotuv barcha Etsy komissiyalari va xarajatlaringizni qoplaydigan eng past mahsulot narxi, ya\'ni foydangiz nolga teng bo\'ladi.',
            ],
            [
                'question' => 'Komissiyalar doim aniq bo\'ladimi?',
                'answer' => 'Ular Etsy e\'lon qilgan standart stavkalarga asoslanadi. Ba\'zi mamlakatlarda tartibga soluvchi operatsion yig\'im yoki valyuta konvertatsiyasi yig\'imi qo\'shiladi, sotuv solig\'i esa kiritilmagan, shuning uchun yakuniy summani Etsy to\'lov hisobingizda tekshiring.',
            ],
        ],
        'fields' => [
            'price' => 'Mahsulot narxi',
            'shipping' => 'Olinadigan yetkazib berish haqi',
            'costs' => 'Sizning xarajatlaringiz',
        ],
        'labels' => [
            'order_total' => 'Buyurtma jami',
            'total_fees' => 'Jami komissiyalar',
            'of_order' => 'Buyurtmaning :percent qismi',
            'costs' => 'Sizning xarajatlaringiz',
            'profit' => 'Foyda',
            'margin' => 'Marja',
            'break_even' => 'Zararsizlik narxi',
            'break_even_hint' => 'Zarar qilmaydigan eng past narx',
            'listing_fee' => 'E\'lon komissiyasi',
            'transaction_fee' => 'Tranzaksiya komissiyasi',
            'processing_fee' => 'To\'lovni qayta ishlash',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify komissiya kalkulyatori',
        'title' => 'Shopify komissiya kalkulyatori - tranzaksiya komissiyalari va har bir buyurtmadan foyda',
        'description' => 'Basic, Grow va Advanced tariflarida Shopify Payments karta komissiyalari hamda uchinchi tomon tranzaksiya komissiyalarini hisoblang va har bir buyurtmadan foydangizni ko\'ring.',
        'faq' => [
            [
                'question' => 'Shopify har bir sotuvdan qancha oladi?',
                'answer' => 'AQShda Shopify Payments bilan onlayn karta to\'lovlari Basic\'da 2,9% + $0,30, Grow\'da 2,7% + $0,30 va Advanced\'da 2,5% + $0,30 turadi.',
            ],
            [
                'question' => 'Uchinchi tomon tranzaksiya komissiyasi nima?',
                'answer' => 'Agar PayPal kabi boshqa to\'lov provayderidan foydalansangiz, Shopify provayderning o\'z komissiyasidan tashqari Basic\'da 2%, Grow\'da 1% va Advanced\'da 0,6% oladi.',
            ],
            [
                'question' => 'Oylik tarif narxi kiritilganmi?',
                'answer' => 'Yo\'q. Kalkulyator har bir buyurtmadagi komissiyalarni ko\'rsatadi. Tarifning har bir buyurtmaga tushadigan narxini bilish uchun oylik tarif narxini buyurtmalar soniga bo\'ling.',
            ],
        ],
        'fields' => [
            'price' => 'Mahsulot narxi',
            'shipping' => 'Olinadigan yetkazib berish haqi',
            'costs' => 'Sizning xarajatlaringiz',
        ],
        'labels' => [
            'order_total' => 'Buyurtma jami',
            'total_fees' => 'Jami komissiyalar',
            'of_order' => 'Buyurtmaning :percent qismi',
            'costs' => 'Sizning xarajatlaringiz',
            'profit' => 'Foyda',
            'margin' => 'Marja',
            'break_even' => 'Zararsizlik narxi',
            'break_even_hint' => 'Zarar ko\'rmaslik uchun eng past narx',
            'card_fee' => 'Karta komissiyasi',
            'third_party_fee' => 'Uchinchi tomon komissiyasi',
            'paypal_fee' => 'PayPal komissiyasi',
            'gateway_note' => 'To\'lov provayderingizning o\'z komissiyalari kiritilmagan.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay komissiya kalkulyatori',
        'title' => 'eBay komissiya kalkulyatori - yakuniy qiymat komissiyasi va foyda',
        'description' => 'eBay yakuniy qiymat komissiyalarini, buyurtma boshiga komissiyani va Promoted Listings xarajatlarini hisoblang, foyda va zararsizlik narxini ko\'ring.',
        'faq' => [
            [
                'question' => 'eBay yakuniy qiymat komissiyasi qancha?',
                'answer' => 'AQShdagi aksariyat toifalar uchun u xaridor to\'laydigan umumiy summaning 7 500 dollargacha bo\'lgan qismidan 13,6%, undan oshgan qismidan 2,35% ni tashkil qiladi. Ba\'zi toifalarda boshqa stavkalar qo\'llanadi, shuning uchun stavkani o\'zgartirishingiz mumkin.',
            ],
            [
                'question' => 'Buyurtma boshiga komissiya nima?',
                'answer' => '10 dollar va undan kam buyurtmalar uchun 0,30 dollar, kattaroq buyurtmalar uchun 0,40 dollar.',
            ],
            [
                'question' => 'Promoted Listings qanday hisobga olinadi?',
                'answer' => 'Reklama stavkangizni kiriting. Kalkulyator uni buyurtma umumiy summasidan oladi, reklama qilingan savdo aynan shunday hisoblanadi.',
            ],
            [
                'question' => 'Sotuv solig\'i kiritilganmi?',
                'answer' => 'Yo\'q. eBay yig\'adigan sotuv solig\'idan ham yakuniy qiymat komissiyasini oladi, shuning uchun haqiqiy komissiyangiz sal yuqoriroq bo\'lishi mumkin.',
            ],
        ],
        'fields' => [
            'price' => 'Mahsulot narxi',
            'shipping' => 'Olinadigan yetkazib berish narxi',
            'costs' => 'Sizning xarajatlaringiz',
        ],
        'labels' => [
            'order_total' => 'Buyurtma jami',
            'total_fees' => 'Jami komissiyalar',
            'of_order' => 'Buyurtmaning :percent qismi',
            'costs' => 'Sizning xarajatlaringiz',
            'profit' => 'Foyda',
            'margin' => 'Marja',
            'break_even' => 'Zararsizlik narxi',
            'break_even_hint' => 'Zarar ko\'rmaslik uchun eng past narx',
            'final_value_fee' => 'Yakuniy qiymat komissiyasi',
            'per_order_fee' => 'Buyurtma boshiga komissiya',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal komissiya kalkulyatori',
        'title' => 'PayPal komissiya kalkulyatori - komissiyalar va qancha so\'rash kerak',
        'description' => 'PayPal to\'lovdan qancha ushlab qolishini yoki komissiyalardan keyin aniq summani olish uchun qancha so\'rash kerakligini ko\'ring.',
        'faq' => [
            [
                'question' => 'PayPal qancha komissiya oladi?',
                'answer' => 'AQShda PayPal Checkout to\'lovlari 3,49% + 0,49 dollar, karta to\'lovlari 2,99% + 0,49 dollar, tovar va xizmatlar uchun to\'lovlar 2,99% turadi. Xalqaro to\'lovlarga 1,5% qo\'shiladi.',
            ],
            [
                'question' => 'Aniq summani qanday qabul qilib olaman?',
                'answer' => '"So\'raladigan summa" ni tanlang va olmoqchi bo\'lgan summangizni kiriting. Kalkulyator komissiyalar chegirilgandan keyin aynan shu summani olishingiz uchun qancha so\'rash kerakligini topadi.',
            ],
            [
                'question' => 'Qaysi to\'lov turini tanlashim kerak?',
                'answer' => 'Veb-saytingizdagi PayPal tugmasi orqali to\'lovlar uchun PayPal Checkout, PayPal orqali to\'lanadigan kartalar uchun karta orqali to\'lov, PayPal hisobidan sizga yuborilgan to\'lovlar uchun esa tovarlar va xizmatlar to\'lovini tanlang.',
            ],
        ],
        'fields' => [
            'amount' => 'To\'lov summasi',
            'target' => 'Olmoqchi bo\'lgan summangiz',
        ],
        'labels' => [
            'payment' => 'To\'lov',
            'fee' => 'PayPal komissiyasi',
            'you_receive' => 'Siz olasiz',
            'request' => 'So\'raladigan summa',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Foyda marjasi kalkulyatori',
        'title' => 'Foyda marjasi kalkulyatori - marja, ustama va sotuv narxi',
        'description' => 'Tannarx va narxdan foyda, marja va ustamani hisoblang yoki maqsadli marja yoki ustama uchun sotuv narxini toping.',
        'faq' => [
            [
                'question' => 'Marja va ustama o\'rtasida qanday farq bor?',
                'answer' => 'Marja - foydaning sotuv narxidagi ulushi. Ustama - foydaning tannarxdagi ulushi. Tannarxi $40 bo\'lgan va $100 ga sotilgan mahsulotning marjasi 60%, ustamasi esa 150% bo\'ladi.',
            ],
            [
                'question' => 'Maqsadli marja uchun narxni qanday topaman?',
                'answer' => '"Marjadan narx" ni tanlang va tannarx hamda kerakli marjani kiriting. Narx = tannarx ÷ (1 − marja).',
            ],
            [
                'question' => 'Nega marja 100% bo\'lishi mumkin emas?',
                'answer' => '100% marja mahsulotning tannarxi nolga teng ekanini bildiradi, shuning uchun real tannarxdan boshlab hech qanday narx unga yetkaza olmaydi.',
            ],
        ],
        'fields' => [
            'cost' => 'Tannarx',
            'price' => 'Sotuv narxi',
            'margin' => 'Maqsadli marja',
            'markup' => 'Maqsadli ustama',
        ],
        'labels' => [
            'margin_too_high' => 'Marja 100% dan kam bo\'lishi kerak',
            'cost' => 'Tannarx',
            'price' => 'Narx',
            'profit' => 'Foyda',
            'margin' => 'Marja',
            'markup' => 'Ustama',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kredit kalkulyatori',
        'title' => 'Kredit kalkulyatori - oylik to\'lov, foiz va so\'ndirish muddati',
        'description' => 'Kreditning oylik to\'lovi, umumiy foizi va umumiy narxini hisoblang hamda qo\'shimcha to\'lovlar uni qanchalik qisqartirishini ko\'ring.',
        'faq' => [
            [
                'question' => 'Oylik to\'lov qanday hisoblanadi?',
                'answer' => 'U standart amortizatsiya formulasidan foydalanadi: to\'lov = P × r ÷ (1 − (1 + r)^−n), bunda P – kredit summasi, r – oylik stavka (yillik stavka ÷ 12), n – oylar soni.',
            ],
            [
                'question' => 'Qo\'shimcha oylik to\'lov nima beradi?',
                'answer' => 'Har bir qo\'shimcha summa to\'g\'ridan-to\'g\'ri asosiy qarzga ketadi, shuning uchun har oy kamroq foiz hisoblanadi. Kredit erta tugaydi va umumiy qiymati kamayadi.',
            ],
            [
                'question' => 'Unga komissiyalar, sug\'urta yoki soliqlar kiradimi?',
                'answer' => 'Yo\'q. U belgilangan stavkadagi asosiy qarz va foizni qamrab oladi. Kredit komissiyalari, sug\'urta yoki mol-mulk soliqlarini alohida qo\'shing.',
            ],
            [
                'question' => 'Foiz stavkasi 0% bo\'lsa-chi?',
                'answer' => 'Kredit summasi shunchaki oylar soniga bo\'linadi va hech qanday foiz hisoblanmaydi.',
            ],
        ],
        'fields' => [
            'amount' => 'Kredit summasi',
            'rate' => 'Yillik foiz stavkasi',
            'term_years' => 'Kredit muddati (yil)',
            'term_months' => 'Kredit muddati (oy)',
            'extra' => 'Qo\'shimcha oylik to\'lov',
        ],
        'labels' => [
            'term_required' => 'Kredit muddatini kamida 1 oy kiriting',
            'term_too_long' => 'Kredit muddati ko\'pi bilan 100 yil bo\'lishi mumkin',
            'monthly_payment' => 'Oylik to\'lov',
            'includes_extra' => 'Shundan :amount qo\'shimcha',
            'total_interest' => 'Umumiy foiz',
            'of_total' => 'Jami to\'lovning :percent qismi',
            'interest_saved' => 'Foiz :amount kam',
            'total_paid' => 'Jami to\'langan summa',
            'payoff_time' => 'So\'ndirish muddati',
            'payments' => ':count ta oylik to\'lov',
            'time_saved' => ':time erta',
            'principal' => 'Kredit summasi',
            'interest' => 'Foiz',
            'note' => 'Belgilangan foiz stavkasi, oylik to\'lovlar va komissiyalar yo\'qligi nazarda tutilgan.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Ipoteka kalkulyatori',
        'title' => 'Ipoteka kalkulyatori - soliq va sug\'urta bilan oylik to\'lov',
        'description' => 'Uy narxi, dastlabki badal, stavka va muddatdan kelib chiqib oylik ipoteka to\'lovingizni hisoblang, mol-mulk solig\'i, sug\'urta va HOA badallari bilan birga.',
        'faq' => [
            [
                'question' => 'Oylik to\'lovga nimalar kiradi?',
                'answer' => 'Kreditning asosiy qarzi va foizi, shuningdek yillik mol-mulk solig\'i va uy sug\'urtasining o\'n ikkidan bir qismi hamda mavjud oylik HOA badallari.',
            ],
            [
                'question' => 'Qancha dastlabki badal kerak?',
                'answer' => 'Bu kreditor va kredit turiga bog\'liq. 20% keng tarqalgan, chunki odatda xususiy ipoteka sug\'urtasi (PMI) talab etilmaydi, lekin ko\'p kreditlar kamroq badalni ham qabul qiladi.',
            ],
            [
                'question' => 'PMI kiradimi?',
                'answer' => 'Yo\'q. Dastlabki badal 20% dan kam bo\'lsa, kreditor PMI qo\'shishi mumkin. Uni kiritish uchun yillik narxini uy sug\'urtasi maydoniga qo\'shing.',
            ],
            [
                'question' => 'U o\'zgaruvchan stavkali ipotekalar uchun ishlaydimi?',
                'answer' => 'U butun muddat davomida qat\'iy foiz stavkasini nazarda tutadi. O\'zgaruvchan stavkali ipoteka uchun faqat joriy stavka bo\'yicha to\'lovni ko\'rsatadi.',
            ],
        ],
        'fields' => [
            'price' => 'Uy narxi',
            'down_payment' => 'Dastlabki badal',
            'rate' => 'Yillik foiz stavkasi',
            'term_years' => 'Kredit muddati (yil)',
            'property_tax' => 'Yillik ko\'chmas mulk solig\'i',
            'insurance' => 'Yillik uy sug\'urtasi',
            'hoa' => 'Oylik HOA to\'lovlari',
        ],
        'labels' => [
            'down_payment_too_high' => 'Dastlabki badal ko\'pi bilan 100% bo\'lishi mumkin',
            'term_required' => 'Kredit muddatini kamida 1 yil kiriting',
            'monthly_payment' => 'Oylik to\'lov',
            'principal_interest' => 'Asosiy qarz va foiz',
            'of_payment' => 'To\'lovning :percent qismi',
            'loan_amount' => 'Kredit summasi',
            'down_payment_amount' => 'Dastlabki badal: :amount',
            'total_interest' => 'Jami foiz',
            'over_term' => 'Jami :count ta oylik to\'lov bo\'yicha',
            'property_tax' => 'Ko\'chmas mulk solig\'i',
            'insurance' => 'Uy sug\'urtasi',
            'hoa' => 'HOA to\'lovlari',
            'taxes_fees' => 'Soliqlar, sug\'urta va HOA',
            'note' => 'Foiz stavkasi qat\'iy deb hisoblanadi. PMI va bitim xarajatlari kiritilmagan.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Murakkab foiz kalkulyatori',
        'title' => 'Murakkab foiz kalkulyatori - jamg\'arma va investitsiya o\'sishi',
        'description' => 'Boshlang\'ich summa va oylik badallar murakkab foiz bilan qanday o\'sishini ko\'ring: yillik, choraklik, oylik yoki kunlik hisoblash bilan.',
        'faq' => [
            [
                'question' => 'Murakkab foiz nima?',
                'answer' => 'Hisobingizdagi qoldiqqa qo\'shiladigan va keyin o\'zi ham foiz keltiradigan foiz. Vaqt o\'tishi bilan foizga foiz omonatlarga qaraganda tezroq o\'sadi.',
            ],
            [
                'question' => 'Hisoblash chastotasi nimani o\'zgartiradi?',
                'answer' => 'Foiz qanchalik tez-tez qo\'shilishini. U qancha tez-tez qo\'shilsa, bir xil stavkada shuncha ko\'p daromad olasiz: oylik hisoblanadigan 7% yiliga samarali 7,23% bo\'ladi.',
            ],
            [
                'question' => 'Badallar qachon qo\'shiladi?',
                'answer' => 'Har oyning oxirida. Keyin har bir badal qolgan oylar uchun foiz keltiradi.',
            ],
            [
                'question' => 'Soliqlar yoki inflyatsiya hisobga olinadimi?',
                'answer' => 'Yo\'q. Natija soliqlar, komissiyalar va inflyatsiyadan oldingi qoldiqdir.',
            ],
        ],
        'fields' => [
            'principal' => 'Boshlang\'ich summa',
            'contribution' => 'Oylik badal',
            'rate' => 'Yillik foiz stavkasi',
            'years' => 'Yillar',
        ],
        'labels' => [
            'years_too_long' => 'Ko\'pi bilan 100 yil kiriting',
            'final_balance' => 'Yakuniy qoldiq',
            'interest_earned' => 'Olingan foiz',
            'of_balance' => 'yakuniy balansning :percent qismi',
            'total_contributions' => 'Jami badallar',
            'effective_rate' => 'Samarali yillik foiz stavkasi',
            'effective_rate_hint' => 'Murakkab foiz hisobga olingan stavka',
            'principal' => 'Boshlang\'ich summa',
            'contributions' => 'Oylik badallar',
            'interest' => 'Foiz',
            'note' => 'Badallar har oyning oxirida qo\'shiladi. Soliqlar, to\'lovlar va inflyatsiya hisobga olinmaydi.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Jamg\'arma maqsadi kalkulyatori',
        'title' => 'Jamg\'arma maqsadi kalkulyatori - har oy qancha jamg\'arish kerak',
        'description' => 'Muddatga qadar jamg\'arma maqsadiga erishish uchun har oy qancha jamg\'arish kerakligini toping. Mavjud mablag\' va u keltiradigan foiz ham hisobga olinadi.',
        'faq' => [
            [
                'question' => 'Oylik badal qanday hisoblanadi?',
                'answer' => 'Mavjud jamg\'armangiz muddatgacha foiz bilan o\'sadi. Kalkulyator maqsadning qolgan qismini, shu badallar keltiradigan foizni ham hisobga olgan holda, qoplaydigan teng oylik badalni topadi.',
            ],
            [
                'question' => 'Agar foiz bo\'lmasa-chi?',
                'answer' => '0% kiriting. Unda oylik badal hali kerak bo\'lgan summani oylar soniga bo\'lganga teng bo\'ladi.',
            ],
            [
                'question' => 'Nega oylik badal 0 chiqdi?',
                'answer' => 'Mavjud jamg\'armangiz o\'zi keltiradigan foiz bilan maqsadga yetadi, shuning uchun badallar kerak emas.',
            ],
        ],
        'fields' => [
            'goal' => 'Jamg\'arma maqsadi',
            'current' => 'Mavjud jamg\'arma',
            'rate' => 'Yillik foiz stavkasi',
            'years' => 'Maqsadga erishish uchun yillar soni',
        ],
        'labels' => [
            'years_required' => 'Kamida 1 yil kiriting',
            'years_too_long' => 'Ko\'pi bilan 100 yil kiriting',
            'monthly_deposit' => 'Oylik badal',
            'for_months' => 'Oylar soni: :count',
            'total_deposits' => 'Jami badallar',
            'interest_earned' => 'Olingan foiz',
            'final_balance' => 'Yakuniy balans',
            'reached_without_deposits' => 'Mavjud jamg\'armangiz o\'zi maqsadga yetadi',
            'current' => 'Mavjud jamg\'arma',
            'deposits' => 'Oylik badallar',
            'interest' => 'Foiz',
            'note' => 'Foiz har oy murakkab hisoblanadi, badallar esa har oyning oxirida kiritiladi.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI kalkulyatori',
        'title' => 'ROI kalkulyatori - investitsiya daromadliligi va yillik ROI',
        'description' => 'Investitsiya qilingan summa, qaytgan summa va ushlab turish muddatidan investitsiya daromadliligini, foyda yoki zararni va yillik ROIni hisoblang.',
        'faq' => [
            [
                'question' => 'ROI qanday hisoblanadi?',
                'answer' => 'ROI = (qaytgan summa − investitsiya qilingan summa) ÷ investitsiya qilingan summa. 10 000 investitsiya 15 000 qaytarsa, ROI 50% bo\'ladi.',
            ],
            [
                'question' => 'Yillik ROI nima?',
                'answer' => 'Xuddi shu natijani beradigan yillik o\'sish sur\'ati, CAGR deb ham ataladi: (qaytgan ÷ investitsiya qilingan)^(1 ÷ yillar) − 1. U turli muddatga ushlab turilgan investitsiyalarni solishtirish imkonini beradi.',
            ],
            [
                'question' => 'ROI manfiy bo‘lishi mumkinmi?',
                'answer' => 'Ha. Agar qaytgan summa kiritilgan summadan kam bo‘lsa, ROI manfiy bo‘ladi va yo‘qotilgan ulushni ko‘rsatadi.',
            ],
        ],
        'fields' => [
            'invested' => 'Investitsiya summasi',
            'returned' => 'Qaytgan summa',
            'years' => 'Ushlab turilgan yillar',
        ],
        'labels' => [
            'invested_required' => 'Investitsiya summasini kiriting',
            'roi' => 'ROI',
            'gain' => 'Foyda',
            'annualized_roi' => 'Yillik ROI',
            'annualized_hint' => 'Ko‘rish uchun ushlab turilgan yillarni kiriting',
            'multiple' => 'Pul ko‘paytmasi',
            'returned' => 'Qaytgan summa',
            'invested' => 'Investitsiya summasi',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtual pianino',
        'title' => 'Virtual pianino - kompyuter klaviaturasi bilan onlayn pianino chalish',
        'description' => 'Brauzerda sichqoncha, sensorli ekran, kompyuter klaviaturasi yoki MIDI klaviatura bilan pianino chaling va chalgan har bir nota va akkordning nomini ko\'ring.',
        'faq' => [
            [
                'question' => 'Pianinoni kompyuterning qaysi tugmalari chaladi?',
                'answer' => 'A, S, D, F, G, H, J, K, L va ; oq klavishalarni, W, E, T, Y, U, O va P esa qora klavishalarni chaladi. Z va X oktavani pastga va yuqoriga siljitadi.',
            ],
            [
                'question' => 'Nega ba\'zi akkordlar kompyuter klaviaturamda eshitilmaydi?',
                'answer' => 'Ko\'p kompyuter klaviaturalari uch yoki undan ko\'p tugmaning ayrim birikmalarini bir vaqtda sezmaydi. Sensorli ekran yoki MIDI klaviaturada bunday cheklov yo\'q.',
            ],
            [
                'question' => 'Haqiqiy raqamli pianinoni ulash mumkinmi?',
                'answer' => 'Ha, agar u USB yoki Bluetooth MIDI\'ga ega bo\'lsa va brauzeringiz Web MIDI\'ni qo\'llab-quvvatlasa (Chrome, Edge va Firefox qo\'llab-quvvatlaydi). Brauzer qo\'llab-quvvatlamasa, ulash tugmasi yashirinadi.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianino klaviaturasi',
            'playing' => 'Siz chalyapsiz',
            'octave' => 'Kompyuter tugmalari boshlanadigan oktava',
            'octave_down' => 'Bir oktava pastga',
            'octave_up' => 'Bir oktava yuqoriga',
            'connect_midi' => 'MIDI klaviaturani ulash',
            'midi_connected' => 'Ulandi: :name',
            'midi_none' => 'MIDI klaviatura topilmadi. Uni ulang, u o\'zi ulanadi.',
            'midi_denied' => 'Brauzer MIDI\'ga ruxsatni blokladi. Sayt sozlamalarida ruxsat bering va qayta urinib ko\'ring.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Pianino akkordlarini topish',
        'title' => 'Pianino akkordlarini topish - akkordlar, notalar va inversiyalar',
        'description' => 'Istalgan akkord pianinoning qaysi klavishalaridan iborat ekanini ko\'ring. Nota, akkord turi va inversiyani tanlab, notalar, akkord belgisi va ovozini oling.',
        'faq' => [
            [
                'question' => 'Pianino klaviaturasi',
                'answer' => 'Inversiya nima?',
            ],
            [
                'question' => 'Xuddi shu akkord, ammo pastda boshqa nota turadi. Do major asosiy holatda C–E–G, birinchi inversiyada E–G–C, ikkinchi inversiyada G–C–E bo\'ladi.',
                'answer' => 'C/E dagi qiyshiq chiziq nimani anglatadi?',
            ],
            [
                'question' => 'Qiyshiq chiziqdan keyingi harf eng past notani bildiradi. C/E — pastida E bo\'lgan Do major akkordi, ya\'ni uning birinchi inversiyasi.',
                'answer' => 'Nega bir qora klavisha bir akkordda D♭, boshqasida C♯ deb ataladi?',
            ],
        ],
        'labels' => [
            'keyboard' => 'Bu bir xil klavisha. Nomi akkordga bog\'liq, chunki akkorddagi har bir nota o\'z harfidan foydalanadi. Akkord qidirgich eng kam diyez va bemol talab qiladigan asos nomini tanlaydi.',
            'inversion_missing' => 'Bu akkordda 3-inversiya yo\'q, shuning uchun 2-inversiya ko\'rsatilgan.',
            'play_chord' => 'Akkordni chalish',
            'play_notes' => 'Notalarni birma-bir chalish',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Pianino gammalarini topish',
        'title' => 'Pianino gammalarini topish - gammalar, notalar va barmoq qo\'yilishi',
        'description' => 'Pianinoda major, minor, pentatonik, blyuz va modal gammalarning klavishalari, notalari va barmoq raqamlarini ko\'ring hamda har birini tinglang.',
        'faq' => [
            [
                'question' => 'Barmoq raqamlari nimani anglatadi?',
                'answer' => 'Ikkala qo\'lda ham hisob bosh barmoqdan boshlanadi: 1 — bosh barmoq, 2 — ko\'rsatkich barmoq, 3 — o\'rta barmoq, 4 — nomsiz barmoq, 5 — jimjiloq.',
            ],
            [
                'question' => 'Faqat shu barmoq qo\'yilishi to\'g\'rimi?',
                'answer' => 'Yo\'q. Bu bir oktava yuqoriga chiqish uchun keng o\'rgatiladigan barmoq qo\'yilishi; pastga tushish uchun uni teskari tartibda chaling. Ba\'zi gammalar bo\'yicha ustozlar va kitoblar farq qiladi, uzunroq yugurishlarda esa eng yuqori notadagi barmoq o\'zgaradi.',
            ],
            [
                'question' => 'Minor gammalar o\'rtasida qanday farq bor?',
                'answer' => 'Natural minor o\'z kalit belgilaridagi notalardan foydalanadi. Garmonik minorda 7-nota ko\'tariladi. Melodik minorda 6- va 7-notalar ko\'tariladi; an\'anaga ko\'ra u yuqoriga shunday, pastga esa natural minor kabi chalinadi. Bu yerda u ikkala yo\'nalishda bir xil chalinadi.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianino klaviaturasi',
            'notes' => 'Notalar',
            'degrees' => 'Pog\'onalar',
            'finger_numbers' => '1 — bosh barmoq, 5 — jimijoq.',
            'no_fingering' => 'Barmoq qo\'yilishi mажор, natural minor va garmonik minor gammalari uchun ko\'rsatiladi.',
            'play_scale' => 'Gammani ijro etish',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Pianino notalari trenajori',
        'title' => 'Pianino notalari trenajori - nota o\'qishni mashq qiling',
        'description' => 'Pianino notalarini o\'qishni o\'rganing. Skripka yoki bas kalitidagi notani ko\'ring, uning klavishasini bosing va aniqligingiz hamda ketma-ket to\'g\'ri javoblaringizni kuzating.',
        'faq' => [
            [
                'question' => 'Hisob qanday yuritiladi?',
                'answer' => 'Faqat har bir notadagi birinchi urinishingiz hisobga olinadi. Maslahatdan foydalanish xato hisoblanadi, notani o\'tkazib yuborish esa hisobga ta\'sir qilmaydi.',
            ],
            [
                'question' => 'Oktava muhimmi?',
                'answer' => 'Ha. Nota chizig\'idagi har bir o\'rin aniq bitta klavishaga mos keladi, shuning uchun boshqa oktavadagi to\'g\'ri harf xato deb belgilanadi. Yo\'lingizni topishga yordam berish uchun klaviaturadagi har bir C belgilangan.',
            ],
            [
                'question' => 'O\'z pianinomda javob bera olamanmi?',
                'answer' => 'Ha, MIDI orqali ulangan raqamli pianino va uni qo\'llab-quvvatlaydigan brauzer, masalan Chrome, Edge yoki Firefox bilan.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianino klaviaturasi',
            'staff' => 'O\'qiladigan bitta notali nota chizig\'i',
            'prompt' => 'Bu nota qaysi klavisha?',
            'correct_answer' => 'To\'g\'ri, bu :note',
            'wrong_answer' => 'Bu :note edi. Qayta urinib ko\'ring.',
            'score' => 'Birinchi urinish',
            'accuracy' => 'Aniqlik',
            'streak' => 'Ketma-ket to\'g\'ri javoblar',
            'best_streak' => 'Eng yaxshi seriya',
            'hint' => 'Klavishani ko\'rsatish',
            'skip' => 'O\'tkazib yuborish',
            'reset' => 'Qaytadan boshlash',
            'connect_midi' => 'MIDI klaviaturani ulash',
            'midi_connected' => 'Ulandi: :name',
            'midi_none' => 'MIDI klaviatura topilmadi. Uni ulang, u o\'zi ulanadi.',
            'midi_denied' => 'Brauzer MIDI\'ga ruxsatni blokladi. Sayt sozlamalarida ruxsat bering va qayta urinib ko\'ring.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Onlayn metronom - BPM bo\'yicha bepul klik va tap temp',
        'description' => '30 dan 250 BPM gacha onlayn metronom bilan ritmni bir tekis saqlang: urg\'uli birinchi zarb, bo\'laklarga bo\'lish va tap temp mavjud.',
        'faq' => [
            [
                'question' => 'BPM nimani anglatadi?',
                'answer' => 'Daqiqadagi zarblar soni. 60 BPM da har soniyada bitta zarb, 120 BPM da ikkita zarb bo\'ladi.',
            ],
            [
                'question' => 'Qo\'shiqning tempini qanday topaman?',
                'answer' => 'Har bir zarbda Tap tugmasini bosing. Bir necha bosishdan keyin metronom o\'rtacha tempni ko\'rsatadi. Qaytadan boshlash uchun ikki soniya kuting.',
            ],
            [
                'question' => 'Qanday tempda mashq qilishim kerak?',
                'answer' => 'Sekin tuyulsa ham, xato qilmaydigan tezlikdan boshlang. Parchani ketma-ket bir necha marta toza ijro eta olsangiz, tempni 2–5 BPM ga oshiring.',
            ],
        ],
        'labels' => [
            'tempo' => 'Temp',
            'slower' => '1 BPM sekinroq',
            'faster' => '1 BPM tezroq',
            'start' => 'Boshlash',
            'stop' => 'To‘xtatish',
            'tap' => 'Temp bo‘yicha bosish',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Foiz kalkulyatori',
        'title' => 'Foiz kalkulyatori - Sondan foiz, oshish va chegirma',
        'description' => 'Sonning foizini, bir son ikkinchisining necha foizi ekanini, foizdagi o‘zgarishni yoki chegirma yoki ustama qo‘llangandan keyingi narxni hisoblang.',
        'faq' => [
            [
                'question' => 'Sonning foizini qanday hisoblayman?',
                'answer' => 'Sonni foizga ko‘paytiring va 100 ga bo‘ling. 150 ning 20% i: 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Foizga oshishni qanday hisoblayman?',
                'answer' => 'Yangi sondan eski sonni ayiring, eski songa bo‘ling va 100 ga ko‘paytiring. 80 dan 100 gacha: (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Nega 20% ga oshgandan keyin 20% ga kamaysa, boshlang‘ich songa qaytilmaydi?',
                'answer' => 'Har bir foiz turli sondan olinadi. 100 ga 20% qo‘shsak 120 bo‘ladi, 120 ning 20% i esa 24, shuning uchun natija 96 bo‘ladi.',
            ],
        ],
        'fields' => [
            'percent' => 'Foiz',
            'number' => 'Son',
            'part' => 'Qism',
            'whole' => 'Butun',
            'from_value' => 'Eski son',
            'to_value' => 'Yangi son',
        ],
        'labels' => [
            'result' => 'Natija',
            'remaining' => 'Qoldiq',
            'increase' => 'Oshish',
            'decrease' => 'Kamayish',
            'difference' => 'Farq',
            'added' => 'Qo‘shilgan',
            'saved' => 'Ayirilgan',
            'percent' => 'Foiz',
            'number' => 'Son',
            'part' => 'Qism',
            'whole' => 'Butun',
            'from_value' => 'Eski son',
            'to_value' => 'Yangi son',
            'formula' => 'Formula',
            'whole_required' => 'Butun 0 bo‘lishi mumkin emas',
            'from_required' => 'Eski son 0 bo‘lishi mumkin emas',
        ],
    ],

    'age-calculator' => [
        'name' => 'Yosh kalkulyatori',
        'title' => 'Yosh kalkulyatori - Aniq yosh yil, oy va kunlarda',
        'description' => 'Tug‘ilgan sanangizdan aniq yoshingizni yil, oy va kunlarda toping, shuningdek yashagan jami kunlaringiz va keyingi tug‘ilgan kuningizgacha qolgan vaqtni bilib oling.',
        'faq' => [
            [
                'question' => 'Yosh qanday hisoblanadi?',
                'answer' => 'U tug‘ilgan sanadan beri to‘liq yillarni, so‘ng to‘liq oylarni, keyin esa qolgan kunlarni sanaydi. Kabisa yillar va oylarning turli uzunligi hisobga olinadi.',
            ],
            [
                'question' => 'Boshqa sanadagi yoshimni bilsam bo‘ladimi?',
                'answer' => 'Ha. Ikkinchi sanani tug‘ilgan sanadan keyingi istalgan kunga o‘zgartiring, u o‘tmishda ham, kelajakda ham bo‘lishi mumkin.',
            ],
            [
                'question' => '29-fevralda tug‘ilgan bo‘lsam-chi?',
                'answer' => '29-fevral bo‘lmagan yillarda bu kalkulyator tug‘ilgan kuningizni 28-fevralda hisoblaydi.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Tug\'ilgan sana',
            'on_date' => 'Yoshni hisoblash sanasi',
        ],
        'labels' => [
            'age' => 'Yosh',
            'next_birthday' => 'Keyingi tug\'ilgan kungacha qolgan vaqt',
            'born_on' => 'Tug\'ilgan sana:',
            'total_months' => 'Jami oylar',
            'total_weeks' => 'Jami haftalar',
            'total_days' => 'Jami kunlar',
            'total_hours' => 'Jami soatlar',
            'next_age' => 'Keyingi tug\'ilgan kundagi yosh',
            'date_required' => 'Ikkala sanani ham kiriting',
            'birth_after' => 'Tug\'ilgan sana ikkinchi sanadan oldin bo\'lishi kerak',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI kalkulyatori',
        'title' => 'BMI kalkulyatori - tana vazn indeksi (kg yoki lb)',
        'description' => 'Bo\'y va vazningiz asosida tana vazn indeksini (BMI) hisoblang, uning toifasini ko\'ring va bo\'yingizga mos sog\'lom vazn oralig\'ini bilib oling.',
        'faq' => [
            [
                'question' => 'BMI qanday hisoblanadi?',
                'answer' => 'BMI - bu kilogrammdagi vazningizni metrdagi bo\'yingizning kvadratiga bo\'lishdan chiqadigan son. 65 kg va 1,70 m bo\'lganda u 65 ÷ (1,70 × 1,70) = 22,5 ga teng.',
            ],
            [
                'question' => 'Qaysi toifalarni tanlashim kerak?',
                'answer' => 'JSST toifalari xalqaro miqyosda qo\'llaniladi. Osiyo-Tinch okeani toifalarida ortiqcha vazn 23 dan, semizlik 25 dan boshlanadi, chunki ko\'plab Osiyo aholisida sog\'liq xavfi pastroq BMI da paydo bo\'ladi.',
            ],
            [
                'question' => 'BMI hamma uchun aniqmi?',
                'answer' => 'Yo\'q. U mushak va yog\'ni ajratolmaydi, shuning uchun sportchilar va keksalar uchun chalg\'itishi mumkin. U homiladorlik uchun mo\'ljallanmagan, bolalar uchun esa yoshi va jinsiga mos jadvallar kerak. Sog\'lig\'ingizni shifokor to\'g\'ri baholay oladi.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Bo\'y (sm)',
            'weight_kg' => 'Vazn (kg)',
            'height_ft' => 'Bo\'y (fut)',
            'height_in' => 'Bo\'y (dyuym)',
            'weight_lb' => 'Vazn (funt)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Sog\'lom vazn oralig\'i',
            'for_your_height' => 'bo\'yingiz uchun',
            'underweight' => 'Vazn yetishmasligi',
            'healthy' => 'Sog\'lom vazn',
            'overweight' => 'Ortiqcha vazn',
            'obese' => 'Semizlik',
            'size_required' => 'Bo\'yingiz va vazningizni kiriting',
            'height_unlikely' => 'Bo\'yni tekshiring. U 50 dan 300 sm gacha bo\'lishi kerak',
            'note' => 'Faqat kattalar uchun. BMI skrining ko\'rsatkichi, tashxis emas.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Rasmni qirqish',
        'title' => 'Rasmlarni onlayn qirqish - bepul foto qirqish vositasi',
        'description' => 'JPG, PNG yoki WebP rasmni ramka sudrab qirqing: kvadrat, 16:9 va 4:5 kabi qat\'iy nisbatlar yoki piksellarda aniq o\'lcham bilan. Brauzeringizda ishlaydi.',
        'faq' => [
            [
                'question' => 'Aniq o\'lchamda qanday qirqaman?',
                'answer' => 'Kenglik va balandlikni piksellarda kiriting, so\'ng ramkani saqlamoqchi bo\'lgan qismingizga torting.',
            ],
            [
                'question' => 'Kesish sifatni pasaytiradimi?',
                'answer' => 'Saqlab qolgan qismingiz o\'lchami o\'zgartirilmaydi. PNG sifatini yo\'qotmaydi, JPG yoki WebP esa yuqori sifatda qayta saqlanadi.',
            ],
            [
                'question' => 'Rasmim yuklanadimi?',
                'answer' => 'Yo\'q. Rasm brauzeringizda kesiladi va qurilmangizdan tashqariga chiqmaydi.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Kesish hududi: uni torting yoki siljitish uchun strelka tugmalaridan foydalaning',
            'unsupported' => 'Brauzeringiz bu rasmni ocha olmaydi. PNG, JPG, GIF yoki WebP faylini sinab ko\'ring',
            'original_size' => 'avval :size edi',
        ],
    ],

    'password-generator' => [
        'name' => 'Parol generatori',
        'title' => 'Kuchli parol generatori - tasodifiy va xavfsiz',
        'description' => 'Kuchli tasodifiy parollar yarating. Uzunlikni va katta harflar, kichik harflar, raqamlar hamda belgilardan foydalanishni tanlang. Brauzeringizda yaratiladi.',
        'faq' => [
            [
                'question' => 'Parol qancha uzun bo\'lishi kerak?',
                'answer' => 'Kamida 12 ta belgidan foydalaning, muhim hisoblar uchun 16 ta yoki undan ko\'p. Uzunlik belgilarning ko\'pligidan ko\'ra ko\'proq mustahkamlik beradi.',
            ],
            [
                'question' => 'Bu parollardan foydalanish xavfsizmi?',
                'answer' => 'Ha. Ular brauzeringizning kriptografik tasodifiy generatoridan olinadi va hech qachon yuborilmaydi yoki saqlanmaydi. Ishlatadigan parolingizni parol menejerida saqlang.',
            ],
            [
                'question' => 'O\'xshash belgilar nima?',
                'answer' => 'Osongina adashtiriladigan belgilar: I, l va 1, hamda O, o va 0. Parolni kimdir qo\'lda o\'qishi yoki yozishi kerak bo\'lsa, ularni chiqarib tashlang.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Kamida bitta belgi turini yoqing',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum generatori',
        'title' => 'Lorem Ipsum generatori - namunaviy matn',
        'description' => 'Lorem ipsum namunaviy matnini abzaslar, gaplar yoki so\'zlar bo\'yicha oddiy matn yoki HTML abzas teglari bilan yarating.',
        'faq' => [
            [
                'question' => 'Lorem ipsum nima?',
                'answer' => 'Haqiqiy matn tayyor bo\'lguncha maketni to\'ldirish uchun ishlatiladigan aralashtirilgan lotin matni. U Siseronning miloddan avvalgi 45-yildagi asariga asoslangan.',
            ],
            [
                'question' => 'Nega haqiqiy matndan foydalanmaslik kerak?',
                'answer' => 'O\'qiladigan matn e\'tiborni o\'z ma\'nosiga tortadi. Namunaviy matn esa maket, shriftlar va oraliqlarni baholashga imkon beradi.',
            ],
            [
                'question' => 'Uni HTML sifatida olsam bo\'ladimi?',
                'answer' => 'Ha. Har bir abzasni <p> teglariga o\'rash uchun HTML teglari opsiyasini yoqing.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Matn farqlarini tekshirgich',
        'title' => 'Matn farqi - ikki matnni onlayn solishtirish',
        'description' => 'Ikki matnni solishtiring va nima qo\'shilgani, o\'chirilgani yoki o\'zgargani satrma-satr va so\'zma-so\'z ko\'ring. Matningiz brauzeringizda qoladi.',
        'faq' => [
            [
                'question' => 'Ranglar nimani anglatadi?',
                'answer' => 'Qizil satrlar faqat asl matnda, yashil satrlar esa faqat o\'zgargan matnda bor. Satr ichidagi farq qiladigan so\'zlar kuchliroq ajratib ko\'rsatiladi.',
            ],
            [
                'question' => 'Bo\'shliqlar yoki bosh harflarni e\'tiborsiz qoldirsam bo\'ladimi?',
                'answer' => 'Ha. Bo\'shliqlarni e\'tiborsiz qoldirish yoki registrni e\'tiborsiz qoldirishni yoqing, faqat shu jihatdan farq qiladigan satrlar bir xil hisoblanadi.',
            ],
            [
                'question' => 'Nusxa olish menga nimani beradi?',
                'answer' => 'Unified diff - Git va patch vositalari ishlatadigan format; o\'chirilgan satrlar − bilan, qo\'shilganlari + bilan belgilanadi.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Birinchi versiyani shu yerga joylashtiring',
            'placeholder_changed' => 'Ikkinchi versiyani shu yerga joylashtiring',
            'empty' => 'Farqlarni ko\'rish uchun matnning ikki versiyasini joylashtiring.',
            'identical' => 'Matnlar bir xil',
            'added' => 'Qo‘shilgan qatorlar: :count',
            'removed' => 'O‘chirilgan qatorlar: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex tester',
        'title' => 'Regex tester - muntazam ifodalarni onlayn sinab ko‘ring',
        'description' => 'Muntazam ifodani matningizda sinab ko‘ring. Har bir moslik o‘rni va guruhlari bilan ajratib ko‘rsatiladi, almashtirish natijasini ham oldindan ko‘rishingiz mumkin.',
        'faq' => [
            [
                'question' => 'U qaysi regex sintaksisidan foydalanadi?',
                'answer' => 'JavaScript, brauzeringiz ishga tushirganidek. Ko‘pchilik andozalar PHP, Python va Java\'da ham xuddi shunday ishlaydi, lekin ba\'zi imkoniyatlar, masalan, lookbehind va nomli guruhlar farq qiladi.',
            ],
            [
                'question' => 'Almashtirishda guruhlardan qanday foydalanaman?',
                'answer' => 'Birinchi guruh uchun $1, ikkinchisi uchun $2, nomli guruh uchun $<name>, butun moslik uchun $& deb yozing.',
            ],
            [
                'question' => 'Nega andozam juda uzoq ishlayapti, deb chiqyapti?',
                'answer' => '(a+)+ kabi ichma-ich takrorlashlar dvigatelni juda ko‘p kombinatsiyalarni sinab ko‘rishga majburlashi mumkin. Sahifa qotib qolmasligi uchun sinov 2 soniyadan keyin to‘xtatiladi.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'masalan, (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Qidiriladigan matnni joylashtiring',
            'placeholder_replacement' => 'masalan, $1',
            'hint_pattern' => 'Atrofida qiyshiq chiziqlarsiz yozing. Flaglarni yuqorida tanlang.',
            'hint_replacement' => 'Ixtiyoriy. Almashtirilgandan keyingi matnni ko‘rish uchun to‘ldiring.',
            'empty' => 'Moslikni ko‘rish uchun andoza kiriting.',
            'match_count' => 'Moslik: :count',
            'replaced' => 'Almashtirilgandan keyin',
            'too_slow' => 'Bu andoza juda uzoq ishlayapti. Uni soddalashtiring, masalan, ichma-ich takrorlashlarni olib tashlang.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS va JavaScript minifikatori',
        'title' => 'HTML, CSS va JS minifikatori - kodni onlayn kichraytirish',
        'description' => 'HTML, CSS yoki JavaScript koddagi izohlar va ortiqcha bo\'shliqlarni olib tashlang, shunda sahifalar tezroq yuklanadi. Kod brauzeringizda qayta ishlanadi.',
        'faq' => [
            [
                'question' => 'Minifikatsiya kodimning ishlashini o\'zgartiradimi?',
                'answer' => 'Yo\'q. Bu vosita faqat brauzerlar e\'tiborsiz qoldiradigan izohlar va bo\'shliqlarni olib tashlaydi. U o\'zgaruvchilar nomini almashtirmaydi va kodingizni qayta yozmaydi.',
            ],
            [
                'question' => 'Minifikatsiya qilingan kodni qayta o\'qiladigan holatga keltirish mumkinmi?',
                'answer' => 'Ha, qator uzilishlari va chekinishlarni qayta qo\'shish uchun Code Beautifier\'dan foydalaning. Izohlar butunlay yo\'qoladi, shuning uchun asl faylingizni saqlab qo\'ying.',
            ],
            [
                'question' => 'Nega JavaScript natijasi boshqa minifikatorlarnikidan kattaroq?',
                'answer' => 'Terser kabi build vositalari o\'zgaruvchi nomlarini ham qisqartiradi va ifodalarni qayta yozadi. Bu ko\'proq joy tejaydi, lekin nomlarga tayanadigan kodni buzishi mumkin.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Bu JavaScript\'da sintaksis xatosi bor',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML formatlagich',
        'title' => 'YAML formatlagich va validator - chekinishni onlayn tuzatish',
        'description' => 'YAML\'ni bir xil chekinish bilan formatlang, xatolarini tekshiring va kalitlarini saralang. Izohlar, qo\'shtirnoqlar va raqamlar siz yozganingizdek qoladi.',
        'faq' => [
            [
                'question' => 'Izohlarim saqlanadimi?',
                'answer' => 'Ha. Izohlar o\'zi tegishli bo\'lgan kalit yoki qiymat yonida qoladi. Bo\'sh qatorlar olib tashlanadi.',
            ],
            [
                'question' => 'Formatlash qiymatlarimni o\'zgartiradimi?',
                'answer' => 'Yo\'q. 1.10, yes va 0o14 kabi qiymatlar aynan siz yozgandek qaytariladi, qo\'shtirnoqdagi matn esa qo\'shtirnoqda qoladi.',
            ],
            [
                'question' => 'Nega YAML tabulyatsiyani qabul qilmaydi?',
                'answer' => 'YAML standarti chekinish uchun faqat bo\'shliqlarga ruxsat beradi. Har bir tabni bo\'shliqlar bilan almashtiring va qayta formatlang.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML noto\'g\'ri',
            'comments_removed' => 'Bu faylda izohlarni saqlab bo\'lmadi',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron ifodasi tushuntirgichi',
        'title' => 'Cron ifodasi tushuntirgichi - ma\'nosi va keyingi ishga tushish vaqtlari',
        'description' => 'Cron jadvalini joylashtiring, har bir maydon nimani anglatishini va u keyingi safar vaqt mintaqangizda qachon ishlashini ko\'ring.',
        'faq' => [
            [
                'question' => 'Besh maydon nimani anglatadi?',
                'answer' => 'Chapdan o\'ngga: daqiqa, soat, oyning kuni, oy va haftaning kuni. Yulduzcha har bir qiymatni bildiradi.',
            ],
            [
                'question' => '*/15 nimani anglatadi?',
                'answer' => 'Eng kichik qiymatdan boshlab har 15 birlikda. Daqiqa maydonida bu soatning 0, 15, 30 va 45-daqiqalarida degani.',
            ],
            [
                'question' => 'Nega vazifam kutmagan kunlarimda ishlaydi?',
                'answer' => 'Agar oyning kuni va haftaning kunini ikkalasini ham belgilasangiz, cron ulardan biri mos kelganda ishlaydi, faqat ikkalasi mos kelganda emas.',
            ],
        ],
        'labels' => [
            'minute' => 'Daqiqa',
            'hour' => 'Soat',
            'day' => 'Oyning kuni',
            'month' => 'Oy',
            'weekday' => 'Haftaning kuni',
            'every_minute' => 'har daqiqada',
            'every_hour' => 'har soatda',
            'every_day' => 'har kuni',
            'every_month' => 'har oyda',
            'every_weekday' => 'haftaning har kuni',
            'either_day' => 'Oyning kuni yoki haftaning kuni mos kelganda ishga tushadi.',
            'next_runs' => 'Keyingi ishga tushishlar',
            'never' => 'Bu jadval hech qachon ishga tushmaydi, chunki bunday sana mavjud emas.',
            'five_fields' => 'Cron jadvali 5 ta maydonni talab qiladi: ":line"',
            'seconds_field' => 'Bu soniyalar maydoni bor jadvalga o‘xshaydi. Birinchi maydonni olib tashlang va 5 ta maydondan foydalaning: ":line"',
            'invalid_field' => '`:field`: ":value" noto‘g‘ri',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML entity kodlovchi va dekodlovchi',
        'title' => 'HTML entity kodlovchi va dekodlovchi - HTMLni onlayn escape qilish',
        'description' => '<, > va & kabi belgilarni matn sifatida ko‘rinishi uchun HTML entitylarga aylantiring yoki entitylarni oddiy belgilarga qaytaring.',
        'faq' => [
            [
                'question' => 'HTMLni qachon kodlash kerak?',
                'answer' => 'Sahifada kod yoki maxsus belgilarni matn sifatida ko‘rsatmoqchi bo‘lganingizda. Kodlamasangiz, brauzer <b> ni ko‘rsatmasdan, uni teg sifatida o‘qiydi.',
            ],
            [
                'question' => 'Qaysi belgilar doim kodlanadi?',
                'answer' => 'HTMLda ma’noga ega beshtasi: &, <, >, " va \'. Aksent belgilari, simvollar va emojilarni ham kodlash uchun parametrni yoqing.',
            ],
            [
                'question' => 'Kodlash foydalanuvchi kiritgan matnni xavfsiz qiladimi?',
                'answer' => 'Teglar orasidagi matn va qo‘shtirnoqdagi atributlar uchun xavfsiz. Skriptlar, uslublar yoki havolalar ichida yetarli emas, u yerda freymvorkingizning o‘z escape vositasidan foydalaning.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Takroriy qatorlarni olib tashlash',
        'title' => 'Takroriy qatorlarni onlayn olib tashlash - ro‘yxatni tozalash',
        'description' => 'Ro‘yxatdagi takrorlangan qatorlarni o‘chirib, har birining birinchisini asl tartibda qoldiring. Email, kalit so‘zlar va loglar uchun qulay.',
        'faq' => [
            [
                'question' => 'Qatorning qaysi nusxasi qoladi?',
                'answer' => 'Birinchisi. Qolgan qatorlar avvalgi tartibda qoladi.',
            ],
            [
                'question' => 'Nega bir xil ko‘rinadigan ikki qator ham qoldi?',
                'answer' => 'Ular bosh harflar yoki bo‘shliqlar bilan farq qilishi mumkin. Ularni bir xil deb hisoblash uchun “Registrni hisobga olmaslik” va “Qatorlarni qirqish” parametrlarini yoqing.',
            ],
            [
                'question' => 'Hajm chegarasi bormi?',
                'answer' => 'Qat’iy chegara yo‘q. Yuz minglab qatorli ro‘yxatlar ko‘p kompyuterlarda ishlaydi, chunki hammasi brauzeringizda bajariladi.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Qatorlarni saralash',
        'title' => 'Qatorlarni onlayn alfavit bo‘yicha saralash - A dan Z gacha, uzunlik, tasodifiy',
        'description' => 'Ro‘yxatni alifbo tartibiga keltiring, teskarisiga aylantiring, qator uzunligi bo‘yicha saralang yoki tasodifiy aralashtiring.',
        'faq' => [
            [
                'question' => 'Raqamlar qanday saralanadi?',
                'answer' => '“Raqamlarni qiymati bo‘yicha saralash” yoqilganda “item 2” “item 10” dan oldin keladi. Raqamma-raqam solishtirish uchun uni o‘chiring.',
            ],
            [
                'question' => 'Aksentli harflar qanday saralanadi?',
                'answer' => 'Saytni ko‘rayotgan tilingiz alifbosi bo‘yicha, shuning uchun é yoki ñ kabi harflar o‘qувchi kutgan joyga tushadi.',
            ],
            [
                'question' => 'Ro‘yxatni bir necha marta aralashtirsa bo‘ladimi?',
                'answer' => 'Ha. Boshqa tartibni tanlang va yana “Aralashtirish” ni bosing yoki yangi tasodifiy tartib olish uchun matnni tahrirlang.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Chiroyli matn generatori',
        'title' => 'Chiroyli matn generatori - nusxalab qo‘yiladigan shriftlar',
        'description' => 'Oddiy matnni qalin, kursiv, qo‘lyozma, gotik va boshqa uslublarga aylantiring va ijtimoiy tarmoq bio, post va chatlarga nusxalang.',
        'faq' => [
            [
                'question' => 'Bular haqiqiy shriftlarmi?',
                'answer' => 'Yo‘q. Bular uslubli harflarga o‘xshaydigan maxsus Unicode belgilari, shuning uchun qayerga qo‘ysangiz ham ko‘rinishini saqlaydi.',
            ],
            [
                'question' => 'Nega bo‘sh kataklar ko‘rinyapti?',
                'answer' => 'Qurilma yoki ilovada bu belgilar uchun shrift yo‘q. Boshqa uslubni sinab ko‘ring, qalin va kursiv eng ko‘p joyda ishlaydi.',
            ],
            [
                'question' => 'Kamchiliklari bormi?',
                'answer' => 'Ekrandan o\'qish dasturlari bu harflarni o\'tkazib yuborishi yoki birma-bir o\'qishi mumkin, qidiruv ham ularni har doim ham topavermaydi. Ulardan bezak uchun foydalaning, muhim ma\'lumot uchun emas.',
            ],
        ],
        'labels' => [
            'bold' => 'Qalin',
            'italic' => 'Kursiv',
            'bold_italic' => 'Qalin kursiv',
            'sans_bold' => 'Zamonaviy qalin',
            'sans_italic' => 'Zamonaviy kursiv',
            'script' => 'Qo\'lyozma',
            'bold_script' => 'Qalin qo\'lyozma',
            'gothic' => 'Gotik',
            'double_struck' => 'Ikki chiziqli',
            'monospace' => 'Yozuv mashinkasi',
            'circled' => 'Doiralar',
            'squared' => 'Kvadratlar',
            'wide' => 'Keng',
            'strikethrough' => 'Chizilgan',
            'underline' => 'Tagi chizilgan',
            'upside_down' => 'Teskari',
            'copy' => 'Nusxalash',
            'copied' => 'Nusxalandi!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon generatori',
        'title' => 'Favicon generatori - Rasmdan favicon.ico va ilova ikonkalarini yarating',
        'description' => 'Logotip yoki rasmni favicon.ico fayliga va veb-sayt uchun kerak bo\'lgan barcha o\'lchamdagi ikonkalarga aylantiring, ularni qo\'shish uchun HTML kodi bilan.',
        'faq' => [
            [
                'question' => 'Yuklab olinadigan faylda nima bor?',
                'answer' => 'favicon.ico (16, 32 va 48 piksel), 16 dan 512 pikselgacha PNG ikonkalar, Apple touch icon, veb-manifest va HTML kodi bor ZIP arxiv.',
            ],
            [
                'question' => 'Qanday rasmdan boshlashim kerak?',
                'answer' => 'Kamida 512 × 512 piksel o\'lchamli, oddiy shakldagi kvadrat rasm. Mayda detallar va uzun matn 16 pikselda ko\'rinmay qoladi.',
            ],
            [
                'question' => 'Nega eski faviconim hali ham ko\'rinyapti?',
                'answer' => 'Brauzerlar faviconlarni uzoq vaqt saqlaydi. Yangisini ko\'rish uchun sahifani maxfiy oynada oching yoki keshni tozalang.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Bu faylni rasm sifatida o\'qib bo\'lmadi',
            'small_image' => 'Bu rasm atigi :size piksel. Kattaroq ikonkalar xira ko\'rinishi mumkin, imkon bo\'lsa kamida 512 × 512 dan foydalaning.',
            'html_heading' => 'Buni <head> ichiga qo\'shing',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Omad g\'ildiragi',
        'title' => 'Omad g\'ildiragi - g\'ildirakni aylantirib tasodifiy ism tanlang',
        'description' => 'Ismlar yoki variantlarni qo\'shing, g\'ildirakni aylantiring va u tasodifiy birini tanlasin. Sovg\'a o\'yinlari, sinflar, o\'yinlar va qaror qabul qilish uchun.',
        'faq' => [
            [
                'question' => 'G\'ildirak adolatlimi?',
                'answer' => 'Ha. Har bir aylantirishda har bir variantning imkoniyati teng. G\'olib g\'ildirak aylana boshlashidan oldin brauzeringizning xavfsiz tasodifiy generatori orqali tanlanadi.',
            ],
            [
                'question' => 'Bir variantning imkoniyatini oshirsam bo\'ladimi?',
                'answer' => 'Ha. Uni bir nechta qatorga qo\'shing, har bir qator o\'z ulushini oladi.',
            ],
            [
                'question' => 'Bir nechta turli g\'olibni qanday tanlayman?',
                'answer' => '“Har bir aylanishdan keyin g‘olibni o‘chirish” funksiyasini yoqing, shunda hech kim ikki marta yutib ololmaydi.',
            ],
        ],
        'labels' => [
            'entry' => 'Variant :number',
            'entries' => 'Ishtirokchilar (har qatorda bittadan)',
            'spin' => 'Aylantirish',
            'winner' => 'G‘olib:',
            'history' => 'Oldingi natijalar',
            'need_two' => 'Aylantirish uchun kamida ikkita variant qo‘shing.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Vaqt mintaqasi konvertori',
        'title' => 'Vaqt mintaqasi konvertori - dunyo bo‘ylab vaqtlarni solishtiring',
        'description' => 'Sana va vaqtni boshqa vaqt mintaqasiga o‘tkazing va yirik shaharlarda soat necha ekanini ko‘ring. Yozgi vaqtga o‘tish hisobga olinadi.',
        'faq' => [
            [
                'question' => 'Yozgi vaqtga o‘tish hisobga olinadimi?',
                'answer' => 'Ha. Konvertor har bir shahar uchun bugungi emas, siz tanlagan sanada amal qiladigan qoidalardan foydalanadi.',
            ],
            [
                'question' => 'UTC nima?',
                'answer' => 'Muvofiqlashtirilgan universal vaqt — barcha vaqt mintaqalari hisoblanadigan standart. UTC+7 undan 7 soat oldinda degani.',
            ],
            [
                'question' => 'Mening shahrim ro‘yxatda yo‘q. Nimani tanlashim kerak?',
                'answer' => 'Xuddi shu vaqt mintaqasidagi shaharni tanlang. Ko‘pchilik davlatlar uchun poytaxt yoki eng katta shahar mos keladi.',
            ],
        ],
        'fields' => [
            'date' => 'Sana',
            'time' => 'Vaqt',
        ],
        'labels' => [
            'difference' => 'Vaqt farqi',
            'ahead' => ':city :hours oldinda',
            'behind' => ':city :hours orqada',
            'same_time' => 'Bir xil vaqt',
            'skipped' => 'Shu paytda soatlar oldinga suriladi, shuning uchun bu vaqt birinchi vaqt mintaqasida mavjud emas. Keyingi mavjud vaqt ishlatildi.',
            'date_required' => 'Sana va vaqtni kiriting',
        ],
    ],

    'vat-calculator' => [
        'name' => 'QQS kalkulyatori',
        'title' => 'QQS kalkulyatori - QQS va GST qo‘shish yoki ayirish',
        'description' => 'Narxga QQS qo‘shing yoki QQS kiritilgan narxdan sof narx va soliqni toping. Istalgan stavka bilan ishlaydi, jumladan GST va savdo solig‘i.',
        'faq' => [
            [
                'question' => 'Narxdan QQSni qanday ayiraman?',
                'answer' => 'Narxni 1 plyus stavkaga bo‘ling. QQS 20% bo‘lganda 120 ÷ 1,20 = 100, demak QQS 20 ga teng.',
            ],
            [
                'question' => 'Nega umumiy summadan shunchaki 20% ni ayirib bo‘lmaydi?',
                'answer' => 'Chunki QQS umumiy summaning emas, sof narxning 20% ini tashkil qiladi. 120 ning 20% i 24, lekin undagi QQS atigi 20.',
            ],
            [
                'question' => 'Qaysi stavkadan foydalanishim kerak?',
                'answer' => 'Stavkalar davlat va mahsulotga qarab farq qiladi. Joriy stavkani soliq organingizdan tekshiring.',
            ],
        ],
        'fields' => [
            'price' => 'Narx',
            'vat_rate' => 'QQS stavkasi',
        ],
        'labels' => [
            'net' => 'QQSsiz narx',
            'vat' => 'QQS',
            'gross' => 'QQS bilan narx',
            'price_required' => 'Narxni kiriting',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vetnam maosh kalkulyatori',
        'title' => 'Vyetnamda brutto maoshdan netto maoshni hisoblash kalkulyatori 2027',
        'description' => 'Vyetnam maoshini brutto\'dan netto\'ga yoki netto\'dan brutto\'ga aylantiring: 2027-yil sug\'urta stavkalari, oilaviy chegirmalar va jismoniy shaxslardan olinadigan daromad solig\'i hisobga olinadi.',
        'faq' => [
            [
                'question' => 'Vyetnamda netto maosh qanday hisoblanadi?',
                'answer' => 'Netto maosh – brutto maoshdan majburiy sug\'urta (10,5%) va jismoniy shaxslardan olinadigan daromad solig\'i ayirilgan summa. Soliq sug\'urta va oilaviy chegirmalardan keyin qolgan summadan olinadi.',
            ],
            [
                'question' => 'Oilaviy chegirmalar qanday?',
                'answer' => 'O\'zingiz uchun oyiga 15,5 million VND va ro\'yxatdan o\'tgan har bir boquvchisiz uchun 6,2 million VND.',
            ],
            [
                'question' => 'Sug\'urta maoshi nima?',
                'answer' => 'Kompaniyangiz ijtimoiy sug\'urta uchun deklaratsiya qiladigan maosh. Agar u brutto maoshingizdan kam bo\'lsa, shuni kiriting. To\'liq maoshdan foydalanish uchun 0 qoldiring.',
            ],
        ],
        'fields' => [
            'salary' => 'Oylik maosh (VND)',
            'dependents' => 'Boquvchisizlar soni',
            'insurance_salary' => 'Sug\'urta maoshi (VND, 0 = to\'liq maosh)',
        ],
        'labels' => [
            'gross' => 'Brutto maosh',
            'net' => 'Netto maosh',
            'insurance' => 'Sug\'urta',
            'social' => 'Ijtimoiy sug\'urta',
            'health' => 'Tibbiy sug\'urta',
            'unemployment' => 'Ishsizlik sug\'urtasi',
            'income' => 'Soliqqacha daromad',
            'personal_deduction' => 'Shaxsiy chegirma',
            'dependents_deduction' => 'Boquvchisizlar uchun chegirma',
            'taxable' => 'Soliqqa tortiladigan daromad',
            'tax' => 'Jismoniy shaxslardan olinadigan daromad solig\'i',
            'note' => 'Mehnat shartnomasi 3 oy yoki undan ortiq muddatga tuzilgan soliq rezidentlari uchun taxminiy hisob-kitob; 2027-yil 1-yanvardan amal qiladigan qoidalar asosida. Soliqdan ozod qilingan nafaqalar hisobga olinmagan.',
            'salary_required' => 'Maoshni kiriting',
            'salary_too_high' => 'Bu maoshni hisoblash uchun juda yuqori',
            'insurance_too_high' => 'Sug\'urta maoshi bu maosh uchun juda yuqori',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Choychaqa kalkulyatori',
        'title' => 'Choychaqa kalkulyatori – hisobni choychaqa bilan bo\'lish',
        'description' => 'Hisobdagi choychaqani va bo\'lishganda har bir kishi qancha to\'lashini hisoblang.',
        'faq' => [
            [
                'question' => 'Qancha choychaqa qoldirish kerak?',
                'answer' => 'Bu davlatga bog\'liq. AQShda restoranlarda odatda 15% dan 20% gacha qoldiriladi, boshqa ko\'plab davlatlarda xizmat haqi hisobga kiritilgan yoki ozgina summa yetarli.',
            ],
            [
                'question' => 'Choychaqani soliqqacha bo\'lgan summadanmi yoki soliqdan keyingimi hisoblash kerak?',
                'answer' => 'Ikkalasi ham bo\'laveradi. Soliqqacha bo\'lgan summa an\'anaviy tanlov bo\'lib, choychaqa biroz kamroq chiqadi.',
            ],
            [
                'question' => 'Yuqoriga yaxlitlash nima qiladi?',
                'answer' => 'Har bir ulush keyingi butun summagacha oshiriladi, ortiqcha qismi choychaqaga qo\'shiladi.',
            ],
        ],
        'fields' => [
            'bill' => 'Hisob',
            'tip_percent' => 'Choychaqa',
            'people' => 'Odamlar soni',
        ],
        'labels' => [
            'per_person' => 'Har bir kishi to\'laydi',
            'tip' => 'Choychaqa',
            'bill' => 'Hisob',
            'total' => 'Choychaqa bilan jami',
            'people' => 'Odamlar soni',
            'tip_per_person' => 'Har bir kishiga choychaqa',
            'bill_required' => 'Hisob summasini kiriting',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA kalkulyatori',
        'title' => 'GPA kalkulyatori - kreditlar bo\'yicha o\'rtacha ball',
        'description' => 'Harfli baholardan 4.0 shkalasida yoki istalgan shkaladagi raqamli baholarning o\'rtacha vaznli qiymatidan o\'rtacha ballingizni hisoblang.',
        'faq' => [
            [
                'question' => 'GPA qanday hisoblanadi?',
                'answer' => 'Har bir bahoning ballini fanning kreditiga ko\'paytiring, natijalarni qo\'shing va umumiy kreditlarga bo\'ling.',
            ],
            [
                'question' => 'Har bir harf necha ball?',
                'answer' => 'A - 4, B - 3, C - 2, D - 1, F - 0 ball. Plyus 0,3 qo\'shadi, minus 0,3 ayiradi, lekin A+ ham 4 ball hisoblanadi.',
            ],
            [
                'question' => '10, 20 yoki 100 ballik baholar uchun ishlatsam bo\'ladimi?',
                'answer' => 'Ha. Raqamli baholarni tanlang va barcha baholarni bir xil shkalada kiriting. Natija ham shu shkalada chiqadi.',
            ],
        ],
        'labels' => [
            'course' => 'Fan',
            'credits' => 'Kreditlar',
            'grade' => 'Baho',
            'add' => 'Fan qo\'shish',
            'remove' => 'Fanni o\'chirish',
            'gpa' => 'GPA',
            'average' => 'O\'rtacha',
            'total_credits' => 'Jami kreditlar',
            'empty' => 'Kamida bitta fan uchun baho tanlang.',
        ],
    ],

    'online-timer' => [
        'name' => 'Onlayn taymer',
        'title' => 'Onlayn taymer, sekundomer va Pomodoro - ovozli, bepul',
        'description' => 'Ovozli teskari sanash taymeri, aylanish vaqtlari bilan sekundomer va diqqatni jamlab ishlash uchun Pomodoro taymeri - barchasi bitta sahifada.',
        'faq' => [
            [
                'question' => 'Boshqa varaqda taymer ishlashda davom etadimi?',
                'answer' => 'Ha. Boshqa varaqlardan foydalanayotganingizda ham u sanashda davom etadi va ovoz chiqaradi, qolgan vaqt esa varaq sarlavhasida ko\'rinib turadi. Varaqni yopmang va kompyuterni uyqu rejimiga o\'tkazmang.',
            ],
            [
                'question' => 'Nega ovoz eshitilmayapti?',
                'answer' => 'Ovoz yoqilganini, varaq ovozsiz qilinmaganini va tovush balandligi yetarli ekanini tekshiring. Telefonda ovozsiz rejimni ham o\'chiring.',
            ],
            [
                'question' => 'Pomodoro texnikasi nima?',
                'answer' => '25 daqiqa ishlaysiz, keyin 5 daqiqa dam olasiz. To\'rt seansdan keyin 15 daqiqalik uzunroq tanaffus qilasiz.',
            ],
        ],
        'labels' => [
            'hours' => 'Soat',
            'minutes' => 'Daqiqa',
            'seconds' => 'Soniya',
            'minutes_short' => 'daq',
            'start' => 'Boshlash',
            'pause' => 'To\'xtatib turish',
            'lap' => 'Aylanish',
            'skip' => 'O\'tkazib yuborish',
            'finished' => 'Vaqt tugadi!',
            'focus' => 'Diqqat',
            'short_break' => 'Qisqa tanaffus',
            'long_break' => 'Uzun tanaffus',
            'sessions' => 'Bajarilgan seanslar',
            'lap_time' => 'Davra vaqti',
            'total_time' => 'Umumiy vaqt',
        ],
    ],
];

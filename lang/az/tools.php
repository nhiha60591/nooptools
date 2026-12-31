<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter və Validator Onlayn',
        'description' => 'JSON-u formatlayın, yoxlayın, sıxın və çeşidləyin. Xətalar dəqiq sətir və sütunu göstərir.',
        'faq' => [
            [
                'question' => 'JSON-um serverə göndərilir?',
                'answer' => 'Xeyr. Formatlaşdırma və yoxlama tamamilə brauzerinizdə həyata keçirilir.',
            ],
            [
                'question' => 'JSON-u da sıxmaq olar?',
                'answer' => 'Bəli. Bütün boşluqları silmək üçün Rejim bölməsində Sıxmaq seçin.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış JSON',
            'location' => 'sətir :line, sütun :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Onlayn - JSON-a ağac kimi baxın',
        'description' => 'JSON-a yığılan ağac şəklində baxın. Açarları və dəyərləri axtarın və istənilən düyünün yolunu kopyalayın.',
        'faq' => [
            [
                'question' => 'JSON-um serverə göndərilir?',
                'answer' => 'Xeyr. JSON tamamilə brauzerinizdə emal olunur və ağac şəklində göstərilir.',
            ],
            [
                'question' => 'Dəyərin yolunu necə əldə edə bilərəm?',
                'answer' => 'Ağacda istənilən sətirə klikləyin. Onun yolu, məsələn $.users[0].name, ağacın altında onu kopyalamaq üçün düymə ilə görünəcək.',
            ],
            [
                'question' => 'Böyük fayllar aça bilirmi?',
                'answer' => 'Bəli. Əvvəlcə yalnız ilk səviyyələr göstərilir, daha dərin səviyyələr isə açdığınız zaman yaradılır, buna görə böyük sənədlər sürətli qalır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış JSON',
            'location' => 'sətir :line, sütun :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter və Beautifier Onlayn',
        'description' => 'XML-i seçdiyiniz girintilərlə gözəl formada göstərin və yoxlayın.',
        'faq' => [
            [
                'question' => 'XML-imi yoxlayır?',
                'answer' => 'Bəli. Brauzerinizin XML təhlilçisi sənədi yoxlayır və ilk xətanı göstərir.',
            ],
            [
                'question' => 'Şərhlər və CDATA saxlanılırmı?',
                'answer' => 'Bəli. Şərhlər, CDATA bölmələri və emal təlimatları olduğu kimi saxlanılır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter və Beautifier Onlayn',
        'description' => 'MySQL, PostgreSQL, SQLite, SQL Server və Oracle üçün SQL sorğularını formatlayın.',
        'faq' => [
            [
                'question' => 'Hansı SQL dialektləri dəstəklənir?',
                'answer' => 'Standart SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) və Oracle PL/SQL.',
            ],
            [
                'question' => 'Sorğumu işə salır?',
                'answer' => 'Xeyr. Sorğu yalnız brauzerinizdə yenidən formatlanır və heç vaxt icra olunmur.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL formatlaşdırıla bilmədi',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Onlayn',
        'description' => 'Sıxılmış və ya qarışıq HTML, CSS və JavaScript kodunu gözəl formaya salın.',
        'faq' => [
            [
                'question' => 'Kodu sıxılmadan açmaq olarmı?',
                'answer' => 'Bəli. Sıxılmış kodu yapışdırın, o, oxunaqlı sətirlərə düzgün girintilənmiş şəkildə çevriləcək.',
            ],
            [
                'question' => 'Bu, kodumun işləməsini dəyişirmi?',
                'answer' => 'Xeyr. Yalnız boşluqlar və sətir sonları dəyişir.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML və CSV Çevirici',
        'title' => 'JSON-u YAML, XML, CSV və ya TOML formatına onlayn çevirin',
        'description' => 'Məlumatları JSON, YAML, XML, CSV və TOML formatları arasında istənilən istiqamətdə çevirin.',
        'faq' => [
            [
                'question' => 'İç-içə obyektlər CSV-yə necə yazılır?',
                'answer' => 'Hər sətir obyekt olmalıdır. İç-içə dəyərlər öz xanasında JSON mətni kimi yazılır.',
            ],
            [
                'question' => 'XML necə JSON-a xəritələnir?',
                'answer' => 'Atributlar @ ilə başlayan açarlara çevrilir, təkrarlanan elementlər massivlərə çevrilir, qarışıq mətn isə #text açarına yazılır.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Yanlış giriş',
            'xml_unsupported' => 'XML girişi üçün DOMParser dəstəkləyən brauzer lazımdır.',
            'csv_needs_rows' => 'CSV çıxışı obyektlər siyahısı tələb edir, məsələn [{"id": 1}].',
            'row' => 'sətir :row',
            'toml_needs_table' => 'TOML çıxışı yuxarı səviyyədə JSON obyekti tələb edir, məsələn {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown-dan HTML-ə',
        'title' => 'Canlı önizləmə ilə Markdown-dan HTML çeviricisi',
        'description' => 'GitHub üslubunda Markdown-u HTML-ə çevirin və nəticəni önizləyin.',
        'faq' => [
            [
                'question' => 'Hansı Markdown növü istifadə olunur?',
                'answer' => 'Cədvəllər, tapşırıq siyahıları və kod blokları daxil olmaqla GitHub üslubunda Markdown.',
            ],
            [
                'question' => 'Önizləmə təhlükəsizdirmi?',
                'answer' => 'Bəli. Önizləmə skriptlərin işləyə bilmədiyi təcrid olunmuş mühitdə göstərilir.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML-dən Markdown-a',
        'title' => 'HTML-dən Markdown çeviricisi onlayn',
        'description' => 'HTML-ni brauzerinizdə təmiz CommonMark və ya GitHub üslubunda Markdown-a çevirin.',
        'faq' => [
            [
                'question' => 'CommonMark ilə GFM arasında fərq nədir?',
                'answer' => 'CommonMark ciddi Markdown standartıdır. GitHub Flavored Markdown bunun əsasında cədvəllər, üstüxətli mətn və tapşırıq siyahıları əlavə edir. CommonMark rejimində cədvəllər və üstüxətli mətn CommonMark-ın icazə verdiyi kimi HTML şəklində saxlanılır.',
            ],
            [
                'question' => 'Skriptlər və üslublar çevrilirmi?',
                'answer' => 'Xeyr. Script, style və form elementləri silinir, çünki Markdown-da onların ekvivalenti yoxdur.',
            ],
            [
                'question' => 'Markdown-u yenidən HTML-ə çevirmək olarmı?',
                'answer' => 'Bəli. Markdown-dan HTML-ə çeviricidən istifadə edin, o, həm də canlı önizləmə göstərir.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix Timestamp Çeviricisi',
        'title' => 'Unix Timestamp-dən tarixə çevirici',
        'description' => 'Unix timestamp-ləri tarixlərə, tarixləri isə timestamp-lərə UTC və yerli saat qurşağınızda çevirin.',
        'faq' => [
            [
                'question' => 'Saniyələrmi, yoxsa millisaniyələrmi?',
                'answer' => 'Hər ikisi. 12 və daha çox rəqəmli ədədlər millisaniyə kimi oxunur.',
            ],
            [
                'question' => 'Hansı tarix formatlarını daxil edə bilərəm?',
                'answer' => '2026-01-31T09:00:00Z kimi ISO 8601 formatı və ən çox işlənən digər tarix formatları.',
            ],
        ],
        'labels' => [
            'invalid' => 'Unix timestamp və ya tarix daxil edin.',
            'unix_seconds' => 'Unix saniyələri',
            'unix_milliseconds' => 'Unix millisaniyələri',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Yerli (:zone)',
            'relative' => 'Nisbi',
        ],
    ],

    'color-converter' => [
        'name' => 'Rəng çeviricisi',
        'title' => 'Rəng çeviricisi: HEX, RGB, HSL və OKLCH',
        'description' => 'HEX, RGB, HSL və OKLCH rəng modelləri arasında şəffaflığı saxlamaqla rənglərin çevrilməsi.',
        'faq' => [
            [
                'question' => 'Hansı giriş formatları işləyir?',
                'answer' => 'HEX (#rgb, #rrggbb, şəffaflıqla), müasir və vergüllü sintaksisdə rgb(), hsl() və oklch().',
            ],
            [
                'question' => 'OKLCH nədir?',
                'answer' => 'Bu, bərabər dəyişikliklərin gözə bərabər fərqli göründüyü rəng fəzasıdır. Bütün müasir brauzerlər tərəfindən dəstəklənir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tanınmayan rəng. HEX, rgb(), hsl() və ya oklch() istifadə edin.',
        ],
    ],

    'case-converter' => [
        'name' => 'Hərf çeviricisi',
        'title' => 'Hərf çeviricisi: camelCase, snake_case, kebab-case',
        'description' => 'Mətni camelCase, PascalCase, snake_case, kebab-case, Title Case və digər formatlara çevirin.',
        'faq' => [
            [
                'question' => 'Eyni anda bir neçə sətri çevirmək olarmı?',
                'answer' => 'Bəli. Hər sətir ayrıca çevrilir.',
            ],
            [
                'question' => 'Abreviaturalar düzgün emal olunur?',
                'answer' => 'Bəli. "getUserByID" və "HTTPResponse" düzgün sözlərə ayrılır.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kodlaşdırma və deşifrə',
        'title' => 'Base64 kodlayıcı və deşifrə alətləri onlayn',
        'description' => 'Mətni Base64-ə kodlaşdırın və ya Base64-ü mətnə çevirin, tam UTF-8 dəstəyi ilə.',
        'faq' => [
            [
                'question' => 'URL-təhlükəsiz Base64 nədir?',
                'answer' => 'O, + və / əvəzinə - və _ istifadə edir və = doldurmasını çıxarır, beləliklə URL-lərə uyğun gəlir.',
            ],
            [
                'question' => 'Emoji və aksentli hərfləri dəstəkləyirmi?',
                'answer' => 'Bəli. Mətn əvvəlcə UTF-8 formatında kodlaşdırılır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış Base64 və ya nəticə UTF-8 mətni deyil.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL kodlaşdırma və deşifrə',
        'title' => 'URL kodlayıcı və deşifrə alətləri onlayn',
        'description' => 'URL-ləri və sorğu sətri dəyərlərini faiz kodlaşdırması ilə kodlaşdırın və ya deşifrə edin.',
        'faq' => [
            [
                'question' => 'URL komponenti yoxsa tam URL?',
                'answer' => 'URL komponenti / ? & = kimi simvolları da kodlaşdırır. Tam URL isə onları saxlayır ki, URL işləməyə davam etsin.',
            ],
            [
                'question' => '+ boşluq kimi deşifrə olunurmu?',
                'answer' => 'Bəli, URL komponenti deşifrə edilərkən, məsələn HTML forma məlumatlarında.',
            ],
        ],
        'labels' => [
            'invalid' => 'Sətir :line-də yanlış faiz kodlaşdırması.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT deşifrəedici',
        'title' => 'JWT deşifrəedici: JSON Web Token iddialarını oxuyun',
        'description' => 'JSON Web Token-i deşifrə edərək onun başlığını, yükünü və bitmə müddətini oxuyun.',
        'faq' => [
            [
                'question' => 'Tokeni bu saytda yapışdırmaq təhlükəsizdirmi?',
                'answer' => 'Token yalnız brauzerinizdə deşifrə edilir. Yenə də canlı istehsal token-lərini paylaşmaqdan çəkinin.',
            ],
            [
                'question' => 'Imzanı yoxlayır?',
                'answer' => 'Xeyr. Yoxlama üçün gizli açar və ya ictimai açar lazımdır, onlar heç vaxt serverinizi tərk etməməlidir.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT üç hissədən ibarətdir, onlar nöqtə ilə ayrılır.',
            'invalid_part' => ':part deşifrə edilə bilmədi.',
            'header' => 'Başlıq',
            'payload' => 'Yük',
            'claims' => 'Vaxt iddiaları',
            'issued_at' => 'Yaradılma vaxtı',
            'not_before' => 'Bundan əvvəl deyil',
            'expires_at' => 'Bitmə vaxtı',
            'expired' => 'müddəti bitib',
            'not_expired' => 'hələ etibarlıdır',
            'signature_note' => 'İmza yoxlanılmayıb: yoxlama üçün gizli açar və ya ictimai açar lazımdır.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID və ULID generatoru',
        'title' => 'UUID v4, UUID v7 və ULID generatoru',
        'description' => 'Təsadüfi UUID v4, vaxta görə sıralanan UUID v7 və ULID dəyərlərini kütləvi şəkildə yaradın.',
        'faq' => [
            [
                'question' => 'Hansı versiyanı istifadə etməliyəm?',
                'answer' => 'UUID v7 və ULID yaradılma vaxtına görə sıralanır, bu da verilənlər bazası açarları üçün uyğundur. UUID v4 tamamilə təsadüfidir.',
            ],
            [
                'question' => 'Kifayət qədər təsadüfidirmi?',
                'answer' => 'Bəli. Onlar brauzerinizin kriptoqrafik cəhətdən təhlükəsiz təsadüfi generatorundan istifadə edir.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash generatoru',
        'title' => 'MD5, SHA-1, SHA-256 və SHA-512 hash generatoru',
        'description' => 'İstənilən mətnin MD5, SHA-1, SHA-256, SHA-384 və SHA-512 hash-lərini yaradın.',
        'faq' => [
            [
                'question' => 'Bununla parolları hash edə bilərəmmi?',
                'answer' => 'Parolları sadə hash şəklində saxlamayın. Əvəzinə serverinizdə bcrypt və ya Argon2 istifadə edin.',
            ],
            [
                'question' => 'MD5 hələ də təhlükəsizdirmi?',
                'answer' => 'Yalnız yoxlama məbləğləri üçün. MD5 və SHA-1 təhlükəsizlik məqsədləri üçün zəifdir.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA hash-ləri təhlükəsiz (HTTPS) bağlantı tələb edir. Bu səhifəni HTTPS üzərindən açın.',
        ],
    ],

    'word-counter' => [
        'name' => 'Söz və simvol sayğacı',
        'title' => 'Onlayn söz sayğacı və simvol sayğacı',
        'description' => 'İstənilən dildə sözləri, simvolları, cümlələri, abzasları və oxunma müddətini sayın.',
        'faq' => [
            [
                'question' => 'Yapon və ya Çin sözlərini sayırmı?',
                'answer' => 'Bəli. Sözlər brauzerinizin dil nəzərə alan mətn bölücüsü ilə tapılır.',
            ],
            [
                'question' => 'Oxunma müddəti necə hesablanır?',
                'answer' => 'Dəqiqədə 200 söz sürətilə, yuvarlaqlaşdırılmış şəkildə.',
            ],
        ],
        'labels' => [
            'words' => 'Sözlər',
            'characters' => 'Simvollar',
            'characters_no_spaces' => 'Boşluqsuz simvollar',
            'sentences' => 'Cümlələr',
            'paragraphs' => 'Abzaslar',
            'lines' => 'Sətirlər',
            'reading_time' => 'Oxuma vaxtı',
            'minutes' => ':count dəq',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'XML Baxıcı onlayn - XML-i ağac şəklində araşdırın',
        'description' => 'XML-i daralıb-genişlənən ağac şəklində, atributlar, axtarış və düyün yolları ilə baxın. Həmçinin formatlayır və yoxlayır.',
        'faq' => [
            [
                'question' => 'XML-im serverə göndərilir?',
                'answer' => 'Xeyr. XML brauzerinizdə emal olunur və ağac şəklində göstərilir.',
            ],
            [
                'question' => 'Atributlar necə göstərilir?',
                'answer' => 'Atributlar @ ilə başlayan açarlar kimi görünür, məsələn @id. Alt elementlərlə qarışmış mətn #text kimi görünür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'HTML Baxıcı onlayn - HTML-ə baxın və gözəlləşdirin',
        'description' => 'HTML kodunu yapışdırın, necə göründüyünü görün və təmiz girintilərlə formatlanmış halını alın. Skriptlər bloklanır, buna görə önizləmə təhlükəsizdir.',
        'faq' => [
            [
                'question' => 'HTML-imdəki JavaScript işləyirmi?',
                'answer' => 'Xeyr. Önizləmə skriptləri söndürülmüş təcrid olunmuş çərçivədir, buna görə yapışdırılmış kod işləyə və bu səhifəyə çata bilməz.',
            ],
            [
                'question' => 'HTML-im yüklənirmi?',
                'answer' => 'Xeyr. Formatlama və önizləmə hər ikisi brauzerinizdə baş verir.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'CSS Validator onlayn - CSS-də xətaları yoxlayın',
        'description' => 'Naməlum xassələri, yanlış dəyərləri, səhv seçiciləri və bağlanmamış mötərizələri sətir nömrələri ilə tapın.',
        'faq' => [
            [
                'question' => 'Yoxlayıcı nəyin düzgün olduğuna necə qərar verir?',
                'answer' => 'O, brauzerinizin CSS mühərrikindən soruşur. Brauzerinizin dəstəkləmədiyi xassə və ya dəyər bildirilir, buna görə nəticələr müasir brauzerlərə əsaslanır.',
            ],
            [
                'question' => 'Satıcı prefiksli xassə niyə işarələnir?',
                'answer' => '-moz- kimi prefikslər yalnız bir brauzerdə işləyir. Cari brauzeriniz onu tanımırsa, hələ də lazım olub-olmadığını yoxlaya bilməyiniz üçün siyahıya salınır.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz CSS-i yoxlaya bilmir.',
            'missing_colon' => '"xassə: dəyər" gözlənilirdi, lakin ":text" tapıldı',
            'empty_value' => '":property" üçün dəyər yoxdur',
            'unknown_property' => 'Naməlum xassə ":property"',
            'unknown_vendor_property' => 'Satıcı prefiksli ":property" xassəsi bu brauzer tərəfindən dəstəklənmir',
            'invalid_value' => '":property" xassəsi üçün yanlış dəyər: :value',
            'unknown_at_rule' => 'Naməlum at-qayda :name',
            'missing_selector' => 'Qaydanın seçicisi yoxdur',
            'invalid_selector' => 'Yanlış seçici ":selector"',
            'unexpected_brace' => 'Açıq blok olmadan gözlənilməz "}"',
            'unexpected_text' => 'Gözlənilməz mətn ":text"',
            'unclosed_block' => 'Burada açılmış blok heç vaxt bağlanmır',
            'valid' => 'Xəta tapılmadı.',
            'summary' => ':rules qayda və :declarations bəyan yoxlanıldı.',
            'found' => 'Tapıldı: :count problem',
            'line' => 'Sətir :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel-dən HTML cədvələ',
        'title' => 'Onlayn Excel-dən HTML Cədvəl Çeviricisi',
        'description' => 'Excel və ya Google Sheets-dən, yaxud CSV-dən xanaları yapışdırın və canlı önizləmə ilə təmiz HTML cədvəl alın.',
        'faq' => [
            [
                'question' => 'Mən .xlsx faylı yükləyə bilərəmmi?',
                'answer' => 'Birbaşa yox. Excel-də xanaları seçin, kopyalayın və buraya yapışdırın. CSV faylını da aça bilərsiniz.',
            ],
            [
                'question' => 'HTML-də xüsusi simvollar kodlaşdırılırmı?',
                'answer' => 'Bəli. Xanalarınızdakı < və & kimi simvollar kodlaşdırılır, buna görə cədvəl yapışdırdığınız məzmunu dəqiq göstərir.',
            ],
        ],
        'labels' => [
            'empty' => 'Sətir tapılmadı',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Say Sistemi Çeviricisi',
        'title' => 'Hex-dən Onluq, Onluqdan Hex və İkilik Çeviricisi',
        'description' => 'Ədədləri onluq, onaltılıq, ikilik və səkkizlik say sistemləri arasında çevirin. Çox böyük və mənfi ədədləri də emal edir.',
        'faq' => [
            [
                'question' => 'Yazdığım say hansı say sistemindədir, necə müəyyən edilir?',
                'answer' => 'Prefiks istifadə edin: onaltılıq üçün 0x, ikilik üçün 0b, səkkizlik üçün 0o. Prefiks olmadan yalnız rəqəmlər onluq, A-F hərfləri isə onaltılıq sayılır. Həmçinin Haradan bölməsində say sistemini seçə bilərsiniz.',
            ],
            [
                'question' => 'Ölçü məhdudiyyəti varmı?',
                'answer' => 'Praktiki məhdudiyyət yoxdur. Ədədlər böyük tam ədədlər kimi emal olunur, buna görə hər rəqəm saxlanılır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Düzgün ədəd deyil: :value',
            'decimal' => 'Onluq',
            'hex' => 'Onaltılıq',
            'binary' => 'İkilik',
            'octal' => 'Səkkizlik',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM-dən PX-ə Çevirici',
        'title' => 'REM-dən PX-ə və PX-dən REM-ə Çevirici',
        'description' => 'İstənilən baza şrift ölçüsü ilə rem-i px-ə və px-i rem-ə çevirin. Tək dəyərlər və bütün CSS blokları ilə işləyir.',
        'faq' => [
            [
                'question' => 'Hansı baza şrift ölçüsünü istifadə etməliyəm?',
                'answer' => 'Brauzerlər defolt olaraq 16px istifadə edir, buna görə 1rem = 16px. Saytınızda html elementində başqa şrift ölçüsü təyin olunubsa, onu dəyişin.',
            ],
            [
                'question' => 'CSS yapışdıra bilərəmmi?',
                'answer' => 'Bəli. Mətndəki hər rem dəyəri (və ya tərs çevirmədə px dəyəri) çevrilir, qalan hissə isə olduğu kimi saxlanılır.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Baza şrift ölçüsü 0-dan böyük olmalıdır',
        ],
    ],

    'color-shades' => [
        'name' => 'Rəng Tonları Generatoru',
        'title' => 'HEX-dən Rəng Tonları, Açıqlıqları və Qarışıqları Generatoru',
        'description' => 'İstənilən HEX, RGB və ya HSL rəngin 10% addımlarla açıq, tünd və boz tonlarını yaradın. Nümunəyə klikləyib rəngi kopyalayın.',
        'faq' => [
            [
                'question' => 'Açıq ton, tünd ton və boz ton arasında fərq nədir?',
                'answer' => 'Açıq ton rənginə ağ, tünd ton rənginə qara, boz ton isə boz əlavə edir. Hər sətir öz rənginizdən 10% addımlarla təmiz qarışığa qədər gedir.',
            ],
            [
                'question' => 'Hansı rəng formatlarını daxil edə bilərəm?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() və oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Düzgün rəng deyil. #3b82f6, rgb(59 130 246) və ya hsl(217 91% 60%) cəhd edin.',
            'tints' => 'Açıq tonlar',
            'shades' => 'Tünd tonlar',
            'tones' => 'Tonlar',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Şəkildən Base64-ə',
        'title' => 'Onlayn Şəkildən Base64 Çeviricisi',
        'description' => 'Şəkli Base64 data URL, CSS fon, HTML img teqi və ya Markdown formatına çevirin. Oflayn işləyir.',
        'faq' => [
            [
                'question' => 'Şəklim yüklənirmi?',
                'answer' => 'Yox. Fayl brauzeriniz tərəfindən oxunur və heç vaxt cihazınızdan çıxmır.',
            ],
            [
                'question' => 'Şəkli nə zaman Base64 ilə daxili etməliyəm?',
                'answer' => 'Kiçik ikonlar və şəkillər üçün, sorğu sayını azaltmaq məqsədilə. Base64 faylın ölçüsündən təxminən üçdəbir böyükdür, ona görə böyük şəkillər üçün normal fayllardan istifadə etməyə davam edin.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu faylı şəkil kimi oxumaq mümkün olmadı',
        ],
    ],

    'background-remover' => [
        'name' => 'Fon silici',
        'title' => 'Şəkil fonunu onlayn və pulsuz silin',
        'description' => 'Fotonun fonunu saniyələr içində silin. Şəffaf PNG əldə edin və ya obyekti vahid rəngli fonun üzərinə qoyun.',
        'faq' => [
            [
                'question' => 'Şəklim yüklənir?',
                'answer' => 'Yalnız süni intellekt üsulu üçün. Əksər loqo və ikonlar kimi sadə, birrəngli fonu olan şəkillər brauzerinizdə emal olunur və cihazınızdan heç vaxt çıxmır. Fotolar isə süni intellekt modeli üçün HTTPS vasitəsilə serverimizə göndərilir və bir saat ərzində silinir. Onlar heç vaxt paylaşılmır və başqa məqsədlər üçün istifadə edilmir.',
            ],
            [
                'question' => 'Avtomatik, Süni intellekt və Birrəngli fon nə edir?',
                'answer' => 'Birrəngli fon hamar kənarlarla bir bərabər fon rəngini silir və loqo, ikon və qrafikalar üçün ən aydın nəticəni verir. Süni intellekt fotoda obyekti tapır. Avtomatik rejim şəklinizin kənarları bir rəngdə olduqda Birrəngli fondan, əks halda Süni intellektdən istifadə edir. Fonun bir hissəsi qalırsa rəng tolerantlığını artırın, obyektin hissələri itirsə azaldın.',
            ],
            [
                'question' => 'Hansı şəkillər daha yaxşı nəticə verir?',
                'answer' => 'Bir aydın obyekti olan, məsələn insan, məhsul və ya ev heyvanı təsvir edən və fonu obyektdən yaxşı seçilən fotolar. İncə tellər və şəffaf əşyalar üçün kiçik düzəliş lazım ola bilər.',
            ],
            [
                'question' => 'Hansı formatlar və ölçülər dəstəklənir?',
                'answer' => '20 MB-a və 6000 × 6000 pikselə qədər PNG, JPG və WebP şəkilləri. Nəticə həmişə şəklinizlə eyni ölçüdə PNG olur.',
            ],
        ],
        'labels' => [
            'unsupported' => '20 MB-a və 6000 × 6000 pikselə qədər PNG, JPG və ya WebP şəkli istifadə edin',
            'rate_limited' => 'Qısa müddətdə çox şəkil göndərildi. Bir dəqiqə gözləyin və yenidən cəhd edin',
            'timeout' => 'Bu, çox uzun çəkir. Yenidən cəhd edin və ya daha kiçik şəkil seçin',
            'failed' => 'Bu şəklin fonunu silmək mümkün olmadı. Başqa şəkil yoxlayın',
            'network' => 'Serverə qoşulmaq mümkün olmadı. İnternet bağlantınızı yoxlayın və yenidən cəhd edin',
            'method_solid' => 'Birrəngli fon · brauzerinizdə',
            'method_ai' => 'Süni intellekt',
        ],
    ],

    'image-compressor' => [
        'name' => 'Şəkil kompressoru',
        'title' => 'Şəkilləri onlayn sıxın - JPG, PNG və WebP fayl ölçüsünü azaldın',
        'description' => 'JPG, PNG və WebP şəkillərini brauzerinizdə kiçildin. Keyfiyyəti seçin və nə qədər yer qənaət etdiyinizi görün. Heç nə yüklənmir.',
        'faq' => [
            [
                'question' => 'Şəklim yüklənir?',
                'answer' => 'Xeyr. Şəkil brauzerinizdə sıxılır və heç vaxt cihazınızı tərk etmir.',
            ],
            [
                'question' => 'Ağıllı rejim nə edir?',
                'answer' => 'JPG fotoları JPG olaraq saxlayır, qalan hər şeyi, məsələn PNG ekran görüntülərini və qrafikləri WebP formatında yadda saxlayır. WebP PNG-dən xeyli kiçikdir və şəffaflığı qoruyur.',
            ],
            [
                'question' => 'Hansı keyfiyyətdən istifadə etməliyəm?',
                'answer' => 'Vebdəki fotolar üçün 70–80% yaxşı balansdır: fayl xeyli kiçik olur, fərq isə çətin seçilir. Miniatürlər üçün daha aşağı, yaxınlaşdırılacaq şəkillər üçün daha yüksək dəyər seçin.',
            ],
            [
                'question' => 'Şəklim niyə kiçilmir?',
                'answer' => 'O, artıq yaxşı sıxılıb. Yenidən sıxmaq yer qənaət etməyəcəksə, orijinal şəkil geri qaytarılır.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz bu şəkli aça bilmir. PNG, JPG, GIF və ya WebP faylı sınayın',
            'size_change' => 'əvvəl :from idi (:percent)',
            'already_small' => 'artıq yaxşı sıxılıb, orijinal saxlanıldı',
        ],
    ],

    'image-resizer' => [
        'name' => 'Şəkil ölçüsünü dəyişən',
        'title' => 'Şəkilləri onlayn yenidən ölçüləndirin - eni və hündürlüyü piksellə dəyişin',
        'description' => 'JPG, PNG və ya WebP şəklini piksellə dəqiq en və hündürlüyə ölçüləndirin, istəsəniz nisbətləri saxlayın. Brauzerinizdə işləyir.',
        'faq' => [
            [
                'question' => 'Nisbətləri necə saxlayım?',
                'answer' => 'Yalnız eni və ya yalnız hündürlüyü daxil edin, o birini 0 saxlayın. O, sizin üçün hesablanacaq. Hər ikisi daxil edilibsə və Nisbətləri saxla seçilibsə, şəkil həmin ölçünün içinə sığır.',
            ],
            [
                'question' => 'Şəkli böyüdə bilərəm?',
                'answer' => 'Bəli, hər tərəfdən 10 000 piksellə qədər. Böyütmə təfərrüat əlavə edə bilməz, ona görə kiçik şəkil daha bulanıq görünəcək.',
            ],
            [
                'question' => 'Hansı format əldə edəcəyəm?',
                'answer' => 'Şəklinizlə eyni: JPG JPG olaraq, PNG PNG olaraq, WebP isə WebP olaraq qalır. GIF kimi digər formatlar PNG olaraq yadda saxlanılır.',
            ],
            [
                'question' => 'Şəklim yüklənir?',
                'answer' => 'Xeyr. O, brauzerinizdə ölçüləndirilir və heç vaxt cihazınızı tərk etmir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz bu şəkli aça bilmir. PNG, JPG, GIF və ya WebP faylı sınayın',
            'size_required' => 'En, hündürlük və ya hər ikisini daxil edin',
            'too_large' => 'Nəticə hər tərəfdən ən çox :max piksel ola bilər',
            'original_size' => 'əvvəl :size idi',
        ],
    ],

    'image-converter' => [
        'name' => 'Şəkil çeviricisi',
        'title' => 'Şəkil çeviricisi - PNG, JPG və WebP formatlarını onlayn çevirin',
        'description' => 'Şəkilləri brauzerinizdə PNG, JPG və WebP arasında çevirin: WebP-dən PNG-yə, PNG-dən JPG-yə, JPG-dən WebP-yə və s. Heç nə yüklənmir.',
        'faq' => [
            [
                'question' => 'Hansı formatları çevirə bilərəm?',
                'answer' => 'Brauzerinizin aça bildiyi hər hansı şəkli, o cümlədən PNG, JPG, GIF, WebP, SVG, BMP və AVIF formatlarını PNG, JPG və ya WebP formatına çevirə bilərsiniz.',
            ],
            [
                'question' => 'Şəffaflığa nə olur?',
                'answer' => 'PNG və WebP onu saxlayır. JPG şəffaflığı saxlaya bilmir, ona görə şəffaf sahələr seçdiyiniz fon rəngi ilə doldurulur.',
            ],
            [
                'question' => 'Keyfiyyət nəyi dəyişir?',
                'answer' => 'JPG və WebP formatlarının nə qədər güclü sıxılacağını. Aşağı keyfiyyət daha kiçik fayl verir. PNG itkisizdir, ona görə keyfiyyət ona aid deyil.',
            ],
            [
                'question' => 'Animasiyalı GIF-lər dəstəklənir?',
                'answer' => 'Yalnız ilk kadr çevrilir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz bu şəkli aça bilmir. PNG, JPG, GIF və ya WebP faylı sınayın',
            'format_unsupported' => 'brauzeriniz bu formatda saxlaya bilmir, PNG kimi saxlanıldı',
        ],
    ],

    'image-rotator' => [
        'name' => 'Şəkli fırlat və çevir',
        'title' => 'Şəkli onlayn fırlat - 90° fırlat və şəkilləri çevir',
        'description' => 'Şəkli 90°, 180° və ya 270° fırladın, güzgü effekti üçün üfüqi və ya şaquli çevirin. Brauzerinizdə işləyir, heç nə yüklənmir.',
        'faq' => [
            [
                'question' => 'Şəklim niyə yan çevrilib?',
                'answer' => 'Telefonlar onların hansı istiqamətdə tutulduğunu şəkildən ayrı saxlayır, bəzi tətbiqlər isə bunu nəzərə almır. Şəkli burada fırladın və birdəfəlik düzəltmək üçün yükləyin.',
            ],
            [
                'question' => 'Şəkli güzgü kimi necə çevirə bilərəm?',
                'answer' => 'Sol və sağı güzgüdəki kimi dəyişmək üçün Üfüqi çevir seçimini aktivləşdirin. Şaquli çevir şəkli tərsinə çevirir.',
            ],
            [
                'question' => 'Fırlatmaq keyfiyyəti azaldırmı?',
                'answer' => 'PNG şəkilləri hər pikseli saxlayır. JPG və WebP yüksək keyfiyyətlə yenidən saxlanılır, ona görə fərqi görmək çox çətindir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz bu şəkli aça bilmir. PNG, JPG, GIF və ya WebP faylı sınayın',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64-dən Şəkilə',
        'title' => 'Onlayn Base64-dən Şəkil Dekoderi',
        'description' => 'Base64 və ya data URL yapışdırın, şəklin önizləməsinə baxın, ölçüsünü görün və fayl kimi yükləyin.',
        'faq' => [
            [
                'question' => 'data:image/... prefiksi lazımdır?',
                'answer' => 'Yox. Sadə Base64 də işləyir. Şəkil növü faylın ilk baytlarına görə müəyyən edilir.',
            ],
            [
                'question' => 'Hansı formatlar dəstəklənir?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO və AVIF, yalnız brauzeriniz onları göstərə bildiyi halda.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu etibarlı Base64 deyil',
            'not_image' => 'Bu Base64 brauzerinizin göstərə biləcəyi şəkil ehtiva etmir',
        ],
    ],

    'binary-to-text' => [
        'name' => 'İkilikdən Mətnə',
        'title' => 'Onlayn İkilik-dən Mətnə və ASCII Çeviricisi',
        'description' => 'İkilik, hex, oktal və ya onluq ASCII kodlarını mətnə və geriyə çevirin. UTF-8 və emoji dəstəklənir.',
        'faq' => [
            [
                'question' => 'Onluq formatı nə edir?',
                'answer' => 'O, simvol kodlarını oxuyur və yazır, məsələn, "Hi" üçün 72 105. Bunlar ingilis mətni üçün ASCII kodlarıdır, digər hər şey üçün isə Unicode kod nöqtələridir.',
            ],
            [
                'question' => 'Baytlar arasında boşluq lazımdır?',
                'answer' => 'Yox. 0100100001101001 kimi uzun ardıcıllıq avtomatik olaraq 8 bitlik baytlara bölünür.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" bu format üçün etibarlı deyil',
            'byte_range' => '":token" bir bayt (255) həddindən böyükdür',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Mətni Şifrələ və Deşifrə Et',
        'title' => 'Onlayn AES-256 ilə Mətni Şifrələyin və Deşifrə Edin',
        'description' => 'Mətni parol ilə AES-256-GCM istifadə edərək şifrələyin, sonra eyni parol ilə deşifrə edin.',
        'faq' => [
            [
                'question' => 'Şifrələmə nə qədər güclüdür?',
                'answer' => 'Bu, AES-256-GCM istifadə edir. Açar parolunuzdan PBKDF2-SHA-256 ilə və 250 000 təkrarla, təsadüfi duz əlavə edilərək yaradılır, buna görə ən çox uzun parol vacibdir.',
            ],
            [
                'question' => 'Nə üçün nəticə hər dəfə fərqlidir?',
                'answer' => 'Hər dəfə yeni təsadüfi duz və IV istifadə olunur, buna görə eyni mətn heç vaxt eyni nəticəyə şifrələnmir. Nəticələrin hər hansı biri deşifrə olunur.',
            ],
            [
                'question' => 'Digər alətlərin yaratdığı mətni deşifrə edə bilərəmmi?',
                'answer' => 'Yalnız bu alətin yaratdığı mətni. Digər alətlər fərqli formatlar istifadə edir.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Brauzeriniz burada şifrələməni dəstəkləmir. Təhlükəsiz (https) səhifədən istifadə edin.',
            'password_required' => 'Parol daxil edin',
            'invalid' => 'Bu, bu alətlə şifrələnmiş mətn deyil',
            'wrong_password' => 'Yanlış parol və ya mətn dəyişdirilib',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Təsadüfi Emoji Generatoru',
        'title' => 'Təsadüfi Emoji Generatoru - Təsadüfi Emojilər Seçin',
        'description' => 'Bütün kateqoriyalardan və ya yalnız simvollar, heyvanlar, yeməklər, bayraqlar və digərlərindən təsadüfi emojilər əldə edin.',
        'faq' => [
            [
                'question' => 'Seçimlər həqiqətən təsadüfidir?',
                'answer' => 'Bəli. Onlar brauzerinizin təhlükəsiz təsadüfi ədəd generatorundan istifadə edir.',
            ],
            [
                'question' => 'Niyə bəzi emojilər fərqli görünür?',
                'answer' => 'Hər sistem emojiləri öz şriftiylə göstərir, buna görə Apple, Android və Windows-da onlar bir qədər fərqli görünür.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA kod generatoru',
        'title' => '2FA kod generatoru - Gizli açardan 2FA kodlarını alın (TOTP)',
        'description' => '2FA gizli açarını və ya otpauth:// linkini yapışdırın, cari 6 rəqəmli iki faktorlu kodu əldə edin. Kodlar brauzerinizdə yaradılır və avtomatik yenilənir.',
        'faq' => [
            [
                'question' => '2FA gizli açarım hansısa yerə göndərilir?',
                'answer' => 'Xeyr. Kodlar brauzerinizdə Web Crypto API ilə hesablanır. Gizli açarınız heç vaxt serverlərimizə göndərilmir və saxlanmır.',
            ],
            [
                'question' => '2FA gizli açarını harada tapa bilərəm?',
                'answer' => 'İki faktorlu autentifikasiyanı aktiv etdikdə əksər saytlar QR kod göstərir. "Skan edə bilmirsiniz?" linki isə açarı, yəni A–Z hərflərindən və 2–7 rəqəmlərindən ibarət sətri göstərir.',
            ],
            [
                'question' => 'Kodum niyə qəbul edilmir?',
                'answer' => 'Kodlar vaxtdan asılıdır, ona görə cihazınızın saatının düzgün olduğunu yoxlayın. Sayt qeyri-standart parametrlərdən istifadə edirsə, rəqəmlərin sayını, müddəti və alqoritmi də yoxlayın.',
            ],
            [
                'question' => 'Bunu bir neçə hesab üçün istifadə edə bilərəm?',
                'answer' => 'Bəli. Bütün kodları birdən görmək üçün hər gizli açarı və ya otpauth:// linkini ayrı sətirə yazın.',
            ],
            [
                'question' => 'Bunu autentifikator tətbiqi əvəzinə istifadə etməliyəm?',
                'answer' => 'Gizli açarı yoxlamaq, hesab qurmaq və ya telefonunuz əlinizin altında olmayanda kod almaq üçün istifadə edin. Gündəlik girişlər üçün gizli açarlarınızı autentifikator tətbiqində və ya parol menecerində saxlayın.',
            ],
        ],
        'labels' => [
            'empty' => 'Kodu görmək üçün solda 2FA gizli açarını və ya otpauth:// linkini yapışdırın.',
            'next' => 'Növbəti:',
            'refreshes' => 'Yeni kod :seconds saniyəyə',
            'invalid_secret' => 'Etibarlı 2FA gizli açarı deyil: :value. A–Z hərflərindən və 2–7 rəqəmlərindən istifadə edin.',
            'invalid_uri' => 'Bu otpauth:// linki oxuna bilmədi.',
            'hotp_unsupported' => 'Yalnız vaxta əsaslanan (otpauth://totp) kodlar dəstəklənir.',
            'needs_https' => 'Brauzeriniz bu alətə yalnız təhlükəsiz (https) səhifədə icazə verir.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR Kod Generatoru',
        'title' => 'Pulsuz QR Kod Generatoru - QR kodları SVG və ya PNG formatında yaradın',
        'description' => 'Linki, mətni, Wi-Fi giriş məlumatını və ya kontakt kartını QR koda çevirin. Rəngləri, ölçünü və xəta korreksiyasını seçin, sonra SVG və ya PNG kimi yükləyin. Qeydiyyat və su nişanı yoxdur.',
        'faq' => [
            [
                'question' => 'Bu QR kodların vaxtı bitirmi?',
                'answer' => 'Xeyr. Mətn serverdə deyil, QR kodun özündə saxlanılır, ona görə də məzmun etibarlı olduğu müddətcə işləyir. Söndürülə biləcək izləmə yönləndirməsi yoxdur.',
            ],
            [
                'question' => 'SVG yoxsa PNG yükləməliyəm?',
                'answer' => 'SVG vektor təsvirdir və istənilən ölçüdə kəskin qalır, buna görə çap və dizayn alətləri üçün ən yaxşısıdır. PNG isə piksel təsvirdir və sənədlərdə, çatlarda və vebsaytlarda hər yerdə işləyir.',
            ],
            [
                'question' => 'Hansı xəta korreksiyası səviyyəsini seçməliyəm?',
                'answer' => 'Orta səviyyə əksər hallar üçün uyğundur. Kod kiçik çap olunacaqsa, çirklənə bilərsə və ya üzərinə loqo qoyulacaqsa, Yüksək səviyyəni seçin. Aşağı səviyyə ekranda göstərilən uzun mətn üçün ən kiçik kodu yaradır.',
            ],
            [
                'question' => 'QR koda nə qədər mətn sığır?',
                'answer' => 'Aşağı səviyyədə 2 953 bayta qədər mətn və ya 7 089 rəqəm. Nə qədər çox məlumat qoysanız, kod bir o qədər sıx və skan etmək bir o qədər çətin olur, ona görə də linkləri qısa saxlayın.',
            ],
            [
                'question' => 'Rəngləri dəyişə bilərəm?',
                'answer' => 'Bəli. İstənilən HEX rəngini daxil edin, lakin kodu açıq fonda tünd və güclü kontrastla saxlayın. Bir çox skanerlər tünd fonda açıq kodları oxuya bilmir.',
            ],
            [
                'question' => 'Mətnim haradasa göndərilir?',
                'answer' => 'Xeyr. QR kod brauzerinizdə yaradılır, ona görə də mətn, o cümlədən Wi-Fi parolları, heç vaxt serverlərimizə çatmır.',
            ],
            [
                'question' => 'Loqomu əlavə edə bilərəm?',
                'answer' => 'Bəli. Loqo yanındakı "Fayl aç" düyməsinə klikləyin və şəkil seçin. Şəkil kodun ortasına yerləşdirilir və kod yenə də oxunsun deyə Yüksək xəta düzəlişi səviyyəsinə keçir. Loqonun ölçüsünü 30% və ya daha az saxlayın və kodu telefonunuzla yoxlayın.',
            ],
        ],
        'labels' => [
            'details' => 'Versiya :version · :modules × :modules modul',
            'too_long' => 'Bu mətn QR kod üçün çox uzundur. Bu xəta korreksiyası səviyyəsində limit :limit baytdır. Mətni qısaldın və ya daha aşağı səviyyə seçin.',
            'invalid_color' => '":value" düzgün rəng deyil. #000000 kimi HEX kodundan istifadə edin.',
            'logo_level' => 'Yüksək xəta düzəlişi (loqo)',
            'invalid_logo' => 'Loqo PNG, JPG və ya SVG kimi şəkil faylı olmalıdır.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vyetnam Bank QR Generatoru',
        'title' => 'Vyetnam Bank QR Generatoru - Bank köçürməsi QR kodu yaradın (statik və ya dinamik)',
        'description' => 'Vyetnamın bütün bank tətbiqlərinin skan edə biləcəyi bank köçürməsi QR kodu yaradın. Bankı seçin, hesab nömrəsini daxil edin, dinamik QR kod üçün isə məbləği və köçürmə qeydini əlavə edin.',
        'faq' => [
            [
                'question' => 'Statik və dinamik QR kod arasında fərq nədir?',
                'answer' => 'Statik QR kodda yalnız bankınız və hesab nömrəniz olur, məbləği isə ödəyən şəxs özü yazır. Bir dəfə çap edib bütün ödənişlər üçün istifadə edə bilərsiniz. Dinamik QR kodda məbləğ də olur, ona görə ödəyən şəxs yalnız köçürməni təsdiqləyir. Hər sifariş və ya hesab-faktura üçün yenisini yaradın.',
            ],
            [
                'question' => 'Hansı tətbiqlər onu skan edə bilir?',
                'answer' => 'NAPAS 247 köçürmələrini dəstəkləyən Vyetnamdakı bütün bank tətbiqləri, o cümlədən Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB və VPBank, həmçinin MoMo və ZaloPay kimi pul kisələri.',
            ],
            [
                'question' => 'Dinamik QR kodun müddəti bitirmi?',
                'answer' => 'Xeyr. Burada "dinamik" kodun məbləği ehtiva etməsi deməkdir, onlayn saxlanılması demək deyil. Məlumatlar kodun özündədir, ona görə hesab açıq olduğu müddətcə işləyir.',
            ],
            [
                'question' => 'Köçürmə qeydimdən niyə diakritik işarələr silinir?',
                'answer' => 'Banklar köçürmə qeydində yalnız diakritik işarəsiz hərfləri, rəqəmləri və boşluqları qəbul edir, ona görə "Thanh toán" "Thanh toan" olur. Qeyd 50 simvola qədər ola bilər.',
            ],
            [
                'question' => 'Hesab sahibinin adını daxil etməliyəm?',
                'answer' => 'Xeyr. Ödəyən şəxsin bank tətbiqi adı bank və hesab nömrəsi üzrə özü tapır və köçürmə təsdiqlənməzdən əvvəl göstərir, beləliklə ödəyən şəxs onu yoxlaya bilər.',
            ],
            [
                'question' => 'Bank məlumatlarım hansısa yerə göndərilir?',
                'answer' => 'Xeyr. QR kod brauzerinizdə yaradılır, ona görə hesab nömrəniz, məbləğ və qeyd heç vaxt serverlərimizə çatmır.',
            ],
            [
                'question' => 'Əməliyyat ID-si nə üçündür?',
                'answer' => 'Onu sifariş, hesab-faktura və ya rezervasiya nömrəsi üçün istifadə edin ki, hər ödənişi uyğunlaşdıra biləsiniz. O, QR kodun istinad sahəsində saxlanılır və həmçinin köçürmə qeydinin əvvəlinə əlavə olunur, çünki əksər banklar çıxarışda yalnız qeydi göstərir. Yalnız hərf və rəqəmlərdən, 25 simvola qədər istifadə edin.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Banking tətbiqindəki hesab nömrəniz, boşluqsuz. Kart nömrəniz deyil.',
            'hint_type_static' => 'Yalnız hesabınızı saxlayır. Məbləği ödəyən şəxs yazır, ona görə bir dəfə çap edib təkrar istifadə edə bilərsiniz.',
            'hint_type_dynamic' => 'Məbləği ehtiva edir, ona görə ödəyən şəxs yalnız təsdiqləyir. Hər ödəniş üçün yeni kod yaradın.',
            'hint_transaction_id' => 'Ödənişi uyğunlaşdırmaq üçün sifariş və ya hesab-faktura nömrəsi. Köçürmə qeydinin əvvəlinə əlavə olunur.',
            'hint_note' => 'Köçürmədə göstərilir. Diakritik işarələr avtomatik silinir.',
            'placeholder_account' => 'məs. 0123456789',
            'placeholder_amount' => 'məs. 250000',
            'placeholder_transaction_id' => 'məs. DH1024',
            'placeholder_note' => 'məs. Sifariş üçün ödəniş',
            'any_amount' => 'Məbləği ödəyən şəxs daxil edir',
            'invalid_account' => 'Düzgün hesab nömrəsi daxil edin: 19-a qədər hərf və ya rəqəm.',
            'invalid_bank' => 'Siyahıdan bank seçin.',
            'invalid_amount' => 'Dinamik QR kod üçün məbləğ daxil edin və ya ödəyən şəxsin daxil etməsi üçün Statik seçin.',
            'note_too_long' => 'Əməliyyat ID-si və köçürmə qeydi birlikdə ən çox :max simvol ola bilər.',
            'invalid_transaction_id' => 'Əməliyyat ID-sində yalnız hərf və rəqəmlər ola bilər, ən çox :max simvol.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Rəqəmi Sözlə Yazmaq',
        'title' => 'Onlayn Rəqəmi Sözə Çevirmə Aləti',
        'description' => 'İngilis, ispan, vyetnam və ya yapon dilində rəqəmləri, o cümlədən onluq kəsrləri sözlə yazın.',
        'faq' => [
            [
                'question' => 'Bu, nə qədər böyük ədədi yaza bilər?',
                'answer' => '30 rəqəmə qədər, istənilən sayda onluq kəsrlə.',
            ],
            [
                'question' => 'Onluq kəsrlər necə oxunur?',
                'answer' => 'Onluq nöqtədən sonra rəqəm-rəqəm, məsələn, 3.14 üçün "üç nöqtə bir dörd".',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'too_large' => 'Ədədlərdə ən çox :digits rəqəm ola bilər',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML Validatoru',
        'title' => 'Onlayn TOML Validatoru - TOML Sintaksisini Yoxlayın',
        'description' => 'Cargo.toml və ya pyproject.toml kimi TOML fayllarını sintaksis xətalarına görə dəqiq sətir və sütun göstəricisi ilə yoxlayın.',
        'faq' => [
            [
                'question' => 'Hansı TOML versiyası dəstəklənir?',
                'answer' => 'TOML 1.0, yəni Cargo, Poetry, uv və əksər digər alətlərin istifadə etdiyi hazırkı versiya.',
            ],
            [
                'question' => 'Faylım yüklənirmi?',
                'answer' => 'Yox. Fayl brauzerinizdə təhlil edilir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış TOML',
            'location' => 'sətir :line, sütun :column',
            'valid' => 'Düzgün TOML.',
            'summary' => ':tables cədvəl və :keys açar.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript Validatoru',
        'title' => 'Onlayn JavaScript Validatoru - JS Sintaksisini Yoxlayın',
        'description' => 'JavaScript sintaksis xətalarını dəqiq sətir və sütun göstəricisi ilə tapın. Kodunuz yalnız təhlil edilir, heç vaxt işə salınmır.',
        'faq' => [
            [
                'question' => 'Kodum işləyirmi?',
                'answer' => 'Yox. Kod yalnız acorn təhlilçisi ilə təhlil edilir, buna görə içindəki heç nə icra edilmir.',
            ],
            [
                'question' => 'Səhvləri və ya üslubu yoxlayırmı?',
                'answer' => 'Yox. Yalnız sintaksisi yoxlayır: mötərizələr, vergüllər, açar sözlər və s. Bug və üslub problemlərini ESLint kimi linter tapır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış JavaScript',
            'location' => 'sətir :line, sütun :column',
            'valid' => 'Sintaksis xətası tapılmadı.',
            'summary' => ':statements üst səviyyəli ifadə ilə :type kimi təhlil edildi.',
            'module' => 'modul',
            'script' => 'skript',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier və Formatlayıcı Onlayn',
        'description' => 'Ardıcıl girintilər və boşluqlarla Lua kodunu formatlayın. Məşhur Lua formatlayıcısı olan StyLua-dan istifadə edir.',
        'faq' => [
            [
                'question' => 'Hansı Lua versiyaları dəstəklənir?',
                'answer' => 'Lua 5.1-dən 5.4-ə qədər və Luau (Roblox).',
            ],
            [
                'question' => 'Kodum yüklənirmi?',
                'answer' => 'Xeyr. StyLua WebAssembly kimi brauzerinizdə işləyir, buna görə kodunuz cihazınızda qalır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua formatlanmadı',
            'location' => 'sətir :line, sütun :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON-dan JSONL Çeviricisi',
        'title' => 'JSON-dan JSONL (JSON Lines) Çeviricisi Onlayn',
        'description' => 'JSON massivini hər sətirdə bir obyekt olmaqla JSON Lines-a çevirin və ya JSONL-i yenidən JSON massivinə çevirin.',
        'faq' => [
            [
                'question' => 'JSONL nədir?',
                'answer' => 'JSON Lines hər sətirdə bir JSON dəyəri olan mətn formatıdır. Sətir-sətir oxuna bildiyi üçün loglarda, data ixraclarında və maşın öyrənməsi datasetlərində istifadə olunur.',
            ],
            [
                'question' => 'JSON massiv deyilsə necə olacaq?',
                'answer' => 'Tək obyekt tək sətirə çevrilir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış JSON',
            'location' => 'sətir :line, sütun :column',
            'invalid_line' => 'sətir :line-da yanlış JSON',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML-dan JSON Çeviricisi',
        'title' => 'TOML-dan JSON Çeviricisi Onlayn',
        'description' => 'TOML konfiqurasiya fayllarını JSON-a çevirin. Cədvəllər, cədvəl massivləri və tarixlər dəstəklənir.',
        'faq' => [
            [
                'question' => 'TOML tarixləri necə çevrilir?',
                'answer' => 'Tarix və vaxtlar ISO 8601 sətirlərinə çevrilir, çünki JSON-da tarix tipi yoxdur.',
            ],
            [
                'question' => 'Faylım yüklənirmi?',
                'answer' => 'Xeyr. Çevrilmə brauzerinizdə həyata keçirilir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış TOML',
            'location' => 'sətir :line, sütun :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON-dan TOML Çeviricisi',
        'title' => 'JSON-dan TOML Çeviricisi Onlayn',
        'description' => 'Konfiqurasiya faylları üçün JSON-u TOML-a çevirin. İç-içə obyektlər cədvələ çevrilir.',
        'faq' => [
            [
                'question' => 'null dəyərlərinə nə olur?',
                'answer' => 'TOML-da null yoxdur, buna görə null dəyərli açarlar çıxarılır.',
            ],
            [
                'question' => 'JSON niyə obyekt olmalıdır?',
                'answer' => 'TOML sənədi həmişə açarlar cədvəlidir, ona görə JSON-un yuxarı səviyyəsi massiv və ya tək dəyər yox, obyekt olmalıdır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış JSON',
            'location' => 'sətir :line, sütun :column',
            'needs_object' => 'Yuxarı səviyyə JSON obyekti olmalıdır, məsələn {"name": "app"}.',
            'cannot_convert' => 'TOML-a çevrilə bilmir',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML-dən JSX Çeviricisi',
        'title' => 'React üçün HTML-dən JSX-ə Çevirici',
        'description' => 'React üçün HTML-i JSX-ə çevirin: className, htmlFor, style obyektləri, camelCase atributları və özü-bağlanan teqlər.',
        'faq' => [
            [
                'question' => 'Nə dəyişir?',
                'answer' => 'class className olur, for htmlFor olur, daxili üslublar obyektə çevrilir, tabindex kimi atributlar camelCase olur, boş teqlər özü-bağlanan edilir və şərhlər JSX şərhinə çevrilir.',
            ],
            [
                'question' => 'HTML işləyir?',
                'answer' => 'Yox. HTML qeyri-aktiv şablonda təhlil edilir, ona görə skriptlər və hadisə işləyiciləri heç vaxt işə düşmür.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown Cədvəl Generatoru',
        'title' => 'Excel və ya CSV-dən Markdown Cədvəl Generatoru',
        'description' => 'Excel, Google Sheets və ya CSV-dən xanaları yapışdırın və səliqəli düzülmüş Markdown cədvəli alın.',
        'faq' => [
            [
                'question' => 'Cədvəl harada işləyir?',
                'answer' => 'GitHub, GitLab, Notion, Obsidian və GitHub-flavored Markdown cədvəllərini dəstəkləyən hər yerdə.',
            ],
            [
                'question' => 'Xanalarımdakı | simvolu necədir?',
                'answer' => 'Cədvəli pozmamaq üçün \\| şəklində escape edilir.',
            ],
        ],
        'labels' => [
            'empty' => 'Sətr tapılmadı',
            'column' => 'Sütun :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX Cədvəl Generatoru',
        'title' => 'Excel və ya CSV-dən LaTeX Cədvəl Generatoru',
        'description' => 'Elektron cədvəldən və ya CSV-dən xanaları yapışdırın və xüsusi simvolları escape edilmiş LaTeX tabular alın.',
        'faq' => [
            [
                'question' => 'Xüsusi simvollar necə işlənir?',
                'answer' => 'Bəli. Cədvəlin kompilyasiya olunması üçün &, %, $, # və _ kimi simvollar escape edilir.',
            ],
            [
                'question' => 'Kənarlıqları silə bilərəm?',
                'answer' => 'Bəli. Başlığın altında bir xətti olan təmiz cədvəl üçün Borders seçimini söndürün.',
            ],
        ],
        'labels' => [
            'empty' => 'Sətr tapılmadı',
            'caption' => 'Cədvəl başlığı',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Düymlərdən Pikselə Çevirici',
        'title' => 'Düymlərdən Piksellərə (və Piksellərdən Düymlərə) Çevirici',
        'description' => 'Düymləri istənilən DPI-də piksellərə və geriyə çevirin: ekranlar, çap və şəkil ölçüləri üçün.',
        'faq' => [
            [
                'question' => 'Hansı DPI istifadə etməliyəm?',
                'answer' => 'CSS və əksər ekranlar üçün 96, köhnə Mac-lər və bəzi dizayn alətləri üçün 72, çap üçün isə 300.',
            ],
            [
                'question' => 'Çox dəyər çevirə bilərəm?',
                'answer' => 'Bəli. Hər sətirdə bir dəyər daxil edin.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI 0-dan böyük olmalıdır',
            'invalid' => 'Ədəd deyil: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Roman Rəqəmi Çeviricisi',
        'title' => 'Tatu üçün Roman Rəqəmi və Tarix Çeviricisi',
        'description' => 'Ədədləri Roman rəqəmlərinə və geriyə çevirin, tarixləri tatu və qravüralar üçün Roman rəqəmlərinə çevirin.',
        'faq' => [
            [
                'question' => 'Tarixi Roman rəqəmləri ilə necə yazmaq olar?',
                'answer' => 'Nöqtə, slash və ya tire ilə daxil edin, məsələn 12.25.2020. Hər hissə çevrilir və ayırıcılar saxlanılır: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Ən böyük ədəd hansıdır?',
                'answer' => '3999 (MMMCMXCIX), standart Roman rəqəmlərində ən böyük ədəd.',
            ],
        ],
        'labels' => [
            'range' => ':value diapazondan kənardadır. Roma rəqəmləri 1-dən 3999-a qədərdir.',
            'invalid' => 'Ədəd və ya Roma rəqəmi deyil: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Videonun Oxutma Sürəti Hesablayıcısı',
        'title' => 'Videolar və Podkastlar üçün Oxutma Sürəti Hesablayıcısı',
        'description' => 'Video, kurs və ya podkastın 1.25×, 1.5×, 2× və ya istənilən digər sürətdə nə qədər çəkəcəyini öyrənin.',
        'faq' => [
            [
                'question' => 'Hansı vaxt formatlarını daxil edə bilərəm?',
                'answer' => '1:23:45, 23:45, saniyə ilə ifadə olunmuş ədəd və ya 1s 20d 30san.',
            ],
            [
                'question' => 'Oynatma siyahısını toplaya bilərəm?',
                'answer' => 'Hər sətrə bir müddət yazın, hər birini yeni sürətdə görmək üçün.',
            ],
        ],
        'labels' => [
            'invalid' => 'Müddət deyil: :value',
            'saves' => 'qənaət edir :time',
            'adds' => 'əlavə edir :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Çoxsətirli Mətn',
        'title' => 'JSON Çoxsətirli Mətn Çeviricisi - Mətni JSON üçün Escape Edin',
        'description' => 'Çoxsətirli mətni \\n və escape edilmiş dırnaqlarla JSON sətrinə çevirin, və ya JSON sətrini yenidən mətnə çevirin.',
        'faq' => [
            [
                'question' => 'Niyə JSON sətirləri bir neçə sətirə bölünə bilməz?',
                'answer' => 'JSON sətrlərində xam sətir sonları icazə verilmir. Onlar \\n kimi, dırnaqlar isə \\" kimi yazılmalıdır.',
            ],
            [
                'question' => 'Geri çevirə bilərəmmi?',
                'answer' => 'Bəli. JSON sətrini yenidən adi mətnə çevirmək üçün Decode seçin və ya Swap düyməsinə basın.',
            ],
        ],
        'labels' => [
            'invalid' => 'Bu etibarlı JSON sətri deyil',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Çoxsətirli Mətni Tək Sətirə Çevirmə',
        'title' => 'Çoxsətirli Mətni Tək Sətirə Çevirici - Sətirləri Onlayn Birləşdirin',
        'description' => 'Çoxlu sətirləri boşluq, vergül və ya istənilən ayırıcı ilə bir sətirdə birləşdirin.',
        'faq' => [
            [
                'question' => 'Vergüllə ayrılmış siyahı yarada bilərəmmi?',
                'answer' => 'Bəli. Ayırıcı kimi Comma və ya Comma + boşluq seçin.',
            ],
            [
                'question' => 'Sətirləri kəsmək nə edir?',
                'answer' => 'Hər sətrin əvvəlindəki və sonundakı boşluqları silir və boş sətirləri çıxarır.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kiçik Mətn Generatoru',
        'title' => 'Kiçik Mətn Generatoru - ᴋɪᴄɪᴋ Mətn, Üst və Alt İndeks',
        'description' => 'Kiçik hərflərlə, üst və alt indeks hərflərlə istədiyiniz yerə yapışdıra biləcəyiniz kiçik mətn yaradın.',
        'faq' => [
            [
                'question' => 'Niyə bəzi hərflər normal qalır?',
                'answer' => 'Unicode-da hər hərfin kiçik variantı yoxdur, xüsusilə alt indekslər üçün. Həmin hərflər olduğu kimi saxlanılır.',
            ],
            [
                'question' => 'Bunu haradan istifadə edə bilərəm?',
                'answer' => 'Sosial media profillərində, istifadəçi adlarında, söhbətlərdə və sənədlərdə. Bu, şrift deyil, adi Unicode mətnidir.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kiçik böyük hərflər',
            'superscript' => 'Üst indeks',
            'subscript' => 'Alt indeks',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Şaquli Mətn Generatoru',
        'title' => 'Şaquli Mətn Generatoru - Mətni Yuxarıdan Aşağıya Yazın',
        'description' => 'Mətni şaquli, yuxarıdan aşağıya yazın. Hər sətir soldan sağa və ya sağdan sola sütun olur.',
        'faq' => [
            [
                'question' => 'Bir neçə sütun necə yaradıram?',
                'answer' => 'Hər sütunu ayrı giriş sətrinə yazın.',
            ],
            [
                'question' => 'Yapon və Çin dilləri ilə işləyir?',
                'answer' => 'Bəli. Ənənəvi şaquli düzülüş üçün "Sağdan sola" seçin.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch Text Generator',
        'title' => 'Glitch Text Generator - Qorxulu Zalgo mətni',
        'description' => 'Mətni birləşdirilmiş Unicode işarələri ilə qorxulu glitch (Zalgo) mətninə çevirin. İstədiyiniz yerə kopyalayıb yapışdırın.',
        'faq' => [
            [
                'question' => 'Glitch mətni necə işləyir?',
                'answer' => 'Hər hərfin üstünə, içinə və altına Unicode birləşdirici işarələr əlavə olunur. Onlar yığılır və yaxınlıqdakı sətirlərə keçir.',
            ],
            [
                'question' => 'Hər yerdə görünəcək?',
                'answer' => 'Əksər tətbiqlər onu göstərir, lakin bəzi saytlar birləşdirici işarələri məhdudlaşdırır və ya silir. Ən yaxşı nəticə üçün "Aşağı intensivlik" seçin.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Oxunaqlılıq balı',
        'title' => 'Flesch-Kincaid Təhsil Səviyyəsi və Oxunaqlılıq Kalkulyatoru',
        'description' => 'İngilis mətninin Flesch Reading Ease balını və Flesch-Kincaid təhsil səviyyəsini əldə edin.',
        'faq' => [
            [
                'question' => 'Yaxşı bal hansıdır?',
                'answer' => 'Ümumi oxucular üçün Reading Ease 60 və ya daha yüksək, yaxud təhsil səviyyəsi 8 və ya daha aşağı olmasına çalışın.',
            ],
            [
                'question' => 'Digər dillərdə işləyir?',
                'answer' => 'Düsturlar ingilis dili üçün hazırlanıb. Digər dillər üçün nəticələr etibarlı deyil.',
            ],
        ],
        'labels' => [
            'no_words' => 'Bir az ingilis mətni daxil edin',
            'reading_ease' => 'Flesch oxunma asanlığı',
            'grade_level' => 'Flesch-Kincaid təhsil səviyyəsi',
            'sentences' => 'Cümlələr',
            'words' => 'Sözlər',
            'syllables' => 'Hecalar',
            'words_per_sentence' => 'Cümlədə sözlər',
            'syllables_per_word' => 'Sözdə hecalar',
            'very_easy' => 'Çox asan',
            'easy' => 'Asan',
            'fairly_easy' => 'Kifayət qədər asan',
            'standard' => 'Sadə ingilis dili',
            'fairly_difficult' => 'Kifayət qədər çətin',
            'difficult' => 'Çətin',
            'very_difficult' => 'Çox çətin',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Random Color Generator',
        'title' => 'Random Color Generator - HEX, RGB və HSL',
        'description' => 'HEX, RGB və ya HSL formatında təsadüfi rənglər yaradın; istənilən rəngdən və ya yalnız pastel, parlaq və ya tünd tonlardan.',
        'faq' => [
            [
                'question' => 'Rənglər necə seçilir?',
                'answer' => 'Tonu seçdiyiniz diapazon daxilində rəng tonu, doyma və parlaqlıq təsadüfi seçilir.',
            ],
            [
                'question' => 'Bir rəngi kopyalaya bilərəmmi?',
                'answer' => 'Bəli. Nümunə rənginə klikləyərək onun dəyərini kopyalayın.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Təsadüfi Parol Generatoru',
        'title' => 'Yadda Qalan Parol Generatoru - Təsadüfi Parol İfadələri',
        'description' => 'Asanlıqla yadda qalan və yazılan təsadüfi sözlərdən ibarət güclü parollar yaradın.',
        'faq' => [
            [
                'question' => 'Bu parollar təhlükəsizdirmi?',
                'answer' => 'Bəli, kifayət qədər uzun olduqda. Hər söz təxminən 8,8 bit təsadüfilik əlavə edir; rəqəmlə birlikdə 5 söz təxminən 51 bit verir. Vacib hesablar üçün 6 və ya daha çox söz istifadə edin.',
            ],
            [
                'question' => 'Parollar hara isə göndərilirmi?',
                'answer' => 'Xeyr. Onlar brauzerinizdə, onun təhlükəsiz təsadüfi ədəd generatoru ilə yaradılır.',
            ],
        ],
        'labels' => [
            'strength' => 'Hər parolda təxminən :bits bit təsadüfilik var.',
        ],
    ],

    'username-generator' => [
        'name' => 'İstifadəçi Adı Generatoru',
        'title' => 'Oyunlar və Twitch üçün Təsadüfi İstifadəçi Adı Generatoru',
        'description' => 'Oyunlar, Twitch, sosial şəbəkələr və ya test hesabları üçün unikal istifadəçi adları yaradın.',
        'faq' => [
            [
                'question' => 'Adlar necə yaradılır?',
                'answer' => 'Təsadüfi bir sifət və isim birləşdirilir, daha unikal olması üçün isə istəyə görə bir rəqəm əlavə olunur.',
            ],
            [
                'question' => 'Bu adlar mövcuddurmu?',
                'answer' => 'Onlar təsadüfi yaradılır, ona görə istifadə etmək istədiyiniz saytda yoxlayın.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Bəli və ya Xeyr Generatoru',
        'title' => 'Bəli və ya Xeyr Generatoru - Təsadüfi Qərar Verici',
        'description' => 'Qərar verə bilmirsiniz? "Bəlkə" seçimi ilə təsadüfi bəli və ya xeyr cavabı alın.',
        'faq' => [
            [
                'question' => 'Cavab həqiqətən təsadüfidir?',
                'answer' => 'Bəli. Hər cavabın ehtimalı eynidir və brauzerinizin təhlükəsiz təsadüfi ədəd generatoru ilə seçilir.',
            ],
            [
                'question' => 'Bəlkə deyə bilərmi?',
                'answer' => 'Bəli. "Bəlkə" seçimini aktiv edin.',
            ],
        ],
        'labels' => [
            'yes' => 'Bəli',
            'no' => 'Xeyr',
            'maybe' => 'Bəlkə',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Həqiqət və ya Cəza Generatoru',
        'title' => 'Həqiqət və ya Cəza Generatoru - Təsadüfi Suallar və Cəzalar',
        'description' => 'Partilər və oyun gecələri üçün təsadüfi həqiqət sualları və cəzalar əldə edin. Ailə üçün uyğundur.',
        'faq' => [
            [
                'question' => 'Suallar ailə üçün uyğundurmu?',
                'answer' => 'Bəli. Bütün suallar və cəzalar dostlar və ailə üçün uyğundur.',
            ],
            [
                'question' => 'Suallar hansı dildədir?',
                'answer' => 'Suallar və cəzalar ingilis dilindədir.',
            ],
        ],
        'labels' => [
            'truth' => 'Həqiqət',
            'dare' => 'Cəza',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Təsadüfi Dil Əyiləşdirici',
        'title' => 'Təsadüfi Dil Əyiləşdirici Generatoru',
        'description' => 'Tələffüzü məşq etmək və ya dostlarınızı çətinləşdirmək üçün təsadüfi klassik ingilis dili əyiləşdiricisi əldə edin.',
        'faq' => [
            [
                'question' => 'Onlardan necə istifadə etməliyəm?',
                'answer' => 'Hər birini üç dəfə deyin, hər dəfə daha sürətli. Nitq məşqləri və çıxışlardan əvvəl qızışmaq üçün əla vasitədir.',
            ],
            [
                'question' => 'Onlar hansı dildədir?',
                'answer' => 'Bunlar klassik ingilis dilində dil bükmə (tongue twister) cümlələridir.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Təsadüfi Atalar Sözü Generatoru',
        'title' => 'Təsadüfi Atalar Sözü Generatoru - İngilis Atalar Sözləri',
        'description' => 'İlham, dərs və ya yazı mövzusu üçün təsadüfi ənənəvi ingilis atalar sözü əldə edin.',
        'faq' => [
            [
                'question' => 'Atalar sözləri haradan gəlir?',
                'answer' => 'Bunlar yaxşı tanınan ənənəvi ingilis deyimləridir.',
            ],
            [
                'question' => 'Başqa bir atalar sözü ala bilərəmmi?',
                'answer' => 'Bəli. Yeni atalar sözü üçün Yarat düyməsini basın.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Təsadüfi Viktorina Sualları Generatoru',
        'title' => 'Cavabları ilə təsadüfi viktorina sualları',
        'description' => 'Viktorinalar və oyun gecələri üçün cavabları ilə təsadüfi ümumi bilik viktorina sualları əldə edin.',
        'faq' => [
            [
                'question' => 'Hansı mövzular əhatə olunub?',
                'answer' => 'Elm, coğrafiya, təbiət, insan bədəni, rəqəmlər və daha çox.',
            ],
            [
                'question' => 'Suallar hansı dildədir?',
                'answer' => 'Suallar ingilis dilindədir.',
            ],
        ],
        'labels' => [
            'question' => 'Sual',
            'answer' => 'Cavab',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Təsadüfi Söz Generatoru',
        'title' => 'Təsadüfi Söz Generatoru - İsimlər, Fransız və İspan Sözləri',
        'description' => 'İngilis dilində təsadüfi isim, sifət və ya feil, yaxud fransız və ispan sözləri mənaları ilə əldə edin.',
        'faq' => [
            [
                'question' => 'Təsadüfi sözlərdən nə üçün istifadə edə bilərəm?',
                'answer' => 'Rəsm mövzuları, yazı ideyaları, söz oyunları, adlar və dil təcrübəsi üçün.',
            ],
            [
                'question' => 'Fransız və ispan sözlərinin tərcüməsi varmı?',
                'answer' => 'Bəli. Hər sözün ingilis dilindəki mənası mötərizədə göstərilir.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Təsadüfi Yapon Adı Generatoru',
        'title' => 'Kanji ilə Təsadüfi Yapon Adı Generatoru',
        'description' => 'Ümumi soyad və adlardan istifadə edərək, kanji yazılışlı və romaji oxunuşlu təsadüfi yapon adları əldə edin.',
        'faq' => [
            [
                'question' => 'Bunlar həqiqi yapon adlarıdır?',
                'answer' => 'Bəli. Onlar məşhur yapon soyadları ilə populyar adları birləşdirir.',
            ],
            [
                'question' => 'Soyad niyə birinci gəlir?',
                'answer' => 'Yapon dilində soyad birinci gəlir. Mötərizədəki romaji isə ingilis dilində yaygın olan ad-soyad sırasını istifadə edir.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantaziya Adı Generatoru',
        'title' => 'Fantaziya Adı Generatoru - Cırtdan, Sehrbaz, Vampir və D&D Adları',
        'description' => 'Elflər, cırtdanlar, sehrbazlar, vampirlər, dragonborn, tieflinglər, tanrılar və daha çoxu kimi fantaziya personajları üçün adlar yaradın.',
        'faq' => [
            [
                'question' => 'Adlar unikaldırmı?',
                'answer' => 'Onlar hecalar və titullardan yaranır, buna görə çoxlu yeni kombinasiyalar əldə edirsiniz.',
            ],
            [
                'question' => 'Adlardan oyunumda və ya kitabımda istifadə edə bilərəmmi?',
                'answer' => 'Bəli. Adlar generasiya olunur, ona görə onlardan istədiyiniz kimi istifadə edin.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Yer Adı Generatoru',
        'title' => 'Fantaziya Şəhər, Krallıq və Məktəb Adı Generatoru',
        'description' => 'Hekayə üçün şəhərlər, krallıqlar, məşhur yerlər, sehr məktəbləri və məktəblər üçün adlar, həmçinin hekayə məkanı ideyaları yaradın.',
        'faq' => [
            [
                'question' => 'Hekayə məkanı nədir?',
                'answer' => 'Hekayənin baş verdiyi yer barədə bir cümləlik ideya, məsələn, yüz ildir yağış yağmayan uçan şəhər.',
            ],
            [
                'question' => 'Adları oyunumda və ya kitabımda istifadə edə bilərəm?',
                'answer' => 'Bəli. Adlar avtomatik yaradılıb, ona görə onları istədiyiniz kimi istifadə edə bilərsiniz.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Kitab Adı Generatoru',
        'title' => 'Kitab Adı Generatoru - Fantastika, Detektiv, Romantika və Elmi Fantastika',
        'description' => 'Fantastika, detektiv, romantika, elmi fantastika və triller hekayələri üçün kitab adı ideyaları əldə edin.',
        'faq' => [
            [
                'question' => 'Bu adlar real kitabların adlarıdır?',
                'answer' => 'Xeyr. Onlar şablonlar əsasında yaradılıb, lakin qısa bir ad təsadüfən mövcud kitabın adı ilə üst-üstə düşə bilər.',
            ],
            [
                'question' => 'Janr seçə bilərəm?',
                'answer' => 'Bəli, və ya qarışıq üçün Hər hansı seçin.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween Kostyum Generatoru',
        'title' => 'Təsadüfi Halloween Kostyum Ideyası Generatoru',
        'description' => 'Bir nəfər və ya bütöv bir qrup üçün təsadüfi Halloween kostyum ideyaları əldə edin.',
        'faq' => [
            [
                'question' => 'Hansı növ ideyalar verir?',
                'answer' => 'Bir fərqli dəyişiklik və klassik personaj, məsələn, diskotek vampiri və ya yuxulu mumiya.',
            ],
            [
                'question' => 'Qrup kostyumları var?',
                'answer' => 'Bəli. Dostlar və ailələr üçün ideyalar üçün Qrup kostyumu seçimini aktivləşdirin.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Təsadüfi İdman Generatoru',
        'title' => 'Təsadüfi İdman Növü Generatoru',
        'description' => 'Oyunlar, idman dərsləri, rəsm mövzuları və ya yeni bir şey sınamaq üçün təsadüfi idman növləri seçin.',
        'faq' => [
            [
                'question' => 'Neçə idman növü var?',
                'answer' => '60-dan çox, oxatmadan yogaya qədər.',
            ],
            [
                'question' => 'Təkrarsız seçə bilirmi?',
                'answer' => 'Bəli. Hər siyahıda idman növü heç vaxt təkrarlanmır.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Uzunluq Çeviricisi',
        'title' => 'Uzunluq Çeviricisi: Metr, Fut, Düym, Mil və Digərləri',
        'description' => 'Metrik və imperial uzunluqlar arasında çevirin: millimetr, santimetr, metr, kilometr, düym, fut, yard, mil və dəniz mili.',
        'faq' => [
            [
                'question' => 'Bir düymdə neçə santimetr var?',
                'answer' => 'Dəqiq 2.54. Düym 1959-cu ildən bəri 25.4 mm kimi təyin edilib.',
            ],
            [
                'question' => 'Bir siyahıda vahidləri qarışdıra bilərəm?',
                'answer' => 'Bəli. Ədədin sonuna vahid əlavə edin, məsələn, 6 ft və ya 12 in, və həmin sətir həmin vahiddən çevriləcək.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum vahid: :value',
            'unknown_unit' => 'Çevriləcək və çevriləcək vahidi seçin',
        ],
    ],

    'weight-converter' => [
        'name' => 'Çəki Çeviricisi',
        'title' => 'Çəki Çeviricisi: Kiloqram, Funt, Unsiya, Stoun və Digərləri',
        'description' => 'Çəki və kütləni qram, kiloqram, ton, unsiya, funt, stoun, ABŞ və Böyük Britaniya tonları və karat arasında çevirin.',
        'faq' => [
            [
                'question' => 'Bir kilogramda neçə funt var?',
                'answer' => 'Təxminən 2.2046. Bir funt dəqiq olaraq 0.45359237 kq-dır.',
            ],
            [
                'question' => 'ABŞ tonu ilə Britaniya tonu arasında fərq nədir?',
                'answer' => 'ABŞ (qısa) tonu 2,000 funt, təxminən 907 kq-dır. Britaniya (uzun) tonu 2,240 funt, təxminən 1,016 kq-dır. Metrik tonna isə 1,000 kq-dır.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum ölçü vahidi: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına çevriləcəyini seçin',
        ],
    ],

    'volume-converter' => [
        'name' => 'Həcm Çeviricisi',
        'title' => 'Həcm Çeviricisi: Litr, Qallon, Stəkan, Maye Unsiya və daha çox',
        'description' => 'Maye və mətbəx həcmlərini millilitr, litr, kub metr, çay qaşığı, xörək qaşığı, stəkan, pint, kvart və ABŞ və ya Britaniya qallonları arasında çevirin.',
        'faq' => [
            [
                'question' => 'ABŞ və Britaniya qallonları eynidirmi?',
                'answer' => 'Xeyr. ABŞ qallonu təxminən 3.785 L, Britaniya (imperator) qallonu isə təxminən 4.546 L-dir. Pint və maye unsiyalar da fərqlənir, ona görə düzgününü seçin.',
            ],
            [
                'question' => 'Hansı stəkan istifadə olunur?',
                'answer' => 'ABŞ adi stəkanı, ABŞ qallonunun 1/16 hissəsi, təxminən 236.6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum ölçü vahidi: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına çevriləcəyini seçin',
        ],
    ],

    'area-converter' => [
        'name' => 'Sahə Çeviricisi',
        'title' => 'Sahə Çeviricisi: Kvadrat Metr, Kvadrat Fut, Akr, Hektar və daha çox',
        'description' => 'Sahəni kvadrat millimetr, santimetr, metr və kilometr, hektar, kvadrat dyum, fut, yard və mil, həmçinin akr arasında çevirin.',
        'faq' => [
            [
                'question' => 'Bir kvadrat metrdə neçə kvadrat fut var?',
                'answer' => 'Təxminən 10.764.',
            ],
            [
                'question' => 'Bir akr nə qədərdir?',
                'answer' => '43,560 kvadrat fut, təxminən 4,047 m² və ya 0.405 hektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum ölçü vahidi: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına çevriləcəyini seçin',
        ],
    ],

    'time-converter' => [
        'name' => 'Zaman Çeviricisi',
        'title' => 'Zaman Vahidi Çeviricisi: Saniyə, Dəqiqə, Saat, Gün, İl və daha çox',
        'description' => 'Müddətləri nanosaniyə, millisaniyə, saniyə, dəqiqə, saat, gün, həftə, ay, il, onillik və əsrlər arasında çevirin.',
        'faq' => [
            [
                'question' => 'Burada bir ay və ya il nə qədər uzunluqdadır?',
                'answer' => 'Orta Qriqorian ili 365.2425 gün, bir ay isə bunun on ikidə biri, təxminən 30.44 gündür. Dəqiq təqvim müddətləri üçün günlərdən istifadə edin.',
            ],
            [
                'question' => 'Vaxt damğasını tarixə çevirə bilərəmmi?',
                'answer' => 'Bunun üçün Unix Vaxt Damğası Çeviricisindən istifadə edin. Bu alət vaxt müddətlərini çevirir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum ölçü vahidi: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına çevriləcəyini seçin',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Temperatur Çeviricisi',
        'title' => 'Temperatur Çeviricisi: Selsi, Farenheyt, Kelvin və Rankin',
        'description' => 'Temperaturları Selsi, Farenheyt, Kelvin və Rankin arasında çevirin.',
        'faq' => [
            [
                'question' => 'Selsidən Farenheytə çevirmənin düsturu nədir?',
                'answer' => '°F = °C × 9/5 + 32. Məsələn, 20 °C = 68 °F.',
            ],
            [
                'question' => 'Mənfi temperaturları çevirmək olarmı?',
                'answer' => 'Bəli. Mənfi işarəsini daxil edin, məsələn, -40. -40 dərəcədə Selsi və Farenheyt şkalaları üst-üstə düşür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum vahid: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına keçəcəyinizi seçin',
        ],
    ],

    'speed-converter' => [
        'name' => 'Sürət çeviricisi',
        'title' => 'Sürət çeviricisi: km/saat, mil/saat, m/s, dəniz mili və Mach',
        'description' => 'Sürəti saniyədə metr, saatda kilometr, saatda mil, dəniz mili, saniyədə fut və Mach vahidləri arasında çevirin.',
        'faq' => [
            [
                'question' => 'km/saat-ı mil/saata necə çevirmək olar?',
                'answer' => '1,609344-ə bölün. Məsələn, 100 km/saat təxminən 62,14 mil/saata bərabərdir.',
            ],
            [
                'question' => 'Burada Mach 1 hansı sürətə bərabərdir?',
                'answer' => '343 m/s, 20 °C-də quru havada səsin sürətidir. Real qiymət temperatur və yüksəklikdən asılı olaraq dəyişir.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum vahid: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına keçəcəyinizi seçin',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Məlumat yaddaşı çeviricisi',
        'title' => 'Məlumat yaddaşı çeviricisi: Bayt, KB, MB, GB, TB və GiB',
        'description' => 'Fayl və disk ölçülərini bit, bayt, kilobayt, meqabayt, qiqabayt və terabayt arasında, həmçinin onların ikili variantları KiB, MiB, GiB və TiB arasında çevirin.',
        'faq' => [
            [
                'question' => 'Niyə 1 TB-lıq diskiniz təxminən 931 GB göstərir?',
                'answer' => 'Disk istehsalçıları onluq vahidlərdən istifadə edir (1 TB = 10¹² bayt), bir çox sistemlər isə ikili vahidləri göstərir (1 TiB = 2⁴⁰ bayt). 1 TB təxminən 0,909 TiB-dir və "931 GB" kimi göstərilir.',
            ],
            [
                'question' => 'b və B arasında fərq nədir?',
                'answer' => 'Kiçik b hərfi bit, böyük B hərfi isə 8 bitdən ibarət olan bayt deməkdir. Şəbəkə sürətləri adətən bitlərlə ölçülür.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ədəd deyil: :value',
            'invalid_unit' => 'Naməlum vahid: :value',
            'unknown_unit' => 'Çevirmək üçün hansı vahiddən və hansına keçəcəyinizi seçin',
        ],
    ],

    'currency-converter' => [
        'name' => 'Valyuta çevirici',
        'title' => 'Valyuta çevirici: USD, EUR, GBP, JPY, VND və 60 valyuta',
        'description' => 'ABŞ dolları, avro, funt, yen və Vyetnam donqu daxil olmaqla dünyanın 60 valyutası arasında pulu hər gün yenilənən məzənnələrlə çevirin.',
        'faq' => [
            [
                'question' => 'Məzənnələr nə qədər tez-tez yenilənir?',
                'answer' => 'Gündə bir dəfə. Bunlar alış və satış qiyməti arasındakı orta bazar məzənnələridir, ona görə bankınız və ya kartınız bir az fərqli məzənnə tətbiq edə bilər.',
            ],
            [
                'question' => 'Çevirməni paylaşa bilərəmmi?',
                'answer' => 'Bəli. Səhifə ünvanı məbləği və valyutaları saxlayır, ona görə onu əlfəcinlərə əlavə edə və ya keçidi göndərə bilərsiniz.',
            ],
        ],
        'labels' => [
            'amount' => 'Məbləğ',
            'rate_updated' => 'Orta bazar məzənnəsi · yeniləndi :date',
            'common_amounts' => 'Ümumi məbləğlər',
            'other_currencies' => 'Digər valyutalarda',
            'invalid' => 'Məbləğ deyil: :value',
            'rates_unavailable' => 'Məzənnələri yükləmək mümkün olmadı. Bağlantınızı yoxlayıb yenidən cəhd edin.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy Komissiya Kalkulyatoru',
        'title' => 'Etsy Komissiya Kalkulyatoru - Etsy Komissiyaları, Mənfəət və Zərərsizlik Qiyməti',
        'description' => 'Etsy-də elan, əməliyyat, ödəniş emalı və Offsite Ads komissiyalarını hesablayın, hər satışdan əldə etdiyiniz mənfəəti və marjanı görün.',
        'faq' => [
            [
                'question' => 'Etsy hər satış üçün hansı komissiyaları tutur?',
                'answer' => '0,20 $ elan haqqı, məhsulun qiymətindən və çatdırılmadan 6,5% əməliyyat komissiyası və ödəniş emalı komissiyası (ABŞ-də 3% + 0,25 $). Reklam satışı gətirdikdə Offsite Ads 12% və ya 15% əlavə edir.',
            ],
            [
                'question' => 'Xərclərim kimi nəyi daxil etməliyəm?',
                'answer' => 'Məhsulun sizə başa gəldiyi hər şeyi: materialları, qablaşdırmanı və ödədiyiniz poçt xərcini. Tətbiq olunmursa, çatdırılma və ya xərcləri 0 buraxın.',
            ],
            [
                'question' => 'Zərərsizlik qiyməti nədir?',
                'answer' => 'Satışın bütün Etsy komissiyalarını və xərclərinizi ödədiyi ən aşağı məhsul qiymətidir, yəni mənfəətiniz sıfırdır.',
            ],
            [
                'question' => 'Komissiyalar həmişə dəqiq olur?',
                'answer' => 'Onlar Etsy-nin açıqladığı standart tariflərə əsaslanır. Bəzi ölkələrdə tənzimləyici əməliyyat haqqı və ya valyuta konvertasiya haqqı əlavə olunur, satış vergisi isə daxil deyil, ona görə yekun məbləği Etsy ödəniş hesabınızda yoxlayın.',
            ],
        ],
        'fields' => [
            'price' => 'Məhsulun qiyməti',
            'shipping' => 'Tutulan çatdırılma haqqı',
            'costs' => 'Xərcləriniz',
        ],
        'labels' => [
            'order_total' => 'Sifarişin cəmi',
            'total_fees' => 'Ümumi komissiyalar',
            'of_order' => 'Sifarişin :percent',
            'costs' => 'Xərcləriniz',
            'profit' => 'Mənfəət',
            'margin' => 'Marja',
            'break_even' => 'Zərərsizlik qiyməti',
            'break_even_hint' => 'Zərər etməmək üçün ən aşağı qiymət',
            'listing_fee' => 'Elan haqqı',
            'transaction_fee' => 'Əməliyyat komissiyası',
            'processing_fee' => 'Ödəniş emalı',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify Komissiya Kalkulyatoru',
        'title' => 'Shopify Komissiya Kalkulyatoru - Əməliyyat Komissiyaları və Hər Sifarişdən Mənfəət',
        'description' => 'Basic, Grow və Advanced planlarında Shopify Payments kart komissiyalarını və üçüncü tərəf əməliyyat komissiyalarını hesablayın, hər sifarişdən mənfəətinizi görün.',
        'faq' => [
            [
                'question' => 'Shopify hər satışdan nə qədər tutur?',
                'answer' => 'ABŞ-də Shopify Payments ilə onlayn kart ödənişləri Basic planında 2,9% + 0,30 $, Grow planında 2,7% + 0,30 $, Advanced planında isə 2,5% + 0,30 $ təşkil edir.',
            ],
            [
                'question' => 'Üçüncü tərəf əməliyyat komissiyası nədir?',
                'answer' => 'PayPal kimi başqa ödəniş provayderindən istifadə etsəniz, provayderin öz komissiyasına əlavə olaraq Shopify Basic planında 2%, Grow planında 1%, Advanced planında 0,6% tutur.',
            ],
            [
                'question' => 'Aylıq plan qiyməti daxildir?',
                'answer' => 'Xeyr. Kalkulyator hər sifarişdəki komissiyaları göstərir. Plan üzrə hər sifarişə düşən xərci görmək üçün aylıq plan qiymətini sifarişlərin sayına bölün.',
            ],
        ],
        'fields' => [
            'price' => 'Məhsulun qiyməti',
            'shipping' => 'Tutulan çatdırılma haqqı',
            'costs' => 'Xərcləriniz',
        ],
        'labels' => [
            'order_total' => 'Sifarişin cəmi',
            'total_fees' => 'Ümumi komissiyalar',
            'of_order' => 'Sifarişin :percent',
            'costs' => 'Xərcləriniz',
            'profit' => 'Mənfəət',
            'margin' => 'Marja',
            'break_even' => 'Zərərsizlik qiyməti',
            'break_even_hint' => 'Zərər etmədən ən aşağı qiymət',
            'card_fee' => 'Kart komissiyası',
            'third_party_fee' => 'Üçüncü tərəf komissiyası',
            'paypal_fee' => 'PayPal komissiyası',
            'gateway_note' => 'Ödəniş provayderinizin öz komissiyaları daxil deyil.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay Komissiya Kalkulyatoru',
        'title' => 'eBay Komissiya Kalkulyatoru - Yekun Dəyər Komissiyası və Mənfəət',
        'description' => 'eBay yekun dəyər komissiyalarını, sifariş başına komissiyanı və Promoted Listings xərclərini hesablayın, mənfəətinizi və zərərsizlik qiymətini görün.',
        'faq' => [
            [
                'question' => 'eBay yekun dəyər komissiyası nə qədərdir?',
                'answer' => 'ABŞ-da əksər kateqoriyalar üçün alıcının ödədiyi ümumi məbləğin 7 500 $-a qədər olan hissəsinə 13,6%, ondan yuxarı hissəsinə isə 2,35% təşkil edir. Bəzi kateqoriyalarda başqa tariflər var, ona görə tarifi dəyişə bilərsiniz.',
            ],
            [
                'question' => 'Sifariş başına komissiya nədir?',
                'answer' => '10 $ və ya daha az olan sifarişlər üçün 0,30 $, daha böyük sifarişlər üçün 0,40 $.',
            ],
            [
                'question' => 'Promoted Listings necə hesablanır?',
                'answer' => 'Reklam tarifinizi daxil edin. Kalkulyator onu sifarişin ümumi məbləğindən tutur, irəli çəkilən satış da məhz belə hesablanır.',
            ],
            [
                'question' => 'Satış vergisi daxildirmi?',
                'answer' => 'Xeyr. eBay yığdığı satış vergisindən də yekun dəyər komissiyası tutur, ona görə real komissiyanız bir qədər yüksək ola bilər.',
            ],
        ],
        'fields' => [
            'price' => 'Məhsulun qiyməti',
            'shipping' => 'Tutulan çatdırılma haqqı',
            'costs' => 'Xərcləriniz',
        ],
        'labels' => [
            'order_total' => 'Sifarişin ümumi məbləği',
            'total_fees' => 'Ümumi komissiyalar',
            'of_order' => 'Sifarişin :percent',
            'costs' => 'Xərcləriniz',
            'profit' => 'Mənfəət',
            'margin' => 'Marja',
            'break_even' => 'Zərərsizlik qiyməti',
            'break_even_hint' => 'Zərər etmədən ən aşağı qiymət',
            'final_value_fee' => 'Yekun dəyər komissiyası',
            'per_order_fee' => 'Sifariş başına komissiya',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal Komissiya Kalkulyatoru',
        'title' => 'PayPal Komissiya Kalkulyatoru - Komissiyalar və nə qədər tələb etməli',
        'description' => 'PayPal-ın ödənişdən nə qədər tutduğunu və komissiyalardan sonra dəqiq məbləği almaq üçün nə qədər tələb etməli olduğunuzu görün.',
        'faq' => [
            [
                'question' => 'PayPal nə qədər komissiya tutur?',
                'answer' => 'ABŞ-da PayPal Checkout ödənişləri 3,49% + 0,49 $, kart ödənişləri 2,99% + 0,49 $, mal və xidmət ödənişləri isə 2,99% təşkil edir. Beynəlxalq ödənişlərə 1,5% əlavə olunur.',
            ],
            [
                'question' => 'Dəqiq məbləği necə ala bilərəm?',
                'answer' => '"Tələb ediləcək məbləğ" seçimini seçin və almaq istədiyiniz məbləği daxil edin. Kalkulyator komissiyalar çıxıldıqdan sonra həmin məbləği almaq üçün tələb etməli olduğunuz məbləği tapır.',
            ],
            [
                'question' => 'Hansı ödəniş növünü seçməliyəm?',
                'answer' => 'PayPal Checkout saytınızdakı PayPal düyməsi vasitəsilə ödənişlər üçün, kartla ödəniş PayPal üzərindən ödənilən kartlar üçün, mallar və xidmətlər isə PayPal hesabından sizə göndərilən ödənişlər üçündür.',
            ],
        ],
        'fields' => [
            'amount' => 'Ödəniş məbləği',
            'target' => 'Almaq istədiyiniz məbləğ',
        ],
        'labels' => [
            'payment' => 'Ödəniş',
            'fee' => 'PayPal komissiyası',
            'you_receive' => 'Siz alırsınız',
            'request' => 'Tələb ediləcək məbləğ',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Mənfəət marjası kalkulyatoru',
        'title' => 'Mənfəət marjası kalkulyatoru - Marja, əlavə qiymət və satış qiyməti',
        'description' => 'Maya dəyəri və qiymətdən mənfəəti, marjanı və əlavə qiyməti hesablayın və ya hədəf marja və ya əlavə qiymət üçün satış qiymətini tapın.',
        'faq' => [
            [
                'question' => 'Marja ilə əlavə qiymət (markup) arasında fərq nədir?',
                'answer' => 'Marja mənfəətin satış qiymətindəki payıdır. Əlavə qiymət (markup) isə mənfəətin maya dəyərindəki payıdır. 40 $-a başa gələn və 100 $-a satılan məhsulun marjası 60%, əlavə qiyməti isə 150%-dir.',
            ],
            [
                'question' => 'Hədəf marja üçün qiyməti necə tapa bilərəm?',
                'answer' => '"Marjadan qiymət" seçimini seçin, maya dəyərini və istədiyiniz marjanı daxil edin. Qiymət = maya dəyəri ÷ (1 − marja) düsturu ilə hesablanır.',
            ],
            [
                'question' => 'Marja niyə 100% ola bilməz?',
                'answer' => '100% marja məhsulun maya dəyərinin sıfır olması deməkdir, buna görə real maya dəyərindən heç bir qiymətlə ona çatmaq mümkün deyil.',
            ],
        ],
        'fields' => [
            'cost' => 'Maya dəyəri',
            'price' => 'Satış qiyməti',
            'margin' => 'Hədəf marja',
            'markup' => 'Hədəf əlavə qiymət',
        ],
        'labels' => [
            'margin_too_high' => 'Marja 100%-dən az olmalıdır',
            'cost' => 'Maya dəyəri',
            'price' => 'Qiymət',
            'profit' => 'Mənfəət',
            'margin' => 'Marja',
            'markup' => 'Əlavə qiymət',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kredit kalkulyatoru',
        'title' => 'Kredit kalkulyatoru - aylıq ödəniş, faiz və ödəmə müddəti',
        'description' => 'Kreditin aylıq ödənişini, ümumi faizini və ümumi dəyərini hesablayın, əlavə ödənişlərin onu necə qısaltdığını görün.',
        'faq' => [
            [
                'question' => 'Aylıq ödəniş necə hesablanır?',
                'answer' => 'Standart amortizasiya düsturundan istifadə olunur: ödəniş = P × r ÷ (1 − (1 + r)^−n), burada P kredit məbləği, r aylıq faiz dərəcəsi (illik faiz ÷ 12), n isə ay sayıdır.',
            ],
            [
                'question' => 'Əlavə aylıq ödəniş nəyi dəyişir?',
                'answer' => 'Hər əlavə məbləğ birbaşa əsas borca gedir, buna görə hər ay daha az faiz yığılır. Kredit daha tez bitir və ümumilikdə daha az başa gəlir.',
            ],
            [
                'question' => 'Rüsumlar, sığorta və ya vergilər daxildirmi?',
                'answer' => 'Xeyr. Yalnız sabit faizlə əsas borc və faiz nəzərə alınır. Kredit rüsumlarını, sığortanı və ya əmlak vergilərini ayrıca əlavə edin.',
            ],
            [
                'question' => 'Faiz dərəcəsi 0% olarsa nə olur?',
                'answer' => 'Kredit məbləği sadəcə ay sayına bölünür və faiz hesablanmır.',
            ],
        ],
        'fields' => [
            'amount' => 'Kredit məbləği',
            'rate' => 'İllik faiz dərəcəsi',
            'term_years' => 'Kredit müddəti (il)',
            'term_months' => 'Kredit müddəti (ay)',
            'extra' => 'Əlavə aylıq ödəniş',
        ],
        'labels' => [
            'term_required' => 'Kredit müddətini ən azı 1 ay daxil edin',
            'term_too_long' => 'Kredit müddəti ən çox 100 il ola bilər',
            'monthly_payment' => 'Aylıq ödəniş',
            'includes_extra' => 'Daxildir: :amount əlavə',
            'total_interest' => 'Ümumi faiz',
            'of_total' => 'Ödənilən ümumi məbləğin :percent hissəsi',
            'interest_saved' => 'Faiz :amount azdır',
            'total_paid' => 'Ödənilən ümumi məbləğ',
            'payoff_time' => 'Ödəmə müddəti',
            'payments' => 'Aylıq ödəniş sayı: :count',
            'time_saved' => 'Daha tez: :time',
            'principal' => 'Kredit məbləği',
            'interest' => 'Faiz',
            'note' => 'Sabit faiz dərəcəsi, aylıq ödənişlər və rüsumların olmaması nəzərdə tutulur.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'İpoteka kalkulyatoru',
        'title' => 'İpoteka kalkulyatoru - vergi və sığorta ilə aylıq ödəniş',
        'description' => 'Evin qiymətinə, ilkin ödənişə, faizə və müddətə görə aylıq ipoteka ödənişinizi əmlak vergisi, sığorta və kondominium (HOA) ödənişləri ilə birlikdə hesablayın.',
        'faq' => [
            [
                'question' => 'Aylıq ödənişə nələr daxildir?',
                'answer' => 'Kreditin əsas borcu və faizi, üstəlik illik əmlak vergisinin və ev sığortasının on ikidə biri, həmçinin aylıq HOA ödənişləri varsa.',
            ],
            [
                'question' => 'Nə qədər ilkin ödəniş lazımdır?',
                'answer' => 'Bu, kreditorlardan və kredit növündən asılıdır. 20% geniş yayılıb, çünki adətən özəl ipoteka sığortasından (PMI) yayınmağa imkan verir, lakin bir çox kreditlər daha azını qəbul edir.',
            ],
            [
                'question' => 'PMI daxildirmi?',
                'answer' => 'Xeyr. İlkin ödənişiniz 20%-dən azdırsa, kreditor PMI əlavə edə bilər. Onu daxil etmək üçün illik məbləği ev sığortası sahəsinə əlavə edin.',
            ],
            [
                'question' => 'Dəyişkən faizli ipotekalar üçün işləyirmi?',
                'answer' => 'Sabit faiz dərəcəsini bütün müddət üçün qəbul edir. Dəyişkən faizli ipoteka üçün yalnız cari faiz dərəcəsinə uyğun ödənişi göstərir.',
            ],
        ],
        'fields' => [
            'price' => 'Evin qiyməti',
            'down_payment' => 'İlkin ödəniş',
            'rate' => 'İllik faiz dərəcəsi',
            'term_years' => 'Kreditin müddəti (il)',
            'property_tax' => 'İllik əmlak vergisi',
            'insurance' => 'İllik ev sığortası',
            'hoa' => 'Aylıq HOA haqqı',
        ],
        'labels' => [
            'down_payment_too_high' => 'İlkin ödəniş ən çox 100% ola bilər',
            'term_required' => 'Kreditin müddətini ən azı 1 il daxil edin',
            'monthly_payment' => 'Aylıq ödəniş',
            'principal_interest' => 'Əsas borc və faiz',
            'of_payment' => ':percent ödənişin payıdır',
            'loan_amount' => 'Kredit məbləği',
            'down_payment_amount' => ':amount ilkin ödəniş',
            'total_interest' => 'Ümumi faiz',
            'over_term' => 'Cəmi :count aylıq ödəniş üzrə',
            'property_tax' => 'Əmlak vergisi',
            'insurance' => 'Ev sığortası',
            'hoa' => 'HOA haqqı',
            'taxes_fees' => 'Vergilər, sığorta və HOA',
            'note' => 'Sabit faiz dərəcəsi qəbul edilir. PMI və bağlanış xərcləri daxil deyil.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Mürəkkəb faiz kalkulyatoru',
        'title' => 'Mürəkkəb faiz kalkulyatoru - əmanət və investisiya artımı',
        'description' => 'İlkin məbləğin və aylıq əlavələrin mürəkkəb faizlə necə artdığını görün: illik, rüblük, aylıq və ya gündəlik hesablanma ilə.',
        'faq' => [
            [
                'question' => 'Mürəkkəb faiz nədir?',
                'answer' => 'Balansınıza əlavə olunan və sonra özü də faiz gətirən faizdir. Zamanla faizin faizi depozitlərdən daha sürətlə artır.',
            ],
            [
                'question' => 'Hesablanma tezliyi nəyi dəyişir?',
                'answer' => 'Faizin nə qədər tez-tez əlavə olunmasını. Nə qədər tez əlavə olunarsa, eyni faiz dərəcəsində bir o qədər çox qazanırsınız: aylıq hesablanan 7% illik effektiv 7,23% edir.',
            ],
            [
                'question' => 'Əlavələr nə vaxt edilir?',
                'answer' => 'Hər ayın sonunda. Hər əlavə qalan aylar üçün faiz qazanır.',
            ],
            [
                'question' => 'Vergilər və ya inflyasiya nəzərə alınır?',
                'answer' => 'Xeyr. Nəticə vergilərdən, komissiyalardan və inflyasiyadan əvvəlki balansdır.',
            ],
        ],
        'fields' => [
            'principal' => 'İlkin məbləğ',
            'contribution' => 'Aylıq əlavə',
            'rate' => 'İllik faiz dərəcəsi',
            'years' => 'İllər',
        ],
        'labels' => [
            'years_too_long' => 'Ən çox 100 il daxil edin',
            'final_balance' => 'Yekun balans',
            'interest_earned' => 'Qazanılan faiz',
            'of_balance' => 'Yekun balansın :percent hissəsi',
            'total_contributions' => 'Cəmi əlavə edilən məbləğ',
            'effective_rate' => 'Effektiv illik faiz dərəcəsi',
            'effective_rate_hint' => 'Mürəkkəb faiz nəzərə alınmaqla dərəcə',
            'principal' => 'Başlanğıc məbləğ',
            'contributions' => 'Aylıq əlavə ödənişlər',
            'interest' => 'Faiz',
            'note' => 'Əlavə ödənişlər hər ayın sonunda edilir. Vergilər, komissiyalar və inflyasiya nəzərə alınmır.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Yığım məqsədi kalkulyatoru',
        'title' => 'Yığım məqsədi kalkulyatoru - hər ay nə qədər yığmalı',
        'description' => 'Son tarixə qədər yığım məqsədinə çatmaq üçün hər ay nə qədər yığmalı olduğunuzu, mövcud yığımınızı və onun qazandırdığı faizi nəzərə alaraq hesablayın.',
        'faq' => [
            [
                'question' => 'Aylıq depozit necə hesablanır?',
                'answer' => 'Mövcud yığımınız son tarixə qədər faizlə artır. Kalkulyator məqsədin qalan hissəsini, həmin depozitlərin qazandırdığı faiz də daxil olmaqla, ödəyən bərabər aylıq depoziti tapır.',
            ],
            [
                'question' => 'Faiz yoxdursa nə etməli?',
                'answer' => '0% daxil edin. Onda aylıq depozit hələ lazım olan məbləğin ay sayına bölünməsinə bərabər olur.',
            ],
            [
                'question' => 'Aylıq depozit niyə 0-dır?',
                'answer' => 'Mövcud yığımınız qazandığı faizlə özü-özünə məqsədə çatır, ona görə depozit lazım deyil.',
            ],
        ],
        'fields' => [
            'goal' => 'Yığım məqsədi',
            'current' => 'Mövcud yığım',
            'rate' => 'İllik faiz dərəcəsi',
            'years' => 'Məqsədə çatmaq üçün il sayı',
        ],
        'labels' => [
            'years_required' => 'Ən azı 1 il daxil edin',
            'years_too_long' => 'Ən çoxu 100 il daxil edin',
            'monthly_deposit' => 'Aylıq depozit',
            'for_months' => ':count ay üçün',
            'total_deposits' => 'Cəmi depozitlər',
            'interest_earned' => 'Qazanılan faiz',
            'final_balance' => 'Yekun balans',
            'reached_without_deposits' => 'Mövcud yığımınız məqsədə özü çatır',
            'current' => 'Mövcud yığım',
            'deposits' => 'Aylıq depozitlər',
            'interest' => 'Faiz',
            'note' => 'Faiz hər ay mürəkkəb hesablanır, depozitlər isə hər ayın sonunda edilir.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI kalkulyatoru',
        'title' => 'ROI kalkulyatoru - investisiya gəliri və illik ROI',
        'description' => 'İnvestisiya edilən məbləğ, geri qayıdan məbləğ və saxlama müddətinə əsasən investisiya gəlirini, qazancı və ya zərəri və illik ROI-ni hesablayın.',
        'faq' => [
            [
                'question' => 'ROI necə hesablanır?',
                'answer' => 'ROI = (geri qayıdan məbləğ − investisiya edilən məbləğ) ÷ investisiya edilən məbləğ. 15 000 geri qaytaran 10 000 investisiyanın ROI-si 50%-dir.',
            ],
            [
                'question' => 'İllik ROI nədir?',
                'answer' => 'Eyni nəticəni verən illik artım dərəcəsidir, CAGR də adlanır: (geri qayıdan ÷ investisiya edilən)^(1 ÷ il) − 1. Bu, müxtəlif müddətə saxlanılan investisiyaları müqayisə etməyə imkan verir.',
            ],
            [
                'question' => 'ROI mənfi ola bilərmi?',
                'answer' => 'Bəli. Əgər qaytardığınız məbləğ qoyduğunuzdan azdırsa, ROI mənfi olur və itirdiyiniz payı göstərir.',
            ],
        ],
        'fields' => [
            'invested' => 'İnvestisiya məbləği',
            'returned' => 'Qaytarılan məbləğ',
            'years' => 'Saxlanma müddəti (il)',
        ],
        'labels' => [
            'invested_required' => 'İnvestisiya məbləğini daxil edin',
            'roi' => 'ROI',
            'gain' => 'Qazanc',
            'annualized_roi' => 'İllik ROI',
            'annualized_hint' => 'Görmək üçün saxlanma müddətini (il) daxil edin',
            'multiple' => 'Pul çarpanı',
            'returned' => 'Qaytarılan məbləğ',
            'invested' => 'İnvestisiya məbləği',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtual Piano',
        'title' => 'Virtual Piano - Klaviaturanızla Onlayn Piano Çalın',
        'description' => 'Brauzerinizdə siçan, toxunma, kompüter klaviaturası və ya MIDI klaviatura ilə piano çalın və çaldığınız hər notun və akkordun adını görün.',
        'faq' => [
            [
                'question' => 'Piano üçün hansı kompüter düymələrindən istifadə olunur?',
                'answer' => 'A, S, D, F, G, H, J, K, L və ; ağ klavişləri, W, E, T, Y, U, O və P isə qara klavişləri çalır. Z və X oktavanı aşağı və yuxarı keçirir.',
            ],
            [
                'question' => 'Niyə bəzi akkordlar kompüter klaviaturamda səslənmir?',
                'answer' => 'Bir çox kompüter klaviaturası eyni anda üç və ya daha çox düymənin bəzi kombinasiyalarını aşkar edə bilmir. Toxunma və ya MIDI klaviaturada belə məhdudiyyət yoxdur.',
            ],
            [
                'question' => 'Real rəqəmsal piano qoşa bilərəmmi?',
                'answer' => 'Bəli, əgər onda USB və ya Bluetooth MIDI varsa və brauzeriniz Web MIDI dəstəkləyirsə, məsələn, Chrome, Edge və Firefox. Brauzer dəstəkləmirsə, qoşulma düyməsi gizlədilir.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piano klaviaturası',
            'playing' => 'Siz çalırsınız',
            'octave' => 'Kompüter düymələri buradan başlayır',
            'octave_down' => 'Bir oktava aşağı',
            'octave_up' => 'Bir oktava yuxarı',
            'connect_midi' => 'MIDI klaviatura qoş',
            'midi_connected' => 'Qoşuldu: :name',
            'midi_none' => 'MIDI klaviatura tapılmadı. Birini qoşun, avtomatik qoşulacaq.',
            'midi_denied' => 'Brauzer MIDI girişini blokladı. Sayt ayarlarında icazə verin və yenidən cəhd edin.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Piano Akkord Axtarıcı',
        'title' => 'Piano Akkord Axtarıcı - Akkordlar, Notlar və Çevrilmələr',
        'description' => 'İstənilən akkordun hansı piano klavişlərindən ibarət olduğunu görün. Notları, akkord işarəsini və səsi almaq üçün kök notu, akkord növünü və çevrilməni seçin.',
        'faq' => [
            [
                'question' => 'Çevrilmə nədir?',
                'answer' => 'Eyni akkordun altında fərqli not olması. Do major əsas vəziyyətdə C–E–G, birinci çevrilmədə E–G–C, ikinci çevrilmədə G–C–E olur.',
            ],
            [
                'question' => 'C/E yazılışındakı çərtmə nə deməkdir?',
                'answer' => 'Çərtmədən sonrakı hərf ən aşağı notdur. C/E altında E olan Do major akkordudur, yəni onun birinci çevrilməsidir.',
            ],
            [
                'question' => 'Niyə qara klavişə bir akkordda D♭, digərində C♯ deyilir?',
                'answer' => 'Bu eyni klavişdir. Ad akkorddan asılıdır, çünki hər akkord notu öz hərfindən istifadə edir. Axtarıcı ən az diyez və bemol tələb edən kök adını seçir.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piano klaviaturası',
            'inversion_missing' => 'Bu akkordun burada 3-cü çevrilməsi yoxdur, ona görə 2-ci çevrilmə göstərilir.',
            'play_chord' => 'Akkordu çal',
            'play_notes' => 'Notları tək-tək çal',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Piano Gam Axtarıcı',
        'title' => 'Piano Gam Axtarıcı - Gamlar, Notlar və Barmaq Düzülüşü',
        'description' => 'Pianoda major, minor, pentatonik, blyuz və modal gamların klavişlərini, notlarını və barmaq nömrələrini görün və hər birinin səsini dinləyin.',
        'faq' => [
            [
                'question' => 'Barmaq nömrələri nə deməkdir?',
                'answer' => 'Hər iki əldə say baş barmaqdan başlayır: 1 baş barmaq, 2 şəhadət barmağı, 3 orta barmaq, 4 adsız barmaq, 5 isə çingənə barmaqdır.',
            ],
            [
                'question' => 'Yeganə düzgün barmaq düzülüşü budurmu?',
                'answer' => 'Xeyr. Bu, bir oktava yuxarı qalxmaq üçün geniş öyrədilən düzülüşdür; aşağı enmək üçün tərsinə çalın. Müəllimlər və kitablar bəzi gamlarda fərqlənir, daha uzun keçidlərdə isə üst notda barmaq dəyişir.',
            ],
            [
                'question' => 'Minor gamlar arasında fərq nədir?',
                'answer' => 'Təbii minor öz açar işarələrinin notlarından istifadə edir. Harmonik minor 7-ci notu yüksəldir. Melodik minor 6-cı və 7-ci notları yüksəldir; ənənəvi olaraq yuxarı qalxarkən belə, aşağı enərkən təbii minor kimi çalınır. Burada hər iki istiqamətdə eyni çalınır.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piano klaviaturası',
            'notes' => 'Notlar',
            'degrees' => 'Pillələr',
            'finger_numbers' => '1 - baş barmaq, 5 isə çinqıldaq barmaqdır.',
            'no_fingering' => 'Barmaq nömrələri major, təbii minor və harmonik minor qamları üçün göstərilir.',
            'play_scale' => 'Qamı çal',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Piano Not Məşqçisi',
        'title' => 'Piano Not Məşqçisi - Not Oxumağı Məşq Edin',
        'description' => 'Piano notlarını oxumağı öyrənin. Sol və ya fa açarlı not xəttində notu görün, düyməsini basın və dəqiqliyinizi və seriyanızı izləyin.',
        'faq' => [
            [
                'question' => 'Xal necə hesablanır?',
                'answer' => 'Yalnız hər notda ilk cəhdiniz sayılır. İpucundan istifadə səhv sayılır, notu keçmək isə xalı dəyişmir.',
            ],
            [
                'question' => 'Oktava vacibdirmi?',
                'answer' => 'Bəli. Not xəttindəki hər yer dəqiq bir düyməyə uyğundur, ona görə başqa oktavadakı düzgün hərf səhv sayılır. Yol tapmağınıza kömək üçün klaviaturadakı hər Do notu qeyd olunub.',
            ],
            [
                'question' => 'Cavabı öz pianomda verə bilərəmmi?',
                'answer' => 'Bəli, bunu dəstəkləyən brauzerdə (məsələn, Chrome, Edge və ya Firefox) MIDI ilə qoşulmuş rəqəmsal pianonuzla edə bilərsiniz.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Piano klaviaturası',
            'staff' => 'Oxumaq üçün bir not olan not xətti',
            'prompt' => 'Bu not hansı düymədir?',
            'correct_answer' => 'Düzdür, bu :note notudur',
            'wrong_answer' => 'Bu :note idi. Yenidən cəhd edin.',
            'score' => 'İlk cəhd',
            'accuracy' => 'Dəqiqlik',
            'streak' => 'Seriya',
            'best_streak' => 'Ən yaxşı seriya',
            'hint' => 'Düyməni göstər',
            'skip' => 'Keç',
            'reset' => 'Yenidən başla',
            'connect_midi' => 'MIDI klaviaturasını qoş',
            'midi_connected' => 'Qoşuldu: :name',
            'midi_none' => 'MIDI klaviaturası tapılmadı. Birini qoşun, özü qoşulacaq.',
            'midi_denied' => 'Brauzer MIDI girişini blokladı. Saytın parametrlərində icazə verin və yenidən cəhd edin.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Onlayn Metronom - Tap Tempo ilə Pulsuz BPM Klik',
        'description' => '30-dan 250 BPM-ə qədər onlayn metronomla vurğulu birinci vuruş, bölgülər və tap tempo ilə ritmi dəqiq saxlayın.',
        'faq' => [
            [
                'question' => 'BPM nə deməkdir?',
                'answer' => 'Dəqiqədəki vuruş sayı. 60 BPM-də hər saniyə bir vuruş, 120 BPM-də isə iki vuruş olur.',
            ],
            [
                'question' => 'Mahnının temposunu necə tapa bilərəm?',
                'answer' => 'Hər vuruşda Tap düyməsini basın. Bir neçə toxunuşdan sonra metronom orta tempi göstərir. Yenidən başlamaq üçün iki saniyə gözləyin.',
            ],
            [
                'question' => 'Hansı tempdə məşq etməliyəm?',
                'answer' => 'Səhv etmədiyiniz sürətdən başlayın, yavaş görünsə belə. Parçanı ardıcıl bir neçə dəfə təmiz çala bildikdən sonra tempi 2-5 BPM artırın.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM yavaş',
            'faster' => '1 BPM sürətli',
            'start' => 'Başlat',
            'stop' => 'Dayandır',
            'tap' => 'Tempoya toxun',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Faiz kalkulyatoru',
        'title' => 'Faiz kalkulyatoru - Ədədin faizi, artım və endirim',
        'description' => 'Ədədin faizini, bir ədədin digərinin neçə faizi olduğunu, faiz dəyişikliyini və ya endirim və ya artımdan sonrakı qiyməti hesablayın.',
        'faq' => [
            [
                'question' => 'Ədədin faizini necə hesablamaq olar?',
                'answer' => 'Ədədi faizə vurub 100-ə bölün. 150-nin 20%-i 150 × 20 ÷ 100 = 30-dur.',
            ],
            [
                'question' => 'Faiz artımını necə hesablamaq olar?',
                'answer' => 'Yeni ədəddən köhnə ədədi çıxın, köhnə ədədə bölün və 100-ə vurun. 80-dən 100-ə artım (100 − 80) ÷ 80 × 100 = 25%-dir.',
            ],
            [
                'question' => 'Niyə 20% artımdan sonra 20% azalma əvvəlki ədədə qaytarmır?',
                'answer' => 'Hər faiz fərqli ədəddən götürülür. 100 üstəgəl 20% 120 edir, 120-nin 20%-i isə 24-dür, nəticədə 96 alınır.',
            ],
        ],
        'fields' => [
            'percent' => 'Faiz',
            'number' => 'Ədəd',
            'part' => 'Hissə',
            'whole' => 'Bütöv',
            'from_value' => 'Köhnə ədəd',
            'to_value' => 'Yeni ədəd',
        ],
        'labels' => [
            'result' => 'Nəticə',
            'remaining' => 'Qalıq',
            'increase' => 'Artım',
            'decrease' => 'Azalma',
            'difference' => 'Fərq',
            'added' => 'Əlavə olunan',
            'saved' => 'Çıxılan',
            'percent' => 'Faiz',
            'number' => 'Ədəd',
            'part' => 'Hissə',
            'whole' => 'Bütöv',
            'from_value' => 'Köhnə ədəd',
            'to_value' => 'Yeni ədəd',
            'formula' => 'Düstur',
            'whole_required' => 'Bütöv 0 ola bilməz',
            'from_required' => 'Köhnə ədəd 0 ola bilməz',
        ],
    ],

    'age-calculator' => [
        'name' => 'Yaş kalkulyatoru',
        'title' => 'Yaş kalkulyatoru - İl, ay və gün üzrə dəqiq yaş',
        'description' => 'Doğum tarixinizə görə dəqiq yaşınızı il, ay və gün ilə, həmçinin yaşadığınız ümumi gün sayını və növbəti ad gününə qalan vaxtı öyrənin.',
        'faq' => [
            [
                'question' => 'Yaş necə hesablanır?',
                'answer' => 'Doğum tarixindən bəri tam illər, sonra tam aylar, sonra isə qalan günlər sayılır. Uzun illər və ayların müxtəlif uzunluğu nəzərə alınır.',
            ],
            [
                'question' => 'Başqa bir tarixə görə yaşımı öyrənə bilərəmmi?',
                'answer' => 'Bəli. İkinci tarixi doğum tarixindən sonrakı istənilən günə, keçmişə və ya gələcəyə dəyişin.',
            ],
            [
                'question' => 'Əgər 29 fevralda doğulmuşamsa?',
                'answer' => '29 fevralı olmayan illərdə bu kalkulyator ad gününüzü 28 fevral hesab edir.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Doğum tarixi',
            'on_date' => 'Bu tarixə olan yaş',
        ],
        'labels' => [
            'age' => 'Yaş',
            'next_birthday' => 'Növbəti ad gününə qalan vaxt',
            'born_on' => 'Doğum tarixi',
            'total_months' => 'Cəmi ay',
            'total_weeks' => 'Cəmi həftə',
            'total_days' => 'Cəmi gün',
            'total_hours' => 'Cəmi saat',
            'next_age' => 'Növbəti ad günündəki yaş',
            'date_required' => 'Hər iki tarixi daxil edin',
            'birth_after' => 'Doğum tarixi digər tarixdən əvvəl olmalıdır',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI kalkulyatoru',
        'title' => 'BMI kalkulyatoru - Bədən kütlə indeksi kq və ya funtla',
        'description' => 'Boy və çəkinizə görə bədən kütlə indeksinizi (BMI) hesablayın, kateqoriyasını görün və boyunuza uyğun sağlam çəki aralığını tapın.',
        'faq' => [
            [
                'question' => 'BMI necə hesablanır?',
                'answer' => 'BMI kiloqramla çəkinizin metrlə boyunuzun kvadratına bölünməsidir. 65 kq və 1,70 m üçün nəticə 65 ÷ (1,70 × 1,70) = 22,5 olur.',
            ],
            [
                'question' => 'Hansı kateqoriyaları seçməliyəm?',
                'answer' => 'ÜST kateqoriyaları beynəlxalq səviyyədə istifadə olunur. Asiya-Sakit okean kateqoriyalarında artıq çəki 23-dən, piylənmə isə 25-dən başlayır, çünki bir çox Asiya əhalisində sağlamlıq riskləri daha aşağı BMI-də yaranır.',
            ],
            [
                'question' => 'BMI hamı üçün dəqiqdir?',
                'answer' => 'Xeyr. O, əzələni yağdan ayırd edə bilmir, buna görə idmançılar və yaşlı insanlar üçün yanıldıcı ola bilər. Hamiləlik üçün nəzərdə tutulmayıb, uşaqlar üçün isə yaşa və cinsə uyğun cədvəllər lazımdır. Sağlamlığınızı düzgün qiymətləndirməyi həkim bacarır.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Boy (sm)',
            'weight_kg' => 'Çəki (kq)',
            'height_ft' => 'Boy (fut)',
            'height_in' => 'Boy (düym)',
            'weight_lb' => 'Çəki (funt)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Sağlam çəki aralığı',
            'for_your_height' => 'boyunuza görə',
            'underweight' => 'Çəki çatışmazlığı',
            'healthy' => 'Sağlam çəki',
            'overweight' => 'Artıq çəki',
            'obese' => 'Piylənmə',
            'size_required' => 'Boyunuzu və çəkinizi daxil edin',
            'height_unlikely' => 'Boyu yoxlayın. O, 50 ilə 300 sm arasında olmalıdır',
            'note' => 'Yalnız yetkinlər üçündür. BMI skrininq göstəricisidir, diaqnoz deyil.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Şəkil kəsici',
        'title' => 'Şəkilləri onlayn kəsin - Pulsuz foto kəsici',
        'description' => 'JPG, PNG və ya WebP şəklini çərçivəni sürükləməklə kəsin: kvadrat, 16:9 və 4:5 kimi sabit nisbətlər və ya piksellə dəqiq ölçü seçə bilərsiniz. Brauzerinizdə işləyir.',
        'faq' => [
            [
                'question' => 'Dəqiq ölçüyə necə kəsə bilərəm?',
                'answer' => 'Eni və hündürlüyü piksellə daxil edin, sonra qutunu saxlamaq istədiyiniz hissənin üzərinə sürüşdürün.',
            ],
            [
                'question' => 'Kəsmək keyfiyyəti azaldırmı?',
                'answer' => 'Saxladığınız hissənin ölçüsü dəyişdirilmir. PNG itkisiz qalır, JPG və ya WebP isə yüksək keyfiyyətlə yenidən saxlanılır.',
            ],
            [
                'question' => 'Şəklim yüklənir?',
                'answer' => 'Xeyr. Şəkil brauzerinizdə kəsilir və heç vaxt cihazınızı tərk etmir.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Kəsmə sahəsi: sürüşdürün və ya hərəkət etdirmək üçün ox düymələrindən istifadə edin',
            'unsupported' => 'Brauzeriniz bu şəkli aça bilmir. PNG, JPG, GIF və ya WebP faylı sınayın',
            'original_size' => 'əvvəl :size idi',
        ],
    ],

    'password-generator' => [
        'name' => 'Parol generatoru',
        'title' => 'Güclü parol generatoru - təsadüfi və təhlükəsiz',
        'description' => 'Güclü təsadüfi parollar yaradın. Uzunluğu və böyük hərflərin, kiçik hərflərin, rəqəmlərin və simvolların istifadə olunub-olunmayacağını seçin. Brauzerinizdə yaradılır.',
        'faq' => [
            [
                'question' => 'Parol nə qədər uzun olmalıdır?',
                'answer' => 'Ən azı 12 simvol, vacib hesablar üçün isə 16 və daha çox istifadə edin. Əlavə uzunluq əlavə simvollardan daha çox möhkəmlik verir.',
            ],
            [
                'question' => 'Bu parolları istifadə etmək təhlükəsizdirmi?',
                'answer' => 'Bəli. Onlar brauzerinizin kriptoqrafik təsadüfi generatorundan gəlir, heç vaxt göndərilmir və saxlanılmır. İstifadə etdiyiniz parolu parol menecerində saxlayın.',
            ],
            [
                'question' => 'Bənzər simvollar nədir?',
                'answer' => 'Asanlıqla qarışdırıla bilən simvollar: I, l və 1, həmçinin O, o və 0. Parolu kimsə əllə oxumalı və ya yazmalıdırsa, onları çıxarın.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Ən azı bir simvol növünü aktiv edin',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum generatoru',
        'title' => 'Lorem Ipsum generatoru - yer tutucu mətn',
        'description' => 'Lorem ipsum yer tutucu mətnini abzas, cümlə və ya söz üzrə düz mətn kimi və ya HTML abzas teqləri ilə yaradın.',
        'faq' => [
            [
                'question' => 'Lorem ipsum nədir?',
                'answer' => 'Real mətn hazır olana qədər dizaynı doldurmaq üçün istifadə olunan qarışdırılmış latın mətni. O, Siseronun eramızdan əvvəl 45-ci ilə aid əsərinə əsaslanır.',
            ],
            [
                'question' => 'Niyə real mətndən istifadə etməyək?',
                'answer' => 'Oxunaqlı mətn diqqəti öz mənasına çəkir. Yer tutucu mətn isə insanlara dizaynı, şriftləri və boşluqları qiymətləndirməyə imkan verir.',
            ],
            [
                'question' => 'HTML kimi ala bilərəmmi?',
                'answer' => 'Bəli. Hər abzası <p> teqlərinə almaq üçün HTML teqləri seçimini aktiv edin.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Mətn fərqi yoxlayıcısı',
        'title' => 'Mətn fərqi - iki mətni onlayn müqayisə edin',
        'description' => 'İki mətni müqayisə edin və nəyin əlavə edildiyini, silindiyini və ya dəyişdiyini sətir-sətir və söz-söz görün. Mətniniz brauzerinizdə qalır.',
        'faq' => [
            [
                'question' => 'Rənglər nə deməkdir?',
                'answer' => 'Qırmızı sətirlər yalnız orijinal mətndə, yaşıl sətirlər isə yalnız dəyişdirilmiş mətndədir. Sətir daxilində fərqli olan sözlər daha qqabarıq vurğulanır.',
            ],
            [
                'question' => 'Boşluqlara və ya böyük hərflərə fikir verməyə bilərəmmi?',
                'answer' => 'Bəli. Boşluqları yox say və ya Böyük-kiçik hərfi yox say seçimini aktiv edin, yalnız bu cür fərqlənən sətirlər eyni sayılacaq.',
            ],
            [
                'question' => 'Kopyala mənə nə verir?',
                'answer' => 'Git və patch alətlərinin istifadə etdiyi birləşdirilmiş diff formatı: silinmiş sətirlər üçün −, əlavə edilmiş sətirlər üçün +.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Birinci versiyanı bura yapışdırın',
            'placeholder_changed' => 'İkinci versiyanı bura yapışdırın',
            'empty' => 'Fərqləri görmək üçün mətnin iki versiyasını yapışdırın.',
            'identical' => 'Mətnlər eynidir',
            'added' => 'Əlavə edilmiş sətirlər: :count',
            'removed' => 'Silinmiş sətirlər: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex Testeri',
        'title' => 'Regex Testeri - Requlyar ifadələri onlayn test edin',
        'description' => 'Requlyar ifadəni mətninizdə yoxlayın. Hər uyğunluğu mövqeyi və qrupları ilə vurğulanmış şəkildə görün və əvəzləməyə əvvəlcədən baxın.',
        'faq' => [
            [
                'question' => 'Hansı regex sintaksisindən istifadə edir?',
                'answer' => 'Brauzeriniz tərəfindən icra olunan JavaScript sintaksisindən. Əksər nümunələr PHP, Python və Java-da eyni işləyir, lakin lookbehind və adlandırılmış qruplar kimi bəzi xüsusiyyətlər fərqlənir.',
            ],
            [
                'question' => 'Əvəzləmədə qruplardan necə istifadə edim?',
                'answer' => 'Birinci qrup üçün $1, ikinci qrup üçün $2, adlandırılmış qrup üçün $<name>, bütün uyğunluq üçün isə $& yazın.',
            ],
            [
                'question' => 'Niyə nümunəmin çox uzun çəkdiyi deyilir?',
                'answer' => '(a+)+ kimi iç-içə təkrarlar mühərrikin çox sayda kombinasiyanı yoxlamasına səbəb ola bilər. Səhifə donmasın deyə test 2 saniyədən sonra dayandırılır.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'məs. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Axtarılacaq mətni yapışdırın',
            'placeholder_replacement' => 'məs. $1',
            'hint_pattern' => 'Ətrafında kəsr xətti olmadan yazın. Bayraqları yuxarıda seçin.',
            'hint_replacement' => 'İstəyə bağlıdır. Əvəzləmədən sonrakı mətni görmək üçün doldurun.',
            'empty' => 'Uyğunluqları görmək üçün nümunə daxil edin.',
            'match_count' => 'Uyğunluqlar: :count',
            'replaced' => 'Əvəzləmədən sonra',
            'too_slow' => 'Bu nümunə çox uzun çəkir. Onu sadələşdirin, məsələn, iç-içə təkrarları silin.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS və JavaScript Minifikatoru',
        'title' => 'HTML, CSS və JS Minifikatoru - Kodu onlayn kiçildin',
        'description' => 'HTML, CSS və ya JavaScript kodundan şərhləri və artıq boşluqları silin ki, səhifələr daha sürətli yüklənsin. Kod brauzerinizdə emal olunur.',
        'faq' => [
            [
                'question' => 'Minifikasiya kodumun işləməsini dəyişirmi?',
                'answer' => 'Xeyr. Bu alət yalnız brauzerlərin nəzərə almadığı şərhləri və boşluqları silir. Dəyişən adlarını dəyişmir və kodunuzu yenidən yazmır.',
            ],
            [
                'question' => 'Minifikasiya olunmuş kodu yenidən oxunaqlı hala gətirmək olar?',
                'answer' => 'Bəli, sətir keçidlərini və girintiləri yenidən əlavə etmək üçün Kod Gözəlləşdiricisindən istifadə edin. Şərhlər birdəfəlik silinir, ona görə orijinal faylı saxlayın.',
            ],
            [
                'question' => 'JavaScript nəticəsi niyə digər minifikatorlardakından böyükdür?',
                'answer' => 'Terser kimi build alətləri dəyişən adlarını da qısaldır və ifadələri yenidən yazır. Bu daha çox yer qazandırır, amma adlara əsaslanan kodu pozabilər.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Bu JavaScript kodunda sintaksis xətası var',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML Formatlayıcısı',
        'title' => 'YAML Formatlayıcısı və Yoxlayıcısı - Girintiləri onlayn düzəldin',
        'description' => 'YAML-ı vahid girintilərlə formatlayın, xətaları yoxlayın və açarlarını çeşidləyin. Şərhlər, dırnaqlar və rəqəmlər yazdığınız kimi qalır.',
        'faq' => [
            [
                'question' => 'Şərhlərim saxlanılır?',
                'answer' => 'Bəli. Şərhlər aid olduğu açarın və ya dəyərin yanında qalır. Boş sətirlər silinir.',
            ],
            [
                'question' => 'Formatlama dəyərlərimi dəyişirmi?',
                'answer' => 'Xeyr. 1.10, yes və 0o14 kimi dəyərlər olduğu kimi yazılır, dırnaqlı mətn isə dırnaqlı qalır.',
            ],
            [
                'question' => 'YAML niyə tab qəbul etmir?',
                'answer' => 'YAML standartı girinti üçün yalnız boşluğa icazə verir. Hər tabı boşluqlarla əvəz edin, sonra yenidən formatlayın.',
            ],
        ],
        'labels' => [
            'invalid' => 'Yanlış YAML',
            'comments_removed' => 'Bu faylda şərhləri saxlamaq mümkün olmadı',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron ifadəsi izahedicisi',
        'title' => 'Cron ifadəsi izahedicisi - Mənası və növbəti icra vaxtları',
        'description' => 'Cron cədvəlini yapışdırın, hər sahənin nə demək olduğunu və saat qurşağınızda növbəti icra vaxtlarını görün.',
        'faq' => [
            [
                'question' => 'Beş sahə nə deməkdir?',
                'answer' => 'Soldan sağa: dəqiqə, saat, ayın günü, ay və həftənin günü. Ulduz işarəsi hər dəyər deməkdir.',
            ],
            [
                'question' => '*/15 nə deməkdir?',
                'answer' => 'Ən aşağı dəyərdən başlayaraq hər 15 vahiddən bir. Dəqiqə sahəsində bu, saatın 0, 15, 30 və 45-ci dəqiqələri deməkdir.',
            ],
            [
                'question' => 'Tapşırığım niyə gözləmədiyim günlərdə işləyir?',
                'answer' => 'Həm ayın gününü, həm də həftənin gününü təyin etsəniz, cron yalnız hər ikisi uyğun gələndə deyil, onlardan biri uyğun gələndə işləyir.',
            ],
        ],
        'labels' => [
            'minute' => 'Dəqiqə',
            'hour' => 'Saat',
            'day' => 'Ayın günü',
            'month' => 'Ay',
            'weekday' => 'Həftənin günü',
            'every_minute' => 'hər dəqiqə',
            'every_hour' => 'hər saat',
            'every_day' => 'hər gün',
            'every_month' => 'hər ay',
            'every_weekday' => 'həftənin hər günü',
            'either_day' => 'Ayın günü və ya həftənin günü uyğun gələndə işləyir.',
            'next_runs' => 'Növbəti icralar',
            'never' => 'Bu cədvəl heç vaxt işləmir, çünki belə tarix mövcud deyil.',
            'five_fields' => 'Cron cədvəli 5 sahədən ibarət olmalıdır: ":line"',
            'seconds_field' => 'Bu, saniyə sahəsi olan cədvələ oxşayır. İlk sahəni silin və 5 sahədən istifadə edin: ":line"',
            'invalid_field' => 'Sahə :field: ":value" yanlışdır',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML Entity Kodlayıcı və Dekoder',
        'title' => 'HTML Entity Kodlayıcı və Dekoder - HTML-i onlayn escape edin',
        'description' => '<, > və & kimi simvolları HTML entity-lərinə çevirin ki, mətn kimi göstərilsin, yaxud entity-ləri yenidən adi simvollara çevirin.',
        'faq' => [
            [
                'question' => 'HTML-i nə vaxt kodlamaq lazımdır?',
                'answer' => 'Səhifənin kodu və ya xüsusi simvolları mətn kimi göstərməsini istəyəndə. Kodlaşdırma olmasa, brauzer <b> ifadəsini göstərmək əvəzinə teq kimi oxuyur.',
            ],
            [
                'question' => 'Hansı simvollar həmişə kodlanır?',
                'answer' => 'HTML-də mənası olan beş simvol: &, <, >, " və \'. Durğu işarələrini, simvolları və emojiləri də kodlamaq üçün seçimi aktiv edin.',
            ],
            [
                'question' => 'Kodlaşdırma istifadəçi daxiletməsini təhlükəsiz edirmi?',
                'answer' => 'Teqlər arasındakı mətn və dırnaqlı atributlar üçün təhlükəsizdir. Skriptlər, üslublar və ya keçidlər daxilində kifayət deyil, orada framework-ün öz escape mexanizmindən istifadə edin.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Təkrarlanan sətirləri sil',
        'title' => 'Təkrarlanan sətirləri onlayn sil - siyahını təmizlə',
        'description' => 'Siyahıdan təkrarlanan sətirləri silin, hər birinin birincisini ilkin sırada saxlayın. E-poçtlar, açar sözlər və loglar üçün faydalıdır.',
        'faq' => [
            [
                'question' => 'Sətrin hansı nüsxəsi saxlanılır?',
                'answer' => 'Birincisi. Qalan sətirlər eyni sırada qalır.',
            ],
            [
                'question' => 'Niyə eyni görünən iki sətir də saxlanılır?',
                'answer' => 'Onlar böyük hərflərlə və ya boşluqlarla fərqlənə bilər. Eyni saymaq üçün Registri nəzərə alma və Sətirləri kəs seçimlərini aktiv edin.',
            ],
            [
                'question' => 'Ölçü limiti varmı?',
                'answer' => 'Sabit limit yoxdur. Yüz minlərlə sətirdən ibarət siyahılar əksər kompüterlərdə işləyir, çünki hər şey brauzerinizdə icra olunur.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sətirləri sırala',
        'title' => 'Sətirləri əlifba sırası ilə onlayn sırala - A-dan Z-yə, uzunluq, təsadüfi',
        'description' => 'Siyahını əlifba sırasına salın, tərsinə çevirin, sətir uzunluğuna görə sıralayın və ya təsadüfi qarışdırın.',
        'faq' => [
            [
                'question' => 'Rəqəmlər necə sıralanır?',
                'answer' => 'Rəqəmləri dəyərinə görə sırala aktiv olanda "item 2" "item 10"-dan əvvəl gəlir. Rəqəm-rəqəm müqayisə üçün onu söndürün.',
            ],
            [
                'question' => 'Aksentli hərflər necə sıralanır?',
                'answer' => 'Saytı hansı dildə görürsünüzsə, həmin dilin əlifbasına görə, beləliklə é və ya ñ kimi hərflər doğma oxucunun gözlədiyi yerə düşür.',
            ],
            [
                'question' => 'Siyahını bir neçə dəfə qarışdıra bilərəmmi?',
                'answer' => 'Bəli. Başqa sıra seçin, sonra yenidən Qarışdır düyməsini basın və ya mətni redaktə edin, yeni təsadüfi sıra alacaqsınız.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Fancy mətn generatoru',
        'title' => 'Fancy mətn generatoru - kopyala-yapışdır şriftlər',
        'description' => 'Sadə mətni qalın, kursiv, əl yazısı, qotik və digər üslublara çevirin, sosial şəbəkə bioqrafiyalarına, paylaşımlara və çatlara kopyalayın.',
        'faq' => [
            [
                'question' => 'Bunlar real şriftlərdir?',
                'answer' => 'Xeyr. Bunlar üslublu hərflərə bənzəyən xüsusi Unicode simvollarıdır, ona görə harada yapışdırsanız görünüşünü saxlayırlar.',
            ],
            [
                'question' => 'Niyə boş qutular görürəm?',
                'answer' => 'Cihazda və ya tətbiqdə bu simvolları olan şrift yoxdur. Başqa üslub sınayın, qalın və kursiv ən çox yerdə işləyir.',
            ],
            [
                'question' => 'Hər hansı çatışmazlıqları var?',
                'answer' => 'Ekran oxuyucuları bu hərfləri keçə və ya birbir oxuya bilər, axtarış da onları həmişə tapmır. Onlardan bəzək üçün istifadə edin, vacib məlumat üçün yox.',
            ],
        ],
        'labels' => [
            'bold' => 'Qalın',
            'italic' => 'Maili',
            'bold_italic' => 'Qalın maili',
            'sans_bold' => 'Müasir qalın',
            'sans_italic' => 'Müasir maili',
            'script' => 'Əlyazma',
            'bold_script' => 'Qalın əlyazma',
            'gothic' => 'Qotik',
            'double_struck' => 'İkiqat xətli',
            'monospace' => 'Yazı maşını',
            'circled' => 'Dairələr',
            'squared' => 'Kvadratlar',
            'wide' => 'Geniş',
            'strikethrough' => 'Üstündən xətt çəkilmiş',
            'underline' => 'Altından xətt çəkilmiş',
            'upside_down' => 'Tərsinə çevrilmiş',
            'copy' => 'Kopyala',
            'copied' => 'Kopyalandı!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon Generatoru',
        'title' => 'Favicon Generatoru - Şəkildən favicon.ico və tətbiq ikonları yaradın',
        'description' => 'Loqonu və ya şəkli favicon.ico faylına və vebsaytın ehtiyac duyduğu bütün ikon ölçülərinə çevirin, onları əlavə etmək üçün HTML kodu ilə birlikdə.',
        'faq' => [
            [
                'question' => 'Yükləmədə nələr var?',
                'answer' => 'favicon.ico (16, 32 və 48 piksel), 16-dan 512 pikselə qədər PNG ikonlar, Apple touch icon, veb manifest və HTML kodu olan ZIP arxiv.',
            ],
            [
                'question' => 'Hansı şəkildən başlamalıyam?',
                'answer' => 'Sadə formalı, ən azı 512 × 512 piksel ölçülü kvadrat şəkildən. Xırda detallar və uzun mətn 16 pikseldə itir.',
            ],
            [
                'question' => 'Niyə köhnə faviconum hələ də görünür?',
                'answer' => 'Brauzerlər faviconları uzun müddət saxlayır. Yenisini görmək üçün səhifəni gizli pəncərədə açın və ya keşi təmizləyin.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Bu fayl şəkil kimi oxuna bilmədi',
            'small_image' => 'Bu şəkil cəmi :size pikseldir. Daha böyük ikonlar bulanıq görünə bilər, ona görə mümkünsə ən azı 512 × 512 istifadə edin.',
            'html_heading' => 'Bunu <head> daxilinə əlavə edin',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Çarx Fırladan',
        'title' => 'Çarx Fırladan - Təsadüfi ad seçmək üçün çarxı fırladın',
        'description' => 'Ad və ya seçimlər əlavə edin, çarxı fırladın və təsadüfi birini seçsin. Hədiyyə oyunları, sinif otaqları, oyunlar və qərarlar üçün.',
        'faq' => [
            [
                'question' => 'Çarx ədalətlidir?',
                'answer' => 'Bəli. Hər fırlatmada bütün variantların şansı eynidir. Qalib çarx dönməyə başlamazdan əvvəl brauzerinizin təhlükəsiz təsadüfi ədəd generatoru ilə seçilir.',
            ],
            [
                'question' => 'Bir variantın şansını artıra bilərəm?',
                'answer' => 'Bəli. Onu bir neçə sətirdə əlavə edin, hər sətir öz dilimini alır.',
            ],
            [
                'question' => 'Bir neçə fərqli qalibi necə seçim?',
                'answer' => '"Hər fırlatmadan sonra qalibi sil" seçimini aktiv edin ki, heç kim iki dəfə qalib gələ bilməsin.',
            ],
        ],
        'labels' => [
            'entry' => 'Seçim :number',
            'entries' => 'Siyahı (hər sətirdə bir)',
            'spin' => 'Fırlat',
            'winner' => 'Qalib',
            'history' => 'Əvvəlki nəticələr',
            'need_two' => 'Fırlatmaq üçün ən azı iki seçim əlavə edin.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Saat qurşağı çeviricisi',
        'title' => 'Saat qurşağı çeviricisi - Dünyanın müxtəlif yerlərində vaxtı müqayisə edin',
        'description' => 'Tarix və saatı başqa saat qurşağına çevirin və əsas şəhərlərdə saatın neçə olduğunu görün. Yay vaxtı nəzərə alınır.',
        'faq' => [
            [
                'question' => 'Yay vaxtı nəzərə alınırmı?',
                'answer' => 'Bəli. Çevirici hər şəhərdə bugünkü deyil, sizin seçdiyiniz tarixdə qüvvədə olan qaydalardan istifadə edir.',
            ],
            [
                'question' => 'UTC nədir?',
                'answer' => 'Bütün saat qurşaqlarının hesablandığı standart olan Koordinasiya edilmiş Universal Vaxtdır. UTC+7 ondan 7 saat irəlidədir.',
            ],
            [
                'question' => 'Mənim şəhərim siyahıda yoxdur. Nəyi seçməliyəm?',
                'answer' => 'Eyni saat qurşağındakı şəhəri seçin. Əksər ölkələr üçün paytaxt və ya ən böyük şəhər uyğun gəlir.',
            ],
        ],
        'fields' => [
            'date' => 'Tarix',
            'time' => 'Saat',
        ],
        'labels' => [
            'difference' => 'Vaxt fərqi',
            'ahead' => ':city :hours irəlidədir',
            'behind' => ':city :hours geridədir',
            'same_time' => 'Eyni vaxt',
            'skipped' => 'Bu anda saatlar irəli çəkilir, buna görə birinci saat qurşağında bu vaxt mövcud deyil. Növbəti mövcud vaxtdan istifadə olundu.',
            'date_required' => 'Tarix və saat daxil edin',
        ],
    ],

    'vat-calculator' => [
        'name' => 'ƏDV kalkulyatoru',
        'title' => 'ƏDV kalkulyatoru - ƏDV və GST əlavə edin və ya çıxın',
        'description' => 'Qiymətə ƏDV əlavə edin, yaxud ƏDV daxil olan qiymətdə xalis qiyməti və vergini tapın. İstənilən faizlə, o cümlədən GST və satış vergisi ilə işləyir.',
        'faq' => [
            [
                'question' => 'Qiymətdən ƏDV-ni necə çıxmaq olar?',
                'answer' => 'Qiyməti 1 üstəgəl faizə bölün. 20% ƏDV ilə 120 ÷ 1,20 = 100, deməli ƏDV 20-dir.',
            ],
            [
                'question' => 'Niyə ümumi məbləğdən sadəcə 20% çıxa bilmərəm?',
                'answer' => 'Çünki ƏDV ümumi məbləğin yox, xalis qiymətin 20%-idir. 120-nin 20%-i 24-dür, amma onun içindəki ƏDV cəmi 20-dir.',
            ],
            [
                'question' => 'Hansı dərəcədən istifadə etməliyəm?',
                'answer' => 'Dərəcələr ölkədən və məhsuldan asılıdır. Cari dərəcəni vergi orqanından yoxlayın.',
            ],
        ],
        'fields' => [
            'price' => 'Qiymət',
            'vat_rate' => 'ƏDV dərəcəsi',
        ],
        'labels' => [
            'net' => 'ƏDV-siz qiymət',
            'vat' => 'ƏDV',
            'gross' => 'ƏDV-li qiymət',
            'price_required' => 'Qiymət daxil edin',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vyetnam maaş kalkulyatoru',
        'title' => 'Vyetnam Gross-dan Net-ə Maaş Kalkulyatoru 2027',
        'description' => 'Vyetnam maaşını gross-dan net-ə və ya net-dən gross-a çevirin: 2027-ci il sığorta dərəcələri, ailə çıxılmaları və fiziki şəxslərin gəlir vergisi nəzərə alınır.',
        'faq' => [
            [
                'question' => 'Vyetnamda net maaş necə hesablanır?',
                'answer' => 'Net maaş gross maaşdan məcburi sığorta (10,5%) və fiziki şəxslərin gəlir vergisi çıxılmaqla hesablanır. Vergi sığorta və ailə çıxılmalarından sonra qalan məbləğdən tutulur.',
            ],
            [
                'question' => 'Ailə çıxılmaları nədir?',
                'answer' => 'Özünüz üçün ayda 15,5 milyon VND, qeydiyyatdan keçmiş hər asılı şəxs üçün isə 6,2 milyon VND.',
            ],
            [
                'question' => 'Sığorta maaşı nədir?',
                'answer' => 'Şirkətinizin sosial sığorta üçün bəyan etdiyi maaş. Əgər gross maaşınızdan azdırsa, onu daxil edin. Tam maaşdan istifadə etmək üçün 0 buraxın.',
            ],
        ],
        'fields' => [
            'salary' => 'Aylıq maaş (VND)',
            'dependents' => 'Asılı şəxslərin sayı',
            'insurance_salary' => 'Sığorta maaşı (VND, 0 = tam maaş)',
        ],
        'labels' => [
            'gross' => 'Gross maaş',
            'net' => 'Net maaş',
            'insurance' => 'Sığorta',
            'social' => 'Sosial sığorta',
            'health' => 'Tibbi sığorta',
            'unemployment' => 'İşsizlik sığortası',
            'income' => 'Vergidən əvvəl gəlir',
            'personal_deduction' => 'Şəxsi çıxılma',
            'dependents_deduction' => 'Asılı şəxslər üzrə çıxılma',
            'taxable' => 'Vergiyə cəlb olunan gəlir',
            'tax' => 'Fiziki şəxslərin gəlir vergisi',
            'note' => 'Əmək müqaviləsi 3 ay və daha uzun olan vergi rezidentləri üçün 1 yanvar 2027-dən etibarən tətbiq olunan qaydalara əsasən təxmini hesablamadır. Vergidən azad müavinətlər daxil deyil.',
            'salary_required' => 'Maaşı daxil edin',
            'salary_too_high' => 'Bu maaş hesablamaq üçün çox yüksəkdir',
            'insurance_too_high' => 'Sığorta maaşı bu maaş üçün çox yüksəkdir',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Çay pulu kalkulyatoru',
        'title' => 'Çay pulu kalkulyatoru - Hesabı çay pulu ilə bölün',
        'description' => 'Hesab üzrə çay pulunu və hesabı bölərkən hər kəsin ödəyəcəyi məbləği hesablayın.',
        'faq' => [
            [
                'question' => 'Nə qədər çay pulu verməliyəm?',
                'answer' => 'Ölkədən asılıdır. ABŞ-da restoranlarda 15%-dən 20%-dək adətdir, bir çox başqa ölkədə isə xidmət haqqı daxildir və ya kiçik məbləğ kifayətdir.',
            ],
            [
                'question' => 'Çay pulunu vergidən əvvəlki, yoxsa sonrakı məbləğdən verməliyəm?',
                'answer' => 'İkisi də olar. Vergidən əvvəlki məbləğ ənənəvi seçimdir və bir qədər az çay pulu verir.',
            ],
            [
                'question' => 'Yuxarı yuvarlaqlaşdırma nə edir?',
                'answer' => 'Hər pay növbəti tam məbləğə qədər artırılır və fərq çay puluna əlavə olunur.',
            ],
        ],
        'fields' => [
            'bill' => 'Hesab',
            'tip_percent' => 'Çay pulu',
            'people' => 'İnsanların sayı',
        ],
        'labels' => [
            'per_person' => 'Hər nəfər ödəyir',
            'tip' => 'Çay pulu',
            'bill' => 'Hesab',
            'total' => 'Bahşişlə birlikdə cəmi',
            'people' => 'İnsan sayı',
            'tip_per_person' => 'Hər nəfər üçün bahşiş',
            'bill_required' => 'Hesabın məbləğini daxil edin',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA Kalkulyatoru',
        'title' => 'GPA Kalkulyatoru - Kreditlərə görə orta bal',
        'description' => '4.0 şkalası üzrə hərf qiymətlərindən orta balınızı və ya istənilən şkalada rəqəm qiymətlərinin çəkili ortasını hesablayın.',
        'faq' => [
            [
                'question' => 'GPA necə hesablanır?',
                'answer' => 'Hər qiymətin balını dərsin kreditinə vurun, nəticələri toplayın və ümumi kreditlərə bölün.',
            ],
            [
                'question' => 'Hər hərf neçə bal edir?',
                'answer' => 'A 4, B 3, C 2, D 1 və F 0 baldır. Plyus 0,3 əlavə edir, minus isə 0,3 azaldır, lakin A+ da 4 sayılır.',
            ],
            [
                'question' => '10, 20 və ya 100 ballıq qiymətlər üçün istifadə edə bilərəmmi?',
                'answer' => 'Bəli. Rəqəm qiymətlərini seçin və bütün qiymətləri eyni şkalada daxil edin. Nəticə də həmin şkalada olacaq.',
            ],
        ],
        'labels' => [
            'course' => 'Kurs',
            'credits' => 'Kreditlər',
            'grade' => 'Qiymət',
            'add' => 'Kurs əlavə et',
            'remove' => 'Kursu sil',
            'gpa' => 'GPA',
            'average' => 'Orta',
            'total_credits' => 'Ümumi kreditlər',
            'empty' => 'Ən azı bir kurs üçün qiymət seçin.',
        ],
    ],

    'online-timer' => [
        'name' => 'Onlayn taymer',
        'title' => 'Onlayn taymer, saniyəölçən və Pomodoro - səslə, pulsuz',
        'description' => 'Səsli geri sayım taymeri, dövrə vaxtları olan saniyəölçən və diqqətli iş üçün Pomodoro taymeri, hamısı bir səhifədə.',
        'faq' => [
            [
                'question' => 'Taymer başqa sekmədə də işləyir?',
                'answer' => 'Bəli. Başqa sekmələrdən istifadə edərkən də saymağa davam edir və zəng çalır, qalan vaxt isə sekmənin başlığında görünür. Sekməni bağlamayın və kompüterin yuxuya getməsinə icazə verməyin.',
            ],
            [
                'question' => 'Niyə səs eşitmirəm?',
                'answer' => 'Səsin açıq olduğunu, sekmənin səssizə alınmadığını və səs səviyyəsinin yüksək olduğunu yoxlayın. Telefonda səssiz rejimi də söndürün.',
            ],
            [
                'question' => 'Pomodoro texnikası nədir?',
                'answer' => '25 dəqiqə işləyir, sonra 5 dəqiqə dincəlirsiniz. Dörd sessiyadan sonra 15 dəqiqəlik daha uzun fasilə verirsiniz.',
            ],
        ],
        'labels' => [
            'hours' => 'Saat',
            'minutes' => 'Dəqiqə',
            'seconds' => 'Saniyə',
            'minutes_short' => 'dəq',
            'start' => 'Başla',
            'pause' => 'Fasilə',
            'lap' => 'Dövrə',
            'skip' => 'Keç',
            'finished' => 'Vaxt bitdi!',
            'focus' => 'Fokus',
            'short_break' => 'Qısa fasilə',
            'long_break' => 'Uzun fasilə',
            'sessions' => 'Tamamlanmış sessiyalar',
            'lap_time' => 'Dövrə vaxtı',
            'total_time' => 'Ümumi vaxt',
        ],
    ],
];

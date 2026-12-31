<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Validator Online',
        'description' => 'Tsara, tabbatar, rage sarari da tsara JSON. Kurakurai suna nuna lambar layi da ginshiƙi daidai.',
        'faq' => [
            [
                'question' => 'Shin ana aika JSON dina zuwa sabar?',
                'answer' => 'A\'a. Tsarawa da tabbatarwa suna gudana gaba ɗaya a cikin burauzarka.',
            ],
            [
                'question' => 'Zan iya rage girman JSON ma?',
                'answer' => 'Eh. Saita Mode zuwa Minify don cire duk wurare marasa rubutu.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON ba daidai ba ne',
            'location' => 'layi :line, ginshiƙi :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Online - Duba JSON a matsayin Bishiya',
        'description' => 'Duba JSON a matsayin bishiyar da za a iya naɗewa. Nemo maɓalli da ƙima kuma kwafi hanyar kowane sashe.',
        'faq' => [
            [
                'question' => 'Shin ana aika JSON dina zuwa sabar?',
                'answer' => 'A\'a. Ana karanta JSON kuma ana zana shi a matsayin bishiya gaba ɗaya a cikin burauzarka.',
            ],
            [
                'question' => 'Ta yaya zan samu hanyar zuwa wata ƙima?',
                'answer' => 'Danna kowane layi a cikin bishiyar. Hanyarsa, kamar $.users[0].name, za ta bayyana ƙasan bishiyar tare da maɓallin kwafi.',
            ],
            [
                'question' => 'Zai iya buɗe manyan fayiloli?',
                'answer' => 'Eh. Ana zana matakai na farko ne kawai da farko, kuma ana zana matakai masu zurfi idan ka buɗe su, don manyan takardu su kasance cikin sauri.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON ba daidai ba ne',
            'location' => 'layi :line, ginshiƙi :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier Online',
        'description' => 'Tsara da tabbatar da XML tare da zaɓin tazarar shiga da kake so.',
        'faq' => [
            [
                'question' => 'Shin yana tabbatar da XML na?',
                'answer' => 'Eh. Mai karanta XML na burauzarka yana duba takardar kuma yana nuna kuskuren farko.',
            ],
            [
                'question' => 'Ana riƙe sharhi da CDATA?',
                'answer' => 'Eh. Ana riƙe sharhi, sassan CDATA da umarnin sarrafawa yadda suke.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML ba daidai ba ne',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier Online',
        'description' => 'Tsara tambayoyin SQL don MySQL, PostgreSQL, SQLite, SQL Server da Oracle.',
        'faq' => [
            [
                'question' => 'Wane nau\'in SQL ake tallafawa?',
                'answer' => 'SQL na yau da kullum, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) da Oracle PL/SQL.',
            ],
            [
                'question' => 'Yana gudanar da tambayata?',
                'answer' => 'A\'a. Ana sake tsara tambayar a cikin burauzarka kawai, ba a taɓa aiwatar da ita ba.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba a iya tsara SQL ba',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Online',
        'description' => 'Ka kyautata lambar HTML, CSS da JavaScript da aka matsa ko wadda ba ta da tsari.',
        'faq' => [
            [
                'question' => 'Zai iya buɗe lambar da aka matsa?',
                'answer' => 'Eh. Liƙa lambar da aka matsa, za a sake tsara ta zuwa layukan da ake iya karantawa.',
            ],
            [
                'question' => 'Shin yana canza yadda lambar ta ke aiki?',
                'answer' => 'A\'a. Sai dai fili da sabbin layi ne kawai ke canzawa.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Mai Canza JSON, YAML, XML & CSV',
        'title' => 'Canza JSON zuwa YAML, XML, CSV ko TOML a Intanet',
        'description' => 'Canza bayanai tsakanin JSON, YAML, XML, CSV da TOML ta kowace hanya.',
        'faq' => [
            [
                'question' => 'Yaya ake rubuta abubuwan da ke cikin wani abu zuwa CSV?',
                'answer' => 'Kowane layi dole ne ya zama abu. Ana rubuta ƙimomin da ke ciki a matsayin rubutun JSON a cikin tantanin su.',
            ],
            [
                'question' => 'Yaya ake taswirar XML zuwa JSON?',
                'answer' => 'Sifofi suna zama maɓallai masu farawa da @, abubuwan da ke maimaita kansu suna zama jeri, kuma rubutun da aka haɗa yana shiga #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Shigar da bai dace ba',
            'xml_unsupported' => 'Shigar XML tana buƙatar burauza mai DOMParser.',
            'csv_needs_rows' => 'Fitar CSV tana buƙatar jerin abubuwa, misali [{"id": 1}].',
            'row' => 'layi :row',
            'toml_needs_table' => 'Fitar TOML tana buƙatar abu na JSON a saman matakin, misali {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown zuwa HTML',
        'title' => 'Mai Canza Markdown zuwa HTML tare da Samfoti kai tsaye',
        'description' => 'Canza Markdown na GitHub zuwa HTML kuma duba sakamakon kafin ka yi amfani da shi.',
        'faq' => [
            [
                'question' => 'Wane salon Markdown ake amfani da shi?',
                'answer' => 'Markdown na GitHub, ciki har da teburi, jerin ayyuka da toshiyoyin lambar da aka rufe.',
            ],
            [
                'question' => 'Shin samfotin yana da aminci?',
                'answer' => 'Eh. Ana nuna samfotin a cikin akwati inda rubutun ba zai iya gudana ba.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML zuwa Markdown',
        'title' => 'Mai Canza HTML zuwa Markdown a Intanet',
        'description' => 'Canza HTML zuwa tsaftataccen CommonMark ko Markdown na GitHub a cikin burauzarka.',
        'faq' => [
            [
                'question' => 'Menene bambanci tsakanin CommonMark da GFM?',
                'answer' => 'CommonMark ita ce ma\'auni mai tsauri na Markdown. GitHub Flavored Markdown tana ginawa a kanta da teburi, layin ketare rubutu da jerin ayyuka. A yanayin CommonMark, ana ajiye teburi da layin ketare rubutu a matsayin HTML, wanda CommonMark ta yarda da shi.',
            ],
            [
                'question' => 'Ana canza rubutun script da salo?',
                'answer' => 'A\'a. Ana cire abubuwan script, style da form, domin Markdown ba ta da makamancinsu.',
            ],
            [
                'question' => 'Zan iya mayar da Markdown zuwa HTML?',
                'answer' => 'Eh. Yi amfani da mai canza Markdown zuwa HTML, wanda kuma yana nuna samfoti kai tsaye.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Mai Canza Lokacin Unix',
        'title' => 'Mai Canza Lokacin Unix zuwa Kwanan Wata',
        'description' => 'Canza lokutan Unix zuwa kwanan wata da kwanan wata zuwa lokutan Unix, a UTC da yankin lokacinka.',
        'faq' => [
            [
                'question' => 'Dakiku ko milisakiti?',
                'answer' => 'Duka biyu. Lambobi masu lambobi 12 ko fiye ana karanta su a matsayin milisakiti.',
            ],
            [
                'question' => 'Wane tsarin kwanan wata zan iya shigarwa?',
                'answer' => 'ISO 8601 kamar 2026-01-31T09:00:00Z, da yawancin tsarin kwanan wata na yau da kullum.',
            ],
        ],
        'labels' => [
            'invalid' => 'Shigar da lokacin Unix ko kwanan wata.',
            'unix_seconds' => 'Dakiku na Unix',
            'unix_milliseconds' => 'Unix milliseconds',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Na gida (:zone)',
            'relative' => 'Dangantaka da lokaci',
        ],
    ],

    'color-converter' => [
        'name' => 'Mai Canza Launi',
        'title' => 'Mai Canza Launi: HEX, RGB, HSL & OKLCH',
        'description' => 'Canza launuka tsakanin HEX, RGB, HSL da OKLCH, tare da bayyana haske.',
        'faq' => [
            [
                'question' => 'Wane tsari na shigarwa ne ke aiki?',
                'answer' => 'HEX (#rgb, #rrggbb, tare da alpha), rgb(), hsl() da oklch() a salon zamani ko na waƙafi.',
            ],
            [
                'question' => 'Menene OKLCH?',
                'answer' => 'Wani tsarin launuka ne inda canje-canje daidai suke bayyana daidai a idon ɗan adam. Duk manyan masu binciken zamani suna goyon bayansa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba a gane launin ba. Yi amfani da HEX, rgb(), hsl() ko oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Mai Canza Haruffa',
        'title' => 'Mai Canza Haruffa: camelCase, snake_case, kebab-case',
        'description' => 'Canza rubutu zuwa camelCase, PascalCase, snake_case, kebab-case, Title Case da sauransu.',
        'faq' => [
            [
                'question' => 'Zan iya canza layuka da yawa a lokaci ɗaya?',
                'answer' => 'Eh. Ana canza kowane layi daban.',
            ],
            [
                'question' => 'Ana gane gajarta ne?',
                'answer' => 'Eh. Ana raba "getUserByID" da "HTTPResponse" zuwa kalmomin da suka dace.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 Encode & Decode',
        'title' => 'Mai Ɓoye & Buɗe Base64 Ta Intanet',
        'description' => 'Ɓoye rubutu zuwa Base64 ko buɗe Base64 zuwa rubutu, tare da cikakken goyon bayan UTF-8.',
        'faq' => [
            [
                'question' => 'Menene Base64 mai aminci ga URL?',
                'answer' => 'Yana amfani da - da _ maimakon + da / kuma yana cire alamar = ɗin cikawa, don haka ya dace da URL.',
            ],
            [
                'question' => 'Yana goyon bayan emoji da alamomin harshe?',
                'answer' => 'Eh. Ana fara ɓoye rubutu a matsayin UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 ba daidai ba ne, ko sakamakon ba rubutun UTF-8 ba ne.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL Encode & Decode',
        'title' => 'Mai Ɓoye & Buɗe URL Ta Intanet',
        'description' => 'Ɓoye ko buɗe URL da ƙimar query string ta amfani da kashi-kashi.',
        'faq' => [
            [
                'question' => 'Ɓangaren URL ko cikakken URL?',
                'answer' => 'Ɓangaren URL yana ɓoye haruffa kamar / ? & =. Cikakken URL yana barin su don URL ɗin ya ci gaba da aiki.',
            ],
            [
                'question' => 'Ana canza + zuwa sarari?',
                'answer' => 'Eh, idan ana buɗe ɓangaren URL, kamar yadda ake yi da bayanan fom na HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ɓoye kashi-kashi ba daidai ba ne a layi :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT Decoder',
        'title' => 'Mai Buɗe JWT: Karanta Bayanan JSON Web Token',
        'description' => 'Buɗe JSON Web Token don karanta kan sa, bayanan lodi da ranar karewa.',
        'faq' => [
            [
                'question' => 'Yana da lafiya a liƙa token a nan?',
                'answer' => 'Ana yanke alamar (token) a cikin burauzarka kawai. Duk da haka, ka guji raba alamomin samarwa masu aiki.',
            ],
            [
                'question' => 'Shin yana tabbatar da sa hannu (signature)?',
                'answer' => 'A\'a. Tabbatarwa tana buƙatar sirri ko maɓallin jama\'a, waɗanda bai kamata su taɓa barin sabar ka ba.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT tana da sassa uku da ake raba su da digo.',
            'invalid_part' => 'Ba a iya yanke :part ba.',
            'header' => 'Kai (Header)',
            'payload' => 'Kaya (Payload)',
            'claims' => 'Lokacin da aka sanya (Time claims)',
            'issued_at' => 'An bayar a',
            'not_before' => 'Ba a fara aiki ba tukuna',
            'expires_at' => 'Yana ƙarewa a',
            'expired' => 'ya ƙare',
            'not_expired' => 'har yanzu yana aiki',
            'signature_note' => 'Ba a tabbatar da sa hannu ba: tabbatarwa tana buƙatar sirri ko maɓallin jama\'a.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Janareta na UUID & ULID',
        'title' => 'Janareta na UUID v4, UUID v7 & ULID',
        'description' => 'Samar da ƙimomin UUID v4 bazuwar, UUID v7 da aka tsara bisa lokaci, da ULID da yawa a lokaci guda.',
        'faq' => [
            [
                'question' => 'Wane sigar ya kamata in yi amfani da ita?',
                'answer' => 'UUID v7 da ULID suna tsarawa bisa lokacin ƙirƙira, wanda ya dace da maɓallan database. UUID v4 gaba ɗaya bazuwar ce.',
            ],
            [
                'question' => 'Shin sun isa bazuwar?',
                'answer' => 'Eh. Suna amfani da janareta na bazuwar lambobi mai tsaro na cryptography a burauzarka.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Janareta na Hash',
        'title' => 'Janareta na MD5, SHA-1, SHA-256 & SHA-512 Hash',
        'description' => 'Samar da hash na MD5, SHA-1, SHA-256, SHA-384 da SHA-512 na kowane rubutu.',
        'faq' => [
            [
                'question' => 'Zan iya amfani da wannan wajen hash ɗin kalmomin sirri?',
                'answer' => 'Kada ka adana kalmomin sirri a matsayin hash na yau da kullum. Maimakon haka, yi amfani da bcrypt ko Argon2 a sabar ka.',
            ],
            [
                'question' => 'Shin MD5 har yanzu yana da aminci?',
                'answer' => 'Sai dai don duba amincin fayil (checksum). MD5 da SHA-1 sun lalace don amfani da tsaro.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hash na SHA yana buƙatar amintaccen haɗin (HTTPS). Buɗe wannan shafi ta HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Mai ƙidaya Kalmomi & Haruffa',
        'title' => 'Mai Ƙidaya Kalmomi & Haruffa Kan Layi',
        'description' => 'Ƙidaya kalmomi, haruffa, jimloli, sakin layi da lokacin karatu a kowane harshe.',
        'faq' => [
            [
                'question' => 'Yana ƙidaya kalmomin Jafananci ko Sinanci?',
                'answer' => 'Eh. Ana gano kalmomi ta hanyar mai raba rubutu mai fahimtar harshe a burauzarka.',
            ],
            [
                'question' => 'Ta yaya ake lissafin lokacin karatu?',
                'answer' => 'A gudun kalmomi 200 a minti daya, ana zagaye sama.',
            ],
        ],
        'labels' => [
            'words' => 'Kalmomi',
            'characters' => 'Haruffa',
            'characters_no_spaces' => 'Haruffa ba tare da wurare ba',
            'sentences' => 'Jimloli',
            'paragraphs' => 'Sakin layi',
            'lines' => 'Layuka',
            'reading_time' => 'Lokacin karatu',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Mai Duba XML',
        'title' => 'Mai Duba XML ta Intanet - Duba XML a Matsayin Bishiya',
        'description' => 'Duba XML a matsayin bishiya mai iya naɗewa tare da sifofi, bincike da hanyoyin nodes. Hakanan yana tsarawa da tabbatar da XML.',
        'faq' => [
            [
                'question' => 'Ana aika XML ɗina zuwa uwar garke?',
                'answer' => 'A\'a. Ana karanta XML ɗin kuma a zana shi a matsayin bishiya a cikin burauzar ku.',
            ],
            [
                'question' => 'Ta yaya ake nuna sifofi?',
                'answer' => 'Sifofi suna bayyana a matsayin maɓalli da ke farawa da @, kamar @id. Rubutun da aka haɗa da ƙananan abubuwa yana bayyana a matsayin #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML maras inganci',
        ],
    ],

    'html-viewer' => [
        'name' => 'Mai Duba HTML',
        'title' => 'Mai Duba HTML ta Intanet - Duba & Gyara Tsarin HTML',
        'description' => 'Liƙa HTML don ganin yadda aka zana shi da kuma samun tsarin shigar layuka mai kyau. An toshe scripts, don haka duba shafin yana da aminci.',
        'faq' => [
            [
                'question' => 'Shin JavaScript a cikin HTML ɗina yana aiki?',
                'answer' => 'A\'a. Duba shafin yana cikin wani keɓaɓɓen firam tare da kashe scripts, don haka lambar da aka liƙa ba za ta iya aiki ko isa wannan shafin ba.',
            ],
            [
                'question' => 'Ana loda HTML ɗina?',
                'answer' => 'A\'a. Tsarawa da duba shafin duka suna faruwa a cikin burauzar ku.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Mai Tabbatar da CSS',
        'title' => 'Mai Tabbatar da CSS ta Intanet - Duba CSS don Kurakurai',
        'description' => 'Nemo kaddarorin da ba a sani ba, ƙimomi marasa inganci, zaɓen selectors marasa kyau da ɓangarorin curly braces da ba a rufe ba, tare da lambobin layi.',
        'faq' => [
            [
                'question' => 'Ta yaya mai tabbatarwa ke yanke hukunci kan abin da yake inganci?',
                'answer' => 'Yana tambayar injin CSS na burauzar ku. Kayan aiki ko ƙima da burauzar ku ba ta goyon bayan ta ana ba da rahoto, don haka sakamako yana bin burauzoshi na zamani.',
            ],
            [
                'question' => 'Don me ake yiwa kayan aiki mai prefix na mai sayarwa alama?',
                'answer' => 'Prefixes kamar -moz- suna aiki a burauza ɗaya kawai. Idan burauzar ku ta yanzu ba ta san shi ba, ana lissafa shi don ku duba ko har yanzu ana buƙatarsa.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzar ku ba ta iya duba CSS ba.',
            'missing_colon' => 'An yi tsammanin "property: value" amma an sami ":text"',
            'empty_value' => '":property" ba shi da ƙima',
            'unknown_property' => 'Kayan aiki ":property" ba a sani ba',
            'unknown_vendor_property' => 'Kayan aiki mai prefix na mai sayarwa ":property" ba a goyon bayansa ta wannan burauza',
            'invalid_value' => 'Ƙima mara inganci don ":property": :value',
            'unknown_at_rule' => 'At-rule ":name" ba a sani ba',
            'missing_selector' => 'Doka ba ta da selector ɗinta',
            'invalid_selector' => 'Selector ":selector" ba shi da inganci',
            'unexpected_brace' => 'Ba a tsammanin "}" ba babu toshe da aka buɗe',
            'unexpected_text' => 'Rubutu ":text" ba a tsammani ba',
            'unclosed_block' => 'Toshe da aka buɗe a nan ba a taɓa rufe shi ba',
            'valid' => 'Ba a sami kurakurai ba.',
            'summary' => ':rules dokoki da :declarations sanarwa an duba.',
            'found' => 'An sami matsaloli :count',
            'line' => 'Layi :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Teburin HTML daga Excel',
        'title' => 'Mai Canza Teburin Excel zuwa HTML a Yanar Gizo',
        'description' => 'Liƙa sel daga Excel ko Google Sheets, ko CSV, sa\'an nan ka sami teburin HTML mai tsafta tare da ganin sakamako kai tsaye.',
        'faq' => [
            [
                'question' => 'Zan iya loda fayil ɗin .xlsx?',
                'answer' => 'Ba kai tsaye ba. Zaɓi sel ɗin a Excel, kwafe su, sa\'an nan ka liƙa a nan. Hakanan zaka iya buɗe fayil ɗin CSV.',
            ],
            [
                'question' => 'Ana rufe HTML ɗin?',
                'answer' => 'Eh. Haruffa kamar < da & da ke cikin sel ɗinka ana rufe su, don haka teburin zai nuna daidai abin da ka liƙa.',
            ],
        ],
        'labels' => [
            'empty' => 'Ba a sami layuka ba',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Mai Canza Tsarin Lamba',
        'title' => 'Canza Hex zuwa Decimal, Decimal zuwa Hex & Mai Canza Binary',
        'description' => 'Canza lambobi tsakanin decimal, hexadecimal, binary da octal. Yana iya sarrafa lambobi masu girma sosai da marasa kyau.',
        'faq' => [
            [
                'question' => 'Ta yaya yasan wane tsari na lamba na rubuta?',
                'answer' => 'Yi amfani da alama ta farko: 0x don hex, 0b don binary, 0o don octal. Idan babu ɗaya, lambobi kawai na nufin decimal, haruffa A-F kuma na nufin hex. Hakanan zaka iya zaɓar tsarin a cikin From.',
            ],
            [
                'question' => 'Akwai iyakar girma?',
                'answer' => 'Babu iyaka ta zahiri. Ana sarrafa lambobi a matsayin manyan integers, don haka ana kiyaye kowane lamba.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ingantacciya ba: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binary',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Mai Canza REM zuwa PX',
        'title' => 'Mai Canza REM zuwa PX & PX zuwa REM',
        'description' => 'Canza rem zuwa px da px zuwa rem tare da kowane girman harafi na tushe. Yana aiki a kan ƙima guda ɗaya da kuma cikakkun sassan CSS.',
        'faq' => [
            [
                'question' => 'Wane girman harafi na tushe zan yi amfani da shi?',
                'answer' => 'Browsers suna amfani da 16px ta tsohuwa, don haka 1rem = 16px. Canza shi idan shafinka yana amfani da wani girman harafi a kan html element.',
            ],
            [
                'question' => 'Zan iya liƙa CSS?',
                'answer' => 'Eh. Kowace ƙimar rem (ko ƙimar px, idan ana canzawa ta wata hanya) a cikin rubutu ana canza ta, sauran kuma ana kiyaye su.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Girman harafi na tushe dole ne ya fi 0 girma',
        ],
    ],

    'color-shades' => [
        'name' => 'Mai Samar da Inuwar Launi',
        'title' => 'Inuwar Launi, Tints & Tones daga HEX',
        'description' => 'Samar da tints, shades da tones na kowane launi na HEX, RGB ko HSL a matakai na 10%. Danna samfurin launi don kwafe shi.',
        'faq' => [
            [
                'question' => 'Menene bambanci tsakanin tints, shades da tones?',
                'answer' => 'Tint yana ƙara fari, shade yana ƙara baki, tone kuma yana ƙara toka. Kowane layi yana tafiya daga launinka zuwa cakuda tsantsa a matakai na 10%.',
            ],
            [
                'question' => 'Waɗanne tsarin launi zan iya shigar?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() da oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba launi ingantacce ba. Gwada #3b82f6, rgb(59 130 246) ko hsl(217 91% 60%).',
            'tints' => 'Tints',
            'shades' => 'Shades',
            'tones' => 'Launuka',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Hoto zuwa Base64',
        'title' => 'Mai Canza Hoto zuwa Base64 a Intanet',
        'description' => 'Maida hoto zuwa URL na bayanan Base64, bayanan CSS, alamar HTML img ko Markdown. Yana aiki ba tare da intanet ba.',
        'faq' => [
            [
                'question' => 'Ana loda hotona?',
                'answer' => 'A\'a. Burauzar ku ce ke karanta fayil ɗin, kuma ba ta barin na\'urarku.',
            ],
            [
                'question' => 'Yaushe ya kamata in saka hoto a matsayin Base64?',
                'answer' => 'Don ƙananan gumaka da hotuna, don rage buƙatu. Base64 ya fi fayil girma da kusan kashi ɗaya bisa uku, don haka ci gaba da amfani da fayiloli na yau da kullum don manyan hotuna.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba a iya karanta wannan fayil a matsayin hoto ba',
        ],
    ],

    'background-remover' => [
        'name' => 'Mai Cire Bangon Hoto',
        'title' => 'Cire Bangon Hoto a Intanet, Kyauta',
        'description' => 'Cire bangon hoto cikin daƙiƙu. Sami PNG mai haske (transparent) ko ka sanya abin hoton a kan launi ɗaya.',
        'faq' => [
            [
                'question' => 'Ana ɗora hotona?',
                'answer' => 'Sai don hanyar AI kawai. Hotuna masu bango mai sauƙi na launi ɗaya, kamar yawancin tambura da gumaka, ana sarrafa su a cikin burauzarka kuma ba sa taɓa barin na\'urarka. Ana aika hotunan kyamara ta HTTPS zuwa sabar mu don samfurin AI, a share su cikin awa ɗaya. Ba a taɓa raba su ko amfani da su don wani abu daban.',
            ],
            [
                'question' => 'Me Atomatik, AI da Bango mai launi ɗaya suke yi?',
                'answer' => 'Bango mai launi ɗaya yana cire launin bango ɗaya mai daidaito tare da gefuna masu laushi, wanda ke ba da sakamako mafi kaifi ga tambura, gumaka da zane-zane. AI yana gano abin hoton a cikin hoto. Atomatik yana amfani da Bango mai launi ɗaya idan gefunan hotonka launi ɗaya ne, idan ba haka ba yana amfani da AI. Ƙara juriyar launi idan wani ɓangare na bango ya rage, ka rage ta idan wasu sassan abin hoton sun ɓace.',
            ],
            [
                'question' => 'Waɗanne hotuna ne suka fi dacewa?',
                'answer' => 'Hotuna masu abu ɗaya bayyananne, kamar mutum, kaya ko dabba, a kan bango da ya bambanta da shi. Siraran gashi da abubuwan da ake gani ta cikinsu na iya buƙatar ɗan gyara.',
            ],
            [
                'question' => 'Waɗanne nau\'i da girma ake tallafawa?',
                'answer' => 'Hotunan PNG, JPG da WebP har zuwa 20 MB da pixels 6000 × 6000. Sakamakon koyaushe PNG ne, girmansa ɗaya da na hotonka.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Yi amfani da hoton PNG, JPG ko WebP har zuwa 20 MB da pixels 6000 × 6000',
            'rate_limited' => 'Hotuna sun yi yawa cikin ɗan lokaci kaɗan. Da fatan za a jira minti ɗaya a sake gwadawa',
            'timeout' => 'Wannan yana ɗaukar lokaci mai tsawo. Da fatan za a sake gwadawa, ko a gwada hoto mafi ƙanƙanta',
            'failed' => 'Ba a iya cire bangon wannan hoton ba. Da fatan za a gwada wani',
            'network' => 'Ba a iya haɗawa da sabar ba. Duba haɗin intanet ɗinka ka sake gwadawa',
            'method_solid' => 'Bango mai launi ɗaya · a cikin burauzarka',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Na\'urar Matse Hoto',
        'title' => 'Matse Hotuna a Kan Layi - Rage Girman Fayil na JPG, PNG da WebP',
        'description' => 'Rage girman hotunan JPG, PNG da WebP a cikin burauzarka. Zaɓi inganci ka ga yawan sararin da ka ajiye. Ba a ɗora komai zuwa intanet.',
        'faq' => [
            [
                'question' => 'Ana ɗora hotona zuwa intanet?',
                'answer' => 'A\'a. Ana matse hoton a cikin burauzarka kuma ba ya fita daga na\'urarka.',
            ],
            [
                'question' => 'Menene Smart yake yi?',
                'answer' => 'Yana barin hotunan JPG a matsayin JPG, sannan yana adana duk sauran, kamar hotunan allo na PNG da zane-zane, a matsayin WebP. WebP ya fi PNG ƙanƙanta sosai kuma yana riƙe da bayyanar baya (transparency).',
            ],
            [
                'question' => 'Wane inganci zan yi amfani da shi?',
                'answer' => '70–80% daidaitaccen zaɓi ne ga hotuna a gidan yanar gizo: fayil ɗin yana raguwa sosai kuma da wuya a ga bambanci. Ka sauka ƙasa don ƙananan hotuna (thumbnails), ka hau sama ga hotunan da mutane za su zuƙa (zoom).',
            ],
            [
                'question' => 'Me ya sa hotona bai ƙanƙanta ba?',
                'answer' => 'An riga an matse shi sosai. Idan sake matse shi ba zai ajiye sarari ba, za ka sami na asali.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzarka ba ta iya buɗe wannan hoton. Gwada fayil na PNG, JPG, GIF ko WebP',
            'size_change' => 'ya kasance :from (:percent)',
            'already_small' => 'an riga an matse shi sosai, an bar na asali',
        ],
    ],

    'image-resizer' => [
        'name' => 'Na\'urar Sauya Girman Hoto',
        'title' => 'Sauya Girman Hotuna a Kan Layi - Canja Faɗi da Tsayi a Pixels',
        'description' => 'Sauya girman hoton JPG, PNG ko WebP zuwa ainihin faɗi da tsayi a pixels, tare da riƙe daidaiton surarsa idan kana so. Yana aiki a burauzarka.',
        'faq' => [
            [
                'question' => 'Ta yaya zan riƙe daidaiton sura?',
                'answer' => 'Shigar da faɗi kawai ko tsayi kawai ka bar ɗayan a 0. Za a lissafa maka shi. Idan ka saita duka biyu kuma ka zaɓi Keep proportions, hoton zai shiga cikin wannan girman.',
            ],
            [
                'question' => 'Zan iya ƙara girman hoto?',
                'answer' => 'Eh, har zuwa pixels 10,000 a kowane gefe. Ƙara girma ba ya ƙara cikakken bayani, don haka ƙaramin hoto zai yi duhu-duhu.',
            ],
            [
                'question' => 'Wane tsari zan samu?',
                'answer' => 'Daidai da na hotonka: JPG ya zama JPG, PNG ya zama PNG, WebP kuma ya zama WebP. Sauran tsare-tsare, kamar GIF, ana adana su a matsayin PNG.',
            ],
            [
                'question' => 'Ana ɗora hotona zuwa intanet?',
                'answer' => 'A\'a. Ana sauya masa girma a cikin burauzarka kuma ba ya fita daga na\'urarka.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzarka ba ta iya buɗe wannan hoton. Gwada fayil na PNG, JPG, GIF ko WebP',
            'size_required' => 'Shigar da faɗi, tsayi ko duka biyu',
            'too_large' => 'Sakamakon ba zai wuce pixels :max a kowane gefe ba',
            'original_size' => 'ya kasance :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Na\'urar Canza Tsarin Hoto',
        'title' => 'Na\'urar Canza Tsarin Hoto - Canza PNG, JPG da WebP a Kan Layi',
        'description' => 'Canza hotuna tsakanin PNG, JPG da WebP a burauzarka: WebP zuwa PNG, PNG zuwa JPG, JPG zuwa WebP da ƙari. Ba a ɗora komai zuwa intanet.',
        'faq' => [
            [
                'question' => 'Waɗanne tsare-tsare zan iya canzawa?',
                'answer' => 'Kowane hoto da burauzarka za ta iya buɗewa, ciki har da PNG, JPG, GIF, WebP, SVG, BMP da AVIF, zuwa PNG, JPG ko WebP.',
            ],
            [
                'question' => 'Me zai faru da bayyanar baya (transparency)?',
                'answer' => 'PNG da WebP suna riƙe ta. JPG ba ya iya adana ta, don haka ana cika wuraren da launin bango da ka zaɓa.',
            ],
            [
                'question' => 'Me Quality yake canzawa?',
                'answer' => 'Yawan matse JPG da WebP. Ƙarancin inganci yana ba da ƙaramin fayil. PNG ba shi da asara (lossless), don haka inganci ba ya shafe shi.',
            ],
            [
                'question' => 'Ana tallafawa GIF masu motsi?',
                'answer' => 'Ana canza firam na farko kawai.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzarka ba zai iya buɗe wannan hoton ba. Gwada fayil na PNG, JPG, GIF ko WebP',
            'format_unsupported' => 'burauzarka ba zai iya adana wannan tsari ba, an adana shi a matsayin PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Juya & Jujjuya Hoto',
        'title' => 'Juya Hoto a Intanet - Juya Hoto 90° & Jujjuya Hotuna',
        'description' => 'Juya hoto 90°, 180° ko 270° sannan ka jujjuya shi a kwance ko a tsaye don yin kamar madubi. Yana aiki a cikin burauzarka, ba a ɗora komai ba.',
        'faq' => [
            [
                'question' => 'Me yasa hotona yake a gefe?',
                'answer' => 'Wayoyi suna adana yadda aka riƙe su daban da hoton, kuma wasu manhajoji ba sa kula da hakan. Juya hoton nan ka sauke shi don gyara shi har abada.',
            ],
            [
                'question' => 'Yaya zan yi hoton madubi?',
                'answer' => 'Kunna Jujjuya a kwance don musanya hagu da dama, kamar a madubi. Jujjuya a tsaye yana juya shi sama ƙasa.',
            ],
            [
                'question' => 'Shin juyawa yana rage inganci?',
                'answer' => 'Hotunan PNG suna riƙe kowane pixel. Ana sake adana JPG da WebP da inganci mai yawa, don haka bambancin yana da wuyar gani sosai.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzarka ba zai iya buɗe wannan hoton ba. Gwada fayil na PNG, JPG, GIF ko WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 zuwa Hoto',
        'title' => 'Mai Dakile Base64 zuwa Hoto a Intanet',
        'description' => 'Liƙa Base64 ko URL na bayanai don duba hoton, ganin girmansa da sauke shi a matsayin fayil.',
        'faq' => [
            [
                'question' => 'Ina buƙatar farkon data:image/...?',
                'answer' => 'A\'a. Base64 mai sauƙi shi ma yana aiki. Ana gano nau\'in hoton daga bytes na farko na fayil ɗin.',
            ],
            [
                'question' => 'Waɗanne nau\'uka ake tallafawa?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO da AVIF, muddin burauzar ku za ta iya nuna su.',
            ],
        ],
        'labels' => [
            'invalid' => 'Wannan ba Base64 ingantacce ba ne',
            'not_image' => 'Wannan Base64 ba ya ƙunshe da hoton da burauzar ku za ta iya nunawa',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binary zuwa Rubutu',
        'title' => 'Mai Canza Binary zuwa Rubutu & ASCII a Intanet',
        'description' => 'Maida lambobin ASCII na binary, hex, octal ko decimal zuwa rubutu, da akasin haka. Yana goyon bayan UTF-8 da emoji.',
        'faq' => [
            [
                'question' => 'Me tsarin Decimal yake yi?',
                'answer' => 'Yana karantawa da rubuta lambobin haruffa, kamar 72 105 ga "Hi". Waɗannan lambobin ASCII ne na rubutun Turanci, kuma lambobin Unicode ne ga sauran abubuwa.',
            ],
            [
                'question' => 'Ina buƙatar sarari tsakanin bytes?',
                'answer' => 'A\'a. Dogon jeri kamar 0100100001101001 ana raba shi zuwa bytes na bit 8 ta atomatik.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" ba shi da inganci a wannan tsari',
            'byte_range' => '":token" ya fi girman byte ɗaya (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Ɓoye & Warware Rubutu',
        'title' => 'Ɓoye da Warware Rubutu a Intanet tare da AES-256',
        'description' => 'Ɓoye rubutu da kalmar sirri ta amfani da AES-256-GCM, sannan ku warware shi da kalmar sirri iri ɗaya.',
        'faq' => [
            [
                'question' => 'Ƙarfin ɓoyewar yana da yawa?',
                'answer' => 'Yana amfani da AES-256-GCM. Ana yin maɓallin daga kalmar sirrinku ta amfani da PBKDF2-SHA-256 tare da zagaye 250,000 da gishiri bazuwa, don haka dogon kalmar sirri shi ne mafi muhimmanci.',
            ],
            [
                'question' => 'Don me sakamakon yake canzawa kowane lokaci?',
                'answer' => 'Ana amfani da sabon gishiri bazuwa da IV kowane lokaci, don haka rubutu iri ɗaya ba ya ɓoyewa zuwa sakamako iri ɗaya. Kowane sakamako za a iya warwarewa.',
            ],
            [
                'question' => 'Zan iya warware rubutun da wasu kayan aiki suka yi?',
                'answer' => 'Rubutun wannan kayan aiki kawai. Sauran kayan aiki suna amfani da tsare-tsare daban-daban.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Burauzar ku ba ta goyon bayan ɓoyewa a nan ba. Yi amfani da shafi mai tsaro (https).',
            'password_required' => 'Shigar da kalmar sirri',
            'invalid' => 'Wannan ba rubutun da wannan kayan aiki ya ɓoye ba ne',
            'wrong_password' => 'Kalmar sirri ba daidai ba ce, ko kuma an canza rubutun',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Janareta Emoji Bazaar',
        'title' => 'Janareta Emoji Bazaar - Zaɓi Emoji Bazaar',
        'description' => 'Samu emoji bazaar daga dukkan nau\'o\'i ko kawai murmushi, dabbobi, abinci, tutoci da sauransu.',
        'faq' => [
            [
                'question' => 'Shin zaɓin yana da gaske bazaar ne?',
                'answer' => 'Eh. Suna amfani da janareta na lambobi bazaar mai tsaro na mai binciken ku.',
            ],
            [
                'question' => 'Me yasa wasu emoji ke kama daban?',
                'answer' => 'Kowane tsari yana zana emoji da nasa rubutun, don haka suna kama da ɗan bambanci a kan Apple, Android da Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Na\'urar Samar da Lambar 2FA',
        'title' => 'Na\'urar Samar da Lambar 2FA - Samu Lambobin 2FA daga Maɓallin Sirri (TOTP)',
        'description' => 'Manna maɓallin sirri na 2FA ko hanyar haɗin otpauth:// sannan ka samu lambar tabbatarwa ta mataki biyu mai lambobi 6 ta yanzu. Ana ƙirƙirar lambobin a cikin burauzarka kuma suna sabuntawa kai tsaye.',
        'faq' => [
            [
                'question' => 'Shin ana aika sirrin 2FA na zuwa wani wuri?',
                'answer' => 'A\'a. Ana ƙididdige lambobin a cikin burauzarka ta amfani da Web Crypto API. Ba a taɓa aika sirrinka zuwa sabar mu ba, kuma ba a adana shi.',
            ],
            [
                'question' => 'Ina zan samu maɓallin sirri na 2FA?',
                'answer' => 'Idan ka kunna tabbatarwa ta mataki biyu, yawancin shafuka suna nuna lambar QR tare da hanyar haɗin "ba za ka iya scan ba?" wadda take bayyana maɓallin, jerin haruffa A–Z da lambobi 2–7.',
            ],
            [
                'question' => 'Me ya sa ake ƙin lambata?',
                'answer' => 'Lambobin suna dogara ne da lokaci, don haka ka tabbata agogon na\'urarka daidai yake. Haka kuma ka duba adadin lambobi, tsawon lokaci da algorithm idan shafin yana amfani da saitunan da ba na yau da kullum ba.',
            ],
            [
                'question' => 'Zan iya amfani da shi don asusu da yawa?',
                'answer' => 'Eh. Saka kowane sirri ko hanyar haɗin otpauth:// a layinsa daban don ganin dukkan lambobin a lokaci guda.',
            ],
            [
                'question' => 'Shin in yi amfani da wannan maimakon manhajar authenticator?',
                'answer' => 'Yi amfani da shi don gwada sirri, saita asusu ko samun lamba lokacin da wayarka ba ta kusa. Don shiga kullum, ajiye sirrikanka a manhajar authenticator ko manajan kalmomin sirri.',
            ],
        ],
        'labels' => [
            'empty' => 'Manna maɓallin sirri na 2FA ko hanyar haɗin otpauth:// a hagu don ganin lambarsa.',
            'next' => 'Na gaba:',
            'refreshes' => 'Sabuwar lamba cikin daƙiƙa :seconds',
            'invalid_secret' => 'Wannan ba sahihin sirrin 2FA ba ne: :value. Yi amfani da haruffa A–Z da lambobi 2–7.',
            'invalid_uri' => 'Ba a iya karanta wannan hanyar haɗin otpauth:// ba.',
            'hotp_unsupported' => 'Ana tallafawa lambobi masu tushen lokaci kawai (otpauth://totp).',
            'needs_https' => 'Burauzarka tana ba da damar amfani da wannan kayan aiki ne kawai a shafi mai tsaro (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Mai Ƙirƙirar QR Code',
        'title' => 'Mai Ƙirƙirar QR Code Kyauta - Ƙirƙiri QR Code a matsayin SVG ko PNG',
        'description' => 'Mayar da hanyar haɗi, rubutu, shigar Wi-Fi ko katin tuntuɓa zuwa QR code. Zaɓi launuka, girma da gyaran kuskure, sannan ka sauke shi a matsayin SVG ko PNG. Ba sai an yi rajista ba, ba alamar ruwa.',
        'faq' => [
            [
                'question' => 'Shin waɗannan QR code suna ƙarewa?',
                'answer' => 'A\'a. Ana adana rubutun a cikin QR code ɗin kansa, ba a kan sabar ba, don haka yana aiki muddin abin da ke ciki yana aiki. Babu wani turawa na bin diddigi da za a iya kashewa.',
            ],
            [
                'question' => 'Shin in sauke SVG ko PNG?',
                'answer' => 'SVG hoto ne na vector wanda ke tsayawa a bayyane a kowane girma, don haka ya fi dacewa da bugawa da kayan ƙira. PNG hoto ne na pixel wanda ke aiki a ko\'ina, kamar a cikin takardu, hirarraki da shafukan yanar gizo.',
            ],
            [
                'question' => 'Wane mataki na gyaran kuskure ya kamata in zaɓa?',
                'answer' => 'Matsakaici (Medium) ya dace da yawancin amfani. Zaɓi Babba (High) idan za a buga code ɗin ƙarami, yana iya ƙazanta ko za a sa tambari a kansa. Ƙasa (Low) yana yin mafi ƙanƙantar code don dogon rubutu da ake nunawa a allo.',
            ],
            [
                'question' => 'Rubutu nawa ne ke shiga cikin QR code?',
                'answer' => 'Har zuwa bytes 2,953 na rubutu a matakin Ƙasa (Low), ko lambobi 7,089. Idan ka saka abubuwa da yawa, code ɗin yana yin yawa kuma yana wahalar da dubawa, don haka ka rage tsawon hanyoyin haɗi.',
            ],
            [
                'question' => 'Zan iya canza launuka?',
                'answer' => 'Eh. Shigar da kowane launin HEX, amma ka tabbatar code ɗin yana da duhu a kan bango mai haske tare da bambanci mai ƙarfi. Na\'urorin dubawa da yawa ba sa iya karanta code mai haske a kan bango mai duhu.',
            ],
            [
                'question' => 'Ana aika rubutuna zuwa wani wuri?',
                'answer' => 'A\'a. Ana ƙirƙirar QR code ɗin a cikin burauzarka, don haka rubutun, har da kalmomin sirri na Wi-Fi, ba ya taɓa isa sabarorinmu.',
            ],
            [
                'question' => 'Zan iya saka tambarina (logo)?',
                'answer' => 'Eh. Danna Buɗe fayil kusa da Logo, sannan ka zaɓi hoto. Za a sanya shi a tsakiyar lambar, kuma lambar za ta koma Babban gyaran kuskure domin ta ci gaba da karantuwa. Ka tabbata girman logo bai wuce 30% ba, sannan ka gwada lambar da wayarka.',
            ],
        ],
        'labels' => [
            'details' => 'Sigar :version · modules :modules × :modules',
            'too_long' => 'Wannan rubutun ya yi tsayi da yawa ga QR code. A wannan matakin gyaran kuskure iyaka shi ne bytes :limit. Rage rubutun ko zaɓi mataki mafi ƙasa.',
            'invalid_color' => '":value" ba launi ne mai inganci ba. Yi amfani da lambar HEX kamar #000000.',
            'logo_level' => 'Babban gyaran kuskure (logo)',
            'invalid_logo' => 'Dole logo ya zama fayil ɗin hoto, kamar PNG, JPG ko SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Mai Ƙirƙirar QR na Banki na Vietnam',
        'title' => 'Mai Ƙirƙirar QR na Banki na Vietnam - Ƙirƙiri QR Code na Aika Kuɗi ta Banki (Na Tsaye ko Mai Canzawa)',
        'description' => 'Ƙirƙiri QR code na aika kuɗi ta banki wanda duk manhajar banki ta Vietnam za ta iya scan. Zaɓi banki, shigar da lambar asusu, sannan ƙara adadin kuɗi da bayanin aikawa don samun QR code mai canzawa.',
        'faq' => [
            [
                'question' => 'Mene ne bambanci tsakanin QR code na tsaye da mai canzawa?',
                'answer' => 'QR code na tsaye yana ɗauke da bankinka da lambar asusunka kawai, don haka mai biyan kuɗi shi ne zai shigar da adadin. Za ka iya buga shi sau ɗaya ka yi amfani da shi a kowane biyan kuɗi. QR code mai canzawa yana ɗauke da adadin kuɗin ma, don haka mai biyan kuɗi sai dai ya tabbatar da aikawar. Ƙirƙiri sabo ga kowane oda ko takardar kuɗi.',
            ],
            [
                'question' => 'Waɗanne manhajoji ne za su iya scan ɗinsa?',
                'answer' => 'Duk manhajar banki a Vietnam da ke goyon bayan aika kuɗi ta NAPAS 247, ciki har da Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB da VPBank, tare da wallet kamar MoMo da ZaloPay.',
            ],
            [
                'question' => 'Shin QR code mai canzawa yana ƙarewa?',
                'answer' => 'A\'a. "Mai canzawa" a nan yana nufin code ɗin ya ƙunshi adadin kuɗi, ba wai an adana shi a intanet ba. Bayanan suna cikin code ɗin kansa, don haka yana aiki muddin asusun yana buɗe.',
            ],
            [
                'question' => 'Me ya sa ake cire alamomin sauti daga bayanin aikawa na?',
                'answer' => 'Bankuna suna karɓar haruffa marasa alamomin sauti, lambobi da sarari kawai a bayanin aikawa, don haka "Thanh toán" ya zama "Thanh toan". Bayanin zai iya kaiwa haruffa 50 a mafi yawa.',
            ],
            [
                'question' => 'Shin dole ne in shigar da sunan mai asusun?',
                'answer' => 'A\'a. Manhajar bankin mai biyan kuɗi tana nemo suna daga banki da lambar asusu, ta nuna shi kafin a tabbatar da aikawar, don mai biyan kuɗi ya duba.',
            ],
            [
                'question' => 'Shin ana aika bayanan bankina zuwa wani wuri?',
                'answer' => 'A\'a. Ana ƙirƙirar QR code a cikin browser ɗinka, don haka lambar asusunka, adadin kuɗi da bayanin ba sa isa ga sabobinmu.',
            ],
            [
                'question' => 'Me ake amfani da ID na ciniki?',
                'answer' => 'Yi amfani da shi don lambar oda, takardar kuɗi ko booking, don ka iya daidaita kowane biyan kuɗi. Ana adana shi a filin reference na QR code, kuma ana ƙara shi a farkon bayanin aikawa, saboda yawancin bankuna suna nuna bayanin ne kawai a statement ɗinka. Yi amfani da haruffa da lambobi kawai, har zuwa 25.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Lambar asusunka a manhajar banki, ba tare da sarari ba. Ba lambar katinka ba.',
            'hint_type_static' => 'Yana ɗauke da asusunka kawai. Mai biyan kuɗi ne zai shigar da adadin, don haka za ka iya buga shi sau ɗaya ka sake amfani da shi.',
            'hint_type_dynamic' => 'Yana ɗauke da adadin kuɗi, don haka mai biyan kuɗi sai dai ya tabbatar. Ƙirƙiri sabon code ga kowane biyan kuɗi.',
            'hint_transaction_id' => 'Lambar oda ko takardar kuɗi, don daidaita biyan kuɗin. Ana ƙara shi a farkon bayanin aikawa.',
            'hint_note' => 'Ana nuna shi a aikawar. Ana cire alamomin sauti ta atomatik.',
            'placeholder_account' => 'misali 0123456789',
            'placeholder_amount' => 'misali 250000',
            'placeholder_transaction_id' => 'misali DH1024',
            'placeholder_note' => 'misali Biyan kuɗin oda',
            'any_amount' => 'Mai biyan kuɗi ne zai shigar da adadin',
            'invalid_account' => 'Shigar da lambar asusu mai inganci: har zuwa haruffa ko lambobi 19.',
            'invalid_bank' => 'Zaɓi banki daga jerin.',
            'invalid_amount' => 'Shigar da adadin kuɗi don QR code mai canzawa, ko zaɓi Na tsaye don mai biyan kuɗi ya shigar da shi.',
            'note_too_long' => 'ID na ciniki da bayanin aikawa tare ba za su wuce haruffa :max ba.',
            'invalid_transaction_id' => 'ID na ciniki zai iya ƙunsar haruffa da lambobi kawai, har zuwa :max.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Lamba Zuwa Kalmomi',
        'title' => 'Mai Canza Lamba Zuwa Kalmomi Kyauta Ta Intanet',
        'description' => 'Rubuta lambobi da kalmomi cikin Turanci, Sifaniyanci, Vietnamanci ko Jafanci, har da ƙididdigar goma.',
        'faq' => [
            [
                'question' => 'Lamba mai girma nawa ce zai iya rubutawa?',
                'answer' => 'Har lambobi 30, tare da kowane adadin ƙididdigar goma.',
            ],
            [
                'question' => 'Ta yaya ake karanta ƙididdigar goma?',
                'answer' => 'Lamba-lamba bayan alamar goma, kamar "uku aya ɗaya huɗu" ga 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba: :value',
            'too_large' => 'Lambobi za su iya ƙunshe har lambobi :digits',
        ],
    ],

    'toml-validator' => [
        'name' => 'Mai Tabbatar da TOML',
        'title' => 'Mai Tabbatar da TOML Ta Intanet - Duba Tsarin TOML',
        'description' => 'Duba fayilolin TOML kamar Cargo.toml ko pyproject.toml don kurakuran tsari, tare da ainihin layi da ginshiƙi.',
        'faq' => [
            [
                'question' => 'Wane sigar TOML ake goyon baya?',
                'answer' => 'TOML 1.0, sigar yanzu da Cargo, Poetry, uv da yawancin sauran kayan aiki ke amfani da ita.',
            ],
            [
                'question' => 'Shin an loda fayil na?',
                'answer' => 'A\'a. Ana nazarin fayil ɗin a mai binciken ku.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML maras inganci',
            'location' => 'layi :line, ginshiƙi :column',
            'valid' => 'Ingantaccen TOML.',
            'summary' => ':tables teburi da :keys maɓalli.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Mai Tabbatar da JavaScript',
        'title' => 'Mai Tabbatar da JavaScript Ta Intanet - Duba Tsarin JS',
        'description' => 'Nemo kurakuran tsarin JavaScript tare da ainihin layi da ginshiƙi. Ana nazarin lambar ku kawai, ba a taɓa gudanar da ita ba.',
        'faq' => [
            [
                'question' => 'Shin lambata tana gudana?',
                'answer' => 'A\'a. Ana nazarin ta ne kawai da mai nazarin acorn, don haka babu abin da ake aiwatarwa a cikinta.',
            ],
            [
                'question' => 'Yana duba kwari ko salo?',
                'answer' => 'A\'a. Yana duba tsari ne kawai: baka, waƙafi, kalmomin shiga da sauransu. Mai duba lambar kamar ESLint ne ke gano kwari da matsalolin salo.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript maras inganci',
            'location' => 'layi :line, ginshiƙi :column',
            'valid' => 'Ba a sami kurakuran tsari ba.',
            'summary' => 'An nazarta a matsayin :type tare da bayanai na matakin sama :statements.',
            'module' => 'tsarin module',
            'script' => 'rubutun script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Mai Canza Lua',
        'title' => 'Mai Tsara & Mai Tsara Lambar Lua Kan Layi',
        'description' => 'Tsara lambar Lua tare da daidaitaccen shiga da tazara. Yana amfani da StyLua, shahararren mai tsara Lua.',
        'faq' => [
            [
                'question' => 'Wadanne nau\'ikan Lua ake goyon baya?',
                'answer' => 'Lua 5.1 zuwa 5.4 da Luau (Roblox).',
            ],
            [
                'question' => 'Ana loda lambar tawa?',
                'answer' => 'A\'a. StyLua yana aiki a cikin burauzar ku a matsayin WebAssembly, don haka lambar tana zama a na\'urarku.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba a iya tsara Lua ba',
            'location' => 'layi :line, kolo :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Mai Canza JSON zuwa JSONL',
        'title' => 'Mai Canza JSON zuwa JSONL (JSON Lines) Kan Layi',
        'description' => 'Mayar da jerin JSON zuwa JSON Lines, abu daya a kowane layi, ko mayar da JSONL zuwa jerin JSON.',
        'faq' => [
            [
                'question' => 'Menene JSONL?',
                'answer' => 'JSON Lines tsari ne na rubutu mai darajar JSON guda daya a kowane layi. Ana amfani da shi wajen rajistan bayanai, fitar da bayanai da saitin bayanan koyon injina saboda ana iya karanta shi layi-layi.',
            ],
            [
                'question' => 'Me zai faru idan JSON dina ba jerin ba ne?',
                'answer' => 'Abu guda daya zai zama layi guda daya.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON mara inganci',
            'location' => 'layi :line, kolo :column',
            'invalid_line' => 'JSON mara inganci a layi :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Mai Canza TOML zuwa JSON',
        'title' => 'Mai Canza TOML zuwa JSON Kan Layi',
        'description' => 'Canza fayilolin saitin TOML zuwa JSON. Ana goyon bayan teburi, jerin teburi da kwanaki.',
        'faq' => [
            [
                'question' => 'Ta yaya ake canza kwanakin TOML?',
                'answer' => 'Kwanaki da lokuta suna zama kirtani na ISO 8601, saboda JSON ba shi da nau\'in kwanan wata.',
            ],
            [
                'question' => 'Ana loda fayil na?',
                'answer' => 'A\'a. Canzawar tana gudana a cikin burauzar ku.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML mara inganci',
            'location' => 'layi :line, kolo :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Mai Canza JSON zuwa TOML',
        'title' => 'Mai Canza JSON zuwa TOML Kan Layi',
        'description' => 'Canza JSON zuwa TOML don fayilolin saiti. Abubuwan da ke cikin wasu abubuwa suna zama teburi.',
        'faq' => [
            [
                'question' => 'Me ke faruwa da darajojin null?',
                'answer' => 'TOML ba shi da null, don haka ana barin maɓallan da darajar null.',
            ],
            [
                'question' => 'Me yasa JSON dole ne ya zama abu?',
                'answer' => 'Takardar TOML koyaushe teburin maɓalli ne, don haka matakin farko na JSON dole ne ya zama abu, ba jerin ko daraja guda ɗaya ba.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON mara inganci',
            'location' => 'layi :line, kolo :column',
            'needs_object' => 'Matakin farko dole ne ya zama abu na JSON, misali {"name": "app"}.',
            'cannot_convert' => 'Ba a iya canzawa zuwa TOML ba',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Mai Canza HTML zuwa JSX',
        'title' => 'HTML zuwa JSX Mai Canza Lamba don React',
        'description' => 'Canza HTML zuwa JSX don React: className, htmlFor, abubuwan style (objects), sifofi cikin camelCase da tags masu rufe kansu.',
        'faq' => [
            [
                'question' => 'Me yake canzawa?',
                'answer' => 'class yana zama className, for yana zama htmlFor, salon inline yana zama objects, sifofi kamar tabindex suna zama camelCase, tags marasa rufewa ana rufe su da kansu, kuma comments suna zama JSX comments.',
            ],
            [
                'question' => 'Shin HTML yana aiki?',
                'answer' => 'A\'a. Ana karanta shi a cikin template maras aiki, don haka scripts da event handlers ba sa gudana.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Mai Samar da Teburin Markdown',
        'title' => 'Mai Samar da Teburin Markdown daga Excel ko CSV',
        'description' => 'Liƙa sel daga Excel, Google Sheets ko CSV, ka samu teburin Markdown mai tsari sosai.',
        'faq' => [
            [
                'question' => 'Ina teburin yake aiki?',
                'answer' => 'A GitHub, GitLab, Notion, Obsidian da duk inda ke goyon bayan teburan GitHub-flavored Markdown.',
            ],
            [
                'question' => 'Me game da alamar | a cikin sel na?',
                'answer' => 'Ana rubuta ta a matsayin \\| don kada ta karya teburin.',
            ],
        ],
        'labels' => [
            'empty' => 'Ba a sami layuka ba',
            'column' => 'Shafi :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Mai Samar da Teburin LaTeX',
        'title' => 'Mai Samar da Teburin LaTeX daga Excel ko CSV',
        'description' => 'Liƙa sel daga maƙunsar bayanai ko CSV, ka samu LaTeX tabular, tare da rubuta haruffa na musamman yadda ya kamata.',
        'faq' => [
            [
                'question' => 'Ana sarrafa haruffa na musamman?',
                'answer' => 'Eh. Haruffa irin su &, %, $, # da _ ana rubuta su ta hanyar da ta dace don teburin ya yi compile.',
            ],
            [
                'question' => 'Zan iya cire iyakokin?',
                'answer' => 'Eh. Kashe Borders don samun tebur mai tsabta tare da layi ɗaya a ƙarƙashin kanun.',
            ],
        ],
        'labels' => [
            'empty' => 'Ba a sami layuka ba',
            'caption' => 'Taken teburi',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Mai Canza Inci zuwa Pixels',
        'title' => 'Mai Canza Inci zuwa Pixels (da Pixels zuwa Inci)',
        'description' => 'Canza inci zuwa pixels da baya a kowane DPI, don allo, bugu da girman hotuna.',
        'faq' => [
            [
                'question' => 'Wane DPI zan yi amfani da shi?',
                'answer' => '96 don CSS da yawancin allo, 72 don tsofaffin Mac da wasu kayan aikin zane, sai 300 don bugu.',
            ],
            [
                'question' => 'Zan iya canza dabi\'u da yawa?',
                'answer' => 'Eh. Shigar da ƙima ɗaya a kowane layi.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI dole ne ya fi 0 girma',
            'invalid' => 'Ba lamba ba ce: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Mai Canza Lambobin Roman',
        'title' => 'Mai Canza Lambobin Roman & Mai Canza Kwanan Wata don Tattoo',
        'description' => 'Canza lambobi zuwa lambobin Roman da baya, kuma ka mayar da kwanan wata zuwa lambobin Roman don tattoo da zanen ƙarfe.',
        'faq' => [
            [
                'question' => 'Ta yaya zan rubuta kwanan wata da lambobin Roman?',
                'answer' => 'Shigar da shi da digo, slash ko dash, misali 12.25.2020. Kowane ɓangare ana canza shi kuma ana kiyaye alamomin raba: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Menene mafi girman lamba?',
                'answer' => '3999 (MMMCMXCIX), mafi girman lamba a cikin daidaitattun lambobin Roman.',
            ],
        ],
        'labels' => [
            'range' => ':value ya fita daga iyaka. Lambobin Roman suna daga 1 zuwa 3999.',
            'invalid' => 'Ba lamba ko lambar Roman ba ce: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Na\'urar Lissafin Saurin Kallo',
        'title' => 'Na\'urar Lissafin Saurin Kallo don Bidiyo & Podcast',
        'description' => 'Gano tsawon lokacin bidiyo, darasi ko podcast a 1.25×, 1.5×, 2× ko kowane gudu.',
        'faq' => [
            [
                'question' => 'Wane tsarin lokaci zan iya shigarwa?',
                'answer' => '1:23:45, 23:45, adadin daƙiƙoƙi, ko 1h 20m 30s.',
            ],
            [
                'question' => 'Zan iya ƙara jerin bidiyo gaba ɗaya?',
                'answer' => 'Shigar da tsawon lokaci ɗaya a kowane layi don ganin kowanne a sabon gudu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba tsawon lokaci ba ne: :value',
            'saves' => 'yana adana :time',
            'adds' => 'yana ƙara :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Multiline String na JSON',
        'title' => 'Mai Canza Multiline String na JSON - Rufe Rubutu don JSON',
        'description' => 'Mayar da rubutu mai layuka da yawa zuwa JSON string tare da \\n da alamomin magana da aka rufe, ko mayar da JSON string zuwa rubutu.',
        'faq' => [
            [
                'question' => 'Me yasa JSON strings ba sa iya ratsa layuka?',
                'answer' => 'JSON ba ya barin karyawar layi kai tsaye a cikin strings. Dole ne a rubuta su a matsayin \\n, da alamomin magana a matsayin \\".',
            ],
            [
                'question' => 'Zan iya mayarwa baya?',
                'answer' => 'Eh. Zaɓi Decode, ko danna Swap, don mayar da JSON string zuwa rubutu na yau da kullum.',
            ],
        ],
        'labels' => [
            'invalid' => 'Wannan ba ingantaccen JSON string ba ne',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Layi Da Yawa zuwa Layi Ɗaya',
        'title' => 'Mai Canza Layi Da Yawa zuwa Layi Ɗaya - Haɗa Layuka a Yanar Gizo',
        'description' => 'Haɗa layuka da yawa zuwa layi ɗaya tare da sarari, waƙafi ko kowane alamar raba.',
        'faq' => [
            [
                'question' => 'Zan iya yin jerin da waƙafi ke raba?',
                'answer' => 'Eh. Zaɓi Comma ko Comma + space a matsayin alamar raba.',
            ],
            [
                'question' => 'Me Trim lines ke yi?',
                'answer' => 'Yana cire sarari a farko da ƙarshen kowane layi, kuma yana share layukan da babu komai.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Mai Samar da Ƙaramin Rubutu',
        'title' => 'Mai Samar da Ƙaramin Rubutu - ᴛɪɴʏ Text, Superscript & Subscript',
        'description' => 'Yi ƙaramin rubutu da harrufan small caps, superscript da subscript da za ka iya liƙawa ko\'ina.',
        'faq' => [
            [
                'question' => 'Me yasa wasu harrufa suke zama na al\'ada?',
                'answer' => 'Unicode ba ta da ƙaramin sigar kowace harafi, musamman a subscript. Ana barin waɗannan harrufa yadda suke.',
            ],
            [
                'question' => 'Ina zan iya amfani da shi?',
                'answer' => 'A cikin bayanan shafukan sada zumunta, sunayen masu amfani, hira da takardu. Rubutun Unicode ne kawai, ba font ba.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Ƙananan harafi (small caps)',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Mai Samar da Rubutu a Tsaye',
        'title' => 'Mai Samar da Rubutu a Tsaye - Rubuta Rubutu Daga Sama Zuwa Ƙasa',
        'description' => 'Rubuta rubutu a tsaye, daga sama zuwa ƙasa. Kowane layi ya zama ginshiƙi, daga hagu zuwa dama ko daga dama zuwa hagu.',
        'faq' => [
            [
                'question' => 'Ta yaya zan yi ginshiƙai da yawa?',
                'answer' => 'Rubuta kowane ginshiƙi a layinsa na shigarwa.',
            ],
            [
                'question' => 'Yana aiki da Jafananci da Sinanci?',
                'answer' => 'Eh. Zaɓi Dama zuwa hagu don tsarin tsaye na gargajiya.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Mai Samar da Rubutun Glitch',
        'title' => 'Mai Samar da Rubutun Glitch - Rubutun Zalgo Mai Ban Tsoro',
        'description' => 'Mayar da rubutu zuwa rubutun glitch (Zalgo) mai ban tsoro ta amfani da alamomin Unicode da aka tara. Kwafi ka liƙa a duk inda kake so.',
        'faq' => [
            [
                'question' => 'Ta yaya rubutun glitch yake aiki?',
                'answer' => 'An ƙara alamomin haɗin Unicode sama, ta tsakiya da ƙasa da kowane harafi. Suna tarawa su mamaye layukan da ke kusa.',
            ],
            [
                'question' => 'Shin zai nuna a ko\'ina?',
                'answer' => 'Yawancin manhajoji suna nuna shi, amma wasu shafuka suna iyakance ko cire alamomin haɗin. Yi amfani da Ƙarancin ƙarfi don samun sakamako mafi kyau.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Ma\'aunin Karanta Rubutu',
        'title' => 'Ma\'aunin Matakin Karatu na Flesch-Kincaid & Mai Lissafin Karatu',
        'description' => 'Samo maki na Flesch Reading Ease da matakin karatu na Flesch-Kincaid na rubutun Turanci.',
        'faq' => [
            [
                'question' => 'Menene kyakkyawan maki?',
                'answer' => 'Ga masu karatu na gabaɗaya, nufi Reading Ease na 60 ko sama, ko matakin karatu na 8 ko ƙasa.',
            ],
            [
                'question' => 'Yana aiki da wasu harsuna?',
                'answer' => 'An ƙirƙiri dabarun ne don Turanci. Sakamako ga wasu harsuna ba abin dogaro ba ne.',
            ],
        ],
        'labels' => [
            'no_words' => 'Shigar da wasu rubutun Turanci',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Matakin Karatu na Flesch-Kincaid',
            'sentences' => 'Jimloli',
            'words' => 'Kalmomi',
            'syllables' => 'Sillabi',
            'words_per_sentence' => 'Kalmomi a kowace jumla',
            'syllables_per_word' => 'Sillabi a kowace kalma',
            'very_easy' => 'Mai sauƙi sosai',
            'easy' => 'Mai sauƙi',
            'fairly_easy' => 'Ya ɗan yi sauƙi',
            'standard' => 'Turanci mai sauƙi',
            'fairly_difficult' => 'Ya ɗan yi wahala',
            'difficult' => 'Mai wahala',
            'very_difficult' => 'Mai wahala sosai',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Mai Samar da Launi Bazuwar',
        'title' => 'Mai Samar da Launi Bazuwar - HEX, RGB & HSL',
        'description' => 'Samar da launuka bazuwar a matsayin HEX, RGB ko HSL, daga kowane launi ko kawai sautunan pastel, masu haske ko duhu.',
        'faq' => [
            [
                'question' => 'Ta yaya ake zaɓar launuka?',
                'answer' => 'Ana zaɓar launi (hue), jikewa (saturation) da haske (lightness) bazuwar cikin kewayon sautin da ka zaɓa.',
            ],
            [
                'question' => 'Zan iya kwafin launi ɗaya?',
                'answer' => 'Eh. Danna samfurin launi don kwafin ƙimarsa.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Mai Samar Kalmar Sirri Mai Sauƙin Tunawa',
        'title' => 'Mai Samar Kalmar Sirri Mai Sauƙin Tunawa - Jimlolin Sirri Na Bazuwa',
        'description' => 'Ƙirƙiri kalmomin sirri masu ƙarfi da aka yi da kalmomi na bazuwa, waɗanda suke da sauƙin tunawa da bugawa.',
        'faq' => [
            [
                'question' => 'Shin waɗannan kalmomin sirri suna da tsaro?',
                'answer' => 'Eh, idan sun yi tsayi isa. Kowace kalma tana ƙara kimanin bits 8.8 na bazuwa; kalmomi 5 tare da lamba suna ba da kimanin bits 51. Yi amfani da kalmomi 6 ko fiye don muhimman asusun ajiya.',
            ],
            [
                'question' => 'Ana aika kalmomin sirri zuwa wani wuri?',
                'answer' => 'A\'a. Ana yin su a cikin burauzarka ta amfani da mai samar da lambobi na bazuwa mai tsaro.',
            ],
        ],
        'labels' => [
            'strength' => 'Kowane kalmar sirri tana da kimanin bits :bits na bazuwa.',
        ],
    ],

    'username-generator' => [
        'name' => 'Mai Samar Da Sunan Mai Amfani',
        'title' => 'Mai Samar Da Sunan Mai Amfani Na Bazuwa Don Wasanni da Twitch',
        'description' => 'Samar da sunayen mai amfani na musamman don wasanni, Twitch, shafukan sada zumunta ko asusun gwaji.',
        'faq' => [
            [
                'question' => 'Ta yaya ake yin sunaye?',
                'answer' => 'Ana haɗa sifa da suna na bazuwa, tare da lamba ta zaɓi don sa su zama na musamman.',
            ],
            [
                'question' => 'Shin waɗannan sunaye suna samuwa?',
                'answer' => 'Suna na bazuwa ne, don haka ka duba a shafin da kake son amfani da shi.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Mai Samar Da Eh ko A\'a',
        'title' => 'Mai Samar Da Eh ko A\'a - Mai Yanke Shawara Na Bazuwa',
        'description' => 'Ba ka iya yanke shawara ba? Samu amsar eh ko a\'a ta bazuwa, tare da "watakila" a matsayin zaɓi.',
        'faq' => [
            [
                'question' => 'Amsar tana da gaske ta bazuwa ne?',
                'answer' => 'Eh. Kowace amsa tana da damar faruwa daidai, ana zaɓar ta ta amfani da mai samar da lambobi na bazuwa mai tsaro na burauzarka.',
            ],
            [
                'question' => 'Zai iya cewa watakila?',
                'answer' => 'Eh. Kunna zaɓin Haɗa "Watakila".',
            ],
        ],
        'labels' => [
            'yes' => 'Eh',
            'no' => 'A\'a',
            'maybe' => 'Watakila',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Mai Samar Da Gaskiya ko Ƙalubale',
        'title' => 'Mai Samar Da Gaskiya ko Ƙalubale - Tambayoyi da Ƙalubale Na Bazuwa',
        'description' => 'Samu tambayoyin gaskiya da ƙalubale na bazuwa don bukukuwa da dare na wasanni. Sun dace da iyali.',
        'faq' => [
            [
                'question' => 'Shin tambayoyin sun dace da iyali?',
                'answer' => 'Eh. Dukkan tambayoyi da ƙalubale sun dace da abokai da iyali.',
            ],
            [
                'question' => 'A waace harshe ne saƙonnin suke?',
                'answer' => 'Tambayoyin da ƙalubalen suna cikin Turanci.',
            ],
        ],
        'labels' => [
            'truth' => 'Gaskiya',
            'dare' => 'Ƙalubale',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Kalmar Karyar Harshe Ta Bazuwa',
        'title' => 'Mai Samar Da Kalmar Karyar Harshe Ta Bazuwa',
        'description' => 'Samu kalmar karyar harshe ta gargajiya ta Turanci ta bazuwa don motsa furuci ko ƙalubalantar abokai.',
        'faq' => [
            [
                'question' => 'Ta yaya zan yi amfani da su?',
                'answer' => 'Faɗi kowace sau uku, da sauri a kowane lokaci. Suna da kyau don motsa magana da dumama kafin jawabai.',
            ],
            [
                'question' => 'A waace harshe suke?',
                'answer' => 'Waɗannan ƙwararrun tatsuniyoyin harshen Turanci ne na gargajiya.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Janareta na Karin Magana na Bazuwar',
        'title' => 'Janareta na Karin Magana na Bazuwar - Karin Magana na Turanci',
        'description' => 'Samu karin magana na gargajiya na Turanci da aka zaɓa bazuwar don kwarin gwiwa, darussa ko tsokanar rubutu.',
        'faq' => [
            [
                'question' => 'Daga ina karin maganganun suka fito?',
                'answer' => 'Su shahararrun maganganu ne na gargajiya na Turanci.',
            ],
            [
                'question' => 'Zan iya samun wani?',
                'answer' => 'Eh. Danna Ƙirƙira don sabon karin magana.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Janareta na Tambayoyin Ilimi na Bazuwar',
        'title' => 'Tambayoyin Ilimi na Bazuwar da Amsoshi',
        'description' => 'Samu tambayoyin ilimin gama-gari na bazuwar da amsoshinsu don tambayoyin gasa da dare na wasanni.',
        'faq' => [
            [
                'question' => 'Waɗanne fannoni ne aka rufe?',
                'answer' => 'Kimiyya, ƙasa, yanayi, jikin ɗan adam, lambobi da sauransu.',
            ],
            [
                'question' => 'A wane harshe ne tambayoyin suke?',
                'answer' => 'Tambayoyin suna cikin Turanci.',
            ],
        ],
        'labels' => [
            'question' => 'Tambaya',
            'answer' => 'Amsa',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Janareta na Kalmomi na Bazuwar',
        'title' => 'Janareta na Kalmomi na Bazuwar - Sunaye, Kalmomin Faransanci da Sipaniya',
        'description' => 'Samu sunaye, siffofi ko aikatau na Turanci na bazuwar, ko kalmomin Faransanci da Sipaniya tare da ma\'anarsu.',
        'faq' => [
            [
                'question' => 'Me zan iya amfani da kalmomin bazuwar a kai?',
                'answer' => 'Zane-zane, ra\'ayoyin rubutu, wasannin kalmomi, sunaye da motsa jiki a harshe.',
            ],
            [
                'question' => 'Shin kalmomin Faransanci da Sipaniya suna da fassara?',
                'answer' => 'Eh. Kowacce tana nuna ma\'anarta ta Turanci a cikin baka.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Janareta na Sunayen Jafananci na Bazuwar',
        'title' => 'Janareta na Sunayen Jafananci na Bazuwar tare da Kanji',
        'description' => 'Samu sunayen Jafananci na bazuwar a rubutun kanji tare da karatunsu na romaji, ta amfani da sunayen iyali da na farko da aka saba.',
        'faq' => [
            [
                'question' => 'Shin waɗannan sunayen Jafananci ne na gaske?',
                'answer' => 'Eh. Suna haɗa sunayen iyali na Jafananci da aka saba da sunayen farko da suka shahara.',
            ],
            [
                'question' => 'Me yasa sunan iyali yake zuwa da farko?',
                'answer' => 'A Jafananci sunan iyali yana zuwa da farko. Romaji a cikin baka yana bin tsarin sunan farko da farko wanda aka saba a Turanci.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Janareta na Sunayen Tatsuniya',
        'title' => 'Janareta na Sunayen Tatsuniya - Dwarf, Mayu, Vampire & Sunayen D&D',
        'description' => 'Ƙirƙiri sunaye ga haruffan tatsuniya: elves, dwarves, mayu, vampires, dragonborn, tieflings, alloli da sauransu.',
        'faq' => [
            [
                'question' => 'Shin sunayen sun bambanta?',
                'answer' => 'An gina su daga sassan kalmomi da taken girma, don haka kuna samun sabbin haɗuwa da yawa.',
            ],
            [
                'question' => 'Zan iya amfani da su a wasana ko littafina?',
                'answer' => 'Eh. Ana samar da sunayen ta atomatik, don haka ku yi amfani da su yadda kuke so.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Janareta na Sunayen Wurare',
        'title' => 'Janareta na Sunayen Gari, Masarauta da Makaranta na Tatsuniya',
        'description' => 'Samar da sunaye don garuruwa, masarautu, wuraren tarihi, makarantun sihiri da makarantu, tare da ra\'ayoyin wurin labari.',
        'faq' => [
            [
                'question' => 'Menene wurin labari?',
                'answer' => 'Ra\'ayi a layi ɗaya game da inda labari ke faruwa, kamar birni mai iyo inda ba a yi ruwan sama ba cikin shekara ɗari.',
            ],
            [
                'question' => 'Zan iya amfani da sunayen a wasana ko littafina?',
                'answer' => 'Eh. An samar da su ta na\'ura, don haka ka yi amfani da su yadda kake so.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Mai Samar da Taken Littafi',
        'title' => 'Mai Samar da Taken Littafi - Almara, Asiri, Soyayya & Kimiyyar Gaba',
        'description' => 'Samu ra\'ayoyin taken littafi don labarun almara, asiri, soyayya, kimiyyar gaba da na tsoro.',
        'faq' => [
            [
                'question' => 'Shin waɗannan taken littattafai ne na gaske?',
                'answer' => 'A\'a. An yi su ne daga tsari, kuma gajeren take na iya zama daidai da wani littafi da ake da shi.',
            ],
            [
                'question' => 'Zan iya zaɓar nau\'i?',
                'answer' => 'Eh, ko kuma zaɓi Kowane don gauraya.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Mai Samar da Kayan Sutturar Halloween',
        'title' => 'Mai Samar da Ra\'ayin Kayan Sutturar Halloween Bazuwar',
        'description' => 'Samu ra\'ayoyin kayan sutturar Halloween bazuwar don mutum ɗaya ko gungun mutane gaba ɗaya.',
        'faq' => [
            [
                'question' => 'Wane irin ra\'ayoyi yake bayarwa?',
                'answer' => 'Wani sabon salo tare da hali na gargajiya, kamar vampire mai rawa ko mummy mai barci.',
            ],
            [
                'question' => 'Yana da kayan sutturar gungu?',
                'answer' => 'Eh. Kunna Kayan sutturar gungu don ra\'ayoyi ga abokai da iyalai.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Mai Samar da Wasanni Bazuwar',
        'title' => 'Mai Samar da Wasa Bazuwar',
        'description' => 'Zaɓi wasanni bazuwar don wasanni, darussan motsa jiki, tambayoyin zane ko gwada wani sabon abu.',
        'faq' => [
            [
                'question' => 'Wasanni nawa ne akwai?',
                'answer' => 'Sama da 60, daga harbin baka zuwa yoga.',
            ],
            [
                'question' => 'Zai iya zaɓa ba tare da maimaitawa ba?',
                'answer' => 'Eh. Kowane jeri ba ya maimaita wasa.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Mai Canza Tsawo',
        'title' => 'Mai Canza Tsawo: Mita, Ƙafa, Inci, Mil & Ƙari',
        'description' => 'Canza tsakanin tsawon awo da na Imperial: milimita, santimita, mita, kilomita, inci, ƙafa, yadi, mil da mil na teku.',
        'faq' => [
            [
                'question' => 'Santimita nawa ne a cikin inci ɗaya?',
                'answer' => 'Daidai 2.54. An ayyana inci a matsayin 25.4 mm tun 1959.',
            ],
            [
                'question' => 'Zan iya haɗa raka\'o\'i a jeri ɗaya?',
                'answer' => 'Eh. Ƙara raka\'a bayan lamba, kamar 6 ft ko 12 in, kuma layin zai canza daga wannan raka\'a.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Raka\'a da ba a sani ba: :value',
            'unknown_unit' => 'Zaɓi raka\'a da za a canza daga gare ta da zuwa gare ta',
        ],
    ],

    'weight-converter' => [
        'name' => 'Mai Canza Nauyi',
        'title' => 'Mai Canza Nauyi: Kilogiram, Fam, Oz, Stones & Ƙari',
        'description' => 'Canza nauyi da yawa tsakanin gram, kilogiram, tan, oz, fam, stones, tan na Amurka da na Birtaniya da carat.',
        'faq' => [
            [
                'question' => 'Fam nawa ne a cikin kilogiram ɗaya?',
                'answer' => 'Kimanin 2.2046. Fam ɗaya daidai yake da 0.45359237 kg.',
            ],
            [
                'question' => 'Menene bambanci tsakanin tan ɗin Amurka da tan ɗin Birtaniya?',
                'answer' => 'Tan ɗin Amurka (gajere) yana da lb 2,000, kimanin kg 907. Tan ɗin Birtaniya (dogo) yana da lb 2,240, kimanin kg 1,016. Tan ɗin mita (metric tonne) yana da kg 1,000.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san ma\'aunin ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi da zuwa gare shi',
        ],
    ],

    'volume-converter' => [
        'name' => 'Mai Canza Girma',
        'title' => 'Mai Canza Girma: Lita, Galan, Kofi, Oz na Ruwa & Sauransu',
        'description' => 'Canza girman ruwa da na girki tsakanin milliliter, lita, mita cubic, teaspoon, tablespoon, kofi, pint, quart da galan na Amurka ko Birtaniya.',
        'faq' => [
            [
                'question' => 'Shin galan na Amurka da na Birtaniya iri ɗaya ne?',
                'answer' => 'A\'a. Galan na Amurka kimanin 3.785 L ne, galan na Birtaniya (imperial) kuma kimanin 4.546 L. Pint da fluid ounce ma sun bambanta, don haka zaɓi wanda ya dace.',
            ],
            [
                'question' => 'Wane kofi ake amfani da shi?',
                'answer' => 'Kofin Amurka na al\'ada, 1/16 na galan na Amurka, kimanin 236.6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san ma\'aunin ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi da zuwa gare shi',
        ],
    ],

    'area-converter' => [
        'name' => 'Mai Canza Fili',
        'title' => 'Mai Canza Fili: Mita Murabba\'i, Ƙafa Murabba\'i, Eka, Hectare & Sauransu',
        'description' => 'Canza fili tsakanin milimita murabba\'i, santimita, mita da kilomita murabba\'i, hectare, inci murabba\'i, ƙafa, yadi da mil, da eka.',
        'faq' => [
            [
                'question' => 'Ƙafa murabba\'i nawa ne a cikin mita murabba\'i ɗaya?',
                'answer' => 'Kimanin 10.764.',
            ],
            [
                'question' => 'Girman eka nawa ne?',
                'answer' => 'Ƙafa murabba\'i 43,560, kimanin m² 4,047 ko hectare 0.405.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san ma\'aunin ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi da zuwa gare shi',
        ],
    ],

    'time-converter' => [
        'name' => 'Mai Canza Lokaci',
        'title' => 'Mai Canza Lokaci: Daƙiƙa, Minti, Awa, Kwana, Shekaru & Sauransu',
        'description' => 'Canza tsawon lokaci tsakanin nanosecond, millisecond, daƙiƙa, minti, awa, kwana, mako, wata, shekara, shekaru goma da ƙarni.',
        'faq' => [
            [
                'question' => 'Wata ko shekara tana daɗewa nawa a nan?',
                'answer' => 'Shekarar Gregorian ta matsakaici kwana 365.2425 ce, wata kuma ɗaya cikin goma sha biyu na haka, kimanin kwana 30.44. Yi amfani da kwanaki don tsawon kalanda daidai.',
            ],
            [
                'question' => 'Zan iya canza timestamp zuwa kwanan wata?',
                'answer' => 'Yi amfani da Mai Canza Unix Timestamp don haka. Wannan kayan aiki yana canza tsawon lokaci ne kawai.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san ma\'aunin ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi da zuwa gare shi',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Mai Canza Zafin Jiki',
        'title' => 'Mai Canza Zafin Jiki: Celsius, Fahrenheit, Kelvin & Rankine',
        'description' => 'Canza zafin jiki tsakanin Celsius, Fahrenheit, Kelvin da Rankine.',
        'faq' => [
            [
                'question' => 'Menene dabarar canza Celsius zuwa Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Misali, 20 °C yana daidai da 68 °F.',
            ],
            [
                'question' => 'Zan iya canza yanayin zafi mara kyau?',
                'answer' => 'Eh. Shigar da alamar ragi, kamar -40. A -40 ma\'aunin Celsius da na Fahrenheit suna haɗuwa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san wannan ma\'auni ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi zuwa gare shi',
        ],
    ],

    'speed-converter' => [
        'name' => 'Mai Canza Gudu',
        'title' => 'Mai Canza Gudu: km/h, mph, m/s, Knots & Mach',
        'description' => 'Canza gudu tsakanin mita a daƙiƙa, kilomita a awa, mil a awa, knots, ƙafa a daƙiƙa da Mach.',
        'faq' => [
            [
                'question' => 'Ta yaya zan canza km/h zuwa mph?',
                'answer' => 'Raba da 1.609344. Misali, 100 km/h yana kusan 62.14 mph.',
            ],
            [
                'question' => 'Menene gudun Mach 1 a nan?',
                'answer' => '343 m/s, gudun sauti a busasshiyar iska a 20 °C. Ainihin ƙimar tana canzawa da zafin jiki da tsayi.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san wannan ma\'auni ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi zuwa gare shi',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Mai Canza Ajiyar Bayanai',
        'title' => 'Mai Canza Ajiyar Bayanai: Bytes, KB, MB, GB, TB & GiB',
        'description' => 'Canza girman fayiloli da faifai tsakanin bits, bytes, kilobytes, megabytes, gigabytes da terabytes, da sigoginsu na binary KiB, MiB, GiB da TiB.',
        'faq' => [
            [
                'question' => 'Me yasa faifai na 1 TB ke nuna kusan 931 GB?',
                'answer' => 'Masu kera faifai suna amfani da ma\'aunin decimal (1 TB = 10¹² bytes) kuma tsarin da yawa suna nuna ma\'aunin binary (1 TiB = 2⁴⁰ bytes). 1 TB kusan 0.909 TiB ne, wanda ake nunawa a matsayin "931 GB".',
            ],
            [
                'question' => 'Menene bambanci tsakanin b da B?',
                'answer' => 'Karamin b bit ne, babban B kuma byte ne, wato bits 8. Gudun sadarwar yanar gizo yawanci ana auna shi da bits.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ba lamba ba ce: :value',
            'invalid_unit' => 'Ba a san wannan ma\'auni ba: :value',
            'unknown_unit' => 'Zaɓi ma\'auni da za a canza daga gare shi zuwa gare shi',
        ],
    ],

    'currency-converter' => [
        'name' => 'Mai Canza Kuɗi',
        'title' => 'Mai Canza Kuɗi: USD, EUR, GBP, JPY, VND da Kuɗaɗe 60',
        'description' => 'Canza kuɗi tsakanin kuɗaɗen duniya 60, ciki har da dalar Amurka, yuro, fam, yen da dong na Vietnam, da farashin musaya da ake sabuntawa kowace rana.',
        'faq' => [
            [
                'question' => 'Sau nawa ake sabunta farashin musaya?',
                'answer' => 'Sau ɗaya a rana. Waɗannan farashin tsakiyar kasuwa ne, tsakanin farashin saye da na sayarwa, don haka bankinka ko katinka na iya amfani da farashi da ya ɗan bambanta.',
            ],
            [
                'question' => 'Zan iya raba canjin?',
                'answer' => 'Eh. Adireshin shafin yana adana adadi da kuɗaɗe, don haka za ka iya yi masa alama ko aika hanyar haɗin.',
            ],
        ],
        'labels' => [
            'amount' => 'Adadi',
            'rate_updated' => 'Farashin tsakiyar kasuwa · an sabunta :date',
            'common_amounts' => 'Adadin da aka saba',
            'other_currencies' => 'A wasu kuɗaɗe',
            'invalid' => 'Ba adadi ba ne: :value',
            'rates_unavailable' => 'Ba a iya loda farashin musaya ba. Duba haɗin intanet ɗinka sannan ka sake gwadawa.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Na\'urar Lissafin Kuɗaɗen Etsy',
        'title' => 'Na\'urar Lissafin Kuɗaɗen Etsy - Kuɗaɗen Etsy, Riba da Farashin Daidaito',
        'description' => 'Lissafa kuɗin jerawa, kuɗin ciniki, kuɗin sarrafa biyan kuɗi da kuɗin Offsite Ads na Etsy, sannan ka ga ribarka da yawan ribar kowane siyarwa.',
        'faq' => [
            [
                'question' => 'Waɗanne kuɗaɗe Etsy ke caji a kowane siyarwa?',
                'answer' => 'Kuɗin jerawa na $0.20, kuɗin ciniki na 6.5% akan farashin kaya tare da jigilar kaya, da kuɗin sarrafa biyan kuɗi, wanda yake 3% + $0.25 a Amurka. Offsite Ads na ƙara 12% ko 15% idan talla ce ta kawo siyarwar.',
            ],
            [
                'question' => 'Me zan shigar a matsayin kuɗaɗen da nake kashewa?',
                'answer' => 'Duk abin da kayan ke kashe ka: kayan ƙera, marufi da kuɗin aike da kake biya. Bar jigilar kaya ko kuɗaɗen a 0 idan ba su shafe ka ba.',
            ],
            [
                'question' => 'Mene ne farashin daidaito (break-even)?',
                'answer' => 'Mafi ƙarancin farashin kaya da siyarwar ke biyan duk kuɗaɗen Etsy da kuɗaɗen da ka kashe, don haka ribarka ta zama sifili.',
            ],
            [
                'question' => 'Shin kuɗaɗen suna daidai koyaushe?',
                'answer' => 'Suna bin farashin yau da kullum da Etsy ya wallafa. Wasu ƙasashe suna ƙara kuɗin gudanarwa na doka ko kuɗin canjin kuɗi, kuma ba a haɗa harajin siyarwa ba, don haka duba asusun biyan kuɗin Etsy don ganin ainihin adadin.',
            ],
        ],
        'fields' => [
            'price' => 'Farashin kaya',
            'shipping' => 'Kuɗin jigilar kaya da aka caji',
            'costs' => 'Kuɗaɗen da kake kashewa',
        ],
        'labels' => [
            'order_total' => 'Jimillar oda',
            'total_fees' => 'Jimillar kuɗaɗe',
            'of_order' => 'Kashi :percent na odar',
            'costs' => 'Kuɗaɗen da kake kashewa',
            'profit' => 'Riba',
            'margin' => 'Yawan riba',
            'break_even' => 'Farashin daidaito',
            'break_even_hint' => 'Mafi ƙarancin farashi ba tare da asara ba',
            'listing_fee' => 'Kuɗin jerawa',
            'transaction_fee' => 'Kuɗin ciniki',
            'processing_fee' => 'Sarrafa biyan kuɗi',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Na\'urar Lissafin Kuɗaɗen Shopify',
        'title' => 'Na\'urar Lissafin Kuɗaɗen Shopify - Kuɗin Ciniki da Riba a Kowane Oda',
        'description' => 'Lissafa kuɗin kati na Shopify Payments da kuɗin ciniki na wasu kamfanonin biyan kuɗi a tsarin Basic, Grow da Advanced, sannan ka ga ribarka a kowane oda.',
        'faq' => [
            [
                'question' => 'Nawa Shopify ke ɗauka a kowane siyarwa?',
                'answer' => 'Da Shopify Payments a Amurka, biyan kuɗi da kati ta intanet na kashe 2.9% + $0.30 a Basic, 2.7% + $0.30 a Grow da 2.5% + $0.30 a Advanced.',
            ],
            [
                'question' => 'Mene ne kuɗin ciniki na wani kamfanin biyan kuɗi?',
                'answer' => 'Idan ka yi amfani da wani mai biyan kuɗi kamar PayPal, Shopify na caji 2% a Basic, 1% a Grow da 0.6% a Advanced, ƙari akan kuɗin mai biyan kuɗin da kansa.',
            ],
            [
                'question' => 'Shin an haɗa farashin tsarin wata-wata?',
                'answer' => 'A\'a. Na\'urar tana nuna kuɗaɗen kowane oda ne. Raba farashin tsarinka na wata da adadin odarka don ganin kuɗinsa a kowane oda.',
            ],
        ],
        'fields' => [
            'price' => 'Farashin kaya',
            'shipping' => 'Kuɗin jigilar kaya da aka caji',
            'costs' => 'Kuɗaɗen da kake kashewa',
        ],
        'labels' => [
            'order_total' => 'Jimillar oda',
            'total_fees' => 'Jimillar kuɗaɗe',
            'of_order' => 'Kashi :percent na oda',
            'costs' => 'Kuɗaɗen da kuka kashe',
            'profit' => 'Riba',
            'margin' => 'Kaso na riba',
            'break_even' => 'Farashin daidaito (babu riba babu asara)',
            'break_even_hint' => 'Mafi ƙarancin farashi ba tare da asara ba',
            'card_fee' => 'Kuɗin kati',
            'third_party_fee' => 'Kuɗin ɓangare na uku',
            'paypal_fee' => 'Kuɗin PayPal',
            'gateway_note' => 'Ba a haɗa kuɗaɗen mai ba da sabis ɗin biyan kuɗinku ba.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Na\'urar Lissafin Kuɗin eBay',
        'title' => 'Na\'urar Lissafin Kuɗin eBay - Kuɗin Ƙarshen Daraja da Riba',
        'description' => 'Lissafa kuɗin ƙarshen daraja na eBay, kuɗin kowane oda da farashin Promoted Listings, sannan ka ga ribarka da farashin daidaito.',
        'faq' => [
            [
                'question' => 'Nawa ne kuɗin ƙarshen daraja na eBay?',
                'answer' => 'Ga yawancin rukunoni a Amurka yana da kashi 13.6% na jimillar abin da mai saye ya biya, har zuwa $7,500, sannan 2.35% bayan haka. Wasu rukunoni suna amfani da wasu ƙimomi, don haka za ka iya canza ƙimar.',
            ],
            [
                'question' => 'Menene kuɗin kowane oda?',
                'answer' => '$0.30 ga oda mai $10 ko ƙasa da haka, da $0.40 ga manyan oda.',
            ],
            [
                'question' => 'Yaya ake ƙirga Promoted Listings?',
                'answer' => 'Shigar da ƙimar tallanka. Na\'urar tana caje ta a kan jimillar oda, kamar yadda ake biyan kuɗin siyarwar da aka tallata.',
            ],
            [
                'question' => 'Shin an haɗa harajin siyarwa?',
                'answer' => 'A\'a. eBay kuma yana cajin kuɗin ƙarshen daraja a kan harajin siyarwar da yake karɓa, don haka ainihin kuɗinka na iya ɗan fi haka.',
            ],
        ],
        'fields' => [
            'price' => 'Farashin kaya',
            'shipping' => 'Kuɗin jigilar kaya da aka caje',
            'costs' => 'Kuɗaɗen da kuka kashe',
        ],
        'labels' => [
            'order_total' => 'Jimillar oda',
            'total_fees' => 'Jimillar kuɗaɗe',
            'of_order' => 'Kashi :percent na oda',
            'costs' => 'Kuɗaɗen da kuka kashe',
            'profit' => 'Riba',
            'margin' => 'Kaso na riba',
            'break_even' => 'Farashin daidaito (babu riba babu asara)',
            'break_even_hint' => 'Mafi ƙarancin farashi ba tare da asara ba',
            'final_value_fee' => 'Kuɗin ƙarshen daraja',
            'per_order_fee' => 'Kuɗin kowane oda',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Na\'urar Lissafin Kuɗin PayPal',
        'title' => 'Na\'urar Lissafin Kuɗin PayPal - Kuɗaɗe da Nawa Za a Nema',
        'description' => 'Ka ga nawa PayPal ke ɗauka daga biyan kuɗi, ko nawa za ka nema domin ka karɓi takamaiman adadi bayan cire kuɗaɗe.',
        'faq' => [
            [
                'question' => 'Nawa PayPal ke caji?',
                'answer' => 'A Amurka, biyan kuɗin PayPal Checkout yana kashe 3.49% + $0.49, biyan kuɗin kati 2.99% + $0.49, sannan biyan kuɗin kaya da ayyuka 2.99%. Biyan kuɗi na ƙasashen waje yana ƙara 1.5%.',
            ],
            [
                'question' => 'Ta yaya zan karɓi takamaiman adadin kuɗi?',
                'answer' => 'Zaɓi "Amount to request" sannan ka shigar da adadin da kake so ka karɓa. Na\'urar lissafin za ta gano adadin da za ka nema domin ka samu shi bayan an cire kuɗin ayyuka.',
            ],
            [
                'question' => 'Wane nau\'in biyan kuɗi ya kamata in zaɓa?',
                'answer' => 'PayPal Checkout don biyan kuɗi ta maɓallin PayPal a shafinka na yanar gizo, biyan kuɗi da kati don katin da aka biya ta PayPal, sannan kayayyaki da ayyuka don biyan kuɗin da aka aiko maka daga asusun PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Adadin biyan kuɗi',
            'target' => 'Adadin da kake so ka karɓa',
        ],
        'labels' => [
            'payment' => 'Biyan kuɗi',
            'fee' => 'Kuɗin PayPal',
            'you_receive' => 'Kana karɓar',
            'request' => 'Adadin da za a nema',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Na\'urar Lissafin Ribar Kasuwanci',
        'title' => 'Na\'urar Lissafin Ribar Kasuwanci - Margin, Markup da Farashin Sayarwa',
        'description' => 'Lissafa riba, margin da markup daga farashin kaya da farashin sayarwa, ko ka nemo farashin sayarwa don margin ko markup da ka yi niyya.',
        'faq' => [
            [
                'question' => 'Mene ne bambanci tsakanin margin da markup?',
                'answer' => 'Margin shi ne ribar a matsayin kaso na farashin sayarwa. Markup kuwa shi ne ribar a matsayin kaso na farashin kaya. Kayan da aka sayo $40 aka sayar $100 yana da margin na 60% da markup na 150%.',
            ],
            [
                'question' => 'Ta yaya zan gano farashi don margin da na yi niyya?',
                'answer' => 'Zaɓi "Price from margin" sannan ka shigar da farashin kaya da margin ɗin da kake so. Farashin shi ne cost ÷ (1 − margin).',
            ],
            [
                'question' => 'Me ya sa margin ba zai iya zama 100% ba?',
                'answer' => 'Margin na 100% yana nufin kayan ba shi da farashi ko kaɗan, don haka babu wani farashi da zai kai shi daga ainihin farashin kaya.',
            ],
        ],
        'fields' => [
            'cost' => 'Farashin kaya',
            'price' => 'Farashin sayarwa',
            'margin' => 'Margin da ake niyya',
            'markup' => 'Markup da ake niyya',
        ],
        'labels' => [
            'margin_too_high' => 'Dole margin ya zama ƙasa da 100%',
            'cost' => 'Farashin kaya',
            'price' => 'Farashi',
            'profit' => 'Riba',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Na\'urar Lissafin Rance',
        'title' => 'Na\'urar Lissafin Rance - Biyan Wata-wata, Riba da Lokacin Gama Biya',
        'description' => 'Lissafa biyan wata-wata, jimillar riba da jimillar kuɗin rance, sannan ka ga yadda ƙarin biyan kuɗi ke rage lokacinsa.',
        'faq' => [
            [
                'question' => 'Ta yaya ake lissafin biyan wata-wata?',
                'answer' => 'Tana amfani da ma\'aunin amortization na yau da kullum: biyan kuɗi = P × r ÷ (1 − (1 + r)^−n), inda P ke nufin adadin rance, r ƙimar riba ta wata (ribar shekara ÷ 12) kuma n yawan watanni.',
            ],
            [
                'question' => 'Me ƙarin biyan kuɗi na wata-wata yake yi?',
                'answer' => 'Kowane ƙarin kuɗi yana shiga kai tsaye cikin asalin rance, don haka ribar da ke taruwa kowane wata tana raguwa. Rancen yana ƙarewa da wuri kuma yana kashe kuɗi kaɗan gaba ɗaya.',
            ],
            [
                'question' => 'Shin ta ƙunshi kuɗin hidima, inshora ko haraji?',
                'answer' => 'A\'a. Ta ƙunshi asalin rance da riba a ƙayyadadden adadi kawai. Ƙara kuɗin hidimar rance, inshora ko harajin kadara daban.',
            ],
            [
                'question' => 'Idan ribar ta kasance 0% fa?',
                'answer' => 'Ana raba adadin rance ne kawai da yawan watanni, kuma ba a ɗora wata riba ba.',
            ],
        ],
        'fields' => [
            'amount' => 'Adadin rance',
            'rate' => 'Ribar shekara',
            'term_years' => 'Wa\'adin rance (shekaru)',
            'term_months' => 'Wa\'adin rance (watanni)',
            'extra' => 'Ƙarin biyan kuɗi na wata-wata',
        ],
        'labels' => [
            'term_required' => 'Shigar da wa\'adin rance na akalla wata 1',
            'term_too_long' => 'Wa\'adin rance bai wuce shekara 100 ba',
            'monthly_payment' => 'Biyan wata-wata',
            'includes_extra' => 'Ya haɗa da ƙarin :amount',
            'total_interest' => 'Jimillar riba',
            'of_total' => 'Kashi :percent na jimillar da aka biya',
            'interest_saved' => 'Ribar da ta ragu da :amount',
            'total_paid' => 'Jimillar da aka biya',
            'payoff_time' => 'Lokacin gama biya',
            'payments' => 'Biyan wata-wata :count',
            'time_saved' => 'Da wuri da :time',
            'principal' => 'Adadin rance',
            'interest' => 'Riba',
            'note' => 'Tana ɗaukar ƙayyadaddiyar riba, biyan wata-wata da rashin kuɗin hidima.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Na\'urar Lissafin Jinginar Gida',
        'title' => 'Na\'urar Lissafin Jinginar Gida - Biyan Wata-wata tare da Haraji da Inshora',
        'description' => 'Lissafa biyan jinginar gidanka na wata-wata daga farashin gida, kuɗin farko da ka biya, riba da wa\'adi, har da harajin kadara, inshora da kuɗin HOA.',
        'faq' => [
            [
                'question' => 'Me ke cikin biyan wata-wata?',
                'answer' => 'Asalin rance da riba, tare da kashi ɗaya cikin goma sha biyu na harajin kadara na shekara da inshorar gida, da duk wani kuɗin HOA na wata-wata.',
            ],
            [
                'question' => 'Nawa ne kuɗin farko da ake buƙata?',
                'answer' => 'Ya danganta da mai ba da rance da nau\'in rancen. 20% ya zama ruwan dare domin yawanci yana kauce wa inshorar jinginar gida ta kai (PMI), amma rance da yawa suna karɓar ƙasa da haka.',
            ],
            [
                'question' => 'Shin PMI na ciki?',
                'answer' => 'A\'a. Idan kuɗin farkonka bai kai 20% ba, mai ba da rance zai iya ƙara PMI. Ƙara kuɗinsa na shekara a filin inshorar gida don haɗa shi.',
            ],
            [
                'question' => 'Shin yana aiki ga jinginar gida mai riba mai canzawa?',
                'answer' => 'Yana ɗaukar cewa kuɗin ruwa ba ya canzawa a tsawon lokacin rancen. Ga rancen gida mai kuɗin ruwa mai canzawa, yana nuna biyan kuɗi na kuɗin ruwa na yanzu kawai.',
            ],
        ],
        'fields' => [
            'price' => 'Farashin gida',
            'down_payment' => 'Kuɗin gaba da za a biya',
            'rate' => 'Kuɗin ruwa na shekara',
            'term_years' => 'Tsawon lokacin rance (shekaru)',
            'property_tax' => 'Harajin kadara a kowace shekara',
            'insurance' => 'Inshorar gida a kowace shekara',
            'hoa' => 'Kuɗin HOA a kowane wata',
        ],
        'labels' => [
            'down_payment_too_high' => 'Kuɗin gaba zai iya kaiwa 100% a mafi yawa',
            'term_required' => 'Shigar da tsawon rance na aƙalla shekara 1',
            'monthly_payment' => 'Biyan kuɗi na wata-wata',
            'principal_interest' => 'Asalin rance da ruwa',
            'of_payment' => 'Kashi :percent na biyan kuɗin',
            'loan_amount' => 'Adadin rance',
            'down_payment_amount' => 'Kuɗin gaba na :amount',
            'total_interest' => 'Jimillar kuɗin ruwa',
            'over_term' => 'A tsawon biyan kuɗi na wata-wata :count',
            'property_tax' => 'Harajin kadara',
            'insurance' => 'Inshorar gida',
            'hoa' => 'Kuɗin HOA',
            'taxes_fees' => 'Haraji, inshora da HOA',
            'note' => 'Yana ɗaukar cewa kuɗin ruwa ba ya canzawa. Ba a haɗa da PMI da kuɗaɗen rufe ciniki ba.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Na\'urar Lissafin Ruwa Mai Haɓaka',
        'title' => 'Na\'urar Lissafin Ruwa Mai Haɓaka - Haɓakar Ajiya da Jari',
        'description' => 'Duba yadda adadin farawa da gudummawar wata-wata ke haɓaka da ruwa mai haɓaka, a kowace shekara, kwata, wata ko rana.',
        'faq' => [
            [
                'question' => 'Menene ruwa mai haɓaka?',
                'answer' => 'Ruwa ne da ake ƙarawa a kan kuɗinka, sannan shi ma ya fara samar da ruwa. Da shigewar lokaci, ruwan da ke kan ruwa yana haɓaka fiye da kuɗin da ka saka.',
            ],
            [
                'question' => 'Me mitar haɓakawa take canzawa?',
                'answer' => 'Sau nawa ake ƙara ruwa. Idan ana ƙara shi sau da yawa, kana samun riba fiye da haka a kan kuɗin ruwa ɗaya: 7% da ake haɓakawa kowane wata daidai yake da 7.23% a shekara.',
            ],
            [
                'question' => 'Yaushe ake ƙara gudummawa?',
                'answer' => 'A ƙarshen kowane wata. Kowace gudummawa za ta samar da ruwa a watannin da suka rage.',
            ],
            [
                'question' => 'Shin yana haɗa da haraji ko hauhawar farashi?',
                'answer' => 'A\'a. Sakamakon shi ne kuɗin kafin haraji, kuɗaɗen aiki da hauhawar farashi.',
            ],
        ],
        'fields' => [
            'principal' => 'Adadin farawa',
            'contribution' => 'Gudummawar wata-wata',
            'rate' => 'Kuɗin ruwa na shekara',
            'years' => 'Shekaru',
        ],
        'labels' => [
            'years_too_long' => 'Shigar da shekaru 100 a mafi yawa',
            'final_balance' => 'Kuɗin ƙarshe',
            'interest_earned' => 'Ruwan da aka samu',
            'of_balance' => 'Kashi :percent na ma\'aunin ƙarshe',
            'total_contributions' => 'Jimillar gudummawa',
            'effective_rate' => 'Ribar shekara mai tasiri',
            'effective_rate_hint' => 'Riba tare da ribar riba-kan-riba',
            'principal' => 'Adadin farawa',
            'contributions' => 'Gudummawar wata-wata',
            'interest' => 'Riba',
            'note' => 'Ana ƙara gudummawa a ƙarshen kowane wata. Ba a haɗa haraji, kuɗaɗen aiki da hauhawar farashi ba.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Na\'urar Lissafin Burin Tanadi',
        'title' => 'Na\'urar Lissafin Burin Tanadi - Nawa za a Ajiye Kowane Wata',
        'description' => 'Gano nawa za ka ajiye kowane wata don cimma burin tanadi kafin wa\'adi, tare da la\'akari da abin da kake da shi da ribar da yake samu.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin ajiyar wata-wata?',
                'answer' => 'Tanadin da kake da shi yanzu yana girma da riba har zuwa wa\'adi. Na\'urar tana gano ajiyar wata-wata daidai wa daida da zai cike sauran burin, har da ribar da waɗannan ajiya ke samu.',
            ],
            [
                'question' => 'Idan ba ni da riba fa?',
                'answer' => 'Shigar da 0%. Sai ajiyar wata-wata ta zama adadin da ake buƙata a raba shi da yawan watanni.',
            ],
            [
                'question' => 'Me yasa ajiyar wata-wata take 0?',
                'answer' => 'Tanadin da kake da shi yanzu yana kai burin da kansa ta ribar da yake samu, don haka ba a buƙatar ajiya.',
            ],
        ],
        'fields' => [
            'goal' => 'Burin tanadi',
            'current' => 'Tanadin yanzu',
            'rate' => 'Ribar shekara',
            'years' => 'Shekarun cimma buri',
        ],
        'labels' => [
            'years_required' => 'Shigar da aƙalla shekara 1',
            'years_too_long' => 'Shigar da shekaru ba su wuce 100 ba',
            'monthly_deposit' => 'Ajiyar wata-wata',
            'for_months' => 'Tsawon watanni :count',
            'total_deposits' => 'Jimillar ajiya',
            'interest_earned' => 'Ribar da aka samu',
            'final_balance' => 'Ma\'aunin ƙarshe',
            'reached_without_deposits' => 'Tanadin da kake da shi yanzu yana kai burin da kansa',
            'current' => 'Tanadin yanzu',
            'deposits' => 'Ajiyar wata-wata',
            'interest' => 'Riba',
            'note' => 'Ana ƙara riba kowane wata, kuma ana yin ajiya a ƙarshen kowane wata.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Na\'urar Lissafin ROI',
        'title' => 'Na\'urar Lissafin ROI - Ribar Jari da ROI na Shekara',
        'description' => 'Lissafa ribar jari, riba ko asara da ROI na shekara daga adadin da aka zuba, adadin da ya dawo da lokacin da aka riƙe.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin ROI?',
                'answer' => 'ROI = (adadin da ya dawo − adadin da aka zuba) ÷ adadin da aka zuba. Jarin 10,000 da ya dawo da 15,000 yana da ROI na 50%.',
            ],
            [
                'question' => 'Menene ROI na shekara?',
                'answer' => 'Adadin girma na shekara da ke ba da sakamako ɗaya, ana kuma kiransa CAGR: (abin da ya dawo ÷ abin da aka zuba)^(1 ÷ shekaru) − 1. Yana ba ka damar kwatanta jari da aka riƙe na tsawon lokaci daban-daban.',
            ],
            [
                'question' => 'Shin ROI zai iya zama mara kyau (negative)?',
                'answer' => 'Eh. Idan abin da ka dawo da shi ya yi ƙasa da abin da ka zuba, ROI zai zama mara kyau (negative) kuma yana nuna kaso na asarar da ka yi.',
            ],
        ],
        'fields' => [
            'invested' => 'Adadin kuɗin da aka zuba',
            'returned' => 'Adadin kuɗin da aka dawo da shi',
            'years' => 'Shekarun da aka riƙe',
        ],
        'labels' => [
            'invested_required' => 'Shigar da adadin kuɗin da aka zuba',
            'roi' => 'ROI',
            'gain' => 'Riba',
            'annualized_roi' => 'ROI na shekara-shekara',
            'annualized_hint' => 'Shigar da shekarun da aka riƙe domin ganin sa',
            'multiple' => 'Ninkin kuɗi',
            'returned' => 'Adadin kuɗin da aka dawo da shi',
            'invested' => 'Adadin kuɗin da aka zuba',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano na Zamani (Virtual Piano)',
        'title' => 'Virtual Piano - Kunna Piano a Kan Layi da Allon Maɓallan Kwamfutarka',
        'description' => 'Kunna piano a cikin browser ɗinka da linzamin kwamfuta, taɓawa, maɓallan kwamfuta ko maɓallan MIDI, ka ga sunan kowane nota da kord ɗin da ka kunna.',
        'faq' => [
            [
                'question' => 'Waɗanne maɓallan kwamfuta ne ke kunna piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L da ; suna kunna farin maɓallai, W, E, T, Y, U, O da P kuma suna kunna baƙaken maɓallai. Z da X suna matsar da oktaf ƙasa da sama.',
            ],
            [
                'question' => 'Me ya sa wasu kord ba sa fita daga maɓallan kwamfutata?',
                'answer' => 'Yawancin maɓallan kwamfuta ba sa iya ɗaukar wasu haɗin maɓallai uku ko fiye da aka danna a lokaci guda. Taɓawa, ko maɓallan MIDI, ba su da irin wannan iyaka.',
            ],
            [
                'question' => 'Zan iya haɗa piano na dijital na gaske?',
                'answer' => 'Eh, idan yana da USB ko Bluetooth MIDI kuma browser ɗinka yana goyon bayan Web MIDI, kamar Chrome, Edge da Firefox. Ana ɓoye maɓallin haɗawa idan browser ɗin bai goyi bayansa ba.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Maɓallan piano',
            'playing' => 'Kana kunnawa',
            'octave' => 'Maɓallan kwamfuta suna farawa daga',
            'octave_down' => 'Oktaf ɗaya ƙasa',
            'octave_up' => 'Oktaf ɗaya sama',
            'connect_midi' => 'Haɗa maɓallan MIDI',
            'midi_connected' => 'An haɗa: :name',
            'midi_none' => 'Ba a sami maɓallan MIDI ba. Ka toshe ɗaya zai haɗu da kansa.',
            'midi_denied' => 'Browser ya hana samun damar MIDI. Ka ba da izini a saitunan shafin ka sake gwadawa.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Mai Neman Kord ɗin Piano',
        'title' => 'Mai Neman Kord ɗin Piano - Kord, Nota da Inversion',
        'description' => 'Ka ga waɗanne maɓallan piano ne suka haɗa kowane kord. Zaɓi tushe, nau\'in kord da inversion don samun notoci, alamar kord da sautinsa.',
        'faq' => [
            [
                'question' => 'Menene inversion?',
                'answer' => 'Kord ɗaya ne amma da wata nota daban a ƙasa. C major shi ne C–E–G a root position, E–G–C a first inversion, G–C–E kuma a second inversion.',
            ],
            [
                'question' => 'Menene ma\'anar alamar slash a C/E?',
                'answer' => 'Harafin da ke bayan slash shi ne notar da ta fi ƙasa. C/E kord ne na C major da E a ƙasa, wato first inversion ɗinsa.',
            ],
            [
                'question' => 'Me ya sa ake kiran baƙin maɓalli D♭ a wani kord, C♯ kuma a wani?',
                'answer' => 'Maɓalli ɗaya ne. Sunan yana dogara ne da kord ɗin, domin kowace notar kord tana amfani da harafinta. Mai nema yana zaɓar sunan tushe da ke da ƙarancin sharp da flat.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Maɓallan piano',
            'inversion_missing' => 'Wannan kord ɗin ba shi da 3rd inversion a nan, don haka an nuna 2nd inversion.',
            'play_chord' => 'Kunna kord',
            'play_notes' => 'Nota ɗaya bayan ɗaya',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Mai Neman Scale ɗin Piano',
        'title' => 'Mai Neman Scale ɗin Piano - Scale, Nota da Yadda Ake Amfani da Yatsu',
        'description' => 'Ka ga maɓallai, notoci da lambobin yatsu na major, minor, pentatonic, blues da modal scales a piano, ka kuma saurari kowanne yana kunnuwa.',
        'faq' => [
            [
                'question' => 'Menene ma\'anar lambobin yatsu?',
                'answer' => 'Hannaye biyu duka ana ƙidaya daga babban yatsa: 1 babban yatsa, 2 manuniya, 3 yatsan tsakiya, 4 yatsan zobe, 5 ɗan yatsa.',
            ],
            [
                'question' => 'Shin wannan ne kaɗai madaidaicin tsarin yatsu?',
                'answer' => 'A\'a. Tsari ne da ake koyarwa sosai don oktaf ɗaya na hawa sama; ka kunna shi a baya don sauka. Malamai da littattafai suna sabawa a wasu scale, kuma dogayen kunnawa suna canza yatsan da ke kan notar sama.',
            ],
            [
                'question' => 'Mene ne bambanci tsakanin minor scales?',
                'answer' => 'Natural minor yana amfani da notocin key signature ɗinsa. Harmonic minor yana ɗaga nota ta 7. Melodic minor yana ɗaga ta 6 da ta 7; a al\'ada ana kunna shi haka wajen hawa, kuma kamar natural minor wajen sauka. A nan ana kunna shi iri ɗaya ta kowane bangare.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Madannin piano',
            'notes' => 'Bayanan kida',
            'degrees' => 'Matakai',
            'finger_numbers' => '1 ita ce babban yatsa, 5 kuma ita ce ɗan ƙaramin yatsa.',
            'no_fingering' => 'Ana nuna yadda ake amfani da yatsu ne don sikelin major, natural minor da harmonic minor.',
            'play_scale' => 'Kunna sikelin',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Mai Horar da Bayanan Piano',
        'title' => 'Mai Horar da Bayanan Piano - Yi Atisayen Karanta Rubutaccen Kida',
        'description' => 'Koyi karanta bayanan kida na piano. Duba bayani a kan treble ko bass staff, danna madannin da ya dace, ka bi diddigin daidaitonka da jerin nasarorinka.',
        'faq' => [
            [
                'question' => 'Yaya ake ƙirga maki?',
                'answer' => 'Ƙoƙarinka na farko ne kawai a kowane bayani ake ƙirgawa. Amfani da shawara yana ƙirguwa a matsayin kuskure, tsallakewa kuma ba ya canza maki.',
            ],
            [
                'question' => 'Shin octave yana da muhimmanci?',
                'answer' => 'Eh. Kowane wuri a kan staff madannin ɗaya ne tak, don haka harafin da ya dace a wani octave daban za a ƙidaya shi a matsayin kuskure. An sanya wa kowane C a kan madannai alama don taimaka maka gane hanya.',
            ],
            [
                'question' => 'Zan iya amsawa a piano na kaina?',
                'answer' => 'Eh, da digital piano da aka haɗa ta MIDI a cikin burauzar da ke goyon bayansa, kamar Chrome, Edge ko Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Madannin piano',
            'staff' => 'Staff mai bayani ɗaya da za a karanta',
            'prompt' => 'Wane madanni ne wannan bayanin?',
            'correct_answer' => 'Daidai ne, shi ne :note',
            'wrong_answer' => 'Wannan ya kasance :note. Sake gwadawa.',
            'score' => 'Gwaji na farko',
            'accuracy' => 'Daidaito',
            'streak' => 'Jerin nasara',
            'best_streak' => 'Mafi tsawon jerin nasara',
            'hint' => 'Nuna madanni',
            'skip' => 'Tsallake',
            'reset' => 'Fara daga farko',
            'connect_midi' => 'Haɗa madannin MIDI',
            'midi_connected' => 'An haɗa: :name',
            'midi_none' => 'Ba a sami madannin MIDI ba. Saka ɗaya kuma zai haɗu da kansa.',
            'midi_denied' => 'Burauza ta hana samun damar MIDI. Ba da izini a saitunan shafin sannan ka sake gwadawa.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronome',
        'title' => 'Metronome na Intanet - Danna BPM Kyauta tare da Tap Tempo',
        'description' => 'Ka riƙe daidaitaccen lokaci da metronome na intanet daga 30 zuwa 250 BPM, tare da bugun farko mai ƙarfi, rabe-raben bugu da tap tempo.',
        'faq' => [
            [
                'question' => 'Menene BPM yake nufi?',
                'answer' => 'Beats per minute, wato bugu a cikin minti ɗaya. A 60 BPM akwai bugu ɗaya a kowane daƙiƙa, a 120 BPM kuma biyu.',
            ],
            [
                'question' => 'Yaya zan gano tempo na waƙa?',
                'answer' => 'Danna Tap a kowane bugu. Bayan dannawa kaɗan metronome zai nuna matsakaicin tempo. Jira daƙiƙa biyu don farawa daga farko.',
            ],
            [
                'question' => 'Da wane tempo zan yi atisaye?',
                'answer' => 'Fara da gudun da ba ka yin kuskure, ko da yana jin kamar a hankali yake. Ƙara shi da 2 zuwa 5 BPM idan ka iya kunna sashen da kyau sau da yawa a jere.',
            ],
        ],
        'labels' => [
            'tempo' => 'Saurin kaɗa (Tempo)',
            'slower' => 'Ƙasa da BPM 1',
            'faster' => 'Sama da BPM 1',
            'start' => 'Fara',
            'stop' => 'Tsaya',
            'tap' => 'Taɓa don saurin kaɗa',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Na\'urar Lissafin Kashi-kashi',
        'title' => 'Na\'urar Lissafin Kashi-kashi - Kaso Daga Lamba, Ƙari da Rangwame',
        'description' => 'Lissafa kaso na wata lamba, kaso nawa lamba ɗaya take na wata, canjin kaso, ko farashi bayan rangwame ko ƙari.',
        'faq' => [
            [
                'question' => 'Yaya zan lissafa kaso na wata lamba?',
                'answer' => 'Ka ninka lambar da kason, sannan ka raba da 100. 20% na 150 shi ne 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Yaya zan lissafa ƙarin kaso?',
                'answer' => 'Ka cire tsohuwar lambar daga sabuwar, ka raba da tsohuwar lambar, sannan ka ninka da 100. Daga 80 zuwa 100 shi ne (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Me ya sa ƙari na 20% sannan ragi na 20% ba sa komawa farkon lamba?',
                'answer' => 'Ana ɗaukar kowane kaso daga lamba daban. 100 da ƙarin 20% ya zama 120, kuma 20% na 120 shi ne 24, don haka za ka ƙare a 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Kaso',
            'number' => 'Lamba',
            'part' => 'Ɓangare',
            'whole' => 'Cikakke',
            'from_value' => 'Tsohuwar lamba',
            'to_value' => 'Sabuwar lamba',
        ],
        'labels' => [
            'result' => 'Sakamako',
            'remaining' => 'Saura',
            'increase' => 'Ƙari',
            'decrease' => 'Ragi',
            'difference' => 'Bambanci',
            'added' => 'An ƙara',
            'saved' => 'An cire',
            'percent' => 'Kaso',
            'number' => 'Lamba',
            'part' => 'Ɓangare',
            'whole' => 'Cikakke',
            'from_value' => 'Tsohuwar lamba',
            'to_value' => 'Sabuwar lamba',
            'formula' => 'Ƙa\'ida',
            'whole_required' => 'Cikakken bai kamata ya zama 0 ba',
            'from_required' => 'Tsohuwar lamba ba za ta iya zama 0 ba',
        ],
    ],

    'age-calculator' => [
        'name' => 'Na\'urar Lissafin Shekaru',
        'title' => 'Na\'urar Lissafin Shekaru - Ainihin Shekaru, Watanni da Kwanaki',
        'description' => 'Gano ainihin shekarunka a shekaru, watanni da kwanaki daga ranar haihuwarka, tare da jimillar kwanakin da ka rayu da lokacin da ya rage zuwa ranar haihuwarka ta gaba.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin shekaru?',
                'answer' => 'Yana ƙirga cikakkun shekaru tun ranar haihuwa, sannan cikakkun watanni, sannan kwanakin da suka rage. Ana la\'akari da shekarar tsallake da bambancin tsawon watanni.',
            ],
            [
                'question' => 'Zan iya gano shekaruna a wata rana dabam?',
                'answer' => 'Eh. Canja rana ta biyu zuwa kowace rana bayan ranar haihuwa, ta baya ko ta gaba.',
            ],
            [
                'question' => 'Idan an haife ni ranar 29 ga Fabrairu fa?',
                'answer' => 'A shekarun da ba su da 29 ga Fabrairu, wannan na\'urar tana ƙirga ranar haihuwarka a 28 ga Fabrairu.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Ranar haihuwa',
            'on_date' => 'Shekaru a wannan rana',
        ],
        'labels' => [
            'age' => 'Shekaru',
            'next_birthday' => 'Lokaci zuwa ranar haihuwa ta gaba',
            'born_on' => 'An haife shi/ta a ranar',
            'total_months' => 'Jimillar watanni',
            'total_weeks' => 'Jimillar makonni',
            'total_days' => 'Jimillar kwanaki',
            'total_hours' => 'Jimillar awanni',
            'next_age' => 'Shekaru a ranar haihuwa ta gaba',
            'date_required' => 'Shigar da ranakun biyu',
            'birth_after' => 'Dole ranar haihuwa ta kasance kafin ɗayan ranar',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Na\'urar Lissafin BMI',
        'title' => 'Na\'urar Lissafin BMI - Ma\'aunin Nauyin Jiki a kg ko lb',
        'description' => 'Lissafa ma\'aunin nauyin jikinka (BMI) daga tsayi da nauyi, ka ga rukuninsa, ka kuma gano matsakaicin nauyi mai kyau ga tsayinka.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin BMI?',
                'answer' => 'BMI shi ne nauyinka a kilogram da aka raba da murabba\'in tsayinka a mita. Idan kana da 65 kg da 1.70 m, sakamakon shi ne 65 ÷ (1.70 × 1.70) = 22.5.',
            ],
            [
                'question' => 'Wane rukuni zan zaɓa?',
                'answer' => 'Ana amfani da rukunan WHO a duniya. Na Asia-Pacific suna fara kiba fiye da kima daga 23 da kuma kiba mai tsanani daga 25, saboda haɗarin lafiya yana bayyana a ƙaramin BMI a cikin al\'ummomin Asiya da yawa.',
            ],
            [
                'question' => 'Shin BMI daidai ne ga kowa?',
                'answer' => 'A\'a. Ba ya bambance tsoka da kitse, don haka yana iya ruda \'yan wasa da tsofaffi. Ba na mata masu juna biyu ba ne, kuma yara suna buƙatar jadawali bisa shekarunsu da jinsinsu. Likita zai iya tantance lafiyarka yadda ya kamata.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Tsayi (cm)',
            'weight_kg' => 'Nauyi (kg)',
            'height_ft' => 'Tsayi (ƙafa)',
            'height_in' => 'Tsayi (inci)',
            'weight_lb' => 'Nauyi (fam)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Matsakaicin nauyi mai kyau',
            'for_your_height' => 'ga tsayinka',
            'underweight' => 'Rashin nauyi',
            'healthy' => 'Nauyi mai kyau',
            'overweight' => 'Kiba fiye da kima',
            'obese' => 'Kiba mai tsanani',
            'size_required' => 'Shigar da tsayinka da nauyinka',
            'height_unlikely' => 'Duba tsayin. Ya kamata ya kasance tsakanin 50 da 300 cm',
            'note' => 'Na manya kawai. BMI hanyar tantancewa ce kawai, ba ganewar cuta ba.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Na\'urar Yanke Hoto',
        'title' => 'Yanke Hotuna a Intanet - Na\'urar Yanke Hoto Kyauta',
        'description' => 'Yanke hoton JPG, PNG ko WebP ta hanyar jan akwati, da ma\'auni tsayayyu kamar murabba\'i, 16:9 da 4:5 ko ainihin girma a pixels. Yana aiki a cikin browser ɗinka.',
        'faq' => [
            [
                'question' => 'Yaya zan yanke zuwa ainihin girma?',
                'answer' => 'Rubuta faɗi da tsayi a pixels, sannan ja akwatin zuwa ɓangaren da kake son ajiyewa.',
            ],
            [
                'question' => 'Shin yanke hoto yana rage inganci?',
                'answer' => 'Ɓangaren da ka ajiye ba a canza masa girma. PNG yana kasancewa ba tare da asarar inganci ba, yayin da ake sake adana JPG ko WebP da inganci mai girma.',
            ],
            [
                'question' => 'Ana ɗora hotona zuwa intanet?',
                'answer' => 'A\'a. Ana yanke hoton a cikin browser ɗinka kuma bai taɓa barin na\'urarka ba.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Wurin yankewa: ja shi ko yi amfani da maɓallan kibiya don motsa shi',
            'unsupported' => 'Browser ɗinka ba zai iya buɗe wannan hoton ba. Gwada fayil na PNG, JPG, GIF ko WebP',
            'original_size' => 'ya kasance :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Mai Samar da Kalmar Sirri',
        'title' => 'Mai Samar da Kalmar Sirri Mai Ƙarfi - Bazuwar kuma Amintacce',
        'description' => 'Samar da kalmomin sirri masu ƙarfi na bazuwar. Zaɓi tsayi da ko za a yi amfani da manyan haruffa, ƙananan haruffa, lambobi da alamomi. Ana ƙirƙira su a cikin browser ɗinka.',
        'faq' => [
            [
                'question' => 'Tsawon kalmar sirri nawa ya kamata ya kai?',
                'answer' => 'Yi amfani da haruffa 12 aƙalla, kuma 16 ko fiye don asusu masu muhimmanci. Ƙarin tsayi yana ƙara ƙarfi fiye da ƙarin alamomi.',
            ],
            [
                'question' => 'Shin waɗannan kalmomin sirri suna da aminci?',
                'answer' => 'Eh. Suna fitowa daga mai samar da bazuwar na cryptographic na browser ɗinka kuma ba a taɓa aika su ko adana su ba. Ajiye wadda kake amfani da ita a cikin manajan kalmomin sirri.',
            ],
            [
                'question' => 'Menene haruffa masu kama da juna?',
                'answer' => 'Haruffa da ake iya ruɗawa: I, l da 1, da kuma O, o da 0. Cire su idan wani zai karanta ko ya rubuta kalmar sirri da hannu.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Kunna aƙalla nau\'in haruffa ɗaya',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Mai Samar da Lorem Ipsum',
        'title' => 'Mai Samar da Lorem Ipsum - Rubutun Wucin Gadi',
        'description' => 'Samar da rubutun wucin gadi na lorem ipsum ta sakin layi, jimloli ko kalmomi, a matsayin rubutu na kai-tsaye ko tare da alamomin sakin layi na HTML.',
        'faq' => [
            [
                'question' => 'Menene lorem ipsum?',
                'answer' => 'Latin ne da aka cakuɗa ana amfani da shi wajen cike tsari kafin ainihin rubutu ya shirya. An ɗauko shi daga wani aikin Cicero na shekara ta 45 kafin haihuwar Annabi Isa.',
            ],
            [
                'question' => 'Me yasa ba za a yi amfani da ainihin rubutu ba?',
                'answer' => 'Rubutu mai iya karantuwa yana jawo hankali ga ma\'anarsa. Rubutun wucin gadi yana bai wa mutane damar tantance tsari, nau\'in rubutu da tazara.',
            ],
            [
                'question' => 'Zan iya samunsa a matsayin HTML?',
                'answer' => 'Eh. Kunna zaɓin alamomin HTML don naɗe kowane sakin layi da alamomin <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Mai Duba Bambancin Rubutu',
        'title' => 'Bambancin Rubutu - Kwatanta Rubutu Biyu a Intanet',
        'description' => 'Kwatanta rubutu biyu ka ga abin da aka ƙara, aka cire ko aka canza, layi-layi da kalma-kalma. Rubutunka yana nan a cikin browser ɗinka.',
        'faq' => [
            [
                'question' => 'Menene ma\'anar launukan?',
                'answer' => 'Layuka ja suna cikin ainihin rubutu kaɗai, layuka kore kuma suna cikin rubutun da aka canza kaɗai. Kalmomin da suka bambanta a cikin layi ana haskaka su sosai.',
            ],
            [
                'question' => 'Zan iya share sarari ko manyan haruffa daga lissafi?',
                'answer' => 'Eh. Kunna Yi watsi da sarari ko Yi watsi da girman harafi, layukan da suka bambanta ta wannan hanyar kaɗai za a ɗauke su iri ɗaya.',
            ],
            [
                'question' => 'Me Kwafi yake ba ni?',
                'answer' => 'Unified diff, tsarin da Git da kayan aikin patch ke amfani da shi, tare da − don layukan da aka cire da + don waɗanda aka ƙara.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Liƙa sigar farko a nan',
            'placeholder_changed' => 'Liƙa sigar ta biyu a nan',
            'empty' => 'Liƙa nau\'o\'i biyu na rubutu don ganin bambance-bambancen.',
            'identical' => 'Rubutun iri ɗaya ne',
            'added' => 'Layukan da aka ƙara: :count',
            'removed' => 'Layukan da aka cire: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Na\'urar Gwajin Regex',
        'title' => 'Na\'urar Gwajin Regex - Gwada Regular Expressions a Intanet',
        'description' => 'Gwada regular expression a kan rubutunka. Duba kowane daidaito (match) da aka haskaka tare da matsayinsa da groups ɗinsa, sannan ka duba samfurin maye gurbi.',
        'faq' => [
            [
                'question' => 'Wane salon regex yake amfani da shi?',
                'answer' => 'JavaScript, kamar yadda browser ɗinka yake gudanar da shi. Mafi yawan patterns suna aiki iri ɗaya a PHP, Python da Java, amma wasu siffofi sun bambanta, kamar lookbehind da named groups.',
            ],
            [
                'question' => 'Yaya zan yi amfani da groups a cikin maye gurbi?',
                'answer' => 'Rubuta $1 don group na farko, $2 don na biyu, $<name> don named group, da $& don daidaiton gaba ɗaya.',
            ],
            [
                'question' => 'Me ya sa yake cewa pattern ɗina yana ɗaukar lokaci mai tsawo?',
                'answer' => 'Maimaitawa a cikin juna kamar (a+)+ na iya sa injin ya gwada haɗuwa masu yawa ƙwarai. Gwajin yana tsayawa bayan daƙiƙa 2 don kada shafin ya daskare.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'misali (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Manna rubutun da za a bincika',
            'placeholder_replacement' => 'misali $1',
            'hint_pattern' => 'Ba tare da slashes a kewaye da shi ba. Saita flags ɗin a sama.',
            'hint_replacement' => 'Na zaɓi. Cika shi don ganin rubutun bayan maye gurbi.',
            'empty' => 'Shigar da pattern don ganin daidaitattun sakamakonsa.',
            'match_count' => 'Daidaito: :count',
            'replaced' => 'Bayan maye gurbi',
            'too_slow' => 'Wannan pattern yana ɗaukar lokaci mai tsawo. Sauƙaƙa shi, misali ta cire maimaitawa a cikin juna.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Na\'urar Rage Girman HTML, CSS & JavaScript',
        'title' => 'Na\'urar Rage Girman HTML, CSS & JS - Rage Girman Code a Intanet',
        'description' => 'Cire bayanan sharhi da karin sarari daga HTML, CSS ko JavaScript domin shafuka su buɗe da sauri. Ana sarrafa code ɗin a cikin browser ɗinka.',
        'faq' => [
            [
                'question' => 'Shin rage girman code yana canza yadda code ɗina yake aiki?',
                'answer' => 'A\'a. Wannan kayan aiki yana cire sharhi da sarari kawai waɗanda browser ba sa kula da su. Ba ya canza sunayen variable ko sake rubuta code ɗinka.',
            ],
            [
                'question' => 'Zan iya mayar da code da aka rage girmansa zuwa mai sauƙin karantawa?',
                'answer' => 'Eh, yi amfani da Code Beautifier don sake ƙara layuka da shigar rubutu. Sharhi ya ɓace ke nan har abada, don haka ka riƙe ainihin fayil ɗinka.',
            ],
            [
                'question' => 'Me ya sa sakamakon JavaScript ya fi girma fiye da na sauran na\'urorin rage girma?',
                'answer' => 'Kayan gini kamar Terser suna rage sunayen variable kuma suna sake rubuta expression. Hakan yana rage girma fiye da haka, amma yana iya lalata code da ya dogara da sunaye.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Wannan JavaScript yana da kuskuren syntax',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Na\'urar Tsara YAML',
        'title' => 'Na\'urar Tsara & Tantance YAML - Gyara Shigar Rubutu a Intanet',
        'description' => 'Tsara YAML da shigar rubutu iri ɗaya, duba shi don kurakurai kuma jera maɓallansa. Sharhi, alamar zance da lambobi suna kasancewa yadda ka rubuta su.',
        'faq' => [
            [
                'question' => 'Shin ana riƙe sharhina?',
                'answer' => 'Eh. Sharhi yana kasancewa kusa da maɓalli ko darajar da yake na ta. Ana cire layuka marasa komai.',
            ],
            [
                'question' => 'Shin tsarawa yana canza darajojina?',
                'answer' => 'A\'a. Darajoji kamar 1.10, yes da 0o14 ana mayar da su yadda aka rubuta su daidai, kuma rubutu mai alamar zance yana kasancewa da ita.',
            ],
            [
                'question' => 'Me ya sa YAML ba ya karɓar tab?',
                'answer' => 'Ƙa\'idar YAML tana ba da izinin sarari kawai don shigar rubutu. Maye gurbin kowane tab da sarari, sannan ka sake tsarawa.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML mara inganci',
            'comments_removed' => 'Ba a iya riƙe sharhi a wannan fayil ɗin ba',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Mai Bayanin Cron Expression',
        'title' => 'Mai Bayanin Cron Expression - Ma\'ana & Lokutan Gudu na Gaba',
        'description' => 'Manna jadawalin cron don ganin ma\'anar kowane fili da lokutan gaba da zai gudana a yankin lokacinka.',
        'faq' => [
            [
                'question' => 'Menene ma\'anar filaye biyar ɗin?',
                'answer' => 'Daga hagu zuwa dama: minti, awa, ranar wata, wata da ranar mako. Alamar asterisk tana nufin kowace daraja.',
            ],
            [
                'question' => 'Menene ma\'anar */15?',
                'answer' => 'Duk bayan raka\'a 15, daga mafi ƙarancin daraja. A filin minti yana nufin a minti 0, 15, 30 da 45 bayan cikar awa.',
            ],
            [
                'question' => 'Me ya sa aikina yake gudana a ranakun da ban zata ba?',
                'answer' => 'Idan ka saita ranar wata da ranar mako duka, cron yana gudana idan ɗayansu ya dace, ba sai duka biyun sun dace ba.',
            ],
        ],
        'labels' => [
            'minute' => 'Minti',
            'hour' => 'Awa',
            'day' => 'Ranar wata',
            'month' => 'Wata',
            'weekday' => 'Ranar mako',
            'every_minute' => 'kowane minti',
            'every_hour' => 'kowace awa',
            'every_day' => 'kowace rana',
            'every_month' => 'kowane wata',
            'every_weekday' => 'kowace ranar mako',
            'either_day' => 'Yana gudana idan ko ranar wata ko ranar mako ta yi daidai.',
            'next_runs' => 'Gudanarwa na gaba',
            'never' => 'Wannan jadawali ba ya gudana ko sau ɗaya, saboda ranar ba ta wanzu.',
            'five_fields' => 'Jadawalin cron yana buƙatar filaye 5: ":line"',
            'seconds_field' => 'Wannan yana kama da jadawali mai filin daƙiƙa. Cire filin farko kuma yi amfani da filaye 5: ":line"',
            'invalid_field' => 'Filin :field: ":value" bai inganta ba',
        ],
    ],

    'html-entities' => [
        'name' => 'Mai Rubuta da Warware HTML Entity',
        'title' => 'Mai Rubuta da Warware HTML Entity - Escape HTML a Kan Layi',
        'description' => 'Mayar da haruffa kamar <, > da & zuwa HTML entities domin su bayyana a matsayin rubutu, ko mayar da entities zuwa haruffa na yau da kullum.',
        'faq' => [
            [
                'question' => 'Yaushe nake buƙatar rubuta HTML a matsayin entities?',
                'answer' => 'Idan kana so shafi ya nuna lamba ko haruffa na musamman a matsayin rubutu. Idan ba a yi encoding ba, burauza za ta karanta <b> a matsayin tag maimakon ta nuna shi.',
            ],
            [
                'question' => 'Waɗanne haruffa ake yi wa encoding kullum?',
                'answer' => 'Guda biyar masu ma\'ana a HTML: &, <, >, " da \'. Kunna zaɓin domin a yi wa alamomin lafazi, alamomi da emoji encoding ma.',
            ],
            [
                'question' => 'Shin encoding yana sa abin da mai amfani ya shigar ya zama lafiya?',
                'answer' => 'Yana da aminci ga rubutu tsakanin tags da cikin attributes masu alamar zance. Bai isa a cikin scripts, styles ko links ba, don haka yi amfani da escaping na framework ɗinka a can.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Cire Layukan da Suka Maimaita',
        'title' => 'Cire Layukan da Suka Maimaita a Kan Layi - Tsabtace Jerin Abubuwa',
        'description' => 'Share layukan da aka maimaita daga jeri kuma ka riƙe na farko na kowanne, bisa tsarin asali. Yana da amfani ga imel, keywords da logs.',
        'faq' => [
            [
                'question' => 'Wane kwafin layi ake riƙewa?',
                'answer' => 'Na farko. Sauran layukan suna kasancewa a tsarinsu iri ɗaya.',
            ],
            [
                'question' => 'Me ya sa layuka biyu da suke kama da juna aka riƙe su duka?',
                'answer' => 'Wataƙila sun bambanta a manyan haruffa ko sarari. Kunna Ignore case da Trim lines domin a ɗauke su iri ɗaya.',
            ],
            [
                'question' => 'Akwai iyaka ta girma?',
                'answer' => 'Babu iyaka ta musamman. Jerin da ke da layuka ɗaruruwan dubbai yana aiki a mafi yawan kwamfutoci, domin komai yana gudana a burauzarka.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Tsara Layuka',
        'title' => 'Tsara Layuka bisa Haruffa a Kan Layi - A zuwa Z, Tsayi, Bazuwar',
        'description' => 'Tsara jeri bisa haruffa, juya shi baya, tsara shi bisa tsayin layi ko gauraya shi ba tare da tsari ba.',
        'faq' => [
            [
                'question' => 'Yaya ake tsara lambobi?',
                'answer' => 'Idan Sort numbers by value yana kunne, "item 2" yana gaban "item 10". Kashe shi domin a kwatanta lamba bayan lamba.',
            ],
            [
                'question' => 'Yaya ake tsara haruffa masu alamar lafazi?',
                'answer' => 'Bisa haruffan harshen da kake kallon shafin da shi, don haka haruffa kamar é ko ñ su tafi inda mai karatu na asali yake tsammani.',
            ],
            [
                'question' => 'Zan iya gauraya jeri fiye da sau ɗaya?',
                'answer' => 'Eh. Zaɓi wani tsari sannan ka sake danna Shuffle, ko ka gyara rubutun, domin samun sabon tsari na bazata.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Mai Ƙirƙirar Rubutu Mai Ado',
        'title' => 'Mai Ƙirƙirar Rubutu Mai Ado - Kwafa da Liƙa Fonts',
        'description' => 'Mayar da rubutu na yau da kullum zuwa salo mai kauri, karkace, rubutun hannu, gothic da sauransu domin kwafa zuwa bio na shafukan sada zumunta, posts da hira.',
        'faq' => [
            [
                'question' => 'Shin waɗannan fonts ne na gaske?',
                'answer' => 'A\'a. Haruffan Unicode na musamman ne masu kama da haruffa masu salo, don haka suna riƙe kamanninsu duk inda ka liƙa su.',
            ],
            [
                'question' => 'Me ya sa nake ganin akwatuna marasa komai?',
                'answer' => 'Na\'urar ko manhajar ba ta da font mai waɗannan haruffa. Gwada wani salo, domin mai kauri da karkace suna aiki a wurare mafi yawa.',
            ],
            [
                'question' => 'Shin akwai wasu illoli?',
                'answer' => 'Masu karanta allo (screen readers) na iya tsallake waɗannan haruffa ko su karanta su ɗaya bayan ɗaya, kuma bincike ba ya samunsu a koyaushe. Yi amfani da su don ado, ba don muhimman bayanai ba.',
            ],
        ],
        'labels' => [
            'bold' => 'Kauri',
            'italic' => 'Rubutu a karkace',
            'bold_italic' => 'Kauri a karkace',
            'sans_bold' => 'Kauri na zamani',
            'sans_italic' => 'Karkace na zamani',
            'script' => 'Rubutun hannu',
            'bold_script' => 'Rubutun hannu mai kauri',
            'gothic' => 'Gothic',
            'double_struck' => 'Layi biyu',
            'monospace' => 'Na\'urar rubutu',
            'circled' => 'Da\'ira',
            'squared' => 'Murabba\'i',
            'wide' => 'Fadi',
            'strikethrough' => 'Zane ta tsakiya',
            'underline' => 'Zane a ƙasa',
            'upside_down' => 'A juye',
            'copy' => 'Kwafa',
            'copied' => 'An kwafa!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Mai Ƙirƙirar Favicon',
        'title' => 'Mai Ƙirƙirar Favicon - Yi favicon.ico da Alamomin App daga Hoto',
        'description' => 'Mayar da tambari ko hoto zuwa favicon.ico da duk girman alamar da gidan yanar gizo ke buƙata, tare da HTML don ƙara su.',
        'faq' => [
            [
                'question' => 'Me ke cikin abin da ake saukarwa?',
                'answer' => 'ZIP mai ɗauke da favicon.ico (pixel 16, 32 da 48), alamomin PNG daga pixel 16 zuwa 512, alamar Apple touch, web manifest da lambar HTML.',
            ],
            [
                'question' => 'Wane hoto ya kamata in fara da shi?',
                'answer' => 'Hoto mai murabba\'i na akalla pixel 512 × 512 mai siffa mai sauƙi. Ƙananan bayanai da dogon rubutu suna ɓacewa a pixel 16.',
            ],
            [
                'question' => 'Me yasa tsohon favicon na yana nan yana fitowa?',
                'answer' => 'Masu bincike suna ajiye favicon na dogon lokaci. Buɗe shafin a taga ta sirri ko share cache don ganin sabon.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Ba a iya karanta wannan fayil a matsayin hoto ba',
            'small_image' => 'Wannan hoton pixel :size ne kawai. Manyan alamomin na iya yin duhu, don haka yi amfani da akalla 512 × 512 idan za ka iya.',
            'html_heading' => 'Ƙara wannan a cikin <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Mai Juya Ƙafa',
        'title' => 'Mai Juya Ƙafa - Juya Ƙafar don Zaɓar Suna ba da Tsari',
        'description' => 'Ƙara sunaye ko zaɓuɓɓuka, juya ƙafar ta zaɓi ɗaya ba da tsari ba. Don kyaututtuka, azuzuwa, wasanni da yanke shawara.',
        'faq' => [
            [
                'question' => 'Shin ƙafar tana da adalci?',
                'answer' => 'Eh. Kowane shigarwa yana da dama iri ɗaya a kowane juyawa. Na\'urar zaɓe bbazuwar mai tsaro ta burauzarka ce ke zaɓar wanda ya yi nasara kafin ƙafar ta fara juyawa.',
            ],
            [
                'question' => 'Zan iya ba wa shigarwa ɗaya dama mafi kyau?',
                'answer' => 'Eh. Ƙara shi a layi fiye da ɗaya, kuma kowane layi yana samun nasa yanki.',
            ],
            [
                'question' => 'Yaya zan zaɓi masu nasara daban-daban da yawa?',
                'answer' => 'Kunna Cire wanda ya ci nasara bayan kowane juyawa, domin kada kowa ya ci sau biyu.',
            ],
        ],
        'labels' => [
            'entry' => 'Zaɓi na :number',
            'entries' => 'Shigarwa (ɗaya a kowane layi)',
            'spin' => 'Juya',
            'winner' => 'Wanda ya ci nasara shi ne',
            'history' => 'Sakamakon baya',
            'need_two' => 'Ƙara shigarwa biyu aƙalla don juyawa.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Mai Canza Yankin Lokaci',
        'title' => 'Mai Canza Yankin Lokaci - Kwatanta Lokuta a Faɗin Duniya',
        'description' => 'Canza kwanan wata da lokaci zuwa wani yankin lokaci ka ga karfe nawa ne a manyan birane. An haɗa da lokacin daylight saving.',
        'faq' => [
            [
                'question' => 'Shin ana la\'akari da daylight saving time?',
                'answer' => 'Eh. Mai canza lokacin yana amfani da ƙa\'idojin da suke aiki a kowane birni a ranar da ka zaɓa, ba na yau ba.',
            ],
            [
                'question' => 'Menene UTC?',
                'answer' => 'Coordinated Universal Time, ma\'aunin da ake auna dukkan yankunan lokaci daga gare shi. UTC+7 yana gaba da shi da awanni 7.',
            ],
            [
                'question' => 'Birnina baya cikin jerin. Me zan zaɓa?',
                'answer' => 'Zaɓi birni a yankin lokaci ɗaya. Ga yawancin ƙasashe, babban birni ko birni mafi girma ya dace.',
            ],
        ],
        'fields' => [
            'date' => 'Kwanan wata',
            'time' => 'Lokaci',
        ],
        'labels' => [
            'difference' => 'Bambancin lokaci',
            'ahead' => 'Lokacin :city yana gaba da awanni :hours',
            'behind' => 'Lokacin :city yana baya da awanni :hours',
            'same_time' => 'Lokaci ɗaya',
            'skipped' => 'Agogo yana tafiya gaba a wannan lokaci, don haka wannan lokacin babu shi a yankin lokaci na farko. An yi amfani da lokaci mai inganci na gaba.',
            'date_required' => 'Shigar da kwanan wata da lokaci',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Mai Lissafin VAT',
        'title' => 'Mai Lissafin VAT - Ƙara ko Cire VAT & GST',
        'description' => 'Ƙara VAT a kan farashi, ko ka nemo farashi ba tare da haraji ba da harajin da ke cikin farashin da ya riga ya haɗa shi. Yana aiki da kowane kaso, har da GST da harajin siyarwa.',
        'faq' => [
            [
                'question' => 'Yaya zan cire VAT daga farashi?',
                'answer' => 'Raba farashin da 1 tare da kaso. Da VAT 20%, 120 ÷ 1.20 = 100, don haka VAT ɗin shi ne 20.',
            ],
            [
                'question' => 'Me yasa ba zan iya cire 20% daga jimillar kawai ba?',
                'answer' => 'Domin VAT ɗin kashi 20% ne na farashin da babu haraji, ba na jimillar ba. 20% na 120 shi ne 24, amma VAT ɗin da ke ciki 20 ne kawai.',
            ],
            [
                'question' => 'Wane kaso zan yi amfani da shi?',
                'answer' => 'Kason ya danganta da ƙasa da kuma kayan. Duba kason yanzu a hukumar harajin ƙasarka.',
            ],
        ],
        'fields' => [
            'price' => 'Farashi',
            'vat_rate' => 'Kason VAT',
        ],
        'labels' => [
            'net' => 'Farashi ba tare da VAT ba',
            'vat' => 'VAT',
            'gross' => 'Farashi tare da VAT',
            'price_required' => 'Shigar da farashi',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Mai Lissafin Albashi na Vietnam',
        'title' => 'Na\'urar Lissafin Albashin Vietnam daga Gross zuwa Net 2027',
        'description' => 'Mayar da albashin Vietnam daga gross zuwa net ko daga net zuwa gross, tare da kuɗin inshora na 2027, rangwamen iyali da harajin kuɗin shiga na mutum.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin albashin net a Vietnam?',
                'answer' => 'Albashin net shi ne albashin gross ba tare da inshora na wajibi (10.5%) da harajin kuɗin shiga na mutum ba. Ana cire haraji ne daga abin da ya rage bayan inshora da rangwamen iyali.',
            ],
            [
                'question' => 'Menene rangwamen iyali?',
                'answer' => 'Miliyan 15.5 na VND a wata don kanka da miliyan 6.2 na VND ga kowane wanda ka yi wa rajista a matsayin wanda kake ɗauka nauyinsa.',
            ],
            [
                'question' => 'Menene albashin inshora?',
                'answer' => 'Albashin da kamfaninka ya bayyana don inshorar zamantakewa. Idan bai kai albashin gross ɗinka ba, shigar da shi. Ka bar 0 don amfani da cikakken albashi.',
            ],
        ],
        'fields' => [
            'salary' => 'Albashin wata-wata (VND)',
            'dependents' => 'Adadin waɗanda kake ɗaukar nauyi',
            'insurance_salary' => 'Albashin inshora (VND, 0 = cikakken albashi)',
        ],
        'labels' => [
            'gross' => 'Albashin gross',
            'net' => 'Albashin net',
            'insurance' => 'Inshora',
            'social' => 'Inshorar zamantakewa',
            'health' => 'Inshorar lafiya',
            'unemployment' => 'Inshorar rashin aikin yi',
            'income' => 'Kuɗin shiga kafin haraji',
            'personal_deduction' => 'Rangwamen kai',
            'dependents_deduction' => 'Rangwamen waɗanda ake ɗaukar nauyi',
            'taxable' => 'Kuɗin shiga mai haraji',
            'tax' => 'Harajin kuɗin shiga na mutum',
            'note' => 'Ƙiyasi ne ga mazaunan da ake biyan haraji masu kwangilar aiki ta wata 3 ko fiye, bisa ƙa\'idojin da za su fara aiki daga 1 ga Janairu 2027. Ba a haɗa alawus ɗin da ba a biyan haraji a kai ba.',
            'salary_required' => 'Shigar da albashi',
            'salary_too_high' => 'Wannan albashin ya yi yawa da ba za a iya lissafawa ba',
            'insurance_too_high' => 'Albashin inshora ya yi yawa ga wannan albashin',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Na\'urar Lissafin Kyauta',
        'title' => 'Na\'urar Lissafin Kyauta - Raba Kuɗin Abinci da Kyauta',
        'description' => 'Lissafa kyautar da za a ba a kan kuɗin abinci da kuma nawa kowane mutum zai biya idan an raba shi.',
        'faq' => [
            [
                'question' => 'Nawa ya kamata in bayar a matsayin kyauta?',
                'answer' => 'Ya danganta da ƙasa. A Amurka 15% zuwa 20% ya zama ruwan dare a gidajen abinci, yayin da a ƙasashe da yawa an riga an haɗa kuɗin hidima ko kuma ɗan kaɗan ya isa.',
            ],
            [
                'question' => 'Shin in ba da kyauta a kan kuɗin kafin haraji ko bayan haraji?',
                'answer' => 'Duka biyun babu laifi. Kuɗin kafin haraji shi ne zaɓin gargajiya, kuma yana ba da kyauta ƙasa kaɗan.',
            ],
            [
                'question' => 'Me ƙara zuwa lamba cikakkiya yake yi?',
                'answer' => 'Kowane kaso yana ƙaruwa zuwa cikakken adadi na gaba, kuma ana ƙara abin da ya wuce a kan kyautar.',
            ],
        ],
        'fields' => [
            'bill' => 'Kuɗin abinci',
            'tip_percent' => 'Kyauta',
            'people' => 'Adadin mutane',
        ],
        'labels' => [
            'per_person' => 'Kowane mutum zai biya',
            'tip' => 'Kyauta',
            'bill' => 'Kuɗin lissafi',
            'total' => 'Jimilla da tip',
            'people' => 'Mutane',
            'tip_per_person' => 'Tip ga kowane mutum',
            'bill_required' => 'Shigar da adadin kuɗin lissafin',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Na\'urar Lissafin GPA',
        'title' => 'Na\'urar Lissafin GPA - Matsakaicin Maki bisa Credits',
        'description' => 'Lissafa matsakaicin makinka daga maki na haruffa a ma\'aunin 4.0, ko matsakaicin maki na lambobi a kowane ma\'auni.',
        'faq' => [
            [
                'question' => 'Yaya ake lissafin GPA?',
                'answer' => 'A ninka makin kowane maki da credits na darasin, a haɗa sakamakon sannan a raba da jimillar credits.',
            ],
            [
                'question' => 'Maki nawa kowane harafi yake da shi?',
                'answer' => 'A shi ne 4, B shi ne 3, C shi ne 2, D shi ne 1, F kuma shi ne 0. Alamar ƙari tana ƙara 0.3, alamar ragi kuma tana rage 0.3, amma A+ shi ma ana lissafa shi a matsayin 4.',
            ],
            [
                'question' => 'Zan iya amfani da shi don maki na cikin 10, 20 ko 100?',
                'answer' => 'Eh. Zaɓi maki na lambobi sannan ka shigar da kowane maki a ma\'auni ɗaya. Sakamakon ma yana kan wannan ma\'aunin.',
            ],
        ],
        'labels' => [
            'course' => 'Darasi',
            'credits' => 'Credits',
            'grade' => 'Maki',
            'add' => 'Ƙara darasi',
            'remove' => 'Cire darasi',
            'gpa' => 'GPA',
            'average' => 'Matsakaici',
            'total_credits' => 'Jimillar credits',
            'empty' => 'Zaɓi maki na aƙalla darasi ɗaya.',
        ],
    ],

    'online-timer' => [
        'name' => 'Na\'urar Ƙidayar Lokaci ta Intanet',
        'title' => 'Na\'urar Ƙidayar Lokaci, Agogon Gudu da Pomodoro ta Intanet - Kyauta da Sauti',
        'description' => 'Na\'urar ƙidayar lokaci mai sauti, agogon gudu mai lokutan zagaye da na\'urar Pomodoro don aiki cikin natsuwa, duk a shafi ɗaya.',
        'faq' => [
            [
                'question' => 'Shin na\'urar ƙidayar lokaci tana ci gaba da aiki a wani shafi daban?',
                'answer' => 'Eh. Tana ci gaba da ƙidaya kuma tana yin ƙara yayin da kake amfani da wasu shafuka, ana kuma nuna lokacin da ya rage a taken shafin. Kada ka rufe shafin ko ka bar kwamfutar ta yi barci.',
            ],
            [
                'question' => 'Me ya sa ba na jin sauti?',
                'answer' => 'Duba cewa Sauti yana kunne, shafin ba a rufe sautinsa ba, kuma ƙarar sauti ta isa. A waya, kashe yanayin shiru ma.',
            ],
            [
                'question' => 'Menene dabarar Pomodoro?',
                'answer' => 'Kana aiki na minti 25, sai ka huta na minti 5. Bayan zaman aiki huɗu sai ka ɗauki hutu mai tsayi na minti 15.',
            ],
        ],
        'labels' => [
            'hours' => 'Awanni',
            'minutes' => 'Mintuna',
            'seconds' => 'Daƙiƙa',
            'minutes_short' => 'min',
            'start' => 'Fara',
            'pause' => 'Dakata',
            'lap' => 'Zagaye',
            'skip' => 'Tsallake',
            'finished' => 'Lokaci ya cika!',
            'focus' => 'Mai da hankali',
            'short_break' => 'Gajeren hutu',
            'long_break' => 'Doguwar hutu',
            'sessions' => 'Zaman da aka kammala',
            'lap_time' => 'Lokacin zagaye',
            'total_time' => 'Jimillar lokaci',
        ],
    ],
];

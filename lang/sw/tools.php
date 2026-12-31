<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Validator Mtandaoni',
        'description' => 'Panga, thibitisha, punguza nafasi na upange JSON. Hitilafu huonyesha mstari na safu kamili.',
        'faq' => [
            [
                'question' => 'Je, JSON yangu hutumwa kwenye seva?',
                'answer' => 'Hapana. Kupanga na kuthibitisha hufanyika kikamilifu kwenye kivinjari chako.',
            ],
            [
                'question' => 'Je, naweza kupunguza JSON pia?',
                'answer' => 'Ndiyo. Weka Hali (Mode) kuwa Minify ili kuondoa nafasi zote.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON si sahihi',
            'location' => 'mstari :line, safu :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Mtandaoni - Chunguza JSON kama Mti',
        'description' => 'Tazama JSON kama mti unaokunjika. Tafuta funguo na thamani, na nakili njia ya nodi yoyote.',
        'faq' => [
            [
                'question' => 'Je, JSON yangu hutumwa kwenye seva?',
                'answer' => 'Hapana. JSON huchambuliwa na kuchorwa kama mti kikamilifu kwenye kivinjari chako.',
            ],
            [
                'question' => 'Nawezaje kupata njia ya thamani?',
                'answer' => 'Bofya safu yoyote kwenye mti. Njia yake, kama $.users[0].name, itaonekana chini ya mti pamoja na kitufe cha kuinakili.',
            ],
            [
                'question' => 'Je, inaweza kufungua faili kubwa?',
                'answer' => 'Ndiyo. Viwango vya kwanza tu huchorwa mwanzoni, na viwango vya ndani zaidi huchorwa unapovifungua, hivyo hati kubwa zinabaki haraka.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON si sahihi',
            'location' => 'mstari :line, safu :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier Mtandaoni',
        'description' => 'Panga na thibitisha XML kwa nafasi ya kujongeza (indentation) unayochagua.',
        'faq' => [
            [
                'question' => 'Je, inathibitisha XML yangu?',
                'answer' => 'Ndiyo. Kichanganuzi cha XML cha kivinjari chako hukagua hati na kuripoti hitilafu ya kwanza.',
            ],
            [
                'question' => 'Je, maoni na CDATA huhifadhiwa?',
                'answer' => 'Ndiyo. Maoni, sehemu za CDATA na maagizo ya uchakataji huhifadhiwa jinsi yalivyo.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML si sahihi',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier Mtandaoni',
        'description' => 'Panga maswali ya SQL kwa MySQL, PostgreSQL, SQLite, SQL Server na Oracle.',
        'faq' => [
            [
                'question' => 'Ni lahaja gani za SQL zinazotumika?',
                'answer' => 'SQL ya kawaida, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) na Oracle PL/SQL.',
            ],
            [
                'question' => 'Je, inaendesha swali langu?',
                'answer' => 'Hapana. Swali hupangwa upya kwenye kivinjari chako tu, na halitekelezwi kamwe.',
            ],
        ],
        'labels' => [
            'invalid' => 'Imeshindwa kupanga SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Mtandaoni',
        'description' => 'Panga msimbo wa HTML, CSS na JavaScript uliofupishwa au usiopangwa vizuri.',
        'faq' => [
            [
                'question' => 'Je, inaweza kufungua msimbo uliofupishwa?',
                'answer' => 'Ndiyo. Bandika msimbo uliopunguzwa na utapangwa upya kuwa mistari inayosomeka.',
            ],
            [
                'question' => 'Je, inabadilisha jinsi msimbo wangu unavyofanya kazi?',
                'answer' => 'Hapana. Ni nafasi tupu na mivunjo ya mistari pekee inayobadilika.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Kigeuzi cha JSON, YAML, XML na CSV',
        'title' => 'Geuza JSON kuwa YAML, XML, CSV au TOML Mtandaoni',
        'description' => 'Geuza data kati ya JSON, YAML, XML, CSV na TOML kwa mwelekeo wowote.',
        'faq' => [
            [
                'question' => 'Vitu vilivyo ndani ya vitu vingine vinaandikwaje kwenye CSV?',
                'answer' => 'Kila safu lazima iwe kitu. Thamani zilizo ndani zinaandikwa kama maandishi ya JSON kwenye seli yake.',
            ],
            [
                'question' => 'XML inapangwaje kuwa JSON?',
                'answer' => 'Sifa hugeuka kuwa funguo zinazoanza na @, vipengele vinavyojirudia hugeuka kuwa safu, na maandishi mchanganyiko huwekwa kwenye #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Ingizo si sahihi',
            'xml_unsupported' => 'Ingizo la XML linahitaji kivinjari chenye DOMParser.',
            'csv_needs_rows' => 'Matokeo ya CSV yanahitaji orodha ya vitu, kwa mfano [{"id": 1}].',
            'row' => 'safu :row',
            'toml_needs_table' => 'Matokeo ya TOML yanahitaji kitu cha JSON katika ngazi ya juu, kwa mfano {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown kuwa HTML',
        'title' => 'Kigeuzi cha Markdown kuwa HTML chenye Onyesho la Moja kwa Moja',
        'description' => 'Geuza Markdown ya mtindo wa GitHub kuwa HTML na uhakiki matokeo.',
        'faq' => [
            [
                'question' => 'Ni mtindo upi wa Markdown unatumika?',
                'answer' => 'Markdown ya mtindo wa GitHub, ikijumuisha jedwali, orodha za kazi na vizuizi vya msimbo vilivyofungwa.',
            ],
            [
                'question' => 'Je, onyesho la kukagua ni salama?',
                'answer' => 'Ndiyo. Onyesho linaonyeshwa kwenye sanduku la usalama ambapo hati haziwezi kuendeshwa.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML kuwa Markdown',
        'title' => 'Kigeuzi cha HTML kuwa Markdown Mtandaoni',
        'description' => 'Geuza HTML kuwa Markdown safi ya CommonMark au ya mtindo wa GitHub kwenye kivinjari chako.',
        'faq' => [
            [
                'question' => 'Kuna tofauti gani kati ya CommonMark na GFM?',
                'answer' => 'CommonMark ndicho kiwango kikali cha Markdown. GitHub Flavored Markdown inakijenga juu yake kwa jedwali, mstari wa kupitisha na orodha za kazi. Katika hali ya CommonMark, jedwali na mstari wa kupitisha huhifadhiwa kama HTML, jambo ambalo CommonMark inaruhusu.',
            ],
            [
                'question' => 'Je, hati na mitindo hubadilishwa?',
                'answer' => 'Hapana. Vipengele vya hati, mtindo na fomu huondolewa, kwa sababu Markdown haina kitu sawa nazo.',
            ],
            [
                'question' => 'Je, naweza kurudisha Markdown kuwa HTML?',
                'answer' => 'Ndiyo. Tumia kigeuzi cha Markdown kuwa HTML, ambacho pia kinaonyesha onyesho la moja kwa moja.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Kigeuzi cha Muhuri wa Wakati wa Unix',
        'title' => 'Kigeuzi cha Muhuri wa Wakati wa Unix kuwa Tarehe',
        'description' => 'Geuza mihuri ya wakati ya Unix kuwa tarehe na tarehe kuwa mihuri ya wakati, kwa UTC na eneo lako la saa.',
        'faq' => [
            [
                'question' => 'Sekunde au milisekunde?',
                'answer' => 'Zote mbili. Nambari zenye tarakimu 12 au zaidi husomwa kama milisekunde.',
            ],
            [
                'question' => 'Ni miundo gani ya tarehe ninaweza kuingiza?',
                'answer' => 'ISO 8601 kama 2026-01-31T09:00:00Z, na miundo mingi ya kawaida ya tarehe.',
            ],
        ],
        'labels' => [
            'invalid' => 'Weka muhuri wa wakati wa Unix au tarehe.',
            'unix_seconds' => 'Sekunde za Unix',
            'unix_milliseconds' => 'Milisekunde za Unix',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Eneo la karibu (:zone)',
            'relative' => 'Jamaa',
        ],
    ],

    'color-converter' => [
        'name' => 'Kigeuzi cha Rangi',
        'title' => 'Kigeuzi cha Rangi: HEX, RGB, HSL & OKLCH',
        'description' => 'Geuza rangi kati ya HEX, RGB, HSL na OKLCH, pamoja na uwazi.',
        'faq' => [
            [
                'question' => 'Ni miundo gani ya ingizo inayofanya kazi?',
                'answer' => 'HEX (#rgb, #rrggbb, pamoja na alpha), rgb(), hsl() na oklch() katika sintaksia ya kisasa au ya koma.',
            ],
            [
                'question' => 'OKLCH ni nini?',
                'answer' => 'Ni nafasi ya rangi ambapo mabadiliko sawa yanaonekana tofauti kwa usawa kwa jicho. Inaungwa mkono na vivinjari vyote vya kisasa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Rangi isiyotambulika. Tumia HEX, rgb(), hsl() au oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Kigeuzi cha Herufi',
        'title' => 'Kigeuzi cha Herufi: camelCase, snake_case, kebab-case',
        'description' => 'Geuza maandishi kuwa camelCase, PascalCase, snake_case, kebab-case, Title Case na mengineyo.',
        'faq' => [
            [
                'question' => 'Je, ninaweza kugeuza mistari mingi kwa wakati mmoja?',
                'answer' => 'Ndiyo. Kila mstari unageuzwa kivyake.',
            ],
            [
                'question' => 'Je, vifupisho vinashughulikiwa?',
                'answer' => 'Ndiyo. "getUserByID" na "HTTPResponse" hugawanywa kuwa maneno sahihi.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Simba na Fungua Base64',
        'title' => 'Kisimbaji na Kifungua Base64 Mtandaoni',
        'description' => 'Simba maandishi kuwa Base64 au fungua Base64 kuwa maandishi, pamoja na usaidizi kamili wa UTF-8.',
        'faq' => [
            [
                'question' => 'Base64 salama kwa URL ni nini?',
                'answer' => 'Hutumia - na _ badala ya + na /, na huondoa padding ya =, hivyo inafaa kutumika kwenye URL.',
            ],
            [
                'question' => 'Je, inaunga mkono emoji na herufi zenye lafudhi?',
                'answer' => 'Ndiyo. Maandishi husimbwa kwanza kuwa UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 si sahihi, au matokeo si maandishi ya UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Simba na Fungua URL',
        'title' => 'Kisimbaji na Kifungua URL Mtandaoni',
        'description' => 'Simba au fungua URL na thamani za kamba ya hoja kwa asilimia.',
        'faq' => [
            [
                'question' => 'Kipengele cha URL au URL kamili?',
                'answer' => 'Kipengele cha URL pia husimba herufi kama / ? & =. URL kamili huziacha ili URL iendelee kufanya kazi.',
            ],
            [
                'question' => 'Je, + hufasiriwa kuwa nafasi?',
                'answer' => 'Ndiyo, wakati wa kufungua kipengele cha URL, kama ilivyo kwenye data ya fomu ya HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Usimbaji wa asilimia si sahihi kwenye mstari :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Kifungua JWT',
        'title' => 'Kifungua JWT: Soma Madai ya JSON Web Token',
        'description' => 'Fungua JSON Web Token ili usome kichwa, mzigo na tarehe ya kuisha kwake.',
        'faq' => [
            [
                'question' => 'Je, ni salama kubandika token hapa?',
                'answer' => 'Tokeni inasimbuliwa kwenye kivinjari chako pekee. Hata hivyo, epuka kushiriki tokeni halisi za uzalishaji.',
            ],
            [
                'question' => 'Je, inathibitisha sahihi (signature)?',
                'answer' => 'Hapana. Kuthibitisha kunahitaji siri au ufunguo wa umma, ambao haupaswi kamwe kutoka kwenye seva yako.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT ina sehemu tatu zilizotenganishwa kwa nukta.',
            'invalid_part' => 'Imeshindwa kusimbua :part.',
            'header' => 'Kichwa',
            'payload' => 'Mzigo (Payload)',
            'claims' => 'Muda wa madai',
            'issued_at' => 'Imetolewa mnamo',
            'not_before' => 'Si halali kabla ya',
            'expires_at' => 'Inaisha mnamo',
            'expired' => 'imeisha muda',
            'not_expired' => 'bado ni halali',
            'signature_note' => 'Sahihi haijathibitishwa: kuthibitisha kunahitaji siri au ufunguo wa umma.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Kizalishaji cha UUID & ULID',
        'title' => 'Kizalishaji cha UUID v4, UUID v7 & ULID',
        'description' => 'Zalisha thamani nasibu za UUID v4, UUID v7 zilizopangwa kwa muda, na ULID kwa wingi.',
        'faq' => [
            [
                'question' => 'Ni toleo gani nitumie?',
                'answer' => 'UUID v7 na ULID hupangwa kwa muda wa kuundwa, jambo linalofaa kwa funguo za hifadhidata. UUID v4 ni nasibu kabisa.',
            ],
            [
                'question' => 'Je, ni nasibu vya kutosha?',
                'answer' => 'Ndiyo. Hutumia kizalishaji nasibu salama kwa usimbaji cha kivinjari chako.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Kizalishaji cha Hash',
        'title' => 'Kizalishaji cha MD5, SHA-1, SHA-256 & SHA-512 Hash',
        'description' => 'Zalisha hashi za MD5, SHA-1, SHA-256, SHA-384 na SHA-512 za maandishi yoyote.',
        'faq' => [
            [
                'question' => 'Je, naweza kuhash manenosiri kwa hiki?',
                'answer' => 'Usihifadhi manenosiri kama hashi tupu. Badala yake, tumia bcrypt au Argon2 kwenye seva yako.',
            ],
            [
                'question' => 'Je, MD5 bado ni salama?',
                'answer' => 'Kwa hundi (checksum) pekee. MD5 na SHA-1 zimevunjwa kwa matumizi ya usalama.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hashi za SHA zinahitaji muunganisho salama (HTTPS). Fungua ukurasa huu kupitia HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Kihesabu cha Maneno & Herufi',
        'title' => 'Kihesabu cha Maneno & Herufi Mtandaoni',
        'description' => 'Hesabu maneno, herufi, sentensi, aya na muda wa kusoma kwa lugha yoyote.',
        'faq' => [
            [
                'question' => 'Je, inahesabu maneno ya Kijapani au Kichina?',
                'answer' => 'Ndiyo. Maneno hutambuliwa kwa kigawanyaji cha maandishi kinachozingatia lugha cha kivinjari chako.',
            ],
            [
                'question' => 'Muda wa kusoma unahesabiwaje?',
                'answer' => 'Kwa maneno 200 kwa dakika, yakizungushwa kwenda juu.',
            ],
        ],
        'labels' => [
            'words' => 'Maneno',
            'characters' => 'Herufi',
            'characters_no_spaces' => 'Herufi bila nafasi',
            'sentences' => 'Sentensi',
            'paragraphs' => 'Aya',
            'lines' => 'Mistari',
            'reading_time' => 'Muda wa kusoma',
            'minutes' => 'dakika :count',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Kitazamaji cha XML',
        'title' => 'Kitazamaji cha XML Mtandaoni - Chunguza XML kama Mti',
        'description' => 'Tazama XML kama mti unaoweza kukunjwa wenye sifa, utafutaji na njia za nodi. Pia hupanga na kuthibitisha.',
        'faq' => [
            [
                'question' => 'Je, XML yangu inatumwa kwenye seva?',
                'answer' => 'Hapana. XML huchanganuliwa na kuchorwa kama mti katika kivinjari chako.',
            ],
            [
                'question' => 'Sifa zinaonyeshwa vipi?',
                'answer' => 'Sifa huonekana kama funguo zinazoanza na @, kama vile @id. Maandishi yaliyochanganywa na vipengele vya watoto huonekana kama #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML si sahihi',
        ],
    ],

    'html-viewer' => [
        'name' => 'Kitazamaji cha HTML',
        'title' => 'Kitazamaji cha HTML Mtandaoni - Hakiki na Panga HTML',
        'description' => 'Bandika HTML ili kuona jinsi inavyoonyeshwa na kupata mpangilio nadhifu. Scripts zimezuiwa, kwa hiyo hakiki ni salama.',
        'faq' => [
            [
                'question' => 'Je, JavaScript katika HTML yangu inaendeshwa?',
                'answer' => 'Hapana. Hakiki ni fremu iliyotengwa yenye scripts zimezimwa, hivyo msimbo uliobandikwa hauwezi kuendeshwa wala kufikia ukurasa huu.',
            ],
            [
                'question' => 'Je, HTML yangu inapakiwa?',
                'answer' => 'Hapana. Upangaji na hakiki zote hufanyika kwenye kivinjari chako.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Kikagua CSS',
        'title' => 'Kikagua CSS Mtandaoni - Angalia CSS kwa Hitilafu',
        'description' => 'Tafuta sifa zisizojulikana, thamani batili, vichagua vibaya na mabano yasiyofungwa, pamoja na namba za mistari.',
        'faq' => [
            [
                'question' => 'Kikagua kinaamuaje kipi ni sahihi?',
                'answer' => 'Kinauliza injini ya CSS ya kivinjari chako. Sifa au thamani ambayo kivinjari chako hakiungi mkono huripotiwa, kwa hiyo matokeo yanafuata vivinjari vya kisasa.',
            ],
            [
                'question' => 'Kwa nini sifa yenye kiambishi cha mtengenezaji inaalamishwa?',
                'answer' => 'Viambishi kama -moz- hufanya kazi katika kivinjari kimoja tu. Ikiwa kivinjari chako cha sasa hakikijui, kinaorodheshwa ili uweze kuangalia kama bado kinahitajika.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiwezi kukagua CSS.',
            'missing_colon' => 'Ilitarajiwa "property: value" lakini ":text" imepatikana',
            'empty_value' => '":property" haina thamani',
            'unknown_property' => 'Sifa isiyojulikana ":property"',
            'unknown_vendor_property' => 'Sifa yenye kiambishi cha mtengenezaji ":property" haiungwi mkono na kivinjari hiki',
            'invalid_value' => 'Thamani batili ya ":property": :value',
            'unknown_at_rule' => 'Kanuni ya at-rule isiyojulikana :name',
            'missing_selector' => 'Kanuni haina kichagua chake',
            'invalid_selector' => 'Kichagua batili ":selector"',
            'unexpected_brace' => '"}" isiyotarajiwa bila block iliyofunguliwa',
            'unexpected_text' => 'Maandishi yasiyotarajiwa ":text"',
            'unclosed_block' => 'Block iliyofunguliwa hapa haifungwi kamwe',
            'valid' => 'Hakuna hitilafu zilizopatikana.',
            'summary' => ':rules kanuni na :declarations sifa zimekaguliwa.',
            'found' => 'Umepata matatizo :count',
            'line' => 'Mstari :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel hadi Jedwali la HTML',
        'title' => 'Kibadilishaji cha Excel hadi Jedwali la HTML Mtandaoni',
        'description' => 'Bandika seli kutoka Excel au Google Sheets, au CSV, upate jedwali safi la HTML lenye onyesho la moja kwa moja.',
        'faq' => [
            [
                'question' => 'Je, naweza kupakia faili la .xlsx?',
                'answer' => 'Moja kwa moja, hapana. Chagua seli kwenye Excel, zinakili kisha uzibandike hapa. Unaweza pia kufungua faili la CSV.',
            ],
            [
                'question' => 'Je, HTML inafanyiwa escape?',
                'answer' => 'Ndiyo. Herufi kama < na & kwenye seli zako zinafanyiwa escape, hivyo jedwali linaonyesha hasa ulichobandika.',
            ],
        ],
        'labels' => [
            'empty' => 'Hakuna safu zilizopatikana',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Kibadilishaji cha Mfumo wa Namba',
        'title' => 'Kibadilishaji cha Hex hadi Decimal, Decimal hadi Hex na Binary',
        'description' => 'Badilisha namba kati ya decimal, hexadecimal, binary na octal. Inashughulikia namba kubwa sana na hasi.',
        'faq' => [
            [
                'question' => 'Inajuaje msingi nilioandika?',
                'answer' => 'Tumia kiambishi: 0x kwa hex, 0b kwa binary, 0o kwa octal. Bila kiambishi, tarakimu pekee maana yake ni decimal na herufi A-F maana yake ni hex. Unaweza pia kuchagua msingi kwenye From.',
            ],
            [
                'question' => 'Je, kuna kikomo cha ukubwa?',
                'answer' => 'Hakuna kikomo cha vitendo. Namba zinashughulikiwa kama integer kubwa, hivyo kila tarakimu inahifadhiwa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si namba halali: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binary',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Kibadilishaji cha REM hadi PX',
        'title' => 'Kibadilishaji cha REM hadi PX na PX hadi REM',
        'description' => 'Badilisha rem kuwa px na px kuwa rem kwa ukubwa wowote wa fonti ya msingi. Inafanya kazi kwa thamani moja na kwa vizuizi vyote vya CSS.',
        'faq' => [
            [
                'question' => 'Ukubwa gani wa fonti ya msingi nitumie?',
                'answer' => 'Vivinjari hutumia 16px kwa chaguo-msingi, hivyo 1rem = 16px. Badilisha ikiwa tovuti yako imeweka ukubwa tofauti wa fonti kwenye kipengele cha html.',
            ],
            [
                'question' => 'Naweza kubandika CSS?',
                'answer' => 'Ndiyo. Kila thamani ya rem (au thamani ya px, unapobadilisha upande mwingine) kwenye maandishi inabadilishwa na sehemu nyingine inabaki vile vile.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Ukubwa wa fonti ya msingi lazima uwe mkubwa kuliko 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Kibadilishaji cha Vivuli vya Rangi',
        'title' => 'Vivuli, Tints na Tones vya Rangi kutoka HEX',
        'description' => 'Tengeneza tints, shades na tones za rangi yoyote ya HEX, RGB au HSL kwa hatua za 10%. Bofya sampuli ili kuinakili.',
        'faq' => [
            [
                'question' => 'Kuna tofauti gani kati ya tints, shades na tones?',
                'answer' => 'Tint huongeza nyeupe, shade huongeza nyeusi na tone huongeza kijivu. Kila safu inaanza na rangi yako na kufikia mchanganyiko safi kwa hatua za 10%.',
            ],
            [
                'question' => 'Ni miundo gani ya rangi naweza kuingiza?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() na oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Si rangi halali. Jaribu #3b82f6, rgb(59 130 246) au hsl(217 91% 60%).',
            'tints' => 'Tints',
            'shades' => 'Shades',
            'tones' => 'Rangi',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Picha kuwa Base64',
        'title' => 'Kigeuzi cha Picha kuwa Base64 Mtandaoni',
        'description' => 'Geuza picha kuwa data URL ya Base64, mandharinyuma ya CSS, lebo ya HTML img au Markdown. Inafanya kazi bila mtandao.',
        'faq' => [
            [
                'question' => 'Je, picha yangu inapakiwa?',
                'answer' => 'Hapana. Faili inasomwa na kivinjari chako na haitoki kwenye kifaa chako kamwe.',
            ],
            [
                'question' => 'Ni lini ninapaswa kuweka picha ndani kama Base64?',
                'answer' => 'Kwa aikoni na picha ndogo, ili kupunguza maombi. Base64 ni kubwa kwa takriban theluthi moja kuliko faili, kwa hivyo endelea kutumia faili za kawaida kwa picha kubwa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Haikuweza kusoma faili hii kama picha',
        ],
    ],

    'background-remover' => [
        'name' => 'Kiondoa Mandharinyuma',
        'title' => 'Ondoa Mandharinyuma ya Picha Mtandaoni, Bila Malipo',
        'description' => 'Ondoa mandharinyuma ya picha ndani ya sekunde chache. Pata PNG isiyo na mandharinyuma au weka kiini cha picha kwenye rangi moja.',
        'faq' => [
            [
                'question' => 'Je, picha yangu inapakiwa?',
                'answer' => 'Kwa mbinu ya AI pekee. Picha zenye mandharinyuma rahisi ya rangi moja, kama nembo na aikoni nyingi, husindikwa ndani ya kivinjari chako na kamwe haziondoki kwenye kifaa chako. Picha za kamera hutumwa kupitia HTTPS hadi kwenye seva yetu kwa ajili ya modeli ya AI na kufutwa ndani ya saa moja. Hazishirikiwi wala kutumiwa kwa jambo lingine lolote.',
            ],
            [
                'question' => 'Otomatiki, AI na Mandharinyuma ya rangi moja hufanya nini?',
                'answer' => 'Mandharinyuma ya rangi moja huondoa rangi moja sawa ya mandharinyuma kwa kingo laini, na hutoa matokeo makali zaidi kwa nembo, aikoni na michoro. AI hupata kiini cha picha. Otomatiki hutumia Mandharinyuma ya rangi moja wakati kingo za picha yako ni za rangi moja, na AI vinginevyo. Ongeza ustahimilivu wa rangi ikiwa sehemu ya mandharinyuma imebaki, na upunguze ikiwa sehemu za kiini zinatoweka.',
            ],
            [
                'question' => 'Ni picha zipi zinafaa zaidi?',
                'answer' => 'Picha zenye kiini kimoja kilicho wazi, kama mtu, bidhaa au mnyama kipenzi, zenye mandharinyuma inayotofautiana nacho. Nywele nyembamba na vitu vinavyoonyesha upande wa pili vinaweza kuhitaji marekebisho kidogo.',
            ],
            [
                'question' => 'Ni miundo na ukubwa gani unaoungwa mkono?',
                'answer' => 'Picha za PNG, JPG na WebP hadi MB 20 na pikseli 6000 × 6000. Matokeo huwa PNG kila wakati, yenye ukubwa uleule wa picha yako.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tumia picha ya PNG, JPG au WebP hadi MB 20 na pikseli 6000 × 6000',
            'rate_limited' => 'Picha nyingi mno kwa muda mfupi. Tafadhali subiri dakika moja kisha ujaribu tena',
            'timeout' => 'Inachukua muda mrefu mno. Tafadhali jaribu tena, au jaribu picha ndogo zaidi',
            'failed' => 'Imeshindwa kuondoa mandharinyuma ya picha hii. Tafadhali jaribu nyingine',
            'network' => 'Imeshindwa kufikia seva. Angalia muunganisho wako kisha ujaribu tena',
            'method_solid' => 'Mandharinyuma ya rangi moja · ndani ya kivinjari chako',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Kibana Picha',
        'title' => 'Punguza Ukubwa wa Picha Mtandaoni - Punguza Ukubwa wa Faili za JPG, PNG na WebP',
        'description' => 'Fanya picha za JPG, PNG na WebP kuwa ndogo ndani ya kivinjari chako. Chagua ubora na uone nafasi unayookoa. Hakuna kinachopakiwa.',
        'faq' => [
            [
                'question' => 'Je, picha yangu inapakiwa?',
                'answer' => 'Hapana. Picha inabanwa ndani ya kivinjari chako na haitoki kamwe kwenye kifaa chako.',
            ],
            [
                'question' => 'Chaguo la Smart hufanya nini?',
                'answer' => 'Huweka picha za JPG kama JPG na kuhifadhi zingine zote, kama picha za skrini za PNG na michoro, kama WebP. WebP ni ndogo zaidi kuliko PNG na huhifadhi uwazi.',
            ],
            [
                'question' => 'Nitumie ubora gani?',
                'answer' => '70–80% ni uwiano mzuri kwa picha za kwenye wavuti: faili inakuwa ndogo zaidi na tofauti ni ngumu kuiona. Tumia kiwango cha chini kwa picha ndogo za kidole gumba, na cha juu kwa picha ambazo watu watazikuza.',
            ],
            [
                'question' => 'Kwa nini picha yangu haijapungua ukubwa?',
                'answer' => 'Tayari imebanwa vizuri. Kubana tena kusipookoa nafasi, unarudishiwa picha asili.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiwezi kufungua picha hii. Jaribu faili ya PNG, JPG, GIF au WebP',
            'size_change' => 'ilikuwa :from (:percent)',
            'already_small' => 'tayari imebanwa vizuri, asili imehifadhiwa',
        ],
    ],

    'image-resizer' => [
        'name' => 'Kibadilisha Ukubwa wa Picha',
        'title' => 'Badilisha Ukubwa wa Picha Mtandaoni - Badilisha Upana na Urefu kwa Pikseli',
        'description' => 'Badilisha ukubwa wa picha ya JPG, PNG au WebP hadi upana na urefu kamili kwa pikseli, huku ukidumisha uwiano wake ukipenda. Inafanya kazi ndani ya kivinjari chako.',
        'faq' => [
            [
                'question' => 'Ninawezaje kudumisha uwiano?',
                'answer' => 'Weka upana pekee au urefu pekee na uache mwingine kuwa 0. Utakokotolewa kwa ajili yako. Ukiweka vyote viwili na kuchagua Dumisha uwiano, picha itatoshea ndani ya ukubwa huo.',
            ],
            [
                'question' => 'Je, naweza kukuza picha?',
                'answer' => 'Ndiyo, hadi pikseli 10,000 kila upande. Kukuza hakuwezi kuongeza maelezo, kwa hiyo picha ndogo itaonekana laini zaidi.',
            ],
            [
                'question' => 'Nitapata umbizo gani?',
                'answer' => 'Lilelile la picha yako: JPG inabaki JPG, PNG inabaki PNG na WebP inabaki WebP. Miundo mingine, kama GIF, huhifadhiwa kama PNG.',
            ],
            [
                'question' => 'Je, picha yangu inapakiwa?',
                'answer' => 'Hapana. Ukubwa unabadilishwa ndani ya kivinjari chako na picha haitoki kamwe kwenye kifaa chako.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiwezi kufungua picha hii. Jaribu faili ya PNG, JPG, GIF au WebP',
            'size_required' => 'Weka upana, urefu au vyote viwili',
            'too_large' => 'Matokeo yanaweza kuwa na pikseli :max tu kila upande',
            'original_size' => 'ilikuwa :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Kibadilishaji cha Picha',
        'title' => 'Kibadilishaji cha Picha - Badilisha PNG, JPG na WebP Mtandaoni',
        'description' => 'Badilisha picha kati ya PNG, JPG na WebP ndani ya kivinjari chako: WebP kuwa PNG, PNG kuwa JPG, JPG kuwa WebP na zaidi. Hakuna kinachopakiwa.',
        'faq' => [
            [
                'question' => 'Ni miundo gani naweza kubadilisha?',
                'answer' => 'Picha yoyote ambayo kivinjari chako kinaweza kufungua, ikiwemo PNG, JPG, GIF, WebP, SVG, BMP na AVIF, kuwa PNG, JPG au WebP.',
            ],
            [
                'question' => 'Nini hutokea kwa uwazi?',
                'answer' => 'PNG na WebP huuhifadhi. JPG haiwezi kuhifadhi uwazi, hivyo maeneo yenye uwazi hujazwa rangi ya mandharinyuma unayochagua.',
            ],
            [
                'question' => 'Ubora hubadilisha nini?',
                'answer' => 'Kiwango ambacho JPG na WebP zinabanwa. Ubora wa chini hutoa faili ndogo zaidi. PNG haipotezi data, hivyo ubora hauihusu.',
            ],
            [
                'question' => 'Je, GIF zenye mwendo zinaungwa mkono?',
                'answer' => 'Fremu ya kwanza pekee ndiyo hubadilishwa.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiwezi kufungua picha hii. Jaribu faili ya PNG, JPG, GIF au WebP',
            'format_unsupported' => 'kivinjari chako hakiwezi kuhifadhi muundo huu, imehifadhiwa kama PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Zungusha na Geuza Picha',
        'title' => 'Zungusha Picha Mtandaoni - Zungusha Digrii 90° na Geuza Picha',
        'description' => 'Zungusha picha digrii 90°, 180° au 270° na uigeuze kwa mlalo au wima ili kuifanya kama kioo. Inafanya kazi kwenye kivinjari chako, hakuna kinachopakiwa.',
        'faq' => [
            [
                'question' => 'Kwa nini picha yangu imelala upande?',
                'answer' => 'Simu huhifadhi mwelekeo zilivyoshikwa kando na picha, na baadhi ya programu huupuuza. Zungusha picha hapa kisha uipakue ili kuirekebisha moja kwa moja.',
            ],
            [
                'question' => 'Ninawezaje kuifanya picha kama kioo?',
                'answer' => 'Washa Geuza kwa mlalo ili kubadilishana kushoto na kulia, kama kwenye kioo. Geuza kwa wima huigeuza juu chini.',
            ],
            [
                'question' => 'Je, kuzungusha kunapunguza ubora?',
                'answer' => 'Picha za PNG huhifadhi kila pikseli. JPG na WebP huhifadhiwa tena kwa ubora wa juu, hivyo tofauti ni vigumu sana kuonekana.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiwezi kufungua picha hii. Jaribu faili ya PNG, JPG, GIF au WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 kuwa Picha',
        'title' => 'Kifafanuzi cha Base64 kuwa Picha Mtandaoni',
        'description' => 'Bandika Base64 au data URL ili kuona picha, kuona ukubwa wake na kuipakua kama faili.',
        'faq' => [
            [
                'question' => 'Je, ninahitaji kiambishi awali cha data:image/...?',
                'answer' => 'Hapana. Base64 tupu pia inafanya kazi. Aina ya picha inatambuliwa kutoka baiti za kwanza za faili.',
            ],
            [
                'question' => 'Ni miundo gani inaungwa mkono?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO na AVIF, mradi kivinjari chako kinaweza kuzionyesha.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hii si Base64 halali',
            'not_image' => 'Base64 hii haina picha ambayo kivinjari chako kinaweza kuonyesha',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binary kuwa Maandishi',
        'title' => 'Kigeuzi cha Binary kuwa Maandishi & ASCII Mtandaoni',
        'description' => 'Geuza misimbo ya ASCII ya binary, hex, octal au decimal kuwa maandishi na kurudi tena. Inaunga mkono UTF-8 na emoji.',
        'faq' => [
            [
                'question' => 'Muundo wa Decimal unafanya nini?',
                'answer' => 'Unasoma na kuandika misimbo ya herufi, kama 72 105 kwa "Hi". Hii ni misimbo ya ASCII kwa maandishi ya Kiingereza na pointi za Unicode kwa kila kitu kingine.',
            ],
            [
                'question' => 'Je, ninahitaji nafasi kati ya baiti?',
                'answer' => 'Hapana. Mfuatano mrefu kama 0100100001101001 hugawanywa kiotomatiki katika baiti za biti 8.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" si halali kwa muundo huu',
            'byte_range' => '":token" ni kubwa kuliko baiti moja (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Simba & Fumbua Maandishi',
        'title' => 'Simba na Fumbua Maandishi Mtandaoni kwa AES-256',
        'description' => 'Simba maandishi kwa nenosiri kwa kutumia AES-256-GCM, kisha yafumbue kwa nenosiri hilo hilo.',
        'faq' => [
            [
                'question' => 'Usimbaji fiche una nguvu kiasi gani?',
                'answer' => 'Unatumia AES-256-GCM. Ufunguo unatengenezwa kutoka nenosiri lako kwa PBKDF2-SHA-256 yenye raundi 250,000 na chumvi ya nasibu, kwa hivyo nenosiri refu ndilo muhimu zaidi.',
            ],
            [
                'question' => 'Kwa nini matokeo ni tofauti kila wakati?',
                'answer' => 'Chumvi mpya ya nasibu na IV hutumika kila wakati, kwa hivyo maandishi yale yale hayasimbwi kuwa matokeo yale yale kamwe. Matokeo yoyote yanafumbuliwa.',
            ],
            [
                'question' => 'Je, ninaweza kufumbua maandishi yaliyotengenezwa na zana nyingine?',
                'answer' => 'Maandishi yaliyotengenezwa na zana hii pekee. Zana nyingine hutumia miundo tofauti.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Kivinjari chako hakiungi mkono usimbaji fiche hapa. Tumia ukurasa salama (https).',
            'password_required' => 'Weka nenosiri',
            'invalid' => 'Hiki si maandishi yaliyosimbwa na zana hii',
            'wrong_password' => 'Nenosiri si sahihi, au maandishi yamebadilishwa',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Jenereta ya Emoji Nasibu',
        'title' => 'Jenereta ya Emoji Nasibu - Chagua Emoji Nasibu',
        'description' => 'Pata emoji nasibu kutoka kategoria zote au kutoka kwa uso za hisia, wanyama, chakula, bendera na zaidi tu.',
        'faq' => [
            [
                'question' => 'Je, uchaguzi huu ni wa nasibu kweli?',
                'answer' => 'Ndiyo. Zinatumia jenereta salama ya nambari nasibu ya kivinjari chako.',
            ],
            [
                'question' => 'Kwa nini emoji zingine zinaonekana tofauti?',
                'answer' => 'Kila mfumo huchora emoji kwa fonti yake, kwa hiyo zinaonekana tofauti kidogo kwenye Apple, Android na Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Kijenzi cha Msimbo wa 2FA',
        'title' => 'Kijenzi cha Msimbo wa 2FA - Pata Misimbo ya 2FA kutoka kwa Ufunguo wa Siri (TOTP)',
        'description' => 'Bandika ufunguo wa siri wa 2FA au kiungo cha otpauth:// kisha upate msimbo wa sasa wa tarakimu 6 wa uthibitishaji wa hatua mbili. Misimbo hutengenezwa kwenye kivinjari chako na husasishwa kiotomatiki.',
        'faq' => [
            [
                'question' => 'Je, siri yangu ya 2FA hutumwa mahali popote?',
                'answer' => 'Hapana. Misimbo hukokotolewa kwenye kivinjari chako kwa kutumia Web Crypto API. Siri yako haitumwi kamwe kwenye seva zetu wala kuhifadhiwa.',
            ],
            [
                'question' => 'Ninaweza kupata wapi ufunguo wangu wa siri wa 2FA?',
                'answer' => 'Unapowasha uthibitishaji wa hatua mbili, tovuti nyingi huonyesha msimbo wa QR pamoja na kiungo cha "huwezi kuuskani?" kinachoonyesha ufunguo, yaani mfuatano wa herufi A–Z na tarakimu 2–7.',
            ],
            [
                'question' => 'Kwa nini msimbo wangu unakataliwa?',
                'answer' => 'Misimbo hutegemea muda, kwa hiyo hakikisha saa ya kifaa chako ni sahihi. Pia kagua tarakimu, kipindi na algoriti ikiwa tovuti inatumia mipangilio isiyo ya kawaida.',
            ],
            [
                'question' => 'Je, naweza kuitumia kwa akaunti kadhaa?',
                'answer' => 'Ndiyo. Weka kila siri au kiungo cha otpauth:// kwenye mstari wake ili uone misimbo yote kwa wakati mmoja.',
            ],
            [
                'question' => 'Je, nitumie hii badala ya programu ya uthibitishaji?',
                'answer' => 'Itumie kujaribu siri, kusanidi akaunti au kupata msimbo wakati simu yako haipo karibu. Kwa kuingia kila siku, hifadhi siri zako kwenye programu ya uthibitishaji au kidhibiti cha nenosiri.',
            ],
        ],
        'labels' => [
            'empty' => 'Bandika ufunguo wa siri wa 2FA au kiungo cha otpauth:// upande wa kushoto ili kuona msimbo wake.',
            'next' => 'Ifuatayo:',
            'refreshes' => 'Msimbo mpya baada ya sekunde :seconds',
            'invalid_secret' => 'Siri ya 2FA si halali: :value. Tumia herufi A–Z na tarakimu 2–7.',
            'invalid_uri' => 'Kiungo hiki cha otpauth:// hakikuweza kusomwa.',
            'hotp_unsupported' => 'Misimbo inayotegemea muda pekee (otpauth://totp) ndiyo inayotumika.',
            'needs_https' => 'Kivinjari chako kinaruhusu zana hii kwenye ukurasa salama (https) pekee.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Kitengeneza Msimbo wa QR',
        'title' => 'Kitengeneza Msimbo wa QR Bila Malipo - Tengeneza Misimbo ya QR kama SVG au PNG',
        'description' => 'Geuza kiungo, maandishi, taarifa za kuingia kwenye Wi-Fi au kadi ya mawasiliano kuwa msimbo wa QR. Chagua rangi, ukubwa na kiwango cha usahihishaji wa makosa, kisha upakue kama SVG au PNG. Bila kujisajili, bila alama ya maji.',
        'faq' => [
            [
                'question' => 'Je, misimbo hii ya QR huisha muda wake?',
                'answer' => 'Hapana. Maandishi huhifadhiwa ndani ya msimbo wa QR wenyewe, si kwenye seva, kwa hivyo hufanya kazi mradi maudhui yake yawe halali. Hakuna uelekezaji wa kufuatilia unaoweza kuzimwa.',
            ],
            [
                'question' => 'Nipakue SVG au PNG?',
                'answer' => 'SVG ni picha ya vekta inayobaki safi kwa ukubwa wowote, kwa hivyo inafaa zaidi kwa uchapishaji na zana za usanifu. PNG ni picha ya pikseli inayofanya kazi kila mahali, kama kwenye hati, mazungumzo na tovuti.',
            ],
            [
                'question' => 'Nichague kiwango gani cha usahihishaji wa makosa?',
                'answer' => 'Wastani unafaa kwa matumizi mengi. Chagua Juu ikiwa msimbo utachapishwa mdogo, unaweza kuchafuka au utawekewa nembo juu yake. Chini hutengeneza msimbo mdogo zaidi kwa maandishi marefu yanayoonyeshwa kwenye skrini.',
            ],
            [
                'question' => 'Maandishi kiasi gani yanaweza kutoshea kwenye msimbo wa QR?',
                'answer' => 'Hadi baiti 2,953 za maandishi kwa kiwango cha Chini, au tarakimu 7,089. Kadiri unavyoweka vitu vingi, ndivyo msimbo unavyozidi kuwa mnene na kuwa mgumu kuskani, kwa hivyo weka viungo vifupi.',
            ],
            [
                'question' => 'Je, naweza kubadilisha rangi?',
                'answer' => 'Ndiyo. Weka rangi zozote za HEX, lakini hakikisha msimbo ni mweusi juu ya mandharinyuma nyepesi kwa utofautishaji mkubwa. Visomaji vingi haviwezi kusoma misimbo myepesi kwenye mandharinyuma nyeusi.',
            ],
            [
                'question' => 'Je, maandishi yangu hutumwa mahali popote?',
                'answer' => 'Hapana. Msimbo wa QR hutengenezwa kwenye kivinjari chako, kwa hivyo maandishi, ikiwemo nenosiri za Wi-Fi, hayafikii seva zetu kamwe.',
            ],
            [
                'question' => 'Je, naweza kuongeza nembo yangu?',
                'answer' => 'Ndiyo. Bofya Fungua faili karibu na Nembo kisha uchague picha. Itawekwa katikati ya msimbo, na msimbo hubadilika kuwa Usahihishaji wa makosa wa Juu ili uendelee kuskaniwa. Weka ukubwa wa nembo usizidi 30%, kisha jaribu msimbo kwa simu yako.',
            ],
        ],
        'labels' => [
            'details' => 'Toleo :version · moduli :modules × :modules',
            'too_long' => 'Maandishi haya ni marefu mno kwa msimbo wa QR. Kwa kiwango hiki cha usahihishaji wa makosa kikomo ni baiti :limit. Fupisha maandishi au chagua kiwango cha chini.',
            'invalid_color' => '":value" si rangi halali. Tumia msimbo wa HEX kama #000000.',
            'logo_level' => 'Usahihishaji wa makosa wa juu (nembo)',
            'invalid_logo' => 'Nembo lazima iwe faili ya picha, kama vile PNG, JPG au SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Kitengeneza QR cha Benki ya Vietnam',
        'title' => 'Kitengeneza QR cha Benki ya Vietnam - Tengeneza Msimbo wa QR wa Uhamisho wa Benki (Tuli au Badilika)',
        'description' => 'Tengeneza msimbo wa QR wa uhamisho wa benki unaoweza kuskaniwa na kila programu ya benki ya Vietnam. Chagua benki, weka nambari ya akaunti, kisha ongeza kiasi na maelezo ya uhamisho ili kupata msimbo wa QR badilika.',
        'faq' => [
            [
                'question' => 'Kuna tofauti gani kati ya msimbo wa QR tuli na badilika?',
                'answer' => 'Msimbo wa QR tuli una benki na nambari ya akaunti yako pekee, kwa hiyo mlipaji huandika kiasi mwenyewe. Uchapishe mara moja na uutumie kwa kila malipo. Msimbo wa QR badilika pia una kiasi, kwa hiyo mlipaji huthibitisha uhamisho tu. Tengeneza mpya kwa kila oda au ankara.',
            ],
            [
                'question' => 'Ni programu zipi zinaweza kuuskani?',
                'answer' => 'Kila programu ya benki nchini Vietnam inayounga mkono uhamisho wa NAPAS 247, ikiwemo Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB na VPBank, pamoja na pochi kama MoMo na ZaloPay.',
            ],
            [
                'question' => 'Je, msimbo wa QR badilika huisha muda wake?',
                'answer' => 'Hapana. "Badilika" hapa inamaanisha msimbo una kiasi, si kwamba umehifadhiwa mtandaoni. Maelezo yote yako ndani ya msimbo wenyewe, hivyo unafanya kazi kwa muda wote akaunti ikiwa wazi.',
            ],
            [
                'question' => 'Kwa nini vilemba (accents) vimeondolewa kwenye maelezo yangu ya uhamisho?',
                'answer' => 'Benki hukubali herufi zisizo na vilemba, tarakimu na nafasi pekee kwenye maelezo ya uhamisho, kwa hiyo "Thanh toán" huwa "Thanh toan". Maelezo yanaweza kuwa hadi herufi 50.',
            ],
            [
                'question' => 'Je, ninahitaji kuweka jina la mwenye akaunti?',
                'answer' => 'Hapana. Programu ya benki ya mlipaji hutafuta jina kutoka kwa benki na nambari ya akaunti kisha kulionyesha kabla uhamisho haujathibitishwa, ili mlipaji alihakiki.',
            ],
            [
                'question' => 'Je, taarifa zangu za benki hutumwa mahali popote?',
                'answer' => 'Hapana. Msimbo wa QR hutengenezwa kwenye kivinjari chako, kwa hiyo nambari ya akaunti, kiasi na maelezo havifikii seva zetu kamwe.',
            ],
            [
                'question' => 'Kitambulisho cha muamala kinatumika kwa nini?',
                'answer' => 'Kitumie kwa nambari ya oda, ankara au uhifadhi, ili uweze kulinganisha kila malipo. Huhifadhiwa kwenye sehemu ya rejea ya msimbo wa QR na pia huongezwa mwanzoni mwa maelezo ya uhamisho, kwa sababu benki nyingi huonyesha maelezo tu kwenye taarifa ya akaunti. Tumia herufi na tarakimu pekee, hadi 25.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Nambari ya akaunti yako kwenye programu ya benki, bila nafasi. Si nambari ya kadi yako.',
            'hint_type_static' => 'Ina akaunti yako pekee. Mlipaji huandika kiasi, kwa hiyo unaweza kuuchapisha mara moja na kuutumia tena.',
            'hint_type_dynamic' => 'Ina kiasi, kwa hiyo mlipaji huthibitisha tu. Tengeneza msimbo mpya kwa kila malipo.',
            'hint_transaction_id' => 'Nambari ya oda au ankara, ili kulinganisha malipo. Huongezwa mwanzoni mwa maelezo ya uhamisho.',
            'hint_note' => 'Huonyeshwa kwenye uhamisho. Vilemba huondolewa kiotomatiki.',
            'placeholder_account' => 'mfano: 0123456789',
            'placeholder_amount' => 'mfano: 250000',
            'placeholder_transaction_id' => 'mfano: DH1024',
            'placeholder_note' => 'mfano: Malipo ya oda',
            'any_amount' => 'Kiasi kinawekwa na mlipaji',
            'invalid_account' => 'Weka nambari sahihi ya akaunti: hadi herufi au tarakimu 19.',
            'invalid_bank' => 'Chagua benki kutoka kwenye orodha.',
            'invalid_amount' => 'Weka kiasi kwa msimbo wa QR badilika, au chagua Tuli ili mlipajiakiweke.',
            'note_too_long' => 'Kitambulisho cha muamala na maelezo ya uhamisho kwa pamoja haviwezi kuzidi herufi :max.',
            'invalid_transaction_id' => 'Kitambulisho cha muamala kinaweza kuwa na herufi na tarakimu pekee, hadi herufi :max.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Nambari kuwa Maneno',
        'title' => 'Kigeuzi cha Nambari kuwa Maneno Mtandaoni',
        'description' => 'Andika nambari kwa maneno kwa Kiingereza, Kihispania, Kivietinamu au Kijapani, pamoja na desimali.',
        'faq' => [
            [
                'question' => 'Nambari kubwa kiasi gani inaweza kuandikwa?',
                'answer' => 'Hadi tarakimu 30, na idadi yoyote ya desimali.',
            ],
            [
                'question' => 'Desimali husomwaje?',
                'answer' => 'Tarakimu moja moja baada ya nukta ya desimali, kwa mfano "tatu nukta moja nne" kwa 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si nambari: :value',
            'too_large' => 'Nambari zinaweza kuwa na tarakimu zisizozidi :digits',
        ],
    ],

    'toml-validator' => [
        'name' => 'Kithibitishaji cha TOML',
        'title' => 'Kithibitishaji cha TOML Mtandaoni - Kagua Sintaksia ya TOML',
        'description' => 'Kagua faili za TOML kama Cargo.toml au pyproject.toml kwa makosa ya sintaksia, ukionyesha mstari na safu kamili.',
        'faq' => [
            [
                'question' => 'Ni toleo gani la TOML linalotumika?',
                'answer' => 'TOML 1.0, toleo la sasa linalotumiwa na Cargo, Poetry, uv na zana nyingi nyingine.',
            ],
            [
                'question' => 'Je, faili langu linapakiwa?',
                'answer' => 'Hapana. Faili inachanganuliwa kwenye kivinjari chako.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML si sahihi',
            'location' => 'mstari :line, safu :column',
            'valid' => 'TOML ni sahihi.',
            'summary' => ':tables jedwali na :keys funguo.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Kithibitishaji cha JavaScript',
        'title' => 'Kithibitishaji cha JavaScript Mtandaoni - Kagua Sintaksia ya JS',
        'description' => 'Tafuta makosa ya sintaksia ya JavaScript kwa mstari na safu kamili. Msimbo wako unachanganuliwa tu, haukimbizwi kamwe.',
        'faq' => [
            [
                'question' => 'Je, msimbo wangu unaendeshwa?',
                'answer' => 'Hapana. Unachanganuliwa tu kwa kichanganuzi cha acorn, kwa hiyo hakuna kinachotekelezwa.',
            ],
            [
                'question' => 'Je, inakagua hitilafu au mtindo?',
                'answer' => 'Hapana. Inakagua sintaksia tu: mabano, koma, maneno muhimu na mengineyo. Zana kama ESLint hupata hitilafu na masuala ya mtindo.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript si sahihi',
            'location' => 'mstari :line, safu :column',
            'valid' => 'Hakuna makosa ya sintaksia yaliyopatikana.',
            'summary' => 'Imechanganuliwa kama :type yenye taarifa :statements za kiwango cha juu.',
            'module' => 'moduli',
            'script' => 'hati',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Kiboresha Lua',
        'title' => 'Kiboresha na Kipangaji cha Lua Mtandaoni',
        'description' => 'Panga msimbo wa Lua kwa mpangilio thabiti wa kuingiza mistari na nafasi. Unatumia StyLua, kipangaji maarufu cha Lua.',
        'faq' => [
            [
                'question' => 'Ni toleo gani za Lua zinazotumika?',
                'answer' => 'Lua 5.1 hadi 5.4 na Luau (Roblox).',
            ],
            [
                'question' => 'Je, msimbo wangu unapakiwa?',
                'answer' => 'Hapana. StyLua hufanya kazi kwenye kivinjari chako kama WebAssembly, kwa hiyo msimbo unabaki kwenye kifaa chako.',
            ],
        ],
        'labels' => [
            'invalid' => 'Imeshindwa kupanga Lua',
            'location' => 'mstari :line, safu :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Kigeuzi cha JSON hadi JSONL',
        'title' => 'Kigeuzi cha JSON hadi JSONL (JSON Lines) Mtandaoni',
        'description' => 'Geuza safu ya JSON kuwa JSON Lines, kitu kimoja kwa kila mstari, au geuza JSONL kurudi kuwa safu ya JSON.',
        'faq' => [
            [
                'question' => 'JSONL ni nini?',
                'answer' => 'JSON Lines ni muundo wa maandishi wenye thamani moja ya JSON kwa kila mstari. Hutumiwa kwa kumbukumbu za matukio, mauzo ya data na seti za data za ujifunzaji wa mashine kwa sababu inaweza kusomwa mstari kwa mstari.',
            ],
            [
                'question' => 'Je, JSON yangu isipokuwa safu?',
                'answer' => 'Kitu kimoja kinakuwa mstari mmoja.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON si sahihi',
            'location' => 'mstari :line, safu :column',
            'invalid_line' => 'JSON si sahihi kwenye mstari :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Kigeuzi cha TOML hadi JSON',
        'title' => 'Kigeuzi cha TOML hadi JSON Mtandaoni',
        'description' => 'Geuza faili za usanidi za TOML kuwa JSON. Jedwali, safu za jedwali na tarehe vyote vinatumika.',
        'faq' => [
            [
                'question' => 'Tarehe za TOML zinageuzwaje?',
                'answer' => 'Tarehe na nyakati hugeuzwa kuwa mifuatano ya ISO 8601, kwa sababu JSON haina aina ya tarehe.',
            ],
            [
                'question' => 'Je, faili yangu inapakiwa?',
                'answer' => 'Hapana. Ugeuzaji unafanyika kwenye kivinjari chako.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML si sahihi',
            'location' => 'mstari :line, safu :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Kigeuzi cha JSON hadi TOML',
        'title' => 'Kigeuzi cha JSON hadi TOML Mtandaoni',
        'description' => 'Geuza JSON kuwa TOML kwa faili za usanidi. Vitu vilivyoingizwa ndani vinakuwa jedwali.',
        'faq' => [
            [
                'question' => 'Thamani za null zinaathiriwaje?',
                'answer' => 'TOML haina null, kwa hiyo funguo zenye thamani za null zinaachwa nje.',
            ],
            [
                'question' => 'Kwa nini JSON lazima iwe kitu?',
                'answer' => 'Hati ya TOML daima ni jedwali la funguo, kwa hiyo ngazi ya juu ya JSON lazima iwe kitu, si safu wala thamani moja.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON si sahihi',
            'location' => 'mstari :line, safu :column',
            'needs_object' => 'Ngazi ya juu lazima iwe kitu cha JSON, kwa mfano {"name": "app"}.',
            'cannot_convert' => 'Haiwezi kugeuzwa kuwa TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Kigeuzi cha HTML hadi JSX',
        'title' => 'Kigeuzi cha HTML kuwa JSX kwa React',
        'description' => 'Geuza HTML kuwa JSX kwa React: className, htmlFor, vitu vya style, sifa za camelCase na lebo zinazojifunga.',
        'faq' => [
            [
                'question' => 'Inabadilisha nini?',
                'answer' => 'class inakuwa className, for inakuwa htmlFor, style za ndani zinakuwa vitu, sifa kama tabindex zinakuwa camelCase, lebo tupu zinajifunga na maoni yanakuwa maoni ya JSX.',
            ],
            [
                'question' => 'Je, HTML inaendeshwa?',
                'answer' => 'Hapana. Inachambuliwa katika kiolezo tulivu, kwa hiyo hati na vidhibiti vya matukio havitekelezwi kamwe.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Kitengeneza Jedwali la Markdown',
        'title' => 'Kitengeneza Jedwali la Markdown kutoka Excel au CSV',
        'description' => 'Bandika seli kutoka Excel, Google Sheets au CSV upate jedwali la Markdown lililopangwa vizuri.',
        'faq' => [
            [
                'question' => 'Jedwali linafanya kazi wapi?',
                'answer' => 'Kwenye GitHub, GitLab, Notion, Obsidian na popote panapounga mkono majedwali ya Markdown ya mtindo wa GitHub.',
            ],
            [
                'question' => 'Vipi kuhusu herufi | kwenye seli zangu?',
                'answer' => 'Inatolewa kama \\| ili isivunje jedwali.',
            ],
        ],
        'labels' => [
            'empty' => 'Hakuna safu zilizopatikana',
            'column' => 'Safu :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Kitengeneza Jedwali la LaTeX',
        'title' => 'Kitengeneza Jedwali la LaTeX kutoka Excel au CSV',
        'description' => 'Bandika seli kutoka lahajedwali au CSV upate tabular ya LaTeX, herufi maalum zikiwa zimetolewa.',
        'faq' => [
            [
                'question' => 'Herufi maalum zinashughulikiwa?',
                'answer' => 'Ndiyo. Herufi kama &, %, $, # na _ zinatolewa ili jedwali likusanywe bila hitilafu.',
            ],
            [
                'question' => 'Naweza kuondoa mipaka?',
                'answer' => 'Ndiyo. Zima Borders upate jedwali safi lenye mstari mmoja chini ya kichwa.',
            ],
        ],
        'labels' => [
            'empty' => 'Hakuna safu zilizopatikana',
            'caption' => 'Maelezo ya jedwali',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Kigeuzi cha Inchi kuwa Pikseli',
        'title' => 'Kigeuzi cha Inchi kuwa Pikseli (na Pikseli kuwa Inchi)',
        'description' => 'Geuza inchi kuwa pikseli na kurudi, kwa DPI yoyote, kwa skrini, uchapishaji na ukubwa wa picha.',
        'faq' => [
            [
                'question' => 'DPI gani nitumie?',
                'answer' => '96 kwa CSS na skrini nyingi, 72 kwa Mac za zamani na baadhi ya zana za usanifu, na 300 kwa uchapishaji.',
            ],
            [
                'question' => 'Naweza kubadilisha thamani nyingi?',
                'answer' => 'Ndiyo. Weka thamani moja kwa kila mstari.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI lazima iwe kubwa kuliko 0',
            'invalid' => 'Si nambari: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Kigeuzi cha Nambari za Kirumi',
        'title' => 'Kigeuzi cha Nambari za Kirumi na Tarehe kwa Tattoo',
        'description' => 'Geuza nambari kuwa nambari za Kirumi na kurudi, na geuza tarehe kuwa nambari za Kirumi kwa tattoo na michoro ya kuchonga.',
        'faq' => [
            [
                'question' => 'Naandikaje tarehe kwa nambari za Kirumi?',
                'answer' => 'Iandike kwa nukta, mistari ya kuteleza au mistari ya kati, kama 12.25.2020. Kila sehemu inabadilishwa na vitenganishi vinabaki: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Nambari kubwa zaidi ni ipi?',
                'answer' => '3999 (MMMCMXCIX), nambari kubwa zaidi katika nambari za Kirumi za kawaida.',
            ],
        ],
        'labels' => [
            'range' => ':value iko nje ya kiwango. Nambari za Kirumi ni kuanzia 1 hadi 3999.',
            'invalid' => 'Si nambari wala nambari ya Kirumi: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Kikokotoo cha Kasi ya Uchezaji',
        'title' => 'Kikokotoo cha Kasi ya Uchezaji kwa Video na Podikasti',
        'description' => 'Jua video, kozi au podikasti itachukua muda gani kwa 1.25×, 1.5×, 2× au kasi nyingine yoyote.',
        'faq' => [
            [
                'question' => 'Ninaweza kuweka muundo gani wa muda?',
                'answer' => '1:23:45, 23:45, idadi ya sekunde, au 1h 20m 30s.',
            ],
            [
                'question' => 'Je, ninaweza kujumlisha orodha ya nyimbo?',
                'answer' => 'Weka muda mmoja kwa kila mstari ili kuona kila mmoja kwa kasi mpya.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hii si muda: :value',
            'saves' => 'huokoa :time',
            'adds' => 'huongeza :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Mfuatano wa Mistari Mingi wa JSON',
        'title' => 'Kibadilishaji cha Mfuatano wa Mistari Mingi wa JSON - Ficha Maandishi kwa JSON',
        'description' => 'Geuza maandishi ya mistari mingi kuwa mfuatano wa JSON wenye \\n na alama za nukuu zilizofichwa, au geuza mfuatano wa JSON kurudi kuwa maandishi.',
        'faq' => [
            [
                'question' => 'Kwa nini mifuatano ya JSON haiwezi kuenea kwenye mistari mingi?',
                'answer' => 'JSON hairuhusu mapumziko ya mstari ghafi ndani ya mifuatano. Yanapaswa kuandikwa kama \\n, na nukuu kama \\".',
            ],
            [
                'question' => 'Je, ninaweza kubadilisha kurudi?',
                'answer' => 'Ndiyo. Chagua Decode, au bonyeza Swap, ili kugeuza mfuatano wa JSON kurudi kuwa maandishi ya kawaida.',
            ],
        ],
        'labels' => [
            'invalid' => 'Hii si mfuatano halali wa JSON',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Mistari Mingi hadi Mstari Mmoja',
        'title' => 'Kibadilishaji cha Mistari Mingi hadi Mstari Mmoja - Unganisha Mistari Mtandaoni',
        'description' => 'Unganisha mistari mingi kuwa mstari mmoja kwa nafasi, koma au kitenganishi chochote.',
        'faq' => [
            [
                'question' => 'Je, ninaweza kutengeneza orodha iliyotenganishwa kwa koma?',
                'answer' => 'Ndiyo. Chagua Comma au Comma + space kama kitenganishi.',
            ],
            [
                'question' => 'Trim lines hufanya nini?',
                'answer' => 'Huondoa nafasi mwanzoni na mwishoni mwa kila mstari na kuondoa mistari tupu.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kitengenezaji cha Maandishi Madogo',
        'title' => 'Kitengenezaji cha Maandishi Madogo - ᴛɪɴʏ Text, Superscript & Subscript',
        'description' => 'Tengeneza maandishi madogo kwa herufi ndogo za mtaji, za juu na za chini unazoweza kubandika popote.',
        'faq' => [
            [
                'question' => 'Kwa nini herufi zingine zinabaki za kawaida?',
                'answer' => 'Unicode haina toleo dogo la kila herufi, hasa kwa herufi za chini. Herufi hizo zinabaki kama zilivyo.',
            ],
            [
                'question' => 'Ninaweza kuitumia wapi?',
                'answer' => 'Kwenye wasifu wa mitandao ya kijamii, majina ya watumiaji, gumzo na hati. Ni maandishi ya kawaida ya Unicode, si fonti.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Herufi ndogo za mtaji',
            'superscript' => 'Juu ya mstari (Superscript)',
            'subscript' => 'Chini ya mstari (Subscript)',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Kitengenezaji cha Maandishi Wima',
        'title' => 'Kitengenezaji cha Maandishi Wima - Andika Maandishi Kutoka Juu hadi Chini',
        'description' => 'Andika maandishi kwa wima, kutoka juu hadi chini. Kila mstari unakuwa safu, kutoka kushoto kwenda kulia au kulia kwenda kushoto.',
        'faq' => [
            [
                'question' => 'Ninawezaje kutengeneza safu kadhaa?',
                'answer' => 'Andika kila safu kwenye mstari wake wa kuingiza.',
            ],
            [
                'question' => 'Je, inafanya kazi na Kijapani na Kichina?',
                'answer' => 'Ndiyo. Chagua Kulia kwenda kushoto kwa mpangilio wa jadi wa wima.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Kizalishi cha Maandishi ya Glitch',
        'title' => 'Kizalishi cha Maandishi ya Glitch - Maandishi ya Zalgo ya Kutisha',
        'description' => 'Geuza maandishi kuwa maandishi ya glitch (Zalgo) ya kutisha yenye alama za Unicode zilizorundikwa. Nakili na ubandike popote.',
        'faq' => [
            [
                'question' => 'Maandishi ya glitch hufanya kazi vipi?',
                'answer' => 'Alama za kuunganisha za Unicode huongezwa juu, katikati na chini ya kila herufi. Hujirundika na kufurika kwenye mistari iliyo karibu.',
            ],
            [
                'question' => 'Je, yataonekana kila mahali?',
                'answer' => 'Programu nyingi huyaonyesha, lakini baadhi ya tovuti huzuia au huondoa alama za kuunganisha. Tumia Ukubwa wa chini kwa matokeo bora.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Alama ya Usomaji',
        'title' => 'Kikokotoo cha Flesch-Kincaid cha Kiwango cha Darasa na Usomaji',
        'description' => 'Pata alama ya Flesch Reading Ease na kiwango cha darasa cha Flesch-Kincaid cha maandishi ya Kiingereza.',
        'faq' => [
            [
                'question' => 'Alama nzuri ni ipi?',
                'answer' => 'Kwa wasomaji wa kawaida, lenga Reading Ease ya 60 au zaidi, au kiwango cha darasa cha 8 au chini.',
            ],
            [
                'question' => 'Je, inafanya kazi kwa lugha nyingine?',
                'answer' => 'Fomula hizi zilitengenezwa kwa Kiingereza. Matokeo kwa lugha nyingine si ya kuaminika.',
            ],
        ],
        'labels' => [
            'no_words' => 'Weka maandishi fulani ya Kiingereza',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid Grade Level',
            'sentences' => 'Sentensi',
            'words' => 'Maneno',
            'syllables' => 'Silabi',
            'words_per_sentence' => 'Maneno kwa sentensi',
            'syllables_per_word' => 'Silabi kwa neno',
            'very_easy' => 'Rahisi sana',
            'easy' => 'Rahisi',
            'fairly_easy' => 'Rahisi kiasi',
            'standard' => 'Kiingereza cha kawaida',
            'fairly_difficult' => 'Ngumu kiasi',
            'difficult' => 'Ngumu',
            'very_difficult' => 'Ngumu sana',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Kizalishi cha Rangi Nasibu',
        'title' => 'Kizalishi cha Rangi Nasibu - HEX, RGB na HSL',
        'description' => 'Tengeneza rangi nasibu kama HEX, RGB au HSL, kutoka rangi yoyote au tani laini, angavu au nyeusi tu.',
        'faq' => [
            [
                'question' => 'Rangi huchaguliwaje?',
                'answer' => 'Hue, kueneza na mwangaza huchaguliwa kwa nasibu ndani ya kiwango cha tani unayochagua.',
            ],
            [
                'question' => 'Je, ninaweza kunakili rangi moja?',
                'answer' => 'Ndiyo. Bofya sampuli ya rangi ili kunakili thamani yake.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Kitengeneza Nenosiri Linalokumbukwa',
        'title' => 'Kitengeneza Nenosiri Linalokumbukwa - Misemo ya Siri Nasibu',
        'description' => 'Tengeneza nenosiri imara lililoundwa kwa maneno nasibu ambayo ni rahisi kukumbuka na kuandika.',
        'faq' => [
            [
                'question' => 'Je, manenosiri haya ni salama?',
                'answer' => 'Ndiyo, yakiwa marefu vya kutosha. Kila neno huongeza takriban biti 8.8 za nasibu; maneno 5 pamoja na namba hutoa takriban biti 51. Tumia maneno 6 au zaidi kwa akaunti muhimu.',
            ],
            [
                'question' => 'Je, manenosiri hutumwa popote?',
                'answer' => 'Hapana. Yametengenezwa ndani ya kivinjari chako kwa kutumia kitengeneza namba nasibu salama cha kivinjari hicho.',
            ],
        ],
        'labels' => [
            'strength' => 'Kila nenosiri lina takriban biti :bits za nasibu.',
        ],
    ],

    'username-generator' => [
        'name' => 'Kitengeneza Jina la Mtumiaji',
        'title' => 'Kitengeneza Majina ya Mtumiaji Nasibu kwa Michezo na Twitch',
        'description' => 'Tengeneza majina ya kipekee ya mtumiaji kwa michezo, Twitch, mitandao ya kijamii au akaunti za majaribio.',
        'faq' => [
            [
                'question' => 'Majina yanatengenezwaje?',
                'answer' => 'Kivumishi na nomino nasibu huunganishwa, pamoja na namba ya hiari ili kuyafanya yawe ya kipekee zaidi.',
            ],
            [
                'question' => 'Je, majina haya yanapatikana?',
                'answer' => 'Ni nasibu, kwa hiyo hakikisha kwenye tovuti unayotaka kuitumia.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Kitengeneza Ndiyo au Hapana',
        'title' => 'Kitengeneza Ndiyo au Hapana - Kifaa Nasibu cha Kufanya Maamuzi',
        'description' => 'Huwezi kuamua? Pata jibu nasibu la ndiyo au hapana, pamoja na "labda" kama chaguo.',
        'faq' => [
            [
                'question' => 'Je, jibu ni la nasibu kweli?',
                'answer' => 'Ndiyo. Kila jibu lina uwezekano sawa, lililochaguliwa kwa kitengeneza namba nasibu salama cha kivinjari chako.',
            ],
            [
                'question' => 'Je, linaweza kusema labda?',
                'answer' => 'Ndiyo. Washa chaguo la "Labda".',
            ],
        ],
        'labels' => [
            'yes' => 'Ndiyo',
            'no' => 'Hapana',
            'maybe' => 'Labda',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Kitengeneza Kweli au Changamoto',
        'title' => 'Kitengeneza Kweli au Changamoto - Maswali Nasibu na Changamoto',
        'description' => 'Pata maswali ya kweli nasibu na changamoto kwa sherehe na usiku wa michezo. Yanafaa kwa familia.',
        'faq' => [
            [
                'question' => 'Je, maswali yanafaa kwa familia?',
                'answer' => 'Ndiyo. Maswali na changamoto zote zinafaa marafiki na familia.',
            ],
            [
                'question' => 'Maswali yako katika lugha gani?',
                'answer' => 'Maswali na changamoto ziko kwa Kiingereza.',
            ],
        ],
        'labels' => [
            'truth' => 'Kweli',
            'dare' => 'Changamoto',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Kizungumzi Nasibu cha Maneno Magumu',
        'title' => 'Kitengeneza Kizungumzi Nasibu cha Maneno Magumu',
        'description' => 'Pata kizungumzi nasibu cha kawaida cha Kiingereza ili kufanya mazoezi ya matamshi au kuwapa changamoto marafiki.',
        'faq' => [
            [
                'question' => 'Ninapaswa kuvitumiaje?',
                'answer' => 'Sema kila kimoja mara tatu, kwa kasi zaidi kila mara. Ni vizuri sana kwa mazoezi ya kuongea na kujiandaa kabla ya mazungumzo.',
            ],
            [
                'question' => 'Viko katika lugha gani?',
                'answer' => 'Hizi ni vitendawili vya Kiingereza vya kawaida.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Kitengeneza Methali Nasibu',
        'title' => 'Kitengeneza Methali Nasibu - Methali za Kiingereza',
        'description' => 'Pata methali ya jadi ya Kiingereza kwa ajili ya msukumo, mafunzo au mada za uandishi.',
        'faq' => [
            [
                'question' => 'Methali zinatoka wapi?',
                'answer' => 'Ni misemo ya jadi ya Kiingereza inayojulikana sana.',
            ],
            [
                'question' => 'Naweza kupata nyingine?',
                'answer' => 'Ndiyo. Bofya Tengeneza ili upate methali mpya.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Kitengeneza Maswali ya Kubahatisha Nasibu',
        'title' => 'Maswali ya Kubahatisha Nasibu yenye Majibu',
        'description' => 'Pata maswali ya kubahatisha ya maarifa ya jumla yenye majibu kwa ajili ya mashindano ya maswali na usiku wa michezo.',
        'faq' => [
            [
                'question' => 'Ni mada zipi zinazoshughulikiwa?',
                'answer' => 'Sayansi, jiografia, mazingira asilia, mwili wa binadamu, namba na mengine mengi.',
            ],
            [
                'question' => 'Maswali yako katika lugha gani?',
                'answer' => 'Maswali yako katika Kiingereza.',
            ],
        ],
        'labels' => [
            'question' => 'Swali',
            'answer' => 'Jibu',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Kitengeneza Maneno Nasibu',
        'title' => 'Kitengeneza Maneno Nasibu - Nomino, Maneno ya Kifaransa na Kihispania',
        'description' => 'Pata nomino, vivumishi au vitenzi vya Kiingereza nasibu, au maneno ya Kifaransa na Kihispania pamoja na maana yake.',
        'faq' => [
            [
                'question' => 'Ninaweza kutumia maneno nasibu kwa ajili ya nini?',
                'answer' => 'Michoro ya msukumo, mawazo ya uandishi, michezo ya maneno, majina na mazoezi ya lugha.',
            ],
            [
                'question' => 'Je, maneno ya Kifaransa na Kihispania yana tafsiri?',
                'answer' => 'Ndiyo. Kila neno linaonyesha maana yake ya Kiingereza kwenye mabano.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Kitengeneza Majina ya Kijapani Nasibu',
        'title' => 'Kitengeneza Majina ya Kijapani Nasibu yenye Kanji',
        'description' => 'Pata majina ya Kijapani nasibu katika kanji pamoja na matamshi yake ya romaji, kwa kutumia majina ya ukoo na majina ya kawaida ya watu.',
        'faq' => [
            [
                'question' => 'Je, haya ni majina halisi ya Kijapani?',
                'answer' => 'Ndiyo. Yanachanganya majina ya kawaida ya ukoo ya Kijapani na majina maarufu ya watu.',
            ],
            [
                'question' => 'Kwa nini jina la ukoo linakuja kwanza?',
                'answer' => 'Kwa Kijapani jina la ukoo huja kwanza. Romaji iliyo kwenye mabano inatumia mpangilio wa jina la kwanza kisha la ukoo, unaotumika sana katika Kiingereza.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Kitengeneza Majina ya Hadithi',
        'title' => 'Kitengeneza Majina ya Hadithi - Kibete, Mchawi, Vampaya na Majina ya D&D',
        'description' => 'Tengeneza majina ya wahusika wa hadithi: elfu, vibete, wachawi, vampaya, dragonborn, tieflings, miungu na mengine mengi.',
        'faq' => [
            [
                'question' => 'Je, majina ni ya kipekee?',
                'answer' => 'Yametengenezwa kutoka silabi na vyeo, hivyo unapata michanganyiko mingi mipya.',
            ],
            [
                'question' => 'Naweza kuyatumia katika mchezo wangu au kitabu changu?',
                'answer' => 'Ndiyo. Majina haya yametengenezwa kwa mashine, hivyo yatumie upendavyo.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Kitengeneza Majina ya Mahali',
        'title' => 'Kitengeneza Majina ya Miji, Falme na Shule za Hadithi',
        'description' => 'Tengeneza majina ya miji, falme, alama muhimu, shule za uchawi na shule, pamoja na mawazo ya mahali pa hadithi.',
        'faq' => [
            [
                'question' => 'Mahali pa hadithi ni nini?',
                'answer' => 'Wazo la sentensi moja kuhusu mahali hadithi inapofanyika, kama jiji linaloelea angani ambalo halijanyesha mvua kwa miaka mia moja.',
            ],
            [
                'question' => 'Je, ninaweza kutumia majina haya kwenye mchezo au kitabu changu?',
                'answer' => 'Ndiyo. Yametengenezwa na kompyuta, kwa hiyo unaweza kuyatumia upendavyo.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Mtengenezaji wa Jina la Kitabu',
        'title' => 'Mtengenezaji wa Jina la Kitabu - Ndoto, Fumbo, Mapenzi na Sayansi-Hadithi',
        'description' => 'Pata mawazo ya majina ya vitabu kwa hadithi za ndoto, fumbo, mapenzi, sayansi-hadithi na msisimko.',
        'faq' => [
            [
                'question' => 'Je, haya ni majina ya vitabu halisi?',
                'answer' => 'Hapana. Yametengenezwa kwa violezo, ingawa jina fupi linaweza kufanana na kitabu kilichopo.',
            ],
            [
                'question' => 'Je, ninaweza kuchagua aina ya hadithi?',
                'answer' => 'Ndiyo, au chagua Yoyote kwa mchanganyiko.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Mtengenezaji wa Mavazi ya Halloween',
        'title' => 'Mtengenezaji wa Wazo la Mavazi ya Halloween kwa Nasibu',
        'description' => 'Pata mawazo ya nasibu ya mavazi ya Halloween kwa mtu mmoja au kikundi kizima.',
        'faq' => [
            [
                'question' => 'Inatoa mawazo ya aina gani?',
                'answer' => 'Mabadiliko kidogo pamoja na mhusika wa kawaida, kama vampire wa disko au mummy mwenye usingizi.',
            ],
            [
                'question' => 'Je, kuna mavazi ya kikundi?',
                'answer' => 'Ndiyo. Washa Mavazi ya kikundi upate mawazo ya marafiki na familia.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Mtengenezaji wa Michezo kwa Nasibu',
        'title' => 'Mtengenezaji wa Mchezo kwa Nasibu',
        'description' => 'Chagua michezo kwa nasibu kwa ajili ya michezo, masomo ya elimu ya mwili, michoro au kujaribu kitu kipya.',
        'faq' => [
            [
                'question' => 'Kuna michezo mingapi?',
                'answer' => 'Zaidi ya 60, kuanzia upinde hadi yoga.',
            ],
            [
                'question' => 'Je, inaweza kuchagua bila kurudia?',
                'answer' => 'Ndiyo. Kila orodha hairudii mchezo wowote.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Kibadilishaji cha Urefu',
        'title' => 'Kibadilishaji cha Urefu: Mita, Futi, Inchi, Maili na Zaidi',
        'description' => 'Badilisha kati ya vipimo vya metriki na vya Kiingereza: milimita, sentimita, mita, kilomita, inchi, futi, yadi, maili na maili za baharini.',
        'faq' => [
            [
                'question' => 'Kuna sentimita ngapi kwenye inchi moja?',
                'answer' => 'Hasa 2.54. Inchi imefafanuliwa kuwa 25.4 mm tangu mwaka 1959.',
            ],
            [
                'question' => 'Je, ninaweza kuchanganya vipimo kwenye orodha moja?',
                'answer' => 'Ndiyo. Weka kipimo baada ya namba, kama 6 ft au 12 in, na mstari huo utabadilishwa kutoka kipimo hicho.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si namba: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'weight-converter' => [
        'name' => 'Kibadilishaji cha Uzito',
        'title' => 'Kibadilishaji cha Uzito: Kilogramu, Paundi, Aunsi, Stone na Zaidi',
        'description' => 'Badilisha uzito na wingi kati ya gramu, kilogramu, tani, aunsi, paundi, stone, tani za Marekani na Uingereza, na karati.',
        'faq' => [
            [
                'question' => 'Kuna paundi ngapi kwenye kilogramu moja?',
                'answer' => 'Takriban 2.2046. Pauni moja ni sawa kabisa na kilo 0.45359237.',
            ],
            [
                'question' => 'Kuna tofauti gani kati ya tani ya Marekani na tani ya Uingereza?',
                'answer' => 'Tani fupi ya Marekani (US) ni pauni 2,000, takriban kilo 907. Tani ndefu ya Uingereza (UK) ni pauni 2,240, takriban kilo 1,016. Tani ya metriki ni kilo 1,000.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si nambari: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'volume-converter' => [
        'name' => 'Kibadilishaji cha Ujazo',
        'title' => 'Kibadilishaji cha Ujazo: Lita, Galoni, Kikombe, Wakia za Majimaji na Zaidi',
        'description' => 'Badilisha ujazo wa vimiminika na vipimo vya kupikia kati ya mililita, lita, mita za ujazo, kijiko cha chai, kijiko cha chakula, kikombe, pinti, kwati na galoni za Marekani au Uingereza.',
        'faq' => [
            [
                'question' => 'Je, galoni za Marekani na Uingereza ni sawa?',
                'answer' => 'Hapana. Galoni moja ya Marekani ni takriban lita 3.785 na galoni moja ya Uingereza (imperial) ni takriban lita 4.546. Pinti na wakia za majimaji pia hutofautiana, kwa hiyo chagua kipimo sahihi.',
            ],
            [
                'question' => 'Kikombe kipi kinatumika?',
                'answer' => 'Kikombe cha kawaida cha Marekani, sehemu 1/16 ya galoni moja ya Marekani, takriban mililita 236.6.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si nambari: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'area-converter' => [
        'name' => 'Kibadilishaji cha Eneo',
        'title' => 'Kibadilishaji cha Eneo: Mita za Mraba, Futi za Mraba, Ekari, Hekta na Zaidi',
        'description' => 'Badilisha eneo kati ya milimita za mraba, sentimita, mita na kilomita, hekta, inchi za mraba, futi, yadi, maili na ekari.',
        'faq' => [
            [
                'question' => 'Futi za mraba ngapi ziko kwenye mita moja ya mraba?',
                'answer' => 'Takriban 10.764.',
            ],
            [
                'question' => 'Ekari moja ni kubwa kiasi gani?',
                'answer' => 'Futi za mraba 43,560, takriban mita za mraba 4,047 au hekta 0.405.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si nambari: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'time-converter' => [
        'name' => 'Kibadilishaji cha Muda',
        'title' => 'Kibadilishaji cha Vipimo vya Muda: Sekunde, Dakika, Saa, Siku, Miaka na Zaidi',
        'description' => 'Badilisha muda kati ya nanosekunde, milisekunde, sekunde, dakika, saa, siku, wiki, miezi, miaka, miongo na karne.',
        'faq' => [
            [
                'question' => 'Mwezi au mwaka hapa huchukua muda gani?',
                'answer' => 'Mwaka wa wastani wa Gregori ni siku 365.2425, na mwezi ni sehemu moja ya kumi na mbili ya hiyo, takriban siku 30.44. Tumia siku kwa vipindi halisi vya kalenda.',
            ],
            [
                'question' => 'Je, naweza kubadilisha muhuri wa muda kuwa tarehe?',
                'answer' => 'Tumia Kibadilishaji cha Muhuri wa Muda wa Unix kwa kazi hiyo. Zana hii hubadilisha vipimo vya muda.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si nambari: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Kibadilishaji cha Joto',
        'title' => 'Kibadilishaji cha Joto: Selsiasi, Fahrenheit, Kelvin na Rankine',
        'description' => 'Badilisha joto kati ya selsiasi, fahrenheit, kelvin na rankine.',
        'faq' => [
            [
                'question' => 'Fomula ya kubadilisha selsiasi kuwa fahrenheit ni ipi?',
                'answer' => '°F = °C × 9/5 + 32. Kwa mfano, 20 °C ni sawa na 68 °F.',
            ],
            [
                'question' => 'Je, ninaweza kubadilisha halijoto hasi?',
                'answer' => 'Ndiyo. Weka alama ya kutoa, kama -40. Kwa -40, kipimo cha Selsiasi na Fahrenheit hukutana.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si namba: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'speed-converter' => [
        'name' => 'Kibadilishaji Kasi',
        'title' => 'Kibadilishaji Kasi: km/h, mph, m/s, Knots na Mach',
        'description' => 'Badilisha kasi kati ya mita kwa sekunde, kilomita kwa saa, maili kwa saa, knots, futi kwa sekunde na Mach.',
        'faq' => [
            [
                'question' => 'Nabadilishaje km/h kuwa mph?',
                'answer' => 'Gawanya kwa 1.609344. Kwa mfano, 100 km/h ni takriban 62.14 mph.',
            ],
            [
                'question' => 'Mach 1 hapa ni kasi gani?',
                'answer' => '343 m/s, kasi ya sauti katika hewa kavu kwa 20 °C. Thamani halisi hubadilika kulingana na joto na urefu kutoka usawa wa bahari.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si namba: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Kibadilishaji Hifadhi ya Data',
        'title' => 'Kibadilishaji Hifadhi ya Data: Bytes, KB, MB, GB, TB na GiB',
        'description' => 'Badilisha ukubwa wa faili na diski kati ya bits, bytes, kilobytes, megabytes, gigabytes na terabytes, pamoja na matoleo yake ya binary KiB, MiB, GiB na TiB.',
        'faq' => [
            [
                'question' => 'Kwa nini diski yangu ya 1 TB inaonyesha takriban 931 GB?',
                'answer' => 'Watengenezaji wa diski hutumia vipimo vya desimali (1 TB = 10¹² bytes) na mifumo mingi huonyesha vipimo vya binary (1 TiB = 2⁴⁰ bytes). 1 TB ni takriban 0.909 TiB, ambayo huonyeshwa kama "931 GB".',
            ],
            [
                'question' => 'Tofauti kati ya b na B ni nini?',
                'answer' => 'Herufi ndogo b ni bit na herufi kubwa B ni byte, ambayo ni bits 8. Kasi za mtandao kwa kawaida hupimwa kwa bits.',
            ],
        ],
        'labels' => [
            'invalid' => 'Si namba: :value',
            'invalid_unit' => 'Kipimo kisichojulikana: :value',
            'unknown_unit' => 'Chagua kipimo cha kubadilisha kutoka na kwenda',
        ],
    ],

    'currency-converter' => [
        'name' => 'Kibadilishaji cha Sarafu',
        'title' => 'Kibadilishaji cha Sarafu: USD, EUR, GBP, JPY, VND na Sarafu 60',
        'description' => 'Badilisha pesa kati ya sarafu 60 za dunia, zikiwemo dola ya Marekani, yuro, pauni, yeni na dongi ya Vietnam, kwa viwango vya ubadilishaji vinavyosasishwa kila siku.',
        'faq' => [
            [
                'question' => 'Viwango vya ubadilishaji husasishwa mara ngapi?',
                'answer' => 'Mara moja kwa siku. Hivi ni viwango vya wastani vya soko, kati ya bei ya kununua na ya kuuza, kwa hiyo benki au kadi yako inaweza kutumia kiwango tofauti kidogo.',
            ],
            [
                'question' => 'Je, naweza kushiriki ubadilishaji?',
                'answer' => 'Ndiyo. Anwani ya ukurasa inahifadhi kiasi na sarafu, kwa hiyo unaweza kuialamisha au kutuma kiungo.',
            ],
        ],
        'labels' => [
            'amount' => 'Kiasi',
            'rate_updated' => 'Kiwango cha wastani cha soko · kimesasishwa :date',
            'common_amounts' => 'Viasi vya kawaida',
            'other_currencies' => 'Katika sarafu nyingine',
            'invalid' => 'Si kiasi: :value',
            'rates_unavailable' => 'Viwango vya ubadilishaji havikuweza kupakiwa. Angalia muunganisho wako kisha ujaribu tena.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Kikokotoo cha Ada za Etsy',
        'title' => 'Kikokotoo cha Ada za Etsy - Ada za Etsy, Faida na Bei ya Kutopata Hasara',
        'description' => 'Kokotoa ada za uorodheshaji, miamala, usindikaji wa malipo na Offsite Ads za Etsy, kisha uone faida na kiwango cha faida kwa kila mauzo.',
        'faq' => [
            [
                'question' => 'Etsy hutoza ada gani kwa kila mauzo?',
                'answer' => 'Ada ya uorodheshaji ya $0.20, ada ya muamala ya 6.5% kwa bei ya bidhaa pamoja na usafirishaji, na ada ya usindikaji wa malipo, ambayo ni 3% + $0.25 nchini Marekani. Offsite Ads huongeza 12% au 15% tangazo likileta mauzo.',
            ],
            [
                'question' => 'Nijaze nini kama gharama zangu?',
                'answer' => 'Kila kitu ambacho bidhaa inakugharimu: vifaa, vifungashio na gharama ya posta unayolipa. Acha usafirishaji au gharama kuwa 0 kama hazihusiki.',
            ],
            [
                'question' => 'Bei ya kutopata hasara ni nini?',
                'answer' => 'Bei ya chini kabisa ya bidhaa ambayo mauzo yanagharamia ada zote za Etsy na gharama zako, hivyo faida yako ni sifuri.',
            ],
            [
                'question' => 'Je, ada huwa sahihi kila wakati?',
                'answer' => 'Zinafuata viwango vya kawaida vilivyochapishwa na Etsy. Baadhi ya nchi huongeza ada ya udhibiti wa uendeshaji au ada ya kubadilisha sarafu, na kodi ya mauzo haijajumuishwa, kwa hivyo angalia akaunti yako ya malipo ya Etsy kwa kiasi cha mwisho.',
            ],
        ],
        'fields' => [
            'price' => 'Bei ya bidhaa',
            'shipping' => 'Usafirishaji uliotozwa',
            'costs' => 'Gharama zako',
        ],
        'labels' => [
            'order_total' => 'Jumla ya oda',
            'total_fees' => 'Jumla ya ada',
            'of_order' => ':percent ya oda',
            'costs' => 'Gharama zako',
            'profit' => 'Faida',
            'margin' => 'Kiwango cha faida',
            'break_even' => 'Bei ya kutopata hasara',
            'break_even_hint' => 'Bei ya chini kabisa bila hasara',
            'listing_fee' => 'Ada ya uorodheshaji',
            'transaction_fee' => 'Ada ya muamala',
            'processing_fee' => 'Usindikaji wa malipo',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Kikokotoo cha Ada za Shopify',
        'title' => 'Kikokotoo cha Ada za Shopify - Ada za Miamala na Faida kwa Kila Oda',
        'description' => 'Kokotoa ada za kadi za Shopify Payments na ada za miamala ya watoa huduma wengine kwenye mipango ya Basic, Grow na Advanced, kisha uone faida yako kwa kila oda.',
        'faq' => [
            [
                'question' => 'Shopify huchukua kiasi gani kwa kila mauzo?',
                'answer' => 'Kwa Shopify Payments nchini Marekani, malipo ya kadi mtandaoni hugharimu 2.9% + $0.30 kwenye Basic, 2.7% + $0.30 kwenye Grow na 2.5% + $0.30 kwenye Advanced.',
            ],
            [
                'question' => 'Ada ya muamala ya mtoa huduma mwingine ni nini?',
                'answer' => 'Ukitumia mtoa huduma mwingine wa malipo kama PayPal, Shopify hutoza 2% kwenye Basic, 1% kwenye Grow na 0.6% kwenye Advanced, mbali na ada ya mtoa huduma mwenyewe.',
            ],
            [
                'question' => 'Je, bei ya mpango wa kila mwezi imejumuishwa?',
                'answer' => 'Hapana. Kikokotoo kinaonyesha ada za kila oda. Gawanya bei ya mpango wako wa kila mwezi kwa idadi ya oda zako ili kuona gharama yake kwa kila oda.',
            ],
        ],
        'fields' => [
            'price' => 'Bei ya bidhaa',
            'shipping' => 'Usafirishaji uliotozwa',
            'costs' => 'Gharama zako',
        ],
        'labels' => [
            'order_total' => 'Jumla ya oda',
            'total_fees' => 'Jumla ya ada',
            'of_order' => ':percent ya oda',
            'costs' => 'Gharama zako',
            'profit' => 'Faida',
            'margin' => 'Kiasi cha faida',
            'break_even' => 'Bei ya kutopata hasara wala faida',
            'break_even_hint' => 'Bei ya chini kabisa bila hasara',
            'card_fee' => 'Ada ya kadi',
            'third_party_fee' => 'Ada ya mtu wa tatu',
            'paypal_fee' => 'Ada ya PayPal',
            'gateway_note' => 'Ada za mtoa huduma wako wa malipo hazijajumuishwa.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Kikokotoo cha Ada za eBay',
        'title' => 'Kikokotoo cha Ada za eBay - Ada ya Thamani ya Mwisho na Faida',
        'description' => 'Kokotoa ada ya thamani ya mwisho ya eBay, ada ya kila oda na gharama za Promoted Listings, kisha uone faida yako na bei ya kutopata hasara wala faida.',
        'faq' => [
            [
                'question' => 'Ada ya thamani ya mwisho ya eBay ni kiasi gani?',
                'answer' => 'Kwa kategoria nyingi nchini Marekani ni 13.6% ya jumla analolipa mnunuzi, hadi $7,500, na 2.35% juu ya kiasi hicho. Kategoria nyingine hutumia viwango tofauti, kwa hivyo unaweza kubadilisha kiwango.',
            ],
            [
                'question' => 'Ada ya kila oda ni nini?',
                'answer' => '$0.30 kwa oda za $10 au chini ya hapo na $0.40 kwa oda kubwa zaidi.',
            ],
            [
                'question' => 'Promoted Listings huhesabiwaje?',
                'answer' => 'Weka kiwango chako cha tangazo. Kikokotoo hukitoza kwenye jumla ya oda, ndivyo mauzo yaliyotangazwa yanavyotozwa.',
            ],
            [
                'question' => 'Je, kodi ya mauzo imejumuishwa?',
                'answer' => 'Hapana. eBay pia hutoza ada ya thamani ya mwisho kwenye kodi ya mauzo inayokusanya, kwa hivyo ada yako halisi inaweza kuwa juu kidogo.',
            ],
        ],
        'fields' => [
            'price' => 'Bei ya bidhaa',
            'shipping' => 'Usafirishaji uliotozwa',
            'costs' => 'Gharama zako',
        ],
        'labels' => [
            'order_total' => 'Jumla ya oda',
            'total_fees' => 'Jumla ya ada',
            'of_order' => ':percent ya oda',
            'costs' => 'Gharama zako',
            'profit' => 'Faida',
            'margin' => 'Kiasi cha faida',
            'break_even' => 'Bei ya kutopata hasara wala faida',
            'break_even_hint' => 'Bei ya chini kabisa bila hasara',
            'final_value_fee' => 'Ada ya thamani ya mwisho',
            'per_order_fee' => 'Ada ya kila oda',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Kikokotoo cha Ada za PayPal',
        'title' => 'Kikokotoo cha Ada za PayPal - Ada na Kiasi cha Kuomba',
        'description' => 'Angalia PayPal huchukua kiasi gani kwenye malipo, au ni kiasi gani cha kuomba ili upokee kiasi kamili baada ya ada.',
        'faq' => [
            [
                'question' => 'PayPal hutoza kiasi gani?',
                'answer' => 'Nchini Marekani, malipo ya PayPal Checkout hugharimu 3.49% + $0.49, malipo ya kadi 2.99% + $0.49 na malipo ya bidhaa na huduma 2.99%. Malipo ya kimataifa huongeza 1.5%.',
            ],
            [
                'question' => 'Ninawezaje kupokea kiasi kamili?',
                'answer' => 'Chagua "Kiasi cha kuomba" kisha weka kiasi unachotaka kupokea. Kikokotoo hutafuta kiasi cha kuomba ili upate kiasi hicho baada ya ada kukatwa.',
            ],
            [
                'question' => 'Ni aina gani ya malipo nichague?',
                'answer' => 'PayPal Checkout kwa malipo kupitia kitufe cha PayPal kwenye tovuti yako, malipo ya kadi kwa kadi zinazolipiwa kupitia PayPal, na bidhaa na huduma kwa malipo unayotumiwa kutoka akaunti ya PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Kiasi cha malipo',
            'target' => 'Kiasi unachotaka kupokea',
        ],
        'labels' => [
            'payment' => 'Malipo',
            'fee' => 'Ada ya PayPal',
            'you_receive' => 'Unapokea',
            'request' => 'Kiasi cha kuomba',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kikokotoo cha Faida',
        'title' => 'Kikokotoo cha Faida - Margin, Markup na Bei ya Kuuza',
        'description' => 'Kokotoa faida, margin na markup kutoka gharama na bei, au tafuta bei ya kuuza kwa margin au markup lengwa.',
        'faq' => [
            [
                'question' => 'Kuna tofauti gani kati ya margin na markup?',
                'answer' => 'Margin ni faida kama sehemu ya bei ya kuuza. Markup ni faida kama sehemu ya gharama. Bidhaa ya $40 inayouzwa kwa $100 ina margin ya 60% na markup ya 150%.',
            ],
            [
                'question' => 'Ninawezaje kupata bei kwa margin lengwa?',
                'answer' => 'Chagua "Bei kutoka margin" kisha weka gharama na margin unayotaka. Bei ni gharama ÷ (1 − margin).',
            ],
            [
                'question' => 'Kwa nini margin haiwezi kuwa 100%?',
                'answer' => 'Margin ya 100% inamaanisha bidhaa haina gharama yoyote, kwa hivyo hakuna bei inayoweza kuifikia kutoka gharama halisi.',
            ],
        ],
        'fields' => [
            'cost' => 'Gharama',
            'price' => 'Bei ya kuuza',
            'margin' => 'Margin lengwa',
            'markup' => 'Markup lengwa',
        ],
        'labels' => [
            'margin_too_high' => 'Margin lazima iwe chini ya 100%',
            'cost' => 'Gharama',
            'price' => 'Bei',
            'profit' => 'Faida',
            'margin' => 'Margin',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kikokotoo cha Mkopo',
        'title' => 'Kikokotoo cha Mkopo - Malipo ya Kila Mwezi, Riba na Muda wa Kulipa',
        'description' => 'Kokotoa malipo ya kila mwezi, jumla ya riba na gharama ya jumla ya mkopo, na uone jinsi malipo ya ziada yanavyoufupisha.',
        'faq' => [
            [
                'question' => 'Malipo ya kila mwezi yanakokotolewaje?',
                'answer' => 'Hutumia fomula ya kawaida ya amortization: malipo = P × r ÷ (1 − (1 + r)^−n), ambapo P ni kiasi cha mkopo, r ni riba ya kila mwezi (riba ya mwaka ÷ 12) na n ni idadi ya miezi.',
            ],
            [
                'question' => 'Malipo ya ziada ya kila mwezi hufanya nini?',
                'answer' => 'Kila kiasi cha ziada huenda moja kwa moja kwenye kiasi kikuu cha mkopo, hivyo riba inayokusanyika kila mwezi hupungua. Mkopo huisha mapema na hugharimu kidogo zaidi kwa jumla.',
            ],
            [
                'question' => 'Je, inajumuisha ada, bima au kodi?',
                'answer' => 'Hapana. Inahusu kiasi kikuu na riba kwa kiwango kisichobadilika. Ongeza ada za mkopo, bima au kodi ya mali kando.',
            ],
            [
                'question' => 'Itakuwaje ikiwa kiwango cha riba ni 0%?',
                'answer' => 'Kiasi cha mkopo hugawanywa tu kwa idadi ya miezi, na hakuna riba inayotozwa.',
            ],
        ],
        'fields' => [
            'amount' => 'Kiasi cha mkopo',
            'rate' => 'Kiwango cha riba cha mwaka',
            'term_years' => 'Muda wa mkopo (miaka)',
            'term_months' => 'Muda wa mkopo (miezi)',
            'extra' => 'Malipo ya ziada ya kila mwezi',
        ],
        'labels' => [
            'term_required' => 'Weka muda wa mkopo usiopungua mwezi 1',
            'term_too_long' => 'Muda wa mkopo unaweza kuwa miaka 100 kwa kiwango cha juu',
            'monthly_payment' => 'Malipo ya kila mwezi',
            'includes_extra' => 'Inajumuisha :amount za ziada',
            'total_interest' => 'Jumla ya riba',
            'of_total' => 'Asilimia :percent ya jumla iliyolipwa',
            'interest_saved' => 'Riba pungufu ya :amount',
            'total_paid' => 'Jumla iliyolipwa',
            'payoff_time' => 'Muda wa kumaliza kulipa',
            'payments' => 'Malipo :count ya kila mwezi',
            'time_saved' => 'Mapema kwa :time',
            'principal' => 'Kiasi cha mkopo',
            'interest' => 'Riba',
            'note' => 'Inadhania kiwango cha riba kisichobadilika, malipo ya kila mwezi na bila ada.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Kikokotoo cha Rehani',
        'title' => 'Kikokotoo cha Rehani - Malipo ya Kila Mwezi pamoja na Kodi na Bima',
        'description' => 'Kokotoa malipo yako ya kila mwezi ya rehani kutokana na bei ya nyumba, malipo ya awali, riba na muda, ikijumuisha kodi ya mali, bima na ada za HOA.',
        'faq' => [
            [
                'question' => 'Nini kinajumuishwa kwenye malipo ya kila mwezi?',
                'answer' => 'Kiasi kikuu na riba ya mkopo, pamoja na moja ya kumi na mbili ya kodi ya mali ya mwaka na bima ya nyumba, pamoja na ada yoyote ya kila mwezi ya HOA.',
            ],
            [
                'question' => 'Ninahitaji malipo ya awali kiasi gani?',
                'answer' => 'Inategemea mkopeshaji na aina ya mkopo. 20% ni ya kawaida kwa sababu mara nyingi huepusha bima binafsi ya rehani (PMI), lakini mikopo mingi hukubali kidogo zaidi.',
            ],
            [
                'question' => 'Je, PMI imejumuishwa?',
                'answer' => 'Hapana. Ikiwa malipo yako ya awali ni chini ya 20%, mkopeshaji wako anaweza kuongeza PMI. Ongeza gharama yake ya mwaka kwenye sehemu ya bima ya nyumba ili kuijumuisha.',
            ],
            [
                'question' => 'Je, inafanya kazi kwa rehani za riba inayobadilika?',
                'answer' => 'Inadhania kiwango kisichobadilika kwa muda wote wa mkopo. Kwa rehani yenye kiwango kinachobadilika, inaonyesha malipo ya kiwango cha sasa pekee.',
            ],
        ],
        'fields' => [
            'price' => 'Bei ya nyumba',
            'down_payment' => 'Malipo ya awali',
            'rate' => 'Kiwango cha riba kwa mwaka',
            'term_years' => 'Muda wa mkopo (miaka)',
            'property_tax' => 'Kodi ya mali kwa mwaka',
            'insurance' => 'Bima ya nyumba kwa mwaka',
            'hoa' => 'Ada za HOA kwa mwezi',
        ],
        'labels' => [
            'down_payment_too_high' => 'Malipo ya awali yanaweza kuwa asilimia 100 kwa upeo',
            'term_required' => 'Weka muda wa mkopo wa angalau mwaka 1',
            'monthly_payment' => 'Malipo ya kila mwezi',
            'principal_interest' => 'Mtaji na riba',
            'of_payment' => 'Asilimia :percent ya malipo',
            'loan_amount' => 'Kiasi cha mkopo',
            'down_payment_amount' => 'Malipo ya awali ya :amount',
            'total_interest' => 'Jumla ya riba',
            'over_term' => 'Katika malipo :count ya kila mwezi',
            'property_tax' => 'Kodi ya mali',
            'insurance' => 'Bima ya nyumba',
            'hoa' => 'Ada za HOA',
            'taxes_fees' => 'Kodi, bima na HOA',
            'note' => 'Inadhania kiwango cha riba kisichobadilika. PMI na gharama za kufunga mkopo hazijajumuishwa.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kikokotoo cha Riba Shindanishi',
        'title' => 'Kikokotoo cha Riba Shindanishi - Ukuaji wa Akiba na Uwekezaji',
        'description' => 'Tazama jinsi kiasi cha kuanzia na michango ya kila mwezi vinavyokua kwa riba shindanishi, inayokokotolewa kila mwaka, kila robo mwaka, kila mwezi au kila siku.',
        'faq' => [
            [
                'question' => 'Riba shindanishi ni nini?',
                'answer' => 'Ni riba inayoongezwa kwenye salio lako kisha nayo kuzaa riba. Kadri muda unavyopita, riba juu ya riba hukua haraka kuliko amana.',
            ],
            [
                'question' => 'Mzunguko wa kukokotoa riba hubadilisha nini?',
                'answer' => 'Ni mara ngapi riba huongezwa. Kadri inavyoongezwa mara nyingi, ndivyo unavyopata zaidi kwa kiwango kilekile: 7% inayokokotolewa kila mwezi ni 7.23% halisi kwa mwaka.',
            ],
            [
                'question' => 'Michango huongezwa lini?',
                'answer' => 'Mwishoni mwa kila mwezi. Kila mchango kisha huzaa riba kwa miezi iliyobaki.',
            ],
            [
                'question' => 'Je, inajumuisha kodi au mfumuko wa bei?',
                'answer' => 'Hapana. Matokeo ni salio kabla ya kodi, ada na mfumuko wa bei.',
            ],
        ],
        'fields' => [
            'principal' => 'Kiasi cha kuanzia',
            'contribution' => 'Mchango wa kila mwezi',
            'rate' => 'Kiwango cha riba kwa mwaka',
            'years' => 'Miaka',
        ],
        'labels' => [
            'years_too_long' => 'Weka miaka 100 kwa upeo',
            'final_balance' => 'Salio la mwisho',
            'interest_earned' => 'Riba iliyopatikana',
            'of_balance' => 'Asilimia :percent ya salio la mwisho',
            'total_contributions' => 'Jumla ya michango',
            'effective_rate' => 'Kiwango cha mwaka kinachofaa',
            'effective_rate_hint' => 'Kiwango kikijumuisha riba kiwanja',
            'principal' => 'Kiasi cha kuanzia',
            'contributions' => 'Michango ya kila mwezi',
            'interest' => 'Riba',
            'note' => 'Michango huongezwa mwishoni mwa kila mwezi. Kodi, ada na mfumuko wa bei havijajumuishwa.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Kikokotoo cha Lengo la Akiba',
        'title' => 'Kikokotoo cha Lengo la Akiba - Kiasi cha Kuweka Akiba Kila Mwezi',
        'description' => 'Jua kiasi cha kuweka akiba kila mwezi ili kufikia lengo la akiba kufikia tarehe ya mwisho, ukihesabu ulicho nacho tayari na riba kinachopata.',
        'faq' => [
            [
                'question' => 'Amana ya kila mwezi inakokotolewaje?',
                'answer' => 'Akiba yako ya sasa hukua kwa riba hadi tarehe ya mwisho. Kikokotoo hupata amana sawa ya kila mwezi inayofidia sehemu iliyobaki ya lengo, ikijumuisha riba ambayo amana hizo hupata.',
            ],
            [
                'question' => 'Je, nikiwa sina riba?',
                'answer' => 'Weka 0%. Amana ya kila mwezi basi ni kiasi kinachohitajika bado kikigawanywa kwa idadi ya miezi.',
            ],
            [
                'question' => 'Kwa nini amana ya kila mwezi ni 0?',
                'answer' => 'Akiba yako ya sasa hufikia lengo yenyewe kwa riba inayopata, kwa hivyo hakuna amana zinazohitajika.',
            ],
        ],
        'fields' => [
            'goal' => 'Lengo la akiba',
            'current' => 'Akiba ya sasa',
            'rate' => 'Kiwango cha riba cha mwaka',
            'years' => 'Miaka ya kufikia lengo',
        ],
        'labels' => [
            'years_required' => 'Weka angalau mwaka 1',
            'years_too_long' => 'Weka miaka isiyozidi 100',
            'monthly_deposit' => 'Amana ya kila mwezi',
            'for_months' => 'Kwa miezi :count',
            'total_deposits' => 'Jumla ya amana',
            'interest_earned' => 'Riba iliyopatikana',
            'final_balance' => 'Salio la mwisho',
            'reached_without_deposits' => 'Akiba yako ya sasa hufikia lengo yenyewe',
            'current' => 'Akiba ya sasa',
            'deposits' => 'Amana za kila mwezi',
            'interest' => 'Riba',
            'note' => 'Riba huongezwa kila mwezi (riba kiwanja) na amana huwekwa mwishoni mwa kila mwezi.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Kikokotoo cha ROI',
        'title' => 'Kikokotoo cha ROI - Faida ya Uwekezaji na ROI ya Mwaka',
        'description' => 'Kokotoa faida ya uwekezaji, faida au hasara na ROI ya mwaka kutokana na kiasi kilichowekezwa, kiasi kilichorudi na muda uliowekeza.',
        'faq' => [
            [
                'question' => 'ROI inakokotolewaje?',
                'answer' => 'ROI = (kiasi kilichorudi − kiasi kilichowekezwa) ÷ kiasi kilichowekezwa. Uwekezaji wa 10,000 unaorudisha 15,000 una ROI ya 50%.',
            ],
            [
                'question' => 'ROI ya mwaka ni nini?',
                'answer' => 'Kiwango cha ukuaji cha kila mwaka kinachotoa matokeo yaleyale, pia huitwa CAGR: (kilichorudi ÷ kilichowekezwa)^(1 ÷ miaka) − 1. Hukuwezesha kulinganisha uwekezaji uliodumu kwa muda tofauti.',
            ],
            [
                'question' => 'Je, ROI inaweza kuwa hasi?',
                'answer' => 'Ndiyo. Ukipata kidogo kuliko ulichowekeza, ROI huwa hasi na huonyesha asilimia ya hasara uliyopata.',
            ],
        ],
        'fields' => [
            'invested' => 'Kiasi kilichowekezwa',
            'returned' => 'Kiasi kilichorudi',
            'years' => 'Miaka ya umiliki',
        ],
        'labels' => [
            'invested_required' => 'Weka kiasi kilichowekezwa',
            'roi' => 'ROI',
            'gain' => 'Faida',
            'annualized_roi' => 'ROI ya mwaka',
            'annualized_hint' => 'Weka miaka ya umiliki ili kuiona',
            'multiple' => 'Kigezo cha ukuaji wa pesa',
            'returned' => 'Kiasi kilichorudi',
            'invested' => 'Kiasi kilichowekezwa',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Piano ya Mtandaoni',
        'title' => 'Piano ya Mtandaoni - Piga Piano Mtandaoni kwa Kibodi Yako',
        'description' => 'Piga piano kwenye kivinjari chako kwa kipanya, mguso, kibodi ya kompyuta au kibodi ya MIDI, na uone jina la kila noti na chord unayopiga.',
        'faq' => [
            [
                'question' => 'Ni vitufe gani vya kompyuta vinavyopiga piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L na ; hupiga vitufe vyeupe, na W, E, T, Y, U, O na P hupiga vitufe vyeusi. Z na X husogeza oktava chini na juu.',
            ],
            [
                'question' => 'Kwa nini baadhi ya chord hazisikiki kutoka kwenye kibodi yangu ya kompyuta?',
                'answer' => 'Kibodi nyingi za kompyuta haziwezi kutambua baadhi ya mchanganyiko wa vitufe vitatu au zaidi vinavyobanwa kwa wakati mmoja. Mguso, au kibodi ya MIDI, hauna kikomo kama hicho.',
            ],
            [
                'question' => 'Je, naweza kuunganisha piano halisi ya kidijitali?',
                'answer' => 'Ndiyo, ikiwa ina MIDI ya USB au Bluetooth na kivinjari chako kinaunga mkono Web MIDI, kama Chrome, Edge na Firefox. Kitufe cha kuunganisha hufichwa kivinjari kisipoiunga mkono.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Kibodi ya piano',
            'playing' => 'Unapiga',
            'octave' => 'Vitufe vya kompyuta vinaanzia',
            'octave_down' => 'Oktava moja chini',
            'octave_up' => 'Oktava moja juu',
            'connect_midi' => 'Unganisha kibodi ya MIDI',
            'midi_connected' => 'Imeunganishwa: :name',
            'midi_none' => 'Hakuna kibodi ya MIDI iliyopatikana. Chomeka moja nayo itaunganishwa yenyewe.',
            'midi_denied' => 'Kivinjari kimezuia ufikiaji wa MIDI. Iruhusu katika mipangilio ya tovuti kisha ujaribu tena.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Kitafuta Chord za Piano',
        'title' => 'Kitafuta Chord za Piano - Chord, Noti na Ugeuzaji',
        'description' => 'Tazama ni vitufe vipi vya piano vinavyounda chord yoyote. Chagua noti ya msingi, aina ya chord na ugeuzaji ili kupata noti, alama ya chord na sauti.',
        'faq' => [
            [
                'question' => 'Ugeuzaji (inversion) ni nini?',
                'answer' => 'Ni chord ile ile yenye noti tofauti chini kabisa. C major ni C–E–G katika nafasi ya msingi, E–G–C katika ugeuzaji wa kwanza na G–C–E katika ugeuzaji wa pili.',
            ],
            [
                'question' => 'Mstari wa mshazari katika C/E unamaanisha nini?',
                'answer' => 'Herufi iliyo baada ya mstari wa mshazari ni noti ya chini kabisa. C/E ni chord ya C major yenye E chini, yaani ugeuzaji wake wa kwanza.',
            ],
            [
                'question' => 'Kwa nini kitufe cheusi huitwa D♭ katika chord moja na C♯ katika nyingine?',
                'answer' => 'Ni kitufe kile kile. Jina hutegemea chord, kwa sababu kila noti ya chord hutumia herufi yake. Kitafuta huchagua jina la noti ya msingi linalohitaji sharp na flat chache zaidi.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Kibodi ya piano',
            'inversion_missing' => 'Chord hii haina ugeuzaji wa 3 hapa, kwa hivyo ugeuzaji wa 2 umeonyeshwa.',
            'play_chord' => 'Piga chord',
            'play_notes' => 'Noti moja baada ya nyingine',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Kitafuta Skeli za Piano',
        'title' => 'Kitafuta Skeli za Piano - Skeli, Noti na Vidole',
        'description' => 'Tazama vitufe, noti na namba za vidole vya skeli za major, minor, pentatonic, blues na modal kwenye piano, na usikie kila moja ikipigwa.',
        'faq' => [
            [
                'question' => 'Namba za vidole zinamaanisha nini?',
                'answer' => 'Mikono yote miwili huhesabu kuanzia kidole gumba: 1 ni kidole gumba, 2 kidole cha shahada, 3 kidole cha kati, 4 kidole cha pete na 5 kidole kidogo.',
            ],
            [
                'question' => 'Je, hii ndiyo njia pekee sahihi ya kutumia vidole?',
                'answer' => 'Hapana. Ni mpangilio wa vidole unaofundishwa sana kwa oktava moja ya kupanda; upige kinyume ili kushuka. Walimu na vitabu hutofautiana kuhusu baadhi ya skeli, na mfululizo mrefu hubadilisha kidole kwenye noti ya juu.',
            ],
            [
                'question' => 'Kuna tofauti gani kati ya skeli za minor?',
                'answer' => 'Natural minor hutumia noti za saini yake ya ufunguo. Harmonic minor huinua noti ya 7. Melodic minor huinua noti ya 6 na ya 7; kimapokeo hupigwa hivyo wakati wa kupanda na kama natural minor wakati wa kushuka. Hapa inapigwa vivyo hivyo pande zote mbili.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Kibodi ya piano',
            'notes' => 'Noti',
            'degrees' => 'Daraja',
            'finger_numbers' => '1 ni kidole gumba na 5 ni kidole kidogo.',
            'no_fingering' => 'Mpangilio wa vidole unaonyeshwa kwa skeli ya major, natural minor na harmonic minor.',
            'play_scale' => 'Cheza skeli',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Mkufunzi wa Noti za Piano',
        'title' => 'Mkufunzi wa Noti za Piano - Jizoeze Kusoma Muziki wa Karatasi',
        'description' => 'Jifunze kusoma noti za piano. Tazama noti kwenye mstari wa treble au bass, bonyeza kitufe chake na ufuatilie usahihi na mfululizo wako.',
        'faq' => [
            [
                'question' => 'Alama huhesabiwaje?',
                'answer' => 'Jaribio lako la kwanza tu kwa kila noti ndilo linalohesabiwa. Kutumia kidokezo huhesabiwa kama kosa, na kuruka noti hakubadilishi alama.',
            ],
            [
                'question' => 'Je, oktava ni muhimu?',
                'answer' => 'Ndiyo. Kila nafasi kwenye mistari ni kitufe kimoja halisi, kwa hiyo herufi sahihi katika oktava nyingine huhesabiwa kuwa kosa. Kila C kwenye kibodi imewekewa jina ili kukusaidia kupata njia.',
            ],
            [
                'question' => 'Naweza kujibu kwenye piano yangu mwenyewe?',
                'answer' => 'Ndiyo, kwa piano ya dijitali iliyounganishwa kupitia MIDI kwenye kivinjari kinachoiunga mkono, kama Chrome, Edge au Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Kibodi ya piano',
            'staff' => 'Mistari yenye noti moja ya kusoma',
            'prompt' => 'Hii ni kitufe gani?',
            'correct_answer' => 'Sahihi, ni :note',
            'wrong_answer' => 'Hiyo ilikuwa :note. Jaribu tena.',
            'score' => 'Jaribio la kwanza',
            'accuracy' => 'Usahihi',
            'streak' => 'Mfululizo',
            'best_streak' => 'Mfululizo bora',
            'hint' => 'Onyesha kitufe',
            'skip' => 'Ruka',
            'reset' => 'Anza upya',
            'connect_midi' => 'Unganisha kibodi ya MIDI',
            'midi_connected' => 'Imeunganishwa: :name',
            'midi_none' => 'Hakuna kibodi ya MIDI iliyopatikana. Chomeka moja nayo itaunganishwa yenyewe.',
            'midi_denied' => 'Kivinjari kimezuia ufikiaji wa MIDI. Uruhusu kwenye mipangilio ya tovuti kisha ujaribu tena.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronome',
        'title' => 'Metronome Mtandaoni - Mlio wa BPM Bila Malipo na Tap Tempo',
        'description' => 'Dumisha mwendo thabiti kwa metronome ya mtandaoni kuanzia BPM 30 hadi 250, yenye mdundo wa kwanza uliosisitizwa, mgawanyo wa midundo na tap tempo.',
        'faq' => [
            [
                'question' => 'BPM inamaanisha nini?',
                'answer' => 'Midundo kwa dakika (beats per minute). Kwa BPM 60 kuna mdundo mmoja kila sekunde, na kwa BPM 120 miwili.',
            ],
            [
                'question' => 'Nitajuaje tempo ya wimbo?',
                'answer' => 'Bonyeza Tap kwenye kila mdundo. Baada ya mibonyezo michache metronome huonyesha tempo ya wastani. Subiri sekunde mbili ili kuanza upya.',
            ],
            [
                'question' => 'Nijizoeze kwa tempo gani?',
                'answer' => 'Anza kwa kasi ambayo hufanyi makosa, hata ikiwa inaonekana polepole. Iongeze kwa BPM 2 hadi 5 ukishaweza kucheza kipande hicho vizuri mara kadhaa mfululizo.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'BPM 1 polepole zaidi',
            'faster' => 'BPM 1 haraka zaidi',
            'start' => 'Anza',
            'stop' => 'Simamisha',
            'tap' => 'Gusa tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Kikokotoo cha Asilimia',
        'title' => 'Kikokotoo cha Asilimia - Asilimia ya Nambari, Ongezeko na Punguzo',
        'description' => 'Pata asilimia ya nambari, nambari moja ni asilimia ngapi ya nyingine, mabadiliko ya asilimia, au bei baada ya punguzo au ongezeko.',
        'faq' => [
            [
                'question' => 'Ninawezaje kukokotoa asilimia ya nambari?',
                'answer' => 'Zidisha nambari kwa asilimia kisha ugawanye kwa 100. Asilimia 20 ya 150 ni 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Ninawezaje kukokotoa asilimia ya ongezeko?',
                'answer' => 'Toa nambari ya zamani kutoka kwa mpya, gawanya kwa nambari ya zamani kisha zidisha kwa 100. Kutoka 80 hadi 100 ni (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Kwa nini ongezeko la 20% likifuatiwa na punguzo la 20% halirudi kwenye nambari ya mwanzo?',
                'answer' => 'Kila asilimia huchukuliwa kutoka nambari tofauti. 100 pamoja na 20% ni 120, na 20% ya 120 ni 24, kwa hiyo unaishia 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Asilimia',
            'number' => 'Nambari',
            'part' => 'Sehemu',
            'whole' => 'Jumla kamili',
            'from_value' => 'Nambari ya zamani',
            'to_value' => 'Nambari mpya',
        ],
        'labels' => [
            'result' => 'Matokeo',
            'remaining' => 'Kinachobaki',
            'increase' => 'Ongezeko',
            'decrease' => 'Punguzo',
            'difference' => 'Tofauti',
            'added' => 'Kilichoongezwa',
            'saved' => 'Kilichopunguzwa',
            'percent' => 'Asilimia',
            'number' => 'Nambari',
            'part' => 'Sehemu',
            'whole' => 'Jumla kamili',
            'from_value' => 'Nambari ya zamani',
            'to_value' => 'Nambari mpya',
            'formula' => 'Fomula',
            'whole_required' => 'Jumla kamili haiwezi kuwa 0',
            'from_required' => 'Nambari ya zamani haiwezi kuwa 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Kikokotoo cha Umri',
        'title' => 'Kikokotoo cha Umri - Umri Kamili kwa Miaka, Miezi na Siku',
        'description' => 'Pata umri wako kamili kwa miaka, miezi na siku kutoka tarehe yako ya kuzaliwa, pamoja na jumla ya siku ulizoishi na muda uliobaki hadi siku yako ya kuzaliwa ijayo.',
        'faq' => [
            [
                'question' => 'Umri unakokotolewaje?',
                'answer' => 'Hukokotoa miaka kamili tangu tarehe ya kuzaliwa, kisha miezi kamili, kisha siku zilizosalia. Miaka mirefu na urefu tofauti wa miezi huzingatiwa.',
            ],
            [
                'question' => 'Je, naweza kupata umri wangu katika tarehe nyingine?',
                'answer' => 'Ndiyo. Badilisha tarehe ya pili iwe siku yoyote baada ya tarehe ya kuzaliwa, iwe ya zamani au ya baadaye.',
            ],
            [
                'question' => 'Vipi kama nilizaliwa tarehe 29 Februari?',
                'answer' => 'Katika miaka isiyo na tarehe 29 Februari, kikokotoo hiki huhesabu siku yako ya kuzaliwa kuwa tarehe 28 Februari.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Tarehe ya kuzaliwa',
            'on_date' => 'Umri katika tarehe hii',
        ],
        'labels' => [
            'age' => 'Umri',
            'next_birthday' => 'Muda hadi siku ya kuzaliwa ijayo',
            'born_on' => 'Alizaliwa tarehe',
            'total_months' => 'Jumla ya miezi',
            'total_weeks' => 'Jumla ya wiki',
            'total_days' => 'Jumla ya siku',
            'total_hours' => 'Jumla ya saa',
            'next_age' => 'Umri siku ya kuzaliwa ijayo',
            'date_required' => 'Weka tarehe zote mbili',
            'birth_after' => 'Tarehe ya kuzaliwa lazima iwe kabla ya tarehe nyingine',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Kikokotoo cha BMI',
        'title' => 'Kikokotoo cha BMI - Kiashiria cha Uzito wa Mwili kwa kg au lb',
        'description' => 'Kokotoa kiashiria cha uzito wa mwili (BMI) kutoka kwa urefu na uzito, uone kundi lako na upate kiwango cha uzito wenye afya kwa urefu wako.',
        'faq' => [
            [
                'question' => 'BMI hukokotolewaje?',
                'answer' => 'BMI ni uzito wako kwa kilogramu ukigawanywa kwa mraba wa urefu wako kwa mita. Kwa kilo 65 na mita 1.70 ni 65 ÷ (1.70 × 1.70) = 22.5.',
            ],
            [
                'question' => 'Nichague makundi yapi?',
                'answer' => 'Makundi ya WHO hutumika kimataifa. Ya Asia-Pasifiki huanza uzito kupita kiasi kuanzia 23 na unene kuanzia 25, kwa sababu hatari za kiafya huonekana katika BMI ya chini zaidi kwa watu wengi wa Asia.',
            ],
            [
                'question' => 'Je, BMI ni sahihi kwa kila mtu?',
                'answer' => 'Hapana. Haiwezi kutofautisha misuli na mafuta, kwa hivyo inaweza kupotosha kwa wanariadha na wazee. Haikusudiwi kwa ujauzito, na watoto wanahitaji chati kulingana na umri na jinsia yao. Daktari anaweza kutathmini afya yako ipasavyo.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Urefu (cm)',
            'weight_kg' => 'Uzito (kg)',
            'height_ft' => 'Urefu (futi)',
            'height_in' => 'Urefu (inchi)',
            'weight_lb' => 'Uzito (pauni)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Kiwango cha uzito wenye afya',
            'for_your_height' => 'kwa urefu wako',
            'underweight' => 'Uzito pungufu',
            'healthy' => 'Uzito wenye afya',
            'overweight' => 'Uzito kupita kiasi',
            'obese' => 'Unene',
            'size_required' => 'Weka urefu na uzito wako',
            'height_unlikely' => 'Kagua urefu. Unapaswa kuwa kati ya cm 50 na 300',
            'note' => 'Kwa watu wazima pekee. BMI ni kipimo cha awali cha uchunguzi, si utambuzi wa ugonjwa.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Kikata Picha',
        'title' => 'Kata Picha Mtandaoni - Kikata Picha Bila Malipo',
        'description' => 'Kata picha ya JPG, PNG au WebP kwa kuburuta kisanduku, kwa uwiano maalum kama mraba, 16:9 na 4:5 au ukubwa kamili kwa pikseli. Hufanya kazi kwenye kivinjari chako.',
        'faq' => [
            [
                'question' => 'Nitakataje kwa ukubwa kamili?',
                'answer' => 'Andika upana na urefu kwa pikseli, kisha buruta kisanduku hadi sehemu unayotaka kuiweka.',
            ],
            [
                'question' => 'Je, kukata picha kunapunguza ubora?',
                'answer' => 'Sehemu unayoiweka haibadilishwi ukubwa. PNG hubaki bila kupoteza ubora, huku JPG au WebP ikihifadhiwa tena kwa ubora wa juu.',
            ],
            [
                'question' => 'Je, picha yangu inapakiwa?',
                'answer' => 'Hapana. Picha inakatwa kwenye kivinjari chako na haiondoki kwenye kifaa chako.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Eneo la kukata: liburute au tumia vitufe vya mishale kulisogeza',
            'unsupported' => 'Kivinjari chako hakiwezi kufungua picha hii. Jaribu faili ya PNG, JPG, GIF au WebP',
            'original_size' => 'ilikuwa :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Kitengeneza Nenosiri',
        'title' => 'Kitengeneza Nenosiri Imara - Nasibu na Salama',
        'description' => 'Tengeneza manenosiri imara ya nasibu. Chagua urefu na kama utatumia herufi kubwa, herufi ndogo, nambari na alama. Hutengenezwa kwenye kivinjari chako.',
        'faq' => [
            [
                'question' => 'Nenosiri liwe na urefu gani?',
                'answer' => 'Tumia angalau herufi 12, na 16 au zaidi kwa akaunti muhimu. Urefu wa ziada huongeza nguvu kuliko alama za ziada.',
            ],
            [
                'question' => 'Je, manenosiri haya ni salama kutumia?',
                'answer' => 'Ndiyo. Hutoka kwenye kitengeneza nasibu cha kriptografia cha kivinjari chako na hayatumwi wala kuhifadhiwa. Hifadhi unalotumia kwenye kidhibiti cha manenosiri.',
            ],
            [
                'question' => 'Herufi zinazofanana ni zipi?',
                'answer' => 'Herufi zinazochanganywa kwa urahisi: I, l na 1, pamoja na O, o na 0. Ziache nje ikiwa mtu atalisoma au kuliandika nenosiri kwa mkono.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Washa angalau aina moja ya herufi',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Kitengeneza Lorem Ipsum',
        'title' => 'Kitengeneza Lorem Ipsum - Maandishi ya Kujaza Nafasi',
        'description' => 'Tengeneza maandishi ya kujaza nafasi ya lorem ipsum kwa aya, sentensi au maneno, kama maandishi matupu au pamoja na vitambulisho vya aya vya HTML.',
        'faq' => [
            [
                'question' => 'Lorem ipsum ni nini?',
                'answer' => 'Kilatini kilichochanganywa kinachotumika kujaza mpangilio kabla maandishi halisi hayajawa tayari. Kinatokana na kazi ya Cicero ya mwaka 45 KK.',
            ],
            [
                'question' => 'Kwa nini tusitumie maandishi halisi?',
                'answer' => 'Maandishi yanayosomeka huvuta usikivu kwenye maana yake. Maandishi ya kujaza nafasi huwawezesha watu kutathmini mpangilio, fonti na nafasi.',
            ],
            [
                'question' => 'Naweza kuyapata kama HTML?',
                'answer' => 'Ndiyo. Washa chaguo la vitambulisho vya HTML ili kuweka kila aya ndani ya vitambulisho vya <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Kikagua Tofauti za Maandishi',
        'title' => 'Tofauti za Maandishi - Linganisha Maandishi Mawili Mtandaoni',
        'description' => 'Linganisha maandishi mawili na uone yaliyoongezwa, yaliyoondolewa au yaliyobadilishwa, mstari kwa mstari na neno kwa neno. Maandishi yako yanabaki kwenye kivinjari chako.',
        'faq' => [
            [
                'question' => 'Rangi zina maana gani?',
                'answer' => 'Mistari myekundu iko kwenye maandishi asili pekee na mistari ya kijani iko kwenye maandishi yaliyobadilishwa pekee. Maneno yanayotofautiana ndani ya mstari yanaangaziwa zaidi.',
            ],
            [
                'question' => 'Naweza kupuuza nafasi au herufi kubwa?',
                'answer' => 'Ndiyo. Washa Puuza nafasi au Puuza herufi kubwa na ndogo, na mistari inayotofautiana kwa njia hiyo pekee huhesabiwa kuwa sawa.',
            ],
            [
                'question' => 'Nakili inanipa nini?',
                'answer' => 'Unified diff, muundo unaotumiwa na Git na zana za patch, ikiwa na − kwa mistari iliyoondolewa na + kwa iliyoongezwa.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Bandika toleo la kwanza hapa',
            'placeholder_changed' => 'Bandika toleo la pili hapa',
            'empty' => 'Bandika matoleo mawili ya maandishi ili kuona tofauti.',
            'identical' => 'Maandishi ni sawa',
            'added' => 'Mistari iliyoongezwa: :count',
            'removed' => 'Mistari iliyoondolewa: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Kijaribu cha Regex',
        'title' => 'Kijaribu cha Regex - Jaribu Maonyesho Sanifu (Regular Expressions) Mtandaoni',
        'description' => 'Jaribu regular expression dhidi ya maandishi yako. Tazama kila kinacholingana kikiwa kimeangaziwa pamoja na nafasi yake na vikundi, na hakiki ubadilishaji.',
        'faq' => [
            [
                'question' => 'Inatumia sintaksia gani ya regex?',
                'answer' => 'JavaScript, kama inavyoendeshwa na kivinjari chako. Mifumo mingi hufanya kazi vivyo hivyo katika PHP, Python na Java, lakini baadhi ya vipengele hutofautiana, kama vile lookbehind na vikundi vyenye majina.',
            ],
            [
                'question' => 'Ninawezaje kutumia vikundi katika ubadilishaji?',
                'answer' => 'Andika $1 kwa kikundi cha kwanza, $2 kwa cha pili, $<name> kwa kikundi chenye jina na $& kwa mlingano mzima.',
            ],
            [
                'question' => 'Kwa nini inasema mfumo wangu unachukua muda mrefu sana?',
                'answer' => 'Marudio yaliyoundwa ndani ya mengine kama (a+)+ yanaweza kufanya injini ijaribu mchanganyiko mwingi mno. Jaribio husimama baada ya sekunde 2 ili ukurasa usigande.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'mfano: (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Bandika maandishi ya kutafuta',
            'placeholder_replacement' => 'mfano: $1',
            'hint_pattern' => 'Bila mikwaju pembeni. Weka flags hapo juu.',
            'hint_replacement' => 'Si lazima. Jaza ili uone maandishi baada ya kubadilisha.',
            'empty' => 'Weka mfumo ili uone vinavyolingana.',
            'match_count' => 'Vinavyolingana: :count',
            'replaced' => 'Baada ya kubadilisha',
            'too_slow' => 'Mfumo huu unachukua muda mrefu sana. Urahisishe, kwa mfano kwa kuondoa marudio yaliyoundwa ndani ya mengine.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Kipunguza Ukubwa wa HTML, CSS & JavaScript',
        'title' => 'Kipunguza Ukubwa wa HTML, CSS & JS - Punguza Msimbo Mtandaoni',
        'description' => 'Ondoa maoni na nafasi zisizo za lazima kutoka kwa HTML, CSS au JavaScript ili kurasa zipakie haraka. Msimbo huchakatwa kwenye kivinjari chako.',
        'faq' => [
            [
                'question' => 'Je, kupunguza ukubwa kunabadilisha jinsi msimbo wangu unavyofanya kazi?',
                'answer' => 'Hapana. Zana hii huondoa tu maoni na nafasi tupu ambazo vivinjari huzipuuza. Haibadilishi majina ya vigeu wala kuandika upya msimbo wako.',
            ],
            [
                'question' => 'Je, naweza kurudisha msimbo uliopunguzwa kuwa msimbo unaosomeka?',
                'answer' => 'Ndiyo, tumia Code Beautifier kuongeza mistari mipya na nafasi za ukingoni tena. Maoni yameondoka moja kwa moja, kwa hiyo hifadhi faili yako asili.',
            ],
            [
                'question' => 'Kwa nini matokeo ya JavaScript ni makubwa kuliko ya vipunguzaji vingine?',
                'answer' => 'Zana za ujenzi kama Terser pia hufupisha majina ya vigeu na kuandika upya semi. Hilo huokoa zaidi, lakini linaweza kuharibu msimbo unaotegemea majina.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'JavaScript hii ina hitilafu ya sintaksia',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Kipangilia YAML',
        'title' => 'Kipangilia na Kikagua YAML - Rekebisha Nafasi za Ukingoni Mtandaoni',
        'description' => 'Panga YAML kwa nafasi za ukingoni zinazofanana, ikague kwa makosa na upange funguo zake. Maoni, nukuu na nambari hubaki kama ulivyoandika.',
        'faq' => [
            [
                'question' => 'Je, maoni yangu yanahifadhiwa?',
                'answer' => 'Ndiyo. Maoni hubaki karibu na ufunguo au thamani yanakohusika. Mistari tupu huondolewa.',
            ],
            [
                'question' => 'Je, kupanga kunabadilisha thamani zangu?',
                'answer' => 'Hapana. Thamani kama 1.10, yes na 0o14 huandikwa kama ulivyoziandika, na maandishi yaliyo kwenye nukuu hubaki hivyo.',
            ],
            [
                'question' => 'Kwa nini YAML haikubali tab?',
                'answer' => 'Kiwango cha YAML huruhusu nafasi tu kwa ajili ya uingizaji. Badilisha kila tab kwa nafasi, kisha panga tena.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML si sahihi',
            'comments_removed' => 'Maoni hayakuweza kuhifadhiwa katika faili hii',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Kieleza Semi za Cron',
        'title' => 'Kieleza Semi za Cron - Maana na Nyakati za Utekelezaji Zijazo',
        'description' => 'Bandika ratiba ya cron uone maana ya kila sehemu na nyakati zijazo itakapotekelezwa kwenye saa za eneo lako.',
        'faq' => [
            [
                'question' => 'Sehemu tano zina maana gani?',
                'answer' => 'Kutoka kushoto kwenda kulia: dakika, saa, siku ya mwezi, mwezi na siku ya wiki. Nyota humaanisha kila thamani.',
            ],
            [
                'question' => '*/15 inamaanisha nini?',
                'answer' => 'Kila vipimo 15, kuanzia thamani ya chini kabisa. Kwenye sehemu ya dakika inamaanisha dakika 0, 15, 30 na 45 baada ya saa.',
            ],
            [
                'question' => 'Kwa nini kazi yangu inaendeshwa siku nisizotarajia?',
                'answer' => 'Ukiweka siku ya mwezi na siku ya wiki zote mbili, cron huendesha pale mojawapo inapolingana, si tu pale zote mbili zinapolingana.',
            ],
        ],
        'labels' => [
            'minute' => 'Dakika',
            'hour' => 'Saa',
            'day' => 'Siku ya mwezi',
            'month' => 'Mwezi',
            'weekday' => 'Siku ya wiki',
            'every_minute' => 'kila dakika',
            'every_hour' => 'kila saa',
            'every_day' => 'kila siku',
            'every_month' => 'kila mwezi',
            'every_weekday' => 'kila siku ya wiki',
            'either_day' => 'Hutekelezwa pale siku ya mwezi au siku ya wiki inapolingana.',
            'next_runs' => 'Utekelezaji unaofuata',
            'never' => 'Ratiba hii haitekelezwi kamwe, kwa sababu tarehe hiyo haipo.',
            'five_fields' => 'Ratiba ya cron inahitaji sehemu 5: ":line"',
            'seconds_field' => 'Hii inaonekana kama ratiba yenye sehemu ya sekunde. Ondoa sehemu ya kwanza na utumie sehemu 5: ":line"',
            'invalid_field' => 'Sehemu ya :field: ":value" si sahihi',
        ],
    ],

    'html-entities' => [
        'name' => 'Kisimbaji na Kisimbuaji cha HTML Entity',
        'title' => 'Kisimbaji na Kisimbuaji cha HTML Entity - Escape HTML Mtandaoni',
        'description' => 'Badilisha herufi kama <, > na & kuwa HTML entities ili zionekane kama maandishi, au rudisha entities kuwa herufi za kawaida.',
        'faq' => [
            [
                'question' => 'Ni lini ninahitaji kusimba HTML?',
                'answer' => 'Unapotaka ukurasa uonyeshe msimbo au herufi maalum kama maandishi. Bila kusimba, kivinjari husoma <b> kama tagi badala ya kuionyesha.',
            ],
            [
                'question' => 'Ni herufi zipi husimbwa kila wakati?',
                'answer' => 'Tano zenye maana katika HTML: &, <, >, " na \'. Washa chaguo la kusimba pia herufi zenye alama, alama maalum na emoji.',
            ],
            [
                'question' => 'Je, kusimba kunafanya data ya mtumiaji kuwa salama?',
                'answer' => 'Ni salama kwa maandishi kati ya tagi na ndani ya sifa zilizo kwenye nukuu. Haitoshi ndani ya skripti, mitindo au viungo, kwa hiyo tumia escaping ya framework yako huko.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Ondoa Mistari Iliyorudiwa',
        'title' => 'Ondoa Mistari Iliyorudiwa Mtandaoni - Safisha Orodha',
        'description' => 'Futa mistari iliyorudiwa kwenye orodha na uweke wa kwanza wa kila mmoja, kwa mpangilio wa awali. Inafaa kwa barua pepe, maneno muhimu na kumbukumbu za log.',
        'faq' => [
            [
                'question' => 'Ni nakala ipi ya mstari huwekwa?',
                'answer' => 'Ya kwanza. Mistari iliyobaki hubaki katika mpangilio uleule.',
            ],
            [
                'question' => 'Kwa nini mistari miwili inayoonekana sawa yote imewekwa?',
                'answer' => 'Huenda inatofautiana kwa herufi kubwa au nafasi. Washa Puuza herufi kubwa/ndogo na Punguza nafasi za mistari ili izingatiwe kuwa sawa.',
            ],
            [
                'question' => 'Je, kuna kikomo cha ukubwa?',
                'answer' => 'Hakuna kikomo maalum. Orodha zenye mamia ya maelfu ya mistari hufanya kazi kwenye kompyuta nyingi, kwa sababu kila kitu hufanyika kwenye kivinjari chako.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Panga Mistari',
        'title' => 'Panga Mistari kwa Alfabeti Mtandaoni - A hadi Z, Urefu, Nasibu',
        'description' => 'Panga orodha kwa alfabeti, igeuze kinyume, ipange kwa urefu wa mstari au ichanganye kwa nasibu.',
        'faq' => [
            [
                'question' => 'Namba hupangwaje?',
                'answer' => 'Ukiwasha Panga namba kwa thamani, "item 2" huja kabla ya "item 10". Izime ili kulinganisha tarakimu moja moja.',
            ],
            [
                'question' => 'Herufi zenye alama hupangwaje?',
                'answer' => 'Kwa alfabeti ya lugha unayotumia tovuti hii, hivyo herufi kama é au ñ huwekwa mahali msomaji mzawa anapotarajia.',
            ],
            [
                'question' => 'Je, naweza kuchanganya orodha zaidi ya mara moja?',
                'answer' => 'Ndiyo. Chagua mpangilio mwingine kisha Changanya tena, au hariri maandishi, ili kupata mpangilio mpya wa nasibu.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Kitengeneza Maandishi ya Mapambo',
        'title' => 'Kitengeneza Maandishi ya Mapambo - Nakili na Bandika Fonti',
        'description' => 'Geuza maandishi ya kawaida kuwa mazito, yenye mlalo, ya maandishi ya mkono, ya gothic na mitindo mingine ya kunakili kwenye wasifu wa mitandao ya kijamii, machapisho na gumzo.',
        'faq' => [
            [
                'question' => 'Je, hizi ni fonti halisi?',
                'answer' => 'Hapana. Ni herufi maalum za Unicode zinazofanana na herufi zenye mtindo, hivyo huhifadhi mwonekano wake popote unapozibandika.',
            ],
            [
                'question' => 'Kwa nini naona visanduku tupu?',
                'answer' => 'Kifaa au programu haina fonti yenye herufi hizo. Jaribu mtindo mwingine, kwani mzito na wenye mlalo hufanya kazi katika maeneo mengi zaidi.',
            ],
            [
                'question' => 'Je, kuna hasara zozote?',
                'answer' => 'Visoma skrini vinaweza kuruka herufi hizi au kuzisoma moja baada ya nyingine, na utafutaji haupati maandishi haya kila wakati. Zitumie kwa mapambo, si kwa taarifa muhimu.',
            ],
        ],
        'labels' => [
            'bold' => 'Herufi nzito',
            'italic' => 'Herufi mlalo',
            'bold_italic' => 'Herufi nzito mlalo',
            'sans_bold' => 'Nzito ya kisasa',
            'sans_italic' => 'Mlalo wa kisasa',
            'script' => 'Maandishi ya mkono',
            'bold_script' => 'Maandishi ya mkono mazito',
            'gothic' => 'Gothic',
            'double_struck' => 'Mstari maradufu',
            'monospace' => 'Taipureta',
            'circled' => 'Duara',
            'squared' => 'Miraba',
            'wide' => 'Pana',
            'strikethrough' => 'Mstari katikati',
            'underline' => 'Mstari chini',
            'upside_down' => 'Juu chini',
            'copy' => 'Nakili',
            'copied' => 'Imenakiliwa!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Kitengeneza Favicon',
        'title' => 'Kitengeneza Favicon - Tengeneza favicon.ico na Aikoni za Programu kutoka kwa Picha',
        'description' => 'Geuza nembo au picha kuwa favicon.ico na saizi zote za aikoni ambazo tovuti inahitaji, pamoja na HTML ya kuziweka.',
        'faq' => [
            [
                'question' => 'Kifurushi kina nini?',
                'answer' => 'ZIP yenye favicon.ico (pikseli 16, 32 na 48), aikoni za PNG kuanzia pikseli 16 hadi 512, aikoni ya Apple touch, web manifest na msimbo wa HTML.',
            ],
            [
                'question' => 'Nianze na picha ya aina gani?',
                'answer' => 'Picha ya mraba ya angalau pikseli 512 × 512 yenye umbo rahisi. Maelezo madogo na maandishi marefu hupotea kwenye pikseli 16.',
            ],
            [
                'question' => 'Kwa nini favicon yangu ya zamani bado inaonekana?',
                'answer' => 'Vivinjari huhifadhi favicon kwa muda mrefu. Fungua ukurasa kwenye dirisha la faragha au futa akiba (cache) ili kuona mpya.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Faili hii haikuweza kusomwa kama picha',
            'small_image' => 'Picha hii ina pikseli :size tu. Aikoni kubwa zaidi zinaweza kuonekana zimefifia, kwa hiyo tumia angalau 512 × 512 ikiwezekana.',
            'html_heading' => 'Weka hii ndani ya <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Gurudumu la Bahati',
        'title' => 'Gurudumu la Bahati - Zungusha Gurudumu Kuchagua Jina Kwa Nasibu',
        'description' => 'Ongeza majina au chaguo, zungusha gurudumu na uliache lichague moja kwa nasibu. Kwa zawadi, madarasa, michezo na maamuzi.',
        'faq' => [
            [
                'question' => 'Je, gurudumu ni la haki?',
                'answer' => 'Ndiyo. Kila chaguo lina nafasi sawa kwenye kila mzunguko. Mshindi huchaguliwa na kitengeneza nasibu salama cha kivinjari chako kabla gurudumu halijaanza kuzunguka.',
            ],
            [
                'question' => 'Je, naweza kumpa chaguo moja nafasi nzuri zaidi?',
                'answer' => 'Ndiyo. Liongeze kwenye mstari zaidi ya mmoja, na kila mstari hupata kipande chake.',
            ],
            [
                'question' => 'Nitachaguaje washindi kadhaa tofauti?',
                'answer' => 'Washa Mshindi aondolewe baada ya kila mzunguko, ili hakuna anayeweza kushinda mara mbili.',
            ],
        ],
        'labels' => [
            'entry' => 'Chaguo :number',
            'entries' => 'Washiriki (mmoja kwa kila mstari)',
            'spin' => 'Zungusha',
            'winner' => 'Mshindi ni',
            'history' => 'Matokeo ya awali',
            'need_two' => 'Ongeza angalau washiriki wawili ili kuzungusha.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Kibadilishaji cha Saa za Kanda',
        'title' => 'Kibadilishaji cha Saa za Kanda - Linganisha Saa Duniani Kote',
        'description' => 'Badilisha tarehe na saa hadi kanda nyingine ya saa na uone saa ni ngapi katika miji mikuu. Saa za majira ya joto zimejumuishwa.',
        'faq' => [
            [
                'question' => 'Je, saa za majira ya joto (daylight saving) zinazingatiwa?',
                'answer' => 'Ndiyo. Kibadilishaji hutumia kanuni zinazotumika katika kila jiji katika tarehe uliyochagua, si za leo.',
            ],
            [
                'question' => 'UTC ni nini?',
                'answer' => 'Coordinated Universal Time, kiwango ambacho kanda zote za saa hupimwa kutoka kwake. UTC+7 ni saa 7 mbele yake.',
            ],
            [
                'question' => 'Jiji langu halimo kwenye orodha. Nichague lipi?',
                'answer' => 'Chagua jiji lililo katika kanda hiyo hiyo ya saa. Kwa nchi nyingi, mji mkuu au jiji kubwa zaidi linafaa.',
            ],
        ],
        'fields' => [
            'date' => 'Tarehe',
            'time' => 'Saa',
        ],
        'labels' => [
            'difference' => 'Tofauti ya saa',
            'ahead' => ':city iko mbele kwa :hours',
            'behind' => ':city iko nyuma kwa :hours',
            'same_time' => 'Saa sawa',
            'skipped' => 'Saa zinasogezwa mbele wakati huu, kwa hiyo saa hii haipo katika kanda ya kwanza ya saa. Saa halali inayofuata imetumika.',
            'date_required' => 'Weka tarehe na saa',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Kikokotoo cha VAT',
        'title' => 'Kikokotoo cha VAT - Ongeza au Ondoa VAT na GST',
        'description' => 'Ongeza VAT kwenye bei, au pata bei halisi na kodi katika bei ambayo tayari inajumuisha VAT. Inafanya kazi na kiwango chochote, ikiwemo GST na kodi ya mauzo.',
        'faq' => [
            [
                'question' => 'Nitaondoaje VAT kwenye bei?',
                'answer' => 'Gawanya bei kwa 1 ongeza kiwango. Kwa VAT ya 20%, 120 ÷ 1.20 = 100, kwa hiyo VAT ni 20.',
            ],
            [
                'question' => 'Kwa nini siwezi kutoa tu 20% kutoka jumla?',
                'answer' => 'Kwa sababu VAT ni 20% ya bei halisi, si ya jumla. 20% ya 120 ni 24, lakini VAT iliyomo ni 20 tu.',
            ],
            [
                'question' => 'Nitumie kiwango gani?',
                'answer' => 'Viwango hutegemea nchi na bidhaa. Angalia kiwango cha sasa kwa mamlaka yako ya kodi.',
            ],
        ],
        'fields' => [
            'price' => 'Bei',
            'vat_rate' => 'Kiwango cha VAT',
        ],
        'labels' => [
            'net' => 'Bei bila VAT',
            'vat' => 'VAT',
            'gross' => 'Bei pamoja na VAT',
            'price_required' => 'Weka bei',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Kikokotoo cha Mshahara wa Vietnam',
        'title' => 'Kikokotoo cha Mshahara Ghafi hadi Halisi Vietnam 2027',
        'description' => 'Badilisha mshahara wa Vietnam kutoka ghafi hadi halisi au halisi hadi ghafi, kwa viwango vya bima vya 2027, makato ya familia na kodi ya mapato ya kibinafsi.',
        'faq' => [
            [
                'question' => 'Mshahara halisi unakokotolewaje nchini Vietnam?',
                'answer' => 'Mshahara halisi ni mshahara ghafi ukitoa bima ya lazima (10.5%) na kodi ya mapato ya kibinafsi. Kodi hutozwa kwenye kiasi kinachobaki baada ya bima na makato ya familia.',
            ],
            [
                'question' => 'Makato ya familia ni yapi?',
                'answer' => 'VND milioni 15.5 kwa mwezi kwa ajili yako mwenyewe na VND milioni 6.2 kwa kila mtegemezi aliyesajiliwa.',
            ],
            [
                'question' => 'Mshahara wa bima ni nini?',
                'answer' => 'Mshahara ambao kampuni yako huutangaza kwa bima ya jamii. Ikiwa ni chini ya mshahara wako ghafi, uingize. Acha 0 ili kutumia mshahara kamili.',
            ],
        ],
        'fields' => [
            'salary' => 'Mshahara wa kila mwezi (VND)',
            'dependents' => 'Idadi ya wategemezi',
            'insurance_salary' => 'Mshahara wa bima (VND, 0 = mshahara kamili)',
        ],
        'labels' => [
            'gross' => 'Mshahara ghafi',
            'net' => 'Mshahara halisi',
            'insurance' => 'Bima',
            'social' => 'Bima ya jamii',
            'health' => 'Bima ya afya',
            'unemployment' => 'Bima ya ukosefu wa ajira',
            'income' => 'Mapato kabla ya kodi',
            'personal_deduction' => 'Kato la kibinafsi',
            'dependents_deduction' => 'Kato la wategemezi',
            'taxable' => 'Mapato yanayotozwa kodi',
            'tax' => 'Kodi ya mapato ya kibinafsi',
            'note' => 'Makadirio kwa wakazi wa kodi wenye mkataba wa kazi wa miezi 3 au zaidi, kwa kutumia kanuni zinazotumika kuanzia 1 Januari 2027. Posho zisizotozwa kodi hazijajumuishwa.',
            'salary_required' => 'Weka mshahara',
            'salary_too_high' => 'Mshahara huu ni mkubwa mno kukokotoa',
            'insurance_too_high' => 'Mshahara wa bima ni mkubwa mno kwa mshahara huu',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Kikokotoo cha Bakshishi',
        'title' => 'Kikokotoo cha Bakshishi - Gawanya Bili pamoja na Bakshishi',
        'description' => 'Kokotoa bakshishi ya bili na kiasi anacholipa kila mtu mnapogawana.',
        'faq' => [
            [
                'question' => 'Nitoe bakshishi kiasi gani?',
                'answer' => 'Inategemea nchi. Nchini Marekani 15% hadi 20% ni kawaida kwenye migahawa, ilhali katika nchi nyingi nyingine huduma hujumuishwa au kiasi kidogo kinatosha.',
            ],
            [
                'question' => 'Nitoe bakshishi kwa kiasi cha kabla au baada ya kodi?',
                'answer' => 'Yoyote ni sawa. Kiasi cha kabla ya kodi ndicho chaguo la kawaida na hutoa bakshishi ndogo kidogo.',
            ],
            [
                'question' => 'Kuzungusha juu hufanya nini?',
                'answer' => 'Kila sehemu hupanda hadi kiasi kizima kinachofuata, na ziada huongezwa kwenye bakshishi.',
            ],
        ],
        'fields' => [
            'bill' => 'Bili',
            'tip_percent' => 'Bakshishi',
            'people' => 'Idadi ya watu',
        ],
        'labels' => [
            'per_person' => 'Kila mtu analipa',
            'tip' => 'Bakshishi',
            'bill' => 'Bili',
            'total' => 'Jumla pamoja na bakshishi',
            'people' => 'Watu',
            'tip_per_person' => 'Bakshishi kwa kila mtu',
            'bill_required' => 'Weka kiasi cha bili',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Kikokotoo cha GPA',
        'title' => 'Kikokotoo cha GPA - Wastani wa Alama kwa Vipimo vya Masomo',
        'description' => 'Kokotoa wastani wa alama zako kutoka kwa alama za herufi kwenye kipimo cha 4.0, au wastani wa uzito wa alama za namba kwenye kipimo chochote.',
        'faq' => [
            [
                'question' => 'GPA huhesabiwaje?',
                'answer' => 'Zidisha pointi za kila alama kwa vipimo vya somo (credits), jumlisha matokeo kisha ugawanye kwa jumla ya vipimo.',
            ],
            [
                'question' => 'Kila herufi ina pointi ngapi?',
                'answer' => 'A ni 4, B ni 3, C ni 2, D ni 1 na F ni 0. Alama ya plus huongeza 0.3 na minus hupunguza 0.3, lakini A+ pia huhesabiwa kama 4.',
            ],
            [
                'question' => 'Je, naweza kuitumia kwa alama za 10, 20 au 100?',
                'answer' => 'Ndiyo. Chagua alama za namba na uweke kila alama kwenye kipimo kilekile. Matokeo pia yatakuwa kwenye kipimo hicho.',
            ],
        ],
        'labels' => [
            'course' => 'Somo',
            'credits' => 'Vipimo (credits)',
            'grade' => 'Alama',
            'add' => 'Ongeza somo',
            'remove' => 'Ondoa somo',
            'gpa' => 'GPA',
            'average' => 'Wastani',
            'total_credits' => 'Jumla ya vipimo',
            'empty' => 'Chagua alama kwa angalau somo moja.',
        ],
    ],

    'online-timer' => [
        'name' => 'Kipima Muda Mtandaoni',
        'title' => 'Kipima Muda Mtandaoni, Saa ya Kupima Muda na Pomodoro - Bila Malipo na Sauti',
        'description' => 'Kipima muda cha kuhesabu kinyume chenye sauti, saa ya kupima muda yenye raundi na kipima muda cha Pomodoro kwa kazi yenye umakini, vyote katika ukurasa mmoja.',
        'faq' => [
            [
                'question' => 'Je, kipima muda huendelea kufanya kazi katika kichupo kingine?',
                'answer' => 'Ndiyo. Huendelea kuhesabu na bado hulia unapotumia vichupo vingine, na muda uliobaki huonekana kwenye kichwa cha kichupo. Usifunge kichupo wala usiruhusu kompyuta ilale.',
            ],
            [
                'question' => 'Kwa nini sisikii sauti?',
                'answer' => 'Hakikisha Sauti imewashwa, kichupo hakijazimwa sauti na sauti imepandishwa. Kwenye simu, zima pia hali ya kimya.',
            ],
            [
                'question' => 'Mbinu ya Pomodoro ni nini?',
                'answer' => 'Unafanya kazi kwa dakika 25, kisha unapumzika dakika 5. Baada ya vipindi vinne unapumzika kwa muda mrefu zaidi wa dakika 15.',
            ],
        ],
        'labels' => [
            'hours' => 'Saa',
            'minutes' => 'Dakika',
            'seconds' => 'Sekunde',
            'minutes_short' => 'dak',
            'start' => 'Anza',
            'pause' => 'Sitisha',
            'lap' => 'Raundi',
            'skip' => 'Ruka',
            'finished' => 'Muda umekwisha!',
            'focus' => 'Umakini',
            'short_break' => 'Mapumziko mafupi',
            'long_break' => 'Mapumziko marefu',
            'sessions' => 'Vipindi vilivyokamilika',
            'lap_time' => 'Muda wa mzunguko',
            'total_time' => 'Jumla ya muda',
        ],
    ],
];

<?php

return [
    'json-formatter' => [
        'name' => 'JSON formázó',
        'title' => 'JSON formázó és validátor online',
        'description' => 'Formázza, ellenőrizze, tömörítse és rendezze a JSON-t. A hibák pontos sort és oszlopot jeleznek.',
        'faq' => [
            [
                'question' => 'Elküldi a rendszer a JSON-men a szerverre?',
                'answer' => 'Nem. A formázás és az ellenőrzés teljes egészében a böngészőjében fut le.',
            ],
            [
                'question' => 'Lehet a JSON-t is tömöríteni?',
                'answer' => 'Igen. Állítsa a Mód beállítást Tömörítés értékre, hogy eltávolítsa az összes szóközt és sortörést.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen JSON',
            'location' => 'sor: :line, oszlop: :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON megjelenítő',
        'title' => 'JSON megjelenítő online – a JSON fa nézetben',
        'description' => 'Összecsukható fa formájában jeleníti meg a JSON-t. Keressen kulcsokban és értékekben, és másolja ki bármely csomópont elérési útvonalát.',
        'faq' => [
            [
                'question' => 'Elküldi a rendszer a JSON-men a szerverre?',
                'answer' => 'Nem. A JSON feldolgozása és fává alakítása teljes egészében a böngészőjében történik.',
            ],
            [
                'question' => 'Hogyan kapom meg egy érték elérési útvonalát?',
                'answer' => 'Kattintson a fa bármely sorára. Az útvonala, például $.users[0].name, a fa alatt jelenik meg, mellette a másolás gombbal.',
            ],
            [
                'question' => 'Meg tud nyitni nagy fájlokat?',
                'answer' => 'Igen. Kezdetben csak a felső szinteket rajzolja ki, a mélyebb szinteket pedig akkor, amikor kinyitja őket, így a nagy dokumentumok is gyorsak maradnak.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen JSON',
            'location' => 'sor: :line, oszlop: :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML formázó',
        'title' => 'XML formázó és szépítő online',
        'description' => 'XML formázása és ellenőrzése a választott behúzással.',
        'faq' => [
            [
                'question' => 'Ellenőrzi az XML-emet?',
                'answer' => 'Igen. A böngészője XML-elemzője ellenőrzi a dokumentumot, és jelzi az első hibát.',
            ],
            [
                'question' => 'Megmaradnak a megjegyzések és a CDATA?',
                'answer' => 'Igen. A megjegyzések, a CDATA-szakaszok és a feldolgozási utasítások változatlanul megmaradnak.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL formázó',
        'title' => 'SQL formázó és szépítő online',
        'description' => 'SQL-lekérdezések formázása MySQL, PostgreSQL, SQLite, SQL Server és Oracle adatbázisokhoz.',
        'faq' => [
            [
                'question' => 'Mely SQL-dialektusok támogatottak?',
                'answer' => 'Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) és Oracle PL/SQL.',
            ],
            [
                'question' => 'Lefuttatja a lekérdezésemet?',
                'answer' => 'Nem. A lekérdezés csak a böngészőjében formázódik újra, és soha nem fut le.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem sikerült formázni az SQL-t',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS és JS szépítő',
        'title' => 'HTML, CSS és JavaScript szépítő online',
        'description' => 'Tömörített vagy rendezetlen HTML, CSS és JavaScript kód szépítése.',
        'faq' => [
            [
                'question' => 'Ki tudja bontani a tömörített kódot?',
                'answer' => 'Igen. Illessze be a tömörített kódot, és olvasható sorokra tagolva jelenik meg.',
            ],
            [
                'question' => 'Megváltoztatja a kódom működését?',
                'answer' => 'Nem. Csak a szóközök és a sortörések változnak.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML és CSV konverter',
        'title' => 'JSON konvertálása YAML, XML, CSV vagy TOML formátumba online',
        'description' => 'Adatok konvertálása JSON, YAML, XML, CSV és TOML formátumok között, bármelyik irányba.',
        'faq' => [
            [
                'question' => 'Hogyan kerülnek a beágyazott objektumok CSV-be?',
                'answer' => 'Minden sornak objektumnak kell lennie. A beágyazott értékek JSON szövegként kerülnek a celládba.',
            ],
            [
                'question' => 'Hogyan képeződik le az XML JSON-ra?',
                'answer' => 'A attribútumok @-tal kezdődő kulcsokká válnak, az ismétlődő elemek tömbökké, a vegyes szöveg pedig a #text kulcsba kerül.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Érvénytelen bemenet',
            'xml_unsupported' => 'Az XML-bemenethez DOMParser-t támogató böngésző szükséges.',
            'csv_needs_rows' => 'A CSV-kimenethez objektumok listája kell, például [{"id": 1}].',
            'row' => 'sor :row',
            'toml_needs_table' => 'A TOML-kimenethez a legfelső szinten JSON-objektum kell, például {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown HTML-re',
        'title' => 'Markdown HTML-re konverter élő előnézettel',
        'description' => 'GitHub-stílusú Markdown konvertálása HTML-re, az eredmény előnézetével.',
        'faq' => [
            [
                'question' => 'Melyik Markdown-változatot használja?',
                'answer' => 'GitHub-stílusú Markdown, beleértve a táblázatokat, a feladatlistákat és a kerített kódblokkokat.',
            ],
            [
                'question' => 'Biztonságos az előnézet?',
                'answer' => 'Igen. Az előnézet olyan sandboxban jelenik meg, ahol a szkriptek nem futhatnak.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML Markdownra',
        'title' => 'HTML Markdownra konverter online',
        'description' => 'HTML tiszta CommonMark vagy GitHub-stílusú Markdown formátumba konvertálása a böngészőben.',
        'faq' => [
            [
                'question' => 'Mi a különbség a CommonMark és a GFM között?',
                'answer' => 'A CommonMark a szigorú Markdown-szabvány. A GitHub Flavored Markdown erre épül, és táblázatokat, áthúzást és feladatlistákat is tartalmaz. CommonMark módban a táblázatok és az áthúzás HTML-ként maradnak meg, amit a CommonMark megenged.',
            ],
            [
                'question' => 'Konvertálódnak a szkriptek és a stílusok?',
                'answer' => 'Nem. A script, style és űrlapelemek eltávolításra kerülnek, mert a Markdownnak nincs megfelelőjük.',
            ],
            [
                'question' => 'Vissza lehet alakítani a Markdownt HTML-re?',
                'answer' => 'Igen. Használja a Markdown HTML-re konvertert, amely élő előnézetet is mutat.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix időbélyeg konverter',
        'title' => 'Unix időbélyeg dátummá konvertáló',
        'description' => 'Unix időbélyegek dátummá és dátumok időbélyeggé alakítása, UTC-ben és a saját időzónájában.',
        'faq' => [
            [
                'question' => 'Másodperc vagy millisekundum?',
                'answer' => 'Mindkettő. A 12 vagy több számjegyű számokat milliszekundumként értelmezzük.',
            ],
            [
                'question' => 'Milyen dátumformátumokat adhatok meg?',
                'answer' => 'ISO 8601 formátumot, például 2026-01-31T09:00:00Z, és a legtöbb elterjedt dátumformátumot.',
            ],
        ],
        'labels' => [
            'invalid' => 'Adjon meg egy Unix időbélyeget vagy egy dátumot.',
            'unix_seconds' => 'Unix másodperc',
            'unix_milliseconds' => 'Unix milliszekundum',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Helyi (:zone)',
            'relative' => 'Relatív',
        ],
    ],

    'color-converter' => [
        'name' => 'Színkonverter',
        'title' => 'Színkonverter: HEX, RGB, HSL és OKLCH',
        'description' => 'Színek átalakítása HEX, RGB, HSL és OKLCH formátum között, átlátszósággal együtt.',
        'faq' => [
            [
                'question' => 'Milyen bemeneti formátumok működnek?',
                'answer' => 'HEX (#rgb, #rrggbb, alfa-értékkel), rgb(), hsl() és oklch() modern vagy vesszős szintaxisban.',
            ],
            [
                'question' => 'Mi az OKLCH?',
                'answer' => 'Egy színtér, amelyben az azonos mértékű változások a szemnek egyformán érzékelhetően különbözőnek tűnnek. Minden modern böngésző támogatja.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ismeretlen szín. Használja a HEX, rgb(), hsl() vagy oklch() formátumot.',
        ],
    ],

    'case-converter' => [
        'name' => 'Kisbetű-nagybetű átalakító',
        'title' => 'Kisbetű-nagybetű átalakító: camelCase, snake_case, kebab-case',
        'description' => 'Szöveg átalakítása camelCase, PascalCase, snake_case, kebab-case, Title Case és más formátumokra.',
        'faq' => [
            [
                'question' => 'Konvertálhatok egyszerre több sort?',
                'answer' => 'Igen. Minden sort külön alakítunk át.',
            ],
            [
                'question' => 'Kezelik a rövidítéseket?',
                'answer' => 'Igen. A "getUserByID" és a "HTTPResponse" szavakra megfelelően bontjuk.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kódolás és dekódolás',
        'title' => 'Base64 kódoló és dekódoló online',
        'description' => 'Szöveg kódolása Base64 formátumba, vagy Base64 dekódolása szöveggé, teljes UTF-8 támogatással.',
        'faq' => [
            [
                'question' => 'Mi az URL-biztos Base64?',
                'answer' => 'A + és / karakterek helyett - és _ karaktert használ, a = kitöltést pedig elhagyja, így URL-ben is használható.',
            ],
            [
                'question' => 'Támogatja az emojikat és az ékezetes betűket?',
                'answer' => 'Igen. A szöveget először UTF-8 kódolással alakítjuk.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen Base64, vagy az eredmény nem UTF-8 szöveg.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL kódolás és dekódolás',
        'title' => 'URL kódoló és dekódoló online',
        'description' => 'URL-ek és lekérdezési paraméterek értékeinek százalékos kódolása vagy dekódolása.',
        'faq' => [
            [
                'question' => 'URL-komponens vagy teljes URL?',
                'answer' => 'Az URL-komponens a / ? & = karaktereket is kódolja. A teljes URL megtartja őket, hogy az URL továbbra is működjön.',
            ],
            [
                'question' => 'A + karaktert szóközként dekódolja?',
                'answer' => 'Igen, URL-komponens dekódolásakor, például HTML űrlapadatoknál.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen százalékos kódolás a :line. sorban.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT dekódoló',
        'title' => 'JWT dekódoló: JSON Web Token állítások olvasása',
        'description' => 'JSON Web Token dekódolása, hogy megnézhessük a fejlécét, a tartalmát és a lejárati idejét.',
        'faq' => [
            [
                'question' => 'Biztonságos beillesztni ide egy tokent?',
                'answer' => 'A token csak a böngésződben dekódolódik. Mindazonáltal kerüld az éles környezetből származó érvényes tokenek megosztását.',
            ],
            [
                'question' => 'Ellenőrzi az aláírást?',
                'answer' => 'Nem. Az ellenőrzéshez a titkos kulcs vagy a nyilvános kulcs kell, amelyeket soha nem szabad a szerveredről kiadni.',
            ],
        ],
        'labels' => [
            'invalid' => 'A JWT három részből áll, amelyeket pontok választanak el egymástól.',
            'invalid_part' => 'A :part nem dekódolható.',
            'header' => 'Fejléc',
            'payload' => 'Payload',
            'claims' => 'Időre vonatkozó állítások',
            'issued_at' => 'Kiállítás ideje',
            'not_before' => 'Nem érvényes before',
            'expires_at' => 'Lejárat ideje',
            'expired' => 'lejárt',
            'not_expired' => 'még érvényes',
            'signature_note' => 'Az aláírás nincs ellenőrizve: az ellenőrzéshez a titkos kulcs vagy a nyilvános kulcs szükséges.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID és ULID generátor',
        'title' => 'UUID v4, UUID v7 és ULID generátor',
        'description' => 'Véletlenszerű UUID v4, időrendben rendezhető UUID v7 és ULID értékek generálása tömegesen.',
        'faq' => [
            [
                'question' => 'Melyik verziót használjam?',
                'answer' => 'A UUID v7 és az ULID a létrehozás ideje szerint rendezhető, ami adatbázis-kulcsokhoz jól illik. A UUID v4 teljesen véletlenszerű.',
            ],
            [
                'question' => 'Elég véletlenszerűek?',
                'answer' => 'Igen. A böngésződ kriptográfiailag biztonságos véletlenszám-generátorát használják.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash generátor',
        'title' => 'MD5, SHA-1, SHA-256 és SHA-512 hash generátor',
        'description' => 'Bármilyen szöveg MD5, SHA-1, SHA-256, SHA-384 és SHA-512 hash-ének generálása.',
        'faq' => [
            [
                'question' => 'Jelszavakat lehet ezzel hashelni?',
                'answer' => 'Ne tárolj jelszavakat sima hash-ként. Helyette használj bcrypt vagy Argon2 algoritmust a szerveren.',
            ],
            [
                'question' => 'Biztonságos még az MD5?',
                'answer' => 'Csak ellenőrző összegekhez. Az MD5 és a SHA-1 biztonsági célokra már feltörhető.',
            ],
        ],
        'labels' => [
            'needs_https' => 'A SHA hash-ekhez biztonságos (HTTPS) kapcsolat szükséges. Nyisd meg ezt az oldalt HTTPS-en keresztül.',
        ],
    ],

    'word-counter' => [
        'name' => 'Szó- és karakterszámláló',
        'title' => 'Szószámláló és karakterszámláló online',
        'description' => 'Bármely nyelven számolja a szavakat, karaktereket, mondatokat, bekezdéseket és az olvasási időt.',
        'faq' => [
            [
                'question' => 'Számolja a japán vagy kínai szavakat is?',
                'answer' => 'Igen. A szavakat a böngésződ nyelvfüggő szövegszegmentálója határozza meg.',
            ],
            [
                'question' => 'Hogyan számítják ki az olvasási időt?',
                'answer' => 'Percenkénti 200 szóval számolva, felfelé kerekítve.',
            ],
        ],
        'labels' => [
            'words' => 'Szavak',
            'characters' => 'Karakterek',
            'characters_no_spaces' => 'Karakterek szóközök nélkül',
            'sentences' => 'Mondatok',
            'paragraphs' => 'Bekezdések',
            'lines' => 'Sorok',
            'reading_time' => 'Olvasási idő',
            'minutes' => ':count perc',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML-megjelenítő',
        'title' => 'XML-megjelenítő online – XML megtekintése fastruktúraként',
        'description' => 'Az XML összecsukható fastruktúraként jeleníthető meg attribútumokkal, kereséssel és csomóponti útvonalakkal. Formázza és ellenőrzi is.',
        'faq' => [
            [
                'question' => 'Elküldődik az XML a szerverre?',
                'answer' => 'Nem. Az XML-t a böngésző dolgozza fel és jeleníti meg fastruktúraként.',
            ],
            [
                'question' => 'Hogyan jelennek meg az attribútumok?',
                'answer' => 'Az attribútumok @-tal kezdődő kulcsokként jelennek meg, például @id. A gyermekelemekkel vegyesen álló szöveg #text néven látszik.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML-megjelenítő',
        'title' => 'HTML-megjelenítő online – előnézet és HTML szépre formázása',
        'description' => 'Illessze be a HTML-t, hogy megjelenítve lássa, és szépen behúzva kapja vissza. A szkriptek le vannak tiltva, így az előnézet biztonságos.',
        'faq' => [
            [
                'question' => 'Futnak a HTML-ben lévő JavaScript-kódok?',
                'answer' => 'Nem. Az előnézet szkriptek nélkül, homokozott keretben jelenik meg, így a beillesztett kód nem futhat le, és nem érheti el ezt az oldalt.',
            ],
            [
                'question' => 'Feltöltődik a HTML-em?',
                'answer' => 'Nem. A formázás és az előnézet is a böngészőben történik.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS-ellenőrző',
        'title' => 'CSS-ellenőrző online – CSS hibák keresése',
        'description' => 'Megtalálja az ismeretlen tulajdonságokat, a hibás értékeket, a rossz szelektorokat és a le nem zárt kapcsos zárójeleket, sorszámokkal együtt.',
        'faq' => [
            [
                'question' => 'Hogyan dönti el az ellenőrző, mi érvényes?',
                'answer' => 'A böngészője CSS-motorját kérdezi meg. Minden olyan tulajdonságot vagy értéket jelez, amelyet a böngészője nem támogat, így az eredmények a modern böngészőkhöz igazodnak.',
            ],
            [
                'question' => 'Miért jelölődik meg a gyártóspecifikus előtagos tulajdonság?',
                'answer' => 'Az olyan előtagok, mint a -moz-, csak egy böngészőben működnek. Ha az aktuális böngészője nem ismeri, listázza, hogy ellenőrizhesse, még mindig szükséges-e.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngészője nem tudja ellenőrizni a CSS-t.',
            'missing_colon' => 'Várt: „tulajdonság: érték”, de ezt találtam: „:text”',
            'empty_value' => 'A(z) „:property” tulajdonságnak nincs értéke',
            'unknown_property' => 'Ismeretlen tulajdonság: „:property”',
            'unknown_vendor_property' => 'A(z) „:property” gyártóspecifikus tulajdonságot ez a böngésző nem támogatja',
            'invalid_value' => 'Érvénytelen érték a(z) „:property” tulajdonsághoz: :value',
            'unknown_at_rule' => 'Ismeretlen at-szabály: :name',
            'missing_selector' => 'Egy szabályból hiányzik a szelektor',
            'invalid_selector' => 'Érvénytelen szelektor: „:selector”',
            'unexpected_brace' => 'Váratlan „}” nyitott blokk nélkül',
            'unexpected_text' => 'Váratlan szöveg: „:text”',
            'unclosed_block' => 'Az itt nyitott blokkot soha nem zárják le',
            'valid' => 'Nem található hiba.',
            'summary' => ':rules szabály és :declarations deklaráció ellenőrizve.',
            'found' => ':count probléma található',
            'line' => 'Sor: :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel - HTML táblázat',
        'title' => 'Excel - HTML táblázat konverter online',
        'description' => 'Illessz be cellákat Excelből vagy Google Sheetsből, vagy CSV-ből, és tiszta HTML táblázatot kapsz élő előnézettel.',
        'faq' => [
            [
                'question' => 'Feltölthetek .xlsx fájlt?',
                'answer' => 'Nem közvetlenül. Jelöld ki a cellákat Excelben, másold ki, majd illeszd ide. CSV fájlt is megnyithatsz.',
            ],
            [
                'question' => 'Escape-elve van a HTML?',
                'answer' => 'Igen. A cellákban lévő karakterek, például a < és az &, escape-elve lesznek, így a táblázat pontosan azt mutatja, amit beillesztettél.',
            ],
        ],
        'labels' => [
            'empty' => 'Nem találhatók sorok',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Számrendszer-váltó',
        'title' => 'Hexadecimális - decimális és decimális - hexadecimális & bináris váltó',
        'description' => 'Számokat válthatsz tizedes, hexadecimális, bináris és oktális számrendszer között. Kezeli a nagyon nagy és a negatív számokat is.',
        'faq' => [
            [
                'question' => 'Honnan tudja, melyik számrendszerben írtam be a számot?',
                'answer' => 'Használj előtagot: 0x a hexadecimálishoz, 0b a bináris, 0o az oktális számokhoz. Előtag nélkül a csak számjegyekből álló érték tizedes, az A-F betűk pedig hexadecimálisak. A Forrás mezőben is kiválaszthatod a számrendszert.',
            ],
            [
                'question' => 'Van méretkorlát?',
                'answer' => 'Nincs gyakorlati korlát. A számokat nagy egészekként kezeli, így minden számjegy megmarad.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem érvényes szám: :value',
            'decimal' => 'Decimális',
            'hex' => 'Hexadecimális',
            'binary' => 'Bináris',
            'octal' => 'Oktális',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM - PX váltó',
        'title' => 'REM - PX & PX - REM váltó',
        'description' => 'Váltás rem és px között tetszőleges alap betűmérettel. Egyetlen értéken és teljes CSS blokkon is működik.',
        'faq' => [
            [
                'question' => 'Milyen alap betűméretet használjak?',
                'answer' => 'A böngészők alapértelmezés szerint 16px-et használnak, így 1rem = 16px. Módosítsd, ha az oldaladon a html elem más betűméretet állít be.',
            ],
            [
                'question' => 'Beilleszthetek CSS-t?',
                'answer' => 'Igen. A szövegben minden rem érték (fordított irányban a px érték) átváltásra kerül, a többi rész pedig változatlan marad.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Az alap betűméretnek nagyobbnak kell lennie 0-nál',
        ],
    ],

    'color-shades' => [
        'name' => 'Színárnyalat-generátor',
        'title' => 'Színárnyalatok, világosabb és tompított változatok generálása HEX-ből',
        'description' => 'Készíts világosabb árnyalatokat, sötétebb árnyalatokat és tompított változatokat bármely HEX, RGB vagy HSL színből 10%-os lépésekben. Kattints egy színmintára a másoláshoz.',
        'faq' => [
            [
                'question' => 'Mi a különbség a világosabb árnyalat, a sötétebb árnyalat és a tompított változat között?',
                'answer' => 'A világosabb árnyalat fehéret, a sötétebb árnyalat feketét, a tompított változat pedig szürkét ad a színhez. Minden sor 10%-os lépésekben halad a saját színedtől a tiszta keverékig.',
            ],
            [
                'question' => 'Milyen színformátumokat adhatok meg?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() és oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem érvényes szín. Próbáld ezeket: #3b82f6, rgb(59 130 246) vagy hsl(217 91% 60%).',
            'tints' => 'Világosabb árnyalatok',
            'shades' => 'Sötétebb árnyalatok',
            'tones' => 'Színek árnyalatai',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Kép Base64-re',
        'title' => 'Kép Base64-re konvertáló online',
        'description' => 'Alakítson képet Base64 adat-URL-lé, CSS háttérré, HTML img taggé vagy Markdownná. Offline is működik.',
        'faq' => [
            [
                'question' => 'Feltöltődik a képem?',
                'answer' => 'Nem. A fájlt a böngésző olvassa be, és soha nem hagyja el az eszközét.',
            ],
            [
                'question' => 'Mikor érdemes a képet Base64-ként beágyazni?',
                'answer' => 'Kis ikonokhoz és képekhez, hogy egy kérést megspóroljon. A Base64 körülbelül egyharmadával nagyobb a fájlnál, ezért nagy képeknél maradjon a normál fájl.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ez a fájl nem olvasható képként',
        ],
    ],

    'background-remover' => [
        'name' => 'Háttéreltávolító',
        'title' => 'Kép hátterének eltávolítása online, ingyen',
        'description' => 'Távolítsa el a fotó hátterét másodpercek alatt. Kérjen átlátszó PNG-t, vagy helyezze a témát egyszínű háttérre.',
        'faq' => [
            [
                'question' => 'Feltöltődik a képem?',
                'answer' => 'Csak a mesterséges intelligenciás módszernél. Az egyszerű, egyszínű hátterű képeket, például a legtöbb logót és ikont, a böngészője dolgozza fel, és soha nem hagyják el az eszközét. A fotókat a mesterséges intelligencia modellhez HTTPS-en keresztül elküldjük a szerverünkre, és egy órán belül töröljük. Soha nem osztjuk meg, és semmi másra nem használjuk fel őket.',
            ],
            [
                'question' => 'Mit csinál az Automatikus, az AI és az Egyszínű háttér mód?',
                'answer' => 'Az Egyszínű háttér egyetlen egyenletes háttérszínt távolít el sima szélekkel, ami logóknál, ikonoknál és grafikáknál a legélesebb eredményt adja. Az AI megtalálja a témát a fotón. Az Automatikus az Egyszínű hátteret használja, ha a kép szélei egyszínűek, egyébként az AI-t. Növelje a színtűrést, ha háttér marad, és csökkentse, ha a téma egyes részei eltűnnek.',
            ],
            [
                'question' => 'Milyen képek működnek a legjobban?',
                'answer' => 'Olyan fotók, amelyeken egyetlen jól elkülönülő téma látható, például egy személy, egy termék vagy egy házi kedvenc, és a háttér élesen elüt tőle. A finom szálú hajon és az átlátszó tárgyakon előfordulhat, hogy egy kis utólagos igazítás kell.',
            ],
            [
                'question' => 'Mely formátumok és méretek támogatottak?',
                'answer' => 'PNG, JPG és WebP képek legfeljebb 20 MB méretig és 6000 × 6000 pixelig. Az eredmény mindig PNG, a képével azonos méretben.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Használjon legfeljebb 20 MB méretű és 6000 × 6000 pixeles PNG, JPG vagy WebP képet',
            'rate_limited' => 'Rövid idő alatt túl sok kép érkezett. Várjon egy percet, majd próbálja újra',
            'timeout' => 'Ez túl sokáig tart. Próbálja újra, vagy használjon kisebb képet',
            'failed' => 'Nem sikerült eltávolítani a kép hátterét. Próbáljon meg egy másik képet',
            'network' => 'Nem sikerült elérni a szervert. Ellenőrizze a kapcsolatot, és próbálja újra',
            'method_solid' => 'Egyszínű háttér · a böngészőjében',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Képtömörítő',
        'title' => 'Képek tömörítése online – JPG, PNG és WebP fájlméret csökkentése',
        'description' => 'JPG, PNG és WebP képek méretének csökkentése a böngészőben. Válassz minőséget, és nézd meg, mennyi helyet spórolsz. Semmi sem kerül feltöltésre.',
        'faq' => [
            [
                'question' => 'Feltöltődik a képem?',
                'answer' => 'Nem. A kép tömörítése a böngészőben történik, és soha nem hagyja el az eszközödet.',
            ],
            [
                'question' => 'Mit csinál az Intelligens mód?',
                'answer' => 'A JPG fotókat JPG-ként tartja meg, mindent mást, például PNG képernyőképeket és grafikákat, WebP-ként ment el. A WebP sokkal kisebb, mint a PNG, és megőrzi az átlátszóságot.',
            ],
            [
                'question' => 'Melyik minőséget válasszam?',
                'answer' => 'Weben használt fotókhoz a 70–80% jó egyensúlyt ad: a fájl jóval kisebb lesz, a különbség pedig alig látszik. Bélyegképekhez válassz alacsonyabbat, olyan képekhez, amelyeket nagyítani fognak, magasabbat.',
            ],
            [
                'question' => 'Miért nem lett kisebb a képem?',
                'answer' => 'Már eleve jól tömörített. Ha az újratömörítés nem takarítana meg helyet, az eredeti képet kapod vissza.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngésződ nem tudja megnyitni ezt a képet. Próbálj PNG, JPG, GIF vagy WebP fájlt',
            'size_change' => 'eredetileg :from (:percent)',
            'already_small' => 'már jól tömörített, az eredeti marad',
        ],
    ],

    'image-resizer' => [
        'name' => 'Képátméretező',
        'title' => 'Képek átméretezése online – szélesség és magasság módosítása pixelben',
        'description' => 'JPG, PNG vagy WebP kép átméretezése pontos szélességre és magasságra pixelben, igény szerint az arányok megtartásával. A böngésződben fut.',
        'faq' => [
            [
                'question' => 'Hogyan tartom meg az arányokat?',
                'answer' => 'Csak a szélességet vagy csak a magasságot add meg, a másikat hagyd 0-n. A program kiszámolja helyetted. Ha mindkettő meg van adva, és az Arányok megtartása be van kapcsolva, a kép beleillik az adott méretbe.',
            ],
            [
                'question' => 'Nagyíthatom a képet?',
                'answer' => 'Igen, oldalanként legfeljebb 10 000 pixelig. A nagyítás nem tud új részleteket hozzáadni, ezért egy kis kép homályosabb lesz.',
            ],
            [
                'question' => 'Milyen formátumot kapok?',
                'answer' => 'Ugyanazt, mint az eredeti: a JPG JPG marad, a PNG PNG marad, a WebP pedig WebP marad. Más formátumokat, például a GIF-et, PNG-ként menti.',
            ],
            [
                'question' => 'Feltöltődik a képem?',
                'answer' => 'Nem. Az átméretezés a böngészőben történik, és a kép soha nem hagyja el az eszközödet.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngésződ nem tudja megnyitni ezt a képet. Próbálj PNG, JPG, GIF vagy WebP fájlt',
            'size_required' => 'Add meg a szélességet, a magasságot, vagy mindkettőt',
            'too_large' => 'Az eredmény oldalanként legfeljebb :max pixel lehet',
            'original_size' => 'eredetileg :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Képkonvertáló',
        'title' => 'Képkonvertáló – PNG, JPG és WebP konvertálása online',
        'description' => 'Képek konvertálása PNG, JPG és WebP között a böngészőben: WebP-ből PNG, PNG-ből JPG, JPG-ből WebP és más átalakítások. Semmi sem kerül feltöltésre.',
        'faq' => [
            [
                'question' => 'Mely formátumokat konvertálhatom?',
                'answer' => 'Bármilyen képet, amelyet a böngésződ meg tud nyitni, például PNG, JPG, GIF, WebP, SVG, BMP és AVIF formátumút, PNG, JPG vagy WebP formátumba.',
            ],
            [
                'question' => 'Mi történik az átlátszósággal?',
                'answer' => 'A PNG és a WebP megőrzi. A JPG nem tud átlátszóságot tárolni, ezért az átlátszó területeket a kiválasztott háttérszínnel tölti ki.',
            ],
            [
                'question' => 'Mit változtat a Minőség?',
                'answer' => 'Azt, hogy a JPG és a WebP mennyire erősen tömörített. Alacsonyabb minőség kisebb fájlt eredményez. A PNG veszteségmentes, ezért rá a minőség nem vonatkozik.',
            ],
            [
                'question' => 'Támogatottak az animált GIF-ek?',
                'answer' => 'Csak az első képkocka lesz konvertálva.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngésződ nem tudja megnyitni ezt a képet. Próbálj meg PNG, JPG, GIF vagy WebP fájlt',
            'format_unsupported' => 'a böngésződ nem tudja menteni ezt a formátumot, PNG-ként lett mentve',
        ],
    ],

    'image-rotator' => [
        'name' => 'Kép forgatása és tükrözése',
        'title' => 'Kép forgatása online – 90°-os forgatás és kép tükrözése',
        'description' => 'Forgass el egy képet 90°-kal, 180°-kal vagy 270°-kal, és tükrözd vízszintesen vagy függőlegesen. A böngésződben fut, semmi sem kerül feltöltésre.',
        'faq' => [
            [
                'question' => 'Miért áll oldalt a fényképem?',
                'answer' => 'A telefonok a képtől külön tárolják, hogy melyik irányban tartottad őket, és néhány alkalmazás ezt figyelmen kívül hagyja. Forgasd el itt a fényképet, majd töltsd le, így végleg megoldódik a gond.',
            ],
            [
                'question' => 'Hogyan tükrözhetek egy képet?',
                'answer' => 'Kapcsold be a Vízszintes tükrözés opciót, hogy a bal és a jobb oldal felcserélődjön, mint egy tükörben. A Függőleges tükrözés fejjel lefelé fordítja a képet.',
            ],
            [
                'question' => 'Rontja a minőséget a forgatás?',
                'answer' => 'A PNG képek minden pixelt megőriznek. A JPG és a WebP fájlokat ismét magas minőségben menti az eszköz, így a különbség alig észrevehető.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngésződ nem tudja megnyitni ezt a képet. Próbálj meg PNG, JPG, GIF vagy WebP fájlt',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 kép',
        'title' => 'Base64 képdekódoló online',
        'description' => 'Illesszen be Base64-et vagy adat-URL-t a kép előnézetéhez, mérete megtekintéséhez és fájlként való letöltéshez.',
        'faq' => [
            [
                'question' => 'Szükségem van a data:image/... előtagra?',
                'answer' => 'Nem. A sima Base64 is működik. A képtípust a fájl első bájtjai alapján ismerjük fel.',
            ],
            [
                'question' => 'Mely formátumok támogatottak?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO és AVIF, feltéve, hogy a böngészője meg tudja jeleníteni őket.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ez nem érvényes Base64',
            'not_image' => 'Ez a Base64 nem tartalmaz olyan képet, amelyet a böngésző meg tudna jeleníteni',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Bináris szöveggé',
        'title' => 'Bináris szöveg és ASCII konvertáló online',
        'description' => 'Alakítsa át a bináris, hexadecimális, oktális vagy decimális ASCII-kódokat szöveggé és vissza. Támogatja az UTF-8-at és az emojikat.',
        'faq' => [
            [
                'question' => 'Mit csinál a Decimális formátum?',
                'answer' => 'Karakterkódokat olvas és ír, például a 72 105 a "Hi" szöveget jelenti. Az angol szöveg ASCII-kódjait használja, minden más esetben Unicode kódpontokat.',
            ],
            [
                'question' => 'Kell szóköz a bájtok közé?',
                'answer' => 'Nem. A hosszú, például 0100100001101001 sorozatot a rendszer automatikusan 8 bites bájtokra bontja.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" nem érvényes ebben a formátumban',
            'byte_range' => '":token" nagyobb, mint egy bájt (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Szöveg titkosítása és visszafejtése',
        'title' => 'Szöveg titkosítása és visszafejtése online AES-256 módszerrel',
        'description' => 'Titkosítsa a szöveget jelszóval AES-256-GCM módszerrel, majd fejtse vissza ugyanazzal a jelszóval.',
        'faq' => [
            [
                'question' => 'Mennyire erős a titkosítás?',
                'answer' => 'AES-256-GCM algoritmust használ. A kulcsot a jelszavából készíti PBKDF2-SHA-256 eljárással, 250 000 körrel és véletlen sóval, ezért leginkább a hosszú jelszó számít.',
            ],
            [
                'question' => 'Miért más a kimenet minden alkalommal?',
                'answer' => 'Minden alkalommal új véletlen sót és IV-t használunk, ezért ugyanaz a szöveg sosem titkosodik ugyanarra az eredményre. Bármelyik eredmény visszafejthető.',
            ],
            [
                'question' => 'Vissza tudom fejteni más eszközökkel készített szöveget?',
                'answer' => 'Csak ezzel az eszközzel készített szöveget. Más eszközök más formátumot használnak.',
            ],
        ],
        'labels' => [
            'unsupported' => 'A böngészője itt nem támogatja a titkosítást. Használjon biztonságos (https) oldalt.',
            'password_required' => 'Adjon meg egy jelszót',
            'invalid' => 'Ez nem ezzel az eszközzel titkosított szöveg',
            'wrong_password' => 'Hibás jelszó, vagy a szöveget módosították',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Véletlenszerű emoji generátor',
        'title' => 'Véletlenszerű emoji generátor - Véletlenszerű emojik választása',
        'description' => 'Véletlenszerű emojikat kapsz az összes kategóriából, vagy csak mosolygós arcokat, állatokat, ételeket, zászlókat és egyebeket.',
        'faq' => [
            [
                'question' => 'Tényleg véletlenszerűek a választások?',
                'answer' => 'Igen. A böngésződ biztonságos véletlenszám-generátorát használják.',
            ],
            [
                'question' => 'Miért néznek ki egyes emojik másképp?',
                'answer' => 'Minden rendszer saját betűkészlettel rajzolja ki az emojikat, ezért Apple, Android és Windows alatt kissé eltérően néznek ki.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA kódgenerátor',
        'title' => '2FA kódgenerátor – 2FA kódok generálása titkos kulcsból (TOTP)',
        'description' => 'Illesszen be egy 2FA titkos kulcsot vagy otpauth:// hivatkozást, és megkapja az aktuális 6 számjegyű kétfaktoros kódot. A kódok a böngészőjében készülnek, és automatikusan frissülnek.',
        'faq' => [
            [
                'question' => 'Elküldődik a 2FA titkos kulcsom valahová?',
                'answer' => 'Nem. A kódokat a böngészője számolja ki a Web Crypto API segítségével. A titkos kulcsot sosem küldjük el a szervereinkre, és nem tároljuk.',
            ],
            [
                'question' => 'Hol találom a 2FA titkos kulcsomat?',
                'answer' => 'A kétlépcsős azonosítás bekapcsolásakor a legtöbb oldal egy QR-kódot mutat, mellette egy „Nem tudja beolvasni?” jellegű hivatkozással, amely felfedi a kulcsot: A–Z betűkből és 2–7 számjegyekből álló karaktersorozatot.',
            ],
            [
                'question' => 'Miért utasítják el a kódomat?',
                'answer' => 'A kódok az időtől függenek, ezért ellenőrizze, hogy az eszköze órája pontos-e. Ha az oldal nem szabványos beállításokat használ, ellenőrizze a számjegyek számát, az időszakot és az algoritmust is.',
            ],
            [
                'question' => 'Használhatom több fiókhoz is?',
                'answer' => 'Igen. Írja minden titkos kulcsot vagy otpauth:// hivatkozást külön sorba, és az összes kódot egyszerre láthatja.',
            ],
            [
                'question' => 'Használjam ezt hitelesítő alkalmazás helyett?',
                'answer' => 'Titkos kulcs tesztelésére, fiók beállítására vagy kód lekérésére használja, ha éppen nincs kéznél a telefonja. A mindennapi bejelentkezésekhez tartsa a kulcsokat hitelesítő alkalmazásban vagy jelszókezelőben.',
            ],
        ],
        'labels' => [
            'empty' => 'Illesszen be egy 2FA titkos kulcsot vagy otpauth:// hivatkozást a bal oldalon, hogy lássa a hozzá tartozó kódot.',
            'next' => 'Következő:',
            'refreshes' => 'Új kód :seconds másodperc múlva',
            'invalid_secret' => 'Érvénytelen 2FA titkos kulcs: :value. Használjon A–Z betűket és 2–7 számjegyeket.',
            'invalid_uri' => 'Ez az otpauth:// hivatkozás nem olvasható.',
            'hotp_unsupported' => 'Csak az idő alapú (otpauth://totp) kódok támogatottak.',
            'needs_https' => 'A böngészője csak biztonságos (https) oldalon engedi használni ezt az eszközt.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR-kód generátor',
        'title' => 'Ingyenes QR-kód generátor – QR-kódok készítése SVG vagy PNG formátumban',
        'description' => 'Alakítson át egy linket, szöveget, Wi-Fi belépési adatokat vagy névjegykártyát QR-kóddá. Válassza ki a színeket, a méretet és a hibajavítási szintet, majd töltse le SVG vagy PNG formátumban. Regisztráció és vízjel nélkül.',
        'faq' => [
            [
                'question' => 'Lejárnak ezek a QR-kódok?',
                'answer' => 'Nem. A szöveg magában a QR-kódban van tárolva, nem egy szerveren, ezért addig működik, amíg a tartalom érvényes. Nincs követő átirányítás, amelyet ki lehetne kapcsolni.',
            ],
            [
                'question' => 'SVG-t vagy PNG-t töltsek le?',
                'answer' => 'Az SVG vektoros kép, amely bármilyen méretben éles marad, ezért nyomtatásra és tervezőeszközökhöz a legjobb. A PNG képpontos kép, amely mindenhol működik, például dokumentumokban, csevegésekben és weboldalakon.',
            ],
            [
                'question' => 'Melyik hibajavítási szintet válasszam?',
                'answer' => 'A közepes szint a legtöbb célra megfelel. Válassza a magasat, ha a kódot kicsiben nyomtatják, elszennyeződhet, vagy logó kerül rá. Az alacsony szint adja a legkisebb kódot hosszú, képernyőn megjelenített szöveghez.',
            ],
            [
                'question' => 'Mennyi szöveg fér egy QR-kódba?',
                'answer' => 'Alacsony szinten legfeljebb 2953 bájtnyi szöveg, vagy 7089 számjegy. Minél több adatot ad meg, annál sűrűbb és nehezebben beolvasható a kód, ezért tartsa rövidnek a linkeket.',
            ],
            [
                'question' => 'Megváltoztathatom a színeket?',
                'answer' => 'Igen. Megadhat bármilyen HEX színkódot, de a kód legyen sötét világos háttéren, erős kontraszttal. Sok olvasó nem tudja beolvasni a sötét alapon világos kódokat.',
            ],
            [
                'question' => 'Elküldésre kerül a szövegem valahová?',
                'answer' => 'Nem. A QR-kód a böngészőjében készül, így a szöveg, beleértve a Wi-Fi jelszavakat is, soha nem jut el a szervereinkre.',
            ],
            [
                'question' => 'Hozzáadhatom a logómat?',
                'answer' => 'Igen. Kattintson a Logó melletti Fájl megnyitása gombra, és válasszon ki egy képet. A logó a kód közepére kerül, a kód pedig magas hibajavítási szintre vált, hogy továbbra is beolvasható maradjon. A logó mérete legfeljebb 30% legyen, a kódot pedig mindenképp próbálja ki a telefonjával.',
            ],
        ],
        'labels' => [
            'details' => 'Verzió: :version · :modules × :modules modul',
            'too_long' => 'Ez a szöveg túl hosszú egy QR-kódhoz. Ennél a hibajavítási szintnél a korlát :limit bájt. Rövidítse le a szöveget, vagy válasszon alacsonyabb szintet.',
            'invalid_color' => 'A(z) „:value” nem érvényes szín. Használjon HEX kódot, például: #000000.',
            'logo_level' => 'Magas hibajavítás (logó)',
            'invalid_logo' => 'A logónak képfájlnak kell lennie, például PNG, JPG vagy SVG formátumúnak.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnami banki QR-kód generátor',
        'title' => 'Vietnami banki QR-kód generátor - Banki átutalás QR-kód készítése (statikus vagy dinamikus)',
        'description' => 'Készíts banki átutalás QR-kódot, amelyet minden vietnami bankolási alkalmazás beolvas. Válaszd ki a bankot, add meg a számlaszámot, majd dinamikus QR-kódhoz add meg az összeget és a közleményt is.',
        'faq' => [
            [
                'question' => 'Mi a különbség a statikus és a dinamikus QR-kód között?',
                'answer' => 'A statikus QR-kód csak a bankot és a számlaszámot tartalmazza, ezért az összeget a fizető fél írja be. Egyszer kinyomtathatod, és minden fizetéshez használhatod. A dinamikus QR-kód az összeget is tartalmazza, így a fizető félnek csak jóvá kell hagynia az átutalást. Minden rendeléshez vagy számlához készíts újat.',
            ],
            [
                'question' => 'Mely alkalmazások tudják beolvasni?',
                'answer' => 'Minden vietnami bankolási alkalmazás, amely támogatja a NAPAS 247 átutalásokat, például a Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB és VPBank alkalmazásai, valamint az olyan digitális pénztárcák, mint a MoMo és a ZaloPay.',
            ],
            [
                'question' => 'Lejár a dinamikus QR-kód?',
                'answer' => 'Nem. A „dinamikus” itt azt jelenti, hogy a kód tartalmazza az összeget, nem azt, hogy online tárolódik. Az adatok magában a kódban vannak, ezért addig működik, amíg a számla nyitva van.',
            ],
            [
                'question' => 'Miért tűnnek el az ékezetek az átutalási közleményből?',
                'answer' => 'A bankok az átutalási közleményben csak ékezet nélküli betűket, számjegyeket és szóközöket fogadnak el, így a „Thanh toán” „Thanh toan” lesz. A közlemény legfeljebb 50 karakter hosszú lehet.',
            ],
            [
                'question' => 'Meg kell adnom a számlatulajdonos nevét?',
                'answer' => 'Nem. A fizető fél bankolási alkalmazása a bank és a számlaszám alapján lekérdezi a nevet, és az átutalás jóváhagyása előtt megjeleníti, így a fizető ellenőrizheti.',
            ],
            [
                'question' => 'Elküldődnek valahová a banki adataim?',
                'answer' => 'Nem. A QR-kód a böngésződben készül el, ezért a számlaszámod, az összeg és a közlemény soha nem jut el a szervereinkhez.',
            ],
            [
                'question' => 'Mire való a tranzakcióazonosító?',
                'answer' => 'Használd rendelés-, számla- vagy foglalásszámhoz, hogy könnyen párosíthasd az egyes befizetéseket. A QR-kód hivatkozási mezőjében tárolódik, és az átutalási közlemény elejéhez is hozzáadódik, mert a legtöbb bank a kivonaton csak a közleményt mutatja. Csak betűket és számjegyeket használj, legfeljebb 25 karakter hosszan.',
            ],
        ],
        'labels' => [
            'hint_account' => 'A számlaszámod a bankolási alkalmazásban, szóközök nélkül. Nem a kártyaszámod.',
            'hint_type_static' => 'Csak a számládat tartalmazza. Az összeget a fizető fél írja be, így egyszer kinyomtathatod, és újra felhasználhatod.',
            'hint_type_dynamic' => 'Tartalmazza az összeget, így a fizető félnek csak jóvá kell hagynia. Minden fizetéshez készíts új kódot.',
            'hint_transaction_id' => 'Rendelés- vagy számlaszám a befizetés azonosításához. Az átutalási közlemény elejéhez kerül.',
            'hint_note' => 'Megjelenik az átutalásban. Az ékezetek automatikusan törlődnek.',
            'placeholder_account' => 'pl. 0123456789',
            'placeholder_amount' => 'pl. 250000',
            'placeholder_transaction_id' => 'pl. DH1024',
            'placeholder_note' => 'pl. Rendelés kifizetése',
            'any_amount' => 'A fizető fél adja meg az összeget',
            'invalid_account' => 'Adj meg érvényes számlaszámot: legfeljebb 19 betű vagy számjegy.',
            'invalid_bank' => 'Válassz egy bankot a listából.',
            'invalid_amount' => 'Dinamikus QR-kódhoz add meg az összeget, vagy válaszd a Statikus lehetőséget, hogy a fizető fél írja be.',
            'note_too_long' => 'A tranzakcióazonosító és az átutalási közlemény együtt legfeljebb :max karakter lehet.',
            'invalid_transaction_id' => 'A tranzakcióazonosító csak betűket és számjegyeket tartalmazhat, legfeljebb :max karakter hosszan.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Szám szavakká',
        'title' => 'Számok szavakká alakító online eszköz',
        'description' => 'Számokat írhatsz ki szavakkal angolul, spanyolul, vietnámiul vagy japánul, tizedestörtekkel együtt.',
        'faq' => [
            [
                'question' => 'Milyen nagy számot tud kiírni?',
                'answer' => 'Legfeljebb 30 jegyű számot, tetszőleges számú tizedesjegygyel.',
            ],
            [
                'question' => 'Hogyan olvasódnak a tizedestörtek?',
                'answer' => 'A tizedesvessző után számjegyenként, például a 3,14 esetén „három egész egy négy”.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'too_large' => 'A számok legfeljebb :digits jegyűek lehetnek',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML ellenőrző',
        'title' => 'TOML ellenőrző online - TOML szintaxis ellenőrzése',
        'description' => 'TOML fájlok, például Cargo.toml vagy pyproject.toml szintaktikai hibáinak ellenőrzése, a pontos sor és oszlop megjelölésével.',
        'faq' => [
            [
                'question' => 'Melyik TOML-verziót támogatja?',
                'answer' => 'A TOML 1.0-s verziót, amelyet a Cargo, a Poetry, az uv és a legtöbb más eszköz használ.',
            ],
            [
                'question' => 'Feltöltődik a fájlom?',
                'answer' => 'Nem. A fájl feldolgozása a böngésződben történik.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen TOML',
            'location' => 'sor :line, oszlop :column',
            'valid' => 'Érvényes TOML.',
            'summary' => ':tables tábla és :keys kulcs.',
        ],
    ],

    'javascript-validator' => [
        'name' => ' JavaScript ellenőrző',
        'title' => 'JavaScript ellenőrző online - JS szintaxis ellenőrzése',
        'description' => 'JavaScript szintaktikai hibák keresése a pontos sor és oszlop megjelölésével. A kódod csak feldolgozásra kerül, soha nem fut le.',
        'faq' => [
            [
                'question' => 'Lefut a kódom?',
                'answer' => 'Nem. Csak az acorn elemzővel dolgozzuk fel, így semmi nem hajtódik végre belőle.',
            ],
            [
                'question' => 'Hibákat vagy stílusproblémákat is keres?',
                'answer' => 'Nem. Csak a szintaxist ellenőrzi: zárójeleket, vesszőket, kulcsszavakat és hasonlókat. A hibákat és a stílusproblémákat olyan linter találja meg, mint az ESLint.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen JavaScript',
            'location' => 'sor :line, oszlop :column',
            'valid' => 'Nem találtunk szintaktikai hibát.',
            'summary' => 'Elemzés kész: :type, :statements legfelső szintű utasítással.',
            'module' => 'modulként',
            'script' => 'szkriptként',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua szépítő',
        'title' => 'Lua szépítő és formázó online',
        'description' => 'Formázza a Lua kódot egységes behúzással és térközökkel. A StyLua nevű, népszerű Lua formázót használja.',
        'faq' => [
            [
                'question' => 'Mely Lua verziók támogatottak?',
                'answer' => 'Lua 5.1-től 5.4-ig, valamint a Luau (Roblox) nyelv.',
            ],
            [
                'question' => 'Feltöltésre kerül a kódom?',
                'answer' => 'Nem. A StyLua WebAssembly formátumban fut a böngészőjében, így a kód a saját eszközén marad.',
            ],
        ],
        'labels' => [
            'invalid' => 'A Lua kódot nem sikerült formázni',
            'location' => 'sor: :line, oszlop: :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON-ból JSONL átalakító',
        'title' => 'JSON-ból JSONL (JSON Lines) átalakító online',
        'description' => 'Alakítsa a JSON tömböt JSON Lines formátumra, soronként egy objektummal, vagy alakítsa vissza a JSONL-t JSON tömbbé.',
        'faq' => [
            [
                'question' => 'Mi az a JSONL?',
                'answer' => 'A JSON Lines egy szöveges formátum, soronként egy JSON értékkel. Naplókhoz, adatexportokhoz és gépi tanulási adathalmazokhoz használják, mert soronként olvasható.',
            ],
            [
                'question' => 'Mi történik, ha a JSON nem tömb?',
                'answer' => 'Egyetlen objektum egyetlen sorrá alakul.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen JSON',
            'location' => 'sor: :line, oszlop: :column',
            'invalid_line' => 'Érvénytelen JSON a(z) :line. sorban',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML-ból JSON átalakító',
        'title' => 'TOML-ból JSON átalakító online',
        'description' => 'Alakítsa át a TOML konfigurációs fájlokat JSON formátumra. Támogatott a táblázatok, a táblázatok tömbjei és a dátumok kezelése.',
        'faq' => [
            [
                'question' => 'Hogyan alakulnak át a TOML dátumok?',
                'answer' => 'A dátumok és időpontok ISO 8601 szöveges formátumot kapnak, mert a JSON-nak nincs dátumtípusa.',
            ],
            [
                'question' => 'Feltöltésre kerül a fájlom?',
                'answer' => 'Nem. Az átalakítás a böngészőjében fut.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen TOML',
            'location' => 'sor: :line, oszlop: :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON-ból TOML átalakító',
        'title' => 'JSON-ból TOML átalakító online',
        'description' => 'Alakítsa a JSON-t TOML formátumra konfigurációs fájlokhoz. A beágyazott objektumok táblázatokká válnak.',
        'faq' => [
            [
                'question' => 'Mi történik a null értékekkel?',
                'answer' => 'A TOML-ban nincs null, ezért a null értékű kulcsok kimaradnak.',
            ],
            [
                'question' => 'Miért kell a JSON-nak objektumnak lennie?',
                'answer' => 'A TOML dokumentum mindig kulcsok táblázata, ezért a JSON legfelső szintjének objektumnak kell lennie, nem tömbnek vagy egyetlen értéknek.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen JSON',
            'location' => 'sor: :line, oszlop: :column',
            'needs_object' => 'A legfelső szintnek JSON objektumnak kell lennie, például {"name": "app"}.',
            'cannot_convert' => 'Nem alakítható át TOML formátumra',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML-ből JSX átalakító',
        'title' => 'HTML–JSX konverter React-hez',
        'description' => 'HTML konvertálása JSX-re React-hez: className, htmlFor, style objektumok, camelCase attribútumok és önzáró címkék.',
        'faq' => [
            [
                'question' => 'Mit változtat meg?',
                'answer' => 'A class className lesz, a for htmlFor, a soron belüli stílusokból objektumok lesznek, a tabindex-hez hasonló attribútumok camelCase formát kapnak, az üres elemek önzáróak lesznek, a kommentekből pedig JSX-kommentek lesznek.',
            ],
            [
                'question' => 'Lefut a HTML?',
                'answer' => 'Nem. Inert sablonban kerül feldolgozásra, így a szkriptek és eseménykezelők soha nem futnak le.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown táblázat generátor',
        'title' => 'Markdown táblázat generátor Excelből vagy CSV-ből',
        'description' => 'Illessze be a cellákat Excelből, Google Táblázatokból vagy CSV-ből, és kapjon szépen igazított Markdown táblázatot.',
        'faq' => [
            [
                'question' => 'Hol működik a táblázat?',
                'answer' => 'A GitHubon, GitLabon, Notionben, Obsidianben és mindenhol, ahol támogatott a GitHub-flavored Markdown táblázat.',
            ],
            [
                'question' => 'Mi a helyzet a | karakterrel a cellákban?',
                'answer' => 'A \\| formában lesz escapelve, így nem töri el a táblázatot.',
            ],
        ],
        'labels' => [
            'empty' => 'Nem található sor',
            'column' => 'Oszlop :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX táblázat generátor',
        'title' => 'LaTeX táblázat generátor Excelből vagy CSV-ből',
        'description' => 'Illessze be a cellákat egy táblázatkezelőből vagy CSV-ből, és kapjon LaTeX tabular környezetet, a speciális karakterek escapelésével.',
        'faq' => [
            [
                'question' => 'Kezelik a speciális karaktereket?',
                'answer' => 'Igen. Az olyan karakterek, mint a &, %, $, # és _, escapelve lesznek, hogy a táblázat lefordulhasson.',
            ],
            [
                'question' => 'Eltávolíthatom a kereteket?',
                'answer' => 'Igen. Kapcsolja ki a Kereteket a tiszta táblázathoz, amelyben csak egy vonal van a fejléc alatt.',
            ],
        ],
        'labels' => [
            'empty' => 'Nem található sor',
            'caption' => 'Táblázat címe',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Hüvelyk–pixel konverter',
        'title' => 'Hüvelyk pixellé (és pixel hüvelykké) konvertáló',
        'description' => 'Konvertálja a hüvelyket pixelre és vissza bármilyen DPI-n, képernyőkhöz, nyomtatáshoz és képméretekhez.',
        'faq' => [
            [
                'question' => 'Milyen DPI-t használjak?',
                'answer' => 'CSS-hez és a legtöbb képernyőhöz 96, a régebbi Mac gépekhez és néhány tervezőprogramhoz 72, nyomtatáshoz pedig 300.',
            ],
            [
                'question' => 'Több értéket is átalakíthatok?',
                'answer' => 'Igen. Soronként egy értéket adjon meg.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'A DPI-nek nagyobbnak kell lennie 0-nál',
            'invalid' => 'Nem szám: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Római szám konverter',
        'title' => 'Római szám- és dátumkonverter tetoválásokhoz',
        'description' => 'Konvertálja a számokat római számokká és vissza, valamint alakítsa a dátumokat római számokká tetoválásokhoz és gravírozáshoz.',
        'faq' => [
            [
                'question' => 'Hogyan írjak dátumot római számokkal?',
                'answer' => 'Pontokkal, perjelekkel vagy kötőjelekkel adja meg, például 12.25.2020. Minden részt átalakítunk, az elválasztójeleket pedig megtartjuk: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Mi a legnagyobb szám?',
                'answer' => '3999 (MMMCMXCIX), ez a legnagyobb szám a szabványos római számokban.',
            ],
        ],
        'labels' => [
            'range' => 'Az :value érték kívül esik a tartományon. A római számok 1 és 3999 közé esnek.',
            'invalid' => 'Nem szám vagy római szám: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Lejátszási sebesség számológép',
        'title' => 'Lejátszási sebesség számológép videókhoz és podcastekhez',
        'description' => 'Megtudhatod, mennyi ideig tart egy videó, kurzus vagy podcast 1,25×, 1,5×, 2× vagy bármilyen más sebességgel.',
        'faq' => [
            [
                'question' => 'Milyen időformátumokat adhatok meg?',
                'answer' => '1:23:45, 23:45, másodpercek száma vagy 1h 20m 30s.',
            ],
            [
                'question' => 'Össze tudom adni a lejátszólistát?',
                'answer' => 'Soronként egy időtartamot adj meg, és mindegyiket megkapod az új sebességgel.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem időtartam: :value',
            'saves' => ':time megtakarítás',
            'adds' => ':time hozzáadása',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON többsoros karakterlánc',
        'title' => 'JSON többsoros karakterlánc átalakító – szöveg escape-elése JSON-hoz',
        'description' => 'Alakítsd át a többsoros szöveget JSON-karakterlánccá \\n jelölésekkel és escape-elt idézőjelekkel, vagy alakítsd vissza a JSON-karakterláncot szöveggé.',
        'faq' => [
            [
                'question' => 'Miért nem nyúlhúzódhatnak a JSON-karakterláncok több soron át?',
                'answer' => 'A JSON nem engedi a nyers sortöréseket karakterláncokban. Ezeket \\n-ként kell megadni, az idézőjeleket pedig \\"-ként.',
            ],
            [
                'question' => 'Vissza tudom alakítani?',
                'answer' => 'Igen. A Dekódolás opció kiválasztásával vagy a Csere gombbal a JSON-karakterláncot visszaalakíthatod normál szöveggé.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ez nem érvényes JSON-karakterlánc',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Többsoros szöveg egysoros szöveggé',
        'title' => 'Többsoros szöveg egysorossá alakító – sorok összefűzése online',
        'description' => 'Több sort összefűzhetsz egy sorba szóközzel, vesszővel vagy bármilyen más elválasztóval.',
        'faq' => [
            [
                'question' => 'Készíthetek vesszővel elválasztott listát?',
                'answer' => 'Igen. Elválasztóként válaszd a Vessző vagy a Vessző + szóköz lehetőséget.',
            ],
            [
                'question' => 'Mit csinál a Sorok szegélyezése?',
                'answer' => 'Eltávolítja a szóközöket minden sor elejéről és végéről, és kihagyja az üres sorokat.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kisbetűs szöveg generátor',
        'title' => 'Kisbetűs szöveg generátor – apró szöveg, felső és alsó index',
        'description' => 'Készíts kisbetűs szöveget kiskapitälis, felső- és alsóindexes betűkkel, amelyeket bárhová beilleszthetsz.',
        'faq' => [
            [
                'question' => 'Miért maradnak egyes betűk normálisak?',
                'answer' => 'A Unicode nem tartalmazza minden betű kisméretű változatát, különösen az alsóindexes formákat. Ezeket a betűket változatlanul hagyjuk.',
            ],
            [
                'question' => 'Hol használhatom?',
                'answer' => 'Közösségi média profilokban, felhasználónevekben, csevegésekben és dokumentumokban. Ez sima Unicode szöveg, nem betűtípus.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kiskapitális',
            'superscript' => 'Felső index',
            'subscript' => 'Alsó index',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Függőleges szöveg generátor',
        'title' => 'Függőleges szöveg generátor – írj szöveget fentről lefelé',
        'description' => 'Írj szöveget függőlegesen, fentről lefelé. Minden sor egy oszlopot alkot, balról jobbra vagy jobbról balra.',
        'faq' => [
            [
                'question' => 'Hogyan készítek több oszlopot?',
                'answer' => 'Írd minden oszlopot külön bemeneti sorba.',
            ],
            [
                'question' => 'Működik japán és kínai szöveggel is?',
                'answer' => 'Igen. A hagyományos függőleges elrendezéshez válaszd a Jobbról balra opciót.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch szöveggenerátor',
        'title' => 'Glitch szöveggenerátor – Nyugtalanító Zalgo szöveg',
        'description' => 'Alakítsd a szöveget nyugtalanító glitch (Zalgo) szöveggé, egymásra halmozott Unicode jelekkel. Másold és illeszd be bárhová.',
        'faq' => [
            [
                'question' => 'Hogyan működik a glitch szöveg?',
                'answer' => 'Minden betű fölé, közé és alá Unicode kombinálójeleket kerülnek. Ezek egymásra halmozódnak, és átlógnak a közeli sorokba.',
            ],
            [
                'question' => 'Mindenhol megjelenik?',
                'answer' => 'A legtöbb alkalmazás megjeleníti, de egyes oldalak korlátozzák vagy eltávolítják a kombinálójeleket. A legjobb eredmény érdekében használd az Alacsony intenzitás beállítást.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Olvashatósági pontszám',
        'title' => 'Flesch–Kincaid osztályzat és olvashatósági számító',
        'description' => 'Kiszámítja az angol szöveg Flesch-féle olvashatósági pontszámát és Flesch–Kincaid osztályzatát.',
        'faq' => [
            [
                'question' => 'Mi számít jó pontszámnak?',
                'answer' => 'Általános olvasók számára törekedj 60 vagy afeletti olvashatósági pontszámra, vagy legfeljebb 8-as osztályzatszintre.',
            ],
            [
                'question' => 'Működik más nyelveken is?',
                'answer' => 'A képleteket angol szövegekre dolgozták ki. Más nyelvek esetén az eredmények nem megbízhatók.',
            ],
        ],
        'labels' => [
            'no_words' => 'Írj be egy kis angol szöveget',
            'reading_ease' => 'Flesch-féle olvashatóság',
            'grade_level' => 'Flesch–Kincaid osztályzatszint',
            'sentences' => 'Mondatok',
            'words' => 'Szavak',
            'syllables' => 'Szótagok',
            'words_per_sentence' => 'Szavak mondatonként',
            'syllables_per_word' => 'Szótagok szavanként',
            'very_easy' => 'Nagyon könnyű',
            'easy' => 'Könnyű',
            'fairly_easy' => 'Viszonylag könnyű',
            'standard' => 'Közérthető angol',
            'fairly_difficult' => 'Viszonylag nehéz',
            'difficult' => 'Nehéz',
            'very_difficult' => 'Nagyon nehéz',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Véletlenszerű színgenerátor',
        'title' => 'Véletlenszerű színgenerátor – HEX, RGB és HSL',
        'description' => 'Véletlenszerű színeket generál HEX, RGB vagy HSL formátumban, bármely színből vagy csak pasztell, élénk vagy sötét árnyalatokban.',
        'faq' => [
            [
                'question' => 'Hogyan választódnak ki a színek?',
                'answer' => 'Az árnyalat, a telítettség és a világosság véletlenszerűen kerül kiválasztásra a megadott tónus tartományán belül.',
            ],
            [
                'question' => 'Lemásolhatok egy színt?',
                'answer' => 'Igen. Kattints egy színmintára az értékének másolásához.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Memorable Password Generator',
        'title' => 'Memorable Password Generator - Véletlen jelmondatok',
        'description' => 'Erős jelszavak létrehozása véletlen szavakból, amelyeket könnyű megjegyezni és begépelni.',
        'faq' => [
            [
                'question' => 'Biztonságosak ezek a jelszavak?',
                'answer' => 'Igen, ha elég hosszúak. Minden szó körülbelül 8,8 bit véletlenszerűséget ad hozzá; 5 szó és egy szám körülbelül 51 bitet jelent. Fontos fiókokhoz használjon 6 vagy több szót.',
            ],
            [
                'question' => 'Elküldik valahová a jelszavakat?',
                'answer' => 'Nem. Ezeket a böngészőben, annak biztonságos véletlenszám-generátorával készítjük.',
            ],
        ],
        'labels' => [
            'strength' => 'Minden jelszó körülbelül :bits bit véletlenszerűséget tartalmaz.',
        ],
    ],

    'username-generator' => [
        'name' => 'Felhasználónév-generátor',
        'title' => 'Véletlen felhasználónév-generátor játékokhoz és Twitchhez',
        'description' => 'Egyedi felhasználóneveket készíthet játékokhoz, Twitchhez, közösségi médiához vagy teszt fiókokhoz.',
        'faq' => [
            [
                'question' => 'Hogyan készülnek a nevek?',
                'answer' => 'Véletlenszerű melléknevet és főnevet kapcsolunk össze, opcionálisan egy számmal, hogy egyedibbek legyenek.',
            ],
            [
                'question' => 'Elérhetők ezek a nevek?',
                'answer' => 'Véletlenszerűek, ezért ellenőrizze le azon az oldalon, amelyet használni szeretne.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Igen vagy nem generátor',
        'title' => 'Igen vagy nem generátor - Véletlen döntéshozó',
        'description' => 'Nem tud dönteni? Kapjon véletlenszerű igen vagy nem választ, „talán” lehetőséggel.',
        'faq' => [
            [
                'question' => 'Tényleg véletlenszerű a válasz?',
                'answer' => 'Igen. Minden válasz egyformán valószínű, és a böngésző biztonságos véletlenszám-generátorával választjuk ki.',
            ],
            [
                'question' => 'Mondhat talánt is?',
                'answer' => 'Igen. Kapcsolja be a „Talán” opciót.',
            ],
        ],
        'labels' => [
            'yes' => 'Igen',
            'no' => 'Nem',
            'maybe' => 'Talán',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Igazság vagy merészség generátor',
        'title' => 'Igazság vagy merészség generátor - Véletlen kérdések és merész feladatok',
        'description' => 'Véletlenszerű igazságkérdéseket és merész feladatokat buliakra és játékestékre. Családbarát.',
        'faq' => [
            [
                'question' => 'Családbarátak a kérdések?',
                'answer' => 'Igen. Minden kérdés és feladat barátoknak és családnak egyaránt megfelel.',
            ],
            [
                'question' => 'Milyen nyelvűek a feladatok?',
                'answer' => 'A kérdések és feladatok angol nyelvűek.',
            ],
        ],
        'labels' => [
            'truth' => 'Igazság',
            'dare' => 'Merészség',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Véletlen nyelvtörő',
        'title' => 'Véletlen nyelvtörő generátor',
        'description' => 'Kapjon egy véletlenszerű klasszikus angol nyelvtörőt a kiejtés gyakorlásához vagy barátai kihívásához.',
        'faq' => [
            [
                'question' => 'Hogyan használjam ezeket?',
                'answer' => 'Mondja el mindegyiket háromszor, minden alkalommal gyorsabban. Kiválóak beszédgyakorlásra és előadás előtti bemelegítésre.',
            ],
            [
                'question' => 'Milyen nyelvűek?',
                'answer' => 'Ezek klasszikus angol nyelvtörők.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Véletlenszerű közmondásgenerátor',
        'title' => 'Véletlenszerű közmondásgenerátor – angol közmondások',
        'description' => 'Véletlenszerű, hagyományos angol közmondás inspirációhoz, tanulságokhoz vagy íráshoz.',
        'faq' => [
            [
                'question' => 'Honnan származnak a közmondások?',
                'answer' => 'Jól ismert, hagyományos angol mondások.',
            ],
            [
                'question' => 'Kaphatok egy másikat is?',
                'answer' => 'Igen. A Generálás gombra kattintva új közmondást kapsz.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Véletlenszerű kvízkérdés-generátor',
        'title' => 'Véletlenszerű kvízkérdések válaszokkal',
        'description' => 'Véletlenszerű, általános műveltségi kvízkérdéseket kapsz válaszokkal kvízekhez és társasjáték-estekre.',
        'faq' => [
            [
                'question' => 'Mely témakörök szerepelnek?',
                'answer' => 'Tudomány, földrajz, természet, az emberi test, számok és még sok más.',
            ],
            [
                'question' => 'Milyen nyelven vannak a kérdések?',
                'answer' => 'A kérdések angol nyelvűek.',
            ],
        ],
        'labels' => [
            'question' => 'Kérdés',
            'answer' => 'Válasz',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Véletlenszerű szógenerátor',
        'title' => 'Véletlenszerű szógenerátor – főnevek, francia és spanyol szavak',
        'description' => 'Véletlenszerű angol főneveket, mellékneveket vagy igéket kapsz, illetve francia és spanyol szavakat jelentésükkel.',
        'faq' => [
            [
                'question' => 'Mire használhatom a véletlenszerű szavakat?',
                'answer' => 'Rajzolási ötletekre, íráshoz, szójátékokhoz, nevekhez és nyelvgyakorláshoz.',
            ],
            [
                'question' => 'Vannak fordításai a francia és spanyol szavaknak?',
                'answer' => 'Igen. Mindegyik zárójelben mutatja az angol jelentését.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Véletlenszerű japán névgenerátor',
        'title' => 'Véletlenszerű japán névgenerátor kandzsikkal',
        'description' => 'Véletlenszerű japán neveket kapsz kandzsival, romadzsi átírással, gyakori vezeték- és utónevek felhasználásával.',
        'faq' => [
            [
                'question' => 'Valódi japán nevek ezek?',
                'answer' => 'Igen. Gyakori japán vezetéknevek és népszerű utónevek kombinációi.',
            ],
            [
                'question' => 'Miért áll elöl a vezetéknév?',
                'answer' => 'Japánul a vezetéknév áll elöl. A zárójelben lévő romadzsi az angolban szokásos utónév-vezetéknév sorrendet követi.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasy névgenerátor',
        'title' => 'Fantasy névgenerátor – törpe, varázsló, vámpír és D&D nevek',
        'description' => 'Nevek készítése fantasy karakterekhez: tündék, törpék, varázslók, vámpírok, sárkányszületettek, tieflingek, istenek és még sok más.',
        'faq' => [
            [
                'question' => 'Egyediek a nevek?',
                'answer' => 'Szótagokból és címekből épülnek fel, így sok új kombinációt kapsz.',
            ],
            [
                'question' => 'Használhatom őket a játékomban vagy könyvemben?',
                'answer' => 'Igen. A nevek generáltak, így szabadon felhasználhatod őket.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Helynévgenerátor',
        'title' => 'Fantasy város-, királyság- és iskolanévgenerátor',
        'description' => 'Névgenerátor városokhoz, királyságokhoz, nevezetes helyekhez, varázsiskolákhoz és iskolákhoz, valamint történetekhez illő helyszín-ötletekkel.',
        'faq' => [
            [
                'question' => 'Mi az a történetbeli helyszín?',
                'answer' => 'Egyetlen mondatos ötlet arról, hol játszódik a történet, például egy lebegő város, ahol száz éve nem esett eső.',
            ],
            [
                'question' => 'Felhasználhatom a neveket a játékomban vagy a könyvemben?',
                'answer' => 'Igen. A nevek véletlenszerűen készülnek, így szabadon használhatod őket.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Könyvcím-generátor',
        'title' => 'Könyvcím-generátor - Fantasy, krimi, romantikus és sci-fi',
        'description' => 'Könyvcím-ötleteket kaphatsz fantasy, krimi, romantikus, sci-fi és thriller történetekhez.',
        'faq' => [
            [
                'question' => 'Valódi könyvek címei ezek?',
                'answer' => 'Nem. Sablonok alapján készülnek, bár egy-egy rövid cím véletlenül egyezhet egy létező könyvével.',
            ],
            [
                'question' => 'Választhatok műfajt?',
                'answer' => 'Igen, vagy a Bármi opciót választva keveredett ötleteket kapsz.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween-jelmez generátor',
        'title' => 'Véletlenszerű Halloween-jelmezötlet-generátor',
        'description' => 'Véletlenszerű Halloween-jelmezötleteket kaphatsz egy személynek vagy egy egész csoportnak.',
        'faq' => [
            [
                'question' => 'Milyen jellegű ötleteket ad?',
                'answer' => 'Egy csavart és egy klasszikus figurát, például diszkó vámpírt vagy álmos múmiát.',
            ],
            [
                'question' => 'Van csoportos jelmez is?',
                'answer' => 'Igen. Kapcsold be a Csoportos jelmez opciót, és barátoknak vagy családoknak szóló ötleteket kapsz.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Véletlenszerű sportok generátor',
        'title' => 'Véletlenszerű sportválasztó',
        'description' => 'Válassz véletlenszerű sportokat játékokhoz, testnevelés órákhoz, rajzfeladatokhoz vagy új dolgok kipróbálásához.',
        'faq' => [
            [
                'question' => 'Hány sport van?',
                'answer' => 'Több mint 60, az íjászattól a jógáig.',
            ],
            [
                'question' => 'Lehet ismétlődés nélkül választani?',
                'answer' => 'Igen. Minden listában egy sport sem ismétlődik.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Hosszúságváltó',
        'title' => 'Hosszúságváltó: méter, láb, hüvelyk, mérföld és más mértékegységek',
        'description' => 'Váltás metrikus és angolszász hosszúságmértékek között: milliméter, centiméter, méter, kilométer, hüvelyk, láb, yard, mérföld és tengeri mérföld.',
        'faq' => [
            [
                'question' => 'Hány centiméter van egy hüvelykben?',
                'answer' => 'Pontosan 2,54. A hüvelyket 1959 óta 25,4 mm-ben határozzák meg.',
            ],
            [
                'question' => 'Keverhetek mértékegységeket egy listában?',
                'answer' => 'Igen. Tegyél egy számot után mértékegységet, például 6 ft vagy 12 in, és a sor az adott egységből lesz átváltva.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válassz mértékegységet, amelyből és amelyre váltani szeretnél',
        ],
    ],

    'weight-converter' => [
        'name' => 'Tömegváltó',
        'title' => 'Tömegváltó: kilogramm, font, uncia, stone és más mértékegységek',
        'description' => 'Váltás tömeg között: gramm, kilogramm, tonna, uncia, font, stone, amerikai és brit tonna, valamint karát.',
        'faq' => [
            [
                'question' => 'Hány font van egy kilogrammban?',
                'answer' => 'Körülbelül 2,2046. Egy font pontosan 0,45359237 kg.',
            ],
            [
                'question' => 'Mi a különbség az amerikai és a brit tonna között?',
                'answer' => 'Az amerikai (rövid) tonna 2000 font, azaz körülbelül 907 kg. A brit (hosszú) tonna 2240 font, azaz körülbelül 1016 kg. A metrikus tonna 1000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amiből és amire átvált',
        ],
    ],

    'volume-converter' => [
        'name' => 'Térfogat-átváltó',
        'title' => 'Térfogat-átváltó: liter, gallon, csésze, folyadékunca és más egységek',
        'description' => 'Átváltás folyadék- és főzési térfogatok között: milliliter, liter, köbméter, teáskanál, evőkanál, csésze, pint, quart, valamint amerikai és brit gallon.',
        'faq' => [
            [
                'question' => 'Egyenlő az amerikai és a brit gallon?',
                'answer' => 'Nem. Egy amerikai gallon körülbelül 3,785 liter, a brit (imperiális) gallon pedig körülbelül 4,546 liter. A pint és a folyadékunca is eltér, ezért válassza ki a megfelelő egységet.',
            ],
            [
                'question' => 'Melyik csészét használják?',
                'answer' => 'Az amerikai szokásos csésze, ami egy amerikai gallon 1/16-od része, körülbelül 236,6 ml.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amiből és amire átvált',
        ],
    ],

    'area-converter' => [
        'name' => 'Területátváltó',
        'title' => 'Területátváltó: négyzetméter, négyzetláb, acre, hektár és más egységek',
        'description' => 'Területek átváltása négyzetmilliméter, négyzetcentiméter, négyzetméter és négyzetkilométer, hektár, négyzethüvelyk, láb, yard, mérföld és acre között.',
        'faq' => [
            [
                'question' => 'Hány négyzetláb van egy négyzetméterben?',
                'answer' => 'Körülbelül 10,764.',
            ],
            [
                'question' => 'Mekkora egy acre?',
                'answer' => '43 560 négyzetláb, azaz körülbelül 4047 m² vagy 0,405 hektár.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amiből és amire átvált',
        ],
    ],

    'time-converter' => [
        'name' => 'Időátváltó',
        'title' => 'Időegység-átváltó: másodperc, perc, óra, nap, év és más egységek',
        'description' => 'Időtartamok átváltása nanoszekundum, milliszekundum, másodperc, perc, óra, nap, hét, hónap, év, évtized és évszázad között.',
        'faq' => [
            [
                'question' => 'Mennyi ideig tart itt egy hónap vagy egy év?',
                'answer' => 'Az átlagos gregorián év 365,2425 nap, a hónap pedig ennek tizenkettede, körülbelül 30,44 nap. Pontos naptári időtartamokhoz használja a napokat.',
            ],
            [
                'question' => 'Át tudom alakítani az időbélyeget dátummá?',
                'answer' => 'Ehhez használja az Unix időbélyeg-átalakítót. Ez az eszköz időtartamokat vált át.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amiből és amire átvált',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Hőmérséklet-átváltó',
        'title' => 'Hőmérséklet-átváltó: Celsius, Fahrenheit, Kelvin és Rankine',
        'description' => 'Átváltás Celsius, Fahrenheit, Kelvin és Rankine között.',
        'faq' => [
            [
                'question' => 'Mi a képlet Celsiusból Fahrenheitbe váltáshoz?',
                'answer' => '°F = °C × 9/5 + 32. Például 20 °C az 68 °F.',
            ],
            [
                'question' => 'Átválthatók negatív hőmérsékletek is?',
                'answer' => 'Igen. Adjon meg mínuszjelet, például -40. -40 fokon a Celsius- és a Fahrenheit-skála találkozik.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amelyből és amelybe át szeretne váltani',
        ],
    ],

    'speed-converter' => [
        'name' => 'Sebességváltó',
        'title' => 'Sebességváltó: km/h, mph, m/s, csomó és Mach',
        'description' => 'Váltson át sebességeket méter/másodperc, kilométer/óra, mérföld/óra, csomó, láb/másodperc és Mach között.',
        'faq' => [
            [
                'question' => 'Hogyan váltom át a km/h-t mph-ra?',
                'answer' => 'Osszon 1,609344-gyel. Például 100 km/h körülbelül 62,14 mph.',
            ],
            [
                'question' => 'Mekkora sebesség a Mach 1 itt?',
                'answer' => '343 m/s, a hang sebessége száraz levegőben 20 °C-on. A valós érték a hőmérséklettől és a magasságtól függően változik.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amelyből és amelybe át szeretne váltani',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Adattároló-váltó',
        'title' => 'Adattároló-váltó: bájt, KB, MB, GB, TB és GiB',
        'description' => 'Váltson át fájl- és lemezméreteket bit, bájt, kilobájt, megabájt, gigabájt és terabájt között, valamint ezek bináris változataira: KiB, MiB, GiB és TiB.',
        'faq' => [
            [
                'question' => 'Miért mutat az 1 TB-os meghajtóm körülbelül 931 GB-ot?',
                'answer' => 'A meghajtógyártók decimális egységeket használnak (1 TB = 10¹² bájt), sok rendszer viszont bináris egységeket mutat (1 TiB = 2⁴⁰ bájt). Az 1 TB körülbelül 0,909 TiB, ami „931 GB”-ként jelenik meg.',
            ],
            [
                'question' => 'Mi a különbség a b és a B között?',
                'answer' => 'A kisbetűs b a bit, a nagybetűs B pedig a bájt, ami 8 bit. A hálózati sebességeket általában bitben adják meg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nem szám: :value',
            'invalid_unit' => 'Ismeretlen mértékegység: :value',
            'unknown_unit' => 'Válasszon mértékegységet, amelyből és amelybe át szeretne váltani',
        ],
    ],

    'currency-converter' => [
        'name' => 'Valutaváltó',
        'title' => 'Valutaváltó: USD, EUR, GBP, JPY, VND és 60 pénznem',
        'description' => 'Váltson pénzt 60 pénznem között, köztük amerikai dollár, euró, font, jen és vietnámi dong, naponta frissülő árfolyamokkal.',
        'faq' => [
            [
                'question' => 'Milyen gyakran frissülnek az árfolyamok?',
                'answer' => 'Naponta egyszer. Ezek középárfolyamok a vételi és eladási ár között, így bankja vagy kártyája kicsit eltérő árfolyamot alkalmazhat.',
            ],
            [
                'question' => 'Megoszthatok egy átváltást?',
                'answer' => 'Igen. Az oldal címe tartalmazza az összeget és a pénznemeket, így könyvjelzőzheti vagy elküldheti a linket.',
            ],
        ],
        'labels' => [
            'amount' => 'Összeg',
            'rate_updated' => 'Középárfolyam · frissítve: :date',
            'common_amounts' => 'Gyakori összegek',
            'other_currencies' => 'Más pénznemekben',
            'invalid' => 'Nem összeg: :value',
            'rates_unavailable' => 'Az árfolyamokat nem sikerült betölteni. Ellenőrizze a kapcsolatot, és próbálja újra.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy díjkalkulátor',
        'title' => 'Etsy díjkalkulátor - Etsy díjak, profit és nullszaldós ár',
        'description' => 'Számold ki az Etsy listázási, tranzakciós, fizetésfeldolgozási és Offsite Ads díjait, és nézd meg a profitodat és a árrésedet minden eladásnál.',
        'faq' => [
            [
                'question' => 'Milyen díjakat számít fel az Etsy eladásonként?',
                'answer' => '0,20 USD listázási díjat, a termék árának és a szállítási költségnek 6,5%-os tranzakciós díját, valamint fizetésfeldolgozási díjat, ami az USA-ban 3% + 0,25 USD. Az Offsite Ads további 12% vagy 15%, ha egy hirdetés hozza az eladást.',
            ],
            [
                'question' => 'Mit adjak meg költségként?',
                'answer' => 'Mindent, amibe a termék neked kerül: alapanyagok, csomagolás és a általad fizetett postaköltség. Ha a szállítás vagy a költségek nem relevánsak, hagyd 0-n.',
            ],
            [
                'question' => 'Mi a nullszaldós ár?',
                'answer' => 'A legalacsonyabb termékár, amelynél az eladás fedezi az összes Etsy díjat és a költségeidet, vagyis a profitod nulla.',
            ],
            [
                'question' => 'Mindig pontosak a díjak?',
                'answer' => 'Az Etsy közzétett alapdíjait követik. Egyes országokban szabályozói működési díj vagy valutaváltási díj is felmerülhet, az általános forgalmi adó pedig nincs benne, ezért a végső összeget ellenőrizd az Etsy fizetési fiókodban.',
            ],
        ],
        'fields' => [
            'price' => 'Termék ára',
            'shipping' => 'Felszámított szállítási díj',
            'costs' => 'Költségeid',
        ],
        'labels' => [
            'order_total' => 'Rendelés összesen',
            'total_fees' => 'Összes díj',
            'of_order' => 'a rendelés :percent-a',
            'costs' => 'Költségeid',
            'profit' => 'Profit',
            'margin' => 'Árrés',
            'break_even' => 'Nullszaldós ár',
            'break_even_hint' => 'Legalacsonyabb ár veszteség nélkül',
            'listing_fee' => 'Listázási díj',
            'transaction_fee' => 'Tranzakciós díj',
            'processing_fee' => 'Fizetésfeldolgozás',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify díjkalkulátor',
        'title' => 'Shopify díjkalkulátor - tranzakciós díjak és profit rendelésenként',
        'description' => 'Számold ki a Shopify Payments kártyadíjait és a harmadik fél tranzakciós díjait a Basic, Grow és Advanced csomagoknál, és nézd meg a profitodat rendelésenként.',
        'faq' => [
            [
                'question' => 'Mennyit vesz le a Shopify eladásonként?',
                'answer' => 'A Shopify Payments használatával az USA-ban az online kártyás fizetés díja Basic csomagnál 2,9% + 0,30 USD, Grow csomagnál 2,7% + 0,30 USD, Advanced csomagnál 2,5% + 0,30 USD.',
            ],
            [
                'question' => 'Mi az a harmadik fél tranzakciós díja?',
                'answer' => 'Ha másik fizetési szolgáltatót használsz, például a PayPalt, a Shopify Basic csomagnál 2%-ot, Grow csomagnál 1%-ot, Advanced csomagnál 0,6%-ot számít fel a szolgáltató saját díja mellett.',
            ],
            [
                'question' => 'Benne van a havi csomagdíj?',
                'answer' => 'Nem. A kalkulátor az egyes rendelésekre jutó díjakat mutatja. Told el a havi csomagdíjat a rendeléseid számával, hogy megkapd a rendelésenkénti költségét.',
            ],
        ],
        'fields' => [
            'price' => 'Termék ára',
            'shipping' => 'Felszámított szállítási díj',
            'costs' => 'Költségeid',
        ],
        'labels' => [
            'order_total' => 'Rendelés összesen',
            'total_fees' => 'Összes díj',
            'of_order' => 'A rendelés :percent-a',
            'costs' => 'Saját költségei',
            'profit' => 'Profit',
            'margin' => 'Árrés',
            'break_even' => 'Nullszaldós ár',
            'break_even_hint' => 'A legalacsonyabb veszteségmentes ár',
            'card_fee' => 'Kártyadíj',
            'third_party_fee' => 'Harmadik fél díja',
            'paypal_fee' => 'PayPal-díj',
            'gateway_note' => 'A fizetési szolgáltató saját díjait nem tartalmazza.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay díjkalkulátor',
        'title' => 'eBay díjkalkulátor - Végső értékesítési díj és profit',
        'description' => 'Számítsa ki az eBay végső értékesítési díját, a rendelésenkénti díjat és a Promoted Listings költségeit, és nézze meg a profitját és a nullszaldós árat.',
        'faq' => [
            [
                'question' => 'Mennyi az eBay végső értékesítési díja?',
                'answer' => 'Az Egyesült Államokban a legtöbb kategóriában a vevő által fizetett végösszeg 13,6%-a 7500 dollárig, efölött pedig 2,35%. Egyes kategóriák más díjat használnak, ezért a százalék módosítható.',
            ],
            [
                'question' => 'Mi az a rendelésenkénti díj?',
                'answer' => '10 dollár vagy az alatti rendelésnél 0,30 dollár, nagyobb rendelésnél 0,40 dollár.',
            ],
            [
                'question' => 'Hogyan számít a Promoted Listings?',
                'answer' => 'Adja meg a hirdetési díjat. A kalkulátor a rendelés végösszege után számolja fel, mert a promótált eladásokat így számlázzák.',
            ],
            [
                'question' => 'Az értékesítési adó benne van?',
                'answer' => 'Nem. Az eBay a beszedett értékesítési adó után is felszámolja a végső értékesítési díjat, ezért a tényleges díj kicsit magasabb lehet.',
            ],
        ],
        'fields' => [
            'price' => 'Termék ára',
            'shipping' => 'Felszámolt szállítási díj',
            'costs' => 'Saját költségei',
        ],
        'labels' => [
            'order_total' => 'Rendelés végösszege',
            'total_fees' => 'Összes díj',
            'of_order' => 'A rendelés :percent-a',
            'costs' => 'Saját költségei',
            'profit' => 'Profit',
            'margin' => 'Árrés',
            'break_even' => 'Nullszaldós ár',
            'break_even_hint' => 'A legalacsonyabb veszteségmentes ár',
            'final_value_fee' => 'Végső értékesítési díj',
            'per_order_fee' => 'Rendelésenkénti díj',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal díjkalkulátor',
        'title' => 'PayPal díjkalkulátor - Díjak és mekkora összeget kérjen',
        'description' => 'Nézze meg, mennyit von le a PayPal egy fizetésből, vagy mekkora összeget kérjen, hogy a díjak után pontosan a kívánt összeget kapja meg.',
        'faq' => [
            [
                'question' => 'Mennyibe kerül a PayPal?',
                'answer' => 'Az Egyesült Államokban a PayPal Checkout fizetések díja 3,49% + 0,49 dollár, a kártyás fizetéseké 2,99% + 0,49 dollár, a termék- és szolgáltatásfizetéseké 2,99%. Nemzetközi fizetésnél további 1,5% jön hozzá.',
            ],
            [
                'question' => 'Hogyan kaphatok pontos összeget?',
                'answer' => 'Válassza a „Kérendő összeg” lehetőséget, és adja meg, mennyit szeretne kapni. A kalkulátor kiszámolja, mekkora összeget kell kérnie ahhoz, hogy a díjak levonása után pontosan ennyi érkezzen meg Önhöz.',
            ],
            [
                'question' => 'Melyik fizetési típust válasszam?',
                'answer' => 'PayPal Checkout a weboldalán lévő PayPal-gombbal történő fizetéshez, kártyás fizetés a PayPalon keresztül fizetett kártyás tranzakciókhoz, áruk és szolgáltatások pedig a PayPal-számláról Önnek küldött kifizetésekhez.',
            ],
        ],
        'fields' => [
            'amount' => 'Fizetett összeg',
            'target' => 'Fogadni kívánt összeg',
        ],
        'labels' => [
            'payment' => 'Fizetés',
            'fee' => 'PayPal-díj',
            'you_receive' => 'Ennyit kap',
            'request' => 'Kérendő összeg',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Haszonkulcs-kalkulátor',
        'title' => 'Haszonkulcs-kalkulátor - árrés, árrésszázalék és eladási ár',
        'description' => 'Számítsa ki a nyereséget, a árrést és a felárat a költségből és az árból, vagy határozza meg az eladási árat a kívánt árrés vagy felár alapján.',
        'faq' => [
            [
                'question' => 'Mi a különbség az árrés és a felár (markup) között?',
                'answer' => 'Az árrés a nyereség az eladási ár százalékában. A felár a nyereség a költség százalékában. Egy 40 dollárba kerülő, 100 dollárért eladott termék árrése 60%, felára 150%.',
            ],
            [
                'question' => 'Hogyan számolhatom ki az árat a kívánt árrés alapján?',
                'answer' => 'Válassza az „Ár az árrésből” lehetőséget, majd adja meg a költséget és a kívánt árrést. Az ár: költség ÷ (1 − árrés).',
            ],
            [
                'question' => 'Miért nem lehet az árrés 100%?',
                'answer' => 'A 100%-os árrés azt jelentené, hogy a termék semmibe sem kerül, ezért valós költség mellett semmilyen ár nem érheti el ezt.',
            ],
        ],
        'fields' => [
            'cost' => 'Költség',
            'price' => 'Eladási ár',
            'margin' => 'Kívánt árrés',
            'markup' => 'Kívánt felár',
        ],
        'labels' => [
            'margin_too_high' => 'Az árrésnek 100% alatt kell lennie',
            'cost' => 'Költség',
            'price' => 'Ár',
            'profit' => 'Nyereség',
            'margin' => 'Árrés',
            'markup' => 'Felár',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Hitelkalkulátor',
        'title' => 'Hitelkalkulátor - havi törlesztőrészlet, kamat és futamidő',
        'description' => 'Számítsd ki a hitel havi törlesztőrészletét, a teljes kamatot és a teljes költséget, és nézd meg, hogyan rövidítik le a futamidőt a extra befizetések.',
        'faq' => [
            [
                'question' => 'Hogyan számítódik a havi törlesztőrészlet?',
                'answer' => 'A szokásos annuitásos képletet használja: törlesztőrészlet = P × r ÷ (1 − (1 + r)^−n), ahol P a hitelösszeg, r a havi kamatláb (éves kamatláb ÷ 12), n pedig a hónapok száma.',
            ],
            [
                'question' => 'Mit változtat a havi extra törlesztés?',
                'answer' => 'Minden extra összeg közvetlenül a tőketartozást csökkenti, így havonta kevesebb kamat halmozódik fel. A hitel hamarabb lejár, és összesen kevesebbe kerül.',
            ],
            [
                'question' => 'Tartalmazza a díjakat, a biztosítást vagy az adókat?',
                'answer' => 'Nem. Csak a tőkét és a kamatot számolja fix kamatlábbal. A hitelkezelési díjakat, a biztosítást és az ingatlanadót add hozzá külön.',
            ],
            [
                'question' => 'Mi van, ha a kamatláb 0%?',
                'answer' => 'A hitelösszeget egyszerűen elosztja a hónapok számával, kamatot pedig nem számít fel.',
            ],
        ],
        'fields' => [
            'amount' => 'Hitelösszeg',
            'rate' => 'Éves kamatláb',
            'term_years' => 'Futamidő (év)',
            'term_months' => 'Futamidő (hónap)',
            'extra' => 'Havi extra törlesztés',
        ],
        'labels' => [
            'term_required' => 'Adj meg legalább 1 hónapos futamidőt',
            'term_too_long' => 'A futamidő legfeljebb 100 év lehet',
            'monthly_payment' => 'Havi törlesztőrészlet',
            'includes_extra' => 'Ebből :amount extra',
            'total_interest' => 'Teljes kamat',
            'of_total' => 'a teljes kifizetett összeg :percent-a',
            'interest_saved' => '​:amount kevesebb kamat',
            'total_paid' => 'Összes kifizetett összeg',
            'payoff_time' => 'Visszafizetési idő',
            'payments' => ':count havi törlesztőrészlet',
            'time_saved' => '​:time hamarabb',
            'principal' => 'Hitelösszeg',
            'interest' => 'Kamat',
            'note' => 'Fix kamatlábat, havi törlesztést és díjmentes hitelt feltételez.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Jelzáloghitel-kalkulátor',
        'title' => 'Jelzáloghitel-kalkulátor - havi törlesztőrészlet adókkal és biztosítással',
        'description' => 'Számítsd ki a havi jelzáloghitel-törlesztőrészletet az ingatlan árából, az önrészből, a kamatlábból és a futamidőből, az ingatlanadót, a biztosítást és a közös költséget is beleértve.',
        'faq' => [
            [
                'question' => 'Mit tartalmaz a havi törlesztőrészlet?',
                'answer' => 'A hitel tőke- és kamatrészét, valamint az éves ingatlanadó és lakásbiztosítás egytizenketted részét, továbbá az esetleges havi közös költséget.',
            ],
            [
                'question' => 'Mekkora önrészre van szükségem?',
                'answer' => 'Ez a hitelezőtől és a hitel típusától függ. A 20% gyakori, mert így általában elkerülhető a jelzálog-biztosítás (PMI), de sok hitel ennél kevesebbet is elfogad.',
            ],
            [
                'question' => 'A PMI benne van?',
                'answer' => 'Nem. Ha az önrészed 20% alatti, a hitelező PMI-t számolhat fel. Ennek éves költségét add hozzá a lakásbiztosítás mezőhöz, hogy beleszámítson.',
            ],
            [
                'question' => 'Működik változó kamatozású jelzáloghitelnél is?',
                'answer' => 'Végig fix kamatlábat feltételez a teljes futamidőre. Változó kamatozású jelzáloghitelnél csak az aktuális kamatlábhoz tartozó törlesztőrészletet mutatja.',
            ],
        ],
        'fields' => [
            'price' => 'Ingatlan ára',
            'down_payment' => 'Önrész',
            'rate' => 'Éves kamatláb',
            'term_years' => 'Futamidő (év)',
            'property_tax' => 'Éves ingatlanadó',
            'insurance' => 'Éves lakásbiztosítás',
            'hoa' => 'Társasház közös költsége havonta',
        ],
        'labels' => [
            'down_payment_too_high' => 'Az önrész legfeljebb 100% lehet',
            'term_required' => 'Adjon meg legalább 1 éves futamidőt',
            'monthly_payment' => 'Havi törlesztőrészlet',
            'principal_interest' => 'Tőke és kamat',
            'of_payment' => 'A törlesztőrészlet :percent-a',
            'loan_amount' => 'Hitelösszeg',
            'down_payment_amount' => 'Önrész: :amount',
            'total_interest' => 'Teljes kamat',
            'over_term' => 'A(z) :count havi törlesztőrészlet alatt',
            'property_tax' => 'Ingatlanadó',
            'insurance' => 'Lakásbiztosítás',
            'hoa' => 'Közös költség',
            'taxes_fees' => 'Adók, biztosítás és közös költség',
            'note' => 'Fix kamatlábat feltételez. A hitelfedezeti biztosítás (PMI) és a szerződéskötési költségek nincsenek benne.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kamatos kamat kalkulátor',
        'title' => 'Kamatos kamat kalkulátor - megtakarítás és befektetés növekedése',
        'description' => 'Nézze meg, hogyan nő a kezdőösszeg és a havi befizetések értéke kamatos kamattal, éves, negyedéves, havi vagy napi tőkésítés mellett.',
        'faq' => [
            [
                'question' => 'Mi az a kamatos kamat?',
                'answer' => 'A kamat, amelyet hozzáadnak az egyenlegéhez, és ezután maga is kamatozik. Idővel a kamatra járó kamat gyorsabban nő, mint a befizetések.',
            ],
            [
                'question' => 'Mit változtat a tőkésítés gyakorisága?',
                'answer' => 'Azt, hogy milyen gyakran írják jóvá a kamatot. Minél gyakrabban történik, annál többet keres ugyanazon a kamatlábon: a havi tőkésítésű 7% effektív értéke évi 7,23%.',
            ],
            [
                'question' => 'Mikor kerülnek jóváírásra a befizetések?',
                'answer' => 'Minden hónap végén. Ezután minden befizetés a hátralévő hónapokra kamatozik.',
            ],
            [
                'question' => 'Tartalmazza az adókat vagy az inflációt?',
                'answer' => 'Nem. Az eredmény az adók, díjak és az infláció előtti egyenleg.',
            ],
        ],
        'fields' => [
            'principal' => 'Kezdőösszeg',
            'contribution' => 'Havi befizetés',
            'rate' => 'Éves kamatláb',
            'years' => 'Évek',
        ],
        'labels' => [
            'years_too_long' => 'Legfeljebb 100 évet adjon meg',
            'final_balance' => 'Végső egyenleg',
            'interest_earned' => 'Megkeresett kamat',
            'of_balance' => 'a végső egyenleg :percent-a',
            'total_contributions' => 'Összes befizetés',
            'effective_rate' => 'Effektív éves kamatláb',
            'effective_rate_hint' => 'A kamatos kamattal számolt kamatláb',
            'principal' => 'Kezdőösszeg',
            'contributions' => 'Havi befizetések',
            'interest' => 'Kamat',
            'note' => 'A befizetések minden hónap végén kerülnek jóváírásra. Az adókat, a díjakat és az inflációt nem számítjuk bele.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Megtakarítási cél kalkulátor',
        'title' => 'Megtakarítási cél kalkulátor – mennyit kell havonta félretenni',
        'description' => 'Számold ki, mennyit kell havonta megtakarítanod, hogy határidőre elérd a megtakarítási célodat, figyelembe véve a meglévő összeget és annak kamatát.',
        'faq' => [
            [
                'question' => 'Hogyan számítjuk ki a havi betétet?',
                'answer' => 'A jelenlegi megtakarításod kamatozik a határidőig. A kalkulátor megkeresi azt az egyenlő havi betétet, amely fedezi a cél hátralévő részét, a betétek után járó kamattal együtt.',
            ],
            [
                'question' => 'Mi van, ha nincs kamat?',
                'answer' => 'Adj meg 0%-ot. Ekkor a havi betét a még hiányzó összeg osztva a hónapok számával.',
            ],
            [
                'question' => 'Miért 0 a havi betét?',
                'answer' => 'A jelenlegi megtakarításod a kamatával együtt magától is eléri a célt, ezért nincs szükség betétekre.',
            ],
        ],
        'fields' => [
            'goal' => 'Megtakarítási cél',
            'current' => 'Jelenlegi megtakarítás',
            'rate' => 'Éves kamatláb',
            'years' => 'Évek száma a cél eléréséig',
        ],
        'labels' => [
            'years_required' => 'Adj meg legalább 1 évet',
            'years_too_long' => 'Legfeljebb 100 évet adhatsz meg',
            'monthly_deposit' => 'Havi betét',
            'for_months' => ':count hónapon át',
            'total_deposits' => 'Összes betét',
            'interest_earned' => 'Megkeresett kamat',
            'final_balance' => 'Végső egyenleg',
            'reached_without_deposits' => 'A jelenlegi megtakarításod magától eléri a célt',
            'current' => 'Jelenlegi megtakarítás',
            'deposits' => 'Havi betétek',
            'interest' => 'Kamat',
            'note' => 'A kamat havonta tőkésedik, a betétek minden hónap végén történnek.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI kalkulátor',
        'title' => 'ROI kalkulátor – befektetés megtérülése és éves ROI',
        'description' => 'Számítsd ki a befektetés megtérülését, a nyereséget vagy veszteséget és az évesített ROI-t a befektetett összeg, a visszakapott összeg és a tartási idő alapján.',
        'faq' => [
            [
                'question' => 'Hogyan számítjuk ki a ROI-t?',
                'answer' => 'ROI = (visszakapott összeg − befektetett összeg) ÷ befektetett összeg. Az a 10 000-es befektetés, amely 15 000-et hoz vissza, 50%-os ROI-t ér el.',
            ],
            [
                'question' => 'Mi az az évesített ROI?',
                'answer' => 'Az az éves növekedési ráta, amely ugyanezt az eredményt adja, más néven CAGR: (visszakapott ÷ befektetett)^(1 ÷ évek) − 1. Segítségével összehasonlíthatók a különböző ideig tartott befektetések.',
            ],
            [
                'question' => 'Lehet negatív a ROI?',
                'answer' => 'Igen. Ha kevesebbet kap vissza, mint amennyit befektetett, a ROI negatív, és a veszteség arányát mutatja.',
            ],
        ],
        'fields' => [
            'invested' => 'Befektetett összeg',
            'returned' => 'Visszakapott összeg',
            'years' => 'Tartási idő (év)',
        ],
        'labels' => [
            'invested_required' => 'Adja meg a befektetett összeget',
            'roi' => 'ROI',
            'gain' => 'Nyereség',
            'annualized_roi' => 'Évesített ROI',
            'annualized_hint' => 'Az megjelenítéséhez adja meg a tartási időt években',
            'multiple' => 'Pénzszorzó',
            'returned' => 'Visszakapott összeg',
            'invested' => 'Befektetett összeg',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtuális zongora',
        'title' => 'Virtuális zongora - Játssz online zongorán a billentyűzeteddel',
        'description' => 'Játssz zongorán a böngésződben egérrel, érintéssel, számítógépes billentyűzettel vagy MIDI-billentyűzettel, és nézd meg minden lejátszott hang és akkord nevét.',
        'faq' => [
            [
                'question' => 'Mely számítógépes billentyűk szólaltatják meg a zongorát?',
                'answer' => 'Az A, S, D, F, G, H, J, K, L és ; a fehér billentyűket, a W, E, T, Y, U, O és P a fekete billentyűket szólaltatja meg. A Z és az X egy oktávval lejjebb, illetve feljebb lép.',
            ],
            [
                'question' => 'Miért nem szólal meg néhány akkord a számítógépes billentyűzetemen?',
                'answer' => 'Sok számítógépes billentyűzet nem képes jelezni bizonyos három vagy több billentyű egyidejű lenyomását. Érintőképernyőn vagy MIDI-billentyűzeten nincs ilyen korlát.',
            ],
            [
                'question' => 'Csatlakoztathatok valódi digitális zongorát?',
                'answer' => 'Igen, ha van USB- vagy Bluetooth MIDI-kapcsolata, és a böngésződ támogatja a Web MIDI-t, mint a Chrome, az Edge és a Firefox. Ha a böngésző nem támogatja, a csatlakozás gomb rejtve marad.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Zongorabillentyűzet',
            'playing' => 'Ezt játszod',
            'octave' => 'A számítógépes billentyűk kezdőhangja',
            'octave_down' => 'Egy oktávval lejjebb',
            'octave_up' => 'Egy oktávval feljebb',
            'connect_midi' => 'MIDI-billentyűzet csatlakoztatása',
            'midi_connected' => 'Csatlakoztatva: :name',
            'midi_none' => 'Nem található MIDI-billentyűzet. Dugj be egyet, és magától csatlakozik.',
            'midi_denied' => 'A böngésző letiltotta a MIDI-hozzáférést. Engedélyezd az oldal beállításaiban, majd próbáld újra.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Zongora akkordkereső',
        'title' => 'Zongora akkordkereső - Akkordok, hangok és fordítások',
        'description' => 'Nézd meg, mely zongorabillentyűkből áll bármelyik akkord. Válassz alaphangot, akkordtípust és fordítást, és megkapod a hangokat, az akkordjelet és a hangzást.',
        'faq' => [
            [
                'question' => 'Mi a fordítás?',
                'answer' => 'Ugyanaz az akkord, de más hang van legalul. A C-dúr alaphelyzetben C–E–G, első fordításban E–G–C, második fordításban G–C–E.',
            ],
            [
                'question' => 'Mit jelent a perjel a C/E jelölésben?',
                'answer' => 'A perjel utáni betű a legmélyebb hang. A C/E egy C-dúr akkord, amelynek legalsó hangja az E, vagyis az első fordítása.',
            ],
            [
                'question' => 'Miért hívják egy akkordban D♭-nek, egy másikban C♯-nak ugyanazt a fekete billentyűt?',
                'answer' => 'Ugyanaz a billentyű. A név az akkordtól függ, mert minden akkordhang a saját betűjét használja. A kereső azt az alaphangnevet választja, amelyhez a legkevesebb kereszt és bé kell.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Zongorabillentyűzet',
            'inversion_missing' => 'Ennek az akkordnak itt nincs 3. fordítása, ezért a 2. fordítás látható.',
            'play_chord' => 'Akkord lejátszása',
            'play_notes' => 'Egyesével a hangok',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Zongora hangsorkereső',
        'title' => 'Zongora hangsorkereső - Hangsorok, hangok és ujjrend',
        'description' => 'Nézd meg a dúr, moll, pentaton, blues és egyházi hangsorok billentyűit, hangjait és ujjszámait a zongorán, és hallgasd meg őket.',
        'faq' => [
            [
                'question' => 'Mit jelölnek az ujjszámok?',
                'answer' => 'Mindkét kézen a hüvelykujjtól számolunk: az 1-es a hüvelykujj, a 2-es a mutatóujj, a 3-as a középső ujj, a 4-es a gyűrűsujj, az 5-ös a kisujj.',
            ],
            [
                'question' => 'Ez az egyetlen helyes ujjrend?',
                'answer' => 'Nem. Ez egy széles körben tanított ujjrend egy oktávnyi felfelé menethez; lefelé fordított sorrendben játszd. A tanárok és a könyvek egyes hangsoroknál eltérnek, és hosszabb futamoknál a legfelső hangon változik az ujj.',
            ],
            [
                'question' => 'Mi a különbség a moll hangsorok között?',
                'answer' => 'A természetes moll az előjegyzésének hangjait használja. A harmonikus moll a 7. hangot emeli. A dallamos moll a 6. és a 7. hangot emeli; hagyományosan így játsszák felfelé, lefelé pedig természetes mollként. Itt mindkét irányban ugyanúgy szól.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Zongorabillentyűzet',
            'notes' => 'Hangok',
            'degrees' => 'Fokok',
            'finger_numbers' => 'Az 1-es a hüvelykujj, az 5-ös a kisujj.',
            'no_fingering' => 'Az ujjrend a dúr, a természetes moll és a harmonikus moll skáláknál látható.',
            'play_scale' => 'Skála lejátszása',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Zongorahang-gyakorló',
        'title' => 'Zongorahang-gyakorló – Kottaolvasás gyakorlása',
        'description' => 'Tanulj meg zongorahangokat olvasni. Nézz meg egy hangot a violin- vagy basszuskulcsos kottavonalon, nyomd meg a hozzá tartozó billentyűt, és kövesd a pontosságodat és a sorozatodat.',
        'faq' => [
            [
                'question' => 'Hogyan számolódik a pontszám?',
                'answer' => 'Csak az első próbálkozásod számít minden hangnál. A segítség használata hibának számít, a hang kihagyása pedig nem változtat a pontszámon.',
            ],
            [
                'question' => 'Számít az oktáv?',
                'answer' => 'Igen. A kottavonal minden helye egy pontos billentyűt jelent, ezért a helyes betű egy másik oktávban hibásnak számít. A billentyűzeten minden C fel van címkézve, hogy könnyebben tájékozódj.',
            ],
            [
                'question' => 'Válaszolhatok a saját zongorámon?',
                'answer' => 'Igen, ha digitális zongorát csatlakoztatsz MIDI-n keresztül, és olyan böngészőt használsz, amely támogatja ezt, például Chrome, Edge vagy Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Zongorabillentyűzet',
            'staff' => 'Kottavonal egy olvasandó hanggal',
            'prompt' => 'Melyik billentyű ez a hang?',
            'correct_answer' => 'Helyes, ez a(z) :note',
            'wrong_answer' => 'Ez a(z) :note volt. Próbáld újra.',
            'score' => 'Elsőre',
            'accuracy' => 'Pontosság',
            'streak' => 'Sorozat',
            'best_streak' => 'Legjobb sorozat',
            'hint' => 'Billentyű mutatása',
            'skip' => 'Kihagyás',
            'reset' => 'Újrakezdés',
            'connect_midi' => 'MIDI-billentyűzet csatlakoztatása',
            'midi_connected' => 'Csatlakoztatva: :name',
            'midi_none' => 'Nem található MIDI-billentyűzet. Csatlakoztass egyet, és magától kapcsolódik.',
            'midi_denied' => 'A böngésző letiltotta a MIDI-hozzáférést. Engedélyezd a webhely beállításaiban, majd próbáld újra.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronóm',
        'title' => 'Online metronóm – Ingyenes BPM-kattogó tap tempóval',
        'description' => 'Tartsd egyenletesen a tempót az online metronómmal 30 és 250 BPM között, hangsúlyos első ütemrésszel, felosztásokkal és tap tempóval.',
        'faq' => [
            [
                'question' => 'Mit jelent a BPM?',
                'answer' => 'Ütés per perc (beats per minute). 60 BPM-nél másodpercenként egy ütés van, 120 BPM-nél kettő.',
            ],
            [
                'question' => 'Hogyan találom meg egy dal tempóját?',
                'answer' => 'Nyomd meg a Tap gombot minden ütemrésznél. Néhány koppintás után a metronóm megmutatja az átlagos tempót. Várj két másodpercet az újrakezdéshez.',
            ],
            [
                'question' => 'Milyen tempóban gyakoroljak?',
                'answer' => 'Kezdd olyan sebességgel, amelynél nem hibázol, még ha lassúnak is érződik. Emeld 2–5 BPM-mel, ha a szakaszt már többször egymás után tisztán el tudod játszani.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempó',
            'slower' => '1 BPM-mel lassabb',
            'faster' => '1 BPM-mel gyorsabb',
            'start' => 'Indítás',
            'stop' => 'Leállítás',
            'tap' => 'Ütemfelismerés koppintással',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Százalékszámító',
        'title' => 'Százalékszámító - Hány százalék, növekedés és kedvezmény',
        'description' => 'Számold ki egy szám százalékát, azt, hogy az egyik szám hány százaléka a másiknak, a százalékos változást, vagy egy termék árát kedvezmény vagy áremelés után.',
        'faq' => [
            [
                'question' => 'Hogyan számolom ki egy szám százalékát?',
                'answer' => 'Szorozd meg a számot a százalékkal, majd osszd el 100-zal. 150 20%-a: 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Hogyan számolom ki a százalékos növekedést?',
                'answer' => 'Vond ki az új számból a régit, told el a régi számmal, majd szorozd meg 100-zal. 80-ról 100-ra: (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Miért nem érünk vissza a kiindulóponthoz egy 20%-os növekedés és egy 20%-os csökkenés után?',
                'answer' => 'Minden százalékot más számból veszünk. 100 plusz 20% az 120, ennek 20%-a 24, tehát 96-nál kötsz ki.',
            ],
        ],
        'fields' => [
            'percent' => 'Százalék',
            'number' => 'Szám',
            'part' => 'Rész',
            'whole' => 'Egész',
            'from_value' => 'Régi szám',
            'to_value' => 'Új szám',
        ],
        'labels' => [
            'result' => 'Eredmény',
            'remaining' => 'Maradék',
            'increase' => 'Növekedés',
            'decrease' => 'Csökkenés',
            'difference' => 'Különbség',
            'added' => 'Hozzáadva',
            'saved' => 'Levonva',
            'percent' => 'Százalék',
            'number' => 'Szám',
            'part' => 'Rész',
            'whole' => 'Egész',
            'from_value' => 'Régi szám',
            'to_value' => 'Új szám',
            'formula' => 'Képlet',
            'whole_required' => 'Az egész nem lehet 0',
            'from_required' => 'A régi szám nem lehet 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Korkalkulátor',
        'title' => 'Korkalkulátor - Pontos életkor években, hónapokban és napokban',
        'description' => 'Add meg a születési dátumodat, és megtudhatod a pontos életkorodat években, hónapokban és napokban, az eddig megélt napok számát, valamint a következő születésnapodig hátralévő időt.',
        'faq' => [
            [
                'question' => 'Hogyan számolja ki a program az életkort?',
                'answer' => 'Először megszámolja a születési dátum óta eltelt teljes éveket, majd a teljes hónapokat, végül a megmaradt napokat. A szökőéveket és a hónapok eltérő hosszát is figyelembe veszi.',
            ],
            [
                'question' => 'Kiszámíthatom az életkoromat egy másik napon is?',
                'answer' => 'Igen. Állítsd a második dátumot a születési dátum utáni tetszőleges napra, akár a múltban, akár a jövőben.',
            ],
            [
                'question' => 'Mi van, ha február 29-én születtem?',
                'answer' => 'Azokban az években, amelyekben nincs február 29., a kalkulátor február 28-án számolja a születésnapodat.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Születési dátum',
            'on_date' => 'Életkor ezen a napon',
        ],
        'labels' => [
            'age' => 'Életkor',
            'next_birthday' => 'Idő a következő születésnapig',
            'born_on' => 'Születési idő',
            'total_months' => 'Összes hónap',
            'total_weeks' => 'Összes hét',
            'total_days' => 'Összes nap',
            'total_hours' => 'Összes óra',
            'next_age' => 'Életkor a következő születésnapon',
            'date_required' => 'Adja meg mindkét dátumot',
            'birth_after' => 'A születési dátumnak a másik dátum előtt kell lennie',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI-kalkulátor',
        'title' => 'BMI-kalkulátor – testtömegindex kg-ban vagy fontban',
        'description' => 'Számítsa ki a testtömegindexét (BMI) magasság és testsúly alapján, nézze meg a kategóriáját, és tudja meg, mekkora az egészséges testsúlytartomány az Ön magasságához.',
        'faq' => [
            [
                'question' => 'Hogyan számítják ki a BMI-t?',
                'answer' => 'A BMI a testsúly kilogrammban osztva a testmagasság méterben megadott négyzetével. 65 kg és 1,70 m esetén ez 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Melyik kategóriákat válasszam?',
                'answer' => 'A WHO kategóriáit nemzetközileg használják. Az ázsiai-csendes-óceáni kategóriákban a túlsúly 23-nál, az elhízás 25-nél kezdődik, mert sok ázsiai népességnél az egészségügyi kockázatok alacsonyabb BMI-nél jelentkeznek.',
            ],
            [
                'question' => 'Mindenkinél pontos a BMI?',
                'answer' => 'Nem. Nem tesz különbséget az izom és a zsír között, ezért félrevezető lehet sportolóknál és idősebbeknél. Terhesség alatt nem alkalmazható, gyerekeknél pedig az életkoruknak és nemüknek megfelelő táblázatok kellenek. Egészségi állapotát az orvos tudja megfelelően felmérni.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Magasság (cm)',
            'weight_kg' => 'Testsúly (kg)',
            'height_ft' => 'Magasság (láb)',
            'height_in' => 'Magasság (hüvelyk)',
            'weight_lb' => 'Testsúly (font)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Egészséges testsúlytartomány',
            'for_your_height' => 'az Ön magasságához',
            'underweight' => 'Alulsúly',
            'healthy' => 'Egészséges testsúly',
            'overweight' => 'Túlsúly',
            'obese' => 'Elhízás',
            'size_required' => 'Adja meg a magasságát és a testsúlyát',
            'height_unlikely' => 'Ellenőrizze a magasságot. 50 és 300 cm között kell lennie',
            'note' => 'Csak felnőtteknek. A BMI szűrőmutató, nem diagnózis.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Képvágó',
        'title' => 'Képek online vágása – ingyenes fotóvágó',
        'description' => 'Vágjon körbe JPG, PNG vagy WebP képet egy keret húzásával, rögzített arányokkal, például négyzet, 16:9 és 4:5, vagy pontos pixelmérettel. A böngészőben fut.',
        'faq' => [
            [
                'question' => 'Hogyan vághatok pontos méretre?',
                'answer' => 'Add meg a szélességet és a magasságot pixelben, majd húzd a keretet arra a részre, amelyet meg szeretnél tartani.',
            ],
            [
                'question' => 'Rontja a vágás a minőséget?',
                'answer' => 'A megtartott rész átméretezése nem történik meg. A PNG veszteségmentes marad, a JPG vagy WebP fájlt pedig újra elmentjük magas minőségben.',
            ],
            [
                'question' => 'Feltöltődik a képem?',
                'answer' => 'Nem. A kép vágása a böngésződben történik, és soha nem hagyja el az eszközödet.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Vágási terület: húzd, vagy a nyílbillentyűkkel mozgasd',
            'unsupported' => 'A böngésződ nem tudja megnyitni ezt a képet. Próbálj meg egy PNG, JPG, GIF vagy WebP fájlt',
            'original_size' => 'eredeti: :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Jelszógenerátor',
        'title' => 'Erős jelszó generátor - véletlenszerű és biztonságos',
        'description' => 'Hozz létre erős, véletlenszerű jelszavakat. Add meg a hosszt, és válaszd ki, hogy legyen-e benne nagybetű, kisbetű, szám és speciális karakter. A böngésződben készül.',
        'faq' => [
            [
                'question' => 'Milyen hosszú legyen egy jelszó?',
                'answer' => 'Legalább 12 karaktert használj, fontos fiókokhoz pedig 16-ot vagy hosszabbat. A hosszúság többet ad az erősséghez, mint a több speciális karakter.',
            ],
            [
                'question' => 'Biztonságosak ezek a jelszavak?',
                'answer' => 'Igen. A böngésződ kriptográfiai véletlenszám-generátorából származnak, és soha nem küldjük el vagy tároljuk őket. A használt jelszót mentsd el egy jelszókezelőbe.',
            ],
            [
                'question' => 'Mik azok a hasonlóan kinéző karakterek?',
                'answer' => 'Könnyen összetéveszthető karakterek: I, l és 1, valamint O, o és 0. Hagyd ki őket, ha valakinek kézzel kell majd leolvasnia vagy begépelnie a jelszót.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Kapcsolj be legalább egy karaktertípust',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem ipsum generátor',
        'title' => 'Lorem ipsum generátor - helyettesítő szöveg',
        'description' => 'Generálj lorem ipsum helyettesítő szöveget bekezdések, mondatok vagy szavak szerint, egyszerű szövegként vagy HTML bekezdéscímkékkel.',
        'faq' => [
            [
                'question' => 'Mi az a lorem ipsum?',
                'answer' => 'Összekevert latin szöveg, amellyel kitöltik az elrendezést, mielőtt elkészülne a végleges szöveg. Cicero egy i. e. 45-ös művén alapul.',
            ],
            [
                'question' => 'Miért nem használunk valódi szöveget?',
                'answer' => 'Az olvasható szöveg a jelentésére tereli a figyelmet. A helyettesítő szöveggel az elrendezést, a betűtípusokat és a térközöket lehet megítélni.',
            ],
            [
                'question' => 'Kérhetem HTML-ben?',
                'answer' => 'Igen. Kapcsold be a HTML-címkék opciót, és minden bekezdést <p> címkék közé teszünk.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Szövegkülönbség-ellenőrző',
        'title' => 'Szövegösszehasonlítás - két szöveg összehasonlítása online',
        'description' => 'Hasonlíts össze két szöveget, és nézd meg, mi került bele, mi lett törölve vagy módosítva, soronként és szavanként. A szöveged a böngésződben marad.',
        'faq' => [
            [
                'question' => 'Mit jelentenek a színek?',
                'answer' => 'A piros sorok csak az eredeti szövegben szerepelnek, a zöld sorok pedig csak a módosított szövegben. A soron belül eltérő szavak erősebben vannak kiemelve.',
            ],
            [
                'question' => 'Figyelmen kívül hagyhatom a szóközöket vagy a nagybetűket?',
                'answer' => 'Igen. Kapcsold be a Szóközök figyelmen kívül hagyása vagy a Kis- és nagybetűk figyelmen kívül hagyása opciót, és az csak ilyen módon eltérő sorokat azonosnak tekintjük.',
            ],
            [
                'question' => 'Mit kapok a Másolás gombbal?',
                'answer' => 'Egységes diffet (unified diff), vagyis a Git és a patch eszközök által használt formátumot, ahol a − a törölt, a + pedig a hozzáadott sorokat jelöli.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Illeszd be ide az első verziót',
            'placeholder_changed' => 'Illeszd be ide a második verziót',
            'empty' => 'Illessz be egy szöveg két verzióját, hogy lásd a különbségeket.',
            'identical' => 'A szövegek megegyeznek',
            'added' => 'Hozzáadott sorok: :count',
            'removed' => 'Eltávolított sorok: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex-tesztelő',
        'title' => 'Regex-tesztelő – reguláris kifejezések tesztelése online',
        'description' => 'Tesztelj egy reguláris kifejezést a szövegeden. Minden találat kiemelve jelenik meg a pozíciójával és a csoportjaival, a cserét pedig előnézetben is megnézheted.',
        'faq' => [
            [
                'question' => 'Milyen regex-szintaxist használ?',
                'answer' => 'JavaScriptet, úgy, ahogy a böngésződ futtatja. A legtöbb minta ugyanúgy működik PHP-ban, Pythonban és Javában is, de néhány funkció eltér, például a lookbehind és az elnevezett csoportok.',
            ],
            [
                'question' => 'Hogyan használhatok csoportokat a cserénél?',
                'answer' => 'Írd be: $1 az első csoporthoz, $2 a másodikhoz, $<name> az elnevezett csoporthoz, és $& a teljes találathoz.',
            ],
            [
                'question' => 'Miért írja, hogy a mintám túl sokáig tart?',
                'answer' => 'Az egymásba ágyazott ismétlések, például (a+)+, miatt a motor rengeteg kombinációt próbálhat végig. A teszt 2 másodperc után leáll, hogy az oldal ne fagyjon le.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'pl. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Illeszd be a átkeresendő szöveget',
            'placeholder_replacement' => 'pl. $1',
            'hint_pattern' => 'Perjelek nélkül. A jelölőket (flag) fent állítsd be.',
            'hint_replacement' => 'Nem kötelező. Töltsd ki, ha látni szeretnéd a szöveget csere után.',
            'empty' => 'Adj meg egy mintát a találatok megtekintéséhez.',
            'match_count' => 'Találatok: :count',
            'replaced' => 'Csere után',
            'too_slow' => 'Ez a minta túl sokáig tart. Egyszerűsítsd, például távolítsd el az egymásba ágyazott ismétléseket.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS és JavaScript minifier',
        'title' => 'HTML, CSS és JS minifier – Kisebb kód online',
        'description' => 'Távolítsa el a megjegyzéseket és a felesleges szóközöket a HTML, CSS vagy JavaScript kódból, hogy az oldalak gyorsabban töltsenek be. A kódot a program a böngészőben dolgozza fel.',
        'faq' => [
            [
                'question' => 'A minifikálás megváltoztatja a kódom működését?',
                'answer' => 'Nem. Ez az eszköz csak a megjegyzéseket és a szóközöket távolítja el, amelyeket a böngészők figyelmen kívül hagynak. Nem nevezi át a változókat, és nem írja át a kódot.',
            ],
            [
                'question' => 'Vissza tudom alakítani a minifikált kódot olvashatóvá?',
                'answer' => 'Igen, használja a Code Beautifier eszközt, amely újra sortöréseket és behúzást ad hozzá. A megjegyzések viszont végleg elvesznek, ezért őrizze meg az eredeti fájlt.',
            ],
            [
                'question' => 'Miért nagyobb a JavaScript eredménye, mint más minifierekénél?',
                'answer' => 'Az olyan build eszközök, mint a Terser, a változóneveket is lerövidítik, és átírják a kifejezéseket. Ez nagyobb helyet takarít meg, de tönkreteheti a nevekre támaszkodó kódot.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Ez a JavaScript szintaktikai hibát tartalmaz',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML formázó',
        'title' => 'YAML formázó és validátor – Behúzás javítása online',
        'description' => 'Formázza a YAML-t egységes behúzással, ellenőrizze a hibákat, és rendezze a kulcsait. A megjegyzések, idézőjelek és számok úgy maradnak, ahogy írta őket.',
        'faq' => [
            [
                'question' => 'Megmaradnak a megjegyzéseim?',
                'answer' => 'Igen. A megjegyzések a hozzájuk tartozó kulcs vagy érték mellett maradnak. Az üres sorok törlődnek.',
            ],
            [
                'question' => 'Megváltoztatja a formázás az értékeimet?',
                'answer' => 'Nem. Az olyan értékek, mint az 1.10, a yes és a 0o14, pontosan úgy kerülnek vissza, ahogy beírta őket, az idézőjeles szöveg pedig idézőjeles marad.',
            ],
            [
                'question' => 'Miért nem fogad el a YAML tabulátort?',
                'answer' => 'A YAML szabvány csak szóközt enged meg a behúzáshoz. Cserélje le a tabulátorokat szóközökre, majd formázza újra.',
            ],
        ],
        'labels' => [
            'invalid' => 'Érvénytelen YAML',
            'comments_removed' => 'A megjegyzéseket nem sikerült megőrizni ebben a fájlban',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron kifejezés magyarázó',
        'title' => 'Cron kifejezés magyarázó – Jelentés és következő futások',
        'description' => 'Illesszen be egy cron ütemezést, és megtudhatja, mit jelent az egyes mező, valamint mikor fut le legközelebb az Ön időzónájában.',
        'faq' => [
            [
                'question' => 'Mit jelent az öt mező?',
                'answer' => 'Balról jobbra: perc, óra, a hónap napja, hónap és a hét napja. A csillag minden értéket jelent.',
            ],
            [
                'question' => 'Mit jelent a */15?',
                'answer' => 'Minden 15. egységet, a legkisebb értéktől kezdve. A perc mezőben ez az óra 0., 15., 30. és 45. percét jelenti.',
            ],
            [
                'question' => 'Miért fut le a feladatom váratlan napokon?',
                'answer' => 'Ha a hónap napját és a hét napját is megadja, a cron akkor fut, ha bármelyik egyezik, nem csak akkor, ha mindkettő.',
            ],
        ],
        'labels' => [
            'minute' => 'Perc',
            'hour' => 'Óra',
            'day' => 'A hónap napja',
            'month' => 'Hónap',
            'weekday' => 'A hét napja',
            'every_minute' => 'every minute',
            'every_hour' => 'every hour',
            'every_day' => 'every day',
            'every_month' => 'every month',
            'every_weekday' => 'every day of the week',
            'either_day' => 'Akkor fut, ha a hónap napja vagy a hét napja egyezik.',
            'next_runs' => 'Következő futások',
            'never' => 'Ez az ütemezés soha nem fut le, mert a dátum nem létezik.',
            'five_fields' => 'A cron ütemezéshez 5 mező kell: ":line"',
            'seconds_field' => 'Ez egy másodperc mezős ütemezésnek tűnik. Távolítsa el az első mezőt, és 5 mezőt használjon: ":line"',
            'invalid_field' => ':field: a(z) ":value" érték érvénytelen',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML entitás kódoló és dekódoló',
        'title' => 'HTML entitás kódoló és dekódoló - HTML escape online',
        'description' => 'Alakítsa a <, > és & karaktereket HTML entitásokká, hogy szövegként jelenjenek meg, vagy alakítsa vissza az entitásokat normál karakterekké.',
        'faq' => [
            [
                'question' => 'Mikor kell HTML-t kódolni?',
                'answer' => 'Ha azt szeretné, hogy az oldal kódot vagy speciális karaktereket szövegként jelenítsen meg. Kódolás nélkül a böngésző a <b> karaktersort címkeként értelmezi, és nem jeleníti meg.',
            ],
            [
                'question' => 'Mely karaktereket kódolja mindig?',
                'answer' => 'Az öt karaktert, amelynek jelentése van a HTML-ben: &, <, >, " és \'. Kapcsolja be a beállítást, hogy az ékezetes betűket, szimbólumokat és emojikat is kódolja.',
            ],
            [
                'question' => 'Biztonságossá teszi a kódolás a felhasználói bevitelt?',
                'answer' => 'Címkék közötti szövegnél és idézőjeles attribútumoknál biztonságos. Szkriptekben, stílusokban és hivatkozásokban nem elég, ott használja a keretrendszere saját escape-elését.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Ismétlődő sorok eltávolítása',
        'title' => 'Ismétlődő sorok eltávolítása online - Lista tisztítása',
        'description' => 'Törölje a lista ismétlődő sorait, és az eredeti sorrendben mindegyikből az elsőt tartsa meg. Hasznos e-mail-címekhez, kulcsszavakhoz és naplókhoz.',
        'faq' => [
            [
                'question' => 'A sor melyik példánya marad meg?',
                'answer' => 'Az első. A többi sor sorrendje nem változik.',
            ],
            [
                'question' => 'Miért marad meg mindkettő, ha két sor egyformának látszik?',
                'answer' => 'Eltérhetnek a kis- és nagybetűkben vagy a szóközökben. Kapcsolja be a Kis- és nagybetű figyelmen kívül hagyása és a Sorok szóköz-vágása opciót, hogy egyformának számítsanak.',
            ],
            [
                'question' => 'Van méretkorlát?',
                'answer' => 'Nincs rögzített korlát. A több százezer soros listák is működnek a legtöbb számítógépen, mert minden a böngészőben fut.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sorok rendezése',
        'title' => 'Sorok rendezése ABC sorrendbe online - A-Z, hossz, véletlen',
        'description' => 'Rendezze a listát ábécésorrendbe, fordítsa meg, rendezze sorhossz szerint, vagy keverje össze véletlenszerűen.',
        'faq' => [
            [
                'question' => 'Hogyan rendezi a számokat?',
                'answer' => 'Ha be van kapcsolva a Számok rendezése érték szerint, a "item 2" az "item 10" előtt áll. Kapcsolja ki, ha számjegyenként szeretné összehasonlítani.',
            ],
            [
                'question' => 'Hogyan rendezi az ékezetes betűket?',
                'answer' => 'Annak a nyelvnek az ábécéje szerint, amelyen az oldalt nézi, így az olyan betűk, mint az é vagy az ñ, ott állnak, ahol az anyanyelvi olvasó várja.',
            ],
            [
                'question' => 'Összekeverhetek egy listát többször is?',
                'answer' => 'Igen. Válasszon másik sorrendet, majd keverje újra, vagy szerkessze a szöveget, és új véletlen sorrendet kap.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Különleges szöveg generátor',
        'title' => 'Különleges szöveg generátor - Másolható betűtípusok',
        'description' => 'Alakítsa a sima szöveget félkövér, dőlt, kézírásos, gót és más stílusúvá, hogy bemásolhassa közösségi oldalak bemutatkozásába, bejegyzésekbe és csevegésekbe.',
        'faq' => [
            [
                'question' => 'Ezek valódi betűtípusok?',
                'answer' => 'Nem. Különleges Unicode karakterek, amelyek formázott betűknek látszanak, ezért bárhová másolja őket, megőrzik a kinézetüket.',
            ],
            [
                'question' => 'Miért látok üres négyzeteket?',
                'answer' => 'Az eszközön vagy az alkalmazásban nincs olyan betűtípus, amely tartalmazná ezeket a karaktereket. Próbáljon ki másik stílust, mert a félkövér és a dőlt működik a legtöbb helyen.',
            ],
            [
                'question' => 'Vannak hátrányai?',
                'answer' => 'A képernyőolvasók kihagyhatják ezeket a betűket, vagy egyenként olvashatják fel őket, és a keresés sem mindig találja meg őket. Díszítésre használd, ne fontos információkhoz.',
            ],
        ],
        'labels' => [
            'bold' => 'Félkövér',
            'italic' => 'Dőlt',
            'bold_italic' => 'Félkövér dőlt',
            'sans_bold' => 'Modern félkövér',
            'sans_italic' => 'Modern dőlt',
            'script' => 'Kézírásos',
            'bold_script' => 'Félkövér kézírásos',
            'gothic' => 'Gót',
            'double_struck' => 'Dupla vonalú',
            'monospace' => 'Írógép',
            'circled' => 'Körök',
            'squared' => 'Négyzetek',
            'wide' => 'Széles',
            'strikethrough' => 'Áthúzott',
            'underline' => 'Aláhúzott',
            'upside_down' => 'Fejjel lefelé',
            'copy' => 'Másolás',
            'copied' => 'Másolva!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon generátor',
        'title' => 'Favicon generátor - favicon.ico és alkalmazásikonok készítése képből',
        'description' => 'Alakíts egy logót vagy fényképet favicon.ico fájllá és minden, a weboldalakhoz szükséges ikonmérettel, hozzá a beillesztendő HTML-kóddal.',
        'faq' => [
            [
                'question' => 'Mi van a letölthető csomagban?',
                'answer' => 'Egy ZIP fájl a favicon.ico fájllal (16, 32 és 48 pixel), 16 és 512 pixel közötti PNG ikonokkal, egy Apple touch ikonnal, egy webes manifesttel és a HTML-kóddal.',
            ],
            [
                'question' => 'Milyen képből induljak ki?',
                'answer' => 'Legalább 512 × 512 pixeles, négyzet alakú, egyszerű formájú képből. A apró részletek és a hosszú szövegek 16 pixelen eltűnnek.',
            ],
            [
                'question' => 'Miért jelenik meg még mindig a régi faviconom?',
                'answer' => 'A böngészők sokáig tárolják a faviconokat. Nyisd meg az oldalt privát ablakban, vagy töröld a gyorsítótárat, hogy lásd az újat.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Ez a fájl nem olvasható be képként',
            'small_image' => 'Ez a kép mindössze :size pixel. A nagyobb ikonok elmosódottak lehetnek, ezért ha tudsz, használj legalább 512 × 512 pixeleset.',
            'html_heading' => 'Told be ezt a <head> elembe',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Szerencsekerék',
        'title' => 'Szerencsekerék - Pörgesd meg a kereket, és válassz véletlenszerű nevet',
        'description' => 'Adj meg neveket vagy lehetőségeket, pörgesd meg a kereket, és hagyd, hogy véletlenszerűen válasszon egyet. Nyereményjátékokhoz, osztályteremhez, játékokhoz és döntésekhez.',
        'faq' => [
            [
                'question' => 'Igazságos a kerék?',
                'answer' => 'Igen. Minden tételnek ugyanannyi az esélye minden pörgetésnél. A nyertest a böngésződ biztonságos véletlenszám-generátora választja ki, még mielőtt a kerék forogni kezdene.',
            ],
            [
                'question' => 'Adhatok egy tételnek nagyobb esélyt?',
                'answer' => 'Igen. Add hozzá több sorban, és minden sor külön cikkelyt kap.',
            ],
            [
                'question' => 'Hogyan választhatok ki több különböző nyertest?',
                'answer' => 'Kapcsold be a „Nyertes eltávolítása minden pörgetés után” opciót, így senki sem nyerhet kétszer.',
            ],
        ],
        'labels' => [
            'entry' => 'Opció :number',
            'entries' => 'Tételek (soronként egy)',
            'spin' => 'Pörgetés',
            'winner' => 'A nyertes:',
            'history' => 'Korábbi eredmények',
            'need_two' => 'Adj meg legalább két tételt a pörgetéshez.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Időzóna-átváltó',
        'title' => 'Időzóna-átváltó – Hasonlítsd össze az időpontokat a világ minden tájáról',
        'description' => 'Váltsd át a dátumot és az időpontot másik időzónába, és nézd meg, hány óra van a nagyobb városokban. A nyári időszámítással együtt.',
        'faq' => [
            [
                'question' => 'Figyelembe veszi a nyári időszámítást?',
                'answer' => 'Igen. Az átváltó az egyes városokban a kiválasztott napon érvényes szabályokat használja, nem a maiakat.',
            ],
            [
                'question' => 'Mi az az UTC?',
                'answer' => 'Egyezményes koordinált világidő, az az alapszabvány, amelyhez az összes időzónát viszonyítják. Az UTC+7 7 órával előrébb jár nála.',
            ],
            [
                'question' => 'A városom nincs a listában. Mit válasszak?',
                'answer' => 'Válassz egy várost ugyanabban az időzónában. A legtöbb országnál a főváros vagy a legnagyobb város jó választás.',
            ],
        ],
        'fields' => [
            'date' => 'Dátum',
            'time' => 'Idő',
        ],
        'labels' => [
            'difference' => 'Időeltolódás',
            'ahead' => ':city :hours órával előrébb jár',
            'behind' => '(:city) :hours órával le van maradva',
            'same_time' => 'Azonos idő',
            'skipped' => 'Ebben a pillanatban előreállítják az órákat, ezért ez az időpont nem létezik az első időzónában. A következő érvényes időpontot használtuk.',
            'date_required' => 'Add meg a dátumot és az időpontot',
        ],
    ],

    'vat-calculator' => [
        'name' => 'ÁFA-kalkulátor',
        'title' => 'ÁFA-kalkulátor – ÁFA hozzáadása és levonása',
        'description' => 'Adj ÁFÁ-t egy árhoz, vagy számold ki a nettó árat és az adót egy már ÁFÁ-t tartalmazó árból. Bármilyen kulccsal működik, a GST-vel és az általános forgalmi adóval is.',
        'faq' => [
            [
                'question' => 'Hogyan vonhatom le az ÁFÁ-t egy árból?',
                'answer' => 'Oszd el az árat 1 plusz az adókulccsal. 20% ÁFA esetén 120 ÷ 1,20 = 100, vagyis az ÁFA 20.',
            ],
            [
                'question' => 'Miért nem vonhatok le egyszerűen 20%-ot a végösszegből?',
                'answer' => 'Mert az ÁFA a nettó ár 20%-a, nem a végösszegé. 120 20%-a 24, de a benne lévő ÁFA csak 20.',
            ],
            [
                'question' => 'Melyik kulcsot használjam?',
                'answer' => 'A kulcsok országonként és termékenként eltérnek. Az aktuális kulcsot ellenőrizd az adóhatóságnál.',
            ],
        ],
        'fields' => [
            'price' => 'Ár',
            'vat_rate' => 'ÁFA-kulcs',
        ],
        'labels' => [
            'net' => 'Nettó ár',
            'vat' => 'ÁFA',
            'gross' => 'Bruttó ár',
            'price_required' => 'Add meg egy árat',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnami fizetéskalkulátor',
        'title' => 'Vietnami bruttó-nettó fizetés kalkulátor 2027',
        'description' => 'Számítsd át a vietnami fizetést bruttóból nettóba vagy nettóból bruttóba a 2027-es biztosítási kulcsokkal, családi kedvezményekkel és a személyi jövedelemadóval.',
        'faq' => [
            [
                'question' => 'Hogyan számítják ki a nettó fizetést Vietnamban?',
                'answer' => 'A nettó fizetés a bruttó fizetés mínusz a kötelező biztosítási járulékok (10,5%) és a személyi jövedelemadó. Az adót a biztosítási járulékok és a családi kedvezmények levonása után megmaradó összeg után kell fizetni.',
            ],
            [
                'question' => 'Mik a családi kedvezmények?',
                'answer' => 'Havonta 15,5 millió VND saját magad után, és 6,2 millió VND minden bejelentett eltartott után.',
            ],
            [
                'question' => 'Mi a biztosítási bér?',
                'answer' => 'Az a bér, amelyet a céged a társadalombiztosításhoz bejelent. Ha alacsonyabb a bruttó fizetésednél, add meg. A teljes fizetés használatához hagyd 0-n.',
            ],
        ],
        'fields' => [
            'salary' => 'Havi fizetés (VND)',
            'dependents' => 'Eltartottak száma',
            'insurance_salary' => 'Biztosítási bér (VND, 0 = teljes fizetés)',
        ],
        'labels' => [
            'gross' => 'Bruttó fizetés',
            'net' => 'Nettó fizetés',
            'insurance' => 'Biztosítás',
            'social' => 'Társadalombiztosítás',
            'health' => 'Egészségbiztosítás',
            'unemployment' => 'Munkanélküliségi biztosítás',
            'income' => 'Adózás előtti jövedelem',
            'personal_deduction' => 'Személyi kedvezmény',
            'dependents_deduction' => 'Eltartotti kedvezmény',
            'taxable' => 'Adóköteles jövedelem',
            'tax' => 'Személyi jövedelemadó',
            'note' => 'Becslés adóügyi illetőségű személyekre, legalább 3 hónapos munkaszerződéssel, a 2027. január 1-jétől érvényes szabályok szerint. Az adómentes juttatásokat nem tartalmazza.',
            'salary_required' => 'Add meg a fizetést',
            'salary_too_high' => 'Ez a fizetés túl magas a számításhoz',
            'insurance_too_high' => 'A biztosítási bér túl magas ehhez a fizetéshez',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Borravaló kalkulátor',
        'title' => 'Borravaló kalkulátor – számlaosztás borravalóval',
        'description' => 'Számold ki a számla borravalóját, és hogy mennyit fizet fejenként mindenki, ha elosztjátok.',
        'faq' => [
            [
                'question' => 'Mennyi borravalót érdemes adni?',
                'answer' => 'Országonként eltérő. Az Egyesült Államokban az éttermekben 15–20% a szokásos, sok más országban viszont a szervizdíj már benne van az árban, vagy elég egy kisebb összeg.',
            ],
            [
                'question' => 'Az adózás előtti vagy utáni összeg után adjak borravalót?',
                'answer' => 'Mindkettő rendben van. Az adózás előtti összeg a hagyományos választás, és kicsit alacsonyabb borravalót eredményez.',
            ],
            [
                'question' => 'Mit csinál a felfelé kerekítés?',
                'answer' => 'Minden részlet a következő egész összegre emelkedik, a különbözet pedig a borravalóhoz adódik.',
            ],
        ],
        'fields' => [
            'bill' => 'Számla',
            'tip_percent' => 'Borravaló',
            'people' => 'Személyek száma',
        ],
        'labels' => [
            'per_person' => 'Mindenki fizet',
            'tip' => 'Borravaló',
            'bill' => 'Számla',
            'total' => 'Végösszeg borravalóval',
            'people' => 'Személyek száma',
            'tip_per_person' => 'Borravaló személyenként',
            'bill_required' => 'Add meg a számla összegét',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Átlagkalkulátor (GPA)',
        'title' => 'GPA kalkulátor - Tanulmányi átlag kreditek alapján',
        'description' => 'Számítsd ki a tanulmányi átlagodat a 4.0-s skálán megadott betűjegyekből, vagy tetszőleges skálán megadott számjegyek súlyozott átlagát.',
        'faq' => [
            [
                'question' => 'Hogyan számítják ki a GPA-t?',
                'answer' => 'Szorozd meg az egyes jegyek pontjait a tárgy kreditjeivel, add össze az eredményeket, majd osszd el az összes kredittel.',
            ],
            [
                'question' => 'Hány pontot ér egy-egy betűjegy?',
                'answer' => 'Az A 4, a B 3, a C 2, a D 1, az F pedig 0 pontot ér. A plusz 0,3-at hozzáad, a mínusz 0,3-at levon, de az A+ is 4-nek számít.',
            ],
            [
                'question' => 'Használhatom 10-es, 20-as vagy 100-as skálán értelmezett jegyekhez?',
                'answer' => 'Igen. Válaszd a számjegyeket, és minden jegyet ugyanazon a skálán adj meg. Az eredmény is ezen a skálán lesz.',
            ],
        ],
        'labels' => [
            'course' => 'Tárgy',
            'credits' => 'Kredit',
            'grade' => 'Jegy',
            'add' => 'Tárgy hozzáadása',
            'remove' => 'Tárgy eltávolítása',
            'gpa' => 'GPA',
            'average' => 'Átlag',
            'total_credits' => 'Összes kredit',
            'empty' => 'Válassz jegyet legalább egy tárgyhoz.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online időzítő',
        'title' => 'Online időzítő, stopper és Pomodoro - ingyenes, hanggal',
        'description' => 'Visszaszámláló hanggal, stopper köridőkkel és Pomodoro időzítő a fókuszált munkához, egyetlen oldalon.',
        'faq' => [
            [
                'question' => 'Fut az időzítő, ha másik lapra váltok?',
                'answer' => 'Igen. Tovább számol, és csörög is, miközben más lapokat használsz, a hátralévő idő pedig a lap címében látszik. Ne zárd be a lapot, és ne hagyd elaludni a számítógépet.',
            ],
            [
                'question' => 'Miért nem hallok hangot?',
                'answer' => 'Ellenőrizd, hogy a Hang be van-e kapcsolva, a lap nincs-e némítva, és fel van-e hangosítva. Telefonon a néma módot is kapcsold ki.',
            ],
            [
                'question' => 'Mi az a Pomodoro-technika?',
                'answer' => '25 percig dolgozol, majd 5 percet pihensz. Négy munkamenet után hosszabb, 15 perces szünetet tartasz.',
            ],
        ],
        'labels' => [
            'hours' => 'Óra',
            'minutes' => 'Perc',
            'seconds' => 'Másodperc',
            'minutes_short' => 'perc',
            'start' => 'Indítás',
            'pause' => 'Szünet',
            'lap' => 'Kör',
            'skip' => 'Kihagyás',
            'finished' => 'Lejárt az idő!',
            'focus' => 'Fókusz',
            'short_break' => 'Rövid szünet',
            'long_break' => 'Hosszú szünet',
            'sessions' => 'Befejezett munkamenetek',
            'lap_time' => 'Köridő',
            'total_time' => 'Teljes idő',
        ],
    ],
];

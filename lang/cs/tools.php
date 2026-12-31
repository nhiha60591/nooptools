<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter a validátor online',
        'description' => 'Formátujte, validujte, minifikujte a řaďte JSON. Chyby zobrazují přesný řádek a sloupec.',
        'faq' => [
            [
                'question' => 'Odesílá se mé JSON na server?',
                'answer' => 'Ne. Formátování i validace běží výhradně ve vašem prohlížeči.',
            ],
            [
                'question' => 'Mohu JSON také minifikovat?',
                'answer' => 'Ano. Nastavte Režim na Minifikovat a odstraní se všechny bílé znaky.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný JSON',
            'location' => 'řádek :line, sloupec :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'Prohlížeč JSON online - prohlížejte JSON jako strom',
        'description' => 'Zobrazte JSON jako rozbalovací strom. Vyhledávejte klíče a hodnoty a kopírujte cestu k libovolnému uzlu.',
        'faq' => [
            [
                'question' => 'Odesílá se mé JSON na server?',
                'answer' => 'Ne. JSON se zpracuje a vykreslí jako strom výhradně ve vašem prohlížeči.',
            ],
            [
                'question' => 'Jak získám cestu k hodnotě?',
                'answer' => 'Klikněte na libovolný řádek stromu. Jeho cesta, například $.users[0].name, se zobrazí pod stromem s tlačítkem pro kopírování.',
            ],
            [
                'question' => 'Dokáže otevřít velké soubory?',
                'answer' => 'Ano. Zpočátku se vykreslí jen první úrovně a hlubší úrovně se vykreslí až při jejich otevření, takže velké dokumenty zůstanou rychlé.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný JSON',
            'location' => 'řádek :line, sloupec :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'Formátovač a zvýrazňovač XML online',
        'description' => 'Formátujte a validujte XML s odsazením podle vaší volby.',
        'faq' => [
            [
                'question' => 'Kontroluje můj XML validitu?',
                'answer' => 'Ano. XML parser vašeho prohlížeče dokument zkontroluje a zobrazí první chybu.',
            ],
            [
                'question' => 'Zachovávají se komentáře a CDATA?',
                'answer' => 'Ano. Komentáře, sekce CDATA i instrukce pro zpracování se zachovají beze změny.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'Formátovač a zvýrazňovač SQL online',
        'description' => 'Formátujte SQL dotazy pro MySQL, PostgreSQL, SQLite, SQL Server a Oracle.',
        'faq' => [
            [
                'question' => 'Které dialekty SQL jsou podporovány?',
                'answer' => 'Standardní SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) a Oracle PL/SQL.',
            ],
            [
                'question' => 'Spouští se můj dotaz?',
                'answer' => 'Ne. Dotaz se pouze přeformátuje ve vašem prohlížeči a nikdy se neprovede.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL se nepodařilo naformátovat',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'Zvýrazňovač HTML, CSS a JavaScriptu online',
        'description' => 'Zpřehledněte zminifikovaný nebo nepřehledný kód HTML, CSS a JavaScriptu.',
        'faq' => [
            [
                'question' => 'Umí zrušit minifikaci kódu?',
                'answer' => 'Ano. Vložte minifikovaný kód a ten se znovu odsadí do čitelných řádků.',
            ],
            [
                'question' => 'Mění se tím, jak můj kód funguje?',
                'answer' => 'Ne. Mění se pouze mezery a zalomení řádků.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML a CSV převodník',
        'title' => 'Převod JSON do YAML, XML, CSV nebo TOML online',
        'description' => 'Převod dat mezi JSON, YAML, XML, CSV a TOML v libovolném směru.',
        'faq' => [
            [
                'question' => 'Jak se vnořené objekty zapisují do CSV?',
                'answer' => 'Každý řádek musí být objekt. Vnořené hodnoty se zapisují jako text JSON do své buňky.',
            ],
            [
                'question' => 'Jak se XML mapuje na JSON?',
                'answer' => 'Atributy se stanou klíči začínajícími na @, opakované elementy se změní na pole a smíšený text jde do #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Neplatný vstup',
            'xml_unsupported' => 'Vstup XML vyžaduje prohlížeč s podporou DOMParser.',
            'csv_needs_rows' => 'Výstup CSV vyžaduje seznam objektů, například [{"id": 1}].',
            'row' => 'řádek :row',
            'toml_needs_table' => 'Výstup TOML vyžaduje na nejvyšší úrovni objekt JSON, například {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown do HTML',
        'title' => 'Převodník Markdown do HTML s živým náhledem',
        'description' => 'Převod Markdownu s příchutí GitHub do HTML a zobrazení výsledku v náhledu.',
        'faq' => [
            [
                'question' => 'Jaká varianta Markdownu se používá?',
                'answer' => 'Markdown s příchutí GitHub, včetně tabulek, seznamů úkolů a ohraničených bloků kódu.',
            ],
            [
                'question' => 'Je náhled bezpečný?',
                'answer' => 'Ano. Náhled se zobrazuje v sandboxu, kde nelze spouštět skripty.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML do Markdownu',
        'title' => 'Převodník HTML do Markdownu online',
        'description' => 'Převod HTML na čistý CommonMark nebo Markdown s příchutí GitHub přímo v prohlížeči.',
        'faq' => [
            [
                'question' => 'Jaký je rozdíl mezi CommonMarkem a GFM?',
                'answer' => 'CommonMark je přísný standard Markdownu. GitHub Flavored Markdown na něm staví a přidává tabulky, přeškrtnutí a seznamy úkolů. V režimu CommonMark se tabulky a přeškrtnutí ponechávají jako HTML, což CommonMark umožňuje.',
            ],
            [
                'question' => 'Převádějí se skripty a styly?',
                'answer' => 'Ne. Elementy script, style a form se odstraňují, protože Markdown pro ně nemá ekvivalent.',
            ],
            [
                'question' => 'Mohu převést Markdown zpět do HTML?',
                'answer' => 'Ano. Použijte převodník Markdown do HTML, který navíc zobrazuje živý náhled.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Převodník Unix timestampu',
        'title' => 'Převodník Unix timestampu na datum',
        'description' => 'Převod Unix timestampů na data a dat na timestampy v UTC i ve vašem časovém pásmu.',
        'faq' => [
            [
                'question' => 'Sekundy, nebo milisekundy?',
                'answer' => 'Obojí. Čísla s 12 a více číslicemi se čtou jako milisekundy.',
            ],
            [
                'question' => 'Jaké formáty data mohu zadat?',
                'answer' => 'ISO 8601, například 2026-01-31T09:00:00Z, a většinu běžných formátů data.',
            ],
        ],
        'labels' => [
            'invalid' => 'Zadejte Unix timestamp nebo datum.',
            'unix_seconds' => 'Unixové sekundy',
            'unix_milliseconds' => 'Unix milisekundy',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Místní (:zone)',
            'relative' => 'Relativní',
        ],
    ],

    'color-converter' => [
        'name' => 'Převodník barev',
        'title' => 'Převodník barev: HEX, RGB, HSL a OKLCH',
        'description' => 'Převádějte barvy mezi formáty HEX, RGB, HSL a OKLCH, včetně průhlednosti.',
        'faq' => [
            [
                'question' => 'Jaké vstupní formáty fungují?',
                'answer' => 'HEX (#rgb, #rrggbb, s alfa kanálem), rgb(), hsl() a oklch() v moderní nebo čárkové syntaxi.',
            ],
            [
                'question' => 'Co je OKLCH?',
                'answer' => 'Barevný prostor, ve kterém stejné změny vypadají lidskému oku stejně odlišně. Podporují ho všechny moderní prohlížeče.',
            ],
        ],
        'labels' => [
            'invalid' => 'Barva nebyla rozpoznána. Použijte HEX, rgb(), hsl() nebo oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Převodník velikosti písmen',
        'title' => 'Převodník velikosti písmen: camelCase, snake_case, kebab-case',
        'description' => 'Převádějte text do formátů camelCase, PascalCase, snake_case, kebab-case, Title Case a dalších.',
        'faq' => [
            [
                'question' => 'Mohu převést více řádků najednou?',
                'answer' => 'Ano. Každý řádek se převede samostatně.',
            ],
            [
                'question' => 'Zpracovávají se zkratky?',
                'answer' => 'Ano. Výrazy „getUserByID“ a „HTTPResponse“ se rozdělí na správná slova.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kódování a dekódování',
        'title' => 'Kodér a dekodér Base64 online',
        'description' => 'Kódujte text do Base64 nebo dekódujte Base64 zpět na text, s plnou podporou UTF-8.',
        'faq' => [
            [
                'question' => 'Co je Base64 bezpečné pro URL?',
                'answer' => 'Používá znaky - a _ místo + a / a vynechává výplňový znak =, takže se hodí do URL adres.',
            ],
            [
                'question' => 'Podporuje emotikony a diakritiku?',
                'answer' => 'Ano. Text se nejprve zakóduje do UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný Base64 nebo výsledek není text v UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Kódování a dekódování URL',
        'title' => 'Kodér a dekodér URL online',
        'description' => 'Procentuálně kódujte nebo dekódujte URL adresy a hodnoty v řetězci dotazu.',
        'faq' => [
            [
                'question' => 'Součást URL, nebo celá URL?',
                'answer' => 'Součást URL kóduje také znaky jako / ? & =. Celá URL je ponechá, aby adresa dál fungovala.',
            ],
            [
                'question' => 'Dekóduje se znak + jako mezera?',
                'answer' => 'Ano, při dekódování části URL, jako u dat z HTML formulářů.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatné procentuální kódování na řádku :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Dekodér JWT',
        'title' => 'Dekodér JWT: čtení tvrzení JSON Web Token',
        'description' => 'Dekódujte JSON Web Token a přečtěte si jeho hlavičku, obsah (payload) a dobu platnosti.',
        'faq' => [
            [
                'question' => 'Je bezpečné sem vložit token?',
                'answer' => 'Token se dekóduje pouze ve vašem prohlížeči. Přesto se vyhněte sdílení živých produkčních tokenů.',
            ],
            [
                'question' => 'Ověřuje podpis?',
                'answer' => 'Ne. Ověření vyžaduje tajný klíč nebo veřejný klíč, které by nikdy neměly opustit váš server.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT se skládá ze tří částí oddělených tečkami.',
            'invalid_part' => 'Nepodařilo se dekódovat: :part.',
            'header' => 'Hlavička',
            'payload' => 'Payload',
            'claims' => 'Časové údaje',
            'issued_at' => 'Vydáno',
            'not_before' => 'Neplatné před',
            'expires_at' => 'Vyprší',
            'expired' => 'vypršel',
            'not_expired' => 'stále platný',
            'signature_note' => 'Podpis neověřen: ověření vyžaduje tajný klíč nebo veřejný klíč.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID a ULID generátor',
        'title' => 'Generátor UUID v4, UUID v7 a ULID',
        'description' => 'Generujte náhodné hodnoty UUID v4, časově seřaditelné UUID v7 a ULID hromadně.',
        'faq' => [
            [
                'question' => 'Kterou verzi mám použít?',
                'answer' => 'UUID v7 a ULID se řadí podle času vzniku, což se hodí pro databázové klíče. UUID v4 je zcela náhodné.',
            ],
            [
                'question' => 'Jsou dostatečně náhodné?',
                'answer' => 'Ano. Používají kryptograficky bezpečný generátor náhodných čísel vašeho prohlížeče.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generátor hashů',
        'title' => 'Generátor MD5, SHA-1, SHA-256 a SHA-512 hashů',
        'description' => 'Generujte hashe MD5, SHA-1, SHA-256, SHA-384 a SHA-512 z libovolného textu.',
        'faq' => [
            [
                'question' => 'Můžu hashovat hesla tímto nástrojem?',
                'answer' => 'Hesla neukládejte jako prosté hashe. Použijte raději bcrypt nebo Argon2 na svém serveru.',
            ],
            [
                'question' => 'Je MD5 ještě bezpečné?',
                'answer' => 'Jen pro kontrolní součty. MD5 a SHA-1 jsou pro bezpečnostní účely prolomené.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hashe SHA vyžadují zabezpečené (HTTPS) připojení. Otevřete tuto stránku přes HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Počítadlo slov a znaků',
        'title' => 'Počítadlo slov a znaků online',
        'description' => 'Počítejte slova, znaky, věty, odstavce a dobu čtení v libovolném jazyce.',
        'faq' => [
            [
                'question' => 'Počítá japonská nebo čínská slova?',
                'answer' => 'Ano. Slova se rozpoznávají pomocí segmentace textu podle jazyka, kterou podporuje váš prohlížeč.',
            ],
            [
                'question' => 'Jak se počítá doba čtení?',
                'answer' => 'Při rychlosti 200 slov za minutu, zaokrouhleno nahoru.',
            ],
        ],
        'labels' => [
            'words' => 'Slova',
            'characters' => 'Znaky',
            'characters_no_spaces' => 'Znaky bez mezer',
            'sentences' => 'Věty',
            'paragraphs' => 'Odstavce',
            'lines' => 'Řádky',
            'reading_time' => 'Doba čtení',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML prohlížeč',
        'title' => 'Online XML prohlížeč – procházejte XML jako strom',
        'description' => 'Zobrazte XML jako rozbalitelný strom s atributy, vyhledáváním a cestami k uzlům. Umí také formátovat a ověřovat.',
        'faq' => [
            [
                'question' => 'Odesílá se můj XML na server?',
                'answer' => 'Ne. XML se zpracuje a vykreslí jako strom přímo ve vašem prohlížeči.',
            ],
            [
                'question' => 'Jak se zobrazují atributy?',
                'answer' => 'Atributy se zobrazují jako klíče začínající znakem @, například @id. Text smíšený s podřízenými prvky se zobrazí jako #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatné XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML prohlížeč',
        'title' => 'Online HTML prohlížeč – náhled a úprava HTML',
        'description' => 'Vložte HTML a zobrazí se jeho náhled a úhledně odsazený kód. Skripty jsou blokovány, takže náhled je bezpečný.',
        'faq' => [
            [
                'question' => 'Spouští se JavaScript v mém HTML?',
                'answer' => 'Ne. Náhled je v izolovaném rámci s vypnutými skripty, takže vložený kód nemůže běžet ani se nemůže dostat na tuto stránku.',
            ],
            [
                'question' => 'Nahrává se můj HTML kód na server?',
                'answer' => 'Ne. Formátování i náhled probíhají ve vašem prohlížeči.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS validátor',
        'title' => 'Online CSS validátor – kontrola CSS na chyby',
        'description' => 'Najděte neznámé vlastnosti, neplatné hodnoty, chybné selektory a neuzavřené složené závorky, včetně čísel řádků.',
        'faq' => [
            [
                'question' => 'Podle čeho validátor rozhoduje, co je platné?',
                'answer' => 'Využívá CSS engine vašeho prohlížeče. Vlastnost nebo hodnota, kterou prohlížeč nepodporuje, se nahlásí, takže výsledky odpovídají moderním prohlížečům.',
            ],
            [
                'question' => 'Proč je vlastnost s prefixem výrobce označena?',
                'answer' => 'Prefixy jako -moz- fungují jen v jednom prohlížeči. Pokud je váš prohlížeč neznává, zobrazí se seznam, abyste si ověřili, zda ještě jsou potřeba.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč nedokáže zkontrolovat CSS.',
            'missing_colon' => 'Očekáváno „vlastnost: hodnota“, ale nalezeno „:text“',
            'empty_value' => '„:property“ nemá hodnotu',
            'unknown_property' => 'Neznámá vlastnost „:property“',
            'unknown_vendor_property' => 'Vlastnost s prefixem výrobce „:property“ tento prohlížeč nepodporuje',
            'invalid_value' => 'Neplatná hodnota pro „:property“: :value',
            'unknown_at_rule' => 'Neznámé pravidlo at-rule :name',
            'missing_selector' => 'Pravidlu chybí selektor',
            'invalid_selector' => 'Neplatný selektor „:selector“',
            'unexpected_brace' => 'Neočekávaná „}“ bez otevřeného bloku',
            'unexpected_text' => 'Neočekávaný text „:text“',
            'unclosed_block' => 'Blok otevřený zde není nikdy uzavřen',
            'valid' => 'Nebyly nalezeny žádné chyby.',
            'summary' => ':rules pravidel a :declarations deklarací zkontrolováno.',
            'found' => 'Nalezeno problémů: :count',
            'line' => 'Řádek :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel na HTML tabulku',
        'title' => 'Převodník Excelu na HTML tabulku online',
        'description' => 'Vložte buňky z Excelu nebo Google Sheets, případně CSV, a získejte čistou HTML tabulku s živým náhledem.',
        'faq' => [
            [
                'question' => 'Mohu nahrát soubor .xlsx?',
                'answer' => 'Ne přímo. Vyberte buňky v Excelu, zkopírujte je a vložte sem. Můžete také otevřít soubor CSV.',
            ],
            [
                'question' => 'Je HTML escapované?',
                'answer' => 'Ano. Znaky jako < a & ve vašich buňkách jsou escapovány, takže tabulka zobrazuje přesně to, co jste vložili.',
            ],
        ],
        'labels' => [
            'empty' => 'Nenalezeny žádné řádky',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Převodník číselných soustav',
        'title' => 'Hex na decimální, decimální na hex a binární převodník',
        'description' => 'Převádějte čísla mezi desítkovou, šestnáctkovou, binární a osmičkovou soustavou. Zvládne velmi velká i záporná čísla.',
        'faq' => [
            [
                'question' => 'Jak pozná, jakou soustavu jsem zadal?',
                'answer' => 'Použijte předponu: 0x pro hex, 0b pro binární, 0o pro osmičkovou. Bez předpony znamenají pouze číslice desítkovou soustavu a písmena A–F šestnáctkovou. Soustavu můžete také zvolit v poli Z.',
            ],
            [
                'question' => 'Existuje limit velikosti?',
                'answer' => 'Žádný prakticky neexistuje. Čísla se zpracovávají jako velká celá čísla, takže se zachovává každá číslice.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatné číslo: :value',
            'decimal' => 'Desítková',
            'hex' => 'Šestnáctková',
            'binary' => 'Binární',
            'octal' => 'Osmičková',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Převodník REM na PX',
        'title' => 'Převodník REM na PX a PX na REM',
        'description' => 'Převádějte rem na px a px na rem s libovolnou základní velikostí písma. Funguje na jednotlivé hodnoty i na celé bloky CSS.',
        'faq' => [
            [
                'question' => 'Jakou základní velikost písma mám použít?',
                'answer' => 'Prohlížeče používají výchozí hodnotu 16px, takže 1rem = 16px. Změňte ji, pokud váš web nastavuje jinou velikost písma na prvku html.',
            ],
            [
                'question' => 'Mohu vložit CSS?',
                'answer' => 'Ano. Každá hodnota rem (nebo px, při převodu opačným směrem) v textu se převede a zbytek zůstane zachován.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Základní velikost písma musí být větší než 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generátor odstínů barev',
        'title' => 'Odstíny, tóny a půltóny barvy z HEX',
        'description' => 'Vytvořte světlejší tóny, tmavší odstíny a tlumené varianty libovolné barvy HEX, RGB nebo HSL po krocích 10 %. Kliknutím na vzorek jej zkopírujete.',
        'faq' => [
            [
                'question' => 'Jaký je rozdíl mezi světlejšími tóny, odstíny a tlumenými variantami?',
                'answer' => 'Světlejší tón přidává bílou, odstín přidává černou a tlumená varianta přidává šedou. Každý řádek přechází od vaší barvy k čisté směsi po krocích 10 %.',
            ],
            [
                'question' => 'Jaké formáty barev mohu zadat?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() a oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatná barva. Zkuste #3b82f6, rgb(59 130 246) nebo hsl(217 91% 60%).',
            'tints' => 'Světlejší tóny',
            'shades' => 'Odstíny',
            'tones' => 'Odstíny',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Obrázek na Base64',
        'title' => 'Převodník obrázku na Base64 online',
        'description' => 'Převeďte obrázek na datovou URL Base64, CSS pozadí, HTML značku img nebo Markdown. Funguje offline.',
        'faq' => [
            [
                'question' => 'Je můj obrázek nahráván?',
                'answer' => 'Ne. Soubor načte váš prohlížeč a nikdy neopustí vaše zařízení.',
            ],
            [
                'question' => 'Kdy má smysl vložit obrázek jako Base64?',
                'answer' => 'U malých ikon a obrázků, abyste ušetřili požadavek. Base64 je přibližně o třetinu větší než soubor, takže u velkých obrázků dál používejte běžné soubory.',
            ],
        ],
        'labels' => [
            'invalid' => 'Tento soubor nelze načíst jako obrázek',
        ],
    ],

    'background-remover' => [
        'name' => 'Odstranění pozadí',
        'title' => 'Odstranění pozadí z obrázku online zdarma',
        'description' => 'Odstraňte pozadí z fotografie během několika sekund. Získejte průhledné PNG nebo umístěte objekt na jednobarevné pozadí.',
        'faq' => [
            [
                'question' => 'Nahrává se můj obrázek?',
                'answer' => 'Jen u metody AI. Obrázky na jednoduchém jednobarevném pozadí, jako většina log a ikon, se zpracují ve vašem prohlížeči a nikdy neopustí vaše zařízení. Fotografie se kvůli modelu AI odešlou přes HTTPS na náš server a do hodiny se smažou. Nikdy se nesdílejí ani nepoužívají k jiným účelům.',
            ],
            [
                'question' => 'Co dělají režimy Automaticky, AI a Jednobarevné pozadí?',
                'answer' => 'Jednobarevné pozadí odstraní jednu rovnoměrnou barvu pozadí s hladkými okraji, což dává nejostřejší výsledek u log, ikon a grafiky. AI najde objekt na fotografii. Automaticky použije Jednobarevné pozadí, když jsou okraje obrázku jedné barvy, jinak AI. Pokud zůstane část pozadí, zvyšte toleranci barvy, pokud mizí části objektu, snižte ji.',
            ],
            [
                'question' => 'Které obrázky fungují nejlépe?',
                'answer' => 'Fotografie s jedním výrazným objektem, například osobou, produktem nebo zvířetem, na pozadí, které se od něj dobře odlišuje. Jemné vlasy a průhledné předměty mohou vyžadovat drobné doladění.',
            ],
            [
                'question' => 'Které formáty a velikosti jsou podporovány?',
                'answer' => 'Obrázky PNG, JPG a WebP do 20 MB a 6000 × 6000 pixelů. Výsledkem je vždy PNG o stejné velikosti, jakou má váš obrázek.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Použijte obrázek PNG, JPG nebo WebP do 20 MB a 6000 × 6000 pixelů',
            'rate_limited' => 'Příliš mnoho obrázků za krátkou dobu. Počkejte prosím minutu a zkuste to znovu',
            'timeout' => 'Trvá to příliš dlouho. Zkuste to prosím znovu nebo použijte menší obrázek',
            'failed' => 'Z tohoto obrázku se nepodařilo odstranit pozadí. Zkuste prosím jiný',
            'network' => 'Nepodařilo se spojit se serverem. Zkontrolujte připojení a zkuste to znovu',
            'method_solid' => 'Jednobarevné pozadí · ve vašem prohlížeči',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Komprese obrázků',
        'title' => 'Komprese obrázků online – zmenšení velikosti souborů JPG, PNG a WebP',
        'description' => 'Zmenšete obrázky JPG, PNG a WebP přímo v prohlížeči. Vyberte kvalitu a uvidíte, kolik místa ušetříte. Nic se nenahrává.',
        'faq' => [
            [
                'question' => 'Nahrává se můj obrázek?',
                'answer' => 'Ne. Obrázek se komprimuje ve vašem prohlížeči a váš počítač ani telefon neopustí.',
            ],
            [
                'question' => 'Co dělá volba Chytrá?',
                'answer' => 'Fotografie JPG zůstanou ve formátu JPG a vše ostatní, například snímky obrazovky a grafiku v PNG, uloží jako WebP. WebP je mnohem menší než PNG a zachovává průhlednost.',
            ],
            [
                'question' => 'Jakou kvalitu zvolit?',
                'answer' => 'Pro fotografie na webu je dobrým kompromisem 70–80 %: soubor je výrazně menší a rozdíl je těžko znatelný. Pro náhledy zvolte méně, pro obrázky, které si lidé budou přibližovat, více.',
            ],
            [
                'question' => 'Proč se můj obrázek nezmenšil?',
                'answer' => 'Je už dobře komprimovaný. Pokud by další komprese místo neušetřila, dostanete zpět originál.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč tento obrázek nedokáže otevřít. Zkuste soubor PNG, JPG, GIF nebo WebP',
            'size_change' => 'bylo :from (:percent)',
            'already_small' => 'už je dobře komprimovaný, ponechán originál',
        ],
    ],

    'image-resizer' => [
        'name' => 'Změna velikosti obrázků',
        'title' => 'Změna velikosti obrázků online – šířka a výška v pixelech',
        'description' => 'Změňte velikost obrázku JPG, PNG nebo WebP na přesnou šířku a výšku v pixelech, případně se zachováním poměru stran. Funguje přímo v prohlížeči.',
        'faq' => [
            [
                'question' => 'Jak zachovat poměr stran?',
                'answer' => 'Zadejte jen šířku nebo jen výšku a druhý rozměr nechte na 0. Dopočítá se automaticky. Pokud zadáte oba rozměry a zvolíte Zachovat poměr stran, obrázek se vejde do této velikosti.',
            ],
            [
                'question' => 'Mohu obrázek zvětšit?',
                'answer' => 'Ano, až na 10 000 pixelů na každé straně. Zvětšením se nepřidají detaily, takže malý obrázek bude vypadat měkčeji.',
            ],
            [
                'question' => 'Jaký formát dostanu?',
                'answer' => 'Stejný jako u vašeho obrázku: JPG zůstane JPG, PNG zůstane PNG a WebP zůstane WebP. Ostatní formáty, například GIF, se uloží jako PNG.',
            ],
            [
                'question' => 'Nahrává se můj obrázek?',
                'answer' => 'Ne. Velikost se mění ve vašem prohlížeči a obrázek vaše zařízení neopustí.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč tento obrázek nedokáže otevřít. Zkuste soubor PNG, JPG, GIF nebo WebP',
            'size_required' => 'Zadejte šířku, výšku, nebo obojí',
            'too_large' => 'Výsledek může mít na každé straně nejvýše :max pixelů',
            'original_size' => 'bylo :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Převodník obrázků',
        'title' => 'Převodník obrázků – převod PNG, JPG a WebP online',
        'description' => 'Převádějte obrázky mezi formáty PNG, JPG a WebP přímo v prohlížeči: WebP na PNG, PNG na JPG, JPG na WebP a další. Nic se nenahrává.',
        'faq' => [
            [
                'question' => 'Které formáty mohu převádět?',
                'answer' => 'Jakýkoli obrázek, který váš prohlížeč otevře, včetně PNG, JPG, GIF, WebP, SVG, BMP a AVIF, do formátu PNG, JPG nebo WebP.',
            ],
            [
                'question' => 'Co se stane s průhledností?',
                'answer' => 'PNG a WebP ji zachovají. JPG průhlednost uložit neumí, proto se průhledné oblasti vyplní zvolenou barvou pozadí.',
            ],
            [
                'question' => 'Co mění kvalita?',
                'answer' => 'Jak silně se JPG a WebP komprimují. Nižší kvalita znamená menší soubor. PNG je bezeztrátové, takže se kvalita u něj neuplatní.',
            ],
            [
                'question' => 'Podporují se animované GIFy?',
                'answer' => 'Převede se pouze první snímek.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč tento obrázek neumí otevřít. Zkuste soubor PNG, JPG, GIF nebo WebP',
            'format_unsupported' => 'váš prohlížeč tento formát neumí uložit, obrázek byl uložen jako PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Otočení a převrácení obrázku',
        'title' => 'Otočit obrázek online – otočení o 90° a převrácení obrázků',
        'description' => 'Otočte obrázek o 90°, 180° nebo 270° a převraťte ho vodorovně či svisle, aby vznikl zrcadlový obraz. Funguje přímo v prohlížeči, nic se nenahrává.',
        'faq' => [
            [
                'question' => 'Proč je moje fotka na boku?',
                'answer' => 'Telefony ukládají informaci o tom, jak byly drženy, odděleně od samotného snímku a některé aplikace ji ignorují. Otočte fotku zde a stáhněte ji, tím ji opravíte natrvalo.',
            ],
            [
                'question' => 'Jak obrázek zrcadlově převrátit?',
                'answer' => 'Zapněte Převrátit vodorovně, tím se prohodí levá a pravá strana jako v zrcadle. Převrátit svisle obrázek otočí hlavou dolů.',
            ],
            [
                'question' => 'Snižuje otáčení kvalitu?',
                'answer' => 'Obrázky PNG zachovají každý pixel. JPG a WebP se ukládají znovu ve vysoké kvalitě, takže rozdíl je velmi těžké poznat.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč tento obrázek neumí otevřít. Zkuste soubor PNG, JPG, GIF nebo WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 na obrázek',
        'title' => 'Dekodér Base64 na obrázek online',
        'description' => 'Vložte Base64 nebo datovou URL a zobrazte náhled obrázku, zjistěte jeho velikost a stáhněte ho jako soubor.',
        'faq' => [
            [
                'question' => 'Potřebuji předponu data:image/...?',
                'answer' => 'Ne. Samotný Base64 funguje také. Typ obrázku se zjistí podle prvních bajtů souboru.',
            ],
            [
                'question' => 'Které formáty jsou podporovány?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO a AVIF, pokud je váš prohlížeč dokáže zobrazit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Toto není platný Base64',
            'not_image' => 'Tento Base64 neobsahuje obrázek, který váš prohlížeč umí zobrazit',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binární kód na text',
        'title' => 'Převodník binárního kódu na text a ASCII online',
        'description' => 'Převádějte binární, hexadecimální, osmičkové nebo desítkové kódy ASCII na text a zpět. Podporuje UTF-8 a emotikony.',
        'faq' => [
            [
                'question' => 'Co dělá formát Decimal?',
                'answer' => 'Čte a zapisuje kódy znaků, například 72 105 pro „Hi“. Jde o kódy ASCII pro anglický text a kódové body Unicode pro ostatní znaky.',
            ],
            [
                'question' => 'Potřebuji mezery mezi bajty?',
                'answer' => 'Ne. Dlouhý řetězec jako 0100100001101001 se automaticky rozdělí na osmibitové bajty.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" není pro tento formát platné',
            'byte_range' => '":token" je větší než jeden bajt (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Šifrovat a dešifrovat text',
        'title' => 'Šifrování a dešifrování textu online pomocí AES-256',
        'description' => 'Zašifrujte text heslem pomocí AES-256-GCM a poté ho dešifrujte stejným heslem.',
        'faq' => [
            [
                'question' => 'Jak silné je šifrování?',
                'answer' => 'Používá AES-256-GCM. Klíč se vytváří z vašeho hesla pomocí PBKDF2-SHA-256 s 250 000 iteracemi a náhodnou solí, takže nejvíce záleží na délce hesla.',
            ],
            [
                'question' => 'Proč je výstup pokaždé jiný?',
                'answer' => 'Při každém šifrování se použije nová náhodná sůl a IV, takže stejný text nikdy nevytvoří stejný výsledek. Dešifrovat lze kterýkoli z výsledků.',
            ],
            [
                'question' => 'Mohu dešifrovat text vytvořený jinými nástroji?',
                'answer' => 'Pouze text vytvořený tímto nástrojem. Jiné nástroje používají jiné formáty.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Váš prohlížeč zde nepodporuje šifrování. Použijte zabezpečenou stránku (https).',
            'password_required' => 'Zadejte heslo',
            'invalid' => 'Toto není text zašifrovaný tímto nástrojem',
            'wrong_password' => 'Chybné heslo nebo byl text změněn',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Generátor náhodných emoji',
        'title' => 'Generátor náhodných emoji - Vyberte náhodná emoji',
        'description' => 'Získejte náhodná emoji ze všech kategorií nebo jen z kategorií smajlíci, zvířata, jídlo, vlajky a další.',
        'faq' => [
            [
                'question' => 'Jsou výběry opravdu náhodné?',
                'answer' => 'Ano. Používají bezpečný generátor náhodných čísel vašeho prohlížeče.',
            ],
            [
                'question' => 'Proč některá emoji vypadají jinak?',
                'answer' => 'Každý systém vykresluje emoji vlastním písmem, takže na Apple, Androidu a Windows vypadají mírně odlišně.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generátor 2FA kódů',
        'title' => 'Generátor 2FA kódů – získejte 2FA kódy z tajného klíče (TOTP)',
        'description' => 'Vložte tajný klíč 2FA nebo odkaz otpauth:// a získejte aktuální 6místný kód dvoufázového ověření. Kódy se vytvářejí ve vašem prohlížeči a automaticky se obnovují.',
        'faq' => [
            [
                'question' => 'Odesílá se můj tajný klíč 2FA někam?',
                'answer' => 'Ne. Kódy se počítají ve vašem prohlížeči pomocí Web Crypto API. Váš tajný klíč se nikdy neodesílá na naše servery ani neukládá.',
            ],
            [
                'question' => 'Kde najdu svůj tajný klíč 2FA?',
                'answer' => 'Při zapnutí dvoufázového ověření většina webů zobrazí QR kód s odkazem typu „Nelze naskenovat?“, který odhalí klíč – řetězec písmen A–Z a číslic 2–7.',
            ],
            [
                'question' => 'Proč je můj kód odmítnut?',
                'answer' => 'Kódy závisí na čase, proto zkontrolujte, zda má vaše zařízení správně nastavené hodiny. Pokud web používá nestandardní nastavení, zkontrolujte také počet číslic, periodu a algoritmus.',
            ],
            [
                'question' => 'Mohu to použít pro více účtů?',
                'answer' => 'Ano. Každý tajný klíč nebo odkaz otpauth:// zadejte na samostatný řádek a uvidíte všechny kódy najednou.',
            ],
            [
                'question' => 'Mám tento nástroj používat místo autentizační aplikace?',
                'answer' => 'Použijte ho k otestování klíče, nastavení účtu nebo k získání kódu, když nemáte po ruce telefon. Pro každodenní přihlašování ukládejte své klíče v autentizační aplikaci nebo správci hesel.',
            ],
        ],
        'labels' => [
            'empty' => 'Vlevo vložte tajný klíč 2FA nebo odkaz otpauth:// a zobrazí se jeho kód.',
            'next' => 'Další:',
            'refreshes' => 'Nový kód za :seconds s',
            'invalid_secret' => 'Neplatný tajný klíč 2FA: :value. Použijte písmena A–Z a číslice 2–7.',
            'invalid_uri' => 'Tento odkaz otpauth:// se nepodařilo přečíst.',
            'hotp_unsupported' => 'Podporovány jsou pouze časové kódy (otpauth://totp).',
            'needs_https' => 'Váš prohlížeč povoluje tento nástroj pouze na zabezpečené stránce (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Generátor QR kódů',
        'title' => 'Generátor QR kódů zdarma – vytvořte QR kódy jako SVG nebo PNG',
        'description' => 'Převeďte odkaz, text, přihlašovací údaje k Wi-Fi nebo vizitku na QR kód. Vyberte barvy, velikost a úroveň opravy chyb a stáhněte jej jako SVG nebo PNG. Bez registrace, bez vodoznaku.',
        'faq' => [
            [
                'question' => 'Vyprší platnost těchto QR kódů?',
                'answer' => 'Ne. Text je uložen přímo v QR kódu, ne na serveru, takže funguje tak dlouho, dokud je platný jeho obsah. Neexistuje žádné sledovací přesměrování, které by šlo vypnout.',
            ],
            [
                'question' => 'Mám stáhnout SVG, nebo PNG?',
                'answer' => 'SVG je vektorový obrázek, který zůstane ostrý v jakékoli velikosti, takže je nejlepší pro tisk a grafické nástroje. PNG je rastrový obrázek, který funguje všude, například v dokumentech, chatech a na webových stránkách.',
            ],
            [
                'question' => 'Jakou úroveň opravy chyb zvolit?',
                'answer' => 'Střední se hodí pro většinu použití. Vyberte Vysokou, pokud se bude kód tisknout v malé velikosti, může se zašpinit nebo bude překrytý logem. Nízká vytvoří nejmenší kód pro dlouhý text zobrazený na obrazovce.',
            ],
            [
                'question' => 'Kolik textu se vejde do QR kódu?',
                'answer' => 'Až 2 953 bajtů textu na nízké úrovni, nebo 7 089 číslic. Čím více obsahu vložíte, tím je kód hustší a hůře se skenuje, proto odkazy zkracujte.',
            ],
            [
                'question' => 'Mohu změnit barvy?',
                'answer' => 'Ano. Zadejte libovolné barvy HEX, ale kód by měl být tmavý na světlém pozadí se silným kontrastem. Mnoho čteček neumí přečíst světlé kódy na tmavém pozadí.',
            ],
            [
                'question' => 'Odesílá se můj text někam?',
                'answer' => 'Ne. QR kód se vytváří ve vašem prohlížeči, takže text, včetně hesel k Wi-Fi, se nikdy nedostane na naše servery.',
            ],
            [
                'question' => 'Mohu přidat své logo?',
                'answer' => 'Ano. Klikněte na Otevřít soubor vedle položky Logo a vyberte obrázek. Logo se umístí doprostřed kódu a kód se přepne na vysokou korekci chyb, aby šel stále naskenovat. Velikost loga nechte na 30 % nebo méně a kód si vyzkoušejte telefonem.',
            ],
        ],
        'labels' => [
            'details' => 'Verze :version · :modules × :modules modulů',
            'too_long' => 'Tento text je pro QR kód příliš dlouhý. Při této úrovni opravy chyb je limit :limit bajtů. Zkraťte text nebo zvolte nižší úroveň.',
            'invalid_color' => '„:value“ není platná barva. Použijte kód HEX, například #000000.',
            'logo_level' => 'Vysoká korekce chyb (logo)',
            'invalid_logo' => 'Logo musí být obrazový soubor, například PNG, JPG nebo SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Generátor bankovních QR kódů pro Vietnam',
        'title' => 'Generátor bankovních QR kódů pro Vietnam – vytvořte QR kód pro bankovní převod (statický nebo dynamický)',
        'description' => 'Vytvořte QR kód pro bankovní převod, který načte každá vietnamská bankovní aplikace. Vyberte banku, zadejte číslo účtu a pro dynamický QR kód přidejte částku a poznámku k převodu.',
        'faq' => [
            [
                'question' => 'Jaký je rozdíl mezi statickým a dynamickým QR kódem?',
                'answer' => 'Statický QR kód obsahuje pouze vaši banku a číslo účtu, takže částku zadává plátce. Vytiskněte ho jednou a používejte ho pro všechny platby. Dynamický QR kód obsahuje také částku, takže plátce převod pouze potvrdí. Pro každou objednávku nebo fakturu vytvořte nový.',
            ],
            [
                'question' => 'Které aplikace ho umí načíst?',
                'answer' => 'Každá bankovní aplikace ve Vietnamu, která podporuje převody NAPAS 247, včetně Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB a VPBank, a také peněženky jako MoMo a ZaloPay.',
            ],
            [
                'question' => 'Vyprší platnost dynamického QR kódu?',
                'answer' => 'Ne. „Dynamický“ zde znamená, že kód obsahuje částku, nikoli že je uložen online. Údaje jsou přímo v kódu, takže funguje, dokud je účet otevřený.',
            ],
            [
                'question' => 'Proč se z poznámky k převodu odstraňuje diakritika?',
                'answer' => 'Banky v poznámce k převodu přijímají pouze písmena bez diakritiky, číslice a mezery, takže „Thanh toán“ se změní na „Thanh toan“. Poznámka může mít nejvýše 50 znaků.',
            ],
            [
                'question' => 'Musím zadávat jméno majitele účtu?',
                'answer' => 'Ne. Bankovní aplikace plátce vyhledá jméno podle banky a čísla účtu a zobrazí ho před potvrzením převodu, takže ho plátce může zkontrolovat.',
            ],
            [
                'question' => 'Odesílají se moje bankovní údaje někam?',
                'answer' => 'Ne. QR kód se vytváří ve vašem prohlížeči, takže číslo účtu, částka ani poznámka se nikdy nedostanou na naše servery.',
            ],
            [
                'question' => 'K čemu slouží ID transakce?',
                'answer' => 'Použijte ho pro číslo objednávky, faktury nebo rezervace, abyste mohli jednotlivé platby spárovat. Ukládá se do pole reference v QR kódu a také se přidává na začátek poznámky k převodu, protože většina bank zobrazuje ve výpisu jen poznámku. Použijte pouze písmena a číslice, nejvýše 25 znaků.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Číslo účtu z bankovní aplikace, bez mezer. Nejde o číslo karty.',
            'hint_type_static' => 'Obsahuje pouze váš účet. Částku zadává plátce, takže kód můžete jednou vytisknout a používat opakovaně.',
            'hint_type_dynamic' => 'Obsahuje částku, takže plátce pouze potvrdí platbu. Pro každou platbu vytvořte nový kód.',
            'hint_transaction_id' => 'Číslo objednávky nebo faktury pro spárování platby. Přidá se na začátek poznámky k převodu.',
            'hint_note' => 'Zobrazí se u převodu. Diakritika se odstraní automaticky.',
            'placeholder_account' => 'např. 0123456789',
            'placeholder_amount' => 'např. 250000',
            'placeholder_transaction_id' => 'např. DH1024',
            'placeholder_note' => 'např. Platba za objednávku',
            'any_amount' => 'Částku zadá plátce',
            'invalid_account' => 'Zadejte platné číslo účtu: nejvýše 19 písmen nebo číslic.',
            'invalid_bank' => 'Vyberte banku ze seznamu.',
            'invalid_amount' => 'Zadejte částku pro dynamický QR kód, nebo zvolte Statický a nechte částku zadat plátce.',
            'note_too_long' => 'ID transakce a poznámka k převodu mohou mít dohromady nejvýše :max znaků.',
            'invalid_transaction_id' => 'ID transakce může obsahovat pouze písmena a číslice, nejvýše :max znaků.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Číslo slovy',
        'title' => 'Převodník čísel na slova online',
        'description' => 'Napište čísla slovy v angličtině, španělštině, vietnamštině nebo japonštině, včetně desetinných míst.',
        'faq' => [
            [
                'question' => 'Jak velké číslo lze převést na slova?',
                'answer' => 'Až 30 číslic s libovolným počtem desetinných míst.',
            ],
            [
                'question' => 'Jak se čtou desetinná místa?',
                'answer' => 'Číslici po číslici za desetinnou čárkou, například „three point one four“ pro 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'too_large' => 'Čísla mohou mít nejvýše :digits číslic',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validátor TOML',
        'title' => 'Validátor TOML online - Kontrola syntaxe TOML',
        'description' => 'Zkontrolujte soubory TOML, například Cargo.toml nebo pyproject.toml, zda neobsahují syntaktické chyby, s přesným řádkem a sloupcem.',
        'faq' => [
            [
                'question' => 'Která verze TOML je podporována?',
                'answer' => 'TOML 1.0, aktuální verze používaná nástroji Cargo, Poetry, uv a většinou dalších nástrojů.',
            ],
            [
                'question' => 'Je můj soubor nahráván?',
                'answer' => 'Ne. Soubor se zpracovává ve vašem prohlížeči.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný TOML',
            'location' => 'řádek :line, sloupec :column',
            'valid' => 'Platný TOML.',
            'summary' => ':tables tabulek a :keys klíčů.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validátor JavaScriptu',
        'title' => 'Validátor JavaScriptu online - Kontrola syntaxe JS',
        'description' => 'Najděte syntaktické chyby v JavaScriptu s přesným řádkem a sloupcem. Váš kód se pouze analyzuje, nikdy se nespouští.',
        'faq' => [
            [
                'question' => 'Spustí se můj kód?',
                'answer' => 'Ne. Kód se pouze analyzuje parserem acorn, takže se nic z něj nevykonává.',
            ],
            [
                'question' => 'Kontroluje to chyby nebo styl?',
                'answer' => 'Ne. Kontroluje pouze syntaxi: závorky, čárky, klíčová slova a podobně. Nástroj jako ESLint najde chyby a problémy se stylem.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný JavaScript',
            'location' => 'řádek :line, sloupec :column',
            'valid' => 'Nebyly nalezeny žádné syntaktické chyby.',
            'summary' => 'Analyzováno jako :type s :statements příkazy nejvyšší úrovně.',
            'module' => 'modul',
            'script' => 'skript',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formátovač Lua',
        'title' => 'Formátovač a beautifier Lua online',
        'description' => 'Formátujte kód v Lua s jednotným odsazením a mezerami. Používá StyLua, oblíbený formátovač jazyka Lua.',
        'faq' => [
            [
                'question' => 'Které verze Lua jsou podporovány?',
                'answer' => 'Lua 5.1 až 5.4 a Luau (Roblox).',
            ],
            [
                'question' => 'Je můj kód nahráván?',
                'answer' => 'Ne. StyLua běží ve vašem prohlížeči jako WebAssembly, takže kód zůstává na vašem zařízení.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua se nepodařilo naformátovat',
            'location' => 'řádek :line, sloupec :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Převodník JSON na JSONL',
        'title' => 'Převodník JSON na JSONL (JSON Lines) online',
        'description' => 'Převeďte pole JSON na JSON Lines, jeden objekt na řádek, nebo převeďte JSONL zpět na pole JSON.',
        'faq' => [
            [
                'question' => 'Co je JSONL?',
                'answer' => 'JSON Lines je textový formát, kde každý řádek obsahuje jednu hodnotu JSON. Používá se pro logy, datové exporty a datové sady pro strojové učení, protože jej lze číst řádek po řádku.',
            ],
            [
                'question' => 'Co když můj JSON není pole?',
                'answer' => 'Jediný objekt se převede na jediný řádek.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný JSON',
            'location' => 'řádek :line, sloupec :column',
            'invalid_line' => 'Neplatný JSON na řádku :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Převodník TOML na JSON',
        'title' => 'Převodník TOML na JSON online',
        'description' => 'Převádějte konfigurační soubory TOML na JSON. Podporovány jsou tabulky, pole tabulek i data.',
        'faq' => [
            [
                'question' => 'Jak se převádějí data v TOML?',
                'answer' => 'Data a časy se převádějí na řetězce ISO 8601, protože JSON nemá datový typ.',
            ],
            [
                'question' => 'Je můj soubor nahráván?',
                'answer' => 'Ne. Převod probíhá ve vašem prohlížeči.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný TOML',
            'location' => 'řádek :line, sloupec :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Převodník JSON na TOML',
        'title' => 'Převodník JSON na TOML online',
        'description' => 'Převádějte JSON na TOML pro konfigurační soubory. Vnořené objekty se změní na tabulky.',
        'faq' => [
            [
                'question' => 'Co se stane s hodnotami null?',
                'answer' => 'TOML nemá hodnotu null, takže klíče s hodnotou null jsou vynechány.',
            ],
            [
                'question' => 'Proč musí být JSON objekt?',
                'answer' => 'Dokument TOML je vždy tabulka klíčů, takže nejvyšší úroveň JSON musí být objekt, nikoli pole nebo jediná hodnota.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný JSON',
            'location' => 'řádek :line, sloupec :column',
            'needs_object' => 'Nejvyšší úroveň musí být objekt JSON, například {"name": "app"}.',
            'cannot_convert' => 'Nelze převést na TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Převodník HTML na JSX',
        'title' => 'Převodník HTML do JSX pro React',
        'description' => 'Převeďte HTML na JSX pro React: className, htmlFor, objekty stylů, atributy v camelCase a samozavírací značky.',
        'faq' => [
            [
                'question' => 'Co se změní?',
                'answer' => 'class se změní na className, for na htmlFor, inline styly na objekty, atributy jako tabindex na camelCase, prázdné značky se samozavřou a komentáře se změní na komentáře JSX.',
            ],
            [
                'question' => 'Spustí se HTML?',
                'answer' => 'Ne. HTML se zpracuje v neaktivní šabloně, takže skripty a obslužné rutiny událostí se nikdy nespustí.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generátor tabulek v Markdownu',
        'title' => 'Generátor tabulek v Markdownu z Excelu nebo CSV',
        'description' => 'Vložte buňky z Excelu, Google Sheets nebo CSV a získejte úhledně zarovnanou tabulku v Markdownu.',
        'faq' => [
            [
                'question' => 'Kde tabulka funguje?',
                'answer' => 'Na GitHubu, GitLabu, Notionu, Obsidianu a všude, kde jsou podporovány tabulky v GitHub-flavored Markdownu.',
            ],
            [
                'question' => 'Co znak | v mých buňkách?',
                'answer' => 'Je escapován jako \\|, takže nerozbije tabulku.',
            ],
        ],
        'labels' => [
            'empty' => 'Nebyly nalezeny žádné řádky',
            'column' => 'Sloupec :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generátor tabulek v LaTeXu',
        'title' => 'Generátor tabulek v LaTeXu z Excelu nebo CSV',
        'description' => 'Vložte buňky z tabulkového procesoru nebo CSV a získejte LaTeXové prostředí tabular se speciálními znaky escapovanými.',
        'faq' => [
            [
                'question' => 'Jsou speciální znaky ošetřeny?',
                'answer' => 'Ano. Znaky jako &, %, $, # a _ jsou escapovány, aby tabulka šla zkompilovat.',
            ],
            [
                'question' => 'Mohu odstranit okraje?',
                'answer' => 'Ano. Vypněte možnost Okraje a získáte čistou tabulku s jednou čárou pod záhlavím.',
            ],
        ],
        'labels' => [
            'empty' => 'Nebyly nalezeny žádné řádky',
            'caption' => 'Popisek tabulky',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Převodník palců na pixely',
        'title' => 'Převodník palců na pixely (a pixelů na palce)',
        'description' => 'Převádějte palce na pixely a zpět při libovolném DPI, pro obrazovky, tisk a velikosti obrázků.',
        'faq' => [
            [
                'question' => 'Jaké DPI mám použít?',
                'answer' => '96 pro CSS a většinu obrazovek, 72 pro starší Macy a některé grafické nástroje a 300 pro tisk.',
            ],
            [
                'question' => 'Mohu převést více hodnot?',
                'answer' => 'Ano. Zadejte jednu hodnotu na řádek.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI musí být větší než 0',
            'invalid' => 'Není číslo: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Převodník římských číslic',
        'title' => 'Převodník římských číslic a převodník data pro tetování',
        'description' => 'Převádějte čísla na římské číslice a zpět a převádějte data na římské číslice pro tetování a rytiny.',
        'faq' => [
            [
                'question' => 'Jak zapsat datum římskými číslicemi?',
                'answer' => 'Zadejte ho s tečkami, lomítky nebo pomlčkami, například 12.25.2020. Každá část se převede a oddělovače se zachovají: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Jaké je největší číslo?',
                'answer' => '3999 (MMMCMXCIX), největší číslo ve standardních římských číslicích.',
            ],
        ],
        'labels' => [
            'range' => ':value je mimo rozsah. Římské číslice sahají od 1 do 3999.',
            'invalid' => 'Není číslo ani římská číslice: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Kalkulačka rychlosti přehrávání',
        'title' => 'Kalkulátor rychlosti přehrávání pro videa a podcasty',
        'description' => 'Zjistěte, jak dlouho trvá video, kurz nebo podcast při 1,25×, 1,5×, 2× nebo jiné rychlosti.',
        'faq' => [
            [
                'question' => 'Jaké formáty času mohu zadat?',
                'answer' => '1:23:45, 23:45, počet sekund nebo 1h 20m 30s.',
            ],
            [
                'question' => 'Mohu sečíst seznam skladeb?',
                'answer' => 'Zadejte jednu délku na řádek a uvidíte každou při nové rychlosti.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není délka: :value',
            'saves' => 'ušetří :time',
            'adds' => 'přidá :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON víceřádkový řetězec',
        'title' => 'Převodník víceřádkových řetězců pro JSON – escapování textu pro JSON',
        'description' => 'Převeďte víceřádkový text na řetězec JSON s \\n a escapovanými uvozovkami, nebo převeďte řetězec JSON zpět na text.',
        'faq' => [
            [
                'question' => 'Proč řetězce v JSONu nemohou být na více řádcích?',
                'answer' => 'JSON nepovoluje surové zalomení řádků v řetězcích. Musí být zapsána jako \\n a uvozovky jako \\".',
            ],
            [
                'question' => 'Mohu převést zpět?',
                'answer' => 'Ano. Zvolte Dekódovat nebo stiskněte Prohodit a převedete řetězec JSON zpět na běžný text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Toto není platný řetězec JSON',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Víceřádkový na jednořádkový',
        'title' => 'Převodník z více řádků na jeden – spojení řádků online',
        'description' => 'Spojte více řádků do jednoho s mezerou, čárkou nebo libovolným oddělovačem.',
        'faq' => [
            [
                'question' => 'Mohu vytvořit seznam oddělený čárkami?',
                'answer' => 'Ano. Jako oddělovač zvolte Čárka nebo Čárka + mezera.',
            ],
            [
                'question' => 'Co dělá Oříznout řádky?',
                'answer' => 'Odstraní mezery na začátku a na konci každého řádku a vynechá prázdné řádky.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generátor malého textu',
        'title' => 'Generátor malého textu - ᴛɪɴʏ text, horní a dolní index',
        'description' => 'Vytvořte malý text pomocí malých kapitálek a horních a dolních indexů, který můžete vložit kamkoli.',
        'faq' => [
            [
                'question' => 'Proč některá písmena zůstávají normální?',
                'answer' => 'Unicode nemá malou verzi každého písmene, zejména u dolního indexu. Tato písmena zůstávají beze změny.',
            ],
            [
                'question' => 'Kde to mohu použít?',
                'answer' => 'V popisech na sociálních sítích, uživatelských jménech, chatech a dokumentech. Jde o prostý text Unicode, nikoli o písmo.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Malé kapitálky',
            'superscript' => 'Horní index',
            'subscript' => 'Dolní index',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generátor svislého textu',
        'title' => 'Generátor svislého textu – psaní textu shora dolů',
        'description' => 'Pište text svisle, shora dolů. Každý řádek se stane sloupcem zleva doprava nebo zprava doleva.',
        'faq' => [
            [
                'question' => 'Jak vytvořím více sloupců?',
                'answer' => 'Každý sloupec napište na samostatný řádek vstupu.',
            ],
            [
                'question' => 'Funguje to s japonštinou a čínštinou?',
                'answer' => 'Ano. Pro tradiční svislé rozložení zvolte Zprava doleva.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generátor glitch textu',
        'title' => 'Generátor glitch textu - děsivý Zalgo text',
        'description' => 'Proměňte text v děsivý glitch (Zalgo) text pomocí nahromaděných Unicode znaků. Zkopírujte a vložte kamkoli.',
        'faq' => [
            [
                'question' => 'Jak glitch text funguje?',
                'answer' => 'Unicode kombinující znaky se přidávají nad, skrz a pod každé písmeno. Hromadí se a přelévají se do okolních řádků.',
            ],
            [
                'question' => 'Zobrazí se to všude?',
                'answer' => 'Většina aplikací to zobrazí, ale některé weby kombinující znaky omezují nebo odstraňují. Pro nejlepší výsledky použijte nízkou intenzitu.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Čitelnost textu',
        'title' => 'Kalkulačka Flesch-Kincaidova stupně a čitelnosti textu',
        'description' => 'Zjistěte skóre snadnosti čtení podle Fleschové a stupeň Flesch-Kincaidova indexu anglického textu.',
        'faq' => [
            [
                'question' => 'Jaké je dobré skóre?',
                'answer' => 'Pro běžné čtenáře se snažte o skóre snadnosti čtení 60 nebo více, případně o stupeň 8 nebo nižší.',
            ],
            [
                'question' => 'Funguje to i v jiných jazycích?',
                'answer' => 'Vzorce byly vytvořeny pro angličtinu. Výsledky pro jiné jazyky nejsou spolehlivé.',
            ],
        ],
        'labels' => [
            'no_words' => 'Zadejte anglický text',
            'reading_ease' => 'Flescheho skóre snadnosti čtení',
            'grade_level' => 'Flesch-Kincaidův stupeň',
            'sentences' => 'Věty',
            'words' => 'Slova',
            'syllables' => 'Slabiky',
            'words_per_sentence' => 'Slova na větu',
            'syllables_per_word' => 'Slabiky na slovo',
            'very_easy' => 'Velmi snadné',
            'easy' => 'Snadné',
            'fairly_easy' => 'Poměrně snadné',
            'standard' => 'Jednoduchá angličtina',
            'fairly_difficult' => 'Poměrně obtížné',
            'difficult' => 'Obtížné',
            'very_difficult' => 'Velmi obtížné',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generátor náhodných barev',
        'title' => 'Generátor náhodných barev - HEX, RGB a HSL',
        'description' => 'Generujte náhodné barvy ve formátu HEX, RGB nebo HSL, z libovolné barvy nebo jen v pastelových, živých či tmavých tónech.',
        'faq' => [
            [
                'question' => 'Jak se barvy vybírají?',
                'answer' => 'Odstín, sytost a světlost se náhodně vybírají v rozsahu tónu, který zvolíte.',
            ],
            [
                'question' => 'Mohu zkopírovat jednu barvu?',
                'answer' => 'Ano. Kliknutím na vzorek zkopírujete jeho hodnotu.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generátor paměťových hesel',
        'title' => 'Generátor paměťových hesel - náhodné hesla z frází',
        'description' => 'Vytvořte silná hesla z náhodných slov, která se snadno pamatují a snadno přepisují.',
        'faq' => [
            [
                'question' => 'Jsou tato hesla bezpečná?',
                'answer' => 'Ano, pokud jsou dostatečně dlouhá. Každé slovo přidá přibližně 8,8 bitu náhodnosti; 5 slov s číslem dá přibližně 51 bitů. U důležitých účtů používejte 6 nebo více slov.',
            ],
            [
                'question' => 'Odesílají se hesla někam?',
                'answer' => 'Ne. Vytvářejí se přímo ve vašem prohlížeči pomocí jeho bezpečného generátoru náhodných čísel.',
            ],
        ],
        'labels' => [
            'strength' => 'Každé heslo má přibližně :bits bitů náhodnosti.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generátor uživatelských jmen',
        'title' => 'Generátor náhodných uživatelských jmen pro hry a Twitch',
        'description' => 'Vygenerujte jedinečná uživatelská jména pro hry, Twitch, sociální sítě nebo testovací účty.',
        'faq' => [
            [
                'question' => 'Jak se jména vytvářejí?',
                'answer' => 'Náhodné přídavné jméno a podstatné jméno se spojí, volitelně s číslem, aby bylo jméno ještě jedinečnější.',
            ],
            [
                'question' => 'Jsou tato jména volná?',
                'answer' => 'Jsou náhodná, takže si to ověřte na webu, který chcete použít.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generátor ano nebo ne',
        'title' => 'Generátor ano nebo ne - náhodný rozhodovač',
        'description' => 'Nemůžete se rozhodnout? Získejte náhodnou odpověď ano nebo ne, s možností „možná“.',
        'faq' => [
            [
                'question' => 'Je odpověď opravdu náhodná?',
                'answer' => 'Ano. Každá odpověď má stejnou šanci a vybírá se pomocí bezpečného generátoru náhodných čísel ve vašem prohlížeči.',
            ],
            [
                'question' => 'Může odpovědět i možná?',
                'answer' => 'Ano. Zapněte možnost Zahrnout „Možná“.',
            ],
        ],
        'labels' => [
            'yes' => 'Ano',
            'no' => 'Ne',
            'maybe' => 'Možná',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generátor pravda nebo výzva',
        'title' => 'Generátor pravda nebo výzva - náhodné otázky a výzvy',
        'description' => 'Získejte náhodné otázky pravda a výzvy na večírky a herní večery. Vhodné pro celou rodinu.',
        'faq' => [
            [
                'question' => 'Jsou otázky vhodné pro celou rodinu?',
                'answer' => 'Ano. Všechny otázky a výzvy se hodí pro přátele i rodinu.',
            ],
            [
                'question' => 'V jakém jazyce jsou zadání?',
                'answer' => 'Otázky a výzvy jsou v angličtině.',
            ],
        ],
        'labels' => [
            'truth' => 'Pravda',
            'dare' => 'Výzva',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Náhodný jazykolam',
        'title' => 'Generátor náhodných jazykolamů',
        'description' => 'Získejte náhodný klasický anglický jazykolam k procvičení výslovnosti nebo k výzvě pro přátele.',
        'faq' => [
            [
                'question' => 'Jak je mám používat?',
                'answer' => 'Řekněte každý třikrát, pokaždé rychleji. Jsou skvělé na procvičování řeči a na rozcvičení před projevy.',
            ],
            [
                'question' => 'V jakém jazyce jsou?',
                'answer' => 'Jsou to klasické anglické jazykolamy.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Generátor náhodných přísloví',
        'title' => 'Generátor náhodných přísloví – anglická přísloví',
        'description' => 'Získejte náhodné tradiční anglické přísloví pro inspiraci, poučení nebo náměty na psaní.',
        'faq' => [
            [
                'question' => 'Odkud přísloví pocházejí?',
                'answer' => 'Jsou to dobře známá tradiční anglická přísloví.',
            ],
            [
                'question' => 'Můžu dostat další?',
                'answer' => 'Ano. Klikněte na Generovat a získáte nové přísloví.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Generátor náhodných kvízových otázek',
        'title' => 'Náhodné otázky z kvízů s odpověďmi',
        'description' => 'Získejte náhodné otázky z všeobecných znalostí s odpověďmi pro kvízy a herní večery.',
        'faq' => [
            [
                'question' => 'Jaká témata jsou zahrnuta?',
                'answer' => 'Věda, zeměpis, příroda, lidské tělo, čísla a další.',
            ],
            [
                'question' => 'V jakém jazyce jsou otázky?',
                'answer' => 'Otázky jsou v angličtině.',
            ],
        ],
        'labels' => [
            'question' => 'Otázka',
            'answer' => 'Odpověď',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Generátor náhodných slov',
        'title' => 'Generátor náhodných slov – podstatná jména, francouzská a španělská slova',
        'description' => 'Získejte náhodná anglická podstatná jména, přídavná jména nebo slovesa, případně francouzská a španělská slova s jejich významem.',
        'faq' => [
            [
                'question' => 'K čemu se dají náhodná slova použít?',
                'answer' => 'Náměty na kresbu, nápady na psaní, slovní hry, jména a procvičování jazyka.',
            ],
            [
                'question' => 'Mají francouzská a španělská slova překlad?',
                'answer' => 'Ano. U každého slova je v závorce uveden jeho anglický význam.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Generátor náhodných japonských jmen',
        'title' => 'Generátor náhodných japonských jmen s kandžim',
        'description' => 'Získejte náhodná japonská jména v kandži s jejich čtením v romadži, složená z běžných příjmení a jmen.',
        'faq' => [
            [
                'question' => 'Jsou to skutečná japonská jména?',
                'answer' => 'Ano. Kombinují běžná japonská příjmení a oblíbená křestní jména.',
            ],
            [
                'question' => 'Proč je příjmení na prvním místě?',
                'answer' => 'Japonsky je příjmení na prvním místě. Romadži v závorce používá pořadí křestní jméno první, které je běžné v angličtině.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generátor fantasy jmen',
        'title' => 'Generátor fantasy jmen – trpaslík, kouzelník, upír a jména pro D&D',
        'description' => 'Vytvářejte jména pro fantasy postavy: elfy, trpaslíky, kouzelníky, upíry, drakorozené, tiefling, bohy a další.',
        'faq' => [
            [
                'question' => 'Jsou jména jedinečná?',
                'answer' => 'Skládají se ze slabik a titulů, takže dostanete mnoho nových kombinací.',
            ],
            [
                'question' => 'Můžu je použít ve hře nebo knize?',
                'answer' => 'Ano. Jména jsou vygenerována, takže je můžete používat, jak chcete.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generátor názvů míst',
        'title' => 'Generátor názvů fantasy měst, království a škol',
        'description' => 'Generujte názvy měst, království, význačných míst, magických škol i běžných škol a také nápady na prostředí příběhu.',
        'faq' => [
            [
                'question' => 'Co je prostředí příběhu?',
                'answer' => 'Jednořádkový nápad na to, kde se příběh odehrává, například plovoucí město, kde sto let nepršelo.',
            ],
            [
                'question' => 'Můžu názvy použít ve své hře nebo knize?',
                'answer' => 'Ano. Jsou vygenerované, takže je můžete používat jak chcete.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generátor názvů knih',
        'title' => 'Generátor názvů knih – fantasy, detektivky, romance a sci-fi',
        'description' => 'Získejte nápady na názvy knih pro fantasy, detektivní, romantické, sci-fi a thrillerové příběhy.',
        'faq' => [
            [
                'question' => 'Jsou to názvy skutečných knih?',
                'answer' => 'Ne. Vznikly podle šablon, i když se krátký název může náhodou shodovat s existující knihou.',
            ],
            [
                'question' => 'Můžu si vybrat žánr?',
                'answer' => 'Ano, nebo zvolte Libovolný a dostanete směs.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generátor halloweenských kostýmů',
        'title' => 'Náhodný generátor nápadů na halloweenské kostýmy',
        'description' => 'Získejte náhodné nápady na halloweenské kostýmy pro jednu osobu nebo celou skupinu.',
        'faq' => [
            [
                'question' => 'Jaké nápady nabízí?',
                'answer' => 'Nečekaný prvek plus klasická postava, například diskotékový upír nebo ospalá mumie.',
            ],
            [
                'question' => 'Má skupinové kostýmy?',
                'answer' => 'Ano. Zapněte Skupinový kostým a dostanete nápady pro přátele i rodiny.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generátor náhodných sportů',
        'title' => 'Generátor náhodného sportu',
        'description' => 'Vyberte náhodné sporty pro hry, hodiny tělocviku, náměty na kresbu nebo když chcete zkusit něco nového.',
        'faq' => [
            [
                'question' => 'Kolik je sportů?',
                'answer' => 'Více než 60, od lukostřelby po jógu.',
            ],
            [
                'question' => 'Může vybírat bez opakování?',
                'answer' => 'Ano. Každý seznam se žádný sport neopakuje.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Převodník délek',
        'title' => 'Převodník délek: metry, stopy, palce, míle a další',
        'description' => 'Převádějte mezi metrickými a imperiálními délkami: milimetry, centimetry, metry, kilometry, palce, stopy, yardy, míle a námořní míle.',
        'faq' => [
            [
                'question' => 'Kolik centimetrů je v palci?',
                'answer' => 'Přesně 2,54. Palec je od roku 1959 definován jako 25,4 mm.',
            ],
            [
                'question' => 'Můžu v jednom seznamu kombinovat jednotky?',
                'answer' => 'Ano. Za číslo přidejte jednotku, například 6 ft nebo 12 in, a daný řádek se převede z této jednotky.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není to číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které se má převádět',
        ],
    ],

    'weight-converter' => [
        'name' => 'Převodník hmotnosti',
        'title' => 'Převodník hmotnosti: kilogramy, libry, unce, stone a další',
        'description' => 'Převádějte hmotnost a hmotnost mezi gramy, kilogramy, tunami, unciemi, librami, stone, americkými a britskými tunami a karáty.',
        'faq' => [
            [
                'question' => 'Kolik liber je v kilogramu?',
                'answer' => 'Přibližně 2,2046. Jedna libra je přesně 0,45359237 kg.',
            ],
            [
                'question' => 'Jaký je rozdíl mezi americkou a britskou tunou?',
                'answer' => 'Americká (krátká) tuna má 2 000 lb, tj. přibližně 907 kg. Britská (dlouhá) tuna má 2 240 lb, tj. přibližně 1 016 kg. Metrická tuna má 1 000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'volume-converter' => [
        'name' => 'Převodník objemu',
        'title' => 'Převodník objemu: litry, galony, šálky, unce a další',
        'description' => 'Převádějte objemy kapalin i kuchyňských surovin mezi mililitry, litry, krychlovými metry, lžičkami, polévkovými lžícemi, šálky, pinty, kvarty a americkými nebo britskými galony.',
        'faq' => [
            [
                'question' => 'Jsou americké a britské galony stejné?',
                'answer' => 'Ne. Americký galon má přibližně 3,785 l a britský (imperiální) galon přibližně 4,546 l. Liší se i pinty a tekuté unce, proto vyberte správnou jednotku.',
            ],
            [
                'question' => 'Který šálek se používá?',
                'answer' => 'Americký standardní šálek, tedy 1/16 amerického galonu, přibližně 236,6 ml.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'area-converter' => [
        'name' => 'Převodník plochy',
        'title' => 'Převodník plochy: čtvereční metry, čtvereční stopy, akry, hektary a další',
        'description' => 'Převádějte plochu mezi čtverečními milimetry, centimetry, metry a kilometry, hektary, čtverečními palci, stopami, yardy a míli a akry.',
        'faq' => [
            [
                'question' => 'Kolik čtverečních stop je v jednom čtverečním metru?',
                'answer' => 'Přibližně 10,764.',
            ],
            [
                'question' => 'Jak velký je akr?',
                'answer' => '43 560 čtverečních stop, tj. přibližně 4 047 m² nebo 0,405 hektaru.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'time-converter' => [
        'name' => 'Převodník času',
        'title' => 'Převodník jednotek času: sekundy, minuty, hodiny, dny, roky a další',
        'description' => 'Převádějte délky časových úseků mezi nanosekundami, milisekundami, sekundami, minutami, hodinami, dny, týdny, měsíci, roky, dekádami a stoletími.',
        'faq' => [
            [
                'question' => 'Jak dlouhý je zde měsíc nebo rok?',
                'answer' => 'Průměrný gregoriánský rok má 365,2425 dne a měsíc je jedna dvanáctina tohoto roku, tedy přibližně 30,44 dne. Pro přesné kalendářní úseky používejte dny.',
            ],
            [
                'question' => 'Mohu převést časové razítko na datum?',
                'answer' => 'K tomu použijte Převodník Unix časového razítka. Tento nástroj převádí délky časových úseků.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Převodník teploty',
        'title' => 'Převodník teploty: Celsius, Fahrenheit, Kelvin a Rankine',
        'description' => 'Převádějte teploty mezi stupni Celsia, Fahrenheita, Kelvinem a Rankinem.',
        'faq' => [
            [
                'question' => 'Jaký je vzorec pro převod z Celsia na Fahrenheita?',
                'answer' => '°F = °C × 9/5 + 32. Například 20 °C je 68 °F.',
            ],
            [
                'question' => 'Dají se převádět záporné teploty?',
                'answer' => 'Ano. Zadejte znaménko mínus, například -40. Při -40 se stupnice Celsia a Fahrenheita protínají.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'speed-converter' => [
        'name' => 'Převodník rychlosti',
        'title' => 'Převodník rychlosti: km/h, mph, m/s, uzly a Mach',
        'description' => 'Převádějte rychlost mezi metry za sekundu, kilometry za hodinu, míli za hodinu, uzly, stopami za sekundu a Machem.',
        'faq' => [
            [
                'question' => 'Jak převést km/h na mph?',
                'answer' => 'Vydělte číslem 1,609344. Například 100 km/h je přibližně 62,14 mph.',
            ],
            [
                'question' => 'Jaká je zde rychlost Mach 1?',
                'answer' => '343 m/s, tedy rychlost zvuku v suchém vzduchu při 20 °C. Skutečná hodnota se mění s teplotou a nadmořskou výškou.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Převodník datových velikostí',
        'title' => 'Převodník datových velikostí: bajty, KB, MB, GB, TB a GiB',
        'description' => 'Převádějte velikosti souborů a disků mezi bity, bajty, kilobajty, megabajty, gigabajty a terabajty a jejich binárními verzemi KiB, MiB, GiB a TiB.',
        'faq' => [
            [
                'question' => 'Proč můj disk o velikosti 1 TB ukazuje přibližně 931 GB?',
                'answer' => 'Výrobci disků používají desítkové jednotky (1 TB = 10¹² bajtů), zatímco mnoho systémů zobrazuje binární jednotky (1 TiB = 2⁴⁰ bajtů). 1 TB je přibližně 0,909 TiB, což se zobrazí jako „931 GB“.',
            ],
            [
                'question' => 'Jaký je rozdíl mezi b a B?',
                'answer' => 'Malé b znamená bit a velké B znamená bajt, což je 8 bitů. Rychlosti sítí se obvykle udávají v bitech.',
            ],
        ],
        'labels' => [
            'invalid' => 'Není číslo: :value',
            'invalid_unit' => 'Neznámá jednotka: :value',
            'unknown_unit' => 'Vyberte jednotku, ze které a do které chcete převádět',
        ],
    ],

    'currency-converter' => [
        'name' => 'Převodník měn',
        'title' => 'Převodník měn: USD, EUR, GBP, JPY, VND a 60 měn',
        'description' => 'Převádějte peníze mezi 60 světovými měnami včetně amerického dolaru, eura, libry, jenu a vietnamského dongu podle denně aktualizovaných kurzů.',
        'faq' => [
            [
                'question' => 'Jak často se kurzy aktualizují?',
                'answer' => 'Jednou denně. Jde o střední tržní kurzy mezi nákupní a prodejní cenou, takže vaše banka nebo karta může použít mírně odlišný kurz.',
            ],
            [
                'question' => 'Mohu převod sdílet?',
                'answer' => 'Ano. Adresa stránky obsahuje částku i měny, takže si ji můžete uložit do záložek nebo poslat odkaz.',
            ],
        ],
        'labels' => [
            'amount' => 'Částka',
            'rate_updated' => 'Střední tržní kurz · aktualizováno :date',
            'common_amounts' => 'Běžné částky',
            'other_currencies' => 'V jiných měnách',
            'invalid' => 'Není částka: :value',
            'rates_unavailable' => 'Kurzy se nepodařilo načíst. Zkontrolujte připojení a zkuste to znovu.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Kalkulačka poplatků Etsy',
        'title' => 'Kalkulačka poplatků Etsy - poplatky, zisk a bod zzvratu',
        'description' => 'Spočítejte poplatky Etsy za založení nabídky, transakci, zpracování platby a Offsite Ads a zjistěte svůj zisk a marži z každého prodeje.',
        'faq' => [
            [
                'question' => 'Jaké poplatky si Etsy účtuje za prodej?',
                'answer' => 'Poplatek za založení nabídky 0,20 USD, transakční poplatek 6,5 % z ceny zboží plus poštovného a poplatek za zpracování platby, který v USA činí 3 % + 0,25 USD. Offsite Ads přidávají 12 % nebo 15 %, pokud prodej přivede reklama.',
            ],
            [
                'question' => 'Co mám zadat jako své náklady?',
                'answer' => 'Vše, co vás zboží stojí: materiál, obal a poštovné, které platíte vy. Pokud se vás poštovné nebo náklady netýkají, nechte 0.',
            ],
            [
                'question' => 'Co je bod zvratu (cena bez ztráty)?',
                'answer' => 'Nejnižší cena zboží, při které prodej pokryje všechny poplatky Etsy i vaše náklady, takže je váš zisk nulový.',
            ],
            [
                'question' => 'Jsou poplatky vždy přesné?',
                'answer' => 'Vycházejí ze zveřejněných standardních sazeb Etsy. Některé země přidávají regulatorní provozní poplatek nebo poplatek za převod měn a daň z prodeje není zahrnuta, proto konečnou částku ověřte ve svém platebním účtu Etsy.',
            ],
        ],
        'fields' => [
            'price' => 'Cena zboží',
            'shipping' => 'Účtované poštovné',
            'costs' => 'Vaše náklady',
        ],
        'labels' => [
            'order_total' => 'Celkem za objednávku',
            'total_fees' => 'Poplatky celkem',
            'of_order' => ':percent objednávky',
            'costs' => 'Vaše náklady',
            'profit' => 'Zisk',
            'margin' => 'Marže',
            'break_even' => 'Bod zvratu',
            'break_even_hint' => 'Nejnižší cena bez ztráty',
            'listing_fee' => 'Poplatek za nabídku',
            'transaction_fee' => 'Transakční poplatek',
            'processing_fee' => 'Zpracování platby',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Kalkulačka poplatků Shopify',
        'title' => 'Kalkulačka poplatků Shopify - transakční poplatky a zisk z objednávky',
        'description' => 'Spočítejte poplatky za platby kartou přes Shopify Payments a transakční poplatky třetích stran v plánech Basic, Grow a Advanced a zjistěte svůj zisk z objednávky.',
        'faq' => [
            [
                'question' => 'Kolik si Shopify bere z prodeje?',
                'answer' => 'U Shopify Payments v USA stojí online platby kartou 2,9 % + 0,30 USD v plánu Basic, 2,7 % + 0,30 USD v plánu Grow a 2,5 % + 0,30 USD v plánu Advanced.',
            ],
            [
                'question' => 'Co je transakční poplatek třetí strany?',
                'answer' => 'Pokud používáte jiného poskytovatele plateb, například PayPal, Shopify si účtuje 2 % u plánu Basic, 1 % u plánu Grow a 0,6 % u plánu Advanced, a to navíc k poplatku samotného poskytovatele.',
            ],
            [
                'question' => 'Je v ceně zahrnut měsíční poplatek za plán?',
                'answer' => 'Ne. Kalkulačka ukazuje poplatky u každé objednávky. Vydělte měsíční cenu plánu počtem objednávek a zjistíte, kolik vás stojí na jednu objednávku.',
            ],
        ],
        'fields' => [
            'price' => 'Cena zboží',
            'shipping' => 'Účtované poštovné',
            'costs' => 'Vaše náklady',
        ],
        'labels' => [
            'order_total' => 'Celkem za objednávku',
            'total_fees' => 'Poplatky celkem',
            'of_order' => ':percent objednávky',
            'costs' => 'Vaše náklady',
            'profit' => 'Zisk',
            'margin' => 'Marže',
            'break_even' => 'Bod zvratu (cena)',
            'break_even_hint' => 'Nejnižší cena bez ztráty',
            'card_fee' => 'Poplatek za kartu',
            'third_party_fee' => 'Poplatek třetí strany',
            'paypal_fee' => 'Poplatek PayPal',
            'gateway_note' => 'Poplatky vašeho poskytovatele plateb nejsou zahrnuty.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Kalkulačka poplatků eBay',
        'title' => 'Kalkulačka poplatků eBay – poplatky z konečné hodnoty a zisk',
        'description' => 'Spočítejte poplatky eBay z konečné hodnoty, poplatek za objednávku a náklady na Promoted Listings a zjistěte svůj zisk a bod zvratu.',
        'faq' => [
            [
                'question' => 'Jak vysoký je poplatek eBay z konečné hodnoty?',
                'answer' => 'Ve většině kategorií v USA činí 13,6 % z celkové částky, kterou kupující zaplatí, až do 7 500 USD a nad tuto částku 2,35 %. Některé kategorie mají jiné sazby, proto můžete sazbu změnit.',
            ],
            [
                'question' => 'Co je poplatek za objednávku?',
                'answer' => '0,30 USD u objednávek do 10 USD a 0,40 USD u větších objednávek.',
            ],
            [
                'question' => 'Jak se počítají Promoted Listings?',
                'answer' => 'Zadejte svou sazbu za reklamu. Kalkulačka ji účtuje z celkové částky objednávky, tak se propagovaný prodej fakturuje.',
            ],
            [
                'question' => 'Je zahrnuta daň z prodeje?',
                'answer' => 'Ne. eBay účtuje poplatek z konečné hodnoty i z daně z prodeje, kterou vybírá, takže váš skutečný poplatek může být mírně vyšší.',
            ],
        ],
        'fields' => [
            'price' => 'Cena zboží',
            'shipping' => 'Účtovaná doprava',
            'costs' => 'Vaše náklady',
        ],
        'labels' => [
            'order_total' => 'Celkem za objednávku',
            'total_fees' => 'Poplatky celkem',
            'of_order' => ':percent objednávky',
            'costs' => 'Vaše náklady',
            'profit' => 'Zisk',
            'margin' => 'Marže',
            'break_even' => 'Bod zvratu (cena)',
            'break_even_hint' => 'Nejnižší cena bez ztráty',
            'final_value_fee' => 'Poplatek z konečné hodnoty',
            'per_order_fee' => 'Poplatek za objednávku',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Kalkulačka poplatků PayPal',
        'title' => 'Kalkulačka poplatků PayPal – poplatky a kolik si říct',
        'description' => 'Zjistěte, kolik PayPal z platby strhne, nebo kolik požadovat, abyste po odečtení poplatků dostali přesnou částku.',
        'faq' => [
            [
                'question' => 'Kolik si PayPal účtuje?',
                'answer' => 'V USA stojí platby přes PayPal Checkout 3,49 % + 0,49 USD, platby kartou 2,99 % + 0,49 USD a platby za zboží a služby 2,99 %. U mezinárodních plateb se připočítává 1,5 %.',
            ],
            [
                'question' => 'Jak obdržím přesnou částku?',
                'answer' => 'Vyberte „Částka k vyžádání“ a zadejte, kolik chcete obdržet. Kalkulačka zjistí, jakou částku máte požadovat, abyste po odečtení poplatků dostali přesně tolik.',
            ],
            [
                'question' => 'Jaký typ platby mám zvolit?',
                'answer' => 'PayPal Checkout pro platby přes tlačítko PayPal na vašem webu, platba kartou pro karty placené přes PayPal a zboží a služby pro platby odeslané z účtu PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Částka platby',
            'target' => 'Částka, kterou chcete obdržet',
        ],
        'labels' => [
            'payment' => 'Platba',
            'fee' => 'Poplatek PayPal',
            'you_receive' => 'Obdržíte',
            'request' => 'Částka k vyžádání',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kalkulačka ziskové marže',
        'title' => 'Kalkulačka ziskové marže - marže, přirážka a prodejní cena',
        'description' => 'Vypočítejte zisk, marži a přirážku z nákladů a ceny, nebo zjistěte prodejní cenu pro cílovou marži či přirážku.',
        'faq' => [
            [
                'question' => 'Jaký je rozdíl mezi marží a přirážkou?',
                'answer' => 'Marže je zisk jako podíl z prodejní ceny. Přirážka je zisk jako podíl z nákladů. Zboží s nákladem 40 $ prodané za 100 $ má marži 60 % a přirážku 150 %.',
            ],
            [
                'question' => 'Jak zjistím cenu pro cílovou marži?',
                'answer' => 'Vyberte „Cena z marže“ a zadejte náklady a požadovanou marži. Cena je náklady ÷ (1 − marže).',
            ],
            [
                'question' => 'Proč nemůže být marže 100 %?',
                'answer' => 'Marže 100 % znamená, že zboží nestojí nic, takže jí z reálných nákladů nelze žádnou cenou dosáhnout.',
            ],
        ],
        'fields' => [
            'cost' => 'Náklady',
            'price' => 'Prodejní cena',
            'margin' => 'Cílová marže',
            'markup' => 'Cílová přirážka',
        ],
        'labels' => [
            'margin_too_high' => 'Marže musí být nižší než 100 %',
            'cost' => 'Náklady',
            'price' => 'Cena',
            'profit' => 'Zisk',
            'margin' => 'Marže',
            'markup' => 'Přirážka',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kalkulačka půjčky',
        'title' => 'Kalkulačka půjčky – měsíční splátka, úrok a doba splácení',
        'description' => 'Vypočítejte měsíční splátku, celkový úrok a celkové náklady půjčky a zjistěte, jak ji mimořádné splátky zkrátí.',
        'faq' => [
            [
                'question' => 'Jak se počítá měsíční splátka?',
                'answer' => 'Používá standardní anuitní vzorec: splátka = P × r ÷ (1 − (1 + r)^−n), kde P je výše půjčky, r měsíční úroková sazba (roční sazba ÷ 12) a n počet měsíců.',
            ],
            [
                'question' => 'Co udělá mimořádná měsíční splátka?',
                'answer' => 'Každá mimořádná částka jde přímo na splacení jistiny, takže se každý měsíc naúročí méně. Půjčka skončí dříve a celkově vyjde levněji.',
            ],
            [
                'question' => 'Zahrnuje poplatky, pojištění nebo daně?',
                'answer' => 'Ne. Počítá jistinu a úrok při pevné sazbě. Poplatky za půjčku, pojištění nebo daň z nemovitosti přičtěte zvlášť.',
            ],
            [
                'question' => 'Co když je úroková sazba 0 %?',
                'answer' => 'Výše půjčky se jednoduše vydělí počtem měsíců a neúčtuje se žádný úrok.',
            ],
        ],
        'fields' => [
            'amount' => 'Výše půjčky',
            'rate' => 'Roční úroková sazba',
            'term_years' => 'Doba splácení (roky)',
            'term_months' => 'Doba splácení (měsíce)',
            'extra' => 'Mimořádná měsíční splátka',
        ],
        'labels' => [
            'term_required' => 'Zadejte dobu splácení alespoň 1 měsíc',
            'term_too_long' => 'Doba splácení může být nejvýše 100 let',
            'monthly_payment' => 'Měsíční splátka',
            'includes_extra' => 'Včetně mimořádné splátky :amount',
            'total_interest' => 'Celkový úrok',
            'of_total' => 'Podíl na celkové zaplacené částce: :percent',
            'interest_saved' => 'O :amount méně na úrocích',
            'total_paid' => 'Celkem zaplaceno',
            'payoff_time' => 'Doba splácení',
            'payments' => 'Počet měsíčních splátek: :count',
            'time_saved' => 'O :time dříve',
            'principal' => 'Výše půjčky',
            'interest' => 'Úrok',
            'note' => 'Předpokládá pevnou úrokovou sazbu, měsíční splátky a žádné poplatky.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Hypoteční kalkulačka',
        'title' => 'Hypoteční kalkulačka – měsíční splátka včetně daní a pojištění',
        'description' => 'Vypočítejte měsíční splátku hypotéky z ceny nemovitosti, vlastních zdrojů, sazby a doby splácení, včetně daně z nemovitosti, pojištění a poplatků společenství vlastníků.',
        'faq' => [
            [
                'question' => 'Co zahrnuje měsíční splátka?',
                'answer' => 'Jistinu a úrok z úvěru, plus jednu dvanáctinu roční daně z nemovitosti a pojištění domu, plus případné měsíční poplatky společenství vlastníků.',
            ],
            [
                'question' => 'Kolik vlastních prostředků potřebuji?',
                'answer' => 'Záleží na věřiteli a typu úvěru. Běžných je 20 %, protože se tím obvykle vyhnete soukromému hypotečnímu pojištění (PMI), ale mnoho úvěrů vyžaduje méně.',
            ],
            [
                'question' => 'Je zahrnuto PMI?',
                'answer' => 'Ne. Pokud je vaše akontace pod 20 %, může věřitel přidat PMI. Chcete-li ho zahrnout, přičtěte jeho roční cenu do pole pojištění domu.',
            ],
            [
                'question' => 'Funguje to i pro hypotéky s variabilní sazbou?',
                'answer' => 'Počítá s pevnou sazbou po celou dobu splácení. U hypotéky s pohyblivou sazbou zobrazí splátku pouze pro aktuální sazbu.',
            ],
        ],
        'fields' => [
            'price' => 'Cena nemovitosti',
            'down_payment' => 'Vlastní zdroje',
            'rate' => 'Roční úroková sazba',
            'term_years' => 'Doba splácení (roky)',
            'property_tax' => 'Daň z nemovitosti za rok',
            'insurance' => 'Pojištění nemovitosti za rok',
            'hoa' => 'Poplatky společenství vlastníků za měsíc',
        ],
        'labels' => [
            'down_payment_too_high' => 'Vlastní zdroje mohou být nejvýše 100 %',
            'term_required' => 'Zadejte dobu splácení alespoň 1 rok',
            'monthly_payment' => 'Měsíční splátka',
            'principal_interest' => 'Jistina a úrok',
            'of_payment' => 'Podíl na splátce: :percent',
            'loan_amount' => 'Výše úvěru',
            'down_payment_amount' => 'Vlastní zdroje: :amount',
            'total_interest' => 'Úroky celkem',
            'over_term' => 'Za :count měsíčních splátek',
            'property_tax' => 'Daň z nemovitosti',
            'insurance' => 'Pojištění nemovitosti',
            'hoa' => 'Poplatky společenství vlastníků',
            'taxes_fees' => 'Daně, pojištění a poplatky společenství',
            'note' => 'Počítá s pevnou úrokovou sazbou. Pojištění schopnosti splácet a náklady na uzavření úvěru nejsou zahrnuty.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kalkulačka složeného úročení',
        'title' => 'Kalkulačka složeného úročení – růst úspor a investic',
        'description' => 'Zjistěte, jak se počáteční částka a měsíční vklady zhodnotí složeným úročením s ročním, čtvrtletním, měsíčním nebo denním připisováním úroků.',
        'faq' => [
            [
                'question' => 'Co je složené úročení?',
                'answer' => 'Úrok, který se připíše k vašemu zůstatku a sám se pak úročí. S časem úroky z úroků rostou rychleji než samotné vklady.',
            ],
            [
                'question' => 'Co mění četnost připisování úroků?',
                'answer' => 'Jak často se úrok připisuje. Čím častěji, tím více vyděláte při stejné sazbě: 7 % připisovaných měsíčně odpovídá efektivní roční sazbě 7,23 %.',
            ],
            [
                'question' => 'Kdy se připisují vklady?',
                'answer' => 'Na konci každého měsíce. Každý vklad se pak úročí po zbývající měsíce.',
            ],
            [
                'question' => 'Zahrnuje daně nebo inflaci?',
                'answer' => 'Ne. Výsledkem je zůstatek před zdaněním, poplatky a inflací.',
            ],
        ],
        'fields' => [
            'principal' => 'Počáteční částka',
            'contribution' => 'Měsíční vklad',
            'rate' => 'Roční úroková sazba',
            'years' => 'Roky',
        ],
        'labels' => [
            'years_too_long' => 'Zadejte nejvýše 100 let',
            'final_balance' => 'Konečný zůstatek',
            'interest_earned' => 'Získané úroky',
            'of_balance' => ':percent konečného zůstatku',
            'total_contributions' => 'Celkové vklady',
            'effective_rate' => 'Efektivní roční sazba',
            'effective_rate_hint' => 'Sazba včetně složeného úročení',
            'principal' => 'Počáteční částka',
            'contributions' => 'Měsíční vklady',
            'interest' => 'Úrok',
            'note' => 'Vklady se připisují na konci každého měsíce. Daně, poplatky a inflace nejsou zahrnuty.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Kalkulačka spořicího cíle',
        'title' => 'Kalkulačka spořicího cíle - kolik spořit každý měsíc',
        'description' => 'Zjistěte, kolik musíte každý měsíc spořit, abyste do určitého termínu dosáhli svého cíle, a to včetně toho, co už našetřeno máte, a úroku, který vám přinese.',
        'faq' => [
            [
                'question' => 'Jak se počítá měsíční vklad?',
                'answer' => 'Vaše současné úspory se až do termínu zhodnocují úrokem. Kalkulačka najde pravidelný měsíční vklad, který pokryje zbytek cíle, včetně úroku, který tyto vklady vynesou.',
            ],
            [
                'question' => 'Co když nemám žádný úrok?',
                'answer' => 'Zadejte 0 %. Měsíční vklad pak odpovídá chybějící částce vydělené počtem měsíců.',
            ],
            [
                'question' => 'Proč je měsíční vklad 0?',
                'answer' => 'Vaše současné úspory dosáhnou cíle samy díky úroku, který vynesou, takže žádné vklady nejsou potřeba.',
            ],
        ],
        'fields' => [
            'goal' => 'Spořicí cíl',
            'current' => 'Současné úspory',
            'rate' => 'Roční úroková sazba',
            'years' => 'Počet let k dosažení cíle',
        ],
        'labels' => [
            'years_required' => 'Zadejte alespoň 1 rok',
            'years_too_long' => 'Zadejte nejvýše 100 let',
            'monthly_deposit' => 'Měsíční vklad',
            'for_months' => 'Za :count měsíců',
            'total_deposits' => 'Celkové vklady',
            'interest_earned' => 'Získaný úrok',
            'final_balance' => 'Konečný zůstatek',
            'reached_without_deposits' => 'Vaše současné úspory dosáhnou cíle samy',
            'current' => 'Současné úspory',
            'deposits' => 'Měsíční vklady',
            'interest' => 'Úrok',
            'note' => 'Úrok se připisuje měsíčně a vklady se provádějí na konci každého měsíce.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Kalkulačka ROI',
        'title' => 'Kalkulačka ROI - návratnost investice a roční ROI',
        'description' => 'Spočítejte návratnost investice, zisk nebo ztrátu a roční ROI z investované částky, získané částky a doby držení.',
        'faq' => [
            [
                'question' => 'Jak se počítá ROI?',
                'answer' => 'ROI = (získaná částka − investovaná částka) ÷ investovaná částka. Investice 10 000, která vynese 15 000, má ROI 50 %.',
            ],
            [
                'question' => 'Co je roční ROI?',
                'answer' => 'Roční tempo růstu, které dá stejný výsledek, také nazývané CAGR: (získáno ÷ investováno)^(1 ÷ roky) − 1. Umožňuje porovnávat investice držené různě dlouho.',
            ],
            [
                'question' => 'Může být ROI záporná?',
                'answer' => 'Ano. Pokud získáte zpět méně, než jste vložili, je ROI záporná a ukazuje podíl, který jste ztratili.',
            ],
        ],
        'fields' => [
            'invested' => 'Investovaná částka',
            'returned' => 'Získaná částka',
            'years' => 'Doba držení (roky)',
        ],
        'labels' => [
            'invested_required' => 'Zadejte investovanou částku',
            'roi' => 'ROI',
            'gain' => 'Zisk',
            'annualized_roi' => 'Anualizované ROI',
            'annualized_hint' => 'Zadejte dobu držení v letech, aby se zobrazilo',
            'multiple' => 'Násobek investice',
            'returned' => 'Získaná částka',
            'invested' => 'Investovaná částka',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtuální klavír',
        'title' => 'Virtuální klavír - hrajte na klavír online pomocí klávesnice',
        'description' => 'Hrajte na klavír v prohlížeči myší, dotykem, klávesnicí počítače nebo MIDI klávesnicí a sledujte název každé tóny i akordu, který zahrajete.',
        'faq' => [
            [
                'question' => 'Které klávesy počítače hrají na klavír?',
                'answer' => 'A, S, D, F, G, H, J, K, L a ; hrají bílé klávesy a W, E, T, Y, U, O a P hrají černé klávesy. Klávesy Z a X posouvají o oktávu dolů a nahoru.',
            ],
            [
                'question' => 'Proč se některé akordy z klávesnice počítače nepřehrají?',
                'answer' => 'Mnoho klávesnic počítače nedokáže zaznamenat určité kombinace tří a více současně stisknutých kláves. Dotyk ani MIDI klávesnice takové omezení nemají.',
            ],
            [
                'question' => 'Mohu připojit skutečné digitální piano?',
                'answer' => 'Ano, pokud má USB nebo Bluetooth MIDI a váš prohlížeč podporuje Web MIDI, jako Chrome, Edge a Firefox. Pokud prohlížeč tuto funkci nepodporuje, tlačítko pro připojení se skryje.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klavírní klávesnice',
            'playing' => 'Právě hrajete',
            'octave' => 'Klávesy počítače začínají na',
            'octave_down' => 'O oktávu níže',
            'octave_up' => 'O oktávu výše',
            'connect_midi' => 'Připojit MIDI klávesnici',
            'midi_connected' => 'Připojeno: :name',
            'midi_none' => 'Nebyla nalezena žádná MIDI klávesnice. Připojte ji a připojí se sama.',
            'midi_denied' => 'Prohlížeč zablokoval přístup k MIDI. Povolte jej v nastavení webu a zkuste to znovu.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Hledání klavírních akordů',
        'title' => 'Hledání klavírních akordů - akordy, tóny a obraty',
        'description' => 'Zjistěte, z jakých kláves klavíru se skládá libovolný akord. Vyberte základní tón, typ akordu a obrat a získáte tóny, značku akordu i zvuk.',
        'faq' => [
            [
                'question' => 'Co je to obrat?',
                'answer' => 'Stejný akord s jiným tónem dole. C dur je v základním tvaru C–E–G, v prvním obratu E–G–C a ve druhém obratu G–C–E.',
            ],
            [
                'question' => 'Co znamená lomítko v C/E?',
                'answer' => 'Písmeno za lomítkem je nejnižší tón. C/E je akord C dur s tónem E dole, tedy jeho první obrat.',
            ],
            [
                'question' => 'Proč se jedna černá klávesa v jednom akordu jmenuje D♭ a v jiném C♯?',
                'answer' => 'Je to stejná klávesa. Název závisí na akordu, protože každý tón akordu používá své vlastní písmeno. Vyhledávač zvolí název základního tónu, který potřebuje nejméně křížků a béček.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klavírní klávesnice',
            'inversion_missing' => 'Tento akord zde nemá třetí obrat, proto se zobrazuje druhý obrat.',
            'play_chord' => 'Přehrát akord',
            'play_notes' => 'Tón po tónu',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Hledání klavírních stupnic',
        'title' => 'Hledání klavírních stupnic - stupnice, tóny a prstoklad',
        'description' => 'Podívejte se na klávesy, tóny a čísla prstů durových, mollových, pentatonických, bluesových a modálních stupnic na klavíru a poslechněte si každou z nich.',
        'faq' => [
            [
                'question' => 'Co znamenají čísla prstů?',
                'answer' => 'Obě ruce počítají od palce: 1 je palec, 2 ukazováček, 3 prostředníček, 4 prsteník a 5 malíček.',
            ],
            [
                'question' => 'Je to jediný správný prstoklad?',
                'answer' => 'Ne. Je to běžně vyučovaný prstoklad pro jednu oktávu nahoru; pro cestu dolů jej hrajte pozpátku. U některých stupnic se učitelé i učebnice liší a u delších běhů se na horním tónu mění prst.',
            ],
            [
                'question' => 'Jaký je rozdíl mezi mollovými stupnicemi?',
                'answer' => 'Přirozená moll používá tóny své předznamenání. Harmonická moll zvyšuje 7. tón. Melodická moll zvyšuje 6. a 7. tón; tradičně se tak hraje nahoru a dolů jako přirozená moll. Zde se hraje oběma směry stejně.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviatura klavíru',
            'notes' => 'Noty',
            'degrees' => 'Stupně',
            'finger_numbers' => '1 je palec a 5 je malíček.',
            'no_fingering' => 'Prstoklad se zobrazuje pro durovou, přirozenou mollovou a harmonickou mollovou stupnici.',
            'play_scale' => 'Přehrát stupnici',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Trenér not pro klavír',
        'title' => 'Trenér not pro klavír – procvičujte čtení not',
        'description' => 'Naučte se číst klavírní noty. Zobrazí se nota v houslovém nebo basovém klíči, stisknete její klávesu a sledujete svou úspěšnost a sérii.',
        'faq' => [
            [
                'question' => 'Jak se počítá skóre?',
                'answer' => 'Počítá se jen váš první pokus u každé noty. Nápověda se počítá jako chyba a přeskočení noty skóre nemění.',
            ],
            [
                'question' => 'Záleží na oktávě?',
                'answer' => 'Ano. Každé místo v notové osnově odpovídá jedné konkrétní klávese, takže správné písmeno v jiné oktávě je označeno jako chybné. Každé C na klaviatuře je popsané, abyste se lépe orientovali.',
            ],
            [
                'question' => 'Mohu odpovídat na vlastní klavír?',
                'answer' => 'Ano, s digitálním pianem připojeným přes MIDI v prohlížeči, který to podporuje, například Chrome, Edge nebo Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviatura klavíru',
            'staff' => 'Notová osnova s jednou notou ke čtení',
            'prompt' => 'Která klávesa je tato nota?',
            'correct_answer' => 'Správně, je to :note',
            'wrong_answer' => 'To bylo :note. Zkuste to znovu.',
            'score' => 'První pokus',
            'accuracy' => 'Úspěšnost',
            'streak' => 'Série',
            'best_streak' => 'Nejlepší série',
            'hint' => 'Ukázat klávesu',
            'skip' => 'Přeskočit',
            'reset' => 'Začít znovu',
            'connect_midi' => 'Připojit MIDI klávesy',
            'midi_connected' => 'Připojeno: :name',
            'midi_none' => 'Nebyla nalezena žádná MIDI klaviatura. Připojte ji a připojí se automaticky.',
            'midi_denied' => 'Prohlížeč zablokoval přístup k MIDI. Povolte jej v nastavení webu a zkuste to znovu.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Online metronom – bezplatné klikání podle BPM s tap tempem',
        'description' => 'Udržujte stabilní tempo s online metronomem od 30 do 250 BPM s akcentovanou první dobou, děleními a tap tempem.',
        'faq' => [
            [
                'question' => 'Co znamená BPM?',
                'answer' => 'Údery za minutu (beats per minute). Při 60 BPM zazní jedna doba za sekundu, při 120 BPM dvě.',
            ],
            [
                'question' => 'Jak zjistím tempo písně?',
                'answer' => 'Klepejte na tlačítko Tap na každou dobu. Po několika klepnutích metronom ukáže průměrné tempo. Počkejte dvě sekundy a začnete znovu.',
            ],
            [
                'question' => 'V jakém tempu mám cvičit?',
                'answer' => 'Začněte tempem, ve kterém neděláte chyby, i když vám připadá pomalé. Zrychlete o 2 až 5 BPM, jakmile pasáž několikrát po sobě zahrajete čistě.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'O 1 BPM pomaleji',
            'faster' => 'O 1 BPM rychleji',
            'start' => 'Start',
            'stop' => 'Stop',
            'tap' => 'Klepání tempa',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Procentní kalkulačka',
        'title' => 'Procentní kalkulačka - procento z čísla, zvýšení a sleva',
        'description' => 'Spočítejte procento z čísla, kolik procent jedno číslo tvoří z druhého, procentuální změnu nebo cenu po slevě či zvýšení.',
        'faq' => [
            [
                'question' => 'Jak spočítám procento z čísla?',
                'answer' => 'Vynásobte číslo procentem a vydělte 100. 20 % ze 150 je 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Jak spočítám procentuální nárůst?',
                'answer' => 'Odečtěte staré číslo od nového, vydělte starým číslem a vynásobte 100. Z 80 na 100 je (100 − 80) ÷ 80 × 100 = 25 %.',
            ],
            [
                'question' => 'Proč se po zvýšení o 20 % a následném snížení o 20 % nevrátím na původní hodnotu?',
                'answer' => 'Každé procento se počítá z jiného čísla. 100 plus 20 % je 120 a 20 % ze 120 je 24, takže skončíte na 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Procento',
            'number' => 'Číslo',
            'part' => 'Část',
            'whole' => 'Celek',
            'from_value' => 'Původní číslo',
            'to_value' => 'Nové číslo',
        ],
        'labels' => [
            'result' => 'Výsledek',
            'remaining' => 'Zbytek',
            'increase' => 'Zvýšení',
            'decrease' => 'Snížení',
            'difference' => 'Rozdíl',
            'added' => 'Přičteno',
            'saved' => 'Odečteno',
            'percent' => 'Procento',
            'number' => 'Číslo',
            'part' => 'Část',
            'whole' => 'Celek',
            'from_value' => 'Původní číslo',
            'to_value' => 'Nové číslo',
            'formula' => 'Vzorec',
            'whole_required' => 'Celek nesmí být 0',
            'from_required' => 'Původní číslo nesmí být 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Kalkulačka věku',
        'title' => 'Kalkulačka věku - přesný věk v letech, měsících a dnech',
        'description' => 'Zjistěte svůj přesný věk v letech, měsících a dnech podle data narození, včetně celkového počtu prožitých dnů a času do dalších narozenin.',
        'faq' => [
            [
                'question' => 'Jak se věk počítá?',
                'answer' => 'Nejprve se spočítají celé roky od data narození, poté celé měsíce a nakonec zbývající dny. Zohledňují se přestupné roky i různá délka měsíců.',
            ],
            [
                'question' => 'Mohu zjistit svůj věk k jinému datu?',
                'answer' => 'Ano. Změňte druhé datum na libovolný den po datu narození, v minulosti i budoucnosti.',
            ],
            [
                'question' => 'Co když jsem se narodil(a) 29. února?',
                'answer' => 'V letech bez 29. února tato kalkulačka počítá vaše narozeniny 28. února.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Datum narození',
            'on_date' => 'Věk k tomuto datu',
        ],
        'labels' => [
            'age' => 'Věk',
            'next_birthday' => 'Čas do příštích narozenin',
            'born_on' => 'Datum narození',
            'total_months' => 'Celkem měsíců',
            'total_weeks' => 'Celkem týdnů',
            'total_days' => 'Celkem dní',
            'total_hours' => 'Celkem hodin',
            'next_age' => 'Věk při příštích narozeninách',
            'date_required' => 'Zadejte obě data',
            'birth_after' => 'Datum narození musí být před druhým datem',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Kalkulačka BMI',
        'title' => 'Kalkulačka BMI - index tělesné hmotnosti v kg nebo lb',
        'description' => 'Spočítejte si index tělesné hmotnosti (BMI) z výšky a váhy, zjistěte jeho kategorii a zdravé rozmezí váhy pro vaši výšku.',
        'faq' => [
            [
                'question' => 'Jak se BMI počítá?',
                'answer' => 'BMI je vaše hmotnost v kilogramech vydělená druhou mocninou výšky v metrech. Při 65 kg a 1,70 m je to 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Jaké kategorie mám zvolit?',
                'answer' => 'Kategorie WHO se používají mezinárodně. V asijsko-pacifických začíná nadváha už na 23 a obezita na 25, protože zdravotní rizika se u mnoha asijských populací objevují při nižším BMI.',
            ],
            [
                'question' => 'Je BMI přesné pro každého?',
                'answer' => 'Ne. Nerozliší svaly od tuku, a proto může být zavádějící u sportovců a starších lidí. Není určeno pro těhotné a u dětí je třeba používat grafy podle věku a pohlaví. Vaše zdraví správně posoudí lékař.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Výška (cm)',
            'weight_kg' => 'Hmotnost (kg)',
            'height_ft' => 'Výška (stopy)',
            'height_in' => 'Výška (palce)',
            'weight_lb' => 'Hmotnost (libry)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Zdravé rozmezí váhy',
            'for_your_height' => 'pro vaši výšku',
            'underweight' => 'Podváha',
            'healthy' => 'Zdravá váha',
            'overweight' => 'Nadváha',
            'obese' => 'Obezita',
            'size_required' => 'Zadejte svou výšku a váhu',
            'height_unlikely' => 'Zkontrolujte výšku. Měla by být mezi 50 a 300 cm',
            'note' => 'Pouze pro dospělé. BMI je orientační ukazatel, nikoli diagnóza.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Oříznutí obrázků',
        'title' => 'Oříznutí obrázků online - bezplatný ořez fotek',
        'description' => 'Oříznete obrázek JPG, PNG nebo WebP tažením rámečku, s pevnými poměry stran jako čtverec, 16:9 a 4:5 nebo přesnou velikostí v pixelech. Funguje ve vašem prohlížeči.',
        'faq' => [
            [
                'question' => 'Jak oříznout na přesnou velikost?',
                'answer' => 'Zadejte šířku a výšku v pixelech a poté přetáhněte rámeček na část, kterou chcete zachovat.',
            ],
            [
                'question' => 'Snižuje oříznutí kvalitu?',
                'answer' => 'Zachovaná část se nezmenšuje ani nezvětšuje. PNG zůstává bezeztrátové, zatímco JPG nebo WebP se znovu uloží ve vysoké kvalitě.',
            ],
            [
                'question' => 'Nahrává se můj obrázek?',
                'answer' => 'Ne. Obrázek se ořízne ve vašem prohlížeči a nikdy neopustí vaše zařízení.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Oblast oříznutí: přetáhněte ji nebo ji posouvejte šipkami',
            'unsupported' => 'Váš prohlížeč tento obrázek nedokáže otevřít. Zkuste soubor PNG, JPG, GIF nebo WebP',
            'original_size' => 'původně :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generátor hesel',
        'title' => 'Generátor silných hesel – náhodná a bezpečná',
        'description' => 'Generujte silná náhodná hesla. Zvolte délku a to, zda použít velká písmena, malá písmena, číslice a symboly. Vytvořeno ve vašem prohlížeči.',
        'faq' => [
            [
                'question' => 'Jak dlouhé by heslo mělo být?',
                'answer' => 'Použijte alespoň 12 znaků a u důležitých účtů 16 nebo více. Větší délka přidá hesle víc síly než další symboly.',
            ],
            [
                'question' => 'Jsou tato hesla bezpečná?',
                'answer' => 'Ano. Vznikají v kryptografickém generátoru náhodných čísel ve vašem prohlížeči a nikam se neodesílají ani neukládají. Heslo, které použijete, si uložte do správce hesel.',
            ],
            [
                'question' => 'Co jsou podobné znaky?',
                'answer' => 'Znaky, které se snadno zaměňují: I, l a 1 a také O, o a 0. Vynechejte je, pokud bude někdo heslo číst nebo opisovat ručně.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Zapněte alespoň jeden druh znaků',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generátor Lorem Ipsum',
        'title' => 'Generátor Lorem Ipsum – zástupný text',
        'description' => 'Generujte zástupný text lorem ipsum po odstavcích, větách nebo slovech, jako prostý text nebo se značkami HTML odstavců.',
        'faq' => [
            [
                'question' => 'Co je lorem ipsum?',
                'answer' => 'Pomíchaná latina, kterou se vyplňuje návrh stránky, než je hotový skutečný text. Vychází z díla Cicerona z roku 45 př. n. l.',
            ],
            [
                'question' => 'Proč nepoužít skutečný text?',
                'answer' => 'Čitelný text přitahuje pozornost svým významem. Zástupný text umožňuje posoudit rozvržení, písma a mezery.',
            ],
            [
                'question' => 'Dostanu ho jako HTML?',
                'answer' => 'Ano. Zapněte možnost HTML značky a každý odstavec se obalí značkami <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Porovnání textů',
        'title' => 'Porovnání textů – rozdíly mezi dvěma texty online',
        'description' => 'Porovnejte dva texty a zjistěte, co bylo přidáno, odebráno nebo změněno, po řádcích i po slovech. Text zůstává ve vašem prohlížeči.',
        'faq' => [
            [
                'question' => 'Co znamenají barvy?',
                'answer' => 'Červené řádky jsou pouze v původním textu a zelené řádky jen v upraveném textu. Slova, která se uvnitř řádku liší, jsou zvýrazněna výrazněji.',
            ],
            [
                'question' => 'Můžu ignorovat mezery nebo velká písmena?',
                'answer' => 'Ano. Zapněte Ignorovat mezery nebo Ignorovat velikost písmen a řádky, které se liší jen tímto způsobem, se budou považovat za shodné.',
            ],
            [
                'question' => 'Co mi dá tlačítko Kopírovat?',
                'answer' => 'Unifikovaný diff, tedy formát používaný v Gitu a nástrojích pro záplaty, s − u odebraných řádků a + u přidaných.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Sem vložte první verzi',
            'placeholder_changed' => 'Sem vložte druhou verzi',
            'empty' => 'Vložte dvě verze textu a zobrazí se rozdíly.',
            'identical' => 'Texty jsou stejné',
            'added' => 'Přidané řádky: :count',
            'removed' => 'Odebrané řádky: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Tester regulárních výrazů',
        'title' => 'Tester regulárních výrazů – vyzkoušejte regexy online',
        'description' => 'Otestujte regulární výraz na svém textu. Uvidíte všechny shody zvýrazněné s jejich pozicí a skupinami a také náhled nahrazení.',
        'faq' => [
            [
                'question' => 'Jakou syntaxi regulárních výrazů nástroj používá?',
                'answer' => 'JavaScript, tak jak ho spouští váš prohlížeč. Většina vzorů funguje stejně v PHP, Pythonu i Javě, ale některé funkce se liší, například lookbehind a pojmenované skupiny.',
            ],
            [
                'question' => 'Jak použiji skupiny v náhradě?',
                'answer' => 'Napište $1 pro první skupinu, $2 pro druhou, $<name> pro pojmenovanou skupinu a $& pro celou shodu.',
            ],
            [
                'question' => 'Proč se zobrazí, že vzor trvá příliš dlouho?',
                'answer' => 'Vnořená opakování, například (a+)+, mohou způsobit, že se engine pokusí vyzkoušet obrovské množství kombinací. Test se po 2 sekundách zastaví, aby se stránka nezasekla.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'např. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Vložte text, který chcete prohledat',
            'placeholder_replacement' => 'např. $1',
            'hint_pattern' => 'Bez lomítek okolo. Příznaky nastavte výše.',
            'hint_replacement' => 'Volitelné. Vyplňte, pokud chcete vidět text po nahrazení.',
            'empty' => 'Zadejte vzor, aby se zobrazily jeho shody.',
            'match_count' => 'Shody: :count',
            'replaced' => 'Po nahrazení',
            'too_slow' => 'Tento vzor trvá příliš dlouho. Zjednodušte ho, například odstraněním vnořených opakování.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minifikátor HTML, CSS a JavaScriptu',
        'title' => 'Minifikátor HTML, CSS a JS – zmenšete kód online',
        'description' => 'Odstraňte z HTML, CSS nebo JavaScriptu komentáře a zbytečné mezery, aby se stránky načítaly rychleji. Kód se zpracovává ve vašem prohlížeči.',
        'faq' => [
            [
                'question' => 'Změní minifikace fungování mého kódu?',
                'answer' => 'Ne. Tento nástroj odstraňuje pouze komentáře a bílé znaky, které prohlížeče ignorují. Nepřejmenovává proměnné ani nepřepisuje váš kód.',
            ],
            [
                'question' => 'Můžu minifikovaný kód převést zpět na čitelný?',
                'answer' => 'Ano, použijte Code Beautifier, který znovu přidá zalomení řádků a odsazení. Komentáře jsou ale nenávratně pryč, proto si ponechte původní soubor.',
            ],
            [
                'question' => 'Proč je výsledek JavaScriptu větší než u jiných minifikátorů?',
                'answer' => 'Build nástroje jako Terser navíc zkracují názvy proměnných a přepisují výrazy. Ušetří tak víc, ale může to rozbít kód, který se na názvy spoléhá.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Tento JavaScript obsahuje syntaktickou chybu',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formátovač YAML',
        'title' => 'Formátovač a validátor YAML – oprava odsazení online',
        'description' => 'Naformátujte YAML s jednotným odsazením, zkontrolujte chyby a seřaďte klíče. Komentáře, uvozovky i čísla zůstanou tak, jak jste je napsali.',
        'faq' => [
            [
                'question' => 'Zachovají se moje komentáře?',
                'answer' => 'Ano. Komentáře zůstanou u klíče nebo hodnoty, ke kterým patří. Prázdné řádky se odstraní.',
            ],
            [
                'question' => 'Změní formátování moje hodnoty?',
                'answer' => 'Ne. Hodnoty jako 1.10, yes a 0o14 se zapíšou přesně tak, jak byly zadány, a text v uvozovkách v uvozovkách zůstane.',
            ],
            [
                'question' => 'Proč YAML nepřijímá tabulátory?',
                'answer' => 'Standard YAML povoluje pro odsazení pouze mezery. Nahraďte každý tabulátor mezerami a naformátujte znovu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Neplatný YAML',
            'comments_removed' => 'V tomto souboru nebylo možné komentáře zachovat',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Vysvětlení výrazů cron',
        'title' => 'Vysvětlení výrazu cron – význam a další spuštění',
        'description' => 'Vložte plán cron a zobrazí se, co jednotlivá pole znamenají a kdy se úloha příště spustí ve vašem časovém pásmu.',
        'faq' => [
            [
                'question' => 'Co znamená pět polí?',
                'answer' => 'Zleva doprava: minuta, hodina, den v měsíci, měsíc a den v týdnu. Hvězdička znamená každou hodnotu.',
            ],
            [
                'question' => 'Co znamená */15?',
                'answer' => 'Každých 15 jednotek od nejnižší hodnoty. V poli minut to znamená v 0., 15., 30. a 45. minutě každé hodiny.',
            ],
            [
                'question' => 'Proč se moje úloha spouští ve dnech, které jsem nečekal(a)?',
                'answer' => 'Pokud nastavíte den v měsíci i den v týdnu, cron se spustí, když platí kterýkoli z nich, ne jen když platí oba.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuta',
            'hour' => 'Hodina',
            'day' => 'Den v měsíci',
            'month' => 'Měsíc',
            'weekday' => 'Den v týdnu',
            'every_minute' => 'každou minutu',
            'every_hour' => 'každou hodinu',
            'every_day' => 'každý den',
            'every_month' => 'každý měsíc',
            'every_weekday' => 'každý den v týdnu',
            'either_day' => 'Spustí se, když sedí buď den v měsíci, nebo den v týdnu.',
            'next_runs' => 'Další spuštění',
            'never' => 'Tento plán se nikdy nespustí, protože takové datum neexistuje.',
            'five_fields' => 'Plán cronu potřebuje 5 polí: ":line"',
            'seconds_field' => 'Vypadá to jako plán s polem pro sekundy. Odstraňte první pole a použijte 5 polí: ":line"',
            'invalid_field' => 'Pole :field: ":value" není platné',
        ],
    ],

    'html-entities' => [
        'name' => 'Kodér a dekodér HTML entit',
        'title' => 'Kodér a dekodér HTML entit – escapování HTML online',
        'description' => 'Převeďte znaky jako <, > a & na HTML entity, aby se zobrazily jako text, nebo entity převeďte zpět na běžné znaky.',
        'faq' => [
            [
                'question' => 'Kdy potřebuji kódovat HTML?',
                'answer' => 'Když chcete, aby stránka zobrazila kód nebo speciální znaky jako text. Bez kódování prohlížeč bere <b> jako značku a nezobrazí ji.',
            ],
            [
                'question' => 'Které znaky se kódují vždy?',
                'answer' => 'Těch pět, které mají v HTML zvláštní význam: &, <, >, " a \'. Zapněte volbu, která kóduje i diakritiku, symboly a emoji.',
            ],
            [
                'question' => 'Je uživatelský vstup po zakódování bezpečný?',
                'answer' => 'Pro text mezi značkami a v atributech v uvozovkách ano. Uvnitř skriptů, stylů nebo odkazů to nestačí, tam použijte escapování svého frameworku.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Odstranění duplicitních řádků',
        'title' => 'Odstranění duplicitních řádků online – vyčištění seznamu',
        'description' => 'Smažte opakující se řádky ze seznamu a ponechte vždy první výskyt v původním pořadí. Hodí se pro e-maily, klíčová slova a logy.',
        'faq' => [
            [
                'question' => 'Která kopie řádku se ponechá?',
                'answer' => 'První. Ostatní řádky zůstanou ve stejném pořadí.',
            ],
            [
                'question' => 'Proč se ponechají dva řádky, které vypadají stejně?',
                'answer' => 'Mohou se lišit velikostí písmen nebo mezerami. Zapněte Ignorovat velikost písmen a Oříznout řádky, aby se brály jako stejné.',
            ],
            [
                'question' => 'Existuje omezení velikosti?',
                'answer' => 'Pevný limit neexistuje. Seznamy se stovkami tisíc řádků fungují na většině počítačů, protože vše běží ve vašem prohlížeči.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Řazení řádků',
        'title' => 'Řazení řádků podle abecedy online – A–Z, délka, náhodně',
        'description' => 'Seřaďte seznam podle abecedy, obraťte ho, seřaďte podle délky řádku nebo ho náhodně zamíchejte.',
        'faq' => [
            [
                'question' => 'Jak se řadí čísla?',
                'answer' => 'Když je zapnuto Řadit čísla podle hodnoty, "item 2" je před "item 10". Vypnutím se porovnává číslici po číslici.',
            ],
            [
                'question' => 'Jak se řadí písmena s diakritikou?',
                'answer' => 'Podle abecedy jazyka, ve kterém si web prohlížíte, takže písmena jako é nebo ñ jsou tam, kde je rodilý čtenář očekává.',
            ],
            [
                'question' => 'Mohu seznam míchat opakovaně?',
                'answer' => 'Ano. Zvolte jiné řazení a pak znovu Zamíchat, nebo upravte text, a získáte nové náhodné pořadí.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generátor ozdobného textu',
        'title' => 'Generátor ozdobného textu – písma ke zkopírování',
        'description' => 'Změňte obyčejný text na tučný, kurzívu, psací, gotický a další styly a vložte je do bia na sociálních sítích, příspěvků a chatů.',
        'faq' => [
            [
                'question' => 'Jsou to skutečná písma?',
                'answer' => 'Ne. Jsou to speciální znaky Unicode, které vypadají jako stylizovaná písmena, takže si vzhled zachovají kamkoli je vložíte.',
            ],
            [
                'question' => 'Proč vidím prázdné čtverečky?',
                'answer' => 'Zařízení nebo aplikace nemá písmo s těmito znaky. Zkuste jiný styl, tučný a kurzíva fungují na nejvíce místech.',
            ],
            [
                'question' => 'Má to nějaké nevýhody?',
                'answer' => 'Čtečky obrazovky tato písmena mohou přeskakovat nebo číst po jednom a vyhledávání je ne vždy najde. Používejte je jen jako ozdobu, ne pro důležité informace.',
            ],
        ],
        'labels' => [
            'bold' => 'Tučné',
            'italic' => 'Kurzíva',
            'bold_italic' => 'Tučná kurzíva',
            'sans_bold' => 'Moderní tučné',
            'sans_italic' => 'Moderní kurzíva',
            'script' => 'Psací písmo',
            'bold_script' => 'Tučné psací písmo',
            'gothic' => 'Gotika',
            'double_struck' => 'Dvojitě přeškrtnuté',
            'monospace' => 'Psací stroj',
            'circled' => 'Kolečka',
            'squared' => 'Čtverečky',
            'wide' => 'Široké',
            'strikethrough' => 'Přeškrtnuté',
            'underline' => 'Podtržené',
            'upside_down' => 'Vzhůru nohama',
            'copy' => 'Kopírovat',
            'copied' => 'Zkopírováno!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generátor favicon',
        'title' => 'Generátor favicon - vytvořte favicon.ico a ikony aplikací z obrázku',
        'description' => 'Změňte logo nebo fotku na favicon.ico a všechny velikosti ikon, které web potřebuje, včetně HTML kódu pro jejich přidání.',
        'faq' => [
            [
                'question' => 'Co obsahuje stažený soubor?',
                'answer' => 'Archiv ZIP se souborem favicon.ico (16, 32 a 48 pixelů), ikonami PNG od 16 do 512 pixelů, ikonou Apple touch, webovým manifestem a HTML kódem.',
            ],
            [
                'question' => 'Z jakého obrázku mám vyjít?',
                'answer' => 'Ze čtvercového obrázku o velikosti alespoň 512 × 512 pixelů s jednoduchým tvarem. Drobné detaily a dlouhý text se při 16 pixelech ztratí.',
            ],
            [
                'question' => 'Proč se pořád zobrazuje moje stará favicon?',
                'answer' => 'Prohlížeče si favicony uchovávají velmi dlouho. Otevřete stránku v anonymním okně nebo vymažte mezipaměť, abyste viděli novou.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Tento soubor nelze načíst jako obrázek',
            'small_image' => 'Tento obrázek má jen :size pixelů. Větší ikony mohou být rozmazané, proto pokud možno použijte alespoň 512 × 512.',
            'html_heading' => 'Přidejte do <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Kolo štěstí',
        'title' => 'Kolo štěstí - roztočte kolo a vyberte náhodné jméno',
        'description' => 'Přidejte jména nebo možnosti, roztočte kolo a nechte ho vybrat jednu náhodně. Pro soutěže, třídy, hry i rozhodování.',
        'faq' => [
            [
                'question' => 'Je kolo spravedlivé?',
                'answer' => 'Ano. Každá položka má při každém roztočení stejnou šanci. Výherce vybere bezpečný generátor náhodných čísel ve vašem prohlížeči ještě předtím, než se kolo začne točit.',
            ],
            [
                'question' => 'Mohu dát jedné položce větší šanci?',
                'answer' => 'Ano. Přidejte ji na více řádků a každý řádek dostane vlastní výseč.',
            ],
            [
                'question' => 'Jak vybrat několik různých výherců?',
                'answer' => 'Zapněte možnost Odstranit vítěze po každém zatočení, aby nikdo nemohl vyhrát dvakrát.',
            ],
        ],
        'labels' => [
            'entry' => 'Možnost :number',
            'entries' => 'Položky (jedna na řádek)',
            'spin' => 'Zatočit',
            'winner' => 'Vítězem je',
            'history' => 'Předchozí výsledky',
            'need_two' => 'Pro zatočení přidejte alespoň dvě položky.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Převodník časových pásem',
        'title' => 'Převodník časových pásem – porovnejte čas po celém světě',
        'description' => 'Převeďte datum a čas do jiného časového pásma a zjistěte, kolik je hodin ve velkých městech. Včetně letního času.',
        'faq' => [
            [
                'question' => 'Počítá se s letním časem?',
                'answer' => 'Ano. Převodník používá pravidla platná v jednotlivých městech k vybranému datu, ne k dnešnímu.',
            ],
            [
                'question' => 'Co je UTC?',
                'answer' => 'Koordinovaný světový čas, standard, od kterého se odvozují všechna časová pásma. UTC+7 předbíhá UTC o 7 hodin.',
            ],
            [
                'question' => 'Moje město v seznamu není. Co mám vybrat?',
                'answer' => 'Vyberte město ve stejném časovém pásmu. U většiny zemí se hodí hlavní město nebo největší město.',
            ],
        ],
        'fields' => [
            'date' => 'Datum',
            'time' => 'Čas',
        ],
        'labels' => [
            'difference' => 'Časový rozdíl',
            'ahead' => ':city předbíhá o :hours',
            'behind' => ':city zaostává o :hours',
            'same_time' => 'Stejný čas',
            'skipped' => 'V tuto chvíli se hodiny posouvají dopředu, takže tento čas v prvním časovém pásmu neexistuje. Byl použit nejbližší následující platný čas.',
            'date_required' => 'Zadejte datum a čas',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Kalkulačka DPH',
        'title' => 'Kalkulačka DPH – přidání nebo odečtení DPH',
        'description' => 'Přičtěte DPH k ceně, nebo zjistěte cenu bez daně a výši daně v ceně, která DPH již obsahuje. Funguje s libovolnou sazbou, včetně GST a daně z prodeje.',
        'faq' => [
            [
                'question' => 'Jak odečtu DPH od ceny?',
                'answer' => 'Vydělte cenu číslem 1 plus sazba. Při DPH 20 % platí 120 ÷ 1,20 = 100, takže DPH je 20.',
            ],
            [
                'question' => 'Proč nemohu od celkové částky prostě odečíst 20 %?',
                'answer' => 'Protože DPH je 20 % z ceny bez daně, ne z celkové částky. 20 % ze 120 je 24, ale DPH v ní je jen 20.',
            ],
            [
                'question' => 'Jakou sazbu mám použít?',
                'answer' => 'Sazby závisejí na zemi a na produktu. Aktuální sazbu si ověřte u své daňové správy.',
            ],
        ],
        'fields' => [
            'price' => 'Cena',
            'vat_rate' => 'Sazba DPH',
        ],
        'labels' => [
            'net' => 'Cena bez DPH',
            'vat' => 'DPH',
            'gross' => 'Cena s DPH',
            'price_required' => 'Zadejte cenu',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Kalkulačka mzdy ve Vietnamu',
        'title' => 'Kalkulačka hrubé a čisté mzdy ve Vietnamu 2027',
        'description' => 'Převeďte vietnamskou mzdu z hrubé na čistou nebo z čisté na hrubou, s pojistnými sazbami pro rok 2027, odpočty na rodinu a daní z příjmů fyzických osob.',
        'faq' => [
            [
                'question' => 'Jak se ve Vietnamu počítá čistá mzda?',
                'answer' => 'Čistá mzda je hrubá mzda mínus povinné pojištění (10,5 %) a daň z příjmů fyzických osob. Daň se počítá z částky, která zbude po odečtení pojištění a rodinných odpočtů.',
            ],
            [
                'question' => 'Jaké jsou rodinné odpočty?',
                'answer' => '15,5 milionu VND měsíčně na sebe a 6,2 milionu VND na každou registrovanou vyživovanou osobu.',
            ],
            [
                'question' => 'Co je pojistný základ (mzda pro pojištění)?',
                'answer' => 'Mzda, kterou vaše firma vykazuje pro sociální pojištění. Pokud je nižší než vaše hrubá mzda, zadejte ji. Pro použití celé mzdy nechte 0.',
            ],
        ],
        'fields' => [
            'salary' => 'Měsíční mzda (VND)',
            'dependents' => 'Počet vyživovaných osob',
            'insurance_salary' => 'Mzda pro pojištění (VND, 0 = celá mzda)',
        ],
        'labels' => [
            'gross' => 'Hrubá mzda',
            'net' => 'Čistá mzda',
            'insurance' => 'Pojištění',
            'social' => 'Sociální pojištění',
            'health' => 'Zdravotní pojištění',
            'unemployment' => 'Pojištění v nezaměstnanosti',
            'income' => 'Příjem před zdaněním',
            'personal_deduction' => 'Odpočet na poplatníka',
            'dependents_deduction' => 'Odpočet na vyživované osoby',
            'taxable' => 'Zdanitelný příjem',
            'tax' => 'Daň z příjmů fyzických osob',
            'note' => 'Odhad pro daňové rezidenty s pracovní smlouvou na 3 měsíce a déle podle pravidel platných od 1. ledna 2027. Nezahrnuje osvobozené příspěvky.',
            'salary_required' => 'Zadejte mzdu',
            'salary_too_high' => 'Tuto mzdu nelze vypočítat, je příliš vysoká',
            'insurance_too_high' => 'Mzda pro pojištění je pro tuto mzdu příliš vysoká',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Kalkulačka spropitného',
        'title' => 'Kalkulačka spropitného – rozdělení účtu se spropitným',
        'description' => 'Spočítejte spropitné z účtu a kolik zaplatí každý, když se účet rozdělí.',
        'faq' => [
            [
                'question' => 'Kolik dát spropitné?',
                'answer' => 'Záleží na zemi. V USA je v restauracích obvyklých 15 až 20 %, zatímco v mnoha jiných zemích je obsluha v ceně nebo stačí malá částka.',
            ],
            [
                'question' => 'Dávat spropitné z částky před daní, nebo po zdanění?',
                'answer' => 'Obojí je v pořádku. Částka před daní je tradiční volba a vychází o něco nižší spropitné.',
            ],
            [
                'question' => 'Co dělá zaokrouhlení nahoru?',
                'answer' => 'Každý podíl se zvýší na nejbližší celou částku a rozdíl se přičte ke spropitnému.',
            ],
        ],
        'fields' => [
            'bill' => 'Účet',
            'tip_percent' => 'Spropitné',
            'people' => 'Počet lidí',
        ],
        'labels' => [
            'per_person' => 'Každý zaplatí',
            'tip' => 'Spropitné',
            'bill' => 'Účet',
            'total' => 'Celkem s spropitným',
            'people' => 'Počet osob',
            'tip_per_person' => 'Spropitné na osobu',
            'bill_required' => 'Zadejte částku účtu',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Kalkulačka GPA',
        'title' => 'Kalkulačka GPA – průměr známek podle kreditů',
        'description' => 'Vypočítejte si průměr známek (GPA) z písmenných známek na škále 4.0 nebo vážený průměr číselných známek na libovolné stupnici.',
        'faq' => [
            [
                'question' => 'Jak se počítá GPA?',
                'answer' => 'Body za každou známku vynásobte počtem kreditů předmětu, výsledky sečtěte a vydělte celkovým počtem kreditů.',
            ],
            [
                'question' => 'Kolik bodů má které písmeno?',
                'answer' => 'A má 4 body, B 3, C 2, D 1 a F 0. Plus přidává 0,3 a mínus ubírá 0,3, ale A+ se také počítá jako 4.',
            ],
            [
                'question' => 'Dá se použít i pro známky z 10, 20 nebo 100?',
                'answer' => 'Ano. Vyberte číselné známky a zadejte všechny na stejné stupnici. Výsledek bude také na této stupnici.',
            ],
        ],
        'labels' => [
            'course' => 'Předmět',
            'credits' => 'Kredity',
            'grade' => 'Známka',
            'add' => 'Přidat předmět',
            'remove' => 'Odebrat předmět',
            'gpa' => 'GPA',
            'average' => 'Průměr',
            'total_credits' => 'Celkem kreditů',
            'empty' => 'Vyberte známku alespoň u jednoho předmětu.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online časovač',
        'title' => 'Online časovač, stopky a pomodoro – zdarma se zvukem',
        'description' => 'Odpočítávací časovač se zvukem, stopky s mezičasy a pomodoro časovač pro soustředěnou práci, vše na jedné stránce.',
        'faq' => [
            [
                'question' => 'Běží časovač dál i na jiné záložce?',
                'answer' => 'Ano. Odpočítává dál a zazvoní i při práci na jiných záložkách a zbývající čas se zobrazuje v názvu záložky. Nezavírejte záložku a nenechte počítač přejít do režimu spánku.',
            ],
            [
                'question' => 'Proč neslyším zvuk?',
                'answer' => 'Zkontrolujte, zda je zapnutý zvuk, záložka není ztlumená a hlasitost je nahlas. V telefonu vypněte také tichý režim.',
            ],
            [
                'question' => 'Co je technika pomodoro?',
                'answer' => 'Pracujete 25 minut a pak 5 minut odpočíváte. Po čtyřech cyklech následuje delší přestávka 15 minut.',
            ],
        ],
        'labels' => [
            'hours' => 'Hodiny',
            'minutes' => 'Minuty',
            'seconds' => 'Sekundy',
            'minutes_short' => 'min',
            'start' => 'Start',
            'pause' => 'Pozastavit',
            'lap' => 'Mezičas',
            'skip' => 'Přeskočit',
            'finished' => 'Čas vypršel!',
            'focus' => 'Soustředění',
            'short_break' => 'Krátká přestávka',
            'long_break' => 'Dlouhá přestávka',
            'sessions' => 'Dokončené sezení',
            'lap_time' => 'Čas kola',
            'total_time' => 'Celkový čas',
        ],
    ],
];

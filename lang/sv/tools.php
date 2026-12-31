<?php

return [
    'json-formatter' => [
        'name' => 'JSON-formaterare',
        'title' => 'JSON-formaterare och validerare online',
        'description' => 'Formatera, validera, minifiera och sortera JSON. Fel visar exakt rad och kolumn.',
        'faq' => [
            [
                'question' => 'Skickas min JSON till en server?',
                'answer' => 'Nej. Formatering och validering sker helt i din webbläsare.',
            ],
            [
                'question' => 'Kan jag minifiera JSON också?',
                'answer' => 'Ja. Välj Minifiera i Läge för att ta bort all blankstegsteckning.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig JSON',
            'location' => 'rad :line, kolumn :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON-visare',
        'title' => 'JSON-visare online - utforska JSON som ett träd',
        'description' => 'Visa JSON som ett hopfällbart träd. Sök efter nycklar och värden och kopiera sökvägen till valfri nod.',
        'faq' => [
            [
                'question' => 'Skickas min JSON till en server?',
                'answer' => 'Nej. JSON tolkas och ritas som ett träd helt i din webbläsare.',
            ],
            [
                'question' => 'Hur får jag sökvägen till ett värde?',
                'answer' => 'Klicka på valfri rad i trädet. Dess sökväg, till exempel $.users[0].name, visas under trädet med en knapp för att kopiera den.',
            ],
            [
                'question' => 'Kan den öppna stora filer?',
                'answer' => 'Ja. Från början ritas bara de översta nivåerna, och djupare nivåer ritas när du öppnar dem, så stora dokument förblir snabba.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig JSON',
            'location' => 'rad :line, kolumn :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML-formaterare',
        'title' => 'XML-formaterare och beautifier online',
        'description' => 'Formatera och validera XML med valfri indrag.',
        'faq' => [
            [
                'question' => 'Validerar den min XML?',
                'answer' => 'Ja. Din webbläsares XML-tolk kontrollerar dokumentet och rapporterar det första felet.',
            ],
            [
                'question' => 'Behålls kommentarer och CDATA?',
                'answer' => 'Ja. Kommentarer, CDATA-sektioner och processinstruktioner behålls som de är.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL-formaterare',
        'title' => 'SQL-formaterare och beautifier online',
        'description' => 'Formatera SQL-frågor för MySQL, PostgreSQL, SQLite, SQL Server och Oracle.',
        'faq' => [
            [
                'question' => 'Vilka SQL-dialekter stöds?',
                'answer' => 'Standard-SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) och Oracle PL/SQL.',
            ],
            [
                'question' => 'Kör den min fråga?',
                'answer' => 'Nej. Frågan formateras bara om i din webbläsare och körs aldrig.',
            ],
        ],
        'labels' => [
            'invalid' => 'Kunde inte formatera SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML-, CSS- och JS-beautifier',
        'title' => 'HTML-, CSS- och JavaScript-beautifier online',
        'description' => 'Beautifiera minifierad eller rörig HTML-, CSS- och JavaScript-kod.',
        'faq' => [
            [
                'question' => 'Kan den avminifiera kod?',
                'answer' => 'Ja. Klistra in minifierad kod så formateras den om till läsbara rader.',
            ],
            [
                'question' => 'Ändrar det hur min kod fungerar?',
                'answer' => 'Nej. Endast blanksteg och radbrytningar ändras.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON-, YAML-, XML- och CSV-konverterare',
        'title' => 'Konvertera JSON till YAML, XML, CSV eller TOML online',
        'description' => 'Konvertera data mellan JSON, YAML, XML, CSV och TOML åt vilket håll som helst.',
        'faq' => [
            [
                'question' => 'Hur skrivs kapslade objekt till CSV?',
                'answer' => 'Varje rad måste vara ett objekt. Kapslade värden skrivs som JSON-text i sin cell.',
            ],
            [
                'question' => 'Hur mappas XML till JSON?',
                'answer' => 'Attribut blir nycklar som börjar med @, upprepade element blir arrayer och blandad text hamnar i #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Ogiltig indata',
            'xml_unsupported' => 'XML-indata kräver en webbläsare med DOMParser.',
            'csv_needs_rows' => 'CSV-utdata kräver en lista med objekt, till exempel [{"id": 1}].',
            'row' => 'rad :row',
            'toml_needs_table' => 'TOML-utdata kräver ett JSON-objekt på översta nivån, till exempel {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown till HTML',
        'title' => 'Markdown till HTML-konverterare med live-förhandsvisning',
        'description' => 'Konvertera GitHub-flavored Markdown till HTML och förhandsgranska resultatet.',
        'faq' => [
            [
                'question' => 'Vilken Markdown-variant används?',
                'answer' => 'GitHub-flavored Markdown, inklusive tabeller, uppgiftslistor och kodblock med stängsel.',
            ],
            [
                'question' => 'Är förhandsvisningen säker?',
                'answer' => 'Ja. Förhandsvisningen visas i en sandlåda där skript inte kan köras.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML till Markdown',
        'title' => 'HTML till Markdown-konverterare online',
        'description' => 'Konvertera HTML till ren CommonMark- eller GitHub-flavored Markdown direkt i webbläsaren.',
        'faq' => [
            [
                'question' => 'Vad är skillnaden mellan CommonMark och GFM?',
                'answer' => 'CommonMark är den strikta Markdown-standarden. GitHub Flavored Markdown bygger på den med tabeller, genomstrykning och uppgiftslistor. I CommonMark-läge behålls tabeller och genomstrykning som HTML, vilket CommonMark tillåter.',
            ],
            [
                'question' => 'Konverteras skript och stilar?',
                'answer' => 'Nej. Element för skript, stilar och formulär tas bort, eftersom Markdown inte har någon motsvarighet till dem.',
            ],
            [
                'question' => 'Kan jag konvertera Markdown tillbaka till HTML?',
                'answer' => 'Ja. Använd Markdown till HTML-konverteraren, som också visar en live-förhandsvisning.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix-tidsstämpelkonverterare',
        'title' => 'Unix-tidsstämpel till datumkonverterare',
        'description' => 'Konvertera Unix-tidsstämplar till datum och datum till tidsstämplar, i UTC och i din tidszon.',
        'faq' => [
            [
                'question' => 'Sekunder eller millisekunder?',
                'answer' => 'Båda. Tal med 12 eller fler siffror tolkas som millisekunder.',
            ],
            [
                'question' => 'Vilka datumformat kan jag ange?',
                'answer' => 'ISO 8601, till exempel 2026-01-31T09:00:00Z, och de flesta vanliga datumformat.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ange en Unix-tidsstämpel eller ett datum.',
            'unix_seconds' => 'Unix-sekunder',
            'unix_milliseconds' => 'Unix-millisekunder',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokal (:zone)',
            'relative' => 'Relativ',
        ],
    ],

    'color-converter' => [
        'name' => 'Färgomvandlare',
        'title' => 'Färgomvandlare: HEX, RGB, HSL och OKLCH',
        'description' => 'Omvandla färger mellan HEX, RGB, HSL och OKLCH, med transparens.',
        'faq' => [
            [
                'question' => 'Vilka indataformat fungerar?',
                'answer' => 'HEX (#rgb, #rrggbb, med alfa), rgb(), hsl() och oklch() i modern eller kommaseparerad syntax.',
            ],
            [
                'question' => 'Vad är OKLCH?',
                'answer' => 'Ett färgrymd där lika stora förändringar ser lika olika ut för ögat. Det stöds av alla moderna webbläsare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Okänd färg. Använd HEX, rgb(), hsl() eller oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Versalomvandlare',
        'title' => 'Versalomvandlare: camelCase, snake_case, kebab-case',
        'description' => 'Omvandla text till camelCase, PascalCase, snake_case, kebab-case, Title Case och fler.',
        'faq' => [
            [
                'question' => 'Kan jag konvertera många rader samtidigt?',
                'answer' => 'Ja. Varje rad konverteras separat.',
            ],
            [
                'question' => 'Hanteras akronymer?',
                'answer' => 'Ja. "getUserByID" och "HTTPResponse" delas upp i rätt ord.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kodning och avkodning',
        'title' => 'Base64-kodare och -avkodare online',
        'description' => 'Koda text till Base64 eller avkoda Base64 till text, med fullt stöd för UTF-8.',
        'faq' => [
            [
                'question' => 'Vad är URL-säker Base64?',
                'answer' => 'Den använder - och _ i stället för + och / och utelämnar =-utfyllnaden, så att den passar i URL:er.',
            ],
            [
                'question' => 'Stöds emoji och accenter?',
                'answer' => 'Ja. Texten kodas först som UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig Base64, eller så är resultatet inte UTF-8-text.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL-kodning och avkodning',
        'title' => 'URL-kodare och -avkodare online',
        'description' => 'Procentkoda eller avkoda URL:er och värden i frågesträngar.',
        'faq' => [
            [
                'question' => 'URL-komponent eller hel URL?',
                'answer' => 'URL-komponent kodar även tecken som / ? & =. Hel URL behåller dem så att URL:en fortfarande fungerar.',
            ],
            [
                'question' => 'Avkodas + som mellanslag?',
                'answer' => 'Ja, vid avkodning av en URL-komponent, till exempel i HTML-formulärdata.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig procentkodning på rad :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT-avkodare',
        'title' => 'JWT-avkodare: läs JSON Web Token-claims',
        'description' => 'Avkoda en JSON Web Token för att läsa dess header, payload och utgångstid.',
        'faq' => [
            [
                'question' => 'Är det säkert att klistra in en token här?',
                'answer' => 'Token avkodas endast i din webbläsare. Undvik ändå att dela aktiva produktionstokens.',
            ],
            [
                'question' => 'Verifierar den signaturen?',
                'answer' => 'Nej. Verifiering kräver hemligheten eller den publika nyckeln, som aldrig bör lämna din server.',
            ],
        ],
        'labels' => [
            'invalid' => 'En JWT har tre delar som är åtskilda med punkter.',
            'invalid_part' => 'Kunde inte avkoda :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Tidsanspråk',
            'issued_at' => 'Utfärdad',
            'not_before' => 'Giltig tidigast',
            'expires_at' => 'Går ut',
            'expired' => 'utgången',
            'not_expired' => 'fortfarande giltig',
            'signature_note' => 'Signaturen är inte verifierad: verifiering kräver hemligheten eller den publika nyckeln.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID- & ULID-generator',
        'title' => 'UUID v4, UUID v7 & ULID-generator',
        'description' => 'Generera slumpmässiga UUID v4-, tidsordnade UUID v7- och ULID-värden i bulk.',
        'faq' => [
            [
                'question' => 'Vilken version ska jag använda?',
                'answer' => 'UUID v7 och ULID sorteras efter skapelsetid, vilket passar bra som databasnycklar. UUID v4 är helt slumpmässig.',
            ],
            [
                'question' => 'Är de tillräckligt slumpmässiga?',
                'answer' => 'Ja. De använder din webbläsares kryptografiskt säkra slumpgenerator.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hashgenerator',
        'title' => 'MD5, SHA-1, SHA-256 & SHA-512 hashgenerator',
        'description' => 'Generera MD5-, SHA-1-, SHA-256-, SHA-384- och SHA-512-hashar av valfri text.',
        'faq' => [
            [
                'question' => 'Kan jag hasha lösenord med det här?',
                'answer' => 'Lagra inte lösenord som vanliga hashar. Använd bcrypt eller Argon2 på din server i stället.',
            ],
            [
                'question' => 'Är MD5 fortfarande säkert?',
                'answer' => 'Endast för kontrollsummor. MD5 och SHA-1 är bristfälliga för säkerhetsändamål.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA-hashar kräver en säker (HTTPS) anslutning. Öppna den här sidan via HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Ord- & teckenräknare',
        'title' => 'Ordräknare & teckenräknare online',
        'description' => 'Räkna ord, tecken, meningar, stycken och läsningstid på vilket språk som helst.',
        'faq' => [
            [
                'question' => 'Räknar den japanska eller kinesiska ord?',
                'answer' => 'Ja. Orden identifieras med din webbläsares språkmedvetna textsegmenterare.',
            ],
            [
                'question' => 'Hur beräknas läsningstiden?',
                'answer' => 'Med 200 ord per minut, avrundat uppåt.',
            ],
        ],
        'labels' => [
            'words' => 'Ord',
            'characters' => 'Tecken',
            'characters_no_spaces' => 'Tecken utan mellanslag',
            'sentences' => 'Meningar',
            'paragraphs' => 'Stycken',
            'lines' => 'Rader',
            'reading_time' => 'Läsningstid',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML-visare',
        'title' => 'XML-visare online – utforska XML som ett träd',
        'description' => 'Visa XML som ett hopfällbart träd med attribut, sökning och nodsökvägar. Formaterar och validerar även.',
        'faq' => [
            [
                'question' => 'Skickas min XML till en server?',
                'answer' => 'Nej. XML:en tolkas och visas som ett träd i din webbläsare.',
            ],
            [
                'question' => 'Hur visas attribut?',
                'answer' => 'Attribut visas som nycklar som börjar med @, till exempel @id. Text blandad med underelement visas som #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML-visare',
        'title' => 'HTML-visare online – förhandsgranska och snygga till HTML',
        'description' => 'Klistra in HTML för att se den renderad och få den snyggt indragen. Skript blockeras, så förhandsgranskningen är säker.',
        'faq' => [
            [
                'question' => 'Körs JavaScript i min HTML?',
                'answer' => 'Nej. Förhandsgranskningen är en sandlåderam med skript avstängda, så inkluderad kod kan varken köras eller nå den här sidan.',
            ],
            [
                'question' => 'Laddas min HTML upp?',
                'answer' => 'Nej. Formatering och förhandsgranskning sker båda i din webbläsare.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS-validerare',
        'title' => 'CSS-validerare online – kontrollera CSS efter fel',
        'description' => 'Hittar okända egenskaper, ogiltiga värden, felaktiga selektorer och oavslutade klammerparenteser, med radnummer.',
        'faq' => [
            [
                'question' => 'Hur avgör valideraren vad som är giltigt?',
                'answer' => 'Den frågar din webbläsares CSS-motor. En egenskap eller ett värde som din webbläsare inte stöder rapporteras, så resultaten följer moderna webbläsare.',
            ],
            [
                'question' => 'Varför flaggas en egenskap med leverantörsprefix?',
                'answer' => 'Prefix som -moz- fungerar bara i en webbläsare. Om din nuvarande webbläsare inte känner till det listas det så att du kan kontrollera att det fortfarande behövs.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare kan inte kontrollera CSS.',
            'missing_colon' => 'Förväntade "egenskap: värde" men hittade ":text"',
            'empty_value' => '":property" saknar värde',
            'unknown_property' => 'Okänd egenskap ":property"',
            'unknown_vendor_property' => 'Egenskapen ":property" med leverantörsprefix stöds inte av den här webbläsaren',
            'invalid_value' => 'Ogiltigt värde för ":property": :value',
            'unknown_at_rule' => 'Okänd at-regel :name',
            'missing_selector' => 'En regel saknar sin selektor',
            'invalid_selector' => 'Ogiltig selektor ":selector"',
            'unexpected_brace' => 'Oväntad "}" utan öppet block',
            'unexpected_text' => 'Oväntad text ":text"',
            'unclosed_block' => 'Blocket som öppnades här stängs aldrig',
            'valid' => 'Inga fel hittades.',
            'summary' => ':rules regler och :declarations deklarationer kontrollerades.',
            'found' => 'Hittade :count problem',
            'line' => 'Rad :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel till HTML-tabell',
        'title' => 'Excel till HTML-tabellkonverterare online',
        'description' => 'Klistra in celler från Excel eller Google Sheets, eller CSV, och få en ren HTML-tabell med live-förhandsvisning.',
        'faq' => [
            [
                'question' => 'Kan jag ladda upp en .xlsx-fil?',
                'answer' => 'Inte direkt. Markera cellerna i Excel, kopiera dem och klistra in här. Du kan också öppna en CSV-fil.',
            ],
            [
                'question' => 'Är HTML:en escapad?',
                'answer' => 'Ja. Tecken som < och & i dina celler escapas, så tabellen visar exakt det du klistrade in.',
            ],
        ],
        'labels' => [
            'empty' => 'Inga rader hittades',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Talbasomvandlare',
        'title' => 'Hex till decimal, decimal till hex och binär omvandlare',
        'description' => 'Konvertera tal mellan decimal, hexadecimal, binär och oktal. Hanterar mycket stora och negativa tal.',
        'faq' => [
            [
                'question' => 'Hur vet verktyget vilken bas jag skrev?',
                'answer' => 'Använd ett prefix: 0x för hex, 0b för binärt och 0o för oktalt. Utan prefix betyder enbart siffror decimalt och bokstäverna A-F betyder hex. Du kan också välja bas under Från.',
            ],
            [
                'question' => 'Finns det någon storleksgräns?',
                'answer' => 'Ingen praktisk gräns. Talen hanteras som stora heltal, så varje siffra bevaras.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett giltigt tal: :value',
            'decimal' => 'Decimal',
            'hex' => 'Hexadecimal',
            'binary' => 'Binär',
            'octal' => 'Oktal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM till PX-omvandlare',
        'title' => 'REM till PX och PX till REM-omvandlare',
        'description' => 'Konvertera rem till px och px till rem med valfri basstorlek på teckensnittet. Fungerar på enskilda värden och hela CSS-block.',
        'faq' => [
            [
                'question' => 'Vilken basstorlek på teckensnittet ska jag använda?',
                'answer' => 'Webbläsare använder 16px som standard, så 1rem = 16px. Ändra det om din sida anger en annan teckenstorlek på html-elementet.',
            ],
            [
                'question' => 'Kan jag klistra in CSS?',
                'answer' => 'Ja. Varje rem-värde (eller px-värde, när du konverterar åt andra hållet) i texten omvandlas och resten behålls.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Basstorleken på teckensnittet måste vara större än 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Färgnyanser-generator',
        'title' => 'Färgnyanser, toner och grånyanser från HEX',
        'description' => 'Skapa ljusare nyanser, mörkare nyanser och grånade toner av valfri HEX-, RGB- eller HSL-färg i steg om 10 %. Klicka på en färgruta för att kopiera den.',
        'faq' => [
            [
                'question' => 'Vad är skillnaden mellan ljusare nyanser, mörkare nyanser och toner?',
                'answer' => 'En ljusare nyans blandar in vitt, en mörkare nyans blandar in svart och en ton blandar in grått. Varje rad går från din färg till den rena blandningen i steg om 10 %.',
            ],
            [
                'question' => 'Vilka färgformat kan jag ange?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() och oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte en giltig färg. Prova #3b82f6, rgb(59 130 246) eller hsl(217 91% 60%).',
            'tints' => 'Ljusare nyanser',
            'shades' => 'Mörkare nyanser',
            'tones' => 'Toner',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Bild till Base64',
        'title' => 'Bild till Base64-omvandlare online',
        'description' => 'Omvandla en bild till en Base64-datawebbadress, CSS-bakgrund, HTML img-tagg eller Markdown. Fungerar offline.',
        'faq' => [
            [
                'question' => 'Laddas min bild upp?',
                'answer' => 'Nej. Filen läses av din webbläsare och lämnar aldrig din enhet.',
            ],
            [
                'question' => 'När bör jag bädda in en bild som Base64?',
                'answer' => 'För små ikoner och bilder, för att spara en förfrågan. Base64 är ungefär en tredjedel större än filen, så använd vanliga filer för stora bilder.',
            ],
        ],
        'labels' => [
            'invalid' => 'Det gick inte att läsa den här filen som en bild',
        ],
    ],

    'background-remover' => [
        'name' => 'Bakgrundsborttagning',
        'title' => 'Ta bort bakgrund från bild online, gratis',
        'description' => 'Ta bort bakgrunden från ett foto på några sekunder. Få en transparent PNG eller placera motivet på en enfärgad bakgrund.',
        'faq' => [
            [
                'question' => 'Laddas min bild upp?',
                'answer' => 'Bara med AI-metoden. Bilder med en enkel enfärgad bakgrund, som de flesta logotyper och ikoner, bearbetas i din webbläsare och lämnar aldrig din enhet. Foton skickas via HTTPS till vår server för AI-modellen och raderas inom en timme. De delas aldrig och används inte till något annat.',
            ],
            [
                'question' => 'Vad gör Automatiskt, AI och Enfärgad bakgrund?',
                'answer' => 'Enfärgad bakgrund tar bort en jämn bakgrundsfärg med mjuka kanter, vilket ger det skarpaste resultatet för logotyper, ikoner och grafik. AI hittar motivet i ett foto. Automatiskt använder Enfärgad bakgrund när bildens kanter har en enda färg, och annars AI. Höj färgtoleransen om en del av bakgrunden blir kvar, och sänk den om delar av motivet försvinner.',
            ],
            [
                'question' => 'Vilka bilder fungerar bäst?',
                'answer' => 'Foton med ett tydligt motiv, till exempel en person, en produkt eller ett husdjur, mot en bakgrund som skiljer sig från motivet. Fint hår och genomskinliga föremål kan behöva putsas till lite efteråt.',
            ],
            [
                'question' => 'Vilka format och storlekar stöds?',
                'answer' => 'PNG-, JPG- och WebP-bilder på upp till 20 MB och 6000 × 6000 pixlar. Resultatet är alltid en PNG i samma storlek som din bild.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Använd en PNG-, JPG- eller WebP-bild på upp till 20 MB och 6000 × 6000 pixlar',
            'rate_limited' => 'För många bilder på kort tid. Vänta en minut och försök igen',
            'timeout' => 'Det tar för lång tid. Försök igen eller testa med en mindre bild',
            'failed' => 'Det gick inte att ta bort bakgrunden från den här bilden. Prova en annan bild',
            'network' => 'Det gick inte att nå servern. Kontrollera din anslutning och försök igen',
            'method_solid' => 'Enfärgad bakgrund · i din webbläsare',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Bildkomprimering',
        'title' => 'Komprimera bilder online – minska filstorleken på JPG, PNG och WebP',
        'description' => 'Gör JPG-, PNG- och WebP-bilder mindre direkt i webbläsaren. Välj kvalitet och se hur mycket utrymme du sparar. Inget laddas upp.',
        'faq' => [
            [
                'question' => 'Laddas min bild upp?',
                'answer' => 'Nej. Bilden komprimeras i din webbläsare och lämnar aldrig din enhet.',
            ],
            [
                'question' => 'Vad gör Smart?',
                'answer' => 'Läget behåller JPG-foton som JPG och sparar allt annat, till exempel PNG-skärmdumpar och grafik, som WebP. WebP blir mycket mindre än PNG och behåller transparens.',
            ],
            [
                'question' => 'Vilken kvalitet ska jag använda?',
                'answer' => '70–80 % är en bra balans för foton på webben: filen blir betydligt mindre och skillnaden syns knappt. Gå lägre för miniatyrbilder och högre för bilder som folk ska zooma in på.',
            ],
            [
                'question' => 'Varför blir min bild inte mindre?',
                'answer' => 'Den är redan välkomprimerad. Om en ny komprimering inte skulle spara något utrymme får du originalet tillbaka.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare kan inte öppna den här bilden. Prova en PNG-, JPG-, GIF- eller WebP-fil',
            'size_change' => 'var :from (:percent)',
            'already_small' => 'redan välkomprimerad, originalet behölls',
        ],
    ],

    'image-resizer' => [
        'name' => 'Ändra bildstorlek',
        'title' => 'Ändra bildstorlek online – ändra bredd och höjd i pixlar',
        'description' => 'Ändra storleken på en JPG-, PNG- eller WebP-bild till exakt bredd och höjd i pixlar, med bibehållna proportioner om du vill. Körs i webbläsaren.',
        'faq' => [
            [
                'question' => 'Hur behåller jag proportionerna?',
                'answer' => 'Ange bara bredd eller bara höjd och låt det andra värdet vara 0. Det räknas ut åt dig. Om båda är angivna och Behåll proportioner är valt ryms bilden inom den storleken.',
            ],
            [
                'question' => 'Kan jag göra en bild större?',
                'answer' => 'Ja, upp till 10 000 pixlar på varje sida. Förstoring kan inte lägga till detaljer, så en liten bild ser mjukare ut.',
            ],
            [
                'question' => 'Vilket format får jag?',
                'answer' => 'Samma som din bild: JPG förblir JPG, PNG förblir PNG och WebP förblir WebP. Andra format, till exempel GIF, sparas som PNG.',
            ],
            [
                'question' => 'Laddas min bild upp?',
                'answer' => 'Nej. Storleken ändras i din webbläsare och bilden lämnar aldrig din enhet.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare kan inte öppna den här bilden. Prova en PNG-, JPG-, GIF- eller WebP-fil',
            'size_required' => 'Ange en bredd, en höjd eller båda',
            'too_large' => 'Resultatet får vara högst :max pixlar på varje sida',
            'original_size' => 'var :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Bildkonverterare',
        'title' => 'Bildkonverterare – konvertera PNG, JPG och WebP online',
        'description' => 'Konvertera bilder mellan PNG, JPG och WebP i webbläsaren: WebP till PNG, PNG till JPG, JPG till WebP och mer. Inget laddas upp.',
        'faq' => [
            [
                'question' => 'Vilka format kan jag konvertera?',
                'answer' => 'Alla bilder som din webbläsare kan öppna, bland annat PNG, JPG, GIF, WebP, SVG, BMP och AVIF, till PNG, JPG eller WebP.',
            ],
            [
                'question' => 'Vad händer med transparens?',
                'answer' => 'PNG och WebP behåller den. JPG kan inte lagra transparens, så genomskinliga områden fylls med den bakgrundsfärg du väljer.',
            ],
            [
                'question' => 'Vad ändrar Kvalitet?',
                'answer' => 'Hur hårt JPG och WebP komprimeras. Lägre kvalitet ger en mindre fil. PNG är förlustfritt, så kvalitet gäller inte för det formatet.',
            ],
            [
                'question' => 'Stöds animerade GIF-filer?',
                'answer' => 'Bara den första bildrutan konverteras.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare kan inte öppna den här bilden. Prova en PNG-, JPG-, GIF- eller WebP-fil',
            'format_unsupported' => 'din webbläsare kan inte spara det här formatet, sparades som PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Rotera och vänd bild',
        'title' => 'Rotera bild online – rotera 90° och vänd bilder',
        'description' => 'Rotera en bild 90°, 180° eller 270° och vänd den horisontellt eller vertikalt för att spegla den. Körs i webbläsaren, inget laddas upp.',
        'faq' => [
            [
                'question' => 'Varför ligger mitt foto på sidan?',
                'answer' => 'Telefoner sparar hur de hölls separat från själva bilden, och vissa appar ignorerar det. Rotera fotot här och ladda ned det så är det fixat för gott.',
            ],
            [
                'question' => 'Hur speglar jag en bild?',
                'answer' => 'Aktivera Vänd horisontellt för att byta vänster och höger, som i en spegel. Vänd vertikalt vänder den upp och ned.',
            ],
            [
                'question' => 'Försämras kvaliteten när man roterar?',
                'answer' => 'PNG-bilder behåller varje pixel. JPG och WebP sparas om med hög kvalitet, så skillnaden är mycket svår att se.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare kan inte öppna den här bilden. Prova en PNG-, JPG-, GIF- eller WebP-fil',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 till bild',
        'title' => 'Base64 till bildavkodare online',
        'description' => 'Klistra in Base64 eller en datawebbadress för att förhandsgranska bilden, se dess storlek och ladda ner den som en fil.',
        'faq' => [
            [
                'question' => 'Behöver jag prefixet data:image/...?',
                'answer' => 'Nej. Ren Base64 fungerar också. Bildtypen identifieras utifrån filens första byte.',
            ],
            [
                'question' => 'Vilka format stöds?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO och AVIF, så länge din webbläsare kan visa dem.',
            ],
        ],
        'labels' => [
            'invalid' => 'Den här Base64-koden är inte giltig',
            'not_image' => 'Den här Base64-koden innehåller ingen bild som din webbläsare kan visa',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binär till text',
        'title' => 'Binär till text och ASCII-omvandlare online',
        'description' => 'Omvandla binära, hexadecimala, oktala eller decimala ASCII-koder till text och tillbaka. Stöder UTF-8 och emojis.',
        'faq' => [
            [
                'question' => 'Vad gör decimalformatet?',
                'answer' => 'Det läser och skriver teckenkoder, till exempel 72 105 för "Hi". Det är ASCII-koder för engelsk text och Unicode-kodpunkter för allt annat.',
            ],
            [
                'question' => 'Behöver jag mellanslag mellan byte?',
                'answer' => 'Nej. En lång sekvens som 0100100001101001 delas automatiskt upp i 8-bitars byte.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" är inte giltigt för det här formatet',
            'byte_range' => '":token" är större än en byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Kryptera och dekryptera text',
        'title' => 'Kryptera och dekryptera text online med AES-256',
        'description' => 'Kryptera text med ett lösenord med AES-256-GCM och dekryptera den sedan med samma lösenord.',
        'faq' => [
            [
                'question' => 'Hur starkt är krypteringen?',
                'answer' => 'Den använder AES-256-GCM. Nyckeln skapas från ditt lösenord med PBKDF2-SHA-256 och 250 000 varv samt ett slumpmässigt salt, så ett långt lösenord är viktigast.',
            ],
            [
                'question' => 'Varför blir resultatet olika varje gång?',
                'answer' => 'Ett nytt slumpmässigt salt och IV används varje gång, så samma text krypteras aldrig till samma resultat. Alla resultat kan dekrypteras.',
            ],
            [
                'question' => 'Kan jag dekryptera text som skapats av andra verktyg?',
                'answer' => 'Endast text som skapats av det här verktyget. Andra verktyg använder andra format.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Din webbläsare stöder inte kryptering här. Använd en säker (https) sida.',
            'password_required' => 'Ange ett lösenord',
            'invalid' => 'Det här är inte text som krypterats av det här verktyget',
            'wrong_password' => 'Fel lösenord, eller så har texten ändrats',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Slumpmässig emoji-generator',
        'title' => 'Slumpmässig emoji-generator - Slumpa fram emojis',
        'description' => 'Få slumpmässiga emojis från alla kategorier eller bara ansikten, djur, mat, flaggor och mer.',
        'faq' => [
            [
                'question' => 'Är urvalet verkligen slumpmässigt?',
                'answer' => 'Ja. Den använder din webbläsares säkra slumptalsgenerator.',
            ],
            [
                'question' => 'Varför ser vissa emojis annorlunda ut?',
                'answer' => 'Varje system ritar emojis med sitt eget teckensnitt, så de ser lite olika ut på Apple, Android och Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA-kodgenerator',
        'title' => '2FA-kodgenerator – hämta 2FA-koder från en hemlig nyckel (TOTP)',
        'description' => 'Klistra in en hemlig 2FA-nyckel eller en otpauth://-länk och få den aktuella sexsiffriga tvåfaktorskoden. Koderna skapas i webbläsaren och uppdateras automatiskt.',
        'faq' => [
            [
                'question' => 'Skickas min hemliga 2FA-nyckel någonstans?',
                'answer' => 'Nej. Koderna beräknas i din webbläsare med Web Crypto API. Din hemliga nyckel skickas aldrig till våra servrar och sparas inte.',
            ],
            [
                'question' => 'Var hittar jag min hemliga 2FA-nyckel?',
                'answer' => 'När du aktiverar tvåfaktorsautentisering visar de flesta webbplatser en QR-kod med en länk som "Kan du inte skanna den?" som visar nyckeln, en sträng med bokstäverna A–Z och siffrorna 2–7.',
            ],
            [
                'question' => 'Varför avvisas min kod?',
                'answer' => 'Koderna beror på tiden, så kontrollera att klockan på din enhet är rätt. Kontrollera även antal siffror, period och algoritm om webbplatsen använder avvikande inställningar.',
            ],
            [
                'question' => 'Kan jag använda den för flera konton?',
                'answer' => 'Ja. Skriv varje hemlig nyckel eller otpauth://-länk på en egen rad så ser du alla koder samtidigt.',
            ],
            [
                'question' => 'Ska jag använda detta i stället för en autentiseringsapp?',
                'answer' => 'Använd den för att testa en hemlig nyckel, konfigurera ett konto eller hämta en kod när du inte har telefonen till hands. För dagliga inloggningar bör du förvara dina nycklar i en autentiseringsapp eller en lösenordshanterare.',
            ],
        ],
        'labels' => [
            'empty' => 'Klistra in en hemlig 2FA-nyckel eller en otpauth://-länk till vänster för att se koden.',
            'next' => 'Nästa:',
            'refreshes' => 'Ny kod om :seconds sekunder',
            'invalid_secret' => 'Ogiltig hemlig 2FA-nyckel: :value. Använd bokstäverna A–Z och siffrorna 2–7.',
            'invalid_uri' => 'Den här otpauth://-länken kunde inte läsas.',
            'hotp_unsupported' => 'Endast tidsbaserade koder (otpauth://totp) stöds.',
            'needs_https' => 'Din webbläsare tillåter bara det här verktyget på en säker sida (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR-kodsgenerator',
        'title' => 'Gratis QR-kodsgenerator – skapa QR-koder som SVG eller PNG',
        'description' => 'Förvandla en länk, text, Wi-Fi-inloggning eller kontaktkort till en QR-kod. Välj färger, storlek och felkorrigering och ladda sedan ner den som SVG eller PNG. Ingen registrering, ingen vattenstämpel.',
        'faq' => [
            [
                'question' => 'Upphör de här QR-koderna att fungera?',
                'answer' => 'Nej. Texten lagras i själva QR-koden, inte på en server, så den fungerar så länge innehållet är giltigt. Det finns ingen spårande omdirigering som kan stängas av.',
            ],
            [
                'question' => 'Ska jag ladda ner SVG eller PNG?',
                'answer' => 'SVG är en vektorbild som förblir skarp i alla storlekar, så den passar bäst för tryck och designverktyg. PNG är en pixelbild som fungerar överallt, till exempel i dokument, chattar och på webbplatser.',
            ],
            [
                'question' => 'Vilken nivå av felkorrigering ska jag välja?',
                'answer' => 'Medel passar de flesta ändamål. Välj Hög om koden ska skrivas ut i litet format, kan bli smutsig eller ska ha en logotyp över sig. Låg ger den minsta koden för lång text som visas på en skärm.',
            ],
            [
                'question' => 'Hur mycket text ryms i en QR-kod?',
                'answer' => 'Upp till 2 953 byte text på nivån Låg, eller 7 089 siffror. Ju mer du lägger in, desto tätare blir koden och desto svårare är den att skanna, så håll länkarna korta.',
            ],
            [
                'question' => 'Kan jag ändra färgerna?',
                'answer' => 'Ja. Ange valfria HEX-färger, men behåll en mörk kod mot en ljus bakgrund med stark kontrast. Många skannrar kan inte läsa ljusa koder på mörk bakgrund.',
            ],
            [
                'question' => 'Skickas min text någonstans?',
                'answer' => 'Nej. QR-koden skapas i din webbläsare, så texten, inklusive Wi-Fi-lösenord, når aldrig våra servrar.',
            ],
            [
                'question' => 'Kan jag lägga till min logotyp?',
                'answer' => 'Ja. Klicka på Öppna fil bredvid Logotyp och välj en bild. Den placeras i mitten av koden, och koden växlar till Hög felkorrigering så att den fortfarande går att skanna. Håll logotypens storlek på 30 % eller mindre och testa koden med din mobil.',
            ],
        ],
        'labels' => [
            'details' => 'Version :version · :modules × :modules moduler',
            'too_long' => 'Texten är för lång för en QR-kod. På den här nivån av felkorrigering är gränsen :limit byte. Korta ned texten eller välj en lägre nivå.',
            'invalid_color' => '":value" är inte en giltig färg. Använd en HEX-kod som #000000.',
            'logo_level' => 'Hög felkorrigering (logotyp)',
            'invalid_logo' => 'Logotypen måste vara en bildfil, till exempel PNG, JPG eller SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Bank QR Generator',
        'title' => 'Vietnam Bank QR Generator – skapa en QR-kod för banköverföring (statisk eller dynamisk)',
        'description' => 'Skapa en QR-kod för banköverföring som alla vietnamesiska bankappar kan skanna. Välj bank, ange kontonummer och lägg till belopp och meddelande för en dynamisk QR-kod.',
        'faq' => [
            [
                'question' => 'Vad är skillnaden mellan en statisk och en dynamisk QR-kod?',
                'answer' => 'En statisk QR-kod innehåller bara din bank och ditt kontonummer, så betalaren anger beloppet själv. Skriv ut den en gång och använd den för alla betalningar. En dynamisk QR-kod innehåller även beloppet, så betalaren behöver bara bekräfta överföringen. Skapa en ny kod för varje beställning eller faktura.',
            ],
            [
                'question' => 'Vilka appar kan skanna den?',
                'answer' => 'Alla bankappar i Vietnam som stöder NAPAS 247-överföringar, bland andra Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB och VPBank, samt plånboksappar som MoMo och ZaloPay.',
            ],
            [
                'question' => 'Går en dynamisk QR-kod ut?',
                'answer' => 'Nej. "Dynamisk" betyder här att koden innehåller beloppet, inte att den lagras online. Uppgifterna finns i själva koden, så den fungerar så länge kontot är öppet.',
            ],
            [
                'question' => 'Varför tas accenterna bort från mitt överföringsmeddelande?',
                'answer' => 'Banker godtar bara bokstäver utan accenter, siffror och mellanslag i ett överföringsmeddelande, så "Thanh toán" blir "Thanh toan". Meddelandet kan vara upp till 50 tecken långt.',
            ],
            [
                'question' => 'Måste jag ange kontoinnehavarens namn?',
                'answer' => 'Nej. Betalarens bankapp slår upp namnet utifrån bank och kontonummer och visar det innan överföringen bekräftas, så att betalaren kan kontrollera det.',
            ],
            [
                'question' => 'Skickas min bankinformation någonstans?',
                'answer' => 'Nej. QR-koden skapas i din webbläsare, så ditt kontonummer, belopp och meddelande når aldrig våra servrar.',
            ],
            [
                'question' => 'Vad används transaktions-ID:t till?',
                'answer' => 'Använd det för ett order-, faktura- eller bokningsnummer så att du kan para ihop varje betalning. Det sparas i referensfältet i QR-koden och läggs även först i överföringsmeddelandet, eftersom de flesta banker bara visar meddelandet på kontoutdraget. Använd endast bokstäver och siffror, upp till 25 tecken.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Ditt kontonummer i bankappen, utan mellanslag. Inte ditt kortnummer.',
            'hint_type_static' => 'Innehåller bara ditt konto. Betalaren anger beloppet, så du kan skriva ut koden en gång och använda den igen.',
            'hint_type_dynamic' => 'Innehåller beloppet, så betalaren behöver bara bekräfta. Skapa en ny kod för varje betalning.',
            'hint_transaction_id' => 'Ett order- eller fakturanummer för att para ihop betalningen. Det läggs först i överföringsmeddelandet.',
            'hint_note' => 'Visas i överföringen. Accenter tas bort automatiskt.',
            'placeholder_account' => 't.ex. 0123456789',
            'placeholder_amount' => 't.ex. 250000',
            'placeholder_transaction_id' => 't.ex. DH1024',
            'placeholder_note' => 't.ex. Betalning för beställning',
            'any_amount' => 'Belopp anges av betalaren',
            'invalid_account' => 'Ange ett giltigt kontonummer: upp till 19 bokstäver eller siffror.',
            'invalid_bank' => 'Välj en bank från listan.',
            'invalid_amount' => 'Ange ett belopp för en dynamisk QR-kod, eller välj Statisk så att betalaren anger det.',
            'note_too_long' => 'Transaktions-ID och överföringsmeddelande får tillsammans vara högst :max tecken.',
            'invalid_transaction_id' => 'Transaktions-ID får bara innehålla bokstäver och siffror, upp till :max tecken.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Siffror till ord',
        'title' => 'Omvandlare från siffror till ord online',
        'description' => 'Skriv ut tal i ord på engelska, spanska, vietnamesiska eller japanska, även med decimaler.',
        'faq' => [
            [
                'question' => 'Hur stort tal kan den skriva ut?',
                'answer' => 'Upp till 30 siffror, med valfritt antal decimaler.',
            ],
            [
                'question' => 'Hur läses decimaler?',
                'answer' => 'Siffra för siffra efter decimaltecknet, till exempel "tre komma ett fyra" för 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'too_large' => 'Tal kan ha högst :digits siffror',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML-validerare',
        'title' => 'TOML-validerare online - kontrollera TOML-syntax',
        'description' => 'Kontrollera TOML-filer som Cargo.toml eller pyproject.toml för syntaxfel, med exakt rad och kolumn.',
        'faq' => [
            [
                'question' => 'Vilken TOML-version stöds?',
                'answer' => 'TOML 1.0, den aktuella versionen som används av Cargo, Poetry, uv och de flesta andra verktyg.',
            ],
            [
                'question' => 'Laddas min fil upp?',
                'answer' => 'Nej. Filen tolkas i din webbläsare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig TOML',
            'location' => 'rad :line, kolumn :column',
            'valid' => 'Giltig TOML.',
            'summary' => ':tables tabeller och :keys nycklar.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript-validerare',
        'title' => 'JavaScript-validerare online - kontrollera JS-syntax',
        'description' => 'Hitta syntaxfel i JavaScript med exakt rad och kolumn. Din kod tolkas bara, den körs aldrig.',
        'faq' => [
            [
                'question' => 'Körs min kod?',
                'answer' => 'Nej. Den tolkas bara med tolken acorn, så inget i den körs.',
            ],
            [
                'question' => 'Letar den efter buggar eller stil?',
                'answer' => 'Nej. Den kontrollerar bara syntax: parenteser, kommatecken, nyckelord med mera. En linter som ESLint hittar buggar och stilproblem.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltigt JavaScript',
            'location' => 'rad :line, kolumn :column',
            'valid' => 'Inga syntaxfel hittades.',
            'summary' => 'Tolkad som :type med :statements satser på toppnivå.',
            'module' => 'en modul',
            'script' => 'ett skript',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua-formaterare',
        'title' => 'Lua-formaterare och beautifier online',
        'description' => 'Formatera Lua-kod med jämn indrag och mellanslag. Använder StyLua, den populära Lua-formateraren.',
        'faq' => [
            [
                'question' => 'Vilka Lua-versioner stöds?',
                'answer' => 'Lua 5.1 till 5.4 och Luau (Roblox).',
            ],
            [
                'question' => 'Laddas min kod upp?',
                'answer' => 'Nej. StyLua körs i din webbläsare som WebAssembly, så koden stannar på din enhet.',
            ],
        ],
        'labels' => [
            'invalid' => 'Kunde inte formatera Lua',
            'location' => 'rad :line, kolumn :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON till JSONL-konverterare',
        'title' => 'JSON till JSONL (JSON Lines) konverterare online',
        'description' => 'Gör om en JSON-array till JSON Lines, ett objekt per rad, eller gör om JSONL tillbaka till en JSON-array.',
        'faq' => [
            [
                'question' => 'Vad är JSONL?',
                'answer' => 'JSON Lines är ett textformat med ett JSON-värde per rad. Det används för loggar, dataexporter och maskininlärningsdataset eftersom det kan läsas rad för rad.',
            ],
            [
                'question' => 'Vad händer om min JSON inte är en array?',
                'answer' => 'Ett enskilt objekt blir en enda rad.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig JSON',
            'location' => 'rad :line, kolumn :column',
            'invalid_line' => 'Ogiltig JSON på rad :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML till JSON-konverterare',
        'title' => 'TOML till JSON-konverterare online',
        'description' => 'Konvertera TOML-konfigurationsfiler till JSON. Tabeller, arrayer av tabeller och datum stöds.',
        'faq' => [
            [
                'question' => 'Hur konverteras TOML-datum?',
                'answer' => 'Datum och tider blir ISO 8601-strängar, eftersom JSON saknar en datumtyp.',
            ],
            [
                'question' => 'Laddas min fil upp?',
                'answer' => 'Nej. Konverteringen körs i din webbläsare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig TOML',
            'location' => 'rad :line, kolumn :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON till TOML-konverterare',
        'title' => 'JSON till TOML-konverterare online',
        'description' => 'Konvertera JSON till TOML för konfigurationsfiler. Kapslade objekt blir tabeller.',
        'faq' => [
            [
                'question' => 'Vad händer med null-värden?',
                'answer' => 'TOML har ingen null, så nycklar med null-värden utelämnas.',
            ],
            [
                'question' => 'Varför måste JSON vara ett objekt?',
                'answer' => 'Ett TOML-dokument är alltid en tabell med nycklar, så den översta nivån i JSON måste vara ett objekt, inte en array eller ett enskilt värde.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig JSON',
            'location' => 'rad :line, kolumn :column',
            'needs_object' => 'Den översta nivån måste vara ett JSON-objekt, till exempel {"name": "app"}.',
            'cannot_convert' => 'Kan inte konverteras till TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML till JSX-konverterare',
        'title' => 'HTML till JSX-konverterare för React',
        'description' => 'Konvertera HTML till JSX för React: className, htmlFor, style-objekt, camelCase-attribut och självstängande taggar.',
        'faq' => [
            [
                'question' => 'Vad ändrar den?',
                'answer' => 'class blir className, for blir htmlFor, inline-stilar blir objekt, attribut som tabindex blir camelCase, tomma taggar görs självstängande och kommentarer blir JSX-kommentarer.',
            ],
            [
                'question' => 'Körs HTML-koden?',
                'answer' => 'Nej. Den tolkas i en inert mall, så skript och händelsehanterare körs aldrig.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generator för Markdown-tabeller',
        'title' => 'Generator för Markdown-tabeller från Excel eller CSV',
        'description' => 'Klistra in celler från Excel, Google Kalkylark eller CSV och få en snyggt justerad Markdown-tabell.',
        'faq' => [
            [
                'question' => 'Var fungerar tabellen?',
                'answer' => 'På GitHub, GitLab, Notion, Obsidian och överallt som stödjer tabeller i GitHub-flavored Markdown.',
            ],
            [
                'question' => 'Vad händer med tecknet | i mina celler?',
                'answer' => 'Det escapas som \\| så att det inte bryter tabellen.',
            ],
        ],
        'labels' => [
            'empty' => 'Inga rader hittades',
            'column' => 'Kolumn :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generator för LaTeX-tabeller',
        'title' => 'Generator för LaTeX-tabeller från Excel eller CSV',
        'description' => 'Klistra in celler från ett kalkylblad eller CSV och få en LaTeX-tabular där specialtecken är escapade.',
        'faq' => [
            [
                'question' => 'Hanteras specialtecken?',
                'answer' => 'Ja. Tecken som &, %, $, # och _ escapas så att tabellen kompileras.',
            ],
            [
                'question' => 'Kan jag ta bort kanterna?',
                'answer' => 'Ja. Stäng av Kanter för en ren tabell med en linje under rubriken.',
            ],
        ],
        'labels' => [
            'empty' => 'Inga rader hittades',
            'caption' => 'Tabellbildtext',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Omvandlare från tum till pixlar',
        'title' => 'Omvandlare från tum till pixlar (och pixlar till tum)',
        'description' => 'Konvertera tum till pixlar och tillbaka med valfri DPI, för skärmar, utskrift och bildstorlekar.',
        'faq' => [
            [
                'question' => 'Vilken DPI ska jag använda?',
                'answer' => '96 för CSS och de flesta skärmar, 72 för äldre Mac och vissa designverktyg, och 300 för utskrift.',
            ],
            [
                'question' => 'Kan jag konvertera många värden?',
                'answer' => 'Ja. Skriv ett värde per rad.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI måste vara större än 0',
            'invalid' => 'Inte ett tal: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Omvandlare för romerska siffror',
        'title' => 'Omvandlare för romerska siffror och datum till romerska siffror för tatueringar',
        'description' => 'Konvertera tal till romerska siffror och tillbaka, och omvandla datum till romerska siffror för tatueringar och gravyrer.',
        'faq' => [
            [
                'question' => 'Hur skriver jag ett datum med romerska siffror?',
                'answer' => 'Skriv det med punkter, snedstreck eller bindestreck, till exempel 12.25.2020. Varje del konverteras och avgränsarna behålls: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Vad är det största talet?',
                'answer' => '3999 (MMMCMXCIX), det största talet i standardiserade romerska siffror.',
            ],
        ],
        'labels' => [
            'range' => '“:value” ligger utanför intervallet. Romerska siffror går från 1 till 3999.',
            'invalid' => 'Varken ett tal eller en romersk siffra: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Uppspelningshastighetskalkylator',
        'title' => 'Uppspelningshastighetskalkylator för videor och poddar',
        'description' => 'Ta reda på hur lång tid en video, kurs eller podcast tar vid 1,25×, 1,5×, 2× eller någon annan hastighet.',
        'faq' => [
            [
                'question' => 'Vilka tidsformat kan jag ange?',
                'answer' => '1:23:45, 23:45, ett antal sekunder eller 1h 20m 30s.',
            ],
            [
                'question' => 'Kan jag summera en spellista?',
                'answer' => 'Ange en längd per rad för att se varje längd vid den nya hastigheten.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte en giltig längd: :value',
            'saves' => 'sparar :time',
            'adds' => 'lägger till :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON-multiradssträng',
        'title' => 'JSON-omvandlare för flerradiga strängar – escapa text för JSON',
        'description' => 'Gör flerradig text till en JSON-sträng med \\n och escapade citattecken, eller omvandla en JSON-sträng tillbaka till text.',
        'faq' => [
            [
                'question' => 'Varför kan JSON-strängar inte gå över flera rader?',
                'answer' => 'JSON tillåter inte råa radbrytningar i strängar. De måste skrivas som \\n och citattecken som \\".',
            ],
            [
                'question' => 'Kan jag konvertera tillbaka?',
                'answer' => 'Ja. Välj Avkoda eller tryck på Byt för att omvandla en JSON-sträng tillbaka till vanlig text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Det här är inte en giltig JSON-sträng',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Flerrad till enrad',
        'title' => 'Omvandlare från flera rader till en rad – slå ihop rader online',
        'description' => 'Slå ihop flera rader till en rad med ett mellanslag, ett kommatecken eller valfri avskiljare.',
        'faq' => [
            [
                'question' => 'Kan jag skapa en kommaseparerad lista?',
                'answer' => 'Ja. Välj Komma eller Komma + mellanslag som avskiljare.',
            ],
            [
                'question' => 'Vad gör Trimma rader?',
                'answer' => 'Det tar bort mellanslag i början och slutet av varje rad och tar bort tomma rader.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generator för små texter',
        'title' => 'Generator för små texter – ᴛɪɴʏ Text, upphöjd och nedsänkt',
        'description' => 'Skapa liten text med kapitäler samt upphöjda och nedsänkta bokstäver som du kan klistra in var som helst.',
        'faq' => [
            [
                'question' => 'Varför förblir vissa bokstäver normala?',
                'answer' => 'Unicode har inte en liten version av varje bokstav, särskilt inte för nedsänkt text. Dessa bokstäver behålls som de är.',
            ],
            [
                'question' => 'Var kan jag använda den?',
                'answer' => 'I bios på sociala medier, användarnamn, chattar och dokument. Det är vanlig Unicode-text, inte ett typsnitt.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kapitäler',
            'superscript' => 'Upphöjd',
            'subscript' => 'Nedsänkt',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generator för vertikal text',
        'title' => 'Generator för vertikal text – skriv text uppifrån och ner',
        'description' => 'Skriv text vertikalt, uppifrån och ner. Varje rad blir en kolumn, från vänster till höger eller från höger till vänster.',
        'faq' => [
            [
                'question' => 'Hur gör jag flera kolumner?',
                'answer' => 'Skriv varje kolumn på en egen inmatningsrad.',
            ],
            [
                'question' => 'Fungerar det med japanska och kinesiska?',
                'answer' => 'Ja. Välj Höger till vänster för den traditionella vertikala layouten.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch-textgenerator',
        'title' => 'Glitch-textgenerator – Kusligt Zalgo-text',
        'description' => 'Förvandla text till kuslig glitch-text (Zalgo) med staplade Unicode-märken. Kopiera och klistra in den var som helst.',
        'faq' => [
            [
                'question' => 'Hur fungerar glitch-text?',
                'answer' => 'Unicode-kombineringstecken läggs ovanför, genom och under varje bokstav. De staplas och flödar över raderna intill.',
            ],
            [
                'question' => 'Visas den överallt?',
                'answer' => 'De flesta appar visar den, men vissa webbplatser begränsar eller tar bort kombineringstecken. Använd Låg intensitet för bästa resultat.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Läsbarhetspoäng',
        'title' => 'Flesch-Kincaid-årskurs och läsbarhetskalkylator',
        'description' => 'Få fram Flesch Reading Ease-poängen och Flesch-Kincaid-årskursen för engelsk text.',
        'faq' => [
            [
                'question' => 'Vad är en bra poäng?',
                'answer' => 'För allmänna läsare bör du sikta på en Reading Ease på 60 eller mer, eller en årskurs på 8 eller lägre.',
            ],
            [
                'question' => 'Fungerar det på andra språk?',
                'answer' => 'Formlerna togs fram för engelska. Resultat för andra språk är inte tillförlitliga.',
            ],
        ],
        'labels' => [
            'no_words' => 'Ange lite engelsk text',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid-årskurs',
            'sentences' => 'Meningar',
            'words' => 'Ord',
            'syllables' => 'Stavelser',
            'words_per_sentence' => 'Ord per mening',
            'syllables_per_word' => 'Stavelser per ord',
            'very_easy' => 'Mycket lätt',
            'easy' => 'Lätt',
            'fairly_easy' => 'Ganska lätt',
            'standard' => 'Klar engelska',
            'fairly_difficult' => 'Ganska svår',
            'difficult' => 'Svår',
            'very_difficult' => 'Mycket svår',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Slumpmässig färggenerator',
        'title' => 'Slumpmässig färggenerator – HEX, RGB & HSL',
        'description' => 'Generera slumpmässiga färger som HEX, RGB eller HSL, utifrån valfri färg eller bara pastell-, livfulla eller mörka toner.',
        'faq' => [
            [
                'question' => 'Hur väljs färgerna?',
                'answer' => 'Nyans, mättnad och ljushet väljs slumpmässigt inom intervallet för den ton du väljer.',
            ],
            [
                'question' => 'Kan jag kopiera en färg?',
                'answer' => 'Ja. Klicka på en färgruta för att kopiera dess värde.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator för minnesvärda lösenord',
        'title' => 'Generator för minnesvärda lösenord – Slumpmässiga lösenfraser',
        'description' => 'Skapa starka lösenord av slumpmässiga ord som är lätta att komma ihåg och skriva.',
        'faq' => [
            [
                'question' => 'Är dessa lösenord säkra?',
                'answer' => 'Ja, om de är tillräckligt långa. Varje ord ger cirka 8,8 bitar slumpmässighet; 5 ord med en siffra ger cirka 51 bitar. Använd 6 eller fler ord för viktiga konton.',
            ],
            [
                'question' => 'Skickas lösenorden någonstans?',
                'answer' => 'Nej. De skapas i din webbläsare med dess säkra slumptalsgenerator.',
            ],
        ],
        'labels' => [
            'strength' => 'Varje lösenord har cirka :bits bitar slumpmässighet.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generator för användarnamn',
        'title' => 'Slumpmässig generator för användarnamn till spel och Twitch',
        'description' => 'Skapa unika användarnamn för spel, Twitch, sociala medier eller testkonton.',
        'faq' => [
            [
                'question' => 'Hur skapas namnen?',
                'answer' => 'Ett slumpmässigt adjektiv och substantiv kombineras, med en valfri siffra för att göra dem mer unika.',
            ],
            [
                'question' => 'Är dessa namn lediga?',
                'answer' => 'De är slumpmässiga, så kontrollera på den webbplats du vill använda.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generator för ja eller nej',
        'title' => 'Generator för ja eller nej – Slumpmässig beslutsfattare',
        'description' => 'Kan du inte bestämma dig? Få ett slumpmässigt ja- eller nejsvar, med "kanske" som alternativ.',
        'faq' => [
            [
                'question' => 'Är svaret verkligen slumpmässigt?',
                'answer' => 'Ja. Varje svar har lika stor chans att väljas med din webbläsares säkra slumptalsgenerator.',
            ],
            [
                'question' => 'Kan den säga kanske?',
                'answer' => 'Ja. Aktivera Inkludera "Kanske".',
            ],
        ],
        'labels' => [
            'yes' => 'Ja',
            'no' => 'Nej',
            'maybe' => 'Kanske',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generator för sanning eller konsekvens',
        'title' => 'Generator för sanning eller konsekvens – Slumpmässiga frågor och utmaningar',
        'description' => 'Få slumpmässiga sanningsfrågor och utmaningar till fester och spelkvällar. Lämpligt för hela familjen.',
        'faq' => [
            [
                'question' => 'Är frågorna lämpliga för hela familjen?',
                'answer' => 'Ja. Alla frågor och utmaningar passar vänner och familj.',
            ],
            [
                'question' => 'På vilket språk är frågorna?',
                'answer' => 'Frågorna och utmaningarna är på engelska.',
            ],
        ],
        'labels' => [
            'truth' => 'Sanning',
            'dare' => 'Konsekvens',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Slumpmässig tungvrickare',
        'title' => 'Generator för slumpmässiga tungvrickare',
        'description' => 'Få en slumpmässig klassisk engelsk tungvrickare för att öva uttal eller utmana vänner.',
        'faq' => [
            [
                'question' => 'Hur ska jag använda dem?',
                'answer' => 'Säg var och en tre gånger, snabbare varje gång. De är utmärkta för talövningar och som uppvärmning inför föredrag.',
            ],
            [
                'question' => 'På vilket språk är de?',
                'answer' => 'De är klassiska engelska tungvridare.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Slumpmässig ordspelsgenerator',
        'title' => 'Slumpmässig ordspelsgenerator – engelska ordspråk',
        'description' => 'Få ett slumpmässigt traditionellt engelskt ordspråk som inspiration, lärdomar eller skrivuppslag.',
        'faq' => [
            [
                'question' => 'Var kommer ordspråken ifrån?',
                'answer' => 'De är välkända traditionella engelska talesätt.',
            ],
            [
                'question' => 'Kan jag få ett till?',
                'answer' => 'Ja. Klicka på Generera för ett nytt ordspråk.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Slumpmässig frågesportsgenerator',
        'title' => 'Slumpmässiga quizfrågor med svar',
        'description' => 'Få slumpmässiga allmänbildningsfrågor med svar till quiz och spelkvällar.',
        'faq' => [
            [
                'question' => 'Vilka ämnen täcks?',
                'answer' => 'Vetenskap, geografi, natur, människokroppen, siffror med mera.',
            ],
            [
                'question' => 'Vilket språk är frågorna på?',
                'answer' => 'Frågorna är på engelska.',
            ],
        ],
        'labels' => [
            'question' => 'Fråga',
            'answer' => 'Svar',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Slumpmässig ordgenerator',
        'title' => 'Slumpmässig ordgenerator – substantiv, franska och spanska ord',
        'description' => 'Få slumpmässiga engelska substantiv, adjektiv eller verb, eller franska och spanska ord med deras betydelse.',
        'faq' => [
            [
                'question' => 'Vad kan jag använda slumpmässiga ord till?',
                'answer' => 'Ritövningar, skrividéer, ordlekar, namn och språkövning.',
            ],
            [
                'question' => 'Har de franska och spanska orden översättningar?',
                'answer' => 'Ja. Varje ord visar sin engelska betydelse inom parentes.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Slumpmässig japansk namngenerator',
        'title' => 'Slumpmässiga japanska namn med kanji',
        'description' => 'Få slumpmässiga japanska namn i kanji med deras romaji-läsning, baserade på vanliga efternamn och förnamn.',
        'faq' => [
            [
                'question' => 'Är detta riktiga japanska namn?',
                'answer' => 'Ja. De kombinerar vanliga japanska efternamn och populära förnamn.',
            ],
            [
                'question' => 'Varför står efternamnet först?',
                'answer' => 'På japanska kommer efternamnet först. Romajin inom parentes använder ordningen förnamn först, vilket är vanligt på engelska.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasynamngenerator',
        'title' => 'Fantasynamngenerator – dvärg-, trollkarls-, vampyr- och D&D-namn',
        'description' => 'Skapa namn till fantasykaraktärer: alver, dvärgar, trollkarlar, vampyrer, drakfödda, tieflingar, gudar med mera.',
        'faq' => [
            [
                'question' => 'Är namnen unika?',
                'answer' => 'De är uppbyggda av stavelser och titlar, så du får många nya kombinationer.',
            ],
            [
                'question' => 'Kan jag använda dem i mitt spel eller i min bok?',
                'answer' => 'Ja. Namnen är genererade, så använd dem precis som du vill.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Platsnamnsgenerator',
        'title' => 'Generator för fantasistäder, kungarikens och skolnamn',
        'description' => 'Generera namn på städer, kungariken, sevärdheter, magiskolor och skolor, samt idéer till berättelsers miljöer.',
        'faq' => [
            [
                'question' => 'Vad är en berättelsemiljö?',
                'answer' => 'En enradig idé om var en berättelse utspelar sig, till exempel en svävande stad där det inte har regnat på hundra år.',
            ],
            [
                'question' => 'Kan jag använda namnen i mitt spel eller min bok?',
                'answer' => 'Ja. Namnen är genererade, så du får använda dem precis hur du vill.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Boktitelgenerator',
        'title' => 'Boktitelgenerator - Fantasy, deckare, romantik och science fiction',
        'description' => 'Få idéer till boktitlar för berättelser inom fantasy, deckare, romantik, science fiction och thriller.',
        'faq' => [
            [
                'question' => 'Är dessa titlar från riktiga böcker?',
                'answer' => 'Nej. De är skapade utifrån mallar, även om en kort titel av en slump kan råka matcha en befintlig bok.',
            ],
            [
                'question' => 'Kan jag välja genre?',
                'answer' => 'Ja, eller välj Alla för en blandning.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Maskeradkostymgenerator',
        'title' => 'Slumpmässig idégenerator för maskeradkostymer',
        'description' => 'Få slumpmässiga idéer till maskeradkostymer för en person eller en hel grupp.',
        'faq' => [
            [
                'question' => 'Vilken sorts idéer ger den?',
                'answer' => 'En twist plus en klassisk figur, till exempel en discovampyr eller en sömnig mumie.',
            ],
            [
                'question' => 'Har den gruppkostymer?',
                'answer' => 'Ja. Slå på Gruppkostym för idéer till vänner och familjer.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Slumpmässig sportgenerator',
        'title' => 'Slumpmässig sportgenerator',
        'description' => 'Välj slumpmässiga sporter till lekar, idrottslektioner, ritövningar eller för att prova något nytt.',
        'faq' => [
            [
                'question' => 'Hur många sporter finns det?',
                'answer' => 'Över 60, från bågskytte till yoga.',
            ],
            [
                'question' => 'Kan den välja utan upprepningar?',
                'answer' => 'Ja. Varje lista upprepar aldrig en sport.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Längdomvandlare',
        'title' => 'Längdomvandlare: Meter, fot, tum, miles och mer',
        'description' => 'Omvandla mellan metriska och brittiska/amerikanska längdenheter: millimeter, centimeter, meter, kilometer, tum, fot, yard, miles och nautiska mil.',
        'faq' => [
            [
                'question' => 'Hur många centimeter är det i en tum?',
                'answer' => 'Exakt 2,54. En tum har sedan 1959 definierats som 25,4 mm.',
            ],
            [
                'question' => 'Kan jag blanda enheter i en lista?',
                'answer' => 'Ja. Lägg till en enhet efter ett tal, till exempel 6 ft eller 12 in, så omvandlas den raden från den enheten.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att omvandla från och till',
        ],
    ],

    'weight-converter' => [
        'name' => 'Viktomvandlare',
        'title' => 'Viktomvandlare: Kilogram, pund, uns, stone och mer',
        'description' => 'Omvandla vikt och massa mellan gram, kilogram, ton, uns, pund, stone, US- och UK-ton samt karat.',
        'faq' => [
            [
                'question' => 'Hur många pund är det i ett kilogram?',
                'answer' => 'Ungefär 2,2046. Ett pund är exakt 0,45359237 kg.',
            ],
            [
                'question' => 'Vad är skillnaden mellan ett amerikanskt ton och ett brittiskt ton?',
                'answer' => 'Ett amerikanskt (short) ton är 2 000 lb, ungefär 907 kg. Ett brittiskt (long) ton är 2 240 lb, ungefär 1 016 kg. Ett metriskt ton är 1 000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att konvertera från och till',
        ],
    ],

    'volume-converter' => [
        'name' => 'Volymomvandlare',
        'title' => 'Volymomvandlare: liter, gallon, koppar, fluid ounces och mer',
        'description' => 'Omvandla flytande och matvolymer mellan milliliter, liter, kubikmeter, tesked, matsked, koppar, pint, quart och amerikanska eller brittiska gallon.',
        'faq' => [
            [
                'question' => 'Är amerikanska och brittiska gallon samma sak?',
                'answer' => 'Nej. En amerikansk gallon är ungefär 3,785 L och en brittisk (imperial) gallon är ungefär 4,546 L. Pint och fluid ounces skiljer sig också åt, så välj rätt enhet.',
            ],
            [
                'question' => 'Vilken kopp används?',
                'answer' => 'Den amerikanska standardkoppen, 1/16 av en amerikansk gallon, ungefär 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att konvertera från och till',
        ],
    ],

    'area-converter' => [
        'name' => 'Areaomvandlare',
        'title' => 'Areaomvandlare: kvadratmeter, kvadratfot, acre, hektar och mer',
        'description' => 'Omvandla area mellan kvadratmillimeter, kvadratcentimeter, kvadratmeter och kvadratkilometer, hektar, kvadratumar, kvadratfot, kvadratyard och kvadratmile samt acre.',
        'faq' => [
            [
                'question' => 'Hur många kvadratfot finns det i en kvadratmeter?',
                'answer' => 'Ungefär 10,764.',
            ],
            [
                'question' => 'Hur stor är en acre?',
                'answer' => '43 560 kvadratfot, ungefär 4 047 m² eller 0,405 hektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att konvertera från och till',
        ],
    ],

    'time-converter' => [
        'name' => 'Tidsomvandlare',
        'title' => 'Tidsenhetsomvandlare: sekunder, minuter, timmar, dagar, år och mer',
        'description' => 'Omvandla tidslångder mellan nanosekunder, millisekunder, sekunder, minuter, timmar, dagar, veckor, månader, år, decennier och århundraden.',
        'faq' => [
            [
                'question' => 'Hur lång är en månad eller ett år här?',
                'answer' => 'Ett genomsnittligt gregorianskt år på 365,2425 dagar, och en månad som är en tolftedel av det, ungefär 30,44 dagar. Använd dagar för exakta kalenderperioder.',
            ],
            [
                'question' => 'Kan jag omvandla en tidsstämpel till ett datum?',
                'answer' => 'Använd Unix-tidsstämpelkonverteraren för det. Det här verktyget omvandlar tidslängder.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att konvertera från och till',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Temperaturomvandlare',
        'title' => 'Temperaturomvandlare: Celsius, Fahrenheit, Kelvin och Rankine',
        'description' => 'Omvandla temperaturer mellan Celsius, Fahrenheit, Kelvin och Rankine.',
        'faq' => [
            [
                'question' => 'Vilken formel gäller för att omvandla Celsius till Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Till exempel är 20 °C lika med 68 °F.',
            ],
            [
                'question' => 'Kan jag omvandla negativa temperaturer?',
                'answer' => 'Ja. Skriv ett minustecken, till exempel -40. Vid -40 möts Celsius- och Fahrenheitskalorna.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att omvandla från och till',
        ],
    ],

    'speed-converter' => [
        'name' => 'Hastighetsomvandlare',
        'title' => 'Hastighetsomvandlare: km/h, mph, m/s, knop och Mach',
        'description' => 'Omvandla hastighet mellan meter per sekund, kilometer per timme, miles per timme, knop, fot per sekund och Mach.',
        'faq' => [
            [
                'question' => 'Hur omvandlar jag km/h till mph?',
                'answer' => 'Dela med 1,609344. Till exempel är 100 km/h ungefär 62,14 mph.',
            ],
            [
                'question' => 'Vilken hastighet är Mach 1 här?',
                'answer' => '343 m/s, ljudets hastighet i torr luft vid 20 °C. Det verkliga värdet varierar med temperatur och höjd.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att omvandla från och till',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Omvandlare för datalagring',
        'title' => 'Omvandlare för datalagring: byte, KB, MB, GB, TB och GiB',
        'description' => 'Omvandla storlek på filer och diskar mellan bit, byte, kilobyte, megabyte, gigabyte och terabyte samt deras binära varianter KiB, MiB, GiB och TiB.',
        'faq' => [
            [
                'question' => 'Varför visar min 1 TB-disk ungefär 931 GB?',
                'answer' => 'Diskтillverkare använder decimalenheter (1 TB = 10¹² byte) och många system visar binära enheter (1 TiB = 2⁴⁰ byte). 1 TB är ungefär 0,909 TiB, vilket visas som "931 GB".',
            ],
            [
                'question' => 'Vad är skillnaden mellan b och B?',
                'answer' => 'Ett gemener b är en bit och ett versal B är en byte, vilket är 8 bitar. Nätverkshastigheter anges vanligtvis i bitar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inte ett tal: :value',
            'invalid_unit' => 'Okänd enhet: :value',
            'unknown_unit' => 'Välj en enhet att omvandla från och till',
        ],
    ],

    'currency-converter' => [
        'name' => 'Valutaomvandlare',
        'title' => 'Valutaomvandlare: USD, EUR, GBP, JPY, VND och 60 valutor',
        'description' => 'Räkna om pengar mellan 60 valutor, bland annat amerikansk dollar, euro, pund, yen och vietnamesisk dong, med växelkurser som uppdateras dagligen.',
        'faq' => [
            [
                'question' => 'Hur ofta uppdateras växelkurserna?',
                'answer' => 'En gång om dagen. Det är mittkurser mellan köp- och säljpris, så din bank eller ditt kort kan använda en något annan kurs.',
            ],
            [
                'question' => 'Kan jag dela en omräkning?',
                'answer' => 'Ja. Sidans adress innehåller belopp och valutor, så du kan bokmärka den eller skicka länken.',
            ],
        ],
        'labels' => [
            'amount' => 'Belopp',
            'rate_updated' => 'Mittkurs · uppdaterad :date',
            'common_amounts' => 'Vanliga belopp',
            'other_currencies' => 'I andra valutor',
            'invalid' => 'Inte ett belopp: :value',
            'rates_unavailable' => 'Växelkurserna kunde inte läsas in. Kontrollera anslutningen och försök igen.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy-avgiftskalkylator',
        'title' => 'Etsy-avgiftskalkylator – Etsy-avgifter, vinst och break even-pris',
        'description' => 'Beräkna Etsys avgifter för annonsering, transaktioner, betalhantering och Offsite Ads, och se din vinst och marginal på varje försäljning.',
        'faq' => [
            [
                'question' => 'Vilka avgifter tar Etsy per försäljning?',
                'answer' => 'En listningsavgift på 0,20 $, en transaktionsavgift på 6,5 % på varupriset plus frakt, samt en betalhanteringsavgift, som i USA är 3 % + 0,25 $. Offsite Ads lägger till 12 % eller 15 % när en annons ger försäljningen.',
            ],
            [
                'question' => 'Vad ska jag ange som mina kostnader?',
                'answer' => 'Allt som varan kostar dig: material, förpackning och den porto du betalar. Lämna frakt eller kostnader på 0 om de inte är aktuella.',
            ],
            [
                'question' => 'Vad är break even-priset?',
                'answer' => 'Det lägsta varupris där försäljningen täcker alla Etsy-avgifter och dina kostnader, så att din vinst blir noll.',
            ],
            [
                'question' => 'Är avgifterna alltid exakta?',
                'answer' => 'De följer Etsys publicerade standardavgifter. Vissa länder lägger till en regulatorisk driftavgift eller valutaväxlingsavgift, och moms ingår inte, så kontrollera ditt Etsy-betalkonto för det slutliga beloppet.',
            ],
        ],
        'fields' => [
            'price' => 'Varupris',
            'shipping' => 'Debiterad frakt',
            'costs' => 'Dina kostnader',
        ],
        'labels' => [
            'order_total' => 'Ordersumma',
            'total_fees' => 'Totala avgifter',
            'of_order' => ':percent av ordern',
            'costs' => 'Dina kostnader',
            'profit' => 'Vinst',
            'margin' => 'Marginal',
            'break_even' => 'Break even-pris',
            'break_even_hint' => 'Lägsta pris utan förlust',
            'listing_fee' => 'Listningsavgift',
            'transaction_fee' => 'Transaktionsavgift',
            'processing_fee' => 'Betalhantering',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify-avgiftskalkylator',
        'title' => 'Shopify-avgiftskalkylator – transaktionsavgifter och vinst per order',
        'description' => 'Beräkna kortavgifter för Shopify Payments och transaktionsavgifter för tredjepartsleverantörer på planerna Basic, Grow och Advanced, och se din vinst per order.',
        'faq' => [
            [
                'question' => 'Hur mycket tar Shopify per försäljning?',
                'answer' => 'Med Shopify Payments i USA kostar onlinekortbetalningar 2,9 % + 0,30 $ på Basic, 2,7 % + 0,30 $ på Grow och 2,5 % + 0,30 $ på Advanced.',
            ],
            [
                'question' => 'Vad är transaktionsavgiften för tredjepartsleverantörer?',
                'answer' => 'Om du använder en annan betalleverantör som PayPal tar Shopify 2 % på Basic, 1 % på Grow och 0,6 % på Advanced, utöver leverantörens egen avgift.',
            ],
            [
                'question' => 'Ingår månadspriset för planen?',
                'answer' => 'Nej. Kalkylatorn visar avgifterna på varje order. Dela månadspriset för din plan med ditt antal ordrar för att se kostnaden per order.',
            ],
        ],
        'fields' => [
            'price' => 'Varupris',
            'shipping' => 'Debiterad frakt',
            'costs' => 'Dina kostnader',
        ],
        'labels' => [
            'order_total' => 'Ordersumma',
            'total_fees' => 'Totala avgifter',
            'of_order' => ':percent av beställningen',
            'costs' => 'Dina kostnader',
            'profit' => 'Vinst',
            'margin' => 'Marginal',
            'break_even' => 'Break even-pris',
            'break_even_hint' => 'Lägsta pris utan förlust',
            'card_fee' => 'Kortavgift',
            'third_party_fee' => 'Avgift från tredje part',
            'paypal_fee' => 'PayPal-avgift',
            'gateway_note' => 'Din betalningsleverantörs egna avgifter ingår inte.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay-avgiftskalkylator',
        'title' => 'eBay-avgiftskalkylator – slutvärdesavgifter och vinst',
        'description' => 'Beräkna eBays slutvärdesavgifter, avgiften per beställning och kostnader för Promoted Listings, och se din vinst och ditt break even-pris.',
        'faq' => [
            [
                'question' => 'Hur hög är eBays slutvärdesavgift?',
                'answer' => 'För de flesta kategorier i USA är den 13,6 % av det totala belopp som köparen betalar, upp till 7 500 USD, och 2,35 % över det. Vissa kategorier har andra procentsatser, så du kan ändra satsen.',
            ],
            [
                'question' => 'Vad är avgiften per beställning?',
                'answer' => '0,30 USD för beställningar på 10 USD eller mindre och 0,40 USD för större beställningar.',
            ],
            [
                'question' => 'Hur räknas Promoted Listings?',
                'answer' => 'Ange din annonssats. Kalkylatorn tar ut den på beställningens totalbelopp, vilket är hur en annonserad försäljning faktureras.',
            ],
            [
                'question' => 'Ingår moms?',
                'answer' => 'Nej. eBay tar också ut slutvärdesavgiften på den försäljningsskatt som eBay samlar in, så din faktiska avgift kan vara något högre.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelpris',
            'shipping' => 'Debiterad frakt',
            'costs' => 'Dina kostnader',
        ],
        'labels' => [
            'order_total' => 'Beställningens totalbelopp',
            'total_fees' => 'Totala avgifter',
            'of_order' => ':percent av beställningen',
            'costs' => 'Dina kostnader',
            'profit' => 'Vinst',
            'margin' => 'Marginal',
            'break_even' => 'Break even-pris',
            'break_even_hint' => 'Lägsta pris utan förlust',
            'final_value_fee' => 'Slutvärdesavgift',
            'per_order_fee' => 'Avgift per beställning',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal-avgiftskalkylator',
        'title' => 'PayPal-avgiftskalkylator – avgifter och hur mycket du ska begära',
        'description' => 'Se hur mycket PayPal tar av en betalning, eller hur mycket du ska begära för att få ett exakt belopp efter avgifter.',
        'faq' => [
            [
                'question' => 'Hur mycket tar PayPal i avgift?',
                'answer' => 'I USA kostar betalningar via PayPal Checkout 3,49 % + 0,49 USD, kortbetalningar 2,99 % + 0,49 USD och betalningar för varor och tjänster 2,99 %. Internationella betalningar lägger på 1,5 %.',
            ],
            [
                'question' => 'Hur får jag ett exakt belopp?',
                'answer' => 'Välj "Belopp att begära" och ange vad du vill få. Kalkylatorn räknar ut vilket belopp du ska begära för att få det efter avgifter.',
            ],
            [
                'question' => 'Vilken betalningstyp ska jag välja?',
                'answer' => 'PayPal Checkout för betalningar via en PayPal-knapp på din webbplats, kortbetalning för kort som betalas via PayPal, och varor och tjänster för betalningar som skickas till dig från ett PayPal-konto.',
            ],
        ],
        'fields' => [
            'amount' => 'Betalningsbelopp',
            'target' => 'Belopp du vill få',
        ],
        'labels' => [
            'payment' => 'Betalning',
            'fee' => 'PayPal-avgift',
            'you_receive' => 'Du får',
            'request' => 'Belopp att begära',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Vinstmarginalkalkylator',
        'title' => 'Vinstmarginalkalkylator - marginal, pålägg och försäljningspris',
        'description' => 'Beräkna vinst, marginal och pålägg utifrån kostnad och pris, eller ta fram försäljningspriset för en målmarginal eller ett målpålägg.',
        'faq' => [
            [
                'question' => 'Vad är skillnaden mellan marginal och pålägg?',
                'answer' => 'Marginal är vinsten som andel av försäljningspriset. Pålägg är vinsten som andel av kostnaden. En vara som kostar 40 USD och säljs för 100 USD har 60 % marginal och 150 % pålägg.',
            ],
            [
                'question' => 'Hur tar jag fram priset för en målmarginal?',
                'answer' => 'Välj "Pris från marginal" och ange kostnaden och den marginal du vill ha. Priset är kostnad ÷ (1 − marginal).',
            ],
            [
                'question' => 'Varför kan marginalen inte vara 100 %?',
                'answer' => 'En marginal på 100 % betyder att varan inte kostar något, så inget pris kan nå dit utifrån en verklig kostnad.',
            ],
        ],
        'fields' => [
            'cost' => 'Kostnad',
            'price' => 'Försäljningspris',
            'margin' => 'Målmarginal',
            'markup' => 'Målpålägg',
        ],
        'labels' => [
            'margin_too_high' => 'Marginalen måste vara under 100 %',
            'cost' => 'Kostnad',
            'price' => 'Pris',
            'profit' => 'Vinst',
            'margin' => 'Marginal',
            'markup' => 'Pålägg',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Låneberäkning',
        'title' => 'Låneberäkning - Månadsbetalning, ränta och återbetalningstid',
        'description' => 'Beräkna månadsbetalning, total ränta och total kostnad för ett lån, och se hur extra inbetalningar förkortar lånetiden.',
        'faq' => [
            [
                'question' => 'Hur beräknas månadsbetalningen?',
                'answer' => 'Den använder standardformeln för annuitetslån: betalning = P × r ÷ (1 − (1 + r)^−n), där P är lånebeloppet, r månadsräntan (årsränta ÷ 12) och n antalet månader.',
            ],
            [
                'question' => 'Vad gör en extra månadsbetalning?',
                'answer' => 'Varje extra belopp går direkt till amorteringen, så det bildas mindre ränta varje månad. Lånet blir avbetalt snabbare och kostar mindre totalt.',
            ],
            [
                'question' => 'Ingår avgifter, försäkring eller skatter?',
                'answer' => 'Nej. Beräkningen omfattar amortering och ränta med fast ränta. Lägg till eventuella låneavgifter, försäkringar eller fastighetsskatt separat.',
            ],
            [
                'question' => 'Vad händer om räntan är 0 %?',
                'answer' => 'Lånebeloppet delas helt enkelt med antalet månader och ingen ränta tas ut.',
            ],
        ],
        'fields' => [
            'amount' => 'Lånebelopp',
            'rate' => 'Årsränta',
            'term_years' => 'Lånetid (år)',
            'term_months' => 'Lånetid (månader)',
            'extra' => 'Extra månadsbetalning',
        ],
        'labels' => [
            'term_required' => 'Ange en lånetid på minst 1 månad',
            'term_too_long' => 'Lånetiden får vara högst 100 år',
            'monthly_payment' => 'Månadsbetalning',
            'includes_extra' => 'Inkluderar :amount extra',
            'total_interest' => 'Total ränta',
            'of_total' => 'Utgör :percent av det totala beloppet',
            'interest_saved' => 'Spar :amount i ränta',
            'total_paid' => 'Totalt betalat',
            'payoff_time' => 'Återbetalningstid',
            'payments' => 'Antal månadsbetalningar: :count',
            'time_saved' => 'Klart :time tidigare',
            'principal' => 'Lånebelopp',
            'interest' => 'Ränta',
            'note' => 'Förutsätter fast ränta, månatliga betalningar och inga avgifter.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Bolånekalkylator',
        'title' => 'Bolånekalkylator - Månadsbetalning inklusive skatt och försäkring',
        'description' => 'Beräkna din månatliga bolånebetalning utifrån bostadspris, kontantinsats, ränta och löptid, inklusive fastighetsskatt, försäkring och avgift till bostadsrättsförening.',
        'faq' => [
            [
                'question' => 'Vad ingår i månadsbetalningen?',
                'answer' => 'Amortering och ränta på lånet, plus en tolftedel av den årliga fastighetsskatten och hemförsäkringen, plus eventuell månadsavgift till bostadsrättsförening.',
            ],
            [
                'question' => 'Hur stor kontantinsats behöver jag?',
                'answer' => 'Det beror på långivaren och typen av lån. 20 % är vanligt eftersom det oftast undviker privat bolåneförsäkring (PMI), men många lån godkänner mindre.',
            ],
            [
                'question' => 'Ingår PMI?',
                'answer' => 'Nej. Om din kontantinsats är under 20 % kan långivaren lägga till PMI. Lägg till den årliga kostnaden i fältet för hemförsäkring för att ta med den.',
            ],
            [
                'question' => 'Fungerar den för bolån med rörlig ränta?',
                'answer' => 'Den förutsätter en fast ränta under hela löptiden. För ett bolån med rörlig ränta visas endast betalningen för den aktuella räntan.',
            ],
        ],
        'fields' => [
            'price' => 'Bostadspris',
            'down_payment' => 'Kontantinsats',
            'rate' => 'Årlig ränta',
            'term_years' => 'Låneperiod (år)',
            'property_tax' => 'Fastighetsskatt per år',
            'insurance' => 'Hemförsäkring per år',
            'hoa' => 'Bostadsrättsavgift per månad',
        ],
        'labels' => [
            'down_payment_too_high' => 'Kontantinsatsen kan vara högst 100 %',
            'term_required' => 'Ange en låneperiod på minst 1 år',
            'monthly_payment' => 'Månadsbetalning',
            'principal_interest' => 'Amortering och ränta',
            'of_payment' => 'Andel av betalningen: :percent',
            'loan_amount' => 'Lånebelopp',
            'down_payment_amount' => 'Kontantinsats: :amount',
            'total_interest' => 'Total ränta',
            'over_term' => 'Över :count månatliga betalningar',
            'property_tax' => 'Fastighetsskatt',
            'insurance' => 'Hemförsäkring',
            'hoa' => 'Bostadsrättsavgift',
            'taxes_fees' => 'Skatter, försäkring och avgifter',
            'note' => 'Förutsätter en fast ränta. Bolånegaranti (PMI) och kostnader vid köpet ingår inte.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Ränta på ränta-kalkylator',
        'title' => 'Ränta på ränta-kalkylator – spar- och investeringstillväxt',
        'description' => 'Se hur ett startbelopp och månadssparande växer med ränta på ränta, med årlig, kvartalsvis, månatlig eller daglig kapitalisering.',
        'faq' => [
            [
                'question' => 'Vad är ränta på ränta?',
                'answer' => 'Ränta som läggs till ditt saldo och sedan själv ger ränta. Med tiden växer räntan på räntan snabbare än insättningarna.',
            ],
            [
                'question' => 'Vad ändrar kapitaliseringsfrekvensen?',
                'answer' => 'Hur ofta räntan läggs till. Ju oftare den läggs till, desto mer får du vid samma ränta: 7 % med månatlig kapitalisering motsvarar en effektiv årsränta på 7,23 %.',
            ],
            [
                'question' => 'När läggs insättningarna till?',
                'answer' => 'I slutet av varje månad. Varje insättning ger sedan ränta under de månader som återstår.',
            ],
            [
                'question' => 'Ingår skatt eller inflation?',
                'answer' => 'Nej. Resultatet är saldot före skatt, avgifter och inflation.',
            ],
        ],
        'fields' => [
            'principal' => 'Startbelopp',
            'contribution' => 'Månatligt sparande',
            'rate' => 'Årlig ränta',
            'years' => 'År',
        ],
        'labels' => [
            'years_too_long' => 'Ange högst 100 år',
            'final_balance' => 'Slutsaldo',
            'interest_earned' => 'Intjänad ränta',
            'of_balance' => 'Du har :percent av slutsaldot',
            'total_contributions' => 'Totala insättningar',
            'effective_rate' => 'Effektiv årsränta',
            'effective_rate_hint' => 'Ränta inklusive ränta på ränta',
            'principal' => 'Startbelopp',
            'contributions' => 'Månatliga insättningar',
            'interest' => 'Ränta',
            'note' => 'Insättningarna görs i slutet av varje månad. Skatt, avgifter och inflation ingår inte.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Sparmålskalkylator',
        'title' => 'Sparmålskalkylator - Hur mycket du ska spara varje månad',
        'description' => 'Räkna ut hur mycket du behöver spara varje månad för att nå ett sparmål till en viss tidpunkt, med hänsyn till det du redan har sparat och räntan på det.',
        'faq' => [
            [
                'question' => 'Hur beräknas den månatliga insättningen?',
                'answer' => 'Ditt nuvarande sparande växer med ränta fram till slutdatumet. Kalkylatorn räknar ut den lika stora månadsinsättning som täcker resten av målet, inklusive räntan som insättningarna ger.',
            ],
            [
                'question' => 'Vad gör jag om jag inte får någon ränta?',
                'answer' => 'Ange 0 %. Då blir månadsinsättningen beloppet som återstår delat med antalet månader.',
            ],
            [
                'question' => 'Varför är månadsinsättningen 0?',
                'answer' => 'Ditt nuvarande sparande når målet av sig självt med den ränta det ger, så inga insättningar behövs.',
            ],
        ],
        'fields' => [
            'goal' => 'Sparmål',
            'current' => 'Nuvarande sparande',
            'rate' => 'Årlig ränta',
            'years' => 'Antal år till målet',
        ],
        'labels' => [
            'years_required' => 'Ange minst 1 år',
            'years_too_long' => 'Ange högst 100 år',
            'monthly_deposit' => 'Månatlig insättning',
            'for_months' => 'Under :count månader',
            'total_deposits' => 'Totala insättningar',
            'interest_earned' => 'Intjänad ränta',
            'final_balance' => 'Slutsaldo',
            'reached_without_deposits' => 'Ditt nuvarande sparande når målet av sig självt',
            'current' => 'Nuvarande sparande',
            'deposits' => 'Månatliga insättningar',
            'interest' => 'Ränta',
            'note' => 'Räntan kapitaliseras månadsvis och insättningarna görs i slutet av varje månad.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI-kalkylator',
        'title' => 'ROI-kalkylator - Avkastning på investering och annualiserad ROI',
        'description' => 'Beräkna avkastningen på investeringen, vinsten eller förlusten och den annualiserade ROI:n utifrån investerat belopp, återfått belopp och innehavstid.',
        'faq' => [
            [
                'question' => 'Hur beräknas ROI?',
                'answer' => 'ROI = (återfått belopp − investerat belopp) ÷ investerat belopp. En investering på 10 000 som ger tillbaka 15 000 har en ROI på 50 %.',
            ],
            [
                'question' => 'Vad är annualiserad ROI?',
                'answer' => 'Den årliga tillväxttakt som ger samma resultat, även kallad CAGR: (återfått ÷ investerat)^(1 ÷ år) − 1. Med den kan du jämföra investeringar som du har haft olika länge.',
            ],
            [
                'question' => 'Kan ROI vara negativ?',
                'answer' => 'Ja. Om du får tillbaka mindre än du satte in blir ROI negativ och visar hur stor andel du förlorade.',
            ],
        ],
        'fields' => [
            'invested' => 'Investerat belopp',
            'returned' => 'Återfått belopp',
            'years' => 'Antal år innehav',
        ],
        'labels' => [
            'invested_required' => 'Ange det investerade beloppet',
            'roi' => 'ROI',
            'gain' => 'Vinst',
            'annualized_roi' => 'Årlig ROI',
            'annualized_hint' => 'Ange antal år för att se den',
            'multiple' => 'Multipel på insatt kapital',
            'returned' => 'Återfått belopp',
            'invested' => 'Investerat belopp',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtuellt piano',
        'title' => 'Virtuellt piano – spela piano online med tangentbordet',
        'description' => 'Spela piano i webbläsaren med mus, touch, datorns tangentbord eller MIDI-keyboard, och se namnet på varje ton och ackord du spelar.',
        'faq' => [
            [
                'question' => 'Vilka tangenter på datorn spelar piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L och ; spelar vita tangenter, och W, E, T, Y, U, O och P spelar svarta tangenter. Z och X flyttar en oktav ner och upp.',
            ],
            [
                'question' => 'Varför hörs vissa ackord inte från datorns tangentbord?',
                'answer' => 'Många tangentbord kan inte registrera vissa kombinationer av tre eller fler tangenter samtidigt. Touch eller ett MIDI-keyboard har ingen sådan begränsning.',
            ],
            [
                'question' => 'Kan jag ansluta ett riktigt digitalpiano?',
                'answer' => 'Ja, om det har USB- eller Bluetooth-MIDI och webbläsaren stöder Web MIDI, vilket Chrome, Edge och Firefox gör. Anslutningsknappen döljs om webbläsaren inte stöder det.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotangentbord',
            'playing' => 'Du spelar',
            'octave' => 'Datorns tangenter börjar på',
            'octave_down' => 'En oktav ner',
            'octave_up' => 'En oktav upp',
            'connect_midi' => 'Anslut MIDI-keyboard',
            'midi_connected' => 'Ansluten: :name',
            'midi_none' => 'Inget MIDI-keyboard hittades. Anslut ett så ansluts det automatiskt.',
            'midi_denied' => 'Webbläsaren blockerade MIDI-åtkomst. Tillåt det i webbplatsinställningarna och försök igen.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Pianoackord',
        'title' => 'Pianoackord – ackord, toner och omvändningar',
        'description' => 'Se vilka pianotangenter som ingår i ett ackord. Välj grundton, ackordtyp och omvändning för att få tonerna, ackordsymbolen och ljudet.',
        'faq' => [
            [
                'question' => 'Vad är en omvändning?',
                'answer' => 'Samma ackord med en annan ton underst. C-dur är C–E–G i grundläge, E–G–C i första omvändningen och G–C–E i andra omvändningen.',
            ],
            [
                'question' => 'Vad betyder snedstrecket i C/E?',
                'answer' => 'Bokstaven efter snedstrecket är den lägsta tonen. C/E är ett C-durackord med E underst, alltså första omvändningen.',
            ],
            [
                'question' => 'Varför heter en svart tangent Db i ett ackord och C♯ i ett annat?',
                'answer' => 'Det är samma tangent. Namnet beror på ackordet, eftersom varje ton i ackordet har sin egen bokstav. Verktyget väljer det grundtonsnamn som kräver färst kors och b.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotangentbord',
            'inversion_missing' => 'Det här ackordet har ingen tredje omvändning här, så andra omvändningen visas.',
            'play_chord' => 'Spela ackord',
            'play_notes' => 'En ton i taget',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Pianoskalor',
        'title' => 'Pianoskalor – skalor, toner och fingersättning',
        'description' => 'Se tangenter, toner och fingersiffror för dur-, moll-, pentatoniska, blues- och kyrkotonarter på piano, och lyssna på hur varje skala låter.',
        'faq' => [
            [
                'question' => 'Vad betyder fingersiffrorna?',
                'answer' => 'Båda händerna räknas från tummen: 1 är tummen, 2 pekfingret, 3 långfingret, 4 ringfingret och 5 lillfingret.',
            ],
            [
                'question' => 'Är det här den enda rätta fingersättningen?',
                'answer' => 'Nej. Det är en vanligt lärd fingersättning för en oktav uppåt; spela den baklänges för att gå ner. Lärare och böcker skiljer sig åt för vissa skalor, och längre löpningar ändrar fingret på översta tonen.',
            ],
            [
                'question' => 'Vad är skillnaden mellan mollskalorna?',
                'answer' => 'Naturlig moll använder tonerna i tonartens förtecken. Harmonisk moll höjer den sjunde tonen. Melodisk moll höjer den sjätte och sjunde; traditionellt spelas den så uppåt och som naturlig moll nedåt. Här spelas den likadant åt båda håll.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianoklaviatur',
            'notes' => 'Toner',
            'degrees' => 'Tonsteg',
            'finger_numbers' => '1 är tummen och 5 är lillfingret.',
            'no_fingering' => 'Fingersättning visas för durskalan, den naturliga mollskalan och den harmoniska mollskalan.',
            'play_scale' => 'Spela skala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Pianotonträning',
        'title' => 'Pianotonträning – öva på att läsa noter',
        'description' => 'Lär dig läsa pianonoter. Se en not i G-nyckel eller F-nyckel, tryck på rätt tangent och följ din träffsäkerhet och din svit.',
        'faq' => [
            [
                'question' => 'Hur räknas poängen?',
                'answer' => 'Bara ditt första försök för varje not räknas. Att använda en ledtråd räknas som ett fel, och att hoppa över en not ändrar inte poängen.',
            ],
            [
                'question' => 'Spelar oktaven roll?',
                'answer' => 'Ja. Varje plats i notsystemet motsvarar exakt en tangent, så rätt tonnamn i en annan oktav räknas som fel. Varje C på klaviaturen är markerat så att du lättare hittar rätt.',
            ],
            [
                'question' => 'Kan jag svara på mitt eget piano?',
                'answer' => 'Ja, med ett digitalpiano som är anslutet via MIDI i en webbläsare som stöder det, till exempel Chrome, Edge eller Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianoklaviatur',
            'staff' => 'Notsystem med en not att läsa',
            'prompt' => 'Vilken tangent är den här noten?',
            'correct_answer' => 'Rätt, det är :note',
            'wrong_answer' => 'Det var :note. Försök igen.',
            'score' => 'Första försöket',
            'accuracy' => 'Träffsäkerhet',
            'streak' => 'Svit',
            'best_streak' => 'Bästa svit',
            'hint' => 'Visa tangent',
            'skip' => 'Hoppa över',
            'reset' => 'Börja om',
            'connect_midi' => 'Anslut MIDI-keyboard',
            'midi_connected' => 'Ansluten: :name',
            'midi_none' => 'Inget MIDI-keyboard hittades. Anslut ett så kopplas det upp automatiskt.',
            'midi_denied' => 'Webbläsaren blockerade MIDI-åtkomst. Tillåt det i webbplatsens inställningar och försök igen.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Online-metronom – gratis BPM-klick med tap tempo',
        'description' => 'Håll jämn takt med en online-metronom från 30 till 250 BPM, med betonad första taktslag, underdelningar och tap tempo.',
        'faq' => [
            [
                'question' => 'Vad betyder BPM?',
                'answer' => 'Slag per minut (beats per minute). Vid 60 BPM kommer ett slag varje sekund och vid 120 BPM två.',
            ],
            [
                'question' => 'Hur tar jag reda på tempot i en låt?',
                'answer' => 'Tryck på Tap på varje taktslag. Efter några tryck visar metronomen medeltempot. Vänta två sekunder för att börja om.',
            ],
            [
                'question' => 'Vilket tempo ska jag öva i?',
                'answer' => 'Börja i en hastighet där du inte gör några misstag, även om den känns långsam. Öka med 2 till 5 BPM när du kan spela passagen rent flera gånger i rad.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM långsammare',
            'faster' => '1 BPM snabbare',
            'start' => 'Starta',
            'stop' => 'Stoppa',
            'tap' => 'Tappa tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Procenträknare',
        'title' => 'Procenträknare - Procent av, ökning och rabatt',
        'description' => 'Räkna ut hur många procent ett tal är av ett annat, procentuell förändring eller ett pris efter rabatt eller påslag.',
        'faq' => [
            [
                'question' => 'Hur beräknar jag procent av ett tal?',
                'answer' => 'Multiplicera talet med procentsatsen och dividera med 100. 20 % av 150 är 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Hur beräknar jag en procentuell ökning?',
                'answer' => 'Subtrahera det gamla talet från det nya, dividera med det gamla talet och multiplicera med 100. Från 80 till 100 är (100 − 80) ÷ 80 × 100 = 25 %.',
            ],
            [
                'question' => 'Varför hamnar man inte på ursprungsvärdet efter en ökning på 20 % följt av en minskning på 20 %?',
                'answer' => 'Varje procentsats räknas från ett olika tal. 100 plus 20 % är 120, och 20 % av 120 är 24, så du hamnar på 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Procent',
            'number' => 'Tal',
            'part' => 'Del',
            'whole' => 'Helhet',
            'from_value' => 'Gammalt tal',
            'to_value' => 'Nytt tal',
        ],
        'labels' => [
            'result' => 'Resultat',
            'remaining' => 'Återstår',
            'increase' => 'Ökning',
            'decrease' => 'Minskning',
            'difference' => 'Skillnad',
            'added' => 'Tillagt',
            'saved' => 'Avdraget',
            'percent' => 'Procent',
            'number' => 'Tal',
            'part' => 'Del',
            'whole' => 'Helhet',
            'from_value' => 'Gammalt tal',
            'to_value' => 'Nytt tal',
            'formula' => 'Formel',
            'whole_required' => 'Helheten kan inte vara 0',
            'from_required' => 'Det gamla talet kan inte vara 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Åldersräknare',
        'title' => 'Åldersräknare - Exakt ålder i år, månader och dagar',
        'description' => 'Ta reda på din exakta ålder i år, månader och dagar utifrån ditt födelsedatum, plus hur många dagar du har levt och hur lång tid det är till nästa födelsedag.',
        'faq' => [
            [
                'question' => 'Hur beräknas åldern?',
                'answer' => 'Den räknar först hela år sedan födelsedatumet, sedan hela månader och sedan de dagar som blir över. Hänsyn tas till skottår och månadernas olika längd.',
            ],
            [
                'question' => 'Kan jag se min ålder ett annat datum?',
                'answer' => 'Ja. Ändra det andra datumet till valfri dag efter födelsedatumet, i det förflutna eller i framtiden.',
            ],
            [
                'question' => 'Vad gäller om jag är född den 29 februari?',
                'answer' => 'Under år utan 29 februari räknar den här räknaren din födelsedag som den 28 februari.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Födelsedatum',
            'on_date' => 'Ålder vid detta datum',
        ],
        'labels' => [
            'age' => 'Ålder',
            'next_birthday' => 'Tid till nästa födelsedag',
            'born_on' => 'Född den',
            'total_months' => 'Totalt antal månader',
            'total_weeks' => 'Totalt antal veckor',
            'total_days' => 'Totalt antal dagar',
            'total_hours' => 'Totalt antal timmar',
            'next_age' => 'Ålder på nästa födelsedag',
            'date_required' => 'Ange båda datumen',
            'birth_after' => 'Födelsedatumet måste ligga före det andra datumet',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI-kalkylator',
        'title' => 'BMI-kalkylator - Body Mass Index i kg eller lb',
        'description' => 'Beräkna ditt BMI (body mass index) utifrån längd och vikt, se vilken kategori du hamnar i och hitta normalviktsintervallet för din längd.',
        'faq' => [
            [
                'question' => 'Hur beräknas BMI?',
                'answer' => 'BMI är din vikt i kilogram delad med din längd i meter i kvadrat. Vid 65 kg och 1,70 m blir det 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Vilka kategorier ska jag välja?',
                'answer' => 'WHO:s kategorier används internationellt. I kategorierna för Asien och Stillahavsregionen börjar övervikt vid 23 och fetma vid 25, eftersom hälsorisker uppstår vid lägre BMI hos många asiatiska befolkningsgrupper.',
            ],
            [
                'question' => 'Är BMI exakt för alla?',
                'answer' => 'Nej. BMI kan inte skilja muskler från fett, så det kan ge en missvisande bild för idrottare och äldre. Det är inte avsett för graviditet, och barn behöver tillväxtkurvor för sin ålder och sitt kön. En läkare kan bedöma din hälsa på ett korrekt sätt.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Längd (cm)',
            'weight_kg' => 'Vikt (kg)',
            'height_ft' => 'Längd (fot)',
            'height_in' => 'Längd (tum)',
            'weight_lb' => 'Vikt (pund)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Normalviktsintervall',
            'for_your_height' => 'för din längd',
            'underweight' => 'Undervikt',
            'healthy' => 'Normalvikt',
            'overweight' => 'Övervikt',
            'obese' => 'Fetma',
            'size_required' => 'Ange din längd och vikt',
            'height_unlikely' => 'Kontrollera längden. Den ska vara mellan 50 och 300 cm',
            'note' => 'Endast för vuxna. BMI är ett screeningmått, inte en diagnos.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Bildbeskärare',
        'title' => 'Beskär bilder online - gratis bildbeskärning',
        'description' => 'Beskär en JPG-, PNG- eller WebP-bild genom att dra en ruta, med fasta proportioner som kvadrat, 16:9 och 4:5 eller en exakt storlek i pixlar. Körs i webbläsaren.',
        'faq' => [
            [
                'question' => 'Hur beskär jag till en exakt storlek?',
                'answer' => 'Ange bredd och höjd i pixlar och dra sedan rutan till den del du vill behålla.',
            ],
            [
                'question' => 'Försämras kvaliteten när jag beskär?',
                'answer' => 'Den del du behåller ändras inte i storlek. En PNG förblir förlustfri, medan en JPG eller WebP sparas om med hög kvalitet.',
            ],
            [
                'question' => 'Laddas min bild upp?',
                'answer' => 'Nej. Bilden beskärs i din webbläsare och lämnar aldrig din enhet.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Beskärningsområde: dra det eller flytta det med piltangenterna',
            'unsupported' => 'Webbläsaren kan inte öppna den här bilden. Prova en PNG-, JPG-, GIF- eller WebP-fil',
            'original_size' => 'var :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Lösenordsgenerator',
        'title' => 'Starka lösenord - slumpmässig och säker lösenordsgenerator',
        'description' => 'Skapa starka slumpmässiga lösenord. Välj längd och om du vill använda versaler, gemener, siffror och symboler. Skapas i din webbläsare.',
        'faq' => [
            [
                'question' => 'Hur långt bör ett lösenord vara?',
                'answer' => 'Använd minst 12 tecken, och 16 eller fler för viktiga konton. Extra längd ger mer styrka än extra symboler.',
            ],
            [
                'question' => 'Är de här lösenorden säkra att använda?',
                'answer' => 'Ja. De skapas av webbläsarens kryptografiska slumptalsgenerator och skickas eller sparas aldrig. Spara det du använder i en lösenordshanterare.',
            ],
            [
                'question' => 'Vad är tecken som liknar varandra?',
                'answer' => 'Tecken som lätt förväxlas: I, l och 1, samt O, o och 0. Utelämna dem om någon ska läsa eller skriva in lösenordet för hand.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Aktivera minst en sorts tecken',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem ipsum-generator',
        'title' => 'Lorem ipsum-generator - platshållartext',
        'description' => 'Skapa platshållartext med lorem ipsum i stycken, meningar eller ord, som ren text eller med HTML-styckestaggar.',
        'faq' => [
            [
                'question' => 'Vad är lorem ipsum?',
                'answer' => 'Blandad latin som används för att fylla en layout innan den riktiga texten är klar. Den bygger på ett verk av Cicero från 45 f.Kr.',
            ],
            [
                'question' => 'Varför inte använda riktig text?',
                'answer' => 'Läsbar text drar uppmärksamheten till sitt innehåll. Med platshållartext kan man istället bedöma layout, typsnitt och avstånd.',
            ],
            [
                'question' => 'Kan jag få det som HTML?',
                'answer' => 'Ja. Aktivera alternativet för HTML-taggar så omges varje stycke av <p>-taggar.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Textjämförelse',
        'title' => 'Textjämförelse - jämför två texter online',
        'description' => 'Jämför två texter och se vad som har lagts till, tagits bort eller ändrats, rad för rad och ord för ord. Din text stannar i webbläsaren.',
        'faq' => [
            [
                'question' => 'Vad betyder färgerna?',
                'answer' => 'Röda rader finns bara i originaltexten och gröna rader finns bara i den ändrade texten. Orden som skiljer sig inom en rad markeras tydligare.',
            ],
            [
                'question' => 'Kan jag ignorera mellanslag eller versaler?',
                'answer' => 'Ja. Aktivera Ignorera mellanslag eller Ignorera versaler, så räknas rader som bara skiljer sig på det sättet som lika.',
            ],
            [
                'question' => 'Vad får jag när jag kopierar?',
                'answer' => 'En unified diff, formatet som används av Git och patchverktyg, med − för borttagna rader och + för tillagda.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Klistra in den första versionen här',
            'placeholder_changed' => 'Klistra in den andra versionen här',
            'empty' => 'Klistra in två versioner av en text för att se skillnaderna.',
            'identical' => 'Texterna är identiska',
            'added' => 'Rader som lagts till: :count',
            'removed' => 'Rader som tagits bort: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex-testare',
        'title' => 'Regex-testare – testa reguljära uttryck online',
        'description' => 'Testa ett reguljärt uttryck mot din text. Se varje träff markerad med position och grupper, och förhandsgranska en ersättning.',
        'faq' => [
            [
                'question' => 'Vilken regex-syntax används?',
                'answer' => 'JavaScript, som körs i din webbläsare. De flesta mönster fungerar likadant i PHP, Python och Java, men vissa funktioner skiljer sig, till exempel lookbehind och namngivna grupper.',
            ],
            [
                'question' => 'Hur använder jag grupper i ersättningen?',
                'answer' => 'Skriv $1 för den första gruppen, $2 för den andra, $<name> för en namngiven grupp och $& för hela träffen.',
            ],
            [
                'question' => 'Varför står det att mitt mönster tar för lång tid?',
                'answer' => 'Nästlade upprepningar som (a+)+ kan få motorn att prova ett enormt antal kombinationer. Testet avbryts efter 2 sekunder så att sidan inte hänger sig.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 't.ex. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Klistra in texten som ska sökas igenom',
            'placeholder_replacement' => 't.ex. $1',
            'hint_pattern' => 'Utan snedstreck runt omkring. Ange flaggorna ovan.',
            'hint_replacement' => 'Valfritt. Fyll i för att se texten efter ersättning.',
            'empty' => 'Ange ett mönster för att se dess träffar.',
            'match_count' => 'Träffar: :count',
            'replaced' => 'Efter ersättning',
            'too_slow' => 'Det här mönstret tar för lång tid. Förenkla det, till exempel genom att ta bort nästlade upprepningar.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML-, CSS- och JavaScript-minifierare',
        'title' => 'HTML-, CSS- och JS-minifierare – gör koden mindre online',
        'description' => 'Ta bort kommentarer och onödiga mellanslag från HTML, CSS eller JavaScript så att sidor laddas snabbare. Koden bearbetas i din webbläsare.',
        'faq' => [
            [
                'question' => 'Ändrar minifiering hur min kod fungerar?',
                'answer' => 'Nej. Verktyget tar bara bort kommentarer och blanksteg som webbläsare ignorerar. Det byter inte namn på variabler och skriver inte om din kod.',
            ],
            [
                'question' => 'Kan jag göra minifierad kod läsbar igen?',
                'answer' => 'Ja, använd Code Beautifier för att lägga till radbrytningar och indrag igen. Kommentarer är borta för gott, så spara originalfilen.',
            ],
            [
                'question' => 'Varför blir JavaScript-resultatet större än med andra minifierare?',
                'answer' => 'Byggverktyg som Terser förkortar även variabelnamn och skriver om uttryck. Det sparar mer, men kan förstöra kod som är beroende av namn.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Det här JavaScriptet har ett syntaxfel',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML-formaterare',
        'title' => 'YAML-formaterare och validerare – åtgärda indrag online',
        'description' => 'Formatera YAML med enhetliga indrag, kontrollera om det finns fel och sortera nycklarna. Kommentarer, citattecken och siffror förblir som du skrev dem.',
        'faq' => [
            [
                'question' => 'Behålls mina kommentarer?',
                'answer' => 'Ja. Kommentarer stannar vid nyckeln eller värdet de hör till. Tomma rader tas bort.',
            ],
            [
                'question' => 'Ändrar formateringen mina värden?',
                'answer' => 'Nej. Värden som 1.10, yes och 0o14 skrivs tillbaka exakt som du skrev dem, och citerad text förblir citerad.',
            ],
            [
                'question' => 'Varför accepterar inte YAML tabbar?',
                'answer' => 'YAML-standarden tillåter bara mellanslag för indrag. Ersätt varje tabb med mellanslag och formatera sedan igen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ogiltig YAML',
            'comments_removed' => 'Kommentarerna kunde inte behållas i den här filen',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron-uttryckstolkare',
        'title' => 'Cron-uttryckstolkare – betydelse och nästa körtider',
        'description' => 'Klistra in ett cron-schema för att se vad varje fält betyder och när det körs nästa gång i din tidszon.',
        'faq' => [
            [
                'question' => 'Vad betyder de fem fälten?',
                'answer' => 'Från vänster till höger: minut, timme, dag i månaden, månad och veckodag. En asterisk betyder alla värden.',
            ],
            [
                'question' => 'Vad betyder */15?',
                'answer' => 'Var 15:e enhet, med start från det lägsta värdet. I minutfältet betyder det 0, 15, 30 och 45 minuter över hel timme.',
            ],
            [
                'question' => 'Varför körs mitt jobb på dagar jag inte väntade mig?',
                'answer' => 'Om du anger både dag i månaden och veckodag körs cron när någon av dem stämmer, inte bara när båda gör det.',
            ],
        ],
        'labels' => [
            'minute' => 'Minut',
            'hour' => 'Timme',
            'day' => 'Dag i månaden',
            'month' => 'Månad',
            'weekday' => 'Veckodag',
            'every_minute' => 'varje minut',
            'every_hour' => 'varje timme',
            'every_day' => 'varje dag',
            'every_month' => 'varje månad',
            'every_weekday' => 'varje veckodag',
            'either_day' => 'Körs när antingen dagen i månaden eller veckodagen stämmer.',
            'next_runs' => 'Nästa körningar',
            'never' => 'Det här schemat körs aldrig, eftersom datumet inte finns.',
            'five_fields' => 'Ett cron-schema kräver 5 fält: ":line"',
            'seconds_field' => 'Det här ser ut som ett schema med ett sekundfält. Ta bort det första fältet och använd 5 fält: ":line"',
            'invalid_field' => ':field: ":value" är inte giltigt',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML-entitetskodare och avkodare',
        'title' => 'HTML-entitetskodare och avkodare - Escapa HTML online',
        'description' => 'Gör om tecken som <, > och & till HTML-entiteter så att de visas som text, eller gör om entiteter till vanliga tecken igen.',
        'faq' => [
            [
                'question' => 'När behöver jag koda HTML?',
                'answer' => 'När du vill att en sida ska visa kod eller specialtecken som text. Utan kodning tolkar webbläsaren <b> som en tagg i stället för att visa den.',
            ],
            [
                'question' => 'Vilka tecken kodas alltid?',
                'answer' => 'De fem som har en betydelse i HTML: &, <, >, " och \'. Aktivera alternativet för att även koda accenter, symboler och emojis.',
            ],
            [
                'question' => 'Gör kodning användarinmatning säker?',
                'answer' => 'Det är säkert för text mellan taggar och i attribut med citattecken. Det räcker inte i skript, stilar eller länkar, så använd ramverkets egen escapning där.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Ta bort dubbletter av rader',
        'title' => 'Ta bort dubbletter av rader online - Rensa en lista',
        'description' => 'Ta bort upprepade rader från en lista och behåll den första av varje, i ursprunglig ordning. Praktiskt för e-postadresser, nyckelord och loggar.',
        'faq' => [
            [
                'question' => 'Vilken kopia av en rad behålls?',
                'answer' => 'Den första. De återstående raderna behåller samma ordning.',
            ],
            [
                'question' => 'Varför behålls två rader som ser likadana ut?',
                'answer' => 'De kan skilja sig åt i versaler eller mellanslag. Aktivera Ignorera skiftläge och Trimma rader för att behandla dem som lika.',
            ],
            [
                'question' => 'Finns det en storleksgräns?',
                'answer' => 'Det finns ingen fast gräns. Listor med hundratusentals rader fungerar på de flesta datorer, eftersom allt körs i webbläsaren.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sortera rader',
        'title' => 'Sortera rader alfabetiskt online - A till Ö, längd, slumpmässigt',
        'description' => 'Sätt en lista i alfabetisk ordning, vänd på den, sortera den efter radlängd eller blanda den slumpmässigt.',
        'faq' => [
            [
                'question' => 'Hur sorteras siffror?',
                'answer' => 'Med Sortera tal efter värde aktiverat kommer "item 2" före "item 10". Stäng av det för att jämföra siffra för siffra.',
            ],
            [
                'question' => 'Hur sorteras bokstäver med accenter?',
                'answer' => 'Enligt alfabetet för det språk du använder på webbplatsen, så bokstäver som é eller ñ hamnar där en modersmålstalare förväntar sig dem.',
            ],
            [
                'question' => 'Kan jag blanda en lista mer än en gång?',
                'answer' => 'Ja. Välj en annan ordning och sedan Blanda igen, eller redigera texten, för att få en ny slumpmässig ordning.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Snygg text-generator',
        'title' => 'Snygg text-generator - Kopiera och klistra in typsnitt',
        'description' => 'Gör om vanlig text till fetstil, kursiv, skrivstil, gotisk och andra stilar som du kan kopiera till bios, inlägg och chattar i sociala medier.',
        'faq' => [
            [
                'question' => 'Är det här riktiga typsnitt?',
                'answer' => 'Nej. Det är särskilda Unicode-tecken som ser ut som formaterade bokstäver, så de behåller sitt utseende var du än klistrar in dem.',
            ],
            [
                'question' => 'Varför ser jag tomma rutor?',
                'answer' => 'Enheten eller appen saknar typsnitt med de tecknen. Prova en annan stil, eftersom fetstil och kursiv fungerar på flest ställen.',
            ],
            [
                'question' => 'Finns det några nackdelar?',
                'answer' => 'Skärmläsare kan hoppa över de här tecknen eller läsa upp dem ett i taget, och sökning hittar dem inte alltid. Använd dem till dekoration, inte till viktig information.',
            ],
        ],
        'labels' => [
            'bold' => 'Fet',
            'italic' => 'Kursiv',
            'bold_italic' => 'Fet kursiv',
            'sans_bold' => 'Modern fet',
            'sans_italic' => 'Modern kursiv',
            'script' => 'Skrivstil',
            'bold_script' => 'Fet skrivstil',
            'gothic' => 'Gotisk',
            'double_struck' => 'Dubbelstruken',
            'monospace' => 'Skrivmaskin',
            'circled' => 'Cirklar',
            'squared' => 'Rutor',
            'wide' => 'Bred',
            'strikethrough' => 'Genomstruken',
            'underline' => 'Understruken',
            'upside_down' => 'Upp och ner',
            'copy' => 'Kopiera',
            'copied' => 'Kopierat!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon-generator',
        'title' => 'Favicon-generator – skapa favicon.ico och appikoner från en bild',
        'description' => 'Gör om en logotyp eller ett foto till en favicon.ico och alla ikonstorlekar som en webbplats behöver, med HTML-koden för att lägga till dem.',
        'faq' => [
            [
                'question' => 'Vad ingår i nedladdningen?',
                'answer' => 'En ZIP-fil med favicon.ico (16, 32 och 48 pixlar), PNG-ikoner från 16 till 512 pixlar, en Apple touch-ikon, en webbmanifestfil och HTML-koden.',
            ],
            [
                'question' => 'Vilken bild ska jag utgå från?',
                'answer' => 'En kvadratisk bild på minst 512 × 512 pixlar med en enkel form. Små detaljer och lång text försvinner vid 16 pixlar.',
            ],
            [
                'question' => 'Varför visas min gamla favicon fortfarande?',
                'answer' => 'Webbläsare sparar favicons länge. Öppna sidan i ett privat fönster eller töm cachen för att se den nya.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Filen kunde inte läsas som en bild',
            'small_image' => 'Den här bilden är bara :size pixlar. De större ikonerna kan bli suddiga, så använd helst minst 512 × 512.',
            'html_heading' => 'Lägg till detta i <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Lyckohjul',
        'title' => 'Lyckohjul – snurra hjulet och slumpa fram ett namn',
        'description' => 'Lägg till namn eller alternativ, snurra hjulet och låt det slumpa fram ett. Perfekt för tävlingar, klassrum, spel och beslut.',
        'faq' => [
            [
                'question' => 'Är hjulet rättvist?',
                'answer' => 'Ja. Varje alternativ har samma chans vid varje snurr. Vinnaren väljs av webbläsarens säkra slumpgenerator innan hjulet börjar snurra.',
            ],
            [
                'question' => 'Kan jag ge ett alternativ större chans?',
                'answer' => 'Ja. Lägg till det på flera rader, så får varje rad sin egen del av hjulet.',
            ],
            [
                'question' => 'Hur väljer jag flera olika vinnare?',
                'answer' => 'Aktivera Ta bort vinnaren efter varje snurr så att ingen kan vinna två gånger.',
            ],
        ],
        'labels' => [
            'entry' => 'Alternativ :number',
            'entries' => 'Deltagare (en per rad)',
            'spin' => 'Snurra',
            'winner' => 'Vinnaren är',
            'history' => 'Tidigare resultat',
            'need_two' => 'Lägg till minst två alternativ för att snurra.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Tidszonsomvandlare',
        'title' => 'Tidszonsomvandlare – jämför tider runt om i världen',
        'description' => 'Konvertera datum och tid till en annan tidszon och se vad klockan är i större städer. Sommartid ingår.',
        'faq' => [
            [
                'question' => 'Tas det hänsyn till sommartid?',
                'answer' => 'Ja. Omvandlaren använder de regler som gäller i respektive stad på det datum du väljer, inte dagens regler.',
            ],
            [
                'question' => 'Vad är UTC?',
                'answer' => 'Koordinerad universell tid, standarden som alla tidszoner utgår från. UTC+7 ligger 7 timmar före.',
            ],
            [
                'question' => 'Min stad finns inte i listan. Vad ska jag välja?',
                'answer' => 'Välj en stad i samma tidszon. För de flesta länder är huvudstaden eller den största staden ett bra val.',
            ],
        ],
        'fields' => [
            'date' => 'Datum',
            'time' => 'Tid',
        ],
        'labels' => [
            'difference' => 'Tidsskillnad',
            'ahead' => ':city ligger :hours före',
            'behind' => ':city ligger :hours efter',
            'same_time' => 'Samma tid',
            'skipped' => 'Klockan ställs fram vid denna tidpunkt, så den här tiden finns inte i den första tidszonen. Nästa giltiga tid användes.',
            'date_required' => 'Ange datum och tid',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Momskalkylator',
        'title' => 'Momskalkylator – lägg till eller ta bort moms',
        'description' => 'Lägg till moms på ett pris, eller räkna ut nettopriset och momsen i ett pris som redan inkluderar moms. Fungerar med alla momssatser, även GST och sales tax.',
        'faq' => [
            [
                'question' => 'Hur tar jag bort moms från ett pris?',
                'answer' => 'Dela priset med 1 plus momssatsen. Med 20 % moms blir 120 ÷ 1,20 = 100, så momsen är 20.',
            ],
            [
                'question' => 'Varför kan jag inte bara dra bort 20 % från totalen?',
                'answer' => 'Eftersom momsen är 20 % av nettopriset, inte av totalen. 20 % av 120 är 24, men momsen i priset är bara 20.',
            ],
            [
                'question' => 'Vilken momssats ska jag använda?',
                'answer' => 'Momssatserna beror på land och produkt. Kontrollera aktuell sats hos skattemyndigheten.',
            ],
        ],
        'fields' => [
            'price' => 'Pris',
            'vat_rate' => 'Momssats',
        ],
        'labels' => [
            'net' => 'Pris utan moms',
            'vat' => 'Moms',
            'gross' => 'Pris med moms',
            'price_required' => 'Ange ett pris',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnam lönekalkylator',
        'title' => 'Vietnam: räkna om brutto till nettolön 2027',
        'description' => 'Räkna om en vietnamesisk lön från brutto till netto eller från netto till brutto, med 2027 års försäkringsavgifter, familjeavdrag och inkomstskatt.',
        'faq' => [
            [
                'question' => 'Hur beräknas nettolönen i Vietnam?',
                'answer' => 'Nettolönen är bruttolönen minus obligatoriska försäkringar (10,5 %) och inkomstskatt. Skatten tas ut på det som återstår efter försäkringar och familjeavdrag.',
            ],
            [
                'question' => 'Vilka är familjeavdragen?',
                'answer' => '15,5 miljoner VND i månaden för dig själv och 6,2 miljoner VND för varje registrerad anhörig.',
            ],
            [
                'question' => 'Vad är försäkringslön?',
                'answer' => 'Den lön som ditt företag deklarerar för socialförsäkringen. Om den är lägre än din bruttolön anger du den. Lämna 0 för att använda hela lönen.',
            ],
        ],
        'fields' => [
            'salary' => 'Månadslön (VND)',
            'dependents' => 'Antal anhöriga',
            'insurance_salary' => 'Försäkringslön (VND, 0 = hela lönen)',
        ],
        'labels' => [
            'gross' => 'Bruttolön',
            'net' => 'Nettolön',
            'insurance' => 'Försäkring',
            'social' => 'Socialförsäkring',
            'health' => 'Sjukförsäkring',
            'unemployment' => 'Arbetslöshetsförsäkring',
            'income' => 'Inkomst före skatt',
            'personal_deduction' => 'Personligt avdrag',
            'dependents_deduction' => 'Avdrag för anhöriga',
            'taxable' => 'Beskattningsbar inkomst',
            'tax' => 'Inkomstskatt',
            'note' => 'Uppskattning för skatterättsligt bosatta med ett anställningsavtal på 3 månader eller mer, enligt reglerna som gäller från och med den 1 januari 2027. Skattefria tillägg ingår inte.',
            'salary_required' => 'Ange en lön',
            'salary_too_high' => 'Lönen är för hög för att kunna beräknas',
            'insurance_too_high' => 'Försäkringslönen är för hög för den här lönen',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Dricksräknare',
        'title' => 'Dricksräknare – dela notan med dricks',
        'description' => 'Räkna ut drickset på notan och hur mycket var och en betalar när ni delar på den.',
        'faq' => [
            [
                'question' => 'Hur mycket dricks ska jag ge?',
                'answer' => 'Det beror på landet. I USA är 15 % till 20 % vanligt på restauranger, medan service i många andra länder ingår eller en liten summa räcker.',
            ],
            [
                'question' => 'Ska jag ge dricks på beloppet före eller efter moms?',
                'answer' => 'Båda går bra. Beloppet före moms är det traditionella valet och ger lite lägre dricks.',
            ],
            [
                'question' => 'Vad gör avrundning uppåt?',
                'answer' => 'Varje andel avrundas uppåt till nästa hela belopp, och mellanskillnaden läggs till drickset.',
            ],
        ],
        'fields' => [
            'bill' => 'Nota',
            'tip_percent' => 'Dricks',
            'people' => 'Antal personer',
        ],
        'labels' => [
            'per_person' => 'Var och en betalar',
            'tip' => 'Dricks',
            'bill' => 'Notan',
            'total' => 'Totalt med dricks',
            'people' => 'Antal personer',
            'tip_per_person' => 'Dricks per person',
            'bill_required' => 'Ange notans belopp',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Snittbetygsräknare (GPA)',
        'title' => 'GPA-kalkylator - betygsmedelvärde efter poäng',
        'description' => 'Beräkna ditt betygsmedelvärde från bokstavsbetyg på 4,0-skalan, eller ett viktat medelvärde av sifferbetyg på valfri skala.',
        'faq' => [
            [
                'question' => 'Hur beräknas GPA?',
                'answer' => 'Multiplicera poängen för varje betyg med kursens poäng, addera resultaten och dela med de totala poängen.',
            ],
            [
                'question' => 'Hur många poäng är varje bokstav värd?',
                'answer' => 'A är 4, B är 3, C är 2, D är 1 och F är 0. Ett plus lägger till 0,3 och ett minus drar av 0,3, men A+ räknas också som 4.',
            ],
            [
                'question' => 'Kan jag använda den för betyg av 10, 20 eller 100?',
                'answer' => 'Ja. Välj sifferbetyg och ange alla betyg på samma skala. Resultatet hamnar också på den skalan.',
            ],
        ],
        'labels' => [
            'course' => 'Kurs',
            'credits' => 'Poäng',
            'grade' => 'Betyg',
            'add' => 'Lägg till kurs',
            'remove' => 'Ta bort kurs',
            'gpa' => 'GPA',
            'average' => 'Medelvärde',
            'total_credits' => 'Totala poäng',
            'empty' => 'Välj ett betyg för minst en kurs.',
        ],
    ],

    'online-timer' => [
        'name' => 'Onlinetimer',
        'title' => 'Onlinetimer, stoppur och pomodoro - gratis med ljud',
        'description' => 'En nedräkningstimer med ljud, ett stoppur med varvtider och en pomodorotimer för fokuserat arbete, allt på en sida.',
        'faq' => [
            [
                'question' => 'Fortsätter timern att gå i en annan flik?',
                'answer' => 'Ja. Den fortsätter räkna och ringer även när du använder andra flikar, och återstående tid visas i fliktiteln. Stäng inte fliken och låt inte datorn gå i viloläge.',
            ],
            [
                'question' => 'Varför hör jag inget ljud?',
                'answer' => 'Kontrollera att Ljud är på, att fliken inte är ljudlös och att volymen är uppskruvad. På mobilen bör du även stänga av tyst läge.',
            ],
            [
                'question' => 'Vad är pomodorotekniken?',
                'answer' => 'Du arbetar i 25 minuter och vilar sedan i 5. Efter fyra pass tar du en längre paus på 15 minuter.',
            ],
        ],
        'labels' => [
            'hours' => 'Timmar',
            'minutes' => 'Minuter',
            'seconds' => 'Sekunder',
            'minutes_short' => 'min',
            'start' => 'Starta',
            'pause' => 'Pausa',
            'lap' => 'Varv',
            'skip' => 'Hoppa över',
            'finished' => 'Tiden är ute!',
            'focus' => 'Fokus',
            'short_break' => 'Kort paus',
            'long_break' => 'Lång paus',
            'sessions' => 'Genomförda sessioner',
            'lap_time' => 'Varvtid',
            'total_time' => 'Total tid',
        ],
    ],
];

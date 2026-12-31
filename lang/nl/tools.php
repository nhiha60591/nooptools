<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Validator Online',
        'description' => 'JSON opmaken, valideren, minifiëren en sorteren. Fouten tonen de exacte regel en kolom.',
        'faq' => [
            [
                'question' => 'Wordt mijn JSON naar een server verzonden?',
                'answer' => 'Nee. Opmaken en valideren gebeuren volledig in je browser.',
            ],
            [
                'question' => 'Kan ik JSON ook minifiëren?',
                'answer' => 'Ja. Zet Modus op Minify om alle witruimte te verwijderen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige JSON',
            'location' => 'regel :line, kolom :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer Online - JSON als boomstructuur bekijken',
        'description' => 'Bekijk JSON als een inklapbare boomstructuur. Zoek naar sleutels en waarden en kopieer het pad van elk knooppunt.',
        'faq' => [
            [
                'question' => 'Wordt mijn JSON naar een server verzonden?',
                'answer' => 'Nee. De JSON wordt volledig in je browser verwerkt en als boomstructuur getekend.',
            ],
            [
                'question' => 'Hoe krijg ik het pad naar een waarde?',
                'answer' => 'Klik op een rij in de boomstructuur. Het pad, zoals $.users[0].name, verschijnt onder de boom met een knop om het te kopiëren.',
            ],
            [
                'question' => 'Kan het grote bestanden openen?',
                'answer' => 'Ja. Eerst worden alleen de bovenste niveaus getekend. Diepere niveaus worden getekend zodra je ze opent, zodat grote documenten snel blijven.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige JSON',
            'location' => 'regel :line, kolom :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier Online',
        'description' => 'XML met de gekozen inspringing netjes opmaken en valideren.',
        'faq' => [
            [
                'question' => 'Valideert het mijn XML?',
                'answer' => 'Ja. De XML-parser van je browser controleert het document en meldt de eerste fout.',
            ],
            [
                'question' => 'Blijven opmerkingen en CDATA behouden?',
                'answer' => 'Ja. Opmerkingen, CDATA-secties en verwerkingsinstructies blijven ongewijzigd behouden.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier Online',
        'description' => 'SQL-query\'s opmaken voor MySQL, PostgreSQL, SQLite, SQL Server en Oracle.',
        'faq' => [
            [
                'question' => 'Welke SQL-dialecten worden ondersteund?',
                'answer' => 'Standaard SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) en Oracle PL/SQL.',
            ],
            [
                'question' => 'Wordt mijn query uitgevoerd?',
                'answer' => 'Nee. De query wordt alleen in je browser opnieuw opgemaakt en nooit uitgevoerd.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL kon niet worden opgemaakt',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML-, CSS- & JS-beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier Online',
        'description' => 'Maak geminificeerde of rommelige HTML-, CSS- en JavaScript-code leesbaar.',
        'faq' => [
            [
                'question' => 'Kan het gecomprimeerde code weer leesbaar maken?',
                'answer' => 'Ja. Plak geminificeerde code en deze wordt opnieuw ingesprongen in leesbare regels.',
            ],
            [
                'question' => 'Verandert het de werking van mijn code?',
                'answer' => 'Nee. Alleen witruimte en regeleindes veranderen.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON-, YAML-, XML- & CSV-converter',
        'title' => 'JSON naar YAML, XML, CSV of TOML converteren online',
        'description' => 'Converteer gegevens tussen JSON, YAML, XML, CSV en TOML in elke richting.',
        'faq' => [
            [
                'question' => 'Hoe worden geneste objecten naar CSV geschreven?',
                'answer' => 'Elke rij moet een object zijn. Geneste waarden worden als JSON-tekst in hun cel geschreven.',
            ],
            [
                'question' => 'Hoe wordt XML naar JSON omgezet?',
                'answer' => 'Attributen worden sleutels die beginnen met @, herhaalde elementen worden arrays en gemengde tekst komt in #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Ongeldige invoer',
            'xml_unsupported' => 'XML-invoer vereist een browser met DOMParser.',
            'csv_needs_rows' => 'CSV-uitvoer vereist een lijst met objecten, bijvoorbeeld [{"id": 1}].',
            'row' => 'rij :row',
            'toml_needs_table' => 'TOML-uitvoer vereist een JSON-object op het hoogste niveau, bijvoorbeeld {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown naar HTML',
        'title' => 'Markdown naar HTML-converter met live voorbeeld',
        'description' => 'Converteer GitHub-flavored Markdown naar HTML en bekijk het resultaat in een voorbeeld.',
        'faq' => [
            [
                'question' => 'Welke Markdown-variant wordt gebruikt?',
                'answer' => 'GitHub-flavored Markdown, inclusief tabellen, takenlijsten en codeblokken met backticks.',
            ],
            [
                'question' => 'Is het voorbeeld veilig?',
                'answer' => 'Ja. Het voorbeeld wordt getoond in een sandbox waarin scripts niet kunnen worden uitgevoerd.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML naar Markdown',
        'title' => 'HTML naar Markdown-converter online',
        'description' => 'Converteer HTML naar schone CommonMark- of GitHub-flavored Markdown in je browser.',
        'faq' => [
            [
                'question' => 'Wat is het verschil tussen CommonMark en GFM?',
                'answer' => 'CommonMark is de strikte Markdown-standaard. GitHub Flavored Markdown bouwt daarop voort met tabellen, doorhalingen en takenlijsten. In de CommonMark-modus blijven tabellen en doorhalingen behouden als HTML, wat CommonMark toestaat.',
            ],
            [
                'question' => 'Worden scripts en stijlen omgezet?',
                'answer' => 'Nee. Script-, stijl- en formulierelementen worden verwijderd, omdat Markdown er geen equivalent voor heeft.',
            ],
            [
                'question' => 'Kan ik Markdown terug naar HTML converteren?',
                'answer' => 'Ja. Gebruik de Markdown naar HTML-converter, die ook een live voorbeeld toont.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix-timestampconverter',
        'title' => 'Unix-timestamp naar datum-converter',
        'description' => 'Converteer Unix-timestamps naar datums en datums naar timestamps, in UTC en in jouw tijdzone.',
        'faq' => [
            [
                'question' => 'Seconden of milliseconden?',
                'answer' => 'Beide. Getallen met 12 of meer cijfers worden als milliseconden gelezen.',
            ],
            [
                'question' => 'Welke datumnotaties kan ik invoeren?',
                'answer' => 'ISO 8601, zoals 2026-01-31T09:00:00Z, en de meeste gangbare datumnotaties.',
            ],
        ],
        'labels' => [
            'invalid' => 'Voer een Unix-timestamp of een datum in.',
            'unix_seconds' => 'Unix-seconden',
            'unix_milliseconds' => 'Unix-milliseconden',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokaal (:zone)',
            'relative' => 'Relatief',
        ],
    ],

    'color-converter' => [
        'name' => 'Kleurconverter',
        'title' => 'Kleurconverter: HEX, RGB, HSL en OKLCH',
        'description' => 'Converteer kleuren tussen HEX, RGB, HSL en OKLCH, met transparantie.',
        'faq' => [
            [
                'question' => 'Welke invoerformaten werken?',
                'answer' => 'HEX (#rgb, #rrggbb, met alfa), rgb(), hsl() en oklch() in de moderne of de kommasyntaxis.',
            ],
            [
                'question' => 'Wat is OKLCH?',
                'answer' => 'Een kleurruimte waarin gelijke veranderingen voor het oog even groot lijken. Het wordt door alle moderne browsers ondersteund.',
            ],
        ],
        'labels' => [
            'invalid' => 'Kleur niet herkend. Gebruik HEX, rgb(), hsl() of oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Hoofdletterconverter',
        'title' => 'Hoofdletterconverter: camelCase, snake_case, kebab-case',
        'description' => 'Converteer tekst naar camelCase, PascalCase, snake_case, kebab-case, Title Case en meer.',
        'faq' => [
            [
                'question' => 'Kan ik meerdere regels tegelijk converteren?',
                'answer' => 'Ja. Elke regel wordt afzonderlijk geconverteerd.',
            ],
            [
                'question' => 'Worden afkortingen herkend?',
                'answer' => 'Ja. "getUserByID" en "HTTPResponse" worden in de juiste woorden gesplitst.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 coderen en decoderen',
        'title' => 'Base64-encoder en -decoder online',
        'description' => 'Codeer tekst naar Base64 of decodeer Base64 naar tekst, met volledige UTF-8-ondersteuning.',
        'faq' => [
            [
                'question' => 'Wat is URL-veilige Base64?',
                'answer' => 'Het gebruikt - en _ in plaats van + en / en laat de =-opvulling weg, zodat het in URL\'s past.',
            ],
            [
                'question' => 'Werkt het met emoji en accenten?',
                'answer' => 'Ja. Tekst wordt eerst als UTF-8 gecodeerd.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige Base64, of het resultaat is geen UTF-8-tekst.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL coderen en decoderen',
        'title' => 'URL-encoder en -decoder online',
        'description' => 'Codeer URL\'s en queryreekswaarden met procentcodering of decodeer ze.',
        'faq' => [
            [
                'question' => 'Onderdeel van een URL of volledige URL?',
                'answer' => 'Onderdeel van een URL codeert ook tekens zoals / ? & =. Een volledige URL behoudt ze, zodat de URL nog werkt.',
            ],
            [
                'question' => 'Wordt + gedecodeerd als spatie?',
                'answer' => 'Ja, bij het decoderen van een URL-onderdeel, zoals bij gegevens uit HTML-formulieren.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige procentcodering op regel :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT-decoder',
        'title' => 'JWT-decoder: lees JSON Web Token-claims',
        'description' => 'Decodeer een JSON Web Token om de header, payload en vervaldatum te lezen.',
        'faq' => [
            [
                'question' => 'Is het veilig om hier een token te plakken?',
                'answer' => 'De token wordt alleen in je browser gedecodeerd. Deel echter geen live productietokens.',
            ],
            [
                'question' => 'Controleert het de handtekening?',
                'answer' => 'Nee. Verifiëren vereist het geheim of de publieke sleutel, en die mogen nooit je server verlaten.',
            ],
        ],
        'labels' => [
            'invalid' => 'Een JWT bestaat uit drie delen, gescheiden door punten.',
            'invalid_part' => 'Kon de :part niet decoderen.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Tijdclaims',
            'issued_at' => 'Uitgegeven op',
            'not_before' => 'Niet geldig vóór',
            'expires_at' => 'Verloopt op',
            'expired' => 'verlopen',
            'not_expired' => 'nog geldig',
            'signature_note' => 'Handtekening niet geverifieerd: verificatie vereist het geheim of de publieke sleutel.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID & ULID-generator',
        'title' => 'UUID v4-, UUID v7- & ULID-generator',
        'description' => 'Genereer in bulk willekeurige UUID v4-waarden, op tijd gesorteerde UUID v7-waarden en ULID-waarden.',
        'faq' => [
            [
                'question' => 'Welke versie moet ik gebruiken?',
                'answer' => 'UUID v7 en ULID sorteren op aanmaaktijd, wat geschikt is voor databasesleutels. UUID v4 is volledig willekeurig.',
            ],
            [
                'question' => 'Zijn ze willekeurig genoeg?',
                'answer' => 'Ja. Ze gebruiken de cryptografisch veilige willekeurige generator van je browser.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hashgenerator',
        'title' => 'MD5, SHA-1, SHA-256 & SHA-512 hashgenerator',
        'description' => 'Genereer MD5-, SHA-1-, SHA-256-, SHA-384- en SHA-512-hashes van elke tekst.',
        'faq' => [
            [
                'question' => 'Kan ik hiermee wachtwoorden hashen?',
                'answer' => 'Sla wachtwoorden niet op als eenvoudige hashes. Gebruik in plaats daarvan bcrypt of Argon2 op je server.',
            ],
            [
                'question' => 'Is MD5 nog veilig?',
                'answer' => 'Alleen voor controlesommen. MD5 en SHA-1 zijn voor beveiligingsdoeleinden niet meer veilig.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA-hashes vereisen een beveiligde (HTTPS-)verbinding. Open deze pagina via HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Woord- & tekentellers',
        'title' => 'Woordteller & tekenteller online',
        'description' => 'Tel woorden, tekens, zinnen, alinea\'s en leestijd in elke taal.',
        'faq' => [
            [
                'question' => 'Telt het Japanse of Chinese woorden?',
                'answer' => 'Ja. Woorden worden gevonden met de taalbewuste tekstsegmentatie van je browser.',
            ],
            [
                'question' => 'Hoe wordt de leestijd berekend?',
                'answer' => 'Bij 200 woorden per minuut, naar boven afgerond.',
            ],
        ],
        'labels' => [
            'words' => 'Woorden',
            'characters' => 'Tekens',
            'characters_no_spaces' => 'Tekens zonder spaties',
            'sentences' => 'Zinnen',
            'paragraphs' => 'Alinea\'s',
            'lines' => 'Regels',
            'reading_time' => 'Leestijd',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML-viewer',
        'title' => 'XML-viewer online - Verken XML als boomstructuur',
        'description' => 'Bekijk XML als inklapbare boomstructuur met attributen, zoekfunctie en knooppaden. Kan ook opmaken en valideren.',
        'faq' => [
            [
                'question' => 'Wordt mijn XML naar een server gestuurd?',
                'answer' => 'Nee. De XML wordt in je browser verwerkt en als boomstructuur weergegeven.',
            ],
            [
                'question' => 'Hoe worden attributen weergegeven?',
                'answer' => 'Attributen verschijnen als sleutels die beginnen met @, zoals @id. Tekst die samen met kindelementen voorkomt, verschijnt als #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML-viewer',
        'title' => 'HTML-viewer online - Voorbeeld bekijken en HTML opmaken',
        'description' => 'Plak HTML om het weergegeven te zien en netjes ingesprongen te maken. Scripts worden geblokkeerd, dus het voorbeeld is veilig.',
        'faq' => [
            [
                'question' => 'Wordt JavaScript in mijn HTML uitgevoerd?',
                'answer' => 'Nee. Het voorbeeld is een afgeschermd frame waarin scripts zijn uitgeschakeld, zodat geplakte code niet kan worden uitgevoerd of deze pagina kan bereiken.',
            ],
            [
                'question' => 'Wordt mijn HTML geüpload?',
                'answer' => 'Nee. Het opmaken en het voorbeeld gebeuren allebei in je browser.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS-validator',
        'title' => 'CSS-validator online - Controleer CSS op fouten',
        'description' => 'Vind onbekende eigenschappen, ongeldige waarden, foutieve selectors en niet-gesloten accolades, met regelnummers.',
        'faq' => [
            [
                'question' => 'Hoe bepaalt de validator wat geldig is?',
                'answer' => 'Die vraagt het aan de CSS-engine van je browser. Een eigenschap of waarde die je browser niet ondersteunt, wordt gemeld, dus de resultaten volgen moderne browsers.',
            ],
            [
                'question' => 'Waarom wordt een eigenschap met een leverancierprefix gemarkeerd?',
                'answer' => 'Prefixen zoals -moz- werken maar in één browser. Als je huidige browser ze niet kent, worden ze vermeld zodat je kunt controleren of ze nog nodig zijn.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Je browser kan CSS niet controleren.',
            'missing_colon' => 'Verwacht "eigenschap: waarde", maar ":text" gevonden',
            'empty_value' => '":property" heeft geen waarde',
            'unknown_property' => 'Onbekende eigenschap ":property"',
            'unknown_vendor_property' => 'Eigenschap ":property" met leverancierprefix wordt niet ondersteund door deze browser',
            'invalid_value' => 'Ongeldige waarde voor ":property": :value',
            'unknown_at_rule' => 'Onbekende at-regel :name',
            'missing_selector' => 'Een regel mist zijn selector',
            'invalid_selector' => 'Ongeldige selector ":selector"',
            'unexpected_brace' => 'Onverwachte "}" zonder open blok',
            'unexpected_text' => 'Onverwachte tekst ":text"',
            'unclosed_block' => 'Het hier geopende blok wordt nooit gesloten',
            'valid' => 'Geen fouten gevonden.',
            'summary' => ':rules regels en :declarations declaraties gecontroleerd.',
            'found' => ':count problemen gevonden',
            'line' => 'Regel :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel naar HTML-tabel',
        'title' => 'Excel naar HTML-tabel converter online',
        'description' => 'Plak cellen uit Excel of Google Spreadsheets, of CSV, en krijg een nette HTML-tabel met live voorbeeld.',
        'faq' => [
            [
                'question' => 'Kan ik een .xlsx-bestand uploaden?',
                'answer' => 'Niet rechtstreeks. Selecteer de cellen in Excel, kopieer ze en plak ze hier. Je kunt ook een CSV-bestand openen.',
            ],
            [
                'question' => 'Worden de HTML-tekens ge-escaped?',
                'answer' => 'Ja. Tekens zoals < en & in je cellen worden ge-escaped, zodat de tabel precies toont wat je hebt geplakt.',
            ],
        ],
        'labels' => [
            'empty' => 'Geen rijen gevonden',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Getallenstelsel-omzetter',
        'title' => 'Hex naar decimaal, decimaal naar hex & binair omzetten',
        'description' => 'Zet getallen om tussen decimaal, hexadecimaal, binair en octaal. Werkt met zeer grote en negatieve getallen.',
        'faq' => [
            [
                'question' => 'Hoe weet het welk stelsel ik heb ingetypt?',
                'answer' => 'Gebruik een voorvoegsel: 0x voor hex, 0b voor binair, 0o voor octaal. Zonder voorvoegsel betekent alleen cijfers decimaal en betekenen de letters A-F hexadecimaal. Je kunt het stelsel ook kiezen bij Van.',
            ],
            [
                'question' => 'Is er een limiet voor de grootte?',
                'answer' => 'Geen praktische limiet. Getallen worden verwerkt als grote gehele getallen, dus elk cijfer blijft behouden.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen geldig getal: :value',
            'decimal' => 'Decimaal',
            'hex' => 'Hexadecimaal',
            'binary' => 'Binair',
            'octal' => 'Octaal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM naar PX-omzetter',
        'title' => 'REM naar PX & PX naar REM omzetter',
        'description' => 'Zet rem om naar px en px naar rem met elk basislettertype. Werkt met losse waarden en volledige CSS-blokken.',
        'faq' => [
            [
                'question' => 'Welke basislettergrootte moet ik gebruiken?',
                'answer' => 'Browsers gebruiken standaard 16px, dus 1rem = 16px. Pas dit aan als je site op het html-element een andere lettergrootte instelt.',
            ],
            [
                'question' => 'Kan ik CSS plakken?',
                'answer' => 'Ja. Elke rem-waarde (of px-waarde, bij omgekeerde omzetting) in de tekst wordt omgezet en de rest blijft behouden.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'De basislettergrootte moet groter zijn dan 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Kleurtinten-generator',
        'title' => 'Kleurtinten, tinten & tonen generator op basis van HEX',
        'description' => 'Maak tinten, schaduwen en tonen van elke HEX-, RGB- of HSL-kleur in stappen van 10%. Klik op een staal om het te kopiëren.',
        'faq' => [
            [
                'question' => 'Wat is het verschil tussen tinten, schaduwen en tonen?',
                'answer' => 'Een tint voegt wit toe, een schaduw voegt zwart toe en een toon voegt grijs toe. Elke rij loopt van je kleur naar de pure mix in stappen van 10%.',
            ],
            [
                'question' => 'Welke kleurformaten kan ik invoeren?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() en oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen geldige kleur. Probeer #3b82f6, rgb(59 130 246) of hsl(217 91% 60%).',
            'tints' => 'Tinten',
            'shades' => 'Schaduwen',
            'tones' => 'Tonen',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Afbeelding naar Base64',
        'title' => 'Afbeelding naar Base64-converter online',
        'description' => 'Zet een afbeelding om in een Base64 data-URL, CSS-achtergrond, HTML img-tag of Markdown. Werkt offline.',
        'faq' => [
            [
                'question' => 'Wordt mijn afbeelding geüpload?',
                'answer' => 'Nee. Het bestand wordt door uw browser gelezen en verlaat nooit uw apparaat.',
            ],
            [
                'question' => 'Wanneer moet ik een afbeelding inline als Base64 opnemen?',
                'answer' => 'Voor kleine iconen en afbeeldingen, om een verzoek te besparen. Base64 is ongeveer een derde groter dan het bestand, dus gebruik voor grote afbeeldingen gewoon bestanden.',
            ],
        ],
        'labels' => [
            'invalid' => 'Dit bestand kon niet als afbeelding worden gelezen',
        ],
    ],

    'background-remover' => [
        'name' => 'Achtergrond verwijderen',
        'title' => 'Achtergrond van afbeelding online verwijderen, gratis',
        'description' => 'Verwijder in enkele seconden de achtergrond van een foto. Krijg een transparante PNG of plaats het onderwerp op een effen kleur.',
        'faq' => [
            [
                'question' => 'Wordt mijn afbeelding geüpload?',
                'answer' => 'Alleen bij de AI-methode. Afbeeldingen met een effen achtergrond in één kleur, zoals de meeste logo’s en pictogrammen, worden in je browser verwerkt en verlaten je apparaat nooit. Foto’s worden via HTTPS naar onze server gestuurd voor het AI-model en binnen een uur verwijderd. Ze worden nooit gedeeld of voor iets anders gebruikt.',
            ],
            [
                'question' => 'Wat doen Automatisch, AI en Effen achtergrond?',
                'answer' => 'Effen achtergrond verwijdert één gelijkmatige achtergrondkleur met vloeiende randen en geeft het scherpste resultaat voor logo’s, pictogrammen en afbeeldingen. AI vindt het onderwerp in een foto. Automatisch gebruikt Effen achtergrond als de randen van je afbeelding één kleur hebben, en anders AI. Verhoog de kleurtolerantie als er achtergrond overblijft en verlaag hem als delen van het onderwerp verdwijnen.',
            ],
            [
                'question' => 'Welke afbeeldingen werken het best?',
                'answer' => 'Foto\'s met één duidelijk onderwerp, zoals een persoon, een product of een huisdier, voor een achtergrond die zich goed van het onderwerp onderscheidt. Fijn haar en doorzichtige voorwerpen moeten mogelijk even worden bijgewerkt.',
            ],
            [
                'question' => 'Welke formaten en afmetingen worden ondersteund?',
                'answer' => 'PNG-, JPG- en WebP-afbeeldingen tot 20 MB en 6000 × 6000 pixels. Het resultaat is altijd een PNG met dezelfde afmetingen als je afbeelding.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Gebruik een PNG-, JPG- of WebP-afbeelding tot 20 MB en 6000 × 6000 pixels',
            'rate_limited' => 'Te veel afbeeldingen in korte tijd. Wacht een minuut en probeer het opnieuw',
            'timeout' => 'Dit duurt te lang. Probeer het opnieuw, of probeer een kleinere afbeelding',
            'failed' => 'Kan de achtergrond van deze afbeelding niet verwijderen. Probeer een andere afbeelding',
            'network' => 'Kan de server niet bereiken. Controleer je verbinding en probeer het opnieuw',
            'method_solid' => 'Effen achtergrond · in je browser',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Afbeeldingen comprimeren',
        'title' => 'Afbeeldingen online comprimeren - JPG-, PNG- en WebP-bestanden verkleinen',
        'description' => 'Maak JPG-, PNG- en WebP-afbeeldingen kleiner in je browser. Kies een kwaliteit en zie hoeveel ruimte je bespaart. Er wordt niets geüpload.',
        'faq' => [
            [
                'question' => 'Wordt mijn afbeelding geüpload?',
                'answer' => 'Nee. De afbeelding wordt in je browser gecomprimeerd en verlaat je apparaat nooit.',
            ],
            [
                'question' => 'Wat doet Slim?',
                'answer' => 'JPG-foto\'s blijven JPG en al het andere, zoals PNG-screenshots en afbeeldingen, wordt opgeslagen als WebP. WebP is veel kleiner dan PNG en behoudt transparantie.',
            ],
            [
                'question' => 'Welke kwaliteit moet ik gebruiken?',
                'answer' => '70–80% is een goede balans voor foto\'s op het web: het bestand is veel kleiner en het verschil is nauwelijks te zien. Ga lager voor miniaturen en hoger voor afbeeldingen waar mensen op inzoomen.',
            ],
            [
                'question' => 'Waarom wordt mijn afbeelding niet kleiner?',
                'answer' => 'De afbeelding is al goed gecomprimeerd. Als opnieuw comprimeren geen ruimte bespaart, krijg je het origineel terug.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Je browser kan deze afbeelding niet openen. Probeer een PNG-, JPG-, GIF- of WebP-bestand',
            'size_change' => 'was :from (:percent)',
            'already_small' => 'al goed gecomprimeerd, origineel behouden',
        ],
    ],

    'image-resizer' => [
        'name' => 'Afbeeldingen verkleinen of vergroten',
        'title' => 'Afbeeldingen online verkleinen - breedte en hoogte in pixels aanpassen',
        'description' => 'Pas een JPG-, PNG- of WebP-afbeelding aan naar een exacte breedte en hoogte in pixels, desgewenst met behoud van de verhoudingen. Werkt in je browser.',
        'faq' => [
            [
                'question' => 'Hoe behoud ik de verhoudingen?',
                'answer' => 'Vul alleen de breedte of alleen de hoogte in en laat de andere op 0 staan. Die wordt automatisch berekend. Als beide zijn ingevuld en Verhoudingen behouden is gekozen, past de afbeelding binnen dat formaat.',
            ],
            [
                'question' => 'Kan ik een afbeelding groter maken?',
                'answer' => 'Ja, tot 10.000 pixels per zijde. Vergroten voegt geen detail toe, dus een kleine afbeelding ziet er zachter uit.',
            ],
            [
                'question' => 'Welk formaat krijg ik?',
                'answer' => 'Hetzelfde als je afbeelding: JPG blijft JPG, PNG blijft PNG en WebP blijft WebP. Andere formaten, zoals GIF, worden opgeslagen als PNG.',
            ],
            [
                'question' => 'Wordt mijn afbeelding geüpload?',
                'answer' => 'Nee. De afbeelding wordt in je browser aangepast en verlaat je apparaat nooit.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Je browser kan deze afbeelding niet openen. Probeer een PNG-, JPG-, GIF- of WebP-bestand',
            'size_required' => 'Voer een breedte, een hoogte of beide in',
            'too_large' => 'Het resultaat mag maximaal :max pixels per zijde zijn',
            'original_size' => 'was :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Afbeeldingsconverter',
        'title' => 'Afbeeldingsconverter - PNG, JPG en WebP online converteren',
        'description' => 'Converteer afbeeldingen tussen PNG, JPG en WebP in je browser: WebP naar PNG, PNG naar JPG, JPG naar WebP en meer. Er wordt niets geüpload.',
        'faq' => [
            [
                'question' => 'Welke formaten kan ik converteren?',
                'answer' => 'Elke afbeelding die je browser kan openen, waaronder PNG, JPG, GIF, WebP, SVG, BMP en AVIF, naar PNG, JPG of WebP.',
            ],
            [
                'question' => 'Wat gebeurt er met transparantie?',
                'answer' => 'PNG en WebP behouden die. JPG kan geen transparantie opslaan, dus transparante delen worden gevuld met de achtergrondkleur die je kiest.',
            ],
            [
                'question' => 'Wat verandert Kwaliteit?',
                'answer' => 'Hoe sterk JPG en WebP worden gecomprimeerd. Lagere kwaliteit geeft een kleiner bestand. PNG is verliesvrij, dus kwaliteit is hierop niet van toepassing.',
            ],
            [
                'question' => 'Worden geanimeerde GIF\'s ondersteund?',
                'answer' => 'Alleen het eerste frame wordt geconverteerd.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Je browser kan deze afbeelding niet openen. Probeer een PNG-, JPG-, GIF- of WebP-bestand',
            'format_unsupported' => 'je browser kan deze indeling niet opslaan, opgeslagen als PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Afbeelding draaien en spiegelen',
        'title' => 'Afbeelding online draaien - draai 90° en spiegel afbeeldingen',
        'description' => 'Draai een afbeelding 90°, 180° of 270° en spiegel hem horizontaal of verticaal. Werkt in je browser, er wordt niets geüpload.',
        'faq' => [
            [
                'question' => 'Waarom staat mijn foto op zijn kant?',
                'answer' => 'Telefoons slaan los van de foto op hoe ze werden vastgehouden, en sommige apps negeren dat. Draai de foto hier en download hem om het voorgoed te herstellen.',
            ],
            [
                'question' => 'Hoe spiegel ik een afbeelding?',
                'answer' => 'Zet Horizontaal spiegelen aan om links en rechts om te wisselen, zoals in een spiegel. Verticaal spiegelen zet de afbeelding ondersteboven.',
            ],
            [
                'question' => 'Gaat de kwaliteit achteruit door draaien?',
                'answer' => 'PNG-afbeeldingen behouden elke pixel. JPG en WebP worden opnieuw opgeslagen in hoge kwaliteit, dus het verschil is nauwelijks te zien.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Je browser kan deze afbeelding niet openen. Probeer een PNG-, JPG-, GIF- of WebP-bestand',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 naar afbeelding',
        'title' => 'Base64 naar afbeelding-decoder online',
        'description' => 'Plak Base64 of een data-URL om de afbeelding te bekijken, de grootte te zien en als bestand te downloaden.',
        'faq' => [
            [
                'question' => 'Heb ik het voorvoegsel data:image/... nodig?',
                'answer' => 'Nee. Gewone Base64 werkt ook. Het afbeeldingstype wordt herkend aan de eerste bytes van het bestand.',
            ],
            [
                'question' => 'Welke formaten worden ondersteund?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO en AVIF, zolang uw browser ze kan weergeven.',
            ],
        ],
        'labels' => [
            'invalid' => 'Dit is geen geldige Base64',
            'not_image' => 'Deze Base64 bevat geen afbeelding die uw browser kan tonen',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binair naar tekst',
        'title' => 'Binair naar tekst & ASCII-converter online',
        'description' => 'Zet binaire, hexadecimale, octale of decimale ASCII-codes om naar tekst en terug. Ondersteunt UTF-8 en emoji.',
        'faq' => [
            [
                'question' => 'Wat doet het decimale formaat?',
                'answer' => 'Het leest en schrijft tekencodes, zoals 72 105 voor "Hi". Dit zijn de ASCII-codes voor Engelse tekst en Unicode-codepunten voor al het andere.',
            ],
            [
                'question' => 'Heb ik spaties tussen bytes nodig?',
                'answer' => 'Nee. Een lange reeks zoals 0100100001101001 wordt automatisch opgesplitst in bytes van 8 bits.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" is niet geldig voor dit formaat',
            'byte_range' => '":token" is groter dan één byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Tekst versleutelen & ontsleutelen',
        'title' => 'Tekst versleutelen en ontsleutelen online met AES-256',
        'description' => 'Versleutel tekst met een wachtwoord via AES-256-GCM en ontsleutel deze daarna met hetzelfde wachtwoord.',
        'faq' => [
            [
                'question' => 'Hoe sterk is de versleuteling?',
                'answer' => 'Er wordt AES-256-GCM gebruikt. De sleutel wordt gemaakt van uw wachtwoord met PBKDF2-SHA-256, 250.000 rondes en een willekeurige salt, dus een lang wachtwoord is het belangrijkst.',
            ],
            [
                'question' => 'Waarom is de uitvoer elke keer anders?',
                'answer' => 'Elke keer wordt een nieuwe willekeurige salt en IV gebruikt, dus dezelfde tekst wordt nooit hetzelfde versleuteld. Elk van de resultaten kan worden ontsleuteld.',
            ],
            [
                'question' => 'Kan ik tekst ontsleutelen die met andere tools is gemaakt?',
                'answer' => 'Alleen tekst die met deze tool is gemaakt. Andere tools gebruiken andere formaten.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Uw browser ondersteunt hier geen versleuteling. Gebruik een beveiligde (https) pagina.',
            'password_required' => 'Voer een wachtwoord in',
            'invalid' => 'Dit is geen tekst die met deze tool is versleuteld',
            'wrong_password' => 'Verkeerd wachtwoord, of de tekst is gewijzigd',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Willekeurige emoji-generator',
        'title' => 'Willekeurige emoji-generator - Willekeurige emoji\'s kiezen',
        'description' => 'Krijg willekeurige emoji\'s uit alle categorieën of alleen gezichten, dieren, eten, vlaggen en meer.',
        'faq' => [
            [
                'question' => 'Zijn de keuzes echt willekeurig?',
                'answer' => 'Ja. Ze gebruiken de veilige generator voor willekeurige getallen van je browser.',
            ],
            [
                'question' => 'Waarom zien sommige emoji\'s er anders uit?',
                'answer' => 'Elk systeem tekent emoji\'s met een eigen lettertype, dus ze zien er op Apple, Android en Windows iets anders uit.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA-codegenerator',
        'title' => '2FA-codegenerator - 2FA-codes genereren uit een geheime sleutel (TOTP)',
        'description' => 'Plak een 2FA-geheime sleutel of otpauth://-link en krijg de huidige 6-cijferige tweestapsverificatiecode. Codes worden in je browser gemaakt en worden automatisch vernieuwd.',
        'faq' => [
            [
                'question' => 'Wordt mijn 2FA-geheim ergens naartoe gestuurd?',
                'answer' => 'Nee. De codes worden in je browser berekend met de Web Crypto API. Je geheime sleutel wordt nooit naar onze servers gestuurd of opgeslagen.',
            ],
            [
                'question' => 'Waar vind ik mijn geheime 2FA-sleutel?',
                'answer' => 'Wanneer je tweestapsverificatie inschakelt, tonen de meeste sites een QR-code met een link als "kun je niet scannen?" die de sleutel onthult: een reeks letters A–Z en cijfers 2–7.',
            ],
            [
                'question' => 'Waarom wordt mijn code geweigerd?',
                'answer' => 'Codes zijn afhankelijk van de tijd, dus controleer of de klok van je apparaat juist staat. Controleer ook het aantal cijfers, de periode en het algoritme als de site niet-standaardinstellingen gebruikt.',
            ],
            [
                'question' => 'Kan ik het voor meerdere accounts gebruiken?',
                'answer' => 'Ja. Zet elke geheime sleutel of otpauth://-link op een eigen regel om alle codes tegelijk te zien.',
            ],
            [
                'question' => 'Moet ik dit gebruiken in plaats van een authenticator-app?',
                'answer' => 'Gebruik het om een geheime sleutel te testen, een account in te stellen of een code op te halen als je telefoon niet binnen handbereik is. Bewaar je geheimen voor dagelijks inloggen in een authenticator-app of wachtwoordmanager.',
            ],
        ],
        'labels' => [
            'empty' => 'Plak links een geheime 2FA-sleutel of otpauth://-link om de bijbehorende code te zien.',
            'next' => 'Volgende:',
            'refreshes' => 'Nieuwe code over :seconds seconden',
            'invalid_secret' => 'Geen geldige geheime 2FA-sleutel: :value. Gebruik letters A–Z en cijfers 2–7.',
            'invalid_uri' => 'Deze otpauth://-link kon niet worden gelezen.',
            'hotp_unsupported' => 'Alleen tijdgebaseerde codes (otpauth://totp) worden ondersteund.',
            'needs_https' => 'Je browser staat dit hulpmiddel alleen toe op een beveiligde (https) pagina.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR-codegenerator',
        'title' => 'Gratis QR-codegenerator - Maak QR-codes als SVG of PNG',
        'description' => 'Zet een link, tekst, wifi-login of contactkaart om in een QR-code. Kies de kleuren, het formaat en de foutcorrectie en download de code als SVG of PNG. Zonder account, zonder watermerk.',
        'faq' => [
            [
                'question' => 'Verlopen deze QR-codes?',
                'answer' => 'Nee. De tekst wordt in de QR-code zelf opgeslagen, niet op een server, dus de code werkt zolang de inhoud geldig is. Er is geen tracking-redirect die kan worden uitgeschakeld.',
            ],
            [
                'question' => 'Moet ik SVG of PNG downloaden?',
                'answer' => 'SVG is een vectorafbeelding die op elk formaat scherp blijft en is daarom het beste voor drukwerk en ontwerptools. PNG is een pixelafbeelding die overal werkt, zoals in documenten, chats en websites.',
            ],
            [
                'question' => 'Welk foutcorrectieniveau moet ik kiezen?',
                'answer' => 'Gemiddeld past bij de meeste toepassingen. Kies Hoog als de code klein wordt afgedrukt, vuil kan worden of een logo erop krijgt. Laag levert de kleinste code op voor lange tekst die op een scherm wordt getoond.',
            ],
            [
                'question' => 'Hoeveel tekst past er in een QR-code?',
                'answer' => 'Maximaal 2.953 bytes aan tekst op niveau Laag, of 7.089 cijfers. Hoe meer je erin zet, hoe dichter de code en hoe moeilijker te scannen, dus houd links kort.',
            ],
            [
                'question' => 'Kan ik de kleuren aanpassen?',
                'answer' => 'Ja. Voer willekeurige HEX-kleuren in, maar houd de code donker op een lichte achtergrond met veel contrast. Veel scanners kunnen lichte codes op een donkere achtergrond niet lezen.',
            ],
            [
                'question' => 'Wordt mijn tekst ergens naartoe gestuurd?',
                'answer' => 'Nee. De QR-code wordt in je browser gemaakt, dus de tekst, inclusief wifi-wachtwoorden, komt nooit op onze servers terecht.',
            ],
            [
                'question' => 'Kan ik mijn logo toevoegen?',
                'answer' => 'Ja. Klik naast Logo op Bestand openen en kies een afbeelding. Deze wordt in het midden van de code geplaatst en de code schakelt over naar Hoge foutcorrectie, zodat hij nog steeds scant. Houd het logo op maximaal 30% van de code en test de code met je telefoon.',
            ],
        ],
        'labels' => [
            'details' => 'Versie :version · :modules × :modules modules',
            'too_long' => 'Deze tekst is te lang voor een QR-code. Bij dit foutcorrectieniveau is de limiet :limit bytes. Kort de tekst in of kies een lager niveau.',
            'invalid_color' => '":value" is geen geldige kleur. Gebruik een HEX-code zoals #000000.',
            'logo_level' => 'Hoge foutcorrectie (logo)',
            'invalid_logo' => 'Het logo moet een afbeeldingsbestand zijn, zoals PNG, JPG of SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam Bank QR-generator',
        'title' => 'Vietnam Bank QR-generator - Maak een QR-code voor bankoverschrijving (statisch of dynamisch)',
        'description' => 'Maak een QR-code voor bankoverschrijving die elke Vietnamese bankapp kan scannen. Kies de bank, voer het rekeningnummer in en voeg het bedrag en een omschrijving toe voor een dynamische QR-code.',
        'faq' => [
            [
                'question' => 'Wat is het verschil tussen een statische en een dynamische QR-code?',
                'answer' => 'Een statische QR-code bevat alleen je bank en rekeningnummer, dus de betaler typt zelf het bedrag in. Print hem één keer en gebruik hem voor elke betaling. Een dynamische QR-code bevat ook het bedrag, zodat de betaler de overschrijving alleen hoeft te bevestigen. Maak voor elke bestelling of factuur een nieuwe aan.',
            ],
            [
                'question' => 'Welke apps kunnen de code scannen?',
                'answer' => 'Elke bankapp in Vietnam die NAPAS 247-overschrijvingen ondersteunt, waaronder Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB en VPBank, plus wallets zoals MoMo en ZaloPay.',
            ],
            [
                'question' => 'Verloopt een dynamische QR-code?',
                'answer' => 'Nee. "Dynamisch" betekent hier dat de code het bedrag bevat, niet dat hij online wordt opgeslagen. De gegevens zitten in de code zelf, dus hij werkt zolang de rekening open is.',
            ],
            [
                'question' => 'Waarom worden de accenten uit mijn omschrijving verwijderd?',
                'answer' => 'Banken accepteren in een omschrijving alleen letters zonder accenten, cijfers en spaties, dus "Thanh toán" wordt "Thanh toan". De omschrijving mag maximaal 50 tekens lang zijn.',
            ],
            [
                'question' => 'Moet ik de naam van de rekeninghouder invullen?',
                'answer' => 'Nee. De bankapp van de betaler zoekt de naam op via de bank en het rekeningnummer en toont die voordat de overschrijving wordt bevestigd, zodat de betaler dit kan controleren.',
            ],
            [
                'question' => 'Wordt mijn bankinformatie ergens naartoe gestuurd?',
                'answer' => 'Nee. De QR-code wordt in je browser gemaakt, dus je rekeningnummer, bedrag en omschrijving komen nooit op onze servers.',
            ],
            [
                'question' => 'Waar dient het transactie-ID voor?',
                'answer' => 'Gebruik het voor een bestel-, factuur- of boekingsnummer, zodat je elke betaling kunt koppelen. Het wordt opgeslagen in het referentieveld van de QR-code en ook vooraan de omschrijving toegevoegd, omdat de meeste banken alleen de omschrijving op je afschrift tonen. Gebruik alleen letters en cijfers, maximaal 25 tekens.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Je rekeningnummer in de bankapp, zonder spaties. Niet je kaartnummer.',
            'hint_type_static' => 'Bevat alleen je rekening. De betaler typt het bedrag in, dus je kunt de code één keer printen en hergebruiken.',
            'hint_type_dynamic' => 'Bevat het bedrag, zodat de betaler alleen hoeft te bevestigen. Maak voor elke betaling een nieuwe code.',
            'hint_transaction_id' => 'Een bestel- of factuurnummer om de betaling te koppelen. Het wordt vooraan de omschrijving toegevoegd.',
            'hint_note' => 'Wordt getoond in de overschrijving. Accenten worden automatisch verwijderd.',
            'placeholder_account' => 'bijv. 0123456789',
            'placeholder_amount' => 'bijv. 250000',
            'placeholder_transaction_id' => 'bijv. DH1024',
            'placeholder_note' => 'bijv. Betaling voor bestelling',
            'any_amount' => 'Bedrag door de betaler ingevuld',
            'invalid_account' => 'Voer een geldig rekeningnummer in: maximaal 19 letters of cijfers.',
            'invalid_bank' => 'Kies een bank uit de lijst.',
            'invalid_amount' => 'Voer een bedrag in voor een dynamische QR-code, of kies Statisch zodat de betaler het bedrag invoert.',
            'note_too_long' => 'Het transactie-ID en de omschrijving samen mogen maximaal :max tekens lang zijn.',
            'invalid_transaction_id' => 'Het transactie-ID mag alleen letters en cijfers bevatten, maximaal :max tekens.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Getal naar woorden',
        'title' => 'Getal naar woorden omzetter online',
        'description' => 'Schrijf getallen uit in woorden in het Engels, Spaans, Vietnamees of Japans, inclusief decimalen.',
        'faq' => [
            [
                'question' => 'Hoe groot mag het getal zijn?',
                'answer' => 'Tot 30 cijfers, met een willekeurig aantal decimalen.',
            ],
            [
                'question' => 'Hoe worden decimalen uitgesproken?',
                'answer' => 'Cijfer voor cijfer na de komma, zoals "three point one four" voor 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'too_large' => 'Getallen mogen maximaal :digits cijfers hebben',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML-validator',
        'title' => 'TOML-validator online - TOML-syntaxis controleren',
        'description' => 'Controleer TOML-bestanden zoals Cargo.toml of pyproject.toml op syntaxisfouten, met de exacte regel en kolom.',
        'faq' => [
            [
                'question' => 'Welke TOML-versie wordt ondersteund?',
                'answer' => 'TOML 1.0, de huidige versie die door Cargo, Poetry, uv en de meeste andere tools wordt gebruikt.',
            ],
            [
                'question' => 'Wordt mijn bestand geüpload?',
                'answer' => 'Nee. Het bestand wordt in je browser verwerkt.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige TOML',
            'location' => 'regel :line, kolom :column',
            'valid' => 'Geldige TOML.',
            'summary' => ':tables tabellen en :keys sleutels.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript-validator',
        'title' => 'JavaScript-validator online - JS-syntaxis controleren',
        'description' => 'Vind syntaxisfouten in JavaScript met de exacte regel en kolom. Je code wordt alleen ontleed, nooit uitgevoerd.',
        'faq' => [
            [
                'question' => 'Wordt mijn code uitgevoerd?',
                'answer' => 'Nee. Er wordt alleen naar gekeken met de acorn-parser, dus er wordt niets uitgevoerd.',
            ],
            [
                'question' => 'Controleert het op bugs of stijl?',
                'answer' => 'Nee. Er wordt alleen syntaxis gecontroleerd: haakjes, komma\'s, sleutelwoorden enzovoort. Een linter zoals ESLint vindt bugs en stijlproblemen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldig JavaScript',
            'location' => 'regel :line, kolom :column',
            'valid' => 'Geen syntaxisfouten gevonden.',
            'summary' => 'Ontleed als :type met :statements statements op het hoogste niveau.',
            'module' => 'een module',
            'script' => 'een script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier & Formatter Online',
        'description' => 'Formatteer Lua-code met consistente inspringing en spatiëring. Gebruikt StyLua, de populaire Lua-formatter.',
        'faq' => [
            [
                'question' => 'Welke Lua-versies worden ondersteund?',
                'answer' => 'Lua 5.1 tot en met 5.4 en Luau (Roblox).',
            ],
            [
                'question' => 'Wordt mijn code geüpload?',
                'answer' => 'Nee. StyLua draait in je browser als WebAssembly, dus de code blijft op je apparaat.',
            ],
        ],
        'labels' => [
            'invalid' => 'Kon Lua niet formatteren',
            'location' => 'regel :line, kolom :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON naar JSONL-converter',
        'title' => 'JSON naar JSONL (JSON Lines) converter online',
        'description' => 'Zet een JSON-array om in JSON Lines, met één object per regel, of zet JSONL terug om in een JSON-array.',
        'faq' => [
            [
                'question' => 'Wat is JSONL?',
                'answer' => 'JSON Lines is een tekstformaat met één JSON-waarde per regel. Het wordt gebruikt voor logbestanden, gegevensexports en machine learning-datasets, omdat het regel voor regel gelezen kan worden.',
            ],
            [
                'question' => 'Wat als mijn JSON geen array is?',
                'answer' => 'Een enkel object wordt één regel.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige JSON',
            'location' => 'regel :line, kolom :column',
            'invalid_line' => 'Ongeldige JSON op regel :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML naar JSON-converter',
        'title' => 'TOML naar JSON-converter online',
        'description' => 'Zet TOML-configuratiebestanden om naar JSON. Tabellen, arrays van tabellen en datums worden allemaal ondersteund.',
        'faq' => [
            [
                'question' => 'Hoe worden TOML-datums omgezet?',
                'answer' => 'Datums en tijden worden ISO 8601-tekenreeksen, omdat JSON geen datumtype kent.',
            ],
            [
                'question' => 'Wordt mijn bestand geüpload?',
                'answer' => 'Nee. De conversie wordt in je browser uitgevoerd.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige TOML',
            'location' => 'regel :line, kolom :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON naar TOML-converter',
        'title' => 'JSON naar TOML-converter online',
        'description' => 'Zet JSON om naar TOML voor configuratiebestanden. Geneste objecten worden tabellen.',
        'faq' => [
            [
                'question' => 'Wat gebeurt er met null-waarden?',
                'answer' => 'TOML kent geen null, dus sleutels met null-waarden worden weggelaten.',
            ],
            [
                'question' => 'Waarom moet de JSON een object zijn?',
                'answer' => 'Een TOML-document is altijd een tabel met sleutels, dus het hoogste niveau van de JSON moet een object zijn, geen array of een enkele waarde.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige JSON',
            'location' => 'regel :line, kolom :column',
            'needs_object' => 'Het hoogste niveau moet een JSON-object zijn, bijvoorbeeld {"name": "app"}.',
            'cannot_convert' => 'Kan niet naar TOML converteren',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML naar JSX-converter',
        'title' => 'HTML naar JSX-converter voor React',
        'description' => 'HTML omzetten naar JSX voor React: className, htmlFor, style-objecten, camelCase-attributen en zelfsluitende tags.',
        'faq' => [
            [
                'question' => 'Wat past het aan?',
                'answer' => 'class wordt className, for wordt htmlFor, inline stijlen worden objecten, attributen zoals tabindex worden camelCase, lege tags worden zelfsluitend en commentaar wordt JSX-commentaar.',
            ],
            [
                'question' => 'Wordt de HTML uitgevoerd?',
                'answer' => 'Nee. De HTML wordt geparseerd in een inerte template, dus scripts en event handlers worden nooit uitgevoerd.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown-tabelgenerator',
        'title' => 'Markdown-tabelgenerator van Excel of CSV',
        'description' => 'Plak cellen uit Excel, Google Sheets of CSV en krijg een netjes uitgelijnde Markdown-tabel.',
        'faq' => [
            [
                'question' => 'Waar werkt de tabel?',
                'answer' => 'Op GitHub, GitLab, Notion, Obsidian en overal waar Markdown-tabellen in GitHub-stijl worden ondersteund.',
            ],
            [
                'question' => 'Wat gebeurt er met het |-teken in mijn cellen?',
                'answer' => 'Het wordt ge-escaped als \\| zodat het de tabel niet breekt.',
            ],
        ],
        'labels' => [
            'empty' => 'Geen rijen gevonden',
            'column' => 'Kolom :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX-tabelgenerator',
        'title' => 'LaTeX-tabelgenerator van Excel of CSV',
        'description' => 'Plak cellen uit een spreadsheet of CSV en krijg een LaTeX-tabular, met speciale tekens ge-escaped.',
        'faq' => [
            [
                'question' => 'Worden speciale tekens verwerkt?',
                'answer' => 'Ja. Tekens zoals &, %, $, # en _ worden ge-escaped zodat de tabel compileert.',
            ],
            [
                'question' => 'Kan ik de randen verwijderen?',
                'answer' => 'Ja. Schakel Randen uit voor een strakke tabel met één lijn onder de koptekst.',
            ],
        ],
        'labels' => [
            'empty' => 'Geen rijen gevonden',
            'caption' => 'Tabelbijschrift',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Inches naar pixels-converter',
        'title' => 'Inches naar pixels (en pixels naar inches) converter',
        'description' => 'Zet inches om naar pixels en terug bij elke DPI, voor schermen, print en afbeeldingsformaten.',
        'faq' => [
            [
                'question' => 'Welke DPI moet ik gebruiken?',
                'answer' => '96 voor CSS en de meeste schermen, 72 voor oudere Mac-computers en sommige ontwerptools, en 300 voor print.',
            ],
            [
                'question' => 'Kan ik veel waarden omzetten?',
                'answer' => 'Ja. Voer per regel één waarde in.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI moet groter zijn dan 0',
            'invalid' => 'Geen getal: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Romeinse cijfers-converter',
        'title' => 'Romeinse cijfers-converter en datumconverter voor tattoos',
        'description' => 'Zet getallen om naar Romeinse cijfers en terug, en zet datums om in Romeinse cijfers voor tattoos en graveringen.',
        'faq' => [
            [
                'question' => 'Hoe schrijf ik een datum in Romeinse cijfers?',
                'answer' => 'Voer die in met punten, schuine strepen of streepjes, zoals 12.25.2020. Elk deel wordt omgezet en de scheidingstekens blijven behouden: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Wat is het grootste getal?',
                'answer' => '3999 (MMMCMXCIX), het grootste getal in standaard Romeinse cijfers.',
            ],
        ],
        'labels' => [
            'range' => ':value valt buiten het bereik. Romeinse cijfers lopen van 1 tot en met 3999.',
            'invalid' => 'Geen getal of Romeins cijfer: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Afspeelsnelheid Calculator',
        'title' => 'Afspeelsnelheid Calculator voor Video\'s & Podcasts',
        'description' => 'Ontdek hoe lang een video, cursus of podcast duurt bij 1,25×, 1,5×, 2× of een andere snelheid.',
        'faq' => [
            [
                'question' => 'Welke tijdnotaties kan ik invoeren?',
                'answer' => '1:23:45, 23:45, een aantal seconden of 1u 20m 30s.',
            ],
            [
                'question' => 'Kan ik een afspeellijst optellen?',
                'answer' => 'Voer per regel één duur in om elke duur bij de nieuwe snelheid te zien.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen duur: :value',
            'saves' => 'bespaart :time',
            'adds' => 'voegt :time toe',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON Multiline String',
        'title' => 'JSON Multiline String Converter - Tekst escapen voor JSON',
        'description' => 'Zet tekst met meerdere regels om in een JSON-string met \\n en ge-escapete aanhalingstekens, of zet een JSON-string terug in tekst.',
        'faq' => [
            [
                'question' => 'Waarom mogen JSON-strings geen regeleinden bevatten?',
                'answer' => 'JSON staat geen letterlijke regeleinden in strings toe. Die moeten worden geschreven als \\n, en aanhalingstekens als \\".',
            ],
            [
                'question' => 'Kan ik het ook omzetten naar tekst?',
                'answer' => 'Ja. Kies Decoderen of druk op Wisselen om een JSON-string terug om te zetten naar gewone tekst.',
            ],
        ],
        'labels' => [
            'invalid' => 'Dit is geen geldige JSON-string',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Meerdere regels naar één regel',
        'title' => 'Meerdere regels naar één regel converter - Regels online samenvoegen',
        'description' => 'Voeg meerdere regels samen tot één regel met een spatie, komma of een ander scheidingsteken.',
        'faq' => [
            [
                'question' => 'Kan ik een door komma\'s gescheiden lijst maken?',
                'answer' => 'Ja. Kies Komma of Komma + spatie als scheidingsteken.',
            ],
            [
                'question' => 'Wat doet Regels trimmen?',
                'answer' => 'Het verwijdert spaties aan het begin en einde van elke regel en haalt lege regels weg.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kleine Tekst Generator',
        'title' => 'Kleine Tekst Generator - ᴛɪɴʏ Tekst, Superscript & Subscript',
        'description' => 'Maak kleine tekst met kleine hoofdletters en superscript- en subscriptletters die je overal kunt plakken.',
        'faq' => [
            [
                'question' => 'Waarom blijven sommige letters normaal?',
                'answer' => 'Unicode heeft niet voor elke letter een kleine versie, vooral niet in subscript. Die letters blijven zoals ze zijn.',
            ],
            [
                'question' => 'Waar kan ik het gebruiken?',
                'answer' => 'In bio\'s op sociale media, gebruikersnamen, chats en documenten. Het is gewone Unicode-tekst, geen lettertype.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kleine hoofdletters',
            'superscript' => 'Superscript',
            'subscript' => 'Subscript',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Verticale Tekst Generator',
        'title' => 'Verticale Tekst Generator - Schrijf Tekst van Boven naar Beneden',
        'description' => 'Schrijf tekst verticaal, van boven naar beneden. Elke regel wordt een kolom, van links naar rechts of van rechts naar links.',
        'faq' => [
            [
                'question' => 'Hoe maak ik meerdere kolommen?',
                'answer' => 'Schrijf elke kolom op een eigen invoerregel.',
            ],
            [
                'question' => 'Werkt het ook met Japans en Chinees?',
                'answer' => 'Ja. Kies Van rechts naar links voor de traditionele verticale opmaak.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch Text Generator',
        'title' => 'Glitch Text Generator - Griezelige Zalgo-tekst',
        'description' => 'Zet tekst om in griezelige glitchtekst (Zalgo) met gestapelde Unicode-tekens. Kopieer en plak hem overal.',
        'faq' => [
            [
                'question' => 'Hoe werkt glitchtekst?',
                'answer' => 'Unicode-combineertekens worden boven, door en onder elke letter geplaatst. Ze stapelen zich op en lopen over in de regels eromheen.',
            ],
            [
                'question' => 'Wordt het overal goed weergegeven?',
                'answer' => 'De meeste apps tonen het goed, maar sommige sites beperken of verwijderen combineertekens. Gebruik Lage intensiteit voor de beste resultaten.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Leesbaarheidsscore',
        'title' => 'Flesch-Kincaid Leeftijdsniveau & Leesbaarheidscalculator',
        'description' => 'Bereken de Flesch Reading Ease-score en het Flesch-Kincaid-leesniveau van Engelse tekst.',
        'faq' => [
            [
                'question' => 'Wat is een goede score?',
                'answer' => 'Voor algemene lezers geldt een Reading Ease van 60 of hoger, of een leesniveau van 8 of lager.',
            ],
            [
                'question' => 'Werkt het ook in andere talen?',
                'answer' => 'De formules zijn gemaakt voor Engels. Resultaten voor andere talen zijn niet betrouwbaar.',
            ],
        ],
        'labels' => [
            'no_words' => 'Voer wat Engelse tekst in',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid-leesniveau',
            'sentences' => 'Zinnen',
            'words' => 'Woorden',
            'syllables' => 'Lettergrepen',
            'words_per_sentence' => 'Woorden per zin',
            'syllables_per_word' => 'Lettergrepen per woord',
            'very_easy' => 'Zeer makkelijk',
            'easy' => 'Makkelijk',
            'fairly_easy' => 'Redelijk makkelijk',
            'standard' => 'Gewoon Engels',
            'fairly_difficult' => 'Redelijk moeilijk',
            'difficult' => 'Moeilijk',
            'very_difficult' => 'Zeer moeilijk',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Willekeurige kleurgenerator',
        'title' => 'Willekeurige kleurgenerator - HEX, RGB & HSL',
        'description' => 'Genereer willekeurige kleuren als HEX, RGB of HSL, uit elke kleur of alleen pastel-, felle of donkere tinten.',
        'faq' => [
            [
                'question' => 'Hoe worden kleuren gekozen?',
                'answer' => 'Tint, verzadiging en helderheid worden willekeurig gekozen binnen het bereik van de tint die je kiest.',
            ],
            [
                'question' => 'Kan ik één kleur kopiëren?',
                'answer' => 'Ja. Klik op een staaltje om de waarde ervan te kopiëren.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator voor onthoudbare wachtwoorden',
        'title' => 'Generator voor onthoudbare wachtwoorden - Willekeurige wachtwoordzinnen',
        'description' => 'Maak sterke wachtwoorden van willekeurige woorden die makkelijk te onthouden en te typen zijn.',
        'faq' => [
            [
                'question' => 'Zijn deze wachtwoorden veilig?',
                'answer' => 'Ja, als ze lang genoeg zijn. Elk woord voegt ongeveer 8,8 bits willekeur toe; 5 woorden met een getal geven ongeveer 51 bits. Gebruik 6 of meer woorden voor belangrijke accounts.',
            ],
            [
                'question' => 'Worden de wachtwoorden ergens naartoe gestuurd?',
                'answer' => 'Nee. Ze worden in je browser gemaakt met de veilige generator voor willekeurige getallen van je browser.',
            ],
        ],
        'labels' => [
            'strength' => 'Elk wachtwoord heeft ongeveer :bits bits willekeur.',
        ],
    ],

    'username-generator' => [
        'name' => 'Gebruikersnaam-generator',
        'title' => 'Generator voor willekeurige gebruikersnamen voor games & Twitch',
        'description' => 'Genereer unieke gebruikersnamen voor games, Twitch, sociale media of testaccounts.',
        'faq' => [
            [
                'question' => 'Hoe worden de namen gemaakt?',
                'answer' => 'Er worden willekeurig een bijvoeglijk naamwoord en een zelfstandig naamwoord gecombineerd, met eventueel een getal om ze unieker te maken.',
            ],
            [
                'question' => 'Zijn deze namen beschikbaar?',
                'answer' => 'Ze zijn willekeurig, dus controleer dit op de site die je wilt gebruiken.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Ja-of-nee-generator',
        'title' => 'Ja-of-nee-generator - Willekeurige beslisser',
        'description' => 'Kun je niet beslissen? Krijg een willekeurig antwoord ja of nee, met "misschien" als optie.',
        'faq' => [
            [
                'question' => 'Is het antwoord echt willekeurig?',
                'answer' => 'Ja. Elk antwoord heeft dezelfde kans, gekozen met de veilige generator voor willekeurige getallen van je browser.',
            ],
            [
                'question' => 'Kan het misschien zeggen?',
                'answer' => 'Ja. Zet "Misschien" aan.',
            ],
        ],
        'labels' => [
            'yes' => 'Ja',
            'no' => 'Nee',
            'maybe' => 'Misschien',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Waarheid of durf-generator',
        'title' => 'Waarheid of durf-generator - Willekeurige vragen & uitdagingen',
        'description' => 'Krijg willekeurige waarheidsvragen en durfopdrachten voor feestjes en spelavonden. Geschikt voor het hele gezin.',
        'faq' => [
            [
                'question' => 'Zijn de vragen geschikt voor het hele gezin?',
                'answer' => 'Ja. Alle vragen en opdrachten zijn geschikt voor vrienden en familie.',
            ],
            [
                'question' => 'In welke taal zijn de opdrachten?',
                'answer' => 'De vragen en opdrachten zijn in het Engels.',
            ],
        ],
        'labels' => [
            'truth' => 'Waarheid',
            'dare' => 'Durf',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Willekeurige tongbreker',
        'title' => 'Generator voor willekeurige tongbrekers',
        'description' => 'Krijg een willekeurige klassieke Engelse tongbreker om je uitspraak te oefenen of vrienden uit te dagen.',
        'faq' => [
            [
                'question' => 'Hoe moet ik ze gebruiken?',
                'answer' => 'Zeg elke tongbreker drie keer, telkens sneller. Ze zijn geweldig om spraak te oefenen en op te warmen voor presentaties.',
            ],
            [
                'question' => 'In welke taal zijn ze?',
                'answer' => 'Dit zijn klassieke Engelse tongbrekers.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Willekeurige spreuk-generator',
        'title' => 'Willekeurige spreuk-generator - Engelse spreekwoorden',
        'description' => 'Krijg een willekeurig traditioneel Engels spreekwoord als inspiratie, les of schrijfopdracht.',
        'faq' => [
            [
                'question' => 'Waar komen de spreekwoorden vandaan?',
                'answer' => 'Het zijn bekende traditionele Engelse gezegden.',
            ],
            [
                'question' => 'Kan ik er nog een krijgen?',
                'answer' => 'Ja. Klik op Genereren voor een nieuw spreekwoord.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Willekeurige quiz-generator',
        'title' => 'Willekeurige quizvragen met antwoorden',
        'description' => 'Krijg willekeurige algemene kennisvragen met antwoorden voor quizzen en spelavonden.',
        'faq' => [
            [
                'question' => 'Welke onderwerpen komen aan bod?',
                'answer' => 'Wetenschap, aardrijkskunde, natuur, het menselijk lichaam, getallen en meer.',
            ],
            [
                'question' => 'In welke taal zijn de vragen?',
                'answer' => 'De vragen zijn in het Engels.',
            ],
        ],
        'labels' => [
            'question' => 'Vraag',
            'answer' => 'Antwoord',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Willekeurige woord-generator',
        'title' => 'Willekeurige woord-generator - zelfstandige naamwoorden, Franse en Spaanse woorden',
        'description' => 'Krijg willekeurige Engelse zelfstandige naamwoorden, bijvoeglijke naamwoorden of werkwoorden, of Franse en Spaanse woorden met hun betekenis.',
        'faq' => [
            [
                'question' => 'Waarvoor kan ik willekeurige woorden gebruiken?',
                'answer' => 'Voor tekenopdrachten, schrijfideeën, woordspellen, namen en taaloefening.',
            ],
            [
                'question' => 'Hebben de Franse en Spaanse woorden vertalingen?',
                'answer' => 'Ja. Elk woord toont zijn Engelse betekenis tussen haakjes.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Willekeurige Japanse naam-generator',
        'title' => 'Willekeurige Japanse naam-generator met kanji',
        'description' => 'Krijg willekeurige Japanse namen in kanji met hun romaji-uitspraak, gebaseerd op veelvoorkomende familie- en voornamen.',
        'faq' => [
            [
                'question' => 'Zijn dit echte Japanse namen?',
                'answer' => 'Ja. Ze combineren veelvoorkomende Japanse familienamen en populaire voornamen.',
            ],
            [
                'question' => 'Waarom staat de achternaam eerst?',
                'answer' => 'In het Japans komt de achternaam eerst. De romaji tussen haakjes volgt de volgorde met voornaam eerst, die gebruikelijk is in het Engels.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasy naam-generator',
        'title' => 'Fantasy naam-generator - dwerg, tovenaar, vampier en D&D-namen',
        'description' => 'Maak namen voor fantasypersonages: elfen, dwergen, tovenaars, vampiers, dragonborn, tieflings, goden en meer.',
        'faq' => [
            [
                'question' => 'Zijn de namen uniek?',
                'answer' => 'Ze zijn opgebouwd uit lettergrepen en titels, dus je krijgt veel nieuwe combinaties.',
            ],
            [
                'question' => 'Kan ik ze gebruiken in mijn spel of boek?',
                'answer' => 'Ja. De namen worden gegenereerd, dus gebruik ze zoals je wilt.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Plaatsnaam-generator',
        'title' => 'Fantasy namen-generator voor steden, koninkrijken en scholen',
        'description' => 'Genereer namen voor steden, koninkrijken, bezienswaardigheden, magische scholen en scholen, plus ideeën voor verhaallocaties.',
        'faq' => [
            [
                'question' => 'Wat is een verhaallocatie?',
                'answer' => 'Een idee in één zin over waar een verhaal zich afspeelt, zoals een zwevende stad waar al honderd jaar geen regen is gevallen.',
            ],
            [
                'question' => 'Kan ik de namen gebruiken in mijn game of boek?',
                'answer' => 'Ja. De namen zijn gegenereerd, dus je kunt ze gebruiken zoals je wilt.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Boektitel Generator',
        'title' => 'Boektitel Generator - Fantasy, Mystery, Romance & Sciencefiction',
        'description' => 'Krijg ideeën voor boektitels voor fantasy-, mystery-, romance-, sciencefiction- en thrillerverhalen.',
        'faq' => [
            [
                'question' => 'Zijn dit titels van echte boeken?',
                'answer' => 'Nee. Ze zijn gemaakt met sjablonen, al kan een korte titel toevallig overeenkomen met een bestaand boek.',
            ],
            [
                'question' => 'Kan ik een genre kiezen?',
                'answer' => 'Ja, of kies Alle voor een mix.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween Kostuum Generator',
        'title' => 'Willekeurige Halloween Kostuumidee Generator',
        'description' => 'Krijg willekeurige Halloween-kostuumideeën voor één persoon of een hele groep.',
        'faq' => [
            [
                'question' => 'Wat voor soort ideeën geeft het?',
                'answer' => 'Een twist plus een klassiek personage, zoals een disco-vampier of een slaperige mummie.',
            ],
            [
                'question' => 'Heeft het groepskostuums?',
                'answer' => 'Ja. Zet Groepskostuum aan voor ideeën voor vrienden en gezinnen.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Willekeurige Sportgenerator',
        'title' => 'Willekeurige Sportgenerator',
        'description' => 'Kies willekeurige sporten voor spelletjes, gymlessen, tekenopdrachten of om iets nieuws te proberen.',
        'faq' => [
            [
                'question' => 'Hoeveel sporten zijn er?',
                'answer' => 'Meer dan 60, van boogschieten tot yoga.',
            ],
            [
                'question' => 'Kan het kiezen zonder herhalingen?',
                'answer' => 'Ja. Elke lijst herhaalt nooit een sport.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Lengteomrekenaar',
        'title' => 'Lengteomrekenaar: Meters, Voet, Inches, Mijlen & meer',
        'description' => 'Reken metrische en imperiale lengtes om: millimeters, centimeters, meters, kilometers, inches, voet, yards, mijlen en zeemijlen.',
        'faq' => [
            [
                'question' => 'Hoeveel centimeter zit er in een inch?',
                'answer' => 'Precies 2,54. Een inch is sinds 1959 gedefinieerd als 25,4 mm.',
            ],
            [
                'question' => 'Kan ik eenheden door elkaar gebruiken in één lijst?',
                'answer' => 'Ja. Voeg een eenheid toe na een getal, zoals 6 ft of 12 in, en die regel wordt omgerekend vanaf die eenheid.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'weight-converter' => [
        'name' => 'Gewichtsomrekenaar',
        'title' => 'Gewichtsomrekenaar: Kilogram, Pond, Ons, Stone & meer',
        'description' => 'Reken gewicht en massa om tussen gram, kilogram, ton, ons, pond, stone, Amerikaanse en Britse ton en karaat.',
        'faq' => [
            [
                'question' => 'Hoeveel pond zit er in een kilogram?',
                'answer' => 'Ongeveer 2,2046. Een pond is precies 0,45359237 kg.',
            ],
            [
                'question' => 'Wat is het verschil tussen een Amerikaanse ton en een Britse ton?',
                'answer' => 'Een Amerikaanse (short) ton is 2.000 lb, ongeveer 907 kg. Een Britse (long) ton is 2.240 lb, ongeveer 1.016 kg. Een metrieke ton is 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'volume-converter' => [
        'name' => 'Volume-omrekenaar',
        'title' => 'Volume-omrekenaar: liters, gallons, koppen, fluid ounces en meer',
        'description' => 'Reken vloeibare en keukenvolumes om tussen milliliters, liters, kubieke meters, theelepels, eetlepels, koppen, pints, quarts en Amerikaanse of Britse gallons.',
        'faq' => [
            [
                'question' => 'Zijn Amerikaanse en Britse gallons hetzelfde?',
                'answer' => 'Nee. Een Amerikaanse gallon is ongeveer 3,785 L en een Britse (imperial) gallon ongeveer 4,546 L. Ook pints en fluid ounces verschillen, dus kies de juiste.',
            ],
            [
                'question' => 'Welke kop wordt gebruikt?',
                'answer' => 'De Amerikaanse customary cup, 1/16 van een Amerikaanse gallon, ongeveer 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'area-converter' => [
        'name' => 'Oppervlakte-omrekenaar',
        'title' => 'Oppervlakte-omrekenaar: vierkante meters, vierkante voet, acres, hectares en meer',
        'description' => 'Reken oppervlakte om tussen vierkante millimeters, centimeters, meters en kilometers, hectare, vierkante inches, voet, yard en mijl, en acres.',
        'faq' => [
            [
                'question' => 'Hoeveel vierkante voet zitten er in een vierkante meter?',
                'answer' => 'Ongeveer 10,764.',
            ],
            [
                'question' => 'Hoe groot is een acre?',
                'answer' => '43.560 vierkante voet, ongeveer 4.047 m² of 0,405 hectare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'time-converter' => [
        'name' => 'Tijdomrekenaar',
        'title' => 'Tijdseenheid-omrekenaar: seconden, minuten, uren, dagen, jaren en meer',
        'description' => 'Reken tijdsduren om tussen nanoseconden, milliseconden, seconden, minuten, uren, dagen, weken, maanden, jaren, decennia en eeuwen.',
        'faq' => [
            [
                'question' => 'Hoe lang is een maand of een jaar hier?',
                'answer' => 'Een gemiddeld Gregoriaans jaar van 365,2425 dagen, en een maand is een twaalfde daarvan, ongeveer 30,44 dagen. Gebruik dagen voor exacte kalenderperiodes.',
            ],
            [
                'question' => 'Kan ik een timestamp omzetten naar een datum?',
                'answer' => 'Gebruik daarvoor de Unix Timestamp-omrekenaar. Deze tool rekent tijdsduren om.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Temperatuuromrekenaar',
        'title' => 'Temperatuuromrekenaar: Celsius, Fahrenheit, Kelvin en Rankine',
        'description' => 'Reken temperaturen om tussen Celsius, Fahrenheit, Kelvin en Rankine.',
        'faq' => [
            [
                'question' => 'Wat is de formule voor Celsius naar Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Bijvoorbeeld: 20 °C is 68 °F.',
            ],
            [
                'question' => 'Kan ik negatieve temperaturen omrekenen?',
                'answer' => 'Ja. Typ een minteken, zoals -40. Bij -40 komen de Celsius- en Fahrenheitschaal samen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'speed-converter' => [
        'name' => 'Snelheidsomrekenaar',
        'title' => 'Snelheidsomrekenaar: km/u, mph, m/s, knopen & Mach',
        'description' => 'Reken snelheid om tussen meter per seconde, kilometer per uur, mijl per uur, knopen, voet per seconde en Mach.',
        'faq' => [
            [
                'question' => 'Hoe reken ik km/u om naar mph?',
                'answer' => 'Deel door 1,609344. Bijvoorbeeld: 100 km/u is ongeveer 62,14 mph.',
            ],
            [
                'question' => 'Welke snelheid is Mach 1 hier?',
                'answer' => '343 m/s, de geluidssnelheid in droge lucht bij 20 °C. De werkelijke waarde verandert met temperatuur en hoogte.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Gegevensopslagomrekenaar',
        'title' => 'Gegevensopslagomrekenaar: bytes, KB, MB, GB, TB & GiB',
        'description' => 'Reken bestands- en schijfgroottes om tussen bits, bytes, kilobytes, megabytes, gigabytes en terabytes, en hun binaire varianten KiB, MiB, GiB en TiB.',
        'faq' => [
            [
                'question' => 'Waarom toont mijn schijf van 1 TB ongeveer 931 GB?',
                'answer' => 'Schijffabrikanten gebruiken decimale eenheden (1 TB = 10¹² bytes) en veel systemen tonen binaire eenheden (1 TiB = 2⁴⁰ bytes). 1 TB is ongeveer 0,909 TiB, wat wordt weergegeven als "931 GB".',
            ],
            [
                'question' => 'Wat is het verschil tussen b en B?',
                'answer' => 'Een kleine b is een bit en een hoofdletter B is een byte, wat gelijk is aan 8 bits. Netwerksnelheden worden meestal in bits uitgedrukt.',
            ],
        ],
        'labels' => [
            'invalid' => 'Geen getal: :value',
            'invalid_unit' => 'Onbekende eenheid: :value',
            'unknown_unit' => 'Kies een eenheid om van en naar om te rekenen',
        ],
    ],

    'currency-converter' => [
        'name' => 'Valuta-omrekenaar',
        'title' => 'Valuta-omrekenaar: USD, EUR, GBP, JPY, VND en 60 valuta',
        'description' => 'Reken geld om tussen 60 valuta, waaronder de Amerikaanse dollar, euro, pond, yen en Vietnamese dong, met dagelijks bijgewerkte wisselkoersen.',
        'faq' => [
            [
                'question' => 'Hoe vaak worden de wisselkoersen bijgewerkt?',
                'answer' => 'Eén keer per dag. Het zijn middenkoersen, tussen de aan- en verkoopprijs, dus je bank of kaart kan een iets andere koers gebruiken.',
            ],
            [
                'question' => 'Kan ik een omrekening delen?',
                'answer' => 'Ja. Het paginaadres bevat bedrag en valuta, dus je kunt het als bladwijzer opslaan of de link versturen.',
            ],
        ],
        'labels' => [
            'amount' => 'Bedrag',
            'rate_updated' => 'Middenkoers · bijgewerkt :date',
            'common_amounts' => 'Veelgebruikte bedragen',
            'other_currencies' => 'In andere valuta',
            'invalid' => 'Geen bedrag: :value',
            'rates_unavailable' => 'De wisselkoersen konden niet worden geladen. Controleer je verbinding en probeer het opnieuw.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy-kostencalculator',
        'title' => 'Etsy-kostencalculator - Etsy-kosten, winst en break-evenprijs',
        'description' => 'Bereken de Etsy-kosten voor advertenties, transacties, betalingsverwerking en Offsite Ads, en zie je winst en marge bij elke verkoop.',
        'faq' => [
            [
                'question' => 'Welke kosten rekent Etsy per verkoop?',
                'answer' => 'Een advertentiekost van $0,20, een transactiekost van 6,5% over de artikelprijs plus verzendkosten en een betalingsverwerkingskost, die in de VS 3% + $0,25 bedraagt. Offsite Ads voegen 12% of 15% toe wanneer een advertentie de verkoop oplevert.',
            ],
            [
                'question' => 'Wat moet ik invullen als kosten?',
                'answer' => 'Alles wat het artikel je kost: materialen, verpakking en de verzendkosten die je betaalt. Laat verzendkosten of kosten op 0 staan als ze niet van toepassing zijn.',
            ],
            [
                'question' => 'Wat is de break-evenprijs?',
                'answer' => 'De laagste artikelprijs waarbij de verkoop alle Etsy-kosten en jouw kosten dekt, zodat je winst nul is.',
            ],
            [
                'question' => 'Zijn de kosten altijd exact?',
                'answer' => 'Ze volgen de gepubliceerde standaardtarieven van Etsy. In sommige landen komen er een regelgevende bedrijfskost of een valutaomrekeningskost bij en omzetbelasting is niet inbegrepen. Controleer daarom je Etsy-betaalrekening voor het uiteindelijke bedrag.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelprijs',
            'shipping' => 'Verzendkosten in rekening gebracht',
            'costs' => 'Jouw kosten',
        ],
        'labels' => [
            'order_total' => 'Ordertotaal',
            'total_fees' => 'Totale kosten',
            'of_order' => 'Je :percent van de bestelling',
            'costs' => 'Jouw kosten',
            'profit' => 'Winst',
            'margin' => 'Marge',
            'break_even' => 'Break-evenprijs',
            'break_even_hint' => 'Laagste prijs zonder verlies',
            'listing_fee' => 'Advertentiekosten',
            'transaction_fee' => 'Transactiekosten',
            'processing_fee' => 'Betalingsverwerking',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify-kostencalculator',
        'title' => 'Shopify-kostencalculator - Transactiekosten en winst per bestelling',
        'description' => 'Bereken de kaartkosten van Shopify Payments en transactiekosten van derden voor de abonnementen Basic, Grow en Advanced, en zie je winst per bestelling.',
        'faq' => [
            [
                'question' => 'Hoeveel houdt Shopify per verkoop in?',
                'answer' => 'Met Shopify Payments in de VS kosten online kaartbetalingen 2,9% + $0,30 bij Basic, 2,7% + $0,30 bij Grow en 2,5% + $0,30 bij Advanced.',
            ],
            [
                'question' => 'Wat zijn de transactiekosten van derden?',
                'answer' => 'Als je een andere betaalprovider gebruikt, zoals PayPal, rekent Shopify 2% bij Basic, 1% bij Grow en 0,6% bij Advanced, bovenop de eigen kosten van de provider.',
            ],
            [
                'question' => 'Is de maandprijs van het abonnement inbegrepen?',
                'answer' => 'Nee. De calculator toont de kosten per bestelling. Deel de maandprijs van je abonnement door je aantal bestellingen om de kosten per bestelling te zien.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelprijs',
            'shipping' => 'Verzendkosten in rekening gebracht',
            'costs' => 'Jouw kosten',
        ],
        'labels' => [
            'order_total' => 'Ordertotaal',
            'total_fees' => 'Totale kosten',
            'of_order' => ':percent van de bestelling',
            'costs' => 'Jouw kosten',
            'profit' => 'Winst',
            'margin' => 'Marge',
            'break_even' => 'Break-evenprijs',
            'break_even_hint' => 'Laagste prijs zonder verlies',
            'card_fee' => 'Kaartkosten',
            'third_party_fee' => 'Kosten van derden',
            'paypal_fee' => 'PayPal-kosten',
            'gateway_note' => 'De eigen kosten van je betaalprovider zijn niet inbegrepen.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay-kostencalculator',
        'title' => 'eBay-kostencalculator - Final value fees en winst',
        'description' => 'Bereken de eBay final value fees, de kosten per bestelling en de kosten van Promoted Listings, en zie je winst en break-evenprijs.',
        'faq' => [
            [
                'question' => 'Hoeveel bedraagt de eBay final value fee?',
                'answer' => 'Voor de meeste categorieën in de VS is dat 13,6% van het totaalbedrag dat de koper betaalt, tot $7.500, en 2,35% daarboven. Sommige categorieën hanteren andere tarieven, dus je kunt het percentage aanpassen.',
            ],
            [
                'question' => 'Wat zijn de kosten per bestelling?',
                'answer' => '$0,30 voor bestellingen van $10 of minder en $0,40 voor grotere bestellingen.',
            ],
            [
                'question' => 'Hoe worden Promoted Listings meegerekend?',
                'answer' => 'Vul je advertentietarief in. De calculator rekent dit over het totaalbedrag van de bestelling, zoals een gepromote verkoop ook wordt gefactureerd.',
            ],
            [
                'question' => 'Is omzetbelasting inbegrepen?',
                'answer' => 'Nee. eBay berekent de final value fee ook over de omzetbelasting die het int, dus je werkelijke kosten kunnen iets hoger uitvallen.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelprijs',
            'shipping' => 'Berekende verzendkosten',
            'costs' => 'Jouw kosten',
        ],
        'labels' => [
            'order_total' => 'Totaal bestelling',
            'total_fees' => 'Totale kosten',
            'of_order' => 'Percentage van de bestelling: :percent',
            'costs' => 'Jouw kosten',
            'profit' => 'Winst',
            'margin' => 'Marge',
            'break_even' => 'Break-evenprijs',
            'break_even_hint' => 'Laagste prijs zonder verlies',
            'final_value_fee' => 'Final value fee',
            'per_order_fee' => 'Kosten per bestelling',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal-kostencalculator',
        'title' => 'PayPal-kostencalculator - Kosten en welk bedrag je moet vragen',
        'description' => 'Bekijk hoeveel PayPal van een betaling afhoudt, of welk bedrag je moet aanvragen om na aftrek van kosten een exact bedrag te ontvangen.',
        'faq' => [
            [
                'question' => 'Hoeveel rekent PayPal?',
                'answer' => 'In de VS kosten PayPal Checkout-betalingen 3,49% + $0,49, kaartbetalingen 2,99% + $0,49 en betalingen voor goederen en diensten 2,99%. Bij internationale betalingen komt daar 1,5% bij.',
            ],
            [
                'question' => 'Hoe ontvang ik een exact bedrag?',
                'answer' => 'Kies "Bedrag om te vragen" en voer in wat je wilt ontvangen. De calculator berekent welk bedrag je moet vragen, zodat je na aftrek van de kosten precies dat bedrag krijgt.',
            ],
            [
                'question' => 'Welk betaaltype moet ik kiezen?',
                'answer' => 'PayPal Checkout voor betalingen via een PayPal-knop op je website, kaartbetaling voor kaarten die via PayPal worden betaald, en goederen en diensten voor betalingen die vanaf een PayPal-account naar jou worden verstuurd.',
            ],
        ],
        'fields' => [
            'amount' => 'Betaalbedrag',
            'target' => 'Bedrag dat je wilt ontvangen',
        ],
        'labels' => [
            'payment' => 'Betaling',
            'fee' => 'PayPal-kosten',
            'you_receive' => 'Je ontvangt',
            'request' => 'Bedrag om te vragen',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Winstmargecalculator',
        'title' => 'Winstmargecalculator - Marge, opslag & verkoopprijs',
        'description' => 'Bereken winst, marge en opslag op basis van kostprijs en verkoopprijs, of bepaal de verkoopprijs voor een gewenste marge of opslag.',
        'faq' => [
            [
                'question' => 'Wat is het verschil tussen marge en opslag?',
                'answer' => 'Marge is de winst als percentage van de verkoopprijs. Opslag is de winst als percentage van de kostprijs. Een artikel van $40 dat voor $100 wordt verkocht, heeft een marge van 60% en een opslag van 150%.',
            ],
            [
                'question' => 'Hoe bereken ik de prijs voor een gewenste marge?',
                'answer' => 'Kies "Prijs op basis van marge" en voer de kostprijs en de gewenste marge in. De prijs is kostprijs ÷ (1 − marge).',
            ],
            [
                'question' => 'Waarom kan de marge niet 100% zijn?',
                'answer' => 'Een marge van 100% betekent dat het artikel niets kost, dus met een echte kostprijs kun je die met geen enkele prijs bereiken.',
            ],
        ],
        'fields' => [
            'cost' => 'Kostprijs',
            'price' => 'Verkoopprijs',
            'margin' => 'Gewenste marge',
            'markup' => 'Gewenste opslag',
        ],
        'labels' => [
            'margin_too_high' => 'De marge moet lager zijn dan 100%',
            'cost' => 'Kostprijs',
            'price' => 'Prijs',
            'profit' => 'Winst',
            'margin' => 'Marge',
            'markup' => 'Opslag',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Leningcalculator',
        'title' => 'Leningcalculator - Maandlast, rente en looptijd',
        'description' => 'Bereken de maandlast, de totale rente en de totale kosten van een lening en zie hoe extra aflossingen de looptijd verkorten.',
        'faq' => [
            [
                'question' => 'Hoe wordt de maandlast berekend?',
                'answer' => 'Er wordt de standaard annuïteitenformule gebruikt: betaling = P × r ÷ (1 − (1 + r)^−n), waarbij P het geleende bedrag is, r de maandelijkse rente (jaarrente ÷ 12) en n het aantal maanden.',
            ],
            [
                'question' => 'Wat doet een extra maandelijkse betaling?',
                'answer' => 'Elk extra bedrag gaat direct naar de hoofdsom, waardoor er elke maand minder rente wordt opgebouwd. De lening is eerder afgelost en kost in totaal minder.',
            ],
            [
                'question' => 'Zijn kosten, verzekeringen of belastingen inbegrepen?',
                'answer' => 'Nee. De berekening omvat de hoofdsom en rente bij een vaste rente. Tel eventuele leningkosten, verzekeringen of onroerendezaakbelasting er apart bij op.',
            ],
            [
                'question' => 'Wat als de rente 0% is?',
                'answer' => 'Het geleende bedrag wordt simpelweg gedeeld door het aantal maanden en er wordt geen rente in rekening gebracht.',
            ],
        ],
        'fields' => [
            'amount' => 'Leenbedrag',
            'rate' => 'Jaarlijkse rente',
            'term_years' => 'Looptijd (jaren)',
            'term_months' => 'Looptijd (maanden)',
            'extra' => 'Extra maandelijkse aflossing',
        ],
        'labels' => [
            'term_required' => 'Voer een looptijd van minimaal 1 maand in',
            'term_too_long' => 'De looptijd mag maximaal 100 jaar zijn',
            'monthly_payment' => 'Maandlast',
            'includes_extra' => 'Inclusief :amount extra',
            'total_interest' => 'Totale rente',
            'of_total' => 'Dat is :percent van het totaal betaalde bedrag',
            'interest_saved' => 'Een rentebesparing van :amount',
            'total_paid' => 'Totaal betaald',
            'payoff_time' => 'Aflostijd',
            'payments' => 'Aantal maandelijkse betalingen: :count',
            'time_saved' => ':time eerder',
            'principal' => 'Leenbedrag',
            'interest' => 'Rente',
            'note' => 'Uitgaande van een vaste rente, maandelijkse betalingen en geen kosten.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Hypotheekcalculator',
        'title' => 'Hypotheekcalculator - Maandlast inclusief belastingen en verzekering',
        'description' => 'Bereken je maandelijkse hypotheeklast op basis van de woningprijs, eigen inbreng, rente en looptijd, inclusief onroerendezaakbelasting, verzekering en VvE-bijdrage.',
        'faq' => [
            [
                'question' => 'Wat is inbegrepen in de maandlast?',
                'answer' => 'Aflossing en rente op de lening, plus een twaalfde van de jaarlijkse onroerendezaakbelasting en woonverzekering, plus eventuele maandelijkse VvE-bijdrage.',
            ],
            [
                'question' => 'Hoeveel eigen inbreng heb ik nodig?',
                'answer' => 'Dat hangt af van de geldverstrekker en het type lening. 20% is gebruikelijk omdat je dan meestal geen private hypotheekverzekering (PMI) nodig hebt, maar bij veel leningen volstaat minder.',
            ],
            [
                'question' => 'Is PMI inbegrepen?',
                'answer' => 'Nee. Als je eigen inbreng onder de 20% ligt, kan je geldverstrekker PMI toevoegen. Tel de jaarlijkse kosten op bij het veld voor de woonverzekering om ze mee te rekenen.',
            ],
            [
                'question' => 'Werkt dit ook voor hypotheken met een variabele rente?',
                'answer' => 'Er wordt uitgegaan van een vaste rente voor de hele looptijd. Bij een hypotheek met variabele rente toont de calculator alleen de betaling bij de huidige rente.',
            ],
        ],
        'fields' => [
            'price' => 'Woningprijs',
            'down_payment' => 'Eigen inbreng',
            'rate' => 'Jaarlijks rentepercentage',
            'term_years' => 'Looptijd van de lening (jaren)',
            'property_tax' => 'Onroerendezaakbelasting per jaar',
            'insurance' => 'Opstal- en woonverzekering per jaar',
            'hoa' => 'VvE-bijdrage per maand',
        ],
        'labels' => [
            'down_payment_too_high' => 'De eigen inbreng kan maximaal 100% zijn',
            'term_required' => 'Voer een looptijd van minimaal 1 jaar in',
            'monthly_payment' => 'Maandelijkse betaling',
            'principal_interest' => 'Aflossing en rente',
            'of_payment' => ':percent van de betaling',
            'loan_amount' => 'Leenbedrag',
            'down_payment_amount' => ':amount eigen inbreng',
            'total_interest' => 'Totale rente',
            'over_term' => 'Over :count maandelijkse betalingen',
            'property_tax' => 'Onroerendezaakbelasting',
            'insurance' => 'Woonverzekering',
            'hoa' => 'VvE-bijdrage',
            'taxes_fees' => 'Belastingen, verzekering en VvE',
            'note' => 'Er wordt uitgegaan van een vaste rente. Hypotheekverzekering (PMI) en afsluitkosten zijn niet inbegrepen.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Samengestelde rente berekenen',
        'title' => 'Samengestelde rente berekenen - spaar- en beleggingsgroei',
        'description' => 'Bekijk hoe een startbedrag en maandelijkse inleg groeien met samengestelde rente, jaarlijks, per kwartaal, maandelijks of dagelijks samengesteld.',
        'faq' => [
            [
                'question' => 'Wat is samengestelde rente?',
                'answer' => 'Rente die aan je saldo wordt toegevoegd en daarna zelf ook rente oplevert. Na verloop van tijd groeit de rente op rente sneller dan de stortingen.',
            ],
            [
                'question' => 'Wat verandert de samenstellingsfrequentie?',
                'answer' => 'Hoe vaak de rente wordt bijgeschreven. Hoe vaker dat gebeurt, hoe meer je verdient bij hetzelfde rentepercentage: 7% maandelijks samengesteld is een effectieve 7,23% per jaar.',
            ],
            [
                'question' => 'Wanneer wordt de inleg toegevoegd?',
                'answer' => 'Aan het einde van elke maand. Elke inleg levert dan rente op over de resterende maanden.',
            ],
            [
                'question' => 'Zijn belastingen of inflatie meegerekend?',
                'answer' => 'Nee. Het resultaat is het saldo vóór belastingen, kosten en inflatie.',
            ],
        ],
        'fields' => [
            'principal' => 'Startbedrag',
            'contribution' => 'Maandelijkse inleg',
            'rate' => 'Jaarlijks rentepercentage',
            'years' => 'Jaren',
        ],
        'labels' => [
            'years_too_long' => 'Voer maximaal 100 jaar in',
            'final_balance' => 'Eindsaldo',
            'interest_earned' => 'Verdiende rente',
            'of_balance' => 'Dit is :percent van het eindsaldo',
            'total_contributions' => 'Totale stortingen',
            'effective_rate' => 'Effectief jaarrendement',
            'effective_rate_hint' => 'Rente inclusief samengestelde rente',
            'principal' => 'Startbedrag',
            'contributions' => 'Maandelijkse stortingen',
            'interest' => 'Rente',
            'note' => 'Stortingen worden aan het einde van elke maand toegevoegd. Belastingen, kosten en inflatie zijn niet meegerekend.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Spaardoel berekenen',
        'title' => 'Spaardoel berekenen - Hoeveel moet ik per maand sparen?',
        'description' => 'Bereken hoeveel je per maand moet sparen om vóór een bepaalde datum je spaardoel te halen, rekening houdend met wat je al hebt gespaard en de rente die dit oplevert.',
        'faq' => [
            [
                'question' => 'Hoe wordt de maandelijkse inleg berekend?',
                'answer' => 'Je huidige spaargeld groeit met rente tot de einddatum. De rekentool zoekt de vaste maandelijkse inleg die de rest van het doel dekt, inclusief de rente die deze stortingen opbrengen.',
            ],
            [
                'question' => 'Wat als ik geen rente krijg?',
                'answer' => 'Vul 0% in. De maandelijkse inleg is dan het nog benodigde bedrag gedeeld door het aantal maanden.',
            ],
            [
                'question' => 'Waarom is de maandelijkse inleg 0?',
                'answer' => 'Je huidige spaargeld haalt het doel met de rente die het oplevert op eigen kracht, dus er zijn geen stortingen nodig.',
            ],
        ],
        'fields' => [
            'goal' => 'Spaardoel',
            'current' => 'Huidig spaargeld',
            'rate' => 'Jaarlijkse rente',
            'years' => 'Aantal jaren om het doel te bereiken',
        ],
        'labels' => [
            'years_required' => 'Vul minimaal 1 jaar in',
            'years_too_long' => 'Vul maximaal 100 jaar in',
            'monthly_deposit' => 'Maandelijkse inleg',
            'for_months' => 'Gedurende :count maanden',
            'total_deposits' => 'Totale stortingen',
            'interest_earned' => 'Ontvangen rente',
            'final_balance' => 'Eindsaldo',
            'reached_without_deposits' => 'Je huidige spaargeld haalt het doel op eigen kracht',
            'current' => 'Huidig spaargeld',
            'deposits' => 'Maandelijkse stortingen',
            'interest' => 'Rente',
            'note' => 'De rente wordt maandelijks samengesteld en stortingen vinden plaats aan het einde van elke maand.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI-calculator',
        'title' => 'ROI-calculator - Rendement op investering & geannualiseerde ROI',
        'description' => 'Bereken het rendement op investering, de winst of het verlies en de geannualiseerde ROI op basis van het geïnvesteerde bedrag, het terugontvangen bedrag en de looptijd.',
        'faq' => [
            [
                'question' => 'Hoe wordt ROI berekend?',
                'answer' => 'ROI = (terugontvangen bedrag − geïnvesteerd bedrag) ÷ geïnvesteerd bedrag. Een investering van 10.000 die 15.000 oplevert, heeft een ROI van 50%.',
            ],
            [
                'question' => 'Wat is geannualiseerde ROI?',
                'answer' => 'Het jaarlijkse groeipercentage dat hetzelfde resultaat geeft, ook wel CAGR genoemd: (terugontvangen ÷ geïnvesteerd)^(1 ÷ jaren) − 1. Zo kun je investeringen met verschillende looptijden vergelijken.',
            ],
            [
                'question' => 'Kan ROI negatief zijn?',
                'answer' => 'Ja. Als je minder terugkrijgt dan je hebt ingelegd, is de ROI negatief en laat die zien welk deel je bent kwijtgeraakt.',
            ],
        ],
        'fields' => [
            'invested' => 'Geïnvesteerd bedrag',
            'returned' => 'Terugontvangen bedrag',
            'years' => 'Aantal jaren aangehouden',
        ],
        'labels' => [
            'invested_required' => 'Vul het geïnvesteerde bedrag in',
            'roi' => 'ROI',
            'gain' => 'Winst',
            'annualized_roi' => 'Geannualiseerde ROI',
            'annualized_hint' => 'Vul het aantal jaren in om dit te zien',
            'multiple' => 'Vermogensmultiple',
            'returned' => 'Terugontvangen bedrag',
            'invested' => 'Geïnvesteerd bedrag',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtuele piano',
        'title' => 'Virtuele piano - Speel online piano met je toetsenbord',
        'description' => 'Speel piano in je browser met muis, touchscreen, computertoetsenbord of MIDI-keyboard en zie de naam van elke noot en elk akkoord dat je speelt.',
        'faq' => [
            [
                'question' => 'Met welke toetsen van mijn computer speel ik piano?',
                'answer' => 'A, S, D, F, G, H, J, K, L en ; spelen de witte toetsen en W, E, T, Y, U, O en P spelen de zwarte toetsen. Met Z en X ga je een octaaf omlaag en omhoog.',
            ],
            [
                'question' => 'Waarom klinken sommige akkoorden niet vanaf mijn computertoetsenbord?',
                'answer' => 'Veel computertoetsenborden kunnen bepaalde combinaties van drie of meer toetsen tegelijk niet doorgeven. Met aanraking of een MIDI-keyboard heb je die beperking niet.',
            ],
            [
                'question' => 'Kan ik een echte digitale piano aansluiten?',
                'answer' => 'Ja, als die USB- of Bluetooth-MIDI heeft en je browser Web MIDI ondersteunt, zoals Chrome, Edge en Firefox. De verbindingsknop is verborgen als je browser dit niet ondersteunt.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotoetsenbord',
            'playing' => 'Je speelt',
            'octave' => 'Computertoetsen beginnen bij',
            'octave_down' => 'Een octaaf omlaag',
            'octave_up' => 'Een octaaf omhoog',
            'connect_midi' => 'MIDI-keyboard verbinden',
            'midi_connected' => 'Verbonden: :name',
            'midi_none' => 'Geen MIDI-keyboard gevonden. Sluit er een aan en het maakt vanzelf verbinding.',
            'midi_denied' => 'De browser heeft MIDI-toegang geblokkeerd. Sta dit toe in de sitevoorkeuren en probeer het opnieuw.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Pianoakkoorden zoeken',
        'title' => 'Pianoakkoorden zoeken - Akkoorden, noten en omkeringen',
        'description' => 'Zie uit welke pianotoetsen een akkoord bestaat. Kies een grondtoon, een akkoordsoort en een omkering voor de noten, het akkoordsymbool en het geluid.',
        'faq' => [
            [
                'question' => 'Wat is een omkering?',
                'answer' => 'Hetzelfde akkoord met een andere noot onderaan. C majeur is C–E–G in grondligging, E–G–C in eerste omkering en G–C–E in tweede omkering.',
            ],
            [
                'question' => 'Wat betekent de schuine streep in C/E?',
                'answer' => 'De letter na de schuine streep is de laagste noot. C/E is een C-majeurakkoord met E onderaan, dus de eerste omkering.',
            ],
            [
                'question' => 'Waarom heet een zwarte toets in het ene akkoord D♭ en in het andere C♯?',
                'answer' => 'Het is dezelfde toets. De naam hangt af van het akkoord, omdat elke akkoordnoot een eigen letter gebruikt. De zoeker kiest de naam van de grondtoon met de minste kruisen en mollen.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotoetsenbord',
            'inversion_missing' => 'Dit akkoord heeft hier geen derde omkering, dus de tweede omkering wordt getoond.',
            'play_chord' => 'Akkoord spelen',
            'play_notes' => 'Noot voor noot',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Pianoschalen zoeken',
        'title' => 'Pianoschalen zoeken - Toonladders, noten en vingerzetting',
        'description' => 'Zie de toetsen, noten en vingernummers van majeur-, mineur-, pentatonische, blues- en modale toonladders op de piano en hoor ze afspelen.',
        'faq' => [
            [
                'question' => 'Wat betekenen de vingernummers?',
                'answer' => 'Met beide handen tel je vanaf de duim: 1 is de duim, 2 de wijsvinger, 3 de middelvinger, 4 de ringvinger en 5 de pink.',
            ],
            [
                'question' => 'Is dit de enige juiste vingerzetting?',
                'answer' => 'Nee. Het is een veelgebruikte vingerzetting voor één octaaf omhoog; speel haar omgekeerd om omlaag te gaan. Docenten en boeken verschillen bij sommige toonladders en bij langere runs verandert de vinger op de hoogste noot.',
            ],
            [
                'question' => 'Wat is het verschil tussen de mineurtoonladders?',
                'answer' => 'Natuurlijk mineur gebruikt de noten van de voortekening. Harmonisch mineur verhoogt de 7e noot. Melodisch mineur verhoogt de 6e en 7e noot; traditioneel wordt die omhoog zo gespeeld en omlaag als natuurlijk mineur. Hier wordt hij beide kanten op hetzelfde gespeeld.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotoetsenbord',
            'notes' => 'Noten',
            'degrees' => 'Trappen',
            'finger_numbers' => '1 is de duim en 5 is de pink.',
            'no_fingering' => 'Vingerzetting wordt getoond voor de majeur-, natuurlijke mineur- en harmonische mineurtoonladder.',
            'play_scale' => 'Toonladder afspelen',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Pianonoten-trainer',
        'title' => 'Pianonoten-trainer - Oefen met het lezen van bladmuziek',
        'description' => 'Leer pianonoten lezen. Bekijk een noot in de G- of F-sleutel, druk op de juiste toets en houd je nauwkeurigheid en reeks bij.',
        'faq' => [
            [
                'question' => 'Hoe wordt de score geteld?',
                'answer' => 'Alleen je eerste poging bij elke noot telt mee. Een hint gebruiken telt als een fout en een noot overslaan verandert de score niet.',
            ],
            [
                'question' => 'Maakt het octaaf uit?',
                'answer' => 'Ja. Elke plek op het notenbalk is precies één toets, dus de juiste letter in een ander octaaf wordt fout gerekend. Elke C op het toetsenbord heeft een label, zodat je makkelijker je weg vindt.',
            ],
            [
                'question' => 'Kan ik antwoorden op mijn eigen piano?',
                'answer' => 'Ja, met een digitale piano die via MIDI is aangesloten, in een browser die dit ondersteunt, zoals Chrome, Edge of Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Pianotoetsenbord',
            'staff' => 'Notenbalk met één noot om te lezen',
            'prompt' => 'Welke toets is deze noot?',
            'correct_answer' => 'Goed, het is :note',
            'wrong_answer' => 'Dat was :note. Probeer het opnieuw.',
            'score' => 'Eerste poging',
            'accuracy' => 'Nauwkeurigheid',
            'streak' => 'Reeks',
            'best_streak' => 'Beste reeks',
            'hint' => 'Toets tonen',
            'skip' => 'Overslaan',
            'reset' => 'Opnieuw beginnen',
            'connect_midi' => 'MIDI-keyboard verbinden',
            'midi_connected' => 'Verbonden: :name',
            'midi_none' => 'Geen MIDI-keyboard gevonden. Sluit er een aan en het maakt automatisch verbinding.',
            'midi_denied' => 'De browser heeft MIDI-toegang geblokkeerd. Sta het toe in de site-instellingen en probeer het opnieuw.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronoom',
        'title' => 'Online metronoom - Gratis BPM-klik met tap-tempo',
        'description' => 'Houd een vast tempo aan met een online metronoom van 30 tot 250 BPM, met een geaccentueerde eerste tel, onderverdelingen en tap-tempo.',
        'faq' => [
            [
                'question' => 'Wat betekent BPM?',
                'answer' => 'Beats per minute, oftewel slagen per minuut. Bij 60 BPM is er elke seconde één tel en bij 120 BPM twee.',
            ],
            [
                'question' => 'Hoe vind ik het tempo van een nummer?',
                'answer' => 'Druk op Tap bij elke tel. Na een paar tikken toont de metronoom het gemiddelde tempo. Wacht twee seconden om opnieuw te beginnen.',
            ],
            [
                'question' => 'Op welk tempo moet ik oefenen?',
                'answer' => 'Begin op een snelheid waarbij je geen fouten maakt, ook al voelt dat langzaam. Verhoog het met 2 tot 5 BPM zodra je de passage meerdere keren achter elkaar foutloos kunt spelen.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM langzamer',
            'faster' => '1 BPM sneller',
            'start' => 'Start',
            'stop' => 'Stop',
            'tap' => 'Tempo tikken',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Procentenrekenmachine',
        'title' => 'Procentenrekenmachine - Percentage van, verhoging en korting',
        'description' => 'Bereken een percentage van een getal, hoeveel procent het ene getal van het andere is, een procentuele verandering of een prijs na korting of verhoging.',
        'faq' => [
            [
                'question' => 'Hoe bereken ik een percentage van een getal?',
                'answer' => 'Vermenigvuldig het getal met het percentage en deel door 100. 20% van 150 is 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Hoe bereken ik een procentuele stijging?',
                'answer' => 'Trek het oude getal af van het nieuwe, deel door het oude getal en vermenigvuldig met 100. Van 80 naar 100 is (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Waarom kom ik na een stijging van 20% gevolgd door een daling van 20% niet weer op het begin uit?',
                'answer' => 'Elk percentage wordt van een ander getal genomen. 100 plus 20% is 120, en 20% van 120 is 24, dus je eindigt op 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Percentage',
            'number' => 'Getal',
            'part' => 'Deel',
            'whole' => 'Geheel',
            'from_value' => 'Oud getal',
            'to_value' => 'Nieuw getal',
        ],
        'labels' => [
            'result' => 'Resultaat',
            'remaining' => 'Restant',
            'increase' => 'Stijging',
            'decrease' => 'Daling',
            'difference' => 'Verschil',
            'added' => 'Toegevoegd',
            'saved' => 'Afgehaald',
            'percent' => 'Percentage',
            'number' => 'Getal',
            'part' => 'Deel',
            'whole' => 'Geheel',
            'from_value' => 'Oud getal',
            'to_value' => 'Nieuw getal',
            'formula' => 'Formule',
            'whole_required' => 'Het geheel mag niet 0 zijn',
            'from_required' => 'Het oude getal mag niet 0 zijn',
        ],
    ],

    'age-calculator' => [
        'name' => 'Leeftijdsberekening',
        'title' => 'Leeftijdsberekening - Exacte leeftijd in jaren, maanden en dagen',
        'description' => 'Bereken je exacte leeftijd in jaren, maanden en dagen op basis van je geboortedatum, plus het totale aantal dagen dat je geleefd hebt en de tijd tot je volgende verjaardag.',
        'faq' => [
            [
                'question' => 'Hoe wordt de leeftijd berekend?',
                'answer' => 'Er wordt eerst geteld hoeveel volledige jaren er sinds de geboortedatum zijn verstreken, daarna de volledige maanden en tot slot de overgebleven dagen. Er wordt rekening gehouden met schrikkeljaren en de verschillende lengtes van maanden.',
            ],
            [
                'question' => 'Kan ik mijn leeftijd op een andere datum berekenen?',
                'answer' => 'Ja. Wijzig de tweede datum in een willekeurige dag na de geboortedatum, in het verleden of de toekomst.',
            ],
            [
                'question' => 'Wat als ik op 29 februari geboren ben?',
                'answer' => 'In jaren zonder 29 februari rekent deze tool 28 februari als je verjaardag.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Geboortedatum',
            'on_date' => 'Leeftijd op deze datum',
        ],
        'labels' => [
            'age' => 'Leeftijd',
            'next_birthday' => 'Tijd tot volgende verjaardag',
            'born_on' => 'Geboren op',
            'total_months' => 'Totaal aantal maanden',
            'total_weeks' => 'Totaal aantal weken',
            'total_days' => 'Totaal aantal dagen',
            'total_hours' => 'Totaal aantal uren',
            'next_age' => 'Leeftijd op volgende verjaardag',
            'date_required' => 'Vul beide datums in',
            'birth_after' => 'De geboortedatum moet vóór de andere datum liggen',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI-calculator',
        'title' => 'BMI-calculator - Body Mass Index in kg of lb',
        'description' => 'Bereken je body mass index (BMI) op basis van lengte en gewicht, bekijk de categorie en vind het gezonde gewichtsbereik voor jouw lengte.',
        'faq' => [
            [
                'question' => 'Hoe wordt BMI berekend?',
                'answer' => 'BMI is je gewicht in kilogram gedeeld door het kwadraat van je lengte in meters. Bij 65 kg en 1,70 m is dat 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Welke categorieën moet ik kiezen?',
                'answer' => 'De WHO-categorieën worden internationaal gebruikt. Bij de Aziatisch-Pacifische categorieën begint overgewicht bij 23 en obesitas bij 25, omdat gezondheidsrisico\'s bij veel Aziatische bevolkingsgroepen al bij een lagere BMI optreden.',
            ],
            [
                'question' => 'Is BMI voor iedereen nauwkeurig?',
                'answer' => 'Nee. BMI maakt geen onderscheid tussen spier en vet, en kan daardoor misleidend zijn voor sporters en ouderen. Het is niet bedoeld voor zwangerschap, en voor kinderen heb je groeigrafieken nodig op basis van leeftijd en geslacht. Een arts kan je gezondheid goed beoordelen.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Lengte (cm)',
            'weight_kg' => 'Gewicht (kg)',
            'height_ft' => 'Lengte (voet)',
            'height_in' => 'Lengte (inch)',
            'weight_lb' => 'Gewicht (pond)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Gezond gewichtsbereik',
            'for_your_height' => 'voor jouw lengte',
            'underweight' => 'Ondergewicht',
            'healthy' => 'Gezond gewicht',
            'overweight' => 'Overgewicht',
            'obese' => 'Obesitas',
            'size_required' => 'Vul je lengte en gewicht in',
            'height_unlikely' => 'Controleer de lengte. Die moet tussen 50 en 300 cm liggen',
            'note' => 'Alleen voor volwassenen. BMI is een screeningsmaat, geen diagnose.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Afbeelding bijsnijden',
        'title' => 'Afbeeldingen online bijsnijden - gratis foto bijsnijden',
        'description' => 'Snijd een JPG-, PNG- of WebP-afbeelding bij door een kader te slepen, met vaste verhoudingen zoals vierkant, 16:9 en 4:5 of een exact formaat in pixels. Werkt in je browser.',
        'faq' => [
            [
                'question' => 'Hoe snijd ik bij op een exact formaat?',
                'answer' => 'Typ de breedte en hoogte in pixels en sleep het vak vervolgens naar het deel dat je wilt behouden.',
            ],
            [
                'question' => 'Vermindert bijsnijden de kwaliteit?',
                'answer' => 'Het deel dat je behoudt, wordt niet verkleind of vergroot. Een PNG blijft verliesvrij, terwijl een JPG of WebP opnieuw wordt opgeslagen in hoge kwaliteit.',
            ],
            [
                'question' => 'Wordt mijn afbeelding geüpload?',
                'answer' => 'Nee. De afbeelding wordt in je browser bijgesneden en verlaat je apparaat nooit.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Bijsnijdgebied: sleep het of gebruik de pijltoetsen om het te verplaatsen',
            'unsupported' => 'Je browser kan deze afbeelding niet openen. Probeer een PNG-, JPG-, GIF- of WebP-bestand',
            'original_size' => 'was :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Wachtwoordgenerator',
        'title' => 'Sterke wachtwoordgenerator - willekeurig en veilig',
        'description' => 'Genereer sterke willekeurige wachtwoorden. Kies de lengte en of je hoofdletters, kleine letters, cijfers en symbolen wilt gebruiken. Gemaakt in je browser.',
        'faq' => [
            [
                'question' => 'Hoe lang moet een wachtwoord zijn?',
                'answer' => 'Gebruik minimaal 12 tekens, en 16 of meer voor belangrijke accounts. Extra lengte maakt een wachtwoord sterker dan extra symbolen.',
            ],
            [
                'question' => 'Zijn deze wachtwoorden veilig te gebruiken?',
                'answer' => 'Ja. Ze komen uit de cryptografische willekeurige generator van je browser en worden nooit verzonden of opgeslagen. Bewaar het wachtwoord dat je gebruikt in een wachtwoordmanager.',
            ],
            [
                'question' => 'Wat zijn tekens die op elkaar lijken?',
                'answer' => 'Tekens die makkelijk te verwarren zijn: I, l en 1, en O, o en 0. Laat ze weg als iemand het wachtwoord met de hand moet overnemen of intypen.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Schakel minstens één soort teken in',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem ipsum-generator',
        'title' => 'Lorem ipsum-generator - plaatshoudertekst',
        'description' => 'Genereer lorem ipsum-plaatshoudertekst per alinea, zin of woord, als platte tekst of met HTML-alineatags.',
        'faq' => [
            [
                'question' => 'Wat is lorem ipsum?',
                'answer' => 'Door elkaar gehaald Latijn dat wordt gebruikt om een opmaak te vullen voordat de echte tekst klaar is. Het is gebaseerd op een werk van Cicero uit 45 v.Chr.',
            ],
            [
                'question' => 'Waarom geen echte tekst gebruiken?',
                'answer' => 'Leesbare tekst trekt de aandacht naar de inhoud. Met plaatshoudertekst kunnen mensen de opmaak, lettertypen en witruimte beoordelen.',
            ],
            [
                'question' => 'Kan ik het als HTML krijgen?',
                'answer' => 'Ja. Schakel de optie HTML-tags in om elke alinea in <p>-tags te plaatsen.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Tekstvergelijker',
        'title' => 'Tekstvergelijker - vergelijk twee teksten online',
        'description' => 'Vergelijk twee teksten en zie wat is toegevoegd, verwijderd of gewijzigd, regel voor regel en woord voor woord. Je tekst blijft in je browser.',
        'faq' => [
            [
                'question' => 'Wat betekenen de kleuren?',
                'answer' => 'Rode regels staan alleen in de originele tekst en groene regels alleen in de gewijzigde tekst. De woorden die binnen een regel verschillen, worden sterker gemarkeerd.',
            ],
            [
                'question' => 'Kan ik spaties of hoofdletters negeren?',
                'answer' => 'Ja. Schakel Spaties negeren of Hoofdletters negeren in, en regels die alleen daarin verschillen, tellen als gelijk.',
            ],
            [
                'question' => 'Wat krijg ik als ik op Kopiëren klik?',
                'answer' => 'Een unified diff, het formaat dat Git en patchtools gebruiken, met − voor verwijderde regels en + voor toegevoegde regels.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Plak hier de eerste versie',
            'placeholder_changed' => 'Plak hier de tweede versie',
            'empty' => 'Plak twee versies van een tekst om de verschillen te zien.',
            'identical' => 'De teksten zijn gelijk',
            'added' => 'Regels toegevoegd: :count',
            'removed' => 'Regels verwijderd: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex-tester',
        'title' => 'Regex-tester - Test reguliere expressies online',
        'description' => 'Test een reguliere expressie op je tekst. Zie elke overeenkomst gemarkeerd met positie en groepen, en bekijk een voorbeeld van een vervanging.',
        'faq' => [
            [
                'question' => 'Welke regex-syntaxis wordt gebruikt?',
                'answer' => 'JavaScript, zoals uitgevoerd door je browser. De meeste patronen werken hetzelfde in PHP, Python en Java, maar sommige functies verschillen, zoals lookbehind en benoemde groepen.',
            ],
            [
                'question' => 'Hoe gebruik ik groepen in de vervanging?',
                'answer' => 'Schrijf $1 voor de eerste groep, $2 voor de tweede, $<name> voor een benoemde groep en $& voor de hele overeenkomst.',
            ],
            [
                'question' => 'Waarom staat er dat mijn patroon te lang duurt?',
                'answer' => 'Geneste herhalingen zoals (a+)+ kunnen ervoor zorgen dat de engine enorm veel combinaties probeert. De test stopt na 2 seconden, zodat de pagina niet vastloopt.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'bijv. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Plak de tekst waarin je wilt zoeken',
            'placeholder_replacement' => 'bijv. $1',
            'hint_pattern' => 'Zonder slashes eromheen. Stel hierboven de vlaggen in.',
            'hint_replacement' => 'Optioneel. Vul dit in om de tekst na het vervangen te zien.',
            'empty' => 'Voer een patroon in om de overeenkomsten te zien.',
            'match_count' => 'Overeenkomsten: :count',
            'replaced' => 'Na het vervangen',
            'too_slow' => 'Dit patroon duurt te lang. Vereenvoudig het, bijvoorbeeld door geneste herhalingen te verwijderen.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML-, CSS- en JavaScript-minifier',
        'title' => 'HTML, CSS & JS minifier - Code online kleiner maken',
        'description' => 'Verwijder opmerkingen en overbodige spaties uit HTML, CSS of JavaScript, zodat pagina\'s sneller laden. De code wordt in je browser verwerkt.',
        'faq' => [
            [
                'question' => 'Verandert minificeren de werking van mijn code?',
                'answer' => 'Nee. Deze tool verwijdert alleen opmerkingen en witruimte die browsers negeren. Variabelen worden niet hernoemd en je code wordt niet herschreven.',
            ],
            [
                'question' => 'Kan ik geminificeerde code weer leesbaar maken?',
                'answer' => 'Ja, gebruik de Code Beautifier om weer regeleinden en inspringing toe te voegen. Opmerkingen zijn definitief verdwenen, dus bewaar je originele bestand.',
            ],
            [
                'question' => 'Waarom is het JavaScript-resultaat groter dan bij andere minifiers?',
                'answer' => 'Buildtools zoals Terser verkorten ook variabelenamen en herschrijven expressies. Dat bespaart meer, maar kan code breken die van namen afhankelijk is.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Dit JavaScript bevat een syntaxisfout',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML-formatter',
        'title' => 'YAML-formatter & validator - Inspringing online herstellen',
        'description' => 'Formatteer YAML met consistente inspringing, controleer op fouten en sorteer de sleutels. Opmerkingen, aanhalingstekens en getallen blijven zoals je ze schreef.',
        'faq' => [
            [
                'question' => 'Blijven mijn opmerkingen behouden?',
                'answer' => 'Ja. Opmerkingen blijven staan bij de sleutel of waarde waar ze bij horen. Lege regels worden verwijderd.',
            ],
            [
                'question' => 'Verandert formatteren mijn waarden?',
                'answer' => 'Nee. Waarden zoals 1.10, yes en 0o14 worden precies zo teruggeschreven als je ze typte, en tekst tussen aanhalingstekens blijft zo staan.',
            ],
            [
                'question' => 'Waarom accepteert YAML geen tabs?',
                'answer' => 'De YAML-standaard staat alleen spaties toe voor inspringing. Vervang elke tab door spaties en formatteer opnieuw.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ongeldige YAML',
            'comments_removed' => 'Opmerkingen konden in dit bestand niet behouden blijven',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Uitleg van cron-expressies',
        'title' => 'Uitleg van cron-expressies - Betekenis & volgende uitvoertijden',
        'description' => 'Plak een cron-schema om te zien wat elk veld betekent en wanneer het de volgende keren wordt uitgevoerd in jouw tijdzone.',
        'faq' => [
            [
                'question' => 'Wat betekenen de vijf velden?',
                'answer' => 'Van links naar rechts: minuut, uur, dag van de maand, maand en dag van de week. Een sterretje betekent elke waarde.',
            ],
            [
                'question' => 'Wat betekent */15?',
                'answer' => 'Elke 15 eenheden, beginnend bij de laagste waarde. In het minutenveld betekent het op 0, 15, 30 en 45 minuten na het hele uur.',
            ],
            [
                'question' => 'Waarom draait mijn taak op dagen die ik niet verwachtte?',
                'answer' => 'Als je zowel de dag van de maand als de dag van de week instelt, draait cron wanneer een van beide overeenkomt, niet alleen wanneer beide overeenkomen.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuut',
            'hour' => 'Uur',
            'day' => 'Dag van de maand',
            'month' => 'Maand',
            'weekday' => 'Dag van de week',
            'every_minute' => 'elke minuut',
            'every_hour' => 'elk uur',
            'every_day' => 'elke dag',
            'every_month' => 'elke maand',
            'every_weekday' => 'elke dag van de week',
            'either_day' => 'Wordt uitgevoerd wanneer de dag van de maand of de dag van de week overeenkomt.',
            'next_runs' => 'Volgende uitvoeringen',
            'never' => 'Dit schema wordt nooit uitgevoerd, omdat de datum niet bestaat.',
            'five_fields' => 'Een cron-schema heeft 5 velden nodig: ":line"',
            'seconds_field' => 'Dit lijkt op een schema met een secondenveld. Verwijder het eerste veld en gebruik 5 velden: ":line"',
            'invalid_field' => 'In :field is ":value" niet geldig',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML-entiteiten encoder en decoder',
        'title' => 'HTML-entiteiten encoder en decoder - HTML online escapen',
        'description' => 'Zet tekens zoals <, > en & om naar HTML-entiteiten zodat ze als tekst worden weergegeven, of zet entiteiten terug naar gewone tekens.',
        'faq' => [
            [
                'question' => 'Wanneer moet ik HTML coderen?',
                'answer' => 'Wanneer je op een pagina code of speciale tekens als tekst wilt tonen. Zonder coderen leest de browser <b> als een tag in plaats van het te tonen.',
            ],
            [
                'question' => 'Welke tekens worden altijd gecodeerd?',
                'answer' => 'De vijf tekens die in HTML een betekenis hebben: &, <, >, " en \'. Schakel de optie in om ook accenten, symbolen en emoji te coderen.',
            ],
            [
                'question' => 'Maakt coderen gebruikersinvoer veilig?',
                'answer' => 'Het is veilig voor tekst tussen tags en in attributen tussen aanhalingstekens. Binnen scripts, stijlen of links is het niet genoeg, gebruik daar de eigen escaping van je framework.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Dubbele regels verwijderen',
        'title' => 'Dubbele regels online verwijderen - lijst opschonen',
        'description' => 'Verwijder herhaalde regels uit een lijst en behoud de eerste van elk, in de oorspronkelijke volgorde. Handig voor e-mailadressen, zoekwoorden en logs.',
        'faq' => [
            [
                'question' => 'Welke kopie van een regel blijft behouden?',
                'answer' => 'De eerste. De overige regels blijven in dezelfde volgorde staan.',
            ],
            [
                'question' => 'Waarom blijven twee regels die er hetzelfde uitzien allebei staan?',
                'answer' => 'Ze kunnen verschillen in hoofdletters of spaties. Schakel Hoofdletters negeren en Regels trimmen in om ze als gelijk te behandelen.',
            ],
            [
                'question' => 'Is er een groottelimiet?',
                'answer' => 'Er is geen vaste limiet. Lijsten met honderdduizenden regels werken op de meeste computers, omdat alles in je browser draait.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Regels sorteren',
        'title' => 'Regels online alfabetisch sorteren - A tot Z, lengte, willekeurig',
        'description' => 'Zet een lijst op alfabetische volgorde, draai hem om, sorteer op regellengte of schud hem willekeurig door elkaar.',
        'faq' => [
            [
                'question' => 'Hoe worden getallen gesorteerd?',
                'answer' => 'Met Getallen op waarde sorteren ingeschakeld komt "item 2" vóór "item 10". Schakel het uit om cijfer voor cijfer te vergelijken.',
            ],
            [
                'question' => 'Hoe worden letters met accenten gesorteerd?',
                'answer' => 'Volgens het alfabet van de taal waarin je deze site bekijkt, zodat letters zoals é of ñ staan waar een moedertaalspreker ze verwacht.',
            ],
            [
                'question' => 'Kan ik een lijst meer dan eens schudden?',
                'answer' => 'Ja. Kies een andere volgorde en daarna weer Schudden, of bewerk de tekst, om een nieuwe willekeurige volgorde te krijgen.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Fancy tekst generator',
        'title' => 'Fancy tekst generator - lettertypen kopiëren en plakken',
        'description' => 'Zet gewone tekst om in vet, cursief, schrijfschrift, gotisch en andere stijlen om te kopiëren naar bio\'s, berichten en chats op social media.',
        'faq' => [
            [
                'question' => 'Zijn dit echte lettertypen?',
                'answer' => 'Nee. Het zijn speciale Unicode-tekens die eruitzien als opgemaakte letters, dus ze behouden hun uiterlijk overal waar je ze plakt.',
            ],
            [
                'question' => 'Waarom zie ik lege vakjes?',
                'answer' => 'Het apparaat of de app heeft geen lettertype met die tekens. Probeer een andere stijl, want vet en cursief werken op de meeste plekken.',
            ],
            [
                'question' => 'Zijn er nadelen?',
                'answer' => 'Schermlezers slaan deze letters soms over of lezen ze één voor één voor, en zoeken vindt ze niet altijd. Gebruik ze voor decoratie, niet voor belangrijke informatie.',
            ],
        ],
        'labels' => [
            'bold' => 'Vet',
            'italic' => 'Cursief',
            'bold_italic' => 'Vet cursief',
            'sans_bold' => 'Modern vet',
            'sans_italic' => 'Modern cursief',
            'script' => 'Schrijfschrift',
            'bold_script' => 'Vet schrijfschrift',
            'gothic' => 'Gotisch',
            'double_struck' => 'Dubbele streep',
            'monospace' => 'Typemachine',
            'circled' => 'Cirkels',
            'squared' => 'Vierkanten',
            'wide' => 'Breed',
            'strikethrough' => 'Doorgestreept',
            'underline' => 'Onderstreept',
            'upside_down' => 'Ondersteboven',
            'copy' => 'Kopiëren',
            'copied' => 'Gekopieerd!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon-generator',
        'title' => 'Favicon-generator - Maak favicon.ico en app-iconen van een afbeelding',
        'description' => 'Maak van een logo of foto een favicon.ico en alle iconformaten die een website nodig heeft, inclusief de HTML om ze toe te voegen.',
        'faq' => [
            [
                'question' => 'Wat zit er in de download?',
                'answer' => 'Een ZIP-bestand met favicon.ico (16, 32 en 48 pixels), PNG-iconen van 16 tot 512 pixels, een Apple touch-icoon, een webmanifest en de HTML-code.',
            ],
            [
                'question' => 'Met welke afbeelding moet ik beginnen?',
                'answer' => 'Een vierkante afbeelding van minimaal 512 × 512 pixels met een eenvoudige vorm. Kleine details en lange tekst zijn bij 16 pixels niet meer te zien.',
            ],
            [
                'question' => 'Waarom zie ik nog steeds mijn oude favicon?',
                'answer' => 'Browsers bewaren favicons heel lang. Open de pagina in een privévenster of wis de cache om de nieuwe te zien.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dit bestand kon niet als afbeelding worden gelezen',
            'small_image' => 'Deze afbeelding is slechts :size pixels. De grotere iconen kunnen er wazig uitzien, gebruik dus bij voorkeur minimaal 512 × 512.',
            'html_heading' => 'Voeg dit toe binnen <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Rad van fortuin',
        'title' => 'Rad van fortuin - Draai aan het rad en kies een willekeurige naam',
        'description' => 'Voeg namen of keuzes toe, draai aan het rad en laat er willekeurig één kiezen. Voor weggeefacties, de klas, spelletjes en beslissingen.',
        'faq' => [
            [
                'question' => 'Is het rad eerlijk?',
                'answer' => 'Ja. Elke invoer heeft bij elke draai evenveel kans. De winnaar wordt door de veilige willekeurige generator van je browser gekozen voordat het rad begint te draaien.',
            ],
            [
                'question' => 'Kan ik één invoer meer kans geven?',
                'answer' => 'Ja. Voeg de invoer op meer dan één regel toe, dan krijgt elke regel een eigen vak.',
            ],
            [
                'question' => 'Hoe kies ik meerdere verschillende winnaars?',
                'answer' => 'Schakel Verwijder de winnaar na elke draai in, zodat niemand twee keer kan winnen.',
            ],
        ],
        'labels' => [
            'entry' => 'Optie :number',
            'entries' => 'Deelnemers (één per regel)',
            'spin' => 'Draaien',
            'winner' => 'De winnaar is',
            'history' => 'Eerdere resultaten',
            'need_two' => 'Voeg minstens twee items toe om te draaien.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Tijdzoneconverter',
        'title' => 'Tijdzoneconverter - Vergelijk tijden over de hele wereld',
        'description' => 'Reken een datum en tijd om naar een andere tijdzone en bekijk hoe laat het is in grote steden. Zomertijd wordt meegerekend.',
        'faq' => [
            [
                'question' => 'Wordt er rekening gehouden met zomertijd?',
                'answer' => 'Ja. De converter gebruikt de regels die in elke stad gelden op de gekozen datum, niet die van vandaag.',
            ],
            [
                'question' => 'Wat is UTC?',
                'answer' => 'Coordinated Universal Time (gecoördineerde wereldtijd), de standaard waarvan alle tijdzones worden afgeleid. UTC+7 loopt 7 uur voor op UTC.',
            ],
            [
                'question' => 'Mijn stad staat niet in de lijst. Wat moet ik kiezen?',
                'answer' => 'Kies een stad in dezelfde tijdzone. Voor de meeste landen is de hoofdstad of de grootste stad een goede keuze.',
            ],
        ],
        'fields' => [
            'date' => 'Datum',
            'time' => 'Tijd',
        ],
        'labels' => [
            'difference' => 'Tijdsverschil',
            'ahead' => ':city loopt :hours voor',
            'behind' => ':city loopt :hours achter',
            'same_time' => 'Dezelfde tijd',
            'skipped' => 'Op dit moment gaan de klokken vooruit, dus deze tijd bestaat niet in de eerste tijdzone. De eerstvolgende geldige tijd is gebruikt.',
            'date_required' => 'Voer een datum en een tijd in',
        ],
    ],

    'vat-calculator' => [
        'name' => 'btw-calculator',
        'title' => 'btw-calculator - btw erbij of eraf rekenen (ook GST)',
        'description' => 'Reken btw bij een prijs op, of bereken de nettoprijs en de belasting in een prijs inclusief btw. Werkt met elk tarief, ook GST en sales tax.',
        'faq' => [
            [
                'question' => 'Hoe haal ik btw van een prijs af?',
                'answer' => 'Deel de prijs door 1 plus het percentage. Bij 20% btw geldt: 120 ÷ 1,20 = 100, dus de btw is 20.',
            ],
            [
                'question' => 'Waarom kan ik niet gewoon 20% van het totaal aftrekken?',
                'answer' => 'Omdat de btw 20% van de nettoprijs is, niet van het totaal. 20% van 120 is 24, maar de btw erin is slechts 20.',
            ],
            [
                'question' => 'Welk tarief moet ik gebruiken?',
                'answer' => 'Tarieven verschillen per land en per product. Controleer het actuele tarief bij de belastingdienst.',
            ],
        ],
        'fields' => [
            'price' => 'Prijs',
            'vat_rate' => 'Btw-tarief',
        ],
        'labels' => [
            'net' => 'Prijs exclusief btw',
            'vat' => 'Btw',
            'gross' => 'Prijs inclusief btw',
            'price_required' => 'Voer een prijs in',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnam-salarisberekening',
        'title' => 'Vietnam bruto-netto salarisrekenmachine 2027',
        'description' => 'Reken een Vietnamees salaris om van bruto naar netto of van netto naar bruto, met de verzekeringspercentages van 2027, gezinsaftrek en inkomstenbelasting.',
        'faq' => [
            [
                'question' => 'Hoe wordt het nettosalaris in Vietnam berekend?',
                'answer' => 'Het nettosalaris is het brutosalaris min de verplichte verzekeringen (10,5%) en de inkomstenbelasting. De belasting wordt berekend over wat overblijft na aftrek van verzekeringen en gezinsaftrek.',
            ],
            [
                'question' => 'Wat zijn de gezinsaftrekposten?',
                'answer' => '15,5 miljoen VND per maand voor uzelf en 6,2 miljoen VND voor elke geregistreerde persoon ten laste.',
            ],
            [
                'question' => 'Wat is het verzekeringssalaris?',
                'answer' => 'Het salaris dat uw werkgever opgeeft voor de sociale verzekering. Als dit lager is dan uw brutosalaris, vult u het hier in. Laat 0 staan om het volledige salaris te gebruiken.',
            ],
        ],
        'fields' => [
            'salary' => 'Maandsalaris (VND)',
            'dependents' => 'Aantal personen ten laste',
            'insurance_salary' => 'Verzekeringssalaris (VND, 0 = volledig salaris)',
        ],
        'labels' => [
            'gross' => 'Brutosalaris',
            'net' => 'Nettosalaris',
            'insurance' => 'Verzekeringen',
            'social' => 'Sociale verzekering',
            'health' => 'Zorgverzekering',
            'unemployment' => 'Werkloosheidsverzekering',
            'income' => 'Inkomen vóór belasting',
            'personal_deduction' => 'Persoonlijke aftrek',
            'dependents_deduction' => 'Aftrek voor personen ten laste',
            'taxable' => 'Belastbaar inkomen',
            'tax' => 'Inkomstenbelasting',
            'note' => 'Schatting voor belastingresidenten met een arbeidscontract van 3 maanden of langer, volgens de regels die gelden vanaf 1 januari 2027. Belastingvrije toelagen zijn niet inbegrepen.',
            'salary_required' => 'Voer een salaris in',
            'salary_too_high' => 'Dit salaris is te hoog om te berekenen',
            'insurance_too_high' => 'Het verzekeringssalaris is te hoog voor dit salaris',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Fooiencalculator',
        'title' => 'Fooiencalculator - Splits de rekening inclusief fooi',
        'description' => 'Bereken de fooi over een rekening en hoeveel iedereen betaalt als u de rekening splitst.',
        'faq' => [
            [
                'question' => 'Hoeveel fooi moet ik geven?',
                'answer' => 'Dat hangt af van het land. In de Verenigde Staten is 15% tot 20% gebruikelijk in restaurants, terwijl in veel andere landen de bediening is inbegrepen of een klein bedrag genoeg is.',
            ],
            [
                'question' => 'Moet ik fooi geven over het bedrag vóór of na belasting?',
                'answer' => 'Beide is prima. Het bedrag vóór belasting is de traditionele keuze en geeft een iets lagere fooi.',
            ],
            [
                'question' => 'Wat doet afronden naar boven?',
                'answer' => 'Elk deel wordt naar boven afgerond op het volgende hele bedrag en het extra bedrag wordt bij de fooi opgeteld.',
            ],
        ],
        'fields' => [
            'bill' => 'Rekening',
            'tip_percent' => 'Fooi',
            'people' => 'Aantal personen',
        ],
        'labels' => [
            'per_person' => 'Iedereen betaalt',
            'tip' => 'Fooi',
            'bill' => 'Rekening',
            'total' => 'Totaal met fooi',
            'people' => 'Personen',
            'tip_per_person' => 'Fooi per persoon',
            'bill_required' => 'Voer het rekeningbedrag in',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA-calculator',
        'title' => 'GPA-calculator - Gemiddeld cijfer (GPA) op basis van studiepunten',
        'description' => 'Bereken je GPA (grade point average) uit lettercijfers op de 4,0-schaal, of een gewogen gemiddelde van cijfers op elke schaal.',
        'faq' => [
            [
                'question' => 'Hoe wordt een GPA berekend?',
                'answer' => 'Vermenigvuldig de punten van elk cijfer met de studiepunten van het vak, tel de uitkomsten op en deel door het totaal aantal studiepunten.',
            ],
            [
                'question' => 'Hoeveel punten is elke letter waard?',
                'answer' => 'A is 4, B is 3, C is 2, D is 1 en F is 0. Een plus telt er 0,3 bij op en een min trekt er 0,3 af, maar A+ telt ook als 4.',
            ],
            [
                'question' => 'Kan ik het gebruiken voor cijfers op 10, 20 of 100?',
                'answer' => 'Ja. Kies cijfers en voer elk cijfer in op dezelfde schaal. Het resultaat staat dan ook op die schaal.',
            ],
        ],
        'labels' => [
            'course' => 'Vak',
            'credits' => 'Studiepunten',
            'grade' => 'Cijfer',
            'add' => 'Vak toevoegen',
            'remove' => 'Vak verwijderen',
            'gpa' => 'GPA',
            'average' => 'Gemiddelde',
            'total_credits' => 'Totaal aantal studiepunten',
            'empty' => 'Kies een cijfer voor minstens één vak.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online timer',
        'title' => 'Online timer, stopwatch en pomodoro - gratis met geluid',
        'description' => 'Een afteltimer met geluid, een stopwatch met rondetijden en een pomodoro-timer voor geconcentreerd werken, allemaal op één pagina.',
        'faq' => [
            [
                'question' => 'Blijft de timer doorlopen in een ander tabblad?',
                'answer' => 'Ja. Hij blijft tellen en gaat nog steeds af terwijl je andere tabbladen gebruikt, en de resterende tijd staat in de titel van het tabblad. Sluit het tabblad niet en laat de computer niet in slaapstand gaan.',
            ],
            [
                'question' => 'Waarom hoor ik geen geluid?',
                'answer' => 'Controleer of Geluid aan staat, het tabblad niet is gedempt en het volume hoog genoeg staat. Zet op een telefoon ook de stille modus uit.',
            ],
            [
                'question' => 'Wat is de pomodoro-techniek?',
                'answer' => 'Je werkt 25 minuten en rust dan 5 minuten. Na vier sessies neem je een langere pauze van 15 minuten.',
            ],
        ],
        'labels' => [
            'hours' => 'Uren',
            'minutes' => 'Minuten',
            'seconds' => 'Seconden',
            'minutes_short' => 'min',
            'start' => 'Start',
            'pause' => 'Pauze',
            'lap' => 'Ronde',
            'skip' => 'Overslaan',
            'finished' => 'De tijd is om!',
            'focus' => 'Focus',
            'short_break' => 'Korte pauze',
            'long_break' => 'Lange pauze',
            'sessions' => 'Voltooide sessies',
            'lap_time' => 'Rondetijd',
            'total_time' => 'Totale tijd',
        ],
    ],
];

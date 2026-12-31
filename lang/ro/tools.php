<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'Formator & validator JSON online',
        'description' => 'Formatează, validează, minimizează și sortează JSON. Erorile indică linia și coloana exactă.',
        'faq' => [
            [
                'question' => 'Îmi este trimis JSON-ul meu pe un server?',
                'answer' => 'Nu. Formatarea și validarea se fac complet în browserul dumneavoastră.',
            ],
            [
                'question' => 'Pot minimiza și JSON-ul?',
                'answer' => 'Da. Setați Mode pe Minify pentru a elimina toate spațiile albe.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalid',
            'location' => 'linia :line, coloana :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'Vizualizator JSON online - Explorează JSON ca arbore',
        'description' => 'Vizualizează JSON ca arbore pliabil. Caută chei și valori și copiază calea oricărui nod.',
        'faq' => [
            [
                'question' => 'Îmi este trimis JSON-ul meu pe un server?',
                'answer' => 'Nu. JSON-ul este analizat și afișat ca arbore complet în browserul dumneavoastră.',
            ],
            [
                'question' => 'Cum obțin calea către o valoare?',
                'answer' => 'Faceți clic pe orice rând din arbore. Calea sa, de exemplu $.users[0].name, apare sub arbore, cu un buton pentru a o copia.',
            ],
            [
                'question' => 'Poate deschide fișiere mari?',
                'answer' => 'Da. Inițial sunt afișate doar primele niveluri, iar nivelurile mai adânci sunt afișate la deschidere, astfel documentele mari rămân rapide.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalid',
            'location' => 'linia :line, coloana :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'Formatator & beautifier XML online',
        'description' => 'Formatează și validează XML cu indentarea aleasă de dumneavoastră.',
        'faq' => [
            [
                'question' => 'Validează XML-ul meu?',
                'answer' => 'Da. Parserul XML al browserului dumneavoastră verifică documentul și raportează prima eroare.',
            ],
            [
                'question' => 'Se păstrează comentariile și CDATA?',
                'answer' => 'Da. Comentariile, secțiunile CDATA și instrucțiunile de procesare sunt păstrate așa cum sunt.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML invalid',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'Formatator & beautifier SQL online',
        'description' => 'Formatează interogările SQL pentru MySQL, PostgreSQL, SQLite, SQL Server și Oracle.',
        'faq' => [
            [
                'question' => 'Ce dialecte SQL sunt acceptate?',
                'answer' => 'SQL standard, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) și Oracle PL/SQL.',
            ],
            [
                'question' => 'Rulează interogarea mea?',
                'answer' => 'Nu. Interogarea este doar reformatată în browserul dumneavoastră și nu este niciodată executată.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu s-a putut formata SQL-ul',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Beautifier HTML, CSS & JS',
        'title' => 'Beautifier HTML, CSS & JavaScript online',
        'description' => 'Formatează cod HTML, CSS și JavaScript minimizat sau dezordonat.',
        'faq' => [
            [
                'question' => 'Poate decomprima codul minimizat?',
                'answer' => 'Da. Lipiți codul minificat și acesta va fi reindentat în linii ușor de citit.',
            ],
            [
                'question' => 'Modifică modul în care funcționează codul meu?',
                'answer' => 'Nu. Se modifică doar spațiile albe și întreruperile de linie.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Convertor JSON, YAML, XML și CSV',
        'title' => 'Convertește JSON în YAML, XML, CSV sau TOML online',
        'description' => 'Convertește date între JSON, YAML, XML, CSV și TOML, în orice direcție.',
        'faq' => [
            [
                'question' => 'Cum sunt scrise obiectele imbricate în CSV?',
                'answer' => 'Fiecare rând trebuie să fie un obiect. Valorile imbricate sunt scrise ca text JSON în celula lor.',
            ],
            [
                'question' => 'Cum este mapat XML în JSON?',
                'answer' => 'Atributele devin chei care încep cu @, elementele repetate devin tablouri, iar textul amestecat ajunge în #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Date de intrare nevalide',
            'xml_unsupported' => 'Intrarea XML necesită un browser cu DOMParser.',
            'csv_needs_rows' => 'Ieșirea CSV necesită o listă de obiecte, de exemplu [{"id": 1}].',
            'row' => 'rândul :row',
            'toml_needs_table' => 'Ieșirea TOML necesită un obiect JSON la nivelul superior, de exemplu {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown în HTML',
        'title' => 'Convertor Markdown în HTML cu previzualizare live',
        'description' => 'Convertește Markdown cu aromă GitHub în HTML și previzualizează rezultatul.',
        'faq' => [
            [
                'question' => 'Ce variantă de Markdown este folosită?',
                'answer' => 'Markdown cu aromă GitHub, inclusiv tabele, liste de sarcini și blocuri de cod delimitate.',
            ],
            [
                'question' => 'Este previzualizarea sigură?',
                'answer' => 'Da. Previzualizarea este afișată într-un sandbox în care scripturile nu pot rula.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML în Markdown',
        'title' => 'Convertor HTML în Markdown online',
        'description' => 'Convertește HTML în Markdown CommonMark sau Markdown cu aromă GitHub, curat, direct în browser.',
        'faq' => [
            [
                'question' => 'Care este diferența dintre CommonMark și GFM?',
                'answer' => 'CommonMark este standardul strict al Markdown. Markdown cu aromă GitHub se bazează pe acesta, adăugând tabele, text tăiat și liste de sarcini. În modul CommonMark, tabelele și textul tăiat sunt păstrate ca HTML, lucru permis de CommonMark.',
            ],
            [
                'question' => 'Sunt convertite scripturile și stilurile?',
                'answer' => 'Nu. Elementele script, style și form sunt eliminate, deoarece Markdown nu are un echivalent pentru ele.',
            ],
            [
                'question' => 'Pot converti Markdown înapoi în HTML?',
                'answer' => 'Da. Folosiți convertorul Markdown în HTML, care afișează și o previzualizare live.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Convertor de marcaj de timp Unix',
        'title' => 'Convertor de marcaj de timp Unix în dată',
        'description' => 'Convertește marcajele de timp Unix în date și datele în marcaje de timp, în UTC și în fusul tău orar.',
        'faq' => [
            [
                'question' => 'Secunde sau milisecunde?',
                'answer' => 'Ambele. Numerele cu 12 sau mai multe cifre sunt citite ca milisecunde.',
            ],
            [
                'question' => 'Ce formate de dată pot introduce?',
                'answer' => 'ISO 8601, de exemplu 2026-01-31T09:00:00Z, și majoritatea formatelor de dată comune.',
            ],
        ],
        'labels' => [
            'invalid' => 'Introduceți un marcaj de timp Unix sau o dată.',
            'unix_seconds' => 'Secunde Unix',
            'unix_milliseconds' => 'Unix milisecunde',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Local (:zone)',
            'relative' => 'Relativ',
        ],
    ],

    'color-converter' => [
        'name' => 'Convertor de culori',
        'title' => 'Convertor de culori: HEX, RGB, HSL și OKLCH',
        'description' => 'Convertește culorile între HEX, RGB, HSL și OKLCH, cu transparență.',
        'faq' => [
            [
                'question' => 'Ce formate de intrare funcționează?',
                'answer' => 'HEX (#rgb, #rrggbb, cu canal alfa), rgb(), hsl() și oklch(), în sintaxa modernă sau cu virgule.',
            ],
            [
                'question' => 'Ce este OKLCH?',
                'answer' => 'Un spațiu de culoare în care modificările egale par la fel de diferite pentru ochi. Este acceptat de toate browserele moderne.',
            ],
        ],
        'labels' => [
            'invalid' => 'Culoare nerecunoscută. Folosiți HEX, rgb(), hsl() sau oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Convertor de litere',
        'title' => 'Convertor de litere: camelCase, snake_case, kebab-case',
        'description' => 'Convertește textul în camelCase, PascalCase, snake_case, kebab-case, Title Case și altele.',
        'faq' => [
            [
                'question' => 'Pot converti mai multe linii deodată?',
                'answer' => 'Da. Fiecare linie este convertită separat.',
            ],
            [
                'question' => 'Sunt tratate acronimele?',
                'answer' => 'Da. „getUserByID” și „HTTPResponse” sunt împărțite în cuvintele corecte.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Codare și decodare Base64',
        'title' => 'Codificator și decodificator Base64 online',
        'description' => 'Codifică text în Base64 sau decodifică Base64 în text, cu suport complet UTF-8.',
        'faq' => [
            [
                'question' => 'Ce este Base64 sigur pentru URL?',
                'answer' => 'Folosește - și _ în loc de + și / și elimină completarea cu =, astfel încât să poată fi inclus în URL-uri.',
            ],
            [
                'question' => 'Acceptă emoji și diacritice?',
                'answer' => 'Da. Textul este mai întâi codificat în UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 invalid sau rezultatul nu este text UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Codare și decodare URL',
        'title' => 'Codificator și decodificator URL online',
        'description' => 'Codifică sau decodifică URL-uri și valori din șirul de interogare, cu procent.',
        'faq' => [
            [
                'question' => 'Componentă URL sau URL complet?',
                'answer' => 'Componenta URL codifică și caractere precum / ? & =. URL-ul complet le păstrează, astfel încât adresa să funcționeze în continuare.',
            ],
            [
                'question' => 'Este + decodat ca spațiu?',
                'answer' => 'Da, la decodarea unei componente URL, ca în datele din formularele HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Codificare procentuală invalidă la linia :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Decodificator JWT',
        'title' => 'Decodificator JWT: citește revendicările JSON Web Token',
        'description' => 'Decodifică un JSON Web Token pentru a citi antetul, payload-ul și data de expirare.',
        'faq' => [
            [
                'question' => 'Este sigur să lipesc aici un token?',
                'answer' => 'Tokenul este decodat doar în browserul tău. Totuși, evită să distribui tokenuri active din producție.',
            ],
            [
                'question' => 'Verifică semnătura?',
                'answer' => 'Nu. Verificarea necesită cheia secretă sau cheia publică, care nu ar trebui să părăsească niciodată serverul tău.',
            ],
        ],
        'labels' => [
            'invalid' => 'Un JWT are trei părți separate prin puncte.',
            'invalid_part' => 'Nu s-a putut decoda :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Revendicări de timp',
            'issued_at' => 'Emis la',
            'not_before' => 'Nu înainte de',
            'expires_at' => 'Expiră la',
            'expired' => 'expirat',
            'not_expired' => 'încă valid',
            'signature_note' => 'Semnătura nu a fost verificată: verificarea necesită cheia secretă sau cheia publică.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Generator UUID & ULID',
        'title' => 'Generator UUID v4, UUID v7 & ULID',
        'description' => 'Generează în masă valori UUID v4 aleatorii, UUID v7 ordonate după timp și ULID.',
        'faq' => [
            [
                'question' => 'Ce versiune ar trebui să folosesc?',
                'answer' => 'UUID v7 și ULID se sortează după momentul creării, ceea ce se potrivește cheilor din baze de date. UUID v4 este complet aleatoriu.',
            ],
            [
                'question' => 'Sunt suficient de aleatorii?',
                'answer' => 'Da. Folosesc generatorul de numere aleatoare criptografic sigur al browserului tău.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generator de hash-uri',
        'title' => 'Generator de hash-uri MD5, SHA-1, SHA-256 & SHA-512',
        'description' => 'Generează hash-uri MD5, SHA-1, SHA-256, SHA-384 și SHA-512 pentru orice text.',
        'faq' => [
            [
                'question' => 'Pot folosi asta pentru a hasha parole?',
                'answer' => 'Nu stoca parolele ca simple hash-uri. Folosește în schimb bcrypt sau Argon2 pe serverul tău.',
            ],
            [
                'question' => 'MD5 mai este sigur?',
                'answer' => 'Doar pentru sume de control. MD5 și SHA-1 sunt compromise pentru utilizări de securitate.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Hash-urile SHA necesită o conexiune sigură (HTTPS). Deschide această pagină prin HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Contor de cuvinte & caractere',
        'title' => 'Contor de cuvinte & contor de caractere online',
        'description' => 'Numără cuvinte, caractere, propoziții, paragrafe și timpul de citire în orice limbă.',
        'faq' => [
            [
                'question' => 'Numără cuvintele japoneze sau chinezești?',
                'answer' => 'Da. Cuvintele sunt identificate cu segmentatorul de text din browserul tău, care ține cont de limbă.',
            ],
            [
                'question' => 'Cum se calculează timpul de citire?',
                'answer' => 'La 200 de cuvinte pe minut, rotunjit în sus.',
            ],
        ],
        'labels' => [
            'words' => 'Cuvinte',
            'characters' => 'Caractere',
            'characters_no_spaces' => 'Caractere fără spații',
            'sentences' => 'Propoziții',
            'paragraphs' => 'Paragrafe',
            'lines' => 'Linii',
            'reading_time' => 'Timp de citire',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'Vizualizator XML online - explorează XML ca arbore',
        'description' => 'Vizualizează XML ca un arbore pliabil, cu atribute, căutare și căi către noduri. Poate și formata și valida.',
        'faq' => [
            [
                'question' => 'XML-ul meu este trimis către un server?',
                'answer' => 'Nu. XML-ul este analizat și afișat ca arbore direct în browserul tău.',
            ],
            [
                'question' => 'Cum sunt afișate atributele?',
                'answer' => 'Atributele apar ca chei care încep cu @, de exemplu @id. Textul amestecat cu elemente copil apare ca #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML invalid',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'Vizualizator HTML online - previzualizare și indentare HTML',
        'description' => 'Lipește HTML-ul pentru a vedea randarea și a-l obține indentat frumos. Scripturile sunt blocate, deci previzualizarea este sigură.',
        'faq' => [
            [
                'question' => 'Rulează JavaScript din HTML-ul meu?',
                'answer' => 'Nu. Previzualizarea este un cadru izolat (sandbox) cu scripturile dezactivate, deci codul lipit nu poate rula și nu poate ajunge la această pagină.',
            ],
            [
                'question' => 'HTML-ul meu este încărcat pe un server?',
                'answer' => 'Nu. Formatarea și previzualizarea au loc în browserul tău.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'Validator CSS online - verifică erorile din CSS',
        'description' => 'Găsește proprietăți necunoscute, valori invalide, selectori greșiți și acolade nenchise, cu numerele liniilor.',
        'faq' => [
            [
                'question' => 'Cum decide validatorul ce este valid?',
                'answer' => 'Întreabă motorul CSS al browserului tău. Este raportată o proprietate sau o valoare pe care browserul tău nu o acceptă, deci rezultatele urmează browserele moderne.',
            ],
            [
                'question' => 'De ce este marcată o proprietate cu prefix de furnizor?',
                'answer' => 'Prefixele precum -moz- funcționează doar într-un singur browser. Dacă browserul tău actual nu le cunoaște, sunt listate pentru a verifica dacă mai sunt necesare.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu poate verifica CSS-ul.',
            'missing_colon' => 'Se aștepta „proprietate: valoare”, dar s-a găsit „:text”',
            'empty_value' => '„:property” nu are nicio valoare',
            'unknown_property' => 'Proprietate necunoscută „:property”',
            'unknown_vendor_property' => 'Proprietatea cu prefix de furnizor „:property” nu este acceptată de acest browser',
            'invalid_value' => 'Valoare invalidă pentru „:property”: :value',
            'unknown_at_rule' => 'Regulă at-rule necunoscută :name',
            'missing_selector' => 'O regulă nu are selectorul',
            'invalid_selector' => 'Selector invalid „:selector”',
            'unexpected_brace' => '„}” neașteptat, fără bloc deschis',
            'unexpected_text' => 'Text neașteptat „:text”',
            'unclosed_block' => 'Blocul deschis aici nu este niciodată închis',
            'valid' => 'Nu s-au găsit erori.',
            'summary' => ':rules reguli și :declarations declarații verificate.',
            'found' => 'Am găsit :count probleme',
            'line' => 'Linia :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel în tabel HTML',
        'title' => 'Convertor online Excel în tabel HTML',
        'description' => 'Lipește celule din Excel sau Google Sheets, sau un CSV, și obține un tabel HTML curat, cu previzualizare în timp real.',
        'faq' => [
            [
                'question' => 'Pot încărca un fișier .xlsx?',
                'answer' => 'Nu direct. Selectează celulele din Excel, copiază-le și lipește-le aici. Poți deschide și un fișier CSV.',
            ],
            [
                'question' => 'Este HTML-ul escapat?',
                'answer' => 'Da. Caracterele precum < și & din celule sunt escapate, astfel încât tabelul afișează exact ce ai lipit.',
            ],
        ],
        'labels' => [
            'empty' => 'Nu s-au găsit rânduri',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Convertor de baze numerice',
        'title' => 'Convertor hexadecimal în zecimal, zecimal în hexadecimal și binar',
        'description' => 'Convertește numere între zecimal, hexazecimal, binar și octal. Acceptă numere foarte mari și negative.',
        'faq' => [
            [
                'question' => 'De unde știe ce bază am introdus?',
                'answer' => 'Folosește un prefix: 0x pentru hexazecimal, 0b pentru binar, 0o pentru octal. Fără prefix, doar cifrele înseamnă zecimal, iar literele A-F înseamnă hexazecimal. Poți alege și baza în câmpul De la.',
            ],
            [
                'question' => 'Există o limită de dimensiune?',
                'answer' => 'Nu există o limită practică. Numerele sunt tratate ca numere întregi mari, deci fiecare cifră este păstrată.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr valid: :value',
            'decimal' => 'Zecimal',
            'hex' => 'Hexazecimal',
            'binary' => 'Binar',
            'octal' => 'Octal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Convertor REM în PX',
        'title' => 'Convertor REM în PX și PX în REM',
        'description' => 'Convertește rem în px și px în rem cu orice dimensiune de bază a fontului. Funcționează atât pe valori individuale, cât și pe blocuri CSS întregi.',
        'faq' => [
            [
                'question' => 'Ce dimensiune de bază a fontului ar trebui să folosesc?',
                'answer' => 'Browserele folosesc implicit 16px, deci 1rem = 16px. Schimbă valoarea dacă site-ul tău setează altă dimensiune a fontului pe elementul html.',
            ],
            [
                'question' => 'Pot lipi CSS?',
                'answer' => 'Da. Fiecare valoare rem (sau px, când convertești în sens invers) din text este convertită, iar restul este păstrat.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Dimensiunea de bază a fontului trebuie să fie mai mare decât 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generator de nuanțe de culoare',
        'title' => 'Generator de nuanțe, tente și tonuri de culoare din HEX',
        'description' => 'Creează tente, nuanțe și tonuri pentru orice culoare HEX, RGB sau HSL, în pași de 10%. Fă clic pe o mostră pentru a o copia.',
        'faq' => [
            [
                'question' => 'Care este diferența dintre tente, nuanțe și tonuri?',
                'answer' => 'O tentă adaugă alb, o nuanță adaugă negru, iar un ton adaugă gri. Fiecare rând pornește de la culoarea ta și ajunge la amestecul pur, în pași de 10%.',
            ],
            [
                'question' => 'Ce formate de culoare pot introduce?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() și oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este o culoare validă. Încearcă #3b82f6, rgb(59 130 246) sau hsl(217 91% 60%).',
            'tints' => 'Tente',
            'shades' => 'Nuanțe',
            'tones' => 'Tonuri',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Imagine în Base64',
        'title' => 'Convertor online de imagine în Base64',
        'description' => 'Transformă o imagine într-un URL de date Base64, fundal CSS, etichetă HTML img sau Markdown. Funcționează offline.',
        'faq' => [
            [
                'question' => 'Imaginea mea este încărcată?',
                'answer' => 'Nu. Fișierul este citit de browserul tău și nu părăsește niciodată dispozitivul tău.',
            ],
            [
                'question' => 'Când ar trebui să includ o imagine în Base64?',
                'answer' => 'Pentru iconițe și imagini mici, ca să economisești o cerere. Base64 este cu aproximativ o treime mai mare decât fișierul, așa că folosește în continuare fișiere normale pentru imaginile mari.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu s-a putut citi acest fișier ca imagine',
        ],
    ],

    'background-remover' => [
        'name' => 'Eliminare fundal',
        'title' => 'Elimină fundalul unei imagini online, gratuit',
        'description' => 'Elimină fundalul dintr-o fotografie în câteva secunde. Obține un PNG transparent sau pune subiectul pe o culoare uniformă.',
        'faq' => [
            [
                'question' => 'Imaginea mea este încărcată?',
                'answer' => 'Doar pentru metoda AI. Imaginile pe un fundal simplu, de o singură culoare, cum sunt majoritatea logo-urilor și pictogramelor, sunt prelucrate în browserul tău și nu părăsesc niciodată dispozitivul. Fotografiile sunt trimise prin HTTPS către serverul nostru pentru modelul AI și șterse în maximum o oră. Nu sunt niciodată distribuite și nici folosite în alte scopuri.',
            ],
            [
                'question' => 'Ce fac Automat, AI și Fundal uniform?',
                'answer' => 'Fundal uniform elimină o singură culoare de fundal omogenă, cu margini netede, și oferă cel mai clar rezultat pentru logo-uri, pictograme și grafică. AI găsește subiectul într-o fotografie. Automat folosește Fundal uniform când marginile imaginii au o singură culoare și AI în rest. Mărește toleranța de culoare dacă rămâne fundal și micșoreaz-o dacă dispar părți din subiect.',
            ],
            [
                'question' => 'Ce imagini funcționează cel mai bine?',
                'answer' => 'Fotografiile cu un singur subiect clar, precum o persoană, un produs sau un animal de companie, pe un fundal care se distinge de acesta. Părul fin și obiectele transparente pot necesita o retușare rapidă.',
            ],
            [
                'question' => 'Ce formate și dimensiuni sunt acceptate?',
                'answer' => 'Imagini PNG, JPG și WebP de până la 20 MB și 6000 × 6000 de pixeli. Rezultatul este întotdeauna un PNG, de aceeași dimensiune cu imaginea ta.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Folosește o imagine PNG, JPG sau WebP de până la 20 MB și 6000 × 6000 de pixeli',
            'rate_limited' => 'Prea multe imagini într-un timp scurt. Așteaptă un minut și încearcă din nou',
            'timeout' => 'Durează prea mult. Încearcă din nou sau folosește o imagine mai mică',
            'failed' => 'Nu am putut elimina fundalul din această imagine. Încearcă cu alta',
            'network' => 'Nu am putut contacta serverul. Verifică conexiunea și încearcă din nou',
            'method_solid' => 'Fundal uniform · în browserul tău',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Compresor de imagini',
        'title' => 'Comprimă imagini online - Redu dimensiunea fișierelor JPG, PNG și WebP',
        'description' => 'Micșorează imaginile JPG, PNG și WebP direct în browser. Alege calitatea și vezi cât spațiu economisești. Nu se încarcă nimic.',
        'faq' => [
            [
                'question' => 'Imaginea mea este încărcată pe un server?',
                'answer' => 'Nu. Imaginea este comprimată în browser și nu părăsește niciodată dispozitivul tău.',
            ],
            [
                'question' => 'Ce face opțiunea Inteligent?',
                'answer' => 'Păstrează fotografiile JPG ca JPG și salvează restul, de exemplu capturile de ecran și grafica PNG, ca WebP. WebP este mult mai mic decât PNG și păstrează transparența.',
            ],
            [
                'question' => 'Ce calitate ar trebui să folosesc?',
                'answer' => '70–80% este un echilibru bun pentru fotografiile de pe web: fișierul este mult mai mic, iar diferența abia se vede. Alege o valoare mai mică pentru miniaturi și una mai mare pentru imaginile pe care lumea le va mări.',
            ],
            [
                'question' => 'De ce imaginea mea nu s-a micșorat?',
                'answer' => 'Este deja bine comprimată. Când o nouă comprimare nu ar economisi spațiu, primești înapoi originalul.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu poate deschide această imagine. Încearcă un fișier PNG, JPG, GIF sau WebP',
            'size_change' => 'a fost :from (:percent)',
            'already_small' => 'deja bine comprimată, originalul a fost păstrat',
        ],
    ],

    'image-resizer' => [
        'name' => 'Redimensionare imagini',
        'title' => 'Redimensionează imagini online - Schimbă lățimea și înălțimea în pixeli',
        'description' => 'Redimensionează o imagine JPG, PNG sau WebP la o lățime și o înălțime exacte, în pixeli, păstrând proporțiile dacă vrei. Funcționează în browser.',
        'faq' => [
            [
                'question' => 'Cum păstrez proporțiile?',
                'answer' => 'Introdu doar lățimea sau doar înălțimea și lasă cealaltă valoare la 0. Va fi calculată automat. Dacă le setezi pe amândouă și ai ales Păstrează proporțiile, imaginea încape în dimensiunea respectivă.',
            ],
            [
                'question' => 'Pot mări o imagine?',
                'answer' => 'Da, până la 10.000 de pixeli pe fiecare latură. Mărirea nu poate adăuga detalii, așa că o imagine mică va arăta mai încețoșată.',
            ],
            [
                'question' => 'Ce format primesc?',
                'answer' => 'Același cu al imaginii tale: JPG rămâne JPG, PNG rămâne PNG, iar WebP rămâne WebP. Alte formate, precum GIF, se salvează ca PNG.',
            ],
            [
                'question' => 'Imaginea mea este încărcată pe un server?',
                'answer' => 'Nu. Este redimensionată în browser și nu părăsește niciodată dispozitivul tău.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu poate deschide această imagine. Încearcă un fișier PNG, JPG, GIF sau WebP',
            'size_required' => 'Introdu o lățime, o înălțime sau ambele',
            'too_large' => 'Rezultatul poate avea cel mult :max pixeli pe fiecare latură',
            'original_size' => 'a fost :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Convertor de imagini',
        'title' => 'Convertor de imagini - Convertește PNG, JPG și WebP online',
        'description' => 'Convertește imagini între PNG, JPG și WebP în browser: WebP în PNG, PNG în JPG, JPG în WebP și altele. Nu se încarcă nimic.',
        'faq' => [
            [
                'question' => 'Ce formate pot converti?',
                'answer' => 'Orice imagine pe care o poate deschide browserul tău, inclusiv PNG, JPG, GIF, WebP, SVG, BMP și AVIF, în PNG, JPG sau WebP.',
            ],
            [
                'question' => 'Ce se întâmplă cu transparența?',
                'answer' => 'PNG și WebP o păstrează. JPG nu poate stoca transparența, așa că zonele transparente sunt umplute cu culoarea de fundal aleasă de tine.',
            ],
            [
                'question' => 'Ce schimbă Calitatea?',
                'answer' => 'Cât de puternic sunt comprimate JPG și WebP. O calitate mai mică înseamnă un fișier mai mic. PNG este fără pierderi, așa că setarea nu se aplică la el.',
            ],
            [
                'question' => 'Sunt acceptate GIF-urile animate?',
                'answer' => 'Se convertește doar primul cadru.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu poate deschide această imagine. Încearcă un fișier PNG, JPG, GIF sau WebP',
            'format_unsupported' => 'browserul tău nu poate salva acest format, imaginea a fost salvată ca PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Rotește și răstoarnă imaginea',
        'title' => 'Rotește imaginea online - Rotire 90° și oglindire imagini',
        'description' => 'Rotește o imagine cu 90°, 180° sau 270° și răstoars-o orizontal sau vertical pentru a o oglindi. Funcționează în browser, nu se încarcă nimic.',
        'faq' => [
            [
                'question' => 'De ce este fotografia mea întoarsă pe o parte?',
                'answer' => 'Telefoanele păstrează separat de imagine informația despre cum au fost ținute, iar unele aplicații o ignoră. Rotește fotografia aici și descar-o pentru a o repara definitiv.',
            ],
            [
                'question' => 'Cum oglindesc o imagine?',
                'answer' => 'Activează Oglindire orizontală pentru a inversa stânga cu dreapta, ca într-o oglindă. Oglindirea verticală o întoarce cu susul în jos.',
            ],
            [
                'question' => 'Scade calitatea la rotire?',
                'answer' => 'Imaginile PNG păstrează fiecare pixel. JPG și WebP sunt salvate din nou la calitate ridicată, deci diferența este foarte greu de observat.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu poate deschide această imagine. Încearcă un fișier PNG, JPG, GIF sau WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 în imagine',
        'title' => 'Decodor online de Base64 în imagine',
        'description' => 'Lipește Base64 sau un URL de date pentru a previzualiza imaginea, a vedea dimensiunea ei și a o descărca ca fișier.',
        'faq' => [
            [
                'question' => 'Am nevoie de prefixul data:image/...?',
                'answer' => 'Nu. Base64 simplu funcționează și el. Tipul imaginii este detectat din primii octeți ai fișierului.',
            ],
            [
                'question' => 'Ce formate sunt acceptate?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO și AVIF, atât timp cât browserul tău le poate afișa.',
            ],
        ],
        'labels' => [
            'invalid' => 'Acesta nu este un Base64 valid',
            'not_image' => 'Acest Base64 nu conține o imagine pe care browserul tău să o poată afișa',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binar în text',
        'title' => 'Convertor online binar în text și ASCII',
        'description' => 'Convertește coduri binare, hexazecimale, octale sau zecimale ASCII în text și invers. Acceptă UTF-8 și emoji.',
        'faq' => [
            [
                'question' => 'Ce face formatul Zecimal?',
                'answer' => 'Citește și scrie coduri de caractere, de exemplu 72 105 pentru „Hi”. Acestea sunt codurile ASCII pentru textul în engleză și punctele de cod Unicode pentru restul.',
            ],
            [
                'question' => 'Am nevoie de spații între octeți?',
                'answer' => 'Nu. Un șir lung precum 0100100001101001 este împărțit automat în octeți de 8 biți.',
            ],
        ],
        'labels' => [
            'invalid_token' => '„:token” nu este valid pentru acest format',
            'byte_range' => '„:token” este mai mare decât un octet (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Criptează și decriptează text',
        'title' => 'Criptează și decriptează text online cu AES-256',
        'description' => 'Criptează un text cu o parolă folosind AES-256-GCM, apoi decriptează-l cu aceeași parolă.',
        'faq' => [
            [
                'question' => 'Cât de puternică este criptarea?',
                'answer' => 'Folosește AES-256-GCM. Cheia este generată din parola ta cu PBKDF2-SHA-256 și 250.000 de runde, plus un salt aleatoriu, așa că o parolă lungă contează cel mai mult.',
            ],
            [
                'question' => 'De ce rezultatul este diferit de fiecare dată?',
                'answer' => 'Un salt și un IV aleatorii noi sunt folosite de fiecare dată, așa că același text nu se criptează niciodată în același rezultat. Oricare dintre rezultate poate fi decriptat.',
            ],
            [
                'question' => 'Pot decripta text creat de alte instrumente?',
                'answer' => 'Doar text creat de acest instrument. Alte instrumente folosesc formate diferite.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Browserul tău nu acceptă criptarea aici. Folosește o pagină securizată (https).',
            'password_required' => 'Introdu o parolă',
            'invalid' => 'Acesta nu este text criptat de acest instrument',
            'wrong_password' => 'Parolă greșită sau textul a fost modificat',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Generator de emoji-uri aleatorii',
        'title' => 'Generator de emoji-uri aleatorii - Alege emoji-uri aleatorii',
        'description' => 'Obține emoji-uri aleatorii din toate categoriile sau doar zâmbete, animale, mâncare, steaguri și altele.',
        'faq' => [
            [
                'question' => 'Alegerile sunt cu adevărat aleatorii?',
                'answer' => 'Da. Folosesc generatorul sigur de numere aleatorii al browserului tău.',
            ],
            [
                'question' => 'De ce arată unele emoji-uri diferit?',
                'answer' => 'Fiecare sistem desenează emoji-urile cu propriul font, așa că arată ușor diferit pe Apple, Android și Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generator de coduri 2FA',
        'title' => 'Generator de coduri 2FA - Obține coduri 2FA dintr-o cheie secretă (TOTP)',
        'description' => 'Lipește o cheie secretă 2FA sau un link otpauth:// și obține codul curent din 6 cifre pentru autentificarea în doi pași. Codurile sunt generate în browser și se actualizează automat.',
        'faq' => [
            [
                'question' => 'Este secretul meu 2FA trimis undeva?',
                'answer' => 'Nu. Codurile sunt calculate în browser cu Web Crypto API. Secretul tău nu este trimis niciodată către serverele noastre și nu este stocat.',
            ],
            [
                'question' => 'Unde găsesc cheia secretă 2FA?',
                'answer' => 'Când activezi autentificarea în doi pași, majoritatea site-urilor afișează un cod QR și un link de tipul „Nu poți scana?” care dezvăluie cheia, un șir de litere A–Z și cifre 2–7.',
            ],
            [
                'question' => 'De ce este respins codul meu?',
                'answer' => 'Codurile depind de oră, așa că verifică dacă ceasul dispozitivului este corect. Verifică și numărul de cifre, perioada și algoritmul dacă site-ul folosește setări nestandard.',
            ],
            [
                'question' => 'Pot să îl folosesc pentru mai multe conturi?',
                'answer' => 'Da. Pune fiecare secret sau link otpauth:// pe propriul rând pentru a vedea toate codurile deodată.',
            ],
            [
                'question' => 'Ar trebui să îl folosesc în loc de o aplicație de autentificare?',
                'answer' => 'Folosește-l pentru a testa un secret, a configura un cont sau a obține un cod când nu ai telefonul la îndemână. Pentru autentificările de zi cu zi, păstrează secretele într-o aplicație de autentificare sau într-un manager de parole.',
            ],
        ],
        'labels' => [
            'empty' => 'Lipește în stânga o cheie secretă 2FA sau un link otpauth:// pentru a vedea codul.',
            'next' => 'Următorul:',
            'refreshes' => 'Cod nou în :seconds secunde',
            'invalid_secret' => 'Secret 2FA invalid: :value. Folosește litere A–Z și cifre 2–7.',
            'invalid_uri' => 'Acest link otpauth:// nu a putut fi citit.',
            'hotp_unsupported' => 'Sunt acceptate doar codurile bazate pe timp (otpauth://totp).',
            'needs_https' => 'Browserul tău permite acest instrument doar pe o pagină securizată (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Generator de coduri QR',
        'title' => 'Generator gratuit de coduri QR - Creează coduri QR în format SVG sau PNG',
        'description' => 'Transformă un link, un text, datele unei rețele Wi-Fi sau o carte de vizită într-un cod QR. Alege culorile, dimensiunea și corecția erorilor, apoi descarcă codul în format SVG sau PNG. Fără înregistrare, fără filigran.',
        'faq' => [
            [
                'question' => 'Codurile QR expiră?',
                'answer' => 'Nu. Textul este stocat chiar în codul QR, nu pe un server, așa că funcționează atât timp cât conținutul este valid. Nu există nicio redirecționare de urmărire care să poată fi dezactivată.',
            ],
            [
                'question' => 'Să descarc SVG sau PNG?',
                'answer' => 'SVG este o imagine vectorială care rămâne clară la orice dimensiune, deci este ideală pentru tipar și pentru programele de design. PNG este o imagine formată din pixeli, care funcționează peste tot, de exemplu în documente, în chaturi și pe site-uri web.',
            ],
            [
                'question' => 'Ce nivel de corecție a erorilor să aleg?',
                'answer' => 'Nivelul Mediu se potrivește în majoritatea cazurilor. Alege Ridicat dacă codul va fi tipărit mic, se poate murdări sau va avea un logo deasupra. Nivelul Scăzut produce cel mai mic cod pentru texte lungi afișate pe ecran.',
            ],
            [
                'question' => 'Cât text încape într-un cod QR?',
                'answer' => 'Până la 2.953 de octeți de text la nivelul Scăzut sau 7.089 de cifre. Cu cât pui mai mult conținut, cu atât codul este mai dens și mai greu de scanat, așa că folosește linkuri scurte.',
            ],
            [
                'question' => 'Pot schimba culorile?',
                'answer' => 'Da. Introdu orice culori HEX, dar păstrează codul închis la culoare pe un fundal deschis, cu contrast puternic. Multe scanere nu pot citi coduri deschise pe fundal închis.',
            ],
            [
                'question' => 'Se trimite textul meu undeva?',
                'answer' => 'Nu. Codul QR este creat în browserul tău, așa că textul, inclusiv parolele Wi-Fi, nu ajunge niciodată pe serverele noastre.',
            ],
            [
                'question' => 'Pot adăuga logoul meu?',
                'answer' => 'Da. Fă clic pe Deschide fișier lângă Logo și alege o imagine. Aceasta este plasată în mijlocul codului, iar codul trece la corecția de erori Ridicată, astfel încât să poată fi scanat în continuare. Păstrează dimensiunea logoului la 30% sau mai puțin și testează codul cu telefonul.',
            ],
        ],
        'labels' => [
            'details' => 'Versiunea :version · :modules × :modules module',
            'too_long' => 'Textul este prea lung pentru un cod QR. La acest nivel de corecție a erorilor limita este de :limit octeți. Scurtează textul sau alege un nivel mai scăzut.',
            'invalid_color' => '„:value” nu este o culoare validă. Folosește un cod HEX, de exemplu #000000.',
            'logo_level' => 'Corecție de erori ridicată (logo)',
            'invalid_logo' => 'Logoul trebuie să fie un fișier imagine, de exemplu PNG, JPG sau SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Generator de coduri QR bancare Vietnam',
        'title' => 'Generator de coduri QR bancare Vietnam - Creează un cod QR pentru transfer bancar (static sau dinamic)',
        'description' => 'Creează un cod QR pentru transfer bancar pe care îl poate scana orice aplicație bancară din Vietnam. Alege banca, introdu numărul contului și adaugă suma și un mesaj pentru transfer, pentru a obține un cod QR dinamic.',
        'faq' => [
            [
                'question' => 'Care este diferența dintre un cod QR static și unul dinamic?',
                'answer' => 'Un cod QR static conține doar banca și numărul contului, deci plătitorul introduce suma. Îl printezi o singură dată și îl folosești pentru toate plățile. Un cod QR dinamic conține și suma, așa că plătitorul doar confirmă transferul. Creează unul nou pentru fiecare comandă sau factură.',
            ],
            [
                'question' => 'Ce aplicații îl pot scana?',
                'answer' => 'Orice aplicație bancară din Vietnam care acceptă transferuri NAPAS 247, inclusiv Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB și VPBank, precum și portofele electronice precum MoMo și ZaloPay.',
            ],
            [
                'question' => 'Expiră un cod QR dinamic?',
                'answer' => 'Nu. „Dinamic” înseamnă aici că suma este inclusă în cod, nu că este stocat online. Datele se află chiar în cod, așa că funcționează cât timp contul este deschis.',
            ],
            [
                'question' => 'De ce sunt eliminate diacriticele din mesajul transferului?',
                'answer' => 'Băncile acceptă în mesajul transferului doar litere fără diacritice, cifre și spații, așa că „Thanh toán” devine „Thanh toan”. Mesajul poate avea cel mult 50 de caractere.',
            ],
            [
                'question' => 'Trebuie să introduc numele titularului contului?',
                'answer' => 'Nu. Aplicația bancară a plătitorului caută numele după bancă și numărul contului și îl afișează înainte de confirmarea transferului, astfel încât plătitorul îl poate verifica.',
            ],
            [
                'question' => 'Sunt trimise undeva informațiile mele bancare?',
                'answer' => 'Nu. Codul QR este creat în browser, deci numărul contului, suma și mesajul nu ajung niciodată pe serverele noastre.',
            ],
            [
                'question' => 'Pentru ce este ID-ul tranzacției?',
                'answer' => 'Folosește-l pentru numărul unei comenzi, facturi sau rezervări, ca să poți asocia fiecare plată. Este salvat în câmpul de referință al codului QR și adăugat și la începutul mesajului transferului, deoarece majoritatea băncilor afișează în extras doar mesajul. Folosește doar litere și cifre, cel mult 25 de caractere.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Numărul contului din aplicația bancară, fără spații. Nu numărul cardului.',
            'hint_type_static' => 'Conține doar contul tău. Plătitorul introduce suma, așa că îl poți printa o dată și reutiliza.',
            'hint_type_dynamic' => 'Include suma, deci plătitorul doar confirmă. Creează un cod nou pentru fiecare plată.',
            'hint_transaction_id' => 'Un număr de comandă sau de factură, pentru a asocia plata. Este adăugat la începutul mesajului transferului.',
            'hint_note' => 'Apare în transfer. Diacriticele sunt eliminate automat.',
            'placeholder_account' => 'ex. 0123456789',
            'placeholder_amount' => 'ex. 250000',
            'placeholder_transaction_id' => 'ex. DH1024',
            'placeholder_note' => 'ex. Plată pentru comandă',
            'any_amount' => 'Suma este introdusă de plătitor',
            'invalid_account' => 'Introdu un număr de cont valid: cel mult 19 litere sau cifre.',
            'invalid_bank' => 'Alege o bancă din listă.',
            'invalid_amount' => 'Introdu o sumă pentru un cod QR dinamic sau alege Static pentru ca plătitorul să o introducă.',
            'note_too_long' => 'ID-ul tranzacției și mesajul transferului pot avea împreună cel mult :max caractere.',
            'invalid_transaction_id' => 'ID-ul tranzacției poate conține doar litere și cifre, cel mult :max caractere.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Numere în cuvinte',
        'title' => 'Convertor online de numere în cuvinte',
        'description' => 'Scrie numerele cu litere în engleză, spaniolă, vietnameză sau japoneză, inclusiv zecimale.',
        'faq' => [
            [
                'question' => 'Cât de mare poate fi numărul pe care îl scrie?',
                'answer' => 'Până la 30 de cifre, cu orice număr de zecimale.',
            ],
            [
                'question' => 'Cum se citesc zecimalele?',
                'answer' => 'Cifră cu cifră după virgulă, de exemplu „trei virgulă unu patru” pentru 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'too_large' => 'Numerele pot avea cel mult :digits cifre',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validator TOML',
        'title' => 'Validator TOML online - Verifică sintaxa TOML',
        'description' => 'Verifică fișiere TOML precum Cargo.toml sau pyproject.toml pentru erori de sintaxă, cu linia și coloana exactă.',
        'faq' => [
            [
                'question' => 'Ce versiune TOML este acceptată?',
                'answer' => 'TOML 1.0, versiunea actuală folosită de Cargo, Poetry, uv și de majoritatea celorlalte instrumente.',
            ],
            [
                'question' => 'Fișierul meu este încărcat?',
                'answer' => 'Nu. Fișierul este analizat în browserul tău.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML invalid',
            'location' => 'linia :line, coloana :column',
            'valid' => 'TOML valid.',
            'summary' => ':tables tabele și :keys chei.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validator JavaScript',
        'title' => 'Validator JavaScript online - Verifică sintaxa JS',
        'description' => 'Găsește erorile de sintaxă JavaScript cu linia și coloana exactă. Codul tău este doar analizat, niciodată executat.',
        'faq' => [
            [
                'question' => 'Codul meu se execută?',
                'answer' => 'Nu. Este doar analizat cu parserul acorn, deci nimic din el nu este executat.',
            ],
            [
                'question' => 'Verifică și erori de logică sau stil?',
                'answer' => 'Nu. Verifică doar sintaxa: paranteze, virgule, cuvinte cheie și altele. Un linter precum ESLint găsește erorile de logică și problemele de stil.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript invalid',
            'location' => 'linia :line, coloana :column',
            'valid' => 'Nu s-au găsit erori de sintaxă.',
            'summary' => 'Analizat ca :type, cu :statements instrucțiuni de nivel superior.',
            'module' => 'un modul',
            'script' => 'un script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formatator Lua',
        'title' => 'Formatator și beautifier Lua online',
        'description' => 'Formatează codul Lua cu indentare și spațiere consecvente. Folosește StyLua, popularul formatator pentru Lua.',
        'faq' => [
            [
                'question' => 'Ce versiuni de Lua sunt acceptate?',
                'answer' => 'Lua 5.1 până la 5.4 și Luau (Roblox).',
            ],
            [
                'question' => 'Codul meu este încărcat pe server?',
                'answer' => 'Nu. StyLua rulează în browser ca WebAssembly, astfel căși codul rămâne pe dispozitivul tău.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu s-a putut formata codul Lua',
            'location' => 'rândul :line, coloana :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Convertor JSON în JSONL',
        'title' => 'Convertor online JSON în JSONL (JSON Lines)',
        'description' => 'Transformă un array JSON în JSON Lines, câte un obiect pe fiecare rând, sau transformă JSONL înapoi într-un array JSON.',
        'faq' => [
            [
                'question' => 'Ce este JSONL?',
                'answer' => 'JSON Lines este un format text cu o valoare JSON pe fiecare rând. Este folosit pentru jurnale, exporturi de date și seturi de date pentru învățare automată, deoarece poate fi citit rând cu rând.',
            ],
            [
                'question' => 'Ce se întâmplă dacă JSON-ul meu nu este un array?',
                'answer' => 'Un singur obiect devine o singură linie.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalid',
            'location' => 'rândul :line, coloana :column',
            'invalid_line' => 'JSON invalid pe rândul :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Convertor TOML în JSON',
        'title' => 'Convertor online TOML în JSON',
        'description' => 'Convertește fișierele de configurare TOML în JSON. Sunt acceptate tabele, array-uri de tabele și date.',
        'faq' => [
            [
                'question' => 'Cum sunt convertite datele TOML?',
                'answer' => 'Datele și orele devin șiruri ISO 8601, deoarece JSON nu are un tip pentru dată.',
            ],
            [
                'question' => 'Fișierul meu este încărcat pe server?',
                'answer' => 'Nu. Conversia se desfășoară în browser.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML invalid',
            'location' => 'rândul :line, coloana :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Convertor JSON în TOML',
        'title' => 'Convertor online JSON în TOML',
        'description' => 'Convertește JSON în TOML pentru fișiere de configurare. Obiectele imbricate devin tabele.',
        'faq' => [
            [
                'question' => 'Ce se întâmplă cu valorile null?',
                'answer' => 'TOML nu are null, așa că cheile cu valori null sunt omise.',
            ],
            [
                'question' => 'De ce trebuie JSON-ul să fie un obiect?',
                'answer' => 'Un document TOML este întotdeauna un tabel de chei, așa că nivelul superior al JSON-ului trebuie să fie un obiect, nu un array sau o valoare simplă.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON invalid',
            'location' => 'rândul :line, coloana :column',
            'needs_object' => 'Nivelul superior trebuie să fie un obiect JSON, de exemplu {"name": "app"}.',
            'cannot_convert' => 'Nu se poate converti în TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Convertor HTML în JSX',
        'title' => 'Convertor HTML în JSX pentru React',
        'description' => 'Convertește HTML în JSX pentru React: className, htmlFor, obiecte style, atribute în camelCase și etichete auto-închise.',
        'faq' => [
            [
                'question' => 'Ce modifică?',
                'answer' => 'class devine className, for devine htmlFor, stilurile inline devin obiecte, atributele precum tabindex devin camelCase, etichetele void sunt auto-închise, iar comentariile devin comentarii JSX.',
            ],
            [
                'question' => 'Se execută HTML-ul?',
                'answer' => 'Nu. Este analizat într-un șablon inert, astfel încât scripturile și gestionarii de evenimente nu se execută niciodată.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generator de tabele Markdown',
        'title' => 'Generator de tabele Markdown din Excel sau CSV',
        'description' => 'Lipește celulele din Excel, Google Sheets sau CSV și obține un tabel Markdown aliniat ordonat.',
        'faq' => [
            [
                'question' => 'Unde funcționează tabelul?',
                'answer' => 'Pe GitHub, GitLab, Notion, Obsidian și oriunde este acceptat Markdown în stil GitHub (GitHub-flavored Markdown) pentru tabele.',
            ],
            [
                'question' => 'Ce se întâmplă cu caracterul | din celulele mele?',
                'answer' => 'Este scris ca \\| pentru a nu strica tabelul.',
            ],
        ],
        'labels' => [
            'empty' => 'Nu s-au găsit rânduri',
            'column' => 'Coloana :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generator de tabele LaTeX',
        'title' => 'Generator de tabele LaTeX din Excel sau CSV',
        'description' => 'Lipește celulele dintr-o foaie de calcul sau dintr-un CSV și obține un tabular LaTeX, cu caracterele speciale scrise corect.',
        'faq' => [
            [
                'question' => 'Caracterele speciale sunt tratate?',
                'answer' => 'Da. Caractere precum &, %, $, # și _ sunt escapate, astfel încât tabelul se compilează.',
            ],
            [
                'question' => 'Pot elimina bordurile?',
                'answer' => 'Da. Dezactivează Borders pentru un tabel curat, cu o singură linie sub antet.',
            ],
        ],
        'labels' => [
            'empty' => 'Nu s-au găsit rânduri',
            'caption' => 'Legenda tabelului',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Convertor de la țoli la pixeli',
        'title' => 'Convertor de la țoli la pixeli (și de la pixeli la țoli)',
        'description' => 'Convertește țoli în pixeli și invers, la orice DPI, pentru ecrane, tipar și dimensiuni de imagini.',
        'faq' => [
            [
                'question' => 'Ce DPI ar trebui să folosesc?',
                'answer' => '96 pentru CSS și majoritatea ecranelor, 72 pentru Mac-urile mai vechi și unele instrumente de design, iar 300 pentru tipar.',
            ],
            [
                'question' => 'Pot converti mai multe valori?',
                'answer' => 'Da. Introdu câte o valoare pe rând.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI-ul trebuie să fie mai mare decât 0',
            'invalid' => 'Nu este un număr: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Convertor de cifre romane',
        'title' => 'Convertor de cifre romane și de date pentru tatuaje',
        'description' => 'Convertește numere în cifre romane și invers, și transformă date în cifre romane pentru tatuaje și gravuri.',
        'faq' => [
            [
                'question' => 'Cum scriu o dată în cifre romane?',
                'answer' => 'Introdu-o cu puncte, bare oblice sau liniuțe, de exemplu 12.25.2020. Fiecare parte este convertită, iar separatorii sunt păstrați: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Care este cel mai mare număr?',
                'answer' => '3999 (MMMCMXCIX), cel mai mare număr în cifre romane standard.',
            ],
        ],
        'labels' => [
            'range' => ':value este în afara intervalului. Cifrele romane merg de la 1 la 3999.',
            'invalid' => 'Nu este un număr sau o cifră romană: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calculator de viteză de redare',
        'title' => 'Calculator de viteză de redare pentru videoclipuri și podcasturi',
        'description' => 'Afla cât durează un videoclip, un curs sau un podcast la 1,25×, 1,5×, 2× sau la orice altă viteză.',
        'faq' => [
            [
                'question' => 'Ce formate de timp pot introduce?',
                'answer' => '1:23:45, 23:45, un număr de secunde sau 1h 20m 30s.',
            ],
            [
                'question' => 'Pot aduna un playlist?',
                'answer' => 'Introdu câte o durată pe fiecare rând ca să vezi fiecare durată la noua viteză.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este o durată: :value',
            'saves' => 'economisește :time',
            'adds' => 'adaugă :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Șir JSON pe mai multe rânduri',
        'title' => 'Convertor de șir JSON pe mai multe rânduri - Scapă textul pentru JSON',
        'description' => 'Transformă textul pe mai multe rânduri într-un șir JSON cu \\n și ghilimele scăpate sau transformă un șir JSON înapoi în text.',
        'faq' => [
            [
                'question' => 'De ce șirurile JSON nu pot ocupa mai multe rânduri?',
                'answer' => 'JSON nu permite întreruperi de rând brute în șiruri. Acestea trebuie scrise ca \\n, iar ghilimelele ca \\".',
            ],
            [
                'question' => 'Pot converti înapoi?',
                'answer' => 'Da. Alege Decodează sau apasă Inversează ca să transformi un șir JSON înapoi în text obișnuit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Acesta nu este un șir JSON valid',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Multiline în single line',
        'title' => 'Convertor de la mai multe rânduri la un rând - Unește rândurile online',
        'description' => 'Unește mai multe rânduri într-un singur rând cu un spațiu, o virgulă sau orice alt separator.',
        'faq' => [
            [
                'question' => 'Pot face o listă separată prin virgule?',
                'answer' => 'Da. Alege Virgulă sau Virgulă + spațiu ca separator.',
            ],
            [
                'question' => 'Ce face Taie rândurile?',
                'answer' => 'Elimină spațiile de la începutul și sfârșitul fiecărui rând și șterge rândurile goale.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generator de text mic',
        'title' => 'Generator de text mic - ᴛɪɴʏ Text, Exponent și Indice',
        'description' => 'Creează text mic cu litere mici capitale, exponent și indice pe care le poți lipi oriunde.',
        'faq' => [
            [
                'question' => 'De ce unele litere rămân normale?',
                'answer' => 'Unicode nu are o versiune mică pentru fiecare literă, mai ales la indice. Acele litere sunt păstrate așa cum sunt.',
            ],
            [
                'question' => 'Unde pot să-l folosesc?',
                'answer' => 'În biografii de pe rețele sociale, nume de utilizator, conversații și documente. Este text Unicode simplu, nu un font.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Litere mici capitale',
            'superscript' => 'Exponent',
            'subscript' => 'Indice',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generator de text vertical',
        'title' => 'Generator de text vertical - Scrie text de sus în jos',
        'description' => 'Scrie text vertical, de sus în jos. Fiecare rând devine o coloană, de la stânga la dreapta sau de la dreapta la stânga.',
        'faq' => [
            [
                'question' => 'Cum fac mai multe coloane?',
                'answer' => 'Scrie fiecare coloană pe propriul rând de introducere.',
            ],
            [
                'question' => 'Funcționează cu japoneză și chineză?',
                'answer' => 'Da. Alege Dreapta spre stânga pentru aspectul vertical tradițional.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generator de text glitch',
        'title' => 'Generator de text glitch - text Zalgo înfricoșător',
        'description' => 'Transformă textul într-un text glitch (Zalgo) înfricoșător, cu semne Unicode suprapuse. Copiază și lipește-l oriunde.',
        'faq' => [
            [
                'question' => 'Cum funcționează textul glitch?',
                'answer' => 'Semnele combinatorii Unicode sunt adăugate deasupra, prin și dedesubtul fiecărei litere. Se suprapun și se revarsă peste rândurile din apropiere.',
            ],
            [
                'question' => 'Se va afișa peste tot?',
                'answer' => 'Majoritatea aplicațiilor îl afișează, dar unele site-uri limitează sau elimină semnele combinatorii. Folosește intensitatea Scăzută pentru cele mai bune rezultate.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Scor de lizibilitate',
        'title' => 'Calculator Flesch-Kincaid pentru nivelul de clasă și lizibilitate',
        'description' => 'Obține scorul Flesch Reading Ease și nivelul de clasă Flesch-Kincaid pentru un text în engleză.',
        'faq' => [
            [
                'question' => 'Ce scor este bun?',
                'answer' => 'Pentru cititorii obișnuiți, urmărește un Reading Ease de 60 sau mai mult, sau un nivel de clasă de 8 sau mai puțin.',
            ],
            [
                'question' => 'Funcționează și în alte limbi?',
                'answer' => 'Formulele au fost create pentru limba engleză. Rezultatele pentru alte limbi nu sunt fiabile.',
            ],
        ],
        'labels' => [
            'no_words' => 'Introdu un text în engleză',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Nivel de clasă Flesch-Kincaid',
            'sentences' => 'Propoziții',
            'words' => 'Cuvinte',
            'syllables' => 'Silabe',
            'words_per_sentence' => 'Cuvinte pe propoziție',
            'syllables_per_word' => 'Silabe pe cuvânt',
            'very_easy' => 'Foarte ușor',
            'easy' => 'Ușor',
            'fairly_easy' => 'Destul de ușor',
            'standard' => 'Engleză simplă',
            'fairly_difficult' => 'Destul de dificil',
            'difficult' => 'Dificil',
            'very_difficult' => 'Foarte dificil',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generator de culori aleatorii',
        'title' => 'Generator de culori aleatorii - HEX, RGB și HSL',
        'description' => 'Generează culori aleatorii în format HEX, RGB sau HSL, dintr-o culoare oarecare sau doar în tonuri pastelate, vii ori închise.',
        'faq' => [
            [
                'question' => 'Cum sunt alese culorile?',
                'answer' => 'Nuanța, saturația și luminozitatea sunt alese aleatoriu în intervalul tonului pe care îl alegi.',
            ],
            [
                'question' => 'Pot copia o singură culoare?',
                'answer' => 'Da. Apasă pe o mostră pentru a copia valoarea acesteia.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator de parole memorabile',
        'title' => 'Generator de parole memorabile - Fraze de acces aleatorii',
        'description' => 'Creează parole puternice formate din cuvinte aleatorii, ușor de reținut și de tastat.',
        'faq' => [
            [
                'question' => 'Sunt sigure aceste parole?',
                'answer' => 'Da, dacă sunt suficient de lungi. Fiecare cuvânt adaugă aproximativ 8,8 biți de aleatoriu; 5 cuvinte cu un număr oferă aproximativ 51 de biți. Folosește 6 sau mai multe cuvinte pentru conturile importante.',
            ],
            [
                'question' => 'Sunt trimise parolele undeva?',
                'answer' => 'Nu. Sunt generate în browserul tău, cu generatorul său sigur de numere aleatorii.',
            ],
        ],
        'labels' => [
            'strength' => 'Fiecare parolă are aproximativ :bits biți de aleatoriu.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generator de nume de utilizator',
        'title' => 'Generator aleatoriu de nume de utilizator pentru jocuri și Twitch',
        'description' => 'Generează nume de utilizator unice pentru jocuri, Twitch, rețele sociale sau conturi de test.',
        'faq' => [
            [
                'question' => 'Cum sunt create numele?',
                'answer' => 'Se combină un adjectiv și un substantiv aleatorii, cu un număr opțional pentru a le face mai unice.',
            ],
            [
                'question' => 'Sunt disponibile aceste nume?',
                'answer' => 'Sunt aleatorii, așa că verifică pe site-ul pe care vrei să îl folosești.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generator de da sau nu',
        'title' => 'Generator de da sau nu - Generator aleatoriu de decizii',
        'description' => 'Nu te poți decide? Primești un răspuns aleatoriu da sau nu, cu „poate” ca opțiune.',
        'faq' => [
            [
                'question' => 'Răspunsul este cu adevărat aleatoriu?',
                'answer' => 'Da. Fiecare răspuns are aceeași șansă, ales cu generatorul sigur de numere aleatorii al browserului tău.',
            ],
            [
                'question' => 'Poate spune și poate?',
                'answer' => 'Da. Activează opțiunea Include „Poate”.',
            ],
        ],
        'labels' => [
            'yes' => 'Da',
            'no' => 'Nu',
            'maybe' => 'Poate',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generator de adevăr sau provocare',
        'title' => 'Generator de adevăr sau provocare - Întrebări și provocări aleatorii',
        'description' => 'Primești întrebări aleatorii de adevăr și provocări pentru petreceri și seri de jocuri. Potrivit pentru toată familia.',
        'faq' => [
            [
                'question' => 'Sunt întrebările potrivite pentru toată familia?',
                'answer' => 'Da. Toate întrebările și provocările sunt potrivite pentru prieteni și familie.',
            ],
            [
                'question' => 'În ce limbă sunt promptele?',
                'answer' => 'Întrebările și provocările sunt în limba engleză.',
            ],
        ],
        'labels' => [
            'truth' => 'Adevăr',
            'dare' => 'Provocare',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Limbaj neclar aleatoriu',
        'title' => 'Generator aleatoriu de limbaje neclare',
        'description' => 'Primești un limbaj neclar clasic, în engleză, pentru a exersa pronunția sau a le lansa provocări prietenilor.',
        'faq' => [
            [
                'question' => 'Cum ar trebui să le folosesc?',
                'answer' => 'Spune fiecare de trei ori, din ce în ce mai repede. Sunt excelente pentru exersarea vorbirii și pentru încălzire înainte de prezentări.',
            ],
            [
                'question' => 'În ce limbă sunt acestea?',
                'answer' => 'Sunt tongue twisters clasice în limba engleză.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Generator aleatoriu de proverbe',
        'title' => 'Generator aleatoriu de proverbe - Proverbe engleze',
        'description' => 'Obține un proverb tradițional englezesc, ales aleatoriu, pentru inspirație, lecții sau idei de scriere.',
        'faq' => [
            [
                'question' => 'De unde provin proverbele?',
                'answer' => 'Sunt cunoscute ca zicători tradiționale englezești.',
            ],
            [
                'question' => 'Pot obține încă unul?',
                'answer' => 'Da. Apasă pe Generează pentru un proverb nou.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Generator aleatoriu de întrebări de cultură generală',
        'title' => 'Întrebări aleatorii de cultură generală cu răspunsuri',
        'description' => 'Obține întrebări aleatorii de cultură generală, cu răspunsuri, pentru quiz-uri și seri de jocuri.',
        'faq' => [
            [
                'question' => 'Ce subiecte sunt acoperite?',
                'answer' => 'Științe, geografie, natură, corpul uman, numere și multe altele.',
            ],
            [
                'question' => 'În ce limbă sunt întrebările?',
                'answer' => 'Întrebările sunt în limba engleză.',
            ],
        ],
        'labels' => [
            'question' => 'Întrebare',
            'answer' => 'Răspuns',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Generator aleatoriu de cuvinte',
        'title' => 'Generator aleatoriu de cuvinte - Substantive, cuvinte în franceză și spaniolă',
        'description' => 'Obține substantive, adjective sau verbe engleze aleatorii, sau cuvinte în franceză și spaniolă, cu sensul lor.',
        'faq' => [
            [
                'question' => 'Pentru ce pot folosi cuvintele aleatorii?',
                'answer' => 'Idei pentru desen, inspirație pentru scris, jocuri de cuvinte, nume și exerciții de limbă.',
            ],
            [
                'question' => 'Cuvintele în franceză și spaniolă au traduceri?',
                'answer' => 'Da. Fiecare cuvânt își afișează sensul în engleză între paranteze.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Generator aleatoriu de nume japoneze',
        'title' => 'Generator aleatoriu de nume japoneze cu kanji',
        'description' => 'Obține nume japoneze aleatorii în kanji, cu lectura lor în romaji, folosind nume de familie și prenume comune.',
        'faq' => [
            [
                'question' => 'Sunt acestea nume japoneze reale?',
                'answer' => 'Da. Combină nume de familie japoneze comune și prenume populare.',
            ],
            [
                'question' => 'De ce numele de familie vine primul?',
                'answer' => 'În japoneză, numele de familie vine primul. Romaji-ul din paranteze urmează ordinea prenume-nume, obișnuită în engleză.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generator de nume fantasy',
        'title' => 'Generator de nume fantasy - Nume pentru pitici, vrăjitori, vampiri și D&D',
        'description' => 'Creează nume pentru personaje fantasy: elfi, pitici, vrăjitori, vampiri, dragonborn, tieflings, zei și multe altele.',
        'faq' => [
            [
                'question' => 'Sunt numele unice?',
                'answer' => 'Sunt construite din silabe și titluri, astfel că obții multe combinații noi.',
            ],
            [
                'question' => 'Pot să le folosesc în jocul sau cartea mea?',
                'answer' => 'Da. Numele sunt generate, așa că le poți folosi cum dorești.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generator de nume de locuri',
        'title' => 'Generator de nume pentru orașe, regate și școli fantasy',
        'description' => 'Generează nume pentru orașe, regate, repere, școli de magie și școli, plus idei de decor pentru povești.',
        'faq' => [
            [
                'question' => 'Ce este un decor pentru povești?',
                'answer' => 'O idee dintr-o propoziție despre locul în care se petrece o poveste, de exemplu un oraș plutitor în care nu a plouat de o sută de ani.',
            ],
            [
                'question' => 'Pot folosi numele în jocul sau cartea mea?',
                'answer' => 'Da. Sunt generate, așa că le poți folosi cum dorești.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generator de titluri de cărți',
        'title' => 'Generator de titluri de cărți - Fantasy, mister, romantic și science fiction',
        'description' => 'Obține idei de titluri pentru povești de fantasy, mister, romantic, science fiction și thriller.',
        'faq' => [
            [
                'question' => 'Sunt acestea titluri de cărți reale?',
                'answer' => 'Nu. Sunt create din șabloane, deși un titlu scurt poate coincide întâmplător cu al unei cărți existente.',
            ],
            [
                'question' => 'Pot alege un gen?',
                'answer' => 'Da, sau alege Oricare pentru un amestec.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generator de costume de Halloween',
        'title' => 'Generator aleatoriu de idei pentru costume de Halloween',
        'description' => 'Obține idei aleatorii de costume de Halloween pentru o persoană sau pentru un grup întreg.',
        'faq' => [
            [
                'question' => 'Ce fel de idei oferă?',
                'answer' => 'O întorsătură plus un personaj clasic, de exemplu un vampir disco sau o mumie somnoroasă.',
            ],
            [
                'question' => 'Are costume de grup?',
                'answer' => 'Da. Activează Costum de grup pentru idei pentru prieteni și familii.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generator aleatoriu de sporturi',
        'title' => 'Generator aleatoriu de sporturi',
        'description' => 'Alege sporturi aleatorii pentru jocuri, ore de educație fizică, subiecte de desen sau pentru a încerca ceva nou.',
        'faq' => [
            [
                'question' => 'Câte sporturi există?',
                'answer' => 'Mai mult de 60, de la tir cu arcul până la yoga.',
            ],
            [
                'question' => 'Poate alege fără repetări?',
                'answer' => 'Da. Fiecare listă nu repetă niciodată un sport.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Convertor de lungimi',
        'title' => 'Convertor de lungimi: metri, picioare, inci, mile și altele',
        'description' => 'Convertește între lungimi metrice și imperiale: milimetri, centimetri, metri, kilometri, inci, picioare, yarzi, mile și mile marine.',
        'faq' => [
            [
                'question' => 'Câți centimetri are un inci?',
                'answer' => 'Exact 2,54. Un inci este definit ca 25,4 mm din 1959.',
            ],
            [
                'question' => 'Pot amesteca unități într-o listă?',
                'answer' => 'Da. Adaugă o unitate după un număr, de exemplu 6 ft sau 12 in, iar acel rând este convertit din unitatea respectivă.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alege o unitate din care și în care să convertești',
        ],
    ],

    'weight-converter' => [
        'name' => 'Convertor de greutate',
        'title' => 'Convertor de greutate: kilograme, livre, uncii, stone și altele',
        'description' => 'Convertește greutatea și masa între grame, kilograme, tone, uncii, livre, stone, tone SUA și Marea Britanie și carate.',
        'faq' => [
            [
                'question' => 'Câte livre are un kilogram?',
                'answer' => 'Aproximativ 2,2046. O livră este exact 0,45359237 kg.',
            ],
            [
                'question' => 'Care este diferența dintre o tonă americană și o tonă britanică?',
                'answer' => 'O tonă americană (short) înseamnă 2.000 lb, aproximativ 907 kg. O tonă britanică (long) înseamnă 2.240 lb, aproximativ 1.016 kg. O tonă metrică are 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate din care să convertiți și una în care să convertiți',
        ],
    ],

    'volume-converter' => [
        'name' => 'Convertor de volum',
        'title' => 'Convertor de volum: litri, galoane, cești, uncii lichide și multe altele',
        'description' => 'Convertiți volumele de lichide și de gătit între mililitri, litri, metri cubi, lingurițe, linguri, cești, pinte, cuarte și galoane americane sau britanice.',
        'faq' => [
            [
                'question' => 'Sunt galoanele americane și cele britanice la fel?',
                'answer' => 'Nu. Un galon american are aproximativ 3,785 L, iar un galon britanic (imperial) are aproximativ 4,546 L. Pintele și uncia lichidă diferă și ele, așa că alegeți unitatea potrivită.',
            ],
            [
                'question' => 'Ce ceașcă se folosește?',
                'answer' => 'Ceașca standard americană, adică 1/16 dintr-un galon american, aproximativ 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate din care să convertiți și una în care să convertiți',
        ],
    ],

    'area-converter' => [
        'name' => 'Convertor de suprafață',
        'title' => 'Convertor de suprafață: metri pătrați, picioare pătrate, acri, hectare și multe altele',
        'description' => 'Convertiți suprafețele între milimetri pătrați, centimetri pătrați, metri pătrați și kilometri pătrați, hectare, țoli pătrați, picioare, yarzi și mile pătrate, precum și acri.',
        'faq' => [
            [
                'question' => 'Câte picioare pătrate are un metru pătrat?',
                'answer' => 'Aproximativ 10,764.',
            ],
            [
                'question' => 'Cât de mare este un acru?',
                'answer' => '43.560 de picioare pătrate, aproximativ 4.047 m² sau 0,405 hectare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate din care să convertiți și una în care să convertiți',
        ],
    ],

    'time-converter' => [
        'name' => 'Convertor de timp',
        'title' => 'Convertor de unități de timp: secunde, minute, ore, zile, ani și multe altele',
        'description' => 'Convertiți durate între nanosecunde, milisecunde, secunde, minute, ore, zile, săptămâni, luni, ani, decenii și secole.',
        'faq' => [
            [
                'question' => 'Cât durează o lună sau un an aici?',
                'answer' => 'Un an gregorian mediu de 365,2425 zile, iar o lună de o douăsprezecime din acesta, aproximativ 30,44 zile. Folosiți zilele pentru intervale exacte din calendar.',
            ],
            [
                'question' => 'Pot converti un timestamp într-o dată?',
                'answer' => 'Folosiți în acest scop Convertorul Unix Timestamp. Acest instrument convertește durate de timp.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate din care să convertiți și una în care să convertiți',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Convertor de temperatură',
        'title' => 'Convertor de temperatură: Celsius, Fahrenheit, Kelvin și Rankine',
        'description' => 'Convertiți temperaturile între grade Celsius, Fahrenheit, Kelvin și Rankine.',
        'faq' => [
            [
                'question' => 'Care este formula de conversie de la Celsius la Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. De exemplu, 20 °C este egal cu 68 °F.',
            ],
            [
                'question' => 'Pot converti temperaturi negative?',
                'answer' => 'Da. Introduceți semnul minus, de exemplu -40. La -40, scalele Celsius și Fahrenheit au aceeași valoare.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate de convertit din și în',
        ],
    ],

    'speed-converter' => [
        'name' => 'Convertor de viteză',
        'title' => 'Convertor de viteză: km/h, mph, m/s, noduri și Mach',
        'description' => 'Convertiți viteza între metri pe secundă, kilometri pe oră, mile pe oră, noduri, picioare pe secundă și Mach.',
        'faq' => [
            [
                'question' => 'Cum convertesc km/h în mph?',
                'answer' => 'Împărțiți la 1,609344. De exemplu, 100 km/h înseamnă aproximativ 62,14 mph.',
            ],
            [
                'question' => 'Ce viteză reprezintă Mach 1 aici?',
                'answer' => '343 m/s, viteza sunetului în aer uscat la 20 °C. Valoarea reală se modifică în funcție de temperatură și altitudine.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate de convertit din și în',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Convertor de spațiu de stocare a datelor',
        'title' => 'Convertor de spațiu de stocare a datelor: Bytes, KB, MB, GB, TB și GiB',
        'description' => 'Convertiți dimensiunile fișierelor și ale discurilor între biți, bytes, kilobytes, megabytes, gigabytes și terabytes, precum și versiunile lor binare KiB, MiB, GiB și TiB.',
        'faq' => [
            [
                'question' => 'De ce unitatea mea de 1 TB arată aproximativ 931 GB?',
                'answer' => 'Producătorii de discuri folosesc unități zecimale (1 TB = 10¹² bytes), iar multe sisteme afișează unități binare (1 TiB = 2⁴⁰ bytes). 1 TB este aproximativ 0,909 TiB, afișat ca „931 GB”.',
            ],
            [
                'question' => 'Care este diferența dintre b și B?',
                'answer' => 'Un b mic este un bit, iar un B mare este un byte, adică 8 biți. Vitezele rețelei sunt de obicei exprimate în biți.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nu este un număr: :value',
            'invalid_unit' => 'Unitate necunoscută: :value',
            'unknown_unit' => 'Alegeți o unitate de convertit din și în',
        ],
    ],

    'currency-converter' => [
        'name' => 'Convertor valutar',
        'title' => 'Convertor valutar: USD, EUR, GBP, JPY, VND și 60 de monede',
        'description' => 'Convertește bani între 60 de monede ale lumii, inclusiv dolarul american, euro, lira sterlină, yenul și dongul vietnamez, cu cursuri actualizate zilnic.',
        'faq' => [
            [
                'question' => 'Cât de des sunt actualizate cursurile de schimb?',
                'answer' => 'O dată pe zi. Sunt cursuri medii de piață, între prețul de cumpărare și cel de vânzare, așa că banca sau cardul tău pot aplica un curs puțin diferit.',
            ],
            [
                'question' => 'Pot distribui o conversie?',
                'answer' => 'Da. Adresa paginii păstrează suma și monedele, așa că o poți salva la favorite sau trimite linkul.',
            ],
        ],
        'labels' => [
            'amount' => 'Sumă',
            'rate_updated' => 'Curs mediu de piață · actualizat :date',
            'common_amounts' => 'Sume uzuale',
            'other_currencies' => 'În alte monede',
            'invalid' => 'Nu este o sumă: :value',
            'rates_unavailable' => 'Cursurile de schimb nu au putut fi încărcate. Verifică conexiunea și încearcă din nou.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Calculator taxe Etsy',
        'title' => 'Calculator taxe Etsy - Taxe Etsy, profit și preț de prag de rentabilitate',
        'description' => 'Calculează taxele Etsy pentru listare, tranzacție, procesarea plăților și Offsite Ads și vezi profitul și marja pentru fiecare vânzare.',
        'faq' => [
            [
                'question' => 'Ce taxe percepe Etsy pentru fiecare vânzare?',
                'answer' => 'O taxă de listare de 0,20 $, o taxă de tranzacție de 6,5% din prețul articolului plus transport și o taxă de procesare a plății, care în SUA este de 3% + 0,25 $. Offsite Ads adaugă 12% sau 15% atunci când vânzarea provine dintr-o reclamă.',
            ],
            [
                'question' => 'Ce ar trebui să introduc ca fiind costurile mele?',
                'answer' => 'Tot ce te costă articolul: materiale, ambalaj și transportul pe care îl plătești. Lasă transportul sau costurile la 0 dacă nu se aplică.',
            ],
            [
                'question' => 'Ce este prețul de prag de rentabilitate?',
                'answer' => 'Cel mai mic preț al articolului la care vânzarea acoperă toate taxele Etsy și costurile tale, astfel încât profitul să fie zero.',
            ],
            [
                'question' => 'Sunt taxele întotdeauna exacte?',
                'answer' => 'Respectă tarifele standard publicate de Etsy. Unele țări adaugă o taxă de operare reglementară sau o taxă de conversie valutară, iar taxa pe vânzări nu este inclusă, așa că verifică suma finală în contul tău de plăți Etsy.',
            ],
        ],
        'fields' => [
            'price' => 'Prețul articolului',
            'shipping' => 'Transport încasat',
            'costs' => 'Costurile tale',
        ],
        'labels' => [
            'order_total' => 'Total comandă',
            'total_fees' => 'Total taxe',
            'of_order' => ':percent din comandă',
            'costs' => 'Costurile tale',
            'profit' => 'Profit',
            'margin' => 'Marjă',
            'break_even' => 'Preț de prag de rentabilitate',
            'break_even_hint' => 'Cel mai mic preț fără pierdere',
            'listing_fee' => 'Taxă de listare',
            'transaction_fee' => 'Taxă de tranzacție',
            'processing_fee' => 'Procesarea plăților',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Calculator taxe Shopify',
        'title' => 'Calculator taxe Shopify - Taxe de tranzacție și profit pe comandă',
        'description' => 'Calculează taxele pentru cardurile Shopify Payments și taxele de tranzacție ale terților pentru planurile Basic, Grow și Advanced și vezi profitul pe comandă.',
        'faq' => [
            [
                'question' => 'Cât reține Shopify la fiecare vânzare?',
                'answer' => 'Cu Shopify Payments în SUA, plățile online cu cardul costă 2,9% + 0,30 $ pe Basic, 2,7% + 0,30 $ pe Grow și 2,5% + 0,30 $ pe Advanced.',
            ],
            [
                'question' => 'Ce este taxa de tranzacție a terților?',
                'answer' => 'Dacă folosești alt procesator de plăți, precum PayPal, Shopify percepe 2% pe Basic, 1% pe Grow și 0,6% pe Advanced, în plus față de taxa procesatorului.',
            ],
            [
                'question' => 'Este inclus prețul lunar al planului?',
                'answer' => 'Nu. Calculatorul arată taxele pentru fiecare comandă. Împarte prețul lunar al planului la numărul tău de comenzi pentru a vedea costul pe comandă.',
            ],
        ],
        'fields' => [
            'price' => 'Prețul articolului',
            'shipping' => 'Transport încasat',
            'costs' => 'Costurile tale',
        ],
        'labels' => [
            'order_total' => 'Total comandă',
            'total_fees' => 'Total taxe',
            'of_order' => ':percent din comandă',
            'costs' => 'Costurile tale',
            'profit' => 'Profit',
            'margin' => 'Marjă',
            'break_even' => 'Preț de echilibru (break-even)',
            'break_even_hint' => 'Cel mai mic preț fără pierdere',
            'card_fee' => 'Comision card',
            'third_party_fee' => 'Comision terț',
            'paypal_fee' => 'Comision PayPal',
            'gateway_note' => 'Comisioanele proprii ale procesatorului tău de plăți nu sunt incluse.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Calculator comisioane eBay',
        'title' => 'Calculator comisioane eBay - Comision la valoarea finală și profit',
        'description' => 'Calculează comisioanele eBay la valoarea finală, comisionul per comandă și costurile Promoted Listings și vezi-ți profitul și prețul de echilibru.',
        'faq' => [
            [
                'question' => 'Cât este comisionul eBay la valoarea finală?',
                'answer' => 'Pentru majoritatea categoriilor din SUA este 13,6% din totalul plătit de cumpărător, până la 7.500 USD, și 2,35% peste această sumă. Unele categorii folosesc alte procente, așa că poți modifica procentul.',
            ],
            [
                'question' => 'Ce este comisionul per comandă?',
                'answer' => '0,30 USD pentru comenzile de 10 USD sau mai puțin și 0,40 USD pentru comenzile mai mari.',
            ],
            [
                'question' => 'Cum se calculează Promoted Listings?',
                'answer' => 'Introdu procentul reclamei tale. Calculatorul îl aplică la totalul comenzii, așa cum este facturată o vânzare promovată.',
            ],
            [
                'question' => 'Este inclus impozitul pe vânzări?',
                'answer' => 'Nu. eBay aplică comisionul la valoarea finală și asupra impozitului pe vânzări pe care îl colectează, deci comisionul tău real poate fi puțin mai mare.',
            ],
        ],
        'fields' => [
            'price' => 'Prețul articolului',
            'shipping' => 'Transport taxat',
            'costs' => 'Costurile tale',
        ],
        'labels' => [
            'order_total' => 'Total comandă',
            'total_fees' => 'Total comisioane',
            'of_order' => ':percent din comandă',
            'costs' => 'Costurile tale',
            'profit' => 'Profit',
            'margin' => 'Marjă',
            'break_even' => 'Preț de echilibru (break-even)',
            'break_even_hint' => 'Cel mai mic preț fără pierdere',
            'final_value_fee' => 'Comision la valoarea finală',
            'per_order_fee' => 'Comision per comandă',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Calculator comisioane PayPal',
        'title' => 'Calculator comisioane PayPal - Comisioane și cât să soliciți',
        'description' => 'Vezi cât reține PayPal dintr-o plată sau cât să soliciți ca să primești o sumă exactă după comisioane.',
        'faq' => [
            [
                'question' => 'Cât percepe PayPal?',
                'answer' => 'În SUA, plățile PayPal Checkout costă 3,49% + 0,49 USD, plățile cu cardul 2,99% + 0,49 USD, iar plățile pentru bunuri și servicii 2,99%. Plățile internaționale adaugă 1,5%.',
            ],
            [
                'question' => 'Cum primesc o sumă exactă?',
                'answer' => 'Alege „Suma de solicitat” și introdu suma pe care vrei s-o primești. Calculatorul găsește suma pe care trebuie s-o ceri pentru ca, după comisioane, să primești exact această sumă.',
            ],
            [
                'question' => 'Ce tip de plată ar trebui să aleg?',
                'answer' => 'PayPal Checkout pentru plățile făcute printr-un buton PayPal de pe site-ul tău, plată cu cardul pentru cardurile plătite prin PayPal și bunuri și servicii pentru plățile trimise către tine dintr-un cont PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Suma plății',
            'target' => 'Suma pe care vrei s-o primești',
        ],
        'labels' => [
            'payment' => 'Plată',
            'fee' => 'Comision PayPal',
            'you_receive' => 'Primești',
            'request' => 'Suma de solicitat',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calculator de marjă de profit',
        'title' => 'Calculator de marjă de profit - marjă, adaos comercial și preț de vânzare',
        'description' => 'Calculează profitul, marja și adaosul comercial pornind de la cost și preț sau află prețul de vânzare pentru o marjă sau un adaos țintă.',
        'faq' => [
            [
                'question' => 'Care este diferența dintre marjă și adaos comercial?',
                'answer' => 'Marja este profitul exprimat ca procent din prețul de vânzare. Adaosul comercial este profitul exprimat ca procent din cost. Un produs de 40 $ vândut cu 100 $ are o marjă de 60% și un adaos de 150%.',
            ],
            [
                'question' => 'Cum aflu prețul pentru o marjă țintă?',
                'answer' => 'Alege „Preț din marjă” și introdu costul și marja dorită. Prețul este cost ÷ (1 − marjă).',
            ],
            [
                'question' => 'De ce marja nu poate fi 100%?',
                'answer' => 'O marjă de 100% înseamnă că produsul nu costă nimic, deci niciun preț nu o poate atinge pornind de la un cost real.',
            ],
        ],
        'fields' => [
            'cost' => 'Cost',
            'price' => 'Preț de vânzare',
            'margin' => 'Marjă țintă',
            'markup' => 'Adaos țintă',
        ],
        'labels' => [
            'margin_too_high' => 'Marja trebuie să fie sub 100%',
            'cost' => 'Cost',
            'price' => 'Preț',
            'profit' => 'Profit',
            'margin' => 'Marjă',
            'markup' => 'Adaos',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Calculator de credit',
        'title' => 'Calculator de credit - Rată lunară, dobândă și durata de rambursare',
        'description' => 'Calculează rata lunară, dobânda totală și costul total al unui credit și vezi cum plățile suplimentare îl scurtează.',
        'faq' => [
            [
                'question' => 'Cum se calculează rata lunară?',
                'answer' => 'Se folosește formula standard de amortizare: rată = P × r ÷ (1 − (1 + r)^−n), unde P este suma creditului, r dobânda lunară (dobânda anuală ÷ 12), iar n numărul de luni.',
            ],
            [
                'question' => 'Ce efect are o plată lunară suplimentară?',
                'answer' => 'Fiecare sumă suplimentară merge direct în principal, deci se acumulează mai puțină dobândă în fiecare lună. Creditul se termină mai devreme și costă mai puțin în total.',
            ],
            [
                'question' => 'Include comisioane, asigurări sau taxe?',
                'answer' => 'Nu. Include doar principalul și dobânda la o rată fixă. Adaugă separat eventualele comisioane, asigurări sau impozite pe proprietate.',
            ],
            [
                'question' => 'Ce se întâmplă dacă dobânda este 0%?',
                'answer' => 'Suma creditului se împarte pur și simplu la numărul de luni și nu se percepe dobândă.',
            ],
        ],
        'fields' => [
            'amount' => 'Suma creditului',
            'rate' => 'Dobânda anuală',
            'term_years' => 'Durata creditului (ani)',
            'term_months' => 'Durata creditului (luni)',
            'extra' => 'Plată lunară suplimentară',
        ],
        'labels' => [
            'term_required' => 'Introdu o durată a creditului de cel puțin 1 lună',
            'term_too_long' => 'Durata creditului poate fi de maximum 100 de ani',
            'monthly_payment' => 'Rata lunară',
            'includes_extra' => 'Include :amount suplimentar',
            'total_interest' => 'Dobânda totală',
            'of_total' => 'Reprezintă :percent din totalul plătit',
            'interest_saved' => 'Cu :amount mai puțină dobândă',
            'total_paid' => 'Total plătit',
            'payoff_time' => 'Durata de rambursare',
            'payments' => ':count rate lunare',
            'time_saved' => 'Cu :time mai devreme',
            'principal' => 'Suma creditului',
            'interest' => 'Dobândă',
            'note' => 'Presupune o dobândă fixă, plăți lunare și fără comisioane.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Calculator de credit ipotecar',
        'title' => 'Calculator de credit ipotecar - Rată lunară cu taxe și asigurare',
        'description' => 'Calculează rata lunară a creditului ipotecar pe baza prețului locuinței, avansului, dobânzii și duratei, inclusiv impozitul pe proprietate, asigurarea și cheltuielile de asociație.',
        'faq' => [
            [
                'question' => 'Ce include rata lunară?',
                'answer' => 'Principalul și dobânda creditului, plus o douăsprezecime din impozitul anual pe proprietate și din asigurarea locuinței, plus eventualele cheltuieli lunare de asociație.',
            ],
            [
                'question' => 'Cât avans îmi trebuie?',
                'answer' => 'Depinde de creditor și de tipul creditului. 20% este frecvent, deoarece de obicei evită asigurarea ipotecară privată (PMI), dar multe credite acceptă mai puțin.',
            ],
            [
                'question' => 'Este inclusă asigurarea PMI?',
                'answer' => 'Nu. Dacă avansul este sub 20%, creditorul poate adăuga PMI. Adaugă costul anual al acesteia în câmpul pentru asigurarea locuinței ca să o incluzi.',
            ],
            [
                'question' => 'Funcționează pentru credite ipotecare cu dobândă variabilă?',
                'answer' => 'Presupune o rată fixă pe toată durata creditului. Pentru un credit ipotecar cu dobândă variabilă, arată rata lunară doar pentru dobânda curentă.',
            ],
        ],
        'fields' => [
            'price' => 'Prețul locuinței',
            'down_payment' => 'Avans',
            'rate' => 'Rata anuală a dobânzii',
            'term_years' => 'Durata creditului (ani)',
            'property_tax' => 'Impozit pe proprietate pe an',
            'insurance' => 'Asigurarea locuinței pe an',
            'hoa' => 'Taxa de asociație pe lună',
        ],
        'labels' => [
            'down_payment_too_high' => 'Avansul poate fi cel mult 100%',
            'term_required' => 'Introdu o durată a creditului de cel puțin 1 an',
            'monthly_payment' => 'Rata lunară',
            'principal_interest' => 'Capital și dobândă',
            'of_payment' => ':percent din rată',
            'loan_amount' => 'Suma creditului',
            'down_payment_amount' => 'Avans de :amount',
            'total_interest' => 'Dobânda totală',
            'over_term' => 'Pe parcursul a :count rate lunare',
            'property_tax' => 'Impozit pe proprietate',
            'insurance' => 'Asigurarea locuinței',
            'hoa' => 'Taxa de asociație',
            'taxes_fees' => 'Impozite, asigurare și asociație',
            'note' => 'Presupune o rată fixă a dobânzii. Asigurarea PMI și costurile de închidere nu sunt incluse.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calculator de dobândă compusă',
        'title' => 'Calculator de dobândă compusă - economii și creșterea investițiilor',
        'description' => 'Vezi cum cresc o sumă inițială și contribuțiile lunare prin dobândă compusă, capitalizată anual, trimestrial, lunar sau zilnic.',
        'faq' => [
            [
                'question' => 'Ce este dobânda compusă?',
                'answer' => 'Dobânda care se adaugă la sold și apoi produce la rândul ei dobândă. În timp, dobânda la dobândă crește mai repede decât depunerile.',
            ],
            [
                'question' => 'Ce schimbă frecvența capitalizării?',
                'answer' => 'Cât de des se adaugă dobânda. Cu cât se adaugă mai des, cu atât câștigi mai mult la aceeași rată: 7% capitalizat lunar înseamnă o dobândă efectivă de 7,23% pe an.',
            ],
            [
                'question' => 'Când se adaugă contribuțiile?',
                'answer' => 'La sfârșitul fiecărei luni. Fiecare contribuție produce apoi dobândă pentru lunile rămase.',
            ],
            [
                'question' => 'Include impozitele sau inflația?',
                'answer' => 'Nu. Rezultatul este soldul înainte de impozite, comisioane și inflație.',
            ],
        ],
        'fields' => [
            'principal' => 'Suma inițială',
            'contribution' => 'Contribuție lunară',
            'rate' => 'Rata anuală a dobânzii',
            'years' => 'Ani',
        ],
        'labels' => [
            'years_too_long' => 'Introdu cel mult 100 de ani',
            'final_balance' => 'Sold final',
            'interest_earned' => 'Dobândă câștigată',
            'of_balance' => ':percent din soldul final',
            'total_contributions' => 'Total contribuții',
            'effective_rate' => 'Rata anuală efectivă',
            'effective_rate_hint' => 'Rata cu dobânda compusă inclusă',
            'principal' => 'Suma inițială',
            'contributions' => 'Contribuții lunare',
            'interest' => 'Dobândă',
            'note' => 'Contribuțiile se adaugă la sfârșitul fiecărei luni. Impozitele, comisioanele și inflația nu sunt incluse.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Calculator pentru obiectiv de economisire',
        'title' => 'Calculator pentru obiectiv de economisire - Cât să economisești în fiecare lună',
        'description' => 'Află cât trebuie să economisești lunar pentru a atinge un obiectiv de economisire până la un termen limită, ținând cont de ce ai deja și de dobânda obținută.',
        'faq' => [
            [
                'question' => 'Cum se calculează depunerea lunară?',
                'answer' => 'Economiile tale actuale cresc cu dobândă până la termenul limită. Calculatorul găsește depunerea lunară egală care acoperă restul obiectivului, inclusiv dobânda adusă de aceste depuneri.',
            ],
            [
                'question' => 'Ce fac dacă nu am dobândă?',
                'answer' => 'Introdu 0%. Depunerea lunară este atunci suma necesară în continuare împărțită la numărul de luni.',
            ],
            [
                'question' => 'De ce este depunerea lunară 0?',
                'answer' => 'Economiile tale actuale ating obiectivul singure, datorită dobânzii obținute, deci nu sunt necesare depuneri.',
            ],
        ],
        'fields' => [
            'goal' => 'Obiectiv de economisire',
            'current' => 'Economii actuale',
            'rate' => 'Rata anuală a dobânzii',
            'years' => 'Ani pentru atingerea obiectivului',
        ],
        'labels' => [
            'years_required' => 'Introdu cel puțin 1 an',
            'years_too_long' => 'Introdu cel mult 100 de ani',
            'monthly_deposit' => 'Depunere lunară',
            'for_months' => 'Pentru :count luni',
            'total_deposits' => 'Total depuneri',
            'interest_earned' => 'Dobândă obținută',
            'final_balance' => 'Sold final',
            'reached_without_deposits' => 'Economiile tale actuale ating obiectivul singure',
            'current' => 'Economii actuale',
            'deposits' => 'Depuneri lunare',
            'interest' => 'Dobândă',
            'note' => 'Dobânda este capitalizată lunar, iar depunerile se fac la sfârșitul fiecărei luni.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Calculator ROI',
        'title' => 'Calculator ROI - Rentabilitatea investiției și ROI anualizat',
        'description' => 'Calculează rentabilitatea investiției, câștigul sau pierderea și ROI-ul anualizat pornind de la suma investită, suma recuperată și perioada de deținere.',
        'faq' => [
            [
                'question' => 'Cum se calculează ROI?',
                'answer' => 'ROI = (suma recuperată − suma investită) ÷ suma investită. O investiție de 10.000 care aduce 15.000 are un ROI de 50%.',
            ],
            [
                'question' => 'Ce este ROI-ul anualizat?',
                'answer' => 'Rata anuală de creștere care dă același rezultat, numită și CAGR: (recuperat ÷ investit)^(1 ÷ ani) − 1. Îți permite să compari investiții deținute pe perioade diferite.',
            ],
            [
                'question' => 'Poate fi ROI negativ?',
                'answer' => 'Da. Dacă recuperezi mai puțin decât ai investit, ROI-ul este negativ și arată procentul pierdut.',
            ],
        ],
        'fields' => [
            'invested' => 'Suma investită',
            'returned' => 'Suma recuperată',
            'years' => 'Ani de deținere',
        ],
        'labels' => [
            'invested_required' => 'Introdu suma investită',
            'roi' => 'ROI',
            'gain' => 'Câștig',
            'annualized_roi' => 'ROI anualizat',
            'annualized_hint' => 'Introdu anii de deținere pentru a-l vedea',
            'multiple' => 'Multiplu al banilor',
            'returned' => 'Suma recuperată',
            'invested' => 'Suma investită',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Pian virtual',
        'title' => 'Pian virtual - Cântă la pian online cu tastatura ta',
        'description' => 'Cântă la pian în browser cu mouse-ul, cu atingerea, cu tastatura calculatorului sau cu o claviatură MIDI și vezi numele fiecărei note și al fiecărui acord pe care le cânți.',
        'faq' => [
            [
                'question' => 'Ce taste ale calculatorului cântă la pian?',
                'answer' => 'A, S, D, F, G, H, J, K, L și ; cântă clapele albe, iar W, E, T, Y, U, O și P cântă clapele negre. Z și X urcă sau coboară o octavă.',
            ],
            [
                'question' => 'De ce nu se aud unele acorduri de la tastatura calculatorului?',
                'answer' => 'Multe tastaturi de calculator nu pot raporta anumite combinații de trei sau mai multe taste apăsate simultan. Atingerea sau o claviatură MIDI nu are această limită.',
            ],
            [
                'question' => 'Pot conecta un pian digital real?',
                'answer' => 'Da, dacă are MIDI prin USB sau Bluetooth, iar browserul tău acceptă Web MIDI, cum fac Chrome, Edge și Firefox. Butonul de conectare este ascuns când browserul nu îl acceptă.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Claviatură de pian',
            'playing' => 'Cânți',
            'octave' => 'Tastele calculatorului încep de la',
            'octave_down' => 'O octavă mai jos',
            'octave_up' => 'O octavă mai sus',
            'connect_midi' => 'Conectează claviatura MIDI',
            'midi_connected' => 'Conectat: :name',
            'midi_none' => 'Nu a fost găsită nicio claviatură MIDI. Conecteaz-o și se va conecta singură.',
            'midi_denied' => 'Browserul a blocat accesul MIDI. Permite-l din setările site-ului și încearcă din nou.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Căutare acorduri pian',
        'title' => 'Căutare acorduri pian - Acorduri, note și inversiuni',
        'description' => 'Vezi din ce clape este format orice acord la pian. Alege o fundamentală, un tip de acord și o inversiune pentru a obține notele, simbolul acordului și sunetul.',
        'faq' => [
            [
                'question' => 'Ce este o inversiune?',
                'answer' => 'Același acord, cu altă notă în bas. Do major este do–mi–sol în poziție fundamentală, mi–sol–do în prima inversiune și sol–do–mi în a doua inversiune.',
            ],
            [
                'question' => 'Ce înseamnă bara oblică din C/E?',
                'answer' => 'Litera de după bara oblică este cea mai gravă notă. C/E este un acord de do major cu mi în bas, adică prima sa inversiune.',
            ],
            [
                'question' => 'De ce o clapă neagră se numește D♭ într-un acord și C♯ în altul?',
                'answer' => 'Este aceeași clapă. Numele depinde de acord, deoarece fiecare notă a acordului folosește litera ei. Instrumentul alege numele fundamentalei care necesită cele mai puține diezi și bemoli.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Claviatură de pian',
            'inversion_missing' => 'Acest acord nu are aici inversiunea a 3-a, așa că este afișată inversiunea a 2-a.',
            'play_chord' => 'Cântă acordul',
            'play_notes' => 'Câte o notă pe rând',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Căutare game pian',
        'title' => 'Căutare game pian - Game, note și degetare',
        'description' => 'Vezi clapele, notele și numerele degetelor pentru game majore, minore, pentatonice, blues și modale la pian și ascultă-le cântate.',
        'faq' => [
            [
                'question' => 'Ce înseamnă numerele degetelor?',
                'answer' => 'La ambele mâini se numără de la police: 1 este policele, 2 arătătorul, 3 mijlociul, 4 inelarul și 5 degetul mic.',
            ],
            [
                'question' => 'Este aceasta singura degetare corectă?',
                'answer' => 'Nu. Este o degetare predată pe scară largă pentru o octavă ascendentă; cântă-o invers pentru a coborî. Profesorii și manualele diferă la unele game, iar pasajele mai lungi schimbă degetul de pe nota cea mai înaltă.',
            ],
            [
                'question' => 'Care este diferența dintre gamele minore?',
                'answer' => 'Minorul natural folosește notele armurii sale. Minorul armonic ridică treapta a 7-a. Minorul melodic ridică treptele a 6-a și a 7-a; în mod tradițional se cântă așa la urcare și ca minor natural la coborâre. Aici se cântă la fel în ambele sensuri.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Claviatură de pian',
            'notes' => 'Note',
            'degrees' => 'Trepte',
            'finger_numbers' => '1 este degetul mare, iar 5 este degetul mic.',
            'no_fingering' => 'Digitația este afișată pentru gamele major, minor natural și minor armonic.',
            'play_scale' => 'Redă gama',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Antrenor de note la pian',
        'title' => 'Antrenor de note la pian - Exersează citirea partiturilor',
        'description' => 'Învață să citești notele de pian. Vezi o notă pe portativul în cheia sol sau fa, apasă clapa corespunzătoare și urmărește-ți acuratețea și seria.',
        'faq' => [
            [
                'question' => 'Cum se calculează scorul?',
                'answer' => 'Contează doar prima încercare la fiecare notă. Folosirea unui indiciu se numără ca greșeală, iar omiterea unei note nu modifică scorul.',
            ],
            [
                'question' => 'Contează octava?',
                'answer' => 'Da. Fiecare loc de pe portativ corespunde unei singure clape, așa că litera corectă într-o altă octavă este marcată ca greșită. Fiecare do de pe claviatură este etichetat ca să te poți orienta.',
            ],
            [
                'question' => 'Pot răspunde la propriul pian?',
                'answer' => 'Da, cu un pian digital conectat prin MIDI, într-un browser care acceptă această funcție, cum ar fi Chrome, Edge sau Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Claviatură de pian',
            'staff' => 'Portativ cu o notă de citit',
            'prompt' => 'Ce clapă este această notă?',
            'correct_answer' => 'Corect, este :note',
            'wrong_answer' => 'Aceea a fost :note. Încearcă din nou.',
            'score' => 'Prima încercare',
            'accuracy' => 'Acuratețe',
            'streak' => 'Serie',
            'best_streak' => 'Cea mai bună serie',
            'hint' => 'Arată clapa',
            'skip' => 'Omite',
            'reset' => 'Reia de la început',
            'connect_midi' => 'Conectează claviatura MIDI',
            'midi_connected' => 'Conectat: :name',
            'midi_none' => 'Nu a fost găsită nicio claviatură MIDI. Conecteaz-o și se va conecta automat.',
            'midi_denied' => 'Browserul a blocat accesul MIDI. Permite-l din setările site-ului și încearcă din nou.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Metronom online - Click BPM gratuit cu tap tempo',
        'description' => 'Păstrează un ritm constant cu un metronom online de la 30 la 250 BPM, cu primul timp accentuat, subdiviziuni și tap tempo.',
        'faq' => [
            [
                'question' => 'Ce înseamnă BPM?',
                'answer' => 'Bătăi pe minut. La 60 BPM există o bătaie pe secundă, iar la 120 BPM două.',
            ],
            [
                'question' => 'Cum aflu tempoul unei melodii?',
                'answer' => 'Apasă Tap la fiecare bătaie. După câteva apăsări, metronomul afișează tempoul mediu. Așteaptă două secunde pentru a o lua de la capăt.',
            ],
            [
                'question' => 'La ce tempo ar trebui să exersez?',
                'answer' => 'Începe la o viteză la care nu greșești, chiar dacă ți se pare lentă. Crește cu 2 până la 5 BPM după ce poți cânta pasajul curat de mai multe ori la rând.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'Cu 1 BPM mai lent',
            'faster' => 'Cu 1 BPM mai rapid',
            'start' => 'Start',
            'stop' => 'Stop',
            'tap' => 'Tap tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calculator de procente',
        'title' => 'Calculator de procente - Procent dintr-un număr, creștere și reducere',
        'description' => 'Calculează un procent dintr-un număr, ce procent reprezintă un număr din altul, variația procentuală sau prețul după o reducere ori o majorare.',
        'faq' => [
            [
                'question' => 'Cum calculez un procent dintr-un număr?',
                'answer' => 'Înmulțește numărul cu procentul și împarte la 100. 20% din 150 este 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Cum calculez o creștere procentuală?',
                'answer' => 'Scade numărul vechi din cel nou, împarte la numărul vechi și înmulțește cu 100. De la 80 la 100 este (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'De ce o creștere de 20% urmată de o scădere de 20% nu readuce valoarea la cea inițială?',
                'answer' => 'Fiecare procent se calculează din alt număr. 100 plus 20% înseamnă 120, iar 20% din 120 este 24, deci ajungi la 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Procent',
            'number' => 'Număr',
            'part' => 'Parte',
            'whole' => 'Întreg',
            'from_value' => 'Număr vechi',
            'to_value' => 'Număr nou',
        ],
        'labels' => [
            'result' => 'Rezultat',
            'remaining' => 'Rest',
            'increase' => 'Creștere',
            'decrease' => 'Scădere',
            'difference' => 'Diferență',
            'added' => 'Adăugat',
            'saved' => 'Scăzut',
            'percent' => 'Procent',
            'number' => 'Număr',
            'part' => 'Parte',
            'whole' => 'Întreg',
            'from_value' => 'Număr vechi',
            'to_value' => 'Număr nou',
            'formula' => 'Formulă',
            'whole_required' => 'Întregul nu poate fi 0',
            'from_required' => 'Numărul vechi nu poate fi 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calculator de vârstă',
        'title' => 'Calculator de vârstă - Vârsta exactă în ani, luni și zile',
        'description' => 'Află vârsta exactă în ani, luni și zile pornind de la data nașterii, plus numărul total de zile trăite și timpul rămas până la următoarea aniversare.',
        'faq' => [
            [
                'question' => 'Cum se calculează vârsta?',
                'answer' => 'Se numără anii împliniți de la data nașterii, apoi lunile întregi, apoi zilele rămase. Se ține cont de anii bisecți și de lungimea diferită a lunilor.',
            ],
            [
                'question' => 'Pot afla vârsta la o altă dată?',
                'answer' => 'Da. Schimbă a doua dată cu orice zi de după data nașterii, din trecut sau din viitor.',
            ],
            [
                'question' => 'Ce se întâmplă dacă m-am născut pe 29 februarie?',
                'answer' => 'În anii fără 29 februarie, acest calculator consideră că aniversarea ta este pe 28 februarie.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Data nașterii',
            'on_date' => 'Vârsta la această dată',
        ],
        'labels' => [
            'age' => 'Vârsta',
            'next_birthday' => 'Timp până la următoarea zi de naștere',
            'born_on' => 'Născut la',
            'total_months' => 'Total luni',
            'total_weeks' => 'Total săptămâni',
            'total_days' => 'Total zile',
            'total_hours' => 'Total ore',
            'next_age' => 'Vârsta la următoarea zi de naștere',
            'date_required' => 'Introdu ambele date',
            'birth_after' => 'Data nașterii trebuie să fie înainte de cealaltă dată',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Calculator IMC',
        'title' => 'Calculator IMC - Indicele de masă corporală în kg sau lb',
        'description' => 'Calculează indicele de masă corporală (IMC) pe baza înălțimii și a greutății, vezi categoria în care te încadrezi și află intervalul de greutate sănătoasă pentru înălțimea ta.',
        'faq' => [
            [
                'question' => 'Cum se calculează IMC?',
                'answer' => 'IMC este greutatea ta în kilograme împărțită la pătratul înălțimii în metri. La 65 kg și 1,70 m este 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Ce categorii să aleg?',
                'answer' => 'Categoriile OMS sunt folosite la nivel internațional. Cele pentru Asia-Pacific încep supraponderalitatea de la 23 și obezitatea de la 25, deoarece riscurile pentru sănătate apar la un IMC mai mic în multe populații asiatice.',
            ],
            [
                'question' => 'Este IMC precis pentru toată lumea?',
                'answer' => 'Nu. Nu face diferența între mușchi și grăsime, deci poate induce în eroare în cazul sportivilor și al persoanelor în vârstă. Nu este destinat sarcinii, iar copiii au nevoie de grafice în funcție de vârstă și sex. Un medic îți poate evalua corect starea de sănătate.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Înălțime (cm)',
            'weight_kg' => 'Greutate (kg)',
            'height_ft' => 'Înălțime (picioare)',
            'height_in' => 'Înălțime (inci)',
            'weight_lb' => 'Greutate (livre)',
        ],
        'labels' => [
            'bmi' => 'IMC',
            'healthy_weight' => 'Interval de greutate sănătoasă',
            'for_your_height' => 'pentru înălțimea ta',
            'underweight' => 'Subponderal',
            'healthy' => 'Greutate normală',
            'overweight' => 'Supraponderal',
            'obese' => 'Obezitate',
            'size_required' => 'Introdu înălțimea și greutatea',
            'height_unlikely' => 'Verifică înălțimea. Trebuie să fie între 50 și 300 cm',
            'note' => 'Doar pentru adulți. IMC este o măsură de screening, nu un diagnostic.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Decupare imagini',
        'title' => 'Decupează imagini online - Instrument gratuit de decupare foto',
        'description' => 'Decupează o imagine JPG, PNG sau WebP trăgând un cadru, cu rapoarte fixe precum pătrat, 16:9 și 4:5 sau cu o dimensiune exactă în pixeli. Funcționează în browser.',
        'faq' => [
            [
                'question' => 'Cum decupez la o dimensiune exactă?',
                'answer' => 'Introdu lățimea și înălțimea în pixeli, apoi trage caseta peste partea pe care vrei să o păstrezi.',
            ],
            [
                'question' => 'Scade calitatea la decupare?',
                'answer' => 'Partea păstrată nu este redimensionată. Un PNG rămâne fără pierderi, iar un JPG sau WebP este salvat din nou la calitate ridicată.',
            ],
            [
                'question' => 'Imaginea mea este încărcată pe un server?',
                'answer' => 'Nu. Imaginea este decupată în browser și nu îți părăsește niciodată dispozitivul.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Zona de decupare: trage-o sau folosește tastele săgeți pentru a o muta',
            'unsupported' => 'Browserul tău nu poate deschide această imagine. Încearcă un fișier PNG, JPG, GIF sau WebP',
            'original_size' => 'era :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generator de parole',
        'title' => 'Generator de parole puternice - aleatorii și sigure',
        'description' => 'Generează parole aleatorii puternice. Alege lungimea și dacă vrei litere mari, litere mici, cifre și simboluri. Create în browserul tău.',
        'faq' => [
            [
                'question' => 'Cât de lungă ar trebui să fie o parolă?',
                'answer' => 'Folosește cel puțin 12 caractere, iar pentru conturile importante 16 sau mai multe. Lungimea adaugă mai multă siguranță decât simbolurile în plus.',
            ],
            [
                'question' => 'Sunt sigure aceste parole?',
                'answer' => 'Da. Provin din generatorul aleatoriu criptografic al browserului tău și nu sunt trimise sau stocate nicăieri. Salvează parola pe care o folosești într-un manager de parole.',
            ],
            [
                'question' => 'Ce sunt caracterele asemănătoare?',
                'answer' => 'Caractere ușor de confundat: I, l și 1, respectiv O, o și 0. Exclude-le dacă cineva trebuie să citească sau să scrie parola de mână.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Activează cel puțin un tip de caractere',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generator Lorem Ipsum',
        'title' => 'Generator Lorem Ipsum - text de umplutură',
        'description' => 'Generează text de umplutură lorem ipsum pe paragrafe, propoziții sau cuvinte, ca text simplu sau cu etichete HTML de paragraf.',
        'faq' => [
            [
                'question' => 'Ce este lorem ipsum?',
                'answer' => 'Un text latin amestecat, folosit pentru a umple o pagină până când este gata textul real. Se bazează pe o lucrare a lui Cicero din anul 45 î.Hr.',
            ],
            [
                'question' => 'De ce să nu folosesc text real?',
                'answer' => 'Un text lizibil atrage atenția asupra sensului său. Textul de umplutură îi lasă pe oameni să judece aspectul, fonturile și spațierea.',
            ],
            [
                'question' => 'Îl pot obține ca HTML?',
                'answer' => 'Da. Activează opțiunea pentru etichete HTML ca să încadrezi fiecare paragraf în etichete <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Verificator de diferențe între texte',
        'title' => 'Diferențe între texte - compară două texte online',
        'description' => 'Compară două texte și vezi ce a fost adăugat, eliminat sau modificat, rând cu rând și cuvânt cu cuvânt. Textul tău rămâne în browser.',
        'faq' => [
            [
                'question' => 'Ce înseamnă culorile?',
                'answer' => 'Rândurile roșii apar doar în textul original, iar cele verzi doar în textul modificat. Cuvintele care diferă în interiorul unui rând sunt evidențiate mai puternic.',
            ],
            [
                'question' => 'Pot ignora spațiile sau literele mari?',
                'answer' => 'Da. Activează Ignoră spațiile sau Ignoră majusculele, iar rândurile care diferă doar astfel sunt considerate identice.',
            ],
            [
                'question' => 'Ce obțin cu Copiază?',
                'answer' => 'Un diff unificat, formatul folosit de Git și de instrumentele de patch, cu − pentru rândurile eliminate și + pentru cele adăugate.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Lipește aici prima versiune',
            'placeholder_changed' => 'Lipește aici a doua versiune',
            'empty' => 'Lipește două versiuni ale unui text pentru a vedea diferențele.',
            'identical' => 'Textele sunt identice',
            'added' => 'Linii adăugate: :count',
            'removed' => 'Linii eliminate: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Tester regex',
        'title' => 'Tester regex - Testează expresii regulate online',
        'description' => 'Testează o expresie regulată pe textul tău. Vezi fiecare potrivire evidențiată, cu poziția și grupurile ei, și previzualizează o înlocuire.',
        'faq' => [
            [
                'question' => 'Ce sintaxă regex folosește?',
                'answer' => 'JavaScript, așa cum rulează în browserul tău. Majoritatea tiparelor funcționează la fel în PHP, Python și Java, dar unele funcții diferă, cum ar fi lookbehind și grupurile denumite.',
            ],
            [
                'question' => 'Cum folosesc grupurile în înlocuire?',
                'answer' => 'Scrie $1 pentru primul grup, $2 pentru al doilea, $<name> pentru un grup denumit și $& pentru întreaga potrivire.',
            ],
            [
                'question' => 'De ce spune că tiparul meu durează prea mult?',
                'answer' => 'Repetițiile imbricate, precum (a+)+, pot face motorul să încerce un număr uriaș de combinații. Testul se oprește după 2 secunde, ca pagina să nu se blocheze.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'ex. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Lipește textul în care vrei să cauți',
            'placeholder_replacement' => 'ex. $1',
            'hint_pattern' => 'Fără bare oblice în jur. Setează flagurile de mai sus.',
            'hint_replacement' => 'Opțional. Completează-l pentru a vedea textul după înlocuire.',
            'empty' => 'Introdu un tipar pentru a vedea potrivirile.',
            'match_count' => 'Potriviri: :count',
            'replaced' => 'După înlocuire',
            'too_slow' => 'Acest tipar durează prea mult. Simplifică-l, de exemplu eliminând repetițiile imbricate.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minificator HTML, CSS și JavaScript',
        'title' => 'Minificator HTML, CSS și JS - Micșorează codul online',
        'description' => 'Elimină comentariile și spațiile în plus din HTML, CSS sau JavaScript pentru ca paginile să se încarce mai repede. Codul este procesat în browser.',
        'faq' => [
            [
                'question' => 'Minificarea schimbă modul în care funcționează codul meu?',
                'answer' => 'Nu. Acest instrument elimină doar comentariile și spațiile pe care browserele le ignoră. Nu redenumește variabile și nu rescrie codul.',
            ],
            [
                'question' => 'Pot transforma codul minificat înapoi în cod lizibil?',
                'answer' => 'Da, folosește Code Beautifier pentru a adăuga din nou întreruperi de rând și indentare. Comentariile se pierd definitiv, deci păstrează fișierul original.',
            ],
            [
                'question' => 'De ce rezultatul JavaScript este mai mare decât la alte minificatoare?',
                'answer' => 'Instrumente de build precum Terser scurtează și numele variabilelor și rescriu expresiile. Se economisește mai mult, dar poate strica codul care depinde de nume.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Acest cod JavaScript are o eroare de sintaxă',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formatator YAML',
        'title' => 'Formatator și validator YAML - Corectează indentarea online',
        'description' => 'Formatează YAML cu indentare consecventă, verifică-l pentru erori și sortează-i cheile. Comentariile, ghilimelele și numerele rămân așa cum le-ai scris.',
        'faq' => [
            [
                'question' => 'Comentariile mele sunt păstrate?',
                'answer' => 'Da. Comentariile rămân lângă cheia sau valoarea căreia îi aparțin. Rândurile goale sunt eliminate.',
            ],
            [
                'question' => 'Formatarea îmi schimbă valorile?',
                'answer' => 'Nu. Valori precum 1.10, yes și 0o14 sunt scrise înapoi exact cum au fost introduse, iar textul între ghilimele rămâne între ghilimele.',
            ],
            [
                'question' => 'De ce nu acceptă YAML tabulatori?',
                'answer' => 'Standardul YAML permite doar spații pentru indentare. Înlocuiește fiecare tabulator cu spații, apoi formatează din nou.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML invalid',
            'comments_removed' => 'Comentariile nu au putut fi păstrate în acest fișier',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Explicator expresii cron',
        'title' => 'Explicator expresii cron - Semnificație și următoarele rulări',
        'description' => 'Lipește un program cron ca să vezi ce înseamnă fiecare câmp și când va rula următoarele dăți în fusul tău orar.',
        'faq' => [
            [
                'question' => 'Ce înseamnă cele cinci câmpuri?',
                'answer' => 'De la stânga la dreapta: minut, oră, ziua lunii, luna și ziua săptămânii. Un asterisc înseamnă fiecare valoare.',
            ],
            [
                'question' => 'Ce înseamnă */15?',
                'answer' => 'La fiecare 15 unități, începând de la cea mai mică valoare. În câmpul minut înseamnă la minutele 0, 15, 30 și 45 ale orei.',
            ],
            [
                'question' => 'De ce rulează jobul meu în zile la care nu mă așteptam?',
                'answer' => 'Dacă setezi atât ziua lunii, cât și ziua săptămânii, cron rulează când se potrivește oricare dintre ele, nu doar când se potrivesc amândouă.',
            ],
        ],
        'labels' => [
            'minute' => 'Minut',
            'hour' => 'Oră',
            'day' => 'Ziua lunii',
            'month' => 'Lună',
            'weekday' => 'Ziua săptămânii',
            'every_minute' => 'în fiecare minut',
            'every_hour' => 'în fiecare oră',
            'every_day' => 'în fiecare zi',
            'every_month' => 'în fiecare lună',
            'every_weekday' => 'în fiecare zi a săptămânii',
            'either_day' => 'Se execută când se potrivește fie ziua din lună, fie ziua din săptămână.',
            'next_runs' => 'Următoarele execuții',
            'never' => 'Acest program nu rulează niciodată, deoarece data nu există.',
            'five_fields' => 'Un program cron necesită 5 câmpuri: ":line"',
            'seconds_field' => 'Pare un program cu câmp pentru secunde. Elimină primul câmp și folosește 5 câmpuri: ":line"',
            'invalid_field' => ':field: „:value” nu este valid',
        ],
    ],

    'html-entities' => [
        'name' => 'Codificator și decodificator de entități HTML',
        'title' => 'Codificator și decodificator de entități HTML - Escape HTML online',
        'description' => 'Transformă caractere precum <, > și & în entități HTML pentru a fi afișate ca text, sau transformă entitățile înapoi în caractere normale.',
        'faq' => [
            [
                'question' => 'Când trebuie să codific HTML?',
                'answer' => 'Când vrei ca o pagină să afișeze cod sau caractere speciale ca text. Fără codificare, browserul citește <b> ca pe o etichetă în loc să îl afișeze.',
            ],
            [
                'question' => 'Care caractere sunt codificate întotdeauna?',
                'answer' => 'Cele cinci care au un înțeles în HTML: &, <, >, " și \'. Activează opțiunea pentru a codifica și diacriticele, simbolurile și emoji-urile.',
            ],
            [
                'question' => 'Codificarea face sigure datele introduse de utilizatori?',
                'answer' => 'Este sigură pentru textul dintre etichete și pentru atributele între ghilimele. Nu este suficientă în scripturi, stiluri sau linkuri, așa că folosește acolo mecanismul de escape al framework-ului tău.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Elimină liniile duplicate',
        'title' => 'Elimină liniile duplicate online - Curăță o listă',
        'description' => 'Șterge liniile repetate dintr-o listă și păstrează prima apariție a fiecăreia, în ordinea inițială. Util pentru e-mailuri, cuvinte cheie și jurnale.',
        'faq' => [
            [
                'question' => 'Care exemplar al unei linii este păstrat?',
                'answer' => 'Primul. Celelalte linii rămân în aceeași ordine.',
            ],
            [
                'question' => 'De ce sunt păstrate ambele linii care arată la fel?',
                'answer' => 'Pot diferi prin majuscule sau spații. Activează Ignoră majusculele și Taie spațiile din linii pentru a le trata ca identice.',
            ],
            [
                'question' => 'Există o limită de dimensiune?',
                'answer' => 'Nu există o limită fixă. Listele cu sute de mii de linii funcționează pe majoritatea calculatoarelor, deoarece totul rulează în browser.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sortează liniile',
        'title' => 'Sortează liniile alfabetic online - A-Z, lungime, aleatoriu',
        'description' => 'Pune o listă în ordine alfabetică, inverseaz-o, sorteaz-o după lungimea liniei sau amestec-o aleatoriu.',
        'faq' => [
            [
                'question' => 'Cum sunt sortate numerele?',
                'answer' => 'Cu opțiunea Sortează numerele după valoare activată, „item 2” apare înaintea lui „item 10”. Dezactivează-o pentru a compara cifră cu cifră.',
            ],
            [
                'question' => 'Cum sunt sortate literele cu diacritice?',
                'answer' => 'După alfabetul limbii în care vezi acest site, astfel încât litere precum é sau ñ ajung unde se așteaptă un cititor nativ.',
            ],
            [
                'question' => 'Pot amesteca o listă de mai multe ori?',
                'answer' => 'Da. Alege altă ordine și apoi apasă din nou Amestecă, sau modifică textul, pentru a obține o nouă ordine aleatorie.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generator de text fantezist',
        'title' => 'Generator de text fantezist - Fonturi de copiat și lipit',
        'description' => 'Transformă textul simplu în stiluri aldin, cursiv, script, gotic și altele, pe care le poți copia în biografii, postări și conversații de pe rețelele sociale.',
        'faq' => [
            [
                'question' => 'Sunt fonturi reale?',
                'answer' => 'Nu. Sunt caractere Unicode speciale care arată ca litere stilizate, așa că își păstrează aspectul oriunde le lipești.',
            ],
            [
                'question' => 'De ce văd pătrățele goale?',
                'answer' => 'Dispozitivul sau aplicația nu are un font cu acele caractere. Încearcă alt stil, deoarece aldin și cursiv funcționează în cele mai multe locuri.',
            ],
            [
                'question' => 'Există dezavantaje?',
                'answer' => 'Cititoarele de ecran pot sări peste aceste litere sau le pot citi una câte una, iar căutarea nu le găsește întotdeauna. Folosește-le pentru decor, nu pentru informații importante.',
            ],
        ],
        'labels' => [
            'bold' => 'Aldin',
            'italic' => 'Cursiv',
            'bold_italic' => 'Aldin cursiv',
            'sans_bold' => 'Aldin modern',
            'sans_italic' => 'Cursiv modern',
            'script' => 'Scris de mână',
            'bold_script' => 'Scris de mână aldin',
            'gothic' => 'Gotic',
            'double_struck' => 'Linie dublă',
            'monospace' => 'Mașină de scris',
            'circled' => 'Cercuri',
            'squared' => 'Pătrate',
            'wide' => 'Lat',
            'strikethrough' => 'Text tăiat',
            'underline' => 'Subliniat',
            'upside_down' => 'Cu susul în jos',
            'copy' => 'Copiază',
            'copied' => 'Copiat!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generator de favicon',
        'title' => 'Generator de favicon - Creează favicon.ico și pictograme de aplicație dintr-o imagine',
        'description' => 'Transformă un logo sau o fotografie într-un favicon.ico și în toate dimensiunile de pictograme de care are nevoie un site, împreună cu codul HTML pentru a le adăuga.',
        'faq' => [
            [
                'question' => 'Ce conține arhiva descărcată?',
                'answer' => 'O arhivă ZIP cu favicon.ico (16, 32 și 48 de pixeli), pictograme PNG de la 16 la 512 de pixeli, o pictogramă Apple touch, un web manifest și codul HTML.',
            ],
            [
                'question' => 'De la ce imagine ar trebui să pornesc?',
                'answer' => 'De la o imagine pătrată de cel puțin 512 × 512 pixeli, cu o formă simplă. Detaliile mici și textul lung dispar la 16 pixeli.',
            ],
            [
                'question' => 'De ce se afișează în continuare vechiul meu favicon?',
                'answer' => 'Browserele păstrează faviconurile mult timp. Deschide pagina într-o fereastră privată sau golește memoria cache pentru a-l vedea pe cel nou.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Acest fișier nu a putut fi citit ca imagine',
            'small_image' => 'Această imagine are doar :size pixeli. Pictogramele mai mari pot arăta neclar, așa că folosește cel puțin 512 × 512 dacă poți.',
            'html_heading' => 'Adaugă acest cod în <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Roata norocului',
        'title' => 'Roata norocului - Învârte roata și alege un nume la întâmplare',
        'description' => 'Adaugă nume sau opțiuni, învârte roata și las-o să aleagă una la întâmplare. Pentru tombole, clasă, jocuri și decizii.',
        'faq' => [
            [
                'question' => 'Este roata corectă?',
                'answer' => 'Da. Fiecare intrare are aceleași șanse la fiecare rotire. Câștigătorul este ales de generatorul aleatoriu securizat al browserului tău înainte ca roata să înceapă să se învârtă.',
            ],
            [
                'question' => 'Pot da unei intrări șanse mai mari?',
                'answer' => 'Da. Adaug-o pe mai multe rânduri, iar fiecare rând primește propria felie.',
            ],
            [
                'question' => 'Cum aleg mai mulți câștigători diferiți?',
                'answer' => 'Activează opțiunea Elimină câștigătorul după fiecare rotire, astfel încât nimeni să nu poată câștiga de două ori.',
            ],
        ],
        'labels' => [
            'entry' => 'Opțiunea :number',
            'entries' => 'Intrări (câte una pe linie)',
            'spin' => 'Rotește',
            'winner' => 'Câștigătorul este',
            'history' => 'Rezultate anterioare',
            'need_two' => 'Adaugă cel puțin două intrări pentru a roti.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Convertor de fus orar',
        'title' => 'Convertor de fus orar - Compară ora în diferite locuri din lume',
        'description' => 'Convertește o dată și o oră într-un alt fus orar și vezi cât este ceasul în marile orașe. Include ora de vară.',
        'faq' => [
            [
                'question' => 'Se ține cont de ora de vară?',
                'answer' => 'Da. Convertorul folosește regulile care se aplică în fiecare oraș la data aleasă de tine, nu cele de azi.',
            ],
            [
                'question' => 'Ce este UTC?',
                'answer' => 'Timpul universal coordonat, standardul față de care sunt măsurate toate fusurile orare. UTC+7 înseamnă cu 7 ore înaintea lui.',
            ],
            [
                'question' => 'Orașul meu nu este în listă. Ce aleg?',
                'answer' => 'Alege un oraș din același fus orar. Pentru majoritatea țărilor, capitala sau cel mai mare oraș este o alegere potrivită.',
            ],
        ],
        'fields' => [
            'date' => 'Data',
            'time' => 'Ora',
        ],
        'labels' => [
            'difference' => 'Diferența de timp',
            'ahead' => 'În :city este cu :hours mai devreme',
            'behind' => 'În :city este cu :hours mai devreme',
            'same_time' => 'Aceeași oră',
            'skipped' => 'În acest moment ceasurile se mută înainte, deci această oră nu există în primul fus orar. A fost folosită următoarea oră validă.',
            'date_required' => 'Introdu o dată și o oră',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Calculator TVA',
        'title' => 'Calculator TVA - Adaugă sau scoate TVA și GST',
        'description' => 'Adaugă TVA la un preț sau află prețul fără TVA și taxa dintr-un preț care o include deja. Funcționează cu orice cotă, inclusiv GST și taxa pe vânzări.',
        'faq' => [
            [
                'question' => 'Cum scot TVA dintr-un preț?',
                'answer' => 'Împarte prețul la 1 plus cota. Cu TVA de 20%, 120 ÷ 1,20 = 100, deci TVA-ul este 20.',
            ],
            [
                'question' => 'De ce nu pot scădea pur și simplu 20% din total?',
                'answer' => 'Pentru că TVA-ul reprezintă 20% din prețul fără TVA, nu din total. 20% din 120 este 24, dar TVA-ul inclus este de doar 20.',
            ],
            [
                'question' => 'Ce cotă ar trebui să folosesc?',
                'answer' => 'Cotele depind de țară și de produs. Verifică cota actuală la autoritatea fiscală.',
            ],
        ],
        'fields' => [
            'price' => 'Preț',
            'vat_rate' => 'Cota TVA',
        ],
        'labels' => [
            'net' => 'Preț fără TVA',
            'vat' => 'TVA',
            'gross' => 'Preț cu TVA',
            'price_required' => 'Introdu un preț',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Calculator salariu Vietnam',
        'title' => 'Calculator salariu brut-net Vietnam 2027',
        'description' => 'Convertește un salariu vietnamez din brut în net sau din net în brut, cu cotele de asigurări din 2027, deducerile familiale și impozitul pe venit.',
        'faq' => [
            [
                'question' => 'Cum se calculează salariul net în Vietnam?',
                'answer' => 'Salariul net este salariul brut minus asigurările obligatorii (10,5%) și impozitul pe venit. Impozitul se aplică la suma rămasă după asigurări și deducerile familiale.',
            ],
            [
                'question' => 'Care sunt deducerile familiale?',
                'answer' => '15,5 milioane VND pe lună pentru dumneavoastră și 6,2 milioane VND pentru fiecare persoană în întreținere înregistrată.',
            ],
            [
                'question' => 'Ce este salariul de asigurare?',
                'answer' => 'Salariul pe care compania îl declară pentru asigurările sociale. Dacă este mai mic decât salariul brut, introdu-l. Lasă 0 pentru a folosi salariul întreg.',
            ],
        ],
        'fields' => [
            'salary' => 'Salariu lunar (VND)',
            'dependents' => 'Număr de persoane în întreținere',
            'insurance_salary' => 'Salariu de asigurare (VND, 0 = salariu întreg)',
        ],
        'labels' => [
            'gross' => 'Salariu brut',
            'net' => 'Salariu net',
            'insurance' => 'Asigurări',
            'social' => 'Asigurări sociale',
            'health' => 'Asigurare de sănătate',
            'unemployment' => 'Asigurare de șomaj',
            'income' => 'Venit înainte de impozitare',
            'personal_deduction' => 'Deducere personală',
            'dependents_deduction' => 'Deducere pentru persoane în întreținere',
            'taxable' => 'Venit impozabil',
            'tax' => 'Impozit pe venit',
            'note' => 'Estimare pentru rezidenți fiscali cu contract de muncă de 3 luni sau mai mult, conform regulilor aplicabile de la 1 ianuarie 2027. Indemnizațiile scutite de impozit nu sunt incluse.',
            'salary_required' => 'Introdu un salariu',
            'salary_too_high' => 'Acest salariu este prea mare pentru a fi calculat',
            'insurance_too_high' => 'Salariul de asigurare este prea mare pentru acest salariu',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Calculator de bacșiș',
        'title' => 'Calculator de bacșiș - Împarte nota de plată cu bacșiș',
        'description' => 'Calculează bacșișul pentru o notă de plată și cât plătește fiecare persoană când o împărțiți.',
        'faq' => [
            [
                'question' => 'Cât bacșiș ar trebui să las?',
                'answer' => 'Depinde de țară. În Statele Unite, 15%–20% este uzual în restaurante, în timp ce în multe alte țări serviciul este inclus sau este suficientă o sumă mică.',
            ],
            [
                'question' => 'Să dau bacșiș la suma dinainte sau de după taxe?',
                'answer' => 'Oricare variantă este în regulă. Suma dinainte de taxe este alegerea tradițională și dă un bacșiș puțin mai mic.',
            ],
            [
                'question' => 'Ce face rotunjirea în sus?',
                'answer' => 'Fiecare parte se rotunjește la următoarea sumă întreagă, iar diferența se adaugă la bacșiș.',
            ],
        ],
        'fields' => [
            'bill' => 'Nota de plată',
            'tip_percent' => 'Bacșiș',
            'people' => 'Număr de persoane',
        ],
        'labels' => [
            'per_person' => 'Fiecare persoană plătește',
            'tip' => 'Bacșiș',
            'bill' => 'Notă de plată',
            'total' => 'Total cu bacșiș',
            'people' => 'Persoane',
            'tip_per_person' => 'Bacșiș per persoană',
            'bill_required' => 'Introdu suma notei de plată',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Calculator medie (GPA)',
        'title' => 'Calculator GPA - Media ponderată în funcție de credite',
        'description' => 'Calculează media din note cu litere pe scala 4.0 sau media ponderată a notelor numerice pe orice scală.',
        'faq' => [
            [
                'question' => 'Cum se calculează GPA?',
                'answer' => 'Înmulțește punctele fiecărei note cu creditele cursului, adună rezultatele și împarte la totalul de credite.',
            ],
            [
                'question' => 'Câte puncte valorează fiecare literă?',
                'answer' => 'A are 4, B are 3, C are 2, D are 1 și F are 0. Plusul adaugă 0,3, iar minusul scade 0,3, dar și A+ se numără tot ca 4.',
            ],
            [
                'question' => 'Îl pot folosi pentru note din 10, 20 sau 100?',
                'answer' => 'Da. Alege note numerice și introdu toate notele pe aceeași scală. Rezultatul va fi tot pe acea scală.',
            ],
        ],
        'labels' => [
            'course' => 'Curs',
            'credits' => 'Credite',
            'grade' => 'Notă',
            'add' => 'Adaugă curs',
            'remove' => 'Șterge cursul',
            'gpa' => 'GPA',
            'average' => 'Medie',
            'total_credits' => 'Total credite',
            'empty' => 'Alege o notă pentru cel puțin un curs.',
        ],
    ],

    'online-timer' => [
        'name' => 'Cronometru online',
        'title' => 'Temporizator online, cronometru și Pomodoro - gratuit, cu sunet',
        'description' => 'Un temporizator cu numărătoare inversă și sunet, un cronometru cu ture și un temporizator Pomodoro pentru concentrare, toate pe o singură pagină.',
        'faq' => [
            [
                'question' => 'Temporizatorul continuă să meargă într-o altă filă?',
                'answer' => 'Da. Continuă să numere și sună chiar dacă folosești alte file, iar timpul rămas apare în titlul filei. Nu închide fila și nu lăsa computerul să intre în repaus.',
            ],
            [
                'question' => 'De ce nu aud niciun sunet?',
                'answer' => 'Verifică dacă Sunetul este activat, fila nu este dezactivată (mute) și volumul este ridicat. Pe telefon, dezactivează și modul silențios.',
            ],
            [
                'question' => 'Ce este tehnica Pomodoro?',
                'answer' => 'Lucrezi 25 de minute, apoi te odihnești 5. După patru sesiuni faci o pauză mai lungă, de 15 minute.',
            ],
        ],
        'labels' => [
            'hours' => 'Ore',
            'minutes' => 'Minute',
            'seconds' => 'Secunde',
            'minutes_short' => 'min',
            'start' => 'Start',
            'pause' => 'Pauză',
            'lap' => 'Tură',
            'skip' => 'Sari peste',
            'finished' => 'Timpul a expirat!',
            'focus' => 'Concentrare',
            'short_break' => 'Pauză scurtă',
            'long_break' => 'Pauză lungă',
            'sessions' => 'Sesiuni finalizate',
            'lap_time' => 'Timp tur',
            'total_time' => 'Timp total',
        ],
    ],
];

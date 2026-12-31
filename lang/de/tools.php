<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'JSON Formatter & Validator online',
        'description' => 'JSON formatieren, validieren, minifizieren und sortieren. Fehler werden mit genauer Zeile und Spalte angezeigt.',
        'faq' => [
            [
                'question' => 'Wird mein JSON an einen Server gesendet?',
                'answer' => 'Nein. Formatierung und Validierung laufen vollständig in deinem Browser.',
            ],
            [
                'question' => 'Kann ich JSON auch minifizieren?',
                'answer' => 'Ja. Stelle den Modus auf „Minifizieren“, um alle Leerzeichen zu entfernen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges JSON',
            'location' => 'Zeile :line, Spalte :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'JSON Viewer online – JSON als Baum anzeigen',
        'description' => 'JSON als aufklappbaren Baum anzeigen. Schlüssel und Werte durchsuchen und den Pfad jedes Knotens kopieren.',
        'faq' => [
            [
                'question' => 'Wird mein JSON an einen Server gesendet?',
                'answer' => 'Nein. Das JSON wird vollständig in deinem Browser geparst und als Baum dargestellt.',
            ],
            [
                'question' => 'Wie bekomme ich den Pfad zu einem Wert?',
                'answer' => 'Klicke auf eine beliebige Zeile im Baum. Ihr Pfad, z. B. $.users[0].name, erscheint unter dem Baum mit einer Schaltfläche zum Kopieren.',
            ],
            [
                'question' => 'Kann es große Dateien öffnen?',
                'answer' => 'Ja. Zunächst werden nur die ersten Ebenen dargestellt, tiefere Ebenen erst beim Aufklappen – so bleiben auch große Dokumente schnell.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges JSON',
            'location' => 'Zeile :line, Spalte :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML Formatter',
        'title' => 'XML Formatter & Beautifier online',
        'description' => 'XML mit wählbarer Einrückung schön formatieren und validieren.',
        'faq' => [
            [
                'question' => 'Wird mein XML validiert?',
                'answer' => 'Ja. Der XML-Parser deines Browsers prüft das Dokument und meldet den ersten Fehler.',
            ],
            [
                'question' => 'Bleiben Kommentare und CDATA erhalten?',
                'answer' => 'Ja. Kommentare, CDATA-Abschnitte und Verarbeitungsanweisungen bleiben unverändert erhalten.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL Formatter',
        'title' => 'SQL Formatter & Beautifier online',
        'description' => 'SQL-Abfragen für MySQL, PostgreSQL, SQLite, SQL Server und Oracle formatieren.',
        'faq' => [
            [
                'question' => 'Welche SQL-Dialekte werden unterstützt?',
                'answer' => 'Standard-SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) und Oracle PL/SQL.',
            ],
            [
                'question' => 'Wird meine Abfrage ausgeführt?',
                'answer' => 'Nein. Die Abfrage wird nur in deinem Browser neu formatiert und nie ausgeführt.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL konnte nicht formatiert werden',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS Beautifier',
        'title' => 'HTML, CSS & JavaScript Beautifier online',
        'description' => 'Minifizierten oder unübersichtlichen HTML-, CSS- und JavaScript-Code verschönern.',
        'faq' => [
            [
                'question' => 'Kann es minifizierten Code wieder lesbar machen?',
                'answer' => 'Ja. Füge minifizierten Code ein, und er wird mit Einrückungen in lesbare Zeilen umgebrochen.',
            ],
            [
                'question' => 'Verändert das Tool, wie mein Code funktioniert?',
                'answer' => 'Nein. Nur Leerzeichen und Zeilenumbrüche ändern sich.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON-, YAML-, XML- & CSV-Konverter',
        'title' => 'JSON online in YAML, XML, CSV oder TOML umwandeln',
        'description' => 'Wandle Daten zwischen JSON, YAML, XML, CSV und TOML in jede Richtung um.',
        'faq' => [
            [
                'question' => 'Wie werden verschachtelte Objekte in CSV geschrieben?',
                'answer' => 'Jede Zeile muss ein Objekt sein. Verschachtelte Werte werden als JSON-Text in ihre Zelle geschrieben.',
            ],
            [
                'question' => 'Wie wird XML auf JSON abgebildet?',
                'answer' => 'Attribute werden zu Schlüsseln mit vorangestelltem @, wiederholte Elemente werden zu Arrays und gemischter Text landet in #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Ungültige Eingabe',
            'xml_unsupported' => 'Für XML-Eingaben ist ein Browser mit DOMParser erforderlich.',
            'csv_needs_rows' => 'Für die CSV-Ausgabe wird eine Liste von Objekten benötigt, zum Beispiel [{"id": 1}].',
            'row' => 'Zeile :row',
            'toml_needs_table' => 'Für die TOML-Ausgabe wird auf oberster Ebene ein JSON-Objekt benötigt, zum Beispiel {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown in HTML',
        'title' => 'Markdown-zu-HTML-Konverter mit Live-Vorschau',
        'description' => 'Wandle GitHub-flavored Markdown in HTML um und sieh dir das Ergebnis in der Vorschau an.',
        'faq' => [
            [
                'question' => 'Welche Markdown-Variante wird verwendet?',
                'answer' => 'GitHub-flavored Markdown, inklusive Tabellen, Aufgabenlisten und eingezäunten Codeblöcken.',
            ],
            [
                'question' => 'Ist die Vorschau sicher?',
                'answer' => 'Ja. Die Vorschau wird in einer Sandbox angezeigt, in der keine Skripte ausgeführt werden können.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML in Markdown',
        'title' => 'HTML-zu-Markdown-Konverter online',
        'description' => 'Wandle HTML direkt im Browser in sauberes CommonMark oder GitHub-flavored Markdown um.',
        'faq' => [
            [
                'question' => 'Was ist der Unterschied zwischen CommonMark und GFM?',
                'answer' => 'CommonMark ist der strikte Markdown-Standard. GitHub Flavored Markdown baut darauf auf und ergänzt Tabellen, Durchstreichungen und Aufgabenlisten. Im CommonMark-Modus bleiben Tabellen und Durchstreichungen als HTML erhalten, was CommonMark erlaubt.',
            ],
            [
                'question' => 'Werden Skripte und Styles umgewandelt?',
                'answer' => 'Nein. Script-, Style- und Formularelemente werden entfernt, weil es in Markdown dafür keine Entsprechung gibt.',
            ],
            [
                'question' => 'Kann ich Markdown wieder in HTML umwandeln?',
                'answer' => 'Ja. Nutze dafür den Markdown-zu-HTML-Konverter, der auch eine Live-Vorschau anzeigt.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix-Timestamp-Konverter',
        'title' => 'Unix-Timestamp in Datum umrechnen',
        'description' => 'Rechne Unix-Timestamps in Datumsangaben um und umgekehrt – in UTC und in deiner Zeitzone.',
        'faq' => [
            [
                'question' => 'Sekunden oder Millisekunden?',
                'answer' => 'Beides. Zahlen mit 12 oder mehr Stellen werden als Millisekunden interpretiert.',
            ],
            [
                'question' => 'Welche Datumsformate kann ich eingeben?',
                'answer' => 'ISO 8601 wie 2026-01-31T09:00:00Z sowie die meisten gängigen Datumsformate.',
            ],
        ],
        'labels' => [
            'invalid' => 'Gib einen Unix-Timestamp oder ein Datum ein.',
            'unix_seconds' => 'Unix-Sekunden',
            'unix_milliseconds' => 'Unix-Millisekunden',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokal (:zone)',
            'relative' => 'Relativ',
        ],
    ],

    'color-converter' => [
        'name' => 'Farbkonverter',
        'title' => 'Farbkonverter: HEX, RGB, HSL & OKLCH',
        'description' => 'Farben zwischen HEX, RGB, HSL und OKLCH umrechnen, inklusive Transparenz.',
        'faq' => [
            [
                'question' => 'Welche Eingabeformate werden unterstützt?',
                'answer' => 'HEX (#rgb, #rrggbb, mit Alpha), rgb(), hsl() und oklch() in moderner oder kommagetrennter Syntax.',
            ],
            [
                'question' => 'Was ist OKLCH?',
                'answer' => 'Ein Farbraum, in dem gleich große Änderungen für das Auge gleich stark wirken. Alle modernen Browser unterstützen ihn.',
            ],
        ],
        'labels' => [
            'invalid' => 'Unbekannte Farbe. Verwende HEX, rgb(), hsl() oder oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Groß-/Kleinschreibung umwandeln',
        'title' => 'Schreibweise umwandeln: camelCase, snake_case, kebab-case',
        'description' => 'Text in camelCase, PascalCase, snake_case, kebab-case, Title Case und mehr umwandeln.',
        'faq' => [
            [
                'question' => 'Kann ich viele Zeilen auf einmal umwandeln?',
                'answer' => 'Ja. Jede Zeile wird einzeln umgewandelt.',
            ],
            [
                'question' => 'Werden Akronyme berücksichtigt?',
                'answer' => 'Ja. „getUserByID“ und „HTTPResponse“ werden korrekt in Wörter zerlegt.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 kodieren & dekodieren',
        'title' => 'Base64 Encoder & Decoder online',
        'description' => 'Text in Base64 kodieren oder Base64 in Text dekodieren, mit voller UTF-8-Unterstützung.',
        'faq' => [
            [
                'question' => 'Was ist URL-sicheres Base64?',
                'answer' => 'Es verwendet - und _ statt + und / und lässt das =-Padding weg, sodass es in URLs passt.',
            ],
            [
                'question' => 'Werden Emojis und Akzente unterstützt?',
                'answer' => 'Ja. Text wird zuerst als UTF-8 kodiert.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges Base64 oder das Ergebnis ist kein UTF-8-Text.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL kodieren & dekodieren',
        'title' => 'URL Encoder & Decoder online',
        'description' => 'URLs und Query-String-Werte per Prozentkodierung kodieren oder dekodieren.',
        'faq' => [
            [
                'question' => 'URL-Komponente oder vollständige URL?',
                'answer' => 'URL-Komponente kodiert auch Zeichen wie / ? & =. Vollständige URL behält sie bei, damit die URL weiterhin funktioniert.',
            ],
            [
                'question' => 'Wird + als Leerzeichen dekodiert?',
                'answer' => 'Ja, beim Dekodieren einer URL-Komponente, wie bei HTML-Formulardaten.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültige Prozentkodierung in Zeile :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT-Decoder',
        'title' => 'JWT-Decoder: Claims von JSON Web Tokens lesen',
        'description' => 'Ein JSON Web Token dekodieren, um Header, Payload und Ablaufzeit zu lesen.',
        'faq' => [
            [
                'question' => 'Ist es sicher, hier ein Token einzufügen?',
                'answer' => 'Das Token wird ausschließlich in deinem Browser dekodiert. Trotzdem solltest du keine aktiven Produktions-Tokens weitergeben.',
            ],
            [
                'question' => 'Wird die Signatur überprüft?',
                'answer' => 'Nein. Für die Überprüfung ist der geheime oder öffentliche Schlüssel nötig, und der sollte deinen Server nie verlassen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ein JWT besteht aus drei durch Punkte getrennten Teilen.',
            'invalid_part' => 'Der Teil :part konnte nicht dekodiert werden.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Zeit-Claims',
            'issued_at' => 'Ausgestellt am',
            'not_before' => 'Nicht gültig vor',
            'expires_at' => 'Läuft ab am',
            'expired' => 'abgelaufen',
            'not_expired' => 'noch gültig',
            'signature_note' => 'Signatur nicht überprüft: Für die Überprüfung ist der geheime oder öffentliche Schlüssel nötig.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID- & ULID-Generator',
        'title' => 'UUID-v4-, UUID-v7- & ULID-Generator',
        'description' => 'Erzeuge zufällige UUID v4, zeitlich sortierte UUID v7 und ULID-Werte in großen Mengen.',
        'faq' => [
            [
                'question' => 'Welche Version sollte ich verwenden?',
                'answer' => 'UUID v7 und ULID lassen sich nach Erstellungszeit sortieren und eignen sich daher gut als Datenbankschlüssel. UUID v4 ist vollständig zufällig.',
            ],
            [
                'question' => 'Sind sie zufällig genug?',
                'answer' => 'Ja. Sie nutzen den kryptografisch sicheren Zufallsgenerator deines Browsers.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Hash-Generator',
        'title' => 'MD5-, SHA-1-, SHA-256- & SHA-512-Hash-Generator',
        'description' => 'Erzeuge MD5-, SHA-1-, SHA-256-, SHA-384- und SHA-512-Hashes aus beliebigem Text.',
        'faq' => [
            [
                'question' => 'Kann ich damit Passwörter hashen?',
                'answer' => 'Speichere Passwörter nicht als einfache Hashes. Verwende stattdessen bcrypt oder Argon2 auf deinem Server.',
            ],
            [
                'question' => 'Ist MD5 noch sicher?',
                'answer' => 'Nur für Prüfsummen. MD5 und SHA-1 gelten für Sicherheitszwecke als gebrochen.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA-Hashes erfordern eine sichere Verbindung (HTTPS). Öffne diese Seite über HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Wörter- & Zeichenzähler',
        'title' => 'Wörter zählen & Zeichen zählen online',
        'description' => 'Zähle Wörter, Zeichen, Sätze, Absätze und Lesezeit in jeder Sprache.',
        'faq' => [
            [
                'question' => 'Werden auch japanische oder chinesische Wörter gezählt?',
                'answer' => 'Ja. Wörter werden mit der sprachabhängigen Textsegmentierung deines Browsers erkannt.',
            ],
            [
                'question' => 'Wie wird die Lesezeit berechnet?',
                'answer' => 'Mit 200 Wörtern pro Minute, aufgerundet.',
            ],
        ],
        'labels' => [
            'words' => 'Wörter',
            'characters' => 'Zeichen',
            'characters_no_spaces' => 'Zeichen ohne Leerzeichen',
            'sentences' => 'Sätze',
            'paragraphs' => 'Absätze',
            'lines' => 'Zeilen',
            'reading_time' => 'Lesezeit',
            'minutes' => ':count Min.',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML-Viewer',
        'title' => 'XML-Viewer online – XML als Baum anzeigen',
        'description' => 'XML als aufklappbaren Baum mit Attributen, Suche und Knotenpfaden anzeigen. Formatiert und validiert auch.',
        'faq' => [
            [
                'question' => 'Wird mein XML an einen Server gesendet?',
                'answer' => 'Nein. Das XML wird in deinem Browser geparst und als Baum dargestellt.',
            ],
            [
                'question' => 'Wie werden Attribute angezeigt?',
                'answer' => 'Attribute erscheinen als Schlüssel, die mit @ beginnen, etwa @id. Text, der mit Kindelementen gemischt ist, erscheint als #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML-Viewer',
        'title' => 'HTML-Viewer online – HTML anzeigen & verschönern',
        'description' => 'HTML einfügen, gerendert ansehen und sauber eingerückt erhalten. Skripte werden blockiert, die Vorschau ist also sicher.',
        'faq' => [
            [
                'question' => 'Wird JavaScript in meinem HTML ausgeführt?',
                'answer' => 'Nein. Die Vorschau ist ein Sandbox-Frame mit deaktivierten Skripten, sodass eingefügter Code weder ausgeführt werden noch auf diese Seite zugreifen kann.',
            ],
            [
                'question' => 'Wird mein HTML hochgeladen?',
                'answer' => 'Nein. Formatierung und Vorschau finden beide in deinem Browser statt.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS-Validator',
        'title' => 'CSS-Validator online – CSS auf Fehler prüfen',
        'description' => 'Findet unbekannte Eigenschaften, ungültige Werte, fehlerhafte Selektoren und nicht geschlossene Klammern – mit Zeilennummern.',
        'faq' => [
            [
                'question' => 'Wie entscheidet der Validator, was gültig ist?',
                'answer' => 'Er fragt die CSS-Engine deines Browsers. Eigenschaften oder Werte, die dein Browser nicht unterstützt, werden gemeldet – die Ergebnisse richten sich also nach modernen Browsern.',
            ],
            [
                'question' => 'Warum wird eine Eigenschaft mit Herstellerpräfix markiert?',
                'answer' => 'Präfixe wie -moz- funktionieren nur in einem Browser. Kennt dein aktueller Browser sie nicht, wird sie aufgeführt, damit du prüfen kannst, ob sie noch nötig ist.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser kann kein CSS prüfen.',
            'missing_colon' => '„Eigenschaft: Wert“ erwartet, aber „:text“ gefunden',
            'empty_value' => '„:property“ hat keinen Wert',
            'unknown_property' => 'Unbekannte Eigenschaft „:property“',
            'unknown_vendor_property' => 'Eigenschaft mit Herstellerpräfix „:property“ wird von diesem Browser nicht unterstützt',
            'invalid_value' => 'Ungültiger Wert für „:property“: :value',
            'unknown_at_rule' => 'Unbekannte At-Regel :name',
            'missing_selector' => 'Einer Regel fehlt der Selektor',
            'invalid_selector' => 'Ungültiger Selektor „:selector“',
            'unexpected_brace' => 'Unerwartete „}“ ohne offenen Block',
            'unexpected_text' => 'Unerwarteter Text „:text“',
            'unclosed_block' => 'Der hier geöffnete Block wird nie geschlossen',
            'valid' => 'Keine Fehler gefunden.',
            'summary' => ':rules Regeln und :declarations Deklarationen geprüft.',
            'found' => 'Es wurden :count Probleme gefunden',
            'line' => 'Zeile :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel zu HTML-Tabelle',
        'title' => 'Excel in HTML-Tabelle umwandeln – Online-Konverter',
        'description' => 'Füge Zellen aus Excel oder Google Sheets oder CSV ein und erhalte eine saubere HTML-Tabelle mit Live-Vorschau.',
        'faq' => [
            [
                'question' => 'Kann ich eine .xlsx-Datei hochladen?',
                'answer' => 'Nicht direkt. Markiere die Zellen in Excel, kopiere sie und füge sie hier ein. Du kannst auch eine CSV-Datei öffnen.',
            ],
            [
                'question' => 'Wird das HTML maskiert?',
                'answer' => 'Ja. Zeichen wie < und & in deinen Zellen werden maskiert, sodass die Tabelle genau das zeigt, was du eingefügt hast.',
            ],
        ],
        'labels' => [
            'empty' => 'Keine Zeilen gefunden',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Zahlensystem-Umrechner',
        'title' => 'Hex in Dezimal, Dezimal in Hex & Binär umrechnen',
        'description' => 'Rechne Zahlen zwischen Dezimal-, Hexadezimal-, Binär- und Oktalsystem um. Funktioniert auch mit sehr großen und negativen Zahlen.',
        'faq' => [
            [
                'question' => 'Woher weiß das Tool, welche Basis ich eingegeben habe?',
                'answer' => 'Verwende ein Präfix: 0x für Hex, 0b für Binär, 0o für Oktal. Ohne Präfix bedeuten reine Ziffern Dezimal und Buchstaben A–F Hex. Du kannst die Basis auch unter „Von“ auswählen.',
            ],
            [
                'question' => 'Gibt es eine Größenbeschränkung?',
                'answer' => 'Praktisch keine. Zahlen werden als große Ganzzahlen verarbeitet, sodass jede Ziffer erhalten bleibt.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine gültige Zahl: :value',
            'decimal' => 'Dezimal',
            'hex' => 'Hexadezimal',
            'binary' => 'Binär',
            'octal' => 'Oktal',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM-zu-PX-Umrechner',
        'title' => 'REM in PX & PX in REM umrechnen',
        'description' => 'Rechne rem in px und px in rem mit beliebiger Basis-Schriftgröße um. Funktioniert mit einzelnen Werten und ganzen CSS-Blöcken.',
        'faq' => [
            [
                'question' => 'Welche Basis-Schriftgröße sollte ich verwenden?',
                'answer' => 'Browser verwenden standardmäßig 16px, also 1rem = 16px. Ändere den Wert, wenn deine Website eine andere Schriftgröße für das html-Element festlegt.',
            ],
            [
                'question' => 'Kann ich CSS einfügen?',
                'answer' => 'Ja. Jeder rem-Wert (bzw. px-Wert bei der umgekehrten Umrechnung) im Text wird umgerechnet, der Rest bleibt erhalten.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Die Basis-Schriftgröße muss größer als 0 sein',
        ],
    ],

    'color-shades' => [
        'name' => 'Farbabstufungen-Generator',
        'title' => 'Farbabstufungen, Aufhellungen & Abtönungen aus HEX erzeugen',
        'description' => 'Erzeuge Aufhellungen, Abdunklungen und Abtönungen jeder HEX-, RGB- oder HSL-Farbe in 10-%-Schritten. Klicke auf ein Farbfeld, um es zu kopieren.',
        'faq' => [
            [
                'question' => 'Was ist der Unterschied zwischen Aufhellungen, Abdunklungen und Abtönungen?',
                'answer' => 'Eine Aufhellung mischt Weiß hinzu, eine Abdunklung Schwarz und eine Abtönung Grau. Jede Reihe verläuft in 10-%-Schritten von deiner Farbe bis zur reinen Mischfarbe.',
            ],
            [
                'question' => 'Welche Farbformate kann ich eingeben?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() und oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine gültige Farbe. Versuche #3b82f6, rgb(59 130 246) oder hsl(217 91% 60%).',
            'tints' => 'Aufhellungen',
            'shades' => 'Abdunklungen',
            'tones' => 'Abtönungen',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Bild zu Base64',
        'title' => 'Bild in Base64 umwandeln – online',
        'description' => 'Wandle ein Bild in eine Base64-Data-URL, einen CSS-Hintergrund, ein HTML-img-Tag oder Markdown um. Funktioniert offline.',
        'faq' => [
            [
                'question' => 'Wird mein Bild hochgeladen?',
                'answer' => 'Nein. Die Datei wird von deinem Browser gelesen und verlässt nie dein Gerät.',
            ],
            [
                'question' => 'Wann sollte ich ein Bild als Base64 einbetten?',
                'answer' => 'Bei kleinen Icons und Bildern, um eine Anfrage zu sparen. Base64 ist etwa ein Drittel größer als die Datei, daher solltest du für große Bilder weiterhin normale Dateien verwenden.',
            ],
        ],
        'labels' => [
            'invalid' => 'Diese Datei konnte nicht als Bild gelesen werden',
        ],
    ],

    'background-remover' => [
        'name' => 'Hintergrund entfernen',
        'title' => 'Bildhintergrund online entfernen – kostenlos',
        'description' => 'Entferne den Hintergrund eines Fotos in Sekunden. Erhalte ein transparentes PNG oder setze das Motiv auf eine einfarbige Fläche.',
        'faq' => [
            [
                'question' => 'Wird mein Bild hochgeladen?',
                'answer' => 'Nur bei der KI-Methode. Bilder mit einem schlichten, einfarbigen Hintergrund, wie die meisten Logos und Icons, werden in deinem Browser verarbeitet und verlassen dein Gerät nie. Fotos werden für das KI-Modell per HTTPS an unseren Server gesendet und innerhalb einer Stunde gelöscht. Sie werden weder weitergegeben noch für andere Zwecke verwendet.',
            ],
            [
                'question' => 'Was bewirken Automatisch, KI und Einfarbiger Hintergrund?',
                'answer' => 'Einfarbiger Hintergrund entfernt eine gleichmäßige Hintergrundfarbe mit weichen Kanten und liefert bei Logos, Icons und Grafiken das schärfste Ergebnis. KI erkennt das Motiv in einem Foto. Automatisch verwendet Einfarbiger Hintergrund, wenn die Ränder deines Bildes einfarbig sind, und sonst KI. Erhöhe die Farbtoleranz, wenn Reste des Hintergrunds bleiben, und verringere sie, wenn Teile des Motivs verschwinden.',
            ],
            [
                'question' => 'Welche Bilder funktionieren am besten?',
                'answer' => 'Fotos mit einem klaren Motiv, etwa einer Person, einem Produkt oder einem Haustier, vor einem Hintergrund, der sich deutlich davon abhebt. Feine Haare und durchsichtige Objekte müssen eventuell kurz nachbearbeitet werden.',
            ],
            [
                'question' => 'Welche Formate und Größen werden unterstützt?',
                'answer' => 'PNG-, JPG- und WebP-Bilder bis 20 MB und 6000 × 6000 Pixel. Das Ergebnis ist immer ein PNG in der gleichen Größe wie dein Bild.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Verwende ein PNG-, JPG- oder WebP-Bild bis 20 MB und 6000 × 6000 Pixel',
            'rate_limited' => 'Zu viele Bilder in kurzer Zeit. Bitte warte eine Minute und versuche es erneut',
            'timeout' => 'Das dauert zu lange. Bitte versuche es erneut oder verwende ein kleineres Bild',
            'failed' => 'Der Hintergrund dieses Bildes konnte nicht entfernt werden. Bitte versuche es mit einem anderen Bild',
            'network' => 'Der Server ist nicht erreichbar. Prüfe deine Verbindung und versuche es erneut',
            'method_solid' => 'Einfarbiger Hintergrund · in deinem Browser',
            'method_ai' => 'KI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Bildkomprimierer',
        'title' => 'Bilder online komprimieren – JPG-, PNG- & WebP-Dateigröße verringern',
        'description' => 'Verkleinere JPG-, PNG- und WebP-Bilder direkt im Browser. Wähle eine Qualität und sieh, wie viel Speicherplatz du sparst. Es wird nichts hochgeladen.',
        'faq' => [
            [
                'question' => 'Wird mein Bild hochgeladen?',
                'answer' => 'Nein. Das Bild wird in deinem Browser komprimiert und verlässt nie dein Gerät.',
            ],
            [
                'question' => 'Was bewirkt „Smart“?',
                'answer' => 'Es behält JPG-Fotos als JPG bei und speichert alles andere, etwa PNG-Screenshots und Grafiken, als WebP. WebP ist deutlich kleiner als PNG und unterstützt Transparenz.',
            ],
            [
                'question' => 'Welche Qualität sollte ich wählen?',
                'answer' => '70–80 % sind ein guter Kompromiss für Fotos im Web: Die Datei wird deutlich kleiner und der Unterschied ist kaum sichtbar. Wähle für Vorschaubilder einen niedrigeren und für Bilder, in die man hineinzoomt, einen höheren Wert.',
            ],
            [
                'question' => 'Warum wird mein Bild nicht kleiner?',
                'answer' => 'Es ist bereits gut komprimiert. Wenn eine erneute Komprimierung keinen Platz sparen würde, erhältst du das Original zurück.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser kann dieses Bild nicht öffnen. Versuche es mit einer PNG-, JPG-, GIF- oder WebP-Datei',
            'size_change' => 'vorher :from (:percent)',
            'already_small' => 'bereits gut komprimiert, Original beibehalten',
        ],
    ],

    'image-resizer' => [
        'name' => 'Bildgrößen ändern',
        'title' => 'Bilder online skalieren – Breite & Höhe in Pixel ändern',
        'description' => 'Ändere die Größe eines JPG-, PNG- oder WebP-Bilds auf eine exakte Breite und Höhe in Pixeln, auf Wunsch unter Beibehaltung der Proportionen. Läuft in deinem Browser.',
        'faq' => [
            [
                'question' => 'Wie behalte ich die Proportionen bei?',
                'answer' => 'Gib nur die Breite oder nur die Höhe ein und lass den anderen Wert auf 0. Er wird automatisch berechnet. Sind beide Werte gesetzt und „Proportionen beibehalten“ aktiviert, passt das Bild in diese Größe.',
            ],
            [
                'question' => 'Kann ich ein Bild vergrößern?',
                'answer' => 'Ja, bis zu 10.000 Pixel pro Seite. Beim Vergrößern entstehen keine zusätzlichen Details, ein kleines Bild wirkt daher weicher.',
            ],
            [
                'question' => 'Welches Format erhalte ich?',
                'answer' => 'Dasselbe wie bei deinem Bild: JPG bleibt JPG, PNG bleibt PNG und WebP bleibt WebP. Andere Formate wie GIF werden als PNG gespeichert.',
            ],
            [
                'question' => 'Wird mein Bild hochgeladen?',
                'answer' => 'Nein. Die Größe wird in deinem Browser geändert, das Bild verlässt nie dein Gerät.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser kann dieses Bild nicht öffnen. Versuche es mit einer PNG-, JPG-, GIF- oder WebP-Datei',
            'size_required' => 'Gib eine Breite, eine Höhe oder beides ein',
            'too_large' => 'Das Ergebnis darf höchstens :max Pixel pro Seite haben',
            'original_size' => 'vorher :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Bildkonverter',
        'title' => 'Bildkonverter – PNG, JPG & WebP online umwandeln',
        'description' => 'Wandle Bilder direkt im Browser zwischen PNG, JPG und WebP um: WebP zu PNG, PNG zu JPG, JPG zu WebP und mehr. Es wird nichts hochgeladen.',
        'faq' => [
            [
                'question' => 'Welche Formate kann ich umwandeln?',
                'answer' => 'Jedes Bild, das dein Browser öffnen kann, darunter PNG, JPG, GIF, WebP, SVG, BMP und AVIF, in PNG, JPG oder WebP.',
            ],
            [
                'question' => 'Was passiert mit der Transparenz?',
                'answer' => 'PNG und WebP behalten sie bei. JPG kann keine Transparenz speichern, daher werden transparente Bereiche mit der gewählten Hintergrundfarbe gefüllt.',
            ],
            [
                'question' => 'Was ändert die Qualität?',
                'answer' => 'Wie stark JPG und WebP komprimiert werden. Eine niedrigere Qualität ergibt eine kleinere Datei. PNG ist verlustfrei, daher gilt die Qualität dort nicht.',
            ],
            [
                'question' => 'Werden animierte GIFs unterstützt?',
                'answer' => 'Es wird nur das erste Einzelbild umgewandelt.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser kann dieses Bild nicht öffnen. Versuche es mit einer PNG-, JPG-, GIF- oder WebP-Datei',
            'format_unsupported' => 'Dein Browser kann dieses Format nicht speichern, daher wurde es als PNG gespeichert',
        ],
    ],

    'image-rotator' => [
        'name' => 'Bild drehen & spiegeln',
        'title' => 'Bild online drehen - Bilder um 90° drehen & spiegeln',
        'description' => 'Drehe ein Bild um 90°, 180° oder 270° und spiegle es horizontal oder vertikal. Läuft in deinem Browser, es wird nichts hochgeladen.',
        'faq' => [
            [
                'question' => 'Warum ist mein Foto seitlich gedreht?',
                'answer' => 'Smartphones speichern die Haltung, in der sie gehalten wurden, getrennt vom Bild, und manche Apps ignorieren diese Angabe. Drehe das Foto hier und lade es herunter, um das Problem dauerhaft zu beheben.',
            ],
            [
                'question' => 'Wie spiegle ich ein Bild?',
                'answer' => 'Aktiviere „Horizontal spiegeln“, um links und rechts zu vertauschen, wie in einem Spiegel. „Vertikal spiegeln“ stellt das Bild auf den Kopf.',
            ],
            [
                'question' => 'Verringert das Drehen die Qualität?',
                'answer' => 'PNG-Bilder behalten jedes Pixel. JPG und WebP werden erneut in hoher Qualität gespeichert, sodass der Unterschied kaum zu sehen ist.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser kann dieses Bild nicht öffnen. Versuche es mit einer PNG-, JPG-, GIF- oder WebP-Datei',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 zu Bild',
        'title' => 'Base64 in Bild umwandeln – online',
        'description' => 'Füge Base64 oder eine Data-URL ein, um das Bild in der Vorschau zu sehen, seine Größe zu prüfen und es als Datei herunterzuladen.',
        'faq' => [
            [
                'question' => 'Brauche ich das Präfix data:image/...?',
                'answer' => 'Nein. Reines Base64 funktioniert auch. Der Bildtyp wird anhand der ersten Bytes der Datei erkannt.',
            ],
            [
                'question' => 'Welche Formate werden unterstützt?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO und AVIF, sofern dein Browser sie anzeigen kann.',
            ],
        ],
        'labels' => [
            'invalid' => 'Das ist kein gültiges Base64',
            'not_image' => 'Dieses Base64 enthält kein Bild, das dein Browser anzeigen kann',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binär zu Text',
        'title' => 'Binär zu Text & ASCII umwandeln – online',
        'description' => 'Wandle Binär-, Hex-, Oktal- oder dezimale ASCII-Codes in Text um und zurück. Unterstützt UTF-8 und Emojis.',
        'faq' => [
            [
                'question' => 'Was macht das Dezimalformat?',
                'answer' => 'Es liest und schreibt Zeichencodes, etwa 72 105 für „Hi“. Für englischen Text sind das die ASCII-Codes, für alles andere die Unicode-Codepoints.',
            ],
            [
                'question' => 'Brauche ich Leerzeichen zwischen den Bytes?',
                'answer' => 'Nein. Eine lange Folge wie 0100100001101001 wird automatisch in 8-Bit-Bytes aufgeteilt.',
            ],
        ],
        'labels' => [
            'invalid_token' => '„:token“ ist für dieses Format ungültig',
            'byte_range' => '„:token“ ist größer als ein Byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Text verschlüsseln & entschlüsseln',
        'title' => 'Text online mit AES-256 verschlüsseln und entschlüsseln',
        'description' => 'Verschlüssle Text mit einem Passwort per AES-256-GCM und entschlüssle ihn mit demselben Passwort.',
        'faq' => [
            [
                'question' => 'Wie stark ist die Verschlüsselung?',
                'answer' => 'Sie nutzt AES-256-GCM. Der Schlüssel wird aus deinem Passwort mit PBKDF2-SHA-256, 250.000 Runden und einem zufälligen Salt abgeleitet – am wichtigsten ist also ein langes Passwort.',
            ],
            [
                'question' => 'Warum ist die Ausgabe jedes Mal anders?',
                'answer' => 'Jedes Mal werden ein neuer zufälliger Salt und IV verwendet, sodass derselbe Text nie zum gleichen Ergebnis verschlüsselt wird. Jedes der Ergebnisse lässt sich entschlüsseln.',
            ],
            [
                'question' => 'Kann ich Text entschlüsseln, der mit anderen Tools erstellt wurde?',
                'answer' => 'Nur Text, der mit diesem Tool erstellt wurde. Andere Tools verwenden andere Formate.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Dein Browser unterstützt hier keine Verschlüsselung. Nutze eine sichere (https-)Seite.',
            'password_required' => 'Gib ein Passwort ein',
            'invalid' => 'Das ist kein mit diesem Tool verschlüsselter Text',
            'wrong_password' => 'Falsches Passwort oder der Text wurde verändert',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Zufälliger Emoji-Generator',
        'title' => 'Zufälliger Emoji-Generator – zufällige Emojis auswählen',
        'description' => 'Erhalte zufällige Emojis aus allen Kategorien oder nur Smileys, Tiere, Essen, Flaggen und mehr.',
        'faq' => [
            [
                'question' => 'Ist die Auswahl wirklich zufällig?',
                'answer' => 'Ja. Sie nutzt den sicheren Zufallszahlengenerator deines Browsers.',
            ],
            [
                'question' => 'Warum sehen manche Emojis anders aus?',
                'answer' => 'Jedes System stellt Emojis mit einer eigenen Schriftart dar, daher sehen sie auf Apple, Android und Windows leicht unterschiedlich aus.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA-Code-Generator',
        'title' => '2FA-Code-Generator – 2FA-Codes aus einem geheimen Schlüssel erzeugen (TOTP)',
        'description' => 'Füge einen geheimen 2FA-Schlüssel oder otpauth://-Link ein und erhalte den aktuellen 6-stelligen Zwei-Faktor-Code. Die Codes werden in deinem Browser erzeugt und automatisch aktualisiert.',
        'faq' => [
            [
                'question' => 'Wird mein 2FA-Geheimnis irgendwohin gesendet?',
                'answer' => 'Nein. Die Codes werden in deinem Browser mit der Web Crypto API berechnet. Dein Geheimnis wird weder an unsere Server gesendet noch gespeichert.',
            ],
            [
                'question' => 'Wo finde ich meinen geheimen 2FA-Schlüssel?',
                'answer' => 'Wenn du die Zwei-Faktor-Authentifizierung aktivierst, zeigen die meisten Websites einen QR-Code mit einem Link wie „Du kannst ihn nicht scannen?“ an, der den Schlüssel anzeigt – eine Zeichenfolge aus Buchstaben A–Z und Ziffern 2–7.',
            ],
            [
                'question' => 'Warum wird mein Code abgelehnt?',
                'answer' => 'Die Codes hängen von der Uhrzeit ab. Prüfe daher, ob die Uhr deines Geräts korrekt eingestellt ist. Prüfe außerdem Stellenanzahl, Zeitintervall und Algorithmus, falls die Website nicht standardmäßige Einstellungen verwendet.',
            ],
            [
                'question' => 'Kann ich es für mehrere Konten verwenden?',
                'answer' => 'Ja. Gib jedes Geheimnis oder jeden otpauth://-Link in eine eigene Zeile ein, um alle Codes gleichzeitig zu sehen.',
            ],
            [
                'question' => 'Sollte ich das anstelle einer Authenticator-App verwenden?',
                'answer' => 'Nutze es, um ein Geheimnis zu testen, ein Konto einzurichten oder einen Code zu erhalten, wenn du dein Handy nicht griffbereit hast. Für tägliche Anmeldungen solltest du deine Geheimnisse in einer Authenticator-App oder einem Passwortmanager aufbewahren.',
            ],
        ],
        'labels' => [
            'empty' => 'Füge links einen geheimen 2FA-Schlüssel oder otpauth://-Link ein, um den Code zu sehen.',
            'next' => 'Nächster:',
            'refreshes' => 'Neuer Code in :seconds Sekunden',
            'invalid_secret' => 'Kein gültiges 2FA-Geheimnis: :value. Verwende Buchstaben A–Z und Ziffern 2–7.',
            'invalid_uri' => 'Dieser otpauth://-Link konnte nicht gelesen werden.',
            'hotp_unsupported' => 'Es werden nur zeitbasierte Codes (otpauth://totp) unterstützt.',
            'needs_https' => 'Dein Browser erlaubt dieses Tool nur auf einer sicheren Seite (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR-Code-Generator',
        'title' => 'Kostenloser QR-Code-Generator – QR-Codes als SVG oder PNG erstellen',
        'description' => 'Wandle einen Link, Text, WLAN-Zugang oder eine Visitenkarte in einen QR-Code um. Wähle Farben, Größe und Fehlerkorrektur und lade ihn als SVG oder PNG herunter. Ohne Anmeldung, ohne Wasserzeichen.',
        'faq' => [
            [
                'question' => 'Laufen diese QR-Codes ab?',
                'answer' => 'Nein. Der Text wird im QR-Code selbst gespeichert, nicht auf einem Server, daher funktioniert er so lange, wie der Inhalt gültig ist. Es gibt keine Tracking-Weiterleitung, die sich abschalten ließe.',
            ],
            [
                'question' => 'Soll ich SVG oder PNG herunterladen?',
                'answer' => 'SVG ist eine Vektorgrafik, die in jeder Größe scharf bleibt, und eignet sich daher am besten für Druck und Design-Programme. PNG ist eine Pixelgrafik, die überall funktioniert, zum Beispiel in Dokumenten, Chats und auf Websites.',
            ],
            [
                'question' => 'Welche Fehlerkorrekturstufe sollte ich wählen?',
                'answer' => 'Mittel passt für die meisten Anwendungen. Wähle Hoch, wenn der Code klein gedruckt wird, verschmutzen kann oder ein Logo darüberliegt. Niedrig erzeugt den kleinsten Code für langen Text, der auf einem Bildschirm angezeigt wird.',
            ],
            [
                'question' => 'Wie viel Text passt in einen QR-Code?',
                'answer' => 'Bei Stufe Niedrig bis zu 2.953 Byte Text oder 7.089 Ziffern. Je mehr du hineinschreibst, desto dichter und schwerer scannbar wird der Code. Halte Links deshalb kurz.',
            ],
            [
                'question' => 'Kann ich die Farben ändern?',
                'answer' => 'Ja. Gib beliebige HEX-Farben ein, achte aber auf einen dunklen Code auf hellem Hintergrund mit starkem Kontrast. Viele Scanner können helle Codes auf dunklem Hintergrund nicht lesen.',
            ],
            [
                'question' => 'Wird mein Text irgendwohin gesendet?',
                'answer' => 'Nein. Der QR-Code wird in deinem Browser erzeugt, daher gelangt der Text, auch WLAN-Passwörter, nie auf unsere Server.',
            ],
            [
                'question' => 'Kann ich mein Logo hinzufügen?',
                'answer' => 'Ja. Klicke neben „Logo“ auf „Datei öffnen“ und wähle ein Bild aus. Es wird in der Mitte des Codes platziert, und der Code wechselt zur hohen Fehlerkorrektur, damit er weiterhin lesbar bleibt. Halte die Logogröße bei maximal 30 % und teste den Code mit deinem Smartphone.',
            ],
        ],
        'labels' => [
            'details' => 'Version :version · :modules × :modules Module',
            'too_long' => 'Dieser Text ist für einen QR-Code zu lang. Bei dieser Fehlerkorrekturstufe liegt das Limit bei :limit Byte. Kürze den Text oder wähle eine niedrigere Stufe.',
            'invalid_color' => '„:value“ ist keine gültige Farbe. Verwende einen HEX-Code wie #000000.',
            'logo_level' => 'Hohe Fehlerkorrektur (Logo)',
            'invalid_logo' => 'Das Logo muss eine Bilddatei sein, zum Beispiel PNG, JPG oder SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Vietnam-Bank-QR-Code-Generator',
        'title' => 'Vietnam-Bank-QR-Code-Generator – QR-Code für Banküberweisungen erstellen (statisch oder dynamisch)',
        'description' => 'Erstellen Sie einen QR-Code für Banküberweisungen, den jede vietnamesische Banking-App scannen kann. Wählen Sie die Bank, geben Sie die Kontonummer ein und ergänzen Sie für einen dynamischen QR-Code Betrag und Verwendungszweck.',
        'faq' => [
            [
                'question' => 'Was ist der Unterschied zwischen einem statischen und einem dynamischen QR-Code?',
                'answer' => 'Ein statischer QR-Code enthält nur Ihre Bank und Kontonummer, der Zahler gibt den Betrag selbst ein. Sie drucken ihn einmal aus und nutzen ihn für alle Zahlungen. Ein dynamischer QR-Code enthält zusätzlich den Betrag, sodass der Zahler die Überweisung nur noch bestätigt. Erstellen Sie für jede Bestellung oder Rechnung einen neuen.',
            ],
            [
                'question' => 'Welche Apps können ihn scannen?',
                'answer' => 'Jede Banking-App in Vietnam, die NAPAS-247-Überweisungen unterstützt, darunter Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB und VPBank, sowie Wallets wie MoMo und ZaloPay.',
            ],
            [
                'question' => 'Läuft ein dynamischer QR-Code ab?',
                'answer' => 'Nein. „Dynamisch“ bedeutet hier nur, dass der Code den Betrag enthält, nicht, dass er online gespeichert wird. Die Daten stecken im Code selbst, er funktioniert also, solange das Konto besteht.',
            ],
            [
                'question' => 'Warum werden die Akzente in meinem Verwendungszweck entfernt?',
                'answer' => 'Banken akzeptieren im Verwendungszweck nur Buchstaben ohne Akzente, Ziffern und Leerzeichen. Aus „Thanh toán“ wird daher „Thanh toan“. Der Verwendungszweck darf bis zu 50 Zeichen lang sein.',
            ],
            [
                'question' => 'Muss ich den Namen des Kontoinhabers eingeben?',
                'answer' => 'Nein. Die Banking-App des Zahlers ermittelt den Namen anhand von Bank und Kontonummer und zeigt ihn vor der Bestätigung der Überweisung an, sodass der Zahler ihn prüfen kann.',
            ],
            [
                'question' => 'Werden meine Bankdaten irgendwohin gesendet?',
                'answer' => 'Nein. Der QR-Code wird in Ihrem Browser erstellt, Ihre Kontonummer, der Betrag und der Verwendungszweck gelangen nie auf unsere Server.',
            ],
            [
                'question' => 'Wofür ist die Transaktions-ID?',
                'answer' => 'Verwenden Sie sie für eine Bestell-, Rechnungs- oder Buchungsnummer, um jede Zahlung zuordnen zu können. Sie wird im Referenzfeld des QR-Codes gespeichert und zusätzlich an den Anfang des Verwendungszwecks gesetzt, da die meisten Banken im Kontoauszug nur den Verwendungszweck anzeigen. Verwenden Sie nur Buchstaben und Ziffern, maximal 25 Zeichen.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Ihre Kontonummer in der Banking-App, ohne Leerzeichen. Nicht Ihre Kartennummer.',
            'hint_type_static' => 'Enthält nur Ihr Konto. Der Zahler gibt den Betrag selbst ein, daher können Sie ihn einmal drucken und immer wieder verwenden.',
            'hint_type_dynamic' => 'Enthält den Betrag, sodass der Zahler nur noch bestätigt. Erstellen Sie für jede Zahlung einen neuen Code.',
            'hint_transaction_id' => 'Eine Bestell- oder Rechnungsnummer zur Zuordnung der Zahlung. Sie wird an den Anfang des Verwendungszwecks gesetzt.',
            'hint_note' => 'Wird in der Überweisung angezeigt. Akzente werden automatisch entfernt.',
            'placeholder_account' => 'z. B. 0123456789',
            'placeholder_amount' => 'z. B. 250000',
            'placeholder_transaction_id' => 'z. B. DH1024',
            'placeholder_note' => 'z. B. Zahlung für Bestellung',
            'any_amount' => 'Betrag wird vom Zahler eingegeben',
            'invalid_account' => 'Geben Sie eine gültige Kontonummer ein: bis zu 19 Buchstaben oder Ziffern.',
            'invalid_bank' => 'Wählen Sie eine Bank aus der Liste.',
            'invalid_amount' => 'Geben Sie für einen dynamischen QR-Code einen Betrag ein oder wählen Sie „Statisch“, damit der Zahler ihn eingibt.',
            'note_too_long' => 'Transaktions-ID und Verwendungszweck dürfen zusammen höchstens :max Zeichen lang sein.',
            'invalid_transaction_id' => 'Die Transaktions-ID darf nur Buchstaben und Ziffern enthalten, höchstens :max Zeichen.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Zahl in Worte',
        'title' => 'Zahlen in Worte umwandeln – online',
        'description' => 'Schreibe Zahlen in Worten aus – auf Englisch, Spanisch, Vietnamesisch oder Japanisch, auch mit Nachkommastellen.',
        'faq' => [
            [
                'question' => 'Wie große Zahlen können ausgeschrieben werden?',
                'answer' => 'Bis zu 30 Stellen, mit beliebig vielen Nachkommastellen.',
            ],
            [
                'question' => 'Wie werden Nachkommastellen gelesen?',
                'answer' => 'Ziffer für Ziffer nach dem Dezimaltrennzeichen, etwa „three point one four“ für 3.14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'too_large' => 'Zahlen dürfen höchstens :digits Stellen haben',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML-Validator',
        'title' => 'TOML-Validator online – TOML-Syntax prüfen',
        'description' => 'Prüfe TOML-Dateien wie Cargo.toml oder pyproject.toml auf Syntaxfehler, mit genauer Zeile und Spalte.',
        'faq' => [
            [
                'question' => 'Welche TOML-Version wird unterstützt?',
                'answer' => 'TOML 1.0, die aktuelle Version, die von Cargo, Poetry, uv und den meisten anderen Tools verwendet wird.',
            ],
            [
                'question' => 'Wird meine Datei hochgeladen?',
                'answer' => 'Nein. Die Datei wird in deinem Browser geparst.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges TOML',
            'location' => 'Zeile :line, Spalte :column',
            'valid' => 'Gültiges TOML.',
            'summary' => ':tables Tabellen und :keys Schlüssel.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript-Validator',
        'title' => 'JavaScript-Validator online – JS-Syntax prüfen',
        'description' => 'Finde JavaScript-Syntaxfehler mit genauer Zeile und Spalte. Dein Code wird nur geparst, nie ausgeführt.',
        'faq' => [
            [
                'question' => 'Wird mein Code ausgeführt?',
                'answer' => 'Nein. Er wird nur mit dem acorn-Parser geparst, es wird also nichts davon ausgeführt.',
            ],
            [
                'question' => 'Prüft das Tool auf Bugs oder Stil?',
                'answer' => 'Nein. Es prüft nur die Syntax: Klammern, Kommas, Schlüsselwörter usw. Ein Linter wie ESLint findet Bugs und Stilprobleme.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges JavaScript',
            'location' => 'Zeile :line, Spalte :column',
            'valid' => 'Keine Syntaxfehler gefunden.',
            'summary' => 'Als :type mit :statements Anweisungen auf oberster Ebene geparst.',
            'module' => 'Modul',
            'script' => 'Skript',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua Beautifier',
        'title' => 'Lua Beautifier & Formatter online',
        'description' => 'Formatiere Lua-Code mit einheitlicher Einrückung und Abständen. Nutzt StyLua, den beliebten Lua-Formatter.',
        'faq' => [
            [
                'question' => 'Welche Lua-Versionen werden unterstützt?',
                'answer' => 'Lua 5.1 bis 5.4 und Luau (Roblox).',
            ],
            [
                'question' => 'Wird mein Code hochgeladen?',
                'answer' => 'Nein. StyLua läuft als WebAssembly in deinem Browser, dein Code bleibt also auf deinem Gerät.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua konnte nicht formatiert werden',
            'location' => 'Zeile :line, Spalte :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON-zu-JSONL-Konverter',
        'title' => 'JSON in JSONL (JSON Lines) umwandeln – online',
        'description' => 'Wandle ein JSON-Array in JSON Lines um, ein Objekt pro Zeile, oder JSONL zurück in ein JSON-Array.',
        'faq' => [
            [
                'question' => 'Was ist JSONL?',
                'answer' => 'JSON Lines ist ein Textformat mit einem JSON-Wert pro Zeile. Es wird für Logs, Datenexporte und Machine-Learning-Datensätze verwendet, weil es sich Zeile für Zeile lesen lässt.',
            ],
            [
                'question' => 'Was ist, wenn mein JSON kein Array ist?',
                'answer' => 'Ein einzelnes Objekt wird zu einer einzelnen Zeile.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges JSON',
            'location' => 'Zeile :line, Spalte :column',
            'invalid_line' => 'Ungültiges JSON in Zeile :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML-zu-JSON-Konverter',
        'title' => 'TOML in JSON umwandeln – online',
        'description' => 'Wandle TOML-Konfigurationsdateien in JSON um. Tabellen, Arrays von Tabellen und Datumswerte werden unterstützt.',
        'faq' => [
            [
                'question' => 'Wie werden TOML-Datumswerte umgewandelt?',
                'answer' => 'Datums- und Zeitangaben werden zu ISO-8601-Strings, da JSON keinen Datumstyp kennt.',
            ],
            [
                'question' => 'Wird meine Datei hochgeladen?',
                'answer' => 'Nein. Die Umwandlung läuft in deinem Browser.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges TOML',
            'location' => 'Zeile :line, Spalte :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON-zu-TOML-Konverter',
        'title' => 'JSON in TOML umwandeln – online',
        'description' => 'Wandle JSON in TOML für Konfigurationsdateien um. Verschachtelte Objekte werden zu Tabellen.',
        'faq' => [
            [
                'question' => 'Was passiert mit null-Werten?',
                'answer' => 'TOML kennt kein null, daher werden Schlüssel mit null-Werten weggelassen.',
            ],
            [
                'question' => 'Warum muss das JSON ein Objekt sein?',
                'answer' => 'Ein TOML-Dokument ist immer eine Tabelle aus Schlüsseln, daher muss die oberste Ebene des JSON ein Objekt sein, kein Array und kein einzelner Wert.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges JSON',
            'location' => 'Zeile :line, Spalte :column',
            'needs_object' => 'Die oberste Ebene muss ein JSON-Objekt sein, zum Beispiel {"name": "app"}.',
            'cannot_convert' => 'Umwandlung in TOML nicht möglich',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML-zu-JSX-Konverter',
        'title' => 'HTML-zu-JSX-Konverter für React',
        'description' => 'HTML in JSX für React umwandeln: className, htmlFor, Style-Objekte, camelCase-Attribute und selbstschließende Tags.',
        'faq' => [
            [
                'question' => 'Was wird geändert?',
                'answer' => 'class wird zu className, for wird zu htmlFor, Inline-Styles werden zu Objekten, Attribute wie tabindex werden zu camelCase, Void-Tags werden selbstschließend und Kommentare werden zu JSX-Kommentaren.',
            ],
            [
                'question' => 'Wird das HTML ausgeführt?',
                'answer' => 'Nein. Es wird in einem inerten Template geparst, sodass Skripte und Event-Handler nie ausgeführt werden.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown-Tabellen-Generator',
        'title' => 'Markdown-Tabellen-Generator aus Excel oder CSV',
        'description' => 'Zellen aus Excel, Google Sheets oder CSV einfügen und eine sauber ausgerichtete Markdown-Tabelle erhalten.',
        'faq' => [
            [
                'question' => 'Wo funktioniert die Tabelle?',
                'answer' => 'Auf GitHub, GitLab, Notion, Obsidian und überall, wo Tabellen in GitHub-Flavored Markdown unterstützt werden.',
            ],
            [
                'question' => 'Was passiert mit dem Zeichen | in meinen Zellen?',
                'answer' => 'Es wird als \\| maskiert, damit die Tabelle nicht kaputtgeht.',
            ],
        ],
        'labels' => [
            'empty' => 'Keine Zeilen gefunden',
            'column' => 'Spalte :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX-Tabellen-Generator',
        'title' => 'LaTeX-Tabellen-Generator aus Excel oder CSV',
        'description' => 'Zellen aus einer Tabellenkalkulation oder CSV einfügen und eine LaTeX-tabular-Umgebung mit maskierten Sonderzeichen erhalten.',
        'faq' => [
            [
                'question' => 'Werden Sonderzeichen berücksichtigt?',
                'answer' => 'Ja. Zeichen wie &, %, $, # und _ werden maskiert, damit die Tabelle kompiliert.',
            ],
            [
                'question' => 'Kann ich die Rahmen entfernen?',
                'answer' => 'Ja. Deaktiviere „Rahmen“ für eine schlichte Tabelle mit einer Linie unter der Kopfzeile.',
            ],
        ],
        'labels' => [
            'empty' => 'Keine Zeilen gefunden',
            'caption' => 'Tabellenbeschriftung',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Zoll-in-Pixel-Rechner',
        'title' => 'Zoll in Pixel (und Pixel in Zoll) umrechnen',
        'description' => 'Zoll in Pixel und zurück bei beliebiger DPI umrechnen – für Bildschirme, Druck und Bildgrößen.',
        'faq' => [
            [
                'question' => 'Welche DPI sollte ich verwenden?',
                'answer' => '96 für CSS und die meisten Bildschirme, 72 für ältere Macs und einige Design-Tools und 300 für den Druck.',
            ],
            [
                'question' => 'Kann ich viele Werte umrechnen?',
                'answer' => 'Ja. Gib einen Wert pro Zeile ein.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI muss größer als 0 sein',
            'invalid' => 'Keine Zahl: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Römische-Zahlen-Umrechner',
        'title' => 'Römische Zahlen umrechnen & Datum in römischen Zahlen für Tattoos',
        'description' => 'Zahlen in römische Zahlen und zurück umrechnen und Datumsangaben für Tattoos und Gravuren in römische Zahlen umwandeln.',
        'faq' => [
            [
                'question' => 'Wie schreibe ich ein Datum in römischen Zahlen?',
                'answer' => 'Gib es mit Punkten, Schrägstrichen oder Bindestrichen ein, etwa 25.12.2020. Jeder Teil wird umgewandelt und die Trennzeichen bleiben erhalten: XXV.XII.MMXX.',
            ],
            [
                'question' => 'Was ist die größte Zahl?',
                'answer' => '3999 (MMMCMXCIX), die größte Zahl in der üblichen römischen Schreibweise.',
            ],
        ],
        'labels' => [
            'range' => ':value liegt außerhalb des gültigen Bereichs. Römische Zahlen reichen von 1 bis 3999.',
            'invalid' => 'Keine Zahl und keine römische Zahl: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Wiedergabegeschwindigkeit-Rechner',
        'title' => 'Wiedergabegeschwindigkeit-Rechner für Videos & Podcasts',
        'description' => 'Finde heraus, wie lange ein Video, Kurs oder Podcast bei 1,25×, 1,5×, 2× oder jeder anderen Geschwindigkeit dauert.',
        'faq' => [
            [
                'question' => 'Welche Zeitformate kann ich eingeben?',
                'answer' => '1:23:45, 23:45, eine Anzahl Sekunden oder 1h 20m 30s.',
            ],
            [
                'question' => 'Kann ich eine Playlist zusammenrechnen?',
                'answer' => 'Gib eine Dauer pro Zeile ein, um jede bei der neuen Geschwindigkeit zu sehen.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine gültige Dauer: :value',
            'saves' => 'spart :time',
            'adds' => 'dauert :time länger',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON-Multiline-String',
        'title' => 'JSON-Multiline-String-Konverter – Text für JSON escapen',
        'description' => 'Wandle mehrzeiligen Text in einen JSON-String mit \\n und escapten Anführungszeichen um – oder einen JSON-String zurück in Text.',
        'faq' => [
            [
                'question' => 'Warum können JSON-Strings nicht über mehrere Zeilen gehen?',
                'answer' => 'JSON erlaubt keine echten Zeilenumbrüche in Strings. Sie müssen als \\n geschrieben werden, Anführungszeichen als \\".',
            ],
            [
                'question' => 'Kann ich zurückwandeln?',
                'answer' => 'Ja. Wähle „Dekodieren“ oder klicke auf „Tauschen“, um einen JSON-String wieder in normalen Text umzuwandeln.',
            ],
        ],
        'labels' => [
            'invalid' => 'Das ist kein gültiger JSON-String',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Mehrzeilig zu einzeilig',
        'title' => 'Mehrere Zeilen zu einer Zeile – Zeilen online zusammenfügen',
        'description' => 'Füge mehrere Zeilen mit Leerzeichen, Komma oder einem beliebigen Trennzeichen zu einer Zeile zusammen.',
        'faq' => [
            [
                'question' => 'Kann ich eine kommagetrennte Liste erstellen?',
                'answer' => 'Ja. Wähle „Komma“ oder „Komma + Leerzeichen“ als Trennzeichen.',
            ],
            [
                'question' => 'Was bewirkt „Zeilen trimmen“?',
                'answer' => 'Es entfernt Leerzeichen am Anfang und Ende jeder Zeile und löscht leere Zeilen.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Kleine-Schrift-Generator',
        'title' => 'Kleine-Schrift-Generator – ᴋʟᴇɪɴᴇ Schrift, hochgestellt & tiefgestellt',
        'description' => 'Erstelle kleine Schrift mit Kapitälchen sowie hoch- und tiefgestellten Buchstaben, die du überall einfügen kannst.',
        'faq' => [
            [
                'question' => 'Warum bleiben manche Buchstaben normal?',
                'answer' => 'Unicode hat nicht für jeden Buchstaben eine kleine Version, vor allem nicht tiefgestellt. Diese Buchstaben bleiben unverändert.',
            ],
            [
                'question' => 'Wo kann ich das verwenden?',
                'answer' => 'In Social-Media-Bios, Benutzernamen, Chats und Dokumenten. Es ist reiner Unicode-Text, keine Schriftart.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kapitälchen',
            'superscript' => 'Hochgestellt',
            'subscript' => 'Tiefgestellt',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Vertikaler-Text-Generator',
        'title' => 'Vertikaler-Text-Generator – Text von oben nach unten schreiben',
        'description' => 'Schreibe Text vertikal von oben nach unten. Jede Zeile wird zu einer Spalte, von links nach rechts oder von rechts nach links.',
        'faq' => [
            [
                'question' => 'Wie erstelle ich mehrere Spalten?',
                'answer' => 'Schreibe jede Spalte in eine eigene Eingabezeile.',
            ],
            [
                'question' => 'Funktioniert es mit Japanisch und Chinesisch?',
                'answer' => 'Ja. Wähle „Von rechts nach links“ für das traditionelle vertikale Layout.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Glitch-Text-Generator',
        'title' => 'Glitch-Text-Generator – gruseliger Zalgo-Text',
        'description' => 'Verwandle Text in gruseligen Glitch-Text (Zalgo) mit gestapelten Unicode-Zeichen. Kopiere und füge ihn überall ein.',
        'faq' => [
            [
                'question' => 'Wie funktioniert Glitch-Text?',
                'answer' => 'Über, durch und unter jeden Buchstaben werden kombinierende Unicode-Zeichen gesetzt. Sie stapeln sich und ragen in die benachbarten Zeilen hinein.',
            ],
            [
                'question' => 'Wird er überall angezeigt?',
                'answer' => 'Die meisten Apps zeigen ihn an, manche Websites begrenzen oder entfernen kombinierende Zeichen jedoch. Mit niedriger Intensität erzielst du die besten Ergebnisse.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Lesbarkeitsindex',
        'title' => 'Flesch-Kincaid-Klassenstufe & Lesbarkeitsrechner',
        'description' => 'Ermittle den Flesch-Reading-Ease-Wert und die Flesch-Kincaid-Klassenstufe englischer Texte.',
        'faq' => [
            [
                'question' => 'Was ist ein guter Wert?',
                'answer' => 'Für ein breites Publikum solltest du einen Reading-Ease-Wert von 60 oder mehr bzw. eine Klassenstufe von 8 oder weniger anstreben.',
            ],
            [
                'question' => 'Funktioniert es auch in anderen Sprachen?',
                'answer' => 'Die Formeln wurden für Englisch entwickelt. Ergebnisse für andere Sprachen sind nicht zuverlässig.',
            ],
        ],
        'labels' => [
            'no_words' => 'Gib einen englischen Text ein',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid-Klassenstufe',
            'sentences' => 'Sätze',
            'words' => 'Wörter',
            'syllables' => 'Silben',
            'words_per_sentence' => 'Wörter pro Satz',
            'syllables_per_word' => 'Silben pro Wort',
            'very_easy' => 'Sehr leicht',
            'easy' => 'Leicht',
            'fairly_easy' => 'Ziemlich leicht',
            'standard' => 'Verständliches Englisch',
            'fairly_difficult' => 'Ziemlich schwer',
            'difficult' => 'Schwer',
            'very_difficult' => 'Sehr schwer',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Zufallsfarben-Generator',
        'title' => 'Zufallsfarben-Generator – HEX, RGB & HSL',
        'description' => 'Erzeuge zufällige Farben als HEX, RGB oder HSL – aus allen Farben oder nur in Pastell-, kräftigen oder dunklen Tönen.',
        'faq' => [
            [
                'question' => 'Wie werden die Farben ausgewählt?',
                'answer' => 'Farbton, Sättigung und Helligkeit werden zufällig innerhalb des Bereichs des gewählten Tons bestimmt.',
            ],
            [
                'question' => 'Kann ich eine einzelne Farbe kopieren?',
                'answer' => 'Ja. Klicke auf ein Farbfeld, um seinen Wert zu kopieren.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator für einprägsame Passwörter',
        'title' => 'Generator für einprägsame Passwörter – zufällige Passphrasen',
        'description' => 'Erstelle sichere Passwörter aus zufälligen Wörtern, die sich leicht merken und eintippen lassen.',
        'faq' => [
            [
                'question' => 'Sind diese Passwörter sicher?',
                'answer' => 'Ja, wenn sie lang genug sind. Jedes Wort bringt etwa 8,8 Bit Zufall; 5 Wörter mit einer Zahl ergeben etwa 51 Bit. Verwende für wichtige Konten 6 oder mehr Wörter.',
            ],
            [
                'question' => 'Werden die Passwörter irgendwohin gesendet?',
                'answer' => 'Nein. Sie werden in deinem Browser mit dessen sicherem Zufallszahlengenerator erzeugt.',
            ],
        ],
        'labels' => [
            'strength' => 'Jedes Passwort hat etwa :bits Bit Zufall.',
        ],
    ],

    'username-generator' => [
        'name' => 'Benutzernamen-Generator',
        'title' => 'Zufälliger Benutzernamen-Generator für Games & Twitch',
        'description' => 'Erzeuge einzigartige Benutzernamen für Games, Twitch, Social Media oder Testkonten.',
        'faq' => [
            [
                'question' => 'Wie entstehen die Namen?',
                'answer' => 'Ein zufälliges Adjektiv und ein Substantiv werden kombiniert, optional mit einer Zahl, damit sie einzigartiger werden.',
            ],
            [
                'question' => 'Sind diese Namen noch frei?',
                'answer' => 'Sie sind zufällig, also prüfe es auf der Website, auf der du sie verwenden willst.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Ja-oder-Nein-Generator',
        'title' => 'Ja-oder-Nein-Generator – zufällige Entscheidungshilfe',
        'description' => 'Kannst du dich nicht entscheiden? Erhalte eine zufällige Antwort mit Ja oder Nein, optional auch „Vielleicht“.',
        'faq' => [
            [
                'question' => 'Ist die Antwort wirklich zufällig?',
                'answer' => 'Ja. Jede Antwort ist gleich wahrscheinlich und wird mit dem sicheren Zufallszahlengenerator deines Browsers gewählt.',
            ],
            [
                'question' => 'Kann er auch „Vielleicht“ sagen?',
                'answer' => 'Ja. Aktiviere „Vielleicht“ einbeziehen.',
            ],
        ],
        'labels' => [
            'yes' => 'Ja',
            'no' => 'Nein',
            'maybe' => 'Vielleicht',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Wahrheit-oder-Pflicht-Generator',
        'title' => 'Wahrheit-oder-Pflicht-Generator – zufällige Fragen & Aufgaben',
        'description' => 'Erhalte zufällige Wahrheitsfragen und Pflichtaufgaben für Partys und Spieleabende. Familienfreundlich.',
        'faq' => [
            [
                'question' => 'Sind die Fragen familienfreundlich?',
                'answer' => 'Ja. Alle Fragen und Aufgaben eignen sich für Freunde und Familie.',
            ],
            [
                'question' => 'In welcher Sprache sind die Fragen und Aufgaben?',
                'answer' => 'Die Fragen und Aufgaben sind auf Englisch.',
            ],
        ],
        'labels' => [
            'truth' => 'Wahrheit',
            'dare' => 'Pflicht',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Zufälliger Zungenbrecher',
        'title' => 'Zufallsgenerator für Zungenbrecher',
        'description' => 'Erhalte einen zufälligen klassischen englischen Zungenbrecher, um die Aussprache zu üben oder Freunde herauszufordern.',
        'faq' => [
            [
                'question' => 'Wie verwende ich sie?',
                'answer' => 'Sprich jeden dreimal hintereinander, jedes Mal schneller. Sie eignen sich prima als Sprechübung und zum Aufwärmen vor Vorträgen.',
            ],
            [
                'question' => 'In welcher Sprache sind sie?',
                'answer' => 'Es sind klassische englische Zungenbrecher.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Zufälliger Sprichwort-Generator',
        'title' => 'Zufälliger Sprichwort-Generator – englische Sprichwörter',
        'description' => 'Erhalte ein zufälliges traditionelles englisches Sprichwort als Inspiration, Lebensweisheit oder Schreibanregung.',
        'faq' => [
            [
                'question' => 'Woher stammen die Sprichwörter?',
                'answer' => 'Es sind bekannte traditionelle englische Redensarten.',
            ],
            [
                'question' => 'Kann ich ein weiteres bekommen?',
                'answer' => 'Ja. Klicke auf „Generieren“, um ein neues Sprichwort zu erhalten.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Zufälliger Quizfragen-Generator',
        'title' => 'Zufällige Quizfragen mit Antworten',
        'description' => 'Erhalte zufällige Allgemeinwissen-Quizfragen mit Antworten für Quiz- und Spieleabende.',
        'faq' => [
            [
                'question' => 'Welche Themen werden abgedeckt?',
                'answer' => 'Wissenschaft, Geografie, Natur, der menschliche Körper, Zahlen und mehr.',
            ],
            [
                'question' => 'In welcher Sprache sind die Fragen?',
                'answer' => 'Die Fragen sind auf Englisch.',
            ],
        ],
        'labels' => [
            'question' => 'Frage',
            'answer' => 'Antwort',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Zufallswort-Generator',
        'title' => 'Zufallswort-Generator – Substantive, französische & spanische Wörter',
        'description' => 'Erhalte zufällige englische Substantive, Adjektive oder Verben oder französische und spanische Wörter mit ihrer Bedeutung.',
        'faq' => [
            [
                'question' => 'Wofür kann ich zufällige Wörter verwenden?',
                'answer' => 'Für Zeichenanregungen, Schreibideen, Wortspiele, Namen und zum Sprachenlernen.',
            ],
            [
                'question' => 'Haben die französischen und spanischen Wörter Übersetzungen?',
                'answer' => 'Ja. Bei jedem Wort steht die englische Bedeutung in Klammern.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Zufälliger japanischer Namensgenerator',
        'title' => 'Zufälliger japanischer Namensgenerator mit Kanji',
        'description' => 'Erhalte zufällige japanische Namen in Kanji mit ihrer Lesung in Romaji, basierend auf gängigen Familien- und Vornamen.',
        'faq' => [
            [
                'question' => 'Sind das echte japanische Namen?',
                'answer' => 'Ja. Sie kombinieren gängige japanische Familiennamen mit beliebten Vornamen.',
            ],
            [
                'question' => 'Warum steht der Familienname zuerst?',
                'answer' => 'Im Japanischen steht der Familienname vorne. Das Romaji in Klammern verwendet die im Englischen übliche Reihenfolge mit dem Vornamen zuerst.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Fantasy-Namensgenerator',
        'title' => 'Fantasy-Namensgenerator – Namen für Zwerge, Zauberer, Vampire & D&D',
        'description' => 'Erstelle Namen für Fantasy-Figuren: Elfen, Zwerge, Zauberer, Vampire, Drachenblütige, Tieflinge, Götter und mehr.',
        'faq' => [
            [
                'question' => 'Sind die Namen einzigartig?',
                'answer' => 'Sie werden aus Silben und Titeln zusammengesetzt, daher erhältst du viele neue Kombinationen.',
            ],
            [
                'question' => 'Darf ich sie in meinem Spiel oder Buch verwenden?',
                'answer' => 'Ja. Die Namen werden generiert, du kannst sie also beliebig verwenden.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Ortsnamen-Generator',
        'title' => 'Namensgenerator für Fantasy-Städte, Königreiche & Schulen',
        'description' => 'Erzeuge Namen für Städte, Königreiche, Wahrzeichen, Zauberschulen und Schulen sowie Ideen für Schauplätze von Geschichten.',
        'faq' => [
            [
                'question' => 'Was ist ein Schauplatz?',
                'answer' => 'Eine einzeilige Idee, wo eine Geschichte spielt, etwa eine schwebende Stadt, in der es seit hundert Jahren nicht geregnet hat.',
            ],
            [
                'question' => 'Darf ich die Namen in meinem Spiel oder Buch verwenden?',
                'answer' => 'Ja. Sie werden generiert, du kannst sie also beliebig verwenden.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Buchtitel-Generator',
        'title' => 'Buchtitel-Generator – Fantasy, Krimi, Liebesroman & Sci-Fi',
        'description' => 'Finde Ideen für Buchtitel für Fantasy, Krimis, Liebesromane, Science-Fiction und Thriller.',
        'faq' => [
            [
                'question' => 'Sind das Titel echter Bücher?',
                'answer' => 'Nein. Sie entstehen aus Vorlagen, ein kurzer Titel kann aber zufällig mit einem existierenden Buch übereinstimmen.',
            ],
            [
                'question' => 'Kann ich ein Genre wählen?',
                'answer' => 'Ja, oder wähle Beliebig für eine Mischung.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Halloween-Kostüm-Generator',
        'title' => 'Zufälliger Generator für Halloween-Kostümideen',
        'description' => 'Erhalte zufällige Ideen für Halloween-Kostüme für eine Person oder eine ganze Gruppe.',
        'faq' => [
            [
                'question' => 'Welche Art von Ideen gibt es?',
                'answer' => 'Eine besondere Note plus eine klassische Figur, etwa ein Disco-Vampir oder eine verschlafene Mumie.',
            ],
            [
                'question' => 'Gibt es auch Gruppenkostüme?',
                'answer' => 'Ja. Aktiviere Gruppenkostüm für Ideen für Freunde und Familien.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Zufallsgenerator für Sportarten',
        'title' => 'Zufälliger Sportarten-Generator',
        'description' => 'Wähle zufällige Sportarten für Spiele, den Sportunterricht, Zeichenideen oder um etwas Neues auszuprobieren.',
        'faq' => [
            [
                'question' => 'Wie viele Sportarten gibt es?',
                'answer' => 'Mehr als 60, von Bogenschießen bis Yoga.',
            ],
            [
                'question' => 'Kann ohne Wiederholungen gewählt werden?',
                'answer' => 'Ja. In einer Liste kommt keine Sportart doppelt vor.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Längen-Umrechner',
        'title' => 'Längen umrechnen: Meter, Fuß, Zoll, Meilen & mehr',
        'description' => 'Rechne metrische und imperiale Längen um: Millimeter, Zentimeter, Meter, Kilometer, Zoll, Fuß, Yards, Meilen und Seemeilen.',
        'faq' => [
            [
                'question' => 'Wie viele Zentimeter hat ein Zoll?',
                'answer' => 'Genau 2,54. Ein Zoll ist seit 1959 als 25,4 mm definiert.',
            ],
            [
                'question' => 'Kann ich Einheiten in einer Liste mischen?',
                'answer' => 'Ja. Schreibe eine Einheit hinter eine Zahl, etwa 6 ft oder 12 in, dann wird diese Zeile aus dieser Einheit umgerechnet.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und Zieleinheit',
        ],
    ],

    'weight-converter' => [
        'name' => 'Gewichts-Umrechner',
        'title' => 'Gewicht umrechnen: Kilogramm, Pfund, Unzen, Stones & mehr',
        'description' => 'Rechne Gewicht und Masse um zwischen Gramm, Kilogramm, Tonnen, Unzen, Pfund, Stones, US- und UK-Tons sowie Karat.',
        'faq' => [
            [
                'question' => 'Wie viele Pfund hat ein Kilogramm?',
                'answer' => 'Etwa 2,2046. Ein Pfund entspricht genau 0,45359237 kg.',
            ],
            [
                'question' => 'Was ist der Unterschied zwischen einer US-Tonne und einer britischen Tonne?',
                'answer' => 'Eine US-Tonne (Short Ton) hat 2.000 lb, etwa 907 kg. Eine britische Tonne (Long Ton) hat 2.240 lb, etwa 1.016 kg. Eine metrische Tonne hat 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und Zieleinheit',
        ],
    ],

    'volume-converter' => [
        'name' => 'Volumen-Umrechner',
        'title' => 'Volumen umrechnen: Liter, Gallonen, Cups, Flüssigunzen und mehr',
        'description' => 'Rechne Flüssigkeits- und Küchenmaße zwischen Millilitern, Litern, Kubikmetern, Teelöffeln, Esslöffeln, Cups, Pints, Quarts sowie US- und britischen Gallonen um.',
        'faq' => [
            [
                'question' => 'Sind US- und britische Gallonen gleich?',
                'answer' => 'Nein. Eine US-Gallone hat etwa 3,785 l, eine britische (imperiale) Gallone etwa 4,546 l. Auch Pints und Flüssigunzen unterscheiden sich, also wähle die richtige Einheit.',
            ],
            [
                'question' => 'Welcher Cup wird verwendet?',
                'answer' => 'Der US-Cup (US customary cup), 1/16 einer US-Gallone, etwa 236,6 ml.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und Zieleinheit',
        ],
    ],

    'area-converter' => [
        'name' => 'Flächen-Umrechner',
        'title' => 'Flächen umrechnen: Quadratmeter, Quadratfuß, Acres, Hektar und mehr',
        'description' => 'Rechne Flächen zwischen Quadratmillimetern, -zentimetern, -metern und -kilometern, Hektar, Quadratzoll, -fuß, -yards und -meilen sowie Acres um.',
        'faq' => [
            [
                'question' => 'Wie viele Quadratfuß hat ein Quadratmeter?',
                'answer' => 'Etwa 10,764.',
            ],
            [
                'question' => 'Wie groß ist ein Acre?',
                'answer' => '43.560 Quadratfuß, etwa 4.047 m² oder 0,405 Hektar.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und Zieleinheit',
        ],
    ],

    'time-converter' => [
        'name' => 'Zeit-Umrechner',
        'title' => 'Zeiteinheiten umrechnen: Sekunden, Minuten, Stunden, Tage, Jahre und mehr',
        'description' => 'Rechne Zeitspannen zwischen Nanosekunden, Millisekunden, Sekunden, Minuten, Stunden, Tagen, Wochen, Monaten, Jahren, Jahrzehnten und Jahrhunderten um.',
        'faq' => [
            [
                'question' => 'Wie lang ist hier ein Monat oder ein Jahr?',
                'answer' => 'Ein durchschnittliches gregorianisches Jahr mit 365,2425 Tagen und ein Monat als ein Zwölftel davon, also etwa 30,44 Tage. Für exakte Kalenderzeiträume nutze Tage.',
            ],
            [
                'question' => 'Kann ich einen Zeitstempel in ein Datum umwandeln?',
                'answer' => 'Dafür gibt es den Unix-Timestamp-Umrechner. Dieses Tool rechnet Zeitspannen um.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und Zieleinheit',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Temperatur-Umrechner',
        'title' => 'Temperatur umrechnen: Celsius, Fahrenheit, Kelvin und Rankine',
        'description' => 'Rechne Temperaturen zwischen Celsius, Fahrenheit, Kelvin und Rankine um.',
        'faq' => [
            [
                'question' => 'Wie lautet die Formel für Celsius in Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Zum Beispiel entsprechen 20 °C 68 °F.',
            ],
            [
                'question' => 'Kann ich negative Temperaturen umrechnen?',
                'answer' => 'Ja. Gib ein Minuszeichen ein, etwa -40. Bei -40 treffen sich die Celsius- und die Fahrenheit-Skala.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und die Zieleinheit',
        ],
    ],

    'speed-converter' => [
        'name' => 'Geschwindigkeit umrechnen',
        'title' => 'Geschwindigkeit umrechnen: km/h, mph, m/s, Knoten & Mach',
        'description' => 'Rechne Geschwindigkeiten zwischen Metern pro Sekunde, Kilometern pro Stunde, Meilen pro Stunde, Knoten, Fuß pro Sekunde und Mach um.',
        'faq' => [
            [
                'question' => 'Wie rechne ich km/h in mph um?',
                'answer' => 'Teile durch 1,609344. Zum Beispiel entsprechen 100 km/h etwa 62,14 mph.',
            ],
            [
                'question' => 'Welcher Geschwindigkeit entspricht hier Mach 1?',
                'answer' => '343 m/s, die Schallgeschwindigkeit in trockener Luft bei 20 °C. Der tatsächliche Wert hängt von Temperatur und Höhe ab.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und die Zieleinheit',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Speichergrößen umrechnen',
        'title' => 'Speichergrößen umrechnen: Bytes, KB, MB, GB, TB & GiB',
        'description' => 'Rechne Datei- und Festplattengrößen zwischen Bits, Bytes, Kilobytes, Megabytes, Gigabytes und Terabytes sowie den binären Einheiten KiB, MiB, GiB und TiB um.',
        'faq' => [
            [
                'question' => 'Warum zeigt meine 1-TB-Festplatte nur etwa 931 GB an?',
                'answer' => 'Festplattenhersteller verwenden dezimale Einheiten (1 TB = 10¹² Bytes), viele Systeme zeigen dagegen binäre Einheiten an (1 TiB = 2⁴⁰ Bytes). 1 TB sind etwa 0,909 TiB, angezeigt als „931 GB“.',
            ],
            [
                'question' => 'Was ist der Unterschied zwischen b und B?',
                'answer' => 'Ein kleines b steht für ein Bit, ein großes B für ein Byte, also 8 Bits. Netzwerkgeschwindigkeiten werden meist in Bits angegeben.',
            ],
        ],
        'labels' => [
            'invalid' => 'Keine Zahl: :value',
            'invalid_unit' => 'Unbekannte Einheit: :value',
            'unknown_unit' => 'Wähle die Ausgangs- und die Zieleinheit',
        ],
    ],

    'currency-converter' => [
        'name' => 'Währungsrechner',
        'title' => 'Währungsrechner: USD, EUR, GBP, JPY, VND & 60 Währungen',
        'description' => 'Rechne Geld zwischen 60 Währungen um, darunter US-Dollar, Euro, Pfund, Yen und Vietnamesischer Dong, mit täglich aktualisierten Wechselkursen.',
        'faq' => [
            [
                'question' => 'Wie oft werden die Wechselkurse aktualisiert?',
                'answer' => 'Einmal am Tag. Es sind Mittelkurse zwischen An- und Verkaufspreis, daher kann deine Bank oder Karte einen etwas anderen Kurs verwenden.',
            ],
            [
                'question' => 'Kann ich eine Umrechnung teilen?',
                'answer' => 'Ja. Die Seitenadresse enthält Betrag und Währungen, sodass du sie als Lesezeichen speichern oder den Link senden kannst.',
            ],
        ],
        'labels' => [
            'amount' => 'Betrag',
            'rate_updated' => 'Mittelkurs · aktualisiert :date',
            'common_amounts' => 'Gängige Beträge',
            'other_currencies' => 'In anderen Währungen',
            'invalid' => 'Kein Betrag: :value',
            'rates_unavailable' => 'Die Wechselkurse konnten nicht geladen werden. Prüfe deine Verbindung und versuche es erneut.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy-Gebührenrechner',
        'title' => 'Etsy-Gebührenrechner – Etsy-Gebühren, Gewinn & Break-even-Preis',
        'description' => 'Berechne die Etsy-Gebühren für Einstellen, Transaktion, Zahlungsabwicklung und Offsite Ads und sieh bei jedem Verkauf deinen Gewinn und deine Marge.',
        'faq' => [
            [
                'question' => 'Welche Gebühren erhebt Etsy pro Verkauf?',
                'answer' => 'Eine Einstellgebühr von 0,20 $, eine Transaktionsgebühr von 6,5 % auf Artikelpreis plus Versand und eine Gebühr für die Zahlungsabwicklung, die in den USA 3 % + 0,25 $ beträgt. Offsite Ads kommen mit 12 % oder 15 % hinzu, wenn eine Anzeige den Verkauf bringt.',
            ],
            [
                'question' => 'Was soll ich als Kosten eingeben?',
                'answer' => 'Alles, was dich der Artikel kostet: Material, Verpackung und das Porto, das du bezahlst. Lass Versand oder Kosten bei 0, wenn sie nicht anfallen.',
            ],
            [
                'question' => 'Was ist der Break-even-Preis?',
                'answer' => 'Der niedrigste Artikelpreis, bei dem der Verkauf alle Etsy-Gebühren und deine Kosten deckt, sodass dein Gewinn null beträgt.',
            ],
            [
                'question' => 'Sind die Gebühren immer exakt?',
                'answer' => 'Sie folgen den veröffentlichten Standardsätzen von Etsy. In manchen Ländern kommen eine regulatorische Betriebsgebühr oder eine Währungsumrechnungsgebühr hinzu, und die Umsatzsteuer ist nicht enthalten. Prüfe daher den endgültigen Betrag in deinem Etsy-Zahlungskonto.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelpreis',
            'shipping' => 'Berechneter Versand',
            'costs' => 'Deine Kosten',
        ],
        'labels' => [
            'order_total' => 'Bestellsumme',
            'total_fees' => 'Gesamtgebühren',
            'of_order' => ':percent der Bestellung',
            'costs' => 'Deine Kosten',
            'profit' => 'Gewinn',
            'margin' => 'Marge',
            'break_even' => 'Break-even-Preis',
            'break_even_hint' => 'Niedrigster Preis ohne Verlust',
            'listing_fee' => 'Einstellgebühr',
            'transaction_fee' => 'Transaktionsgebühr',
            'processing_fee' => 'Zahlungsabwicklung',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify-Gebührenrechner',
        'title' => 'Shopify-Gebührenrechner – Transaktionsgebühren & Gewinn pro Bestellung',
        'description' => 'Berechne die Kartengebühren von Shopify Payments und die Transaktionsgebühren für Drittanbieter bei den Tarifen Basic, Grow und Advanced und sieh deinen Gewinn pro Bestellung.',
        'faq' => [
            [
                'question' => 'Wie viel behält Shopify pro Verkauf ein?',
                'answer' => 'Mit Shopify Payments in den USA kosten Online-Kartenzahlungen bei Basic 2,9 % + 0,30 $, bei Grow 2,7 % + 0,30 $ und bei Advanced 2,5 % + 0,30 $.',
            ],
            [
                'question' => 'Was ist die Transaktionsgebühr für Drittanbieter?',
                'answer' => 'Wenn du einen anderen Zahlungsanbieter wie PayPal nutzt, berechnet Shopify bei Basic 2 %, bei Grow 1 % und bei Advanced 0,6 % zusätzlich zur eigenen Gebühr des Anbieters.',
            ],
            [
                'question' => 'Ist der monatliche Tarifpreis enthalten?',
                'answer' => 'Nein. Der Rechner zeigt die Gebühren pro Bestellung. Teile deinen monatlichen Tarifpreis durch die Anzahl deiner Bestellungen, um die Kosten pro Bestellung zu sehen.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelpreis',
            'shipping' => 'Berechneter Versand',
            'costs' => 'Deine Kosten',
        ],
        'labels' => [
            'order_total' => 'Bestellsumme',
            'total_fees' => 'Gesamtgebühren',
            'of_order' => ':percent der Bestellung',
            'costs' => 'Deine Kosten',
            'profit' => 'Gewinn',
            'margin' => 'Marge',
            'break_even' => 'Break-even-Preis',
            'break_even_hint' => 'Niedrigster Preis ohne Verlust',
            'card_fee' => 'Kartengebühr',
            'third_party_fee' => 'Gebühr von Drittanbietern',
            'paypal_fee' => 'PayPal-Gebühr',
            'gateway_note' => 'Die eigenen Gebühren deines Zahlungsanbieters sind nicht enthalten.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay-Gebührenrechner',
        'title' => 'eBay-Gebührenrechner - Verkaufsprovision & Gewinn',
        'description' => 'Berechne die eBay-Verkaufsprovision, die Gebühr pro Bestellung und die Kosten für Promoted Listings und sieh deinen Gewinn und den Break-even-Preis.',
        'faq' => [
            [
                'question' => 'Wie hoch ist die eBay-Verkaufsprovision?',
                'answer' => 'Für die meisten Kategorien in den USA beträgt sie 13,6 % des vom Käufer gezahlten Gesamtbetrags bis 7.500 $ und darüber 2,35 %. Einige Kategorien haben andere Sätze, deshalb kannst du den Satz ändern.',
            ],
            [
                'question' => 'Was ist die Gebühr pro Bestellung?',
                'answer' => '0,30 $ bei Bestellungen bis 10 $ und 0,40 $ bei größeren Bestellungen.',
            ],
            [
                'question' => 'Wie werden Promoted Listings berechnet?',
                'answer' => 'Gib deinen Werbesatz ein. Der Rechner berechnet ihn auf den Bestellwert, so wird auch ein beworbener Verkauf abgerechnet.',
            ],
            [
                'question' => 'Ist die Umsatzsteuer enthalten?',
                'answer' => 'Nein. eBay erhebt die Verkaufsprovision auch auf die eingezogene Umsatzsteuer, daher kann deine tatsächliche Gebühr etwas höher ausfallen.',
            ],
        ],
        'fields' => [
            'price' => 'Artikelpreis',
            'shipping' => 'Berechneter Versand',
            'costs' => 'Deine Kosten',
        ],
        'labels' => [
            'order_total' => 'Bestellwert',
            'total_fees' => 'Gesamtgebühren',
            'of_order' => ':percent der Bestellung',
            'costs' => 'Deine Kosten',
            'profit' => 'Gewinn',
            'margin' => 'Marge',
            'break_even' => 'Break-even-Preis',
            'break_even_hint' => 'Niedrigster Preis ohne Verlust',
            'final_value_fee' => 'Verkaufsprovision',
            'per_order_fee' => 'Gebühr pro Bestellung',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal-Gebührenrechner',
        'title' => 'PayPal-Gebührenrechner - Gebühren & wie viel du verlangen musst',
        'description' => 'Sieh, wie viel PayPal von einer Zahlung abzieht oder welchen Betrag du anfordern musst, um nach Gebühren genau einen bestimmten Betrag zu erhalten.',
        'faq' => [
            [
                'question' => 'Wie viel berechnet PayPal?',
                'answer' => 'In den USA kosten PayPal-Checkout-Zahlungen 3,49 % + 0,49 $, Kartenzahlungen 2,99 % + 0,49 $ und Zahlungen für Waren und Dienstleistungen 2,99 %. Internationale Zahlungen kosten zusätzlich 1,5 %.',
            ],
            [
                'question' => 'Wie erhalte ich einen genauen Betrag?',
                'answer' => 'Wähle „Anzufordernder Betrag“ und gib ein, was du erhalten möchtest. Der Rechner ermittelt den Betrag, den du verlangen musst, damit nach Abzug der Gebühren genau dieser Betrag bei dir ankommt.',
            ],
            [
                'question' => 'Welche Zahlungsart sollte ich wählen?',
                'answer' => 'PayPal Checkout für Zahlungen über einen PayPal-Button auf deiner Website, Kartenzahlung für Karten, die über PayPal bezahlt werden, und Waren und Dienstleistungen für Zahlungen, die dir von einem PayPal-Konto gesendet werden.',
            ],
        ],
        'fields' => [
            'amount' => 'Zahlungsbetrag',
            'target' => 'Betrag, den du erhalten möchtest',
        ],
        'labels' => [
            'payment' => 'Zahlung',
            'fee' => 'PayPal-Gebühr',
            'you_receive' => 'Du erhältst',
            'request' => 'Anzufordernder Betrag',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Gewinnmargen-Rechner',
        'title' => 'Gewinnmargen-Rechner - Marge, Aufschlag & Verkaufspreis',
        'description' => 'Berechne Gewinn, Marge und Aufschlag aus Kosten und Preis oder ermittle den Verkaufspreis für eine Zielmarge oder einen Zielaufschlag.',
        'faq' => [
            [
                'question' => 'Was ist der Unterschied zwischen Marge und Aufschlag?',
                'answer' => 'Die Marge ist der Gewinn als Anteil am Verkaufspreis. Der Aufschlag ist der Gewinn als Anteil an den Kosten. Ein Artikel für 40 $, der für 100 $ verkauft wird, hat eine Marge von 60 % und einen Aufschlag von 150 %.',
            ],
            [
                'question' => 'Wie finde ich den Preis für eine Zielmarge?',
                'answer' => 'Wähle „Preis aus Marge“ und gib die Kosten und die gewünschte Marge ein. Der Preis ergibt sich aus Kosten ÷ (1 − Marge).',
            ],
            [
                'question' => 'Warum kann die Marge nicht 100 % betragen?',
                'answer' => 'Eine Marge von 100 % bedeutet, dass der Artikel nichts kostet. Mit echten Kosten lässt sich sie daher durch keinen Preis erreichen.',
            ],
        ],
        'fields' => [
            'cost' => 'Kosten',
            'price' => 'Verkaufspreis',
            'margin' => 'Zielmarge',
            'markup' => 'Zielaufschlag',
        ],
        'labels' => [
            'margin_too_high' => 'Die Marge muss unter 100 % liegen',
            'cost' => 'Kosten',
            'price' => 'Preis',
            'profit' => 'Gewinn',
            'margin' => 'Marge',
            'markup' => 'Aufschlag',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kreditrechner',
        'title' => 'Kreditrechner - Monatsrate, Zinsen & Laufzeit',
        'description' => 'Berechnen Sie die monatliche Rate, die Gesamtzinsen und die Gesamtkosten eines Kredits und sehen Sie, wie Sonderzahlungen die Laufzeit verkürzen.',
        'faq' => [
            [
                'question' => 'Wie wird die monatliche Rate berechnet?',
                'answer' => 'Es wird die Standardformel für Annuitäten verwendet: Rate = P × r ÷ (1 − (1 + r)^−n). Dabei ist P der Kreditbetrag, r der monatliche Zinssatz (Jahreszins ÷ 12) und n die Anzahl der Monate.',
            ],
            [
                'question' => 'Was bewirkt eine zusätzliche monatliche Zahlung?',
                'answer' => 'Jeder zusätzliche Betrag fließt direkt in die Tilgung, sodass monatlich weniger Zinsen anfallen. Der Kredit ist früher abbezahlt und kostet insgesamt weniger.',
            ],
            [
                'question' => 'Sind Gebühren, Versicherungen oder Steuern enthalten?',
                'answer' => 'Nein. Berücksichtigt werden Tilgung und Zinsen bei einem festen Zinssatz. Kreditgebühren, Versicherungen oder Grundsteuer müssen Sie separat hinzurechnen.',
            ],
            [
                'question' => 'Was passiert bei einem Zinssatz von 0 %?',
                'answer' => 'Der Kreditbetrag wird einfach durch die Anzahl der Monate geteilt, und es fallen keine Zinsen an.',
            ],
        ],
        'fields' => [
            'amount' => 'Kreditbetrag',
            'rate' => 'Jährlicher Zinssatz',
            'term_years' => 'Kreditlaufzeit (Jahre)',
            'term_months' => 'Kreditlaufzeit (Monate)',
            'extra' => 'Zusätzliche monatliche Zahlung',
        ],
        'labels' => [
            'term_required' => 'Geben Sie eine Kreditlaufzeit von mindestens 1 Monat ein',
            'term_too_long' => 'Die Kreditlaufzeit darf höchstens 100 Jahre betragen',
            'monthly_payment' => 'Monatliche Rate',
            'includes_extra' => 'Inklusive :amount Sonderzahlung',
            'total_interest' => 'Gesamtzinsen',
            'of_total' => ':percent der Gesamtzahlung',
            'interest_saved' => ':amount weniger Zinsen',
            'total_paid' => 'Gesamtzahlung',
            'payoff_time' => 'Laufzeit bis zur Tilgung',
            'payments' => ':count monatliche Zahlungen',
            'time_saved' => ':time früher',
            'principal' => 'Kreditbetrag',
            'interest' => 'Zinsen',
            'note' => 'Es wird von einem festen Zinssatz, monatlichen Zahlungen und keinen Gebühren ausgegangen.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Hypothekenrechner',
        'title' => 'Hypothekenrechner - Monatliche Rate mit Steuern & Versicherung',
        'description' => 'Berechnen Sie Ihre monatliche Hypothekenrate aus Kaufpreis, Anzahlung, Zinssatz und Laufzeit, einschließlich Grundsteuer, Versicherung und Hausgeld (HOA).',
        'faq' => [
            [
                'question' => 'Was ist in der monatlichen Rate enthalten?',
                'answer' => 'Tilgung und Zinsen des Darlehens, dazu ein Zwölftel der jährlichen Grundsteuer und der Gebäudeversicherung sowie ein eventuelles monatliches Hausgeld (HOA).',
            ],
            [
                'question' => 'Wie viel Anzahlung brauche ich?',
                'answer' => 'Das hängt vom Kreditgeber und der Darlehensart ab. 20 % sind üblich, weil dann meist keine private Hypothekenversicherung (PMI) nötig ist, aber viele Darlehen akzeptieren weniger.',
            ],
            [
                'question' => 'Ist PMI enthalten?',
                'answer' => 'Nein. Liegt Ihre Anzahlung unter 20 %, kann Ihr Kreditgeber PMI verlangen. Tragen Sie die jährlichen Kosten dafür im Feld für die Gebäudeversicherung ein, um sie einzurechnen.',
            ],
            [
                'question' => 'Funktioniert der Rechner auch für Hypotheken mit variablem Zinssatz?',
                'answer' => 'Er geht von einem festen Zinssatz über die gesamte Laufzeit aus. Bei einer Hypothek mit variablem Zinssatz zeigt er nur die Rate für den aktuellen Zinssatz.',
            ],
        ],
        'fields' => [
            'price' => 'Kaufpreis der Immobilie',
            'down_payment' => 'Anzahlung',
            'rate' => 'Jährlicher Zinssatz',
            'term_years' => 'Darlehenslaufzeit (Jahre)',
            'property_tax' => 'Grundsteuer pro Jahr',
            'insurance' => 'Gebäudeversicherung pro Jahr',
            'hoa' => 'Hausgeld (HOA) pro Monat',
        ],
        'labels' => [
            'down_payment_too_high' => 'Die Anzahlung darf höchstens 100 % betragen',
            'term_required' => 'Geben Sie eine Darlehenslaufzeit von mindestens 1 Jahr ein',
            'monthly_payment' => 'Monatliche Rate',
            'principal_interest' => 'Tilgung & Zinsen',
            'of_payment' => ':percent der Rate',
            'loan_amount' => 'Darlehensbetrag',
            'down_payment_amount' => ':amount Anzahlung',
            'total_interest' => 'Gesamtzinsen',
            'over_term' => 'Über :count monatliche Raten',
            'property_tax' => 'Grundsteuer',
            'insurance' => 'Gebäudeversicherung',
            'hoa' => 'Hausgeld (HOA)',
            'taxes_fees' => 'Steuern, Versicherung & Hausgeld',
            'note' => 'Es wird ein fester Zinssatz angenommen. PMI und Abschlusskosten sind nicht enthalten.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Zinseszinsrechner',
        'title' => 'Zinseszinsrechner - Wachstum von Sparguthaben & Geldanlagen',
        'description' => 'Sehen Sie, wie ein Startbetrag und monatliche Einzahlungen durch Zinseszins wachsen, bei jährlicher, vierteljährlicher, monatlicher oder täglicher Verzinsung.',
        'faq' => [
            [
                'question' => 'Was ist Zinseszins?',
                'answer' => 'Zinsen, die Ihrem Guthaben gutgeschrieben werden und dann selbst wieder Zinsen bringen. Mit der Zeit wachsen die Zinsen auf Zinsen schneller als die Einzahlungen.',
            ],
            [
                'question' => 'Was ändert die Zinsperiode?',
                'answer' => 'Wie oft Zinsen gutgeschrieben werden. Je häufiger, desto mehr verdienen Sie beim gleichen Zinssatz: 7 % bei monatlicher Verzinsung entsprechen effektiv 7,23 % pro Jahr.',
            ],
            [
                'question' => 'Wann werden Einzahlungen gutgeschrieben?',
                'answer' => 'Am Ende jedes Monats. Jede Einzahlung wird dann für die verbleibenden Monate verzinst.',
            ],
            [
                'question' => 'Sind Steuern oder Inflation berücksichtigt?',
                'answer' => 'Nein. Das Ergebnis ist das Guthaben vor Steuern, Gebühren und Inflation.',
            ],
        ],
        'fields' => [
            'principal' => 'Startkapital',
            'contribution' => 'Monatliche Sparrate',
            'rate' => 'Jährlicher Zinssatz',
            'years' => 'Jahre',
        ],
        'labels' => [
            'years_too_long' => 'Geben Sie höchstens 100 Jahre ein',
            'final_balance' => 'Endguthaben',
            'interest_earned' => 'Erzielte Zinsen',
            'of_balance' => ':percent des Endguthabens',
            'total_contributions' => 'Einzahlungen gesamt',
            'effective_rate' => 'Effektiver Jahreszins',
            'effective_rate_hint' => 'Zinssatz inklusive Zinseszins',
            'principal' => 'Startkapital',
            'contributions' => 'Monatliche Einzahlungen',
            'interest' => 'Zinsen',
            'note' => 'Einzahlungen werden jeweils am Monatsende gutgeschrieben. Steuern, Gebühren und Inflation sind nicht berücksichtigt.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Sparziel-Rechner',
        'title' => 'Sparziel-Rechner - Wie viel monatlich sparen?',
        'description' => 'Finden Sie heraus, wie viel Sie monatlich sparen müssen, um ein Sparziel bis zu einem Stichtag zu erreichen – unter Berücksichtigung Ihres vorhandenen Guthabens und der Zinsen darauf.',
        'faq' => [
            [
                'question' => 'Wie wird die monatliche Sparrate berechnet?',
                'answer' => 'Ihr aktuelles Erspartes wächst bis zum Stichtag mit Zinsen. Der Rechner ermittelt die gleichbleibende monatliche Sparrate, die den Rest des Ziels abdeckt, einschließlich der Zinsen auf diese Einzahlungen.',
            ],
            [
                'question' => 'Was ist, wenn es keine Zinsen gibt?',
                'answer' => 'Geben Sie 0 % ein. Die monatliche Sparrate ist dann der noch benötigte Betrag geteilt durch die Anzahl der Monate.',
            ],
            [
                'question' => 'Warum beträgt die monatliche Sparrate 0?',
                'answer' => 'Ihr aktuelles Erspartes erreicht das Ziel mit den erzielten Zinsen von allein, daher sind keine Einzahlungen nötig.',
            ],
        ],
        'fields' => [
            'goal' => 'Sparziel',
            'current' => 'Aktuelles Erspartes',
            'rate' => 'Jährlicher Zinssatz',
            'years' => 'Jahre bis zum Sparziel',
        ],
        'labels' => [
            'years_required' => 'Geben Sie mindestens 1 Jahr ein',
            'years_too_long' => 'Geben Sie höchstens 100 Jahre ein',
            'monthly_deposit' => 'Monatliche Sparrate',
            'for_months' => 'Für :count Monate',
            'total_deposits' => 'Einzahlungen gesamt',
            'interest_earned' => 'Erzielte Zinsen',
            'final_balance' => 'Endguthaben',
            'reached_without_deposits' => 'Ihr aktuelles Erspartes erreicht das Ziel von allein',
            'current' => 'Aktuelles Erspartes',
            'deposits' => 'Monatliche Einzahlungen',
            'interest' => 'Zinsen',
            'note' => 'Die Zinsen werden monatlich aufgezinst, und die Einzahlungen erfolgen jeweils am Ende des Monats.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI-Rechner',
        'title' => 'ROI-Rechner – Rendite (Return on Investment) & annualisierter ROI',
        'description' => 'Berechne die Rendite, den Gewinn oder Verlust und den annualisierten ROI aus dem investierten Betrag, dem zurückerhaltenen Betrag und der Haltedauer.',
        'faq' => [
            [
                'question' => 'Wie wird der ROI berechnet?',
                'answer' => 'ROI = (zurückerhaltener Betrag − investierter Betrag) ÷ investierter Betrag. Eine Investition von 10.000, die 15.000 zurückbringt, hat einen ROI von 50 %.',
            ],
            [
                'question' => 'Was ist der annualisierte ROI?',
                'answer' => 'Die jährliche Wachstumsrate, die zum gleichen Ergebnis führt, auch CAGR genannt: (zurückerhalten ÷ investiert)^(1 ÷ Jahre) − 1. Damit lassen sich Investments mit unterschiedlicher Haltedauer vergleichen.',
            ],
            [
                'question' => 'Kann der ROI negativ sein?',
                'answer' => 'Ja. Wenn du weniger zurückerhältst, als du eingezahlt hast, ist der ROI negativ und zeigt den Anteil, den du verloren hast.',
            ],
        ],
        'fields' => [
            'invested' => 'Investierter Betrag',
            'returned' => 'Zurückerhaltener Betrag',
            'years' => 'Haltedauer in Jahren',
        ],
        'labels' => [
            'invested_required' => 'Gib den investierten Betrag ein',
            'roi' => 'ROI',
            'gain' => 'Gewinn',
            'annualized_roi' => 'Annualisierter ROI',
            'annualized_hint' => 'Gib die Haltedauer in Jahren ein, um ihn zu sehen',
            'multiple' => 'Kapitalmultiplikator',
            'returned' => 'Zurückerhaltener Betrag',
            'invested' => 'Investierter Betrag',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Virtuelles Klavier',
        'title' => 'Virtuelles Klavier - Online Klavier spielen mit der Tastatur',
        'description' => 'Spiele Klavier im Browser mit Maus, Touchscreen, Computertastatur oder MIDI-Keyboard und sieh den Namen jeder Note und jedes Akkords, den du spielst.',
        'faq' => [
            [
                'question' => 'Welche Computertasten spielen welche Klaviertasten?',
                'answer' => 'A, S, D, F, G, H, J, K, L und ; spielen die weißen Tasten, W, E, T, Y, U, O und P die schwarzen Tasten. Mit Z und X wechselst du eine Oktave nach unten bzw. oben.',
            ],
            [
                'question' => 'Warum erklingen manche Akkorde auf meiner Computertastatur nicht?',
                'answer' => 'Viele Computertastaturen können bestimmte Kombinationen von drei oder mehr gleichzeitig gedrückten Tasten nicht erkennen. Per Touch oder mit einem MIDI-Keyboard gibt es diese Einschränkung nicht.',
            ],
            [
                'question' => 'Kann ich ein echtes E-Piano anschließen?',
                'answer' => 'Ja, wenn es USB- oder Bluetooth-MIDI hat und dein Browser Web MIDI unterstützt, wie Chrome, Edge und Firefox. Die Schaltfläche zum Verbinden wird ausgeblendet, wenn der Browser es nicht unterstützt.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviertastatur',
            'playing' => 'Du spielst',
            'octave' => 'Computertasten beginnen bei',
            'octave_down' => 'Eine Oktave tiefer',
            'octave_up' => 'Eine Oktave höher',
            'connect_midi' => 'MIDI-Keyboard verbinden',
            'midi_connected' => 'Verbunden: :name',
            'midi_none' => 'Kein MIDI-Keyboard gefunden. Schließe eines an, dann verbindet es sich automatisch.',
            'midi_denied' => 'Der Browser hat den MIDI-Zugriff blockiert. Erlaube ihn in den Website-Einstellungen und versuche es erneut.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Klavier-Akkordfinder',
        'title' => 'Klavier-Akkordfinder - Akkorde, Noten & Umkehrungen',
        'description' => 'Sieh, aus welchen Klaviertasten jeder Akkord besteht. Wähle Grundton, Akkordtyp und Umkehrung und erhalte die Noten, das Akkordsymbol und den Klang.',
        'faq' => [
            [
                'question' => 'Was ist eine Umkehrung?',
                'answer' => 'Derselbe Akkord mit einem anderen Ton als tiefstem Ton. C-Dur ist in Grundstellung C–E–G, in der ersten Umkehrung E–G–C und in der zweiten Umkehrung G–C–E.',
            ],
            [
                'question' => 'Was bedeutet der Schrägstrich in C/E?',
                'answer' => 'Der Buchstabe nach dem Schrägstrich ist der tiefste Ton. C/E ist ein C-Dur-Akkord mit E als Basston, also seine erste Umkehrung.',
            ],
            [
                'question' => 'Warum heißt eine schwarze Taste in einem Akkord Des und in einem anderen Cis?',
                'answer' => 'Es ist dieselbe Taste. Der Name hängt vom Akkord ab, weil jeder Akkordton seinen eigenen Buchstaben bekommt. Der Finder wählt den Grundton-Namen mit den wenigsten Vorzeichen.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviertastatur',
            'inversion_missing' => 'Dieser Akkord hat hier keine dritte Umkehrung, daher wird die zweite Umkehrung angezeigt.',
            'play_chord' => 'Akkord abspielen',
            'play_notes' => 'Ton für Ton',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Klavier-Tonleiterfinder',
        'title' => 'Klavier-Tonleiterfinder - Tonleitern, Noten & Fingersatz',
        'description' => 'Sieh Tasten, Noten und Fingersätze von Dur-, Moll-, Pentatonik-, Blues- und Kirchentonleitern auf dem Klavier und höre dir jede an.',
        'faq' => [
            [
                'question' => 'Was bedeuten die Fingernummern?',
                'answer' => 'Beide Hände zählen vom Daumen aus: 1 ist der Daumen, 2 der Zeigefinger, 3 der Mittelfinger, 4 der Ringfinger und 5 der kleine Finger.',
            ],
            [
                'question' => 'Ist das der einzig richtige Fingersatz?',
                'answer' => 'Nein. Es ist ein weit verbreiteter Fingersatz für eine Oktave aufwärts; spiele ihn rückwärts, um abwärts zu spielen. Lehrer und Bücher unterscheiden sich bei manchen Tonleitern, und bei längeren Läufen ändert sich der Finger auf dem obersten Ton.',
            ],
            [
                'question' => 'Was ist der Unterschied zwischen den Molltonleitern?',
                'answer' => 'Natürlich Moll verwendet die Töne der Vorzeichen. Harmonisch Moll erhöht die 7. Stufe. Melodisch Moll erhöht die 6. und 7. Stufe; traditionell wird sie so aufwärts und abwärts als natürlich Moll gespielt. Hier wird sie in beide Richtungen gleich gespielt.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviertastatur',
            'notes' => 'Noten',
            'degrees' => 'Stufen',
            'finger_numbers' => '1 ist der Daumen und 5 der kleine Finger.',
            'no_fingering' => 'Der Fingersatz wird für die Dur-Tonleiter, die natürliche Moll-Tonleiter und die harmonische Moll-Tonleiter angezeigt.',
            'play_scale' => 'Tonleiter abspielen',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Klavier-Notentrainer',
        'title' => 'Klavier-Notentrainer – Notenlesen üben',
        'description' => 'Lerne, Klaviernoten zu lesen. Sieh dir eine Note im Violin- oder Bassschlüssel an, drücke die passende Taste und verfolge deine Trefferquote und deine Serie.',
        'faq' => [
            [
                'question' => 'Wie wird die Punktzahl berechnet?',
                'answer' => 'Nur dein erster Versuch bei jeder Note zählt. Das Nutzen eines Hinweises zählt als Fehler, und das Überspringen einer Note ändert die Punktzahl nicht.',
            ],
            [
                'question' => 'Spielt die Oktave eine Rolle?',
                'answer' => 'Ja. Jede Stelle im Notensystem entspricht genau einer Taste, daher wird der richtige Buchstabe in einer anderen Oktave als falsch gewertet. Jedes C auf der Tastatur ist beschriftet, damit du dich besser orientieren kannst.',
            ],
            [
                'question' => 'Kann ich auf meinem eigenen Klavier antworten?',
                'answer' => 'Ja, mit einem über MIDI verbundenen Digitalpiano in einem Browser, der dies unterstützt, etwa Chrome, Edge oder Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klaviertastatur',
            'staff' => 'Notensystem mit einer Note zum Lesen',
            'prompt' => 'Welche Taste ist diese Note?',
            'correct_answer' => 'Richtig, es ist :note',
            'wrong_answer' => 'Das war :note. Versuche es noch einmal.',
            'score' => 'Erster Versuch',
            'accuracy' => 'Trefferquote',
            'streak' => 'Serie',
            'best_streak' => 'Beste Serie',
            'hint' => 'Taste anzeigen',
            'skip' => 'Überspringen',
            'reset' => 'Neu starten',
            'connect_midi' => 'MIDI-Keyboard verbinden',
            'midi_connected' => 'Verbunden: :name',
            'midi_none' => 'Kein MIDI-Keyboard gefunden. Schließe eines an, dann verbindet es sich automatisch.',
            'midi_denied' => 'Der Browser hat den MIDI-Zugriff blockiert. Erlaube ihn in den Website-Einstellungen und versuche es erneut.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Online-Metronom – Kostenloser BPM-Klick mit Tap-Tempo',
        'description' => 'Halte mit einem Online-Metronom von 30 bis 250 BPM den Takt, mit betontem ersten Schlag, Unterteilungen und Tap-Tempo.',
        'faq' => [
            [
                'question' => 'Was bedeutet BPM?',
                'answer' => 'Beats per Minute, also Schläge pro Minute. Bei 60 BPM gibt es jede Sekunde einen Schlag, bei 120 BPM zwei.',
            ],
            [
                'question' => 'Wie finde ich das Tempo eines Songs heraus?',
                'answer' => 'Drücke bei jedem Schlag auf Tap. Nach ein paar Taps zeigt das Metronom das durchschnittliche Tempo an. Warte zwei Sekunden, um neu zu beginnen.',
            ],
            [
                'question' => 'In welchem Tempo sollte ich üben?',
                'answer' => 'Beginne mit einem Tempo, bei dem du keine Fehler machst, auch wenn es langsam wirkt. Erhöhe es um 2 bis 5 BPM, sobald du die Passage mehrmals hintereinander sauber spielen kannst.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM langsamer',
            'faster' => '1 BPM schneller',
            'start' => 'Start',
            'stop' => 'Stopp',
            'tap' => 'Tap-Tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Prozentrechner',
        'title' => 'Prozentrechner - Prozentwert, Aufschlag & Rabatt',
        'description' => 'Berechne den Prozentwert einer Zahl, wie viel Prozent eine Zahl von einer anderen ist, eine prozentuale Veränderung oder einen Preis nach Rabatt oder Aufschlag.',
        'faq' => [
            [
                'question' => 'Wie berechne ich den Prozentwert einer Zahl?',
                'answer' => 'Multipliziere die Zahl mit dem Prozentsatz und teile durch 100. 20 % von 150 sind 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Wie berechne ich eine prozentuale Erhöhung?',
                'answer' => 'Ziehe die alte Zahl von der neuen ab, teile durch die alte Zahl und multipliziere mit 100. Von 80 auf 100 sind es (100 − 80) ÷ 80 × 100 = 25 %.',
            ],
            [
                'question' => 'Warum führt eine Erhöhung um 20 % gefolgt von einer Senkung um 20 % nicht zum Ausgangswert zurück?',
                'answer' => 'Jeder Prozentsatz bezieht sich auf eine andere Zahl. 100 plus 20 % sind 120, und 20 % von 120 sind 24, also landest du bei 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Prozentsatz',
            'number' => 'Zahl',
            'part' => 'Teil',
            'whole' => 'Ganzes',
            'from_value' => 'Alter Wert',
            'to_value' => 'Neuer Wert',
        ],
        'labels' => [
            'result' => 'Ergebnis',
            'remaining' => 'Rest',
            'increase' => 'Erhöhung',
            'decrease' => 'Verringerung',
            'difference' => 'Differenz',
            'added' => 'Hinzugefügt',
            'saved' => 'Abgezogen',
            'percent' => 'Prozentsatz',
            'number' => 'Zahl',
            'part' => 'Teil',
            'whole' => 'Ganzes',
            'from_value' => 'Alter Wert',
            'to_value' => 'Neuer Wert',
            'formula' => 'Formel',
            'whole_required' => 'Das Ganze darf nicht 0 sein',
            'from_required' => 'Der alte Wert darf nicht 0 sein',
        ],
    ],

    'age-calculator' => [
        'name' => 'Altersrechner',
        'title' => 'Altersrechner - Genaues Alter in Jahren, Monaten & Tagen',
        'description' => 'Ermittle dein genaues Alter in Jahren, Monaten und Tagen anhand deines Geburtsdatums, dazu die insgesamt gelebten Tage und die Zeit bis zum nächsten Geburtstag.',
        'faq' => [
            [
                'question' => 'Wie wird das Alter berechnet?',
                'answer' => 'Es werden die vollen Jahre seit dem Geburtsdatum gezählt, dann die vollen Monate und schließlich die übrigen Tage. Schaltjahre und die unterschiedlichen Monatslängen werden berücksichtigt.',
            ],
            [
                'question' => 'Kann ich mein Alter an einem anderen Datum berechnen?',
                'answer' => 'Ja. Ändere das zweite Datum auf einen beliebigen Tag nach dem Geburtsdatum, in der Vergangenheit oder Zukunft.',
            ],
            [
                'question' => 'Was ist, wenn ich am 29. Februar geboren bin?',
                'answer' => 'In Jahren ohne 29. Februar zählt dieser Rechner deinen Geburtstag am 28. Februar.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Geburtsdatum',
            'on_date' => 'Alter am folgenden Datum',
        ],
        'labels' => [
            'age' => 'Alter',
            'next_birthday' => 'Zeit bis zum nächsten Geburtstag',
            'born_on' => 'Geboren am',
            'total_months' => 'Monate insgesamt',
            'total_weeks' => 'Wochen insgesamt',
            'total_days' => 'Tage insgesamt',
            'total_hours' => 'Stunden insgesamt',
            'next_age' => 'Alter am nächsten Geburtstag',
            'date_required' => 'Gib beide Daten ein',
            'birth_after' => 'Das Geburtsdatum muss vor dem anderen Datum liegen',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI-Rechner',
        'title' => 'BMI-Rechner - Body-Mass-Index in kg oder lb',
        'description' => 'Berechne deinen Body-Mass-Index (BMI) aus Körpergröße und Gewicht, sieh dir die Kategorie an und finde den gesunden Gewichtsbereich für deine Größe.',
        'faq' => [
            [
                'question' => 'Wie wird der BMI berechnet?',
                'answer' => 'Der BMI ist dein Gewicht in Kilogramm geteilt durch das Quadrat deiner Körpergröße in Metern. Bei 65 kg und 1,70 m ergibt das 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Welche Kategorien sollte ich wählen?',
                'answer' => 'Die WHO-Kategorien werden international verwendet. Bei den asiatisch-pazifischen beginnt Übergewicht ab 23 und Adipositas ab 25, da gesundheitliche Risiken bei vielen asiatischen Bevölkerungsgruppen schon bei einem niedrigeren BMI auftreten.',
            ],
            [
                'question' => 'Ist der BMI für jeden genau?',
                'answer' => 'Nein. Er unterscheidet nicht zwischen Muskeln und Fett und kann daher bei Sportlern und älteren Menschen irreführend sein. Für Schwangere ist er nicht gedacht, und bei Kindern braucht man Tabellen für Alter und Geschlecht. Ob du gesund bist, kann eine Ärztin oder ein Arzt richtig beurteilen.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Körpergröße (cm)',
            'weight_kg' => 'Gewicht (kg)',
            'height_ft' => 'Körpergröße (Fuß)',
            'height_in' => 'Körpergröße (Zoll)',
            'weight_lb' => 'Gewicht (Pfund)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Gesunder Gewichtsbereich',
            'for_your_height' => 'für deine Körpergröße',
            'underweight' => 'Untergewicht',
            'healthy' => 'Normalgewicht',
            'overweight' => 'Übergewicht',
            'obese' => 'Adipositas',
            'size_required' => 'Gib deine Körpergröße und dein Gewicht ein',
            'height_unlikely' => 'Überprüfe die Körpergröße. Sie sollte zwischen 50 und 300 cm liegen',
            'note' => 'Nur für Erwachsene. Der BMI ist ein Orientierungswert, keine Diagnose.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Bildzuschnitt',
        'title' => 'Bilder online zuschneiden - kostenloses Foto-Zuschneidetool',
        'description' => 'Schneide ein JPG-, PNG- oder WebP-Bild zu, indem du einen Rahmen aufziehst, mit festen Seitenverhältnissen wie Quadrat, 16:9 und 4:5 oder einer exakten Größe in Pixeln. Läuft in deinem Browser.',
        'faq' => [
            [
                'question' => 'Wie schneide ich auf eine exakte Größe zu?',
                'answer' => 'Gib Breite und Höhe in Pixeln ein und ziehe dann den Rahmen auf den Bereich, den du behalten möchtest.',
            ],
            [
                'question' => 'Verringert das Zuschneiden die Qualität?',
                'answer' => 'Der Bereich, den du behältst, wird nicht in der Größe verändert. Ein PNG bleibt verlustfrei, ein JPG oder WebP wird erneut in hoher Qualität gespeichert.',
            ],
            [
                'question' => 'Wird mein Bild hochgeladen?',
                'answer' => 'Nein. Das Bild wird in deinem Browser zugeschnitten und verlässt nie dein Gerät.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Zuschneidebereich: Ziehe ihn oder verschiebe ihn mit den Pfeiltasten',
            'unsupported' => 'Dein Browser kann dieses Bild nicht öffnen. Versuche es mit einer PNG-, JPG-, GIF- oder WebP-Datei',
            'original_size' => 'war :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Passwort-Generator',
        'title' => 'Starker Passwort-Generator – zufällig & sicher',
        'description' => 'Erzeuge starke zufällige Passwörter. Wähle die Länge und ob Groß- und Kleinbuchstaben, Zahlen und Sonderzeichen verwendet werden sollen. Erstellt in deinem Browser.',
        'faq' => [
            [
                'question' => 'Wie lang sollte ein Passwort sein?',
                'answer' => 'Verwende mindestens 12 Zeichen, für wichtige Konten besser 16 oder mehr. Mehr Länge bringt mehr Sicherheit als zusätzliche Sonderzeichen.',
            ],
            [
                'question' => 'Sind diese Passwörter sicher?',
                'answer' => 'Ja. Sie stammen aus dem kryptografischen Zufallsgenerator deines Browsers und werden weder gesendet noch gespeichert. Speichere das Passwort, das du verwendest, in einem Passwortmanager.',
            ],
            [
                'question' => 'Was sind ähnlich aussehende Zeichen?',
                'answer' => 'Zeichen, die leicht verwechselt werden: I, l und 1 sowie O, o und 0. Lass sie weg, wenn jemand das Passwort von Hand lesen oder eintippen muss.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Aktiviere mindestens eine Zeichenart',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem-Ipsum-Generator',
        'title' => 'Lorem-Ipsum-Generator – Platzhaltertext',
        'description' => 'Erzeuge Lorem-ipsum-Platzhaltertext nach Absätzen, Sätzen oder Wörtern, als reinen Text oder mit HTML-Absatz-Tags.',
        'faq' => [
            [
                'question' => 'Was ist Lorem ipsum?',
                'answer' => 'Durcheinandergewürfeltes Latein, mit dem ein Layout gefüllt wird, bevor der echte Text fertig ist. Es basiert auf einem Werk von Cicero aus dem Jahr 45 v. Chr.',
            ],
            [
                'question' => 'Warum nicht echten Text verwenden?',
                'answer' => 'Lesbarer Text lenkt die Aufmerksamkeit auf seinen Inhalt. Mit Platzhaltertext lassen sich Layout, Schriftarten und Abstände besser beurteilen.',
            ],
            [
                'question' => 'Kann ich ihn als HTML erhalten?',
                'answer' => 'Ja. Aktiviere die Option HTML-Tags, um jeden Absatz in <p>-Tags zu setzen.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Text-Diff-Tool',
        'title' => 'Text-Diff – zwei Texte online vergleichen',
        'description' => 'Vergleiche zwei Texte und sieh zeilen- und wortweise, was hinzugefügt, entfernt oder geändert wurde. Dein Text bleibt in deinem Browser.',
        'faq' => [
            [
                'question' => 'Was bedeuten die Farben?',
                'answer' => 'Rote Zeilen stehen nur im Originaltext, grüne Zeilen nur im geänderten Text. Die Wörter, die sich innerhalb einer Zeile unterscheiden, sind stärker hervorgehoben.',
            ],
            [
                'question' => 'Kann ich Leerzeichen oder Groß- und Kleinschreibung ignorieren?',
                'answer' => 'Ja. Aktiviere Leerzeichen ignorieren oder Groß-/Kleinschreibung ignorieren, dann gelten Zeilen, die sich nur darin unterscheiden, als gleich.',
            ],
            [
                'question' => 'Was kopiere ich mit Kopieren?',
                'answer' => 'Ein Unified Diff, das von Git und Patch-Tools verwendete Format, mit − für entfernte und + für hinzugefügte Zeilen.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Füge hier die erste Version ein',
            'placeholder_changed' => 'Füge hier die zweite Version ein',
            'empty' => 'Füge zwei Versionen eines Textes ein, um die Unterschiede zu sehen.',
            'identical' => 'Die Texte sind identisch',
            'added' => 'Hinzugefügte Zeilen: :count',
            'removed' => 'Entfernte Zeilen: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Regex-Tester',
        'title' => 'Regex-Tester – Reguläre Ausdrücke online testen',
        'description' => 'Teste einen regulären Ausdruck an deinem Text. Sieh alle Treffer farbig markiert mit Position und Gruppen und prüfe eine Ersetzung in der Vorschau.',
        'faq' => [
            [
                'question' => 'Welche Regex-Syntax wird verwendet?',
                'answer' => 'JavaScript, so wie dein Browser es ausführt. Die meisten Muster funktionieren in PHP, Python und Java genauso, einige Funktionen wie Lookbehind und benannte Gruppen unterscheiden sich jedoch.',
            ],
            [
                'question' => 'Wie verwende ich Gruppen in der Ersetzung?',
                'answer' => 'Schreibe $1 für die erste Gruppe, $2 für die zweite, $<name> für eine benannte Gruppe und $& für den gesamten Treffer.',
            ],
            [
                'question' => 'Warum erscheint die Meldung, dass mein Muster zu lange dauert?',
                'answer' => 'Verschachtelte Wiederholungen wie (a+)+ können dazu führen, dass die Engine extrem viele Kombinationen durchprobiert. Der Test wird nach 2 Sekunden abgebrochen, damit die Seite nicht einfriert.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'z. B. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Text zum Durchsuchen einfügen',
            'placeholder_replacement' => 'z. B. $1',
            'hint_pattern' => 'Ohne Schrägstriche außen herum. Die Flags stellst du oben ein.',
            'hint_replacement' => 'Optional. Gib hier etwas ein, um den Text nach dem Ersetzen zu sehen.',
            'empty' => 'Gib ein Muster ein, um die Treffer zu sehen.',
            'match_count' => 'Treffer: :count',
            'replaced' => 'Nach dem Ersetzen',
            'too_slow' => 'Dieses Muster dauert zu lange. Vereinfache es, zum Beispiel indem du verschachtelte Wiederholungen entfernst.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML-, CSS- & JavaScript-Minifier',
        'title' => 'HTML, CSS & JS minimieren - Code online verkleinern',
        'description' => 'Entferne Kommentare und überflüssige Leerzeichen aus HTML, CSS oder JavaScript, damit Seiten schneller laden. Der Code wird in deinem Browser verarbeitet.',
        'faq' => [
            [
                'question' => 'Verändert das Minimieren die Funktion meines Codes?',
                'answer' => 'Nein. Dieses Tool entfernt nur Kommentare und Leerraum, die Browser ohnehin ignorieren. Variablen werden nicht umbenannt und dein Code wird nicht umgeschrieben.',
            ],
            [
                'question' => 'Kann ich minimierten Code wieder lesbar machen?',
                'answer' => 'Ja, mit dem Code Beautifier fügst du Zeilenumbrüche und Einrückungen wieder hinzu. Kommentare sind jedoch endgültig weg, bewahre also deine Originaldatei auf.',
            ],
            [
                'question' => 'Warum ist das JavaScript-Ergebnis größer als bei anderen Minifiern?',
                'answer' => 'Build-Tools wie Terser kürzen auch Variablennamen und schreiben Ausdrücke um. Das spart mehr Platz, kann aber Code beschädigen, der auf Namen angewiesen ist.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Dieses JavaScript enthält einen Syntaxfehler',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML-Formatierer',
        'title' => 'YAML-Formatierer & Validator - Einrückung online korrigieren',
        'description' => 'Formatiere YAML mit einheitlicher Einrückung, prüfe es auf Fehler und sortiere die Schlüssel. Kommentare, Anführungszeichen und Zahlen bleiben so, wie du sie geschrieben hast.',
        'faq' => [
            [
                'question' => 'Bleiben meine Kommentare erhalten?',
                'answer' => 'Ja. Kommentare bleiben beim zugehörigen Schlüssel oder Wert stehen. Leerzeilen werden entfernt.',
            ],
            [
                'question' => 'Verändert die Formatierung meine Werte?',
                'answer' => 'Nein. Werte wie 1.10, yes und 0o14 werden genau so zurückgeschrieben, wie du sie eingegeben hast, und Text in Anführungszeichen bleibt in Anführungszeichen.',
            ],
            [
                'question' => 'Warum akzeptiert YAML keine Tabs?',
                'answer' => 'Der YAML-Standard erlaubt für die Einrückung nur Leerzeichen. Ersetze jeden Tab durch Leerzeichen und formatiere dann erneut.',
            ],
        ],
        'labels' => [
            'invalid' => 'Ungültiges YAML',
            'comments_removed' => 'Kommentare konnten in dieser Datei nicht beibehalten werden',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron-Ausdruck-Erklärer',
        'title' => 'Cron-Ausdruck erklärt - Bedeutung & nächste Ausführungszeiten',
        'description' => 'Füge einen Cron-Zeitplan ein, um zu sehen, was jedes Feld bedeutet und wann er als Nächstes in deiner Zeitzone ausgeführt wird.',
        'faq' => [
            [
                'question' => 'Was bedeuten die fünf Felder?',
                'answer' => 'Von links nach rechts: Minute, Stunde, Tag des Monats, Monat und Wochentag. Ein Sternchen steht für jeden Wert.',
            ],
            [
                'question' => 'Was bedeutet */15?',
                'answer' => 'Alle 15 Einheiten, beginnend beim niedrigsten Wert. Im Minutenfeld bedeutet es: zur Minute 0, 15, 30 und 45 jeder Stunde.',
            ],
            [
                'question' => 'Warum läuft mein Job an unerwarteten Tagen?',
                'answer' => 'Wenn du sowohl den Tag des Monats als auch den Wochentag festlegst, läuft Cron, sobald eines von beiden zutrifft, nicht nur, wenn beide zutreffen.',
            ],
        ],
        'labels' => [
            'minute' => 'Minute',
            'hour' => 'Stunde',
            'day' => 'Tag des Monats',
            'month' => 'Monat',
            'weekday' => 'Wochentag',
            'every_minute' => 'jede Minute',
            'every_hour' => 'jede Stunde',
            'every_day' => 'jeden Tag',
            'every_month' => 'jeden Monat',
            'every_weekday' => 'jeden Wochentag',
            'either_day' => 'Wird ausgeführt, wenn entweder der Tag des Monats oder der Wochentag passt.',
            'next_runs' => 'Nächste Ausführungen',
            'never' => 'Dieser Zeitplan wird nie ausgeführt, weil das Datum nicht existiert.',
            'five_fields' => 'Ein Cron-Zeitplan braucht 5 Felder: ":line"',
            'seconds_field' => 'Das sieht nach einem Zeitplan mit Sekundenfeld aus. Entfernen Sie das erste Feld und verwenden Sie 5 Felder: ":line"',
            'invalid_field' => ':field: ":value" ist ungültig',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML-Entity-Encoder & -Decoder',
        'title' => 'HTML-Entity-Encoder & -Decoder - HTML online escapen',
        'description' => 'Wandeln Sie Zeichen wie <, > und & in HTML-Entities um, damit sie als Text angezeigt werden, oder wandeln Sie Entities zurück in normale Zeichen.',
        'faq' => [
            [
                'question' => 'Wann muss ich HTML kodieren?',
                'answer' => 'Wenn eine Seite Code oder Sonderzeichen als Text anzeigen soll. Ohne Kodierung liest der Browser <b> als Tag, statt es anzuzeigen.',
            ],
            [
                'question' => 'Welche Zeichen werden immer kodiert?',
                'answer' => 'Die fünf Zeichen mit besonderer Bedeutung in HTML: &, <, >, " und \'. Aktivieren Sie die Option, um auch Akzente, Symbole und Emojis zu kodieren.',
            ],
            [
                'question' => 'Macht die Kodierung Benutzereingaben sicher?',
                'answer' => 'Für Text zwischen Tags und in Attributen in Anführungszeichen ist sie sicher. In Skripten, Styles oder Links reicht sie nicht aus; nutzen Sie dort das Escaping Ihres Frameworks.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Doppelte Zeilen entfernen',
        'title' => 'Doppelte Zeilen online entfernen - Liste bereinigen',
        'description' => 'Löschen Sie wiederholte Zeilen aus einer Liste und behalten Sie jeweils die erste, in der ursprünglichen Reihenfolge. Praktisch für E-Mails, Keywords und Logs.',
        'faq' => [
            [
                'question' => 'Welche Kopie einer Zeile bleibt erhalten?',
                'answer' => 'Die erste. Die übrigen Zeilen behalten ihre Reihenfolge.',
            ],
            [
                'question' => 'Warum bleiben zwei gleich aussehende Zeilen beide erhalten?',
                'answer' => 'Sie unterscheiden sich vielleicht in Groß- und Kleinschreibung oder in Leerzeichen. Aktivieren Sie „Groß-/Kleinschreibung ignorieren“ und „Zeilen trimmen“, um sie als gleich zu behandeln.',
            ],
            [
                'question' => 'Gibt es eine Größenbeschränkung?',
                'answer' => 'Es gibt keine feste Grenze. Listen mit Hunderttausenden Zeilen funktionieren auf den meisten Computern, da alles in Ihrem Browser läuft.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Zeilen sortieren',
        'title' => 'Zeilen online alphabetisch sortieren - A bis Z, Länge, zufällig',
        'description' => 'Bringen Sie eine Liste in alphabetische Reihenfolge, kehren Sie sie um, sortieren Sie nach Zeilenlänge oder mischen Sie sie zufällig.',
        'faq' => [
            [
                'question' => 'Wie werden Zahlen sortiert?',
                'answer' => 'Ist „Zahlen nach Wert sortieren“ aktiv, steht „item 2“ vor „item 10“. Deaktivieren Sie die Option, um Ziffer für Ziffer zu vergleichen.',
            ],
            [
                'question' => 'Wie werden Buchstaben mit Akzenten sortiert?',
                'answer' => 'Nach dem Alphabet der Sprache, in der Sie diese Website nutzen, sodass Buchstaben wie é oder ñ dort stehen, wo Muttersprachler sie erwarten.',
            ],
            [
                'question' => 'Kann ich eine Liste mehrmals mischen?',
                'answer' => 'Ja. Wählen Sie eine andere Sortierung und dann erneut „Mischen“, oder bearbeiten Sie den Text, um eine neue zufällige Reihenfolge zu erhalten.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Fancy-Text-Generator',
        'title' => 'Fancy-Text-Generator - Schriftarten zum Kopieren & Einfügen',
        'description' => 'Verwandeln Sie normalen Text in fette, kursive, Schreibschrift-, gotische und andere Stile zum Kopieren in Social-Media-Bios, Beiträge und Chats.',
        'faq' => [
            [
                'question' => 'Sind das echte Schriftarten?',
                'answer' => 'Nein. Es sind spezielle Unicode-Zeichen, die wie formatierte Buchstaben aussehen und ihr Aussehen deshalb überall behalten, wo Sie sie einfügen.',
            ],
            [
                'question' => 'Warum sehe ich leere Kästchen?',
                'answer' => 'Das Gerät oder die App hat keine Schriftart mit diesen Zeichen. Probieren Sie einen anderen Stil, denn Fett und Kursiv funktionieren an den meisten Stellen.',
            ],
            [
                'question' => 'Gibt es Nachteile?',
                'answer' => 'Screenreader überspringen diese Buchstaben manchmal oder lesen sie einzeln vor, und die Suche findet sie nicht immer. Verwende sie zur Dekoration, nicht für wichtige Informationen.',
            ],
        ],
        'labels' => [
            'bold' => 'Fett',
            'italic' => 'Kursiv',
            'bold_italic' => 'Fett kursiv',
            'sans_bold' => 'Modern fett',
            'sans_italic' => 'Modern kursiv',
            'script' => 'Schreibschrift',
            'bold_script' => 'Schreibschrift fett',
            'gothic' => 'Fraktur',
            'double_struck' => 'Doppelstrich',
            'monospace' => 'Schreibmaschine',
            'circled' => 'Kreise',
            'squared' => 'Quadrate',
            'wide' => 'Breit',
            'strikethrough' => 'Durchgestrichen',
            'underline' => 'Unterstrichen',
            'upside_down' => 'Auf dem Kopf',
            'copy' => 'Kopieren',
            'copied' => 'Kopiert!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Favicon-Generator',
        'title' => 'Favicon-Generator - favicon.ico & App-Icons aus einem Bild erstellen',
        'description' => 'Verwandle ein Logo oder Foto in eine favicon.ico und alle Icon-Größen, die eine Website braucht, inklusive HTML zum Einbinden.',
        'faq' => [
            [
                'question' => 'Was ist im Download enthalten?',
                'answer' => 'Eine ZIP-Datei mit favicon.ico (16, 32 und 48 Pixel), PNG-Icons von 16 bis 512 Pixel, einem Apple-Touch-Icon, einem Web-Manifest und dem HTML-Code.',
            ],
            [
                'question' => 'Mit welchem Bild sollte ich anfangen?',
                'answer' => 'Mit einem quadratischen Bild von mindestens 512 × 512 Pixeln und einer einfachen Form. Kleine Details und langer Text gehen bei 16 Pixeln verloren.',
            ],
            [
                'question' => 'Warum wird mein altes Favicon noch angezeigt?',
                'answer' => 'Browser speichern Favicons sehr lange. Öffne die Seite in einem privaten Fenster oder leere den Cache, um das neue zu sehen.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Diese Datei konnte nicht als Bild gelesen werden',
            'small_image' => 'Dieses Bild hat nur :size Pixel. Die größeren Icons wirken möglicherweise unscharf, nutze also wenn möglich mindestens 512 × 512.',
            'html_heading' => 'Füge dies im <head> ein',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Glücksrad',
        'title' => 'Glücksrad - Drehen und zufälligen Namen auslosen',
        'description' => 'Füge Namen oder Optionen hinzu, drehe das Rad und lass zufällig einen Eintrag auswählen. Für Verlosungen, Unterricht, Spiele und Entscheidungen.',
        'faq' => [
            [
                'question' => 'Ist das Rad fair?',
                'answer' => 'Ja. Jeder Eintrag hat bei jedem Dreh die gleiche Chance. Der Gewinner wird vom sicheren Zufallsgenerator deines Browsers bestimmt, bevor sich das Rad zu drehen beginnt.',
            ],
            [
                'question' => 'Kann ich einem Eintrag eine bessere Chance geben?',
                'answer' => 'Ja. Füge ihn in mehr als einer Zeile hinzu, dann erhält jede Zeile ein eigenes Segment.',
            ],
            [
                'question' => 'Wie wähle ich mehrere verschiedene Gewinner aus?',
                'answer' => 'Aktivieren Sie „Gewinner nach jeder Drehung entfernen“, damit niemand zweimal gewinnen kann.',
            ],
        ],
        'labels' => [
            'entry' => 'Option :number',
            'entries' => 'Einträge (einer pro Zeile)',
            'spin' => 'Drehen',
            'winner' => 'Der Gewinner ist',
            'history' => 'Bisherige Ergebnisse',
            'need_two' => 'Fügen Sie mindestens zwei Einträge hinzu, um zu drehen.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Zeitzonenrechner',
        'title' => 'Zeitzonenrechner – Uhrzeiten weltweit vergleichen',
        'description' => 'Rechnen Sie Datum und Uhrzeit in eine andere Zeitzone um und sehen Sie, wie spät es in wichtigen Städten ist. Die Sommerzeit wird berücksichtigt.',
        'faq' => [
            [
                'question' => 'Wird die Sommerzeit berücksichtigt?',
                'answer' => 'Ja. Der Rechner verwendet die Regeln, die in der jeweiligen Stadt an dem von Ihnen gewählten Datum gelten, nicht die von heute.',
            ],
            [
                'question' => 'Was ist UTC?',
                'answer' => 'Koordinierte Weltzeit, der Standard, von dem aus alle Zeitzonen gemessen werden. UTC+7 ist 7 Stunden vor UTC.',
            ],
            [
                'question' => 'Meine Stadt steht nicht in der Liste. Was soll ich wählen?',
                'answer' => 'Wählen Sie eine Stadt in derselben Zeitzone. Bei den meisten Ländern passt die Hauptstadt oder die größte Stadt gut.',
            ],
        ],
        'fields' => [
            'date' => 'Datum',
            'time' => 'Uhrzeit',
        ],
        'labels' => [
            'difference' => 'Zeitunterschied',
            'ahead' => ':city ist :hours voraus',
            'behind' => ':city ist :hours zurück',
            'same_time' => 'Gleiche Uhrzeit',
            'skipped' => 'In diesem Moment werden die Uhren vorgestellt, daher existiert diese Uhrzeit in der ersten Zeitzone nicht. Es wurde die nächste gültige Uhrzeit verwendet.',
            'date_required' => 'Geben Sie ein Datum und eine Uhrzeit ein',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Mehrwertsteuerrechner',
        'title' => 'Mehrwertsteuerrechner – MwSt. und GST hinzufügen oder herausrechnen',
        'description' => 'Schlagen Sie MwSt. auf einen Preis auf oder ermitteln Sie Nettopreis und Steuer aus einem Preis, der sie bereits enthält. Funktioniert mit jedem Steuersatz, auch für GST und Sales Tax.',
        'faq' => [
            [
                'question' => 'Wie rechne ich die MwSt. aus einem Preis heraus?',
                'answer' => 'Teilen Sie den Preis durch 1 plus Steuersatz. Bei 20 % MwSt. gilt: 120 ÷ 1,20 = 100, die MwSt. beträgt also 20.',
            ],
            [
                'question' => 'Warum kann ich nicht einfach 20 % vom Gesamtbetrag abziehen?',
                'answer' => 'Weil die MwSt. 20 % des Nettopreises ausmacht, nicht des Gesamtbetrags. 20 % von 120 sind 24, aber die enthaltene MwSt. beträgt nur 20.',
            ],
            [
                'question' => 'Welchen Steuersatz sollte ich verwenden?',
                'answer' => 'Die Steuersätze hängen vom Land und vom Produkt ab. Den aktuellen Satz erfahren Sie bei Ihrer Steuerbehörde.',
            ],
        ],
        'fields' => [
            'price' => 'Preis',
            'vat_rate' => 'MwSt.-Satz',
        ],
        'labels' => [
            'net' => 'Preis ohne MwSt.',
            'vat' => 'MwSt.',
            'gross' => 'Preis mit MwSt.',
            'price_required' => 'Geben Sie einen Preis ein',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Vietnam-Gehaltsrechner',
        'title' => 'Vietnam Brutto-Netto-Rechner 2027',
        'description' => 'Rechne ein vietnamesisches Gehalt von brutto in netto oder von netto in brutto um – mit den Versicherungssätzen 2027, Familienfreibeträgen und der Einkommensteuer.',
        'faq' => [
            [
                'question' => 'Wie wird das Nettogehalt in Vietnam berechnet?',
                'answer' => 'Das Nettogehalt ist das Bruttogehalt abzüglich der Pflichtversicherungen (10,5 %) und der Einkommensteuer. Die Steuer wird auf den Betrag erhoben, der nach Abzug der Versicherungsbeiträge und der Familienfreibeträge übrig bleibt.',
            ],
            [
                'question' => 'Wie hoch sind die Familienfreibeträge?',
                'answer' => '15,5 Millionen VND pro Monat für dich selbst und 6,2 Millionen VND für jede angemeldete unterhaltsberechtigte Person.',
            ],
            [
                'question' => 'Was ist das Versicherungsgehalt?',
                'answer' => 'Das Gehalt, das dein Arbeitgeber für die Sozialversicherung meldet. Liegt es unter deinem Bruttogehalt, gib es hier ein. Lass 0 stehen, um das volle Gehalt zu verwenden.',
            ],
        ],
        'fields' => [
            'salary' => 'Monatsgehalt (VND)',
            'dependents' => 'Anzahl der Unterhaltsberechtigten',
            'insurance_salary' => 'Versicherungsgehalt (VND, 0 = volles Gehalt)',
        ],
        'labels' => [
            'gross' => 'Bruttogehalt',
            'net' => 'Nettogehalt',
            'insurance' => 'Versicherung',
            'social' => 'Sozialversicherung',
            'health' => 'Krankenversicherung',
            'unemployment' => 'Arbeitslosenversicherung',
            'income' => 'Einkommen vor Steuern',
            'personal_deduction' => 'Persönlicher Freibetrag',
            'dependents_deduction' => 'Freibetrag für Unterhaltsberechtigte',
            'taxable' => 'Steuerpflichtiges Einkommen',
            'tax' => 'Einkommensteuer',
            'note' => 'Schätzung für steuerlich Ansässige mit einem Arbeitsvertrag von mindestens 3 Monaten, nach den ab dem 1. Januar 2027 geltenden Regeln. Steuerfreie Zulagen sind nicht enthalten.',
            'salary_required' => 'Gib ein Gehalt ein',
            'salary_too_high' => 'Dieses Gehalt ist zu hoch für die Berechnung',
            'insurance_too_high' => 'Das Versicherungsgehalt ist für dieses Gehalt zu hoch',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Trinkgeldrechner',
        'title' => 'Trinkgeldrechner – Rechnung mit Trinkgeld teilen',
        'description' => 'Berechne das Trinkgeld auf eine Rechnung und wie viel jede Person zahlt, wenn ihr die Rechnung teilt.',
        'faq' => [
            [
                'question' => 'Wie viel Trinkgeld sollte ich geben?',
                'answer' => 'Das hängt vom Land ab. In den USA sind in Restaurants 15 % bis 20 % üblich, während in vielen anderen Ländern der Service inbegriffen ist oder ein kleiner Betrag genügt.',
            ],
            [
                'question' => 'Soll ich das Trinkgeld auf den Betrag vor oder nach Steuern geben?',
                'answer' => 'Beides ist in Ordnung. Der Betrag vor Steuern ist die traditionelle Wahl und ergibt ein etwas niedrigeres Trinkgeld.',
            ],
            [
                'question' => 'Was bewirkt das Aufrunden?',
                'answer' => 'Jeder Anteil wird auf den nächsten ganzen Betrag aufgerundet, und der Aufschlag wird zum Trinkgeld addiert.',
            ],
        ],
        'fields' => [
            'bill' => 'Rechnung',
            'tip_percent' => 'Trinkgeld',
            'people' => 'Anzahl der Personen',
        ],
        'labels' => [
            'per_person' => 'Jede Person zahlt',
            'tip' => 'Trinkgeld',
            'bill' => 'Rechnungsbetrag',
            'total' => 'Gesamtbetrag mit Trinkgeld',
            'people' => 'Personen',
            'tip_per_person' => 'Trinkgeld pro Person',
            'bill_required' => 'Gib den Rechnungsbetrag ein',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Notendurchschnitt-Rechner',
        'title' => 'Notendurchschnitt-Rechner (GPA) - Durchschnitt nach Credits',
        'description' => 'Berechne deinen Notendurchschnitt aus Buchstabennoten auf der 4,0-Skala oder einen gewichteten Durchschnitt von Zahlennoten auf einer beliebigen Skala.',
        'faq' => [
            [
                'question' => 'Wie wird der GPA berechnet?',
                'answer' => 'Multipliziere die Punkte jeder Note mit den Credits des Kurses, addiere die Ergebnisse und teile sie durch die Gesamtzahl der Credits.',
            ],
            [
                'question' => 'Wie viele Punkte ist jeder Buchstabe wert?',
                'answer' => 'A ist 4, B ist 3, C ist 2, D ist 1 und F ist 0. Ein Plus addiert 0,3 und ein Minus zieht 0,3 ab, aber A+ zählt ebenfalls als 4.',
            ],
            [
                'question' => 'Kann ich ihn für Noten von 10, 20 oder 100 verwenden?',
                'answer' => 'Ja. Wähle Zahlennoten und gib alle Noten auf derselben Skala ein. Das Ergebnis liegt dann ebenfalls auf dieser Skala.',
            ],
        ],
        'labels' => [
            'course' => 'Kurs',
            'credits' => 'Credits',
            'grade' => 'Note',
            'add' => 'Kurs hinzufügen',
            'remove' => 'Kurs entfernen',
            'gpa' => 'GPA',
            'average' => 'Durchschnitt',
            'total_credits' => 'Credits gesamt',
            'empty' => 'Wähle für mindestens einen Kurs eine Note aus.',
        ],
    ],

    'online-timer' => [
        'name' => 'Online-Timer',
        'title' => 'Online-Timer, Stoppuhr & Pomodoro - Kostenlos mit Ton',
        'description' => 'Ein Countdown-Timer mit Ton, eine Stoppuhr mit Rundenzeiten und ein Pomodoro-Timer für konzentriertes Arbeiten, alles auf einer Seite.',
        'faq' => [
            [
                'question' => 'Läuft der Timer in einem anderen Tab weiter?',
                'answer' => 'Ja. Er zählt weiter und klingelt auch, während du andere Tabs nutzt, und die Restzeit steht im Tab-Titel. Schließe den Tab nicht und lass den Computer nicht in den Ruhezustand gehen.',
            ],
            [
                'question' => 'Warum höre ich keinen Ton?',
                'answer' => 'Prüfe, ob der Ton eingeschaltet ist, der Tab nicht stummgeschaltet ist und die Lautstärke aufgedreht ist. Schalte auf dem Smartphone außerdem den Lautlos-Modus aus.',
            ],
            [
                'question' => 'Was ist die Pomodoro-Technik?',
                'answer' => 'Du arbeitest 25 Minuten und machst dann 5 Minuten Pause. Nach vier Durchgängen folgt eine längere Pause von 15 Minuten.',
            ],
        ],
        'labels' => [
            'hours' => 'Stunden',
            'minutes' => 'Minuten',
            'seconds' => 'Sekunden',
            'minutes_short' => 'Min.',
            'start' => 'Start',
            'pause' => 'Pause',
            'lap' => 'Runde',
            'skip' => 'Überspringen',
            'finished' => 'Die Zeit ist abgelaufen!',
            'focus' => 'Fokus',
            'short_break' => 'Kurze Pause',
            'long_break' => 'Lange Pause',
            'sessions' => 'Abgeschlossene Sitzungen',
            'lap_time' => 'Rundenzeit',
            'total_time' => 'Gesamtzeit',
        ],
    ],
];

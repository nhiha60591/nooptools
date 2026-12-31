<?php

return [
    'json-formatter' => [
        'name' => 'JSON Formatter',
        'title' => 'Formattatore JSON e Validatore Online',
        'description' => 'Formatta, valida, comprimi e ordina il JSON. Gli errori indicano la riga e la colonna esatte.',
        'faq' => [
            [
                'question' => 'Il mio JSON viene inviato a un server?',
                'answer' => 'No. La formattazione e la validazione avvengono interamente nel tuo browser.',
            ],
            [
                'question' => 'Posso comprimere anche il JSON?',
                'answer' => 'Sì. Imposta Modalità su Comprimi per rimuovere tutti gli spazi bianchi.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON non valido',
            'location' => 'riga :line, colonna :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON Viewer',
        'title' => 'Visualizzatore JSON Online - Esplora il JSON come albero',
        'description' => 'Visualizza il JSON come albero comprimibile. Cerca chiavi e valori e copia il percorso di qualsiasi nodo.',
        'faq' => [
            [
                'question' => 'Il mio JSON viene inviato a un server?',
                'answer' => 'No. Il JSON viene analizzato e mostrato come albero interamente nel tuo browser.',
            ],
            [
                'question' => 'Come ottengo il percorso di un valore?',
                'answer' => 'Fai clic su una riga qualsiasi dell\'albero. Il suo percorso, ad esempio $.users[0].name, appare sotto l\'albero con un pulsante per copiarlo.',
            ],
            [
                'question' => 'Può aprire file di grandi dimensioni?',
                'answer' => 'Sì. Inizialmente vengono mostrati solo i primi livelli, mentre i livelli più profondi vengono visualizzati quando li apri, così i documenti voluminosi restano veloci.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON non valido',
            'location' => 'riga :line, colonna :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formattatore XML',
        'title' => 'Formattatore e Beautifier XML Online',
        'description' => 'Formatta e valida XML con l\'indentazione che preferisci.',
        'faq' => [
            [
                'question' => 'Il mio XML viene validato?',
                'answer' => 'Sì. Il parser XML del tuo browser controlla il documento e segnala il primo errore.',
            ],
            [
                'question' => 'I commenti e le sezioni CDATA vengono mantenuti?',
                'answer' => 'Sì. Commenti, sezioni CDATA e istruzioni di elaborazione vengono mantenuti così come sono.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML non valido',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formattatore SQL',
        'title' => 'Formattatore e Beautifier SQL Online',
        'description' => 'Formatta le query SQL per MySQL, PostgreSQL, SQLite, SQL Server e Oracle.',
        'faq' => [
            [
                'question' => 'Quali dialetti SQL sono supportati?',
                'answer' => 'SQL standard, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) e Oracle PL/SQL.',
            ],
            [
                'question' => 'Esegue la mia query?',
                'answer' => 'No. La query viene solo riformattata nel tuo browser e non viene mai eseguita.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossibile formattare il codice SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS e JS Beautifier',
        'title' => 'Beautifier Online per HTML, CSS e JavaScript',
        'description' => 'Rendi leggibile il codice HTML, CSS e JavaScript compresso o disordinato.',
        'faq' => [
            [
                'question' => 'Può decomprimere il codice?',
                'answer' => 'Sì. Incolla il codice minificato e verrà reindentato in righe leggibili.',
            ],
            [
                'question' => 'Cambia il modo in cui funziona il mio codice?',
                'answer' => 'No. Cambiano solo gli spazi bianchi e le interruzioni di riga.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Convertitore JSON, YAML, XML e CSV',
        'title' => 'Converti JSON in YAML, XML, CSV o TOML online',
        'description' => 'Converti dati tra JSON, YAML, XML, CSV e TOML in qualsiasi direzione.',
        'faq' => [
            [
                'question' => 'Come vengono scritti gli oggetti annidati in CSV?',
                'answer' => 'Ogni riga deve essere un oggetto. I valori annidati vengono scritti come testo JSON nella loro cella.',
            ],
            [
                'question' => 'Come viene mappato XML in JSON?',
                'answer' => 'Gli attributi diventano chiavi che iniziano con @, gli elementi ripetuti diventano array e il testo misto va in #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Input non valido',
            'xml_unsupported' => 'L\'input XML richiede un browser con DOMParser.',
            'csv_needs_rows' => 'L\'output CSV richiede un elenco di oggetti, ad esempio [{"id": 1}].',
            'row' => 'riga :row',
            'toml_needs_table' => 'L\'output TOML richiede un oggetto JSON al livello superiore, ad esempio {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown in HTML',
        'title' => 'Convertitore da Markdown a HTML con anteprima in tempo reale',
        'description' => 'Converti Markdown in HTML in stile GitHub e visualizza l\'anteprima del risultato.',
        'faq' => [
            [
                'question' => 'Quale variante di Markdown viene utilizzata?',
                'answer' => 'Markdown in stile GitHub, comprese tabelle, elenchi di attività e blocchi di codice delimitati.',
            ],
            [
                'question' => 'L\'anteprima è sicura?',
                'answer' => 'Sì. L\'anteprima viene mostrata in una sandbox in cui gli script non possono essere eseguiti.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML in Markdown',
        'title' => 'Convertitore online da HTML a Markdown',
        'description' => 'Converti HTML in Markdown CommonMark o in stile GitHub pulito, direttamente nel browser.',
        'faq' => [
            [
                'question' => 'Qual è la differenza tra CommonMark e GFM?',
                'answer' => 'CommonMark è lo standard Markdown rigoroso. GitHub Flavored Markdown si basa su di esso con tabelle, testo barrato ed elenchi di attività. In modalità CommonMark, tabelle e testo barrato vengono mantenuti come HTML, cosa che CommonMark consente.',
            ],
            [
                'question' => 'Vengono convertiti script e stili?',
                'answer' => 'No. Gli elementi script, style e form vengono rimossi, perché Markdown non ha un equivalente per essi.',
            ],
            [
                'question' => 'Posso convertire Markdown di nuovo in HTML?',
                'answer' => 'Sì. Usa il convertitore da Markdown a HTML, che mostra anche un\'anteprima in tempo reale.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Convertitore di timestamp Unix',
        'title' => 'Da timestamp Unix a convertitore di date',
        'description' => 'Converti timestamp Unix in date e date in timestamp, in UTC e nel tuo fuso orario.',
        'faq' => [
            [
                'question' => 'Secondi o millisecondi?',
                'answer' => 'Entrambi. I numeri con 12 o più cifre vengono letti come millisecondi.',
            ],
            [
                'question' => 'Quali formati di data posso inserire?',
                'answer' => 'ISO 8601, ad esempio 2026-01-31T09:00:00Z, e la maggior parte dei comuni formati di data.',
            ],
        ],
        'labels' => [
            'invalid' => 'Inserisci un timestamp Unix o una data.',
            'unix_seconds' => 'Secondi Unix',
            'unix_milliseconds' => 'Millisecondi Unix',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Locale (:zone)',
            'relative' => 'Relativo',
        ],
    ],

    'color-converter' => [
        'name' => 'Convertitore di colori',
        'title' => 'Convertitore di colori: HEX, RGB, HSL e OKLCH',
        'description' => 'Converti i colori tra HEX, RGB, HSL e OKLCH, con supporto alla trasparenza.',
        'faq' => [
            [
                'question' => 'Quali formati di input funzionano?',
                'answer' => 'HEX (#rgb, #rrggbb, con canale alfa), rgb(), hsl() e oklch(), nella sintassi moderna o con virgole.',
            ],
            [
                'question' => 'Che cos\'è OKLCH?',
                'answer' => 'Uno spazio colore in cui variazioni uguali appaiono ugualmente diverse all\'occhio. È supportato da tutti i browser moderni.',
            ],
        ],
        'labels' => [
            'invalid' => 'Colore non riconosciuto. Usa HEX, rgb(), hsl() o oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Convertitore maiuscole/minuscole',
        'title' => 'Convertitore maiuscole/minuscole: camelCase, snake_case, kebab-case',
        'description' => 'Converti il testo in camelCase, PascalCase, snake_case, kebab-case, Title Case e altro ancora.',
        'faq' => [
            [
                'question' => 'Posso convertire più righe alla volta?',
                'answer' => 'Sì. Ogni riga viene convertita separatamente.',
            ],
            [
                'question' => 'Gli acronimi vengono gestiti?',
                'answer' => 'Sì. "getUserByID" e "HTTPResponse" vengono suddivisi nelle parole corrette.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Codifica e decodifica Base64',
        'title' => 'Codificatore e decodificatore Base64 online',
        'description' => 'Codifica il testo in Base64 o decodifica Base64 in testo, con supporto completo a UTF-8.',
        'faq' => [
            [
                'question' => 'Che cos\'è il Base64 sicuro per URL?',
                'answer' => 'Usa - e _ al posto di + e / e omette il padding =, così può essere inserito negli URL.',
            ],
            [
                'question' => 'Supporta emoji e accenti?',
                'answer' => 'Sì. Il testo viene prima codificato in UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Base64 non valido, oppure il risultato non è testo UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Codifica e decodifica URL',
        'title' => 'Codificatore e decodificatore URL online',
        'description' => 'Codifica in percent-encoding o decodifica URL e valori delle stringhe di query.',
        'faq' => [
            [
                'question' => 'Componente URL o URL completo?',
                'answer' => 'Il componente URL codifica anche caratteri come / ? & =. L\'URL completo li mantiene, così l\'URL continua a funzionare.',
            ],
            [
                'question' => 'Il + viene decodificato come spazio?',
                'answer' => 'Sì, durante la decodifica di un componente URL, come avviene nei dati dei moduli HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Codifica percent non valida alla riga :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Decodificatore JWT',
        'title' => 'Decodificatore JWT: leggi i claim dei JSON Web Token',
        'description' => 'Decodifica un JSON Web Token per leggere la sua intestazione, il payload e la scadenza.',
        'faq' => [
            [
                'question' => 'È sicuro incollare un token qui?',
                'answer' => 'Il token viene decodificato solo nel tuo browser. Ciononostante, evita di condividere token di produzione attivi.',
            ],
            [
                'question' => 'Verifica la firma?',
                'answer' => 'No. La verifica richiede la chiave segreta o la chiave pubblica, che non dovrebbero mai lasciare il tuo server.',
            ],
        ],
        'labels' => [
            'invalid' => 'Un JWT è composto da tre parti separate da punti.',
            'invalid_part' => 'Impossibile decodificare :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Claim temporali',
            'issued_at' => 'Emesso il',
            'not_before' => 'Non valido prima di',
            'expires_at' => 'Scade il',
            'expired' => 'scaduto',
            'not_expired' => 'ancora valido',
            'signature_note' => 'Firma non verificata: la verifica richiede la chiave segreta o la chiave pubblica.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Generatore di UUID e ULID',
        'title' => 'Generatore di UUID v4, UUID v7 e ULID',
        'description' => 'Genera in blocco valori UUID v4 casuali, UUID v7 ordinati per tempo e ULID.',
        'faq' => [
            [
                'question' => 'Quale versione devo usare?',
                'answer' => 'UUID v7 e ULID sono ordinati in base all\'ora di creazione, il che li rende adatti alle chiavi di database. UUID v4 è completamente casuale.',
            ],
            [
                'question' => 'Sono abbastanza casuali?',
                'answer' => 'Sì. Usano il generatore di numeri casuali crittograficamente sicuro del tuo browser.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generatore di hash',
        'title' => 'Generatore di hash MD5, SHA-1, SHA-256 e SHA-512',
        'description' => 'Genera hash MD5, SHA-1, SHA-256, SHA-384 e SHA-512 di qualsiasi testo.',
        'faq' => [
            [
                'question' => 'Posso usarlo per fare l\'hash delle password?',
                'answer' => 'Non memorizzare le password come semplici hash. Usa invece bcrypt o Argon2 sul tuo server.',
            ],
            [
                'question' => 'MD5 è ancora sicuro?',
                'answer' => 'Solo per i checksum. MD5 e SHA-1 non sono sicuri per usi di sicurezza.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Gli hash SHA richiedono una connessione sicura (HTTPS). Apri questa pagina tramite HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Contatore di parole e caratteri',
        'title' => 'Contatore di parole e contatore di caratteri online',
        'description' => 'Conta parole, caratteri, frasi, paragrafi e tempo di lettura in qualsiasi lingua.',
        'faq' => [
            [
                'question' => 'Conta anche le parole giapponesi o cinesi?',
                'answer' => 'Sì. Le parole vengono individuate con il segmentatore di testo consapevole della lingua del tuo browser.',
            ],
            [
                'question' => 'Come viene calcolato il tempo di lettura?',
                'answer' => 'A 200 parole al minuto, arrotondato per eccesso.',
            ],
        ],
        'labels' => [
            'words' => 'Parole',
            'characters' => 'Caratteri',
            'characters_no_spaces' => 'Caratteri senza spazi',
            'sentences' => 'Frasi',
            'paragraphs' => 'Paragrafi',
            'lines' => 'Righe',
            'reading_time' => 'Tempo di lettura',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML Viewer',
        'title' => 'Visualizzatore XML online - Esplora XML come albero',
        'description' => 'Visualizza XML come albero comprimibile con attributi, ricerca e percorsi dei nodi. Permette anche di formattarlo e validarlo.',
        'faq' => [
            [
                'question' => 'Il mio XML viene inviato a un server?',
                'answer' => 'No. L\'XML viene analizzato e mostrato come albero direttamente nel tuo browser.',
            ],
            [
                'question' => 'Come vengono mostrati gli attributi?',
                'answer' => 'Gli attributi appaiono come chiavi che iniziano con @, come @id. Il testo misto agli elementi figli appare come #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'XML non valido',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML Viewer',
        'title' => 'Visualizzatore HTML online - Anteprima e formattazione HTML',
        'description' => 'Incolla l\'HTML per vederne l\'anteprima e ottenere un\'indentazione ordinata. Gli script sono bloccati, quindi l\'anteprima è sicura.',
        'faq' => [
            [
                'question' => 'JavaScript nel mio HTML viene eseguito?',
                'answer' => 'No. L\'anteprima è un frame isolato con gli script disattivati, quindi il codice incollato non può essere eseguito né accedere a questa pagina.',
            ],
            [
                'question' => 'Il mio HTML viene caricato?',
                'answer' => 'No. La formattazione e l\'anteprima avvengono entrambe nel tuo browser.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS Validator',
        'title' => 'Validatore CSS online - Controlla il CSS per errori',
        'description' => 'Trova proprietà sconosciute, valori non validi, selettori errati e parentesi graffe non chiuse, con i numeri di riga.',
        'faq' => [
            [
                'question' => 'In base a cosa il validatore decide cosa è valido?',
                'answer' => 'Chiede al motore CSS del tuo browser. Viene segnalata una proprietà o un valore che il browser non supporta, quindi i risultati seguono i browser moderni.',
            ],
            [
                'question' => 'Perché una proprietà con prefisso del produttore viene segnalata?',
                'answer' => 'I prefissi come -moz- funzionano solo in un browser. Se il tuo browser attuale non lo riconosce, viene elencato così puoi verificare che sia ancora necessario.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il tuo browser non può controllare il CSS.',
            'missing_colon' => 'Previsto "proprietà: valore" ma trovato ":text"',
            'empty_value' => '":property" non ha un valore',
            'unknown_property' => 'Proprietà sconosciuta ":property"',
            'unknown_vendor_property' => 'La proprietà con prefisso del produttore ":property" non è supportata da questo browser',
            'invalid_value' => 'Valore non valido per ":property": :value',
            'unknown_at_rule' => 'Regola at sconosciuta :name',
            'missing_selector' => 'A una regola manca il selettore',
            'invalid_selector' => 'Selettore non valido ":selector"',
            'unexpected_brace' => '"}" inatteso senza un blocco aperto',
            'unexpected_text' => 'Testo inatteso ":text"',
            'unclosed_block' => 'Il blocco aperto qui non viene mai chiuso',
            'valid' => 'Nessun errore trovato.',
            'summary' => ':rules regole e :declarations dichiarazioni controllate.',
            'found' => 'Trovati :count problemi',
            'line' => 'Riga :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Da Excel a tabella HTML',
        'title' => 'Convertitore online da Excel a tabella HTML',
        'description' => 'Incolla le celle da Excel o Google Fogli, oppure un CSV, e ottieni una tabella HTML pulita con anteprima in tempo reale.',
        'faq' => [
            [
                'question' => 'Posso caricare un file .xlsx?',
                'answer' => 'Non direttamente. Seleziona le celle in Excel, copiale e incollale qui. Puoi anche aprire un file CSV.',
            ],
            [
                'question' => 'L\'HTML viene sottoposto a escape?',
                'answer' => 'Sì. Caratteri come < e & nelle celle vengono sottoposti a escape, quindi la tabella mostra esattamente ciò che hai incollato.',
            ],
        ],
        'labels' => [
            'empty' => 'Nessuna riga trovata',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Convertitore di base numerica',
        'title' => 'Da esadecimale a decimale, da decimale a esadecimale e convertitore binario',
        'description' => 'Converti i numeri tra decimale, esadecimale, binario e ottale. Gestisce numeri molto grandi e negativi.',
        'faq' => [
            [
                'question' => 'Come fa a capire in quale base ho scritto il numero?',
                'answer' => 'Usa un prefisso: 0x per l\'esadecimale, 0b per il binario, 0o per l\'ottale. Senza prefisso, solo cifre significano decimale e le lettere A-F indicano esadecimale. Puoi anche scegliere la base in Da.',
            ],
            [
                'question' => 'C\'è un limite di dimensione?',
                'answer' => 'Nessun limite pratico. I numeri vengono gestiti come interi grandi, quindi ogni cifra viene mantenuta.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero valido: :value',
            'decimal' => 'Decimale',
            'hex' => 'Esadecimale',
            'binary' => 'Binario',
            'octal' => 'Ottale',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Convertitore da REM a PX',
        'title' => 'Convertitore da REM a PX e da PX a REM',
        'description' => 'Converti rem in px e px in rem con qualsiasi dimensione del carattere di base. Funziona sia con singoli valori sia con interi blocchi CSS.',
        'faq' => [
            [
                'question' => 'Quale dimensione del carattere di base devo usare?',
                'answer' => 'I browser usano 16px per impostazione predefinita, quindi 1rem = 16px. Cambiala se il tuo sito imposta una dimensione del carattere diversa sull\'elemento html.',
            ],
            [
                'question' => 'Posso incollare del CSS?',
                'answer' => 'Sì. Ogni valore in rem (o in px, se converti nell\'altra direzione) nel testo viene convertito e il resto viene mantenuto.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'La dimensione del carattere di base deve essere maggiore di 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generatore di sfumature di colore',
        'title' => 'Generatore di sfumature, tinte e toni da HEX',
        'description' => 'Crea tinte, ombre e toni di qualsiasi colore HEX, RGB o HSL con passi del 10%. Clicca su un campione per copiarlo.',
        'faq' => [
            [
                'question' => 'Qual è la differenza tra tinte, ombre e toni?',
                'answer' => 'Una tinta aggiunge bianco, un\'ombra aggiunge nero e un tono aggiunge grigio. Ogni riga va dal tuo colore alla miscela pura con passi del 10%.',
            ],
            [
                'question' => 'Quali formati di colore posso inserire?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() e oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Colore non valido. Prova #3b82f6, rgb(59 130 246) o hsl(217 91% 60%).',
            'tints' => 'Tinte',
            'shades' => 'Ombre',
            'tones' => 'Toni',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Immagine in Base64',
        'title' => 'Convertitore online da immagine a Base64',
        'description' => 'Trasforma un\'immagine in un data URL Base64, in un background CSS, in un tag img HTML o in Markdown. Funziona anche offline.',
        'faq' => [
            [
                'question' => 'L\'immagine viene caricata?',
                'answer' => 'No. Il file viene letto dal tuo browser e non lascia mai il tuo dispositivo.',
            ],
            [
                'question' => 'Quando conviene inserire un\'immagine come Base64?',
                'answer' => 'Per icone e immagini piccole, per risparmiare una richiesta. Il Base64 è circa un terzo più grande del file, quindi per le immagini grandi conviene continuare a usare i file normali.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossibile leggere questo file come immagine',
        ],
    ],

    'background-remover' => [
        'name' => 'Rimozione sfondo',
        'title' => 'Rimuovi lo sfondo dalle immagini online, gratis',
        'description' => 'Rimuovi lo sfondo da una foto in pochi secondi. Ottieni un PNG trasparente oppure metti il soggetto su un colore pieno.',
        'faq' => [
            [
                'question' => 'La mia immagine viene caricata?',
                'answer' => 'Solo con il metodo IA. Le immagini su uno sfondo semplice di un solo colore, come la maggior parte di loghi e icone, vengono elaborate nel tuo browser e non lasciano mai il tuo dispositivo. Le foto vengono inviate via HTTPS al nostro server per il modello di intelligenza artificiale ed eliminate entro un’ora. Non vengono mai condivise né usate per altri scopi.',
            ],
            [
                'question' => 'Cosa fanno Automatico, IA e Sfondo pieno?',
                'answer' => 'Sfondo pieno rimuove un colore di sfondo uniforme con bordi morbidi, ottenendo il risultato più nitido per loghi, icone e grafiche. IA individua il soggetto in una foto. Automatico usa Sfondo pieno quando i bordi dell’immagine sono di un solo colore, altrimenti IA. Aumenta la tolleranza colore se resta parte dello sfondo, riducila se spariscono parti del soggetto.',
            ],
            [
                'question' => 'Quali immagini funzionano meglio?',
                'answer' => 'Foto con un unico soggetto ben definito, come una persona, un prodotto o un animale domestico, su uno sfondo che si distingue chiaramente. Capelli sottili e oggetti trasparenti potrebbero richiedere un rapido ritocco.',
            ],
            [
                'question' => 'Quali formati e dimensioni sono supportati?',
                'answer' => 'Immagini PNG, JPG e WebP fino a 20 MB e 6000 × 6000 pixel. Il risultato è sempre un PNG, delle stesse dimensioni dell\'immagine originale.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Usa un\'immagine PNG, JPG o WebP fino a 20 MB e 6000 × 6000 pixel',
            'rate_limited' => 'Troppe immagini in poco tempo. Attendi un minuto e riprova',
            'timeout' => 'L\'operazione sta richiedendo troppo tempo. Riprova oppure usa un\'immagine più piccola',
            'failed' => 'Impossibile rimuovere lo sfondo da questa immagine. Provane un\'altra',
            'network' => 'Impossibile raggiungere il server. Controlla la connessione e riprova',
            'method_solid' => 'Sfondo pieno · nel tuo browser',
            'method_ai' => 'IA',
        ],
    ],

    'image-compressor' => [
        'name' => 'Compressore di immagini',
        'title' => 'Comprimi immagini online - Riduci il peso di JPG, PNG e WebP',
        'description' => 'Riduci le dimensioni di immagini JPG, PNG e WebP direttamente nel browser. Scegli la qualità e scopri quanto spazio risparmi. Non viene caricato nulla.',
        'faq' => [
            [
                'question' => 'L\'immagine viene caricata?',
                'answer' => 'No. L\'immagine viene compressa nel browser e non lascia mai il tuo dispositivo.',
            ],
            [
                'question' => 'Cosa fa la modalità Smart?',
                'answer' => 'Mantiene le foto JPG in formato JPG e salva tutto il resto, come screenshot e grafiche PNG, in WebP. WebP è molto più leggero di PNG e mantiene la trasparenza.',
            ],
            [
                'question' => 'Quale qualità devo usare?',
                'answer' => 'Per le foto sul web, 70–80% è un buon compromesso: il file è molto più piccolo e la differenza si nota a stento. Scegli un valore più basso per le miniature, più alto per le immagini che verranno ingrandite.',
            ],
            [
                'question' => 'Perché la mia immagine non diventa più piccola?',
                'answer' => 'È già ben compressa. Quando una nuova compressione non farebbe risparmiare spazio, ottieni indietro l\'originale.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il browser non riesce ad aprire questa immagine. Prova con un file PNG, JPG, GIF o WebP',
            'size_change' => 'era :from (:percent)',
            'already_small' => 'già ben compressa, originale mantenuto',
        ],
    ],

    'image-resizer' => [
        'name' => 'Ridimensiona immagini',
        'title' => 'Ridimensiona immagini online - Cambia larghezza e altezza in pixel',
        'description' => 'Ridimensiona un\'immagine JPG, PNG o WebP a una larghezza e un\'altezza esatte in pixel, mantenendo se vuoi le proporzioni. Funziona nel browser.',
        'faq' => [
            [
                'question' => 'Come mantengo le proporzioni?',
                'answer' => 'Inserisci solo la larghezza o solo l\'altezza e lascia l\'altro valore a 0: verrà calcolato automaticamente. Se imposti entrambi e scegli Mantieni proporzioni, l\'immagine rientra in quelle dimensioni.',
            ],
            [
                'question' => 'Posso ingrandire un\'immagine?',
                'answer' => 'Sì, fino a 10.000 pixel per lato. Ingrandire non aggiunge dettagli, quindi un\'immagine piccola apparirà più sfocata.',
            ],
            [
                'question' => 'Che formato ottengo?',
                'answer' => 'Lo stesso della tua immagine: JPG resta JPG, PNG resta PNG e WebP resta WebP. Gli altri formati, come GIF, vengono salvati in PNG.',
            ],
            [
                'question' => 'L\'immagine viene caricata?',
                'answer' => 'No. Viene ridimensionata nel browser e non lascia mai il tuo dispositivo.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il browser non riesce ad aprire questa immagine. Prova con un file PNG, JPG, GIF o WebP',
            'size_required' => 'Inserisci una larghezza, un\'altezza o entrambe',
            'too_large' => 'Il risultato può essere al massimo di :max pixel per lato',
            'original_size' => 'era :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Convertitore di immagini',
        'title' => 'Convertitore di immagini - Converti PNG, JPG e WebP online',
        'description' => 'Converti immagini tra PNG, JPG e WebP nel browser: da WebP a PNG, da PNG a JPG, da JPG a WebP e altro. Non viene caricato nulla.',
        'faq' => [
            [
                'question' => 'Quali formati posso convertire?',
                'answer' => 'Qualsiasi immagine che il browser riesca ad aprire, tra cui PNG, JPG, GIF, WebP, SVG, BMP e AVIF, in PNG, JPG o WebP.',
            ],
            [
                'question' => 'Che succede alla trasparenza?',
                'answer' => 'PNG e WebP la mantengono. JPG non supporta la trasparenza, quindi le aree trasparenti vengono riempite con il colore di sfondo che scegli.',
            ],
            [
                'question' => 'Cosa cambia l\'impostazione Qualità?',
                'answer' => 'Il livello di compressione di JPG e WebP. Una qualità più bassa produce un file più piccolo. PNG è lossless, quindi la qualità non si applica.',
            ],
            [
                'question' => 'Le GIF animate sono supportate?',
                'answer' => 'Viene convertito solo il primo fotogramma.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il browser non riesce ad aprire questa immagine. Prova con un file PNG, JPG, GIF o WebP',
            'format_unsupported' => 'il browser non può salvare questo formato, salvato come PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Ruota e capovolgi immagine',
        'title' => 'Ruota immagine online - Ruota di 90° e capovolgi le immagini',
        'description' => 'Ruota un\'immagine di 90°, 180° o 270° e capovolgila in orizzontale o in verticale per specchiarla. Funziona nel browser, non viene caricato nulla.',
        'faq' => [
            [
                'question' => 'Perché la mia foto è di lato?',
                'answer' => 'Gli smartphone salvano separatamente dall\'immagine l\'orientamento con cui sono stati tenuti, e alcune app lo ignorano. Ruota qui la foto e scaricala per correggerla in modo definitivo.',
            ],
            [
                'question' => 'Come faccio a specchiare un\'immagine?',
                'answer' => 'Attiva Capovolgi in orizzontale per scambiare destra e sinistra, come in uno specchio. Capovolgi in verticale la mette sottosopra.',
            ],
            [
                'question' => 'Ruotare riduce la qualità?',
                'answer' => 'Le immagini PNG conservano ogni pixel. JPG e WebP vengono salvati di nuovo ad alta qualità, quindi la differenza è molto difficile da notare.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il browser non riesce ad aprire questa immagine. Prova con un file PNG, JPG, GIF o WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 in immagine',
        'title' => 'Decodificatore online da Base64 a immagine',
        'description' => 'Incolla un Base64 o un data URL per visualizzare l\'anteprima dell\'immagine, vederne le dimensioni e scaricarla come file.',
        'faq' => [
            [
                'question' => 'Serve il prefisso data:image/...?',
                'answer' => 'No. Funziona anche il Base64 semplice. Il tipo di immagine viene riconosciuto dai primi byte del file.',
            ],
            [
                'question' => 'Quali formati sono supportati?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO e AVIF, purché il tuo browser sia in grado di visualizzarli.',
            ],
        ],
        'labels' => [
            'invalid' => 'Questo non è un Base64 valido',
            'not_image' => 'Questo Base64 non contiene un\'immagine che il tuo browser possa mostrare',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binario in testo',
        'title' => 'Convertitore online da binario a testo e ASCII',
        'description' => 'Converti codici ASCII binari, esadecimali, ottali o decimali in testo e viceversa. Supporta UTF-8 ed emoji.',
        'faq' => [
            [
                'question' => 'A cosa serve il formato Decimale?',
                'answer' => 'Legge e scrive i codici dei caratteri, ad esempio 72 105 per "Hi". Sono i codici ASCII per il testo in inglese e i punti di codice Unicode per tutto il resto.',
            ],
            [
                'question' => 'Devo inserire spazi tra i byte?',
                'answer' => 'No. Una lunga sequenza come 0100100001101001 viene suddivisa automaticamente in byte da 8 bit.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" non è valido per questo formato',
            'byte_range' => '":token" è più grande di un byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Cifra e decifra testo',
        'title' => 'Cifrare e decifrare testo online con AES-256',
        'description' => 'Cifra un testo con una password usando AES-256-GCM, poi decifralo con la stessa password.',
        'faq' => [
            [
                'question' => 'Quanto è sicura la cifratura?',
                'answer' => 'Usa AES-256-GCM. La chiave viene generata dalla tua password con PBKDF2-SHA-256 e 250.000 iterazioni, più un salt casuale, quindi conta soprattutto una password lunga.',
            ],
            [
                'question' => 'Perché il risultato è diverso ogni volta?',
                'answer' => 'Ogni volta vengono usati un nuovo salt e un nuovo IV casuali, quindi lo stesso testo non viene mai cifrato nello stesso modo. Ognuno dei risultati può essere decifrato.',
            ],
            [
                'question' => 'Posso decifrare testi creati da altri strumenti?',
                'answer' => 'Solo i testi creati da questo strumento. Altri strumenti usano formati diversi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Il tuo browser non supporta la cifratura in questa pagina. Usa una pagina sicura (https).',
            'password_required' => 'Inserisci una password',
            'invalid' => 'Questo non è un testo cifrato con questo strumento',
            'wrong_password' => 'Password errata, oppure il testo è stato modificato',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Generatore di emoji casuali',
        'title' => 'Generatore di emoji casuali - Scegli emoji a caso',
        'description' => 'Ottieni emoji casuali da tutte le categorie oppure solo da faccine, animali, cibo, bandiere e altro.',
        'faq' => [
            [
                'question' => 'Le scelte sono davvero casuali?',
                'answer' => 'Sì. Usano il generatore di numeri casuali sicuro del tuo browser.',
            ],
            [
                'question' => 'Perché alcune emoji hanno un aspetto diverso?',
                'answer' => 'Ogni sistema disegna le emoji con il proprio carattere, quindi appaiono leggermente diverse su Apple, Android e Windows.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generatore di codici 2FA',
        'title' => 'Generatore di codici 2FA - Ottieni codici 2FA da una chiave segreta (TOTP)',
        'description' => 'Incolla una chiave segreta 2FA o un link otpauth:// e ottieni il codice a due fattori attuale di 6 cifre. I codici vengono generati nel tuo browser e si aggiornano automaticamente.',
        'faq' => [
            [
                'question' => 'Il mio segreto 2FA viene inviato da qualche parte?',
                'answer' => 'No. I codici vengono calcolati nel tuo browser con la Web Crypto API. Il tuo segreto non viene mai inviato ai nostri server né salvato.',
            ],
            [
                'question' => 'Dove trovo la mia chiave segreta 2FA?',
                'answer' => 'Quando attivi l\'autenticazione a due fattori, la maggior parte dei siti mostra un codice QR con un link tipo "Non riesci a scansionarlo?" che rivela la chiave, una stringa di lettere A–Z e cifre 2–7.',
            ],
            [
                'question' => 'Perché il mio codice viene rifiutato?',
                'answer' => 'I codici dipendono dall\'ora, quindi controlla che l\'orologio del tuo dispositivo sia corretto. Verifica anche cifre, periodo e algoritmo se il sito usa impostazioni non standard.',
            ],
            [
                'question' => 'Posso usarlo per più account?',
                'answer' => 'Sì. Inserisci ogni segreto o link otpauth:// su una riga separata per vedere tutti i codici contemporaneamente.',
            ],
            [
                'question' => 'Devo usarlo al posto di un\'app di autenticazione?',
                'answer' => 'Usalo per testare un segreto, configurare un account o ottenere un codice quando non hai il telefono a portata di mano. Per gli accessi di ogni giorno, conserva i tuoi segreti in un\'app di autenticazione o in un gestore di password.',
            ],
        ],
        'labels' => [
            'empty' => 'Incolla a sinistra una chiave segreta 2FA o un link otpauth:// per vedere il relativo codice.',
            'next' => 'Prossimo:',
            'refreshes' => 'Nuovo codice tra :seconds secondi',
            'invalid_secret' => 'Segreto 2FA non valido: :value. Usa lettere A–Z e cifre 2–7.',
            'invalid_uri' => 'Impossibile leggere questo link otpauth://.',
            'hotp_unsupported' => 'Sono supportati solo i codici basati sul tempo (otpauth://totp).',
            'needs_https' => 'Il tuo browser consente di usare questo strumento solo su una pagina sicura (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Generatore di codici QR',
        'title' => 'Generatore di codici QR gratis - Crea codici QR in SVG o PNG',
        'description' => 'Trasforma un link, un testo, i dati di accesso a una rete Wi-Fi o un biglietto da visita in un codice QR. Scegli colori, dimensioni e correzione degli errori, poi scaricalo in SVG o PNG. Senza registrazione e senza filigrana.',
        'faq' => [
            [
                'question' => 'Questi codici QR scadono?',
                'answer' => 'No. Il testo è memorizzato nel codice QR stesso, non su un server, quindi funziona finché il contenuto è valido. Non c\'è nessun reindirizzamento con tracciamento che possa essere disattivato.',
            ],
            [
                'question' => 'Devo scaricare SVG o PNG?',
                'answer' => 'SVG è un\'immagine vettoriale che resta nitida a qualsiasi dimensione, quindi è ideale per la stampa e per i programmi di grafica. PNG è un\'immagine a pixel che funziona ovunque, ad esempio in documenti, chat e siti web.',
            ],
            [
                'question' => 'Quale livello di correzione degli errori devo scegliere?',
                'answer' => 'Medio va bene per la maggior parte degli usi. Scegli Alto se il codice sarà stampato in piccolo, rischia di sporcarsi o avrà un logo sopra. Basso genera il codice più piccolo per testi lunghi mostrati su uno schermo.',
            ],
            [
                'question' => 'Quanto testo entra in un codice QR?',
                'answer' => 'Fino a 2.953 byte di testo con il livello Basso, oppure 7.089 cifre. Più contenuto inserisci, più il codice diventa fitto e difficile da scansionare, quindi usa link brevi.',
            ],
            [
                'question' => 'Posso cambiare i colori?',
                'answer' => 'Sì. Inserisci qualsiasi colore HEX, ma mantieni il codice scuro su sfondo chiaro con un forte contrasto. Molti lettori non riescono a leggere codici chiari su sfondo scuro.',
            ],
            [
                'question' => 'Il mio testo viene inviato da qualche parte?',
                'answer' => 'No. Il codice QR viene creato nel tuo browser, quindi il testo, comprese le password Wi-Fi, non arriva mai ai nostri server.',
            ],
            [
                'question' => 'Posso aggiungere il mio logo?',
                'answer' => 'Sì. Fai clic su Apri file accanto a Logo e scegli un\'immagine. Viene posizionata al centro del codice e il codice passa alla correzione degli errori Alta, così può essere comunque scansionato. Mantieni la dimensione del logo al 30% o meno e prova il codice con il tuo smartphone.',
            ],
        ],
        'labels' => [
            'details' => 'Versione :version · :modules × :modules moduli',
            'too_long' => 'Questo testo è troppo lungo per un codice QR. Con questo livello di correzione degli errori il limite è di :limit byte. Accorcia il testo o scegli un livello più basso.',
            'invalid_color' => '":value" non è un colore valido. Usa un codice HEX come #000000.',
            'logo_level' => 'Correzione degli errori alta (logo)',
            'invalid_logo' => 'Il logo deve essere un file immagine, ad esempio PNG, JPG o SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Generatore di QR code bancario per il Vietnam',
        'title' => 'Generatore di QR code bancario per il Vietnam - Crea un QR code per bonifico (statico o dinamico)',
        'description' => 'Crea un QR code per bonifico bancario che può essere scansionato da qualsiasi app di home banking vietnamita. Scegli la banca, inserisci il numero di conto e aggiungi importo e causale per ottenere un QR code dinamico.',
        'faq' => [
            [
                'question' => 'Qual è la differenza tra un QR code statico e uno dinamico?',
                'answer' => 'Un QR code statico contiene solo la banca e il numero di conto, quindi è chi paga a digitare l\'importo. Lo stampi una volta e lo usi per ogni pagamento. Un QR code dinamico contiene anche l\'importo, quindi chi paga deve solo confermare il bonifico. Creane uno nuovo per ogni ordine o fattura.',
            ],
            [
                'question' => 'Quali app possono scansionarlo?',
                'answer' => 'Tutte le app bancarie in Vietnam che supportano i bonifici NAPAS 247, tra cui Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB e VPBank, oltre a portafogli digitali come MoMo e ZaloPay.',
            ],
            [
                'question' => 'Un QR code dinamico scade?',
                'answer' => 'No. Qui "dinamico" significa che il codice include l\'importo, non che è memorizzato online. I dati sono contenuti nel codice stesso, quindi funziona finché il conto resta aperto.',
            ],
            [
                'question' => 'Perché gli accenti vengono rimossi dalla causale del bonifico?',
                'answer' => 'Le banche accettano nella causale solo lettere senza accenti, cifre e spazi, quindi "Thanh toán" diventa "Thanh toan". La causale può contenere fino a 50 caratteri.',
            ],
            [
                'question' => 'Devo inserire il nome del titolare del conto?',
                'answer' => 'No. L\'app bancaria di chi paga cerca il nome a partire dalla banca e dal numero di conto e lo mostra prima della conferma del bonifico, così chi paga può verificarlo.',
            ],
            [
                'question' => 'I miei dati bancari vengono inviati da qualche parte?',
                'answer' => 'No. Il QR code viene creato nel tuo browser, quindi numero di conto, importo e causale non raggiungono mai i nostri server.',
            ],
            [
                'question' => 'A cosa serve l\'ID transazione?',
                'answer' => 'Usalo per un numero di ordine, fattura o prenotazione, così puoi associare ogni pagamento. Viene salvato nel campo di riferimento del QR code e aggiunto anche all\'inizio della causale, perché la maggior parte delle banche mostra solo la causale nell\'estratto conto. Usa solo lettere e cifre, fino a 25 caratteri.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Il numero del tuo conto nell\'app bancaria, senza spazi. Non il numero della carta.',
            'hint_type_static' => 'Contiene solo il tuo conto. Chi paga digita l\'importo, quindi puoi stamparlo una volta e riutilizzarlo.',
            'hint_type_dynamic' => 'Include l\'importo, quindi chi paga deve solo confermare. Crea un nuovo codice per ogni pagamento.',
            'hint_transaction_id' => 'Un numero di ordine o di fattura, per associare il pagamento. Viene aggiunto all\'inizio della causale del bonifico.',
            'hint_note' => 'Mostrata nel bonifico. Gli accenti vengono rimossi automaticamente.',
            'placeholder_account' => 'es. 0123456789',
            'placeholder_amount' => 'es. 250000',
            'placeholder_transaction_id' => 'es. DH1024',
            'placeholder_note' => 'es. Pagamento ordine',
            'any_amount' => 'Importo inserito da chi paga',
            'invalid_account' => 'Inserisci un numero di conto valido: fino a 19 tra lettere e cifre.',
            'invalid_bank' => 'Scegli una banca dall\'elenco.',
            'invalid_amount' => 'Inserisci un importo per un QR code dinamico, oppure scegli Statico per lasciare che sia chi paga a inserirlo.',
            'note_too_long' => 'L\'ID transazione e la causale del bonifico insieme possono contenere al massimo :max caratteri.',
            'invalid_transaction_id' => 'L\'ID transazione può contenere solo lettere e cifre, fino a :max caratteri.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Numeri in lettere',
        'title' => 'Convertitore da numeri a lettere online',
        'description' => 'Scrivi per esteso i numeri in lettere in inglese, spagnolo, vietnamita o giapponese, inclusi i decimali.',
        'faq' => [
            [
                'question' => 'Quanto può essere grande il numero da convertire?',
                'answer' => 'Fino a 30 cifre, con un numero qualsiasi di decimali.',
            ],
            [
                'question' => 'Come si leggono i decimali?',
                'answer' => 'Cifra per cifra dopo la virgola, ad esempio "tre virgola uno quattro" per 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'too_large' => 'I numeri possono avere al massimo :digits cifre',
        ],
    ],

    'toml-validator' => [
        'name' => 'Validatore TOML',
        'title' => 'Validatore TOML online - Controlla la sintassi TOML',
        'description' => 'Controlla i file TOML, come Cargo.toml o pyproject.toml, per individuare errori di sintassi, con riga e colonna esatte.',
        'faq' => [
            [
                'question' => 'Quale versione di TOML è supportata?',
                'answer' => 'TOML 1.0, la versione attuale usata da Cargo, Poetry, uv e della maggior parte degli altri strumenti.',
            ],
            [
                'question' => 'Il mio file viene caricato?',
                'answer' => 'No. Il file viene analizzato nel tuo browser.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML non valido',
            'location' => 'riga :line, colonna :column',
            'valid' => 'TOML valido.',
            'summary' => ':tables tabelle e :keys chiavi.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Validatore JavaScript',
        'title' => 'Validatore JavaScript online - Controlla la sintassi JS',
        'description' => 'Trova errori di sintassi JavaScript con riga e colonna esatte. Il tuo codice viene solo analizzato, mai eseguito.',
        'faq' => [
            [
                'question' => 'Il mio codice viene eseguito?',
                'answer' => 'No. Viene solo analizzato con il parser acorn, quindi nulla al suo interno viene eseguito.',
            ],
            [
                'question' => 'Controlla bug o stile?',
                'answer' => 'No. Controlla solo la sintassi: parentesi, virgole, parole chiave e così via. Un linter come ESLint trova bug e problemi di stile.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript non valido',
            'location' => 'riga :line, colonna :column',
            'valid' => 'Nessun errore di sintassi trovato.',
            'summary' => 'Analizzato come :type con :statements istruzioni di primo livello.',
            'module' => 'un modulo',
            'script' => 'uno script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formattatore Lua',
        'title' => 'Formattatore e beautifier Lua online',
        'description' => 'Formatta il codice Lua con indentazione e spaziatura coerenti. Usa StyLua, il popolare formattatore per Lua.',
        'faq' => [
            [
                'question' => 'Quali versioni di Lua sono supportate?',
                'answer' => 'Lua da 5.1 a 5.4 e Luau (Roblox).',
            ],
            [
                'question' => 'Il mio codice viene caricato online?',
                'answer' => 'No. StyLua funziona nel tuo browser come WebAssembly, quindi il codice resta sul tuo dispositivo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Impossibile formattare il codice Lua',
            'location' => 'riga :line, colonna :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Convertitore da JSON a JSONL',
        'title' => 'Convertitore da JSON a JSONL (JSON Lines) online',
        'description' => 'Trasforma un array JSON in JSON Lines, con un oggetto per riga, oppure riconverti JSONL in un array JSON.',
        'faq' => [
            [
                'question' => 'Che cos\'è JSONL?',
                'answer' => 'JSON Lines è un formato di testo con un valore JSON per riga. Viene usato per log, esportazioni di dati e dataset di machine learning perché può essere letto riga per riga.',
            ],
            [
                'question' => 'E se il mio JSON non è un array?',
                'answer' => 'Un singolo oggetto diventa una singola riga.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON non valido',
            'location' => 'riga :line, colonna :column',
            'invalid_line' => 'JSON non valido alla riga :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Convertitore da TOML a JSON',
        'title' => 'Convertitore da TOML a JSON online',
        'description' => 'Converti i file di configurazione TOML in JSON. Sono supportate tabelle, array di tabelle e date.',
        'faq' => [
            [
                'question' => 'Come vengono convertite le date TOML?',
                'answer' => 'Le date e gli orari diventano stringhe ISO 8601, perché JSON non ha un tipo data.',
            ],
            [
                'question' => 'Il mio file viene caricato online?',
                'answer' => 'No. La conversione viene eseguita nel tuo browser.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML non valido',
            'location' => 'riga :line, colonna :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Convertitore da JSON a TOML',
        'title' => 'Convertitore da JSON a TOML online',
        'description' => 'Converti JSON in TOML per i file di configurazione. Gli oggetti annidati diventano tabelle.',
        'faq' => [
            [
                'question' => 'Cosa succede ai valori null?',
                'answer' => 'TOML non ha null, quindi le chiavi con valori null vengono omesse.',
            ],
            [
                'question' => 'Perché il JSON deve essere un oggetto?',
                'answer' => 'Un documento TOML è sempre una tabella di chiavi, quindi il livello superiore del JSON deve essere un oggetto, non un array o un singolo valore.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON non valido',
            'location' => 'riga :line, colonna :column',
            'needs_object' => 'Il livello superiore deve essere un oggetto JSON, ad esempio {"name": "app"}.',
            'cannot_convert' => 'Impossibile convertire in TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Convertitore da HTML a JSX',
        'title' => 'Convertitore da HTML a JSX per React',
        'description' => 'Converti HTML in JSX per React: className, htmlFor, oggetti style, attributi in camelCase e tag auto-chiudenti.',
        'faq' => [
            [
                'question' => 'Cosa cambia?',
                'answer' => 'class diventa className, for diventa htmlFor, gli stili inline diventano oggetti, attributi come tabindex diventano camelCase, i tag void vengono chiusi automaticamente e i commenti diventano commenti JSX.',
            ],
            [
                'question' => 'L\'HTML viene eseguito?',
                'answer' => 'No. Viene analizzato in un template inerte, quindi script e gestori di eventi non vengono mai eseguiti.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generatore di tabelle Markdown',
        'title' => 'Generatore di tabelle Markdown da Excel o CSV',
        'description' => 'Incolla le celle da Excel, Google Fogli o CSV e ottieni una tabella Markdown con allineamento ordinato.',
        'faq' => [
            [
                'question' => 'Dove funziona la tabella?',
                'answer' => 'Su GitHub, GitLab, Notion, Obsidian e ovunque sia supportata la sintassi delle tabelle Markdown di GitHub (GitHub-flavored Markdown).',
            ],
            [
                'question' => 'E il carattere | nelle mie celle?',
                'answer' => 'Viene sostituito con \\| così da non rompere la tabella.',
            ],
        ],
        'labels' => [
            'empty' => 'Nessuna riga trovata',
            'column' => 'Colonna :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generatore di tabelle LaTeX',
        'title' => 'Generatore di tabelle LaTeX da Excel o CSV',
        'description' => 'Incolla le celle da un foglio di calcolo o da un CSV e ottieni un tabular LaTeX, con i caratteri speciali escapati.',
        'faq' => [
            [
                'question' => 'I caratteri speciali vengono gestiti?',
                'answer' => 'Sì. Caratteri come &, %, $, # e _ vengono escapati così la tabella compila correttamente.',
            ],
            [
                'question' => 'Posso rimuovere i bordi?',
                'answer' => 'Sì. Disattiva Bordi per ottenere una tabella pulita con una linea sotto l\'intestazione.',
            ],
        ],
        'labels' => [
            'empty' => 'Nessuna riga trovata',
            'caption' => 'Didascalia della tabella',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Convertitore da pollici a pixel',
        'title' => 'Convertitore da pollici a pixel (e da pixel a pollici)',
        'description' => 'Converti pollici in pixel e viceversa con qualsiasi DPI, per schermi, stampa e dimensioni delle immagini.',
        'faq' => [
            [
                'question' => 'Quale DPI devo usare?',
                'answer' => '96 per CSS e la maggior parte degli schermi, 72 per i Mac meno recenti e alcuni strumenti di design, e 300 per la stampa.',
            ],
            [
                'question' => 'Posso convertire molti valori?',
                'answer' => 'Sì. Inserisci un valore per riga.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'Il DPI deve essere maggiore di 0',
            'invalid' => 'Non è un numero: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Convertitore di numeri romani',
        'title' => 'Convertitore di numeri romani e di date per tatuaggi',
        'description' => 'Converti numeri in numeri romani e viceversa, e trasforma le date in numeri romani per tatuaggi e incisioni.',
        'faq' => [
            [
                'question' => 'Come scrivo una data in numeri romani?',
                'answer' => 'Inseriscila con punti, barre o trattini, ad esempio 12.25.2020. Ogni parte viene convertita e i separatori vengono mantenuti: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Qual è il numero più grande?',
                'answer' => '3999 (MMMCMXCIX), il numero più grande nei numeri romani standard.',
            ],
        ],
        'labels' => [
            'range' => 'Il valore :value non è nell\'intervallo consentito. I numeri romani vanno da 1 a 3999.',
            'invalid' => 'Non è un numero né un numero romano: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Calcolatore della velocità di riproduzione',
        'title' => 'Calcolatore della velocità di riproduzione per video e podcast',
        'description' => 'Scopri quanto dura un video, un corso o un podcast a 1,25×, 1,5×, 2× o a qualsiasi altra velocità.',
        'faq' => [
            [
                'question' => 'Quali formati di tempo posso inserire?',
                'answer' => '1:23:45, 23:45, un numero di secondi oppure 1h 20m 30s.',
            ],
            [
                'question' => 'Posso sommare una playlist?',
                'answer' => 'Inserisci una durata per riga per vedere ciascuna alla nuova velocità.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è una durata: :value',
            'saves' => 'fa risparmiare :time',
            'adds' => 'aggiunge :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Stringa multilinea JSON',
        'title' => 'Convertitore di stringhe multilinea JSON - Escape del testo per JSON',
        'description' => 'Trasforma un testo su più righe in una stringa JSON con \\n e virgolette escape, oppure riporta una stringa JSON al testo originale.',
        'faq' => [
            [
                'question' => 'Perché le stringhe JSON non possono occupare più righe?',
                'answer' => 'JSON non consente interruzioni di riga dirette nelle stringhe. Devono essere scritte come \\n, e le virgolette come \\".',
            ],
            [
                'question' => 'Posso convertire di nuovo?',
                'answer' => 'Sì. Scegli Decodifica, oppure premi Scambia, per riportare una stringa JSON al testo normale.',
            ],
        ],
        'labels' => [
            'invalid' => 'Questa non è una stringa JSON valida',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Da multilinea a riga singola',
        'title' => 'Convertitore da multilinea a riga singola - Unisci le righe online',
        'description' => 'Unisci più righe in un\'unica riga con uno spazio, una virgola o un altro separatore.',
        'faq' => [
            [
                'question' => 'Posso creare un elenco separato da virgole?',
                'answer' => 'Sì. Scegli Virgola oppure Virgola + spazio come separatore.',
            ],
            [
                'question' => 'Cosa fa Rimuovi spazi dalle righe?',
                'answer' => 'Elimina gli spazi all\'inizio e alla fine di ogni riga e rimuove le righe vuote.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generatore di testo piccolo',
        'title' => 'Generatore di testo piccolo - ᴛᴇsᴛᴏ ᴘɪᴄᴄᴏʟᴏ, apice e pedice',
        'description' => 'Crea testo piccolo con maiuscoletto, lettere in apice e in pedice da incollare ovunque.',
        'faq' => [
            [
                'question' => 'Perché alcune lettere restano normali?',
                'answer' => 'Unicode non ha una versione piccola di ogni lettera, soprattutto per il pedice. Queste lettere vengono mantenute così come sono.',
            ],
            [
                'question' => 'Dove posso usarlo?',
                'answer' => 'Nelle biografie dei social media, nei nomi utente, nelle chat e nei documenti. È testo Unicode semplice, non un carattere tipografico.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Maiuscoletto',
            'superscript' => 'Apice',
            'subscript' => 'Pedice',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generatore di testo verticale',
        'title' => 'Generatore di testo verticale - Scrivi il testo dall\'alto verso il basso',
        'description' => 'Scrivi il testo in verticale, dall\'alto verso il basso. Ogni riga diventa una colonna, da sinistra a destra o da destra a sinistra.',
        'faq' => [
            [
                'question' => 'Come creo più colonne?',
                'answer' => 'Scrivi ogni colonna su una riga di input separata.',
            ],
            [
                'question' => 'Funziona con il giapponese e il cinese?',
                'answer' => 'Sì. Scegli Da destra a sinistra per il tradizionale layout verticale.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generatore di testo glitch',
        'title' => 'Generatore di testo glitch - Testo Zalgo inquietante',
        'description' => 'Trasforma il testo in un inquietante testo glitch (Zalgo) con segni Unicode sovrapposti. Copialo e incollalo ovunque.',
        'faq' => [
            [
                'question' => 'Come funziona il testo glitch?',
                'answer' => 'I segni combinanti Unicode vengono aggiunti sopra, attraverso e sotto ogni lettera. Si sovrappongono e invadono le righe vicine.',
            ],
            [
                'question' => 'Sarà visibile ovunque?',
                'answer' => 'La maggior parte delle app lo mostra, ma alcuni siti limitano o rimuovono i segni combinanti. Usa Intensità bassa per i risultati migliori.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Indice di leggibilità',
        'title' => 'Calcolatore di leggibilità Flesch-Kincaid e livello di scolarità',
        'description' => 'Ottieni il punteggio di facilità di lettura Flesch e il livello di scolarità Flesch-Kincaid di un testo in inglese.',
        'faq' => [
            [
                'question' => 'Qual è un buon punteggio?',
                'answer' => 'Per i lettori generici, punta a una facilità di lettura di 60 o più, oppure a un livello di scolarità di 8 o meno.',
            ],
            [
                'question' => 'Funziona con altre lingue?',
                'answer' => 'Le formule sono state create per l\'inglese. I risultati per altre lingue non sono affidabili.',
            ],
        ],
        'labels' => [
            'no_words' => 'Inserisci del testo in inglese',
            'reading_ease' => 'Facilità di lettura Flesch',
            'grade_level' => 'Livello di scolarità Flesch-Kincaid',
            'sentences' => 'Frasi',
            'words' => 'Parole',
            'syllables' => 'Sillabe',
            'words_per_sentence' => 'Parole per frase',
            'syllables_per_word' => 'Sillabe per parola',
            'very_easy' => 'Molto facile',
            'easy' => 'Facile',
            'fairly_easy' => 'Abbastanza facile',
            'standard' => 'Linguaggio semplice',
            'fairly_difficult' => 'Abbastanza difficile',
            'difficult' => 'Difficile',
            'very_difficult' => 'Molto difficile',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generatore di colori casuali',
        'title' => 'Generatore di colori casuali - HEX, RGB e HSL',
        'description' => 'Genera colori casuali in HEX, RGB o HSL, partendo da un qualsiasi colore oppure solo da tonalità pastello, vivaci o scure.',
        'faq' => [
            [
                'question' => 'Come vengono scelti i colori?',
                'answer' => 'Tonalità, saturazione e luminosità vengono scelte casualmente all\'interno dell\'intervallo della tonalità che selezioni.',
            ],
            [
                'question' => 'Posso copiare un solo colore?',
                'answer' => 'Sì. Fai clic su un campione per copiarne il valore.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generatore di password memorabili',
        'title' => 'Generatore di password memorabili - Passphrase casuali',
        'description' => 'Crea password sicure composte da parole casuali, facili da ricordare e da digitare.',
        'faq' => [
            [
                'question' => 'Queste password sono sicure?',
                'answer' => 'Sì, se sono abbastanza lunghe. Ogni parola aggiunge circa 8,8 bit di casualità; 5 parole con un numero danno circa 51 bit. Usa 6 o più parole per gli account importanti.',
            ],
            [
                'question' => 'Le password vengono inviate da qualche parte?',
                'answer' => 'No. Vengono generate nel tuo browser con il suo generatore sicuro di numeri casuali.',
            ],
        ],
        'labels' => [
            'strength' => 'Ogni password ha circa :bits bit di casualità.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generatore di nomi utente',
        'title' => 'Generatore casuale di nomi utente per giochi e Twitch',
        'description' => 'Genera nomi utente unici per giochi, Twitch, social media o account di prova.',
        'faq' => [
            [
                'question' => 'Come vengono creati i nomi?',
                'answer' => 'Vengono combinati un aggettivo e un sostantivo casuali, con un numero facoltativo per renderli più unici.',
            ],
            [
                'question' => 'Questi nomi sono disponibili?',
                'answer' => 'Sono casuali, quindi verifica sul sito che vuoi usare.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generatore Sì o No',
        'title' => 'Generatore Sì o No - Decisore casuale',
        'description' => 'Non riesci a decidere? Ottieni una risposta casuale sì o no, con "forse" come opzione.',
        'faq' => [
            [
                'question' => 'La risposta è davvero casuale?',
                'answer' => 'Sì. Ogni risposta ha la stessa probabilità ed è scelta con il generatore sicuro di numeri casuali del tuo browser.',
            ],
            [
                'question' => 'Può rispondere forse?',
                'answer' => 'Sì. Attiva l\'opzione Includi "Forse".',
            ],
        ],
        'labels' => [
            'yes' => 'Sì',
            'no' => 'No',
            'maybe' => 'Forse',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generatore di Obbligo o Verità',
        'title' => 'Generatore di Obbligo o Verità - Domande e sfide casuali',
        'description' => 'Ottieni domande di verità e sfide casuali per feste e serate di giochi. Adatto a tutta la famiglia.',
        'faq' => [
            [
                'question' => 'Le domande sono adatte a tutta la famiglia?',
                'answer' => 'Sì. Tutte le domande e le sfide sono adatte ad amici e familiari.',
            ],
            [
                'question' => 'In quale lingua sono le domande?',
                'answer' => 'Le domande e le sfide sono in inglese.',
            ],
        ],
        'labels' => [
            'truth' => 'Verità',
            'dare' => 'Obbligo',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Scioglilingua casuale',
        'title' => 'Generatore casuale di scioglilingua',
        'description' => 'Ottieni un classico scioglilingua inglese casuale per esercitare la pronuncia o sfidare gli amici.',
        'faq' => [
            [
                'question' => 'Come devo usarli?',
                'answer' => 'Ripeti ciascuno tre volte, un po\' più velocemente ogni volta. Sono ottimi per esercitare la parola e per riscaldarsi prima di un intervento in pubblico.',
            ],
            [
                'question' => 'In quale lingua sono?',
                'answer' => 'Sono i classici scioglilingua inglesi.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Generatore casuale di proverbi',
        'title' => 'Generatore casuale di proverbi - Proverbi inglesi',
        'description' => 'Ottieni un proverbio inglese tradizionale casuale per ispirazione, lezioni o spunti di scrittura.',
        'faq' => [
            [
                'question' => 'Da dove provengono i proverbi?',
                'answer' => 'Sono detti tradizionali inglesi molto noti.',
            ],
            [
                'question' => 'Posso ottenerne un altro?',
                'answer' => 'Sì. Clicca su Genera per un nuovo proverbio.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Generatore casuale di quiz di cultura generale',
        'title' => 'Domande casuali di cultura generale con risposte',
        'description' => 'Ottieni domande casuali di cultura generale con risposte per quiz e serate di gioco.',
        'faq' => [
            [
                'question' => 'Quali argomenti sono trattati?',
                'answer' => 'Scienza, geografia, natura, corpo umano, numeri e molto altro.',
            ],
            [
                'question' => 'In quale lingua sono le domande?',
                'answer' => 'Le domande sono in inglese.',
            ],
        ],
        'labels' => [
            'question' => 'Domanda',
            'answer' => 'Risposta',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Generatore casuale di parole',
        'title' => 'Generatore casuale di parole - Sostantivi, parole francesi e spagnole',
        'description' => 'Ottieni sostantivi, aggettivi o verbi inglesi casuali, oppure parole francesi e spagnole con il loro significato.',
        'faq' => [
            [
                'question' => 'A cosa posso usare le parole casuali?',
                'answer' => 'Spunti per disegni, idee per la scrittura, giochi di parole, nomi ed esercizio di lingua.',
            ],
            [
                'question' => 'Le parole francesi e spagnole hanno una traduzione?',
                'answer' => 'Sì. Ogni parola mostra il suo significato in inglese tra parentesi.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Generatore casuale di nomi giapponesi',
        'title' => 'Generatore casuale di nomi giapponesi con kanji',
        'description' => 'Ottieni nomi giapponesi casuali in kanji con la loro lettura in rōmaji, usando cognomi e nomi di battesimo comuni.',
        'faq' => [
            [
                'question' => 'Sono nomi giapponesi reali?',
                'answer' => 'Sì. Combinano cognomi giapponesi comuni e nomi di battesimo popolari.',
            ],
            [
                'question' => 'Perché il cognome viene prima?',
                'answer' => 'In giapponese il cognome viene prima. Il rōmaji tra parentesi usa l\'ordine nome-cognome comune in inglese.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generatore di nomi fantasy',
        'title' => 'Generatore di nomi fantasy - Nomi per nani, maghi, vampiri e D&D',
        'description' => 'Crea nomi per personaggi fantasy: elfi, nani, maghi, vampiri, dragonidi, tiefling, dei e molto altro.',
        'faq' => [
            [
                'question' => 'I nomi sono unici?',
                'answer' => 'Sono costruiti con sillabe e titoli, quindi ottieni molte nuove combinazioni.',
            ],
            [
                'question' => 'Posso usarli nel mio gioco o libro?',
                'answer' => 'Sì. I nomi sono generati, quindi usali come preferisci.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generatore di nomi di luoghi',
        'title' => 'Generatore di nomi di città, regni e scuole fantasy',
        'description' => 'Genera nomi per città, regni, luoghi di interesse, scuole di magia e scuole, oltre a idee per l\'ambientazione di storie.',
        'faq' => [
            [
                'question' => 'Che cos\'è l\'ambientazione di una storia?',
                'answer' => 'Un\'idea in una sola riga su dove si svolge una storia, come una città volante in cui non piove da cento anni.',
            ],
            [
                'question' => 'Posso usare i nomi nel mio gioco o nel mio libro?',
                'answer' => 'Sì. Sono generati, quindi puoi usarli come preferisci.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generatore di titoli di libri',
        'title' => 'Generatore di titoli di libri - Fantasy, Mistero, Romance e Fantascienza',
        'description' => 'Trova idee per titoli di libri per storie fantasy, gialle, romantiche, di fantascienza e thriller.',
        'faq' => [
            [
                'question' => 'Sono titoli di libri reali?',
                'answer' => 'No. Sono creati a partire da modelli, anche se un titolo breve potrebbe coincidere con quello di un libro esistente.',
            ],
            [
                'question' => 'Posso scegliere un genere?',
                'answer' => 'Sì, oppure scegli Qualsiasi per un mix.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generatore di costumi per Halloween',
        'title' => 'Generatore casuale di idee per costumi di Halloween',
        'description' => 'Trova idee casuali per costumi di Halloween per una persona o per un intero gruppo.',
        'faq' => [
            [
                'question' => 'Che tipo di idee fornisce?',
                'answer' => 'Una variante originale unita a un personaggio classico, come un vampiro da discoteca o una mummia assonnata.',
            ],
            [
                'question' => 'Ci sono costumi di gruppo?',
                'answer' => 'Sì. Attiva Costume di gruppo per avere idee per amici e famiglie.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generatore casuale di sport',
        'title' => 'Generatore casuale di sport',
        'description' => 'Scegli sport a caso per giochi, lezioni di educazione fisica, spunti per disegni o per provare qualcosa di nuovo.',
        'faq' => [
            [
                'question' => 'Quanti sport ci sono?',
                'answer' => 'Più di 60, dal tiro con l\'arco allo yoga.',
            ],
            [
                'question' => 'Può scegliere senza ripetizioni?',
                'answer' => 'Sì. Ogni elenco non ripete mai uno sport.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Convertitore di lunghezze',
        'title' => 'Convertitore di lunghezze: metri, piedi, pollici, miglia e altro',
        'description' => 'Converti tra lunghezze metriche e imperiali: millimetri, centimetri, metri, chilometri, pollici, piedi, yard, miglia e miglia nautiche.',
        'faq' => [
            [
                'question' => 'Quanti centimetri ci sono in un pollice?',
                'answer' => 'Esattamente 2,54. Dal 1959 il pollice è definito come 25,4 mm.',
            ],
            [
                'question' => 'Posso mescolare unità in un unico elenco?',
                'answer' => 'Sì. Aggiungi un\'unità dopo un numero, come 6 ft o 12 in, e quella riga viene convertita a partire da quell\'unità.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità di partenza e una di arrivo per la conversione',
        ],
    ],

    'weight-converter' => [
        'name' => 'Convertitore di pesi',
        'title' => 'Convertitore di pesi: chilogrammi, libbre, once, stone e altro',
        'description' => 'Converti peso e massa tra grammi, chilogrammi, tonnellate, once, libbre, stone, tonnellate statunitensi e britanniche e carati.',
        'faq' => [
            [
                'question' => 'Quante libbre ci sono in un chilogrammo?',
                'answer' => 'Circa 2,2046. Una libbra equivale esattamente a 0,45359237 kg.',
            ],
            [
                'question' => 'Qual è la differenza tra una tonnellata statunitense e una tonnellata britannica?',
                'answer' => 'Una tonnellata statunitense (short) equivale a 2.000 lb, circa 907 kg. Una tonnellata britannica (long) equivale a 2.240 lb, circa 1.016 kg. Una tonnellata metrica equivale a 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità da cui convertire e in cui convertire',
        ],
    ],

    'volume-converter' => [
        'name' => 'Convertitore di volume',
        'title' => 'Convertitore di volume: litri, galloni, tazze, once liquide e altro',
        'description' => 'Converti i volumi di liquidi e ingredienti da cucina tra millilitri, litri, metri cubi, cucchiaini, cucchiai, tazze, pinte, quarti e galloni statunitensi o britannici.',
        'faq' => [
            [
                'question' => 'I galloni statunitensi e britannici sono uguali?',
                'answer' => 'No. Un gallone statunitense equivale a circa 3,785 L e un gallone britannico (imperiale) a circa 4,546 L. Anche le pinte e le once liquide differiscono, quindi scegli quella giusta.',
            ],
            [
                'question' => 'Quale tazza viene usata?',
                'answer' => 'La tazza consuetudinaria statunitense, pari a 1/16 di gallone statunitense, circa 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità da cui convertire e in cui convertire',
        ],
    ],

    'area-converter' => [
        'name' => 'Convertitore di area',
        'title' => 'Convertitore di area: metri quadrati, piedi quadrati, acri, ettari e altro',
        'description' => 'Converti le aree tra millimetri quadrati, centimetri quadrati, metri quadrati e chilometri quadrati, ettari, pollici quadrati, piedi, iarde e miglia quadrate, e acri.',
        'faq' => [
            [
                'question' => 'Quanti piedi quadrati ci sono in un metro quadrato?',
                'answer' => 'Circa 10,764.',
            ],
            [
                'question' => 'Quanto è grande un acro?',
                'answer' => '43.560 piedi quadrati, circa 4.047 m² o 0,405 ettari.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità da cui convertire e in cui convertire',
        ],
    ],

    'time-converter' => [
        'name' => 'Convertitore di tempo',
        'title' => 'Convertitore di unità di tempo: secondi, minuti, ore, giorni, anni e altro',
        'description' => 'Converti le durate tra nanosecondi, millisecondi, secondi, minuti, ore, giorni, settimane, mesi, anni, decenni e secoli.',
        'faq' => [
            [
                'question' => 'Quanto dura un mese o un anno qui?',
                'answer' => 'Un anno gregoriano medio di 365,2425 giorni, e un mese pari a un dodicesimo di esso, circa 30,44 giorni. Usa i giorni per intervalli di calendario esatti.',
            ],
            [
                'question' => 'Posso convertire un timestamp in una data?',
                'answer' => 'Per questo usa il Convertitore di timestamp Unix. Questo strumento converte durate di tempo.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità da cui convertire e in cui convertire',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Convertitore di temperatura',
        'title' => 'Convertitore di temperatura: Celsius, Fahrenheit, Kelvin e Rankine',
        'description' => 'Converti le temperature tra Celsius, Fahrenheit, Kelvin e Rankine.',
        'faq' => [
            [
                'question' => 'Qual è la formula per convertire Celsius in Fahrenheit?',
                'answer' => '°F = °C × 9/5 + 32. Ad esempio, 20 °C equivalgono a 68 °F.',
            ],
            [
                'question' => 'Posso convertire temperature negative?',
                'answer' => 'Sì. Inserisci il segno meno, come in -40. A -40 le scale Celsius e Fahrenheit coincidono.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità di partenza e una di arrivo',
        ],
    ],

    'speed-converter' => [
        'name' => 'Convertitore di velocità',
        'title' => 'Convertitore di velocità: km/h, mph, m/s, nodi e Mach',
        'description' => 'Converti la velocità tra metri al secondo, chilometri all\'ora, miglia all\'ora, nodi, piedi al secondo e Mach.',
        'faq' => [
            [
                'question' => 'Come si convertono i km/h in mph?',
                'answer' => 'Dividi per 1,609344. Ad esempio, 100 km/h equivalgono a circa 62,14 mph.',
            ],
            [
                'question' => 'Quale velocità corrisponde a Mach 1 qui?',
                'answer' => '343 m/s, la velocità del suono nell\'aria secca a 20 °C. Il valore reale cambia con la temperatura e l\'altitudine.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità di partenza e una di arrivo',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Convertitore di dimensioni dei dati',
        'title' => 'Convertitore di dimensioni dei dati: byte, KB, MB, GB, TB e GiB',
        'description' => 'Converti le dimensioni di file e dischi tra bit, byte, kilobyte, megabyte, gigabyte e terabyte, e le rispettive versioni binarie KiB, MiB, GiB e TiB.',
        'faq' => [
            [
                'question' => 'Perché un disco da 1 TB mostra circa 931 GB?',
                'answer' => 'I produttori di dischi usano unità decimali (1 TB = 10¹² byte), mentre molti sistemi mostrano unità binarie (1 TiB = 2⁴⁰ byte). 1 TB equivale a circa 0,909 TiB, che viene visualizzato come "931 GB".',
            ],
            [
                'question' => 'Qual è la differenza tra b e B?',
                'answer' => 'La b minuscola indica un bit, mentre la B maiuscola indica un byte, pari a 8 bit. Le velocità di rete sono di solito espresse in bit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Non è un numero: :value',
            'invalid_unit' => 'Unità sconosciuta: :value',
            'unknown_unit' => 'Scegli un\'unità di partenza e una di arrivo',
        ],
    ],

    'currency-converter' => [
        'name' => 'Convertitore di valuta',
        'title' => 'Convertitore di valuta: USD, EUR, GBP, JPY, VND e 60 valute',
        'description' => 'Converti denaro tra 60 valute mondiali, tra cui dollaro USA, euro, sterlina, yen e dong vietnamita, con tassi di cambio aggiornati ogni giorno.',
        'faq' => [
            [
                'question' => 'Ogni quanto vengono aggiornati i tassi di cambio?',
                'answer' => 'Una volta al giorno. Sono tassi medi di mercato, a metà tra prezzo di acquisto e di vendita, quindi la tua banca o carta può applicare un tasso leggermente diverso.',
            ],
            [
                'question' => 'Posso condividere una conversione?',
                'answer' => 'Sì. L’indirizzo della pagina conserva importo e valute, quindi puoi salvarlo nei preferiti o inviare il link.',
            ],
        ],
        'labels' => [
            'amount' => 'Importo',
            'rate_updated' => 'Tasso medio di mercato · aggiornato :date',
            'common_amounts' => 'Importi comuni',
            'other_currencies' => 'In altre valute',
            'invalid' => 'Importo non valido: :value',
            'rates_unavailable' => 'Impossibile caricare i tassi di cambio. Controlla la connessione e riprova.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Calcolatore commissioni Etsy',
        'title' => 'Calcolatore commissioni Etsy - Commissioni, profitto e prezzo di pareggio',
        'description' => 'Calcola le commissioni Etsy di inserzione, transazione, elaborazione dei pagamenti e Offsite Ads, e scopri profitto e margine di ogni vendita.',
        'faq' => [
            [
                'question' => 'Quali commissioni addebita Etsy per ogni vendita?',
                'answer' => 'Una commissione di inserzione di 0,20 $, una commissione di transazione del 6,5% sul prezzo dell\'articolo più la spedizione e una commissione di elaborazione del pagamento, pari al 3% + 0,25 $ negli Stati Uniti. Offsite Ads aggiunge il 12% o il 15% quando la vendita arriva da un annuncio.',
            ],
            [
                'question' => 'Cosa devo inserire come costi?',
                'answer' => 'Tutto ciò che l\'articolo ti costa: materiali, imballaggio e spese postali che paghi. Lascia spedizione o costi a 0 se non si applicano.',
            ],
            [
                'question' => 'Che cos\'è il prezzo di pareggio?',
                'answer' => 'Il prezzo minimo dell\'articolo al quale la vendita copre tutte le commissioni Etsy e i tuoi costi, quindi il profitto è pari a zero.',
            ],
            [
                'question' => 'Le commissioni sono sempre esatte?',
                'answer' => 'Seguono le tariffe standard pubblicate da Etsy. Alcuni paesi aggiungono una commissione operativa normativa o una commissione di conversione valuta e l\'IVA non è inclusa, quindi controlla il tuo conto di pagamento Etsy per l\'importo finale.',
            ],
        ],
        'fields' => [
            'price' => 'Prezzo dell\'articolo',
            'shipping' => 'Spedizione addebitata',
            'costs' => 'I tuoi costi',
        ],
        'labels' => [
            'order_total' => 'Totale ordine',
            'total_fees' => 'Commissioni totali',
            'of_order' => ':percent dell\'ordine',
            'costs' => 'I tuoi costi',
            'profit' => 'Profitto',
            'margin' => 'Margine',
            'break_even' => 'Prezzo di pareggio',
            'break_even_hint' => 'Prezzo minimo senza perdite',
            'listing_fee' => 'Commissione di inserzione',
            'transaction_fee' => 'Commissione di transazione',
            'processing_fee' => 'Elaborazione pagamento',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Calcolatore commissioni Shopify',
        'title' => 'Calcolatore commissioni Shopify - Commissioni di transazione e profitto per ordine',
        'description' => 'Calcola le commissioni sulle carte di Shopify Payments e le commissioni di transazione di terze parti nei piani Basic, Grow e Advanced, e scopri il profitto per ordine.',
        'faq' => [
            [
                'question' => 'Quanto trattiene Shopify per ogni vendita?',
                'answer' => 'Con Shopify Payments negli Stati Uniti, i pagamenti online con carta costano il 2,9% + 0,30 $ con Basic, il 2,7% + 0,30 $ con Grow e il 2,5% + 0,30 $ con Advanced.',
            ],
            [
                'question' => 'Che cos\'è la commissione di transazione di terze parti?',
                'answer' => 'Se usi un altro fornitore di pagamenti come PayPal, Shopify applica il 2% con Basic, l\'1% con Grow e lo 0,6% con Advanced, oltre alla commissione del fornitore.',
            ],
            [
                'question' => 'Il prezzo del piano mensile è incluso?',
                'answer' => 'No. Il calcolatore mostra le commissioni su ogni ordine. Dividi il prezzo del piano mensile per il numero di ordini per vedere quanto incide per ordine.',
            ],
        ],
        'fields' => [
            'price' => 'Prezzo dell\'articolo',
            'shipping' => 'Spedizione addebitata',
            'costs' => 'I tuoi costi',
        ],
        'labels' => [
            'order_total' => 'Totale ordine',
            'total_fees' => 'Commissioni totali',
            'of_order' => ':percent dell\'ordine',
            'costs' => 'I tuoi costi',
            'profit' => 'Profitto',
            'margin' => 'Margine',
            'break_even' => 'Prezzo di pareggio',
            'break_even_hint' => 'Prezzo minimo senza perdite',
            'card_fee' => 'Commissione carta',
            'third_party_fee' => 'Commissione di terze parti',
            'paypal_fee' => 'Commissione PayPal',
            'gateway_note' => 'Le commissioni del tuo fornitore di pagamenti non sono incluse.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Calcolatore commissioni eBay',
        'title' => 'Calcolatore commissioni eBay - Commissioni sul valore finale e profitto',
        'description' => 'Calcola le commissioni sul valore finale di eBay, la commissione per ordine e i costi di Promoted Listings, e scopri il tuo profitto e il prezzo di pareggio.',
        'faq' => [
            [
                'question' => 'Quanto è la commissione sul valore finale di eBay?',
                'answer' => 'Per la maggior parte delle categorie negli Stati Uniti è il 13,6% del totale pagato dall\'acquirente, fino a 7.500 $, e il 2,35% oltre tale importo. Alcune categorie usano altre aliquote, quindi puoi modificare la percentuale.',
            ],
            [
                'question' => 'Cos\'è la commissione per ordine?',
                'answer' => '0,30 $ per ordini fino a 10 $ e 0,40 $ per ordini di importo superiore.',
            ],
            [
                'question' => 'Come vengono conteggiate le Promoted Listings?',
                'answer' => 'Inserisci la tua percentuale pubblicitaria. Il calcolatore la applica al totale dell\'ordine, che è il modo in cui viene fatturata una vendita promossa.',
            ],
            [
                'question' => 'L\'imposta sulle vendite è inclusa?',
                'answer' => 'No. eBay applica la commissione sul valore finale anche sull\'imposta sulle vendite che riscuote, quindi la commissione reale può essere leggermente più alta.',
            ],
        ],
        'fields' => [
            'price' => 'Prezzo dell\'articolo',
            'shipping' => 'Spedizione addebitata',
            'costs' => 'I tuoi costi',
        ],
        'labels' => [
            'order_total' => 'Totale ordine',
            'total_fees' => 'Commissioni totali',
            'of_order' => ':percent dell\'ordine',
            'costs' => 'I tuoi costi',
            'profit' => 'Profitto',
            'margin' => 'Margine',
            'break_even' => 'Prezzo di pareggio',
            'break_even_hint' => 'Prezzo minimo senza perdite',
            'final_value_fee' => 'Commissione sul valore finale',
            'per_order_fee' => 'Commissione per ordine',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Calcolatore commissioni PayPal',
        'title' => 'Calcolatore commissioni PayPal - Commissioni e quanto richiedere',
        'description' => 'Scopri quanto trattiene PayPal da un pagamento, o quanto richiedere per ricevere un importo esatto al netto delle commissioni.',
        'faq' => [
            [
                'question' => 'Quanto addebita PayPal?',
                'answer' => 'Negli Stati Uniti, i pagamenti con PayPal Checkout costano il 3,49% + 0,49 $, i pagamenti con carta il 2,99% + 0,49 $ e i pagamenti per beni e servizi il 2,99%. I pagamenti internazionali aggiungono l\'1,5%.',
            ],
            [
                'question' => 'Come faccio a ricevere un importo esatto?',
                'answer' => 'Scegli "Importo da richiedere" e inserisci quanto vuoi ricevere. Il calcolatore trova l\'importo da richiedere per ottenere la cifra desiderata dopo le commissioni.',
            ],
            [
                'question' => 'Quale tipo di pagamento devo scegliere?',
                'answer' => 'PayPal Checkout per i pagamenti tramite un pulsante PayPal sul tuo sito web, pagamento con carta per le carte pagate tramite PayPal e beni e servizi per i pagamenti inviati a te da un conto PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Importo del pagamento',
            'target' => 'Importo che vuoi ricevere',
        ],
        'labels' => [
            'payment' => 'Pagamento',
            'fee' => 'Commissione PayPal',
            'you_receive' => 'Ricevi',
            'request' => 'Importo da richiedere',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Calcolatore del margine di profitto',
        'title' => 'Calcolatore del margine di profitto - Margine, ricarico e prezzo di vendita',
        'description' => 'Calcola profitto, margine e ricarico da costo e prezzo, oppure trova il prezzo di vendita per un margine o un ricarico desiderato.',
        'faq' => [
            [
                'question' => 'Qual è la differenza tra margine e ricarico?',
                'answer' => 'Il margine è il profitto in percentuale del prezzo di vendita. Il ricarico è il profitto in percentuale del costo. Un articolo da 40 $ venduto a 100 $ ha un margine del 60% e un ricarico del 150%.',
            ],
            [
                'question' => 'Come trovo il prezzo per un margine desiderato?',
                'answer' => 'Scegli "Prezzo da margine" e inserisci il costo e il margine che vuoi. Il prezzo è costo ÷ (1 − margine).',
            ],
            [
                'question' => 'Perché il margine non può essere il 100%?',
                'answer' => 'Un margine del 100% significa che l\'articolo non costa nulla, quindi nessun prezzo può raggiungerlo partendo da un costo reale.',
            ],
        ],
        'fields' => [
            'cost' => 'Costo',
            'price' => 'Prezzo di vendita',
            'margin' => 'Margine desiderato',
            'markup' => 'Ricarico desiderato',
        ],
        'labels' => [
            'margin_too_high' => 'Il margine deve essere inferiore al 100%',
            'cost' => 'Costo',
            'price' => 'Prezzo',
            'profit' => 'Profitto',
            'margin' => 'Margine',
            'markup' => 'Ricarico',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Calcolatore di prestiti',
        'title' => 'Calcolatore di prestiti - Rata mensile, interessi e durata di rimborso',
        'description' => 'Calcola la rata mensile, gli interessi totali e il costo totale di un prestito e scopri come i versamenti extra lo accorciano.',
        'faq' => [
            [
                'question' => 'Come viene calcolata la rata mensile?',
                'answer' => 'Usa la formula standard di ammortamento: rata = P × r ÷ (1 − (1 + r)^−n), dove P è l\'importo del prestito, r il tasso mensile (tasso annuo ÷ 12) e n il numero di mesi.',
            ],
            [
                'question' => 'Che effetto ha un versamento mensile extra?',
                'answer' => 'Ogni importo extra va direttamente a ridurre il capitale, quindi ogni mese maturano meno interessi. Il prestito termina prima e costa meno in totale.',
            ],
            [
                'question' => 'Include commissioni, assicurazione o imposte?',
                'answer' => 'No. Considera capitale e interessi a tasso fisso. Aggiungi separatamente eventuali spese di istruttoria, assicurazione o imposte sulla casa.',
            ],
            [
                'question' => 'Cosa succede se il tasso di interesse è 0%?',
                'answer' => 'L\'importo del prestito viene semplicemente diviso per il numero di mesi e non vengono applicati interessi.',
            ],
        ],
        'fields' => [
            'amount' => 'Importo del prestito',
            'rate' => 'Tasso di interesse annuo',
            'term_years' => 'Durata del prestito (anni)',
            'term_months' => 'Durata del prestito (mesi)',
            'extra' => 'Versamento mensile extra',
        ],
        'labels' => [
            'term_required' => 'Inserisci una durata del prestito di almeno 1 mese',
            'term_too_long' => 'La durata del prestito può essere al massimo di 100 anni',
            'monthly_payment' => 'Rata mensile',
            'includes_extra' => 'Include :amount extra',
            'total_interest' => 'Interessi totali',
            'of_total' => 'Il :percent del totale pagato',
            'interest_saved' => 'Interessi ridotti di :amount',
            'total_paid' => 'Totale pagato',
            'payoff_time' => 'Tempo di rimborso',
            'payments' => 'Rate mensili: :count',
            'time_saved' => 'Con :time di anticipo',
            'principal' => 'Importo del prestito',
            'interest' => 'Interessi',
            'note' => 'Si presuppone un tasso di interesse fisso, rate mensili e nessuna commissione.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Calcolatore di mutuo',
        'title' => 'Calcolatore di mutuo - Rata mensile con imposte e assicurazione',
        'description' => 'Calcola la rata mensile del mutuo in base al prezzo della casa, all\'anticipo, al tasso e alla durata, includendo imposta sulla proprietà, assicurazione e spese condominiali.',
        'faq' => [
            [
                'question' => 'Cosa include la rata mensile?',
                'answer' => 'Capitale e interessi del prestito, più un dodicesimo dell\'imposta annuale sulla proprietà e dell\'assicurazione sulla casa, più eventuali spese condominiali mensili.',
            ],
            [
                'question' => 'Di quanto anticipo ho bisogno?',
                'answer' => 'Dipende dal finanziatore e dal tipo di prestito. Il 20% è comune perché di solito evita l\'assicurazione sul mutuo privato (PMI), ma molti prestiti accettano meno.',
            ],
            [
                'question' => 'La PMI è inclusa?',
                'answer' => 'No. Se l\'anticipo è inferiore al 20%, il finanziatore potrebbe aggiungere la PMI. Per includerla, aggiungi il suo costo annuo al campo dell\'assicurazione sulla casa.',
            ],
            [
                'question' => 'Funziona per i mutui a tasso variabile?',
                'answer' => 'Presuppone un tasso fisso per tutta la durata. Per un mutuo a tasso variabile, mostra la rata calcolata solo sul tasso attuale.',
            ],
        ],
        'fields' => [
            'price' => 'Prezzo della casa',
            'down_payment' => 'Anticipo',
            'rate' => 'Tasso di interesse annuo',
            'term_years' => 'Durata del mutuo (anni)',
            'property_tax' => 'IMU all\'anno',
            'insurance' => 'Assicurazione casa all\'anno',
            'hoa' => 'Spese condominiali al mese',
        ],
        'labels' => [
            'down_payment_too_high' => 'L\'anticipo può essere al massimo il 100%',
            'term_required' => 'Inserisci una durata del mutuo di almeno 1 anno',
            'monthly_payment' => 'Rata mensile',
            'principal_interest' => 'Capitale e interessi',
            'of_payment' => ':percent della rata',
            'loan_amount' => 'Importo del mutuo',
            'down_payment_amount' => 'Anticipo di :amount',
            'total_interest' => 'Interessi totali',
            'over_term' => 'In :count rate mensili',
            'property_tax' => 'Imposta sulla proprietà',
            'insurance' => 'Assicurazione casa',
            'hoa' => 'Spese condominiali',
            'taxes_fees' => 'Tasse, assicurazione e spese condominiali',
            'note' => 'Presuppone un tasso di interesse fisso. Assicurazione sul mutuo (PMI) e spese di chiusura non sono incluse.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Calcolatore di interesse composto',
        'title' => 'Calcolatore di interesse composto - Crescita di risparmi e investimenti',
        'description' => 'Scopri come crescono un importo iniziale e i versamenti mensili con l\'interesse composto, capitalizzato annualmente, trimestralmente, mensilmente o giornalmente.',
        'faq' => [
            [
                'question' => 'Che cos\'è l\'interesse composto?',
                'answer' => 'Interesse che viene aggiunto al tuo saldo e poi produce a sua volta altri interessi. Con il tempo, gli interessi sugli interessi crescono più velocemente dei versamenti.',
            ],
            [
                'question' => 'Cosa cambia la frequenza di capitalizzazione?',
                'answer' => 'Ogni quanto vengono aggiunti gli interessi. Più spesso vengono aggiunti, più guadagni allo stesso tasso: il 7% capitalizzato mensilmente equivale a un tasso effettivo annuo del 7,23%.',
            ],
            [
                'question' => 'Quando vengono aggiunti i versamenti?',
                'answer' => 'Alla fine di ogni mese. Ogni versamento produce poi interessi per i mesi rimanenti.',
            ],
            [
                'question' => 'Include tasse o inflazione?',
                'answer' => 'No. Il risultato è il saldo al lordo di tasse, commissioni e inflazione.',
            ],
        ],
        'fields' => [
            'principal' => 'Importo iniziale',
            'contribution' => 'Versamento mensile',
            'rate' => 'Tasso di interesse annuo',
            'years' => 'Anni',
        ],
        'labels' => [
            'years_too_long' => 'Inserisci al massimo 100 anni',
            'final_balance' => 'Saldo finale',
            'interest_earned' => 'Interessi maturati',
            'of_balance' => 'Il :percent del saldo finale',
            'total_contributions' => 'Totale versamenti',
            'effective_rate' => 'Tasso annuo effettivo',
            'effective_rate_hint' => 'Tasso con la capitalizzazione inclusa',
            'principal' => 'Importo iniziale',
            'contributions' => 'Versamenti mensili',
            'interest' => 'Interessi',
            'note' => 'I versamenti vengono aggiunti alla fine di ogni mese. Tasse, commissioni e inflazione non sono inclusi.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Calcolatore obiettivo di risparmio',
        'title' => 'Calcolatore obiettivo di risparmio - Quanto risparmiare ogni mese',
        'description' => 'Scopri quanto risparmiare ogni mese per raggiungere un obiettivo di risparmio entro una scadenza, tenendo conto di quanto hai già e degli interessi che matura.',
        'faq' => [
            [
                'question' => 'Come si calcola il versamento mensile?',
                'answer' => 'I tuoi risparmi attuali crescono con gli interessi fino alla scadenza. Il calcolatore trova il versamento mensile costante che copre il resto dell\'obiettivo, inclusi gli interessi maturati da quei versamenti.',
            ],
            [
                'question' => 'E se non ci sono interessi?',
                'answer' => 'Inserisci 0%. Il versamento mensile sarà quindi l\'importo ancora necessario diviso per il numero di mesi.',
            ],
            [
                'question' => 'Perché il versamento mensile è 0?',
                'answer' => 'I tuoi risparmi attuali raggiungono l\'obiettivo da soli con gli interessi che maturano, quindi non servono versamenti.',
            ],
        ],
        'fields' => [
            'goal' => 'Obiettivo di risparmio',
            'current' => 'Risparmi attuali',
            'rate' => 'Tasso di interesse annuo',
            'years' => 'Anni per raggiungere l\'obiettivo',
        ],
        'labels' => [
            'years_required' => 'Inserisci almeno 1 anno',
            'years_too_long' => 'Inserisci al massimo 100 anni',
            'monthly_deposit' => 'Versamento mensile',
            'for_months' => 'Per :count mesi',
            'total_deposits' => 'Totale versamenti',
            'interest_earned' => 'Interessi maturati',
            'final_balance' => 'Saldo finale',
            'reached_without_deposits' => 'I tuoi risparmi attuali raggiungono l\'obiettivo da soli',
            'current' => 'Risparmi attuali',
            'deposits' => 'Versamenti mensili',
            'interest' => 'Interessi',
            'note' => 'Gli interessi sono capitalizzati mensilmente e i versamenti vengono effettuati alla fine di ogni mese.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Calcolatore ROI',
        'title' => 'Calcolatore ROI - Ritorno sull\'investimento e ROI annualizzato',
        'description' => 'Calcola il ritorno sull\'investimento, il guadagno o la perdita e il ROI annualizzato a partire dall\'importo investito, dall\'importo ottenuto e dal tempo di detenzione.',
        'faq' => [
            [
                'question' => 'Come si calcola il ROI?',
                'answer' => 'ROI = (importo ottenuto − importo investito) ÷ importo investito. Un investimento di 10.000 che rende 15.000 ha un ROI del 50%.',
            ],
            [
                'question' => 'Che cos\'è il ROI annualizzato?',
                'answer' => 'Il tasso di crescita annuo che dà lo stesso risultato, detto anche CAGR: (ottenuto ÷ investito)^(1 ÷ anni) − 1. Permette di confrontare investimenti detenuti per periodi di durata diversa.',
            ],
            [
                'question' => 'Il ROI può essere negativo?',
                'answer' => 'Sì. Se recuperi meno di quanto hai investito, il ROI è negativo e indica la percentuale che hai perso.',
            ],
        ],
        'fields' => [
            'invested' => 'Importo investito',
            'returned' => 'Importo ricevuto',
            'years' => 'Anni di detenzione',
        ],
        'labels' => [
            'invested_required' => 'Inserisci l\'importo investito',
            'roi' => 'ROI',
            'gain' => 'Guadagno',
            'annualized_roi' => 'ROI annualizzato',
            'annualized_hint' => 'Inserisci gli anni di detenzione per vederlo',
            'multiple' => 'Multiplo del capitale',
            'returned' => 'Importo ricevuto',
            'invested' => 'Importo investito',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Pianoforte virtuale',
        'title' => 'Pianoforte virtuale - Suona il piano online con la tastiera del computer',
        'description' => 'Suona il pianoforte nel browser con il mouse, il touch, la tastiera del computer o una tastiera MIDI e guarda il nome di ogni nota e accordo che suoni.',
        'faq' => [
            [
                'question' => 'Quali tasti del computer suonano il pianoforte?',
                'answer' => 'A, S, D, F, G, H, J, K, L e ; suonano i tasti bianchi, mentre W, E, T, Y, U, O e P suonano i tasti neri. Z e X abbassano e alzano di un\'ottava.',
            ],
            [
                'question' => 'Perché alcuni accordi non suonano con la tastiera del computer?',
                'answer' => 'Molte tastiere di computer non riescono a rilevare alcune combinazioni di tre o più tasti premuti insieme. Con il touch o con una tastiera MIDI non c\'è questo limite.',
            ],
            [
                'question' => 'Posso collegare un vero pianoforte digitale?',
                'answer' => 'Sì, se ha il MIDI via USB o Bluetooth e il tuo browser supporta Web MIDI, come Chrome, Edge e Firefox. Il pulsante di connessione è nascosto se il browser non lo supporta.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Tastiera del pianoforte',
            'playing' => 'Stai suonando',
            'octave' => 'I tasti del computer iniziano da',
            'octave_down' => 'Un\'ottava più in basso',
            'octave_up' => 'Un\'ottava più in alto',
            'connect_midi' => 'Collega tastiera MIDI',
            'midi_connected' => 'Connesso: :name',
            'midi_none' => 'Nessuna tastiera MIDI trovata. Collegane una e si connetterà da sola.',
            'midi_denied' => 'Il browser ha bloccato l\'accesso al MIDI. Consentilo nelle impostazioni del sito e riprova.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Trova accordi per pianoforte',
        'title' => 'Trova accordi per pianoforte - Accordi, note e rivolti',
        'description' => 'Scopri quali tasti del pianoforte formano qualsiasi accordo. Scegli una fondamentale, un tipo di accordo e un rivolto per ottenere le note, la sigla dell\'accordo e il suono.',
        'faq' => [
            [
                'question' => 'Che cos\'è un rivolto?',
                'answer' => 'Lo stesso accordo con una nota diversa al basso. Do maggiore è DO–MI–SOL in stato fondamentale, MI–SOL–DO nel primo rivolto e SOL–DO–MI nel secondo rivolto.',
            ],
            [
                'question' => 'Che cosa significa la barra in C/E?',
                'answer' => 'La lettera dopo la barra è la nota più bassa. C/E è un accordo di Do maggiore con MI al basso, cioè il suo primo rivolto.',
            ],
            [
                'question' => 'Perché un tasto nero si chiama D♭ in un accordo e C♯ in un altro?',
                'answer' => 'È lo stesso tasto. Il nome dipende dall\'accordo, perché ogni nota dell\'accordo usa la propria lettera. Lo strumento sceglie il nome della fondamentale che richiede meno diesis e bemolle.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Tastiera del pianoforte',
            'inversion_missing' => 'Qui questo accordo non ha il terzo rivolto, quindi viene mostrato il secondo rivolto.',
            'play_chord' => 'Suona l\'accordo',
            'play_notes' => 'Una nota alla volta',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Trova scale per pianoforte',
        'title' => 'Trova scale per pianoforte - Scale, note e diteggiatura',
        'description' => 'Scopri i tasti, le note e i numeri delle dita delle scale maggiori, minori, pentatoniche, blues e modali sul pianoforte, e ascolta ciascuna scala suonata.',
        'faq' => [
            [
                'question' => 'Che cosa significano i numeri delle dita?',
                'answer' => 'In entrambe le mani si conta a partire dal pollice: 1 è il pollice, 2 l\'indice, 3 il medio, 4 l\'anulare e 5 il mignolo.',
            ],
            [
                'question' => 'Questa è l\'unica diteggiatura corretta?',
                'answer' => 'No. È una diteggiatura molto insegnata per un\'ottava in salita; per scendere suonala al contrario. Insegnanti e libri differiscono su alcune scale, e nei passaggi più lunghi cambia il dito sull\'ultima nota.',
            ],
            [
                'question' => 'Qual è la differenza tra le scale minori?',
                'answer' => 'La minore naturale usa le note della sua armatura di chiave. La minore armonica alza la settima nota. La minore melodica alza la sesta e la settima; tradizionalmente si suona così in salita e come minore naturale in discesa. Qui viene suonata allo stesso modo in entrambe le direzioni.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Tastiera del pianoforte',
            'notes' => 'Note',
            'degrees' => 'Gradi',
            'finger_numbers' => '1 è il pollice e 5 è il mignolo.',
            'no_fingering' => 'La diteggiatura è mostrata per le scale maggiore, minore naturale e minore armonica.',
            'play_scale' => 'Riproduci la scala',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Allenatore di note per pianoforte',
        'title' => 'Allenatore di note per pianoforte - Esercitati a leggere la musica',
        'description' => 'Impara a leggere le note del pianoforte. Guarda una nota sul pentagramma in chiave di violino o di basso, premi il tasto corrispondente e tieni traccia di precisione e serie.',
        'faq' => [
            [
                'question' => 'Come viene calcolato il punteggio?',
                'answer' => 'Conta solo il primo tentativo per ogni nota. Usare un suggerimento conta come errore, mentre saltare una nota non modifica il punteggio.',
            ],
            [
                'question' => 'L\'ottava è importante?',
                'answer' => 'Sì. Ogni posizione sul pentagramma corrisponde a un tasto preciso, quindi la lettera giusta in un\'altra ottava viene considerata sbagliata. Ogni Do sulla tastiera è indicato per aiutarti a orientarti.',
            ],
            [
                'question' => 'Posso rispondere con il mio pianoforte?',
                'answer' => 'Sì, con un pianoforte digitale collegato via MIDI in un browser che lo supporta, come Chrome, Edge o Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Tastiera del pianoforte',
            'staff' => 'Pentagramma con una nota da leggere',
            'prompt' => 'Quale tasto corrisponde a questa nota?',
            'correct_answer' => 'Corretto, è :note',
            'wrong_answer' => 'Era :note. Riprova.',
            'score' => 'Primo tentativo',
            'accuracy' => 'Precisione',
            'streak' => 'Serie',
            'best_streak' => 'Serie migliore',
            'hint' => 'Mostra il tasto',
            'skip' => 'Salta',
            'reset' => 'Ricomincia',
            'connect_midi' => 'Collega tastiera MIDI',
            'midi_connected' => 'Connesso: :name',
            'midi_none' => 'Nessuna tastiera MIDI trovata. Collegane una e si connetterà da sola.',
            'midi_denied' => 'Il browser ha bloccato l\'accesso al MIDI. Consentilo nelle impostazioni del sito e riprova.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronomo',
        'title' => 'Metronomo online - Click BPM gratuito con Tap Tempo',
        'description' => 'Mantieni un tempo costante con un metronomo online da 30 a 250 BPM, con primo movimento accentato, suddivisioni e tap tempo.',
        'faq' => [
            [
                'question' => 'Che cosa significa BPM?',
                'answer' => 'Battiti al minuto. A 60 BPM c\'è un battito ogni secondo, a 120 BPM ce ne sono due.',
            ],
            [
                'question' => 'Come trovo il tempo di un brano?',
                'answer' => 'Premi Tap a ogni battito. Dopo qualche tocco il metronomo mostra il tempo medio. Aspetta due secondi per ricominciare.',
            ],
            [
                'question' => 'A quale tempo dovrei esercitarmi?',
                'answer' => 'Parti da una velocità alla quale non sbagli, anche se ti sembra lenta. Aumentala di 2-5 BPM quando riesci a suonare il passaggio in modo pulito più volte di seguito.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => '1 BPM più lento',
            'faster' => '1 BPM più veloce',
            'start' => 'Avvia',
            'stop' => 'Ferma',
            'tap' => 'Tap tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Calcolatore di percentuali',
        'title' => 'Calcolatore di percentuali - Percentuale di un numero, aumento e sconto',
        'description' => 'Calcola la percentuale di un numero, quale percentuale è un numero rispetto a un altro, una variazione percentuale o un prezzo dopo uno sconto o un aumento.',
        'faq' => [
            [
                'question' => 'Come si calcola la percentuale di un numero?',
                'answer' => 'Moltiplica il numero per la percentuale e dividi per 100. Il 20% di 150 è 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Come si calcola un aumento percentuale?',
                'answer' => 'Sottrai il vecchio numero dal nuovo, dividi per il vecchio numero e moltiplica per 100. Da 80 a 100 è (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Perché un aumento del 20% seguito da una diminuzione del 20% non riporta al valore di partenza?',
                'answer' => 'Ogni percentuale viene calcolata su un numero diverso. 100 più il 20% fa 120, e il 20% di 120 è 24, quindi si arriva a 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Percentuale',
            'number' => 'Numero',
            'part' => 'Parte',
            'whole' => 'Totale',
            'from_value' => 'Numero iniziale',
            'to_value' => 'Numero finale',
        ],
        'labels' => [
            'result' => 'Risultato',
            'remaining' => 'Resto',
            'increase' => 'Aumento',
            'decrease' => 'Diminuzione',
            'difference' => 'Differenza',
            'added' => 'Aggiunto',
            'saved' => 'Sottratto',
            'percent' => 'Percentuale',
            'number' => 'Numero',
            'part' => 'Parte',
            'whole' => 'Totale',
            'from_value' => 'Numero iniziale',
            'to_value' => 'Numero finale',
            'formula' => 'Formula',
            'whole_required' => 'Il totale non può essere 0',
            'from_required' => 'Il numero iniziale non può essere 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Calcolatore di età',
        'title' => 'Calcolatore di età - Età esatta in anni, mesi e giorni',
        'description' => 'Scopri la tua età esatta in anni, mesi e giorni a partire dalla data di nascita, insieme ai giorni totali vissuti e al tempo che manca al prossimo compleanno.',
        'faq' => [
            [
                'question' => 'Come viene calcolata l\'età?',
                'answer' => 'Il calcolatore conta gli anni interi trascorsi dalla data di nascita, poi i mesi interi e infine i giorni rimanenti. Si tiene conto degli anni bisestili e della diversa durata dei mesi.',
            ],
            [
                'question' => 'Posso calcolare la mia età in un\'altra data?',
                'answer' => 'Sì. Modifica la seconda data con un qualsiasi giorno successivo alla data di nascita, nel passato o nel futuro.',
            ],
            [
                'question' => 'E se sono nato il 29 febbraio?',
                'answer' => 'Negli anni senza il 29 febbraio, questo calcolatore considera il tuo compleanno il 28 febbraio.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Data di nascita',
            'on_date' => 'Età alla data',
        ],
        'labels' => [
            'age' => 'Età',
            'next_birthday' => 'Tempo al prossimo compleanno',
            'born_on' => 'Nato il',
            'total_months' => 'Mesi totali',
            'total_weeks' => 'Settimane totali',
            'total_days' => 'Giorni totali',
            'total_hours' => 'Ore totali',
            'next_age' => 'Età al prossimo compleanno',
            'date_required' => 'Inserisci entrambe le date',
            'birth_after' => 'La data di nascita deve essere precedente all\'altra data',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Calcolatore BMI',
        'title' => 'Calcolatore BMI - Indice di massa corporea in kg o lb',
        'description' => 'Calcola il tuo indice di massa corporea (BMI) da altezza e peso, scopri la tua categoria e trova l\'intervallo di peso sano per la tua altezza.',
        'faq' => [
            [
                'question' => 'Come si calcola il BMI?',
                'answer' => 'Il BMI è il tuo peso in chilogrammi diviso per il quadrato della tua altezza in metri. Con 65 kg e 1,70 m è 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Quali categorie devo scegliere?',
                'answer' => 'Le categorie dell\'OMS sono usate a livello internazionale. Quelle Asia-Pacifico fissano il sovrappeso a 23 e l\'obesità a 25, perché in molte popolazioni asiatiche i rischi per la salute compaiono con un BMI più basso.',
            ],
            [
                'question' => 'Il BMI è preciso per tutti?',
                'answer' => 'No. Non distingue la massa muscolare da quella grassa, quindi può essere fuorviante per gli sportivi e per gli anziani. Non è adatto in gravidanza e per i bambini servono curve di crescita in base a età e sesso. Solo un medico può valutare correttamente la tua salute.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Altezza (cm)',
            'weight_kg' => 'Peso (kg)',
            'height_ft' => 'Altezza (piedi)',
            'height_in' => 'Altezza (pollici)',
            'weight_lb' => 'Peso (libbre)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Intervallo di peso sano',
            'for_your_height' => 'per la tua altezza',
            'underweight' => 'Sottopeso',
            'healthy' => 'Peso nella norma',
            'overweight' => 'Sovrappeso',
            'obese' => 'Obesità',
            'size_required' => 'Inserisci altezza e peso',
            'height_unlikely' => 'Controlla l\'altezza: deve essere compresa tra 50 e 300 cm',
            'note' => 'Solo per adulti. Il BMI è un indicatore di screening, non una diagnosi.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Ritaglia immagini',
        'title' => 'Ritaglia immagini online - Ritaglio foto gratis',
        'description' => 'Ritaglia un\'immagine JPG, PNG o WebP trascinando un riquadro, con proporzioni fisse come quadrato, 16:9 e 4:5 oppure con una dimensione esatta in pixel. Funziona nel tuo browser.',
        'faq' => [
            [
                'question' => 'Come si ritaglia a una dimensione esatta?',
                'answer' => 'Inserisci larghezza e altezza in pixel, poi trascina il riquadro sulla parte che vuoi tenere.',
            ],
            [
                'question' => 'Il ritaglio riduce la qualità?',
                'answer' => 'La parte che mantieni non viene ridimensionata. Un PNG resta senza perdita di qualità, mentre un JPG o un WebP viene salvato di nuovo ad alta qualità.',
            ],
            [
                'question' => 'La mia immagine viene caricata online?',
                'answer' => 'No. L\'immagine viene ritagliata nel tuo browser e non lascia mai il tuo dispositivo.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Area di ritaglio: trascinala o usa i tasti freccia per spostarla',
            'unsupported' => 'Il tuo browser non riesce ad aprire questa immagine. Prova con un file PNG, JPG, GIF o WebP',
            'original_size' => 'era :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generatore di password',
        'title' => 'Generatore di password sicure - Casuali e protette',
        'description' => 'Genera password casuali e sicure. Scegli la lunghezza e se usare maiuscole, minuscole, numeri e simboli. Create nel tuo browser.',
        'faq' => [
            [
                'question' => 'Quanto deve essere lunga una password?',
                'answer' => 'Usa almeno 12 caratteri, e 16 o più per gli account importanti. Una lunghezza maggiore rende la password più robusta di quanto facciano più simboli.',
            ],
            [
                'question' => 'Queste password sono sicure da usare?',
                'answer' => 'Sì. Vengono create dal generatore casuale crittografico del tuo browser e non vengono mai inviate né salvate. Salva quella che usi in un gestore di password.',
            ],
            [
                'question' => 'Cosa sono i caratteri ambigui?',
                'answer' => 'Caratteri facili da confondere: I, l e 1, oppure O, o e 0. Escludili se qualcuno deve leggere o digitare la password a mano.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Attiva almeno un tipo di carattere',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generatore di Lorem Ipsum',
        'title' => 'Generatore di Lorem Ipsum - Testo segnaposto',
        'description' => 'Genera testo segnaposto lorem ipsum a paragrafi, frasi o parole, come testo semplice o con tag HTML per i paragrafi.',
        'faq' => [
            [
                'question' => 'Che cos\'è il lorem ipsum?',
                'answer' => 'Un testo in latino rimescolato usato per riempire un layout prima che sia pronto il testo vero. Deriva da un\'opera di Cicerone del 45 a.C.',
            ],
            [
                'question' => 'Perché non usare un testo vero?',
                'answer' => 'Un testo leggibile attira l\'attenzione sul suo significato. Il testo segnaposto permette di valutare layout, caratteri e spaziatura.',
            ],
            [
                'question' => 'Posso averlo in HTML?',
                'answer' => 'Sì. Attiva l\'opzione per i tag HTML per racchiudere ogni paragrafo in tag <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Confronto testi',
        'title' => 'Confronto testi - Differenze tra due testi online',
        'description' => 'Confronta due testi e scopri cosa è stato aggiunto, rimosso o modificato, riga per riga e parola per parola. Il testo resta nel tuo browser.',
        'faq' => [
            [
                'question' => 'Cosa significano i colori?',
                'answer' => 'Le righe rosse sono presenti solo nel testo originale e quelle verdi solo nel testo modificato. Le parole diverse all\'interno di una riga sono evidenziate con più intensità.',
            ],
            [
                'question' => 'Posso ignorare spazi o maiuscole?',
                'answer' => 'Sì. Attiva Ignora spazi o Ignora maiuscole/minuscole, e le righe che differiscono solo in questo modo vengono considerate uguali.',
            ],
            [
                'question' => 'Cosa ottengo con Copia?',
                'answer' => 'Un unified diff, il formato usato da Git e dagli strumenti di patch, con − per le righe rimosse e + per quelle aggiunte.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Incolla qui la prima versione',
            'placeholder_changed' => 'Incolla qui la seconda versione',
            'empty' => 'Incolla due versioni di un testo per vedere le differenze.',
            'identical' => 'I testi sono uguali',
            'added' => 'Righe aggiunte: :count',
            'removed' => 'Righe rimosse: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Tester di regex',
        'title' => 'Tester di regex - Testa le espressioni regolari online',
        'description' => 'Testa un\'espressione regolare sul tuo testo. Vedi ogni corrispondenza evidenziata con la sua posizione e i suoi gruppi, e visualizza l\'anteprima di una sostituzione.',
        'faq' => [
            [
                'question' => 'Quale sintassi regex utilizza?',
                'answer' => 'JavaScript, eseguito dal tuo browser. La maggior parte dei pattern funziona allo stesso modo in PHP, Python e Java, ma alcune funzionalità differiscono, come lookbehind e gruppi con nome.',
            ],
            [
                'question' => 'Come uso i gruppi nella sostituzione?',
                'answer' => 'Scrivi $1 per il primo gruppo, $2 per il secondo, $<name> per un gruppo con nome e $& per l\'intera corrispondenza.',
            ],
            [
                'question' => 'Perché mi dice che il pattern impiega troppo tempo?',
                'answer' => 'Le ripetizioni annidate come (a+)+ possono costringere il motore a provare un numero enorme di combinazioni. Il test si interrompe dopo 2 secondi per evitare che la pagina si blocchi.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'es. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Incolla il testo in cui cercare',
            'placeholder_replacement' => 'es. $1',
            'hint_pattern' => 'Senza barre intorno. Imposta i flag qui sopra.',
            'hint_replacement' => 'Facoltativo. Compilalo per vedere il testo dopo la sostituzione.',
            'empty' => 'Inserisci un pattern per vedere le corrispondenze.',
            'match_count' => 'Corrispondenze: :count',
            'replaced' => 'Dopo la sostituzione',
            'too_slow' => 'Questo pattern impiega troppo tempo. Semplificalo, ad esempio rimuovendo le ripetizioni annidate.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minificatore HTML, CSS e JavaScript',
        'title' => 'Minificatore HTML, CSS e JS - Riduci il codice online',
        'description' => 'Rimuovi commenti e spazi superflui da HTML, CSS o JavaScript per velocizzare il caricamento delle pagine. Il codice viene elaborato nel tuo browser.',
        'faq' => [
            [
                'question' => 'La minificazione cambia il funzionamento del mio codice?',
                'answer' => 'No. Questo strumento rimuove solo i commenti e gli spazi che i browser ignorano. Non rinomina le variabili e non riscrive il codice.',
            ],
            [
                'question' => 'Posso riportare il codice minificato a un formato leggibile?',
                'answer' => 'Sì, usa il Beautifier di codice per aggiungere di nuovo a capo e indentazione. I commenti però sono persi per sempre, quindi conserva il file originale.',
            ],
            [
                'question' => 'Perché il risultato JavaScript è più grande rispetto ad altri minificatori?',
                'answer' => 'Strumenti di build come Terser accorciano anche i nomi delle variabili e riscrivono le espressioni. Si risparmia di più, ma si può rompere il codice che dipende dai nomi.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Questo JavaScript contiene un errore di sintassi',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formattatore YAML',
        'title' => 'Formattatore e validatore YAML - Correggi l\'indentazione online',
        'description' => 'Formatta YAML con un\'indentazione coerente, controlla la presenza di errori e ordina le chiavi. Commenti, apici e numeri restano come li hai scritti.',
        'faq' => [
            [
                'question' => 'I miei commenti vengono mantenuti?',
                'answer' => 'Sì. I commenti restano accanto alla chiave o al valore a cui appartengono. Le righe vuote vengono rimosse.',
            ],
            [
                'question' => 'La formattazione modifica i miei valori?',
                'answer' => 'No. Valori come 1.10, yes e 0o14 vengono riscritti esattamente come li hai digitati, e il testo tra apici resta tra apici.',
            ],
            [
                'question' => 'Perché YAML non accetta le tabulazioni?',
                'answer' => 'Lo standard YAML consente solo spazi per l\'indentazione. Sostituisci ogni tabulazione con degli spazi, poi formatta di nuovo.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML non valido',
            'comments_removed' => 'Non è stato possibile mantenere i commenti in questo file',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Spiegazione delle espressioni cron',
        'title' => 'Spiegazione espressioni cron - Significato e prossime esecuzioni',
        'description' => 'Incolla una pianificazione cron per vedere cosa significa ogni campo e quando verrà eseguita le prossime volte nel tuo fuso orario.',
        'faq' => [
            [
                'question' => 'Cosa significano i cinque campi?',
                'answer' => 'Da sinistra a destra: minuto, ora, giorno del mese, mese e giorno della settimana. L\'asterisco indica ogni valore.',
            ],
            [
                'question' => 'Cosa significa */15?',
                'answer' => 'Ogni 15 unità, a partire dal valore più basso. Nel campo dei minuti significa ai minuti 0, 15, 30 e 45 di ogni ora.',
            ],
            [
                'question' => 'Perché il mio job viene eseguito in giorni che non mi aspettavo?',
                'answer' => 'Se imposti sia il giorno del mese sia il giorno della settimana, cron esegue il job quando uno dei due corrisponde, non solo quando corrispondono entrambi.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuto',
            'hour' => 'Ora',
            'day' => 'Giorno del mese',
            'month' => 'Mese',
            'weekday' => 'Giorno della settimana',
            'every_minute' => 'ogni minuto',
            'every_hour' => 'ogni ora',
            'every_day' => 'ogni giorno',
            'every_month' => 'ogni mese',
            'every_weekday' => 'ogni giorno della settimana',
            'either_day' => 'Viene eseguito quando corrisponde il giorno del mese oppure il giorno della settimana.',
            'next_runs' => 'Prossime esecuzioni',
            'never' => 'Questa pianificazione non viene mai eseguita, perché la data non esiste.',
            'five_fields' => 'Una pianificazione cron richiede 5 campi: ":line"',
            'seconds_field' => 'Sembra una pianificazione con un campo dei secondi. Rimuovi il primo campo e usa 5 campi: ":line"',
            'invalid_field' => 'In :field il valore ":value" non è valido',
        ],
    ],

    'html-entities' => [
        'name' => 'Codificatore e decodificatore di entità HTML',
        'title' => 'Codificatore e decodificatore di entità HTML - Escape HTML online',
        'description' => 'Trasforma caratteri come <, > e & in entità HTML per mostrarli come testo, oppure riconverti le entità in caratteri normali.',
        'faq' => [
            [
                'question' => 'Quando devo codificare l\'HTML?',
                'answer' => 'Quando vuoi che una pagina mostri codice o caratteri speciali come testo. Senza codifica, il browser interpreta <b> come un tag invece di mostrarlo.',
            ],
            [
                'question' => 'Quali caratteri vengono sempre codificati?',
                'answer' => 'I cinque che hanno un significato in HTML: &, <, >, " e \'. Attiva l\'opzione per codificare anche lettere accentate, simboli ed emoji.',
            ],
            [
                'question' => 'La codifica rende sicuro l\'input degli utenti?',
                'answer' => 'È sicura per il testo tra i tag e negli attributi tra virgolette. Non basta all\'interno di script, stili o link, quindi lì usa l\'escaping del tuo framework.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Rimuovi righe duplicate',
        'title' => 'Rimuovi righe duplicate online - Pulisci un elenco',
        'description' => 'Elimina le righe ripetute da un elenco e mantieni la prima di ciascuna, nell\'ordine originale. Utile per email, parole chiave e log.',
        'faq' => [
            [
                'question' => 'Quale copia di una riga viene mantenuta?',
                'answer' => 'La prima. Le righe rimanenti restano nello stesso ordine.',
            ],
            [
                'question' => 'Perché due righe che sembrano uguali vengono mantenute entrambe?',
                'answer' => 'Potrebbero differire per maiuscole o spazi. Attiva Ignora maiuscole/minuscole e Rimuovi spazi dalle righe per considerarle uguali.',
            ],
            [
                'question' => 'Esiste un limite di dimensione?',
                'answer' => 'Non c\'è un limite fisso. Elenchi con centinaia di migliaia di righe funzionano sulla maggior parte dei computer, perché tutto viene eseguito nel tuo browser.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Ordina righe',
        'title' => 'Ordina righe alfabeticamente online - Da A a Z, lunghezza, casuale',
        'description' => 'Metti un elenco in ordine alfabetico, invertilo, ordinalo per lunghezza delle righe oppure mescolalo in modo casuale.',
        'faq' => [
            [
                'question' => 'Come vengono ordinati i numeri?',
                'answer' => 'Con Ordina i numeri per valore attivo, "item 2" viene prima di "item 10". Disattivalo per confrontare cifra per cifra.',
            ],
            [
                'question' => 'Come vengono ordinate le lettere accentate?',
                'answer' => 'Secondo l\'alfabeto della lingua in cui visualizzi il sito, così lettere come é o ñ vanno dove se le aspetterebbe un madrelingua.',
            ],
            [
                'question' => 'Posso mescolare un elenco più di una volta?',
                'answer' => 'Sì. Scegli un altro ordinamento e poi Mescola di nuovo, oppure modifica il testo, per ottenere un nuovo ordine casuale.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generatore di testo fantasia',
        'title' => 'Generatore di testo fantasia - Font da copiare e incollare',
        'description' => 'Trasforma il testo normale in grassetto, corsivo, script, gotico e altri stili da copiare nelle bio dei social, nei post e nelle chat.',
        'faq' => [
            [
                'question' => 'Sono font veri?',
                'answer' => 'No. Sono caratteri Unicode speciali che sembrano lettere con stile, quindi mantengono il loro aspetto ovunque li incolli.',
            ],
            [
                'question' => 'Perché vedo dei riquadri vuoti?',
                'answer' => 'Il dispositivo o l\'app non ha un font con quei caratteri. Prova un altro stile: grassetto e corsivo funzionano nella maggior parte dei casi.',
            ],
            [
                'question' => 'Ci sono degli svantaggi?',
                'answer' => 'Gli screen reader possono saltare queste lettere o leggerle una per una, e la ricerca non sempre le trova. Usale per decorare, non per le informazioni importanti.',
            ],
        ],
        'labels' => [
            'bold' => 'Grassetto',
            'italic' => 'Corsivo',
            'bold_italic' => 'Grassetto corsivo',
            'sans_bold' => 'Grassetto moderno',
            'sans_italic' => 'Corsivo moderno',
            'script' => 'Script',
            'bold_script' => 'Script grassetto',
            'gothic' => 'Gotico',
            'double_struck' => 'Doppio tratto',
            'monospace' => 'Macchina da scrivere',
            'circled' => 'Cerchi',
            'squared' => 'Quadrati',
            'wide' => 'Largo',
            'strikethrough' => 'Barrato',
            'underline' => 'Sottolineato',
            'upside_down' => 'Capovolto',
            'copy' => 'Copia',
            'copied' => 'Copiato!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generatore di favicon',
        'title' => 'Generatore di favicon - Crea favicon.ico e icone per app da un\'immagine',
        'description' => 'Trasforma un logo o una foto in un file favicon.ico e in tutte le dimensioni di icona che servono a un sito web, con l\'HTML per aggiungerle.',
        'faq' => [
            [
                'question' => 'Cosa contiene il download?',
                'answer' => 'Un file ZIP con favicon.ico (16, 32 e 48 pixel), icone PNG da 16 a 512 pixel, una Apple touch icon, un web manifest e il codice HTML.',
            ],
            [
                'question' => 'Da quale immagine devo partire?',
                'answer' => 'Un\'immagine quadrata di almeno 512 × 512 pixel con una forma semplice. I piccoli dettagli e i testi lunghi spariscono a 16 pixel.',
            ],
            [
                'question' => 'Perché vedo ancora la mia vecchia favicon?',
                'answer' => 'I browser conservano le favicon per molto tempo. Apri la pagina in una finestra privata o svuota la cache per vedere quella nuova.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Impossibile leggere questo file come immagine',
            'small_image' => 'Questa immagine è di soli :size pixel. Le icone più grandi potrebbero risultare sfocate, quindi se possibile usa almeno 512 × 512.',
            'html_heading' => 'Aggiungi questo codice dentro <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Ruota della fortuna',
        'title' => 'Ruota della fortuna - Gira la ruota per estrarre un nome a caso',
        'description' => 'Aggiungi nomi o scelte, gira la ruota e lascia che ne scelga uno a caso. Per giveaway, lezioni, giochi e decisioni.',
        'faq' => [
            [
                'question' => 'La ruota è equa?',
                'answer' => 'Sì. Ogni voce ha la stessa probabilità a ogni giro. Il vincitore viene scelto dal generatore casuale sicuro del tuo browser prima che la ruota inizi a girare.',
            ],
            [
                'question' => 'Posso dare a una voce più probabilità?',
                'answer' => 'Sì. Aggiungila su più righe e ogni riga avrà il suo spicchio.',
            ],
            [
                'question' => 'Come estraggo più vincitori diversi?',
                'answer' => 'Attiva Rimuovi il vincitore dopo ogni giro, così nessuno potrà vincere due volte.',
            ],
        ],
        'labels' => [
            'entry' => 'Opzione :number',
            'entries' => 'Partecipanti (uno per riga)',
            'spin' => 'Gira',
            'winner' => 'Il vincitore è',
            'history' => 'Risultati precedenti',
            'need_two' => 'Aggiungi almeno due voci per far girare la ruota.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Convertitore di fuso orario',
        'title' => 'Convertitore di fuso orario - Confronta l\'ora in tutto il mondo',
        'description' => 'Converti una data e un\'ora in un altro fuso orario e scopri che ore sono nelle principali città. L\'ora legale è inclusa.',
        'faq' => [
            [
                'question' => 'Viene considerata l\'ora legale?',
                'answer' => 'Sì. Il convertitore usa le regole in vigore in ogni città nella data che scegli, non quelle di oggi.',
            ],
            [
                'question' => 'Che cos\'è UTC?',
                'answer' => 'Il Tempo Coordinato Universale, lo standard da cui sono misurati tutti i fusi orari. UTC+7 è 7 ore avanti rispetto a UTC.',
            ],
            [
                'question' => 'La mia città non è nell\'elenco. Cosa devo scegliere?',
                'answer' => 'Scegli una città nello stesso fuso orario. Per la maggior parte dei paesi la capitale o la città più grande è una buona scelta.',
            ],
        ],
        'fields' => [
            'date' => 'Data',
            'time' => 'Ora',
        ],
        'labels' => [
            'difference' => 'Differenza di fuso orario',
            'ahead' => ':city è avanti di :hours',
            'behind' => ':city è indietro di :hours',
            'same_time' => 'Stessa ora',
            'skipped' => 'In questo momento le lancette avanzano, quindi quest\'ora non esiste nel primo fuso orario. È stata usata l\'ora valida successiva.',
            'date_required' => 'Inserisci una data e un\'ora',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Calcolatore IVA',
        'title' => 'Calcolatore IVA - Aggiungi o scorpora IVA e GST',
        'description' => 'Aggiungi l\'IVA a un prezzo, oppure ricava il prezzo netto e l\'imposta da un prezzo che già la include. Funziona con qualsiasi aliquota, anche GST e imposte sulle vendite.',
        'faq' => [
            [
                'question' => 'Come si scorpora l\'IVA da un prezzo?',
                'answer' => 'Dividi il prezzo per 1 più l\'aliquota. Con IVA al 20%, 120 ÷ 1,20 = 100, quindi l\'IVA è 20.',
            ],
            [
                'question' => 'Perché non posso semplicemente sottrarre il 20% dal totale?',
                'answer' => 'Perché l\'IVA è il 20% del prezzo netto, non del totale. Il 20% di 120 è 24, ma l\'IVA inclusa è solo 20.',
            ],
            [
                'question' => 'Quale aliquota devo usare?',
                'answer' => 'Le aliquote dipendono dal paese e dal prodotto. Verifica l\'aliquota in vigore presso la tua autorità fiscale.',
            ],
        ],
        'fields' => [
            'price' => 'Prezzo',
            'vat_rate' => 'Aliquota IVA',
        ],
        'labels' => [
            'net' => 'Prezzo senza IVA',
            'vat' => 'IVA',
            'gross' => 'Prezzo con IVA',
            'price_required' => 'Inserisci un prezzo',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Calcolatore stipendio Vietnam',
        'title' => 'Calcolatore stipendio lordo netto Vietnam 2027',
        'description' => 'Converti uno stipendio vietnamita da lordo a netto o da netto a lordo, con le aliquote contributive 2027, le detrazioni familiari e l\'imposta sul reddito delle persone fisiche.',
        'faq' => [
            [
                'question' => 'Come si calcola lo stipendio netto in Vietnam?',
                'answer' => 'Lo stipendio netto è lo stipendio lordo meno i contributi assicurativi obbligatori (10,5%) e l\'imposta sul reddito delle persone fisiche. L\'imposta si applica a quanto resta dopo i contributi e le detrazioni familiari.',
            ],
            [
                'question' => 'Quali sono le detrazioni familiari?',
                'answer' => '15,5 milioni di VND al mese per sé stessi e 6,2 milioni di VND per ogni persona a carico registrata.',
            ],
            [
                'question' => 'Cos\'è lo stipendio assicurativo?',
                'answer' => 'Lo stipendio che la tua azienda dichiara per l\'assicurazione sociale. Se è inferiore al tuo stipendio lordo, inseriscilo. Lascia 0 per usare lo stipendio completo.',
            ],
        ],
        'fields' => [
            'salary' => 'Stipendio mensile (VND)',
            'dependents' => 'Numero di persone a carico',
            'insurance_salary' => 'Stipendio assicurativo (VND, 0 = stipendio completo)',
        ],
        'labels' => [
            'gross' => 'Stipendio lordo',
            'net' => 'Stipendio netto',
            'insurance' => 'Assicurazione',
            'social' => 'Assicurazione sociale',
            'health' => 'Assicurazione sanitaria',
            'unemployment' => 'Assicurazione contro la disoccupazione',
            'income' => 'Reddito prima delle imposte',
            'personal_deduction' => 'Detrazione personale',
            'dependents_deduction' => 'Detrazione per persone a carico',
            'taxable' => 'Reddito imponibile',
            'tax' => 'Imposta sul reddito delle persone fisiche',
            'note' => 'Stima per residenti fiscali con contratto di lavoro di 3 mesi o più, secondo le regole in vigore dal 1° gennaio 2027. Le indennità esenti da imposta non sono incluse.',
            'salary_required' => 'Inserisci uno stipendio',
            'salary_too_high' => 'Questo stipendio è troppo alto per essere calcolato',
            'insurance_too_high' => 'Lo stipendio assicurativo è troppo alto per questo stipendio',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Calcolatore mancia',
        'title' => 'Calcolatore mancia - Dividi il conto con la mancia',
        'description' => 'Calcola la mancia su un conto e quanto paga ciascuno quando lo dividete.',
        'faq' => [
            [
                'question' => 'Quanta mancia devo lasciare?',
                'answer' => 'Dipende dal paese. Negli Stati Uniti nei ristoranti è usuale dal 15% al 20%, mentre in molti altri paesi il servizio è incluso o basta una piccola somma.',
            ],
            [
                'question' => 'Devo calcolare la mancia sull\'importo prima o dopo le tasse?',
                'answer' => 'Va bene entrambi. L\'importo al lordo delle tasse è la scelta tradizionale e dà una mancia un po\' più bassa.',
            ],
            [
                'question' => 'Che cosa fa l\'arrotondamento per eccesso?',
                'answer' => 'Ogni quota viene portata all\'importo intero successivo e la differenza viene aggiunta alla mancia.',
            ],
        ],
        'fields' => [
            'bill' => 'Conto',
            'tip_percent' => 'Mancia',
            'people' => 'Numero di persone',
        ],
        'labels' => [
            'per_person' => 'Ogni persona paga',
            'tip' => 'Mancia',
            'bill' => 'Conto',
            'total' => 'Totale con mancia',
            'people' => 'Persone',
            'tip_per_person' => 'Mancia a persona',
            'bill_required' => 'Inserisci l\'importo del conto',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Calcolatore della media voti (GPA)',
        'title' => 'Calcolatore GPA - Media dei voti per crediti',
        'description' => 'Calcola la tua media dei voti dalle lettere sulla scala 4.0, oppure una media ponderata di voti numerici su qualsiasi scala.',
        'faq' => [
            [
                'question' => 'Come si calcola il GPA?',
                'answer' => 'Moltiplica i punti di ogni voto per i crediti del corso, somma i risultati e dividi per il totale dei crediti.',
            ],
            [
                'question' => 'Quanti punti vale ogni lettera?',
                'answer' => 'A vale 4, B vale 3, C vale 2, D vale 1 e F vale 0. Un più aggiunge 0,3 e un meno toglie 0,3, ma anche A+ vale 4.',
            ],
            [
                'question' => 'Posso usarlo per voti in decimi, ventesimi o centesimi?',
                'answer' => 'Sì. Scegli i voti numerici e inserisci tutti i voti sulla stessa scala. Anche il risultato sarà su quella scala.',
            ],
        ],
        'labels' => [
            'course' => 'Corso',
            'credits' => 'Crediti',
            'grade' => 'Voto',
            'add' => 'Aggiungi corso',
            'remove' => 'Rimuovi corso',
            'gpa' => 'GPA',
            'average' => 'Media',
            'total_credits' => 'Crediti totali',
            'empty' => 'Scegli un voto per almeno un corso.',
        ],
    ],

    'online-timer' => [
        'name' => 'Timer online',
        'title' => 'Timer online, cronometro e Pomodoro - Gratis con suono',
        'description' => 'Un timer con conto alla rovescia e suono, un cronometro con giri e un timer Pomodoro per lavorare concentrati, tutto in una sola pagina.',
        'faq' => [
            [
                'question' => 'Il timer continua a funzionare in un\'altra scheda?',
                'answer' => 'Sì. Continua a contare e suona anche mentre usi altre schede, e il tempo rimanente compare nel titolo della scheda. Non chiudere la scheda e non mettere il computer in stop.',
            ],
            [
                'question' => 'Perché non sento nessun suono?',
                'answer' => 'Controlla che l\'opzione Suono sia attiva, che la scheda non sia silenziata e che il volume sia alto. Su smartphone disattiva anche la modalità silenziosa.',
            ],
            [
                'question' => 'Che cos\'è la tecnica del Pomodoro?',
                'answer' => 'Lavori per 25 minuti, poi riposi per 5. Dopo quattro sessioni fai una pausa più lunga di 15 minuti.',
            ],
        ],
        'labels' => [
            'hours' => 'Ore',
            'minutes' => 'Minuti',
            'seconds' => 'Secondi',
            'minutes_short' => 'min',
            'start' => 'Avvia',
            'pause' => 'Pausa',
            'lap' => 'Giro',
            'skip' => 'Salta',
            'finished' => 'Tempo scaduto!',
            'focus' => 'Concentrazione',
            'short_break' => 'Pausa breve',
            'long_break' => 'Pausa lunga',
            'sessions' => 'Sessioni completate',
            'lap_time' => 'Tempo giro',
            'total_time' => 'Tempo totale',
        ],
    ],
];

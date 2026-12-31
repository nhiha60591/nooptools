<?php

return [
    'json-formatter' => [
        'name' => 'Formatowanie JSON',
        'title' => 'Formatowanie i walidacja JSON online',
        'description' => 'Formatuj, sprawdzaj poprawność, minifikuj i sortuj JSON. Błędy pokazują dokładny wiersz i kolumnę.',
        'faq' => [
            [
                'question' => 'Czy mój JSON jest wysyłany na serwer?',
                'answer' => 'Nie. Formatowanie i walidacja odbywają się całkowicie w Twojej przeglądarce.',
            ],
            [
                'question' => 'Czy JSON można też zminifikować?',
                'answer' => 'Tak. Ustaw Tryb na Minifikuj, aby usunąć wszystkie białe znaki.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy JSON',
            'location' => 'wiersz :line, kolumna :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'Przeglądarka JSON',
        'title' => 'Przeglądarka JSON online - przeglądaj JSON jako drzewo',
        'description' => 'Wyświetl JSON jako zwijane drzewo. Wyszukuj klucze i wartości oraz kopiuj ścieżkę dowolnego węzła.',
        'faq' => [
            [
                'question' => 'Czy mój JSON jest wysyłany na serwer?',
                'answer' => 'Nie. JSON jest analizowany i wyświetlany jako drzewo całkowicie w Twojej przeglądarce.',
            ],
            [
                'question' => 'Jak uzyskać ścieżkę do wartości?',
                'answer' => 'Kliknij dowolny wiersz drzewa. Jego ścieżka, na przykład $.users[0].name, pojawi się pod drzewem wraz z przyciskiem kopiowania.',
            ],
            [
                'question' => 'Czy można otwierać duże pliki?',
                'answer' => 'Tak. Na początku rysowane są tylko pierwsze poziomy, a głębsze są wyświetlane po ich otwarciu, dzięki czemu duże dokumenty działają szybko.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy JSON',
            'location' => 'wiersz :line, kolumna :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Formatowanie XML',
        'title' => 'Formatowanie i upiększanie XML online',
        'description' => 'Formatuj i sprawdzaj poprawność XML, wybierając wcięcia według własnego wyboru.',
        'faq' => [
            [
                'question' => 'Czy narzędzie sprawdza mój XML?',
                'answer' => 'Tak. Parser XML w Twojej przeglądarce sprawdza dokument i zgłasza pierwszy błąd.',
            ],
            [
                'question' => 'Czy komentarze i CDATA są zachowywane?',
                'answer' => 'Tak. Komentarze, sekcje CDATA i instrukcje przetwarzania są zachowywane bez zmian.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Formatowanie SQL',
        'title' => 'Formatowanie i upiększanie SQL online',
        'description' => 'Formatuj zapytania SQL dla MySQL, PostgreSQL, SQLite, SQL Server i Oracle.',
        'faq' => [
            [
                'question' => 'Które dialekty SQL są obsługiwane?',
                'answer' => 'Standardowy SQL, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) oraz Oracle PL/SQL.',
            ],
            [
                'question' => 'Czy narzędzie wykonuje moje zapytanie?',
                'answer' => 'Nie. Zapytanie jest tylko przeformatowywane w Twojej przeglądarce i nigdy nie jest wykonywane.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie udało się sformatować SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Upiększacz HTML, CSS i JS',
        'title' => 'Upiększacz HTML, CSS i JavaScript online',
        'description' => 'Upiększaj zminifikowany lub nieuporządkowany kod HTML, CSS i JavaScript.',
        'faq' => [
            [
                'question' => 'Czy narzędzie potrafi rozminifikować kod?',
                'answer' => 'Tak. Wklej zminifikowany kod, a zostanie ponownie sformatowany w czytelne wiersze.',
            ],
            [
                'question' => 'Czy to zmienia sposób działania mojego kodu?',
                'answer' => 'Nie. Zmieniają się tylko białe znaki i podziały wierszy.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Konwerter JSON, YAML, XML i CSV',
        'title' => 'Konwertuj JSON na YAML, XML, CSV lub TOML online',
        'description' => 'Konwertuj dane między JSON, YAML, XML, CSV i TOML w dowolnym kierunku.',
        'faq' => [
            [
                'question' => 'Jak zapisywane są zagnieżdżone obiekty w CSV?',
                'answer' => 'Każdy wiersz musi być obiektem. Wartości zagnieżdżone są zapisywane jako tekst JSON w swojej komórce.',
            ],
            [
                'question' => 'Jak XML jest mapowany na JSON?',
                'answer' => 'Atrybuty stają się kluczami zaczynającymi się od @, powtarzające się elementy stają się tablicami, a tekst mieszany trafia do #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Nieprawidłowe dane wejściowe',
            'xml_unsupported' => 'Dane wejściowe XML wymagają przeglądarki z obsługą DOMParser.',
            'csv_needs_rows' => 'Dane wyjściowe CSV wymagają listy obiektów, na przykład [{"id": 1}].',
            'row' => 'wiersz :row',
            'toml_needs_table' => 'Dane wyjściowe TOML wymagają obiektu JSON na najwyższym poziomie, na przykład {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown na HTML',
        'title' => 'Konwerter Markdown na HTML z podglądem na żywo',
        'description' => 'Konwertuj Markdown w wariancie GitHub na HTML i podejrzyj wynik.',
        'faq' => [
            [
                'question' => 'Którego wariantu Markdown używa narzędzie?',
                'answer' => 'Wariantu GitHub Flavored Markdown, obejmującego tabele, listy zadań i bloki kodu ogrodzone znacznikami.',
            ],
            [
                'question' => 'Czy podgląd jest bezpieczny?',
                'answer' => 'Tak. Podgląd jest wyświetlany w piaskownicy, w której skrypty nie mogą się uruchomić.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML na Markdown',
        'title' => 'Konwerter HTML na Markdown online',
        'description' => 'Konwertuj HTML na czysty CommonMark lub Markdown w wariancie GitHub bezpośrednio w przeglądarce.',
        'faq' => [
            [
                'question' => 'Jaka jest różnica między CommonMark a GFM?',
                'answer' => 'CommonMark to ścisły standard Markdown. GitHub Flavored Markdown rozwija go o tabele, przekreślenie i listy zadań. W trybie CommonMark tabele i przekreślenia są zachowywane jako HTML, na co pozwala CommonMark.',
            ],
            [
                'question' => 'Czy skrypty i style są konwertowane?',
                'answer' => 'Nie. Elementy script, style i form są usuwane, ponieważ Markdown nie ma dla nich odpowiednika.',
            ],
            [
                'question' => 'Czy mogę przekonwertować Markdown z powrotem na HTML?',
                'answer' => 'Tak. Skorzystaj z konwertera Markdown na HTML, który dodatkowo pokazuje podgląd na żywo.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Konwerter znaczników czasu Unix',
        'title' => 'Konwerter znacznika czasu Unix na datę',
        'description' => 'Konwertuj znaczniki czasu Unix na daty i daty na znaczniki czasu, w UTC i w Twojej strefie czasowej.',
        'faq' => [
            [
                'question' => 'Sekundy czy milisekundy?',
                'answer' => 'Obie. Liczby o 12 lub więcej cyfrach są odczytywane jako milisekundy.',
            ],
            [
                'question' => 'Jakich formatów dat mogę użyć?',
                'answer' => 'ISO 8601, na przykład 2026-01-31T09:00:00Z, oraz większość popularnych formatów dat.',
            ],
        ],
        'labels' => [
            'invalid' => 'Wpisz znacznik czasu Unix lub datę.',
            'unix_seconds' => 'Sekundy Unix',
            'unix_milliseconds' => 'Unix milliseconds',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Lokalny (:zone)',
            'relative' => 'Względny',
        ],
    ],

    'color-converter' => [
        'name' => 'Konwerter kolorów',
        'title' => 'Konwerter kolorów: HEX, RGB, HSL i OKLCH',
        'description' => 'Konwertuj kolory między HEX, RGB, HSL i OKLCH, z obsługą przezroczystości.',
        'faq' => [
            [
                'question' => 'Jakie formaty wejściowe są obsługiwane?',
                'answer' => 'HEX (#rgb, #rrggbb, z kanałem alfa), rgb(), hsl() i oklch() w nowoczesnej lub klasycznej składni z przecinkami.',
            ],
            [
                'question' => 'Czym jest OKLCH?',
                'answer' => 'Przestrzeń barw, w której jednakowe zmiany wyglądają dla oka jednakowo różnie. Obsługują ją wszystkie nowoczesne przeglądarki.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie rozpoznano koloru. Użyj HEX, rgb(), hsl() lub oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Konwerter wielkości liter',
        'title' => 'Konwerter wielkości liter: camelCase, snake_case, kebab-case',
        'description' => 'Konwertuj tekst do camelCase, PascalCase, snake_case, kebab-case, Title Case i innych formatów.',
        'faq' => [
            [
                'question' => 'Czy mogę przekonwertować wiele wierszy naraz?',
                'answer' => 'Tak. Każdy wiersz jest konwertowany osobno.',
            ],
            [
                'question' => 'Czy akronimy są obsługiwane?',
                'answer' => 'Tak. Ciągi "getUserByID" i "HTTPResponse" są dzielone na właściwe słowa.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Kodowanie i dekodowanie Base64',
        'title' => 'Koder i dekoder Base64 online',
        'description' => 'Koduj tekst do Base64 lub dekoduj Base64 do tekstu, z pełną obsługą UTF-8.',
        'faq' => [
            [
                'question' => 'Co to jest Base64 bezpieczny dla URL?',
                'answer' => 'Używa znaków - i _ zamiast + i / oraz pomija dopełnienie =, dzięki czemu nadaje się do adresów URL.',
            ],
            [
                'question' => 'Czy obsługiwane są emoji i znaki diakrytyczne?',
                'answer' => 'Tak. Tekst jest najpierw kodowany w UTF-8.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy Base64 lub wynik nie jest tekstem w UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Kodowanie i dekodowanie URL',
        'title' => 'Koder i dekoder URL online',
        'description' => 'Koduj procentowo lub dekoduj adresy URL oraz wartości ciągów zapytania.',
        'faq' => [
            [
                'question' => 'Komponent URL czy pełny URL?',
                'answer' => 'Komponent URL koduje także znaki takie jak / ? & =. Pełny URL zachowuje je, aby adres nadal działał.',
            ],
            [
                'question' => 'Czy znak + jest dekodowany jako spacja?',
                'answer' => 'Tak, podczas dekodowania komponentu URL, jak w danych formularzy HTML.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowe kodowanie procentowe w wierszu :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Dekoder JWT',
        'title' => 'Dekoder JWT: odczytaj roszczenia JSON Web Token',
        'description' => 'Zdekoduj JSON Web Token, aby odczytać jego nagłówek, ładunek i datę wygaśnięcia.',
        'faq' => [
            [
                'question' => 'Czy bezpiecznie jest wkleić tutaj token?',
                'answer' => 'Token jest dekodowany wyłącznie w Twojej przeglądarce. Mimo to unikaj udostępniania aktywnych tokenów z środowiska produkcyjnego.',
            ],
            [
                'question' => 'Czy narzędzie weryfikuje podpis?',
                'answer' => 'Nie. Weryfikacja wymaga sekretu lub klucza publicznego, które nigdy nie powinny opuszczać Twojego serwera.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT składa się z trzech części oddzielonych kropkami.',
            'invalid_part' => 'Nie udało się zdekodować części: :part.',
            'header' => 'Nagłówek',
            'payload' => 'Ładunek',
            'claims' => 'Znaczniki czasu',
            'issued_at' => 'Wystawiono',
            'not_before' => 'Nieaktywny przed',
            'expires_at' => 'Wygasa',
            'expired' => 'wygasł',
            'not_expired' => 'nadal ważny',
            'signature_note' => 'Podpis nie został zweryfikowany: weryfikacja wymaga sekretu lub klucza publicznego.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Generator UUID i ULID',
        'title' => 'Generator UUID v4, UUID v7 i ULID',
        'description' => 'Generuj losowe wartości UUID v4, uporządkowane czasowo UUID v7 i ULID hurtowo.',
        'faq' => [
            [
                'question' => 'Której wersji powinienem użyć?',
                'answer' => 'UUID v7 i ULID sortują się według czasu utworzenia, co dobrze sprawdza się w kluczach bazy danych. UUID v4 jest w pełni losowy.',
            ],
            [
                'question' => 'Czy są wystarczająco losowe?',
                'answer' => 'Tak. Korzystają z kryptograficznie bezpiecznego generatora liczb losowych Twojej przeglądarki.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Generator skrótów',
        'title' => 'Generator skrótów MD5, SHA-1, SHA-256 i SHA-512',
        'description' => 'Generuj skróty MD5, SHA-1, SHA-256, SHA-384 i SHA-512 dowolnego tekstu.',
        'faq' => [
            [
                'question' => 'Czy mogę za pomocą tego narzędzia haszować hasła?',
                'answer' => 'Nie przechowuj haseł jako zwykłych skrótów. Zamiast tego użyj bcrypt lub Argon2 na swoim serwerze.',
            ],
            [
                'question' => 'Czy MD5 jest nadal bezpieczny?',
                'answer' => 'Tylko do sum kontrolnych. MD5 i SHA-1 są złamane w zastosowaniach związanych z bezpieczeństwem.',
            ],
        ],
        'labels' => [
            'needs_https' => 'Skróty SHA wymagają bezpiecznego połączenia (HTTPS). Otwórz tę stronę przez HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Licznik słów i znaków',
        'title' => 'Licznik słów i znaków online',
        'description' => 'Licz słowa, znaki, zdania, akapity oraz czas czytania w dowolnym języku.',
        'faq' => [
            [
                'question' => 'Czy liczy słowa po japońsku lub chińsku?',
                'answer' => 'Tak. Słowa są wykrywane za pomocą świadomego języka segmentatora tekstu Twojej przeglądarki.',
            ],
            [
                'question' => 'Jak obliczany jest czas czytania?',
                'answer' => 'Przy założeniu 200 słów na minutę, zaokrąglony w górę.',
            ],
        ],
        'labels' => [
            'words' => 'Słowa',
            'characters' => 'Znaki',
            'characters_no_spaces' => 'Znaki bez spacji',
            'sentences' => 'Zdania',
            'paragraphs' => 'Akapity',
            'lines' => 'Wiersze',
            'reading_time' => 'Czas czytania',
            'minutes' => ':count min',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Przeglądarka XML',
        'title' => 'Przeglądarka XML online – przeglądaj XML jako drzewo',
        'description' => 'Przeglądaj XML jako zwijane drzewo z atrybutami, wyszukiwaniem i ścieżkami węzłów. Dodatkowo formatuje i sprawdza poprawność.',
        'faq' => [
            [
                'question' => 'Czy mój XML jest wysyłany na serwer?',
                'answer' => 'Nie. XML jest analizowany i wyświetlany jako drzewo w Twojej przeglądarce.',
            ],
            [
                'question' => 'Jak wyświetlane są atrybuty?',
                'answer' => 'Atrybuty pojawiają się jako klucze zaczynające się od @, np. @id. Tekst zmieszany z elementami potomnymi pojawia się jako #text.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'Przeglądarka HTML',
        'title' => 'Przeglądarka HTML online – podgląd i formatowanie HTML',
        'description' => 'Wklej HTML, aby zobaczyć jego wygląd po renderowaniu, i otrzymaj go starannie wcięty. Skrypty są zablokowane, więc podgląd jest bezpieczny.',
        'faq' => [
            [
                'question' => 'Czy JavaScript w moim HTML zostanie uruchomiony?',
                'answer' => 'Nie. Podgląd znajduje się w izolowanej ramce z wyłączonymi skryptami, więc wklejony kod nie może się uruchomić ani połączyć z tą stroną.',
            ],
            [
                'question' => 'Czy mój HTML jest przesyłany?',
                'answer' => 'Nie. Formatowanie i podgląd odbywają się w Twojej przeglądarce.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Walidator CSS',
        'title' => 'Walidator CSS online – sprawdź CSS pod kątem błędów',
        'description' => 'Znajdź nieznane właściwości, nieprawidłowe wartości, błędne selektory i niezamknięte nawiasy klamrowe, wraz z numerami wierszy.',
        'faq' => [
            [
                'question' => 'Jak walidator decyduje, co jest poprawne?',
                'answer' => 'Pyta silnik CSS Twojej przeglądarki. Właściwość lub wartość, której przeglądarka nie obsługuje, zostaje zgłoszona, więc wyniki odpowiadają nowoczesnym przeglądarkom.',
            ],
            [
                'question' => 'Dlaczego właściwość z prefiksem producenta jest oznaczona?',
                'answer' => 'Prefiksy, takie jak -moz-, działają tylko w jednej przeglądarce. Jeśli Twoja obecna przeglądarka go nie zna, zostaje on wypisany, abyś mógł sprawdzić, czy nadal jest potrzebny.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie potrafi sprawdzić CSS.',
            'missing_colon' => 'Oczekiwano „właściwość: wartość”, ale znaleziono „:text”',
            'empty_value' => '„:property” nie ma wartości',
            'unknown_property' => 'Nieznana właściwość „:property”',
            'unknown_vendor_property' => 'Właściwość z prefiksem producenta „:property” nie jest obsługiwana przez tę przeglądarkę',
            'invalid_value' => 'Nieprawidłowa wartość dla „:property”: :value',
            'unknown_at_rule' => 'Nieznana reguła at-rule :name',
            'missing_selector' => 'Reguła nie ma selektora',
            'invalid_selector' => 'Nieprawidłowy selektor „:selector”',
            'unexpected_brace' => 'Nieoczekiwane „}” bez otwartego bloku',
            'unexpected_text' => 'Nieoczekiwany tekst „:text”',
            'unclosed_block' => 'Blok otwarty tutaj nigdy nie zostaje zamknięty',
            'valid' => 'Nie znaleziono błędów.',
            'summary' => ':rules reguł i :declarations deklaracji sprawdzono.',
            'found' => 'Znaleziono problemy: :count',
            'line' => 'Linia :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Tabela HTML z Excela',
        'title' => 'Konwerter Excel na tabelę HTML online',
        'description' => 'Wklej komórki z Excela lub Arkuszy Google albo plik CSV i otrzymaj czystą tabelę HTML z podglądem na żywo.',
        'faq' => [
            [
                'question' => 'Czy mogę przesłać plik .xlsx?',
                'answer' => 'Nie bezpośrednio. Zaznacz komórki w Excelu, skopiuj je i wklej tutaj. Możesz też otworzyć plik CSV.',
            ],
            [
                'question' => 'Czy kod HTML jest escapowany?',
                'answer' => 'Tak. Znaki takie jak < i & w komórkach są zamieniane na encje, więc tabela pokazuje dokładnie to, co wkleiłeś.',
            ],
        ],
        'labels' => [
            'empty' => 'Nie znaleziono wierszy',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Konwerter systemów liczbowych',
        'title' => 'Konwerter szesnastkowy na dziesiętny, dziesiętny na szesnastkowy i binarny',
        'description' => 'Konwertuj liczby między systemem dziesiętnym, szesnastkowym, binarnym i ósemkowym. Obsługuje bardzo duże i ujemne liczby.',
        'faq' => [
            [
                'question' => 'Skąd narzędzie wie, jakiego systemu użyłem?',
                'answer' => 'Użyj prefiksu: 0x dla szesnastkowego, 0b dla binarnego, 0o dla ósemkowego. Bez prefiksu same cyfry oznaczają system dziesiętny, a litery A-F oznaczają system szesnastkowy. Możesz też wybrać system w polu Z.',
            ],
            [
                'question' => 'Czy istnieje limit rozmiaru?',
                'answer' => 'Brak praktycznego limitu. Liczby są obsługiwane jako duże liczby całkowite, więc zachowywana jest każda cyfra.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowa liczba: :value',
            'decimal' => 'Dziesiętny',
            'hex' => 'Szesnastkowy',
            'binary' => 'Binarny',
            'octal' => 'Ósemkowy',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Konwerter REM na PX',
        'title' => 'Konwerter REM na PX i PX na REM',
        'description' => 'Konwertuj rem na px i px na rem przy dowolnym rozmiarze bazowej czcionki. Działa na pojedynczych wartościach i całych blokach CSS.',
        'faq' => [
            [
                'question' => 'Jaki rozmiar bazowej czcionki ustawić?',
                'answer' => 'Przeglądarki domyślnie używają 16px, więc 1rem = 16px. Zmień tę wartość, jeśli Twoja strona ustawia inny rozmiar czcionki na elemencie html.',
            ],
            [
                'question' => 'Czy mogę wkleić CSS?',
                'answer' => 'Tak. Każda wartość rem (lub px, gdy konwertujesz w drugą stronę) w tekście zostanie przeliczona, a reszta zostanie zachowana.',
            ],
        ],
        'labels' => [
            'invalid_base' => 'Rozmiar bazowej czcionki musi być większy niż 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Generator odcieni kolorów',
        'title' => 'Generator odcieni, tintów i tonów z HEX',
        'description' => 'Twórz tinty, odcienie i tony dowolnego koloru HEX, RGB lub HSL w krokach co 10%. Kliknij próbkę, aby ją skopiować.',
        'faq' => [
            [
                'question' => 'Jaka jest różnica między tintami, odcieniami i tonami?',
                'answer' => 'Tint dodaje biel, odcień (shade) dodaje czerń, a ton dodaje szarość. Każdy wiersz przechodzi od Twojego koloru do czystej mieszanki w krokach co 10%.',
            ],
            [
                'question' => 'Jakie formaty kolorów mogę wpisać?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() i oklch().',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy kolor. Spróbuj #3b82f6, rgb(59 130 246) lub hsl(217 91% 60%).',
            'tints' => 'Tinty',
            'shades' => 'Odcienie',
            'tones' => 'Odcienie',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Obraz na Base64',
        'title' => 'Konwerter obrazu na Base64 online',
        'description' => 'Zamień obraz na adres URL danych Base64, tło CSS, znacznik HTML img lub Markdown. Działa offline.',
        'faq' => [
            [
                'question' => 'Czy mój obraz jest przesyłany?',
                'answer' => 'Nie. Plik jest odczytywany przez przeglądarkę i nigdy nie opuszcza Twojego urządzenia.',
            ],
            [
                'question' => 'Kiedy warto osadzić obraz jako Base64?',
                'answer' => 'Dla małych ikon i obrazków, aby zaoszczędzić jedno żądanie. Base64 jest około jedną trzecią większe od pliku, dlatego przy dużych obrazach lepiej korzystać ze zwykłych plików.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie udało się odczytać tego pliku jako obrazu',
        ],
    ],

    'background-remover' => [
        'name' => 'Usuwanie tła',
        'title' => 'Usuń tło ze zdjęcia online, za darmo',
        'description' => 'Usuń tło ze zdjęcia w kilka sekund. Pobierz przezroczysty plik PNG lub umieść obiekt na jednolitym kolorze.',
        'faq' => [
            [
                'question' => 'Czy mój obraz jest przesyłany?',
                'answer' => 'Tylko przy metodzie AI. Obrazy na prostym, jednokolorowym tle, takie jak większość logo i ikon, są przetwarzane w przeglądarce i nigdy nie opuszczają Twojego urządzenia. Zdjęcia są wysyłane przez HTTPS na nasz serwer do modelu AI i usuwane w ciągu godziny. Nigdy nie są udostępniane ani wykorzystywane do niczego innego.',
            ],
            [
                'question' => 'Co robią tryby Automatycznie, AI i Jednolite tło?',
                'answer' => 'Jednolite tło usuwa jeden równomierny kolor tła z gładkimi krawędziami, co daje najostrzejszy efekt w przypadku logo, ikon i grafik. AI znajduje obiekt na zdjęciu. Automatycznie używa trybu Jednolite tło, gdy krawędzie obrazu mają jeden kolor, a w pozostałych przypadkach AI. Zwiększ tolerancję koloru, jeśli zostaje część tła, a zmniejsz ją, jeśli znikają fragmenty obiektu.',
            ],
            [
                'question' => 'Jakie obrazy sprawdzają się najlepiej?',
                'answer' => 'Zdjęcia z jednym wyraźnym obiektem, takim jak osoba, produkt czy zwierzę, na tle, które się od niego odróżnia. Cienkie włosy i przezroczyste przedmioty mogą wymagać drobnych poprawek.',
            ],
            [
                'question' => 'Jakie formaty i rozmiary są obsługiwane?',
                'answer' => 'Obrazy PNG, JPG i WebP do 20 MB i 6000 × 6000 pikseli. Wynik jest zawsze plikiem PNG o takim samym rozmiarze jak Twój obraz.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Użyj obrazu PNG, JPG lub WebP do 20 MB i 6000 × 6000 pikseli',
            'rate_limited' => 'Zbyt wiele obrazów w krótkim czasie. Poczekaj minutę i spróbuj ponownie',
            'timeout' => 'To trwa zbyt długo. Spróbuj ponownie lub użyj mniejszego obrazu',
            'failed' => 'Nie udało się usunąć tła z tego obrazu. Spróbuj z innym',
            'network' => 'Nie można połączyć się z serwerem. Sprawdź połączenie i spróbuj ponownie',
            'method_solid' => 'Jednolite tło · w przeglądarce',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Kompresor obrazów',
        'title' => 'Kompresja obrazów online – zmniejsz rozmiar plików JPG, PNG i WebP',
        'description' => 'Zmniejszaj obrazy JPG, PNG i WebP w przeglądarce. Wybierz jakość i zobacz, ile miejsca zaoszczędzisz. Nic nie jest przesyłane.',
        'faq' => [
            [
                'question' => 'Czy mój obraz jest przesyłany?',
                'answer' => 'Nie. Obraz jest kompresowany w przeglądarce i nigdy nie opuszcza Twojego urządzenia.',
            ],
            [
                'question' => 'Co robi tryb Inteligentny?',
                'answer' => 'Zdjęcia JPG pozostają w formacie JPG, a wszystko inne, np. zrzuty ekranu PNG i grafiki, zapisuje jako WebP. WebP jest znacznie mniejszy niż PNG i zachowuje przezroczystość.',
            ],
            [
                'question' => 'Jakiej jakości powinienem użyć?',
                'answer' => '70–80% to dobry kompromis dla zdjęć w internecie: plik jest znacznie mniejszy, a różnicy trudno dostrzec. Dla miniatur wybierz niższą jakość, a dla obrazów, które będą powiększane – wyższą.',
            ],
            [
                'question' => 'Dlaczego mój obraz nie jest mniejszy?',
                'answer' => 'Jest już dobrze skompresowany. Gdy ponowna kompresja nie zaoszczędziłaby miejsca, otrzymasz oryginał.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie może otworzyć tego obrazu. Spróbuj użyć pliku PNG, JPG, GIF lub WebP',
            'size_change' => 'było :from (:percent)',
            'already_small' => 'już dobrze skompresowany, zachowano oryginał',
        ],
    ],

    'image-resizer' => [
        'name' => 'Zmiana rozmiaru obrazów',
        'title' => 'Zmiana rozmiaru obrazów online – szerokość i wysokość w pikselach',
        'description' => 'Zmień rozmiar obrazu JPG, PNG lub WebP na dokładną szerokość i wysokość w pikselach, z zachowaniem proporcji, jeśli chcesz. Działa w przeglądarce.',
        'faq' => [
            [
                'question' => 'Jak zachować proporcje?',
                'answer' => 'Wpisz tylko szerokość lub tylko wysokość, a drugą zostaw na 0. Zostanie obliczona automatycznie. Gdy ustawisz obie wartości i wybierzesz Zachowaj proporcje, obraz zmieści się w tym rozmiarze.',
            ],
            [
                'question' => 'Czy mogę powiększyć obraz?',
                'answer' => 'Tak, do 10 000 pikseli na każdym boku. Powiększanie nie dodaje szczegółów, więc mały obraz będzie wyglądał mniej ostro.',
            ],
            [
                'question' => 'Jaki format otrzymam?',
                'answer' => 'Taki sam jak Twój obraz: JPG pozostaje JPG, PNG pozostaje PNG, a WebP pozostaje WebP. Inne formaty, np. GIF, są zapisywane jako PNG.',
            ],
            [
                'question' => 'Czy mój obraz jest przesyłany?',
                'answer' => 'Nie. Rozmiar jest zmieniany w przeglądarce, a obraz nigdy nie opuszcza Twojego urządzenia.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie może otworzyć tego obrazu. Spróbuj użyć pliku PNG, JPG, GIF lub WebP',
            'size_required' => 'Podaj szerokość, wysokość lub obie wartości',
            'too_large' => 'Wynik może mieć najwyżej :max pikseli na każdym boku',
            'original_size' => 'było :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Konwerter obrazów',
        'title' => 'Konwerter obrazów – konwertuj PNG, JPG i WebP online',
        'description' => 'Konwertuj obrazy między formatami PNG, JPG i WebP w przeglądarce: WebP na PNG, PNG na JPG, JPG na WebP i inne. Nic nie jest przesyłane.',
        'faq' => [
            [
                'question' => 'Jakie formaty mogę konwertować?',
                'answer' => 'Dowolny obraz, który otworzy Twoja przeglądarka, w tym PNG, JPG, GIF, WebP, SVG, BMP i AVIF, na PNG, JPG lub WebP.',
            ],
            [
                'question' => 'Co dzieje się z przezroczystością?',
                'answer' => 'PNG i WebP ją zachowują. JPG nie obsługuje przezroczystości, więc przezroczyste obszary są wypełniane wybranym kolorem tła.',
            ],
            [
                'question' => 'Co zmienia Jakość?',
                'answer' => 'Stopień kompresji JPG i WebP. Niższa jakość oznacza mniejszy plik. PNG jest bezstratny, więc jakość go nie dotyczy.',
            ],
            [
                'question' => 'Czy animowane GIF-y są obsługiwane?',
                'answer' => 'Konwertowana jest tylko pierwsza klatka.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie może otworzyć tego obrazu. Spróbuj użyć pliku PNG, JPG, GIF lub WebP',
            'format_unsupported' => 'Twoja przeglądarka nie może zapisać tego formatu, obraz zapisano jako PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Obracanie i odbijanie obrazu',
        'title' => 'Obracanie obrazu online - obróć o 90° i odbij zdjęcie',
        'description' => 'Obróć obraz o 90°, 180° lub 270° i odbij go w poziomie lub w pionie, aby uzyskać lustrzane odbicie. Działa w przeglądarce, nic nie jest przesyłane na serwer.',
        'faq' => [
            [
                'question' => 'Dlaczego moje zdjęcie jest obrócone na bok?',
                'answer' => 'Telefony zapisują informację o tym, jak były trzymane, osobno od samego zdjęcia, a niektóre aplikacje ją ignorują. Obróć zdjęcie tutaj i pobierz je, aby naprawić to na stałe.',
            ],
            [
                'question' => 'Jak zrobić lustrzane odbicie obrazu?',
                'answer' => 'Włącz opcję Odbij w poziomie, aby zamienić lewą i prawą stronę, jak w lustrze. Opcja Odbij w pionie odwraca obraz do góry nogami.',
            ],
            [
                'question' => 'Czy obracanie obniża jakość?',
                'answer' => 'Obrazy PNG zachowują każdy piksel. Pliki JPG i WebP są zapisywane ponownie w wysokiej jakości, więc różnicę bardzo trudno zauważyć.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie może otworzyć tego obrazu. Spróbuj użyć pliku PNG, JPG, GIF lub WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 na obraz',
        'title' => 'Dekoder Base64 na obraz online',
        'description' => 'Wklej Base64 lub adres URL danych, aby zobaczyć podgląd obrazu, sprawdzić jego rozmiar i pobrać go jako plik.',
        'faq' => [
            [
                'question' => 'Czy potrzebny jest prefiks data:image/...?',
                'answer' => 'Nie. Działa też zwykły Base64. Typ obrazu jest rozpoznawany na podstawie pierwszych bajtów pliku.',
            ],
            [
                'question' => 'Jakie formaty są obsługiwane?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO i AVIF, o ile Twoja przeglądarka potrafi je wyświetlić.',
            ],
        ],
        'labels' => [
            'invalid' => 'To nie jest prawidłowy Base64',
            'not_image' => 'Ten Base64 nie zawiera obrazu, który Twoja przeglądarka potrafi wyświetlić',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Binarny na tekst',
        'title' => 'Konwerter binarny na tekst i ASCII online',
        'description' => 'Zamieniaj kody ASCII w postaci binarnej, szesnastkowej, ósemkowej lub dziesiętnej na tekst i z powrotem. Obsługuje UTF-8 i emoji.',
        'faq' => [
            [
                'question' => 'Co robi format dziesiętny?',
                'answer' => 'Odczytuje i zapisuje kody znaków, na przykład 72 105 dla „Hi”. Są to kody ASCII dla tekstu angielskiego oraz punkty kodowe Unicode dla pozostałych znaków.',
            ],
            [
                'question' => 'Czy potrzebne są spacje między bajtami?',
                'answer' => 'Nie. Długi ciąg, np. 0100100001101001, jest automatycznie dzielony na bajty po 8 bitów.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" nie jest prawidłowe dla tego formatu',
            'byte_range' => '":token" przekracza jeden bajt (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Szyfruj i deszyfruj tekst',
        'title' => 'Szyfrowanie i deszyfrowanie tekstu online za pomocą AES-256',
        'description' => 'Zaszyfruj tekst hasłem za pomocą AES-256-GCM, a następnie odszyfruj go tym samym hasłem.',
        'faq' => [
            [
                'question' => 'Jak silne jest szyfrowanie?',
                'answer' => 'Używa AES-256-GCM. Klucz powstaje z Twojego hasła za pomocą PBKDF2-SHA-256 z 250 000 iteracji oraz losowej soli, dlatego najbardziej liczy się długie hasło.',
            ],
            [
                'question' => 'Dlaczego wynik za każdym razem jest inny?',
                'answer' => 'Za każdym razem używana jest nowa losowa sól i wektor IV, więc ten sam tekst nigdy nie zaszyfruje się do tego samego wyniku. Każdy z wyników można odszyfrować.',
            ],
            [
                'question' => 'Czy mogę odszyfrować tekst wygenerowany przez inne narzędzia?',
                'answer' => 'Tylko tekst wygenerowany przez to narzędzie. Inne narzędzia używają innych formatów.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Twoja przeglądarka nie obsługuje tutaj szyfrowania. Użyj bezpiecznej strony (https).',
            'password_required' => 'Wpisz hasło',
            'invalid' => 'To nie jest tekst zaszyfrowany przez to narzędzie',
            'wrong_password' => 'Błędne hasło lub tekst został zmieniony',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Losowy generator emoji',
        'title' => 'Losowy generator emoji - wybierz losowe emoji',
        'description' => 'Wylosuj emoji ze wszystkich kategorii albo tylko z kategorii uśmiechy, zwierzęta, jedzenie, flagi i inne.',
        'faq' => [
            [
                'question' => 'Czy wybór naprawdę jest losowy?',
                'answer' => 'Tak. Narzędzie korzysta z bezpiecznego generatora liczb losowych w Twojej przeglądarce.',
            ],
            [
                'question' => 'Dlaczego niektóre emoji wyglądają inaczej?',
                'answer' => 'Każdy system rysuje emoji własną czcionką, więc na Apple, Androidzie i Windows wyglądają nieco inaczej.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Generator kodów 2FA',
        'title' => 'Generator kodów 2FA – uzyskaj kody 2FA z klucza tajnego (TOTP)',
        'description' => 'Wklej klucz tajny 2FA lub link otpauth:// i otrzymaj aktualny 6-cyfrowy kod uwierzytelniania dwuskładnikowego. Kody są generowane w przeglądarce i odświeżają się automatycznie.',
        'faq' => [
            [
                'question' => 'Czy mój klucz tajny 2FA jest dokądś wysyłany?',
                'answer' => 'Nie. Kody są obliczane w Twojej przeglądarce za pomocą interfejsu Web Crypto API. Twój klucz tajny nigdy nie jest wysyłany na nasze serwery ani przechowywany.',
            ],
            [
                'question' => 'Gdzie znajdę swój klucz tajny 2FA?',
                'answer' => 'Po włączeniu uwierzytelniania dwuskładnikowego większość serwisów pokazuje kod QR oraz link w stylu „Nie możesz zeskanować?”, który ujawnia klucz – ciąg liter A–Z i cyfr 2–7.',
            ],
            [
                'question' => 'Dlaczego mój kod jest odrzucany?',
                'answer' => 'Kody zależą od czasu, więc sprawdź, czy zegar w urządzeniu jest ustawiony poprawnie. Jeśli serwis używa niestandardowych ustawień, sprawdź też liczbę cyfr, okres ważności i algorytm.',
            ],
            [
                'question' => 'Czy mogę używać go dla kilku kont?',
                'answer' => 'Tak. Wpisz każdy klucz tajny lub link otpauth:// w osobnej linii, aby zobaczyć wszystkie kody naraz.',
            ],
            [
                'question' => 'Czy powinienem używać tego zamiast aplikacji uwierzytelniającej?',
                'answer' => 'Użyj go do przetestowania klucza, skonfigurowania konta lub uzyskania kodu, gdy nie masz pod ręką telefonu. Do codziennego logowania przechowuj klucze w aplikacji uwierzytelniającej lub menedżerze haseł.',
            ],
        ],
        'labels' => [
            'empty' => 'Wklej po lewej klucz tajny 2FA lub link otpauth://, aby zobaczyć jego kod.',
            'next' => 'Następny:',
            'refreshes' => 'Nowy kod za :seconds s',
            'invalid_secret' => 'Nieprawidłowy klucz tajny 2FA: :value. Użyj liter A–Z i cyfr 2–7.',
            'invalid_uri' => 'Nie udało się odczytać tego linku otpauth://.',
            'hotp_unsupported' => 'Obsługiwane są tylko kody czasowe (otpauth://totp).',
            'needs_https' => 'Twoja przeglądarka zezwala na to narzędzie tylko na stronie zabezpieczonej (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Generator kodów QR',
        'title' => 'Darmowy generator kodów QR – twórz kody QR jako SVG lub PNG',
        'description' => 'Zamień link, tekst, dane logowania do Wi-Fi lub wizytówkę w kod QR. Wybierz kolory, rozmiar i korekcję błędów, a potem pobierz go jako SVG lub PNG. Bez rejestracji i bez znaku wodnego.',
        'faq' => [
            [
                'question' => 'Czy te kody QR wygasają?',
                'answer' => 'Nie. Tekst jest zapisany w samym kodzie QR, a nie na serwerze, więc kod działa tak długo, jak ważna jest jego zawartość. Nie ma przekierowania śledzącego, które dałoby się wyłączyć.',
            ],
            [
                'question' => 'Pobrać SVG czy PNG?',
                'answer' => 'SVG to obraz wektorowy, który jest ostry w każdym rozmiarze, więc najlepiej nadaje się do druku i programów graficznych. PNG to obraz rastrowy, który działa wszędzie, na przykład w dokumentach, komunikatorach i na stronach internetowych.',
            ],
            [
                'question' => 'Jaki poziom korekcji błędów wybrać?',
                'answer' => 'Średni sprawdza się w większości zastosowań. Wybierz wysoki, jeśli kod będzie drukowany w małym rozmiarze, może się zabrudzić lub zostanie na nim umieszczone logo. Niski daje najmniejszy kod dla długiego tekstu wyświetlanego na ekranie.',
            ],
            [
                'question' => 'Ile tekstu zmieści się w kodzie QR?',
                'answer' => 'Do 2953 bajtów tekstu na poziomie niskim lub 7089 cyfr. Im więcej danych, tym gęstszy kod i trudniejsze skanowanie, dlatego warto skracać linki.',
            ],
            [
                'question' => 'Czy mogę zmienić kolory?',
                'answer' => 'Tak. Wpisz dowolne kolory HEX, ale zadbaj o ciemny kod na jasnym tle i mocny kontrast. Wiele skanerów nie odczytuje jasnych kodów na ciemnym tle.',
            ],
            [
                'question' => 'Czy mój tekst jest dokądś wysyłany?',
                'answer' => 'Nie. Kod QR powstaje w Twojej przeglądarce, więc tekst, w tym hasła do Wi-Fi, nigdy nie trafia na nasze serwery.',
            ],
            [
                'question' => 'Czy mogę dodać swoje logo?',
                'answer' => 'Tak. Kliknij Otwórz plik obok pola Logo i wybierz obraz. Zostanie umieszczony na środku kodu, a kod przełączy się na wysoki poziom korekcji błędów, dzięki czemu nadal będzie się skanował. Rozmiar logo nie powinien przekraczać 30%. Przetestuj kod swoim telefonem.',
            ],
        ],
        'labels' => [
            'details' => 'Wersja :version · :modules × :modules modułów',
            'too_long' => 'Ten tekst jest za długi na kod QR. Przy tym poziomie korekcji błędów limit wynosi :limit bajtów. Skróć tekst lub wybierz niższy poziom.',
            'invalid_color' => '„:value” nie jest prawidłowym kolorem. Użyj kodu HEX, na przykład #000000.',
            'logo_level' => 'Wysoka korekcja błędów (logo)',
            'invalid_logo' => 'Logo musi być plikiem graficznym, na przykład PNG, JPG lub SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Generator kodów QR dla banków w Wietnamie',
        'title' => 'Generator kodów QR dla banków w Wietnamie – kod QR do przelewu (statyczny lub dynamiczny)',
        'description' => 'Utwórz kod QR do przelewu bankowego, który zeskanuje każda wietnamska aplikacja bankowa. Wybierz bank, wpisz numer konta, a dla dynamicznego kodu QR dodaj kwotę i tytuł przelewu.',
        'faq' => [
            [
                'question' => 'Czym różni się statyczny kod QR od dynamicznego?',
                'answer' => 'Statyczny kod QR zawiera tylko bank i numer konta, więc kwotę wpisuje płatnik. Możesz go wydrukować raz i używać przy każdej płatności. Dynamiczny kod QR zawiera też kwotę, więc płatnik tylko zatwierdza przelew. Twórz nowy kod dla każdego zamówienia lub faktury.',
            ],
            [
                'question' => 'Jakie aplikacje go zeskanują?',
                'answer' => 'Każda aplikacja bankowa w Wietnamie obsługująca przelewy NAPAS 247, w tym Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB i VPBank, a także portfele takie jak MoMo i ZaloPay.',
            ],
            [
                'question' => 'Czy dynamiczny kod QR wygasa?',
                'answer' => 'Nie. „Dynamiczny” oznacza tutaj, że kod zawiera kwotę, a nie że jest przechowywany online. Dane są zapisane w samym kodzie, więc działa tak długo, jak otwarte jest konto.',
            ],
            [
                'question' => 'Dlaczego z tytułu przelewu znikają znaki diakrytyczne?',
                'answer' => 'Banki akceptują w tytule przelewu tylko litery bez znaków diakrytycznych, cyfry i spacje, więc „Thanh toán” zmienia się w „Thanh toan”. Tytuł może mieć do 50 znaków.',
            ],
            [
                'question' => 'Czy muszę podawać imię i nazwisko właściciela konta?',
                'answer' => 'Nie. Aplikacja bankowa płatnika sprawdza dane odbiorcy na podstawie banku i numeru konta i pokazuje je przed zatwierdzeniem przelewu, więc płatnik może je zweryfikować.',
            ],
            [
                'question' => 'Czy moje dane bankowe są gdzieś wysyłane?',
                'answer' => 'Nie. Kod QR powstaje w Twojej przeglądarce, więc numer konta, kwota i tytuł nigdy nie trafiają na nasze serwery.',
            ],
            [
                'question' => 'Do czego służy identyfikator transakcji?',
                'answer' => 'Użyj go jako numeru zamówienia, faktury lub rezerwacji, aby łatwo dopasować każdą płatność. Jest zapisany w polu referencyjnym kodu QR i dodany na początku tytułu przelewu, ponieważ większość banków pokazuje na wyciągu tylko tytuł. Używaj wyłącznie liter i cyfr, maksymalnie 25 znaków.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Numer konta z aplikacji bankowej, bez spacji. To nie jest numer karty.',
            'hint_type_static' => 'Zawiera tylko Twoje konto. Płatnik wpisuje kwotę, więc możesz wydrukować kod raz i używać go wielokrotnie.',
            'hint_type_dynamic' => 'Zawiera kwotę, więc płatnik tylko zatwierdza przelew. Twórz nowy kod dla każdej płatności.',
            'hint_transaction_id' => 'Numer zamówienia lub faktury do dopasowania płatności. Jest dodawany na początku tytułu przelewu.',
            'hint_note' => 'Wyświetlany w przelewie. Znaki diakrytyczne są usuwane automatycznie.',
            'placeholder_account' => 'np. 0123456789',
            'placeholder_amount' => 'np. 250000',
            'placeholder_transaction_id' => 'np. DH1024',
            'placeholder_note' => 'np. Płatność za zamówienie',
            'any_amount' => 'Kwotę wpisuje płatnik',
            'invalid_account' => 'Wpisz prawidłowy numer konta: do 19 liter lub cyfr.',
            'invalid_bank' => 'Wybierz bank z listy.',
            'invalid_amount' => 'Wpisz kwotę dla dynamicznego kodu QR lub wybierz Statyczny, aby kwotę wpisywał płatnik.',
            'note_too_long' => 'Identyfikator transakcji i tytuł przelewu mogą razem mieć maksymalnie :max znaków.',
            'invalid_transaction_id' => 'Identyfikator transakcji może zawierać tylko litery i cyfry, maksymalnie :max znaków.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Liczba słownie',
        'title' => 'Konwerter liczb na słowa online',
        'description' => 'Zapisz liczby słownie po angielsku, hiszpańsku, wietnamsku lub japońsku, także z częścią dziesiętną.',
        'faq' => [
            [
                'question' => 'Jak duża liczba może zostać zapisana?',
                'answer' => 'Do 30 cyfr, z dowolną liczbą miejsc po przecinku.',
            ],
            [
                'question' => 'Jak odczytywane są części dziesiętne?',
                'answer' => 'Cyfra po cyfrze za przecinkiem, na przykład „trzy przecinek jeden cztery” dla 3,14.',
            ],
        ],
        'labels' => [
            'invalid' => 'To nie jest liczba: :value',
            'too_large' => 'Liczby mogą mieć najwyżej :digits cyfr',
        ],
    ],

    'toml-validator' => [
        'name' => 'Walidator TOML',
        'title' => 'Walidator TOML online - sprawdź składnię TOML',
        'description' => 'Sprawdź pliki TOML, takie jak Cargo.toml czy pyproject.toml, pod kątem błędów składni, z dokładnym wierszem i kolumną.',
        'faq' => [
            [
                'question' => 'Którą wersję TOML obsługujemy?',
                'answer' => 'TOML 1.0, obecną wersję używaną przez Cargo, Poetry, uv i większość innych narzędzi.',
            ],
            [
                'question' => 'Czy mój plik jest wysyłany na serwer?',
                'answer' => 'Nie. Plik jest analizowany w Twojej przeglądarce.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy TOML',
            'location' => 'wiersz :line, kolumna :column',
            'valid' => 'Poprawny TOML.',
            'summary' => ':tables tabel i :keys kluczy.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Walidator JavaScript',
        'title' => 'Walidator JavaScript online - sprawdź składnię JS',
        'description' => 'Znajdź błędy składni JavaScript z dokładnym wierszem i kolumną. Twój kod jest tylko analizowany, nigdy nie jest uruchamiany.',
        'faq' => [
            [
                'question' => 'Czy mój kod jest uruchamiany?',
                'answer' => 'Nie. Jest tylko analizowany parserem acorn, więc nic w nim nie zostaje wykonane.',
            ],
            [
                'question' => 'Czy sprawdza błędy logiczne lub styl?',
                'answer' => 'Nie. Sprawdza wyłącznie składnię: nawiasy, przecinki, słowa kluczowe i tak dalej. Narzędzia typu ESLint wykrywają błędy i problemy ze stylem.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy JavaScript',
            'location' => 'wiersz :line, kolumna :column',
            'valid' => 'Nie znaleziono błędów składni.',
            'summary' => 'Przeanalizowano jako :type z :statements instrukcjami najwyższego poziomu.',
            'module' => 'moduł',
            'script' => 'skrypt',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Formatowanie Lua',
        'title' => 'Formatowanie kodu Lua online – bezpłatny formatter',
        'description' => 'Formatuj kod Lua z jednolitym wcięciem i odstępami. Korzysta z StyLua, popularnego formatera kodu Lua.',
        'faq' => [
            [
                'question' => 'Jakie wersje Lua są obsługiwane?',
                'answer' => 'Lua 5.1–5.4 oraz Luau (Roblox).',
            ],
            [
                'question' => 'Czy mój kod jest wysyłany na serwer?',
                'answer' => 'Nie. StyLua działa w przeglądarce jako WebAssembly, więc kod pozostaje na Twoim urządzeniu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie udało się sformatować kodu Lua',
            'location' => 'wiersz :line, kolumna :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Konwerter JSON do JSONL',
        'title' => 'Konwerter JSON do JSONL (JSON Lines) online',
        'description' => 'Zamień tablicę JSON na JSON Lines, z jednym obiektem w wierszu, albo zamień JSONL z powrotem na tablicę JSON.',
        'faq' => [
            [
                'question' => 'Czym jest JSONL?',
                'answer' => 'JSON Lines to format tekstowy, w którym każda linia zawiera jedną wartość JSON. Jest używany w logach, eksportach danych i zbiorach danych do uczenia maszynowego, ponieważ można go czytać wiersz po wierszu.',
            ],
            [
                'question' => 'Co, jeśli mój JSON nie jest tablicą?',
                'answer' => 'Pojedynczy obiekt staje się pojedynczym wierszem.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy JSON',
            'location' => 'wiersz :line, kolumna :column',
            'invalid_line' => 'Nieprawidłowy JSON w wierszu :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Konwerter TOML do JSON',
        'title' => 'Konwerter TOML do JSON online',
        'description' => 'Konwertuj pliki konfiguracyjne TOML do JSON. Obsługiwane są tabele, tablice tabel i daty.',
        'faq' => [
            [
                'question' => 'Jak konwertowane są daty z TOML?',
                'answer' => 'Daty i godziny zamieniane są na ciągi znaków w formacie ISO 8601, ponieważ JSON nie ma typu daty.',
            ],
            [
                'question' => 'Czy mój plik jest wysyłany na serwer?',
                'answer' => 'Nie. Konwersja odbywa się w przeglądarce.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy TOML',
            'location' => 'wiersz :line, kolumna :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Konwerter JSON do TOML',
        'title' => 'Konwerter JSON do TOML online',
        'description' => 'Konwertuj JSON do TOML dla plików konfiguracyjnych. Zagnieżdżone obiekty stają się tabelami.',
        'faq' => [
            [
                'question' => 'Co się dzieje z wartościami null?',
                'answer' => 'TOML nie ma wartości null, więc klucze z wartościami null są pomijane.',
            ],
            [
                'question' => 'Dlaczego JSON musi być obiektem?',
                'answer' => 'Dokument TOML jest zawsze tabelą kluczy, więc najwyższy poziom JSON musi być obiektem, a nie tablicą ani pojedynczą wartością.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy JSON',
            'location' => 'wiersz :line, kolumna :column',
            'needs_object' => 'Najwyższy poziom musi być obiektem JSON, na przykład {"name": "app"}.',
            'cannot_convert' => 'Nie można przekonwertować do TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Konwerter HTML do JSX',
        'title' => 'Konwerter HTML do JSX dla React',
        'description' => 'Konwertuj HTML do JSX dla React: className, htmlFor, obiekty style, atrybuty w camelCase i znaczniki samozamykające się.',
        'faq' => [
            [
                'question' => 'Co to zmienia?',
                'answer' => 'class zmienia się na className, for na htmlFor, style w linii na obiekty, atrybuty takie jak tabindex na camelCase, znaczniki void są samozamykające, a komentarze zamieniają się w komentarze JSX.',
            ],
            [
                'question' => 'Czy HTML jest uruchamiany?',
                'answer' => 'Nie. Jest analizowany w neutralnym szablonie, więc skrypty i procedury obsługi zdarzeń nigdy się nie uruchamiają.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Generator tabel Markdown',
        'title' => 'Generator tabel Markdown z Excela lub CSV',
        'description' => 'Wklej komórki z Excela, Arkuszy Google lub CSV, a otrzymasz równo wyrównaną tabelę Markdown.',
        'faq' => [
            [
                'question' => 'Gdzie działa ta tabela?',
                'answer' => 'Na GitHub, GitLab, Notion, Obsidian i wszędzie, gdzie obsługiwane są tabele Markdown w wariancie GitHub-flavored.',
            ],
            [
                'question' => 'A co ze znakiem | w moich komórkach?',
                'answer' => 'Jest zapisany jako \\| , dzięki czemu nie psuje tabeli.',
            ],
        ],
        'labels' => [
            'empty' => 'Nie znaleziono wierszy',
            'column' => 'Kolumna :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Generator tabel LaTeX',
        'title' => 'Generator tabel LaTeX z Excela lub CSV',
        'description' => 'Wklej komórki z arkusza kalkulacyjnego lub CSV, a otrzymasz środowisko tabular w LaTeX-u ze znakami specjalnymi zapisanymi poprawnie.',
        'faq' => [
            [
                'question' => 'Czy znaki specjalne są obsługiwane?',
                'answer' => 'Tak. Znaki takie jak &, %, $, # i _ są poprzedzane ukośnikiem, dzięki czemu tabela się kompiluje.',
            ],
            [
                'question' => 'Czy mogę usunąć obramowanie?',
                'answer' => 'Tak. Wyłącz opcję Obramowanie, aby uzyskać czystą tabelę z jedną linią pod nagłówkiem.',
            ],
        ],
        'labels' => [
            'empty' => 'Nie znaleziono wierszy',
            'caption' => 'Podpis tabeli',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Konwerter cali na piksele',
        'title' => 'Konwerter cali na piksele (i pikseli na cale)',
        'description' => 'Przeliczaj cale na piksele i z powrotem przy dowolnym DPI, dla ekranów, druku i rozmiarów obrazów.',
        'faq' => [
            [
                'question' => 'Jakiego DPI użyć?',
                'answer' => '96 dla CSS i większości ekranów, 72 dla starszych Maców i niektórych narzędzi graficznych, a 300 do druku.',
            ],
            [
                'question' => 'Czy mogę przeliczyć wiele wartości?',
                'answer' => 'Tak. Wpisz jedną wartość w każdym wierszu.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI musi być większe od 0',
            'invalid' => 'To nie jest liczba: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Konwerter liczb rzymskich',
        'title' => 'Konwerter liczb rzymskich i konwerter dat do tatuaży',
        'description' => 'Zamieniaj liczby na cyfry rzymskie i z powrotem oraz zamieniaj daty na cyfry rzymskie do tatuaży i grawerunków.',
        'faq' => [
            [
                'question' => 'Jak zapisać datę cyframi rzymskimi?',
                'answer' => 'Wpisz ją z kropkami, ukośnikami lub myślnikami, np. 12.25.2020. Każda część zostanie przeliczona, a separatory zostaną zachowane: XII.XXV.MMXX.',
            ],
            [
                'question' => 'Jaka jest największa liczba?',
                'answer' => '3999 (MMMCMXCIX), największa liczba w standardowych cyfrach rzymskich.',
            ],
        ],
        'labels' => [
            'range' => 'Wartość :value jest poza zakresem. Liczby rzymskie obejmują zakres od 1 do 3999.',
            'invalid' => 'Nie jest liczbą ani liczbą rzymską: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Kalkulator prędkości odtwarzania',
        'title' => 'Kalkulator prędkości odtwarzania dla filmów i podcastów',
        'description' => 'Sprawdź, jak długo trwa film, kurs lub podcast przy 1,25×, 1,5×, 2× lub innej prędkości.',
        'faq' => [
            [
                'question' => 'Jakie formaty czasu mogę wpisać?',
                'answer' => '1:23:45, 23:45, liczba sekund lub 1h 20m 30s.',
            ],
            [
                'question' => 'Czy mogę zsumować playlistę?',
                'answer' => 'Wpisz jeden czas trwania w każdym wierszu, aby zobaczyć każdy z nich przy nowej prędkości.',
            ],
        ],
        'labels' => [
            'invalid' => 'To nie jest czas trwania: :value',
            'saves' => 'oszczędza :time',
            'adds' => 'dodaje :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Wieloliniowy ciąg JSON',
        'title' => 'Konwerter wieloliniowego ciągu JSON – zapis tekstu jako ciąg JSON',
        'description' => 'Zamień tekst wieloliniowy na ciąg JSON z \\n i zapisanymi cudzysłowami albo zamień ciąg JSON z powrotem na tekst.',
        'faq' => [
            [
                'question' => 'Dlaczego ciągi JSON nie mogą obejmować wielu wierszy?',
                'answer' => 'JSON nie dopuszcza surowych znaków nowej linii w ciągach. Muszą być zapisane jako \\n, a cudzysłowy jako \\".',
            ],
            [
                'question' => 'Czy mogę przekonwertować z powrotem?',
                'answer' => 'Tak. Wybierz Dekoduj lub naciśnij Zamień, aby zamienić ciąg JSON z powrotem na zwykły tekst.',
            ],
        ],
        'labels' => [
            'invalid' => 'To nie jest prawidłowy ciąg JSON',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Wielowierszowy na jednowierszowy',
        'title' => 'Konwerter wielowierszowy na jednowierszowy – łącz wiersze online',
        'description' => 'Połącz wiele wierszy w jeden wiersz, oddzielając je spacją, przecinkiem lub dowolnym separatorem.',
        'faq' => [
            [
                'question' => 'Czy mogę utworzyć listę oddzieloną przecinkami?',
                'answer' => 'Tak. Jako separator wybierz Przecinek lub Przecinek + spacja.',
            ],
            [
                'question' => 'Co robi opcja Usuń spacje z wierszy?',
                'answer' => 'Usuwa spacje na początku i na końcu każdego wiersza oraz usuwa puste wiersze.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Generator małego tekstu',
        'title' => 'Generator małego tekstu – ᴍᴀʟᴇɴᴋɪ ᴛᴇᴋsᴛ, indeks górny i dolny',
        'description' => 'Twórz mały tekst z literami kapitalikami, indeksem górnym i dolnym, które możesz wkleić wszędzie.',
        'faq' => [
            [
                'question' => 'Dlaczego niektóre litery pozostają zwykłe?',
                'answer' => 'Unicode nie ma małej wersji każdej litery, szczególnie w indeksie dolnym. Takie litery pozostają bez zmian.',
            ],
            [
                'question' => 'Gdzie mogę go użyć?',
                'answer' => 'W opisach profili w mediach społecznościowych, nazwach użytkownika, czatach i dokumentach. To zwykły tekst Unicode, a nie czcionka.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Kapitaliki',
            'superscript' => 'Indeks górny',
            'subscript' => 'Indeks dolny',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Generator tekstu pionowego',
        'title' => 'Generator tekstu pionowego – pisz tekst od góry do dołu',
        'description' => 'Pisz tekst pionowo, od góry do dołu. Każdy wiersz staje się kolumną, od lewej do prawej lub od prawej do lewej.',
        'faq' => [
            [
                'question' => 'Jak zrobić kilka kolumn?',
                'answer' => 'Wpisz każdą kolumnę w osobnym wierszu.',
            ],
            [
                'question' => 'Czy działa z japońskim i chińskim?',
                'answer' => 'Tak. Wybierz Od prawej do lewej, aby uzyskać tradycyjny układ pionowy.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Generator zniekształconego tekstu',
        'title' => 'Generator zniekształconego tekstu - przerażający tekst Zalgo',
        'description' => 'Zamień tekst w przerażający zniekształcony tekst (Zalgo) z nałożonymi znakami Unicode. Skopiuj i wklej go gdziekolwiek.',
        'faq' => [
            [
                'question' => 'Jak działa zniekształcony tekst?',
                'answer' => 'Znaki łączące Unicode są dodawane nad, przez i pod każdą literą. Układają się w stos i wychodzą poza linie w pobliżu.',
            ],
            [
                'question' => 'Czy będzie widoczny wszędzie?',
                'answer' => 'Większość aplikacji go wyświetli, ale niektóre strony ograniczają lub usuwają znaki łączące. Dla najlepszych efektów wybierz Niska intensywność.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Wskaźnik czytelności',
        'title' => 'Wskaźnik czytelności Flescha-Kincaida i kalkulator poziomu klasy',
        'description' => 'Sprawdź wynik łatwości czytania Flescha oraz poziom klasy Flescha-Kincaida dla tekstu angielskiego.',
        'faq' => [
            [
                'question' => 'Jaki wynik jest dobry?',
                'answer' => 'Dla przeciętnego czytelnika celuj w łatwość czytania na poziomie 60 lub więcej albo w poziom klasy 8 lub niższy.',
            ],
            [
                'question' => 'Czy działa w innych językach?',
                'answer' => 'Wzory zostały stworzone dla języka angielskiego. Wyniki dla innych języków nie są wiarygodne.',
            ],
        ],
        'labels' => [
            'no_words' => 'Wpisz tekst po angielsku',
            'reading_ease' => 'Łatwość czytania Flescha',
            'grade_level' => 'Poziom klasy Flescha-Kincaida',
            'sentences' => 'Zdania',
            'words' => 'Słowa',
            'syllables' => 'Sylaby',
            'words_per_sentence' => 'Słowa na zdanie',
            'syllables_per_word' => 'Sylaby na słowo',
            'very_easy' => 'Bardzo łatwy',
            'easy' => 'Łatwy',
            'fairly_easy' => 'Raczej łatwy',
            'standard' => 'Prosty angielski',
            'fairly_difficult' => 'Raczej trudny',
            'difficult' => 'Trudny',
            'very_difficult' => 'Bardzo trudny',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Generator losowych kolorów',
        'title' => 'Generator losowych kolorów - HEX, RGB i HSL',
        'description' => 'Generuj losowe kolory w formacie HEX, RGB lub HSL, z dowolnego koloru albo tylko w tonacjach pastelowych, intensywnych lub ciemnych.',
        'faq' => [
            [
                'question' => 'Jak wybierane są kolory?',
                'answer' => 'Odcień, nasycenie i jasność są losowane w zakresie wybranej tonacji.',
            ],
            [
                'question' => 'Czy mogę skopiować jeden kolor?',
                'answer' => 'Tak. Kliknij próbkę, aby skopiować jej wartość.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Generator haseł do zapamiętania',
        'title' => 'Generator haseł do zapamiętania - losowe frazy hasłowe',
        'description' => 'Twórz silne hasła złożone z losowych słów, które łatwo zapamiętać i wpisać.',
        'faq' => [
            [
                'question' => 'Czy te hasła są bezpieczne?',
                'answer' => 'Tak, jeśli są wystarczająco długie. Każde słowo dodaje około 8,8 bita losowości; 5 słów z liczbą daje około 51 bitów. Do ważnych kont używaj 6 lub więcej słów.',
            ],
            [
                'question' => 'Czy hasła są gdzieś wysyłane?',
                'answer' => 'Nie. Są tworzone w Twojej przeglądarce za pomocą jej bezpiecznego generatora liczb losowych.',
            ],
        ],
        'labels' => [
            'strength' => 'Każde hasło ma około :bits bitów losowości.',
        ],
    ],

    'username-generator' => [
        'name' => 'Generator nazw użytkownika',
        'title' => 'Generator losowych nazw użytkownika do gier i Twitcha',
        'description' => 'Generuj unikalne nazwy użytkownika do gier, Twitcha, mediów społecznościowych lub kont testowych.',
        'faq' => [
            [
                'question' => 'Jak powstają nazwy?',
                'answer' => 'Losowy przymiotnik i rzeczownik są łączone, a opcjonalna liczba sprawia, że nazwa jest bardziej unikalna.',
            ],
            [
                'question' => 'Czy te nazwy są dostępne?',
                'answer' => 'Są losowe, więc sprawdź dostępność na stronie, której chcesz użyć.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Generator Tak lub Nie',
        'title' => 'Generator Tak lub Nie - losowy wybór decyzji',
        'description' => 'Nie możesz się zdecydować? Otrzymaj losową odpowiedź tak lub nie, z opcją „może”.',
        'faq' => [
            [
                'question' => 'Czy odpowiedź naprawdę jest losowa?',
                'answer' => 'Tak. Każda odpowiedź ma takie samo prawdopodobieństwo i jest wybierana za pomocą bezpiecznego generatora liczb losowych Twojej przeglądarki.',
            ],
            [
                'question' => 'Czy może odpowiedzieć „może”?',
                'answer' => 'Tak. Włącz opcję „Może”.',
            ],
        ],
        'labels' => [
            'yes' => 'Tak',
            'no' => 'Nie',
            'maybe' => 'Może',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Generator Prawda czy Wyzwanie',
        'title' => 'Generator Prawda czy Wyzwanie - losowe pytania i wyzwania',
        'description' => 'Otrzymaj losowe pytania prawda i wyzwania na imprezy i wieczory gier. Odpowiednie dla całej rodziny.',
        'faq' => [
            [
                'question' => 'Czy pytania są odpowiednie dla całej rodziny?',
                'answer' => 'Tak. Wszystkie pytania i wyzwania nadają się dla przyjaciół i rodziny.',
            ],
            [
                'question' => 'W jakim języku są podpowiedzi?',
                'answer' => 'Pytania i wyzwania są po angielsku.',
            ],
        ],
        'labels' => [
            'truth' => 'Prawda',
            'dare' => 'Wyzwanie',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Losowy łamacz języka',
        'title' => 'Generator losowych łamaczy języka',
        'description' => 'Otrzymaj losowy klasyczny angielski łamacz języka, aby ćwiczyć wymowę lub rzucić wyzwanie znajomym.',
        'faq' => [
            [
                'question' => 'Jak mam ich używać?',
                'answer' => 'Powtórz każdy trzy razy, za każdym razem szybciej. Świetnie nadają się do ćwiczenia mowy i rozgrzewki przed wystąpieniami.',
            ],
            [
                'question' => 'W jakim języku są napisane?',
                'answer' => 'To są klasyczne angielskie łamańce językowe.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Losowy generator przysłów',
        'title' => 'Losowy generator przysłów – angielskie przysłowia',
        'description' => 'Wylosuj tradycyjne angielskie przysłowie, które zainspiruje Cię, podpowie lekcję lub posłuży za temat do pisania.',
        'faq' => [
            [
                'question' => 'Skąd pochodzą przysłowia?',
                'answer' => 'To znane, tradycyjne angielskie powiedzenia.',
            ],
            [
                'question' => 'Czy mogę wylosować kolejne?',
                'answer' => 'Tak. Kliknij Generuj, aby otrzymać nowe przysłowie.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Losowy generator ciekawostek',
        'title' => 'Losowe pytania z ciekawostek z odpowiedziami',
        'description' => 'Wylosuj pytania z ogólnej wiedzy z odpowiedziami na quizy i wieczory gier.',
        'faq' => [
            [
                'question' => 'Jakich tematów dotyczą pytania?',
                'answer' => 'Nauka o przyrodzie, geografia, przyroda, ciało człowieka, liczby i nie tylko.',
            ],
            [
                'question' => 'W jakim języku są pytania?',
                'answer' => 'Pytania są w języku angielskim.',
            ],
        ],
        'labels' => [
            'question' => 'Pytanie',
            'answer' => 'Odpowiedź',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Losowy generator słów',
        'title' => 'Losowy generator słów – rzeczowniki, słowa po francusku i hiszpańsku',
        'description' => 'Wylosuj angielskie rzeczowniki, przymiotniki lub czasowniki albo słowa francuskie i hiszpańskie wraz z ich znaczeniem.',
        'faq' => [
            [
                'question' => 'Do czego mogę użyć losowych słów?',
                'answer' => 'Do zadań rysunkowych, pomysłów na pisanie, gier słownych, imion i ćwiczenia języków.',
            ],
            [
                'question' => 'Czy słowa francuskie i hiszpańskie mają tłumaczenia?',
                'answer' => 'Tak. Przy każdym słowie w nawiasie podano jego angielskie znaczenie.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Losowy generator japońskich imion',
        'title' => 'Losowe japońskie imiona z kanji',
        'description' => 'Wylosuj japońskie imiona zapisane w kanji wraz z ich transkrypcją romaji, korzystając z popularnych nazwisk i imion.',
        'faq' => [
            [
                'question' => 'Czy to prawdziwe japońskie imiona?',
                'answer' => 'Tak. Łączą popularne japońskie nazwiska i najczęstsze imiona.',
            ],
            [
                'question' => 'Dlaczego nazwisko jest na pierwszym miejscu?',
                'answer' => 'W języku japońskim nazwisko stoi na pierwszym miejscu. Romaji w nawiasie zachowuje kolejność imię–nazwisko, typową dla języka angielskiego.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Generator imion fantasy',
        'title' => 'Generator imion fantasy – krasnoludy, czarodzieje, wampiry i imiona D&D',
        'description' => 'Twórz imiona dla postaci fantasy: elfów, krasnoludów, czarodziejów, wampirów, smoczych ludzi, tiefingów, bogów i nie tylko.',
        'faq' => [
            [
                'question' => 'Czy imiona są unikalne?',
                'answer' => 'Powstają z sylab i tytułów, dzięki czemu otrzymujesz wiele nowych kombinacji.',
            ],
            [
                'question' => 'Czy mogę użyć ich w grze lub książce?',
                'answer' => 'Tak. Imiona są generowane, więc możesz używać ich dowolnie.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Generator nazw miejsc',
        'title' => 'Generator nazw fantasy: miast, królestw i szkół',
        'description' => 'Generuj nazwy miast, królestw, punktów orientacyjnych, szkół magii i szkół, a także pomysły na miejsca akcji opowieści.',
        'faq' => [
            [
                'question' => 'Czym jest miejsce akcji opowieści?',
                'answer' => 'Jednozdaniowy pomysł na to, gdzie dzieje się historia, na przykład latające miasto, w którym od stu lat nie padał deszcz.',
            ],
            [
                'question' => 'Czy mogę użyć tych nazw w mojej grze lub książce?',
                'answer' => 'Tak. Nazwy są generowane, więc możesz ich używać, jak chcesz.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Generator tytułów książek',
        'title' => 'Generator tytułów książek - fantasy, kryminał, romans i science fiction',
        'description' => 'Uzyskaj pomysły na tytuły książek do opowieści fantasy, kryminalnych, romansów, science fiction i thrillerów.',
        'faq' => [
            [
                'question' => 'Czy to tytuły prawdziwych książek?',
                'answer' => 'Nie. Są tworzone na podstawie szablonów, choć krótki tytuł może przypadkiem pokrywać się z istniejącą książką.',
            ],
            [
                'question' => 'Czy mogę wybrać gatunek?',
                'answer' => 'Tak, albo wybierz Dowolny, aby otrzymać mieszankę.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Generator kostiumów na Halloween',
        'title' => 'Losowy generator pomysłów na kostium na Halloween',
        'description' => 'Uzyskaj losowe pomysły na kostiumy na Halloween dla jednej osoby lub całej grupy.',
        'faq' => [
            [
                'question' => 'Jakie rodzaje pomysłów są generowane?',
                'answer' => 'Zwrot akcji połączony z klasyczną postacią, na przykład wampir z disco albo senna mumia.',
            ],
            [
                'question' => 'Czy są kostiumy grupowe?',
                'answer' => 'Tak. Włącz opcję Kostium grupowy, aby uzyskać pomysły dla przyjaciół i rodzin.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Generator losowych sportów',
        'title' => 'Generator losowego sportu',
        'description' => 'Wylosuj sporty do gier, lekcji WF, pomysłów na rysunek lub do spróbowania czegoś nowego.',
        'faq' => [
            [
                'question' => 'Ile jest sportów?',
                'answer' => 'Ponad 60, od łucznictwa po jogę.',
            ],
            [
                'question' => 'Czy może losować bez powtórzeń?',
                'answer' => 'Tak. Każda lista nigdy nie powtarza sportu.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Konwerter długości',
        'title' => 'Konwerter długości: metry, stopy, cale, mile i inne',
        'description' => 'Przeliczaj między jednostkami metrycznymi i imperialnymi: milimetrami, centymetrami, metrami, kilometrami, calami, stopami, jardami, milami i milami morskimi.',
        'faq' => [
            [
                'question' => 'Ile centymetrów ma cal?',
                'answer' => 'Dokładnie 2,54. Cal jest zdefiniowany jako 25,4 mm od 1959 roku.',
            ],
            [
                'question' => 'Czy mogę mieszać jednostki na jednej liście?',
                'answer' => 'Tak. Dodaj jednostkę po liczbie, na przykład 6 ft lub 12 in, a ten wiersz zostanie przeliczony z tej jednostki.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę, z której i na którą chcesz przeliczać',
        ],
    ],

    'weight-converter' => [
        'name' => 'Konwerter wagi',
        'title' => 'Konwerter wagi: kilogramy, funty, uncje, kamienie i inne',
        'description' => 'Przeliczaj masę i ciężar między gramami, kilogramami, tonami, uncjami, funtami, kamieniami, tonami amerykańskimi i brytyjskimi oraz karatami.',
        'faq' => [
            [
                'question' => 'Ile funtów ma kilogram?',
                'answer' => 'Około 2,2046. Jeden funt to dokładnie 0,45359237 kg.',
            ],
            [
                'question' => 'Jaka jest różnica między amerykańską a brytyjską toną?',
                'answer' => 'Amerykańska tona (short ton) to 2000 funtów, czyli około 907 kg. Brytyjska tona (long ton) to 2240 funtów, czyli około 1016 kg. Tona metryczna to 1000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę, z której i na którą chcesz przeliczać',
        ],
    ],

    'volume-converter' => [
        'name' => 'Konwerter objętości',
        'title' => 'Konwerter objętości: litry, galony, szklanki, uncje płynu i więcej',
        'description' => 'Przeliczaj objętości cieczy i składników kuchennych między mililitrami, litrami, metrami sześciennymi, łyżeczkami, łyżkami stołowymi, szklankami, pintami, kwartami oraz amerykańskimi lub brytyjskimi galonami.',
        'faq' => [
            [
                'question' => 'Czy galony amerykańskie i brytyjskie są takie same?',
                'answer' => 'Nie. Amerykański galon to około 3,785 l, a brytyjski (imperialny) galon to około 4,546 l. Różnią się też pinty i uncje płynu, więc wybierz właściwą jednostkę.',
            ],
            [
                'question' => 'Jaka szklanka jest używana?',
                'answer' => 'Amerykańska szklanka (customary cup) to 1/16 amerykańskiego galona, czyli około 236,6 ml.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę, z której i na którą chcesz przeliczać',
        ],
    ],

    'area-converter' => [
        'name' => 'Konwerter powierzchni',
        'title' => 'Konwerter powierzchni: metry kwadratowe, stopy kwadratowe, akry, hektary i więcej',
        'description' => 'Przeliczaj powierzchnię między milimetrami kwadratowymi, centymetrami kwadratowymi, metrami kwadratowymi i kilometrami kwadratowymi, hektarami, calami kwadratowymi, stopami, jardami i milami kwadratowymi oraz akrami.',
        'faq' => [
            [
                'question' => 'Ile stóp kwadratowych mieści się w metrze kwadratowym?',
                'answer' => 'Około 10,764.',
            ],
            [
                'question' => 'Jak duży jest akr?',
                'answer' => '43 560 stóp kwadratowych, czyli około 4047 m² lub 0,405 hektara.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę, z której i na którą chcesz przeliczać',
        ],
    ],

    'time-converter' => [
        'name' => 'Konwerter czasu',
        'title' => 'Konwerter jednostek czasu: sekundy, minuty, godziny, dni, lata i więcej',
        'description' => 'Przeliczaj czas trwania między nanosekundami, milisekundami, sekundami, minutami, godzinami, dniami, tygodniami, miesiącami, latami, dekadami i wiekami.',
        'faq' => [
            [
                'question' => 'Jak długi jest tutaj miesiąc lub rok?',
                'answer' => 'Średni rok gregoriański to 365,2425 dnia, a miesiąc to jedna dwunasta tego, czyli około 30,44 dnia. Do dokładnych przedziałów kalendarzowych używaj dni.',
            ],
            [
                'question' => 'Czy mogę zamienić znacznik czasu na datę?',
                'answer' => 'Do tego służy Konwerter znaczników czasu Unix. To narzędzie przelicza długości przedziałów czasu.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę, z której i na którą chcesz przeliczać',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Konwerter temperatury',
        'title' => 'Konwerter temperatury: Celsjusz, Fahrenheit, Kelvin i Rankine',
        'description' => 'Przeliczaj temperatury między stopniami Celsjusza, Fahrenheita, Kelvina i Rankine\'a.',
        'faq' => [
            [
                'question' => 'Jaki jest wzór na przeliczenie z Celsjusza na Fahrenheita?',
                'answer' => '°F = °C × 9/5 + 32. Na przykład 20 °C to 68 °F.',
            ],
            [
                'question' => 'Czy mogę przeliczać temperatury ujemne?',
                'answer' => 'Tak. Wpisz znak minus, np. -40. W -40 skale Celsjusza i Fahrenheita się pokrywają.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę źródłową i docelową',
        ],
    ],

    'speed-converter' => [
        'name' => 'Przelicznik prędkości',
        'title' => 'Przelicznik prędkości: km/h, mph, m/s, węzły i Mach',
        'description' => 'Przeliczaj prędkość między metrami na sekundę, kilometrami na godzinę, milami na godzinę, węzłami, stopami na sekundę i Machem.',
        'faq' => [
            [
                'question' => 'Jak przeliczyć km/h na mph?',
                'answer' => 'Podziel przez 1,609344. Na przykład 100 km/h to około 62,14 mph.',
            ],
            [
                'question' => 'Jaka prędkość odpowiada tu Machowi 1?',
                'answer' => '343 m/s, czyli prędkość dźwięku w suchym powietrzu o temperaturze 20 °C. Rzeczywista wartość zmienia się wraz z temperaturą i wysokością.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę źródłową i docelową',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Przelicznik pamięci danych',
        'title' => 'Przelicznik pamięci danych: bajty, KB, MB, GB, TB i GiB',
        'description' => 'Przeliczaj rozmiary plików i dysków między bitami, bajtami, kilobajtami, megabajtami, gigabajtami i terabajtami oraz ich wersjami binarnymi KiB, MiB, GiB i TiB.',
        'faq' => [
            [
                'question' => 'Dlaczego mój dysk 1 TB pokazuje około 931 GB?',
                'answer' => 'Producenci dysków używają jednostek dziesiętnych (1 TB = 10¹² bajtów), a wiele systemów pokazuje jednostki binarne (1 TiB = 2⁴⁰ bajtów). 1 TB to około 0,909 TiB, co system wyświetla jako „931 GB”.',
            ],
            [
                'question' => 'Jaka jest różnica między b a B?',
                'answer' => 'Małe b oznacza bit, a duże B oznacza bajt, czyli 8 bitów. Prędkości sieci podaje się zwykle w bitach.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nie jest liczbą: :value',
            'invalid_unit' => 'Nieznana jednostka: :value',
            'unknown_unit' => 'Wybierz jednostkę źródłową i docelową',
        ],
    ],

    'currency-converter' => [
        'name' => 'Przelicznik walut',
        'title' => 'Przelicznik walut: USD, EUR, GBP, JPY, VND i 60 walut',
        'description' => 'Przeliczaj pieniądze między 60 walutami świata, w tym dolarem amerykańskim, euro, funtem, jenem i wietnamskim dongiem, po kursach aktualizowanych codziennie.',
        'faq' => [
            [
                'question' => 'Jak często aktualizowane są kursy walut?',
                'answer' => 'Raz dziennie. To średnie kursy rynkowe, pomiędzy ceną kupna i sprzedaży, więc bank lub karta mogą zastosować nieco inny kurs.',
            ],
            [
                'question' => 'Czy mogę udostępnić przeliczenie?',
                'answer' => 'Tak. Adres strony zawiera kwotę i waluty, więc możesz dodać go do zakładek lub wysłać link.',
            ],
        ],
        'labels' => [
            'amount' => 'Kwota',
            'rate_updated' => 'Kurs średni rynkowy · aktualizacja :date',
            'common_amounts' => 'Popularne kwoty',
            'other_currencies' => 'W innych walutach',
            'invalid' => 'To nie jest kwota: :value',
            'rates_unavailable' => 'Nie udało się wczytać kursów walut. Sprawdź połączenie i spróbuj ponownie.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Kalkulator opłat Etsy',
        'title' => 'Kalkulator opłat Etsy - opłaty Etsy, zysk i cena progu rentowności',
        'description' => 'Oblicz opłaty Etsy za wystawienie, transakcję, przetwarzanie płatności oraz Offsite Ads i sprawdź swój zysk i marżę z każdej sprzedaży.',
        'faq' => [
            [
                'question' => 'Jakie opłaty pobiera Etsy za sprzedaż?',
                'answer' => 'Opłata za wystawienie 0,20 USD, opłata transakcyjna 6,5% od ceny produktu wraz z wysyłką oraz opłata za przetwarzanie płatności, która w USA wynosi 3% + 0,25 USD. Offsite Ads dodają 12% lub 15%, gdy sprzedaż przyniesie reklama.',
            ],
            [
                'question' => 'Jakie koszty powinienem wpisać?',
                'answer' => 'Wszystko, co kosztuje cię produkt: materiały, opakowanie i opłaconą przez ciebie wysyłkę. Jeśli wysyłka lub koszty cię nie dotyczą, zostaw 0.',
            ],
            [
                'question' => 'Czym jest cena progu rentowności?',
                'answer' => 'Najniższa cena produktu, przy której sprzedaż pokrywa wszystkie opłaty Etsy i twoje koszty, czyli zysk wynosi zero.',
            ],
            [
                'question' => 'Czy opłaty są zawsze dokładne?',
                'answer' => 'Opierają się na standardowych stawkach opublikowanych przez Etsy. W niektórych krajach dochodzi opłata regulacyjna lub opłata za przewalutowanie, a podatek od sprzedaży nie jest uwzględniony, więc końcową kwotę sprawdź na swoim koncie płatniczym Etsy.',
            ],
        ],
        'fields' => [
            'price' => 'Cena produktu',
            'shipping' => 'Pobrana opłata za wysyłkę',
            'costs' => 'Twoje koszty',
        ],
        'labels' => [
            'order_total' => 'Suma zamówienia',
            'total_fees' => 'Suma opłat',
            'of_order' => ':percent zamówienia',
            'costs' => 'Twoje koszty',
            'profit' => 'Zysk',
            'margin' => 'Marża',
            'break_even' => 'Cena progu rentowności',
            'break_even_hint' => 'Najniższa cena bez straty',
            'listing_fee' => 'Opłata za wystawienie',
            'transaction_fee' => 'Opłata transakcyjna',
            'processing_fee' => 'Przetwarzanie płatności',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Kalkulator opłat Shopify',
        'title' => 'Kalkulator opłat Shopify - opłaty transakcyjne i zysk na zamówieniu',
        'description' => 'Oblicz opłaty za płatności kartą w Shopify Payments oraz opłaty transakcyjne zewnętrznych dostawców w planach Basic, Grow i Advanced i sprawdź swój zysk na zamówieniu.',
        'faq' => [
            [
                'question' => 'Ile Shopify pobiera za sprzedaż?',
                'answer' => 'W USA przy Shopify Payments płatności kartą online kosztują 2,9% + 0,30 USD w planie Basic, 2,7% + 0,30 USD w Grow i 2,5% + 0,30 USD w Advanced.',
            ],
            [
                'question' => 'Czym jest opłata transakcyjna zewnętrznego dostawcy?',
                'answer' => 'Jeśli korzystasz z innego operatora płatności, np. PayPal, Shopify pobiera 2% w planie Basic, 1% w Grow i 0,6% w Advanced, oprócz opłaty samego operatora.',
            ],
            [
                'question' => 'Czy cena abonamentu miesięcznego jest uwzględniona?',
                'answer' => 'Nie. Kalkulator pokazuje opłaty od każdego zamówienia. Podziel miesięczną cenę abonamentu przez liczbę zamówień, aby zobaczyć jego koszt na zamówienie.',
            ],
        ],
        'fields' => [
            'price' => 'Cena produktu',
            'shipping' => 'Pobrana opłata za wysyłkę',
            'costs' => 'Twoje koszty',
        ],
        'labels' => [
            'order_total' => 'Suma zamówienia',
            'total_fees' => 'Suma opłat',
            'of_order' => ':percent zamówienia',
            'costs' => 'Twoje koszty',
            'profit' => 'Zysk',
            'margin' => 'Marża',
            'break_even' => 'Cena progu rentowności',
            'break_even_hint' => 'Najniższa cena bez straty',
            'card_fee' => 'Opłata kartowa',
            'third_party_fee' => 'Opłata podmiotu zewnętrznego',
            'paypal_fee' => 'Opłata PayPal',
            'gateway_note' => 'Nie uwzględniamy opłat naliczanych przez Twojego operatora płatności.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Kalkulator opłat eBay',
        'title' => 'Kalkulator opłat eBay - opłata od wartości końcowej i zysk',
        'description' => 'Oblicz opłaty eBay od wartości końcowej, opłatę za zamówienie oraz koszty Promoted Listings i sprawdź swój zysk oraz cenę progu rentowności.',
        'faq' => [
            [
                'question' => 'Ile wynosi opłata eBay od wartości końcowej?',
                'answer' => 'W większości kategorii w USA to 13,6% kwoty, którą płaci kupujący, do 7500 USD, a powyżej tej kwoty 2,35%. Niektóre kategorie mają inne stawki, więc możesz zmienić stawkę.',
            ],
            [
                'question' => 'Czym jest opłata za zamówienie?',
                'answer' => '0,30 USD dla zamówień do 10 USD i 0,40 USD dla większych zamówień.',
            ],
            [
                'question' => 'Jak liczone są Promoted Listings?',
                'answer' => 'Wpisz swoją stawkę reklamową. Kalkulator nalicza ją od łącznej kwoty zamówienia, tak jak rozliczana jest sprzedaż z promowanej oferty.',
            ],
            [
                'question' => 'Czy podatek od sprzedaży jest wliczony?',
                'answer' => 'Nie. eBay pobiera opłatę od wartości końcowej także od podatku od sprzedaży, który sam pobiera, więc Twoja rzeczywista opłata może być nieco wyższa.',
            ],
        ],
        'fields' => [
            'price' => 'Cena przedmiotu',
            'shipping' => 'Pobrana opłata za wysyłkę',
            'costs' => 'Twoje koszty',
        ],
        'labels' => [
            'order_total' => 'Suma zamówienia',
            'total_fees' => 'Suma opłat',
            'of_order' => ':percent zamówienia',
            'costs' => 'Twoje koszty',
            'profit' => 'Zysk',
            'margin' => 'Marża',
            'break_even' => 'Cena progu rentowności',
            'break_even_hint' => 'Najniższa cena bez straty',
            'final_value_fee' => 'Opłata od wartości końcowej',
            'per_order_fee' => 'Opłata za zamówienie',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Kalkulator opłat PayPal',
        'title' => 'Kalkulator opłat PayPal - opłaty i ile zażądać',
        'description' => 'Sprawdź, ile PayPal pobiera od płatności, albo ile poprosić, aby po odliczeniu opłat otrzymać dokładną kwotę.',
        'faq' => [
            [
                'question' => 'Ile pobiera PayPal?',
                'answer' => 'W USA płatności PayPal Checkout kosztują 3,49% + 0,49 USD, płatności kartą 2,99% + 0,49 USD, a płatności za towary i usługi 2,99%. Płatności międzynarodowe są droższe o 1,5%.',
            ],
            [
                'question' => 'Jak otrzymać dokładnie określoną kwotę?',
                'answer' => 'Wybierz „Kwota do zażądania” i wpisz kwotę, którą chcesz otrzymać. Kalkulator obliczy, o jaką kwotę poprosić, aby po odliczeniu opłat dostać dokładnie tyle, ile trzeba.',
            ],
            [
                'question' => 'Jaki typ płatności wybrać?',
                'answer' => 'PayPal Checkout dla płatności przez przycisk PayPal na Twojej stronie, płatność kartą dla kart opłacanych przez PayPal oraz towary i usługi dla płatności wysyłanych do Ciebie z konta PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Kwota płatności',
            'target' => 'Kwota, którą chcesz otrzymać',
        ],
        'labels' => [
            'payment' => 'Płatność',
            'fee' => 'Opłata PayPal',
            'you_receive' => 'Otrzymujesz',
            'request' => 'Kwota do zażądania',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Kalkulator marży',
        'title' => 'Kalkulator marży - marża, narzut i cena sprzedaży',
        'description' => 'Oblicz zysk, marżę i narzut na podstawie kosztu i ceny albo znajdź cenę sprzedaży dla docelowej marży lub narzutu.',
        'faq' => [
            [
                'question' => 'Czym różni się marża od narzutu?',
                'answer' => 'Marża to zysk jako procent ceny sprzedaży. Narzut to zysk jako procent kosztu. Towar za 40 $ sprzedany za 100 $ ma marżę 60% i narzut 150%.',
            ],
            [
                'question' => 'Jak obliczyć cenę dla docelowej marży?',
                'answer' => 'Wybierz „Cena z marży”, a następnie wpisz koszt i oczekiwaną marżę. Cena to koszt ÷ (1 − marża).',
            ],
            [
                'question' => 'Dlaczego marża nie może wynosić 100%?',
                'answer' => 'Marża 100% oznacza, że towar nic nie kosztuje, więc przy rzeczywistym koszcie żadna cena jej nie osiągnie.',
            ],
        ],
        'fields' => [
            'cost' => 'Koszt',
            'price' => 'Cena sprzedaży',
            'margin' => 'Docelowa marża',
            'markup' => 'Docelowy narzut',
        ],
        'labels' => [
            'margin_too_high' => 'Marża musi być niższa niż 100%',
            'cost' => 'Koszt',
            'price' => 'Cena',
            'profit' => 'Zysk',
            'margin' => 'Marża',
            'markup' => 'Narzut',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Kalkulator kredytu',
        'title' => 'Kalkulator kredytu - rata miesięczna, odsetki i czas spłaty',
        'description' => 'Oblicz miesięczną ratę, całkowite odsetki i łączny koszt kredytu oraz zobacz, jak nadpłaty skracają okres spłaty.',
        'faq' => [
            [
                'question' => 'Jak obliczana jest miesięczna rata?',
                'answer' => 'Kalkulator używa standardowego wzoru na amortyzację: rata = P × r ÷ (1 − (1 + r)^−n), gdzie P to kwota kredytu, r to miesięczna stopa procentowa (roczna stopa ÷ 12), a n to liczba miesięcy.',
            ],
            [
                'question' => 'Co daje dodatkowa miesięczna wpłata?',
                'answer' => 'Każda dodatkowa kwota trafia bezpośrednio na spłatę kapitału, więc co miesiąc naliczanych jest mniej odsetek. Kredyt kończy się szybciej i kosztuje łącznie mniej.',
            ],
            [
                'question' => 'Czy uwzględnia opłaty, ubezpieczenie lub podatki?',
                'answer' => 'Nie. Obejmuje kapitał i odsetki przy stałym oprocentowaniu. Opłaty za kredyt, ubezpieczenie czy podatek od nieruchomości dolicz osobno.',
            ],
            [
                'question' => 'Co jeśli oprocentowanie wynosi 0%?',
                'answer' => 'Kwota kredytu jest po prostu dzielona przez liczbę miesięcy, a odsetki nie są naliczane.',
            ],
        ],
        'fields' => [
            'amount' => 'Kwota kredytu',
            'rate' => 'Roczne oprocentowanie',
            'term_years' => 'Okres kredytowania (lata)',
            'term_months' => 'Okres kredytowania (miesiące)',
            'extra' => 'Dodatkowa miesięczna wpłata',
        ],
        'labels' => [
            'term_required' => 'Wpisz okres kredytowania wynoszący co najmniej 1 miesiąc',
            'term_too_long' => 'Okres kredytowania może wynosić maksymalnie 100 lat',
            'monthly_payment' => 'Miesięczna rata',
            'includes_extra' => 'Zawiera :amount nadpłaty',
            'total_interest' => 'Łączne odsetki',
            'of_total' => 'Stanowi :percent całkowitej wpłaconej kwoty',
            'interest_saved' => 'Odsetki niższe o :amount',
            'total_paid' => 'Łącznie do zapłaty',
            'payoff_time' => 'Czas spłaty',
            'payments' => 'Liczba rat miesięcznych: :count',
            'time_saved' => 'Krócej o :time',
            'principal' => 'Kwota kredytu',
            'interest' => 'Odsetki',
            'note' => 'Zakłada stałe oprocentowanie, miesięczne raty i brak opłat.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Kalkulator kredytu hipotecznego',
        'title' => 'Kalkulator kredytu hipotecznego - rata miesięczna z podatkami i ubezpieczeniem',
        'description' => 'Oblicz miesięczną ratę kredytu hipotecznego na podstawie ceny nieruchomości, wkładu własnego, oprocentowania i okresu kredytowania, z uwzględnieniem podatku od nieruchomości, ubezpieczenia i opłat do wspólnoty.',
        'faq' => [
            [
                'question' => 'Co zawiera miesięczna rata?',
                'answer' => 'Kapitał i odsetki od kredytu, plus jedną dwunastą rocznego podatku od nieruchomości i ubezpieczenia domu, plus ewentualne miesięczne opłaty do wspólnoty (HOA).',
            ],
            [
                'question' => 'Ile wkładu własnego potrzebuję?',
                'answer' => 'To zależy od banku i rodzaju kredytu. Często spotykane jest 20%, ponieważ zwykle pozwala uniknąć ubezpieczenia kredytu hipotecznego (PMI), ale wiele kredytów wymaga mniej.',
            ],
            [
                'question' => 'Czy PMI jest uwzględnione?',
                'answer' => 'Nie. Jeśli wkład własny jest niższy niż 20%, bank może doliczyć PMI. Aby je uwzględnić, dodaj jego roczny koszt do pola ubezpieczenia domu.',
            ],
            [
                'question' => 'Czy działa dla kredytów hipotecznych ze zmiennym oprocentowaniem?',
                'answer' => 'Zakłada stałe oprocentowanie przez cały okres kredytu. W przypadku kredytu ze zmienną stopą pokazuje ratę tylko dla aktualnego oprocentowania.',
            ],
        ],
        'fields' => [
            'price' => 'Cena nieruchomości',
            'down_payment' => 'Wkład własny',
            'rate' => 'Roczne oprocentowanie',
            'term_years' => 'Okres kredytowania (lata)',
            'property_tax' => 'Podatek od nieruchomości rocznie',
            'insurance' => 'Ubezpieczenie nieruchomości rocznie',
            'hoa' => 'Opłaty wspólnoty (HOA) miesięcznie',
        ],
        'labels' => [
            'down_payment_too_high' => 'Wkład własny może wynosić maksymalnie 100%',
            'term_required' => 'Podaj okres kredytowania wynoszący co najmniej 1 rok',
            'monthly_payment' => 'Rata miesięczna',
            'principal_interest' => 'Kapitał i odsetki',
            'of_payment' => ':percent raty',
            'loan_amount' => 'Kwota kredytu',
            'down_payment_amount' => 'Wkład własny: :amount',
            'total_interest' => 'Łączne odsetki',
            'over_term' => 'W ciągu :count rat miesięcznych',
            'property_tax' => 'Podatek od nieruchomości',
            'insurance' => 'Ubezpieczenie nieruchomości',
            'hoa' => 'Opłaty wspólnoty (HOA)',
            'taxes_fees' => 'Podatki, ubezpieczenie i HOA',
            'note' => 'Zakłada stałe oprocentowanie. Nie uwzględnia ubezpieczenia PMI ani kosztów zamknięcia transakcji.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Kalkulator procentu składanego',
        'title' => 'Kalkulator procentu składanego - wzrost oszczędności i inwestycji',
        'description' => 'Sprawdź, jak kwota początkowa i miesięczne wpłaty rosną dzięki procentowi składanemu, z kapitalizacją roczną, kwartalną, miesięczną lub dzienną.',
        'faq' => [
            [
                'question' => 'Czym jest procent składany?',
                'answer' => 'To odsetki, które są dodawane do salda, a następnie same przynoszą odsetki. Z czasem odsetki od odsetek rosną szybciej niż wpłaty.',
            ],
            [
                'question' => 'Co zmienia częstotliwość kapitalizacji?',
                'answer' => 'To, jak często odsetki są doliczane. Im częściej, tym więcej zarabiasz przy tej samej stopie: 7% z kapitalizacją miesięczną to efektywnie 7,23% rocznie.',
            ],
            [
                'question' => 'Kiedy są dodawane wpłaty?',
                'answer' => 'Na koniec każdego miesiąca. Każda wpłata przynosi następnie odsetki przez pozostałe miesiące.',
            ],
            [
                'question' => 'Czy uwzględnia podatki lub inflację?',
                'answer' => 'Nie. Wynik to saldo przed opodatkowaniem, opłatami i inflacją.',
            ],
        ],
        'fields' => [
            'principal' => 'Kwota początkowa',
            'contribution' => 'Miesięczna wpłata',
            'rate' => 'Roczne oprocentowanie',
            'years' => 'Lata',
        ],
        'labels' => [
            'years_too_long' => 'Podaj maksymalnie 100 lat',
            'final_balance' => 'Saldo końcowe',
            'interest_earned' => 'Zarobione odsetki',
            'of_balance' => 'Odsetki stanowią :percent salda końcowego',
            'total_contributions' => 'Suma wpłat',
            'effective_rate' => 'Efektywna roczna stopa procentowa',
            'effective_rate_hint' => 'Stopa z uwzględnieniem kapitalizacji',
            'principal' => 'Kwota początkowa',
            'contributions' => 'Wpłaty miesięczne',
            'interest' => 'Odsetki',
            'note' => 'Wpłaty są dodawane na koniec każdego miesiąca. Podatki, opłaty i inflacja nie są uwzględnione.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Kalkulator celu oszczędnościowego',
        'title' => 'Kalkulator celu oszczędnościowego - ile odkładać co miesiąc',
        'description' => 'Sprawdź, ile odkładać co miesiąc, aby osiągnąć cel oszczędnościowy w wyznaczonym terminie, z uwzględnieniem tego, co już masz, i odsetek, które przynosi.',
        'faq' => [
            [
                'question' => 'Jak obliczana jest miesięczna wpłata?',
                'answer' => 'Twoje obecne oszczędności rosną z odsetkami do końca terminu. Kalkulator wylicza stałą miesięczną wpłatę, która pokryje resztę celu, wraz z odsetkami od tych wpłat.',
            ],
            [
                'question' => 'Co zrobić, jeśli nie ma oprocentowania?',
                'answer' => 'Wpisz 0%. Miesięczna wpłata to wtedy kwota, której jeszcze brakuje, podzielona przez liczbę miesięcy.',
            ],
            [
                'question' => 'Dlaczego miesięczna wpłata wynosi 0?',
                'answer' => 'Twoje obecne oszczędności same osiągną cel dzięki naliczanym odsetkom, więc wpłaty nie są potrzebne.',
            ],
        ],
        'fields' => [
            'goal' => 'Cel oszczędnościowy',
            'current' => 'Obecne oszczędności',
            'rate' => 'Roczna stopa procentowa',
            'years' => 'Liczba lat do osiągnięcia celu',
        ],
        'labels' => [
            'years_required' => 'Wpisz co najmniej 1 rok',
            'years_too_long' => 'Wpisz najwyżej 100 lat',
            'monthly_deposit' => 'Miesięczna wpłata',
            'for_months' => 'Przez :count mies.',
            'total_deposits' => 'Suma wpłat',
            'interest_earned' => 'Zarobione odsetki',
            'final_balance' => 'Saldo końcowe',
            'reached_without_deposits' => 'Twoje obecne oszczędności same osiągną cel',
            'current' => 'Obecne oszczędności',
            'deposits' => 'Wpłaty miesięczne',
            'interest' => 'Odsetki',
            'note' => 'Odsetki są kapitalizowane co miesiąc, a wpłaty dokonywane na koniec każdego miesiąca.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Kalkulator ROI',
        'title' => 'Kalkulator ROI - zwrot z inwestycji i annualizowany ROI',
        'description' => 'Oblicz zwrot z inwestycji, zysk lub stratę oraz annualizowany ROI na podstawie kwoty zainwestowanej, kwoty zwrotu i czasu trwania inwestycji.',
        'faq' => [
            [
                'question' => 'Jak oblicza się ROI?',
                'answer' => 'ROI = (kwota zwrotu − kwota zainwestowana) ÷ kwota zainwestowana. Inwestycja 10 000, która zwraca 15 000, ma ROI równy 50%.',
            ],
            [
                'question' => 'Co to jest annualizowany ROI?',
                'answer' => 'Roczna stopa wzrostu, która daje ten sam wynik, zwana także CAGR: (zwrot ÷ inwestycja)^(1 ÷ lata) − 1. Pozwala porównywać inwestycje utrzymywane przez różny czas.',
            ],
            [
                'question' => 'Czy ROI może być ujemne?',
                'answer' => 'Tak. Jeśli odzyskasz mniej, niż zainwestowałeś, ROI jest ujemne i pokazuje, jaką część kapitału straciłeś.',
            ],
        ],
        'fields' => [
            'invested' => 'Zainwestowana kwota',
            'returned' => 'Zwrócona kwota',
            'years' => 'Okres inwestycji (w latach)',
        ],
        'labels' => [
            'invested_required' => 'Wpisz zainwestowaną kwotę',
            'roi' => 'ROI',
            'gain' => 'Zysk',
            'annualized_roi' => 'Annualizowany ROI',
            'annualized_hint' => 'Wpisz okres inwestycji w latach, aby go zobaczyć',
            'multiple' => 'Mnożnik kapitału',
            'returned' => 'Zwrócona kwota',
            'invested' => 'Zainwestowana kwota',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Wirtualne pianino',
        'title' => 'Wirtualne pianino – graj na pianinie online za pomocą klawiatury',
        'description' => 'Graj na pianinie w przeglądarce za pomocą myszy, ekranu dotykowego, klawiatury komputera lub klawiatury MIDI i zobacz nazwę każdej zagranej nuty i każdego akordu.',
        'faq' => [
            [
                'question' => 'Które klawisze komputera grają na pianinie?',
                'answer' => 'A, S, D, F, G, H, J, K, L i ; grają białe klawisze, a W, E, T, Y, U, O i P grają czarne klawisze. Z i X zmieniają oktawę w dół i w górę.',
            ],
            [
                'question' => 'Dlaczego niektóre akordy nie brzmią z klawiatury komputera?',
                'answer' => 'Wiele klawiatur komputerowych nie potrafi zgłosić niektórych kombinacji trzech lub więcej jednocześnie wciśniętych klawiszy. Ekran dotykowy lub klawiatura MIDI nie mają takiego ograniczenia.',
            ],
            [
                'question' => 'Czy mogę podłączyć prawdziwe pianino cyfrowe?',
                'answer' => 'Tak, jeśli ma MIDI przez USB lub Bluetooth, a Twoja przeglądarka obsługuje Web MIDI, jak Chrome, Edge i Firefox. Gdy przeglądarka go nie obsługuje, przycisk połączenia jest ukryty.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klawiatura pianina',
            'playing' => 'Grasz',
            'octave' => 'Klawisze komputera zaczynają się od',
            'octave_down' => 'Oktawa w dół',
            'octave_up' => 'Oktawa w górę',
            'connect_midi' => 'Połącz klawiaturę MIDI',
            'midi_connected' => 'Połączono: :name',
            'midi_none' => 'Nie znaleziono klawiatury MIDI. Podłącz ją, a połączy się automatycznie.',
            'midi_denied' => 'Przeglądarka zablokowała dostęp do MIDI. Zezwól na niego w ustawieniach witryny i spróbuj ponownie.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Wyszukiwarka akordów na pianinie',
        'title' => 'Wyszukiwarka akordów na pianinie – akordy, dźwięki i przewroty',
        'description' => 'Zobacz, z jakich klawiszy pianina składa się dowolny akord. Wybierz dźwięk podstawowy, rodzaj akordu i przewrót, aby poznać nuty, symbol akordu i usłyszeć jego brzmienie.',
        'faq' => [
            [
                'question' => 'Co to jest przewrót?',
                'answer' => 'Ten sam akord z inną nutą na dole. C-dur to C–E–G w postaci zasadniczej, E–G–C w pierwszym przewrocie i G–C–E w drugim przewrocie.',
            ],
            [
                'question' => 'Co oznacza ukośnik w C/E?',
                'answer' => 'Litera po ukośniku to najniższy dźwięk. C/E to akord C-dur z dźwiękiem E na dole, czyli jego pierwszy przewrót.',
            ],
            [
                'question' => 'Dlaczego ten sam czarny klawisz w jednym akordzie nazywa się D♭, a w innym C♯?',
                'answer' => 'To ten sam klawisz. Nazwa zależy od akordu, ponieważ każdy dźwięk akordu ma własną literę. Wyszukiwarka wybiera nazwę dźwięku podstawowego, która wymaga najmniej krzyżyków i bemoli.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klawiatura pianina',
            'inversion_missing' => 'Ten akord nie ma tutaj trzeciego przewrotu, więc pokazano drugi przewrót.',
            'play_chord' => 'Zagraj akord',
            'play_notes' => 'Po jednym dźwięku',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Wyszukiwarka skal na pianinie',
        'title' => 'Wyszukiwarka skal na pianinie – skale, dźwięki i palcowanie',
        'description' => 'Zobacz klawisze, dźwięki i numery palców skal durowych, molowych, pentatonicznych, bluesowych i modalnych na pianinie oraz posłuchaj, jak brzmi każda z nich.',
        'faq' => [
            [
                'question' => 'Co oznaczają numery palców?',
                'answer' => 'W obu rękach liczy się od kciuka: 1 to kciuk, 2 palec wskazujący, 3 palec środkowy, 4 palec serdeczny, a 5 mały palec.',
            ],
            [
                'question' => 'Czy to jedyne poprawne palcowanie?',
                'answer' => 'Nie. To powszechnie nauczane palcowanie na jedną oktawę w górę; aby zejść w dół, zagraj je od końca. Nauczyciele i podręczniki różnią się w przypadku niektórych skal, a w dłuższych przebiegach zmienia się palec na najwyższym dźwięku.',
            ],
            [
                'question' => 'Czym różnią się skale molowe?',
                'answer' => 'Moll naturalny używa dźwięków swojej armatury. Moll harmoniczny podwyższa siódmy stopień. Moll melodyczny podwyższa szósty i siódmy stopień; tradycyjnie gra się go tak w górę, a w dół jak moll naturalny. Tutaj brzmi tak samo w obu kierunkach.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klawiatura pianina',
            'notes' => 'Nuty',
            'degrees' => 'Stopnie',
            'finger_numbers' => '1 to kciuk, a 5 to mały palec.',
            'no_fingering' => 'Palcowanie jest pokazywane dla gam durowej, molowej naturalnej i molowej harmonicznej.',
            'play_scale' => 'Odtwórz gamę',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Trener nut na pianinie',
        'title' => 'Trener nut na pianinie - ćwicz czytanie nut',
        'description' => 'Naucz się czytać nuty na pianino. Zobacz nutę na pięciolinii w kluczu wiolinowym lub basowym, naciśnij odpowiedni klawisz i śledź swoją skuteczność oraz serię.',
        'faq' => [
            [
                'question' => 'Jak liczony jest wynik?',
                'answer' => 'Liczy się tylko pierwsza próba dla każdej nuty. Użycie podpowiedzi liczy się jako błąd, a pominięcie nuty nie zmienia wyniku.',
            ],
            [
                'question' => 'Czy oktawa ma znaczenie?',
                'answer' => 'Tak. Każde miejsce na pięciolinii odpowiada jednemu konkretnemu klawiszowi, więc właściwa litera w innej oktawie jest uznawana za błędną. Każde C na klawiaturze jest opisane, aby łatwiej się było odnaleźć.',
            ],
            [
                'question' => 'Czy mogę odpowiadać na własnym pianinie?',
                'answer' => 'Tak, jeśli masz pianino cyfrowe podłączone przez MIDI i używasz przeglądarki, która to obsługuje, np. Chrome, Edge lub Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Klawiatura pianina',
            'staff' => 'Pięciolinia z jedną nutą do odczytania',
            'prompt' => 'Jaki to klawisz?',
            'correct_answer' => 'Dobrze, to :note',
            'wrong_answer' => 'To było :note. Spróbuj ponownie.',
            'score' => 'Pierwsza próba',
            'accuracy' => 'Skuteczność',
            'streak' => 'Seria',
            'best_streak' => 'Najlepsza seria',
            'hint' => 'Pokaż klawisz',
            'skip' => 'Pomiń',
            'reset' => 'Zacznij od nowa',
            'connect_midi' => 'Połącz klawiaturę MIDI',
            'midi_connected' => 'Połączono: :name',
            'midi_none' => 'Nie znaleziono klawiatury MIDI. Podłącz ją, a połączy się automatycznie.',
            'midi_denied' => 'Przeglądarka zablokowała dostęp do MIDI. Zezwól na niego w ustawieniach witryny i spróbuj ponownie.',
        ],
    ],

    'metronome' => [
        'name' => 'Metronom',
        'title' => 'Metronom online - darmowy metronom BPM z funkcją tap tempo',
        'description' => 'Utrzymuj równe tempo dzięki metronomowi online od 30 do 250 BPM, z akcentem na pierwszą miarę, podziałami rytmicznymi i funkcją tap tempo.',
        'faq' => [
            [
                'question' => 'Co oznacza BPM?',
                'answer' => 'Uderzenia na minutę (ang. beats per minute). Przy 60 BPM jest jedno uderzenie na sekundę, a przy 120 BPM dwa.',
            ],
            [
                'question' => 'Jak sprawdzić tempo utworu?',
                'answer' => 'Naciskaj Tap na każdą miarę. Po kilku kliknięciach metronom pokaże średnie tempo. Odczekaj dwie sekundy, aby zacząć od nowa.',
            ],
            [
                'question' => 'W jakim tempie powinienem ćwiczyć?',
                'answer' => 'Zacznij od tempa, w którym nie popełniasz błędów, nawet jeśli wydaje się wolne. Zwiększ je o 2-5 BPM, gdy kilka razy z rzędu zagrasz fragment czysto.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tempo',
            'slower' => 'Wolniej o 1 BPM',
            'faster' => 'Szybciej o 1 BPM',
            'start' => 'Start',
            'stop' => 'Stop',
            'tap' => 'Wystukaj tempo',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Kalkulator procentów',
        'title' => 'Kalkulator procentów - procent z liczby, podwyżka i rabat',
        'description' => 'Oblicz procent z liczby, jakim procentem jednej liczby jest druga, zmianę procentową albo cenę po rabacie lub podwyżce.',
        'faq' => [
            [
                'question' => 'Jak obliczyć procent z liczby?',
                'answer' => 'Pomnóż liczbę przez procent i podziel przez 100. 20% ze 150 to 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Jak obliczyć procentowy wzrost?',
                'answer' => 'Odejmij starą liczbę od nowej, podziel przez starą liczbę i pomnóż przez 100. Od 80 do 100 to (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Dlaczego po podwyżce o 20% i obniżce o 20% nie wracam do punktu wyjścia?',
                'answer' => 'Każdy procent liczy się od innej liczby. 100 plus 20% to 120, a 20% ze 120 to 24, więc kończysz na 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Procent',
            'number' => 'Liczba',
            'part' => 'Część',
            'whole' => 'Całość',
            'from_value' => 'Stara liczba',
            'to_value' => 'Nowa liczba',
        ],
        'labels' => [
            'result' => 'Wynik',
            'remaining' => 'Reszta',
            'increase' => 'Wzrost',
            'decrease' => 'Spadek',
            'difference' => 'Różnica',
            'added' => 'Dodano',
            'saved' => 'Odjęto',
            'percent' => 'Procent',
            'number' => 'Liczba',
            'part' => 'Część',
            'whole' => 'Całość',
            'from_value' => 'Stara liczba',
            'to_value' => 'Nowa liczba',
            'formula' => 'Wzór',
            'whole_required' => 'Całość nie może być równa 0',
            'from_required' => 'Stara liczba nie może być równa 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Kalkulator wieku',
        'title' => 'Kalkulator wieku - dokładny wiek w latach, miesiącach i dniach',
        'description' => 'Sprawdź swój dokładny wiek w latach, miesiącach i dniach na podstawie daty urodzenia, a także łączną liczbę przeżytych dni i czas do najbliższych urodzin.',
        'faq' => [
            [
                'question' => 'Jak jest obliczany wiek?',
                'answer' => 'Kalkulator liczy pełne lata od daty urodzenia, potem pełne miesiące, a na końcu pozostałe dni. Uwzględnia lata przestępne i różną długość miesięcy.',
            ],
            [
                'question' => 'Czy mogę sprawdzić swój wiek w innym dniu?',
                'answer' => 'Tak. Zmień drugą datę na dowolny dzień po dacie urodzenia, w przeszłości lub w przyszłości.',
            ],
            [
                'question' => 'Co jeśli urodziłem się 29 lutego?',
                'answer' => 'W latach bez 29 lutego kalkulator uznaje za dzień urodzin 28 lutego.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Data urodzenia',
            'on_date' => 'Wiek w dniu',
        ],
        'labels' => [
            'age' => 'Wiek',
            'next_birthday' => 'Czas do następnych urodzin',
            'born_on' => 'Data urodzenia',
            'total_months' => 'Łącznie miesięcy',
            'total_weeks' => 'Łącznie tygodni',
            'total_days' => 'Łącznie dni',
            'total_hours' => 'Łącznie godzin',
            'next_age' => 'Wiek w dniu następnych urodzin',
            'date_required' => 'Wpisz obie daty',
            'birth_after' => 'Data urodzenia musi być wcześniejsza niż druga data',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Kalkulator BMI',
        'title' => 'Kalkulator BMI - wskaźnik masy ciała w kg lub funtach',
        'description' => 'Oblicz swój wskaźnik masy ciała (BMI) na podstawie wzrostu i wagi, sprawdź jego kategorię i zobacz zakres prawidłowej masy ciała dla swojego wzrostu.',
        'faq' => [
            [
                'question' => 'Jak oblicza się BMI?',
                'answer' => 'BMI to Twoja waga w kilogramach podzielona przez kwadrat wzrostu w metrach. Przy wadze 65 kg i wzroście 1,70 m wynosi ono 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Którą klasyfikację wybrać?',
                'answer' => 'Klasyfikacja WHO jest stosowana na całym świecie. W klasyfikacji azjatycko-pacyficznej nadwaga zaczyna się od 23, a otyłość od 25, ponieważ w wielu populacjach azjatyckich zagrożenia dla zdrowia pojawiają się przy niższym BMI.',
            ],
            [
                'question' => 'Czy BMI jest dokładne dla każdego?',
                'answer' => 'Nie. BMI nie odróżnia mięśni od tkanki tłuszczowej, więc może wprowadzać w błąd w przypadku sportowców i osób starszych. Nie jest przeznaczone dla kobiet w ciąży, a dzieci wymagają siatek centylowych dla wieku i płci. Stan zdrowia najlepiej oceni lekarz.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Wzrost (cm)',
            'weight_kg' => 'Waga (kg)',
            'height_ft' => 'Wzrost (stopy)',
            'height_in' => 'Wzrost (cale)',
            'weight_lb' => 'Waga (funty)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Zakres prawidłowej masy ciała',
            'for_your_height' => 'dla Twojego wzrostu',
            'underweight' => 'Niedowaga',
            'healthy' => 'Prawidłowa masa ciała',
            'overweight' => 'Nadwaga',
            'obese' => 'Otyłość',
            'size_required' => 'Wpisz swój wzrost i wagę',
            'height_unlikely' => 'Sprawdź wzrost. Powinien mieścić się między 50 a 300 cm',
            'note' => 'Tylko dla dorosłych. BMI to miara przesiewowa, a nie diagnoza.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Przycinanie obrazów',
        'title' => 'Przycinanie zdjęć online - darmowe narzędzie do kadrowania',
        'description' => 'Przytnij obraz JPG, PNG lub WebP, przeciągając ramkę, ze stałymi proporcjami, takimi jak kwadrat, 16:9 i 4:5, lub z dokładnym rozmiarem w pikselach. Działa w przeglądarce.',
        'faq' => [
            [
                'question' => 'Jak przyciąć obraz do dokładnego rozmiaru?',
                'answer' => 'Wpisz szerokość i wysokość w pikselach, a następnie przeciągnij ramkę na część, którą chcesz zachować.',
            ],
            [
                'question' => 'Czy przycinanie obniża jakość?',
                'answer' => 'Zachowana część nie jest skalowana. Plik PNG pozostaje bezstratny, a JPG lub WebP jest zapisywany ponownie w wysokiej jakości.',
            ],
            [
                'question' => 'Czy mój obraz jest przesyłany?',
                'answer' => 'Nie. Obraz jest przycinany w Twojej przeglądarce i nigdy nie opuszcza Twojego urządzenia.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Obszar kadrowania: przeciągnij go lub przesuń strzałkami',
            'unsupported' => 'Twoja przeglądarka nie może otworzyć tego obrazu. Spróbuj użyć pliku PNG, JPG, GIF lub WebP',
            'original_size' => 'było :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Generator haseł',
        'title' => 'Generator silnych haseł - losowe i bezpieczne',
        'description' => 'Generuj silne, losowe hasła. Wybierz długość oraz to, czy użyć wielkich i małych liter, cyfr i symboli. Tworzone w Twojej przeglądarce.',
        'faq' => [
            [
                'question' => 'Jak długie powinno być hasło?',
                'answer' => 'Użyj co najmniej 12 znaków, a do ważnych kont 16 lub więcej. Większa długość zwiększa siłę hasła bardziej niż dodatkowe symbole.',
            ],
            [
                'question' => 'Czy te hasła są bezpieczne?',
                'answer' => 'Tak. Pochodzą z kryptograficznego generatora liczb losowych w Twojej przeglądarce i nigdy nie są wysyłane ani zapisywane. Zapisz używane hasło w menedżerze haseł.',
            ],
            [
                'question' => 'Czym są podobne znaki?',
                'answer' => 'Znaki, które łatwo pomylić: I, l i 1 oraz O, o i 0. Pomiń je, jeśli ktoś będzie musiał odczytać lub wpisać hasło ręcznie.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Włącz co najmniej jeden rodzaj znaków',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Generator Lorem Ipsum',
        'title' => 'Generator Lorem Ipsum - tekst zastępczy',
        'description' => 'Generuj tekst zastępczy lorem ipsum w akapitach, zdaniach lub słowach, jako zwykły tekst lub ze znacznikami akapitu HTML.',
        'faq' => [
            [
                'question' => 'Czym jest lorem ipsum?',
                'answer' => 'Pomieszana łacina używana do wypełnienia układu strony, zanim będzie gotowy właściwy tekst. Opiera się na dziele Cycerona z 45 r. p.n.e.',
            ],
            [
                'question' => 'Dlaczego nie użyć prawdziwego tekstu?',
                'answer' => 'Czytelny tekst przyciąga uwagę swoją treścią. Tekst zastępczy pozwala ocenić układ, czcionki i odstępy.',
            ],
            [
                'question' => 'Czy mogę dostać go w HTML?',
                'answer' => 'Tak. Włącz opcję znaczników HTML, aby otoczyć każdy akapit znacznikami <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'Porównywarka tekstów',
        'title' => 'Porównywanie tekstów - porównaj dwa teksty online',
        'description' => 'Porównaj dwa teksty i zobacz, co zostało dodane, usunięte lub zmienione, linia po linii i słowo po słowie. Twój tekst pozostaje w Twojej przeglądarce.',
        'faq' => [
            [
                'question' => 'Co oznaczają kolory?',
                'answer' => 'Czerwone linie występują tylko w tekście oryginalnym, a zielone tylko w tekście zmienionym. Słowa różniące się wewnątrz linii są podświetlone mocniej.',
            ],
            [
                'question' => 'Czy mogę zignorować spacje lub wielkie litery?',
                'answer' => 'Tak. Włącz opcję Ignoruj spacje lub Ignoruj wielkość liter, a linie różniące się tylko w ten sposób będą traktowane jako takie same.',
            ],
            [
                'question' => 'Co daje przycisk Kopiuj?',
                'answer' => 'Diff w formacie unified, używany przez Git i narzędzia do łatek, z − dla usuniętych linii i + dla dodanych.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Wklej tutaj pierwszą wersję',
            'placeholder_changed' => 'Wklej tutaj drugą wersję',
            'empty' => 'Wklej dwie wersje tekstu, aby zobaczyć różnice.',
            'identical' => 'Teksty są takie same',
            'added' => 'Dodane wiersze: :count',
            'removed' => 'Usunięte wiersze: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Tester regex',
        'title' => 'Tester regex - testuj wyrażenia regularne online',
        'description' => 'Przetestuj wyrażenie regularne na swoim tekście. Zobacz wszystkie dopasowania podświetlone wraz z pozycją i grupami oraz podgląd zamiany.',
        'faq' => [
            [
                'question' => 'Jakiej składni regex używa to narzędzie?',
                'answer' => 'Składni JavaScript, uruchamianej przez Twoją przeglądarkę. Większość wzorców działa tak samo w PHP, Pythonie i Javie, ale niektóre funkcje się różnią, na przykład lookbehind i grupy nazwane.',
            ],
            [
                'question' => 'Jak użyć grup w zamianie?',
                'answer' => 'Wpisz $1 dla pierwszej grupy, $2 dla drugiej, $<name> dla grupy nazwanej i $& dla całego dopasowania.',
            ],
            [
                'question' => 'Dlaczego pojawia się informacja, że wzorzec trwa zbyt długo?',
                'answer' => 'Zagnieżdżone powtórzenia, takie jak (a+)+, mogą sprawić, że silnik będzie sprawdzał ogromną liczbę kombinacji. Test zatrzymuje się po 2 sekundach, aby strona się nie zawiesiła.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'np. (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Wklej tekst do przeszukania',
            'placeholder_replacement' => 'np. $1',
            'hint_pattern' => 'Bez ukośników wokół wzorca. Flagi ustaw powyżej.',
            'hint_replacement' => 'Opcjonalnie. Wypełnij, aby zobaczyć tekst po zamianie.',
            'empty' => 'Wpisz wzorzec, aby zobaczyć jego dopasowania.',
            'match_count' => 'Dopasowania: :count',
            'replaced' => 'Po zamianie',
            'too_slow' => 'Ten wzorzec trwa zbyt długo. Uprość go, na przykład usuwając zagnieżdżone powtórzenia.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Minifikator HTML, CSS i JavaScript',
        'title' => 'Minifikator HTML, CSS i JS - zmniejsz kod online',
        'description' => 'Usuń komentarze i zbędne spacje z kodu HTML, CSS lub JavaScript, aby strony ładowały się szybciej. Kod jest przetwarzany w Twojej przeglądarce.',
        'faq' => [
            [
                'question' => 'Czy minifikacja zmienia działanie mojego kodu?',
                'answer' => 'Nie. To narzędzie usuwa tylko komentarze i białe znaki, które przeglądarki ignorują. Nie zmienia nazw zmiennych ani nie przepisuje kodu.',
            ],
            [
                'question' => 'Czy mogę zamienić zminifikowany kod z powrotem w czytelny?',
                'answer' => 'Tak, użyj narzędzia Code Beautifier, aby ponownie dodać podziały wierszy i wcięcia. Komentarze znikają bezpowrotnie, więc zachowaj oryginalny plik.',
            ],
            [
                'question' => 'Dlaczego wynik dla JavaScript jest większy niż w innych minifikatorach?',
                'answer' => 'Narzędzia build, takie jak Terser, skracają też nazwy zmiennych i przepisują wyrażenia. Daje to większą oszczędność, ale może zepsuć kod, który polega na nazwach.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'Ten kod JavaScript zawiera błąd składni',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Formatator YAML',
        'title' => 'Formatator i walidator YAML - popraw wcięcia online',
        'description' => 'Sformatuj YAML ze spójnymi wcięciami, sprawdź go pod kątem błędów i posortuj klucze. Komentarze, cudzysłowy i liczby pozostają takie, jak je zapisano.',
        'faq' => [
            [
                'question' => 'Czy komentarze zostaną zachowane?',
                'answer' => 'Tak. Komentarze pozostają obok klucza lub wartości, do których należą. Puste wiersze są usuwane.',
            ],
            [
                'question' => 'Czy formatowanie zmienia moje wartości?',
                'answer' => 'Nie. Wartości takie jak 1.10, yes i 0o14 są zapisywane dokładnie tak, jak je wpisano, a tekst w cudzysłowie pozostaje w cudzysłowie.',
            ],
            [
                'question' => 'Dlaczego YAML nie akceptuje tabulatorów?',
                'answer' => 'Standard YAML dopuszcza w wcięciach tylko spacje. Zamień każdy tabulator na spacje i sformatuj ponownie.',
            ],
        ],
        'labels' => [
            'invalid' => 'Nieprawidłowy YAML',
            'comments_removed' => 'Nie udało się zachować komentarzy w tym pliku',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Wyjaśnienie wyrażeń cron',
        'title' => 'Wyjaśnienie wyrażeń cron - znaczenie i kolejne uruchomienia',
        'description' => 'Wklej harmonogram cron, aby zobaczyć znaczenie każdego pola oraz kolejne terminy uruchomienia w Twojej strefie czasowej.',
        'faq' => [
            [
                'question' => 'Co oznacza pięć pól?',
                'answer' => 'Od lewej do prawej: minuta, godzina, dzień miesiąca, miesiąc i dzień tygodnia. Gwiazdka oznacza każdą wartość.',
            ],
            [
                'question' => 'Co oznacza */15?',
                'answer' => 'Co 15 jednostek, zaczynając od najniższej wartości. W polu minut oznacza to 0, 15, 30 i 45 minut po pełnej godzinie.',
            ],
            [
                'question' => 'Dlaczego moje zadanie uruchamia się w nieoczekiwane dni?',
                'answer' => 'Jeśli ustawisz zarówno dzień miesiąca, jak i dzień tygodnia, cron uruchamia zadanie, gdy pasuje którekolwiek z nich, a nie tylko wtedy, gdy pasują oba.',
            ],
        ],
        'labels' => [
            'minute' => 'Minuta',
            'hour' => 'Godzina',
            'day' => 'Dzień miesiąca',
            'month' => 'Miesiąc',
            'weekday' => 'Dzień tygodnia',
            'every_minute' => 'co minutę',
            'every_hour' => 'co godzinę',
            'every_day' => 'codziennie',
            'every_month' => 'co miesiąc',
            'every_weekday' => 'każdego dnia tygodnia',
            'either_day' => 'Uruchamia się, gdy pasuje dzień miesiąca lub dzień tygodnia.',
            'next_runs' => 'Następne uruchomienia',
            'never' => 'Ten harmonogram nigdy się nie uruchomi, ponieważ taka data nie istnieje.',
            'five_fields' => 'Harmonogram cron wymaga 5 pól: ":line"',
            'seconds_field' => 'To wygląda na harmonogram z polem sekund. Usuń pierwsze pole i użyj 5 pól: ":line"',
            'invalid_field' => 'Pole :field: ":value" jest nieprawidłowe',
        ],
    ],

    'html-entities' => [
        'name' => 'Koder i dekoder encji HTML',
        'title' => 'Koder i dekoder encji HTML - zamiana znaków HTML online',
        'description' => 'Zamień znaki takie jak <, > i & na encje HTML, aby wyświetlały się jako tekst, albo zamień encje z powrotem na zwykłe znaki.',
        'faq' => [
            [
                'question' => 'Kiedy trzeba kodować HTML?',
                'answer' => 'Gdy chcesz, aby strona pokazywała kod lub znaki specjalne jako tekst. Bez kodowania przeglądarka odczyta <b> jako znacznik zamiast go wyświetlić.',
            ],
            [
                'question' => 'Które znaki są kodowane zawsze?',
                'answer' => 'Pięć znaków, które mają znaczenie w HTML: &, <, >, " i \'. Włącz opcję, aby kodować także znaki diakrytyczne, symbole i emoji.',
            ],
            [
                'question' => 'Czy kodowanie zabezpiecza dane wpisane przez użytkownika?',
                'answer' => 'Jest bezpieczne dla tekstu między znacznikami i w atrybutach w cudzysłowie. W skryptach, stylach i linkach to za mało, więc użyj tam mechanizmu escapowania swojego frameworka.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Usuwanie duplikatów wierszy',
        'title' => 'Usuwanie duplikatów wierszy online - czyszczenie listy',
        'description' => 'Usuń powtarzające się wiersze z listy i zostaw pierwszy z każdych, w oryginalnej kolejności. Przydatne przy adresach e-mail, słowach kluczowych i logach.',
        'faq' => [
            [
                'question' => 'Który egzemplarz wiersza zostaje?',
                'answer' => 'Pierwszy. Pozostałe wiersze zachowują tę samą kolejność.',
            ],
            [
                'question' => 'Dlaczego dwa wiersze, które wyglądają tak samo, zostają oba?',
                'answer' => 'Mogą się różnić wielkością liter lub spacjami. Włącz opcje Ignoruj wielkość liter i Przytnij wiersze, aby uznać je za takie same.',
            ],
            [
                'question' => 'Czy jest limit rozmiaru?',
                'answer' => 'Nie ma stałego limitu. Listy z setkami tysięcy wierszy działają na większości komputerów, bo wszystko odbywa się w Twojej przeglądarce.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sortowanie wierszy',
        'title' => 'Sortowanie wierszy alfabetycznie online - A-Z, długość, losowo',
        'description' => 'Ułóż listę w kolejności alfabetycznej, odwróć ją, posortuj według długości wiersza albo wymieszaj losowo.',
        'faq' => [
            [
                'question' => 'Jak sortowane są liczby?',
                'answer' => 'Gdy włączona jest opcja Sortuj liczby według wartości, „item 2” będzie przed „item 10”. Wyłącz ją, aby porównywać cyfra po cyfrze.',
            ],
            [
                'question' => 'Jak sortowane są litery z akcentami?',
                'answer' => 'Według alfabetu języka, w którym przeglądasz tę stronę, więc litery takie jak é czy ñ trafiają tam, gdzie spodziewa się ich rodzimy czytelnik.',
            ],
            [
                'question' => 'Czy mogę mieszać listę więcej niż raz?',
                'answer' => 'Tak. Wybierz inną kolejność, a potem znów Wymieszaj, albo edytuj tekst, aby uzyskać nową losową kolejność.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Generator ozdobnego tekstu',
        'title' => 'Generator ozdobnego tekstu - czcionki do skopiowania i wklejenia',
        'description' => 'Zamień zwykły tekst na pogrubiony, pochylony, kaligraficzny, gotycki i inne style do skopiowania do bio w mediach społecznościowych, postów i czatów.',
        'faq' => [
            [
                'question' => 'Czy to prawdziwe czcionki?',
                'answer' => 'Nie. To specjalne znaki Unicode, które wyglądają jak ozdobne litery, więc zachowują wygląd wszędzie, gdzie je wkleisz.',
            ],
            [
                'question' => 'Dlaczego widzę puste kwadraty?',
                'answer' => 'Urządzenie lub aplikacja nie ma czcionki z tymi znakami. Spróbuj innego stylu, bo pogrubienie i pochylenie działają w największej liczbie miejsc.',
            ],
            [
                'question' => 'Czy są jakieś wady?',
                'answer' => 'Czytniki ekranu mogą pomijać te litery lub czytać je pojedynczo, a wyszukiwarka nie zawsze je znajduje. Używaj ich do ozdoby, a nie do ważnych informacji.',
            ],
        ],
        'labels' => [
            'bold' => 'Pogrubienie',
            'italic' => 'Kursywa',
            'bold_italic' => 'Pogrubiona kursywa',
            'sans_bold' => 'Nowoczesne pogrubione',
            'sans_italic' => 'Nowoczesna kursywa',
            'script' => 'Pismo odręczne',
            'bold_script' => 'Pogrubione pismo odręczne',
            'gothic' => 'Gotyk',
            'double_struck' => 'Podwójna kreska',
            'monospace' => 'Maszynopis',
            'circled' => 'Kółka',
            'squared' => 'Kwadraty',
            'wide' => 'Szeroki',
            'strikethrough' => 'Przekreślenie',
            'underline' => 'Podkreślenie',
            'upside_down' => 'Do góry nogami',
            'copy' => 'Kopiuj',
            'copied' => 'Skopiowano!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Generator favicon',
        'title' => 'Generator favicon - utwórz favicon.ico i ikony aplikacji z obrazu',
        'description' => 'Zamień logo lub zdjęcie w plik favicon.ico i wszystkie rozmiary ikon potrzebne stronie, razem z kodem HTML do ich dodania.',
        'faq' => [
            [
                'question' => 'Co zawiera pobrany plik?',
                'answer' => 'Archiwum ZIP z plikiem favicon.ico (16, 32 i 48 pikseli), ikonami PNG od 16 do 512 pikseli, ikoną Apple touch, plikiem manifestu i kodem HTML.',
            ],
            [
                'question' => 'Od jakiego obrazu zacząć?',
                'answer' => 'Od kwadratowego obrazu o wymiarach co najmniej 512 × 512 pikseli i prostym kształcie. Drobne szczegóły i długi tekst znikają przy 16 pikselach.',
            ],
            [
                'question' => 'Dlaczego nadal widzę starą favicon?',
                'answer' => 'Przeglądarki przechowują favicony bardzo długo. Otwórz stronę w oknie prywatnym lub wyczyść pamięć podręczną, aby zobaczyć nową.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Nie udało się odczytać tego pliku jako obrazu',
            'small_image' => 'Ten obraz ma tylko :size pikseli. Większe ikony mogą być rozmyte, dlatego jeśli to możliwe, użyj obrazu co najmniej 512 × 512.',
            'html_heading' => 'Dodaj to wewnątrz <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Koło losujące',
        'title' => 'Koło losujące - zakręć kołem i wylosuj imię',
        'description' => 'Dodaj imiona lub opcje, zakręć kołem i pozwól mu wylosować jedną z nich. Do konkursów, zajęć w klasie, gier i podejmowania decyzji.',
        'faq' => [
            [
                'question' => 'Czy koło jest uczciwe?',
                'answer' => 'Tak. Każdy wpis ma takie same szanse w każdym losowaniu. Zwycięzca jest wybierany przez bezpieczny generator liczb losowych w przeglądarce, zanim koło zacznie się obracać.',
            ],
            [
                'question' => 'Czy mogę zwiększyć szanse jednego wpisu?',
                'answer' => 'Tak. Dodaj go w więcej niż jednej linii, a każda linia dostanie własny wycinek koła.',
            ],
            [
                'question' => 'Jak wylosować kilku różnych zwycięzców?',
                'answer' => 'Włącz opcję „Usuwaj zwycięzcę po każdym losowaniu”, aby nikt nie mógł wygrać dwa razy.',
            ],
        ],
        'labels' => [
            'entry' => 'Opcja :number',
            'entries' => 'Pozycje (jedna w wierszu)',
            'spin' => 'Zakręć',
            'winner' => 'Zwycięzca to',
            'history' => 'Poprzednie wyniki',
            'need_two' => 'Dodaj co najmniej dwie pozycje, aby zakręcić kołem.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Konwerter stref czasowych',
        'title' => 'Konwerter stref czasowych – porównaj czas na całym świecie',
        'description' => 'Przelicz datę i godzinę na inną strefę czasową i sprawdź, która godzina jest w największych miastach. Uwzględnia czas letni.',
        'faq' => [
            [
                'question' => 'Czy uwzględniany jest czas letni?',
                'answer' => 'Tak. Konwerter stosuje zasady obowiązujące w danym mieście w wybranym dniu, a nie dzisiaj.',
            ],
            [
                'question' => 'Co to jest UTC?',
                'answer' => 'Uniwersalny czas koordynowany – standard, względem którego wyznacza się wszystkie strefy czasowe. UTC+7 oznacza 7 godzin do przodu względem niego.',
            ],
            [
                'question' => 'Nie ma mojego miasta na liście. Co wybrać?',
                'answer' => 'Wybierz miasto z tej samej strefy czasowej. W przypadku większości krajów dobrym wyborem jest stolica lub największe miasto.',
            ],
        ],
        'fields' => [
            'date' => 'Data',
            'time' => 'Godzina',
        ],
        'labels' => [
            'difference' => 'Różnica czasu',
            'ahead' => 'W mieście :city jest o :hours później',
            'behind' => 'W mieście :city jest o :hours wcześniej',
            'same_time' => 'Ta sama godzina',
            'skipped' => 'W tym momencie zegary są przesuwane do przodu, więc taka godzina nie istnieje w pierwszej strefie czasowej. Użyto najbliższej następnej prawidłowej godziny.',
            'date_required' => 'Podaj datę i godzinę',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Kalkulator VAT',
        'title' => 'Kalkulator VAT – dodaj lub odejmij VAT i GST',
        'description' => 'Dodaj VAT do ceny albo oblicz cenę netto i podatek z ceny, która już zawiera VAT. Działa z dowolną stawką, także GST i podatkiem od sprzedaży.',
        'faq' => [
            [
                'question' => 'Jak odjąć VAT od ceny?',
                'answer' => 'Podziel cenę przez 1 plus stawka. Przy 20% VAT: 120 ÷ 1,20 = 100, więc VAT wynosi 20.',
            ],
            [
                'question' => 'Dlaczego nie mogę po prostu odjąć 20% od sumy?',
                'answer' => 'Ponieważ VAT to 20% ceny netto, a nie sumy brutto. 20% ze 120 to 24, ale VAT w tej kwocie wynosi tylko 20.',
            ],
            [
                'question' => 'Jakiej stawki użyć?',
                'answer' => 'Stawki zależą od kraju i rodzaju produktu. Aktualną stawkę sprawdź w urzędzie skarbowym.',
            ],
        ],
        'fields' => [
            'price' => 'Cena',
            'vat_rate' => 'Stawka VAT',
        ],
        'labels' => [
            'net' => 'Cena bez VAT (netto)',
            'vat' => 'VAT',
            'gross' => 'Cena z VAT (brutto)',
            'price_required' => 'Podaj cenę',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Kalkulator wynagrodzeń w Wietnamie',
        'title' => 'Kalkulator wynagrodzenia brutto netto Wietnam 2027',
        'description' => 'Przelicz wietnamskie wynagrodzenie z brutto na netto lub z netto na brutto, uwzględniając stawki składek na 2027 rok, ulgi rodzinne i podatek dochodowy od osób fizycznych.',
        'faq' => [
            [
                'question' => 'Jak oblicza się wynagrodzenie netto w Wietnamie?',
                'answer' => 'Wynagrodzenie netto to wynagrodzenie brutto pomniejszone o obowiązkowe składki ubezpieczeniowe (10,5%) i podatek dochodowy od osób fizycznych. Podatek nalicza się od kwoty pozostałej po odliczeniu składek i ulg rodzinnych.',
            ],
            [
                'question' => 'Jakie są ulgi rodzinne?',
                'answer' => '15,5 mln VND miesięcznie na siebie i 6,2 mln VND na każdą zarejestrowaną osobę na utrzymaniu.',
            ],
            [
                'question' => 'Czym jest podstawa składek ubezpieczeniowych?',
                'answer' => 'Wynagrodzenie, które firma zgłasza do ubezpieczenia społecznego. Jeśli jest niższe niż Twoje wynagrodzenie brutto, wpisz je tutaj. Pozostaw 0, aby użyć pełnego wynagrodzenia.',
            ],
        ],
        'fields' => [
            'salary' => 'Miesięczne wynagrodzenie (VND)',
            'dependents' => 'Liczba osób na utrzymaniu',
            'insurance_salary' => 'Podstawa składek (VND, 0 = pełne wynagrodzenie)',
        ],
        'labels' => [
            'gross' => 'Wynagrodzenie brutto',
            'net' => 'Wynagrodzenie netto',
            'insurance' => 'Składki ubezpieczeniowe',
            'social' => 'Ubezpieczenie społeczne',
            'health' => 'Ubezpieczenie zdrowotne',
            'unemployment' => 'Ubezpieczenie od bezrobocia',
            'income' => 'Dochód przed opodatkowaniem',
            'personal_deduction' => 'Ulga osobista',
            'dependents_deduction' => 'Ulga na osoby na utrzymaniu',
            'taxable' => 'Dochód do opodatkowania',
            'tax' => 'Podatek dochodowy od osób fizycznych',
            'note' => 'Szacunkowe obliczenie dla rezydentów podatkowych z umową o pracę na 3 miesiące lub dłużej, według przepisów obowiązujących od 1 stycznia 2027 r. Nie uwzględnia dodatków zwolnionych z podatku.',
            'salary_required' => 'Wpisz wynagrodzenie',
            'salary_too_high' => 'To wynagrodzenie jest zbyt wysokie, aby je obliczyć',
            'insurance_too_high' => 'Podstawa składek jest zbyt wysoka dla tego wynagrodzenia',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Kalkulator napiwku',
        'title' => 'Kalkulator napiwku – podziel rachunek z napiwkiem',
        'description' => 'Oblicz napiwek od rachunku i sprawdź, ile płaci każda osoba przy podziale.',
        'faq' => [
            [
                'question' => 'Ile powinienem dać napiwku?',
                'answer' => 'To zależy od kraju. W Stanach Zjednoczonych w restauracjach zwykle jest to 15–20%, a w wielu innych krajach obsługa jest wliczona w cenę lub wystarczy niewielka kwota.',
            ],
            [
                'question' => 'Czy napiwek liczyć od kwoty przed podatkiem, czy po podatku?',
                'answer' => 'Można tak i tak. Tradycyjnie liczy się od kwoty przed podatkiem, co daje nieco niższy napiwek.',
            ],
            [
                'question' => 'Do czego służy zaokrąglanie w górę?',
                'answer' => 'Każda część jest zaokrąglana w górę do następnej pełnej kwoty, a różnica trafia do napiwku.',
            ],
        ],
        'fields' => [
            'bill' => 'Rachunek',
            'tip_percent' => 'Napiwek',
            'people' => 'Liczba osób',
        ],
        'labels' => [
            'per_person' => 'Każda osoba płaci',
            'tip' => 'Napiwek',
            'bill' => 'Rachunek',
            'total' => 'Razem z napiwkiem',
            'people' => 'Liczba osób',
            'tip_per_person' => 'Napiwek na osobę',
            'bill_required' => 'Wpisz kwotę rachunku',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Kalkulator GPA',
        'title' => 'Kalkulator GPA - średnia ocen według punktów ECTS i wag',
        'description' => 'Oblicz swoją średnią ocen na podstawie ocen literowych w skali 4.0 lub średnią ważoną ocen liczbowych w dowolnej skali.',
        'faq' => [
            [
                'question' => 'Jak oblicza się GPA?',
                'answer' => 'Pomnóż punkty za każdą ocenę przez liczbę punktów kredytowych przedmiotu, zsumuj wyniki i podziel przez łączną liczbę punktów kredytowych.',
            ],
            [
                'question' => 'Ile punktów jest warta każda litera?',
                'answer' => 'A to 4, B to 3, C to 2, D to 1, a F to 0. Plus dodaje 0,3, a minus odejmuje 0,3, ale A+ również liczy się jako 4.',
            ],
            [
                'question' => 'Czy mogę go użyć do ocen w skali 10, 20 lub 100?',
                'answer' => 'Tak. Wybierz oceny liczbowe i wpisz wszystkie oceny w tej samej skali. Wynik też będzie w tej skali.',
            ],
        ],
        'labels' => [
            'course' => 'Przedmiot',
            'credits' => 'Punkty kredytowe',
            'grade' => 'Ocena',
            'add' => 'Dodaj przedmiot',
            'remove' => 'Usuń przedmiot',
            'gpa' => 'GPA',
            'average' => 'Średnia',
            'total_credits' => 'Suma punktów kredytowych',
            'empty' => 'Wybierz ocenę z co najmniej jednego przedmiotu.',
        ],
    ],

    'online-timer' => [
        'name' => 'Minutnik online',
        'title' => 'Minutnik online, stoper i Pomodoro - bezpłatnie z dźwiękiem',
        'description' => 'Minutnik z odliczaniem i dźwiękiem, stoper z czasami okrążeń oraz timer Pomodoro do skupionej pracy - wszystko na jednej stronie.',
        'faq' => [
            [
                'question' => 'Czy minutnik działa, gdy jestem na innej karcie?',
                'answer' => 'Tak. Nadal odlicza i dzwoni, gdy korzystasz z innych kkart, a pozostały czas widać w tytule karty. Nie zamykaj karty i nie usypiaj komputera.',
            ],
            [
                'question' => 'Dlaczego nie słyszę dźwięku?',
                'answer' => 'Sprawdź, czy dźwięk jest włączony, karta nie jest wyciszona, a głośność podniesiona. Na telefonie wyłącz też tryb cichy.',
            ],
            [
                'question' => 'Czym jest technika Pomodoro?',
                'answer' => 'Pracujesz przez 25 minut, potem odpoczywasz 5. Po czterech sesjach robisz dłuższą, 15-minutową przerwę.',
            ],
        ],
        'labels' => [
            'hours' => 'Godziny',
            'minutes' => 'Minuty',
            'seconds' => 'Sekundy',
            'minutes_short' => 'min',
            'start' => 'Start',
            'pause' => 'Pauza',
            'lap' => 'Okrążenie',
            'skip' => 'Pomiń',
            'finished' => 'Czas minął!',
            'focus' => 'Skupienie',
            'short_break' => 'Krótka przerwa',
            'long_break' => 'Długa przerwa',
            'sessions' => 'Ukończone sesje',
            'lap_time' => 'Czas okrążenia',
            'total_time' => 'Całkowity czas',
        ],
    ],
];

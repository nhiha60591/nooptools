{{-- json-formatter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatowanie, walidacja i minifikacja JSON</h2>
<p>Wklej JSON z odpowiedzi API, wiersza logu lub pliku konfiguracyjnego, a otrzymasz go z wcięciami i w czytelnej postaci. Formatowanie sprawdza też, czy JSON jest poprawny, i wskazuje, gdzie występuje błąd.</p>

<h2>Co możesz zrobić z tym formaterem JSON?</h2>
<ul>
    <li>Formatować JSON z wcięciem 2 spacje, 4 spacje lub tabulatorem.</li>
    <li>Minifikować JSON do jednego wiersza, aby zaoszczędzić miejsce w żądaniach i na dysku.</li>
    <li>Sortować klucze obiektów alfabetycznie, co ułatwia porównywanie dwóch dokumentów.</li>
    <li>Szybko znaleźć błędy składni: komunikat podaje wiersz i kolumnę problemu.</li>
    <li>Otworzyć plik <code>.json</code> z komputera i pobrać wynik.</li>
</ul>

<h2>Jak sformatować JSON</h2>
<ol>
    <li>Wklej JSON do panelu Wejście lub kliknij Otwórz plik.</li>
    <li>Wybierz Formatuj lub Minifikuj oraz wybrane wcięcie.</li>
    <li>Włącz Sortuj klucze, jeśli chcesz, aby klucze były w porządku alfabetycznym.</li>
    <li>Skopiuj wynik lub pobierz go jako plik <code>.json</code>.</li>
</ol>

<h2>Najczęstsze błędy w JSON</h2>
<table>
    <thead><tr><th>Błąd</th><th>Rozwiązanie</th></tr></thead>
    <tbody>
        <tr><td>Przecinek na końcu: <code>[1, 2,]</code></td><td>Usuń przecinek po ostatnim elemencie.</td></tr>
        <tr><td>Pojedyncze cudzysłowy: <code>{'a': 1}</code></td><td>Używaj podwójnych cudzysłowów dla kluczy i tekstów.</td></tr>
        <tr><td>Klucze bez cudzysłowów: <code>{a: 1}</code></td><td>Umieść każdy klucz w podwójnych cudzysłowach.</td></tr>
        <tr><td>Komentarze: <code>// uwaga</code></td><td>Usuń je. JSON nie dopuszcza komentarzy.</td></tr>
    </tbody>
</table>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

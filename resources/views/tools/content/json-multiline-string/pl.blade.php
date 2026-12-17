{{-- json-multiline-string page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Wstaw tekst wieloliniowy do JSON</h2>
<p>Szablony, zapytania SQL, treści e-maili i prompty często trzeba umieścić w wartości JSON. JSON nie dopuszcza znaków nowego wiersza w ciągach znaków, więc muszą zostać zapisane z ukośnikiem odwrotnym (escape). Wklej tekst, a otrzymasz prawidłowy ciąg JSON.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Zapisać znaki nowego wiersza, tabulatory, cudzysłowy i ukośniki odwrotne.</li>
    <li>Wybrać, czy wynik ma być ujęty w cudzysłowy.</li>
    <li>Zamienić ciąg JSON z powrotem na czytelny tekst.</li>
    <li>Zachować dowolny język i emoji bez zmian.</li>
</ul>

<h2>Jak korzystać</h2>
<ol>
    <li>Wklej tekst do pola Wejście.</li>
    <li>Wybierz Koduj lub Dekoduj.</li>
    <li>Skopiuj wynik do swojego JSON.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

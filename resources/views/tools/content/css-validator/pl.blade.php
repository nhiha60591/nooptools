{{-- css-validator page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sprawdź swój CSS pod kątem błędów</h2>
<p>Literówka w nazwie właściwości albo błędna wartość powodują, że przeglądarka po cichu pomija daną linię. Ten walidator wypisuje każdy problem wraz z numerem linii, dzięki czemu możesz go naprawić, zanim trafi na serwer produkcyjny.</p>

<h2>Co sprawdza walidator CSS?</h2>
<ul>
    <li>Nieznane właściwości, na przykład <code>colr</code> zamiast <code>color</code>.</li>
    <li>Nieprawidłowe wartości, na przykład <code>width: 10 px</code> albo zbyt wiele wartości dla <code>margin</code>.</li>
    <li>Nieprawidłowe selektory oraz reguły bez selektora.</li>
    <li>Brakujące lub nadmiarowe nawiasy klamrowe oraz nieznane at-rules.</li>
    <li>Nowoczesny CSS: właściwości niestandardowe, zagnieżdżanie, <code>@layer</code>, <code>@container</code> i inne.</li>
</ul>

<h2>Jak sprawdzić CSS</h2>
<ol>
    <li>Wklej arkusz stylów do panelu wejściowego (Input) albo otwórz plik <code>.css</code>.</li>
    <li>Przeczytaj raport: każdy problem pokazuje numer linii.</li>
    <li>Popraw linie w edytorze i wklej kod ponownie, aby potwierdzić poprawność.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

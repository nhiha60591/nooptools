{{-- xml-formatter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatowanie i sprawdzanie XML</h2>
<p>Zamień jednowierszowy XML w czytelnie wcięte drzewo. Przydaje się przy odpowiedziach API, komunikatach SOAP, mapach witryny, kanałach RSS, układach Androida czy plikach Maven.</p>

<h2>Co możesz zrobić za pomocą tego formatera XML?</h2>
<ul>
    <li>Wcinać zagnieżdżone elementy o 2 spacje, 4 spacje lub tabulator.</li>
    <li>Zachować krótkie elementy, takie jak <code>&lt;name&gt;Ada&lt;/name&gt;</code>, w jednym wierszu.</li>
    <li>Zachować komentarze, sekcje CDATA i deklarację XML.</li>
    <li>Sprawdzić, czy XML jest poprawnie zbudowany. Błędy pokazują wiersz i kolumnę.</li>
    <li>Pobrać wynik jako plik <code>.xml</code>.</li>
</ul>

<h2>Jak sformatować XML</h2>
<ol>
    <li>Wklej XML do panelu Wejście lub kliknij Otwórz plik.</li>
    <li>Wybierz wcięcie.</li>
    <li>Skopiuj sformatowany XML lub pobierz go.</li>
</ol>

<h2>Poprawnie zbudowany XML w skrócie</h2>
<p>Poprawnie zbudowany XML ma dokładnie jeden element główny, zamyka każdy znacznik, zagnieżdża znaczniki bez nakładania się i ujmuje wartości atrybutów w cudzysłowy. Znaki <code>&lt;</code> i <code>&amp;</code> w tekście trzeba zapisać jako <code>&amp;lt;</code> i <code>&amp;amp;</code>.</p>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

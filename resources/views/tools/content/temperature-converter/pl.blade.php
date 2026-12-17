{{-- temperature-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Przelicz temperatury</h2>
<p>Sprawdź pogodę w innym kraju, ustaw piekarnik według zagranicznego przepisu albo pracuj w kelwinach na lekcji fizyki.</p>

<h2>Co możesz z nim zrobić?</h2>
<ul>
    <li>Obsługuje stopnie Celsjusza, Fahrenheita, Kelwina i Rankine'a, w tym wartości ujemne.</li>
    <li>Przelicz wiele wartości naraz, jedną w każdym wierszu.</li>
    <li>Dodaj jednostkę po liczbie, na przykład <code>300 K</code>, aby przeliczyć ten wiersz z tej jednostki.</li>
    <li>Wybierz <em>Wszystkie jednostki</em>, aby zobaczyć wartość we wszystkich jednostkach.</li>
</ul>

<h2>Jak z niego korzystać</h2>
<ol>
    <li>Wybierz jednostki, z których i na które chcesz przeliczyć.</li>
    <li>Wpisz wartości, każdą w osobnym wierszu.</li>
    <li>Skopiuj wynik albo użyj przycisku Zamień, aby przeliczyć w drugą stronę.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

{{-- speed-converter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Przelicz jednostki prędkości</h2>
<p>Przelicz limit prędkości z km/h na mile na godzinę, prędkość wiatru z węzłów na m/s albo tempo biegu do treningu.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Obsługuje m/s, km/h, mph, węzły, ft/s i Mach.</li>
    <li>Przeliczaj wiele wartości naraz, po jednej w każdym wierszu.</li>
    <li>Dodaj jednostkę po liczbie, np. <code>20 kn</code>, aby przeliczyć ten wiersz z tej jednostki.</li>
    <li>Wybierz <em>Wszystkie jednostki</em>, aby zobaczyć wartość we wszystkich jednostkach.</li>
</ul>

<h2>Jak korzystać?</h2>
<ol>
    <li>Wybierz jednostki źródłową i docelową.</li>
    <li>Wpisz wartości, po jednej w wierszu.</li>
    <li>Skopiuj wynik albo użyj przycisku Zamień, aby przeliczyć w drugą stronę.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

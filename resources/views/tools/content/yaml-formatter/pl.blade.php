{{-- yaml-formatter page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Uporządkowany YAML, któremu możesz zaufać</h2>
<p>YAML opiera się na wcięciach, więc jedna błędna spacja może zepsuć plik konfiguracyjny. To narzędzie sprawdza plik i zapisuje go ponownie z równymi wcięciami, bez zmieniania jakiejkolwiek wartości.</p>

<h2>Jak sformatować YAML</h2>
<ol>
    <li>Wklej swój YAML lub otwórz plik.</li>
    <li>Wybierz 2 lub 4 spacje.</li>
    <li>Włącz opcję <strong>Sortuj klucze</strong>, jeśli chcesz mieć klucze w kolejności alfabetycznej.</li>
    <li>Skopiuj lub pobierz wynik. Jeśli plik zawiera błąd, zobaczysz numer wiersza i kolumny.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

<h2>Częste błędy w YAML</h2>
<ul>
    <li>Używanie tabulatorów zamiast spacji</li>
    <li>Pominięcie spacji po dwukropku, jak w <code>name:Demo</code></li>
    <li>Zapisanie wersji, na przykład <code>1.10</code>, bez cudzysłowu, co wiele programów odczytuje jako liczbę 1,1</li>
</ul>

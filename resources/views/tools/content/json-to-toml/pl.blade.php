{{-- json-to-toml page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj JSON do TOML</h2>
<p>Masz dane w JSON, a potrzebujesz pliku konfiguracyjnego w TOML? Wklej je tutaj. Zagnieżdżone obiekty zamienią się w tabele TOML, a listy obiektów w tablice tabel.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Zamienić zagnieżdżone obiekty w <code>[tabele]</code>.</li>
    <li>Zamienić listy obiektów w <code>[[tablice tabel]]</code>.</li>
    <li>Pominąć wartości null, których TOML nie obsługuje.</li>
    <li>Pobrać wynik jako plik <code>.toml</code>.</li>
</ul>

<h2>Jak korzystać z narzędzia</h2>
<ol>
    <li>Wklej obiekt JSON do panelu Wejście.</li>
    <li>Sprawdź wynik w TOML.</li>
    <li>Skopiuj go lub pobierz.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

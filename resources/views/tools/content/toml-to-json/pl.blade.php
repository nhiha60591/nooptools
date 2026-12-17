{{-- toml-to-json page content (pl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konwertuj TOML do JSON</h2>
<p>Odczytaj konfigurację TOML w kodzie, który obsługuje tylko JSON, albo przejrzyj plik Cargo.toml lub pyproject.toml jako zwykłe dane. Wklej TOML i otrzymaj sformatowany JSON.</p>

<h2>Co możesz zrobić?</h2>
<ul>
    <li>Konwertować tabele, zagnieżdżone tabele i tablice tabel.</li>
    <li>Zamieniać daty i czasy TOML na ciągi znaków w formacie ISO 8601.</li>
    <li>Zobaczyć błędy wraz z numerem wiersza i kolumny.</li>
    <li>Wybrać wcięcia: 2 spacje, 4 spacje lub tabulatory dla JSON.</li>
</ul>

<h2>Jak korzystać?</h2>
<ol>
    <li>Wklej TOML do panelu Wejście albo otwórz plik <code>.toml</code>.</li>
    <li>Wybierz wcięcie.</li>
    <li>Skopiuj JSON lub pobierz go jako plik.</li>
</ol>

<h2>Przykład</h2>
<x-tool-example :tool="$tool" />

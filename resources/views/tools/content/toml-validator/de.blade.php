{{-- toml-validator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML-Konfigurationsdateien validieren</h2>
<p>TOML ist das Konfigurationsformat hinter Cargo, pyproject.toml, Hugo und vielen anderen Tools. Ein fehlendes Anführungszeichen oder ein doppelter Schlüssel kann einen Build stoppen. Füge deine Datei hier ein und finde das Problem im Handumdrehen.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Die Syntax gegen TOML 1.0 prüfen.</li>
    <li>Die genaue Zeile und Spalte des ersten Fehlers sehen.</li>
    <li>Doppelte Schlüssel, ungültige Datumsangaben und nicht geschlossene Strings oder Arrays aufspüren.</li>
    <li>Bei gültiger Datei die Anzahl der Tabellen und Schlüssel erhalten.</li>
</ul>

<h2>So funktioniert’s</h2>
<ol>
    <li>Füge TOML in das Eingabefeld ein oder öffne eine <code>.toml</code>-Datei.</li>
    <li>Lies das Ergebnis: gültig oder der Fehler mit Zeile und Spalte.</li>
    <li>Korrigiere die Zeile und prüfe erneut.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

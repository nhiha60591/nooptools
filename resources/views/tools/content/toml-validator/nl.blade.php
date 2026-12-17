{{-- toml-validator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML-bestanden valideren</h2>
<p>TOML is het configuratieformaat achter Cargo, pyproject.toml, Hugo en veel andere tools. Eén ontbrekend aanhalingsteken of een dubbele sleutel kan een build laten mislukken. Plak je bestand hier om het probleem snel te vinden.</p>

<h2>Wat kun je ermee doen?</h2>
<ul>
    <li>Syntaxis controleren volgens TOML 1.0.</li>
    <li>De exacte regel en kolom van de eerste fout zien.</li>
    <li>Dubbele sleutels, ongeldige datums en niet-afgesloten strings of arrays opsporen.</li>
    <li>Een aantal tabellen en sleutels zien wanneer het bestand geldig is.</li>
</ul>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Plak TOML in het invoerveld, of open een <code>.toml</code>-bestand.</li>
    <li>Lees het resultaat: geldig, of de fout met regel en kolom.</li>
    <li>Corrigeer de regel en controleer opnieuw.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

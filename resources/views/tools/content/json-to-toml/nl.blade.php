{{-- json-to-toml page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON naar TOML converteren</h2>
<p>Heb je een configuratiebestand in TOML nodig, maar staan je gegevens in JSON? Plak ze hier. Geneste objecten worden TOML-tabellen en lijsten met objecten worden arrays van tabellen.</p>

<h2>Wat kun je ermee doen?</h2>
<ul>
    <li>Geneste objecten omzetten naar <code>[tabellen]</code>.</li>
    <li>Lijsten met objecten omzetten naar <code>[[arrays van tabellen]]</code>.</li>
    <li>Null-waarden overslaan, omdat TOML die niet ondersteunt.</li>
    <li>Het resultaat downloaden als <code>.toml</code>-bestand.</li>
</ul>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Plak een JSON-object in het invoerveld.</li>
    <li>Controleer de TOML-uitvoer.</li>
    <li>Kopieer de uitvoer of download die.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

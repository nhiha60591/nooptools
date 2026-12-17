{{-- excel-to-html page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zet spreadsheetcellen om in een HTML-tabel</h2>
<p>Kopieer een bereik uit Excel, Google Spreadsheets of Numbers en plak het hier. Je krijgt een nette HTML-tabel die je kunt gebruiken op een pagina, in een e-mail of in een CMS, met een voorbeeld van hoe die eruitziet.</p>

<h2>Wat kun je met deze converter doen?</h2>
<ul>
    <li>Plak cellen rechtstreeks uit een spreadsheet (tabgescheiden) of gebruik CSV.</li>
    <li>Gebruik de eerste rij als kop met <code>&lt;th&gt;</code>-cellen, of schakel dit uit.</li>
    <li>Bewaar regeleindes binnen cellen als <code>&lt;br&gt;</code>.</li>
    <li>Krijg veilige uitvoer: speciale tekens worden ge-escaped.</li>
</ul>

<h2>Excel omzetten naar HTML</h2>
<ol>
    <li>Selecteer de cellen in je spreadsheet en kopieer ze.</li>
    <li>Plak ze in het invoerveld.</li>
    <li>Kies of de eerste rij een kop is.</li>
    <li>Kopieer de HTML of download deze als bestand.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

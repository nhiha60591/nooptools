{{-- json-formatter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON opmaken, valideren en minifiëren</h2>
<p>Plak JSON uit een API-respons, een logregel of een configuratiebestand en krijg het terug met inspringing, zodat het makkelijk leesbaar is. De formatter controleert ook of de JSON geldig is en laat zien waar het misgaat.</p>

<h2>Wat kun je met deze JSON-formatter doen?</h2>
<ul>
    <li>JSON opmaken met 2 spaties, 4 spaties of tabs.</li>
    <li>JSON minifiëren tot één regel om ruimte te besparen in requests en opslag.</li>
    <li>Objectsleutels alfabetisch sorteren, zodat twee documenten makkelijker te vergelijken zijn.</li>
    <li>Syntaxfouten snel vinden: de melding geeft de regel en kolom van het probleem.</li>
    <li>Een <code>.json</code>-bestand van je computer openen en het resultaat downloaden.</li>
</ul>

<h2>JSON opmaken in vier stappen</h2>
<ol>
    <li>Plak je JSON in het invoervenster, of klik op Bestand openen.</li>
    <li>Kies Opmaken of Minifiëren en de gewenste inspringing.</li>
    <li>Zet Sleutels sorteren aan als je de sleutels alfabetisch wilt hebben.</li>
    <li>Kopieer het resultaat of download het als <code>.json</code>-bestand.</li>
</ol>

<h2>Veelvoorkomende JSON-fouten</h2>
<table>
    <thead><tr><th>Fout</th><th>Oplossing</th></tr></thead>
    <tbody>
        <tr><td>Komma aan het einde: <code>[1, 2,]</code></td><td>Verwijder de komma na het laatste item.</td></tr>
        <tr><td>Enkele aanhalingstekens: <code>{'a': 1}</code></td><td>Gebruik dubbele aanhalingstekens voor sleutels en tekstwaarden.</td></tr>
        <tr><td>Sleutels zonder aanhalingstekens: <code>{a: 1}</code></td><td>Zet elke sleutel tussen dubbele aanhalingstekens.</td></tr>
        <tr><td>Commentaar: <code>// notitie</code></td><td>Verwijder het. JSON staat geen commentaar toe.</td></tr>
    </tbody>
</table>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

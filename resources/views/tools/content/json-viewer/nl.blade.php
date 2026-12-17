{{-- json-viewer page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Verken JSON als boomstructuur</h2>
<p>Lange API-responses en configuratiebestanden zijn lastig te lezen als ruwe tekst. Plak ze hier en blader door de gegevens als boomstructuur: open alleen de delen die je nodig hebt, zoek naar een sleutel of waarde en kopieer het exacte pad naar elk veld.</p>

<h2>Wat kun je met deze JSON Viewer doen?</h2>
<ul>
    <li>Objecten en arrays openen en sluiten, of alles in één keer uitklappen en inklappen.</li>
    <li>Zien hoeveel items elk object en elke array bevat, zoals <code>{4}</code> of <code>[3]</code>.</li>
    <li>Sleutels en waarden zoeken. Overeenkomsten worden gmarkeerd en de boom klapt open om ze te tonen.</li>
    <li>Klik op een rij om het pad te krijgen, zoals <code>$.employees.employee[0].firstName</code>, klaar om in code te gebruiken.</li>
    <li>Links in tekstwaarden openen met één klik.</li>
    <li>De opgemaakte JSON kopiëren of downloaden, desgewenst met gesorteerde sleutels.</li>
</ul>

<h2>JSON bekijken</h2>
<ol>
    <li>Plak je JSON in het invoervenster of klik op Bestand openen.</li>
    <li>Blader door de boom aan de rechterkant. Klik op de pijltjes om een knooppunt te openen of te sluiten.</li>
    <li>Typ in het zoekveld om een sleutel of waarde te vinden.</li>
    <li>Klik op een rij en gebruik Pad kopiëren om te kopiëren waar die in het document staat.</li>
</ol>

<h2>De boom lezen</h2>
<table>
    <thead><tr><th>Weergave</th><th>Betekenis</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Een object met 3 sleutels.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Een array met 2 items. Items worden genummerd vanaf 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Een tekenreeks.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Een getal, een booleaanse waarde en een lege waarde.</td></tr>
    </tbody>
</table>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

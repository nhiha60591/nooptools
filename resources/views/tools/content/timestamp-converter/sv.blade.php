{{-- timestamp-converter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera Unix-tidsstämplar och datum</h2>
<p>En Unix-tidsstämpel räknar antalet sekunder sedan 1 januari 1970 klockan 00:00 UTC. Loggar, databaser och API:er använder den eftersom den är kort och saknar tidszon. Det här verktyget omvandlar en tidsstämpel till ett läsbart datum, och ett datum tillbaka till en tidsstämpel.</p>

<h2>Vad kan du göra med konverteraren?</h2>
<ul>
    <li>Klistra in Unix-sekunder, Unix-millisekunder eller ett datum som <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Se tiden i sekunder, millisekunder, ISO 8601, UTC och din egen tidszon samtidigt.</li>
    <li>Se hur länge sedan, eller hur långt in i framtiden, tidpunkten ligger.</li>
</ul>

<h2>Så här konverterar du en tidsstämpel</h2>
<ol>
    <li>Klistra in en tidsstämpel eller ett datum i panelen Indata. Klicka på Exempel för att prova ett.</li>
    <li>Läs av varje format i panelen Utdata och kopiera det du behöver.</li>
</ol>

<h2>Tidsstämpelformat</h2>
<table>
    <thead><tr><th>Format</th><th>Exempel</th><th>Används av</th></tr></thead>
    <tbody>
        <tr><td>Unix-sekunder (10 siffror)</td><td><code>1767225600</code></td><td>De flesta databaser, PHP, Python, JWT</td></tr>
        <tr><td>Unix-millisekunder (13 siffror)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON-API:er</td></tr>
    </tbody>
</table>

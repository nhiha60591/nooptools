{{-- data-converter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera mellan JSON, YAML, XML och CSV</h2>
<p>Flytta data mellan format utan att skriva ett skript. Gör om ett JSON-svar från ett API till YAML för en konfigurationsfil, en CSV-export till JSON för din app eller ett XML-flöde till JSON som du kan arbeta med.</p>

<h2>Vad kan du göra med konverteraren?</h2>
<ul>
    <li>Konvertera åt vilket håll som helst mellan JSON, YAML, XML och CSV.</li>
    <li>Klicka på Byt för att göra utdatan till indata och vända riktningen.</li>
    <li>Få tal och true/false-värden från CSV och XML som riktiga tal och booleska värden i JSON och YAML.</li>
    <li>Se ett tydligt felmeddelande med radnummer när en CSV-fil är felaktigt formaterad.</li>
    <li>Ladda ner resultatet med rätt filändelse.</li>
</ul>

<h2>Så här konverterar du data</h2>
<ol>
    <li>Klistra in dina data i rutan Indata, eller klicka på Öppna fil.</li>
    <li>Välj formaten Från och Till.</li>
    <li>Kopiera resultatet eller ladda ner det.</li>
</ol>

<h2>Vilket format ska jag använda?</h2>
<table>
    <thead><tr><th>Format</th><th>Bäst för</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API:er och webbappar</td></tr>
        <tr><td>YAML</td><td>Konfigurationsfiler som människor redigerar, till exempel Docker Compose, Kubernetes och CI-pipelines</td></tr>
        <tr><td>XML</td><td>Äldre API:er, flöden och dokument med attribut</td></tr>
        <tr><td>CSV</td><td>Tabeller för kalkylprogram som Excel och Google Sheets</td></tr>
    </tbody>
</table>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

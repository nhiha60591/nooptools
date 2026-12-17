{{-- json-formatter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatera, validera och minifiera JSON</h2>
<p>Klistra in JSON från ett API-svar, en loggrad eller en konfigurationsfil, så får du tillbaka den indragen och lättläst. Formateraren kontrollerar också att JSON:en är giltig och visar var det går fel.</p>

<h2>Vad kan du göra med JSON-formateraren?</h2>
<ul>
    <li>Formatera JSON med indrag på 2 mellanslag, 4 mellanslag eller tabbar.</li>
    <li>Minifiera JSON till en enda rad för att spara plats i anrop och lagring.</li>
    <li>Sortera objektnycklar i alfabetisk ordning, vilket gör det enklare att jämföra två dokument.</li>
    <li>Hitta syntaxfel snabbt: felmeddelandet anger radet och kolumnen för problemet.</li>
    <li>Öppna en <code>.json</code>-fil från din dator och ladda ner resultatet.</li>
</ul>

<h2>Så formaterar du JSON</h2>
<ol>
    <li>Klistra in din JSON i rutan Indata, eller klicka på Öppna fil.</li>
    <li>Välj Formatera eller Minifiera, och det indrag du vill ha.</li>
    <li>Aktivera Sortera nycklar om du vill ha nycklarna i alfabetisk ordning.</li>
    <li>Kopiera resultatet eller ladda ner det som en <code>.json</code>-fil.</li>
</ol>

<h2>Vanliga JSON-fel</h2>
<table>
    <thead><tr><th>Fel</th><th>Lösning</th></tr></thead>
    <tbody>
        <tr><td>Kommatecken efter sista värdet: <code>[1, 2,]</code></td><td>Ta bort kommatecknet efter det sista värdet.</td></tr>
        <tr><td>Enkla citattecken: <code>{'a': 1}</code></td><td>Använd dubbla citattecken för nycklar och strängar.</td></tr>
        <tr><td>Nycklar utan citattecken: <code>{a: 1}</code></td><td>Sätt varje nyckel inom dubbla citattecken.</td></tr>
        <tr><td>Kommentarer: <code>// obs</code></td><td>Ta bort dem. JSON tillåter inte kommentarer.</td></tr>
    </tbody>
</table>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

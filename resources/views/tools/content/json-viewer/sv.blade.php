{{-- json-viewer page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Utforska JSON som ett träd</h2>
<p>Långa API-svar och konfigurationsfiler är svåra att läsa som rå text. Klistra in dem här och bläddra i datan som ett träd: öppna bara de delar du är intresserad av, sök efter en nyckel eller ett värde och kopiera den exakta sökvägen till valfritt fält.</p>

<h2>Vad kan du göra med JSON-visaren?</h2>
<ul>
    <li>Öppna och stäng objekt och arrayer, eller expandera och fäll ihop allt på en gång.</li>
    <li>Se hur många poster varje objekt och array innehåller, till exempel <code>{4}</code> eller <code>[3]</code>.</li>
    <li>Sök bland nycklar och värden. Träffarna markeras och trädet öppnas för att visa dem.</li>
    <li>Klicka på en rad för att få dess sökväg, som <code>$.employees.employee[0].firstName</code>, redo att användas i kod.</li>
    <li>Öppna länkar i strängvärden med ett klick.</li>
    <li>Kopiera eller ladda ner den formaterade JSON:en, med nycklarna sorterade om du vill.</li>
</ul>

<h2>Så här visar du JSON</h2>
<ol>
    <li>Klistra in din JSON i fönstret Indata, eller klicka på Öppna fil.</li>
    <li>Bläddra i trädet till höger. Klicka på pilarna för att öppna eller stänga en nod.</li>
    <li>Skriv i sökfältet för att hitta en nyckel eller ett värde.</li>
    <li>Klicka på en rad och använd Kopiera sökväg för att kopiera var den finns i dokumentet.</li>
</ol>

<h2>Så läser du trädet</h2>
<table>
    <thead><tr><th>Visas som</th><th>Betydelse</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Ett objekt med 3 nycklar.</td></tr>
        <tr><td><code>tags [2]</code></td><td>En array med 2 poster. Posterna är numrerade från 0.</td></tr>
        <tr><td><code>"text"</code></td><td>En sträng.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Ett tal, ett booleskt värde respektive ett tomt värde.</td></tr>
    </tbody>
</table>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

{{-- yaml-formatter page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Snygga till YAML du kan lita på</h2>
<p>YAML bygger på indrag, så ett enda felplacerat mellanslag kan förstöra en konfigurationsfil. Det här verktyget kontrollerar filen och skriver tillbaka den med jämna indrag, utan att ändra något värde.</p>

<h2>Så formaterar du YAML</h2>
<ol>
    <li>Klistra in din YAML eller öppna en fil.</li>
    <li>Välj 2 eller 4 mellanslag.</li>
    <li>Aktivera <strong>Sortera nycklar</strong> om du vill ha nycklarna i alfabetisk ordning.</li>
    <li>Kopiera eller ladda ned resultatet. Om filen innehåller ett fel visas rad och kolumn.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

<h2>Vanliga misstag i YAML</h2>
<ul>
    <li>Att använda tabbar i stället för mellanslag</li>
    <li>Att utelämna mellanslaget efter kolon, som i <code>name:Demo</code></li>
    <li>Att skriva ett versionsnummer som <code>1.10</code> utan citattecken, vilket många program tolkar som talet 1,1</li>
</ul>

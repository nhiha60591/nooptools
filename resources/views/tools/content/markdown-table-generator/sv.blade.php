{{-- markdown-table-generator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Skapa Markdown-tabeller från ett kalkylblad</h2>
<p>Det är långsamt och lätt att göra fel när man skriver Markdown-tabeller för hand. Kopiera celler från Excel eller Google Kalkylark, klistra in dem här och få en tabell som är jämnt justerad som vanlig text och visas korrekt på GitHub.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Klistra in celler från ett kalkylblad eller CSV.</li>
    <li>Fyll ut kolumner med mellanslag så att tabellen är läsbar som vanlig text.</li>
    <li>Justera kolumner till vänster, i mitten eller till höger.</li>
    <li>Escapa <code>|</code>-tecken i celler.</li>
</ul>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Kopiera celler från ditt kalkylblad och klistra in dem i indatarutan.</li>
    <li>Välj justering och om första raden är en rubrikrad.</li>
    <li>Kopiera Markdown-koden till din README, ditt ärende eller dina anteckningar.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

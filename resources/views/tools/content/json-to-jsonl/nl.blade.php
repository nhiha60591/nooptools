{{-- json-to-jsonl page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converteren tussen JSON en JSON Lines</h2>
<p>Veel tools, van BigQuery en Elasticsearch tot OpenAI fine-tuning, willen één JSON-record per regel. Zet een JSON-array om in JSONL, of zet JSONL terug om in een leesbare array.</p>

<h2>Wat kun je ermee doen?</h2>
<ul>
    <li>Zet een JSON-array om in JSONL, met één compact object per regel.</li>
    <li>Zet JSONL terug om in een mooi opgemaakte JSON-array.</li>
    <li>Vind de exacte regel met ongeldige JSON in een JSONL-bestand.</li>
    <li>Download het resultaat als <code>.jsonl</code> of <code>.json</code>.</li>
</ul>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Plak een JSON-array of JSONL in het invoerveld.</li>
    <li>Kies de richting, of druk op Wisselen.</li>
    <li>Kopieer of download het resultaat.</li>
</ol>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

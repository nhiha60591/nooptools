{{-- json-to-jsonl page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konvertera mellan JSON och JSON Lines</h2>
<p>Många verktyg, från BigQuery och Elasticsearch till finjustering av OpenAI, vill ha en JSON-post per rad. Gör om en JSON-array till JSONL, eller gör om JSONL tillbaka till en läsbar array.</p>

<h2>Vad kan du göra med verktyget?</h2>
<ul>
    <li>Gör om en JSON-array till JSONL, ett kompakt objekt per rad.</li>
    <li>Gör om JSONL tillbaka till en indragen JSON-array.</li>
    <li>Hitta den exakta raden med ogiltig JSON i en JSONL-fil.</li>
    <li>Ladda ner resultatet som <code>.jsonl</code> eller <code>.json</code>.</li>
</ul>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Klistra in en JSON-array eller JSONL i fönstret Indata.</li>
    <li>Välj riktning, eller tryck på Byt.</li>
    <li>Kopiera eller ladda ner resultatet.</li>
</ol>

<h2>Exempel</h2>
<x-tool-example :tool="$tool" />

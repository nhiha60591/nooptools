{{-- json-to-jsonl page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang JSON at JSON Lines</h2>
<p>Maraming tool, mula BigQuery at Elasticsearch hanggang OpenAI fine-tuning, ang nangangailangan ng isang JSON record bawat linya. I-convert ang JSON array sa JSONL, o i-convert ang JSONL pabalik sa madaling basahing array.</p>

<h2>Ano ang magagawa mo rito?</h2>
<ul>
    <li>I-convert ang JSON array sa JSONL, isang compact na object bawat linya.</li>
    <li>I-convert ang JSONL pabalik sa JSON array na maayos ang pagkaka-format.</li>
    <li>Hanapin ang eksaktong linya na may di-wastong JSON sa isang JSONL file.</li>
    <li>I-download ang resulta bilang <code>.jsonl</code> o <code>.json</code>.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang JSON array o JSONL sa Input pane.</li>
    <li>Piliin ang direksyon, o pindutin ang Swap.</li>
    <li>Kopyahin o i-download ang resulta.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

{{-- json-to-toml page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang JSON sa TOML</h2>
<p>Kailangan mo ng config file sa TOML pero nasa JSON ang datos? I-paste mo lang dito. Ang mga nested object ay nagiging TOML tables, at ang mga listahan ng object ay nagiging arrays of tables.</p>

<h2>Ano ang magagawa mo rito?</h2>
<ul>
    <li>I-convert ang mga nested object sa <code>[tables]</code>.</li>
    <li>I-convert ang mga listahan ng object sa <code>[[arrays of tables]]</code>.</li>
    <li>Nilalaktawan ang mga null value, dahil hindi ito sinusuportahan ng TOML.</li>
    <li>I-download ang resulta bilang <code>.toml</code> file.</li>
</ul>

<h2>Paano ito gamitin</h2>
<ol>
    <li>I-paste ang JSON object sa Input pane.</li>
    <li>Suriin ang TOML output.</li>
    <li>Kopyahin o i-download ito.</li>
</ol>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

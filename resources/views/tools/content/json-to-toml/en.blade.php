{{-- json-to-toml page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert JSON to TOML</h2>
<p>Need a config file in TOML but have the data in JSON? Paste it here. Nested objects become TOML tables and lists of objects become arrays of tables.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Turn nested objects into <code>[tables]</code>.</li>
    <li>Turn lists of objects into <code>[[arrays of tables]]</code>.</li>
    <li>Skip null values, which TOML does not support.</li>
    <li>Download the result as a <code>.toml</code> file.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste a JSON object into the Input pane.</li>
    <li>Check the TOML output.</li>
    <li>Copy it or download it.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

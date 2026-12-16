{{-- toml-to-json page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert TOML to JSON</h2>
<p>Read a TOML config from code that only speaks JSON, or inspect a Cargo.toml or pyproject.toml as plain data. Paste the TOML and get formatted JSON.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Convert tables, nested tables and arrays of tables.</li>
    <li>Turn TOML dates and times into ISO 8601 strings.</li>
    <li>See errors with the line and column.</li>
    <li>Choose 2 spaces, 4 spaces or tabs for the JSON.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste TOML into the Input pane, or open a <code>.toml</code> file.</li>
    <li>Choose the indent.</li>
    <li>Copy the JSON or download it.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

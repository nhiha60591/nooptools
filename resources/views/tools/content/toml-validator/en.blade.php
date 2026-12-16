{{-- toml-validator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Validate TOML config files</h2>
<p>TOML is the config format behind Cargo, pyproject.toml, Hugo and many other tools. One missing quote or duplicate key can stop a build. Paste your file here to find the problem fast.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Check syntax against TOML 1.0.</li>
    <li>See the exact line and column of the first error.</li>
    <li>Catch duplicate keys, bad dates and unclosed strings or arrays.</li>
    <li>Get a count of tables and keys when the file is valid.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste TOML into the Input pane, or open a <code>.toml</code> file.</li>
    <li>Read the result: valid, or the error with its line and column.</li>
    <li>Fix the line and check again.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

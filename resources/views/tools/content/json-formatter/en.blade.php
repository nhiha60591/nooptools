{{-- json-formatter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format, validate and minify JSON</h2>
<p>Paste JSON from an API response, a log line or a config file and get it back indented and easy to read. The formatter also checks that the JSON is valid and tells you where it breaks.</p>

<h2>What can you do with this JSON formatter?</h2>
<ul>
    <li>Pretty-print JSON with 2 spaces, 4 spaces or tabs.</li>
    <li>Minify JSON into a single line to save space in requests and storage.</li>
    <li>Sort object keys alphabetically, which makes two documents easier to compare.</li>
    <li>Find syntax errors fast: the message gives the line and column of the problem.</li>
    <li>Open a <code>.json</code> file from your computer and download the result.</li>
</ul>

<h2>How to format JSON</h2>
<ol>
    <li>Paste your JSON into the Input pane, or click Open file.</li>
    <li>Choose Format or Minify, and the indent you want.</li>
    <li>Turn on Sort keys if you want keys in alphabetical order.</li>
    <li>Copy the result or download it as a <code>.json</code> file.</li>
</ol>

<h2>Common JSON errors</h2>
<table>
    <thead><tr><th>Error</th><th>Fix</th></tr></thead>
    <tbody>
        <tr><td>Trailing comma: <code>[1, 2,]</code></td><td>Remove the comma after the last item.</td></tr>
        <tr><td>Single quotes: <code>{'a': 1}</code></td><td>Use double quotes for keys and strings.</td></tr>
        <tr><td>Unquoted keys: <code>{a: 1}</code></td><td>Put every key in double quotes.</td></tr>
        <tr><td>Comments: <code>// note</code></td><td>Remove them. JSON does not allow comments.</td></tr>
    </tbody>
</table>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

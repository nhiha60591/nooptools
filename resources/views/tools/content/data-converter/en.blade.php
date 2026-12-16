{{-- data-converter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert between JSON, YAML, XML and CSV</h2>
<p>Move data between formats without writing a script. Turn a JSON API response into YAML for a config file, a CSV export into JSON for your app, or an XML feed into JSON you can work with.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Convert in any direction between JSON, YAML, XML and CSV.</li>
    <li>Click Swap to turn the output back into the input and reverse the direction.</li>
    <li>Get numbers and true/false values from CSV and XML as real numbers and booleans in JSON and YAML.</li>
    <li>See a clear error with the row number when a CSV file is malformed.</li>
    <li>Download the result with the right extension.</li>
</ul>

<h2>How to convert data</h2>
<ol>
    <li>Paste your data into the Input pane, or click Open file.</li>
    <li>Choose the From and To formats.</li>
    <li>Copy the result or download it.</li>
</ol>

<h2>Which format should I use?</h2>
<table>
    <thead><tr><th>Format</th><th>Best for</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs and web apps</td></tr>
        <tr><td>YAML</td><td>Config files people edit, such as Docker Compose, Kubernetes and CI pipelines</td></tr>
        <tr><td>XML</td><td>Older APIs, feeds and documents with attributes</td></tr>
        <tr><td>CSV</td><td>Tables for spreadsheets such as Excel and Google Sheets</td></tr>
    </tbody>
</table>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

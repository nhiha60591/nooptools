{{-- json-viewer page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explore JSON as a tree</h2>
<p>Long API responses and config files are hard to read as raw text. Paste them here and browse the data as a tree: open only the parts you care about, search for a key or value, and copy the exact path to any field.</p>

<h2>What can you do with this JSON viewer?</h2>
<ul>
    <li>Open and close objects and arrays, or expand and collapse everything at once.</li>
    <li>See how many items each object and array holds, such as <code>{4}</code> or <code>[3]</code>.</li>
    <li>Search keys and values. Matches are highlighted and the tree opens to show them.</li>
    <li>Click a row to get its path, like <code>$.employees.employee[0].firstName</code>, ready to use in code.</li>
    <li>Open links in string values with one click.</li>
    <li>Copy or download the formatted JSON, with keys sorted if you like.</li>
</ul>

<h2>How to view JSON</h2>
<ol>
    <li>Paste your JSON into the Input pane, or click Open file.</li>
    <li>Browse the tree on the right. Click the arrows to open or close a node.</li>
    <li>Type in the search box to find a key or value.</li>
    <li>Click a row and use Copy path to copy where it lives in the document.</li>
</ol>

<h2>Reading the tree</h2>
<table>
    <thead><tr><th>Shown as</th><th>Meaning</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>An object with 3 keys.</td></tr>
        <tr><td><code>tags [2]</code></td><td>An array with 2 items. Items are numbered from 0.</td></tr>
        <tr><td><code>"text"</code></td><td>A string.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>A number, a boolean and an empty value.</td></tr>
    </tbody>
</table>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

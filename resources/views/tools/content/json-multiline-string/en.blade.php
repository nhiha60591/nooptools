{{-- json-multiline-string page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Put multi-line text inside JSON</h2>
<p>Templates, SQL queries, email bodies and prompts often need to go inside a JSON value. JSON does not allow line breaks in strings, so they must be escaped. Paste the text and get a valid JSON string.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Escape line breaks, tabs, quotes and backslashes.</li>
    <li>Choose whether to wrap the result in quotes.</li>
    <li>Decode a JSON string back to readable text.</li>
    <li>Keep any language and emoji as they are.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste your text into the Input pane.</li>
    <li>Choose Encode or Decode.</li>
    <li>Copy the result into your JSON.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

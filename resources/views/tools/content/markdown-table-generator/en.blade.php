{{-- markdown-table-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Make Markdown tables from a spreadsheet</h2>
<p>Writing Markdown tables by hand is slow and easy to get wrong. Copy cells from Excel or Google Sheets, paste them here and get a table that lines up in plain text and renders on GitHub.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Paste spreadsheet cells or CSV.</li>
    <li>Pad columns so the table is readable as plain text.</li>
    <li>Align columns left, center or right.</li>
    <li>Escape <code>|</code> characters inside cells.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Copy cells from your spreadsheet and paste them into the Input pane.</li>
    <li>Choose the alignment and whether the first row is a header.</li>
    <li>Copy the Markdown into your README, issue or notes.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

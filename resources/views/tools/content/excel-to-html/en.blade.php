{{-- excel-to-html page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Turn spreadsheet cells into an HTML table</h2>
<p>Copy a range from Excel, Google Sheets or Numbers and paste it here. You get a clean HTML table you can drop into a page, an email or a CMS, with a preview of how it looks.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Paste cells straight from a spreadsheet (tab-separated) or use CSV.</li>
    <li>Use the first row as a header with <code>&lt;th&gt;</code> cells, or turn it off.</li>
    <li>Keep line breaks inside cells as <code>&lt;br&gt;</code>.</li>
    <li>Get safe output: special characters are escaped.</li>
</ul>

<h2>How to convert Excel to HTML</h2>
<ol>
    <li>Select the cells in your spreadsheet and copy them.</li>
    <li>Paste them into the Input pane.</li>
    <li>Choose whether the first row is a header.</li>
    <li>Copy the HTML or download it as a file.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

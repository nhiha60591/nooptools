{{-- latex-table-generator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Make LaTeX tables from a spreadsheet</h2>
<p>Typing a LaTeX tabular by hand means counting ampersands and escaping symbols. Paste your results from Excel, Google Sheets or a CSV file and get a table ready for your paper or thesis.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Build a complete <code>table</code> and <code>tabular</code> environment.</li>
    <li>Escape <code>&amp;</code>, <code>%</code>, <code>$</code>, <code>#</code>, <code>_</code> and other special characters.</li>
    <li>Bold the header row and add borders, or keep it minimal.</li>
    <li>Align columns left, center or right.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Copy cells from your spreadsheet and paste them into the Input pane.</li>
    <li>Choose alignment, header and borders.</li>
    <li>Copy the LaTeX into your document and edit the caption.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

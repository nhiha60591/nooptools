{{-- text-diff page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Find what changed between two texts</h2>
<p>Compare two versions of a contract, an article, a list or a piece of code. Added and removed lines are colored, and the exact words that changed stand out.</p>

<h2>How to compare two texts</h2>
<ol>
    <li>Paste the first version into <strong>Original text</strong>.</li>
    <li>Paste the second version into <strong>Changed text</strong>.</li>
    <li>Turn on <strong>Ignore case</strong> or <strong>Ignore spaces</strong> to hide small differences.</li>
    <li>Read the result, or download it as a .diff file.</li>
</ol>

<h2>How to read the result</h2>
<table>
    <thead>
        <tr><th>Mark</th><th>Meaning</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>The line is only in the original text</td></tr>
        <tr><td><code>+</code></td><td>The line is only in the changed text</td></tr>
        <tr><td>No mark</td><td>The line is in both</td></tr>
    </tbody>
</table>
<p>A line that was edited appears twice: once as removed and once as added. The numbers on the left are its line numbers in each text.</p>

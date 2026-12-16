{{-- javascript-validator page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Check JavaScript syntax</h2>
<p>A missing bracket or comma can break a whole page. Paste a script, a snippet from a ticket or a config file written in JavaScript, and see the exact place the syntax goes wrong.</p>

<h2>What can you do with it?</h2>
<ul>
    <li>Check modern JavaScript, including classes, async/await, optional chaining and modules.</li>
    <li>Auto-detect modules (import/export) or choose Module or Script yourself.</li>
    <li>See the line, column and a pointer to the error.</li>
    <li>Stay safe: the code is parsed, never executed.</li>
</ul>

<h2>How to use it</h2>
<ol>
    <li>Paste JavaScript into the Input pane, or open a <code>.js</code> file.</li>
    <li>Leave Source type on Auto, or pick Module or Script.</li>
    <li>Fix the reported line and check again.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

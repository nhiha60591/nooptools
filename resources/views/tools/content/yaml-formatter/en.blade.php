{{-- yaml-formatter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tidy YAML you can trust</h2>
<p>YAML depends on indentation, so one wrong space can break a configuration file. This tool checks the file and writes it back with even indentation, without changing any value.</p>

<h2>How to format YAML</h2>
<ol>
    <li>Paste your YAML or open a file.</li>
    <li>Choose 2 or 4 spaces.</li>
    <li>Turn on <strong>Sort keys</strong> if you want the keys in alphabetical order.</li>
    <li>Copy or download the result. If the file has an error, you will see its line and column.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

<h2>Common YAML mistakes</h2>
<ul>
    <li>Using tabs instead of spaces</li>
    <li>Leaving out the space after a colon, as in <code>name:Demo</code></li>
    <li>Writing a version such as <code>1.10</code> without quotes, which many programs read as the number 1.1</li>
</ul>

{{-- code-minifier page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Smaller files, faster pages</h2>
<p>Comments and indentation help people read code, but browsers do not need them. Taking them out makes files smaller, so there is less to download.</p>

<h2>How to minify code</h2>
<ol>
    <li>Choose HTML, CSS or JavaScript.</li>
    <li>Paste your code or open a file.</li>
    <li>Copy or download the result. The sizes are shown under each pane.</li>
</ol>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

<h2>What is kept</h2>
<ul>
    <li>Text inside <code>&lt;pre&gt;</code> and <code>&lt;textarea&gt;</code>, where spaces are visible</li>
    <li>License comments that start with <code>/*!</code></li>
    <li>Styles and scripts inside an HTML page, which are minified too</li>
</ul>

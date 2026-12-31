{{-- html-entities page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Show code and symbols safely in HTML</h2>
<p>Use this tool to put a code sample in a blog post, or to clean up text full of codes such as <code>&amp;amp;</code> and <code>&amp;#39;</code>.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

<h2>Common entities</h2>
<table>
    <thead>
        <tr><th>Character</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Non-breaking space</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Do you need to encode accents?</h2>
<p>Not on a normal page. If it is saved as UTF-8, letters such as é show correctly as they are. Encode them only for old systems or emails that break them.</p>

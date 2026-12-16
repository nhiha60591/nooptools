{{-- markdown-to-html page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert Markdown to HTML</h2>
<p>Write in Markdown and get clean HTML to paste into a CMS, an email template or a web page. A live preview shows how the result will look as you type.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Convert GitHub-flavored Markdown: headings, lists, links, images, tables, task lists and fenced code blocks.</li>
    <li>See a live preview of the rendered HTML under the editor.</li>
    <li>Open a <code>.md</code> file and download the result as an <code>.html</code> file.</li>
</ul>

<h2>How to convert Markdown to HTML</h2>
<ol>
    <li>Type or paste Markdown into the Input pane, or click Open file.</li>
    <li>Check the result in the Preview.</li>
    <li>Copy the HTML or download it.</li>
</ol>

<h2>Markdown cheat sheet</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Need the other direction? Use the <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML to Markdown converter</a>.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

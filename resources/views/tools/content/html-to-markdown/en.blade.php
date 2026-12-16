{{-- HTML to Markdown page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convert HTML to Markdown</h2>
<p>This converter turns HTML into readable Markdown. Paste a web page, an email template or a CMS export and get Markdown you can drop into a README, a static site generator like Hugo or Jekyll, a wiki or a documentation site.</p>

<h2>What can you do with this converter?</h2>
<ul>
    <li>Convert headings, paragraphs, bold, italic, links, images, quotes and code blocks.</li>
    <li>Keep nested bulleted and numbered lists, with the correct indentation.</li>
    <li>Choose CommonMark or GitHub Flavored Markdown (GFM). GFM adds tables, strikethrough and task lists.</li>
    <li>Open an .html file from your computer, then copy the result or download it as a .md file.</li>
    <li>Use it on Windows, macOS, Linux, Android and iOS in any modern browser.</li>
</ul>

<h2>How to convert HTML to Markdown</h2>
<ol>
    <li>Paste your HTML into the Input pane, or click Open file to load an .html file.</li>
    <li>Pick a Markdown flavor: GitHub Flavored for tables and task lists, CommonMark for the strict standard.</li>
    <li>The Markdown appears in the Output pane as you type.</li>
    <li>Click Copy to copy it, or Download to save it as a .md file.</li>
</ol>

<h2>How does it work?</h2>
<p>Your HTML is parsed by your browser's own HTML parser, the same one that displays web pages, so even messy or incomplete markup is read the way a browser would read it. Scripts, styles and forms are ignored, and nothing is ever run or downloaded.</p>
<p>The conversion happens entirely on your device. Your HTML is never uploaded to our servers.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

{{-- xml-formatter page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format and validate XML</h2>
<p>Turn a single line of XML into a neatly indented tree. Use it for API responses, SOAP messages, sitemaps, RSS feeds, Android layouts or Maven files.</p>

<h2>What can you do with this XML formatter?</h2>
<ul>
    <li>Indent nested elements with 2 spaces, 4 spaces or tabs.</li>
    <li>Keep short elements such as <code>&lt;name&gt;Ada&lt;/name&gt;</code> on one line.</li>
    <li>Keep comments, CDATA sections and the XML declaration.</li>
    <li>Check that the XML is well formed. Errors show the line and column.</li>
    <li>Download the result as an <code>.xml</code> file.</li>
</ul>

<h2>How to format XML</h2>
<ol>
    <li>Paste your XML into the Input pane, or click Open file.</li>
    <li>Choose the indent.</li>
    <li>Copy the formatted XML or download it.</li>
</ol>

<h2>Well-formed XML in short</h2>
<p>Well-formed XML has exactly one root element, closes every tag, nests tags without overlapping, and puts attribute values in quotes. The characters <code>&lt;</code> and <code>&amp;</code> must be written as <code>&amp;lt;</code> and <code>&amp;amp;</code> inside text.</p>

<h2>Example</h2>
<x-tool-example :tool="$tool" />

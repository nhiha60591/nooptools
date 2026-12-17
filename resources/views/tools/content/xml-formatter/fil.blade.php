{{-- xml-formatter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-format at i-validate ang XML</h2>
<p>I-convert ang isang linyang XML bilang maayos na may indentation na puno. Gamitin ito para sa API response, SOAP message, sitemap, RSS feed, Android layout o Maven file.</p>

<h2>Ano ang magagawa mo gamit ang XML formatter na ito?</h2>
<ul>
    <li>I-indent ang mga nested element gamit ang 2 space, 4 space o tab.</li>
    <li>Panatilihin sa iisang linya ang maikling element gaya ng <code>&lt;name&gt;Ada&lt;/name&gt;</code>.</li>
    <li>Panatilihin ang mga comment, CDATA section at XML declaration.</li>
    <li>Suriin kung well formed ang XML. Ipinapakita ng mga error ang linya at column.</li>
    <li>I-download ang resulta bilang <code>.xml</code> file.</li>
</ul>

<h2>Paano i-format ang XML</h2>
<ol>
    <li>I-paste ang iyong XML sa Input pane, o i-click ang Open file.</li>
    <li>Piliin ang indent.</li>
    <li>Kopyahin ang na-format na XML o i-download ito.</li>
</ol>

<h2>Maikling paliwanag sa well-formed na XML</h2>
<p>Ang well-formed na XML ay may eksaktong isang root element, sarado ang bawat tag, magkakasunod ang pagkakanest ng mga tag nang walang nagsasapawan, at nasa loob ng quotes ang mga attribute value. Ang mga karakter na <code>&lt;</code> at <code>&amp;</code> ay dapat isulat bilang <code>&amp;lt;</code> at <code>&amp;amp;</code> sa loob ng text.</p>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

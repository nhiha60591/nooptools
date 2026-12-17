{{-- json-formatter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-format, i-validate at i-minify ang JSON</h2>
<p>I-paste ang JSON mula sa API response, log line o config file at ibabalik ito na may tamang indent at madaling basahin. Chine-check din ng formatter kung wasto ang JSON at sinasabi kung saan ito nasisira.</p>

<h2>Ano ang magagawa mo gamit ang JSON formatter na ito?</h2>
<ul>
    <li>I-pretty-print ang JSON na may 2 space, 4 space o tab.</li>
    <li>I-minify ang JSON sa iisang linya para makatipid ng espasyo sa mga request at storage.</li>
    <li>I-sort ang mga object key ayon sa alpabeto, na nagpapadali sa pagkukumpara ng dalawang dokumento.</li>
    <li>Mabilis na hanapin ang syntax error: ipinapakita ng mensahe ang linya at column ng problema.</li>
    <li>Magbukas ng <code>.json</code> file mula sa iyong computer at i-download ang resulta.</li>
</ul>

<h2>Paano i-format ang JSON</h2>
<ol>
    <li>I-paste ang iyong JSON sa Input pane, o i-click ang Open file.</li>
    <li>Piliin ang Format o Minify, at ang indent na gusto mo.</li>
    <li>I-on ang Sort keys kung gusto mong nasa alphabetical order ang mga key.</li>
    <li>Kopyahin ang resulta o i-download ito bilang <code>.json</code> file.</li>
</ol>

<h2>Mga karaniwang error sa JSON</h2>
<table>
    <thead><tr><th>Error</th><th>Ayos</th></tr></thead>
    <tbody>
        <tr><td>Trailing comma: <code>[1, 2,]</code></td><td>Alisin ang comma sa dulo ng huling item.</td></tr>
        <tr><td>Single quotes: <code>{'a': 1}</code></td><td>Gumamit ng double quotes para sa mga key at string.</td></tr>
        <tr><td>Unquoted keys: <code>{a: 1}</code></td><td>Ilagay ang bawat key sa double quotes.</td></tr>
        <tr><td>Comments: <code>// note</code></td><td>Alisin ang mga ito. Hindi pinapayagan ng JSON ang comments.</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

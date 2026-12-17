{{-- data-converter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang data sa pagitan ng JSON, YAML, XML at CSV</h2>
<p>Ilipat ang data sa pagitan ng mga format nang hindi na kailangang magsulat ng script. Gawing YAML ang JSON API response para sa config file, gawing JSON ang CSV export para magamit sa iyong app, o gawing JSON ang XML feed na madali mong magagamit.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-convert sa anumang direksyon sa pagitan ng JSON, YAML, XML at CSV.</li>
    <li>I-click ang Swap para gawing input ang output at baligtarin ang direksyon.</li>
    <li>Makukuha bilang totoong numero at true/false na value sa JSON at YAML ang mga numero at true/false mula sa CSV at XML.</li>
    <li>Makakakita ka ng malinaw na error na may row number kapag may sira ang CSV file.</li>
    <li>I-download ang resulta na may tamang extension.</li>
</ul>

<h2>Paano i-convert ang data</h2>
<ol>
    <li>I-paste ang iyong data sa Input pane, o i-click ang Open file.</li>
    <li>Piliin ang From at To na format.</li>
    <li>Kopyahin ang resulta o i-download ito.</li>
</ol>

<h2>Aling format ang dapat kong gamitin?</h2>
<table>
    <thead><tr><th>Format</th><th>Pinakamainam para sa</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>Mga API at web app</td></tr>
        <tr><td>YAML</td><td>Mga config file na madalas i-edit ng tao, gaya ng Docker Compose, Kubernetes at CI pipeline</td></tr>
        <tr><td>XML</td><td>Mga lumang API, feed at dokumentong may attribute</td></tr>
        <tr><td>CSV</td><td>Mga talahanayan para sa spreadsheet gaya ng Excel at Google Sheets</td></tr>
    </tbody>
</table>

<h2>Halimbawa</h2>
<x-tool-example :tool="$tool" />

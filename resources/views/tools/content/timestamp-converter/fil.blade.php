{{-- timestamp-converter page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>I-convert ang Unix timestamp at petsa</h2>
<p>Binibilang ng Unix timestamp ang mga segundo mula 1 Enero 1970 nang 00:00 UTC. Ginagamit ito ng mga log, database at API dahil maikli ito at walang time zone. Ginagawa ng tool na ito ang timestamp na nababasang petsa, at ang petsa naman pabalik na timestamp.</p>

<h2>Ano ang magagawa mo sa converter na ito?</h2>
<ul>
    <li>I-paste ang Unix segundo, Unix milliseconds, o petsa gaya ng <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Makita agad ang oras sa segundo, milliseconds, ISO 8601, UTC, at sa sarili mong time zone.</li>
    <li>Makita kung gaano na katagal ang nakalipas, o gaano pa katagal bago dumating ang sandaling iyon.</li>
</ul>

<h2>Paano i-convert ang timestamp</h2>
<ol>
    <li>I-paste ang timestamp o petsa sa Input pane. I-click ang Sample para subukan ang isa.</li>
    <li>Basahin ang bawat format sa Output pane, at kopyahin ang kailangan mo.</li>
</ol>

<h2>Mga format ng timestamp</h2>
<table>
    <thead><tr><th>Format</th><th>Halimbawa</th><th>Ginagamit ng</th></tr></thead>
    <tbody>
        <tr><td>Unix segundo (10 digit)</td><td><code>1767225600</code></td><td>Karamihan sa database, PHP, Python, JWT</td></tr>
        <tr><td>Unix milliseconds (13 digit)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON APIs</td></tr>
    </tbody>
</table>

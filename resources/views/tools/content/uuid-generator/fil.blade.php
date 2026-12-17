{{-- uuid-generator page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gumawa ng UUID at ULID</h2>
<p>Gumawa ng mga natatanging ID para sa mga row sa database, API resource, file at test data. Makakagawa ka ng hanggang 500 sa isang pagkakataon at makokopya mo ang mga ito bilang listahan, isa bawat linya.</p>

<h2>Ano ang magagawa ng generator na ito?</h2>
<ul>
    <li>Gumawa ng random na UUID v4, UUID v7 na may pagkakasunod-sunod ayon sa oras, o mga ULID value.</li>
    <li>Gumawa ng 1 hanggang 500 na ID sa isang pagkakataon, sa maliliit o malalaking titik.</li>
    <li>Kumuha ng mga ID mula sa secure random number generator ng iyong browser.</li>
</ul>

<h2>Paano gumawa ng UUID</h2>
<ol>
    <li>Piliin ang uri at kung ilan ang kailangan mo.</li>
    <li>I-click ang Generate para sa bagong batch.</li>
    <li>Kopyahin ang listahan o i-download ito bilang text file.</li>
</ol>

<h2>UUID v4, UUID v7 o ULID?</h2>
<table>
    <thead><tr><th>Uri</th><th>Halimbawa</th><th>Pinakamainam para sa</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Pangkalahatang gamit kung hindi mahalaga ang pagkakasunod-sunod</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Mga primary key sa database: ang mga bagong ID ay nasa hulihan ng mas lumang ID, kaya mabilis pa rin ang mga index</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Maiikli at maaayos na ID na madaling basahin at gamitin sa mga URL</td></tr>
    </tbody>
</table>

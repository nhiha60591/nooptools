{{-- toml-to-json page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește TOML în JSON</h2>
<p>Citești o configurație TOML dintr-un cod care înțelege doar JSON sau analizezi un Cargo.toml ori pyproject.toml ca date simple. Lipește TOML-ul și primești JSON formatat.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Convertești tabele, tabele imbricate și array-uri de tabele.</li>
    <li>Transformi datele și orele TOML în șiruri ISO 8601.</li>
    <li>Vezi erorile împreună cu rândul și coloana.</li>
    <li>Alegi 2 spații, 4 spații sau tab-uri pentru JSON.</li>
</ul>

<h2>Cum se folosește</h2>
<ol>
    <li>Lipește TOML în panoul de intrare sau deschide un fișier <code>.toml</code>.</li>
    <li>Alege indentarea.</li>
    <li>Copiază JSON-ul sau descarcă-l.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

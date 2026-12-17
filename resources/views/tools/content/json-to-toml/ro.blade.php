{{-- json-to-toml page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Convertește JSON în TOML</h2>
<p>Ai nevoie de un fișier de configurare în TOML, dar datele tale sunt în JSON? Lipește-le aici. Obiectele imbricate devin tabele TOML, iar listele de obiecte devin tablouri de tabele.</p>

<h2>Ce poți face cu acest instrument?</h2>
<ul>
    <li>Transformi obiectele imbricate în <code>[tabele]</code>.</li>
    <li>Transformi listele de obiecte în <code>[[tablouri de tabele]]</code>.</li>
    <li>Omiți valorile null, pe care TOML nu le acceptă.</li>
    <li>Descarci rezultatul ca fișier <code>.toml</code>.</li>
</ul>

<h2>Cum se utilizează</h2>
<ol>
    <li>Lipește un obiect JSON în panoul de intrare.</li>
    <li>Verifică rezultatul TOML.</li>
    <li>Copiază-l sau descarcă-l.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

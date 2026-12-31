{{-- code-minifier page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fișiere mai mici, pagini mai rapide</h2>
<p>Comentariile și indentarea îi ajută pe oameni să citească codul, dar browserele nu au nevoie de ele. Prin eliminarea lor, fișierele devin mai mici, deci e mai puțin de descărcat.</p>

<h2>Cum minifici codul</h2>
<ol>
    <li>Alege HTML, CSS sau JavaScript.</li>
    <li>Lipește codul sau deschide un fișier.</li>
    <li>Copiază sau descarcă rezultatul. Dimensiunile sunt afișate sub fiecare panou.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

<h2>Ce se păstrează</h2>
<ul>
    <li>Textul din <code>&lt;pre&gt;</code> și <code>&lt;textarea&gt;</code>, unde spațiile sunt vizibile</li>
    <li>Comentariile de licență care încep cu <code>/*!</code></li>
    <li>Stilurile și scripturile din interiorul unei pagini HTML, care sunt minificate și ele</li>
</ul>

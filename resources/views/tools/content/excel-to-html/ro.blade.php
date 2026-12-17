{{-- excel-to-html page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Transformă celulele dintr-o foaie de calcul într-un tabel HTML</h2>
<p>Copiază un interval din Excel, Google Sheets sau Numbers și lipește-l aici. Primești un tabel HTML curat, pe care îl poți introduce într-o pagină, un e-mail sau un CMS, cu previzualizare a aspectului.</p>

<h2>Ce poți face cu acest convertor?</h2>
<ul>
    <li>Lipește celule direct dintr-o foaie de calcul (separate prin tab) sau folosește CSV.</li>
    <li>Folosește primul rând ca antet, cu celule <code>&lt;th&gt;</code>, sau dezactivează această opțiune.</li>
    <li>Păstrează liniile noi din interiorul celulelor ca <code>&lt;br&gt;</code>.</li>
    <li>Obții un rezultat sigur: caracterele speciale sunt scăpate.</li>
</ul>

<h2>Cum convertești Excel în HTML</h2>
<ol>
    <li>Selectează celulele din foaia de calcul și copiază-le.</li>
    <li>Lipește-le în panoul Intrare.</li>
    <li>Alege dacă primul rând este antet.</li>
    <li>Copiază codul HTML sau descarcă-l ca fișier.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

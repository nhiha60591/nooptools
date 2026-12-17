{{-- json-viewer page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Explorează JSON ca arbore</h2>
<p>Răspunsurile API lungi și fișierele de configurare sunt greu de citit ca text brut. Lipește-le aici și răsfoiește datele ca pe un arbore: deschide doar părțile care te interesează, caută o cheie sau o valoare și copiază calea exactă către orice câmp.</p>

<h2>Ce poți face cu acest vizualizator JSON?</h2>
<ul>
    <li>Deschide și închide obiectele și tablourile sau extinde și restrânge totul dintr-o dată.</li>
    <li>Vezi câte elemente conține fiecare obiect și tablou, de exemplu <code>{4}</code> sau <code>[3]</code>.</li>
    <li>Caută chei și valori. Rezultatele sunt evidențiate, iar arborele se deschide ca să le arate.</li>
    <li>Fă clic pe un rând ca să obții calea lui, de exemplu <code>$.employees.employee[0].firstName</code>, gata de folosit în cod.</li>
    <li>Deschide linkurile din valorile de tip șir dintr-un singur clic.</li>
    <li>Copiază sau descarcă JSON-ul formatat, cu cheile sortate dacă dorești.</li>
</ul>

<h2>Cum vizualizezi JSON</h2>
<ol>
    <li>Lipește JSON-ul în panoul Intrare sau fă clic pe Deschide fișier.</li>
    <li>Răsfoiește arborele din dreapta. Fă clic pe săgeți ca să deschizi sau să închizi un nod.</li>
    <li>Scrie în câmpul de căutare ca să găsești o cheie sau o valoare.</li>
    <li>Fă clic pe un rând și folosește Copiază calea ca să copiezi locul unde se află în document.</li>
</ol>

<h2>Cum citești arborele</h2>
<table>
    <thead><tr><th>Afișat ca</th><th>Înseamnă</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Un obiect cu 3 chei.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Un tablou cu 2 elemente. Elementele sunt numerotate de la 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Un șir de caractere.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Un număr, o valoare booleană și o valoare goală.</td></tr>
    </tbody>
</table>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

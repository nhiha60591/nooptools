{{-- json-formatter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Formatează, validează și minimizează JSON</h2>
<p>Lipește JSON-ul dintr-un răspuns API, dintr-o linie de log sau dintr-un fișier de configurare și primești un text indentat și ușor de citit. Formatorul verifică și dacă JSON-ul este valid și îți arată unde se strică.</p>

<h2>Ce poți face cu acest formator JSON?</h2>
<ul>
    <li>Formatează JSON cu indentare de 2 spații, 4 spații sau tab-uri.</li>
    <li>Minimizează JSON pe o singură linie ca să economisești spațiu în cereri și în stocare.</li>
    <li>Sortează alfabetic cheile obiectelor, ceea ce face două documente mai ușor de comparat.</li>
    <li>Găsești rapid erorile de sintaxă: mesajul indică linia și coloana problemei.</li>
    <li>Deschide un fișier <code>.json</code> de pe calculator și descarcă rezultatul.</li>
</ul>

<h2>Cum formatezi JSON</h2>
<ol>
    <li>Lipește JSON-ul în panoul Intrare sau apasă Deschide fișier.</li>
    <li>Alege Formatează sau Minimizează, precum și indentarea dorită.</li>
    <li>Activează Sortează chei dacă vrei cheile în ordine alfabetică.</li>
    <li>Copiază rezultatul sau descarcă-l ca fișier <code>.json</code>.</li>
</ol>

<h2>Erori JSON frecvente</h2>
<table>
    <thead><tr><th>Eroare</th><th>Remediere</th></tr></thead>
    <tbody>
        <tr><td>Virgulă în plus la final: <code>[1, 2,]</code></td><td>Elimină virgula de după ultimul element.</td></tr>
        <tr><td>Ghilimele simple: <code>{'a': 1}</code></td><td>Folosește ghilimele duble pentru chei și șiruri de caractere.</td></tr>
        <tr><td>Chei fără ghilimele: <code>{a: 1}</code></td><td>Pune fiecare cheie între ghilimele duble.</td></tr>
        <tr><td>Comentarii: <code>// notă</code></td><td>Elimină-le. JSON nu permite comentarii.</td></tr>
    </tbody>
</table>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

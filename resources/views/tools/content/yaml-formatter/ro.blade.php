{{-- yaml-formatter page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>YAML ordonat, în care poți avea încredere</h2>
<p>YAML depinde de indentare, așa că un singur spațiu greșit poate strica un fișier de configurare. Acest instrument verifică fișierul și îl rescrie cu indentare uniformă, fără să modifice vreo valoare.</p>

<h2>Cum formatezi YAML</h2>
<ol>
    <li>Lipește YAML-ul sau deschide un fișier.</li>
    <li>Alege 2 sau 4 spații.</li>
    <li>Activează <strong>Sortează cheile</strong> dacă vrei cheile în ordine alfabetică.</li>
    <li>Copiază sau descarcă rezultatul. Dacă fișierul conține o eroare, vei vedea linia și coloana ei.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

<h2>Greșeli frecvente în YAML</h2>
<ul>
    <li>Folosirea tab-urilor în loc de spații</li>
    <li>Omiterea spațiului după două puncte, ca în <code>name:Demo</code></li>
    <li>Scrierea unei versiuni precum <code>1.10</code> fără ghilimele, pe care multe programe o citesc ca numărul 1.1</li>
</ul>

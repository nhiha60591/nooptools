{{-- javascript-validator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Verifică sintaxa JavaScript</h2>
<p>O paranteză sau o virgulă lipsă poate strica o pagină întreagă. Lipește un script, un fragment dintr-un tichet sau un fișier de configurare scris în JavaScript și vezi exact locul unde sintaxa greșește.</p>

<h2>Ce poți face cu el?</h2>
<ul>
    <li>Verifică JavaScript modern, inclusiv clase, async/await, optional chaining și module.</li>
    <li>Detectează automat modulele (import/export) sau alege singur Module ori Script.</li>
    <li>Vezi linia, coloana și un indicator către eroare.</li>
    <li>Rămâi în siguranță: codul este analizat, niciodată executat.</li>
</ul>

<h2>Cum îl folosești</h2>
<ol>
    <li>Lipește JavaScript în panoul Input sau deschide un fișier <code>.js</code>.</li>
    <li>Lasă Source type pe Auto sau alege Module ori Script.</li>
    <li>Corectează linia raportată și verifică din nou.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

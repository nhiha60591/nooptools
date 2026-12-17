{{-- css-validator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Verifică CSS-ul pentru erori</h2>
<p>O greșeală de scriere într-un nume de proprietate sau o valoare greșită face ca browserul să ignore în tăcere acea linie. Acest validator listează fiecare problemă cu numărul liniei, ca să o poți corecta înainte de a ajunge în producție.</p>

<h2>Ce verifică validatorul CSS?</h2>
<ul>
    <li>Proprietăți necunoscute, de exemplu <code>colr</code> în loc de <code>color</code>.</li>
    <li>Valori invalide, de exemplu <code>width: 10 px</code> sau prea multe valori pentru <code>margin</code>.</li>
    <li>Selectori invalizi și reguli fără selector.</li>
    <li>Acolade lipsă sau în plus și reguli at-rule necunoscute.</li>
    <li>CSS modern: proprietăți personalizate, nesting, <code>@layer</code>, <code>@container</code> și altele.</li>
</ul>

<h2>Cum validezi CSS-ul</h2>
<ol>
    <li>Lipește foaia de stiluri în panoul de intrare sau deschide un fișier <code>.css</code>.</li>
    <li>Citește raportul: fiecare problemă afișează numărul liniei.</li>
    <li>Corectează liniile în editorul tău și lipește din nou codul pentru a confirma.</li>
</ol>

<h2>Exemplu</h2>
<x-tool-example :tool="$tool" />

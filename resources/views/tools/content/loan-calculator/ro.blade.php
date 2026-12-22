{{-- loan-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cât costă de fapt un credit</h2>
<p>Introdu cât împrumuți, dobânda anuală și în cât timp trebuie să rambursezi creditul. Vei vedea rata lunară, dobânda totală, totalul plătit și momentul în care se încheie creditul. Adaugă o plată lunară suplimentară pentru a vedea cu cât timp mai devreme termini de plătit și cât economisești la dobândă.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Suma creditului</strong>.</li>
    <li>Introdu <strong>Dobânda anuală</strong> din oferta ta de credit.</li>
    <li>La <strong>Setări</strong>, alege dacă durata este în ani sau în luni, apoi introdu <strong>Durata creditului</strong>.</li>
    <li>Dacă dorești, introdu o <strong>Plată lunară suplimentară</strong>.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Dobânda lunară (r)</td><td>dobânda anuală ÷ 12</td></tr>
        <tr><td>Rata lunară</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total plătit</td><td>rata lunară × n</td></tr>
        <tr><td>Dobânda totală</td><td>total plătit − P</td></tr>
    </tbody>
</table>
<p>P este suma creditului, iar n numărul de rate lunare. Dacă faci plăți suplimentare, creditul se rambursează lună de lună: dobânda fiecărei luni se calculează la soldul rămas, iar restul ratei reduce soldul.</p>

<h2>Exemplu rezolvat</h2>
<p>Un credit de 20.000,00 cu o dobândă de 6,5% pe an, pe 5 ani, are o rată lunară de 391,32. În 60 de rate plătești 23.479,38, din care 3.479,38 reprezintă dobânda.</p>
<x-calculator-example :tool="$tool" />

<h2>Cum plătești mai puțină dobândă</h2>
<ul>
    <li><strong>Plătește în plus în fiecare lună.</strong> În exemplul de mai sus, 100,00 în plus pe lună încheie creditul cu 13 luni mai devreme și economisești 823,87 la dobândă.</li>
    <li><strong>Alege o durată mai scurtă.</strong> Rata lunară este mai mare, dar dobânda are mai puțin timp să se acumuleze.</li>
    <li><strong>Compară dobânzile.</strong> Chiar și o jumătate de punct procentual face o diferență reală la un credit mare sau pe termen lung.</li>
</ul>
<p>Verifică la creditor dacă plățile suplimentare merg la principal și dacă nu există comision de rambursare anticipată.</p>

{{-- mortgage-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Rata ta lunară completă pentru locuință</h2>
<p>Rata unui credit ipotecar înseamnă mai mult decât creditul în sine. Introdu prețul locuinței, avansul, rata dobânzii și durata creditului, apoi adaugă impozitul pe proprietate, asigurarea locuinței și cheltuielile de asociație pentru a vedea cât vei plăti de fapt în fiecare lună.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Prețul locuinței</strong> și <strong>Avansul</strong> ca procent din acesta.</li>
    <li>Introdu <strong>Rata anuală a dobânzii</strong> și <strong>Durata creditului</strong> în ani.</li>
    <li>Introdu <strong>Impozitul pe proprietate</strong> și <strong>Asigurarea locuinței</strong> pe an, precum și <strong>Taxa de asociație</strong> lunară, dacă există. Lasă-le la 0 pentru a vedea doar capitalul și dobânda.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Suma creditului (P)</td><td>prețul locuinței − avans</td></tr>
        <tr><td>Capital și dobândă</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Rata lunară</td><td>capital și dobândă + (impozit pe proprietate + asigurare) ÷ 12 + taxa de asociație</td></tr>
        <tr><td>Dobânda totală</td><td>capital și dobândă × n − P</td></tr>
    </tbody>
</table>
<p>r este rata lunară a dobânzii (rata anuală ÷ 12), iar n este numărul de rate lunare (ani × 12).</p>

<h2>Exemplu rezolvat</h2>
<p>O locuință de 400.000,00 cu un avans de 20% lasă un credit de 320.000,00. La o dobândă de 6,5% pe 30 de ani, capitalul și dobânda sunt de 2.022,62 pe lună. Cu un impozit pe proprietate de 4.800,00 și o asigurare de 1.500,00 pe an, rata completă este de 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Înainte de a aplica</h2>
<ul>
    <li><strong>PMI.</strong> Dacă avansul este sub 20%, băncile adaugă adesea o asigurare ipotecară privată (PMI). Adaugă costul ei anual în câmpul pentru asigurare.</li>
    <li><strong>Costuri de închidere.</strong> Taxele de la semnare sunt de obicei 2–5% din credit și nu fac parte din rata lunară.</li>
    <li><strong>Durata.</strong> Un credit pe 15 ani are o rată mai mare decât unul pe 30 de ani, dar o dobândă totală mult mai mică.</li>
</ul>

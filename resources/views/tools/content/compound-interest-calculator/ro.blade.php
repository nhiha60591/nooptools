{{-- compound-interest-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Urmărește cum îți cresc banii</h2>
<p>Introdu o sumă inițială, cât adaugi în fiecare lună, rata dobânzii și câți ani vei economisi. Vezi soldul final, cât din el reprezintă dobânda și rata anuală efectivă pentru capitalizarea aleasă.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Suma inițială</strong> și <strong>Contribuția lunară</strong>.</li>
    <li>Introdu <strong>Rata anuală a dobânzii</strong> și numărul de <strong>Ani</strong>.</li>
    <li>La <strong>Setări</strong>, alege cât de des se capitalizează dobânda.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Creșterea lunară (g)</td><td>(1 + rata ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Sold final</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Rata anuală efectivă</td><td>(1 + rata ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Dobândă câștigată</td><td>sold final − P − C × n</td></tr>
    </tbody>
</table>
<p>P este suma inițială, C contribuția lunară, n numărul de luni și k de câte ori pe an se capitalizează dobânda (1, 4, 12 sau 365).</p>

<h2>Exemplu rezolvat</h2>
<p>Pornind de la 10.000,00 și adăugând 200,00 pe lună, cu o dobândă de 7% capitalizată lunar, ai 54.713,58 după 10 ani. Ai depus 34.000,00, deci 20.713,58 reprezintă dobânda.</p>
<x-calculator-example :tool="$tool" />

<h2>Timpul face cea mai mare parte a muncii</h2>
<p>Dobânda produce la rândul ei dobândă, așa că creșterea se accelerează cu cât aștepți mai mult. Cu cifrele de mai sus, 20 de ani în loc de 10 mai mult decât dublează rezultatul, deși adaugi doar 24.000,00 în plus. Să începi devreme contează mai mult decât frecvența capitalizării.</p>

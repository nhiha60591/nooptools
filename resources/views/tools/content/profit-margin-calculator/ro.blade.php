{{-- profit-margin-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marjă, adaos comercial și preț într-un singur loc</h2>
<p>Introdu cât te costă un articol și cu cât îl vinzi pentru a vedea profitul, marja și adaosul comercial. Sau pornește de la o marjă sau un adaos țintă pentru a afla prețul potrivit.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>La <strong>Setări</strong>, alege un <strong>Mod</strong>.</li>
    <li>Introdu <strong>Costul</strong> articolului.</li>
    <li>Introdu <strong>Prețul de vânzare</strong>, <strong>Marja țintă</strong> sau <strong>Adaosul țintă</strong>, în funcție de mod.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Formulele</h2>
<table>
    <thead>
        <tr><th>Rezultat</th><th>Formulă</th></tr>
    </thead>
    <tbody>
        <tr><td>Profit</td><td>preț − cost</td></tr>
        <tr><td>Marjă</td><td>(preț − cost) ÷ preț</td></tr>
        <tr><td>Adaos</td><td>(preț − cost) ÷ cost</td></tr>
        <tr><td>Preț din marjă</td><td>cost ÷ (1 − marjă)</td></tr>
        <tr><td>Preț din adaos</td><td>cost × (1 + adaos)</td></tr>
    </tbody>
</table>

<h2>Exemplu practic</h2>
<p>Un articol costă 40,00 și se vinde cu 100,00. Profitul este 60,00, adică o marjă de 60% și un adaos de 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Marjă sau adaos?</h2>
<p>Pentru același preț, marja este întotdeauna mai mică decât adaosul. Un adaos de 50% înseamnă doar o marjă de 33,33%, așa că asigură-te că știi la care dintre ele se referă ținta de preț.</p>

{{-- shopify-fee-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Află taxele Shopify înainte de a stabili un preț</h2>
<p>Fiecare comandă Shopify plătește un comision de plată care depinde de planul tău și de procesatorul de plăți. Introdu o comandă pentru a vedea taxele, profitul, marja și prețul de echilibru (break-even).</p>

<h2>Cum se folosește</h2>
<ol>
    <li>Introdu <strong>Prețul articolului</strong> și <strong>Transport încasat</strong> de la client.</li>
    <li>Introdu <strong>Costurile tale</strong> pentru produs, ambalaj și transport.</li>
    <li>La <strong>Setări</strong>, alege <strong>Planul</strong> și modul în care plătesc clienții în <strong>Plăți</strong>.</li>
    <li>Citește rezultatul. Se actualizează pe măsură ce scrii.</li>
</ol>

<h2>Taxele Shopify pe scurt (SUA, comenzi online)</h2>
<table>
    <thead>
        <tr><th>Plan</th><th>Shopify Payments</th><th>Comision terț</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2,9% + 0,30</td><td>2%</td></tr>
        <tr><td>Grow</td><td>2,7% + 0,30</td><td>1%</td></tr>
        <tr><td>Advanced</td><td>2,5% + 0,30</td><td>0,6%</td></tr>
    </tbody>
</table>
<p>În cazul PayPal, comisionul propriu de 3,49% + 0,49 se adaugă la comisionul terț. Prețul lunar al planului, aplicațiile și tarifele pentru vânzările în persoană nu sunt incluse.</p>

<h2>Exemplu practic</h2>
<p>Un magazin cu planul Basic și Shopify Payments vinde un articol cu 40,00, cu transport gratuit. Articolul costă 15,00. Comisionul cardului este 1,46, deci rămâne un profit de 23,54.</p>
<x-calculator-example :tool="$tool" />

<h2>Sfaturi pentru a păstra mai mult din fiecare vânzare</h2>
<ul>
    <li>Shopify Payments elimină complet comisionul terț.</li>
    <li>Un plan superior are tarife mai mici, dar se amortizează doar când vânzările acoperă prețul lunar mai mare.</li>
    <li>Împarte prețul lunar al planului la numărul de comenzi pentru a vedea costul lui pe comandă.</li>
</ul>

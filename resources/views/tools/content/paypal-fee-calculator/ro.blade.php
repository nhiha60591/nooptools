{{-- paypal-fee-calculator page content (ro). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Calculează comisioanele PayPal în ambele sensuri</h2>
<p>Află cât reține PayPal dintr-o plată sau cât să soliciți ca să primești suma întreagă după comisioane.</p>

<h2>Cum se folosește</h2>
<ol>
    <li>La <strong>Setări</strong>, alege un <strong>Mod</strong>: „Comision pe sumă" sau „Suma de solicitat".</li>
    <li>Introdu <strong>Suma plății</strong> sau <strong>Suma pe care vrei s-o primești</strong>.</li>
    <li>Alege <strong>Tipul plății</strong> și activează <strong>Internațional</strong> pentru plățile din altă țară.</li>
    <li>Citește comisionul și suma pe care o primești sau pe care ar trebui s-o soliciți.</li>
</ol>

<h2>Comisioanele PayPal pe scurt (SUA)</h2>
<table>
    <thead>
        <tr><th>Tipul plății</th><th>Comision</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Plată cu cardul</td><td>2,99% + 0,49</td></tr>
        <tr><td>Bunuri și servicii</td><td>2,99%</td></tr>
        <tr><td>Plăți internaționale</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Comisioanele de conversie valutară nu sunt incluse.</p>

<h2>Exemplu practic</h2>
<p>Un client plătește 100,00 prin PayPal Checkout. PayPal reține 3,98, deci în contul tău ajung 96,02. Ca să primești întreaga sumă de 100,00, solicită în schimb 104,12.</p>
<x-calculator-example :tool="$tool" />

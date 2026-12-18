{{-- paypal-fee-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal-kosten berekenen in beide richtingen</h2>
<p>Bekijk hoeveel PayPal van een betaling afhoudt, of welk bedrag je moet vragen om na aftrek van kosten het volledige bedrag te ontvangen.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Kies onder <strong>Instellingen</strong> een <strong>Modus</strong>: "Kosten over bedrag" of "Bedrag om te vragen".</li>
    <li>Vul het <strong>Betaalbedrag</strong> in, of het <strong>Bedrag dat je wilt ontvangen</strong>.</li>
    <li>Kies het <strong>Betalingstype</strong> en zet <strong>Internationaal</strong> aan voor betalingen uit een ander land.</li>
    <li>Lees de kosten af, en het bedrag dat je ontvangt of moet vragen.</li>
</ol>

<h2>PayPal-kosten in een oogopslag (VS)</h2>
<table>
    <thead>
        <tr><th>Betalingstype</th><th>Kosten</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Kaartbetaling</td><td>2,99% + 0,49</td></tr>
        <tr><td>Goederen en diensten</td><td>2,99%</td></tr>
        <tr><td>Internationale betalingen</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Kosten voor valutaomrekening zijn niet inbegrepen.</p>

<h2>Rekenvoorbeeld</h2>
<p>Een klant betaalt 100,00 via PayPal Checkout. PayPal houdt 3,98 af, dus er komt 96,02 op je rekening. Om de volledige 100,00 te ontvangen, vraag je in plaats daarvan 104,12.</p>
<x-calculator-example :tool="$tool" />

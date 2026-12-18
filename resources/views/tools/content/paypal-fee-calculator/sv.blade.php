{{-- paypal-fee-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Beräkna PayPal-avgifter åt båda håll</h2>
<p>Se hur mycket PayPal tar av en betalning, eller hur mycket du ska begära för att få hela beloppet efter avgifter.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Välj ett <strong>Läge</strong> under <strong>Inställningar</strong>: "Avgift på belopp" eller "Belopp att begära".</li>
    <li>Ange <strong>Betalningsbelopp</strong> eller <strong>Belopp du vill få</strong>.</li>
    <li>Välj <strong>Betalningstyp</strong> och slå på <strong>Internationell</strong> för betalningar från ett annat land.</li>
    <li>Läs av avgiften och beloppet du får eller bör begära.</li>
</ol>

<h2>PayPal-avgifter i korthet (USA)</h2>
<table>
    <thead>
        <tr><th>Betalningstyp</th><th>Avgift</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49 % + 0,49</td></tr>
        <tr><td>Kortbetalning</td><td>2,99 % + 0,49</td></tr>
        <tr><td>Varor och tjänster</td><td>2,99 %</td></tr>
        <tr><td>Internationella betalningar</td><td>+1,5 %</td></tr>
    </tbody>
</table>
<p>Avgifter för valutaväxling ingår inte.</p>

<h2>Exempel</h2>
<p>En kund betalar 100,00 via PayPal Checkout. PayPal tar 3,98, så 96,02 hamnar på ditt konto. För att få hela 100,00 ska du i stället begära 104,12.</p>
<x-calculator-example :tool="$tool" />

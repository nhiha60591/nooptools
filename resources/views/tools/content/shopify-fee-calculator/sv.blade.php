{{-- shopify-fee-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Känn till dina Shopify-avgifter innan du sätter ett pris</h2>
<p>Varje order i Shopify belastas med en betalningsavgift som beror på din plan och din betalningsleverantör. Ange en order så ser du avgifterna, din vinst, din marginal och ditt break even-pris.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Ange <strong>Varupris</strong> och <strong>Debiterad frakt</strong> som kunden betalar.</li>
    <li>Ange <strong>Dina kostnader</strong> för produkten, förpackningen och portot.</li>
    <li>Välj din <strong>Plan</strong> under <strong>Inställningar</strong> och hur kunderna betalar under <strong>Betalningar</strong>.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Shopify-avgifter i korthet (USA, onlineorder)</h2>
<table>
    <thead>
        <tr><th>Plan</th><th>Shopify Payments</th><th>Avgift från tredje part</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>2,9 % + 0,30</td><td>2 %</td></tr>
        <tr><td>Grow</td><td>2,7 % + 0,30</td><td>1 %</td></tr>
        <tr><td>Advanced</td><td>2,5 % + 0,30</td><td>0,6 %</td></tr>
    </tbody>
</table>
<p>Vid betalning med PayPal tillkommer PayPals egen avgift på 3,49 % + 0,49 utöver avgiften från tredje part. Det månatliga priset för din plan, appar och avgifter för butiksförsäljning ingår inte.</p>

<h2>Räkneexempel</h2>
<p>En butik på planen Basic med Shopify Payments säljer en vara för 40,00 med fri frakt. Varan kostar 15,00 i inköp. Kortavgiften är 1,46, vilket ger 23,54 i vinst.</p>
<x-calculator-example :tool="$tool" />

<h2>Tips för att behålla mer av varje försäljning</h2>
<ul>
    <li>Med Shopify Payments slipper du avgiften från tredje part helt.</li>
    <li>En högre plan har lägre avgifter, men lönar sig först när din försäljning täcker dess högre månadspris.</li>
    <li>Dela det månatliga priset för din plan med antalet ordrar för att se kostnaden per order.</li>
</ul>

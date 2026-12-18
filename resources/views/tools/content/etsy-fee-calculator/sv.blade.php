{{-- etsy-fee-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Se vad du behåller av varje Etsy-försäljning</h2>
<p>Etsy tar flera små avgifter på varje order, och de blir snabbt en stor summa. Ange en produkt så visar kalkylatorn varje avgift, din vinst, din marginal och det lägsta pris som fortfarande täcker dina kostnader.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Ange det <strong>Varupris</strong> som köparen betalar för produkten.</li>
    <li>Ange den <strong>Debiterad frakt</strong> som köparen betalar, eller 0 för fri frakt.</li>
    <li>Ange <strong>Dina kostnader</strong>: material, förpackning och den porto du betalar.</li>
    <li>Välj under <strong>Inställningar</strong> din <strong>Butikens land</strong> och om försäljningen kom från <strong>Offsite Ads</strong>.</li>
    <li>Läs av din vinst, marginal, dina avgifter och ditt break even-pris. De uppdateras medan du skriver.</li>
</ol>

<h2>Etsys avgifter i korthet</h2>
<table>
    <thead>
        <tr><th>Avgift</th><th>Nivå</th><th>Debiteras på</th></tr>
    </thead>
    <tbody>
        <tr><td>Listningsavgift</td><td>0,20 USD</td><td>Varje såld artikel</td></tr>
        <tr><td>Transaktionsavgift</td><td>6,5 %</td><td>Varupris + frakt</td></tr>
        <tr><td>Betalhantering (USA, Kanada, Australien)</td><td>3 % + 0,25</td><td>Ordersumma</td></tr>
        <tr><td>Betalhantering (Storbritannien)</td><td>4 % + 0,20</td><td>Ordersumma</td></tr>
        <tr><td>Betalhantering (EU)</td><td>4 % + 0,30</td><td>Ordersumma</td></tr>
        <tr><td>Offsite Ads</td><td>15 %, eller 12 % för butiker över 10 000 USD per år</td><td>Ordrar från en annons, högst 100 per order</td></tr>
    </tbody>
</table>
<p>Regulatoriska driftsavgifter, valutaomvandling och moms ingår inte.</p>

<h2>Räkneexempel</h2>
<p>En butik i USA säljer en artikel för 25,00 och tar 5,00 i frakt. Material, förpackning och porto kostar 12,00. Etsys avgifter blir 3,30, ungefär 11 % av ordern, vilket ger 14,70 i vinst.</p>
<x-calculator-example :tool="$tool" />

<h2>Tips för att behålla mer av varje försäljning</h2>
<ul>
    <li>Etsy tar ut avgifter på frakten också, så ta med den verkliga portokostnaden i <strong>Dina kostnader</strong>.</li>
    <li>Kontrollera din marginal med Offsite Ads aktiverat innan du sätter ett pris.</li>
    <li>Sätt aldrig ett pris under break even-priset, annars förlorar du pengar på varje försäljning.</li>
</ul>

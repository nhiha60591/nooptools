{{-- compound-interest-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Se dina pengar växa</h2>
<p>Ange ett startbelopp, hur mycket du sparar varje månad, räntan och hur många år du ska spara. Du ser slutsaldot, hur mycket av det som är ränta och den effektiva årsräntan för den kapitalisering du väljer.</p>

<h2>Så använder du den</h2>
<ol>
    <li>Ange <strong>Startbelopp</strong> och <strong>Månatligt sparande</strong>.</li>
    <li>Ange <strong>Årlig ränta</strong> och antal <strong>År</strong>.</li>
    <li>Under <strong>Inställningar</strong> väljer du hur ofta räntan kapitaliseras.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Formeln</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Månatlig tillväxt (g)</td><td>(1 + ränta ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Slutsaldo</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effektiv årsränta</td><td>(1 + ränta ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Intjänad ränta</td><td>slutsaldo − P − C × n</td></tr>
    </tbody>
</table>
<p>P är startbeloppet, C det månatliga sparandet, n antalet månader och k antalet gånger per år som räntan kapitaliseras (1, 4, 12 eller 365).</p>

<h2>Räkneexempel</h2>
<p>Om du börjar med 10 000,00 och sparar 200,00 i månaden med 7 % ränta, kapitaliserad månadsvis, har du 54 713,58 efter 10 år. Du har satt in 34 000,00, så 20 713,58 är ränta.</p>
<x-calculator-example :tool="$tool" />

<h2>Tiden gör det tunga jobbet</h2>
<p>Räntan ger ränta, så tillväxten tar fart ju längre du väntar. Med siffrorna ovan mer än dubbleras resultatet om du sparar i 20 år i stället för 10, trots att du bara sätter in 24 000,00 till. Att börja tidigt betyder mer än hur ofta räntan kapitaliseras.</p>

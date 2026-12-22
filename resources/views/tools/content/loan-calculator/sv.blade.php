{{-- loan-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Vad ett lån egentligen kostar</h2>
<p>Ange hur mycket du lånar, den årliga räntan och hur lång tid du har på dig att betala tillbaka. Du ser månadsbetalningen, den totala räntan, vad du betalar totalt och när lånet är slutbetalt. Lägg till en extra månadsbetalning för att se hur mycket tidigare du blir klar och hur mycket ränta du sparar.</p>

<h2>Så här använder du verktyget</h2>
<ol>
    <li>Ange <strong>Lånebelopp</strong>.</li>
    <li>Ange <strong>Årsränta</strong> från ditt låneerbjudande.</li>
    <li>Välj under <strong>Inställningar</strong> om lånetiden anges i år eller månader och ange sedan <strong>Lånetid</strong>.</li>
    <li>Ange eventuellt en <strong>Extra månadsbetalning</strong>.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Formeln</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Månadsränta (r)</td><td>årsränta ÷ 12</td></tr>
        <tr><td>Månadsbetalning</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Totalt betalat</td><td>månadsbetalning × n</td></tr>
        <tr><td>Total ränta</td><td>totalt betalat − P</td></tr>
    </tbody>
</table>
<p>P är lånebeloppet och n antalet månadsbetalningar. Med extra inbetalningar betalas lånet av månad för month: varje månads ränta beräknas på den kvarvarande skulden, och resten av betalningen minskar skulden.</p>

<h2>Räkneexempel</h2>
<p>Ett lån på 20 000,00 med 6,5 % årsränta över 5 år ger en månadsbetalning på 391,32. Över 60 betalningar betalar du 23 479,38, varav 3 479,38 är ränta.</p>
<x-calculator-example :tool="$tool" />

<h2>Sätt att betala mindre ränta</h2>
<ul>
    <li><strong>Betala extra varje månad.</strong> I exemplet ovan gör 100,00 extra i månaden att lånet är slutbetalt 13 månader tidigare och du sparar 823,87 i ränta.</li>
    <li><strong>Välj en kortare lånetid.</strong> Månadsbetalningen blir högre, men räntan har mindre tid på sig att växa.</li>
    <li><strong>Jämför räntor.</strong> Redan en halv procentenhet gör stor skillnad på ett stort eller långt lån.</li>
</ul>
<p>Kontrollera med din långivare att extra inbetalningar går till amortering och att det inte finns någon avgift för förtida inbetalning.</p>

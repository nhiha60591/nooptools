{{-- mortgage-calculator page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Din totala boendekostnad per månad</h2>
<p>En bolånebetalning är mer än själva lånet. Ange bostadspris, kontantinsats, ränta och löptid, och lägg sedan till fastighetsskatt, hemförsäkring och avgift till bostadsrättsföreningen för att se vad du faktiskt betalar varje månad.</p>

<h2>Så här använder du den</h2>
<ol>
    <li>Ange <strong>Bostadspris</strong> och din <strong>Kontantinsats</strong> som procent av priset.</li>
    <li>Ange <strong>Årlig ränta</strong> och <strong>Låneperiod (år)</strong>.</li>
    <li>Ange <strong>Fastighetsskatt per år</strong> och <strong>Hemförsäkring per år</strong>, samt eventuell <strong>Bostadsrättsavgift per månad</strong>. Låt fälten vara 0 om du bara vill se amortering och ränta.</li>
    <li>Läs av resultatet. Det uppdateras medan du skriver.</li>
</ol>

<h2>Formeln</h2>
<table>
    <thead>
        <tr><th>Resultat</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Lånebelopp (P)</td><td>bostadspris − kontantinsats</td></tr>
        <tr><td>Amortering och ränta</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Månadsbetalning</td><td>amortering och ränta + (fastighetsskatt + försäkring) ÷ 12 + avgift</td></tr>
        <tr><td>Total ränta</td><td>amortering och ränta × n − P</td></tr>
    </tbody>
</table>
<p>r är månadsräntan (årsränta ÷ 12) och n antalet månatliga betalningar (år × 12).</p>

<h2>Räkneexempel</h2>
<p>En bostad för 400 000,00 med 20 % i kontantinsats ger ett lån på 320 000,00. Med 6,5 % ränta över 30 år blir amortering och ränta 2 022,62 per månad. Med 4 800,00 i fastighetsskatt och 1 500,00 i försäkring per år blir den totala betalningen 2 547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Innan du ansöker</h2>
<ul>
    <li><strong>Bolånegaranti (PMI).</strong> Med mindre än 20 % i kontantinsats lägger långivare ofta på en privat bolåneförsäkring. Lägg till den årliga kostnaden i fältet för hemförsäkring.</li>
    <li><strong>Kostnader vid köpet.</strong> Avgifter vid undertecknandet brukar vara 2–5 % av lånet och ingår inte i månadsbetalningen.</li>
    <li><strong>Löptid.</strong> Ett lån på 15 år har en högre månadsbetalning än ett på 30 år, men betydligt lägre total ränta.</li>
</ul>

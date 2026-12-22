{{-- mortgage-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Je volledige maandelijkse woonlast</h2>
<p>Een hypotheekbetaling is meer dan alleen de lening zelf. Voer de woningprijs, je eigen inbreng, de rente en de looptijd in en vul daarna de onroerendezaakbelasting, de woonverzekering en de VvE-bijdrage in. Dan zie je wat je elke maand echt betaalt.</p>

<h2>Zo gebruik je de calculator</h2>
<ol>
    <li>Vul de <strong>Woningprijs</strong> in en je <strong>Eigen inbreng</strong> als percentage daarvan.</li>
    <li>Vul het <strong>Jaarlijks rentepercentage</strong> en de <strong>Looptijd van de lening</strong> in jaren in.</li>
    <li>Vul de <strong>Onroerendezaakbelasting</strong> en de <strong>Opstal- en woonverzekering</strong> per jaar in, plus eventuele <strong>VvE-bijdrage</strong> per maand. Laat ze op 0 staan om alleen aflossing en rente te zien.</li>
    <li>Lees het resultaat af. Het wordt direct bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formule</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Leenbedrag (P)</td><td>woningprijs − eigen inbreng</td></tr>
        <tr><td>Aflossing &amp; rente</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Maandelijkse betaling</td><td>aflossing &amp; rente + (onroerendezaakbelasting + verzekering) ÷ 12 + VvE-bijdrage</td></tr>
        <tr><td>Totale rente</td><td>aflossing &amp; rente × n − P</td></tr>
    </tbody>
</table>
<p>r is het maandelijkse rentepercentage (jaarrente ÷ 12) en n het aantal maandelijkse betalingen (jaren × 12).</p>

<h2>Rekenvoorbeeld</h2>
<p>Bij een woning van 400.000,00 met 20% eigen inbreng houd je een lening van 320.000,00 over. Bij 6,5% over 30 jaar zijn aflossing en rente samen 2.022,62 per maand. Met 4.800,00 onroerendezaakbelasting en 1.500,00 verzekering per jaar is de volledige maandelijkse betaling 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Voordat je een aanvraag doet</h2>
<ul>
    <li><strong>Hypotheekverzekering (PMI).</strong> Bij minder dan 20% eigen inbreng voegen geldverstrekkers vaak een hypotheekverzekering toe. Tel de jaarlijkse kosten daarvan op bij het veld voor de verzekering.</li>
    <li><strong>Afsluitkosten.</strong> De kosten bij het tekenen bedragen meestal 2–5% van de lening en maken geen deel uit van de maandelijkse betaling.</li>
    <li><strong>Looptijd.</strong> Een lening van 15 jaar heeft een hogere maandlast dan een lening van 30 jaar, maar je betaalt in totaal veel minder rente.</li>
</ul>

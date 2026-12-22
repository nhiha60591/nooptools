{{-- loan-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Wat een lening echt kost</h2>
<p>Voer in hoeveel je leent, de jaarlijkse rente en hoelang je de tijd hebt om de lening terug te betalen. Je ziet de maandlast, de totale rente, het totaal dat je betaalt en wanneer de lening afgelost is. Voeg een extra maandelijkse aflossing toe om te zien hoeveel eerder je klaar bent en hoeveel rente je bespaart.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Voer het <strong>Leenbedrag</strong> in.</li>
    <li>Voer de <strong>Jaarlijkse rente</strong> uit je leningaanbod in.</li>
    <li>Kies onder <strong>Instellingen</strong> of de looptijd in jaren of maanden is en voer daarna de <strong>Looptijd</strong> in.</li>
    <li>Voer eventueel een <strong>Extra maandelijkse aflossing</strong> in.</li>
    <li>Lees het resultaat af. Het wordt bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formule</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Maandelijkse rente (r)</td><td>jaarlijkse rente ÷ 12</td></tr>
        <tr><td>Maandlast</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Totaal betaald</td><td>maandlast × n</td></tr>
        <tr><td>Totale rente</td><td>totaal betaald − P</td></tr>
    </tbody>
</table>
<p>P is het leenbedrag en n het aantal maandelijkse betalingen. Bij extra aflossingen wordt de lening maand voor maand afgelost: de rente van elke maand wordt berekend over de resterende schuld en de rest van de betaling verlaagt de schuld.</p>

<h2>Rekenvoorbeeld</h2>
<p>Een lening van 20.000,00 tegen 6,5% per jaar over 5 jaar heeft een maandlast van 391,32. Over 60 betalingen betaal je 23.479,38, waarvan 3.479,38 rente.</p>
<x-calculator-example :tool="$tool" />

<h2>Manieren om minder rente te betalen</h2>
<ul>
    <li><strong>Los elke maand extra af.</strong> In het voorbeeld hierboven is de lening met 100,00 extra per maand 13 maanden eerder afgelost en bespaar je 823,87 aan rente.</li>
    <li><strong>Kies een kortere looptijd.</strong> De maandlast is hoger, maar de rente heeft minder tijd om op te lopen.</li>
    <li><strong>Vergelijk rentetarieven.</strong> Zelfs een half procentpunt maakt bij een hoge of lang lopende lening echt verschil.</li>
</ul>
<p>Controleer bij je geldverstrekker of extra aflossingen direct van de hoofdsom worden afgetrokken en of er geen boete geldt voor vroegtijdig aflossen.</p>

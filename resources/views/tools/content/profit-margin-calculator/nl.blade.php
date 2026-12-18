{{-- profit-margin-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marge, opslag en verkoopprijs op één plek</h2>
<p>Voer in wat een artikel je kost en voor hoeveel je het verkoopt, en zie meteen je winst, marge en opslag. Of begin met een gewenste marge of opslag om de juiste verkoopprijs te vinden.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Kies onder <strong>Instellingen</strong> een <strong>Modus</strong>.</li>
    <li>Voer de <strong>Kostprijs</strong> van het artikel in.</li>
    <li>Voer de <strong>Verkoopprijs</strong>, de <strong>Gewenste marge</strong> of de <strong>Gewenste opslag</strong> in, afhankelijk van de modus.</li>
    <li>Lees het resultaat af. Het wordt bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formules</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Winst</td><td>prijs − kostprijs</td></tr>
        <tr><td>Marge</td><td>(prijs − kostprijs) ÷ prijs</td></tr>
        <tr><td>Opslag</td><td>(prijs − kostprijs) ÷ kostprijs</td></tr>
        <tr><td>Prijs op basis van marge</td><td>kostprijs ÷ (1 − marge)</td></tr>
        <tr><td>Prijs op basis van opslag</td><td>kostprijs × (1 + opslag)</td></tr>
    </tbody>
</table>

<h2>Rekenvoorbeeld</h2>
<p>Een artikel kost 40,00 en wordt verkocht voor 100,00. De winst is 60,00, dat is een marge van 60% en een opslag van 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Marge of opslag?</h2>
<p>Bij dezelfde prijs is de marge altijd lager dan de opslag. Een opslag van 50% is slechts een marge van 33,33%, dus zorg dat je weet welke van de twee een prijsdoel bedoelt.</p>

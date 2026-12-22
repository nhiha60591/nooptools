{{-- roi-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Was het de moeite waard?</h2>
<p>Het rendement op investering (ROI) laat zien hoeveel een investering heeft opgeleverd in vergelijking met wat die heeft gekost. Vul in wat je hebt ingelegd en wat je terug hebt gekregen, en je ziet de winst, de ROI en de vermogensmultiple. Vul ook in hoe lang je de investering hebt aangehouden, dan zie je de geannualiseerde ROI. Zo kun je investeringen met een verschillende looptijd met elkaar vergelijken.</p>

<h2>Zo gebruik je de calculator</h2>
<ol>
    <li>Vul het <strong>Geïnvesteerd bedrag</strong> in, inclusief kosten.</li>
    <li>Vul het <strong>Terugontvangen bedrag</strong> in: de verkoopprijs of huidige waarde, plus eventuele inkomsten die de investering heeft uitgekeerd.</li>
    <li>Vul eventueel het <strong>Aantal jaren aangehouden</strong> in.</li>
    <li>Lees het resultaat af. Het wordt direct bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formules</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Winst</td><td>terugontvangen − geïnvesteerd</td></tr>
        <tr><td>ROI</td><td>(terugontvangen − geïnvesteerd) ÷ geïnvesteerd</td></tr>
        <tr><td>Geannualiseerde ROI</td><td>(terugontvangen ÷ geïnvesteerd)<sup>1 ÷ jaren</sup> − 1</td></tr>
        <tr><td>Vermogensmultiple</td><td>terugontvangen ÷ geïnvesteerd</td></tr>
    </tbody>
</table>

<h2>Rekenvoorbeeld</h2>
<p>Je investeert 10.000,00 en krijgt na 3 jaar 15.000,00 terug. De winst is 5.000,00, een ROI van 50%. Geannualiseerd is dat 14,47% per jaar.</p>
<x-calculator-example :tool="$tool" />

<h2>Waarom geannualiseerde ROI belangrijk is</h2>
<p>Een rendement van 50% klinkt beter dan 30%, maar niet als daar tien jaar over is gedaan in plaats van twee. Met de geannualiseerde ROI zet je beide op dezelfde jaarlijkse schaal: 50% over 10 jaar is ongeveer 4,1% per jaar, terwijl 30% over 2 jaar ongeveer 14% per jaar is.</p>

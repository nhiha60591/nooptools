{{-- savings-goal-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Maak van een doel een maandelijks plan</h2>
<p>Of het nu gaat om een aanbetaling voor een huis, een auto of een noodfonds: vul in hoeveel je nodig hebt, hoeveel je al hebt gespaard, de rente en wanneer je het geld nodig hebt. Je ziet direct hoeveel je elke maand opzij moet zetten om er te komen.</p>

<h2>Hoe gebruik je het?</h2>
<ol>
    <li>Vul je <strong>Spaardoel</strong> en je <strong>Huidig spaargeld</strong> in.</li>
    <li>Vul de <strong>Jaarlijkse rente</strong> in die je spaargeld oplevert. Gebruik 0% voor contant geld.</li>
    <li>Vul het <strong>Aantal jaren om het doel te bereiken</strong> in.</li>
    <li>Lees de maandelijkse inleg af. Die wordt bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formule</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Maandelijkse groei (g)</td><td>1 + rente ÷ 12</td></tr>
        <tr><td>Nog nodig</td><td>doel − huidig spaargeld × g<sup>n</sup></td></tr>
        <tr><td>Maandelijkse inleg</td><td>nog nodig × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n is het aantal maanden. Zonder rente is de maandelijkse inleg gewoon het bedrag dat nog nodig is ÷ n.</p>

<h2>Rekenvoorbeeld</h2>
<p>Om in 5 jaar 50.000,00 te bereiken met 5.000,00 aan spaargeld en 4% rente, moet je 662,08 per maand inleggen. Je stort in totaal 39.724,61 en de rente levert 5.275,39 op.</p>
<x-calculator-example :tool="$tool" />

<h2>Zo hou je het vol</h2>
<ul>
    <li><strong>Automatiseer het.</strong> Stel een periodieke overboeking in op de dag dat je salaris binnenkomt, zodat het geld al gespaard is voordat je het kunt uitgeven.</li>
    <li><strong>Geef jezelf meer tijd.</strong> Eén extra jaar verlaagt de maandelijkse inleg en laat de rente meer van het werk doen.</li>
    <li><strong>Controleer het opnieuw.</strong> Als je rente of spaargeld verandert, vul dan de nieuwe cijfers in om je plan op koers te houden.</li>
</ul>

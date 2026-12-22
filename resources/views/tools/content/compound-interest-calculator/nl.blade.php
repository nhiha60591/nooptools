{{-- compound-interest-calculator page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zie je geld groeien</h2>
<p>Voer een startbedrag in, hoeveel je elke maand inlegt, het rentepercentage en hoeveel jaar je spaart. Je ziet het eindsaldo, hoeveel daarvan rente is en het effectieve jaarrendement bij de samenstelling die je kiest.</p>

<h2>Zo gebruik je het</h2>
<ol>
    <li>Voer het <strong>Startbedrag</strong> en de <strong>Maandelijkse inleg</strong> in.</li>
    <li>Voer het <strong>Jaarlijks rentepercentage</strong> en het aantal <strong>Jaren</strong> in.</li>
    <li>Kies onder <strong>Instellingen</strong> hoe vaak de rente wordt samengesteld.</li>
    <li>Lees het resultaat af. Het wordt direct bijgewerkt terwijl je typt.</li>
</ol>

<h2>De formule</h2>
<table>
    <thead>
        <tr><th>Resultaat</th><th>Formule</th></tr>
    </thead>
    <tbody>
        <tr><td>Maandelijkse groei (g)</td><td>(1 + rente ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Eindsaldo</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effectief jaarrendement</td><td>(1 + rente ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Verdiende rente</td><td>eindsaldo − P − C × n</td></tr>
    </tbody>
</table>
<p>P is het startbedrag, C de maandelijkse inleg, n het aantal maanden en k het aantal keren per jaar dat de rente wordt samengesteld (1, 4, 12 of 365).</p>

<h2>Rekenvoorbeeld</h2>
<p>Als je start met 10.000,00 en elke maand 200,00 inlegt tegen 7% rente, maandelijks samengesteld, heb je na 10 jaar 54.713,58. Je hebt 34.000,00 ingelegd, dus 20.713,58 is rente.</p>
<x-calculator-example :tool="$tool" />

<h2>De tijd doet het zware werk</h2>
<p>Rente levert zelf ook rente op, dus de groei versnelt naarmate je langer wacht. Met bovenstaande cijfers levert 20 jaar in plaats van 10 jaar meer dan het dubbele op, terwijl je maar 24.000,00 extra inlegt. Vroeg beginnen is belangrijker dan hoe vaak de rente wordt samengesteld.</p>

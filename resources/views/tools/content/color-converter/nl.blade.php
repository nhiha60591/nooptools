{{-- color-converter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Converteer kleuren tussen HEX, RGB, HSL en OKLCH</h2>
<p>Plak een kleur in elke gangbare CSS-notatie en krijg hem in alle andere, met een kleurvlak om hem te controleren. Handig wanneer een ontwerpbestand, een merkgids en je CSS elk een andere notatie gebruiken.</p>

<h2>Wat kun je doen met deze kleurconverter?</h2>
<ul>
    <li>Voer HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL of OKLCH in.</li>
    <li>Behoud transparantie: kleuren met alfa, zoals <code>#3b82f680</code>, behouden die in elke notatie.</li>
    <li>Kopieer het resultaat als moderne CSS-kleursyntaxis.</li>
</ul>

<h2>Zo converteer je een kleur</h2>
<ol>
    <li>Plak een kleur in het invoerpaneel.</li>
    <li>Controleer het kleurvlak en kopieer daarna de notatie die je nodig hebt uit het uitvoerpaneel.</li>
</ol>

<h2>Welke kleurnotatie moet ik gebruiken?</h2>
<table>
    <thead><tr><th>Notatie</th><th>Geschikt voor</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>De kortste vorm, overal ondersteund</td></tr>
        <tr><td>RGB</td><td>Direct werken met de kanalen rood, groen en blauw</td></tr>
        <tr><td>HSL</td><td>Een kleur met de hand lichter, donkerder of minder verzadigd maken</td></tr>
        <tr><td>OKLCH</td><td>Kleurpaletten waarin gelijke helderheidsstappen er voor het oog gelijk uitzien</td></tr>
    </tbody>
</table>

<h2>Voorbeeld</h2>
<x-tool-example :tool="$tool" />

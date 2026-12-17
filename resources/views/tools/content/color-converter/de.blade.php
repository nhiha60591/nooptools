{{-- color-converter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Farben zwischen HEX, RGB, HSL und OKLCH umrechnen</h2>
<p>Füge eine Farbe in einem gängigen CSS-Format ein und erhalte sie in allen anderen Formaten, mit Farbfeld zur Kontrolle. Praktisch, wenn Designdatei, Styleguide und CSS jeweils andere Formate verwenden.</p>

<h2>Was kannst du mit diesem Farbkonverter machen?</h2>
<ul>
    <li>HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL oder OKLCH eingeben.</li>
    <li>Transparenz beibehalten: Farben mit Alphakanal wie <code>#3b82f680</code> behalten ihn in jedem Format.</li>
    <li>Das Ergebnis in moderner CSS-Farbsyntax kopieren.</li>
</ul>

<h2>So rechnest du eine Farbe um</h2>
<ol>
    <li>Füge eine Farbe in den Eingabebereich ein.</li>
    <li>Prüfe das Farbfeld und kopiere dann das gewünschte Format aus dem Ausgabebereich.</li>
</ol>

<h2>Welches Farbformat solltest du verwenden?</h2>
<table>
    <thead><tr><th>Format</th><th>Geeignet für</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Die kürzeste Schreibweise, wird überall unterstützt</td></tr>
        <tr><td>RGB</td><td>Direktes Arbeiten mit den Kanälen Rot, Grün und Blau</td></tr>
        <tr><td>HSL</td><td>Eine Farbe von Hand heller, dunkler oder weniger gesättigt machen</td></tr>
        <tr><td>OKLCH</td><td>Farbpaletten, bei denen gleiche Helligkeitsstufen für das Auge auch gleich aussehen</td></tr>
    </tbody>
</table>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

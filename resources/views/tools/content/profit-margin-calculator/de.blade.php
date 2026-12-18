{{-- profit-margin-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marge, Aufschlag und Preis auf einen Blick</h2>
<p>Gib ein, was dich ein Artikel kostet und wofür du ihn verkaufst, und sieh sofort Gewinn, Marge und Aufschlag. Oder gehe von einer Zielmarge oder einem Zielaufschlag aus, um den passenden Verkaufspreis zu ermitteln.</p>

<h2>So funktioniert's</h2>
<ol>
    <li>Wähle unter <strong>Einstellungen</strong> einen <strong>Modus</strong>.</li>
    <li>Gib die <strong>Kosten</strong> des Artikels ein.</li>
    <li>Gib je nach Modus den <strong>Verkaufspreis</strong>, die <strong>Zielmarge</strong> oder den <strong>Zielaufschlag</strong> ein.</li>
    <li>Lies das Ergebnis ab. Es wird bei der Eingabe laufend aktualisiert.</li>
</ol>

<h2>Die Formeln</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Gewinn</td><td>Preis − Kosten</td></tr>
        <tr><td>Marge</td><td>(Preis − Kosten) ÷ Preis</td></tr>
        <tr><td>Aufschlag</td><td>(Preis − Kosten) ÷ Kosten</td></tr>
        <tr><td>Preis aus Marge</td><td>Kosten ÷ (1 − Marge)</td></tr>
        <tr><td>Preis aus Aufschlag</td><td>Kosten × (1 + Aufschlag)</td></tr>
    </tbody>
</table>

<h2>Rechenbeispiel</h2>
<p>Ein Artikel kostet 40,00 und wird für 100,00 verkauft. Der Gewinn beträgt 60,00, das entspricht einer Marge von 60 % und einem Aufschlag von 150 %.</p>
<x-calculator-example :tool="$tool" />

<h2>Marge oder Aufschlag?</h2>
<p>Bei gleichem Preis ist die Marge immer niedriger als der Aufschlag. Ein Aufschlag von 50 % entspricht nur einer Marge von 33,33 %. Achte also darauf, welche der beiden Größen ein Preisziel meint.</p>

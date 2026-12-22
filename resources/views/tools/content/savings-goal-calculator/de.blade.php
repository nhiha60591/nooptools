{{-- savings-goal-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Aus einem Sparziel einen Monatsplan machen</h2>
<p>Ob Eigenkapital für ein Haus, ein Auto oder eine Notfallreserve: Geben Sie ein, wie viel Sie brauchen, was Sie bereits gespart haben, den Zinssatz und bis wann Sie das Geld benötigen. Sie sehen, wie viel Sie jeden Monat zurücklegen müssen, um Ihr Ziel zu erreichen.</p>

<h2>So verwenden Sie den Rechner</h2>
<ol>
    <li>Geben Sie Ihr <strong>Sparziel</strong> und Ihr <strong>Aktuelles Erspartes</strong> ein.</li>
    <li>Geben Sie den <strong>Jährlichen Zinssatz</strong> ein, den Ihr Erspartes bringt. Bei Bargeld verwenden Sie 0 %.</li>
    <li>Geben Sie die <strong>Jahre bis zum Sparziel</strong> ein.</li>
    <li>Lesen Sie die monatliche Sparrate ab. Sie wird während der Eingabe aktualisiert.</li>
</ol>

<h2>Die Formel</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Monatlicher Wachstumsfaktor (g)</td><td>1 + Zinssatz ÷ 12</td></tr>
        <tr><td>Noch benötigter Betrag</td><td>Sparziel − aktuelles Erspartes × g<sup>n</sup></td></tr>
        <tr><td>Monatliche Sparrate</td><td>noch benötigter Betrag × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n ist die Anzahl der Monate. Ohne Zinsen ist die monatliche Sparrate einfach der noch benötigte Betrag ÷ n.</p>

<h2>Rechenbeispiel</h2>
<p>Um in 5 Jahren 50.000,00 zu erreichen, bei 5.000,00 Erspartem und 4 % Zinsen, müssen Sie monatlich 662,08 einzahlen. Sie zahlen insgesamt 39.724,61 ein, und die Zinsen bringen 5.275,39 hinzu.</p>
<x-calculator-example :tool="$tool" />

<h2>So bleiben Sie dran</h2>
<ul>
    <li><strong>Automatisieren Sie es.</strong> Richten Sie am Zahltag einen Dauerauftrag ein, damit das Geld gespart ist, bevor Sie es ausgeben können.</li>
    <li><strong>Geben Sie sich mehr Zeit.</strong> Ein zusätzliches Jahr senkt die monatliche Sparrate und lässt die Zinsen mehr für Sie arbeiten.</li>
    <li><strong>Prüfen Sie regelmäßig nach.</strong> Wenn sich Ihr Zinssatz oder Ihr Erspartes ändert, geben Sie die neuen Werte ein, damit der Plan auf Kurs bleibt.</li>
</ul>

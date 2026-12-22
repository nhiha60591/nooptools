{{-- roi-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hat es sich gelohnt?</h2>
<p>Die Rendite (Return on Investment, ROI) zeigt, wie viel eine Geldanlage im Vergleich zu ihren Kosten eingebracht hat. Gib ein, was du investiert und was du zurückerhalten hast, und du siehst den Gewinn, den ROI und den Kapitalmultiplikator. Trage zusätzlich die Haltedauer ein, um den annualisierten ROI zu erhalten und Anlagen mit unterschiedlicher Laufzeit zu vergleichen.</p>

<h2>So verwendest du den Rechner</h2>
<ol>
    <li>Gib den <strong>Investierten Betrag</strong> einschließlich Gebühren ein.</li>
    <li>Gib den <strong>Zurückerhaltenen Betrag</strong> ein: den Verkaufspreis oder aktuellen Wert plus alle ausgezahlten Erträge.</li>
    <li>Gib optional die <strong>Haltedauer in Jahren</strong> ein.</li>
    <li>Lies das Ergebnis ab. Es aktualisiert sich während der Eingabe.</li>
</ol>

<h2>Die Formeln</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Gewinn</td><td>zurückerhalten − investiert</td></tr>
        <tr><td>ROI</td><td>(zurückerhalten − investiert) ÷ investiert</td></tr>
        <tr><td>Annualisierter ROI</td><td>(zurückerhalten ÷ investiert)<sup>1 ÷ Jahre</sup> − 1</td></tr>
        <tr><td>Kapitalmultiplikator</td><td>zurückerhalten ÷ investiert</td></tr>
    </tbody>
</table>

<h2>Rechenbeispiel</h2>
<p>Du investierst 10.000,00 und erhältst nach 3 Jahren 15.000,00 zurück. Der Gewinn beträgt 5.000,00, das entspricht einem ROI von 50 %, annualisiert sind das 14,47 % pro Jahr.</p>
<x-calculator-example :tool="$tool" />

<h2>Warum der annualisierte ROI wichtig ist</h2>
<p>50 % Rendite klingen besser als 30 %, aber nicht, wenn dafür zehn statt zwei Jahre nötig waren. Der annualisierte ROI bringt beide auf dieselbe Jahresbasis: 50 % über 10 Jahre entsprechen etwa 4,1 % pro Jahr, 30 % über 2 Jahre dagegen etwa 14 % pro Jahr.</p>

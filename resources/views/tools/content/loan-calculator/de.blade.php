{{-- loan-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Was ein Kredit wirklich kostet</h2>
<p>Geben Sie ein, wie viel Sie sich leihen, den jährlichen Zinssatz und wie lange Sie für die Rückzahlung Zeit haben. Sie sehen die monatliche Rate, die Gesamtzinsen, die Gesamtzahlung und wann der Kredit endet. Fügen Sie eine zusätzliche monatliche Zahlung hinzu, um zu sehen, wie viel früher Sie fertig sind und wie viele Zinsen Sie sparen.</p>

<h2>So verwenden Sie den Rechner</h2>
<ol>
    <li>Geben Sie den <strong>Kreditbetrag</strong> ein.</li>
    <li>Geben Sie den <strong>Jährlichen Zinssatz</strong> aus Ihrem Kreditangebot ein.</li>
    <li>Wählen Sie unter <strong>Einstellungen</strong>, ob die Laufzeit in Jahren oder Monaten angegeben wird, und geben Sie dann die <strong>Kreditlaufzeit</strong> ein.</li>
    <li>Geben Sie optional eine <strong>Zusätzliche monatliche Zahlung</strong> ein.</li>
    <li>Lesen Sie das Ergebnis ab. Es wird während der Eingabe aktualisiert.</li>
</ol>

<h2>Die Formel</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Monatlicher Zinssatz (r)</td><td>Jahreszinssatz ÷ 12</td></tr>
        <tr><td>Monatliche Rate</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Gesamtzahlung</td><td>monatliche Rate × n</td></tr>
        <tr><td>Gesamtzinsen</td><td>Gesamtzahlung − P</td></tr>
    </tbody>
</table>
<p>P ist der Kreditbetrag und n die Anzahl der monatlichen Zahlungen. Bei Sonderzahlungen wird der Kredit Monat für Monat getilgt: Die Zinsen jedes Monats werden auf die verbleibende Restschuld berechnet, und der Rest der Zahlung verringert die Restschuld.</p>

<h2>Rechenbeispiel</h2>
<p>Ein Kredit von 20.000,00 bei 6,5 % pro Jahr über 5 Jahre hat eine monatliche Rate von 391,32. Über 60 Zahlungen zahlen Sie insgesamt 23.479,38, davon sind 3.479,38 Zinsen.</p>
<x-calculator-example :tool="$tool" />

<h2>So zahlen Sie weniger Zinsen</h2>
<ul>
    <li><strong>Zahlen Sie jeden Monat zusätzlich.</strong> Im obigen Beispiel beendet eine Sonderzahlung von 100,00 pro Monat den Kredit 13 Monate früher und spart 823,87 an Zinsen.</li>
    <li><strong>Wählen Sie eine kürzere Laufzeit.</strong> Die monatliche Rate ist höher, aber die Zinsen haben weniger Zeit, sich aufzubauen.</li>
    <li><strong>Vergleichen Sie Zinssätze.</strong> Schon ein halber Prozentpunkt macht bei einem hohen oder langfristigen Kredit einen spürbaren Unterschied.</li>
</ul>
<p>Klären Sie mit Ihrem Kreditgeber, dass Sonderzahlungen in die Tilgung fließen und dass keine Vorfälligkeitsentschädigung anfällt.</p>

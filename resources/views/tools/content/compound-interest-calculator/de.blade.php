{{-- compound-interest-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sehen Sie Ihr Geld wachsen</h2>
<p>Geben Sie einen Startbetrag, Ihre monatliche Sparrate, den Zinssatz und die Anzahl der Jahre ein, in denen Sie sparen. Sie sehen das Endguthaben, den Anteil der Zinsen daran und den effektiven Jahreszins für die gewählte Verzinsung.</p>

<h2>So verwenden Sie den Rechner</h2>
<ol>
    <li>Geben Sie das <strong>Startkapital</strong> und die <strong>Monatliche Sparrate</strong> ein.</li>
    <li>Geben Sie den <strong>Jährlichen Zinssatz</strong> und die Anzahl der <strong>Jahre</strong> ein.</li>
    <li>Wählen Sie unter <strong>Einstellungen</strong>, wie oft die Zinsen gutgeschrieben werden.</li>
    <li>Lesen Sie das Ergebnis ab. Es aktualisiert sich bei jeder Eingabe.</li>
</ol>

<h2>Die Formel</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Monatliches Wachstum (g)</td><td>(1 + Zinssatz ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Endguthaben</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effektiver Jahreszins</td><td>(1 + Zinssatz ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Erzielte Zinsen</td><td>Endguthaben − P − C × n</td></tr>
    </tbody>
</table>
<p>P ist das Startkapital, C die monatliche Sparrate, n die Anzahl der Monate und k die Anzahl der Zinszahlungen pro Jahr (1, 4, 12 oder 365).</p>

<h2>Rechenbeispiel</h2>
<p>Bei einem Startkapital von 10.000,00 und monatlichen Einzahlungen von 200,00 bei 7 % Zinsen mit monatlicher Verzinsung haben Sie nach 10 Jahren 54.713,58. Sie haben 34.000,00 eingezahlt, also sind 20.713,58 Zinsen.</p>
<x-calculator-example :tool="$tool" />

<h2>Die Zeit leistet die Hauptarbeit</h2>
<p>Zinsen werden selbst wieder verzinst, daher beschleunigt sich das Wachstum, je länger Sie warten. Mit den obigen Zahlen mehr als verdoppelt sich das Ergebnis bei 20 statt 10 Jahren, obwohl Sie nur 24.000,00 mehr einzahlen. Ein früher Start ist wichtiger als die Häufigkeit der Verzinsung.</p>

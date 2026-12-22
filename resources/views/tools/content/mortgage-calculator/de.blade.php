{{-- mortgage-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ihre vollständige monatliche Wohnkostenrate</h2>
<p>Eine Hypothekenrate besteht aus mehr als nur dem Darlehen selbst. Geben Sie den Kaufpreis, Ihre Anzahlung, den Zinssatz und die Laufzeit ein und ergänzen Sie Grundsteuer, Gebäudeversicherung und Hausgeld (HOA). So sehen Sie, was Sie tatsächlich jeden Monat zahlen.</p>

<h2>So verwenden Sie den Rechner</h2>
<ol>
    <li>Geben Sie den <strong>Kaufpreis der Immobilie</strong> und Ihre <strong>Anzahlung</strong> als Prozentsatz davon ein.</li>
    <li>Geben Sie den <strong>Jährlichen Zinssatz</strong> und die <strong>Darlehenslaufzeit (Jahre)</strong> ein.</li>
    <li>Geben Sie die jährliche <strong>Grundsteuer</strong> und <strong>Gebäudeversicherung</strong> sowie ein eventuelles monatliches <strong>Hausgeld (HOA)</strong> ein. Lassen Sie die Felder bei 0, um nur Tilgung und Zinsen zu sehen.</li>
    <li>Lesen Sie das Ergebnis ab. Es wird bei der Eingabe laufend aktualisiert.</li>
</ol>

<h2>Die Formel</h2>
<table>
    <thead>
        <tr><th>Ergebnis</th><th>Formel</th></tr>
    </thead>
    <tbody>
        <tr><td>Darlehensbetrag (P)</td><td>Kaufpreis − Anzahlung</td></tr>
        <tr><td>Tilgung &amp; Zinsen</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Monatliche Rate</td><td>Tilgung &amp; Zinsen + (Grundsteuer + Versicherung) ÷ 12 + Hausgeld</td></tr>
        <tr><td>Gesamtzinsen</td><td>Tilgung &amp; Zinsen × n − P</td></tr>
    </tbody>
</table>
<p>r ist der monatliche Zinssatz (Jahreszins ÷ 12) und n die Anzahl der monatlichen Raten (Jahre × 12).</p>

<h2>Rechenbeispiel</h2>
<p>Bei einer Immobilie für 400.000,00 und 20 % Anzahlung bleibt ein Darlehen von 320.000,00. Bei 6,5 % über 30 Jahre betragen Tilgung und Zinsen 2.022,62 pro Monat. Mit 4.800,00 Grundsteuer und 1.500,00 Versicherung pro Jahr liegt die gesamte Rate bei 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Bevor Sie einen Antrag stellen</h2>
<ul>
    <li><strong>PMI.</strong> Bei weniger als 20 % Anzahlung verlangen Kreditgeber oft eine private Hypothekenversicherung (PMI). Addieren Sie deren jährliche Kosten zum Feld für die Versicherung.</li>
    <li><strong>Abschlusskosten.</strong> Die Gebühren bei Vertragsabschluss betragen meist 2–5 % des Darlehens und gehören nicht zur monatlichen Rate.</li>
    <li><strong>Laufzeit.</strong> Ein Darlehen mit 15 Jahren Laufzeit hat eine höhere Rate als eines mit 30 Jahren, aber deutlich weniger Gesamtzinsen.</li>
</ul>

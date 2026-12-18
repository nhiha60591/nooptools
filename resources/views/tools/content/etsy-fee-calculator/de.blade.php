{{-- etsy-fee-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sieh, was dir von jedem Etsy-Verkauf bleibt</h2>
<p>Etsy berechnet für jede Bestellung mehrere kleine Gebühren, die sich schnell summieren. Gib ein Produkt ein, und der Rechner zeigt dir alle Gebühren, deinen Gewinn, deine Marge und den niedrigsten Preis, mit dem du noch deine Kosten deckst.</p>

<h2>So benutzt du den Rechner</h2>
<ol>
    <li>Gib den <strong>Artikelpreis</strong> ein, den deine Käufer:innen für das Produkt zahlen.</li>
    <li>Gib den <strong>Berechneten Versand</strong> ein, den du der Käuferin oder dem Käufer berechnest, oder 0 bei kostenlosem Versand.</li>
    <li>Gib <strong>Deine Kosten</strong> ein: Material, Verpackung und das Porto, das du zahlst.</li>
    <li>Wähle unter <strong>Einstellungen</strong> dein <strong>Land des Shops</strong> und ob der Verkauf über <strong>Offsite Ads</strong> zustande kam.</li>
    <li>Lies Gewinn, Marge, Gebühren und Break-even-Preis ab. Sie aktualisieren sich während der Eingabe.</li>
</ol>

<h2>Etsy-Gebühren im Überblick</h2>
<table>
    <thead>
        <tr><th>Gebühr</th><th>Satz</th><th>Berechnet auf</th></tr>
    </thead>
    <tbody>
        <tr><td>Einstellgebühr</td><td>0,20 USD</td><td>Jeden verkauften Artikel</td></tr>
        <tr><td>Transaktionsgebühr</td><td>6,5 %</td><td>Artikelpreis + Versand</td></tr>
        <tr><td>Zahlungsabwicklung (USA, Kanada, Australien)</td><td>3 % + 0,25</td><td>Bestellsumme</td></tr>
        <tr><td>Zahlungsabwicklung (Vereinigtes Königreich)</td><td>4 % + 0,20</td><td>Bestellsumme</td></tr>
        <tr><td>Zahlungsabwicklung (EU)</td><td>4 % + 0,30</td><td>Bestellsumme</td></tr>
        <tr><td>Offsite Ads</td><td>15 %, oder 12 % für Shops mit über 10.000 USD Umsatz pro Jahr</td><td>Bestellungen über eine Anzeige, bis zu 100 pro Bestellung</td></tr>
    </tbody>
</table>
<p>Behördliche Betriebsgebühren, Währungsumrechnung und Umsatzsteuer sind nicht enthalten.</p>

<h2>Rechenbeispiel</h2>
<p>Ein Shop in den USA verkauft einen Artikel für 25,00 und berechnet 5,00 für den Versand. Material, Verpackung und Porto kosten 12,00. Die Etsy-Gebühren betragen 3,30, etwa 11 % der Bestellung, sodass 14,70 Gewinn übrig bleiben.</p>
<x-calculator-example :tool="$tool" />

<h2>Tipps, damit dir mehr von jedem Verkauf bleibt</h2>
<ul>
    <li>Etsy berechnet seine Gebühren auch auf den Versand, also trage das tatsächliche Porto unter <strong>Deine Kosten</strong> ein.</li>
    <li>Prüfe deine Marge mit aktivierten Offsite Ads, bevor du einen Preis festlegst.</li>
    <li>Verkaufe nie unter dem Break-even-Preis, sonst machst du mit jedem Verkauf Verlust.</li>
</ul>

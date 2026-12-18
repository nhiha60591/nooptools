{{-- paypal-fee-calculator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>PayPal-Gebühren in beide Richtungen berechnen</h2>
<p>Finde heraus, wie viel PayPal von einer Zahlung einbehält oder welchen Betrag du anfordern musst, damit du nach Abzug der Gebühren den vollen Betrag erhältst.</p>

<h2>So funktioniert's</h2>
<ol>
    <li>Wähle unter <strong>Einstellungen</strong> einen <strong>Modus</strong>: „Gebühr auf Betrag“ oder „Anzufordernder Betrag“.</li>
    <li>Gib den <strong>Zahlungsbetrag</strong> oder den <strong>Betrag, den du erhalten möchtest</strong>, ein.</li>
    <li>Wähle die <strong>Zahlungsart</strong> und aktiviere <strong>International</strong> für Zahlungen aus einem anderen Land.</li>
    <li>Lies die Gebühr und den Betrag ab, den du erhältst oder anfordern solltest.</li>
</ol>

<h2>PayPal-Gebühren im Überblick (USA)</h2>
<table>
    <thead>
        <tr><th>Zahlungsart</th><th>Gebühr</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49 % + 0,49</td></tr>
        <tr><td>Kartenzahlung</td><td>2,99 % + 0,49</td></tr>
        <tr><td>Waren &amp; Dienstleistungen</td><td>2,99 %</td></tr>
        <tr><td>Internationale Zahlungen</td><td>+1,5 %</td></tr>
    </tbody>
</table>
<p>Gebühren für die Währungsumrechnung sind nicht enthalten.</p>

<h2>Rechenbeispiel</h2>
<p>Ein Kunde zahlt 100,00 über PayPal Checkout. PayPal behält 3,98 ein, sodass 96,02 auf deinem Konto ankommen. Um die vollen 100,00 zu erhalten, fordere stattdessen 104,12 an.</p>
<x-calculator-example :tool="$tool" />

{{-- vietnam-bank-qr-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Per Banküberweisung mit QR-Code bezahlt werden</h2>
<p>Die Banken in Vietnam nutzen für Überweisungen einen gemeinsamen QR-Code-Standard, der von NAPAS, dem nationalen Zahlungsnetzwerk, betrieben wird. Der Zahler scannt Ihren Code in seiner Banking-App, sieht Ihre Bank, Ihr Konto und Ihren Namen bereits ausgefüllt und bestätigt die Überweisung. So gibt es keine Tippfehler, und für den QR-Code fallen keine Gebühren an.</p>
<p>Dieses Tool erstellt solche QR-Codes für Banküberweisungen direkt in Ihrem Browser. Ihre Kontonummer und Beträge werden nie an unsere Server gesendet, und die Codes laufen nicht ab.</p>

<h2>So verwenden Sie es</h2>
<ol>
    <li>Wählen Sie Ihre <strong>Bank</strong> und geben Sie Ihre <strong>Kontonummer</strong> ein.</li>
    <li>Wählen Sie den <strong>Typ</strong>: <strong>Statisch</strong>, damit der Zahler den Betrag selbst eingibt, oder <strong>Dynamisch</strong>, um den Betrag im Code zu hinterlegen.</li>
    <li>Geben Sie bei einem dynamischen Code den <strong>Betrag (VND)</strong> ein.</li>
    <li>Optional können Sie eine <strong>Transaktions-ID</strong>, etwa eine Bestell- oder Rechnungsnummer, und einen <strong>Verwendungszweck</strong> hinzufügen.</li>
    <li>Wählen Sie den Stil der <strong>Punkte</strong> und <strong>Ecken</strong>, die <strong>Farbe</strong> und das <strong>Format</strong> des Bildes.</li>
    <li>Klicken Sie auf <strong>Herunterladen</strong> und scannen Sie den Code dann mit Ihrer eigenen Banking-App, um die Angaben zu prüfen, bevor Sie ihn weitergeben.</li>
</ol>

<h2>Statisch oder dynamisch?</h2>
<table>
    <thead>
        <tr><th></th><th>Statisch</th><th>Dynamisch</th></tr>
    </thead>
    <tbody>
        <tr><td>Enthält</td><td>Bank und Kontonummer</td><td>Bank, Kontonummer und Betrag</td></tr>
        <tr><td>Betrag</td><td>Der Zahler tippt ihn ein</td><td>Wird für den Zahler ausgefüllt</td></tr>
        <tr><td>Am besten für</td><td>Ein Schild an der Ladenkasse, einen Marktstand oder eine Trinkgeldkasse</td><td>Rechnungen, Online-Bestellungen, Miete und geteilte Rechnungen</td></tr>
        <tr><td>Wiederverwendung</td><td>Einmal drucken, für jede Zahlung nutzen</td><td>Für jeden Betrag einen neuen Code erstellen</td></tr>
    </tbody>
</table>
<p>Beide Typen können eine Transaktions-ID und einen Verwendungszweck enthalten. Die Transaktions-ID wird an den Anfang des Verwendungszwecks gesetzt, sodass sie auf Ihrem Kontoauszug erscheint und Sie jede Zahlung der passenden Bestellung zuordnen können.</p>

<h2>Was in einem QR-Code für Banküberweisungen steckt</h2>
<p>Der Code enthält Text im EMVCo-Format, das Banken weltweit verwenden, mit diesen Feldern:</p>
<ul>
    <li>Die NAPAS-Scheme-ID und die 6-stellige Bankkennung (BIN) der Bank, zum Beispiel <code>970436</code> für Vietcombank.</li>
    <li>Ihre Kontonummer und den Servicecode für eine Überweisung auf ein Konto.</li>
    <li>Die Währung (vietnamesischer Dong) und das Land (Vietnam).</li>
    <li>Bei einem dynamischen Code den Betrag.</li>
    <li>Die Transaktions-ID im Referenzfeld und den Verwendungszweck, sofern Sie sie angeben.</li>
    <li>Eine Prüfsumme, damit Banking-Apps erkennen, ob der Code beschädigt oder verändert wurde.</li>
</ul>

<h2>Tipps</h2>
<ul>
    <li>Scannen Sie einen neuen Code immer zuerst mit Ihrer eigenen Banking-App und prüfen Sie den angezeigten Kontoinhaber.</li>
    <li>Verwenden Sie die Kontonummer aus Ihrer Banking-App, nicht Ihre Kartennummer.</li>
    <li>Halten Sie den Verwendungszweck kurz und ohne Akzente. Akzente werden automatisch entfernt.</li>
    <li>Wenn Sie einen statischen Code für eine Ladentheke ausdrucken, machen Sie ihn mindestens 3 cm breit und achten Sie darauf, dass er flach und sauber bleibt.</li>
</ul>

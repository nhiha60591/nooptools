{{-- vietqr-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zahlungen per Banküberweisung mit einem QR-Code erhalten</h2>
<p>VietQR ist der nationale QR-Standard für Banküberweisungen in Vietnam und wird von NAPAS betrieben. Der Zahler scannt Ihren Code in seiner Banking-App, sieht Ihre Bank, Ihr Konto und Ihren Namen bereits ausgefüllt und bestätigt die Überweisung. So gibt es keine Tippfehler und keine Gebühren für den QR-Code.</p>
<p>Dieses Tool erstellt VietQR-Codes direkt in Ihrem Browser. Ihre Kontonummer und Beträge werden nie an unsere Server gesendet, und die Codes laufen nicht ab.</p>

<h2>So verwenden Sie das Tool</h2>
<ol>
    <li>Wählen Sie Ihre <strong>Bank</strong> und geben Sie Ihre <strong>Kontonummer</strong> ein.</li>
    <li>Wählen Sie den <strong>Typ</strong>: <strong>Statisch</strong>, damit der Zahler den Betrag selbst eingibt, oder <strong>Dynamisch</strong>, um den Betrag im Code zu hinterlegen.</li>
    <li>Geben Sie bei einem dynamischen Code den <strong>Betrag (VND)</strong> ein. Auf Wunsch ergänzen Sie einen <strong>Verwendungszweck</strong>, zum Beispiel eine Bestellnummer.</li>
    <li>Wählen Sie den Stil der <strong>Punkte</strong> und <strong>Ecken</strong>, die <strong>Farbe</strong> und das <strong>Format</strong> des Bildes.</li>
    <li>Klicken Sie auf <strong>Herunterladen</strong> und scannen Sie den Code anschließend mit Ihrer eigenen Banking-App, um die Angaben zu prüfen, bevor Sie ihn weitergeben.</li>
</ol>

<h2>Statisch oder dynamisch?</h2>
<table>
    <thead>
        <tr><th></th><th>Statisch</th><th>Dynamisch</th></tr>
    </thead>
    <tbody>
        <tr><td>Enthält</td><td>Bank und Kontonummer</td><td>Bank, Kontonummer und Betrag</td></tr>
        <tr><td>Betrag</td><td>Der Zahler gibt ihn selbst ein</td><td>Wird für den Zahler automatisch eingetragen</td></tr>
        <tr><td>Ideal für</td><td>Ein Schild an der Ladentheke, einen Marktstand oder eine Trinkgeldkasse</td><td>Rechnungen, Online-Bestellungen, Miete und gemeinsame Rechnungen</td></tr>
        <tr><td>Wiederverwendung</td><td>Einmal drucken, für jede Zahlung nutzen</td><td>Für jeden Betrag einen neuen Code erstellen</td></tr>
    </tbody>
</table>
<p>Beide Typen können einen Verwendungszweck enthalten. Tragen Sie dort eine Bestell- oder Rechnungsnummer ein, damit Sie jede Zahlung auf Ihrem Kontoauszug zuordnen können.</p>

<h2>Was in einem VietQR-Code steckt</h2>
<p>Der Code enthält Text im EMVCo-Format, das Banken weltweit verwenden, mit diesen Feldern:</p>
<ul>
    <li>Die VietQR-Kennung und die 6-stellige Bankkennzahl (BIN) der Bank, zum Beispiel <code>970436</code> für Vietcombank.</li>
    <li>Ihre Kontonummer und den Servicecode für eine Überweisung auf ein Konto.</li>
    <li>Die Währung (vietnamesischer Dong) und das Land (Vietnam).</li>
    <li>Bei einem dynamischen Code den Betrag sowie den Verwendungszweck, falls Sie einen angeben.</li>
    <li>Eine Prüfsumme, damit Banking-Apps erkennen, ob der Code beschädigt oder verändert wurde.</li>
</ul>

<h2>Tipps</h2>
<ul>
    <li>Scannen Sie einen neuen Code immer zuerst mit Ihrer eigenen Banking-App und prüfen Sie den angezeigten Kontoinhaber.</li>
    <li>Verwenden Sie die Kontonummer aus Ihrer Banking-App, nicht Ihre Kartennummer.</li>
    <li>Halten Sie den Verwendungszweck kurz und ohne Akzente. Akzente werden automatisch entfernt.</li>
    <li>Wenn Sie einen statischen Code für eine Ladentheke ausdrucken, machen Sie ihn mindestens 3 cm breit und halten Sie ihn glatt und sauber.</li>
</ul>

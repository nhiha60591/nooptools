{{-- qr-code-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR-Code aus beliebigem Text erstellen</h2>
<p>Ein QR-Code ist ein quadratischer Barcode, den Handykameras lesen können. Beim Scannen öffnet sich eine Website, ein WLAN-Netzwerk wird verbunden, ein Kontakt wird gespeichert oder eine Nachricht wird angezeigt. Gib deinen Inhalt ein oder füge ihn ein, und der QR-Code erscheint sofort und ist bereit zum Download.</p>
<p>Die Codes sind statisch: Dein Inhalt ist direkt im Muster gespeichert. Sie laufen nie ab, haben keine Scan-Limits und leiten niemanden über einen Tracking-Link um. Alles wird in deinem Browser erstellt, daher wird nichts von dem, was du eingibst, an unsere Server gesendet.</p>

<h2>So funktioniert es</h2>
<ol>
    <li>Füge links einen Link ein oder tippe deinen Text. Für WLAN, Kontakte und mehr nutze eines der unten gezeigten Formate.</li>
    <li>Wähle <strong>SVG</strong> für Druck und Design-Programme oder <strong>PNG</strong> für Dokumente, Chats und Websites.</li>
    <li>Lege die <strong>Größe (px)</strong> und den <strong>Rand</strong> um den Code fest.</li>
    <li>Gestalte ihn: Wähle die Formen für <strong>Punkte</strong>, <strong>Ecken</strong> und <strong>Eckpunkte</strong>, bestimme <strong>Farbe</strong> und <strong>Hintergrund</strong> und füge bei Bedarf dein <strong>Logo</strong> hinzu.</li>
    <li>Klicke auf <strong>Herunterladen</strong>, um das Bild zu speichern, oder auf <strong>Kopieren</strong>, um den SVG-Code oder die PNG-Data-URL zu kopieren.</li>
    <li>Scanne den Code mit deinem Handy, bevor du ihn druckst oder teilst.</li>
</ol>

<h2>Was in einen QR-Code passt</h2>
<p>Handys erkennen diese Formate und bieten die passende Aktion an, zum Beispiel das Verbinden mit dem Netzwerk oder das Anrufen der Nummer.</p>
<table>
    <thead>
        <tr><th>Typ</th><th>Einzugebender Text</th></tr>
    </thead>
    <tbody>
        <tr><td>Website</td><td><code>https://example.com</code></td></tr>
        <tr><td>WLAN-Netzwerk</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-Mail</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Anruf</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Standort</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Visitenkarte</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Reiner Text</td><td>Beliebiger Text in jeder Sprache</td></tr>
    </tbody>
</table>
<p>Verwende für WLAN <code>T:WPA</code> für WPA- und WPA2-Netzwerke, <code>T:WEP</code> für ältere Netzwerke oder <code>T:nopass</code> für ein offenes Netzwerk. Setze im Netzwerknamen oder Passwort vor jedes <code>;</code>, <code>,</code>, <code>:</code> oder <code>\</code> einen Backslash.</p>

<h2>QR-Code gestalten</h2>
<table>
    <thead>
        <tr><th>Option</th><th>Auswahl</th></tr>
    </thead>
    <tbody>
        <tr><td>Punkte</td><td>Quadratisch, Abgerundet (benachbarte Punkte verschmelzen zu weichen Formen) oder Punkte (runde Punkte)</td></tr>
        <tr><td>Ecken</td><td>Quadratisch, Abgerundet oder Kreis für die drei großen Quadrate in den Ecken</td></tr>
        <tr><td>Eckpunkte</td><td>Quadratisch, Abgerundet oder Kreis für den Punkt in jedem Eckquadrat</td></tr>
        <tr><td>Transparenter Hintergrund</td><td>Lässt den Hintergrund leer, sodass du den Code auf deinem eigenen Design platzieren kannst</td></tr>
        <tr><td>Logo</td><td>Ein Bild von deinem Gerät, das in der Mitte auf einer kleinen Unterlage platziert wird; mit <strong>Logogröße (%)</strong> legst du die Breite fest</td></tr>
    </tbody>
</table>
<p>Wenn du ein Logo hinzufügst, verwendet der Code immer die hohe Fehlerkorrektur, damit er trotz der teilweisen Überdeckung durch das Logo lesbar bleibt. Dein Logo wird in deinem Browser gelesen und niemals hochgeladen.</p>

<h2>Fehlerkorrekturstufen</h2>
<p>QR-Codes speichern zusätzliche Wiederherstellungsdaten und bleiben daher lesbar, wenn ein Teil des Codes beschädigt oder verdeckt ist. Eine höhere Stufe ist robuster, macht den Code aber dichter.</p>
<table>
    <thead>
        <tr><th>Stufe</th><th>Wiederherstellbar</th><th>Am besten für</th></tr>
    </thead>
    <tbody>
        <tr><td>Niedrig (L)</td><td>Etwa 7 %</td><td>Lange Texte, die auf Bildschirmen angezeigt werden</td></tr>
        <tr><td>Mittel (M)</td><td>Etwa 15 %</td><td>Die meisten Anwendungen</td></tr>
        <tr><td>Quartil (Q)</td><td>Etwa 25 %</td><td>Gedruckte Codes, die sich abnutzen können</td></tr>
        <tr><td>Hoch (H)</td><td>Etwa 30 %</td><td>Kleine Drucke, raue Oberflächen oder ein Logo im Code</td></tr>
    </tbody>
</table>

<h2>Tipps für Codes, die jedes Mal funktionieren</h2>
<ul>
    <li>Achte auf starken Kontrast: ein dunkler Code auf hellem Hintergrund. Invertierte oder blasse Codes werden von vielen Handys nicht erkannt.</li>
    <li>Platziere den Code bei transparentem Hintergrund auf einer hellen, einfarbigen Fläche, nicht auf einem Foto oder dunklen Untergrund.</li>
    <li>Lass um den Code einen Rand von mindestens 4 Modulen. Scanner brauchen diese Ruhezone, um ihn zu finden.</li>
    <li>Drucke ihn mindestens 2 cm breit, und größer, wenn er aus der Entfernung gescannt werden soll.</li>
    <li>Kürzere Inhalte ergeben einen einfacheren Code. Verwende einen Kurzlink statt einer langen URL mit Tracking-Parametern.</li>
    <li>Nutze SVG, wenn du groß druckst, damit die Kanten scharf bleiben.</li>
</ul>

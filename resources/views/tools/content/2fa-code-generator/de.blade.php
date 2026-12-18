{{-- 2fa-code-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>2FA-Code aus dem geheimen Schlüssel erzeugen</h2>
<p>Die Zwei-Faktor-Authentifizierung (2FA) verlangt einen 6-stelligen Code, der sich alle 30 Sekunden ändert. Authenticator-Apps erzeugen diesen Code aus einem geheimen Schlüssel, und dieses Tool tut das auch. Füge den Schlüssel ein, und der aktuelle Code erscheint zusammen mit einem Countdown bis zum nächsten.</p>
<p>Alles läuft in deinem Browser. Dein Geheimnis wird weder an unsere Server gesendet noch gespeichert.</p>

<h2>So geht's</h2>
<ol>
    <li>Kopiere den geheimen 2FA-Schlüssel von der Website, die du einrichtest, oder aus deinem Backup.</li>
    <li>Füge ihn links ein. Du kannst auch einen <code>otpauth://</code>-Link oder mehrere Schlüssel einfügen, einen pro Zeile.</li>
    <li>Kopiere den Code, bevor der Countdown abläuft. Ein neuer Code erscheint automatisch.</li>
    <li>Ändere <strong>Stellen</strong>, <strong>Zeitraum (Sekunden)</strong> oder <strong>Algorithmus</strong> nur, wenn die Website abweichende Einstellungen verlangt.</li>
</ol>

<h2>Was du einfügen kannst</h2>
<table>
    <thead>
        <tr><th>Eingabe</th><th>Beispiel</th></tr>
    </thead>
    <tbody>
        <tr><td>Geheimer Schlüssel</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Geheimer Schlüssel mit Leerzeichen</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>otpauth://-Link aus einem QR-Code</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Einstellungen in einem <code>otpauth://</code>-Link, etwa Stellen oder Zeitraum, haben Vorrang vor den Optionen.</p>

<h2>So funktionieren 2FA-Codes</h2>
<p>Die Codes folgen dem TOTP-Standard (RFC 6238), den Google Authenticator, Microsoft Authenticator, Authy und die meisten Websites nutzen.</p>
<ol>
    <li>Der geheime Schlüssel wird von Base32 in Bytes dekodiert, die du und die Website gemeinsam kennt.</li>
    <li>Die aktuelle Zeit wird in 30-Sekunden-Schritte unterteilt, sodass alle dieselbe Schrittnummer erhalten.</li>
    <li>Ein HMAC-SHA1 der Schrittnummer, mit dem Geheimnis als Schlüssel, wird auf eine 6-stellige Zahl gekürzt.</li>
    <li>Die Website führt dieselbe Berechnung durch. Stimmen die Zahlen überein, bist du angemeldet.</li>
</ol>
<p>Da nur die Uhrzeit und das Geheimnis benötigt werden, funktionieren die Codes auch offline. Die Uhr deines Geräts muss allerdings stimmen.</p>

<h2>Schütze dein Geheimnis</h2>
<ul>
    <li>Ein 2FA-Geheimnis ist so sensibel wie ein Passwort. Wer es kennt, kann deine Codes erzeugen.</li>
    <li>Bewahre Backups in einem Passwortmanager oder einer verschlüsselten Notiz auf, niemals in einer unverschlüsselten E-Mail oder im Chat.</li>
    <li>Füge Geheimnisse nur in Tools ein, die in deinem Browser laufen, wie dieses.</li>
</ul>

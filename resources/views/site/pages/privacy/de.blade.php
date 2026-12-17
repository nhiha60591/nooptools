{{-- privacy page content (de). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Diese Erklärung beschreibt, welche Informationen {{ config('app.name') }} („wir“) erfasst, wenn du {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (die „Website“) nutzt, warum wir sie erfassen und welche Wahlmöglichkeiten du hast.</p>

<h2>Kurz gesagt</h2>
<ul>
    <li>Die Tools laufen in deinem Browser. <strong>Was du in ein Tool tippst, einfügst oder öffnest, wird auf deinem Gerät verarbeitet und nie an unsere Server gesendet.</strong></li>
    <li>Mit deiner Einwilligung, wo das Gesetz sie verlangt, nutzen wir Google Analytics, um Besuche zu zählen und zu sehen, welche Tools verwendet werden.</li>
    <li>Wenn du ein Konto anlegst, speichern wir die dafür nötigen Angaben.</li>
    <li>Wir verkaufen deine personenbezogenen Daten nicht.</li>
</ul>

<h2>Daten, die du in Tools eingibst</h2>
<p>Text, Dateien, Bilder und Einstellungen, die du in ein Tool eingibst, werden von Code verarbeitet, der in deinem Browser läuft. Wir laden sie nicht hoch, speichern sie nicht und protokollieren sie nicht. Manche Tools speichern deine letzte Eingabe oder Einstellungen im lokalen Speicher deines Browsers, damit sie beim nächsten Besuch noch da sind; du kannst sie jederzeit in den Browsereinstellungen löschen.</p>

<h2>Automatisch erfasste Informationen</h2>
<h3>Server-Logs</h3>
<p>Wie die meisten Websites protokolliert unsere Hosting-Infrastruktur grundlegende Anfragedaten wie deine IP-Adresse, den Browsertyp, die aufgerufene Seite und den Zeitpunkt. Wir nutzen sie, um die Website sicher und funktionsfähig zu halten, und bewahren sie nur so lange auf, wie es dafür nötig ist.</p>

<h3>Analyse</h3>
<p>Wir nutzen Google Analytics, geladen über den Google Tag Manager, um zu verstehen, wie die Website genutzt wird: etwa welche Seiten besucht werden, woher die Besucher ungefähr kommen und welche Geräte sie nutzen. So entscheiden wir, welche Tools wir verbessern. Google Analytics erhält nicht die Inhalte, die du in Tools eingibst.</p>
<p>Besucher aus dem Europäischen Wirtschaftsraum, dem Vereinigten Königreich und der Schweiz werden nicht mit Analyse-Cookies erfasst, es sei denn, sie stimmen im Cookie-Banner zu. Alle können Analyse-Cookies im Banner akzeptieren oder ablehnen und ihre Wahl später über den Link „Cookie-Einstellungen“ in der Fußzeile ändern. Werden Analyse-Cookies abgelehnt, kann Google weiterhin grundlegende, cookielose Signale erhalten, die dich nicht identifizieren. Mehr dazu, <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">wie Google Informationen von Websites nutzt, die Google-Dienste verwenden</a>.</p>

<h2>Cookies und lokaler Speicher</h2>
<table>
    <thead>
        <tr><th>Name</th><th>Zweck</th><th>Art</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Merkt sich die gewählte Sprache</td><td>Notwendig</td></tr>
        <tr><td>Sitzung und <code>XSRF-TOKEN</code></td><td>Halten dich angemeldet und schützen Formulare vor Fälschung</td><td>Notwendig</td></tr>
        <tr><td>Darstellung, Cookie-Wahl und Tool-Einstellungen (lokaler Speicher)</td><td>Merken sich Dunkelmodus, deine Cookie-Wahl und Tool-Einstellungen</td><td>Notwendig</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: unterscheidet Besucher und Sitzungen</td><td>Analyse, nur mit Einwilligung, wo erforderlich</td></tr>
    </tbody>
</table>

<h2>Konten</h2>
<p>Alle Tools funktionieren ohne Konto. Wenn du dich registrierst, speichern wir deinen Namen, deine E-Mail-Adresse, ein sicher gehashtes Passwort und, falls aktiviert, Angaben zur Zwei-Faktor-Authentifizierung und zu Passkeys. Wir nutzen diese Daten nur, um dein Konto bereitzustellen, es zu schützen und dir Nachrichten dazu zu senden, etwa zur E-Mail-Bestätigung oder zum Zurücksetzen des Passworts. Du kannst dein Konto jederzeit in den Kontoeinstellungen löschen; dabei werden diese Daten entfernt.</p>

<h2>Rechtsgrundlagen</h2>
<p>Wo die DSGVO oder vergleichbare Gesetze gelten, stützen wir uns bei Analyse-Cookies auf deine Einwilligung, bei Konten auf die Erfüllung unserer Vereinbarung mit dir und bei Server-Logs und notwendigen Cookies auf unser berechtigtes Interesse an einer sicheren, funktionierenden Website.</p>

<h2>Weitergabe</h2>
<p>Wir geben Daten nur an Dienstleister weiter, die uns beim Betrieb der Website helfen, etwa unseren Hosting-Anbieter, unseren E-Mail-Versanddienst und Google für die Analyse, und nur soweit es für deren Leistungen nötig ist. Außerdem können wir Daten offenlegen, wenn das Gesetz es verlangt. Wir verkaufen oder vermieten keine personenbezogenen Daten. Manche Dienstleister verarbeiten Daten möglicherweise außerhalb deines Landes, mit den nach geltendem Recht erforderlichen Garantien.</p>

<h2>Speicherdauer</h2>
<p>Kontodaten werden gespeichert, bis du dein Konto löschst. Server-Logs werden für einen begrenzten Zeitraum zu Sicherheits- und Fehleranalysezwecken aufbewahrt. Analysedaten werden gemäß der in Google Analytics eingestellten Aufbewahrungsdauer gespeichert.</p>

<h2>Deine Rechte</h2>
<p>Je nach Wohnort hast du möglicherweise das Recht, deine personenbezogenen Daten einzusehen, zu berichtigen, zu löschen oder zu exportieren, der Nutzung zu widersprechen oder sie einschränken zu lassen und deine Einwilligung jederzeit zu widerrufen. Du kannst dich auch bei deiner Datenschutzaufsichtsbehörde beschweren. Für eine Anfrage schreibe uns an <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Kinder</h2>
<p>Die Website richtet sich nicht an Kinder unter 13 Jahren bzw. unter 16 Jahren, wo das örtliche Recht ein höheres Alter vorsieht, und wir erfassen wissentlich keine personenbezogenen Daten von ihnen. Konten sind nicht für sie gedacht.</p>

<h2>Änderungen dieser Erklärung</h2>
<p>Wir können diese Erklärung anpassen, wenn sich die Website ändert. Wir aktualisieren dann das Datum „Zuletzt aktualisiert“ oben und bemühen uns bei wesentlichen Änderungen in angemessener Weise, dich zu informieren.</p>

<h2>Kontakt</h2>
<p>Fragen zu dieser Erklärung? Schreibe an <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Weicht eine Übersetzung dieser Erklärung von der englischen Fassung ab, ist die englische Fassung maßgeblich.</p>

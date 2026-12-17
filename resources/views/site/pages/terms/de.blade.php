{{-- terms page content (de). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Diese Bedingungen gelten für deine Nutzung von {{ config('app.name') }} (die „Website“) und ihrer Tools. Mit der Nutzung der Website stimmst du ihnen zu. Wenn du nicht einverstanden bist, nutze die Website bitte nicht.</p>

<h2>Nutzung der Tools</h2>
<p>Die Tools sind für private und gewerbliche Zwecke kostenlos. Du behältst alle Rechte an den Inhalten, die du in ein Tool eingibst, und an den Ergebnissen. Da die Tools in deinem Browser laufen, bist du für die Daten verantwortlich, die du damit verarbeitest.</p>

<h2>Zulässige Nutzung</h2>
<p>Bitte unterlasse es,</p>
<ul>
    <li>die Website zu nutzen, um Gesetze zu brechen oder Rechte anderer zu verletzen;</li>
    <li>die Website oder ihre Infrastruktur zu stören, zu überlasten oder unbefugt darauf zuzugreifen;</li>
    <li>die Website in einem Umfang auszulesen oder zu kopieren, der ihre Verfügbarkeit beeinträchtigt, oder ihre Seiten als deine eigenen auszugeben.</li>
</ul>

<h2>Konten</h2>
<p>Wenn du ein Konto anlegst, schütze deine Zugangsdaten und informiere uns, wenn du vermutest, dass jemand anderes es genutzt hat. Du bist für die Aktivitäten in deinem Konto verantwortlich. Wir können Konten sperren oder schließen, die gegen diese Bedingungen verstoßen. Du kannst dein Konto jederzeit in den Kontoeinstellungen löschen.</p>

<h2>Ergebnisse ohne Gewähr</h2>
<p>Wir geben uns viel Mühe, dass die Tools korrekt arbeiten, doch Umrechnungen, Berechnungen, erzeugte Werte und andere Ergebnisse können Fehler enthalten. Prüfe wichtige Ergebnisse, bevor du dich darauf verlässt – besonders bei finanziellen, rechtlichen, medizinischen, sicherheitsrelevanten oder IT-Sicherheitsentscheidungen. Werte aus Generatoren wie Passwörter und Kennungen erzeugt dein Browser; beurteile selbst, ob sie deinen Sicherheitsanforderungen genügen.</p>
<p>Die Website und ihre Tools werden „wie besehen“ und „wie verfügbar“ bereitgestellt, ohne ausdrückliche oder stillschweigende Gewährleistung jeglicher Art, einschließlich der Richtigkeit, der Eignung für einen bestimmten Zweck und der Nichtverletzung von Rechten.</p>

<h2>Haftungsbeschränkung</h2>
<p>Soweit gesetzlich zulässig, haftet {{ config('app.name') }} nicht für indirekte, zufällige, besondere, Folge- oder Strafschäden oder für Daten-, Gewinn- oder Umsatzverluste, die aus deiner Nutzung oder der Unmöglichkeit der Nutzung der Website oder ihrer Tools entstehen. Nichts in diesen Bedingungen beschränkt eine Haftung, die nach geltendem Recht nicht beschränkt werden kann.</p>

<h2>Unsere Inhalte</h2>
<p>Design, Texte, Code und Marke der Website gehören {{ config('app.name') }} und seinen Lizenzgebern. Du darfst auf jede Seite der Website verlinken.</p>

<h2>Links und Dienste Dritter</h2>
<p>Die Website kann auf andere Websites verlinken und nutzt Dienste Dritter, die in unserer <a href="{{ route('site.privacy') }}">Datenschutzerklärung</a> beschrieben sind. Für Inhalte und Praktiken anderer Websites sind wir nicht verantwortlich.</p>

<h2>Änderungen</h2>
<p>Wir können die Website ändern, Tools hinzufügen oder entfernen und diese Bedingungen aktualisieren. Dann ändern wir das Datum „Zuletzt aktualisiert“ oben. Wenn du die Website nach einer Änderung weiter nutzt, akzeptierst du die aktualisierten Bedingungen.</p>

<h2>Kontakt</h2>
<p>Fragen zu diesen Bedingungen? Schreibe an <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Weicht eine Übersetzung dieser Bedingungen von der englischen Fassung ab, ist die englische Fassung maßgeblich.</p>

{{-- about page content (de). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} ist eine Sammlung kleiner, kostenloser Tools für alltägliche Aufgaben: Code formatieren und validieren, Einheiten, Farben und Datumsangaben umrechnen, Daten kodieren und dekodieren, Testwerte erzeugen und Text bereinigen.</p>
<p>{{ config('app.name') }} (auch Noop Tools geschrieben) ist ein unabhängiges Projekt und steht in keiner Verbindung zu nopTools oder nopCommerce.</p>

<h2>Gemacht, um nicht im Weg zu stehen</h2>
<ul>
    <li><strong>Schnell.</strong> Jedes Tool öffnet sich sofort und aktualisiert sich während du tippst. Nichts zu installieren, kein Konto nötig.</li>
    <li><strong>Kostenlos.</strong> Alle Tools sind kostenlos und ohne Nutzungslimit.</li>
    <li><strong>In vielen Sprachen.</strong> Die Website ist in {{ count(config('app.supported_locales')) }} Sprachen übersetzt, damit mehr Menschen sie in ihrer eigenen Sprache nutzen können.</li>
</ul>

<h2>Datenschutz von Anfang an</h2>
<p>Die Tools laufen vollständig in deinem Browser. Text, Dateien und Werte, die du eingibst, werden auf deinem eigenen Gerät verarbeitet und nie auf unsere Server hochgeladen. Deshalb kannst du die Tools bedenkenlos mit Code, Logs und anderen Daten nutzen, die du lieber nicht teilst.</p>
<p>Wir verwenden Google Analytics – nur mit deiner Einwilligung, wo das Gesetz sie verlangt –, um zu sehen, welche Tools nützlich sind. Die <a href="{{ route('site.privacy') }}">Datenschutzerklärung</a> erklärt genau, was erfasst wird.</p>

<h2>Kontakt</h2>
<p>Einen Fehler gefunden, eine holprige Übersetzung entdeckt oder eine Idee für ein neues Tool? Wir freuen uns über deine Nachricht über die <a href="{{ route('site.contact') }}">Kontaktseite</a>.</p>

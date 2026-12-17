{{-- contact page content (de). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Wir lesen jede Nachricht. Am schnellsten erreichst du uns per E-Mail:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Was du angeben solltest</h2>
<ul>
    <li><strong>Fehlermeldungen:</strong> die Adresse des Tools, deine Eingabe, was du erwartet hast und was stattdessen passiert ist. Bitte keine sensiblen Daten mitschicken.</li>
    <li><strong>Übersetzungskorrekturen:</strong> die Seite, die Sprache und deinen Formulierungsvorschlag.</li>
    <li><strong>Ideen für Tools:</strong> was du erreichen möchtest und wie du es heute machst.</li>
    <li><strong>Datenschutzanfragen:</strong> die E-Mail-Adresse deines Kontos, falls vorhanden, und was wir tun sollen. Deine Rechte findest du in der <a href="{{ route('site.privacy') }}">Datenschutzerklärung</a>.</li>
</ul>

<p>Wir antworten in der Regel innerhalb weniger Werktage. Wir antworten auf Englisch und nutzen für andere Sprachen gegebenenfalls Übersetzungstools.</p>

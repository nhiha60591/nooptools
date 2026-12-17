{{-- json-multiline-string page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mehrzeiligen Text in JSON einfügen</h2>
<p>Vorlagen, SQL-Abfragen, E-Mail-Texte und Prompts müssen oft in einen JSON-Wert. JSON erlaubt keine Zeilenumbrüche in Strings, deshalb müssen sie escapt werden. Füge den Text ein und erhalte einen gültigen JSON-String.</p>

<h2>Was kannst du damit machen?</h2>
<ul>
    <li>Zeilenumbrüche, Tabs, Anführungszeichen und Backslashes escapen.</li>
    <li>Festlegen, ob das Ergebnis in Anführungszeichen gesetzt wird.</li>
    <li>Einen JSON-String wieder in lesbaren Text zurückwandeln.</li>
    <li>Alle Sprachen und Emojis bleiben unverändert erhalten.</li>
</ul>

<h2>So funktioniert’s</h2>
<ol>
    <li>Füge deinen Text in das Eingabefeld ein.</li>
    <li>Wähle „Kodieren“ oder „Dekodieren“.</li>
    <li>Kopiere das Ergebnis in dein JSON.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

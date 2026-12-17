{{-- case-converter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Text zwischen Schreibweisen umwandeln</h2>
<p>Benenne Variablen, Spalten und Schlüssel in Sekunden um. Füge einen Namen pro Zeile ein und wandle alle in camelCase, snake_case, kebab-case oder eine andere Schreibweise um. Das Tool trennt Wörter auch bei gemischten Eingaben wie <code>getUserByID</code> oder <code>HTTP response</code> korrekt.</p>

<h2>Was kannst du mit diesem Tool machen?</h2>
<ul>
    <li>In camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, Kleinbuchstaben oder GROSSBUCHSTABEN umwandeln.</li>
    <li>Eine ganze Liste auf einmal umwandeln: Jede Zeile wird einzeln umgewandelt.</li>
    <li>Jede Sprache verwenden, auch mit Akzenten und Umlauten.</li>
</ul>

<h2>So wandelst du die Schreibweise um</h2>
<ol>
    <li>Füge deinen Text in das Eingabefeld ein, einen Namen pro Zeile.</li>
    <li>Wähle die Schreibweise.</li>
    <li>Kopiere das Ergebnis.</li>
</ol>

<h2>Schreibweisen im Überblick</h2>
<table>
    <thead><tr><th>Schreibweise</th><th>Beispiel</th><th>Üblich bei</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variablen in JavaScript und Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Klassen- und Komponentennamen</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby und Datenbankspalten</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URLs, CSS-Klassen und Dateinamen</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Konstanten und Umgebungsvariablen</td></tr>
    </tbody>
</table>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

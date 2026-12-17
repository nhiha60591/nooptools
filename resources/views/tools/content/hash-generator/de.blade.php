{{-- hash-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>MD5-, SHA-1-, SHA-256- und SHA-512-Hashes erzeugen</h2>
<p>Eine Hashfunktion verwandelt beliebigen Text in einen Fingerabdruck mit fester Länge. Dieselbe Eingabe ergibt immer denselben Hash, und schon die Änderung eines einzigen Buchstabens führt zu einem völlig anderen. Mit Hashes kannst du Dateien und Strings vergleichen, Downloads prüfen oder Cache-Schlüssel erstellen.</p>

<h2>Was kannst du mit diesem Hash-Generator machen?</h2>
<ul>
    <li>MD5, SHA-1, SHA-256, SHA-384 und SHA-512 deines Textes auf einen Schlag erhalten.</li>
    <li>Text in jeder Sprache und Emojis hashen: Der Text wird zuerst als UTF-8 kodiert, wie es die meisten Programmiersprachen tun.</li>
    <li>Die Hashes in Klein- oder Großbuchstaben als Hexadezimalwerte anzeigen.</li>
</ul>

<h2>So erzeugst du einen Hash</h2>
<ol>
    <li>Füge deinen Text in den Eingabebereich ein oder klicke auf „Datei öffnen“.</li>
    <li>Kopiere den benötigten Hash aus dem Ausgabebereich.</li>
</ol>

<h2>Welchen Hash sollte ich verwenden?</h2>
<p>Verwende für alles, was mit Sicherheit zu tun hat, SHA-256 oder stärker. MD5 und SHA-1 gelten für Sicherheitszwecke als gebrochen, eignen sich aber weiterhin als schnelle Prüfsummen. Zum Speichern von Passwörtern solltest du keinen dieser Hashes allein verwenden, sondern einen langsamen Passwort-Hash wie bcrypt oder Argon2.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

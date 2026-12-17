{{-- json-formatter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON formatieren, validieren und minifizieren</h2>
<p>Füge JSON aus einer API-Antwort, einer Logzeile oder einer Konfigurationsdatei ein und erhalte es sauber eingerückt und gut lesbar zurück. Der Formatter prüft außerdem, ob das JSON gültig ist, und zeigt dir, an welcher Stelle es fehlerhaft ist.</p>

<h2>Was kannst du mit diesem JSON Formatter machen?</h2>
<ul>
    <li>JSON übersichtlich formatieren – mit 2 Leerzeichen, 4 Leerzeichen oder Tabs.</li>
    <li>JSON auf eine einzige Zeile minifizieren, um Platz in Requests und im Speicher zu sparen.</li>
    <li>Objektschlüssel alphabetisch sortieren, damit sich zwei Dokumente leichter vergleichen lassen.</li>
    <li>Syntaxfehler schnell finden: Die Meldung nennt Zeile und Spalte des Problems.</li>
    <li>Eine <code>.json</code>-Datei von deinem Computer öffnen und das Ergebnis herunterladen.</li>
</ul>

<h2>So formatierst du JSON</h2>
<ol>
    <li>Füge dein JSON in das Eingabefeld ein oder klicke auf „Datei öffnen“.</li>
    <li>Wähle „Formatieren“ oder „Minifizieren“ und die gewünschte Einrückung.</li>
    <li>Aktiviere „Schlüssel sortieren“, wenn die Schlüssel alphabetisch geordnet sein sollen.</li>
    <li>Kopiere das Ergebnis oder lade es als <code>.json</code>-Datei herunter.</li>
</ol>

<h2>Häufige JSON-Fehler</h2>
<table>
    <thead><tr><th>Fehler</th><th>Lösung</th></tr></thead>
    <tbody>
        <tr><td>Komma am Ende: <code>[1, 2,]</code></td><td>Entferne das Komma nach dem letzten Element.</td></tr>
        <tr><td>Einfache Anführungszeichen: <code>{'a': 1}</code></td><td>Verwende doppelte Anführungszeichen für Schlüssel und Strings.</td></tr>
        <tr><td>Schlüssel ohne Anführungszeichen: <code>{a: 1}</code></td><td>Setze jeden Schlüssel in doppelte Anführungszeichen.</td></tr>
        <tr><td>Kommentare: <code>// note</code></td><td>Entferne sie. JSON erlaubt keine Kommentare.</td></tr>
    </tbody>
</table>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

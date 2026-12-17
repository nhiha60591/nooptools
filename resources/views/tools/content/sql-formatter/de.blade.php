{{-- sql-formatter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL-Abfragen formatieren</h2>
<p>Füge eine lange, einzeilige Abfrage aus deinem Code, einem ORM-Log oder einem Slow-Query-Report ein und erhalte sauberes SQL mit einer Klausel pro Zeile. Lesbares SQL lässt sich leichter prüfen, debuggen und in einen Pull-Request einfügen.</p>

<h2>Was kann dieser SQL Formatter?</h2>
<ul>
    <li>Formatieren für Standard-SQL, MySQL, PostgreSQL, SQLite, SQL Server oder Oracle PL/SQL.</li>
    <li>Schlüsselwörter in GROSSBUCHSTABEN oder Kleinbuchstaben schreiben oder so lassen, wie sie eingegeben wurden.</li>
    <li>Einrückung mit 2 Leerzeichen, 4 Leerzeichen oder Tabs.</li>
    <li>Mehrere durch Semikolons getrennte Anweisungen auf einmal formatieren.</li>
</ul>

<h2>So formatierst du SQL</h2>
<ol>
    <li>Füge dein SQL in das Eingabefeld ein oder klicke auf „Datei öffnen“, um eine <code>.sql</code>-Datei zu laden.</li>
    <li>Wähle den Dialekt deiner Datenbank, die Schreibweise der Schlüsselwörter und die Einrückung.</li>
    <li>Kopiere das Ergebnis oder lade es als <code>.sql</code>-Datei herunter.</li>
</ol>

<h2>Gut zu wissen</h2>
<p>Der Formatter ändert nur Leerzeichen, Zeilenumbrüche und die Groß- und Kleinschreibung von Schlüsselwörtern. Er führt deine Abfrage nie aus und verbindet sich mit keiner Datenbank. Daher kann er nicht erkennen, ob Tabellen oder Spalten existieren.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

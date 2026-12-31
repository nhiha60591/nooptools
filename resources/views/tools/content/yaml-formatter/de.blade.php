{{-- yaml-formatter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sauberes YAML, auf das du dich verlassen kannst</h2>
<p>YAML hängt von der Einrückung ab, deshalb kann ein einziges falsches Leerzeichen eine Konfigurationsdatei unbrauchbar machen. Dieses Tool prüft die Datei und schreibt sie mit gleichmäßiger Einrückung neu, ohne einen Wert zu verändern.</p>

<h2>So formatierst du YAML</h2>
<ol>
    <li>Füge dein YAML ein oder öffne eine Datei.</li>
    <li>Wähle 2 oder 4 Leerzeichen.</li>
    <li>Aktiviere <strong>Schlüssel sortieren</strong>, wenn die Schlüssel alphabetisch geordnet sein sollen.</li>
    <li>Kopiere das Ergebnis oder lade es herunter. Enthält die Datei einen Fehler, siehst du Zeile und Spalte.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

<h2>Häufige YAML-Fehler</h2>
<ul>
    <li>Tabs statt Leerzeichen verwenden</li>
    <li>Das Leerzeichen nach dem Doppelpunkt weglassen, etwa bei <code>name:Demo</code></li>
    <li>Eine Version wie <code>1.10</code> ohne Anführungszeichen schreiben, die viele Programme als Zahl 1,1 lesen</li>
</ul>

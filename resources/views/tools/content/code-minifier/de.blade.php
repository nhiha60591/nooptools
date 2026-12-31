{{-- code-minifier page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kleinere Dateien, schnellere Seiten</h2>
<p>Kommentare und Einrückungen helfen Menschen beim Lesen von Code, Browser brauchen sie jedoch nicht. Wenn du sie entfernst, werden die Dateien kleiner und es muss weniger heruntergeladen werden.</p>

<h2>So minimierst du Code</h2>
<ol>
    <li>Wähle HTML, CSS oder JavaScript.</li>
    <li>Füge deinen Code ein oder öffne eine Datei.</li>
    <li>Kopiere das Ergebnis oder lade es herunter. Die Größen werden unter jedem Feld angezeigt.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

<h2>Was erhalten bleibt</h2>
<ul>
    <li>Text in <code>&lt;pre&gt;</code> und <code>&lt;textarea&gt;</code>, wo Leerzeichen sichtbar sind</li>
    <li>Lizenzkommentare, die mit <code>/*!</code> beginnen</li>
    <li>Styles und Skripte innerhalb einer HTML-Seite, die ebenfalls minimiert werden</li>
</ul>

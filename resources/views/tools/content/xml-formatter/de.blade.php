{{-- xml-formatter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML formatieren und validieren</h2>
<p>Verwandle eine einzelne XML-Zeile in einen sauber eingerückten Baum. Ideal für API-Antworten, SOAP-Nachrichten, Sitemaps, RSS-Feeds, Android-Layouts oder Maven-Dateien.</p>

<h2>Was kann dieser XML Formatter?</h2>
<ul>
    <li>Verschachtelte Elemente mit 2 Leerzeichen, 4 Leerzeichen oder Tabs einrücken.</li>
    <li>Kurze Elemente wie <code>&lt;name&gt;Ada&lt;/name&gt;</code> in einer Zeile belassen.</li>
    <li>Kommentare, CDATA-Abschnitte und die XML-Deklaration beibehalten.</li>
    <li>Prüfen, ob das XML wohlgeformt ist. Fehler werden mit Zeile und Spalte angezeigt.</li>
    <li>Das Ergebnis als <code>.xml</code>-Datei herunterladen.</li>
</ul>

<h2>So formatierst du XML</h2>
<ol>
    <li>Füge dein XML in das Eingabefeld ein oder klicke auf „Datei öffnen“.</li>
    <li>Wähle die Einrückung.</li>
    <li>Kopiere das formatierte XML oder lade es herunter.</li>
</ol>

<h2>Wohlgeformtes XML in Kürze</h2>
<p>Wohlgeformtes XML hat genau ein Wurzelelement, schließt jedes Tag, verschachtelt Tags ohne Überschneidungen und setzt Attributwerte in Anführungszeichen. Die Zeichen <code>&lt;</code> und <code>&amp;</code> müssen im Text als <code>&amp;lt;</code> und <code>&amp;amp;</code> geschrieben werden.</p>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

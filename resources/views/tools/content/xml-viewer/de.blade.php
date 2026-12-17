{{-- xml-viewer page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML als Baum erkunden</h2>
<p>Große XML-Dateien wie Feeds, SOAP-Antworten und Konfigurationsdateien sind als reiner Text schwer zu lesen. Füge sie hier ein, um die Elemente als Baum zu durchsuchen, nach beliebigen Tags, Attributen oder Werten zu suchen und den Pfad zu einem Knoten zu kopieren.</p>

<h2>Was kannst du mit diesem XML-Viewer machen?</h2>
<ul>
    <li>Elemente einzeln auf- und zuklappen oder alles auf einmal aus- und einklappen.</li>
    <li>Attribute als <code>@name</code>-Schlüssel neben den Kindelementen sehen.</li>
    <li>Tags, Attribute und Text durchsuchen. Treffer werden hervorgehoben und aufgeklappt.</li>
    <li>Auf einen Knoten klicken, um seinen Pfad zu kopieren, z. B. <code>$.catalog.book[0].title</code>.</li>
    <li>Das XML sauber eingerückt kopieren oder herunterladen. Bei Fehlern werden Zeile und Spalte angezeigt.</li>
</ul>

<h2>So zeigst du XML an</h2>
<ol>
    <li>Füge XML in den Eingabebereich ein oder klicke auf „Datei öffnen“.</li>
    <li>Durchsuche den Baum auf der rechten Seite und klappe die benötigten Knoten auf.</li>
    <li>Suche nach einem Tag oder Wert oder klicke auf eine Zeile, um ihren Pfad zu sehen.</li>
    <li>Kopiere das formatierte XML oder lade es herunter.</li>
</ol>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

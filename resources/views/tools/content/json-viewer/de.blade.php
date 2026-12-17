{{-- json-viewer page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON als Baum erkunden</h2>
<p>Lange API-Antworten und Konfigurationsdateien sind als reiner Text schwer zu lesen. Füge sie hier ein und durchsuche die Daten als Baum: Öffne nur die Teile, die dich interessieren, suche nach einem Schlüssel oder Wert und kopiere den genauen Pfad zu jedem Feld.</p>

<h2>Was kannst du mit diesem JSON Viewer machen?</h2>
<ul>
    <li>Objekte und Arrays einzeln auf- und zuklappen oder alles auf einmal aus- und einklappen.</li>
    <li>Sehen, wie viele Einträge jedes Objekt und Array enthält, etwa <code>{4}</code> oder <code>[3]</code>.</li>
    <li>Schlüssel und Werte durchsuchen. Treffer werden hervorgehoben und der Baum klappt sich auf, um sie anzuzeigen.</li>
    <li>Auf eine Zeile klicken, um ihren Pfad zu erhalten, etwa <code>$.employees.employee[0].firstName</code> – direkt einsatzbereit im Code.</li>
    <li>Links in String-Werten mit einem Klick öffnen.</li>
    <li>Das formatierte JSON kopieren oder herunterladen, auf Wunsch mit sortierten Schlüsseln.</li>
</ul>

<h2>So zeigst du JSON an</h2>
<ol>
    <li>Füge dein JSON in den Eingabebereich ein oder klicke auf Datei öffnen.</li>
    <li>Durchsuche den Baum auf der rechten Seite. Klicke auf die Pfeile, um einen Knoten auf- oder zuzuklappen.</li>
    <li>Tippe in das Suchfeld, um einen Schlüssel oder Wert zu finden.</li>
    <li>Klicke auf eine Zeile und nutze Pfad kopieren, um zu kopieren, wo sie sich im Dokument befindet.</li>
</ol>

<h2>Den Baum lesen</h2>
<table>
    <thead><tr><th>Darstellung</th><th>Bedeutung</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Ein Objekt mit 3 Schlüsseln.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Ein Array mit 2 Einträgen. Die Einträge werden ab 0 nummeriert.</td></tr>
        <tr><td><code>"text"</code></td><td>Ein String.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Eine Zahl, ein boolescher Wert und ein leerer Wert.</td></tr>
    </tbody>
</table>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

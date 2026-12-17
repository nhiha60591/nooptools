{{-- data-converter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Zwischen JSON, YAML, XML und CSV umwandeln</h2>
<p>Übertrage Daten zwischen Formaten, ohne ein Skript zu schreiben. Mach aus einer JSON-API-Antwort YAML für eine Konfigurationsdatei, aus einem CSV-Export JSON für deine App oder aus einem XML-Feed JSON, mit dem du arbeiten kannst.</p>

<h2>Was kannst du mit diesem Konverter machen?</h2>
<ul>
    <li>In jede Richtung zwischen JSON, YAML, XML und CSV umwandeln.</li>
    <li>Klick auf „Tauschen“, um die Ausgabe wieder zur Eingabe zu machen und die Richtung umzukehren.</li>
    <li>Zahlen und true/false-Werte aus CSV und XML werden in JSON und YAML zu echten Zahlen und booleschen Werten.</li>
    <li>Bei einer fehlerhaften CSV-Datei siehst du eine klare Fehlermeldung mit der Zeilennummer.</li>
    <li>Lade das Ergebnis mit der passenden Dateiendung herunter.</li>
</ul>

<h2>So wandelst du Daten um</h2>
<ol>
    <li>Füge deine Daten in den Bereich „Eingabe“ ein oder klick auf „Datei öffnen“.</li>
    <li>Wähle das Quell- und das Zielformat aus.</li>
    <li>Kopiere das Ergebnis oder lade es herunter.</li>
</ol>

<h2>Welches Format sollte ich verwenden?</h2>
<table>
    <thead><tr><th>Format</th><th>Am besten geeignet für</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs und Web-Apps</td></tr>
        <tr><td>YAML</td><td>Konfigurationsdateien, die von Menschen bearbeitet werden, etwa für Docker Compose, Kubernetes und CI-Pipelines</td></tr>
        <tr><td>XML</td><td>Ältere APIs, Feeds und Dokumente mit Attributen</td></tr>
        <tr><td>CSV</td><td>Tabellen für Tabellenkalkulationen wie Excel und Google Sheets</td></tr>
    </tbody>
</table>

<h2>Beispiel</h2>
<x-tool-example :tool="$tool" />

{{-- timestamp-converter page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix-Timestamps und Datumsangaben umrechnen</h2>
<p>Ein Unix-Timestamp zählt die Sekunden seit dem 1. Januar 1970 um 00:00 Uhr UTC. Logs, Datenbanken und APIs verwenden ihn, weil er kurz ist und keine Zeitzone hat. Dieses Tool macht aus einem Timestamp ein lesbares Datum und aus einem Datum wieder einen Timestamp.</p>

<h2>Was kannst du mit diesem Konverter machen?</h2>
<ul>
    <li>Füge Unix-Sekunden, Unix-Millisekunden oder ein Datum wie <code>2026-01-31T09:00:00Z</code> ein.</li>
    <li>Sieh die Zeit auf einen Blick in Sekunden, Millisekunden, ISO 8601, UTC und deiner eigenen Zeitzone.</li>
    <li>Sieh, wie lange der Zeitpunkt zurückliegt oder wie weit er in der Zukunft liegt.</li>
</ul>

<h2>So rechnest du einen Timestamp um</h2>
<ol>
    <li>Füge einen Timestamp oder ein Datum in den Eingabebereich ein. Klicke auf „Beispiel“, um es auszuprobieren.</li>
    <li>Lies alle Formate im Ausgabebereich ab und kopiere das, das du brauchst.</li>
</ol>

<h2>Timestamp-Formate</h2>
<table>
    <thead><tr><th>Format</th><th>Beispiel</th><th>Verwendet von</th></tr></thead>
    <tbody>
        <tr><td>Unix-Sekunden (10 Ziffern)</td><td><code>1767225600</code></td><td>Die meisten Datenbanken, PHP, Python, JWT</td></tr>
        <tr><td>Unix-Millisekunden (13 Ziffern)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON-APIs</td></tr>
    </tbody>
</table>

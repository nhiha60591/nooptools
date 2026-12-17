{{-- uuid-generator page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>UUIDs und ULIDs generieren</h2>
<p>Erzeuge eindeutige IDs für Datenbankzeilen, API-Ressourcen, Dateien und Testdaten. Generiere bis zu 500 auf einmal und kopiere sie als Liste, eine pro Zeile.</p>

<h2>Was kannst du mit diesem Generator machen?</h2>
<ul>
    <li>Zufällige UUID v4, zeitlich sortierte UUID v7 oder ULID-Werte generieren.</li>
    <li>1 bis 500 IDs auf einmal erzeugen, in Klein- oder Großbuchstaben.</li>
    <li>IDs aus dem sicheren Zufallszahlengenerator deines Browsers erhalten.</li>
</ul>

<h2>So generierst du UUIDs</h2>
<ol>
    <li>Wähle den Typ und die gewünschte Anzahl.</li>
    <li>Klicke auf „Generieren“, um einen neuen Satz zu erzeugen.</li>
    <li>Kopiere die Liste oder lade sie als Textdatei herunter.</li>
</ol>

<h2>UUID v4, UUID v7 oder ULID?</h2>
<table>
    <thead><tr><th>Typ</th><th>Beispiel</th><th>Am besten geeignet für</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Allgemeine Zwecke, wenn die Reihenfolge keine Rolle spielt</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Primärschlüssel in Datenbanken: Neue IDs werden nach älteren einsortiert, sodass Indizes schnell bleiben</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>Kurze, sortierbare IDs, die gut lesbar sind und sich gut in URLs verwenden lassen</td></tr>
    </tbody>
</table>

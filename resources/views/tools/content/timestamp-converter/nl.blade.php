{{-- timestamp-converter page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix-timestamps en datums omzetten</h2>
<p>Een Unix-timestamp telt het aantal seconden sinds 1 januari 1970 om 00:00 UTC. Logs, databases en API's gebruiken hem omdat hij kort is en geen tijdzone heeft. Deze tool zet een timestamp om in een leesbare datum, en een datum weer terug in een timestamp.</p>

<h2>Wat kun je met deze converter doen?</h2>
<ul>
    <li>Plak Unix-seconden, Unix-milliseconden of een datum zoals <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Bekijk de tijd tegelijk in seconden, milliseconden, ISO 8601, UTC en jouw eigen tijdzone.</li>
    <li>Bekijk hoeveel tijd geleden, of hoeveel tijd in de toekomst, het moment ligt.</li>
</ul>

<h2>Zo zet je een timestamp om</h2>
<ol>
    <li>Plak een timestamp of een datum in het deelvenster Invoer. Klik op Voorbeeld om er een uit te proberen.</li>
    <li>Lees elk formaat in het deelvenster Uitvoer en kopieer het formaat dat je nodig hebt.</li>
</ol>

<h2>Timestampformaten</h2>
<table>
    <thead><tr><th>Formaat</th><th>Voorbeeld</th><th>Gebruikt door</th></tr></thead>
    <tbody>
        <tr><td>Unix-seconden (10 cijfers)</td><td><code>1767225600</code></td><td>De meeste databases, PHP, Python, JWT</td></tr>
        <tr><td>Unix-milliseconden (13 cijfers)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON-API's</td></tr>
    </tbody>
</table>

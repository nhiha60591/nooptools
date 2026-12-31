{{-- cron-explainer page content (de). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cron-Zeitpläne auf einen Blick verstehen</h2>
<p>Füge eine Zeile aus deiner Crontab ein, mit oder ohne den Befehl. Du siehst, was jedes Feld bedeutet, und die nächsten fünf Ausführungszeiten. Mit weiteren Zeilen kannst du mehrere Zeitpläne gleichzeitig prüfen.</p>

<h2>Häufige Zeitpläne</h2>
<table>
    <thead>
        <tr><th>Zeitplan</th><th>Ausführung</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Alle 5 Minuten</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Jede Stunde zur vollen Stunde</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Um 8:30 Uhr, Montag bis Freitag</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Um Mitternacht am ersten Tag jedes Monats</td></tr>
        <tr><td><code>@weekly</code></td><td>Jeden Sonntag um Mitternacht</td></tr>
    </tbody>
</table>

<h2>Zeitzone des Servers prüfen</h2>
<p>Die Ausführungszeiten werden hier in deiner eigenen Zeitzone angezeigt. Cron verwendet die Zeitzone des Servers, oft UTC, daher kann der Job für dich zu einer anderen Uhrzeit laufen.</p>

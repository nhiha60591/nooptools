{{-- cron-explainer page content (nl). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lees een cron-schema in één oogopslag</h2>
<p>Plak een regel uit je crontab, met of zonder het commando. Je ziet wat elk veld betekent en de eerstvolgende vijf uitvoertijden. Voeg meer regels toe om meerdere schema's tegelijk te controleren.</p>

<h2>Veelgebruikte schema's</h2>
<table>
    <thead>
        <tr><th>Schema</th><th>Wordt uitgevoerd</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Elke 5 minuten</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Elk uur, op het hele uur</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Om 8:30, van maandag tot en met vrijdag</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Om middernacht op de eerste dag van elke maand</td></tr>
        <tr><td><code>@weekly</code></td><td>Om middernacht, elke zondag</td></tr>
    </tbody>
</table>

<h2>Controleer de tijdzone van de server</h2>
<p>De uitvoertijden hier gebruiken jouw eigen tijdzone. Cron gebruikt die van de server, vaak UTC, dus de taak kan voor jou op een ander uur worden uitgevoerd.</p>

{{-- cron-explainer page content (sv). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Läs ett cron-schema på en blick</h2>
<p>Klistra in en rad från din crontab, med eller utan kommandot. Du ser vad varje fält betyder och de fem nästa körtiderna. Lägg till fler rader för att kontrollera flera scheman samtidigt.</p>

<h2>Vanliga scheman</h2>
<table>
    <thead>
        <tr><th>Schema</th><th>Körs</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Var 5:e minut</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Varje timme, på hel timme</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Klockan 8.30, måndag till fredag</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Vid midnatt den första dagen i varje månad</td></tr>
        <tr><td><code>@weekly</code></td><td>Vid midnatt varje söndag</td></tr>
    </tbody>
</table>

<h2>Kontrollera serverns tidszon</h2>
<p>Körtiderna här visas i din egen tidszon. Cron använder serverns, som ofta är UTC, så jobbet kan köras på en annan timme för dig.</p>

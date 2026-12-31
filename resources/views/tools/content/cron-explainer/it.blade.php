{{-- cron-explainer page content (it). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Leggi una pianificazione cron a colpo d'occhio</h2>
<p>Incolla una riga del tuo crontab, con o senza il comando. Vedrai cosa significa ogni campo e le prossime cinque esecuzioni. Aggiungi altre righe per controllare più pianificazioni contemporaneamente.</p>

<h2>Pianificazioni comuni</h2>
<table>
    <thead>
        <tr><th>Pianificazione</th><th>Esecuzione</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Ogni 5 minuti</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Ogni ora, in punto</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Alle 8:30, dal lunedì al venerdì</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>A mezzanotte del primo giorno di ogni mese</td></tr>
        <tr><td><code>@weekly</code></td><td>A mezzanotte di ogni domenica</td></tr>
    </tbody>
</table>

<h2>Controlla il fuso orario del server</h2>
<p>Gli orari di esecuzione mostrati qui usano il tuo fuso orario. Cron usa quello del server, che spesso è UTC, quindi il job potrebbe essere eseguito a un'ora diversa per te.</p>

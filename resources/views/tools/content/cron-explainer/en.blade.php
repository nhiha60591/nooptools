{{-- cron-explainer page content (en). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Read a cron schedule at a glance</h2>
<p>Paste a line from your crontab, with or without the command. You will see what each field means and the next five run times. Add more lines to check several schedules at once.</p>

<h2>Common schedules</h2>
<table>
    <thead>
        <tr><th>Schedule</th><th>Runs</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Every 5 minutes</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Every hour, on the hour</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>At 8:30, Monday to Friday</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>At midnight on the first day of each month</td></tr>
        <tr><td><code>@weekly</code></td><td>At midnight every Sunday</td></tr>
    </tbody>
</table>

<h2>Check the server's time zone</h2>
<p>The run times here use your own time zone. Cron uses the server's, which is often UTC, so the job may run at a different hour for you.</p>

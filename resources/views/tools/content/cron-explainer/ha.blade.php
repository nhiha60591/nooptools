{{-- cron-explainer page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Karanta jadawalin cron a take</h2>
<p>Manna layi daga crontab ɗinka, tare da umarnin ko ba tare da shi ba. Za ka ga abin da kowane fili yake nufi da lokutan gudanarwa biyar na gaba. Ƙara ƙarin layuka don duba jadawali da yawa a lokaci guda.</p>

<h2>Jadawali da aka fi amfani da su</h2>
<table>
    <thead>
        <tr><th>Jadawali</th><th>Yana gudana</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Kowane minti 5</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Kowace awa, daidai lokacin cikar awa</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Karfe 8:30, daga Litinin zuwa Juma'a</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Da tsakar dare a ranar farko ta kowane wata</td></tr>
        <tr><td><code>@weekly</code></td><td>Da tsakar dare kowace Lahadi</td></tr>
    </tbody>
</table>

<h2>Duba yankin lokaci na sabar</h2>
<p>Lokutan gudanarwa a nan suna amfani da yankin lokacinka. Cron kuma yana amfani da na sabar, wanda galibi UTC ne, don haka aikin zai iya gudana a wata awa dabam a wurinka.</p>

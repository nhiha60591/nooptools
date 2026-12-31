{{-- cron-explainer page content (fil). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Basahin agad ang isang cron schedule</h2>
<p>I-paste ang isang linya mula sa iyong crontab, may command man o wala. Makikita mo kung ano ang ibig sabihin ng bawat field at ang susunod na limang oras ng pagtakbo. Magdagdag ng higit pang linya para masuri ang ilang schedule nang sabay-sabay.</p>

<h2>Mga karaniwang schedule</h2>
<table>
    <thead>
        <tr><th>Schedule</th><th>Tumatakbo</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Bawat 5 minuto</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Bawat oras, eksakto sa simula ng oras</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Sa 8:30, Lunes hanggang Biyernes</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Sa hatinggabi tuwing unang araw ng bawat buwan</td></tr>
        <tr><td><code>@weekly</code></td><td>Sa hatinggabi tuwing Linggo</td></tr>
    </tbody>
</table>

<h2>Tingnan ang time zone ng server</h2>
<p>Ang mga oras ng pagtakbo rito ay batay sa sarili mong time zone. Ang cron ay gumagamit ng time zone ng server, na madalas ay UTC, kaya maaaring tumakbo ang job sa ibang oras para sa iyo.</p>

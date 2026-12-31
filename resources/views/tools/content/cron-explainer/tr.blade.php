{{-- cron-explainer page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bir cron zamanlamasını bir bakışta okuyun</h2>
<p>Crontab dosyanızdan bir satırı, komutla birlikte ya da komut olmadan yapıştırın. Her alanın ne anlama geldiğini ve sonraki beş çalışma zamanını göreceksiniz. Birkaç zamanlamayı aynı anda kontrol etmek için daha fazla satır ekleyin.</p>

<h2>Sık kullanılan zamanlamalar</h2>
<table>
    <thead>
        <tr><th>Zamanlama</th><th>Çalışma zamanı</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Her 5 dakikada bir</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Her saat başı</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Pazartesiden cumaya, saat 8:30'da</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Her ayın ilk günü gece yarısı</td></tr>
        <tr><td><code>@weekly</code></td><td>Her pazar gece yarısı</td></tr>
    </tbody>
</table>

<h2>Sunucunun saat dilimini kontrol edin</h2>
<p>Buradaki çalışma zamanları sizin saat diliminizi kullanır. Cron ise sunucunun saat dilimini kullanır; bu da çoğu zaman UTC'dir, bu yüzden görev sizin için farklı bir saatte çalışabilir.</p>

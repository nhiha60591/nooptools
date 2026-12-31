{{-- cron-explainer page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cron cədvəlini bir baxışda oxuyun</h2>
<p>Crontab faylınızdakı bir sətri əmrlə birlikdə və ya əmrsiz yapışdırın. Hər sahənin nə demək olduğunu və növbəti beş icra vaxtını görəcəksiniz. Bir neçə cədvəli birdən yoxlamaq üçün daha çox sətir əlavə edin.</p>

<h2>Tez-tez istifadə olunan cədvəllər</h2>
<table>
    <thead>
        <tr><th>Cədvəl</th><th>İşləmə vaxtı</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Hər 5 dəqiqədən bir</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Hər saat, tam saatda</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Bazar ertəsindən cümə gününə qədər saat 8:30-da</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Hər ayın birinci günü gecə yarısı</td></tr>
        <tr><td><code>@weekly</code></td><td>Hər bazar günü gecə yarısı</td></tr>
    </tbody>
</table>

<h2>Serverin saat qurşağını yoxlayın</h2>
<p>Buradakı icra vaxtları sizin saat qurşağınıza görə göstərilir. Cron isə serverin saat qurşağından istifadə edir, bu da çox vaxt UTC olur, ona görə tapşırıq sizin üçün fərqli saatda işləyə bilər.</p>

{{-- timestamp-converter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix timestamp-ləri və tarixləri çevirin</h2>
<p>Unix timestamp 1 yanvar 1970-ci il, saat 00:00 UTC-dən etibarən keçən saniyələri sayır. Loglar, verilənlər bazaları və API-lər ondan istifadə edir, çünki o qısadır və saat qurşağından asılı deyil. Bu alət timestamp-i oxunaqlı tarixə, tarixi isə yenidən timestamp-ə çevirir.</p>

<h2>Bu çeviricidə nə edə bilərsiniz?</h2>
<ul>
    <li>Unix saniyələrini, Unix millisaniyələrini və ya <code>2026-01-31T09:00:00Z</code> kimi tarixi yapışdırın.</li>
    <li>Vaxtı saniyə, millisaniyə, ISO 8601, UTC və öz saat qurşağınızda eyni anda görün.</li>
    <li>Həmin anın neçə əvvəl və ya neçə gün sonra olduğunu görün.</li>
</ul>

<h2>Timestamp-i necə çevirmək olar</h2>
<ol>
    <li>Timestamp-i və ya tarixi Giriş bölməsinə yapışdırın. Nümunəni sınamaq üçün Nümunə düyməsinə klikləyin.</li>
    <li>Çıxış bölməsindəki bütün formatları oxuyun və lazım olanı kopyalayın.</li>
</ol>

<h2>Timestamp formatları</h2>
<table>
    <thead><tr><th>Format</th><th>Nümunə</th><th>İstifadə edənlər</th></tr></thead>
    <tbody>
        <tr><td>Unix saniyələri (10 rəqəm)</td><td><code>1767225600</code></td><td>Əksər verilənlər bazaları, PHP, Python, JWT</td></tr>
        <tr><td>Unix millisaniyələri (13 rəqəm)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API-ləri</td></tr>
    </tbody>
</table>

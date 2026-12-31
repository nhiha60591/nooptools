{{-- cron-explainer page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fahami jadual cron dengan sekali pandang</h2>
<p>Tampal satu baris daripada crontab anda, dengan atau tanpa arahan. Anda akan melihat maksud setiap medan dan lima masa larian seterusnya. Tambah lebih banyak baris untuk menyemak beberapa jadual sekali gus.</p>

<h2>Jadual biasa</h2>
<table>
    <thead>
        <tr><th>Jadual</th><th>Dijalankan</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Setiap 5 minit</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Setiap jam, tepat pada waktunya</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Pada pukul 8:30, Isnin hingga Jumaat</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Pada tengah malam pada hari pertama setiap bulan</td></tr>
        <tr><td><code>@weekly</code></td><td>Pada tengah malam setiap hari Ahad</td></tr>
    </tbody>
</table>

<h2>Semak zon waktu pelayan</h2>
<p>Masa larian di sini menggunakan zon waktu anda sendiri. Cron menggunakan zon waktu pelayan, yang selalunya UTC, jadi tugas tersebut mungkin dijalankan pada jam yang berbeza bagi anda.</p>

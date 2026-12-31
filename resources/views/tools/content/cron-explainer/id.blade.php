{{-- cron-explainer page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Baca jadwal cron dalam sekali lihat</h2>
<p>Tempel satu baris dari crontab Anda, dengan atau tanpa perintahnya. Anda akan melihat arti setiap kolom dan lima waktu eksekusi berikutnya. Tambahkan beberapa baris untuk memeriksa beberapa jadwal sekaligus.</p>

<h2>Jadwal yang umum</h2>
<table>
    <thead>
        <tr><th>Jadwal</th><th>Dijalankan</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Setiap 5 menit</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Setiap jam, tepat di awal jam</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Pukul 08.30, Senin sampai Jumat</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Pada tengah malam di tanggal 1 setiap bulan</td></tr>
        <tr><td><code>@weekly</code></td><td>Pada tengah malam setiap hari Minggu</td></tr>
    </tbody>
</table>

<h2>Periksa zona waktu server</h2>
<p>Waktu eksekusi di sini menggunakan zona waktu Anda sendiri. Cron menggunakan zona waktu server, yang sering kali UTC, sehingga tugas mungkin berjalan pada jam yang berbeda menurut waktu Anda.</p>

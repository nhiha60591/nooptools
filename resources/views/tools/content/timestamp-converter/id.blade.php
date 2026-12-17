{{-- timestamp-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi Unix timestamp dan tanggal</h2>
<p>Unix timestamp menghitung jumlah detik sejak 1 Januari 1970 pukul 00.00 UTC. Log, database, dan API menggunakannya karena ringkas dan tidak bergantung pada zona waktu. Alat ini mengubah timestamp menjadi tanggal yang mudah dibaca, dan tanggal kembali menjadi timestamp.</p>

<h2>Apa saja yang bisa dilakukan dengan konverter ini?</h2>
<ul>
    <li>Tempel detik Unix, milidetik Unix, atau tanggal seperti <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Lihat waktunya dalam detik, milidetik, ISO 8601, UTC, dan zona waktu Anda sekaligus.</li>
    <li>Lihat sudah berapa lama berlalu, atau berapa lama lagi momen tersebut terjadi.</li>
</ul>

<h2>Cara mengonversi timestamp</h2>
<ol>
    <li>Tempel timestamp atau tanggal ke panel Input. Klik Sample untuk mencoba contohnya.</li>
    <li>Baca semua format di panel Output, lalu salin yang Anda butuhkan.</li>
</ol>

<h2>Format timestamp</h2>
<table>
    <thead><tr><th>Format</th><th>Contoh</th><th>Digunakan oleh</th></tr></thead>
    <tbody>
        <tr><td>Detik Unix (10 digit)</td><td><code>1767225600</code></td><td>Sebagian besar database, PHP, Python, JWT</td></tr>
        <tr><td>Milidetik Unix (13 digit)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>

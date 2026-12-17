{{-- timestamp-converter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar cap masa Unix dan tarikh</h2>
<p>Cap masa Unix mengira bilangan saat sejak 1 Januari 1970 pada 00:00 UTC. Log, pangkalan data dan API menggunakannya kerana ia ringkas dan tidak bergantung pada zon masa. Alat ini menukar cap masa kepada tarikh yang mudah dibaca, dan tarikh kembali kepada cap masa.</p>

<h2>Apa yang boleh anda lakukan dengan penukar ini?</h2>
<ul>
    <li>Tampal saat Unix, milisaat Unix atau tarikh seperti <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Lihat masa dalam saat, milisaat, ISO 8601, UTC dan zon masa anda sendiri serentak.</li>
    <li>Lihat sudah berapa lama berlalu, atau berapa lama lagi masa itu akan tiba.</li>
</ul>

<h2>Cara menukar cap masa</h2>
<ol>
    <li>Tampal cap masa atau tarikh ke dalam anak tetingkap Input. Klik Sampel untuk mencuba satu contoh.</li>
    <li>Baca setiap format dalam anak tetingkap Output, dan salin format yang anda perlukan.</li>
</ol>

<h2>Format cap masa</h2>
<table>
    <thead><tr><th>Format</th><th>Contoh</th><th>Digunakan oleh</th></tr></thead>
    <tbody>
        <tr><td>Saat Unix (10 digit)</td><td><code>1767225600</code></td><td>Kebanyakan pangkalan data, PHP, Python, JWT</td></tr>
        <tr><td>Milisaat Unix (13 digit)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>

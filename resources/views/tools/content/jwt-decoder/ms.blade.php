{{-- jwt-decoder page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nyahkod JSON Web Token</h2>
<p>JWT ialah tiga bahagian Base64URL yang dipisahkan dengan titik: pengepala, muatan yang mengandungi tuntutan, dan tandatangan. Tampal token untuk membaca pengepala dan muatannya sebagai JSON yang diformat serta semak bila ia tamat tempoh.</p>

<h2>Apa yang boleh anda lakukan dengan penyahkod JWT ini?</h2>
<ul>
    <li>Baca pengepala (algoritma dan jenis token) dan muatan sebagai JSON yang diformat.</li>
    <li>Lihat masa dikeluarkan pada, tidak sah sebelum dan tamat tempoh sebagai tarikh yang mudah dibaca, dengan status yang jelas sama ada tamat tempoh atau masih sah.</li>
    <li>Tampal keseluruhan pengepala <code>Authorization</code>: awalan <code>Bearer</code> akan dibuang secara automatik.</li>
</ul>

<h2>Cara menyahkod JWT</h2>
<ol>
    <li>Tampal token ke dalam anak tetingkap Input, atau klik Sampel.</li>
    <li>Baca pengepala, muatan dan tuntutan masa dalam anak tetingkap Output.</li>
</ol>

<h2>Tuntutan JWT yang biasa</h2>
<table>
    <thead><tr><th>Tuntutan</th><th>Maksud</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subjek: token ini tentang siapa, biasanya ID pengguna</td></tr>
        <tr><td><code>iss</code></td><td>Penerbit: siapa yang mencipta token</td></tr>
        <tr><td><code>aud</code></td><td>Audiens: untuk siapa token ini ditujukan</td></tr>
        <tr><td><code>iat</code></td><td>Dikeluarkan pada: bila token dicipta</td></tr>
        <tr><td><code>nbf</code></td><td>Tidak sah sebelum: token tidak sah sebelum masa ini</td></tr>
        <tr><td><code>exp</code></td><td>Tamat tempoh pada: token tidak sah selepas masa ini</td></tr>
    </tbody>
</table>

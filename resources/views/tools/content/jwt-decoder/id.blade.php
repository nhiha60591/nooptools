{{-- jwt-decoder page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Decode JSON Web Token</h2>
<p>JWT terdiri dari tiga bagian Base64URL yang dipisahkan oleh titik: header, payload yang berisi klaim, dan tanda tangan. Tempel token untuk membaca header dan payload-nya sebagai JSON yang terformat serta memeriksa kapan token tersebut kedaluwarsa.</p>

<h2>Apa yang bisa Anda lakukan dengan decoder JWT ini?</h2>
<ul>
    <li>Membaca header (algoritma dan jenis token) serta payload sebagai JSON yang terformat.</li>
    <li>Melihat waktu diterbitkan, tidak berlaku sebelum, dan kedaluwarsa sebagai tanggal yang mudah dibaca, dengan status kedaluwarsa atau masih berlaku yang jelas.</li>
    <li>Menempelkan seluruh header <code>Authorization</code>: awalan <code>Bearer</code> akan dihapus secara otomatis.</li>
</ul>

<h2>Cara decode JWT</h2>
<ol>
    <li>Tempel token ke panel Input, atau klik Contoh.</li>
    <li>Baca header, payload, dan klaim waktu di panel Output.</li>
</ol>

<h2>Klaim JWT yang umum</h2>
<table>
    <thead><tr><th>Klaim</th><th>Arti</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Subject: pihak yang menjadi subjek token, biasanya ID pengguna</td></tr>
        <tr><td><code>iss</code></td><td>Issuer: pihak yang membuat token</td></tr>
        <tr><td><code>aud</code></td><td>Audience: pihak yang menjadi tujuan token</td></tr>
        <tr><td><code>iat</code></td><td>Issued at: waktu token dibuat</td></tr>
        <tr><td><code>nbf</code></td><td>Not before: token tidak berlaku sebelum waktu ini</td></tr>
        <tr><td><code>exp</code></td><td>Expires at: token tidak berlaku setelah waktu ini</td></tr>
    </tbody>
</table>

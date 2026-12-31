{{-- regex-tester page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Coba pola sebelum Anda menggunakannya</h2>
<p>Ketik regular expression dan teks untuk langsung melihat apa saja yang cocok. Setiap kecocokan disorot dan ditampilkan beserta posisi dan grupnya.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Ketik pola tanpa garis miring, lalu aktifkan flag yang Anda perlukan.</li>
    <li>Tempel teks yang ingin dicari.</li>
    <li>Jika perlu, isi <strong>Ganti dengan</strong> untuk melihat teks setelah diganti.</li>
</ol>

<h2>Referensi singkat</h2>
<table>
    <thead>
        <tr><th>Pola</th><th>Cocok dengan</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Satu angka</td></tr>
        <tr><td><code>\w</code></td><td>Huruf dari a sampai z, angka, atau garis bawah</td></tr>
        <tr><td><code>\s</code></td><td>Spasi, tab, atau pindah baris</td></tr>
        <tr><td><code>.</code></td><td>Karakter apa pun kecuali pindah baris</td></tr>
        <tr><td><code>a*</code></td><td>Nol kali atau lebih</td></tr>
        <tr><td><code>a+</code></td><td>Satu kali atau lebih</td></tr>
        <tr><td><code>a?</code></td><td>Nol atau satu kali</td></tr>
        <tr><td><code>[abc]</code></td><td>Salah satu dari karakter ini</td></tr>
        <tr><td><code>(abc)</code></td><td>Grup yang dapat dipakai ulang sebagai <code>$1</code></td></tr>
        <tr><td><code>^</code> dan <code>$</code></td><td>Awal dan akhir teks, atau setiap baris jika memakai flag m</td></tr>
    </tbody>
</table>

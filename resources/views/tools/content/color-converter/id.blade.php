{{-- color-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi warna antara HEX, RGB, HSL, dan OKLCH</h2>
<p>Tempel warna dalam format CSS apa pun yang umum dan dapatkan hasilnya dalam semua format lainnya, lengkap dengan contoh warna untuk mengeceknya. Berguna saat file desain, panduan merek, dan CSS Anda memakai format yang berbeda-beda.</p>

<h2>Apa saja yang bisa dilakukan dengan konverter warna ini?</h2>
<ul>
    <li>Masukkan HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL, atau OKLCH.</li>
    <li>Transparansi tetap terjaga: warna dengan alpha, seperti <code>#3b82f680</code>, tetap mempertahankannya di setiap format.</li>
    <li>Salin hasilnya dalam sintaks warna CSS modern.</li>
</ul>

<h2>Cara mengonversi warna</h2>
<ol>
    <li>Tempel warna ke panel Input.</li>
    <li>Cek contoh warnanya, lalu salin format yang Anda perlukan dari panel Output.</li>
</ol>

<h2>Format warna mana yang sebaiknya saya gunakan?</h2>
<table>
    <thead><tr><th>Format</th><th>Cocok untuk</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Bentuk paling ringkas, didukung di mana saja</td></tr>
        <tr><td>RGB</td><td>Mengatur kanal merah, hijau, dan biru secara langsung</td></tr>
        <tr><td>HSL</td><td>Membuat warna lebih terang, lebih gelap, atau kurang jenuh secara manual</td></tr>
        <tr><td>OKLCH</td><td>Palet warna yang tingkat kecerahannya tampak merata di mata</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

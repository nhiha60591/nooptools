{{-- json-viewer page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Jelajahi JSON sebagai tree</h2>
<p>Respons API dan file konfigurasi yang panjang sulit dibaca sebagai teks mentah. Tempel di sini dan jelajahi datanya sebagai tree: buka hanya bagian yang Anda perlukan, cari key atau value, lalu salin path persis ke field mana pun.</p>

<h2>Apa saja yang bisa dilakukan dengan JSON viewer ini?</h2>
<ul>
    <li>Buka dan tutup object dan array, atau bentangkan dan lipat semuanya sekaligus.</li>
    <li>Lihat jumlah item di setiap object dan array, misalnya <code>{4}</code> atau <code>[3]</code>.</li>
    <li>Cari key dan value. Hasil yang cocok disorot dan tree terbuka untuk menampilkannya.</li>
    <li>Klik sebuah baris untuk mendapatkan path-nya, seperti <code>$.employees.employee[0].firstName</code>, siap dipakai dalam kode.</li>
    <li>Buka link di dalam value string dengan sekali klik.</li>
    <li>Salin atau unduh JSON yang sudah diformat, dengan key yang diurutkan jika diinginkan.</li>
</ul>

<h2>Cara melihat JSON</h2>
<ol>
    <li>Tempel JSON Anda ke panel Input, atau klik Buka file.</li>
    <li>Jelajahi tree di sebelah kanan. Klik tanda panah untuk membuka atau menutup node.</li>
    <li>Ketik di kotak pencarian untuk menemukan key atau value.</li>
    <li>Klik sebuah baris dan gunakan Salin path untuk menyalin lokasinya di dalam dokumen.</li>
</ol>

<h2>Membaca tree</h2>
<table>
    <thead><tr><th>Ditampilkan sebagai</th><th>Arti</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Object dengan 3 key.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Array dengan 2 item. Item diberi nomor mulai dari 0.</td></tr>
        <tr><td><code>"text"</code></td><td>String.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Angka, boolean, dan nilai kosong.</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

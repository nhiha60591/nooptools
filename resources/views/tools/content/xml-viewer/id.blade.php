{{-- xml-viewer page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Jelajahi XML sebagai pohon</h2>
<p>File XML berukuran besar, seperti feed, respons SOAP, dan file konfigurasi, sulit dibaca sebagai teks. Tempelkan di sini untuk menjelajahi elemen sebagai pohon, mencari tag, atribut, atau nilai apa pun, dan menyalin jalur ke sebuah node.</p>

<h2>Apa saja yang bisa dilakukan dengan penampil XML ini?</h2>
<ul>
    <li>Buka dan tutup elemen, atau bentangkan dan ciutkan semuanya sekaligus.</li>
    <li>Lihat atribut sebagai kunci <code>@name</code> di samping elemen anak.</li>
    <li>Cari tag, atribut, dan teks. Hasil yang cocok disorot dan ditampilkan.</li>
    <li>Klik sebuah node untuk menyalin jalurnya, misalnya <code>$.catalog.book[0].title</code>.</li>
    <li>Salin atau unduh XML dengan indentasi yang rapi. Kesalahan ditampilkan beserta baris dan kolomnya.</li>
</ul>

<h2>Cara melihat XML</h2>
<ol>
    <li>Tempelkan XML ke panel Input, atau klik Buka file.</li>
    <li>Jelajahi pohon di sebelah kanan dan buka node yang Anda perlukan.</li>
    <li>Cari tag atau nilai, atau klik sebuah baris untuk melihat jalurnya.</li>
    <li>Salin atau unduh XML yang sudah diformat.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

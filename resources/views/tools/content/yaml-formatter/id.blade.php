{{-- yaml-formatter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Rapikan YAML dengan hasil yang bisa diandalkan</h2>
<p>YAML bergantung pada indentasi, jadi satu spasi yang salah saja bisa merusak file konfigurasi. Alat ini memeriksa file Anda lalu menuliskannya kembali dengan indentasi yang rata, tanpa mengubah nilai apa pun.</p>

<h2>Cara memformat YAML</h2>
<ol>
    <li>Tempel YAML Anda atau buka file.</li>
    <li>Pilih 2 atau 4 spasi.</li>
    <li>Aktifkan <strong>Urutkan kunci</strong> jika Anda ingin kunci diurutkan secara alfabetis.</li>
    <li>Salin atau unduh hasilnya. Jika file mengandung kesalahan, Anda akan melihat baris dan kolomnya.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Kesalahan umum pada YAML</h2>
<ul>
    <li>Menggunakan tab, bukan spasi</li>
    <li>Tidak memberi spasi setelah titik dua, seperti pada <code>name:Demo</code></li>
    <li>Menulis versi seperti <code>1.10</code> tanpa tanda kutip, yang oleh banyak program dibaca sebagai angka 1,1</li>
</ul>

{{-- time-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi satuan waktu</h2>
<p>Berapa menit dalam 1,5 jam? Berapa detik dalam setahun? Konversi durasi dari nanodetik hingga abad.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Menggunakan rata-rata tahun Gregorian (365,2425 hari) untuk bulan dan tahun.</li>
    <li>Konversi banyak nilai sekaligus, satu per baris.</li>
    <li>Tambahkan satuan setelah angka, seperti <code>3 d</code>, untuk mengonversi baris tersebut dari satuan itu.</li>
    <li>Pilih <em>Semua satuan</em> untuk melihat nilai dalam setiap satuan.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Pilih satuan asal dan tujuan konversi.</li>
    <li>Masukkan nilai, satu per baris.</li>
    <li>Salin hasilnya, atau gunakan Tukar untuk mengonversi balik.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

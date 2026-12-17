{{-- temperature-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi suhu</h2>
<p>Cek cuaca di negara lain, atur suhu oven sesuai resep luar negeri, atau gunakan Kelvin untuk pelajaran sains.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Mendukung Celsius, Fahrenheit, Kelvin, dan Rankine, termasuk nilai negatif.</li>
    <li>Konversi banyak nilai sekaligus, satu nilai per baris.</li>
    <li>Tambahkan satuan setelah angka, misalnya <code>300 K</code>, untuk mengonversi baris tersebut dari satuan itu.</li>
    <li>Pilih <em>Semua satuan</em> untuk melihat suatu nilai dalam setiap satuan.</li>
</ul>

<h2>Cara menggunakan</h2>
<ol>
    <li>Pilih satuan asal dan tujuan konversi.</li>
    <li>Masukkan nilai, satu per baris.</li>
    <li>Salin hasilnya, atau gunakan Tukar untuk mengonversi balik.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

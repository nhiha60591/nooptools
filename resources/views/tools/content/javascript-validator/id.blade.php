{{-- javascript-validator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Periksa sintaks JavaScript</h2>
<p>Satu kurung atau koma yang hilang bisa merusak seluruh halaman. Tempelkan skrip, potongan kode dari tiket, atau file konfigurasi yang ditulis dalam JavaScript, lalu lihat letak persis kesalahan sintaksnya.</p>

<h2>Apa yang bisa Anda lakukan dengan alat ini?</h2>
<ul>
    <li>Periksa JavaScript modern, termasuk class, async/await, optional chaining, dan modul.</li>
    <li>Deteksi modul (import/export) secara otomatis atau pilih sendiri Modul atau Skrip.</li>
    <li>Lihat baris, kolom, dan penunjuk ke lokasi kesalahan.</li>
    <li>Tetap aman: kode hanya diurai, tidak pernah dijalankan.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempelkan JavaScript ke panel Input, atau buka file <code>.js</code>.</li>
    <li>Biarkan Jenis sumber pada Otomatis, atau pilih Modul atau Skrip.</li>
    <li>Perbaiki baris yang dilaporkan, lalu periksa lagi.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

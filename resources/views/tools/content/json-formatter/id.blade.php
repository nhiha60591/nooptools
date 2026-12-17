{{-- json-formatter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format, validasi, dan minify JSON</h2>
<p>Tempel JSON dari respons API, baris log, atau file konfigurasi, lalu dapatkan kembali dalam bentuk yang rapi dengan indentasi dan mudah dibaca. Formatter ini juga memeriksa apakah JSON valid dan menunjukkan di mana letak kesalahannya.</p>

<h2>Apa saja yang bisa dilakukan dengan formatter JSON ini?</h2>
<ul>
    <li>Rapikan JSON (pretty-print) dengan 2 spasi, 4 spasi, atau tab.</li>
    <li>Minify JSON menjadi satu baris untuk menghemat ruang pada request dan penyimpanan.</li>
    <li>Urutkan key objek sesuai abjad agar dua dokumen lebih mudah dibandingkan.</li>
    <li>Temukan error sintaksis dengan cepat: pesan error menunjukkan baris dan kolom letak masalahnya.</li>
    <li>Buka file <code>.json</code> dari komputer Anda dan unduh hasilnya.</li>
</ul>

<h2>Cara memformat JSON</h2>
<ol>
    <li>Tempel JSON Anda ke panel Input, atau klik Buka file.</li>
    <li>Pilih Format atau Minify, serta indentasi yang diinginkan.</li>
    <li>Aktifkan Urutkan key jika Anda ingin key diurutkan sesuai abjad.</li>
    <li>Salin hasilnya atau unduh sebagai file <code>.json</code>.</li>
</ol>

<h2>Error JSON yang sering terjadi</h2>
<table>
    <thead><tr><th>Error</th><th>Solusi</th></tr></thead>
    <tbody>
        <tr><td>Koma di akhir: <code>[1, 2,]</code></td><td>Hapus koma setelah item terakhir.</td></tr>
        <tr><td>Tanda kutip tunggal: <code>{'a': 1}</code></td><td>Gunakan tanda kutip ganda untuk key dan string.</td></tr>
        <tr><td>Key tanpa tanda kutip: <code>{a: 1}</code></td><td>Apit setiap key dengan tanda kutip ganda.</td></tr>
        <tr><td>Komentar: <code>// note</code></td><td>Hapus komentar. JSON tidak mendukung komentar.</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

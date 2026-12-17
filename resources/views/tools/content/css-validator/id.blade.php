{{-- css-validator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Cek error pada CSS Anda</h2>
<p>Salah ketik pada nama properti atau nilai yang keliru membuat browser melewati baris tersebut tanpa pemberitahuan. Validator ini menampilkan setiap masalah beserta nomor barisnya, sehingga Anda bisa memperbaikinya sebelum sampai ke production.</p>

<h2>Apa saja yang diperiksa oleh validator CSS?</h2>
<ul>
    <li>Properti tidak dikenal, misalnya <code>colr</code> alih-alih <code>color</code>.</li>
    <li>Nilai tidak valid, misalnya <code>width: 10 px</code> atau jumlah nilai yang terlalu banyak untuk <code>margin</code>.</li>
    <li>Selector tidak valid dan aturan tanpa selector.</li>
    <li>Kurung kurawal yang kurang atau berlebih, serta at-rule yang tidak dikenal.</li>
    <li>CSS modern: custom property, nesting, <code>@layer</code>, <code>@container</code>, dan lainnya.</li>
</ul>

<h2>Cara memvalidasi CSS</h2>
<ol>
    <li>Tempelkan stylesheet Anda ke panel Input, atau buka file <code>.css</code>.</li>
    <li>Baca laporannya: setiap masalah ditampilkan beserta nomor barisnya.</li>
    <li>Perbaiki baris-baris tersebut di editor Anda, lalu tempelkan lagi untuk memastikan.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

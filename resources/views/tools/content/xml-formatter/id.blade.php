{{-- xml-formatter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format dan validasi XML</h2>
<p>Ubah XML satu baris menjadi struktur pohon dengan indentasi yang rapi. Cocok untuk respons API, pesan SOAP, sitemap, feed RSS, layout Android, atau file Maven.</p>

<h2>Apa saja yang bisa dilakukan dengan formatter XML ini?</h2>
<ul>
    <li>Beri indentasi pada elemen bersarang dengan 2 spasi, 4 spasi, atau tab.</li>
    <li>Pertahankan elemen pendek seperti <code>&lt;name&gt;Ada&lt;/name&gt;</code> dalam satu baris.</li>
    <li>Pertahankan komentar, bagian CDATA, dan deklarasi XML.</li>
    <li>Periksa apakah XML sudah well-formed. Error ditampilkan beserta baris dan kolomnya.</li>
    <li>Unduh hasilnya sebagai file <code>.xml</code>.</li>
</ul>

<h2>Cara memformat XML</h2>
<ol>
    <li>Tempel XML Anda ke panel Input, atau klik Buka file.</li>
    <li>Pilih indentasi.</li>
    <li>Salin XML yang sudah diformat atau unduh hasilnya.</li>
</ol>

<h2>Sekilas tentang XML yang well-formed</h2>
<p>XML yang well-formed memiliki tepat satu elemen root, menutup setiap tag, menyusun tag secara bersarang tanpa saling tumpang-tindih, dan menulis nilai atribut di dalam tanda kutip. Karakter <code>&lt;</code> dan <code>&amp;</code> di dalam teks harus ditulis sebagai <code>&amp;lt;</code> dan <code>&amp;amp;</code>.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

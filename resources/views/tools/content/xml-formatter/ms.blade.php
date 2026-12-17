{{-- xml-formatter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format dan sahkan XML</h2>
<p>Tukar XML satu baris menjadi pepohon yang tersusun kemas. Gunakan untuk respons API, mesej SOAP, sitemap, suapan RSS, reka letak Android atau fail Maven.</p>

<h2>Apa yang boleh anda buat dengan pemformat XML ini?</h2>
<ul>
    <li>Lekukkan elemen bersarang dengan 2 ruang, 4 ruang atau tab.</li>
    <li>Kekalkan elemen pendek seperti <code>&lt;name&gt;Ada&lt;/name&gt;</code> dalam satu baris.</li>
    <li>Kekalkan ulasan, bahagian CDATA dan pengisytiharan XML.</li>
    <li>Semak sama ada XML itu terbentuk dengan betul. Ralat memaparkan baris dan lajur.</li>
    <li>Muat turun hasilnya sebagai fail <code>.xml</code>.</li>
</ul>

<h2>Cara memformat XML</h2>
<ol>
    <li>Tampal XML anda ke dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Pilih lekukan.</li>
    <li>Salin XML yang telah diformat atau muat turunnya.</li>
</ol>

<h2>XML yang terbentuk dengan betul secara ringkas</h2>
<p>XML yang terbentuk dengan betul mempunyai tepat satu elemen akar, menutup setiap tag, menyarangkan tag tanpa bertindih, dan meletakkan nilai atribut dalam tanda petik. Aksara <code>&lt;</code> dan <code>&amp;</code> mesti ditulis sebagai <code>&amp;lt;</code> dan <code>&amp;amp;</code> di dalam teks.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

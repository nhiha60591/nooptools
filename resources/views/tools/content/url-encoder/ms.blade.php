{{-- url-encoder page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Enkod dan nyahkod URL</h2>
<p>URL hanya boleh mengandungi set aksara yang terhad. Ruang, aksen dan simbol seperti <code>&amp;</code> atau <code>=</code> mesti dienkod peratusan, contohnya ruang menjadi <code>%20</code>. Gunakan alat ini untuk mengenkod nilai bagi rentetan kueri, atau menyahkod URL yang dienkod untuk membacanya.</p>

<h2>Apakah yang boleh anda lakukan dengan alat ini?</h2>
<ul>
    <li>Enkod satu nilai (komponen URL) atau URL penuh.</li>
    <li>Nyahkod teks yang dienkod peratusan, termasuk <code>+</code> yang digunakan untuk ruang dalam data borang.</li>
    <li>Enkod atau nyahkod senarai: setiap baris diproses secara berasingan.</li>
    <li>Klik Tukar untuk membalikkan tindakan yang baru anda lakukan.</li>
</ul>

<h2>Cara mengenkod atau menyahkod URL</h2>
<ol>
    <li>Tampal teks atau URL anda ke dalam anak tetingkap Input.</li>
    <li>Pilih Enkod atau Nyahkod, dan Komponen URL atau URL Penuh.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Komponen URL atau URL penuh?</h2>
<p>Pilih <strong>Komponen URL</strong> untuk nilai yang anda letakkan di dalam URL, seperti istilah carian: ia mengenkod setiap aksara khas, termasuk <code>/</code>, <code>?</code> dan <code>&amp;</code>. Pilih <strong>URL Penuh</strong> untuk keseluruhan alamat: ia mengekalkan aksara yang memberikan URL strukturnya, supaya pautan itu tetap berfungsi.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

{{-- html-to-jsx page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar HTML kepada JSX untuk React</h2>
<p>Menyalin markup daripada templat, alat reka bentuk atau halaman lama ke dalam komponen React bermakna membetulkan berpuluh-puluh atribut secara manual. Tampal HTML di sini dan dapatkan JSX yang boleh terus dimasukkan ke dalam komponen.</p>

<h2>Apa yang boleh anda buat?</h2>
<ul>
    <li>Namakan semula atribut: <code>class</code> kepada <code>className</code>, <code>for</code> kepada <code>htmlFor</code>, <code>tabindex</code> kepada <code>tabIndex</code> dan banyak lagi.</li>
    <li>Tukar gaya sebaris kepada objek style.</li>
    <li>Tutup sendiri tag void seperti <code>&lt;img /&gt;</code> dan <code>&lt;input /&gt;</code>.</li>
    <li>Bungkus beberapa elemen akar dalam fragment, atau dalam keseluruhan komponen.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tampal HTML ke dalam anak tetingkap Input.</li>
    <li>Hidupkan Bungkus dalam komponen jika anda mahukan komponen siap sedia.</li>
    <li>Salin JSX ke dalam projek anda.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

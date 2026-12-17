{{-- html-to-jsx page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ubah HTML menjadi JSX untuk React</h2>
<p>Menyalin markup dari template, alat desain, atau halaman lama ke dalam komponen React berarti harus memperbaiki puluhan atribut secara manual. Tempel HTML di sini dan dapatkan JSX yang bisa langsung Anda masukkan ke dalam komponen.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Mengganti nama atribut: <code>class</code> menjadi <code>className</code>, <code>for</code> menjadi <code>htmlFor</code>, <code>tabindex</code> menjadi <code>tabIndex</code>, dan lainnya.</li>
    <li>Mengubah inline style menjadi objek style.</li>
    <li>Menjadikan tag void self-closing, seperti <code>&lt;img /&gt;</code> dan <code>&lt;input /&gt;</code>.</li>
    <li>Membungkus beberapa elemen root dalam fragment, atau dalam satu komponen utuh.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempel HTML ke panel Input.</li>
    <li>Aktifkan Bungkus dalam komponen jika Anda menginginkan komponen yang siap pakai.</li>
    <li>Salin JSX ke dalam proyek Anda.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

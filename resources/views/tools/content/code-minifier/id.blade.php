{{-- code-minifier page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>File lebih kecil, halaman lebih cepat</h2>
<p>Komentar dan indentasi memudahkan manusia membaca kode, tetapi browser tidak membutuhkannya. Menghapusnya membuat ukuran file lebih kecil, sehingga data yang perlu diunduh pun lebih sedikit.</p>

<h2>Cara memperkecil ukuran kode (minify)</h2>
<ol>
    <li>Pilih HTML, CSS, atau JavaScript.</li>
    <li>Tempel kode Anda atau buka file.</li>
    <li>Salin atau unduh hasilnya. Ukuran file ditampilkan di bawah setiap panel.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Yang tetap dipertahankan</h2>
<ul>
    <li>Teks di dalam <code>&lt;pre&gt;</code> dan <code>&lt;textarea&gt;</code>, tempat spasi terlihat</li>
    <li>Komentar lisensi yang diawali dengan <code>/*!</code></li>
    <li>Gaya dan skrip di dalam halaman HTML, yang juga ikut diperkecil</li>
</ul>

{{-- code-minifier page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fail lebih kecil, halaman lebih pantas</h2>
<p>Komen dan inden membantu manusia membaca kod, tetapi pelayar tidak memerlukannya. Membuangnya menjadikan fail lebih kecil, jadi kurang data yang perlu dimuat turun.</p>

<h2>Cara mengecilkan kod</h2>
<ol>
    <li>Pilih HTML, CSS atau JavaScript.</li>
    <li>Tampal kod anda atau buka fail.</li>
    <li>Salin atau muat turun hasilnya. Saiz dipaparkan di bawah setiap anak tetingkap.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Apa yang dikekalkan</h2>
<ul>
    <li>Teks di dalam <code>&lt;pre&gt;</code> dan <code>&lt;textarea&gt;</code>, di mana ruang kosong kelihatan</li>
    <li>Komen lesen yang bermula dengan <code>/*!</code></li>
    <li>Gaya dan skrip di dalam halaman HTML, yang turut dikecilkan</li>
</ul>

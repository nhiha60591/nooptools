{{-- json-to-toml page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi JSON ke TOML</h2>
<p>Butuh file konfigurasi dalam format TOML, tetapi datanya masih dalam JSON? Tempelkan di sini. Objek bersarang menjadi tabel TOML, dan daftar objek menjadi array tabel.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Mengubah objek bersarang menjadi <code>[tables]</code>.</li>
    <li>Mengubah daftar objek menjadi <code>[[arrays of tables]]</code>.</li>
    <li>Melewati nilai null, yang tidak didukung oleh TOML.</li>
    <li>Mengunduh hasilnya sebagai file <code>.toml</code>.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempelkan objek JSON ke panel Input.</li>
    <li>Periksa output TOML.</li>
    <li>Salin atau unduh hasilnya.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

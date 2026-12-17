{{-- toml-validator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Validasi file konfigurasi TOML</h2>
<p>TOML adalah format konfigurasi yang dipakai Cargo, pyproject.toml, Hugo, dan banyak alat lainnya. Satu tanda kutip yang hilang atau kunci ganda bisa menghentikan proses build. Tempel file Anda di sini untuk menemukan masalahnya dengan cepat.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Memeriksa sintaks berdasarkan TOML 1.0.</li>
    <li>Melihat baris dan kolom yang tepat dari kesalahan pertama.</li>
    <li>Mendeteksi kunci ganda, tanggal yang salah, serta string atau array yang tidak ditutup.</li>
    <li>Mendapatkan jumlah tabel dan kunci jika file valid.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempel TOML ke panel Input, atau buka file <code>.toml</code>.</li>
    <li>Baca hasilnya: valid, atau kesalahan beserta baris dan kolomnya.</li>
    <li>Perbaiki baris tersebut lalu periksa lagi.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

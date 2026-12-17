{{-- toml-to-json page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi TOML ke JSON</h2>
<p>Baca konfigurasi TOML dari kode yang hanya mengenal JSON, atau periksa Cargo.toml atau pyproject.toml sebagai data biasa. Tempel TOML dan dapatkan JSON yang sudah diformat.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Konversi tabel, tabel bersarang, dan array tabel.</li>
    <li>Ubah tanggal dan waktu TOML menjadi string ISO 8601.</li>
    <li>Lihat error beserta baris dan kolomnya.</li>
    <li>Pilih 2 spasi, 4 spasi, atau tab untuk JSON.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempel TOML ke panel Input, atau buka file <code>.toml</code>.</li>
    <li>Pilih indentasi.</li>
    <li>Salin JSON atau unduh.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

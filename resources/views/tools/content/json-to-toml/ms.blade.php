{{-- json-to-toml page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar JSON kepada TOML</h2>
<p>Perlukan fail konfigurasi dalam TOML tetapi data anda dalam JSON? Tampalkan di sini. Objek bersarang menjadi jadual TOML dan senarai objek menjadi tatasusunan jadual.</p>

<h2>Apa yang boleh anda lakukan dengannya?</h2>
<ul>
    <li>Tukar objek bersarang kepada <code>[tables]</code>.</li>
    <li>Tukar senarai objek kepada <code>[[arrays of tables]]</code>.</li>
    <li>Langkau nilai null, yang tidak disokong oleh TOML.</li>
    <li>Muat turun hasilnya sebagai fail <code>.toml</code>.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tampalkan objek JSON ke dalam anak tingkap Input.</li>
    <li>Semak output TOML.</li>
    <li>Salin atau muat turunnya.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

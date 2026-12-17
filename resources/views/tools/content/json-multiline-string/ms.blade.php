{{-- json-multiline-string page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Letakkan teks berbilang baris dalam JSON</h2>
<p>Templat, pertanyaan SQL, badan e-mel dan prom selalunya perlu diletakkan dalam nilai JSON. JSON tidak membenarkan pemisah baris dalam rentetan, jadi ia mesti di-escape. Tampal teks anda dan dapatkan rentetan JSON yang sah.</p>

<h2>Apakah yang boleh anda lakukan dengannya?</h2>
<ul>
    <li>Escape pemisah baris, tab, tanda petikan dan garis miring terbalik.</li>
    <li>Pilih sama ada untuk membungkus hasilnya dengan tanda petikan.</li>
    <li>Nyahkodkan rentetan JSON kembali kepada teks yang boleh dibaca.</li>
    <li>Kekalkan mana-mana bahasa dan emoji seperti asalnya.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tampal teks anda ke dalam anak tetingkap Input.</li>
    <li>Pilih Encode atau Decode.</li>
    <li>Salin hasilnya ke dalam JSON anda.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

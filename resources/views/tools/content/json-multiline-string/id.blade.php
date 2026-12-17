{{-- json-multiline-string page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Masukkan teks multibaris ke dalam JSON</h2>
<p>Template, kueri SQL, isi email, dan prompt sering kali perlu dimasukkan ke dalam nilai JSON. JSON tidak mengizinkan baris baru di dalam string, jadi baris baru harus di-escape. Tempel teks Anda dan dapatkan string JSON yang valid.</p>

<h2>Apa saja yang bisa dilakukan?</h2>
<ul>
    <li>Escape baris baru, tab, tanda kutip, dan garis miring terbalik.</li>
    <li>Pilih apakah hasilnya diapit tanda kutip atau tidak.</li>
    <li>Decode string JSON kembali menjadi teks yang mudah dibaca.</li>
    <li>Pertahankan teks dalam bahasa apa pun dan emoji apa adanya.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempel teks Anda ke panel Input.</li>
    <li>Pilih Encode atau Decode.</li>
    <li>Salin hasilnya ke dalam JSON Anda.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

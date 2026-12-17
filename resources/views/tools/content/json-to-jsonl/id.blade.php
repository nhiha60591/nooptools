{{-- json-to-jsonl page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi antara JSON dan JSON Lines</h2>
<p>Banyak alat, mulai dari BigQuery dan Elasticsearch hingga fine-tuning OpenAI, membutuhkan satu record JSON per baris. Ubah array JSON menjadi JSONL, atau ubah JSONL kembali menjadi array yang mudah dibaca.</p>

<h2>Apa yang bisa Anda lakukan?</h2>
<ul>
    <li>Ubah array JSON menjadi JSONL, satu objek ringkas per baris.</li>
    <li>Ubah JSONL kembali menjadi array JSON yang diformat rapi.</li>
    <li>Temukan baris yang tepat berisi JSON tidak valid dalam file JSONL.</li>
    <li>Unduh hasilnya sebagai <code>.jsonl</code> atau <code>.json</code>.</li>
</ul>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Tempel array JSON atau JSONL ke panel Input.</li>
    <li>Pilih arah konversi, atau tekan Tukar.</li>
    <li>Salin atau unduh hasilnya.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

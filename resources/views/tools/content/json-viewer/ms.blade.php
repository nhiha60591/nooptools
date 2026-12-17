{{-- json-viewer page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Terokai JSON sebagai pepohon</h2>
<p>Respons API yang panjang dan fail konfigurasi sukar dibaca sebagai teks mentah. Tampal di sini dan semak data sebagai pepohon: buka hanya bahagian yang anda perlukan, cari kunci atau nilai, dan salin laluan tepat ke mana-mana medan.</p>

<h2>Apa yang boleh anda lakukan dengan JSON Viewer ini?</h2>
<ul>
    <li>Buka dan tutup objek serta tatasusunan, atau kembangkan dan lipat semuanya sekaligus.</li>
    <li>Lihat berapa item yang ada dalam setiap objek dan tatasusunan, seperti <code>{4}</code> atau <code>[3]</code>.</li>
    <li>Cari kunci dan nilai. Padanan diserlahkan dan pepohon dibuka untuk menunjukkannya.</li>
    <li>Klik satu baris untuk mendapatkan laluannya, seperti <code>$.employees.employee[0].firstName</code>, sedia untuk digunakan dalam kod.</li>
    <li>Buka pautan dalam nilai rentetan dengan satu klik.</li>
    <li>Salin atau muat turun JSON yang telah diformat, dengan kunci disusun mengikut abjad jika anda mahu.</li>
</ul>

<h2>Cara melihat JSON</h2>
<ol>
    <li>Tampal JSON anda dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Semak pepohon di sebelah kanan. Klik anak panah untuk membuka atau menutup nod.</li>
    <li>Taip dalam kotak carian untuk mencari kunci atau nilai.</li>
    <li>Klik satu baris dan gunakan Salin laluan untuk menyalin kedudukannya dalam dokumen.</li>
</ol>

<h2>Membaca pepohon</h2>
<table>
    <thead><tr><th>Dipaparkan sebagai</th><th>Maksud</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Objek dengan 3 kunci.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Tatasusunan dengan 2 item. Item dinomborkan bermula dari 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Rentetan.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Nombor, boolean dan nilai kosong.</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

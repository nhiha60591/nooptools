{{-- json-formatter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format, sahkan dan minimumkan JSON</h2>
<p>Tampal JSON daripada respons API, baris log atau fail konfigurasi dan dapatkannya semula dalam format berinden yang mudah dibaca. Pemformat ini juga menyemak sama ada JSON sah dan memberitahu anda di mana ia rosak.</p>

<h2>Apa yang boleh anda lakukan dengan pemformat JSON ini?</h2>
<ul>
    <li>Cetak JSON dengan kemas menggunakan 2 ruang, 4 ruang atau tab.</li>
    <li>Minimumkan JSON menjadi satu baris untuk menjimatkan ruang dalam permintaan dan storan.</li>
    <li>Isih kunci objek mengikut abjad, yang memudahkan perbandingan antara dua dokumen.</li>
    <li>Cari ralat sintaks dengan pantas: mesej memberikan baris dan lajur masalah tersebut.</li>
    <li>Buka fail <code>.json</code> dari komputer anda dan muat turun hasilnya.</li>
</ul>

<h2>Cara memformat JSON</h2>
<ol>
    <li>Tampal JSON anda ke dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Pilih Format atau Minimumkan, dan indeng yang anda mahukan.</li>
    <li>Hidupkan Isih kunci jika anda mahu kunci dalam susunan abjad.</li>
    <li>Salin hasilnya atau muat turunnya sebagai fail <code>.json</code>.</li>
</ol>

<h2>Ralat JSON yang biasa</h2>
<table>
    <thead><tr><th>Ralat</th><th>Pembetulan</th></tr></thead>
    <tbody>
        <tr><td>Koma di hujung: <code>[1, 2,]</code></td><td>Buang koma selepas item terakhir.</td></tr>
        <tr><td>Tanda petik tunggal: <code>{'a': 1}</code></td><td>Gunakan tanda petik dua untuk kunci dan rentetan.</td></tr>
        <tr><td>Kunci tanpa petikan: <code>{a: 1}</code></td><td>Letakkan setiap kunci dalam tanda petik dua.</td></tr>
        <tr><td>Ulasan: <code>// nota</code></td><td>Buangkannya. JSON tidak membenarkan ulasan.</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

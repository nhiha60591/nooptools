{{-- yaml-formatter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>YAML kemas yang boleh anda percayai</h2>
<p>YAML bergantung pada inden, jadi satu ruang yang salah boleh merosakkan fail konfigurasi. Alat ini menyemak fail dan menulisnya semula dengan inden yang seragam, tanpa mengubah sebarang nilai.</p>

<h2>Cara memformat YAML</h2>
<ol>
    <li>Tampal YAML anda atau buka fail.</li>
    <li>Pilih 2 atau 4 ruang.</li>
    <li>Hidupkan <strong>Isih kunci</strong> jika anda mahu kunci disusun mengikut abjad.</li>
    <li>Salin atau muat turun hasilnya. Jika fail mempunyai ralat, anda akan melihat baris dan lajurnya.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

<h2>Kesilapan YAML yang biasa</h2>
<ul>
    <li>Menggunakan tab dan bukannya ruang</li>
    <li>Tertinggal ruang selepas tanda titik bertindih, seperti dalam <code>name:Demo</code></li>
    <li>Menulis versi seperti <code>1.10</code> tanpa petikan, yang dibaca oleh banyak program sebagai nombor 1.1</li>
</ul>

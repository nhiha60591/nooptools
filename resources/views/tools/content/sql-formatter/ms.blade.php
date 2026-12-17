{{-- sql-formatter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format kueri SQL</h2>
<p>Tampal kueri panjang dalam satu baris daripada kod anda, log ORM atau laporan kueri perlahan, dan dapatkan SQL yang kemas dengan satu klausa setiap baris. SQL yang mudah dibaca lebih senang disemak, dinyahpepijat dan ditampal ke dalam pull request.</p>

<h2>Apakah yang boleh anda lakukan dengan pemformat SQL ini?</h2>
<ul>
    <li>Format untuk SQL Standard, MySQL, PostgreSQL, SQLite, SQL Server atau Oracle PL/SQL.</li>
    <li>Tulis kata kunci dalam HURUF BESAR atau huruf kecil, atau kekalkan seperti yang ditaip.</li>
    <li>Inden dengan 2 ruang, 4 ruang atau tab.</li>
    <li>Format beberapa pernyataan sekaligus, dipisahkan dengan titik koma.</li>
</ul>

<h2>Cara memformat SQL</h2>
<ol>
    <li>Tampal SQL anda ke dalam anak tetingkap Input, atau klik Buka fail untuk memuatkan fail <code>.sql</code>.</li>
    <li>Pilih dialek yang digunakan oleh pangkalan data anda, kes kata kunci dan inden.</li>
    <li>Salin hasilnya atau muat turunnya sebagai fail <code>.sql</code>.</li>
</ol>

<h2>Perkara yang perlu diketahui</h2>
<p>Pemformat ini hanya menukar ruang kosong dan kes kata kunci. Ia tidak menjalankan kueri anda dan tidak bersambung ke mana-mana pangkalan data, jadi ia tidak dapat memastikan sama ada jadual atau lajur wujud.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

{{-- sql-formatter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Format query SQL</h2>
<p>Tempel query panjang satu baris dari kode, log ORM, atau laporan slow query, lalu dapatkan SQL yang rapi dengan satu klausa per baris. SQL yang mudah dibaca lebih gampang ditinjau, di-debug, dan ditempel ke pull request.</p>

<h2>Apa saja yang bisa dilakukan dengan formatter SQL ini?</h2>
<ul>
    <li>Format untuk Standard SQL, MySQL, PostgreSQL, SQLite, SQL Server, atau Oracle PL/SQL.</li>
    <li>Tulis kata kunci dalam HURUF BESAR atau huruf kecil, atau biarkan seperti yang diketik.</li>
    <li>Indentasi dengan 2 spasi, 4 spasi, atau tab.</li>
    <li>Format beberapa pernyataan sekaligus yang dipisahkan titik koma.</li>
</ul>

<h2>Cara memformat SQL</h2>
<ol>
    <li>Tempel SQL Anda ke panel Input, atau klik Buka file untuk memuat file <code>.sql</code>.</li>
    <li>Pilih dialek yang digunakan database Anda, format huruf kata kunci, dan indentasi.</li>
    <li>Salin hasilnya atau unduh sebagai file <code>.sql</code>.</li>
</ol>

<h2>Perlu diketahui</h2>
<p>Formatter ini hanya mengubah spasi dan format huruf kata kunci. Query Anda tidak pernah dijalankan dan tidak terhubung ke database mana pun, jadi formatter ini tidak dapat mengetahui apakah tabel atau kolom benar-benar ada.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

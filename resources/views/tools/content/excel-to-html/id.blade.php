{{-- excel-to-html page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ubah sel spreadsheet menjadi tabel HTML</h2>
<p>Salin rentang sel dari Excel, Google Sheets, atau Numbers, lalu tempel di sini. Anda akan mendapatkan tabel HTML yang rapi untuk dimasukkan ke halaman web, email, atau CMS, lengkap dengan pratinjau tampilannya.</p>

<h2>Apa saja yang bisa dilakukan dengan konverter ini?</h2>
<ul>
    <li>Tempel sel langsung dari spreadsheet (dipisahkan tab) atau gunakan CSV.</li>
    <li>Jadikan baris pertama sebagai header dengan sel <code>&lt;th&gt;</code>, atau nonaktifkan.</li>
    <li>Pertahankan baris baru di dalam sel sebagai <code>&lt;br&gt;</code>.</li>
    <li>Dapatkan output yang aman: karakter khusus di-escape.</li>
</ul>

<h2>Cara mengonversi Excel ke HTML</h2>
<ol>
    <li>Pilih sel di spreadsheet Anda, lalu salin.</li>
    <li>Tempel ke panel Input.</li>
    <li>Tentukan apakah baris pertama adalah header.</li>
    <li>Salin HTML-nya atau unduh sebagai file.</li>
</ol>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

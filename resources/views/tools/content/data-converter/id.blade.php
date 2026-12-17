{{-- data-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Konversi antara JSON, YAML, XML, dan CSV</h2>
<p>Pindahkan data antarformat tanpa menulis skrip. Ubah respons API JSON menjadi YAML untuk file konfigurasi, hasil ekspor CSV menjadi JSON untuk aplikasi Anda, atau feed XML menjadi JSON yang mudah diolah.</p>

<h2>Apa saja yang bisa dilakukan dengan konverter ini?</h2>
<ul>
    <li>Konversi ke arah mana pun antara JSON, YAML, XML, dan CSV.</li>
    <li>Klik Tukar untuk menjadikan output sebagai input dan membalik arah konversi.</li>
    <li>Angka dan nilai true/false dari CSV dan XML menjadi angka dan boolean sungguhan di JSON dan YAML.</li>
    <li>Lihat pesan galat yang jelas beserta nomor barisnya jika file CSV tidak valid.</li>
    <li>Unduh hasilnya dengan ekstensi yang sesuai.</li>
</ul>

<h2>Cara mengonversi data</h2>
<ol>
    <li>Tempel data Anda ke panel Input, atau klik Buka file.</li>
    <li>Pilih format Dari dan Ke.</li>
    <li>Salin hasilnya atau unduh.</li>
</ol>

<h2>Format mana yang sebaiknya digunakan?</h2>
<table>
    <thead><tr><th>Format</th><th>Paling cocok untuk</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API dan aplikasi web</td></tr>
        <tr><td>YAML</td><td>File konfigurasi yang diedit manusia, seperti Docker Compose, Kubernetes, dan pipeline CI</td></tr>
        <tr><td>XML</td><td>API lama, feed, dan dokumen dengan atribut</td></tr>
        <tr><td>CSV</td><td>Tabel untuk spreadsheet seperti Excel dan Google Sheets</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

{{-- data-converter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar antara JSON, YAML, XML dan CSV</h2>
<p>Pindahkan data antara format tanpa menulis skrip. Tukar respons API JSON kepada YAML untuk fail konfigurasi, eksport CSV kepada JSON untuk aplikasi anda, atau suapan XML kepada JSON yang boleh anda gunakan.</p>

<h2>Apa yang boleh anda lakukan dengan penukar ini?</h2>
<ul>
    <li>Tukar dalam mana-mana arah antara JSON, YAML, XML dan CSV.</li>
    <li>Klik Tukar Tempat untuk menjadikan output sebagai input semula dan membalikkan arah.</li>
    <li>Dapatkan nombor dan nilai benar/palsu daripada CSV dan XML sebagai nombor dan boolean sebenar dalam JSON dan YAML.</li>
    <li>Lihat ralat yang jelas dengan nombor baris apabila fail CSV tidak sah.</li>
    <li>Muat turun hasilnya dengan sambungan fail yang betul.</li>
</ul>

<h2>Cara menukar data</h2>
<ol>
    <li>Tampal data anda ke dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Pilih format Dari dan Kepada.</li>
    <li>Salin hasilnya atau muat turunnya.</li>
</ol>

<h2>Format mana yang patut saya guna?</h2>
<table>
    <thead><tr><th>Format</th><th>Sesuai untuk</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API dan aplikasi web</td></tr>
        <tr><td>YAML</td><td>Fail konfigurasi yang disunting oleh manusia, seperti Docker Compose, Kubernetes dan saluran CI</td></tr>
        <tr><td>XML</td><td>API lama, suapan dan dokumen dengan atribut</td></tr>
        <tr><td>CSV</td><td>Jadual untuk hamparan seperti Excel dan Google Sheets</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

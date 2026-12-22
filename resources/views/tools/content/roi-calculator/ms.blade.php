{{-- roi-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Berbaloikah pelaburan itu?</h2>
<p>Pulangan atas pelaburan (ROI) menunjukkan berapa banyak yang diperoleh daripada sesuatu pelaburan berbanding kosnya. Masukkan jumlah yang anda laburkan dan jumlah yang anda terima semula untuk melihat keuntungan, ROI dan gandaan wang. Tambah tempoh anda memegangnya untuk melihat ROI tahunan, supaya anda boleh membandingkan pelaburan yang tempohnya berbeza.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Masukkan <strong>Jumlah dilaburkan</strong>, termasuk yuran.</li>
    <li>Masukkan <strong>Jumlah pulangan</strong>: harga jualan atau nilai semasa, ditambah sebarang pendapatan yang dibayar.</li>
    <li>Secara pilihan, masukkan <strong>Tahun dipegang</strong>.</li>
    <li>Baca hasilnya. Ia dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Keuntungan</td><td>pulangan − dilaburkan</td></tr>
        <tr><td>ROI</td><td>(pulangan − dilaburkan) ÷ dilaburkan</td></tr>
        <tr><td>ROI tahunan</td><td>(pulangan ÷ dilaburkan)<sup>1 ÷ tahun</sup> − 1</td></tr>
        <tr><td>Gandaan wang</td><td>pulangan ÷ dilaburkan</td></tr>
    </tbody>
</table>

<h2>Contoh pengiraan</h2>
<p>Anda melabur 10,000.00 dan menerima semula 15,000.00 selepas 3 tahun. Keuntungannya ialah 5,000.00, iaitu ROI 50%, bersamaan 14.47% setahun secara tahunan.</p>
<x-calculator-example :tool="$tool" />

<h2>Kepentingan ROI tahunan</h2>
<p>Pulangan 50% kedengaran lebih baik daripada 30%, tetapi tidak jika ia mengambil masa sepuluh tahun berbanding dua tahun. ROI tahunan meletakkan kedua-duanya pada skala tahunan yang sama: 50% selama 10 tahun ialah kira-kira 4.1% setahun, manakala 30% selama 2 tahun ialah kira-kira 14% setahun.</p>

{{-- mortgage-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Total cicilan hunian bulanan Anda</h2>
<p>Cicilan KPR bukan hanya soal pinjamannya saja. Masukkan harga rumah, uang muka, suku bunga, dan jangka waktu, lalu tambahkan pajak properti, asuransi rumah, dan iuran HOA untuk melihat berapa yang benar-benar Anda bayar setiap bulan.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Masukkan <strong>Harga rumah</strong> dan <strong>Uang muka</strong> Anda dalam bentuk persentase dari harga rumah.</li>
    <li>Masukkan <strong>Suku bunga tahunan</strong> dan <strong>Jangka waktu pinjaman</strong> dalam tahun.</li>
    <li>Masukkan <strong>Pajak properti</strong> dan <strong>Asuransi rumah</strong> per tahun, serta <strong>Iuran HOA</strong> bulanan jika ada. Biarkan di angka 0 jika Anda hanya ingin melihat pokok dan bunga.</li>
    <li>Lihat hasilnya. Hasil diperbarui otomatis saat Anda mengetik.</li>
</ol>

<h2>Rumus</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Jumlah pinjaman (P)</td><td>harga rumah − uang muka</td></tr>
        <tr><td>Pokok &amp; bunga</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Cicilan bulanan</td><td>pokok &amp; bunga + (pajak properti + asuransi) ÷ 12 + HOA</td></tr>
        <tr><td>Total bunga</td><td>pokok &amp; bunga × n − P</td></tr>
    </tbody>
</table>
<p>r adalah suku bunga bulanan (suku bunga tahunan ÷ 12) dan n adalah jumlah cicilan bulanan (tahun × 12).</p>

<h2>Contoh perhitungan</h2>
<p>Rumah seharga 400.000,00 dengan uang muka 20% menyisakan pinjaman 320.000,00. Dengan bunga 6,5% selama 30 tahun, pokok dan bunga adalah 2.022,62 per bulan. Dengan pajak properti 4.800,00 dan asuransi 1.500,00 per tahun, total cicilannya adalah 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Sebelum mengajukan</h2>
<ul>
    <li><strong>PMI.</strong> Jika uang muka kurang dari 20%, pemberi pinjaman sering menambahkan asuransi hipotek swasta (PMI). Tambahkan biaya tahunannya ke kolom asuransi.</li>
    <li><strong>Biaya penutupan.</strong> Biaya saat penandatanganan biasanya 2–5% dari pinjaman dan tidak termasuk dalam cicilan bulanan.</li>
    <li><strong>Jangka waktu.</strong> Pinjaman 15 tahun memiliki cicilan lebih tinggi daripada pinjaman 30 tahun, tetapi total bunganya jauh lebih rendah.</li>
</ul>

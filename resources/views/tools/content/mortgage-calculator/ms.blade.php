{{-- mortgage-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bayaran perumahan bulanan penuh anda</h2>
<p>Bayaran gadai janji bukan sekadar pinjaman itu sendiri. Masukkan harga rumah, bayaran pendahuluan, kadar faedah dan tempoh pinjaman, kemudian tambah cukai harta, insurans rumah dan yuran HOA untuk melihat jumlah sebenar yang akan anda bayar setiap bulan.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Masukkan <strong>Harga rumah</strong> dan <strong>Bayaran pendahuluan</strong> anda sebagai peratusan daripadanya.</li>
    <li>Masukkan <strong>Kadar faedah tahunan</strong> dan <strong>Tempoh pinjaman</strong> dalam tahun.</li>
    <li>Masukkan <strong>Cukai harta</strong> dan <strong>Insurans rumah</strong> setahun, serta <strong>Yuran HOA</strong> sebulan jika ada. Biarkan pada 0 untuk melihat pokok dan faedah sahaja.</li>
    <li>Baca hasilnya. Hasil dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Jumlah pinjaman (P)</td><td>harga rumah − bayaran pendahuluan</td></tr>
        <tr><td>Pokok &amp; faedah</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Bayaran bulanan</td><td>pokok &amp; faedah + (cukai harta + insurans) ÷ 12 + HOA</td></tr>
        <tr><td>Jumlah faedah</td><td>pokok &amp; faedah × n − P</td></tr>
    </tbody>
</table>
<p>r ialah kadar bulanan (kadar tahunan ÷ 12) dan n ialah bilangan bayaran bulanan (tahun × 12).</p>

<h2>Contoh pengiraan</h2>
<p>Rumah bernilai 400,000.00 dengan bayaran pendahuluan 20% menghasilkan pinjaman 320,000.00. Pada kadar 6.5% selama 30 tahun, pokok dan faedah ialah 2,022.62 sebulan. Dengan cukai harta 4,800.00 dan insurans 1,500.00 setahun, bayaran penuh ialah 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Sebelum anda memohon</h2>
<ul>
    <li><strong>PMI.</strong> Jika bayaran pendahuluan kurang daripada 20%, pemberi pinjaman selalunya menambah insurans gadai janji swasta (PMI). Tambahkan kos tahunannya ke dalam ruangan insurans.</li>
    <li><strong>Kos penutupan.</strong> Yuran semasa menandatangani biasanya 2–5% daripada pinjaman dan bukan sebahagian daripada bayaran bulanan.</li>
    <li><strong>Tempoh.</strong> Pinjaman 15 tahun mempunyai bayaran yang lebih tinggi daripada pinjaman 30 tahun, tetapi jumlah faedahnya jauh lebih rendah.</li>
</ul>

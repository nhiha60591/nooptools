{{-- loan-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kos sebenar sesuatu pinjaman</h2>
<p>Masukkan jumlah yang anda pinjam, kadar faedah tahunan dan tempoh untuk melunaskannya. Anda akan melihat bayaran bulanan, jumlah faedah, jumlah yang dibayar dan bila pinjaman berakhir. Tambahkan bayaran tambahan bulanan untuk melihat berapa awal pinjaman dapat dilunaskan dan berapa banyak faedah yang dijimatkan.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Masukkan <strong>Jumlah pinjaman</strong>.</li>
    <li>Masukkan <strong>Kadar faedah tahunan</strong> daripada tawaran pinjaman anda.</li>
    <li>Di bawah <strong>Tetapan</strong>, pilih sama ada tempoh dalam tahun atau bulan, kemudian masukkan <strong>Tempoh pinjaman</strong>.</li>
    <li>Secara pilihan, masukkan <strong>Bayaran tambahan bulanan</strong>.</li>
    <li>Baca keputusannya. Ia dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Keputusan</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Kadar bulanan (r)</td><td>kadar tahunan ÷ 12</td></tr>
        <tr><td>Bayaran bulanan</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Jumlah dibayar</td><td>bayaran bulanan × n</td></tr>
        <tr><td>Jumlah faedah</td><td>jumlah dibayar − P</td></tr>
    </tbody>
</table>
<p>P ialah jumlah pinjaman dan n ialah bilangan bayaran bulanan. Dengan bayaran tambahan, pinjaman dilunaskan bulan demi bulan: faedah setiap bulan dikenakan ke atas baki yang tinggal, dan selebihnya bayaran mengurangkan baki tersebut.</p>

<h2>Contoh pengiraan</h2>
<p>Pinjaman sebanyak 20,000.00 pada kadar 6.5% setahun selama 5 tahun mempunyai bayaran bulanan sebanyak 391.32. Dalam 60 bayaran, anda membayar 23,479.38, dengan 3,479.38 daripadanya ialah faedah.</p>
<x-calculator-example :tool="$tool" />

<h2>Cara membayar faedah yang lebih rendah</h2>
<ul>
    <li><strong>Buat bayaran tambahan setiap bulan.</strong> Dalam contoh di atas, tambahan 100.00 sebulan menamatkan pinjaman 13 bulan lebih awal dan menjimatkan faedah sebanyak 823.87.</li>
    <li><strong>Pilih tempoh yang lebih pendek.</strong> Bayaran bulanan lebih tinggi, tetapi faedah mempunyai masa yang lebih singkat untuk terkumpul.</li>
    <li><strong>Bandingkan kadar.</strong> Walaupun separuh mata peratusan boleh memberi perbezaan ketara pada pinjaman yang besar atau panjang.</li>
</ul>
<p>Semak dengan pemberi pinjaman anda bahawa bayaran tambahan dimasukkan ke dalam pokok pinjaman dan tiada yuran penyelesaian awal.</p>

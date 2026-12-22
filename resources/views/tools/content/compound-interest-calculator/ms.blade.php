{{-- compound-interest-calculator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lihat wang anda berkembang</h2>
<p>Masukkan jumlah permulaan, jumlah yang anda tambah setiap bulan, kadar faedah dan berapa tahun anda akan menyimpan. Anda akan melihat baki akhir, berapa banyak daripadanya ialah faedah dan kadar tahunan efektif bagi pengkompaunan yang anda pilih.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Masukkan <strong>Jumlah permulaan</strong> dan <strong>Caruman bulanan</strong>.</li>
    <li>Masukkan <strong>Kadar faedah tahunan</strong> dan bilangan <strong>Tahun</strong>.</li>
    <li>Di bawah <strong>Tetapan</strong>, pilih kekerapan faedah dikompaunkan.</li>
    <li>Baca hasilnya. Hasil dikemas kini semasa anda menaip.</li>
</ol>

<h2>Formula</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Formula</th></tr>
    </thead>
    <tbody>
        <tr><td>Pertumbuhan bulanan (g)</td><td>(1 + rate ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Baki akhir</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Kadar tahunan efektif</td><td>(1 + rate ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Faedah diperoleh</td><td>baki akhir − P − C × n</td></tr>
    </tbody>
</table>
<p>P ialah jumlah permulaan, C caruman bulanan, n bilangan bulan dan k bilangan kali faedah dikompaunkan setahun (1, 4, 12 atau 365).</p>

<h2>Contoh pengiraan</h2>
<p>Bermula dengan 10,000.00 dan menambah 200.00 sebulan pada kadar 7% yang dikompaunkan setiap bulan, anda akan memperoleh 54,713.58 selepas 10 tahun. Anda melabur 34,000.00, maka 20,713.58 ialah faedah.</p>
<x-calculator-example :tool="$tool" />

<h2>Masa melakukan kerja berat</h2>
<p>Faedah menjana faedah, jadi pertumbuhan semakin pantas apabila anda menunggu lebih lama. Dengan angka di atas, 20 tahun berbanding 10 tahun menghasilkan lebih daripada dua kali ganda, walaupun anda hanya menambah 24,000.00 lagi. Bermula awal lebih penting daripada kekerapan pengkompaunan.</p>

{{-- compound-interest-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lihat uang Anda bertumbuh</h2>
<p>Masukkan jumlah awal, besar setoran setiap bulan, suku bunga, dan berapa tahun Anda menabung. Anda akan melihat saldo akhir, berapa bagian darinya yang berupa bunga, dan suku bunga efektif tahunan sesuai pilihan periode pemajemukan.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Masukkan <strong>Jumlah awal</strong> dan <strong>Setoran bulanan</strong>.</li>
    <li>Masukkan <strong>Suku bunga tahunan</strong> dan jumlah <strong>Tahun</strong>.</li>
    <li>Di bagian <strong>Pengaturan</strong>, pilih seberapa sering bunga dimajemukkan.</li>
    <li>Baca hasilnya. Hasil diperbarui saat Anda mengetik.</li>
</ol>

<h2>Rumus</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Pertumbuhan bulanan (g)</td><td>(1 + suku bunga ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Saldo akhir</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Suku bunga efektif tahunan</td><td>(1 + suku bunga ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Bunga yang diperoleh</td><td>saldo akhir − P − C × n</td></tr>
    </tbody>
</table>
<p>P adalah jumlah awal, C setoran bulanan, n jumlah bulan, dan k berapa kali bunga dimajemukkan dalam setahun (1, 4, 12, atau 365).</p>

<h2>Contoh perhitungan</h2>
<p>Dengan jumlah awal 10.000,00 dan setoran 200,00 per bulan pada bunga 7% yang dimajemukkan setiap bulan, saldo Anda menjadi 54.713,58 setelah 10 tahun. Total yang Anda setorkan adalah 34.000,00, sehingga 20.713,58 merupakan bunga.</p>
<x-calculator-example :tool="$tool" />

<h2>Waktu yang bekerja paling keras</h2>
<p>Bunga menghasilkan bunga, sehingga pertumbuhan makin cepat seiring waktu. Dengan angka di atas, 20 tahun dibandingkan 10 tahun menghasilkan lebih dari dua kali lipat, padahal Anda hanya menambah setoran 24.000,00. Mulai lebih awal jauh lebih berpengaruh daripada seberapa sering bunga dimajemukkan.</p>

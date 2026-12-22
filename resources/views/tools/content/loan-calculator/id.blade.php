{{-- loan-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Berapa biaya pinjaman sebenarnya</h2>
<p>Masukkan jumlah yang Anda pinjam, suku bunga tahunan, dan jangka waktu pelunasannya. Anda akan melihat cicilan bulanan, total bunga, total pembayaran, dan kapan pinjaman lunas. Tambahkan pembayaran tambahan bulanan untuk melihat seberapa cepat pinjaman lunas dan berapa bunga yang bisa dihemat.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Masukkan <strong>Jumlah pinjaman</strong>.</li>
    <li>Masukkan <strong>Suku bunga tahunan</strong> sesuai penawaran pinjaman Anda.</li>
    <li>Di bagian <strong>Pengaturan</strong>, pilih apakah jangka waktu dalam tahun atau bulan, lalu masukkan <strong>Jangka waktu pinjaman</strong>.</li>
    <li>Jika perlu, masukkan <strong>Pembayaran tambahan bulanan</strong>.</li>
    <li>Lihat hasilnya. Hasil diperbarui otomatis saat Anda mengetik.</li>
</ol>

<h2>Rumus</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Suku bunga bulanan (r)</td><td>suku bunga tahunan ÷ 12</td></tr>
        <tr><td>Cicilan bulanan</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Total pembayaran</td><td>cicilan bulanan × n</td></tr>
        <tr><td>Total bunga</td><td>total pembayaran − P</td></tr>
    </tbody>
</table>
<p>P adalah jumlah pinjaman dan n adalah jumlah cicilan bulanan. Jika ada pembayaran tambahan, pinjaman dilunasi bulan demi bulan: bunga setiap bulan dihitung dari sisa pokok pinjaman, dan sisa pembayaran mengurangi pokok tersebut.</p>

<h2>Contoh perhitungan</h2>
<p>Pinjaman sebesar 20.000,00 dengan bunga 6,5% per tahun selama 5 tahun memiliki cicilan bulanan 391,32. Selama 60 kali cicilan, total pembayaran Anda adalah 23.479,38, dan 3.479,38 di antaranya adalah bunga.</p>
<x-calculator-example :tool="$tool" />

<h2>Cara membayar bunga lebih sedikit</h2>
<ul>
    <li><strong>Bayar tambahan setiap bulan.</strong> Pada contoh di atas, tambahan 100,00 per bulan melunasi pinjaman 13 bulan lebih cepat dan menghemat bunga 823,87.</li>
    <li><strong>Pilih jangka waktu lebih pendek.</strong> Cicilan bulanan memang lebih besar, tetapi bunga punya waktu lebih singkat untuk menumpuk.</li>
    <li><strong>Bandingkan suku bunga.</strong> Selisih setengah persen saja sudah terasa untuk pinjaman yang besar atau berjangka panjang.</li>
</ul>
<p>Pastikan kepada pemberi pinjaman bahwa pembayaran tambahan masuk ke pokok pinjaman dan tidak ada denda pelunasan dipercepat.</p>

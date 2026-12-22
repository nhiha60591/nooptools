{{-- savings-goal-calculator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ubah target menjadi rencana bulanan</h2>
<p>Entah untuk uang muka rumah, mobil, atau dana darurat, masukkan berapa yang Anda butuhkan, berapa yang sudah ditabung, suku bunga, dan kapan uang itu diperlukan. Anda akan melihat berapa yang harus disisihkan setiap bulan untuk mencapainya.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Masukkan <strong>Target tabungan</strong> dan <strong>Tabungan saat ini</strong> Anda.</li>
    <li>Masukkan <strong>Suku bunga tahunan</strong> yang diperoleh tabungan Anda. Gunakan 0% untuk uang tunai.</li>
    <li>Masukkan <strong>Jangka waktu mencapai target (tahun)</strong>.</li>
    <li>Lihat setoran bulanan. Hasilnya diperbarui saat Anda mengetik.</li>
</ol>

<h2>Rumus</h2>
<table>
    <thead>
        <tr><th>Hasil</th><th>Rumus</th></tr>
    </thead>
    <tbody>
        <tr><td>Pertumbuhan bulanan (g)</td><td>1 + suku bunga ÷ 12</td></tr>
        <tr><td>Kekurangan yang dibutuhkan</td><td>target − tabungan saat ini × g<sup>n</sup></td></tr>
        <tr><td>Setoran bulanan</td><td>kekurangan yang dibutuhkan × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n adalah jumlah bulan. Tanpa bunga, setoran bulanan sama dengan kekurangan yang dibutuhkan ÷ n.</p>

<h2>Contoh perhitungan</h2>
<p>Untuk mencapai 50.000,00 dalam 5 tahun dengan tabungan awal 5.000,00 dan bunga 4%, Anda perlu menyetor 662,08 per bulan. Total setoran Anda adalah 39.724,61, dan bunga menambahkan 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Agar tetap konsisten</h2>
<ul>
    <li><strong>Otomatiskan.</strong> Atur transfer otomatis setiap hari gajian agar uang sudah tertabung sebelum sempat terpakai.</li>
    <li><strong>Beri waktu lebih lama.</strong> Satu tahun tambahan menurunkan setoran bulanan dan membuat bunga bekerja lebih banyak.</li>
    <li><strong>Periksa kembali.</strong> Saat suku bunga atau tabungan Anda berubah, masukkan angka baru agar rencana tetap sesuai jalur.</li>
</ul>

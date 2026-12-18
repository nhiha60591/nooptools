{{-- vietqr-generator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Terima pembayaran transfer bank dengan kode QR</h2>
<p>VietQR adalah standar kode QR nasional untuk transfer bank di Vietnam, yang dikelola oleh NAPAS. Pembayar memindai kode Anda di aplikasi perbankan mereka, lalu bank, nomor rekening, dan nama Anda terisi otomatis dan tinggal dikonfirmasi. Tidak ada salah ketik dan tidak ada biaya untuk kode QR-nya.</p>
<p>Alat ini membuat kode VietQR langsung di browser Anda. Nomor rekening dan jumlah transfer tidak pernah dikirim ke server kami, dan kode QR yang dibuat tidak memiliki masa berlaku.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Pilih <strong>Bank</strong> Anda dan masukkan <strong>Nomor rekening</strong>.</li>
    <li>Pilih <strong>Jenis</strong>: <strong>Statis</strong> agar pembayar mengisi jumlahnya sendiri, atau <strong>Dinamis</strong> untuk menyertakan jumlah.</li>
    <li>Untuk kode dinamis, masukkan <strong>Jumlah (VND)</strong>. Jika mau, tambahkan <strong>Catatan transfer</strong>, misalnya nomor pesanan.</li>
    <li>Pilih gaya <strong>Titik</strong> dan <strong>Sudut</strong>, <strong>Warna</strong>, serta <strong>Format</strong> gambar.</li>
    <li>Klik <strong>Unduh</strong>, lalu pindai kode dengan aplikasi perbankan Anda sendiri untuk memeriksa detailnya sebelum dibagikan.</li>
</ol>

<h2>Statis atau dinamis?</h2>
<table>
    <thead>
        <tr><th></th><th>Statis</th><th>Dinamis</th></tr>
    </thead>
    <tbody>
        <tr><td>Isi</td><td>Bank dan nomor rekening</td><td>Bank, nomor rekening, dan jumlah</td></tr>
        <tr><td>Jumlah</td><td>Diketik oleh pembayar</td><td>Terisi otomatis untuk pembayar</td></tr>
        <tr><td>Cocok untuk</td><td>Papan di meja kasir toko, lapak, atau kotak tip</td><td>Tagihan, pesanan online, uang sewa, dan tagihan patungan</td></tr>
        <tr><td>Penggunaan ulang</td><td>Cetak sekali, pakai untuk setiap pembayaran</td><td>Buat kode baru untuk setiap jumlah</td></tr>
    </tbody>
</table>
<p>Kedua jenis bisa menyertakan catatan transfer. Cantumkan nomor pesanan atau nomor faktur di dalamnya, agar Anda mudah mencocokkan setiap pembayaran di mutasi rekening.</p>

<h2>Apa isi kode VietQR</h2>
<p>Kode ini berisi teks dalam format EMVCo yang digunakan bank di seluruh dunia, dengan kolom-kolom berikut:</p>
<ul>
    <li>ID skema VietQR dan nomor identifikasi bank (BIN) 6 digit, misalnya <code>970436</code> untuk Vietcombank.</li>
    <li>Nomor rekening Anda dan kode layanan untuk transfer ke rekening.</li>
    <li>Mata uang (dong Vietnam) dan negara (Vietnam).</li>
    <li>Untuk kode dinamis, jumlah transfer; serta catatan transfer, jika Anda menambahkannya.</li>
    <li>Checksum, sehingga aplikasi perbankan bisa mendeteksi apakah kode rusak atau diubah.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Selalu pindai kode baru dengan aplikasi perbankan Anda sendiri terlebih dahulu dan periksa nama rekening yang muncul.</li>
    <li>Gunakan nomor rekening dari aplikasi perbankan Anda, bukan nomor kartu.</li>
    <li>Buat catatan transfer singkat dan tanpa tanda aksen. Tanda aksen akan dihapus secara otomatis.</li>
    <li>Saat mencetak kode statis untuk meja kasir, buat lebarnya minimal 3 cm dan pastikan tetap rata dan bersih.</li>
</ul>

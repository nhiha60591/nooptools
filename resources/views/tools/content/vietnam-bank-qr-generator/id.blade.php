{{-- vietnam-bank-qr-generator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Terima pembayaran lewat transfer bank dengan kode QR</h2>
<p>VietQR adalah standar kode QR nasional untuk transfer bank di Vietnam yang dikelola oleh NAPAS. Pembayar memindai kode Anda di aplikasi perbankan mereka, lalu bank, rekening, dan nama Anda terisi otomatis dan tinggal dikonfirmasi. Tidak ada salah ketik dan tidak ada biaya untuk kode QR-nya.</p>
<p>Alat ini membuat kode VietQR langsung di browser Anda. Nomor rekening dan jumlah transfer tidak pernah dikirim ke server kami, dan kode tidak memiliki masa berlaku.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Pilih <strong>Bank</strong> Anda dan masukkan <strong>Nomor rekening</strong>.</li>
    <li>Pilih <strong>Jenis</strong>: <strong>Statis</strong> agar pembayar mengisi sendiri jumlahnya, atau <strong>Dinamis</strong> untuk menyertakan jumlah.</li>
    <li>Untuk kode dinamis, masukkan <strong>Jumlah (VND)</strong>.</li>
    <li>Jika perlu, tambahkan <strong>ID transaksi</strong>, seperti nomor pesanan atau faktur, serta <strong>Catatan transfer</strong>.</li>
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
        <tr><td>Jumlah</td><td>Diketik oleh pembayar</td><td>Sudah terisi untuk pembayar</td></tr>
        <tr><td>Cocok untuk</td><td>Papan di meja kasir toko, lapak, atau kotak tip</td><td>Faktur, pesanan online, uang sewa, dan tagihan bersama</td></tr>
        <tr><td>Pemakaian ulang</td><td>Cetak sekali, pakai untuk setiap pembayaran</td><td>Buat kode baru untuk setiap jumlah</td></tr>
    </tbody>
</table>
<p>Kedua jenis dapat menyertakan ID transaksi dan catatan transfer. ID transaksi ditambahkan di awal catatan, sehingga muncul di mutasi rekening Anda dan Anda bisa mencocokkan setiap pembayaran dengan pesanannya.</p>

<h2>Isi kode VietQR</h2>
<p>Kode ini menyimpan teks dalam format EMVCo yang dipakai bank di seluruh dunia, dengan kolom berikut:</p>
<ul>
    <li>ID skema VietQR dan nomor identifikasi bank (BIN) 6 digit, seperti <code>970436</code> untuk Vietcombank.</li>
    <li>Nomor rekening Anda dan kode layanan untuk transfer ke rekening.</li>
    <li>Mata uang (dong Vietnam) dan negara (Vietnam).</li>
    <li>Untuk kode dinamis, jumlah transfer.</li>
    <li>ID transaksi pada kolom referensi, serta catatan transfer, jika Anda menambahkannya.</li>
    <li>Checksum, agar aplikasi perbankan dapat mengetahui apakah kode rusak atau telah diubah.</li>
</ul>

<h2>Tips</h2>
<ul>
    <li>Selalu pindai kode baru dengan aplikasi perbankan Anda sendiri terlebih dahulu dan periksa nama rekening yang ditampilkan.</li>
    <li>Gunakan nomor rekening dari aplikasi perbankan Anda, bukan nomor kartu.</li>
    <li>Buat catatan transfer singkat dan tanpa aksen. Aksen dihapus secara otomatis.</li>
    <li>Saat mencetak kode statis untuk meja kasir, buat lebarnya minimal 3 cm, serta jaga agar tetap rata dan bersih.</li>
</ul>

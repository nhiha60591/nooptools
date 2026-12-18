{{-- qr-code-generator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Buat kode QR dari teks apa pun</h2>
<p>Kode QR adalah barcode berbentuk persegi yang bisa dibaca oleh kamera ponsel. Dengan memindainya, Anda bisa membuka situs web, terhubung ke jaringan Wi-Fi, menyimpan kontak, atau menampilkan pesan. Ketik atau tempel isi yang Anda inginkan, lalu kode QR langsung muncul dan siap diunduh.</p>
<p>Kode yang dibuat bersifat statis: isinya disimpan langsung di dalam pola kode. Kode ini tidak pernah kedaluwarsa, tidak memiliki batas pemindaian, dan tidak mengarahkan orang melalui tautan pelacak. Semuanya dibuat di browser Anda, sehingga apa pun yang Anda ketik tidak dikirim ke server kami.</p>

<h2>Cara menggunakan</h2>
<ol>
    <li>Tempel tautan atau ketik teks Anda di sebelah kiri. Untuk Wi-Fi, kontak, dan lainnya, gunakan salah satu format di bawah.</li>
    <li>Pilih <strong>SVG</strong> untuk cetak dan aplikasi desain, atau <strong>PNG</strong> untuk dokumen, chat, dan situs web.</li>
    <li>Atur <strong>Ukuran (px)</strong> dan <strong>Margin</strong> di sekeliling kode.</li>
    <li>Atur tampilannya: pilih bentuk <strong>Titik</strong>, <strong>Sudut</strong>, dan <strong>Titik sudut</strong>, tentukan <strong>Warna</strong> dan <strong>Latar belakang</strong>, lalu tambahkan <strong>Logo</strong> jika Anda mau.</li>
    <li>Klik <strong>Unduh</strong> untuk menyimpan gambar, atau <strong>Salin</strong> untuk menyalin markup SVG atau data URL PNG.</li>
    <li>Pindai kode dengan ponsel Anda sebelum dicetak atau dibagikan.</li>
</ol>

<h2>Apa saja yang bisa dimasukkan ke kode QR</h2>
<p>Ponsel mengenali format-format ini dan menawarkan tindakan yang sesuai, seperti terhubung ke jaringan atau menelepon nomor tersebut.</p>
<table>
    <thead>
        <tr><th>Jenis</th><th>Teks yang dimasukkan</th></tr>
    </thead>
    <tbody>
        <tr><td>Situs web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Jaringan Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Email</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Panggilan telepon</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Pesan teks</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Lokasi</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kartu kontak</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Teks biasa</td><td>Teks apa pun, dalam bahasa apa pun</td></tr>
    </tbody>
</table>
<p>Untuk Wi-Fi, gunakan <code>T:WPA</code> untuk jaringan WPA dan WPA2, <code>T:WEP</code> untuk jaringan yang lebih lama, atau <code>T:nopass</code> untuk jaringan terbuka. Tambahkan garis miring terbalik (backslash) sebelum <code>;</code>, <code>,</code>, <code>:</code>, atau <code>\</code> pada nama jaringan atau kata sandi.</p>

<h2>Atur tampilan kode QR Anda</h2>
<table>
    <thead>
        <tr><th>Opsi</th><th>Pilihan</th></tr>
    </thead>
    <tbody>
        <tr><td>Titik</td><td>Persegi, Membulat (titik yang bersebelahan menyatu menjadi bentuk yang halus), atau Titik (titik bulat)</td></tr>
        <tr><td>Sudut</td><td>Persegi, Membulat, atau Lingkaran untuk tiga kotak besar di sudut</td></tr>
        <tr><td>Titik sudut</td><td>Persegi, Membulat, atau Lingkaran untuk titik di dalam setiap kotak sudut</td></tr>
        <tr><td>Latar belakang transparan</td><td>Membiarkan latar belakang kosong, sehingga kode bisa diletakkan di atas desain Anda sendiri</td></tr>
        <tr><td>Logo</td><td>Gambar dari perangkat Anda, diletakkan di tengah di atas alas kecil; <strong>Ukuran logo (%)</strong> menentukan lebarnya</td></tr>
    </tbody>
</table>
<p>Saat Anda menambahkan logo, kode selalu memakai koreksi kesalahan Tinggi, sehingga tetap bisa dibaca meskipun logo menutupi sebagian kode. Logo Anda dibaca di browser dan tidak pernah diunggah.</p>

<h2>Tingkat koreksi kesalahan</h2>
<p>Kode QR menyimpan data pemulihan tambahan, sehingga tetap bisa dibaca saat sebagian kode rusak atau tertutup. Tingkat yang lebih tinggi lebih tahan terhadap kerusakan, tetapi membuat kode lebih padat.</p>
<table>
    <thead>
        <tr><th>Tingkat</th><th>Dapat memulihkan</th><th>Cocok untuk</th></tr>
    </thead>
    <tbody>
        <tr><td>Rendah</td><td>Sekitar 7%</td><td>Teks panjang yang ditampilkan di layar</td></tr>
        <tr><td>Sedang</td><td>Sekitar 15%</td><td>Sebagian besar penggunaan</td></tr>
        <tr><td>Quartile</td><td>Sekitar 25%</td><td>Kode cetak yang mungkin aus</td></tr>
        <tr><td>Tinggi</td><td>Sekitar 30%</td><td>Cetakan kecil, permukaan kasar, atau dengan logo di atasnya</td></tr>
    </tbody>
</table>

<h2>Tips agar kode selalu terpindai</h2>
<ul>
    <li>Jaga kontras yang kuat: kode gelap di atas latar belakang terang. Kode dengan warna terbalik atau pucat gagal dipindai di banyak ponsel.</li>
    <li>Dengan latar belakang transparan, letakkan kode di area yang terang dan polos, bukan di atas foto atau warna gelap.</li>
    <li>Sisakan margin minimal 4 modul di sekeliling kode. Pemindai membutuhkan area kosong ini untuk menemukan kode.</li>
    <li>Cetak dengan lebar minimal 2 cm, dan lebih besar jika orang akan memindainya dari jauh.</li>
    <li>Isi yang lebih pendek menghasilkan kode yang lebih sederhana. Gunakan tautan pendek, bukan URL panjang dengan parameter pelacakan.</li>
    <li>Gunakan SVG saat mencetak dalam ukuran besar, agar tepinya tetap tajam.</li>
</ul>

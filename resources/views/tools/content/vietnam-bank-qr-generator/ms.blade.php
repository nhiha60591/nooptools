{{-- vietnam-bank-qr-generator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Terima bayaran melalui pindahan bank dengan kod QR</h2>
<p>Bank di Vietnam berkongsi satu piawaian kod QR untuk pindahan, yang diuruskan oleh NAPAS, rangkaian pembayaran kebangsaan. Pembayar mengimbas kod anda dalam aplikasi perbankan mereka, melihat bank, akaun dan nama anda telah diisi, lalu mengesahkan pindahan. Tiada kesilapan menaip dan tiada yuran untuk kod QR.</p>
<p>Alat ini menghasilkan kod QR pindahan bank ini dalam pelayar anda. Nombor akaun dan jumlah anda tidak pernah dihantar ke pelayan kami, dan kod tersebut tidak akan tamat tempoh.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Pilih <strong>Bank</strong> anda dan masukkan <strong>Nombor akaun</strong> anda.</li>
    <li>Pilih <strong>Jenis</strong>: <strong>Statik</strong> supaya pembayar memasukkan jumlah, atau <strong>Dinamik</strong> untuk menyertakan jumlah.</li>
    <li>Untuk kod dinamik, masukkan <strong>Jumlah (VND)</strong>.</li>
    <li>Secara pilihan, tambah <strong>ID transaksi</strong>, seperti nombor pesanan atau invois, dan <strong>Nota pindahan</strong>.</li>
    <li>Pilih gaya <strong>Titik</strong> dan <strong>Sudut</strong>, <strong>Warna</strong>, dan <strong>Format</strong> imej.</li>
    <li>Klik <strong>Muat turun</strong>, kemudian imbas kod dengan aplikasi perbankan anda sendiri untuk menyemak butirannya sebelum anda berkongsinya.</li>
</ol>

<h2>Statik atau dinamik?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>Mengandungi</td><td>Bank dan nombor akaun</td><td>Bank, nombor akaun dan jumlah</td></tr>
        <tr><td>Jumlah</td><td>Pembayar menaipnya</td><td>Diisi untuk pembayar</td></tr>
        <tr><td>Paling sesuai untuk</td><td>Papan tanda di kaunter kedai, gerai atau tabung tip</td><td>Invois, pesanan dalam talian, sewa dan bil kongsi</td></tr>
        <tr><td>Guna semula</td><td>Cetak sekali, guna untuk setiap pembayaran</td><td>Buat kod baharu untuk setiap jumlah</td></tr>
    </tbody>
</table>
<p>Kedua-dua jenis boleh menyertakan ID transaksi dan nota pindahan. ID transaksi ditambah pada permulaan nota, jadi ia dipaparkan dalam penyata bank anda dan anda boleh memadankan setiap pembayaran dengan pesanannya.</p>

<h2>Apa yang terdapat dalam kod QR pindahan bank</h2>
<p>Kod ini menyimpan teks dalam format EMVCo yang digunakan oleh bank di seluruh dunia, dengan medan berikut:</p>
<ul>
    <li>ID skim NAPAS dan nombor pengenalan bank (BIN) 6 digit bagi bank tersebut, seperti <code>970436</code> untuk Vietcombank.</li>
    <li>Nombor akaun anda dan kod perkhidmatan untuk pindahan ke akaun.</li>
    <li>Mata wang (dong Vietnam) dan negara (Vietnam).</li>
    <li>Untuk kod dinamik, jumlah.</li>
    <li>ID transaksi dalam medan rujukan, dan nota pindahan, jika anda menambahnya.</li>
    <li>Cek jumlah (checksum), supaya aplikasi perbankan dapat mengetahui jika kod rosak atau diubah.</li>
</ul>

<h2>Tip</h2>
<ul>
    <li>Sentiasa imbas kod baharu dengan aplikasi perbankan anda sendiri terlebih dahulu dan semak nama akaun yang dipaparkan.</li>
    <li>Gunakan nombor akaun daripada aplikasi perbankan anda, bukan nombor kad anda.</li>
    <li>Pastikan nota pindahan pendek dan tanpa aksen. Aksen dibuang secara automatik.</li>
    <li>Apabila mencetak kod statik untuk kaunter, jadikan lebarnya sekurang-kurangnya 3 cm dan pastikan ia rata dan bersih.</li>
</ul>

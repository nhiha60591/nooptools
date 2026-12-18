{{-- 2fa-code-generator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dapatkan kode 2FA dari kunci rahasia Anda</h2>
<p>Autentikasi dua faktor (2FA) meminta kode 6 digit yang berubah setiap 30 detik. Aplikasi autentikator membuat kode itu dari sebuah kunci rahasia, begitu pula alat ini. Tempel kuncinya, lalu kode saat ini akan muncul beserta hitungan mundur menuju kode berikutnya.</p>
<p>Semuanya berjalan di browser Anda. Kunci rahasia Anda tidak pernah dikirim ke server kami atau disimpan.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Salin kunci rahasia 2FA dari situs yang sedang Anda atur, atau dari cadangan Anda.</li>
    <li>Tempel di sebelah kiri. Anda juga bisa menempelkan tautan <code>otpauth://</code>, atau beberapa kunci sekaligus, satu per baris.</li>
    <li>Salin kodenya sebelum hitungan mundur habis. Kode baru akan muncul secara otomatis.</li>
    <li>Ubah <strong>Digit</strong>, <strong>Periode (detik)</strong>, atau <strong>Algoritma</strong> hanya jika situs meminta pengaturan yang tidak standar.</li>
</ol>

<h2>Yang bisa Anda tempel</h2>
<table>
    <thead>
        <tr><th>Input</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Kunci rahasia</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Kunci rahasia dengan spasi</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Tautan otpauth:// dari kode QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Pengaturan di dalam tautan <code>otpauth://</code>, seperti jumlah digit atau periode, diprioritaskan di atas opsi yang Anda pilih.</p>

<h2>Cara kerja kode 2FA</h2>
<p>Kode mengikuti standar TOTP (RFC 6238), yang digunakan oleh Google Authenticator, Microsoft Authenticator, Authy, dan sebagian besar situs web.</p>
<ol>
    <li>Kunci rahasia didekode dari Base32 menjadi byte yang dimiliki bersama oleh Anda dan situs web.</li>
    <li>Waktu saat ini dibagi menjadi langkah-langkah 30 detik, sehingga semua orang mendapatkan nomor langkah yang sama.</li>
    <li>HMAC-SHA1 dari nomor langkah, dengan kunci rahasia sebagai kuncinya, dipotong menjadi angka 6 digit.</li>
    <li>Situs web melakukan perhitungan yang sama. Jika angkanya cocok, Anda berhasil masuk.</li>
</ol>
<p>Karena hanya waktu dan kunci rahasia yang diperlukan, kode tetap berfungsi secara offline. Namun, jam perangkat Anda harus akurat.</p>

<h2>Jaga keamanan kunci rahasia Anda</h2>
<ul>
    <li>Kunci rahasia 2FA sama sensitifnya dengan kata sandi. Siapa pun yang memilikinya bisa membuat kode Anda.</li>
    <li>Simpan cadangan di pengelola kata sandi atau catatan terenkripsi, jangan pernah di email atau obrolan biasa.</li>
    <li>Tempel kunci rahasia hanya di alat yang berjalan di browser Anda, seperti alat ini.</li>
</ul>

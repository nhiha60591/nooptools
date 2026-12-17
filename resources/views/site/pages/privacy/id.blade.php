{{-- privacy page content (id). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Kebijakan ini menjelaskan informasi apa yang dikumpulkan {{ config('app.name') }} (“kami”) saat Anda menggunakan {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (“situs”), alasan kami mengumpulkannya, dan pilihan yang Anda miliki.</p>

<h2>Ringkasnya</h2>
<ul>
    <li>Alat berjalan di browser Anda. <strong>Apa pun yang Anda ketik, tempel, atau buka di alat diproses di perangkat Anda dan tidak pernah dikirim ke server kami.</strong></li>
    <li>Dengan persetujuan Anda jika diwajibkan hukum, kami menggunakan Google Analytics untuk menghitung kunjungan dan melihat alat mana yang digunakan.</li>
    <li>Jika Anda membuat akun, kami menyimpan data yang diperlukan untuk menjalankannya.</li>
    <li>Kami tidak menjual informasi pribadi Anda.</li>
</ul>

<h2>Data yang Anda masukkan ke alat</h2>
<p>Teks, file, gambar, dan pengaturan yang Anda masukkan ke alat diproses oleh kode yang berjalan di browser Anda. Kami tidak mengunggah, menyimpan, atau mencatatnya. Beberapa alat menyimpan masukan terbaru atau preferensi Anda di penyimpanan lokal browser agar tetap ada saat Anda kembali; Anda dapat menghapusnya kapan saja di pengaturan browser.</p>

<h2>Informasi yang dikumpulkan secara otomatis</h2>
<h3>Log server</h3>
<p>Seperti kebanyakan situs web, infrastruktur hosting kami mencatat informasi dasar permintaan seperti alamat IP, jenis browser, halaman yang diminta, dan waktu permintaan. Kami menggunakannya untuk menjaga situs tetap aman dan berfungsi, dan menyimpannya hanya selama diperlukan untuk tujuan tersebut.</p>

<h3>Analitik</h3>
<p>Kami menggunakan Google Analytics, yang dimuat melalui Google Tag Manager, untuk memahami cara situs digunakan: misalnya halaman yang dikunjungi, perkiraan asal pengunjung, dan jenis perangkat yang digunakan. Ini membantu kami memutuskan alat mana yang perlu ditingkatkan. Google Analytics tidak menerima konten yang Anda masukkan ke alat.</p>
<p>Pengunjung di Kawasan Ekonomi Eropa, Inggris, dan Swiss tidak dilacak dengan cookie analitik kecuali mereka menerimanya di banner cookie kami. Siapa pun dapat menerima atau menolak cookie analitik di banner dan mengubah pilihannya nanti melalui tautan “Pengaturan cookie” di footer. Jika cookie analitik ditolak, Google mungkin tetap menerima sinyal dasar tanpa cookie yang tidak mengidentifikasi Anda. Pelajari lebih lanjut tentang <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">cara Google menggunakan informasi dari situs yang menggunakan layanannya</a>.</p>

<h2>Cookie dan penyimpanan lokal</h2>
<table>
    <thead>
        <tr><th>Nama</th><th>Tujuan</th><th>Jenis</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Mengingat bahasa yang Anda pilih</td><td>Wajib</td></tr>
        <tr><td>Sesi dan <code>XSRF-TOKEN</code></td><td>Membuat Anda tetap masuk dan melindungi formulir dari pemalsuan</td><td>Wajib</td></tr>
        <tr><td>Tampilan, pilihan cookie, dan pengaturan alat (penyimpanan lokal)</td><td>Mengingat mode gelap, pilihan cookie, dan preferensi alat Anda</td><td>Wajib</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: membedakan pengunjung dan sesi</td><td>Analitik, hanya dengan persetujuan jika diwajibkan</td></tr>
    </tbody>
</table>

<h2>Akun</h2>
<p>Anda dapat menggunakan semua alat tanpa akun. Jika Anda mendaftar, kami menyimpan nama, alamat email, kata sandi yang di-hash secara aman, dan, jika Anda mengaktifkannya, data autentikasi dua faktor dan passkey. Kami menggunakan informasi ini hanya untuk menyediakan akun Anda, menjaga keamanannya, dan mengirim pesan terkait, seperti verifikasi email dan pengaturan ulang kata sandi. Anda dapat menghapus akun kapan saja dari pengaturan akun, yang akan menghapus informasi ini.</p>

<h2>Dasar hukum</h2>
<p>Jika GDPR atau undang-undang serupa berlaku, kami mengandalkan persetujuan Anda untuk cookie analitik, pelaksanaan perjanjian kami dengan Anda untuk akun, dan kepentingan sah kami dalam menjaga situs tetap aman dan berfungsi untuk log server dan cookie wajib.</p>

<h2>Berbagi informasi</h2>
<p>Kami hanya berbagi informasi dengan penyedia layanan yang membantu menjalankan situs, seperti penyedia hosting, layanan pengiriman email, dan Google untuk analitik, dan hanya sejauh yang diperlukan untuk layanan mereka. Kami juga dapat mengungkapkan informasi jika diwajibkan hukum. Kami tidak menjual atau menyewakan informasi pribadi. Beberapa penyedia mungkin memproses data di luar negara Anda, dengan perlindungan yang diwajibkan oleh hukum yang berlaku.</p>

<h2>Penyimpanan data</h2>
<p>Informasi akun disimpan sampai Anda menghapus akun. Log server disimpan untuk jangka waktu terbatas demi keamanan dan pemecahan masalah. Data analitik disimpan sesuai periode retensi yang diatur di Google Analytics.</p>

<h2>Hak Anda</h2>
<p>Bergantung pada tempat tinggal Anda, Anda mungkin berhak mengakses, mengoreksi, menghapus, atau mengekspor informasi pribadi Anda, menolak atau membatasi penggunaannya, dan menarik persetujuan kapan saja. Anda juga dapat mengajukan keluhan ke otoritas perlindungan data setempat. Untuk mengajukan permintaan, kirim email ke <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Anak-anak</h2>
<p>Situs ini tidak ditujukan untuk anak di bawah 13 tahun, atau di bawah 16 tahun jika hukum setempat menetapkan usia lebih tinggi, dan kami tidak dengan sengaja mengumpulkan informasi pribadi mereka. Akun tidak ditujukan untuk mereka.</p>

<h2>Perubahan kebijakan ini</h2>
<p>Kami dapat memperbarui kebijakan ini seiring perubahan situs. Kami akan mengubah tanggal “Terakhir diperbarui” di bagian atas dan, untuk perubahan penting, berupaya secara wajar untuk memberi tahu Anda.</p>

<h2>Kontak</h2>
<p>Ada pertanyaan tentang kebijakan ini? Kirim email ke <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Jika terjemahan kebijakan ini berbeda dari versi bahasa Inggris, versi bahasa Inggris yang berlaku.</p>

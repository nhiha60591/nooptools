{{-- privacy page content (ms). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Dasar ini menerangkan maklumat yang dikumpul oleh {{ config('app.name') }} (“kami”) apabila anda menggunakan {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (“laman”), sebab kami mengumpulnya dan pilihan yang anda ada.</p>

<h2>Ringkasnya</h2>
<ul>
    <li>Alat berjalan dalam pelayar anda. <strong>Apa sahaja yang anda taip, tampal atau buka dalam alat diproses pada peranti anda dan tidak pernah dihantar ke pelayan kami.</strong></li>
    <li>Dengan persetujuan anda jika dikehendaki undang-undang, kami menggunakan Google Analytics untuk mengira lawatan dan melihat alat yang digunakan.</li>
    <li>Jika anda membuat akaun, kami menyimpan butiran yang diperlukan untuk mengendalikannya.</li>
    <li>Kami tidak menjual maklumat peribadi anda.</li>
</ul>

<h2>Data yang anda masukkan ke dalam alat</h2>
<p>Teks, fail, imej dan tetapan yang anda masukkan ke dalam alat diproses oleh kod yang berjalan dalam pelayar anda. Kami tidak memuat naik, menyimpan atau merekodkannya. Sesetengah alat menyimpan input terkini atau keutamaan anda dalam storan setempat pelayar supaya ia masih ada apabila anda kembali; anda boleh mengosongkannya pada bila-bila masa dalam tetapan pelayar.</p>

<h2>Maklumat yang dikumpul secara automatik</h2>
<h3>Log pelayan</h3>
<p>Seperti kebanyakan laman web, infrastruktur pengehosan kami merekodkan maklumat asas permintaan seperti alamat IP, jenis pelayar, halaman yang diminta dan masa permintaan. Kami menggunakannya untuk memastikan laman selamat dan berfungsi, dan menyimpannya hanya selama yang diperlukan untuk tujuan tersebut.</p>

<h3>Analitik</h3>
<p>Kami menggunakan Google Analytics, dimuatkan melalui Google Tag Manager, untuk memahami cara laman digunakan: contohnya halaman yang dilawati, anggaran asal pelawat dan jenis peranti yang digunakan. Ini membantu kami memutuskan alat yang perlu ditambah baik. Google Analytics tidak menerima kandungan yang anda masukkan ke dalam alat.</p>
<p>Pelawat di Kawasan Ekonomi Eropah, United Kingdom dan Switzerland tidak dijejaki dengan kuki analitik melainkan mereka menerimanya dalam sepanduk kuki kami. Sesiapa sahaja boleh menerima atau menolak kuki analitik dalam sepanduk dan menukar pilihan kemudian melalui pautan “Tetapan kuki” di bahagian bawah halaman. Apabila kuki analitik ditolak, Google mungkin masih menerima isyarat asas tanpa kuki yang tidak mengenal pasti anda. Ketahui lebih lanjut tentang <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">cara Google menggunakan maklumat daripada laman yang menggunakan perkhidmatannya</a>.</p>

<h2>Kuki dan storan setempat</h2>
<table>
    <thead>
        <tr><th>Nama</th><th>Tujuan</th><th>Jenis</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Mengingati bahasa yang anda pilih</td><td>Perlu</td></tr>
        <tr><td>Sesi dan <code>XSRF-TOKEN</code></td><td>Mengekalkan log masuk anda dan melindungi borang daripada pemalsuan</td><td>Perlu</td></tr>
        <tr><td>Penampilan, pilihan kuki dan tetapan alat (storan setempat)</td><td>Mengingati mod gelap, pilihan kuki dan keutamaan alat anda</td><td>Perlu</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: membezakan pelawat dan sesi</td><td>Analitik, hanya dengan persetujuan jika dikehendaki</td></tr>
    </tbody>
</table>

<h2>Akaun</h2>
<p>Anda boleh menggunakan semua alat tanpa akaun. Jika anda mendaftar, kami menyimpan nama, alamat e-mel, kata laluan yang di-hash dengan selamat dan, jika anda mengaktifkannya, butiran pengesahan dua faktor dan kunci laluan. Kami menggunakan maklumat ini hanya untuk menyediakan akaun anda, memastikannya selamat dan menghantar mesej berkaitan, seperti pengesahan e-mel dan penetapan semula kata laluan. Anda boleh memadam akaun pada bila-bila masa dari tetapan akaun, dan maklumat ini akan dibuang.</p>

<h2>Asas undang-undang</h2>
<p>Jika GDPR atau undang-undang serupa terpakai, kami bergantung pada persetujuan anda untuk kuki analitik, pelaksanaan perjanjian kami dengan anda untuk akaun, dan kepentingan sah kami untuk memastikan laman selamat dan berfungsi bagi log pelayan dan kuki yang perlu.</p>

<h2>Perkongsian</h2>
<p>Kami hanya berkongsi maklumat dengan penyedia perkhidmatan yang membantu kami mengendalikan laman, seperti penyedia pengehosan, perkhidmatan penghantaran e-mel dan Google untuk analitik, dan hanya setakat yang perlu untuk perkhidmatan mereka. Kami juga boleh mendedahkan maklumat jika dikehendaki undang-undang. Kami tidak menjual atau menyewakan maklumat peribadi. Sesetengah penyedia mungkin memproses data di luar negara anda, dengan perlindungan yang dikehendaki undang-undang yang terpakai.</p>

<h2>Tempoh penyimpanan</h2>
<p>Maklumat akaun disimpan sehingga anda memadam akaun. Log pelayan disimpan untuk tempoh terhad bagi keselamatan dan penyelesaian masalah. Data analitik disimpan mengikut tempoh penyimpanan yang ditetapkan dalam Google Analytics.</p>

<h2>Hak anda</h2>
<p>Bergantung pada tempat tinggal anda, anda mungkin berhak untuk mengakses, membetulkan, memadam atau mengeksport maklumat peribadi anda, membantah atau mengehadkan cara kami menggunakannya, dan menarik balik persetujuan pada bila-bila masa. Anda juga boleh membuat aduan kepada pihak berkuasa perlindungan data tempatan. Untuk membuat permintaan, e-mel kami di <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Kanak-kanak</h2>
<p>Laman ini tidak ditujukan kepada kanak-kanak di bawah 13 tahun, atau di bawah 16 tahun jika undang-undang tempatan menetapkan umur lebih tinggi, dan kami tidak dengan sengaja mengumpul maklumat peribadi mereka. Akaun tidak ditujukan untuk mereka.</p>

<h2>Perubahan pada dasar ini</h2>
<p>Kami mungkin mengemas kini dasar ini apabila laman berubah. Kami akan menukar tarikh “Kali terakhir dikemas kini” di bahagian atas dan, bagi perubahan penting, berusaha secara munasabah untuk memaklumkan anda.</p>

<h2>Hubungi</h2>
<p>Ada soalan tentang dasar ini? E-mel <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Jika terjemahan dasar ini berbeza daripada versi bahasa Inggeris, versi bahasa Inggeris diguna pakai.</p>

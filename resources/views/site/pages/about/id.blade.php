{{-- about page content (id). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} adalah kumpulan alat kecil gratis untuk pekerjaan sehari-hari: memformat dan memvalidasi kode, mengonversi satuan, warna, dan tanggal, mengenkode dan mendekode data, membuat nilai uji, dan merapikan teks.</p>
<p>{{ config('app.name') }} (juga ditulis Noop Tools) adalah proyek independen. Proyek ini tidak berafiliasi dengan nopTools atau nopCommerce.</p>

<h2>Dibuat agar tidak merepotkan</h2>
<ul>
    <li><strong>Cepat.</strong> Setiap alat terbuka seketika dan langsung diperbarui saat Anda mengetik. Tidak perlu memasang apa pun atau membuat akun.</li>
    <li><strong>Gratis.</strong> Semua alat gratis tanpa batas penggunaan.</li>
    <li><strong>Tersedia dalam banyak bahasa.</strong> Situs ini diterjemahkan ke {{ count(config('app.supported_locales')) }} bahasa agar lebih banyak orang dapat menggunakannya dalam bahasa mereka sendiri.</li>
</ul>

<h2>Privat sejak dirancang</h2>
<p>Alat-alat ini berjalan sepenuhnya di browser Anda. Teks, file, dan nilai yang Anda masukkan diproses di perangkat Anda sendiri dan tidak pernah diunggah ke server kami. Karena itu, Anda dapat menggunakannya dengan aman untuk kode, log, dan data lain yang tidak ingin Anda bagikan.</p>
<p>Kami menggunakan Google Analytics, hanya dengan persetujuan Anda jika diwajibkan oleh hukum, untuk mengetahui alat mana yang berguna. <a href="{{ route('site.privacy') }}">Kebijakan Privasi</a> menjelaskan dengan tepat apa yang dikumpulkan.</p>

<h2>Hubungi kami</h2>
<p>Menemukan bug, terjemahan yang kurang tepat, atau punya ide alat baru? Sampaikan kepada kami melalui <a href="{{ route('site.contact') }}">halaman kontak</a>.</p>

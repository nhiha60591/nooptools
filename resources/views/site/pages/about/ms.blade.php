{{-- about page content (ms). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} ialah koleksi alat kecil percuma untuk tugasan harian: memformat dan mengesahkan kod, menukar unit, warna dan tarikh, mengekod dan menyahkod data, menjana nilai ujian dan mengemaskan teks.</p>
<p>{{ config('app.name') }} (juga ditulis Noop Tools) ialah projek bebas. Ia tidak bergabung dengan nopTools atau nopCommerce.</p>

<h2>Dibina supaya tidak mengganggu</h2>
<ul>
    <li><strong>Pantas.</strong> Setiap alat dibuka serta-merta dan dikemas kini semasa anda menaip. Tiada apa-apa untuk dipasang dan tiada akaun perlu dibuat.</li>
    <li><strong>Percuma.</strong> Semua alat percuma tanpa had penggunaan.</li>
    <li><strong>Dalam banyak bahasa.</strong> Laman ini diterjemahkan ke dalam {{ count(config('app.supported_locales')) }} bahasa supaya lebih ramai orang boleh menggunakannya dalam bahasa mereka sendiri.</li>
</ul>

<h2>Peribadi sejak reka bentuk</h2>
<p>Alat ini berjalan sepenuhnya dalam pelayar anda. Teks, fail dan nilai yang anda masukkan diproses pada peranti anda sendiri dan tidak pernah dimuat naik ke pelayan kami. Oleh itu, anda boleh menggunakannya dengan selamat untuk kod, log dan data lain yang anda tidak mahu kongsi.</p>
<p>Kami menggunakan Google Analytics, hanya dengan persetujuan anda jika dikehendaki undang-undang, untuk mengetahui alat yang berguna. <a href="{{ route('site.privacy') }}">Dasar Privasi</a> menerangkan dengan tepat apa yang dikumpul.</p>

<h2>Hubungi kami</h2>
<p>Menemui pepijat, terjemahan yang kurang tepat atau ada idea untuk alat baharu? Beritahu kami melalui <a href="{{ route('site.contact') }}">halaman hubungi</a>.</p>

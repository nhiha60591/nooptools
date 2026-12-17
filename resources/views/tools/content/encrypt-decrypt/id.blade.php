{{-- encrypt-decrypt page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Enkripsi dan dekripsi teks dengan kata sandi</h2>
<p>Perlu mengirim catatan, kunci, atau pesan pribadi lewat saluran yang tidak tepercaya? Enkripsi di sini dengan kata sandi, kirim hasilnya, lalu bagikan kata sandinya lewat cara lain. Penerima cukup mendekripsinya di halaman ini.</p>

<h2>Bagaimana cara kerjanya?</h2>
<ul>
    <li>Teks dienkripsi dengan AES-256-GCM, standar modern yang juga mendeteksi perubahan pada data.</li>
    <li>Kunci dibuat dari kata sandi Anda dengan PBKDF2-SHA-256 dan 250.000 putaran.</li>
    <li>Salt dan IV acak ditambahkan setiap kali, sehingga teks yang sama menghasilkan keluaran yang berbeda.</li>
    <li>Semuanya berjalan di browser Anda: teks maupun kata sandi tidak dikirim ke mana pun.</li>
</ul>

<h2>Cara mengenkripsi teks</h2>
<ol>
    <li>Pilih Enkripsi dan ketik kata sandi yang kuat.</li>
    <li>Tempelkan teks Anda ke panel Input.</li>
    <li>Salin teks yang sudah dienkripsi. Untuk membacanya, pilih Dekripsi, masukkan kata sandi yang sama, lalu tempelkan teksnya.</li>
</ol>

{{-- hash-generator page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Buat hash MD5, SHA-1, SHA-256, dan SHA-512</h2>
<p>Fungsi hash mengubah teks apa pun menjadi sidik jari dengan panjang tetap. Input yang sama selalu menghasilkan hash yang sama, dan perubahan satu huruf saja akan menghasilkan hash yang benar-benar berbeda. Gunakan hash untuk membandingkan file dan string, memeriksa unduhan, atau membuat kunci cache.</p>

<h2>Apa saja yang bisa dilakukan dengan generator hash ini?</h2>
<ul>
    <li>Dapatkan MD5, SHA-1, SHA-256, SHA-384, dan SHA-512 dari teks Anda sekaligus.</li>
    <li>Buat hash dari teks dalam bahasa apa pun dan emoji: teks dikodekan sebagai UTF-8 terlebih dahulu, seperti yang dilakukan sebagian besar bahasa pemrograman.</li>
    <li>Tampilkan hash dalam heksadesimal huruf kecil atau huruf besar.</li>
</ul>

<h2>Cara membuat hash</h2>
<ol>
    <li>Tempel teks Anda ke panel Input, atau klik Buka file.</li>
    <li>Salin hash yang Anda perlukan dari panel Output.</li>
</ol>

<h2>Hash mana yang sebaiknya saya gunakan?</h2>
<p>Gunakan SHA-256 atau yang lebih kuat untuk apa pun yang berkaitan dengan keamanan. MD5 dan SHA-1 sudah tidak aman untuk keperluan keamanan, tetapi masih cocok sebagai checksum cepat. Untuk menyimpan kata sandi, jangan gunakan hash-hash ini begitu saja: gunakan hash kata sandi yang lambat seperti bcrypt atau Argon2.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

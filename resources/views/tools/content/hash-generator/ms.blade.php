{{-- hash-generator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Jana hash MD5, SHA-1, SHA-256 dan SHA-512</h2>
<p>Fungsi hash menukar mana-mana teks kepada cap jari berpanjang tetap. Input yang sama sentiasa menghasilkan hash yang sama, dan walaupun satu huruf diubah, hash yang terhasil akan berbeza sepenuhnya. Gunakan hash untuk membandingkan fail dan rentetan, menyemak muat turun atau mencipta kunci cache.</p>

<h2>Apakah yang boleh anda lakukan dengan penjana hash ini?</h2>
<ul>
    <li>Dapatkan MD5, SHA-1, SHA-256, SHA-384 dan SHA-512 bagi teks anda sekaligus.</li>
    <li>Hash mana-mana bahasa dan emoji: teks dienkod dahulu sebagai UTF-8, seperti kebanyakan bahasa pengaturcaraan.</li>
    <li>Papar hash dalam heksadesimal huruf kecil atau huruf besar.</li>
</ul>

<h2>Cara menjana hash</h2>
<ol>
    <li>Tampal teks anda ke dalam anak tetingkap Input, atau klik Buka fail.</li>
    <li>Salin hash yang anda perlukan dari anak tetingkap Output.</li>
</ol>

<h2>Hash manakah patut saya guna?</h2>
<p>Gunakan SHA-256 atau yang lebih kuat untuk apa-apa yang berkaitan dengan keselamatan. MD5 dan SHA-1 sudah tidak selamat untuk tujuan keselamatan, tetapi masih sesuai sebagai checksum pantas. Untuk menyimpan kata laluan, jangan gunakan mana-mana hash ini secara sendirian: gunakan hash kata laluan yang perlahan seperti bcrypt atau Argon2.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

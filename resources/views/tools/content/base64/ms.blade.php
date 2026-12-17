{{-- base64 page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Menyahkod dan menyandi Base64</h2>
<p>Base64 menulis sebarang data hanya menggunakan huruf, digit, <code>+</code> dan <code>/</code>, supaya ia dapat dihantar dengan selamat melalui e-mel, JSON, URL dan pengepala HTTP. Gunakan alat ini untuk menyandi teks kepada Base64 atau menyahkod rentetan Base64 kembali kepada teks.</p>

<h2>Apa yang boleh anda lakukan dengan alat ini?</h2>
<ul>
    <li>Sandikan teks kepada Base64 dan nyahkodkan Base64 kepada teks, dengan sokongan UTF-8 sepenuhnya untuk aksara berloghat, emoji dan tulisan bukan Latin.</li>
    <li>Gunakan varian selamat-URL, yang menulis <code>-</code> dan <code>_</code> dan bukannya <code>+</code> dan <code>/</code>, untuk URL dan JWT.</li>
    <li>Klik Tukar untuk menyahkod apa yang baru anda sandikan, atau sebaliknya.</li>
</ul>

<h2>Cara menyandi atau menyahkod Base64</h2>
<ol>
    <li>Tampal teks atau rentetan Base64 anda ke dalam anak tetingkap Input.</li>
    <li>Pilih Sandi atau Nyahkod, dan aktifkan selamat-URL jika perlu.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Base64 bukan penyulitan</h2>
<p>Sesiapa sahaja boleh menyahkod Base64, jadi jangan sekali-kali menggunakannya untuk menyembunyikan kata laluan atau rahsia. Ia juga menjadikan data kira-kira satu pertiga lebih besar: setiap 3 bait menjadi 4 aksara.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

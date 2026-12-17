{{-- base64 page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encode dan decode Base64</h2>
<p>Base64 menuliskan data apa pun hanya dengan huruf, angka, <code>+</code>, dan <code>/</code>, sehingga data tersebut aman dikirim melalui email, JSON, URL, dan header HTTP. Gunakan alat ini untuk meng-encode teks ke Base64 atau men-decode string Base64 kembali menjadi teks.</p>

<h2>Apa saja yang bisa dilakukan dengan alat ini?</h2>
<ul>
    <li>Encode teks ke Base64 dan decode Base64 ke teks, dengan dukungan penuh UTF-8 untuk huruf beraksen, emoji, dan aksara non-Latin.</li>
    <li>Gunakan varian URL-safe, yang menulis <code>-</code> dan <code>_</code> sebagai pengganti <code>+</code> dan <code>/</code>, untuk URL dan JWT.</li>
    <li>Klik Tukar untuk men-decode hasil yang baru saja Anda encode, atau sebaliknya.</li>
</ul>

<h2>Cara encode atau decode Base64</h2>
<ol>
    <li>Tempelkan teks atau string Base64 Anda ke panel Input.</li>
    <li>Pilih Encode atau Decode, lalu aktifkan URL-safe jika diperlukan.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Base64 bukan enkripsi</h2>
<p>Siapa pun bisa men-decode Base64, jadi jangan pernah menggunakannya untuk menyembunyikan kata sandi atau data rahasia. Base64 juga membuat ukuran data bertambah sekitar sepertiga: setiap 3 byte menjadi 4 karakter.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

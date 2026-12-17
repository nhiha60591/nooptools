{{-- url-encoder page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Encode dan decode URL</h2>
<p>URL hanya boleh berisi sekumpulan karakter tertentu. Spasi, huruf beraksen, dan simbol seperti <code>&amp;</code> atau <code>=</code> harus di-percent-encode, misalnya spasi menjadi <code>%20</code>. Gunakan alat ini untuk meng-encode nilai untuk query string, atau men-decode URL yang sudah di-encode agar mudah dibaca.</p>

<h2>Apa yang bisa Anda lakukan dengan alat ini?</h2>
<ul>
    <li>Encode satu nilai (komponen URL) atau URL lengkap.</li>
    <li>Decode teks yang di-percent-encode, termasuk <code>+</code> yang dipakai sebagai spasi pada data formulir.</li>
    <li>Encode atau decode daftar: setiap baris diproses secara terpisah.</li>
    <li>Klik Tukar untuk membalik apa yang baru saja Anda lakukan.</li>
</ul>

<h2>Cara encode atau decode URL</h2>
<ol>
    <li>Tempelkan teks atau URL Anda ke panel Input.</li>
    <li>Pilih Encode atau Decode, lalu Komponen URL atau URL lengkap.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Komponen URL atau URL lengkap?</h2>
<p>Pilih <strong>Komponen URL</strong> untuk nilai yang Anda masukkan ke dalam URL, seperti kata kunci pencarian: semua karakter khusus akan di-encode, termasuk <code>/</code>, <code>?</code>, dan <code>&amp;</code>. Pilih <strong>URL lengkap</strong> untuk alamat utuh: karakter yang membentuk struktur URL tetap dipertahankan sehingga tautan tetap berfungsi.</p>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

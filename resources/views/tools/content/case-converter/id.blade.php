{{-- case-converter page content (id). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ubah teks antar-format penamaan</h2>
<p>Ganti nama variabel, kolom, dan key dalam hitungan detik. Tempel satu nama per baris, lalu ubah semuanya menjadi camelCase, snake_case, kebab-case, atau format lainnya. Konverter ini memisahkan kata dengan tepat, bahkan pada input campuran seperti <code>getUserByID</code> atau <code>HTTP response</code>.</p>

<h2>Apa saja yang bisa dilakukan dengan Konverter Huruf ini?</h2>
<ul>
    <li>Ubah ke camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, huruf kecil, atau HURUF BESAR.</li>
    <li>Ubah seluruh daftar sekaligus: setiap baris dikonversi secara terpisah.</li>
    <li>Gunakan bahasa apa pun, termasuk huruf beraksen.</li>
</ul>

<h2>Cara mengubah format huruf</h2>
<ol>
    <li>Tempel teks Anda ke panel Input, satu nama per baris.</li>
    <li>Pilih formatnya.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Sekilas tentang format penamaan</h2>
<table>
    <thead><tr><th>Format</th><th>Contoh</th><th>Umum dipakai di</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Variabel JavaScript dan Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nama kelas dan komponen</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby, dan kolom database</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, kelas CSS, dan nama file</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Konstanta dan variabel lingkungan</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

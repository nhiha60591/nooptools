{{-- case-converter page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tukar kes nama dengan pantas</h2>
<p>Namakan semula pembolehubah, lajur dan kunci dalam beberapa saat. Tampal satu nama setiap baris dan tukar semuanya kepada camelCase, snake_case, kebab-case atau kes lain. Penukar ini memisahkan perkataan dengan betul walaupun dalam input bercampur seperti <code>getUserByID</code> atau <code>HTTP response</code>.</p>

<h2>Apa yang boleh anda lakukan dengan penukar kes ini?</h2>
<ul>
    <li>Tukar kepada camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, huruf kecil atau HURUF BESAR.</li>
    <li>Tukar senarai penuh sekaligus: setiap baris ditukar secara berasingan.</li>
    <li>Gunakan mana-mana bahasa, termasuk huruf dengan tanda aksen.</li>
</ul>

<h2>Cara menukar kes</h2>
<ol>
    <li>Tampal teks anda ke dalam anak tetingkap Input, satu nama setiap baris.</li>
    <li>Pilih kesnya.</li>
    <li>Salin hasilnya.</li>
</ol>

<h2>Ringkasan kes penamaan</h2>
<table>
    <thead><tr><th>Kes</th><th>Contoh</th><th>Lazim digunakan dalam</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Pembolehubah JavaScript dan Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Nama kelas dan komponen</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby dan lajur pangkalan data</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, kelas CSS dan nama fail</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Pemalar dan pembolehubah persekitaran</td></tr>
    </tbody>
</table>

<h2>Contoh</h2>
<x-tool-example :tool="$tool" />

{{-- 2fa-code-generator page content (ms). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dapatkan kod 2FA daripada kunci rahsia anda</h2>
<p>Pengesahan dua faktor (2FA) meminta kod 6 digit yang berubah setiap 30 saat. Aplikasi pengesah menjana kod itu daripada kunci rahsia, begitu juga alat ini. Tampal kunci tersebut dan kod semasa akan muncul, lengkap dengan kiraan detik ke kod seterusnya.</p>
<p>Semuanya berjalan dalam pelayar anda. Rahsia anda tidak pernah dihantar ke pelayan kami atau disimpan.</p>

<h2>Cara menggunakannya</h2>
<ol>
    <li>Salin kunci rahsia 2FA daripada laman yang sedang anda sediakan, atau daripada sandaran anda.</li>
    <li>Tampalkannya di sebelah kiri. Anda juga boleh menampal pautan <code>otpauth://</code>, atau beberapa kunci, satu setiap baris.</li>
    <li>Salin kod sebelum kiraan detik tamat. Kod baharu akan muncul secara automatik.</li>
    <li>Tukar <strong>Digit</strong>, <strong>Tempoh (saat)</strong> atau <strong>Algoritma</strong> hanya jika laman tersebut meminta tetapan bukan standard.</li>
</ol>

<h2>Apa yang boleh anda tampal</h2>
<table>
    <thead>
        <tr><th>Input</th><th>Contoh</th></tr>
    </thead>
    <tbody>
        <tr><td>Kunci rahsia</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Kunci rahsia dengan ruang</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Pautan otpauth:// daripada kod QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Tetapan di dalam pautan <code>otpauth://</code>, seperti digit atau tempoh, diutamakan berbanding pilihan yang ada.</p>

<h2>Cara kod 2FA berfungsi</h2>
<p>Kod ini mengikut piawaian TOTP (RFC 6238), yang digunakan oleh Google Authenticator, Microsoft Authenticator, Authy dan kebanyakan laman web.</p>
<ol>
    <li>Kunci rahsia dinyahkod daripada Base32 kepada bait yang dikongsi antara anda dan laman web.</li>
    <li>Masa semasa dibahagikan kepada langkah 30 saat, supaya semua orang mendapat nombor langkah yang sama.</li>
    <li>HMAC-SHA1 bagi nombor langkah, dengan rahsia sebagai kunci, dipendekkan menjadi nombor 6 digit.</li>
    <li>Laman web membuat pengiraan yang sama. Jika nombornya sepadan, anda berjaya log masuk.</li>
</ol>
<p>Kerana hanya masa dan rahsia diperlukan, kod berfungsi tanpa sambungan internet. Namun, jam peranti anda mestilah betul.</p>

<h2>Jaga keselamatan rahsia anda</h2>
<ul>
    <li>Rahsia 2FA sama sensitifnya dengan kata laluan. Sesiapa yang memilikinya boleh menjana kod anda.</li>
    <li>Simpan sandaran dalam pengurus kata laluan atau nota yang disulitkan, jangan sekali-kali dalam e-mel atau sembang biasa.</li>
    <li>Tampal rahsia hanya ke dalam alat yang berjalan dalam pelayar anda, seperti alat ini.</li>
</ul>

{{-- encrypt-decrypt page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Metni bir parolayla şifreleyin ve çözün</h2>
<p>Güvenilmeyen bir kanal üzerinden bir not, bir anahtar ya da özel bir mesaj mı göndermeniz gerekiyor? Metni burada bir parolayla şifreleyin, sonucu gönderin ve parolayı başka bir yolla paylaşın. Karşı taraf, çözmek için bu sayfayı kullanabilir.</p>

<h2>Nasıl çalışır?</h2>
<ul>
    <li>Metin, değiştirilmeye karşı da koruma sağlayan modern bir standart olan AES-256-GCM ile şifrelenir.</li>
    <li>Anahtar, parolanızdan PBKDF2-SHA-256 ile ve 250.000 tur kullanılarak üretilir.</li>
    <li>Her seferinde rastgele bir salt ve IV eklenir, bu yüzden aynı metin her seferinde farklı bir sonuç verir.</li>
    <li>Her şey tarayıcınızda çalışır: ne metin ne de parola bir yere gönderilmez.</li>
</ul>

<h2>Metin nasıl şifrelenir?</h2>
<ol>
    <li>Şifrele seçeneğini seçin ve güçlü bir parola yazın.</li>
    <li>Metninizi Giriş bölmesine yapıştırın.</li>
    <li>Şifrelenmiş metni kopyalayın. Okumak için Çöz seçeneğini seçin, aynı parolayı girin ve metni yapıştırın.</li>
</ol>

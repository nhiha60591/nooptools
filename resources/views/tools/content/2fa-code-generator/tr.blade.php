{{-- 2fa-code-generator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>2FA gizli anahtarınızdan 2FA kodu alın</h2>
<p>İki adımlı doğrulama (2FA), her 30 saniyede bir değişen 6 haneli bir kod ister. Kimlik doğrulayıcı uygulamalar bu kodu bir gizli anahtardan üretir, bu araç da öyle. Anahtarı yapıştırın, geçerli kod ve bir sonraki koda kalan süre görünsün.</p>
<p>Her şey tarayıcınızda çalışır. Gizli anahtarınız sunucularımıza gönderilmez ve kaydedilmez.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>2FA gizli anahtarını, kurulum yaptığınız siteden veya yedeğinizden kopyalayın.</li>
    <li>Soldaki alana yapıştırın. Bir <code>otpauth://</code> bağlantısı ya da her satıra bir tane olacak şekilde birden fazla anahtar da yapıştırabilirsiniz.</li>
    <li>Geri sayım bitmeden kodu kopyalayın. Yeni kod otomatik olarak görünür.</li>
    <li><strong>Hane sayısı</strong>, <strong>Süre (saniye)</strong> veya <strong>Algoritma</strong> ayarlarını yalnızca site standart dışı ayarlar istiyorsa değiştirin.</li>
</ol>

<h2>Neler yapıştırabilirsiniz</h2>
<table>
    <thead>
        <tr><th>Girdi</th><th>Örnek</th></tr>
    </thead>
    <tbody>
        <tr><td>Gizli anahtar</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Boşluklu gizli anahtar</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>QR kodundan alınan otpauth:// bağlantısı</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> bağlantısındaki hane sayısı veya süre gibi ayarlar, seçeneklere göre önceliklidir.</p>

<h2>2FA kodları nasıl çalışır</h2>
<p>Kodlar, Google Authenticator, Microsoft Authenticator, Authy ve çoğu web sitesinin kullandığı TOTP standardını (RFC 6238) izler.</p>
<ol>
    <li>Gizli anahtar Base32 biçiminden çözülerek sizin ve web sitesinin paylaştığı baytlara dönüştürülür.</li>
    <li>Geçerli zaman 30 saniyelik adımlara bölünür, böylece herkes aynı adım numarasını alır.</li>
    <li>Adım numarasının, gizli anahtarla anahtarlanmış HMAC-SHA1 değeri 6 haneli bir sayıya indirgenir.</li>
    <li>Web sitesi aynı hesaplamayı yapar. Sayılar eşleşirse oturumunuz açılır.</li>
</ol>
<p>Yalnızca zaman ve gizli anahtar gerektiği için kodlar çevrimdışı da çalışır. Ancak cihazınızın saati doğru olmalıdır.</p>

<h2>Gizli anahtarınızı güvende tutun</h2>
<ul>
    <li>2FA gizli anahtarı bir parola kadar hassastır. Ona sahip olan herkes kodlarınızı üretebilir.</li>
    <li>Yedekleri bir parola yöneticisinde veya şifreli bir notta saklayın; düz e-postayla ya da sohbetle asla göndermeyin.</li>
    <li>Gizli anahtarları yalnızca bu araç gibi tarayıcınızda çalışan araçlara yapıştırın.</li>
</ul>

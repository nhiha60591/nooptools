{{-- jwt-decoder page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON Web Token'ı çözün</h2>
<p>JWT, noktalarla ayrılmış üç Base64URL bölümünden oluşur: bir başlık, iddiaları içeren bir yük ve bir imza. Bir token yapıştırarak başlığını ve yükünü biçimlendirilmiş JSON olarak okuyun ve son kullanma tarihini kontrol edin.</p>

<h2>Bu JWT çözücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>Başlığı (algoritma ve token türü) ve yükü biçimlendirilmiş JSON olarak okuyun.</li>
    <li>Düzenlenme, geçerlilik başlangıcı ve son kullanma zamanlarını okunabilir tarihler olarak görün; süresinin dolup dolmadığı ya da hâlâ geçerli olduğu açıkça belirtilir.</li>
    <li>Tüm bir <code>Authorization</code> başlığını yapıştırabilirsiniz: <code>Bearer</code> öneki sizin için otomatik olarak kaldırılır.</li>
</ul>

<h2>JWT nasıl çözülür</h2>
<ol>
    <li>Token'ı Girdi bölmesine yapıştırın ya da Örnek düğmesine tıklayın.</li>
    <li>Çıktı bölmesinde başlığı, yükü ve zaman iddialarını okuyun.</li>
</ol>

<h2>Yaygın JWT iddiaları</h2>
<table>
    <thead><tr><th>İddia</th><th>Anlamı</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Konu: token'ın kimle ilgili olduğu, genellikle bir kullanıcı kimliği</td></tr>
        <tr><td><code>iss</code></td><td>Düzenleyen: token'ı kimin oluşturduğu</td></tr>
        <tr><td><code>aud</code></td><td>Hedef kitle: token'ın kimin için hazırlandığı</td></tr>
        <tr><td><code>iat</code></td><td>Düzenlenme zamanı: token'ın ne zaman oluşturulduğu</td></tr>
        <tr><td><code>nbf</code></td><td>Bundan önce geçerli değil: token bu zamandan önce geçerli değildir</td></tr>
        <tr><td><code>exp</code></td><td>Son kullanma tarihi: token bu zamandan sonra geçerli değildir</td></tr>
    </tbody>
</table>

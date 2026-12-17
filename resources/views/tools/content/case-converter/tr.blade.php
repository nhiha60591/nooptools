{{-- case-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Metni farklı adlandırma biçimlerine dönüştürün</h2>
<p>Değişkenleri, sütunları ve anahtarları saniyeler içinde yeniden adlandırın. Her satıra bir ad yapıştırın ve hepsini camelCase, snake_case, kebab-case veya başka bir biçime dönüştürün. Dönüştürücü, <code>getUserByID</code> veya <code>HTTP response</code> gibi karışık girdilerde bile kelimeleri doğru ayırır.</p>

<h2>Bu büyük/küçük harf dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Başlık Biçimi, Cümle biçimi, küçük harf veya BÜYÜK HARF biçimlerine dönüştürün.</li>
    <li>Tüm listeyi tek seferde dönüştürün: her satır ayrı ayrı dönüştürülür.</li>
    <li>Aksanlı harfler dahil, her dildeki metinleri kullanın.</li>
</ul>

<h2>Büyük/küçük harf nasıl dönüştürülür?</h2>
<ol>
    <li>Metninizi Girdi alanına, her satıra bir ad gelecek şekilde yapıştırın.</li>
    <li>Biçimi seçin.</li>
    <li>Sonucu kopyalayın.</li>
</ol>

<h2>Adlandırma biçimlerine bir bakış</h2>
<table>
    <thead><tr><th>Biçim</th><th>Örnek</th><th>Yaygın kullanım alanı</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript ve Java değişkenleri</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Sınıf ve bileşen adları</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby ve veritabanı sütunları</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL'ler, CSS sınıfları ve dosya adları</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Sabitler ve ortam değişkenleri</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

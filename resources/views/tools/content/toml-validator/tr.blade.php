{{-- toml-validator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML dosyalarını doğrulayın</h2>
<p>TOML; Cargo, pyproject.toml, Hugo ve daha birçok aracın arkasındaki yapılandırma biçimidir. Eksik bir tırnak işareti ya da yinelenen bir anahtar derlemeyi durdurabilir. Sorunu hızla bulmak için dosyanızı buraya yapıştırın.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>Sözdizimini TOML 1.0 standardına göre kontrol edin.</li>
    <li>İlk hatanın tam satır ve sütun konumunu görün.</li>
    <li>Yinelenen anahtarları, hatalı tarihleri ve kapatılmamış dizgileri veya dizileri yakalayın.</li>
    <li>Dosya geçerliyse tablo ve anahtar sayısını alın.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>TOML içeriğini Girdi bölmesine yapıştırın ya da bir <code>.toml</code> dosyası açın.</li>
    <li>Sonucu okuyun: geçerli mi, yoksa hata ve satır ile sütun bilgisi nedir.</li>
    <li>Satırı düzeltin ve yeniden kontrol edin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

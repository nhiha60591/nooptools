{{-- json-to-toml page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON'u TOML'a dönüştürün</h2>
<p>Verileriniz JSON formatında ama yapılandırma dosyasını TOML olarak mı istiyorsunuz? Buraya yapıştırın. İç içe nesneler TOML tablolarına, nesne listeleri ise tablo dizilerine dönüşür.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>İç içe nesneleri <code>[tablolara]</code> dönüştürün.</li>
    <li>Nesne listelerini <code>[[tablo dizilerine]]</code> dönüştürün.</li>
    <li>TOML'un desteklemediği null değerleri atlayın.</li>
    <li>Sonucu bir <code>.toml</code> dosyası olarak indirin.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Giriş bölmesine bir JSON nesnesi yapıştırın.</li>
    <li>TOML çıktısını kontrol edin.</li>
    <li>Kopyalayın veya indirin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

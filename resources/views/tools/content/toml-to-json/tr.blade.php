{{-- toml-to-json page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML'u JSON'a dönüştürün</h2>
<p>Yalnızca JSON okuyabilen kodda TOML yapılandırmasını okuyun ya da Cargo.toml veya pyproject.toml dosyasını düz veri olarak inceleyin. TOML'u yapıştırın, biçimlendirilmiş JSON'u alın.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>Tabloları, iç içe tabloları ve tablo dizilerini dönüştürün.</li>
    <li>TOML tarih ve saatlerini ISO 8601 metinlerine çevirin.</li>
    <li>Hataları satır ve sütun bilgisiyle görün.</li>
    <li>JSON için 2 boşluk, 4 boşluk veya sekme seçin.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>TOML'u Girdi bölmesine yapıştırın veya bir <code>.toml</code> dosyası açın.</li>
    <li>Girinti boyutunu seçin.</li>
    <li>JSON'u kopyalayın veya indirin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

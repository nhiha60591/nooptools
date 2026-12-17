{{-- xml-formatter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML'i biçimlendirin ve doğrulayın</h2>
<p>Tek satırlık bir XML'i düzgün girintili bir ağaca dönüştürün. API yanıtları, SOAP mesajları, site haritaları, RSS beslemeleri, Android düzenleri veya Maven dosyaları için kullanın.</p>

<h2>Bu XML biçimlendiricisiyle neler yapabilirsiniz?</h2>
<ul>
    <li>İç içe öğeleri 2 boşluk, 4 boşluk veya sekmeyle girintileyin.</li>
    <li><code>&lt;name&gt;Ada&lt;/name&gt;</code> gibi kısa öğeleri tek satırda tutun.</li>
    <li>Yorumları, CDATA bölümlerini ve XML bildirimini koruyun.</li>
    <li>XML'in iyi biçimli olup olmadığını kontrol edin. Hatalar satır ve sütun numarasıyla gösterilir.</li>
    <li>Sonucu <code>.xml</code> dosyası olarak indirin.</li>
</ul>

<h2>XML nasıl biçimlendirilir</h2>
<ol>
    <li>XML'inizi Giriş bölmesine yapıştırın veya Dosya aç düğmesine tıklayın.</li>
    <li>Girinti boyutunu seçin.</li>
    <li>Biçimlendirilmiş XML'i kopyalayın veya indirin.</li>
</ol>

<h2>İyi biçimli XML kısaca</h2>
<p>İyi biçimli XML tam olarak bir kök öğeye sahiptir, her etiketi kapatır, etiketleri birbiriyle çakışmadan iç içe yerleştirir ve öznitelik değerlerini tırnak içine alır. Metin içinde <code>&lt;</code> ve <code>&amp;</code> karakterleri sırasıyla <code>&amp;lt;</code> ve <code>&amp;amp;</code> olarak yazılmalıdır.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

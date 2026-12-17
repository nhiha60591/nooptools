{{-- markdown-to-html page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Markdown'ı HTML'e dönüştürme</h2>
<p>Markdown ile yazın, sonucu bir CMS, e-posta şablonu ya da web sayfasına yapıştırmak için temiz HTML alın. Canlı önizleme, yazdıkça sonucun nasıl görüneceğini gösterir.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>GitHub uyumlu Markdown'ı dönüştürün: başlıklar, listeler, bağlantılar, resimler, tablolar, görev listeleri ve kod blokları.</li>
    <li>Düzenleyicinin altında, oluşturulan HTML'in canlı önizlemesini görün.</li>
    <li>Bir <code>.md</code> dosyası açın ve sonucu <code>.html</code> dosyası olarak indirin.</li>
</ul>

<h2>Markdown'ı HTML'e nasıl dönüştürürsünüz?</h2>
<ol>
    <li>Giriş bölmesine Markdown yazın ya da yapıştırın veya Dosya aç düğmesine tıklayın.</li>
    <li>Sonucu Önizleme bölümünde kontrol edin.</li>
    <li>HTML'i kopyalayın ya da indirin.</li>
</ol>

<h2>Markdown hızlı başvuru tablosu</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Başlık</code></td><td><code>&lt;h1&gt;Başlık&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**kalın**</code></td><td><code>&lt;strong&gt;kalın&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italik*</code></td><td><code>&lt;em&gt;italik&lt;/em&gt;</code></td></tr>
        <tr><td><code>[metin](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;metin&lt;/a&gt;</code></td></tr>
        <tr><td><code>- öğe</code></td><td><code>&lt;ul&gt;&lt;li&gt;öğe&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`kod`</code></td><td><code>&lt;code&gt;kod&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Tersi yönde mi dönüştürmek istiyorsunuz? <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML'den Markdown'a dönüştürücüyü</a> kullanın.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

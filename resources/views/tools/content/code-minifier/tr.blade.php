{{-- code-minifier page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Daha küçük dosyalar, daha hızlı sayfalar</h2>
<p>Yorumlar ve girintiler kodu okumayı kolaylaştırır, ancak tarayıcıların bunlara ihtiyacı yoktur. Bunları kaldırmak dosyaları küçültür, böylece indirilecek veri azalır.</p>

<h2>Kod nasıl küçültülür</h2>
<ol>
    <li>HTML, CSS veya JavaScript seçeneğini belirleyin.</li>
    <li>Kodunuzu yapıştırın veya bir dosya açın.</li>
    <li>Sonucu kopyalayın veya indirin. Boyutlar her bölmenin altında gösterilir.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

<h2>Nelere dokunulmaz</h2>
<ul>
    <li>Boşlukların görünür olduğu <code>&lt;pre&gt;</code> ve <code>&lt;textarea&gt;</code> içindeki metin</li>
    <li><code>/*!</code> ile başlayan lisans yorumları</li>
    <li>HTML sayfasının içindeki stiller ve betikler (bunlar da küçültülür)</li>
</ul>

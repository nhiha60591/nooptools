{{-- css-validator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS'inizdeki hataları kontrol edin</h2>
<p>Bir özellik adındaki yazım hatası veya yanlış bir değer, tarayıcının o satırı sessizce atlamasına neden olur. Bu doğrulayıcı her sorunu satır numarasıyla listeler, böylece canlı ortama çıkmadan önce düzeltebilirsiniz.</p>

<h2>CSS doğrulayıcı neleri kontrol eder?</h2>
<ul>
    <li>Bilinmeyen özellikler, örneğin <code>color</code> yerine <code>colr</code>.</li>
    <li>Geçersiz değerler, örneğin <code>width: 10 px</code> veya <code>margin</code> için fazla değer.</li>
    <li>Geçersiz seçiciler ve seçicisi olmayan kurallar.</li>
    <li>Eksik veya fazla parantezler ve bilinmeyen at-kuralları.</li>
    <li>Modern CSS: özel özellikler, iç içe yazım, <code>@layer</code>, <code>@container</code> ve daha fazlası.</li>
</ul>

<h2>CSS nasıl doğrulanır?</h2>
<ol>
    <li>Stil sayfanızı Giriş bölmesine yapıştırın veya bir <code>.css</code> dosyasını açın.</li>
    <li>Raporu inceleyin: her sorun satır numarasıyla gösterilir.</li>
    <li>Satırları kod editörünüzde düzeltin ve doğrulamak için yeniden yapıştırın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

{{-- color-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX, RGB, HSL ve OKLCH arasında renk dönüştürün</h2>
<p>Desteklenen yaygın bir CSS formatında bir renk yapıştırın; diğer tüm formatlarda karşılığını alın. Renkli bir önizleme ile sonucu kontrol edebilirsiniz. Tasarım dosyanız, marka rehberiniz ve CSS'iniz farklı formatlar kullandığında çok işe yarar.</p>

<h2>Bu renk dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL veya OKLCH girin.</li>
    <li>Saydamlığı koruyun: <code>#3b82f680</code> gibi alfa değeri içeren renkler her formatta bu değerini korur.</li>
    <li>Sonucu modern CSS renk sözdizimiyle kopyalayın.</li>
</ul>

<h2>Bir rengi nasıl dönüştürürsünüz?</h2>
<ol>
    <li>Girdi bölmesine bir renk yapıştırın.</li>
    <li>Önizlemeyi kontrol edin, ardından Çıktı bölmesinden ihtiyacınız olan formatı kopyalayın.</li>
</ol>

<h2>Hangi renk formatını kullanmalısınız?</h2>
<table>
    <thead><tr><th>Format</th><th>Kullanım alanı</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>En kısa biçim, her yerde desteklenir</td></tr>
        <tr><td>RGB</td><td>Kırmızı, yeşil ve mavi kanallarla doğrudan çalışmak</td></tr>
        <tr><td>HSL</td><td>Bir rengi elle daha açık, daha koyu veya daha az doygun yapmak</td></tr>
        <tr><td>OKLCH</td><td>Eşit parlaklık adımlarının gözle de eşit görünmesi gereken renk paletleri</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

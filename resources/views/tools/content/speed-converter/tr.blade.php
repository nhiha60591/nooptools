{{-- speed-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hız birimlerini dönüştürün</h2>
<p>Bir hız sınırını km/sa'den mph'ye, bir rüzgâr hızını knot'tan m/s'ye veya antrenman temponuzu dönüştürün.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>m/s, km/sa, mph, knot, ft/s ve Mach birimlerini destekler.</li>
    <li>Her satıra bir tane olacak şekilde birçok değeri aynı anda dönüştürün.</li>
    <li>Bir sayının ardına <code>20 kn</code> gibi bir birim ekleyerek o satırı o birimden dönüştürün.</li>
    <li>Bir değeri her birimde görmek için <em>Tüm birimler</em> seçeneğini belirleyin.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Dönüştürmek istediğiniz kaynak ve hedef birimleri seçin.</li>
    <li>Değerleri her satıra bir tane gelecek şekilde girin.</li>
    <li>Sonucu kopyalayın ya da geri dönüştürmek için Değiş tokuş'u kullanın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

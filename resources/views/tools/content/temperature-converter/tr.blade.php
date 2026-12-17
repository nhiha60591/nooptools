{{-- temperature-converter page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sıcaklıkları dönüştürün</h2>
<p>Başka bir ülkedeki hava durumunu kontrol edin, yabancı bir tarifteki fırın ısısını ayarlayın ya da fen dersi için Kelvin ile çalışın.</p>

<h2>Neler yapabilirsiniz?</h2>
<ul>
    <li>Negatif değerler dahil Celsius, Fahrenheit, Kelvin ve Rankine'yi destekler.</li>
    <li>Her satıra bir tane olacak şekilde birçok değeri aynı anda dönüştürün.</li>
    <li>Bir sayıdan sonra <code>300 K</code> gibi bir birim ekleyerek o satırı o birimden dönüştürün.</li>
    <li>Bir değeri her birimde görmek için <em>Tüm birimler</em> seçeneğini belirleyin.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>Dönüştürmek istediğiniz kaynak ve hedef birimleri seçin.</li>
    <li>Değerleri her satıra bir tane gelecek şekilde girin.</li>
    <li>Sonucu kopyalayın ya da geri dönüştürmek için Yer Değiştir'i kullanın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

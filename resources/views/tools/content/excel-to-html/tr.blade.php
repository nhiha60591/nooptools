{{-- excel-to-html page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hücreleri bir HTML tablosuna dönüştürün</h2>
<p>Excel, Google E-Tablolar veya Numbers'ta bir aralığı kopyalayıp buraya yapıştırın. Bir sayfaya, e-postaya ya da CMS'ye ekleyebileceğiniz temiz bir HTML tablosu elde edin ve nasıl göründüğünü önizleyin.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>Hücreleri doğrudan bir e-tablodan (sekmeyle ayrılmış) yapıştırın ya da CSV kullanın.</li>
    <li>İlk satırı <code>&lt;th&gt;</code> hücreleriyle başlık olarak kullanın veya bu seçeneği kapatın.</li>
    <li>Hücre içindeki satır sonlarını <code>&lt;br&gt;</code> olarak koruyun.</li>
    <li>Güvenli çıktı alın: özel karakterler kaçış karakterleriyle yazılır.</li>
</ul>

<h2>Excel'i HTML'ye nasıl dönüştürürsünüz?</h2>
<ol>
    <li>E-tablonuzdaki hücreleri seçin ve kopyalayın.</li>
    <li>Girdi bölmesine yapıştırın.</li>
    <li>İlk satırın başlık olup olmayacağını seçin.</li>
    <li>HTML'yi kopyalayın veya dosya olarak indirin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

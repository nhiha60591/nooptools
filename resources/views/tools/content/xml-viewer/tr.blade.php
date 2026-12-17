{{-- xml-viewer page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML'i ağaç olarak keşfedin</h2>
<p>Beslemeler, SOAP yanıtları ve yapılandırma dosyaları gibi büyük XML dosyalarını metin olarak okumak zordur. Bunları buraya yapıştırarak öğeleri ağaç yapısında inceleyebilir, herhangi bir etiket, öznitelik veya değeri arayabilir ve bir düğümün yolunu kopyalayabilirsiniz.</p>

<h2>Bu XML görüntüleyici ile neler yapabilirsiniz?</h2>
<ul>
    <li>Öğeleri açıp kapatabilir veya hepsini bir kerede genişletip daraltabilirsiniz.</li>
    <li>Öznitelikleri alt öğelerin yanında <code>@name</code> anahtarları olarak görebilirsiniz.</li>
    <li>Etiketlerde, özniteliklerde ve metinlerde arama yapabilirsiniz. Eşleşmeler vurgulanır ve görünür hale gelir.</li>
    <li>Bir düğüme tıklayarak <code>$.catalog.book[0].title</code> gibi yolunu kopyalayabilirsiniz.</li>
    <li>Düzgün girintilenmiş XML'i kopyalayabilir veya indirebilirsiniz. Hatalar satır ve sütun bilgisiyle gösterilir.</li>
</ul>

<h2>XML nasıl görüntülenir?</h2>
<ol>
    <li>XML'i Girdi bölmesine yapıştırın veya Dosya aç düğmesine tıklayın.</li>
    <li>Sağdaki ağacı inceleyin ve ihtiyacınız olan düğümleri açın.</li>
    <li>Bir etiket veya değer arayın ya da yolunu görmek için bir satıra tıklayın.</li>
    <li>Biçimlendirilmiş XML'i kopyalayın veya indirin.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

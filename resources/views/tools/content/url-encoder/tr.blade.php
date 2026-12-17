{{-- url-encoder page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL'leri kodlayın ve çözün</h2>
<p>URL'ler yalnızca sınırlı bir karakter kümesi içerebilir. Boşluklar, aksanlı harfler ve <code>&amp;</code> ya da <code>=</code> gibi simgeler yüzde kodlamasıyla kodlanmalıdır; örneğin bir boşluk <code>%20</code> olur. Sorgu dizeleri için değerleri kodlamak ya da kodlanmış bir URL'yi okunabilir hale getirmek için bu aracı kullanın.</p>

<h2>Bu aracı ne için kullanabilirsiniz?</h2>
<ul>
    <li>Tek bir değeri (URL bileşeni) ya da tam bir URL'yi kodlayın.</li>
    <li>Form verilerinde boşluk yerine kullanılan <code>+</code> dahil, yüzde kodlamasıyla kodlanmış metni çözün.</li>
    <li>Bir listeyi kodlayın ya da çözün: her satır ayrı ayrı işlenir.</li>
    <li>Az önce yaptığınızı tersine çevirmek için Değiştir'e tıklayın.</li>
</ul>

<h2>Bir URL nasıl kodlanır veya çözülür?</h2>
<ol>
    <li>Metninizi ya da URL'nizi Girdi bölmesine yapıştırın.</li>
    <li>Kodla ya da Çöz, ardından URL bileşeni ya da Tam URL seçeneğini belirleyin.</li>
    <li>Sonucu kopyalayın.</li>
</ol>

<h2>URL bileşeni mi, tam URL mi?</h2>
<p>Bir arama terimi gibi bir URL'nin içine koyacağınız bir değer için <strong>URL bileşeni</strong> seçeneğini belirleyin: <code>/</code>, <code>?</code> ve <code>&amp;</code> dahil her özel karakteri kodlar. Tüm bir adres için <strong>Tam URL</strong> seçeneğini belirleyin: bir URL'ye yapısını veren karakterleri korur, böylece bağlantı çalışmaya devam eder.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

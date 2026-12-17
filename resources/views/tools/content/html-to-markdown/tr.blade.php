{{-- html-to-markdown page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HTML'yi Markdown'a dönüştürün</h2>
<p>Bu dönüştürücü HTML'yi okunabilir Markdown'a çevirir. Bir web sayfası, e-posta şablonu ya da CMS dışa aktarımı yapıştırın; README dosyanıza, Hugo veya Jekyll gibi statik site oluşturucuya, wiki'ye ya da dokümantasyon sitesine ekleyebileceğiniz Markdown elde edin.</p>

<h2>Bu dönüştürücüyle neler yapabilirsiniz?</h2>
<ul>
    <li>Başlıkları, paragrafları, kalın ve italik metinleri, bağlantıları, görselleri, alıntıları ve kod bloklarını dönüştürün.</li>
    <li>İç içe geçmiş madde işaretli ve numaralı listeleri doğru girintilerle koruyun.</li>
    <li>CommonMark veya GitHub Flavored Markdown (GFM) arasından seçim yapın. GFM; tablo, üstü çizili metin ve görev listeleri ekler.</li>
    <li>Bilgisayarınızdan bir .html dosyası açın, ardından sonucu kopyalayın veya .md dosyası olarak indirin.</li>
    <li>Windows, macOS, Linux, Android ve iOS üzerinde, güncel herhangi bir tarayıcıda kullanın.</li>
</ul>

<h2>HTML'yi Markdown'a nasıl dönüştürürsünüz?</h2>
<ol>
    <li>HTML'nizi Girdi bölmesine yapıştırın ya da bir .html dosyası yüklemek için Dosya aç'a tıklayın.</li>
    <li>Bir Markdown türü seçin: tablo ve görev listeleri için GitHub Flavored, katı standart için CommonMark.</li>
    <li>Yazdıkça Markdown, Çıktı bölmesinde görünür.</li>
    <li>Kopyalamak için Kopyala'ya, .md dosyası olarak kaydetmek için İndir'e tıklayın.</li>
</ol>

<h2>Nasıl çalışır?</h2>
<p>HTML'niz, web sayfalarını görüntüleyen tarayıcınızın kendi HTML ayrıştırıcısıyla işlenir. Bu nedenle düzensiz veya eksik işaretlemeler bile tarayıcının okuyacağı şekilde okunur. Betikler, stiller ve formlar yok sayılır; hiçbir şey çalıştırılmaz veya indirilmez.</p>
<p>Dönüştürme işlemi tamamen cihazınızda gerçekleşir. HTML'niz hiçbir zaman sunucularımıza yüklenmez.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

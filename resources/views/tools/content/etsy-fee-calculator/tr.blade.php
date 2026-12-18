{{-- etsy-fee-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Her Etsy satışından elinizde ne kaldığını görün</h2>
<p>Etsy her siparişten birkaç küçük ücret keser ve bunlar hızla birikir. Tek bir ürün girin; hesaplayıcı tüm ücretleri, kârınızı, marjınızı ve maliyetlerinizi karşılayan en düşük fiyatı göstersin.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>Alıcının ürün için ödediği <strong>Ürün fiyatı</strong>nı girin.</li>
    <li>Alıcıdan tahsil edilen <strong>Tahsil edilen kargo ücreti</strong>ni girin; ücretsiz kargo için 0 yazın.</li>
    <li><strong>Maliyetleriniz</strong> alanına malzeme, ambalaj ve ödediğiniz posta ücretini girin.</li>
    <li><strong>Ayarlar</strong> bölümünden <strong>Mağaza ülkesi</strong>ni ve satışın <strong>Offsite Ads</strong> üzerinden gelip gelmediğini seçin.</li>
    <li>Kârınızı, marjınızı, ücretleri ve başabaş fiyatını görün. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Etsy ücretlerine kısa bakış</h2>
<table>
    <thead>
        <tr><th>Ücret</th><th>Oran</th><th>Uygulandığı tutar</th></tr>
    </thead>
    <tbody>
        <tr><td>Listeleme ücreti</td><td>0,20 USD</td><td>Satılan her ürün</td></tr>
        <tr><td>İşlem ücreti</td><td>%6,5</td><td>Ürün fiyatı + kargo</td></tr>
        <tr><td>Ödeme işleme (ABD, Kanada, Avustralya)</td><td>%3 + 0,25</td><td>Sipariş toplamı</td></tr>
        <tr><td>Ödeme işleme (Birleşik Krallık)</td><td>%4 + 0,20</td><td>Sipariş toplamı</td></tr>
        <tr><td>Ödeme işleme (AB)</td><td>%4 + 0,30</td><td>Sipariş toplamı</td></tr>
        <tr><td>Offsite Ads</td><td>%15, yıllık 10.000 USD üzerindeki mağazalar için %12</td><td>Reklamdan gelen siparişler, sipariş başına en fazla 100</td></tr>
    </tbody>
</table>
<p>Yasal işletme ücretleri, para birimi dönüşümü ve satış vergisi dahil değildir.</p>

<h2>Örnek hesaplama</h2>
<p>ABD'deki bir mağaza bir ürünü 25,00'a satıyor ve 5,00 kargo ücreti tahsil ediyor. Malzeme, ambalaj ve posta maliyeti 12,00. Etsy ücretleri 3,30 tutuyor; bu siparişin yaklaşık %11'ine denk gelir ve geriye 14,70 kâr kalır.</p>
<x-calculator-example :tool="$tool" />

<h2>Her satıştan daha fazla pay almak için ipuçları</h2>
<ul>
    <li>Etsy ücretlerini kargo üzerinden de keser, bu yüzden gerçek posta ücretini <strong>Maliyetleriniz</strong> alanına ekleyin.</li>
    <li>Fiyat belirlemeden önce marjınızı Offsite Ads açıkken de kontrol edin.</li>
    <li>Asla başabaş fiyatının altında fiyat belirlemeyin; aksi halde her satışta zarar edersiniz.</li>
</ul>

{{-- shopify-fee-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Fiyat belirlemeden önce Shopify ücretlerinizi bilin</h2>
<p>Her Shopify siparişi, planınıza ve ödeme sağlayıcınıza bağlı olarak bir ödeme ücreti öder. Tek bir sipariş girerek ücretleri, kârınızı, marjınızı ve başabaş fiyatınızı görün.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>Müşteriden tahsil edilen <strong>Ürün fiyatı</strong> ile <strong>Tahsil edilen kargo ücreti</strong> alanlarını doldurun.</li>
    <li>Ürün, paketleme ve posta için <strong>Maliyetleriniz</strong> alanını doldurun.</li>
    <li><strong>Ayarlar</strong> bölümünden <strong>Plan</strong> seçimini yapın ve müşterilerin nasıl ödeme yaptığını <strong>Ödemeler</strong> bölümünden seçin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Shopify ücretlerine kısa bakış (ABD, online siparişler)</h2>
<table>
    <thead>
        <tr><th>Plan</th><th>Shopify Payments</th><th>Üçüncü taraf komisyonu</th></tr>
    </thead>
    <tbody>
        <tr><td>Basic</td><td>%2,9 + 0,30</td><td>%2</td></tr>
        <tr><td>Grow</td><td>%2,7 + 0,30</td><td>%1</td></tr>
        <tr><td>Advanced</td><td>%2,5 + 0,30</td><td>%0,6</td></tr>
    </tbody>
</table>
<p>PayPal ile ödemede, kendi %3,49 + 0,49 komisyonu üçüncü taraf komisyonuna eklenir. Aylık plan ücretiniz, uygulamalar ve mağazada (yüz yüze) satış oranları dahil değildir.</p>

<h2>Çalışılmış örnek</h2>
<p>Shopify Payments kullanan Basic plandaki bir mağaza, bir ürünü ücretsiz kargoyla 40,00 fiyatla satıyor. Ürünün maliyeti 15,00. Kart komisyonu 1,46 olur ve geriye 23,54 kâr kalır.</p>
<x-calculator-example :tool="$tool" />

<h2>Her satıştan daha fazla pay almak için ipuçları</h2>
<ul>
    <li>Shopify Payments, üçüncü taraf komisyonundan tamamen kaçınmanızı sağlar.</li>
    <li>Üst plana geçince oranlar düşer, ancak bu yalnızca satışlarınız daha yüksek aylık plan ücretini karşıladığında kâr getirir.</li>
    <li>Sipariş başına maliyetini görmek için aylık plan ücretinizi sipariş sayınıza bölün.</li>
</ul>

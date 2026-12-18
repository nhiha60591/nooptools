{{-- ebay-fee-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>eBay komisyonlarınızı ve kârınızı hesaplayın</h2>
<p>eBay, siparişin tamamı üzerinden nihai değer komisyonu, küçük bir sipariş başına ücret ve bir ilanı öne çıkarırsanız reklam ücreti alır. Tek bir satışı girin; tüm komisyonları ve elinize kalanı görün.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>Alıcıdan tahsil ettiğiniz <strong>Ürün fiyatı</strong> ile <strong>Tahsil edilen kargo ücreti</strong> alanlarını doldurun.</li>
    <li>Ürün, paketleme ve posta için <strong>Maliyetleriniz</strong> alanını doldurun.</li>
    <li><strong>Ayarlar</strong> bölümünde kategorinize uygun <strong>Nihai değer komisyonu (%)</strong> oranını kontrol edin ve <strong>Promoted reklam oranı (%)</strong> alanını belirleyin; reklam kullanmıyorsanız 0 girin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>eBay komisyonlarına genel bakış (ABD)</h2>
<table>
    <thead>
        <tr><th>Komisyon</th><th>Oran</th><th>Hesaplanan tutar</th></tr>
    </thead>
    <tbody>
        <tr><td>Nihai değer komisyonu, çoğu kategori</td><td>%13,6</td><td>Ürün fiyatı + kargo, 7.500'e kadar</td></tr>
        <tr><td>7.500 üzeri nihai değer komisyonu</td><td>%2,35</td><td>7.500'ü aşan kısım</td></tr>
        <tr><td>Sipariş başına ücret</td><td>0,30 veya 10 üzeri siparişlerde 0,40</td><td>Her sipariş</td></tr>
        <tr><td>Promoted Listings</td><td>Reklam oranınız</td><td>Öne çıkarılan ilandan gelen siparişler</td></tr>
    </tbody>
</table>
<p>eBay, nihai değer komisyonunu satış vergisi üzerinden de alır; bu hesaplamaya dahil değildir. Mağaza sahipleri ve üst düzey puanlı satıcılar daha düşük oranlardan yararlanabilir.</p>

<h2>Örnek hesaplama</h2>
<p>Bir ürün 50,00 artı 10,00 kargo ücretiyle satılıyor ve maliyeti 20,00. Nihai değer komisyonu 8,16, sipariş başına ücret 0,40 olur; geriye 31,44 kâr kalır.</p>
<x-calculator-example :tool="$tool" />

<h2>Her satışta daha fazla kazanmak için ipuçları</h2>
<ul>
    <li>eBay komisyonunu kargo ücreti üzerinden de aldığı için, postanın gerçek maliyetini tahsil edin.</li>
    <li>Kategorinizin oranına bakın. Bazıları %13,6'dan düşük veya yüksektir.</li>
    <li>Ne kadar reklam bütçesi ayırabileceğinizi görmek için farklı reklam oranlarını deneyin.</li>
</ul>

{{-- profit-margin-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marj, markup ve fiyat tek yerde</h2>
<p>Bir ürünün size maliyetini ve satış fiyatını girerek kârınızı, marjınızı ve markup oranınızı görün. Ya da doğru fiyatı bulmak için hedef marj veya hedef markup değerinden başlayın.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Ayarlar</strong> bölümünden bir <strong>Mod</strong> seçin.</li>
    <li>Ürünün <strong>Maliyet</strong> değerini girin.</li>
    <li>Moda bağlı olarak <strong>Satış fiyatı</strong>, <strong>Hedef marj</strong> veya <strong>Hedef markup</strong> değerini girin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formüller</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Kâr</td><td>fiyat − maliyet</td></tr>
        <tr><td>Marj</td><td>(fiyat − maliyet) ÷ fiyat</td></tr>
        <tr><td>Markup</td><td>(fiyat − maliyet) ÷ maliyet</td></tr>
        <tr><td>Marjdan fiyat</td><td>maliyet ÷ (1 − marj)</td></tr>
        <tr><td>Markup'tan fiyat</td><td>maliyet × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Örnek</h2>
<p>Bir ürünün maliyeti 40,00 ve satış fiyatı 100,00. Kâr 60,00 olur; bu da %60 marj ve %150 markup demektir.</p>
<x-calculator-example :tool="$tool" />

<h2>Marj mı, markup mı?</h2>
<p>Aynı fiyat için marj her zaman markup'tan düşüktür. %50 markup yalnızca %33,33 marja denk gelir; bu yüzden bir fiyat hedefinin hangisini kastettiğinden emin olun.</p>

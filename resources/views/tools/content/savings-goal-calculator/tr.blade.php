{{-- savings-goal-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hedefinizi aylık bir plana dönüştürün</h2>
<p>İster ev için peşinat, ister araba, ister acil durum fonu olsun; ihtiyacınız olan tutarı, şimdiye kadar biriktirdiğinizi, faiz oranını ve paraya ne zaman ihtiyaç duyacağınızı girin. Hedefe ulaşmak için her ay ne kadar ayırmanız gerektiğini görürsünüz.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Birikim hedefi</strong> ve <strong>Mevcut birikim</strong> alanlarını doldurun.</li>
    <li>Birikiminizin getirdiği <strong>Yıllık faiz oranını</strong> girin. Nakit için %0 kullanın.</li>
    <li><strong>Hedefe ulaşma süresini (yıl)</strong> girin.</li>
    <li>Aylık yatırılacak tutarı okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formül</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylık büyüme (g)</td><td>1 + oran ÷ 12</td></tr>
        <tr><td>Hâlâ gereken tutar</td><td>hedef − mevcut birikim × g<sup>n</sup></td></tr>
        <tr><td>Aylık yatırılacak tutar</td><td>hâlâ gereken tutar × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n, ay sayısıdır. Faiz yoksa aylık yatırılacak tutar, hâlâ gereken tutar ÷ n işlemine eşittir.</p>

<h2>Çözümlü örnek</h2>
<p>%4 faizle, 5.000,00 birikimle 5 yılda 50.000,00 hedefine ulaşmak için ayda 662,08 yatırmanız gerekir. Toplam 39.724,61 yatırırsınız, faiz ise 5.275,39 ekler.</p>
<x-calculator-example :tool="$tool" />

<h2>Planın sürmesini sağlayın</h2>
<ul>
    <li><strong>Otomatiğe bağlayın.</strong> Maaş gününe otomatik talimat verin; böylece para harcayamadan birikmiş olur.</li>
    <li><strong>Kendinize daha fazla süre tanıyın.</strong> Bir yıl fazladan süre, aylık tutarı düşürür ve faizin işin daha büyük kısmını yapmasını sağlar.</li>
    <li><strong>Yeniden kontrol edin.</strong> Faiz oranınız veya birikiminiz değiştiğinde, planı yolunda tutmak için yeni rakamları girin.</li>
</ul>

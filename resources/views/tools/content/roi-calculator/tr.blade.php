{{-- roi-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Buna değdi mi?</h2>
<p>Yatırım getirisi (ROI), bir yatırımın maliyetine kıyasla ne kadar kazandırdığını gösterir. Yatırdığınız ve geri aldığınız tutarı girerek kazancı, ROI'yi ve para çarpanını görün. Elde tutma süresini de eklerseniz yıllık ROI'yi görür, farklı sürelerdeki yatırımları karşılaştırabilirsiniz.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li>Masraflar dahil <strong>Yatırılan tutarı</strong> girin.</li>
    <li><strong>Geri dönen tutarı</strong> girin: satış fiyatı veya güncel değer ile varsa sağladığı gelir.</li>
    <li>İsterseniz <strong>Elde tutma süresini (yıl)</strong> girin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formüller</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Kazanç</td><td>geri dönen − yatırılan</td></tr>
        <tr><td>ROI</td><td>(geri dönen − yatırılan) ÷ yatırılan</td></tr>
        <tr><td>Yıllık ROI</td><td>(geri dönen ÷ yatırılan)<sup>1 ÷ yıl</sup> − 1</td></tr>
        <tr><td>Para çarpanı</td><td>geri dönen ÷ yatırılan</td></tr>
    </tbody>
</table>

<h2>Çözümlü örnek</h2>
<p>10.000,00 yatırıyorsunuz ve 3 yıl sonra 15.000,00 geri alıyorsunuz. Kazanç 5.000,00, yani %50 ROI olur. Yıllıklandırılmış getiri ise yılda %14,47'dir.</p>
<x-calculator-example :tool="$tool" />

<h2>Yıllık ROI neden önemli?</h2>
<p>%50 getiri, %30'dan daha iyi görünür; ancak bu getiri iki yıl yerine on yılda elde edildiyse durum değişir. Yıllık ROI ikisini de aynı yıllık ölçeğe getirir: 10 yılda %50, yılda yaklaşık %4,1 eder; 2 yılda %30 ise yılda yaklaşık %14 eder.</p>

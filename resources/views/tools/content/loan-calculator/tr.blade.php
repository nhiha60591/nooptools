{{-- loan-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Bir kredinin gerçek maliyeti</h2>
<p>Çekeceğiniz kredi tutarını, yıllık faiz oranını ve geri ödeme süresini girin. Aylık taksiti, toplam faizi, toplam ödemeyi ve kredinin ne zaman biteceğini görürsünüz. Aylık ek ödeme eklerseniz kredinin ne kadar erken biteceğini ve ne kadar faiz tasarrufu sağlayacağınızı da görebilirsiniz.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Kredi tutarını</strong> girin.</li>
    <li>Kredi teklifinizdeki <strong>Yıllık faiz oranını</strong> girin.</li>
    <li><strong>Ayarlar</strong> bölümünden vadenin yıl mı ay mı olacağını seçin, ardından <strong>Kredi vadesini</strong> girin.</li>
    <li>İsterseniz <strong>Aylık ek ödeme</strong> tutarı girin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formül</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylık faiz oranı (r)</td><td>yıllık faiz oranı ÷ 12</td></tr>
        <tr><td>Aylık taksit</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Toplam ödeme</td><td>aylık taksit × n</td></tr>
        <tr><td>Toplam faiz</td><td>toplam ödeme − P</td></tr>
    </tbody>
</table>
<p>P kredi tutarını, n ise aylık taksit sayısını gösterir. Ek ödeme olduğunda kredi ay ay kapatılır: her ayın faizi kalan bakiye üzerinden hesaplanır, taksitin geri kalanı ise bakiyeyi azaltır.</p>

<h2>Örnek hesaplama</h2>
<p>Yıllık %6,5 faizle 5 yıl vadeli 20.000,00 tutarındaki bir kredinin aylık taksiti 391,32 olur. 60 taksitte toplam 23.479,38 ödersiniz; bunun 3.479,38 kadarı faizdir.</p>
<x-calculator-example :tool="$tool" />

<h2>Daha az faiz ödemenin yolları</h2>
<ul>
    <li><strong>Her ay ek ödeme yapın.</strong> Yukarıdaki örnekte aylık 100,00 ek ödeme krediyi 13 ay erken bitirir ve 823,87 faiz tasarrufu sağlar.</li>
    <li><strong>Daha kısa bir vade seçin.</strong> Aylık taksit yükselir, ancak faizin birikmesi için daha az zaman kalır.</li>
    <li><strong>Faiz oranlarını karşılaştırın.</strong> Yarım puanlık fark bile büyük veya uzun vadeli bir kredide ciddi bir fark yaratır.</li>
</ul>
<p>Bankanızdan ek ödemelerin anaparaya yansıtıldığını ve erken ödeme ücreti olmadığını teyit edin.</p>

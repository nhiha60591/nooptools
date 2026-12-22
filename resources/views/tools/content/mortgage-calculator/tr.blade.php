{{-- mortgage-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Aylık toplam konut ödemeniz</h2>
<p>Konut kredisi taksidi, yalnızca kredinin kendisinden ibaret değildir. Konut fiyatını, peşinatınızı, faiz oranını ve vadeyi girin; ardından emlak vergisi, konut sigortası ve site/aidat ücretini ekleyerek her ay gerçekte ne kadar ödeyeceğinizi görün.</p>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li><strong>Konut fiyatını</strong> ve bu fiyatın yüzdesi olarak <strong>Peşinatınızı</strong> girin.</li>
    <li><strong>Yıllık faiz oranını</strong> ve yıl olarak <strong>Kredi vadesini</strong> girin.</li>
    <li>Yıllık <strong>emlak vergisini</strong> ve <strong>konut sigortasını</strong>, varsa aylık <strong>site/aidat ücretini (HOA)</strong> girin. Yalnızca anapara ve faizi görmek için bunları 0 bırakın.</li>
    <li>Sonuca bakın. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formül</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Kredi tutarı (P)</td><td>konut fiyatı − peşinat</td></tr>
        <tr><td>Anapara ve faiz</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Aylık taksit</td><td>anapara ve faiz + (emlak vergisi + sigorta) ÷ 12 + HOA</td></tr>
        <tr><td>Toplam faiz</td><td>anapara ve faiz × n − P</td></tr>
    </tbody>
</table>
<p>r aylık faiz oranıdır (yıllık oran ÷ 12), n ise aylık taksit sayısıdır (yıl × 12).</p>

<h2>Çözümlü örnek</h2>
<p>%20 peşinatlı 400.000,00 tutarındaki bir konutta kredi tutarı 320.000,00 olur. 30 yıl vadede %6,5 faizle anapara ve faiz ayda 2.022,62 tutar. Yıllık 4.800,00 emlak vergisi ve 1.500,00 sigorta ile toplam taksit 2.547,62 olur.</p>
<x-calculator-example :tool="$tool" />

<h2>Başvurmadan önce</h2>
<ul>
    <li><strong>PMI.</strong> Peşinat %20'nin altındaysa kredi verenler çoğunlukla özel mortgage sigortası (PMI) ekler. Yıllık maliyetini sigorta alanına ekleyin.</li>
    <li><strong>Kapanış masrafları.</strong> İmza sırasında alınan ücretler genellikle kredinin %2-5'i kadardır ve aylık taksite dahil değildir.</li>
    <li><strong>Vade.</strong> 15 yıllık kredinin taksiti 30 yıllık krediden yüksektir, ancak toplam faiz çok daha azdır.</li>
</ul>

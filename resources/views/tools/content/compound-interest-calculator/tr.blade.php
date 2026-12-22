{{-- compound-interest-calculator page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Paranızın büyümesini izleyin</h2>
<p>Başlangıç tutarını, her ay ne kadar ekleyeceğinizi, faiz oranını ve kaç yıl birikim yapacağınızı girin. Son bakiyeyi, bunun ne kadarının faiz olduğunu ve seçtiğiniz bileşikleme için efektif yıllık faiz oranını görürsünüz.</p>

<h2>Nasıl kullanılır</h2>
<ol>
    <li><strong>Başlangıç tutarı</strong> ve <strong>Aylık katkı</strong> alanlarını doldurun.</li>
    <li><strong>Yıllık faiz oranı</strong> ve <strong>Yıl</strong> sayısını girin.</li>
    <li><strong>Ayarlar</strong> bölümünden faizin ne sıklıkla bileşikleneceğini seçin.</li>
    <li>Sonucu okuyun. Siz yazdıkça güncellenir.</li>
</ol>

<h2>Formül</h2>
<table>
    <thead>
        <tr><th>Sonuç</th><th>Formül</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylık büyüme (g)</td><td>(1 + oran ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Son bakiye</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Efektif yıllık faiz oranı</td><td>(1 + oran ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Kazanılan faiz</td><td>son bakiye − P − C × n</td></tr>
    </tbody>
</table>
<p>P başlangıç tutarını, C aylık katkıyı, n ay sayısını, k ise faizin yılda kaç kez bileşiklendiğini ifade eder (1, 4, 12 veya 365).</p>

<h2>Örnek hesaplama</h2>
<p>10.000,00 ile başlayıp her ay 200,00 ekleyerek %7 faizle aylık bileşikleme yaptığınızda 10 yıl sonunda 54.713,58 elde edersiniz. Toplam 34.000,00 yatırdınız, yani 20.713,58 faizdir.</p>
<x-calculator-example :tool="$tool" />

<h2>Zaman işin büyük kısmını yapar</h2>
<p>Faiz de faiz kazandığı için bekledikçe büyüme hızlanır. Yukarıdaki rakamlarla 10 yıl yerine 20 yıl beklemek sonucu iki katından fazla artırır; oysa yalnızca 24.000,00 daha eklemiş olursunuz. Erken başlamak, bileşikleme sıklığından daha önemlidir.</p>

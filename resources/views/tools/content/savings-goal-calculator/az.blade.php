{{-- savings-goal-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Məqsədi aylıq plana çevirin</h2>
<p>İstər ev üçün ilkin ödəniş, istər avtomobil, istərsə də təcili ehtiyat fondu olsun, lazım olan məbləği, artıq yığdığınızı, faiz dərəcəsini və pula nə vaxt ehtiyacınız olduğunu daxil edin. Məqsədə çatmaq üçün hər ay nə qədər kənara qoymalı olduğunuzu görəcəksiniz.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li><strong>Yığım məqsədi</strong> və <strong>Mövcud yığım</strong> sahələrini doldurun.</li>
    <li>Yığımınızın qazandığı <strong>İllik faiz dərəcəsini</strong> daxil edin. Nağd pul üçün 0% yazın.</li>
    <li><strong>Məqsədə çatmaq üçün il sayını</strong> daxil edin.</li>
    <li>Aylıq depozitə baxın. Yazdıqca avtomatik yenilənir.</li>
</ol>

<h2>Düstur</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylıq artım (g)</td><td>1 + faiz ÷ 12</td></tr>
        <tr><td>Hələ lazım olan məbləğ</td><td>məqsəd − mövcud yığım × g<sup>n</sup></td></tr>
        <tr><td>Aylıq depozit</td><td>hələ lazım olan məbləğ × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n ay sayıdır. Faiz olmadıqda aylıq depozit sadəcə hələ lazım olan məbləğ ÷ n olur.</p>

<h2>Hesablama nümunəsi</h2>
<p>5 ildə 50 000,00 məbləğinə çatmaq üçün, 5 000,00 yığımınız və 4% faiz olduqda, hər ay 662,08 depozit etməlisiniz. Siz cəmi 39 724,61 qoyursunuz, faiz isə 5 275,39 əlavə edir.</p>
<x-calculator-example :tool="$tool" />

<h2>Planı davamlı edin</h2>
<ul>
    <li><strong>Avtomatlaşdırın.</strong> Maaş günü daimi köçürmə qurun ki, pul xərcləməyə macal tapmamış yığılsın.</li>
    <li><strong>Özünüzə daha çox vaxt verin.</strong> Bir əlavə il aylıq depoziti azaldır və faizin daha çox iş görməsinə imkan verir.</li>
    <li><strong>Yenidən yoxlayın.</strong> Faiz dərəcəniz və ya yığımınız dəyişdikdə, planı yolunda saxlamaq üçün yeni rəqəmləri daxil edin.</li>
</ul>

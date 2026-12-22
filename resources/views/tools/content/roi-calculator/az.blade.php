{{-- roi-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Dəyərdi?</h2>
<p>İnvestisiya gəliri (ROI) investisiyanın xərcinə nisbətən nə qədər qazanc gətirdiyini göstərir. Qoyduğunuz və geri aldığınız məbləği daxil edin, qazancı, ROI-ni və pul çarpanını görün. Saxlanma müddətini də əlavə etsəniz, illik ROI hesablanacaq və müxtəlif müddətli investisiyaları müqayisə edə biləcəksiniz.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li>Komissiyalar daxil olmaqla <strong>İnvestisiya məbləğini</strong> daxil edin.</li>
    <li><strong>Qaytarılan məbləği</strong> daxil edin: satış qiyməti və ya cari dəyər, üstəgəl ödədiyi bütün gəlirlər.</li>
    <li>İstəyə görə <strong>Saxlanma müddətini (il)</strong> daxil edin.</li>
    <li>Nəticəni oxuyun. Yazdıqca yenilənir.</li>
</ol>

<h2>Düsturlar</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Qazanc</td><td>qaytarılan − investisiya</td></tr>
        <tr><td>ROI</td><td>(qaytarılan − investisiya) ÷ investisiya</td></tr>
        <tr><td>İllik ROI</td><td>(qaytarılan ÷ investisiya)<sup>1 ÷ il</sup> − 1</td></tr>
        <tr><td>Pul çarpanı</td><td>qaytarılan ÷ investisiya</td></tr>
    </tbody>
</table>

<h2>Nümunə hesablama</h2>
<p>10 000,00 investisiya edirsiniz və 3 il sonra 15 000,00 geri alırsınız. Qazanc 5 000,00 təşkil edir, bu da 50% ROI-dir, illik ifadədə isə ildə 14,47%-ə bərabərdir.</p>
<x-calculator-example :tool="$tool" />

<h2>İllik ROI niyə vacibdir</h2>
<p>50% gəlir 30%-dən yaxşı səslənir, amma bu, iki il əvəzinə on il çəkibsə, belə deyil. İllik ROI hər ikisini eyni illik miqyasa gətirir: 10 ilə 50% ildə təxminən 4,1%, 2 ilə 30% isə ildə təxminən 14% edir.</p>

{{-- color-converter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>HEX, RGB, HSL və OKLCH arasında rənglərin çevrilməsi</h2>
<p>İstənilən ümumi CSS formatında rəng yapışdırın və onu digər bütün formatlarda əldə edin, həmçinin yoxlamaq üçün nümunə rəngə baxın. Dizayn faylınız, brend təlimatı və CSS-iniz fərqli formatlardan istifadə etdikdə faydalıdır.</p>

<h2>Bu rəng çeviricisi ilə nə edə bilərsiniz?</h2>
<ul>
    <li>HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL və ya OKLCH daxil edin.</li>
    <li>Şəffaflığı saxlayın: <code>#3b82f680</code> kimi alfa kanallı rənglər hər formatda bunu saxlayır.</li>
    <li>Nəticəni müasir CSS rəng sintaksisi kimi kopyalayın.</li>
</ul>

<h2>Rəngi necə çevirmək olar</h2>
<ol>
    <li>Rəngi Daxiletmə bölməsinə yapışdırın.</li>
    <li>Nümunə rəngə baxın, sonra Çıxış bölməsindən lazım olan formatı kopyalayın.</li>
</ol>

<h2>Hansı rəng formatından istifadə etməliyəm?</h2>
<table>
    <thead><tr><th>Format</th><th>Nə üçün yaxşıdır</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Ən qısa forma, hər yerdə dəstəklənir</td></tr>
        <tr><td>RGB</td><td>Qırmızı, yaşıl və mavi kanalları ilə birbaşa işləmək</td></tr>
        <tr><td>HSL</td><td>Rəngi əl ilə açmaq, tünd etmək və ya doyma səviyyəsini azaltmaq</td></tr>
        <tr><td>OKLCH</td><td>Parlaqlıq addımları gözə bərabər görünən rəng paletləri</td></tr>
    </tbody>
</table>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

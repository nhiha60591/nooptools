{{-- compound-interest-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Pulunuzun necə artdığını izləyin</h2>
<p>İlkin məbləği, hər ay nə qədər əlavə etdiyinizi, faiz dərəcəsini və neçə il yığım edəcəyinizi daxil edin. Yekun balansı, onun nə qədərinin faiz olduğunu və seçdiyiniz hesablanma tezliyi üçün effektiv illik faiz dərəcəsini görəcəksiniz.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li><strong>İlkin məbləğ</strong> və <strong>Aylıq əlavə</strong> xanalarını doldurun.</li>
    <li><strong>İllik faiz dərəcəsini</strong> və <strong>İllər</strong> sayını daxil edin.</li>
    <li><strong>Parametrlər</strong> bölməsində faizin nə qədər tez-tez hesablanacağını seçin.</li>
    <li>Nəticəni oxuyun. Yazdıqca yenilənir.</li>
</ol>

<h2>Düstur</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylıq artım (g)</td><td>(1 + dərəcə ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Yekun balans</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Effektiv illik faiz dərəcəsi</td><td>(1 + dərəcə ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Qazanılan faiz</td><td>yekun balans − P − C × n</td></tr>
    </tbody>
</table>
<p>P ilkin məbləğdir, C aylıq əlavə, n ayların sayı, k isə faizin ildə neçə dəfə hesablandığını göstərir (1, 4, 12 və ya 365).</p>

<h2>Hesablama nümunəsi</h2>
<p>10 000,00 ilə başlayıb hər ay 200,00 əlavə etsəniz və illik 7% dərəcə ilə aylıq hesablanma olarsa, 10 ildən sonra 54 713,58 olacaq. Siz cəmi 34 000,00 qoymusunuz, yəni 20 713,58 faizdir.</p>
<x-calculator-example :tool="$tool" />

<h2>Əsas işi zaman görür</h2>
<p>Faiz də faiz qazanır, buna görə nə qədər çox gözləsəniz, artım bir o qədər sürətlənir. Yuxarıdakı rəqəmlərlə 10 il əvəzinə 20 il saxlasanız, nəticə 2 dəfədən çox artır, halbuki cəmi 24 000,00 daha çox əlavə edirsiniz. Erkən başlamaq hesablanma tezliyindən daha vacibdir.</p>

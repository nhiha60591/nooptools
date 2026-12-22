{{-- loan-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kreditin həqiqətən neçəyə başa gəldiyi</h2>
<p>Götürdüyünüz məbləği, illik faiz dərəcəsini və kreditin neçə müddətə ödəniləcəyini daxil edin. Aylıq ödənişi, ümumi faizi, ödənilən ümumi məbləği və kreditin nə vaxt bitəcəyini görəcəksiniz. Əlavə aylıq ödəniş daxil edin: kreditdən nə qədər tez qurtaracağınızı və faizdə nə qədər qənaət edəcəyinizi görəcəksiniz.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li><strong>Kredit məbləğini</strong> daxil edin.</li>
    <li>Kredit təklifinizdəki <strong>İllik faiz dərəcəsini</strong> daxil edin.</li>
    <li><strong>Parametrlər</strong> bölməsində müddətin il, yoxsa ayla olacağını seçin, sonra <strong>Kredit müddətini</strong> daxil edin.</li>
    <li>İstəsəniz, <strong>Əlavə aylıq ödəniş</strong> daxil edin.</li>
    <li>Nəticəyə baxın. Yazdıqca yenilənir.</li>
</ol>

<h2>Düstur</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Aylıq faiz dərəcəsi (r)</td><td>illik faiz dərəcəsi ÷ 12</td></tr>
        <tr><td>Aylıq ödəniş</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Ödənilən ümumi məbləğ</td><td>aylıq ödəniş × n</td></tr>
        <tr><td>Ümumi faiz</td><td>ödənilən ümumi məbləğ − P</td></tr>
    </tbody>
</table>
<p>P kredit məbləği, n isə aylıq ödənişlərin sayıdır. Əlavə ödənişlər olduqda kredit ay-ay ödənilir: hər ayın faizi qalan borc üzərindən hesablanır, ödənişin qalan hissəsi isə borcu azaldır.</p>

<h2>Hesablama nümunəsi</h2>
<p>İllik 6,5% faizlə 5 il müddətinə götürülmüş 20 000,00 məbləğində kreditin aylıq ödənişi 391,32 olur. 60 ödənişdə cəmi 23 479,38 ödəyirsiniz, bunun 3 479,38 hissəsi faizdir.</p>
<x-calculator-example :tool="$tool" />

<h2>Daha az faiz ödəmə yolları</h2>
<ul>
    <li><strong>Hər ay əlavə ödəyin.</strong> Yuxarıdakı nümunədə ayda əlavə 100,00 ödəmək krediti 13 ay tez bitirir və faizdə 823,87 qənaət etdirir.</li>
    <li><strong>Daha qısa müddət seçin.</strong> Aylıq ödəniş artır, lakin faizin yığılması üçün vaxt azalır.</li>
    <li><strong>Faiz dərəcələrini müqayisə edin.</strong> Hətta yarım faiz bəndi fərqi iri və ya uzunmüddətli kreditdə real hiss olunur.</li>
</ul>
<p>Kreditorunuzdan əlavə ödənişlərin əsas borca yönəldildiyini və vaxtından əvvəl ödəniş üçün komissiyanın olmadığını dəqiqləşdirin.</p>

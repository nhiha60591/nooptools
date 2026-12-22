{{-- mortgage-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Aylıq mənzil xərcinizin tam məbləği</h2>
<p>İpoteka ödənişi yalnız kreditin özündən ibarət deyil. Evin qiymətini, ilkin ödənişi, faiz dərəcəsini və müddəti daxil edin, sonra əmlak vergisini, ev sığortasını və HOA haqlarını əlavə edin ki, hər ay həqiqətən nə qədər ödəyəcəyinizi görəsiniz.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li><strong>Evin qiymətini</strong> və <strong>İlkin ödənişi</strong> onun faizi kimi daxil edin.</li>
    <li><strong>İllik faiz dərəcəsini</strong> və <strong>Kreditin müddətini</strong> il ilə daxil edin.</li>
    <li>İllik <strong>Əmlak vergisini</strong> və <strong>Ev sığortasını</strong>, həmçinin varsa aylıq <strong>HOA haqqını</strong> daxil edin. Yalnız əsas borc və faizi görmək üçün onları 0 saxlayın.</li>
    <li>Nəticəyə baxın. Yazdıqca yenilənir.</li>
</ol>

<h2>Düstur</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Kredit məbləği (P)</td><td>evin qiyməti − ilkin ödəniş</td></tr>
        <tr><td>Əsas borc və faiz</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Aylıq ödəniş</td><td>əsas borc və faiz + (əmlak vergisi + sığorta) ÷ 12 + HOA</td></tr>
        <tr><td>Ümumi faiz</td><td>əsas borc və faiz × n − P</td></tr>
    </tbody>
</table>
<p>r aylıq faiz dərəcəsidir (illik dərəcə ÷ 12), n isə aylıq ödənişlərin sayıdır (il × 12).</p>

<h2>Nümunə hesablama</h2>
<p>İlkin ödənişi 20% olan 400.000,00 qiymətli ev üçün kredit məbləği 320.000,00 təşkil edir. 30 il müddətinə 6,5% faizlə əsas borc və faiz aylıq 2.022,62 olur. İllik 4.800,00 əmlak vergisi və 1.500,00 sığorta ilə tam ödəniş 2.547,62 olur.</p>
<x-calculator-example :tool="$tool" />

<h2>Müraciətdən əvvəl</h2>
<ul>
    <li><strong>PMI.</strong> İlkin ödəniş 20%-dən azdırsa, kreditorlar çox vaxt özəl ipoteka sığortası (PMI) əlavə edir. Onun illik xərcini sığorta sahəsinə əlavə edin.</li>
    <li><strong>Bağlanış xərcləri.</strong> İmza zamanı ödənilən haqlar adətən kreditin 2–5%-i qədərdir və aylıq ödənişə daxil deyil.</li>
    <li><strong>Müddət.</strong> 15 illik kreditin aylıq ödənişi 30 illikdən yüksəkdir, amma ümumi faiz xeyli azdır.</li>
</ul>

{{-- vietnam-bank-qr-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kodla bank köçürməsi ilə ödəniş alın</h2>
<p>VietQR Vyetnamda bank köçürmələri üçün NAPAS tərəfindən idarə olunan milli QR standartıdır. Ödəyən şəxs kodunuzu bank tətbiqində skan edir, bankınızın, hesabınızın və adınızın artıq doldurulduğunu görür və köçürməni təsdiqləyir. Yazı səhvləri olmur və QR kod üçün komissiya tutulmur.</p>
<p>Bu alət VietQR kodlarını brauzerinizdə yaradır. Hesab nömrəniz və məbləğlər heç vaxt serverlərimizə göndərilmir, kodların isə müddəti bitmir.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li><strong>Bank</strong> seçin və <strong>Hesab nömrəsini</strong> daxil edin.</li>
    <li><strong>Növü</strong> seçin: məbləği ödəyən şəxsin daxil etməsi üçün <strong>Statik</strong>, məbləği koda daxil etmək üçün <strong>Dinamik</strong>.</li>
    <li>Dinamik kod üçün <strong>Məbləği (VND)</strong> daxil edin.</li>
    <li>İstəsəniz, sifariş və ya faktura nömrəsi kimi <strong>Əməliyyat ID-si</strong> və <strong>Köçürmə qeydi</strong> əlavə edin.</li>
    <li><strong>Nöqtələr</strong> və <strong>Künclər</strong> üslubunu, <strong>Rəngi</strong> və təsvirin <strong>Formatını</strong> seçin.</li>
    <li><strong>Yüklə</strong> düyməsini basın, sonra paylaşmazdan əvvəl məlumatları yoxlamaq üçün kodu öz bank tətbiqinizlə skan edin.</li>
</ol>

<h2>Statik, yoxsa dinamik?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>Tərkibi</td><td>Bank və hesab nömrəsi</td><td>Bank, hesab nömrəsi və məbləğ</td></tr>
        <tr><td>Məbləğ</td><td>Ödəyən şəxs özü yazır</td><td>Ödəyən şəxs üçün doldurulur</td></tr>
        <tr><td>Üçün ən yaxşısı</td><td>Mağaza piştaxtasındakı lövhə, piştaxta və ya bəxşiş qabı</td><td>Fakturalar, onlayn sifarişlər, icarə və ortaq hesablar</td></tr>
        <tr><td>Təkrar istifadə</td><td>Bir dəfə çap edin, hər ödənişdə istifadə edin</td><td>Hər məbləğ üçün yeni kod yaradın</td></tr>
    </tbody>
</table>
<p>Hər iki növə əməliyyat ID-si və köçürmə qeydi əlavə etmək olar. Əməliyyat ID-si qeydin əvvəlinə əlavə olunur, ona görə bank çıxarışınızda görünür və hər ödənişi sifarişlə uyğunlaşdıra bilərsiniz.</p>

<h2>VietQR kodunun içində nə var</h2>
<p>Kodda bankların bütün dünyada istifadə etdiyi EMVCo formatında mətn saxlanılır. Sahələr bunlardır:</p>
<ul>
    <li>VietQR sxem identifikatoru və bankın 6 rəqəmli bank identifikasiya nömrəsi (BIN), məsələn, Vietcombank üçün <code>970436</code>.</li>
    <li>Hesab nömrəniz və hesaba köçürmə üçün xidmət kodu.</li>
    <li>Valyuta (Vyetnam donqu) və ölkə (Vyetnam).</li>
    <li>Dinamik kod üçün məbləğ.</li>
    <li>Əlavə etsəniz, istinad sahəsində əməliyyat ID-si və köçürmə qeydi.</li>
    <li>Yoxlama cəmi, beləliklə bank tətbiqləri kodun zədələndiyini və ya dəyişdirildiyini aşkar edə bilir.</li>
</ul>

<h2>Məsləhətlər</h2>
<ul>
    <li>Yeni kodu həmişə əvvəlcə öz bank tətbiqinizlə skan edin və göstərilən hesab adını yoxlayın.</li>
    <li>Kart nömrəsini deyil, bank tətbiqinizdəki hesab nömrəsini istifadə edin.</li>
    <li>Köçürmə qeydlərini qısa və diakritik işarələrsiz yazın. Diakritik işarələr avtomatik silinir.</li>
    <li>Piştaxta üçün statik kod çap edərkən eni ən azı 3 sm olsun, düz və təmiz saxlayın.</li>
</ul>

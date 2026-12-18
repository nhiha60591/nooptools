{{-- vietnam-bank-qr-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>QR kodla bank köçürməsi ilə ödəniş alın</h2>
<p>Vyetnamda banklar köçürmələr üçün milli ödəniş şəbəkəsi olan NAPAS tərəfindən idarə olunan vahid QR kod standartından istifadə edir. Ödəyən şəxs kodunuzu banking tətbiqində skan edir, bankınızın, hesabınızın və adınızın doldurulduğunu görür və köçürməni təsdiqləyir. Yazı səhvləri olmur, QR kod üçün isə heç bir komissiya tutulmur.</p>
<p>Bu alət bank köçürməsi QR kodlarını brauzerinizdə yaradır. Hesab nömrəniz və məbləğlər heç vaxt serverlərimizə göndərilmir, kodların isə müddəti bitmir.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li><strong>Bank</strong> seçin və <strong>Hesab nömrəsini</strong> daxil edin.</li>
    <li><strong>Növü</strong> seçin: məbləği ödəyən şəxs daxil etsin deyə <strong>Statik</strong>, məbləği daxil etmək üçün isə <strong>Dinamik</strong>.</li>
    <li>Dinamik kod üçün <strong>Məbləği (VND)</strong> daxil edin.</li>
    <li>İstəyə görə <strong>Əməliyyat ID-si</strong> (məsələn, sifariş və ya hesab-faktura nömrəsi) və <strong>Köçürmə qeydi</strong> əlavə edin.</li>
    <li><strong>Nöqtələr</strong> və <strong>Künclər</strong> üslubunu, <strong>Rəngi</strong> və şəkil <strong>Formatını</strong> seçin.</li>
    <li><strong>Endir</strong> düyməsini basın, sonra paylaşmazdan əvvəl məlumatları yoxlamaq üçün kodu öz banking tətbiqinizlə skan edin.</li>
</ol>

<h2>Statik, yoxsa dinamik?</h2>
<table>
    <thead>
        <tr><th></th><th>Statik</th><th>Dinamik</th></tr>
    </thead>
    <tbody>
        <tr><td>Tərkibi</td><td>Bank və hesab nömrəsi</td><td>Bank, hesab nömrəsi və məbləğ</td></tr>
        <tr><td>Məbləğ</td><td>Ödəyən şəxs yazır</td><td>Ödəyən şəxs üçün doldurulur</td></tr>
        <tr><td>Üçün ən yaxşıdır</td><td>Mağaza piştaxtasındakı lövhə, piştaxta və ya bəxşiş qutusu</td><td>Hesab-fakturalar, onlayn sifarişlər, kirayə və ortaq hesablar</td></tr>
        <tr><td>Təkrar istifadə</td><td>Bir dəfə çap edin, hər ödəniş üçün istifadə edin</td><td>Hər məbləğ üçün yeni kod yaradın</td></tr>
    </tbody>
</table>
<p>Hər iki növə əməliyyat ID-si və köçürmə qeydi daxil edilə bilər. Əməliyyat ID-si qeydin əvvəlinə əlavə olunur, ona görə bank çıxarışında görünür və hər ödənişi sifarişlə uyğunlaşdıra bilərsiniz.</p>

<h2>Bank köçürməsi QR kodunun içində nə var</h2>
<p>Kodda bankların dünyada istifadə etdiyi EMVCo formatında mətn saxlanılır və bu sahələr olur:</p>
<ul>
    <li>NAPAS sxem ID-si və bankın 6 rəqəmli bank identifikasiya nömrəsi (BIN), məsələn, Vietcombank üçün <code>970436</code>.</li>
    <li>Hesab nömrəniz və hesaba köçürmə üçün xidmət kodu.</li>
    <li>Valyuta (Vyetnam donqu) və ölkə (Vyetnam).</li>
    <li>Dinamik kod üçün məbləğ.</li>
    <li>Əlavə etsəniz, istinad sahəsində əməliyyat ID-si və köçürmə qeydi.</li>
    <li>Kontrol cəmi, beləliklə banking tətbiqləri kodun zədələndiyini və ya dəyişdirildiyini bilə bilir.</li>
</ul>

<h2>Məsləhətlər</h2>
<ul>
    <li>Yeni kodu həmişə əvvəlcə öz banking tətbiqinizlə skan edin və göstərilən hesab adını yoxlayın.</li>
    <li>Kart nömrənizi deyil, banking tətbiqindəki hesab nömrənizi istifadə edin.</li>
    <li>Köçürmə qeydlərini qısa və diakritik işarələrsiz yazın. Diakritik işarələr avtomatik silinir.</li>
    <li>Piştaxta üçün statik kod çap edərkən onu ən azı 3 sm enində edin, düz və təmiz saxlayın.</li>
</ul>

{{-- qr-code-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>İstənilən mətndən QR kod yaradın</h2>
<p>QR kod telefon kameralarının oxuya bildiyi kvadrat ştrix koddur. Onu skan etdikdə veb sayt açılır, Wi-Fi şəbəkəsinə qoşulursunuz, kontakt saxlanılır və ya mesaj göstərilir. Məzmunu yazın və ya yapışdırın, QR kod dərhal görünəcək və yükləməyə hazır olacaq.</p>
<p>Kodlar statikdir: məzmununuz birbaşa naxışın içində saxlanılır. Onların müddəti bitmir, skan limiti yoxdur və insanları izləmə linki üzərindən yönləndirmir. Hər şey brauzerinizdə yaradılır, ona görə yazdığınız heç nə serverlərimizə göndərilmir.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li>Solda linki yapışdırın və ya mətni yazın. Wi-Fi, kontaktlar və digər məzmun üçün aşağıdakı formatlardan birini istifadə edin.</li>
    <li>Çap və dizayn alətləri üçün <strong>SVG</strong>, sənədlər, çatlar və veb saytlar üçün <strong>PNG</strong> seçin.</li>
    <li>Kodun <strong>Ölçü (px)</strong> və ətrafındakı <strong>Boşluq</strong> dəyərlərini təyin edin.</li>
    <li>Üslubunu seçin: <strong>Nöqtələr</strong>, <strong>Künclər</strong> və <strong>Künc nöqtələri</strong> formalarını seçin, <strong>Rəng</strong> və <strong>Fon</strong> təyin edin, istəsəniz <strong>Loqo</strong> əlavə edin.</li>
    <li>Şəkli saxlamaq üçün <strong>Yüklə</strong>, SVG kodunu və ya PNG data URL-ni köçürmək üçün <strong>Kopyala</strong> düyməsinə klikləyin.</li>
    <li>Çap etməzdən və ya paylaşmazdan əvvəl kodu telefonunuzla skan edib yoxlayın.</li>
</ol>

<h2>QR koda nələri yerləşdirmək olar</h2>
<p>Telefonlar bu formatları tanıyır və uyğun əməliyyatı təklif edir, məsələn, şəbəkəyə qoşulmaq və ya nömrəyə zəng etmək.</p>
<table>
    <thead>
        <tr><th>Növ</th><th>Daxil ediləcək mətn</th></tr>
    </thead>
    <tbody>
        <tr><td>Veb sayt</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi şəbəkəsi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>E-poçt</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Telefon zəngi</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>SMS</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Məkan</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Kontakt kartı</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Sadə mətn</td><td>İstənilən dildə istənilən mətn</td></tr>
    </tbody>
</table>
<p>Wi-Fi üçün WPA və WPA2 şəbəkələrində <code>T:WPA</code>, köhnə şəbəkələrdə <code>T:WEP</code>, açıq şəbəkədə isə <code>T:nopass</code> istifadə edin. Şəbəkə adında və ya parolda olan hər <code>;</code>, <code>,</code>, <code>:</code> və ya <code>\</code> simvolunun əvvəlinə tərs xətt qoyun.</p>

<h2>QR kodunuzun üslubunu seçin</h2>
<table>
    <thead>
        <tr><th>Seçim</th><th>Variantlar</th></tr>
    </thead>
    <tbody>
        <tr><td>Nöqtələr</td><td>Kvadrat, Yumrulaşmış (qonşu nöqtələr hamar formalarda birləşir) və ya Nöqtələr (dairəvi nöqtələr)</td></tr>
        <tr><td>Künclər</td><td>Küncdəki üç böyük kvadrat üçün Kvadrat, Yumrulaşmış və ya Dairə</td></tr>
        <tr><td>Künc nöqtələri</td><td>Hər künc kvadratının içindəki nöqtə üçün Kvadrat, Yumrulaşmış və ya Dairə</td></tr>
        <tr><td>Şəffaf fon</td><td>Fonu boş saxlayır, beləliklə kodu öz dizaynınızın üzərinə yerləşdirə bilərsiniz</td></tr>
        <tr><td>Loqo</td><td>Cihazınızdan seçilmiş şəkil, ortada kiçik altlığın üzərində yerləşdirilir; <strong>Loqo ölçüsü (%)</strong> onun enini təyin edir</td></tr>
    </tbody>
</table>
<p>Loqo əlavə etdikdə kod həmişə Yüksək xəta korreksiyasından istifadə edir, buna görə loqo kodun bir hissəsini örtsə də, o yenə oxuna bilir. Loqonuz brauzerinizdə oxunur və heç vaxt yüklənmir.</p>

<h2>Xəta korreksiyası səviyyələri</h2>
<p>QR kodlar əlavə bərpa məlumatı saxlayır, ona görə kodun bir hissəsi zədələnsə və ya örtülsə də oxuna bilir. Daha yüksək səviyyə daha davamlıdır, amma kodu daha sıx edir.</p>
<table>
    <thead>
        <tr><th>Səviyyə</th><th>Bərpa edə bilər</th><th>Ən uyğun olduğu hallar</th></tr>
    </thead>
    <tbody>
        <tr><td>Aşağı</td><td>Təxminən 7%</td><td>Ekranlarda göstərilən uzun mətn</td></tr>
        <tr><td>Orta</td><td>Təxminən 15%</td><td>Əksər istifadələr</td></tr>
        <tr><td>Kvartil</td><td>Təxminən 25%</td><td>Köhnələ bilən çap olunmuş kodlar</td></tr>
        <tr><td>Yüksək</td><td>Təxminən 30%</td><td>Kiçik çaplar, kobud səthlər və ya üzərində loqo olan kodlar</td></tr>
    </tbody>
</table>

<h2>Hər dəfə oxunan kodlar üçün məsləhətlər</h2>
<ul>
    <li>Güclü kontrast saxlayın: açıq fonda tünd kod. Tərsinə çevrilmiş və ya solğun kodlar bir çox telefonda oxunmur.</li>
    <li>Şəffaf fondan istifadə edirsinizsə, kodu foto və ya tünd rəngin üzərinə yox, açıq rəngli sadə sahəyə yerləşdirin.</li>
    <li>Kodun ətrafında ən azı 4 modul boşluq buraxın. Skanerlər kodu tapmaq üçün bu sakit zonaya ehtiyac duyur.</li>
    <li>Ən azı 2 sm (0,8 düym) enində çap edin, insanlar uzaqdan skan edəcəksə, daha böyük çap edin.</li>
    <li>Məzmun nə qədər qısa olsa, kod bir o qədər sadə olur. İzləmə parametrləri olan uzun URL əvəzinə qısa linkdən istifadə edin.</li>
    <li>Böyük ölçüdə çap edəndə kənarlar kəskin qalsın deyə SVG istifadə edin.</li>
</ul>

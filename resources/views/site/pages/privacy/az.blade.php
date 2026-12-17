{{-- privacy page content (az). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Bu siyasət {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} saytından (“sayt”) istifadə etdiyiniz zaman {{ config('app.name') }}-ın (“biz”) hansı məlumatları topladığını, niyə topladığını və hansı seçimlərinizin olduğunu izah edir.</p>

<h2>Qısaca</h2>
<ul>
    <li>Alətlər brauzerinizdə işləyir. <strong>Alətə yazdığınız, yapışdırdığınız və ya açdığınız hər şey cihazınızda emal olunur və heç vaxt serverlərimizə göndərilmir.</strong></li>
    <li>Qanunun tələb etdiyi yerlərdə razılığınızla ziyarətləri saymaq və hansı alətlərdən istifadə olunduğunu görmək üçün Google Analytics-dən istifadə edirik.</li>
    <li>Hesab yaratsanız, onun işləməsi üçün lazım olan məlumatları saxlayırıq.</li>
    <li>Şəxsi məlumatlarınızı satmırıq.</li>
</ul>

<h2>Alətlərə daxil etdiyiniz məlumatlar</h2>
<p>Alətə daxil etdiyiniz mətn, fayllar, şəkillər və parametrlər brauzerinizdə işləyən kod tərəfindən emal olunur. Biz onları yükləmir, saxlamır və qeydə almırıq. Bəzi alətlər son daxil etdiyinizi və ya seçimlərinizi brauzerin yerli yaddaşında saxlayır ki, qayıtdığınızda yerində olsun; bunları istənilən vaxt brauzer parametrlərindən silə bilərsiniz.</p>

<h2>Avtomatik toplanan məlumatlar</h2>
<h3>Server logları</h3>
<p>Əksər saytlar kimi, hostinq infrastrukturumuz da IP ünvanınız, brauzer növü, sorğu edilən səhifə və vaxt kimi əsas sorğu məlumatlarını qeydə alır. Bundan saytı təhlükəsiz və işlək saxlamaq üçün istifadə edirik və yalnız bu məqsədlər üçün lazım olan müddətdə saxlayırıq.</p>

<h3>Analitika</h3>
<p>Saytdan necə istifadə edildiyini anlamaq üçün Google Tag Manager vasitəsilə yüklənən Google Analytics-dən istifadə edirik: məsələn, hansı səhifələrə baxılır, ziyarətçilər təxminən haradan gəlir və hansı cihazdan istifadə edirlər. Bu, hansı alətləri təkmilləşdirəcəyimizə qərar verməyə kömək edir. Google Analytics alətlərə daxil etdiyiniz məzmunu almır.</p>
<p>Avropa İqtisadi Zonası, Birləşmiş Krallıq və İsveçrədəki ziyarətçilər kuki bannerimizdə qəbul etmədikcə analitik kukilərlə izlənmir. Hər kəs bannerdə analitik kukiləri qəbul və ya rədd edə və seçimini sonradan səhifənin aşağısındakı “Kuki parametrləri” keçidi ilə dəyişə bilər. Analitik kukilər rədd edildikdə Google sizi tanımayan, kukisiz əsas siqnallar ala bilər. <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">Google-un xidmətlərindən istifadə edən saytların məlumatlarından necə istifadə etdiyi</a> barədə ətraflı öyrənin.</p>

<h2>Kukilər və yerli yaddaş</h2>
<table>
    <thead>
        <tr><th>Ad</th><th>Məqsəd</th><th>Növ</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Seçdiyiniz dili yadda saxlayır</td><td>Zəruri</td></tr>
        <tr><td>Sessiya və <code>XSRF-TOKEN</code></td><td>Sizi daxil olmuş saxlayır və formaları saxtakarlıqdan qoruyur</td><td>Zəruri</td></tr>
        <tr><td>Görünüş, kuki seçimi və alət parametrləri (yerli yaddaş)</td><td>Qaranlıq rejimi, kuki seçiminizi və alət seçimlərinizi yadda saxlayır</td><td>Zəruri</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: ziyarətçiləri və sessiyaları fərqləndirir</td><td>Analitik, tələb olunan yerlərdə yalnız razılıqla</td></tr>
    </tbody>
</table>

<h2>Hesablar</h2>
<p>Bütün alətlərdən hesabsız istifadə edə bilərsiniz. Qeydiyyatdan keçsəniz, adınızı, e-poçt ünvanınızı, təhlükəsiz şəkildə heşlənmiş şifrənizi və aktivləşdirsəniz, iki faktorlu autentifikasiya və giriş açarı məlumatlarını saxlayırıq. Bu məlumatlardan yalnız hesabınızı təmin etmək, qorumaq və e-poçt təsdiqi və şifrənin bərpası kimi hesabla bağlı mesajlar göndərmək üçün istifadə edirik. Hesabınızı istənilən vaxt hesab parametrlərindən silə bilərsiniz və bu məlumatlar da silinir.</p>

<h2>Hüquqi əsaslar</h2>
<p>GDPR və ya oxşar qanunlar tətbiq olunduqda, analitik kukilər üçün razılığınıza, hesablar üçün sizinlə müqavilənin icrasına, server logları və zəruri kukilər üçün isə saytı təhlükəsiz və işlək saxlamaqda qanuni marağımıza əsaslanırıq.</p>

<h2>Paylaşma</h2>
<p>Məlumatları yalnız saytı idarə etməyə kömək edən xidmət təminatçıları ilə — hostinq təminatçımız, e-poçt göndərmə xidmətimiz və analitika üçün Google ilə — və yalnız onların xidmətləri üçün lazım olduğu qədər paylaşırıq. Qanun tələb etdikdə məlumatı açıqlaya bilərik. Şəxsi məlumatları satmır və icarəyə vermirik. Bəzi təminatçılar məlumatları ölkənizdən kənarda, tətbiq olunan qanunun tələb etdiyi təminatlarla emal edə bilər.</p>

<h2>Saxlama müddəti</h2>
<p>Hesab məlumatları hesabı silənə qədər saxlanılır. Server logları təhlükəsizlik və problemlərin həlli üçün məhdud müddət saxlanılır. Analitik məlumatlar Google Analytics-də təyin olunmuş müddətə uyğun saxlanılır.</p>

<h2>Hüquqlarınız</h2>
<p>Yaşadığınız yerdən asılı olaraq şəxsi məlumatlarınıza çıxış, onları düzəltmək, silmək və ya ixrac etmək, istifadəsinə etiraz etmək və ya məhdudlaşdırmaq və razılığınızı istənilən vaxt geri götürmək hüququnuz ola bilər. Həmçinin yerli məlumatların qorunması orqanına şikayət edə bilərsiniz. Sorğu üçün <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> ünvanına yazın.</p>

<h2>Uşaqlar</h2>
<p>Sayt 13 yaşdan, yerli qanun daha yüksək yaş müəyyən etdikdə isə 16 yaşdan kiçik uşaqlar üçün nəzərdə tutulmayıb və biz onların şəxsi məlumatlarını bilərəkdən toplamırıq. Hesablar onlar üçün deyil.</p>

<h2>Bu siyasətdə dəyişikliklər</h2>
<p>Sayt dəyişdikcə bu siyasəti yeniləyə bilərik. Yuxarıdakı “Son yenilənmə” tarixini dəyişəcək, mühüm dəyişikliklər barədə isə sizi xəbərdar etmək üçün ağlabatan səy göstərəcəyik.</p>

<h2>Əlaqə</h2>
<p>Bu siyasətlə bağlı suallarınız var? <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> ünvanına yazın. Bu siyasətin tərcüməsi ingilis versiyasından fərqlənərsə, ingilis versiyası üstündür.</p>

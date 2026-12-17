{{-- terms page content (az). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Bu şərtlər {{ config('app.name') }} (“sayt”) və onun alətlərindən istifadənizə şamil olunur. Saytdan istifadə etməklə bu şərtlərlə razılaşırsınız. Razı deyilsinizsə, lütfən saytdan istifadə etməyin.</p>

<h2>Alətlərdən istifadə</h2>
<p>Alətlər şəxsi və kommersiya məqsədləri üçün pulsuzdur. Alətə daxil etdiyiniz məzmun və yaranan nəticələr üzərindəki bütün hüquqlar sizdə qalır. Alətlər brauzerinizdə işlədiyi üçün onlarla emal etdiyiniz məlumatlara görə siz cavabdehsiniz.</p>

<h2>Məqbul istifadə</h2>
<p>Lütfən:</p>
<ul>
    <li>saytdan qanunu pozmaq və ya başqalarının hüquqlarını pozmaq üçün istifadə etməyin;</li>
    <li>saytı və ya onun infrastrukturunu pozmağa, həddindən artıq yükləməyə və ya icazəsiz daxil olmağa cəhd etməyin;</li>
    <li>saytı əlçatanlığına təsir edəcək miqyasda toplamayın və ya köçürməyin, səhifələrini özünüzünkü kimi təqdim etməyin.</li>
</ul>

<h2>Hesablar</h2>
<p>Hesab yaratsanız, giriş məlumatlarınızı qoruyun və başqasının istifadə etdiyindən şübhələnsəniz, bizə bildirin. Hesabınızdakı fəaliyyətə görə siz cavabdehsiniz. Bu şərtləri pozan hesabları dayandıra və ya bağlaya bilərik. Hesabınızı istənilən vaxt parametrlərdən silə bilərsiniz.</p>

<h2>Nəticələr “olduğu kimi” təqdim olunur</h2>
<p>Alətlərin dəqiq olması üçün çalışırıq, lakin çevirmələr, hesablamalar, yaradılan dəyərlər və digər nəticələr səhv ola bilər. Xüsusilə maliyyə, hüquqi, tibbi, təhlükəsizlik və ya kibertəhlükəsizlik qərarlarında mühüm nəticələrə güvənməzdən əvvəl onları yoxlayın. Şifrə və identifikator kimi generator dəyərlərini brauzeriniz yaradır; onların təhlükəsizlik tələblərinizə cavab verib-vermədiyini özünüz qiymətləndirin.</p>
<p>Sayt və alətləri “olduğu kimi” və “mövcud olduğu kimi”, dəqiqlik, müəyyən məqsədə uyğunluq və hüquq pozuntusunun olmaması da daxil olmaqla, açıq və ya nəzərdə tutulan heç bir zəmanət olmadan təqdim olunur.</p>

<h2>Məsuliyyətin məhdudlaşdırılması</h2>
<p>Qanunun icazə verdiyi maksimum həddə {{ config('app.name') }} saytdan və ya alətlərindən istifadədən və ya istifadə edə bilməməkdən yaranan dolayı, təsadüfi, xüsusi, nəticə xarakterli və ya cəza xarakterli zərərlərə, həmçinin məlumat, mənfəət və ya gəlir itkisinə görə məsuliyyət daşımır. Bu şərtlərdə heç nə tətbiq olunan qanuna görə məhdudlaşdırıla bilməyən məsuliyyəti məhdudlaşdırmır.</p>

<h2>Bizim məzmunumuz</h2>
<p>Saytın dizaynı, mətnləri, kodu və brendi {{ config('app.name') }}-a və onun lisenziarlarına məxsusdur. Saytın istənilən səhifəsinə keçid verə bilərsiniz.</p>

<h2>Üçüncü tərəf keçidləri və xidmətləri</h2>
<p>Sayt digər saytlara keçid verə və <a href="{{ route('site.privacy') }}">Məxfilik siyasətimizdə</a> təsvir olunan üçüncü tərəf xidmətlərindən istifadə edə bilər. Digər saytların məzmununa və təcrübələrinə görə məsuliyyət daşımırıq.</p>

<h2>Dəyişikliklər</h2>
<p>Saytı dəyişə, alətlər əlavə edə və ya silə və bu şərtləri yeniləyə bilərik. Yenilədikdə yuxarıdakı “Son yenilənmə” tarixini dəyişəcəyik. Dəyişiklikdən sonra saytdan istifadəni davam etdirmək yenilənmiş şərtləri qəbul etmək deməkdir.</p>

<h2>Əlaqə</h2>
<p>Bu şərtlərlə bağlı suallarınız var? <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a> ünvanına yazın. Bu şərtlərin tərcüməsi ingilis versiyasından fərqlənərsə, ingilis versiyası üstündür.</p>

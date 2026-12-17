{{-- encrypt-decrypt page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mətni parol ilə şifrələyin və deşifrə edin</h2>
<p>Qeydi, açarı və ya şəxsi mesajı etibarsız kanal üzərindən göndərmək lazımdır? Burada onu parol ilə şifrələyin, nəticəni göndərin və parolu başqa yolla paylaşın. Digər şəxs nəticəni bu səhifədə deşifrə edəcək.</p>

<h2>Bu necə işləyir?</h2>
<ul>
    <li>Mətn AES-256-GCM ilə şifrələnir. Bu, müasir standartdır və dəyişdirilmələri də aşkar edir.</li>
    <li>Açar parolunuzdan PBKDF2-SHA-256 ilə və 250 000 təkrarla yaradılır.</li>
    <li>Hər dəfə təsadüfi duz (salt) və IV əlavə olunur, buna görə eyni mətn fərqli nəticə verir.</li>
    <li>Hər şey brauzerinizdə işləyir: nə mətn, nə də parol heç yerə göndərilmir.</li>
</ul>

<h2>Mətni necə şifrələmək olar</h2>
<ol>
    <li>Şifrələ seçin və güclü parol yazın.</li>
    <li>Mətninizi Giriş bölməsinə yapışdırın.</li>
    <li>Şifrələnmiş mətni kopyalayın. Oxumaq üçün Deşifrə et seçin, eyni parolu daxil edin və mətni yapışdırın.</li>
</ol>

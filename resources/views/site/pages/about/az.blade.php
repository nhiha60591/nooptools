{{-- about page content (az). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} gündəlik işlər üçün kiçik, pulsuz alətlər toplusudur: kodu formatlamaq və yoxlamaq, ölçü vahidlərini, rəngləri və tarixləri çevirmək, məlumatları kodlaşdırmaq və deşifrə etmək, test dəyərləri yaratmaq və mətni səliqəyə salmaq.</p>
<p>{{ config('app.name') }} (həmçinin Noop Tools kimi yazılır) müstəqil layihədir. nopTools və ya nopCommerce ilə əlaqəsi yoxdur.</p>

<h2>Sizə mane olmamaq üçün hazırlanıb</h2>
<ul>
    <li><strong>Sürətli.</strong> Hər alət dərhal açılır və siz yazdıqca yenilənir. Quraşdırmaq lazım deyil, hesab yaratmaq da tələb olunmur.</li>
    <li><strong>Pulsuz.</strong> Bütün alətlər pulsuzdur və istifadə limiti yoxdur.</li>
    <li><strong>Çoxdilli.</strong> Sayt {{ count(config('app.supported_locales')) }} dilə tərcümə olunub ki, daha çox insan onu öz dilində istifadə edə bilsin.</li>
</ul>

<h2>Dizayndan gələn məxfilik</h2>
<p>Alətlər tamamilə brauzerinizdə işləyir. Daxil etdiyiniz mətn, fayllar və dəyərlər öz cihazınızda emal olunur və heç vaxt serverlərimizə yüklənmir. Buna görə onları kod, loglar və paylaşmaq istəmədiyiniz digər məlumatlarla rahat istifadə edə bilərsiniz.</p>
<p>Hansı alətlərin faydalı olduğunu öyrənmək üçün Google Analytics-dən istifadə edirik — qanunun tələb etdiyi yerlərdə yalnız razılığınızla. <a href="{{ route('site.privacy') }}">Məxfilik siyasəti</a> nəyin toplandığını dəqiq izah edir.</p>

<h2>Bizimlə əlaqə</h2>
<p>Xəta, uğursuz tərcümə tapmısınız və ya yeni alət ideyanız var? <a href="{{ route('site.contact') }}">Əlaqə səhifəsi</a> vasitəsilə bizə yazın.</p>

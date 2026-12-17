{{-- sql-formatter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>SQL sorğularını formatlayın</h2>
<p>Kodunuzdan, ORM jurnalından və ya yavaş sorğu hesabatından götürdüyünüz uzun, tək sətirli sorğunu yapışdırın və hər bənd ayrı sətirdə olan təmiz SQL alın. Oxunaqlı SQL-i yoxlamaq, səhvləri tapmaq və pull request-ə əlavə etmək daha asandır.</p>

<h2>Bu SQL formatlayıcı ilə nə edə bilərsiniz?</h2>
<ul>
    <li>Standart SQL, MySQL, PostgreSQL, SQLite, SQL Server və ya Oracle PL/SQL üçün formatlayın.</li>
    <li>Açar sözləri BÖYÜK və ya kiçik hərflərlə yazın, ya da yazıldığı kimi saxlayın.</li>
    <li>2 boşluq, 4 boşluq və ya tab ilə girinti verin.</li>
    <li>Nöqtəli vergüllə ayrılmış bir neçə ifadəni eyni anda formatlayın.</li>
</ul>

<h2>SQL-i necə formatlamaq olar</h2>
<ol>
    <li>SQL-i Giriş bölməsinə yapışdırın və ya <code>.sql</code> faylını yükləmək üçün Faylı aç düyməsini klikləyin.</li>
    <li>Verilənlər bazanızın istifadə etdiyi dialekti, açar söz hərf halını və girintini seçin.</li>
    <li>Nəticəni kopyalayın və ya <code>.sql</code> faylı kimi yükləyin.</li>
</ol>

<h2>Bilmək faydalıdır</h2>
<p>Formatlayıcı yalnız boşluqları və açar sözlərin hərf halını dəyişir. O, sorğunuzu işə salmır və heç bir verilənlər bazasına qoşulmur, buna görə cədvəllərin və ya sütunların mövcud olub-olmadığını yoxlaya bilmir.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

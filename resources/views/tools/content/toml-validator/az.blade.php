{{-- toml-validator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML konfiqurasiya fayllarını yoxlayın</h2>
<p>TOML Cargo, pyproject.toml, Hugo və bir çox digər alətlərin arxasında duran konfiqurasiya formatıdır. Bir çatışmayan dırnaq işarəsi və ya təkrarlanan açar build-i dayandıra bilər. Problemi tez tapmaq üçün faylınızı bura yapışdırın.</p>

<h2>Bu alətlə nə edə bilərsiniz?</h2>
<ul>
    <li>Sintaksisi TOML 1.0 standartına görə yoxlayın.</li>
    <li>İlk xətanın dəqiq sətir və sütununu görün.</li>
    <li>Təkrarlanan açarları, yanlış tarixləri və bağlanmamış sətir və ya massivləri tapın.</li>
    <li>Fayl düzgündürsə, cədvəl və açar sayını əldə edin.</li>
</ul>

<h2>Necə istifadə etmək olar</h2>
<ol>
    <li>TOML mətnini Giriş bölməsinə yapışdırın və ya <code>.toml</code> faylını açın.</li>
    <li>Nəticəyə baxın: düzgündür, ya da xətanın sətir və sütun göstəricisi ilə birlikdə görünür.</li>
    <li>Həmin sətri düzəldin və yenidən yoxlayın.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

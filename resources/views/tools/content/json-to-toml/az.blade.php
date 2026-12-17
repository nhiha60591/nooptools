{{-- json-to-toml page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON-u TOML-a çevirin</h2>
<p>Konfiqurasiya faylına TOML formatında ehtiyacınız var, amma məlumatlar JSON-dadır? Onları bura yapışdırın. İç-içə obyektlər TOML cədvəllərinə, obyektlərin siyahıları isə cədvəl massivlərinə çevrilir.</p>

<h2>Bu alətlə nə edə bilərsiniz?</h2>
<ul>
    <li>İç-içə obyektləri <code>[tables]</code> formatına çevirin.</li>
    <li>Obyektlərin siyahılarını <code>[[arrays of tables]]</code> formatına çevirin.</li>
    <li>TOML-un dəstəkləmədiyi null dəyərlərini ötürün.</li>
    <li>Nəticəni <code>.toml</code> faylı kimi yükləyin.</li>
</ul>

<h2>Necə istifadə etmək olar</h2>
<ol>
    <li>JSON obyektini Giriş bölməsinə yapışdırın.</li>
    <li>TOML çıxışını yoxlayın.</li>
    <li>Nəticəni kopyalayın və ya yükləyin.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

{{-- html-to-jsx page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React üçün HTML-i JSX-ə çevirin</h2>
<p>Şablondan, dizayn alətindən və ya köhnə səhifədən markup-u React komponentinə köçürəndə onlarla atributu əl ilə düzəltmək lazım gəlir. HTML-i buraya yapışdırın və birbaşa komponentinizə əlavə edə biləcəyiniz JSX alın.</p>

<h2>Bununla nə edə bilərsiniz?</h2>
<ul>
    <li>Atributların adlarını dəyişin: <code>class</code> üçün <code>className</code>, <code>for</code> üçün <code>htmlFor</code>, <code>tabindex</code> üçün <code>tabIndex</code> və daha çoxu.</li>
    <li>Sətirdaxili üslubları style obyektlərinə çevirin.</li>
    <li><code>&lt;img /&gt;</code> və <code>&lt;input /&gt;</code> kimi boş teqləri özü-bağlanan edin.</li>
    <li>Bir neçə kök elementi fragment-ə və ya bütöv komponentə bükün.</li>
</ul>

<h2>Necə istifadə etmək olar</h2>
<ol>
    <li>HTML-i Giriş bölməsinə yapışdırın.</li>
    <li>Hazır komponent istəyirsinizsə, "Komponentə bükün" seçimini aktivləşdirin.</li>
    <li>JSX-i layihənizə kopyalayın.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

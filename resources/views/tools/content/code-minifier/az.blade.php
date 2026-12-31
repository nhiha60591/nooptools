{{-- code-minifier page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Daha kiçik fayllar, daha sürətli səhifələr</h2>
<p>Şərhlər və girintilər insanların kodu oxumasına kömək edir, lakin brauzerlərə onlar lazım deyil. Onları silmək faylların həcmini azaldır, beləliklə yüklənəcək məlumat da azalır.</p>

<h2>Kodu necə kiçildmək olar</h2>
<ol>
    <li>HTML, CSS və ya JavaScript seçin.</li>
    <li>Kodunuzu yapışdırın və ya fayl açın.</li>
    <li>Nəticəni kopyalayın və ya yükləyin. Ölçülər hər panelin altında göstərilir.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

<h2>Nələr saxlanılır</h2>
<ul>
    <li><code>&lt;pre&gt;</code> və <code>&lt;textarea&gt;</code> daxilindəki mətn, çünki orada boşluqlar görünür</li>
    <li><code>/*!</code> ilə başlayan lisenziya şərhləri</li>
    <li>HTML səhifənin daxilindəki üslublar və skriptlər, onlar da kiçildilir</li>
</ul>

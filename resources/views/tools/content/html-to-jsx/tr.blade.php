{{-- html-to-jsx page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>React için HTML'i JSX'e dönüştürün</h2>
<p>Bir şablondan, bir tasarım aracından veya eski bir sayfadan alınan işaretlemeyi bir React bileşenine kopyalamak, onlarca özniteliği elle düzeltmek anlamına gelir. HTML'i buraya yapıştırın, doğrudan bir bileşene ekleyebileceğiniz JSX'i alın.</p>

<h2>Bu araçla neler yapabilirsiniz?</h2>
<ul>
    <li>Öznitelikleri yeniden adlandırın: <code>class</code> yerine <code>className</code>, <code>for</code> yerine <code>htmlFor</code>, <code>tabindex</code> yerine <code>tabIndex</code> ve daha fazlası.</li>
    <li>Satır içi stilleri stil nesnelerine dönüştürün.</li>
    <li><code>&lt;img /&gt;</code> ve <code>&lt;input /&gt;</code> gibi boş etiketleri kendiliğinden kapatın.</li>
    <li>Birden fazla kök öğeyi bir fragment içine ya da tüm bir bileşene sarın.</li>
</ul>

<h2>Nasıl kullanılır?</h2>
<ol>
    <li>HTML'i Giriş bölmesine yapıştırın.</li>
    <li>Hazır bir bileşen istiyorsanız Bileşene sar seçeneğini açın.</li>
    <li>JSX'i projenize kopyalayın.</li>
</ol>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

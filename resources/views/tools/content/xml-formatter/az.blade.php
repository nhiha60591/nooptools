{{-- xml-formatter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML-i formatlaşdırın və yoxlayın</h2>
<p>Bir sətirlik XML-i səliqəli girintilənmiş ağaca çevirin. API cavabları, SOAP mesajları, sitemap-lər, RSS lentləri, Android layout-ları və ya Maven faylları üçün istifadə edin.</p>

<h2>Bu XML formatlayıcı ilə nə edə bilərsiniz?</h2>
<ul>
    <li>İç-içə elementləri 2 boşluq, 4 boşluq və ya tab ilə girintiləyin.</li>
    <li><code>&lt;name&gt;Ada&lt;/name&gt;</code> kimi qısa elementləri bir sətirdə saxlayın.</li>
    <li>Şərhləri, CDATA bölmələrini və XML bəyannaməsini saxlayın.</li>
    <li>XML-in düzgün qurulduğunu yoxlayın. Xətalar sətir və sütun göstərilməklə bildirilir.</li>
    <li>Nəticəni <code>.xml</code> faylı kimi yükləyin.</li>
</ul>

<h2>XML-i necə formatlaşdırmaq olar</h2>
<ol>
    <li>XML-i Giriş bölməsinə yapışdırın və ya Faylı aç düyməsinə klikləyin.</li>
    <li>Girintini seçin.</li>
    <li>Formatlaşdırılmış XML-i kopyalayın və ya yükləyin.</li>
</ol>

<h2>Düzgün qurulmuş XML qısaca</h2>
<p>Düzgün qurulmuş XML-də tam olaraq bir kök element olur, hər teq bağlanır, teqlər bir-biri ilə kəsişmədən iç-içə yerləşir və atribut dəyərləri dırnaq içində yazılır. Mətn daxilində <code>&lt;</code> və <code>&amp;</code> simvolları <code>&amp;lt;</code> və <code>&amp;amp;</code> kimi yazılmalıdır.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

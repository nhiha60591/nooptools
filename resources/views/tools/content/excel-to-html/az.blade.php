{{-- excel-to-html page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Excel-in xanalarını HTML cədvələ çevirin</h2>
<p>Excel, Numbers və ya Google Sheets-dən diapazonu kopyalayın və bura yapışdırın. Səhifəyə, e-poçta və ya CMS-ə yerləşdirə biləcəyiniz təmiz HTML cədvəl və necə göründüyünün önizləməsini alacaqsınız.</p>

<h2>Bu çeviricidə nə edə bilərsiniz?</h2>
<ul>
    <li>Xanaları birbaşa cədvəl proqramından (tab ilə ayrılmış) yapışdırın və ya CSV istifadə edin.</li>
    <li>Birinci sətri <code>&lt;th&gt;</code> xanaları ilə başlıq kimi istifadə edin və ya bunu söndürün.</li>
    <li>Xanaların daxilindəki sətir keçidlərini <code>&lt;br&gt;</code> kimi saxlayın.</li>
    <li>Təhlükəsiz nəticə alın: xüsusi simvollar eskeyp edilir.</li>
</ul>

<h2>Excel-i HTML-ə necə çevirmək olar</h2>
<ol>
    <li>Cədvəl proqramında xanaları seçin və kopyalayın.</li>
    <li>Onları Giriş bölməsinə yapışdırın.</li>
    <li>Birinci sətrin başlıq olub-olmadığını seçin.</li>
    <li>HTML-i kopyalayın və ya fayl kimi yükləyin.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

{{-- data-converter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON, YAML, XML və CSV arasında çevirin</h2>
<p>Skript yazmadan məlumatları formatlar arasında köçürün. JSON API cavabını konfiqurasiya faylı üçün YAML-a, tətbiqiniz üçün CSV ixracını JSON-a, ya da XML lentini işləyə biləcəyiniz JSON-a çevirin.</p>

<h2>Bu çeviricidə nə edə bilərsiniz?</h2>
<ul>
    <li>JSON, YAML, XML və CSV arasında istənilən istiqamətdə çevirin.</li>
    <li>Çıxışı yenidən girişə çevirmək və istiqaməti tərsinə döndərmək üçün Dəyişdir düyməsinə klikləyin.</li>
    <li>CSV və XML-dəki ədədləri və doğru/yanlış dəyərlərini JSON və YAML-da həqiqi ədədlər və məntiqi dəyərlər kimi alın.</li>
    <li>CSV faylı səhv formatlandıqda sətir nömrəsi ilə birlikdə aydın xəta görün.</li>
    <li>Nəticəni düzgün genişlənmə ilə yükləyin.</li>
</ul>

<h2>Məlumatları necə çevirmək olar</h2>
<ol>
    <li>Məlumatlarınızı Giriş bölməsinə yapışdırın və ya Faylı aç düyməsinə klikləyin.</li>
    <li>Hansı formatdan (Mənbə) və hansı formata (Hədəf) çevirmək istədiyinizi seçin.</li>
    <li>Nəticəni kopyalayın və ya yükləyin.</li>
</ol>

<h2>Hansı formatdan istifadə etməliyəm?</h2>
<table>
    <thead><tr><th>Format</th><th>Ən uyğun olduğu sahə</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API-lər və veb tətbiqləri</td></tr>
        <tr><td>YAML</td><td>Docker Compose, Kubernetes və CI boru xətləri kimi insanların redaktə etdiyi konfiqurasiya faylları</td></tr>
        <tr><td>XML</td><td>Köhnə API-lər, lentlər və atributlu sənədlər</td></tr>
        <tr><td>CSV</td><td>Excel və Google Sheets kimi cədvəl proqramları üçün cədvəllər</td></tr>
    </tbody>
</table>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

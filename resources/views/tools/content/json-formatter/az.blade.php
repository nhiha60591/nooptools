{{-- json-formatter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON-u formatlayın və yoxlayın</h2>
<p>API cavabından, jurnal sətirindən və ya konfiqurasiya faylından JSON-u yapışdırın və onu abzaslı, oxunaqlı şəkildə geri alın. Formatlayıcı həm də JSON-un düzgün olub-olmadığını yoxlayır və səhvin harada olduğunu göstərir.</p>

<h2>Bu JSON formatlayıcı ilə nə edə bilərsiniz?</h2>
<ul>
    <li>JSON-u 2 boşluq, 4 boşluq və ya tab ilə formatlayın.</li>
    <li>Sorğularda və yaddaşda yer qazanmaq üçün JSON-u tək sətirə sıxın.</li>
    <li>Obyekt açarlarını əlifba sırası ilə çeşidləyin ki, iki sənədi müqayisə etmək asanlaşsın.</li>
    <li>Sintaksis səhvlərini tez tapın: xəta mesajı problemin sətir və sütununu göstərir.</li>
    <li>Kompüterinizdəki <code>.json</code> faylını açın və nəticəni yükləyin.</li>
</ul>

<h2>JSON-u necə formatlamaq olar</h2>
<ol>
    <li>JSON-u Giriş sahəsinə yapışdırın və ya Fayl aç düyməsini klikləyin.</li>
    <li>Formatla və ya Sıx seçimini, eləcə də istədiyiniz girintini seçin.</li>
    <li>Açarların əlifba sırası ilə olmasını istəyirsinizsə, Açarları çeşidlə seçimini aktivləşdirin.</li>
    <li>Nəticəni kopyalayın və ya <code>.json</code> faylı kimi yükləyin.</li>
</ol>

<h2>Ən çox rast gəlinən JSON səhvləri</h2>
<table>
    <thead><tr><th>Səhv</th><th>Düzəliş</th></tr></thead>
    <tbody>
        <tr><td>Sondakı vergül: <code>[1, 2,]</code></td><td>Son elementdən sonrakı vergülü silin.</td></tr>
        <tr><td>Tək dırnaqlar: <code>{'a': 1}</code></td><td>Açarlar və mətnlər üçün qoşa dırnaq işlədin.</td></tr>
        <tr><td>Dırnaqsız açarlar: <code>{a: 1}</code></td><td>Hər açarı qoşa dırnaqların içinə alın.</td></tr>
        <tr><td>Şərhlər: <code>// qeyd</code></td><td>Onları silin. JSON şərhlərə icazə vermir.</td></tr>
    </tbody>
</table>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

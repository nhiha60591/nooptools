{{-- yaml-formatter page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Etibar edə biləcəyiniz səliqəli YAML</h2>
<p>YAML girintilərdən asılıdır, ona görə də bir yanlış boşluq konfiqurasiya faylını poza bilər. Bu alət faylı yoxlayır və heç bir dəyəri dəyişmədən onu vahid girintilərlə yenidən yazır.</p>

<h2>YAML necə formatlanır</h2>
<ol>
    <li>YAML-ı yapışdırın və ya fayl açın.</li>
    <li>2 və ya 4 boşluq seçin.</li>
    <li>Açarların əlifba sırası ilə düzülməsini istəyirsinizsə, <strong>Açarları sırala</strong> seçimini aktiv edin.</li>
    <li>Nəticəni kopyalayın və ya endirin. Faylda xəta varsa, onun sətir və sütun nömrəsini görəcəksiniz.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

<h2>YAML-da tez-tez buraxılan səhvlər</h2>
<ul>
    <li>Boşluq əvəzinə tab işlətmək</li>
    <li>İki nöqtədən sonra boşluq qoymamaq, məsələn, <code>name:Demo</code></li>
    <li><code>1.10</code> kimi versiyanı dırnaqsız yazmaq; bir çox proqram bunu 1.1 rəqəmi kimi oxuyur</li>
</ul>

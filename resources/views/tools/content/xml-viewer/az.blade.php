{{-- xml-viewer page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>XML-i ağac şəklində araşdırın</h2>
<p>Lent, SOAP cavabları və konfiqurasiya faylları kimi böyük XML fayllarını mətn şəklində oxumaq çətindir. Onları bura yapışdırın, elementlərə ağac şəklində baxın, istənilən teq, atribut və ya dəyəri axtarın və düyünün yolunu kopyalayın.</p>

<h2>Bu XML baxıcı ilə nə edə bilərsiniz?</h2>
<ul>
    <li>Elementləri açıb bağlaya, ya da hamısını bir anda genişləndirib daraldа bilərsiniz.</li>
    <li>Atributları alt elementlərin yanında <code>@name</code> açarları kimi görə bilərsiniz.</li>
    <li>Teqləri, atributları və mətni axtarın. Uyğunluqlar vurğulanır və görünən edilir.</li>
    <li>Düyünə klikləyərək onun yolunu, məsələn <code>$.catalog.book[0].title</code>, kopyalayın.</li>
    <li>XML-i səliqəli abzaslarla kopyalayın və ya yükləyin. Xətalar sətir və sütun nömrəsi ilə göstərilir.</li>
</ul>

<h2>XML-ə necə baxmaq olar</h2>
<ol>
    <li>XML-i Giriş panelinə yapışdırın və ya Faylı aç düyməsinə klikləyin.</li>
    <li>Sağdakı ağaca baxın və lazım olan düyünləri açın.</li>
    <li>Teq və ya dəyər axtarın, ya da yolunu görmək üçün sətirə klikləyin.</li>
    <li>Formatlanmış XML-i kopyalayın və ya yükləyin.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

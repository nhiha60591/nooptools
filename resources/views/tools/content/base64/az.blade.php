{{-- base64 page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 kodlaşdırın və deşifrə edin</h2>
<p>Base64 istənilən məlumatı yalnız hərflər, rəqəmlər, <code>+</code> və <code>/</code> işarələri ilə yazır, buna görə e-poçt, JSON, URL-lər və HTTP başlıqları vasitəsilə təhlükəsiz şəkildə ötürülə bilir. Bu aləti mətni Base64-ə kodlaşdırmaq və ya Base64 sətirini yenidən mətnə çevirmək üçün istifadə edin.</p>

<h2>Bu alətlə nə edə bilərsiniz?</h2>
<ul>
    <li>Mətni Base64-ə kodlaşdırın və Base64-ü mətnə deşifrə edin; vurğulu hərflər, emoji və latın olmayan yazılar üçün tam UTF-8 dəstəyi var.</li>
    <li>URL-lər və JWT-lər üçün, <code>+</code> və <code>/</code> əvəzinə <code>-</code> və <code>_</code> yazan URL-təhlükəsiz variantdan istifadə edin.</li>
    <li>Yeni kodlaşdırdığınızı deşifrə etmək və ya əksinə etmək üçün Dəyişdir düyməsinə klikləyin.</li>
</ul>

<h2>Base64-ü necə kodlaşdırmaq və ya deşifrə etmək olar</h2>
<ol>
    <li>Mətninizi və ya Base64 sətirinizi Giriş bölməsinə yapışdırın.</li>
    <li>Kodlaşdır və ya Deşifrə et seçin, lazım olarsa URL-təhlükəsiz seçimi aktivləşdirin.</li>
    <li>Nəticəni kopyalayın.</li>
</ol>

<h2>Base64 şifrləmə deyil</h2>
<p>Base64-ü hər kəs deşifrə edə bilər, buna görə heç vaxt parolları və ya məxfi məlumatları gizlətmək üçün istifadə etməyin. Həmçinin məlumatı təxminən üçdə bir qədər böyüdür: hər 3 bayt 4 simvola çevrilir.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

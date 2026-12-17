{{-- json-viewer page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>JSON-u ağac şəklində araşdırın</h2>
<p>Uzun API cavabları və konfiqurasiya faylları xam mətn kimi oxumaq çətindir. Onları bura yapışdırın və məlumatlara ağac kimi baxın: yalnız maraqlandığınız hissələri açın, açar və ya dəyər üzrə axtarış aparın və istənilən sahənin dəqiq yolunu kopyalayın.</p>

<h2>Bu JSON viewer ilə nə edə bilərsiniz?</h2>
<ul>
    <li>Obyekt və massivləri açıb bağlayın, ya da hamısını bir anda genişləndirin və yığın.</li>
    <li>Hər obyekt və massivdə neçə element olduğunu görün, məsələn <code>{4}</code> və ya <code>[3]</code>.</li>
    <li>Açarları və dəyərləri axtarın. Uyğun gələn yerlər vurğulanır və ağac onları göstərmək üçün açılır.</li>
    <li>Sətirə klikləyib onun yolunu alın, məsələn <code>$.employees.employee[0].firstName</code>, kodda istifadə etməyə hazır.</li>
    <li>Sətir dəyərlərindəki linkləri bir kliklə açın.</li>
    <li>Formatlanmış JSON-u kopyalayın və ya yükləyin, istəsəniz açarları sıralanmış halda.</li>
</ul>

<h2>JSON-a necə baxmaq olar</h2>
<ol>
    <li>JSON-unuzu Giriş panelinə yapışdırın və ya Faylı aç düyməsinə klikləyin.</li>
    <li>Sağdakı ağaca baxın. Düyünü açmaq və ya bağlamaq üçün oxlara klikləyin.</li>
    <li>Açar və ya dəyəri tapmaq üçün axtarış qutusuna yazın.</li>
    <li>Sətirə klikləyin və sənəddə yerini kopyalamaq üçün Yolu kopyala düyməsini istifadə edin.</li>
</ol>

<h2>Ağacın oxunması</h2>
<table>
    <thead><tr><th>Göstərilməsi</th><th>Mənası</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>3 açarı olan obyekt.</td></tr>
        <tr><td><code>tags [2]</code></td><td>2 elementi olan massiv. Elementlər 0-dan nömrələnir.</td></tr>
        <tr><td><code>"text"</code></td><td>Sətir.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Ədəd, məntiqi dəyər və boş dəyər.</td></tr>
    </tbody>
</table>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

{{-- text-diff page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>İki mətn arasında nəyin dəyişdiyini tapın</h2>
<p>Müqavilənin, məqalənin, siyahının və ya kod parçasının iki versiyasını müqayisə edin. Əlavə edilmiş və silinmiş sətirlər rənglənir, dəyişən sözlər isə dəqiq şəkildə vurğulanır.</p>

<h2>İki mətni necə müqayisə etmək olar</h2>
<ol>
    <li>Birinci versiyanı <strong>Orijinal mətn</strong> sahəsinə yapışdırın.</li>
    <li>İkinci versiyanı <strong>Dəyişdirilmiş mətn</strong> sahəsinə yapışdırın.</li>
    <li>Kiçik fərqləri gizlətmək üçün <strong>Böyük-kiçik hərfi nəzərə almamaq</strong> və ya <strong>Boşluqları nəzərə almamaq</strong> seçimini aktiv edin.</li>
    <li>Nəticəni oxuyun və ya .diff faylı kimi yükləyin.</li>
</ol>

<h2>Nəticəni necə oxumaq olar</h2>
<table>
    <thead>
        <tr><th>İşarə</th><th>Mənası</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Sətir yalnız orijinal mətndə var</td></tr>
        <tr><td><code>+</code></td><td>Sətir yalnız dəyişdirilmiş mətndə var</td></tr>
        <tr><td>İşarə yoxdur</td><td>Sətir hər ikisində var</td></tr>
    </tbody>
</table>
<p>Redaktə edilmiş sətir iki dəfə görünür: bir dəfə silinmiş, bir dəfə əlavə edilmiş kimi. Soldakı rəqəmlər onun hər mətndəki sətir nömrələridir.</p>

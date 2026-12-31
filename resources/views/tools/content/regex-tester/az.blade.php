{{-- regex-tester page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nümunəni istifadə etməzdən əvvəl yoxlayın</h2>
<p>Requlyar ifadəni və mətni daxil edin, nəyin uyğun gəldiyini dərhal görün. Hər uyğunluq vurğulanır və mövqeyi, qrupları ilə birlikdə siyahıya əlavə olunur.</p>

<h2>İstifadə qaydası</h2>
<ol>
    <li>Nümunəni kəsr xətləri olmadan yazın və lazım olan bayraqları aktiv edin.</li>
    <li>Axtarılacaq mətni yapışdırın.</li>
    <li>İstəyə görə, əvəzləmədən sonrakı mətnə əvvəlcədən baxmaq üçün <strong>Əvəzləmə</strong> sahəsini doldurun.</li>
</ol>

<h2>Qısa məlumat</h2>
<table>
    <thead>
        <tr><th>Nümunə</th><th>Uyğun gəlir</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Rəqəm</td></tr>
        <tr><td><code>\w</code></td><td>a-dan z-dək hərf, rəqəm və ya alt xətt</td></tr>
        <tr><td><code>\s</code></td><td>Boşluq, tab və ya sətir keçidi</td></tr>
        <tr><td><code>.</code></td><td>Sətir keçidindən başqa istənilən simvol</td></tr>
        <tr><td><code>a*</code></td><td>Sıfır dəfə və ya daha çox</td></tr>
        <tr><td><code>a+</code></td><td>Bir dəfə və ya daha çox</td></tr>
        <tr><td><code>a?</code></td><td>Sıfır və ya bir dəfə</td></tr>
        <tr><td><code>[abc]</code></td><td>Bu simvollardan biri</td></tr>
        <tr><td><code>(abc)</code></td><td><code>$1</code> kimi təkrar istifadə edə biləcəyiniz qrup</td></tr>
        <tr><td><code>^</code> və <code>$</code></td><td>Mətnin başlanğıcı və sonu, m bayrağı ilə isə hər sətrin başlanğıcı və sonu</td></tr>
    </tbody>
</table>

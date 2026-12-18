{{-- profit-margin-calculator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Marja, əlavə qiymət və satış qiyməti bir yerdə</h2>
<p>Mənfəətinizi, marjanı və əlavə qiyməti görmək üçün məhsulun maya dəyərini və satış qiymətini daxil edin. Və ya düzgün qiyməti tapmaq üçün hədəf marja və ya əlavə qiymətdən başlayın.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li><strong>Parametrlər</strong> bölməsində <strong>Rejim</strong> seçin.</li>
    <li>Məhsulun <strong>Maya dəyərini</strong> daxil edin.</li>
    <li>Rejimdən asılı olaraq <strong>Satış qiymətini</strong>, <strong>Hədəf marjanı</strong> və ya <strong>Hədəf əlavə qiyməti</strong> daxil edin.</li>
    <li>Nəticəyə baxın. Yazdıqca yenilənir.</li>
</ol>

<h2>Düsturlar</h2>
<table>
    <thead>
        <tr><th>Nəticə</th><th>Düstur</th></tr>
    </thead>
    <tbody>
        <tr><td>Mənfəət</td><td>qiymət − maya dəyəri</td></tr>
        <tr><td>Marja</td><td>(qiymət − maya dəyəri) ÷ qiymət</td></tr>
        <tr><td>Əlavə qiymət</td><td>(qiymət − maya dəyəri) ÷ maya dəyəri</td></tr>
        <tr><td>Marjadan qiymət</td><td>maya dəyəri ÷ (1 − marja)</td></tr>
        <tr><td>Əlavə qiymətdən qiymət</td><td>maya dəyəri × (1 + əlavə qiymət)</td></tr>
    </tbody>
</table>

<h2>Nümunə hesablama</h2>
<p>Məhsulun maya dəyəri 40,00, satış qiyməti isə 100,00-dir. Mənfəət 60,00, marja 60%, əlavə qiymət isə 150%-dir.</p>
<x-calculator-example :tool="$tool" />

<h2>Marja, yoxsa əlavə qiymət?</h2>
<p>Eyni qiymət üçün marja həmişə əlavə qiymətdən aşağı olur. 50% əlavə qiymət cəmi 33,33% marja edir, buna görə qiymət hədəfinin hansını nəzərdə tutduğunu dəqiq bilin.</p>

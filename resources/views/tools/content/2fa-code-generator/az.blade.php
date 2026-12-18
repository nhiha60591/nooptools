{{-- 2fa-code-generator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Gizli açardan 2FA kodunu alın</h2>
<p>İki faktorlu autentifikasiya (2FA) hər 30 saniyədən bir dəyişən 6 rəqəmli kod tələb edir. Autentifikator tətbiqləri bu kodu gizli açardan yaradır, bu alət də eyni şəkildə işləyir. Açarı yapışdırın, cari kod və növbəti koda qədər geri sayım görünəcək.</p>
<p>Hər şey brauzerinizdə işləyir. Gizli açarınız heç vaxt serverlərimizə göndərilmir və saxlanmır.</p>

<h2>Necə istifadə etməli</h2>
<ol>
    <li>Qurduğunuz saytdan və ya ehtiyat nüsxənizdən 2FA gizli açarını kopyalayın.</li>
    <li>Onu solda yapışdırın. Həmçinin <code>otpauth://</code> linkini və ya hər sətirdə bir olmaqla bir neçə açarı yapışdıra bilərsiniz.</li>
    <li>Geri sayım bitməmiş kodu kopyalayın. Yeni kod avtomatik görünür.</li>
    <li><strong>Rəqəmlər</strong>, <strong>Dövr (saniyə)</strong> və ya <strong>Alqoritm</strong> seçimlərini yalnız sayt qeyri-standart parametrlər tələb etdikdə dəyişin.</li>
</ol>

<h2>Nəyi yapışdıra bilərsiniz</h2>
<table>
    <thead>
        <tr><th>Giriş</th><th>Nümunə</th></tr>
    </thead>
    <tbody>
        <tr><td>Gizli açar</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Boşluqlu gizli açar</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>QR koddan alınan otpauth:// linki</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> linkinin içindəki rəqəm sayı və ya dövr kimi parametrlər seçimlərdən üstündür.</p>

<h2>2FA kodları necə işləyir</h2>
<p>Kodlar Google Authenticator, Microsoft Authenticator, Authy və əksər saytların istifadə etdiyi TOTP standartına (RFC 6238) əsaslanır.</p>
<ol>
    <li>Gizli açar Base32-dən sizinlə saytın ortaq bildiyi baytlara çevrilir.</li>
    <li>Cari vaxt 30 saniyəlik addımlara bölünür, beləliklə hamı eyni addım nömrəsini alır.</li>
    <li>Addım nömrəsinin gizli açarla alınmış HMAC-SHA1 dəyəri 6 rəqəmli ədədə qədər qısaldılır.</li>
    <li>Sayt da eyni hesablamanı aparır. Rəqəmlər üst-üstə düşərsə, hesaba daxil olursunuz.</li>
</ol>
<p>Yalnız vaxt və gizli açar lazım olduğu üçün kodlar oflayn da işləyir. Yalnız cihazınızın saatı düzgün olmalıdır.</p>

<h2>Gizli açarınızı qoruyun</h2>
<ul>
    <li>2FA gizli açarı parol qədər həssasdır. Onu əldə edən hər kəs sizin kodlarınızı yarada bilər.</li>
    <li>Ehtiyat nüsxələri parol meneceri və ya şifrələnmiş qeyddə saxlayın, heç vaxt açıq e-poçtda və ya çatda göndərməyin.</li>
    <li>Gizli açarları yalnız bu alət kimi brauzerdə işləyən alətlərə yapışdırın.</li>
</ul>

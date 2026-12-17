{{-- css-validator page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>CSS-də xətaları yoxlayın</h2>
<p>Xassə adında və ya yanlış dəyərdə yazı səhvi brauzerin həmin sətri səssizcə atlamasına səbəb olur. Bu yoxlayıcı hər problemi sətir nömrəsi ilə sadalayır ki, onu istehsala çatmadan düzəldə biləsiniz.</p>

<h2>CSS yoxlayıcısı nəyi yoxlayır?</h2>
<ul>
    <li>Naməlum xassələr, məsələn, <code>color</code> əvəzinə <code>colr</code>.</li>
    <li>Yanlış dəyərlər, məsələn, <code>width: 10 px</code> və ya <code>margin</code> üçün həddindən artıq dəyər.</li>
    <li>Yanlış seçicilər və seçicisi olmayan qaydalar.</li>
    <li>Çatışmayan və ya artıq mötərizələr, həmçinin naməlum at-qaydalar.</li>
    <li>Müasir CSS: xüsusi xassələr, iç-içə yazılış, <code>@layer</code>, <code>@container</code> və digərləri.</li>
</ul>

<h2>CSS-i necə yoxlamaq olar</h2>
<ol>
    <li>Üslub faylınızı Giriş bölməsinə yapışdırın və ya <code>.css</code> faylını açın.</li>
    <li>Hesabatı oxuyun: hər problem öz sətir nömrəsi ilə göstərilir.</li>
    <li>Sətirləri redaktorunuzda düzəldin və təsdiq üçün yenidən yapışdırın.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

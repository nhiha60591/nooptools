{{-- binary-to-text page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>İkilik və ASCII kodlarını mətnə çevirin</h2>
<p>Kompüterlər mətni rəqəmlər şəklində saxlayır. Bu alət həmin rəqəmləri yenidən oxunaqlı mətnə çevirir, yaxud mətni tapmacalar, dərslər və səhvlərin axtarışı üçün ikilik, hex, oktal və ya onluq kodlara çevirir.</p>

<h2>Bu çeviricidə nə edə bilərsiniz?</h2>
<ul>
    <li><code>01001000 01101001</code> kimi ikilik kodları mətnə çevirin.</li>
    <li><code>72 101 108 108 111</code> kimi ASCII kodlarını sözlərə çevirin.</li>
    <li>Mətni ikilik, hex, oktal və ya onluq formada kodlaşdırın.</li>
    <li>Baytları boşluqla, vergüllə və ya heç bir ayırıcı olmadan yapışdırın.</li>
    <li>İstənilən dildə və emoji ilə işləyin: baytlar UTF-8 kimi oxunur.</li>
</ul>

<h2>İkilik kodları mətnə necə çevirmək olar</h2>
<ol>
    <li>Kodları Giriş bölməsinə yapışdırın.</li>
    <li>Formatı seçin: Binary, Hex, Decimal və ya Octal.</li>
    <li>Mətni yenidən kodlara çevirmək üçün Dəyiş (Swap) düyməsindən istifadə edin.</li>
</ol>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

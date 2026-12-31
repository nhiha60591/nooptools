{{-- html-entities page content (az). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kodu və simvolları HTML-də təhlükəsiz göstərin</h2>
<p>Bu alətdən bloq yazısına kod nümunəsi əlavə etmək və ya <code>&amp;amp;</code> və <code>&amp;#39;</code> kimi kodlarla dolu mətni təmizləmək üçün istifadə edin.</p>

<h2>Nümunə</h2>
<x-tool-example :tool="$tool" />

<h2>Ən çox işlənən entity-lər</h2>
<table>
    <thead>
        <tr><th>Simvol</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Sıxışdırılmayan boşluq</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Aksentli hərfləri kodlaşdırmaq lazımdır?</h2>
<p>Adi səhifədə lazım deyil. Səhifə UTF-8 ilə saxlanılıbsa, é kimi hərflər olduğu kimi düzgün görünür. Onları yalnız köhnə sistemlər və ya hərfləri pozan e-poçtlar üçün kodlaşdırın.</p>

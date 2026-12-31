{{-- html-entities page content (tr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kodları ve sembolleri HTML'de güvenle gösterin</h2>
<p>Bu aracı bir blog yazısına kod örneği eklemek veya <code>&amp;amp;</code> ve <code>&amp;#39;</code> gibi kodlarla dolu metinleri temizlemek için kullanın.</p>

<h2>Örnek</h2>
<x-tool-example :tool="$tool" />

<h2>Yaygın varlıklar</h2>
<table>
    <thead>
        <tr><th>Karakter</th><th>Varlık</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Bölünemez boşluk</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Aksanlı harfleri kodlamak gerekir mi?</h2>
<p>Normal bir sayfada gerekmez. Sayfa UTF-8 olarak kaydedilmişse é gibi harfler olduğu gibi doğru görünür. Bunları yalnızca harfleri bozan eski sistemler veya e-postalar için kodlayın.</p>

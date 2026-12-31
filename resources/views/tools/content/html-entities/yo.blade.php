{{-- html-entities page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe àfihàn koodu àti àmì ní HTML lọ́nà tó láàbò</h2>
<p>Lo irinṣẹ́ yìí láti fi àpẹẹrẹ koodu sínú àtẹ̀jáde bulọọgi, tàbí láti fọ ọ̀rọ̀ tó kún fún àwọn koodu bíi <code>&amp;amp;</code> àti <code>&amp;#39;</code> mọ́.</p>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

<h2>Àwọn entity tí a sábà máa ń lò</h2>
<table>
    <thead>
        <tr><th>Àmì</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Àlàfo tí kì í já sí ìlà tuntun</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Ṣé o nílò láti fi koodu sí àwọn àmì ohùn?</h2>
<p>Rárá, kì í ṣe lórí ojú-ìwé tó wọ́pọ̀. Tí a bá fi pamọ́ gẹ́gẹ́ bí UTF-8, àwọn lẹ́tà bíi é yóò hàn dáadáa bí wọ́n ṣe wà. Fi koodu sí wọn nìkan fún àwọn ètò àtijọ́ tàbí àwọn ímèlì tó ń bà wọ́n jẹ́.</p>

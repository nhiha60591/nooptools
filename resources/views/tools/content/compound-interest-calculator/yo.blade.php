{{-- compound-interest-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Wo bí owó rẹ ṣe ń dàgbà</h2>
<p>Tẹ owó ìbẹ̀rẹ̀, iye tí o ń fi kún un lóṣooṣù, iye èlé àti iye ọdún tí o máa fi pamọ́. Wàá rí owó ìkẹyìn, iye tí ó jẹ́ èlé àti ìwọ̀n èlé ọdọọdún tó gbéṣẹ́ fún irú ìsọdipúpọ̀ èlé tí o yàn.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ <strong>Owó ìbẹ̀rẹ̀</strong> àti <strong>Owó oṣooṣù tí a ń fi kún un</strong>.</li>
    <li>Tẹ <strong>Iye èlé ọdọọdún</strong> àti iye <strong>Ọdún</strong>.</li>
    <li>Lábẹ́ <strong>Ètò</strong>, yan ìgbà mélòó ni a ń fi èlé kún owó.</li>
    <li>Ka èsì náà. Ó máa ń yí padà bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Ìlànà ìṣirò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà ìṣirò</th></tr>
    </thead>
    <tbody>
        <tr><td>Ìdàgbà oṣooṣù (g)</td><td>(1 + èlé ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Owó ìkẹyìn</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Ìwọ̀n èlé ọdọọdún tó gbéṣẹ́</td><td>(1 + èlé ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Èlé tí a jèrè</td><td>owó ìkẹyìn − P − C × n</td></tr>
    </tbody>
</table>
<p>P ni owó ìbẹ̀rẹ̀, C ni owó oṣooṣù tí a ń fi kún un, n ni iye oṣù, k sì ni iye ìgbà tí a ń fi èlé kún owó lọ́dún kan (1, 4, 12 tàbí 365).</p>

<h2>Àpẹẹrẹ ìṣirò</h2>
<p>Bí o bá bẹ̀rẹ̀ pẹ̀lú 10,000.00 tí o sì ń fi 200.00 kún un lóṣooṣù pẹ̀lú èlé 7% tí a ń fi kún lóṣooṣù, wàá ní 54,713.58 lẹ́yìn ọdún 10. O fi 34,000.00 sínú rẹ̀, nítorí náà 20,713.58 jẹ́ èlé.</p>
<x-calculator-example :tool="$tool" />

<h2>Àkókò ni ó ń ṣe iṣẹ́ ńlá náà</h2>
<p>Èlé náà ń mú èlé wá, nítorí náà ìdàgbà túbọ̀ ń yára bí o ṣe ń dúró pẹ́ sí i. Pẹ̀lú àwọn iye tó wà lókè, ọdún 20 dípò 10 máa ń fi ju ìlọ́po méjì èsì náà lọ, bó tilẹ̀ jẹ́ pé 24,000.00 péré ni o fi kún un. Bíbẹ̀rẹ̀ ní kùtùkùtù ṣe pàtàkì ju iye ìgbà tí a ń fi èlé kún owó lọ.</p>

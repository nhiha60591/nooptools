{{-- mortgage-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Owó ìdókòwò ilé rẹ ní kíkún lóṣooṣù</h2>
<p>Owó ìsanwó mọ́gèjì ju awin fúnra rẹ̀ lọ. Tẹ iye owó ilé, owó ìbẹ̀rẹ̀ tí o san, iye èlé àti àkókò awin, lẹ́yìn náà fi owó orí ohun-ìní, ìdánilójú ilé àti owó HOA kún un láti rí iye tí ìwọ yóò san gan-an lóṣooṣù.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ <strong>Iye owó ilé</strong> àti <strong>Owó ìbẹ̀rẹ̀ tí a san</strong> gẹ́gẹ́ bí ìpín ọgọ́rùn-ún rẹ̀.</li>
    <li>Tẹ <strong>Iye èlé ọdọọdún</strong> àti <strong>Àkókò awin</strong> ní ọdún.</li>
    <li>Tẹ <strong>Owó orí ohun-ìní</strong> àti <strong>Ìdánilójú ilé</strong> lọ́dọọdún, àti <strong>Owó HOA</strong> lóṣooṣù tí ó bá wà. Fi wọ́n sí 0 láti rí owó orí àti èlé nìkan.</li>
    <li>Ka èsì náà. Ó ń yípadà bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Ìlànà ìṣirò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà ìṣirò</th></tr>
    </thead>
    <tbody>
        <tr><td>Iye awin (P)</td><td>iye owó ilé − owó ìbẹ̀rẹ̀ tí a san</td></tr>
        <tr><td>Owó orí àti èlé</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Owó ìsanwó oṣooṣù</td><td>owó orí àti èlé + (owó orí ohun-ìní + ìdánilójú ilé) ÷ 12 + HOA</td></tr>
        <tr><td>Àpapọ̀ èlé</td><td>owó orí àti èlé × n − P</td></tr>
    </tbody>
</table>
<p>r ni iye èlé oṣooṣù (iye èlé ọdọọdún ÷ 12) àti n ni iye ìsanwó oṣooṣù (ọdún × 12).</p>

<h2>Àpẹẹrẹ ìṣirò</h2>
<p>Ilé tí ó jẹ́ 400,000.00 pẹ̀lú 20% owó ìbẹ̀rẹ̀ yóò fi awin 320,000.00 sílẹ̀. Ní èlé 6.5% fún ọdún 30, owó orí àti èlé jẹ́ 2,022.62 lóṣooṣù. Pẹ̀lú owó orí ohun-ìní 4,800.00 àti ìdánilójú ilé 1,500.00 lọ́dọọdún, ìsanwó kíkún jẹ́ 2,547.62.</p>
<x-calculator-example :tool="$tool" />

<h2>Kí o tó béèrè fún awin</h2>
<ul>
    <li><strong>PMI.</strong> Bí owó ìbẹ̀rẹ̀ rẹ bá dín ní 20%, àwọn olùlọ́wọ́ awin máa ń fi private mortgage insurance kún un. Fi owó rẹ̀ lọ́dọọdún kún ibi ìdánilójú ilé.</li>
    <li><strong>Owó ìparí àdéhùn.</strong> Owó tí a ń san nígbà ìfọwọ́sí jẹ́ 2–5% awin ní ìwọ̀n, kò sì sí nínú ìsanwó oṣooṣù.</li>
    <li><strong>Àkókò.</strong> Awin ọdún 15 ní ìsanwó tí ó ga ju ti ọdún 30 lọ, ṣùgbọ́n èlé àpapọ̀ rẹ̀ kéré púpọ̀.</li>
</ul>

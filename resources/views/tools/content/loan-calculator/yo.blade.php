{{-- loan-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ohun tí awin ń náni gan-an</h2>
<p>Tẹ iye tí o yá, ìdíwọ̀n èlé ọdọọdún àti bí àkókò tí o ní láti san án padà ṣe gùn tó. Wàá rí owó oṣooṣù, àpapọ̀ èlé, àpapọ̀ owó tí o máa san àti ìgbà tí awin náà máa parí. Fi àfikún ìsanwó oṣooṣù kún un kí o lè rí bí o ṣe máa parí tètè tó àti iye èlé tí o máa dín kù.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ <strong>Iye awin</strong>.</li>
    <li>Tẹ <strong>Ìdíwọ̀n èlé ọdọọdún</strong> láti inú ìfilọ́lẹ̀ awin rẹ.</li>
    <li>Lábẹ́ <strong>Ètò</strong>, yan bóyá àkókò náà jẹ́ ọdún tàbí oṣù, lẹ́yìn náà tẹ <strong>Àkókò awin</strong>.</li>
    <li>Tí o bá fẹ́, tẹ <strong>Àfikún ìsanwó oṣooṣù</strong>.</li>
    <li>Ka èsì náà. Ó ń yí padà bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Ìlànà ìṣirò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà</th></tr>
    </thead>
    <tbody>
        <tr><td>Ìdíwọ̀n oṣooṣù (r)</td><td>ìdíwọ̀n ọdọọdún ÷ 12</td></tr>
        <tr><td>Owó oṣooṣù</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Àpapọ̀ owó tí a san</td><td>owó oṣooṣù × n</td></tr>
        <tr><td>Àpapọ̀ èlé</td><td>àpapọ̀ owó tí a san − P</td></tr>
    </tbody>
</table>
<p>P ni iye awin, n sì ni iye ìsanwó oṣooṣù. Tí àfikún ìsanwó bá wà, a máa san awin náà oṣù dé oṣù: a máa ṣírò èlé oṣù kọ̀ọ̀kan lórí ìyókù owó tí kò tíì san, ìyókù ìsanwó náà sì máa dín ìyókù awin kù.</p>

<h2>Àpẹẹrẹ ìṣirò</h2>
<p>Awin 20,000.00 ní 6.5% lọ́dún fún ọdún 5 ní owó oṣooṣù 391.32. Nínú ìsanwó 60, wàá san 23,479.38, èyí tí 3,479.38 jẹ́ èlé.</p>
<x-calculator-example :tool="$tool" />

<h2>Ọ̀nà láti san èlé díẹ̀</h2>
<ul>
    <li><strong>San àfikún lóṣooṣù.</strong> Nínú àpẹẹrẹ òkè yìí, àfikún 100.00 lóṣooṣù máa parí awin náà oṣù 13 ṣáájú, á sì dín èlé 823.87 kù.</li>
    <li><strong>Yan àkókò tí ó kúrú.</strong> Owó oṣooṣù á ga jù, ṣùgbọ́n èlé kò ní àkókò tó pọ̀ láti kó jọ.</li>
    <li><strong>Fi ìdíwọ̀n èlé wé ara wọn.</strong> Ààbọ̀ ìdá kan péré ń ṣe ìyàtọ̀ gidi lórí awin tó tóbi tàbí tó gùn.</li>
</ul>
<p>Béèrè lọ́wọ́ olùyáwó rẹ pé àfikún ìsanwó ń lọ sí iye awin gan-an àti pé kò sí owó ìtánràn fún ìsanwó ní kùtùkùtù.</p>

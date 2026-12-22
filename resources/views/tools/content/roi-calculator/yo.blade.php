{{-- roi-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣé ó tọ́ sí i?</h2>
<p>Ìpadàbọ̀ owó ìdókòwò (ROI) fi hàn iye tí ìdókòwò kan mú wá ní ìfiwéra pẹ̀lú ohun tí ó ná. Tẹ iye tí o fi sí i àti iye tí o gbà padà kí o lè rí ère, ROI àti ìlọ́po owó. Fi iye àkókò tí o fi dúró kún un kí o lè rí ROI ọdọọdún, kí o lè fi àwọn ìdókòwò tí àkókò wọn yàtọ̀ síra wé ara wọn.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ <strong>Iye owó tí a fi dókòwò</strong> sii, pẹ̀lú àwọn owó ìdásílẹ̀ tàbí owó iṣẹ́.</li>
    <li>Tẹ <strong>Iye owó tí a gbà padà</strong> sii: owó tí a tà á tàbí iye rẹ̀ lọ́wọ́lọ́wọ́, àti èyíkéyìí owó ọ̀yà tí ó san.</li>
    <li>Tí o bá fẹ́, tẹ <strong>Iye ọdún tí a fi dúró</strong> sii.</li>
    <li>Ka èsì náà. Ó máa ń yí padà bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Àwọn ìlànà ìṣirò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà ìṣirò</th></tr>
    </thead>
    <tbody>
        <tr><td>Ère</td><td>owó tí a gbà padà − owó tí a fi dókòwò</td></tr>
        <tr><td>ROI</td><td>(owó tí a gbà padà − owó tí a fi dókòwò) ÷ owó tí a fi dókòwò</td></tr>
        <tr><td>ROI ọdọọdún</td><td>(owó tí a gbà padà ÷ owó tí a fi dókòwò)<sup>1 ÷ ọdún</sup> − 1</td></tr>
        <tr><td>Ìlọ́po owó</td><td>owó tí a gbà padà ÷ owó tí a fi dókòwò</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ ìṣirò</h2>
<p>O fi 10,000.00 dókòwò, o sì gba 15,000.00 padà lẹ́yìn ọdún mẹ́ta. Ère náà jẹ́ 5,000.00, ROI jẹ́ 50%, èyí tí ó jẹ́ 14.47% lọ́dún ní ROI ọdọọdún.</p>
<x-calculator-example :tool="$tool" />

<h2>Ìdí tí ROI ọdọọdún fi ṣe pàtàkì</h2>
<p>Ìpadàbọ̀ 50% dàbí ẹni pé ó dára ju 30% lọ, ṣùgbọ́n kì í ṣe bẹ́ẹ̀ tí ó bá gba ọdún mẹ́wàá dípò ọdún méjì. ROI ọdọọdún fi àwọn méjèèjì sí orí òṣùwọ̀n ọdún kan náà: 50% ní ọdún mẹ́wàá jẹ́ nǹkan bí 4.1% lọ́dún, nígbà tí 30% ní ọdún méjì jẹ́ nǹkan bí 14% lọ́dún.</p>

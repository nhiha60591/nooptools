{{-- color-converter page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Yí àwọ̀ padà láàárín HEX, RGB, HSL àti OKLCH</h2>
<p>Lẹ àwọ̀ kan ní ọnà kankan nínú àwọn ọ̀nà CSS tí a mọ̀ jùlọ, kí o sì rí i ní gbogbo àwọn yòókù, pẹ̀lú àpẹẹrẹ àwọ̀ láti ṣàyẹ̀wò rẹ̀. Ó wúlò nígbà tí fáìlì ìṣàpẹẹrẹ, ìwé ìtọ́sọ́nà ẹ̀dá rẹ àti CSS rẹ gbogbo ń lo oríṣiríṣi ọ̀nà.</p>

<h2>Kí lo lè ṣe pẹ̀lú olùyípadà àwọ̀ yìí?</h2>
<ul>
    <li>Tẹ HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL tàbí OKLCH.</li>
    <li>Pa ìhàn gbangba (transparency) mọ́: àwọn àwọ̀ tí ó ní alpha, bíi <code>#3b82f680</code>, ń pa á mọ́ ní gbogbo ọ̀nà.</li>
    <li>Daakọ èsì gẹ́gẹ́ bí ìkọ̀wé àwọ̀ CSS ìgbàlódé.</li>
</ul>

<h2>Bí a ṣe ń yí àwọ̀ padà</h2>
<ol>
    <li>Lẹ àwọ̀ kan sínú páànù Ìtẹ̀sí (Input).</li>
    <li>Ṣàyẹ̀wò àpẹẹrẹ àwọ̀ náà, lẹ́yìn náà daakọ ọ̀nà tí o nílò láti páànù Èsì (Output).</li>
</ol>

<h2>Ọ̀nà àwọ̀ wo ni mo yẹ kí n lò?</h2>
<table>
    <thead><tr><th>Ọ̀nà</th><th>Ó dára fún</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Ọ̀nà tí ó kúrú jùlọ, tí a ń lò níbi gbogbo</td></tr>
        <tr><td>RGB</td><td>Láti máa ṣiṣẹ́ pẹ̀lú àwọn ikanni pupa, ewé àti búlúù taara</td></tr>
        <tr><td>HSL</td><td>Láti sọ àwọ̀ di fẹ́ẹ́rẹ́, dúdú tàbí kí ó kéré ní ìmọ́lẹ̀ pẹ̀lú ọwọ́ ara rẹ</td></tr>
        <tr><td>OKLCH</td><td>Àwọn àwòrán àwọ̀ tí ìgbésẹ̀ ìmọ́lẹ̀ dọ́gba dàbí dọ́gba lójú ènìyàn</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

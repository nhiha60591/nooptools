{{-- profit-margin-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Margin, markup àti owó títà ní ibi kan</h2>
<p>Tẹ iye tí ohun kan fi ná ọ àti iye tí o tà á fún láti rí èrè, margin àti markup rẹ. Tàbí bẹ̀rẹ̀ láti margin tàbí markup tí o fẹ́ láti wá owó títà tó tọ́.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Lábẹ́ <strong>Settings</strong>, yan <strong>Mode</strong>.</li>
    <li>Tẹ <strong>Owó ìdókòwò</strong> ohun náà sí i.</li>
    <li>Tẹ <strong>Owó títà</strong>, <strong>Margin tí o fẹ́</strong> tàbí <strong>Markup tí o fẹ́</strong>, gẹ́gẹ́ bí mode tí o yàn.</li>
    <li>Ka èsì náà. Ó máa ń ṣe àtúnṣe bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Àwọn ìlànà ìṣírò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà ìṣírò</th></tr>
    </thead>
    <tbody>
        <tr><td>Èrè</td><td>owó títà − owó ìdókòwò</td></tr>
        <tr><td>Margin</td><td>(owó títà − owó ìdókòwò) ÷ owó títà</td></tr>
        <tr><td>Markup</td><td>(owó títà − owó ìdókòwò) ÷ owó ìdókòwò</td></tr>
        <tr><td>Owó títà láti margin</td><td>owó ìdókòwò ÷ (1 − margin)</td></tr>
        <tr><td>Owó títà láti markup</td><td>owó ìdókòwò × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ ìṣírò</h2>
<p>Ohun kan ná 40.00, wọ́n sì tà á ní 100.00. Èrè náà jẹ́ 60.00, ìyẹn margin 60% àti markup 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Margin tàbí markup?</h2>
<p>Margin máa ń kéré ju markup lọ fún owó títà kan náà. Markup 50% jẹ́ margin 33.33% péré, nítorí náà rí i dájú pé o mọ èwo ni ibi-àfojúsùn owó títà náà túmọ̀ sí.</p>

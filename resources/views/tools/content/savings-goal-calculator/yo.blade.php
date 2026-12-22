{{-- savings-goal-calculator page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Sọ ibi-àfojúsùn di ètò oṣooṣù</h2>
<p>Ì báà jẹ́ owó ìdókòwò ilé, ọkọ̀ tàbí owó pàjáwìrì, tẹ iye tí o nílò, ohun tí o ti fi pamọ́ tẹ́lẹ̀, ìwọ̀n èlé àti ìgbà tí o nílò owó náà. Wàá rí iye tí o gbọdọ̀ yà sọ́tọ̀ lóṣooṣù láti dé ibẹ̀.</p>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Tẹ <strong>Ibi-àfojúsùn ìfowópamọ́</strong> rẹ àti <strong>Owó ìfowópamọ́ lọ́wọ́lọ́wọ́</strong> rẹ.</li>
    <li>Tẹ <strong>Ìwọ̀n èlé ọdọọdún</strong> tí owó ìfowópamọ́ rẹ ń mú wá. Lo 0% tí ó bá jẹ́ owó àpò.</li>
    <li>Tẹ <strong>Ọdún mélòó láti dé ibi-àfojúsùn</strong>.</li>
    <li>Ka owó oṣooṣù tí o gbọdọ̀ fi sílẹ̀. Ó máa ń ṣe àtúnṣe bí o ṣe ń tẹ̀ ẹ́.</li>
</ol>

<h2>Ìlànà ìṣirò</h2>
<table>
    <thead>
        <tr><th>Èsì</th><th>Ìlànà ìṣirò</th></tr>
    </thead>
    <tbody>
        <tr><td>Ìdàgbàsókè oṣooṣù (g)</td><td>1 + ìwọ̀n èlé ÷ 12</td></tr>
        <tr><td>Ohun tí a ṣì nílò</td><td>ibi-àfojúsùn − owó ìfowópamọ́ lọ́wọ́lọ́wọ́ × g<sup>n</sup></td></tr>
        <tr><td>Owó oṣooṣù</td><td>ohun tí a ṣì nílò × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n ni iye oṣù. Tí kò bá sí èlé, owó oṣooṣù jẹ́ ohun tí a ṣì nílò ÷ n lásán.</p>

<h2>Àpẹẹrẹ ìṣirò</h2>
<p>Láti dé 50,000.00 láàrín ọdún 5 pẹ̀lú 5,000.00 tí a ti fi pamọ́ ní èlé 4%, o gbọdọ̀ fi 662.08 sílẹ̀ lóṣooṣù. O fi 39,724.61 sílẹ̀, èlé sì fi 5,275.39 kún un.</p>
<x-calculator-example :tool="$tool" />

<h2>Ṣe é kó dúró</h2>
<ul>
    <li><strong>Jẹ́ kó máa ṣẹlẹ̀ fúnra rẹ̀.</strong> Ṣètò ìgbékalẹ̀ owó àdánidá ní ọjọ́ owó oṣù kí a tó fi owó pamọ́ kí o tó lè ná an.</li>
    <li><strong>Fún un ní àkókò sí i.</strong> Ọdún kan àfikún máa ń dín owó oṣooṣù kù, ó sì jẹ́ kí èlé ṣe iṣẹ́ púpọ̀ sí i.</li>
    <li><strong>Tún ṣàyẹ̀wò.</strong> Nígbà tí ìwọ̀n èlé tàbí owó ìfowópamọ́ rẹ bá yí padà, tẹ àwọn nọ́mbà tuntun kí ètò náà lè máa lọ déédéé.</li>
</ul>

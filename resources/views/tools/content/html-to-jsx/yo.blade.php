{{-- html-to-jsx page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Yí HTML padà sí JSX fún React</h2>
<p>Dída àmì (markup) láti àwòṣe kan, irinṣẹ́ àpẹẹrẹ tàbíojú-ìwé àtijọ́ sínú ẹ̀yà React túmọ̀ sí pé o ní láti tún ọ̀pọ̀lọpọ̀ àwọn àmì (attributes) ṣe pẹ̀lú ọwọ́. Fi HTML sí ibí, o sì máa rí JSX tí o lè fi tаara sínú ẹ̀yà rẹ.</p>

<h2>Kí ni o lè ṣe pẹ̀lú rẹ̀?</h2>
<ul>
    <li>Yí orúkọ àwọn àmì padà: <code>class</code> sí <code>className</code>, <code>for</code> sí <code>htmlFor</code>, <code>tabindex</code> sí <code>tabIndex</code> àti àwọn mìíràn.</li>
    <li>Yí àwọn style inú ìlà padà sí àwọn ohun-èlò style.</li>
    <li>Pa àwọn tag òfo bí <code>&lt;img /&gt;</code> àti <code>&lt;input /&gt;</code> dé ara wọn.</li>
    <li>Fi àwọn elément gbòǹgbò púpọ̀ sínú fragment kan, tàbí sínú ẹ̀yà kíkún kan.</li>
</ul>

<h2>Bí a ṣe ń lò ó</h2>
<ol>
    <li>Fi HTML sínú páànù Ìtẹ̀sí (Input).</li>
    <li>Tan Fi sínú ẹ̀yà (Wrap in component) bí o bá fẹ́ ẹ̀yà tí a ti ṣetán.</li>
    <li>Daakọ JSX náà sínú iṣẹ́ àkànṣe rẹ.</li>
</ol>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

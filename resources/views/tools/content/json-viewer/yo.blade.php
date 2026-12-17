{{-- json-viewer page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣàwárí JSON gẹ́gẹ́ bí igi</h2>
<p>Àwọn ìdáhùn API tó gùn àti àwọn fáìlì ìṣètò ṣòro láti kà gẹ́gẹ́ bí ọ̀rọ̀ aise. Lẹ́ wọn mọ́ ibí yìí kí o sì ṣe àyẹ̀wò dátà náà gẹ́gẹ́ bí igi: ṣí àwọn apá tí o nílò nìkan, wá kọ́kọ́rọ́ tàbí iye kan, kí o sì daakọ ọ̀nà gangan sí pápá èyíkéyìí.</p>

<h2>Kí ni o lè ṣe pẹ̀lú ohun èlò JSON viewer yìí?</h2>
<ul>
    <li>Ṣí àti pa àwọn object àti array, tàbí ṣí gbogbo wọn sílẹ̀ tàbí pa wọ́n pọ̀ ní ẹ̀ẹ̀kan.</li>
    <li>Wo iye nǹkan tí object àti array kọ̀ọ̀kan ní, bí <code>{4}</code> tàbí <code>[3]</code>.</li>
    <li>Wá àwọn kọ́kọ́rọ́ àti iye. Àwọn ìbámu máa ń hàn ní àmì àti igi náà á ṣí láti fi wọ́n hàn.</li>
    <li>Tẹ ìlà kan láti gba ọ̀nà rẹ̀, bí <code>$.employees.employee[0].firstName</code>, tí o lè lò nínú kóòdù.</li>
    <li>Ṣí àwọn ọ̀nà asopọ̀ inú iye string pẹ̀lú títẹ̀ kan.</li>
    <li>Daakọ tàbí gba JSON tí a ti ṣe ìṣètò rẹ̀ sílẹ̀, pẹ̀lú àwọn kọ́kọ́rọ́ tí a tò lẹ́sẹẹsẹ bí o bá fẹ́.</li>
</ul>

<h2>Bí a ṣe ń wo JSON</h2>
<ol>
    <li>Lẹ JSON rẹ mọ́ inú pànẹ́ẹ̀lì Input, tàbí tẹ Open file.</li>
    <li>Ṣe àyẹ̀wò igi ní ọwọ́ ọ̀tún. Tẹ àwọn ọfà láti ṣí tàbí pa nóòdù kan.</li>
    <li>Tẹ nínú àpótí wíwá láti wá kọ́kọ́rọ́ tàbí iye kan.</li>
    <li>Tẹ ìlà kan, kí o sì lo Copy path láti daakọ ibi tó wà nínú ìwé náà.</li>
</ol>

<h2>Kíka igi náà</h2>
<table>
    <thead><tr><th>Ìfihàn</th><th>Ìtumọ̀</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Object kan pẹ̀lú kọ́kọ́rọ́ 3.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Array kan pẹ̀lú nǹkan 2. Àwọn nǹkan ni a ń kà láti 0.</td></tr>
        <tr><td><code>"text"</code></td><td>String kan.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Nọ́mbà kan, boolean kan àti iye òfo kan.</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

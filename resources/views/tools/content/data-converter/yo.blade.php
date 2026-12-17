{{-- data-converter page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Ṣe ìyípadà láàárín JSON, YAML, XML àti CSV</h2>
<p>Gbé dátà láàárín àwọn ọ̀nà kíkà (format) láìkọ script kankan. Yí ìdáhùn API JSON padà sí YAML fún fáìlì ìṣètò (config), tàbí yí ìjáde CSV padà sí JSON fún ohun èlò rẹ, tàbí yí ìfúnni XML padà sí JSON tí o lè lò.</p>

<h2>Kí ni o lè ṣe pẹ̀lú ẹ̀rọ ìyípadà yìí?</h2>
<ul>
    <li>Ṣe ìyípadà ní ọ̀nà èyíkéyìí láàárín JSON, YAML, XML àti CSV.</li>
    <li>Tẹ Swap láti yí ìjáde padà sí ìbáwọlé, kí o sì yí ọ̀nà ìyípadà padà.</li>
    <li>Gba nọ́ńbà àti iye otitọ/irọ́ (true/false) láti CSV àti XML gẹ́gẹ́ bí nọ́ńbà àti boolean gidi ní JSON àti YAML.</li>
    <li>Rí àṣìṣe tó yé kedere pẹ̀lú nọ́mbà ìlà nígbà tí fáìlì CSV bá bàjẹ́.</li>
    <li>Gba èsì sílẹ̀ pẹ̀lú ìfàgùn (extension) tó tọ́.</li>
</ul>

<h2>Bí a ṣe ń yí dátà padà</h2>
<ol>
    <li>Lẹ dátà rẹ mọ́ inú àyè Ìbáwọlé (Input), tàbí tẹ Open file.</li>
    <li>Yan ọ̀nà From àti ọ̀nà To.</li>
    <li>Daakọ èsì náà tàbí gbà á sílẹ̀.</li>
</ol>

<h2>Ọ̀nà wo ni mo yẹ kí n lò?</h2>
<table>
    <thead><tr><th>Ọ̀nà</th><th>Ó dára jù fún</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>APIs àti ohun èlò wẹ́ẹ̀bù</td></tr>
        <tr><td>YAML</td><td>Àwọn fáìlì ìṣètò tí èniyàn ń yípadà, bí Docker Compose, Kubernetes àti CI pipelines</td></tr>
        <tr><td>XML</td><td>APIs àtijọ́, ìfúnni (feeds) àti ìwé tí ó ní attributes</td></tr>
        <tr><td>CSV</td><td>Àwọn tábìlì fún ìwé ìṣirò bí Excel àti Google Sheets</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

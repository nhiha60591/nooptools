{{-- case-converter page content (yo). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Yí ọ̀rọ̀ padà sí àwọn ọ̀nà kíkọ orúkọ</h2>
<p>Tún orúkọ àwọn oniyípadà, ọwọ́n àti kọ́kọ́rọ́ sọ ní ìṣẹ́jú-àáyá. Lẹ ọ̀rọ̀ kan sí ìlà kọ̀ọ̀kan, kí o sì yí gbogbo wọn padà sí camelCase, snake_case, kebab-case tàbí ọ̀nà mìíràn. Olùyípadà yìí pín àwọn ọ̀rọ̀ dáadáa paápàá nínú ọ̀rọ̀ àdàpọ̀ bíi <code>getUserByID</code> tàbí <code>HTTP response</code>.</p>

<h2>Kí ni o lè ṣe pẹ̀lú olùyípadà ọ̀ràn yìí?</h2>
<ul>
    <li>Yí padà sí camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase tàbí UPPERCASE.</li>
    <li>Yí gbogbo àtòjọ padà ní ẹ̀ẹ̀kan: a máa yí ìlà kọ̀ọ̀kan padà lọ́tọ̀ọ̀tọ̀.</li>
    <li>Lo èdè èyíkéyìí, pẹ̀lú àwọn lẹ́tà tí ó ní àmì ohùn.</li>
</ul>

<h2>Bí a ṣe ń yí ọ̀ràn padà</h2>
<ol>
    <li>Lẹ ọ̀rọ̀ rẹ sí inú àpótí Input, orúkọ kan fún ìlà kọ̀ọ̀kan.</li>
    <li>Yan ọ̀nà kíkọ náà.</li>
    <li>Daakọ èsì náà.</li>
</ol>

<h2>Àwọn ọ̀nà kíkọ orúkọ ní ṣókí</h2>
<table>
    <thead><tr><th>Ọ̀nà</th><th>Àpẹẹrẹ</th><th>Wọ́pọ̀ ní</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Oniyípadà JavaScript àti Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Orúkọ kíláàsì àti component</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby àti ọwọ́n database</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, kíláàsì CSS àti orúkọ fáìlì</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Àwọn constant àti environment variable</td></tr>
    </tbody>
</table>

<h2>Àpẹẹrẹ</h2>
<x-tool-example :tool="$tool" />

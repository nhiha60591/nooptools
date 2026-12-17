{{-- case-converter page content (ha). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Badilisha tsarin sunayen rubutu</h2>
<p>Sake sanya suna wa masu canzawa, ginshiƙai da maɓalli cikin daƙiƙa. Liƙa suna ɗaya a kowane layi, sannan ka canza su duka zuwa camelCase, snake_case, kebab-case ko wani tsari. Mai canzawa yana raba kalmomi daidai ko da shigarwar ta gauraya, kamar <code>getUserByID</code> ko <code>HTTP response</code>.</p>

<h2>Me za ka iya yi da wannan mai canza haruffa?</h2>
<ul>
    <li>Canza zuwa camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase ko UPPERCASE.</li>
    <li>Canza jerin duka a lokaci guda: kowane layi ana canza shi daban.</li>
    <li>Yi amfani da kowane harshe, ciki har da haruffa masu alamar murya.</li>
</ul>

<h2>Yadda ake canza tsari</h2>
<ol>
    <li>Liƙa rubutunka a cikin akwatin Shigarwa, suna ɗaya a kowane layi.</li>
    <li>Zaɓi tsarin.</li>
    <li>Kwafi sakamakon.</li>
</ol>

<h2>Tsarin sunaye a taƙaice</h2>
<table>
    <thead><tr><th>Tsari</th><th>Misali</th><th>Ana yawan amfani da shi a</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Masu canzawa a JavaScript da Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Sunayen class da component</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby da ginshiƙan database</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, azuzuwan CSS da sunayen fayil</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Madaidaita da masu canjin muhalli</td></tr>
    </tbody>
</table>

<h2>Misali</h2>
<x-tool-example :tool="$tool" />

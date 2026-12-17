{{-- case-converter page content (hu). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Szöveg átalakítása az elnevezési formátumok között</h2>
<p>Változók, oszlopok és kulcsok átnevezése másodpercek alatt. Illessze be a neveket soronként, és alakítsa át mindet camelCase, snake_case, kebab-case vagy más formátumra. Az átalakító helyesen bontja szavakra a vegyes bemenetet is, például a <code>getUserByID</code> vagy a <code>HTTP response</code> szöveget.</p>

<h2>Mire használhatja ezt a kisbetű-nagybetű átalakítót?</h2>
<ul>
    <li>Átalakítás camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, kisbetűs vagy NAGYBETŰS formátumra.</li>
    <li>Teljes lista egyszerre történő átalakítása: minden sort külön alakít át.</li>
    <li>Bármilyen nyelv használata, beleértve az ékezetes betűket is.</li>
</ul>

<h2>Hogyan alakíthat át szöveget?</h2>
<ol>
    <li>Illessze be a szöveget a Bemenet panelbe, soronként egy névvel.</li>
    <li>Válassza ki a formátumot.</li>
    <li>Másolja ki az eredményt.</li>
</ol>

<h2>Az elnevezési formátumok röviden</h2>
<table>
    <thead><tr><th>Formátum</th><th>Példa</th><th>Gyakori helye</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>JavaScript- és Java-változók</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Osztály- és komponensnevek</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby és adatbázis-oszlopok</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL-ek, CSS-osztályok és fájlnevek</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Konstansok és környezeti változók</td></tr>
    </tbody>
</table>

<h2>Példa</h2>
<x-tool-example :tool="$tool" />

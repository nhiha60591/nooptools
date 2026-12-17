{{-- case-converter page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Претворите текст између записа имена</h2>
<p>Преименујте променљиве, колоне и кључеве за неколико секунди. Налепите једно име по реду и претворите их све у camelCase, snake_case, kebab-case или други запис. Конвертор исправно раздваја речи чак и у мешаном уносу, као што су <code>getUserByID</code> или <code>HTTP response</code>.</p>

<h2>Шта можете да радите са овим конвертором записа?</h2>
<ul>
    <li>Претворите у camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase или UPPERCASE.</li>
    <li>Претворите целу листу одједном: сваки ред се претвара засебно.</li>
    <li>Користите било који језик, укључујући слова с дијакритичким знацима.</li>
</ul>

<h2>Како претворити запис</h2>
<ol>
    <li>Налепите текст у поље Улаз, по једно име у реду.</li>
    <li>Изаберите запис.</li>
    <li>Копирајте резултат.</li>
</ol>

<h2>Записи имена на први поглед</h2>
<table>
    <thead><tr><th>Запис</th><th>Пример</th><th>Чест у</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>променљивама у JavaScript-у и Java-и</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>називима класа и компоненти</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python-у, Ruby-ју и колонама у бази података</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL-овима, CSS класама и називима фајлова</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>константама и променљивама окружења</td></tr>
    </tbody>
</table>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

{{-- case-converter page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Перетворення регістру назв</h2>
<p>Перейменовуйте змінні, стовпці та ключі за лічені секунди. Вставте по одній назві в кожен рядок і перетворіть їх усі на camelCase, snake_case, kebab-case або інший регістр. Конвертер правильно розбиває слова навіть у змішаному вводі, наприклад <code>getUserByID</code> або <code>HTTP response</code>.</p>

<h2>Що можна зробити за допомогою цього конвертера регістру?</h2>
<ul>
    <li>Перетворювати на camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, lowercase або UPPERCASE.</li>
    <li>Перетворювати відразу весь список: кожен рядок обробляється окремо.</li>
    <li>Використовувати будь-яку мову, зокрема літери з diacritичними знаками.</li>
</ul>

<h2>Як перетворити регістр</h2>
<ol>
    <li>Вставте текст у панель Input, по одній назві в рядок.</li>
    <li>Виберіть регістр.</li>
    <li>Скопіюйте результат.</li>
</ol>

<h2>Огляд регістрів назв</h2>
<table>
    <thead><tr><th>Регістр</th><th>Приклад</th><th>Поширено в</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Змінні в JavaScript і Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Назви класів і компонентів</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby і стовпці баз даних</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS-класи та назви файлів</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Константи та змінні середовища</td></tr>
    </tbody>
</table>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />

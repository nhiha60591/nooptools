{{-- case-converter page content (ru). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Преобразование текста между стилями именования</h2>
<p>Переименовывайте переменные, столбцы и ключи за считаные секунды. Вставьте по одному имени на строку и преобразуйте их все в camelCase, snake_case, kebab-case или другой регистр. Конвертер правильно разделяет слова даже в смешанном вводе, например <code>getUserByID</code> или <code>HTTP response</code>.</p>

<h2>Что умеет этот конвертер регистра?</h2>
<ul>
    <li>Преобразует в camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, нижний или ВЕРХНИЙ регистр.</li>
    <li>Обрабатывает весь список сразу: каждая строка преобразуется отдельно.</li>
    <li>Работает с любым языком, включая буквы с диакритикой.</li>
</ul>

<h2>Как изменить регистр</h2>
<ol>
    <li>Вставьте текст в поле ввода, по одному имени на строку.</li>
    <li>Выберите регистр.</li>
    <li>Скопируйте результат.</li>
</ol>

<h2>Стили именования вкратце</h2>
<table>
    <thead><tr><th>Стиль</th><th>Пример</th><th>Где используется</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Переменные в JavaScript и Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Имена классов и компонентов</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby и столбцы баз данных</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, CSS-классы и имена файлов</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Константы и переменные окружения</td></tr>
    </tbody>
</table>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

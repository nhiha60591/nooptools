{{-- case-converter page content (bg). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертиране на текст между именувани регистри</h2>
<p>Преименувайте променливи, колони и ключове за секунди. Поставете по едно име на ред и ги конвертирайте всички в camelCase, snake_case, kebab-case или друг регистър. Конверторът разделя думите правилно дори при смесен вход като <code>getUserByID</code> или <code>HTTP response</code>.</p>

<h2>Какво можете да правите с този конвертор на регистър?</h2>
<ul>
    <li>Конвертирайте в camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Title Case, Sentence case, малки букви или ГЛАВНИ БУКВИ.</li>
    <li>Конвертирайте целия списък наведнъж: всеки ред се конвертира отделно.</li>
    <li>Използвайте всякакъв език, включително букви с диакритика.</li>
</ul>

<h2>Как да конвертирате регистъра</h2>
<ol>
    <li>Поставете текста си в полето за вход, по едно име на ред.</li>
    <li>Изберете регистъра.</li>
    <li>Копирайте резултата.</li>
</ol>

<h2>Именувани регистри накратко</h2>
<table>
    <thead><tr><th>Регистър</th><th>Пример</th><th>Често използван в</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Променливи в JavaScript и Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Имена на класове и компоненти</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby и колони в бази данни</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL адреси, CSS класове и имена на файлове</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Константи и променливи на средата</td></tr>
    </tbody>
</table>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

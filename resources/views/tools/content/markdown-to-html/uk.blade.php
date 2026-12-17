{{-- markdown-to-html page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертуйте Markdown у HTML</h2>
<p>Пишіть у Markdown і отримуйте чистий HTML, який можна вставити в CMS, шаблон електронного листа або веб-сторінку. Живий попередній перегляд показує, як виглядатиме результат, поки ви друкуєте.</p>

<h2>Що можна зробити за допомогою цього конвертера?</h2>
<ul>
    <li>Конвертувати Markdown з діалектом GitHub: заголовки, списки, посилання, зображення, таблиці, списки завдань і блоки коду з огорожами.</li>
    <li>Бачити живий попередній перегляд відрендереného HTML під редактором.</li>
    <li>Відкрити файл <code>.md</code> і завантажити результат як файл <code>.html</code>.</li>
</ul>

<h2>Як конвертувати Markdown у HTML</h2>
<ol>
    <li>Введіть або вставте Markdown у панель Вхідні дані або натисніть Відкрити файл.</li>
    <li>Перевірте результат у Попередньому перегляді.</li>
    <li>Скопіюйте HTML або завантажте його.</li>
</ol>

<h2>Шпаргалка з Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Title</code></td><td><code>&lt;h1&gt;Title&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**bold**</code></td><td><code>&lt;strong&gt;bold&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*italic*</code></td><td><code>&lt;em&gt;italic&lt;/em&gt;</code></td></tr>
        <tr><td><code>[text](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;text&lt;/a&gt;</code></td></tr>
        <tr><td><code>- item</code></td><td><code>&lt;ul&gt;&lt;li&gt;item&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`code`</code></td><td><code>&lt;code&gt;code&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Потрібен зворотний напрям? Скористайтеся <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">конвертером HTML у Markdown</a>.</p>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />

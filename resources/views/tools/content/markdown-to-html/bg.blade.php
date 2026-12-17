{{-- markdown-to-html page content (bg). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертиране на Markdown в HTML</h2>
<p>Пишете в Markdown и получавате чист HTML, който можете да поставите в CMS, имейл шаблон или уеб страница. Визуализацията на живо показва как ще изглежда резултатът, докато пишете.</p>

<h2>Какво можете да правите с този конвертор?</h2>
<ul>
    <li>Конвертирате Markdown във вариант GitHub: заглавия, списъци, връзки, изображения, таблици, списъци със задачи и блокове с код.</li>
    <li>Виждате визуализация на живо на получения HTML под редактора.</li>
    <li>Отваряте файл <code>.md</code> и изтегляте резултата като файл <code>.html</code>.</li>
</ul>

<h2>Как да конвертирате Markdown в HTML</h2>
<ol>
    <li>Въведете или поставете Markdown в панела „Вход“ или щракнете върху „Отвори файл“.</li>
    <li>Проверете резултата в „Визуализация“.</li>
    <li>Копирайте HTML или го изтеглете.</li>
</ol>

<h2>Кратко ръководство по Markdown</h2>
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
<p>Нужна ви е обратната посока? Използвайте <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">конвертора от HTML в Markdown</a>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

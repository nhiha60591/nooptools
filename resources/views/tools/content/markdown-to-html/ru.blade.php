{{-- markdown-to-html page content (ru). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Конвертация Markdown в HTML</h2>
<p>Пишите в Markdown и получайте чистый HTML, который можно вставить в CMS, шаблон письма или на веб-страницу. Живой предпросмотр показывает, как будет выглядеть результат, прямо во время набора.</p>

<h2>Что умеет этот конвертер?</h2>
<ul>
    <li>Конвертирует GitHub-flavored Markdown: заголовки, списки, ссылки, изображения, таблицы, списки задач и блоки кода в ограждениях.</li>
    <li>Показывает живой предпросмотр готового HTML под редактором.</li>
    <li>Открывает файлы <code>.md</code> и позволяет скачать результат в виде файла <code>.html</code>.</li>
</ul>

<h2>Как конвертировать Markdown в HTML</h2>
<ol>
    <li>Введите или вставьте Markdown в поле ввода либо нажмите «Открыть файл».</li>
    <li>Проверьте результат в предпросмотре.</li>
    <li>Скопируйте HTML или скачайте его.</li>
</ol>

<h2>Шпаргалка по Markdown</h2>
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
<p>Нужно наоборот? Воспользуйтесь <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">конвертером HTML в Markdown</a>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

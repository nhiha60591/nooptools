{{-- markdown-to-html page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Претворите Markdown у HTML</h2>
<p>Пишите у Markdown-у и добијте чист HTML који можете налепити у CMS, шаблон за имејл или веб страницу. Преглед уживо приказује како ће резултат изгледати док куцате.</p>

<h2>Шта можете да радите с овим конвертором?</h2>
<ul>
    <li>Претворите GitHub-flavored Markdown: наслове, листе, линкове, слике, табеле, листе задатака и блокове кода са ограничивачима.</li>
    <li>Погледајте преглед приказаног HTML-а испод уређивача.</li>
    <li>Отворите <code>.md</code> датотеку и преузмите резултат као <code>.html</code> датотеку.</li>
</ul>

<h2>Како да претворите Markdown у HTML</h2>
<ol>
    <li>Откуцајте или налепите Markdown у окно Улаз или кликните на Отвори датотеку.</li>
    <li>Проверите резултат у прегледу.</li>
    <li>Копирајте HTML или га преузмите.</li>
</ol>

<h2>Кратак преглед Markdown синтаксе</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Наслов</code></td><td><code>&lt;h1&gt;Наслов&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**подebljano**</code></td><td><code>&lt;strong&gt;подebljano&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*kurziv*</code></td><td><code>&lt;em&gt;kurziv&lt;/em&gt;</code></td></tr>
        <tr><td><code>[текст](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;текст&lt;/a&gt;</code></td></tr>
        <tr><td><code>- ставка</code></td><td><code>&lt;ul&gt;&lt;li&gt;ставка&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`код`</code></td><td><code>&lt;code&gt;код&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Треба вам обрнути смер? Користите <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">конвертор HTML у Markdown</a>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

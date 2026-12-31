{{-- html-entities page content (bg). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Показвайте код и символи безопасно в HTML</h2>
<p>Използвайте този инструмент, за да сложите примерен код в публикация в блог или за да изчистите текст, пълен с кодове като <code>&amp;amp;</code> и <code>&amp;#39;</code>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

<h2>Често срещани entities</h2>
<table>
    <thead>
        <tr><th>Символ</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Неразделяем интервал</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Трябва ли да кодирате буквите с ударения?</h2>
<p>На обикновена страница не е нужно. Ако е записана в UTF-8, букви като é се показват правилно и без кодиране. Кодирайте ги само за стари системи или имейли, които ги чупят.</p>

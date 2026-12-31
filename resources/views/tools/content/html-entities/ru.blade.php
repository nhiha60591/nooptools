{{-- html-entities page content (ru). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Безопасный вывод кода и символов в HTML</h2>
<p>С помощью этого инструмента можно вставить пример кода в статью блога или очистить текст, заполненный кодами вроде <code>&amp;amp;</code> и <code>&amp;#39;</code>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

<h2>Часто используемые сущности</h2>
<table>
    <thead>
        <tr><th>Символ</th><th>Сущность</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Неразрывный пробел</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Нужно ли кодировать буквы с диакритическими знаками?</h2>
<p>На обычной странице не нужно. Если файл сохранён в UTF-8, буквы вроде é отображаются правильно и так. Кодируйте их только для старых систем или почтовых клиентов, которые их искажают.</p>

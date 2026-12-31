{{-- html-entities page content (sr). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Безбедно приказивање кода и симбола у HTML-у</h2>
<p>Користите овај алат да убаците пример кода у објаву на блогу или да очистите текст пун кодова као што су <code>&amp;amp;</code> и <code>&amp;#39;</code>.</p>

<h2>Пример</h2>
<x-tool-example :tool="$tool" />

<h2>Уобичајени ентитети</h2>
<table>
    <thead>
        <tr><th>Знак</th><th>Ентитет</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Нераскидиви размак</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Да ли је потребно кодирати акцентована слова?</h2>
<p>Не на уобичајеној страници. Ако је сачувана као UTF-8, слова као што је é исправно се приказују таква каква јесу. Кодирајте их само за старије системе или имејлове који их кваре.</p>

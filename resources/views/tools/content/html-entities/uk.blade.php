{{-- html-entities page content (uk). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Безпечне відображення коду та символів у HTML</h2>
<p>Скористайтеся цим інструментом, щоб додати приклад коду в допис блогу або очистити текст, повний кодів на кшталт <code>&amp;amp;</code> і <code>&amp;#39;</code>.</p>

<h2>Приклад</h2>
<x-tool-example :tool="$tool" />

<h2>Поширені HTML-сутності</h2>
<table>
    <thead>
        <tr><th>Символ</th><th>Сутність</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Нерозривний пробіл</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Чи потрібно кодувати діакритичні знаки?</h2>
<p>На звичайній сторінці не потрібно. Якщо її збережено в UTF-8, літери на кшталт é відображаються правильно й так. Кодуйте їх лише для старих систем або листів, де вони ламаються.</p>

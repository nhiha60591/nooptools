{{-- html-entities page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 HTML 中安全地显示代码和符号</h2>
<p>你可以用这个工具在博客文章中放入代码示例,也可以用它清理满是 <code>&amp;amp;</code>、<code>&amp;#39;</code> 等编码的文本。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

<h2>常见实体</h2>
<table>
    <thead>
        <tr><th>字符</th><th>实体</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>不间断空格</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>需要对带重音符号的字母进行编码吗?</h2>
<p>普通网页不需要。只要页面以 UTF-8 保存,é 这样的字母就能原样正常显示。只有在遇到会导致这类字母乱码的老旧系统或邮件时,才需要对它们进行编码。</p>

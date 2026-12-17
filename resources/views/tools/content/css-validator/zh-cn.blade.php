{{-- css-validator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>检查 CSS 错误</h2>
<p>属性名拼错或值写错，浏览器会直接跳过那一行，而且不会给出任何提示。本校验器会列出每个问题及其行号，让你在代码上线前就把问题修好。</p>

<h2>CSS 校验器会检查哪些内容？</h2>
<ul>
    <li>未知属性，例如把 <code>color</code> 写成了 <code>colr</code>。</li>
    <li>无效值，例如 <code>width: 10 px</code>，或给 <code>margin</code> 写了过多的值。</li>
    <li>无效的选择器，以及缺少选择器的规则。</li>
    <li>缺少或多余的大括号，以及未知的 @ 规则。</li>
    <li>现代 CSS 特性：自定义属性、嵌套、<code>@layer</code>、<code>@container</code> 等。</li>
</ul>

<h2>如何校验 CSS</h2>
<ol>
    <li>将样式表粘贴到输入框中，或打开一个 <code>.css</code> 文件。</li>
    <li>查看检查报告：每个问题都会标出行号。</li>
    <li>在编辑器中修改对应的行，然后重新粘贴进行确认。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

{{-- url-encoder page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>URL 编码和解码</h2>
<p>URL 只能包含有限的字符。空格、带重音的字母以及 <code>&amp;</code>、<code>=</code> 等符号都必须进行百分号编码，例如空格会变成 <code>%20</code>。使用本工具可以对查询字符串中的参数值进行编码，也可以对已编码的 URL 进行解码，方便阅读。</p>

<h2>这个工具能做什么？</h2>
<ul>
    <li>编码单个值（URL 组件）或完整 URL。</li>
    <li>解码百分号编码的文本，包括表单数据中表示空格的 <code>+</code>。</li>
    <li>批量编码或解码：每一行单独处理。</li>
    <li>点击“交换”即可撤回刚才的操作。</li>
</ul>

<h2>如何对 URL 进行编码或解码</h2>
<ol>
    <li>将文本或 URL 粘贴到“输入”窗格中。</li>
    <li>选择“编码”或“解码”，以及“URL 组件”或“完整 URL”。</li>
    <li>复制结果。</li>
</ol>

<h2>选择 URL 组件还是完整 URL？</h2>
<p>如果是要放进 URL 中的某个值（例如搜索关键词），请选择<strong>URL 组件</strong>：它会编码所有特殊字符，包括 <code>/</code>、<code>?</code> 和 <code>&amp;</code>。如果是整个网址，请选择<strong>完整 URL</strong>：它会保留构成 URL 结构的字符，确保链接仍然可用。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

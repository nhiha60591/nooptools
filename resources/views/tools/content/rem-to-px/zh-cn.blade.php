{{-- rem-to-px page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>rem 转 px 与 px 转 rem</h2>
<p>设计稿通常以像素为单位，而 CSS 却常用 rem 编写。使用你网站的基准字号，即可转换单个数值、一组数值或整段 CSS 代码。</p>

<h2>这个转换器能做什么？</h2>
<ul>
    <li>一键切换 rem 转 px 或 px 转 rem。</li>
    <li>可设置任意基准字号，浏览器默认为 16px。</li>
    <li>粘贴 CSS：文本中的每个数值都会被转换，其余内容保持不变。</li>
    <li>一次转换多个数值，每行一个。</li>
</ul>

<h2>如何将 rem 转换为 px</h2>
<ol>
    <li>如果你的网站不使用 16px，请先设置基准字号。</li>
    <li>将数值或 CSS 粘贴到输入框中。</li>
    <li>点击“交换”即可反向转换。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

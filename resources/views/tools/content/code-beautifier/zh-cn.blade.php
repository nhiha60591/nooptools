{{-- code-beautifier page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>美化 HTML、CSS 和 JavaScript</h2>
<p>整理经过压缩或杂乱的前端代码。美化工具会重新缩进 HTML、CSS 和 JavaScript 代码，方便你阅读压缩过的文件、审查模板，或在提交前整理代码。</p>

<h2>这款美化工具能做什么？</h2>
<ul>
    <li>格式化 HTML、CSS 或 JavaScript，包括 HTML 中内联的 <code>&lt;style&gt;</code> 和 <code>&lt;script&gt;</code> 代码块。</li>
    <li>可选择 2 个空格、4 个空格或制表符缩进。</li>
    <li>保留原有空行，最多连续保留两行。</li>
    <li>下载结果时自动使用正确的扩展名：<code>.html</code>、<code>.css</code> 或 <code>.js</code>。</li>
</ul>

<h2>如何美化代码</h2>
<ol>
    <li>将代码粘贴到“输入”窗格，或点击“打开文件”。</li>
    <li>选择语言和缩进方式。</li>
    <li>复制或下载结果。</li>
</ol>

<h2>温馨提示</h2>
<p>美化只会改变空白和换行，因此代码的运行效果与之前完全相同。它不会重命名变量，也无法还原混淆过的代码。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

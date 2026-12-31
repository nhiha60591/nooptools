{{-- code-minifier page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>文件更小,页面更快</h2>
<p>注释和缩进便于阅读代码,但浏览器并不需要它们。删除后文件体积更小,需要下载的内容也更少。</p>

<h2>如何压缩代码</h2>
<ol>
    <li>选择 HTML、CSS 或 JavaScript。</li>
    <li>粘贴代码或打开文件。</li>
    <li>复制或下载结果。每个窗格下方会显示文件大小。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

<h2>会保留的内容</h2>
<ul>
    <li><code>&lt;pre&gt;</code> 和 <code>&lt;textarea&gt;</code> 中的文本,因为其中的空格是可见的</li>
    <li>以 <code>/*!</code> 开头的许可证注释</li>
    <li>HTML 页面内的样式和脚本,它们同样会被压缩</li>
</ul>

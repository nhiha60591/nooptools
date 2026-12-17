{{-- html-to-markdown page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>将 HTML 转换为 Markdown</h2>
<p>这款转换器可以把 HTML 转换为易读的 Markdown。粘贴网页、邮件模板或 CMS 导出内容，即可得到 Markdown，直接用于 README、Hugo 或 Jekyll 等静态网站生成器、Wiki 或文档网站。</p>

<h2>这款转换器能做什么？</h2>
<ul>
    <li>转换标题、段落、粗体、斜体、链接、图片、引用和代码块。</li>
    <li>保留嵌套的无序列表和有序列表，缩进准确无误。</li>
    <li>可选择 CommonMark 或 GitHub 风格 Markdown（GFM）。GFM 额外支持表格、删除线和任务列表。</li>
    <li>可打开电脑上的 .html 文件，然后复制结果或下载为 .md 文件。</li>
    <li>支持在 Windows、macOS、Linux、Android 和 iOS 上的任意现代浏览器中使用。</li>
</ul>

<h2>如何将 HTML 转换为 Markdown</h2>
<ol>
    <li>将 HTML 粘贴到“输入”窗格，或点击“打开文件”加载 .html 文件。</li>
    <li>选择 Markdown 风格：需要表格和任务列表时选 GitHub 风格，需要严格遵循标准时选 CommonMark。</li>
    <li>输入的同时，Markdown 会实时显示在“输出”窗格中。</li>
    <li>点击“复制”复制结果，或点击“下载”保存为 .md 文件。</li>
</ol>

<h2>工作原理是什么？</h2>
<p>你的 HTML 由浏览器自带的 HTML 解析器解析，也就是用来显示网页的那个解析器，因此即使是杂乱或不完整的标记，也会按照浏览器的方式来读取。脚本、样式和表单会被忽略，任何内容都不会被执行或下载。</p>
<p>转换完全在你的设备上进行。你的 HTML 绝不会上传到我们的服务器。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

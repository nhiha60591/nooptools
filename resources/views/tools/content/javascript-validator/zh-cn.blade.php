{{-- javascript-validator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>检查 JavaScript 语法</h2>
<p>少一个括号或逗号，就可能让整个页面出错。粘贴一段脚本、工单里的代码片段或用 JavaScript 编写的配置文件，即可看到语法出错的确切位置。</p>

<h2>它能做什么？</h2>
<ul>
    <li>检查现代 JavaScript，包括类、async/await、可选链和模块。</li>
    <li>自动识别模块（import/export），也可以手动选择“模块”或“脚本”。</li>
    <li>显示错误所在的行和列，并用指针标出错误位置。</li>
    <li>安全放心：代码只会被解析，绝不会被执行。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 JavaScript 粘贴到“输入”窗格，或打开一个 <code>.js</code> 文件。</li>
    <li>“源类型”保持“自动”，或选择“模块”或“脚本”。</li>
    <li>修复报告的那一行，然后再次检查。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

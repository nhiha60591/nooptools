{{-- markdown-table-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用电子表格生成 Markdown 表格</h2>
<p>手写 Markdown 表格既慢又容易出错。从 Excel 或 Google Sheets 中复制单元格，粘贴到这里，即可得到一个在纯文本中整齐对齐、并能在 GitHub 上正常显示的表格。</p>

<h2>它能做什么？</h2>
<ul>
    <li>粘贴电子表格单元格或 CSV。</li>
    <li>填充列宽，让表格在纯文本中也清晰易读。</li>
    <li>设置列左对齐、居中或右对齐。</li>
    <li>转义单元格中的 <code>|</code> 字符。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>从电子表格中复制单元格，粘贴到“输入”窗格中。</li>
    <li>选择对齐方式，并设置第一行是否为表头。</li>
    <li>将生成的 Markdown 复制到 README、issue 或笔记中。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

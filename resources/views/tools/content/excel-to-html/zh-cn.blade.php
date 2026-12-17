{{-- excel-to-html page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>将电子表格单元格转换为 HTML 表格</h2>
<p>从 Excel、Google Sheets 或 Numbers 中复制一块单元格区域，粘贴到这里，即可得到一个简洁的 HTML 表格，可直接放入网页、电子邮件或 CMS 中，还能预览实际显示效果。</p>

<h2>这个转换工具能做什么？</h2>
<ul>
    <li>直接粘贴从电子表格复制的单元格（制表符分隔），也可以使用 CSV。</li>
    <li>将第一行用作表头，生成 <code>&lt;th&gt;</code> 单元格，也可以关闭此选项。</li>
    <li>将单元格内的换行保留为 <code>&lt;br&gt;</code>。</li>
    <li>输出安全可靠：特殊字符会被转义。</li>
</ul>

<h2>如何将 Excel 转换为 HTML</h2>
<ol>
    <li>在电子表格中选中单元格并复制。</li>
    <li>将其粘贴到“输入”窗格中。</li>
    <li>选择是否将第一行作为表头。</li>
    <li>复制生成的 HTML，或将其下载为文件。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

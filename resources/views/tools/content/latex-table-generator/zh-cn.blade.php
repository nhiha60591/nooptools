{{-- latex-table-generator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用电子表格生成 LaTeX 表格</h2>
<p>手写 LaTeX tabular 表格，既要数清 &amp; 符号，又要转义各种特殊字符。只需粘贴 Excel、Google Sheets 或 CSV 文件中的结果，即可得到可直接用于论文或毕业论文的表格。</p>

<h2>它能做什么？</h2>
<ul>
    <li>生成完整的 <code>table</code> 和 <code>tabular</code> 环境。</li>
    <li>转义 <code>&amp;</code>、<code>%</code>、<code>$</code>、<code>#</code>、<code>_</code> 等特殊字符。</li>
    <li>可将表头行加粗并添加边框，也可保持简洁样式。</li>
    <li>列可设为左对齐、居中或右对齐。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>从电子表格中复制单元格，粘贴到“输入”窗格中。</li>
    <li>选择对齐方式、表头和边框。</li>
    <li>将 LaTeX 代码复制到文档中，并修改表格标题。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

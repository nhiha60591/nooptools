{{-- json-viewer page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>以树形结构浏览 JSON</h2>
<p>冗长的 API 响应和配置文件，以纯文本形式阅读十分费劲。把它们粘贴到这里，即可以树形结构浏览数据：只展开你关心的部分，搜索某个键或值，还能复制任意字段的准确路径。</p>

<h2>这个 JSON 查看器能做什么？</h2>
<ul>
    <li>展开或折叠对象和数组，也可以一键全部展开或全部折叠。</li>
    <li>查看每个对象和数组包含多少项，例如 <code>{4}</code> 或 <code>[3]</code>。</li>
    <li>搜索键和值。匹配项会高亮显示，树会自动展开以显示它们。</li>
    <li>点击某一行即可获取其路径，例如 <code>$.employees.employee[0].firstName</code>，可直接在代码中使用。</li>
    <li>一键打开字符串值中的链接。</li>
    <li>复制或下载格式化后的 JSON，还可以选择按键排序。</li>
</ul>

<h2>如何查看 JSON</h2>
<ol>
    <li>将 JSON 粘贴到“输入”窗格中，或点击“打开文件”。</li>
    <li>在右侧浏览树形结构。点击箭头可展开或折叠节点。</li>
    <li>在搜索框中输入内容，查找键或值。</li>
    <li>点击某一行，然后使用“复制路径”复制它在文档中的位置。</li>
</ol>

<h2>如何读懂树形结构</h2>
<table>
    <thead><tr><th>显示形式</th><th>含义</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>包含 3 个键的对象。</td></tr>
        <tr><td><code>tags [2]</code></td><td>包含 2 项的数组。各项从 0 开始编号。</td></tr>
        <tr><td><code>"text"</code></td><td>字符串。</td></tr>
        <tr><td><code>42</code>、<code>true</code>、<code>null</code></td><td>分别为数字、布尔值和空值。</td></tr>
    </tbody>
</table>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

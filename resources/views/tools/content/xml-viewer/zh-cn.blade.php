{{-- xml-viewer page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>以树形结构浏览 XML</h2>
<p>大型 XML 文件（如订阅源、SOAP 响应和配置文件）以纯文本形式很难阅读。把它们粘贴到这里，即可以树形结构浏览元素、搜索任意标签、属性或值，并复制节点路径。</p>

<h2>这款 XML 查看器能做什么？</h2>
<ul>
    <li>展开或折叠单个元素，也可以一键全部展开或折叠。</li>
    <li>属性以 <code>@name</code> 键的形式显示在子元素旁边。</li>
    <li>搜索标签、属性和文本，匹配项会高亮显示并自动展开。</li>
    <li>点击节点即可复制其路径，例如 <code>$.catalog.book[0].title</code>。</li>
    <li>复制或下载缩进整齐的 XML。出错时会显示所在的行号和列号。</li>
</ul>

<h2>如何查看 XML</h2>
<ol>
    <li>将 XML 粘贴到“输入”面板中，或点击“打开文件”。</li>
    <li>在右侧浏览树形结构，展开需要查看的节点。</li>
    <li>搜索标签或值，或点击某一行查看其路径。</li>
    <li>复制或下载格式化后的 XML。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

{{-- xml-formatter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化并校验 XML</h2>
<p>把一行压缩的 XML 变成缩进整齐的树状结构。适用于 API 响应、SOAP 消息、站点地图（sitemap）、RSS 订阅源、Android 布局文件或 Maven 文件。</p>

<h2>这款 XML 格式化工具能做什么？</h2>
<ul>
    <li>用 2 个空格、4 个空格或制表符缩进嵌套元素。</li>
    <li>让 <code>&lt;name&gt;Ada&lt;/name&gt;</code> 这类简短元素保持在同一行。</li>
    <li>保留注释、CDATA 区段和 XML 声明。</li>
    <li>检查 XML 格式是否正确，出错时会显示所在的行号和列号。</li>
    <li>将结果下载为 <code>.xml</code> 文件。</li>
</ul>

<h2>如何格式化 XML</h2>
<ol>
    <li>将 XML 粘贴到“输入”窗格中，或点击“打开文件”。</li>
    <li>选择缩进方式。</li>
    <li>复制或下载格式化后的 XML。</li>
</ol>

<h2>格式正确的 XML 简介</h2>
<p>格式正确的 XML 有且只有一个根元素，每个标签都要闭合，标签之间正确嵌套、不能交叉，属性值要用引号括起来。在文本中，字符 <code>&lt;</code> 和 <code>&amp;</code> 必须写成 <code>&amp;lt;</code> 和 <code>&amp;amp;</code>。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

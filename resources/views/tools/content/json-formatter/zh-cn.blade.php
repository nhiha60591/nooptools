{{-- json-formatter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化、校验和压缩 JSON</h2>
<p>粘贴来自 API 响应、日志或配置文件的 JSON，即可得到缩进整齐、清晰易读的结果。格式化工具还会检查 JSON 是否有效，并指出出错的位置。</p>

<h2>这款 JSON 格式化工具能做什么？</h2>
<ul>
    <li>以 2 个空格、4 个空格或制表符缩进，美化 JSON。</li>
    <li>将 JSON 压缩成一行，减少请求和存储所占的空间。</li>
    <li>按字母顺序对对象的键排序，方便比较两份文档。</li>
    <li>快速定位语法错误：错误信息会给出问题所在的行号和列号。</li>
    <li>打开电脑上的 <code>.json</code> 文件，并下载处理结果。</li>
</ul>

<h2>如何格式化 JSON</h2>
<ol>
    <li>将 JSON 粘贴到“输入”窗格中，或点击“打开文件”。</li>
    <li>选择“格式化”或“压缩”，并设置所需的缩进。</li>
    <li>如需按字母顺序排列键，请开启“键排序”。</li>
    <li>复制结果，或将其下载为 <code>.json</code> 文件。</li>
</ol>

<h2>常见的 JSON 错误</h2>
<table>
    <thead><tr><th>错误</th><th>解决方法</th></tr></thead>
    <tbody>
        <tr><td>末尾多余的逗号：<code>[1, 2,]</code></td><td>删除最后一项后面的逗号。</td></tr>
        <tr><td>使用单引号：<code>{'a': 1}</code></td><td>键和字符串都要用双引号。</td></tr>
        <tr><td>键未加引号：<code>{a: 1}</code></td><td>给每个键都加上双引号。</td></tr>
        <tr><td>包含注释：<code>// note</code></td><td>删除注释。JSON 不支持注释。</td></tr>
    </tbody>
</table>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

{{-- toml-to-json page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>TOML 转 JSON</h2>
<p>在只支持 JSON 的代码中读取 TOML 配置，或把 Cargo.toml、pyproject.toml 当作普通数据查看。粘贴 TOML，即可得到格式化的 JSON。</p>

<h2>它能做什么？</h2>
<ul>
    <li>转换表、嵌套表和表数组。</li>
    <li>将 TOML 日期和时间转换为 ISO 8601 字符串。</li>
    <li>报错时显示所在的行号和列号。</li>
    <li>JSON 缩进可选 2 个空格、4 个空格或制表符。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 TOML 粘贴到输入框中，或打开一个 <code>.toml</code> 文件。</li>
    <li>选择缩进方式。</li>
    <li>复制或下载 JSON。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

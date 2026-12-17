{{-- json-to-toml page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>将 JSON 转换为 TOML</h2>
<p>需要 TOML 格式的配置文件，但数据是 JSON 格式？粘贴到这里即可。嵌套对象会转换为 TOML 表，对象列表会转换为表数组。</p>

<h2>它能做什么？</h2>
<ul>
    <li>将嵌套对象转换为 <code>[tables]</code>。</li>
    <li>将对象列表转换为 <code>[[arrays of tables]]</code>。</li>
    <li>跳过 TOML 不支持的 null 值。</li>
    <li>将结果下载为 <code>.toml</code> 文件。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 JSON 对象粘贴到输入框中。</li>
    <li>查看输出的 TOML。</li>
    <li>复制或下载结果。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

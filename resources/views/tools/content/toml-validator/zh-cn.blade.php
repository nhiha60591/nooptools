{{-- toml-validator page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>校验 TOML 配置文件</h2>
<p>Cargo、pyproject.toml、Hugo 等众多工具都使用 TOML 作为配置格式。少一个引号或多一个重复的键，都可能导致构建失败。把文件粘贴到这里，就能快速找出问题。</p>

<h2>它能做什么？</h2>
<ul>
    <li>按照 TOML 1.0 规范检查语法。</li>
    <li>精确显示第一个错误所在的行和列。</li>
    <li>发现重复的键、错误的日期，以及未闭合的字符串或数组。</li>
    <li>文件有效时，统计表和键的数量。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将 TOML 粘贴到输入框中，或打开一个 <code>.toml</code> 文件。</li>
    <li>查看结果：显示有效，或给出错误及其所在的行和列。</li>
    <li>修改对应的行，然后再次检查。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

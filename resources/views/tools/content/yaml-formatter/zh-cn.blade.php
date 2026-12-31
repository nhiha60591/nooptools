{{-- yaml-formatter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>放心使用的 YAML 整理工具</h2>
<p>YAML 依赖缩进,多一个或少一个空格都可能让配置文件出错。此工具会检查文件,并以统一的缩进重新输出,不会改动任何值。</p>

<h2>如何格式化 YAML</h2>
<ol>
    <li>粘贴你的 YAML,或打开一个文件。</li>
    <li>选择 2 个或 4 个空格缩进。</li>
    <li>如果希望键按字母顺序排列,请开启<strong>键排序</strong>。</li>
    <li>复制或下载结果。如果文件有错误,你会看到出错的行号和列号。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

<h2>常见的 YAML 错误</h2>
<ul>
    <li>使用制表符(Tab)而不是空格缩进</li>
    <li>冒号后面漏掉空格,例如 <code>name:Demo</code></li>
    <li>写版本号(如 <code>1.10</code>)时不加引号,许多程序会把它读成数字 1.1</li>
</ul>

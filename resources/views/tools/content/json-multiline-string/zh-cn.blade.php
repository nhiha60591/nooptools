{{-- json-multiline-string page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>把多行文本放进 JSON</h2>
<p>模板、SQL 查询、邮件正文和提示词经常需要放进 JSON 值中。JSON 字符串中不允许出现换行，因此必须进行转义。粘贴文本，即可得到有效的 JSON 字符串。</p>

<h2>它能做什么？</h2>
<ul>
    <li>转义换行符、制表符、引号和反斜杠。</li>
    <li>可选择是否给结果加上引号。</li>
    <li>将 JSON 字符串解码为易读的文本。</li>
    <li>任何语言的文字和表情符号都会原样保留。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>将文本粘贴到“输入”窗格。</li>
    <li>选择“编码”或“解码”。</li>
    <li>将结果复制到你的 JSON 中。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

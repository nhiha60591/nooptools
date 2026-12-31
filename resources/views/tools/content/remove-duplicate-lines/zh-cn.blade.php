{{-- remove-duplicate-lines page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>几秒钟清理任何列表</h2>
<p>粘贴邮箱、关键词、姓名或日志行,每一行只会保留一次,原有顺序不变。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

<h2>该选哪些选项?</h2>
<ul>
    <li><strong>忽略大小写</strong>会将 Anna 和 ANNA 视为同一行。</li>
    <li><strong>去除行首尾空格</strong>会删除每行开头和结尾的空格,这些空格常常会让复制来的列表中的重复行难以被发现。</li>
    <li><strong>删除空行</strong>会同时删除空白行,否则空白行会被保留。</li>
</ul>

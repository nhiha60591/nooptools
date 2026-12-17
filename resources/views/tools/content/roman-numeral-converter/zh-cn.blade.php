{{-- roman-numeral-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>罗马数字转换</h2>
<p>想看懂建筑物上或电影片尾字幕里的年份，或者想用一个重要日期设计纹身？这个转换器支持双向转换，还能转换完整日期。</p>

<h2>它能做什么？</h2>
<ul>
    <li>将 1 到 3999 之间的数字转换为罗马数字。</li>
    <li>将罗马数字转换回数字，并识别出 IIII 这类无效写法。</li>
    <li>按部分转换日期：<code>07.04.1776</code> 会变成 <code>VII.IV.MDCCLXXVI</code>。</li>
    <li>一次转换多行内容。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>每行输入一个数字、罗马数字或日期。</li>
    <li>在旁边查看转换结果。</li>
    <li>复制结果。如果用于纹身，请再次确认你想要的日期顺序。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

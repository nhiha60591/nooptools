{{-- area-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>面积单位换算</h2>
<p>比较一套以平方英尺标注的公寓和一套以平方米标注的公寓，或者算算一块地有多少英亩。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持从平方毫米到平方英里，以及公顷和英亩等单位。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>在数字后加上单位，例如 <code>1 acre</code>，即可将该行按此单位换算。</li>
    <li>选择<em>所有单位</em>，即可查看某个数值在每种单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择源单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“互换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

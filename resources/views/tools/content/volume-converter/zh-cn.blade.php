{{-- volume-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>换算体积单位</h2>
<p>用毫升照着美式食谱做菜，比较以升和加仑计的油量，或者算算一升等于几杯。</p>

<h2>它能做什么？</h2>
<ul>
    <li>美制和英制的加仑、品脱和液量盎司大小不同，本工具会分开处理。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>在数字后面加上单位，例如 <code>2 cups</code>，即可按该单位换算这一行。</li>
    <li>选择<em>所有单位</em>，可查看一个数值在各个单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择要转换的源单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“交换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

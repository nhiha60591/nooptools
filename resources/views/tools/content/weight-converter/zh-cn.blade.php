{{-- weight-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>换算重量单位</h2>
<p>把体重从千克换算成磅或英石，把菜谱用量从盎司换算成克，或者核对快递包裹的重量。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持克、千克、吨、盎司、磅、英石、美吨、英吨和克拉。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>在数字后加上单位，例如 <code>12 st</code>，该行就会按这个单位换算。</li>
    <li>选择<em>所有单位</em>，即可查看某个数值在每种单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择源单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“交换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

{{-- temperature-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>温度换算</h2>
<p>查看其他国家的天气、按外国食谱设置烤箱温度，或在理科课上使用开尔文。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持摄氏度、华氏度、开尔文和兰氏度，也支持负值。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>在数字后加上单位，例如 <code>300 K</code>，即可按该单位换算这一行。</li>
    <li>选择<em>所有单位</em>，即可查看某个数值在各个单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择要换算的原单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“交换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

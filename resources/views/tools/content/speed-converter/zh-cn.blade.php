{{-- speed-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>速度单位换算</h2>
<p>把限速从 km/h 换算成 mph，把风速从节换算成 m/s，或者换算训练时的跑步速度。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持 m/s、km/h、mph、节、ft/s 和马赫。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>在数字后加上单位，例如 <code>20 kn</code>，该行就会按这个单位换算。</li>
    <li>选择<em>所有单位</em>，即可查看一个数值在各个单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择原单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“互换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

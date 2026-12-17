{{-- length-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>长度单位换算</h2>
<p>6 英尺是多少厘米？10 公里跑是多少英里？在公制和英制长度单位之间即时换算。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持毫米到千米、英寸到英里、海里、微米和纳米。</li>
    <li>可一次换算多个数值，每行一个。</li>
    <li>在数字后加上单位，例如 <code>6 ft</code>，即可按该单位换算这一行。</li>
    <li>选择<em>所有单位</em>，查看一个数值在各个单位下的结果。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择要换算的源单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“互换”进行反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

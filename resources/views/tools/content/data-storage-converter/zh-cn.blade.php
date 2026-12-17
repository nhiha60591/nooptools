{{-- data-storage-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>换算数据大小</h2>
<p>弄清楚为什么 1 TB 的硬盘只显示 931 GB，1 GB 等于多少 MB，或者一个文件有多少比特。</p>

<h2>它能做什么？</h2>
<ul>
    <li>支持十进制单位（kB、MB、GB、TB、PB）和二进制单位（KiB、MiB、GiB、TiB、PiB）。</li>
    <li>可一次换算多个数值，每行一个。</li>
    <li>在数字后面加上单位，例如 <code>1 TB</code>，该行就会按这个单位换算。</li>
    <li>选择<em>所有单位</em>，即可查看一个数值在各个单位下的大小。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>选择要换算的原单位和目标单位。</li>
    <li>输入数值，每行一个。</li>
    <li>复制结果，或点击“互换”反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

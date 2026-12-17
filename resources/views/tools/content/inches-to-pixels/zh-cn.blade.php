{{-- inches-to-pixels page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>英寸转像素</h2>
<p>一张 4×6 英寸的照片在 300 DPI 下是多少像素？一张 1200 px 的图片能打印多大？输入数值和 DPI 即可得出结果。</p>

<h2>它能做什么？</h2>
<ul>
    <li>英寸转像素，或像素转英寸。</li>
    <li>支持任意 DPI：屏幕用 96，打印用 300。</li>
    <li>一次换算多个数值，每行一个。</li>
    <li>可以输入 <code>in</code>、<code>"</code> 或 <code>px</code> 等单位，它们会被自动忽略。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>设置 DPI。</li>
    <li>输入数值，每行一个。</li>
    <li>点击“互换”可反向换算。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

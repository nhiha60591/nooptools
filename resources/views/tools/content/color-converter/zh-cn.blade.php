{{-- color-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 HEX、RGB、HSL 和 OKLCH 之间转换颜色</h2>
<p>粘贴任意常见 CSS 格式的颜色，即可得到其他所有格式，并附带色块方便核对。当设计稿、品牌规范和 CSS 代码各用一种格式时，这个工具会很有用。</p>

<h2>这个颜色转换器能做什么？</h2>
<ul>
    <li>支持输入 HEX（<code>#3b82f6</code>、<code>#38f</code>）、RGB、HSL 或 OKLCH。</li>
    <li>保留透明度：带 alpha 通道的颜色（如 <code>#3b82f680</code>）在每种格式中都会保留透明度。</li>
    <li>以现代 CSS 颜色语法复制结果。</li>
</ul>

<h2>如何转换颜色</h2>
<ol>
    <li>将颜色粘贴到“输入”面板中。</li>
    <li>核对色块，然后从“输出”面板复制所需的格式。</li>
</ol>

<h2>应该使用哪种颜色格式？</h2>
<table>
    <thead><tr><th>格式</th><th>适用场景</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>写法最短，所有地方都支持</td></tr>
        <tr><td>RGB</td><td>直接处理红、绿、蓝三个通道</td></tr>
        <tr><td>HSL</td><td>手动调亮、调暗颜色或降低饱和度</td></tr>
        <tr><td>OKLCH</td><td>制作调色板，让等量的亮度变化在视觉上也显得均匀</td></tr>
    </tbody>
</table>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

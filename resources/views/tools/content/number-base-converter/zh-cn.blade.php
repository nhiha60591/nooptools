{{-- number-base-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在十六进制、十进制、二进制和八进制之间转换</h2>
<p>输入任意进制的数字，即可同时看到它在四种进制下的结果。处理颜色代码、位标志、内存地址和文件权限时非常方便。</p>

<h2>这个转换器能做什么？</h2>
<ul>
    <li>一步完成十六进制转十进制、十进制转十六进制、二进制转十进制等转换。</li>
    <li>支持 <code>0x</code>、<code>0b</code> 和 <code>0o</code> 等前缀，也可以自己选择输入的进制。</li>
    <li>一次转换多个数字，每行一个。</li>
    <li>支持超大数和负数，不会丢失任何位数。</li>
    <li>二进制按每四位一组显示，方便阅读。</li>
</ul>

<h2>如何转换数字</h2>
<ol>
    <li>在“输入”框中输入或粘贴数字，每行一个。</li>
    <li>“源进制”保持“自动识别”，或选择你输入的进制。</li>
    <li>复制所需进制的结果。</li>
</ol>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

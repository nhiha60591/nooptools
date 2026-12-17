{{-- base64 page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Base64 编码和解码</h2>
<p>Base64 只用字母、数字、<code>+</code> 和 <code>/</code> 来表示任意数据，因此可以安全地通过电子邮件、JSON、URL 和 HTTP 头传输。使用本工具可以将文本编码为 Base64，或将 Base64 字符串解码回文本。</p>

<h2>这个工具能做什么？</h2>
<ul>
    <li>将文本编码为 Base64，或将 Base64 解码为文本，完整支持 UTF-8，带重音的字母、emoji 和中文等非拉丁文字都能正确处理。</li>
    <li>使用 URL 安全变体，用 <code>-</code> 和 <code>_</code> 代替 <code>+</code> 和 <code>/</code>，适用于 URL 和 JWT。</li>
    <li>点击“交换”，即可解码刚刚编码的内容，反之亦然。</li>
</ul>

<h2>如何进行 Base64 编码或解码</h2>
<ol>
    <li>将文本或 Base64 字符串粘贴到“输入”框中。</li>
    <li>选择“编码”或“解码”，如有需要，打开“URL 安全”。</li>
    <li>复制结果。</li>
</ol>

<h2>Base64 不是加密</h2>
<p>任何人都能解码 Base64，所以切勿用它来隐藏密码或机密信息。它还会让数据增大约三分之一：每 3 个字节会变成 4 个字符。</p>

<h2>示例</h2>
<x-tool-example :tool="$tool" />

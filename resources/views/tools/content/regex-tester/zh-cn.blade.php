{{-- regex-tester page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>先试后用：正则表达式测试</h2>
<p>输入正则表达式和待匹配的文本，即可立即看到匹配结果。每个匹配项都会高亮显示，并列出其位置和分组。</p>

<h2>使用方法</h2>
<ol>
    <li>输入不带斜杠的表达式，并开启需要的修饰符。</li>
    <li>粘贴要搜索的文本。</li>
    <li>也可以填写<strong>替换为</strong>，预览替换后的文本。</li>
</ol>

<h2>速查表</h2>
<table>
    <thead>
        <tr><th>表达式</th><th>匹配内容</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>一个数字</td></tr>
        <tr><td><code>\w</code></td><td>一个字母（a 到 z）、数字或下划线</td></tr>
        <tr><td><code>\s</code></td><td>一个空格、制表符或换行符</td></tr>
        <tr><td><code>.</code></td><td>除换行符以外的任意字符</td></tr>
        <tr><td><code>a*</code></td><td>出现零次或多次</td></tr>
        <tr><td><code>a+</code></td><td>出现一次或多次</td></tr>
        <tr><td><code>a?</code></td><td>出现零次或一次</td></tr>
        <tr><td><code>[abc]</code></td><td>这些字符中的任意一个</td></tr>
        <tr><td><code>(abc)</code></td><td>可作为 <code>$1</code> 重复使用的分组</td></tr>
        <tr><td><code>^</code> 和 <code>$</code></td><td>文本的开头和结尾；使用 m 修饰符时为每一行的开头和结尾</td></tr>
    </tbody>
</table>

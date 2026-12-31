{{-- regex-tester page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>先測試模式再使用</h2>
<p>輸入正規表示式和文字，立即查看會符合哪些內容。每個符合結果都會標示出來，並列出位置與群組。</p>

<h2>使用方式</h2>
<ol>
    <li>輸入不含斜線的模式，並開啟需要的旗標。</li>
    <li>貼上要搜尋的文字。</li>
    <li>也可以填寫<strong>取代為</strong>，預覽取代後的文字。</li>
</ol>

<h2>快速參考</h2>
<table>
    <thead>
        <tr><th>模式</th><th>符合內容</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>一個數字</td></tr>
        <tr><td><code>\w</code></td><td>一個 a 到 z 的字母、數字或底線</td></tr>
        <tr><td><code>\s</code></td><td>空格、Tab 或換行</td></tr>
        <tr><td><code>.</code></td><td>除換行以外的任何字元</td></tr>
        <tr><td><code>a*</code></td><td>出現零次或多次</td></tr>
        <tr><td><code>a+</code></td><td>出現一次或多次</td></tr>
        <tr><td><code>a?</code></td><td>出現零次或一次</td></tr>
        <tr><td><code>[abc]</code></td><td>這些字元其中之一</td></tr>
        <tr><td><code>(abc)</code></td><td>可用 <code>$1</code> 重複使用的群組</td></tr>
        <tr><td><code>^</code> 和 <code>$</code></td><td>文字的開頭與結尾；啟用 m 旗標時則為每一行的開頭與結尾</td></tr>
    </tbody>
</table>

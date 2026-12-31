{{-- yaml-formatter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>整理出值得信賴的 YAML</h2>
<p>YAML 依賴縮排來表示結構，所以多一個或少一個空格，都可能讓設定檔無法使用。這個工具會檢查檔案，並以一致的縮排重新輸出，而且不會更動任何值。</p>

<h2>如何格式化 YAML</h2>
<ol>
    <li>貼上你的 YAML，或開啟檔案。</li>
    <li>選擇 2 個或 4 個空格。</li>
    <li>如果想讓鍵名依字母順序排列，請開啟<strong>排序鍵</strong>。</li>
    <li>複製或下載結果。如果檔案有錯誤，你會看到錯誤所在的行與列。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

<h2>常見的 YAML 錯誤</h2>
<ul>
    <li>使用 Tab 字元而不是空格縮排</li>
    <li>冒號後面漏掉空格，例如 <code>name:Demo</code></li>
    <li>版本號如 <code>1.10</code> 沒有加上引號，許多程式會把它讀成數字 1.1</li>
</ul>

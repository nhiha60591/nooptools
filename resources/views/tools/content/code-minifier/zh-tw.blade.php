{{-- code-minifier page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>檔案更小,網頁更快</h2>
<p>註解與縮排能幫助人閱讀程式碼,但瀏覽器並不需要它們。移除後檔案會變小,需要下載的內容也就更少。</p>

<h2>如何壓縮程式碼</h2>
<ol>
    <li>選擇 HTML、CSS 或 JavaScript。</li>
    <li>貼上程式碼,或開啟檔案。</li>
    <li>複製或下載結果。每個窗格下方都會顯示檔案大小。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

<h2>會保留的內容</h2>
<ul>
    <li><code>&lt;pre&gt;</code> 與 <code>&lt;textarea&gt;</code> 中的文字,因為其中的空白是看得到的</li>
    <li>以 <code>/*!</code> 開頭的授權註解</li>
    <li>HTML 頁面中的樣式與指令碼,這些也會一併壓縮</li>
</ul>

{{-- json-formatter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化、驗證與壓縮 JSON</h2>
<p>貼上來自 API 回應、日誌行或設定檔的 JSON，就能取得縮排整齊、易於閱讀的結果。格式化工具也會檢查 JSON 是否有效，並指出錯誤位置。</p>

<h2>這個 JSON 格式化工具能做什麼？</h2>
<ul>
    <li>以 2 個空格、4 個空格或定位字元進行 JSON 美化排版。</li>
    <li>將 JSON 壓縮成單行，節省請求與儲存空間。</li>
    <li>依字母順序排序物件的鍵，方便比較兩份文件。</li>
    <li>快速找出語法錯誤：錯誤訊息會顯示問題所在的行與欄。</li>
    <li>從電腦開啟 <code>.json</code> 檔案，並下載處理結果。</li>
</ul>

<h2>如何格式化 JSON</h2>
<ol>
    <li>將 JSON 貼到「輸入」窗格，或按一下「開啟檔案」。</li>
    <li>選擇「格式化」或「壓縮」，並設定想要的縮排方式。</li>
    <li>如果想讓鍵依字母順序排列，請開啟「排序鍵」。</li>
    <li>複製結果，或下載為 <code>.json</code> 檔案。</li>
</ol>

<h2>常見的 JSON 錯誤</h2>
<table>
    <thead><tr><th>錯誤</th><th>修正方式</th></tr></thead>
    <tbody>
        <tr><td>多餘的逗號：<code>[1, 2,]</code></td><td>移除最後一個項目後面的逗號。</td></tr>
        <tr><td>單引號：<code>{'a': 1}</code></td><td>鍵與字串請使用雙引號。</td></tr>
        <tr><td>未加引號的鍵：<code>{a: 1}</code></td><td>每個鍵都要使用雙引號括住。</td></tr>
        <tr><td>註解：<code>// note</code></td><td>請將註解移除，JSON 不允許使用註解。</td></tr>
    </tbody>
</table>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

{{-- data-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>在 JSON、YAML、XML 與 CSV 之間轉換</h2>
<p>不用寫腳本，就能在各種格式之間轉換資料。把 JSON API 回應轉為設定檔用的 YAML，把 CSV 匯出檔轉為應用程式可用的 JSON，或把 XML 資料來源轉為可處理的 JSON。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>在 JSON、YAML、XML 和 CSV 之間任意方向互相轉換。</li>
    <li>點擊「交換」，將輸出內容換回輸入，並反轉轉換方向。</li>
    <li>從 CSV 和 XML 取得的數字與真／假值，會在 JSON 和 YAML 中保留為真正的數字與布林值。</li>
    <li>CSV 檔案格式有誤時，會顯示錯誤訊息並標示列號。</li>
    <li>下載結果時會使用正確的副檔名。</li>
</ul>

<h2>如何轉換資料</h2>
<ol>
    <li>將資料貼到「輸入」區域，或點擊「開啟檔案」。</li>
    <li>選擇「來源」和「目標」格式。</li>
    <li>複製結果或下載檔案。</li>
</ol>

<h2>我該使用哪種格式？</h2>
<table>
    <thead><tr><th>格式</th><th>適用情境</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API 與網頁應用程式</td></tr>
        <tr><td>YAML</td><td>人工編輯的設定檔，例如 Docker Compose、Kubernetes 和 CI 流程</td></tr>
        <tr><td>XML</td><td>較舊的 API、資料來源，以及含有屬性的文件</td></tr>
        <tr><td>CSV</td><td>可用 Excel、Google 試算表等軟體開啟的表格</td></tr>
    </tbody>
</table>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

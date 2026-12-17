{{-- json-viewer page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>以樹狀結構探索 JSON</h2>
<p>冗長的 API 回應與設定檔以原始文字閱讀很吃力。把內容貼到這裡，就能以樹狀結構瀏覽資料：只展開你需要的部分、搜尋鍵或值，並複製任一欄位的精確路徑。</p>

<h2>JSON 檢視器能做什麼？</h2>
<ul>
    <li>展開與收合物件和陣列，或一次展開或收合全部內容。</li>
    <li>查看每個物件與陣列包含的項目數量，例如 <code>{4}</code> 或 <code>[3]</code>。</li>
    <li>搜尋鍵與值。符合的結果會被醒目標示，樹狀結構也會自動展開以顯示它們。</li>
    <li>點選一列即可取得其路徑，例如 <code>$.employees.employee[0].firstName</code>，可直接用於程式碼。</li>
    <li>點一下即可開啟字串值中的連結。</li>
    <li>複製或下載格式化後的 JSON，也可依需要將鍵排序。</li>
</ul>

<h2>如何檢視 JSON</h2>
<ol>
    <li>將 JSON 貼到輸入區，或點選開啟檔案。</li>
    <li>在右側瀏覽樹狀結構。點選箭頭即可展開或收合節點。</li>
    <li>在搜尋框輸入文字，尋找鍵或值。</li>
    <li>點選一列，然後使用「複製路徑」複製它在文件中的位置。</li>
</ol>

<h2>閱讀樹狀結構</h2>
<table>
    <thead><tr><th>顯示方式</th><th>意義</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>一個有 3 個鍵的物件。</td></tr>
        <tr><td><code>tags [2]</code></td><td>一個有 2 個項目的陣列。項目編號從 0 開始。</td></tr>
        <tr><td><code>"text"</code></td><td>一個字串。</td></tr>
        <tr><td><code>42</code>、<code>true</code>、<code>null</code></td><td>分別表示數字、布林值與空值。</td></tr>
    </tbody>
</table>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

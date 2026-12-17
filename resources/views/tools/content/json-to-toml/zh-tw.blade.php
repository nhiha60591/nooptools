{{-- json-to-toml page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 JSON 轉換為 TOML</h2>
<p>手上的資料是 JSON，卻需要 TOML 格式的設定檔？直接貼到這裡即可。巢狀物件會轉換為 TOML 資料表，物件清單則會轉換為資料表陣列。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>將巢狀物件轉換為 <code>[tables]</code>。</li>
    <li>將物件清單轉換為 <code>[[arrays of tables]]</code>。</li>
    <li>略過 null 值，因為 TOML 不支援這種值。</li>
    <li>將結果下載為 <code>.toml</code> 檔案。</li>
</ul>

<h2>使用方式</h2>
<ol>
    <li>將 JSON 物件貼到「輸入」窗格。</li>
    <li>檢查 TOML 輸出結果。</li>
    <li>複製或下載結果。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

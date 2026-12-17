{{-- toml-to-json page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 TOML 轉換為 JSON</h2>
<p>在只能讀取 JSON 的程式中讀取 TOML 設定，或將 Cargo.toml、pyproject.toml 當成純資料來檢視。貼上 TOML，即可取得格式化的 JSON。</p>

<h2>可以做什麼？</h2>
<ul>
    <li>轉換資料表、巢狀資料表與資料表陣列。</li>
    <li>將 TOML 的日期與時間轉為 ISO 8601 字串。</li>
    <li>顯示錯誤的行號與欄位。</li>
    <li>選擇 JSON 使用 2 個空格、4 個空格或定位字元縮排。</li>
</ul>

<h2>使用方法</h2>
<ol>
    <li>將 TOML 貼到「輸入」區域，或開啟 <code>.toml</code> 檔案。</li>
    <li>選擇縮排方式。</li>
    <li>複製 JSON 或下載。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

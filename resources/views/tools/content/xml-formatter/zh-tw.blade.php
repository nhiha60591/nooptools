{{-- xml-formatter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化與驗證 XML</h2>
<p>將單行 XML 排版成結構清楚、縮排整齊的樹狀格式。適用於 API 回應、SOAP 訊息、網站地圖、RSS 摘要、Android 版面配置或 Maven 檔案。</p>

<h2>XML 格式化工具能做什麼？</h2>
<ul>
    <li>以 2 個空格、4 個空格或定位字元縮排巢狀元素。</li>
    <li>讓 <code>&lt;name&gt;Ada&lt;/name&gt;</code> 這類短元素維持在同一行。</li>
    <li>保留註解、CDATA 區段和 XML 宣告。</li>
    <li>檢查 XML 是否格式正確。錯誤會顯示行號與欄位。</li>
    <li>將結果下載為 <code>.xml</code> 檔案。</li>
</ul>

<h2>如何格式化 XML</h2>
<ol>
    <li>將 XML 貼到「輸入」區，或點選「開啟檔案」。</li>
    <li>選擇縮排方式。</li>
    <li>複製格式化後的 XML，或將其下載。</li>
</ol>

<h2>格式正確的 XML 簡介</h2>
<p>格式正確的 XML 只能有一個根元素，每個標籤都必須關閉，標籤之間不可交錯巢狀，且屬性值必須以引號括住。在文字內容中，字元 <code>&lt;</code> 和 <code>&amp;</code> 必須分別寫成 <code>&amp;lt;</code> 和 <code>&amp;amp;</code>。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

{{-- latex-table-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>從試算表製作 LaTeX 表格</h2>
<p>手動撰寫 LaTeX tabular 時，得一直數 &amp; 符號，還要跳脫各種特殊符號。把 Excel、Google 試算表或 CSV 檔案中的結果貼上，就能取得可直接用於論文或學位論文的表格。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>產生完整的 <code>table</code> 與 <code>tabular</code> 環境。</li>
    <li>跳脫 <code>&amp;</code>、<code>%</code>、<code>$</code>、<code>#</code>、<code>_</code> 等特殊字元。</li>
    <li>將標題列加粗並加上框線，或保持簡潔樣式。</li>
    <li>將欄位靠左、置中或靠右對齊。</li>
</ul>

<h2>使用方式</h2>
<ol>
    <li>從試算表複製儲存格，貼到輸入區。</li>
    <li>選擇對齊方式、標題列與框線設定。</li>
    <li>將 LaTeX 程式碼複製到文件中，並編輯表格標題。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

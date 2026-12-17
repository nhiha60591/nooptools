{{-- excel-to-html page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將試算表儲存格轉換為 HTML 表格</h2>
<p>從 Excel、Google 試算表或 Numbers 複製一個範圍並貼到這裡。你會得到乾淨的 HTML 表格，可以直接放進網頁、電子郵件或 CMS，並附上呈現效果的預覽。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>直接貼上試算表中的儲存格（以定位字元分隔），或使用 CSV。</li>
    <li>可將第一列用作標題列，以 <code>&lt;th&gt;</code> 儲存格呈現，也可以關閉此功能。</li>
    <li>將儲存格內的換行保留為 <code>&lt;br&gt;</code>。</li>
    <li>輸出安全：特殊字元會被跳脫。</li>
</ul>

<h2>如何將 Excel 轉換為 HTML</h2>
<ol>
    <li>在試算表中選取儲存格並複製。</li>
    <li>貼到「輸入」窗格。</li>
    <li>選擇第一列是否為標題列。</li>
    <li>複製 HTML，或下載為檔案。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

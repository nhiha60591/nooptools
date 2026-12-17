{{-- html-to-markdown page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 HTML 轉換為 Markdown</h2>
<p>這個轉換器能把 HTML 轉成易讀的 Markdown。貼上網頁、電子郵件範本或 CMS 匯出的內容，就能取得可直接用在 README、Hugo 或 Jekyll 等靜態網站產生器、維基或文件網站的 Markdown。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>轉換標題、段落、粗體、斜體、連結、圖片、引用和程式碼區塊。</li>
    <li>保留巢狀的項目符號與編號清單，並維持正確的縮排。</li>
    <li>可選擇 CommonMark 或 GitHub 風格 Markdown（GFM）。GFM additionally 支援表格、刪除線和待辦清單。</li>
    <li>開啟電腦中的 .html 檔案，然後複製結果，或下載為 .md 檔案。</li>
    <li>可在 Windows、macOS、Linux、Android 和 iOS 上，使用任何現代瀏覽器操作。</li>
</ul>

<h2>如何將 HTML 轉換為 Markdown</h2>
<ol>
    <li>將 HTML 貼到「輸入」窗格，或點選「開啟檔案」載入 .html 檔案。</li>
    <li>選擇 Markdown 版本：需要表格和待辦清單時選 GitHub 風格 Markdown，若要遵循嚴格標準則選 CommonMark。</li>
    <li>輸入時，Markdown 會即時顯示在「輸出」窗格中。</li>
    <li>點選「複製」即可複製內容，或點選「下載」儲存為 .md 檔案。</li>
</ol>

<h2>它是如何運作的？</h2>
<p>你的 HTML 會由瀏覽器自己的 HTML 解析器處理，也就是顯示網頁時使用的同一個解析器，因此即使是雜亂或不完整的標記，也會像瀏覽器讀取時一樣被解讀。指令碼、樣式和表單會被忽略，且不會執行或下載任何內容。</p>
<p>所有轉換都在你的裝置上完成。你的 HTML 絕不會上傳到我們的伺服器。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

{{-- css-validator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>檢查 CSS 是否有錯誤</h2>
<p>屬性名稱打錯或值寫錯，瀏覽器就會默默略過那一行。這個驗證器會列出每個問題及其行號，讓您在上線前就能修正。</p>

<h2>CSS 驗證器會檢查什麼？</h2>
<ul>
    <li>未知的屬性，例如用 <code>colr</code> 而非 <code>color</code>。</li>
    <li>無效的值，例如 <code>width: 10 px</code>，或 <code>margin</code> 的值過多。</li>
    <li>無效的選取器，以及缺少選取器的規則。</li>
    <li>缺少或多餘的大括號，以及未知的 at-rule。</li>
    <li>現代 CSS：自訂屬性、巢狀語法、<code>@layer</code>、<code>@container</code> 等。</li>
</ul>

<h2>如何驗證 CSS</h2>
<ol>
    <li>將樣式表貼到「輸入」窗格，或開啟一個 <code>.css</code> 檔案。</li>
    <li>閱讀報告：每個問題都會顯示其行號。</li>
    <li>在編輯器中修正這些行，然後重新貼上以確認。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

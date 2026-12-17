{{-- url-encoder page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>編碼與解碼網址</h2>
<p>網址只能包含有限的字元集。空格、重音符號以及 <code>&amp;</code> 或 <code>=</code> 等符號都必須進行百分比編碼，例如空格會變成 <code>%20</code>。使用此工具可以為查詢字串編碼數值，或解碼已編碼的網址以閱讀內容。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>編碼單一數值（網址元件）或完整網址。</li>
    <li>解碼百分比編碼的文字，包括表單資料中用來表示空格的 <code>+</code>。</li>
    <li>編碼或解碼清單：每一行會分別處理。</li>
    <li>點擊「交換」可以還原你剛剛的操作。</li>
</ul>

<h2>如何編碼或解碼網址</h2>
<ol>
    <li>將你的文字或網址貼到「輸入」區。</li>
    <li>選擇「編碼」或「解碼」，以及「網址元件」或「完整網址」。</li>
    <li>複製結果。</li>
</ol>

<h2>網址元件還是完整網址？</h2>
<p>若是要放進網址中的數值，例如搜尋關鍵字，請選擇<strong>網址元件</strong>：它會編碼所有特殊字元，包括 <code>/</code>、<code>?</code> 和 <code>&amp;</code>。若是整個網址，請選擇<strong>完整網址</strong>：它會保留賦予網址結構的字元，讓連結仍然可以正常運作。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

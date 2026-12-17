{{-- base64 page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>編碼與解碼 Base64</h2>
<p>Base64 只使用英文字母、數字、<code>+</code> 和 <code>/</code> 來表示任何資料，因此可以安全地用於電子郵件、JSON、網址和 HTTP 標頭。使用本工具可以將文字編碼為 Base64，或將 Base64 字串解碼回文字。</p>

<h2>這個工具能做什麼？</h2>
<ul>
    <li>將文字編碼為 Base64，也能將 Base64 解碼為文字，完整支援含重音符號、表情符號和非拉丁文字的 UTF-8 內容。</li>
    <li>使用網址安全版本，以 <code>-</code> 和 <code>_</code> 取代 <code>+</code> 和 <code>/</code>，適用於網址和 JWT。</li>
    <li>按一下「交換」，即可將剛編碼的結果解碼，或反過來操作。</li>
</ul>

<h2>如何編碼或解碼 Base64</h2>
<ol>
    <li>將文字或 Base64 字串貼到「輸入」區域。</li>
    <li>選擇「編碼」或「解碼」，如有需要請開啟「網址安全」。</li>
    <li>複製結果。</li>
</ol>

<h2>Base64 不是加密</h2>
<p>任何人都能解碼 Base64，因此切勿用它來隱藏密碼或機密資訊。此外，它會讓資料大約增加三分之一：每 3 個位元組會變成 4 個字元。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

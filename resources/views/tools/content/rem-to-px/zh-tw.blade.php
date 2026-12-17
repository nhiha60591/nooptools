{{-- rem-to-px page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>將 rem 轉換為 px，以及 px 轉換為 rem</h2>
<p>設計稿通常以像素（px）標註尺寸，而 CSS 則常以 rem 撰寫。請使用你網站的基準字型大小，轉換單一數值、數值清單，或整段 CSS。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>透過一個切換鈕，在 rem 轉 px 與 px 轉 rem 之間切換。</li>
    <li>可設定任意基準字型大小；瀏覽器預設為 16px。</li>
    <li>貼上 CSS：文字中的每個數值都會被轉換，其他內容則保持不變。</li>
    <li>一次轉換多個數值，每行一個。</li>
</ul>

<h2>如何將 rem 轉換為 px</h2>
<ol>
    <li>若你的網站不是使用 16px，請先設定基準字型大小。</li>
    <li>將數值或 CSS 貼到「輸入」窗格中。</li>
    <li>使用「交換」即可反向轉換。</li>
</ol>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

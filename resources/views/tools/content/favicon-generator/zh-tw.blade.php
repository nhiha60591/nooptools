{{-- favicon-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>一張圖片，產生網站所需的所有圖示</h2>
<p>Favicon 是顯示在瀏覽器分頁和書籤中的小圖示。手機和搜尋結果則會使用較大的版本。這個工具可以一次幫你全部做好。</p>

<h2>如何在網站中加入 favicon</h2>
<ol>
    <li>將圖片拖曳到輸入區，或點一下輸入區來選擇檔案。</li>
    <li>輸入網站名稱；如果不想要透明背景，請選擇一個背景顏色。</li>
    <li>按下「下載」，然後解壓縮檔案。</li>
    <li>將這些圖示上傳到網站的根目錄。</li>
    <li>在每個頁面的 <code>&lt;head&gt;</code> 中貼上 HTML 程式碼。</li>
</ol>

<h2>各個檔案的用途</h2>
<table>
    <thead>
        <tr><th>檔案</th><th>使用位置</th></tr>
    </thead>
    <tbody>
        <tr><td><code>favicon.ico</code></td><td>瀏覽器分頁、書籤及舊版瀏覽器</td></tr>
        <tr><td><code>favicon-16x16.png</code>、<code>favicon-32x32.png</code></td><td>瀏覽器分頁</td></tr>
        <tr><td><code>apple-touch-icon.png</code></td><td>iPhone 與 iPad 的主畫面</td></tr>
        <tr><td><code>icon-192.png</code>、<code>icon-512.png</code></td><td>Android 的主畫面</td></tr>
        <tr><td><code>site.webmanifest</code></td><td>告訴 Android 要使用哪些圖示</td></tr>
    </tbody>
</table>

<h2>要不要使用透明背景？</h2>
<p>透明的圖示在瀏覽器分頁中看起來很好看。但在 iPhone 上，透明的部分會變成黑色，所以如果你在意這點，請選擇一個背景顏色。</p>

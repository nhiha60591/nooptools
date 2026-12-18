{{-- qr-code-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用任何文字建立 QR Code</h2>
<p>QR Code 是一種方形條碼,手機相機就能讀取。掃描後可以開啟網站、連上 Wi-Fi 網路、儲存聯絡人,或顯示一段訊息。輸入或貼上內容後,QR Code 會立即產生,隨時可以下載。</p>
<p>這裡產生的是靜態 QR Code:內容直接存放在圖案本身,永不過期、沒有掃描次數限制,也不會讓使用者經過追蹤連結。所有處理都在瀏覽器中完成,您輸入的任何內容都不會傳送到我們的伺服器。</p>

<h2>使用方式</h2>
<ol>
    <li>在左側貼上連結或輸入文字。若要建立 Wi-Fi、聯絡人等內容,請使用下方的其中一種格式。</li>
    <li>印刷與設計工具請選擇 <strong>SVG</strong>,文件、聊天與網站則選擇 <strong>PNG</strong>。</li>
    <li>設定 <strong>尺寸 (px)</strong> 與 QR Code 周圍的<strong>邊界</strong>。</li>
    <li>自訂樣式:選擇<strong>圓點</strong>、<strong>角落</strong>與<strong>角落圓點</strong>的形狀,挑選<strong>顏色</strong>與<strong>背景</strong>,也可以加入您的<strong>標誌</strong>。</li>
    <li>按一下<strong>下載</strong>即可儲存圖片,或按<strong>複製</strong>來複製 SVG 標記或 PNG 資料 URL。</li>
    <li>在列印或分享之前,請先用手機掃描確認。</li>
</ol>

<h2>QR Code 可以放入哪些內容</h2>
<p>手機能辨識這些格式,並提供對應的操作,例如連上網路或撥打電話。</p>
<table>
    <thead>
        <tr><th>類型</th><th>要輸入的文字</th></tr>
    </thead>
    <tbody>
        <tr><td>網站</td><td><code>https://example.com</code></td></tr>
        <tr><td>Wi-Fi 網路</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>電子郵件</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>撥打電話</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>簡訊</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>位置</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>聯絡人名片</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>純文字</td><td>任何文字,任何語言皆可</td></tr>
    </tbody>
</table>
<p>Wi-Fi 的部分,WPA 與 WPA2 網路請使用 <code>T:WPA</code>,較舊的網路使用 <code>T:WEP</code>,開放網路則使用 <code>T:nopass</code>。網路名稱或密碼中如有 <code>;</code>、<code>,</code>、<code>:</code> 或 <code>\</code>,請在前面加上反斜線。</p>

<h2>自訂 QR Code 樣式</h2>
<table>
    <thead>
        <tr><th>選項</th><th>可選項目</th></tr>
    </thead>
    <tbody>
        <tr><td>圓點</td><td>方形、圓角(相鄰的點會連成平滑的形狀)或圓點(圓形點)</td></tr>
        <tr><td>角落</td><td>四個角落中三個大方框的形狀:方形、圓角或圓形</td></tr>
        <tr><td>角落圓點</td><td>每個角落方框內圓點的形狀:方形、圓角或圓形</td></tr>
        <tr><td>透明背景</td><td>讓背景保持空白,方便您把 QR Code 放在自己的設計上</td></tr>
        <tr><td>標誌</td><td>使用裝置中的圖片,放在中央的小底板上;<strong>標誌大小 (%)</strong> 可設定其寬度</td></tr>
    </tbody>
</table>
<p>加入標誌後,QR Code 一律會使用高容錯率,因此即使標誌遮住一部分,仍然可以讀取。您的標誌只會在瀏覽器中讀取,不會被上傳。</p>

<h2>容錯率等級</h2>
<p>QR Code 會儲存額外的復原資料,因此即使部分圖案受損或被遮住,仍可讀取。等級越高越穩固,但 QR Code 也會越密集。</p>
<table>
    <thead>
        <tr><th>等級</th><th>可復原比例</th><th>最適合</th></tr>
    </thead>
    <tbody>
        <tr><td>低</td><td>約 7%</td><td>在螢幕上顯示的長文字</td></tr>
        <tr><td>中</td><td>約 15%</td><td>大多數用途</td></tr>
        <tr><td>四分位</td><td>約 25%</td><td>可能會磨損的印刷 QR Code</td></tr>
        <tr><td>高</td><td>約 30%</td><td>小尺寸印刷、粗糙表面,或上方放有標誌</td></tr>
    </tbody>
</table>

<h2>讓 QR Code 每次都能掃描成功的訣竅</h2>
<ul>
    <li>保持強烈對比:淺色背景搭配深色 QR Code。反相或顏色過淺的 QR Code 在許多手機上都無法掃描。</li>
    <li>使用透明背景時,請把 QR Code 放在淺色、單純的區域,不要放在照片或深色上。</li>
    <li>QR Code 周圍至少留出 4 個模組寬的邊界。掃描器需要這圈留白區域才能找到它。</li>
    <li>列印寬度至少 2 公分(0.8 英吋);如果要從遠處掃描,請印得更大。</li>
    <li>內容越短,QR Code 越簡單。請使用短連結,而不是帶有追蹤參數的長網址。</li>
    <li>大尺寸列印時請使用 SVG,邊緣才會保持銳利。</li>
</ul>

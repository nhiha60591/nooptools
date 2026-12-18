{{-- vietnam-bank-qr-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用 QR Code 收取銀行轉帳款項</h2>
<p>VietQR 是越南由 NAPAS 營運的全國銀行轉帳 QR Code 標準。付款人用銀行 App 掃描您的 QR Code 後，就會看到已自動填好的銀行、帳號與戶名，確認即可完成轉帳。不會輸入錯誤，QR Code 本身也不收取任何費用。</p>
<p>這個工具直接在您的瀏覽器中製作 VietQR QR Code。您的帳號與金額絕不會傳送到我們的伺服器，QR Code 也不會過期。</p>

<h2>使用方式</h2>
<ol>
    <li>選擇您的<strong>銀行</strong>，並輸入<strong>帳號</strong>。</li>
    <li>選擇<strong>類型</strong>：<strong>靜態</strong>由付款人自行輸入金額，<strong>動態</strong>則會包含金額。</li>
    <li>若要產生動態 QR Code，請輸入<strong>金額 (VND)</strong>。</li>
    <li>也可以選擇性加上<strong>交易編號</strong>（例如訂單或發票編號）與<strong>轉帳備註</strong>。</li>
    <li>選擇<strong>圓點</strong>與<strong>邊角</strong>樣式、<strong>顏色</strong>，以及圖片<strong>格式</strong>。</li>
    <li>點選<strong>下載</strong>，分享之前請先用自己的銀行 App 掃描 QR Code，確認資訊無誤。</li>
</ol>

<h2>靜態還是動態？</h2>
<table>
    <thead>
        <tr><th></th><th>靜態</th><th>動態</th></tr>
    </thead>
    <tbody>
        <tr><td>包含內容</td><td>銀行與帳號</td><td>銀行、帳號與金額</td></tr>
        <tr><td>金額</td><td>由付款人輸入</td><td>已為付款人填好</td></tr>
        <tr><td>最適合</td><td>店面櫃台的立牌、攤位或小費罐</td><td>發票、網路訂單、房租與分攤帳單</td></tr>
        <tr><td>重複使用</td><td>列印一次，每筆付款都能使用</td><td>每個金額都要產生新的 QR Code</td></tr>
    </tbody>
</table>
<p>兩種類型都可以加上交易編號與轉帳備註。交易編號會加在備註的開頭，因此會顯示在您的銀行對帳單中，方便您將每筆付款對應到訂單。</p>

<h2>VietQR QR Code 裡有什麼</h2>
<p>QR Code 裡存放的是全球銀行通用的 EMVCo 格式文字，包含以下欄位：</p>
<ul>
    <li>VietQR 機制識別碼，以及銀行的 6 位數銀行識別碼 (BIN)，例如 Vietcombank 為 <code>970436</code>。</li>
    <li>您的帳號，以及轉帳至帳戶的服務代碼。</li>
    <li>幣別（越南盾）與國家（越南）。</li>
    <li>動態 QR Code 會包含金額。</li>
    <li>若您有加上交易編號與轉帳備註，交易編號會放在參考欄位，備註則放在備註欄位。</li>
    <li>檢查碼，讓銀行 App 能判斷 QR Code 是否受損或被更改。</li>
</ul>

<h2>小提醒</h2>
<ul>
    <li>新的 QR Code 請務必先用自己的銀行 App 掃描，並確認顯示的戶名。</li>
    <li>請使用銀行 App 中的帳號，而不是卡號。</li>
    <li>轉帳備註請保持簡短且不含重音符號，重音符號會自動移除。</li>
    <li>列印靜態 QR Code 放在櫃台時，寬度至少 3 公分，並保持平整乾淨。</li>
</ul>

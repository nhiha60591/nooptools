{{-- vietnam-bank-qr-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用 QR Code 收取銀行轉帳款項</h2>
<p>越南各家銀行的轉帳共用同一套 QR Code 標準，由越南國家支付網路 NAPAS 負責營運。付款人在銀行 App 中掃描您的 QR Code，就會自動帶入您的銀行、帳號與戶名，確認後即可完成轉帳。不會輸入錯誤，QR Code 本身也不收取任何費用。</p>
<p>這個工具會直接在您的瀏覽器中製作銀行轉帳 QR Code。您的帳號與金額絕不會傳送到我們的伺服器，QR Code 也不會過期。</p>

<h2>使用方式</h2>
<ol>
    <li>選擇您的<strong>銀行</strong>，並輸入<strong>帳號</strong>。</li>
    <li>選擇<strong>類型</strong>：選<strong>靜態</strong>讓付款人自行輸入金額，選<strong>動態</strong>則會把金額一併放進 QR Code。</li>
    <li>若要製作動態 QR Code，請輸入<strong>金額（VND）</strong>。</li>
    <li>也可以選擇性地加入<strong>交易編號</strong>（例如訂單或發票編號）與<strong>轉帳備註</strong>。</li>
    <li>選擇<strong>圓點</strong>與<strong>邊角</strong>樣式、<strong>顏色</strong>，以及圖片<strong>格式</strong>。</li>
    <li>點選<strong>下載</strong>，分享前請先用您自己的銀行 App 掃描 QR Code，確認資訊無誤。</li>
</ol>

<h2>靜態還是動態？</h2>
<table>
    <thead>
        <tr><th></th><th>靜態</th><th>動態</th></tr>
    </thead>
    <tbody>
        <tr><td>包含內容</td><td>銀行與帳號</td><td>銀行、帳號與金額</td></tr>
        <tr><td>金額</td><td>由付款人輸入</td><td>自動帶入給付款人</td></tr>
        <tr><td>適用情境</td><td>店面櫃檯的立牌、攤位或小費罐</td><td>發票、網路訂單、房租與分攤帳單</td></tr>
        <tr><td>重複使用</td><td>列印一次，每筆付款都能用</td><td>每個金額都要製作新的 QR Code</td></tr>
    </tbody>
</table>
<p>兩種類型都可以加入交易編號與轉帳備註。交易編號會加在備註的開頭，因此會顯示在您的銀行對帳單上，方便您將每筆款項對應到訂單。</p>

<h2>銀行轉帳 QR Code 裡有什麼</h2>
<p>QR Code 中的文字採用全球銀行通用的 EMVCo 格式，包含下列欄位：</p>
<ul>
    <li>NAPAS 機制 ID，以及銀行 6 位數的銀行識別碼（BIN），例如 Vietcombank 為 <code>970436</code>。</li>
    <li>您的帳號，以及轉帳至帳戶的服務代碼。</li>
    <li>幣別（越南盾）與國家（越南）。</li>
    <li>若是動態 QR Code，則包含金額。</li>
    <li>若有加入，則包含放在參考欄位的交易編號，以及轉帳備註。</li>
    <li>檢查碼，讓銀行 App 能判斷 QR Code 是否損毀或遭到更改。</li>
</ul>

<h2>小提醒</h2>
<ul>
    <li>新的 QR Code 請務必先用自己的銀行 App 掃描，並確認顯示的戶名。</li>
    <li>請使用銀行 App 中的帳號，而不是卡號。</li>
    <li>轉帳備註請簡短且不含重音符號，重音符號會自動移除。</li>
    <li>若要列印靜態 QR Code 放在櫃檯，寬度至少要有 3 公分，並保持平整乾淨。</li>
</ul>

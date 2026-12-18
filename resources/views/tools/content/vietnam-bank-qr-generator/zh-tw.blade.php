{{-- vietqr-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>用 QR Code 收取銀行轉帳款項</h2>
<p>VietQR 是越南由 NAPAS 營運的全國性銀行轉帳 QR Code 標準。付款人在網路銀行 App 中掃描你的 QR Code,就會看到已自動填入的銀行、帳號與戶名,確認後即可完成轉帳。不會輸入錯誤,QR Code 本身也不收取任何費用。</p>
<p>本工具直接在瀏覽器中製作 VietQR QR Code。你的帳號和金額不會傳送到我們的伺服器,QR Code 也不會過期。</p>

<h2>使用方式</h2>
<ol>
    <li>選擇<strong>銀行</strong>,並輸入<strong>帳號</strong>。</li>
    <li>選擇<strong>類型</strong>:<strong>靜態</strong>由付款人自行輸入金額,<strong>動態</strong>則會內含金額。</li>
    <li>若要產生動態 QR Code,請輸入<strong>金額(VND)</strong>。</li>
    <li>也可以選擇加上<strong>交易編號</strong>(例如訂單或發票號碼)以及<strong>轉帳備註</strong>。</li>
    <li>選擇<strong>圓點</strong>與<strong>角落</strong>樣式、<strong>顏色</strong>,以及圖片<strong>格式</strong>。</li>
    <li>按一下<strong>下載</strong>,並在分享之前,先用你自己的銀行 App 掃描 QR Code,確認內容正確。</li>
</ol>

<h2>靜態還是動態?</h2>
<table>
    <thead>
        <tr><th></th><th>靜態</th><th>動態</th></tr>
    </thead>
    <tbody>
        <tr><td>包含內容</td><td>銀行與帳號</td><td>銀行、帳號與金額</td></tr>
        <tr><td>金額</td><td>由付款人輸入</td><td>已為付款人填入</td></tr>
        <tr><td>適合用於</td><td>店面櫃檯的立牌、攤位或小費罐</td><td>發票、網路訂單、房租與分攤帳單</td></tr>
        <tr><td>重複使用</td><td>印一次,每筆付款都能用</td><td>每個金額都要製作新的 QR Code</td></tr>
    </tbody>
</table>
<p>兩種類型都可以加上交易編號與轉帳備註。交易編號會加在備註的開頭,因此會顯示在你的銀行對帳單上,方便你把每筆款項對應到訂單。</p>

<h2>VietQR QR Code 裡有什麼</h2>
<p>QR Code 中儲存的是全球銀行通用的 EMVCo 格式文字,包含以下欄位:</p>
<ul>
    <li>VietQR 機制 ID 與銀行的 6 位數銀行識別碼(BIN),例如 Vietcombank 為 <code>970436</code>。</li>
    <li>你的帳號,以及轉帳至帳戶的服務代碼。</li>
    <li>幣別(越南盾)與國家(越南)。</li>
    <li>若為動態 QR Code,則包含金額。</li>
    <li>若有填寫,參考欄位中會含有交易編號,以及轉帳備註。</li>
    <li>檢查碼,讓銀行 App 能判斷 QR Code 是否受損或被修改。</li>
</ul>

<h2>小提醒</h2>
<ul>
    <li>新的 QR Code 請務必先用自己的銀行 App 掃描,並檢查顯示的戶名。</li>
    <li>請使用銀行 App 中的帳號,而不是卡號。</li>
    <li>轉帳備註請盡量簡短且不含重音符號,重音符號會自動移除。</li>
    <li>列印靜態 QR Code 放在櫃檯時,寬度至少 3 公分,並保持平整乾淨。</li>
</ul>

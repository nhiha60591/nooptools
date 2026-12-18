{{-- 2fa-code-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>從密鑰取得 2FA 驗證碼</h2>
<p>雙重驗證（2FA）會要求輸入每 30 秒更換一次的 6 位數驗證碼。驗證器應用程式會根據密鑰產生這組驗證碼，本工具也是如此。只要貼上密鑰，就會顯示目前的驗證碼，以及距離下一組驗證碼的倒數計時。</p>
<p>所有運算都在您的瀏覽器中進行。您的密鑰不會傳送到我們的伺服器，也不會被儲存。</p>

<h2>使用方式</h2>
<ol>
    <li>從您正在設定的網站或備份中複製 2FA 密鑰。</li>
    <li>貼到左側。您也可以貼上 <code>otpauth://</code> 連結，或貼上多組密鑰（每行一組）。</li>
    <li>請在倒數結束前複製驗證碼。新的驗證碼會自動出現。</li>
    <li>只有在網站要求非標準設定時，才需要變更<strong>位數</strong>、<strong>週期（秒）</strong>或<strong>演算法</strong>。</li>
</ol>

<h2>可以貼上的內容</h2>
<table>
    <thead>
        <tr><th>輸入內容</th><th>範例</th></tr>
    </thead>
    <tbody>
        <tr><td>密鑰</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>含空格的密鑰</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>來自 QR code 的 otpauth:// 連結</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p><code>otpauth://</code> 連結中的設定（例如位數或週期）優先於選項設定。</p>

<h2>2FA 驗證碼的運作原理</h2>
<p>驗證碼遵循 TOTP 標準（RFC 6238），Google Authenticator、Microsoft Authenticator、Authy 及大多數網站都採用此標準。</p>
<ol>
    <li>密鑰會從 Base32 解碼為位元組，由您和網站共同持有。</li>
    <li>目前時間會以 30 秒為一個時間步長切分，因此每個人取得的步數都相同。</li>
    <li>以密鑰為金鑰，對步數計算 HMAC-SHA1，再截取成 6 位數字。</li>
    <li>網站會進行相同的計算。若數字相符，您就能登入。</li>
</ol>
<p>由於只需要時間和密鑰，驗證碼在離線時也能使用。不過，您裝置的時鐘必須正確。</p>

<h2>妥善保管您的密鑰</h2>
<ul>
    <li>2FA 密鑰和密碼一樣敏感。任何取得密鑰的人都能產生您的驗證碼。</li>
    <li>請將備份存放在密碼管理工具或加密筆記中，切勿以明文透過電子郵件或聊天軟體傳送。</li>
    <li>只在像本工具這樣於瀏覽器中執行的工具貼上密鑰。</li>
</ul>

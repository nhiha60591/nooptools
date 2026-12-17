{{-- jwt-decoder page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>解碼 JSON Web Token</h2>
<p>JWT 由三個以點號分隔的 Base64URL 部分組成：標頭、含聲明的酬載，以及簽章。貼上權杖，即可把標頭與酬載以格式化的 JSON 顯示，並檢查它何時到期。</p>

<h2>這個 JWT 解碼器能做什麼？</h2>
<ul>
    <li>以格式化的 JSON 讀取標頭（演算法與權杖類型）和酬載。</li>
    <li>以易讀的日期查看簽發時間、生效時間與到期時間，並清楚標示已過期或仍有效的狀態。</li>
    <li>貼上完整的 <code>Authorization</code> 標頭：系統會自動移除 <code>Bearer</code> 前綴。</li>
</ul>

<h2>如何解碼 JWT</h2>
<ol>
    <li>將權杖貼到輸入區，或點選「範例」。</li>
    <li>在輸出區查看標頭、酬載與時間聲明。</li>
</ol>

<h2>常見的 JWT 聲明</h2>
<table>
    <thead><tr><th>聲明</th><th>意義</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>主體：權杖所屬的對象，通常是使用者 ID</td></tr>
        <tr><td><code>iss</code></td><td>簽發者：建立權杖的一方</td></tr>
        <tr><td><code>aud</code></td><td>接收對象：權杖預定給誰使用</td></tr>
        <tr><td><code>iat</code></td><td>簽發時間：權杖建立的時間</td></tr>
        <tr><td><code>nbf</code></td><td>生效時間：在此時間之前，權杖無效</td></tr>
        <tr><td><code>exp</code></td><td>到期時間：在此時間之後，權杖無效</td></tr>
    </tbody>
</table>

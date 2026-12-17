{{-- uuid-generator page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>產生 UUID 與 ULID</h2>
<p>為資料庫列、API 資源、檔案和測試資料建立唯一的 ID。一次最多可產生 500 組，並以每行一個的清單格式複製。</p>

<h2>這個產生器能做什麼？</h2>
<ul>
    <li>產生隨機的 UUID v4、依時間排序的 UUID v7 或 ULID 值。</li>
    <li>一次建立 1 到 500 組 ID，可選擇小寫或大寫。</li>
    <li>使用瀏覽器的安全隨機數產生器取得 ID。</li>
</ul>

<h2>如何產生 UUID</h2>
<ol>
    <li>選擇類型，以及需要的數量。</li>
    <li>點選「產生」以取得新的一批。</li>
    <li>複製清單，或下載為文字檔。</li>
</ol>

<h2>UUID v4、UUID v7 還是 ULID？</h2>
<table>
    <thead><tr><th>類型</th><th>範例</th><th>最適合</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>一般用途，不需要排序時</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>資料庫主鍵：新的 ID 會排在較舊的 ID 之後，能讓索引保持快速</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>簡短、可排序的 ID，容易閱讀，也適合用在網址中</td></tr>
    </tbody>
</table>

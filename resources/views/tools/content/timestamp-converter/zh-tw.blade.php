{{-- timestamp-converter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>轉換 Unix 時間戳記與日期</h2>
<p>Unix 時間戳記是從 1970 年 1 月 1 日 00:00 UTC 起算的秒數。日誌、資料庫與 API 常用它，因為它很短，而且不含時區資訊。這個工具可以把時間戳記轉換成易讀的日期，也可以把日期轉回時間戳記。</p>

<h2>這個轉換器能做什麼？</h2>
<ul>
    <li>貼上 Unix 秒、Unix 毫秒，或像 <code>2026-01-31T09:00:00Z</code> 這樣的日期。</li>
    <li>一次查看秒、毫秒、ISO 8601、UTC 以及你所在時區的時間。</li>
    <li>查看該時間點距今多久，或還有多久才會到來。</li>
</ul>

<h2>如何轉換時間戳記</h2>
<ol>
    <li>將時間戳記或日期貼入「輸入」窗格。點選「範例」可試用一組範例。</li>
    <li>在「輸出」窗格查看各種格式，並複製你需要的那一個。</li>
</ol>

<h2>時間戳記格式</h2>
<table>
    <thead><tr><th>格式</th><th>範例</th><th>使用對象</th></tr></thead>
    <tbody>
        <tr><td>Unix 秒（10 位數）</td><td><code>1767225600</code></td><td>大多數資料庫、PHP、Python、JWT</td></tr>
        <tr><td>Unix 毫秒（13 位數）</td><td><code>1767225600000</code></td><td>JavaScript、Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>

{{-- text-diff page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>找出兩段文字之間的差異</h2>
<p>比較合約、文章、清單或程式碼的兩個版本。新增與刪除的行會以顏色標示，變更的字詞也會清楚突顯。</p>

<h2>如何比較兩段文字</h2>
<ol>
    <li>將第一個版本貼到<strong>原始文字</strong>。</li>
    <li>將第二個版本貼到<strong>變更後文字</strong>。</li>
    <li>開啟<strong>忽略大小寫</strong>或<strong>忽略空白</strong>，即可隱藏細微的差異。</li>
    <li>查看結果，或下載為 .diff 檔案。</li>
</ol>

<h2>如何閱讀比對結果</h2>
<table>
    <thead>
        <tr><th>標記</th><th>意義</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>該行只出現在原始文字中</td></tr>
        <tr><td><code>+</code></td><td>該行只出現在變更後文字中</td></tr>
        <tr><td>無標記</td><td>該行在兩段文字中都有</td></tr>
    </tbody>
</table>
<p>被修改過的行會出現兩次：一次標示為移除，一次標示為新增。左側的數字是該行在各段文字中的行號。</p>

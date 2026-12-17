{{-- sql-formatter page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>格式化 SQL 查詢</h2>
<p>把程式碼、ORM 日誌或慢查詢報告中一長串單行的查詢貼上來，就能得到每個子句獨占一行的整潔 SQL。易讀的 SQL 更方便審查、除錯，也更容易貼進 Pull Request。</p>

<h2>這個 SQL 格式化工具能做什麼？</h2>
<ul>
    <li>依標準 SQL、MySQL、PostgreSQL、SQLite、SQL Server 或 Oracle PL/SQL 格式化。</li>
    <li>關鍵字可用大寫或小寫書寫，也可以保留原本的寫法。</li>
    <li>縮排可選 2 個空格、4 個空格或定位字元（Tab）。</li>
    <li>可一次格式化多個以分號分隔的陳述式。</li>
</ul>

<h2>如何格式化 SQL</h2>
<ol>
    <li>將 SQL 貼到「輸入」窗格，或點選「開啟檔案」載入 <code>.sql</code> 檔案。</li>
    <li>選擇資料庫使用的方言、關鍵字大小寫和縮排方式。</li>
    <li>複製結果，或下載為 <code>.sql</code> 檔案。</li>
</ol>

<h2>注意事項</h2>
<p>格式化工具只會調整空白與關鍵字的大小寫。它不會執行你的查詢，也不會連接任何資料庫，因此無法判斷資料表或欄位是否存在。</p>

<h2>範例</h2>
<x-tool-example :tool="$tool" />

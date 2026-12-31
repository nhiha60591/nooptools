{{-- cron-explainer page content (zh-tw). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>一眼看懂 cron 排程</h2>
<p>貼上 crontab 中的一行,有沒有包含指令都可以。你會看到每個欄位的含義,以及接下來的五次執行時間。也可以加入多行,一次檢查多個排程。</p>

<h2>常見排程</h2>
<table>
    <thead>
        <tr><th>排程</th><th>執行時間</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>每 5 分鐘</td></tr>
        <tr><td><code>0 * * * *</code></td><td>每小時整點</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>週一至週五的 8:30</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>每個月 1 日的午夜</td></tr>
        <tr><td><code>@weekly</code></td><td>每週日的午夜</td></tr>
    </tbody>
</table>

<h2>確認伺服器的時區</h2>
<p>這裡顯示的執行時間使用的是你自己的時區,而 cron 使用的是伺服器的時區,通常是 UTC,因此工作實際執行的時間,對你來說可能會是不同的時刻。</p>

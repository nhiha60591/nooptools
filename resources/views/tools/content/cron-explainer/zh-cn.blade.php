{{-- cron-explainer page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>一眼看懂 cron 计划</h2>
<p>粘贴 crontab 中的一行,带不带命令都可以。你会看到每个字段的含义,以及接下来的五次运行时间。添加更多行,即可一次检查多个计划。</p>

<h2>常见计划</h2>
<table>
    <thead>
        <tr><th>计划</th><th>运行时间</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>每 5 分钟一次</td></tr>
        <tr><td><code>0 * * * *</code></td><td>每小时整点</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>周一至周五 8:30</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>每月 1 日午夜</td></tr>
        <tr><td><code>@weekly</code></td><td>每周日午夜</td></tr>
    </tbody>
</table>

<h2>检查服务器的时区</h2>
<p>这里显示的运行时间使用的是你自己的时区,而 cron 使用的是服务器的时区,通常是 UTC,因此任务在你所在时区的运行时刻可能不同。</p>

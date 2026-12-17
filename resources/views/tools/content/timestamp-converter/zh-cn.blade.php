{{-- timestamp-converter page content (zh-cn). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Unix 时间戳与日期互相转换</h2>
<p>Unix 时间戳记录的是自 1970 年 1 月 1 日 00:00 UTC 起经过的秒数。日志、数据库和 API 常用它，因为它简短且不含时区。本工具可将时间戳转换为易读的日期，也可将日期转换回时间戳。</p>

<h2>这个转换器能做什么？</h2>
<ul>
    <li>粘贴 Unix 秒、Unix 毫秒或日期，例如 <code>2026-01-31T09:00:00Z</code>。</li>
    <li>同时查看以秒、毫秒、ISO 8601、UTC 和你所在时区表示的时间。</li>
    <li>查看该时刻距今已过去多久，或距今还有多久。</li>
</ul>

<h2>如何转换时间戳</h2>
<ol>
    <li>将时间戳或日期粘贴到“输入”窗格中。点击“示例”即可试用。</li>
    <li>在“输出”窗格中查看各种格式，并复制你需要的那一个。</li>
</ol>

<h2>时间戳格式</h2>
<table>
    <thead><tr><th>格式</th><th>示例</th><th>使用场景</th></tr></thead>
    <tbody>
        <tr><td>Unix 秒（10 位）</td><td><code>1767225600</code></td><td>大多数数据库、PHP、Python、JWT</td></tr>
        <tr><td>Unix 毫秒（13 位）</td><td><code>1767225600000</code></td><td>JavaScript、Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>JSON API</td></tr>
    </tbody>
</table>

{{-- timestamp-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi Unix timestamp và ngày giờ</h2>
<p>Unix timestamp là số giây tính từ 00:00 UTC ngày 1 tháng 1 năm 1970. Log, cơ sở dữ liệu và API thường dùng nó vì ngắn gọn và không phụ thuộc múi giờ. Công cụ này đổi timestamp thành ngày giờ dễ đọc, và đổi ngày giờ ngược lại thành timestamp.</p>

<h2>Công cụ chuyển đổi làm được gì?</h2>
<ul>
    <li>Nhận giây Unix, mili giây Unix hoặc một ngày giờ như <code>2026-01-31T09:00:00Z</code>.</li>
    <li>Hiện cùng lúc thời điểm dưới dạng giây, mili giây, ISO 8601, UTC và múi giờ của bạn.</li>
    <li>Cho biết thời điểm đó cách đây bao lâu, hoặc còn bao lâu nữa.</li>
</ul>

<h2>Cách chuyển đổi timestamp</h2>
<ol>
    <li>Dán timestamp hoặc ngày giờ vào ô Đầu vào. Bấm Ví dụ để thử.</li>
    <li>Xem mọi định dạng ở ô Kết quả và sao chép định dạng bạn cần.</li>
</ol>

<h2>Các định dạng timestamp</h2>
<table>
    <thead><tr><th>Định dạng</th><th>Ví dụ</th><th>Thường dùng trong</th></tr></thead>
    <tbody>
        <tr><td>Giây Unix (10 chữ số)</td><td><code>1767225600</code></td><td>Hầu hết cơ sở dữ liệu, PHP, Python, JWT</td></tr>
        <tr><td>Mili giây Unix (13 chữ số)</td><td><code>1767225600000</code></td><td>JavaScript, Java</td></tr>
        <tr><td>ISO 8601</td><td><code>2026-01-01T00:00:00.000Z</code></td><td>API JSON</td></tr>
    </tbody>
</table>

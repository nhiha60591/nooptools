{{-- cron-explainer page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Đọc lịch cron trong nháy mắt</h2>
<p>Dán một dòng từ crontab của bạn, có hoặc không kèm lệnh. Bạn sẽ thấy ý nghĩa của từng trường và năm lần chạy tiếp theo. Thêm nhiều dòng để kiểm tra nhiều lịch cùng lúc.</p>

<h2>Các lịch thường dùng</h2>
<table>
    <thead>
        <tr><th>Lịch</th><th>Thời gian chạy</th></tr>
    </thead>
    <tbody>
        <tr><td><code>*/5 * * * *</code></td><td>Mỗi 5 phút</td></tr>
        <tr><td><code>0 * * * *</code></td><td>Mỗi giờ, vào đúng đầu giờ</td></tr>
        <tr><td><code>30 8 * * 1-5</code></td><td>Lúc 8:30, từ thứ Hai đến thứ Sáu</td></tr>
        <tr><td><code>0 0 1 * *</code></td><td>Lúc nửa đêm vào ngày đầu tiên của mỗi tháng</td></tr>
        <tr><td><code>@weekly</code></td><td>Lúc nửa đêm vào mỗi Chủ nhật</td></tr>
    </tbody>
</table>

<h2>Kiểm tra múi giờ của máy chủ</h2>
<p>Thời gian chạy ở đây được tính theo múi giờ của bạn. Cron dùng múi giờ của máy chủ, thường là UTC, nên công việc có thể chạy vào một giờ khác so với giờ của bạn.</p>

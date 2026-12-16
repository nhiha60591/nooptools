{{-- data-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi giữa JSON, YAML, XML và CSV</h2>
<p>Chuyển dữ liệu giữa các định dạng mà không cần viết script. Đổi phản hồi JSON từ API sang YAML cho tệp cấu hình, tệp CSV xuất ra sang JSON cho ứng dụng, hoặc một XML feed sang JSON để dễ xử lý.</p>

<h2>Công cụ chuyển đổi làm được gì?</h2>
<ul>
    <li>Chuyển theo mọi chiều giữa JSON, YAML, XML và CSV.</li>
    <li>Bấm Đảo chiều để dùng kết quả làm đầu vào và đổi ngược chiều chuyển đổi.</li>
    <li>Số và giá trị true/false trong CSV và XML trở thành số và boolean thật trong JSON và YAML.</li>
    <li>Báo lỗi rõ ràng kèm số dòng khi tệp CSV sai định dạng.</li>
    <li>Tải kết quả về với đúng đuôi tệp.</li>
</ul>

<h2>Cách chuyển đổi dữ liệu</h2>
<ol>
    <li>Dán dữ liệu vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Chọn định dạng Từ và Sang.</li>
    <li>Sao chép kết quả hoặc tải về.</li>
</ol>

<h2>Nên dùng định dạng nào?</h2>
<table>
    <thead><tr><th>Định dạng</th><th>Phù hợp nhất cho</th></tr></thead>
    <tbody>
        <tr><td>JSON</td><td>API và ứng dụng web</td></tr>
        <tr><td>YAML</td><td>Tệp cấu hình do người chỉnh sửa, như Docker Compose, Kubernetes và pipeline CI</td></tr>
        <tr><td>XML</td><td>API cũ, feed và tài liệu có thuộc tính</td></tr>
        <tr><td>CSV</td><td>Bảng cho các phần mềm bảng tính như Excel và Google Sheets</td></tr>
    </tbody>
</table>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

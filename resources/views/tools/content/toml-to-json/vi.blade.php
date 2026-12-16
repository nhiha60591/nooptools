{{-- toml-to-json page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển TOML sang JSON</h2>
<p>Đọc cấu hình TOML từ mã chỉ hiểu JSON, hoặc xem Cargo.toml, pyproject.toml dưới dạng dữ liệu. Dán TOML để nhận JSON đã định dạng.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Chuyển bảng, bảng lồng nhau và mảng bảng.</li>
    <li>Đổi ngày giờ TOML thành chuỗi ISO 8601.</li>
    <li>Xem lỗi kèm dòng và cột.</li>
    <li>Chọn 2 dấu cách, 4 dấu cách hoặc Tab cho JSON.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán TOML vào ô Đầu vào, hoặc mở tệp <code>.toml</code>.</li>
    <li>Chọn kiểu thụt lề.</li>
    <li>Sao chép JSON hoặc tải về.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

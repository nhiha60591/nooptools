{{-- toml-validator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kiểm tra tệp cấu hình TOML</h2>
<p>TOML là định dạng cấu hình của Cargo, pyproject.toml, Hugo và nhiều công cụ khác. Chỉ thiếu một dấu nháy hay trùng một khóa cũng có thể làm hỏng bản build. Dán tệp vào đây để tìm lỗi nhanh.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Kiểm tra cú pháp theo TOML 1.0.</li>
    <li>Xem đúng dòng và cột của lỗi đầu tiên.</li>
    <li>Phát hiện khóa trùng, ngày sai, chuỗi hoặc mảng chưa đóng.</li>
    <li>Đếm số bảng và khóa khi tệp hợp lệ.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán TOML vào ô Đầu vào, hoặc mở tệp <code>.toml</code>.</li>
    <li>Đọc kết quả: hợp lệ, hoặc lỗi kèm dòng và cột.</li>
    <li>Sửa dòng đó và kiểm tra lại.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

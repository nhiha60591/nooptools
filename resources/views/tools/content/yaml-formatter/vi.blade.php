{{-- yaml-formatter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Định dạng YAML gọn gàng, đáng tin cậy</h2>
<p>YAML phụ thuộc vào thụt lề, nên chỉ cần sai một dấu cách cũng có thể làm hỏng tệp cấu hình. Công cụ này kiểm tra tệp và ghi lại với thụt lề đồng đều, không thay đổi bất kỳ giá trị nào.</p>

<h2>Cách định dạng YAML</h2>
<ol>
    <li>Dán YAML của bạn hoặc mở một tệp.</li>
    <li>Chọn 2 hoặc 4 dấu cách.</li>
    <li>Bật <strong>Sắp xếp khóa</strong> nếu bạn muốn các khóa theo thứ tự bảng chữ cái.</li>
    <li>Sao chép hoặc tải xuống kết quả. Nếu tệp có lỗi, bạn sẽ thấy dòng và cột xảy ra lỗi.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

<h2>Các lỗi YAML thường gặp</h2>
<ul>
    <li>Dùng tab thay vì dấu cách</li>
    <li>Thiếu dấu cách sau dấu hai chấm, như trong <code>name:Demo</code></li>
    <li>Viết số phiên bản như <code>1.10</code> không có dấu ngoặc kép, khiến nhiều chương trình đọc thành số 1.1</li>
</ul>

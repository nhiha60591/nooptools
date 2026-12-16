{{-- json-formatter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Định dạng, kiểm tra và rút gọn JSON</h2>
<p>Dán JSON từ phản hồi API, dòng log hay tệp cấu hình để nhận lại bản đã thụt lề, dễ đọc. Công cụ cũng kiểm tra JSON có hợp lệ không và cho biết lỗi nằm ở đâu.</p>

<h2>Công cụ định dạng JSON làm được gì?</h2>
<ul>
    <li>Định dạng JSON với 2 dấu cách, 4 dấu cách hoặc Tab.</li>
    <li>Rút gọn JSON thành một dòng để tiết kiệm dung lượng khi gửi và lưu trữ.</li>
    <li>Sắp xếp khóa theo bảng chữ cái, giúp so sánh hai tài liệu dễ hơn.</li>
    <li>Tìm lỗi cú pháp nhanh: thông báo lỗi ghi rõ dòng và cột.</li>
    <li>Mở tệp <code>.json</code> từ máy tính và tải kết quả về.</li>
</ul>

<h2>Cách định dạng JSON</h2>
<ol>
    <li>Dán JSON vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Chọn Định dạng hoặc Rút gọn, và kiểu thụt lề.</li>
    <li>Bật Sắp xếp khóa nếu muốn khóa theo thứ tự bảng chữ cái.</li>
    <li>Sao chép kết quả hoặc tải về dưới dạng tệp <code>.json</code>.</li>
</ol>

<h2>Các lỗi JSON thường gặp</h2>
<table>
    <thead><tr><th>Lỗi</th><th>Cách sửa</th></tr></thead>
    <tbody>
        <tr><td>Dấu phẩy thừa: <code>[1, 2,]</code></td><td>Xóa dấu phẩy sau phần tử cuối.</td></tr>
        <tr><td>Nháy đơn: <code>{'a': 1}</code></td><td>Dùng nháy kép cho khóa và chuỗi.</td></tr>
        <tr><td>Khóa không có nháy: <code>{a: 1}</code></td><td>Đặt mọi khóa trong nháy kép.</td></tr>
        <tr><td>Chú thích: <code>// ghi chú</code></td><td>Xóa đi. JSON không cho phép chú thích.</td></tr>
    </tbody>
</table>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

{{-- sql-formatter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Định dạng câu lệnh SQL</h2>
<p>Dán một câu truy vấn dài trên một dòng, lấy từ mã nguồn, log ORM hay báo cáo truy vấn chậm, để có SQL gọn gàng, mỗi mệnh đề một dòng. SQL dễ đọc giúp review, gỡ lỗi và dán vào pull request dễ hơn.</p>

<h2>Công cụ định dạng SQL làm được gì?</h2>
<ul>
    <li>Định dạng theo SQL chuẩn, MySQL, PostgreSQL, SQLite, SQL Server hoặc Oracle PL/SQL.</li>
    <li>Viết từ khóa bằng CHỮ HOA, chữ thường, hoặc giữ nguyên như khi gõ.</li>
    <li>Thụt lề bằng 2 dấu cách, 4 dấu cách hoặc Tab.</li>
    <li>Định dạng nhiều câu lệnh cùng lúc, ngăn cách bằng dấu chấm phẩy.</li>
</ul>

<h2>Cách định dạng SQL</h2>
<ol>
    <li>Dán SQL vào ô Đầu vào, hoặc bấm Mở tệp để tải tệp <code>.sql</code>.</li>
    <li>Chọn phương ngữ của cơ sở dữ liệu, kiểu chữ cho từ khóa và kiểu thụt lề.</li>
    <li>Sao chép kết quả hoặc tải về dưới dạng tệp <code>.sql</code>.</li>
</ol>

<h2>Cần biết</h2>
<p>Công cụ chỉ thay đổi khoảng trắng và kiểu chữ của từ khóa. Nó không bao giờ chạy câu truy vấn và không kết nối tới cơ sở dữ liệu nào, nên không thể biết bảng hay cột có tồn tại hay không.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

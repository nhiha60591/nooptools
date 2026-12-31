{{-- text-diff page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tìm điểm khác biệt giữa hai văn bản</h2>
<p>So sánh hai phiên bản của một hợp đồng, một bài viết, một danh sách hoặc một đoạn mã. Các dòng được thêm và bị xóa được tô màu, còn những từ thay đổi được làm nổi bật.</p>

<h2>Cách so sánh hai văn bản</h2>
<ol>
    <li>Dán phiên bản thứ nhất vào ô <strong>Văn bản gốc</strong>.</li>
    <li>Dán phiên bản thứ hai vào ô <strong>Văn bản đã thay đổi</strong>.</li>
    <li>Bật <strong>Bỏ qua chữ hoa/thường</strong> hoặc <strong>Bỏ qua khoảng trắng</strong> để ẩn những khác biệt nhỏ.</li>
    <li>Xem kết quả, hoặc tải xuống dưới dạng tệp .diff.</li>
</ol>

<h2>Cách đọc kết quả</h2>
<table>
    <thead>
        <tr><th>Ký hiệu</th><th>Ý nghĩa</th></tr>
    </thead>
    <tbody>
        <tr><td><code>-</code></td><td>Dòng chỉ có trong văn bản gốc</td></tr>
        <tr><td><code>+</code></td><td>Dòng chỉ có trong văn bản đã thay đổi</td></tr>
        <tr><td>Không có ký hiệu</td><td>Dòng có trong cả hai văn bản</td></tr>
    </tbody>
</table>
<p>Một dòng đã được chỉnh sửa sẽ xuất hiện hai lần: một lần là dòng bị xóa và một lần là dòng được thêm. Các số bên trái là số dòng của dòng đó trong từng văn bản.</p>

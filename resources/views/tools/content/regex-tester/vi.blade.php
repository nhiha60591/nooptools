{{-- regex-tester page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Thử mẫu trước khi sử dụng</h2>
<p>Nhập một biểu thức chính quy và một đoạn văn bản để xem ngay nó khớp với những gì. Mỗi kết quả khớp được tô sáng và liệt kê cùng vị trí và các nhóm.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập mẫu không có dấu gạch chéo và bật các cờ bạn cần.</li>
    <li>Dán văn bản cần tìm kiếm.</li>
    <li>Nếu muốn, hãy điền vào ô <strong>Thay thế bằng</strong> để xem trước văn bản sau khi thay thế.</li>
</ol>

<h2>Tham khảo nhanh</h2>
<table>
    <thead>
        <tr><th>Mẫu</th><th>Khớp với</th></tr>
    </thead>
    <tbody>
        <tr><td><code>\d</code></td><td>Một chữ số</td></tr>
        <tr><td><code>\w</code></td><td>Một chữ cái từ a đến z, một chữ số hoặc một dấu gạch dưới</td></tr>
        <tr><td><code>\s</code></td><td>Một khoảng trắng, dấu tab hoặc dấu xuống dòng</td></tr>
        <tr><td><code>.</code></td><td>Bất kỳ ký tự nào trừ dấu xuống dòng</td></tr>
        <tr><td><code>a*</code></td><td>Không hoặc nhiều lần</td></tr>
        <tr><td><code>a+</code></td><td>Một hoặc nhiều lần</td></tr>
        <tr><td><code>a?</code></td><td>Không hoặc một lần</td></tr>
        <tr><td><code>[abc]</code></td><td>Một trong các ký tự này</td></tr>
        <tr><td><code>(abc)</code></td><td>Một nhóm có thể dùng lại dưới dạng <code>$1</code></td></tr>
        <tr><td><code>^</code> và <code>$</code></td><td>Phần đầu và phần cuối của văn bản, hoặc của từng dòng khi dùng cờ m</td></tr>
    </tbody>
</table>

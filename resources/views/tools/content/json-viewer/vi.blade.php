{{-- json-viewer page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Xem JSON dưới dạng cây</h2>
<p>Phản hồi API dài hay tệp cấu hình rất khó đọc khi ở dạng văn bản thô. Dán vào đây để duyệt dữ liệu như một cái cây: chỉ mở những phần bạn cần, tìm khóa hoặc giá trị, và sao chép đúng đường dẫn tới bất kỳ trường nào.</p>

<h2>Trình xem JSON làm được gì?</h2>
<ul>
    <li>Mở và đóng từng object, array, hoặc mở rộng và thu gọn tất cả cùng lúc.</li>
    <li>Hiện số phần tử của mỗi object và array, ví dụ <code>{4}</code> hoặc <code>[3]</code>.</li>
    <li>Tìm khóa và giá trị. Kết quả được tô sáng và cây tự mở ra để hiện chúng.</li>
    <li>Bấm vào một dòng để lấy đường dẫn, ví dụ <code>$.employees.employee[0].firstName</code>, dùng ngay trong code.</li>
    <li>Mở liên kết trong giá trị chuỗi chỉ với một cú bấm.</li>
    <li>Sao chép hoặc tải JSON đã định dạng, có thể sắp xếp khóa nếu muốn.</li>
</ul>

<h2>Cách xem JSON</h2>
<ol>
    <li>Dán JSON vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Duyệt cây ở bên phải. Bấm vào mũi tên để mở hoặc đóng một nút.</li>
    <li>Gõ vào ô tìm kiếm để tìm khóa hoặc giá trị.</li>
    <li>Bấm vào một dòng rồi dùng Sao chép đường dẫn để lấy vị trí của nó trong tài liệu.</li>
</ol>

<h2>Cách đọc cây</h2>
<table>
    <thead><tr><th>Hiển thị</th><th>Ý nghĩa</th></tr></thead>
    <tbody>
        <tr><td><code>name {3}</code></td><td>Một object có 3 khóa.</td></tr>
        <tr><td><code>tags [2]</code></td><td>Một array có 2 phần tử. Đánh số từ 0.</td></tr>
        <tr><td><code>"text"</code></td><td>Một chuỗi.</td></tr>
        <tr><td><code>42</code>, <code>true</code>, <code>null</code></td><td>Một số, một giá trị đúng/sai và một giá trị rỗng.</td></tr>
    </tbody>
</table>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

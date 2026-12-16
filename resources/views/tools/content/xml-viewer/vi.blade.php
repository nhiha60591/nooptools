{{-- xml-viewer page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Xem XML dưới dạng cây</h2>
<p>Các tệp XML lớn như feed, phản hồi SOAP hay tệp cấu hình rất khó đọc ở dạng văn bản. Dán vào đây để duyệt phần tử dạng cây, tìm thẻ, thuộc tính hay giá trị bất kỳ và sao chép đường dẫn tới một nút.</p>

<h2>Trình xem XML làm được gì?</h2>
<ul>
    <li>Mở và đóng từng phần tử, hoặc mở rộng và thu gọn tất cả.</li>
    <li>Xem thuộc tính dưới dạng khóa <code>@ten</code> bên cạnh phần tử con.</li>
    <li>Tìm thẻ, thuộc tính và văn bản. Kết quả được tô sáng và tự mở ra.</li>
    <li>Bấm vào một nút để sao chép đường dẫn, ví dụ <code>$.catalog.book[0].title</code>.</li>
    <li>Sao chép hoặc tải XML đã thụt lề gọn gàng. Lỗi hiển thị dòng và cột.</li>
</ul>

<h2>Cách xem XML</h2>
<ol>
    <li>Dán XML vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Duyệt cây bên phải và mở các nút bạn cần.</li>
    <li>Tìm thẻ hoặc giá trị, hoặc bấm vào một dòng để xem đường dẫn.</li>
    <li>Sao chép hoặc tải XML đã định dạng.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

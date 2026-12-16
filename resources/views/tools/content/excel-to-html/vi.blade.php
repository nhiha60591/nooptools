{{-- excel-to-html page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Biến ô bảng tính thành bảng HTML</h2>
<p>Sao chép một vùng từ Excel, Google Sheets hoặc Numbers rồi dán vào đây. Bạn nhận được bảng HTML gọn gàng để dùng trong trang web, email hay CMS, kèm bản xem trước.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Dán ô trực tiếp từ bảng tính (phân tách bằng Tab) hoặc dùng CSV.</li>
    <li>Dùng dòng đầu làm tiêu đề với ô <code>&lt;th&gt;</code>, hoặc tắt đi.</li>
    <li>Giữ xuống dòng trong ô dưới dạng <code>&lt;br&gt;</code>.</li>
    <li>Kết quả an toàn: ký tự đặc biệt được escape.</li>
</ul>

<h2>Cách chuyển Excel sang HTML</h2>
<ol>
    <li>Chọn các ô trong bảng tính và sao chép.</li>
    <li>Dán vào ô Đầu vào.</li>
    <li>Chọn có dùng dòng đầu làm tiêu đề hay không.</li>
    <li>Sao chép HTML hoặc tải về dưới dạng tệp.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

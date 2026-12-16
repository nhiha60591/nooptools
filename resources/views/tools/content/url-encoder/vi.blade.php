{{-- url-encoder page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mã hóa và giải mã URL</h2>
<p>URL chỉ chứa được một số ký tự nhất định. Dấu cách, chữ có dấu và ký hiệu như <code>&amp;</code> hay <code>=</code> phải được mã hóa phần trăm, ví dụ dấu cách thành <code>%20</code>. Dùng công cụ này để mã hóa giá trị cho query string, hoặc giải mã URL đã mã hóa để đọc.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Mã hóa một giá trị (thành phần URL) hoặc cả URL đầy đủ.</li>
    <li>Giải mã văn bản mã hóa phần trăm, kể cả dấu <code>+</code> thay cho dấu cách trong dữ liệu biểu mẫu.</li>
    <li>Mã hóa hoặc giải mã cả danh sách: mỗi dòng được xử lý riêng.</li>
    <li>Bấm Đảo chiều để làm ngược lại thao tác vừa rồi.</li>
</ul>

<h2>Cách mã hóa hoặc giải mã URL</h2>
<ol>
    <li>Dán văn bản hoặc URL vào ô Đầu vào.</li>
    <li>Chọn Mã hóa hoặc Giải mã, và Thành phần URL hoặc URL đầy đủ.</li>
    <li>Sao chép kết quả.</li>
</ol>

<h2>Thành phần URL hay URL đầy đủ?</h2>
<p>Chọn <strong>Thành phần URL</strong> cho một giá trị đặt bên trong URL, như từ khóa tìm kiếm: mọi ký tự đặc biệt đều được mã hóa, kể cả <code>/</code>, <code>?</code> và <code>&amp;</code>. Chọn <strong>URL đầy đủ</strong> cho cả địa chỉ: các ký tự tạo nên cấu trúc URL được giữ lại, nên liên kết vẫn hoạt động.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

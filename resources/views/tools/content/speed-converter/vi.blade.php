{{-- speed-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi đơn vị tốc độ</h2>
<p>Đổi giới hạn tốc độ từ km/h sang mph, tốc độ gió từ hải lý/giờ sang m/s, hay tính nhịp chạy khi luyện tập.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Gồm m/s, km/h, mph, hải lý/giờ, ft/s và Mach.</li>
    <li>Đổi nhiều giá trị cùng lúc, mỗi dòng một giá trị.</li>
    <li>Ghi đơn vị sau số, như <code>20 kn</code>, để đổi dòng đó từ đơn vị ấy.</li>
    <li>Chọn <em>Tất cả đơn vị</em> để xem giá trị ở mọi đơn vị.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Chọn đơn vị nguồn và đơn vị đích.</li>
    <li>Nhập giá trị, mỗi dòng một giá trị.</li>
    <li>Sao chép kết quả, hoặc dùng Đảo chiều để đổi ngược lại.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

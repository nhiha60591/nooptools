{{-- temperature-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi nhiệt độ</h2>
<p>Xem thời tiết ở nước khác, chỉnh lò nướng theo công thức nước ngoài, hay dùng Kelvin cho môn khoa học.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Hỗ trợ độ C, độ F, Kelvin và Rankine, kể cả giá trị âm.</li>
    <li>Đổi nhiều giá trị cùng lúc, mỗi dòng một giá trị.</li>
    <li>Ghi đơn vị sau số, như <code>300 K</code>, để đổi dòng đó từ đơn vị ấy.</li>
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

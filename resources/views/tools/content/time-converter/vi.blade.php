{{-- time-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi đơn vị thời gian</h2>
<p>1,5 giờ là bao nhiêu phút? Một năm có bao nhiêu giây? Đổi khoảng thời gian từ nano giây đến thế kỷ.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Dùng năm Gregory trung bình (365,2425 ngày) cho tháng và năm.</li>
    <li>Đổi nhiều giá trị cùng lúc, mỗi dòng một giá trị.</li>
    <li>Ghi đơn vị sau số, như <code>3 d</code>, để đổi dòng đó từ đơn vị ấy.</li>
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

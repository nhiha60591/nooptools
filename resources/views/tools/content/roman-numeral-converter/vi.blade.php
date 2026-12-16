{{-- roman-numeral-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi số La Mã</h2>
<p>Đọc năm trên tòa nhà hay phần giới thiệu phim, hoặc thiết kế hình xăm với ngày đáng nhớ. Công cụ chuyển cả hai chiều và xử lý được cả ngày tháng.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Chuyển số từ 1 đến 3999 sang số La Mã.</li>
    <li>Chuyển số La Mã về số, và báo lỗi dạng sai như IIII.</li>
    <li>Chuyển ngày theo từng phần: <code>04.07.1776</code> thành <code>IV.VII.MDCCLXXVI</code>.</li>
    <li>Chuyển nhiều dòng cùng lúc.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập một số, số La Mã hoặc ngày trên mỗi dòng.</li>
    <li>Xem kết quả.</li>
    <li>Sao chép kết quả. Với hình xăm, hãy kiểm tra kỹ thứ tự ngày bạn muốn.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

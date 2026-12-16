{{-- css-validator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kiểm tra lỗi trong CSS</h2>
<p>Gõ sai tên thuộc tính hay giá trị khiến trình duyệt âm thầm bỏ qua dòng đó. Công cụ này liệt kê mọi lỗi kèm số dòng để bạn sửa trước khi đưa lên production.</p>

<h2>Công cụ kiểm tra CSS kiểm tra những gì?</h2>
<ul>
    <li>Thuộc tính lạ, ví dụ <code>colr</code> thay vì <code>color</code>.</li>
    <li>Giá trị sai, ví dụ <code>width: 10 px</code> hoặc quá nhiều giá trị cho <code>margin</code>.</li>
    <li>Selector không hợp lệ và quy tắc thiếu selector.</li>
    <li>Thiếu hoặc thừa dấu ngoặc, at-rule lạ.</li>
    <li>CSS hiện đại: biến CSS, lồng nhau, <code>@layer</code>, <code>@container</code> và hơn nữa.</li>
</ul>

<h2>Cách kiểm tra CSS</h2>
<ol>
    <li>Dán stylesheet vào ô Đầu vào, hoặc mở tệp <code>.css</code>.</li>
    <li>Đọc báo cáo: mỗi lỗi kèm số dòng.</li>
    <li>Sửa trong trình soạn thảo rồi dán lại để xác nhận.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

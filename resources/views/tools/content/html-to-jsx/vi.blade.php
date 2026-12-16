{{-- html-to-jsx page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển HTML thành JSX cho React</h2>
<p>Sao chép markup từ template, công cụ thiết kế hay trang cũ vào component React nghĩa là phải sửa hàng chục thuộc tính bằng tay. Dán HTML vào đây để nhận JSX dùng ngay trong component.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Đổi tên thuộc tính: <code>class</code> thành <code>className</code>, <code>for</code> thành <code>htmlFor</code>, <code>tabindex</code> thành <code>tabIndex</code>…</li>
    <li>Chuyển style nội tuyến thành đối tượng style.</li>
    <li>Tự đóng thẻ rỗng như <code>&lt;img /&gt;</code> và <code>&lt;input /&gt;</code>.</li>
    <li>Bọc nhiều phần tử gốc trong fragment, hoặc trong cả một component.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán HTML vào ô Đầu vào.</li>
    <li>Bật Bọc trong component nếu muốn có component sẵn dùng.</li>
    <li>Sao chép JSX vào dự án.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

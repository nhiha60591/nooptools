{{-- json-to-toml page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển JSON sang TOML</h2>
<p>Cần tệp cấu hình TOML nhưng dữ liệu lại ở dạng JSON? Dán vào đây. Đối tượng lồng nhau thành bảng TOML và danh sách đối tượng thành mảng bảng.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Chuyển đối tượng lồng nhau thành <code>[bảng]</code>.</li>
    <li>Chuyển danh sách đối tượng thành <code>[[mảng bảng]]</code>.</li>
    <li>Bỏ qua giá trị null vì TOML không hỗ trợ.</li>
    <li>Tải kết quả dưới dạng tệp <code>.toml</code>.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán đối tượng JSON vào ô Đầu vào.</li>
    <li>Kiểm tra kết quả TOML.</li>
    <li>Sao chép hoặc tải về.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

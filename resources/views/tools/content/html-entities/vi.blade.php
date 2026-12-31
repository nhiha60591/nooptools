{{-- html-entities page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Hiển thị mã và ký hiệu an toàn trong HTML</h2>
<p>Dùng công cụ này để chèn đoạn mã mẫu vào bài viết blog, hoặc để làm sạch văn bản đầy các mã như <code>&amp;amp;</code> và <code>&amp;#39;</code>.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

<h2>Các entity thường gặp</h2>
<table>
    <thead>
        <tr><th>Ký tự</th><th>Entity</th></tr>
    </thead>
    <tbody>
        <tr><td>&lt;</td><td><code>&amp;lt;</code></td></tr>
        <tr><td>&gt;</td><td><code>&amp;gt;</code></td></tr>
        <tr><td>&amp;</td><td><code>&amp;amp;</code></td></tr>
        <tr><td>&quot;</td><td><code>&amp;quot;</code></td></tr>
        <tr><td>©</td><td><code>&amp;copy;</code></td></tr>
        <tr><td>Khoảng trắng không ngắt dòng</td><td><code>&amp;nbsp;</code></td></tr>
    </tbody>
</table>

<h2>Có cần mã hóa các ký tự có dấu không?</h2>
<p>Không cần với một trang web thông thường. Nếu trang được lưu dưới dạng UTF-8, các chữ như é hay ế sẽ hiển thị đúng như vậy. Chỉ nên mã hóa cho các hệ thống cũ hoặc email bị lỗi khi hiển thị chúng.</p>

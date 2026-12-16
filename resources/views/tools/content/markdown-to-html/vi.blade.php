{{-- markdown-to-html page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển Markdown sang HTML</h2>
<p>Viết bằng Markdown và nhận HTML gọn gàng để dán vào CMS, mẫu email hay trang web. Bản xem trước trực tiếp cho thấy kết quả ngay khi bạn gõ.</p>

<h2>Công cụ chuyển đổi làm được gì?</h2>
<ul>
    <li>Chuyển Markdown kiểu GitHub: tiêu đề, danh sách, liên kết, hình ảnh, bảng, danh sách việc và khối mã.</li>
    <li>Xem trước trực tiếp HTML đã hiển thị ngay dưới trình soạn thảo.</li>
    <li>Mở tệp <code>.md</code> và tải kết quả về dưới dạng tệp <code>.html</code>.</li>
</ul>

<h2>Cách chuyển Markdown sang HTML</h2>
<ol>
    <li>Gõ hoặc dán Markdown vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Kiểm tra kết quả trong phần Xem trước.</li>
    <li>Sao chép HTML hoặc tải về.</li>
</ol>

<h2>Bảng tra nhanh Markdown</h2>
<table>
    <thead><tr><th>Markdown</th><th>HTML</th></tr></thead>
    <tbody>
        <tr><td><code># Tiêu đề</code></td><td><code>&lt;h1&gt;Tiêu đề&lt;/h1&gt;</code></td></tr>
        <tr><td><code>**đậm**</code></td><td><code>&lt;strong&gt;đậm&lt;/strong&gt;</code></td></tr>
        <tr><td><code>*nghiêng*</code></td><td><code>&lt;em&gt;nghiêng&lt;/em&gt;</code></td></tr>
        <tr><td><code>[chữ](https://example.com)</code></td><td><code>&lt;a href="https://example.com"&gt;chữ&lt;/a&gt;</code></td></tr>
        <tr><td><code>- mục</code></td><td><code>&lt;ul&gt;&lt;li&gt;mục&lt;/li&gt;&lt;/ul&gt;</code></td></tr>
        <tr><td><code>`mã`</code></td><td><code>&lt;code&gt;mã&lt;/code&gt;</code></td></tr>
    </tbody>
</table>
<p>Cần chiều ngược lại? Hãy dùng công cụ <a href="{{ route('tools.show', ['tool' => 'html-to-markdown']) }}">HTML sang Markdown</a>.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

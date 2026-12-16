{{-- javascript-validator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Kiểm tra cú pháp JavaScript</h2>
<p>Thiếu một dấu ngoặc hay dấu phẩy có thể làm hỏng cả trang. Dán script, đoạn mã từ ticket hay tệp cấu hình viết bằng JavaScript để thấy chính xác chỗ cú pháp bị sai.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Kiểm tra JavaScript hiện đại: class, async/await, optional chaining và module.</li>
    <li>Tự nhận diện module (import/export) hoặc tự chọn Module hay Script.</li>
    <li>Xem dòng, cột và dấu chỉ vị trí lỗi.</li>
    <li>An toàn: mã chỉ được phân tích, không bao giờ được chạy.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán JavaScript vào ô Đầu vào, hoặc mở tệp <code>.js</code>.</li>
    <li>Để Loại mã ở Tự nhận diện, hoặc chọn Module hay Script.</li>
    <li>Sửa dòng được báo rồi kiểm tra lại.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

{{-- code-minifier page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tệp nhỏ hơn, trang tải nhanh hơn</h2>
<p>Chú thích và thụt lề giúp con người đọc mã dễ hơn, nhưng trình duyệt không cần đến chúng. Loại bỏ những phần này sẽ làm tệp nhẹ đi, nên có ít dữ liệu cần tải hơn.</p>

<h2>Cách nén mã</h2>
<ol>
    <li>Chọn HTML, CSS hoặc JavaScript.</li>
    <li>Dán mã của bạn vào hoặc mở một tệp.</li>
    <li>Sao chép hoặc tải xuống kết quả. Dung lượng được hiển thị bên dưới mỗi khung.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

<h2>Những phần được giữ nguyên</h2>
<ul>
    <li>Văn bản bên trong <code>&lt;pre&gt;</code> và <code>&lt;textarea&gt;</code>, nơi khoảng trắng có thể nhìn thấy</li>
    <li>Chú thích giấy phép bắt đầu bằng <code>/*!</code></li>
    <li>Style và script bên trong trang HTML, những phần này cũng được nén</li>
</ul>

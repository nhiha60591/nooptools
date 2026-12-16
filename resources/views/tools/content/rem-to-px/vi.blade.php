{{-- rem-to-px page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển rem sang px và px sang rem</h2>
<p>Thiết kế thường đo bằng pixel trong khi CSS lại viết bằng rem. Chuyển giá trị lẻ, danh sách hay cả khối CSS theo cỡ chữ gốc của trang.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Chuyển rem sang px hoặc px sang rem chỉ với một lựa chọn.</li>
    <li>Đặt cỡ chữ gốc tùy ý; mặc định của trình duyệt là 16px.</li>
    <li>Dán CSS: mọi giá trị trong văn bản được chuyển, phần còn lại giữ nguyên.</li>
    <li>Chuyển nhiều giá trị cùng lúc, mỗi giá trị một dòng.</li>
</ul>

<h2>Cách chuyển rem sang px</h2>
<ol>
    <li>Đặt cỡ chữ gốc nếu trang của bạn không dùng 16px.</li>
    <li>Dán giá trị hoặc CSS vào ô Đầu vào.</li>
    <li>Dùng Đảo chiều để chuyển theo chiều ngược lại.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

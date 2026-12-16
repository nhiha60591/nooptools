{{-- xml-formatter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Định dạng và kiểm tra XML</h2>
<p>Biến một dòng XML dài thành cây phân cấp thụt lề gọn gàng. Dùng cho phản hồi API, thông điệp SOAP, sitemap, RSS feed, layout Android hay tệp Maven.</p>

<h2>Công cụ định dạng XML làm được gì?</h2>
<ul>
    <li>Thụt lề các phần tử lồng nhau bằng 2 dấu cách, 4 dấu cách hoặc Tab.</li>
    <li>Giữ phần tử ngắn như <code>&lt;name&gt;Ada&lt;/name&gt;</code> trên một dòng.</li>
    <li>Giữ nguyên chú thích, khối CDATA và khai báo XML.</li>
    <li>Kiểm tra XML có đúng cấu trúc không. Lỗi được báo kèm dòng và cột.</li>
    <li>Tải kết quả về dưới dạng tệp <code>.xml</code>.</li>
</ul>

<h2>Cách định dạng XML</h2>
<ol>
    <li>Dán XML vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Chọn kiểu thụt lề.</li>
    <li>Sao chép XML đã định dạng hoặc tải về.</li>
</ol>

<h2>Thế nào là XML đúng cấu trúc?</h2>
<p>XML đúng cấu trúc có đúng một phần tử gốc, đóng mọi thẻ, lồng thẻ không chồng chéo và đặt giá trị thuộc tính trong dấu nháy. Trong văn bản, ký tự <code>&lt;</code> và <code>&amp;</code> phải viết là <code>&amp;lt;</code> và <code>&amp;amp;</code>.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

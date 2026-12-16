{{-- base64 page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mã hóa và giải mã Base64</h2>
<p>Base64 biểu diễn mọi dữ liệu chỉ bằng chữ cái, chữ số, <code>+</code> và <code>/</code>, nên có thể truyền an toàn qua email, JSON, URL và header HTTP. Dùng công cụ này để mã hóa văn bản sang Base64 hoặc giải mã chuỗi Base64 về văn bản.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Mã hóa văn bản sang Base64 và giải mã Base64 về văn bản, hỗ trợ đầy đủ UTF-8 cho chữ có dấu, emoji và chữ không phải Latin.</li>
    <li>Dùng biến thể an toàn cho URL, viết <code>-</code> và <code>_</code> thay cho <code>+</code> và <code>/</code>, cho URL và JWT.</li>
    <li>Bấm Đảo chiều để giải mã thứ vừa mã hóa, hoặc ngược lại.</li>
</ul>

<h2>Cách mã hóa hoặc giải mã Base64</h2>
<ol>
    <li>Dán văn bản hoặc chuỗi Base64 vào ô Đầu vào.</li>
    <li>Chọn Mã hóa hoặc Giải mã, và bật An toàn cho URL nếu cần.</li>
    <li>Sao chép kết quả.</li>
</ol>

<h2>Base64 không phải là mã hóa bảo mật</h2>
<p>Ai cũng giải mã được Base64, nên đừng bao giờ dùng nó để giấu mật khẩu hay thông tin bí mật. Dữ liệu cũng lớn hơn khoảng một phần ba: cứ 3 byte thành 4 ký tự.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

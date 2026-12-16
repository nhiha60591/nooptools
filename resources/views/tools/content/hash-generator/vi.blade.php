{{-- hash-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tạo mã băm MD5, SHA-1, SHA-256 và SHA-512</h2>
<p>Hàm băm biến mọi văn bản thành một "dấu vân tay" có độ dài cố định. Cùng một đầu vào luôn cho cùng một mã băm, còn chỉ đổi một chữ cũng cho mã băm hoàn toàn khác. Dùng mã băm để so sánh tệp và chuỗi, kiểm tra tệp tải về hoặc tạo khóa cache.</p>

<h2>Công cụ tạo mã băm làm được gì?</h2>
<ul>
    <li>Tính cùng lúc MD5, SHA-1, SHA-256, SHA-384 và SHA-512 của văn bản.</li>
    <li>Băm được mọi ngôn ngữ và emoji: văn bản được mã hóa UTF-8 trước, giống cách hầu hết ngôn ngữ lập trình làm.</li>
    <li>Hiện mã băm dạng thập lục phân chữ thường hoặc chữ hoa.</li>
</ul>

<h2>Cách tạo mã băm</h2>
<ol>
    <li>Dán văn bản vào ô Đầu vào, hoặc bấm Mở tệp.</li>
    <li>Sao chép mã băm bạn cần ở ô Kết quả.</li>
</ol>

<h2>Nên dùng hàm băm nào?</h2>
<p>Dùng SHA-256 hoặc mạnh hơn cho mọi việc liên quan đến bảo mật. MD5 và SHA-1 không còn an toàn về bảo mật, nhưng vẫn dùng tốt làm checksum nhanh. Để lưu mật khẩu, đừng dùng riêng các hàm băm này: hãy dùng hàm băm mật khẩu chậm như bcrypt hoặc Argon2.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

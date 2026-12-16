{{-- encrypt-decrypt page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Mã hóa và giải mã văn bản bằng mật khẩu</h2>
<p>Cần gửi ghi chú, khóa hay tin nhắn riêng qua kênh không an toàn? Hãy mã hóa ở đây bằng mật khẩu, gửi kết quả, và chia sẻ mật khẩu qua cách khác. Người nhận giải mã ngay trên trang này.</p>

<h2>Cách hoạt động</h2>
<ul>
    <li>Văn bản được mã hóa bằng AES-256-GCM, chuẩn hiện đại có khả năng phát hiện chỉnh sửa.</li>
    <li>Khóa được tạo từ mật khẩu bằng PBKDF2-SHA-256 với 250.000 vòng.</li>
    <li>Mỗi lần đều thêm salt và IV ngẫu nhiên, nên cùng văn bản sẽ cho kết quả khác.</li>
    <li>Mọi thứ chạy trong trình duyệt: văn bản và mật khẩu không được gửi đi đâu.</li>
</ul>

<h2>Cách mã hóa văn bản</h2>
<ol>
    <li>Chọn Mã hóa và nhập mật khẩu mạnh.</li>
    <li>Dán văn bản vào ô Đầu vào.</li>
    <li>Sao chép văn bản đã mã hóa. Để đọc, chọn Giải mã, nhập đúng mật khẩu và dán vào.</li>
</ol>

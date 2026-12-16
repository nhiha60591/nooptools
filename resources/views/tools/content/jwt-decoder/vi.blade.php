{{-- jwt-decoder page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Giải mã JSON Web Token</h2>
<p>JWT gồm ba phần Base64URL ngăn cách bằng dấu chấm: header, payload chứa các claim, và chữ ký. Dán token để đọc header và payload dưới dạng JSON đã định dạng, và xem khi nào token hết hạn.</p>

<h2>Công cụ giải mã JWT làm được gì?</h2>
<ul>
    <li>Đọc header (thuật toán và loại token) và payload dưới dạng JSON đã định dạng.</li>
    <li>Hiện thời điểm phát hành, bắt đầu hiệu lực và hết hạn dưới dạng ngày giờ dễ đọc, kèm trạng thái đã hết hạn hay còn hiệu lực.</li>
    <li>Dán nguyên header <code>Authorization</code>: tiền tố <code>Bearer</code> được tự động bỏ đi.</li>
</ul>

<h2>Cách giải mã JWT</h2>
<ol>
    <li>Dán token vào ô Đầu vào, hoặc bấm Ví dụ.</li>
    <li>Xem header, payload và các claim thời gian ở ô Kết quả.</li>
</ol>

<h2>Các claim JWT thường gặp</h2>
<table>
    <thead><tr><th>Claim</th><th>Ý nghĩa</th></tr></thead>
    <tbody>
        <tr><td><code>sub</code></td><td>Chủ thể: token nói về ai, thường là ID người dùng</td></tr>
        <tr><td><code>iss</code></td><td>Bên phát hành: ai tạo ra token</td></tr>
        <tr><td><code>aud</code></td><td>Đối tượng nhận: token dành cho ai</td></tr>
        <tr><td><code>iat</code></td><td>Thời điểm phát hành: khi token được tạo</td></tr>
        <tr><td><code>nbf</code></td><td>Hiệu lực từ: token chưa có hiệu lực trước thời điểm này</td></tr>
        <tr><td><code>exp</code></td><td>Hết hạn: token hết hiệu lực sau thời điểm này</td></tr>
    </tbody>
</table>

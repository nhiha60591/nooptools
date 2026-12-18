{{-- 2fa-code-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Lấy mã 2FA từ khóa bí mật của bạn</h2>
<p>Xác thực hai yếu tố (2FA) yêu cầu một mã gồm 6 chữ số, thay đổi sau mỗi 30 giây. Các ứng dụng xác thực tạo mã này từ một khóa bí mật, và công cụ này cũng vậy. Chỉ cần dán khóa vào, mã hiện tại sẽ xuất hiện cùng bộ đếm ngược đến mã tiếp theo.</p>
<p>Mọi thao tác đều chạy ngay trong trình duyệt của bạn. Khóa bí mật không bao giờ được gửi đến máy chủ của chúng tôi hay được lưu lại.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Sao chép khóa bí mật 2FA từ trang web bạn đang thiết lập, hoặc từ bản sao lưu của bạn.</li>
    <li>Dán khóa vào bên trái. Bạn cũng có thể dán liên kết <code>otpauth://</code>, hoặc nhiều khóa, mỗi khóa một dòng.</li>
    <li>Sao chép mã trước khi bộ đếm ngược kết thúc. Mã mới sẽ tự động xuất hiện.</li>
    <li>Chỉ thay đổi <strong>Số chữ số</strong>, <strong>Chu kỳ (giây)</strong> hoặc <strong>Thuật toán</strong> khi trang web yêu cầu các thiết lập không chuẩn.</li>
</ol>

<h2>Bạn có thể dán những gì</h2>
<table>
    <thead>
        <tr><th>Dữ liệu nhập</th><th>Ví dụ</th></tr>
    </thead>
    <tbody>
        <tr><td>Khóa bí mật</td><td><code>JBSWY3DPEHPK3PXP</code></td></tr>
        <tr><td>Khóa bí mật có dấu cách</td><td><code>jbsw y3dp ehpk 3pxp</code></td></tr>
        <tr><td>Liên kết otpauth:// từ mã QR</td><td><code>otpauth://totp/Example:ada@example.com?secret=JBSWY3DPEHPK3PXP&amp;issuer=Example</code></td></tr>
    </tbody>
</table>
<p>Các thiết lập nằm trong liên kết <code>otpauth://</code>, chẳng hạn số chữ số hoặc chu kỳ, sẽ được ưu tiên hơn các tùy chọn.</p>

<h2>Mã 2FA hoạt động như thế nào</h2>
<p>Các mã tuân theo chuẩn TOTP (RFC 6238), được Google Authenticator, Microsoft Authenticator, Authy và hầu hết các trang web sử dụng.</p>
<ol>
    <li>Khóa bí mật được giải mã từ Base32 thành các byte mà bạn và trang web cùng chia sẻ.</li>
    <li>Thời gian hiện tại được chia thành các bước 30 giây, nên mọi người đều có cùng một số bước.</li>
    <li>HMAC-SHA1 của số bước, dùng khóa bí mật làm khóa, được rút gọn thành một số gồm 6 chữ số.</li>
    <li>Trang web thực hiện phép tính tương tự. Nếu hai số khớp nhau, bạn sẽ được đăng nhập.</li>
</ol>
<p>Vì chỉ cần thời gian và khóa bí mật, mã vẫn hoạt động khi không có mạng. Tuy nhiên, đồng hồ trên thiết bị của bạn phải chính xác.</p>

<h2>Giữ khóa bí mật của bạn an toàn</h2>
<ul>
    <li>Khóa bí mật 2FA nhạy cảm không kém mật khẩu. Ai có khóa này đều có thể tạo mã của bạn.</li>
    <li>Hãy lưu bản sao lưu trong trình quản lý mật khẩu hoặc ghi chú được mã hóa, đừng bao giờ gửi qua email hay tin nhắn thông thường.</li>
    <li>Chỉ dán khóa bí mật vào những công cụ chạy trong trình duyệt, như công cụ này.</li>
</ul>

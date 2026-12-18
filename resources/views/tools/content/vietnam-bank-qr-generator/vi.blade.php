{{-- vietnam-bank-qr-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nhận tiền chuyển khoản bằng mã QR</h2>
<p>Các ngân hàng tại Việt Nam dùng chung một chuẩn mã QR cho chuyển khoản, do NAPAS, mạng lưới thanh toán quốc gia, vận hành. Người thanh toán quét mã của bạn trong ứng dụng ngân hàng, thấy ngân hàng, số tài khoản và tên của bạn đã được điền sẵn, rồi xác nhận chuyển khoản. Không lo nhập sai và không mất phí cho mã QR.</p>
<p>Công cụ này tạo mã QR chuyển khoản ngân hàng ngay trong trình duyệt của bạn. Số tài khoản và số tiền không bao giờ được gửi đến máy chủ của chúng tôi, và mã không có thời hạn.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Chọn <strong>Ngân hàng</strong> của bạn và nhập <strong>Số tài khoản</strong>.</li>
    <li>Chọn <strong>Loại</strong>: <strong>Tĩnh</strong> để người thanh toán tự nhập số tiền, hoặc <strong>Động</strong> để kèm sẵn số tiền.</li>
    <li>Với mã động, nhập <strong>Số tiền (VND)</strong>.</li>
    <li>Nếu muốn, thêm <strong>Mã giao dịch</strong>, chẳng hạn mã đơn hàng hoặc số hóa đơn, và <strong>Nội dung chuyển khoản</strong>.</li>
    <li>Chọn kiểu <strong>Chấm</strong> và <strong>Góc</strong>, <strong>Màu sắc</strong> và <strong>Định dạng</strong> ảnh.</li>
    <li>Nhấn <strong>Tải xuống</strong>, rồi quét mã bằng ứng dụng ngân hàng của chính bạn để kiểm tra thông tin trước khi chia sẻ.</li>
</ol>

<h2>Tĩnh hay động?</h2>
<table>
    <thead>
        <tr><th></th><th>Tĩnh</th><th>Động</th></tr>
    </thead>
    <tbody>
        <tr><td>Chứa</td><td>Ngân hàng và số tài khoản</td><td>Ngân hàng, số tài khoản và số tiền</td></tr>
        <tr><td>Số tiền</td><td>Người thanh toán tự nhập</td><td>Được điền sẵn cho người thanh toán</td></tr>
        <tr><td>Phù hợp nhất cho</td><td>Biển đặt ở quầy cửa hàng, quầy hàng nhỏ hoặc hộp tiền tip</td><td>Hóa đơn, đơn hàng online, tiền thuê nhà và các khoản chi chung</td></tr>
        <tr><td>Tái sử dụng</td><td>In một lần, dùng cho mọi lần thanh toán</td><td>Tạo mã mới cho mỗi số tiền</td></tr>
    </tbody>
</table>
<p>Cả hai loại đều có thể kèm mã giao dịch và nội dung chuyển khoản. Mã giao dịch được thêm vào đầu nội dung chuyển khoản, nên sẽ hiện trong sao kê ngân hàng và bạn có thể đối chiếu từng khoản thanh toán với đơn hàng tương ứng.</p>

<h2>Bên trong mã QR chuyển khoản ngân hàng có gì</h2>
<p>Mã chứa văn bản theo định dạng EMVCo mà các ngân hàng trên toàn thế giới sử dụng, gồm các trường sau:</p>
<ul>
    <li>Mã định danh của NAPAS và mã định danh ngân hàng (BIN) gồm 6 chữ số, chẳng hạn <code>970436</code> cho Vietcombank.</li>
    <li>Số tài khoản của bạn và mã dịch vụ cho chuyển khoản đến tài khoản.</li>
    <li>Loại tiền tệ (đồng Việt Nam) và quốc gia (Việt Nam).</li>
    <li>Với mã động, có thêm số tiền.</li>
    <li>Mã giao dịch trong trường tham chiếu và nội dung chuyển khoản, nếu bạn thêm vào.</li>
    <li>Mã kiểm tra (checksum), giúp ứng dụng ngân hàng nhận biết mã có bị hỏng hoặc bị thay đổi hay không.</li>
</ul>

<h2>Mẹo</h2>
<ul>
    <li>Luôn quét thử mã mới bằng ứng dụng ngân hàng của chính bạn trước và kiểm tra tên tài khoản hiển thị.</li>
    <li>Dùng số tài khoản trong ứng dụng ngân hàng, không dùng số thẻ.</li>
    <li>Giữ nội dung chuyển khoản ngắn gọn và không dấu. Dấu sẽ được tự động bỏ.</li>
    <li>Khi in mã tĩnh để đặt ở quầy, hãy in rộng ít nhất 3 cm, giữ mã phẳng và sạch.</li>
</ul>

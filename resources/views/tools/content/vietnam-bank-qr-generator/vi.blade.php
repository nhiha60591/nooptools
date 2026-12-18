{{-- vietqr-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Nhận tiền chuyển khoản ngân hàng bằng mã QR</h2>
<p>VietQR là chuẩn mã QR quốc gia cho chuyển khoản ngân hàng tại Việt Nam, do NAPAS vận hành. Người chuyển quét mã của bạn bằng ứng dụng ngân hàng, thấy ngân hàng, số tài khoản và tên người nhận được điền sẵn, rồi xác nhận chuyển khoản. Không lo gõ sai và không mất phí khi dùng mã QR.</p>
<p>Công cụ này tạo mã VietQR ngay trong trình duyệt của bạn. Số tài khoản và số tiền không bao giờ được gửi đến máy chủ của chúng tôi, và mã QR không có thời hạn.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Chọn <strong>Ngân hàng</strong> của bạn và nhập <strong>Số tài khoản</strong>.</li>
    <li>Chọn <strong>Loại</strong>: <strong>Tĩnh</strong> để người chuyển tự nhập số tiền, hoặc <strong>Động</strong> để đưa sẵn số tiền vào mã.</li>
    <li>Với mã động, nhập <strong>Số tiền (VND)</strong>.</li>
    <li>Nếu muốn, thêm <strong>Mã giao dịch</strong>, chẳng hạn số đơn hàng hoặc số hóa đơn, và <strong>Nội dung chuyển khoản</strong>.</li>
    <li>Chọn kiểu <strong>Chấm</strong> và <strong>Góc</strong>, <strong>Màu</strong> sắc và <strong>Định dạng</strong> ảnh.</li>
    <li>Nhấn <strong>Tải xuống</strong>, sau đó dùng chính ứng dụng ngân hàng của bạn quét mã để kiểm tra thông tin trước khi chia sẻ.</li>
</ol>

<h2>Mã tĩnh hay mã động?</h2>
<table>
    <thead>
        <tr><th></th><th>Tĩnh</th><th>Động</th></tr>
    </thead>
    <tbody>
        <tr><td>Chứa</td><td>Ngân hàng và số tài khoản</td><td>Ngân hàng, số tài khoản và số tiền</td></tr>
        <tr><td>Số tiền</td><td>Người chuyển tự nhập</td><td>Được điền sẵn cho người chuyển</td></tr>
        <tr><td>Phù hợp nhất cho</td><td>Biển đặt ở quầy cửa hàng, quầy hàng nhỏ hoặc hũ tip</td><td>Hóa đơn, đơn hàng online, tiền thuê nhà và các khoản chi chung</td></tr>
        <tr><td>Tái sử dụng</td><td>In một lần, dùng cho mọi lần thanh toán</td><td>Tạo mã mới cho mỗi số tiền</td></tr>
    </tbody>
</table>
<p>Cả hai loại đều có thể kèm mã giao dịch và nội dung chuyển khoản. Mã giao dịch được thêm vào đầu nội dung chuyển khoản, nên sẽ hiện trong sao kê ngân hàng và giúp bạn đối chiếu từng khoản thanh toán với đơn hàng tương ứng.</p>

<h2>Bên trong mã VietQR có gì</h2>
<p>Mã chứa văn bản theo định dạng EMVCo mà các ngân hàng trên toàn thế giới sử dụng, gồm các trường sau:</p>
<ul>
    <li>Mã định danh chuẩn VietQR và mã định danh ngân hàng (BIN) gồm 6 chữ số, ví dụ <code>970436</code> là của Vietcombank.</li>
    <li>Số tài khoản của bạn và mã dịch vụ cho chuyển khoản đến tài khoản.</li>
    <li>Đơn vị tiền tệ (đồng Việt Nam) và quốc gia (Việt Nam).</li>
    <li>Với mã động, có thêm số tiền.</li>
    <li>Mã giao dịch trong trường tham chiếu và nội dung chuyển khoản, nếu bạn thêm vào.</li>
    <li>Một mã kiểm tra (checksum), giúp ứng dụng ngân hàng nhận biết mã có bị hỏng hoặc bị thay đổi hay không.</li>
</ul>

<h2>Mẹo nhỏ</h2>
<ul>
    <li>Luôn quét thử mã mới bằng ứng dụng ngân hàng của bạn trước và kiểm tra tên tài khoản hiển thị.</li>
    <li>Hãy dùng số tài khoản trong ứng dụng ngân hàng, không phải số thẻ.</li>
    <li>Nên viết nội dung chuyển khoản ngắn gọn và không dấu. Dấu tiếng Việt sẽ được tự động loại bỏ.</li>
    <li>Khi in mã tĩnh để đặt ở quầy, hãy in rộng ít nhất 3 cm, giữ mã phẳng và sạch.</li>
</ul>

{{-- qr-code-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tạo mã QR từ bất kỳ văn bản nào</h2>
<p>Mã QR là loại mã vạch hình vuông mà camera điện thoại có thể đọc được. Khi quét, mã sẽ mở một trang web, kết nối mạng Wi-Fi, lưu một liên hệ hoặc hiển thị một tin nhắn. Hãy nhập hoặc dán nội dung của bạn, mã QR sẽ xuất hiện ngay và sẵn sàng để tải xuống.</p>
<p>Các mã này là mã tĩnh: nội dung của bạn được lưu ngay trong hoa văn của mã. Mã không bao giờ hết hạn, không giới hạn số lần quét và không chuyển người dùng qua liên kết theo dõi. Mọi thứ đều được tạo ngay trong trình duyệt của bạn, nên những gì bạn nhập sẽ không được gửi đến máy chủ của chúng tôi.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán liên kết hoặc nhập văn bản của bạn ở bên trái. Với Wi-Fi, danh thiếp và các loại khác, hãy dùng một trong các định dạng bên dưới.</li>
    <li>Chọn <strong>SVG</strong> cho in ấn và các công cụ thiết kế, hoặc <strong>PNG</strong> cho tài liệu, tin nhắn và trang web.</li>
    <li>Đặt <strong>Kích thước (px)</strong> và <strong>Lề</strong> xung quanh mã.</li>
    <li>Tùy chỉnh kiểu dáng: chọn hình dạng của <strong>Chấm</strong>, <strong>Góc</strong> và <strong>Chấm góc</strong>, chọn <strong>Màu sắc</strong> và <strong>Nền</strong>, rồi thêm <strong>Logo</strong> của bạn nếu muốn.</li>
    <li>Nhấp <strong>Tải xuống</strong> để lưu hình ảnh, hoặc <strong>Sao chép</strong> để sao chép mã SVG hoặc data URL của PNG.</li>
    <li>Hãy quét thử mã bằng điện thoại trước khi in hoặc chia sẻ.</li>
</ol>

<h2>Bạn có thể đưa gì vào mã QR</h2>
<p>Điện thoại nhận diện được các định dạng này và gợi ý hành động phù hợp, chẳng hạn kết nối mạng hoặc gọi đến số điện thoại.</p>
<table>
    <thead>
        <tr><th>Loại</th><th>Văn bản cần nhập</th></tr>
    </thead>
    <tbody>
        <tr><td>Trang web</td><td><code>https://example.com</code></td></tr>
        <tr><td>Mạng Wi-Fi</td><td><code>WIFI:T:WPA;S:MyNetwork;P:MyPassword;;</code></td></tr>
        <tr><td>Email</td><td><code>mailto:ada@example.com?subject=Hello</code></td></tr>
        <tr><td>Cuộc gọi điện thoại</td><td><code>tel:+15551234567</code></td></tr>
        <tr><td>Tin nhắn văn bản</td><td><code>SMSTO:+15551234567:Hello!</code></td></tr>
        <tr><td>Vị trí</td><td><code>geo:48.8584,2.2945</code></td></tr>
        <tr><td>Danh thiếp</td><td><code>MECARD:N:Lovelace,Ada;TEL:+15551234567;EMAIL:ada@example.com;;</code></td></tr>
        <tr><td>Văn bản thuần</td><td>Bất kỳ văn bản nào, bằng bất kỳ ngôn ngữ nào</td></tr>
    </tbody>
</table>
<p>Với Wi-Fi, dùng <code>T:WPA</code> cho mạng WPA và WPA2, <code>T:WEP</code> cho mạng cũ hơn, hoặc <code>T:nopass</code> cho mạng không có mật khẩu. Hãy đặt dấu gạch chéo ngược trước mọi ký tự <code>;</code>, <code>,</code>, <code>:</code> hoặc <code>\</code> trong tên mạng hoặc mật khẩu.</p>

<h2>Tùy chỉnh kiểu dáng mã QR</h2>
<table>
    <thead>
        <tr><th>Tùy chọn</th><th>Lựa chọn</th></tr>
    </thead>
    <tbody>
        <tr><td>Chấm</td><td>Vuông, Bo tròn (các chấm liền kề nối thành hình mượt) hoặc Chấm (chấm tròn)</td></tr>
        <tr><td>Góc</td><td>Vuông, Bo tròn hoặc Tròn cho ba hình vuông lớn ở các góc</td></tr>
        <tr><td>Chấm góc</td><td>Vuông, Bo tròn hoặc Tròn cho chấm nằm bên trong mỗi hình vuông ở góc</td></tr>
        <tr><td>Nền trong suốt</td><td>Để trống phần nền, giúp bạn đặt mã lên thiết kế của riêng mình</td></tr>
        <tr><td>Logo</td><td>Một hình ảnh từ thiết bị của bạn, đặt ở giữa trên một nền nhỏ; <strong>Kích thước logo (%)</strong> quy định độ rộng của logo</td></tr>
    </tbody>
</table>
<p>Khi bạn thêm logo, mã luôn dùng mức sửa lỗi cao, nên vẫn có thể đọc được dù logo che một phần mã. Logo của bạn được đọc ngay trong trình duyệt và không bao giờ được tải lên.</p>

<h2>Các mức sửa lỗi</h2>
<p>Mã QR lưu thêm dữ liệu khôi phục, nên vẫn đọc được khi một phần mã bị hỏng hoặc bị che. Mức càng cao thì càng bền, nhưng mã sẽ dày đặc hơn.</p>
<table>
    <thead>
        <tr><th>Mức</th><th>Khôi phục được</th><th>Phù hợp nhất cho</th></tr>
    </thead>
    <tbody>
        <tr><td>Thấp</td><td>Khoảng 7%</td><td>Văn bản dài hiển thị trên màn hình</td></tr>
        <tr><td>Trung bình</td><td>Khoảng 15%</td><td>Hầu hết các trường hợp</td></tr>
        <tr><td>Khá cao (Quartile)</td><td>Khoảng 25%</td><td>Mã in có thể bị mòn</td></tr>
        <tr><td>Cao</td><td>Khoảng 30%</td><td>Bản in nhỏ, bề mặt gồ ghề hoặc có logo ở trên</td></tr>
    </tbody>
</table>

<h2>Mẹo để mã quét được mọi lúc</h2>
<ul>
    <li>Giữ độ tương phản mạnh: mã tối màu trên nền sáng. Mã đảo màu hoặc nhạt màu sẽ không quét được trên nhiều điện thoại.</li>
    <li>Với nền trong suốt, hãy đặt mã lên vùng sáng và trơn, không đặt lên ảnh hoặc màu tối.</li>
    <li>Chừa lề ít nhất 4 mô-đun xung quanh mã. Máy quét cần vùng trống này để nhận ra mã.</li>
    <li>In với chiều rộng tối thiểu 2 cm (0,8 inch), và lớn hơn nếu mọi người sẽ quét từ xa.</li>
    <li>Nội dung càng ngắn thì mã càng đơn giản. Hãy dùng liên kết rút gọn thay vì URL dài có tham số theo dõi.</li>
    <li>Dùng SVG khi in cỡ lớn để các cạnh luôn sắc nét.</li>
</ul>

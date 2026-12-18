{{-- paypal-fee-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tính phí PayPal theo cả hai chiều</h2>
<p>Xem PayPal giữ lại bao nhiêu từ một khoản thanh toán, hoặc cần yêu cầu bao nhiêu để nhận đủ số tiền mong muốn sau khi trừ phí.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Trong phần <strong>Cài đặt</strong>, chọn một <strong>Chế độ</strong>: "Phí trên số tiền" hoặc "Số tiền cần yêu cầu".</li>
    <li>Nhập <strong>Số tiền thanh toán</strong> hoặc <strong>Số tiền bạn muốn nhận</strong>.</li>
    <li>Chọn <strong>Loại thanh toán</strong> và bật <strong>Quốc tế</strong> với các khoản thanh toán từ quốc gia khác.</li>
    <li>Xem mức phí và số tiền bạn nhận được hoặc cần yêu cầu.</li>
</ol>

<h2>Tổng quan phí PayPal (Mỹ)</h2>
<table>
    <thead>
        <tr><th>Loại thanh toán</th><th>Phí</th></tr>
    </thead>
    <tbody>
        <tr><td>PayPal Checkout</td><td>3,49% + 0,49</td></tr>
        <tr><td>Thanh toán bằng thẻ</td><td>2,99% + 0,49</td></tr>
        <tr><td>Hàng hóa &amp; dịch vụ</td><td>2,99%</td></tr>
        <tr><td>Thanh toán quốc tế</td><td>+1,5%</td></tr>
    </tbody>
</table>
<p>Phí chuyển đổi tiền tệ không được tính vào.</p>

<h2>Ví dụ minh họa</h2>
<p>Một khách hàng thanh toán 100,00 qua PayPal Checkout. PayPal giữ lại 3,98, nên 96,02 sẽ vào tài khoản của bạn. Để nhận đủ 100,00, hãy yêu cầu 104,12.</p>
<x-calculator-example :tool="$tool" />

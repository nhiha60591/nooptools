{{-- savings-goal-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Biến mục tiêu thành kế hoạch hằng tháng</h2>
<p>Dù là tiền đặt cọc mua nhà, mua xe hay quỹ khẩn cấp, bạn chỉ cần nhập số tiền cần có, số tiền đã tiết kiệm, lãi suất và thời điểm cần dùng tiền. Bạn sẽ biết mỗi tháng cần để dành bao nhiêu để đạt mục tiêu.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập <strong>Mục tiêu tiết kiệm</strong> và <strong>Số tiền tiết kiệm hiện tại</strong> của bạn.</li>
    <li>Nhập <strong>Lãi suất hằng năm</strong> mà khoản tiết kiệm của bạn sinh ra. Nếu giữ tiền mặt, hãy nhập 0%.</li>
    <li>Nhập <strong>Số năm để đạt mục tiêu</strong>.</li>
    <li>Xem khoản gửi hằng tháng. Kết quả tự cập nhật khi bạn nhập.</li>
</ol>

<h2>Công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Mức tăng trưởng hằng tháng (g)</td><td>1 + lãi suất ÷ 12</td></tr>
        <tr><td>Số tiền còn thiếu</td><td>mục tiêu − tiền tiết kiệm hiện tại × g<sup>n</sup></td></tr>
        <tr><td>Khoản gửi hằng tháng</td><td>số tiền còn thiếu × (g − 1) ÷ (g<sup>n</sup> − 1)</td></tr>
    </tbody>
</table>
<p>n là số tháng. Nếu không có lãi, khoản gửi hằng tháng đơn giản là số tiền còn thiếu ÷ n.</p>

<h2>Ví dụ minh họa</h2>
<p>Để đạt 50.000,00 trong 5 năm với 5.000,00 đã tiết kiệm và lãi suất 4%, bạn cần gửi 662,08 mỗi tháng. Bạn gửi vào tổng cộng 39.724,61 và tiền lãi đóng góp thêm 5.275,39.</p>
<x-calculator-example :tool="$tool" />

<h2>Giữ vững kế hoạch</h2>
<ul>
    <li><strong>Tự động hóa.</strong> Cài đặt lệnh chuyển tiền định kỳ vào ngày nhận lương để tiền được tiết kiệm trước khi bạn kịp tiêu.</li>
    <li><strong>Cho mình thêm thời gian.</strong> Thêm một năm sẽ giảm khoản gửi hằng tháng và để tiền lãi đóng góp nhiều hơn.</li>
    <li><strong>Kiểm tra lại.</strong> Khi lãi suất hoặc số tiền tiết kiệm thay đổi, hãy nhập số mới để kế hoạch luôn đúng hướng.</li>
</ul>

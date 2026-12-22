{{-- loan-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Một khoản vay thực sự tốn bao nhiêu</h2>
<p>Nhập số tiền bạn vay, lãi suất hàng năm và thời hạn trả nợ. Bạn sẽ thấy tiền trả hàng tháng, tổng tiền lãi, tổng số tiền phải trả và thời điểm khoản vay kết thúc. Thêm một khoản trả thêm hàng tháng để xem bạn trả hết nợ sớm hơn bao lâu và tiết kiệm được bao nhiêu tiền lãi.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập <strong>Số tiền vay</strong>.</li>
    <li>Nhập <strong>Lãi suất hàng năm</strong> theo đề nghị cho vay của bạn.</li>
    <li>Trong phần <strong>Cài đặt</strong>, chọn thời hạn tính theo năm hay theo tháng, sau đó nhập <strong>Thời hạn vay</strong>.</li>
    <li>Có thể nhập thêm <strong>Trả thêm hàng tháng</strong>.</li>
    <li>Xem kết quả. Kết quả được cập nhật ngay khi bạn nhập.</li>
</ol>

<h2>Công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Lãi suất hàng tháng (r)</td><td>lãi suất hàng năm ÷ 12</td></tr>
        <tr><td>Tiền trả hàng tháng</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Tổng số tiền đã trả</td><td>tiền trả hàng tháng × n</td></tr>
        <tr><td>Tổng tiền lãi</td><td>tổng số tiền đã trả − P</td></tr>
    </tbody>
</table>
<p>P là số tiền vay và n là số kỳ trả hàng tháng. Khi có trả thêm, khoản vay được tất toán dần theo từng tháng: tiền lãi mỗi tháng được tính trên dư nợ còn lại, phần còn lại của khoản trả sẽ làm giảm dư nợ.</p>

<h2>Ví dụ minh họa</h2>
<p>Một khoản vay 20.000,00 với lãi suất 6,5% một năm trong 5 năm có tiền trả hàng tháng là 391,32. Sau 60 kỳ trả, bạn trả tổng cộng 23.479,38, trong đó 3.479,38 là tiền lãi.</p>
<x-calculator-example :tool="$tool" />

<h2>Cách trả ít tiền lãi hơn</h2>
<ul>
    <li><strong>Trả thêm mỗi tháng.</strong> Trong ví dụ trên, trả thêm 100,00 mỗi tháng sẽ kết thúc khoản vay sớm hơn 13 tháng và tiết kiệm 823,87 tiền lãi.</li>
    <li><strong>Chọn thời hạn ngắn hơn.</strong> Tiền trả hàng tháng sẽ cao hơn, nhưng tiền lãi có ít thời gian hơn để tích lũy.</li>
    <li><strong>So sánh lãi suất.</strong> Chỉ chênh nửa điểm phần trăm cũng tạo ra khác biệt đáng kể với khoản vay lớn hoặc dài hạn.</li>
</ul>
<p>Hãy hỏi bên cho vay để chắc chắn rằng khoản trả thêm được tính vào tiền gốc và không có phí trả nợ trước hạn.</p>

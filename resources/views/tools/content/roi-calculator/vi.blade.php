{{-- roi-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Đầu tư này có đáng không?</h2>
<p>Tỷ suất hoàn vốn đầu tư (ROI) cho biết một khoản đầu tư sinh lời bao nhiêu so với chi phí bỏ ra. Hãy nhập số tiền bạn đã bỏ ra và số tiền thu về để xem lợi nhuận, ROI và bội số vốn. Nhập thêm thời gian nắm giữ để xem ROI hằng năm, giúp bạn so sánh các khoản đầu tư có thời hạn khác nhau.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập <strong>Số tiền đầu tư</strong>, bao gồm cả phí.</li>
    <li>Nhập <strong>Số tiền thu về</strong>: giá bán hoặc giá trị hiện tại, cộng với mọi khoản thu nhập mà khoản đầu tư đã mang lại.</li>
    <li>Có thể nhập thêm <strong>Số năm nắm giữ</strong>.</li>
    <li>Xem kết quả. Kết quả được cập nhật ngay khi bạn nhập.</li>
</ol>

<h2>Công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Lợi nhuận</td><td>số tiền thu về − số tiền đầu tư</td></tr>
        <tr><td>ROI</td><td>(số tiền thu về − số tiền đầu tư) ÷ số tiền đầu tư</td></tr>
        <tr><td>ROI hằng năm</td><td>(số tiền thu về ÷ số tiền đầu tư)<sup>1 ÷ số năm</sup> − 1</td></tr>
        <tr><td>Bội số vốn</td><td>số tiền thu về ÷ số tiền đầu tư</td></tr>
    </tbody>
</table>

<h2>Ví dụ minh họa</h2>
<p>Bạn đầu tư 10.000,00 và nhận về 15.000,00 sau 3 năm. Lợi nhuận là 5.000,00, tức ROI là 50%, tương đương 14,47% mỗi năm khi tính theo năm.</p>
<x-calculator-example :tool="$tool" />

<h2>Vì sao ROI hằng năm quan trọng</h2>
<p>Mức sinh lời 50% nghe có vẻ tốt hơn 30%, nhưng sẽ không còn như vậy nếu mất mười năm thay vì hai năm. ROI hằng năm đưa cả hai về cùng một thang đo theo năm: 50% trong 10 năm là khoảng 4,1% mỗi năm, còn 30% trong 2 năm là khoảng 14% mỗi năm.</p>

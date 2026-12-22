{{-- compound-interest-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Xem tiền của bạn tăng trưởng</h2>
<p>Nhập số tiền ban đầu, số tiền bạn đóng góp thêm mỗi tháng, lãi suất và số năm bạn tiết kiệm. Bạn sẽ thấy số dư cuối kỳ, phần tiền lãi trong đó và lãi suất thực hằng năm ứng với cách ghép lãi bạn chọn.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập <strong>Số tiền ban đầu</strong> và <strong>Đóng góp hàng tháng</strong>.</li>
    <li>Nhập <strong>Lãi suất hàng năm</strong> và <strong>Số năm</strong>.</li>
    <li>Trong phần <strong>Cài đặt</strong>, chọn tần suất ghép lãi.</li>
    <li>Xem kết quả. Kết quả được cập nhật ngay khi bạn nhập.</li>
</ol>

<h2>Công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Tăng trưởng hàng tháng (g)</td><td>(1 + lãi suất ÷ k)<sup>k ÷ 12</sup></td></tr>
        <tr><td>Số dư cuối kỳ</td><td>P × g<sup>n</sup> + C × (g<sup>n</sup> − 1) ÷ (g − 1)</td></tr>
        <tr><td>Lãi suất thực hằng năm</td><td>(1 + lãi suất ÷ k)<sup>k</sup> − 1</td></tr>
        <tr><td>Tiền lãi nhận được</td><td>số dư cuối kỳ − P − C × n</td></tr>
    </tbody>
</table>
<p>P là số tiền ban đầu, C là khoản đóng góp hàng tháng, n là số tháng và k là số lần ghép lãi mỗi năm (1, 4, 12 hoặc 365).</p>

<h2>Ví dụ minh họa</h2>
<p>Bắt đầu với 10.000,00 và đóng góp thêm 200,00 mỗi tháng, với lãi suất 7% ghép lãi hàng tháng, sau 10 năm bạn có 54.713,58. Bạn đã bỏ vào 34.000,00, vậy 20.713,58 là tiền lãi.</p>
<x-calculator-example :tool="$tool" />

<h2>Thời gian làm phần việc nặng nhất</h2>
<p>Tiền lãi sinh ra tiền lãi, nên càng để lâu thì tốc độ tăng trưởng càng nhanh. Với các con số trên, gửi 20 năm thay vì 10 năm sẽ cho kết quả hơn gấp đôi, dù bạn chỉ đóng góp thêm 24.000,00. Bắt đầu sớm quan trọng hơn tần suất ghép lãi.</p>

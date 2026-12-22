{{-- mortgage-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tổng số tiền nhà ở phải trả hàng tháng</h2>
<p>Khoản trả thế chấp không chỉ gồm tiền vay. Hãy nhập giá nhà, tiền trả trước, lãi suất và thời hạn vay, sau đó thêm thuế bất động sản, bảo hiểm nhà và phí HOA để biết bạn thực sự phải trả bao nhiêu mỗi tháng.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Nhập <strong>Giá nhà</strong> và <strong>Tiền trả trước</strong> theo tỷ lệ phần trăm của giá nhà.</li>
    <li>Nhập <strong>Lãi suất hàng năm</strong> và <strong>Thời hạn vay</strong> tính theo năm.</li>
    <li>Nhập <strong>Thuế bất động sản</strong> và <strong>Bảo hiểm nhà</strong> mỗi năm, cùng <strong>Phí HOA</strong> mỗi tháng nếu có. Để là 0 nếu bạn chỉ muốn xem gốc và lãi.</li>
    <li>Xem kết quả. Kết quả được cập nhật ngay khi bạn nhập.</li>
</ol>

<h2>Công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Số tiền vay (P)</td><td>giá nhà − tiền trả trước</td></tr>
        <tr><td>Gốc và lãi</td><td>P × r ÷ (1 − (1 + r)<sup>−n</sup>)</td></tr>
        <tr><td>Số tiền trả hàng tháng</td><td>gốc và lãi + (thuế bất động sản + bảo hiểm) ÷ 12 + phí HOA</td></tr>
        <tr><td>Tổng tiền lãi</td><td>gốc và lãi × n − P</td></tr>
    </tbody>
</table>
<p>r là lãi suất hàng tháng (lãi suất hàng năm ÷ 12) và n là số kỳ trả hàng tháng (số năm × 12).</p>

<h2>Ví dụ minh họa</h2>
<p>Một căn nhà giá 400.000,00 với 20% trả trước sẽ có khoản vay 320.000,00. Với lãi suất 6,5% trong 30 năm, gốc và lãi là 2.022,62 mỗi tháng. Với thuế bất động sản 4.800,00 và bảo hiểm 1.500,00 mỗi năm, tổng số tiền trả hàng tháng là 2.547,62.</p>
<x-calculator-example :tool="$tool" />

<h2>Trước khi nộp hồ sơ vay</h2>
<ul>
    <li><strong>PMI.</strong> Nếu trả trước dưới 20%, ngân hàng thường yêu cầu thêm bảo hiểm thế chấp tư nhân. Hãy cộng chi phí hàng năm của khoản này vào ô bảo hiểm.</li>
    <li><strong>Chi phí tất toán.</strong> Các khoản phí khi ký hợp đồng thường bằng 2–5% khoản vay và không nằm trong số tiền trả hàng tháng.</li>
    <li><strong>Thời hạn vay.</strong> Khoản vay 15 năm có số tiền trả hàng tháng cao hơn khoản vay 30 năm, nhưng tổng tiền lãi thấp hơn nhiều.</li>
</ul>

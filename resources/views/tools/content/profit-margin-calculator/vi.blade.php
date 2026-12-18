{{-- profit-margin-calculator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Biên lợi nhuận, markup và giá bán trong một công cụ</h2>
<p>Nhập giá vốn và giá bán của sản phẩm để xem lợi nhuận, biên lợi nhuận và markup. Hoặc bắt đầu từ biên lợi nhuận hay markup mục tiêu để tìm ra mức giá phù hợp.</p>

<h2>Cách sử dụng</h2>
<ol>
    <li>Trong phần <strong>Cài đặt</strong>, chọn một <strong>Chế độ</strong>.</li>
    <li>Nhập <strong>Giá vốn</strong> của sản phẩm.</li>
    <li>Nhập <strong>Giá bán</strong>, <strong>Biên lợi nhuận mục tiêu</strong> hoặc <strong>Markup mục tiêu</strong>, tùy theo chế độ.</li>
    <li>Xem kết quả. Kết quả được cập nhật ngay khi bạn nhập.</li>
</ol>

<h2>Các công thức</h2>
<table>
    <thead>
        <tr><th>Kết quả</th><th>Công thức</th></tr>
    </thead>
    <tbody>
        <tr><td>Lợi nhuận</td><td>giá bán − giá vốn</td></tr>
        <tr><td>Biên lợi nhuận</td><td>(giá bán − giá vốn) ÷ giá bán</td></tr>
        <tr><td>Markup</td><td>(giá bán − giá vốn) ÷ giá vốn</td></tr>
        <tr><td>Giá bán từ biên lợi nhuận</td><td>giá vốn ÷ (1 − biên lợi nhuận)</td></tr>
        <tr><td>Giá bán từ markup</td><td>giá vốn × (1 + markup)</td></tr>
    </tbody>
</table>

<h2>Ví dụ minh họa</h2>
<p>Một sản phẩm có giá vốn là 40,00 và được bán với giá 100,00. Lợi nhuận là 60,00, tương ứng biên lợi nhuận 60% và markup 150%.</p>
<x-calculator-example :tool="$tool" />

<h2>Biên lợi nhuận hay markup?</h2>
<p>Với cùng một mức giá, biên lợi nhuận luôn thấp hơn markup. Markup 50% chỉ tương ứng biên lợi nhuận 33,33%, vì vậy hãy chắc chắn bạn hiểu mức giá mục tiêu đang nói đến chỉ số nào.</p>

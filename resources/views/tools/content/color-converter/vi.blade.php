{{-- color-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi màu giữa HEX, RGB, HSL và OKLCH</h2>
<p>Dán một màu ở bất kỳ định dạng CSS phổ biến nào để nhận nó ở mọi định dạng còn lại, kèm ô màu để kiểm tra. Hữu ích khi tệp thiết kế, bộ nhận diện thương hiệu và CSS của bạn dùng các định dạng khác nhau.</p>

<h2>Công cụ chuyển đổi màu làm được gì?</h2>
<ul>
    <li>Nhập HEX (<code>#3b82f6</code>, <code>#38f</code>), RGB, HSL hoặc OKLCH.</li>
    <li>Giữ độ trong suốt: màu có alpha như <code>#3b82f680</code> giữ alpha ở mọi định dạng.</li>
    <li>Sao chép kết quả theo cú pháp màu CSS hiện đại.</li>
</ul>

<h2>Cách chuyển đổi màu</h2>
<ol>
    <li>Dán màu vào ô Đầu vào.</li>
    <li>Kiểm tra ô màu, rồi sao chép định dạng bạn cần ở ô Kết quả.</li>
</ol>

<h2>Nên dùng định dạng màu nào?</h2>
<table>
    <thead><tr><th>Định dạng</th><th>Phù hợp khi</th></tr></thead>
    <tbody>
        <tr><td>HEX</td><td>Cần cách viết ngắn nhất, dùng được ở mọi nơi</td></tr>
        <tr><td>RGB</td><td>Làm việc trực tiếp với các kênh đỏ, xanh lá, xanh dương</td></tr>
        <tr><td>HSL</td><td>Tự chỉnh màu sáng hơn, tối hơn hoặc nhạt hơn</td></tr>
        <tr><td>OKLCH</td><td>Bảng màu mà các bậc độ sáng trông đều nhau bằng mắt</td></tr>
    </tbody>
</table>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

{{-- number-base-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi giữa hex, thập phân, nhị phân và bát phân</h2>
<p>Nhập một số ở bất kỳ hệ nào để xem ngay ở cả bốn hệ. Rất tiện cho mã màu, cờ bit, địa chỉ bộ nhớ và quyền tệp.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Chuyển hex sang thập phân, thập phân sang hex, nhị phân sang thập phân… chỉ trong một bước.</li>
    <li>Dùng tiền tố như <code>0x</code>, <code>0b</code> và <code>0o</code>, hoặc tự chọn hệ đầu vào.</li>
    <li>Chuyển nhiều số cùng lúc, mỗi số một dòng.</li>
    <li>Xử lý số rất lớn và số âm mà không mất chữ số.</li>
    <li>Đọc nhị phân dễ dàng: được chia thành nhóm 4 bit.</li>
</ul>

<h2>Cách chuyển đổi số</h2>
<ol>
    <li>Nhập hoặc dán số vào ô Đầu vào, mỗi số một dòng.</li>
    <li>Để mục Từ ở Tự nhận diện, hoặc chọn hệ bạn đã nhập.</li>
    <li>Sao chép kết quả ở hệ bạn cần.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

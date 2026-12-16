{{-- binary-to-text page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển nhị phân và mã ASCII thành văn bản</h2>
<p>Máy tính lưu chữ dưới dạng số. Công cụ này biến các con số đó thành văn bản đọc được, hoặc biến văn bản thành mã nhị phân, hex, bát phân hay thập phân để giải đố, học tập và gỡ lỗi.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Giải mã nhị phân như <code>01001000 01101001</code> thành chữ.</li>
    <li>Đổi mã ASCII như <code>72 101 108 108 111</code> thành từ.</li>
    <li>Mã hóa văn bản thành nhị phân, hex, bát phân hoặc thập phân.</li>
    <li>Dán byte cách nhau bằng dấu cách, dấu phẩy hoặc viết liền.</li>
    <li>Dùng mọi ngôn ngữ và emoji: byte được đọc theo UTF-8.</li>
</ul>

<h2>Cách chuyển nhị phân thành văn bản</h2>
<ol>
    <li>Dán mã vào ô Đầu vào.</li>
    <li>Chọn định dạng: Nhị phân, Thập lục phân, Thập phân hoặc Bát phân.</li>
    <li>Dùng Đảo chiều để chuyển văn bản ngược lại thành mã.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

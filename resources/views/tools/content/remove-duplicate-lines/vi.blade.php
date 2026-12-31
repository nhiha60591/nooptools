{{-- remove-duplicate-lines page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Làm sạch mọi danh sách chỉ trong vài giây</h2>
<p>Dán email, từ khóa, tên hoặc các dòng log vào, mỗi dòng sẽ chỉ còn lại một lần. Thứ tự không thay đổi.</p>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

<h2>Nên dùng những tùy chọn nào?</h2>
<ul>
    <li><strong>Bỏ qua chữ hoa/thường</strong> coi Anna và ANNA là cùng một dòng.</li>
    <li><strong>Cắt khoảng trắng</strong> xóa khoảng trắng ở đầu và cuối mỗi dòng, những khoảng trắng này thường làm ẩn các dòng trùng lặp trong danh sách sao chép.</li>
    <li><strong>Xóa các dòng trống</strong> xóa luôn cả các dòng trống. Nếu không chọn, các dòng trống sẽ được giữ lại.</li>
</ul>

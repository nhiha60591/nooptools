{{-- json-multiline-string page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Đưa văn bản nhiều dòng vào JSON</h2>
<p>Template, câu SQL, nội dung email và prompt thường phải nằm trong một giá trị JSON. JSON không cho xuống dòng trong chuỗi nên cần escape. Dán văn bản để nhận chuỗi JSON hợp lệ.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Escape xuống dòng, Tab, dấu nháy và dấu gạch chéo ngược.</li>
    <li>Chọn có bọc kết quả trong dấu nháy hay không.</li>
    <li>Giải mã chuỗi JSON về văn bản dễ đọc.</li>
    <li>Giữ nguyên mọi ngôn ngữ và emoji.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán văn bản vào ô Đầu vào.</li>
    <li>Chọn Mã hóa hoặc Giải mã.</li>
    <li>Sao chép kết quả vào JSON.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

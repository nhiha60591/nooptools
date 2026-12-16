{{-- HTML to Markdown page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển HTML sang Markdown</h2>
<p>Công cụ này chuyển HTML thành Markdown dễ đọc. Dán một trang web, mẫu email hoặc dữ liệu xuất từ CMS để có Markdown dùng ngay cho README, trình tạo trang tĩnh như Hugo hay Jekyll, wiki hoặc trang tài liệu.</p>

<h2>Công cụ này làm được gì?</h2>
<ul>
    <li>Chuyển tiêu đề, đoạn văn, chữ đậm, chữ nghiêng, liên kết, hình ảnh, trích dẫn và khối mã.</li>
    <li>Giữ nguyên danh sách lồng nhau, có dấu đầu dòng hoặc đánh số, với thụt lề đúng.</li>
    <li>Chọn CommonMark hoặc Markdown kiểu GitHub (GFM). GFM có thêm bảng, gạch ngang chữ và danh sách việc.</li>
    <li>Mở tệp .html từ máy tính, rồi sao chép kết quả hoặc tải về dưới dạng tệp .md.</li>
    <li>Dùng được trên Windows, macOS, Linux, Android và iOS với mọi trình duyệt hiện đại.</li>
</ul>

<h2>Cách chuyển HTML sang Markdown</h2>
<ol>
    <li>Dán HTML vào ô Đầu vào, hoặc bấm Mở tệp để tải một tệp .html.</li>
    <li>Chọn kiểu Markdown: kiểu GitHub nếu cần bảng và danh sách việc, CommonMark nếu cần chuẩn nghiêm ngặt.</li>
    <li>Markdown hiện ra ở ô Kết quả ngay khi bạn gõ.</li>
    <li>Bấm Sao chép để sao chép, hoặc Tải xuống để lưu thành tệp .md.</li>
</ol>

<h2>Công cụ hoạt động thế nào?</h2>
<p>HTML được phân tích bằng chính bộ phân tích HTML của trình duyệt, cũng là bộ dùng để hiển thị trang web, nên cả mã lộn xộn hoặc thiếu thẻ đóng cũng được đọc giống như trình duyệt đọc. Script, style và biểu mẫu bị bỏ qua, không có gì được chạy hay tải về.</p>
<p>Việc chuyển đổi diễn ra hoàn toàn trên thiết bị của bạn. HTML của bạn không bao giờ được gửi lên máy chủ của chúng tôi.</p>

<h2>Ví dụ chuyển đổi</h2>
<x-tool-example :tool="$tool" />

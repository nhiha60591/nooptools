{{-- json-to-jsonl page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi giữa JSON và JSON Lines</h2>
<p>Nhiều công cụ, từ BigQuery, Elasticsearch đến fine-tuning của OpenAI, cần mỗi dòng một bản ghi JSON. Chuyển mảng JSON sang JSONL, hoặc JSONL về mảng dễ đọc.</p>

<h2>Công cụ làm được gì?</h2>
<ul>
    <li>Chuyển mảng JSON sang JSONL, mỗi dòng một đối tượng gọn.</li>
    <li>Chuyển JSONL về mảng JSON đã định dạng.</li>
    <li>Tìm đúng dòng chứa JSON không hợp lệ trong tệp JSONL.</li>
    <li>Tải kết quả dưới dạng <code>.jsonl</code> hoặc <code>.json</code>.</li>
</ul>

<h2>Cách sử dụng</h2>
<ol>
    <li>Dán mảng JSON hoặc JSONL vào ô Đầu vào.</li>
    <li>Chọn chiều chuyển, hoặc bấm Đảo chiều.</li>
    <li>Sao chép hoặc tải kết quả.</li>
</ol>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

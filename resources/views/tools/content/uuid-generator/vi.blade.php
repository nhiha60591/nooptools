{{-- uuid-generator page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Tạo UUID và ULID</h2>
<p>Tạo ID duy nhất cho dòng dữ liệu, tài nguyên API, tệp và dữ liệu thử nghiệm. Tạo tối đa 500 ID một lần và sao chép dưới dạng danh sách, mỗi dòng một ID.</p>

<h2>Công cụ tạo ID làm được gì?</h2>
<ul>
    <li>Tạo UUID v4 ngẫu nhiên, UUID v7 sắp theo thời gian, hoặc ULID.</li>
    <li>Tạo từ 1 đến 500 ID một lần, dạng chữ thường hoặc chữ hoa.</li>
    <li>ID được tạo từ bộ sinh số ngẫu nhiên an toàn của trình duyệt.</li>
</ul>

<h2>Cách tạo UUID</h2>
<ol>
    <li>Chọn loại và số lượng cần tạo.</li>
    <li>Bấm Tạo để có một loạt ID mới.</li>
    <li>Sao chép danh sách hoặc tải về dưới dạng tệp văn bản.</li>
</ol>

<h2>Nên dùng UUID v4, UUID v7 hay ULID?</h2>
<table>
    <thead><tr><th>Loại</th><th>Ví dụ</th><th>Phù hợp nhất cho</th></tr></thead>
    <tbody>
        <tr><td>UUID v4</td><td><code>9b2e4c1a-7f3d-4e8b-a5c6-2d1f0e9b8a7c</code></td><td>Dùng chung khi thứ tự không quan trọng</td></tr>
        <tr><td>UUID v7</td><td><code>019b7a3e-2c40-7d1a-8f3b-6e5d4c3b2a19</code></td><td>Khóa chính cơ sở dữ liệu: ID mới luôn xếp sau ID cũ, giúp chỉ mục chạy nhanh</td></tr>
        <tr><td>ULID</td><td><code>01KDX3WB2087DMZ6EF8G9H0JKM</code></td><td>ID ngắn, sắp xếp được, dễ đọc và dễ dùng trong URL</td></tr>
    </tbody>
</table>

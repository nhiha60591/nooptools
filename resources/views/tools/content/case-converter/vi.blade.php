{{-- case-converter page content (vi). Plain HTML is styled by .tool-prose; $tool is available. --}}

<h2>Chuyển đổi kiểu đặt tên</h2>
<p>Đổi tên biến, cột và khóa trong vài giây. Dán mỗi dòng một tên rồi chuyển tất cả sang camelCase, snake_case, kebab-case hoặc kiểu khác. Công cụ tách từ đúng cả với chuỗi lẫn lộn như <code>getUserByID</code> hay <code>HTTP response</code>.</p>

<h2>Công cụ chuyển đổi kiểu chữ làm được gì?</h2>
<ul>
    <li>Chuyển sang camelCase, PascalCase, snake_case, kebab-case, CONSTANT_CASE, Viết Hoa Mỗi Từ, Viết hoa đầu câu, chữ thường hoặc CHỮ HOA.</li>
    <li>Chuyển cả danh sách một lúc: mỗi dòng được chuyển riêng.</li>
    <li>Dùng được với mọi ngôn ngữ, kể cả chữ có dấu.</li>
</ul>

<h2>Cách chuyển đổi kiểu chữ</h2>
<ol>
    <li>Dán văn bản vào ô Đầu vào, mỗi dòng một tên.</li>
    <li>Chọn kiểu chữ.</li>
    <li>Sao chép kết quả.</li>
</ol>

<h2>Các kiểu đặt tên</h2>
<table>
    <thead><tr><th>Kiểu</th><th>Ví dụ</th><th>Thường dùng cho</th></tr></thead>
    <tbody>
        <tr><td>camelCase</td><td><code>userProfileSettings</code></td><td>Biến trong JavaScript và Java</td></tr>
        <tr><td>PascalCase</td><td><code>UserProfileSettings</code></td><td>Tên lớp và tên component</td></tr>
        <tr><td>snake_case</td><td><code>user_profile_settings</code></td><td>Python, Ruby và cột cơ sở dữ liệu</td></tr>
        <tr><td>kebab-case</td><td><code>user-profile-settings</code></td><td>URL, class CSS và tên tệp</td></tr>
        <tr><td>CONSTANT_CASE</td><td><code>USER_PROFILE_SETTINGS</code></td><td>Hằng số và biến môi trường</td></tr>
    </tbody>
</table>

<h2>Ví dụ</h2>
<x-tool-example :tool="$tool" />

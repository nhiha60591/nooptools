{{-- contact page content (vi). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Chúng tôi đọc mọi tin nhắn. Cách nhanh nhất để liên hệ là gửi email:</p>

<p class="text-lg"><a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a></p>

<h2>Nên gửi kèm những gì</h2>
<ul>
    <li><strong>Báo lỗi:</strong> địa chỉ của công cụ, nội dung bạn đã nhập, kết quả mong đợi và kết quả thực tế. Vui lòng không gửi thông tin nhạy cảm.</li>
    <li><strong>Góp ý bản dịch:</strong> trang, ngôn ngữ và cách diễn đạt bạn đề xuất.</li>
    <li><strong>Ý tưởng công cụ:</strong> bạn muốn làm gì và hiện tại bạn đang làm việc đó như thế nào.</li>
    <li><strong>Yêu cầu về quyền riêng tư:</strong> địa chỉ email của tài khoản (nếu có) và điều bạn muốn chúng tôi thực hiện. Xem <a href="{{ route('site.privacy') }}">Chính sách quyền riêng tư</a> để biết các quyền của bạn.</li>
</ul>

<p>Chúng tôi thường trả lời trong vài ngày làm việc. Chúng tôi có thể trả lời bằng tiếng Anh và có thể dùng công cụ dịch để trả lời bằng các ngôn ngữ khác.</p>

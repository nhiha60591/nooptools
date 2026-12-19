{{-- about page content (vi). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>{{ config('app.name') }} là bộ sưu tập các công cụ nhỏ, miễn phí cho công việc hằng ngày: định dạng và kiểm tra mã, chuyển đổi đơn vị, màu sắc và ngày tháng, mã hóa và giải mã dữ liệu, tạo giá trị thử nghiệm và làm gọn văn bản.</p>
<p>{{ config('app.name') }} (còn được viết là Noop Tools) là một dự án độc lập, không liên quan đến nopTools hay nopCommerce.</p>

<h2>Gọn nhẹ, không làm phiền bạn</h2>
<ul>
    <li><strong>Nhanh.</strong> Mọi công cụ mở ngay lập tức và cập nhật khi bạn gõ. Không cần cài đặt, không cần tạo tài khoản.</li>
    <li><strong>Miễn phí.</strong> Tất cả công cụ đều miễn phí, không giới hạn số lần sử dụng.</li>
    <li><strong>Nhiều ngôn ngữ.</strong> Trang web được dịch sang {{ count(config('app.supported_locales')) }} ngôn ngữ để nhiều người hơn có thể dùng bằng ngôn ngữ quen thuộc của mình.</li>
</ul>

<h2>Riêng tư ngay từ thiết kế</h2>
<p>Các công cụ chạy hoàn toàn trong trình duyệt của bạn. Văn bản, tệp và giá trị bạn nhập được xử lý ngay trên thiết bị của bạn và không bao giờ được tải lên máy chủ của chúng tôi. Vì vậy, bạn có thể yên tâm dùng công cụ với mã nguồn, nhật ký và những dữ liệu không muốn chia sẻ.</p>
<p>Chúng tôi dùng Google Analytics, chỉ khi bạn đồng ý ở những nơi pháp luật yêu cầu, để biết công cụ nào hữu ích. <a href="{{ route('site.privacy') }}">Chính sách quyền riêng tư</a> giải thích chính xác những gì được thu thập.</p>

<h2>Liên hệ với chúng tôi</h2>
<p>Bạn phát hiện lỗi, thấy bản dịch chưa ổn hay có ý tưởng cho công cụ mới? Hãy cho chúng tôi biết qua <a href="{{ route('site.contact') }}">trang liên hệ</a>.</p>

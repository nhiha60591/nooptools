{{-- privacy page content (vi). Plain HTML is styled by .tool-prose; $contactEmail is available. --}}

<p>Chính sách này giải thích những thông tin mà {{ config('app.name') }} (“chúng tôi”) thu thập khi bạn sử dụng {{ parse_url(config('app.url'), PHP_URL_HOST) ?? config('app.url') }} (“trang web”), lý do thu thập và các lựa chọn của bạn.</p>

<h2>Tóm tắt</h2>
<ul>
    <li>Các công cụ chạy trong trình duyệt của bạn. <strong>Những gì bạn gõ, dán hoặc mở trong công cụ được xử lý trên thiết bị của bạn và không bao giờ được gửi lên máy chủ của chúng tôi.</strong></li>
    <li>Khi có sự đồng ý của bạn ở những nơi pháp luật yêu cầu, chúng tôi dùng Google Analytics để đếm lượt truy cập và xem công cụ nào được sử dụng.</li>
    <li>Nếu bạn tạo tài khoản, chúng tôi lưu những thông tin cần thiết để vận hành tài khoản đó.</li>
    <li>Chúng tôi không bán thông tin cá nhân của bạn.</li>
</ul>

<h2>Dữ liệu bạn nhập vào công cụ</h2>
<p>Văn bản, tệp, hình ảnh và cài đặt bạn nhập vào công cụ được xử lý bởi mã chạy trong trình duyệt của bạn. Chúng tôi không tải lên, lưu trữ hay ghi nhật ký những dữ liệu này. Một số công cụ lưu nội dung gần đây hoặc tùy chọn của bạn trong bộ nhớ cục bộ (local storage) của trình duyệt để chúng vẫn còn khi bạn quay lại; bạn có thể xóa bất cứ lúc nào trong cài đặt trình duyệt.</p>

<h2>Thông tin được thu thập tự động</h2>
<h3>Nhật ký máy chủ</h3>
<p>Giống như hầu hết các trang web, hạ tầng lưu trữ của chúng tôi ghi lại thông tin cơ bản về yêu cầu như địa chỉ IP, loại trình duyệt, trang được truy cập và thời điểm truy cập. Chúng tôi dùng thông tin này để giữ trang web an toàn và hoạt động ổn định, và chỉ lưu trong thời gian cần thiết cho các mục đích đó.</p>

<h3>Phân tích truy cập</h3>
<p>Chúng tôi dùng Google Analytics, được tải qua Google Tag Manager, để hiểu cách trang web được sử dụng: ví dụ trang nào được truy cập, khách truy cập đến từ khu vực nào và dùng loại thiết bị gì. Điều này giúp chúng tôi quyết định nên cải thiện công cụ nào. Google Analytics không nhận được nội dung bạn nhập vào công cụ.</p>
<p>Khách truy cập ở Khu vực Kinh tế Châu Âu, Vương quốc Anh và Thụy Sĩ sẽ không bị theo dõi bằng cookie phân tích trừ khi họ chấp nhận trong biểu ngữ cookie. Bất kỳ ai cũng có thể chấp nhận hoặc từ chối cookie phân tích trong biểu ngữ và thay đổi lựa chọn sau bằng liên kết “Cài đặt cookie” ở chân trang. Khi cookie phân tích bị từ chối, Google vẫn có thể nhận các tín hiệu cơ bản không dùng cookie và không nhận dạng được bạn. Tìm hiểu thêm về <a href="https://policies.google.com/technologies/partner-sites" rel="noopener" target="_blank">cách Google sử dụng thông tin từ các trang web dùng dịch vụ của Google</a>.</p>

<h2>Cookie và bộ nhớ cục bộ</h2>
<table>
    <thead>
        <tr><th>Tên</th><th>Mục đích</th><th>Loại</th></tr>
    </thead>
    <tbody>
        <tr><td><code>locale</code></td><td>Ghi nhớ ngôn ngữ bạn đã chọn</td><td>Cần thiết</td></tr>
        <tr><td>Phiên và <code>XSRF-TOKEN</code></td><td>Giữ trạng thái đăng nhập và bảo vệ biểu mẫu khỏi giả mạo</td><td>Cần thiết</td></tr>
        <tr><td>Giao diện, lựa chọn cookie và cài đặt công cụ (bộ nhớ cục bộ)</td><td>Ghi nhớ chế độ tối, lựa chọn cookie và tùy chọn công cụ của bạn</td><td>Cần thiết</td></tr>
        <tr><td><code>_ga</code>, <code>_ga_*</code></td><td>Google Analytics: phân biệt khách truy cập và phiên truy cập</td><td>Phân tích, chỉ khi có sự đồng ý ở nơi bắt buộc</td></tr>
    </tbody>
</table>

<h2>Tài khoản</h2>
<p>Bạn có thể dùng mọi công cụ mà không cần tài khoản. Nếu đăng ký, chúng tôi lưu tên, địa chỉ email, mật khẩu đã được băm an toàn và, nếu bạn bật, thông tin xác thực hai yếu tố và passkey. Chúng tôi chỉ dùng các thông tin này để cung cấp tài khoản, giữ tài khoản an toàn và gửi thông báo liên quan như xác minh email hay đặt lại mật khẩu. Bạn có thể xóa tài khoản bất cứ lúc nào trong phần cài đặt tài khoản, và các thông tin này sẽ bị xóa theo.</p>

<h2>Cơ sở pháp lý</h2>
<p>Ở những nơi áp dụng GDPR hoặc luật tương tự, chúng tôi dựa vào sự đồng ý của bạn đối với cookie phân tích, việc thực hiện thỏa thuận với bạn đối với tài khoản, và lợi ích chính đáng trong việc giữ trang web an toàn, hoạt động ổn định đối với nhật ký máy chủ và cookie cần thiết.</p>

<h2>Chia sẻ thông tin</h2>
<p>Chúng tôi chỉ chia sẻ thông tin với các nhà cung cấp dịch vụ giúp vận hành trang web, như nhà cung cấp lưu trữ, nhà cung cấp dịch vụ gửi email và Google cho mục đích phân tích, và chỉ trong phạm vi cần thiết để họ cung cấp dịch vụ. Chúng tôi cũng có thể tiết lộ thông tin nếu pháp luật yêu cầu. Chúng tôi không bán hay cho thuê thông tin cá nhân. Một số nhà cung cấp có thể xử lý dữ liệu bên ngoài quốc gia của bạn, với các biện pháp bảo vệ theo yêu cầu của pháp luật hiện hành.</p>

<h2>Thời gian lưu trữ</h2>
<p>Thông tin tài khoản được lưu cho đến khi bạn xóa tài khoản. Nhật ký máy chủ được lưu trong một thời gian giới hạn cho mục đích bảo mật và khắc phục sự cố. Dữ liệu phân tích được lưu theo thời hạn đã thiết lập trong Google Analytics.</p>

<h2>Quyền của bạn</h2>
<p>Tùy theo nơi bạn sống, bạn có thể có quyền truy cập, chỉnh sửa, xóa hoặc xuất thông tin cá nhân của mình, phản đối hoặc hạn chế cách chúng tôi sử dụng thông tin đó, và rút lại sự đồng ý bất cứ lúc nào. Bạn cũng có thể khiếu nại với cơ quan bảo vệ dữ liệu tại địa phương. Để gửi yêu cầu, hãy email cho chúng tôi theo địa chỉ <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>.</p>

<h2>Trẻ em</h2>
<p>Trang web không hướng tới trẻ em dưới 13 tuổi, hoặc dưới 16 tuổi ở nơi pháp luật địa phương quy định độ tuổi cao hơn, và chúng tôi không cố ý thu thập thông tin cá nhân của trẻ em. Tài khoản không dành cho các em.</p>

<h2>Thay đổi chính sách</h2>
<p>Chúng tôi có thể cập nhật chính sách này khi trang web thay đổi. Chúng tôi sẽ thay đổi ngày “Cập nhật lần cuối” ở đầu trang và, với những thay đổi quan trọng, sẽ cố gắng hợp lý để thông báo cho bạn.</p>

<h2>Liên hệ</h2>
<p>Có câu hỏi về chính sách này? Hãy email cho <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>. Nếu bản dịch của chính sách này khác với bản tiếng Anh, bản tiếng Anh sẽ được ưu tiên áp dụng.</p>

<?php

return [

    'json-formatter' => [
        'name' => 'Định dạng JSON',
        'title' => 'Công cụ định dạng & kiểm tra JSON trực tuyến',
        'description' => 'Định dạng, kiểm tra, rút gọn và sắp xếp JSON. Lỗi hiển thị đúng dòng và cột.',
        'faq' => [
            ['question' => 'JSON của tôi có được gửi lên máy chủ không?', 'answer' => 'Không. Việc định dạng và kiểm tra chạy hoàn toàn trong trình duyệt của bạn.'],
            ['question' => 'Tôi có thể rút gọn JSON không?', 'answer' => 'Có. Chọn Chế độ là Rút gọn để xóa mọi khoảng trắng.'],
        ],
        'labels' => [
            'invalid' => 'JSON không hợp lệ',
            'location' => 'dòng :line, cột :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'Xem JSON',
        'title' => 'Trình xem JSON trực tuyến - Duyệt JSON dạng cây',
        'description' => 'Xem JSON dưới dạng cây thu gọn được. Tìm khóa và giá trị, sao chép đường dẫn của bất kỳ nút nào.',
        'faq' => [
            ['question' => 'JSON của tôi có được gửi lên máy chủ không?', 'answer' => 'Không. JSON được phân tích và hiển thị dạng cây hoàn toàn trong trình duyệt của bạn.'],
            ['question' => 'Làm sao lấy đường dẫn tới một giá trị?', 'answer' => 'Bấm vào một dòng bất kỳ trong cây. Đường dẫn, ví dụ $.users[0].name, hiện bên dưới cây kèm nút sao chép.'],
            ['question' => 'Có mở được tệp lớn không?', 'answer' => 'Có. Ban đầu chỉ các cấp đầu được hiển thị, các cấp sâu hơn chỉ được dựng khi bạn mở, nên tài liệu lớn vẫn nhanh.'],
        ],
        'labels' => [
            'invalid' => 'JSON không hợp lệ',
            'location' => 'dòng :line, cột :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'Định dạng XML',
        'title' => 'Công cụ định dạng & làm đẹp XML trực tuyến',
        'description' => 'Định dạng và kiểm tra XML với kiểu thụt lề bạn chọn.',
        'faq' => [
            ['question' => 'Công cụ có kiểm tra XML không?', 'answer' => 'Có. Trình phân tích XML của trình duyệt kiểm tra tài liệu và báo lỗi đầu tiên.'],
            ['question' => 'Chú thích và CDATA có được giữ lại không?', 'answer' => 'Có. Chú thích, CDATA và chỉ thị xử lý được giữ nguyên.'],
        ],
        'labels' => [
            'invalid' => 'XML không hợp lệ',
        ],
    ],

    'sql-formatter' => [
        'name' => 'Định dạng SQL',
        'title' => 'Công cụ định dạng SQL trực tuyến',
        'description' => 'Định dạng truy vấn SQL cho MySQL, PostgreSQL, SQLite, SQL Server và Oracle.',
        'faq' => [
            ['question' => 'Hỗ trợ những phương ngữ SQL nào?', 'answer' => 'SQL chuẩn, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) và Oracle PL/SQL.'],
            ['question' => 'Truy vấn của tôi có bị thực thi không?', 'answer' => 'Không. Truy vấn chỉ được định dạng lại trong trình duyệt và không bao giờ được chạy.'],
        ],
        'labels' => [
            'invalid' => 'Không thể định dạng SQL',
        ],
    ],

    'code-beautifier' => [
        'name' => 'Làm đẹp HTML, CSS & JS',
        'title' => 'Công cụ làm đẹp mã HTML, CSS & JavaScript',
        'description' => 'Làm đẹp mã HTML, CSS và JavaScript đã rút gọn hoặc lộn xộn.',
        'faq' => [
            ['question' => 'Có thể khôi phục mã đã rút gọn không?', 'answer' => 'Có. Dán mã đã rút gọn và mã sẽ được thụt lề lại thành các dòng dễ đọc.'],
            ['question' => 'Mã của tôi có bị thay đổi chức năng không?', 'answer' => 'Không. Chỉ khoảng trắng và xuống dòng thay đổi.'],
        ],
        'labels' => [],
    ],

    'data-converter' => [
        'name' => 'Chuyển đổi JSON, YAML, XML & CSV',
        'title' => 'Chuyển JSON sang YAML, XML hoặc CSV trực tuyến',
        'description' => 'Chuyển đổi dữ liệu qua lại giữa JSON, YAML, XML và CSV.',
        'faq' => [
            ['question' => 'Đối tượng lồng nhau được ghi ra CSV thế nào?', 'answer' => 'Mỗi dòng phải là một đối tượng. Giá trị lồng nhau được ghi dưới dạng văn bản JSON trong ô.'],
            ['question' => 'XML được ánh xạ sang JSON thế nào?', 'answer' => 'Thuộc tính thành khóa bắt đầu bằng @, phần tử lặp lại thành mảng, văn bản hỗn hợp nằm trong #text.'],
        ],
        'labels' => [
            'invalid_input' => 'Dữ liệu đầu vào không hợp lệ',
            'xml_unsupported' => 'Đầu vào XML cần trình duyệt hỗ trợ DOMParser.',
            'csv_needs_rows' => 'Đầu ra CSV cần một danh sách đối tượng, ví dụ [{"id": 1}].',
            'row' => 'dòng :row',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown sang HTML',
        'title' => 'Chuyển Markdown sang HTML có xem trước',
        'description' => 'Chuyển Markdown kiểu GitHub sang HTML và xem trước kết quả.',
        'faq' => [
            ['question' => 'Dùng kiểu Markdown nào?', 'answer' => 'Markdown kiểu GitHub, gồm bảng, danh sách việc và khối mã.'],
            ['question' => 'Bản xem trước có an toàn không?', 'answer' => 'Có. Bản xem trước hiển thị trong môi trường cách ly, không chạy được script.'],
        ],
        'labels' => [],
    ],

    'html-to-markdown' => [
        'name' => 'HTML sang Markdown',
        'title' => 'Chuyển HTML sang Markdown trực tuyến',
        'description' => 'Chuyển HTML sang Markdown gọn gàng, chuẩn CommonMark hoặc kiểu GitHub, ngay trong trình duyệt.',
        'faq' => [
            ['question' => 'CommonMark và GFM khác nhau thế nào?', 'answer' => 'CommonMark là chuẩn Markdown nghiêm ngặt. Markdown kiểu GitHub mở rộng chuẩn này với bảng, gạch ngang chữ và danh sách việc. Ở chế độ CommonMark, bảng và chữ gạch ngang được giữ nguyên dạng HTML, điều mà CommonMark cho phép.'],
            ['question' => 'Script và style có được chuyển đổi không?', 'answer' => 'Không. Các phần tử script, style và biểu mẫu bị loại bỏ vì Markdown không có cách viết tương ứng.'],
            ['question' => 'Có thể chuyển Markdown ngược lại sang HTML không?', 'answer' => 'Có. Hãy dùng công cụ Markdown sang HTML, có kèm xem trước trực tiếp.'],
        ],
        'labels' => [],
    ],

    'timestamp-converter' => [
        'name' => 'Chuyển đổi Unix timestamp',
        'title' => 'Chuyển Unix timestamp sang ngày giờ',
        'description' => 'Chuyển Unix timestamp sang ngày giờ và ngược lại, theo UTC và múi giờ của bạn.',
        'faq' => [
            ['question' => 'Giây hay mili giây?', 'answer' => 'Cả hai. Số có từ 12 chữ số trở lên được hiểu là mili giây.'],
            ['question' => 'Tôi có thể nhập định dạng ngày nào?', 'answer' => 'ISO 8601 như 2026-01-31T09:00:00Z và hầu hết định dạng ngày phổ biến.'],
        ],
        'labels' => [
            'invalid' => 'Hãy nhập Unix timestamp hoặc một ngày.',
            'unix_seconds' => 'Unix (giây)',
            'unix_milliseconds' => 'Unix (mili giây)',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'Giờ địa phương (:zone)',
            'relative' => 'Tương đối',
        ],
    ],

    'color-converter' => [
        'name' => 'Chuyển đổi màu',
        'title' => 'Chuyển đổi màu: HEX, RGB, HSL & OKLCH',
        'description' => 'Chuyển màu giữa HEX, RGB, HSL và OKLCH, hỗ trợ độ trong suốt.',
        'faq' => [
            ['question' => 'Nhập được những định dạng nào?', 'answer' => 'HEX (#rgb, #rrggbb, có alpha), rgb(), hsl() và oklch() theo cú pháp mới hoặc dùng dấu phẩy.'],
            ['question' => 'OKLCH là gì?', 'answer' => 'Không gian màu mà các thay đổi bằng nhau trông khác biệt như nhau với mắt người. Mọi trình duyệt hiện đại đều hỗ trợ.'],
        ],
        'labels' => [
            'invalid' => 'Không nhận dạng được màu. Hãy dùng HEX, rgb(), hsl() hoặc oklch().',
        ],
    ],

    'case-converter' => [
        'name' => 'Chuyển đổi kiểu chữ',
        'title' => 'Chuyển đổi kiểu chữ: camelCase, snake_case, kebab-case',
        'description' => 'Chuyển văn bản sang camelCase, PascalCase, snake_case, kebab-case, Title Case và hơn thế.',
        'faq' => [
            ['question' => 'Có thể chuyển nhiều dòng cùng lúc không?', 'answer' => 'Có. Mỗi dòng được chuyển riêng.'],
            ['question' => 'Từ viết tắt có được xử lý không?', 'answer' => 'Có. "getUserByID" và "HTTPResponse" được tách đúng từ.'],
        ],
        'labels' => [],
    ],

    'base64' => [
        'name' => 'Mã hóa & giải mã Base64',
        'title' => 'Công cụ mã hóa & giải mã Base64 trực tuyến',
        'description' => 'Mã hóa văn bản sang Base64 hoặc giải mã Base64, hỗ trợ đầy đủ UTF-8.',
        'faq' => [
            ['question' => 'Base64 an toàn cho URL là gì?', 'answer' => 'Dùng - và _ thay cho + và /, bỏ dấu = ở cuối để dùng được trong URL.'],
            ['question' => 'Có hỗ trợ tiếng Việt có dấu và emoji không?', 'answer' => 'Có. Văn bản được mã hóa UTF-8 trước.'],
        ],
        'labels' => [
            'invalid' => 'Base64 không hợp lệ hoặc kết quả không phải văn bản UTF-8.',
        ],
    ],

    'url-encoder' => [
        'name' => 'Mã hóa & giải mã URL',
        'title' => 'Công cụ mã hóa & giải mã URL trực tuyến',
        'description' => 'Mã hóa phần trăm hoặc giải mã URL và giá trị query string.',
        'faq' => [
            ['question' => 'Thành phần URL hay URL đầy đủ?', 'answer' => 'Thành phần URL mã hóa cả / ? & =. URL đầy đủ giữ lại chúng để URL vẫn hoạt động.'],
            ['question' => 'Dấu + có được giải mã thành khoảng trắng không?', 'answer' => 'Có, khi giải mã thành phần URL, giống dữ liệu biểu mẫu HTML.'],
        ],
        'labels' => [
            'invalid' => 'Mã hóa phần trăm không hợp lệ ở dòng :line.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'Giải mã JWT',
        'title' => 'Giải mã JWT: đọc thông tin JSON Web Token',
        'description' => 'Giải mã JSON Web Token để đọc header, payload và thời hạn.',
        'faq' => [
            ['question' => 'Dán token vào đây có an toàn không?', 'answer' => 'Token chỉ được giải mã trong trình duyệt. Tuy vậy, hãy tránh chia sẻ token đang dùng thật.'],
            ['question' => 'Công cụ có xác minh chữ ký không?', 'answer' => 'Không. Xác minh cần secret hoặc public key, vốn không nên rời khỏi máy chủ.'],
        ],
        'labels' => [
            'invalid' => 'JWT gồm ba phần ngăn cách bởi dấu chấm.',
            'invalid_part' => 'Không thể giải mã :part.',
            'header' => 'Header',
            'payload' => 'Payload',
            'claims' => 'Mốc thời gian',
            'issued_at' => 'Phát hành lúc',
            'not_before' => 'Hiệu lực từ',
            'expires_at' => 'Hết hạn lúc',
            'expired' => 'đã hết hạn',
            'not_expired' => 'còn hiệu lực',
            'signature_note' => 'Chưa xác minh chữ ký: cần secret hoặc public key.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'Tạo UUID & ULID',
        'title' => 'Tạo UUID v4, UUID v7 & ULID',
        'description' => 'Tạo hàng loạt UUID v4 ngẫu nhiên, UUID v7 theo thời gian và ULID.',
        'faq' => [
            ['question' => 'Nên dùng phiên bản nào?', 'answer' => 'UUID v7 và ULID sắp xếp theo thời gian tạo, phù hợp làm khóa cơ sở dữ liệu. UUID v4 hoàn toàn ngẫu nhiên.'],
            ['question' => 'Chúng có đủ ngẫu nhiên không?', 'answer' => 'Có. Chúng dùng bộ sinh số ngẫu nhiên an toàn mật mã của trình duyệt.'],
        ],
        'labels' => [],
    ],

    'hash-generator' => [
        'name' => 'Tạo mã băm',
        'title' => 'Tạo mã băm MD5, SHA-1, SHA-256 & SHA-512',
        'description' => 'Tạo mã băm MD5, SHA-1, SHA-256, SHA-384 và SHA-512 cho bất kỳ văn bản nào.',
        'faq' => [
            ['question' => 'Có thể dùng để băm mật khẩu không?', 'answer' => 'Không nên lưu mật khẩu bằng mã băm thường. Hãy dùng bcrypt hoặc Argon2 trên máy chủ.'],
            ['question' => 'MD5 còn an toàn không?', 'answer' => 'Chỉ dùng để kiểm tra tổng. MD5 và SHA-1 không còn an toàn cho mục đích bảo mật.'],
        ],
        'labels' => [
            'needs_https' => 'Mã băm SHA cần kết nối an toàn (HTTPS). Hãy mở trang này qua HTTPS.',
        ],
    ],

    'word-counter' => [
        'name' => 'Đếm từ & ký tự',
        'title' => 'Công cụ đếm từ & đếm ký tự trực tuyến',
        'description' => 'Đếm từ, ký tự, câu, đoạn văn và thời gian đọc ở mọi ngôn ngữ.',
        'faq' => [
            ['question' => 'Có đếm được từ tiếng Nhật hoặc tiếng Trung không?', 'answer' => 'Có. Từ được tách bằng bộ phân đoạn văn bản theo ngôn ngữ của trình duyệt.'],
            ['question' => 'Thời gian đọc được tính thế nào?', 'answer' => 'Theo 200 từ mỗi phút, làm tròn lên.'],
        ],
        'labels' => [
            'words' => 'Số từ',
            'characters' => 'Số ký tự',
            'characters_no_spaces' => 'Ký tự không tính khoảng trắng',
            'sentences' => 'Số câu',
            'paragraphs' => 'Số đoạn',
            'lines' => 'Số dòng',
            'reading_time' => 'Thời gian đọc',
            'minutes' => ':count phút',
        ],
    ],

    'xml-viewer' => [
        'name' => 'Xem XML',
        'title' => 'Trình xem XML trực tuyến - Duyệt XML dạng cây',
        'description' => 'Xem XML dưới dạng cây thu gọn được, có thuộc tính, tìm kiếm và đường dẫn nút. Đồng thời định dạng và kiểm tra.',
        'faq' => [
            ['question' => 'XML của tôi có được gửi lên máy chủ không?', 'answer' => 'Không. XML được phân tích và hiển thị dạng cây trong trình duyệt của bạn.'],
            ['question' => 'Thuộc tính được hiển thị thế nào?', 'answer' => 'Thuộc tính hiện là khóa bắt đầu bằng @, ví dụ @id. Văn bản xen giữa các phần tử con hiện là #text.'],
        ],
        'labels' => [
            'invalid' => 'XML không hợp lệ',
        ],
    ],

    'html-viewer' => [
        'name' => 'Xem HTML',
        'title' => 'Trình xem HTML trực tuyến - Xem trước & làm đẹp HTML',
        'description' => 'Dán HTML để xem kết quả hiển thị và nhận mã đã thụt lề gọn gàng. Script bị chặn nên bản xem trước luôn an toàn.',
        'faq' => [
            ['question' => 'JavaScript trong HTML có chạy không?', 'answer' => 'Không. Bản xem trước là khung cách ly đã tắt script, nên mã bạn dán không thể chạy hay truy cập trang này.'],
            ['question' => 'HTML của tôi có bị tải lên không?', 'answer' => 'Không. Việc định dạng và xem trước đều diễn ra trong trình duyệt.'],
        ],
    ],

    'css-validator' => [
        'name' => 'Kiểm tra CSS',
        'title' => 'Công cụ kiểm tra lỗi CSS trực tuyến',
        'description' => 'Tìm thuộc tính lạ, giá trị sai, selector lỗi và dấu ngoặc chưa đóng, kèm số dòng.',
        'faq' => [
            ['question' => 'Công cụ dựa vào đâu để biết CSS hợp lệ?', 'answer' => 'Nó hỏi bộ xử lý CSS của trình duyệt. Thuộc tính hoặc giá trị mà trình duyệt không hỗ trợ sẽ được báo, nên kết quả theo chuẩn trình duyệt hiện đại.'],
            ['question' => 'Vì sao thuộc tính có tiền tố bị báo?', 'answer' => 'Tiền tố như -moz- chỉ chạy trên một trình duyệt. Nếu trình duyệt hiện tại không nhận ra, nó được liệt kê để bạn xem còn cần hay không.'],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt của bạn không kiểm tra được CSS.',
            'missing_colon' => 'Cần dạng "thuộc tính: giá trị" nhưng gặp ":text"',
            'empty_value' => '":property" chưa có giá trị',
            'unknown_property' => 'Thuộc tính lạ ":property"',
            'unknown_vendor_property' => 'Trình duyệt này không hỗ trợ thuộc tính có tiền tố ":property"',
            'invalid_value' => 'Giá trị không hợp lệ cho ":property": :value',
            'unknown_at_rule' => 'At-rule lạ :name',
            'missing_selector' => 'Một quy tắc thiếu selector',
            'invalid_selector' => 'Selector không hợp lệ ":selector"',
            'unexpected_brace' => 'Dấu "}" thừa, không có khối nào đang mở',
            'unexpected_text' => 'Văn bản không mong đợi ":text"',
            'unclosed_block' => 'Khối mở ở đây chưa được đóng',
            'valid' => 'Không tìm thấy lỗi.',
            'summary' => 'Đã kiểm tra :rules quy tắc và :declarations khai báo.',
            'found' => 'Tìm thấy :count lỗi',
            'line' => 'Dòng :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel sang bảng HTML',
        'title' => 'Chuyển Excel sang bảng HTML trực tuyến',
        'description' => 'Dán ô từ Excel, Google Sheets hoặc CSV để nhận bảng HTML gọn gàng kèm xem trước.',
        'faq' => [
            ['question' => 'Tôi có tải tệp .xlsx lên được không?', 'answer' => 'Không trực tiếp. Hãy chọn các ô trong Excel, sao chép rồi dán vào đây. Bạn cũng có thể mở tệp CSV.'],
            ['question' => 'HTML có được escape không?', 'answer' => 'Có. Các ký tự như < và & trong ô được escape, nên bảng hiển thị đúng nội dung bạn đã dán.'],
        ],
        'labels' => [
            'empty' => 'Không tìm thấy dòng nào',
        ],
    ],

    'number-base-converter' => [
        'name' => 'Chuyển đổi hệ cơ số',
        'title' => 'Chuyển hex sang thập phân, thập phân sang hex & nhị phân',
        'description' => 'Chuyển số giữa thập phân, thập lục phân, nhị phân và bát phân. Hỗ trợ số rất lớn và số âm.',
        'faq' => [
            ['question' => 'Làm sao công cụ biết tôi nhập hệ nào?', 'answer' => 'Dùng tiền tố: 0x cho hex, 0b cho nhị phân, 0o cho bát phân. Không có tiền tố thì chỉ chữ số là thập phân, có chữ A-F là hex. Bạn cũng có thể chọn ở mục Từ.'],
            ['question' => 'Có giới hạn độ lớn không?', 'answer' => 'Gần như không. Số được xử lý như số nguyên lớn nên giữ đủ mọi chữ số.'],
        ],
        'labels' => [
            'invalid' => 'Không phải số hợp lệ: :value',
            'decimal' => 'Thập phân',
            'hex' => 'Thập lục phân',
            'binary' => 'Nhị phân',
            'octal' => 'Bát phân',
        ],
    ],

    'rem-to-px' => [
        'name' => 'Chuyển REM sang PX',
        'title' => 'Chuyển đổi REM sang PX và PX sang REM',
        'description' => 'Chuyển rem sang px và px sang rem với cỡ chữ gốc tùy chọn. Dùng cho giá trị lẻ hoặc cả khối CSS.',
        'faq' => [
            ['question' => 'Nên dùng cỡ chữ gốc bao nhiêu?', 'answer' => 'Trình duyệt mặc định 16px, nên 1rem = 16px. Hãy đổi nếu trang của bạn đặt cỡ chữ khác cho thẻ html.'],
            ['question' => 'Tôi có dán CSS vào được không?', 'answer' => 'Có. Mọi giá trị rem (hoặc px khi đổi chiều) trong văn bản đều được chuyển, phần còn lại giữ nguyên.'],
        ],
        'labels' => [
            'invalid_base' => 'Cỡ chữ gốc phải lớn hơn 0',
        ],
    ],

    'color-shades' => [
        'name' => 'Tạo sắc độ màu',
        'title' => 'Tạo tint, shade và tone màu từ mã HEX',
        'description' => 'Tạo các sắc độ sáng, tối và trung tính của màu HEX, RGB hoặc HSL theo bước 10%. Bấm vào ô màu để sao chép.',
        'faq' => [
            ['question' => 'Tint, shade và tone khác nhau thế nào?', 'answer' => 'Tint pha thêm trắng, shade pha thêm đen, tone pha thêm xám. Mỗi hàng đi từ màu gốc đến màu pha hoàn toàn theo bước 10%.'],
            ['question' => 'Tôi nhập được những định dạng màu nào?', 'answer' => 'HEX (#3b82f6), rgb(), hsl() và oklch().'],
        ],
        'labels' => [
            'invalid' => 'Màu không hợp lệ. Thử #3b82f6, rgb(59 130 246) hoặc hsl(217 91% 60%).',
            'tints' => 'Sáng hơn (tint)',
            'shades' => 'Tối hơn (shade)',
            'tones' => 'Trung tính (tone)',
        ],
    ],

    'image-to-base64' => [
        'name' => 'Ảnh sang Base64',
        'title' => 'Chuyển ảnh sang Base64 trực tuyến',
        'description' => 'Chuyển ảnh thành data URL Base64, nền CSS, thẻ img HTML hoặc Markdown. Chạy được khi không có mạng.',
        'faq' => [
            ['question' => 'Ảnh của tôi có bị tải lên không?', 'answer' => 'Không. Tệp được trình duyệt đọc và không bao giờ rời khỏi thiết bị của bạn.'],
            ['question' => 'Khi nào nên nhúng ảnh dạng Base64?', 'answer' => 'Với biểu tượng và ảnh nhỏ, để bớt một lượt tải. Base64 lớn hơn tệp gốc khoảng một phần ba, nên ảnh lớn vẫn nên dùng tệp thường.'],
        ],
        'labels' => [
            'invalid' => 'Không đọc được tệp này dưới dạng ảnh',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 sang ảnh',
        'title' => 'Giải mã Base64 sang ảnh trực tuyến',
        'description' => 'Dán Base64 hoặc data URL để xem trước ảnh, xem kích thước và tải về dưới dạng tệp.',
        'faq' => [
            ['question' => 'Có cần tiền tố data:image/... không?', 'answer' => 'Không. Base64 thuần cũng được. Loại ảnh được nhận diện từ các byte đầu của tệp.'],
            ['question' => 'Hỗ trợ những định dạng nào?', 'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO và AVIF, miễn là trình duyệt hiển thị được.'],
        ],
        'labels' => [
            'invalid' => 'Đây không phải Base64 hợp lệ',
            'not_image' => 'Base64 này không chứa ảnh mà trình duyệt hiển thị được',
        ],
    ],

    'binary-to-text' => [
        'name' => 'Nhị phân sang văn bản',
        'title' => 'Chuyển nhị phân & mã ASCII sang văn bản trực tuyến',
        'description' => 'Chuyển nhị phân, hex, bát phân hoặc mã ASCII thập phân sang văn bản và ngược lại. Hỗ trợ UTF-8 và emoji.',
        'faq' => [
            ['question' => 'Định dạng thập phân dùng để làm gì?', 'answer' => 'Nó đọc và ghi mã ký tự, ví dụ 72 105 là "Hi". Với văn bản tiếng Anh đó là mã ASCII, với ký tự khác là mã Unicode.'],
            ['question' => 'Có cần dấu cách giữa các byte không?', 'answer' => 'Không. Chuỗi liền như 0100100001101001 sẽ tự được tách thành từng byte 8 bit.'],
        ],
        'labels' => [
            'invalid_token' => '":token" không hợp lệ với định dạng này',
            'byte_range' => '":token" lớn hơn một byte (255)',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'Mã hóa & giải mã văn bản',
        'title' => 'Mã hóa và giải mã văn bản trực tuyến bằng AES-256',
        'description' => 'Mã hóa văn bản bằng mật khẩu với AES-256-GCM, rồi giải mã bằng chính mật khẩu đó.',
        'faq' => [
            ['question' => 'Mã hóa mạnh đến đâu?', 'answer' => 'Công cụ dùng AES-256-GCM. Khóa được tạo từ mật khẩu bằng PBKDF2-SHA-256 với 250.000 vòng và salt ngẫu nhiên, nên mật khẩu dài là quan trọng nhất.'],
            ['question' => 'Vì sao mỗi lần kết quả lại khác?', 'answer' => 'Mỗi lần dùng salt và IV ngẫu nhiên mới, nên cùng một văn bản không bao giờ cho cùng kết quả. Kết quả nào cũng giải mã được.'],
            ['question' => 'Tôi có giải mã được văn bản từ công cụ khác không?', 'answer' => 'Chỉ văn bản do công cụ này tạo. Các công cụ khác dùng định dạng khác.'],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt không hỗ trợ mã hóa ở đây. Hãy dùng trang an toàn (https).',
            'password_required' => 'Hãy nhập mật khẩu',
            'invalid' => 'Đây không phải văn bản do công cụ này mã hóa',
            'wrong_password' => 'Sai mật khẩu, hoặc văn bản đã bị thay đổi',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'Tạo emoji ngẫu nhiên',
        'title' => 'Tạo emoji ngẫu nhiên',
        'description' => 'Lấy emoji ngẫu nhiên từ mọi danh mục, hoặc chỉ mặt cười, động vật, đồ ăn, cờ và hơn nữa.',
        'faq' => [
            ['question' => 'Có thật sự ngẫu nhiên không?', 'answer' => 'Có. Công cụ dùng bộ sinh số ngẫu nhiên an toàn của trình duyệt.'],
            ['question' => 'Vì sao một số emoji trông khác nhau?', 'answer' => 'Mỗi hệ điều hành vẽ emoji bằng phông riêng, nên trên Apple, Android và Windows chúng trông hơi khác.'],
        ],
    ],

    'number-to-words' => [
        'name' => 'Đọc số thành chữ',
        'title' => 'Chuyển số thành chữ trực tuyến',
        'description' => 'Đọc số thành chữ bằng tiếng Việt, tiếng Anh, tiếng Tây Ban Nha hoặc tiếng Nhật, kể cả số thập phân.',
        'faq' => [
            ['question' => 'Đọc được số lớn đến đâu?', 'answer' => 'Phần nguyên tối đa 30 chữ số, phần thập phân bao nhiêu cũng được.'],
            ['question' => 'Số thập phân được đọc thế nào?', 'answer' => 'Đọc từng chữ số sau dấu phẩy, ví dụ 3,14 là "ba phẩy một bốn".'],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'too_large' => 'Số chỉ được tối đa :digits chữ số',
        ],
    ],

];

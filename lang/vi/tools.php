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
            'expand_all' => 'Mở rộng tất cả',
            'collapse_all' => 'Thu gọn tất cả',
            'search' => 'Tìm khóa và giá trị',
            'matches' => ':count kết quả',
            'no_matches' => 'Không có kết quả',
            'select_node' => 'Bấm vào một nút để xem đường dẫn',
            'copy_path' => 'Sao chép đường dẫn',
            'empty' => 'Dán JSON vào bên trái để xem dạng cây.',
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

];

<?php

return [
    'json-formatter' => [
        'name' => 'Định dạng JSON',
        'title' => 'Công cụ định dạng & kiểm tra JSON trực tuyến',
        'description' => 'Định dạng, kiểm tra, rút gọn và sắp xếp JSON. Lỗi hiển thị đúng dòng và cột.',
        'faq' => [
            [
                'question' => 'JSON của tôi có được gửi lên máy chủ không?',
                'answer' => 'Không. Việc định dạng và kiểm tra chạy hoàn toàn trong trình duyệt của bạn.',
            ],
            [
                'question' => 'Tôi có thể rút gọn JSON không?',
                'answer' => 'Có. Chọn Chế độ là Rút gọn để xóa mọi khoảng trắng.',
            ],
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
            [
                'question' => 'JSON của tôi có được gửi lên máy chủ không?',
                'answer' => 'Không. JSON được phân tích và hiển thị dạng cây hoàn toàn trong trình duyệt của bạn.',
            ],
            [
                'question' => 'Làm sao lấy đường dẫn tới một giá trị?',
                'answer' => 'Bấm vào một dòng bất kỳ trong cây. Đường dẫn, ví dụ $.users[0].name, hiện bên dưới cây kèm nút sao chép.',
            ],
            [
                'question' => 'Có mở được tệp lớn không?',
                'answer' => 'Có. Ban đầu chỉ các cấp đầu được hiển thị, các cấp sâu hơn chỉ được dựng khi bạn mở, nên tài liệu lớn vẫn nhanh.',
            ],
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
            [
                'question' => 'Công cụ có kiểm tra XML không?',
                'answer' => 'Có. Trình phân tích XML của trình duyệt kiểm tra tài liệu và báo lỗi đầu tiên.',
            ],
            [
                'question' => 'Chú thích và CDATA có được giữ lại không?',
                'answer' => 'Có. Chú thích, CDATA và chỉ thị xử lý được giữ nguyên.',
            ],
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
            [
                'question' => 'Hỗ trợ những phương ngữ SQL nào?',
                'answer' => 'SQL chuẩn, MySQL, PostgreSQL, SQLite, SQL Server (T-SQL) và Oracle PL/SQL.',
            ],
            [
                'question' => 'Truy vấn của tôi có bị thực thi không?',
                'answer' => 'Không. Truy vấn chỉ được định dạng lại trong trình duyệt và không bao giờ được chạy.',
            ],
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
            [
                'question' => 'Có thể khôi phục mã đã rút gọn không?',
                'answer' => 'Có. Dán mã đã rút gọn và mã sẽ được thụt lề lại thành các dòng dễ đọc.',
            ],
            [
                'question' => 'Mã của tôi có bị thay đổi chức năng không?',
                'answer' => 'Không. Chỉ khoảng trắng và xuống dòng thay đổi.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'Chuyển đổi JSON, YAML, XML & CSV',
        'title' => 'Chuyển JSON sang YAML, XML, CSV hoặc TOML trực tuyến',
        'description' => 'Chuyển đổi dữ liệu qua lại giữa JSON, YAML, XML, CSV và TOML.',
        'faq' => [
            [
                'question' => 'Đối tượng lồng nhau được ghi ra CSV thế nào?',
                'answer' => 'Mỗi dòng phải là một đối tượng. Giá trị lồng nhau được ghi dưới dạng văn bản JSON trong ô.',
            ],
            [
                'question' => 'XML được ánh xạ sang JSON thế nào?',
                'answer' => 'Thuộc tính thành khóa bắt đầu bằng @, phần tử lặp lại thành mảng, văn bản hỗn hợp nằm trong #text.',
            ],
        ],
        'labels' => [
            'invalid_input' => 'Dữ liệu đầu vào không hợp lệ',
            'xml_unsupported' => 'Đầu vào XML cần trình duyệt hỗ trợ DOMParser.',
            'csv_needs_rows' => 'Đầu ra CSV cần một danh sách đối tượng, ví dụ [{"id": 1}].',
            'row' => 'dòng :row',
            'toml_needs_table' => 'Xuất TOML cần đối tượng JSON ở cấp cao nhất, ví dụ {"name": "app"}.',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown sang HTML',
        'title' => 'Chuyển Markdown sang HTML có xem trước',
        'description' => 'Chuyển Markdown kiểu GitHub sang HTML và xem trước kết quả.',
        'faq' => [
            [
                'question' => 'Dùng kiểu Markdown nào?',
                'answer' => 'Markdown kiểu GitHub, gồm bảng, danh sách việc và khối mã.',
            ],
            [
                'question' => 'Bản xem trước có an toàn không?',
                'answer' => 'Có. Bản xem trước hiển thị trong môi trường cách ly, không chạy được script.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML sang Markdown',
        'title' => 'Chuyển HTML sang Markdown trực tuyến',
        'description' => 'Chuyển HTML sang Markdown gọn gàng, chuẩn CommonMark hoặc kiểu GitHub, ngay trong trình duyệt.',
        'faq' => [
            [
                'question' => 'CommonMark và GFM khác nhau thế nào?',
                'answer' => 'CommonMark là chuẩn Markdown nghiêm ngặt. Markdown kiểu GitHub mở rộng chuẩn này với bảng, gạch ngang chữ và danh sách việc. Ở chế độ CommonMark, bảng và chữ gạch ngang được giữ nguyên dạng HTML, điều mà CommonMark cho phép.',
            ],
            [
                'question' => 'Script và style có được chuyển đổi không?',
                'answer' => 'Không. Các phần tử script, style và biểu mẫu bị loại bỏ vì Markdown không có cách viết tương ứng.',
            ],
            [
                'question' => 'Có thể chuyển Markdown ngược lại sang HTML không?',
                'answer' => 'Có. Hãy dùng công cụ Markdown sang HTML, có kèm xem trước trực tiếp.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Chuyển đổi Unix timestamp',
        'title' => 'Chuyển Unix timestamp sang ngày giờ',
        'description' => 'Chuyển Unix timestamp sang ngày giờ và ngược lại, theo UTC và múi giờ của bạn.',
        'faq' => [
            [
                'question' => 'Giây hay mili giây?',
                'answer' => 'Cả hai. Số có từ 12 chữ số trở lên được hiểu là mili giây.',
            ],
            [
                'question' => 'Tôi có thể nhập định dạng ngày nào?',
                'answer' => 'ISO 8601 như 2026-01-31T09:00:00Z và hầu hết định dạng ngày phổ biến.',
            ],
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
            [
                'question' => 'Nhập được những định dạng nào?',
                'answer' => 'HEX (#rgb, #rrggbb, có alpha), rgb(), hsl() và oklch() theo cú pháp mới hoặc dùng dấu phẩy.',
            ],
            [
                'question' => 'OKLCH là gì?',
                'answer' => 'Không gian màu mà các thay đổi bằng nhau trông khác biệt như nhau với mắt người. Mọi trình duyệt hiện đại đều hỗ trợ.',
            ],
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
            [
                'question' => 'Có thể chuyển nhiều dòng cùng lúc không?',
                'answer' => 'Có. Mỗi dòng được chuyển riêng.',
            ],
            [
                'question' => 'Từ viết tắt có được xử lý không?',
                'answer' => 'Có. "getUserByID" và "HTTPResponse" được tách đúng từ.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Mã hóa & giải mã Base64',
        'title' => 'Công cụ mã hóa & giải mã Base64 trực tuyến',
        'description' => 'Mã hóa văn bản sang Base64 hoặc giải mã Base64, hỗ trợ đầy đủ UTF-8.',
        'faq' => [
            [
                'question' => 'Base64 an toàn cho URL là gì?',
                'answer' => 'Dùng - và _ thay cho + và /, bỏ dấu = ở cuối để dùng được trong URL.',
            ],
            [
                'question' => 'Có hỗ trợ tiếng Việt có dấu và emoji không?',
                'answer' => 'Có. Văn bản được mã hóa UTF-8 trước.',
            ],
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
            [
                'question' => 'Thành phần URL hay URL đầy đủ?',
                'answer' => 'Thành phần URL mã hóa cả / ? & =. URL đầy đủ giữ lại chúng để URL vẫn hoạt động.',
            ],
            [
                'question' => 'Dấu + có được giải mã thành khoảng trắng không?',
                'answer' => 'Có, khi giải mã thành phần URL, giống dữ liệu biểu mẫu HTML.',
            ],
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
            [
                'question' => 'Dán token vào đây có an toàn không?',
                'answer' => 'Token chỉ được giải mã trong trình duyệt. Tuy vậy, hãy tránh chia sẻ token đang dùng thật.',
            ],
            [
                'question' => 'Công cụ có xác minh chữ ký không?',
                'answer' => 'Không. Xác minh cần secret hoặc public key, vốn không nên rời khỏi máy chủ.',
            ],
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
            [
                'question' => 'Nên dùng phiên bản nào?',
                'answer' => 'UUID v7 và ULID sắp xếp theo thời gian tạo, phù hợp làm khóa cơ sở dữ liệu. UUID v4 hoàn toàn ngẫu nhiên.',
            ],
            [
                'question' => 'Chúng có đủ ngẫu nhiên không?',
                'answer' => 'Có. Chúng dùng bộ sinh số ngẫu nhiên an toàn mật mã của trình duyệt.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'Tạo mã băm',
        'title' => 'Tạo mã băm MD5, SHA-1, SHA-256 & SHA-512',
        'description' => 'Tạo mã băm MD5, SHA-1, SHA-256, SHA-384 và SHA-512 cho bất kỳ văn bản nào.',
        'faq' => [
            [
                'question' => 'Có thể dùng để băm mật khẩu không?',
                'answer' => 'Không nên lưu mật khẩu bằng mã băm thường. Hãy dùng bcrypt hoặc Argon2 trên máy chủ.',
            ],
            [
                'question' => 'MD5 còn an toàn không?',
                'answer' => 'Chỉ dùng để kiểm tra tổng. MD5 và SHA-1 không còn an toàn cho mục đích bảo mật.',
            ],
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
            [
                'question' => 'Có đếm được từ tiếng Nhật hoặc tiếng Trung không?',
                'answer' => 'Có. Từ được tách bằng bộ phân đoạn văn bản theo ngôn ngữ của trình duyệt.',
            ],
            [
                'question' => 'Thời gian đọc được tính thế nào?',
                'answer' => 'Theo 200 từ mỗi phút, làm tròn lên.',
            ],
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
            [
                'question' => 'XML của tôi có được gửi lên máy chủ không?',
                'answer' => 'Không. XML được phân tích và hiển thị dạng cây trong trình duyệt của bạn.',
            ],
            [
                'question' => 'Thuộc tính được hiển thị thế nào?',
                'answer' => 'Thuộc tính hiện là khóa bắt đầu bằng @, ví dụ @id. Văn bản xen giữa các phần tử con hiện là #text.',
            ],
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
            [
                'question' => 'JavaScript trong HTML có chạy không?',
                'answer' => 'Không. Bản xem trước là khung cách ly đã tắt script, nên mã bạn dán không thể chạy hay truy cập trang này.',
            ],
            [
                'question' => 'HTML của tôi có bị tải lên không?',
                'answer' => 'Không. Việc định dạng và xem trước đều diễn ra trong trình duyệt.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'Kiểm tra CSS',
        'title' => 'Công cụ kiểm tra lỗi CSS trực tuyến',
        'description' => 'Tìm thuộc tính lạ, giá trị sai, selector lỗi và dấu ngoặc chưa đóng, kèm số dòng.',
        'faq' => [
            [
                'question' => 'Công cụ dựa vào đâu để biết CSS hợp lệ?',
                'answer' => 'Nó hỏi bộ xử lý CSS của trình duyệt. Thuộc tính hoặc giá trị mà trình duyệt không hỗ trợ sẽ được báo, nên kết quả theo chuẩn trình duyệt hiện đại.',
            ],
            [
                'question' => 'Vì sao thuộc tính có tiền tố bị báo?',
                'answer' => 'Tiền tố như -moz- chỉ chạy trên một trình duyệt. Nếu trình duyệt hiện tại không nhận ra, nó được liệt kê để bạn xem còn cần hay không.',
            ],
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
            [
                'question' => 'Tôi có tải tệp .xlsx lên được không?',
                'answer' => 'Không trực tiếp. Hãy chọn các ô trong Excel, sao chép rồi dán vào đây. Bạn cũng có thể mở tệp CSV.',
            ],
            [
                'question' => 'HTML có được escape không?',
                'answer' => 'Có. Các ký tự như < và & trong ô được escape, nên bảng hiển thị đúng nội dung bạn đã dán.',
            ],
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
            [
                'question' => 'Làm sao công cụ biết tôi nhập hệ nào?',
                'answer' => 'Dùng tiền tố: 0x cho hex, 0b cho nhị phân, 0o cho bát phân. Không có tiền tố thì chỉ chữ số là thập phân, có chữ A-F là hex. Bạn cũng có thể chọn ở mục Từ.',
            ],
            [
                'question' => 'Có giới hạn độ lớn không?',
                'answer' => 'Gần như không. Số được xử lý như số nguyên lớn nên giữ đủ mọi chữ số.',
            ],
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
            [
                'question' => 'Nên dùng cỡ chữ gốc bao nhiêu?',
                'answer' => 'Trình duyệt mặc định 16px, nên 1rem = 16px. Hãy đổi nếu trang của bạn đặt cỡ chữ khác cho thẻ html.',
            ],
            [
                'question' => 'Tôi có dán CSS vào được không?',
                'answer' => 'Có. Mọi giá trị rem (hoặc px khi đổi chiều) trong văn bản đều được chuyển, phần còn lại giữ nguyên.',
            ],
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
            [
                'question' => 'Tint, shade và tone khác nhau thế nào?',
                'answer' => 'Tint pha thêm trắng, shade pha thêm đen, tone pha thêm xám. Mỗi hàng đi từ màu gốc đến màu pha hoàn toàn theo bước 10%.',
            ],
            [
                'question' => 'Tôi nhập được những định dạng màu nào?',
                'answer' => 'HEX (#3b82f6), rgb(), hsl() và oklch().',
            ],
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
            [
                'question' => 'Ảnh của tôi có bị tải lên không?',
                'answer' => 'Không. Tệp được trình duyệt đọc và không bao giờ rời khỏi thiết bị của bạn.',
            ],
            [
                'question' => 'Khi nào nên nhúng ảnh dạng Base64?',
                'answer' => 'Với biểu tượng và ảnh nhỏ, để bớt một lượt tải. Base64 lớn hơn tệp gốc khoảng một phần ba, nên ảnh lớn vẫn nên dùng tệp thường.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không đọc được tệp này dưới dạng ảnh',
        ],
    ],

    'background-remover' => [
        'name' => 'Xóa phông nền ảnh',
        'title' => 'Xóa nền ảnh online miễn phí',
        'description' => 'Xóa nền khỏi ảnh chỉ trong vài giây. Nhận ảnh PNG nền trong suốt hoặc đặt chủ thể lên nền màu đơn sắc.',
        'faq' => [
            [
                'question' => 'Ảnh của tôi có bị tải lên không?',
                'answer' => 'Chỉ khi dùng phương pháp AI. Ảnh có nền trơn một màu, như phần lớn logo và biểu tượng, được xử lý ngay trong trình duyệt và không bao giờ rời khỏi thiết bị của bạn. Ảnh chụp được gửi qua HTTPS đến máy chủ của chúng tôi để mô hình AI xử lý và bị xóa trong vòng một giờ. Ảnh không bao giờ được chia sẻ hay dùng cho mục đích nào khác.',
            ],
            [
                'question' => 'Các chế độ Tự nhận diện, AI và Nền một màu khác nhau thế nào?',
                'answer' => 'Nền một màu xóa một màu nền đồng đều với viền mượt, cho kết quả sắc nét nhất với logo, biểu tượng và đồ họa. AI tìm chủ thể trong ảnh chụp. Tự nhận diện dùng Nền một màu khi các cạnh ảnh của bạn cùng một màu, còn lại dùng AI. Tăng độ lệch màu nếu còn sót nền, giảm xuống nếu một phần chủ thể bị mất.',
            ],
            [
                'question' => 'Loại ảnh nào cho kết quả tốt nhất?',
                'answer' => 'Ảnh có một chủ thể rõ ràng, chẳng hạn như người, sản phẩm hoặc thú cưng, với phông nền khác biệt so với chủ thể. Tóc mảnh và vật thể trong suốt có thể cần chỉnh sửa lại đôi chút.',
            ],
            [
                'question' => 'Hỗ trợ những định dạng và kích thước nào?',
                'answer' => 'Ảnh PNG, JPG và WebP tối đa 20 MB và 6000 × 6000 pixel. Kết quả luôn là ảnh PNG, có cùng kích thước với ảnh gốc của bạn.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Hãy dùng ảnh PNG, JPG hoặc WebP tối đa 20 MB và 6000 × 6000 pixel',
            'rate_limited' => 'Bạn gửi quá nhiều ảnh trong thời gian ngắn. Vui lòng đợi một phút rồi thử lại',
            'timeout' => 'Quá trình này mất quá nhiều thời gian. Vui lòng thử lại hoặc dùng ảnh nhỏ hơn',
            'failed' => 'Không thể xóa nền của ảnh này. Vui lòng thử ảnh khác',
            'network' => 'Không thể kết nối đến máy chủ. Hãy kiểm tra kết nối mạng và thử lại',
            'method_solid' => 'Nền một màu · ngay trong trình duyệt',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => 'Nén ảnh',
        'title' => 'Nén ảnh online - Giảm dung lượng ảnh JPG, PNG & WebP',
        'description' => 'Giảm dung lượng ảnh JPG, PNG và WebP ngay trong trình duyệt. Chọn chất lượng và xem bạn tiết kiệm được bao nhiêu dung lượng. Không tải ảnh lên máy chủ.',
        'faq' => [
            [
                'question' => 'Ảnh của tôi có bị tải lên không?',
                'answer' => 'Không. Ảnh được nén ngay trong trình duyệt và không bao giờ rời khỏi thiết bị của bạn.',
            ],
            [
                'question' => 'Chế độ Thông minh hoạt động như thế nào?',
                'answer' => 'Chế độ này giữ ảnh chụp JPG ở định dạng JPG và lưu mọi ảnh khác, chẳng hạn ảnh chụp màn hình PNG và đồ họa, dưới dạng WebP. WebP nhỏ hơn PNG nhiều và vẫn giữ được nền trong suốt.',
            ],
            [
                'question' => 'Tôi nên chọn chất lượng bao nhiêu?',
                'answer' => '70–80% là mức cân bằng tốt cho ảnh trên web: tệp nhỏ đi nhiều mà khó nhận ra sự khác biệt. Chọn thấp hơn cho ảnh thu nhỏ, cao hơn cho ảnh mà người xem sẽ phóng to.',
            ],
            [
                'question' => 'Tại sao ảnh của tôi không nhỏ đi?',
                'answer' => 'Ảnh đã được nén tốt rồi. Khi nén lại không tiết kiệm thêm dung lượng, bạn sẽ nhận lại ảnh gốc.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt của bạn không thể mở ảnh này. Hãy thử tệp PNG, JPG, GIF hoặc WebP',
            'size_change' => 'trước đây :from (:percent)',
            'already_small' => 'đã được nén tốt, giữ nguyên ảnh gốc',
        ],
    ],

    'image-resizer' => [
        'name' => 'Đổi kích thước ảnh',
        'title' => 'Đổi kích thước ảnh online - Thay đổi chiều rộng & chiều cao theo pixel',
        'description' => 'Đổi kích thước ảnh JPG, PNG hoặc WebP theo chiều rộng và chiều cao chính xác bằng pixel, có thể giữ nguyên tỷ lệ. Chạy ngay trong trình duyệt của bạn.',
        'faq' => [
            [
                'question' => 'Làm sao để giữ nguyên tỷ lệ?',
                'answer' => 'Chỉ nhập chiều rộng hoặc chỉ nhập chiều cao và để ô còn lại bằng 0. Giá trị đó sẽ được tính tự động. Nếu nhập cả hai và chọn Giữ nguyên tỷ lệ, ảnh sẽ vừa khít trong kích thước đó.',
            ],
            [
                'question' => 'Tôi có thể phóng to ảnh không?',
                'answer' => 'Có, tối đa 10.000 pixel mỗi cạnh. Phóng to không thể thêm chi tiết nên ảnh nhỏ sẽ trông mềm hơn.',
            ],
            [
                'question' => 'Tôi sẽ nhận được định dạng nào?',
                'answer' => 'Giống với ảnh gốc: JPG vẫn là JPG, PNG vẫn là PNG và WebP vẫn là WebP. Các định dạng khác, như GIF, sẽ được lưu thành PNG.',
            ],
            [
                'question' => 'Ảnh của tôi có bị tải lên không?',
                'answer' => 'Không. Ảnh được đổi kích thước ngay trong trình duyệt và không bao giờ rời khỏi thiết bị của bạn.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt của bạn không thể mở ảnh này. Hãy thử tệp PNG, JPG, GIF hoặc WebP',
            'size_required' => 'Nhập chiều rộng, chiều cao hoặc cả hai',
            'too_large' => 'Kết quả tối đa là :max pixel mỗi cạnh',
            'original_size' => 'trước đây :size',
        ],
    ],

    'image-converter' => [
        'name' => 'Chuyển đổi ảnh',
        'title' => 'Chuyển đổi ảnh - Đổi PNG, JPG & WebP online',
        'description' => 'Chuyển đổi ảnh giữa PNG, JPG và WebP ngay trong trình duyệt: WebP sang PNG, PNG sang JPG, JPG sang WebP và nhiều hơn nữa. Không tải ảnh lên máy chủ.',
        'faq' => [
            [
                'question' => 'Tôi có thể chuyển đổi những định dạng nào?',
                'answer' => 'Mọi ảnh mà trình duyệt của bạn mở được, gồm PNG, JPG, GIF, WebP, SVG, BMP và AVIF, sang PNG, JPG hoặc WebP.',
            ],
            [
                'question' => 'Nền trong suốt sẽ ra sao?',
                'answer' => 'PNG và WebP giữ được nền trong suốt. JPG không lưu được độ trong suốt nên các vùng trong suốt sẽ được tô bằng màu nền bạn chọn.',
            ],
            [
                'question' => 'Chất lượng thay đổi điều gì?',
                'answer' => 'Mức độ nén của JPG và WebP. Chất lượng thấp hơn cho tệp nhỏ hơn. PNG là định dạng không mất dữ liệu nên không áp dụng chất lượng.',
            ],
            [
                'question' => 'Có hỗ trợ GIF động không?',
                'answer' => 'Chỉ khung hình đầu tiên được chuyển đổi.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt của bạn không thể mở ảnh này. Hãy thử tệp PNG, JPG, GIF hoặc WebP',
            'format_unsupported' => 'trình duyệt của bạn không thể lưu định dạng này, đã lưu dưới dạng PNG',
        ],
    ],

    'image-rotator' => [
        'name' => 'Xoay & Lật Ảnh',
        'title' => 'Xoay Ảnh Online - Xoay 90° & Lật Ảnh',
        'description' => 'Xoay ảnh 90°, 180° hoặc 270° và lật ảnh theo chiều ngang hoặc chiều dọc để tạo ảnh phản chiếu. Chạy ngay trong trình duyệt của bạn, không có gì được tải lên.',
        'faq' => [
            [
                'question' => 'Tại sao ảnh của tôi bị xoay ngang?',
                'answer' => 'Điện thoại lưu hướng cầm máy tách biệt với bức ảnh, và một số ứng dụng bỏ qua thông tin này. Hãy xoay ảnh tại đây rồi tải xuống để khắc phục triệt để.',
            ],
            [
                'question' => 'Làm thế nào để lật ảnh như trong gương?',
                'answer' => 'Bật Lật ngang để đổi trái và phải, giống như soi gương. Lật dọc sẽ làm ảnh bị đảo ngược từ trên xuống dưới.',
            ],
            [
                'question' => 'Xoay ảnh có làm giảm chất lượng không?',
                'answer' => 'Ảnh PNG giữ nguyên từng điểm ảnh. Ảnh JPG và WebP được lưu lại với chất lượng cao, nên sự khác biệt rất khó nhận ra.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Trình duyệt của bạn không thể mở ảnh này. Hãy thử tệp PNG, JPG, GIF hoặc WebP',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64 sang ảnh',
        'title' => 'Giải mã Base64 sang ảnh trực tuyến',
        'description' => 'Dán Base64 hoặc data URL để xem trước ảnh, xem kích thước và tải về dưới dạng tệp.',
        'faq' => [
            [
                'question' => 'Có cần tiền tố data:image/... không?',
                'answer' => 'Không. Base64 thuần cũng được. Loại ảnh được nhận diện từ các byte đầu của tệp.',
            ],
            [
                'question' => 'Hỗ trợ những định dạng nào?',
                'answer' => 'PNG, JPEG, GIF, WebP, SVG, BMP, ICO và AVIF, miễn là trình duyệt hiển thị được.',
            ],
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
            [
                'question' => 'Định dạng thập phân dùng để làm gì?',
                'answer' => 'Nó đọc và ghi mã ký tự, ví dụ 72 105 là "Hi". Với văn bản tiếng Anh đó là mã ASCII, với ký tự khác là mã Unicode.',
            ],
            [
                'question' => 'Có cần dấu cách giữa các byte không?',
                'answer' => 'Không. Chuỗi liền như 0100100001101001 sẽ tự được tách thành từng byte 8 bit.',
            ],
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
            [
                'question' => 'Mã hóa mạnh đến đâu?',
                'answer' => 'Công cụ dùng AES-256-GCM. Khóa được tạo từ mật khẩu bằng PBKDF2-SHA-256 với 250.000 vòng và salt ngẫu nhiên, nên mật khẩu dài là quan trọng nhất.',
            ],
            [
                'question' => 'Vì sao mỗi lần kết quả lại khác?',
                'answer' => 'Mỗi lần dùng salt và IV ngẫu nhiên mới, nên cùng một văn bản không bao giờ cho cùng kết quả. Kết quả nào cũng giải mã được.',
            ],
            [
                'question' => 'Tôi có giải mã được văn bản từ công cụ khác không?',
                'answer' => 'Chỉ văn bản do công cụ này tạo. Các công cụ khác dùng định dạng khác.',
            ],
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
            [
                'question' => 'Có thật sự ngẫu nhiên không?',
                'answer' => 'Có. Công cụ dùng bộ sinh số ngẫu nhiên an toàn của trình duyệt.',
            ],
            [
                'question' => 'Vì sao một số emoji trông khác nhau?',
                'answer' => 'Mỗi hệ điều hành vẽ emoji bằng phông riêng, nên trên Apple, Android và Windows chúng trông hơi khác.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => 'Trình tạo mã 2FA',
        'title' => 'Trình tạo mã 2FA - Lấy mã 2FA từ khóa bí mật (TOTP)',
        'description' => 'Dán khóa bí mật 2FA hoặc liên kết otpauth:// để nhận mã xác thực hai yếu tố 6 chữ số hiện tại. Mã được tạo ngay trong trình duyệt của bạn và tự động làm mới.',
        'faq' => [
            [
                'question' => 'Khóa bí mật 2FA của tôi có bị gửi đi đâu không?',
                'answer' => 'Không. Mã được tính toán ngay trong trình duyệt của bạn bằng Web Crypto API. Khóa bí mật của bạn không bao giờ được gửi đến máy chủ của chúng tôi hay được lưu lại.',
            ],
            [
                'question' => 'Tôi tìm khóa bí mật 2FA ở đâu?',
                'answer' => 'Khi bật xác thực hai yếu tố, hầu hết các trang web sẽ hiển thị mã QR kèm liên kết "không quét được?" để hiện khóa, là một chuỗi gồm chữ cái A–Z và chữ số 2–7.',
            ],
            [
                'question' => 'Tại sao mã của tôi bị từ chối?',
                'answer' => 'Mã phụ thuộc vào thời gian, vì vậy hãy kiểm tra xem đồng hồ trên thiết bị của bạn có chính xác không. Nếu trang web dùng thiết lập không chuẩn, hãy kiểm tra thêm số chữ số, chu kỳ và thuật toán.',
            ],
            [
                'question' => 'Tôi có thể dùng cho nhiều tài khoản không?',
                'answer' => 'Có. Hãy đặt mỗi khóa bí mật hoặc liên kết otpauth:// trên một dòng riêng để xem tất cả mã cùng lúc.',
            ],
            [
                'question' => 'Tôi có nên dùng công cụ này thay cho ứng dụng xác thực không?',
                'answer' => 'Hãy dùng để kiểm tra khóa bí mật, thiết lập tài khoản hoặc lấy mã khi bạn không có điện thoại bên cạnh. Với việc đăng nhập hằng ngày, hãy lưu khóa bí mật trong ứng dụng xác thực hoặc trình quản lý mật khẩu.',
            ],
        ],
        'labels' => [
            'empty' => 'Dán khóa bí mật 2FA hoặc liên kết otpauth:// vào bên trái để xem mã.',
            'next' => 'Tiếp theo:',
            'refreshes' => 'Mã mới sau :seconds giây',
            'invalid_secret' => 'Khóa bí mật 2FA không hợp lệ: :value. Hãy dùng chữ cái A–Z và chữ số 2–7.',
            'invalid_uri' => 'Không thể đọc liên kết otpauth:// này.',
            'hotp_unsupported' => 'Chỉ hỗ trợ mã dựa trên thời gian (otpauth://totp).',
            'needs_https' => 'Trình duyệt của bạn chỉ cho phép dùng công cụ này trên trang bảo mật (https).',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'Trình tạo mã QR',
        'title' => 'Tạo mã QR miễn phí - Tạo mã QR dạng SVG hoặc PNG',
        'description' => 'Biến liên kết, văn bản, thông tin đăng nhập Wi-Fi hoặc danh thiếp thành mã QR. Chọn màu sắc, kích thước và mức sửa lỗi, rồi tải xuống dạng SVG hoặc PNG. Không cần đăng ký, không có watermark.',
        'faq' => [
            [
                'question' => 'Mã QR này có hết hạn không?',
                'answer' => 'Không. Văn bản được lưu ngay trong mã QR chứ không nằm trên máy chủ, nên mã dùng được chừng nào nội dung còn hợp lệ. Không có liên kết chuyển hướng theo dõi nào có thể bị tắt.',
            ],
            [
                'question' => 'Nên tải SVG hay PNG?',
                'answer' => 'SVG là ảnh vector, luôn sắc nét ở mọi kích thước, nên phù hợp nhất để in ấn và dùng trong các công cụ thiết kế. PNG là ảnh điểm ảnh, dùng được ở mọi nơi như tài liệu, tin nhắn và trang web.',
            ],
            [
                'question' => 'Nên chọn mức sửa lỗi nào?',
                'answer' => 'Mức Trung bình phù hợp với hầu hết trường hợp. Hãy chọn Cao nếu mã được in nhỏ, có thể bị bẩn hoặc sẽ chèn logo lên trên. Mức Thấp tạo ra mã nhỏ gọn nhất cho văn bản dài hiển thị trên màn hình.',
            ],
            [
                'question' => 'Mã QR chứa được bao nhiêu văn bản?',
                'answer' => 'Tối đa 2.953 byte văn bản ở mức Thấp, hoặc 7.089 chữ số. Nội dung càng nhiều thì mã càng dày và càng khó quét, vì vậy hãy giữ liên kết ngắn gọn.',
            ],
            [
                'question' => 'Tôi có thể đổi màu không?',
                'answer' => 'Có. Bạn có thể nhập bất kỳ mã màu HEX nào, nhưng nên để mã màu tối trên nền sáng với độ tương phản cao. Nhiều trình quét không đọc được mã sáng trên nền tối.',
            ],
            [
                'question' => 'Văn bản của tôi có bị gửi đi đâu không?',
                'answer' => 'Không. Mã QR được tạo ngay trong trình duyệt của bạn, nên văn bản, kể cả mật khẩu Wi-Fi, không bao giờ đến máy chủ của chúng tôi.',
            ],
            [
                'question' => 'Tôi có thể thêm logo của mình không?',
                'answer' => 'Có. Hãy nhấp vào Mở tệp bên cạnh Logo rồi chọn một hình ảnh. Logo sẽ được đặt ở giữa mã, và mã sẽ chuyển sang mức sửa lỗi Cao để vẫn quét được. Hãy giữ kích thước logo ở mức 30% hoặc nhỏ hơn, và thử quét mã bằng điện thoại của bạn.',
            ],
        ],
        'labels' => [
            'details' => 'Phiên bản :version · :modules × :modules mô-đun',
            'too_long' => 'Văn bản này quá dài cho mã QR. Ở mức sửa lỗi này, giới hạn là :limit byte. Hãy rút ngắn văn bản hoặc chọn mức thấp hơn.',
            'invalid_color' => '":value" không phải là màu hợp lệ. Hãy dùng mã HEX như #000000.',
            'logo_level' => 'Sửa lỗi mức cao (logo)',
            'invalid_logo' => 'Logo phải là tệp hình ảnh, chẳng hạn PNG, JPG hoặc SVG.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'Tạo mã QR ngân hàng Việt Nam',
        'title' => 'Tạo mã QR ngân hàng Việt Nam - Tạo mã QR chuyển khoản (tĩnh hoặc động)',
        'description' => 'Tạo mã QR chuyển khoản ngân hàng mà mọi ứng dụng ngân hàng tại Việt Nam đều quét được. Chọn ngân hàng, nhập số tài khoản, rồi thêm số tiền và nội dung chuyển khoản để có mã QR động.',
        'faq' => [
            [
                'question' => 'Mã QR tĩnh và mã QR động khác nhau như thế nào?',
                'answer' => 'Mã QR tĩnh chỉ chứa ngân hàng và số tài khoản của bạn, nên người thanh toán tự nhập số tiền. Chỉ cần in một lần và dùng cho mọi lần thanh toán. Mã QR động còn chứa cả số tiền, nên người thanh toán chỉ cần xác nhận chuyển khoản. Hãy tạo mã mới cho mỗi đơn hàng hoặc hóa đơn.',
            ],
            [
                'question' => 'Ứng dụng nào quét được mã này?',
                'answer' => 'Mọi ứng dụng ngân hàng tại Việt Nam hỗ trợ chuyển khoản NAPAS 247, gồm Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB và VPBank, cùng các ví điện tử như MoMo và ZaloPay.',
            ],
            [
                'question' => 'Mã QR động có hết hạn không?',
                'answer' => 'Không. "Động" ở đây nghĩa là mã có kèm số tiền, không phải được lưu trực tuyến. Thông tin nằm ngay trong mã, nên mã dùng được chừng nào tài khoản còn hoạt động.',
            ],
            [
                'question' => 'Vì sao nội dung chuyển khoản của tôi bị bỏ dấu?',
                'answer' => 'Ngân hàng chỉ chấp nhận chữ không dấu, chữ số và khoảng trắng trong nội dung chuyển khoản, nên "Thanh toán" sẽ thành "Thanh toan". Nội dung dài tối đa 50 ký tự.',
            ],
            [
                'question' => 'Tôi có cần nhập tên chủ tài khoản không?',
                'answer' => 'Không. Ứng dụng ngân hàng của người thanh toán sẽ tra tên từ ngân hàng và số tài khoản, rồi hiển thị trước khi xác nhận chuyển khoản để người thanh toán kiểm tra.',
            ],
            [
                'question' => 'Thông tin ngân hàng của tôi có bị gửi đi đâu không?',
                'answer' => 'Không. Mã QR được tạo ngay trong trình duyệt của bạn, nên số tài khoản, số tiền và nội dung không bao giờ đến máy chủ của chúng tôi.',
            ],
            [
                'question' => 'Mã giao dịch dùng để làm gì?',
                'answer' => 'Dùng cho mã đơn hàng, hóa đơn hoặc mã đặt chỗ để bạn đối soát từng khoản thanh toán. Mã được lưu trong trường tham chiếu của mã QR và cũng được thêm vào đầu nội dung chuyển khoản, vì hầu hết ngân hàng chỉ hiển thị nội dung trong sao kê. Chỉ dùng chữ cái và chữ số, tối đa 25 ký tự.',
            ],
        ],
        'labels' => [
            'hint_account' => 'Số tài khoản trong ứng dụng ngân hàng của bạn, không có khoảng trắng. Không phải số thẻ.',
            'hint_type_static' => 'Chỉ chứa tài khoản của bạn. Người thanh toán tự nhập số tiền, nên bạn có thể in một lần và dùng lại.',
            'hint_type_dynamic' => 'Có kèm số tiền, nên người thanh toán chỉ cần xác nhận. Hãy tạo mã mới cho mỗi lần thanh toán.',
            'hint_transaction_id' => 'Mã đơn hàng hoặc số hóa đơn để đối soát thanh toán. Mã này được thêm vào đầu nội dung chuyển khoản.',
            'hint_note' => 'Hiển thị trong giao dịch chuyển khoản. Dấu sẽ được tự động bỏ.',
            'placeholder_account' => 'VD: 0123456789',
            'placeholder_amount' => 'VD: 250000',
            'placeholder_transaction_id' => 'VD: DH1024',
            'placeholder_note' => 'VD: Thanh toan don hang',
            'any_amount' => 'Số tiền do người thanh toán nhập',
            'invalid_account' => 'Nhập số tài khoản hợp lệ: tối đa 19 chữ cái hoặc chữ số.',
            'invalid_bank' => 'Hãy chọn một ngân hàng trong danh sách.',
            'invalid_amount' => 'Nhập số tiền cho mã QR động, hoặc chọn Tĩnh để người thanh toán tự nhập.',
            'note_too_long' => 'Mã giao dịch và nội dung chuyển khoản cộng lại tối đa :max ký tự.',
            'invalid_transaction_id' => 'Mã giao dịch chỉ được chứa chữ cái và chữ số, tối đa :max ký tự.',
        ],
    ],

    'number-to-words' => [
        'name' => 'Đọc số thành chữ',
        'title' => 'Chuyển số thành chữ trực tuyến',
        'description' => 'Đọc số thành chữ bằng tiếng Việt, tiếng Anh, tiếng Tây Ban Nha hoặc tiếng Nhật, kể cả số thập phân.',
        'faq' => [
            [
                'question' => 'Đọc được số lớn đến đâu?',
                'answer' => 'Phần nguyên tối đa 30 chữ số, phần thập phân bao nhiêu cũng được.',
            ],
            [
                'question' => 'Số thập phân được đọc thế nào?',
                'answer' => 'Đọc từng chữ số sau dấu phẩy, ví dụ 3,14 là "ba phẩy một bốn".',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'too_large' => 'Số chỉ được tối đa :digits chữ số',
        ],
    ],

    'toml-validator' => [
        'name' => 'Kiểm tra TOML',
        'title' => 'Công cụ kiểm tra cú pháp TOML trực tuyến',
        'description' => 'Kiểm tra tệp TOML như Cargo.toml hay pyproject.toml và tìm lỗi cú pháp kèm dòng và cột.',
        'faq' => [
            [
                'question' => 'Hỗ trợ phiên bản TOML nào?',
                'answer' => 'TOML 1.0, phiên bản hiện tại mà Cargo, Poetry, uv và hầu hết công cụ dùng.',
            ],
            [
                'question' => 'Tệp của tôi có bị tải lên không?',
                'answer' => 'Không. Tệp được phân tích trong trình duyệt.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML không hợp lệ',
            'location' => 'dòng :line, cột :column',
            'valid' => 'TOML hợp lệ.',
            'summary' => ':tables bảng và :keys khóa.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'Kiểm tra JavaScript',
        'title' => 'Công cụ kiểm tra cú pháp JavaScript trực tuyến',
        'description' => 'Tìm lỗi cú pháp JavaScript kèm dòng và cột. Mã chỉ được phân tích, không bao giờ được chạy.',
        'faq' => [
            [
                'question' => 'Mã của tôi có bị chạy không?',
                'answer' => 'Không. Mã chỉ được phân tích bằng bộ phân tích acorn, không có gì được thực thi.',
            ],
            [
                'question' => 'Có kiểm tra lỗi logic hay phong cách không?',
                'answer' => 'Không. Chỉ kiểm tra cú pháp: ngoặc, dấu phẩy, từ khóa… Dùng linter như ESLint để tìm lỗi logic và phong cách.',
            ],
        ],
        'labels' => [
            'invalid' => 'JavaScript không hợp lệ',
            'location' => 'dòng :line, cột :column',
            'valid' => 'Không tìm thấy lỗi cú pháp.',
            'summary' => 'Đã phân tích dưới dạng :type với :statements câu lệnh cấp cao nhất.',
            'module' => 'module',
            'script' => 'script',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Làm đẹp mã Lua',
        'title' => 'Công cụ định dạng & làm đẹp mã Lua trực tuyến',
        'description' => 'Định dạng mã Lua với thụt lề và khoảng cách nhất quán. Dùng StyLua, công cụ định dạng Lua phổ biến.',
        'faq' => [
            [
                'question' => 'Hỗ trợ những phiên bản Lua nào?',
                'answer' => 'Lua 5.1 đến 5.4 và Luau (Roblox).',
            ],
            [
                'question' => 'Mã của tôi có bị tải lên không?',
                'answer' => 'Không. StyLua chạy trong trình duyệt dưới dạng WebAssembly nên mã không rời khỏi thiết bị.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không định dạng được mã Lua',
            'location' => 'dòng :line, cột :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'Chuyển JSON sang JSONL',
        'title' => 'Chuyển JSON sang JSONL (JSON Lines) trực tuyến',
        'description' => 'Chuyển mảng JSON thành JSON Lines, mỗi đối tượng một dòng, hoặc chuyển JSONL ngược lại thành mảng JSON.',
        'faq' => [
            [
                'question' => 'JSONL là gì?',
                'answer' => 'JSON Lines là định dạng văn bản với mỗi dòng một giá trị JSON. Nó được dùng cho log, xuất dữ liệu và bộ dữ liệu học máy vì có thể đọc từng dòng.',
            ],
            [
                'question' => 'Nếu JSON không phải mảng thì sao?',
                'answer' => 'Một đối tượng đơn sẽ thành một dòng.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON không hợp lệ',
            'location' => 'dòng :line, cột :column',
            'invalid_line' => 'JSON không hợp lệ ở dòng :line',
        ],
    ],

    'toml-to-json' => [
        'name' => 'Chuyển TOML sang JSON',
        'title' => 'Chuyển TOML sang JSON trực tuyến',
        'description' => 'Chuyển tệp cấu hình TOML sang JSON. Hỗ trợ bảng, mảng bảng và ngày tháng.',
        'faq' => [
            [
                'question' => 'Ngày tháng TOML được chuyển thế nào?',
                'answer' => 'Ngày giờ thành chuỗi ISO 8601, vì JSON không có kiểu ngày.',
            ],
            [
                'question' => 'Tệp của tôi có bị tải lên không?',
                'answer' => 'Không. Việc chuyển đổi chạy trong trình duyệt.',
            ],
        ],
        'labels' => [
            'invalid' => 'TOML không hợp lệ',
            'location' => 'dòng :line, cột :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'Chuyển JSON sang TOML',
        'title' => 'Chuyển JSON sang TOML trực tuyến',
        'description' => 'Chuyển JSON sang TOML cho tệp cấu hình. Đối tượng lồng nhau thành bảng.',
        'faq' => [
            [
                'question' => 'Giá trị null thì sao?',
                'answer' => 'TOML không có null nên các khóa có giá trị null sẽ bị bỏ qua.',
            ],
            [
                'question' => 'Vì sao JSON phải là đối tượng?',
                'answer' => 'Tài liệu TOML luôn là một bảng khóa, nên cấp cao nhất của JSON phải là đối tượng, không phải mảng hay giá trị đơn.',
            ],
        ],
        'labels' => [
            'invalid' => 'JSON không hợp lệ',
            'location' => 'dòng :line, cột :column',
            'needs_object' => 'Cấp cao nhất phải là đối tượng JSON, ví dụ {"name": "app"}.',
            'cannot_convert' => 'Không chuyển được sang TOML',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'Chuyển HTML sang JSX',
        'title' => 'Chuyển HTML sang JSX cho React',
        'description' => 'Chuyển HTML sang JSX cho React: className, htmlFor, đối tượng style, thuộc tính camelCase và thẻ tự đóng.',
        'faq' => [
            [
                'question' => 'Công cụ thay đổi những gì?',
                'answer' => 'class thành className, for thành htmlFor, style nội tuyến thành đối tượng, thuộc tính như tabindex thành camelCase, thẻ rỗng tự đóng và chú thích thành chú thích JSX.',
            ],
            [
                'question' => 'HTML có bị chạy không?',
                'answer' => 'Không. HTML được phân tích trong template không hoạt động, nên script và trình xử lý sự kiện không bao giờ chạy.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Tạo bảng Markdown',
        'title' => 'Tạo bảng Markdown từ Excel hoặc CSV',
        'description' => 'Dán ô từ Excel, Google Sheets hoặc CSV để nhận bảng Markdown căn chỉnh gọn gàng.',
        'faq' => [
            [
                'question' => 'Bảng dùng được ở đâu?',
                'answer' => 'Trên GitHub, GitLab, Notion, Obsidian và mọi nơi hỗ trợ bảng GitHub Flavored Markdown.',
            ],
            [
                'question' => 'Ký tự | trong ô thì sao?',
                'answer' => 'Nó được escape thành \\| để không làm vỡ bảng.',
            ],
        ],
        'labels' => [
            'empty' => 'Không tìm thấy dòng nào',
            'column' => 'Cột :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'Tạo bảng LaTeX',
        'title' => 'Tạo bảng LaTeX từ Excel hoặc CSV',
        'description' => 'Dán ô từ bảng tính hoặc CSV để nhận bảng tabular LaTeX, ký tự đặc biệt đã được escape.',
        'faq' => [
            [
                'question' => 'Ký tự đặc biệt có được xử lý không?',
                'answer' => 'Có. Các ký tự như &, %, $, # và _ được escape để bảng biên dịch được.',
            ],
            [
                'question' => 'Tôi có bỏ viền được không?',
                'answer' => 'Có. Tắt Viền để có bảng gọn với một đường kẻ dưới tiêu đề.',
            ],
        ],
        'labels' => [
            'empty' => 'Không tìm thấy dòng nào',
            'caption' => 'Chú thích bảng',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'Chuyển inch sang pixel',
        'title' => 'Chuyển đổi inch sang pixel (và pixel sang inch)',
        'description' => 'Chuyển inch sang pixel và ngược lại theo DPI bất kỳ, cho màn hình, in ấn và kích thước ảnh.',
        'faq' => [
            [
                'question' => 'Nên dùng DPI bao nhiêu?',
                'answer' => '96 cho CSS và hầu hết màn hình, 72 cho Mac đời cũ và một số công cụ thiết kế, 300 cho in ấn.',
            ],
            [
                'question' => 'Tôi có chuyển nhiều giá trị được không?',
                'answer' => 'Có. Nhập mỗi giá trị một dòng.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI phải lớn hơn 0',
            'invalid' => 'Không phải số: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'Chuyển đổi số La Mã',
        'title' => 'Chuyển đổi số La Mã & ngày tháng để xăm',
        'description' => 'Chuyển số sang số La Mã và ngược lại, và đổi ngày tháng sang số La Mã để xăm hoặc khắc.',
        'faq' => [
            [
                'question' => 'Viết ngày tháng bằng số La Mã thế nào?',
                'answer' => 'Nhập với dấu chấm, gạch chéo hoặc gạch ngang, ví dụ 25.12.2020. Mỗi phần được chuyển và giữ nguyên dấu phân cách: XXV.XII.MMXX.',
            ],
            [
                'question' => 'Số lớn nhất là bao nhiêu?',
                'answer' => '3999 (MMMCMXCIX), số lớn nhất trong số La Mã chuẩn.',
            ],
        ],
        'labels' => [
            'range' => ':value nằm ngoài phạm vi. Số La Mã từ 1 đến 3999.',
            'invalid' => 'Không phải số hay số La Mã: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => 'Tính tốc độ phát',
        'title' => 'Tính thời lượng theo tốc độ phát video & podcast',
        'description' => 'Tính thời gian xem video, khóa học hay nghe podcast ở tốc độ 1.25×, 1.5×, 2× hoặc bất kỳ.',
        'faq' => [
            [
                'question' => 'Nhập thời gian theo định dạng nào?',
                'answer' => '1:23:45, 23:45, số giây, hoặc 1h 20m 30s.',
            ],
            [
                'question' => 'Tôi có tính cả danh sách phát được không?',
                'answer' => 'Nhập mỗi thời lượng một dòng để xem từng mục ở tốc độ mới.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải thời lượng: :value',
            'saves' => 'tiết kiệm :time',
            'adds' => 'thêm :time',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'Chuỗi JSON nhiều dòng',
        'title' => 'Chuyển văn bản nhiều dòng thành chuỗi JSON',
        'description' => 'Biến văn bản nhiều dòng thành chuỗi JSON với \\n và dấu nháy đã escape, hoặc chuyển chuỗi JSON về văn bản.',
        'faq' => [
            [
                'question' => 'Vì sao chuỗi JSON không thể nhiều dòng?',
                'answer' => 'JSON không cho phép xuống dòng trực tiếp trong chuỗi. Phải viết thành \\n, còn dấu nháy thành \\".',
            ],
            [
                'question' => 'Tôi có chuyển ngược lại được không?',
                'answer' => 'Có. Chọn Giải mã, hoặc bấm Đảo chiều, để chuyển chuỗi JSON về văn bản thường.',
            ],
        ],
        'labels' => [
            'invalid' => 'Đây không phải chuỗi JSON hợp lệ',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => 'Nhiều dòng thành một dòng',
        'title' => 'Chuyển nhiều dòng thành một dòng trực tuyến',
        'description' => 'Nối nhiều dòng thành một dòng bằng dấu cách, dấu phẩy hoặc dấu phân cách bất kỳ.',
        'faq' => [
            [
                'question' => 'Tôi có tạo danh sách phân cách bằng dấu phẩy được không?',
                'answer' => 'Có. Chọn Dấu phẩy hoặc Phẩy + cách làm dấu phân cách.',
            ],
            [
                'question' => 'Cắt khoảng trắng làm gì?',
                'answer' => 'Xóa khoảng trắng ở đầu và cuối mỗi dòng và bỏ dòng trống.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => 'Tạo chữ nhỏ',
        'title' => 'Tạo chữ nhỏ - ᴄʜữ ɴʜỏ, chỉ số trên & chỉ số dưới',
        'description' => 'Tạo chữ nhỏ dạng small caps, chỉ số trên và chỉ số dưới để dán vào bất cứ đâu.',
        'faq' => [
            [
                'question' => 'Vì sao một số chữ không đổi?',
                'answer' => 'Unicode không có phiên bản nhỏ cho mọi chữ, nhất là chỉ số dưới. Những chữ đó được giữ nguyên.',
            ],
            [
                'question' => 'Tôi dùng được ở đâu?',
                'answer' => 'Trong tiểu sử mạng xã hội, tên người dùng, tin nhắn và tài liệu. Đây là văn bản Unicode, không phải phông chữ.',
            ],
        ],
        'labels' => [
            'small_caps' => 'Small caps',
            'superscript' => 'Chỉ số trên',
            'subscript' => 'Chỉ số dưới',
        ],
    ],

    'vertical-text-generator' => [
        'name' => 'Tạo chữ dọc',
        'title' => 'Tạo chữ dọc - Viết văn bản từ trên xuống',
        'description' => 'Viết văn bản theo chiều dọc, từ trên xuống. Mỗi dòng thành một cột, từ trái sang phải hoặc phải sang trái.',
        'faq' => [
            [
                'question' => 'Làm sao để có nhiều cột?',
                'answer' => 'Viết mỗi cột trên một dòng riêng trong ô nhập.',
            ],
            [
                'question' => 'Có dùng được với tiếng Nhật, tiếng Trung không?',
                'answer' => 'Có. Chọn Phải sang trái để có cách viết dọc truyền thống.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'Tạo chữ glitch',
        'title' => 'Tạo chữ glitch - Chữ Zalgo rùng rợn',
        'description' => 'Biến văn bản thành chữ glitch (Zalgo) rùng rợn với các dấu Unicode chồng lên nhau. Sao chép và dán ở bất cứ đâu.',
        'faq' => [
            [
                'question' => 'Chữ glitch hoạt động thế nào?',
                'answer' => 'Các dấu kết hợp Unicode được thêm phía trên, xuyên qua và phía dưới mỗi chữ. Chúng chồng lên nhau và tràn sang các dòng bên cạnh.',
            ],
            [
                'question' => 'Có hiển thị ở mọi nơi không?',
                'answer' => 'Hầu hết ứng dụng đều hiển thị, nhưng một số trang giới hạn hoặc xóa các dấu này. Dùng mức Nhẹ để hiển thị tốt nhất.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => 'Điểm dễ đọc',
        'title' => 'Tính điểm dễ đọc Flesch-Kincaid',
        'description' => 'Tính điểm Flesch Reading Ease và cấp lớp Flesch-Kincaid của văn bản tiếng Anh.',
        'faq' => [
            [
                'question' => 'Điểm thế nào là tốt?',
                'answer' => 'Với độc giả phổ thông, nên đạt Reading Ease từ 60 trở lên, hoặc cấp lớp từ 8 trở xuống.',
            ],
            [
                'question' => 'Có dùng cho ngôn ngữ khác được không?',
                'answer' => 'Các công thức được làm cho tiếng Anh. Kết quả với ngôn ngữ khác không đáng tin cậy.',
            ],
        ],
        'labels' => [
            'no_words' => 'Hãy nhập văn bản tiếng Anh',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Cấp lớp Flesch-Kincaid',
            'sentences' => 'Số câu',
            'words' => 'Số từ',
            'syllables' => 'Số âm tiết',
            'words_per_sentence' => 'Từ mỗi câu',
            'syllables_per_word' => 'Âm tiết mỗi từ',
            'very_easy' => 'Rất dễ',
            'easy' => 'Dễ',
            'fairly_easy' => 'Khá dễ',
            'standard' => 'Bình thường',
            'fairly_difficult' => 'Khá khó',
            'difficult' => 'Khó',
            'very_difficult' => 'Rất khó',
        ],
    ],

    'random-color-generator' => [
        'name' => 'Tạo màu ngẫu nhiên',
        'title' => 'Tạo màu ngẫu nhiên - HEX, RGB & HSL',
        'description' => 'Tạo màu ngẫu nhiên dạng HEX, RGB hoặc HSL, từ mọi màu hoặc chỉ tông pastel, rực rỡ hay tối.',
        'faq' => [
            [
                'question' => 'Màu được chọn thế nào?',
                'answer' => 'Sắc độ, độ bão hòa và độ sáng được chọn ngẫu nhiên trong phạm vi của tông màu bạn chọn.',
            ],
            [
                'question' => 'Tôi có sao chép một màu được không?',
                'answer' => 'Có. Bấm vào ô màu để sao chép giá trị.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => 'Tạo mật khẩu dễ nhớ',
        'title' => 'Tạo mật khẩu dễ nhớ - Cụm từ ngẫu nhiên',
        'description' => 'Tạo mật khẩu mạnh từ các từ tiếng Anh ngẫu nhiên, dễ nhớ và dễ gõ.',
        'faq' => [
            [
                'question' => 'Mật khẩu này có an toàn không?',
                'answer' => 'Có, nếu đủ dài. Mỗi từ thêm khoảng 8,8 bit ngẫu nhiên; 5 từ kèm một số cho khoảng 51 bit. Hãy dùng từ 6 từ trở lên cho tài khoản quan trọng.',
            ],
            [
                'question' => 'Mật khẩu có bị gửi đi đâu không?',
                'answer' => 'Không. Chúng được tạo trong trình duyệt bằng bộ sinh số ngẫu nhiên an toàn.',
            ],
        ],
        'labels' => [
            'strength' => 'Mỗi mật khẩu có khoảng :bits bit ngẫu nhiên.',
        ],
    ],

    'username-generator' => [
        'name' => 'Tạo tên người dùng',
        'title' => 'Tạo tên người dùng ngẫu nhiên cho game & Twitch',
        'description' => 'Tạo tên người dùng độc đáo cho game, Twitch, mạng xã hội hoặc tài khoản thử nghiệm.',
        'faq' => [
            [
                'question' => 'Tên được tạo thế nào?',
                'answer' => 'Ghép một tính từ và một danh từ tiếng Anh ngẫu nhiên, có thể thêm số để độc đáo hơn.',
            ],
            [
                'question' => 'Những tên này còn trống không?',
                'answer' => 'Chúng là ngẫu nhiên, hãy kiểm tra trên trang bạn muốn dùng.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Có hay Không',
        'title' => 'Trình chọn Có hay Không ngẫu nhiên',
        'description' => 'Không quyết được? Nhận câu trả lời Có hoặc Không ngẫu nhiên, có thể thêm "Có thể".',
        'faq' => [
            [
                'question' => 'Câu trả lời có thật sự ngẫu nhiên không?',
                'answer' => 'Có. Mỗi câu trả lời có khả năng như nhau, được chọn bằng bộ sinh số ngẫu nhiên an toàn của trình duyệt.',
            ],
            [
                'question' => 'Có trả lời "Có thể" được không?',
                'answer' => 'Có. Bật Thêm "Có thể".',
            ],
        ],
        'labels' => [
            'yes' => 'Có',
            'no' => 'Không',
            'maybe' => 'Có thể',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => 'Sự thật hay Thử thách',
        'title' => 'Trình tạo Sự thật hay Thử thách ngẫu nhiên',
        'description' => 'Nhận câu hỏi sự thật và thử thách ngẫu nhiên cho tiệc tùng và buổi chơi game. Phù hợp cả gia đình.',
        'faq' => [
            [
                'question' => 'Có phù hợp với gia đình không?',
                'answer' => 'Có. Mọi câu hỏi và thử thách đều phù hợp với bạn bè và gia đình.',
            ],
            [
                'question' => 'Câu hỏi bằng ngôn ngữ nào?',
                'answer' => 'Câu hỏi và thử thách bằng tiếng Anh.',
            ],
        ],
        'labels' => [
            'truth' => 'Sự thật',
            'dare' => 'Thử thách',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'Câu nói lẹo lưỡi ngẫu nhiên',
        'title' => 'Câu nói lẹo lưỡi tiếng Anh ngẫu nhiên',
        'description' => 'Nhận một câu nói lẹo lưỡi tiếng Anh kinh điển để luyện phát âm hoặc thách đố bạn bè.',
        'faq' => [
            [
                'question' => 'Nên dùng thế nào?',
                'answer' => 'Nói mỗi câu ba lần, mỗi lần nhanh hơn. Rất hợp để luyện phát âm và khởi động trước khi thuyết trình.',
            ],
            [
                'question' => 'Bằng ngôn ngữ nào?',
                'answer' => 'Đây là các câu nói lẹo lưỡi tiếng Anh kinh điển.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'Tục ngữ ngẫu nhiên',
        'title' => 'Tục ngữ tiếng Anh ngẫu nhiên',
        'description' => 'Nhận một câu tục ngữ tiếng Anh truyền thống ngẫu nhiên để lấy cảm hứng, dạy học hay gợi ý viết.',
        'faq' => [
            [
                'question' => 'Tục ngữ lấy từ đâu?',
                'answer' => 'Đây là những câu tục ngữ tiếng Anh truyền thống quen thuộc.',
            ],
            [
                'question' => 'Tôi có lấy câu khác được không?',
                'answer' => 'Có. Bấm Tạo để có câu mới.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'Câu đố kiến thức ngẫu nhiên',
        'title' => 'Câu hỏi kiến thức chung ngẫu nhiên kèm đáp án',
        'description' => 'Nhận câu hỏi kiến thức chung ngẫu nhiên kèm đáp án cho các buổi đố vui và chơi game.',
        'faq' => [
            [
                'question' => 'Có những chủ đề nào?',
                'answer' => 'Khoa học, địa lý, thiên nhiên, cơ thể người, con số và hơn nữa.',
            ],
            [
                'question' => 'Câu hỏi bằng ngôn ngữ nào?',
                'answer' => 'Câu hỏi bằng tiếng Anh.',
            ],
        ],
        'labels' => [
            'question' => 'Câu hỏi',
            'answer' => 'Đáp án',
        ],
    ],

    'random-word-generator' => [
        'name' => 'Tạo từ ngẫu nhiên',
        'title' => 'Tạo từ ngẫu nhiên - Tiếng Anh, Pháp & Tây Ban Nha',
        'description' => 'Lấy danh từ, tính từ, động từ tiếng Anh ngẫu nhiên, hoặc từ tiếng Pháp và Tây Ban Nha kèm nghĩa.',
        'faq' => [
            [
                'question' => 'Từ ngẫu nhiên dùng để làm gì?',
                'answer' => 'Gợi ý vẽ, ý tưởng viết, trò chơi chữ, đặt tên và luyện ngoại ngữ.',
            ],
            [
                'question' => 'Từ tiếng Pháp và Tây Ban Nha có nghĩa không?',
                'answer' => 'Có. Mỗi từ kèm nghĩa tiếng Anh trong ngoặc.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'Tạo tên tiếng Nhật ngẫu nhiên',
        'title' => 'Tạo tên tiếng Nhật ngẫu nhiên kèm kanji',
        'description' => 'Tạo tên Nhật ngẫu nhiên bằng kanji kèm cách đọc romaji, từ họ và tên phổ biến.',
        'faq' => [
            [
                'question' => 'Đây có phải tên Nhật thật không?',
                'answer' => 'Có. Chúng ghép họ Nhật phổ biến và tên được ưa chuộng.',
            ],
            [
                'question' => 'Vì sao họ đứng trước?',
                'answer' => 'Trong tiếng Nhật họ đứng trước. Phần romaji trong ngoặc dùng thứ tự tên trước họ sau như tiếng Anh.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'Tạo tên kỳ ảo',
        'title' => 'Tạo tên kỳ ảo - Người lùn, phù thủy, ma cà rồng & D&D',
        'description' => 'Tạo tên cho nhân vật kỳ ảo: tiên tộc, người lùn, phù thủy, ma cà rồng, long nhân, tiefling, thần và hơn nữa.',
        'faq' => [
            [
                'question' => 'Tên có độc đáo không?',
                'answer' => 'Tên được ghép từ âm tiết và danh hiệu nên có rất nhiều tổ hợp mới.',
            ],
            [
                'question' => 'Tôi có dùng trong game hay truyện được không?',
                'answer' => 'Có. Tên được tạo tự động, bạn dùng tùy ý.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => 'Tạo tên địa danh',
        'title' => 'Tạo tên thị trấn, vương quốc & trường học kỳ ảo',
        'description' => 'Tạo tên thị trấn, vương quốc, địa danh, trường phép thuật, trường học và ý tưởng bối cảnh truyện.',
        'faq' => [
            [
                'question' => 'Bối cảnh truyện là gì?',
                'answer' => 'Một ý tưởng một dòng về nơi câu chuyện diễn ra, như một thành phố bay nơi trăm năm chưa có mưa.',
            ],
            [
                'question' => 'Tôi có dùng tên trong game hay truyện được không?',
                'answer' => 'Có. Tên được tạo tự động, bạn dùng tùy ý.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => 'Tạo tên sách',
        'title' => 'Tạo tên sách - Kỳ ảo, trinh thám, lãng mạn & khoa học viễn tưởng',
        'description' => 'Gợi ý tên sách cho truyện kỳ ảo, trinh thám, lãng mạn, khoa học viễn tưởng và giật gân.',
        'faq' => [
            [
                'question' => 'Đây có phải tên sách thật không?',
                'answer' => 'Không. Chúng được tạo từ mẫu, dù tên ngắn có thể trùng với sách đã có.',
            ],
            [
                'question' => 'Tôi có chọn thể loại được không?',
                'answer' => 'Có, hoặc chọn Bất kỳ để trộn lẫn.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'Ý tưởng hóa trang Halloween',
        'title' => 'Tạo ý tưởng hóa trang Halloween ngẫu nhiên',
        'description' => 'Nhận ý tưởng hóa trang Halloween ngẫu nhiên cho một người hoặc cả nhóm.',
        'faq' => [
            [
                'question' => 'Công cụ gợi ý kiểu gì?',
                'answer' => 'Một nhân vật kinh điển kèm chút biến tấu, như ma cà rồng disco hay xác ướp buồn ngủ.',
            ],
            [
                'question' => 'Có hóa trang nhóm không?',
                'answer' => 'Có. Bật Hóa trang nhóm để có ý tưởng cho bạn bè và gia đình.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'Môn thể thao ngẫu nhiên',
        'title' => 'Chọn môn thể thao ngẫu nhiên',
        'description' => 'Chọn môn thể thao ngẫu nhiên cho trò chơi, giờ thể dục, đề tài vẽ hoặc thử điều mới.',
        'faq' => [
            [
                'question' => 'Có bao nhiêu môn thể thao?',
                'answer' => 'Hơn 60 môn, từ bắn cung đến yoga.',
            ],
            [
                'question' => 'Có chọn không trùng lặp được không?',
                'answer' => 'Có. Mỗi danh sách không bao giờ lặp lại một môn.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => 'Chuyển đổi độ dài',
        'title' => 'Chuyển đổi độ dài: mét, feet, inch, dặm và hơn nữa',
        'description' => 'Chuyển đổi độ dài hệ mét và hệ Anh: milimét, xentimét, mét, kilômét, inch, feet, yard, dặm và hải lý.',
        'faq' => [
            [
                'question' => '1 inch bằng bao nhiêu xentimét?',
                'answer' => 'Đúng 2,54 cm. Từ năm 1959, 1 inch được định nghĩa là 25,4 mm.',
            ],
            [
                'question' => 'Có thể trộn đơn vị trong một danh sách không?',
                'answer' => 'Có. Ghi đơn vị sau số, như 6 ft hoặc 12 in, và dòng đó sẽ được đổi từ đơn vị ấy.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'weight-converter' => [
        'name' => 'Chuyển đổi khối lượng',
        'title' => 'Chuyển đổi khối lượng: kilôgam, pound, ounce, stone và hơn nữa',
        'description' => 'Chuyển đổi khối lượng giữa gam, kilôgam, tấn, ounce, pound, stone, tấn Mỹ, tấn Anh và carat.',
        'faq' => [
            [
                'question' => '1 kilôgam bằng bao nhiêu pound?',
                'answer' => 'Khoảng 2,2046. 1 pound đúng bằng 0,45359237 kg.',
            ],
            [
                'question' => 'Tấn Mỹ và tấn Anh khác nhau thế nào?',
                'answer' => 'Tấn Mỹ (tấn ngắn) là 2.000 lb, khoảng 907 kg. Tấn Anh (tấn dài) là 2.240 lb, khoảng 1.016 kg. Tấn hệ mét là 1.000 kg.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'volume-converter' => [
        'name' => 'Chuyển đổi thể tích',
        'title' => 'Chuyển đổi thể tích: lít, gallon, cốc, ounce chất lỏng và hơn nữa',
        'description' => 'Chuyển đổi thể tích chất lỏng và nấu ăn giữa mililít, lít, mét khối, thìa cà phê, thìa canh, cốc, pint, quart và gallon Mỹ hoặc Anh.',
        'faq' => [
            [
                'question' => 'Gallon Mỹ và gallon Anh có bằng nhau không?',
                'answer' => 'Không. Gallon Mỹ khoảng 3,785 L, gallon Anh khoảng 4,546 L. Pint và ounce chất lỏng cũng khác nhau.',
            ],
            [
                'question' => 'Dùng loại cốc nào?',
                'answer' => 'Cốc đo lường Mỹ, bằng 1/16 gallon Mỹ, khoảng 236,6 mL.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'area-converter' => [
        'name' => 'Chuyển đổi diện tích',
        'title' => 'Chuyển đổi diện tích: mét vuông, feet vuông, mẫu Anh, héc-ta và hơn nữa',
        'description' => 'Chuyển đổi diện tích giữa milimét, xentimét, mét, kilômét vuông, héc-ta, inch, feet, yard, dặm vuông và mẫu Anh.',
        'faq' => [
            [
                'question' => '1 mét vuông bằng bao nhiêu feet vuông?',
                'answer' => 'Khoảng 10,764.',
            ],
            [
                'question' => '1 mẫu Anh (acre) rộng bao nhiêu?',
                'answer' => '43.560 feet vuông, khoảng 4.047 m² hay 0,405 héc-ta.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'time-converter' => [
        'name' => 'Chuyển đổi thời gian',
        'title' => 'Chuyển đổi đơn vị thời gian: giây, phút, giờ, ngày, năm và hơn nữa',
        'description' => 'Chuyển đổi khoảng thời gian giữa nano giây, mili giây, giây, phút, giờ, ngày, tuần, tháng, năm, thập kỷ và thế kỷ.',
        'faq' => [
            [
                'question' => 'Một tháng hay một năm được tính là bao lâu?',
                'answer' => 'Năm Gregory trung bình 365,2425 ngày, tháng bằng một phần mười hai, khoảng 30,44 ngày. Dùng ngày khi cần khoảng lịch chính xác.',
            ],
            [
                'question' => 'Có đổi mốc thời gian sang ngày được không?',
                'answer' => 'Hãy dùng công cụ Chuyển đổi Unix timestamp. Công cụ này đổi độ dài thời gian.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'temperature-converter' => [
        'name' => 'Chuyển đổi nhiệt độ',
        'title' => 'Chuyển đổi nhiệt độ: độ C, độ F, Kelvin và Rankine',
        'description' => 'Chuyển đổi nhiệt độ giữa độ C, độ F, Kelvin và Rankine.',
        'faq' => [
            [
                'question' => 'Công thức đổi độ C sang độ F là gì?',
                'answer' => '°F = °C × 9/5 + 32. Ví dụ, 20 °C là 68 °F.',
            ],
            [
                'question' => 'Có đổi được nhiệt độ âm không?',
                'answer' => 'Có. Nhập dấu trừ, như -40. Ở -40 độ, thang C và F trùng nhau.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'speed-converter' => [
        'name' => 'Chuyển đổi tốc độ',
        'title' => 'Chuyển đổi tốc độ: km/h, mph, m/s, hải lý/giờ và Mach',
        'description' => 'Chuyển đổi tốc độ giữa mét trên giây, kilômét trên giờ, dặm trên giờ, hải lý trên giờ, feet trên giây và Mach.',
        'faq' => [
            [
                'question' => 'Đổi km/h sang mph thế nào?',
                'answer' => 'Chia cho 1,609344. Ví dụ, 100 km/h khoảng 62,14 mph.',
            ],
            [
                'question' => 'Mach 1 ở đây là bao nhiêu?',
                'answer' => '343 m/s, tốc độ âm thanh trong không khí khô ở 20 °C. Giá trị thực thay đổi theo nhiệt độ và độ cao.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'Chuyển đổi dung lượng dữ liệu',
        'title' => 'Chuyển đổi dung lượng: byte, KB, MB, GB, TB và GiB',
        'description' => 'Chuyển đổi kích thước tệp và ổ đĩa giữa bit, byte, kilobyte, megabyte, gigabyte, terabyte và các dạng nhị phân KiB, MiB, GiB, TiB.',
        'faq' => [
            [
                'question' => 'Sao ổ 1 TB chỉ hiện khoảng 931 GB?',
                'answer' => 'Nhà sản xuất dùng đơn vị thập phân (1 TB = 10¹² byte), còn nhiều hệ điều hành hiển thị đơn vị nhị phân (1 TiB = 2⁴⁰ byte). 1 TB khoảng 0,909 TiB, hiển thị là "931 GB".',
            ],
            [
                'question' => 'b và B khác nhau thế nào?',
                'answer' => 'b thường là bit, B hoa là byte, bằng 8 bit. Tốc độ mạng thường tính bằng bit.',
            ],
        ],
        'labels' => [
            'invalid' => 'Không phải số: :value',
            'invalid_unit' => 'Đơn vị không xác định: :value',
            'unknown_unit' => 'Hãy chọn đơn vị nguồn và đơn vị đích',
        ],
    ],

    'currency-converter' => [
        'name' => 'Chuyển đổi tiền tệ',
        'title' => 'Chuyển đổi tiền tệ: USD, EUR, GBP, JPY, VND và 60 loại tiền',
        'description' => 'Quy đổi tiền giữa 60 loại tiền tệ trên thế giới, gồm đô la Mỹ, euro, bảng Anh, yên Nhật và đồng Việt Nam, với tỷ giá cập nhật hằng ngày.',
        'faq' => [
            [
                'question' => 'Tỷ giá được cập nhật bao lâu một lần?',
                'answer' => 'Mỗi ngày một lần. Đây là tỷ giá trung bình thị trường, nằm giữa giá mua và giá bán, nên ngân hàng hoặc thẻ của bạn có thể áp dụng tỷ giá hơi khác.',
            ],
            [
                'question' => 'Có thể chia sẻ kết quả quy đổi không?',
                'answer' => 'Có. Địa chỉ trang lưu số tiền và loại tiền bạn chọn, nên bạn có thể đánh dấu trang hoặc gửi đường liên kết cho người khác.',
            ],
        ],
        'labels' => [
            'amount' => 'Số tiền',
            'rate_updated' => 'Tỷ giá trung bình thị trường · cập nhật :date',
            'common_amounts' => 'Số tiền thường dùng',
            'other_currencies' => 'Theo các loại tiền khác',
            'invalid' => 'Không phải số tiền: :value',
            'rates_unavailable' => 'Không tải được tỷ giá. Hãy kiểm tra kết nối và thử lại.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Công cụ tính phí Etsy',
        'title' => 'Công cụ tính phí Etsy - Phí Etsy, lợi nhuận và giá hòa vốn',
        'description' => 'Tính phí đăng bán, phí giao dịch, phí xử lý thanh toán và phí Offsite Ads của Etsy, đồng thời xem lợi nhuận và biên lợi nhuận trên mỗi đơn hàng.',
        'faq' => [
            [
                'question' => 'Etsy tính những loại phí nào cho mỗi đơn hàng?',
                'answer' => 'Phí đăng bán $0,20, phí giao dịch 6,5% trên giá sản phẩm cộng phí vận chuyển, và phí xử lý thanh toán, là 3% + $0,25 tại Hoa Kỳ. Offsite Ads tính thêm 12% hoặc 15% khi một quảng cáo mang về đơn hàng.',
            ],
            [
                'question' => 'Tôi nên nhập những gì vào mục chi phí?',
                'answer' => 'Mọi khoản bạn phải trả cho sản phẩm: nguyên vật liệu, bao bì và cước vận chuyển bạn trả. Nếu không áp dụng thì để phí vận chuyển hoặc chi phí là 0.',
            ],
            [
                'question' => 'Giá hòa vốn là gì?',
                'answer' => 'Mức giá sản phẩm thấp nhất mà đơn hàng đủ bù mọi khoản phí Etsy và chi phí của bạn, tức là lợi nhuận bằng 0.',
            ],
            [
                'question' => 'Các khoản phí có luôn chính xác không?',
                'answer' => 'Công cụ dựa trên mức phí tiêu chuẩn mà Etsy công bố. Một số quốc gia có thêm phí vận hành theo quy định hoặc phí quy đổi tiền tệ, và thuế bán hàng không được tính, vì vậy hãy kiểm tra tài khoản thanh toán Etsy của bạn để biết số tiền cuối cùng.',
            ],
        ],
        'fields' => [
            'price' => 'Giá sản phẩm',
            'shipping' => 'Phí vận chuyển thu của khách',
            'costs' => 'Chi phí của bạn',
        ],
        'labels' => [
            'order_total' => 'Tổng giá trị đơn hàng',
            'total_fees' => 'Tổng phí',
            'of_order' => 'Chiếm :percent đơn hàng',
            'costs' => 'Chi phí của bạn',
            'profit' => 'Lợi nhuận',
            'margin' => 'Biên lợi nhuận',
            'break_even' => 'Giá hòa vốn',
            'break_even_hint' => 'Giá thấp nhất để không bị lỗ',
            'listing_fee' => 'Phí đăng bán',
            'transaction_fee' => 'Phí giao dịch',
            'processing_fee' => 'Xử lý thanh toán',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Công cụ tính phí Shopify',
        'title' => 'Công cụ tính phí Shopify - Phí giao dịch và lợi nhuận mỗi đơn hàng',
        'description' => 'Tính phí thẻ Shopify Payments và phí giao dịch của bên thứ ba trên các gói Basic, Grow và Advanced, đồng thời xem lợi nhuận trên mỗi đơn hàng.',
        'faq' => [
            [
                'question' => 'Shopify thu bao nhiêu cho mỗi đơn hàng?',
                'answer' => 'Với Shopify Payments tại Hoa Kỳ, thanh toán thẻ trực tuyến có phí 2,9% + $0,30 cho gói Basic, 2,7% + $0,30 cho gói Grow và 2,5% + $0,30 cho gói Advanced.',
            ],
            [
                'question' => 'Phí giao dịch của bên thứ ba là gì?',
                'answer' => 'Nếu bạn dùng nhà cung cấp thanh toán khác như PayPal, Shopify tính 2% cho gói Basic, 1% cho gói Grow và 0,6% cho gói Advanced, cộng với phí riêng của nhà cung cấp đó.',
            ],
            [
                'question' => 'Giá gói hàng tháng có được tính vào không?',
                'answer' => 'Không. Công cụ chỉ hiển thị các khoản phí trên từng đơn hàng. Hãy chia giá gói hàng tháng cho số đơn hàng của bạn để biết chi phí gói trên mỗi đơn.',
            ],
        ],
        'fields' => [
            'price' => 'Giá sản phẩm',
            'shipping' => 'Phí vận chuyển thu của khách',
            'costs' => 'Chi phí của bạn',
        ],
        'labels' => [
            'order_total' => 'Tổng giá trị đơn hàng',
            'total_fees' => 'Tổng phí',
            'of_order' => 'Chiếm :percent giá trị đơn hàng',
            'costs' => 'Chi phí của bạn',
            'profit' => 'Lợi nhuận',
            'margin' => 'Biên lợi nhuận',
            'break_even' => 'Giá hòa vốn',
            'break_even_hint' => 'Giá thấp nhất để không bị lỗ',
            'card_fee' => 'Phí thẻ',
            'third_party_fee' => 'Phí bên thứ ba',
            'paypal_fee' => 'Phí PayPal',
            'gateway_note' => 'Chưa bao gồm phí riêng của nhà cung cấp thanh toán của bạn.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'Công cụ tính phí eBay',
        'title' => 'Công cụ tính phí eBay - Phí giá trị cuối cùng & lợi nhuận',
        'description' => 'Tính phí giá trị cuối cùng của eBay, phí mỗi đơn hàng và chi phí Promoted Listings, đồng thời xem lợi nhuận và giá hòa vốn của bạn.',
        'faq' => [
            [
                'question' => 'Phí giá trị cuối cùng của eBay là bao nhiêu?',
                'answer' => 'Với hầu hết các danh mục tại Mỹ, mức phí là 13,6% trên tổng số tiền người mua thanh toán, tối đa đến $7.500, và 2,35% cho phần vượt quá. Một số danh mục dùng mức phí khác, nên bạn có thể thay đổi tỷ lệ này.',
            ],
            [
                'question' => 'Phí mỗi đơn hàng là gì?',
                'answer' => '$0,30 cho đơn hàng từ $10 trở xuống và $0,40 cho đơn hàng lớn hơn.',
            ],
            [
                'question' => 'Promoted Listings được tính như thế nào?',
                'answer' => 'Hãy nhập tỷ lệ quảng cáo của bạn. Công cụ sẽ tính phí này trên tổng giá trị đơn hàng, đúng như cách eBay tính phí cho một đơn bán có quảng cáo.',
            ],
            [
                'question' => 'Đã bao gồm thuế bán hàng chưa?',
                'answer' => 'Chưa. eBay cũng tính phí giá trị cuối cùng trên khoản thuế bán hàng mà họ thu, nên phí thực tế của bạn có thể cao hơn một chút.',
            ],
        ],
        'fields' => [
            'price' => 'Giá sản phẩm',
            'shipping' => 'Phí vận chuyển đã thu',
            'costs' => 'Chi phí của bạn',
        ],
        'labels' => [
            'order_total' => 'Tổng đơn hàng',
            'total_fees' => 'Tổng phí',
            'of_order' => 'Chiếm :percent giá trị đơn hàng',
            'costs' => 'Chi phí của bạn',
            'profit' => 'Lợi nhuận',
            'margin' => 'Biên lợi nhuận',
            'break_even' => 'Giá hòa vốn',
            'break_even_hint' => 'Giá thấp nhất để không bị lỗ',
            'final_value_fee' => 'Phí giá trị cuối cùng',
            'per_order_fee' => 'Phí mỗi đơn hàng',
            'promoted_fee' => 'Promoted Listings',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'Công cụ tính phí PayPal',
        'title' => 'Công cụ tính phí PayPal - Phí & số tiền cần yêu cầu',
        'description' => 'Xem PayPal trừ bao nhiêu từ một khoản thanh toán, hoặc cần yêu cầu bao nhiêu để nhận đúng số tiền mong muốn sau khi trừ phí.',
        'faq' => [
            [
                'question' => 'PayPal thu phí bao nhiêu?',
                'answer' => 'Tại Mỹ, thanh toán qua PayPal Checkout có phí 3,49% + $0,49, thanh toán bằng thẻ là 2,99% + $0,49 và thanh toán hàng hóa và dịch vụ là 2,99%. Thanh toán quốc tế cộng thêm 1,5%.',
            ],
            [
                'question' => 'Làm thế nào để nhận được chính xác một số tiền?',
                'answer' => 'Chọn "Số tiền cần yêu cầu" và nhập số tiền bạn muốn nhận. Công cụ sẽ tính số tiền cần yêu cầu để sau khi trừ phí bạn nhận đủ số tiền đó.',
            ],
            [
                'question' => 'Tôi nên chọn loại thanh toán nào?',
                'answer' => 'PayPal Checkout dành cho các khoản thanh toán qua nút PayPal trên website của bạn, thanh toán bằng thẻ dành cho thẻ thanh toán qua PayPal, và hàng hóa và dịch vụ dành cho các khoản thanh toán được gửi đến bạn từ tài khoản PayPal.',
            ],
        ],
        'fields' => [
            'amount' => 'Số tiền thanh toán',
            'target' => 'Số tiền bạn muốn nhận',
        ],
        'labels' => [
            'payment' => 'Thanh toán',
            'fee' => 'Phí PayPal',
            'you_receive' => 'Bạn nhận được',
            'request' => 'Số tiền cần yêu cầu',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => 'Công cụ tính biên lợi nhuận',
        'title' => 'Công cụ tính biên lợi nhuận - Biên lợi nhuận, tỷ lệ markup và giá bán',
        'description' => 'Tính lợi nhuận, biên lợi nhuận và markup từ giá vốn và giá bán, hoặc tìm giá bán theo biên lợi nhuận hay markup mục tiêu.',
        'faq' => [
            [
                'question' => 'Biên lợi nhuận (margin) và markup khác nhau như thế nào?',
                'answer' => 'Biên lợi nhuận là lợi nhuận tính theo tỷ lệ trên giá bán. Markup là lợi nhuận tính theo tỷ lệ trên giá vốn. Một món hàng giá vốn 40 $ bán với giá 100 $ có biên lợi nhuận 60% và markup 150%.',
            ],
            [
                'question' => 'Làm thế nào để tìm giá bán theo biên lợi nhuận mục tiêu?',
                'answer' => 'Chọn "Giá từ biên lợi nhuận" và nhập giá vốn cùng biên lợi nhuận bạn muốn. Giá bán = giá vốn ÷ (1 − biên lợi nhuận).',
            ],
            [
                'question' => 'Vì sao biên lợi nhuận không thể là 100%?',
                'answer' => 'Biên lợi nhuận 100% nghĩa là món hàng không tốn chi phí, nên với một giá vốn thực tế thì không có mức giá nào đạt được điều đó.',
            ],
        ],
        'fields' => [
            'cost' => 'Giá vốn',
            'price' => 'Giá bán',
            'margin' => 'Biên lợi nhuận mục tiêu',
            'markup' => 'Markup mục tiêu',
        ],
        'labels' => [
            'margin_too_high' => 'Biên lợi nhuận phải nhỏ hơn 100%',
            'cost' => 'Giá vốn',
            'price' => 'Giá bán',
            'profit' => 'Lợi nhuận',
            'margin' => 'Biên lợi nhuận',
            'markup' => 'Markup',
        ],
    ],

    'loan-calculator' => [
        'name' => 'Máy tính khoản vay',
        'title' => 'Máy tính khoản vay - Tiền trả hàng tháng, lãi suất và thời gian trả hết nợ',
        'description' => 'Tính số tiền trả hàng tháng, tổng tiền lãi và tổng chi phí của khoản vay, đồng thời xem việc trả thêm giúp rút ngắn thời hạn vay như thế nào.',
        'faq' => [
            [
                'question' => 'Số tiền trả hàng tháng được tính như thế nào?',
                'answer' => 'Công cụ dùng công thức trả góp (amortization) tiêu chuẩn: số tiền trả = P × r ÷ (1 − (1 + r)^−n), trong đó P là số tiền vay, r là lãi suất hàng tháng (lãi suất năm ÷ 12) và n là số tháng.',
            ],
            [
                'question' => 'Trả thêm mỗi tháng có tác dụng gì?',
                'answer' => 'Mọi khoản trả thêm đều được tính thẳng vào tiền gốc, nên mỗi tháng phát sinh ít lãi hơn. Khoản vay kết thúc sớm hơn và tổng chi phí thấp hơn.',
            ],
            [
                'question' => 'Công cụ có tính phí, bảo hiểm hay thuế không?',
                'answer' => 'Không. Công cụ chỉ tính tiền gốc và tiền lãi với lãi suất cố định. Hãy cộng riêng các loại phí vay, bảo hiểm hoặc thuế bất động sản.',
            ],
            [
                'question' => 'Nếu lãi suất là 0% thì sao?',
                'answer' => 'Số tiền vay được chia đều cho số tháng và không tính lãi.',
            ],
        ],
        'fields' => [
            'amount' => 'Số tiền vay',
            'rate' => 'Lãi suất hàng năm',
            'term_years' => 'Thời hạn vay (năm)',
            'term_months' => 'Thời hạn vay (tháng)',
            'extra' => 'Trả thêm hàng tháng',
        ],
        'labels' => [
            'term_required' => 'Nhập thời hạn vay tối thiểu 1 tháng',
            'term_too_long' => 'Thời hạn vay tối đa là 100 năm',
            'monthly_payment' => 'Tiền trả hàng tháng',
            'includes_extra' => 'Bao gồm :amount trả thêm',
            'total_interest' => 'Tổng tiền lãi',
            'of_total' => 'Chiếm :percent tổng số tiền đã trả',
            'interest_saved' => 'Ít hơn :amount tiền lãi',
            'total_paid' => 'Tổng số tiền đã trả',
            'payoff_time' => 'Thời gian trả hết nợ',
            'payments' => ':count kỳ trả hàng tháng',
            'time_saved' => 'Sớm hơn :time',
            'principal' => 'Số tiền vay',
            'interest' => 'Tiền lãi',
            'note' => 'Giả định lãi suất cố định, trả hàng tháng và không có phí.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => 'Máy tính khoản vay thế chấp mua nhà',
        'title' => 'Máy tính khoản vay thế chấp - Tiền trả hàng tháng kèm thuế và bảo hiểm',
        'description' => 'Tính số tiền trả thế chấp hàng tháng từ giá nhà, tiền trả trước, lãi suất và thời hạn vay, bao gồm thuế bất động sản, bảo hiểm và phí HOA.',
        'faq' => [
            [
                'question' => 'Khoản trả hàng tháng bao gồm những gì?',
                'answer' => 'Tiền gốc và lãi của khoản vay, cộng một phần mười hai thuế bất động sản và bảo hiểm nhà hàng năm, cộng phí HOA hàng tháng (nếu có).',
            ],
            [
                'question' => 'Tôi cần trả trước bao nhiêu?',
                'answer' => 'Tùy vào bên cho vay và loại khoản vay. Mức 20% khá phổ biến vì thường tránh được bảo hiểm thế chấp tư nhân (PMI), nhưng nhiều khoản vay chấp nhận mức thấp hơn.',
            ],
            [
                'question' => 'Có tính PMI không?',
                'answer' => 'Không. Nếu tiền trả trước dưới 20%, bên cho vay có thể thêm PMI. Hãy cộng chi phí hàng năm của PMI vào ô bảo hiểm nhà để tính cả khoản này.',
            ],
            [
                'question' => 'Công cụ có dùng được cho khoản vay thế chấp lãi suất điều chỉnh không?',
                'answer' => 'Công cụ này giả định lãi suất cố định trong suốt kỳ hạn vay. Với khoản vay thế chấp lãi suất thả nổi, công cụ chỉ hiển thị số tiền trả hàng tháng theo lãi suất hiện tại.',
            ],
        ],
        'fields' => [
            'price' => 'Giá nhà',
            'down_payment' => 'Tiền trả trước',
            'rate' => 'Lãi suất hàng năm',
            'term_years' => 'Thời hạn vay (năm)',
            'property_tax' => 'Thuế bất động sản mỗi năm',
            'insurance' => 'Bảo hiểm nhà mỗi năm',
            'hoa' => 'Phí HOA mỗi tháng',
        ],
        'labels' => [
            'down_payment_too_high' => 'Tiền trả trước tối đa là 100%',
            'term_required' => 'Nhập thời hạn vay tối thiểu 1 năm',
            'monthly_payment' => 'Số tiền trả hàng tháng',
            'principal_interest' => 'Gốc và lãi',
            'of_payment' => ':percent số tiền trả hàng tháng',
            'loan_amount' => 'Số tiền vay',
            'down_payment_amount' => ':amount tiền trả trước',
            'total_interest' => 'Tổng tiền lãi',
            'over_term' => 'Trong :count kỳ trả hàng tháng',
            'property_tax' => 'Thuế bất động sản',
            'insurance' => 'Bảo hiểm nhà',
            'hoa' => 'Phí HOA',
            'taxes_fees' => 'Thuế, bảo hiểm và phí HOA',
            'note' => 'Giả định lãi suất cố định. Chưa bao gồm bảo hiểm thế chấp (PMI) và chi phí tất toán.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => 'Công cụ tính lãi kép',
        'title' => 'Công cụ tính lãi kép - Tăng trưởng tiền tiết kiệm và đầu tư',
        'description' => 'Xem số tiền ban đầu và khoản đóng góp hàng tháng tăng trưởng thế nào nhờ lãi kép, ghép lãi theo năm, quý, tháng hoặc ngày.',
        'faq' => [
            [
                'question' => 'Lãi kép là gì?',
                'answer' => 'Là tiền lãi được cộng vào số dư và sau đó tiếp tục sinh lãi. Theo thời gian, lãi trên lãi tăng nhanh hơn so với số tiền bạn gửi vào.',
            ],
            [
                'question' => 'Tần suất ghép lãi thay đổi điều gì?',
                'answer' => 'Là mức độ thường xuyên tiền lãi được cộng vào. Cộng càng thường xuyên thì với cùng lãi suất bạn càng nhận được nhiều tiền hơn: 7% ghép lãi hàng tháng tương đương lãi suất thực 7,23% một năm.',
            ],
            [
                'question' => 'Khoản đóng góp được cộng vào khi nào?',
                'answer' => 'Vào cuối mỗi tháng. Mỗi khoản đóng góp sau đó sinh lãi trong những tháng còn lại.',
            ],
            [
                'question' => 'Công cụ có tính thuế hoặc lạm phát không?',
                'answer' => 'Không. Kết quả là số dư trước thuế, phí và lạm phát.',
            ],
        ],
        'fields' => [
            'principal' => 'Số tiền ban đầu',
            'contribution' => 'Đóng góp hàng tháng',
            'rate' => 'Lãi suất hàng năm',
            'years' => 'Số năm',
        ],
        'labels' => [
            'years_too_long' => 'Nhập tối đa 100 năm',
            'final_balance' => 'Số dư cuối kỳ',
            'interest_earned' => 'Tiền lãi nhận được',
            'of_balance' => ':percent của số dư cuối kỳ',
            'total_contributions' => 'Tổng số tiền đóng góp',
            'effective_rate' => 'Lãi suất thực hằng năm',
            'effective_rate_hint' => 'Lãi suất đã tính cả lãi kép',
            'principal' => 'Số tiền ban đầu',
            'contributions' => 'Khoản đóng góp hằng tháng',
            'interest' => 'Tiền lãi',
            'note' => 'Các khoản đóng góp được cộng vào cuối mỗi tháng. Chưa tính thuế, phí và lạm phát.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => 'Công cụ tính mục tiêu tiết kiệm',
        'title' => 'Công cụ tính mục tiêu tiết kiệm - Cần tiết kiệm bao nhiêu mỗi tháng',
        'description' => 'Tìm hiểu bạn cần tiết kiệm bao nhiêu mỗi tháng để đạt mục tiêu tiết kiệm đúng hạn, có tính số tiền bạn đang có và tiền lãi sinh ra.',
        'faq' => [
            [
                'question' => 'Khoản gửi hằng tháng được tính như thế nào?',
                'answer' => 'Khoản tiết kiệm hiện tại của bạn sinh lãi cho đến hạn chót. Công cụ sẽ tìm khoản gửi đều hằng tháng đủ để bù phần còn lại của mục tiêu, bao gồm cả tiền lãi mà các khoản gửi đó sinh ra.',
            ],
            [
                'question' => 'Nếu không có lãi suất thì sao?',
                'answer' => 'Hãy nhập 0%. Khi đó khoản gửi hằng tháng bằng số tiền còn thiếu chia cho số tháng.',
            ],
            [
                'question' => 'Tại sao khoản gửi hằng tháng bằng 0?',
                'answer' => 'Khoản tiết kiệm hiện tại của bạn tự đạt mục tiêu nhờ tiền lãi sinh ra, nên không cần gửi thêm.',
            ],
        ],
        'fields' => [
            'goal' => 'Mục tiêu tiết kiệm',
            'current' => 'Số tiền tiết kiệm hiện tại',
            'rate' => 'Lãi suất hằng năm',
            'years' => 'Số năm để đạt mục tiêu',
        ],
        'labels' => [
            'years_required' => 'Nhập ít nhất 1 năm',
            'years_too_long' => 'Nhập tối đa 100 năm',
            'monthly_deposit' => 'Khoản gửi hằng tháng',
            'for_months' => 'Trong :count tháng',
            'total_deposits' => 'Tổng số tiền gửi',
            'interest_earned' => 'Tiền lãi nhận được',
            'final_balance' => 'Số dư cuối kỳ',
            'reached_without_deposits' => 'Khoản tiết kiệm hiện tại của bạn tự đạt mục tiêu',
            'current' => 'Tiết kiệm hiện tại',
            'deposits' => 'Các khoản gửi hằng tháng',
            'interest' => 'Tiền lãi',
            'note' => 'Lãi được nhập gốc hằng tháng và tiền gửi được thực hiện vào cuối mỗi tháng.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'Công cụ tính ROI',
        'title' => 'Công cụ tính ROI - Tỷ suất hoàn vốn và ROI hằng năm',
        'description' => 'Tính tỷ suất hoàn vốn đầu tư, khoản lãi hoặc lỗ và ROI hằng năm từ số tiền đầu tư, số tiền thu về và thời gian nắm giữ.',
        'faq' => [
            [
                'question' => 'ROI được tính như thế nào?',
                'answer' => 'ROI = (số tiền thu về − số tiền đầu tư) ÷ số tiền đầu tư. Khoản đầu tư 10.000 thu về 15.000 có ROI là 50%.',
            ],
            [
                'question' => 'ROI hằng năm là gì?',
                'answer' => 'Tốc độ tăng trưởng mỗi năm cho ra cùng kết quả, còn gọi là CAGR: (thu về ÷ đầu tư)^(1 ÷ số năm) − 1. Nhờ đó bạn có thể so sánh các khoản đầu tư có thời gian nắm giữ khác nhau.',
            ],
            [
                'question' => 'ROI có thể âm không?',
                'answer' => 'Có. Nếu số tiền thu về ít hơn số tiền bạn bỏ ra, ROI sẽ âm và cho biết tỷ lệ phần trăm bạn đã lỗ.',
            ],
        ],
        'fields' => [
            'invested' => 'Số tiền đầu tư',
            'returned' => 'Số tiền thu về',
            'years' => 'Số năm nắm giữ',
        ],
        'labels' => [
            'invested_required' => 'Nhập số tiền đầu tư',
            'roi' => 'ROI',
            'gain' => 'Lợi nhuận',
            'annualized_roi' => 'ROI hằng năm',
            'annualized_hint' => 'Nhập số năm nắm giữ để xem kết quả',
            'multiple' => 'Bội số vốn',
            'returned' => 'Số tiền thu về',
            'invested' => 'Số tiền đầu tư',
        ],
    ],

    'virtual-piano' => [
        'name' => 'Đàn piano ảo',
        'title' => 'Đàn piano ảo - Chơi piano trực tuyến bằng bàn phím',
        'description' => 'Chơi piano ngay trong trình duyệt bằng chuột, cảm ứng, bàn phím máy tính hoặc đàn MIDI, và xem tên từng nốt, từng hợp âm bạn chơi.',
        'faq' => [
            [
                'question' => 'Phím máy tính nào dùng để chơi đàn?',
                'answer' => 'A, S, D, F, G, H, J, K, L và ; là phím trắng; W, E, T, Y, U, O và P là phím đen. Z và X để xuống hoặc lên một quãng tám.',
            ],
            [
                'question' => 'Vì sao một số hợp âm không kêu khi dùng bàn phím máy tính?',
                'answer' => 'Nhiều bàn phím máy tính không nhận được một số tổ hợp từ ba phím trở lên cùng lúc. Màn hình cảm ứng hoặc đàn MIDI không bị giới hạn này.',
            ],
            [
                'question' => 'Tôi có thể kết nối đàn piano điện thật không?',
                'answer' => 'Có, nếu đàn có MIDI qua USB hoặc Bluetooth và trình duyệt hỗ trợ Web MIDI, như Chrome, Edge và Firefox. Nút kết nối sẽ ẩn nếu trình duyệt không hỗ trợ.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Bàn phím piano',
            'playing' => 'Bạn đang chơi',
            'octave' => 'Phím máy tính bắt đầu từ',
            'octave_down' => 'Xuống một quãng tám',
            'octave_up' => 'Lên một quãng tám',
            'connect_midi' => 'Kết nối đàn MIDI',
            'midi_connected' => 'Đã kết nối: :name',
            'midi_none' => 'Không tìm thấy đàn MIDI. Hãy cắm đàn vào, đàn sẽ tự kết nối.',
            'midi_denied' => 'Trình duyệt đã chặn quyền truy cập MIDI. Hãy cho phép trong cài đặt trang web rồi thử lại.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'Tra hợp âm piano',
        'title' => 'Tra hợp âm piano - Nốt, thế bấm và thể đảo',
        'description' => 'Xem những phím piano tạo nên mọi hợp âm. Chọn nốt gốc, loại hợp âm và thể đảo để biết các nốt, ký hiệu và nghe thử.',
        'faq' => [
            [
                'question' => 'Thể đảo là gì?',
                'answer' => 'Là cùng một hợp âm nhưng nốt thấp nhất khác đi. Đô trưởng là C–E–G ở thể gốc, E–G–C ở đảo 1 và G–C–E ở đảo 2.',
            ],
            [
                'question' => 'Dấu gạch chéo trong C/E nghĩa là gì?',
                'answer' => 'Chữ sau dấu gạch chéo là nốt thấp nhất. C/E là hợp âm Đô trưởng với nốt E ở dưới cùng, tức là đảo 1.',
            ],
            [
                'question' => 'Vì sao một phím đen lúc gọi là D♭, lúc gọi là C♯?',
                'answer' => 'Đó là cùng một phím. Tên gọi phụ thuộc vào hợp âm, vì mỗi nốt trong hợp âm dùng một chữ cái riêng. Công cụ chọn tên nốt gốc cần ít dấu thăng và giáng nhất.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Bàn phím piano',
            'inversion_missing' => 'Hợp âm này không có đảo 3 ở đây, nên đảo 2 được hiển thị.',
            'play_chord' => 'Nghe hợp âm',
            'play_notes' => 'Nghe từng nốt',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'Tra âm giai piano',
        'title' => 'Tra âm giai piano - Nốt nhạc và số ngón tay',
        'description' => 'Xem phím, nốt và số ngón tay của các âm giai trưởng, thứ, ngũ cung, blues và điệu thức trên piano, đồng thời nghe thử từng âm giai.',
        'faq' => [
            [
                'question' => 'Số ngón tay nghĩa là gì?',
                'answer' => 'Cả hai tay đều đếm từ ngón cái: 1 là ngón cái, 2 là ngón trỏ, 3 là ngón giữa, 4 là ngón áp út và 5 là ngón út.',
            ],
            [
                'question' => 'Đây có phải cách xếp ngón duy nhất đúng không?',
                'answer' => 'Không. Đây là cách xếp ngón được dạy phổ biến cho một quãng tám đi lên; khi đi xuống hãy chơi ngược lại. Giáo viên và sách có thể khác nhau ở một số âm giai, và khi chơi nhiều quãng tám thì ngón ở nốt trên cùng sẽ thay đổi.',
            ],
            [
                'question' => 'Các âm giai thứ khác nhau thế nào?',
                'answer' => 'Thứ tự nhiên dùng đúng các nốt của hóa biểu. Thứ hòa âm nâng bậc 7. Thứ giai điệu nâng bậc 6 và 7; theo truyền thống chỉ nâng khi đi lên, còn đi xuống chơi như thứ tự nhiên. Ở đây cả hai chiều được chơi giống nhau.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Bàn phím piano',
            'notes' => 'Nốt',
            'degrees' => 'Bậc',
            'finger_numbers' => '1 là ngón cái và 5 là ngón út.',
            'no_fingering' => 'Số ngón tay có cho âm giai trưởng, thứ tự nhiên và thứ hòa âm.',
            'play_scale' => 'Nghe âm giai',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'Luyện đọc nốt piano',
        'title' => 'Luyện đọc nốt nhạc piano trên khuông nhạc',
        'description' => 'Học đọc nốt nhạc piano. Nhìn nốt trên khóa Sol hoặc khóa Fa, bấm đúng phím và theo dõi độ chính xác cùng chuỗi trả lời đúng.',
        'faq' => [
            [
                'question' => 'Điểm được tính như thế nào?',
                'answer' => 'Chỉ lần thử đầu tiên với mỗi nốt được tính. Dùng gợi ý được tính là sai, còn bỏ qua nốt thì điểm không đổi.',
            ],
            [
                'question' => 'Có cần đúng quãng tám không?',
                'answer' => 'Có. Mỗi vị trí trên khuông nhạc là một phím chính xác, nên đúng tên nốt nhưng khác quãng tám vẫn bị tính là sai. Mọi phím C đều được ghi tên để bạn dễ định hướng.',
            ],
            [
                'question' => 'Tôi có thể trả lời bằng đàn của mình không?',
                'answer' => 'Có, với đàn piano điện kết nối MIDI trên trình duyệt có hỗ trợ, như Chrome, Edge hoặc Firefox.',
            ],
        ],
        'labels' => [
            'keyboard' => 'Bàn phím piano',
            'staff' => 'Khuông nhạc có một nốt cần đọc',
            'prompt' => 'Nốt này là phím nào?',
            'correct_answer' => 'Đúng rồi, đó là :note',
            'wrong_answer' => 'Đó là :note. Hãy thử lại.',
            'score' => 'Đúng lần đầu',
            'accuracy' => 'Độ chính xác',
            'streak' => 'Chuỗi đúng',
            'best_streak' => 'Chuỗi dài nhất',
            'hint' => 'Hiện phím',
            'skip' => 'Bỏ qua',
            'reset' => 'Làm lại từ đầu',
            'connect_midi' => 'Kết nối đàn MIDI',
            'midi_connected' => 'Đã kết nối: :name',
            'midi_none' => 'Không tìm thấy đàn MIDI. Hãy cắm đàn vào, đàn sẽ tự kết nối.',
            'midi_denied' => 'Trình duyệt đã chặn quyền truy cập MIDI. Hãy cho phép trong cài đặt trang web rồi thử lại.',
        ],
    ],

    'metronome' => [
        'name' => 'Máy đếm nhịp',
        'title' => 'Máy đếm nhịp trực tuyến - Metronome BPM miễn phí',
        'description' => 'Giữ nhịp đều với máy đếm nhịp trực tuyến từ 30 đến 250 BPM, có nhấn phách đầu, chia nhỏ phách và gõ để tìm tốc độ.',
        'faq' => [
            [
                'question' => 'BPM là gì?',
                'answer' => 'Là số phách mỗi phút. Ở 60 BPM, mỗi giây có một phách; ở 120 BPM, mỗi giây có hai phách.',
            ],
            [
                'question' => 'Làm sao tìm tốc độ của một bài hát?',
                'answer' => 'Bấm nút gõ nhịp theo từng phách. Sau vài lần gõ, máy hiển thị tốc độ trung bình. Chờ hai giây để bắt đầu lại.',
            ],
            [
                'question' => 'Nên tập ở tốc độ nào?',
                'answer' => 'Bắt đầu ở tốc độ mà bạn không mắc lỗi, dù có vẻ chậm. Khi chơi sạch đoạn nhạc vài lần liên tiếp, hãy tăng thêm 2 đến 5 BPM.',
            ],
        ],
        'labels' => [
            'tempo' => 'Tốc độ',
            'slower' => 'Chậm hơn 1 BPM',
            'faster' => 'Nhanh hơn 1 BPM',
            'start' => 'Bắt đầu',
            'stop' => 'Dừng',
            'tap' => 'Gõ nhịp',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'Máy tính phần trăm',
        'title' => 'Máy tính phần trăm - Tính % của một số, tăng giảm và chiết khấu',
        'description' => 'Tính phần trăm của một số, một số chiếm bao nhiêu phần trăm của số khác, phần trăm thay đổi, hoặc giá sau khi giảm giá hoặc tăng giá.',
        'faq' => [
            [
                'question' => 'Làm thế nào để tính phần trăm của một số?',
                'answer' => 'Nhân số đó với tỷ lệ phần trăm rồi chia cho 100. 20% của 150 là 150 × 20 ÷ 100 = 30.',
            ],
            [
                'question' => 'Làm thế nào để tính phần trăm tăng?',
                'answer' => 'Lấy số mới trừ số cũ, chia cho số cũ rồi nhân với 100. Từ 80 lên 100 là (100 − 80) ÷ 80 × 100 = 25%.',
            ],
            [
                'question' => 'Tại sao tăng 20% rồi giảm 20% lại không về giá trị ban đầu?',
                'answer' => 'Mỗi tỷ lệ phần trăm được tính trên một số khác nhau. 100 cộng 20% là 120, và 20% của 120 là 24, nên kết quả cuối cùng là 96.',
            ],
        ],
        'fields' => [
            'percent' => 'Phần trăm',
            'number' => 'Số',
            'part' => 'Phần',
            'whole' => 'Tổng thể',
            'from_value' => 'Số cũ',
            'to_value' => 'Số mới',
        ],
        'labels' => [
            'result' => 'Kết quả',
            'remaining' => 'Phần còn lại',
            'increase' => 'Tăng',
            'decrease' => 'Giảm',
            'difference' => 'Chênh lệch',
            'added' => 'Phần cộng thêm',
            'saved' => 'Phần trừ đi',
            'percent' => 'Phần trăm',
            'number' => 'Số',
            'part' => 'Phần',
            'whole' => 'Tổng thể',
            'from_value' => 'Số cũ',
            'to_value' => 'Số mới',
            'formula' => 'Công thức',
            'whole_required' => 'Tổng thể không được bằng 0',
            'from_required' => 'Số cũ không được bằng 0',
        ],
    ],

    'age-calculator' => [
        'name' => 'Máy tính tuổi',
        'title' => 'Máy tính tuổi - Tuổi chính xác theo năm, tháng và ngày',
        'description' => 'Tìm tuổi chính xác của bạn theo năm, tháng và ngày từ ngày sinh, kèm tổng số ngày bạn đã sống và thời gian còn lại đến sinh nhật tiếp theo.',
        'faq' => [
            [
                'question' => 'Tuổi được tính như thế nào?',
                'answer' => 'Công cụ đếm số năm tròn kể từ ngày sinh, sau đó là số tháng tròn, rồi đến số ngày còn dư. Năm nhuận và độ dài khác nhau của các tháng đều được tính đến.',
            ],
            [
                'question' => 'Tôi có thể tính tuổi vào một ngày khác không?',
                'answer' => 'Có. Hãy đổi ngày thứ hai thành bất kỳ ngày nào sau ngày sinh, trong quá khứ hoặc tương lai.',
            ],
            [
                'question' => 'Nếu tôi sinh ngày 29 tháng 2 thì sao?',
                'answer' => 'Ở những năm không có ngày 29 tháng 2, máy tính này tính sinh nhật của bạn vào ngày 28 tháng 2.',
            ],
        ],
        'fields' => [
            'birth_date' => 'Ngày sinh',
            'on_date' => 'Tuổi vào ngày này',
        ],
        'labels' => [
            'age' => 'Tuổi',
            'next_birthday' => 'Thời gian đến sinh nhật tiếp theo',
            'born_on' => 'Sinh ngày',
            'total_months' => 'Tổng số tháng',
            'total_weeks' => 'Tổng số tuần',
            'total_days' => 'Tổng số ngày',
            'total_hours' => 'Tổng số giờ',
            'next_age' => 'Tuổi vào sinh nhật tiếp theo',
            'date_required' => 'Hãy nhập cả hai ngày',
            'birth_after' => 'Ngày sinh phải trước ngày còn lại',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'Tính chỉ số BMI',
        'title' => 'Tính chỉ số BMI - Chỉ số khối cơ thể theo kg hoặc lb',
        'description' => 'Tính chỉ số khối cơ thể (BMI) từ chiều cao và cân nặng, xem phân loại và tìm khoảng cân nặng hợp lý theo chiều cao của bạn.',
        'faq' => [
            [
                'question' => 'BMI được tính như thế nào?',
                'answer' => 'BMI là cân nặng tính bằng kilôgam chia cho bình phương chiều cao tính bằng mét. Với 65 kg và 1,70 m, BMI là 65 ÷ (1,70 × 1,70) = 22,5.',
            ],
            [
                'question' => 'Tôi nên chọn phân loại nào?',
                'answer' => 'Phân loại của WHO được dùng trên toàn thế giới. Phân loại châu Á - Thái Bình Dương tính thừa cân từ 23 và béo phì từ 25, vì ở nhiều nhóm dân cư châu Á, nguy cơ sức khỏe xuất hiện ở mức BMI thấp hơn.',
            ],
            [
                'question' => 'BMI có chính xác với mọi người không?',
                'answer' => 'Không. BMI không phân biệt được cơ và mỡ nên có thể gây hiểu lầm với vận động viên và người lớn tuổi. Chỉ số này không dành cho phụ nữ mang thai, còn trẻ em cần dùng biểu đồ theo tuổi và giới tính. Bác sĩ sẽ đánh giá sức khỏe của bạn một cách chính xác.',
            ],
        ],
        'fields' => [
            'height_cm' => 'Chiều cao (cm)',
            'weight_kg' => 'Cân nặng (kg)',
            'height_ft' => 'Chiều cao (feet)',
            'height_in' => 'Chiều cao (inch)',
            'weight_lb' => 'Cân nặng (pound)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => 'Khoảng cân nặng hợp lý',
            'for_your_height' => 'theo chiều cao của bạn',
            'underweight' => 'Thiếu cân',
            'healthy' => 'Cân nặng hợp lý',
            'overweight' => 'Thừa cân',
            'obese' => 'Béo phì',
            'size_required' => 'Hãy nhập chiều cao và cân nặng',
            'height_unlikely' => 'Hãy kiểm tra lại chiều cao. Giá trị phải nằm trong khoảng 50 đến 300 cm',
            'note' => 'Chỉ dành cho người trưởng thành. BMI là chỉ số sàng lọc, không phải chẩn đoán.',
        ],
    ],

    'image-cropper' => [
        'name' => 'Cắt ảnh',
        'title' => 'Cắt ảnh online - Công cụ cắt ảnh miễn phí',
        'description' => 'Cắt ảnh JPG, PNG hoặc WebP bằng cách kéo khung chọn, với tỷ lệ cố định như vuông, 16:9 và 4:5 hoặc kích thước chính xác theo pixel. Chạy ngay trong trình duyệt của bạn.',
        'faq' => [
            [
                'question' => 'Làm thế nào để cắt ảnh theo kích thước chính xác?',
                'answer' => 'Nhập chiều rộng và chiều cao theo pixel, sau đó kéo khung đến phần bạn muốn giữ lại.',
            ],
            [
                'question' => 'Cắt ảnh có làm giảm chất lượng không?',
                'answer' => 'Phần bạn giữ lại không bị đổi kích thước. Ảnh PNG vẫn không bị mất dữ liệu, còn ảnh JPG hoặc WebP được lưu lại với chất lượng cao.',
            ],
            [
                'question' => 'Ảnh của tôi có bị tải lên không?',
                'answer' => 'Không. Ảnh được cắt ngay trong trình duyệt và không bao giờ rời khỏi thiết bị của bạn.',
            ],
        ],
        'labels' => [
            'crop_area' => 'Vùng cắt: kéo hoặc dùng phím mũi tên để di chuyển',
            'unsupported' => 'Trình duyệt của bạn không thể mở ảnh này. Hãy thử tệp PNG, JPG, GIF hoặc WebP',
            'original_size' => 'trước đó là :size',
        ],
    ],

    'password-generator' => [
        'name' => 'Tạo mật khẩu',
        'title' => 'Tạo mật khẩu mạnh - Ngẫu nhiên & an toàn',
        'description' => 'Tạo mật khẩu ngẫu nhiên mạnh. Chọn độ dài và có dùng chữ hoa, chữ thường, số và ký hiệu hay không. Được tạo ngay trong trình duyệt của bạn.',
        'faq' => [
            [
                'question' => 'Mật khẩu nên dài bao nhiêu?',
                'answer' => 'Hãy dùng ít nhất 12 ký tự, và từ 16 ký tự trở lên cho các tài khoản quan trọng. Tăng độ dài giúp mật khẩu mạnh hơn so với việc thêm ký hiệu.',
            ],
            [
                'question' => 'Những mật khẩu này có an toàn để dùng không?',
                'answer' => 'Có. Chúng được tạo từ bộ sinh số ngẫu nhiên mật mã của trình duyệt và không bao giờ bị gửi đi hay lưu lại. Hãy lưu mật khẩu bạn dùng vào trình quản lý mật khẩu.',
            ],
            [
                'question' => 'Ký tự dễ nhầm lẫn là gì?',
                'answer' => 'Là những ký tự dễ bị nhầm: I, l và 1, cũng như O, o và 0. Hãy loại chúng ra nếu có người phải đọc hoặc gõ mật khẩu bằng tay.',
            ],
        ],
        'labels' => [
            'choose_characters' => 'Hãy bật ít nhất một loại ký tự',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Tạo Lorem Ipsum',
        'title' => 'Tạo Lorem Ipsum - Văn bản giữ chỗ',
        'description' => 'Tạo văn bản giữ chỗ lorem ipsum theo đoạn, câu hoặc từ, dưới dạng văn bản thuần hoặc kèm thẻ đoạn HTML.',
        'faq' => [
            [
                'question' => 'Lorem ipsum là gì?',
                'answer' => 'Là đoạn tiếng Latin bị xáo trộn dùng để lấp đầy bố cục khi chưa có nội dung thật. Nó dựa trên một tác phẩm của Cicero từ năm 45 TCN.',
            ],
            [
                'question' => 'Tại sao không dùng văn bản thật?',
                'answer' => 'Văn bản dễ đọc khiến người xem chú ý đến nội dung. Văn bản giữ chỗ giúp mọi người tập trung đánh giá bố cục, phông chữ và khoảng cách.',
            ],
            [
                'question' => 'Tôi có thể lấy kết quả dạng HTML không?',
                'answer' => 'Có. Hãy bật tùy chọn thẻ HTML để bao mỗi đoạn trong thẻ <p>.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'So sánh văn bản',
        'title' => 'So sánh văn bản - Đối chiếu hai văn bản online',
        'description' => 'So sánh hai văn bản và xem phần nào được thêm, xóa hoặc thay đổi, theo từng dòng và từng từ. Văn bản của bạn luôn nằm trong trình duyệt.',
        'faq' => [
            [
                'question' => 'Các màu có ý nghĩa gì?',
                'answer' => 'Dòng màu đỏ chỉ có trong văn bản gốc và dòng màu xanh lá chỉ có trong văn bản đã thay đổi. Các từ khác nhau trong cùng một dòng được tô sáng đậm hơn.',
            ],
            [
                'question' => 'Tôi có thể bỏ qua khoảng trắng hoặc chữ hoa không?',
                'answer' => 'Có. Hãy bật Bỏ qua khoảng trắng hoặc Bỏ qua chữ hoa/thường, và những dòng chỉ khác nhau ở điểm đó sẽ được coi là giống nhau.',
            ],
            [
                'question' => 'Nút Sao chép cho tôi kết quả gì?',
                'answer' => 'Một bản diff thống nhất (unified diff), định dạng được Git và các công cụ patch sử dụng, với − cho dòng bị xóa và + cho dòng được thêm.',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'Dán phiên bản thứ nhất vào đây',
            'placeholder_changed' => 'Dán phiên bản thứ hai vào đây',
            'empty' => 'Dán hai phiên bản của một văn bản để xem điểm khác biệt.',
            'identical' => 'Hai văn bản giống nhau',
            'added' => 'Số dòng được thêm: :count',
            'removed' => 'Số dòng bị xóa: :count',
        ],
    ],

    'regex-tester' => [
        'name' => 'Trình kiểm tra Regex',
        'title' => 'Trình kiểm tra Regex - Kiểm tra biểu thức chính quy trực tuyến',
        'description' => 'Kiểm tra biểu thức chính quy trên văn bản của bạn. Xem mọi kết quả khớp được tô sáng cùng vị trí và nhóm, đồng thời xem trước kết quả thay thế.',
        'faq' => [
            [
                'question' => 'Công cụ dùng cú pháp regex nào?',
                'answer' => 'JavaScript, do trình duyệt của bạn thực thi. Hầu hết các mẫu hoạt động giống nhau trong PHP, Python và Java, nhưng một số tính năng có thể khác, chẳng hạn như lookbehind và nhóm có tên.',
            ],
            [
                'question' => 'Làm sao để dùng nhóm trong phần thay thế?',
                'answer' => 'Viết $1 cho nhóm thứ nhất, $2 cho nhóm thứ hai, $<name> cho nhóm có tên và $& cho toàn bộ chuỗi khớp.',
            ],
            [
                'question' => 'Tại sao có thông báo mẫu của tôi mất quá nhiều thời gian?',
                'answer' => 'Các vòng lặp lồng nhau như (a+)+ có thể khiến bộ xử lý phải thử một lượng tổ hợp khổng lồ. Quá trình kiểm tra sẽ dừng sau 2 giây để trang không bị treo.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => 'ví dụ: (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => 'Dán văn bản cần tìm kiếm',
            'placeholder_replacement' => 'ví dụ: $1',
            'hint_pattern' => 'Không cần dấu gạch chéo bao quanh. Hãy đặt cờ ở phía trên.',
            'hint_replacement' => 'Không bắt buộc. Nhập vào để xem văn bản sau khi thay thế.',
            'empty' => 'Nhập một mẫu để xem các kết quả khớp.',
            'match_count' => 'Số kết quả khớp: :count',
            'replaced' => 'Sau khi thay thế',
            'too_slow' => 'Mẫu này mất quá nhiều thời gian. Hãy đơn giản hóa nó, ví dụ bằng cách loại bỏ các vòng lặp lồng nhau.',
        ],
    ],

    'code-minifier' => [
        'name' => 'Công cụ nén HTML, CSS & JavaScript',
        'title' => 'Nén HTML, CSS & JS - Làm gọn mã trực tuyến',
        'description' => 'Xóa chú thích và khoảng trắng thừa trong HTML, CSS hoặc JavaScript để trang tải nhanh hơn. Mã được xử lý ngay trong trình duyệt của bạn.',
        'faq' => [
            [
                'question' => 'Nén mã có làm thay đổi cách mã hoạt động không?',
                'answer' => 'Không. Công cụ này chỉ xóa chú thích và khoảng trắng mà trình duyệt bỏ qua. Công cụ không đổi tên biến hay viết lại mã của bạn.',
            ],
            [
                'question' => 'Tôi có thể chuyển mã đã nén về dạng dễ đọc không?',
                'answer' => 'Có, hãy dùng Code Beautifier để thêm lại dấu xuống dòng và thụt lề. Chú thích đã bị xóa vĩnh viễn, vì vậy hãy giữ lại tệp gốc.',
            ],
            [
                'question' => 'Tại sao kết quả JavaScript lớn hơn so với các công cụ nén khác?',
                'answer' => 'Các công cụ build như Terser còn rút gọn tên biến và viết lại biểu thức. Cách này tiết kiệm dung lượng hơn, nhưng có thể làm hỏng mã phụ thuộc vào tên.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'JavaScript này có lỗi cú pháp',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'Công cụ định dạng YAML',
        'title' => 'Định dạng & kiểm tra YAML - Sửa thụt lề trực tuyến',
        'description' => 'Định dạng YAML với thụt lề nhất quán, kiểm tra lỗi và sắp xếp các khóa. Chú thích, dấu ngoặc kép và số được giữ nguyên như bạn viết.',
        'faq' => [
            [
                'question' => 'Chú thích có được giữ lại không?',
                'answer' => 'Có. Chú thích vẫn nằm cạnh khóa hoặc giá trị mà chúng thuộc về. Các dòng trống sẽ bị xóa.',
            ],
            [
                'question' => 'Định dạng có làm thay đổi giá trị của tôi không?',
                'answer' => 'Không. Các giá trị như 1.10, yes và 0o14 được ghi lại đúng như bạn nhập, và văn bản trong dấu ngoặc kép vẫn giữ dấu ngoặc kép.',
            ],
            [
                'question' => 'Tại sao YAML không chấp nhận tab?',
                'answer' => 'Chuẩn YAML chỉ cho phép dùng dấu cách để thụt lề. Hãy thay mỗi tab bằng dấu cách, rồi định dạng lại.',
            ],
        ],
        'labels' => [
            'invalid' => 'YAML không hợp lệ',
            'comments_removed' => 'Không thể giữ lại chú thích trong tệp này',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Giải thích biểu thức Cron',
        'title' => 'Giải thích biểu thức Cron - Ý nghĩa & thời gian chạy tiếp theo',
        'description' => 'Dán lịch cron để xem ý nghĩa của từng trường và những lần chạy tiếp theo theo múi giờ của bạn.',
        'faq' => [
            [
                'question' => 'Năm trường có ý nghĩa gì?',
                'answer' => 'Từ trái sang phải: phút, giờ, ngày trong tháng, tháng và thứ trong tuần. Dấu sao nghĩa là mọi giá trị.',
            ],
            [
                'question' => '*/15 nghĩa là gì?',
                'answer' => 'Cứ mỗi 15 đơn vị, bắt đầu từ giá trị thấp nhất. Trong trường phút, nghĩa là vào phút 0, 15, 30 và 45 của mỗi giờ.',
            ],
            [
                'question' => 'Tại sao tác vụ của tôi chạy vào những ngày tôi không ngờ tới?',
                'answer' => 'Nếu bạn đặt cả ngày trong tháng và thứ trong tuần, cron sẽ chạy khi một trong hai khớp, chứ không chỉ khi cả hai cùng khớp.',
            ],
        ],
        'labels' => [
            'minute' => 'Phút',
            'hour' => 'Giờ',
            'day' => 'Ngày trong tháng',
            'month' => 'Tháng',
            'weekday' => 'Thứ trong tuần',
            'every_minute' => 'mỗi phút',
            'every_hour' => 'mỗi giờ',
            'every_day' => 'mỗi ngày',
            'every_month' => 'mỗi tháng',
            'every_weekday' => 'mỗi ngày trong tuần',
            'either_day' => 'Chạy khi ngày trong tháng hoặc thứ trong tuần khớp.',
            'next_runs' => 'Các lần chạy tiếp theo',
            'never' => 'Lịch này sẽ không bao giờ chạy, vì ngày đó không tồn tại.',
            'five_fields' => 'Lịch cron cần có 5 trường: ":line"',
            'seconds_field' => 'Có vẻ đây là lịch có trường giây. Hãy xóa trường đầu tiên và dùng 5 trường: ":line"',
            'invalid_field' => ':field: ":value" không hợp lệ',
        ],
    ],

    'html-entities' => [
        'name' => 'Mã hóa & giải mã HTML Entity',
        'title' => 'Mã hóa & giải mã HTML Entity - Escape HTML online',
        'description' => 'Chuyển các ký tự như <, > và & thành HTML entity để hiển thị dưới dạng văn bản, hoặc chuyển entity trở lại ký tự thông thường.',
        'faq' => [
            [
                'question' => 'Khi nào tôi cần mã hóa HTML?',
                'answer' => 'Khi bạn muốn trang hiển thị mã hoặc ký tự đặc biệt dưới dạng văn bản. Nếu không mã hóa, trình duyệt sẽ đọc <b> như một thẻ thay vì hiển thị nó.',
            ],
            [
                'question' => 'Những ký tự nào luôn được mã hóa?',
                'answer' => 'Năm ký tự có ý nghĩa trong HTML: &, <, >, " và \'. Hãy bật tùy chọn để mã hóa cả chữ có dấu, ký hiệu và emoji.',
            ],
            [
                'question' => 'Mã hóa có giúp dữ liệu người dùng nhập vào an toàn không?',
                'answer' => 'An toàn với văn bản giữa các thẻ và trong thuộc tính có dấu ngoặc kép. Nhưng chưa đủ bên trong script, style hoặc liên kết, nên hãy dùng cơ chế escape riêng của framework ở những chỗ đó.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => 'Xóa dòng trùng lặp',
        'title' => 'Xóa dòng trùng lặp online - Làm sạch danh sách',
        'description' => 'Xóa các dòng lặp lại trong danh sách và chỉ giữ lần xuất hiện đầu tiên, theo đúng thứ tự ban đầu. Hữu ích cho email, từ khóa và log.',
        'faq' => [
            [
                'question' => 'Bản sao nào của một dòng được giữ lại?',
                'answer' => 'Bản đầu tiên. Các dòng còn lại giữ nguyên thứ tự.',
            ],
            [
                'question' => 'Tại sao hai dòng trông giống nhau mà vẫn được giữ cả hai?',
                'answer' => 'Chúng có thể khác nhau về chữ hoa hoặc khoảng trắng. Hãy bật Bỏ qua chữ hoa/thường và Cắt khoảng trắng để coi chúng là một.',
            ],
            [
                'question' => 'Có giới hạn dung lượng không?',
                'answer' => 'Không có giới hạn cố định. Danh sách hàng trăm nghìn dòng vẫn chạy được trên hầu hết máy tính, vì mọi thứ chạy ngay trong trình duyệt của bạn.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => 'Sắp xếp dòng',
        'title' => 'Sắp xếp dòng theo thứ tự bảng chữ cái online - A đến Z, độ dài, ngẫu nhiên',
        'description' => 'Sắp xếp danh sách theo thứ tự bảng chữ cái, đảo ngược, sắp xếp theo độ dài dòng hoặc xáo trộn ngẫu nhiên.',
        'faq' => [
            [
                'question' => 'Các số được sắp xếp như thế nào?',
                'answer' => 'Khi bật Sắp xếp số theo giá trị, "item 2" đứng trước "item 10". Hãy tắt đi để so sánh từng chữ số.',
            ],
            [
                'question' => 'Chữ có dấu được sắp xếp như thế nào?',
                'answer' => 'Theo bảng chữ cái của ngôn ngữ bạn đang dùng để xem trang này, nên các chữ như é hoặc ñ nằm đúng vị trí người bản ngữ mong đợi.',
            ],
            [
                'question' => 'Tôi có thể xáo trộn danh sách nhiều lần không?',
                'answer' => 'Có. Hãy chọn thứ tự khác rồi bấm Xáo trộn lại, hoặc sửa văn bản, để có thứ tự ngẫu nhiên mới.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'Tạo chữ nghệ thuật',
        'title' => 'Tạo chữ nghệ thuật - Sao chép & dán phông chữ',
        'description' => 'Biến văn bản thường thành kiểu chữ đậm, nghiêng, thư pháp, gothic và nhiều kiểu khác để sao chép vào tiểu sử mạng xã hội, bài đăng và tin nhắn.',
        'faq' => [
            [
                'question' => 'Đây có phải phông chữ thật không?',
                'answer' => 'Không. Đó là các ký tự Unicode đặc biệt trông giống chữ có kiểu dáng, nên chúng giữ nguyên diện mạo ở bất cứ nơi nào bạn dán.',
            ],
            [
                'question' => 'Tại sao tôi thấy các ô vuông trống?',
                'answer' => 'Thiết bị hoặc ứng dụng không có phông chữ chứa các ký tự đó. Hãy thử kiểu khác, vì chữ đậm và nghiêng hoạt động ở nhiều nơi nhất.',
            ],
            [
                'question' => 'Có nhược điểm nào không?',
                'answer' => 'Trình đọc màn hình có thể bỏ qua các ký tự này hoặc đọc từng chữ một, và tính năng tìm kiếm không phải lúc nào cũng tìm thấy chúng. Hãy dùng để trang trí, không dùng cho thông tin quan trọng.',
            ],
        ],
        'labels' => [
            'bold' => 'In đậm',
            'italic' => 'In nghiêng',
            'bold_italic' => 'In đậm nghiêng',
            'sans_bold' => 'Đậm hiện đại',
            'sans_italic' => 'Nghiêng hiện đại',
            'script' => 'Chữ viết tay',
            'bold_script' => 'Chữ viết tay đậm',
            'gothic' => 'Chữ Gothic',
            'double_struck' => 'Nét đôi',
            'monospace' => 'Máy đánh chữ',
            'circled' => 'Chữ trong vòng tròn',
            'squared' => 'Chữ trong ô vuông',
            'wide' => 'Chữ rộng',
            'strikethrough' => 'Gạch ngang chữ',
            'underline' => 'Gạch chân',
            'upside_down' => 'Lộn ngược',
            'copy' => 'Sao chép',
            'copied' => 'Đã sao chép!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'Trình tạo Favicon',
        'title' => 'Trình tạo Favicon - Tạo favicon.ico và biểu tượng ứng dụng từ ảnh',
        'description' => 'Biến logo hoặc ảnh thành favicon.ico và mọi kích thước biểu tượng mà website cần, kèm mã HTML để thêm vào.',
        'faq' => [
            [
                'question' => 'Tệp tải về gồm những gì?',
                'answer' => 'Một tệp ZIP chứa favicon.ico (16, 32 và 48 pixel), biểu tượng PNG từ 16 đến 512 pixel, biểu tượng Apple touch, tệp web manifest và mã HTML.',
            ],
            [
                'question' => 'Nên bắt đầu với ảnh như thế nào?',
                'answer' => 'Một ảnh vuông tối thiểu 512 × 512 pixel với hình dạng đơn giản. Chi tiết nhỏ và chữ dài sẽ biến mất ở kích thước 16 pixel.',
            ],
            [
                'question' => 'Tại sao favicon cũ của tôi vẫn hiển thị?',
                'answer' => 'Trình duyệt lưu favicon trong thời gian dài. Hãy mở trang trong cửa sổ ẩn danh hoặc xóa bộ nhớ đệm để xem favicon mới.',
            ],
        ],
        'labels' => [
            'unsupported' => 'Không thể đọc tệp này như một hình ảnh',
            'small_image' => 'Ảnh này chỉ có :size pixel. Các biểu tượng lớn hơn có thể bị mờ, vì vậy hãy dùng ảnh tối thiểu 512 × 512 nếu có thể.',
            'html_heading' => 'Thêm đoạn này vào bên trong <head>',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'Vòng quay may mắn',
        'title' => 'Vòng quay may mắn - Quay vòng quay để chọn tên ngẫu nhiên',
        'description' => 'Thêm tên hoặc các lựa chọn, quay vòng quay và để nó chọn ngẫu nhiên một mục. Dùng cho tặng quà, lớp học, trò chơi và đưa ra quyết định.',
        'faq' => [
            [
                'question' => 'Vòng quay có công bằng không?',
                'answer' => 'Có. Mỗi mục có cơ hội như nhau ở mỗi lượt quay. Người thắng được chọn bằng bộ tạo số ngẫu nhiên an toàn của trình duyệt trước khi vòng quay bắt đầu xoay.',
            ],
            [
                'question' => 'Tôi có thể cho một mục cơ hội cao hơn không?',
                'answer' => 'Có. Hãy thêm mục đó trên nhiều dòng, mỗi dòng sẽ có một phần riêng trên vòng quay.',
            ],
            [
                'question' => 'Làm sao để chọn nhiều người thắng khác nhau?',
                'answer' => 'Bật tùy chọn Xóa người thắng sau mỗi lần quay để không ai có thể thắng hai lần.',
            ],
        ],
        'labels' => [
            'entry' => 'Lựa chọn :number',
            'entries' => 'Các mục (mỗi dòng một mục)',
            'spin' => 'Quay',
            'winner' => 'Người thắng là',
            'history' => 'Kết quả trước đó',
            'need_two' => 'Thêm ít nhất hai mục để quay.',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'Chuyển đổi múi giờ',
        'title' => 'Chuyển đổi múi giờ - So sánh giờ trên khắp thế giới',
        'description' => 'Chuyển đổi ngày giờ sang múi giờ khác và xem hiện tại là mấy giờ ở các thành phố lớn. Có tính cả giờ mùa hè (DST).',
        'faq' => [
            [
                'question' => 'Có tính giờ mùa hè không?',
                'answer' => 'Có. Công cụ dùng quy tắc áp dụng tại từng thành phố vào ngày bạn chọn, chứ không phải ngày hôm nay.',
            ],
            [
                'question' => 'UTC là gì?',
                'answer' => 'Giờ phối hợp quốc tế, chuẩn dùng để tính tất cả các múi giờ. UTC+7 nhanh hơn UTC 7 giờ.',
            ],
            [
                'question' => 'Thành phố của tôi không có trong danh sách. Tôi nên chọn gì?',
                'answer' => 'Hãy chọn một thành phố cùng múi giờ. Với hầu hết các quốc gia, thủ đô hoặc thành phố lớn nhất là lựa chọn phù hợp.',
            ],
        ],
        'fields' => [
            'date' => 'Ngày',
            'time' => 'Giờ',
        ],
        'labels' => [
            'difference' => 'Chênh lệch giờ',
            'ahead' => ':city nhanh hơn :hours',
            'behind' => ':city chậm hơn :hours',
            'same_time' => 'Cùng giờ',
            'skipped' => 'Đồng hồ được chỉnh tiến lên vào thời điểm này nên giờ đó không tồn tại ở múi giờ đầu tiên. Công cụ đã dùng thời điểm hợp lệ kế tiếp.',
            'date_required' => 'Nhập ngày và giờ',
        ],
    ],

    'vat-calculator' => [
        'name' => 'Tính thuế VAT',
        'title' => 'Tính thuế VAT - Cộng hoặc tách VAT & GST',
        'description' => 'Cộng VAT vào giá, hoặc tìm giá chưa thuế và số thuế trong một mức giá đã bao gồm thuế. Dùng được với mọi thuế suất, kể cả GST và thuế bán hàng.',
        'faq' => [
            [
                'question' => 'Làm thế nào để tách VAT khỏi giá?',
                'answer' => 'Chia giá cho 1 cộng với thuế suất. Với VAT 20%, 120 ÷ 1,20 = 100, vậy VAT là 20.',
            ],
            [
                'question' => 'Sao không thể trừ thẳng 20% từ tổng số tiền?',
                'answer' => 'Vì VAT là 20% của giá chưa thuế, không phải của tổng tiền. 20% của 120 là 24, nhưng VAT thực tế trong đó chỉ là 20.',
            ],
            [
                'question' => 'Tôi nên dùng thuế suất nào?',
                'answer' => 'Thuế suất phụ thuộc vào quốc gia và sản phẩm. Hãy kiểm tra thuế suất hiện hành với cơ quan thuế của bạn.',
            ],
        ],
        'fields' => [
            'price' => 'Giá',
            'vat_rate' => 'Thuế suất VAT',
        ],
        'labels' => [
            'net' => 'Giá chưa VAT',
            'vat' => 'VAT',
            'gross' => 'Giá đã gồm VAT',
            'price_required' => 'Nhập giá',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'Tính lương tại Việt Nam',
        'title' => 'Công cụ tính lương Gross sang Net Việt Nam 2027',
        'description' => 'Chuyển đổi lương Việt Nam từ Gross sang Net hoặc từ Net sang Gross, theo mức bảo hiểm năm 2027, giảm trừ gia cảnh và thuế thu nhập cá nhân.',
        'faq' => [
            [
                'question' => 'Lương Net ở Việt Nam được tính như thế nào?',
                'answer' => 'Lương Net là lương Gross trừ đi các khoản bảo hiểm bắt buộc (10,5%) và thuế thu nhập cá nhân. Thuế được tính trên phần thu nhập còn lại sau khi trừ bảo hiểm và các khoản giảm trừ gia cảnh.',
            ],
            [
                'question' => 'Các khoản giảm trừ gia cảnh là gì?',
                'answer' => '15,5 triệu đồng mỗi tháng cho bản thân và 6,2 triệu đồng cho mỗi người phụ thuộc đã đăng ký.',
            ],
            [
                'question' => 'Lương đóng bảo hiểm là gì?',
                'answer' => 'Mức lương mà công ty khai báo để đóng bảo hiểm xã hội. Nếu thấp hơn lương Gross, hãy nhập mức đó. Để 0 để dùng toàn bộ mức lương.',
            ],
        ],
        'fields' => [
            'salary' => 'Lương hàng tháng (VND)',
            'dependents' => 'Số người phụ thuộc',
            'insurance_salary' => 'Lương đóng bảo hiểm (VND, 0 = toàn bộ lương)',
        ],
        'labels' => [
            'gross' => 'Lương Gross',
            'net' => 'Lương Net',
            'insurance' => 'Bảo hiểm',
            'social' => 'Bảo hiểm xã hội',
            'health' => 'Bảo hiểm y tế',
            'unemployment' => 'Bảo hiểm thất nghiệp',
            'income' => 'Thu nhập trước thuế',
            'personal_deduction' => 'Giảm trừ bản thân',
            'dependents_deduction' => 'Giảm trừ người phụ thuộc',
            'taxable' => 'Thu nhập tính thuế',
            'tax' => 'Thuế thu nhập cá nhân',
            'note' => 'Ước tính cho cá nhân cư trú có hợp đồng lao động từ 3 tháng trở lên, theo quy định áp dụng từ ngày 1 tháng 1 năm 2027. Chưa bao gồm các khoản phụ cấp miễn thuế.',
            'salary_required' => 'Nhập mức lương',
            'salary_too_high' => 'Mức lương này quá cao để tính toán',
            'insurance_too_high' => 'Lương đóng bảo hiểm quá cao so với mức lương này',
        ],
    ],

    'tip-calculator' => [
        'name' => 'Công cụ tính tiền tip',
        'title' => 'Công cụ tính tiền tip - Chia hóa đơn kèm tiền tip',
        'description' => 'Tính tiền tip trên hóa đơn và số tiền mỗi người phải trả khi chia đều.',
        'faq' => [
            [
                'question' => 'Nên tip bao nhiêu?',
                'answer' => 'Tùy từng quốc gia. Ở Hoa Kỳ, mức 15% đến 20% là phổ biến tại nhà hàng, còn ở nhiều nước khác đã bao gồm phí phục vụ hoặc chỉ cần tip một khoản nhỏ.',
            ],
            [
                'question' => 'Nên tip trên số tiền trước hay sau thuế?',
                'answer' => 'Cách nào cũng được. Số tiền trước thuế là lựa chọn truyền thống và cho mức tip thấp hơn một chút.',
            ],
            [
                'question' => 'Làm tròn lên có tác dụng gì?',
                'answer' => 'Phần của mỗi người được làm tròn lên số nguyên tiếp theo, và phần chênh lệch được cộng vào tiền tip.',
            ],
        ],
        'fields' => [
            'bill' => 'Hóa đơn',
            'tip_percent' => 'Tiền tip',
            'people' => 'Số người',
        ],
        'labels' => [
            'per_person' => 'Mỗi người trả',
            'tip' => 'Tiền tip',
            'bill' => 'Hóa đơn',
            'total' => 'Tổng cộng gồm tiền tip',
            'people' => 'Số người',
            'tip_per_person' => 'Tiền tip mỗi người',
            'bill_required' => 'Nhập số tiền hóa đơn',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'Máy tính GPA',
        'title' => 'Máy tính GPA - Điểm trung bình theo tín chỉ',
        'description' => 'Tính điểm trung bình từ điểm chữ theo thang điểm 4.0, hoặc điểm trung bình có trọng số từ điểm số theo bất kỳ thang điểm nào.',
        'faq' => [
            [
                'question' => 'GPA được tính như thế nào?',
                'answer' => 'Nhân điểm của mỗi môn với số tín chỉ của môn đó, cộng các kết quả lại rồi chia cho tổng số tín chỉ.',
            ],
            [
                'question' => 'Mỗi điểm chữ tương ứng bao nhiêu điểm?',
                'answer' => 'A là 4, B là 3, C là 2, D là 1 và F là 0. Dấu cộng thêm 0,3 và dấu trừ bớt 0,3, nhưng A+ vẫn tính là 4.',
            ],
            [
                'question' => 'Tôi có thể dùng cho điểm thang 10, 20 hoặc 100 không?',
                'answer' => 'Có. Hãy chọn điểm số và nhập tất cả điểm theo cùng một thang điểm. Kết quả cũng sẽ theo thang điểm đó.',
            ],
        ],
        'labels' => [
            'course' => 'Môn học',
            'credits' => 'Tín chỉ',
            'grade' => 'Điểm',
            'add' => 'Thêm môn học',
            'remove' => 'Xóa môn học',
            'gpa' => 'GPA',
            'average' => 'Điểm trung bình',
            'total_credits' => 'Tổng số tín chỉ',
            'empty' => 'Hãy chọn điểm cho ít nhất một môn học.',
        ],
    ],

    'online-timer' => [
        'name' => 'Hẹn giờ online',
        'title' => 'Hẹn giờ online, bấm giờ và Pomodoro - Miễn phí, có âm thanh',
        'description' => 'Đồng hồ đếm ngược có âm thanh, đồng hồ bấm giờ có ghi vòng và hẹn giờ Pomodoro giúp làm việc tập trung, tất cả trong một trang.',
        'faq' => [
            [
                'question' => 'Hẹn giờ có tiếp tục chạy khi tôi chuyển sang tab khác không?',
                'answer' => 'Có. Đồng hồ vẫn tiếp tục đếm và vẫn đổ chuông khi bạn dùng các tab khác, thời gian còn lại hiển thị trên tiêu đề tab. Đừng đóng tab hoặc để máy tính chuyển sang chế độ ngủ.',
            ],
            [
                'question' => 'Tại sao tôi không nghe thấy âm thanh?',
                'answer' => 'Hãy kiểm tra xem Âm thanh đã bật chưa, tab có bị tắt tiếng không và âm lượng đã đủ lớn chưa. Trên điện thoại, hãy tắt cả chế độ im lặng.',
            ],
            [
                'question' => 'Kỹ thuật Pomodoro là gì?',
                'answer' => 'Bạn làm việc 25 phút rồi nghỉ 5 phút. Sau bốn phiên, bạn nghỉ dài hơn là 15 phút.',
            ],
        ],
        'labels' => [
            'hours' => 'Giờ',
            'minutes' => 'Phút',
            'seconds' => 'Giây',
            'minutes_short' => 'phút',
            'start' => 'Bắt đầu',
            'pause' => 'Tạm dừng',
            'lap' => 'Vòng',
            'skip' => 'Bỏ qua',
            'finished' => 'Hết giờ!',
            'focus' => 'Tập trung',
            'short_break' => 'Nghỉ ngắn',
            'long_break' => 'Nghỉ dài',
            'sessions' => 'Số phiên đã hoàn thành',
            'lap_time' => 'Thời gian vòng',
            'total_time' => 'Tổng thời gian',
        ],
    ],
];

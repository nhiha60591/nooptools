<?php

return [
    'json-formatter' => [
        'name' => 'JSON 포매터',
        'title' => 'JSON 포매터 & 유효성 검사기 온라인',
        'description' => 'JSON을 보기 좋게 정리하고, 유효성을 검사하고, 압축하고, 정렬합니다. 오류는 정확한 줄과 열 위치와 함께 표시됩니다.',
        'faq' => [
            [
                'question' => '제 JSON이 서버로 전송되나요?',
                'answer' => '아니요. 포매팅과 유효성 검사는 모두 브라우저 안에서만 실행됩니다.',
            ],
            [
                'question' => 'JSON을 압축할 수도 있나요?',
                'answer' => '네. 모드를 Minify로 설정하면 모든 공백이 제거됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 JSON',
            'location' => '줄 :line, 열 :column',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSON 뷰어',
        'title' => 'JSON 뷰어 온라인 - JSON을 트리로 살펴보기',
        'description' => 'JSON을 접고 펼칠 수 있는 트리로 보여 줍니다. 키와 값을 검색하고, 노드의 경로를 복사할 수 있습니다.',
        'faq' => [
            [
                'question' => '제 JSON이 서버로 전송되나요?',
                'answer' => '아니요. JSON은 전부 브라우저 안에서 파싱되어 트리로 그려집니다.',
            ],
            [
                'question' => '값의 경로는 어떻게 가져오나요?',
                'answer' => '트리의 행을 아무 곳이나 클릭하세요. $.users[0].name 같은 경로가 트리 아래에 표시되며, 이를 복사하는 버튼이 함께 나타납니다.',
            ],
            [
                'question' => '큰 파일도 열 수 있나요?',
                'answer' => '네. 처음에는 상위 레벨만 그리고, 더 깊은 레벨은 열 때 그려서 큰 문서도 빠르게 동작합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 JSON',
            'location' => '줄 :line, 열 :column',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML 포매터',
        'title' => 'XML 포매터 & 뷰티파이어 온라인',
        'description' => '원하는 들여쓰기 방식으로 XML을 보기 좋게 정리하고 유효성을 검사합니다.',
        'faq' => [
            [
                'question' => '제 XML의 유효성을 검사하나요?',
                'answer' => '네. 브라우저의 XML 파서가 문서를 검사하고 첫 번째 오류를 알려 줍니다.',
            ],
            [
                'question' => '주석과 CDATA는 유지되나요?',
                'answer' => '네. 주석, CDATA 섹션, 처리 지시문은 원래 그대로 유지됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 XML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL 포매터',
        'title' => 'SQL 포매터 & 뷰티파이어 온라인',
        'description' => 'MySQL, PostgreSQL, SQLite, SQL Server, Oracle용 SQL 쿼리를 보기 좋게 정리합니다.',
        'faq' => [
            [
                'question' => '지원되는 SQL 방언은 무엇인가요?',
                'answer' => '표준 SQL, MySQL, PostgreSQL, SQLite, SQL Server(T-SQL), Oracle PL/SQL을 지원합니다.',
            ],
            [
                'question' => '제 쿼리를 실행하나요?',
                'answer' => '아니요. 쿼리는 브라우저에서 서식만 바뀌며 실행되지 않습니다.',
            ],
        ],
        'labels' => [
            'invalid' => 'SQL을 포맷할 수 없습니다',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML, CSS & JS 뷰티파이어',
        'title' => 'HTML, CSS & JavaScript 뷰티파이어 온라인',
        'description' => '압축되었거나 어지러운 HTML, CSS, JavaScript 코드를 보기 좋게 정리합니다.',
        'faq' => [
            [
                'question' => '압축된 코드를 다시 풀 수 있나요?',
                'answer' => '네. 압축된 코드를 붙여넣으면 읽기 쉬운 줄로 다시 들여쓰기됩니다.',
            ],
            [
                'question' => '내 코드의 동작이 바뀌나요?',
                'answer' => '아니요. 공백과 줄바꿈만 바뀝니다.',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON, YAML, XML & CSV 변환기',
        'title' => 'JSON을 YAML, XML, CSV 또는 TOML로 온라인 변환',
        'description' => 'JSON, YAML, XML, CSV, TOML 사이에서 어느 방향으로든 데이터를 변환하세요.',
        'faq' => [
            [
                'question' => '중첩된 객체는 CSV에 어떻게 기록되나요?',
                'answer' => '각 행은 객체여야 합니다. 중첩된 값은 해당 셀에 JSON 텍스트로 기록됩니다.',
            ],
            [
                'question' => 'XML은 JSON으로 어떻게 매핑되나요?',
                'answer' => '속성은 @로 시작하는 키가 되고, 반복되는 요소는 배열이 되며, 텍스트가 섞인 내용은 #text에 들어갑니다.',
            ],
        ],
        'labels' => [
            'invalid_input' => '잘못된 입력',
            'xml_unsupported' => 'XML 입력에는 DOMParser를 지원하는 브라우저가 필요합니다.',
            'csv_needs_rows' => 'CSV 출력에는 객체 목록이 필요합니다. 예: [{"id": 1}]',
            'row' => '행 :row',
            'toml_needs_table' => 'TOML 출력에는 최상위 수준의 JSON 객체가 필요합니다. 예: {"name": "app"}',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'Markdown을 HTML로',
        'title' => 'Markdown을 HTML로 변환하기 (실시간 미리보기)',
        'description' => 'GitHub 스타일 Markdown을 HTML로 변환하고 결과를 미리 봅니다.',
        'faq' => [
            [
                'question' => '어떤 Markdown 방언을 사용하나요?',
                'answer' => '표, 작업 목록, 펜스 코드 블록을 포함한 GitHub 스타일 Markdown입니다.',
            ],
            [
                'question' => '미리보기는 안전한가요?',
                'answer' => '네. 미리보기는 스크립트가 실행될 수 없는 샌드박스에서 표시됩니다.',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTML을 Markdown으로',
        'title' => 'HTML을 Markdown으로 온라인 변환',
        'description' => '브라우저에서 HTML을 깔끔한 CommonMark 또는 GitHub 스타일 Markdown으로 변환하세요.',
        'faq' => [
            [
                'question' => 'CommonMark와 GFM의 차이는 무엇인가요?',
                'answer' => 'CommonMark는 엄격한 Markdown 표준입니다. GitHub Flavored Markdown은 이를 바탕으로 표, 취소선, 작업 목록을 추가합니다. CommonMark 모드에서는 표와 취소선이 HTML로 유지되며, 이는 CommonMark에서 허용됩니다.',
            ],
            [
                'question' => '스크립트와 스타일도 변환되나요?',
                'answer' => '아니요. Markdown에는 대응되는 요소가 없으므로 script, style, form 요소는 제거됩니다.',
            ],
            [
                'question' => 'Markdown을 다시 HTML로 변환할 수 있나요?',
                'answer' => '네. 실시간 미리보기도 보여 주는 Markdown을 HTML로 변환하는 도구를 사용하세요.',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unix 타임스탬프 변환기',
        'title' => 'Unix 타임스탬프를 날짜로 변환하는 도구',
        'description' => 'Unix 타임스탬프를 날짜로, 날짜를 타임스탬프로 UTC와 사용자 시간대 기준으로 변환하세요.',
        'faq' => [
            [
                'question' => '초 단위인가요, 밀리초 단위인가요?',
                'answer' => '둘 다 가능합니다. 12자리 이상의 숫자는 밀리초로 읽힙니다.',
            ],
            [
                'question' => '어떤 날짜 형식을 입력할 수 있나요?',
                'answer' => '2026-01-31T09:00:00Z 같은 ISO 8601 형식과 대부분의 일반적인 날짜 형식을 지원합니다.',
            ],
        ],
        'labels' => [
            'invalid' => 'Unix 타임스탬프 또는 날짜를 입력하세요.',
            'unix_seconds' => 'Unix 초',
            'unix_milliseconds' => 'Unix 밀리초',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => '로컬 (:zone)',
            'relative' => '상대 시간',
        ],
    ],

    'color-converter' => [
        'name' => '색상 변환기',
        'title' => '색상 변환기: HEX, RGB, HSL & OKLCH',
        'description' => 'HEX, RGB, HSL, OKLCH 색상 형식 사이를 투명도 포함하여 변환합니다.',
        'faq' => [
            [
                'question' => '어떤 입력 형식을 사용할 수 있나요?',
                'answer' => 'HEX(#rgb, #rrggbb, 알파 포함), rgb(), hsl(), oklch()를 최신 문법과 쉼표 문법 모두 지원합니다.',
            ],
            [
                'question' => 'OKLCH란 무엇인가요?',
                'answer' => '같은 크기의 변화가 사람 눈에 같은 차이로 보이도록 설계된 색 공간입니다. 모든 최신 브라우저에서 지원됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '인식할 수 없는 색상입니다. HEX, rgb(), hsl() 또는 oklch()를 사용해 주세요.',
        ],
    ],

    'case-converter' => [
        'name' => '대소문자 변환기',
        'title' => '대소문자 변환기: camelCase, snake_case, kebab-case',
        'description' => '텍스트를 camelCase, PascalCase, snake_case, kebab-case, Title Case 등으로 변환합니다.',
        'faq' => [
            [
                'question' => '여러 줄을 한 번에 변환할 수 있나요?',
                'answer' => '네. 각 줄을 따로 변환합니다.',
            ],
            [
                'question' => '약어도 처리되나요?',
                'answer' => '네. "getUserByID"와 "HTTPResponse"는 올바른 단어로 나뉩니다.',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64 인코딩 & 디코딩',
        'title' => '온라인 Base64 인코더 & 디코더',
        'description' => '텍스트를 Base64로 인코딩하거나 Base64를 텍스트로 디코딩합니다. UTF-8을 완벽하게 지원합니다.',
        'faq' => [
            [
                'question' => 'URL 안전 Base64란 무엇인가요?',
                'answer' => '+와 / 대신 -와 _를 사용하고 = 패딩을 제거하여 URL에 넣기 적합하게 만든 형식입니다.',
            ],
            [
                'question' => '이모지와 악센트 문자도 지원하나요?',
                'answer' => '네. 텍스트를 먼저 UTF-8로 인코딩합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 Base64이거나, 결과가 UTF-8 텍스트가 아닙니다.',
        ],
    ],

    'url-encoder' => [
        'name' => 'URL 인코딩 & 디코딩',
        'title' => '온라인 URL 인코더 & 디코더',
        'description' => 'URL과 쿼리 문자열 값을 퍼센트 인코딩하거나 디코딩합니다.',
        'faq' => [
            [
                'question' => 'URL 구성 요소인가요, 전체 URL인가요?',
                'answer' => 'URL 구성 요소 인코딩은 /, ?, &, = 같은 문자도 인코딩합니다. 전체 URL 인코딩은 이런 문자를 그대로 두어 URL이 계속 작동하도록 합니다.',
            ],
            [
                'question' => '+는 공백으로 디코딩되나요?',
                'answer' => '네. HTML 폼 데이터처럼 URL 구성 요소를 디코딩할 때 그렇게 처리합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 퍼센트 인코딩이 :line번째 줄에 있습니다.',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWT 디코더',
        'title' => 'JWT 디코더: JSON 웹 토큰 클레임 읽기',
        'description' => 'JSON 웹 토큰을 디코딩하여 헤더, 페이로드, 만료 시간을 확인합니다.',
        'faq' => [
            [
                'question' => '여기에 토큰을 붙여 넣어도 안전한가요?',
                'answer' => '토큰은 브라우저 안에서만 디코딩됩니다. 그래도 실제 운영 환경의 토큰은 공유하지 마세요.',
            ],
            [
                'question' => '서명을 검증하나요?',
                'answer' => '아니요. 검증하려면 비밀 키나 공개 키가 필요하며, 이 키는 서버 밖으로 나가서는 안 됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => 'JWT는 점(.)으로 구분된 세 부분으로 이루어집니다.',
            'invalid_part' => ':part을(를) 디코딩할 수 없습니다.',
            'header' => '헤더',
            'payload' => '페이로드',
            'claims' => '시간 클레임',
            'issued_at' => '발급 시각',
            'not_before' => '유효 시작 시각',
            'expires_at' => '만료 시각',
            'expired' => '만료됨',
            'not_expired' => '아직 유효함',
            'signature_note' => '서명은 검증되지 않았습니다. 검증하려면 비밀 키나 공개 키가 필요합니다.',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID & ULID 생성기',
        'title' => 'UUID v4, UUID v7 & ULID 생성기',
        'description' => '무작위 UUID v4, 시간순으로 정렬되는 UUID v7, ULID 값을 한꺼번에 생성하세요.',
        'faq' => [
            [
                'question' => '어떤 버전을 써야 하나요?',
                'answer' => 'UUID v7과 ULID는 생성 시각 순으로 정렬되므로 데이터베이스 키에 적합합니다. UUID v4는 완전히 무작위입니다.',
            ],
            [
                'question' => '충분히 무작위인가요?',
                'answer' => '네. 브라우저의 암호학적으로 안전한 난수 생성기를 사용합니다.',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => '해시 생성기',
        'title' => 'MD5, SHA-1, SHA-256 & SHA-512 해시 생성기',
        'description' => '모든 텍스트의 MD5, SHA-1, SHA-256, SHA-384, SHA-512 해시를 생성하세요.',
        'faq' => [
            [
                'question' => '이 도구로 비밀번호를 해시할 수 있나요?',
                'answer' => '비밀번호를 단순 해시로 저장하지 마세요. 대신 서버에서 bcrypt나 Argon2를 사용하세요.',
            ],
            [
                'question' => 'MD5는 아직 안전한가요?',
                'answer' => '체크섬 용도로만 쓸 수 있습니다. MD5와 SHA-1은 보안 용도로는 이미 깨졌습니다.',
            ],
        ],
        'labels' => [
            'needs_https' => 'SHA 해시는 보안 연결(HTTPS)이 필요합니다. 이 페이지를 HTTPS로 열어 주세요.',
        ],
    ],

    'word-counter' => [
        'name' => '단어 & 글자 수 세기',
        'title' => '온라인 단어 수 & 글자 수 세기',
        'description' => '어떤 언어로 된 글이든 단어, 글자, 문장, 문단 수와 예상 읽기 시간을 세어 드립니다.',
        'faq' => [
            [
                'question' => '일본어나 중국어 단어도 셀 수 있나요?',
                'answer' => '네. 브라우저의 언어 인식 텍스트 분할기를 사용해 단어를 찾습니다.',
            ],
            [
                'question' => '읽기 시간은 어떻게 계산하나요?',
                'answer' => '분당 200단어를 기준으로 계산하며, 올림 처리합니다.',
            ],
        ],
        'labels' => [
            'words' => '단어',
            'characters' => '글자',
            'characters_no_spaces' => '공백 제외 글자',
            'sentences' => '문장',
            'paragraphs' => '단락',
            'lines' => '줄',
            'reading_time' => '읽기 시간',
            'minutes' => ':count분',
        ],
    ],

    'xml-viewer' => [
        'name' => 'XML 뷰어',
        'title' => 'XML 뷰어 온라인 - XML을 트리로 살펴보기',
        'description' => '속성, 검색, 노드 경로를 포함해 XML을 접을 수 있는 트리로 보세요. 포맷팅과 유효성 검사도 지원합니다.',
        'faq' => [
            [
                'question' => '제 XML이 서버로 전송되나요?',
                'answer' => '아니요. XML은 브라우저 안에서 분석되어 트리로 표시됩니다.',
            ],
            [
                'question' => '속성은 어떻게 표시되나요?',
                'answer' => '속성은 @id처럼 @로 시작하는 키로 표시됩니다. 하위 요소와 섞여 있는 텍스트는 #text로 표시됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 XML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTML 뷰어',
        'title' => 'HTML 뷰어 온라인 - HTML 미리보기 및 보기 좋게 정리',
        'description' => 'HTML을 붙여 넣으면 렌더링된 결과를 보고 들여쓰기가 정돈된 코드를 받을 수 있습니다. 스크립트는 차단되므로 미리보기는 안전합니다.',
        'faq' => [
            [
                'question' => '제 HTML의 JavaScript가 실행되나요?',
                'answer' => '아니요. 미리보기는 스크립트가 꺼진 샌드박스 프레임에서 표시되므로, 붙여 넣은 코드는 실행되거나 이 페이지에 접근할 수 없습니다.',
            ],
            [
                'question' => '제 HTML이 업로드되나요?',
                'answer' => '아니요. 포맷팅과 미리보기 모두 브라우저에서 이루어집니다.',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSS 검사기',
        'title' => 'CSS 검사기 온라인 - CSS 오류 확인',
        'description' => '알 수 없는 속성, 잘못된 값, 잘못된 선택자, 닫히지 않은 중괄호를 줄 번호와 함께 찾아냅니다.',
        'faq' => [
            [
                'question' => '검사기는 무엇이 유효한지 어떻게 판단하나요?',
                'answer' => '브라우저의 CSS 엔진에 확인을 요청합니다. 브라우저가 지원하지 않는 속성이나 값은 오류로 표시되므로, 결과는 최신 브라우저를 기준으로 합니다.',
            ],
            [
                'question' => '공급업체 접두사가 붙은 속성은 왜 표시되나요?',
                'answer' => '-moz-와 같은 접두사는 한 브라우저에서만 동작합니다. 현재 사용 중인 브라우저가 이를 인식하지 못하면 목록에 표시되므로, 여전히 필요한지 확인할 수 있습니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '브라우저에서 CSS를 검사할 수 없습니다.',
            'missing_colon' => '"속성: 값" 형식이어야 하지만 ":text"이(가) 있습니다',
            'empty_value' => '":property"에 값이 없습니다',
            'unknown_property' => '알 수 없는 속성 ":property"',
            'unknown_vendor_property' => '이 브라우저에서 지원하지 않는 공급업체 접두사 속성 ":property"',
            'invalid_value' => '":property" 속성의 잘못된 값: :value',
            'unknown_at_rule' => '알 수 없는 at-rule :name',
            'missing_selector' => '규칙에 선택자가 없습니다',
            'invalid_selector' => '잘못된 선택자 ":selector"',
            'unexpected_brace' => '열린 블록이 없는 "}"가 예상치 못하게 나타났습니다',
            'unexpected_text' => '예상치 못한 텍스트 ":text"',
            'unclosed_block' => '여기서 열린 블록이 닫히지 않았습니다',
            'valid' => '오류가 없습니다.',
            'summary' => ':rules개 규칙과 :declarations개 선언을 검사했습니다.',
            'found' => '문제 :count개 발견',
            'line' => '줄 :line',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel을 HTML 표로 변환',
        'title' => 'Excel을 HTML 표로 변환하는 온라인 도구',
        'description' => 'Excel 또는 Google 스프레드시트에서 셀을 붙여 넣거나 CSV를 넣으면 실시간 미리보기와 함께 깔끔한 HTML 표를 만들어 드립니다.',
        'faq' => [
            [
                'question' => '.xlsx 파일을 업로드할 수 있나요?',
                'answer' => '직접은 안 됩니다. Excel에서 셀을 선택해 복사한 다음 여기에 붙여 넣으세요. CSV 파일을 열 수도 있습니다.',
            ],
            [
                'question' => 'HTML은 이스케이프 처리되나요?',
                'answer' => '네. 셀에 있는 <, & 같은 문자는 이스케이프 처리되므로, 표에는 붙여 넣은 내용이 그대로 표시됩니다.',
            ],
        ],
        'labels' => [
            'empty' => '행을 찾을 수 없습니다',
        ],
    ],

    'number-base-converter' => [
        'name' => '10진법, 16진법 변환기',
        'title' => '16진법을 10진법으로, 10진법을 16진법 및 2진법으로 변환하는 도구',
        'description' => '10진법, 16진법, 2진법, 8진법 사이에서 숫자를 변환합니다. 매우 큰 수와 음수도 처리할 수 있습니다.',
        'faq' => [
            [
                'question' => '입력한 진법을 어떻게 알아내나요?',
                'answer' => '접두사를 사용하세요. 16진법은 0x, 2진법은 0b, 8진법은 0o를 붙입니다. 접두사가 없으면 숫자만 있는 경우 10진법으로, A~F 문자가 있으면 16진법으로 인식합니다. \'From\'에서 진법을 직접 선택할 수도 있습니다.',
            ],
            [
                'question' => '입력 크기에 제한이 있나요?',
                'answer' => '실질적인 제한은 없습니다. 숫자는 큰 정수(big integer)로 처리되므로 모든 자릿수가 그대로 유지됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '올바른 숫자가 아닙니다: :value',
            'decimal' => '10진법',
            'hex' => '16진법',
            'binary' => '2진법',
            'octal' => '8진법',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM을 PX로 변환기',
        'title' => 'REM을 PX로, PX를 REM으로 변환하는 도구',
        'description' => '기준 글꼴 크기를 지정해 rem을 px로, px를 rem으로 변환합니다. 단일 값과 CSS 블록 전체를 모두 처리할 수 있습니다.',
        'faq' => [
            [
                'question' => '기준 글꼴 크기는 얼마로 설정해야 하나요?',
                'answer' => '브라우저의 기본값은 16px이므로 1rem = 16px입니다. 사이트의 html 요소에 다른 글꼴 크기를 지정했다면 그 값으로 바꾸세요.',
            ],
            [
                'question' => 'CSS를 붙여 넣을 수 있나요?',
                'answer' => '네. 텍스트에 있는 모든 rem 값(반대 방향으로 변환할 때는 px 값)이 변환되고 나머지 내용은 그대로 유지됩니다.',
            ],
        ],
        'labels' => [
            'invalid_base' => '기준 글꼴 크기는 0보다 커야 합니다',
        ],
    ],

    'color-shades' => [
        'name' => '색상 음영 생성기',
        'title' => 'HEX 색상으로 틴트, 셰이드, 톤을 만드는 도구',
        'description' => 'HEX, RGB 또는 HSL 색상의 틴트, 셰이드, 톤을 10% 단위로 만듭니다. 색상 견본을 클릭하면 복사됩니다.',
        'faq' => [
            [
                'question' => '틴트, 셰이드, 톤의 차이는 무엇인가요?',
                'answer' => '틴트는 흰색을, 셰이드는 검은색을, 톤은 회색을 섞은 색입니다. 각 행은 입력한 색에서 순수한 혼합색까지 10% 단위로 변합니다.',
            ],
            [
                'question' => '어떤 색상 형식을 입력할 수 있나요?',
                'answer' => 'HEX(#3b82f6), rgb(), hsl(), oklch()를 입력할 수 있습니다.',
            ],
        ],
        'labels' => [
            'invalid' => '올바른 색상이 아닙니다. #3b82f6, rgb(59 130 246) 또는 hsl(217 91% 60%)를 입력해 보세요.',
            'tints' => '틴트',
            'shades' => '셰이드',
            'tones' => '색상 농도',
        ],
    ],

    'image-to-base64' => [
        'name' => '이미지를 Base64로',
        'title' => 'Base64 이미지 변환기 온라인',
        'description' => '이미지를 Base64 데이터 URL, CSS 배경, HTML img 태그 또는 Markdown으로 변환합니다. 오프라인에서도 작동합니다.',
        'faq' => [
            [
                'question' => '제 이미지가 업로드되나요?',
                'answer' => '아니요. 파일은 브라우저에서만 읽히며 사용자의 기기를 벗어나지 않습니다.',
            ],
            [
                'question' => '이미지를 Base64로 인라인해야 하는 경우는 언제인가요?',
                'answer' => '작은 아이콘이나 이미지의 경우 요청 횟수를 줄일 수 있습니다. Base64는 원본 파일보다 약 1/3 정도 크므로, 큰 이미지는 일반 파일로 계속 사용하세요.',
            ],
        ],
        'labels' => [
            'invalid' => '이 파일을 이미지로 읽을 수 없습니다',
        ],
    ],

    'background-remover' => [
        'name' => '배경 제거',
        'title' => '이미지 배경 제거 온라인 무료',
        'description' => '몇 초 만에 사진에서 배경을 제거하세요. 투명 PNG로 저장하거나 단색 배경 위에 피사체를 올릴 수 있습니다.',
        'faq' => [
            [
                'question' => '이미지가 업로드되나요?',
                'answer' => 'AI 방식일 때만 업로드됩니다. 대부분의 로고와 아이콘처럼 단순한 단색 배경의 이미지는 브라우저에서 처리되며 기기 밖으로 나가지 않습니다. 사진은 AI 모델 처리를 위해 HTTPS로 서버에 전송되고 1시간 이내에 삭제됩니다. 사진은 공유되거나 다른 용도로 사용되지 않습니다.',
            ],
            [
                'question' => '자동, AI, 단색 배경은 각각 무엇인가요?',
                'answer' => '단색 배경은 균일한 배경색 하나를 부드러운 가장자리로 제거하며, 로고, 아이콘, 그래픽에서 가장 선명한 결과를 냅니다. AI는 사진 속 피사체를 찾아냅니다. 자동은 이미지 가장자리가 한 가지 색이면 단색 배경을, 그렇지 않으면 AI를 사용합니다. 배경이 남으면 색상 허용 범위를 높이고, 피사체 일부가 사라지면 낮추세요.',
            ],
            [
                'question' => '어떤 이미지가 가장 잘 되나요?',
                'answer' => '사람, 제품, 반려동물처럼 뚜렷한 피사체가 하나 있고 배경과 확실히 구분되는 사진이 가장 좋습니다. 가는 머리카락이나 투명한 물체는 간단한 보정이 필요할 수 있습니다.',
            ],
            [
                'question' => '어떤 형식과 크기를 지원하나요?',
                'answer' => '20MB 이하, 6000 × 6000 픽셀 이하의 PNG, JPG, WebP 이미지를 지원합니다. 결과물은 항상 원본 이미지와 같은 크기의 PNG입니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '20MB 이하, 6000 × 6000 픽셀 이하의 PNG, JPG 또는 WebP 이미지를 사용하세요',
            'rate_limited' => '짧은 시간에 너무 많은 이미지를 처리했습니다. 1분 정도 기다린 후 다시 시도해 주세요',
            'timeout' => '처리 시간이 너무 오래 걸리고 있습니다. 다시 시도하거나 더 작은 이미지를 사용해 보세요',
            'failed' => '이 이미지의 배경을 제거하지 못했습니다. 다른 이미지로 시도해 주세요',
            'network' => '서버에 연결할 수 없습니다. 인터넷 연결을 확인한 후 다시 시도해 주세요',
            'method_solid' => '단색 배경 · 브라우저에서 처리',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => '이미지 압축기',
        'title' => '이미지 압축 온라인 - JPG, PNG, WebP 파일 용량 줄이기',
        'description' => '브라우저에서 JPG, PNG, WebP 이미지의 용량을 줄여 보세요. 품질을 선택하고 절약되는 용량을 바로 확인할 수 있습니다. 업로드는 되지 않습니다.',
        'faq' => [
            [
                'question' => '내 이미지가 업로드되나요?',
                'answer' => '아니요. 이미지는 브라우저에서 압축되며 내 기기 밖으로 나가지 않습니다.',
            ],
            [
                'question' => '스마트 옵션은 무엇을 하나요?',
                'answer' => 'JPG 사진은 JPG로 유지하고, PNG 스크린샷이나 그래픽 같은 나머지는 WebP로 저장합니다. WebP는 PNG보다 훨씬 작고 투명도도 유지됩니다.',
            ],
            [
                'question' => '품질은 어느 정도가 좋을까요?',
                'answer' => '웹용 사진에는 70~80%가 적당합니다. 파일은 훨씬 작아지고 차이는 거의 보이지 않습니다. 썸네일은 더 낮게, 확대해서 볼 이미지는 더 높게 설정하세요.',
            ],
            [
                'question' => '이미지가 왜 더 작아지지 않나요?',
                'answer' => '이미 충분히 압축된 이미지입니다. 다시 압축해도 용량이 줄지 않으면 원본을 그대로 돌려드립니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '브라우저에서 이 이미지를 열 수 없습니다. PNG, JPG, GIF 또는 WebP 파일로 시도해 보세요',
            'size_change' => '기존 :from (:percent)',
            'already_small' => '이미 충분히 압축되어 있어 원본을 유지했습니다',
        ],
    ],

    'image-resizer' => [
        'name' => '이미지 크기 조절기',
        'title' => '이미지 크기 조절 온라인 - 가로·세로 픽셀 변경',
        'description' => 'JPG, PNG, WebP 이미지를 원하는 가로·세로 픽셀 크기로 조절하세요. 원하면 비율도 유지할 수 있습니다. 브라우저에서 실행됩니다.',
        'faq' => [
            [
                'question' => '비율을 유지하려면 어떻게 하나요?',
                'answer' => '가로 또는 세로 중 하나만 입력하고 다른 값은 0으로 두세요. 나머지 값은 자동으로 계산됩니다. 둘 다 입력하고 비율 유지를 선택하면 이미지가 해당 크기 안에 맞춰집니다.',
            ],
            [
                'question' => '이미지를 더 크게 만들 수 있나요?',
                'answer' => '네, 한 변당 최대 10,000픽셀까지 가능합니다. 확대해도 세부 정보가 늘어나지는 않으므로 작은 이미지는 흐릿해 보일 수 있습니다.',
            ],
            [
                'question' => '어떤 형식으로 저장되나요?',
                'answer' => '원본과 같은 형식입니다. JPG는 JPG, PNG는 PNG, WebP는 WebP로 유지됩니다. GIF 등 다른 형식은 PNG로 저장됩니다.',
            ],
            [
                'question' => '내 이미지가 업로드되나요?',
                'answer' => '아니요. 이미지는 브라우저에서 크기가 조절되며 내 기기 밖으로 나가지 않습니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '브라우저에서 이 이미지를 열 수 없습니다. PNG, JPG, GIF 또는 WebP 파일로 시도해 보세요',
            'size_required' => '가로, 세로 또는 둘 다 입력하세요',
            'too_large' => '결과 이미지는 한 변당 최대 :max픽셀까지 가능합니다',
            'original_size' => '기존 :size',
        ],
    ],

    'image-converter' => [
        'name' => '이미지 변환기',
        'title' => '이미지 변환기 - PNG, JPG, WebP 온라인 변환',
        'description' => '브라우저에서 PNG, JPG, WebP 간에 이미지를 변환하세요. WebP를 PNG로, PNG를 JPG로, JPG를 WebP로 등 다양하게 지원합니다. 업로드는 되지 않습니다.',
        'faq' => [
            [
                'question' => '어떤 형식을 변환할 수 있나요?',
                'answer' => 'PNG, JPG, GIF, WebP, SVG, BMP, AVIF 등 브라우저에서 열 수 있는 모든 이미지를 PNG, JPG 또는 WebP로 변환할 수 있습니다.',
            ],
            [
                'question' => '투명도는 어떻게 되나요?',
                'answer' => 'PNG와 WebP는 투명도를 유지합니다. JPG는 투명도를 저장할 수 없으므로 투명한 영역은 선택한 배경색으로 채워집니다.',
            ],
            [
                'question' => '품질은 무엇을 바꾸나요?',
                'answer' => 'JPG와 WebP의 압축 강도를 정합니다. 품질이 낮을수록 파일이 작아집니다. PNG는 무손실이라 품질 설정이 적용되지 않습니다.',
            ],
            [
                'question' => '움직이는 GIF도 지원하나요?',
                'answer' => '첫 번째 프레임만 변환됩니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '브라우저에서 이 이미지를 열 수 없습니다. PNG, JPG, GIF 또는 WebP 파일을 사용해 보세요',
            'format_unsupported' => '브라우저에서 이 형식으로 저장할 수 없어 PNG로 저장되었습니다',
        ],
    ],

    'image-rotator' => [
        'name' => '이미지 회전 및 뒤집기',
        'title' => '이미지 회전 온라인 - 90° 회전 및 이미지 뒤집기',
        'description' => '이미지를 90°, 180°, 270° 회전하고 좌우 또는 상하로 뒤집어 거울처럼 반전할 수 있습니다. 브라우저에서 실행되며 아무것도 업로드되지 않습니다.',
        'faq' => [
            [
                'question' => '사진이 옆으로 누워 있는 이유는 무엇인가요?',
                'answer' => '휴대폰은 촬영 시 기기를 든 방향을 사진과 별도로 저장하는데, 일부 앱은 이 정보를 무시합니다. 여기서 사진을 회전한 뒤 다운로드하면 완전히 바로잡을 수 있습니다.',
            ],
            [
                'question' => '이미지를 거울처럼 반전하려면 어떻게 하나요?',
                'answer' => '좌우 뒤집기를 켜면 거울처럼 왼쪽과 오른쪽이 바뀝니다. 상하 뒤집기는 이미지를 위아래로 뒤집습니다.',
            ],
            [
                'question' => '회전하면 화질이 떨어지나요?',
                'answer' => 'PNG 이미지는 모든 픽셀이 그대로 유지됩니다. JPG와 WebP는 높은 품질로 다시 저장되므로 차이를 거의 알아볼 수 없습니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '브라우저에서 이 이미지를 열 수 없습니다. PNG, JPG, GIF 또는 WebP 파일을 사용해 보세요',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64를 이미지로',
        'title' => 'Base64 이미지 디코더 온라인',
        'description' => 'Base64 또는 데이터 URL을 붙여넣으면 이미지를 미리 보고, 크기를 확인하고, 파일로 다운로드할 수 있습니다.',
        'faq' => [
            [
                'question' => 'data:image/... 접두사가 필요한가요?',
                'answer' => '아니요. 순수한 Base64만 입력해도 됩니다. 이미지 형식은 파일 앞부분의 바이트를 기준으로 자동 감지됩니다.',
            ],
            [
                'question' => '어떤 형식을 지원하나요?',
                'answer' => '브라우저에서 표시할 수 있는 한 PNG, JPEG, GIF, WebP, SVG, BMP, ICO, AVIF를 지원합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '올바른 Base64가 아닙니다',
            'not_image' => '이 Base64에는 브라우저에서 표시할 수 있는 이미지가 없습니다',
        ],
    ],

    'binary-to-text' => [
        'name' => '이진수를 텍스트로',
        'title' => '이진수 텍스트 & ASCII 변환기 온라인',
        'description' => '이진수, 16진수, 8진수 또는 10진수 ASCII 코드를 텍스트로 변환하고 다시 되돌릴 수 있습니다. UTF-8과 이모지를 지원합니다.',
        'faq' => [
            [
                'question' => '10진수 형식은 무엇을 하나요?',
                'answer' => '"Hi"를 나타내는 72 105처럼 문자 코드를 읽고 씁니다. 영어 텍스트는 ASCII 코드를, 그 밖의 문자는 유니코드 코드 포인트를 사용합니다.',
            ],
            [
                'question' => '바이트 사이에 공백이 필요한가요?',
                'answer' => '아니요. 0100100001101001처럼 길게 이어진 값도 8비트 바이트 단위로 자동 분리됩니다.',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token"은(는) 이 형식에서 사용할 수 없습니다',
            'byte_range' => '":token"은(는) 1바이트(255)를 초과합니다',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => '텍스트 암호화 & 복호화',
        'title' => 'AES-256으로 텍스트 암호화 및 복호화 온라인',
        'description' => '비밀번호로 텍스트를 AES-256-GCM 방식으로 암호화한 뒤, 같은 비밀번호로 복호화합니다.',
        'faq' => [
            [
                'question' => '암호화 강도는 어느 정도인가요?',
                'answer' => 'AES-256-GCM을 사용합니다. 키는 PBKDF2-SHA-256 방식으로 비밀번호와 무작위 솔트를 이용해 250,000번 반복하여 만들어지므로, 긴 비밀번호를 사용하는 것이 가장 중요합니다.',
            ],
            [
                'question' => '결과가 매번 다른 이유는 무엇인가요?',
                'answer' => '암호화할 때마다 새로운 무작위 솔트와 IV를 사용하므로, 같은 텍스트라도 결과가 같지 않습니다. 어떤 결과든 복호화할 수 있습니다.',
            ],
            [
                'question' => '다른 도구로 만든 텍스트도 복호화할 수 있나요?',
                'answer' => '이 도구로 만든 텍스트만 가능합니다. 다른 도구는 서로 다른 형식을 사용합니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '이 브라우저에서는 암호화를 지원하지 않습니다. 보안(https) 페이지를 사용하세요.',
            'password_required' => '비밀번호를 입력하세요',
            'invalid' => '이 도구로 암호화된 텍스트가 아닙니다',
            'wrong_password' => '비밀번호가 틀렸거나 텍스트가 변경되었습니다',
        ],
    ],

    'random-emoji-generator' => [
        'name' => '랜덤 이모지 생성기',
        'title' => '랜덤 이모지 생성기 - 이모지 무작위 뽑기',
        'description' => '모든 카테고리에서 무작위 이모지를 뽑거나, 스마일리, 동물, 음식, 국기 등 원하는 카테고리만 골라 뽑아 보세요.',
        'faq' => [
            [
                'question' => '뽑힌 이모지는 정말 무작위인가요?',
                'answer' => '네. 브라우저의 안전한 난수 생성기를 사용합니다.',
            ],
            [
                'question' => '일부 이모지가 다르게 보이는 이유는 무엇인가요?',
                'answer' => '이모지 모양은 운영체제마다 고유한 글꼴로 그려지기 때문에 Apple, Android, Windows에서 조금씩 다르게 보입니다.',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FA 코드 생성기',
        'title' => '2FA 코드 생성기 - 비밀 키로 2FA 코드 받기 (TOTP)',
        'description' => '2FA 비밀 키 또는 otpauth:// 링크를 붙여넣으면 현재 6자리 2단계 인증 코드를 확인할 수 있습니다. 코드는 브라우저에서 생성되며 자동으로 갱신됩니다.',
        'faq' => [
            [
                'question' => '내 2FA 비밀 키가 어딘가로 전송되나요?',
                'answer' => '아니요. 코드는 Web Crypto API를 사용해 브라우저에서 계산됩니다. 비밀 키는 서버로 전송되거나 저장되지 않습니다.',
            ],
            [
                'question' => '2FA 비밀 키는 어디에서 찾을 수 있나요?',
                'answer' => '2단계 인증을 켜면 대부분의 사이트에서 QR 코드와 함께 "스캔할 수 없나요?" 링크를 보여 주며, 이 링크를 누르면 A–Z 문자와 2–7 숫자로 이루어진 키가 표시됩니다.',
            ],
            [
                'question' => '코드가 거부되는 이유는 무엇인가요?',
                'answer' => '코드는 시간에 따라 달라지므로 기기의 시계가 정확한지 확인하세요. 사이트가 비표준 설정을 사용한다면 자릿수, 주기, 알고리즘도 확인하세요.',
            ],
            [
                'question' => '여러 계정에 사용할 수 있나요?',
                'answer' => '네. 각 비밀 키 또는 otpauth:// 링크를 한 줄에 하나씩 입력하면 모든 코드를 한 번에 볼 수 있습니다.',
            ],
            [
                'question' => '인증 앱 대신 이 도구를 사용해도 되나요?',
                'answer' => '비밀 키를 테스트하거나, 계정을 설정하거나, 휴대폰이 없을 때 코드를 받는 용도로 사용하세요. 평소 로그인에는 비밀 키를 인증 앱이나 비밀번호 관리자에 보관하세요.',
            ],
        ],
        'labels' => [
            'empty' => '왼쪽에 2FA 비밀 키 또는 otpauth:// 링크를 붙여넣으면 코드가 표시됩니다.',
            'next' => '다음:',
            'refreshes' => ':seconds초 후 새 코드',
            'invalid_secret' => '올바른 2FA 비밀 키가 아닙니다: :value. A–Z 문자와 2–7 숫자를 사용하세요.',
            'invalid_uri' => '이 otpauth:// 링크를 읽을 수 없습니다.',
            'hotp_unsupported' => '시간 기반(otpauth://totp) 코드만 지원합니다.',
            'needs_https' => '브라우저에서는 보안(https) 페이지에서만 이 도구를 사용할 수 있습니다.',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QR 코드 생성기',
        'title' => '무료 QR 코드 생성기 - SVG 또는 PNG로 QR 코드 만들기',
        'description' => '링크, 텍스트, 와이파이 로그인 정보, 연락처를 QR 코드로 만들어 보세요. 색상, 크기, 오류 정정 수준을 선택하고 SVG 또는 PNG로 다운로드할 수 있습니다. 회원가입도 워터마크도 없습니다.',
        'faq' => [
            [
                'question' => '이 QR 코드는 만료되나요?',
                'answer' => '아니요. 텍스트가 서버가 아닌 QR 코드 자체에 저장되므로 내용이 유효한 한 계속 사용할 수 있습니다. 중단될 수 있는 추적용 리디렉션도 없습니다.',
            ],
            [
                'question' => 'SVG와 PNG 중 어떤 것을 다운로드해야 하나요?',
                'answer' => 'SVG는 벡터 이미지라 어떤 크기에서도 선명하므로 인쇄나 디자인 도구에 가장 적합합니다. PNG는 픽셀 이미지로 문서, 채팅, 웹사이트 등 어디서나 사용할 수 있습니다.',
            ],
            [
                'question' => '어떤 오류 정정 수준을 선택해야 하나요?',
                'answer' => '대부분의 경우 중간(Medium)이 적합합니다. 작게 인쇄하거나, 오염될 수 있거나, 로고를 위에 얹을 코드라면 높음(High)을 선택하세요. 낮음(Low)은 화면에 표시할 긴 텍스트에 가장 작은 코드를 만들어 줍니다.',
            ],
            [
                'question' => 'QR 코드에는 텍스트를 얼마나 넣을 수 있나요?',
                'answer' => '낮음(Low) 수준에서 최대 2,953바이트의 텍스트 또는 7,089자리의 숫자를 넣을 수 있습니다. 내용이 많을수록 코드가 촘촘해져 스캔하기 어려워지므로 링크는 짧게 유지하세요.',
            ],
            [
                'question' => '색상을 바꿀 수 있나요?',
                'answer' => '네. 원하는 HEX 색상을 입력할 수 있지만, 밝은 배경에 어두운 코드를 사용해 대비를 크게 유지하세요. 많은 스캐너가 어두운 배경의 밝은 코드를 읽지 못합니다.',
            ],
            [
                'question' => '입력한 텍스트가 어딘가로 전송되나요?',
                'answer' => '아니요. QR 코드는 브라우저에서 만들어지므로 와이파이 비밀번호를 포함한 텍스트가 서버로 전송되지 않습니다.',
            ],
            [
                'question' => '로고를 추가할 수 있나요?',
                'answer' => '네. 로고 옆의 파일 열기를 클릭하고 이미지를 선택하세요. 로고는 코드 중앙에 배치되며, 코드가 계속 인식되도록 오류 정정 수준이 높음으로 자동 전환됩니다. 로고 크기는 30% 이하로 유지하고, 휴대폰으로 코드를 꼭 테스트해 보세요.',
            ],
        ],
        'labels' => [
            'details' => '버전 :version · :modules × :modules 모듈',
            'too_long' => '텍스트가 너무 길어 QR 코드로 만들 수 없습니다. 현재 오류 정정 수준의 한도는 :limit바이트입니다. 텍스트를 줄이거나 더 낮은 수준을 선택하세요.',
            'invalid_color' => '":value"은(는) 올바른 색상이 아닙니다. #000000 같은 HEX 코드를 사용하세요.',
            'logo_level' => '높은 오류 정정 (로고)',
            'invalid_logo' => '로고는 PNG, JPG, SVG와 같은 이미지 파일이어야 합니다.',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => '베트남 은행 QR 코드 생성기',
        'title' => '베트남 은행 QR 코드 생성기 - 은행 송금 QR 코드 만들기 (정적 또는 동적)',
        'description' => '베트남의 모든 은행 앱에서 스캔할 수 있는 은행 송금 QR 코드를 만드세요. 은행을 선택하고 계좌번호를 입력한 다음, 금액과 송금 메모를 추가하면 동적 QR 코드가 만들어집니다.',
        'faq' => [
            [
                'question' => '정적 QR 코드와 동적 QR 코드의 차이점은 무엇인가요?',
                'answer' => '정적 QR 코드에는 은행과 계좌번호만 들어 있어서 결제자가 금액을 직접 입력합니다. 한 번 인쇄해 두면 모든 결제에 계속 사용할 수 있습니다. 동적 QR 코드에는 금액도 함께 들어 있어서 결제자는 송금 내용을 확인하기만 하면 됩니다. 주문이나 청구서마다 새로 만드세요.',
            ],
            [
                'question' => '어떤 앱에서 스캔할 수 있나요?',
                'answer' => 'Vietcombank, VietinBank, BIDV, Agribank, MB Bank, Techcombank, ACB, VPBank를 비롯해 NAPAS 247 송금을 지원하는 베트남의 모든 은행 앱과 MoMo, ZaloPay 같은 전자지갑에서 스캔할 수 있습니다.',
            ],
            [
                'question' => '동적 QR 코드는 만료되나요?',
                'answer' => '아니요. 여기서 "동적"은 코드에 금액이 포함된다는 뜻이며, 온라인에 저장된다는 뜻이 아닙니다. 모든 정보가 코드 안에 들어 있으므로 계좌가 유지되는 한 계속 사용할 수 있습니다.',
            ],
            [
                'question' => '송금 메모의 성조 기호가 왜 사라지나요?',
                'answer' => '은행은 송금 메모에 성조 기호가 없는 문자, 숫자, 공백만 허용합니다. 그래서 "Thanh toán"은 "Thanh toan"으로 바뀝니다. 메모는 최대 50자까지 입력할 수 있습니다.',
            ],
            [
                'question' => '계좌 소유자 이름을 입력해야 하나요?',
                'answer' => '아니요. 결제자의 은행 앱이 은행과 계좌번호로 이름을 조회해 송금을 확정하기 전에 보여 주므로, 결제자가 직접 확인할 수 있습니다.',
            ],
            [
                'question' => '내 은행 정보가 어딘가로 전송되나요?',
                'answer' => '아니요. QR 코드는 브라우저에서 만들어지므로 계좌번호, 금액, 메모가 저희 서버로 전송되지 않습니다.',
            ],
            [
                'question' => '거래 ID는 어디에 쓰나요?',
                'answer' => '주문, 청구서, 예약 번호 등을 입력해 각 결제를 구분하는 데 사용하세요. QR 코드의 참조 필드에 저장되고, 대부분의 은행이 거래 내역에 메모만 표시하므로 송금 메모의 맨 앞에도 추가됩니다. 영문자와 숫자만 사용할 수 있으며 최대 25자입니다.',
            ],
        ],
        'labels' => [
            'hint_account' => '은행 앱에 표시되는 계좌번호를 공백 없이 입력하세요. 카드 번호가 아닙니다.',
            'hint_type_static' => '내 계좌 정보만 들어 있습니다. 결제자가 금액을 직접 입력하므로 한 번 인쇄해 두고 계속 사용할 수 있습니다.',
            'hint_type_dynamic' => '금액이 포함되어 있어 결제자는 확인만 하면 됩니다. 결제마다 새 코드를 만드세요.',
            'hint_transaction_id' => '결제를 구분하기 위한 주문 번호나 청구서 번호입니다. 송금 메모의 맨 앞에 추가됩니다.',
            'hint_note' => '송금 시 표시됩니다. 성조 기호는 자동으로 제거됩니다.',
            'placeholder_account' => '예: 0123456789',
            'placeholder_amount' => '예: 250000',
            'placeholder_transaction_id' => '예: DH1024',
            'placeholder_note' => '예: 주문 결제',
            'any_amount' => '결제자가 금액 입력',
            'invalid_account' => '올바른 계좌번호를 입력하세요. 영문자 또는 숫자 최대 19자입니다.',
            'invalid_bank' => '목록에서 은행을 선택하세요.',
            'invalid_amount' => '동적 QR 코드에 사용할 금액을 입력하거나, 결제자가 금액을 입력하도록 정적을 선택하세요.',
            'note_too_long' => '거래 ID와 송금 메모는 합쳐서 최대 :max자까지 입력할 수 있습니다.',
            'invalid_transaction_id' => '거래 ID에는 영문자와 숫자만 사용할 수 있으며 최대 :max자까지 입력할 수 있습니다.',
        ],
    ],

    'number-to-words' => [
        'name' => '숫자를 글자로 변환',
        'title' => '숫자를 글자로 바꿔 주는 온라인 변환기',
        'description' => '영어, 스페인어, 베트남어, 일본어로 숫자를 소수점까지 글자로 풀어 써 보세요.',
        'faq' => [
            [
                'question' => '얼마나 큰 숫자까지 글자로 바꿀 수 있나요?',
                'answer' => '최대 30자리까지 가능하며, 소수점 자릿수는 제한이 없습니다.',
            ],
            [
                'question' => '소수점은 어떻게 읽나요?',
                'answer' => '소수점 뒤의 숫자는 한 자리씩 읽습니다. 예를 들어 3.14는 "three point one four"로 읽습니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'too_large' => '숫자는 최대 :digits자리까지 입력할 수 있습니다',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOML 검사기',
        'title' => 'TOML 검사기 온라인 - TOML 문법 확인',
        'description' => 'Cargo.toml이나 pyproject.toml 같은 TOML 파일의 문법 오류를 정확한 줄과 열 위치와 함께 확인하세요.',
        'faq' => [
            [
                'question' => '어떤 TOML 버전을 지원하나요?',
                'answer' => 'TOML 1.0을 지원합니다. Cargo, Poetry, uv 등 대부분의 도구가 사용하는 현재 버전입니다.',
            ],
            [
                'question' => '제 파일이 서버에 업로드되나요?',
                'answer' => '아니요. 파일은 브라우저에서 바로 분석됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 TOML',
            'location' => '줄 :line, 열 :column',
            'valid' => '올바른 TOML입니다.',
            'summary' => ':tables개의 테이블과 :keys개의 키가 있습니다.',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScript 검사기',
        'title' => 'JavaScript 검사기 온라인 - JS 문법 확인',
        'description' => 'JavaScript 문법 오류를 정확한 줄과 열 위치와 함께 찾아 드립니다. 코드는 분석만 하며 실행하지 않습니다.',
        'faq' => [
            [
                'question' => '제 코드가 실행되나요?',
                'answer' => '아니요. acorn 파서로 분석만 하므로 코드가 실행되지 않습니다.',
            ],
            [
                'question' => '버그나 코딩 스타일도 검사하나요?',
                'answer' => '아니요. 괄호, 쉼표, 키워드 등 문법만 검사합니다. 버그나 스타일 문제는 ESLint 같은 린터가 찾아 줍니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 JavaScript',
            'location' => '줄 :line, 열 :column',
            'valid' => '문법 오류가 없습니다.',
            'summary' => ':type로 분석했으며 최상위 문이 :statements개 있습니다.',
            'module' => '모듈',
            'script' => '스크립트',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua 뷰티파이어',
        'title' => 'Lua 뷰티파이어 & 포매터 온라인',
        'description' => '일관된 들여쓰기와 간격으로 Lua 코드를 정리합니다. 널리 쓰이는 Lua 포매터인 StyLua를 사용합니다.',
        'faq' => [
            [
                'question' => '어떤 Lua 버전을 지원하나요?',
                'answer' => 'Lua 5.1부터 5.4까지와 Luau(Roblox)를 지원합니다.',
            ],
            [
                'question' => '제 코드가 업로드되나요?',
                'answer' => '아니요. StyLua는 WebAssembly로 브라우저에서 실행되므로 코드는 사용자의 기기에 그대로 남습니다.',
            ],
        ],
        'labels' => [
            'invalid' => 'Lua를 정리할 수 없습니다',
            'location' => '줄 :line, 열 :column',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON을 JSONL로 변환기',
        'title' => 'JSON을 JSONL(JSON Lines)로 변환하기 온라인',
        'description' => 'JSON 배열을 한 줄에 객체 하나씩 있는 JSON Lines로 바꾸거나, JSONL을 다시 JSON 배열로 바꿀 수 있습니다.',
        'faq' => [
            [
                'question' => 'JSONL이란 무엇인가요?',
                'answer' => 'JSON Lines는 한 줄에 JSON 값 하나씩 담는 텍스트 형식입니다. 한 줄씩 읽을 수 있어서 로그, 데이터 내보내기, 머신러닝 데이터셋에 많이 쓰입니다.',
            ],
            [
                'question' => 'JSON이 배열이 아니면 어떻게 되나요?',
                'answer' => '객체 하나는 한 줄이 됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 JSON',
            'location' => '줄 :line, 열 :column',
            'invalid_line' => '줄 :line에 잘못된 JSON이 있습니다',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML을 JSON으로 변환기',
        'title' => 'TOML을 JSON으로 변환하기 온라인',
        'description' => 'TOML 설정 파일을 JSON으로 변환합니다. 테이블, 테이블 배열, 날짜를 모두 지원합니다.',
        'faq' => [
            [
                'question' => 'TOML의 날짜는 어떻게 변환되나요?',
                'answer' => 'JSON에는 날짜 타입이 없으므로, 날짜와 시간은 ISO 8601 문자열로 변환됩니다.',
            ],
            [
                'question' => '제 파일이 업로드되나요?',
                'answer' => '아니요. 변환은 브라우저에서 실행됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 TOML',
            'location' => '줄 :line, 열 :column',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON을 TOML로 변환기',
        'title' => 'JSON을 TOML로 변환하기 온라인',
        'description' => '설정 파일을 위해 JSON을 TOML로 변환합니다. 중첩된 객체는 테이블이 됩니다.',
        'faq' => [
            [
                'question' => 'null 값은 어떻게 되나요?',
                'answer' => 'TOML에는 null이 없으므로, 값이 null인 키는 제외됩니다.',
            ],
            [
                'question' => 'JSON은 왜 객체여야 하나요?',
                'answer' => 'TOML 문서는 항상 키의 테이블이므로, JSON의 최상위는 배열이나 단일 값이 아니라 객체여야 합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 JSON',
            'location' => '줄 :line, 열 :column',
            'needs_object' => '최상위는 JSON 객체여야 합니다. 예: {"name": "app"}',
            'cannot_convert' => 'TOML로 변환할 수 없습니다',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML을 JSX로 변환기',
        'title' => 'React용 HTML을 JSX로 변환기',
        'description' => 'React를 위해 HTML을 JSX로 변환합니다. className, htmlFor, style 객체, camelCase 속성, 자체 닫힘 태그를 지원합니다.',
        'faq' => [
            [
                'question' => '무엇이 바뀌나요?',
                'answer' => 'class는 className으로, for는 htmlFor로 바뀌고, 인라인 스타일은 객체가 되며, tabindex 같은 속성은 camelCase로 바뀝니다. 빈 태그는 자체 닫힘 태그가 되고, 주석은 JSX 주석이 됩니다.',
            ],
            [
                'question' => 'HTML이 실행되나요?',
                'answer' => '아니요. 비활성 template 안에서 파싱되므로 스크립트와 이벤트 핸들러는 실행되지 않습니다.',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => '마크다운 표 생성기',
        'title' => '엑셀 또는 CSV로 마크다운 표 생성기',
        'description' => '엑셀, 구글 시트 또는 CSV에서 셀을 붙여넣으면 줄이 깔끔하게 정렬된 마크다운 표를 만들어 드립니다.',
        'faq' => [
            [
                'question' => '이 표는 어디에서 사용할 수 있나요?',
                'answer' => 'GitHub, GitLab, Notion, Obsidian과 GitHub 플레이버 마크다운 표를 지원하는 모든 곳에서 사용할 수 있습니다.',
            ],
            [
                'question' => '셀에 있는 | 문자는 어떻게 되나요?',
                'answer' => '표가 깨지지 않도록 \\|로 이스케이프됩니다.',
            ],
        ],
        'labels' => [
            'empty' => '행을 찾을 수 없습니다',
            'column' => '열 :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX 표 생성기',
        'title' => '엑셀 또는 CSV로 LaTeX 표 생성기',
        'description' => '스프레드시트나 CSV에서 셀을 붙여넣으면 특수문자를 이스케이프 처리한 LaTeX tabular를 만들어 드립니다.',
        'faq' => [
            [
                'question' => '특수문자도 처리되나요?',
                'answer' => '네. 표가 컴파일되도록 &, %, $, #, _ 같은 문자는 이스케이프됩니다.',
            ],
            [
                'question' => '테두리를 없앨 수 있나요?',
                'answer' => '네. 테두리 옵션을 끄면 머리글 아래에 선이 하나만 있는 깔끔한 표가 만들어집니다.',
            ],
        ],
        'labels' => [
            'empty' => '행을 찾을 수 없습니다',
            'caption' => '표 캡션',
        ],
    ],

    'inches-to-pixels' => [
        'name' => '인치-픽셀 변환기',
        'title' => '인치-픽셀 변환기 (픽셀-인치 변환도 가능)',
        'description' => '어떤 DPI에서든 인치를 픽셀로, 또 픽셀을 인치로 변환합니다. 화면, 인쇄, 이미지 크기에 활용하세요.',
        'faq' => [
            [
                'question' => '어떤 DPI를 사용해야 하나요?',
                'answer' => 'CSS와 대부분의 화면은 96, 구형 Mac과 일부 디자인 도구는 72, 인쇄는 300을 사용합니다.',
            ],
            [
                'question' => '여러 값을 한 번에 변환할 수 있나요?',
                'answer' => '네. 한 줄에 값 하나씩 입력하세요.',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPI는 0보다 커야 합니다',
            'invalid' => '숫자가 아닙니다: :value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => '로마 숫자 변환기',
        'title' => '로마 숫자 변환기 & 타투용 날짜 변환기',
        'description' => '숫자를 로마 숫자로, 또 로마 숫자를 숫자로 변환하고, 타투나 각인에 쓰는 날짜를 로마 숫자로 바꿔 드립니다.',
        'faq' => [
            [
                'question' => '날짜를 로마 숫자로 어떻게 쓰나요?',
                'answer' => '점, 슬래시 또는 대시로 구분해 12.25.2020처럼 입력하세요. 각 부분이 변환되고 구분자는 그대로 유지됩니다: XII.XXV.MMXX.',
            ],
            [
                'question' => '가장 큰 숫자는 얼마인가요?',
                'answer' => '3999(MMMCMXCIX)이며, 표준 로마 숫자로 표현할 수 있는 가장 큰 수입니다.',
            ],
        ],
        'labels' => [
            'range' => ':value은(는) 범위를 벗어났습니다. 로마 숫자는 1부터 3999까지입니다.',
            'invalid' => '숫자도 로마 숫자도 아닙니다: :value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => '재생 속도 계산기',
        'title' => '동영상 및 팟캐스트용 재생 속도 계산기',
        'description' => '1.25×, 1.5×, 2× 또는 원하는 다른 속도로 재생하면 동영상, 강의, 팟캐스트가 얼마나 걸리는지 알아보세요.',
        'faq' => [
            [
                'question' => '어떤 시간 형식을 입력할 수 있나요?',
                'answer' => '1:23:45, 23:45, 초 단위 숫자, 또는 1h 20m 30s 형식입니다.',
            ],
            [
                'question' => '재생 목록의 총 시간을 계산할 수 있나요?',
                'answer' => '한 줄에 하나씩 재생 시간을 입력하면 각각을 새 속도로 재생했을 때의 시간을 보여 드립니다.',
            ],
        ],
        'labels' => [
            'invalid' => '재생 시간이 아닙니다: :value',
            'saves' => ':time 절약',
            'adds' => ':time 추가',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON 여러 줄 문자열',
        'title' => 'JSON 여러 줄 문자열 변환기 - JSON용 텍스트 이스케이프',
        'description' => '여러 줄 텍스트를 \\n과 이스케이프된 따옴표가 포함된 JSON 문자열로 바꾸거나, JSON 문자열을 다시 텍스트로 바꿉니다.',
        'faq' => [
            [
                'question' => 'JSON 문자열에서 줄바꿈을 쓸 수 없는 이유는 무엇인가요?',
                'answer' => 'JSON은 문자열 안에 줄바꿈 문자를 직접 넣는 것을 허용하지 않습니다. 줄바꿈은 \\n으로, 따옴표는 \\"로 써야 합니다.',
            ],
            [
                'question' => '다시 변환할 수 있나요?',
                'answer' => '네. 디코드를 선택하거나 바꾸기를 누르면 JSON 문자열을 일반 텍스트로 되돌릴 수 있습니다.',
            ],
        ],
        'labels' => [
            'invalid' => '올바른 JSON 문자열이 아닙니다',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => '여러 줄을 한 줄로 변환',
        'title' => '여러 줄을 한 줄로 변환기 - 온라인에서 줄 합치기',
        'description' => '여러 줄을 공백, 쉼표 또는 원하는 구분자로 구분하여 한 줄로 합칩니다.',
        'faq' => [
            [
                'question' => '쉼표로 구분된 목록을 만들 수 있나요?',
                'answer' => '네. 구분자로 쉼표 또는 쉼표 + 공백을 선택하세요.',
            ],
            [
                'question' => '줄 공백 제거는 무엇을 하나요?',
                'answer' => '각 줄의 앞뒤 공백을 제거하고 빈 줄을 삭제합니다.',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => '작은 글씨 생성기',
        'title' => '작은 글씨 생성기 - ᴛɪɴʏ 텍스트, 위첨자 & 아래첨자',
        'description' => '작은 대문자, 위첨자, 아래첨자 문자로 작은 글씨를 만들어 어디에나 붙여넣으세요.',
        'faq' => [
            [
                'question' => '일부 글자가 그대로인 이유는 무엇인가요?',
                'answer' => '유니코드에는 모든 글자의 작은 버전이 있는 것은 아니며, 특히 아래첨자는 더 그렇습니다. 이런 글자는 원래 모양 그대로 유지됩니다.',
            ],
            [
                'question' => '어디에서 사용할 수 있나요?',
                'answer' => '소셜 미디어 소개글, 사용자 이름, 채팅, 문서 등에서 사용할 수 있습니다. 글꼴이 아니라 일반 유니코드 텍스트입니다.',
            ],
        ],
        'labels' => [
            'small_caps' => '작은 대문자',
            'superscript' => '위첨자',
            'subscript' => '아래첨자',
        ],
    ],

    'vertical-text-generator' => [
        'name' => '세로 글쓰기 생성기',
        'title' => '세로 글쓰기 생성기 - 위에서 아래로 텍스트 쓰기',
        'description' => '텍스트를 위에서 아래로 세로로 씁니다. 각 줄은 왼쪽에서 오른쪽 또는 오른쪽에서 왼쪽으로 이어지는 열이 됩니다.',
        'faq' => [
            [
                'question' => '여러 열은 어떻게 만드나요?',
                'answer' => '각 열은 입력란의 한 줄에 따로 적으세요.',
            ],
            [
                'question' => '일본어와 중국어에도 작동하나요?',
                'answer' => '네. 전통적인 세로쓰기 배열을 원하면 오른쪽에서 왼쪽을 선택하세요.',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => '글리치 텍스트 생성기',
        'title' => '글리치 텍스트 생성기 - 으스스한 잘고 (Zalgo) 텍스트',
        'description' => '유니코드 결합 기호를 겹겹이 쌓아 텍스트를 으스스한 글리치(잘고) 텍스트로 바꿔 보세요. 어디든 복사해서 붙여 넣을 수 있습니다.',
        'faq' => [
            [
                'question' => '글리치 텍스트는 어떻게 작동하나요?',
                'answer' => '각 글자의 위, 가운데, 아래에 유니코드 결합 기호가 추가됩니다. 이 기호들이 겹겹이 쌓이면서 주변 줄까지 넘쳐 퍼집니다.',
            ],
            [
                'question' => '어디서나 제대로 보이나요?',
                'answer' => '대부분의 앱에서는 보이지만, 일부 사이트는 결합 기호를 제한하거나 제거합니다. 가장 좋은 결과를 원하면 낮음 강도를 사용하세요.',
            ],
        ],
    ],

    'readability-score' => [
        'name' => '가독성 점수',
        'title' => '플레시-킨케이드 학년 수준 및 가독성 계산기',
        'description' => '영어 텍스트의 플레시 읽기 쉬움 점수와 플레시-킨케이드 학년 수준을 확인하세요.',
        'faq' => [
            [
                'question' => '좋은 점수는 어느 정도인가요?',
                'answer' => '일반 독자를 위해서는 읽기 쉬움 점수 60 이상, 또는 학년 수준 8 이하를 목표로 하세요.',
            ],
            [
                'question' => '다른 언어에도 사용할 수 있나요?',
                'answer' => '이 공식들은 영어를 위해 만들어졌습니다. 다른 언어의 결과는 신뢰할 수 없습니다.',
            ],
        ],
        'labels' => [
            'no_words' => '영어 텍스트를 입력하세요',
            'reading_ease' => '플레시 읽기 쉬움',
            'grade_level' => '플레시-킨케이드 학년 수준',
            'sentences' => '문장',
            'words' => '단어',
            'syllables' => '음절',
            'words_per_sentence' => '문장당 단어 수',
            'syllables_per_word' => '단어당 음절 수',
            'very_easy' => '매우 쉬움',
            'easy' => '쉬움',
            'fairly_easy' => '비교적 쉬움',
            'standard' => '일반 영어',
            'fairly_difficult' => '비교적 어려움',
            'difficult' => '어려움',
            'very_difficult' => '매우 어려움',
        ],
    ],

    'random-color-generator' => [
        'name' => '무작위 색상 생성기',
        'title' => '무작위 색상 생성기 - HEX, RGB & HSL',
        'description' => 'HEX, RGB 또는 HSL 형식의 무작위 색상을 생성하세요. 원하는 색에서 시작하거나 파스텔, 선명한 색, 어두운 색 계열만 골라 생성할 수 있습니다.',
        'faq' => [
            [
                'question' => '색상은 어떻게 고르나요?',
                'answer' => '색조, 채도, 명도는 선택한 색 계열의 범위 안에서 무작위로 정해집니다.',
            ],
            [
                'question' => '색상 하나만 복사할 수 있나요?',
                'answer' => '네. 색상 견본을 클릭하면 그 값이 복사됩니다.',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => '메모하기 쉬운 비밀번호 생성기',
        'title' => '메모하기 쉬운 비밀번호 생성기 - 무작위 패스프레이즈',
        'description' => '기억하고 입력하기 쉬운 무작위 단어로 이루어진 강력한 비밀번호를 만들어 보세요.',
        'faq' => [
            [
                'question' => '이 비밀번호는 안전한가요?',
                'answer' => '네, 충분히 길다면 안전합니다. 단어 하나마다 약 8.8비트의 무작위성이 더해지며, 숫자가 포함된 5개 단어는 약 51비트를 제공합니다. 중요한 계정에는 6개 이상의 단어를 사용하세요.',
            ],
            [
                'question' => '비밀번호가 어디론가 전송되나요?',
                'answer' => '아니요. 브라우저의 안전한 난수 생성기를 사용해 브라우저 안에서 만들어집니다.',
            ],
        ],
        'labels' => [
            'strength' => '각 비밀번호에는 약 :bits비트의 무작위성이 있습니다.',
        ],
    ],

    'username-generator' => [
        'name' => '사용자 이름 생성기',
        'title' => '게임 & Twitch용 무작위 사용자 이름 생성기',
        'description' => '게임, Twitch, 소셜 미디어 또는 테스트 계정에 사용할 고유한 사용자 이름을 생성하세요.',
        'faq' => [
            [
                'question' => '이름은 어떻게 만들어지나요?',
                'answer' => '무작위 형용사와 명사를 조합하며, 더 고유한 이름이 되도록 선택적으로 숫자를 붙일 수 있습니다.',
            ],
            [
                'question' => '이 이름들을 사용할 수 있나요?',
                'answer' => '이름은 무작위로 만들어지므로, 사용하려는 사이트에서 직접 확인하세요.',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => '예/아니요 생성기',
        'title' => '예/아니요 생성기 - 무작위 결정 도구',
        'description' => '결정하기 어려우신가요? 무작위로 \'예\' 또는 \'아니요\' 답을 받아보세요. \'아마도\'를 선택 항목으로 포함할 수 있습니다.',
        'faq' => [
            [
                'question' => '답변이 정말 무작위인가요?',
                'answer' => '네. 각 답변은 같은 확률로 선택되며, 브라우저의 안전한 난수 생성기를 사용합니다.',
            ],
            [
                'question' => '\'아마도\' 답변도 나오나요?',
                'answer' => '네. \'"아마도" 포함\' 옵션을 켜 주세요.',
            ],
        ],
        'labels' => [
            'yes' => '예',
            'no' => '아니요',
            'maybe' => '아마도',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => '진실 혹은 도전 생성기',
        'title' => '진실 혹은 도전 생성기 - 무작위 질문과 도전 과제',
        'description' => '파티와 게임 나이트를 위한 무작위 진실 질문과 도전 과제를 받아보세요. 가족이 함께 즐길 수 있습니다.',
        'faq' => [
            [
                'question' => '질문들은 가족이 함께 즐기기에 적절한가요?',
                'answer' => '네. 모든 질문과 도전 과제는 친구와 가족이 함께 즐기기에 적합합니다.',
            ],
            [
                'question' => '질문은 어떤 언어로 되어 있나요?',
                'answer' => '질문과 도전 과제는 영어로 되어 있습니다.',
            ],
        ],
        'labels' => [
            'truth' => '진실',
            'dare' => '도전',
        ],
    ],

    'random-tongue-twister' => [
        'name' => '무작위 빠른 발음 놀이',
        'title' => '무작위 빠른 발음 놀이(텅 트위스터) 생성기',
        'description' => '발음 연습이나 친구에게 도전하기 위해 무작위로 고른 영어 고전 빠른 발음 문장을 받아보세요.',
        'faq' => [
            [
                'question' => '이것들은 어떻게 사용하나요?',
                'answer' => '각 문장을 세 번씩, 매번 더 빠르게 말해 보세요. 말하기 연습이나 발표 전 준비 운동에 아주 좋습니다.',
            ],
            [
                'question' => '이것들은 어떤 언어로 되어 있나요?',
                'answer' => '이것들은 고전적인 영어 빠른 말 놀이(텅 트위스터)입니다.',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => '랜덤 속담 생성기',
        'title' => '랜덤 속담 생성기 - 영어 속담',
        'description' => '영감, 교훈 또는 글쓰기 주제를 위해 전통적인 영어 속담을 무작위로 받아보세요.',
        'faq' => [
            [
                'question' => '속담은 어디에서 왔나요?',
                'answer' => '이것들은 널리 알려진 영어권 전통 격언입니다.',
            ],
            [
                'question' => '다른 속담을 받을 수 있나요?',
                'answer' => '네. 새로운 속담을 보려면 생성 버튼을 클릭하세요.',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => '랜덤 퀴즈 생성기',
        'title' => '답과 함께 보는 랜덤 퀴즈 질문',
        'description' => '퀴즈나 게임의 밤을 위해 답이 있는 무작위 일반 상식 퀴즈 질문을 받아보세요.',
        'faq' => [
            [
                'question' => '어떤 주제가 포함되나요?',
                'answer' => '과학, 지리, 자연, 인체, 숫자 등이 포함됩니다.',
            ],
            [
                'question' => '질문은 어떤 언어로 되어 있나요?',
                'answer' => '질문은 영어로 되어 있습니다.',
            ],
        ],
        'labels' => [
            'question' => '질문',
            'answer' => '답',
        ],
    ],

    'random-word-generator' => [
        'name' => '랜덤 단어 생성기',
        'title' => '랜덤 단어 생성기 - 명사, 프랑스어 & 스페인어 단어',
        'description' => '영어 명사, 형용사, 동사 또는 뜻이 함께 나오는 프랑스어와 스페인어 단어를 무작위로 받아보세요.',
        'faq' => [
            [
                'question' => '랜덤 단어는 어디에 활용할 수 있나요?',
                'answer' => '그림 그리기 주제, 글쓰기 아이디어, 단어 게임, 이름 짓기, 언어 연습에 활용할 수 있습니다.',
            ],
            [
                'question' => '프랑스어와 스페인어 단어에도 번역이 있나요?',
                'answer' => '네. 각 단어 옆 괄호 안에 영어 뜻이 표시됩니다.',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => '랜덤 일본 이름 생성기',
        'title' => '한자가 포함된 랜덤 일본 이름 생성기',
        'description' => '흔한 성과 이름을 사용해, 한자로 된 무작위 일본 이름과 로마자 읽기를 받아보세요.',
        'faq' => [
            [
                'question' => '실제 일본 이름인가요?',
                'answer' => '네. 흔한 일본 성과 인기 있는 이름을 조합한 것입니다.',
            ],
            [
                'question' => '성이 왜 먼저 나오나요?',
                'answer' => '일본에서는 성이 먼저 옵니다. 괄호 안의 로마자는 영어에서 흔히 쓰는 이름-성 순서를 따릅니다.',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => '판타지 이름 생성기',
        'title' => '판타지 이름 생성기 - 드워프, 마법사, 뱀파이어 & D&D 이름',
        'description' => '엘프, 드워프, 마법사, 뱀파이어, 드래곤본, 티플링, 신 등 판타지 캐릭터의 이름을 만들어 보세요.',
        'faq' => [
            [
                'question' => '이름이 겹치지 않나요?',
                'answer' => '음절과 칭호를 조합해 만들기 때문에 매번 새로운 조합을 얻을 수 있습니다.',
            ],
            [
                'question' => '게임이나 책에 이 이름을 사용해도 되나요?',
                'answer' => '네. 이름은 자동으로 생성된 것이므로 자유롭게 사용하셔도 됩니다.',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => '장소 이름 생성기',
        'title' => '판타지 마을, 왕국 & 학교 이름 생성기',
        'description' => '마을, 왕국, 명소, 마법 학교와 학교의 이름을 생성하고 이야기 배경 아이디어도 얻으세요.',
        'faq' => [
            [
                'question' => '이야기 배경이란 무엇인가요?',
                'answer' => '이야기가 펼쳐지는 장소에 대한 한 줄짜리 아이디어입니다. 예를 들어 백 년 동안 비가 내리지 않은 떠다니는 도시 같은 것입니다.',
            ],
            [
                'question' => '게임이나 책에 이 이름을 사용해도 되나요?',
                'answer' => '네. 생성된 이름이므로 자유롭게 사용하셔도 됩니다.',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => '책 제목 생성기',
        'title' => '책 제목 생성기 - 판타지, 미스터리, 로맨스 & SF',
        'description' => '판타지, 미스터리, 로맨스, SF, 스릴러 이야기를 위한 책 제목 아이디어를 얻으세요.',
        'faq' => [
            [
                'question' => '이 제목들은 실제 책의 제목인가요?',
                'answer' => '아닙니다. 템플릿으로 만든 제목이며, 짧은 제목은 우연히 기존 책과 같을 수도 있습니다.',
            ],
            [
                'question' => '장르를 선택할 수 있나요?',
                'answer' => '네. 원하는 장르를 고르거나 섞어서 보려면 \'전체\'를 선택하세요.',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => '할로윈 의상 생성기',
        'title' => '무작위 할로윈 의상 아이디어 생성기',
        'description' => '한 사람이나 단체를 위한 무작위 할로윈 의상 아이디어를 얻으세요.',
        'faq' => [
            [
                'question' => '어떤 종류의 아이디어를 주나요?',
                'answer' => '반전 요소와 고전 캐릭터를 조합한 아이디어입니다. 예를 들어 디스코 드라큘라나 졸린 미라 같은 것입니다.',
            ],
            [
                'question' => '단체 의상도 있나요?',
                'answer' => '네. \'단체 의상\'을 켜면 친구나 가족을 위한 아이디어를 얻을 수 있습니다.',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => '무작위 스포츠 생성기',
        'title' => '무작위 스포츠 생성기',
        'description' => '게임, 체육 수업, 그림 주제 또는 새로운 도전을 위해 무작위로 스포츠를 골라 보세요.',
        'faq' => [
            [
                'question' => '스포츠는 몇 가지인가요?',
                'answer' => '양궁부터 요가까지 60개가 넘습니다.',
            ],
            [
                'question' => '같은 종목이 반복되지 않게 고를 수 있나요?',
                'answer' => '네. 목록마다 같은 스포츠가 반복되지 않습니다.',
            ],
        ],
    ],

    'length-converter' => [
        'name' => '길이 변환기',
        'title' => '길이 변환기: 미터, 피트, 인치, 마일 등',
        'description' => '미터법과 야드파운드법 길이를 서로 변환하세요: 밀리미터, 센티미터, 미터, 킬로미터, 인치, 피트, 야드, 마일, 해리.',
        'faq' => [
            [
                'question' => '1인치는 몇 센티미터인가요?',
                'answer' => '정확히 2.54cm입니다. 1인치는 1959년부터 25.4mm로 정의되어 있습니다.',
            ],
            [
                'question' => '한 목록에서 단위를 섞어 쓸 수 있나요?',
                'answer' => '네. 6 ft나 12 in처럼 숫자 뒤에 단위를 붙이면 그 줄은 해당 단위에서 변환됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위: :value',
            'unknown_unit' => '변환할 단위와 바꿀 단위를 선택하세요',
        ],
    ],

    'weight-converter' => [
        'name' => '무게 변환기',
        'title' => '무게 변환기: 킬로그램, 파운드, 온스, 스톤 등',
        'description' => '그램, 킬로그램, 톤, 온스, 파운드, 스톤, 미국 및 영국 톤, 캐럿 사이의 무게와 질량을 변환하세요.',
        'faq' => [
            [
                'question' => '1킬로그램은 몇 파운드인가요?',
                'answer' => '약 2.2046입니다. 1파운드는 정확히 0.45359237 kg입니다.',
            ],
            [
                'question' => '미국 톤과 영국 톤의 차이는 무엇인가요?',
                'answer' => '미국(쇼트) 톤은 2,000 lb, 약 907 kg입니다. 영국(롱) 톤은 2,240 lb, 약 1,016 kg입니다. 미터법 톤(메트릭 톤)은 1,000 kg입니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위: :value',
            'unknown_unit' => '변환할 단위와 변환 결과의 단위를 선택하세요',
        ],
    ],

    'volume-converter' => [
        'name' => '부피 변환기',
        'title' => '부피 변환기: 리터, 갤런, 컵, 액량 온스 등',
        'description' => '밀리리터, 리터, 세제곱미터, 티스푼, 테이블스푼, 컵, 파인트, 쿼트, 미국 및 영국 갤런 사이의 액체 및 요리 부피를 변환합니다.',
        'faq' => [
            [
                'question' => '미국 갤런과 영국 갤런은 같은가요?',
                'answer' => '아닙니다. 미국 갤런은 약 3.785 L이고, 영국(임페리얼) 갤런은 약 4.546 L입니다. 파인트와 액량 온스도 다르므로 알맞은 단위를 선택하세요.',
            ],
            [
                'question' => '사용되는 컵은 어떤 컵인가요?',
                'answer' => '미국 관습 단위의 컵으로, 미국 갤런의 1/16이며 약 236.6 mL입니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위: :value',
            'unknown_unit' => '변환할 단위와 변환 결과의 단위를 선택하세요',
        ],
    ],

    'area-converter' => [
        'name' => '넓이 변환기',
        'title' => '넓이 변환기: 제곱미터, 제곱피트, 에이커, 헥타르 등',
        'description' => '제곱밀리미터, 제곱센티미터, 제곱미터, 제곱킬로미터, 헥타르, 제곱인치, 평방피트, 야드, 마일, 에이커 사이의 넓이를 변환합니다.',
        'faq' => [
            [
                'question' => '제곱미터는 몇 제곱피트인가요?',
                'answer' => '약 10.764입니다.',
            ],
            [
                'question' => '1에이커는 얼마나 큰가요?',
                'answer' => '43,560제곱피트이며, 약 4,047 m² 또는 0.405헥타르입니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위: :value',
            'unknown_unit' => '변환할 단위와 변환 결과의 단위를 선택하세요',
        ],
    ],

    'time-converter' => [
        'name' => '시간 변환기',
        'title' => '시간 단위 변환기: 초, 분, 시간, 일, 년 등',
        'description' => '나노초, 밀리초, 초, 분, 시간, 일, 주, 개월, 년, 십 년, 세기 사이의 기간을 변환합니다.',
        'faq' => [
            [
                'question' => '여기서 한 달과 1년은 얼마나 긴가요?',
                'answer' => '평균 그레고리력 1년은 365.2425일이며, 한 달은 그것의 12분의 1인 약 30.44일입니다. 정확한 달력 기간이 필요하면 일 단위를 사용하세요.',
            ],
            [
                'question' => '타임스탬프를 날짜로 변환할 수 있나요?',
                'answer' => '이 작업은 유닉스 타임스탬프 변환기를 사용하세요. 이 도구는 시간의 길이를 변환합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위: :value',
            'unknown_unit' => '변환할 단위와 변환 결과의 단위를 선택하세요',
        ],
    ],

    'temperature-converter' => [
        'name' => '온도 변환기',
        'title' => '온도 변환기: 섭씨, 화씨, 켈빈, 랭킨',
        'description' => '섭씨, 화씨, 켈빈, 랭킨 사이의 온도를 변환합니다.',
        'faq' => [
            [
                'question' => '섭씨를 화씨로 바꾸는 공식은 무엇인가요?',
                'answer' => '°F = °C × 9/5 + 32. 예를 들어 20 °C는 68 °F입니다.',
            ],
            [
                'question' => '음수 온도도 변환할 수 있나요?',
                'answer' => '네. -40처럼 마이너스 기호를 입력하면 됩니다. -40에서는 섭씨와 화씨 눈금이 같은 값이 됩니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위입니다: :value',
            'unknown_unit' => '변환할 원래 단위와 바꿀 단위를 선택하세요',
        ],
    ],

    'speed-converter' => [
        'name' => '속도 변환기',
        'title' => '속도 변환기: km/h, mph, m/s, 노트 & 마하',
        'description' => '초당 미터, 시속 킬로미터, 시속 마일, 노트, 초당 피트, 마하 단위 간에 속도를 변환합니다.',
        'faq' => [
            [
                'question' => 'km/h를 mph로 바꾸려면 어떻게 하나요?',
                'answer' => '1.609344로 나누면 됩니다. 예를 들어 100 km/h는 약 62.14 mph입니다.',
            ],
            [
                'question' => '여기서 마하 1은 몇 속도인가요?',
                'answer' => '343 m/s이며, 이는 20 °C 건조 공기에서의 음속입니다. 실제 값은 온도와 고도에 따라 달라집니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위입니다: :value',
            'unknown_unit' => '변환할 원래 단위와 바꿀 단위를 선택하세요',
        ],
    ],

    'data-storage-converter' => [
        'name' => '데이터 저장 용량 변환기',
        'title' => '데이터 저장 용량 변환기: 바이트, KB, MB, GB, TB & GiB',
        'description' => '파일 및 디스크 용량을 비트, 바이트, 킬로바이트, 메가바이트, 기가바이트, 테라바이트와 이진 단위인 KiB, MiB, GiB, TiB 사이에서 변환합니다.',
        'faq' => [
            [
                'question' => '왜 1 TB 드라이브가 약 931 GB로 표시되나요?',
                'answer' => '드라이브 제조사는 10진수 단위(1 TB = 10¹² 바이트)를 사용하고, 많은 시스템은 이진 단위(1 TiB = 2⁴⁰ 바이트)로 표시합니다. 1 TB는 약 0.909 TiB이며, 이것이 "931 GB"로 표시됩니다.',
            ],
            [
                'question' => '소문자 b와 대문자 B의 차이는 무엇인가요?',
                'answer' => '소문자 b는 비트이고 대문자 B는 바이트이며, 1바이트는 8비트입니다. 네트워크 속도는 보통 비트 단위로 표시합니다.',
            ],
        ],
        'labels' => [
            'invalid' => '숫자가 아닙니다: :value',
            'invalid_unit' => '알 수 없는 단위입니다: :value',
            'unknown_unit' => '변환할 원래 단위와 바꿀 단위를 선택하세요',
        ],
    ],

    'currency-converter' => [
        'name' => '환율 계산기',
        'title' => '환율 계산기: USD, EUR, GBP, JPY, VND 등 60개 통화',
        'description' => '미국 달러, 유로, 파운드, 엔, 베트남 동 등 60개 통화를 매일 업데이트되는 환율로 환산합니다.',
        'faq' => [
            [
                'question' => '환율은 얼마나 자주 업데이트되나요?',
                'answer' => '하루에 한 번입니다. 살 때와 팔 때 가격의 중간인 매매기준율이므로 은행이나 카드에서는 약간 다른 환율이 적용될 수 있습니다.',
            ],
            [
                'question' => '환산 결과를 공유할 수 있나요?',
                'answer' => '네. 페이지 주소에 금액과 통화가 저장되므로 북마크하거나 링크를 보낼 수 있습니다.',
            ],
        ],
        'labels' => [
            'amount' => '금액',
            'rate_updated' => '매매기준율 · :date 업데이트',
            'common_amounts' => '자주 쓰는 금액',
            'other_currencies' => '다른 통화로',
            'invalid' => '금액이 아닙니다: :value',
            'rates_unavailable' => '환율을 불러오지 못했습니다. 연결을 확인하고 다시 시도하세요.',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy 수수료 계산기',
        'title' => 'Etsy 수수료 계산기 - Etsy 수수료, 수익 및 손익분기 가격',
        'description' => 'Etsy 등록 수수료, 거래 수수료, 결제 처리 수수료, Offsite Ads 수수료를 계산하고 판매마다 수익과 마진을 확인하세요.',
        'faq' => [
            [
                'question' => 'Etsy는 판매 건당 어떤 수수료를 부과하나요?',
                'answer' => '등록 수수료 $0.20, 상품 가격과 배송비를 합한 금액에 대한 거래 수수료 6.5%, 그리고 결제 처리 수수료(미국 기준 3% + $0.25)가 부과됩니다. 광고를 통해 판매가 이루어지면 Offsite Ads 수수료 12% 또는 15%가 추가됩니다.',
            ],
            [
                'question' => '비용에는 무엇을 입력해야 하나요?',
                'answer' => '상품에 들어가는 모든 비용을 입력하세요. 재료비, 포장비, 직접 부담하는 배송비 등이 해당됩니다. 해당하지 않으면 배송비나 비용을 0으로 두세요.',
            ],
            [
                'question' => '손익분기 가격이란 무엇인가요?',
                'answer' => '판매 금액으로 모든 Etsy 수수료와 내 비용을 충당할 수 있는 가장 낮은 상품 가격입니다. 이때 수익은 0입니다.',
            ],
            [
                'question' => '수수료가 항상 정확한가요?',
                'answer' => 'Etsy가 공개한 표준 요율을 따릅니다. 일부 국가에서는 규제 운영 수수료나 환전 수수료가 추가되며 판매세는 포함되지 않으므로, 최종 금액은 Etsy 결제 계정에서 확인하세요.',
            ],
        ],
        'fields' => [
            'price' => '상품 가격',
            'shipping' => '청구한 배송비',
            'costs' => '내 비용',
        ],
        'labels' => [
            'order_total' => '주문 총액',
            'total_fees' => '총 수수료',
            'of_order' => '주문 금액의 :percent',
            'costs' => '내 비용',
            'profit' => '수익',
            'margin' => '마진',
            'break_even' => '손익분기 가격',
            'break_even_hint' => '손실이 없는 최저 가격',
            'listing_fee' => '등록 수수료',
            'transaction_fee' => '거래 수수료',
            'processing_fee' => '결제 처리 수수료',
            'offsite_ads_fee' => 'Offsite Ads',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify 수수료 계산기',
        'title' => 'Shopify 수수료 계산기 - 주문별 거래 수수료 및 수익',
        'description' => 'Basic, Grow, Advanced 요금제의 Shopify Payments 카드 수수료와 제3자 거래 수수료를 계산하고 주문별 수익을 확인하세요.',
        'faq' => [
            [
                'question' => 'Shopify는 판매당 수수료를 얼마나 가져가나요?',
                'answer' => '미국에서 Shopify Payments를 사용하면 온라인 카드 결제 수수료는 Basic 2.9% + $0.30, Grow 2.7% + $0.30, Advanced 2.5% + $0.30입니다.',
            ],
            [
                'question' => '제3자 거래 수수료란 무엇인가요?',
                'answer' => 'PayPal 같은 다른 결제 대행사를 사용하면 해당 업체의 자체 수수료와 별도로 Shopify가 Basic 2%, Grow 1%, Advanced 0.6%를 부과합니다.',
            ],
            [
                'question' => '월 요금제 가격이 포함되나요?',
                'answer' => '아니요. 이 계산기는 각 주문의 수수료를 보여줍니다. 월 요금제 가격을 주문 수로 나누면 주문당 요금제 비용을 알 수 있습니다.',
            ],
        ],
        'fields' => [
            'price' => '상품 가격',
            'shipping' => '청구한 배송비',
            'costs' => '내 비용',
        ],
        'labels' => [
            'order_total' => '주문 총액',
            'total_fees' => '총 수수료',
            'of_order' => '주문 금액의 :percent',
            'costs' => '내 비용',
            'profit' => '수익',
            'margin' => '마진율',
            'break_even' => '손익분기 가격',
            'break_even_hint' => '손실이 없는 최저 가격',
            'card_fee' => '카드 수수료',
            'third_party_fee' => '제3자 수수료',
            'paypal_fee' => 'PayPal 수수료',
            'gateway_note' => '결제 대행사(PG)의 자체 수수료는 포함되어 있지 않습니다.',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay 수수료 계산기',
        'title' => 'eBay 수수료 계산기 - 최종 판매 수수료 및 수익',
        'description' => 'eBay 최종 판매 수수료, 주문당 수수료, 프로모션 리스팅 비용을 계산하고 수익과 손익분기 가격을 확인하세요.',
        'faq' => [
            [
                'question' => 'eBay 최종 판매 수수료는 얼마인가요?',
                'answer' => '미국의 대부분 카테고리는 구매자가 지불한 총액의 13.6%이며, $7,500까지 적용되고 그 초과분에는 2.35%가 적용됩니다. 일부 카테고리는 다른 요율을 사용하므로 요율을 변경할 수 있습니다.',
            ],
            [
                'question' => '주문당 수수료란 무엇인가요?',
                'answer' => '$10 이하 주문은 $0.30, 그보다 큰 주문은 $0.40입니다.',
            ],
            [
                'question' => '프로모션 리스팅은 어떻게 계산되나요?',
                'answer' => '광고 요율을 입력하세요. 계산기는 프로모션 판매가 청구되는 방식대로 주문 총액에 이 요율을 적용합니다.',
            ],
            [
                'question' => '판매세가 포함되나요?',
                'answer' => '아니요. eBay는 징수한 판매세에도 최종 판매 수수료를 부과하므로 실제 수수료는 약간 더 높을 수 있습니다.',
            ],
        ],
        'fields' => [
            'price' => '상품 가격',
            'shipping' => '청구한 배송비',
            'costs' => '내 비용',
        ],
        'labels' => [
            'order_total' => '주문 총액',
            'total_fees' => '총 수수료',
            'of_order' => '주문 금액의 :percent',
            'costs' => '내 비용',
            'profit' => '수익',
            'margin' => '마진율',
            'break_even' => '손익분기 가격',
            'break_even_hint' => '손실이 없는 최저 가격',
            'final_value_fee' => '최종 판매 수수료',
            'per_order_fee' => '주문당 수수료',
            'promoted_fee' => '프로모션 리스팅',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal 수수료 계산기',
        'title' => 'PayPal 수수료 계산기 - 수수료 및 청구 금액',
        'description' => 'PayPal이 결제에서 가져가는 금액, 또는 수수료를 제하고 정확한 금액을 받으려면 얼마를 청구해야 하는지 확인하세요.',
        'faq' => [
            [
                'question' => 'PayPal 수수료는 얼마인가요?',
                'answer' => '미국에서 PayPal 체크아웃 결제는 3.49% + $0.49, 카드 결제는 2.99% + $0.49, 상품 및 서비스 결제는 2.99%입니다. 해외 결제는 1.5%가 추가됩니다.',
            ],
            [
                'question' => '정확한 금액을 받으려면 어떻게 해야 하나요?',
                'answer' => '"요청할 금액"을 선택하고 받고 싶은 금액을 입력하세요. 수수료를 뺀 후 그 금액을 받으려면 얼마를 청구해야 하는지 계산기가 찾아 줍니다.',
            ],
            [
                'question' => '어떤 결제 유형을 선택해야 하나요?',
                'answer' => 'PayPal Checkout은 웹사이트의 PayPal 버튼으로 받는 결제, 카드 결제는 PayPal을 통해 카드로 결제된 금액, 상품 및 서비스는 PayPal 계정에서 나에게 보낸 결제에 해당합니다.',
            ],
        ],
        'fields' => [
            'amount' => '결제 금액',
            'target' => '받고 싶은 금액',
        ],
        'labels' => [
            'payment' => '결제',
            'fee' => 'PayPal 수수료',
            'you_receive' => '수령액',
            'request' => '요청할 금액',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => '이익률 계산기',
        'title' => '이익률 계산기 - 마진율, 마크업 및 판매가',
        'description' => '원가와 판매가로 이익, 마진율, 마크업을 계산하거나 목표 마진율 또는 마크업에 맞는 판매가를 구해 보세요.',
        'faq' => [
            [
                'question' => '마진율과 마크업의 차이는 무엇인가요?',
                'answer' => '마진율은 판매가에서 이익이 차지하는 비율이고, 마크업은 원가에서 이익이 차지하는 비율입니다. 원가 $40인 상품을 $100에 판매하면 마진율은 60%, 마크업은 150%입니다.',
            ],
            [
                'question' => '목표 마진율에 맞는 판매가는 어떻게 구하나요?',
                'answer' => '"마진율로 판매가 계산"을 선택하고 원가와 원하는 마진율을 입력하세요. 판매가는 원가 ÷ (1 − 마진율)입니다.',
            ],
            [
                'question' => '마진율은 왜 100%가 될 수 없나요?',
                'answer' => '마진율 100%는 상품 원가가 0이라는 뜻이므로, 실제 원가로는 어떤 판매가로도 도달할 수 없습니다.',
            ],
        ],
        'fields' => [
            'cost' => '원가',
            'price' => '판매가',
            'margin' => '목표 마진율',
            'markup' => '목표 마크업',
        ],
        'labels' => [
            'margin_too_high' => '마진율은 100% 미만이어야 합니다',
            'cost' => '원가',
            'price' => '판매가',
            'profit' => '이익',
            'margin' => '마진율',
            'markup' => '마크업',
        ],
    ],

    'loan-calculator' => [
        'name' => '대출 계산기',
        'title' => '대출 계산기 - 월 상환액, 이자, 상환 기간',
        'description' => '대출의 월 상환액, 총이자, 총 비용을 계산하고 추가 상환으로 기간이 얼마나 단축되는지 확인하세요.',
        'faq' => [
            [
                'question' => '월 상환액은 어떻게 계산하나요?',
                'answer' => '표준 원리금균등상환 공식을 사용합니다: 상환액 = P × r ÷ (1 − (1 + r)^−n). P는 대출 금액, r은 월 이율(연 이율 ÷ 12), n은 개월 수입니다.',
            ],
            [
                'question' => '매달 추가 상환을 하면 어떻게 되나요?',
                'answer' => '추가로 낸 금액은 모두 원금에 바로 반영되어 매달 쌓이는 이자가 줄어듭니다. 대출이 더 빨리 끝나고 총 비용도 줄어듭니다.',
            ],
            [
                'question' => '수수료, 보험, 세금도 포함되나요?',
                'answer' => '아니요. 고정 금리 기준의 원금과 이자만 계산합니다. 대출 수수료, 보험료, 재산세 등은 따로 더해 주세요.',
            ],
            [
                'question' => '이자율이 0%이면 어떻게 되나요?',
                'answer' => '대출 금액을 개월 수로 나눈 금액이 월 상환액이 되며, 이자는 부과되지 않습니다.',
            ],
        ],
        'fields' => [
            'amount' => '대출 금액',
            'rate' => '연 이자율',
            'term_years' => '대출 기간(년)',
            'term_months' => '대출 기간(개월)',
            'extra' => '월 추가 상환액',
        ],
        'labels' => [
            'term_required' => '대출 기간을 1개월 이상으로 입력하세요',
            'term_too_long' => '대출 기간은 최대 100년까지 가능합니다',
            'monthly_payment' => '월 상환액',
            'includes_extra' => '추가 상환 :amount 포함',
            'total_interest' => '총이자',
            'of_total' => '총 상환액의 :percent',
            'interest_saved' => '이자 :amount 절감',
            'total_paid' => '총 상환액',
            'payoff_time' => '상환 기간',
            'payments' => '월 상환 :count회',
            'time_saved' => ':time 단축',
            'principal' => '대출 원금',
            'interest' => '이자',
            'note' => '고정 금리, 월 상환, 수수료 없음을 가정합니다.',
        ],
    ],

    'mortgage-calculator' => [
        'name' => '주택담보대출 계산기',
        'title' => '주택담보대출 계산기 - 세금·보험 포함 월 상환액',
        'description' => '주택 가격, 계약금, 금리, 기간으로 재산세, 보험료, 관리비(HOA)를 포함한 월 주택담보대출 상환액을 계산하세요.',
        'faq' => [
            [
                'question' => '월 상환액에는 무엇이 포함되나요?',
                'answer' => '대출 원리금에 연간 재산세와 주택 보험료의 12분의 1, 그리고 월 HOA 관리비가 더해집니다.',
            ],
            [
                'question' => '계약금은 얼마나 필요한가요?',
                'answer' => '대출 기관과 대출 종류에 따라 다릅니다. 보통 민간 모기지 보험(PMI)을 피할 수 있는 20%가 흔하지만, 더 적은 금액을 받는 대출도 많습니다.',
            ],
            [
                'question' => 'PMI도 포함되나요?',
                'answer' => '아니요. 계약금이 20% 미만이면 대출 기관이 PMI를 추가할 수 있습니다. 포함하려면 연간 PMI 비용을 주택 보험료 입력란에 더해 주세요.',
            ],
            [
                'question' => '변동금리 대출에도 사용할 수 있나요?',
                'answer' => '전 기간 동안 고정 금리를 가정합니다. 변동 금리 대출의 경우 현재 금리 기준의 상환액만 표시합니다.',
            ],
        ],
        'fields' => [
            'price' => '주택 가격',
            'down_payment' => '계약금',
            'rate' => '연 이자율',
            'term_years' => '대출 기간(년)',
            'property_tax' => '연간 재산세',
            'insurance' => '연간 주택 보험료',
            'hoa' => '월 관리비(HOA)',
        ],
        'labels' => [
            'down_payment_too_high' => '계약금은 최대 100%까지 입력할 수 있습니다',
            'term_required' => '대출 기간을 1년 이상으로 입력하세요',
            'monthly_payment' => '월 상환액',
            'principal_interest' => '원금 및 이자',
            'of_payment' => '상환액의 :percent',
            'loan_amount' => '대출 금액',
            'down_payment_amount' => '계약금 :amount',
            'total_interest' => '총 이자',
            'over_term' => '총 :count회 월 상환',
            'property_tax' => '재산세',
            'insurance' => '주택 보험료',
            'hoa' => '관리비(HOA)',
            'taxes_fees' => '세금, 보험료 및 관리비',
            'note' => '고정 금리를 가정합니다. 모기지 보험(PMI)과 종결 비용은 포함되지 않습니다.',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => '복리 계산기',
        'title' => '복리 계산기 - 저축 및 투자 수익 계산',
        'description' => '초기 금액과 월 납입금이 연, 분기, 월 또는 일 단위 복리로 얼마나 불어나는지 확인해 보세요.',
        'faq' => [
            [
                'question' => '복리란 무엇인가요?',
                'answer' => '이자가 원금에 더해진 뒤 그 이자에도 다시 이자가 붙는 방식입니다. 시간이 지날수록 이자에 붙는 이자가 납입금보다 더 빠르게 늘어납니다.',
            ],
            [
                'question' => '복리 주기를 바꾸면 무엇이 달라지나요?',
                'answer' => '이자가 원금에 더해지는 빈도입니다. 더 자주 더해질수록 같은 이율에서도 수익이 늘어납니다. 연 7% 월복리는 실효 연이율이 7.23%입니다.',
            ],
            [
                'question' => '납입금은 언제 추가되나요?',
                'answer' => '매월 말에 추가됩니다. 각 납입금에는 남은 개월 수만큼 이자가 붙습니다.',
            ],
            [
                'question' => '세금이나 물가 상승률도 반영되나요?',
                'answer' => '아니요. 결과는 세금, 수수료, 물가 상승률을 반영하기 전의 잔액입니다.',
            ],
        ],
        'fields' => [
            'principal' => '초기 금액',
            'contribution' => '월 납입금',
            'rate' => '연 이자율',
            'years' => '기간(년)',
        ],
        'labels' => [
            'years_too_long' => '최대 100년까지 입력하세요',
            'final_balance' => '최종 잔액',
            'interest_earned' => '발생 이자',
            'of_balance' => '최종 잔액의 :percent',
            'total_contributions' => '총 납입금',
            'effective_rate' => '실효 연이율',
            'effective_rate_hint' => '복리를 반영한 이율',
            'principal' => '초기 금액',
            'contributions' => '월 납입금',
            'interest' => '이자',
            'note' => '납입금은 매월 말에 추가됩니다. 세금, 수수료, 물가 상승률은 포함되지 않습니다.',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => '저축 목표 계산기',
        'title' => '저축 목표 계산기 - 매달 얼마를 저축해야 할까',
        'description' => '현재 저축액과 그 이자를 고려해, 기한까지 저축 목표를 달성하려면 매달 얼마를 저축해야 하는지 계산해 보세요.',
        'faq' => [
            [
                'question' => '월 저축액은 어떻게 계산하나요?',
                'answer' => '현재 저축액은 기한까지 이자와 함께 불어납니다. 계산기는 이 월 저축액에 붙는 이자까지 포함해 나머지 목표 금액을 채울 수 있는 매월 동일한 저축액을 구합니다.',
            ],
            [
                'question' => '이자가 없으면 어떻게 하나요?',
                'answer' => '0%를 입력하세요. 그러면 월 저축액은 아직 필요한 금액을 개월 수로 나눈 값이 됩니다.',
            ],
            [
                'question' => '월 저축액이 왜 0인가요?',
                'answer' => '현재 저축액이 이자만으로도 목표에 도달하므로 추가 저축이 필요하지 않습니다.',
            ],
        ],
        'fields' => [
            'goal' => '저축 목표액',
            'current' => '현재 저축액',
            'rate' => '연이율',
            'years' => '목표 달성 기간(년)',
        ],
        'labels' => [
            'years_required' => '1년 이상 입력하세요',
            'years_too_long' => '100년 이하로 입력하세요',
            'monthly_deposit' => '월 저축액',
            'for_months' => '총 :count개월 동안',
            'total_deposits' => '총 저축액',
            'interest_earned' => '발생 이자',
            'final_balance' => '최종 잔액',
            'reached_without_deposits' => '현재 저축액만으로 목표에 도달합니다',
            'current' => '현재 저축액',
            'deposits' => '월 저축액',
            'interest' => '이자',
            'note' => '이자는 매월 복리로 계산되며, 저축은 매월 말에 이루어집니다.',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI 계산기',
        'title' => 'ROI 계산기 - 투자수익률 및 연환산 ROI',
        'description' => '투자 금액, 회수 금액, 보유 기간으로 투자수익률, 손익, 연환산 ROI를 계산해 보세요.',
        'faq' => [
            [
                'question' => 'ROI는 어떻게 계산하나요?',
                'answer' => 'ROI = (회수 금액 − 투자 금액) ÷ 투자 금액. 10,000을 투자해 15,000을 회수했다면 ROI는 50%입니다.',
            ],
            [
                'question' => '연환산 ROI란 무엇인가요?',
                'answer' => '같은 결과를 내는 연간 성장률로, CAGR이라고도 합니다: (회수 금액 ÷ 투자 금액)^(1 ÷ 년수) − 1. 보유 기간이 다른 투자끼리 비교할 수 있습니다.',
            ],
            [
                'question' => 'ROI가 마이너스가 될 수도 있나요?',
                'answer' => '네. 회수한 금액이 투자한 금액보다 적으면 ROI는 마이너스가 되며, 손실을 본 비율을 보여 줍니다.',
            ],
        ],
        'fields' => [
            'invested' => '투자 금액',
            'returned' => '회수 금액',
            'years' => '보유 기간(년)',
        ],
        'labels' => [
            'invested_required' => '투자 금액을 입력하세요',
            'roi' => 'ROI',
            'gain' => '수익',
            'annualized_roi' => '연환산 ROI',
            'annualized_hint' => '보유 기간(년)을 입력하면 확인할 수 있습니다',
            'multiple' => '투자 배수',
            'returned' => '회수 금액',
            'invested' => '투자 금액',
        ],
    ],

    'virtual-piano' => [
        'name' => '가상 피아노',
        'title' => '가상 피아노 - 키보드로 온라인 피아노 연주하기',
        'description' => '마우스, 터치, 컴퓨터 키보드 또는 MIDI 키보드로 브라우저에서 피아노를 연주하고, 연주하는 모든 음과 코드의 이름을 확인해 보세요.',
        'faq' => [
            [
                'question' => '피아노 연주에는 컴퓨터의 어떤 키를 사용하나요?',
                'answer' => 'A, S, D, F, G, H, J, K, L, ; 키는 흰 건반, W, E, T, Y, U, O, P 키는 검은 건반을 연주합니다. Z와 X 키는 옥타브를 한 단계 내리거나 올립니다.',
            ],
            [
                'question' => '컴퓨터 키보드에서 일부 코드는 왜 소리가 나지 않나요?',
                'answer' => '많은 컴퓨터 키보드는 세 개 이상의 키를 특정 조합으로 동시에 누르면 인식하지 못합니다. 터치나 MIDI 키보드에는 이런 제한이 없습니다.',
            ],
            [
                'question' => '실제 디지털 피아노를 연결할 수 있나요?',
                'answer' => '네, USB 또는 Bluetooth MIDI를 지원하는 디지털 피아노이고 브라우저가 Web MIDI를 지원하면 연결할 수 있습니다. Chrome, Edge, Firefox는 지원합니다. 브라우저가 지원하지 않으면 연결 버튼은 표시되지 않습니다.',
            ],
        ],
        'labels' => [
            'keyboard' => '피아노 건반',
            'playing' => '현재 연주 중',
            'octave' => '컴퓨터 키 시작 옥타브',
            'octave_down' => '한 옥타브 내리기',
            'octave_up' => '한 옥타브 올리기',
            'connect_midi' => 'MIDI 키보드 연결',
            'midi_connected' => '연결됨: :name',
            'midi_none' => 'MIDI 키보드를 찾을 수 없습니다. 키보드를 꽂으면 자동으로 연결됩니다.',
            'midi_denied' => '브라우저가 MIDI 접근을 차단했습니다. 사이트 설정에서 허용한 후 다시 시도해 주세요.',
        ],
    ],

    'piano-chord-finder' => [
        'name' => '피아노 코드 찾기',
        'title' => '피아노 코드 찾기 - 코드, 구성음, 전회',
        'description' => '어떤 코드든 피아노의 어떤 건반으로 이루어지는지 확인해 보세요. 근음, 코드 종류, 전회를 선택하면 구성음, 코드 기호, 소리를 알려 드립니다.',
        'faq' => [
            [
                'question' => '전회란 무엇인가요?',
                'answer' => '같은 코드이지만 맨 아래에 오는 음이 다른 형태입니다. C 메이저는 기본 위치에서 C–E–G, 제1전회에서 E–G–C, 제2전회에서 G–C–E입니다.',
            ],
            [
                'question' => 'C/E에서 슬래시는 무슨 뜻인가요?',
                'answer' => '슬래시 뒤의 글자는 가장 낮은 음입니다. C/E는 E가 맨 아래에 오는 C 메이저 코드로, 제1전회입니다.',
            ],
            [
                'question' => '같은 검은 건반이 어떤 코드에서는 D♭이고 다른 코드에서는 C♯인 이유는 무엇인가요?',
                'answer' => '같은 건반입니다. 코드의 각 구성음이 저마다 다른 알파벳을 쓰기 때문에 코드에 따라 이름이 달라집니다. 이 도구는 샵과 플랫이 가장 적게 필요한 근음 이름을 고릅니다.',
            ],
        ],
        'labels' => [
            'keyboard' => '피아노 건반',
            'inversion_missing' => '이 코드에는 제3전회가 없어 제2전회를 표시합니다.',
            'play_chord' => '코드 연주',
            'play_notes' => '한 음씩 연주',
        ],
    ],

    'piano-scale-finder' => [
        'name' => '피아노 스케일 찾기',
        'title' => '피아노 스케일 찾기 - 음계, 구성음, 운지법',
        'description' => '메이저, 마이너, 펜타토닉, 블루스, 모드 스케일의 건반, 음, 손가락 번호를 피아노에서 확인하고 연주 소리도 들어 보세요.',
        'faq' => [
            [
                'question' => '손가락 번호는 무엇을 뜻하나요?',
                'answer' => '양손 모두 엄지부터 셉니다. 1은 엄지, 2는 검지, 3은 중지, 4는 약지, 5는 새끼손가락입니다.',
            ],
            [
                'question' => '이 운지법만 정답인가요?',
                'answer' => '아니요. 한 옥타브를 올라갈 때 널리 가르치는 운지법입니다. 내려올 때는 반대로 연주하세요. 일부 음계는 선생님이나 교재마다 다르며, 더 길게 연주하면 맨 위 음의 손가락이 바뀝니다.',
            ],
            [
                'question' => '마이너 스케일의 차이점은 무엇인가요?',
                'answer' => '자연 단음계는 조표의 음을 그대로 사용합니다. 화성 단음계는 7음을 올립니다. 가락 단음계는 6음과 7음을 올리며, 전통적으로 올라갈 때는 그렇게, 내려올 때는 자연 단음계로 연주합니다. 여기서는 오르내릴 때 똑같이 연주합니다.',
            ],
        ],
        'labels' => [
            'keyboard' => '피아노 건반',
            'notes' => '음표',
            'degrees' => '음계 degree(도수)',
            'finger_numbers' => '1번은 엄지, 5번은 새끼손가락입니다.',
            'no_fingering' => '운지법은 장음계, 자연 단음계, 화성 단음계에서 표시됩니다.',
            'play_scale' => '음계 재생',
        ],
    ],

    'piano-note-trainer' => [
        'name' => '피아노 음표 트레이너',
        'title' => '피아노 음표 트레이너 - 악보 읽기 연습',
        'description' => '피아노 음표를 읽는 법을 배워 보세요. 높은음자리표나 낮은음자리표 보표에 나온 음표의 건반을 누르고 정확도와 연속 정답 기록을 확인하세요.',
        'faq' => [
            [
                'question' => '점수는 어떻게 계산하나요?',
                'answer' => '각 음표에 대한 첫 번째 시도만 점수에 반영됩니다. 힌트를 사용하면 오답으로 처리되며, 음표를 건너뛰면 점수에는 영향이 없습니다.',
            ],
            [
                'question' => '옥타브도 중요한가요?',
                'answer' => '네. 보표의 각 위치는 정확히 하나의 건반에 해당하므로, 음 이름이 같아도 다른 옥타브를 누르면 오답입니다. 건반에는 모든 C에 이름이 표시되어 있어 위치를 찾는 데 도움이 됩니다.',
            ],
            [
                'question' => '제 피아노로 답할 수 있나요?',
                'answer' => '네. Chrome, Edge, Firefox처럼 MIDI를 지원하는 브라우저에서 디지털 피아노를 MIDI로 연결하면 됩니다.',
            ],
        ],
        'labels' => [
            'keyboard' => '피아노 건반',
            'staff' => '읽을 음표가 하나 있는 보표',
            'prompt' => '이 음표는 어느 건반일까요?',
            'correct_answer' => '정답입니다. :note입니다',
            'wrong_answer' => '누른 건반은 :note입니다. 다시 시도해 보세요.',
            'score' => '첫 시도',
            'accuracy' => '정확도',
            'streak' => '연속 정답',
            'best_streak' => '최고 연속 정답',
            'hint' => '건반 표시',
            'skip' => '건너뛰기',
            'reset' => '처음부터 다시 시작',
            'connect_midi' => 'MIDI 키보드 연결',
            'midi_connected' => '연결됨: :name',
            'midi_none' => 'MIDI 키보드를 찾을 수 없습니다. 키보드를 연결하면 자동으로 연결됩니다.',
            'midi_denied' => '브라우저에서 MIDI 접근을 차단했습니다. 사이트 설정에서 허용한 후 다시 시도해 주세요.',
        ],
    ],

    'metronome' => [
        'name' => '메트로놈',
        'title' => '온라인 메트로놈 - 탭 템포 기능이 있는 무료 BPM 클릭',
        'description' => '30~250 BPM의 온라인 메트로놈으로 일정한 박자를 유지하세요. 첫 박 강세, 박 나누기, 탭 템포를 지원합니다.',
        'faq' => [
            [
                'question' => 'BPM은 무엇을 뜻하나요?',
                'answer' => '분당 박자 수(Beats Per Minute)입니다. 60 BPM은 1초에 한 박, 120 BPM은 1초에 두 박입니다.',
            ],
            [
                'question' => '곡의 템포는 어떻게 알 수 있나요?',
                'answer' => '박자마다 탭 버튼을 누르세요. 몇 번 누르면 메트로놈이 평균 템포를 보여 줍니다. 2초간 기다리면 처음부터 다시 측정합니다.',
            ],
            [
                'question' => '어느 속도로 연습해야 하나요?',
                'answer' => '느리게 느껴지더라도 실수 없이 연주할 수 있는 속도에서 시작하세요. 해당 구간을 연속으로 여러 번 깔끔하게 연주할 수 있게 되면 2~5 BPM씩 올리세요.',
            ],
        ],
        'labels' => [
            'tempo' => '템포',
            'slower' => '1 BPM 느리게',
            'faster' => '1 BPM 빠르게',
            'start' => '시작',
            'stop' => '정지',
            'tap' => '탭 템포',
        ],
    ],

    'percentage-calculator' => [
        'name' => '퍼센트 계산기',
        'title' => '퍼센트 계산기 - 퍼센트 구하기, 증가율, 할인율',
        'description' => '어떤 수의 몇 퍼센트인지, 한 수가 다른 수의 몇 퍼센트인지, 증감률, 할인 또는 인상 후 가격을 계산해 보세요.',
        'faq' => [
            [
                'question' => '어떤 수의 퍼센트는 어떻게 계산하나요?',
                'answer' => '그 수에 퍼센트를 곱한 뒤 100으로 나눕니다. 150의 20%는 150 × 20 ÷ 100 = 30입니다.',
            ],
            [
                'question' => '퍼센트 증가율은 어떻게 계산하나요?',
                'answer' => '새 값에서 이전 값을 빼고, 이전 값으로 나눈 뒤 100을 곱합니다. 80에서 100으로 늘었다면 (100 − 80) ÷ 80 × 100 = 25%입니다.',
            ],
            [
                'question' => '20% 증가한 뒤 20% 감소하면 왜 원래 값으로 돌아오지 않나요?',
                'answer' => '각 퍼센트의 기준이 되는 수가 다르기 때문입니다. 100에 20%를 더하면 120이고, 120의 20%는 24이므로 최종 결과는 96이 됩니다.',
            ],
        ],
        'fields' => [
            'percent' => '퍼센트',
            'number' => '숫자',
            'part' => '부분',
            'whole' => '전체',
            'from_value' => '이전 값',
            'to_value' => '새 값',
        ],
        'labels' => [
            'result' => '결과',
            'remaining' => '나머지',
            'increase' => '증가',
            'decrease' => '감소',
            'difference' => '차이',
            'added' => '더한 금액',
            'saved' => '할인 금액',
            'percent' => '퍼센트',
            'number' => '숫자',
            'part' => '부분',
            'whole' => '전체',
            'from_value' => '이전 값',
            'to_value' => '새 값',
            'formula' => '공식',
            'whole_required' => '전체 값은 0일 수 없습니다',
            'from_required' => '이전 값은 0일 수 없습니다',
        ],
    ],

    'age-calculator' => [
        'name' => '나이 계산기',
        'title' => '나이 계산기 - 년, 개월, 일 단위 정확한 나이',
        'description' => '생년월일로 년, 개월, 일 단위의 정확한 나이와 지금까지 살아온 총 일수, 다음 생일까지 남은 기간을 확인하세요.',
        'faq' => [
            [
                'question' => '나이는 어떻게 계산되나요?',
                'answer' => '생년월일 이후 만으로 채운 년수를 먼저 세고, 이어서 채운 개월 수, 남은 일수를 계산합니다. 윤년과 달마다 다른 일수도 반영됩니다.',
            ],
            [
                'question' => '다른 날짜 기준의 나이도 알 수 있나요?',
                'answer' => '네. 두 번째 날짜를 생년월일 이후의 원하는 날짜(과거든 미래든)로 바꾸면 됩니다.',
            ],
            [
                'question' => '2월 29일에 태어났다면 어떻게 되나요?',
                'answer' => '2월 29일이 없는 해에는 이 계산기가 생일을 2월 28일로 계산합니다.',
            ],
        ],
        'fields' => [
            'birth_date' => '생년월일',
            'on_date' => '기준 날짜의 나이',
        ],
        'labels' => [
            'age' => '나이',
            'next_birthday' => '다음 생일까지 남은 시간',
            'born_on' => '태어난 날',
            'total_months' => '총 개월 수',
            'total_weeks' => '총 주 수',
            'total_days' => '총 일 수',
            'total_hours' => '총 시간 수',
            'next_age' => '다음 생일의 나이',
            'date_required' => '두 날짜를 모두 입력하세요',
            'birth_after' => '생년월일은 다른 날짜보다 이전이어야 합니다',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI 계산기',
        'title' => 'BMI 계산기 - kg 또는 lb로 체질량지수 계산',
        'description' => '키와 몸무게로 체질량지수(BMI)를 계산하고, 비만도 구분과 내 키에 맞는 건강 체중 범위를 확인하세요.',
        'faq' => [
            [
                'question' => 'BMI는 어떻게 계산하나요?',
                'answer' => 'BMI는 체중(kg)을 키(m)의 제곱으로 나눈 값입니다. 65kg, 1.70m라면 65 ÷ (1.70 × 1.70) = 22.5입니다.',
            ],
            [
                'question' => '어떤 분류 기준을 선택해야 하나요?',
                'answer' => 'WHO 기준은 국제적으로 사용됩니다. 아시아·태평양 기준은 많은 아시아 인구에서 더 낮은 BMI에서도 건강 위험이 나타나기 때문에 과체중을 23, 비만을 25부터로 봅니다.',
            ],
            [
                'question' => 'BMI는 모든 사람에게 정확한가요?',
                'answer' => '아니요. 근육과 지방을 구분하지 못하므로 운동선수나 고령자에게는 실제와 다를 수 있습니다. 임신 중에는 사용하지 않으며, 어린이는 나이와 성별에 맞는 성장 도표가 필요합니다. 정확한 건강 평가는 의사에게 받으세요.',
            ],
        ],
        'fields' => [
            'height_cm' => '키 (cm)',
            'weight_kg' => '몸무게 (kg)',
            'height_ft' => '키 (피트)',
            'height_in' => '키 (인치)',
            'weight_lb' => '몸무게 (파운드)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => '건강 체중 범위',
            'for_your_height' => '내 키 기준',
            'underweight' => '저체중',
            'healthy' => '정상 체중',
            'overweight' => '과체중',
            'obese' => '비만',
            'size_required' => '키와 몸무게를 입력하세요',
            'height_unlikely' => '키를 확인하세요. 50~300cm 사이여야 합니다',
            'note' => '성인 전용입니다. BMI는 진단이 아닌 선별 지표입니다.',
        ],
    ],

    'image-cropper' => [
        'name' => '이미지 자르기',
        'title' => '이미지 자르기 온라인 - 무료 사진 크롭 도구',
        'description' => '박스를 드래그해서 JPG, PNG, WebP 이미지를 자르세요. 정사각형, 16:9, 4:5 같은 고정 비율이나 정확한 픽셀 크기도 지정할 수 있습니다. 브라우저에서 실행됩니다.',
        'faq' => [
            [
                'question' => '정확한 크기로 자르려면 어떻게 하나요?',
                'answer' => '너비와 높이를 픽셀 단위로 입력한 다음, 남기고 싶은 부분으로 상자를 드래그하세요.',
            ],
            [
                'question' => '자르면 화질이 떨어지나요?',
                'answer' => '남긴 부분은 크기가 조정되지 않습니다. PNG는 무손실로 유지되고, JPG나 WebP는 높은 품질로 다시 저장됩니다.',
            ],
            [
                'question' => '이미지가 업로드되나요?',
                'answer' => '아니요. 이미지는 브라우저에서 잘리며 기기 밖으로 나가지 않습니다.',
            ],
        ],
        'labels' => [
            'crop_area' => '자르기 영역: 드래그하거나 화살표 키로 이동하세요',
            'unsupported' => '브라우저에서 이 이미지를 열 수 없습니다. PNG, JPG, GIF 또는 WebP 파일을 사용해 보세요',
            'original_size' => '원본 :size',
        ],
    ],

    'password-generator' => [
        'name' => '비밀번호 생성기',
        'title' => '강력한 비밀번호 생성기 - 무작위 및 안전',
        'description' => '강력한 무작위 비밀번호를 생성합니다. 길이와 대문자, 소문자, 숫자, 기호 사용 여부를 선택하세요. 브라우저에서 생성됩니다.',
        'faq' => [
            [
                'question' => '비밀번호는 몇 자 이상이어야 하나요?',
                'answer' => '최소 12자 이상, 중요한 계정은 16자 이상을 사용하세요. 기호를 더하는 것보다 길이를 늘리는 편이 더 안전합니다.',
            ],
            [
                'question' => '이 비밀번호를 사용해도 안전한가요?',
                'answer' => '네. 브라우저의 암호화용 난수 생성기로 만들어지며 전송되거나 저장되지 않습니다. 사용할 비밀번호는 비밀번호 관리자에 저장하세요.',
            ],
            [
                'question' => '헷갈리는 문자란 무엇인가요?',
                'answer' => '혼동하기 쉬운 문자입니다. I, l, 1과 O, o, 0 등이 있습니다. 비밀번호를 직접 읽거나 입력해야 한다면 제외하세요.',
            ],
        ],
        'labels' => [
            'choose_characters' => '문자 종류를 하나 이상 켜세요',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum 생성기',
        'title' => 'Lorem Ipsum 생성기 - 더미 텍스트',
        'description' => '단락, 문장 또는 단어 단위로 lorem ipsum 더미 텍스트를 생성합니다. 일반 텍스트 또는 HTML 단락 태그로 출력할 수 있습니다.',
        'faq' => [
            [
                'question' => 'lorem ipsum이란 무엇인가요?',
                'answer' => '실제 글이 준비되기 전에 레이아웃을 채우는 데 쓰는 뒤섞인 라틴어입니다. 기원전 45년 키케로의 저작을 바탕으로 합니다.',
            ],
            [
                'question' => '왜 실제 글을 쓰지 않나요?',
                'answer' => '읽을 수 있는 글은 내용에 시선이 쏠립니다. 더미 텍스트를 쓰면 레이아웃, 글꼴, 간격에 집중해 판단할 수 있습니다.',
            ],
            [
                'question' => 'HTML로 받을 수 있나요?',
                'answer' => '네. HTML 태그 옵션을 켜면 각 단락이 <p> 태그로 감싸집니다.',
            ],
        ],
    ],

    'text-diff' => [
        'name' => '텍스트 비교 도구',
        'title' => '텍스트 비교 - 두 텍스트 온라인 비교',
        'description' => '두 텍스트를 비교해 추가, 삭제, 변경된 부분을 줄 단위와 단어 단위로 확인하세요. 텍스트는 브라우저 안에만 있습니다.',
        'faq' => [
            [
                'question' => '색상은 무엇을 의미하나요?',
                'answer' => '빨간 줄은 원본 텍스트에만 있는 줄이고, 초록 줄은 변경된 텍스트에만 있는 줄입니다. 줄 안에서 달라진 단어는 더 진하게 강조됩니다.',
            ],
            [
                'question' => '공백이나 대소문자를 무시할 수 있나요?',
                'answer' => '네. 공백 무시 또는 대소문자 무시를 켜면 그 부분만 다른 줄은 같은 것으로 처리됩니다.',
            ],
            [
                'question' => '복사하면 무엇을 얻나요?',
                'answer' => 'Git과 패치 도구에서 쓰는 형식인 unified diff가 복사되며, 삭제된 줄은 −, 추가된 줄은 +로 표시됩니다.',
            ],
        ],
        'labels' => [
            'placeholder_original' => '첫 번째 버전을 여기에 붙여넣으세요',
            'placeholder_changed' => '두 번째 버전을 여기에 붙여넣으세요',
            'empty' => '차이점을 보려면 텍스트 두 버전을 붙여넣으세요.',
            'identical' => '두 텍스트가 같습니다',
            'added' => '추가된 줄: :count',
            'removed' => '삭제된 줄: :count',
        ],
    ],

    'regex-tester' => [
        'name' => '정규식 테스터',
        'title' => '정규식 테스터 - 온라인 정규 표현식 테스트',
        'description' => '텍스트에 정규 표현식을 테스트해 보세요. 일치하는 모든 항목을 위치와 그룹 정보와 함께 강조 표시하고, 치환 결과도 미리 볼 수 있습니다.',
        'faq' => [
            [
                'question' => '어떤 정규식 문법을 사용하나요?',
                'answer' => '브라우저에서 실행되는 JavaScript 문법을 사용합니다. 대부분의 패턴은 PHP, Python, Java에서도 동일하게 동작하지만, lookbehind와 이름 있는 그룹처럼 일부 기능은 다를 수 있습니다.',
            ],
            [
                'question' => '치환할 때 그룹은 어떻게 사용하나요?',
                'answer' => '첫 번째 그룹은 $1, 두 번째 그룹은 $2, 이름 있는 그룹은 $<name>, 전체 일치 항목은 $&로 작성하세요.',
            ],
            [
                'question' => '패턴이 너무 오래 걸린다고 나오는 이유는 무엇인가요?',
                'answer' => '(a+)+ 같은 중첩 반복은 엔진이 엄청나게 많은 조합을 시도하게 만들 수 있습니다. 페이지가 멈추지 않도록 테스트는 2초 후에 중단됩니다.',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => '예: (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => '검색할 텍스트를 붙여넣으세요',
            'placeholder_replacement' => '예: $1',
            'hint_pattern' => '앞뒤에 슬래시 없이 입력하세요. 플래그는 위에서 설정하세요.',
            'hint_replacement' => '선택 사항입니다. 입력하면 치환 후의 텍스트를 볼 수 있습니다.',
            'empty' => '패턴을 입력하면 일치 항목이 표시됩니다.',
            'match_count' => '일치 항목: :count개',
            'replaced' => '치환 후',
            'too_slow' => '이 패턴은 너무 오래 걸립니다. 중첩 반복을 없애는 등 패턴을 단순하게 만들어 보세요.',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML, CSS & JavaScript 압축기',
        'title' => 'HTML, CSS & JS 압축기(Minifier) - 온라인 코드 용량 줄이기',
        'description' => 'HTML, CSS, JavaScript에서 주석과 불필요한 공백을 제거해 페이지를 더 빠르게 불러오세요. 코드는 브라우저에서 처리됩니다.',
        'faq' => [
            [
                'question' => '코드를 압축하면 동작이 달라지나요?',
                'answer' => '아니요. 이 도구는 브라우저가 무시하는 주석과 공백만 제거합니다. 변수 이름을 바꾸거나 코드를 다시 쓰지 않습니다.',
            ],
            [
                'question' => '압축된 코드를 다시 읽기 쉬운 코드로 되돌릴 수 있나요?',
                'answer' => '네, 코드 정리 도구(Code Beautifier)로 줄바꿈과 들여쓰기를 다시 추가할 수 있습니다. 주석은 완전히 사라지므로 원본 파일은 보관해 두세요.',
            ],
            [
                'question' => '다른 압축 도구보다 JavaScript 결과가 더 큰 이유는 무엇인가요?',
                'answer' => 'Terser 같은 빌드 도구는 변수 이름을 줄이고 표현식도 다시 작성합니다. 용량은 더 많이 줄지만, 이름에 의존하는 코드는 깨질 수 있습니다.',
            ],
        ],
        'labels' => [
            'invalid_javascript' => '이 JavaScript에 구문 오류가 있습니다',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML 포매터',
        'title' => 'YAML 포매터 & 검사기 - 온라인 들여쓰기 수정',
        'description' => '일관된 들여쓰기로 YAML을 정리하고, 오류를 검사하고, 키를 정렬하세요. 주석, 따옴표, 숫자는 작성한 그대로 유지됩니다.',
        'faq' => [
            [
                'question' => '주석은 유지되나요?',
                'answer' => '네. 주석은 해당하는 키나 값 옆에 그대로 남습니다. 빈 줄은 제거됩니다.',
            ],
            [
                'question' => '포맷하면 값이 바뀌나요?',
                'answer' => '아니요. 1.10, yes, 0o14 같은 값은 입력한 그대로 출력되며, 따옴표로 묶은 텍스트도 그대로 유지됩니다.',
            ],
            [
                'question' => 'YAML은 왜 탭을 허용하지 않나요?',
                'answer' => 'YAML 표준은 들여쓰기에 공백만 허용합니다. 탭을 모두 공백으로 바꾼 다음 다시 포맷하세요.',
            ],
        ],
        'labels' => [
            'invalid' => '잘못된 YAML',
            'comments_removed' => '이 파일에서는 주석을 유지할 수 없었습니다',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron 표현식 해석기',
        'title' => 'Cron 표현식 해석기 - 의미 & 다음 실행 시간',
        'description' => 'cron 스케줄을 붙여넣으면 각 필드의 의미와 내 시간대 기준 다음 실행 시간을 확인할 수 있습니다.',
        'faq' => [
            [
                'question' => '다섯 개의 필드는 각각 무엇을 의미하나요?',
                'answer' => '왼쪽부터 분, 시, 일, 월, 요일입니다. 별표(*)는 모든 값을 뜻합니다.',
            ],
            [
                'question' => '*/15는 무슨 뜻인가요?',
                'answer' => '가장 작은 값부터 시작해 15단위마다라는 뜻입니다. 분 필드에서는 매시 0분, 15분, 30분, 45분을 의미합니다.',
            ],
            [
                'question' => '작업이 예상하지 못한 날에 실행되는 이유는 무엇인가요?',
                'answer' => '일과 요일을 모두 지정하면 cron은 두 조건을 모두 만족할 때가 아니라 둘 중 하나만 맞아도 실행합니다.',
            ],
        ],
        'labels' => [
            'minute' => '분',
            'hour' => '시',
            'day' => '일',
            'month' => '월',
            'weekday' => '요일',
            'every_minute' => '매분',
            'every_hour' => '매시간',
            'every_day' => '매일',
            'every_month' => '매월',
            'every_weekday' => '매일(모든 요일)',
            'either_day' => '날짜(일)와 요일 중 하나라도 일치하면 실행됩니다.',
            'next_runs' => '다음 실행 시각',
            'never' => '해당 날짜가 존재하지 않기 때문에 이 스케줄은 실행되지 않습니다.',
            'five_fields' => 'cron 스케줄에는 5개의 필드가 필요합니다: ":line"',
            'seconds_field' => '초 필드가 있는 스케줄로 보입니다. 첫 번째 필드를 지우고 5개의 필드로 입력하세요: ":line"',
            'invalid_field' => ':field: ":value"은(는) 올바르지 않습니다',
        ],
    ],

    'html-entities' => [
        'name' => 'HTML 엔티티 인코더 & 디코더',
        'title' => 'HTML 엔티티 인코더 & 디코더 - HTML 이스케이프 온라인',
        'description' => '<, >, & 같은 문자를 HTML 엔티티로 변환해 텍스트로 표시하거나, 엔티티를 일반 문자로 되돌립니다.',
        'faq' => [
            [
                'question' => 'HTML 인코딩은 언제 필요한가요?',
                'answer' => '페이지에 코드나 특수 문자를 텍스트로 보여주고 싶을 때 필요합니다. 인코딩하지 않으면 브라우저가 <b>를 그대로 보여주지 않고 태그로 해석합니다.',
            ],
            [
                'question' => '항상 인코딩되는 문자는 무엇인가요?',
                'answer' => 'HTML에서 의미가 있는 다섯 가지 문자인 &, <, >, " 및 \'입니다. 악센트 문자, 기호, 이모지도 인코딩하려면 옵션을 켜세요.',
            ],
            [
                'question' => '인코딩하면 사용자 입력이 안전해지나요?',
                'answer' => '태그 사이의 텍스트와 따옴표로 감싼 속성에서는 안전합니다. 스크립트, 스타일, 링크 안에서는 충분하지 않으니 해당 위치에는 사용 중인 프레임워크의 이스케이프 기능을 사용하세요.',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => '중복 줄 제거',
        'title' => '중복 줄 제거 온라인 - 목록 정리',
        'description' => '목록에서 반복되는 줄을 삭제하고 각 줄의 첫 번째만 원래 순서대로 남깁니다. 이메일, 키워드, 로그 정리에 유용합니다.',
        'faq' => [
            [
                'question' => '어떤 줄이 남나요?',
                'answer' => '첫 번째 줄이 남습니다. 나머지 줄의 순서는 그대로 유지됩니다.',
            ],
            [
                'question' => '똑같아 보이는 두 줄이 모두 남는 이유는 무엇인가요?',
                'answer' => '대소문자나 공백이 다를 수 있습니다. 대소문자 무시와 줄 공백 제거를 켜면 같은 줄로 처리됩니다.',
            ],
            [
                'question' => '크기 제한이 있나요?',
                'answer' => '정해진 제한은 없습니다. 모든 작업이 브라우저에서 실행되므로 대부분의 컴퓨터에서 수십만 줄의 목록도 처리할 수 있습니다.',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => '줄 정렬',
        'title' => '줄 정렬 온라인 - 가나다순, 길이순, 무작위',
        'description' => '목록을 가나다순(알파벳순)으로 정렬하거나, 순서를 뒤집거나, 줄 길이순으로 정렬하거나, 무작위로 섞습니다.',
        'faq' => [
            [
                'question' => '숫자는 어떻게 정렬되나요?',
                'answer' => '숫자를 값으로 정렬을 켜면 "item 2"가 "item 10"보다 앞에 옵니다. 끄면 숫자를 한 자리씩 비교합니다.',
            ],
            [
                'question' => '악센트가 있는 문자는 어떻게 정렬되나요?',
                'answer' => '이 사이트를 보고 있는 언어의 알파벳 순서를 따르므로 é나 ñ 같은 문자도 해당 언어 사용자가 기대하는 위치에 놓입니다.',
            ],
            [
                'question' => '목록을 여러 번 섞을 수 있나요?',
                'answer' => '네. 다른 정렬 순서를 선택한 다음 다시 섞기를 누르거나 텍스트를 수정하면 새로운 무작위 순서를 얻을 수 있습니다.',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => '멋진 글씨체 생성기',
        'title' => '멋진 글씨체 생성기 - 복사해서 붙여넣는 글꼴',
        'description' => '일반 텍스트를 굵게, 기울임, 필기체, 고딕 등 다양한 스타일로 바꿔 SNS 소개글, 게시물, 채팅에 복사해 사용하세요.',
        'faq' => [
            [
                'question' => '실제 글꼴인가요?',
                'answer' => '아니요. 스타일이 적용된 글자처럼 보이는 특수한 유니코드 문자라서 어디에 붙여넣어도 모양이 유지됩니다.',
            ],
            [
                'question' => '빈 상자가 보이는 이유는 무엇인가요?',
                'answer' => '기기나 앱에 해당 문자를 표시할 글꼴이 없기 때문입니다. 굵게와 기울임은 대부분의 환경에서 작동하니 다른 스타일을 시도해 보세요.',
            ],
            [
                'question' => '단점이 있나요?',
                'answer' => '스크린 리더가 이 문자들을 건너뛰거나 한 글자씩 읽을 수 있고, 검색에서 항상 찾아지는 것도 아닙니다. 장식용으로만 사용하고 중요한 정보에는 사용하지 마세요.',
            ],
        ],
        'labels' => [
            'bold' => '굵게',
            'italic' => '기울임',
            'bold_italic' => '굵은 기울임',
            'sans_bold' => '모던 굵게',
            'sans_italic' => '모던 기울임',
            'script' => '필기체',
            'bold_script' => '굵은 필기체',
            'gothic' => '고딕체',
            'double_struck' => '이중선체',
            'monospace' => '타자기체',
            'circled' => '원형',
            'squared' => '사각형',
            'wide' => '와이드',
            'strikethrough' => '취소선',
            'underline' => '밑줄',
            'upside_down' => '거꾸로',
            'copy' => '복사',
            'copied' => '복사됨!',
        ],
    ],

    'favicon-generator' => [
        'name' => '파비콘 생성기',
        'title' => '파비콘 생성기 - 이미지로 favicon.ico 및 앱 아이콘 만들기',
        'description' => '로고나 사진을 favicon.ico와 웹사이트에 필요한 모든 아이콘 크기로 변환하고, 추가할 HTML 코드도 받아 보세요.',
        'faq' => [
            [
                'question' => '다운로드에는 무엇이 들어 있나요?',
                'answer' => 'favicon.ico(16, 32, 48픽셀), 16~512픽셀 PNG 아이콘, Apple 터치 아이콘, 웹 매니페스트, HTML 코드가 담긴 ZIP 파일입니다.',
            ],
            [
                'question' => '어떤 이미지로 시작해야 하나요?',
                'answer' => '모양이 단순한 512 × 512 픽셀 이상의 정사각형 이미지를 사용하세요. 작은 디테일이나 긴 글자는 16픽셀에서 알아볼 수 없게 됩니다.',
            ],
            [
                'question' => '예전 파비콘이 계속 보이는 이유는 무엇인가요?',
                'answer' => '브라우저는 파비콘을 오랫동안 저장해 둡니다. 시크릿 창에서 페이지를 열거나 캐시를 삭제하면 새 파비콘을 볼 수 있습니다.',
            ],
        ],
        'labels' => [
            'unsupported' => '이 파일을 이미지로 읽을 수 없습니다',
            'small_image' => '이 이미지는 :size픽셀밖에 되지 않습니다. 큰 아이콘은 흐릿해 보일 수 있으니 가능하면 512 × 512 이상을 사용하세요.',
            'html_heading' => '다음 코드를 <head> 안에 추가하세요',
        ],
    ],

    'wheel-spinner' => [
        'name' => '돌림판',
        'title' => '돌림판 - 룰렛을 돌려 무작위로 이름 뽑기',
        'description' => '이름이나 선택지를 추가하고 돌림판을 돌려 무작위로 하나를 뽑아 보세요. 경품 추첨, 수업, 게임, 결정할 때 유용합니다.',
        'faq' => [
            [
                'question' => '돌림판은 공정한가요?',
                'answer' => '네. 매번 돌릴 때 모든 항목의 당첨 확률은 같습니다. 당첨자는 돌림판이 돌기 전에 브라우저의 보안 난수 생성기로 정해집니다.',
            ],
            [
                'question' => '특정 항목의 당첨 확률을 높일 수 있나요?',
                'answer' => '네. 그 항목을 여러 줄에 추가하면 각 줄마다 칸이 하나씩 생깁니다.',
            ],
            [
                'question' => '서로 다른 당첨자를 여러 명 뽑으려면 어떻게 하나요?',
                'answer' => '<strong>각 회전 후 당첨자 제외</strong>를 켜면 같은 사람이 두 번 당첨되지 않습니다.',
            ],
        ],
        'labels' => [
            'entry' => '옵션 :number',
            'entries' => '항목 (한 줄에 하나씩)',
            'spin' => '돌리기',
            'winner' => '당첨자는',
            'history' => '이전 결과',
            'need_two' => '돌리려면 항목을 두 개 이상 추가하세요.',
        ],
    ],

    'time-zone-converter' => [
        'name' => '시간대 변환기',
        'title' => '시간대 변환기 - 전 세계 시간 비교',
        'description' => '날짜와 시간을 다른 시간대로 변환하고 주요 도시의 현재 시각을 확인하세요. 서머타임이 반영됩니다.',
        'faq' => [
            [
                'question' => '서머타임도 반영되나요?',
                'answer' => '네. 오늘이 아니라 선택한 날짜에 각 도시에 적용되는 규칙을 사용합니다.',
            ],
            [
                'question' => 'UTC란 무엇인가요?',
                'answer' => '협정 세계시로, 모든 시간대의 기준이 되는 표준입니다. UTC+7은 UTC보다 7시간 빠릅니다.',
            ],
            [
                'question' => '내 도시가 목록에 없습니다. 무엇을 선택해야 하나요?',
                'answer' => '같은 시간대에 있는 도시를 선택하세요. 대부분의 나라는 수도나 가장 큰 도시를 선택하면 됩니다.',
            ],
        ],
        'fields' => [
            'date' => '날짜',
            'time' => '시간',
        ],
        'labels' => [
            'difference' => '시차',
            'ahead' => ':city이(가) :hours 빠름',
            'behind' => ':city이(가) :hours 느림',
            'same_time' => '같은 시간',
            'skipped' => '이 시각에 시계가 앞으로 이동하므로 첫 번째 시간대에는 해당 시각이 존재하지 않습니다. 그다음 유효한 시각을 사용했습니다.',
            'date_required' => '날짜와 시간을 입력하세요',
        ],
    ],

    'vat-calculator' => [
        'name' => '부가세 계산기',
        'title' => '부가세 계산기 - 부가세·GST 더하기 및 빼기',
        'description' => '가격에 부가세를 더하거나, 부가세가 포함된 가격에서 공급가액과 세액을 구하세요. GST, 판매세 등 모든 세율에 사용할 수 있습니다.',
        'faq' => [
            [
                'question' => '가격에서 부가세를 어떻게 빼나요?',
                'answer' => '가격을 1에 세율을 더한 값으로 나누세요. 부가세 20%라면 120 ÷ 1.20 = 100이므로 부가세는 20입니다.',
            ],
            [
                'question' => '합계에서 그냥 20%를 빼면 안 되나요?',
                'answer' => '부가세는 합계가 아니라 공급가액의 20%이기 때문입니다. 120의 20%는 24이지만, 실제 포함된 부가세는 20입니다.',
            ],
            [
                'question' => '어떤 세율을 사용해야 하나요?',
                'answer' => '세율은 국가와 상품에 따라 다릅니다. 현재 세율은 관할 세무 당국에서 확인하세요.',
            ],
        ],
        'fields' => [
            'price' => '가격',
            'vat_rate' => '부가세율',
        ],
        'labels' => [
            'net' => '부가세 제외 가격',
            'vat' => '부가세',
            'gross' => '부가세 포함 가격',
            'price_required' => '가격을 입력하세요',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => '베트남 급여 계산기',
        'title' => '베트남 세전·세후 급여 계산기 2027',
        'description' => '베트남 급여를 세전(gross)에서 세후(net)로, 또는 세후에서 세전으로 변환합니다. 2027년 보험료율, 가족 공제, 개인소득세를 반영합니다.',
        'faq' => [
            [
                'question' => '베트남에서 실수령액(net)은 어떻게 계산하나요?',
                'answer' => '실수령액은 세전 급여에서 의무 보험료(10.5%)와 개인소득세를 뺀 금액입니다. 세금은 보험료와 가족 공제를 제외한 나머지 금액에 부과됩니다.',
            ],
            [
                'question' => '가족 공제는 얼마인가요?',
                'answer' => '본인 공제는 월 1,550만 VND이고, 등록된 부양가족 1인당 월 620만 VND입니다.',
            ],
            [
                'question' => '보험 가입 급여란 무엇인가요?',
                'answer' => '회사가 사회보험에 신고한 급여입니다. 세전 급여보다 낮다면 그 금액을 입력하세요. 전체 급여를 사용하려면 0으로 두세요.',
            ],
        ],
        'fields' => [
            'salary' => '월 급여 (VND)',
            'dependents' => '부양가족 수',
            'insurance_salary' => '보험 가입 급여 (VND, 0 = 전체 급여)',
        ],
        'labels' => [
            'gross' => '세전 급여',
            'net' => '세후 급여',
            'insurance' => '보험료',
            'social' => '사회보험',
            'health' => '건강보험',
            'unemployment' => '실업보험',
            'income' => '세전 소득',
            'personal_deduction' => '본인 공제',
            'dependents_deduction' => '부양가족 공제',
            'taxable' => '과세 소득',
            'tax' => '개인소득세',
            'note' => '3개월 이상 근로계약을 맺은 거주자를 기준으로, 2027년 1월 1일부터 적용되는 규정에 따른 추정치입니다. 비과세 수당은 포함되지 않습니다.',
            'salary_required' => '급여를 입력하세요',
            'salary_too_high' => '급여가 너무 높아 계산할 수 없습니다',
            'insurance_too_high' => '이 급여에 비해 보험 가입 급여가 너무 높습니다',
        ],
    ],

    'tip-calculator' => [
        'name' => '팁 계산기',
        'title' => '팁 계산기 - 팁 포함 더치페이 계산',
        'description' => '계산서의 팁과 인원수대로 나눌 때 1인당 내야 할 금액을 계산해 보세요.',
        'faq' => [
            [
                'question' => '팁은 얼마나 줘야 하나요?',
                'answer' => '나라마다 다릅니다. 미국 식당에서는 보통 15~20%가 일반적이고, 다른 많은 나라에서는 서비스 요금이 포함되어 있거나 소액이면 충분합니다.',
            ],
            [
                'question' => '팁은 세금 전 금액과 세금 후 금액 중 어느 쪽 기준으로 계산하나요?',
                'answer' => '어느 쪽이든 괜찮습니다. 세금 전 금액이 전통적인 방식이며 팁이 약간 더 적게 나옵니다.',
            ],
            [
                'question' => '올림은 어떤 기능인가요?',
                'answer' => '1인당 금액을 다음 정수 금액으로 올리고, 늘어난 만큼을 팁에 더합니다.',
            ],
        ],
        'fields' => [
            'bill' => '계산서 금액',
            'tip_percent' => '팁',
            'people' => '인원수',
        ],
        'labels' => [
            'per_person' => '1인당 지불 금액',
            'tip' => '팁',
            'bill' => '청구 금액',
            'total' => '팁 포함 총액',
            'people' => '인원',
            'tip_per_person' => '1인당 팁',
            'bill_required' => '청구 금액을 입력하세요',
        ],
    ],

    'gpa-calculator' => [
        'name' => '학점 계산기',
        'title' => '학점 계산기 - 이수 학점별 평균 평점(GPA) 계산',
        'description' => '4.0 만점 기준의 알파벳 성적 또는 원하는 만점 기준의 숫자 성적을 가중 평균으로 계산해 평균 평점을 구해 보세요.',
        'faq' => [
            [
                'question' => 'GPA는 어떻게 계산하나요?',
                'answer' => '각 성적의 점수에 해당 과목의 학점을 곱한 뒤 그 결과를 모두 더하고, 총 이수 학점으로 나눕니다.',
            ],
            [
                'question' => '알파벳 성적별 점수는 얼마인가요?',
                'answer' => 'A는 4점, B는 3점, C는 2점, D는 1점, F는 0점입니다. 플러스(+)는 0.3점을 더하고 마이너스(-)는 0.3점을 빼지만, A+도 4점으로 계산합니다.',
            ],
            [
                'question' => '10점, 20점, 100점 만점 성적에도 사용할 수 있나요?',
                'answer' => '네. 숫자 성적을 선택하고 모든 성적을 같은 만점 기준으로 입력하세요. 결과도 같은 기준으로 표시됩니다.',
            ],
        ],
        'labels' => [
            'course' => '과목',
            'credits' => '학점',
            'grade' => '성적',
            'add' => '과목 추가',
            'remove' => '과목 삭제',
            'gpa' => 'GPA',
            'average' => '평균',
            'total_credits' => '총 학점',
            'empty' => '최소 한 과목 이상의 성적을 선택하세요.',
        ],
    ],

    'online-timer' => [
        'name' => '온라인 타이머',
        'title' => '온라인 타이머, 스톱워치, 뽀모도로 - 알림음 지원 무료 도구',
        'description' => '알림음이 있는 카운트다운 타이머, 랩 타임을 기록하는 스톱워치, 집중 작업을 위한 뽀모도로 타이머를 한 페이지에서 사용하세요.',
        'faq' => [
            [
                'question' => '다른 탭에서도 타이머가 계속 작동하나요?',
                'answer' => '네. 다른 탭을 사용하는 중에도 계속 카운트하고 알림음도 울리며, 남은 시간은 탭 제목에 표시됩니다. 탭을 닫거나 컴퓨터를 절전 모드로 두지 마세요.',
            ],
            [
                'question' => '소리가 나지 않아요.',
                'answer' => '소리가 켜져 있는지, 탭이 음소거되지 않았는지, 볼륨이 켜져 있는지 확인하세요. 휴대폰에서는 무음 모드도 해제하세요.',
            ],
            [
                'question' => '뽀모도로 기법이란 무엇인가요?',
                'answer' => '25분 동안 일하고 5분 동안 쉽니다. 네 번 반복한 후에는 15분 동안 더 길게 쉽니다.',
            ],
        ],
        'labels' => [
            'hours' => '시간',
            'minutes' => '분',
            'seconds' => '초',
            'minutes_short' => '분',
            'start' => '시작',
            'pause' => '일시정지',
            'lap' => '랩',
            'skip' => '건너뛰기',
            'finished' => '시간이 다 되었습니다!',
            'focus' => '집중',
            'short_break' => '짧은 휴식',
            'long_break' => '긴 휴식',
            'sessions' => '완료한 세션',
            'lap_time' => '랩 타임',
            'total_time' => '총 시간',
        ],
    ],
];

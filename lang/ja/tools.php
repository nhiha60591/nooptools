<?php

return [

    'json-formatter' => [
        'name' => 'JSON整形',
        'title' => 'JSON整形・検証ツール（オンライン）',
        'description' => 'JSONを整形・検証・圧縮・キー並べ替えします。エラーは行と列で表示されます。',
        'faq' => [
            ['question' => 'JSONはサーバーに送信されますか？', 'answer' => 'いいえ。整形と検証はすべてブラウザー内で行われます。'],
            ['question' => 'JSONを圧縮することもできますか？', 'answer' => 'はい。モードで「圧縮」を選ぶと空白をすべて削除します。'],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
        ],
    ],

    'json-viewer' => [
        'name' => 'JSONビューアー',
        'title' => 'JSONビューアー（オンライン）- JSONをツリーで表示',
        'description' => 'JSONを折りたたみ可能なツリーで表示します。キーと値を検索し、任意のノードのパスをコピーできます。',
        'faq' => [
            ['question' => 'JSONはサーバーに送信されますか？', 'answer' => 'いいえ。JSONの解析とツリー表示はすべてブラウザー内で行われます。'],
            ['question' => '値へのパスを取得するには？', 'answer' => 'ツリーの行をクリックします。$.users[0].name のようなパスがツリーの下に表示され、ボタンでコピーできます。'],
            ['question' => '大きなファイルも開けますか？', 'answer' => 'はい。最初は上位の階層だけを表示し、深い階層は開いたときに表示するため、大きなドキュメントでも高速です。'],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
            'expand_all' => 'すべて展開',
            'collapse_all' => 'すべて折りたたむ',
            'search' => 'キーと値を検索',
            'matches' => ':count件一致',
            'no_matches' => '一致なし',
            'select_node' => 'ノードをクリックするとパスを表示します',
            'copy_path' => 'パスをコピー',
            'empty' => '左側にJSONを貼り付けるとツリーで表示されます。',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML整形',
        'title' => 'XML整形ツール（オンライン）',
        'description' => '好みのインデントでXMLを整形・検証します。',
        'faq' => [
            ['question' => 'XMLを検証しますか？', 'answer' => 'はい。ブラウザーのXMLパーサーが文書を確認し、最初のエラーを表示します。'],
            ['question' => 'コメントやCDATAは残りますか？', 'answer' => 'はい。コメント、CDATAセクション、処理命令はそのまま残ります。'],
        ],
        'labels' => [
            'invalid' => '無効なXML',
        ],
    ],

    'sql-formatter' => [
        'name' => 'SQL整形',
        'title' => 'SQL整形ツール（オンライン）',
        'description' => 'MySQL、PostgreSQL、SQLite、SQL Server、Oracle向けにSQLを整形します。',
        'faq' => [
            ['question' => '対応しているSQL方言は？', 'answer' => '標準SQL、MySQL、PostgreSQL、SQLite、SQL Server（T-SQL）、Oracle PL/SQLです。'],
            ['question' => 'クエリは実行されますか？', 'answer' => 'いいえ。ブラウザー内で整形するだけで、実行はされません。'],
        ],
        'labels' => [
            'invalid' => 'SQLを整形できませんでした',
        ],
    ],

    'code-beautifier' => [
        'name' => 'HTML・CSS・JS整形',
        'title' => 'HTML・CSS・JavaScript整形ツール',
        'description' => '圧縮された、または読みにくいHTML、CSS、JavaScriptを読みやすく整形します。',
        'faq' => [
            ['question' => '圧縮されたコードを元に戻せますか？', 'answer' => 'はい。圧縮コードを貼り付けると、読みやすい行にインデントし直します。'],
            ['question' => 'コードの動作は変わりますか？', 'answer' => 'いいえ。変わるのは空白と改行だけです。'],
        ],
        'labels' => [],
    ],

    'data-converter' => [
        'name' => 'JSON・YAML・XML・CSV変換',
        'title' => 'JSONをYAML・XML・CSVに変換（オンライン）',
        'description' => 'JSON、YAML、XML、CSVの間でデータを相互に変換します。',
        'faq' => [
            ['question' => 'ネストしたオブジェクトはCSVでどうなりますか？', 'answer' => '各行はオブジェクトである必要があります。ネストした値はJSON文字列としてセルに書き出されます。'],
            ['question' => 'XMLはJSONにどう対応しますか？', 'answer' => '属性は@で始まるキー、繰り返す要素は配列、混在テキストは#textになります。'],
        ],
        'labels' => [
            'invalid_input' => '入力が無効です',
            'xml_unsupported' => 'XML入力にはDOMParser対応のブラウザーが必要です。',
            'csv_needs_rows' => 'CSV出力にはオブジェクトの配列が必要です。例: [{"id": 1}]',
            'row' => ':row行目',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'MarkdownをHTMLに変換',
        'title' => 'Markdown→HTML変換（プレビュー付き）',
        'description' => 'GitHub形式のMarkdownをHTMLに変換し、結果をプレビューします。',
        'faq' => [
            ['question' => 'どのMarkdown形式に対応していますか？', 'answer' => 'GitHub形式のMarkdownです。表、タスクリスト、コードブロックに対応しています。'],
            ['question' => 'プレビューは安全ですか？', 'answer' => 'はい。プレビューはスクリプトが実行できないサンドボックス内に表示されます。'],
        ],
        'labels' => [],
    ],

    'html-to-markdown' => [
        'name' => 'HTMLをMarkdownに変換',
        'title' => 'HTML→Markdown変換ツール（オンライン）',
        'description' => 'HTMLを、きれいなCommonMarkまたはGitHub形式のMarkdownにブラウザ上で変換します。',
        'faq' => [
            ['question' => 'CommonMarkとGFMの違いは何ですか？', 'answer' => 'CommonMarkはMarkdownの厳密な標準です。GitHub形式のMarkdownはこれに表、取り消し線、タスクリストを加えたものです。CommonMarkモードでは、表と取り消し線はHTMLのまま残します（CommonMarkではHTMLの記述が認められています）。'],
            ['question' => 'スクリプトやスタイルも変換されますか？', 'answer' => 'いいえ。Markdownには対応する書き方がないため、スクリプト、スタイル、フォームの要素は削除されます。'],
            ['question' => 'MarkdownをHTMLに戻せますか？', 'answer' => 'はい。ライブプレビュー付きの「MarkdownをHTMLに変換」ツールをご利用ください。'],
        ],
        'labels' => [],
    ],

    'timestamp-converter' => [
        'name' => 'Unixタイムスタンプ変換',
        'title' => 'Unixタイムスタンプ⇔日時 変換ツール',
        'description' => 'Unixタイムスタンプと日時を相互に変換します。UTCとローカル時刻で表示します。',
        'faq' => [
            ['question' => '秒とミリ秒のどちらですか？', 'answer' => '両方に対応しています。12桁以上の数値はミリ秒として扱います。'],
            ['question' => 'どの日付形式を入力できますか？', 'answer' => '2026-01-31T09:00:00ZのようなISO 8601形式や、一般的な日付形式です。'],
        ],
        'labels' => [
            'invalid' => 'Unixタイムスタンプまたは日付を入力してください。',
            'unix_seconds' => 'Unix（秒）',
            'unix_milliseconds' => 'Unix（ミリ秒）',
            'iso' => 'ISO 8601',
            'utc' => 'UTC',
            'local' => 'ローカル（:zone）',
            'relative' => '相対時間',
        ],
    ],

    'color-converter' => [
        'name' => 'カラーコード変換',
        'title' => 'カラーコード変換：HEX・RGB・HSL・OKLCH',
        'description' => '透明度を含め、色をHEX、RGB、HSL、OKLCHの間で変換します。',
        'faq' => [
            ['question' => 'どの入力形式に対応していますか？', 'answer' => 'HEX（#rgb、#rrggbb、アルファ付き）、rgb()、hsl()、oklch()です。新旧どちらの記法も使えます。'],
            ['question' => 'OKLCHとは？', 'answer' => '同じ量の変化が目に同じだけ違って見える色空間です。最新のブラウザーはすべて対応しています。'],
        ],
        'labels' => [
            'invalid' => '色を認識できません。HEX、rgb()、hsl()、oklch()を使ってください。',
        ],
    ],

    'case-converter' => [
        'name' => '大文字・小文字変換',
        'title' => 'ケース変換：camelCase・snake_case・kebab-case',
        'description' => 'テキストをcamelCase、PascalCase、snake_case、kebab-case、Title Caseなどに変換します。',
        'faq' => [
            ['question' => '複数行をまとめて変換できますか？', 'answer' => 'はい。各行を個別に変換します。'],
            ['question' => '略語は正しく扱われますか？', 'answer' => 'はい。「getUserByID」や「HTTPResponse」も正しく単語に分割します。'],
        ],
        'labels' => [],
    ],

    'base64' => [
        'name' => 'Base64エンコード・デコード',
        'title' => 'Base64エンコーダー・デコーダー（オンライン）',
        'description' => 'テキストをBase64にエンコード、またはBase64をテキストにデコードします。UTF-8に完全対応。',
        'faq' => [
            ['question' => 'URLセーフなBase64とは？', 'answer' => '+と/の代わりに-と_を使い、末尾の=を省くため、URLにそのまま使えます。'],
            ['question' => '日本語や絵文字に対応していますか？', 'answer' => 'はい。テキストはまずUTF-8としてエンコードされます。'],
        ],
        'labels' => [
            'invalid' => '無効なBase64、または結果がUTF-8テキストではありません。',
        ],
    ],

    'url-encoder' => [
        'name' => 'URLエンコード・デコード',
        'title' => 'URLエンコーダー・デコーダー（オンライン）',
        'description' => 'URLやクエリ文字列の値をパーセントエンコード・デコードします。',
        'faq' => [
            ['question' => 'URLコンポーネントとURL全体の違いは？', 'answer' => 'URLコンポーネントは / ? & = もエンコードします。URL全体はそれらを残し、URLとして使えるようにします。'],
            ['question' => '+はスペースとしてデコードされますか？', 'answer' => 'はい。URLコンポーネントのデコード時は、HTMLフォームと同様に扱います。'],
        ],
        'labels' => [
            'invalid' => ':line行目のパーセントエンコードが無効です。',
        ],
    ],

    'jwt-decoder' => [
        'name' => 'JWTデコーダー',
        'title' => 'JWTデコーダー：JSON Web Tokenの中身を確認',
        'description' => 'JSON Web Tokenをデコードし、ヘッダー、ペイロード、有効期限を確認します。',
        'faq' => [
            ['question' => 'トークンを貼り付けても安全ですか？', 'answer' => 'デコードはブラウザー内だけで行われます。それでも本番環境の有効なトークンの共有は避けてください。'],
            ['question' => '署名は検証されますか？', 'answer' => 'いいえ。検証には秘密鍵または公開鍵が必要で、それらはサーバーの外に出すべきではありません。'],
        ],
        'labels' => [
            'invalid' => 'JWTはドットで区切られた3つの部分からなります。',
            'invalid_part' => ':partをデコードできませんでした。',
            'header' => 'ヘッダー',
            'payload' => 'ペイロード',
            'claims' => '日時クレーム',
            'issued_at' => '発行日時',
            'not_before' => '有効開始',
            'expires_at' => '有効期限',
            'expired' => '期限切れ',
            'not_expired' => '有効',
            'signature_note' => '署名は未検証です。検証には秘密鍵または公開鍵が必要です。',
        ],
    ],

    'uuid-generator' => [
        'name' => 'UUID・ULID生成',
        'title' => 'UUID v4・UUID v7・ULID生成ツール',
        'description' => 'ランダムなUUID v4、時刻順のUUID v7、ULIDをまとめて生成します。',
        'faq' => [
            ['question' => 'どのバージョンを使うべきですか？', 'answer' => 'UUID v7とULIDは作成順に並ぶため、データベースのキーに適しています。UUID v4は完全にランダムです。'],
            ['question' => '十分にランダムですか？', 'answer' => 'はい。ブラウザーの暗号論的に安全な乱数生成器を使用しています。'],
        ],
        'labels' => [],
    ],

    'hash-generator' => [
        'name' => 'ハッシュ生成',
        'title' => 'MD5・SHA-1・SHA-256・SHA-512ハッシュ生成',
        'description' => '任意のテキストからMD5、SHA-1、SHA-256、SHA-384、SHA-512のハッシュを生成します。',
        'faq' => [
            ['question' => 'パスワードのハッシュ化に使えますか？', 'answer' => 'パスワードを単純なハッシュで保存しないでください。サーバー側でbcryptやArgon2を使ってください。'],
            ['question' => 'MD5はまだ安全ですか？', 'answer' => 'チェックサム用途に限られます。MD5とSHA-1はセキュリティ用途では安全ではありません。'],
        ],
        'labels' => [
            'needs_https' => 'SHAハッシュには安全な接続（HTTPS）が必要です。HTTPSでこのページを開いてください。',
        ],
    ],

    'word-counter' => [
        'name' => '文字数カウント',
        'title' => '文字数・単語数カウントツール（オンライン）',
        'description' => 'あらゆる言語で単語数、文字数、文、段落、読了時間を数えます。',
        'faq' => [
            ['question' => '日本語や中国語の単語も数えられますか？', 'answer' => 'はい。ブラウザーの言語対応テキスト分割機能で単語を判定します。'],
            ['question' => '読了時間はどう計算しますか？', 'answer' => '1分あたり200語として計算し、切り上げます。'],
        ],
        'labels' => [
            'words' => '単語数',
            'characters' => '文字数',
            'characters_no_spaces' => '文字数（空白を除く）',
            'sentences' => '文の数',
            'paragraphs' => '段落数',
            'lines' => '行数',
            'reading_time' => '読了時間',
            'minutes' => ':count分',
        ],
    ],

];

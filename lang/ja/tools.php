<?php

return [
    'json-formatter' => [
        'name' => 'JSON整形',
        'title' => 'JSON整形・検証ツール（オンライン）',
        'description' => 'JSONを整形・検証・圧縮・キー並べ替えします。エラーは行と列で表示されます。',
        'faq' => [
            [
                'question' => 'JSONはサーバーに送信されますか？',
                'answer' => 'いいえ。整形と検証はすべてブラウザー内で行われます。',
            ],
            [
                'question' => 'JSONを圧縮することもできますか？',
                'answer' => 'はい。モードで「圧縮」を選ぶと空白をすべて削除します。',
            ],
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
            [
                'question' => 'JSONはサーバーに送信されますか？',
                'answer' => 'いいえ。JSONの解析とツリー表示はすべてブラウザー内で行われます。',
            ],
            [
                'question' => '値へのパスを取得するには？',
                'answer' => 'ツリーの行をクリックします。$.users[0].name のようなパスがツリーの下に表示され、ボタンでコピーできます。',
            ],
            [
                'question' => '大きなファイルも開けますか？',
                'answer' => 'はい。最初は上位の階層だけを表示し、深い階層は開いたときに表示するため、大きなドキュメントでも高速です。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
        ],
    ],

    'xml-formatter' => [
        'name' => 'XML整形',
        'title' => 'XML整形ツール（オンライン）',
        'description' => '好みのインデントでXMLを整形・検証します。',
        'faq' => [
            [
                'question' => 'XMLを検証しますか？',
                'answer' => 'はい。ブラウザーのXMLパーサーが文書を確認し、最初のエラーを表示します。',
            ],
            [
                'question' => 'コメントやCDATAは残りますか？',
                'answer' => 'はい。コメント、CDATAセクション、処理命令はそのまま残ります。',
            ],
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
            [
                'question' => '対応しているSQL方言は？',
                'answer' => '標準SQL、MySQL、PostgreSQL、SQLite、SQL Server（T-SQL）、Oracle PL/SQLです。',
            ],
            [
                'question' => 'クエリは実行されますか？',
                'answer' => 'いいえ。ブラウザー内で整形するだけで、実行はされません。',
            ],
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
            [
                'question' => '圧縮されたコードを元に戻せますか？',
                'answer' => 'はい。圧縮コードを貼り付けると、読みやすい行にインデントし直します。',
            ],
            [
                'question' => 'コードの動作は変わりますか？',
                'answer' => 'いいえ。変わるのは空白と改行だけです。',
            ],
        ],
    ],

    'data-converter' => [
        'name' => 'JSON・YAML・XML・CSV変換',
        'title' => 'JSONをYAML・XML・CSV・TOMLに変換（オンライン）',
        'description' => 'JSON、YAML、XML、CSV、TOMLの間でデータを相互に変換します。',
        'faq' => [
            [
                'question' => 'ネストしたオブジェクトはCSVでどうなりますか？',
                'answer' => '各行はオブジェクトである必要があります。ネストした値はJSON文字列としてセルに書き出されます。',
            ],
            [
                'question' => 'XMLはJSONにどう対応しますか？',
                'answer' => '属性は@で始まるキー、繰り返す要素は配列、混在テキストは#textになります。',
            ],
        ],
        'labels' => [
            'invalid_input' => '入力が無効です',
            'xml_unsupported' => 'XML入力にはDOMParser対応のブラウザーが必要です。',
            'csv_needs_rows' => 'CSV出力にはオブジェクトの配列が必要です。例: [{"id": 1}]',
            'row' => ':row行目',
            'toml_needs_table' => 'TOMLに出力するには、最上位がJSONオブジェクトである必要があります（例：{"name": "app"}）。',
        ],
    ],

    'markdown-to-html' => [
        'name' => 'MarkdownをHTMLに変換',
        'title' => 'Markdown→HTML変換（プレビュー付き）',
        'description' => 'GitHub形式のMarkdownをHTMLに変換し、結果をプレビューします。',
        'faq' => [
            [
                'question' => 'どのMarkdown形式に対応していますか？',
                'answer' => 'GitHub形式のMarkdownです。表、タスクリスト、コードブロックに対応しています。',
            ],
            [
                'question' => 'プレビューは安全ですか？',
                'answer' => 'はい。プレビューはスクリプトが実行できないサンドボックス内に表示されます。',
            ],
        ],
    ],

    'html-to-markdown' => [
        'name' => 'HTMLをMarkdownに変換',
        'title' => 'HTML→Markdown変換ツール（オンライン）',
        'description' => 'HTMLを、きれいなCommonMarkまたはGitHub形式のMarkdownにブラウザ上で変換します。',
        'faq' => [
            [
                'question' => 'CommonMarkとGFMの違いは何ですか？',
                'answer' => 'CommonMarkはMarkdownの厳密な標準です。GitHub形式のMarkdownはこれに表、取り消し線、タスクリストを加えたものです。CommonMarkモードでは、表と取り消し線はHTMLのまま残します（CommonMarkではHTMLの記述が認められています）。',
            ],
            [
                'question' => 'スクリプトやスタイルも変換されますか？',
                'answer' => 'いいえ。Markdownには対応する書き方がないため、スクリプト、スタイル、フォームの要素は削除されます。',
            ],
            [
                'question' => 'MarkdownをHTMLに戻せますか？',
                'answer' => 'はい。ライブプレビュー付きの「MarkdownをHTMLに変換」ツールをご利用ください。',
            ],
        ],
    ],

    'timestamp-converter' => [
        'name' => 'Unixタイムスタンプ変換',
        'title' => 'Unixタイムスタンプ⇔日時 変換ツール',
        'description' => 'Unixタイムスタンプと日時を相互に変換します。UTCとローカル時刻で表示します。',
        'faq' => [
            [
                'question' => '秒とミリ秒のどちらですか？',
                'answer' => '両方に対応しています。12桁以上の数値はミリ秒として扱います。',
            ],
            [
                'question' => 'どの日付形式を入力できますか？',
                'answer' => '2026-01-31T09:00:00ZのようなISO 8601形式や、一般的な日付形式です。',
            ],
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
            [
                'question' => 'どの入力形式に対応していますか？',
                'answer' => 'HEX（#rgb、#rrggbb、アルファ付き）、rgb()、hsl()、oklch()です。新旧どちらの記法も使えます。',
            ],
            [
                'question' => 'OKLCHとは？',
                'answer' => '同じ量の変化が目に同じだけ違って見える色空間です。最新のブラウザーはすべて対応しています。',
            ],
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
            [
                'question' => '複数行をまとめて変換できますか？',
                'answer' => 'はい。各行を個別に変換します。',
            ],
            [
                'question' => '略語は正しく扱われますか？',
                'answer' => 'はい。「getUserByID」や「HTTPResponse」も正しく単語に分割します。',
            ],
        ],
    ],

    'base64' => [
        'name' => 'Base64エンコード・デコード',
        'title' => 'Base64エンコーダー・デコーダー（オンライン）',
        'description' => 'テキストをBase64にエンコード、またはBase64をテキストにデコードします。UTF-8に完全対応。',
        'faq' => [
            [
                'question' => 'URLセーフなBase64とは？',
                'answer' => '+と/の代わりに-と_を使い、末尾の=を省くため、URLにそのまま使えます。',
            ],
            [
                'question' => '日本語や絵文字に対応していますか？',
                'answer' => 'はい。テキストはまずUTF-8としてエンコードされます。',
            ],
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
            [
                'question' => 'URLコンポーネントとURL全体の違いは？',
                'answer' => 'URLコンポーネントは / ? & = もエンコードします。URL全体はそれらを残し、URLとして使えるようにします。',
            ],
            [
                'question' => '+はスペースとしてデコードされますか？',
                'answer' => 'はい。URLコンポーネントのデコード時は、HTMLフォームと同様に扱います。',
            ],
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
            [
                'question' => 'トークンを貼り付けても安全ですか？',
                'answer' => 'デコードはブラウザー内だけで行われます。それでも本番環境の有効なトークンの共有は避けてください。',
            ],
            [
                'question' => '署名は検証されますか？',
                'answer' => 'いいえ。検証には秘密鍵または公開鍵が必要で、それらはサーバーの外に出すべきではありません。',
            ],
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
            [
                'question' => 'どのバージョンを使うべきですか？',
                'answer' => 'UUID v7とULIDは作成順に並ぶため、データベースのキーに適しています。UUID v4は完全にランダムです。',
            ],
            [
                'question' => '十分にランダムですか？',
                'answer' => 'はい。ブラウザーの暗号論的に安全な乱数生成器を使用しています。',
            ],
        ],
    ],

    'hash-generator' => [
        'name' => 'ハッシュ生成',
        'title' => 'MD5・SHA-1・SHA-256・SHA-512ハッシュ生成',
        'description' => '任意のテキストからMD5、SHA-1、SHA-256、SHA-384、SHA-512のハッシュを生成します。',
        'faq' => [
            [
                'question' => 'パスワードのハッシュ化に使えますか？',
                'answer' => 'パスワードを単純なハッシュで保存しないでください。サーバー側でbcryptやArgon2を使ってください。',
            ],
            [
                'question' => 'MD5はまだ安全ですか？',
                'answer' => 'チェックサム用途に限られます。MD5とSHA-1はセキュリティ用途では安全ではありません。',
            ],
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
            [
                'question' => '日本語や中国語の単語も数えられますか？',
                'answer' => 'はい。ブラウザーの言語対応テキスト分割機能で単語を判定します。',
            ],
            [
                'question' => '読了時間はどう計算しますか？',
                'answer' => '1分あたり200語として計算し、切り上げます。',
            ],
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

    'xml-viewer' => [
        'name' => 'XMLビューアー',
        'title' => 'XMLビューアー（オンライン）- XMLをツリーで表示',
        'description' => 'XMLを属性付きの折りたたみツリーで表示し、検索やパスのコピーができます。整形と検証も行います。',
        'faq' => [
            [
                'question' => 'XMLはサーバーに送信されますか？',
                'answer' => 'いいえ。XMLの解析とツリー表示はブラウザー内で行われます。',
            ],
            [
                'question' => '属性はどう表示されますか？',
                'answer' => '属性は @id のように @ で始まるキーとして表示されます。子要素と混在するテキストは #text として表示されます。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なXML',
        ],
    ],

    'html-viewer' => [
        'name' => 'HTMLビューアー',
        'title' => 'HTMLビューアー（オンライン）- HTMLのプレビューと整形',
        'description' => 'HTMLを貼り付けると表示結果を確認でき、きれいにインデントされます。スクリプトはブロックされるので安全です。',
        'faq' => [
            [
                'question' => 'HTML内のJavaScriptは実行されますか？',
                'answer' => 'いいえ。プレビューはスクリプトを無効にした隔離フレームなので、貼り付けたコードが実行されたりこのページにアクセスしたりすることはありません。',
            ],
            [
                'question' => 'HTMLはアップロードされますか？',
                'answer' => 'いいえ。整形もプレビューもブラウザー内で行われます。',
            ],
        ],
    ],

    'css-validator' => [
        'name' => 'CSSバリデーター',
        'title' => 'CSSバリデーター（オンライン）- CSSのエラーチェック',
        'description' => '不明なプロパティ、無効な値、誤ったセレクター、閉じていない括弧を行番号付きで見つけます。',
        'faq' => [
            [
                'question' => '何を基準に有効と判断しますか？',
                'answer' => 'ブラウザーのCSSエンジンに問い合わせます。お使いのブラウザーが対応していないプロパティや値が報告されるため、結果は最新ブラウザーに準拠します。',
            ],
            [
                'question' => 'ベンダープレフィックス付きのプロパティが指摘されるのはなぜ？',
                'answer' => '-moz- などのプレフィックスは特定のブラウザーでしか動きません。現在のブラウザーが認識しない場合は、まだ必要か確認できるよう一覧に表示します。',
            ],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザーではCSSをチェックできません。',
            'missing_colon' => '「プロパティ: 値」の形式ではありません：":text"',
            'empty_value' => '":property" に値がありません',
            'unknown_property' => '不明なプロパティ ":property"',
            'unknown_vendor_property' => 'このブラウザーはプレフィックス付きプロパティ ":property" に対応していません',
            'invalid_value' => '":property" の値が無効です：:value',
            'unknown_at_rule' => '不明な@ルール :name',
            'missing_selector' => 'ルールにセレクターがありません',
            'invalid_selector' => '無効なセレクター ":selector"',
            'unexpected_brace' => '対応する開き括弧のない "}" があります',
            'unexpected_text' => '予期しないテキスト ":text"',
            'unclosed_block' => 'ここで開いたブロックが閉じられていません',
            'valid' => 'エラーは見つかりませんでした。',
            'summary' => ':rules 個のルールと :declarations 個の宣言をチェックしました。',
            'found' => ':count 件の問題が見つかりました',
            'line' => ':line 行目',
        ],
    ],

    'excel-to-html' => [
        'name' => 'Excel→HTML表',
        'title' => 'ExcelからHTMLテーブルへの変換（オンライン）',
        'description' => 'ExcelやGoogleスプレッドシートのセル、またはCSVを貼り付けると、プレビュー付きでHTMLテーブルを作成します。',
        'faq' => [
            [
                'question' => '.xlsxファイルをアップロードできますか？',
                'answer' => '直接はできません。Excelでセルを選択してコピーし、ここに貼り付けてください。CSVファイルを開くこともできます。',
            ],
            [
                'question' => 'HTMLはエスケープされますか？',
                'answer' => 'はい。セル内の < や & などはエスケープされるので、貼り付けた内容がそのまま表示されます。',
            ],
        ],
        'labels' => [
            'empty' => '行が見つかりません',
        ],
    ],

    'number-base-converter' => [
        'name' => '進数変換',
        'title' => '16進数・10進数・2進数・8進数の変換ツール',
        'description' => '10進数、16進数、2進数、8進数を相互に変換します。非常に大きな数や負の数にも対応します。',
        'faq' => [
            [
                'question' => '入力した進数をどう判断しますか？',
                'answer' => '接頭辞を使います：16進数は0x、2進数は0b、8進数は0o。接頭辞がない場合、数字だけなら10進数、A〜Fを含めば16進数とみなします。「変換元」で指定することもできます。',
            ],
            [
                'question' => 'サイズの上限はありますか？',
                'answer' => '実質ありません。数値は多倍長整数として扱われ、すべての桁が保持されます。',
            ],
        ],
        'labels' => [
            'invalid' => '有効な数値ではありません：:value',
            'decimal' => '10進数',
            'hex' => '16進数',
            'binary' => '2進数',
            'octal' => '8進数',
        ],
    ],

    'rem-to-px' => [
        'name' => 'REM→PX変換',
        'title' => 'REMとPXの相互変換ツール',
        'description' => '任意の基準フォントサイズで rem と px を相互に変換します。単一の値にもCSSブロック全体にも使えます。',
        'faq' => [
            [
                'question' => '基準フォントサイズはいくつにすべき？',
                'answer' => 'ブラウザーの初期値は16pxなので、1rem = 16pxです。html要素で別のサイズを指定している場合は変更してください。',
            ],
            [
                'question' => 'CSSを貼り付けられますか？',
                'answer' => 'はい。テキスト内のrem値（逆方向ならpx値）をすべて変換し、それ以外はそのまま残します。',
            ],
        ],
        'labels' => [
            'invalid_base' => '基準フォントサイズは0より大きくしてください',
        ],
    ],

    'color-shades' => [
        'name' => 'カラーシェード生成',
        'title' => 'HEXから色のティント・シェード・トーンを生成',
        'description' => 'HEX・RGB・HSLの色から、ティント・シェード・トーンを10%刻みで作成します。色見本をクリックするとコピーできます。',
        'faq' => [
            [
                'question' => 'ティント・シェード・トーンの違いは？',
                'answer' => 'ティントは白、シェードは黒、トーンはグレーを混ぜた色です。各行は元の色から10%刻みで混色していきます。',
            ],
            [
                'question' => 'どの色形式を入力できますか？',
                'answer' => 'HEX（#3b82f6）、rgb()、hsl()、oklch() です。',
            ],
        ],
        'labels' => [
            'invalid' => '有効な色ではありません。#3b82f6、rgb(59 130 246)、hsl(217 91% 60%) などを試してください。',
            'tints' => 'ティント',
            'shades' => 'シェード',
            'tones' => 'トーン',
        ],
    ],

    'image-to-base64' => [
        'name' => '画像→Base64',
        'title' => '画像をBase64に変換（オンライン）',
        'description' => '画像をBase64のデータURL、CSS背景、HTMLのimgタグ、Markdownに変換します。オフラインでも動作します。',
        'faq' => [
            [
                'question' => '画像はアップロードされますか？',
                'answer' => 'いいえ。ファイルはブラウザーで読み込まれ、端末の外に出ることはありません。',
            ],
            [
                'question' => '画像をBase64で埋め込むべきなのはどんなとき？',
                'answer' => '小さなアイコンや画像でリクエストを減らしたいときです。Base64は元のファイルより約3分の1大きくなるため、大きな画像は通常のファイルを使いましょう。',
            ],
        ],
        'labels' => [
            'invalid' => 'このファイルを画像として読み込めませんでした',
        ],
    ],

    'background-remover' => [
        'name' => '背景削除',
        'title' => '画像の背景を無料でオンライン削除',
        'description' => '写真の背景を数秒で削除。透過PNGにしたり、被写体を単色の背景に配置したりできます。',
        'faq' => [
            [
                'question' => '画像はアップロードされますか?',
                'answer' => 'AI方式の場合のみです。ほとんどのロゴやアイコンのような、無地の単色背景の画像はブラウザ内で処理され、端末の外に出ることはありません。写真はAIモデルで処理するためにHTTPSでサーバーに送信され、1時間以内に削除されます。共有されたり、他の目的に使われたりすることは一切ありません。',
            ],
            [
                'question' => '自動、AI、単色背景の違いは?',
                'answer' => '単色背景は、均一な背景色を滑らかな輪郭で取り除く方式で、ロゴ、アイコン、グラフィックで最もシャープに仕上がります。AIは写真の中の被写体を見つけます。自動は、画像の縁が単色なら単色背景を、そうでなければAIを使います。背景が残る場合は色の許容範囲を上げ、被写体の一部が消える場合は下げてください。',
            ],
            [
                'question' => 'どのような画像が適していますか?',
                'answer' => '人物、商品、ペットなど、被写体がはっきりしていて、背景と見分けやすい写真が最適です。細かい髪の毛や透けている物体は、軽く手直しが必要になる場合があります。',
            ],
            [
                'question' => '対応している形式とサイズは?',
                'answer' => '20 MB以下、6000 × 6000ピクセル以下のPNG、JPG、WebP画像に対応しています。出力は常にPNGで、元の画像と同じサイズになります。',
            ],
        ],
        'labels' => [
            'unsupported' => '20 MB以下、6000 × 6000ピクセル以下のPNG、JPG、WebP画像をご利用ください',
            'rate_limited' => '短時間に画像が多すぎます。1分ほど待ってからもう一度お試しください',
            'timeout' => '処理に時間がかかっています。もう一度お試しいただくか、より小さい画像でお試しください',
            'failed' => 'この画像の背景を削除できませんでした。別の画像でお試しください',
            'network' => 'サーバーに接続できませんでした。接続を確認して、もう一度お試しください',
            'method_solid' => '単色背景 · ブラウザ内で処理',
            'method_ai' => 'AI',
        ],
    ],

    'image-compressor' => [
        'name' => '画像圧縮',
        'title' => '画像を圧縮 - JPG・PNG・WebPのファイルサイズを軽量化(オンライン)',
        'description' => 'JPG、PNG、WebP画像をブラウザ上で軽量化。画質を選ぶだけで、どれだけ容量を削減できたか確認できます。アップロードは一切ありません。',
        'faq' => [
            [
                'question' => '画像はアップロードされますか?',
                'answer' => 'いいえ。画像はブラウザ内で圧縮され、お使いのデバイスの外に送信されることはありません。',
            ],
            [
                'question' => '「スマート」とは何ですか?',
                'answer' => 'JPG写真はJPGのまま、PNGのスクリーンショットやグラフィックなどそれ以外の画像はWebPで保存します。WebPはPNGよりはるかに小さく、透過も保持できます。',
            ],
            [
                'question' => '画質はどのくらいに設定すればよいですか?',
                'answer' => 'Web用の写真なら70〜80%がバランスのよい目安です。ファイルサイズは大幅に小さくなり、見た目の違いはほとんど分かりません。サムネイルならもっと低く、拡大して見る画像なら高めに設定してください。',
            ],
            [
                'question' => '画像が小さくならないのはなぜですか?',
                'answer' => 'すでに十分に圧縮されているためです。再圧縮しても容量が減らない場合は、元の画像がそのまま返されます。',
            ],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザでこの画像を開けません。PNG、JPG、GIF、WebPのファイルをお試しください',
            'size_change' => '圧縮前 :from(:percent)',
            'already_small' => 'すでに十分に圧縮されているため、元の画像を保持しました',
        ],
    ],

    'image-resizer' => [
        'name' => '画像リサイズ',
        'title' => '画像をリサイズ - 幅と高さをピクセル指定で変更(オンライン)',
        'description' => 'JPG、PNG、WebP画像を、幅と高さをピクセルで指定してリサイズ。縦横比を維持することもできます。ブラウザ上で動作します。',
        'faq' => [
            [
                'question' => '縦横比を維持するにはどうすればよいですか?',
                'answer' => '幅または高さのどちらか一方だけを入力し、もう一方は0のままにしてください。自動で計算されます。両方を入力して「縦横比を維持」を選んだ場合は、そのサイズに収まるように調整されます。',
            ],
            [
                'question' => '画像を拡大することもできますか?',
                'answer' => 'はい、各辺最大10,000ピクセルまで可能です。拡大しても細部が増えるわけではないため、小さな画像はぼやけて見えます。',
            ],
            [
                'question' => '出力形式は何になりますか?',
                'answer' => '元の画像と同じ形式です。JPGはJPG、PNGはPNG、WebPはWebPのままです。GIFなどその他の形式はPNGで保存されます。',
            ],
            [
                'question' => '画像はアップロードされますか?',
                'answer' => 'いいえ。画像はブラウザ内でリサイズされ、お使いのデバイスの外に送信されることはありません。',
            ],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザでこの画像を開けません。PNG、JPG、GIF、WebPのファイルをお試しください',
            'size_required' => '幅、高さ、またはその両方を入力してください',
            'too_large' => '結果は各辺最大:maxピクセルまでです',
            'original_size' => '変更前 :size',
        ],
    ],

    'image-converter' => [
        'name' => '画像変換',
        'title' => '画像変換 - PNG・JPG・WebPをオンラインで変換',
        'description' => 'PNG、JPG、WebP間の画像変換をブラウザ上で実行。WebPからPNG、PNGからJPG、JPGからWebPなどに対応。アップロードは一切ありません。',
        'faq' => [
            [
                'question' => 'どの形式を変換できますか?',
                'answer' => 'PNG、JPG、GIF、WebP、SVG、BMP、AVIFなど、ブラウザで開ける画像であれば、PNG、JPG、WebPに変換できます。',
            ],
            [
                'question' => '透過はどうなりますか?',
                'answer' => 'PNGとWebPでは透過が保持されます。JPGは透過を保存できないため、透明な部分は選択した背景色で塗りつぶされます。',
            ],
            [
                'question' => '「画質」で何が変わりますか?',
                'answer' => 'JPGとWebPの圧縮の強さが変わります。画質を下げるとファイルが小さくなります。PNGは可逆圧縮のため、画質の設定は適用されません。',
            ],
            [
                'question' => 'アニメーションGIFには対応していますか?',
                'answer' => '最初のフレームのみが変換されます。',
            ],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザではこの画像を開けません。PNG、JPG、GIF、WebP のいずれかのファイルをお試しください',
            'format_unsupported' => 'お使いのブラウザではこの形式で保存できないため、PNG で保存しました',
        ],
    ],

    'image-rotator' => [
        'name' => '画像の回転・反転',
        'title' => '画像を回転 オンライン - 90°回転・反転',
        'description' => '画像を90°、180°、270°回転したり、左右・上下に反転してミラー画像にしたりできます。ブラウザ上で動作し、画像はアップロードされません。',
        'faq' => [
            [
                'question' => '写真が横向きになってしまうのはなぜですか?',
                'answer' => 'スマートフォンは、持っていた向きの情報を画像とは別に保存しており、アプリによってはその情報が無視されます。ここで写真を回転してダウンロードすれば、向きを完全に直せます。',
            ],
            [
                'question' => '画像をミラー(鏡像)にするには?',
                'answer' => '「左右反転」をオンにすると、鏡に映したように左右が入れ替わります。「上下反転」では上下が逆さまになります。',
            ],
            [
                'question' => '回転すると画質は落ちますか?',
                'answer' => 'PNG 画像はすべてのピクセルがそのまま保持されます。JPG と WebP は高品質で再保存されるため、違いはほとんど分かりません。',
            ],
        ],
        'labels' => [
            'unsupported' => 'お使いのブラウザではこの画像を開けません。PNG、JPG、GIF、WebP のいずれかのファイルをお試しください',
        ],
    ],

    'base64-to-image' => [
        'name' => 'Base64→画像',
        'title' => 'Base64を画像にデコード（オンライン）',
        'description' => 'Base64またはデータURLを貼り付けると、画像のプレビューとサイズを表示し、ファイルとしてダウンロードできます。',
        'faq' => [
            [
                'question' => 'data:image/... の接頭辞は必要ですか？',
                'answer' => 'いいえ。Base64だけでも動作します。画像の種類はファイル先頭のバイトから判定します。',
            ],
            [
                'question' => '対応形式は？',
                'answer' => 'PNG、JPEG、GIF、WebP、SVG、BMP、ICO、AVIF（ブラウザーが表示できるもの）です。',
            ],
        ],
        'labels' => [
            'invalid' => '有効なBase64ではありません',
            'not_image' => 'このBase64にはブラウザーで表示できる画像が含まれていません',
        ],
    ],

    'binary-to-text' => [
        'name' => '2進数→テキスト',
        'title' => '2進数・ASCIIコードとテキストの変換（オンライン）',
        'description' => '2進数、16進数、8進数、10進数のASCIIコードをテキストに変換し、逆変換もできます。UTF-8と絵文字に対応。',
        'faq' => [
            [
                'question' => '10進数の形式とは？',
                'answer' => '文字コードを読み書きします。たとえば "Hi" は 72 105 です。英語のテキストではASCIIコード、それ以外ではUnicodeのコードポイントになります。',
            ],
            [
                'question' => 'バイトの間にスペースは必要ですか？',
                'answer' => 'いいえ。0100100001101001 のような連続した値も自動で8ビットずつに区切ります。',
            ],
        ],
        'labels' => [
            'invalid_token' => '":token" はこの形式では無効です',
            'byte_range' => '":token" は1バイト（255）を超えています',
        ],
    ],

    'encrypt-decrypt' => [
        'name' => 'テキストの暗号化・復号',
        'title' => 'AES-256でテキストを暗号化・復号（オンライン）',
        'description' => 'パスワードを使ってAES-256-GCMでテキストを暗号化し、同じパスワードで復号します。',
        'faq' => [
            [
                'question' => '暗号化の強度は？',
                'answer' => 'AES-256-GCMを使用します。鍵はパスワードからPBKDF2-SHA-256（25万回、ランダムなソルト）で生成されるため、長いパスワードが最も重要です。',
            ],
            [
                'question' => '毎回結果が変わるのはなぜ？',
                'answer' => '毎回新しいランダムなソルトとIVを使うため、同じテキストでも同じ結果にはなりません。どの結果も復号できます。',
            ],
            [
                'question' => '他のツールで暗号化したテキストを復号できますか？',
                'answer' => 'このツールで暗号化したテキストのみです。ほかのツールは形式が異なります。',
            ],
        ],
        'labels' => [
            'unsupported' => 'このページではブラウザーの暗号化機能を使えません。安全な（https）ページを使ってください。',
            'password_required' => 'パスワードを入力してください',
            'invalid' => 'このツールで暗号化されたテキストではありません',
            'wrong_password' => 'パスワードが違うか、テキストが変更されています',
        ],
    ],

    'random-emoji-generator' => [
        'name' => 'ランダム絵文字ジェネレーター',
        'title' => 'ランダム絵文字ジェネレーター',
        'description' => 'すべてのカテゴリ、または顔・動物・食べ物・国旗などからランダムに絵文字を選びます。',
        'faq' => [
            [
                'question' => '本当にランダムですか？',
                'answer' => 'はい。ブラウザーの安全な乱数生成器を使っています。',
            ],
            [
                'question' => '絵文字の見た目が違うのはなぜ？',
                'answer' => 'システムごとに絵文字フォントが異なるため、Apple・Android・Windowsで少しずつ見た目が変わります。',
            ],
        ],
    ],

    '2fa-code-generator' => [
        'name' => '2FAコード生成ツール',
        'title' => '2FAコード生成ツール - シークレットキーから2FAコード(TOTP)を取得',
        'description' => '2FAのシークレットキーまたはotpauth://リンクを貼り付けると、現在の6桁の2段階認証コードを表示します。コードはブラウザ内で生成され、自動的に更新されます。',
        'faq' => [
            [
                'question' => '2FAのシークレットがどこかに送信されることはありますか?',
                'answer' => 'いいえ。コードはWeb Crypto APIを使ってブラウザ内で計算されます。シークレットが当社のサーバーに送信されたり保存されたりすることはありません。',
            ],
            [
                'question' => '2FAのシークレットキーはどこで確認できますか?',
                'answer' => '2段階認証を有効にすると、多くのサイトでQRコードが表示され、「スキャンできない場合」といったリンクからキーを確認できます。キーはA~Zの英字と2~7の数字からなる文字列です。',
            ],
            [
                'question' => 'コードが受け付けられないのはなぜですか?',
                'answer' => 'コードは時刻に依存するため、お使いの端末の時計が正確か確認してください。サイトが標準以外の設定を使っている場合は、桁数、更新間隔、アルゴリズムも確認してください。',
            ],
            [
                'question' => '複数のアカウントで使えますか?',
                'answer' => 'はい。シークレットまたはotpauth://リンクを1行に1つずつ入力すると、すべてのコードを一度に確認できます。',
            ],
            [
                'question' => '認証アプリの代わりに使ってもよいですか?',
                'answer' => 'シークレットのテスト、アカウントの設定、スマートフォンが手元にないときのコード取得にご利用ください。日常的なログインには、シークレットを認証アプリまたはパスワードマネージャーで管理することをおすすめします。',
            ],
        ],
        'labels' => [
            'empty' => '左側に2FAのシークレットキーまたはotpauth://リンクを貼り付けると、コードが表示されます。',
            'next' => '次のコード:',
            'refreshes' => ':seconds秒後に新しいコードに更新',
            'invalid_secret' => '有効な2FAシークレットではありません: :value。A~Zの英字と2~7の数字を使用してください。',
            'invalid_uri' => 'このotpauth://リンクを読み取れませんでした。',
            'hotp_unsupported' => '時間ベース(otpauth://totp)のコードのみ対応しています。',
            'needs_https' => 'お使いのブラウザでは、このツールは安全な(https)ページでのみ使用できます。',
        ],
    ],

    'qr-code-generator' => [
        'name' => 'QRコード作成',
        'title' => '無料QRコード作成ツール - SVG・PNGでQRコードを生成',
        'description' => 'リンク、テキスト、Wi-Fi情報、連絡先をQRコードに変換できます。色、サイズ、誤り訂正レベルを選んで、SVGまたはPNGでダウンロード。登録不要、透かしなし。',
        'faq' => [
            [
                'question' => 'このQRコードに有効期限はありますか?',
                'answer' => 'ありません。テキストはサーバーではなくQRコード自体に保存されるため、内容が有効である限り使い続けられます。停止される可能性のある追跡用リダイレクトも使っていません。',
            ],
            [
                'question' => 'SVGとPNGのどちらでダウンロードすればよいですか?',
                'answer' => 'SVGはベクター画像で、どんなサイズでも鮮明なままなので、印刷やデザインツールに最適です。PNGはピクセル画像で、ドキュメント、チャット、Webサイトなどどこでも使えます。',
            ],
            [
                'question' => '誤り訂正レベルはどれを選べばよいですか?',
                'answer' => 'ほとんどの用途には「中」が適しています。小さく印刷する場合、汚れる可能性がある場合、ロゴを重ねる場合は「高」を選んでください。「低」は、画面に表示する長いテキスト向けに最も小さなコードを作成します。',
            ],
            [
                'question' => 'QRコードにはどのくらいのテキストを入れられますか?',
                'answer' => '「低」レベルで最大2,953バイトのテキスト、または7,089桁の数字です。入れる量が多いほどコードが細かくなり読み取りにくくなるため、リンクは短くしましょう。',
            ],
            [
                'question' => '色は変更できますか?',
                'answer' => 'はい。HEXカラーを自由に入力できますが、明るい背景に暗い色のコードという、コントラストの強い組み合わせにしてください。暗い背景に明るいコードは、多くのスキャナーで読み取れません。',
            ],
            [
                'question' => '入力したテキストはどこかに送信されますか?',
                'answer' => 'いいえ。QRコードはブラウザー内で生成されるため、Wi-Fiのパスワードを含むテキストが当社のサーバーに送信されることはありません。',
            ],
            [
                'question' => 'ロゴを追加できますか?',
                'answer' => 'はい、できます。「ロゴ」の横にある「ファイルを開く」をクリックして画像を選択してください。ロゴはコードの中央に配置され、読み取りに支障が出ないよう、誤り訂正レベルが自動的に「高」に切り替わります。ロゴのサイズは30%以下にして、スマートフォンで読み取りテストを行ってください。',
            ],
        ],
        'labels' => [
            'details' => 'バージョン :version · :modules × :modules モジュール',
            'too_long' => 'このテキストはQRコードには長すぎます。この誤り訂正レベルでの上限は :limit バイトです。テキストを短くするか、より低いレベルを選んでください。',
            'invalid_color' => '「:value」は有効な色ではありません。#000000 のようなHEXコードを使用してください。',
            'logo_level' => '高い誤り訂正(ロゴ)',
            'invalid_logo' => 'ロゴにはPNG、JPG、SVGなどの画像ファイルを指定してください。',
        ],
    ],

    'vietnam-bank-qr-generator' => [
        'name' => 'ベトナム銀行QRコード作成ツール',
        'title' => 'ベトナム銀行QRコード作成ツール - 銀行振込用QRコードを作成(静的・動的)',
        'description' => 'ベトナムのすべての銀行アプリで読み取れる銀行振込用QRコードを作成できます。銀行を選び、口座番号を入力し、金額と振込メモを追加すれば動的QRコードになります。',
        'faq' => [
            [
                'question' => '静的QRコードと動的QRコードの違いは何ですか?',
                'answer' => '静的QRコードには銀行と口座番号だけが含まれるため、支払う人が金額を入力します。一度印刷すれば、すべての支払いに使えます。動的QRコードには金額も含まれるため、支払う人は振込内容を確認するだけです。注文や請求書ごとに新しく作成してください。',
            ],
            [
                'question' => 'どのアプリで読み取れますか?',
                'answer' => 'NAPAS 247 振込に対応しているベトナムのすべての銀行アプリで読み取れます。Vietcombank、VietinBank、BIDV、Agribank、MB Bank、Techcombank、ACB、VPBank のほか、MoMo や ZaloPay などのウォレットにも対応しています。',
            ],
            [
                'question' => '動的QRコードに有効期限はありますか?',
                'answer' => 'ありません。ここでの「動的」とは、コードに金額が含まれるという意味で、オンラインに保存されているわけではありません。情報はコード自体に含まれているため、口座が開設されている限り使えます。',
            ],
            [
                'question' => '振込メモのアクセント記号が削除されるのはなぜですか?',
                'answer' => '銀行の振込メモで使えるのは、アクセント記号のない文字、数字、スペースのみです。そのため「Thanh toán」は「Thanh toan」になります。メモは最大50文字です。',
            ],
            [
                'question' => '口座名義を入力する必要はありますか?',
                'answer' => 'いいえ。支払う人の銀行アプリが銀行名と口座番号から名義を照会し、振込を確定する前に表示するので、支払う人が確認できます。',
            ],
            [
                'question' => '銀行情報はどこかに送信されますか?',
                'answer' => 'いいえ。QRコードはお使いのブラウザ内で作成されるため、口座番号、金額、メモが当社のサーバーに送信されることはありません。',
            ],
            [
                'question' => '取引IDは何のためのものですか?',
                'answer' => '注文番号、請求書番号、予約番号などに使い、各支払いを照合できるようにします。QRコードの参照欄に保存され、多くの銀行は明細にメモしか表示しないため、振込メモの先頭にも追加されます。英数字のみ、最大25文字で入力してください。',
            ],
        ],
        'labels' => [
            'hint_account' => '銀行アプリで確認できる口座番号をスペースなしで入力してください。カード番号ではありません。',
            'hint_type_static' => '口座情報のみが含まれます。支払う人が金額を入力するので、一度印刷して繰り返し使えます。',
            'hint_type_dynamic' => '金額が含まれるため、支払う人は確認するだけです。支払いごとに新しいコードを作成してください。',
            'hint_transaction_id' => '支払いを照合するための注文番号または請求書番号です。振込メモの先頭に追加されます。',
            'hint_note' => '振込時に表示されます。アクセント記号は自動的に削除されます。',
            'placeholder_account' => '例: 0123456789',
            'placeholder_amount' => '例: 250000',
            'placeholder_transaction_id' => '例: DH1024',
            'placeholder_note' => '例: 注文のお支払い',
            'any_amount' => '支払う人が入力する金額',
            'invalid_account' => '有効な口座番号を入力してください(英数字で最大19文字)。',
            'invalid_bank' => 'リストから銀行を選択してください。',
            'invalid_amount' => '動的QRコードには金額を入力してください。支払う人に入力してもらう場合は「静的」を選択してください。',
            'note_too_long' => '取引IDと振込メモの合計は最大 :max 文字までです。',
            'invalid_transaction_id' => '取引IDには英数字のみ使用でき、最大 :max 文字です。',
        ],
    ],

    'number-to-words' => [
        'name' => '数字→言葉',
        'title' => '数字を言葉（漢数字・英語）に変換',
        'description' => '数字を英語、スペイン語、ベトナム語、日本語（漢数字）の言葉に変換します。小数にも対応。',
        'faq' => [
            [
                'question' => 'どのくらい大きな数まで変換できますか？',
                'answer' => '整数部は30桁まで、小数部は何桁でも変換できます。',
            ],
            [
                'question' => '小数はどう読みますか？',
                'answer' => '小数点以下は1桁ずつ読みます。たとえば 3.14 は「三点一四」です。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません：:value',
            'too_large' => '数値は最大 :digits 桁までです',
        ],
    ],

    'toml-validator' => [
        'name' => 'TOMLバリデーター',
        'title' => 'TOMLバリデーター（オンライン）- TOMLの構文チェック',
        'description' => 'Cargo.tomlやpyproject.tomlなどのTOMLファイルを検証し、構文エラーを行と列で表示します。',
        'faq' => [
            [
                'question' => 'どのTOMLバージョンに対応していますか？',
                'answer' => 'Cargo、Poetry、uvなど多くのツールが使う最新のTOML 1.0です。',
            ],
            [
                'question' => 'ファイルはアップロードされますか？',
                'answer' => 'いいえ。ブラウザー内で解析されます。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なTOML',
            'location' => ':line行目、:column列目',
            'valid' => '有効なTOMLです。',
            'summary' => 'テーブル :tables 個、キー :keys 個。',
        ],
    ],

    'javascript-validator' => [
        'name' => 'JavaScriptバリデーター',
        'title' => 'JavaScriptバリデーター（オンライン）- JSの構文チェック',
        'description' => 'JavaScriptの構文エラーを行と列で見つけます。コードは解析するだけで、実行はしません。',
        'faq' => [
            [
                'question' => 'コードは実行されますか？',
                'answer' => 'いいえ。acornパーサーで解析するだけなので、何も実行されません。',
            ],
            [
                'question' => 'バグやスタイルもチェックしますか？',
                'answer' => 'いいえ。括弧、カンマ、キーワードなどの構文のみです。バグやスタイルはESLintなどのリンターで確認してください。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なJavaScript',
            'location' => ':line行目、:column列目',
            'valid' => '構文エラーは見つかりませんでした。',
            'summary' => ':typeとして解析しました（トップレベルの文 :statements 個）。',
            'module' => 'モジュール',
            'script' => 'スクリプト',
        ],
    ],

    'lua-beautifier' => [
        'name' => 'Lua整形',
        'title' => 'Lua整形ツール（オンライン）',
        'description' => 'Luaコードのインデントとスペースを整えます。人気のLuaフォーマッターStyLuaを使用しています。',
        'faq' => [
            [
                'question' => '対応するLuaのバージョンは？',
                'answer' => 'Lua 5.1〜5.4とLuau（Roblox）です。',
            ],
            [
                'question' => 'コードはアップロードされますか？',
                'answer' => 'いいえ。StyLuaはWebAssemblyとしてブラウザーで動作するため、コードは端末の外に出ません。',
            ],
        ],
        'labels' => [
            'invalid' => 'Luaを整形できませんでした',
            'location' => ':line行目、:column列目',
        ],
    ],

    'json-to-jsonl' => [
        'name' => 'JSON→JSONL変換',
        'title' => 'JSONからJSONL（JSON Lines）への変換（オンライン）',
        'description' => 'JSON配列を1行1オブジェクトのJSON Linesに変換します。JSONLからJSON配列への変換もできます。',
        'faq' => [
            [
                'question' => 'JSONLとは？',
                'answer' => 'JSON Linesは1行に1つのJSON値を書くテキスト形式です。1行ずつ読めるため、ログ、データのエクスポート、機械学習のデータセットで使われます。',
            ],
            [
                'question' => 'JSONが配列でない場合は？',
                'answer' => '1つのオブジェクトは1行になります。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
            'invalid_line' => ':line行目のJSONが無効です',
        ],
    ],

    'toml-to-json' => [
        'name' => 'TOML→JSON変換',
        'title' => 'TOMLからJSONへの変換（オンライン）',
        'description' => 'TOMLの設定ファイルをJSONに変換します。テーブル、テーブルの配列、日付に対応しています。',
        'faq' => [
            [
                'question' => 'TOMLの日付はどう変換されますか？',
                'answer' => 'JSONには日付型がないため、ISO 8601形式の文字列になります。',
            ],
            [
                'question' => 'ファイルはアップロードされますか？',
                'answer' => 'いいえ。変換はブラウザー内で行われます。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なTOML',
            'location' => ':line行目、:column列目',
        ],
    ],

    'json-to-toml' => [
        'name' => 'JSON→TOML変換',
        'title' => 'JSONからTOMLへの変換（オンライン）',
        'description' => 'JSONを設定ファイル用のTOMLに変換します。入れ子のオブジェクトはテーブルになります。',
        'faq' => [
            [
                'question' => 'null値はどうなりますか？',
                'answer' => 'TOMLにはnullがないため、値がnullのキーは省かれます。',
            ],
            [
                'question' => 'JSONがオブジェクトでないといけないのはなぜ？',
                'answer' => 'TOML文書は常にキーのテーブルなので、JSONの最上位は配列や単一の値ではなくオブジェクトである必要があります。',
            ],
        ],
        'labels' => [
            'invalid' => '無効なJSON',
            'location' => ':line行目、:column列目',
            'needs_object' => '最上位はJSONオブジェクトにしてください（例：{"name": "app"}）。',
            'cannot_convert' => 'TOMLに変換できません',
        ],
    ],

    'html-to-jsx' => [
        'name' => 'HTML→JSX変換',
        'title' => 'ReactのためのHTML→JSX変換ツール',
        'description' => 'HTMLをReact用のJSXに変換します。className、htmlFor、styleオブジェクト、キャメルケース属性、自己終了タグに対応。',
        'faq' => [
            [
                'question' => '何が変わりますか？',
                'answer' => 'classはclassName、forはhtmlForに、インラインスタイルはオブジェクトに、tabindexなどの属性はキャメルケースになります。空要素は自己終了し、コメントはJSXコメントになります。',
            ],
            [
                'question' => 'HTMLは実行されますか？',
                'answer' => 'いいえ。不活性なテンプレート内で解析するので、スクリプトやイベントハンドラーは実行されません。',
            ],
        ],
    ],

    'markdown-table-generator' => [
        'name' => 'Markdown表ジェネレーター',
        'title' => 'ExcelやCSVからMarkdownの表を作成',
        'description' => 'Excel、Googleスプレッドシート、CSVのセルを貼り付けると、整列したMarkdownの表を作成します。',
        'faq' => [
            [
                'question' => 'どこで使えますか？',
                'answer' => 'GitHub、GitLab、Notion、ObsidianなどGitHub Flavored Markdownの表に対応したところで使えます。',
            ],
            [
                'question' => 'セル内の | はどうなりますか？',
                'answer' => '表が崩れないよう \\| にエスケープされます。',
            ],
        ],
        'labels' => [
            'empty' => '行が見つかりません',
            'column' => '列 :number',
        ],
    ],

    'latex-table-generator' => [
        'name' => 'LaTeX表ジェネレーター',
        'title' => 'ExcelやCSVからLaTeXの表を作成',
        'description' => 'スプレッドシートやCSVのセルを貼り付けると、特殊文字をエスケープしたLaTeXのtabularを作成します。',
        'faq' => [
            [
                'question' => '特殊文字は処理されますか？',
                'answer' => 'はい。&、%、$、#、_ などはエスケープされるので、そのままコンパイルできます。',
            ],
            [
                'question' => '罫線を消せますか？',
                'answer' => 'はい。「罫線」をオフにすると、見出しの下だけに線を引いたシンプルな表になります。',
            ],
        ],
        'labels' => [
            'empty' => '行が見つかりません',
            'caption' => '表のキャプション',
        ],
    ],

    'inches-to-pixels' => [
        'name' => 'インチ→ピクセル変換',
        'title' => 'インチとピクセルの相互変換ツール',
        'description' => '任意のDPIでインチとピクセルを相互に変換します。画面、印刷、画像サイズの計算に。',
        'faq' => [
            [
                'question' => 'DPIはいくつにすべき？',
                'answer' => 'CSSやほとんどの画面は96、古いMacや一部のデザインツールは72、印刷は300です。',
            ],
            [
                'question' => '複数の値を変換できますか？',
                'answer' => 'はい。1行に1つずつ入力してください。',
            ],
        ],
        'labels' => [
            'invalid_dpi' => 'DPIは0より大きくしてください',
            'invalid' => '数値ではありません：:value',
        ],
    ],

    'roman-numeral-converter' => [
        'name' => 'ローマ数字変換',
        'title' => 'ローマ数字変換・タトゥー用の日付変換',
        'description' => '数字とローマ数字を相互に変換します。日付をタトゥーや刻印用のローマ数字にすることもできます。',
        'faq' => [
            [
                'question' => '日付をローマ数字で書くには？',
                'answer' => '2020.12.25 のようにドット、スラッシュ、ハイフンで区切って入力します。各部分が変換され、区切り文字は残ります：MMXX.XII.XXV。',
            ],
            [
                'question' => '最大の数は？',
                'answer' => '標準的なローマ数字で書ける最大の数、3999（MMMCMXCIX）です。',
            ],
        ],
        'labels' => [
            'range' => ':value は範囲外です。ローマ数字は1〜3999です。',
            'invalid' => '数字またはローマ数字ではありません：:value',
        ],
    ],

    'playback-speed-calculator' => [
        'name' => '再生速度計算',
        'title' => '動画・ポッドキャストの再生速度計算ツール',
        'description' => '動画、講座、ポッドキャストを1.25倍、1.5倍、2倍などで再生したときの時間を計算します。',
        'faq' => [
            [
                'question' => 'どの時間形式を入力できますか？',
                'answer' => '1:23:45、23:45、秒数、または 1h 20m 30s です。',
            ],
            [
                'question' => 'プレイリスト全体を計算できますか？',
                'answer' => '1行に1つずつ時間を入力すると、それぞれの再生時間が表示されます。',
            ],
        ],
        'labels' => [
            'invalid' => '時間として読めません：:value',
            'saves' => ':time 短縮',
            'adds' => ':time 延長',
        ],
    ],

    'json-multiline-string' => [
        'name' => 'JSON複数行文字列',
        'title' => 'JSON複数行文字列変換 - テキストをJSON用にエスケープ',
        'description' => '複数行のテキストを \\n とエスケープ済みの引用符を含むJSON文字列に変換します。逆変換もできます。',
        'faq' => [
            [
                'question' => 'JSONの文字列が複数行にできないのはなぜ？',
                'answer' => 'JSONでは文字列内に改行を直接書けません。改行は \\n、引用符は \\" と書く必要があります。',
            ],
            [
                'question' => '元に戻せますか？',
                'answer' => 'はい。「デコード」を選ぶか「入れ替え」を押すと、JSON文字列を通常のテキストに戻せます。',
            ],
        ],
        'labels' => [
            'invalid' => '有効なJSON文字列ではありません',
        ],
    ],

    'multiline-to-single-line' => [
        'name' => '複数行を1行に',
        'title' => '複数行を1行に変換（オンライン）',
        'description' => '複数の行をスペース、カンマなどの区切り文字で1行につなげます。',
        'faq' => [
            [
                'question' => 'カンマ区切りのリストを作れますか？',
                'answer' => 'はい。区切り文字で「カンマ」または「カンマ＋スペース」を選んでください。',
            ],
            [
                'question' => '「行の空白を除去」とは？',
                'answer' => '各行の前後の空白を取り除き、空行を削除します。',
            ],
        ],
    ],

    'small-text-generator' => [
        'name' => '小さい文字ジェネレーター',
        'title' => '小さい文字ジェネレーター - スモールキャップ・上付き・下付き',
        'description' => 'スモールキャップ、上付き文字、下付き文字で小さな文字を作ります。どこにでも貼り付けられます。',
        'faq' => [
            [
                'question' => '変わらない文字があるのはなぜ？',
                'answer' => 'Unicodeにはすべての文字の小さい版があるわけではなく、特に下付き文字は限られています。該当がない文字はそのまま残ります。',
            ],
            [
                'question' => 'どこで使えますか？',
                'answer' => 'SNSのプロフィール、ユーザー名、チャット、文書などで使えます。フォントではなくUnicodeのテキストです。',
            ],
        ],
        'labels' => [
            'small_caps' => 'スモールキャップ',
            'superscript' => '上付き文字',
            'subscript' => '下付き文字',
        ],
    ],

    'vertical-text-generator' => [
        'name' => '縦書きジェネレーター',
        'title' => '縦書きテキストジェネレーター',
        'description' => 'テキストを上から下へ縦書きにします。各行が1列になり、左から右、または右から左に並べられます。',
        'faq' => [
            [
                'question' => '複数の列を作るには？',
                'answer' => '各列を入力欄の別の行に書いてください。',
            ],
            [
                'question' => '日本語や中国語に対応していますか？',
                'answer' => 'はい。「右から左」を選ぶと伝統的な縦書きになります。',
            ],
        ],
    ],

    'glitch-text-generator' => [
        'name' => 'グリッチ文字ジェネレーター',
        'title' => 'グリッチ文字ジェネレーター - 不気味なザルゴテキスト',
        'description' => 'Unicodeの結合文字を重ねて、不気味なグリッチ（ザルゴ）テキストを作ります。コピーしてどこにでも貼り付けられます。',
        'faq' => [
            [
                'question' => 'グリッチ文字の仕組みは？',
                'answer' => '各文字の上・中・下にUnicodeの結合文字を追加します。重なった記号が周りの行にはみ出します。',
            ],
            [
                'question' => 'どこでも表示されますか？',
                'answer' => '多くのアプリで表示されますが、結合文字を制限・削除するサイトもあります。強さを「弱」にすると表示されやすくなります。',
            ],
        ],
    ],

    'readability-score' => [
        'name' => '読みやすさスコア',
        'title' => 'Flesch-Kincaid学年レベル・読みやすさ計算',
        'description' => '英語の文章のFlesch Reading EaseスコアとFlesch-Kincaid学年レベルを計算します。',
        'faq' => [
            [
                'question' => '良いスコアの目安は？',
                'answer' => '一般向けなら、Reading Easeが60以上、または学年レベルが8以下を目指しましょう。',
            ],
            [
                'question' => '他の言語でも使えますか？',
                'answer' => 'これらの式は英語用です。他の言語では結果を信頼できません。',
            ],
        ],
        'labels' => [
            'no_words' => '英語の文章を入力してください',
            'reading_ease' => 'Flesch Reading Ease',
            'grade_level' => 'Flesch-Kincaid学年レベル',
            'sentences' => '文の数',
            'words' => '単語数',
            'syllables' => '音節数',
            'words_per_sentence' => '1文あたりの単語数',
            'syllables_per_word' => '1単語あたりの音節数',
            'very_easy' => 'とても易しい',
            'easy' => '易しい',
            'fairly_easy' => 'やや易しい',
            'standard' => '標準',
            'fairly_difficult' => 'やや難しい',
            'difficult' => '難しい',
            'very_difficult' => 'とても難しい',
        ],
    ],

    'random-color-generator' => [
        'name' => 'ランダムカラー生成',
        'title' => 'ランダムカラージェネレーター - HEX・RGB・HSL',
        'description' => 'HEX、RGB、HSLでランダムな色を作ります。すべての色、またはパステル・ビビッド・ダークから選べます。',
        'faq' => [
            [
                'question' => '色はどう選ばれますか？',
                'answer' => '選んだトーンの範囲内で、色相・彩度・明度をランダムに決めます。',
            ],
            [
                'question' => '1色だけコピーできますか？',
                'answer' => 'はい。色見本をクリックすると値をコピーできます。',
            ],
        ],
    ],

    'memorable-password-generator' => [
        'name' => '覚えやすいパスワード生成',
        'title' => '覚えやすいパスワード生成 - ランダムなパスフレーズ',
        'description' => 'ランダムな英単語を組み合わせて、覚えやすく入力しやすい強力なパスワードを作ります。',
        'faq' => [
            [
                'question' => 'このパスワードは安全ですか？',
                'answer' => '十分な長さがあれば安全です。1単語で約8.8ビットのランダム性があり、5単語と数字で約51ビットになります。重要なアカウントには6単語以上を使いましょう。',
            ],
            [
                'question' => 'パスワードはどこかに送信されますか？',
                'answer' => 'いいえ。ブラウザーの安全な乱数生成器でその場で作られます。',
            ],
        ],
        'labels' => [
            'strength' => '各パスワードのランダム性は約 :bits ビットです。',
        ],
    ],

    'username-generator' => [
        'name' => 'ユーザー名ジェネレーター',
        'title' => 'ゲームやTwitch用のランダムなユーザー名ジェネレーター',
        'description' => 'ゲーム、Twitch、SNS、テスト用アカウントのためのユニークなユーザー名を作ります。',
        'faq' => [
            [
                'question' => '名前はどう作られますか？',
                'answer' => 'ランダムな英語の形容詞と名詞を組み合わせ、必要なら数字を加えてよりユニークにします。',
            ],
            [
                'question' => 'その名前は使えますか？',
                'answer' => 'ランダムに作っているので、使いたいサイトで空いているか確認してください。',
            ],
        ],
    ],

    'yes-or-no-generator' => [
        'name' => 'Yes/No ジェネレーター',
        'title' => 'Yes or No ジェネレーター - ランダムに決める',
        'description' => '決められないときに、ランダムに「はい」か「いいえ」を答えます。「たぶん」も選べます。',
        'faq' => [
            [
                'question' => '本当にランダムですか？',
                'answer' => 'はい。どの答えも同じ確率で、ブラウザーの安全な乱数生成器で選ばれます。',
            ],
            [
                'question' => '「たぶん」と答えることはできますか？',
                'answer' => 'はい。「「たぶん」を含める」をオンにしてください。',
            ],
        ],
        'labels' => [
            'yes' => 'はい',
            'no' => 'いいえ',
            'maybe' => 'たぶん',
        ],
    ],

    'truth-or-dare-generator' => [
        'name' => '真実か挑戦かジェネレーター',
        'title' => '真実か挑戦か（Truth or Dare）ジェネレーター',
        'description' => 'パーティーやゲームの夜に使える、ランダムな質問と挑戦を出します。家族でも楽しめる内容です。',
        'faq' => [
            [
                'question' => '家族でも遊べますか？',
                'answer' => 'はい。友達や家族で楽しめる質問と挑戦だけです。',
            ],
            [
                'question' => '何語で表示されますか？',
                'answer' => '質問と挑戦は英語です。',
            ],
        ],
        'labels' => [
            'truth' => '真実',
            'dare' => '挑戦',
        ],
    ],

    'random-tongue-twister' => [
        'name' => 'ランダム早口言葉',
        'title' => '英語の早口言葉ジェネレーター',
        'description' => '英語の定番の早口言葉をランダムに表示します。発音の練習や友達との勝負に。',
        'faq' => [
            [
                'question' => 'どう使えばいいですか？',
                'answer' => 'それぞれを3回、だんだん速く言ってみましょう。発音練習やスピーチ前のウォーミングアップに最適です。',
            ],
            [
                'question' => '何語ですか？',
                'answer' => '定番の英語の早口言葉です。',
            ],
        ],
    ],

    'random-proverb-generator' => [
        'name' => 'ランダムことわざ',
        'title' => '英語のことわざジェネレーター',
        'description' => '英語の伝統的なことわざをランダムに表示します。ひらめき、学習、文章のヒントに。',
        'faq' => [
            [
                'question' => 'ことわざの出典は？',
                'answer' => 'よく知られた英語の伝統的なことわざです。',
            ],
            [
                'question' => '別のことわざを出せますか？',
                'answer' => 'はい。「生成」をクリックしてください。',
            ],
        ],
    ],

    'random-trivia-generator' => [
        'name' => 'ランダム雑学クイズ',
        'title' => '答え付きランダム雑学クイズ',
        'description' => 'クイズ大会やゲームの夜に使える、答え付きの一般教養クイズをランダムに出します。',
        'faq' => [
            [
                'question' => 'どんな分野がありますか？',
                'answer' => '科学、地理、自然、人体、数字などです。',
            ],
            [
                'question' => '何語ですか？',
                'answer' => '問題は英語です。',
            ],
        ],
        'labels' => [
            'question' => '問題',
            'answer' => '答え',
        ],
    ],

    'random-word-generator' => [
        'name' => 'ランダム単語ジェネレーター',
        'title' => 'ランダム単語ジェネレーター - 英語・フランス語・スペイン語',
        'description' => '英語の名詞・形容詞・動詞、または意味付きのフランス語・スペイン語の単語をランダムに表示します。',
        'faq' => [
            [
                'question' => 'ランダムな単語は何に使えますか？',
                'answer' => 'お絵描きや文章のお題、言葉遊び、名前、語学学習などに使えます。',
            ],
            [
                'question' => 'フランス語とスペイン語には訳がありますか？',
                'answer' => 'はい。各単語の後ろに英語の意味を括弧で表示します。',
            ],
        ],
    ],

    'random-japanese-name-generator' => [
        'name' => 'ランダム日本人名ジェネレーター',
        'title' => '漢字付きランダム日本人名ジェネレーター',
        'description' => 'よくある名字と名前から、漢字とローマ字の読みでランダムな日本人の名前を作ります。',
        'faq' => [
            [
                'question' => '実在する日本の名前ですか？',
                'answer' => 'はい。よくある名字と人気の名前を組み合わせています。',
            ],
            [
                'question' => 'なぜ名字が先なのですか？',
                'answer' => '日本語では名字が先です。括弧内のローマ字は英語圏で一般的な名前→名字の順にしています。',
            ],
        ],
    ],

    'fantasy-name-generator' => [
        'name' => 'ファンタジー名ジェネレーター',
        'title' => 'ファンタジー名ジェネレーター - ドワーフ・魔法使い・吸血鬼・D&D',
        'description' => 'エルフ、ドワーフ、魔法使い、吸血鬼、ドラゴンボーン、ティーフリング、神などファンタジーキャラクターの名前を作ります。',
        'faq' => [
            [
                'question' => '名前はユニークですか？',
                'answer' => '音節と称号を組み合わせているので、たくさんの新しい組み合わせが出ます。',
            ],
            [
                'question' => 'ゲームや本に使えますか？',
                'answer' => 'はい。生成された名前なので自由に使えます。',
            ],
        ],
    ],

    'place-name-generator' => [
        'name' => '地名ジェネレーター',
        'title' => 'ファンタジーの町・王国・学校名ジェネレーター',
        'description' => '町、王国、名所、魔法学校、学校の名前と、物語の舞台のアイデアを作ります。',
        'faq' => [
            [
                'question' => '物語の舞台とは？',
                'answer' => '「百年雨が降っていない空中都市」のような、物語の舞台を1行で表したアイデアです。',
            ],
            [
                'question' => 'ゲームや本に使えますか？',
                'answer' => 'はい。生成された名前なので自由に使えます。',
            ],
        ],
    ],

    'book-title-generator' => [
        'name' => '本のタイトルジェネレーター',
        'title' => '本のタイトルジェネレーター - ファンタジー・ミステリー・恋愛・SF',
        'description' => 'ファンタジー、ミステリー、恋愛、SF、スリラーの物語のタイトル案を作ります。',
        'faq' => [
            [
                'question' => '実在する本のタイトルですか？',
                'answer' => 'いいえ。テンプレートから作っていますが、短いタイトルは既存の本と重なることがあります。',
            ],
            [
                'question' => 'ジャンルを選べますか？',
                'answer' => 'はい。「すべて」を選ぶといろいろなジャンルが混ざります。',
            ],
        ],
    ],

    'halloween-costume-generator' => [
        'name' => 'ハロウィン仮装ジェネレーター',
        'title' => 'ハロウィン仮装アイデアジェネレーター',
        'description' => '1人用やグループ用のハロウィン仮装のアイデアをランダムに出します。',
        'faq' => [
            [
                'question' => 'どんなアイデアが出ますか？',
                'answer' => '「ディスコ風の吸血鬼」や「眠そうなミイラ」のように、定番キャラクターにひねりを加えたアイデアです。',
            ],
            [
                'question' => 'グループ仮装もありますか？',
                'answer' => 'はい。「グループ仮装」をオンにすると、友達や家族向けのアイデアが出ます。',
            ],
        ],
    ],

    'random-sports-generator' => [
        'name' => 'ランダムスポーツ',
        'title' => 'ランダムスポーツジェネレーター',
        'description' => 'ゲーム、体育の授業、お絵描きのお題、新しい挑戦のためにスポーツをランダムに選びます。',
        'faq' => [
            [
                'question' => 'スポーツはいくつありますか？',
                'answer' => 'アーチェリーからヨガまで60種類以上です。',
            ],
            [
                'question' => '重複なしで選べますか？',
                'answer' => 'はい。1回のリストで同じスポーツは出ません。',
            ],
        ],
    ],

    'length-converter' => [
        'name' => '長さ変換',
        'title' => '長さ変換：メートル、フィート、インチ、マイルなど',
        'description' => 'ミリメートル、センチメートル、メートル、キロメートル、インチ、フィート、ヤード、マイル、海里など、メートル法とヤード・ポンド法の長さを変換します。',
        'faq' => [
            [
                'question' => '1インチは何センチですか？',
                'answer' => 'ちょうど2.54 cmです。1959年から1インチは25.4 mmと定義されています。',
            ],
            [
                'question' => '1つのリストで単位を混ぜられますか？',
                'answer' => 'はい。「6 ft」「12 in」のように数値の後に単位を書くと、その行はその単位から変換されます。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'weight-converter' => [
        'name' => '重さ変換',
        'title' => '重さ変換：キログラム、ポンド、オンス、ストーンなど',
        'description' => 'グラム、キログラム、トン、オンス、ポンド、ストーン、米トン、英トン、カラットの間で重さ（質量）を変換します。',
        'faq' => [
            [
                'question' => '1キログラムは何ポンドですか？',
                'answer' => '約2.2046ポンドです。1ポンドはちょうど0.45359237 kgです。',
            ],
            [
                'question' => '米トンと英トンの違いは？',
                'answer' => '米トン（ショートトン）は2,000ポンドで約907 kg、英トン（ロングトン）は2,240ポンドで約1,016 kgです。メートル法のトンは1,000 kgです。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'volume-converter' => [
        'name' => '体積変換',
        'title' => '体積変換：リットル、ガロン、カップ、液量オンスなど',
        'description' => 'ミリリットル、リットル、立方メートル、小さじ、大さじ、カップ、パイント、クォート、米ガロン・英ガロンの間で体積を変換します。',
        'faq' => [
            [
                'question' => '米ガロンと英ガロンは同じですか？',
                'answer' => '違います。米ガロンは約3.785 L、英（インペリアル）ガロンは約4.546 Lです。パイントや液量オンスも異なります。',
            ],
            [
                'question' => 'カップはどの基準ですか？',
                'answer' => '米国の慣用カップ（米ガロンの1/16、約236.6 mL）です。日本の1カップ（200 mL）とは異なります。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'area-converter' => [
        'name' => '面積変換',
        'title' => '面積変換：平方メートル、平方フィート、エーカー、ヘクタールなど',
        'description' => '平方ミリメートル、平方センチメートル、平方メートル、平方キロメートル、ヘクタール、平方インチ、平方フィート、平方ヤード、平方マイル、エーカーの間で面積を変換します。',
        'faq' => [
            [
                'question' => '1平方メートルは何平方フィートですか？',
                'answer' => '約10.764平方フィートです。',
            ],
            [
                'question' => '1エーカーはどのくらいの広さですか？',
                'answer' => '43,560平方フィート、約4,047 m²（約0.405ヘクタール）です。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'time-converter' => [
        'name' => '時間変換',
        'title' => '時間の単位変換：秒、分、時間、日、年など',
        'description' => 'ナノ秒、ミリ秒、秒、分、時間、日、週、月、年、10年、世紀の間で時間の長さを変換します。',
        'faq' => [
            [
                'question' => '1か月や1年は何日として計算しますか？',
                'answer' => 'グレゴリオ暦の平均である1年＝365.2425日、1か月＝その12分の1（約30.44日）です。正確な暦の期間には日を使ってください。',
            ],
            [
                'question' => 'タイムスタンプを日付に変換できますか？',
                'answer' => 'それにはUnixタイムスタンプ変換を使ってください。このツールは時間の長さを変換します。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'temperature-converter' => [
        'name' => '温度変換',
        'title' => '温度変換：摂氏、華氏、ケルビン、ランキン',
        'description' => '摂氏（°C）、華氏（°F）、ケルビン（K）、ランキン度（°R）の間で温度を変換します。',
        'faq' => [
            [
                'question' => '摂氏から華氏への計算式は？',
                'answer' => '°F = °C × 9/5 + 32 です。たとえば20 °Cは68 °Fです。',
            ],
            [
                'question' => 'マイナスの温度も変換できますか？',
                'answer' => 'はい。「-40」のようにマイナス記号を付けて入力します。-40度で摂氏と華氏は一致します。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'speed-converter' => [
        'name' => '速度変換',
        'title' => '速度変換：km/h、mph、m/s、ノット、マッハ',
        'description' => 'メートル毎秒、キロメートル毎時、マイル毎時、ノット、フィート毎秒、マッハの間で速さを変換します。',
        'faq' => [
            [
                'question' => 'km/hをmphに変換するには？',
                'answer' => '1.609344で割ります。たとえば100 km/hは約62.14 mphです。',
            ],
            [
                'question' => 'ここでのマッハ1はどの速さですか？',
                'answer' => '20 °Cの乾燥空気中の音速である343 m/sです。実際の値は気温や高度で変わります。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'data-storage-converter' => [
        'name' => 'データ容量変換',
        'title' => 'データ容量変換：バイト、KB、MB、GB、TB、GiB',
        'description' => 'ビット、バイト、キロバイト、メガバイト、ギガバイト、テラバイトと、その2進版のKiB、MiB、GiB、TiBの間でファイルやディスクのサイズを変換します。',
        'faq' => [
            [
                'question' => '1 TBのドライブが約931 GBと表示されるのはなぜ？',
                'answer' => 'メーカーは10進単位（1 TB＝10¹²バイト）を使い、多くのOSは2進単位（1 TiB＝2⁴⁰バイト）で表示するためです。1 TBは約0.909 TiBで、「931 GB」と表示されます。',
            ],
            [
                'question' => 'bとBの違いは？',
                'answer' => '小文字のbはビット、大文字のBはバイト（8ビット）です。通信速度はふつうビットで表します。',
            ],
        ],
        'labels' => [
            'invalid' => '数値ではありません: :value',
            'invalid_unit' => '不明な単位: :value',
            'unknown_unit' => '変換元と変換先の単位を選んでください',
        ],
    ],

    'currency-converter' => [
        'name' => '通貨換算ツール',
        'title' => '通貨換算：USD・EUR・GBP・JPY・VNDなど60通貨',
        'description' => '米ドル、ユーロ、ポンド、円、ベトナムドンなど60の通貨を、毎日更新される為替レートで換算します。',
        'faq' => [
            [
                'question' => '為替レートはどのくらいの頻度で更新されますか？',
                'answer' => '1日1回です。買値と売値の中間である仲値なので、銀行やカードでは少し異なるレートが適用されることがあります。',
            ],
            [
                'question' => '換算結果を共有できますか？',
                'answer' => 'はい。ページのアドレスに金額と通貨が含まれるので、ブックマークしたりリンクを送ったりできます。',
            ],
        ],
        'labels' => [
            'amount' => '金額',
            'rate_updated' => '仲値 · :date 更新',
            'common_amounts' => 'よく使う金額',
            'other_currencies' => 'ほかの通貨では',
            'invalid' => '金額ではありません: :value',
            'rates_unavailable' => '為替レートを読み込めませんでした。接続を確認してもう一度お試しください。',
        ],
    ],

    'etsy-fee-calculator' => [
        'name' => 'Etsy手数料計算ツール',
        'title' => 'Etsy手数料計算ツール - Etsyの手数料・利益・損益分岐価格',
        'description' => 'Etsyの出品手数料、取引手数料、決済手数料、オフサイト広告手数料を計算し、販売ごとの利益と利益率を確認できます。',
        'faq' => [
            [
                'question' => 'Etsyでは1件の販売につきどのような手数料がかかりますか?',
                'answer' => '出品手数料$0.20、商品価格と送料に対する取引手数料6.5%、そして決済手数料(米国では3% + $0.25)がかかります。広告経由で売れた場合は、オフサイト広告手数料として12%または15%が加算されます。',
            ],
            [
                'question' => 'コストには何を入力すればよいですか?',
                'answer' => '商品にかかる費用すべてです。材料費、梱包費、自分で負担する送料などを入力してください。該当しない場合は、送料やコストを0のままにしてください。',
            ],
            [
                'question' => '損益分岐価格とは何ですか?',
                'answer' => 'その販売でEtsyの手数料とご自身のコストをすべてまかなえる最低の商品価格で、利益がちょうどゼロになる価格です。',
            ],
            [
                'question' => '手数料は常に正確ですか?',
                'answer' => 'Etsyが公表している標準料率に基づいています。国によっては規制運営手数料や通貨換算手数料が加わる場合があり、消費税は含まれていません。最終的な金額はEtsyのお支払いアカウントでご確認ください。',
            ],
        ],
        'fields' => [
            'price' => '商品価格',
            'shipping' => '請求する送料',
            'costs' => 'コスト',
        ],
        'labels' => [
            'order_total' => '注文合計',
            'total_fees' => '手数料合計',
            'of_order' => '注文額の:percent',
            'costs' => 'コスト',
            'profit' => '利益',
            'margin' => '利益率',
            'break_even' => '損益分岐価格',
            'break_even_hint' => '損失が出ない最低価格',
            'listing_fee' => '出品手数料',
            'transaction_fee' => '取引手数料',
            'processing_fee' => '決済手数料',
            'offsite_ads_fee' => 'オフサイト広告',
        ],
    ],

    'shopify-fee-calculator' => [
        'name' => 'Shopify手数料計算ツール',
        'title' => 'Shopify手数料計算ツール - 取引手数料と注文ごとの利益',
        'description' => 'ベーシック、グロース、アドバンスの各プランにおけるShopifyペイメントのカード手数料とサードパーティ取引手数料を計算し、注文ごとの利益を確認できます。',
        'faq' => [
            [
                'question' => 'Shopifyでは1件の販売につきいくらかかりますか?',
                'answer' => '米国でShopifyペイメントを使う場合、オンラインのカード決済手数料はベーシックが2.9% + $0.30、グロースが2.7% + $0.30、アドバンスが2.5% + $0.30です。',
            ],
            [
                'question' => 'サードパーティ取引手数料とは何ですか?',
                'answer' => 'PayPalなど他の決済サービスを利用する場合、決済サービス自体の手数料とは別に、Shopifyの手数料がベーシックで2%、グロースで1%、アドバンスで0.6%かかります。',
            ],
            [
                'question' => '月額プラン料金は含まれていますか?',
                'answer' => 'いいえ。このツールには各注文にかかる手数料が表示されます。月額プラン料金を注文件数で割ると、1注文あたりの費用がわかります。',
            ],
        ],
        'fields' => [
            'price' => '商品価格',
            'shipping' => '請求する送料',
            'costs' => 'コスト',
        ],
        'labels' => [
            'order_total' => '注文合計',
            'total_fees' => '手数料合計',
            'of_order' => '注文額の:percent',
            'costs' => 'コスト',
            'profit' => '利益',
            'margin' => '利益率',
            'break_even' => '損益分岐価格',
            'break_even_hint' => '損失が出ない最低価格',
            'card_fee' => 'カード手数料',
            'third_party_fee' => 'サードパーティ手数料',
            'paypal_fee' => 'PayPal手数料',
            'gateway_note' => '決済代行会社独自の手数料は含まれていません。',
        ],
    ],

    'ebay-fee-calculator' => [
        'name' => 'eBay手数料計算ツール',
        'title' => 'eBay手数料計算ツール - 落札手数料と利益',
        'description' => 'eBayの落札手数料、注文ごとの手数料、プロモートリスティングの費用を計算し、利益と損益分岐価格を確認できます。',
        'faq' => [
            [
                'question' => 'eBayの落札手数料はいくらですか?',
                'answer' => '米国のほとんどのカテゴリでは、購入者が支払う合計額の13.6%(7,500ドルまで)、それを超える部分は2.35%です。カテゴリによって料率が異なる場合があるため、料率は変更できます。',
            ],
            [
                'question' => '注文ごとの手数料とは何ですか?',
                'answer' => '10ドル以下の注文は0.30ドル、それより高額の注文は0.40ドルです。',
            ],
            [
                'question' => 'プロモートリスティングはどのように計算されますか?',
                'answer' => '広告料率を入力してください。プロモート経由の販売は注文合計に対して課金されるため、本ツールも注文合計に対して計算します。',
            ],
            [
                'question' => '消費税は含まれていますか?',
                'answer' => 'いいえ。eBayは徴収した消費税にも落札手数料を課すため、実際の手数料はやや高くなる場合があります。',
            ],
        ],
        'fields' => [
            'price' => '商品価格',
            'shipping' => '請求する送料',
            'costs' => 'コスト',
        ],
        'labels' => [
            'order_total' => '注文合計',
            'total_fees' => '手数料合計',
            'of_order' => '注文額の:percent',
            'costs' => 'コスト',
            'profit' => '利益',
            'margin' => '利益率',
            'break_even' => '損益分岐価格',
            'break_even_hint' => '損失が出ない最低価格',
            'final_value_fee' => '落札手数料',
            'per_order_fee' => '注文ごとの手数料',
            'promoted_fee' => 'プロモートリスティング',
        ],
    ],

    'paypal-fee-calculator' => [
        'name' => 'PayPal手数料計算ツール',
        'title' => 'PayPal手数料計算ツール - 手数料と請求額の算出',
        'description' => 'PayPalが決済から差し引く金額や、手数料を引いた後に正確な金額を受け取るために請求すべき金額を確認できます。',
        'faq' => [
            [
                'question' => 'PayPalの手数料はいくらですか?',
                'answer' => '米国では、PayPalチェックアウト決済が3.49%+0.49ドル、カード決済が2.99%+0.49ドル、商品・サービスの支払いが2.99%です。国際取引では1.5%が加算されます。',
            ],
            [
                'question' => '指定した金額を受け取るにはどうすればよいですか?',
                'answer' => '「請求する金額」を選び、受け取りたい金額を入力してください。手数料を差し引いたあとでその金額を受け取れるよう、請求すべき金額を計算します。',
            ],
            [
                'question' => 'どの支払いタイプを選べばよいですか?',
                'answer' => '自分のウェブサイトのPayPalボタンで支払ってもらう場合は「PayPalチェックアウト」、PayPal経由でカード決済してもらう場合は「カード決済」、PayPalアカウントから送金してもらう場合は「商品・サービス」を選んでください。',
            ],
        ],
        'fields' => [
            'amount' => '支払金額',
            'target' => '受け取りたい金額',
        ],
        'labels' => [
            'payment' => '支払い',
            'fee' => 'PayPal手数料',
            'you_receive' => '受取額',
            'request' => '請求する金額',
        ],
    ],

    'profit-margin-calculator' => [
        'name' => '利益率計算ツール',
        'title' => '利益率計算ツール - 利益率・マークアップ・販売価格',
        'description' => '原価と販売価格から利益・利益率・マークアップを計算できます。目標の利益率やマークアップから販売価格を求めることもできます。',
        'faq' => [
            [
                'question' => '利益率とマークアップの違いは何ですか?',
                'answer' => '利益率は販売価格に対する利益の割合、マークアップは原価に対する利益の割合です。原価$40の商品を$100で販売した場合、利益率は60%、マークアップは150%になります。',
            ],
            [
                'question' => '目標の利益率から販売価格を求めるには?',
                'answer' => '「利益率から価格を算出」を選び、原価と希望する利益率を入力してください。販売価格は 原価 ÷ (1 − 利益率) で求められます。',
            ],
            [
                'question' => 'なぜ利益率を100%にできないのですか?',
                'answer' => '利益率100%は商品の原価がゼロであることを意味するため、実際の原価からはどんな価格でも100%に到達できません。',
            ],
        ],
        'fields' => [
            'cost' => '原価',
            'price' => '販売価格',
            'margin' => '目標利益率',
            'markup' => '目標マークアップ',
        ],
        'labels' => [
            'margin_too_high' => '利益率は100%未満にしてください',
            'cost' => '原価',
            'price' => '価格',
            'profit' => '利益',
            'margin' => '利益率',
            'markup' => 'マークアップ',
        ],
    ],

    'loan-calculator' => [
        'name' => 'ローン計算ツール',
        'title' => 'ローン計算ツール - 毎月の返済額・利息・完済までの期間',
        'description' => 'ローンの毎月の返済額、利息総額、支払総額を計算し、繰り上げ返済で返済期間がどれだけ短くなるかも確認できます。',
        'faq' => [
            [
                'question' => '毎月の返済額はどのように計算されますか?',
                'answer' => '標準的な元利均等返済の式を使用します。返済額 = P × r ÷ (1 − (1 + r)^−n)。P は借入額、r は月利(年利 ÷ 12)、n は返済月数です。',
            ],
            [
                'question' => '毎月の追加返済をするとどうなりますか?',
                'answer' => '追加した金額はすべて元本の返済に充てられるため、毎月発生する利息が減ります。その結果、完済が早まり、総支払額も少なくなります。',
            ],
            [
                'question' => '手数料、保険、税金は含まれますか?',
                'answer' => 'いいえ。固定金利での元本と利息のみが対象です。ローン手数料、保険、固定資産税などは別途加算してください。',
            ],
            [
                'question' => '金利が0%の場合はどうなりますか?',
                'answer' => '借入額を返済月数で割った金額になり、利息はかかりません。',
            ],
        ],
        'fields' => [
            'amount' => '借入額',
            'rate' => '年利',
            'term_years' => '返済期間(年)',
            'term_months' => '返済期間(月)',
            'extra' => '毎月の追加返済額',
        ],
        'labels' => [
            'term_required' => '返済期間は1か月以上で入力してください',
            'term_too_long' => '返済期間は最大100年までです',
            'monthly_payment' => '毎月の返済額',
            'includes_extra' => 'うち追加返済額 :amount を含む',
            'total_interest' => '利息総額',
            'of_total' => '支払総額の :percent',
            'interest_saved' => '利息を :amount 節約',
            'total_paid' => '支払総額',
            'payoff_time' => '完済までの期間',
            'payments' => '毎月 :count 回の返済',
            'time_saved' => ':time 短縮',
            'principal' => '借入額',
            'interest' => '利息',
            'note' => '金利は固定、返済は毎月、手数料なしを前提としています。',
        ],
    ],

    'mortgage-calculator' => [
        'name' => '住宅ローン計算ツール',
        'title' => '住宅ローン計算ツール - 税金・保険料込みの毎月の返済額',
        'description' => '物件価格、頭金、金利、返済期間から毎月の住宅ローン返済額を計算します。固定資産税、保険料、管理費(HOA)も含められます。',
        'faq' => [
            [
                'question' => '毎月の返済額には何が含まれますか?',
                'answer' => 'ローンの元金と利息に、年間の固定資産税と住宅保険料の12分の1、さらに毎月のHOA会費(管理費)がある場合はその金額を加えた額です。',
            ],
            [
                'question' => '頭金はいくら必要ですか?',
                'answer' => '金融機関やローンの種類によって異なります。通常は民間住宅ローン保険(PMI)を避けられるため20%が一般的ですが、それより少なくても借りられるローンは多くあります。',
            ],
            [
                'question' => 'PMIは含まれていますか?',
                'answer' => 'いいえ。頭金が20%未満の場合、金融機関がPMIを追加することがあります。含めたい場合は、その年間費用を住宅保険料の欄に加えてください。',
            ],
            [
                'question' => '変動金利型ローンにも使えますか?',
                'answer' => '返済期間を通じて金利が固定であると仮定して計算します。変動金利型ローンの場合は、現在の金利での返済額のみが表示されます。',
            ],
        ],
        'fields' => [
            'price' => '物件価格',
            'down_payment' => '頭金',
            'rate' => '年利',
            'term_years' => 'ローン期間(年)',
            'property_tax' => '年間の固定資産税',
            'insurance' => '年間の住宅保険料',
            'hoa' => '月額HOA会費',
        ],
        'labels' => [
            'down_payment_too_high' => '頭金は最大100%までです',
            'term_required' => 'ローン期間は1年以上で入力してください',
            'monthly_payment' => '毎月の返済額',
            'principal_interest' => '元金と利息',
            'of_payment' => '返済額の:percent',
            'loan_amount' => '借入額',
            'down_payment_amount' => '頭金 :amount',
            'total_interest' => '利息総額',
            'over_term' => ':count回の毎月返済の合計',
            'property_tax' => '固定資産税',
            'insurance' => '住宅保険料',
            'hoa' => 'HOA会費',
            'taxes_fees' => '税金・保険料・HOA',
            'note' => '金利は固定と仮定しています。PMIと諸費用は含まれていません。',
        ],
    ],

    'compound-interest-calculator' => [
        'name' => '複利計算ツール',
        'title' => '複利計算ツール - 貯蓄・投資の増え方をシミュレーション',
        'description' => '初期金額と毎月の積立が複利でどう増えるかを確認できます。複利の計算は年次、四半期、月次、日次から選べます。',
        'faq' => [
            [
                'question' => '複利とは何ですか?',
                'answer' => '利息が元本に加わり、その利息自体にも利息がつく仕組みです。時間がたつほど、利息にかかる利息が積立額よりも速く増えていきます。',
            ],
            [
                'question' => '複利の計算頻度を変えると何が変わりますか?',
                'answer' => '利息が元本に組み入れられる頻度が変わります。頻度が高いほど、同じ利率でも受け取る利息は増えます。月複利で7%なら、実質年利は7.23%になります。',
            ],
            [
                'question' => '積立はいつ加算されますか?',
                'answer' => '毎月末です。そのため、各積立額は残りの月数分の利息を受け取ります。',
            ],
            [
                'question' => '税金やインフレは考慮されますか?',
                'answer' => 'いいえ。結果は税金・手数料・インフレを考慮しない、税引前の残高です。',
            ],
        ],
        'fields' => [
            'principal' => '元本',
            'contribution' => '毎月の積立額',
            'rate' => '年利',
            'years' => '年数',
        ],
        'labels' => [
            'years_too_long' => '100年以内で入力してください',
            'final_balance' => '最終残高',
            'interest_earned' => '受取利息',
            'of_balance' => '最終残高の:percent',
            'total_contributions' => '積立総額',
            'effective_rate' => '実効年利',
            'effective_rate_hint' => '複利を含めた利率',
            'principal' => '元本',
            'contributions' => '毎月の積立',
            'interest' => '利息',
            'note' => '積立は毎月末に加算されます。税金、手数料、インフレは含まれません。',
        ],
    ],

    'savings-goal-calculator' => [
        'name' => '貯蓄目標計算ツール',
        'title' => '貯蓄目標計算ツール - 毎月いくら貯めればいい?',
        'description' => '期限までに貯蓄目標を達成するために毎月いくら貯めればよいかを計算します。現在の貯蓄額とその利息も考慮します。',
        'faq' => [
            [
                'question' => '毎月の積立額はどのように計算されますか?',
                'answer' => '現在の貯蓄額は期限まで利息がついて増えていきます。そのうえで、積立分にかかる利息も含め、目標の残りをまかなえる毎月一定の積立額を求めます。',
            ],
            [
                'question' => '利息がない場合は?',
                'answer' => '0%と入力してください。毎月の積立額は、あと必要な金額を月数で割った額になります。',
            ],
            [
                'question' => '毎月の積立額が0になるのはなぜですか?',
                'answer' => '現在の貯蓄額が利息だけで目標に達するため、積立は不要です。',
            ],
        ],
        'fields' => [
            'goal' => '貯蓄目標',
            'current' => '現在の貯蓄額',
            'rate' => '年利',
            'years' => '目標達成までの年数',
        ],
        'labels' => [
            'years_required' => '1年以上で入力してください',
            'years_too_long' => '100年以内で入力してください',
            'monthly_deposit' => '毎月の積立額',
            'for_months' => ':countか月間',
            'total_deposits' => '積立総額',
            'interest_earned' => '受取利息',
            'final_balance' => '最終残高',
            'reached_without_deposits' => '現在の貯蓄額だけで目標に達します',
            'current' => '現在の貯蓄額',
            'deposits' => '毎月の積立額',
            'interest' => '利息',
            'note' => '利息は毎月複利で計算され、積立は毎月末に行われるものとします。',
        ],
    ],

    'roi-calculator' => [
        'name' => 'ROI計算ツール',
        'title' => 'ROI計算ツール - 投資収益率・年率ROI',
        'description' => '投資額、回収額、保有期間から、投資収益率(ROI)、損益、年率ROIを計算します。',
        'faq' => [
            [
                'question' => 'ROIはどのように計算しますか?',
                'answer' => 'ROI = (回収額 − 投資額) ÷ 投資額 です。10,000を投資して15,000が戻ってきた場合、ROIは50%になります。',
            ],
            [
                'question' => '年率ROIとは何ですか?',
                'answer' => '同じ結果になる1年あたりの成長率で、CAGR(年平均成長率)とも呼ばれます。計算式は (回収額 ÷ 投資額)^(1 ÷ 年数) − 1 です。保有期間の異なる投資を比較できます。',
            ],
            [
                'question' => 'ROIはマイナスになることがありますか?',
                'answer' => 'はい。投資額より少ない金額しか戻らなかった場合、ROIはマイナスになり、損失の割合を示します。',
            ],
        ],
        'fields' => [
            'invested' => '投資額',
            'returned' => '回収額',
            'years' => '保有年数',
        ],
        'labels' => [
            'invested_required' => '投資額を入力してください',
            'roi' => 'ROI',
            'gain' => '損益',
            'annualized_roi' => '年率ROI',
            'annualized_hint' => '表示するには保有年数を入力してください',
            'multiple' => '資金倍率',
            'returned' => '回収額',
            'invested' => '投資額',
        ],
    ],

    'virtual-piano' => [
        'name' => 'バーチャルピアノ',
        'title' => 'バーチャルピアノ - キーボードでオンラインピアノを演奏',
        'description' => 'マウス、タッチ、パソコンのキーボード、MIDIキーボードでブラウザ上でピアノを演奏できます。弾いた音やコードの名前もすべて表示されます。',
        'faq' => [
            [
                'question' => 'ピアノとして使えるパソコンのキーはどれですか？',
                'answer' => 'A、S、D、F、G、H、J、K、L、; が白鍵、W、E、T、Y、U、O、P が黒鍵です。Z と X でオクターブを下げたり上げたりできます。',
            ],
            [
                'question' => 'パソコンのキーボードでコードが鳴らないことがあるのはなぜですか？',
                'answer' => '多くのパソコン用キーボードは、3つ以上のキーの特定の組み合わせを同時に認識できません。タッチ操作やMIDIキーボードならこのような制限はありません。',
            ],
            [
                'question' => '本物の電子ピアノを接続できますか？',
                'answer' => 'はい。USBまたはBluetoothのMIDIに対応した電子ピアノで、ブラウザがWeb MIDIに対応していれば接続できます。Chrome、Edge、Firefoxは対応しています。非対応のブラウザでは接続ボタンは表示されません。',
            ],
        ],
        'labels' => [
            'keyboard' => 'ピアノの鍵盤',
            'playing' => '演奏中',
            'octave' => 'パソコンのキーの開始位置',
            'octave_down' => '1オクターブ下げる',
            'octave_up' => '1オクターブ上げる',
            'connect_midi' => 'MIDIキーボードを接続',
            'midi_connected' => '接続済み：:name',
            'midi_none' => 'MIDIキーボードが見つかりません。接続すると自動的に認識されます。',
            'midi_denied' => 'ブラウザがMIDIへのアクセスをブロックしました。サイトの設定で許可してから、もう一度お試しください。',
        ],
    ],

    'piano-chord-finder' => [
        'name' => 'ピアノコード検索',
        'title' => 'ピアノコード検索 - コード・構成音・転回形',
        'description' => '任意のコードがピアノのどの鍵盤で構成されるかを確認できます。ルート音、コードの種類、転回形を選ぶと、構成音、コードネーム、音が分かります。',
        'faq' => [
            [
                'question' => '転回形とは何ですか？',
                'answer' => '同じコードで、一番下の音を変えたものです。Cメジャーは、基本形ではC–E–G、第1転回形ではE–G–C、第2転回形ではG–C–Eになります。',
            ],
            [
                'question' => 'C/E のスラッシュは何を意味しますか？',
                'answer' => 'スラッシュの後の文字は最低音を表します。C/Eは、Eを一番下にしたCメジャーコードで、第1転回形にあたります。',
            ],
            [
                'question' => '同じ黒鍵が、あるコードではD♭、別のコードではC♯と呼ばれるのはなぜですか？',
                'answer' => '同じ鍵盤です。コードごとに構成音がそれぞれ別の音名を使うため、名前がコードによって変わります。このツールは、♯や♭の数が最も少なくなるルート音の名前を選びます。',
            ],
        ],
        'labels' => [
            'keyboard' => 'ピアノの鍵盤',
            'inversion_missing' => 'このコードには第3転回形がないため、第2転回形を表示しています。',
            'play_chord' => 'コードを再生',
            'play_notes' => '1音ずつ再生',
        ],
    ],

    'piano-scale-finder' => [
        'name' => 'ピアノスケール検索',
        'title' => 'ピアノスケール検索 - スケール・構成音・運指',
        'description' => 'メジャー、マイナー、ペンタトニック、ブルース、モードの各スケールについて、ピアノ上の鍵盤、音名、指番号を確認でき、音も聴けます。',
        'faq' => [
            [
                'question' => '指番号は何を表していますか？',
                'answer' => '両手とも親指から数えます。1が親指、2が人差し指、3が中指、4が薬指、5が小指です。',
            ],
            [
                'question' => 'この運指だけが正解ですか？',
                'answer' => 'いいえ。1オクターブ上行する際の、広く教えられている運指です。下行するときは逆に弾いてください。スケールによっては先生や教本で運指が異なり、さらに長く弾く場合は最高音の指が変わります。',
            ],
            [
                'question' => 'マイナースケールの違いは何ですか？',
                'answer' => 'ナチュラルマイナーは調号どおりの音を使います。ハーモニックマイナーは第7音を半音上げます。メロディックマイナーは第6音と第7音を上げ、伝統的には上行ではそのまま、下行ではナチュラルマイナーで弾きます。このツールでは上行も下行も同じ音で再生します。',
            ],
        ],
        'labels' => [
            'keyboard' => 'ピアノの鍵盤',
            'notes' => '音名',
            'degrees' => '音度',
            'finger_numbers' => '1は親指、5は小指です。',
            'no_fingering' => '運指は長音階、自然短音階、和声的短音階で表示されます。',
            'play_scale' => '音階を再生',
        ],
    ],

    'piano-note-trainer' => [
        'name' => 'ピアノ音符トレーナー',
        'title' => 'ピアノ音符トレーナー - 楽譜の読み方を練習',
        'description' => 'ピアノの音符の読み方を学びましょう。ト音記号またはヘ音記号の譜表に表示された音符の鍵盤を押して、正答率と連続正解数を記録できます。',
        'faq' => [
            [
                'question' => 'スコアはどのように数えられますか?',
                'answer' => '各音符の最初の1回目の回答だけが対象です。ヒントを使うと不正解として数えられ、音符をスキップしてもスコアは変わりません。',
            ],
            [
                'question' => 'オクターブは関係ありますか?',
                'answer' => 'はい。譜表上の位置はそれぞれ1つの正確な鍵盤に対応しているため、別のオクターブの同じ音名は不正解になります。鍵盤上のすべてのCにはラベルが付いているので、位置を探す目安にしてください。',
            ],
            [
                'question' => '自分のピアノで回答できますか?',
                'answer' => 'はい。MIDI対応のブラウザ(Chrome、Edge、Firefoxなど)で、MIDI接続した電子ピアノを使えます。',
            ],
        ],
        'labels' => [
            'keyboard' => 'ピアノの鍵盤',
            'staff' => '読み取る音符が1つある譜表',
            'prompt' => 'この音符はどの鍵盤ですか?',
            'correct_answer' => '正解です。:note です',
            'wrong_answer' => 'それは :note でした。もう一度どうぞ。',
            'score' => '初回正解',
            'accuracy' => '正答率',
            'streak' => '連続正解',
            'best_streak' => '最高連続正解',
            'hint' => '鍵盤を表示',
            'skip' => 'スキップ',
            'reset' => '最初からやり直す',
            'connect_midi' => 'MIDIキーボードを接続',
            'midi_connected' => '接続済み: :name',
            'midi_none' => 'MIDIキーボードが見つかりません。接続すると自動的に認識されます。',
            'midi_denied' => 'ブラウザがMIDIへのアクセスをブロックしました。サイトの設定で許可してから、もう一度お試しください。',
        ],
    ],

    'metronome' => [
        'name' => 'メトロノーム',
        'title' => 'オンラインメトロノーム - タップテンポ対応の無料BPMクリック',
        'description' => '30〜250 BPMのオンラインメトロノームで、正確なテンポをキープ。第1拍のアクセント、細分化、タップテンポに対応しています。',
        'faq' => [
            [
                'question' => 'BPMとは何ですか?',
                'answer' => '1分あたりの拍数(Beats per minute)のことです。60 BPMなら1秒に1拍、120 BPMなら1秒に2拍になります。',
            ],
            [
                'question' => '曲のテンポはどうやって調べますか?',
                'answer' => '拍に合わせて毎回「タップ」を押してください。数回タップすると、平均テンポが表示されます。2秒待つとリセットされ、最初からやり直せます。',
            ],
            [
                'question' => 'どのテンポで練習すればよいですか?',
                'answer' => '遅く感じても、ミスなく弾ける速さから始めましょう。そのフレーズを何度か続けてきれいに弾けるようになったら、2〜5 BPMずつ上げていきます。',
            ],
        ],
        'labels' => [
            'tempo' => 'テンポ',
            'slower' => '1 BPM 遅く',
            'faster' => '1 BPM 速く',
            'start' => 'スタート',
            'stop' => 'ストップ',
            'tap' => 'タップテンポ',
        ],
    ],

    'percentage-calculator' => [
        'name' => 'パーセント計算機',
        'title' => 'パーセント計算機 - ○%の値・増減率・割引計算',
        'description' => 'ある数の何パーセントか、ある数が別の数の何パーセントか、増減率、割引後・値上げ後の価格を計算します。',
        'faq' => [
            [
                'question' => '数の○%はどうやって計算しますか?',
                'answer' => 'その数にパーセンテージを掛けて100で割ります。150の20%は 150 × 20 ÷ 100 = 30 です。',
            ],
            [
                'question' => '増加率はどうやって計算しますか?',
                'answer' => '新しい数から古い数を引き、古い数で割って100を掛けます。80から100への増加は (100 − 80) ÷ 80 × 100 = 25% です。',
            ],
            [
                'question' => '20%増やしてから20%減らしても、元の値に戻らないのはなぜですか?',
                'answer' => 'それぞれのパーセントは異なる数を基準に計算されるためです。100に20%を足すと120になり、120の20%は24なので、最終的には96になります。',
            ],
        ],
        'fields' => [
            'percent' => 'パーセンテージ',
            'number' => '数値',
            'part' => '一部',
            'whole' => '全体',
            'from_value' => '元の数',
            'to_value' => '新しい数',
        ],
        'labels' => [
            'result' => '結果',
            'remaining' => '残り',
            'increase' => '増加',
            'decrease' => '減少',
            'difference' => '差',
            'added' => '加算額',
            'saved' => '割引額',
            'percent' => 'パーセンテージ',
            'number' => '数値',
            'part' => '一部',
            'whole' => '全体',
            'from_value' => '元の数',
            'to_value' => '新しい数',
            'formula' => '計算式',
            'whole_required' => '全体を0にすることはできません',
            'from_required' => '元の数を0にすることはできません',
        ],
    ],

    'age-calculator' => [
        'name' => '年齢計算機',
        'title' => '年齢計算機 - 年・月・日で正確な年齢を計算',
        'description' => '生年月日から、年・月・日単位の正確な年齢、生きてきた合計日数、次の誕生日までの日数を調べられます。',
        'faq' => [
            [
                'question' => '年齢はどのように計算されますか?',
                'answer' => '生年月日からの満年数を数え、次に満月数、最後に残りの日数を数えます。うるう年や月ごとの日数の違いも考慮されます。',
            ],
            [
                'question' => '別の日付での年齢も調べられますか?',
                'answer' => 'はい。2つ目の日付を、生年月日より後の過去または未来の任意の日に変更してください。',
            ],
            [
                'question' => '2月29日生まれの場合はどうなりますか?',
                'answer' => '2月29日がない年は、この計算機では2月28日を誕生日として数えます。',
            ],
        ],
        'fields' => [
            'birth_date' => '生年月日',
            'on_date' => '年齢を調べる日付',
        ],
        'labels' => [
            'age' => '年齢',
            'next_birthday' => '次の誕生日まで',
            'born_on' => '生まれた日',
            'total_months' => '合計月数',
            'total_weeks' => '合計週数',
            'total_days' => '合計日数',
            'total_hours' => '合計時間数',
            'next_age' => '次の誕生日の年齢',
            'date_required' => '両方の日付を入力してください',
            'birth_after' => '生年月日はもう一方の日付より前にしてください',
        ],
    ],

    'bmi-calculator' => [
        'name' => 'BMI計算',
        'title' => 'BMI計算 - 身長と体重(kg・lb)から体格指数を算出',
        'description' => '身長と体重からBMI(体格指数)を計算し、肥満度の判定と、身長に合った適正体重の範囲を確認できます。',
        'faq' => [
            [
                'question' => 'BMIはどのように計算しますか?',
                'answer' => 'BMIは、体重(kg)を身長(m)の2乗で割った値です。体重65kg、身長1.70mなら 65 ÷ (1.70 × 1.70) = 22.5 になります。',
            ],
            [
                'question' => 'どの判定基準を選べばよいですか?',
                'answer' => 'WHOの基準は国際的に使われています。アジア太平洋の基準では、多くのアジア系の人々がより低いBMIで健康リスクが高まるため、過体重は23から、肥満は25からとなります。',
            ],
            [
                'question' => 'BMIは誰にとっても正確ですか?',
                'answer' => 'いいえ。筋肉と脂肪を区別できないため、アスリートや高齢の方では実態と合わないことがあります。妊娠中の方には適しておらず、子どもには年齢と性別ごとの成長曲線が必要です。健康状態は医師に正しく診断してもらってください。',
            ],
        ],
        'fields' => [
            'height_cm' => '身長(cm)',
            'weight_kg' => '体重(kg)',
            'height_ft' => '身長(フィート)',
            'height_in' => '身長(インチ)',
            'weight_lb' => '体重(ポンド)',
        ],
        'labels' => [
            'bmi' => 'BMI',
            'healthy_weight' => '適正体重の範囲',
            'for_your_height' => 'あなたの身長の場合',
            'underweight' => '低体重',
            'healthy' => '適正体重',
            'overweight' => '過体重',
            'obese' => '肥満',
            'size_required' => '身長と体重を入力してください',
            'height_unlikely' => '身長を確認してください。50~300cmの範囲で入力してください',
            'note' => '成人専用です。BMIはスクリーニングの指標であり、診断ではありません。',
        ],
    ],

    'image-cropper' => [
        'name' => '画像トリミング',
        'title' => '画像を切り抜き - 無料の写真トリミングツール',
        'description' => 'JPG、PNG、WebP画像を、ボックスをドラッグして切り抜けます。正方形、16:9、4:5などの固定比率や、ピクセル単位の正確なサイズも指定可能。ブラウザ上で動作します。',
        'faq' => [
            [
                'question' => '正確なサイズに切り抜くにはどうすればよいですか?',
                'answer' => '幅と高さをピクセル単位で入力し、残したい部分に枠をドラッグしてください。',
            ],
            [
                'question' => '切り抜くと画質は下がりますか?',
                'answer' => '残した部分はリサイズされません。PNGは劣化なしのままで、JPGやWebPは高画質で再保存されます。',
            ],
            [
                'question' => '画像はアップロードされますか?',
                'answer' => 'いいえ。画像はブラウザー内で切り抜かれ、お使いのデバイスの外に出ることはありません。',
            ],
        ],
        'labels' => [
            'crop_area' => '切り抜き範囲:ドラッグするか矢印キーで移動できます',
            'unsupported' => 'お使いのブラウザーではこの画像を開けません。PNG、JPG、GIF、WebPのいずれかのファイルをお試しください',
            'original_size' => '変更前 :size',
        ],
    ],

    'password-generator' => [
        'name' => 'パスワード生成ツール',
        'title' => '強力なパスワード生成ツール - ランダムで安全',
        'description' => '強力なランダムパスワードを生成します。長さと、大文字・小文字・数字・記号を使うかどうかを選べます。生成はブラウザー内で行われます。',
        'faq' => [
            [
                'question' => 'パスワードは何文字にすればよいですか?',
                'answer' => '最低12文字、重要なアカウントには16文字以上をおすすめします。記号を増やすより、長くするほうが強度は高まります。',
            ],
            [
                'question' => 'このパスワードは安全に使えますか?',
                'answer' => 'はい。パスワードはブラウザーの暗号論的乱数生成器で作られ、送信も保存もされません。使うものはパスワード管理ツールに保存してください。',
            ],
            [
                'question' => '紛らわしい文字とは何ですか?',
                'answer' => '見間違えやすい文字のことです。I、l、1、そしてO、o、0などがあります。手で読んだり入力したりする場合は除外してください。',
            ],
        ],
        'labels' => [
            'choose_characters' => '文字の種類を1つ以上オンにしてください',
        ],
    ],

    'lorem-ipsum-generator' => [
        'name' => 'Lorem Ipsum 生成ツール',
        'title' => 'Lorem Ipsum 生成ツール - ダミーテキスト',
        'description' => 'Lorem Ipsumのダミーテキストを、段落・文・単語単位で生成します。プレーンテキストでも、HTMLの段落タグ付きでも出力できます。',
        'faq' => [
            [
                'question' => 'Lorem Ipsumとは何ですか?',
                'answer' => '本番の文章ができる前にレイアウトを埋めるために使う、並べ替えられたラテン語の文章です。紀元前45年のキケロの著作が元になっています。',
            ],
            [
                'question' => 'なぜ実際の文章を使わないのですか?',
                'answer' => '読める文章は内容に注意が向いてしまいます。ダミーテキストなら、レイアウトやフォント、余白に集中して確認できます。',
            ],
            [
                'question' => 'HTMLで取得できますか?',
                'answer' => 'はい。HTMLタグのオプションをオンにすると、各段落が <p> タグで囲まれます。',
            ],
        ],
    ],

    'text-diff' => [
        'name' => 'テキスト差分チェッカー',
        'title' => 'テキスト差分 - 2つのテキストをオンラインで比較',
        'description' => '2つのテキストを比較し、追加・削除・変更された箇所を行単位と単語単位で表示します。テキストはブラウザー内にとどまります。',
        'faq' => [
            [
                'question' => '色は何を意味しますか?',
                'answer' => '赤い行は元のテキストにだけ、緑の行は変更後のテキストにだけある行です。行内で異なる単語はより濃く強調されます。',
            ],
            [
                'question' => '空白や大文字・小文字を無視できますか?',
                'answer' => 'はい。「空白を無視」または「大文字・小文字を無視」をオンにすると、その点だけが異なる行は同じものとして扱われます。',
            ],
            [
                'question' => 'コピーすると何が取得できますか?',
                'answer' => 'Gitやパッチツールでおなじみのunifiedディフ形式で、削除行には−、追加行には+が付きます。',
            ],
        ],
        'labels' => [
            'placeholder_original' => 'ここに1つ目のバージョンを貼り付け',
            'placeholder_changed' => 'ここに2つ目のバージョンを貼り付け',
            'empty' => '2つのバージョンのテキストを貼り付けると、違いが表示されます。',
            'identical' => 'テキストは同じです',
            'added' => '追加された行数: :count',
            'removed' => '削除された行数: :count',
        ],
    ],

    'regex-tester' => [
        'name' => '正規表現テスター',
        'title' => '正規表現テスター - 正規表現をオンラインでテスト',
        'description' => '入力したテキストに対して正規表現をテストできます。一致した部分を位置とグループ付きでハイライト表示し、置換結果もプレビューできます。',
        'faq' => [
            [
                'question' => 'どの正規表現の構文を使っていますか?',
                'answer' => 'ブラウザで実行される JavaScript の構文です。ほとんどのパターンは PHP、Python、Java でも同じように動作しますが、後読みや名前付きグループなど、一部の機能は異なります。',
            ],
            [
                'question' => '置換でグループを使うには?',
                'answer' => '1番目のグループは $1、2番目は $2、名前付きグループは $<name>、一致した部分全体は $& と書きます。',
            ],
            [
                'question' => '「パターンの処理に時間がかかりすぎる」と表示されるのはなぜですか?',
                'answer' => '(a+)+ のようなネストした繰り返しがあると、エンジンが膨大な数の組み合わせを試すことがあります。ページがフリーズしないよう、テストは2秒で停止します。',
            ],
        ],
        'labels' => [
            'placeholder_pattern' => '例: (\\w+)@(\\w+)\\.com',
            'placeholder_test_text' => '検索するテキストを貼り付け',
            'placeholder_replacement' => '例: $1',
            'hint_pattern' => '前後にスラッシュは付けないでください。フラグは上で設定します。',
            'hint_replacement' => '任意です。入力すると置換後のテキストを確認できます。',
            'empty' => 'パターンを入力すると一致結果が表示されます。',
            'match_count' => '一致数: :count',
            'replaced' => '置換後',
            'too_slow' => 'このパターンは処理に時間がかかりすぎます。ネストした繰り返しを取り除くなど、パターンを簡単にしてください。',
        ],
    ],

    'code-minifier' => [
        'name' => 'HTML・CSS・JavaScript ミニファイア',
        'title' => 'HTML・CSS・JS ミニファイア - コードをオンラインで圧縮',
        'description' => 'HTML、CSS、JavaScript からコメントや余分な空白を削除して、ページの読み込みを高速化します。コードはブラウザー内で処理されます。',
        'faq' => [
            [
                'question' => 'ミニファイするとコードの動作は変わりますか?',
                'answer' => 'いいえ。このツールが削除するのは、ブラウザーが無視するコメントと空白だけです。変数名の変更やコードの書き換えは行いません。',
            ],
            [
                'question' => 'ミニファイしたコードを読みやすい形に戻せますか?',
                'answer' => 'はい。コードビューティファイアを使えば、改行とインデントを再び追加できます。ただしコメントは完全に失われるので、元のファイルは保管しておいてください。',
            ],
            [
                'question' => '他のミニファイアより JavaScript の結果が大きいのはなぜですか?',
                'answer' => 'Terser などのビルドツールは、変数名の短縮や式の書き換えも行います。そのぶん圧縮率は高くなりますが、名前に依存するコードが動かなくなることがあります。',
            ],
        ],
        'labels' => [
            'invalid_javascript' => 'この JavaScript には構文エラーがあります',
        ],
    ],

    'yaml-formatter' => [
        'name' => 'YAML フォーマッター',
        'title' => 'YAML フォーマッター&バリデーター - インデントをオンラインで修正',
        'description' => 'YAML を一貫したインデントで整形し、エラーチェックやキーの並べ替えも行います。コメント、引用符、数値は入力したままの状態で保持されます。',
        'faq' => [
            [
                'question' => 'コメントは残りますか?',
                'answer' => 'はい。コメントは、対応するキーや値のそばに残ります。空行は削除されます。',
            ],
            [
                'question' => '整形すると値は変わりますか?',
                'answer' => 'いいえ。1.10、yes、0o14 などの値は入力したとおりに書き戻され、引用符付きの文字列も引用符が保たれます。',
            ],
            [
                'question' => 'YAML でタブが使えないのはなぜですか?',
                'answer' => 'YAML の標準規格では、インデントにスペースしか使えません。タブをすべてスペースに置き換えてから、もう一度整形してください。',
            ],
        ],
        'labels' => [
            'invalid' => '無効な YAML です',
            'comments_removed' => 'このファイルではコメントを保持できませんでした',
        ],
    ],

    'cron-explainer' => [
        'name' => 'Cron 式エクスプレイナー',
        'title' => 'Cron 式エクスプレイナー - 意味と次回の実行時刻',
        'description' => 'cron のスケジュールを貼り付けると、各フィールドの意味と、お使いのタイムゾーンでの次回の実行時刻を確認できます。',
        'faq' => [
            [
                'question' => '5つのフィールドは何を表していますか?',
                'answer' => '左から順に、分、時、日、月、曜日です。アスタリスクはすべての値を意味します。',
            ],
            [
                'question' => '*/15 とはどういう意味ですか?',
                'answer' => '最小値から数えて15単位ごとという意味です。分のフィールドなら、毎時0分、15分、30分、45分になります。',
            ],
            [
                'question' => '予期しない日にジョブが実行されるのはなぜですか?',
                'answer' => '日と曜日の両方を指定した場合、cron は両方が一致したときだけでなく、どちらか一方が一致したときに実行します。',
            ],
        ],
        'labels' => [
            'minute' => '分',
            'hour' => '時',
            'day' => '日',
            'month' => '月',
            'weekday' => '曜日',
            'every_minute' => '毎分',
            'every_hour' => '毎時',
            'every_day' => '毎日',
            'every_month' => '毎月',
            'every_weekday' => '毎曜日',
            'either_day' => '日と曜日のどちらかが一致したときに実行されます。',
            'next_runs' => '次回の実行日時',
            'never' => '存在しない日付のため、このスケジュールは実行されません。',
            'five_fields' => 'cron のスケジュールには5つのフィールドが必要です:":line"',
            'seconds_field' => '秒フィールド付きのスケジュールのようです。最初のフィールドを削除して、5つのフィールドにしてください:":line"',
            'invalid_field' => ':field:":value" は正しくありません',
        ],
    ],

    'html-entities' => [
        'name' => 'HTMLエンティティ エンコーダー&デコーダー',
        'title' => 'HTMLエンティティ エンコーダー&デコーダー - HTMLをオンラインでエスケープ',
        'description' => '<、>、& などの文字をHTMLエンティティに変換して文字として表示したり、エンティティを通常の文字に戻したりできます。',
        'faq' => [
            [
                'question' => 'HTMLをエンコードする必要があるのはどんなときですか?',
                'answer' => 'ページにコードや特殊文字をそのまま文字として表示したいときです。エンコードしないと、ブラウザは <b> を表示せずにタグとして解釈します。',
            ],
            [
                'question' => '常にエンコードされる文字はどれですか?',
                'answer' => 'HTMLで特別な意味を持つ &、<、>、"、\' の5つです。アクセント付き文字、記号、絵文字もエンコードしたい場合はオプションをオンにしてください。',
            ],
            [
                'question' => 'エンコードすればユーザー入力は安全になりますか?',
                'answer' => 'タグの間のテキストや引用符で囲まれた属性内であれば安全です。ただし、スクリプト、スタイル、リンクの中では不十分なので、そこではお使いのフレームワーク独自のエスケープを使ってください。',
            ],
        ],
    ],

    'remove-duplicate-lines' => [
        'name' => '重複行の削除',
        'title' => '重複行をオンラインで削除 - リストを整理',
        'description' => 'リストから重複した行を削除し、元の順序のまま最初の行だけを残します。メールアドレス、キーワード、ログの整理に便利です。',
        'faq' => [
            [
                'question' => '同じ行のうち、どれが残りますか?',
                'answer' => '最初の行です。残りの行の順序は変わりません。',
            ],
            [
                'question' => '同じに見える2行が両方残るのはなぜですか?',
                'answer' => '大文字と小文字や空白が異なる可能性があります。「大文字と小文字を区別しない」と「行をトリム」をオンにすると、同じ行として扱われます。',
            ],
            [
                'question' => 'サイズの制限はありますか?',
                'answer' => '決まった上限はありません。すべてブラウザ内で処理されるため、ほとんどのパソコンで数十万行のリストも扱えます。',
            ],
        ],
    ],

    'sort-lines' => [
        'name' => '行の並べ替え',
        'title' => '行をオンラインで並べ替え - 五十音・アルファベット順、長さ順、ランダム',
        'description' => 'リストをアルファベット順に並べたり、逆順にしたり、行の長さで並べ替えたり、ランダムにシャッフルしたりできます。',
        'faq' => [
            [
                'question' => '数字はどのように並べ替えられますか?',
                'answer' => '「数値として並べ替え」をオンにすると、「item 2」が「item 10」より前になります。オフにすると、1桁ずつ比較します。',
            ],
            [
                'question' => 'アクセント付き文字はどのように並べ替えられますか?',
                'answer' => 'このサイトを表示している言語のアルファベット順に従うため、é や ñ などの文字も、その言語の読み手が期待する位置に並びます。',
            ],
            [
                'question' => 'リストを何度もシャッフルできますか?',
                'answer' => 'はい。別の並び順を選んでからもう一度「シャッフル」するか、テキストを編集すると、新しいランダムな順序になります。',
            ],
        ],
    ],

    'fancy-text-generator' => [
        'name' => 'おしゃれ文字ジェネレーター',
        'title' => 'おしゃれ文字ジェネレーター - コピペで使えるフォント',
        'description' => '普通のテキストを太字、斜体、筆記体、ゴシック体などのスタイルに変換して、SNSのプロフィール、投稿、チャットにコピーして使えます。',
        'faq' => [
            [
                'question' => 'これらは本物のフォントですか?',
                'answer' => 'いいえ。装飾された文字に見える特殊なUnicode文字なので、どこに貼り付けても見た目が保たれます。',
            ],
            [
                'question' => '四角い空白(豆腐)が表示されるのはなぜですか?',
                'answer' => 'お使いの端末やアプリに、その文字を含むフォントがありません。太字や斜体は多くの環境で表示できるので、別のスタイルを試してください。',
            ],
            [
                'question' => 'デメリットはありますか?',
                'answer' => 'スクリーンリーダーがこれらの文字を読み飛ばしたり、1文字ずつ読み上げたりすることがあり、検索でも見つからない場合があります。装飾としてのみ使い、重要な情報には使わないでください。',
            ],
        ],
        'labels' => [
            'bold' => '太字',
            'italic' => '斜体',
            'bold_italic' => '太字斜体',
            'sans_bold' => 'モダン太字',
            'sans_italic' => 'モダン斜体',
            'script' => '筆記体',
            'bold_script' => '太字筆記体',
            'gothic' => 'ゴシック体',
            'double_struck' => '二重線体',
            'monospace' => 'タイプライター体',
            'circled' => '丸囲み',
            'squared' => '四角囲み',
            'wide' => '全角風',
            'strikethrough' => '取り消し線',
            'underline' => '下線',
            'upside_down' => '上下反転',
            'copy' => 'コピー',
            'copied' => 'コピーしました!',
        ],
    ],

    'favicon-generator' => [
        'name' => 'ファビコン作成ツール',
        'title' => 'ファビコン作成ツール - 画像から favicon.ico とアプリアイコンを作成',
        'description' => 'ロゴや写真から、favicon.ico とWebサイトに必要なすべてのサイズのアイコン、そして追加用のHTMLを作成します。',
        'faq' => [
            [
                'question' => 'ダウンロードには何が含まれますか?',
                'answer' => 'favicon.ico(16・32・48ピクセル)、16〜512ピクセルのPNGアイコン、Apple Touch Icon、Webマニフェスト、HTMLコードを収めたZIPです。',
            ],
            [
                'question' => 'どんな画像を用意すればよいですか?',
                'answer' => '512 × 512ピクセル以上の正方形で、シンプルな形の画像がおすすめです。細かい部分や長い文字は16ピクセルでは見えなくなります。',
            ],
            [
                'question' => '古いファビコンが表示され続けるのはなぜですか?',
                'answer' => 'ブラウザはファビコンを長期間保存します。プライベートウィンドウでページを開くか、キャッシュを削除すると新しいアイコンを確認できます。',
            ],
        ],
        'labels' => [
            'unsupported' => 'このファイルは画像として読み込めませんでした',
            'small_image' => 'この画像は :size ピクセルしかありません。大きいアイコンはぼやける可能性があるため、できれば512 × 512以上の画像を使ってください。',
            'html_heading' => 'これを <head> 内に追加してください',
        ],
    ],

    'wheel-spinner' => [
        'name' => 'ルーレット',
        'title' => 'ルーレット - 回して名前をランダムに選ぶ',
        'description' => '名前や選択肢を追加してルーレットを回すと、ランダムに1つ選ばれます。プレゼント企画、授業、ゲーム、意思決定に便利です。',
        'faq' => [
            [
                'question' => 'ルーレットは公平ですか?',
                'answer' => 'はい。毎回のスピンで、すべての項目が当たる確率は同じです。当選者は、ルーレットが回り始める前にブラウザの安全な乱数生成器によって決まります。',
            ],
            [
                'question' => '特定の項目だけ当たりやすくできますか?',
                'answer' => 'はい。その項目を複数行に追加すると、行ごとに専用の区画ができます。',
            ],
            [
                'question' => '複数の当選者を別々に選ぶにはどうすればよいですか?',
                'answer' => '「当選者を毎回取り除く」をオンにすると、同じ人が2回当選することはありません。',
            ],
        ],
        'labels' => [
            'entry' => '選択肢 :number',
            'entries' => '候補(1行に1つ)',
            'spin' => '回す',
            'winner' => '当選者は',
            'history' => '過去の結果',
            'need_two' => '回すには候補を2つ以上追加してください。',
        ],
    ],

    'time-zone-converter' => [
        'name' => 'タイムゾーン変換',
        'title' => 'タイムゾーン変換 - 世界各地の時刻を比較',
        'description' => '日付と時刻を別のタイムゾーンに変換し、主要都市の現在時刻を確認できます。夏時間にも対応しています。',
        'faq' => [
            [
                'question' => '夏時間は考慮されますか?',
                'answer' => 'はい。今日ではなく、選択した日付に各都市で適用されるルールを使って変換します。',
            ],
            [
                'question' => 'UTCとは何ですか?',
                'answer' => '協定世界時のことで、すべてのタイムゾーンの基準となる標準時です。UTC+7はUTCより7時間進んでいます。',
            ],
            [
                'question' => '自分の都市がリストにありません。何を選べばよいですか?',
                'answer' => '同じタイムゾーンの都市を選んでください。ほとんどの国では、首都か最大の都市を選べば問題ありません。',
            ],
        ],
        'fields' => [
            'date' => '日付',
            'time' => '時刻',
        ],
        'labels' => [
            'difference' => '時差',
            'ahead' => ':cityは:hours時間進んでいます',
            'behind' => 'のように:cityは:hours時間遅れています',
            'same_time' => '同じ時刻',
            'skipped' => 'この時刻に時計が進められるため、最初のタイムゾーンにはこの時刻が存在しません。次の有効な時刻を使用しました。',
            'date_required' => '日付と時刻を入力してください',
        ],
    ],

    'vat-calculator' => [
        'name' => 'VAT計算機',
        'title' => 'VAT計算機 - VAT・GSTの加算と除外',
        'description' => '価格にVATを加算したり、VAT込みの価格から税抜価格と税額を求めたりできます。GSTや売上税など、任意の税率に対応しています。',
        'faq' => [
            [
                'question' => '価格からVATを除くにはどうすればよいですか?',
                'answer' => '価格を「1+税率」で割ります。VAT 20%なら、120 ÷ 1.20 = 100 となり、VATは20です。',
            ],
            [
                'question' => 'なぜ合計から20%を引くだけではだめなのですか?',
                'answer' => 'VATは合計ではなく税抜価格の20%だからです。120の20%は24ですが、実際に含まれるVATは20だけです。',
            ],
            [
                'question' => 'どの税率を使えばよいですか?',
                'answer' => '税率は国や商品によって異なります。最新の税率は税務当局で確認してください。',
            ],
        ],
        'fields' => [
            'price' => '価格',
            'vat_rate' => 'VAT率',
        ],
        'labels' => [
            'net' => '税抜価格',
            'vat' => 'VAT',
            'gross' => '税込価格',
            'price_required' => '価格を入力してください',
        ],
    ],

    'vietnam-salary-calculator' => [
        'name' => 'ベトナム給与計算ツール',
        'title' => 'ベトナム給与手取り計算機(グロス・ネット変換)2027年版',
        'description' => 'ベトナムの給与を、2027年の保険料率・扶養控除・個人所得税に基づいて、総支給額(グロス)から手取り額(ネット)へ、または手取り額から総支給額へ変換します。',
        'faq' => [
            [
                'question' => 'ベトナムでは手取り給与はどのように計算されますか?',
                'answer' => '手取り給与は、総支給額から強制保険料(10.5%)と個人所得税を差し引いた金額です。税金は、保険料と家族控除を差し引いた後の金額に対して課されます。',
            ],
            [
                'question' => '家族控除とは何ですか?',
                'answer' => '本人は月額1,550万VND、登録済みの扶養家族1人につき620万VNDです。',
            ],
            [
                'question' => '保険料算定給与とは何ですか?',
                'answer' => '会社が社会保険のために申告している給与のことです。総支給額より低い場合は、その金額を入力してください。0のままにすると給与全額が使われます。',
            ],
        ],
        'fields' => [
            'salary' => '月給(VND)',
            'dependents' => '扶養家族の人数',
            'insurance_salary' => '保険料算定給与(VND、0=給与全額)',
        ],
        'labels' => [
            'gross' => '総支給額(グロス)',
            'net' => '手取り額(ネット)',
            'insurance' => '保険料',
            'social' => '社会保険',
            'health' => '健康保険',
            'unemployment' => '失業保険',
            'income' => '課税前所得',
            'personal_deduction' => '本人控除',
            'dependents_deduction' => '扶養控除',
            'taxable' => '課税所得',
            'tax' => '個人所得税',
            'note' => '3か月以上の労働契約を結ぶ税務上の居住者を対象とした概算で、2027年1月1日から適用される規則に基づいています。非課税の手当は含まれません。',
            'salary_required' => '給与を入力してください',
            'salary_too_high' => 'この給与は高すぎて計算できません',
            'insurance_too_high' => 'この給与に対して保険料算定給与が高すぎます',
        ],
    ],

    'tip-calculator' => [
        'name' => 'チップ計算機',
        'title' => 'チップ計算機 - チップ込みで割り勘',
        'description' => '会計金額に対するチップと、割り勘にしたときの1人あたりの支払額を計算します。',
        'faq' => [
            [
                'question' => 'チップはどのくらい渡せばよいですか?',
                'answer' => '国によって異なります。アメリカのレストランでは15~20%が一般的ですが、他の多くの国ではサービス料が含まれているか、少額で十分です。',
            ],
            [
                'question' => 'チップは税抜と税込のどちらの金額に対して計算しますか?',
                'answer' => 'どちらでも構いません。税抜金額が昔ながらの方法で、チップはやや少なくなります。',
            ],
            [
                'question' => '切り上げとは何ですか?',
                'answer' => '1人あたりの金額がきりのよい金額に切り上げられ、その差額がチップに加算されます。',
            ],
        ],
        'fields' => [
            'bill' => '会計金額',
            'tip_percent' => 'チップ',
            'people' => '人数',
        ],
        'labels' => [
            'per_person' => '1人あたりの支払額',
            'tip' => 'チップ',
            'bill' => '請求額',
            'total' => 'チップ込み合計',
            'people' => '人数',
            'tip_per_person' => '1人あたりのチップ',
            'bill_required' => '請求額を入力してください',
        ],
    ],

    'gpa-calculator' => [
        'name' => 'GPA計算機',
        'title' => 'GPA計算機 - 単位数から成績平均点(GPA)を計算',
        'description' => '4.0スケールのアルファベット評価からGPAを計算、または任意のスケールの数値評価から加重平均を計算できます。',
        'faq' => [
            [
                'question' => 'GPAはどのように計算しますか?',
                'answer' => '各評価のポイントに科目の単位数を掛け、その合計を総単位数で割ります。',
            ],
            [
                'question' => '各アルファベット評価は何ポイントですか?',
                'answer' => 'Aは4、Bは3、Cは2、Dは1、Fは0です。プラスは0.3を加え、マイナスは0.3を引きますが、A+も4として扱います。',
            ],
            [
                'question' => '10段階・20段階・100点満点の成績にも使えますか?',
                'answer' => 'はい。数値評価を選び、すべての成績を同じスケールで入力してください。結果もそのスケールで表示されます。',
            ],
        ],
        'labels' => [
            'course' => '科目',
            'credits' => '単位数',
            'grade' => '評価',
            'add' => '科目を追加',
            'remove' => '科目を削除',
            'gpa' => 'GPA',
            'average' => '平均',
            'total_credits' => '総単位数',
            'empty' => '少なくとも1つの科目で評価を選択してください。',
        ],
    ],

    'online-timer' => [
        'name' => 'オンラインタイマー',
        'title' => 'オンラインタイマー・ストップウォッチ・ポモドーロ - 音付き無料',
        'description' => '音で知らせるカウントダウンタイマー、ラップタイム付きストップウォッチ、集中作業用のポモドーロタイマーを1ページにまとめました。',
        'faq' => [
            [
                'question' => '別のタブを開いていてもタイマーは動き続けますか?',
                'answer' => 'はい。他のタブを使っている間もカウントを続けて音で知らせ、残り時間はタブのタイトルに表示されます。タブを閉じたり、パソコンをスリープにしたりしないでください。',
            ],
            [
                'question' => '音が聞こえないのはなぜですか?',
                'answer' => 'サウンドがオンになっているか、タブがミュートになっていないか、音量が上がっているか確認してください。スマートフォンではマナーモードもオフにしてください。',
            ],
            [
                'question' => 'ポモドーロ・テクニックとは何ですか?',
                'answer' => '25分作業して5分休憩します。これを4回繰り返したら、15分の長めの休憩を取ります。',
            ],
        ],
        'labels' => [
            'hours' => '時間',
            'minutes' => '分',
            'seconds' => '秒',
            'minutes_short' => '分',
            'start' => 'スタート',
            'pause' => '一時停止',
            'lap' => 'ラップ',
            'skip' => 'スキップ',
            'finished' => '時間です！',
            'focus' => '集中',
            'short_break' => '短い休憩',
            'long_break' => '長い休憩',
            'sessions' => '完了したセッション',
            'lap_time' => 'ラップタイム',
            'total_time' => '合計時間',
        ],
    ],
];
